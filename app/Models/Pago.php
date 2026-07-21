<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    use HasFactory;

    protected $table = 'pagos';

    protected $fillable = [
        'alquiler_id',
        'numero_recibo',
        'fecha_pago',
        'monto',
        'tipo_pago',
        'metodo_pago',
        'referencia_pago',
        'user_id',
        'observaciones',
    ];

    protected $casts = [
        'fecha_pago' => 'date',
        'monto' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación: Un pago pertenece a un alquiler
     */
    public function alquiler()
    {
        return $this->belongsTo(Alquiler::class, 'alquiler_id');
    }

    /**
     * Relación: Un pago es registrado por un usuario
     */
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Generar número de recibo único
     */
    public static function generarNumeroRecibo()
    {
        $fecha = now()->format('Ymd');
        $ultimo = self::whereDate('created_at', now())->count() + 1;
        return "REC-{$fecha}-" . str_pad($ultimo, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Scope para pagos de tipo alquiler
     */
    public function scopeAlquiler($query)
    {
        return $query->where('tipo_pago', 'ALQUILER');
    }

    /**
     * Scope para pagos de tipo mora
     */
    public function scopeMora($query)
    {
        return $query->where('tipo_pago', 'MORA');
    }

    /**
     * Scope para pagos de garantía
     */
    public function scopeGarantia($query)
    {
        return $query->where('tipo_pago', 'GARANTIA');
    }

    /**
     * Scope por método de pago
     */
    public function scopeMetodo($query, $metodo)
    {
        return $query->where('metodo_pago', $metodo);
    }

    /**
     * Boot del modelo
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($pago) {
            if (!$pago->numero_recibo) {
                $pago->numero_recibo = self::generarNumeroRecibo();
            }
            
            if (!$pago->fecha_pago) {
                $pago->fecha_pago = now();
            }
        });
    }
}
