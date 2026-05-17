<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // 👈 IMPORTANTE
use Illuminate\Database\Eloquent\Model;

class Aeropuerto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'ciudad',
        'pais',
        'codigo_iata'
    ];
}

