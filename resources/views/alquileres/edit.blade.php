@extends('layouts.app')

@section('title', 'Editar Alquiler #' . $alquiler->id)

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-gold mb-0">
            <i class="fas fa-edit me-2"></i>Editar Alquiler #{{ $alquiler->id }}
        </h2>
        <a href="{{ route('alquileres.index') }}" class="btn btn-outline-gold">
            <i class="fas fa-arrow-left me-2"></i>Volver al Listado
        </a>
    </div>

    <div class="alert alert-info border-gold bg-dark-panel">
        <i class="fas fa-info-circle me-2"></i>
        <strong>Nota:</strong> Solo se pueden editar fechas y datos básicos de alquileres en estado PENDIENTE. 
        Los trajes alquilados no se pueden modificar una vez creado el alquiler. 
        Si necesita cambiar los trajes, debe cancelar este alquiler y crear uno nuevo.
    </div>

    <form action="{{ route('alquileres.update', $alquiler) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card bg-dark-card border-gold">
                    <div class="card-header bg-dark-panel border-gold">
                        <h5 class="text-gold mb-0">Información del Cliente</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-light">Cliente</label>
                            <select name="cliente_id" class="form-select bg-dark-panel text-light border-dark" required>
                                @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id }}" {{ $alquiler->cliente_id == $cliente->id ? 'selected' : '' }}>
                                    {{ $cliente->nombre_completo }} - {{ $cliente->documento }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card bg-dark-card border-gold">
                    <div class="card-header bg-dark-panel border-gold">
                        <h5 class="text-gold mb-0">Fechas y Detalles</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-light">Fecha de Alquiler</label>
                            <input type="date" name="fecha_alquiler" class="form-control bg-dark-panel text-light border-dark" value="{{ $alquiler->fecha_alquiler->format('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light">Días de Alquiler</label>
                            <input type="number" name="dias_alquiler" class="form-control bg-dark-panel text-light border-dark" value="{{ $alquiler->dias_alquiler }}" min="1" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Garantía (S/)</label>
                                <input type="number" step="0.01" name="garantia" class="form-control bg-dark-panel text-light border-dark" value="{{ $alquiler->garantia }}" min="0" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Descuento (S/)</label>
                                <input type="number" step="0.01" name="descuento" class="form-control bg-dark-panel text-light border-dark" value="{{ $alquiler->descuento }}" min="0">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-light">Observaciones</label>
                            <textarea name="observaciones" class="form-control bg-dark-panel text-light border-dark" rows="3">{{ $alquiler->observaciones }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Trajes del Alquiler (solo visualización) -->
        <div class="card bg-dark-card border-gold mb-4">
            <div class="card-header bg-dark-panel border-gold">
                <h5 class="text-gold mb-0"><i class="fas fa-tshirt me-2"></i>Trajes Alquilados (No Modificable)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-dark table-sm">
                        <thead>
                            <tr class="border-gold">
                                <th>Traje</th>
                                <th>Categoría</th>
                                <th>Cantidad</th>
                                <th>Precio/día</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($alquiler->detalles as $detalle)
                            <tr>
                                <td class="text-light">{{ $detalle->traje->nombre }}</td>
                                <td class="text-light-gray">{{ $detalle->traje->categoria->nombre }}</td>
                                <td class="text-center">{{ $detalle->cantidad }}</td>
                                <td class="text-gold">S/ {{ number_format($detalle->precio_unitario, 2) }}</td>
                                <td class="text-gold">S/ {{ number_format($detalle->subtotal, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="border-top border-gold">
                                <td colspan="4" class="text-end"><strong>Subtotal:</strong></td>
                                <td class="text-gold"><strong>S/ {{ number_format($alquiler->subtotal, 2) }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="card bg-dark-card border-gold">
            <div class="card-body text-end">
                <button type="submit" class="btn btn-gold btn-lg px-5">
                    <i class="fas fa-save me-2"></i>Actualizar Alquiler
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
