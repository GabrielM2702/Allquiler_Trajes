<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mantenimiento extends Model
{
    use HasFactory;

    protected $table = 'mantenimientos';

    protected $fillable = [
        'traje_id',
        'tipo',
        'fecha_mantenimiento',
        'fecha_completado',
        'descripcion',
        'costo',
        'estado',
        'user_id',
        'observaciones',
    ];

    protected $casts = [
        'fecha_mantenimiento' => 'date',
        'fecha_completado' => 'date',
        'costo' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación: Un mantenimiento pertenece a un traje
     */
    public function traje()
    {
        return $this->belongsTo(Traje::class, 'traje_id');
    }

    /**
     * Relación: Un mantenimiento es registrado por un usuario
     */
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Scope para mantenimientos pendientes
     */
    public function scopePendiente($query)
    {
        return $query->where('estado', 'PENDIENTE');
    }

    /**
     * Scope para mantenimientos en proceso
     */
    public function scopeEnProceso($query)
    {
        return $query->where('estado', 'EN_PROCESO');
    }

    /**
     * Scope para mantenimientos completados
     */
    public function scopeCompletado($query)
    {
        return $query->where('estado', 'COMPLETADO');
    }

    /**
     * Scope por tipo de mantenimiento
     */
    public function scopeTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    /**
     * Marcar como completado
     */
    public function marcarCompletado()
    {
        $this->estado = 'COMPLETADO';
        $this->fecha_completado = now();
        $this->save();
        
        // Actualizar el estado del traje a disponible si estaba en mantenimiento
        if ($this->traje && $this->traje->estado === 'MANTENIMIENTO') {
            $this->traje->estado = 'DISPONIBLE';
            $this->traje->save();
        }
    }

    /**
     * Marcar como en proceso
     */
    public function marcarEnProceso()
    {
        $this->estado = 'EN_PROCESO';
        $this->save();
        
        // Actualizar el estado del traje a mantenimiento
        if ($this->traje) {
            $this->traje->estado = 'MANTENIMIENTO';
            $this->traje->save();
        }
    }
}
