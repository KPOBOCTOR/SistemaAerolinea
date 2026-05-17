<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $fillable = [
        'pasajero_id',
        'vuelo_id',
        'fecha_reserva',
        'asiento', 
        'estado'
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