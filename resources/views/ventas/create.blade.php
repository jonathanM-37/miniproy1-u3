@extends('layouts.app')

@section('title', 'Comprar Producto')

@section('content')
<div class="container-sm" style="padding: 2rem 0;">
    <div style="margin-bottom: 1.5rem;">
        <a href="{{ route('productos.index') }}" class="btn btn-secondary btn-sm">
            ← Volver a Productos
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">🛒 Confirmar Compra de Producto</h2>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.2rem;">
                    Cliente comprador: <strong>{{ Auth::user()->nombre_completo }}</strong> ({{ Auth::user()->correo }})
                </p>
            </div>
            <span class="badge badge-cliente">Cliente</span>
        </div>

        <form action="{{ route('ventas.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Selección de Producto -->
            <div class="form-group">
                <label for="producto_id" class="form-label">Producto a Comprar <span class="required">*</span></label>
                <select name="producto_id" id="producto_id" class="form-select @error('producto_id') is-invalid @enderror" required onchange="actualizarPrecio()">
                    <option value="">-- Selecciona un producto del catálogo --</option>
                    @foreach($productos as $prod)
                        <option value="{{ $prod->id }}" 
                                data-precio="{{ $prod->precio }}"
                                data-existencia="{{ $prod->existencia }}"
                                data-vendedor="{{ $prod->usuario->nombre_completo ?? 'TiendaOnline' }}"
                                {{ (old('producto_id', $productoSeleccionado?->id) == $prod->id) ? 'selected' : '' }}>
                            {{ $prod->nombre }} - ${{ number_format($prod->precio, 2) }} (Disponibles: {{ $prod->existencia }} | Vendedor: {{ $prod->usuario->nombre_completo ?? 'N/D' }})
                        </option>
                    @endforeach
                </select>
                @error('producto_id')
                    <div class="form-feedback-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Cantidad -->
            <div class="form-group">
                <label for="cantidad" class="form-label">Cantidad a Comprar <span class="required">*</span></label>
                <input type="number" name="cantidad" id="cantidad" min="1" max="100" 
                       class="form-control @error('cantidad') is-invalid @enderror"
                       value="{{ old('cantidad', 1) }}" required oninput="actualizarPrecio()">
                @error('cantidad')
                    <div class="form-feedback-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Resumen Dinámico del Pedido -->
            <div style="background: var(--bg-subtle); padding: 1.25rem; border-radius: var(--radius-md); border: 1px solid var(--border-color); margin: 1.5rem 0;">
                <h4 style="font-size: 0.95rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.75rem;">
                    📊 Resumen de la Orden:
                </h4>
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--text-muted);">
                    <span>Precio Unitario:</span>
                    <span id="label-unitario">$0.00</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--text-muted);">
                    <span>Vendedor Asignado:</span>
                    <span id="label-vendedor">Selecciona producto</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding-top: 0.75rem; border-top: 1px solid var(--border-color); font-size: 1.2rem; font-weight: 800; color: var(--primary);">
                    <span>Total a Pagar:</span>
                    <span id="label-total">$0.00 MXN</span>
                </div>
            </div>

            <!-- Ticket / Comprobante de Pago (Disco Privado - Requisito 2) -->
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="ticket" class="form-label">
                    📎 Comprobante de Pago / Ticket (Disco Privado - Imagen)
                </label>
                <input type="file" name="ticket" id="ticket" accept="image/*"
                       class="form-control @error('ticket') is-invalid @enderror">
                <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.35rem;">
                    🔒 Este archivo se almacenará de forma segura en un disco privado. No es accesible públicamente y solo el comprador o gerencia podrán consultarlo.
                </p>
                @error('ticket')
                    <div class="form-feedback-error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-block btn-lg">
                💳 Confirmar Compra y Generar Venta
            </button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function actualizarPrecio() {
        const select = document.getElementById('producto_id');
        const cantidadInput = document.getElementById('cantidad');
        const selectedOption = select.options[select.selectedIndex];

        if (selectedOption && selectedOption.dataset.precio) {
            const precio = parseFloat(selectedOption.dataset.precio);
            const cantidad = parseInt(cantidadInput.value) || 1;
            const vendedor = selectedOption.dataset.vendedor || 'Tienda';
            const total = precio * cantidad;

            document.getElementById('label-unitario').textContent = '$' + precio.toFixed(2);
            document.getElementById('label-vendedor').textContent = vendedor;
            document.getElementById('label-total').textContent = '$' + total.toFixed(2) + ' MXN';
        } else {
            document.getElementById('label-unitario').textContent = '$0.00';
            document.getElementById('label-vendedor').textContent = 'Selecciona producto';
            document.getElementById('label-total').textContent = '$0.00 MXN';
        }
    }

    document.addEventListener('DOMContentLoaded', actualizarPrecio);
</script>
@endsection
