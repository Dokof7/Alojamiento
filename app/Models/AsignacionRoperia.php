<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AsignacionRoperia extends Model
{
    protected $table = 'asignacion_roperia';
    protected $primaryKey = 'id_asignacion';

    protected $fillable = [
        'id_cuarto',
        'id_articulo',
        'cantidad_asignada',
        'fecha_asignacion',
        'fecha_retiro',
        'estado_articulos',
        'observaciones',
    ];

    protected $casts = [
        'fecha_asignacion' => 'date',
        'fecha_retiro' => 'date',
    ];

    // Relationships
    public function cuarto(): BelongsTo
    {
        return $this->belongsTo(Cuarto::class, 'id_cuarto', 'id_cuarto');
    }

    public function articulo(): BelongsTo
    {
        return $this->belongsTo(ArticuloRoperia::class, 'id_articulo', 'id_articulo');
    }
}
