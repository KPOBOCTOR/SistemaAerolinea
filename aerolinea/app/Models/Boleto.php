<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Boleto extends Model
{
    protected $fillable = [
        'pasajero_id',
        'vuelo_id',
        'asiento',
        'precio',
        'fecha_compra'
    ];

    public function pasajero()
    {
        return $this->belongsTo(Pasajero::class);
    }

    public function vuelo()
    {
        return $this->belongsTo(Vuelo::class);
    }
}