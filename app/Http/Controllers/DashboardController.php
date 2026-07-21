<?php

namespace App\Http\Controllers;

use App\Models\Alquiler;
use App\Models\Cliente;
use App\Models\Traje;
use App\Models\Pago;
use App\Models\Mantenimiento;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with statistics.
     */
    public function index()
    {
        // Estadísticas generales con valores por defecto
        $estadisticas = [
            // Alquileres
            'alquileres_activos' => 0,
            'alquileres_pendientes' => 0,
            'alquileres_vencidos' => 0,
            'alquileres_hoy' => 0,
            'alquileres_mes' => 0,

            // Trajes
            'trajes_disponibles' => 0,
            'trajes_alquilados' => 0,
            'trajes_mantenimiento' => 0,
            'trajes_total' => 0,

            // Clientes
            'clientes_total' => 0,
            'clientes_con_mora' => 0,

            // Mantenimientos
            'mantenimientos_pendientes' => 0,
            'mantenimientos_en_proceso' => 0,

            // Financiero
            'ingresos_hoy' => 0,
            'ingresos_mes' => 0,
            'mora_pendiente' => 0,
        ];

        // Intentar obtener estadísticas reales
        try {
            $estadisticas['alquileres_activos'] = Alquiler::activo()->count();
            $estadisticas['alquileres_pendientes'] = Alquiler::pendiente()->count();
            $estadisticas['alquileres_vencidos'] = Alquiler::vencido()->count();
            $estadisticas['trajes_disponibles'] = Traje::disponible()->count();
            $estadisticas['trajes_total'] = Traje::activo()->count();
            $estadisticas['clientes_total'] = Cliente::activo()->count();
        } catch (\Exception $e) {
            // Si hay error, usamos los valores por defecto (0)
        }

        return view('dashboard', compact('estadisticas'));
    }

    /**
     * Get statistics for AJAX calls
     */
    public function estadisticas()
    {
        return response()->json([
            'alquileres_activos' => Alquiler::activo()->count(),
            'alquileres_vencidos' => Alquiler::vencido()->count(),
            'trajes_disponibles' => Traje::disponible()->count(),
            'mora_pendiente' => Alquiler::activo()->sum('mora'),
            'ingresos_hoy' => Pago::whereDate('fecha_pago', today())
                ->where('tipo_pago', 'ALQUILER')
                ->sum('monto'),
        ]);
    }
}
