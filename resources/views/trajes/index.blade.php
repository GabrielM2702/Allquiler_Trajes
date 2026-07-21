@extends('layouts.app')

@section('title', 'Trajes')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-gold mb-0">
            <i class="fas fa-tshirt me-2"></i>Gestión de Trajes
        </h2>
        <button class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#trajeModal" onclick="resetTrajeModal()">
            <i class="fas fa-plus me-2"></i>Nuevo Traje
        </button>
    </div>

    <!-- Filtros Compactos -->
    <div class="card bg-dark-card border-gold mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('trajes.index') }}" id="filterForm">
                <div class="row g-2 align-items-end">
                    <!-- Búsqueda -->
                    <div class="col-md-12 mb-2">
                        <div class="input-group">
                            <span class="input-group-text bg-dark-panel text-gold border-dark">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" name="buscar" class="form-control bg-dark-panel text-light border-dark" placeholder="Buscar por nombre, código o descripción..." value="{{ request('buscar') }}">
                        </div>
                    </div>
                    
                    <!-- Categoría -->
                    <div class="col-md-3">
                        <label class="form-label text-gold small mb-1"><i class="fas fa-tag me-1"></i>Categoría</label>
                        <select name="categoria_id" class="form-select form-select-sm bg-dark-panel text-light border-dark">
                            <option value="">Todas</option>
                            @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}" {{ request('categoria_id') == $categoria->id ? 'selected' : '' }}>
                                {{ $categoria->nombre }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Género -->
                    <div class="col-md-2">
                        <label class="form-label text-gold small mb-1"><i class="fas fa-venus-mars me-1"></i>Género</label>
                        <select name="genero" class="form-select form-select-sm bg-dark-panel text-light border-dark">
                            <option value="">Todos</option>
                            <option value="MASCULINO" {{ request('genero') == 'MASCULINO' ? 'selected' : '' }}>♂ Masculino</option>
                            <option value="FEMENINO" {{ request('genero') == 'FEMENINO' ? 'selected' : '' }}>♀ Femenino</option>
                            <option value="UNISEX" {{ request('genero') == 'UNISEX' ? 'selected' : '' }}>⚥ Unisex</option>
                        </select>
                    </div>
                    
                    <!-- Talla -->
                    <div class="col-md-2">
                        <label class="form-label text-gold small mb-1"><i class="fas fa-ruler me-1"></i>Talla</label>
                        <select name="talla" class="form-select form-select-sm bg-dark-panel text-light border-dark">
                            <option value="">Todas</option>
                            <option value="XXS" {{ request('talla') == 'XXS' ? 'selected' : '' }}>XXS</option>
                            <option value="XS" {{ request('talla') == 'XS' ? 'selected' : '' }}>XS</option>
                            <option value="S" {{ request('talla') == 'S' ? 'selected' : '' }}>S</option>
                            <option value="M" {{ request('talla') == 'M' ? 'selected' : '' }}>M</option>
                            <option value="L" {{ request('talla') == 'L' ? 'selected' : '' }}>L</option>
                            <option value="XL" {{ request('talla') == 'XL' ? 'selected' : '' }}>XL</option>
                            <option value="XXL" {{ request('talla') == 'XXL' ? 'selected' : '' }}>XXL</option>
                            <option value="XXXL" {{ request('talla') == 'XXXL' ? 'selected' : '' }}>XXXL</option>
                            <option value="UNICA" {{ request('talla') == 'UNICA' ? 'selected' : '' }}>Única</option>
                        </select>
                    </div>
                    
                    <!-- Estado -->
                    <div class="col-md-2">
                        <label class="form-label text-gold small mb-1"><i class="fas fa-circle me-1"></i>Estado</label>
                        <select name="estado" class="form-select form-select-sm bg-dark-panel text-light border-dark">
                            <option value="">Todos</option>
                            <option value="DISPONIBLE" {{ request('estado') == 'DISPONIBLE' ? 'selected' : '' }}>✓ Disponible</option>
                            <option value="ALQUILADO" {{ request('estado') == 'ALQUILADO' ? 'selected' : '' }}>⚠ Alquilado</option>
                            <option value="MANTENIMIENTO" {{ request('estado') == 'MANTENIMIENTO' ? 'selected' : '' }}>🔧 Mantenimiento</option>
                            <option value="BAJA" {{ request('estado') == 'BAJA' ? 'selected' : '' }}>✗ Baja</option>
                        </select>
                    </div>
                    
                    <!-- Botones -->
                    <div class="col-md-3 d-flex gap-1">
                        <button type="submit" class="btn btn-sm btn-gold flex-grow-1">
                            <i class="fas fa-search me-1"></i>Buscar
                        </button>
                        <a href="{{ route('trajes.index') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Filtros de Ubicación (Colapsable) -->
                <div class="mt-2">
                    <button class="btn btn-sm btn-link text-gold text-decoration-none p-0" type="button" data-bs-toggle="collapse" data-bs-target="#filtrosUbicacion">
                        <i class="fas fa-map-marker-alt me-1"></i>
                        <span id="toggleTextUbicacion">
                            {{ request()->hasAny(['region_id', 'provincia_id', 'distrito_id']) ? 'Origen Geográfico ▲' : 'Filtrar por Origen Geográfico ▼' }}
                        </span>
                    </button>
                    <div class="collapse {{ request()->hasAny(['region_id', 'provincia_id', 'distrito_id']) ? 'show' : '' }}" id="filtrosUbicacion">
                        <div class="row g-2 mt-1 p-2 bg-dark-panel rounded">
                            <div class="col-md-4">
                                <label class="form-label text-light small mb-1">Región</label>
                                <select name="region_id" id="filtroRegion" class="form-select form-select-sm bg-dark text-light border-secondary">
                                    <option value="">Todas las regiones</option>
                                    @foreach($regiones as $region)
                                    <option value="{{ $region->id }}" {{ request('region_id') == $region->id ? 'selected' : '' }}>
                                        {{ $region->nombre }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-light small mb-1">Provincia</label>
                                <select name="provincia_id" id="filtroProvincia" class="form-select form-select-sm bg-dark text-light border-secondary" {{ !request('region_id') ? 'disabled' : '' }}>
                                    <option value="">Todas las provincias</option>
                                    @if(request('region_id') && isset($provincias))
                                        @foreach($provincias as $provincia)
                                        <option value="{{ $provincia->id }}" {{ request('provincia_id') == $provincia->id ? 'selected' : '' }}>
                                            {{ $provincia->nombre }}
                                        </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-light small mb-1">Distrito</label>
                                <select name="distrito_id" id="filtroDistrito" class="form-select form-select-sm bg-dark text-light border-secondary" {{ !request('provincia_id') ? 'disabled' : '' }}>
                                    <option value="">Todos los distritos</option>
                                    @if(request('provincia_id') && isset($distritos))
                                        @foreach($distritos as $distrito)
                                        <option value="{{ $distrito->id }}" {{ request('distrito_id') == $distrito->id ? 'selected' : '' }}>
                                            {{ $distrito->nombre }}
                                        </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Filtros Activos (Badges) -->
    @if(request()->hasAny(['buscar', 'categoria_id', 'genero', 'talla', 'estado', 'region_id', 'provincia_id', 'distrito_id']))
    <div class="mb-3">
        <small class="text-gold"><i class="fas fa-filter me-1"></i>Filtros activos:</small>
        @if(request('buscar'))
            <span class="badge bg-gold text-dark ms-1">
                <i class="fas fa-search me-1"></i>"{{ Str::limit(request('buscar'), 20) }}"
                <a href="{{ route('trajes.index', request()->except('buscar')) }}" class="text-dark ms-1">×</a>
            </span>
        @endif
        @if(request('categoria_id'))
            @php $cat = $categorias->firstWhere('id', request('categoria_id')); @endphp
            <span class="badge bg-gold text-dark ms-1">
                <i class="fas fa-tag me-1"></i>{{ $cat->nombre ?? 'Categoría' }}
                <a href="{{ route('trajes.index', request()->except('categoria_id')) }}" class="text-dark ms-1">×</a>
            </span>
        @endif
        @if(request('genero'))
            <span class="badge bg-gold text-dark ms-1">
                {{ request('genero') == 'MASCULINO' ? '♂' : (request('genero') == 'FEMENINO' ? '♀' : '⚥') }} {{ request('genero') }}
                <a href="{{ route('trajes.index', request()->except('genero')) }}" class="text-dark ms-1">×</a>
            </span>
        @endif
        @if(request('talla'))
            <span class="badge bg-gold text-dark ms-1">
                <i class="fas fa-ruler me-1"></i>{{ request('talla') }}
                <a href="{{ route('trajes.index', request()->except('talla')) }}" class="text-dark ms-1">×</a>
            </span>
        @endif
        @if(request('estado'))
            <span class="badge bg-gold text-dark ms-1">
                Estado: {{ request('estado') }}
                <a href="{{ route('trajes.index', request()->except('estado')) }}" class="text-dark ms-1">×</a>
            </span>
        @endif
        @if(request('region_id'))
            @php $reg = $regiones->firstWhere('id', request('region_id')); @endphp
            <span class="badge bg-gold text-dark ms-1">
                <i class="fas fa-map-marker-alt me-1"></i>{{ $reg->nombre ?? 'Región' }}
                <a href="{{ route('trajes.index', request()->except(['region_id', 'provincia_id', 'distrito_id'])) }}" class="text-dark ms-1">×</a>
            </span>
        @endif
        <a href="{{ route('trajes.index') }}" class="badge bg-danger ms-2">
            <i class="fas fa-times me-1"></i>Limpiar todo
        </a>
    </div>
    @endif

    <!-- Grid de Trajes -->
    <div class="row">
        @forelse($trajes as $traje)
        <div class="col-md-4 col-lg-3 mb-4">
            <div class="card bg-dark-card border-dark h-100 traje-card">
                <!-- Imagen -->
                <div class="position-relative">
                    @if($traje->imagen)
                    <img src="{{ asset('storage/' . $traje->imagen) }}" class="card-img-top" alt="{{ $traje->nombre }}" style="height: 250px; object-fit: cover;">
                    @else
                    <div class="bg-dark text-center py-5" style="height: 250px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-tshirt fa-5x text-gold-light"></i>
                    </div>
                    @endif
                    
                    <!-- Badge Estado en la esquina -->
                    <span class="badge position-absolute top-0 end-0 m-2 {{ $traje->estado == 'DISPONIBLE' ? 'bg-success' : ($traje->estado == 'ALQUILADO' ? 'bg-warning text-dark' : ($traje->estado == 'MANTENIMIENTO' ? 'bg-info' : 'bg-danger')) }}">
                        {{ $traje->estado }}
                    </span>
                    
                    <!-- Código en la esquina inferior -->
                    <span class="badge bg-dark bg-opacity-75 position-absolute bottom-0 start-0 m-2">
                        <i class="fas fa-barcode me-1"></i>{{ $traje->codigo }}
                    </span>
                </div>
                
                <div class="card-body">
                    <!-- Título y Categoría -->
                    <h5 class="card-title text-gold mb-1">{{ $traje->nombre }}</h5>
                    <p class="card-text text-light-gray small mb-2">
                        <i class="fas fa-tag me-1"></i>{{ $traje->categoria->nombre ?? 'Sin categoría' }}
                    </p>
                    
                    <!-- Descripción -->
                    @if($traje->descripcion)
                    <p class="text-light small mb-3" style="min-height: 40px;">{{ Str::limit($traje->descripcion, 80) }}</p>
                    @else
                    <p class="text-light-gray small mb-3 fst-italic" style="min-height: 40px;">Sin descripción</p>
                    @endif
                    
                    <!-- Detalles del Traje -->
                    <div class="mb-3">
                        <!-- Talla y Género -->
                        <div class="d-flex gap-2 mb-2 flex-wrap">
                            <span class="badge bg-dark-panel text-gold border border-gold">
                                <i class="fas fa-ruler me-1"></i>{{ $traje->talla }}
                            </span>
                            <span class="badge bg-dark-panel border {{ $traje->genero == 'MASCULINO' ? 'border-primary text-primary' : ($traje->genero == 'FEMENINO' ? 'border-danger text-danger' : 'border-secondary text-secondary') }}">
                                <i class="fas fa-{{ $traje->genero == 'MASCULINO' ? 'mars' : ($traje->genero == 'FEMENINO' ? 'venus' : 'venus-mars') }} me-1"></i>{{ $traje->genero }}
                            </span>
                        </div>
                        
                        <!-- Origen Geográfico -->
                        @if($traje->distrito || $traje->provincia || $traje->region)
                        <div class="text-light-gray small mb-2">
                            <i class="fas fa-map-marker-alt me-1 text-gold"></i>
                            @if($traje->distrito)
                                {{ $traje->distrito->nombre }}
                            @endif
                            @if($traje->provincia && $traje->distrito)
                                , {{ $traje->provincia->nombre }}
                            @elseif($traje->provincia)
                                {{ $traje->provincia->nombre }}
                            @endif
                            @if($traje->region)
                                - {{ $traje->region->nombre }}
                            @endif
                        </div>
                        @endif
                        
                        <!-- Stock -->
                        <div class="mb-2">
                            <div class="d-flex justify-content-between align-items-center text-light-gray small">
                                <span><i class="fas fa-box me-1"></i>Stock:</span>
                                <span class="fw-bold {{ $traje->stock_disponible == 0 ? 'text-danger' : ($traje->stock_disponible <= 2 ? 'text-warning' : 'text-success') }}">
                                    {{ $traje->stock_disponible }}/{{ $traje->stock_total }}
                                </span>
                            </div>
                            <!-- Barra de progreso -->
                            <div class="progress bg-dark-panel" style="height: 4px;">
                                <div class="progress-bar {{ $traje->stock_disponible == 0 ? 'bg-danger' : ($traje->stock_disponible <= 2 ? 'bg-warning' : 'bg-success') }}" 
                                     role="progressbar" 
                                     style="width: {{ $traje->stock_total > 0 ? ($traje->stock_disponible / $traje->stock_total * 100) : 0 }}%"></div>
                            </div>
                        </div>
                        
                        <!-- Notas si existen -->
                        @if($traje->notas)
                        <div class="alert alert-info bg-dark-panel border-info p-2 mb-2">
                            <small><i class="fas fa-info-circle me-1"></i>{{ Str::limit($traje->notas, 60) }}</small>
                        </div>
                        @endif
                    </div>
                    
                    <!-- Precio -->
                    <div class="d-flex justify-content-between align-items-center mb-3 py-2 px-3 bg-dark-panel rounded border border-gold">
                        <span class="text-light small">Precio/día</span>
                        <span class="text-gold fw-bold fs-5">S/ {{ number_format($traje->precio_alquiler_dia, 2) }}</span>
                    </div>
                    
                    <!-- Botones de Acción -->
                    <div class="btn-group w-100">
                        <a href="{{ route('trajes.show', $traje) }}" class="btn btn-sm btn-outline-gold" title="Ver detalles">
                            <i class="fas fa-eye"></i> Ver
                        </a>
                        <button class="btn btn-sm btn-gold" onclick="editTraje({{ $traje->id }})" data-bs-toggle="modal" data-bs-target="#trajeModal" title="Editar traje">
                            <i class="fas fa-edit"></i> Editar
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card bg-dark-card border-gold">
                <div class="card-body text-center py-5">
                    <i class="fas fa-tshirt fa-4x text-gold-light mb-3"></i>
                    <h4 class="text-light">No hay trajes registrados</h4>
                    <p class="text-light-gray">Comienza agregando tu primer traje</p>
                    <a href="{{ route('trajes.create') }}" class="btn btn-gold mt-3" data-bs-toggle="modal" data-bs-target="#trajeModal" onclick="resetTrajeModal()">
                        <i class="fas fa-plus me-2"></i>Nuevo Traje
                    </a>
                </div>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Paginación -->
    @if($trajes->hasPages())
    <div class="d-flex justify-content-between align-items-center mt-4">
        <div class="text-light-gray">
            Mostrando <span class="text-gold fw-bold">{{ $trajes->firstItem() }}</span> - <span class="text-gold fw-bold">{{ $trajes->lastItem() }}</span> de <span class="text-gold fw-bold">{{ $trajes->total() }}</span> trajes
        </div>
        <div>
            {{ $trajes->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @endif

    @if($trajes->hasPages())
    <div class="mt-3">
        {{ $trajes->links() }}
    </div>
    @endif
</div>

<style>
.traje-card {
    transition: all 0.3s ease;
    overflow: hidden;
}
.traje-card:hover {
    transform: translateY(-5px);
    border-color: #D4A017 !important;
    box-shadow: 0 10px 30px rgba(212, 160, 23, 0.3);
}
.traje-card .card-img-top {
    transition: transform 0.3s ease;
}
.traje-card:hover .card-img-top {
    transform: scale(1.05);
}
.badge {
    font-size: 0.75rem;
    font-weight: 500;
    padding: 0.35em 0.65em;
}
.progress {
    border-radius: 2px;
    overflow: hidden;
}

/* Estilos para paginación */
.pagination {
    margin-bottom: 0;
}
.pagination .page-link {
    background-color: #1a1a1a;
    border-color: #2d2d2d;
    color: #D4A017;
}
.pagination .page-link:hover {
    background-color: #2d2d2d;
    border-color: #D4A017;
    color: #D4A017;
}
.pagination .page-item.active .page-link {
    background-color: #D4A017;
    border-color: #D4A017;
    color: #000;
}
.pagination .page-item.disabled .page-link {
    background-color: #1a1a1a;
    border-color: #2d2d2d;
    color: #666;
}
</style>

<!-- Modal Traje -->
<div class="modal fade" id="trajeModal" tabindex="-1" aria-labelledby="trajeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-dark-card border-gold">
            <form id="trajeForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="trajeId" name="traje_id">
                <input type="hidden" id="trajeMethod" name="_method" value="POST">
                
                <div class="modal-header border-gold">
                    <h5 class="modal-title text-gold" id="trajeModalLabel">
                        <i class="fas fa-tshirt me-2"></i><span id="trajeModalTitle">Nuevo Traje</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
                    <div class="row g-3">
                        <!-- Nombre -->
                        <div class="col-md-6">
                            <label class="form-label text-gold">Nombre del Traje <span class="text-danger">*</span></label>
                            <input type="text" class="form-control bg-dark-panel text-light border-dark" id="trajeNombre" name="nombre" required>
                        </div>
                        
                        <!-- Categoría -->
                        <div class="col-md-6">
                            <label class="form-label text-gold">Categoría <span class="text-danger">*</span></label>
                            <select class="form-select bg-dark-panel text-light border-dark" id="trajeCategoriaId" name="categoria_id" required>
                                <option value="">Seleccionar categoría</option>
                                @foreach($categorias as $categoria)
                                <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- Descripción -->
                        <div class="col-12">
                            <label class="form-label text-gold">Descripción</label>
                            <textarea class="form-control bg-dark-panel text-light border-dark" id="trajeDescripcion" name="descripcion" rows="3"></textarea>
                        </div>
                        
                        <!-- Talla -->
                        <div class="col-md-3">
                            <label class="form-label text-gold">Talla <span class="text-danger">*</span></label>
                            <select class="form-select bg-dark-panel text-light border-dark" id="trajeTalla" name="talla" required>
                                <option value="">Seleccionar</option>
                                <option value="XXS">XXS</option>
                                <option value="XS">XS</option>
                                <option value="S">S</option>
                                <option value="M">M</option>
                                <option value="L">L</option>
                                <option value="XL">XL</option>
                                <option value="XXL">XXL</option>
                                <option value="XXXL">XXXL</option>
                                <option value="UNICA">Única</option>
                            </select>
                        </div>
                        
                        <!-- Género -->
                        <div class="col-md-3">
                            <label class="form-label text-gold">Género <span class="text-danger">*</span></label>
                            <select class="form-select bg-dark-panel text-light border-dark" id="trajeGenero" name="genero" required>
                                <option value="">Seleccionar</option>
                                <option value="MASCULINO">Masculino</option>
                                <option value="FEMENINO">Femenino</option>
                                <option value="UNISEX">Unisex</option>
                            </select>
                        </div>
                        
                        <!-- Precio Alquiler -->
                        <div class="col-md-3">
                            <label class="form-label text-gold">Precio/Día (S/) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control bg-dark-panel text-light border-dark" id="trajePrecioAlquiler" name="precio_alquiler_dia" required>
                        </div>
                        
                        <!-- Stock Total -->
                        <div class="col-md-3">
                            <label class="form-label text-gold">Stock Total <span class="text-danger">*</span></label>
                            <input type="number" class="form-control bg-dark-panel text-light border-dark" id="trajeStockTotal" name="stock_total" required min="1">
                        </div>
                        
                        <!-- Ubicación Geográfica -->
                        <div class="col-12">
                            <h6 class="text-gold mb-2"><i class="fas fa-map-marker-alt me-2"></i>Origen Geográfico (Opcional)</h6>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label text-gold">Región</label>
                            <select class="form-select bg-dark-panel text-light border-dark" id="trajeRegionId" name="region_id">
                                <option value="">Seleccionar región</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label text-gold">Provincia</label>
                            <select class="form-select bg-dark-panel text-light border-dark" id="trajeProvinciaId" name="provincia_id" disabled>
                                <option value="">Primero seleccione región</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label text-gold">Distrito</label>
                            <select class="form-select bg-dark-panel text-light border-dark" id="trajeDistritoId" name="distrito_id" disabled>
                                <option value="">Primero seleccione provincia</option>
                            </select>
                        </div>
                        
                        <!-- Estado -->
                        <div class="col-md-12">
                            <label class="form-label text-gold">Estado <span class="text-danger">*</span></label>
                            <select class="form-select bg-dark-panel text-light border-dark" id="trajeEstado" name="estado" required>
                                <option value="DISPONIBLE">Disponible</option>
                                <option value="ALQUILADO">Alquilado</option>
                                <option value="MANTENIMIENTO">Mantenimiento</option>
                                <option value="BAJA">Baja</option>
                            </select>
                        </div>
                        
                        <!-- Notas -->
                        <div class="col-12">
                            <label class="form-label text-gold">Notas Adicionales</label>
                            <textarea class="form-control bg-dark-panel text-light border-dark" id="trajeNotas" name="notas" rows="2" placeholder="Información adicional relevante..."></textarea>
                        </div>
                        
                        <!-- Imagen -->
                        <div class="col-12">
                            <label class="form-label text-gold">Imagen del Traje</label>
                            <input type="file" class="form-control bg-dark-panel text-light border-dark" id="trajeImagen" name="imagen" accept="image/*" onchange="previewTrajeImage(event)">
                            <small class="text-light-gray">JPG, PNG o WEBP. Máx 2MB.</small>
                        </div>
                        
                        <!-- Preview Imagen -->
                        <div class="col-12" id="trajeImagePreviewContainer" style="display: none;">
                            <label class="form-label text-gold">Vista Previa</label>
                            <div class="position-relative d-inline-block">
                                <img id="trajeImagePreview" src="" alt="Preview" class="img-thumbnail bg-dark border-gold" style="max-height: 200px;">
                                <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2" onclick="removeTrajeImage()">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Imagen actual (edit) -->
                        <div class="col-12" id="trajeImagenActualContainer" style="display: none;">
                            <label class="form-label text-gold">Imagen Actual</label>
                            <div class="position-relative d-inline-block">
                                <img id="trajeImagenActual" src="" alt="Imagen actual" class="img-thumbnail bg-dark border-gold" style="max-height: 200px;">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer border-gold">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-gold">
                        <i class="fas fa-save me-2"></i><span id="trajeBtnSubmit">Guardar Traje</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Cargar regiones al iniciar
document.addEventListener('DOMContentLoaded', function() {
    cargarRegiones();
    initFiltrosUbicacion();
    
    // Toggle text para filtros de ubicación
    const collapseElement = document.getElementById('filtrosUbicacion');
    if (collapseElement) {
        collapseElement.addEventListener('show.bs.collapse', function () {
            document.getElementById('toggleTextUbicacion').textContent = 'Origen Geográfico ▲';
        });
        collapseElement.addEventListener('hide.bs.collapse', function () {
            document.getElementById('toggleTextUbicacion').textContent = 'Filtrar por Origen Geográfico ▼';
        });
    }
});

// Inicializar filtros de ubicación
function initFiltrosUbicacion() {
    // Evento cambio de región en filtros
    document.getElementById('filtroRegion').addEventListener('change', function() {
        const regionId = this.value;
        const provinciaSelect = document.getElementById('filtroProvincia');
        const distritoSelect = document.getElementById('filtroDistrito');
        
        if (regionId) {
            fetch(`/api/regiones/${regionId}/provincias`)
                .then(response => response.json())
                .then(data => {
                    provinciaSelect.disabled = false;
                    provinciaSelect.innerHTML = '<option value="">Todas las provincias</option>';
                    data.forEach(provincia => {
                        provinciaSelect.innerHTML += `<option value="${provincia.id}">${provincia.nombre}</option>`;
                    });
                    
                    distritoSelect.disabled = true;
                    distritoSelect.innerHTML = '<option value="">Todos los distritos</option>';
                })
                .catch(error => console.error('Error al cargar provincias:', error));
        } else {
            provinciaSelect.disabled = true;
            provinciaSelect.innerHTML = '<option value="">Todas las provincias</option>';
            distritoSelect.disabled = true;
            distritoSelect.innerHTML = '<option value="">Todos los distritos</option>';
        }
    });
    
    // Evento cambio de provincia en filtros
    document.getElementById('filtroProvincia').addEventListener('change', function() {
        const provinciaId = this.value;
        const distritoSelect = document.getElementById('filtroDistrito');
        
        if (provinciaId) {
            fetch(`/api/provincias/${provinciaId}/distritos`)
                .then(response => response.json())
                .then(data => {
                    distritoSelect.disabled = false;
                    distritoSelect.innerHTML = '<option value="">Todos los distritos</option>';
                    data.forEach(distrito => {
                        distritoSelect.innerHTML += `<option value="${distrito.id}">${distrito.nombre}</option>`;
                    });
                })
                .catch(error => console.error('Error al cargar distritos:', error));
        } else {
            distritoSelect.disabled = true;
            distritoSelect.innerHTML = '<option value="">Todos los distritos</option>';
        }
    });
}

function cargarRegiones() {
    fetch('/api/regiones')
        .then(response => response.json())
        .then(data => {
            const select = document.getElementById('trajeRegionId');
            select.innerHTML = '<option value="">Seleccionar región</option>';
            data.forEach(region => {
                select.innerHTML += `<option value="${region.id}">${region.nombre}</option>`;
            });
        })
        .catch(error => console.error('Error al cargar regiones:', error));
}

// Evento cambio de región
document.getElementById('trajeRegionId').addEventListener('change', function() {
    const regionId = this.value;
    const provinciaSelect = document.getElementById('trajeProvinciaId');
    const distritoSelect = document.getElementById('trajeDistritoId');
    
    if (regionId) {
        fetch(`/api/regiones/${regionId}/provincias`)
            .then(response => response.json())
            .then(data => {
                provinciaSelect.disabled = false;
                provinciaSelect.innerHTML = '<option value="">Seleccionar provincia</option>';
                data.forEach(provincia => {
                    provinciaSelect.innerHTML += `<option value="${provincia.id}">${provincia.nombre}</option>`;
                });
                
                distritoSelect.disabled = true;
                distritoSelect.innerHTML = '<option value="">Primero seleccione provincia</option>';
            })
            .catch(error => console.error('Error al cargar provincias:', error));
    } else {
        provinciaSelect.disabled = true;
        provinciaSelect.innerHTML = '<option value="">Primero seleccione región</option>';
        distritoSelect.disabled = true;
        distritoSelect.innerHTML = '<option value="">Primero seleccione provincia</option>';
    }
});

// Evento cambio de provincia
document.getElementById('trajeProvinciaId').addEventListener('change', function() {
    const provinciaId = this.value;
    const distritoSelect = document.getElementById('trajeDistritoId');
    
    if (provinciaId) {
        fetch(`/api/provincias/${provinciaId}/distritos`)
            .then(response => response.json())
            .then(data => {
                distritoSelect.disabled = false;
                distritoSelect.innerHTML = '<option value="">Seleccionar distrito</option>';
                data.forEach(distrito => {
                    distritoSelect.innerHTML += `<option value="${distrito.id}">${distrito.nombre}</option>`;
                });
            })
            .catch(error => console.error('Error al cargar distritos:', error));
    } else {
        distritoSelect.disabled = true;
        distritoSelect.innerHTML = '<option value="">Primero seleccione provincia</option>';
    }
});

function resetTrajeModal() {
    document.getElementById('trajeForm').reset();
    document.getElementById('trajeId').value = '';
    document.getElementById('trajeMethod').value = 'POST';
    document.getElementById('trajeModalTitle').textContent = 'Nuevo Traje';
    document.getElementById('trajeBtnSubmit').textContent = 'Guardar Traje';
    document.getElementById('trajeImagePreviewContainer').style.display = 'none';
    document.getElementById('trajeImagenActualContainer').style.display = 'none';
    
    // Reset ubicación
    document.getElementById('trajeProvinciaId').disabled = true;
    document.getElementById('trajeProvinciaId').innerHTML = '<option value="">Primero seleccione región</option>';
    document.getElementById('trajeDistritoId').disabled = true;
    document.getElementById('trajeDistritoId').innerHTML = '<option value="">Primero seleccione provincia</option>';
}

function editTraje(id) {
    resetTrajeModal();
    document.getElementById('trajeModalTitle').textContent = 'Editar Traje';
    document.getElementById('trajeBtnSubmit').textContent = 'Actualizar Traje';
    document.getElementById('trajeMethod').value = 'PUT';
    
    fetch(`/trajes/${id}`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => {
            if (!response.ok) {
                throw new Error('Error al cargar el traje');
            }
            return response.json();
        })
        .then(data => {
            console.log('Datos del traje:', data);
            
            document.getElementById('trajeId').value = data.id || '';
            document.getElementById('trajeNombre').value = data.nombre || '';
            document.getElementById('trajeCategoriaId').value = data.categoria_id || '';
            document.getElementById('trajeDescripcion').value = data.descripcion || '';
            document.getElementById('trajePrecioAlquiler').value = data.precio_alquiler_dia || '';
            document.getElementById('trajeStockTotal').value = data.stock_total || '';
            document.getElementById('trajeTalla').value = data.talla || '';
            document.getElementById('trajeGenero').value = data.genero || '';
            document.getElementById('trajeEstado').value = data.estado || 'DISPONIBLE';
            document.getElementById('trajeNotas').value = data.notas || '';
            
            // Cargar ubicación si existe
            if (data.region_id) {
                document.getElementById('trajeRegionId').value = data.region_id;
                
                fetch(`/api/regiones/${data.region_id}/provincias`)
                    .then(response => response.json())
                    .then(provincias => {
                        const provinciaSelect = document.getElementById('trajeProvinciaId');
                        provinciaSelect.disabled = false;
                        provinciaSelect.innerHTML = '<option value="">Seleccionar provincia</option>';
                        provincias.forEach(provincia => {
                            provinciaSelect.innerHTML += `<option value="${provincia.id}">${provincia.nombre}</option>`;
                        });
                        
                        if (data.provincia_id) {
                            provinciaSelect.value = data.provincia_id;
                            
                            return fetch(`/api/provincias/${data.provincia_id}/distritos`);
                        }
                    })
                    .then(response => response ? response.json() : null)
                    .then(distritos => {
                        if (distritos && data.distrito_id) {
                            const distritoSelect = document.getElementById('trajeDistritoId');
                            distritoSelect.disabled = false;
                            distritoSelect.innerHTML = '<option value="">Seleccionar distrito</option>';
                            distritos.forEach(distrito => {
                                distritoSelect.innerHTML += `<option value="${distrito.id}">${distrito.nombre}</option>`;
                            });
                            distritoSelect.value = data.distrito_id;
                        }
                    });
            }
            
            if (data.imagen) {
                document.getElementById('trajeImagenActual').src = `/storage/${data.imagen}`;
                document.getElementById('trajeImagenActualContainer').style.display = 'block';
            }
        })
        .catch(error => {
            console.error('Error completo:', error);
            alert('Error al cargar los datos del traje: ' + error.message);
        });
}

function previewTrajeImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('trajeImagePreview').src = e.target.result;
            document.getElementById('trajeImagePreviewContainer').style.display = 'block';
            document.getElementById('trajeImagenActualContainer').style.display = 'none';
        }
        reader.readAsDataURL(file);
    }
}

function removeTrajeImage() {
    document.getElementById('trajeImagen').value = '';
    document.getElementById('trajeImagePreviewContainer').style.display = 'none';
    if (document.getElementById('trajeId').value) {
        document.getElementById('trajeImagenActualContainer').style.display = 'block';
    }
}

document.getElementById('trajeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const trajeId = document.getElementById('trajeId').value;
    const method = document.getElementById('trajeMethod').value;
    
    let url = '{{ route("trajes.store") }}';
    if (method === 'PUT') {
        url = `/trajes/${trajeId}`;
        formData.append('_method', 'PUT');
    }
    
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
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert(data.message || 'Error al guardar el traje');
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
