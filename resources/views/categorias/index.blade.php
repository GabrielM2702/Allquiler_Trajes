@extends('layouts.app')

@section('title', 'Categorías')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-gold mb-1">
                <i class="fas fa-tags me-2"></i>Categorías de Trajes
            </h2>
            <p class="text-light-gray mb-0">Gestiona las categorías de tus trajes típicos</p>
        </div>
        <button class="btn btn-gold shadow-lg" data-bs-toggle="modal" data-bs-target="#categoriaModal" onclick="resetCategoriaModal()">
            <i class="fas fa-plus me-2"></i>Nueva Categoría
        </button>
    </div>

    <!-- Estadísticas Rápidas -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card bg-dark-card border-gold shadow">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 bg-gold bg-opacity-25 rounded p-3">
                            <i class="fas fa-tags fa-2x text-gold"></i>
                        </div>
                        <div class="ms-3">
                            <h3 class="text-gold mb-0">{{ $categorias->total() }}</h3>
                            <p class="text-light-gray mb-0 small">Total Categorías</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark-card border-success shadow">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 bg-success bg-opacity-25 rounded p-3">
                            <i class="fas fa-check-circle fa-2x text-success"></i>
                        </div>
                        <div class="ms-3">
                            <h3 class="text-success mb-0">{{ $categorias->where('activo', true)->count() }}</h3>
                            <p class="text-light-gray mb-0 small">Activas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark-card border-warning shadow">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 bg-warning bg-opacity-25 rounded p-3">
                            <i class="fas fa-tshirt fa-2x text-warning"></i>
                        </div>
                        <div class="ms-3">
                            <h3 class="text-warning mb-0">{{ $categorias->sum('trajes_count') }}</h3>
                            <p class="text-light-gray mb-0 small">Trajes Total</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark-card border-secondary shadow">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 bg-secondary bg-opacity-25 rounded p-3">
                            <i class="fas fa-ban fa-2x text-secondary"></i>
                        </div>
                        <div class="ms-3">
                            <h3 class="text-secondary mb-0">{{ $categorias->where('activo', false)->count() }}</h3>
                            <p class="text-light-gray mb-0 small">Inactivas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Categorías -->
    <div class="card bg-dark-card border-gold shadow-lg">
        <div class="card-header bg-dark border-gold">
            <h5 class="mb-0 text-gold">
                <i class="fas fa-list me-2"></i>Listado de Categorías
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover table-striped mb-0">
                    <thead class="bg-dark-panel">
                        <tr class="border-gold">
                            <th class="text-center" width="80">
                                <i class="fas fa-hashtag text-gold"></i> ID
                            </th>
                            <th>
                                <i class="fas fa-tag text-gold"></i> Nombre
                            </th>
                            <th>
                                <i class="fas fa-align-left text-gold"></i> Descripción
                            </th>
                            <th class="text-center" width="120">
                                <i class="fas fa-tshirt text-gold"></i> Trajes
                            </th>
                            <th class="text-center" width="120">
                                <i class="fas fa-circle text-gold"></i> Estado
                            </th>
                            <th class="text-center" width="100">
                                <i class="fas fa-cogs text-gold"></i> Acciones
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categorias as $categoria)
                        <tr class="categoria-row">
                            <td class="text-center text-gold fw-bold">#{{ $categoria->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-gold bg-opacity-25 rounded-circle p-2 me-2">
                                        <i class="fas fa-tag text-gold"></i>
                                    </div>
                                    <span class="text-light fw-bold">{{ $categoria->nombre }}</span>
                                </div>
                            </td>
                            <td class="text-light-gray">
                                @if($categoria->descripcion)
                                    {{ Str::limit($categoria->descripcion, 80) }}
                                @else
                                    <em class="text-muted">Sin descripción</em>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-gold text-dark fs-6 px-3 py-2">
                                    <i class="fas fa-tshirt me-1"></i>{{ $categoria->trajes_count ?? 0 }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $categoria->activo ? 'bg-success' : 'bg-secondary' }} px-3 py-2">
                                    <i class="fas fa-{{ $categoria->activo ? 'check-circle' : 'times-circle' }} me-1"></i>
                                    {{ $categoria->activo ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-gold" title="Editar categoría" onclick="editCategoria({{ $categoria->id }})" data-bs-toggle="modal" data-bs-target="#categoriaModal">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-tags fa-4x text-gold-light mb-3 d-block"></i>
                                <h5 class="text-light">No hay categorías registradas</h5>
                                <p class="text-light-gray mb-3">Comienza agregando tu primera categoría</p>
                                <button class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#categoriaModal" onclick="resetCategoriaModal()">
                                    <i class="fas fa-plus me-2"></i>Nueva Categoría
                                </button>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($categorias->hasPages())
        <div class="card-footer bg-dark border-gold">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-light-gray">
                    Mostrando <span class="text-gold fw-bold">{{ $categorias->firstItem() }}</span> - <span class="text-gold fw-bold">{{ $categorias->lastItem() }}</span> de <span class="text-gold fw-bold">{{ $categorias->total() }}</span> categorías
                </div>
                <div>
                    {{ $categorias->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Modal Categoría -->
<div class="modal fade" id="categoriaModal" tabindex="-1" aria-labelledby="categoriaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark-card border-gold shadow-lg">
            <form id="categoriaForm">
                @csrf
                <input type="hidden" id="categoriaId" name="categoria_id">
                <input type="hidden" id="categoriaMethod" name="_method" value="POST">
                
                <div class="modal-header bg-dark border-gold">
                    <h5 class="modal-title text-gold" id="categoriaModalLabel">
                        <i class="fas fa-tags me-2"></i><span id="categoriaModalTitle">Nueva Categoría</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-gold fw-bold">
                            <i class="fas fa-tag me-1"></i>Nombre de la Categoría <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control bg-dark-panel text-light border-dark form-control-lg" id="categoriaNombre" name="nombre" placeholder="Ej: Trajes de la Costa, Trajes de la Sierra..." required>
                        <small class="text-light-gray">Nombre único que identifica esta categoría</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label text-gold fw-bold">
                            <i class="fas fa-align-left me-1"></i>Descripción
                        </label>
                        <textarea class="form-control bg-dark-panel text-light border-dark" id="categoriaDescripcion" name="descripcion" rows="4" placeholder="Describe esta categoría de trajes..."></textarea>
                        <small class="text-light-gray">Opcional: Información adicional sobre esta categoría</small>
                    </div>
                    
                    <div class="mb-3" id="categoriaActivoContainer" style="display: none;">
                        <div class="card bg-dark-panel border-secondary p-3">
                            <div class="form-check form-switch">
                                <input type="hidden" name="activo" value="0">
                                <input class="form-check-input" type="checkbox" id="categoriaActivo" name="activo" value="1" checked>
                                <label class="form-check-label text-gold fw-bold" for="categoriaActivo">
                                    <i class="fas fa-toggle-on me-1"></i>Categoría Activa
                                </label>
                                <small class="d-block text-light-gray mt-1">Las categorías inactivas no aparecerán en los formularios</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer bg-dark border-gold">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancelar
                    </button>
                    <button type="submit" class="btn btn-gold">
                        <i class="fas fa-save me-2"></i><span id="categoriaBtnSubmit">Guardar Categoría</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.categoria-row {
    transition: all 0.3s ease;
}
.categoria-row:hover {
    background-color: rgba(212, 160, 23, 0.1) !important;
    transform: translateX(5px);
}
.card {
    transition: all 0.3s ease;
}
.card:hover {
    transform: translateY(-2px);
}
</style>

@push('scripts')
<script>
function resetCategoriaModal() {
    document.getElementById('categoriaForm').reset();
    document.getElementById('categoriaId').value = '';
    document.getElementById('categoriaMethod').value = 'POST';
    document.getElementById('categoriaModalTitle').textContent = 'Nueva Categoría';
    document.getElementById('categoriaBtnSubmit').textContent = 'Guardar Categoría';
    document.getElementById('categoriaActivoContainer').style.display = 'none';
}

function editCategoria(id) {
    resetCategoriaModal();
    document.getElementById('categoriaModalTitle').textContent = 'Editar Categoría';
    document.getElementById('categoriaBtnSubmit').textContent = 'Actualizar Categoría';
    document.getElementById('categoriaMethod').value = 'PUT';
    document.getElementById('categoriaActivoContainer').style.display = 'block';
    
    fetch(`/categorias/${id}`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Datos recibidos:', data);
            document.getElementById('categoriaId').value = data.id;
            document.getElementById('categoriaNombre').value = data.nombre || '';
            document.getElementById('categoriaDescripcion').value = data.descripcion || '';
            document.getElementById('categoriaActivo').checked = data.activo == 1 || data.activo == true;
        })
        .catch(error => {
            console.error('Error completo:', error);
            alert('Error al cargar los datos de la categoría: ' + error.message);
            
            // Cerrar el modal si hay error
            const modal = bootstrap.Modal.getInstance(document.getElementById('categoriaModal'));
            if (modal) {
                modal.hide();
            }
        });
}

document.getElementById('categoriaForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const categoriaId = document.getElementById('categoriaId').value;
    const method = document.getElementById('categoriaMethod').value;
    
    // El campo hidden ya maneja el valor por defecto
    // Si el checkbox está marcado, sobrescribe el valor hidden
    
    let url = '{{ route("categorias.store") }}';
    if (method === 'PUT') {
        url = `/categorias/${categoriaId}`;
        formData.append('_method', 'PUT');
    }
    
    // Log para debug
    console.log('Valores del formulario:');
    for (let pair of formData.entries()) {
        console.log(pair[0] + ': ' + pair[1]);
    }
    
    // Mostrar loading
    const btnSubmit = document.getElementById('categoriaBtnSubmit');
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
    .then(response => response.json())
    .then(data => {
        console.log('Respuesta del servidor:', data);
        if (data.success) {
            // Cerrar modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('categoriaModal'));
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
            // Restaurar botón
            btnSubmit.textContent = btnSubmitText;
            btnSubmit.disabled = false;
            
            alert(data.message || 'Error al guardar la categoría');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        
        // Restaurar botón
        btnSubmit.textContent = btnSubmitText;
        btnSubmit.disabled = false;
        
        alert('Error al procesar la solicitud');
    });
});
</script>
@endpush
@endsection
