<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vuelos', function (Blueprint $table) {
            $table->id();

            // Relación con rutas
            $table->foreignId('ruta_id')
                ->constrained('rutas')
                ->onDelete('cascade');

            $table->date('fecha');
            $table->time('hora');

            $table->decimal('precio', 8, 2);

            $table->string('estado')->default('programado');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vuelos');
    }
};