<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TrajeController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\AlquilerController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Ruta de autenticación básica
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Ruta para obtener detalles de un alquiler (sin autenticación para modal)
Route::get('/alquileres/{alquiler}/detalle', [AlquilerController::class, 'detalle']);

// Obtener configuración de mora activa
Route::get('/configuracion-mora', function() {
    $config = \App\Models\ConfiguracionMora::obtenerActiva();
    if (!$config) {
        return response()->json([
            'error' => 'No hay configuración de mora activa',
            'tipo_calculo' => 'FIJO',
            'monto_mora_diario' => 0,
            'dias_gracia' => 0
        ]);
    }
    return response()->json($config);
});

// Rutas públicas para consultas rápidas
Route::get('/clientes/{cliente}', [ClienteController::class, 'show']);
Route::get('/trajes/{traje}', [TrajeController::class, 'show']);

// Rutas para provincias y distritos (simplificadas)
Route::get('/provincias/{region}', function($regionId) {
    return \App\Models\Provincia::where('region_id', $regionId)->get();
});
Route::get('/distritos/{provincia}', function($provinciaId) {
    return \App\Models\Distrito::where('provincia_id', $provinciaId)->get();
});
