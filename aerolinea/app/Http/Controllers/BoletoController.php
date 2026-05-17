<?php

namespace App\Http\Controllers;

use App\Models\Boleto;
use App\Models\Pasajero;
use App\Models\Vuelo;
use Illuminate\Http\Request;

class BoletoController extends Controller
{
    public function index()
    {
        $boletos = Boleto::with(['pasajero', 'vuelo'])->get();

        return view('boletos.index', compact('boletos'));
    }

    public function create()
    {
        $pasajeros = Pasajero::all();
        $vuelos = Vuelo::all();

        return view('boletos.create', compact('pasajeros', 'vuelos'));
    }

    public function store(Request $request)
    {
        Boleto::create($request->all());

        return redirect()->route('boletos.index');
    }

    public function edit(Boleto $boleto)
    {
        $pasajeros = Pasajero::all();
        $vuelos = Vuelo::all();

        return view('boletos.edit', compact('boleto', 'pasajeros', 'vuelos'));
    }

    public function update(Request $request, Boleto $boleto)
    {
        $boleto->update($request->all());

        return redirect()->route('boletos.index');
    }

    public function destroy(Boleto $boleto)
    {
        $boleto->delete();

        return redirect()->route('boletos.index');
    }
}