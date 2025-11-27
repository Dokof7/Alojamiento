<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alojamiento extends Model
{
    protected $table = 'alojamientos';
    protected $primaryKey = 'id_alojamiento';

    public function getRouteKeyName()
    {
        return 'id_alojamiento';
    }

    protected $fillable = [
        'nombre',
        'direccion',
        'telefono',
        'email',
        'descripcion',
        'numero_estrellas',
        'estado',
    ];

    // Relationships
    public function cuartos(): HasMany
    {
        return $this->hasMany(Cuarto::class, 'id_alojamiento', 'id_alojamiento');
    }

    public function inventarioRoperia(): HasMany
    {
        return $this->hasMany(InventarioRoperia::class, 'id_alojamiento', 'id_alojamiento');
    }

    public function movimientosRoperia(): HasMany
    {
        return $this->hasMany(MovimientoRoperia::class, 'id_alojamiento', 'id_alojamiento');
    }
}
