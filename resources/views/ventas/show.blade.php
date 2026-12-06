@extends('layouts.app')

@section('title', 'Comprobante de Venta #' . $venta->id)

@section('content')
<div class="container-sm" style="padding: 2rem 0;">
    <div style="margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
        <a href="{{ route('ventas.index') }}" class="btn btn-secondary btn-sm">
            ← Volver a Ventas
        </a>
        <button onclick="window.print()" class="btn btn-outline btn-sm">
            🖨️ Imprimir Comprobante
        </button>
    </div>

    <!-- Ticket / Comprobante de Venta con Relaciones Evidentes -->
    <div class="card" style="box-shadow: var(--shadow-lg); border-top: 5px solid var(--primary);">
        <div style="text-align: center; margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px dashed var(--border-color);">
            <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🛍️</div>
            <h1 style="font-size: 1.6rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.3rem;">
                Comprobante Oficial de Venta
            </h1>
            <p style="color: var(--text-muted); font-size: 0.9rem;">
                TiendaOnline E-Commerce &bull; TecNM Campus Tuxtla Gutiérrez
            </p>
            <span class="badge badge-info" style="font-size: 0.85rem; margin-top: 0.5rem;">
                Folio: VENTA-{{ str_pad($venta->id, 5, '0', STR_PAD_LEFT) }}
            </span>
        </div>

        <!-- 6️⃣ Evidencia de Relación Venta: Producto, Cliente y Vendedor -->
        <div class="grid grid-cols-2" style="margin-bottom: 2rem; gap: 1rem;">
            <!-- Cliente (Relación Venta -> Cliente / Usuario) -->
            <div style="background: var(--bg-subtle); padding: 1.25rem; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                <div style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem;">
                    👤 Cliente (Comprador)
                </div>
                <div style="font-weight: 800; font-size: 1.05rem; color: var(--text-main);">
                    {{ $venta->cliente->nombre_completo ?? 'Cliente no disponible' }}
                </div>
                <div style="font-size: 0.85rem; color: var(--text-muted); margin-top: 0.2rem;">
                    {{ $venta->cliente->correo ?? '' }}
                </div>
                <span class="badge badge-cliente" style="margin-top: 0.5rem;">
                    Rol: {{ ucfirst($venta->cliente->rol ?? 'cliente') }}
                </span>
            </div>

            <!-- Vendedor (Relación Venta -> Vendedor / Usuario) -->
            <div style="background: var(--bg-subtle); padding: 1.25rem; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                <div style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem;">
                    👔 Vendedor Responsable
                </div>
                <div style="font-weight: 800; font-size: 1.05rem; color: var(--text-main);">
                    {{ $venta->vendedor->nombre_completo ?? 'Vendedor no disponible' }}
                </div>
                <div style="font-size: 0.85rem; color: var(--text-muted); margin-top: 0.2rem;">
                    {{ $venta->vendedor->correo ?? '' }}
                </div>
                <span class="badge badge-gerente" style="margin-top: 0.5rem;">
                    Rol: {{ ucfirst($venta->vendedor->rol ?? 'gerente') }}
                </span>
            </div>
        </div>

        <!-- Producto (Relación Venta -> Producto) -->
        <div style="margin-bottom: 2rem;">
            <div style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem;">
                📦 Detalle del Artículo Adquirido
            </div>
            <div class="card" style="padding: 1rem; border: 1px solid var(--border-color); background: #ffffff;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem;">
                    <div>
                        <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.25rem;">
                            {{ $venta->producto->nombre ?? 'Producto no encontrado' }}
                        </h3>
                        <div style="display: flex; gap: 0.35rem; flex-wrap: wrap;">
                            @if($venta->producto)
                                @foreach($venta->producto->categorias as $cat)
                                    <span class="badge badge-categoria">{{ $cat->nombre }}</span>
                                @endforeach
                            @endif
                        </div>
                    </div>

                    <div style="text-align: right;">
                        <span style="font-size: 0.8rem; color: var(--text-muted); display: block;">Precio Unitario</span>
                        <span style="font-weight: 700; color: var(--text-main);">
                            ${{ number_format($venta->producto->precio ?? $venta->total, 2) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Resumen de Liquidación y Totales -->
        <div style="background: var(--bg-subtle); padding: 1.5rem; border-radius: var(--radius-md); border: 1px solid var(--border-color); margin-bottom: 1.5rem;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--text-muted);">
                <span>Fecha y Hora de Operación:</span>
                <span style="font-weight: 600; color: var(--text-main);">
                    {{ $venta->fecha ? $venta->fecha->format('d/m/Y H:i:s A') : $venta->created_at->format('d/m/Y H:i:s A') }}
                </span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--text-muted);">
                <span>Método de Pago:</span>
                <span style="font-weight: 600; color: var(--text-main);">Tarjeta de Crédito / Débito (En línea)</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--text-muted);">
                <span>Estado de Transacción:</span>
                <span class="badge badge-success">Pagado y Registrado en Bitácora</span>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: baseline; margin-top: 1rem; padding-top: 1rem; border-top: 2px solid var(--border-color);">
                <span style="font-size: 1.2rem; font-weight: 800; color: var(--text-main);">Total Liquidado:</span>
                <span style="font-size: 2rem; font-weight: 800; color: var(--primary);">
                    ${{ number_format($venta->total, 2) }} MXN
                </span>
            </div>
        </div>

        <div style="text-align: center; color: var(--text-light); font-size: 0.8rem;">
            Este comprobante fue emitido automáticamente y registrado en la bitácora <code>storage/logs/ventas.log</code>.
        </div>
    </div>
</div>
@endsection
