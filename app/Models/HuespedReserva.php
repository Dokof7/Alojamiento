<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HuespedReserva extends Model
{
    protected $table = 'huespedes_reserva';
    protected $primaryKey = 'id_huesped_reserva';

    protected $fillable = [
        'id_reserva',
        'nombre_completo',
        'documento_identidad',
        'edad',
        'relacion',
        'nacionalidad',
        'telefono',
        'notas',
    ];

    // Relationships
    public function reserva(): BelongsTo
    {
        return $this->belongsTo(Reserva::class, 'id_reserva', 'id_reserva');
    }
}
