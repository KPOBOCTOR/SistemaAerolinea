<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Vuelo</title>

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

        select, input {
            outline: none;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center px-4 text-white">

<div class="glass w-full max-w-2xl p-10 rounded-3xl shadow-2xl">

    <!-- HEADER -->
    <h1 class="text-4xl font-bold text-center mb-2">
        ✈️ Crear Vuelo
    </h1>

    <p class="text-center text-slate-300 mb-8">
        
    </p>

    <form method="POST" action="{{ route('vuelos.store') }}">

        @csrf

        <!-- RUTA -->
        <div class="mb-5">

            <label class="block mb-2 font-semibold">
                🛫 Ruta
            </label>

            <select
                name="ruta_id"
                class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition hover:scale-[1.01]">

                @foreach($rutas as $r)

                    <option value="{{ $r->id }}">
                        ✈️ {{ $r->origen->ciudad }} → {{ $r->destino->ciudad }}
                    </option>

                @endforeach

            </select>

        </div>

        <!-- FECHA -->
        <div class="mb-5">

            <label class="block mb-2 font-semibold">
                📅 Fecha
            </label>

            <input
                type="date"
                name="fecha"
                class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition hover:scale-[1.01]">

        </div>

        <!-- HORA -->
        <div class="mb-8">

            <label class="block mb-2 font-semibold">
                ⏰ Hora
            </label>

            <input
                type="time"
                name="hora"
                class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition hover:scale-[1.01]">

        </div>

        <!-- BOTONES -->
        <div class="flex justify-between items-center">

            <a href="{{ route('vuelos.index') }}"
               class="bg-slate-700 hover:bg-slate-600 px-6 py-3 rounded-xl transition">
                ← Volver
            </a>

            <button type="submit"
                    class="bg-gradient-to-r from-emerald-500 to-teal-600 hover:scale-105 transition px-8 py-3 rounded-xl shadow-lg">
                 Guardar Vuelo
            </button>

        </div>

    </form>

</div>

</body>
</html>