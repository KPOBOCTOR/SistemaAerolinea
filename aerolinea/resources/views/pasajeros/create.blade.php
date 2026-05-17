<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Pasajero</title>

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
        👤 Nuevo Pasajero
    </h1>

    <p class="text-center text-slate-300 mb-8">
        
    </p>

    <form action="{{ route('pasajeros.store') }}" method="POST">

        @csrf

        <!-- NOMBRE -->
        <div class="mb-4">
            <label class="block mb-2 font-semibold">👤 Nombre</label>

            <input type="text"
                   name="nombre"
                   class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition"
                   placeholder="Ej: Juan">
        </div>

        <!-- APELLIDO -->
        <div class="mb-4">
            <label class="block mb-2 font-semibold">👤 Apellido</label>

            <input type="text"
                   name="apellido"
                   class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition"
                   placeholder="Ej: Pérez">
        </div>

        <!-- PASAPORTE -->
        <div class="mb-4">
            <label class="block mb-2 font-semibold">🛂 Pasaporte</label>

            <input type="text"
                   name="pasaporte"
                   class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition"
                   placeholder="Ej: ES123456">
        </div>

        <!-- NACIONALIDAD -->
        <div class="mb-4">
            <label class="block mb-2 font-semibold">🌍 Nacionalidad</label>

            <input type="text"
                   name="nacionalidad"
                   class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition"
                   placeholder="Ej: Salvadoreño">
        </div>

        <!-- TELÉFONO -->
        <div class="mb-4">
            <label class="block mb-2 font-semibold">📱 Teléfono</label>

            <input type="text"
                   name="telefono"
                   class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition"
                   placeholder="Ej: 7000-0000">
        </div>

        <!-- CORREO -->
        <div class="mb-6">
            <label class="block mb-2 font-semibold">📧 Correo</label>

            <input type="email"
                   name="correo"
                   class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white focus:ring-2 focus:ring-emerald-400 transition"
                   placeholder="Ej: correo@gmail.com">
        </div>

        <!-- BOTONES -->
        <div class="flex gap-3">

            <button class="flex-1 bg-gradient-to-r from-emerald-500 to-teal-600 hover:scale-105 transition text-white py-3 rounded-xl shadow-lg">
                 Guardar Pasajero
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