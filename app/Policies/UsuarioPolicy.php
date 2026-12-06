<?php

namespace App\Policies;

use App\Models\Usuario;

class UsuarioPolicy
{
    /**
     * Determina si el usuario puede ver la lista de usuarios.
     * Permitido para Administrador y Gerente.
     */
    public function viewAny(Usuario $user): bool
    {
        return $user->esAdministrador() || $user->esGerente();
    }

    /**
     * Determina si el usuario puede ver un usuario específico.
     */
    public function view(Usuario $user, Usuario $model): bool
    {
        return $user->esAdministrador() || $user->esGerente() || $user->id === $model->id;
    }

    /**
     * Determina si el usuario puede crear usuarios.
     * Solo Administrador.
     */
    public function create(Usuario $user): bool
    {
        return $user->esAdministrador();
    }

    /**
     * Determina si el usuario puede editar otro usuario.
     * Reglas de acceso:
     * - Administrador: Editar usuarios
     * - Gerente: Editar clientes / No editar gerentes / No editar administradores
     */
    public function update(Usuario $user, Usuario $model): bool
    {
        if ($user->esAdministrador()) {
            return true;
        }

        if ($user->esGerente()) {
            // Gerente solo puede editar usuarios que sean clientes
            return $model->esCliente();
        }

        return $user->id === $model->id;
    }

    /**
     * Determina si el usuario puede eliminar un usuario.
     * Solo Administrador, y no puede eliminarse a sí mismo.
     */
    public function delete(Usuario $user, Usuario $model): bool
    {
        return $user->esAdministrador() && $user->id !== $model->id;
    }
}
