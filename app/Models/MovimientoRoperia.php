<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MovimientoRoperia extends Model
{
    protected $table = 'movimientos_roperia';
    protected $primaryKey = 'id_movimiento_roperia';

    protected $fillable = [
        'id_articulo',
        'id_alojamiento',
        'id_cuarto',
        'tipo_movimiento',
        'cantidad',
        'fecha_movimiento',
        'estado_antes',
        'estado_despues',
        'id_usuario',
        'observaciones',
    ];

    protected $casts = [
        'fecha_movimiento' => 'datetime',
    ];

    // Relationships
    public function articulo(): BelongsTo
    {
        return $this->belongsTo(ArticuloRoperia::class, 'id_articulo', 'id_articulo');
    }

    public function alojamiento(): BelongsTo
    {
        return $this->belongsTo(Alojamiento::class, 'id_alojamiento', 'id_alojamiento');
    }

    public function cuarto(): BelongsTo
    {
        return $this->belongsTo(Cuarto::class, 'id_cuarto', 'id_cuarto');
    }
}
