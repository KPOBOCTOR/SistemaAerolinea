<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Ruta</title>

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
        ✏️ Editar Ruta
    </h1>

    <p class="text-center text-slate-300 mb-8">
        
    </p>

    <form action="{{ route('rutas.update', $ruta) }}" method="POST" class="space-y-6">

        @csrf
        @method('PUT')

        <!-- ORIGEN -->
        <div>
            <label class="block mb-2 font-semibold">🛫 Aeropuerto Origen</label>

            <select name="origen_id"
                class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition">

                @foreach($aeropuertos as $a)
                    <option value="{{ $a->id }}"
                        {{ $ruta->origen_id == $a->id ? 'selected' : '' }}>
                        {{ $a->nombre }} - {{ $a->ciudad }}
                    </option>
                @endforeach

            </select>
        </div>

        <!-- DESTINO -->
        <div>
            <label class="block mb-2 font-semibold">🛬 Aeropuerto Destino</label>

            <select name="destino_id"
                class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition">

                @foreach($aeropuertos as $a)
                    <option value="{{ $a->id }}"
                        {{ $ruta->destino_id == $a->id ? 'selected' : '' }}>
                        {{ $a->nombre }} - {{ $a->ciudad }}
                    </option>
                @endforeach

            </select>
        </div>

        <!-- DURACIÓN -->
        <div>
            <label class="block mb-2 font-semibold">⏱️ Duración (minutos)</label>

            <input type="number"
                   name="duracion"
                   value="{{ $ruta->duracion }}"
                   class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition">
        </div>

        <!-- BOTONES -->
        <div class="flex gap-3">

            <a href="{{ route('rutas.index') }}"
               class="flex-1 text-center bg-slate-700 hover:bg-slate-600 transition py-3 rounded-xl">
                Volver
            </a>

            <button class="flex-1 bg-gradient-to-r from-emerald-500 to-teal-600 hover:scale-105 transition text-white py-3 rounded-xl shadow-lg">
                Actualizar Ruta
            </button>

        </div>

    </form>

</div>

</body>
</html>