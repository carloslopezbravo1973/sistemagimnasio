<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suscripcion extends Model
{
    protected $table = 'suscripcions';

    protected $fillable = [
        'tarifa_id',
        'promocion_id',
        'cliente_id',
        'fecha_inicio',
        'fecha_final',
        'estado',
    ];

    public function tarifa() {
        return $this->belongsTo(Tarifa::class);
    }

    public function cliente() {
        return $this->belongsTo(Cliente::class);
    }

    public function promocion() {
        return $this->belongsTo(Promocion::class);
    }

    public function asistencias() {
        return $this->hasMany(Asistencia::class);
    }

    public function latestCliente() {
    return $this->hasOne(Cliente::class)->latestOfMany();
}


}
