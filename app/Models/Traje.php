<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Traje extends Model
{
    use HasFactory;

    protected $table = 'trajes';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'region_id',
        'provincia_id',
        'distrito_id',
        'categoria_id',
        'talla',
        'genero',
        'precio_alquiler_dia',
        'stock_total',
        'stock_disponible',
        'estado',
        'imagen',
        'notas',
        'activo',
    ];

    protected $casts = [
        'precio_alquiler_dia' => 'decimal:2',
        'stock_total' => 'integer',
        'stock_disponible' => 'integer',
        'activo' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación: Un traje pertenece a una región
     */
    public function region()
    {
        return $this->belongsTo(Region::class, 'region_id');
    }

    /**
     * Relación: Un traje pertenece a una provincia
     */
    public function provincia()
    {
        return $this->belongsTo(Provincia::class, 'provincia_id');
    }

    /**
     * Relación: Un traje pertenece a un distrito
     */
    public function distrito()
    {
        return $this->belongsTo(Distrito::class, 'distrito_id');
    }

    /**
     * Relación: Un traje pertenece a una categoría
     */
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    /**
     * Relación: Un traje puede tener muchos detalles de alquiler
     */
    public function detallesAlquiler()
    {
        return $this->hasMany(DetalleAlquiler::class, 'traje_id');
    }

    /**
     * Relación: Un traje puede tener muchos mantenimientos
     */
    public function mantenimientos()
    {
        return $this->hasMany(Mantenimiento::class, 'traje_id');
    }

    /**
     * Scope para trajes disponibles
     */
    public function scopeDisponible($query)
    {
        return $query->where('estado', 'DISPONIBLE')->where('stock_disponible', '>', 0);
    }

    /**
     * Scope para trajes activos
     */
    public function scopeActivo($query)
    {
        return $query->where('activo', true);
    }

    /**
     * Scope para filtrar por talla
     */
    public function scopeTalla($query, $talla)
    {
        return $query->where('talla', $talla);
    }

    /**
     * Scope para filtrar por género
     */
    public function scopeGenero($query, $genero)
    {
        return $query->where('genero', $genero);
    }

    /**
     * Verificar si el traje está disponible
     */
    public function estaDisponible()
    {
        return $this->estado === 'DISPONIBLE' && $this->stock_disponible > 0 && $this->activo;
    }

    /**
     * Reducir stock disponible
     */
    public function reducirStock($cantidad = 1)
    {
        if ($this->stock_disponible >= $cantidad) {
            $this->stock_disponible -= $cantidad;
            
            if ($this->stock_disponible === 0) {
                $this->estado = 'ALQUILADO';
            }
            
            $this->save();
            return true;
        }
        
        return false;
    }

    /**
     * Aumentar stock disponible
     */
    public function aumentarStock($cantidad = 1)
    {
        $this->stock_disponible += $cantidad;
        
        if ($this->stock_disponible > 0 && $this->estado === 'ALQUILADO') {
            $this->estado = 'DISPONIBLE';
        }
        
        // No exceder el stock total
        if ($this->stock_disponible > $this->stock_total) {
            $this->stock_disponible = $this->stock_total;
        }
        
        $this->save();
    }

    /**
     * Obtener ubicación completa del traje
     */
    public function getUbicacionCompletaAttribute()
    {
        $ubicacion = [];
        
        if ($this->region) {
            $ubicacion[] = $this->region->nombre;
        }
        
        if ($this->provincia) {
            $ubicacion[] = $this->provincia->nombre;
        }
        
        if ($this->distrito) {
            $ubicacion[] = $this->distrito->nombre;
        }
        
        return implode(', ', $ubicacion);
    }
}
