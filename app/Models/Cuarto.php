<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cuarto extends Model
{
    protected $table = 'cuartos';
    protected $primaryKey = 'id_cuarto';

    public function getRouteKeyName()
    {
        return 'id_cuarto';
    }

    protected $fillable = [
        'id_alojamiento',
        'id_tipo',
        'numero_cuarto',
        'precio_base_noche',
        'precio_persona_adicional',
        'piso',
        'tiene_vista',
        'estado',
        'notas',
    ];

    protected $casts = [
        'precio_base_noche' => 'decimal:2',
        'precio_persona_adicional' => 'decimal:2',
        'tiene_vista' => 'boolean',
    ];

    // Relationships
    public function alojamiento(): BelongsTo
    {
        return $this->belongsTo(Alojamiento::class, 'id_alojamiento', 'id_alojamiento');
    }

    public function tipoCuarto(): BelongsTo
    {
        return $this->belongsTo(TipoCuarto::class, 'id_tipo', 'id_tipo');
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class, 'id_cuarto', 'id_cuarto');
    }

    public function asignacionesRoperia(): HasMany
    {
        return $this->hasMany(AsignacionRoperia::class, 'id_cuarto', 'id_cuarto');
    }

    public function movimientosRoperia(): HasMany
    {
        return $this->hasMany(MovimientoRoperia::class, 'id_cuarto', 'id_cuarto');
    }
}
