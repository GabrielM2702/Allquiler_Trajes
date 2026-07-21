<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Alquiler;
use App\Models\Cliente;
use App\Models\Traje;
use App\Models\DetalleAlquiler;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AlquilerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Alquiler::with(['cliente', 'usuario']);

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('vencidos')) {
            $query->vencido();
        }

        if ($request->filled('con_mora')) {
            $query->conMora();
        }

        $perPage = $request->get('per_page', 15);
        $alquileres = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return response()->json($alquileres);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'fecha_alquiler' => 'required|date',
            'dias_alquiler' => 'required|integer|min:1',
            'garantia' => 'required|numeric|min:0',
            'descuento' => 'nullable|numeric|min:0',
            'observaciones' => 'nullable|string',
            'trajes' => 'required|array|min:1',
            'trajes.*.traje_id' => 'required|exists:trajes,id',
            'trajes.*.cantidad' => 'required|integer|min:1',
            'trajes.*.precio_unitario' => 'required|numeric|min:0',
        ]);

        $cliente = Cliente::findOrFail($validated['cliente_id']);
        if (!$cliente->puedeAlquilar()) {
            return response()->json([
                'message' => 'El cliente tiene mora pendiente o está inactivo'
            ], 422);
        }

        DB::beginTransaction();
        try {
            $fechaAlquiler = Carbon::parse($validated['fecha_alquiler']);
            $fechaLimite = $fechaAlquiler->copy()->addDays($validated['dias_alquiler']);

            $subtotal = 0;
            foreach ($validated['trajes'] as $item) {
                $subtotal += $item['precio_unitario'] * $item['cantidad'] * $validated['dias_alquiler'];
            }

            $descuento = $validated['descuento'] ?? 0;
            $total = $subtotal - $descuento;

            $alquiler = Alquiler::create([
                'cliente_id' => $validated['cliente_id'],
                'user_id' => auth()->id(),
                'fecha_alquiler' => $fechaAlquiler,
                'fecha_limite_devolucion' => $fechaLimite,
                'dias_alquiler' => $validated['dias_alquiler'],
                'subtotal' => $subtotal,
                'descuento' => $descuento,
                'total' => $total,
                'garantia' => $validated['garantia'],
                'estado' => 'PENDIENTE',
                'observaciones' => $validated['observaciones'],
            ]);

            foreach ($validated['trajes'] as $item) {
                $traje = Traje::findOrFail($item['traje_id']);
                
                if (!$traje->reducirStock($item['cantidad'])) {
                    throw new \Exception("Stock insuficiente para el traje: {$traje->nombre}");
                }

                DetalleAlquiler::create([
                    'alquiler_id' => $alquiler->id,
                    'traje_id' => $traje->id,
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario'],
                    'subtotal' => $item['precio_unitario'] * $item['cantidad'] * $validated['dias_alquiler'],
                    'estado_traje_entrega' => 'BUENO',
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Alquiler registrado exitosamente',
                'data' => $alquiler->load(['cliente', 'detalles.traje'])
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Alquiler $alquiler): JsonResponse
    {
        $alquiler->load(['cliente', 'usuario', 'detalles.traje', 'pagos']);

        return response()->json($alquiler);
    }

    /**
     * Activate rental
     */
    public function activar(Alquiler $alquiler): JsonResponse
    {
        if ($alquiler->estado !== 'PENDIENTE') {
            return response()->json([
                'message' => 'Solo se pueden activar alquileres pendientes'
            ], 422);
        }

        $alquiler->estado = 'ACTIVO';
        $alquiler->save();

        return response()->json([
            'message' => 'Alquiler activado exitosamente',
            'data' => $alquiler
        ]);
    }

    /**
     * Process return
     */
    public function devolucion(Request $request, Alquiler $alquiler): JsonResponse
    {
        $validated = $request->validate([
            'fecha_devolucion' => 'required|date',
            'detalles' => 'required|array',
            'detalles.*.detalle_id' => 'required|exists:detalle_alquileres,id',
            'detalles.*.estado_devolucion' => 'required|in:EXCELENTE,BUENO,REGULAR,MALO,DAÑADO',
            'detalles.*.observaciones' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $alquiler->fecha_devolucion_real = Carbon::parse($validated['fecha_devolucion']);
            
            foreach ($validated['detalles'] as $item) {
                $detalle = DetalleAlquiler::findOrFail($item['detalle_id']);
                $detalle->update([
                    'estado_traje_devolucion' => $item['estado_devolucion'],
                    'observaciones' => $item['observaciones'] ?? $detalle->observaciones,
                ]);

                $detalle->traje->aumentarStock($detalle->cantidad);
            }

            $alquiler->actualizarMora();

            if ($alquiler->mora > 0) {
                $alquiler->estado = 'DEVUELTO_CON_MORA';
            } else {
                $alquiler->estado = 'DEVUELTO';
            }

            $alquiler->save();

            DB::commit();

            return response()->json([
                'message' => 'Devolución procesada exitosamente',
                'data' => $alquiler->fresh()->load(['detalles'])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Cancel rental
     */
    public function cancelar(Request $request, Alquiler $alquiler): JsonResponse
    {
        if ($alquiler->estado !== 'PENDIENTE') {
            return response()->json([
                'message' => 'Solo se pueden cancelar alquileres pendientes'
            ], 422);
        }

        DB::beginTransaction();
        try {
            foreach ($alquiler->detalles as $detalle) {
                $detalle->traje->aumentarStock($detalle->cantidad);
            }

            $alquiler->estado = 'CANCELADO';
            $alquiler->observaciones = ($alquiler->observaciones ?? '') . "\nCancelado: " . ($request->motivo ?? 'Sin motivo');
            $alquiler->save();

            DB::commit();

            return response()->json([
                'message' => 'Alquiler cancelado exitosamente',
                'data' => $alquiler
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Calculate mora for rental
     */
    public function calcularMora(Alquiler $alquiler): JsonResponse
    {
        $moraCalculada = $alquiler->calcularMora();
        
        return response()->json([
            'dias_retraso' => $alquiler->dias_retraso,
            'mora' => $moraCalculada,
            'esta_vencido' => $alquiler->estaVencido()
        ]);
    }

    /**
     * Get overdue rentals
     */
    public function vencidos(): JsonResponse
    {
        $alquileres = Alquiler::vencido()
            ->with(['cliente', 'detalles.traje'])
            ->orderBy('fecha_limite_devolucion')
            ->get();

        return response()->json($alquileres);
    }

    /**
     * Get rental details for modal
     */
    public function detalle(Alquiler $alquiler): JsonResponse
    {
        $alquiler->load(['cliente', 'usuario', 'detalles.traje.categoria', 'pagos.usuario']);
        
        return response()->json($alquiler);
    }
}
