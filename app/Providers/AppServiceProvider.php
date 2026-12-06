<?php

namespace App\Providers;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Venta;
use App\Policies\CategoriaPolicy;
use App\Policies\ProductoPolicy;
use App\Policies\UsuarioPolicy;
use App\Policies\VentaPolicy;
use Illuminate\Support\Facades\Gate;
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
        // Registro explícito de políticas de autorización
        Gate::policy(Usuario::class, UsuarioPolicy::class);
        Gate::policy(Producto::class, ProductoPolicy::class);
        Gate::policy(Categoria::class, CategoriaPolicy::class);
        Gate::policy(Venta::class, VentaPolicy::class);

        // Gates de autorización de apoyo
        Gate::define('administrar-usuarios', function (Usuario $user): bool {
            return $user->esAdministrador();
        });

        Gate::define('editar-cliente', function (Usuario $user, Usuario $target): bool {
            if ($user->esAdministrador()) {
                return true;
            }

            return $user->esGerente() && $target->esCliente();
        });

        Gate::define('comprar-producto', function (Usuario $user): bool {
            return $user->esCliente() || $user->esGerente() || $user->esAdministrador();
        });
    }
}
