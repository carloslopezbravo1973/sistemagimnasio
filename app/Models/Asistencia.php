<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    protected $table = 'asistencias';

    protected $fillable = [
        'suscripcion_id',
        'codigo_qr',
        'hora_ingreso',
        'hora_salida',
        'tipo',
        'fecha_asistencia',
    ];

    public function suscripcion() {
        return $this->belongsTo(Suscripcion::class);
    }
}
