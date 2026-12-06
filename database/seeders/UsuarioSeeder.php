<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Administrador obligatorio
        Usuario::firstOrCreate(
            ['correo' => 'jlopez@tuxtla.tecnm.mx'],
            [
                'nombre' => 'Juan',
                'apellidos' => 'Lopez',
                'clave' => Hash::make('123'),
                'rol' => 'administrador',
            ]
        );

        // 2. Gerente obligatorio
        Usuario::firstOrCreate(
            ['correo' => 'msanchez@tuxtla.tecnm.mx'],
            [
                'nombre' => 'Mario',
                'apellidos' => 'Sanchez',
                'clave' => Hash::make('123'),
                'rol' => 'gerente',
            ]
        );

        // 3. Clientes obligatorios
        Usuario::firstOrCreate(
            ['correo' => 'mhernandez@tuxtla.tecnm.mx'],
            [
                'nombre' => 'Maria',
                'apellidos' => 'Hernandez',
                'clave' => Hash::make('123'),
                'rol' => 'cliente',
            ]
        );

        Usuario::firstOrCreate(
            ['correo' => 'pmartinez@tuxtla.tecnm.mx'],
            [
                'nombre' => 'Pedro',
                'apellidos' => 'Martinez',
                'clave' => Hash::make('123'),
                'rol' => 'cliente',
            ]
        );
    }
}
