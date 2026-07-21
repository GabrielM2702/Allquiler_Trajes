<?php

namespace App\Http\Controllers;

use App\Models\ConfiguracionEmpresa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ConfiguracionEmpresaController extends Controller
{
    /**
     * Display the configuration.
     */
    public function index()
    {
        $configuracion = ConfiguracionEmpresa::obtenerActiva();
        
        return view('configuracion-empresa.index', compact('configuracion'));
    }

    /**
     * Show the form for editing the configuration.
     */
    public function edit()
    {
        $configuracion = ConfiguracionEmpresa::obtenerActiva();
        
        return view('configuracion-empresa.edit', compact('configuracion'));
    }

    /**
     * Update the configuration in storage.
     */
    public function update(Request $request)
    {
        $configuracion = ConfiguracionEmpresa::obtenerActiva();

        $validated = $request->validate([
            'nombre_empresa' => 'required|string|max:150',
            'ruc' => 'nullable|string|max:11',
            'razon_social' => 'nullable|string|max:200',
            'direccion' => 'nullable|string',
            'telefono' => 'nullable|string|max:20',
            'celular' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:150',
            'facebook' => 'nullable|url',
            'instagram' => 'nullable|url',
            'tiktok' => 'nullable|url',
            'youtube' => 'nullable|url',
            'website' => 'nullable|url',
            'horario_atencion' => 'nullable|string',
            'dias_atencion' => 'nullable|string',
            'slogan' => 'nullable|string',
            'descripcion' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Manejar la subida del logo
        if ($request->hasFile('logo')) {
            // Eliminar el logo anterior si existe
            if ($configuracion->logo && file_exists(public_path($configuracion->logo))) {
                unlink(public_path($configuracion->logo));
            }

            // Guardar el nuevo logo
            $file = $request->file('logo');
            $filename = 'logo.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $validated['logo'] = 'images/' . $filename;
        }

        $configuracion->update($validated);

        return redirect()->route('configuracion-empresa.index')
            ->with('success', 'Configuración actualizada exitosamente.');
    }

    /**
     * Remove the logo.
     */
    public function removeLogo()
    {
        $configuracion = ConfiguracionEmpresa::obtenerActiva();

        if ($configuracion->logo && file_exists(public_path($configuracion->logo))) {
            unlink(public_path($configuracion->logo));
        }

        $configuracion->logo = null;
        $configuracion->save();

        return redirect()->route('configuracion-empresa.index')
            ->with('success', 'Logo eliminado exitosamente.');
    }
}
