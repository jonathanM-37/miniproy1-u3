<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Venta Validada - Comprador</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8fafc; color: #1e293b; margin: 0; padding: 20px; }
        .container { max-width: 560px; margin: 0 auto; background: #ffffff; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); padding: 32px; border: 1px solid #e2e8f0; }
        .header { text-align: center; border-bottom: 2px solid #3b82f6; padding-bottom: 20px; margin-bottom: 24px; }
        .badge { display: inline-block; background: #dbeafe; color: #1e40af; font-size: 13px; font-weight: bold; padding: 4px 12px; border-radius: 9999px; }
        .card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin: 16px 0; }
        .table-data { width: 100%; border-collapse: collapse; }
        .table-data td { padding: 8px; border-bottom: 1px solid #f1f5f9; }
        .table-data td:first-child { font-weight: 600; color: #475569; width: 40%; }
        .contact-box { background: #eff6ff; border-left: 4px solid #3b82f6; padding: 16px; border-radius: 4px; margin: 20px 0; }
        .footer { font-size: 12px; color: #64748b; text-align: center; margin-top: 24px; border-top: 1px solid #e2e8f0; padding-top: 16px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <span class="badge">Pedido Confirmado</span>
            <h2 style="margin: 12px 0 4px 0; color: #1d4ed8;">¡Tu Compra ha sido Validada!</h2>
            <p style="margin: 0; color: #64748b;">Notificación oficial para el Comprador</p>
        </div>

        <p>Hola, <strong>{{ $venta->cliente?->nombre_completo ?? 'Estimado Cliente' }}</strong>:</p>
        <p>Tu comprobante de pago para la compra <strong>#{{ $venta->id }}</strong> ha sido revisado y <strong>validado con éxito</strong> por nuestro equipo de gerencia.</p>

        <!-- Resumen de compra -->
        <div class="card">
            <h3 style="margin-top: 0; color: #1e293b; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px;">🛍️ Resumen del Pedido</h3>
            <table class="table-data">
                <tr>
                    <td>Producto:</td>
                    <td><strong>{{ $venta->producto?->nombre ?? 'Producto #' . $venta->producto_id }}</strong></td>
                </tr>
                <tr>
                    <td>Total Pagado:</td>
                    <td><strong style="color: #2563eb;">${{ number_format($venta->total, 2) }} MXN</strong></td>
                </tr>
                <tr>
                    <td>Fecha de Compra:</td>
                    <td>{{ $venta->fecha ? $venta->fecha->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <td>Estado del Pedido:</td>
                    <td><span style="color: #059669; font-weight: bold;">✔ Validada y en proceso</span></td>
                </tr>
            </table>
        </div>

        <!-- Instrucción de contacto y Correo del Vendedor -->
        <div class="contact-box">
            <h3 style="margin-top: 0; color: #1e40af;">📬 Información y Contacto con el Vendedor</h3>
            <p style="margin-bottom: 8px;">Para coordinar el envío, número de rastreo o entrega personal, comunícate con tu vendedor asignado:</p>
            <ul style="margin: 8px 0; padding-left: 20px;">
                <li><strong>Vendedor:</strong> {{ $venta->vendedor?->nombre_completo ?? 'Vendedor Oficial' }}</li>
                <li><strong>Correo Electrónico:</strong> <a href="mailto:{{ $venta->vendedor?->correo }}">{{ $venta->vendedor?->correo }}</a></li>
            </ul>
            <p style="margin-top: 8px; font-size: 13px; color: #1e3a8a;">
                <strong>Instrucción de contacto:</strong> Envía un correo al vendedor indicando tu <strong>ID de Compra #{{ $venta->id }}</strong> y tu dirección o método de entrega preferido.
            </p>
        </div>

        <div class="footer">
            © {{ date('Y') }} TiendaOnline. Gracias por tu preferencia.
        </div>
    </div>
</body>
</html>
