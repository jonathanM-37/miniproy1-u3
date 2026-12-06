@extends('layouts.app')

@section('title', 'Crear Usuario - Administrador')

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
                <h2 class="card-title">➕ Crear Nuevo Usuario en el Sistema</h2>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.2rem;">
                    Acción autorizada exclusivamente para usuarios con rol de <strong>Administrador</strong>.
                </p>
            </div>
            <span class="badge badge-administrador">Administrador</span>
        </div>

        <form action="{{ route('usuarios.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-2">
                <!-- Nombre -->
                <div class="form-group">
                    <label for="nombre" class="form-label">Nombre(s) <span class="required">*</span></label>
                    <input type="text" name="nombre" id="nombre" 
                           class="form-control @error('nombre') is-invalid @enderror"
                           value="{{ old('nombre') }}" required autofocus placeholder="Ej. Juan">
                    @error('nombre')
                        <div class="form-feedback-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Apellidos -->
                <div class="form-group">
                    <label for="apellidos" class="form-label">Apellidos <span class="required">*</span></label>
                    <input type="text" name="apellidos" id="apellidos" 
                           class="form-control @error('apellidos') is-invalid @enderror"
                           value="{{ old('apellidos') }}" required placeholder="Ej. Lopez">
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
                           value="{{ old('correo') }}" required placeholder="ej. jlopez@tuxtla.tecnm.mx">
                    <div class="form-hint" style="font-size: 0.8rem; color: var(--text-muted);">Formato TecNM: inicial + apellido + @tuxtla.tecnm.mx</div>
                    @error('correo')
                        <div class="form-feedback-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Rol -->
                <div class="form-group">
                    <label for="rol" class="form-label">Rol de Acceso <span class="required">*</span></label>
                    <select name="rol" id="rol" class="form-select @error('rol') is-invalid @enderror" required>
                        <option value="">-- Selecciona un rol --</option>
                        <option value="administrador" {{ old('rol') === 'administrador' ? 'selected' : '' }}>👑 Administrador (Acceso y gestión total)</option>
                        <option value="gerente" {{ old('rol') === 'gerente' ? 'selected' : '' }}>👔 Gerente (Venta y edición de clientes)</option>
                        <option value="cliente" {{ old('rol') === 'cliente' ? 'selected' : '' }}>🛒 Cliente (Ver catálogo y compras)</option>
                    </select>
                    @error('rol')
                        <div class="form-feedback-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Contraseña -->
            <div class="form-group">
                <label for="clave" class="form-label">Contraseña de Acceso (Clave) <span class="required">*</span></label>
                <input type="password" name="clave" id="clave" 
                       class="form-control @error('clave') is-invalid @enderror"
                       value="{{ old('clave', '123') }}" required placeholder="Mínimo 3 caracteres">
                <div class="form-hint" style="font-size: 0.8rem; color: var(--text-muted);">Contraseña sugerida por defecto: 123</div>
                @error('clave')
                    <div class="form-feedback-error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 2rem;">
                <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    💾 Guardar Usuario
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
