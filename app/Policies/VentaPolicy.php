<?php

namespace App\Policies;

use App\Models\Usuario;
use App\Models\Venta;

class VentaPolicy
{
    /**
     * Determina si el usuario puede ver listado de ventas.
     */
    public function viewAny(Usuario $user): bool
    {
        return true;
    }

    /**
     * Determina si el usuario puede ver una venta.
     */
    public function view(Usuario $user, Venta $venta): bool
    {
        return $user->esAdministrador()
            || $user->esGerente()
            || $venta->cliente_id === $user->id
            || $venta->vendedor_id === $user->id;
    }

    /**
     * Determina si el usuario puede realizar una compra (crear venta).
     * Cliente puede comprar productos.
     */
    public function create(Usuario $user): bool
    {
        return $user->esCliente() || $user->esGerente() || $user->esAdministrador();
    }
}
