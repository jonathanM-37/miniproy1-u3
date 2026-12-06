@extends('layouts.app')

@section('title', 'Editar Usuario - ' . $usuario->nombre_completo)

@section('content')
<div class="container-md" style="padding: 2rem 0;">
    <div style="margin-bottom: 1.5rem;">
        <a href="{{ route('usuarios.index') }}" class="btn btn-secondary btn-sm">
            ← Volver a Usuarios
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">✏️ Modificar Usuario: {{ $usuario->nombre_completo }}</h2>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.2rem;">
                    Editando cuenta #{{ $usuario->id }} ({{ $usuario->correo }})
                </p>
            </div>
            @php
                $rol = strtolower($usuario->rol);
                $bClass = match($rol) {
                    'administrador' => 'badge-administrador',
                    'gerente' => 'badge-gerente',
                    default => 'badge-cliente',
                };
            @endphp
            <span class="badge {{ $bClass }}">{{ ucfirst($rol) }}</span>
        </div>

        <form action="{{ route('usuarios.update', $usuario) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2">
                <!-- Nombre -->
                <div class="form-group">
                    <label for="nombre" class="form-label">Nombre(s) <span class="required">*</span></label>
                    <input type="text" name="nombre" id="nombre" 
                           class="form-control @error('nombre') is-invalid @enderror"
                           value="{{ old('nombre', $usuario->nombre) }}" required autofocus>
                    @error('nombre')
                        <div class="form-feedback-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Apellidos -->
                <div class="form-group">
                    <label for="apellidos" class="form-label">Apellidos <span class="required">*</span></label>
                    <input type="text" name="apellidos" id="apellidos" 
                           class="form-control @error('apellidos') is-invalid @enderror"
                           value="{{ old('apellidos', $usuario->apellidos) }}" required>
                    @error('apellidos')
                        <div class="form-feedback-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-2">
                <!-- Correo Institucional -->
                <div class="form-group">
                    <label for="correo" class="form-label">Correo Institucional <span class="required">*</span></label>
                    <input type="email" name="correo" id="correo" 
                           class="form-control @error('correo') is-invalid @enderror"
                           value="{{ old('correo', $usuario->correo) }}" required>
                    @error('correo')
                        <div class="form-feedback-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Rol -->
                <div class="form-group">
                    <label for="rol" class="form-label">Rol de Acceso <span class="required">*</span></label>
                    <select name="rol" id="rol" class="form-select @error('rol') is-invalid @enderror" required>
                        <option value="administrador" {{ old('rol', $usuario->rol) === 'administrador' ? 'selected' : '' }}>👑 Administrador</option>
                        <option value="gerente" {{ old('rol', $usuario->rol) === 'gerente' ? 'selected' : '' }}>👔 Gerente</option>
                        <option value="cliente" {{ old('rol', $usuario->rol) === 'cliente' ? 'selected' : '' }}>🛒 Cliente</option>
                    </select>
                    @error('rol')
                        <div class="form-feedback-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Contraseña opcional -->
            <div class="form-group">
                <label for="clave" class="form-label">Nueva Contraseña (Opcional)</label>
                <input type="password" name="clave" id="clave" 
                       class="form-control @error('clave') is-invalid @enderror"
                       placeholder="Dejar en blanco para mantener la contraseña actual">
                <div class="form-hint" style="font-size: 0.8rem; color: var(--text-muted);">Solo escribe si deseas cambiar la contraseña del usuario</div>
                @error('clave')
                    <div class="form-feedback-error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 2rem;">
                <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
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
