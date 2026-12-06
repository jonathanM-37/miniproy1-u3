<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    /**
     * Muestra la lista de productos con sus relaciones eager loaded.
     */
    public function index(): View
    {
        $this->authorize('viewAny', Producto::class);

        $productos = Producto::with(['categorias', 'usuario'])
            ->latest()
            ->paginate(12);

        return view('productos.index', compact('productos'));
    }

    /**
     * Muestra el formulario para crear un producto.
     */
    public function create(): View
    {
        $this->authorize('create', Producto::class);

        $categorias = Categoria::orderBy('nombre')->get();

        return view('productos.create', compact('categorias'));
    }

    /**
     * Almacena un producto recién creado usando validación externa FormRequest.
     * Almacena múltiples fotos en el disco público (Storage::disk('public')).
     * Registra el evento en bitácora productos.log.
     */
    public function store(StoreProductoRequest $request): RedirectResponse
    {
        $this->authorize('create', Producto::class);

        $fotosRutas = [];
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $foto) {
                // Requisito 2: Guardarse en disco público
                $ruta = $foto->store('productos', 'public');
                $fotosRutas[] = $ruta;
            }
        }

        $producto = Producto::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'existencia' => $request->existencia,
            'usuario_id' => Auth::id(), // El vendedor es el usuario autenticado
            'fotos' => $fotosRutas,
        ]);

        if ($request->has('categorias')) {
            $producto->categorias()->sync($request->categorias);
        }

        // Bitácora obligatoria: Crear producto
        Log::channel('productos')->info('Producto creado', [
            'producto_id' => $producto->id,
            'nombre' => $producto->nombre,
            'precio' => $producto->precio,
            'existencia' => $producto->existencia,
            'total_fotos' => count($fotosRutas),
            'usuario_id' => Auth::id(),
            'ip' => $request->ip(),
        ]);

        return redirect()->route('productos.index')
            ->with('success', 'Producto creado exitosamente con sus fotos y categorías.');
    }

    /**
     * Muestra los detalles de un producto y su vendedor.
     */
    public function show(Producto $producto): View
    {
        $this->authorize('view', $producto);

        $producto->load(['categorias', 'usuario', 'ventas']);

        return view('productos.show', compact('producto'));
    }

    /**
     * Muestra el formulario de edición de un producto.
     * Si un usuario no autorizado (ej. Cliente) entra, la Policy deniega el acceso (403).
     */
    public function edit(Producto $producto): View
    {
        $this->authorize('update', $producto);

        $categorias = Categoria::orderBy('nombre')->get();
        $productoCategorias = $producto->categorias->pluck('id')->toArray();

        return view('productos.edit', compact('producto', 'categorias', 'productoCategorias'));
    }

    /**
     * Actualiza el producto usando UpdateProductoRequest y registra en bitácora.
     */
    public function update(UpdateProductoRequest $request, Producto $producto): RedirectResponse
    {
        $this->authorize('update', $producto);

        $fotosRutas = is_array($producto->fotos) ? $producto->fotos : [];
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $foto) {
                // Requisito 2: Guardarse en disco público
                $ruta = $foto->store('productos', 'public');
                $fotosRutas[] = $ruta;
            }
        }

        $producto->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'existencia' => $request->existencia,
            'fotos' => $fotosRutas,
        ]);

        if ($request->has('categorias')) {
            $producto->categorias()->sync($request->categorias);
        }

        // Bitácora obligatoria: Editar producto
        Log::channel('productos')->info('Producto editado', [
            'producto_id' => $producto->id,
            'nombre' => $producto->nombre,
            'precio' => $producto->precio,
            'existencia' => $producto->existencia,
            'total_fotos' => count($fotosRutas),
            'usuario_id' => Auth::id(),
            'ip' => $request->ip(),
        ]);

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    /**
     * Elimina el producto y registra en bitácora productos.log.
     */
    public function destroy(Producto $producto): RedirectResponse
    {
        $this->authorize('delete', $producto);

        $id = $producto->id;
        $nombre = $producto->nombre;

        $producto->delete();

        // Bitácora obligatoria: Eliminar producto
        Log::channel('productos')->warning('Producto eliminado', [
            'producto_id' => $id,
            'nombre' => $nombre,
            'usuario_id' => Auth::id(),
            'ip' => request()->ip(),
        ]);

        return redirect()->route('productos.index')
            ->with('info', 'El producto ha sido eliminado del catálogo.');
    }
}
