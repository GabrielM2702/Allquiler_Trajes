<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TrajeController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\AlquilerController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\MantenimientoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ConfiguracionMoraController;
use App\Http\Controllers\ConfiguracionEmpresaController;

// Redirigir a login
Route::get('/', function () {
    return redirect()->route('login');
});

// Rutas de autenticación
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Rutas protegidas (requieren autenticación)
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/estadisticas', [DashboardController::class, 'estadisticas'])->name('dashboard.estadisticas');

    // Gestión de Trajes
    Route::resource('trajes', TrajeController::class);
    Route::get('/trajes/{traje}/stock', [TrajeController::class, 'checkStock'])->name('trajes.stock');

    // Gestión de Clientes
    Route::resource('clientes', ClienteController::class);
    Route::get('/clientes/{cliente}/elegibilidad', [ClienteController::class, 'checkElegibilidad'])->name('clientes.elegibilidad');

    // Gestión de Alquileres
    Route::resource('alquileres', AlquilerController::class)->parameters([
        'alquileres' => 'alquiler'
    ]);
    Route::post('/alquileres/{alquiler}/activar', [AlquilerController::class, 'activar'])->name('alquileres.activar');
    Route::post('/alquileres/{alquiler}/devolucion', [AlquilerController::class, 'devolucion'])->name('alquileres.devolucion');
    Route::post('/alquileres/{alquiler}/cancelar', [AlquilerController::class, 'cancelar'])->name('alquileres.cancelar');

    // Gestión de Pagos
    Route::resource('pagos', PagoController::class)->only(['index', 'create', 'store', 'show']);
    Route::get('/pagos/{pago}/recibo', [PagoController::class, 'recibo'])->name('pagos.recibo');

    // Gestión de Mantenimientos
    Route::resource('mantenimientos', MantenimientoController::class)->except(['destroy', 'edit']);
    Route::post('/mantenimientos/{mantenimiento}/estado', [MantenimientoController::class, 'cambiarEstado'])->name('mantenimientos.cambiar-estado');

    // Gestión de Categorías
    Route::resource('categorias', CategoriaController::class);

    // Configuración de Empresa
    Route::get('/configuracion-empresa', [ConfiguracionEmpresaController::class, 'index'])->name('configuracion-empresa.index');
    Route::get('/configuracion-empresa/editar', [ConfiguracionEmpresaController::class, 'edit'])->name('configuracion-empresa.edit');
    Route::put('/configuracion-empresa', [ConfiguracionEmpresaController::class, 'update'])->name('configuracion-empresa.update');
    Route::delete('/configuracion-empresa/logo', [ConfiguracionEmpresaController::class, 'removeLogo'])->name('configuracion-empresa.remove-logo');
});
