<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $table = 'clientes';
    protected $primaryKey = 'id_cliente';

    // Route model binding key
    public function getRouteKeyName()
    {
        return 'id_cliente';
    }

    protected $fillable = [
        'nombre',
        'email',
        'telefono',
        'documento_identidad',
        'tipo_documento',
        'direccion',
        'fecha_registro',
        'estado',
    ];

    protected $casts = [
        'fecha_registro' => 'date',
    ];

    // Relationships
    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class, 'id_cliente', 'id_cliente');
    }
}
