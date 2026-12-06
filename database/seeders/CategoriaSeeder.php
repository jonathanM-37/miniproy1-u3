<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = [
            [
                'nombre' => 'Electrónica',
                'descripcion' => 'Dispositivos inteligentes, audio, video y accesorios tecnológicos de última generación.',
            ],
            [
                'nombre' => 'Computación',
                'descripcion' => 'Laptops, computadoras de escritorio, componentes de hardware y periféricos.',
            ],
            [
                'nombre' => 'Ropa y Accesorios',
                'descripcion' => 'Prendas de vestir casual, deportiva y accesorios de moda para toda ocasión.',
            ],
            [
                'nombre' => 'Hogar y Oficina',
                'descripcion' => 'Muebles ergonómicos, iluminación moderna y artículos de organización.',
            ],
            [
                'nombre' => 'Videojuegos y Entretenimiento',
                'descripcion' => 'Consolas, videojuegos, mandos y coleccionables para gamers.',
            ],
        ];

        foreach ($categorias as $cat) {
            Categoria::firstOrCreate(
                ['nombre' => $cat['nombre']],
                ['descripcion' => $cat['descripcion']]
            );
        }
    }
}
