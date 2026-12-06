@extends('layouts.app')

@section('title', 'Crear Cuenta de Cliente')

@section('content')
<div class="container-md">
    <div class="auth-box">
        <div class="auth-header">
            <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">📝</div>
            <h1 class="auth-title">Crear Cuenta de Cliente</h1>
            <p class="auth-subtitle">Regístrate para comprar en TiendaOnline y acceder a tu panel de compras</p>
        </div>

        <form action="{{ route('register.post') }}" method="POST">
            @csrf

            <div class="grid grid-cols-2">
                <!-- Nombre -->
                <div class="form-group">
                    <label for="nombre" class="form-label">Nombre(s) <span class="required">*</span></label>
                    <input type="text" name="nombre" id="nombre" 
                           class="form-control @error('nombre') is-invalid @enderror"
                           value="{{ old('nombre') }}" required autofocus placeholder="Ej. Maria">
                    @error('nombre')
                        <div class="form-feedback-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Apellidos -->
                <div class="form-group">
                    <label for="apellidos" class="form-label">Apellidos <span class="required">*</span></label>
                    <input type="text" name="apellidos" id="apellidos" 
                           class="form-control @error('apellidos') is-invalid @enderror"
                           value="{{ old('apellidos') }}" required placeholder="Ej. Hernandez">
                    @error('apellidos')
                        <div class="form-feedback-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Correo Electrónico -->
            <div class="form-group">
                <label for="correo" class="form-label">Correo Institucional / Electrónico <span class="required">*</span></label>
                <input type="email" name="correo" id="correo" 
                       class="form-control @error('correo') is-invalid @enderror"
                       value="{{ old('correo') }}" required placeholder="ej. mhernandez@tuxtla.tecnm.mx">
                @error('correo')
                    <div class="form-feedback-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="grid grid-cols-2">
                <!-- Contraseña (Clave) -->
                <div class="form-group">
                    <label for="clave" class="form-label">Contraseña <span class="required">*</span></label>
                    <input type="password" name="clave" id="clave" 
                           class="form-control @error('clave') is-invalid @enderror"
                           required placeholder="Mínimo 3 caracteres">
                    <div class="form-hint" style="font-size: 0.8rem; color: var(--text-muted);">Mínimo 3 caracteres</div>
                    @error('clave')
                        <div class="form-feedback-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Confirmar Contraseña -->
                <div class="form-group">
                    <label for="clave_confirmation" class="form-label">Confirmar Contraseña <span class="required">*</span></label>
                    <input type="password" name="clave_confirmation" id="clave_confirmation" 
                           class="form-control" required placeholder="Repite la contraseña">
                </div>
            </div>

            <div style="background: var(--bg-subtle); padding: 0.85rem; border-radius: var(--radius-md); font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.5rem;">
                🛡️ <strong>Rol asignado automáticamente:</strong> Cliente (permitido para ver productos y realizar compras).
            </div>

            <button type="submit" class="btn btn-primary btn-block btn-lg">
                ✨ Completar Registro
            </button>
        </form>

        <div style="text-align: center; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color); font-size: 0.9rem; color: var(--text-muted);">
            ¿Ya tienes una cuenta registrada? 
            <a href="{{ route('login') }}" style="font-weight: 700; color: var(--primary);">
                Inicia sesión aquí
            </a>
        </div>
    </div>
</div>
@endsection
