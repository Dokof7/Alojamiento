<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventarioRoperia extends Model
{
    protected $table = 'inventario_roperia';
    protected $primaryKey = 'id_inventario';

    protected $fillable = [
        'id_articulo',
        'id_alojamiento',
        'cantidad_total',
        'cantidad_disponible',
        'cantidad_en_uso',
        'cantidad_lavanderia',
        'cantidad_danada',
        'fecha_ultima_actualizacion',
    ];

    protected $casts = [
        'fecha_ultima_actualizacion' => 'date',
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
}
