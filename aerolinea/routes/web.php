<?php

use Illuminate\Support\Facades\Route;

// Importación de Modelos
use App\Models\Aeropuerto;
use App\Models\Vuelo;
use App\Models\Pasajero;
use App\Models\Reserva;
use App\Models\Boleto;

// Importación de Controladores
use App\Http\Controllers\AeropuertoController;
use App\Http\Controllers\RutaController;
use App\Http\Controllers\VueloController;
use App\Http\Controllers\PasajeroController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\BoletoController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| RUTAS PÚBLICAS (Dashboard con Contadores)
|--------------------------------------------------------------------------
*/

// Esta es la ruta principal. Mantenemos tus conteos para la vista welcome.
Route::get('/', function () {
    return view('welcome', [
        'totalAeropuertos' => Aeropuerto::count(),
        'totalVuelos'      => Vuelo::count(),
        'totalPasajeros'   => Pasajero::count(),
        'totalReservas'    => Reserva::count(),
        'totalBoletos'     => Boleto::count(),
        'reservas'         => \App\Models\Reserva::with(['pasajero', 'vuelo'])->get(),
    ]);
})->name('dashboard');

/*
|--------------------------------------------------------------------------
| RUTAS PROTEGIDAS (Requieren Login)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Rutas de Perfil (Generadas por Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    | ROL: CLIENTE / PASAJERO
    */
    Route::get('/mis-vuelos', [VueloController::class, 'index'])->name('vuelos.index');
    Route::get('/mis-boletos', [BoletoController::class, 'index'])->name('boletos.index');
    
    Route::get('/reservar', [ReservaController::class, 'create'])->name('reservas.create');
    Route::post('/reservar', [ReservaController::class, 'store'])->name('reservas.store');

    /*
    | ROL: EMPLEADO (ADMINISTRADOR)
    | Protegido por el Gate 'admin-access' definido en AppServiceProvider
    */
    Route::middleware(['can:admin-access'])->group(function () {
        
        Route::resource('aeropuertos', AeropuertoController::class);
        Route::resource('rutas', RutaController::class);
        
        // El empleado gestiona vuelos y pasajeros
        Route::resource('vuelos', VueloController::class)->except(['index']);
        Route::resource('pasajeros', PasajeroController::class);
        
        // Gestión de reservas y boletos
        Route::resource('reservas', ReservaController::class)->except(['create', 'store']);
        Route::resource('boletos', BoletoController::class)->except(['index']);
    });

});

// Carga las rutas de autenticación (login, register, etc.)
require __DIR__.'/auth.php';

Route::patch('/reservas/{id}/checkin', [ReservaController::class, 'checkIn'])->name('reservas.checkin');