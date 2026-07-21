<?php

namespace App\Http\Controllers;

use App\Models\ConfiguracionMora;
use Illuminate\Http\Request;

class ConfiguracionMoraController extends Controller
{
    /**
     * Display current configuration.
     */
    public function index()
    {
        $configuraciones = ConfiguracionMora::orderBy('created_at', 'desc')->paginate(10);
        $activa = ConfiguracionMora::obtenerActiva();

        return view('configuracion-mora.index', compact('configuraciones', 'activa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('configuracion-mora.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'monto_mora_diario' => 'required|numeric|min:0',
            'tipo_calculo' => 'required|in:FIJO,PORCENTAJE',
            'porcentaje' => 'nullable|required_if:tipo_calculo,PORCENTAJE|numeric|min:0|max:100',
            'dias_gracia' => 'required|integer|min:0',
            'activo' => 'boolean',
        ]);

        // Si no es porcentaje, limpiar el valor
        if ($validated['tipo_calculo'] === 'FIJO') {
            $validated['porcentaje'] = null;
        }

        $configuracion = ConfiguracionMora::create($validated);

        return redirect()->route('configuracion-mora.index')
            ->with('success', 'Configuración de mora creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ConfiguracionMora $configuracionMora)
    {
        return view('configuracion-mora.show', compact('configuracionMora'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ConfiguracionMora $configuracionMora)
    {
        return view('configuracion-mora.edit', compact('configuracionMora'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ConfiguracionMora $configuracionMora)
    {
        $validated = $request->validate([
            'monto_mora_diario' => 'required|numeric|min:0',
            'tipo_calculo' => 'required|in:FIJO,PORCENTAJE',
            'porcentaje' => 'nullable|required_if:tipo_calculo,PORCENTAJE|numeric|min:0|max:100',
            'dias_gracia' => 'required|integer|min:0',
            'activo' => 'boolean',
        ]);

        // Si no es porcentaje, limpiar el valor
        if ($validated['tipo_calculo'] === 'FIJO') {
            $validated['porcentaje'] = null;
        }

        $configuracionMora->update($validated);

        return redirect()->route('configuracion-mora.index')
            ->with('success', 'Configuración de mora actualizada exitosamente.');
    }

    /**
     * Activate a specific configuration
     */
    public function activar(ConfiguracionMora $configuracionMora)
    {
        $configuracionMora->activo = true;
        $configuracionMora->save();

        return redirect()->route('configuracion-mora.index')
            ->with('success', 'Configuración activada exitosamente.');
    }
}
