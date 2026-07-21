<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Traje;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TrajeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Traje::with(['categoria', 'region', 'provincia', 'distrito']);

        // Filtros
        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->categoria_id);
        }

        if ($request->filled('talla')) {
            $query->where('talla', $request->talla);
        }

        if ($request->filled('genero')) {
            $query->where('genero', $request->genero);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('disponible')) {
            $query->disponible();
        }

        // Búsqueda
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('codigo', 'like', "%{$search}%")
                  ->orWhere('nombre', 'like', "%{$search}%");
            });
        }

        $perPage = $request->get('per_page', 15);
        $trajes = $query->activo()->paginate($perPage);

        return response()->json($trajes);
    }

    /**
     * Get available trajes (public endpoint)
     */
    public function disponibles(Request $request): JsonResponse
    {
        $query = Traje::disponible()
            ->activo()
            ->with(['categoria', 'region']);

        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->categoria_id);
        }

        $trajes = $query->paginate(20);

        return response()->json($trajes);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'codigo' => 'required|string|max:50|unique:trajes,codigo',
            'nombre' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'categoria_id' => 'required|exists:categorias,id',
            'region_id' => 'nullable|exists:regiones,id',
            'provincia_id' => 'nullable|exists:provincias,id',
            'distrito_id' => 'nullable|exists:distritos,id',
            'talla' => 'required|in:XXS,XS,S,M,L,XL,XXL,XXXL,UNICA',
            'genero' => 'required|in:MASCULINO,FEMENINO,UNISEX',
            'precio_alquiler_dia' => 'required|numeric|min:0',
            'stock_total' => 'required|integer|min:1',
        ]);

        $validated['stock_disponible'] = $validated['stock_total'];
        $traje = Traje::create($validated);

        return response()->json([
            'message' => 'Traje creado exitosamente',
            'data' => $traje->load(['categoria', 'region', 'provincia', 'distrito'])
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Traje $traje): JsonResponse
    {
        $traje->load(['categoria', 'region', 'provincia', 'distrito', 'mantenimientos']);

        return response()->json($traje);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Traje $traje): JsonResponse
    {
        $validated = $request->validate([
            'codigo' => 'required|string|max:50|unique:trajes,codigo,' . $traje->id,
            'nombre' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'categoria_id' => 'required|exists:categorias,id',
            'precio_alquiler_dia' => 'required|numeric|min:0',
            'stock_total' => 'required|integer|min:1',
            'estado' => 'required|in:DISPONIBLE,ALQUILADO,MANTENIMIENTO,BAJA',
            'activo' => 'boolean',
        ]);

        $traje->update($validated);

        return response()->json([
            'message' => 'Traje actualizado exitosamente',
            'data' => $traje
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Traje $traje): JsonResponse
    {
        if ($traje->detallesAlquiler()->whereHas('alquiler', function($q) {
            $q->whereIn('estado', ['PENDIENTE', 'ACTIVO']);
        })->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar el traje porque tiene alquileres activos'
            ], 422);
        }

        $traje->activo = false;
        $traje->estado = 'BAJA';
        $traje->save();

        return response()->json([
            'message' => 'Traje dado de baja exitosamente'
        ]);
    }

    /**
     * Check stock availability
     */
    public function checkStock(Traje $traje): JsonResponse
    {
        return response()->json([
            'stock_total' => $traje->stock_total,
            'stock_disponible' => $traje->stock_disponible,
            'disponible' => $traje->estaDisponible(),
            'estado' => $traje->estado
        ]);
    }

    /**
     * Update stock manually
     */
    public function actualizarStock(Request $request, Traje $traje): JsonResponse
    {
        $validated = $request->validate([
            'accion' => 'required|in:aumentar,reducir',
            'cantidad' => 'required|integer|min:1',
        ]);

        if ($validated['accion'] === 'aumentar') {
            $traje->aumentarStock($validated['cantidad']);
            $mensaje = 'Stock aumentado';
        } else {
            if (!$traje->reducirStock($validated['cantidad'])) {
                return response()->json([
                    'message' => 'Stock insuficiente'
                ], 422);
            }
            $mensaje = 'Stock reducido';
        }

        return response()->json([
            'message' => $mensaje,
            'stock_disponible' => $traje->stock_disponible
        ]);
    }
}
