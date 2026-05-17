<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Reserva</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background: linear-gradient(135deg, #071a14, #0f2f5a); }
        .glass {
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.08);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-4 text-white">

<div class="glass w-full max-w-2xl p-10 rounded-3xl shadow-2xl">
    <h1 class="text-4xl font-bold text-center mb-2">🎟️ Nueva Reserva</h1>

    @if($errors->any())
        <div class="bg-red-500/20 border border-red-500 text-red-400 p-4 rounded-xl mb-6 text-sm">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>⚠️ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('reservas.store') }}" method="POST">
        @csrf

        <div class="grid md:grid-cols-2 gap-5">
            <div class="mb-5">
                <label class="block mb-2 font-semibold">👤 Pasajero</label>
                <select name="pasajero_id" required class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 outline-none">
                    @foreach($pasajeros as $p)
                        <option value="{{ $p->id }}">👤 {{ $p->nombre }} {{ $p->apellido }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-5">
                <label class="block mb-2 font-semibold">✈️ Vuelo</label>
                <select name="vuelo_id" required class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 outline-none">
                    @foreach($vuelos as $v)
                        <option value="{{ $v->id }}">🛫 Vuelo #{{ $v->numero_vuelo ?? $v->id }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-5">
            <div class="mb-5">
                <label class="block mb-2 font-semibold">📅 Fecha Reserva</label>
                <input type="date" name="fecha_reserva" required value="{{ date('Y-m-d') }}" class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 outline-none">
            </div>

            <div class="mb-5">
                <label class="block mb-2 font-semibold">💺 Número de Asiento</label>
                <input type="text" name="asiento" placeholder="Ej: 12A" required class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 outline-none">
            </div>
        </div>

        <div class="mb-8">
            <label class="block mb-2 font-semibold">📌 Estado Inicial</label>
            <select name="estado" class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 outline-none">
                <option value="pendiente">⏳ Pendiente (Requiere Check-in)</option>
                <option value="confirmado">✅ Confirmada</option>
                <option value="cancelada">❌ Cancelada</option>
            </select>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="flex-1 bg-gradient-to-r from-emerald-500 to-teal-600 hover:scale-105 transition text-white font-bold py-3 rounded-xl shadow-lg">
                Guardar Reserva
            </button>
            <a href="{{ route('reservas.index') }}" class="flex-1 text-center bg-slate-700 hover:bg-slate-600 transition py-3 rounded-xl">
                ❌ Cancelar
            </a>
        </div>
    </form>
</div>

</body>
</html>