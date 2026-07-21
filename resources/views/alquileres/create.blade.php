@extends('layouts.app')

@section('title', 'Nuevo Alquiler')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-gold mb-0">
            <i class="fas fa-plus-circle me-2"></i>Nuevo Alquiler
        </h2>
        <a href="{{ route('alquileres.index') }}" class="btn btn-outline-gold">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </a>
    </div>

    <form action="{{ route('alquileres.store') }}" method="POST">
        @csrf
        
        <div class="row">
            <!-- Información del Cliente -->
            <div class="col-md-6 mb-4">
                <div class="card bg-dark-card border-gold h-100">
                    <div class="card-header bg-dark-panel border-gold">
                        <h5 class="text-gold mb-0">
                            <i class="fas fa-user me-2"></i>Información del Cliente
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-light">Cliente *</label>
                            <select name="cliente_id" id="cliente_id" class="form-select bg-dark-panel text-light border-dark @error('cliente_id') is-invalid @enderror" required>
                                <option value="">Seleccionar cliente...</option>
                                @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id }}" {{ old('cliente_id') == $cliente->id ? 'selected' : '' }}>
                                    {{ $cliente->nombre_completo }} - {{ $cliente->documento }}
                                </option>
                                @endforeach
                            </select>
                            @error('cliente_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="mt-2">
                                <a href="#" class="text-gold-light small" data-bs-toggle="modal" data-bs-target="#nuevoClienteModal">
                                    <i class="fas fa-user-plus me-1"></i>Registrar nuevo cliente
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Información del Alquiler -->
            <div class="col-md-6 mb-4">
                <div class="card bg-dark-card border-gold h-100">
                    <div class="card-header bg-dark-panel border-gold">
                        <h5 class="text-gold mb-0">
                            <i class="fas fa-calendar me-2"></i>Fechas y Detalles
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-light">Fecha de Alquiler *</label>
                            <input type="date" name="fecha_alquiler" class="form-control bg-dark-panel text-light border-dark @error('fecha_alquiler') is-invalid @enderror" value="{{ old('fecha_alquiler', date('Y-m-d')) }}" required>
                            @error('fecha_alquiler')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Días de Alquiler *</label>
                            <input type="number" name="dias_alquiler" id="dias_alquiler" class="form-control bg-dark-panel text-light border-dark @error('dias_alquiler') is-invalid @enderror" value="{{ old('dias_alquiler', 3) }}" min="1" required>
                            @error('dias_alquiler')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Observaciones</label>
                            <textarea name="observaciones" class="form-control bg-dark-panel text-light border-dark" rows="3">{{ old('observaciones') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Selección de Trajes -->
        <div class="card bg-dark-card border-gold mb-4">
            <div class="card-header bg-dark-panel border-gold">
                <h5 class="text-gold mb-0">
                    <i class="fas fa-tshirt me-2"></i>Trajes a Alquilar
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @forelse($trajes as $traje)
                    <div class="col-md-3 mb-3">
                        <div class="card bg-dark-panel border-dark h-100 traje-card" data-traje-id="{{ $traje->id }}" data-precio="{{ $traje->precio_alquiler_dia }}" data-stock="{{ $traje->stock_disponible }}">
                            @if($traje->imagen)
                            <img src="{{ asset('storage/' . $traje->imagen) }}" class="card-img-top" alt="{{ $traje->nombre }}" style="height: 200px; object-fit: cover;">
                            @else
                            <div class="bg-dark text-center py-5">
                                <i class="fas fa-tshirt fa-4x text-gold-light"></i>
                            </div>
                            @endif
                            <div class="card-body">
                                <h6 class="card-title text-light">{{ $traje->nombre }}</h6>
                                <p class="card-text text-light-gray small">
                                    <span class="badge bg-gold text-dark">{{ $traje->categoria->nombre }}</span>
                                </p>
                                <p class="text-gold fw-bold">S/ {{ number_format($traje->precio_alquiler_dia, 2) }}/día</p>
                                <p class="text-light-gray small">Stock: {{ $traje->stock_disponible }}</p>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-dark-panel text-light border-dark">Cant.</span>
                                    <input type="number" name="trajes[{{ $loop->index }}][cantidad]" class="form-control form-traje-cantidad bg-dark-panel text-light border-dark" data-traje-id="{{ $traje->id }}" data-precio="{{ $traje->precio_alquiler_dia }}" min="0" max="{{ $traje->stock_disponible }}" value="0">
                                    <input type="hidden" name="trajes[{{ $loop->index }}][traje_id]" value="{{ $traje->id }}">
                                    <input type="hidden" name="trajes[{{ $loop->index }}][precio_unitario]" value="{{ $traje->precio_alquiler_dia }}">
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            No hay trajes disponibles para alquilar
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Garantía y Descuento -->
        <div class="card bg-dark-card border-gold mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-light">Garantía</label>
                            <input type="number" name="garantia" id="garantia" class="form-control bg-dark-panel text-light border-dark" value="0" min="0" step="0.01">
                            <div class="form-text text-light-gray">Monto que se retendrá como garantía</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-light">Descuento</label>
                            <input type="number" name="descuento" id="descuento" class="form-control bg-dark-panel text-light border-dark" value="0" min="0" step="0.01">
                            <div class="form-text text-light-gray">Descuento opcional sobre el subtotal</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Resumen y Guardar -->
        <div class="card bg-dark-card border-gold mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div id="resumen" class="text-light">
                            <p class="mb-2">Subtotal: <span class="text-light fs-5">S/ 0.00</span></p>
                            <p class="mb-2">Garantía: <span class="text-light fs-5">S/ 0.00</span></p>
                            <p class="mb-2">Descuento: <span class="text-danger fs-5">S/ 0.00</span></p>
                            <hr>
                            <p class="mb-0">Total a pagar: <span class="text-gold fs-4 fw-bold">S/ 0.00</span></p>
                        </div>
                    </div>
                    <div class="col-md-6 text-end">
                        <button type="submit" class="btn btn-gold btn-lg px-5">
                            <i class="fas fa-save me-2"></i>Registrar Alquiler
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
// Calcular total cuando cambia la cantidad
document.addEventListener('DOMContentLoaded', function() {
    const cantidadInputs = document.querySelectorAll('.form-traje-cantidad');
    const resumenDiv = document.getElementById('resumen');
    const garantiaInput = document.querySelector('input[name="garantia"]');
    const descuentoInput = document.querySelector('input[name="descuento"]');
    
    function calcularTotal() {
        let total = 0;
        let trajesSeleccionados = 0;
        
        cantidadInputs.forEach(input => {
            const cantidad = parseInt(input.value) || 0;
            const trajeId = input.dataset.trajeId;
            const precio = parseFloat(document.querySelector(`.traje-card[data-traje-id="${trajeId}"]`).dataset.precio) || 0;
            const stock = parseInt(document.querySelector(`.traje-card[data-traje-id="${trajeId}"]`).dataset.stock) || 0;
            const dias = parseInt(document.getElementById('dias_alquiler').value) || 1;
            
            // Si la cantidad excede el stock, ajustarla
            if (cantidad > stock) {
                input.value = stock;
            }
            
            if (cantidad > 0) {
                total += cantidad * precio * dias;
                trajesSeleccionados += cantidad;
            }
        });
        
        const garantia = parseFloat(garantiaInput.value) || 0;
        const descuento = parseFloat(descuentoInput.value) || 0;
        const totalFinal = total + garantia - descuento;
        
        if (resumenDiv) {
            resumenDiv.innerHTML = `
                <p class="mb-2">Subtotal: <span class="text-light fs-5">${total.toFixed(2)}</span></p>
                <p class="mb-2">Garantía: <span class="text-light fs-5">${garantia.toFixed(2)}</span></p>
                <p class="mb-2">Descuento: <span class="text-danger fs-5">-${descuento.toFixed(2)}</span></p>
                <hr>
                <p class="mb-0">Total a pagar: <span class="text-gold fs-4 fw-bold">${totalFinal.toFixed(2)}</span></p>
            `;
        }
    }
    
    // Event listeners
    cantidadInputs.forEach(input => {
        input.addEventListener('input', function() {
            const trajeId = this.dataset.trajeId;
            const stock = parseInt(document.querySelector(`.traje-card[data-traje-id="${trajeId}"]`).dataset.stock) || 0;
            
            if (this.value > stock) {
                this.value = stock;
            }
            
            calcularTotal();
        });
    });
    
    garantiaInput.addEventListener('input', calcularTotal);
    descuentoInput.addEventListener('input', calcularTotal);
    document.getElementById('dias_alquiler').addEventListener('input', calcularTotal);
    
    // Calcular inicialmente
    calcularTotal();
});

// Validar formulario antes de enviar
document.querySelector('form').addEventListener('submit', function(e) {
    let tieneTrajesSeleccionados = false;
    let trajesSeleccionadosCount = 0;
    
    document.querySelectorAll('.form-traje-cantidad').forEach(input => {
        const cantidad = parseInt(input.value) || 0;
        if (cantidad > 0) {
            tieneTrajesSeleccionados = true;
            trajesSeleccionadosCount += cantidad;
        }
        
        // Asegurar que el campo tenga un valor
        if (input.value === '') {
            input.value = '0';
        }
    });
    
    if (!tieneTrajesSeleccionados) {
        e.preventDefault();
        alert('Por favor seleccione al menos un traje para alquilar.');
        return false;
    }
    
    // Verificar que se haya seleccionado un cliente
    const clienteId = document.getElementById('cliente_id');
    if (!clienteId.value) {
        e.preventDefault();
        alert('Por favor seleccione un cliente.');
        clienteId.focus();
        return false;
    }
    
    // Confirmar si tiene más de 5 trajes
    if (trajesSeleccionadosCount > 5) {
        if (!confirm('Ha seleccionado ' + trajesSeleccionadosCount + ' traje(s). ¿Está seguro de continuar?')) {
            e.preventDefault();
            return false;
        }
    }
});
</script>

<style>
.traje-card {
    transition: all 0.3s ease;
}
.traje-card:hover {
    transform: translateY(-5px);
    border-color: #D4A017 !important;
}
</style>
@endsection
