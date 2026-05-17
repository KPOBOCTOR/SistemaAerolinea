<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Pasajero;
use App\Models\Vuelo;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    public function index()
    {
        $reservas = Reserva::with(['pasajero', 'vuelo'])->get();
        return view('reservas.index', compact('reservas'));
    }

    public function create()
    {
        $pasajeros = Pasajero::all();
        $vuelos = Vuelo::all();
        return view('reservas.create', compact('pasajeros', 'vuelos'));
    }

public function store(Request $request)
{
    // 1. Validación
    $request->validate([
        'pasajero_id' => 'required',
        'vuelo_id' => 'required',
        'asiento' => 'required',
        'fecha_reserva' => 'required|date',
    ]);

    // 2. EVITAR DUPLICIDAD
    $existe = Reserva::where('vuelo_id', $request->vuelo_id)
                    ->where('asiento', $request->asiento)
                    ->exists();

    if ($existe) {
        return back()->withInput()->withErrors(['asiento' => 'El asiento ya está ocupado.']);
    }

    // 3. Crear limpiando el estado (por si el select manda emojis)
    $data = $request->all();
    // Forzamos minúsculas para que el Check-in del Dashboard lo reconozca
    $data['estado'] = str_contains($request->estado, 'Pendiente') ? 'pendiente' : 'confirmado';

    Reserva::create($data);

    return redirect()->route('reservas.index')->with('success', '¡Reserva guardada!');
}

    // MÉTODO PARA EL CHECK-IN (Tu documento: "optimización del proceso de check-in")
    public function checkIn($id)
    {
        $reserva = Reserva::findOrFail($id);
        $reserva->update(['estado' => 'confirmado']); // Cambia el estado a confirmado

        return redirect()->route('reservas.index')->with('success', 'Check-in realizado correctamente.');
    }

    public function edit(Reserva $reserva)
    {
        $pasajeros = Pasajero::all();
        $vuelos = Vuelo::all();
        return view('reservas.edit', compact('reserva', 'pasajeros', 'vuelos'));
    }

    public function update(Request $request, Reserva $reserva)
    {
        $reserva->update($request->all());
        return redirect()->route('reservas.index');
    }

    public function destroy(Reserva $reserva)
    {
        $reserva->delete();
        return redirect()->route('reservas.index');
    }
}