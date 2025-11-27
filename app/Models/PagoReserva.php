<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PagoReserva extends Model
{
    protected $table = 'pagos_reserva';
    protected $primaryKey = 'id_pago';

    protected $fillable = [
        'id_reserva',
        'tipo_pago',
        'monto',
        'porcentaje',
        'fecha_pago',
        'metodo_pago',
        'estado',
        'comprobante_url',
        'numero_referencia',
        'notas',
    ];

    protected $casts = [
        'monto' => 'decimal:2',
        'fecha_pago' => 'datetime',
    ];

    // Relationships
    public function reserva(): BelongsTo
    {
        return $this->belongsTo(Reserva::class, 'id_reserva', 'id_reserva');
    }
}
