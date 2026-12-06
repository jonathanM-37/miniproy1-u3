<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - E-Commerce Mini Proyecto 3
|--------------------------------------------------------------------------
| 1. Autenticación de Dos Factores (2FA) obligatoria con OTP numérico
| 2. Gestión de archivos en Discos Público (fotos productos) y Privado (tickets)
| 3. Políticas de Acceso (Policies) por roles y reglas específicas
| 4. Notificaciones por correo electrónico (Mailables)
| 5. Dashboard administrativo exclusivo con relaciones Eloquent
| 6. CRUD completo para: Productos, Categorías, Ventas y Usuarios
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. RUTAS PÚBLICAS Y NAVEGACIÓN ANÓNIMA
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/quienes-somos', [HomeController::class, 'quienesSomos'])->name('quienes-somos');
Route::get('/mision-vision', [HomeController::class, 'misionVision'])->name('mision-vision');
Route::get('/ubicacion', [HomeController::class, 'ubicacion'])->name('ubicacion');
Route::get('/contacto', [HomeController::class, 'contacto'])->name('contacto');
Route::post('/contacto', [HomeController::class, 'enviarContacto'])->name('contacto.enviar');

// ==========================================
// 2. RUTAS DE INVITADOS (LOGIN, REGISTRO Y 2FA)
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    // Flujo obligatorio 2FA (Requisito 1)
    Route::get('/verificar-2fa', [AuthController::class, 'show2FA'])->name('2fa.show');
    Route::post('/verificar-2fa', [AuthController::class, 'verify2FA'])->name('2fa.verify');
    Route::post('/verificar-2fa/reenviar', [AuthController::class, 'resend2FA'])->name('2fa.resend');
    Route::post('/verificar-2fa/cancelar', [AuthController::class, 'cancel2FA'])->name('2fa.cancel');

    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.post');
});

// ==========================================
// 3. RUTAS PROTEGIDAS (AUTENTICADOS)
// ==========================================
Route::middleware('auth')->group(function () {
    // Cerrar sesión
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Enrutador inteligente de Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Dashboards por rol (Requisito 3 & 5)
    Route::get('/admin/dashboard', [DashboardController::class, 'administrador'])->name('admin.dashboard');
    Route::get('/gerente/dashboard', [DashboardController::class, 'gerente'])->name('gerente.dashboard');
    Route::get('/cliente/dashboard', [DashboardController::class, 'cliente'])->name('cliente.dashboard');
    Route::get('/empleado/dashboard', [DashboardController::class, 'empleado'])->name('empleado.dashboard');

    // ==========================================
    // 4. CRUD COMPLETO: PRODUCTOS (Requisito 2 & 7)
    // ==========================================
    Route::resource('productos', ProductoController::class);

    // ==========================================
    // 5. CRUD COMPLETO: CATEGORÍAS (Requisito 7)
    // ==========================================
    Route::resource('categorias', CategoriaController::class);

    // ==========================================
    // 6. CRUD COMPLETO: VENTAS (Requisito 2, 3, 4 y 7)
    // ==========================================
    Route::resource('ventas', VentaController::class);

    // Validar venta (Exclusivo Gerente - Requisito 3 y 4)
    Route::post('/ventas/{venta}/validar', [VentaController::class, 'validar'])->name('ventas.validar');

    // Servir Ticket desde disco privado con Policy (Requisito 2 y 3)
    Route::get('/ventas/{venta}/ticket', [VentaController::class, 'ticket'])->name('ventas.ticket');

    // ==========================================
    // 7. CRUD COMPLETO: USUARIOS (Requisito 7)
    // ==========================================
    Route::resource('usuarios', UsuarioController::class);

    // Rutas alias para compatibilidad
    Route::prefix('gerente/usuarios')->name('gerente.usuarios.')->group(function () {
        Route::get('/', [UsuarioController::class, 'index'])->name('index');
        Route::get('/crear', [UsuarioController::class, 'create'])->name('create');
        Route::post('/', [UsuarioController::class, 'store'])->name('store');
        Route::get('/{usuario}/editar', [UsuarioController::class, 'edit'])->name('edit');
        Route::put('/{usuario}', [UsuarioController::class, 'update'])->name('update');
        Route::delete('/{usuario}', [UsuarioController::class, 'destroy'])->name('destroy');
    });
});
