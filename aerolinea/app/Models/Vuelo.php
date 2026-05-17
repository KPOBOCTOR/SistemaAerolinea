<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vuelo extends Model
{
    use HasFactory;

    protected $fillable = [
        'ruta_id',
        'fecha',
        'hora',
        'estado'
    ];

    public function ruta()
    {
        return $this->belongsTo(Ruta::class);
    }


    public function reservas()
{
    return $this->hasMany(Reserva::class);
}


}