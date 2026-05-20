<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate; // Las importaciones deben ir arriba de la clase
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Puedes dejarlo vacío por ahora
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Permite el acceso al dashboard a administradores y editores
        Gate::define('view-dashboard', function (User $user) {
            return $user->hasRole('admin') || $user->hasRole('editor');
        });

        // Permite editar posts a administradores y editores
        Gate::define('edit-post', function (User $user) {
            return $user->hasRole('admin') || $user->hasRole('editor');
        });

        // Solo el administrador puede eliminar posts
        Gate::define('delete-post', function (User $user) {
            return $user->hasRole('admin');
        });
    }
}