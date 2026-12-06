<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos';

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'existencia',
        'usuario_id',
        'fotos',
    ];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'existencia' => 'integer',
            'fotos' => 'array',
        ];
    }

    /**
     * Retorna la URL de la foto principal o la imagen de muestra del disco público.
     */
    public function getFotoPrincipalAttribute(): string
    {
        if (is_array($this->fotos) && count($this->fotos) > 0 && !empty($this->fotos[0])) {
            $foto = $this->fotos[0];
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($foto)) {
                return asset('storage/' . $foto);
            }
        }

        if (\Illuminate\Support\Facades\Storage::disk('public')->exists('productos/sample.png')) {
            return asset('storage/productos/sample.png');
        }

        return 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&auto=format&fit=crop&q=60';
    }

    /**
     * Relación: El producto pertenece a un vendedor (Usuario).
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    /**
     * Alias para claridad semántica: el vendedor.
     */
    public function vendedor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    /**
     * Relación muchos a muchos: Un producto puede pertenecer a muchas categorías.
     */
    public function categorias(): BelongsToMany
    {
        return $this->belongsToMany(Categoria::class, 'categoria_producto', 'producto_id', 'categoria_id')
            ->withTimestamps();
    }

    /**
     * Relación: Un producto puede tener muchas ventas registradas.
     */
    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class, 'producto_id');
    }
}
