<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Provincia extends Model
{
    use HasFactory;

    protected $table = 'provincias';

    protected $fillable = [
        'region_id',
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
     * Relación: Una provincia pertenece a una región
     */
    public function region()
    {
        return $this->belongsTo(Region::class, 'region_id');
    }

    /**
     * Relación: Una provincia tiene muchos distritos
     */
    public function distritos()
    {
        return $this->hasMany(Distrito::class, 'provincia_id');
    }

    /**
     * Relación: Una provincia puede tener muchos trajes
     */
    public function trajes()
    {
        return $this->hasMany(Traje::class, 'provincia_id');
    }

    /**
     * Scope para provincias activas
     */
    public function scopeActivo($query)
    {
        return $query->where('activo', true);
    }
}
