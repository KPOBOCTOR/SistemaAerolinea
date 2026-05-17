<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Pasajero</title>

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
        ✏️👤 Editar Pasajero
    </h1>

    <p class="text-center text-slate-300 mb-8">
       
    </p>

    <form action="{{ route('pasajeros.update', $pasajero) }}" method="POST">

        @csrf
        @method('PUT')

        <!-- NOMBRE -->
        <div class="mb-4">
            <label class="block mb-2 font-semibold">👤 Nombre</label>

            <input type="text"
                   name="nombre"
                   value="{{ $pasajero->nombre }}"
                   class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition">
        </div>

        <!-- APELLIDO -->
        <div class="mb-4">
            <label class="block mb-2 font-semibold">👤 Apellido</label>

            <input type="text"
                   name="apellido"
                   value="{{ $pasajero->apellido }}"
                   class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition">
        </div>

        <!-- PASAPORTE -->
        <div class="mb-4">
            <label class="block mb-2 font-semibold">🛂 Pasaporte</label>

            <input type="text"
                   name="pasaporte"
                   value="{{ $pasajero->pasaporte }}"
                   class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition">
        </div>

        <!-- NACIONALIDAD -->
        <div class="mb-4">
            <label class="block mb-2 font-semibold">🌍 Nacionalidad</label>

            <input type="text"
                   name="nacionalidad"
                   value="{{ $pasajero->nacionalidad }}"
                   class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition">
        </div>

        <!-- TELÉFONO -->
        <div class="mb-4">
            <label class="block mb-2 font-semibold">📱 Teléfono</label>

            <input type="text"
                   name="telefono"
                   value="{{ $pasajero->telefono }}"
                   class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition">
        </div>

        <!-- CORREO -->
        <div class="mb-6">
            <label class="block mb-2 font-semibold">📧 Correo</label>

            <input type="email"
                   name="correo"
                   value="{{ $pasajero->correo }}"
                   class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition">
        </div>

        <!-- BOTONES -->
        <div class="flex gap-3">

            <button class="flex-1 bg-gradient-to-r from-emerald-500 to-teal-600 hover:scale-105 transition text-white py-3 rounded-xl shadow-lg">
                💾 Actualizar
            </button>

            <a href="{{ route('pasajeros.index') }}"
               class="flex-1 text-center bg-slate-700 hover:bg-slate-600 transition py-3 rounded-xl">
                ❌ Cancelar
            </a>

        </div>

    </form>

</div>

</body>
</html>