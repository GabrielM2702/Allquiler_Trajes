@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid py-4">
    <!-- Welcome Card -->
    <div class="card bg-dark-card border-gold mb-4">
        <div class="card-body p-4">
            <h1 class="text-gold mb-2">¡Bienvenido, {{ Auth::user()->name }}! 👋</h1>
            <p class="text-light-gray mb-0">Sistema de gestión integral para alquiler de vestimentas típicas de danzas peruanas</p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-dark-card border-gold h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon me-3" style="width: 70px; height: 70px; border-radius: 50%; background: linear-gradient(135deg, #D4A017 0%, #F4C542 100%); display: flex; align-items: center; justify-content: center; font-size: 2rem;">
                        📦
                    </div>
                    <div>
                        <h3 class="text-gold mb-1" style="font-size: 2rem;">{{ $estadisticas['alquileres_activos'] ?? 0 }}</h3>
                        <p class="text-light-gray mb-0">Alquileres Activos</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-dark-card border-gold h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon me-3" style="width: 70px; height: 70px; border-radius: 50%; background: linear-gradient(135deg, #2E7D32 0%, #4CAF50 100%); display: flex; align-items: center; justify-content: center; font-size: 2rem; color: white;">
                        👔
                    </div>
                    <div>
                        <h3 class="text-success mb-1" style="font-size: 2rem;">{{ $estadisticas['trajes_disponibles'] ?? 0 }}</h3>
                        <p class="text-light-gray mb-0">Trajes Disponibles</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-dark-card border-gold h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon me-3" style="width: 70px; height: 70px; border-radius: 50%; background: linear-gradient(135deg, #FB8C00 0%, #FFA726 100%); display: flex; align-items: center; justify-content: center; font-size: 2rem; color: white;">
                        👥
                    </div>
                    <div>
                        <h3 class="text-warning mb-1" style="font-size: 2rem;">{{ $estadisticas['clientes_total'] ?? 0 }}</h3>
                        <p class="text-light-gray mb-0">Clientes Registrados</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-dark-card border-gold h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon me-3" style="width: 70px; height: 70px; border-radius: 50%; background: linear-gradient(135deg, #D32F2F 0%, #F44336 100%); display: flex; align-items: center; justify-content: center; font-size: 2rem; color: white;">
                        ⚠️
                    </div>
                    <div>
                        <h3 class="text-danger mb-1" style="font-size: 2rem;">{{ $estadisticas['alquileres_vencidos'] ?? 0 }}</h3>
                        <p class="text-light-gray mb-0">Alquileres Vencidos</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card bg-dark-card border-gold">
        <div class="card-header bg-dark-panel border-gold">
            <h4 class="text-gold mb-0">
                <i class="fas fa-bolt me-2"></i>Acciones Rápidas
            </h4>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4 col-sm-6">
                    <a href="{{ route('alquileres.index') }}" class="btn btn-gold w-100 py-3 d-flex align-items-center justify-content-center gap-2" style="font-size: 1.1rem;">
                        <i class="fas fa-plus-circle fa-lg"></i>
                        <span>Nuevo Alquiler</span>
                    </a>
                </div>
                <div class="col-md-4 col-sm-6">
                    <a href="{{ route('clientes.index') }}" class="btn btn-gold w-100 py-3 d-flex align-items-center justify-content-center gap-2" style="font-size: 1.1rem;">
                        <i class="fas fa-user-plus fa-lg"></i>
                        <span>Nuevo Cliente</span>
                    </a>
                </div>
                <div class="col-md-4 col-sm-6">
                    <a href="{{ route('trajes.index') }}" class="btn btn-gold w-100 py-3 d-flex align-items-center justify-content-center gap-2" style="font-size: 1.1rem;">
                        <i class="fas fa-tshirt fa-lg"></i>
                        <span>Nuevo Traje</span>
                    </a>
                </div>
                <div class="col-md-4 col-sm-6">
                    <a href="{{ route('alquileres.index') }}" class="btn btn-outline-gold w-100 py-3 d-flex align-items-center justify-content-center gap-2" style="font-size: 1.1rem;">
                        <i class="fas fa-list fa-lg"></i>
                        <span>Ver Alquileres</span>
                    </a>
                </div>
                <div class="col-md-4 col-sm-6">
                    <a href="{{ route('clientes.index') }}" class="btn btn-outline-gold w-100 py-3 d-flex align-items-center justify-content-center gap-2" style="font-size: 1.1rem;">
                        <i class="fas fa-users fa-lg"></i>
                        <span>Ver Clientes</span>
                    </a>
                </div>
                <div class="col-md-4 col-sm-6">
                    <a href="{{ route('trajes.index') }}" class="btn btn-outline-gold w-100 py-3 d-flex align-items-center justify-content-center gap-2" style="font-size: 1.1rem;">
                        <i class="fas fa-th-large fa-lg"></i>
                        <span>Ver Trajes</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Stats Row -->
    <div class="row mt-4">
        <div class="col-md-6 mb-3">
            <div class="card bg-dark-card border-gold h-100">
                <div class="card-header bg-dark-panel border-gold">
                    <h5 class="text-gold mb-0">
                        <i class="fas fa-chart-line me-2"></i>Resumen de Alquileres
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom border-dark">
                        <span class="text-light">Pendientes:</span>
                        <span class="badge bg-warning text-dark fs-6">{{ $estadisticas['alquileres_pendientes'] ?? 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom border-dark">
                        <span class="text-light">Activos:</span>
                        <span class="badge bg-info fs-6">{{ $estadisticas['alquileres_activos'] ?? 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-light">Vencidos:</span>
                        <span class="badge bg-danger fs-6">{{ $estadisticas['alquileres_vencidos'] ?? 0 }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card bg-dark-card border-gold h-100">
                <div class="card-header bg-dark-panel border-gold">
                    <h5 class="text-gold mb-0">
                        <i class="fas fa-warehouse me-2"></i>Inventario de Trajes
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom border-dark">
                        <span class="text-light">Total de Trajes:</span>
                        <span class="badge bg-gold text-dark fs-6">{{ $estadisticas['trajes_total'] ?? 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom border-dark">
                        <span class="text-light">Disponibles:</span>
                        <span class="badge bg-success fs-6">{{ $estadisticas['trajes_disponibles'] ?? 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-light">Alquilados:</span>
                        <span class="badge bg-info fs-6">{{ $estadisticas['trajes_alquilados'] ?? 0 }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(212, 160, 23, 0.3);
}

.btn-gold, .btn-outline-gold {
    transition: all 0.3s ease;
}

.btn-gold:hover, .btn-outline-gold:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(212, 160, 23, 0.4);
}
</style>
@endsection
