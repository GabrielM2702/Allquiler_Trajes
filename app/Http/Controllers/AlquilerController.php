<?php

namespace App\Http\Controllers;

use App\Models\Alquiler;
use App\Models\Cliente;
use App\Models\Traje;
use App\Models\DetalleAlquiler;
use App\Models\Pago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AlquilerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Alquiler::with(['cliente', 'usuario']);

        // Filtros por estado
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        // Filtrar vencidos
        if ($request->filled('vencidos') && $request->vencidos) {
            $query->vencido();
        }

        // Filtrar con mora
        if ($request->filled('con_mora') && $request->con_mora) {
            $query->conMora();
        }

        // Búsqueda por código o cliente
        if ($request->filled('cliente')) {
            $search = $request->cliente;
            $query->whereHas('cliente', function($q) use ($search) {
                $q->where('nombre_completo', 'like', "%{$search}%")
                  ->orWhere('documento', 'like', "%{$search}%");
            });
        }

        // Filtrar por rango de fechas
        if ($request->filled('fecha_desde')) {
            $query->where('fecha_alquiler', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->where('fecha_alquiler', '<=', $request->fecha_hasta);
        }

        $alquileres = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Datos para el modal
        $clientes = Cliente::activo()->orderBy('nombre_completo')->get();
        $trajes = Traje::disponible()->activo()->orderBy('nombre')->get();

        return view('alquileres.index', compact('alquileres', 'clientes', 'trajes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clientes = Cliente::activo()->get();
        $trajes = Traje::disponible()->activo()->get();
        
        return view('alquileres.create', compact('clientes', 'trajes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Debug: ver qué llega en la petición
        \Log::info('Request data:', $request->all());
        \Log::info('Trajes recibidos:', $request->input('trajes', []));
        
        $validated = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'fecha_alquiler' => 'required|date',
            'dias_alquiler' => 'required|integer|min:1',
            'garantia' => 'nullable|numeric|min:0',
            'descuento' => 'nullable|numeric|min:0',
            'observaciones' => 'nullable|string',
            'trajes' => 'required|array',
        ], [
            'trajes.required' => 'Debe seleccionar al menos un traje para alquilar.',
        ]);
        
        // Validar solo trajes con índice válido
        foreach ($validated['trajes'] as $trajeId => $item) {
            if (is_array($item) && isset($item['traje_id'])) {
                $request->validate([
                    "trajes.{$trajeId}.traje_id" => 'required|exists:trajes,id',
                    "trajes.{$trajeId}.precio_unitario" => 'sometimes|nullable|numeric|min:0',
                ]);
                
                // Si no se envía cantidad, usar 0
                if (!isset($item['cantidad'])) {
                    $validated['trajes'][$trajeId]['cantidad'] = 0;
                }
            }
        }
        
        // Validar que al menos un traje tenga cantidad > 0
        $tieneTrajes = false;
        $trajesValidos = [];
        foreach ($validated['trajes'] as $trajeId => $item) {
            if (isset($item['cantidad']) && $item['cantidad'] > 0) {
                $tieneTrajes = true;
                $trajesValidos[$trajeId] = $item;
            }
        }
        
        \Log::info('Trajes válidos encontrados:', ['tiene' => $tieneTrajes, 'trajes' => $trajesValidos]);
        
        if (!$tieneTrajes) {
            return back()->withErrors(['trajes' => 'Debe seleccionar al menos un traje con cantidad mayor a 0.'])->withInput();
        }
        
        // Reemplazar trajes con solo los válidos
        $validated['trajes'] = $trajesValidos;
        
        // Valor por defecto para garantía si no se envía
        $validated['garantia'] = $validated['garantia'] ?? 0;

        // Verificar elegibilidad del cliente
        $cliente = Cliente::findOrFail($validated['cliente_id']);
        if (!$cliente->puedeAlquilar()) {
            return back()->withErrors([
                'cliente_id' => 'El cliente tiene mora pendiente o está inactivo.'
            ])->withInput();
        }

        DB::beginTransaction();
        try {
            // Calcular fechas
            $fechaAlquiler = Carbon::parse($validated['fecha_alquiler']);
            $diasAlquiler = (int) $validated['dias_alquiler'];
            $fechaLimite = $fechaAlquiler->copy()->addDays($diasAlquiler);

            $descuento = $validated['descuento'] ?? 0;

            // Calcular subtotal
            $subtotal = 0;
            foreach ($validated['trajes'] as $trajeId => $item) {
                $subtotal += $item['precio_unitario'] * $item['cantidad'] * $diasAlquiler;
            }

            $total = $subtotal - $descuento;

            // Crear alquiler
            $alquiler = Alquiler::create([
                'cliente_id' => $validated['cliente_id'],
                'user_id' => auth()->id(),
                'fecha_alquiler' => $fechaAlquiler,
                'fecha_limite_devolucion' => $fechaLimite,
                'dias_alquiler' => $diasAlquiler,
                'subtotal' => $subtotal,
                'descuento' => $descuento,
                'total' => $total,
                'garantia' => $validated['garantia'],
                'estado' => 'PENDIENTE',
                'observaciones' => $validated['observaciones'],
            ]);

            // Crear detalles y actualizar stock
            foreach ($validated['trajes'] as $trajeId => $item) {
                $traje = Traje::findOrFail($item['traje_id']);
                
                // Verificar stock disponible
                if (!$traje->reducirStock($item['cantidad'])) {
                    throw new \Exception("Stock insuficiente para el traje: {$traje->nombre}");
                }

                DetalleAlquiler::create([
                    'alquiler_id' => $alquiler->id,
                    'traje_id' => $traje->id,
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario'],
                    'subtotal' => $item['precio_unitario'] * $item['cantidad'] * $diasAlquiler,
                    'estado_traje_entrega' => 'BUENO',
                ]);
            }

            DB::commit();

            return redirect()->route('alquileres.index')
                ->with('success', 'Alquiler registrado exitosamente. ID: #' . $alquiler->id);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Alquiler $alquiler)
    {
        $alquiler->load(['cliente', 'usuario', 'detalles.traje', 'pagos.usuario']);
        
        // Verificar si el cliente existe, si no, cargarlo manualmente
        if (!$alquiler->cliente && $alquiler->cliente_id) {
            $alquiler->cliente = Cliente::find($alquiler->cliente_id);
        }
        
        return view('alquileres.show', compact('alquiler'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Alquiler $alquiler)
    {
        // Solo permitir editar alquileres pendientes
        if ($alquiler->estado !== 'PENDIENTE') {
            return redirect()->route('alquileres.index')
                ->with('error', 'Solo se pueden editar alquileres en estado PENDIENTE');
        }

        $alquiler->load(['detalles.traje.categoria']);
        $clientes = Cliente::activo()->orderBy('nombre_completo')->get();
        
        return view('alquileres.edit', compact('alquiler', 'clientes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Alquiler $alquiler)
    {
        // Solo permitir editar alquileres pendientes
        if ($alquiler->estado !== 'PENDIENTE') {
            return redirect()->route('alquileres.index')
                ->with('error', 'Solo se pueden editar alquileres en estado PENDIENTE');
        }

        $validated = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'fecha_alquiler' => 'required|date',
            'dias_alquiler' => 'required|integer|min:1',
            'garantia' => 'nullable|numeric|min:0',
            'descuento' => 'nullable|numeric|min:0',
            'observaciones' => 'nullable|string',
            'trajes' => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            $fechaAlquiler = Carbon::parse($validated['fecha_alquiler']);
            $diasAlquiler = (int)$validated['dias_alquiler'];
            $fechaLimite = $fechaAlquiler->copy()->addDays($diasAlquiler);

            // Procesar cambios en los trajes
            $subtotal = 0;
            foreach ($validated['trajes'] as $trajeId => $item) {
                if (!isset($item['cantidad'])) continue;
                
                $cantidad = (int)$item['cantidad'];
                $precio = (float)($item['precio_unitario'] ?? 0);
                
                // Buscar el detalle existente
                $detalle = $alquiler->detalles()->where('traje_id', $trajeId)->first();
                
                if ($detalle) {
                    $cantidadAnterior = $detalle->cantidad;
                    $diferencia = $cantidad - $cantidadAnterior;
                    
                    if ($cantidad > 0) {
                        // Actualizar cantidad
                        $detalle->cantidad = $cantidad;
                        $detalle->subtotal = $cantidad * $precio * $diasAlquiler;
                        $detalle->save();
                        
                        // Ajustar stock
                        if ($diferencia > 0) {
                            // Se agregaron más trajes, reducir stock
                            $detalle->traje->reducirStock($diferencia);
                        } elseif ($diferencia < 0) {
                            // Se redujeron trajes, aumentar stock
                            $detalle->traje->aumentarStock(abs($diferencia));
                        }
                        
                        $subtotal += $detalle->subtotal;
                    } else {
                        // Cantidad es 0, eliminar el detalle y devolver stock
                        $detalle->traje->aumentarStock($cantidadAnterior);
                        $detalle->delete();
                    }
                }
            }

            // Validar que al menos un traje tenga cantidad > 0
            if ($subtotal == 0) {
                DB::rollBack();
                return back()->withErrors(['trajes' => 'Debe tener al menos un traje con cantidad mayor a 0.'])->withInput();
            }

            $descuento = $validated['descuento'] ?? 0;
            $total = $subtotal - $descuento;

            $alquiler->update([
                'cliente_id' => $validated['cliente_id'],
                'fecha_alquiler' => $fechaAlquiler,
                'fecha_limite_devolucion' => $fechaLimite,
                'dias_alquiler' => $diasAlquiler,
                'garantia' => $validated['garantia'] ?? 0,
                'descuento' => $descuento,
                'subtotal' => $subtotal,
                'total' => $total,
                'observaciones' => $validated['observaciones'],
            ]);

            DB::commit();

            return redirect()->route('alquileres.index')
                ->with('success', 'Alquiler actualizado exitosamente');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al actualizar el alquiler: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Process return of alquiler
     */
    public function devolucion(Request $request, Alquiler $alquiler)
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
            
            // Actualizar detalles
            foreach ($validated['detalles'] as $item) {
                $detalle = DetalleAlquiler::findOrFail($item['detalle_id']);
                $detalle->update([
                    'estado_traje_devolucion' => $item['estado_devolucion'],
                    'observaciones' => $item['observaciones'] ?? $detalle->observaciones,
                ]);

                // Devolver stock
                $detalle->traje->aumentarStock($detalle->cantidad);
            }

            // Calcular mora
            $alquiler->actualizarMora();

            // Actualizar estado
            if ($alquiler->mora > 0) {
                $alquiler->estado = 'DEVUELTO_CON_MORA';
            } else {
                $alquiler->estado = 'DEVUELTO';
            }

            $alquiler->save();

            DB::commit();

            return redirect()->route('alquileres.show', $alquiler)
                ->with('success', 'Devolución procesada exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Activate alquiler (start rental)
     */
    public function activar(Alquiler $alquiler)
    {
        if ($alquiler->estado !== 'PENDIENTE') {
            return back()->withErrors(['error' => 'Solo se pueden activar alquileres pendientes.']);
        }

        $alquiler->estado = 'ACTIVO';
        $alquiler->save();

        return redirect()->route('alquileres.show', $alquiler)
            ->with('success', 'Alquiler activado exitosamente.');
    }

    /**
     * Cancel alquiler
     */
    public function cancelar(Request $request, Alquiler $alquiler)
    {
        if (!in_array($alquiler->estado, ['PENDIENTE'])) {
            return back()->withErrors(['error' => 'Solo se pueden cancelar alquileres pendientes.']);
        }

        DB::beginTransaction();
        try {
            // Devolver stock de todos los trajes
            foreach ($alquiler->detalles as $detalle) {
                $detalle->traje->aumentarStock($detalle->cantidad);
            }

            $alquiler->estado = 'CANCELADO';
            $alquiler->observaciones = ($alquiler->observaciones ?? '') . "\nCancelado: " . ($request->motivo ?? 'Sin motivo especificado');
            $alquiler->save();

            DB::commit();

            return redirect()->route('alquileres.index')
                ->with('success', 'Alquiler cancelado exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
