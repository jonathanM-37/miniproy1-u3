<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUsuarioRequest;
use App\Http\Requests\UpdateUsuarioRequest;
use App\Models\Usuario;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    /**
     * Muestra la lista de usuarios.
     * Autorizado para Administrador y Gerente mediante UsuarioPolicy.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Usuario::class);

        $busqueda = $request->query('buscar');
        $filtroRol = $request->query('rol');

        $query = Usuario::query();

        if (! empty($busqueda)) {
            $query->where(function ($q) use ($busqueda) {
                $q->where('nombre', 'like', "%{$busqueda}%")
                    ->orWhere('apellidos', 'like', "%{$busqueda}%")
                    ->orWhere('correo', 'like', "%{$busqueda}%");
            });
        }

        if (! empty($filtroRol) && in_array($filtroRol, ['administrador', 'gerente', 'cliente'], true)) {
            $query->where('rol', $filtroRol);
        }

        $usuarios = $query->latest('id')->paginate(10)->withQueryString();

        $totales = [
            'total' => Usuario::count(),
            'administradores' => Usuario::where('rol', 'administrador')->count(),
            'gerentes' => Usuario::where('rol', 'gerente')->count(),
            'clientes' => Usuario::where('rol', 'cliente')->count(),
        ];

        return view('usuarios.index', compact('usuarios', 'busqueda', 'filtroRol', 'totales'));
    }

    /**
     * Muestra el formulario para crear un usuario.
     * Solo Administrador mediante UsuarioPolicy::create().
     */
    public function create(): View
    {
        $this->authorize('create', Usuario::class);

        $rolesDisponibles = [
            'administrador' => 'Administrador',
            'gerente' => 'Gerente',
            'cliente' => 'Cliente',
        ];

        return view('usuarios.create', compact('rolesDisponibles'));
    }

    /**
     * Almacena un usuario validado por StoreUsuarioRequest.
     * Solo Administrador mediante UsuarioPolicy::create().
     */
    public function store(StoreUsuarioRequest $request): RedirectResponse
    {
        $this->authorize('create', Usuario::class);

        $usuario = Usuario::create([
            'nombre' => $request->nombre,
            'apellidos' => $request->apellidos,
            'correo' => $request->correo,
            'clave' => Hash::make($request->clave),
            'rol' => $request->rol,
        ]);

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario "'.$usuario->nombre_completo.'" creado exitosamente con el rol de '.ucfirst($usuario->rol).'.');
    }

    /**
     * Muestra los detalles de un usuario.
     */
    public function show(Usuario $usuario): View
    {
        $this->authorize('view', $usuario);

        $usuario->load(['productos.categorias', 'ventasComoCliente', 'ventasComoVendedor']);

        return view('usuarios.show', compact('usuario'));
    }

    /**
     * Muestra el formulario de edición de usuario.
     * Autorización por UsuarioPolicy:
     * - Administrador: Puede editar cualquier usuario.
     * - Gerente: Solo puede editar clientes. Si intenta editar administradores o gerentes -> 403.
     */
    public function edit(Usuario $usuario): View
    {
        $this->authorize('update', $usuario);

        $rolesDisponibles = [
            'administrador' => 'Administrador',
            'gerente' => 'Gerente',
            'cliente' => 'Cliente',
        ];

        return view('usuarios.edit', compact('usuario', 'rolesDisponibles'));
    }

    /**
     * Actualiza el usuario con validación por UpdateUsuarioRequest.
     */
    public function update(UpdateUsuarioRequest $request, Usuario $usuario): RedirectResponse
    {
        $this->authorize('update', $usuario);

        $datos = [
            'nombre' => $request->nombre,
            'apellidos' => $request->apellidos,
            'correo' => $request->correo,
            'rol' => $request->rol,
        ];

        if ($request->filled('clave')) {
            $datos['clave'] = Hash::make($request->clave);
        }

        $usuario->update($datos);

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario "'.$usuario->nombre_completo.'" actualizado correctamente.');
    }

    /**
     * Elimina el usuario del sistema.
     * Solo Administrador mediante UsuarioPolicy::delete().
     */
    public function destroy(Usuario $usuario): RedirectResponse
    {
        $this->authorize('delete', $usuario);

        $nombre = $usuario->nombre_completo;
        $usuario->delete();

        return redirect()->route('usuarios.index')
            ->with('success', 'El usuario "'.$nombre.'" fue eliminado del sistema.');
    }
}
