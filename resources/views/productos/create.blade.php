@extends('layouts.app')

@section('title', 'Publicar Producto')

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
                <h2 class="card-title">➕ Publicar Nuevo Producto</h2>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.2rem;">
                    El producto quedará registrado a nombre de: <strong>{{ Auth::user()->nombre_completo }}</strong> (Vendedor)
                </p>
            </div>
            <span class="badge badge-gerente">{{ ucfirst(Auth::user()->rol) }}</span>
        </div>

        <form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Fotos del Producto (Disco Público - Requisito 2) -->
            <div class="form-group">
                <label for="fotos" class="form-label">Fotografías del Producto (Múltiples imágenes - Disco Público)</label>
                <input type="file" name="fotos[]" id="fotos" multiple accept="image/*"
                       class="form-control @error('fotos') is-invalid @enderror @error('fotos.*') is-invalid @enderror">
                <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.35rem;">
                    Formatos permitidos: JPG, PNG, WEBP. Puedes seleccionar varias imágenes a la vez. Se almacenarán en el disco público.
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
                       value="{{ old('nombre') }}" required autofocus placeholder="Ej. Laptop Ultra Slim Pro 15">
                @error('nombre')
                    <div class="form-feedback-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Descripción -->
            <div class="form-group">
                <label for="descripcion" class="form-label">Descripción Detallada <span class="required">*</span></label>
                <textarea name="descripcion" id="descripcion" rows="4" 
                          class="form-control @error('descripcion') is-invalid @enderror"
                          required placeholder="Detalla las características principales del producto...">{{ old('descripcion') }}</textarea>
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
                           value="{{ old('precio') }}" required placeholder="0.00">
                    @error('precio')
                        <div class="form-feedback-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Existencia -->
                <div class="form-group">
                    <label for="existencia" class="form-label">Unidades en Existencia (Stock) <span class="required">*</span></label>
                    <input type="number" min="0" name="existencia" id="existencia" 
                           class="form-control @error('existencia') is-invalid @enderror"
                           value="{{ old('existencia', 10) }}" required placeholder="10">
                    @error('existencia')
                        <div class="form-feedback-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Categorías (Relación Muchos a Muchos con tabla pivote categoria_producto) -->
            <div class="form-group">
                <label class="form-label">Categorías Asociadas (Muchos a Muchos) <span class="required">*</span></label>
                <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.75rem;">
                    Selecciona una o más categorías a las que pertenece este artículo:
                </p>

                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 0.6rem; background: var(--bg-subtle); padding: 1rem; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                    @foreach($categorias as $cat)
                        <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; cursor: pointer;">
                            <input type="checkbox" name="categorias[]" value="{{ $cat->id }}" 
                                   {{ is_array(old('categorias')) && in_array($cat->id, old('categorias')) ? 'checked' : '' }}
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
                    💾 Guardar y Publicar Producto
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
