<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Aeropuertos</title>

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
        <div class="text-center mb-8">

            <h1 class="text-5xl font-bold">
                ✈️ Aeropuertos
            </h1>

            <p class="text-slate-300 mt-2">
               
            </p>

        </div>

        <!-- BOTÓN NUEVO -->
        <div class="flex justify-end mb-6">

            <a href="{{ route('aeropuertos.create') }}"
               class="bg-gradient-to-r from-emerald-500 to-teal-600
                      hover:scale-105 transition px-6 py-3 rounded-xl shadow-lg">

                ➕ Nuevo Aeropuerto

            </a>

        </div>

        <!-- TABLA -->
        <div class="overflow-x-auto">

            <table class="w-full rounded-2xl overflow-hidden">

                <thead>
                    <tr class="bg-slate-900 text-white">
                        <th class="p-4 text-left">🏢 Nombre</th>
                        <th class="p-4 text-left">📍 Ciudad</th>
                        <th class="p-4 text-left">🌍 País</th>
                        <th class="p-4 text-left">✈️ IATA</th>
                        <th class="p-4 text-center">⚙️ Acciones</th>
                    </tr>
                </thead>

                <tbody class="bg-slate-800/60">

                    @foreach($aeropuertos as $a)

                    <tr class="border-b border-slate-700 hover:bg-slate-700/40 transition">

                        <td class="p-4">
                            🏢 {{ $a->nombre }}
                        </td>

                        <td class="p-4">
                            📍 {{ $a->ciudad }}
                        </td>

                        <td class="p-4">
                            🌍 {{ $a->pais }}
                        </td>

                        <td class="p-4 font-bold text-emerald-400">
                            {{ $a->codigo_iata }}
                        </td>

                        <td class="p-4">

                            <div class="flex justify-center gap-2">

                                <a href="{{ route('aeropuertos.edit', $a) }}"
                                   class="bg-yellow-500 hover:bg-yellow-600 text-black px-4 py-2 rounded-xl transition">
                                    ✏️ Editar
                                </a>

                                <form action="{{ route('aeropuertos.destroy', $a) }}" method="POST">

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

        <!-- VOLVER -->
        <div class="mt-6">

            <a href="/"
               class="bg-slate-700 hover:bg-slate-600 px-6 py-3 rounded-xl transition inline-block">

                ⬅ Volver al Inicio

            </a>

        </div>

    </div>

</div>

</body>
</html>