<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallePromocion extends Model
{
    protected $fillable = [
        'promocion_id',
        'beneficios',
    ];

    public function promocion() {
        return $this->belongsTo(Promocion::class);
    }
}
