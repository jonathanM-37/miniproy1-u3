@extends('layouts.app')

@section('title', 'Dashboard Cliente')

@section('content')
<div class="page-header">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <span class="badge badge-cliente" style="margin-bottom: 0.5rem;">Nivel de Acceso: Cliente</span>
                <h1 class="page-title">¡Hola, {{ $usuario->nombre_completo }}! 👋</h1>
                <p class="page-description">Bienvenido a tu panel de compras, catálogo de productos y comprobantes digitales.</p>
            </div>
            <div>
                <a href="{{ route('productos.index') }}" class="btn btn-primary">
                    🛍️ Ver Catálogo de Productos
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container" style="padding-bottom: 4rem;">
    <!-- Tarjetas de Resumen para el Cliente -->
    <div class="grid grid-cols-3" style="margin-bottom: 2rem;">
        <div class="card" style="border-left: 4px solid var(--primary);">
            <div style="color: var(--text-muted); font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">
                Compras Realizadas
            </div>
            <div style="font-size: 2rem; font-weight: 800; color: var(--text-main); margin-top: 0.35rem;">
                {{ $comprasTotales }}
            </div>
            <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.25rem;">
                Transacciones registradas con éxito
            </div>
        </div>

        <div class="card" style="border-left: 4px solid var(--success);">
            <div style="color: var(--text-muted); font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">
                Gasto Total Acumulado
            </div>
            <div style="font-size: 2rem; font-weight: 800; color: var(--success); margin-top: 0.35rem;">
                ${{ number_format($gastoTotal, 2) }}
            </div>
            <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.25rem;">
                Inversión en artículos de la tienda
            </div>
        </div>

        <div class="card" style="border-left: 4px solid var(--secondary);">
            <div style="color: var(--text-muted); font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">
                Perfil Institucional
            </div>
            <div style="font-size: 1.1rem; font-weight: 800; color: var(--text-main); margin-top: 0.35rem;">
                {{ $usuario->correo }}
            </div>
            <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.25rem;">
                TecNM Tuxtla Gutiérrez
            </div>
        </div>
    </div>

    <div class="grid grid-cols-3">
        <!-- Tabla de Compras Realizadas -->
        <div style="grid-column: span 2;">
            <div class="card" style="padding: 0; overflow: hidden;">
                <div style="padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                    <h3 style="font-size: 1.15rem; font-weight: 700;">🧾 Mis Últimas Compras (Ventas como Cliente)</h3>
                    <a href="{{ route('ventas.index') }}" style="font-size: 0.88rem; font-weight: 600;">Ver historial completo →</a>
                </div>

                <div class="table-responsive" style="border: none; border-radius: 0;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Folio</th>
                                <th>Producto</th>
                                <th>Vendedor</th>
                                <th>Fecha</th>
                                <th>Total</th>
                                <th style="text-align: right;">Comprobante</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($misCompras as $compra)
                                <tr>
                                    <td><strong>#VENTA-{{ $compra->id }}</strong></td>
                                    <td>
                                        <a href="{{ route('productos.show', $compra->producto_id) }}" style="font-weight: 700; color: var(--text-main); text-decoration: none;">
                                            {{ $compra->producto->nombre ?? 'Producto' }}
                                        </a>
                                    </td>
                                    <td style="font-size: 0.85rem; color: var(--text-muted);">
                                        {{ $compra->vendedor->nombre_completo ?? 'TiendaOnline' }}
                                    </td>
                                    <td style="color: var(--text-muted); font-size: 0.85rem;">
                                        {{ $compra->fecha ? $compra->fecha->format('d/m/Y') : $compra->created_at->format('d/m/Y') }}
                                    </td>
                                    <td>
                                        <span style="font-weight: 800; color: var(--primary);">
                                            ${{ number_format($compra->total, 2) }}
                                        </span>
                                    </td>
                                    <td style="text-align: right;">
                                        <a href="{{ route('ventas.show', $compra) }}" class="btn btn-secondary btn-sm">
                                            Ticket
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 3rem 1rem;">
                                        <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🛍️</div>
                                        <div style="font-weight: 700;">Aún no has realizado ninguna compra</div>
                                        <p style="font-size: 0.9rem; margin-top: 0.25rem;">Explora los productos y adquiere tu primer artículo.</p>
                                        <a href="{{ route('productos.index') }}" class="btn btn-primary btn-sm" style="margin-top: 1rem;">
                                            Ir al Catálogo
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Productos Sugeridos -->
        <div class="card">
            <h3 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 1rem;">
                ✨ Artículos Recomendados
            </h3>

            <div style="display: flex; flex-direction: column; gap: 1rem;">
                @foreach($productosDestacados as $prod)
                    <div style="padding: 0.85rem; background: var(--bg-subtle); border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                        <div style="font-weight: 700; font-size: 0.95rem; margin-bottom: 0.25rem;">
                            <a href="{{ route('productos.show', $prod) }}" style="color: inherit; text-decoration: none;">
                                {{ $prod->nombre }}
                            </a>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: baseline; margin-top: 0.5rem;">
                            <span style="font-weight: 800; color: var(--primary); font-size: 1.1rem;">
                                ${{ number_format($prod->precio, 2) }}
                            </span>
                            <a href="{{ route('ventas.create', ['producto_id' => $prod->id]) }}" class="btn btn-primary btn-sm">
                                🛒 Comprar
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
