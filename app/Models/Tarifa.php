<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarifa extends Model
{
    protected $table = 'tarifas';

    protected $fillable = [
        'nombre',
        'cantidad',
        'costo',
        'tipo',
    ];

    public function promociones() {
        return $this->hasMany(Promocion::class);
    }

    public function suscripciones() {
        return $this->hasMany(Suscripcion::class);
    }
}
