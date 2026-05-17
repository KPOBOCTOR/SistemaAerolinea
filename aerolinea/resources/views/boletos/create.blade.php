<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Boleto</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: linear-gradient(135deg, #071a14, #0f2f5a);
        }

        .glass {
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.08);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center px-4 text-white">

<div class="glass w-full max-w-2xl p-10 rounded-3xl shadow-2xl">

    <!-- HEADER -->
    <h1 class="text-4xl font-bold text-center mb-2">
        🎫 Nuevo Boleto
    </h1>

    <p class="text-center text-slate-300 mb-8">
        
    </p>

    <form action="{{ route('boletos.store') }}" method="POST">

        @csrf

        <!-- PASAJERO -->
        <div class="mb-5">
            <label class="block mb-2 font-semibold">🎫 Pasajero</label>

            <select name="pasajero_id"
                class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition hover:scale-[1.01]">

                @foreach($pasajeros as $p)
                    <option value="{{ $p->id }}">👤 {{ $p->nombre }}</option>
                @endforeach

            </select>
        </div>

        <!-- VUELO -->
        <div class="mb-5">
            <label class="block mb-2 font-semibold">✈️ Vuelo</label>

            <select name="vuelo_id"
                class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition hover:scale-[1.01]">

                @foreach($vuelos as $v)
                    <option value="{{ $v->id }}">🛫 Vuelo #{{ $v->id }}</option>
                @endforeach

            </select>
        </div>

        <!-- ASIENTO -->
        <div class="mb-5">
            <label class="block mb-2 font-semibold">🪑 Asiento</label>

            <input type="text"
                   name="asiento"
                   placeholder="Ej: A12"
                   class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition hover:scale-[1.01]">
        </div>

        <!-- PRECIO -->
        <div class="mb-5">
            <label class="block mb-2 font-semibold">💰 Precio</label>

            <input type="number"
                   step="0.01"
                   name="precio"
                   placeholder="Ej: 120.00"
                   class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition hover:scale-[1.01]">
        </div>

        <!-- FECHA -->
        <div class="mb-6">
            <label class="block mb-2 font-semibold">📅 Fecha de Compra</label>

            <input type="date"
                   name="fecha_compra"
                   class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition hover:scale-[1.01]">
        </div>

        <!-- BOTÓN -->
        <button class="bg-gradient-to-r from-emerald-500 to-teal-600 hover:scale-105 transition text-white px-6 py-3 rounded-xl w-full shadow-lg">
            🚀 Guardar Boleto
        </button>

    </form>

</div>

</body>
</html>