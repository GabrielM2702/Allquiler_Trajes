@extends('layouts.app')

@section('title', 'Cliente: ' . $cliente->nombre_completo)

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-gold mb-0">
            <i class="fas fa-user me-2"></i>{{ $cliente->nombre_completo }}
        </h2>
        <div>
            <a href="{{ route('clientes.index') }}" class="btn btn-outline-gold me-2">
                <i class="fas fa-arrow-left me-2"></i>Volver
            </a>
            <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-gold">
                <i class="fas fa-edit me-2"></i>Editar
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card bg-dark-card border-gold">
                <div class="card-header bg-dark-panel border-gold">
                    <h5 class="text-gold mb-0">Información Personal</h5>
                </div>
                <div class="card-body">
                    <p class="text-light"><strong>Documento:</strong> {{ $cliente->tipo_documento }} - {{ $cliente->documento }}</p>
                    <p class="text-light"><strong>Teléfono:</strong> {{ $cliente->telefono }}</p>
                    <p class="text-light"><strong>Email:</strong> {{ $cliente->email ?? 'No registrado' }}</p>
                    @if($cliente->fecha_nacimiento)
                    <p class="text-light"><strong>Nacimiento:</strong> {{ $cliente->fecha_nacimiento->format('d/m/Y') }}</p>
                    @endif
                    <p class="text-light"><strong>Dirección:</strong> {{ $cliente->direccion ?? 'No registrado' }}</p>
                    @if($cliente->distrito)
                    <p class="text-light"><strong>Ubicación:</strong> {{ $cliente->distrito->nombre }}, {{ $cliente->distrito->provincia->nombre }}</p>
                    @endif
                    <p class="text-light">
                        <strong>Estado:</strong>
                        <span class="badge {{ $cliente->activo ? 'bg-success' : 'bg-secondary' }}">
                            {{ $cliente->activo ? 'Activo' : 'Inactivo' }}
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card bg-dark-card border-gold">
                <div class="card-header bg-dark-panel border-gold">
                    <h5 class="text-gold mb-0">Historial de Alquileres</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-dark">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Fecha</th>
                                    <th>Devolución</th>
                                    <th>Total</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cliente->alquileres as $alquiler)
                                <tr>
                                    <td class="text-gold">#{{ $alquiler->id }}</td>
                                    <td>{{ $alquiler->fecha_alquiler->format('d/m/Y') }}</td>
                                    <td>{{ $alquiler->fecha_limite_devolucion->format('d/m/Y') }}</td>
                                    <td class="text-gold">S/ {{ number_format($alquiler->total, 2) }}</td>
                                    <td>
                                        @php
                                            $badgeClass = match($alquiler->estado) {
                                                'PENDIENTE' => 'bg-warning text-dark',
                                                'ACTIVO' => 'bg-info',
                                                'DEVUELTO' => 'bg-success',
                                                'VENCIDO' => 'bg-danger',
                                                default => 'bg-secondary'
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ $alquiler->estado }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('alquileres.show', $alquiler) }}" class="btn btn-sm btn-outline-gold">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-light-gray">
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
