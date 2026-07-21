<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    protected $table = 'categorias';

    protected $fillable = [
        'nombre',
        'descripcion',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación: Una categoría tiene muchos trajes
     */
    public function trajes()
    {
        return $this->hasMany(Traje::class, 'categoria_id');
    }

    /**
     * Scope para categorías activas
     */
    public function scopeActivo($query)
    {
        return $query->where('activo', true);
    }

    /**
     * Contar trajes en la categoría
     */
    public function getTotalTrajesAttribute()
    {
        return $this->trajes()->count();
    }

    /**
     * Contar trajes disponibles en la categoría
     */
    public function getTrajesDisponiblesAttribute()
    {
        return $this->trajes()->where('estado', 'DISPONIBLE')->count();
    }
}
