<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Venta;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class MiniProyecto2Test extends TestCase
{
    use RefreshDatabase;

    /**
     * 1️⃣ Modelo Usuario y Autenticación:
     * - Debe heredar de Authenticatable.
     * - Debe contener nombre, apellidos, correo, clave, rol.
     * - config/auth.php debe apuntar a App\Models\Usuario::class.
     */
    public function test_usuario_model_inherits_authenticatable_and_provider_configured(): void
    {
        $this->assertTrue(is_subclass_of(Usuario::class, Authenticatable::class));
        $this->assertEquals(Usuario::class, config('auth.providers.users.model'));

        $usuario = Usuario::create([
            'nombre' => 'Juan',
            'apellidos' => 'Lopez',
            'correo' => 'jlopez_test@tuxtla.tecnm.mx',
            'clave' => Hash::make('123'),
            'rol' => 'administrador',
        ]);

        $this->assertDatabaseHas('usuarios', [
            'correo' => 'jlopez_test@tuxtla.tecnm.mx',
            'rol' => 'administrador',
        ]);
        $this->assertEquals('123', Hash::check('123', $usuario->getAuthPassword()) ? '123' : '');
    }

    /**
     * 2️⃣ Login Manual:
     * - Auth::attempt() con correo y clave.
     * - Login correcto genera log en autenticacion.log y redirige.
     * - Login incorrecto falla y genera log warning en autenticacion.log.
     */
    public function test_manual_login_successful_and_failed_with_logging(): void
    {
        $usuario = Usuario::factory()->administrador()->create([
            'correo' => 'admin_login@tuxtla.tecnm.mx',
            'clave' => Hash::make('123'),
        ]);

        // Login incorrecto
        $badResponse = $this->post(route('login.post'), [
            'correo' => 'admin_login@tuxtla.tecnm.mx',
            'clave' => 'clave_erronea',
        ]);
        $badResponse->assertSessionHasErrors(['correo']);
        $this->assertGuest();

        // Login correcto (fase 1: redirección a verificación 2FA obligatoria)
        $response = $this->post(route('login.post'), [
            'correo' => 'admin_login@tuxtla.tecnm.mx',
            'clave' => '123',
        ]);
        $this->assertGuest();
        $response->assertRedirect(route('2fa.show'));

        // Fase 2: Validación de código 2FA
        $codigo = \App\Models\CodigoVerificacion::where('usuario_id', $usuario->id)->first();
        $this->assertNotNull($codigo);

        $res2fa = $this->post(route('2fa.verify'), [
            'codigo' => $codigo->codigo,
        ]);
        $this->assertAuthenticatedAs($usuario);
        $res2fa->assertRedirect(route('admin.dashboard'));

        // Verificar existencia de bitácora
        $this->assertTrue(File::exists(storage_path('logs/autenticacion.log')));
    }

    /**
     * 3️⃣ Policies y Reglas de Acceso:
     * - Cliente intenta editar producto -> Acceso Denegado (403).
     * - Gerente puede editar clientes.
     * - Gerente NO puede editar gerentes ni administradores (403).
     * - Solo Administrador puede eliminar usuarios.
     */
    public function test_policies_and_access_rules(): void
    {
        $admin = Usuario::factory()->administrador()->create();
        $gerente = Usuario::factory()->gerente()->create();
        $otroGerente = Usuario::factory()->gerente()->create();
        $cliente = Usuario::factory()->cliente()->create();

        $producto = Producto::factory()->create(['usuario_id' => $gerente->id]);

        // Cliente intentando editar producto -> 403 Forbidden (Requisito 3️⃣)
        $clienteEditProducto = $this->actingAs($cliente)->get(route('productos.edit', $producto));
        $clienteEditProducto->assertForbidden();

        // Gerente editando cliente -> Permitido (200)
        $gerenteEditCliente = $this->actingAs($gerente)->get(route('usuarios.edit', $cliente));
        $gerenteEditCliente->assertOk();

        // Gerente intentando editar otro gerente -> 403 Forbidden
        $gerenteEditGerente = $this->actingAs($gerente)->get(route('usuarios.edit', $otroGerente));
        $gerenteEditGerente->assertForbidden();

        // Gerente intentando editar admin -> 403 Forbidden
        $gerenteEditAdmin = $this->actingAs($gerente)->get(route('usuarios.edit', $admin));
        $gerenteEditAdmin->assertForbidden();

        // Gerente intentando eliminar usuario -> 403 Forbidden
        $gerenteDeleteUser = $this->actingAs($gerente)->delete(route('usuarios.destroy', $cliente));
        $gerenteDeleteUser->assertForbidden();

        // Admin eliminando cliente -> Permitido y redirige
        $adminDeleteUser = $this->actingAs($admin)->delete(route('usuarios.destroy', $cliente));
        $adminDeleteUser->assertRedirect(route('usuarios.index'));
        $this->assertDatabaseMissing('usuarios', ['id' => $cliente->id]);
    }

    /**
     * 4️⃣ Relación Usuario – Producto:
     * - Producto belongsTo(Usuario, 'usuario_id')
     * - Usuario hasMany(Producto, 'usuario_id')
     */
    public function test_usuario_producto_bidirectional_relationship(): void
    {
        $vendedor = Usuario::factory()->gerente()->create();
        $producto = Producto::factory()->create(['usuario_id' => $vendedor->id]);

        $this->assertEquals($vendedor->id, $producto->usuario->id);
        $this->assertTrue($vendedor->productos->contains($producto));
    }

    /**
     * 5️⃣ Relación Producto – Categoría (Muchos a Muchos):
     * - Producto belongsToMany(Categoria)
     * - Categoria belongsToMany(Producto)
     * - Tabla pivote categoria_producto
     */
    public function test_producto_categoria_many_to_many_relationship(): void
    {
        $vendedor = Usuario::factory()->gerente()->create();
        $producto = Producto::factory()->create(['usuario_id' => $vendedor->id]);
        $categoria1 = Categoria::factory()->create(['nombre' => 'Tecnología']);
        $categoria2 = Categoria::factory()->create(['nombre' => 'Gaming']);

        $producto->categorias()->attach([$categoria1->id, $categoria2->id]);

        $this->assertCount(2, $producto->categorias);
        $this->assertTrue($categoria1->productos->contains($producto));
        $this->assertDatabaseHas('categoria_producto', [
            'producto_id' => $producto->id,
            'categoria_id' => $categoria1->id,
        ]);
    }

    /**
     * 6️⃣ Relación Venta:
     * - Venta belongsTo(Producto)
     * - Venta belongsTo(Usuario, 'cliente_id')
     * - Venta belongsTo(Usuario, 'vendedor_id')
     * - Usuario hasMany(Venta, 'cliente_id')
     * - Usuario hasMany(Venta, 'vendedor_id')
     */
    public function test_venta_complete_relational_integrity(): void
    {
        $vendedor = Usuario::factory()->gerente()->create();
        $cliente = Usuario::factory()->cliente()->create();
        $producto = Producto::factory()->create([
            'usuario_id' => $vendedor->id,
            'precio' => 1500.00,
            'existencia' => 10,
        ]);

        $venta = Venta::create([
            'producto_id' => $producto->id,
            'vendedor_id' => $vendedor->id,
            'cliente_id' => $cliente->id,
            'fecha' => now(),
            'total' => 3000.00,
        ]);

        $this->assertEquals($producto->id, $venta->producto->id);
        $this->assertEquals($cliente->id, $venta->cliente->id);
        $this->assertEquals($vendedor->id, $venta->vendedor->id);

        $this->assertTrue($cliente->ventasComoCliente->contains($venta));
        $this->assertTrue($vendedor->ventasComoVendedor->contains($venta));
    }

    /**
     * 7️⃣ Validación con FormRequest:
     * - Validación externa mediante FormRequest (ej. StoreProductoRequest).
     * - Retorna errores de validación si faltan campos obligatorios.
     */
    public function test_form_request_validation_enforced_externally(): void
    {
        $admin = Usuario::factory()->administrador()->create();

        $response = $this->actingAs($admin)->post(route('productos.store'), [
            'nombre' => '',
            'descripcion' => '',
            'precio' => 'invalido',
            'existencia' => -5,
            'categorias' => [],
        ]);

        $response->assertSessionHasErrors(['nombre', 'descripcion', 'precio', 'existencia', 'categorias']);
    }

    /**
     * 8️⃣ Seeders y UsuarioFactory:
     * - UsuarioFactory genera nombres/apellidos específicos de Tuxtla y contraseña '123' encriptada.
     */
    public function test_usuario_factory_format_and_credentials(): void
    {
        $usuario = Usuario::factory()->create();

        $this->assertContains($usuario->nombre, ['Juan', 'Mario', 'Maria', 'Pedro']);
        $this->assertContains($usuario->apellidos, ['Lopez', 'Sanchez', 'Hernandez', 'Martinez']);
        $this->assertStringContainsString('@tuxtla.tecnm.mx', $usuario->correo);
        $this->assertTrue(Hash::check('123', $usuario->clave));
    }

    /**
     * 9️⃣ Bitácoras del Sistema (Logs):
     * - storage/logs/autenticacion.log
     * - storage/logs/productos.log
     * - storage/logs/ventas.log
     */
    public function test_structured_logging_channels(): void
    {
        $admin = Usuario::factory()->administrador()->create();
        $cliente = Usuario::factory()->cliente()->create();
        $cat = Categoria::factory()->create();

        // 1. Crear producto -> genera log en productos.log
        $this->actingAs($admin)->post(route('productos.store'), [
            'nombre' => 'Producto Prueba Bitacora',
            'descripcion' => 'Descripción adecuada para validación',
            'precio' => 999.00,
            'existencia' => 20,
            'categorias' => [$cat->id],
        ]);

        $producto = Producto::where('nombre', 'Producto Prueba Bitacora')->first();
        $this->assertNotNull($producto);
        $this->assertTrue(File::exists(storage_path('logs/productos.log')));

        // 2. Realizar venta -> genera log en ventas.log
        $this->actingAs($cliente)->post(route('ventas.store'), [
            'producto_id' => $producto->id,
            'cantidad' => 2,
        ]);

        $this->assertTrue(File::exists(storage_path('logs/ventas.log')));
    }
}
