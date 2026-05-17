<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Agregamos el rol y que por defecto sea 'cliente'
            // Se coloca después de la contraseña para mantener orden
            $table->string('role')->default('cliente')->after('password');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Si deshacemos la migración, eliminamos la columna
            $table->dropColumn('role');
        });
    }
};