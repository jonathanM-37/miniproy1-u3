<?php

namespace Tests\Feature;

use App\Mail\Codigo2FAMailable;
use App\Mail\VentaValidadaComprador;
use App\Mail\VentaValidadaVendedor;
use App\Models\Categoria;
use App\Models\CodigoVerificacion;
use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Venta;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MiniProyecto3Test extends TestCase
{
    use RefreshDatabase;

    /**
     * 1️⃣ Autenticación de Dos Factores (2FA) - Flujo Completo
     * - Credenciales correctas: NO iniciar sesión inmediatamente.
     * - Generar código OTP numérico con expiración.
     * - Guardar en tabla 'codigos_verificacion'.
     * - Enviar correo Mailable.
     * - Registrar logs: "Login correcto (fase 1)" y "Codigo 2FA generado".
     * - Validar código correcto: Inicia sesión y log "Codigo validado correctamente".
     */
    public function test_2fa_full_flow_successful_login(): void
    {
        Mail::fake();

        $usuario = Usuario::factory()->administrador()->create([
            'correo' => 'admin_2fa@tuxtla.tecnm.mx',
            'clave' => Hash::make('123'),
        ]);

        // Fase 1: Ingreso de credenciales
        $response = $this->post(route('login.post'), [
            'correo' => 'admin_2fa@tuxtla.tecnm.mx',
            'clave' => '123',
        ]);

        // NO debe iniciar sesión inmediatamente
        $this->assertGuest();
        $response->assertRedirect(route('2fa.show'));

        // Se almacena código numérico de 6 dígitos con expiración
        $codigoDB = CodigoVerificacion::where('usuario_id', $usuario->id)->first();
        $this->assertNotNull($codigoDB);
        $this->assertMatchesRegularExpression('/^[0-9]{6}$/', $codigoDB->codigo);
        $this->assertTrue($codigoDB->expiracion->isFuture());

        // Se envía correo Mailable
        Mail::assertSent(Codigo2FAMailable::class, function ($mail) use ($usuario, $codigoDB) {
            return $mail->hasTo($usuario->correo) && $mail->codigo === $codigoDB->codigo;
        });

        // Bitácora obligatoria registrada
        $logPath = storage_path('logs/autenticacion.log');
        $this->assertTrue(File::exists($logPath));
        $logContent = File::get($logPath);
        $this->assertStringContainsString('Login correcto (fase 1)', $logContent);
        $this->assertStringContainsString('Codigo 2FA generado', $logContent);

        // Fase 2: Envío de código OTP correcto
        $resVerify = $this->post(route('2fa.verify'), [
            'codigo' => $codigoDB->codigo,
        ]);

        // Usuario autenticado y redirigido a su dashboard
        $this->assertAuthenticatedAs($usuario);
        $resVerify->assertRedirect(route('admin.dashboard'));

        // Se limpia el código usado para evitar reutilización
        $this->assertDatabaseMissing('codigos_verificacion', ['id' => $codigoDB->id]);

        $logUpdated = File::get($logPath);
        $this->assertStringContainsString('Codigo validado correctamente', $logUpdated);
        $this->assertStringContainsString('Login exitoso', $logUpdated);
    }

    /**
     * 1️⃣ 2FA: Código Inválido
     * - Si el código no coincide: denegar acceso y registrar log "Codigo 2FA invalido".
     */
    public function test_2fa_invalid_code_denies_access_and_logs(): void
    {
        Mail::fake();

        $usuario = Usuario::factory()->cliente()->create([
            'correo' => 'cliente_invalido@tuxtla.tecnm.mx',
            'clave' => Hash::make('123'),
        ]);

        $this->post(route('login.post'), [
            'correo' => 'cliente_invalido@tuxtla.tecnm.mx',
            'clave' => '123',
        ]);

        $this->assertGuest();

        // Enviar código erróneo
        $badVerify = $this->from(route('2fa.show'))->post(route('2fa.verify'), [
            'codigo' => '000000',
        ]);

        $badVerify->assertSessionHasErrors(['codigo']);
        $this->assertGuest();

        $logContent = File::get(storage_path('logs/autenticacion.log'));
        $this->assertStringContainsString('Codigo 2FA invalido', $logContent);
    }

    /**
     * 1️⃣ 2FA: Código Expirado
     * - Si el código expiró (> 5 min): denegar acceso y registrar log "Codigo 2FA expirado".
     */
    public function test_2fa_expired_code_denies_access_and_logs(): void
    {
        Mail::fake();

        $usuario = Usuario::factory()->gerente()->create([
            'correo' => 'gerente_expirado@tuxtla.tecnm.mx',
            'clave' => Hash::make('123'),
        ]);

        $this->post(route('login.post'), [
            'correo' => 'gerente_expirado@tuxtla.tecnm.mx',
            'clave' => '123',
        ]);

        // Forzar expiración en el pasado
        $codigoDB = CodigoVerificacion::where('usuario_id', $usuario->id)->first();
        $codigoDB->update(['expiracion' => now()->subMinutes(10)]);

        $expiredVerify = $this->from(route('2fa.show'))->post(route('2fa.verify'), [
            'codigo' => $codigoDB->codigo,
        ]);

        $expiredVerify->assertSessionHasErrors(['codigo']);
        $this->assertGuest();

        $logContent = File::get(storage_path('logs/autenticacion.log'));
        $this->assertStringContainsString('Codigo 2FA expirado', $logContent);
    }

    /**
     * 2️⃣ Gestión de Archivos: Disco Público (Fotos Producto)
     */
    public function test_producto_stores_multiple_photos_in_public_disk(): void
    {
        Storage::fake('public');

        $gerente = Usuario::factory()->gerente()->create();
        $categoria = Categoria::create(['nombre' => 'Gaming', 'descripcion' => 'Juegos']);

        $foto1 = UploadedFile::fake()->image('foto1.jpg', 600, 600);
        $foto2 = UploadedFile::fake()->image('foto2.png', 600, 600);

        $response = $this->actingAs($gerente)->post(route('productos.store'), [
            'nombre' => 'Teclado Mecánico Pro',
            'descripcion' => 'Teclado mecánico con iluminación RGB y switches táctiles.',
            'precio' => 1299.99,
            'existencia' => 20,
            'categorias' => [$categoria->id],
            'fotos' => [$foto1, $foto2],
        ]);

        $response->assertRedirect(route('productos.index'));

        $producto = Producto::where('nombre', 'Teclado Mecánico Pro')->first();
        $this->assertNotNull($producto);
        $this->assertCount(2, $producto->fotos);

        // Verificar que se guardaron en disco público
        Storage::disk('public')->assertExists($producto->fotos[0]);
        Storage::disk('public')->assertExists($producto->fotos[1]);
    }

    /**
     * 2️⃣ & 3️⃣ Disco Privado y Policy de Tickets:
     * - Venta guarda ticket en disco privado.
     * - Solo el dueño de la venta o gerente/admin puede ver el ticket.
     * - Otro cliente recibe 403 Forbidden.
     */
    public function test_venta_stores_ticket_in_private_disk_and_enforces_policy(): void
    {
        Storage::fake('private');

        $vendedor = Usuario::factory()->vendedor()->create();
        $clienteComprador = Usuario::factory()->cliente()->create();
        $otroCliente = Usuario::factory()->cliente()->create();
        $gerente = Usuario::factory()->gerente()->create();

        $producto = Producto::factory()->create([
            'usuario_id' => $vendedor->id,
            'existencia' => 10,
            'precio' => 500,
        ]);

        $ticketFake = UploadedFile::fake()->image('comprobante.jpg', 800, 800);

        // Cliente realiza compra con comprobante
        $resStore = $this->actingAs($clienteComprador)->post(route('ventas.store'), [
            'producto_id' => $producto->id,
            'cantidad' => 1,
            'ticket' => $ticketFake,
        ]);

        $venta = Venta::where('cliente_id', $clienteComprador->id)->latest()->first();
        $this->assertNotNull($venta);
        $this->assertNotNull($venta->ticket);

        // Guardado en disco privado
        Storage::disk('private')->assertExists($venta->ticket);

        // 1. Cliente dueño puede ver el ticket (200 OK)
        $this->actingAs($clienteComprador)->get(route('ventas.ticket', $venta))->assertOk();

        // 2. Gerente puede ver cualquier ticket (200 OK)
        $this->actingAs($gerente)->get(route('ventas.ticket', $venta))->assertOk();

        // 3. Otro cliente NO autorizado recibe 403 Forbidden
        $this->actingAs($otroCliente)->get(route('ventas.ticket', $venta))->assertForbidden();
    }

    /**
     * 3️⃣ & 4️⃣ Validación de Venta y Notificaciones por Correo:
     * - Solo Gerente puede validar venta.
     * - Dispara Mailable VentaValidadaVendedor (con producto y datos comprador).
     * - Dispara Mailable VentaValidadaComprador (con correo vendedor e instrucción de contacto).
     * - Cliente NO puede validar venta (403 Forbidden).
     */
    public function test_only_gerente_can_validate_sale_and_triggers_mailables(): void
    {
        Mail::fake();

        $vendedor = Usuario::factory()->vendedor()->create(['correo' => 'vendedor_notif@tienda.com']);
        $comprador = Usuario::factory()->cliente()->create(['correo' => 'comprador_notif@tienda.com']);
        $gerente = Usuario::factory()->gerente()->create();
        $cliente = Usuario::factory()->cliente()->create();

        $producto = Producto::factory()->create([
            'usuario_id' => $vendedor->id,
            'nombre' => 'Monitor 4K Ultra',
        ]);

        $venta = Venta::create([
            'producto_id' => $producto->id,
            'vendedor_id' => $vendedor->id,
            'cliente_id' => $comprador->id,
            'fecha' => now(),
            'total' => 8500.00,
            'estado' => 'pendiente',
        ]);

        // Cliente intentando validar -> 403 Forbidden
        $this->actingAs($cliente)->post(route('ventas.validar', $venta))->assertForbidden();

        // Gerente valida la venta -> Permitido y redirige
        $resValidar = $this->actingAs($gerente)->post(route('ventas.validar', $venta));
        $resValidar->assertRedirect(route('ventas.show', $venta));

        $venta->refresh();
        $this->assertEquals('validada', $venta->estado);

        // Correo 1: Venta validada al vendedor (con datos comprador y producto)
        Mail::assertSent(VentaValidadaVendedor::class, function ($mail) use ($vendedor, $comprador, $producto) {
            return $mail->hasTo($vendedor->correo)
                && $mail->venta->producto->nombre === $producto->nombre
                && $mail->venta->cliente->correo === $comprador->correo;
        });

        // Correo 2: Venta validada al comprador (con correo vendedor)
        Mail::assertSent(VentaValidadaComprador::class, function ($mail) use ($comprador, $vendedor) {
            return $mail->hasTo($comprador->correo)
                && $mail->venta->vendedor->correo === $vendedor->correo;
        });
    }

    /**
     * 3️⃣ & 5️⃣ Dashboard Administrativo con Relaciones Eloquent:
     * - Solo administrador accede a estadísticas (Cliente recibe 403).
     * - Consultas exclusivas con relaciones Eloquent.
     * - hasManyThrough funcional en Usuario (ventasDeMisProductos).
     */
    public function test_admin_dashboard_exclusive_eloquent_and_policy(): void
    {
        $admin = Usuario::factory()->administrador()->create();
        $cliente = Usuario::factory()->cliente()->create();

        // Cliente intenta acceder a estadísticas -> 403 Forbidden
        $this->actingAs($cliente)->get(route('admin.dashboard'))->assertForbidden();

        // Admin accede al dashboard -> 200 OK con vistas y variables
        $resAdmin = $this->actingAs($admin)->get(route('admin.dashboard'));
        $resAdmin->assertOk();
        $resAdmin->assertViewHasAll([
            'totales',
            'productosPorCategoria',
            'productoMasVendido',
            'compradorMasFrecuentePorCategoria',
            'topVendedores',
        ]);

        // Probar hasManyThrough en Usuario: Vendedor -> Producto -> Venta
        $vendedor = Usuario::factory()->vendedor()->create();
        $producto = Producto::factory()->create(['usuario_id' => $vendedor->id]);
        $venta = Venta::create([
            'producto_id' => $producto->id,
            'vendedor_id' => $vendedor->id,
            'cliente_id' => $cliente->id,
            'fecha' => now(),
            'total' => 1500,
            'estado' => 'validada',
        ]);

        // Relación hasManyThrough obligatoria
        $this->assertCount(1, $vendedor->ventasDeMisProductos);
        $this->assertEquals($venta->id, $vendedor->ventasDeMisProductos->first()->id);
    }

    /**
     * 6️⃣ Poblamiento de Datos (Seeder):
     * - 1 administrador (usuario admin, clave nimda)
     * - 2 gerentes
     * - 6 vendedores (cada uno con mínimo 3 productos)
     * - 10 compradores
     * - Cada producto: al menos 1 categoría y foto asignada
     */
    public function test_database_seeder_meets_population_requirements(): void
    {
        $this->seed(DatabaseSeeder::class);

        $totalAdmins = Usuario::where('rol', 'administrador')->count();
        $totalGerentes = Usuario::where('rol', 'gerente')->count();
        $totalVendedores = Usuario::where('rol', 'vendedor')->count();
        $totalCompradores = Usuario::whereIn('rol', ['cliente', 'comprador'])->count();

        $this->assertSame(1, $totalAdmins);
        $this->assertSame(2, $totalGerentes);
        $this->assertSame(6, $totalVendedores);
        $this->assertSame(10, $totalCompradores);
        $this->assertSame(19, Usuario::count());

        $admin = Usuario::where('rol', 'administrador')->first();
        $this->assertSame('admin', $admin->nombre);
        $this->assertTrue(Hash::check('nimda', $admin->clave));

        // Cada vendedor tiene al menos 3 productos
        $vendedores = Usuario::where('rol', 'vendedor')->get();
        foreach ($vendedores as $vendedor) {
            $this->assertGreaterThanOrEqual(3, $vendedor->productos()->count());
        }

        // Cada producto tiene al menos 1 categoría y su imagen asignada
        $productos = Producto::all();
        $this->assertCount(18, $productos);
        foreach ($productos as $prod) {
            $this->assertGreaterThanOrEqual(1, $prod->categorias()->count());
            $this->assertNotEmpty($prod->fotos);
            $this->assertNotSame(['productos/sample.png'], $prod->fotos);
        }
    }

    /**
     * Login de administrador usando usuario "admin" y contraseña "nimda"
     */
    public function test_admin_can_login_with_username_admin_and_password_nimda(): void
    {
        Mail::fake();
        $this->seed(DatabaseSeeder::class);

        $response = $this->post(route('login.post'), [
            'correo' => 'admin',
            'clave' => 'nimda',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('2fa.show'));

        $admin = Usuario::where('rol', 'administrador')->first();
        $codigoDB = CodigoVerificacion::where('usuario_id', $admin->id)->first();
        $this->assertNotNull($codigoDB);

        $resVerify = $this->post(route('2fa.verify'), [
            'codigo' => $codigoDB->codigo,
        ]);

        $this->assertAuthenticatedAs($admin);
        $resVerify->assertRedirect(route('admin.dashboard'));
    }
}
