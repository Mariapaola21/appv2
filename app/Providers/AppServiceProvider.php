<?php

namespace App\Providers;

use App\Models\Persona; // Importa tu modelo Persona
use Illuminate\Support\Facades\Gate; // Importa la fachada Gate
use Illuminate\Support\ServiceProvider;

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
        Gate::define('gestionar-eventos', function (Persona $persona) {
            // Esto usa el método que definiste en tu modelo Persona
            // Retorna TRUE solo si el rol de la persona es Administrador.
            return $persona->esAdministrador();
        });
    }
}
