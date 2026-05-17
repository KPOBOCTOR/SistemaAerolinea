<?php

namespace App\Http\Controllers;

use App\Models\Aeropuerto;
use Illuminate\Http\Request;

class AeropuertoController extends Controller
{
    public function index()
    {
        $aeropuertos = Aeropuerto::all();
        return view('aeropuertos.index', compact('aeropuertos'));
    }

    public function create()
    {
        return view('aeropuertos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'ciudad' => 'required',
            'pais' => 'required',
            'codigo_iata' => 'required|unique:aeropuertos'
        ]);

        Aeropuerto::create($request->all());

        return redirect()->route('aeropuertos.index')
            ->with('success', 'Aeropuerto creado correctamente');
    }

    public function edit(Aeropuerto $aeropuerto)
    {
        return view('aeropuertos.edit', compact('aeropuerto'));
    }

    public function update(Request $request, Aeropuerto $aeropuerto)
    {
        $request->validate([
            'nombre' => 'required',
            'ciudad' => 'required',
            'pais' => 'required',
            'codigo_iata' => 'required'
        ]);

        $aeropuerto->update($request->all());

        return redirect()->route('aeropuertos.index')
            ->with('success', 'Aeropuerto actualizado');
    }

    public function destroy(Aeropuerto $aeropuerto)
    {
        $aeropuerto->delete();

        return redirect()->route('aeropuertos.index')
            ->with('success', 'Aeropuerto eliminado');
    }
}