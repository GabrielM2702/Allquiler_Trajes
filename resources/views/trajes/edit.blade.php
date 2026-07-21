@extends('layouts.app')

@section('title', 'Editar Traje')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-gold mb-0">
            <i class="fas fa-edit me-2"></i>Editar Traje: {{ $traje->nombre }}
        </h2>
        <a href="{{ route('trajes.show', $traje) }}" class="btn btn-outline-gold">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </a>
    </div>

    <form action="{{ route('trajes.update', $traje) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-md-8 mb-4">
                <div class="card bg-dark-card border-gold">
                    <div class="card-header bg-dark-panel border-gold">
                        <h5 class="text-gold mb-0">Información del Traje</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-light">Nombre *</label>
                            <input type="text" name="nombre" class="form-control bg-dark-panel text-light border-dark" value="{{ old('nombre', $traje->nombre) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Descripción</label>
                            <textarea name="descripcion" class="form-control bg-dark-panel text-light border-dark" rows="4">{{ old('descripcion', $traje->descripcion) }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Categoría *</label>
                                <select name="categoria_id" class="form-select bg-dark-panel text-light border-dark" required>
                                    @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" {{ $traje->categoria_id == $categoria->id ? 'selected' : '' }}>
                                        {{ $categoria->nombre }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Talla *</label>
                                <select name="talla" class="form-select bg-dark-panel text-light border-dark" required>
                                    <option value="XS" {{ $traje->talla == 'XS' ? 'selected' : '' }}>XS</option>
                                    <option value="S" {{ $traje->talla == 'S' ? 'selected' : '' }}>S</option>
                                    <option value="M" {{ $traje->talla == 'M' ? 'selected' : '' }}>M</option>
                                    <option value="L" {{ $traje->talla == 'L' ? 'selected' : '' }}>L</option>
                                    <option value="XL" {{ $traje->talla == 'XL' ? 'selected' : '' }}>XL</option>
                                    <option value="XXL" {{ $traje->talla == 'XXL' ? 'selected' : '' }}>XXL</option>
                                    <option value="UNICA" {{ $traje->talla == 'UNICA' ? 'selected' : '' }}>Única</option>
                                </select>
                            </div>
                        </div>

                        @if($traje->imagen)
                        <div class="mb-3">
                            <label class="form-label text-light">Imagen Actual</label>
                            <div>
                                <img src="{{ asset('storage/' . $traje->imagen) }}" alt="{{ $traje->nombre }}" class="img-thumbnail" style="max-height: 200px; border: 2px solid #D4A017;">
                            </div>
                        </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label text-light">{{ $traje->imagen ? 'Cambiar Imagen' : 'Subir Imagen' }}</label>
                            <input type="file" name="imagen" id="imagen" class="form-control bg-dark-panel text-light border-dark" accept="image/*" onchange="previewImage(event)">
                            <small class="text-light-gray d-block mb-2">Formatos: JPG, PNG (Max: 2MB)</small>
                            
                            <!-- Preview de nueva imagen -->
                            <div id="preview-container" class="mt-3" style="display: none;">
                                <p class="text-light-gray small mb-2">Nueva imagen:</p>
                                <img id="preview" src="" alt="Preview" class="img-thumbnail" style="max-height: 200px; max-width: 100%; border: 2px solid #D4A017;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card bg-dark-card border-gold">
                    <div class="card-header bg-dark-panel border-gold">
                        <h5 class="text-gold mb-0">Precios y Stock</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-light">Precio Alquiler por Día *</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark-panel text-light border-dark">S/</span>
                                <input type="number" name="precio_alquiler_dia" class="form-control bg-dark-panel text-light border-dark" step="0.01" min="0" value="{{ old('precio_alquiler_dia', $traje->precio_alquiler_dia) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Stock Total *</label>
                            <input type="number" name="stock_total" class="form-control bg-dark-panel text-light border-dark" min="1" value="{{ old('stock_total', $traje->stock_total) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Estado *</label>
                            <select name="estado" class="form-select bg-dark-panel text-light border-dark" required>
                                <option value="DISPONIBLE" {{ $traje->estado == 'DISPONIBLE' ? 'selected' : '' }}>Disponible</option>
                                <option value="ALQUILADO" {{ $traje->estado == 'ALQUILADO' ? 'selected' : '' }}>Alquilado</option>
                                <option value="MANTENIMIENTO" {{ $traje->estado == 'MANTENIMIENTO' ? 'selected' : '' }}>Mantenimiento</option>
                                <option value="RETIRADO" {{ $traje->estado == 'RETIRADO' ? 'selected' : '' }}>Retirado</option>
                            </select>
                        </div>

                        <div class="form-check">
                            <input type="checkbox" name="activo" class="form-check-input" id="activo" value="1" {{ $traje->activo ? 'checked' : '' }}>
                            <label class="form-check-label text-light" for="activo">
                                Traje Activo
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card bg-dark-card border-gold">
            <div class="card-body text-end">
                <button type="submit" class="btn btn-gold btn-lg px-5">
                    <i class="fas fa-save me-2"></i>Actualizar Traje
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('preview');
    const previewContainer = document.getElementById('preview-container');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.style.display = 'block';
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
