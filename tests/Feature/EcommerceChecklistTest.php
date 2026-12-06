<?php

namespace Tests\Feature;

use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EcommerceChecklistTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 1. Páginas públicas y navegación de usuario anónimo.
     */
    public function test_anonymous_user_can_access_home_and_static_pages(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('TiendaOnline');
        $this->get(route('quienes-somos'))->assertOk()->assertSee('Quiénes Somos');
        $this->get(route('mision-vision'))->assertOk()->assertSee('Misión y Visión');
        $this->get(route('ubicacion'))->assertOk()->assertSee('Ubicación');
        $this->get(route('contacto'))->assertOk()->assertSee('Contáctanos');
    }

    /**
     * 2. Formulario de inicio de sesión.
     */
    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee('Iniciar Sesión');
    }

    /**
     * 3. Validación de datos en inicio de sesión (LoginRequest).
     */
    public function test_login_validation_requires_credentials(): void
    {
        $response = $this->post(route('login.post'), []);

        $response->assertSessionHasErrors(['correo', 'clave']);
    }

    /**
     * 4. Redirección de login por rol: Gerente (con flujo 2FA).
     */
    public function test_gerente_is_redirected_to_gerente_dashboard_on_login(): void
    {
        $gerente = Usuario::factory()->gerente()->create([
            'correo' => 'gerente_test@tuxtla.tecnm.mx',
            'clave' => Hash::make('123'),
        ]);

        $response = $this->post(route('login.post'), [
            'correo' => 'gerente_test@tuxtla.tecnm.mx',
            'clave' => '123',
        ]);

        $response->assertRedirect(route('2fa.show'));
        $codigo = \App\Models\CodigoVerificacion::where('usuario_id', $gerente->id)->first();
        $res2fa = $this->post(route('2fa.verify'), ['codigo' => $codigo->codigo]);

        $this->assertAuthenticatedAs($gerente);
        $res2fa->assertRedirect(route('gerente.dashboard'));
    }

    /**
     * 5. Redirección de login por rol: Administrador (con flujo 2FA).
     */
    public function test_admin_is_redirected_to_admin_dashboard_on_login(): void
    {
        $admin = Usuario::factory()->administrador()->create([
            'correo' => 'admin_test@tuxtla.tecnm.mx',
            'clave' => Hash::make('123'),
        ]);

        $response = $this->post(route('login.post'), [
            'correo' => 'admin_test@tuxtla.tecnm.mx',
            'clave' => '123',
        ]);

        $response->assertRedirect(route('2fa.show'));
        $codigo = \App\Models\CodigoVerificacion::where('usuario_id', $admin->id)->first();
        $res2fa = $this->post(route('2fa.verify'), ['codigo' => $codigo->codigo]);

        $this->assertAuthenticatedAs($admin);
        $res2fa->assertRedirect(route('admin.dashboard'));
    }

    /**
     * 6. Redirección de login por rol: Cliente (con flujo 2FA).
     */
    public function test_cliente_is_redirected_to_cliente_dashboard_on_login(): void
    {
        $cliente = Usuario::factory()->cliente()->create([
            'correo' => 'cliente_test@tuxtla.tecnm.mx',
            'clave' => Hash::make('123'),
        ]);

        $response = $this->post(route('login.post'), [
            'correo' => 'cliente_test@tuxtla.tecnm.mx',
            'clave' => '123',
        ]);

        $response->assertRedirect(route('2fa.show'));
        $codigo = \App\Models\CodigoVerificacion::where('usuario_id', $cliente->id)->first();
        $res2fa = $this->post(route('2fa.verify'), ['codigo' => $codigo->codigo]);

        $this->assertAuthenticatedAs($cliente);
        $res2fa->assertRedirect(route('cliente.dashboard'));
    }

    /**
     * 7. Cerrar sesión.
     */
    public function test_authenticated_user_can_logout(): void
    {
        $user = Usuario::factory()->cliente()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $this->assertGuest();
        $response->assertRedirect(route('home'));
    }

    /**
     * 8. Formulario y validación de registro de usuarios.
     */
    public function test_registration_validation_rules(): void
    {
        $response = $this->post(route('register.post'), [
            'nombre' => '',
            'apellidos' => '',
            'correo' => 'invalid-email',
            'clave' => '12',
            'clave_confirmation' => 'mismatch',
        ]);

        $response->assertSessionHasErrors(['nombre', 'apellidos', 'correo', 'clave']);
    }

    /**
     * 9. Registro asigna rol cliente y redirige a su dashboard.
     */
    public function test_user_can_register_and_defaults_to_cliente_role(): void
    {
        $response = $this->post(route('register.post'), [
            'nombre' => 'Nuevo',
            'apellidos' => 'Cliente',
            'correo' => 'ncliente@tuxtla.tecnm.mx',
            'clave' => '123',
            'clave_confirmation' => '123',
        ]);

        $this->assertDatabaseHas('usuarios', [
            'correo' => 'ncliente@tuxtla.tecnm.mx',
            'rol' => 'cliente',
        ]);

        $user = Usuario::where('correo', 'ncliente@tuxtla.tecnm.mx')->first();
        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('cliente.dashboard'));
    }

    /**
     * 10. Control de acceso por roles en rutas protegidas.
     */
    public function test_clients_cannot_access_usuarios_crud(): void
    {
        $cliente = Usuario::factory()->cliente()->create();

        $crudResponse = $this->actingAs($cliente)->get(route('usuarios.index'));
        $crudResponse->assertStatus(403);
    }

    /**
     * 11. CRUD de Usuarios: Listar usuarios.
     */
    public function test_gerente_can_list_users(): void
    {
        $gerente = Usuario::factory()->gerente()->create();
        $otroUsuario = Usuario::factory()->cliente()->create(['nombre' => 'Usuario', 'apellidos' => 'Observable']);

        $response = $this->actingAs($gerente)->get(route('usuarios.index'));

        $response->assertOk();
        $response->assertSee('Listado de Usuarios (CRUD)');
        $response->assertSee('Usuario Observable');
    }

    /**
     * 12. CRUD de Usuarios: Administrador crea usuario con FormRequest.
     */
    public function test_admin_can_create_user_with_role(): void
    {
        $admin = Usuario::factory()->administrador()->create();

        $response = $this->actingAs($admin)->post(route('usuarios.store'), [
            'nombre' => 'Nuevo',
            'apellidos' => 'Gerente',
            'correo' => 'ngerente@tuxtla.tecnm.mx',
            'rol' => 'gerente',
            'clave' => '123',
        ]);

        $this->assertDatabaseHas('usuarios', [
            'correo' => 'ngerente@tuxtla.tecnm.mx',
            'rol' => 'gerente',
        ]);

        $response->assertRedirect(route('usuarios.index'));
    }

    /**
     * 13. CRUD de Usuarios: Gerente puede editar clientes.
     */
    public function test_gerente_can_update_cliente(): void
    {
        $gerente = Usuario::factory()->gerente()->create();
        $targetUser = Usuario::factory()->cliente()->create([
            'nombre' => 'Nombre',
            'apellidos' => 'Antiguo',
            'correo' => 'antiguo@tuxtla.tecnm.mx',
        ]);

        $response = $this->actingAs($gerente)->put(route('usuarios.update', $targetUser), [
            'nombre' => 'Nombre Modificado',
            'apellidos' => 'Antiguo',
            'correo' => 'modificado@tuxtla.tecnm.mx',
            'rol' => 'cliente',
        ]);

        $this->assertDatabaseHas('usuarios', [
            'id' => $targetUser->id,
            'nombre' => 'Nombre Modificado',
            'correo' => 'modificado@tuxtla.tecnm.mx',
        ]);

        $response->assertRedirect(route('usuarios.index'));
    }

    /**
     * 14. CRUD de Usuarios: Administrador puede eliminar usuario.
     */
    public function test_admin_can_delete_user(): void
    {
        $admin = Usuario::factory()->administrador()->create();
        $targetUser = Usuario::factory()->cliente()->create();

        $response = $this->actingAs($admin)->delete(route('usuarios.destroy', $targetUser));

        $this->assertDatabaseMissing('usuarios', ['id' => $targetUser->id]);
        $response->assertRedirect(route('usuarios.index'));
    }

    /**
     * 15. CRUD de Usuarios: Administrador no puede eliminarse a sí mismo.
     */
    public function test_admin_cannot_delete_themselves(): void
    {
        $admin = Usuario::factory()->administrador()->create();

        $response = $this->actingAs($admin)->delete(route('usuarios.destroy', $admin));

        $response->assertForbidden();
        $this->assertDatabaseHas('usuarios', ['id' => $admin->id]);
    }
}
