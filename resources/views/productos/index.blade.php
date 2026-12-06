@extends('layouts.app')

@section('title', 'Catálogo de Productos')

@section('content')
<div class="container" style="padding: 2rem 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h1 style="font-size: 1.8rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.3rem;">
                📦 Catálogo de Productos
            </h1>
            <p style="color: var(--text-muted); font-size: 0.95rem;">
                Explora los productos disponibles en la tienda, administrados por nuestros vendedores certificados.
            </p>
        </div>

        @can('create', App\Models\Producto::class)
        <div>
            <a href="{{ route('productos.create') }}" class="btn btn-primary">
                ➕ Publicar Nuevo Producto
            </a>
        </div>
        @endcan
    </div>

    @if($productos->isEmpty())
        <div class="card" style="text-align: center; padding: 4rem 2rem;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">📦</div>
            <h3 style="color: var(--text-main); font-weight: 700;">No hay productos registrados</h3>
            <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Pronto añadiremos nuevos artículos al inventario.</p>
            @can('create', App\Models\Producto::class)
                <a href="{{ route('productos.create') }}" class="btn btn-primary">Crear el Primer Producto</a>
            @endcan
        </div>
    @else
        <div class="grid grid-cols-3">
            @foreach($productos as $producto)
                <div class="card" style="display: flex; flex-direction: column; justify-content: space-between; overflow: hidden;">
                    <!-- Imagen de Producto (Disco Público - Requisito 2) -->
                    <div style="margin: -1.5rem -1.5rem 1rem -1.5rem; height: 180px; background: #f1f5f9; overflow: hidden; position: relative;">
                        <img src="{{ $producto->foto_principal }}"
                             alt="{{ $producto->nombre }}"
                             style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;">
                        @if(is_array($producto->fotos) && count($producto->fotos) > 1)
                            <span class="badge badge-info" style="position: absolute; bottom: 8px; right: 8px; font-size: 0.75rem; background: rgba(0,0,0,0.6); color: white;">
                                📷 {{ count($producto->fotos) }} fotos
                            </span>
                        @endif
                    </div>

                    <div>
                        <!-- Categorías Asociadas (Muchos a Muchos) -->
                        <div style="display: flex; gap: 0.35rem; flex-wrap: wrap; margin-bottom: 0.8rem;">
                            @forelse($producto->categorias as $cat)
                                <span class="badge badge-categoria">{{ $cat->nombre }}</span>
                            @empty
                                <span class="badge" style="background: #f1f5f9; color: #94a3b8;">Sin categoría</span>
                            @endforelse
                        </div>

                        <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.5rem;">
                            <a href="{{ route('productos.show', $producto) }}" style="color: inherit; text-decoration: none;">
                                {{ $producto->nombre }}
                            </a>
                        </h3>

                        <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.5; margin-bottom: 1rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            {{ $producto->descripcion }}
                        </p>

                        <!-- Relación Usuario - Producto: Vendedor identificado -->
                        <div style="background: var(--bg-subtle); padding: 0.6rem 0.8rem; border-radius: var(--radius-md); font-size: 0.85rem; color: var(--text-main); margin-bottom: 1rem;">
                            👤 <strong>Vendedor:</strong> {{ $producto->usuario->nombre_completo ?? 'No asignado' }}
                            <span class="badge badge-gerente" style="margin-left: 0.3rem; font-size: 0.65rem;">
                                {{ ucfirst($producto->usuario->rol ?? 'vendedor') }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 1rem; padding-top: 0.75rem; border-top: 1px solid var(--border-color);">
                            <div>
                                <span style="font-size: 0.8rem; color: var(--text-muted); display: block;">Precio</span>
                                <span style="font-size: 1.4rem; font-weight: 800; color: var(--primary);">
                                    ${{ number_format($producto->precio, 2) }}
                                </span>
                            </div>
                            <div style="text-align: right;">
                                <span style="font-size: 0.8rem; color: var(--text-muted); display: block;">Existencia</span>
                                <span class="badge {{ $producto->existencia > 5 ? 'badge-success' : ($producto->existencia > 0 ? 'badge-warning' : 'badge-danger') }}">
                                    {{ $producto->existencia }} disp.
                                </span>
                            </div>
                        </div>

                        <!-- Acciones según rol y policies -->
                        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                            <a href="{{ route('productos.show', $producto) }}" class="btn btn-secondary btn-sm" style="flex: 1; text-align: center;">
                                Ver Detalle
                            </a>

                            @auth
                                @if(Auth::user()->esCliente() && $producto->existencia > 0)
                                    <a href="{{ route('ventas.create', ['producto_id' => $producto->id]) }}" class="btn btn-primary btn-sm" style="flex: 1; text-align: center;">
                                        🛒 Comprar
                                    </a>
                                @endif
                            @endauth

                            @can('update', $producto)
                                <a href="{{ route('productos.edit', $producto) }}" class="btn btn-outline btn-sm" title="Editar producto">
                                    ✏️
                                </a>
                            @endcan

                            @can('delete', $producto)
                                <form action="{{ route('productos.destroy', $producto) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este producto?');" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline btn-sm" style="color: var(--danger);" title="Eliminar producto">
                                        🗑️
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div style="margin-top: 2rem;">
            {{ $productos->links() }}
        </div>
    @endif
</div>
@endsection
