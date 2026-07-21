@extends('layouts.app')

@section('title', 'Clientes')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-gold mb-0">
            <i class="fas fa-users me-2"></i>Gestión de Clientes
        </h2>
        <button type="button" class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#nuevoClienteModal">
            <i class="fas fa-user-plus me-2"></i>Nuevo Cliente
        </button>
    </div>

    <!-- Filtros -->
    <div class="card bg-dark-card border-gold mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('clientes.index') }}" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="buscar" class="form-control bg-dark-panel text-light border-dark" placeholder="Buscar por nombre o documento..." value="{{ request('buscar') }}">
                </div>
                <div class="col-md-3">
                    <select name="tipo_documento" class="form-select bg-dark-panel text-light border-dark">
                        <option value="">Todos los documentos</option>
                        <option value="DNI" {{ request('tipo_documento') == 'DNI' ? 'selected' : '' }}>DNI</option>
                        <option value="RUC" {{ request('tipo_documento') == 'RUC' ? 'selected' : '' }}>RUC</option>
                        <option value="PASAPORTE" {{ request('tipo_documento') == 'PASAPORTE' ? 'selected' : '' }}>Pasaporte</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="activo" class="form-select bg-dark-panel text-light border-dark">
                        <option value="">Todos</option>
                        <option value="1" {{ request('activo') === '1' ? 'selected' : '' }}>Activos</option>
                        <option value="0" {{ request('activo') === '0' ? 'selected' : '' }}>Inactivos</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-gold w-100">
                        <i class="fas fa-search me-2"></i>Buscar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de Clientes -->
    <div class="card bg-dark-card border-gold">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-dark table-hover">
                    <thead>
                        <tr class="border-gold">
                            <th>ID</th>
                            <th>Nombre Completo</th>
                            <th>Documento</th>
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th>Ubicación</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clientes as $cliente)
                        <tr>
                            <td class="text-gold">#{{ $cliente->id }}</td>
                            <td>{{ $cliente->nombre_completo }}</td>
                            <td>
                                <span class="badge bg-dark-panel">{{ $cliente->tipo_documento }}</span>
                                {{ $cliente->documento }}
                            </td>
                            <td>{{ $cliente->telefono }}</td>
                            <td class="text-light-gray">{{ $cliente->email ?? '-' }}</td>
                            <td class="text-light-gray small">{{ $cliente->distrito->nombre ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $cliente->activo ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $cliente->activo ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-gold" title="Ver" onclick="verCliente({{ $cliente->id }})">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-gold" title="Editar" onclick="editarCliente({{ $cliente->id }})">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-light-gray py-4">
                                <i class="fas fa-user-slash fa-3x mb-3 d-block"></i>
                                No hay clientes registrados
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($clientes->hasPages())
            <div class="mt-3">
                {{ $clientes->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Nuevo Cliente -->
<div class="modal fade" id="nuevoClienteModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl">
        <div class="modal-content bg-dark-card border-gold">
            <form action="{{ route('clientes.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-dark-panel border-gold">
                    <h5 class="modal-title text-gold">
                        <i class="fas fa-user-plus me-2"></i>Nuevo Cliente
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Información Personal -->
                    <div class="card bg-dark-panel border-gold mb-3">
                        <div class="card-header bg-dark border-gold">
                            <h6 class="text-gold mb-0"><i class="fas fa-id-card me-2"></i>Información Personal</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label text-light">Nombre Completo *</label>
                                    <input type="text" name="nombre_completo" class="form-control bg-dark-panel text-light border-dark" placeholder="Ej: Juan Carlos Pérez García" required value="{{ old('nombre_completo') }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label text-light">Tipo Documento *</label>
                                    <select name="tipo_documento" class="form-select bg-dark-panel text-light border-dark" required>
                                        <option value="DNI" {{ old('tipo_documento') == 'DNI' ? 'selected' : '' }}>DNI</option>
                                        <option value="RUC" {{ old('tipo_documento') == 'RUC' ? 'selected' : '' }}>RUC</option>
                                        <option value="PASAPORTE" {{ old('tipo_documento') == 'PASAPORTE' ? 'selected' : '' }}>Pasaporte</option>
                                    </select>
                                </div>
                                <div class="col-md-8 mb-3">
                                    <label class="form-label text-light">Número de Documento *</label>
                                    <input type="text" name="documento" class="form-control bg-dark-panel text-light border-dark" placeholder="Ej: 12345678" required value="{{ old('documento') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-light">Fecha de Nacimiento</label>
                                    <input type="date" name="fecha_nacimiento" class="form-control bg-dark-panel text-light border-dark" value="{{ old('fecha_nacimiento') }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Información de Contacto -->
                    <div class="card bg-dark-panel border-gold mb-3">
                        <div class="card-header bg-dark border-gold">
                            <h6 class="text-gold mb-0"><i class="fas fa-phone me-2"></i>Información de Contacto</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-light">Teléfono *</label>
                                    <input type="text" name="telefono" class="form-control bg-dark-panel text-light border-dark" placeholder="Ej: 987654321" required value="{{ old('telefono') }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-light">Email</label>
                                    <input type="email" name="email" class="form-control bg-dark-panel text-light border-dark" placeholder="Ej: cliente@email.com" value="{{ old('email') }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ubicación -->
                    <div class="card bg-dark-panel border-gold mb-3">
                        <div class="card-header bg-dark border-gold">
                            <h6 class="text-gold mb-0"><i class="fas fa-map-marker-alt me-2"></i>Ubicación</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label text-light">Región</label>
                                    <select id="nuevoRegion" class="form-select bg-dark-panel text-light border-dark" onchange="cargarProvinciasNuevo(this.value)">
                                        <option value="">Seleccionar región...</option>
                                        @foreach($regiones as $region)
                                        <option value="{{ $region->id }}">{{ $region->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label text-light">Provincia</label>
                                    <select id="nuevoProvincia" class="form-select bg-dark-panel text-light border-dark" onchange="cargarDistritosNuevo(this.value)" disabled>
                                        <option value="">Primero seleccione región...</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label text-light">Distrito</label>
                                    <select name="distrito_id" id="nuevoDistrito" class="form-select bg-dark-panel text-light border-dark" disabled>
                                        <option value="">Primero seleccione provincia...</option>
                                    </select>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label text-light">Dirección</label>
                                    <textarea name="direccion" class="form-control bg-dark-panel text-light border-dark" rows="2" placeholder="Ej: Av. Principal 123, Urbanización Los Olivos">{{ old('direccion') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-dark-panel border-gold">
                    <button type="button" class="btn btn-outline-gold" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancelar
                    </button>
                    <button type="submit" class="btn btn-gold btn-lg">
                        <i class="fas fa-save me-2"></i>Guardar Cliente
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Editar Cliente -->
<div class="modal fade" id="editarClienteModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl">
        <div class="modal-content bg-dark-card border-gold">
            <form id="formEditarCliente" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header bg-dark-panel border-gold">
                    <h5 class="modal-title text-gold">
                        <i class="fas fa-user-edit me-2"></i>Editar Cliente #<span id="editarClienteId">-</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="editarClienteContenido">
                    <div class="text-center py-5">
                        <div class="spinner-border text-gold" role="status">
                            <span class="visually-hidden">Cargando...</span>
                        </div>
                        <p class="text-light-gray mt-3">Cargando datos del cliente...</p>
                    </div>
                </div>
                <div class="modal-footer bg-dark-panel border-gold">
                    <button type="button" class="btn btn-outline-gold" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancelar
                    </button>
                    <button type="submit" class="btn btn-gold btn-lg">
                        <i class="fas fa-save me-2"></i>Actualizar Cliente
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Ver Cliente -->
<div class="modal fade" id="verClienteModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl">
        <div class="modal-content bg-dark-card border-gold">
            <div class="modal-header bg-dark-panel border-gold">
                <h5 class="modal-title text-gold">
                    <i class="fas fa-user me-2"></i>Detalles del Cliente #<span id="verClienteId">-</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Información Personal -->
                <div class="card bg-dark-panel border-gold mb-3">
                    <div class="card-header bg-dark border-gold">
                        <h6 class="text-gold mb-0"><i class="fas fa-id-card me-2"></i>Información Personal</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="text-gold small mb-1">Nombre Completo:</label>
                                <p class="text-light mb-0" id="verNombreCompleto">-</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-gold small mb-1">Documento:</label>
                                <p class="text-light mb-0" id="verDocumento">-</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-gold small mb-1">Fecha de Nacimiento:</label>
                                <p class="text-light mb-0" id="verFechaNacimiento">-</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-gold small mb-1">Estado:</label>
                                <p class="mb-0" id="verEstado">-</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información de Contacto -->
                <div class="card bg-dark-panel border-gold mb-3">
                    <div class="card-header bg-dark border-gold">
                        <h6 class="text-gold mb-0"><i class="fas fa-phone me-2"></i>Información de Contacto</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="text-gold small mb-1">Teléfono:</label>
                                <p class="text-light mb-0" id="verTelefono">-</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-gold small mb-1">Email:</label>
                                <p class="text-light mb-0" id="verEmail">-</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ubicación -->
                <div class="card bg-dark-panel border-gold mb-3">
                    <div class="card-header bg-dark border-gold">
                        <h6 class="text-gold mb-0"><i class="fas fa-map-marker-alt me-2"></i>Ubicación</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="text-gold small mb-1">Distrito:</label>
                                <p class="text-light mb-0" id="verDistrito">-</p>
                            </div>
                            <div class="col-12">
                                <label class="text-gold small mb-1">Dirección:</label>
                                <p class="text-light mb-0" id="verDireccion">-</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información del Sistema -->
                <div class="card bg-dark-panel border-gold">
                    <div class="card-header bg-dark border-gold">
                        <h6 class="text-gold mb-0"><i class="fas fa-info-circle me-2"></i>Información del Sistema</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="text-gold small mb-1">Fecha de Registro:</label>
                                <p class="text-light mb-0" id="verFechaRegistro">-</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-gold small mb-1">Última Actualización:</label>
                                <p class="text-light mb-0" id="verFechaActualizacion">-</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-dark-panel border-gold">
                <button type="button" class="btn btn-outline-gold" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Cerrar
                </button>
                <button type="button" class="btn btn-gold" onclick="editarDesdeVer()">
                    <i class="fas fa-edit me-2"></i>Editar Cliente
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let clienteActualId = null;

// Funciones para cargar provincias y distritos (Nuevo Cliente)
function cargarProvinciasNuevo(regionId) {
    const provinciaSelect = document.getElementById('nuevoProvincia');
    const distritoSelect = document.getElementById('nuevoDistrito');
    
    provinciaSelect.innerHTML = '<option value="">Cargando...</option>';
    provinciaSelect.disabled = true;
    distritoSelect.innerHTML = '<option value="">Primero seleccione provincia...</option>';
    distritoSelect.disabled = true;
    
    if (!regionId) {
        provinciaSelect.innerHTML = '<option value="">Primero seleccione región...</option>';
        return;
    }
    
    fetch(`/api/provincias/${regionId}`)
        .then(response => response.json())
        .then(provincias => {
            provinciaSelect.innerHTML = '<option value="">Seleccionar provincia...</option>';
            provincias.forEach(prov => {
                provinciaSelect.innerHTML += `<option value="${prov.id}">${prov.nombre}</option>`;
            });
            provinciaSelect.disabled = false;
        });
}

function cargarDistritosNuevo(provinciaId) {
    const distritoSelect = document.getElementById('nuevoDistrito');
    
    distritoSelect.innerHTML = '<option value="">Cargando...</option>';
    distritoSelect.disabled = true;
    
    if (!provinciaId) {
        distritoSelect.innerHTML = '<option value="">Primero seleccione provincia...</option>';
        return;
    }
    
    fetch(`/api/distritos/${provinciaId}`)
        .then(response => response.json())
        .then(distritos => {
            distritoSelect.innerHTML = '<option value="">Seleccionar distrito...</option>';
            distritos.forEach(dist => {
                distritoSelect.innerHTML += `<option value="${dist.id}">${dist.nombre}</option>`;
            });
            distritoSelect.disabled = false;
        });
}

// Funciones para cargar provincias y distritos (Editar Cliente)
function cargarProvinciasEditar(regionId, provinciaSeleccionada = null) {
    const provinciaSelect = document.getElementById('editProvincia');
    const distritoSelect = document.getElementById('editDistrito');
    
    if (!regionId) {
        provinciaSelect.innerHTML = '<option value="">Primero seleccione región...</option>';
        provinciaSelect.disabled = true;
        distritoSelect.innerHTML = '<option value="">Primero seleccione provincia...</option>';
        distritoSelect.disabled = true;
        return;
    }
    
    fetch(`/api/provincias/${regionId}`)
        .then(response => response.json())
        .then(provincias => {
            provinciaSelect.innerHTML = '<option value="">Seleccionar provincia...</option>';
            provincias.forEach(prov => {
                const selected = provinciaSeleccionada == prov.id ? 'selected' : '';
                provinciaSelect.innerHTML += `<option value="${prov.id}" ${selected}>${prov.nombre}</option>`;
            });
            provinciaSelect.disabled = false;
            
            if (provinciaSeleccionada) {
                // Trigger para cargar distritos
                provinciaSelect.dispatchEvent(new Event('change'));
            }
        });
}

function cargarDistritosEditar(provinciaId, distritoSeleccionado = null) {
    const distritoSelect = document.getElementById('editDistrito');
    
    if (!provinciaId) {
        distritoSelect.innerHTML = '<option value="">Primero seleccione provincia...</option>';
        distritoSelect.disabled = true;
        return;
    }
    
    fetch(`/api/distritos/${provinciaId}`)
        .then(response => response.json())
        .then(distritos => {
            distritoSelect.innerHTML = '<option value="">Seleccionar distrito...</option>';
            distritos.forEach(dist => {
                const selected = distritoSeleccionado == dist.id ? 'selected' : '';
                distritoSelect.innerHTML += `<option value="${dist.id}" ${selected}>${dist.nombre}</option>`;
            });
            distritoSelect.disabled = false;
        });
}

function verCliente(id) {
    clienteActualId = id;
    console.log('Ver cliente:', id);
    
    fetch(`/api/clientes/${id}`)
        .then(response => response.json())
        .then(cliente => {
            console.log('Cliente cargado:', cliente);
            
            document.getElementById('verClienteId').textContent = cliente.id;
            document.getElementById('verNombreCompleto').textContent = cliente.nombre_completo || '-';
            document.getElementById('verDocumento').textContent = `${cliente.tipo_documento || '-'}: ${cliente.documento || '-'}`;
            document.getElementById('verTelefono').textContent = cliente.telefono || '-';
            document.getElementById('verEmail').textContent = cliente.email || 'No registrado';
            document.getElementById('verDistrito').textContent = cliente.distrito?.nombre || 'No registrado';
            document.getElementById('verDireccion').textContent = cliente.direccion || 'No registrada';
            document.getElementById('verFechaNacimiento').textContent = cliente.fecha_nacimiento 
                ? new Date(cliente.fecha_nacimiento).toLocaleDateString('es-ES')
                : 'No registrada';
            
            const estadoBadge = cliente.activo 
                ? '<span class="badge bg-success">Activo</span>' 
                : '<span class="badge bg-secondary">Inactivo</span>';
            document.getElementById('verEstado').innerHTML = estadoBadge;
            
            document.getElementById('verFechaRegistro').textContent = cliente.created_at 
                ? new Date(cliente.created_at).toLocaleDateString('es-ES')
                : '-';
            
            document.getElementById('verFechaActualizacion').textContent = cliente.updated_at 
                ? new Date(cliente.updated_at).toLocaleDateString('es-ES')
                : '-';
            
            const modal = new bootstrap.Modal(document.getElementById('verClienteModal'));
            modal.show();
        })
        .catch(error => {
            console.error('Error al cargar cliente:', error);
            alert('Error al cargar los datos del cliente');
        });
}

function editarDesdeVer() {
    // Cerrar modal de ver
    const modalVer = bootstrap.Modal.getInstance(document.getElementById('verClienteModal'));
    if (modalVer) {
        modalVer.hide();
    }
    
    // Esperar a que se cierre y abrir el de editar
    setTimeout(() => {
        editarCliente(clienteActualId);
    }, 300);
}

function editarCliente(id) {
    clienteActualId = id;
    console.log('Editar cliente:', id);
    
    const modal = new bootstrap.Modal(document.getElementById('editarClienteModal'));
    const form = document.getElementById('formEditarCliente');
    const contenido = document.getElementById('editarClienteContenido');
    
    // Actualizar action del formulario
    form.action = `/clientes/${id}`;
    
    // Cargar datos del cliente
    fetch(`/api/clientes/${id}`)
        .then(response => response.json())
        .then(cliente => {
            console.log('Cliente para editar:', cliente);
            
            document.getElementById('editarClienteId').textContent = cliente.id;
            
            // Obtener datos de ubicación si existen
            let regionId = '';
            let provinciaId = '';
            if (cliente.distrito) {
                provinciaId = cliente.distrito.provincia_id;
                if (cliente.distrito.provincia) {
                    regionId = cliente.distrito.provincia.region_id;
                }
            }
            
            contenido.innerHTML = `
                <!-- Información Personal -->
                <div class="card bg-dark-panel border-gold mb-3">
                    <div class="card-header bg-dark border-gold">
                        <h6 class="text-gold mb-0"><i class="fas fa-id-card me-2"></i>Información Personal</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label text-light">Nombre Completo *</label>
                                <input type="text" name="nombre_completo" class="form-control bg-dark-panel text-light border-dark" value="${cliente.nombre_completo || ''}" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-light">Tipo Documento *</label>
                                <select name="tipo_documento" class="form-select bg-dark-panel text-light border-dark" required>
                                    <option value="DNI" ${cliente.tipo_documento === 'DNI' ? 'selected' : ''}>DNI</option>
                                    <option value="RUC" ${cliente.tipo_documento === 'RUC' ? 'selected' : ''}>RUC</option>
                                    <option value="PASAPORTE" ${cliente.tipo_documento === 'PASAPORTE' ? 'selected' : ''}>Pasaporte</option>
                                </select>
                            </div>
                            <div class="col-md-8 mb-3">
                                <label class="form-label text-light">Número de Documento *</label>
                                <input type="text" name="documento" class="form-control bg-dark-panel text-light border-dark" value="${cliente.documento || ''}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Fecha de Nacimiento</label>
                                <input type="date" name="fecha_nacimiento" class="form-control bg-dark-panel text-light border-dark" value="${cliente.fecha_nacimiento || ''}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-check mt-4">
                                    <input type="checkbox" name="activo" class="form-check-input bg-dark-panel border-dark" id="editActivo" value="1" ${cliente.activo ? 'checked' : ''}>
                                    <label class="form-check-label text-light" for="editActivo">
                                        <i class="fas fa-check-circle me-1"></i>Cliente Activo
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información de Contacto -->
                <div class="card bg-dark-panel border-gold mb-3">
                    <div class="card-header bg-dark border-gold">
                        <h6 class="text-gold mb-0"><i class="fas fa-phone me-2"></i>Información de Contacto</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Teléfono *</label>
                                <input type="text" name="telefono" class="form-control bg-dark-panel text-light border-dark" value="${cliente.telefono || ''}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Email</label>
                                <input type="email" name="email" class="form-control bg-dark-panel text-light border-dark" value="${cliente.email || ''}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ubicación -->
                <div class="card bg-dark-panel border-gold">
                    <div class="card-header bg-dark border-gold">
                        <h6 class="text-gold mb-0"><i class="fas fa-map-marker-alt me-2"></i>Ubicación</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-light">Región</label>
                                <select id="editRegion" class="form-select bg-dark-panel text-light border-dark" onchange="cargarProvinciasEditar(this.value)">
                                    <option value="">Seleccionar región...</option>
                                    @foreach($regiones as $region)
                                    <option value="{{ $region->id }}" ${regionId == {{ $region->id }} ? 'selected' : ''}>{{ $region->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-light">Provincia</label>
                                <select id="editProvincia" class="form-select bg-dark-panel text-light border-dark" onchange="cargarDistritosEditar(this.value)" disabled>
                                    <option value="">Primero seleccione región...</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-light">Distrito</label>
                                <select name="distrito_id" id="editDistrito" class="form-select bg-dark-panel text-light border-dark" disabled>
                                    <option value="">Primero seleccione provincia...</option>
                                </select>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label text-light">Dirección</label>
                                <textarea name="direccion" class="form-control bg-dark-panel text-light border-dark" rows="2">${cliente.direccion || ''}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Cargar ubicación si existe
            if (regionId) {
                cargarProvinciasEditar(regionId, provinciaId);
                if (provinciaId && cliente.distrito_id) {
                    setTimeout(() => {
                        cargarDistritosEditar(provinciaId, cliente.distrito_id);
                    }, 500);
                }
            }
            
            modal.show();
        })
        .catch(error => {
            console.error('Error al cargar cliente:', error);
            alert('Error al cargar los datos del cliente');
        });
}

// Auto-abrir modal si hay errores de validación
@if($errors->any() && old('_method') === null)
document.addEventListener('DOMContentLoaded', function() {
    const modal = new bootstrap.Modal(document.getElementById('nuevoClienteModal'));
    modal.show();
});
@endif
</script>
@endpush
