<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleAlquiler extends Model
{
    use HasFactory;

    protected $table = 'detalle_alquileres';

    protected $fillable = [
        'alquiler_id',
        'traje_id',
        'cantidad',
        'precio_unitario',
        'subtotal',
        'estado_traje_entrega',
        'estado_traje_devolucion',
        'observaciones',
    ];

    protected $casts = [
        'cantidad' => 'integer',
        'precio_unitario' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación: Un detalle pertenece a un alquiler
     */
    public function alquiler()
    {
        return $this->belongsTo(Alquiler::class, 'alquiler_id');
    }

    /**
     * Relación: Un detalle pertenece a un traje
     */
    public function traje()
    {
        return $this->belongsTo(Traje::class, 'traje_id');
    }

    /**
     * Verificar si el traje fue dañado
     */
    public function fueDanado()
    {
        return $this->estado_traje_devolucion === 'DAÑADO';
    }

    /**
     * Verificar si hubo deterioro
     */
    public function huboDeterioro()
    {
        if (!$this->estado_traje_devolucion || !$this->estado_traje_entrega) {
            return false;
        }
        
        $estados = ['EXCELENTE' => 4, 'BUENO' => 3, 'REGULAR' => 2, 'MALO' => 1, 'DAÑADO' => 0];
        
        $valorEntrega = $estados[$this->estado_traje_entrega] ?? 0;
        $valorDevolucion = $estados[$this->estado_traje_devolucion] ?? 0;
        
        return $valorDevolucion < $valorEntrega;
    }

    /**
     * Boot del modelo
     */
    protected static function boot()
    {
        parent::boot();
        
        // Al crear, calcular subtotal automáticamente
        static::creating(function ($detalle) {
            if (!$detalle->subtotal) {
                $detalle->subtotal = $detalle->precio_unitario * $detalle->cantidad;
            }
        });
        
        // Al actualizar cantidad o precio, recalcular subtotal
        static::updating(function ($detalle) {
            $detalle->subtotal = $detalle->precio_unitario * $detalle->cantidad;
        });
    }
}
