<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'apellidos',
        'correo',
        'clave',
        'rol',
    ];

    protected $hidden = [
        'clave',
        'remember_token',
    ];

    /**
     * Devuelve la contraseña para autenticación (campo 'clave').
     */
    public function getAuthPassword(): string
    {
        return $this->clave;
    }

    /**
     * Atributos casteados.
     */
    protected function casts(): array
    {
        return [
            'clave' => 'hashed',
        ];
    }

    /**
     * Nombre completo del usuario.
     */
    public function getNombreCompletoAttribute(): string
    {
        return trim("{$this->nombre} {$this->apellidos}");
    }

    /**
     * Verifica si el usuario tiene rol de Administrador.
     */
    public function esAdministrador(): bool
    {
        return strtolower($this->rol) === 'administrador';
    }

    /**
     * Verifica si el usuario tiene rol de Gerente.
     */
    public function esGerente(): bool
    {
        return strtolower($this->rol) === 'gerente';
    }

    /**
     * Verifica si el usuario tiene rol de Cliente o Comprador.
     */
    public function esCliente(): bool
    {
        $rol = strtolower($this->rol);
        return $rol === 'cliente' || $rol === 'comprador';
    }

    /**
     * Verifica si el usuario tiene rol de Vendedor.
     */
    public function esVendedor(): bool
    {
        return strtolower($this->rol) === 'vendedor';
    }

    /**
     * Relación: Códigos 2FA generados para este usuario.
     */
    public function codigosVerificacion(): HasMany
    {
        return $this->hasMany(CodigoVerificacion::class, 'usuario_id');
    }

    /**
     * Relación: Un usuario puede vender muchos productos.
     */
    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class, 'usuario_id');
    }
    /**
     * Relación: Ventas realizadas como cliente (compras).
     */
    public function ventasComoCliente(): HasMany
    {
        return $this->hasMany(Venta::class, 'cliente_id');
    }
    /**
     * Relación: Ventas realizadas como vendedor.
     */
    public function ventasComoVendedor(): HasMany
    {
        return $this->hasMany(Venta::class, 'vendedor_id');
    }

    /**
     * Relación hasManyThrough obligatoria:
     * Un usuario Vendedor puede acceder a las Ventas a través de sus Productos.
     * Usuario -> Producto -> Venta
     */
    public function ventasDeMisProductos(): HasManyThrough
    {
        return $this->hasManyThrough(
            Venta::class,
            Producto::class,
            'usuario_id',   // Foreign key en productos
            'producto_id',  // Foreign key en ventas
            'id',           // Local key en usuarios
            'id'            // Local key en productos
        );
    }

    /**
     * Relación hasManyThrough obligatoria:
     * Usuario debe poder obtener Categorías mediante productos.
     * Concepto: Usuario -> Productos -> Categorías.
     */
    public function categorias(): HasManyThrough
    {
        return $this->hasManyThrough(
            Categoria::class,
            Producto::class,
            'usuario_id', // Llave foránea en tabla productos
            'id',         // Llave foránea en tabla destino
            'id',         // Llave local en usuarios
            'id'          // Llave local en productos
        );
    }
}
