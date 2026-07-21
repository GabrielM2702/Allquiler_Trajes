@extends('layouts.app')

@section('title', 'Editar Configuración')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-gold mb-0">
            <i class="fas fa-cog me-2"></i>Editar Configuración de Empresa
        </h2>
        <a href="{{ route('configuracion-empresa.index') }}" class="btn btn-outline-gold">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </a>
    </div>

    <form action="{{ route('configuracion-empresa.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-md-8 mb-4">
                <div class="card bg-dark-card border-gold">
                    <div class="card-header bg-dark-panel border-gold">
                        <h5 class="text-gold mb-0">Información General</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-light">Nombre de la Empresa *</label>
                            <input type="text" name="nombre_empresa" class="form-control bg-dark-panel text-light border-dark" value="{{ old('nombre_empresa', $configuracion->nombre_empresa ?? '') }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">RUC *</label>
                                <input type="text" name="ruc" class="form-control bg-dark-panel text-light border-dark" value="{{ old('ruc', $configuracion->ruc ?? '') }}" maxlength="11" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-light">Teléfono *</label>
                                <input type="text" name="telefono" class="form-control bg-dark-panel text-light border-dark" value="{{ old('telefono', $configuracion->telefono ?? '') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Email *</label>
                            <input type="email" name="email" class="form-control bg-dark-panel text-light border-dark" value="{{ old('email', $configuracion->email ?? '') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Dirección *</label>
                            <textarea name="direccion" class="form-control bg-dark-panel text-light border-dark" rows="2" required>{{ old('direccion', $configuracion->direccion ?? '') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Sitio Web</label>
                            <input type="url" name="sitio_web" class="form-control bg-dark-panel text-light border-dark" value="{{ old('sitio_web', $configuracion->sitio_web ?? '') }}" placeholder="https://...">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light">Horario de Atención</label>
                            <textarea name="horario_atencion" class="form-control bg-dark-panel text-light border-dark" rows="3" placeholder="Ejemplo: Lunes a Viernes: 9:00 AM - 6:00 PM">{{ old('horario_atencion', $configuracion->horario_atencion ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Redes Sociales -->
                <div class="card bg-dark-card border-gold mt-4">
                    <div class="card-header bg-dark-panel border-gold">
                        <h5 class="text-gold mb-0">Redes Sociales</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-light"><i class="fab fa-facebook me-2"></i>Facebook</label>
                            <input type="url" name="facebook" class="form-control bg-dark-panel text-light border-dark" value="{{ old('facebook', $configuracion->facebook ?? '') }}" placeholder="https://facebook.com/...">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light"><i class="fab fa-instagram me-2"></i>Instagram</label>
                            <input type="url" name="instagram" class="form-control bg-dark-panel text-light border-dark" value="{{ old('instagram', $configuracion->instagram ?? '') }}" placeholder="https://instagram.com/...">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-light"><i class="fab fa-whatsapp me-2"></i>WhatsApp</label>
                            <input type="text" name="whatsapp" class="form-control bg-dark-panel text-light border-dark" value="{{ old('whatsapp', $configuracion->whatsapp ?? '') }}" placeholder="51987654321">
                            <small class="text-light-gray">Solo números con código de país. Ejemplo: 51987654321</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card bg-dark-card border-gold">
                    <div class="card-header bg-dark-panel border-gold">
                        <h5 class="text-gold mb-0">Logo de la Empresa</h5>
                    </div>
                    <div class="card-body">
                        @if($configuracion && $configuracion->logo)
                        <div class="mb-3 text-center">
                            <img src="{{ asset('storage/' . $configuracion->logo) }}" alt="Logo actual" class="img-fluid mb-3" style="max-height: 200px;">
                            <p class="text-light-gray small">Logo actual</p>
                        </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label text-light">{{ $configuracion && $configuracion->logo ? 'Cambiar Logo' : 'Subir Logo' }}</label>
                            <input type="file" name="logo" class="form-control bg-dark-panel text-light border-dark" accept="image/*">
                            <small class="text-light-gray">Formatos: PNG, JPG (Max: 2MB). Recomendado: 300x300px</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card bg-dark-card border-gold">
            <div class="card-body text-end">
                <button type="submit" class="btn btn-gold btn-lg px-5">
                    <i class="fas fa-save me-2"></i>Guardar Configuración
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
