@extends('layouts.app')

@section('title', 'Nueva Categoría')

@section('content')
<div class="container-sm" style="padding: 2rem 0;">
    <div style="margin-bottom: 1.5rem;">
        <a href="{{ route('categorias.index') }}" class="btn btn-secondary btn-sm">
            ← Volver a Categorías
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">➕ Crear Nueva Categoría</h2>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.2rem;">
                    Agrega una categoría para clasificar artículos en la tienda.
                </p>
            </div>
        </div>

        <form action="{{ route('categorias.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nombre" class="form-label">Nombre de la Categoría <span class="required">*</span></label>
                <input type="text" name="nombre" id="nombre" 
                       class="form-control @error('nombre') is-invalid @enderror"
                       value="{{ old('nombre') }}" required autofocus placeholder="Ej. Electrónica">
                @error('nombre')
                    <div class="form-feedback-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="descripcion" class="form-label">Descripción (Opcional)</label>
                <textarea name="descripcion" id="descripcion" rows="3" 
                          class="form-control @error('descripcion') is-invalid @enderror"
                          placeholder="Breve descripción del tipo de productos en esta categoría...">{{ old('descripcion') }}</textarea>
                @error('descripcion')
                    <div class="form-feedback-error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem;">
                <a href="{{ route('categorias.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    💾 Guardar Categoría
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
