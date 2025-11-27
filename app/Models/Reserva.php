<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reserva extends Model
{
    protected $table = 'reservas';
    protected $primaryKey = 'id_reserva';

    public function getRouteKeyName()
    {
        return 'id_reserva';
    }

    protected $fillable = [
        'id_cliente',
        'id_cuarto',
        'fecha_checkin',
        'fecha_checkout',
        'num_personas',
        'precio_total_estimado',
        'precio_total_final',
        'estado',
        'fecha_creacion',
        'fecha_modificacion',
        'notas',
    ];

    protected $casts = [
        'fecha_checkin' => 'date',
        'fecha_checkout' => 'date',
        'precio_total_estimado' => 'decimal:2',
        'precio_total_final' => 'decimal:2',
        'fecha_creacion' => 'datetime',
        'fecha_modificacion' => 'datetime',
    ];

    // Relationships
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }

    public function cuarto(): BelongsTo
    {
        return $this->belongsTo(Cuarto::class, 'id_cuarto', 'id_cuarto');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(PagoReserva::class, 'id_reserva', 'id_reserva');
    }

    public function huespedes(): HasMany
    {
        return $this->hasMany(HuespedReserva::class, 'id_reserva', 'id_reserva');
    }

    public function pedidosProductos(): HasMany
    {
        return $this->hasMany(PedidoProducto::class, 'id_reserva', 'id_reserva');
    }
}
