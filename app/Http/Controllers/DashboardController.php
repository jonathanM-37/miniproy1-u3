<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Venta;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DashboardController extends Controller
{
    /**
     * Enrutador central del dashboard según el rol del usuario autenticado.
     */
    public function index(Request $request): RedirectResponse
    {
        /** @var Usuario $usuario */
        $usuario = $request->user();

        return match (strtolower($usuario->rol)) {
            'administrador' => redirect()->route('admin.dashboard'),
            'gerente' => redirect()->route('gerente.dashboard'),
            default => redirect()->route('cliente.dashboard'),
        };
    }

    /**
     * Requisito 3 & 5: Dashboard Administrativo (Solo Administrador)
     * Resuelto EXCLUSIVAMENTE mediante relaciones Eloquent:
     * - hasMany
     * - belongsToMany
     * - hasManyThrough (obligatorio)
     * NO consultas SQL directas, NO DB::raw, NO queries manuales en controller.
     */
    public function administrador(Request $request): View
    {
        // Requisito 3: Solo administrador accede a estadísticas
        Gate::authorize('ver-estadisticas');

        $usuario = $request->user();

        // 1. Total de usuarios
        $totalUsuarios = Usuario::count();

        // 2. Total de vendedores
        $totalVendedores = Usuario::where('rol', 'vendedor')->count();

        // 3. Total de compradores
        $totalCompradores = Usuario::whereIn('rol', ['cliente', 'comprador'])->count();

        // 4. Productos por categoría (usando relación belongsToMany Categoria -> productos)
        $productosPorCategoria = Categoria::withCount('productos')->orderBy('nombre')->get();

        // 5. Producto más vendido (usando relación hasMany Producto -> ventas)
        $productoMasVendido = Producto::withCount('ventas')
            ->with(['usuario', 'categorias'])
            ->orderByDesc('ventas_count')
            ->first();

        // 6. Comprador más frecuente por categoría (usando relaciones Categoria -> productos -> ventas -> cliente)
        $compradorMasFrecuentePorCategoria = Categoria::with(['productos.ventas.cliente'])
            ->get()
            ->map(function (Categoria $cat) {
                // Relación Eloquent: productos -> ventas
                $ventasDeCategoria = $cat->productos->flatMap->ventas;

                $compradorFrecuente = $ventasDeCategoria
                    ->groupBy('cliente_id')
                    ->sortByDesc(fn ($ventas) => $ventas->count())
                    ->first()?->first()?->cliente;

                $totalCompras = $ventasDeCategoria
                    ->where('cliente_id', $compradorFrecuente?->id)
                    ->count();

                return [
                    'categoria' => $cat,
                    'comprador' => $compradorFrecuente,
                    'total_compras' => $totalCompras,
                ];
            });

        // 7. Requisito obligatorio: Uso de hasManyThrough
        // Vendedores con el recuento de ventas de sus productos mediante Usuario::ventasDeMisProductos
        $topVendedores = Usuario::where('rol', 'vendedor')
            ->withCount('ventasDeMisProductos')
            ->orderByDesc('ventas_de_mis_productos_count')
            ->take(5)
            ->get();

        $totales = [
            'usuarios' => $totalUsuarios,
            'vendedores' => $totalVendedores,
            'compradores' => $totalCompradores,
            'productos' => Producto::count(),
            'categorias' => Categoria::count(),
            'ventas' => Venta::count(),
            'ingresos' => Venta::sum('total'),
        ];

        $ultimosUsuarios = Usuario::latest()->take(5)->get();
        $ultimasVentas = Venta::with(['producto', 'cliente', 'vendedor'])->latest()->take(5)->get();
        $ultimosProductos = Producto::with(['categorias', 'usuario'])->latest()->take(5)->get();

        return view('dashboard.administrador', compact(
            'usuario',
            'totales',
            'productosPorCategoria',
            'productoMasVendido',
            'compradorMasFrecuentePorCategoria',
            'topVendedores',
            'ultimosUsuarios',
            'ultimasVentas',
            'ultimosProductos'
        ));
    }

    /**
     * Dashboard específico para el Gerente: administración comercial y catálogo.
     */
    public function gerente(Request $request): View
    {
        $usuario = $request->user();

        $totales = [
            'productos' => Producto::count(),
            'mis_productos' => Producto::where('usuario_id', $usuario->id)->count(),
            'categorias' => Categoria::count(),
            'ventas_totales' => Venta::count(),
            'ventas_pendientes' => Venta::where('estado', 'pendiente')->count(),
            'ventas_validadas' => Venta::where('estado', 'validada')->count(),
            'ingresos_totales' => Venta::sum('total'),
            'clientes' => Usuario::whereIn('rol', ['cliente', 'comprador'])->count(),
        ];

        $ultimasVentas = Venta::with(['producto', 'cliente', 'vendedor'])->latest()->take(8)->get();
        $misProductos = Producto::with('categorias')->where('usuario_id', $usuario->id)->latest()->take(5)->get();

        return view('dashboard.gerente', compact('usuario', 'totales', 'ultimasVentas', 'misProductos'));
    }

    /**
     * Dashboard específico para el Cliente: catálogo, compras y estado de pedidos.
     */
    public function cliente(Request $request): View
    {
        $usuario = $request->user();

        $misCompras = Venta::with(['producto.categorias', 'vendedor'])
            ->where('cliente_id', $usuario->id)
            ->latest()
            ->take(5)
            ->get();

        $gastoTotal = Venta::where('cliente_id', $usuario->id)->sum('total');
        $comprasTotales = Venta::where('cliente_id', $usuario->id)->count();

        $productosDestacados = Producto::with('categorias')
            ->where('existencia', '>', 0)
            ->latest()
            ->take(4)
            ->get();

        return view('dashboard.cliente', compact('usuario', 'misCompras', 'gastoTotal', 'comprasTotales', 'productosDestacados'));
    }

    /**
     * Dashboard para compatibilidad de Empleado si se requiere.
     */
    public function empleado(Request $request): View
    {
        return $this->gerente($request);
    }
}
