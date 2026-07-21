@extends('layouts.app')

@section('title', 'Configuración de Empresa')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-gold mb-0">
            <i class="fas fa-building me-2"></i>Configuración de Empresa
        </h2>
        <a href="{{ route('configuracion-empresa.edit') }}" class="btn btn-gold">
            <i class="fas fa-edit me-2"></i>Editar
        </a>
    </div>

    @if($configuracion)
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card bg-dark-card border-gold">
                <div class="card-header bg-dark-panel border-gold">
                    <h5 class="text-gold mb-0">Logo</h5>
                </div>
                <div class="card-body text-center">
                    @if($configuracion->logo)
                    <img src="{{ asset('storage/' . $configuracion->logo) }}" alt="Logo {{ $configuracion->nombre_empresa }}" class="img-fluid" style="max-height: 200px;">
                    @else
                    <div class="py-5">
                        <i class="fas fa-image fa-5x text-gold-light"></i>
                        <p class="text-light-gray mt-3">Sin logo</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card bg-dark-card border-gold">
                <div class="card-header bg-dark-panel border-gold">
                    <h5 class="text-gold mb-0">Información General</h5>
                </div>
                <div class="card-body">
                    <p class="text-light"><strong>Nombre de la Empresa:</strong> {{ $configuracion->nombre_empresa }}</p>
                    <p class="text-light"><strong>RUC:</strong> {{ $configuracion->ruc }}</p>
                    <p class="text-light"><strong>Dirección:</strong> {{ $configuracion->direccion }}</p>
                    <p class="text-light"><strong>Teléfono:</strong> {{ $configuracion->telefono }}</p>
                    <p class="text-light"><strong>Email:</strong> {{ $configuracion->email }}</p>
                    @if($configuracion->sitio_web)
                    <p class="text-light"><strong>Sitio Web:</strong> <a href="{{ $configuracion->sitio_web }}" target="_blank" class="text-gold">{{ $configuracion->sitio_web }}</a></p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card bg-dark-card border-gold">
                <div class="card-header bg-dark-panel border-gold">
                    <h5 class="text-gold mb-0">Redes Sociales</h5>
                </div>
                <div class="card-body">
                    @if($configuracion->facebook)
                    <p class="text-light">
                        <i class="fab fa-facebook text-primary me-2"></i>
                        <a href="{{ $configuracion->facebook }}" target="_blank" class="text-gold">Facebook</a>
                    </p>
                    @endif
                    @if($configuracion->instagram)
                    <p class="text-light">
                        <i class="fab fa-instagram text-danger me-2"></i>
                        <a href="{{ $configuracion->instagram }}" target="_blank" class="text-gold">Instagram</a>
                    </p>
                    @endif
                    @if($configuracion->whatsapp)
                    <p class="text-light">
                        <i class="fab fa-whatsapp text-success me-2"></i>
                        <a href="https://wa.me/{{ $configuracion->whatsapp }}" target="_blank" class="text-gold">WhatsApp</a>
                    </p>
                    @endif
                    @if(!$configuracion->facebook && !$configuracion->instagram && !$configuracion->whatsapp)
                    <p class="text-light-gray">No hay redes sociales configuradas</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card bg-dark-card border-gold">
                <div class="card-header bg-dark-panel border-gold">
                    <h5 class="text-gold mb-0">Horarios de Atención</h5>
                </div>
                <div class="card-body">
                    @if($configuracion->horario_atencion)
                    <p class="text-light">{{ $configuracion->horario_atencion }}</p>
                    @else
                    <p class="text-light-gray">No configurado</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle me-2"></i>
        No hay configuración de empresa registrada. 
        <a href="{{ route('configuracion-empresa.edit') }}" class="alert-link">Haz clic aquí para configurar</a>
    </div>
    @endif
</div>
@endsection
