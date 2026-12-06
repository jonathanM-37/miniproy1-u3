@extends('layouts.app')

@section('title', 'Perfil de ' . $usuario->nombre_completo)

@section('content')
<div class="container" style="padding: 2rem 0;">
    <div style="margin-bottom: 1.5rem;">
        <a href="{{ route('usuarios.index') }}" class="btn btn-secondary btn-sm">
            ← Volver a Usuarios
        </a>
    </div>

    <!-- Perfil del Usuario -->
    <div class="card" style="margin-bottom: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div class="avatar" style="width: 56px; height: 56px; font-size: 1.4rem;">
                    {{ strtoupper(substr($usuario->nombre, 0, 1) . substr($usuario->apellidos, 0, 1)) }}
                </div>
                <div>
                    <h1 style="font-size: 1.6rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.2rem;">
                        {{ $usuario->nombre_completo }}
                    </h1>
                    <div style="color: var(--text-muted); font-family: monospace;">
                        {{ $usuario->correo }}
                    </div>
                </div>
            </div>

            <div style="text-align: right;">
                @php
                    $rol = strtolower($usuario->rol);
                    $bClass = match($rol) {
                        'administrador' => 'badge-administrador',
                        'gerente' => 'badge-gerente',
                        default => 'badge-cliente',
                    };
                @endphp
                <span class="badge {{ $bClass }}" style="font-size: 0.85rem; padding: 0.4rem 0.9rem;">
                    Rol: {{ ucfirst($rol) }}
                </span>
                <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.4rem;">
                    Registrado: {{ $usuario->created_at ? $usuario->created_at->format('d/m/Y') : 'N/D' }}
                </div>
            </div>
        </div>
    </div>

    <!-- 🔗 Demostración de Relación hasManyThrough obligatoria: Usuario -> Productos -> Categorías -->
    <div class="card" style="margin-bottom: 2rem; background: #faf5ff; border: 1px solid #e9d5ff;">
        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem;">
            <span style="font-size: 1.5rem;">🔗</span>
            <h3 style="font-size: 1.15rem; font-weight: 800; color: #581c87; margin: 0;">
                Relación hasManyThrough: Categorías obtenidas mediante Productos
            </h3>
        </div>
        <p style="color: #6b21a8; font-size: 0.9rem; line-height: 1.5; margin-bottom: 1rem;">
            Concepto implementado en <code>Usuario.php</code>: <strong>Usuario &rarr; Productos &rarr; Categorías</strong>.
            Esta sección extrae directamente las categorías correspondientes a los productos que este vendedor ofrece en el catálogo.
        </p>

        @php
            $categoriasDelVendedor = $usuario->productos->flatMap->categorias->unique('id');
        @endphp

        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            @forelse($categoriasDelVendedor as $cat)
                <span class="badge" style="background: #ffffff; color: #7e22ce; border: 1px solid #d8b4fe; font-size: 0.85rem; padding: 0.4rem 0.8rem;">
                    🏷️ {{ $cat->nombre }} ({{ $cat->productos()->where('usuario_id', $usuario->id)->count() }} artículos)
                </span>
            @empty
                <span style="color: var(--text-muted); font-size: 0.88rem;">
                    Este usuario aún no tiene productos asociados a categorías.
                </span>
            @endforelse
        </div>
    </div>

    <div class="grid grid-cols-2">
        <!-- 4️⃣ Relación Usuario -> Productos (hasMany) -->
        <div class="card">
            <h3 style="font-size: 1.1rem; font-weight: 700; color: var(--text-main); margin-bottom: 1rem; display: flex; justify-content: space-between; align-items: center;">
                <span>📦 Productos que vende (hasMany)</span>
                <span class="badge badge-info">{{ $usuario->productos->count() }}</span>
            </h3>

            @if($usuario->productos->isEmpty())
                <p style="color: var(--text-muted); font-size: 0.9rem;">No tiene productos registrados para venta.</p>
            @else
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    @foreach($usuario->productos as $p)
                        <div style="padding: 0.75rem; background: var(--bg-subtle); border-radius: var(--radius-md); display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <a href="{{ route('productos.show', $p) }}" style="font-weight: 700; color: var(--text-main); text-decoration: none;">
                                    {{ $p->nombre }}
                                </a>
                                <div style="font-size: 0.78rem; color: var(--text-muted);">
                                    Stock: {{ $p->existencia }} | Categorías: {{ $p->categorias->pluck('nombre')->join(', ') }}
                                </div>
                            </div>
                            <span style="font-weight: 800; color: var(--primary);">
                                ${{ number_format($p->precio, 2) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- 6️⃣ Relación Usuario -> Ventas (hasMany cliente / vendedor) -->
        <div class="card">
            <h3 style="font-size: 1.1rem; font-weight: 700; color: var(--text-main); margin-bottom: 1rem; display: flex; justify-content: space-between; align-items: center;">
                <span>💳 Actividad de Ventas / Compras</span>
                <span class="badge badge-success">{{ $usuario->ventasComoCliente->count() + $usuario->ventasComoVendedor->count() }} op.</span>
            </h3>

            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <div>
                    <h4 style="font-size: 0.85rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem;">
                        🛒 Compras realizadas como Cliente:
                    </h4>
                    @forelse($usuario->ventasComoCliente->take(4) as $v)
                        <div style="font-size: 0.88rem; padding: 0.4rem 0; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between;">
                            <span>#{{ $v->id }} &bull; {{ $v->producto->nombre ?? 'Producto' }}</span>
                            <strong>${{ number_format($v->total, 2) }}</strong>
                        </div>
                    @empty
                        <p style="color: var(--text-muted); font-size: 0.85rem;">Sin compras registradas.</p>
                    @endforelse
                </div>

                <div>
                    <h4 style="font-size: 0.85rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem;">
                        👔 Ventas generadas como Vendedor:
                    </h4>
                    @forelse($usuario->ventasComoVendedor->take(4) as $v)
                        <div style="font-size: 0.88rem; padding: 0.4rem 0; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between;">
                            <span>#{{ $v->id }} &bull; Cliente: {{ $v->cliente->nombre_completo ?? 'Cliente' }}</span>
                            <strong style="color: var(--success);">${{ number_format($v->total, 2) }}</strong>
                        </div>
                    @empty
                        <p style="color: var(--text-muted); font-size: 0.85rem;">Sin ventas generadas.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
