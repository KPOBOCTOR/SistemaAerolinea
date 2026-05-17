<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reservas</title>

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

<div class="container mx-auto py-10 px-4">

    <!-- HEADER -->
    <div class="glass p-6 rounded-3xl shadow-2xl mb-6 flex justify-between items-center">

        <div>
            <h1 class="text-4xl font-bold">
                🎟️ Reservas
            </h1>
            <p class="text-slate-300">
                
            </p>
        </div>

        <a href="/"
           class="bg-slate-800 hover:bg-slate-700 px-5 py-3 rounded-xl transition">
            ⬅ Inicio
        </a>

    </div>

    <!-- BOTÓN NUEVO -->
    <div class="mb-6">

        <a href="{{ route('reservas.create') }}"
           class="bg-gradient-to-r from-emerald-500 to-teal-600 px-6 py-3 rounded-xl hover:scale-105 transition shadow-lg">
            ➕ Nueva Reserva
        </a>

    </div>

    <!-- TABLA -->
    <div class="glass rounded-3xl shadow-2xl overflow-hidden">

        <table class="w-full text-sm">

            <thead class="bg-gradient-to-r from-slate-800 to-slate-900 text-white">
                <tr>
                    <th class="p-4 text-left">👤 Pasajero</th>
                    <th class="p-4 text-left">✈️ Vuelo</th>
                    <th class="p-4 text-left">📅 Fecha Reserva</th>
                    <th class="p-4 text-left">📌 Estado</th>
                    <th class="p-4 text-center">⚙️ Acciones</th>
                </tr>
            </thead>

            <tbody>

                @foreach($reservas as $r)

                <tr class="border-b border-slate-700 hover:bg-slate-800 transition">

                    <td class="p-4">
                        👤 {{ $r->pasajero->nombre }} {{ $r->pasajero->apellido }}
                    </td>

                    <td class="p-4">
                        ✈️ Vuelo #{{ $r->vuelo->id }}
                    </td>

                    <td class="p-4 text-slate-300">
                        📅 {{ $r->fecha_reserva }}
                    </td>

                    <td class="p-4">
                        <span class="bg-emerald-500/20 text-emerald-300 px-3 py-1 rounded-xl">
                            {{ $r->estado }}
                        </span>
                    </td>

                    <td class="p-4">

                        <div class="flex justify-center gap-2">

                            <a href="{{ route('reservas.edit', $r) }}"
                               class="bg-yellow-400 hover:bg-yellow-500 text-black px-3 py-2 rounded-xl transition">
                                ✏️
                            </a>

                            <form action="{{ route('reservas.destroy', $r) }}" method="POST">

                                @csrf
                                @method('DELETE')

                                <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-xl transition">
                                    🗑️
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

</body>
</html>