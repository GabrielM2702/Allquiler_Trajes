<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    use HasFactory;

    protected $table = 'regiones';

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
     * Relación: Una región tiene muchas provincias
     */
    public function provincias()
    {
        return $this->hasMany(Provincia::class, 'region_id');
    }

    /**
     * Relación: Una región puede tener muchos trajes
     */
    public function trajes()
    {
        return $this->hasMany(Traje::class, 'region_id');
    }

    /**
     * Scope para regiones activas
     */
    public function scopeActivo($query)
    {
        return $query->where('activo', true);
    }
}
