<?php

namespace App\Policies;

use App\Models\Usuario;
use App\Models\Venta;

class VentaPolicy
{
    /**
     * Determina si el usuario puede ver el listado de ventas.
     */
    public function viewAny(Usuario $user): bool
    {
        return true;
    }

    /**
     * Determina si el usuario puede ver el detalle de una venta.
     * Administrador y Gerente pueden ver cualquiera.
     * Cliente solo puede ver sus propias ventas.
     * Vendedor puede ver ventas de sus productos.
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
     */
    public function create(Usuario $user): bool
    {
        return $user->esCliente() || $user->esGerente() || $user->esAdministrador();
    }

    /**
     * Determina si el usuario puede actualizar una venta.
     */
    public function update(Usuario $user, Venta $venta): bool
    {
        return $user->esAdministrador() || $user->esGerente();
    }

    /**
     * Determina si el usuario puede eliminar una venta.
     */
    public function delete(Usuario $user, Venta $venta): bool
    {
        return $user->esAdministrador();
    }

    /**
     * Regla específica Requisito 3:
     * Solo el dueño de la venta (cliente comprador) o el gerente (y admin) puede ver el ticket.
     */
    public function verTicket(Usuario $user, Venta $venta): bool
    {
        return $user->esAdministrador()
            || $user->esGerente()
            || $user->id === $venta->cliente_id
            || $user->id === $venta->vendedor_id;
    }

    /**
     * Regla específica Requisito 3:
     * Solo gerente puede validar venta.
     */
    public function validar(Usuario $user, Venta $venta): bool
    {
        return $user->esGerente() || $user->esAdministrador();
    }
}
