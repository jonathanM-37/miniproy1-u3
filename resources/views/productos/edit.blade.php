@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
<div class="container-md" style="padding: 2rem 0;">
    <div style="margin-bottom: 1.5rem;">
        <a href="{{ route('productos.index') }}" class="btn btn-secondary btn-sm">
            ← Volver al Catálogo
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">✏️ Editar Producto: {{ $producto->nombre }}</h2>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.2rem;">
                    Vendedor responsable: <strong>{{ $producto->usuario->nombre_completo ?? 'No asignado' }}</strong>
                </p>
            </div>
            <span class="badge badge-info">ID #{{ $producto->id }}</span>
        </div>

        <form action="{{ route('productos.update', $producto) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Fotos del Producto (Disco Público - Requisito 2) -->
            <div class="form-group">
                <label for="fotos" class="form-label">Fotografías del Producto (Múltiples imágenes - Disco Público)</label>
                @if(is_array($producto->fotos) && count($producto->fotos) > 0)
                    <div style="display: flex; gap: 0.5rem; margin-bottom: 0.75rem; flex-wrap: wrap;">
                        @foreach($producto->fotos as $foto)
                            <div style="position: relative; border: 1px solid var(--border-color); border-radius: 6px; overflow: hidden;">
                                <img src="{{ asset('storage/' . $foto) }}" alt="Foto producto" style="width: 80px; height: 80px; object-fit: cover;">
                            </div>
                        @endforeach
                    </div>
                @endif
                <input type="file" name="fotos[]" id="fotos" multiple accept="image/*"
                       class="form-control @error('fotos') is-invalid @enderror @error('fotos.*') is-invalid @enderror">
                <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.35rem;">
                    Selecciona nuevas fotos para agregar al catálogo del producto.
                </p>
                @error('fotos')
                    <div class="form-feedback-error">{{ $message }}</div>
                @enderror
                @error('fotos.*')
                    <div class="form-feedback-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Nombre -->
            <div class="form-group">
                <label for="nombre" class="form-label">Nombre del Producto <span class="required">*</span></label>
                <input type="text" name="nombre" id="nombre" 
                       class="form-control @error('nombre') is-invalid @enderror"
                       value="{{ old('nombre', $producto->nombre) }}" required autofocus>
                @error('nombre')
                    <div class="form-feedback-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Descripción -->
            <div class="form-group">
                <label for="descripcion" class="form-label">Descripción Detallada <span class="required">*</span></label>
                <textarea name="descripcion" id="descripcion" rows="4" 
                          class="form-control @error('descripcion') is-invalid @enderror"
                          required>{{ old('descripcion', $producto->descripcion) }}</textarea>
                @error('descripcion')
                    <div class="form-feedback-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="grid grid-cols-2">
                <!-- Precio -->
                <div class="form-group">
                    <label for="precio" class="form-label">Precio Unitario ($ MXN) <span class="required">*</span></label>
                    <input type="number" step="0.01" min="0.01" name="precio" id="precio" 
                           class="form-control @error('precio') is-invalid @enderror"
                           value="{{ old('precio', $producto->precio) }}" required>
                    @error('precio')
                        <div class="form-feedback-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Existencia -->
                <div class="form-group">
                    <label for="existencia" class="form-label">Unidades en Existencia (Stock) <span class="required">*</span></label>
                    <input type="number" min="0" name="existencia" id="existencia" 
                           class="form-control @error('existencia') is-invalid @enderror"
                           value="{{ old('existencia', $producto->existencia) }}" required>
                    @error('existencia')
                        <div class="form-feedback-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Categorías Asociadas -->
            <div class="form-group">
                <label class="form-label">Categorías Asociadas (Tabla Pivote: categoria_producto)</label>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 0.6rem; background: var(--bg-subtle); padding: 1rem; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                    @foreach($categorias as $cat)
                        <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; cursor: pointer;">
                            <input type="checkbox" name="categorias[]" value="{{ $cat->id }}" 
                                   {{ (is_array(old('categorias')) && in_array($cat->id, old('categorias'))) || in_array($cat->id, $productoCategorias) ? 'checked' : '' }}
                                   style="cursor: pointer;">
                            <span>{{ $cat->nombre }}</span>
                        </label>
                    @endforeach
                </div>
                @error('categorias')
                    <div class="form-feedback-error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 2rem;">
                <a href="{{ route('productos.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    💾 Actualizar Cambios
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
