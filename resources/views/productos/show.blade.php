@extends('layouts.app')

@section('title', $producto->nombre)

@section('content')
<div class="container-md" style="padding: 2rem 0;">
    <div style="margin-bottom: 1.5rem;">
        <a href="{{ route('productos.index') }}" class="btn btn-secondary btn-sm">
            ← Volver al Catálogo
        </a>
    </div>

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--border-color);">
            <div>
                <div style="display: flex; gap: 0.4rem; flex-wrap: wrap; margin-bottom: 0.8rem;">
                    @forelse($producto->categorias as $cat)
                        <a href="{{ route('categorias.show', $cat) }}" class="badge badge-categoria" style="text-decoration: none;">
                            🏷️ {{ $cat->nombre }}
                        </a>
                    @empty
                        <span class="badge" style="background: #f1f5f9; color: #94a3b8;">Sin categoría</span>
                    @endforelse
                </div>
                <h1 style="font-size: 2rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.5rem;">
                    {{ $producto->nombre }}
                </h1>
                <span class="badge {{ $producto->existencia > 5 ? 'badge-success' : ($producto->existencia > 0 ? 'badge-warning' : 'badge-danger') }}">
                    Existencia: {{ $producto->existencia }} unidades
                </span>
            </div>

            <div style="text-align: right;">
                <span style="font-size: 0.85rem; color: var(--text-muted); display: block;">Precio al público</span>
                <span style="font-size: 2.2rem; font-weight: 800; color: var(--primary);">
                    ${{ number_format($producto->precio, 2) }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-2" style="margin-bottom: 2rem;">
            <div>
                <!-- Galería de Fotos del Producto (Disco Público - Requisito 2) -->
                <div style="margin-bottom: 1.5rem;">
                    <div style="border-radius: var(--radius-lg); overflow: hidden; border: 1px solid var(--border-color); height: 280px; background: #f8fafc; margin-bottom: 0.75rem;">
                        <img id="mainProductImage" src="{{ $producto->foto_principal }}" alt="{{ $producto->nombre }}"
                             style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    @if(is_array($producto->fotos) && count($producto->fotos) > 0)
                        <div style="display: flex; gap: 0.5rem; overflow-x: auto; padding-bottom: 0.5rem;">
                            @foreach($producto->fotos as $foto)
                                <img src="{{ asset('storage/' . $foto) }}" alt="Miniatura"
                                     onclick="document.getElementById('mainProductImage').src = this.src;"
                                     style="width: 65px; height: 65px; object-fit: cover; border-radius: 6px; cursor: pointer; border: 2px solid transparent; hover:border-primary;"
                                     onmouseover="this.style.borderColor='var(--primary)';" onmouseout="this.style.borderColor='transparent';">
                            @endforeach
                        </div>
                    @endif
                </div>

                <h3 style="font-size: 1.1rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.75rem;">
                    📝 Descripción del Producto
                </h3>
                <p style="color: var(--text-muted); line-height: 1.7; font-size: 1rem;">
                    {{ $producto->descripcion }}
                </p>
            </div>

            <div>
                <!-- Identificación del Vendedor (Relación Usuario - Producto) -->
                <div style="background: var(--bg-subtle); padding: 1.5rem; border-radius: var(--radius-lg); border: 1px solid var(--border-color);">
                    <h3 style="font-size: 1rem; font-weight: 700; color: var(--text-main); margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                        👤 Información del Vendedor
                    </h3>
                    <div style="margin-bottom: 0.5rem;">
                        <strong>Nombre:</strong> {{ $producto->usuario->nombre_completo ?? 'No asignado' }}
                    </div>
                    <div style="margin-bottom: 0.5rem;">
                        <strong>Correo Institucional:</strong> {{ $producto->usuario->correo ?? 'N/D' }}
                    </div>
                    <div style="margin-bottom: 0.5rem;">
                        <strong>Rol en el Sistema:</strong> 
                        <span class="badge badge-gerente">
                            {{ ucfirst($producto->usuario->rol ?? 'vendedor') }}
                        </span>
                    </div>
                    <div>
                        <strong>Total Productos de este Vendedor:</strong> 
                        {{ $producto->usuario->productos()->count() }} producto(s)
                    </div>
                </div>
            </div>
        </div>

        <!-- Acciones Disponibles -->
        <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1.5rem; border-top: 1px solid var(--border-color); flex-wrap: wrap; gap: 1rem;">
            <div style="display: flex; gap: 0.5rem;">
                @can('update', $producto)
                    <a href="{{ route('productos.edit', $producto) }}" class="btn btn-secondary">
                        ✏️ Editar Producto
                    </a>
                @endcan

                @can('delete', $producto)
                    <form action="{{ route('productos.destroy', $producto) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este producto?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline" style="color: var(--danger);">
                            🗑️ Eliminar Producto
                        </button>
                    </form>
                @endcan
            </div>

            <div>
                @auth
                    @if(Auth::user()->esCliente() && $producto->existencia > 0)
                        <a href="{{ route('ventas.create', ['producto_id' => $producto->id]) }}" class="btn btn-primary btn-lg">
                            🛒 Comprar Ahora
                        </a>
                    @elseif($producto->existencia <= 0)
                        <button class="btn btn-secondary btn-lg" disabled>
                            Agotado temporalmente
                        </button>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                        Inicia sesión para comprar
                    </a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
