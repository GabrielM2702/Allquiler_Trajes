@extends('layouts.app')

@section('title', 'Nuevo Traje')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-gold mb-0">
            <i class="fas fa-plus-circle me-2"></i>Nuevo Traje
        </h2>
        <a href="{{ route('trajes.index') }}" class="btn btn-outline-gold">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </a>
    </div>

    <form action="{{ route('trajes.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="row">
            <div class="col-md-8 mb-4">
                <div class="card bg-dark-card border-gold">
                    <div class="card-header bg-dark-panel border-gold">
                        <h5 class="text-gold mb-0">Información del Traje</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-light">Nombre *</label>
                            <input type="text" name="nombre" class="form-control bg-dark-panel text-light border-dark @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}" required>
                            @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Descripción</label>
                            <textarea name="descripcion" class="form-control bg-dark-panel text-light border-dark @error('descripcion') is-invalid @enderror" rows="4">{{ old('descripcion') }}</textarea>
                            @error('descripcion')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Categoría *</label>
                                <select name="categoria_id" class="form-select bg-dark-panel text-light border-dark @error('categoria_id') is-invalid @enderror" required>
                                    <option value="">Seleccionar...</option>
                                    @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                                        {{ $categoria->nombre }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('categoria_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Talla *</label>
                                <select name="talla" class="form-select bg-dark-panel text-light border-dark @error('talla') is-invalid @enderror" required>
                                    <option value="">Seleccionar...</option>
                                    <option value="XS" {{ old('talla') == 'XS' ? 'selected' : '' }}>XS</option>
                                    <option value="S" {{ old('talla') == 'S' ? 'selected' : '' }}>S</option>
                                    <option value="M" {{ old('talla') == 'M' ? 'selected' : '' }}>M</option>
                                    <option value="L" {{ old('talla') == 'L' ? 'selected' : '' }}>L</option>
                                    <option value="XL" {{ old('talla') == 'XL' ? 'selected' : '' }}>XL</option>
                                    <option value="XXL" {{ old('talla') == 'XXL' ? 'selected' : '' }}>XXL</option>
                                    <option value="UNICA" {{ old('talla') == 'UNICA' ? 'selected' : '' }}>Única</option>
                                </select>
                                @error('talla')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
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
                                <input type="number" name="precio_alquiler_dia" class="form-control bg-dark-panel text-light border-dark @error('precio_alquiler_dia') is-invalid @enderror" step="0.01" min="0" value="{{ old('precio_alquiler_dia') }}" required>
                            </div>
                            @error('precio_alquiler_dia')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Stock Total *</label>
                            <input type="number" name="stock_total" class="form-control bg-dark-panel text-light border-dark" min="1" value="{{ old('stock_total', 1) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Estado *</label>
                            <select name="estado" class="form-select bg-dark-panel text-light border-dark" required>
                                <option value="DISPONIBLE" {{ old('estado') == 'DISPONIBLE' ? 'selected' : '' }}>Disponible</option>
                                <option value="MANTENIMIENTO" {{ old('estado') == 'MANTENIMIENTO' ? 'selected' : '' }}>Mantenimiento</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Imagen del Traje</label>
                            <input type="file" name="imagen" id="imagen" class="form-control bg-dark-panel text-light border-dark @error('imagen') is-invalid @enderror" accept="image/*" onchange="previewImage(event)">
                            <small class="text-light-gray d-block mb-2">Formatos: JPG, PNG (Max: 2MB)</small>
                            @error('imagen')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            
                            <!-- Preview -->
                            <div id="preview-container" class="mt-3" style="display: none;">
                                <p class="text-light-gray small mb-2">Vista previa:</p>
                                <img id="preview" src="" alt="Preview" class="img-thumbnail" style="max-height: 200px; max-width: 100%; border: 2px solid #D4A017;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card bg-dark-card border-gold">
            <div class="card-body text-end">
                <button type="submit" class="btn btn-gold btn-lg px-5">
                    <i class="fas fa-save me-2"></i>Registrar Traje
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
    } else {
        previewContainer.style.display = 'none';
    }
}
</script>
@endpush
