<?php

namespace Database\Factories;

use App\Models\Producto;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductoFactory extends Factory
{
    protected $model = Producto::class;

    public function definition(): array
    {
        return [
            'nombre' => $this->faker->words(3, true),
            'descripcion' => $this->faker->paragraph(2),
            'precio' => $this->faker->randomFloat(2, 50, 4500),
            'existencia' => $this->faker->numberBetween(5, 100),
            'fotos' => [],
            'usuario_id' => Usuario::factory()->vendedor(),
        ];
    }
}
