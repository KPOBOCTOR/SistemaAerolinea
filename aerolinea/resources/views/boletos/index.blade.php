<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Boletos</title>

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
    <div class="glass p-6 rounded-3xl shadow-2xl mb-6">

        <h1 class="text-4xl font-bold text-center">
            ✈️ Sistema de Boletos
        </h1>

        <p class="text-center text-slate-300 mt-2">
           
        </p>

    </div>

    <!-- STATS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

        <div class="glass p-5 rounded-2xl shadow">
            <p class="text-slate-300">Total Boletos</p>
            <h2 class="text-2xl font-bold text-white">🎫 {{ count($boletos) }}</h2>
        </div>

        <div class="glass p-5 rounded-2xl shadow">
            <p class="text-slate-300">Ingresos</p>
            <h2 class="text-2xl font-bold text-emerald-400">$ {{ $boletos->sum('precio') }}</h2>
        </div>

        <div class="glass p-5 rounded-2xl shadow">
            <p class="text-slate-300">Estado</p>
            <h2 class="text-2xl font-bold text-blue-400">Activo</h2>
        </div>

    </div>

    <!-- BOTONES -->
    <div class="flex justify-between mb-6">

        <a href="/"
           class="bg-slate-800 hover:bg-slate-700 text-white px-5 py-3 rounded-xl transition">
            ⬅ Inicio
        </a>

        <a href="{{ route('boletos.create') }}"
           class="bg-gradient-to-r from-emerald-500 to-teal-600 text-white px-5 py-3 rounded-xl shadow hover:scale-105 transition">
            + Nuevo Boleto
        </a>

    </div>

    <!-- TABLA -->
    <div class="glass rounded-3xl shadow-2xl overflow-hidden">

        <table class="w-full">

            <thead class="bg-gradient-to-r from-slate-900 to-slate-800 text-white">
                <tr>
                    <th class="p-4 text-left">Pasajero</th>
                    <th class="p-4 text-left">Vuelo</th>
                    <th class="p-4 text-left">Asiento</th>
                    <th class="p-4 text-left">Precio</th>
                    <th class="p-4 text-left">Fecha</th>
                    <th class="p-4 text-center">Acciones</th>
                </tr>
            </thead>

            <tbody>

                @foreach($boletos as $b)

                <tr class="border-b border-slate-700 hover:bg-emerald-900/20 transition">

                    <td class="p-4 font-semibold">
                        🎫 {{ $b->pasajero->nombre }}
                    </td>

                    <td class="p-4">
                        ✈️ Vuelo #{{ $b->vuelo->id }}
                    </td>

                    <td class="p-4">
                        💺 {{ $b->asiento }}
                    </td>

                    <td class="p-4 font-bold text-emerald-400">
                        ${{ $b->precio }}
                    </td>

                    <td class="p-4 text-slate-300">
                        {{ $b->fecha_compra }}
                    </td>

                    <td class="p-4">

                        <div class="flex justify-center gap-2">

                            <a href="{{ route('boletos.edit', $b) }}"
                               class="bg-yellow-400 hover:bg-yellow-500 px-4 py-2 rounded-xl font-semibold text-black transition">
                                ✏
                            </a>

                            <form action="{{ route('boletos.destroy', $b) }}" method="POST">

                                @csrf
                                @method('DELETE')

                                <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl transition">
                                    🗑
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