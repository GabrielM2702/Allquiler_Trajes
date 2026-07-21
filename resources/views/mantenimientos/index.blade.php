@extends('layouts.app')

@section('title', 'Mantenimientos')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-gold mb-0">
            <i class="fas fa-tools me-2"></i>Mantenimientos de Trajes
        </h2>
        <button class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#mantenimientoModal" onclick="resetMantenimientoModal()">
            <i class="fas fa-plus me-2"></i>Nuevo Mantenimiento
        </button>
    </div>

    <!-- Filtros -->
    <div class="card bg-dark-card border-gold mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('mantenimientos.index') }}" class="row g-3">
                <div class="col-md-4">
                    <select name="estado" class="form-select bg-dark-panel text-light border-dark">
                        <option value="">Todos los estados</option>
                        <option value="PENDIENTE">Pendiente</option>
                        <option value="EN_PROCESO">En Proceso</option>
                        <option value="COMPLETADO">Completado</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <select name="tipo" class="form-select bg-dark-panel text-light border-dark">
                        <option value="">Todos los tipos</option>
                        <option value="LIMPIEZA">Limpieza</option>
                        <option value="REPARACION">Reparación</option>
                        <option value="REVISION">Revisión</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-gold w-100">
                        <i class="fas fa-search me-2"></i>Buscar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de Mantenimientos -->
    <div class="card bg-dark-card border-gold">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-dark table-hover">
                    <thead>
                        <tr class="border-gold">
                            <th>ID</th>
                            <th>Traje</th>
                            <th>Tipo</th>
                            <th>Fecha Inicio</th>
                            <th>Fecha Fin</th>
                            <th>Costo</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mantenimientos as $mantenimiento)
                        <tr>
                            <td class="text-gold">#{{ $mantenimiento->id }}</td>
                            <td>{{ $mantenimiento->traje->nombre }}</td>
                            <td><span class="badge bg-info">{{ $mantenimiento->tipo }}</span></td>
                            <td>{{ $mantenimiento->fecha_mantenimiento->format('d/m/Y') }}</td>
                            <td>{{ $mantenimiento->fecha_completado?->format('d/m/Y') ?? '-' }}</td>
                            <td class="text-gold">S/ {{ number_format($mantenimiento->costo, 2) }}</td>
                            <td>
                                @php
                                    $badgeClass = match($mantenimiento->estado) {
                                        'PENDIENTE' => 'bg-warning text-dark',
                                        'EN_PROCESO' => 'bg-info',
                                        'COMPLETADO' => 'bg-success',
                                        default => 'bg-secondary'
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ str_replace('_', ' ', $mantenimiento->estado) }}</span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-gold" title="Ver" onclick="verMantenimiento({{ $mantenimiento->id }})">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @if($mantenimiento->estado !== 'COMPLETADO')
                                <button class="btn btn-sm btn-gold" title="Editar" onclick="editMantenimiento({{ $mantenimiento->id }})" data-bs-toggle="modal" data-bs-target="#mantenimientoModal">
                                    <i class="fas fa-edit"></i>
                                </button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-light-gray py-4">
                                No hay mantenimientos registrados
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($mantenimientos->hasPages())
            <div class="mt-3">
                {{ $mantenimientos->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Mantenimiento -->
<div class="modal fade" id="mantenimientoModal" tabindex="-1" aria-labelledby="mantenimientoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-dark-card border-gold">
            <form id="mantenimientoForm">
                @csrf
                <input type="hidden" id="mantenimientoId" name="mantenimiento_id">
                <input type="hidden" id="mantenimientoMethod" name="_method" value="POST">
                
                <div class="modal-header border-gold">
                    <h5 class="modal-title text-gold" id="mantenimientoModalLabel">
                        <i class="fas fa-tools me-2"></i><span id="mantenimientoModalTitle">Nuevo Mantenimiento</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
                    <div class="row g-3">
                        <!-- Traje -->
                        <div class="col-12">
                            <label class="form-label text-gold">Traje <span class="text-danger">*</span></label>
                            <select class="form-select bg-dark-panel text-light border-dark" id="mantenimientoTrajeId" name="traje_id" required>
                                <option value="">Seleccionar traje...</option>
                                @foreach($trajes as $traje)
                                <option value="{{ $traje->id }}">{{ $traje->nombre }} - {{ $traje->codigo }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- Tipo de Mantenimiento -->
                        <div class="col-md-6">
                            <label class="form-label text-gold">Tipo de Mantenimiento <span class="text-danger">*</span></label>
                            <select class="form-select bg-dark-panel text-light border-dark" id="mantenimientoTipo" name="tipo_mantenimiento" required>
                                <option value="">Seleccionar...</option>
                                <option value="LIMPIEZA">Limpieza</option>
                                <option value="REPARACION">Reparación</option>
                                <option value="REVISION">Revisión</option>
                                <option value="OTRO">Otro</option>
                            </select>
                        </div>
                        
                        <!-- Estado -->
                        <div class="col-md-6">
                            <label class="form-label text-gold">Estado <span class="text-danger">*</span></label>
                            <select class="form-select bg-dark-panel text-light border-dark" id="mantenimientoEstado" name="estado" required>
                                <option value="PENDIENTE">Pendiente</option>
                                <option value="EN_PROCESO">En Proceso</option>
                                <option value="COMPLETADO">Completado</option>
                            </select>
                        </div>
                        
                        <!-- Fecha Inicio -->
                        <div class="col-md-6">
                            <label class="form-label text-gold">Fecha Inicio <span class="text-danger">*</span></label>
                            <input type="date" class="form-control bg-dark-panel text-light border-dark" id="mantenimientoFechaInicio" name="fecha_inicio" value="{{ date('Y-m-d') }}" required>
                        </div>
                        
                        <!-- Fecha Fin -->
                        <div class="col-md-6">
                            <label class="form-label text-gold">Fecha Fin Estimada</label>
                            <input type="date" class="form-control bg-dark-panel text-light border-dark" id="mantenimientoFechaFin" name="fecha_fin">
                        </div>
                        
                        <!-- Costo -->
                        <div class="col-md-12">
                            <label class="form-label text-gold">Costo del Mantenimiento (S/) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control bg-dark-panel text-light border-dark" id="mantenimientoCosto" name="costo_mantenimiento" required min="0">
                        </div>
                        
                        <!-- Descripción del Problema -->
                        <div class="col-12">
                            <label class="form-label text-gold">Descripción del Problema <span class="text-danger">*</span></label>
                            <textarea class="form-control bg-dark-panel text-light border-dark" id="mantenimientoDescripcion" name="descripcion_problema" rows="3" required></textarea>
                        </div>
                        
                        <!-- Solución -->
                        <div class="col-12">
                            <label class="form-label text-gold">Solución Aplicada</label>
                            <textarea class="form-control bg-dark-panel text-light border-dark" id="mantenimientoSolucion" name="solucion" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer border-gold">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-gold">
                        <i class="fas fa-save me-2"></i><span id="mantenimientoBtnSubmit">Guardar</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Ver Mantenimiento -->
<div class="modal fade" id="verMantenimientoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-dark-card border-gold">
            <div class="modal-header border-gold">
                <h5 class="modal-title text-gold">
                    <i class="fas fa-info-circle me-2"></i>Detalles del Mantenimiento
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="text-gold small">Traje:</label>
                        <p class="text-light" id="verTraje">-</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-gold small">Tipo:</label>
                        <p class="text-light" id="verTipo">-</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-gold small">Estado:</label>
                        <p id="verEstado">-</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-gold small">Costo:</label>
                        <p class="text-gold" id="verCosto">-</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-gold small">Fecha Inicio:</label>
                        <p class="text-light" id="verFechaInicio">-</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-gold small">Fecha Fin:</label>
                        <p class="text-light" id="verFechaFin">-</p>
                    </div>
                    <div class="col-12">
                        <label class="text-gold small">Descripción del Problema:</label>
                        <p class="text-light" id="verDescripcion">-</p>
                    </div>
                    <div class="col-12">
                        <label class="text-gold small">Solución:</label>
                        <p class="text-light" id="verSolucion">-</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-gold">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Inicializar Select2 para trajes
    $('#mantenimientoTrajeId').select2({
        theme: 'bootstrap-5',
        placeholder: 'Buscar traje...',
        allowClear: true,
        dropdownParent: $('#mantenimientoModal'),
        width: '100%'
    });
});

function resetMantenimientoModal() {
    document.getElementById('mantenimientoForm').reset();
    document.getElementById('mantenimientoId').value = '';
    document.getElementById('mantenimientoMethod').value = 'POST';
    document.getElementById('mantenimientoModalTitle').textContent = 'Nuevo Mantenimiento';
    document.getElementById('mantenimientoBtnSubmit').textContent = 'Guardar';
    document.getElementById('mantenimientoFechaInicio').value = '{{ date("Y-m-d") }}';
    $('#mantenimientoTrajeId').val(null).trigger('change');
}

function editMantenimiento(id) {
    resetMantenimientoModal();
    document.getElementById('mantenimientoModalTitle').textContent = 'Editar Mantenimiento';
    document.getElementById('mantenimientoBtnSubmit').textContent = 'Actualizar';
    document.getElementById('mantenimientoMethod').value = 'PUT';
    
    fetch(`/mantenimientos/${id}`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => {
            console.log('Response status:', response.status);
            console.log('Response headers:', response.headers);
            
            // Ver el contenido crudo primero
            return response.text().then(text => {
                console.log('Response body:', text);
                try {
                    const data = JSON.parse(text);
                    return { status: response.status, data: data };
                } catch (e) {
                    throw new Error('La respuesta no es JSON válido: ' + text.substring(0, 100));
                }
            });
        })
        .then(({status, data}) => {
            if (status !== 200) {
                throw new Error(`HTTP error! status: ${status}`);
            }
            
            console.log('Datos JSON parseados:', data);
            
            if (!data.traje_id) {
                throw new Error('El mantenimiento no tiene traje_id asociado');
            }
            
            document.getElementById('mantenimientoId').value = data.id;
            $('#mantenimientoTrajeId').val(data.traje_id).trigger('change');
            document.getElementById('mantenimientoTipo').value = data.tipo || '';
            document.getElementById('mantenimientoEstado').value = data.estado || 'PENDIENTE';
            document.getElementById('mantenimientoFechaInicio').value = data.fecha_mantenimiento || '';
            document.getElementById('mantenimientoFechaFin').value = data.fecha_completado || '';
            document.getElementById('mantenimientoCosto').value = data.costo || 0;
            document.getElementById('mantenimientoDescripcion').value = data.descripcion || '';
            document.getElementById('mantenimientoSolucion').value = data.observaciones || '';
        })
        .catch(error => {
            console.error('Error completo:', error);
            alert('Error al cargar los datos del mantenimiento: ' + error.message + '\n\nRevisa la consola (F12) para más detalles.');
            
            // Cerrar modal si hay error
            const modal = bootstrap.Modal.getInstance(document.getElementById('mantenimientoModal'));
            if (modal) {
                modal.hide();
            }
        });
}

function verMantenimiento(id) {
    fetch(`/mantenimientos/${id}`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => {
            console.log('Response status:', response.status);
            
            return response.text().then(text => {
                console.log('Response body:', text);
                try {
                    const data = JSON.parse(text);
                    return { status: response.status, data: data };
                } catch (e) {
                    throw new Error('La respuesta no es JSON válido: ' + text.substring(0, 100));
                }
            });
        })
        .then(({status, data}) => {
            if (status !== 200) {
                throw new Error(`HTTP error! status: ${status}`);
            }
            
            console.log('Ver mantenimiento datos:', data);
            
            // Verificar que tenga la relación traje
            if (!data.traje) {
                throw new Error('No se encontró información del traje asociado');
            }
            
            document.getElementById('verTraje').textContent = data.traje.nombre || 'Sin nombre';
            document.getElementById('verTipo').textContent = data.tipo || 'No especificado';
            
            const estadoBadge = {
                'PENDIENTE': '<span class="badge bg-warning text-dark">Pendiente</span>',
                'EN_PROCESO': '<span class="badge bg-info">En Proceso</span>',
                'COMPLETADO': '<span class="badge bg-success">Completado</span>'
            };
            document.getElementById('verEstado').innerHTML = estadoBadge[data.estado] || data.estado;
            
            document.getElementById('verCosto').textContent = 'S/ ' + (data.costo ? parseFloat(data.costo).toFixed(2) : '0.00');
            document.getElementById('verFechaInicio').textContent = data.fecha_mantenimiento || 'No registrada';
            document.getElementById('verFechaFin').textContent = data.fecha_completado || 'No definida';
            document.getElementById('verDescripcion').textContent = data.descripcion || 'Sin descripción';
            document.getElementById('verSolucion').textContent = data.observaciones || 'Sin solución registrada';
            
            const modal = new bootstrap.Modal(document.getElementById('verMantenimientoModal'));
            modal.show();
        })
        .catch(error => {
            console.error('Error completo:', error);
            alert('Error al cargar los datos del mantenimiento: ' + error.message + '\n\nRevisa la consola (F12) para más detalles.');
        });
}

document.getElementById('mantenimientoForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const mantenimientoId = document.getElementById('mantenimientoId').value;
    const method = document.getElementById('mantenimientoMethod').value;
    
    let url = '{{ route("mantenimientos.store") }}';
    if (method === 'PUT') {
        url = `/mantenimientos/${mantenimientoId}`;
        formData.append('_method', 'PUT');
    }
    
    // Log para debug
    console.log('Enviando datos:');
    for (let pair of formData.entries()) {
        console.log(pair[0] + ': ' + pair[1]);
    }
    
    // Mostrar loading
    const btnSubmit = document.getElementById('mantenimientoBtnSubmit');
    const btnSubmitText = btnSubmit.textContent;
    btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Guardando...';
    btnSubmit.disabled = true;
    
    fetch(url, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        return response.json().then(data => ({
            status: response.status,
            data: data
        }));
    })
    .then(({status, data}) => {
        console.log('Respuesta del servidor:', data);
        
        // Restaurar botón
        btnSubmit.textContent = btnSubmitText;
        btnSubmit.disabled = false;
        
        if (data.success) {
            // Cerrar modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('mantenimientoModal'));
            modal.hide();
            
            // Mostrar mensaje de éxito
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3 shadow-lg';
            alertDiv.style.zIndex = '9999';
            alertDiv.innerHTML = `
                <i class="fas fa-check-circle me-2"></i>${data.message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.body.appendChild(alertDiv);
            
            // Recargar después de 1 segundo
            setTimeout(() => location.reload(), 1000);
        } else {
            // Mostrar errores de validación
            if (data.errors) {
                let errorMsg = 'Errores de validación:\n';
                for (let field in data.errors) {
                    errorMsg += `\n- ${data.errors[field].join(', ')}`;
                }
                alert(errorMsg);
            } else {
                alert(data.message || 'Error al guardar el mantenimiento');
            }
        }
    })
    .catch(error => {
        console.error('Error completo:', error);
        
        // Restaurar botón
        btnSubmit.textContent = btnSubmitText;
        btnSubmit.disabled = false;
        
        alert('Error al procesar la solicitud. Revisa la consola para más detalles.');
    });
});
</script>
@endpush
@endsection
