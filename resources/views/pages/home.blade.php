@extends('layouts.app')

@section('title', 'Bienvenido a TiendaOnline')

@section('content')
    <!-- Hero Principal -->
    <section class="hero">
        <div class="container">
            <span class="badge badge-info" style="margin-bottom: 1rem; font-size: 0.8rem;">
                🚀 Mini Proyecto 2 &bull; Relaciones, Control de Acceso por Roles y Bitácoras
            </span>
            <h1 class="hero-title">
                Comercio Digital con<br>
                <span style="background: linear-gradient(135deg, #4f46e5, #9333ea); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                    Arquitectura Limpia en Laravel
                </span>
            </h1>
            <p class="hero-subtitle">
                Sistema E-Commerce con relaciones Eloquent reales, control de acceso mediante Policies y Gates, validaciones con FormRequest y registro de eventos en bitácoras estructuradas.
            </p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="{{ route('productos.index') }}" class="btn btn-primary btn-lg">
                    📦 Ver Catálogo Completo
                </a>
                <a href="{{ route('categorias.index') }}" class="btn btn-secondary btn-lg">
                    🏷️ Explorar Categorías
                </a>
            </div>
        </div>
    </section>

    <!-- Tarjetas de Acceso Rápido para Pruebas / Demostración TecNM -->
    <section style="padding: 3rem 0; background: white; border-bottom: 1px solid var(--border-color);">
        <div class="container">
            <div style="text-align: center; margin-bottom: 2rem;">
                <span class="badge badge-warning" style="margin-bottom: 0.5rem;">Cuentas Oficiales del Sistema (TecNM Tuxtla)</span>
                <h2 style="font-size: 1.75rem; font-weight: 800; color: var(--text-main);">
                    Acceso Rápido por Rol para Evaluación
                </h2>
                <p style="color: var(--text-muted); max-width: 650px; margin: 0.35rem auto 0;">
                    El sistema cuenta con usuarios precargados mediante <code>UsuarioSeeder</code> con contraseña <code>123</code> para demostrar el cumplimiento de las políticas de acceso:
                </p>
            </div>

            <div class="grid grid-cols-3">
                <!-- Administrador Card -->
                <div class="card" style="border-top: 4px solid #b45309;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <span class="badge badge-administrador">Administrador</span>
                        <span style="font-size: 1.5rem;">👑</span>
                    </div>
                    <h3 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 0.4rem;">Juan Lopez</h3>
                    <p style="color: var(--text-muted); font-size: 0.88rem; margin-bottom: 1rem;">
                        Permisos totales: Crear, editar y eliminar cualquier usuario, administrar categorías y productos.
                    </p>
                    <div style="background: var(--bg-subtle); padding: 0.75rem; border-radius: var(--radius-sm); font-size: 0.85rem; font-family: monospace; margin-bottom: 1rem;">
                        <div><strong>Correo:</strong> jlopez@tuxtla.tecnm.mx</div>
                        <div><strong>Clave:</strong> 123</div>
                    </div>
                    <a href="{{ route('login') }}?correo=jlopez@tuxtla.tecnm.mx" class="btn btn-secondary btn-sm btn-block">
                        Probar como Administrador
                    </a>
                </div>

                <!-- Gerente Card -->
                <div class="card" style="border-top: 4px solid #db2777;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <span class="badge badge-gerente">Gerente</span>
                        <span style="font-size: 1.5rem;">👔</span>
                    </div>
                    <h3 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 0.4rem;">Mario Sanchez</h3>
                    <p style="color: var(--text-muted); font-size: 0.88rem; margin-bottom: 1rem;">
                        Vendedor y supervisor: Puede editar clientes (no gerentes ni admins), publicar y gestionar productos.
                    </p>
                    <div style="background: var(--bg-subtle); padding: 0.75rem; border-radius: var(--radius-sm); font-size: 0.85rem; font-family: monospace; margin-bottom: 1rem;">
                        <div><strong>Correo:</strong> msanchez@tuxtla.tecnm.mx</div>
                        <div><strong>Clave:</strong> 123</div>
                    </div>
                    <a href="{{ route('login') }}?correo=msanchez@tuxtla.tecnm.mx" class="btn btn-secondary btn-sm btn-block">
                        Probar como Gerente
                    </a>
                </div>

                <!-- Cliente Card -->
                <div class="card" style="border-top: 4px solid #059669;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <span class="badge badge-cliente">Cliente</span>
                        <span style="font-size: 1.5rem;">🛒</span>
                    </div>
                    <h3 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 0.4rem;">Maria Hernandez</h3>
                    <p style="color: var(--text-muted); font-size: 0.88rem; margin-bottom: 1rem;">
                        Comprador final: Ver productos y realizar compras. Acceso denegado si intenta editar productos.
                    </p>
                    <div style="background: var(--bg-subtle); padding: 0.75rem; border-radius: var(--radius-sm); font-size: 0.85rem; font-family: monospace; margin-bottom: 1rem;">
                        <div><strong>Correo:</strong> mhernandez@tuxtla.tecnm.mx</div>
                        <div><strong>Clave:</strong> 123</div>
                    </div>
                    <a href="{{ route('login') }}?correo=mhernandez@tuxtla.tecnm.mx" class="btn btn-secondary btn-sm btn-block">
                        Probar como Cliente
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Categorías Destacadas -->
    @if(isset($categorias) && $categorias->isNotEmpty())
    <section style="padding: 3rem 0; background: var(--bg-page);">
        <div class="container">
            <div style="text-align: center; margin-bottom: 2rem;">
                <span class="badge badge-categoria" style="margin-bottom: 0.5rem;">Relación N a N</span>
                <h2 style="font-size: 1.6rem; font-weight: 800;">Categorías del Catálogo</h2>
            </div>

            <div style="display: flex; gap: 0.75rem; justify-content: center; flex-wrap: wrap;">
                @foreach($categorias as $cat)
                    <a href="{{ route('categorias.show', $cat) }}" class="card" style="padding: 0.75rem 1.25rem; text-decoration: none; display: flex; align-items: center; gap: 0.5rem;">
                        <span style="font-weight: 700; color: var(--text-main);">🏷️ {{ $cat->nombre }}</span>
                        <span class="badge badge-info" style="font-size: 0.75rem;">{{ $cat->productos_count }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Catálogo de Productos Reales -->
    <section style="padding: 4rem 0;">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <span class="badge badge-info" style="margin-bottom: 0.5rem;">Inventario Activo</span>
                    <h2 style="font-size: 1.85rem; font-weight: 800;">Productos en Existencia</h2>
                    <p style="color: var(--text-muted);">Artículos disponibles con asignación de vendedor y categorías</p>
                </div>
                <a href="{{ route('productos.index') }}" class="btn btn-primary btn-sm">
                    Ver Catálogo Completo &rarr;
                </a>
            </div>

            <div class="grid grid-cols-4">
                @forelse($productos as $prod)
                    <div class="card" style="display: flex; flex-direction: column; justify-content: space-between; padding: 1.25rem;">
                        <div>
                            <div style="display: flex; gap: 0.25rem; flex-wrap: wrap; margin-bottom: 0.5rem;">
                                @foreach($prod->categorias->take(2) as $c)
                                    <span class="badge badge-categoria" style="font-size: 0.65rem;">{{ $c->nombre }}</span>
                                @endforeach
                            </div>

                            <h4 style="font-size: 1.05rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.35rem;">
                                <a href="{{ route('productos.show', $prod) }}" style="color: inherit; text-decoration: none;">
                                    {{ $prod->nombre }}
                                </a>
                            </h4>

                            <p style="color: var(--text-muted); font-size: 0.82rem; margin-bottom: 0.75rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $prod->descripcion }}
                            </p>

                            <div style="font-size: 0.78rem; color: var(--text-muted); margin-bottom: 0.75rem;">
                                👤 Vendedor: <strong>{{ $prod->usuario->nombre_completo ?? 'N/D' }}</strong>
                            </div>
                        </div>

                        <div>
                            <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 0.75rem; border-top: 1px solid var(--border-color); padding-top: 0.5rem;">
                                <span style="font-size: 1.25rem; font-weight: 800; color: var(--primary);">
                                    ${{ number_format($prod->precio, 2) }}
                                </span>
                                <span class="badge {{ $prod->existencia > 0 ? 'badge-success' : 'badge-danger' }}" style="font-size: 0.7rem;">
                                    {{ $prod->existencia }} disp.
                                </span>
                            </div>

                            <a href="{{ route('productos.show', $prod) }}" class="btn btn-secondary btn-block btn-sm">
                                Ver Detalle
                            </a>
                        </div>
                    </div>
                @empty
                    <div style="grid-column: span 4; text-align: center; padding: 3rem;">
                        <p style="color: var(--text-muted);">Pronto añadiremos productos al catálogo.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
