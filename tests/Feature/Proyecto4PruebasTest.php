<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Proyecto4PruebasTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Caso 1 (Proy4): Página principal responde correctamente.
     */
    public function test_pagina_principal_responde_correctamente(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /**
     * Caso 2 (Proy4): Página login responde correctamente.
     */
    public function test_pagina_login_responde_correctamente(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    /**
     * Caso 3 (Proy4): Dashboard requiere autenticación.
     */
    public function test_dashboard_requiere_autenticacion(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    /**
     * Caso 4 (Proy4): Login incorrecto muestra error.
     */
    public function test_login_incorrecto_muestra_error(): void
    {
        Usuario::factory()->cliente()->create([
            'correo' => 'usuario@tienda.com',
            'clave' => Hash::make('123'),
        ]);

        $response = $this->post('/login', [
            'correo' => 'correo@incorrecto.com',
            'clave' => 'incorrecto',
        ]);

        $response->assertSessionHasErrors(['correo']);
        $this->assertGuest();
    }

    /**
     * Caso 5 (Proy4): Registro almacenado en base de datos.
     */
    public function test_registro_producto_almacenado_en_base_de_datos(): void
    {
        $admin = Usuario::factory()->administrador()->create();
        $categoria = Categoria::factory()->create();

        $response = $this->actingAs($admin)->post('/productos', [
            'nombre' => 'Teclado Mecánico Prueba CI',
            'descripcion' => 'Teclado mecánico para validación de pruebas automáticas.',
            'precio' => 500,
            'existencia' => 15,
            'categorias' => [$categoria->id],
        ]);

        $response->assertRedirect(route('productos.index'));
        $this->assertDatabaseHas('productos', [
            'nombre' => 'Teclado Mecánico Prueba CI',
            'precio' => 500,
        ]);
    }

    /**
     * Caso 6 (Proy4): Usuario autenticado puede acceder al dashboard.
     */
    public function test_usuario_autenticado_puede_acceder_al_dashboard(): void
    {
        $usuario = Usuario::factory()->cliente()->create();

        $response = $this->actingAs($usuario)
            ->followingRedirects()
            ->get('/dashboard');

        $response->assertStatus(200);
    }
}
