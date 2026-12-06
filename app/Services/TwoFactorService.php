<?php

namespace App\Services;

use App\Mail\Codigo2FAMailable;
use App\Models\CodigoVerificacion;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class TwoFactorService
{
    /**
     * Duración en minutos de la validez del código OTP.
     */
    public const EXPIRACION_MINUTOS = 5;

    /**
     * Genera un código OTP de 6 dígitos numéricos, lo guarda en la base de datos
     * y lo despacha al correo del usuario vía Mailable.
     */
    public function generarYEnviarCodigo(Usuario $usuario, ?Request $request = null): CodigoVerificacion
    {
        // 1. Invalidar códigos anteriores del usuario
        CodigoVerificacion::where('usuario_id', $usuario->id)->delete();

        // 2. Generar código numérico aleatorio de 6 dígitos
        $codigoNumerico = (string) random_int(100000, 999999);
        $expiracion = now()->addMinutes(self::EXPIRACION_MINUTOS);

        // 3. Almacenar en tabla codigos_verificacion
        $codigo = CodigoVerificacion::create([
            'usuario_id' => $usuario->id,
            'codigo' => $codigoNumerico,
            'expiracion' => $expiracion,
        ]);

        // 4. Registro obligatorio en bitácora autenticacion.log
        Log::channel('autenticacion')->info('Codigo 2FA generado', [
            'usuario_id' => $usuario->id,
            'ip' => $request?->ip() ?? request()->ip(),
            'expiracion' => $expiracion->toDateTimeString(),
        ]);

        // 5. Envío mediante Mailable al correo del usuario
        try {
            Mail::to($usuario->correo)->send(new Codigo2FAMailable($usuario, $codigoNumerico, self::EXPIRACION_MINUTOS));
        } catch (\Throwable $e) {
            Log::channel('autenticacion')->error('Error al enviar correo 2FA: ' . $e->getMessage(), [
                'usuario_id' => $usuario->id,
            ]);
        }

        return $codigo;
    }

    /**
     * Valida el código 2FA ingresado por el usuario.
     * Retorna array con 'valido' (bool) y 'mensaje' (string).
     */
    public function validarCodigo(Usuario $usuario, string $codigoIngresado, ?Request $request = null): array
    {
        $ip = $request?->ip() ?? request()->ip();

        $registro = CodigoVerificacion::where('usuario_id', $usuario->id)
            ->latest()
            ->first();

        // Caso: No existe código o código no coincide
        if (! $registro || $registro->codigo !== trim($codigoIngresado)) {
            Log::channel('autenticacion')->warning('Codigo 2FA invalido', [
                'usuario_id' => $usuario->id,
                'ip' => $ip,
            ]);

            return [
                'valido' => false,
                'mensaje' => 'El código de verificación ingresado es incorrecto.',
            ];
        }

        // Caso: Código expirado
        if ($registro->haExpirado()) {
            Log::channel('autenticacion')->warning('Codigo 2FA expirado', [
                'usuario_id' => $usuario->id,
                'ip' => $ip,
                'expiracion' => $registro->expiracion->toDateTimeString(),
            ]);

            return [
                'valido' => false,
                'mensaje' => 'El código de verificación ha expirado (límite de 5 minutos). Solicita un nuevo código.',
            ];
        }

        // Caso: Código validado correctamente
        Log::channel('autenticacion')->info('Codigo validado correctamente', [
            'usuario_id' => $usuario->id,
            'ip' => $ip,
        ]);

        // Eliminar código utilizado para evitar reutilización
        CodigoVerificacion::where('usuario_id', $usuario->id)->delete();

        return [
            'valido' => true,
            'mensaje' => 'Código validado exitosamente.',
        ];
    }
}
