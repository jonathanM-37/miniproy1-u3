<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVentaRequest;
use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class VentaController extends Controller
{
    /**
     * Muestra el listado de ventas.
     * Si es cliente, visualiza sus compras. Si es administrador o gerente, visualiza todas las ventas.
     */
    public function index(): View
    {
        $this->authorize('viewAny', Venta::class);

        $usuario = Auth::user();

        $query = Venta::with(['producto', 'cliente', 'vendedor'])->latest();

        if ($usuario->esCliente()) {
            $query->where('cliente_id', $usuario->id);
        }

        $ventas = $query->paginate(15);

        return view('ventas.index', compact('ventas'));
    }

    /**
     * Muestra el formulario para concretar la compra de un producto.
     */
    public function create(Request $request): View
    {
        $this->authorize('create', Venta::class);

        $productoId = $request->query('producto_id');
        $productoSeleccionado = $productoId ? Producto::with('usuario')->find($productoId) : null;
        $productos = Producto::where('existencia', '>', 0)->orderBy('nombre')->get();

        return view('ventas.create', compact('productos', 'productoSeleccionado'));
    }

    /**
     * Registra la venta y compra, descuenta inventario y registra en ventas.log.
     */
    public function store(StoreVentaRequest $request): RedirectResponse
    {
        $this->authorize('create', Venta::class);

        $producto = Producto::findOrFail($request->producto_id);

        if ($producto->existencia < $request->cantidad) {
            return back()->withInput()->withErrors([
                'cantidad' => 'No hay suficiente existencia en inventario. Solo quedan '.$producto->existencia.' unidades.',
            ]);
        }

        $venta = DB::transaction(function () use ($request, $producto) {
            $subtotal = $producto->precio * $request->cantidad;

            // Descontar inventario
            $producto->decrement('existencia', $request->cantidad);

            return Venta::create([
                'producto_id' => $producto->id,
                'vendedor_id' => $producto->usuario_id,
                'cliente_id' => Auth::id(),
                'fecha' => $request->fecha ? $request->fecha : now(),
                'total' => $subtotal,
            ]);
        });

        // Bitácora obligatoria: Venta creada
        Log::channel('ventas')->info('Venta creada', [
            'venta_id' => $venta->id,
            'producto_id' => $venta->producto_id,
            'producto_nombre' => $producto->nombre,
            'vendedor_id' => $venta->vendedor_id,
            'cliente_id' => $venta->cliente_id,
            'cantidad' => $request->cantidad,
            'total' => $venta->total,
            'fecha' => (string) $venta->fecha,
            'ip' => $request->ip(),
        ]);

        return redirect()->route('ventas.show', $venta)
            ->with('success', '¡Compra realizada con éxito! Su comprobante de venta ha sido generado.');
    }

    /**
     * Muestra el comprobante o detalle de una venta.
     */
    public function show(Venta $venta): View
    {
        $this->authorize('view', $venta);

        $venta->load(['producto.categorias', 'cliente', 'vendedor']);

        return view('ventas.show', compact('venta'));
    }
}
