@extends('layouts.app')

@section('title', 'Pagos')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-gold mb-0">
            <i class="fas fa-money-bill-wave me-2"></i>Gestión de Pagos
        </h2>
        <button class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#pagoModal" onclick="resetPagoModal()">
            <i class="fas fa-plus me-2"></i>Registrar Pago
        </button>
    </div>

    <!-- Filtros -->
    <div class="card bg-dark-card border-gold mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('pagos.index') }}" class="row g-3">
                <div class="col-md-3">
                    <input type="date" name="fecha_desde" class="form-control bg-dark-panel text-light border-dark" value="{{ request('fecha_desde') }}">
                </div>
                <div class="col-md-3">
                    <input type="date" name="fecha_hasta" class="form-control bg-dark-panel text-light border-dark" value="{{ request('fecha_hasta') }}">
                </div>
                <div class="col-md-3">
                    <select name="tipo_pago" class="form-select bg-dark-panel text-light border-dark">
                        <option value="">Todos los tipos</option>
                        <option value="ALQUILER">Alquiler</option>
                        <option value="MORA">Mora</option>
                        <option value="ADELANTO">Adelanto</option>
                        <option value="REEMBOLSO">Reembolso</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-gold w-100">
                        <i class="fas fa-search me-2"></i>Buscar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de Pagos -->
    <div class="card bg-dark-card border-gold">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-dark table-hover">
                    <thead>
                        <tr class="border-gold">
                            <th>ID</th>
                            <th>Fecha</th>
                            <th>Alquiler</th>
                            <th>Cliente</th>
                            <th>Tipo</th>
                            <th>Método</th>
                            <th>Monto</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pagos as $pago)
                        <tr>
                            <td class="text-gold">#{{ $pago->id }}</td>
                            <td>{{ $pago->fecha_pago->format('d/m/Y H:i') }}</td>
                            <td class="text-gold">#{{ $pago->alquiler_id }}</td>
                            <td>{{ $pago->alquiler->cliente->nombre_completo }}</td>
                            <td><span class="badge bg-info">{{ $pago->tipo_pago }}</span></td>
                            <td><span class="badge bg-dark-panel">{{ $pago->metodo_pago }}</span></td>
                            <td class="text-gold fw-bold">S/ {{ number_format($pago->monto, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-light-gray py-4">
                                No hay pagos registrados
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($pagos->hasPages())
            <div class="mt-3">
                {{ $pagos->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Pago -->
<div class="modal fade" id="pagoModal" tabindex="-1" aria-labelledby="pagoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-dark-card border-gold">
            <form id="pagoForm">
                @csrf
                
                <div class="modal-header border-gold">
                    <h5 class="modal-title text-gold" id="pagoModalLabel">
                        <i class="fas fa-money-bill-wave me-2"></i>Registrar Pago
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
                    <div class="row g-3">
                        <!-- Alquiler -->
                        <div class="col-12">
                            <label class="form-label text-gold">Alquiler <span class="text-danger">*</span></label>
                            <select class="form-select bg-dark-panel text-light border-dark" id="pagoAlquilerId" name="alquiler_id" required>
                                <option value="">Seleccionar alquiler...</option>
                                @foreach($alquileres as $alquiler)
                                <option value="{{ $alquiler->id }}" 
                                    data-cliente="{{ $alquiler->cliente->nombre_completo }}"
                                    data-total="{{ $alquiler->total }}"
                                    data-mora="{{ $alquiler->mora }}">
                                    #{{ $alquiler->id }} - {{ $alquiler->cliente->nombre_completo }} - S/ {{ number_format($alquiler->total, 2) }}
                                    @if($alquiler->mora > 0) (Mora: S/ {{ number_format($alquiler->mora, 2) }}) @endif
                                </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- Info del Alquiler -->
                        <div class="col-12" id="pagoAlquilerInfo" style="display: none;">
                            <div class="alert alert-info bg-dark-panel border-gold text-light">
                                <div class="row">
                                    <div class="col-md-4">
                                        <small class="text-gold">Cliente:</small><br>
                                        <span id="pagoInfoCliente">-</span>
                                    </div>
                                    <div class="col-md-4">
                                        <small class="text-gold">Total Alquiler:</small><br>
                                        <span id="pagoInfoTotal">S/ 0.00</span>
                                    </div>
                                    <div class="col-md-4">
                                        <small class="text-gold">Mora:</small><br>
                                        <span id="pagoInfoMora" class="text-danger">S/ 0.00</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Tipo de Pago -->
                        <div class="col-md-6">
                            <label class="form-label text-gold">Tipo de Pago <span class="text-danger">*</span></label>
                            <select class="form-select bg-dark-panel text-light border-dark" id="pagoTipo" name="tipo_pago" required>
                                <option value="">Seleccionar...</option>
                                <option value="ALQUILER">Pago de Alquiler</option>
                                <option value="MORA">Pago de Mora</option>
                                <option value="GARANTIA">Garantía</option>
                                <option value="DEVOLUCION_GARANTIA">Devolución de Garantía</option>
                            </select>
                        </div>
                        
                        <!-- Método de Pago -->
                        <div class="col-md-6">
                            <label class="form-label text-gold">Método de Pago <span class="text-danger">*</span></label>
                            <select class="form-select bg-dark-panel text-light border-dark" id="pagoMetodo" name="metodo_pago" required>
                                <option value="">Seleccionar...</option>
                                <option value="EFECTIVO">Efectivo</option>
                                <option value="TARJETA">Tarjeta</option>
                                <option value="TRANSFERENCIA">Transferencia</option>
                                <option value="YAPE">Yape</option>
                                <option value="PLIN">Plin</option>
                                <option value="OTRO">Otro</option>
                            </select>
                        </div>
                        
                        <!-- Monto -->
                        <div class="col-md-6">
                            <label class="form-label text-gold">Monto (S/) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control bg-dark-panel text-light border-dark" id="pagoMonto" name="monto" required min="0.01">
                        </div>
                        
                        <!-- Fecha de Pago -->
                        <div class="col-md-6">
                            <label class="form-label text-gold">Fecha de Pago <span class="text-danger">*</span></label>
                            <input type="date" class="form-control bg-dark-panel text-light border-dark" id="pagoFecha" name="fecha_pago" value="{{ date('Y-m-d') }}" required>
                        </div>
                        
                        <!-- Referencia -->
                        <div class="col-12">
                            <label class="form-label text-gold">Referencia/N° Operación</label>
                            <input type="text" class="form-control bg-dark-panel text-light border-dark" id="pagoReferencia" name="referencia_pago" placeholder="Ej: N° de operación, voucher, etc.">
                        </div>
                        
                        <!-- Observaciones -->
                        <div class="col-12">
                            <label class="form-label text-gold">Observaciones</label>
                            <textarea class="form-control bg-dark-panel text-light border-dark" id="pagoObservaciones" name="observaciones" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer border-gold">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-gold">
                        <i class="fas fa-save me-2"></i>Registrar Pago
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Inicializar Select2 para alquileres
    $('#pagoAlquilerId').select2({
        theme: 'bootstrap-5',
        placeholder: 'Buscar alquiler por ID o cliente...',
        allowClear: true,
        dropdownParent: $('#pagoModal'),
        width: '100%'
    });
});

function resetPagoModal() {
    document.getElementById('pagoForm').reset();
    document.getElementById('pagoFecha').value = '{{ date("Y-m-d") }}';
    document.getElementById('pagoAlquilerInfo').style.display = 'none';
    $('#pagoAlquilerId').val(null).trigger('change');
}

// Mostrar información del alquiler seleccionado
document.getElementById('pagoAlquilerId').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    
    if (this.value) {
        const cliente = selectedOption.dataset.cliente;
        const total = parseFloat(selectedOption.dataset.total);
        const mora = parseFloat(selectedOption.dataset.mora);
        
        document.getElementById('pagoInfoCliente').textContent = cliente;
        document.getElementById('pagoInfoTotal').textContent = 'S/ ' + total.toFixed(2);
        document.getElementById('pagoInfoMora').textContent = 'S/ ' + mora.toFixed(2);
        document.getElementById('pagoAlquilerInfo').style.display = 'block';
        
        // Sugerir monto según tipo de pago
        document.getElementById('pagoTipo').addEventListener('change', function() {
            if (this.value === 'ALQUILER') {
                document.getElementById('pagoMonto').value = total.toFixed(2);
            } else if (this.value === 'MORA') {
                document.getElementById('pagoMonto').value = mora.toFixed(2);
            }
        });
    } else {
        document.getElementById('pagoAlquilerInfo').style.display = 'none';
    }
});

document.getElementById('pagoForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('{{ route("pagos.store") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert(data.message || 'Error al registrar el pago');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al procesar la solicitud');
    });
});
</script>
@endpush
@endsection
