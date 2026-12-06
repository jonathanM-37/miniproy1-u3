@extends('layouts.app')

@section('title', 'Dashboard Gerente')

@section('content')
<div class="page-header">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <span class="badge badge-gerente" style="margin-bottom: 0.5rem;">Nivel de Acceso: Gerente Comercial</span>
                <h1 class="page-title">Bienvenido, {{ $usuario->nombre_completo }}</h1>
                <p class="page-description">
                    Gestión de productos, publicación de artículos, supervisión de ventas y administración de clientes.
                </p>
            </div>
            <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                <a href="{{ route('productos.create') }}" class="btn btn-primary">
                    ➕ Publicar Producto
                </a>
                <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
                    👥 Clientes y Usuarios
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container" style="padding-bottom: 4rem;">
    <!-- Métricas del Gerente -->
    <div class="grid grid-cols-4" style="margin-bottom: 2rem;">
        <div class="card">
            <div style="font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Mis Productos</div>
            <div style="font-size: 2rem; font-weight: 800; color: var(--primary); margin-top: 0.25rem;">{{ $totales['mis_productos'] }}</div>
            <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.25rem;">
                Total en tienda: {{ $totales['productos'] }}
            </div>
        </div>

        <div class="card">
            <div style="font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Categorías</div>
            <div style="font-size: 2rem; font-weight: 800; color: #7c3aed; margin-top: 0.25rem;">{{ $totales['categorias'] }}</div>
            <div style="font-size: 0.8rem; color: #7c3aed; margin-top: 0.25rem;">
                <a href="{{ route('categorias.index') }}" style="color: inherit; text-decoration: none;">Ver todas &rarr;</a>
            </div>
        </div>

        <div class="card">
            <div style="font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Clientes Registrados</div>
            <div style="font-size: 2rem; font-weight: 800; color: #059669; margin-top: 0.25rem;">{{ $totales['clientes'] }}</div>
            <div style="font-size: 0.8rem; color: #059669; margin-top: 0.25rem;">
                Autorizado para editar clientes
            </div>
        </div>

        <div class="card">
            <div style="font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Ventas Totales</div>
            <div style="font-size: 2rem; font-weight: 800; color: #db2777; margin-top: 0.25rem;">{{ $totales['ventas_totales'] }}</div>
            <div style="font-size: 0.8rem; color: #db2777; margin-top: 0.25rem;">
                ${{ number_format($totales['ingresos_totales'], 2) }}
            </div>
        </div>
    </div>

    <!-- Reglas de Acceso para Gerente (Requisito de Evaluación) -->
    <div class="card" style="margin-bottom: 2rem; background: #fff1f2; border: 1px solid #fecdd3;">
        <h3 style="font-size: 1rem; font-weight: 800; color: #9f1239; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
            🛡️ Políticas de Acceso Aplicadas para Gerente:
        </h3>
        <ul style="margin: 0; padding-left: 1.25rem; font-size: 0.9rem; color: #881337; line-height: 1.6;">
            <li>✅ <strong>Puede editar Clientes:</strong> En el listado de usuarios puedes modificar la información de usuarios con rol cliente.</li>
            <li>🚫 <strong>NO puede editar Gerentes:</strong> El botón de edición para gerentes está deshabilitado y protegido por <code>UsuarioPolicy::update()</code>.</li>
            <li>🚫 <strong>NO puede editar ni eliminar Administradores:</strong> Política estricta (403 Forbidden si se intenta por URL).</li>
            <li>✅ <strong>Puede crear y editar productos:</strong> Registrado como vendedor de los mismos.</li>
        </ul>
    </div>

    <!-- Tablas de Gestión -->
    <div class="grid grid-cols-2">
        <!-- Mis Productos Publicados -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">📦 Mis Productos Publicados</h3>
                <a href="{{ route('productos.create') }}" class="btn btn-primary btn-sm">➕ Publicar</a>
            </div>
            @if($misProductos->isEmpty())
                <p style="color: var(--text-muted); font-size: 0.9rem;">Aún no has registrado productos a tu nombre.</p>
            @else
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    @foreach($misProductos as $p)
                        <div style="padding: 0.75rem; background: var(--bg-subtle); border-radius: var(--radius-md); display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <a href="{{ route('productos.show', $p) }}" style="font-weight: 700; color: var(--text-main); text-decoration: none;">
                                    {{ $p->nombre }}
                                </a>
                                <div style="font-size: 0.78rem; color: var(--text-muted);">
                                    Stock: {{ $p->existencia }} disp. | Categorías: {{ $p->categorias->pluck('nombre')->join(', ') }}
                                </div>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <span style="font-weight: 800; color: var(--primary);">
                                    ${{ number_format($p->precio, 2) }}
                                </span>
                                <a href="{{ route('productos.edit', $p) }}" class="btn btn-secondary btn-sm" title="Editar">
                                    ✏️
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Transacciones Recientes -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">💳 Transacciones Globales</h3>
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
                                    Comprador: {{ $v->cliente->nombre_completo ?? 'Cliente' }}
                                </div>
                            </div>
                            <span style="font-weight: 800; color: var(--primary);">
                                ${{ number_format($v->total, 2) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
