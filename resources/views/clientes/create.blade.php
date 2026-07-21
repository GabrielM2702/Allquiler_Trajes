@extends('layouts.app')

@section('title', 'Nuevo Cliente')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-gold mb-0">
            <i class="fas fa-user-plus me-2"></i>Nuevo Cliente
        </h2>
        <a href="{{ route('clientes.index') }}" class="btn btn-outline-gold">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </a>
    </div>

    <form action="{{ route('clientes.store') }}" method="POST">
        @csrf
        
        <div class="row">
            <!-- Información Personal -->
            <div class="col-md-6 mb-4">
                <div class="card bg-dark-card border-gold">
                    <div class="card-header bg-dark-panel border-gold">
                        <h5 class="text-gold mb-0">
                            <i class="fas fa-id-card me-2"></i>Información Personal
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-light">Nombre Completo *</label>
                            <input type="text" name="nombre_completo" class="form-control bg-dark-panel text-light border-dark @error('nombre_completo') is-invalid @enderror" value="{{ old('nombre_completo') }}" required>
                            @error('nombre_completo')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-light">Tipo Doc. *</label>
                                <select name="tipo_documento" class="form-select bg-dark-panel text-light border-dark @error('tipo_documento') is-invalid @enderror" required>
                                    <option value="DNI" {{ old('tipo_documento') == 'DNI' ? 'selected' : '' }}>DNI</option>
                                    <option value="RUC" {{ old('tipo_documento') == 'RUC' ? 'selected' : '' }}>RUC</option>
                                    <option value="PASAPORTE" {{ old('tipo_documento') == 'PASAPORTE' ? 'selected' : '' }}>Pasaporte</option>
                                </select>
                                @error('tipo_documento')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-8 mb-3">
                                <label class="form-label text-light">Número de Documento *</label>
                                <input type="text" name="documento" class="form-control bg-dark-panel text-light border-dark @error('documento') is-invalid @enderror" value="{{ old('documento') }}" required>
                                @error('documento')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Fecha de Nacimiento</label>
                            <input type="date" name="fecha_nacimiento" class="form-control bg-dark-panel text-light border-dark @error('fecha_nacimiento') is-invalid @enderror" value="{{ old('fecha_nacimiento') }}">
                            @error('fecha_nacimiento')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Información de Contacto -->
            <div class="col-md-6 mb-4">
                <div class="card bg-dark-card border-gold">
                    <div class="card-header bg-dark-panel border-gold">
                        <h5 class="text-gold mb-0">
                            <i class="fas fa-phone me-2"></i>Información de Contacto
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-light">Teléfono *</label>
                            <input type="text" name="telefono" class="form-control bg-dark-panel text-light border-dark @error('telefono') is-invalid @enderror" value="{{ old('telefono') }}" required>
                            @error('telefono')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Email</label>
                            <input type="email" name="email" class="form-control bg-dark-panel text-light border-dark @error('email') is-invalid @enderror" value="{{ old('email') }}">
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Dirección</label>
                            <textarea name="direccion" class="form-control bg-dark-panel text-light border-dark @error('direccion') is-invalid @enderror" rows="3">{{ old('direccion') }}</textarea>
                            @error('direccion')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ubicación -->
        <div class="card bg-dark-card border-gold mb-4">
            <div class="card-header bg-dark-panel border-gold">
                <h5 class="text-gold mb-0">
                    <i class="fas fa-map-marker-alt me-2"></i>Ubicación
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label text-light">Región</label>
                        <select name="region_id" id="region_id" class="form-select bg-dark-panel text-light border-dark">
                            <option value="">Seleccionar...</option>
                            @foreach($regiones as $region)
                            <option value="{{ $region->id }}">{{ $region->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-light">Provincia</label>
                        <select name="provincia_id" id="provincia_id" class="form-select bg-dark-panel text-light border-dark">
                            <option value="">Seleccionar región primero...</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-light">Distrito</label>
                        <select name="distrito_id" id="distrito_id" class="form-select bg-dark-panel text-light border-dark">
                            <option value="">Seleccionar provincia primero...</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botones -->
        <div class="card bg-dark-card border-gold">
            <div class="card-body text-end">
                <button type="submit" class="btn btn-gold btn-lg px-5">
                    <i class="fas fa-save me-2"></i>Registrar Cliente
                </button>
            </div>
        </div>
    </form>
</div>

<script>
document.getElementById('region_id').addEventListener('change', function() {
    const regionId = this.value;
    const provinciaSelect = document.getElementById('provincia_id');
    const distritoSelect = document.getElementById('distrito_id');
    
    provinciaSelect.innerHTML = '<option value="">Cargando...</option>';
    distritoSelect.innerHTML = '<option value="">Seleccionar provincia primero...</option>';
    
    if (regionId) {
        fetch(`/api/provincias/${regionId}`)
            .then(response => response.json())
            .then(data => {
                provinciaSelect.innerHTML = '<option value="">Seleccionar...</option>';
                data.forEach(provincia => {
                    provinciaSelect.innerHTML += `<option value="${provincia.id}">${provincia.nombre}</option>`;
                });
            });
    }
});

document.getElementById('provincia_id').addEventListener('change', function() {
    const provinciaId = this.value;
    const distritoSelect = document.getElementById('distrito_id');
    
    distritoSelect.innerHTML = '<option value="">Cargando...</option>';
    
    if (provinciaId) {
        fetch(`/api/distritos/${provinciaId}`)
            .then(response => response.json())
            .then(data => {
                distritoSelect.innerHTML = '<option value="">Seleccionar...</option>';
                data.forEach(distrito => {
                    distritoSelect.innerHTML += `<option value="${distrito.id}">${distrito.nombre}</option>`;
                });
            });
    }
});
</script>
@endsection
