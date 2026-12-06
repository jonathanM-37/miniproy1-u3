@extends('layouts.app')

@section('title', 'Panel de Control Administrador')

@section('content')
<div class="page-header">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <span class="badge badge-administrador" style="margin-bottom: 0.5rem;">Panel de Control Total</span>
                <h1 class="page-title">Bienvenido, {{ $usuario->nombre_completo }}</h1>
                <p class="page-description">
                    Supervisión integral del sistema E-Commerce: usuarios, catálogo, transacciones y bitácoras del sistema.
                </p>
            </div>
            <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                <a href="{{ route('usuarios.index') }}" class="btn btn-primary">
                    👥 Gestionar Usuarios
                </a>
                <a href="{{ route('productos.create') }}" class="btn btn-secondary">
                    ➕ Nuevo Producto
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container" style="padding-bottom: 4rem;">
    <!-- Métricas Generales del Sistema -->
    <div class="grid grid-cols-4" style="margin-bottom: 2rem;">
        <div class="card" style="padding: 1.25rem;">
            <div style="font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Usuarios Registrados</div>
            <div style="font-size: 2rem; font-weight: 800; color: var(--text-main); margin-top: 0.25rem;">{{ $totales['usuarios'] }}</div>
            <div style="font-size: 0.8rem; color: var(--primary); margin-top: 0.25rem;">
                <a href="{{ route('usuarios.index') }}" style="color: inherit; text-decoration: none;">Ver todos &rarr;</a>
            </div>
        </div>

        <div class="card" style="padding: 1.25rem;">
            <div style="font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Productos en Catálogo</div>
            <div style="font-size: 2rem; font-weight: 800; color: #2563eb; margin-top: 0.25rem;">{{ $totales['productos'] }}</div>
            <div style="font-size: 0.8rem; color: #2563eb; margin-top: 0.25rem;">
                <a href="{{ route('productos.index') }}" style="color: inherit; text-decoration: none;">Explorar catálogo &rarr;</a>
            </div>
        </div>

        <div class="card" style="padding: 1.25rem;">
            <div style="font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Categorías Activas</div>
            <div style="font-size: 2rem; font-weight: 800; color: #7c3aed; margin-top: 0.25rem;">{{ $totales['categorias'] }}</div>
            <div style="font-size: 0.8rem; color: #7c3aed; margin-top: 0.25rem;">
                <a href="{{ route('categorias.index') }}" style="color: inherit; text-decoration: none;">Ver categorías &rarr;</a>
            </div>
        </div>

        <div class="card" style="padding: 1.25rem;">
            <div style="font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Total Transacciones</div>
            <div style="font-size: 2rem; font-weight: 800; color: #059669; margin-top: 0.25rem;">{{ $totales['ventas'] }}</div>
            <div style="font-size: 0.8rem; color: #059669; margin-top: 0.25rem;">
                Ingresos: ${{ number_format($totales['ingresos'], 2) }}
            </div>
        </div>
    </div>

    <!-- Bitácoras del Sistema (Requisito 9️⃣) -->
    <div class="card" style="margin-bottom: 2rem; background: #f8fafc; border: 1px solid var(--border-color);">
        <div class="card-header">
            <div>
                <h3 class="card-title" style="display: flex; align-items: center; gap: 0.5rem;">
                    📄 Bitácoras del Sistema (Log Channels)
                </h3>
                <p style="color: var(--text-muted); font-size: 0.88rem; margin-top: 0.2rem;">
                    Archivos de registro estructurado configurados en <code>config/logging.php</code> mediante <code>Log::channel()</code>.
                </p>
            </div>
            <span class="badge badge-info">Auditoría AAA</span>
        </div>

        <div class="grid grid-cols-3" style="gap: 1rem;">
            <div style="background: white; padding: 1rem; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                <div style="font-weight: 700; font-size: 0.95rem; color: var(--text-main); margin-bottom: 0.25rem;">
                    🔐 Autenticación
                </div>
                <code style="font-size: 0.8rem; color: var(--primary); display: block; margin-bottom: 0.5rem;">
                    storage/logs/autenticacion.log
                </code>
                <p style="font-size: 0.8rem; color: var(--text-muted); margin: 0;">
                    Registra eventos de: Login exitoso, Login incorrecto y Logout con IP y usuario.
                </p>
            </div>

            <div style="background: white; padding: 1rem; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                <div style="font-weight: 700; font-size: 0.95rem; color: var(--text-main); margin-bottom: 0.25rem;">
                    📦 Productos
                </div>
                <code style="font-size: 0.8rem; color: var(--primary); display: block; margin-bottom: 0.5rem;">
                    storage/logs/productos.log
                </code>
                <p style="font-size: 0.8rem; color: var(--text-muted); margin: 0;">
                    Registra operaciones CRUD: Crear producto, Editar producto y Eliminar producto.
                </p>
            </div>

            <div style="background: white; padding: 1rem; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                <div style="font-weight: 700; font-size: 0.95rem; color: var(--text-main); margin-bottom: 0.25rem;">
                    💳 Ventas
                </div>
                <code style="font-size: 0.8rem; color: var(--primary); display: block; margin-bottom: 0.5rem;">
                    storage/logs/ventas.log
                </code>
                <p style="font-size: 0.8rem; color: var(--text-muted); margin: 0;">
                    Registra cada venta generada con producto, cliente, vendedor, total y fecha.
                </p>
            </div>
        </div>
    </div>

    <!-- Actividad Reciente del Sistema -->
    <div class="grid grid-cols-2">
        <!-- Últimas Ventas -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">💳 Transacciones Recientes</h3>
                <a href="{{ route('ventas.index') }}" class="btn btn-secondary btn-sm">Ver todas</a>
            </div>
            @if($ultimasVentas->isEmpty())
                <p style="color: var(--text-muted); font-size: 0.9rem;">Sin ventas registradas.</p>
            @else
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    @foreach($ultimasVentas as $v)
                        <div style="padding: 0.75rem; background: var(--bg-subtle); border-radius: var(--radius-md); display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <a href="{{ route('ventas.show', $v) }}" style="font-weight: 700; color: var(--text-main); text-decoration: none;">
                                    #{{ $v->id }} &bull; {{ $v->producto->nombre ?? 'Producto' }}
                                </a>
                                <div style="font-size: 0.8rem; color: var(--text-muted);">
                                    Cliente: {{ $v->cliente->nombre_completo ?? 'N/D' }} | Vendedor: {{ $v->vendedor->nombre_completo ?? 'N/D' }}
                                </div>
                            </div>
                            <span style="font-weight: 800; color: var(--primary); font-size: 1.1rem;">
                                ${{ number_format($v->total, 2) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Últimos Usuarios -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">👥 Usuarios Recientemente Registrados</h3>
                <a href="{{ route('usuarios.index') }}" class="btn btn-secondary btn-sm">CRUD Completo</a>
            </div>
            @if($ultimosUsuarios->isEmpty())
                <p style="color: var(--text-muted); font-size: 0.9rem;">Sin usuarios registrados.</p>
            @else
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    @foreach($ultimosUsuarios as $u)
                        <div style="padding: 0.75rem; background: var(--bg-subtle); border-radius: var(--radius-md); display: flex; justify-content: space-between; align-items: center;">
                            <div style="display: flex; align-items: center; gap: 0.6rem;">
                                <div class="avatar" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                    {{ strtoupper(substr($u->nombre, 0, 1) . substr($u->apellidos, 0, 1)) }}
                                </div>
                                <div>
                                    <div style="font-weight: 700; font-size: 0.9rem; color: var(--text-main);">
                                        {{ $u->nombre_completo }}
                                    </div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted); font-family: monospace;">
                                        {{ $u->correo }}
                                    </div>
                                </div>
                            </div>
                            <span class="badge {{ $u->rol === 'administrador' ? 'badge-administrador' : ($u->rol === 'gerente' ? 'badge-gerente' : 'badge-cliente') }}">
                                {{ ucfirst($u->rol) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
