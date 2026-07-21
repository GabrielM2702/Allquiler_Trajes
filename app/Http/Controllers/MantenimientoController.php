<?php

namespace App\Http\Controllers;

use App\Models\Mantenimiento;
use App\Models\Traje;
use Illuminate\Http\Request;

class MantenimientoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Mantenimiento::with(['traje', 'usuario']);

        // Filtros
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        if ($request->filled('traje_id')) {
            $query->where('traje_id', $request->traje_id);
        }

        $mantenimientos = $query->orderBy('fecha_mantenimiento', 'desc')
            ->paginate(15);

        $trajes = Traje::activo()->orderBy('nombre')->get();

        return view('mantenimientos.index', compact('mantenimientos', 'trajes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $trajes = Traje::activo()->get();
        $trajeSeleccionado = null;

        if ($request->filled('traje_id')) {
            $trajeSeleccionado = Traje::find($request->traje_id);
        }

        return view('mantenimientos.create', compact('trajes', 'trajeSeleccionado'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'traje_id' => 'required|exists:trajes,id',
                'tipo_mantenimiento' => 'required|in:LIMPIEZA,REPARACION,REVISION,OTRO',
                'fecha_inicio' => 'required|date',
                'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
                'descripcion_problema' => 'required|string',
                'solucion' => 'nullable|string',
                'costo_mantenimiento' => 'required|numeric|min:0',
                'estado' => 'required|in:PENDIENTE,EN_PROCESO,COMPLETADO',
            ]);

            // Mapear campos del formulario a nombres de BD
            $data = [
                'traje_id' => $validated['traje_id'],
                'tipo' => $validated['tipo_mantenimiento'],
                'fecha_mantenimiento' => $validated['fecha_inicio'],
                'fecha_completado' => $validated['fecha_fin'] ?? null,
                'descripcion' => $validated['descripcion_problema'],
                'costo' => $validated['costo_mantenimiento'],
                'estado' => $validated['estado'],
                'observaciones' => $validated['solucion'] ?? null,
                'user_id' => auth()->id(),
            ];

            $mantenimiento = Mantenimiento::create($data);

            // Actualizar estado del traje si es necesario
            if ($validated['estado'] === 'EN_PROCESO') {
                $traje = Traje::find($validated['traje_id']);
                $traje->estado = 'MANTENIMIENTO';
                $traje->save();
            }

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Mantenimiento registrado exitosamente',
                    'data' => $mantenimiento
                ]);
            }

            return redirect()->route('mantenimientos.index')
                ->with('success', 'Mantenimiento registrado exitosamente.');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            \Log::error('Error al crear mantenimiento: ' . $e->getMessage());
            
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al guardar: ' . $e->getMessage()
                ], 500);
            }
            
            return back()->with('error', 'Error al guardar el mantenimiento');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Mantenimiento $mantenimiento)
    {
        try {
            $mantenimiento->load('traje');
            
            if (request()->expectsJson() || request()->ajax()) {
                \Log::info('Mantenimiento show API:', ['id' => $mantenimiento->id, 'traje_id' => $mantenimiento->traje_id]);
                
                // Formatear las fechas para el frontend
                $data = $mantenimiento->toArray();
                $data['fecha_mantenimiento'] = $mantenimiento->fecha_mantenimiento ? $mantenimiento->fecha_mantenimiento->format('Y-m-d') : null;
                $data['fecha_completado'] = $mantenimiento->fecha_completado ? $mantenimiento->fecha_completado->format('Y-m-d') : null;
                
                return response()->json($data);
            }
            
            $mantenimiento->load('usuario');
            
            return view('mantenimientos.show', compact('mantenimiento'));
        } catch (\Exception $e) {
            \Log::error('Error en show mantenimiento: ' . $e->getMessage());
            
            if (request()->expectsJson() || request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al cargar el mantenimiento: ' . $e->getMessage()
                ], 500);
            }
            
            abort(500, 'Error al cargar el mantenimiento');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mantenimiento $mantenimiento)
    {
        $validated = $request->validate([
            'tipo_mantenimiento' => 'required|in:LIMPIEZA,REPARACION,REVISION,OTRO',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'descripcion_problema' => 'required|string',
            'solucion' => 'nullable|string',
            'costo_mantenimiento' => 'required|numeric|min:0',
            'estado' => 'required|in:PENDIENTE,EN_PROCESO,COMPLETADO',
        ]);

        // Mapear campos del formulario a nombres de BD
        $data = [
            'tipo' => $validated['tipo_mantenimiento'],
            'fecha_mantenimiento' => $validated['fecha_inicio'],
            'fecha_completado' => $validated['fecha_fin'] ?? null,
            'descripcion' => $validated['descripcion_problema'],
            'costo' => $validated['costo_mantenimiento'],
            'estado' => $validated['estado'],
            'observaciones' => $validated['solucion'] ?? null,
        ];

        $estadoAnterior = $mantenimiento->estado;
        $mantenimiento->update($data);

        // Actualizar estado del traje
        $traje = $mantenimiento->traje;
        if ($validated['estado'] === 'COMPLETADO' && $estadoAnterior !== 'COMPLETADO') {
            $traje->estado = 'DISPONIBLE';
            $traje->save();
        } elseif ($validated['estado'] === 'EN_PROCESO' && $estadoAnterior === 'PENDIENTE') {
            $traje->estado = 'MANTENIMIENTO';
            $traje->save();
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Mantenimiento actualizado exitosamente',
                'data' => $mantenimiento
            ]);
        }

        return redirect()->route('mantenimientos.index')
            ->with('success', 'Mantenimiento actualizado exitosamente.');
    }

    /**
     * Quick status change
     */
    public function cambiarEstado(Request $request, Mantenimiento $mantenimiento)
    {
        $validated = $request->validate([
            'estado' => 'required|in:PENDIENTE,EN_PROCESO,COMPLETADO',
        ]);

        if ($validated['estado'] === 'COMPLETADO') {
            $mantenimiento->marcarCompletado();
        } elseif ($validated['estado'] === 'EN_PROCESO') {
            $mantenimiento->marcarEnProceso();
        } else {
            $mantenimiento->estado = $validated['estado'];
            $mantenimiento->save();
        }

        return redirect()->route('mantenimientos.index')
            ->with('success', 'Estado actualizado exitosamente.');
    }
}
