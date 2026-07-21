<?php

namespace App\Http\Controllers;

use App\Models\Traje;
use App\Models\Categoria;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrajeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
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
        
        // Filtros de ubicación geográfica
        if ($request->filled('region_id')) {
            $query->where('region_id', $request->region_id);
        }
        
        if ($request->filled('provincia_id')) {
            $query->where('provincia_id', $request->provincia_id);
        }
        
        if ($request->filled('distrito_id')) {
            $query->where('distrito_id', $request->distrito_id);
        }

        // Búsqueda
        if ($request->filled('buscar')) {
            $search = $request->buscar;
            $query->where(function($q) use ($search) {
                $q->where('codigo', 'like', "%{$search}%")
                  ->orWhere('nombre', 'like', "%{$search}%")
                  ->orWhere('descripcion', 'like', "%{$search}%");
            });
        }

        $trajes = $query->activo()->paginate(12); // Aumentado de 15 a 12 para mejor visualización en grid de 4 columnas
        $categorias = Categoria::activo()->get();
        $regiones = Region::activo()->orderBy('nombre')->get();
        
        // Cargar provincias y distritos si están seleccionados
        $provincias = collect();
        $distritos = collect();
        
        if ($request->filled('region_id')) {
            $provincias = \App\Models\Provincia::where('region_id', $request->region_id)
                ->activo()
                ->orderBy('nombre')
                ->get();
        }
        
        if ($request->filled('provincia_id')) {
            $distritos = \App\Models\Distrito::where('provincia_id', $request->provincia_id)
                ->activo()
                ->orderBy('nombre')
                ->get();
        }

        return view('trajes.index', compact('trajes', 'categorias', 'regiones', 'provincias', 'distritos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias = Categoria::activo()->get();
        $regiones = Region::activo()->get();
        
        return view('trajes.create', compact('categorias', 'regiones'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'categoria_id' => 'required|exists:categorias,id',
            'precio_alquiler_dia' => 'required|numeric|min:0',
            'stock_total' => 'required|integer|min:1',
            'talla' => 'nullable|string|max:20',
            'color' => 'nullable|string|max:50',
            'estado' => 'required|in:DISPONIBLE,ALQUILADO,MANTENIMIENTO,RETIRADO',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $validated['stock_disponible'] = $validated['stock_total'];
        $validated['codigo'] = 'TRJ-' . str_pad(Traje::max('id') + 1, 6, '0', STR_PAD_LEFT);

        // Manejar la imagen
        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $nombreImagen = time() . '_' . uniqid() . '.' . $imagen->getClientOriginalExtension();
            $imagen->storeAs('trajes', $nombreImagen, 'public');
            $validated['imagen'] = 'trajes/' . $nombreImagen;
        }

        $traje = Traje::create($validated);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Traje registrado exitosamente',
                'data' => $traje
            ]);
        }

        return redirect()->route('trajes.index')
            ->with('success', 'Traje registrado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Traje $traje)
    {
        if (request()->expectsJson() || request()->ajax()) {
            return response()->json($traje->load('categoria'));
        }
        
        $traje->load(['categoria', 'region', 'provincia', 'distrito', 'mantenimientos.usuario']);
        
        return view('trajes.show', compact('traje'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Traje $traje)
    {
        $categorias = Categoria::activo()->get();
        $regiones = Region::activo()->get();
        
        return view('trajes.edit', compact('traje', 'categorias', 'regiones'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Traje $traje)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'categoria_id' => 'required|exists:categorias,id',
            'precio_alquiler_dia' => 'required|numeric|min:0',
            'stock_total' => 'required|integer|min:1',
            'talla' => 'nullable|string|max:20',
            'color' => 'nullable|string|max:50',
            'estado' => 'required|in:DISPONIBLE,ALQUILADO,MANTENIMIENTO,RETIRADO',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Manejar la imagen
        if ($request->hasFile('imagen')) {
            // Eliminar imagen anterior si existe
            if ($traje->imagen && \Storage::disk('public')->exists($traje->imagen)) {
                \Storage::disk('public')->delete($traje->imagen);
            }
            
            $imagen = $request->file('imagen');
            $nombreImagen = time() . '_' . uniqid() . '.' . $imagen->getClientOriginalExtension();
            $imagen->storeAs('trajes', $nombreImagen, 'public');
            $validated['imagen'] = 'trajes/' . $nombreImagen;
        }

        $traje->update($validated);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Traje actualizado exitosamente',
                'data' => $traje->fresh() // Recargar el modelo para obtener todos los campos actualizados
            ]);
        }

        return redirect()->route('trajes.index')
            ->with('success', 'Traje actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Traje $traje)
    {
        // Verificar que no tenga alquileres activos
        if ($traje->detallesAlquiler()->whereHas('alquiler', function($q) {
            $q->whereIn('estado', ['PENDIENTE', 'ACTIVO']);
        })->exists()) {
            return redirect()->route('trajes.index')
                ->with('error', 'No se puede eliminar el traje porque tiene alquileres activos.');
        }

        $traje->activo = false;
        $traje->estado = 'BAJA';
        $traje->save();

        return redirect()->route('trajes.index')
            ->with('success', 'Traje dado de baja exitosamente.');
    }

    /**
     * Get available stock for a traje
     */
    public function checkStock(Traje $traje)
    {
        return response()->json([
            'stock_total' => $traje->stock_total,
            'stock_disponible' => $traje->stock_disponible,
            'disponible' => $traje->estaDisponible(),
        ]);
    }
}
