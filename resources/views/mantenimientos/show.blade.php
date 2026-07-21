@extends('layouts.app')

@section('title', 'Mantenimiento #' . $mantenimiento->id)

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-gold mb-0">
            <i class="fas fa-tools me-2"></i>Mantenimiento #{{ $mantenimiento->id }}
        </h2>
        <a href="{{ route('mantenimientos.index') }}" class="btn btn-outline-gold">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </a>
    </div>

    <div class="card bg-dark-card border-gold">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p class="text-light"><strong>Traje:</strong> {{ $mantenimiento->traje->nombre }}</p>
                    <p class="text-light"><strong>Tipo:</strong> <span class="badge bg-info">{{ $mantenimiento->tipo_mantenimiento }}</span></p>
                    <p class="text-light"><strong>Fecha Inicio:</strong> {{ $mantenimiento->fecha_inicio->format('d/m/Y') }}</p>
                    @if($mantenimiento->fecha_fin)
                    <p class="text-light"><strong>Fecha Fin:</strong> {{ $mantenimiento->fecha_fin->format('d/m/Y') }}</p>
                    @endif
                </div>
                <div class="col-md-6">
                    <p class="text-light"><strong>Costo:</strong> <span class="text-gold">S/ {{ number_format($mantenimiento->costo_mantenimiento, 2) }}</span></p>
                    <p class="text-light">
                        <strong>Estado:</strong>
                        @php
                            $badgeClass = match($mantenimiento->estado) {
                                'PENDIENTE' => 'bg-warning text-dark',
                                'EN_PROCESO' => 'bg-info',
                                'COMPLETADO' => 'bg-success',
                                default => 'bg-secondary'
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ str_replace('_', ' ', $mantenimiento->estado) }}</span>
                    </p>
                </div>
            </div>
            <hr class="border-gold">
            <p class="text-light mb-0"><strong>Descripción:</strong></p>
            <p class="text-light-gray">{{ $mantenimiento->descripcion }}</p>
        </div>
    </div>
</div>
@endsection
