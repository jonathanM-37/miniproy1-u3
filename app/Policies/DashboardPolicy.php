<?php

namespace App\Policies;

use App\Models\Usuario;

class DashboardPolicy
{
    /**
     * Regla obligatoria Requisito 3:
     * Solo administrador accede a estadísticas.
     */
    public function verEstadisticas(Usuario $user): bool
    {
        return $user->esAdministrador();
    }

    /**
     * Solo administrador puede ver el dashboard administrativo general.
     */
    public function verAdminDashboard(Usuario $user): bool
    {
        return $user->esAdministrador();
    }

    /**
     * Gerente y Administrador pueden ver el dashboard de operaciones de gerencia.
     */
    public function verGerenteDashboard(Usuario $user): bool
    {
        return $user->esGerente() || $user->esAdministrador();
    }

    /**
     * Clientes y usuarios autenticados pueden ver su dashboard personal.
     */
    public function verClienteDashboard(Usuario $user): bool
    {
        return true;
    }
}
