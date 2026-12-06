<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vendedor = Usuario::where('correo', 'msanchez@tuxtla.tecnm.mx')->first()
            ?? Usuario::where('rol', 'gerente')->first()
            ?? Usuario::first();

        if (! $vendedor) {
            return;
        }

        $catElectronica = Categoria::where('nombre', 'Electrónica')->first();
        $catComputacion = Categoria::where('nombre', 'Computación')->first();
        $catRopa = Categoria::where('nombre', 'Ropa y Accesorios')->first();
        $catHogar = Categoria::where('nombre', 'Hogar y Oficina')->first();
        $catVideojuegos = Categoria::where('nombre', 'Videojuegos y Entretenimiento')->first();

        $productos = [
            [
                'nombre' => 'Laptop Gamer Pro 16"',
                'descripcion' => 'Procesador de alto rendimiento, 32GB RAM, 1TB SSD NVMe y tarjeta gráfica dedicada RTX 4070.',
                'precio' => 24999.00,
                'existencia' => 15,
                'fotos' => ['productos/laptop.png'],
                'categorias' => array_filter([$catElectronica?->id, $catComputacion?->id, $catVideojuegos?->id]),
            ],
            [
                'nombre' => 'Teclado Mecánico RGB Switch Blue',
                'descripcion' => 'Teclado para gaming y oficina con switches mecánicos táctiles, retroiluminación RGB configurable.',
                'precio' => 1450.50,
                'existencia' => 30,
                'fotos' => ['productos/teclado.png'],
                'categorias' => array_filter([$catComputacion?->id, $catVideojuegos?->id]),
            ],
            [
                'nombre' => 'Auriculares Inalámbricos Noise Cancelling',
                'descripcion' => 'Cancelación activa de ruido, batería de 40 horas, audio de alta fidelidad y micrófono integrado.',
                'precio' => 2890.00,
                'existencia' => 25,
                'fotos' => ['productos/audifonos.png'],
                'categorias' => array_filter([$catElectronica?->id]),
            ],
            [
                'nombre' => 'Silla Ergonómica Ejecutiva Reclinable',
                'descripcion' => 'Soporte lumbar ajustable, reposabrazos 3D y malla transpirable de máxima durabilidad.',
                'precio' => 4200.00,
                'existencia' => 10,
                'fotos' => ['productos/sample.png'],
                'categorias' => array_filter([$catHogar?->id, $catComputacion?->id]),
            ],
            [
                'nombre' => 'Monitor Curvo 27" 165Hz QHD',
                'descripcion' => 'Resolución 2560x1440, panel IPS de alta fidelidad de color, tiempo de respuesta de 1ms.',
                'precio' => 6700.00,
                'existencia' => 18,
                'fotos' => ['productos/monitor.png'],
                'categorias' => array_filter([$catElectronica?->id, $catComputacion?->id]),
            ],
            [
                'nombre' => 'Sudadera Universitaria Premium Tuxtla',
                'descripcion' => 'Algodón 100% orgánico, corte clásico y bordado de alta calidad.',
                'precio' => 650.00,
                'existencia' => 50,
                'fotos' => ['productos/sample.png'],
                'categorias' => array_filter([$catRopa?->id]),
            ],
        ];

        foreach ($productos as $data) {
            $categoriasIds = $data['categorias'];
            unset($data['categorias']);

            $data['usuario_id'] = $vendedor->id;

            $producto = Producto::firstOrCreate(
                ['nombre' => $data['nombre']],
                $data
            );

            if (empty($producto->fotos) || $producto->fotos === ['productos/sample.png']) {
                $producto->update(['fotos' => $data['fotos']]);
            }

            if (! empty($categoriasIds)) {
                $producto->categorias()->sync($categoriasIds);
            }
        }
    }
}
