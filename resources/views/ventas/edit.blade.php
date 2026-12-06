@extends('layouts.app')

@section('title', 'Editar Venta #' . $venta->id)

@section('content')
<div class="container-sm" style="padding: 2rem 0;">
    <div style="margin-bottom: 1.5rem;">
        <a href="{{ route('ventas.show', $venta) }}" class="btn btn-secondary btn-sm">
            ← Volver a Detalle
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">✏️ Modificar Venta #{{ $venta->id }}</h2>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.2rem;">
                    Producto: <strong>{{ $venta->producto?->nombre ?? 'N/D' }}</strong> | Comprador: <strong>{{ $venta->cliente?->nombre_completo ?? 'N/D' }}</strong>
                </p>
            </div>
            <span class="badge badge-gerente">{{ ucfirst(Auth::user()->rol) }}</span>
        </div>

        <form action="{{ route('ventas.update', $venta) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Estado de la Venta -->
            <div class="form-group">
                <label for="estado" class="form-label">Estado de la Venta <span class="required">*</span></label>
                <select name="estado" id="estado" class="form-select @error('estado') is-invalid @enderror" required>
                    <option value="pendiente" {{ old('estado', $venta->estado) === 'pendiente' ? 'selected' : '' }}>⏳ Pendiente de validación</option>
                    <option value="validada" {{ old('estado', $venta->estado) === 'validada' ? 'selected' : '' }}>✔ Validada (Dispara correos de notificación)</option>
                    <option value="cancelada" {{ old('estado', $venta->estado) === 'cancelada' ? 'selected' : '' }}>✖ Cancelada</option>
                </select>
                @error('estado')
                    <div class="form-feedback-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Ticket / Comprobante de Pago en Disco Privado -->
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label for="ticket" class="form-label">
                    📎 Reemplazar Comprobante / Ticket (Disco Privado)
                </label>
                @if($venta->tieneTicket())
                    <div style="margin-bottom: 0.5rem; font-size: 0.85rem; color: #047857;">
                        ✔ Archivo actual almacenado de forma privada: <code>{{ $venta->ticket }}</code>
                    </div>
                @endif
                <input type="file" name="ticket" id="ticket" accept="image/*"
                       class="form-control @error('ticket') is-invalid @enderror">
                <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.35rem;">
                    Subir una nueva imagen reemplazará el archivo privado actual.
                </p>
                @error('ticket')
                    <div class="form-feedback-error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 2rem;">
                <a href="{{ route('ventas.show', $venta) }}" class="btn btn-secondary">
                    Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    💾 Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
