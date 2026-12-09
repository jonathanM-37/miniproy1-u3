# 🛍️ TiendaOnline — E-Commerce en Laravel

Sistema E-Commerce desarrollado en **Laravel 13** (**PHP 8.3**) con autenticación manual y verificación en dos factores (**2FA**), control de acceso por roles mediante **Policies y Gates**, gestión de archivos en discos público y privado, dashboard administrativo con relaciones **Eloquent**, integración continua (**CI**) con **GitHub Actions** y despliegue continuo (**CD**) en **Railway**.

- 🌐 **Aplicación en producción (Railway):** https://miniproy1-u3-production.up.railway.app
- 📦 **Repositorio GitHub:** https://github.com/jonathanM-37/miniproy1-u3

---

## ✨ Funcionalidades Principales

- **Autenticación Manual + 2FA Obligatorio:** Validación de credenciales contra la tabla `usuarios`, generación de código OTP numérico de 6 dígitos con expiración de 5 minutos (`codigos_verificacion`), envío mediante `Codigo2FAMailable` y bitácora en `storage/logs/autenticacion.log`.
- **Control de Acceso por Roles (Policies y Gates):**
  - **Administrador:** Estadísticas globales en dashboard (`hasMany`, `belongsToMany`, `hasManyThrough`), gestión total de usuarios, productos, categorías y ventas.
  - **Gerente:** Validación de ventas, consulta de todos los tickets, administración de catálogo y edición de clientes.
  - **Vendedor:** Consulta de catálogo y seguimiento de ventas de sus productos.
  - **Cliente / Comprador:** Exploración del catálogo, compra de productos con comprobante y consulta de sus propios tickets.
- **Gestión de Archivos:**
  - **Disco Público (`public`):** Fotografías de productos (`storage/app/public/productos`).
  - **Disco Privado (`private`):** Tickets/comprobantes servidos únicamente mediante controlador autorizado y policy `verTicket`.
- **Integración y Despliegue Continuo (CI/CD):**
  - Pipeline CI en `.github/workflows/laravel.yml` ejecutado automáticamente en cada `push` y `pull_request` hacia `main` (PHP 8.3, Composer, SQLite, migraciones, seeders y suite de pruebas).
  - Despliegue automático (CD) en Railway conectado a la rama `main`.

---

## 🚀 Instalación y Ejecución Local

### 1. Clonar el repositorio e instalar dependencias
```bash
git clone https://github.com/jonathanM-37/miniproy1-u3.git
cd miniproy1-u3
composer install
```

### 2. Configurar archivo de entorno (`.env`)
```bash
cp .env.example .env
php artisan key:generate
```
*(En Windows PowerShell: `copy .env.example .env`)*

### 3. Configurar base de datos y seeders
Por defecto `.env.example` utiliza MySQL (`ecommerce_db` en `127.0.0.1:3306` con usuario `root` sin contraseña), o puedes cambiar `DB_CONNECTION=sqlite` en `.env`.

```bash
php artisan migrate:fresh --seed
php artisan storage:link
```

### 4. Iniciar el servidor local
```bash
php artisan serve
```
Abre en tu navegador: http://localhost:8000

> **Nota para 2FA en entorno local y en Railway:**
> Con `MAIL_MAILER=log`, el código OTP de 6 dígitos se registra en `storage/logs/laravel.log` en local, y en la pestaña **Deploy Logs** dentro de Railway en producción (mediante `LOG_STACK=single,stderr`).

---

## 🔑 Cuentas Preconfiguradas (`DatabaseSeeder`)

| Rol | Usuario / Correo | Contraseña | Cantidad sembrada |
|---|---|---|---|
| 👑 **Administrador** | `admin` (o `admin@tienda.com`) | `nimda` | 1 |
| 👔 **Gerente** | `gerente@tienda.com`, `gerente2@tienda.com` | `123` | 2 |
| 💼 **Vendedor** | `vendedor@tienda.com` (`vendedor1..5@tienda.com`) | `123` | 6 (3 productos c/u) |
| 🛒 **Cliente** | `cliente@tienda.com` (`comprador1..9@tienda.com`) | `123` | 10 |

---

## 🧪 Pruebas Automatizadas

El proyecto cuenta con **41 pruebas automatizadas** (`281` aserciones) en `tests/Feature/`:
- `Proyecto4PruebasTest.php`
- `EcommerceChecklistTest.php`
- `MiniProyecto2Test.php`
- `MiniProyecto3Test.php`

Para ejecutarlas localmente:
```bash
php artisan test
```
