@extends('layouts.app')

@section('title', 'Categoría: ' . $categoria->nombre)

@section('content')
<div class="container" style="padding: 2rem 0;">
    <div style="margin-bottom: 1.5rem;">
        <a href="{{ route('categorias.index') }}" class="btn btn-secondary btn-sm">
            ← Volver a Categorías
        </a>
    </div>

    <!-- Encabezado de la Categoría -->
    <div class="card" style="margin-bottom: 2rem; background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem;">
            <div>
                <span class="badge badge-categoria" style="font-size: 0.85rem; margin-bottom: 0.5rem;">
                    Categoría #{{ $categoria->id }}
                </span>
                <h1 style="font-size: 2rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.5rem;">
                    🏷️ {{ $categoria->nombre }}
                </h1>
                <p style="color: var(--text-muted); font-size: 1rem; max-width: 650px;">
                    {{ $categoria->descripcion ?? 'Esta categoría reúne los artículos más destacados del catálogo.' }}
                </p>
            </div>

            <div style="text-align: right;">
                <span class="badge badge-success" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
                    {{ $categoria->productos->count() }} producto(s) en esta categoría
                </span>
            </div>
        </div>
    </div>

    <!-- Demostración de Relación Muchos a Muchos: Categoría mostrando productos -->
    <h2 style="font-size: 1.4rem; font-weight: 800; color: var(--text-main); margin-bottom: 1.25rem;">
        📦 Productos pertenecientes a la categoría "{{ $categoria->nombre }}"
    </h2>

    @if($categoria->productos->isEmpty())
        <div class="card" style="text-align: center; padding: 3rem 1.5rem;">
            <p style="color: var(--text-muted);">Actualmente no hay productos vinculados a esta categoría.</p>
        </div>
    @else
        <div class="grid grid-cols-3">
            @foreach($categoria->productos as $producto)
                <div class="card" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <h3 style="font-size: 1.2rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.5rem;">
                            <a href="{{ route('productos.show', $producto) }}" style="color: inherit; text-decoration: none;">
                                {{ $producto->nombre }}
                            </a>
                        </h3>
                        <p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.5; margin-bottom: 1rem;">
                            {{ Str::limit($producto->descripcion, 90) }}
                        </p>
                        <div style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.75rem;">
                            👤 Vendedor: <strong>{{ $producto->usuario->nombre_completo ?? 'N/D' }}</strong>
                        </div>
                    </div>

                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 1rem; padding-top: 0.75rem; border-top: 1px solid var(--border-color);">
                            <span style="font-size: 1.3rem; font-weight: 800; color: var(--primary);">
                                ${{ number_format($producto->precio, 2) }}
                            </span>
                            <span class="badge {{ $producto->existencia > 0 ? 'badge-success' : 'badge-danger' }}">
                                {{ $producto->existencia }} disp.
                            </span>
                        </div>
                        <a href="{{ route('productos.show', $producto) }}" class="btn btn-secondary btn-block btn-sm">
                            Ver Producto
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
