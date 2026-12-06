@extends('layouts.app')

@section('title', 'Panel de Control Administrador')

@section('content')
<div class="page-header">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <span class="badge badge-administrador" style="margin-bottom: 0.5rem;">Panel de Control Total</span>
                <h1 class="page-title">Bienvenido, {{ $usuario->nombre_completo }}</h1>
                <p class="page-description">
                    Supervisión y analíticas del sistema E-Commerce: consultas exclusivas con relaciones Eloquent.
                </p>
            </div>
            <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                <a href="{{ route('usuarios.index') }}" class="btn btn-primary">
                    👥 Gestionar Usuarios
                </a>
                <a href="{{ route('productos.create') }}" class="btn btn-secondary">
                    ➕ Nuevo Producto
                </a>
                <a href="{{ route('ventas.index') }}" class="btn btn-secondary">
                    💳 Ver Ventas
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container" style="padding-bottom: 4rem;">
    <!-- Requisito 5: Consultas Obligatorias - Totales de Usuarios, Vendedores y Compradores -->
    <div class="grid grid-cols-4" style="margin-bottom: 2rem;">
        <div class="card" style="padding: 1.25rem;">
            <div style="font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Total de Usuarios</div>
            <div style="font-size: 2.2rem; font-weight: 800; color: var(--text-main); margin-top: 0.25rem;">{{ $totales['usuarios'] }}</div>
            <div style="font-size: 0.8rem; color: var(--primary); margin-top: 0.25rem;">
                <a href="{{ route('usuarios.index') }}" style="color: inherit; text-decoration: none;">Ver directorio completo &rarr;</a>
            </div>
        </div>

        <div class="card" style="padding: 1.25rem; border-top: 4px solid #10b981;">
            <div style="font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Total de Vendedores</div>
            <div style="font-size: 2.2rem; font-weight: 800; color: #10b981; margin-top: 0.25rem;">{{ $totales['vendedores'] }}</div>
            <div style="font-size: 0.8rem; color: #047857; margin-top: 0.25rem;">
                Usuarios con rol vendedor / oferta
            </div>
        </div>

        <div class="card" style="padding: 1.25rem; border-top: 4px solid #3b82f6;">
            <div style="font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Total de Compradores</div>
            <div style="font-size: 2.2rem; font-weight: 800; color: #3b82f6; margin-top: 0.25rem;">{{ $totales['compradores'] }}</div>
            <div style="font-size: 0.8rem; color: #1d4ed8; margin-top: 0.25rem;">
                Clientes activos del sistema
            </div>
        </div>

        <div class="card" style="padding: 1.25rem; border-top: 4px solid #8b5cf6;">
            <div style="font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Total de Ventas</div>
            <div style="font-size: 2.2rem; font-weight: 800; color: #8b5cf6; margin-top: 0.25rem;">{{ $totales['ventas'] }}</div>
            <div style="font-size: 0.8rem; color: #6d28d9; margin-top: 0.25rem;">
                Ingresos: ${{ number_format($totales['ingresos'], 2) }} MXN
            </div>
        </div>
    </div>

    <!-- Requisito 5: Producto más vendido y Top Vendedores por hasManyThrough -->
    <div class="grid grid-cols-2" style="margin-bottom: 2rem;">
        <!-- Producto Más Vendido (Relación hasMany Producto -> ventas) -->
        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title" style="display: flex; align-items: center; gap: 0.5rem;">
                        🏆 Producto Más Vendido
                    </h3>
                    <p style="color: var(--text-muted); font-size: 0.85rem; margin: 0;">
                        Calculado con relación Eloquent <code>Producto::withCount('ventas')</code>
                    </p>
                </div>
                <span class="badge badge-success">Top Ventas</span>
            </div>
            @if($productoMasVendido)
                <div style="display: flex; gap: 1.5rem; align-items: center; padding: 0.5rem 0;">
                    <img src="{{ $productoMasVendido->foto_principal }}"
                         alt="{{ $productoMasVendido->nombre }}"
                         style="width: 110px; height: 110px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border-color);">
                    <div>
                        <h4 style="margin: 0 0 0.5rem 0; font-size: 1.3rem;">
                            <a href="{{ route('productos.show', $productoMasVendido) }}" style="text-decoration: none; color: var(--text-main);">
                                {{ $productoMasVendido->nombre }}
                            </a>
                        </h4>
                        <div style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 0.5rem;">
                            Vendedor: <strong>{{ $productoMasVendido->usuario?->nombre_completo ?? 'N/D' }}</strong>
                        </div>
                        <div style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
                            <span style="font-size: 1.2rem; font-weight: 800; color: #059669;">
                                ${{ number_format($productoMasVendido->precio, 2) }} MXN
                            </span>
                            <span class="badge badge-info" style="font-size: 0.9rem; padding: 0.35rem 0.75rem;">
                                🔥 {{ $productoMasVendido->ventas_count }} ventas registradas
                            </span>
                        </div>
                    </div>
                </div>
            @else
                <p style="color: var(--text-muted);">Aún no se han registrado ventas para determinar el producto top.</p>
            @endif
        </div>

        <!-- Relación hasManyThrough obligatoria: Ventas por Vendedor a través de Productos -->
        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title" style="display: flex; align-items: center; gap: 0.5rem;">
                        📈 Top Vendedores (hasManyThrough)
                    </h3>
                    <p style="color: var(--text-muted); font-size: 0.85rem; margin: 0;">
                        Relación obligatoria: <code>Usuario -> Producto -> Venta</code>
                    </p>
                </div>
                <span class="badge badge-info">hasManyThrough</span>
            </div>
            @if($topVendedores->isEmpty())
                <p style="color: var(--text-muted);">Sin datos de ventas por vendedor.</p>
            @else
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    @foreach($topVendedores as $vendedor)
                        <div style="padding: 0.65rem 0.85rem; background: var(--bg-subtle); border-radius: 6px; display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <strong>{{ $vendedor->nombre_completo }}</strong>
                                <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $vendedor->correo }}</div>
                            </div>
                            <span class="badge badge-success" style="font-size: 0.85rem;">
                                {{ $vendedor->ventas_de_mis_productos_count }} ventas
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Requisito 5: Productos por Categoría & Comprador más Frecuente por Categoría -->
    <div class="grid grid-cols-2" style="margin-bottom: 2rem;">
        <!-- Productos por Categoría (belongsToMany) -->
        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title">📁 Productos por Categoría</h3>
                    <p style="color: var(--text-muted); font-size: 0.85rem; margin: 0;">
                        Relación Eloquent <code>Categoria::withCount('productos')</code>
                    </p>
                </div>
                <a href="{{ route('categorias.index') }}" class="btn btn-secondary btn-sm">Ver todas</a>
            </div>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; font-size: 0.9rem;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--border-color); text-align: left;">
                            <th style="padding: 0.5rem;">Categoría</th>
                            <th style="padding: 0.5rem; text-align: center;">Total Productos</th>
                            <th style="padding: 0.5rem; text-align: right;">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($productosPorCategoria as $cat)
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: 0.6rem 0.5rem; font-weight: 600;">
                                    {{ $cat->nombre }}
                                </td>
                                <td style="padding: 0.6rem 0.5rem; text-align: center;">
                                    <span class="badge badge-info">{{ $cat->productos_count }}</span>
                                </td>
                                <td style="padding: 0.6rem 0.5rem; text-align: right;">
                                    <a href="{{ route('categorias.show', $cat) }}" class="btn btn-secondary btn-sm" style="padding: 0.2rem 0.5rem; font-size: 0.75rem;">
                                        Detalles
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="text-align: center; padding: 1rem; color: var(--text-muted);">Sin categorías registradas</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Comprador Más Frecuente por Categoría (Relaciones Categoria -> productos -> ventas -> cliente) -->
        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title">🛍️ Comprador Más Frecuente por Categoría</h3>
                    <p style="color: var(--text-muted); font-size: 0.85rem; margin: 0;">
                        Resuelto exclusivamente con relaciones Eloquent sin DB::raw
                    </p>
                </div>
                <span class="badge badge-warning">Fidelidad</span>
            </div>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; font-size: 0.9rem;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--border-color); text-align: left;">
                            <th style="padding: 0.5rem;">Categoría</th>
                            <th style="padding: 0.5rem;">Comprador Destacado</th>
                            <th style="padding: 0.5rem; text-align: right;">Compras</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($compradorMasFrecuentePorCategoria as $item)
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: 0.6rem 0.5rem; font-weight: 600;">
                                    {{ $item['categoria']->nombre }}
                                </td>
                                <td style="padding: 0.6rem 0.5rem;">
                                    @if($item['comprador'])
                                        <strong>{{ $item['comprador']->nombre_completo }}</strong>
                                        <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $item['comprador']->correo }}</div>
                                    @else
                                        <span style="color: var(--text-muted); font-style: italic;">Sin compras registradas</span>
                                    @endif
                                </td>
                                <td style="padding: 0.6rem 0.5rem; text-align: right;">
                                    @if($item['total_compras'] > 0)
                                        <span class="badge badge-success">{{ $item['total_compras'] }} compras</span>
                                    @else
                                        <span class="badge badge-secondary">0</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="text-align: center; padding: 1rem; color: var(--text-muted);">No hay categorías disponibles</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Bitácoras y Logs Obligatorios (Requisito 1 & 9) -->
    <div class="card" style="margin-bottom: 2rem; background: #f8fafc; border: 1px solid var(--border-color);">
        <div class="card-header">
            <div>
                <h3 class="card-title" style="display: flex; align-items: center; gap: 0.5rem;">
                    📄 Bitácoras del Sistema y Logs Obligatorios
                </h3>
                <p style="color: var(--text-muted); font-size: 0.88rem; margin-top: 0.2rem;">
                    Configurados en <code>config/logging.php</code> mediante canales individuales <code>Log::channel()</code>.
                </p>
            </div>
            <span class="badge badge-info">Auditoría 2FA & Operaciones</span>
        </div>

        <div class="grid grid-cols-3" style="gap: 1rem;">
            <div style="background: white; padding: 1rem; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                <div style="font-weight: 700; font-size: 0.95rem; color: var(--text-main); margin-bottom: 0.25rem;">
                    🔐 Autenticación 2FA
                </div>
                <code style="font-size: 0.8rem; color: var(--primary); display: block; margin-bottom: 0.5rem;">
                    storage/logs/autenticacion.log
                </code>
                <p style="font-size: 0.8rem; color: var(--text-muted); margin: 0;">
                    Registra: Login correcto (fase 1), Código 2FA generado, Código validado correctamente, Código inválido y Código expirado.
                </p>
            </div>

            <div style="background: white; padding: 1rem; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                <div style="font-weight: 700; font-size: 0.95rem; color: var(--text-main); margin-bottom: 0.25rem;">
                    📦 Productos & Fotos
                </div>
                <code style="font-size: 0.8rem; color: var(--primary); display: block; margin-bottom: 0.5rem;">
                    storage/logs/productos.log
                </code>
                <p style="font-size: 0.8rem; color: var(--text-muted); margin: 0;">
                    Registra operaciones CRUD de productos y carga de múltiples imágenes en disco público.
                </p>
            </div>

            <div style="background: white; padding: 1rem; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                <div style="font-weight: 700; font-size: 0.95rem; color: var(--text-main); margin-bottom: 0.25rem;">
                    💳 Ventas, Tickets & Validación
                </div>
                <code style="font-size: 0.8rem; color: var(--primary); display: block; margin-bottom: 0.5rem;">
                    storage/logs/ventas.log
                </code>
                <p style="font-size: 0.8rem; color: var(--text-muted); margin: 0;">
                    Registra creación de compras con tickets en disco privado, validación por Gerente y notificaciones automáticas.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
