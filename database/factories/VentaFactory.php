<?php

namespace Database\Factories;

use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Venta;
use Illuminate\Database\Eloquent\Factories\Factory;

class VentaFactory extends Factory
{
    protected $model = Venta::class;

    public function definition(): array
    {
        $producto = Producto::factory()->create();

        return [
            'producto_id' => $producto->id,
            'vendedor_id' => $producto->usuario_id,
            'cliente_id' => Usuario::factory()->cliente(),
            'fecha' => now(),
            'total' => $producto->precio,
            'ticket' => null,
            'estado' => 'validada',
        ];
    }

    public function validada(): static
    {
        return $this->state(fn () => ['estado' => 'validada']);
    }

    public function pendiente(): static
    {
        return $this->state(fn () => ['estado' => 'pendiente']);
    }
}
