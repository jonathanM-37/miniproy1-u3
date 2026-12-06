<?php

namespace App\Policies;

use App\Models\Producto;
use App\Models\Usuario;

class ProductoPolicy
{
    /**
     * Determina si cualquier usuario (o visitante) puede listar productos.
     */
    public function viewAny(?Usuario $user): bool
    {
        return true;
    }

    /**
     * Determina si se puede ver el detalle de un producto.
     */
    public function view(?Usuario $user, Producto $producto): bool
    {
        return true;
    }

    /**
     * Determina si el usuario puede crear productos.
     * Solo Administradores y Gerentes pueden publicar productos.
     */
    public function create(Usuario $user): bool
    {
        return $user->esAdministrador() || $user->esGerente();
    }

    /**
     * Determina si el usuario puede editar un producto.
     * Administradores y Gerentes vendedores pueden editar.
     * Clientes NO tienen permiso (acceso denegado 403).
     */
    public function update(Usuario $user, Producto $producto): bool
    {
        if ($user->esAdministrador()) {
            return true;
        }

        if ($user->esGerente()) {
            return $producto->usuario_id === $user->id || $user->esGerente();
        }

        // Cliente no tiene permiso de edición
        return false;
    }

    /**
     * Determina si el usuario puede eliminar un producto.
     */
    public function delete(Usuario $user, Producto $producto): bool
    {
        if ($user->esAdministrador()) {
            return true;
        }

        if ($user->esGerente()) {
            return $producto->usuario_id === $user->id;
        }

        return false;
    }
}
