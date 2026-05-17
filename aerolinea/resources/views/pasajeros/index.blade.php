<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pasajeros</title>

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
    <div class="glass p-6 rounded-3xl shadow-2xl mb-6 text-center">

        <h1 class="text-4xl font-bold">
            👤Lista de Pasajeros
        </h1>

        <p class="text-slate-300 mt-2">
           
        </p>

    </div>

    <!-- BOTONES -->
    <div class="flex justify-between mb-6">

        <a href="{{ route('pasajeros.create') }}"
           class="bg-gradient-to-r from-emerald-500 to-teal-600 px-5 py-3 rounded-xl hover:scale-105 transition shadow-lg">
            ➕ Nuevo Pasajero
        </a>

        <a href="/"
           class="bg-slate-800 px-5 py-3 rounded-xl hover:bg-slate-700 transition">
            ⬅ Volver al Inicio
        </a>

    </div>

    <!-- TABLA -->
    <div class="glass rounded-3xl shadow-2xl overflow-hidden">

        <table class="w-full text-sm">

            <thead class="bg-gradient-to-r from-slate-800 to-slate-900 text-white">
                <tr>
                    <th class="p-4 text-left">👤 Nombre</th>
                    <th class="p-4 text-left">👤 Apellido</th>
                    <th class="p-4 text-left">🛂 Pasaporte</th>
                    <th class="p-4 text-left">🌍 Nacionalidad</th>
                    <th class="p-4 text-left">📱 Teléfono</th>
                    <th class="p-4 text-left">📧 Correo</th>
                    <th class="p-4 text-center">⚙️ Acciones</th>
                </tr>
            </thead>

            <tbody>

                @foreach($pasajeros as $p)

                <tr class="border-b border-slate-700 hover:bg-slate-800 transition">

                    <td class="p-4 font-semibold">👤 {{ $p->nombre }}</td>
                    <td class="p-4">{{ $p->apellido }}</td>
                    <td class="p-4 text-emerald-300">{{ $p->pasaporte }}</td>
                    <td class="p-4">{{ $p->nacionalidad }}</td>
                    <td class="p-4">{{ $p->telefono }}</td>
                    <td class="p-4 text-slate-300">{{ $p->correo }}</td>

                    <td class="p-4">

                        <div class="flex justify-center gap-2">

                            <a href="{{ route('pasajeros.edit', $p) }}"
                               class="bg-yellow-400 hover:bg-yellow-500 text-black px-3 py-2 rounded-xl transition">
                                ✏️
                            </a>

                            <form action="{{ route('pasajeros.destroy', $p) }}" method="POST">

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