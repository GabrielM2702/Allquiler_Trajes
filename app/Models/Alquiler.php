<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Alquiler extends Model
{
    use HasFactory;

    protected $table = 'alquileres';

    protected $fillable = [
        'codigo',
        'cliente_id',
        'user_id',
        'fecha_alquiler',
        'fecha_limite_devolucion',
        'fecha_devolucion_real',
        'dias_alquiler',
        'subtotal',
        'descuento',
        'mora',
        'total',
        'estado',
        'garantia',
        'garantia_devuelta',
        'observaciones',
    ];

    protected $casts = [
        'fecha_alquiler' => 'date',
        'fecha_limite_devolucion' => 'date',
        'fecha_devolucion_real' => 'date',
        'dias_alquiler' => 'integer',
        'subtotal' => 'decimal:2',
        'descuento' => 'decimal:2',
        'mora' => 'decimal:2',
        'total' => 'decimal:2',
        'garantia' => 'decimal:2',
        'garantia_devuelta' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación: Un alquiler pertenece a un cliente
     */
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    /**
     * Relación: Un alquiler pertenece a un usuario (empleado)
     */
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relación: Un alquiler tiene muchos detalles
     */
    public function detalles()
    {
        return $this->hasMany(DetalleAlquiler::class, 'alquiler_id');
    }

    /**
     * Relación: Un alquiler puede tener muchos pagos
     */
    public function pagos()
    {
        return $this->hasMany(Pago::class, 'alquiler_id');
    }

    /**
     * Scope para alquileres activos
     */
    public function scopeActivo($query)
    {
        return $query->where('estado', 'ACTIVO');
    }

    /**
     * Scope para alquileres pendientes
     */
    public function scopePendiente($query)
    {
        return $query->where('estado', 'PENDIENTE');
    }

    /**
     * Scope para alquileres con mora
     */
    public function scopeConMora($query)
    {
        return $query->where('mora', '>', 0);
    }

    /**
     * Scope para alquileres vencidos
     */
    public function scopeVencido($query)
    {
        return $query->where('estado', 'ACTIVO')
            ->where('fecha_limite_devolucion', '<', now());
    }

    /**
     * Calcular días de retraso
     */
    public function getDiasRetrasoAttribute()
    {
        if (!$this->fecha_devolucion_real && $this->estado === 'ACTIVO') {
            $hoy = Carbon::now();
            $fechaLimite = Carbon::parse($this->fecha_limite_devolucion);
            
            if ($hoy->greaterThan($fechaLimite)) {
                return $hoy->diffInDays($fechaLimite);
            }
        }
        
        if ($this->fecha_devolucion_real) {
            $fechaDevolucion = Carbon::parse($this->fecha_devolucion_real);
            $fechaLimite = Carbon::parse($this->fecha_limite_devolucion);
            
            if ($fechaDevolucion->greaterThan($fechaLimite)) {
                return $fechaDevolucion->diffInDays($fechaLimite);
            }
        }
        
        return 0;
    }

    /**
     * Verificar si está vencido
     */
    public function estaVencido()
    {
        if ($this->estado !== 'ACTIVO') {
            return false;
        }
        
        return Carbon::now()->greaterThan(Carbon::parse($this->fecha_limite_devolucion));
    }

    /**
     * Calcular mora según configuración
     */
    public function calcularMora()
    {
        $diasRetraso = $this->dias_retraso;
        
        if ($diasRetraso <= 0) {
            return 0;
        }
        
        $config = ConfiguracionMora::where('activo', true)->first();
        
        if (!$config) {
            return 0;
        }
        
        // Aplicar días de gracia
        $diasRetraso -= $config->dias_gracia;
        
        if ($diasRetraso <= 0) {
            return 0;
        }
        
        if ($config->tipo_calculo === 'FIJO') {
            return $diasRetraso * $config->monto_mora_diario;
        } else {
            // Calcular porcentaje sobre el subtotal
            return ($this->subtotal * $config->porcentaje / 100) * $diasRetraso;
        }
    }

    /**
     * Actualizar mora
     */
    public function actualizarMora()
    {
        $this->mora = $this->calcularMora();
        $this->total = $this->subtotal - $this->descuento + $this->mora;
        $this->save();
    }

    /**
     * Generar código único de alquiler
     */
    public static function generarCodigo()
    {
        $fecha = now()->format('Ymd');
        $ultimo = self::whereDate('created_at', now())->count() + 1;
        return "ALQ-{$fecha}-" . str_pad($ultimo, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Boot del modelo
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($alquiler) {
            if (!$alquiler->codigo) {
                $alquiler->codigo = self::generarCodigo();
            }
        });
    }
}
