<?php

namespace App\Policies;

use App\Models\Categoria;
use App\Models\Usuario;

class CategoriaPolicy
{
    public function viewAny(?Usuario $user): bool
    {
        return true;
    }

    public function view(?Usuario $user, Categoria $categoria): bool
    {
        return true;
    }

    public function create(Usuario $user): bool
    {
        return $user->esAdministrador() || $user->esGerente();
    }

    public function update(Usuario $user, Categoria $categoria): bool
    {
        return $user->esAdministrador() || $user->esGerente();
    }

    public function delete(Usuario $user, Categoria $categoria): bool
    {
        return $user->esAdministrador();
    }
}
