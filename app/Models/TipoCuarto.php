<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoCuarto extends Model
{
    protected $table = 'tipos_cuarto';
    protected $primaryKey = 'id_tipo';

    public function getRouteKeyName()
    {
        return 'id_tipo';
    }

    protected $fillable = [
        'nombre',
        'capacidad_minima',
        'capacidad_maxima',
        'descripcion',
        'estado',
    ];

    // Relationships
    public function cuartos(): HasMany
    {
        return $this->hasMany(Cuarto::class, 'id_tipo', 'id_tipo');
    }

    public function roperiaRequerida(): HasMany
    {
        return $this->hasMany(RoperiaRequerida::class, 'id_tipo', 'id_tipo');
    }
}
