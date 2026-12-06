<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\Usuario;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Muestra el formulario de inicio de sesión manual.
     */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Procesa la autenticación manual usando Auth::attempt().
     * Utiliza LoginRequest para validación externa y registra bitácora en autenticacion.log.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = [
            'correo' => $request->correo,
            'password' => $request->clave,
        ];

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            // Registro de bitácora: Login incorrecto
            Log::channel('autenticacion')->warning('Login fallido', [
                'correo' => $request->correo,
                'ip' => $request->ip(),
            ]);

            throw ValidationException::withMessages([
                'correo' => 'Las credenciales ingresadas no coinciden con nuestros registros.',
            ]);
        }

        $request->session()->regenerate();

        /** @var Usuario $usuario */
        $usuario = Auth::user();

        // Registro de bitácora: Login correcto
        Log::channel('autenticacion')->info('Login exitoso', [
            'usuario_id' => $usuario->id,
            'correo' => $usuario->correo,
            'ip' => $request->ip(),
        ]);

        return $this->redirectBasedOnRole($usuario)
            ->with('status', '¡Bienvenido de nuevo, '.$usuario->nombre_completo.'!');
    }

    /**
     * Muestra el formulario de registro de clientes.
     */
    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.register');
    }

    /**
     * Procesa el registro de un nuevo cliente.
     */
    public function register(Request $request): RedirectResponse
    {
        // En caso de que se envíen los campos de registro de cliente
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'min:2', 'max:50'],
            'apellidos' => ['required', 'string', 'min:2', 'max:50'],
            'correo' => ['required', 'string', 'email', 'max:100', 'unique:usuarios,correo'],
            'clave' => ['required', 'string', 'min:3', 'confirmed'],
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'unique' => 'Este correo ya se encuentra registrado.',
            'confirmed' => 'La confirmación de la contraseña no coincide.',
        ]);

        $usuario = Usuario::create([
            'nombre' => $validated['nombre'],
            'apellidos' => $validated['apellidos'],
            'correo' => $validated['correo'],
            'clave' => Hash::make($validated['clave']),
            'rol' => 'cliente',
        ]);

        Auth::login($usuario);
        $request->session()->regenerate();

        Log::channel('autenticacion')->info('Usuario registrado y logueado', [
            'usuario_id' => $usuario->id,
            'correo' => $usuario->correo,
            'ip' => $request->ip(),
        ]);

        return redirect()->route('cliente.dashboard')
            ->with('success', '¡Registro exitoso! Bienvenido a TiendaOnline, '.$usuario->nombre_completo.'.');
    }

    /**
     * Cierra la sesión activa del usuario.
     */
    public function logout(Request $request): RedirectResponse
    {
        /** @var Usuario|null $usuario */
        $usuario = Auth::user();

        // Registro de bitácora: Logout
        Log::channel('autenticacion')->info('Logout exitoso', [
            'usuario_id' => $usuario?->id,
            'correo' => $usuario?->correo,
            'ip' => $request->ip(),
        ]);

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('info', 'Has cerrado sesión correctamente. ¡Hasta pronto!');
    }

    /**
     * Redirige al usuario al dashboard según su rol.
     */
    public function redirectBasedOnRole(Usuario $usuario): RedirectResponse
    {
        return match (strtolower($usuario->rol)) {
            'administrador' => redirect()->route('admin.dashboard'),
            'gerente' => redirect()->route('gerente.dashboard'),
            default => redirect()->route('cliente.dashboard'),
        };
    }
}
