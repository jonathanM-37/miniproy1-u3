@extends('layouts.app')

@section('title', 'Historial de Ventas')

@section('content')
<div class="container" style="padding: 2rem 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h1 style="font-size: 1.8rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.3rem;">
                💳 {{ Auth::user()->esCliente() ? 'Mis Compras Realizadas' : 'Registro General de Ventas' }}
            </h1>
            <p style="color: var(--text-muted); font-size: 0.95rem;">
                Control de transacciones e-commerce con identificación de producto, cliente y vendedor.
            </p>
        </div>

        <div>
            <a href="{{ route('ventas.create') }}" class="btn btn-primary">
                🛒 Realizar Nueva Compra
            </a>
        </div>
    </div>

    @if($ventas->isEmpty())
        <div class="card" style="text-align: center; padding: 4rem 2rem;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">🧾</div>
            <h3 style="color: var(--text-main); font-weight: 700;">No se han registrado transacciones</h3>
            <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Explora los productos y realiza tu primera compra.</p>
            <a href="{{ route('productos.index') }}" class="btn btn-primary">Ir al Catálogo de Productos</a>
        </div>
    @else
        <div class="card" style="padding: 0; overflow: hidden;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Producto</th>
                        <th>Cliente (Comprador)</th>
                        <th>Vendedor Responsable</th>
                        <th>Fecha de Transacción</th>
                        <th>Total Pagado</th>
                        <th>Estado</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ventas as $venta)
                        <tr>
                            <td>
                                <strong>#VENTA-{{ str_pad($venta->id, 4, '0', STR_PAD_LEFT) }}</strong>
                            </td>
                            <td>
                                <a href="{{ route('productos.show', $venta->producto_id) }}" style="font-weight: 700; color: var(--text-main); text-decoration: none;">
                                    {{ $venta->producto->nombre ?? 'Producto Eliminado' }}
                                </a>
                            </td>
                            <td>
                                👤 {{ $venta->cliente->nombre_completo ?? 'N/D' }}
                                <div style="font-size: 0.75rem; color: var(--text-muted);">
                                    {{ $venta->cliente->correo ?? '' }}
                                </div>
                            </td>
                            <td>
                                👔 {{ $venta->vendedor->nombre_completo ?? 'N/D' }}
                                <div style="font-size: 0.75rem; color: var(--text-muted);">
                                    {{ $venta->vendedor->correo ?? '' }}
                                </div>
                            </td>
                            <td style="color: var(--text-muted); font-size: 0.88rem;">
                                {{ $venta->fecha ? $venta->fecha->format('d/m/Y H:i A') : $venta->created_at->format('d/m/Y H:i A') }}
                            </td>
                            <td>
                                <span style="font-size: 1.1rem; font-weight: 800; color: var(--primary);">
                                    ${{ number_format($venta->total, 2) }}
                                </span>
                            </td>
                            <td>
                                @if($venta->estaValidada())
                                    <span class="badge badge-success">Validada</span>
                                @else
                                    <span class="badge badge-warning">Pendiente</span>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 0.4rem; justify-content: flex-end; align-items: center;">
                                    <a href="{{ route('ventas.show', $venta) }}" class="btn btn-secondary btn-sm" title="Ver Detalle">
                                        🧾 Detalle
                                    </a>

                                    @if($venta->tieneTicket())
                                        @can('verTicket', $venta)
                                            <a href="{{ route('ventas.ticket', $venta) }}" target="_blank" class="btn btn-outline btn-sm" title="Ver Ticket Privado">
                                                🔒 Ticket
                                            </a>
                                        @endcan
                                    @endif

                                    @can('validar', $venta)
                                        @if(!$venta->estaValidada())
                                            <form action="{{ route('ventas.validar', $venta) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-primary btn-sm" style="background: #059669; border-color: #059669;" title="Validar Venta">
                                                    ✔ Validar
                                                </button>
                                            </form>
                                        @endif
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 1.5rem;">
            {{ $ventas->links() }}
        </div>
    @endif
</div>
@endsection
