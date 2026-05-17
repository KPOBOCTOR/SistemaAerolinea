<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Vuelo</title>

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
    <div class="text-center mb-8">

        <h1 class="text-4xl font-bold">
            ✈️ Editar Vuelo
        </h1>

        <p class="text-slate-300 mt-2">
           
        </p>

    </div>

    <form method="POST" action="{{ route('vuelos.update', $vuelo) }}" class="space-y-6">

        @csrf
        @method('PUT')

        <!-- RUTA -->
        <div>
            <label class="block mb-2 font-semibold">🛫 Ruta</label>

            <select name="ruta_id"
                class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition">

                @foreach($rutas as $r)
                    <option value="{{ $r->id }}"
                        {{ $vuelo->ruta_id == $r->id ? 'selected' : '' }}>
                        {{ $r->origen->ciudad }} → {{ $r->destino->ciudad }}
                    </option>
                @endforeach

            </select>
        </div>

        <!-- FECHA -->
        <div>
            <label class="block mb-2 font-semibold">📅 Fecha</label>

            <input type="date"
                   name="fecha"
                   value="{{ $vuelo->fecha }}"
                   class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition">
        </div>

        <!-- HORA -->
        <div>
            <label class="block mb-2 font-semibold">⏰ Hora</label>

            <input type="time"
                   name="hora"
                   value="{{ $vuelo->hora }}"
                   class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition">
        </div>

        <!-- ESTADO -->
        <div>
            <label class="block mb-2 font-semibold">📌 Estado</label>

            <input type="text"
                   name="estado"
                   value="{{ $vuelo->estado }}"
                   placeholder="Activo"
                   class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition">
        </div>

        <!-- BOTONES -->
        <div class="flex gap-3 pt-2">

            <a href="{{ route('vuelos.index') }}"
               class="flex-1 text-center bg-slate-700 hover:bg-slate-600 transition py-3 rounded-xl">
                ← Volver
            </a>

            <button type="submit"
                class="flex-1 bg-gradient-to-r from-emerald-500 to-teal-600 hover:scale-105 transition text-white py-3 rounded-xl shadow-lg">
                Actualizar Vuelo
            </button>

        </div>

    </form>

</div>

</body>
</html>