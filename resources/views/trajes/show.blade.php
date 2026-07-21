@extends('layouts.app')

@section('title', $traje->nombre)

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-gold mb-0">
            <i class="fas fa-tshirt me-2"></i>{{ $traje->nombre }}
        </h2>
        <div>
            <a href="{{ route('trajes.index') }}" class="btn btn-outline-gold me-2">
                <i class="fas fa-arrow-left me-2"></i>Volver
            </a>
            <a href="{{ route('trajes.edit', $traje) }}" class="btn btn-gold">
                <i class="fas fa-edit me-2"></i>Editar
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            @if($traje->imagen)
            <img src="{{ asset('storage/' . $traje->imagen) }}" class="img-fluid rounded border border-gold" alt="{{ $traje->nombre }}">
            @else
            <div class="bg-dark-panel text-center py-5 rounded border border-gold">
                <i class="fas fa-tshirt fa-10x text-gold-light"></i>
            </div>
            @endif
        </div>

        <div class="col-md-8">
            <div class="card bg-dark-card border-gold mb-4">
                <div class="card-header bg-dark-panel border-gold">
                    <h5 class="text-gold mb-0">Información del Traje</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="text-light"><strong>Código:</strong> {{ $traje->codigo }}</p>
                            <p class="text-light"><strong>Categoría:</strong> {{ $traje->categoria->nombre }}</p>
                            <p class="text-light"><strong>Talla:</strong> {{ $traje->talla }}</p>
                            <p class="text-light"><strong>Género:</strong> {{ $traje->genero }}</p>
                            <p class="text-light">
                                <strong>Estado:</strong>
                                @php
                                    $badgeClass = match($traje->estado) {
                                        'DISPONIBLE' => 'bg-success',
                                        'ALQUILADO' => 'bg-warning text-dark',
                                        'MANTENIMIENTO' => 'bg-info',
                                        'RETIRADO' => 'bg-danger',
                                        default => 'bg-secondary'
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $traje->estado }}</span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-light"><strong>Precio Alquiler:</strong> <span class="text-gold fs-5">S/ {{ number_format($traje->precio_alquiler_dia, 2) }}/día</span></p>
                            <p class="text-light"><strong>Stock Total:</strong> {{ $traje->stock_total }}</p>
                            <p class="text-light"><strong>Stock Disponible:</strong> <span class="badge {{ $traje->stock_disponible > 0 ? 'bg-success' : 'bg-danger' }}">{{ $traje->stock_disponible }}</span></p>
                            @if($traje->region)
                            <p class="text-light"><strong>Región:</strong> {{ $traje->region->nombre }}</p>
                            @endif
                        </div>
                    </div>
                    @if($traje->descripcion)
                    <hr class="border-gold">
                    <p class="text-light mb-0"><strong>Descripción:</strong></p>
                    <p class="text-light-gray">{{ $traje->descripcion }}</p>
                    @endif
                </div>
            </div>

            <!-- Historial de Alquileres -->
            <div class="card bg-dark-card border-gold">
                <div class="card-header bg-dark-panel border-gold">
                    <h5 class="text-gold mb-0">Historial de Alquileres</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-dark table-sm">
                            <thead>
                                <tr>
                                    <th>Alquiler</th>
                                    <th>Cliente</th>
                                    <th>Fecha</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($traje->detallesAlquiler()->with(['alquiler.cliente'])->latest()->take(10)->get() as $detalle)
                                <tr>
                                    <td class="text-gold">#{{ $detalle->alquiler->id }}</td>
                                    <td>{{ $detalle->alquiler->cliente->nombre_completo }}</td>
                                    <td>{{ $detalle->alquiler->fecha_alquiler->format('d/m/Y') }}</td>
                                    <td>
                                        @php
                                            $badgeClass = match($detalle->alquiler->estado) {
                                                'PENDIENTE' => 'bg-warning text-dark',
                                                'ACTIVO' => 'bg-info',
                                                'DEVUELTO' => 'bg-success',
                                                'VENCIDO' => 'bg-danger',
                                                default => 'bg-secondary'
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ $detalle->alquiler->estado }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-light-gray">
                                        No hay alquileres registrados
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
