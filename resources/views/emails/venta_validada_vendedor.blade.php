<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Venta Validada - Vendedor</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8fafc; color: #1e293b; margin: 0; padding: 20px; }
        .container { max-width: 560px; margin: 0 auto; background: #ffffff; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); padding: 32px; border: 1px solid #e2e8f0; }
        .header { text-align: center; border-bottom: 2px solid #10b981; padding-bottom: 20px; margin-bottom: 24px; }
        .badge { display: inline-block; background: #d1fae5; color: #065f46; font-size: 13px; font-weight: bold; padding: 4px 12px; border-radius: 9999px; }
        .card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin: 16px 0; }
        .table-data { width: 100%; border-collapse: collapse; }
        .table-data td { padding: 8px; border-bottom: 1px solid #f1f5f9; }
        .table-data td:first-child { font-weight: 600; color: #475569; width: 40%; }
        .footer { font-size: 12px; color: #64748b; text-align: center; margin-top: 24px; border-top: 1px solid #e2e8f0; padding-top: 16px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <span class="badge">Venta Aprobada</span>
            <h2 style="margin: 12px 0 4px 0; color: #047857;">¡Tu Venta Ha Sido Validada!</h2>
            <p style="margin: 0; color: #64748b;">Notificación automática para el Vendedor</p>
        </div>

        <p>Estimado/a <strong>{{ $venta->vendedor?->nombre_completo ?? 'Vendedor' }}</strong>:</p>
        <p>El Gerente comercial ha verificado y validado con éxito el pago y pedido de tu producto.</p>

        <!-- Detalle del Producto Vendido -->
        <div class="card">
            <h3 style="margin-top: 0; color: #1e293b; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px;">📦 Producto Vendido</h3>
            <table class="table-data">
                <tr>
                    <td>Producto:</td>
                    <td><strong>{{ $venta->producto?->nombre ?? 'Producto #' . $venta->producto_id }}</strong></td>
                </tr>
                <tr>
                    <td>Monto Total:</td>
                    <td><strong style="color: #059669;">${{ number_format($venta->total, 2) }} MXN</strong></td>
                </tr>
                <tr>
                    <td>Fecha de Registro:</td>
                    <td>{{ $venta->fecha ? $venta->fecha->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <td>Número de Venta:</td>
                    <td>#{{ $venta->id }}</td>
                </tr>
            </table>
        </div>

        <!-- Datos del Comprador -->
        <div class="card">
            <h3 style="margin-top: 0; color: #1e293b; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px;">👤 Datos del Comprador</h3>
            <table class="table-data">
                <tr>
                    <td>Nombre del Cliente:</td>
                    <td>{{ $venta->cliente?->nombre_completo ?? 'Cliente #' . $venta->cliente_id }}</td>
                </tr>
                <tr>
                    <td>Correo Electrónico:</td>
                    <td><a href="mailto:{{ $venta->cliente?->correo }}">{{ $venta->cliente?->correo }}</a></td>
                </tr>
                <tr>
                    <td>Rol de Usuario:</td>
                    <td>{{ ucfirst($venta->cliente?->rol ?? 'Cliente') }}</td>
                </tr>
            </table>
        </div>

        <p style="font-size: 14px; color: #475569;">
            Por favor procede con la preparación del despacho o entrega del producto. Puedes contactar directamente al comprador con los datos provistos.
        </p>

        <div class="footer">
            © {{ date('Y') }} TiendaOnline. Sistema de E-Commerce y Notificaciones Automáticas.
        </div>
    </div>
</body>
</html>
