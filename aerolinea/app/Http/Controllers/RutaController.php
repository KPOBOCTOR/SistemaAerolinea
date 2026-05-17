<?php

namespace App\Http\Controllers;

use App\Models\Ruta;
use App\Models\Aeropuerto;
use Illuminate\Http\Request;

class RutaController extends Controller
{
    public function index()
    {
        $rutas = Ruta::with(['origen', 'destino'])->get();

        return view('rutas.index', compact('rutas'));
    }

    public function create()
    {
        $aeropuertos = Aeropuerto::all();

        return view('rutas.create', compact('aeropuertos'));
    }

    public function store(Request $request)
    {
        Ruta::create($request->all());

        return redirect()->route('rutas.index');
    }

    public function edit(Ruta $ruta)
    {
        $aeropuertos = Aeropuerto::all();

        return view('rutas.edit', compact('ruta', 'aeropuertos'));
    }

    public function update(Request $request, Ruta $ruta)
    {
        $ruta->update($request->all());

        return redirect()->route('rutas.index');
    }

    public function destroy(Ruta $ruta)
    {
        $ruta->delete();

        return redirect()->route('rutas.index');
    }
}