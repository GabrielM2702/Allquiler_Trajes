<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Cliente::query();

        // Búsqueda
        if ($request->filled('buscar')) {
            $search = $request->buscar;
            $query->where(function($q) use ($search) {
                $q->where('documento', 'like', "%{$search}%")
                  ->orWhere('nombre_completo', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('telefono', 'like', "%{$search}%");
            });
        }

        // Filtro por tipo de documento
        if ($request->filled('tipo_documento')) {
            $query->where('tipo_documento', $request->tipo_documento);
        }

        // Filtro por estado
        if ($request->filled('activo')) {
            $query->where('activo', $request->activo);
        }

        $clientes = $query->activo()
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // Cargar regiones para los modales
        $regiones = \App\Models\Region::orderBy('nombre')->get();

        return view('clientes.index', compact('clientes', 'regiones'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $regiones = \App\Models\Region::orderBy('nombre')->get();
        return view('clientes.create', compact('regiones'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'tipo_documento' => 'required|in:DNI,RUC,PASAPORTE',
            'documento' => 'required|string|max:20|unique:clientes,documento',
            'telefono' => 'required|string|max:20',
            'email' => 'nullable|email|max:150',
            'direccion' => 'nullable|string',
            'fecha_nacimiento' => 'nullable|date|before:today',
            'distrito_id' => 'nullable|exists:distritos,id',
        ]);

        $cliente = Cliente::create($validated);

        // Return JSON for AJAX requests
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Cliente registrado exitosamente',
                'data' => $cliente
            ]);
        }

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente registrado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cliente $cliente)
    {
        $cliente->load(['alquileres.detalles.traje', 'alquileres.pagos', 'distrito.provincia.region']);
        
        $estadisticas = [
            'total_alquileres' => $cliente->total_alquileres,
            'alquileres_activos' => $cliente->alquileres_activos,
            'total_gastado' => $cliente->total_gastado,
            'tiene_mora' => $cliente->tieneMoraPendiente(),
        ];

        // Return JSON for AJAX requests
        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'cliente' => $cliente,
                'estadisticas' => $estadisticas
            ]);
        }

        return view('clientes.show', compact('cliente', 'estadisticas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cliente $cliente)
    {
        $regiones = \App\Models\Region::orderBy('nombre')->get();
        return view('clientes.edit', compact('cliente', 'regiones'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cliente $cliente)
    {
        $validated = $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'tipo_documento' => 'required|in:DNI,RUC,PASAPORTE',
            'documento' => 'required|string|max:20|unique:clientes,documento,' . $cliente->id,
            'telefono' => 'required|string|max:20',
            'email' => 'nullable|email|max:150',
            'direccion' => 'nullable|string',
            'fecha_nacimiento' => 'nullable|date|before:today',
            'distrito_id' => 'nullable|exists:distritos,id',
            'activo' => 'boolean',
        ]);

        $cliente->update($validated);

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cliente $cliente)
    {
        // Verificar que no tenga alquileres activos
        if ($cliente->alquileres()->whereIn('estado', ['PENDIENTE', 'ACTIVO'])->exists()) {
            return redirect()->route('clientes.index')
                ->with('error', 'No se puede eliminar el cliente porque tiene alquileres activos.');
        }

        $cliente->activo = false;
        $cliente->save();

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente desactivado exitosamente.');
    }

    /**
     * Check if cliente can rent
     */
    public function checkElegibilidad(Cliente $cliente)
    {
        return response()->json([
            'puede_alquilar' => $cliente->puedeAlquilar(),
            'tiene_mora' => $cliente->tieneMoraPendiente(),
            'alquileres_activos' => $cliente->alquileres_activos,
            'mensaje' => $cliente->puedeAlquilar() 
                ? 'Cliente elegible para alquilar' 
                : 'Cliente tiene mora pendiente o está inactivo',
        ]);
    }
}
