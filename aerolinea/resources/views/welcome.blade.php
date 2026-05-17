<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>АЭРОФЛОТ</title>

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
body{
    background: radial-gradient(circle at top, #071a14, #0f2f5a, #020617);
    overflow-x:hidden;
}

/* GLASS */
.glass{
    background: rgba(15,23,42,0.55);
    backdrop-filter: blur(18px);
    border: 1px solid rgba(255,255,255,0.06);
}

/* FLOAT LIGHTS */
.float{
    position:absolute;
    width:300px;
    height:300px;
    border-radius:50%;
    filter:blur(90px);
    opacity:.15;
    animation:move 12s infinite ease-in-out;
}

@keyframes move{
    0%,100%{transform:translate(0,0);}
    50%{transform:translate(60px,-40px);}
}

/* CARD */
.card{
    transition:.4s;
    position:relative;
}

.card:hover{
    transform:translateY(-10px) scale(1.03);
}

/* BUTTON FIX */
.btn{
    transition:.3s;
}

.btn:hover{
    transform:scale(1.05);
    box-shadow:0 10px 30px rgba(0,0,0,0.4);
}
</style>
</head>

<body class="text-white">

<div class="float bg-emerald-500 top-10 left-10"></div>
<div class="float bg-blue-600 bottom-10 right-10"></div>

<nav class="bg-slate-900/70 backdrop-blur-md sticky top-0 z-50">
<div class="container mx-auto flex justify-between px-8 py-4">

<h1 class="text-2xl font-black flex gap-2 items-center">
✈️ <span class="text-emerald-400">АЭРОФЛОТ</span>
</h1>

<div class="hidden md:flex gap-2 text-sm items-center">

<a href="{{ url('/') }}" class="px-3 py-2 bg-slate-800 rounded-lg">Inicio</a>

@auth
    <a href="{{ route('aeropuertos.index') }}" class="px-3 py-2 rounded-lg hover:bg-blue-600">Aeropuertos</a>
    <a href="{{ route('rutas.index') }}" class="px-3 py-2 rounded-lg hover:bg-emerald-600">Rutas</a>
    <a href="{{ route('vuelos.index') }}" class="px-3 py-2 rounded-lg hover:bg-yellow-500">Vuelos</a>
    <a href="{{ route('pasajeros.index') }}" class="px-3 py-2 rounded-lg hover:bg-purple-600">Pasajeros</a>
    <a href="{{ route('reservas.index') }}" class="px-3 py-2 rounded-lg hover:bg-red-600">Reservas</a>
    <a href="{{ route('boletos.index') }}" class="px-3 py-2 rounded-lg hover:bg-indigo-600">Boletos</a>

    <form method="POST" action="{{ route('logout') }}" class="inline">
        @csrf
        <button type="submit" class="px-3 py-2 bg-red-900/30 text-red-400 rounded-lg hover:bg-red-600 hover:text-white transition">
            Cerrar Sesión
        </button>
    </form>
@else
    <a href="{{ route('login') }}" class="px-4 py-2 border border-emerald-500 text-emerald-400 rounded-lg hover:bg-emerald-500 hover:text-white transition">
        Ingresar
    </a>

    <a href="{{ route('register') }}" class="px-4 py-2 bg-emerald-600 rounded-lg hover:bg-emerald-500 transition">
        Registrarse
    </a>
@endauth

</div>

</div>
</nav>

<header class="text-center py-24">
<h2 class="text-6xl font-black">
Sistema de Gestión <span class="text-emerald-400">Aérea</span>
</h2>

<p class="text-slate-300 mt-4">
    Bienvenido al panel central de operaciones.
</p>
</header>

<main class="container mx-auto px-6">

<div class="grid md:grid-cols-5 gap-6 mb-16">

<div class="glass card p-6 rounded-3xl border-b-4 border-blue-500">
<p class="text-3xl">🌎</p>
<p class="text-3xl font-bold">{{ $totalAeropuertos }}</p>
<p class="text-slate-400">Aeropuertos</p>
</div>

<div class="glass card p-6 rounded-3xl border-b-4 border-yellow-500">
<p class="text-3xl">✈️</p>
<p class="text-3xl font-bold">{{ $totalVuelos }}</p>
<p class="text-slate-400">Vuelos</p>
</div>

<div class="glass card p-6 rounded-3xl border-b-4 border-purple-500">
<p class="text-3xl">👤</p>
<p class="text-3xl font-bold">{{ $totalPasajeros }}</p>
<p class="text-slate-400">Pasajeros</p>
</div>

<div class="glass card p-6 rounded-3xl border-b-4 border-red-500">
<p class="text-3xl">🎫</p>
<p class="text-3xl font-bold">{{ $totalReservas }}</p>
<p class="text-slate-400">Reservas</p>
</div>

<div class="glass card p-6 rounded-3xl border-b-4 border-indigo-500">
<p class="text-3xl">🎟️</p>
<p class="text-3xl font-bold">{{ $totalBoletos }}</p>
<p class="text-slate-400">Boletos</p>
</div>

</div>

<div class="grid md:grid-cols-3 gap-8 mb-16">

@foreach([
['🌎','Aeropuertos','blue','aeropuertos.index'],
['🛫','Rutas','emerald','rutas.index'],
['✈️','Vuelos','yellow','vuelos.index'],
['👤','Pasajeros','purple','pasajeros.index'],
['🎫','Reservas','red','reservas.index'],
['🎟️','Boletos','indigo','boletos.index']
] as $m)

<div class="glass card p-8 rounded-3xl">

<div class="text-5xl mb-4">{{ $m[0] }}</div>

<h3 class="text-2xl font-bold mb-2">{{ $m[1] }}</h3>

<p class="text-slate-400 mb-6"></p>

@auth
    @if($m[2] == 'blue')
    <a href="{{ route($m[3]) }}" class="btn block text-center bg-slate-900 hover:bg-blue-600 py-3 rounded-xl"> Administrar → </a>
    @endif

    @if($m[2] == 'emerald')
    <a href="{{ route($m[3]) }}" class="btn block text-center bg-slate-900 hover:bg-emerald-600 py-3 rounded-xl"> Administrar → </a>
    @endif

    @if($m[2] == 'yellow')
    <a href="{{ route($m[3]) }}" class="btn block text-center bg-slate-900 hover:bg-yellow-500 py-3 rounded-xl"> Administrar → </a>
    @endif

    @if($m[2] == 'purple')
    <a href="{{ route($m[3]) }}" class="btn block text-center bg-slate-900 hover:bg-purple-600 py-3 rounded-xl"> Administrar → </a>
    @endif

    @if($m[2] == 'red')
    <a href="{{ route($m[3]) }}" class="btn block text-center bg-slate-900 hover:bg-red-600 py-3 rounded-xl"> Administrar → </a>
    @endif

    @if($m[2] == 'indigo')
    <a href="{{ route($m[3]) }}" class="btn block text-center bg-slate-900 hover:bg-indigo-600 py-3 rounded-xl"> Administrar → </a>
    @endif
@else
    <a href="{{ route('login') }}" class="btn block text-center bg-slate-800 text-slate-400 py-3 rounded-xl"> Inicie sesión para gestionar </a>
@endauth

</div>

@endforeach

</div>

<div class="glass p-8 rounded-3xl border-t border-emerald-500/30">

    <h2 class="text-2xl font-bold mb-6 flex items-center gap-2">
        ✅ <span class="text-emerald-400 text-3xl font-black">Control de Check-in</span>
    </h2>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-700 text-slate-400 text-sm">
                    <th class="py-3 px-4">Pasajero</th>
                    <th class="py-3 px-4">Vuelo</th>
                    <th class="py-3 px-4">Asiento</th>
                    <th class="py-3 px-4">Estado</th>
                    <th class="py-3 px-4 text-center">Acción</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reservas as $reserva)
                <tr class="border-b border-slate-800/50 hover:bg-white/5 transition">
                    <td class="py-4 px-4 font-semibold">{{ $reserva->pasajero->nombre }}</td>
                    <td class="py-4 px-4 text-slate-300">{{ $reserva->vuelo->numero_vuelo }}</td>
                    <td class="py-4 px-4 font-mono text-emerald-400 font-bold">{{ $reserva->asiento }}</td>
                    <td class="py-4 px-4">
                        @if($reserva->estado == 'confirmado')
                            <span class="bg-emerald-500/20 text-emerald-400 px-3 py-1 rounded-full text-[10px] uppercase font-black border border-emerald-500/30">Abordado</span>
                        @else
                            <span class="bg-yellow-500/20 text-yellow-400 px-3 py-1 rounded-full text-[10px] uppercase font-black border border-yellow-500/30">Pendiente</span>
                        @endif
                    </td>
                    <td class="py-4 px-4 text-center">
                        @if($reserva->estado == 'pendiente')
                            <form action="{{ route('reservas.checkin', $reserva->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn bg-emerald-600 hover:bg-emerald-500 text-white text-[10px] font-bold px-4 py-2 rounded-xl uppercase tracking-wider">
                                    Confirmar
                                </button>
                            </form>
                        @else
                            <span class="text-emerald-400 text-sm font-bold animate__animated animate__pulse animate__infinite">✅ LISTO</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

</main>

<footer class="text-center py-12 text-slate-500 mt-20">
© 2026 <span class="text-white font-bold">АЭРОФЛОТ</span>
</footer>

</body>
</html>