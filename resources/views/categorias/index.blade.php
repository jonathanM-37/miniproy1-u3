@extends('layouts.app')

@section('title', 'Categorías')

@section('content')
<div class="container" style="padding: 2rem 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h1 style="font-size: 1.8rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.3rem;">
                🏷️ Gestión de Categorías
            </h1>
            <p style="color: var(--text-muted); font-size: 0.95rem;">
                Organización de productos por categorías mediante relación muchos a muchos (tabla pivote <code>categoria_producto</code>).
            </p>
        </div>

        @can('create', App\Models\Categoria::class)
        <div>
            <a href="{{ route('categorias.create') }}" class="btn btn-primary">
                ➕ Nueva Categoría
            </a>
        </div>
        @endcan
    </div>

    @if($categorias->isEmpty())
        <div class="card" style="text-align: center; padding: 4rem 2rem;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">🏷️</div>
            <h3 style="color: var(--text-main); font-weight: 700;">No hay categorías registradas</h3>
            <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Crea categorías para organizar el catálogo de productos.</p>
            @can('create', App\Models\Categoria::class)
                <a href="{{ route('categorias.create') }}" class="btn btn-primary">Crear Primera Categoría</a>
            @endcan
        </div>
    @else
        <div class="card" style="padding: 0; overflow: hidden;">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre de la Categoría</th>
                        <th>Descripción</th>
                        <th>Productos Asociados</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categorias as $cat)
                        <tr>
                            <td><strong>#{{ $cat->id }}</strong></td>
                            <td>
                                <a href="{{ route('categorias.show', $cat) }}" style="font-weight: 700; color: var(--primary); text-decoration: none;">
                                    🏷️ {{ $cat->nombre }}
                                </a>
                            </td>
                            <td style="color: var(--text-muted); max-width: 350px;">
                                {{ $cat->descripcion ?? 'Sin descripción' }}
                            </td>
                            <td>
                                <span class="badge badge-categoria">
                                    {{ $cat->productos_count }} productos
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: inline-flex; gap: 0.4rem;">
                                    <a href="{{ route('categorias.show', $cat) }}" class="btn btn-secondary btn-sm" title="Ver productos">
                                        👁️ Ver
                                    </a>

                                    @can('update', $cat)
                                        <a href="{{ route('categorias.edit', $cat) }}" class="btn btn-outline btn-sm" title="Editar categoría">
                                            ✏️ Editar
                                        </a>
                                    @endcan

                                    @can('delete', $cat)
                                        <form action="{{ route('categorias.destroy', $cat) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta categoría?');" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline btn-sm" style="color: var(--danger);" title="Eliminar">
                                                🗑️
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 1.5rem;">
            {{ $categorias->links() }}
        </div>
    @endif
</div>
@endsection
