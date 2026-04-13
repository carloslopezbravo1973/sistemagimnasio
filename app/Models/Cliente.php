<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';

    protected $fillable = [
        'nombres',
        'numero_documento',
        'email',
        'celular',
        'foto',
        'genero',
        'estado',
        'codigo_qr',
    ];

    public function suscripciones() {
        return $this->hasMany(Suscripcion::class);
    }
}
