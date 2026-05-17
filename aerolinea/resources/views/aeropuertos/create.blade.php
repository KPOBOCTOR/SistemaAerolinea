<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Aeropuerto</title>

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

        input {
            outline: none;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center px-4 text-white">

<div class="glass w-full max-w-3xl rounded-3xl shadow-2xl overflow-hidden">

    <!-- HEADER -->
    <div class="bg-slate-900/60 p-6 text-center">
        <h2 class="text-4xl font-bold">
            ✈️ Nuevo Aeropuerto
        </h2>
        <p class="text-slate-300 mt-2">
            
        </p>
    </div>

    <!-- FORM -->
    <div class="p-10">

        <form action="{{ route('aeropuertos.store') }}" method="POST" class="space-y-6">

            @csrf

            <!-- FILA -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- NOMBRE -->
                <div>
                    <label class="block mb-2 font-semibold">🏢 Nombre</label>
                    <input type="text" name="nombre" placeholder="Ej: Aeropuerto Internacional"
                        class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white
                        focus:ring-2 focus:ring-emerald-400 transition hover:scale-[1.01]">
                </div>

                <!-- CIUDAD -->
                <div>
                    <label class="block mb-2 font-semibold">📍 Ciudad</label>
                    <input type="text" name="ciudad" placeholder="Ej: San Salvador"
                        class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white
                        focus:ring-2 focus:ring-emerald-400 transition hover:scale-[1.01]">
                </div>

                <!-- PAÍS -->
                <div>
                    <label class="block mb-2 font-semibold">🌍 País</label>
                    <input type="text" name="pais" placeholder="Ej: El Salvador"
                        class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white
                        focus:ring-2 focus:ring-emerald-400 transition hover:scale-[1.01]">
                </div>

                <!-- IATA -->
                <div>
                    <label class="block mb-2 font-semibold">✈️ Código IATA</label>
                    <input type="text" name="codigo_iata" placeholder="Ej: SAL"
                        class="w-full p-3 rounded-xl bg-slate-800 border border-slate-600 text-white
                        focus:ring-2 focus:ring-emerald-400 transition hover:scale-[1.01]">
                </div>

            </div>

            <!-- BOTONES -->
            <div class="flex justify-between pt-4">

                <a href="{{ route('aeropuertos.index') }}"
                   class="bg-slate-700 hover:bg-slate-600 px-6 py-3 rounded-xl transition">
                    ← Volver
                </a>

                <button type="submit"
                        class="bg-gradient-to-r from-emerald-500 to-teal-600
                        hover:scale-105 transition px-6 py-3 rounded-xl shadow-lg">
                    💾 Guardar Aeropuerto
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>