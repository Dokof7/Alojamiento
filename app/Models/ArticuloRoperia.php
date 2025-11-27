<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ArticuloRoperia extends Model
{
    protected $table = 'articulos_roperia';
    protected $primaryKey = 'id_articulo';

    protected $fillable = [
        'nombre',
        'descripcion',
        'tipo',
        'talla_medida',
        'costo_unitario',
        'vida_util_dias',
        'estado',
    ];

    protected $casts = [
        'costo_unitario' => 'decimal:2',
    ];

    // Relationships
    public function inventarios(): HasMany
    {
        return $this->hasMany(InventarioRoperia::class, 'id_articulo', 'id_articulo');
    }

    public function requerimientos(): HasMany
    {
        return $this->hasMany(RoperiaRequerida::class, 'id_articulo', 'id_articulo');
    }

    public function asignaciones(): HasMany
    {
        return $this->hasMany(AsignacionRoperia::class, 'id_articulo', 'id_articulo');
    }

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoRoperia::class, 'id_articulo', 'id_articulo');
    }
}
