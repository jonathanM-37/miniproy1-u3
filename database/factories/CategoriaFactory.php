<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoriaFactory extends Factory
{
    protected $model = Categoria::class;

    public function definition(): array
    {
        return [
            'nombre' => $this->faker->unique()->randomElement([
                'Electrónica',
                'Computación',
                'Ropa y Calzado',
                'Hogar y Muebles',
                'Deportes y Fitness',
                'Videojuegos y Consolas',
                'Libros y Papelería',
                'Juguetes y Hobbies',
                'Salud y Belleza',
                'Alimentos y Bebidas',
            ]),
            'descripcion' => $this->faker->sentence(10),
        ];
    }
}
