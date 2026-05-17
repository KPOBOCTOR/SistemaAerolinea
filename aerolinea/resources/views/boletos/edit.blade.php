<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Boleto</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: linear-gradient(135deg, #0b3d2e, #0f2f5a);
        }

        .glass {
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.08);
        }

        input, select {
            outline: none;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center px-4 text-white">

<div class="glass w-full max-w-3xl rounded-3xl shadow-2xl p-8">

    <!-- HEADER -->
    <div class="text-center mb-8">
        <h1 class="text-4xl font-bold">
            ✏️ Editar Boleto
        </h1>
        <p class="text-slate-300 mt-2">
            
        </p>
    </div>

    <form action="{{ route('boletos.update', $boleto) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- PASAJERO -->
            <div>
                <label class="font-semibold text-slate-200">🎫 Pasajero</label>

                <select name="pasajero_id"
                        class="w-full mt-2 p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400">

                    @foreach($pasajeros as $p)
                        <option value="{{ $p->id }}"
                            {{ $boleto->pasajero_id == $p->id ? 'selected' : '' }}>
                            {{ $p->nombre }}
                        </option>
                    @endforeach

                </select>
            </div>

            <!-- VUELO -->
            <div>
                <label class="font-semibold text-slate-200">✈️ Vuelo</label>

                <select name="vuelo_id"
                        class="w-full mt-2 p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400">

                    @foreach($vuelos as $v)
                        <option value="{{ $v->id }}"
                            {{ $boleto->vuelo_id == $v->id ? 'selected' : '' }}>
                            Vuelo #{{ $v->id }}
                        </option>
                    @endforeach

                </select>
            </div>

            <!-- ASIENTO -->
            <div>
                <label class="font-semibold text-slate-200">💺 Asiento</label>

                <input type="text"
                       name="asiento"
                       value="{{ $boleto->asiento }}"
                       class="w-full mt-2 p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400">
            </div>

            <!-- PRECIO -->
            <div>
                <label class="font-semibold text-slate-200">💵 Precio</label>

                <input type="number"
                       step="0.01"
                       name="precio"
                       value="{{ $boleto->precio }}"
                       class="w-full mt-2 p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400">
            </div>

            <!-- FECHA -->
            <div class="md:col-span-2">
                <label class="font-semibold text-slate-200">📅 Fecha de Compra</label>

                <input type="date"
                       name="fecha_compra"
                       value="{{ $boleto->fecha_compra }}"
                       class="w-full mt-2 p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400">
            </div>

        </div>

        <!-- BOTONES -->
        <div class="flex justify-between mt-8">

            <a href="{{ route('boletos.index') }}"
               class="bg-slate-700 hover:bg-slate-600 text-white px-6 py-3 rounded-xl transition">
                ⬅ Volver
            </a>

            <button class="bg-gradient-to-r from-emerald-500 to-teal-600 hover:scale-105 transition text-white px-6 py-3 rounded-xl shadow">
                💾 Actualizar Boleto
            </button>

        </div>

    </form>

</div>

</body>
</html>