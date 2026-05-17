<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Reserva</title>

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
        ✏️🎟️ Editar Reserva
    </h1>

    <p class="text-center text-slate-300 mb-8">
      
    </p>

    <form action="{{ route('reservas.update', $reserva) }}" method="POST">

        @csrf
        @method('PUT')

        <!-- PASAJERO -->
        <div class="mb-5">
            <label class="block mb-2 font-semibold">👤 Pasajero</label>

            <select name="pasajero_id"
                class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition">

                @foreach($pasajeros as $p)

                    <option value="{{ $p->id }}"
                        {{ $reserva->pasajero_id == $p->id ? 'selected' : '' }}>

                        👤 {{ $p->nombre }} {{ $p->apellido }}

                    </option>

                @endforeach

            </select>
        </div>

        <!-- VUELO -->
        <div class="mb-5">
            <label class="block mb-2 font-semibold">✈️ Vuelo</label>

            <select name="vuelo_id"
                class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition">

                @foreach($vuelos as $v)

                    <option value="{{ $v->id }}"
                        {{ $reserva->vuelo_id == $v->id ? 'selected' : '' }}>

                        🛫 Vuelo #{{ $v->id }}

                    </option>

                @endforeach

            </select>
        </div>

        <!-- FECHA -->
        <div class="mb-5">
            <label class="block mb-2 font-semibold">📅 Fecha Reserva</label>

            <input type="date"
                   name="fecha_reserva"
                   value="{{ $reserva->fecha_reserva }}"
                   class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition">
        </div>

        <!-- ESTADO -->
        <div class="mb-6">
            <label class="block mb-2 font-semibold">📌 Estado</label>

            <select name="estado"
                class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition">

                <option {{ $reserva->estado == 'Confirmada' ? 'selected' : '' }}>
                    ✅ Confirmada
                </option>

                <option {{ $reserva->estado == 'Pendiente' ? 'selected' : '' }}>
                    ⏳ Pendiente
                </option>

                <option {{ $reserva->estado == 'Cancelada' ? 'selected' : '' }}>
                    ❌ Cancelada
                </option>

            </select>
        </div>

        <!-- BOTONES -->
        <div class="flex gap-3">

            <button class="flex-1 bg-gradient-to-r from-emerald-500 to-teal-600 hover:scale-105 transition text-white py-3 rounded-xl shadow-lg">
                 Actualizar Reserva
            </button>

            <a href="{{ route('reservas.index') }}"
               class="flex-1 text-center bg-slate-700 hover:bg-slate-600 transition py-3 rounded-xl">
                ❌ Cancelar
            </a>

        </div>

    </form>

</div>

</body>
</html>