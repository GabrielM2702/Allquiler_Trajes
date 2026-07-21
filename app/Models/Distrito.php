<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Distrito extends Model
{
    use HasFactory;

    protected $table = 'distritos';

    protected $fillable = [
        'provincia_id',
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
     * Relación: Un distrito pertenece a una provincia
     */
    public function provincia()
    {
        return $this->belongsTo(Provincia::class, 'provincia_id');
    }

    /**
     * Relación: Un distrito puede tener muchos trajes
     */
    public function trajes()
    {
        return $this->hasMany(Traje::class, 'distrito_id');
    }

    /**
     * Scope para distritos activos
     */
    public function scopeActivo($query)
    {
        return $query->where('activo', true);
    }

    /**
     * Obtener la región a través de la provincia
     */
    public function region()
    {
        return $this->hasOneThrough(Region::class, Provincia::class, 'id', 'id', 'provincia_id', 'region_id');
    }
}
