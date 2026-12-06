<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Venta;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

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
     * Dashboard para el Administrador: control global del sistema.
     */
    public function administrador(Request $request): View
    {
        $usuario = $request->user();

        $totales = [
            'usuarios' => Usuario::count(),
            'productos' => Producto::count(),
            'categorias' => Categoria::count(),
            'ventas' => Venta::count(),
            'ingresos' => Venta::sum('total'),
        ];

        $ultimosUsuarios = Usuario::latest()->take(5)->get();
        $ultimasVentas = Venta::with(['producto', 'cliente', 'vendedor'])->latest()->take(5)->get();
        $ultimosProductos = Producto::with(['categorias', 'usuario'])->latest()->take(5)->get();

        return view('dashboard.administrador', compact('usuario', 'totales', 'ultimosUsuarios', 'ultimasVentas', 'ultimosProductos'));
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
            'ingresos_totales' => Venta::sum('total'),
            'clientes' => Usuario::where('rol', 'cliente')->count(),
        ];

        $ultimasVentas = Venta::with(['producto', 'cliente'])->latest()->take(6)->get();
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
