<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConfiguracionMora extends Model
{
    use HasFactory;

    protected $table = 'configuracion_mora';

    protected $fillable = [
        'monto_mora_diario',
        'tipo_calculo',
        'porcentaje',
        'dias_gracia',
        'activo',
    ];

    protected $casts = [
        'monto_mora_diario' => 'decimal:2',
        'porcentaje' => 'decimal:2',
        'dias_gracia' => 'integer',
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
     * Calcular mora para días específicos y monto
     */
    public function calcularMoraPara($diasRetraso, $montoBase = 0)
    {
        if ($diasRetraso <= 0) {
            return 0;
        }
        
        // Aplicar días de gracia
        $diasRetraso -= $this->dias_gracia;
        
        if ($diasRetraso <= 0) {
            return 0;
        }
        
        if ($this->tipo_calculo === 'FIJO') {
            return $diasRetraso * $this->monto_mora_diario;
        } else {
            // Calcular porcentaje sobre el monto base
            return ($montoBase * $this->porcentaje / 100) * $diasRetraso;
        }
    }

    /**
     * Scope para configuración activa
     */
    public function scopeActivo($query)
    {
        return $query->where('activo', true);
    }

    /**
     * Boot del modelo - Solo puede haber una configuración activa
     */
    protected static function boot()
    {
        parent::boot();
        
        static::saving(function ($config) {
            if ($config->activo) {
                // Desactivar todas las demás configuraciones
                self::where('id', '!=', $config->id)->update(['activo' => false]);
            }
        });
    }
}
