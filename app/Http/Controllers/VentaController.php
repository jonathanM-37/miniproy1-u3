<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVentaRequest;
use App\Http\Requests\UpdateVentaRequest;
use App\Mail\VentaValidadaComprador;
use App\Mail\VentaValidadaVendedor;
use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VentaController extends Controller
{
    /**
     * Muestra el listado de ventas.
     * Si es cliente, visualiza únicamente sus compras.
     * Si es vendedor, visualiza ventas de sus productos.
     * Si es administrador o gerente, visualiza todas las ventas.
     */
    public function index(): View
    {
        $this->authorize('viewAny', Venta::class);

        $usuario = Auth::user();

        $query = Venta::with(['producto', 'cliente', 'vendedor'])->latest();

        if ($usuario->esCliente()) {
            $query->where('cliente_id', $usuario->id);
        } elseif ($usuario->esVendedor()) {
            $query->where('vendedor_id', $usuario->id);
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
     * Registra la venta y compra, descuenta inventario,
     * almacena el ticket en disco privado (Storage::disk('private'))
     * y registra en ventas.log.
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

        // Requisito 2: Ticket guardado en disco privado
        $ticketPath = null;
        if ($request->hasFile('ticket')) {
            $ticketPath = $request->file('ticket')->store('tickets', 'private');
        }

        $venta = DB::transaction(function () use ($request, $producto, $ticketPath) {
            $subtotal = $producto->precio * $request->cantidad;

            // Descontar inventario
            $producto->decrement('existencia', $request->cantidad);

            return Venta::create([
                'producto_id' => $producto->id,
                'vendedor_id' => $producto->usuario_id,
                'cliente_id' => Auth::id(),
                'fecha' => $request->fecha ? $request->fecha : now(),
                'total' => $subtotal,
                'ticket' => $ticketPath,
                'estado' => 'pendiente',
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
            'tiene_ticket' => (bool) $ticketPath,
            'fecha' => (string) $venta->fecha,
            'ip' => $request->ip(),
        ]);

        return redirect()->route('ventas.show', $venta)
            ->with('success', '¡Compra realizada con éxito! Su pedido está registrado y pendiente de validación.');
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

    /**
     * Muestra el formulario para editar el estado o ticket de la venta.
     */
    public function edit(Venta $venta): View
    {
        $this->authorize('update', $venta);

        $venta->load(['producto', 'cliente', 'vendedor']);

        return view('ventas.edit', compact('venta'));
    }

    /**
     * Actualiza la información de la venta.
     */
    public function update(UpdateVentaRequest $request, Venta $venta): RedirectResponse
    {
        $this->authorize('update', $venta);

        $estadoAnterior = $venta->estado;
        $datos = ['estado' => $request->estado];

        if ($request->hasFile('ticket')) {
            // Eliminar ticket anterior del disco privado si existe
            if ($venta->ticket && Storage::disk('private')->exists($venta->ticket)) {
                Storage::disk('private')->delete($venta->ticket);
            }
            $datos['ticket'] = $request->file('ticket')->store('tickets', 'private');
        }

        $venta->update($datos);

        // Si se cambia a estado validada, se envían las notificaciones
        if ($estadoAnterior !== 'validada' && $venta->estado === 'validada') {
            $this->enviarNotificacionesValidacion($venta);
        }

        Log::channel('ventas')->info('Venta actualizada', [
            'venta_id' => $venta->id,
            'estado_anterior' => $estadoAnterior,
            'nuevo_estado' => $venta->estado,
            'usuario_id' => Auth::id(),
            'ip' => $request->ip(),
        ]);

        return redirect()->route('ventas.show', $venta)
            ->with('success', 'La venta ha sido actualizada correctamente.');
    }

    /**
     * Elimina el registro de una venta (solo Administrador).
     */
    public function destroy(Venta $venta): RedirectResponse
    {
        $this->authorize('delete', $venta);

        $id = $venta->id;

        // Eliminar ticket de disco privado
        if ($venta->ticket && Storage::disk('private')->exists($venta->ticket)) {
            Storage::disk('private')->delete($venta->ticket);
        }

        $venta->delete();

        Log::channel('ventas')->warning('Venta eliminada', [
            'venta_id' => $id,
            'usuario_id' => Auth::id(),
            'ip' => request()->ip(),
        ]);

        return redirect()->route('ventas.index')
            ->with('info', 'La venta ha sido eliminada del sistema.');
    }

    /**
     * Requisito 3 & 4: Validar Venta por el Gerente.
     * Solo el Gerente puede validar venta.
     * Dispara correos obligatorios:
     * 1. Al Vendedor (con Producto vendido y Datos del comprador)
     * 2. Al Comprador (con Correo del vendedor e Instrucción de contacto)
     */
    public function validar(Venta $venta): RedirectResponse
    {
        $this->authorize('validar', $venta);

        $venta->update(['estado' => 'validada']);

        $this->enviarNotificacionesValidacion($venta);

        Log::channel('ventas')->info('Venta validada por Gerencia', [
            'venta_id' => $venta->id,
            'gerente_id' => Auth::id(),
            'vendedor_id' => $venta->vendedor_id,
            'cliente_id' => $venta->cliente_id,
            'ip' => request()->ip(),
        ]);

        return redirect()->route('ventas.show', $venta)
            ->with('success', '¡Venta validada exitosamente! Se han enviado los correos de confirmación al vendedor y al comprador.');
    }

    /**
     * Requisito 2 & 3: Servir el Ticket desde el disco privado.
     * NO accesible públicamente.
     * Solo el dueño de la venta (comprador/vendedor) o Gerente/Admin pueden ver el ticket.
     */
    /**
     * Requisito 2 & 3: Servir el Ticket desde el disco privado.
     * NO accesible públicamente (requiere autorización previa).
     * Solo el comprador, vendedor asociado, Administrador o Gerente pueden acceder.
     */
    public function ticket(Venta $venta)
    {
        // Requisito 3: Policy específica verTicket
        $this->authorize('verTicket', $venta);

        if (! $venta->ticket || ! Storage::disk('private')->exists($venta->ticket)) {
            abort(404, 'El comprobante/ticket no existe en el almacenamiento privado.');
        }

        $mime = Storage::disk('private')->mimeType($venta->ticket) ?: 'image/png';

        return Storage::disk('private')->response($venta->ticket, basename($venta->ticket), [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . basename($venta->ticket) . '"',
        ]);
    }

    /**
     * Envía los correos de notificación tras validar la venta.
     */
    protected function enviarNotificacionesValidacion(Venta $venta): void
    {
        $venta->loadMissing(['producto', 'cliente', 'vendedor']);

        // 1. Notificación al Vendedor
        if ($venta->vendedor?->correo) {
            try {
                Mail::to($venta->vendedor->correo)->send(new VentaValidadaVendedor($venta));
            } catch (\Throwable $e) {
                Log::channel('ventas')->error('Error enviando correo a vendedor: ' . $e->getMessage(), [
                    'venta_id' => $venta->id,
                ]);
            }
        }

        // 2. Notificación al Comprador
        if ($venta->cliente?->correo) {
            try {
                Mail::to($venta->cliente->correo)->send(new VentaValidadaComprador($venta));
            } catch (\Throwable $e) {
                Log::channel('ventas')->error('Error enviando correo a comprador: ' . $e->getMessage(), [
                    'venta_id' => $venta->id,
                ]);
            }
        }
    }
}
