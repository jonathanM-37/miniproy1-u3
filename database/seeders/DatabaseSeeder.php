<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Venta;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Cumple estrictamente con el Requisito 6 de Cambios.txt:
     * - 100 usuarios en total:
     *   * 70 compradores
     *   * 30 vendedores
     * - Cada vendedor: mínimo 3 productos
     * - Cada producto: al menos 1 categoría
     * - Ventas registradas con comprobantes/tickets y estados
     */
    public function run(): void
    {
        // 1. Sembrar Categorías Base
        $this->call(CategoriaSeeder::class);
        $categorias = Categoria::all();

        // 2. Cuentas de Acceso Administrativo y Demo
        $admin = Usuario::firstOrCreate(
            ['correo' => 'admin@tienda.com'],
            [
                'nombre' => 'Administrador',
                'apellidos' => 'General',
                'clave' => Hash::make('123'),
                'rol' => 'administrador',
            ]
        );

        // Cuenta institucional de respaldo
        Usuario::firstOrCreate(
            ['correo' => 'jlopez@tuxtla.tecnm.mx'],
            [
                'nombre' => 'Juan',
                'apellidos' => 'Lopez',
                'clave' => Hash::make('123'),
                'rol' => 'administrador',
            ]
        );

        $gerente = Usuario::firstOrCreate(
            ['correo' => 'gerente@tienda.com'],
            [
                'nombre' => 'Gerente',
                'apellidos' => 'Comercial',
                'clave' => Hash::make('123'),
                'rol' => 'gerente',
            ]
        );

        Usuario::firstOrCreate(
            ['correo' => 'msanchez@tuxtla.tecnm.mx'],
            [
                'nombre' => 'Mario',
                'apellidos' => 'Sanchez',
                'clave' => Hash::make('123'),
                'rol' => 'gerente',
            ]
        );

        // Cuenta demo vendedor
        $vendedorDemo = Usuario::firstOrCreate(
            ['correo' => 'vendedor@tienda.com'],
            [
                'nombre' => 'Carlos',
                'apellidos' => 'Vendedor Pro',
                'clave' => Hash::make('123'),
                'rol' => 'vendedor',
            ]
        );

        // Cuenta demo cliente
        $clienteDemo = Usuario::firstOrCreate(
            ['correo' => 'cliente@tienda.com'],
            [
                'nombre' => 'Maria',
                'apellidos' => 'Compradora',
                'clave' => Hash::make('123'),
                'rol' => 'cliente',
            ]
        );

        // 3. Crear los 30 Vendedores obligatorios
        $vendedores = collect([$vendedorDemo]);
        $totalVendedoresNecesarios = 30 - $vendedores->count();

        for ($i = 1; $i <= $totalVendedoresNecesarios; $i++) {
            $vendedor = Usuario::firstOrCreate(
                ['correo' => "vendedor{$i}@tienda.com"],
                [
                    'nombre' => 'Vendedor',
                    'apellidos' => 'Número ' . $i,
                    'clave' => Hash::make('123'),
                    'rol' => 'vendedor',
                ]
            );
            $vendedores->push($vendedor);
        }

        // 4. Crear los 70 Compradores obligatorios
        $compradores = collect([$clienteDemo]);
        $totalCompradoresNecesarios = 70 - $compradores->count();

        for ($i = 1; $i <= $totalCompradoresNecesarios; $i++) {
            $comprador = Usuario::firstOrCreate(
                ['correo' => "comprador{$i}@tienda.com"],
                [
                    'nombre' => 'Comprador',
                    'apellidos' => 'Cliente ' . $i,
                    'clave' => Hash::make('123'),
                    'rol' => 'cliente',
                ]
            );
            $compradores->push($comprador);
        }

        // 5. Para cada vendedor: mínimo 3 productos, cada uno con al menos 1 categoría
        $catalogoNombres = [
            'Laptop Gamer Pro', 'Teclado Mecánico RGB', 'Mouse Inalámbrico Ultra',
            'Monitor Curvo 27"', 'Auriculares Noise Cancelling', 'Silla Ergonómica Pro',
            'Smartwatch Deportivo', 'Tablet HD 10 Pulgadas', 'Cámara Web Full HD 1080p',
            'Micrófono Condensador USB', 'Disco Duro Externo 2TB', 'Memoria RAM 16GB DDR5',
            'Altavoces Bluetooth Hi-Fi', 'Mochila Antirrobo Ejecutiva', 'Power Bank 20000mAh',
            'Hub USB-C Multipuerto', 'Lámpara de Escritorio LED', 'Gafas de Realidad Virtual',
            'Impresora Multifuncional', 'Router Wi-Fi 6 Mesh', 'Soporte de Aluminio para Laptop',
            'Gabinete ATX Cristal Templado', 'Fuente de Poder 750W Gold', 'Mousepad XXL Gaming',
        ];

        $todosLosProductos = collect();

        $imagenesCatalogo = [
            'productos/sample.png',
            'productos/laptop.png',
            'productos/mouse.png',
            'productos/monitor.png',
        ];

        foreach ($vendedores as $vIdx => $vendedor) {
            // Cada vendedor tiene al menos 3 productos (Requisito 6)
            $productosParaVendedor = 3;

            for ($p = 1; $p <= $productosParaVendedor; $p++) {
                $nombreBase = $catalogoNombres[($vIdx * 3 + $p) % count($catalogoNombres)];
                $nombreProducto = "{$nombreBase} (Mod. " . ($vIdx + 1) . "-{$p})";
                $fotoAsignada = $imagenesCatalogo[($vIdx * 3 + $p) % count($imagenesCatalogo)];

                $producto = Producto::firstOrCreate(
                    ['nombre' => $nombreProducto],
                    [
                        'descripcion' => "Excelente artículo {$nombreBase} garantizado por {$vendedor->nombre_completo}. Alta calidad y soporte directo.",
                        'precio' => round(rand(250, 15000) + (rand(0, 99) / 100), 2),
                        'existencia' => rand(10, 60),
                        'fotos' => [$fotoAsignada],
                        'usuario_id' => $vendedor->id,
                    ]
                );

                // Requisito 6: Cada producto asociado a al menos 1 categoría
                if ($producto->categorias()->count() === 0 && $categorias->isNotEmpty()) {
                    $numCategorias = rand(1, min(2, $categorias->count()));
                    $categoriasRandom = $categorias->random($numCategorias)->pluck('id')->toArray();
                    $producto->categorias()->sync($categoriasRandom);
                }

                $todosLosProductos->push($producto);
            }
        }

        // 6. Generar Ventas para poblar analíticas del Dashboard (Requisito 5)
        // Generar 80 ventas distribuidas entre compradores y productos
        if (Venta::count() < 50 && $todosLosProductos->isNotEmpty()) {
            foreach ($compradores->take(40) as $comprador) {
                $cantVentas = rand(1, 3);
                for ($v = 0; $v < $cantVentas; $v++) {
                    $producto = $todosLosProductos->random();
                    $cantidad = rand(1, 3);
                    $total = $producto->precio * $cantidad;
                    $esValidada = (bool) rand(0, 1);

                    Venta::create([
                        'producto_id' => $producto->id,
                        'vendedor_id' => $producto->usuario_id,
                        'cliente_id' => $comprador->id,
                        'fecha' => now()->subDays(rand(1, 30)),
                        'total' => $total,
                        'ticket' => 'tickets/ticket_demo.png',
                        'estado' => $esValidada ? 'validada' : 'pendiente',
                    ]);
                }
            }
        }
    }
}
