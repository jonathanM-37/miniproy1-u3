<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Venta extends Model
{
    use HasFactory;

    protected $table = 'ventas';

    protected $fillable = [
        'producto_id',
        'vendedor_id',
        'cliente_id',
        'fecha',
        'total',
        'ticket',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'datetime',
            'total' => 'decimal:2',
        ];
    }

    /**
     * Determina si la venta ha sido validada por un gerente.
     */
    public function estaValidada(): bool
    {
        return strtolower($this->estado ?? '') === 'validada';
    }

    /**
     * Determina si la venta cuenta con comprobante de pago/ticket.
     */
    public function tieneTicket(): bool
    {
        return !empty($this->ticket);
    }

    /**
     * Relación: La venta pertenece a un Producto.
     */
    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    /**
     * Relación: La venta pertenece a un Cliente (Usuario).
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'cliente_id');
    }

    /**
     * Relación: La venta pertenece a un Vendedor (Usuario).
     */
    public function vendedor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'vendedor_id');
    }
}
