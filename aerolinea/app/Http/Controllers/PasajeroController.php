<?php

namespace App\Http\Controllers;

use App\Models\Pasajero;
use Illuminate\Http\Request;

class PasajeroController extends Controller
{
    public function index()
    {
        $pasajeros = Pasajero::all();

        return view('pasajeros.index', compact('pasajeros'));
    }

    public function create()
    {
        return view('pasajeros.create');
    }

    public function store(Request $request)
    {
        Pasajero::create($request->all());

        return redirect()->route('pasajeros.index');
    }

    public function edit(Pasajero $pasajero)
    {
        return view('pasajeros.edit', compact('pasajero'));
    }

    public function update(Request $request, Pasajero $pasajero)
    {
        $pasajero->update($request->all());

        return redirect()->route('pasajeros.index');
    }

    public function destroy(Pasajero $pasajero)
    {
        $pasajero->delete();

        return redirect()->route('pasajeros.index');
    }
}