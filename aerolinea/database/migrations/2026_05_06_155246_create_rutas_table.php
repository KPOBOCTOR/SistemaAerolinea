<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rutas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('origen_id')
                ->constrained('aeropuertos')
                ->onDelete('cascade');

            $table->foreignId('destino_id')
                ->constrained('aeropuertos')
                ->onDelete('cascade');

            $table->integer('duracion'); // minutos

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rutas');
    }
};