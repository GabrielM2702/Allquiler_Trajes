<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes';

    protected $fillable = [
        'nombre_completo',
        'tipo_documento',
        'documento',
        'email',
        'telefono',
        'direccion',
        'fecha_nacimiento',
        'distrito_id',
        'activo',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'activo' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación: Cliente pertenece a un distrito
     */
    public function distrito()
    {
        return $this->belongsTo(Distrito::class, 'distrito_id');
    }

    /**
     * Relación: Un cliente puede tener muchos alquileres
     */
    public function alquileres()
    {
        return $this->hasMany(Alquiler::class, 'cliente_id');
    }

    /**
     * Obtener edad del cliente
     */
    public function getEdadAttribute()
    {
        if (!$this->fecha_nacimiento) {
            return null;
        }
        
        return Carbon::parse($this->fecha_nacimiento)->age;
    }

    /**
     * Scope para clientes activos
     */
    public function scopeActivo($query)
    {
        return $query->where('activo', true);
    }

    /**
     * Contar alquileres totales
     */
    public function getTotalAlquileresAttribute()
    {
        return $this->alquileres()->count();
    }

    /**
     * Contar alquileres activos
     */
    public function getAlquileresActivosAttribute()
    {
        return $this->alquileres()->whereIn('estado', ['PENDIENTE', 'ACTIVO'])->count();
    }

    /**
     * Calcular total gastado
     */
    public function getTotalGastadoAttribute()
    {
        return $this->alquileres()
            ->whereIn('estado', ['ACTIVO', 'DEVUELTO', 'DEVUELTO_CON_MORA'])
            ->sum('total');
    }

    /**
     * Verificar si tiene mora pendiente
     */
    public function tieneMoraPendiente()
    {
        return $this->alquileres()
            ->where('estado', 'ACTIVO')
            ->where('mora', '>', 0)
            ->exists();
    }

    /**
     * Verificar si puede alquilar (no tiene deudas)
     */
    public function puedeAlquilar()
    {
        return $this->activo && !$this->tieneMoraPendiente();
    }
}
