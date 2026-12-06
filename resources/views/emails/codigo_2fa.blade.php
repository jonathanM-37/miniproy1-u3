<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Código de Verificación 2FA</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8fafc; color: #1e293b; margin: 0; padding: 20px; }
        .container { max-width: 520px; margin: 0 auto; background: #ffffff; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); padding: 32px; border: 1px solid #e2e8f0; }
        .header { text-align: center; border-bottom: 2px solid #e2e8f0; padding-bottom: 20px; margin-bottom: 24px; }
        .brand { font-size: 24px; font-weight: bold; color: #4f46e5; }
        .code-box { background: #eef2ff; border: 2px dashed #6366f1; border-radius: 8px; text-align: center; padding: 20px; margin: 24px 0; }
        .code { font-size: 36px; font-weight: 800; letter-spacing: 6px; color: #3730a3; }
        .footer { font-size: 12px; color: #64748b; text-align: center; margin-top: 24px; border-top: 1px solid #e2e8f0; padding-top: 16px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="brand">🛍️ TiendaOnline</div>
            <h2>Verificación de Dos Factores (2FA)</h2>
        </div>

        <p>Hola, <strong>{{ $usuario->nombre_completo }}</strong>:</p>
        <p>Has iniciado sesión en <strong>TiendaOnline</strong>. Para completar el acceso de forma segura a tu cuenta, ingresa el siguiente código de verificación:</p>

        <div class="code-box">
            <div class="code">{{ $codigo }}</div>
            <p style="margin: 8px 0 0 0; color: #4338ca; font-size: 14px;">Este código expira en <strong>{{ $minutosExpiracion }} minutos</strong>.</p>
        </div>

        <p style="font-size: 14px; color: #64748b;">
            ⚠️ Si tú no intentaste iniciar sesión, por favor cambia tu contraseña de inmediato para proteger tu cuenta.
        </p>

        <div class="footer">
            © {{ date('Y') }} TiendaOnline. Sistema de Autenticación de Dos Factores Seguro.
        </div>
    </div>
</body>
</html>
