<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boletos', function (Blueprint $table) {

            $table->id();

            $table->foreignId('pasajero_id')
                ->constrained('pasajeros')
                ->onDelete('cascade');

            $table->foreignId('vuelo_id')
                ->constrained('vuelos')
                ->onDelete('cascade');

            $table->string('asiento');

            $table->decimal('precio', 8, 2);

            $table->date('fecha_compra');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boletos');
    }
};