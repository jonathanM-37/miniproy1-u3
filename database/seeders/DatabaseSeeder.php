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
     * Población configurada:
     * - 1 administrador (usuario: admin, clave: nimda)
     * - 2 gerentes
     * - 6 vendedores
     * - 10 compradores
     * - Cada vendedor: mínimo 3 productos (solo productos con imagen real asignada)
     * - Cada producto: al menos 1 categoría
     * - Ventas registradas con comprobantes/tickets y estados
     */
    public function run(): void
    {
        // 1. Sembrar Categorías Base
        $this->call(CategoriaSeeder::class);
        $categorias = Categoria::all();

        // 2. 1 Administrador obligatorio (usuario: admin, clave: nimda)
        Usuario::firstOrCreate(
            ['correo' => 'admin@tienda.com'],
            [
                'nombre' => 'admin',
                'apellidos' => 'Administrador',
                'clave' => Hash::make('nimda'),
                'rol' => 'administrador',
            ]
        );

        // 3. 2 Gerentes obligatorios
        Usuario::firstOrCreate(
            ['correo' => 'gerente@tienda.com'],
            [
                'nombre' => 'Gerente',
                'apellidos' => 'Comercial',
                'clave' => Hash::make('123'),
                'rol' => 'gerente',
            ]
        );

        Usuario::firstOrCreate(
            ['correo' => 'gerente2@tienda.com'],
            [
                'nombre' => 'Mario',
                'apellidos' => 'Sanchez',
                'clave' => Hash::make('123'),
                'rol' => 'gerente',
            ]
        );

        // 4. 6 Vendedores obligatorios
        $vendedorDemo = Usuario::firstOrCreate(
            ['correo' => 'vendedor@tienda.com'],
            [
                'nombre' => 'Carlos',
                'apellidos' => 'Vendedor Pro',
                'clave' => Hash::make('123'),
                'rol' => 'vendedor',
            ]
        );

        $vendedores = collect([$vendedorDemo]);
        $totalVendedoresNecesarios = 6 - $vendedores->count();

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

        // 5. 10 Compradores obligatorios
        $clienteDemo = Usuario::firstOrCreate(
            ['correo' => 'cliente@tienda.com'],
            [
                'nombre' => 'Maria',
                'apellidos' => 'Compradora',
                'clave' => Hash::make('123'),
                'rol' => 'cliente',
            ]
        );

        $compradores = collect([$clienteDemo]);
        $totalCompradoresNecesarios = 10 - $compradores->count();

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

        // 6. Catálogo curado: cada vendedor tiene 3 productos (18 total), cada uno con su imagen real correspondiente
        $catalogoProductos = [
            ['nombre' => 'Teclado Mecánico RGB', 'imagen' => 'productos/teclado.png'],
            ['nombre' => 'Mouse Inalámbrico Ultra', 'imagen' => 'productos/mouse.png'],
            ['nombre' => 'Monitor Curvo 27"', 'imagen' => 'productos/monitor.png'],
            ['nombre' => 'Auriculares Noise Cancelling', 'imagen' => 'productos/audifonos.png'],
            ['nombre' => 'Smartwatch Deportivo', 'imagen' => 'productos/smartwatch.png'],
            ['nombre' => 'Altavoces Bluetooth Hi-Fi', 'imagen' => 'productos/bocinas.png'],
            ['nombre' => 'Lámpara de Escritorio LED', 'imagen' => 'productos/lampara-escritorio.png'],
            ['nombre' => 'Router Wi-Fi 6 Mesh', 'imagen' => 'productos/router-wifi.png'],
            ['nombre' => 'Laptop Gamer Pro', 'imagen' => 'productos/laptop.png'],
        ];

        $todosLosProductos = collect();

        foreach ($vendedores as $vIdx => $vendedor) {
            // Cada vendedor tiene mínimo 3 productos
            $productosParaVendedor = 3;

            for ($p = 0; $p < $productosParaVendedor; $p++) {
                $item = $catalogoProductos[($vIdx * $productosParaVendedor + $p) % count($catalogoProductos)];
                $nombreBase = $item['nombre'];
                $nombreProducto = "{$nombreBase} (Mod. " . ($vIdx + 1) . '-' . ($p + 1) . ')';
                $fotoAsignada = $item['imagen'];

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

                if ($producto->fotos !== [$fotoAsignada]) {
                    $producto->update(['fotos' => [$fotoAsignada]]);
                }

                // Cada producto asociado a al menos 1 categoría
                if ($producto->categorias()->count() === 0 && $categorias->isNotEmpty()) {
                    $numCategorias = rand(1, min(2, $categorias->count()));
                    $categoriasRandom = $categorias->random($numCategorias)->pluck('id')->toArray();
                    $producto->categorias()->sync($categoriasRandom);
                }

                $todosLosProductos->push($producto);
            }
        }

        // 7. Generar Ventas para poblar analíticas del Dashboard
        if (Venta::count() < 15 && $todosLosProductos->isNotEmpty()) {
            foreach ($compradores as $comprador) {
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
