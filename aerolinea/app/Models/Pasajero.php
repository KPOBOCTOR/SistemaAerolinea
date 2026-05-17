<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasajero extends Model
{
    protected $fillable = [
        
        'nombre',
        'apellido',
        'pasaporte',
        'nacionalidad',
        'telefono',
        'correo'
    ];

    public function reservas()
{
    return $this->hasMany(Reserva::class);
}

}

