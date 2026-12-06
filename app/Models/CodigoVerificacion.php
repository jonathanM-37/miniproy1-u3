<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CodigoVerificacion extends Model
{
    use HasFactory;

    protected $table = 'codigos_verificacion';

    protected $fillable = [
        'usuario_id',
        'codigo',
        'expiracion',
    ];

    protected function casts(): array
    {
        return [
            'expiracion' => 'datetime',
        ];
    }

    /**
     * Relación: El código OTP pertenece a un Usuario.
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    /**
     * Determina si el código ya expiró.
     */
    public function haExpirado(): bool
    {
        return $this->expiracion->isPast();
    }
}
