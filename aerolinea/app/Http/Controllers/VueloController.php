<?php

namespace App\Http\Controllers;

use App\Models\Vuelo;
use App\Models\Ruta;
use Illuminate\Http\Request;

class VueloController extends Controller
{
    public function index()
    {
        $vuelos = Vuelo::with('ruta')->get();
        return view('vuelos.index', compact('vuelos'));
    }

    public function create()
    {
        $rutas = Ruta::all();
        return view('vuelos.create', compact('rutas'));
    }

    public function store(Request $request)
    {
        // Validamos solo lo necesario, sin el precio
        $request->validate([
            'ruta_id' => 'required',
            'fecha'    => 'required|date',
            'hora'     => 'required',
        ]);

        Vuelo::create($request->all());
        return redirect()->route('vuelos.index');
    }

    public function edit(Vuelo $vuelo)
    {
        $rutas = Ruta::all();
        return view('vuelos.edit', compact('vuelo', 'rutas'));
    }

    public function update(Request $request, Vuelo $vuelo)
    {
        $vuelo->update($request->all());
        return redirect()->route('vuelos.index');
    }

    public function destroy(Vuelo $vuelo)
    {
        $vuelo->delete();
        return redirect()->route('vuelos.index');
    }
}