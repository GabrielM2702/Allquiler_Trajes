@extends('layouts.app')

@section('title', 'Alquileres')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-gold mb-0">
            <i class="fas fa-calendar-check me-2"></i>Gestión de Alquileres
        </h2>
        <button type="button" class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#nuevoAlquilerModal">
            <i class="fas fa-plus me-2"></i>Nuevo Alquiler
        </button>
    </div>

    <!-- Alertas de Sesión -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-gold bg-success bg-opacity-10" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-gold bg-danger bg-opacity-10" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Filtros -->
    <div class="card bg-dark-card border-gold mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('alquileres.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label text-light-gray">Estado</label>
                    <select name="estado" class="form-select bg-dark-panel text-light border-dark">
                        <option value="">Todos</option>
                        <option value="PENDIENTE">Pendiente</option>
                        <option value="ACTIVO">Activo</option>
                        <option value="DEVUELTO">Devuelto</option>
                        <option value="VENCIDO">Vencido</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-light-gray">Cliente</label>
                    <input type="text" name="cliente" class="form-control bg-dark-panel text-light border-dark" placeholder="Buscar cliente...">
                </div>
                <div class="col-md-2">
                    <label class="form-label text-light-gray">Desde</label>
                    <input type="date" name="fecha_desde" class="form-control bg-dark-panel text-light border-dark">
                </div>
                <div class="col-md-2">
                    <label class="form-label text-light-gray">Hasta</label>
                    <input type="date" name="fecha_hasta" class="form-control bg-dark-panel text-light border-dark">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-gold w-100">
                        <i class="fas fa-search me-2"></i>Buscar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de Alquileres -->
    <div class="card bg-dark-card border-gold">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-dark table-hover">
                    <thead>
                        <tr class="border-gold">
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Fecha Alquiler</th>
                            <th>Fecha Devolución</th>
                            <th>Días</th>
                            <th>Total</th>
                            <th>Mora</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alquileres as $alquiler)
                        <tr>
                            <td class="text-gold">#{{ $alquiler->id }}</td>
                            <td>{{ $alquiler->cliente->nombre_completo }}</td>
                            <td>{{ $alquiler->fecha_alquiler->format('d/m/Y') }}</td>
                            <td>{{ $alquiler->fecha_limite_devolucion->format('d/m/Y') }}</td>
                            <td>{{ $alquiler->dias_alquiler }}</td>
                            <td class="text-gold">S/ {{ number_format($alquiler->total, 2) }}</td>
                            <td class="text-{{ $alquiler->mora > 0 ? 'danger' : 'muted' }}">
                                S/ {{ number_format($alquiler->mora, 2) }}
                            </td>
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
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-gold" title="Ver" onclick="verAlquiler({{ $alquiler->id }})">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    @if($alquiler->estado === 'PENDIENTE')
                                    <button type="button" class="btn btn-outline-gold" title="Editar" onclick="editarAlquiler({{ $alquiler->id }})">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger" title="Cancelar" onclick="cancelarAlquiler({{ $alquiler->id }})">
                                        <i class="fas fa-ban"></i>
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-light-gray py-4">
                                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                No hay alquileres registrados
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($alquileres->hasPages())
            <div class="mt-3">
                {{ $alquileres->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Nuevo Alquiler -->
<div class="modal fade" id="nuevoAlquilerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content bg-dark-card border-gold">
            <form action="{{ route('alquileres.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-dark-panel border-gold">
                    <h5 class="modal-title text-gold">
                        <i class="fas fa-plus-circle me-2"></i>Nuevo Alquiler
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Cliente -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-light">Cliente *</label>
                            <select name="cliente_id" id="clienteSelect" class="form-select bg-dark-panel text-light border-dark" required>
                                <option value="">Buscar cliente...</option>
                                @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id }}" data-nombre="{{ $cliente->nombre_completo }}" data-documento="{{ $cliente->documento }}">
                                    {{ $cliente->nombre_completo }} - {{ $cliente->tipo_documento }}: {{ $cliente->documento }}
                                </option>
                                @endforeach
                            </select>
                            <small class="text-light-gray">
                                <button type="button" class="btn btn-link btn-sm text-gold p-0" onclick="abrirModalClienteDesdeAlquiler()">
                                    <i class="fas fa-user-plus me-1"></i>Nuevo cliente
                                </button>
                            </small>
                        </div>

                        <!-- Fecha Alquiler -->
                        <div class="col-md-3 mb-3">
                            <label class="form-label text-light">Fecha de Alquiler *</label>
                            <input type="date" name="fecha_alquiler" class="form-control bg-dark-panel text-light border-dark" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <!-- Días -->
                        <div class="col-md-3 mb-3">
                            <label class="form-label text-light">Días de Alquiler *</label>
                            <input type="number" 
                                   name="dias_alquiler" 
                                   id="diasAlquiler"
                                   class="form-control bg-dark-panel text-light border-dark" 
                                   value="3" 
                                   min="1" 
                                   required
                                   onchange="calcularTotal()">
                        </div>

                        <!-- Garantía -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-light">Garantía (S/) *</label>
                            <input type="number" 
                                   step="0.01" 
                                   name="garantia" 
                                   id="garantia"
                                   class="form-control bg-dark-panel text-light border-dark" 
                                   value="100" 
                                   min="0" 
                                   required
                                   onchange="calcularTotal()">
                            <small class="text-light-gray">Monto que se devolverá al cliente</small>
                        </div>

                        <!-- Descuento -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-light">
                                Descuento (S/)
                                <i class="fas fa-info-circle text-gold ms-1" title="Descuento promocional o por cliente frecuente"></i>
                            </label>
                            <input type="number" 
                                   step="0.01" 
                                   name="descuento" 
                                   id="descuento"
                                   class="form-control bg-dark-panel text-light border-dark" 
                                   value="0" 
                                   min="0"
                                   onchange="calcularTotal()">
                            <small class="text-light-gray">Opcional: Rebaja del costo de alquiler (promoción, cliente frecuente, etc.)</small>
                        </div>

                        <!-- Observaciones -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label text-light">Observaciones</label>
                            <textarea name="observaciones" class="form-control bg-dark-panel text-light border-dark" rows="2"></textarea>
                        </div>
                    </div>

                    <!-- Selección de Trajes -->
                    <div class="border-top border-gold pt-3 mt-3">
                        <h6 class="text-gold mb-3">
                            <i class="fas fa-tshirt me-2"></i>Seleccionar Trajes
                        </h6>
                        <div class="row" style="max-height: 400px; overflow-y: auto;">
                            @forelse($trajes as $traje)
                            <div class="col-md-3 mb-3">
                                <div class="card bg-dark-panel border-dark h-100">
                                    @if($traje->imagen)
                                    <img src="{{ asset('storage/' . $traje->imagen) }}" class="card-img-top" style="height: 120px; object-fit: cover;">
                                    @else
                                    <div class="bg-dark text-center py-3">
                                        <i class="fas fa-tshirt fa-3x text-gold-light"></i>
                                    </div>
                                    @endif
                                    <div class="card-body p-2">
                                        <h6 class="card-title text-light small mb-1">{{ $traje->nombre }}</h6>
                                        <p class="text-gold small mb-1">S/ {{ number_format($traje->precio_alquiler_dia, 2) }}/día</p>
                                        <p class="text-light-gray small mb-2">Stock: {{ $traje->stock_disponible }}</p>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-dark text-light border-dark">Cant.</span>
                                            <input type="number" 
                                                   class="form-control bg-dark-panel text-light border-dark traje-cantidad" 
                                                   data-precio="{{ $traje->precio_alquiler_dia }}"
                                                   data-traje-id="{{ $traje->id }}"
                                                   min="0" 
                                                   max="{{ $traje->stock_disponible }}" 
                                                   value="0"
                                                   onchange="calcularTotal()"
                                                   name="trajes[{{ $traje->id }}][cantidad]">
                                            <input type="hidden" name="trajes[{{ $traje->id }}][traje_id]" value="{{ $traje->id }}">
                                            <input type="hidden" name="trajes[{{ $traje->id }}][precio_unitario]" value="{{ $traje->precio_alquiler_dia }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="col-12">
                                <p class="text-light-gray text-center">No hay trajes disponibles</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-dark-panel border-gold">
                    <button type="button" class="btn btn-outline-gold" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancelar
                    </button>
                    <button type="button" class="btn btn-gold" id="btnSubmitAlquiler" onclick="abrirConfirmacionAlquiler()">
                        <i class="fas fa-save me-2"></i>Registrar Alquiler
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Confirmación de Alquiler -->
<div class="modal fade" id="confirmarAlquilerModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-dark-card border-gold">
            <div class="modal-header bg-dark-panel border-gold">
                <h5 class="modal-title text-gold">
                    <i class="fas fa-check-circle me-2"></i>Confirmar Alquiler
                </h5>
                <button type="button" class="btn-close btn-close-white" onclick="cerrarConfirmacion()"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info bg-dark-panel border-gold text-light">
                    <i class="fas fa-info-circle me-2"></i>
                    Revisa los detalles antes de confirmar el alquiler
                </div>

                <div class="row g-3">
                    <!-- Cliente -->
                    <div class="col-12">
                        <h6 class="text-gold border-bottom border-gold pb-2">
                            <i class="fas fa-user me-2"></i>Cliente
                        </h6>
                        <p class="text-light mb-0" id="resumenCliente">-</p>
                    </div>

                    <!-- Fechas -->
                    <div class="col-md-6">
                        <h6 class="text-gold border-bottom border-gold pb-2">
                            <i class="fas fa-calendar me-2"></i>Fechas
                        </h6>
                        <p class="text-light mb-1"><strong>Inicio:</strong> <span id="resumenFechaInicio">-</span></p>
                        <p class="text-light mb-1"><strong>Días:</strong> <span id="resumenDias">-</span> días</p>
                        <p class="text-light mb-0"><strong>Devolución:</strong> <span id="resumenFechaFin">-</span></p>
                    </div>

                    <!-- Trajes -->
                    <div class="col-md-6">
                        <h6 class="text-gold border-bottom border-gold pb-2">
                            <i class="fas fa-tshirt me-2"></i>Trajes Seleccionados
                        </h6>
                        <div id="resumenTrajes" class="text-light"></div>
                    </div>

                    <!-- Costos -->
                    <div class="col-12">
                        <h6 class="text-gold border-bottom border-gold pb-2">
                            <i class="fas fa-money-bill-wave me-2"></i>Resumen de Pago
                        </h6>
                        <div class="bg-dark-panel rounded p-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-light">Subtotal Alquiler:</span>
                                <span class="text-light" id="resumenSubtotal">S/ 0.00</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-light">Descuento:</span>
                                <span class="text-warning" id="resumenDescuento">- S/ 0.00</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 pb-2 border-bottom border-dark">
                                <span class="text-light">Garantía (devolvible):</span>
                                <span class="text-info" id="resumenGarantia">S/ 0.00</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-gold fs-5 fw-bold">Total a Cobrar:</span>
                                <span class="text-gold fs-5 fw-bold" id="resumenTotal">S/ 0.00</span>
                            </div>
                            
                            <!-- Info de Mora -->
                            <div class="alert alert-warning bg-dark border-warning text-light mb-0">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Importante:</strong> Si el cliente no devuelve los trajes en la fecha límite, se cobrará una mora según la configuración del sistema.
                                <div class="mt-2 small">
                                    <span id="resumenMoraInfo">Consultar configuración de mora en el sistema</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Observaciones -->
                    <div class="col-12" id="resumenObservacionesContainer" style="display: none;">
                        <h6 class="text-gold border-bottom border-gold pb-2">
                            <i class="fas fa-comment me-2"></i>Observaciones
                        </h6>
                        <p class="text-light mb-0" id="resumenObservaciones">-</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-dark-panel border-gold">
                <button type="button" class="btn btn-outline-gold" onclick="cerrarConfirmacion()">
                    <i class="fas fa-edit me-2"></i>Editar
                </button>
                <button type="button" class="btn btn-gold" onclick="confirmarYEnviar()">
                    <i class="fas fa-check me-2"></i>Confirmar Alquiler
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ver Alquiler -->
<div class="modal fade" id="verAlquilerModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl">
        <div class="modal-content bg-dark-card border-gold">
            <div class="modal-header bg-dark-panel border-gold">
                <h5 class="modal-title text-gold">
                    <i class="fas fa-file-invoice me-2"></i>Alquiler #<span id="verAlquilerId">-</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="verAlquilerContent">
                <div class="text-center py-5">
                    <div class="spinner-border text-gold" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                    <p class="text-light-gray mt-3">Cargando datos del alquiler...</p>
                </div>
            </div>
            <div class="modal-footer bg-dark-panel border-gold">
                <button type="button" class="btn btn-outline-gold" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Cerrar
                </button>
                <button type="button" class="btn btn-gold" onclick="window.print()">
                    <i class="fas fa-print me-2"></i>Imprimir
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Editar Alquiler -->
<div class="modal fade" id="editarAlquilerModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl">
        <div class="modal-content bg-dark-card border-gold">
            <form id="formEditarAlquiler" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header bg-dark-panel border-gold">
                    <h5 class="modal-title text-gold">
                        <i class="fas fa-edit me-2"></i>Editar Alquiler #<span id="editarAlquilerId">-</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="editarAlquilerIdInput" name="alquiler_id">
                    
                    <!-- Cliente -->
                    <div class="card bg-dark-panel border-gold mb-3">
                        <div class="card-header bg-dark border-gold">
                            <h6 class="text-gold mb-0"><i class="fas fa-user me-2"></i>Cliente</h6>
                        </div>
                        <div class="card-body">
                            <select name="cliente_id" id="editClienteSelect" class="form-select bg-dark-panel text-light border-dark" required>
                                <option value="">Buscar cliente...</option>
                                @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id }}">
                                    {{ $cliente->nombre_completo }} - {{ $cliente->tipo_documento }}: {{ $cliente->documento }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Fechas y Montos -->
                    <div class="card bg-dark-panel border-gold mb-3">
                        <div class="card-header bg-dark border-gold">
                            <h6 class="text-gold mb-0"><i class="fas fa-calendar-alt me-2"></i>Fechas y Montos</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label class="form-label text-light">Fecha de Alquiler *</label>
                                    <input type="date" name="fecha_alquiler" id="editFechaAlquiler" class="form-control bg-dark-panel text-light border-dark" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label text-light">Días de Alquiler *</label>
                                    <input type="number" name="dias_alquiler" id="editDiasAlquiler" class="form-control bg-dark-panel text-light border-dark" min="1" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label text-light">Garantía (S/) *</label>
                                    <input type="number" step="0.01" name="garantia" id="editGarantia" class="form-control bg-dark-panel text-light border-dark" min="0" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label text-light">Descuento (S/)</label>
                                    <input type="number" step="0.01" name="descuento" id="editDescuento" class="form-control bg-dark-panel text-light border-dark" min="0" value="0">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Trajes Alquilados -->
                    <div class="card bg-dark-panel border-gold mb-3">
                        <div class="card-header bg-dark border-gold">
                            <h6 class="text-gold mb-0"><i class="fas fa-tshirt me-2"></i>Trajes del Alquiler</h6>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info border-gold bg-dark">
                                <i class="fas fa-info-circle me-2"></i>
                                <small>Modifique las cantidades de los trajes alquilados. Los cambios recalcularán el total automáticamente.</small>
                            </div>
                            <div id="editTrajesContainer" class="row" style="max-height: 300px; overflow-y: auto;">
                                <!-- Se llenará dinámicamente con JavaScript -->
                            </div>
                            <div class="mt-3 p-3 bg-dark border-gold rounded">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="text-light mb-1"><strong>Subtotal:</strong> <span id="editSubtotalDisplay" class="text-gold">S/ 0.00</span></p>
                                        <p class="text-light mb-1"><strong>Descuento:</strong> <span id="editDescuentoDisplay" class="text-warning">S/ 0.00</span></p>
                                        <p class="text-light mb-1"><strong>Garantía:</strong> <span id="editGarantiaDisplay" class="text-info">S/ 0.00</span></p>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <h5 class="text-gold mb-0"><strong>TOTAL: <span id="editTotalDisplay">S/ 0.00</span></strong></h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Observaciones -->
                    <div class="card bg-dark-panel border-gold">
                        <div class="card-header bg-dark border-gold">
                            <h6 class="text-gold mb-0"><i class="fas fa-sticky-note me-2"></i>Observaciones</h6>
                        </div>
                        <div class="card-body">
                            <textarea name="observaciones" id="editObservaciones" class="form-control bg-dark-panel text-light border-dark" rows="3" placeholder="Ingrese observaciones adicionales..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-dark-panel border-gold">
                    <button type="button" class="btn btn-outline-gold" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancelar
                    </button>
                    <button type="submit" class="btn btn-gold btn-lg">
                        <i class="fas fa-save me-2"></i>Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Cancelar Alquiler -->
<div class="modal fade" id="cancelarAlquilerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-dark-card border-gold">
            <form id="formCancelarAlquiler" method="POST">
                @csrf
                <div class="modal-header bg-dark-panel border-gold">
                    <h5 class="modal-title text-gold">
                        <i class="fas fa-ban me-2"></i>Cancelar Alquiler #<span id="cancelarAlquilerId">-</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        ¿Está seguro que desea cancelar este alquiler? Esta acción devolverá el stock de los trajes.
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-light">Motivo de Cancelación *</label>
                        <textarea name="motivo" class="form-control bg-dark-panel text-light border-dark" rows="3" required placeholder="Ingrese el motivo de la cancelación..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-dark-panel border-gold">
                    <button type="button" class="btn btn-outline-gold" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>No, Volver
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-ban me-2"></i>Sí, Cancelar Alquiler
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Nuevo Cliente (nested) -->
<div class="modal fade" id="nuevoClienteModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content bg-dark-card border-gold">
            <form id="formClienteRapido">
                @csrf
                <div class="modal-header bg-dark-panel border-gold">
                    <h5 class="modal-title text-gold">
                        <i class="fas fa-user-plus me-2"></i>Nuevo Cliente Rápido
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-light">Nombre Completo *</label>
                        <input type="text" name="nombre_completo" id="clienteNombreCompleto" class="form-control bg-dark-panel text-light border-dark" required>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-light">Tipo Doc. *</label>
                            <select name="tipo_documento" id="clienteTipoDocumento" class="form-select bg-dark-panel text-light border-dark" required>
                                <option value="DNI">DNI</option>
                                <option value="RUC">RUC</option>
                                <option value="PASAPORTE">Pasaporte</option>
                            </select>
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label text-light">Número *</label>
                            <input type="text" name="documento" id="clienteDocumento" class="form-control bg-dark-panel text-light border-dark" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-light">Teléfono *</label>
                        <input type="text" name="telefono" id="clienteTelefono" class="form-control bg-dark-panel text-light border-dark" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-light">Dirección</label>
                        <input type="text" name="direccion" id="clienteDireccion" class="form-control bg-dark-panel text-light border-dark">
                    </div>
                </div>
                <div class="modal-footer bg-dark-panel border-gold">
                    <button type="button" class="btn btn-outline-gold" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-gold">
                        <i class="fas fa-save me-2"></i>Guardar Cliente
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
console.log('Script de alquileres cargado');

// Función para calcular el total (no hace nada visual, solo para compatibilidad)
function calcularTotal() {
    // Esta función ya no actualiza nada en la vista, solo se mantiene para compatibilidad
    // El cálculo se muestra en el modal de confirmación
}

// Cargar configuración de mora
let moraConfig = null;
fetch('/api/configuracion-mora')
    .then(response => response.json())
    .then(data => {
        moraConfig = data;
        console.log('Configuración de mora cargada:', data);
    })
    .catch(error => {
        console.error('Error al cargar configuración de mora:', error);
    });

// Variable global para guardar el cliente_id seleccionado
let clienteIdGuardado = null;

// Función para abrir el modal de confirmación
function abrirConfirmacionAlquiler() {
    console.log('abrirConfirmacionAlquiler llamado');
    
    // Verificar si el modal de confirmación está en el DOM
    const modalConfirmar = document.getElementById('confirmarAlquilerModal');
    console.log('Modal de confirmación:', modalConfirmar);
    
    // Validar que al menos se haya seleccionado un traje
    let trajesSeleccionados = [];
    const inputs = document.querySelectorAll('.traje-cantidad');
    console.log('Inputs encontrados:', inputs.length);
    
    inputs.forEach(input => {
        const cantidad = parseInt(input.value) || 0;
        if (cantidad > 0) {
            const trajeId = input.dataset.trajeId;
            const precio = parseFloat(input.dataset.precio);
            const cardBody = input.closest('.card-body');
            const nombre = cardBody ? cardBody.querySelector('.card-title')?.textContent : 'Traje';
            
            trajesSeleccionados.push({
                id: trajeId,
                cantidad: cantidad,
                precio: precio,
                nombre: nombre
            });
        }
    });
    
    if (trajesSeleccionados.length === 0) {
        alert('Debes seleccionar al menos un traje');
        return;
    }
    
    // Validar que se haya seleccionado un cliente - USAR LA REFERENCIA DIRECTA AL SELECT
    const clienteSelect = document.getElementById('clienteSelect');
    if (!clienteSelect || !clienteSelect.value) {
        alert('Debes seleccionar un cliente');
        clienteSelect.focus();
        return;
    }
    
    // GUARDAR EL CLIENTE_ID ANTES DE CERRAR EL MODAL
    clienteIdGuardado = clienteSelect.value;
    console.log('Cliente ID seleccionado y GUARDADO:', clienteIdGuardado);
    console.log('Cliente seleccionado:', clienteSelect.options[clienteSelect.selectedIndex].text);
    
    console.log('Trajes seleccionados:', trajesSeleccionados);
    
    // Obtener datos del formulario
    const clienteNombre = clienteSelect.options[clienteSelect.selectedIndex].text;
    const fechaAlquiler = document.querySelector('input[name="fecha_alquiler"]').value;
    const dias = parseInt(document.getElementById('diasAlquiler').value);
    const garantia = parseFloat(document.getElementById('garantia').value) || 0;
    const descuento = parseFloat(document.getElementById('descuento').value) || 0;
    const observaciones = document.querySelector('textarea[name="observaciones"]')?.value || '';
    
    console.log('Datos del formulario:', { clienteNombre, fechaAlquiler, dias, garantia, descuento });
    
    // Calcular fechas
    const fechaInicio = new Date(fechaAlquiler);
    const fechaFin = new Date(fechaInicio);
    fechaFin.setDate(fechaFin.getDate() + dias);
    
    // Calcular totales
    let subtotal = 0;
    let resumenTrajesHTML = '';
    trajesSeleccionados.forEach(traje => {
        const costoTraje = traje.cantidad * traje.precio * dias;
        subtotal += costoTraje;
        resumenTrajesHTML += `
            <div class="mb-1">
                <strong>${traje.cantidad}x</strong> ${traje.nombre}
                <br><small class="text-light-gray">S/ ${traje.precio.toFixed(2)}/día × ${dias} días = S/ ${costoTraje.toFixed(2)}</small>
            </div>
        `;
    });
    
    const totalConGarantia = subtotal - descuento + garantia;
    
    // Calcular información de mora
    let moraInfoHTML = 'Consultar configuración de mora en el sistema';
    if (moraConfig && !moraConfig.error) {
        if (moraConfig.tipo_calculo === 'FIJO') {
            moraInfoHTML = `<strong>Mora Fija:</strong> S/ ${parseFloat(moraConfig.monto_mora_diario).toFixed(2)} por día de retraso`;
        } else if (moraConfig.tipo_calculo === 'PORCENTAJE') {
            moraInfoHTML = `<strong>Mora Porcentual:</strong> ${parseFloat(moraConfig.porcentaje).toFixed(2)}% del total por día de retraso`;
        }
        
        if (moraConfig.dias_gracia > 0) {
            moraInfoHTML += `<br><small>Días de gracia: ${moraConfig.dias_gracia} día(s)</small>`;
        }
    }
    
    // Llenar modal de confirmación
    console.log('Buscando elementos del modal de confirmación...');
    console.log('resumenCliente:', document.getElementById('resumenCliente'));
    console.log('resumenFechaInicio:', document.getElementById('resumenFechaInicio'));
    console.log('resumenDias:', document.getElementById('resumenDias'));
    console.log('resumenFechaFin:', document.getElementById('resumenFechaFin'));
    console.log('resumenTrajes:', document.getElementById('resumenTrajes'));
    console.log('resumenSubtotal:', document.getElementById('resumenSubtotal'));
    console.log('resumenDescuento:', document.getElementById('resumenDescuento'));
    console.log('resumenGarantia:', document.getElementById('resumenGarantia'));
    console.log('resumenTotal:', document.getElementById('resumenTotal'));
    console.log('resumenMoraInfo:', document.getElementById('resumenMoraInfo'));
    
    document.getElementById('resumenCliente').textContent = clienteNombre;
    document.getElementById('resumenFechaInicio').textContent = fechaInicio.toLocaleDateString('es-ES');
    document.getElementById('resumenDias').textContent = dias;
    document.getElementById('resumenFechaFin').textContent = fechaFin.toLocaleDateString('es-ES');
    document.getElementById('resumenTrajes').innerHTML = resumenTrajesHTML;
    document.getElementById('resumenSubtotal').textContent = 'S/ ' + subtotal.toFixed(2);
    document.getElementById('resumenDescuento').textContent = descuento > 0 ? '- S/ ' + descuento.toFixed(2) : 'S/ 0.00';
    document.getElementById('resumenGarantia').textContent = 'S/ ' + garantia.toFixed(2);
    document.getElementById('resumenTotal').textContent = 'S/ ' + totalConGarantia.toFixed(2);
    
    // Llenar resumenMoraInfo si existe
    const resumenMoraInfoEl = document.getElementById('resumenMoraInfo');
    if (resumenMoraInfoEl) {
        resumenMoraInfoEl.innerHTML = moraInfoHTML;
    }
    
    if (observaciones) {
        document.getElementById('resumenObservaciones').textContent = observaciones;
        document.getElementById('resumenObservacionesContainer').style.display = 'block';
    } else {
        document.getElementById('resumenObservacionesContainer').style.display = 'none';
    }
    
    // Cerrar modal de alquiler y abrir confirmación
    const modalAlquiler = bootstrap.Modal.getInstance(document.getElementById('nuevoAlquilerModal'));
    if (modalAlquiler) {
        // NO CERRAR EL MODAL, SOLO OCULTARLO
        document.getElementById('nuevoAlquilerModal').style.display = 'none';
    }
    
    setTimeout(() => {
        const modalConfirmar = new bootstrap.Modal(document.getElementById('confirmarAlquilerModal'));
        modalConfirmar.show();
    }, 100);
}

function cerrarConfirmacion() {
    console.log('cerrarConfirmacion llamado');
    const modalConfirmar = bootstrap.Modal.getInstance(document.getElementById('confirmarAlquilerModal'));
    if (modalConfirmar) {
        modalConfirmar.hide();
    }
    
    setTimeout(() => {
        // Restaurar display del modal de alquiler
        document.getElementById('nuevoAlquilerModal').style.display = 'block';
        const modalAlquiler = new bootstrap.Modal(document.getElementById('nuevoAlquilerModal'));
        modalAlquiler.show();
    }, 100);
}

// Función para limpiar el modal de nuevo alquiler
function limpiarModalAlquiler() {
    const form = document.querySelector('#nuevoAlquilerModal form');
    if (form) {
        form.reset();
        
        // Limpiar campos de cantidad de trajes
        const inputsCantidad = document.querySelectorAll('.traje-cantidad');
        inputsCantidad.forEach(input => {
            input.value = 0;
        });
        
        // Restaurar valor por defecto de días
        const diasInput = document.getElementById('diasAlquiler');
        if (diasInput) {
            diasInput.value = 3;
        }
        
        // Restaurar fecha actual
        const fechaInput = document.querySelector('input[name="fecha_alquiler"]');
        if (fechaInput) {
            fechaInput.value = new Date().toISOString().split('T')[0];
        }
        
        // Restaurar garantía por defecto
        const garantiaInput = document.getElementById('garantia');
        if (garantiaInput) {
            garantiaInput.value = 100;
        }
        
        // Limpiar descuento
        const descuentoInput = document.getElementById('descuento');
        if (descuentoInput) {
            descuentoInput.value = 0;
        }
        
        // Limpiar observaciones
        const obsInput = document.querySelector('textarea[name="observaciones"]');
        if (obsInput) {
            obsInput.value = '';
        }
    }
}

// Event listener para limpiar el modal cuando se cierre
document.addEventListener('DOMContentLoaded', function() {
    const modalAlquiler = document.getElementById('nuevoAlquilerModal');
    if (modalAlquiler) {
        modalAlquiler.addEventListener('hidden.bs.modal', function() {
            limpiarModalAlquiler();
        });
    }
    
    // Sincronizar Select2 con el campo original cuando se cambie
    $('#clienteSelect').on('change', function() {
        console.log('Cliente cambiado:', $(this).val());
    });
});

function confirmarYEnviar() {
    console.log('confirmarYEnviar llamado');
    
    // Preparar formulario con trajes seleccionados
    const form = document.querySelector('#nuevoAlquilerModal form');
    if (!form) {
        console.error('Formulario no encontrado');
        return;
    }
    
    // Verificar cliente_id - USAR EL CLIENTE_ID GUARDADO
    console.log('clienteIdGuardado:', clienteIdGuardado);
    
    if (!clienteIdGuardado) {
        alert('Debes seleccionar un cliente');
        return;
    }
    
    // Asegurar que el select tenga el valor correcto
    const clienteSelect = document.getElementById('clienteSelect');
    if (clienteSelect) {
        clienteSelect.value = clienteIdGuardado;
        console.log('clienteSelect value restaurado:', clienteSelect.value);
    }
    
    // Cerrar modal de confirmación ANTES de verificar
    const modalConfirmar = bootstrap.Modal.getInstance(document.getElementById('confirmarAlquilerModal'));
    if (modalConfirmar) {
        modalConfirmar.hide();
    }
    
    // Restaurar el modal de alquiler para acceder a los inputs
    document.getElementById('nuevoAlquilerModal').style.display = 'block';
    
    // Verificar que al menos un traje tenga cantidad > 0
    let tieneTrajescantidad = false;
    let trajesConCantidad = [];
    document.querySelectorAll('.traje-cantidad').forEach(input => {
        const cantidad = parseInt(input.value) || 0;
        console.log(`Traje ID: ${input.dataset.trajeId}, Cantidad: ${cantidad}, Name: ${input.name}`);
        if (cantidad > 0) {
            tieneTrajescantidad = true;
            trajesConCantidad.push({
                id: input.dataset.trajeId,
                cantidad: cantidad,
                name: input.name
            });
        }
    });
    
    console.log('Tiene trajes con cantidad > 0:', tieneTrajescantidad);
    console.log('Trajes con cantidad:', trajesConCantidad);
    
    if (!tieneTrajescantidad) {
        alert('Debe seleccionar al menos un traje con cantidad mayor a 0');
        // Reabrir modal de alquiler
        setTimeout(() => {
            const modalAlquiler = new bootstrap.Modal(document.getElementById('nuevoAlquilerModal'));
            modalAlquiler.show();
        }, 300);
        return;
    }
    
    console.log('Enviando formulario...');
    
    // Enviar formulario directamente
    form.submit();
}

$(document).ready(function() {
    console.log('document.ready ejecutado');
    
    // Inicializar Select2 para clientes
    $('#clienteSelect').select2({
        theme: 'bootstrap-5',
        placeholder: 'Buscar cliente por nombre o documento...',
        allowClear: true,
        dropdownParent: $('#nuevoAlquilerModal'),
        width: '100%',
        language: {
            noResults: function() {
                return "No se encontraron resultados";
            },
            searching: function() {
                return "Buscando...";
            }
        }
    });

    // Reiniciar Select2 cuando se abre el modal
    $('#nuevoAlquilerModal').on('shown.bs.modal', function() {
        console.log('Modal abierto');
        $('#clienteSelect').select2('destroy');
        $('#clienteSelect').select2({
            theme: 'bootstrap-5',
            placeholder: 'Buscar cliente por nombre o documento...',
            allowClear: true,
            dropdownParent: $('#nuevoAlquilerModal'),
            width: '100%',
            language: {
                noResults: function() {
                    return "No se encontraron resultados";
                },
                searching: function() {
                    return "Buscando...";
                }
            }
        });
    });

    // Guardar el estado del modal de alquiler
    window.modalAlquilerBackdrop = null;
    
    // Función para ver un alquiler en modal
    window.verAlquiler = function(alquilerId) {
        console.log('Ver alquiler:', alquilerId);
        
        // Cargar datos del alquiler
        fetch('/api/alquileres/' + alquilerId + '/detalle')
            .then(response => response.json())
            .then(data => {
                console.log('Datos del alquiler:', data);
                llenarModalVerAlquiler(data);
                
                // Mostrar modal
                const modalVer = new bootstrap.Modal(document.getElementById('verAlquilerModal'));
                modalVer.show();
            })
            .catch(error => {
                console.error('Error al cargar alquiler:', error);
                alert('Error al cargar los datos del alquiler');
            });
    };
    
    // Función para editar un alquiler
    window.editarAlquiler = function(alquilerId) {
        console.log('Editar alquiler:', alquilerId);
        
        // Cargar datos del alquiler
        fetch('/api/alquileres/' + alquilerId + '/detalle')
            .then(response => response.json())
            .then(data => {
                console.log('Datos del alquiler para editar:', data);
                
                // Llenar datos básicos
                document.getElementById('editarAlquilerId').textContent = data.id;
                document.getElementById('editarAlquilerIdInput').value = data.id;
                
                // Inicializar Select2 para el cliente
                $('#editClienteSelect').select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Buscar cliente por nombre o documento...',
                    allowClear: true,
                    dropdownParent: $('#editarAlquilerModal'),
                    width: '100%',
                    language: {
                        noResults: function() {
                            return "No se encontraron resultados";
                        },
                        searching: function() {
                            return "Buscando...";
                        }
                    }
                });
                
                // Establecer el valor del cliente
                $('#editClienteSelect').val(data.cliente_id).trigger('change');
                
                document.getElementById('editFechaAlquiler').value = data.fecha_alquiler.split('T')[0];
                document.getElementById('editDiasAlquiler').value = data.dias_alquiler;
                document.getElementById('editGarantia').value = data.garantia || 0;
                document.getElementById('editDescuento').value = data.descuento || 0;
                document.getElementById('editObservaciones').value = data.observaciones || '';
                
                // Llenar trajes
                const trajesContainer = document.getElementById('editTrajesContainer');
                trajesContainer.innerHTML = '';
                
                if (data.detalles && data.detalles.length > 0) {
                    data.detalles.forEach(detalle => {
                        const trajeCard = `
                            <div class="col-md-4 mb-3">
                                <div class="card bg-dark border-dark h-100">
                                    <div class="card-body p-2">
                                        <h6 class="card-title text-light small mb-1">${detalle.traje.nombre}</h6>
                                        <p class="text-gold small mb-1">S/ ${parseFloat(detalle.precio_unitario).toFixed(2)}/día</p>
                                        <p class="text-light-gray small mb-2">Stock actual: ${detalle.traje.stock_disponible + detalle.cantidad}</p>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-dark text-light border-dark">Cant.</span>
                                            <input type="number" 
                                                   class="form-control bg-dark-panel text-light border-dark edit-traje-cantidad" 
                                                   data-precio="${detalle.precio_unitario}"
                                                   data-traje-id="${detalle.traje_id}"
                                                   data-stock-disponible="${detalle.traje.stock_disponible + detalle.cantidad}"
                                                   min="0" 
                                                   max="${detalle.traje.stock_disponible + detalle.cantidad}" 
                                                   value="${detalle.cantidad}"
                                                   onchange="recalcularTotalEdicion()"
                                                   name="trajes[${detalle.traje_id}][cantidad]">
                                            <input type="hidden" name="trajes[${detalle.traje_id}][traje_id]" value="${detalle.traje_id}">
                                            <input type="hidden" name="trajes[${detalle.traje_id}][precio_unitario]" value="${detalle.precio_unitario}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        trajesContainer.innerHTML += trajeCard;
                    });
                }
                
                // Configurar action del formulario
                document.getElementById('formEditarAlquiler').action = '/alquileres/' + data.id;
                
                // Recalcular totales iniciales
                recalcularTotalEdicion();
                
                // Mostrar modal
                const modalEditar = new bootstrap.Modal(document.getElementById('editarAlquilerModal'));
                modalEditar.show();
            })
            .catch(error => {
                console.error('Error al cargar alquiler:', error);
                alert('Error al cargar los datos del alquiler');
            });
    };
    
    // Limpiar Select2 cuando se cierra el modal de editar
    $('#editarAlquilerModal').on('hidden.bs.modal', function() {
        if ($('#editClienteSelect').data('select2')) {
            $('#editClienteSelect').select2('destroy');
        }
    });
    
    // Función para recalcular total en el modal de edición
    window.recalcularTotalEdicion = function() {
        const dias = parseInt(document.getElementById('editDiasAlquiler').value) || 0;
        const garantia = parseFloat(document.getElementById('editGarantia').value) || 0;
        const descuento = parseFloat(document.getElementById('editDescuento').value) || 0;
        
        let subtotal = 0;
        document.querySelectorAll('.edit-traje-cantidad').forEach(input => {
            const cantidad = parseInt(input.value) || 0;
            const precio = parseFloat(input.dataset.precio) || 0;
            subtotal += cantidad * precio * dias;
        });
        
        const total = subtotal - descuento + garantia;
        
        document.getElementById('editSubtotalDisplay').textContent = 'S/ ' + subtotal.toFixed(2);
        document.getElementById('editDescuentoDisplay').textContent = 'S/ ' + descuento.toFixed(2);
        document.getElementById('editGarantiaDisplay').textContent = 'S/ ' + garantia.toFixed(2);
        document.getElementById('editTotalDisplay').textContent = 'S/ ' + total.toFixed(2);
    };
    
    // Event listeners para recalcular
    $(document).ready(function() {
        $('#editDiasAlquiler, #editGarantia, #editDescuento').on('input change', function() {
            recalcularTotalEdicion();
        });
    });
    
    // Función para cancelar un alquiler
    window.cancelarAlquiler = function(alquilerId) {
        console.log('Cancelar alquiler:', alquilerId);
        
        document.getElementById('cancelarAlquilerId').textContent = alquilerId;
        document.getElementById('formCancelarAlquiler').action = '/alquileres/' + alquilerId + '/cancelar';
        
        const modalCancelar = new bootstrap.Modal(document.getElementById('cancelarAlquilerModal'));
        modalCancelar.show();
    };
    
    // Función para llenar el modal de ver alquiler
    window.llenarModalVerAlquiler = function(alquiler) {
        const content = document.getElementById('verAlquilerContent');
        document.getElementById('verAlquilerId').textContent = alquiler.id || '-';
        
        let clienteHTML = '<p class="text-warning">Cliente no encontrado</p>';
        if (alquiler.cliente) {
            clienteHTML = `
                <p class="text-light"><strong>Nombre:</strong> ${alquiler.cliente.nombre_completo || 'N/A'}</p>
                <p class="text-light"><strong>Documento:</strong> ${alquiler.cliente.tipo_documento || ''} ${alquiler.cliente.documento || 'N/A'}</p>
                <p class="text-light"><strong>Teléfono:</strong> ${alquiler.cliente.telefono || 'N/A'}</p>
                ${alquiler.cliente.email ? `<p class="text-light"><strong>Email:</strong> ${alquiler.cliente.email}</p>` : ''}
            `;
        }
        
        let detallesHTML = '';
        let subtotal = 0;
        
        if (alquiler.detalles && alquiler.detalles.length > 0) {
            detallesHTML = '<table class="table table-dark table-sm"><thead><tr><th>Traje</th><th>Cat.</th><th>Cant.</th><th>Precio/día</th><th>Días</th><th>Subtotal</th></tr></thead><tbody>';
            
            alquiler.detalles.forEach(detalle => {
                const detalleSubtotal = parseFloat(detalle.subtotal) || 0;
                const detallePrecio = parseFloat(detalle.precio_unitario) || 0;
                const detalleCantidad = parseInt(detalle.cantidad) || 0;
                subtotal += detalleSubtotal;
                
                detallesHTML += `
                    <tr>
                        <td class="text-light">${detalle.traje?.nombre || 'Traje no encontrado'}</td>
                        <td class="text-light-gray">${detalle.traje?.categoria?.nombre || '-'}</td>
                        <td class="text-center">${detalleCantidad}</td>
                        <td class="text-gold">S/ ${detallePrecio.toFixed(2)}</td>
                        <td class="text-center">${alquiler.dias_alquiler || 0}</td>
                        <td class="text-gold">S/ ${detalleSubtotal.toFixed(2)}</td>
                    </tr>
                `;
            });
            
            detallesHTML += '</tbody></table>';
        } else {
            detallesHTML = '<p class="text-light-gray">No hay trajes registrados para este alquiler</p>';
        }
        
        const estadoClass = {
            'PENDIENTE': 'bg-warning text-dark',
            'ACTIVO': 'bg-info',
            'DEVUELTO': 'bg-success',
            'DEVUELTO_CON_MORA': 'bg-danger',
            'CANCELADO': 'bg-secondary'
        }[alquiler.estado] || 'bg-secondary';
        
        // Valores seguros con defaults
        const alquilerSubtotal = parseFloat(alquiler.subtotal) || 0;
        const alquilerDescuento = parseFloat(alquiler.descuento) || 0;
        const alquilerMora = parseFloat(alquiler.mora) || 0;
        const alquilerGarantia = parseFloat(alquiler.garantia) || 0;
        const alquilerTotal = parseFloat(alquiler.total) || 0;
        
        content.innerHTML = `
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card bg-dark-panel border-gold">
                        <div class="card-header bg-dark border-gold">
                            <h6 class="text-gold mb-0"><i class="fas fa-user me-2"></i>Información del Cliente</h6>
                        </div>
                        <div class="card-body">
                            ${clienteHTML}
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card bg-dark-panel border-gold">
                        <div class="card-header bg-dark border-gold">
                            <h6 class="text-gold mb-0"><i class="fas fa-calendar me-2"></i>Detalles del Alquiler</h6>
                        </div>
                        <div class="card-body">
                            <p class="text-light"><strong>Fecha Alquiler:</strong> ${alquiler.fecha_alquiler ? new Date(alquiler.fecha_alquiler).toLocaleDateString('es-ES') : 'No registrada'}</p>
                            <p class="text-light"><strong>Fecha Devolución:</strong> ${alquiler.fecha_limite_devolucion ? new Date(alquiler.fecha_limite_devolucion).toLocaleDateString('es-ES') : 'No registrada'}</p>
                            <p class="text-light"><strong>Días:</strong> ${alquiler.dias_alquiler || 0}</p>
                            <p class="text-light"><strong>Estado:</strong> <span class="badge ${estadoClass}">${alquiler.estado || 'N/A'}</span></p>
                            ${alquiler.observaciones ? `<p class="text-light"><strong>Observaciones:</strong> ${alquiler.observaciones}</p>` : ''}
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card bg-dark-panel border-gold mb-3">
                <div class="card-header bg-dark border-gold">
                    <h6 class="text-gold mb-0"><i class="fas fa-tshirt me-2"></i>Trajes Alquilados</h6>
                </div>
                <div class="card-body">
                    ${detallesHTML}
                </div>
                <div class="card-footer bg-dark-panel border-gold">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="text-light mb-0"><strong>Subtotal:</strong> S/ ${alquilerSubtotal.toFixed(2)}</p>
                            ${alquilerDescuento > 0 ? '<p class="text-warning mb-0"><strong>Descuento:</strong> -S/ ' + alquilerDescuento.toFixed(2) + '</p>' : ''}
                            ${alquilerGarantia > 0 ? '<p class="text-info mb-0"><strong>Garantía:</strong> S/ ' + alquilerGarantia.toFixed(2) + '</p>' : ''}
                            ${alquilerMora > 0 ? '<p class="text-danger mb-0"><strong>Mora:</strong> +S/ ' + alquilerMora.toFixed(2) + '</p>' : ''}
                            <hr class="border-gold">
                            <p class="text-gold fs-5 mb-0"><strong>TOTAL:</strong> S/ ${alquilerTotal.toFixed(2)}</p>
                        </div>
                    </div>
                </div>
            </div>
        `;
    };
});

function abrirModalClienteDesdeAlquiler() {
    console.log('abrirModalClienteDesdeAlquiler llamado');
    // Ocultar el modal de alquiler temporalmente
    const modalAlquiler = bootstrap.Modal.getInstance(document.getElementById('nuevoAlquilerModal'));
    if (modalAlquiler) {
        modalAlquiler.hide();
    }
    
    // Guardar el backdrop
    setTimeout(() => {
        window.modalAlquilerBackdrop = document.querySelector('.modal-backdrop');
        if (window.modalAlquilerBackdrop) {
            window.modalAlquilerBackdrop.style.display = 'none';
        }
        
        // Abrir modal de cliente
        const modalCliente = new bootstrap.Modal(document.getElementById('nuevoClienteModal'));
        modalCliente.show();
    }, 300);
}

// Manejar el envío del formulario de cliente rápido
document.getElementById('formClienteRapido').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('{{ route("clientes.store") }}', {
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
            // Cerrar modal de cliente
            const modalCliente = bootstrap.Modal.getInstance(document.getElementById('nuevoClienteModal'));
            modalCliente.hide();
            
            // Limpiar el formulario
            document.getElementById('formClienteRapido').reset();
            
            // Restaurar el backdrop del modal de alquiler
            setTimeout(() => {
                if (window.modalAlquilerBackdrop) {
                    window.modalAlquilerBackdrop.style.display = 'block';
                }
                
                // Reabrir modal de alquiler
                const modalAlquiler = new bootstrap.Modal(document.getElementById('nuevoAlquilerModal'));
                modalAlquiler.show();
                
                // Agregar el nuevo cliente al select
                const newOption = new Option(
                    data.data.nombre_completo + ' - ' + data.data.tipo_documento + ': ' + data.data.documento,
                    data.data.id,
                    true,
                    true
                );
                $('#clienteSelect').append(newOption).trigger('change');
                
                alert('Cliente registrado exitosamente');
            }, 300);
        } else {
            alert(data.message || 'Error al guardar el cliente');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al procesar la solicitud');
    });
});

// Limpiar backdrop cuando se cierra el modal de cliente sin guardar
document.getElementById('nuevoClienteModal').addEventListener('hidden.bs.modal', function() {
    // Verificar si debe restaurar el modal de alquiler
    if (window.modalAlquilerBackdrop) {
        window.modalAlquilerBackdrop.style.display = 'block';
        const modalAlquiler = new bootstrap.Modal(document.getElementById('nuevoAlquilerModal'));
        modalAlquiler.show();
        window.modalAlquilerBackdrop = null;
    }
});
</script>
@endpush
@endsection
