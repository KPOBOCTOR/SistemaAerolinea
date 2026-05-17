<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Rutas</title>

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

<body class="min-h-screen text-white">

<div class="container mx-auto mt-10 px-4">

    <div class="glass p-10 rounded-3xl shadow-2xl">

        <!-- TITULO -->
        <h1 class="text-5xl font-bold text-center mb-2">
            🛫 Rutas de Vuelo
        </h1>

        <p class="text-center text-slate-300 mb-8">
            
        </p>

        <!-- BOTÓN CREAR -->
        <div class="flex justify-between items-center mb-6">

            <a href="{{ route('rutas.create') }}"
               class="bg-gradient-to-r from-emerald-500 to-teal-600 hover:scale-105 transition text-white px-6 py-3 rounded-xl shadow-lg">
                + Nueva Ruta
            </a>

            <a href="/"
               class="bg-slate-700 hover:bg-slate-600 transition px-6 py-3 rounded-xl">
                ⬅ Inicio
            </a>

        </div>

        <!-- TABLA -->
        <div class="overflow-x-auto">

            <table class="w-full rounded-2xl overflow-hidden">

                <thead>
                    <tr class="bg-slate-900 text-white">
                        <th class="p-4 text-left">🛫 Origen</th>
                        <th class="p-4 text-left">🛬 Destino</th>
                        <th class="p-4 text-left">⏱️ Duración</th>
                        <th class="p-4 text-center">⚙️ Acciones</th>
                    </tr>
                </thead>

                <tbody class="bg-slate-800/60">

                    @foreach($rutas as $ruta)

                    <tr class="border-b border-slate-700 hover:bg-slate-700/40 transition">

                        <td class="p-4">
                            ✈️ {{ $ruta->origen->nombre }}
                        </td>

                        <td class="p-4">
                            🛬 {{ $ruta->destino->nombre }}
                        </td>

                        <td class="p-4 font-semibold text-emerald-400">
                            {{ $ruta->duracion }} min
                        </td>

                        <td class="p-4">

                            <div class="flex justify-center gap-2">

                                <a href="{{ route('rutas.edit', $ruta) }}"
                                   class="bg-yellow-500 hover:bg-yellow-600 px-4 py-2 rounded-xl text-black font-semibold transition">
                                    ✏️ Editar
                                </a>

                                <form action="{{ route('rutas.destroy', $ruta) }}" method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-xl text-white transition">
                                        🗑 Eliminar
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>