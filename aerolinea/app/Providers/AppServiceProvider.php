<?php

namespace App\Providers;

// 1. Las importaciones van aquí arriba, fuera de la clase
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 2. Aquí definimos la regla de seguridad (Gate)
        Gate::define('admin-access', function (User $user) {
            // Solo permite el paso si el campo 'role' en la base de datos es 'empleado'
            return $user->role === 'empleado';
        });
    }
}