<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConfiguracionEmpresa extends Model
{
    use HasFactory;

    protected $table = 'configuracion_empresa';

    protected $fillable = [
        'nombre_empresa',
        'ruc',
        'razon_social',
        'direccion',
        'telefono',
        'celular',
        'whatsapp',
        'email',
        'facebook',
        'instagram',
        'tiktok',
        'youtube',
        'website',
        'horario_atencion',
        'dias_atencion',
        'logo',
        'slogan',
        'descripcion',
        'moneda',
        'simbolo_moneda',
        'zona_horaria',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Obtener la configuración activa
     */
    public static function obtenerActiva()
    {
        return self::where('activo', true)->first();
    }

    /**
     * Obtener la URL del logo
     */
    public function getLogoUrlAttribute()
    {
        if ($this->logo && file_exists(public_path($this->logo))) {
            return asset($this->logo);
        }
        
        // Si no hay logo, devolver un placeholder
        return asset('images/logo-placeholder.png');
    }

    /**
     * Verificar si tiene logo
     */
    public function tieneLogoAttribute()
    {
        return $this->logo && file_exists(public_path($this->logo));
    }

    /**
     * Obtener redes sociales disponibles
     */
    public function getRedesSocialesAttribute()
    {
        $redes = [];
        
        if ($this->facebook) $redes['facebook'] = $this->facebook;
        if ($this->instagram) $redes['instagram'] = $this->instagram;
        if ($this->tiktok) $redes['tiktok'] = $this->tiktok;
        if ($this->youtube) $redes['youtube'] = $this->youtube;
        
        return $redes;
    }

    /**
     * Obtener información de contacto
     */
    public function getContactosAttribute()
    {
        $contactos = [];
        
        if ($this->telefono) $contactos['telefono'] = $this->telefono;
        if ($this->celular) $contactos['celular'] = $this->celular;
        if ($this->whatsapp) $contactos['whatsapp'] = $this->whatsapp;
        if ($this->email) $contactos['email'] = $this->email;
        
        return $contactos;
    }
}
