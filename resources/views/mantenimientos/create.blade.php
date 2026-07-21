@extends('layouts.app')

@section('title', 'Nuevo Mantenimiento')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-gold mb-0">
            <i class="fas fa-tools me-2"></i>Nuevo Mantenimiento
        </h2>
        <a href="{{ route('mantenimientos.index') }}" class="btn btn-outline-gold">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </a>
    </div>

    <form action="{{ route('mantenimientos.store') }}" method="POST">
        @csrf
        
        <div class="card bg-dark-card border-gold">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-light">Traje *</label>
                        <select name="traje_id" class="form-select bg-dark-panel text-light border-dark" required>
                            <option value="">Seleccionar traje...</option>
                            @foreach($trajes as $traje)
                            <option value="{{ $traje->id }}">{{ $traje->nombre }} ({{ $traje->codigo }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label text-light">Tipo de Mantenimiento *</label>
                        <select name="tipo_mantenimiento" class="form-select bg-dark-panel text-light border-dark" required>
                            <option value="LIMPIEZA">Limpieza</option>
                            <option value="REPARACION">Reparación</option>
                            <option value="REVISION">Revisión</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label text-light">Fecha Inicio *</label>
                        <input type="date" name="fecha_inicio" class="form-control bg-dark-panel text-light border-dark" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label text-light">Costo</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark-panel text-light border-dark">S/</span>
                            <input type="number" name="costo_mantenimiento" class="form-control bg-dark-panel text-light border-dark" step="0.01" value="0">
                        </div>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label text-light">Descripción del Problema *</label>
                        <textarea name="descripcion" class="form-control bg-dark-panel text-light border-dark" rows="3" required></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card bg-dark-card border-gold mt-3">
            <div class="card-body text-end">
                <button type="submit" class="btn btn-gold btn-lg px-5">
                    <i class="fas fa-save me-2"></i>Registrar Mantenimiento
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
