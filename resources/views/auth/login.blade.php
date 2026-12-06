@extends('layouts.app')

@section('title', 'Iniciar Sesión')

@section('content')
<div class="container-sm">
    <div class="auth-box">
        <div class="auth-header">
            <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🔐</div>
            <h1 class="auth-title">Iniciar Sesión</h1>
            <p class="auth-subtitle">Sistema E-Commerce con Autenticación Manual y Control de Acceso</p>
        </div>

        <!-- Credenciales Rápidas de Prueba -->
        <div class="quick-credentials">
            <div class="quick-credentials-title">⚡ Clic para Autocompletar Cuenta del Sistema:</div>
            <div style="display: flex; gap: 0.4rem; flex-wrap: wrap;">
                <button type="button" class="quick-btn" onclick="fillLogin('admin', 'nimda')">
                    👑 Administrador (admin / nimda)
                </button>
                <button type="button" class="quick-btn" onclick="fillLogin('gerente@tienda.com', '123')">
                    👔 Gerente (gerente@tienda.com)
                </button>
                <button type="button" class="quick-btn" onclick="fillLogin('gerente2@tienda.com', '123')">
                    👔 Gerente 2 (gerente2@tienda.com)
                </button>
                <button type="button" class="quick-btn" onclick="fillLogin('vendedor@tienda.com', '123')">
                    💼 Vendedor (vendedor@tienda.com)
                </button>
                <button type="button" class="quick-btn" onclick="fillLogin('cliente@tienda.com', '123')">
                    🛒 Cliente (cliente@tienda.com)
                </button>
            </div>
        </div>

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="correo" class="form-label">Usuario o Correo Electrónico <span class="required">*</span></label>
                <input type="text" name="correo" id="correo" 
                       class="form-control @error('correo') is-invalid @enderror"
                       value="{{ old('correo', request()->query('correo')) }}" 
                       required autofocus placeholder="ej. admin o cliente@tienda.com">
                @error('correo')
                    <div class="form-feedback-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.4rem;">
                    <label for="clave" class="form-label" style="margin-bottom: 0;">Contraseña (Clave) <span class="required">*</span></label>
                    <span style="font-size: 0.8rem; color: var(--text-muted);">Admin: nimda | Otros: 123</span>
                </div>
                <input type="password" name="clave" id="clave" 
                       class="form-control @error('clave') is-invalid @enderror"
                       required placeholder="Ingresa tu contraseña">
                @error('clave')
                    <div class="form-feedback-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" style="display: flex; align-items: center; justify-content: space-between;">
                <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.88rem; cursor: pointer; color: var(--text-muted);">
                    <input type="checkbox" name="remember" id="remember" style="cursor: pointer;">
                    Recordar mi sesión
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top: 1rem;">
                🚀 Iniciar Sesión (Login Manual)
            </button>
        </form>

        <div style="text-align: center; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color); font-size: 0.9rem; color: var(--text-muted);">
            ¿Aún no tienes cuenta? 
            <a href="{{ route('register') }}" style="font-weight: 700; color: var(--primary);">
                Regístrate aquí gratis
            </a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function fillLogin(correo, clave) {
        document.getElementById('correo').value = correo;
        document.getElementById('clave').value = clave;
    }
</script>
@endsection
