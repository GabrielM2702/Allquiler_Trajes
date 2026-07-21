@extends('layouts.app')

@section('title', 'Detalle Alquiler #' . $alquiler->id)

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-gold mb-0">
            <i class="fas fa-file-invoice me-2"></i>Alquiler #{{ $alquiler->id }}
        </h2>
        <div>
            <a href="{{ route('alquileres.index') }}" class="btn btn-outline-gold me-2">
                <i class="fas fa-arrow-left me-2"></i>Volver
            </a>
            <button onclick="window.print()" class="btn btn-gold">
                <i class="fas fa-print me-2"></i>Imprimir
            </button>
        </div>
    </div>

    <div class="row">
        <!-- Información del Cliente -->
        <div class="col-md-6 mb-4">
            <div class="card bg-dark-card border-gold">
                <div class="card-header bg-dark-panel border-gold">
                    <h5 class="text-gold mb-0">
                        <i class="fas fa-user me-2"></i>Información del Cliente
                    </h5>
                </div>
                <div class="card-body">
                    @if($alquiler->cliente)
                        <p class="text-light"><strong>Nombre:</strong> {{ $alquiler->cliente->nombre_completo }}</p>
                        <p class="text-light"><strong>Documento:</strong> {{ $alquiler->cliente->documento }}</p>
                        <p class="text-light"><strong>Teléfono:</strong> {{ $alquiler->cliente->telefono }}</p>
                        <p class="text-light"><strong>Email:</strong> {{ $alquiler->cliente->email ?? 'No registrado' }}</p>
                    @else
                        <p class="text-warning">Cliente no encontrado</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Información del Alquiler -->
        <div class="col-md-6 mb-4">
            <div class="card bg-dark-card border-gold">
                <div class="card-header bg-dark-panel border-gold">
                    <h5 class="text-gold mb-0">
                        <i class="fas fa-calendar me-2"></i>Detalles del Alquiler
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-light"><strong>Fecha Alquiler:</strong> {{ $alquiler->fecha_alquiler ? $alquiler->fecha_alquiler->format('d/m/Y') : 'No registrada' }}</p>
                    <p class="text-light"><strong>Fecha Devolución:</strong> {{ $alquiler->fecha_limite_devolucion ? $alquiler->fecha_limite_devolucion->format('d/m/Y') : 'No registrada' }}</p>
                    <p class="text-light"><strong>Días:</strong> {{ $alquiler->dias_alquiler ?? 0 }}</p>
                    <p class="text-light">
                        <strong>Estado:</strong> 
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
                    </p>
                    @if($alquiler->observaciones)
                    <p class="text-light"><strong>Observaciones:</strong> {{ $alquiler->observaciones }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Trajes Alquilados -->
    <div class="card bg-dark-card border-gold mb-4">
        <div class="card-header bg-dark-panel border-gold">
            <h5 class="text-gold mb-0">
                <i class="fas fa-tshirt me-2"></i>Trajes Alquilados
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-dark">
                    <thead>
                        <tr class="border-gold">
                            <th>Traje</th>
                            <th>Categoría</th>
                            <th>Cantidad</th>
                            <th>Precio/día</th>
                            <th>Días</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alquiler->detalles as $detalle)
                        <tr>
                            <td class="text-light">{{ $detalle->traje->nombre }}</td>
                            <td class="text-light-gray">{{ $detalle->traje->categoria->nombre }}</td>
                            <td class="text-light">{{ $detalle->cantidad }}</td>
                            <td class="text-gold">S/ {{ number_format($detalle->precio_unitario, 2) }}</td>
                            <td class="text-light">{{ $alquiler->dias_alquiler }}</td>
                            <td class="text-gold text-end">S/ {{ number_format($detalle->subtotal, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="border-gold">
                        <tr>
                            <td colspan="5" class="text-end text-light"><strong>Subtotal:</strong></td>
                            <td class="text-gold text-end"><strong>S/ {{ number_format($alquiler->subtotal, 2) }}</strong></td>
                        </tr>
                        @if($alquiler->descuento > 0)
                        <tr>
                            <td colspan="5" class="text-end text-light">Descuento:</td>
                            <td class="text-danger text-end">- S/ {{ number_format($alquiler->descuento, 2) }}</td>
                        </tr>
                        @endif
                        @if($alquiler->mora > 0)
                        <tr>
                            <td colspan="5" class="text-end text-light">Mora:</td>
                            <td class="text-danger text-end">+ S/ {{ number_format($alquiler->mora, 2) }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td colspan="5" class="text-end text-light"><strong class="fs-5">TOTAL:</strong></td>
                            <td class="text-gold text-end"><strong class="fs-5">S/ {{ number_format($alquiler->total, 2) }}</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
