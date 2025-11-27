<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MovimientoInventario extends Model
{
    protected $table = 'movimientos_inventario';
    protected $primaryKey = 'id_movimiento';

    protected $fillable = [
        'id_producto',
        'id_pedido',
        'tipo_movimiento',
        'cantidad',
        'costo_unitario',
        'valor_total',
        'fecha_movimiento',
        'motivo',
        'id_usuario',
        'observaciones',
    ];

    protected $casts = [
        'costo_unitario' => 'decimal:2',
        'valor_total' => 'decimal:2',
        'fecha_movimiento' => 'datetime',
    ];

    // Relationships
    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }

    public function pedido(): BelongsTo
    {
        return $this->belongsTo(PedidoProducto::class, 'id_pedido', 'id_pedido');
    }
}
