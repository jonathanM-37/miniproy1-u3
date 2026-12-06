@extends('layouts.app')

@section('title', 'Verificación de Dos Factores (2FA) - TiendaOnline')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-gradient bg-primary text-white text-center py-4 rounded-top-4">
                <div class="mb-2">
                    <span class="fs-1">🔐</span>
                </div>
                <h4 class="fw-bold mb-1">Verificación de Dos Factores</h4>
                <p class="small text-white-50 mb-0">Paso 2 obligatorio para completar tu inicio de sesión</p>
            </div>

            <div class="card-body p-4 p-md-5">
                <div class="alert alert-info border-0 rounded-3 d-flex align-items-center mb-4">
                    <span class="fs-4 me-3">📩</span>
                    <div class="small">
                        Hemos enviado un código numérico de <strong>6 dígitos</strong> al correo:
                        <br><strong>{{ $correoOculto ?? 'tu cuenta de correo' }}</strong>
                        <div class="text-muted mt-1">El código expirará en <strong>5 minutos</strong>.</div>
                    </div>
                </div>

                @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
                        {{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->has('codigo'))
                    <div class="alert alert-danger rounded-3 mb-4">
                        <strong>⚠️ Error de Verificación:</strong>
                        <div>{{ $errors->first('codigo') }}</div>
                    </div>
                @endif

                <form method="POST" action="{{ route('2fa.verify') }}" novalidate>
                    @csrf

                    <div class="mb-4">
                        <label for="codigo" class="form-label fw-semibold text-center w-100">
                            Ingresa tu código OTP (6 dígitos numéricos)
                        </label>
                        <input type="text"
                               name="codigo"
                               id="codigo"
                               maxlength="6"
                               pattern="[0-9]{6}"
                               inputmode="numeric"
                               autocomplete="one-time-code"
                               placeholder="123456"
                               class="form-control form-control-lg text-center fw-bold fs-2 letter-spacing-lg @error('codigo') is-invalid @enderror"
                               value="{{ old('codigo') }}"
                               required
                               autofocus>
                        @error('codigo')
                            <div class="invalid-feedback text-center">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 mb-3">
                        <button type="submit" class="btn btn-primary btn-lg fw-bold shadow-sm">
                            ✔ Validar Código y Entrar
                        </button>
                    </div>
                </form>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-4">
                    <form method="POST" action="{{ route('2fa.resend') }}">
                        @csrf
                        <button type="submit" class="btn btn-link text-decoration-none p-0 text-primary small">
                            🔄 Reenviar nuevo código
                        </button>
                    </form>

                    <form method="POST" action="{{ route('2fa.cancel') }}">
                        @csrf
                        <button type="submit" class="btn btn-link text-decoration-none p-0 text-danger small">
                            ✖ Cancelar y salir
                        </button>
                    </form>
                </div>
            </div>
            <div class="card-footer bg-light text-center py-3 text-muted small rounded-bottom-4">
                🔒 Seguridad E-Commerce con Autenticación de Dos Factores (2FA)
            </div>
        </div>
    </div>
</div>

<style>
    .letter-spacing-lg {
        letter-spacing: 0.35em;
    }
</style>
@endsection
