<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\VerificarCodigo2FARequest;
use App\Models\Usuario;
use App\Services\TwoFactorService;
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
     * Procesa la primera fase de autenticación manual:
     * 1. Valida credenciales (correo y contraseña/clave).
     * 2. Si son correctas: NO inicia sesión inmediatamente.
     * 3. Registra bitácora: "Login correcto (fase 1)".
     * 4. Genera código OTP de 6 dígitos numéricos con expiración de 5 minutos.
     * 5. Almacena código en tabla 'codigos_verificacion'.
     * 6. Envía el código mediante Mailable por correo electrónico.
     * 7. Redirige al formulario de ingreso de código 2FA.
     */
    public function login(LoginRequest $request, TwoFactorService $twoFactorService): RedirectResponse
    {
        $identificador = trim((string) $request->correo);

        $usuario = Usuario::where('correo', $identificador)
            ->when(! str_contains($identificador, '@'), function ($query) use ($identificador) {
                $query->orWhere(function ($q) use ($identificador) {
                    $q->whereRaw('LOWER(nombre) = ?', [strtolower($identificador)])
                        ->where('rol', 'administrador');
                });
            })
            ->first();

        if (! $usuario || ! Hash::check($request->clave, $usuario->clave)) {
            // Bitácora obligatoria: Login incorrecto
            Log::channel('autenticacion')->warning('Login fallido', [
                'correo' => $request->correo,
                'ip' => $request->ip(),
            ]);

            throw ValidationException::withMessages([
                'correo' => 'Las credenciales ingresadas no coinciden con nuestros registros.',
            ]);
        }

        // Bitácora obligatoria: Login correcto (fase 1)
        Log::channel('autenticacion')->info('Login correcto (fase 1)', [
            'usuario_id' => $usuario->id,
            'correo' => $usuario->correo,
            'ip' => $request->ip(),
        ]);

        // Generar código 2FA y enviarlo por correo
        $twoFactorService->generarYEnviarCodigo($usuario, $request);

        // Almacenar el ID temporal en sesión para validar el segundo factor
        session([
            '2fa_usuario_id' => $usuario->id,
            '2fa_remember' => $request->boolean('remember'),
        ]);

        return redirect()->route('2fa.show')
            ->with('status', 'Hemos enviado un código de verificación a tu correo electrónico.');
    }

    /**
     * Muestra la vista para ingresar el código de verificación 2FA.
     */
    public function show2FA(): View|RedirectResponse
    {
        $usuarioId = session('2fa_usuario_id');

        if (! $usuarioId) {
            return redirect()->route('login')
                ->withErrors(['correo' => 'Por favor, ingresa tus credenciales primero.']);
        }

        $usuario = Usuario::find($usuarioId);

        if (! $usuario) {
            session()->forget(['2fa_usuario_id', '2fa_remember']);
            return redirect()->route('login');
        }

        // Ocultar parcialmente el correo para privacidad (ej. j***z@dominio.com)
        $partes = explode('@', $usuario->correo);
        $nombreUsuario = $partes[0];
        $dominio = $partes[1] ?? '';
        $longitud = strlen($nombreUsuario);

        $correoOculto = $longitud > 2
            ? substr($nombreUsuario, 0, 1) . str_repeat('*', $longitud - 2) . substr($nombreUsuario, -1) . '@' . $dominio
            : $usuario->correo;

        return view('auth.verificar-2fa', compact('usuario', 'correoOculto'));
    }

    /**
     * Valida el código OTP ingresado en el segundo factor:
     * - Si es incorrecto: Deniega acceso y registra log.
     * - Si expiró (> 5 min): Deniega acceso y registra log.
     * - Si es correcto: Inicia sesión, regenera sesión y redirige al dashboard por rol.
     */
    public function verify2FA(VerificarCodigo2FARequest $request, TwoFactorService $twoFactorService): RedirectResponse
    {
        $usuarioId = session('2fa_usuario_id');

        if (! $usuarioId) {
            return redirect()->route('login')
                ->withErrors(['correo' => 'Tu sesión de verificación ha expirado. Inicia sesión nuevamente.']);
        }

        $usuario = Usuario::find($usuarioId);

        if (! $usuario) {
            session()->forget(['2fa_usuario_id', '2fa_remember']);
            return redirect()->route('login');
        }

        // Validar código mediante el servicio de 2FA
        $resultado = $twoFactorService->validarCodigo($usuario, $request->codigo, $request);

        if (! $resultado['valido']) {
            return back()->withErrors(['codigo' => $resultado['mensaje']]);
        }

        // Iniciar sesión正式
        $remember = session('2fa_remember', false);
        Auth::login($usuario, $remember);

        $request->session()->regenerate();
        session()->forget(['2fa_usuario_id', '2fa_remember']);

        // Bitácora obligatoria: Login exitoso completado
        Log::channel('autenticacion')->info('Login exitoso', [
            'usuario_id' => $usuario->id,
            'correo' => $usuario->correo,
            'ip' => $request->ip(),
        ]);

        return $this->redirectBasedOnRole($usuario)
            ->with('status', '¡Bienvenido de nuevo, ' . $usuario->nombre_completo . '!');
    }

    /**
     * Reenvía un nuevo código 2FA al correo del usuario.
     */
    public function resend2FA(Request $request, TwoFactorService $twoFactorService): RedirectResponse
    {
        $usuarioId = session('2fa_usuario_id');

        if (! $usuarioId) {
            return redirect()->route('login');
        }

        $usuario = Usuario::findOrFail($usuarioId);
        $twoFactorService->generarYEnviarCodigo($usuario, $request);

        return back()->with('status', 'Se ha generado y enviado un nuevo código de verificación a tu correo.');
    }

    /**
     * Cancela el proceso de verificación 2FA y retorna al login.
     */
    public function cancel2FA(Request $request): RedirectResponse
    {
        session()->forget(['2fa_usuario_id', '2fa_remember']);

        return redirect()->route('login')
            ->with('info', 'Has cancelado el proceso de inicio de sesión.');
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
            ->with('success', '¡Registro exitoso! Bienvenido a TiendaOnline, ' . $usuario->nombre_completo . '.');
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
