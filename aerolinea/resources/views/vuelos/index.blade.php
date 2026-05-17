<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Vuelos</title>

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

        <!-- HEADER -->
        <h1 class="text-5xl font-bold text-center mb-2">
            ✈️ Vuelos Disponibles
        </h1>

        <p class="text-center text-slate-300 mb-8">
           
        </p>

        <!-- BOTONES -->
        <div class="flex justify-between mb-6">

            <a href="{{ route('vuelos.create') }}"
               class="bg-gradient-to-r from-emerald-500 to-teal-600 hover:scale-105 transition px-6 py-3 rounded-xl shadow-lg">
                + Nuevo Vuelo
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
                        <th class="p-4 text-left">🛫 Ruta</th>
                        <th class="p-4 text-left">📅 Fecha</th>
                        <th class="p-4 text-left">⏰ Hora</th>
                        <th class="p-4 text-left">📌 Estado</th>
                        <th class="p-4 text-center">⚙️ Acciones</th>
                    </tr>
                </thead>

                <tbody class="bg-slate-800/60">

                    @foreach($vuelos as $v)

                    <tr class="border-b border-slate-700 hover:bg-slate-700/40 transition">

                        <td class="p-4">
                            ✈️ Ruta #{{ $v->ruta_id }}
                        </td>

                        <td class="p-4">
                            {{ $v->fecha }}
                        </td>

                        <td class="p-4">
                            {{ $v->hora }}
                        </td>

                        <td class="p-4">
                            <span class="px-3 py-1 rounded-xl bg-blue-500/20 text-blue-300">
                                {{ $v->estado }}
                            </span>
                        </td>

                        <td class="p-4">

                            <div class="flex justify-center gap-2">

                                <a href="{{ route('vuelos.edit', $v) }}"
                                   class="bg-yellow-500 hover:bg-yellow-600 text-black px-4 py-2 rounded-xl font-semibold transition">
                                    ✏️ Editar
                                </a>

                                <form action="{{ route('vuelos.destroy', $v) }}" method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl transition">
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