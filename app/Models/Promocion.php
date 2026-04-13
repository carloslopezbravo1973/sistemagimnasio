<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promocion extends Model
{
    protected $table = 'promocions';

    protected $fillable = [
        'nombre',
        'precio',
        'descripcion',
        'foto',
        'fecha_inicio',
        'fecha_final',
        'tarifa_id',
        'estado',
    ];

    public function detallePromociones(){
        return $this->hasMany(DetallePromocion::class);
    }

    public function tarifa() {
        return $this->belongsTo(Tarifa::class);
    }

    public function suscripciones() {
        return $this->hasMany(Suscripcion::class);
    }
}
