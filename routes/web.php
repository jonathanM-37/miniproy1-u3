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
| Web Routes - E-Commerce Mini Proyecto 2
|--------------------------------------------------------------------------
| - Control de acceso por roles (Administrador, Gerente, Cliente)
| - CRUD completo para: Productos, Categorías, Ventas y Usuarios
| - Políticas y Gates de autorización en controllers y FormRequests
| - Bitácoras estructuradas en Log (autenticacion, productos, ventas)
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
// 2. RUTAS DE INVITADOS (LOGIN Y REGISTRO)
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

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

    // Dashboards por rol
    Route::get('/admin/dashboard', [DashboardController::class, 'administrador'])->name('admin.dashboard');
    Route::get('/gerente/dashboard', [DashboardController::class, 'gerente'])->name('gerente.dashboard');
    Route::get('/cliente/dashboard', [DashboardController::class, 'cliente'])->name('cliente.dashboard');
    Route::get('/empleado/dashboard', [DashboardController::class, 'empleado'])->name('empleado.dashboard');

    // ==========================================
    // 4. CRUD COMPLETO: PRODUCTOS
    // ==========================================
    Route::resource('productos', ProductoController::class);

    // ==========================================
    // 5. CRUD COMPLETO: CATEGORÍAS
    // ==========================================
    Route::resource('categorias', CategoriaController::class);

    // ==========================================
    // 6. CRUD COMPLETO: VENTAS / COMPRAS
    // ==========================================
    Route::resource('ventas', VentaController::class)->only(['index', 'create', 'store', 'show']);

    // ==========================================
    // 7. CRUD COMPLETO: USUARIOS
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
