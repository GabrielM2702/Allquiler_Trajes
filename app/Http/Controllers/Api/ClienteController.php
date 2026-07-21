<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Cliente::query();

        // Búsqueda
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('dni', 'like', "%{$search}%")
                  ->orWhere('nombres', 'like', "%{$search}%")
                  ->orWhere('apellidos', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $perPage = $request->get('per_page', 15);
        $clientes = $query->activo()->paginate($perPage);

        return response()->json($clientes);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'dni' => 'required|string|max:20|unique:clientes,dni',
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'email' => 'nullable|email|max:150',
            'telefono' => 'required|string|max:20',
            'celular' => 'nullable|string|max:20',
            'direccion' => 'nullable|string',
            'fecha_nacimiento' => 'nullable|date|before:today',
            'observaciones' => 'nullable|string',
        ]);

        $cliente = Cliente::create($validated);

        return response()->json([
            'message' => 'Cliente creado exitosamente',
            'data' => $cliente
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Cliente $cliente): JsonResponse
    {
        return response()->json($cliente);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cliente $cliente): JsonResponse
    {
        $validated = $request->validate([
            'dni' => 'required|string|max:20|unique:clientes,dni,' . $cliente->id,
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'email' => 'nullable|email|max:150',
            'telefono' => 'required|string|max:20',
            'celular' => 'nullable|string|max:20',
            'direccion' => 'nullable|string',
            'fecha_nacimiento' => 'nullable|date|before:today',
            'observaciones' => 'nullable|string',
            'activo' => 'boolean',
        ]);

        $cliente->update($validated);

        return response()->json([
            'message' => 'Cliente actualizado exitosamente',
            'data' => $cliente
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cliente $cliente): JsonResponse
    {
        if ($cliente->alquileres()->whereIn('estado', ['PENDIENTE', 'ACTIVO'])->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar el cliente porque tiene alquileres activos'
            ], 422);
        }

        $cliente->activo = false;
        $cliente->save();

        return response()->json([
            'message' => 'Cliente desactivado exitosamente'
        ]);
    }

    /**
     * Check eligibility to rent
     */
    public function checkElegibilidad(Cliente $cliente): JsonResponse
    {
        return response()->json([
            'puede_alquilar' => $cliente->puedeAlquilar(),
            'tiene_mora' => $cliente->tieneMoraPendiente(),
            'alquileres_activos' => $cliente->alquileres_activos,
            'activo' => $cliente->activo,
            'mensaje' => $cliente->puedeAlquilar() 
                ? 'Cliente elegible para alquilar' 
                : 'Cliente tiene mora pendiente o está inactivo',
        ]);
    }

    /**
     * Get client rental history
     */
    public function historial(Cliente $cliente): JsonResponse
    {
        $alquileres = $cliente->alquileres()
            ->with(['detalles.traje', 'pagos'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json($alquileres);
    }

    /**
     * Get active rentals
     */
    public function alquileresActivos(Cliente $cliente): JsonResponse
    {
        $alquileres = $cliente->alquileres()
            ->whereIn('estado', ['PENDIENTE', 'ACTIVO'])
            ->with(['detalles.traje'])
            ->get();

        return response()->json($alquileres);
    }
}
