<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoperiaRequerida extends Model
{
    protected $table = 'roperia_requerida';
    protected $primaryKey = 'id_requerimiento';

    protected $fillable = [
        'id_tipo',
        'id_articulo',
        'cantidad_base',
        'cantidad_por_persona',
        'notas',
    ];

    // Relationships
    public function tipoCuarto(): BelongsTo
    {
        return $this->belongsTo(TipoCuarto::class, 'id_tipo', 'id_tipo');
    }

    public function articulo(): BelongsTo
    {
        return $this->belongsTo(ArticuloRoperia::class, 'id_articulo', 'id_articulo');
    }
}
