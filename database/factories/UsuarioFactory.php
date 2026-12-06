<?php

namespace Database\Factories;

use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<Usuario>
 */
class UsuarioFactory extends Factory
{
    protected $model = Usuario::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nombres = ['Juan', 'Mario', 'Maria', 'Pedro'];
        $apellidos = ['Lopez', 'Sanchez', 'Hernandez', 'Martinez'];

        $nombre = $this->faker->randomElement($nombres);
        $apellido = $this->faker->randomElement($apellidos);

        $baseCorreo = strtolower(substr($nombre, 0, 1) . $apellido);
        $correo = $baseCorreo . $this->faker->unique()->numberBetween(1, 9999999) . '@tuxtla.tecnm.mx';

        return [
            'nombre' => $nombre,
            'apellidos' => $apellido,
            'correo' => $correo,
            'clave' => Hash::make('123'),
            'rol' => 'cliente',
        ];
    }

    /**
     * Estado para usuario Administrador.
     */
    public function administrador(): static
    {
        return $this->state(fn (array $attributes) => [
            'rol' => 'administrador',
        ]);
    }

    /**
     * Estado para usuario Gerente.
     */
    public function gerente(): static
    {
        return $this->state(fn (array $attributes) => [
            'rol' => 'gerente',
        ]);
    }

    /**
     * Estado para usuario Cliente / Comprador.
     */
    public function cliente(): static
    {
        return $this->state(fn (array $attributes) => [
            'rol' => 'cliente',
        ]);
    }

    /**
     * Estado para usuario Comprador.
     */
    public function comprador(): static
    {
        return $this->cliente();
    }

    /**
     * Estado para usuario Vendedor.
     */
    public function vendedor(): static
    {
        return $this->state(fn (array $attributes) => [
            'rol' => 'vendedor',
        ]);
    }
}
