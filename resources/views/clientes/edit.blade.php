@extends('layouts.app')

@section('title', 'Editar Cliente')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-gold mb-0">
            <i class="fas fa-user-edit me-2"></i>Editar Cliente
        </h2>
        <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-outline-gold">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </a>
    </div>

    <form action="{{ route('clientes.update', $cliente) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card bg-dark-card border-gold">
                    <div class="card-header bg-dark-panel border-gold">
                        <h5 class="text-gold mb-0">Información Personal</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-light">Nombre Completo *</label>
                            <input type="text" name="nombre_completo" class="form-control bg-dark-panel text-light border-dark" value="{{ old('nombre_completo', $cliente->nombre_completo) }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-light">Tipo Doc. *</label>
                                <select name="tipo_documento" class="form-select bg-dark-panel text-light border-dark" required>
                                    <option value="DNI" {{ $cliente->tipo_documento == 'DNI' ? 'selected' : '' }}>DNI</option>
                                    <option value="RUC" {{ $cliente->tipo_documento == 'RUC' ? 'selected' : '' }}>RUC</option>
                                    <option value="PASAPORTE" {{ $cliente->tipo_documento == 'PASAPORTE' ? 'selected' : '' }}>Pasaporte</option>
                                </select>
                            </div>
                            <div class="col-md-8 mb-3">
                                <label class="form-label text-light">Número de Documento *</label>
                                <input type="text" name="documento" class="form-control bg-dark-panel text-light border-dark" value="{{ old('documento', $cliente->documento) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Fecha de Nacimiento</label>
                            <input type="date" name="fecha_nacimiento" class="form-control bg-dark-panel text-light border-dark" value="{{ old('fecha_nacimiento', $cliente->fecha_nacimiento?->format('Y-m-d')) }}">
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" name="activo" class="form-check-input" id="activo" value="1" {{ $cliente->activo ? 'checked' : '' }}>
                            <label class="form-check-label text-light" for="activo">
                                Cliente Activo
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card bg-dark-card border-gold">
                    <div class="card-header bg-dark-panel border-gold">
                        <h5 class="text-gold mb-0">Información de Contacto</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-light">Teléfono *</label>
                            <input type="text" name="telefono" class="form-control bg-dark-panel text-light border-dark" value="{{ old('telefono', $cliente->telefono) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Email</label>
                            <input type="email" name="email" class="form-control bg-dark-panel text-light border-dark" value="{{ old('email', $cliente->email) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Dirección</label>
                            <textarea name="direccion" class="form-control bg-dark-panel text-light border-dark" rows="3">{{ old('direccion', $cliente->direccion) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card bg-dark-card border-gold mb-4">
            <div class="card-header bg-dark-panel border-gold">
                <h5 class="text-gold mb-0">Ubicación</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label text-light">Región</label>
                        <select name="region_id" id="region_id" class="form-select bg-dark-panel text-light border-dark">
                            <option value="">Seleccionar...</option>
                            @foreach($regiones as $region)
                            <option value="{{ $region->id }}" {{ $cliente->distrito?->provincia?->region_id == $region->id ? 'selected' : '' }}>
                                {{ $region->nombre }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-light">Provincia</label>
                        <select name="provincia_id" id="provincia_id" class="form-select bg-dark-panel text-light border-dark">
                            <option value="">Seleccionar...</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-light">Distrito</label>
                        <select name="distrito_id" id="distrito_id" class="form-select bg-dark-panel text-light border-dark">
                            <option value="">Seleccionar...</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="card bg-dark-card border-gold">
            <div class="card-body text-end">
                <button type="submit" class="btn btn-gold btn-lg px-5">
                    <i class="fas fa-save me-2"></i>Actualizar Cliente
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
