<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Alquiler;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Pago::with(['alquiler.cliente', 'usuario']);

        // Filtros
        if ($request->filled('tipo_pago')) {
            $query->where('tipo_pago', $request->tipo_pago);
        }

        if ($request->filled('metodo_pago')) {
            $query->where('metodo_pago', $request->metodo_pago);
        }

        // Búsqueda por número de recibo
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('numero_recibo', 'like', "%{$search}%");
        }

        // Rango de fechas
        if ($request->filled('fecha_inicio')) {
            $query->where('fecha_pago', '>=', $request->fecha_inicio);
        }

        if ($request->filled('fecha_fin')) {
            $query->where('fecha_pago', '<=', $request->fecha_fin);
        }

        $pagos = $query->orderBy('fecha_pago', 'desc')->paginate(15);
        $alquileres = Alquiler::with('cliente')
            ->whereIn('estado', ['PENDIENTE', 'ACTIVO', 'VENCIDO'])
            ->orderBy('fecha_alquiler', 'desc')
            ->get();

        return view('pagos.index', compact('pagos', 'alquileres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $alquiler = null;
        if ($request->filled('alquiler_id')) {
            $alquiler = Alquiler::with('cliente')->findOrFail($request->alquiler_id);
        }

        return view('pagos.create', compact('alquiler'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'alquiler_id' => 'required|exists:alquileres,id',
            'fecha_pago' => 'required|date',
            'monto' => 'required|numeric|min:0.01',
            'tipo_pago' => 'required|in:ALQUILER,MORA,GARANTIA,DEVOLUCION_GARANTIA',
            'metodo_pago' => 'required|in:EFECTIVO,TARJETA,TRANSFERENCIA,YAPE,PLIN,OTRO',
            'referencia_pago' => 'nullable|string|max:100',
            'observaciones' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();

        $pago = Pago::create($validated);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Pago registrado exitosamente. Recibo: ' . $pago->numero_recibo,
                'data' => $pago
            ]);
        }

        return redirect()->route('alquileres.show', $validated['alquiler_id'])
            ->with('success', 'Pago registrado exitosamente. Recibo: ' . $pago->numero_recibo);
    }

    /**
     * Display the specified resource.
     */
    public function show(Pago $pago)
    {
        $pago->load(['alquiler.cliente', 'usuario']);
        
        return view('pagos.show', compact('pago'));
    }

    /**
     * Generate payment receipt (PDF)
     */
    public function recibo(Pago $pago)
    {
        $pago->load(['alquiler.cliente', 'alquiler.detalles.traje', 'usuario']);
        
        // Aquí se puede implementar generación de PDF
        return view('pagos.recibo', compact('pago'));
    }
}
