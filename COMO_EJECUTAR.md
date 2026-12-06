# Guía de Ejecución - Mini Proyecto 3 (Unidad 3)
## E-Commerce: Productos, Ventas, Archivos, Notificaciones y Autenticación de Dos Factores (2FA)

Esta guía explica paso a paso cómo poner en marcha el sistema, las nuevas características implementadas y cómo probar cada uno de los requisitos solicitados en `Cambios.txt`.

---

## ⚡ Nuevas Funcionalidades Implementadas

1. **🔐 Autenticación de Dos Factores (2FA) Manual (Obligatorio):**
   - No utiliza Breeze, Fortify ni Jetstream.
   - En la primera fase se validan credenciales (correo y contraseña). **NO inicia sesión inmediatamente**.
   - Se genera un código OTP numérico de 6 dígitos con expiración de 5 minutos y se almacena en la tabla `codigos_verificacion`.
   - Se envía automáticamente por correo mediante el Mailable `Codigo2FAMailable`.
   - Formulario interactivo en `/verificar-2fa` con opción de reenvío.
   - Bitácora obligatoria en `storage/logs/autenticacion.log` con eventos:
     * *Login correcto (fase 1)*
     * *Codigo 2FA generado*
     * *Codigo validado correctamente*
     * *Codigo 2FA invalido*
     * *Codigo 2FA expirado*

2. **📦 Gestión de Archivos (Discos Público y Privado):**
   - **Disco Público (`public`):** Almacena múltiples fotografías por producto (`fotos`), desplegadas en vistas de catálogo y detalle (`asset('storage/...')`).
   - **Disco Privado (`private`):** Almacena de forma protegida el `ticket` o comprobante de compra. **No es accesible públicamente**. Se sirve exclusivamente mediante controlador autorizado `VentaController::ticket()` con la policy `verTicket`.

3. **🛡️ Políticas de Acceso (Policies):**
   - **Administrador:** Ver estadísticas del sistema, dashboard general y gestión total de usuarios.
   - **Gerente:** Validar ventas, consultar todos los tickets y gestionar catálogo.
   - **Cliente:** Solo ver sus propias compras y sus propios tickets.
   - Reglas específicas: Solo gerente/admin puede validar venta (`validar`); solo dueño o gerencia puede ver ticket (`verTicket`).

4. **📧 Notificaciones por Correo (Mailables):**
   - `Codigo2FAMailable`: Código OTP para 2FA.
   - `VentaValidadaVendedor`: Notificación al vendedor con el producto vendido y datos del comprador.
   - `VentaValidadaComprador`: Notificación al comprador con el correo del vendedor e instrucción de contacto.

5. **📊 Dashboard Administrativo Exclusivo con Eloquent:**
   - Resuelto **sin SQL directo**, **sin `DB::raw`** y **sin queries manuales**.
   - Utiliza exclusivamente relaciones Eloquent: `hasMany`, `belongsToMany` y `hasManyThrough` (`Usuario::ventasDeMisProductos`).
   - Muestra: Total de usuarios, total de vendedores, total de compradores, productos por categoría, producto más vendido y comprador más frecuente por categoría.

6. **🌱 Poblamiento de Datos:**
   - **100 usuarios** creados (70 compradores y 30 vendedores).
   - Cada vendedor cuenta con al menos **3 productos**.
   - Cada producto cuenta con al menos **1 categoría**.
   - Ventas con tickets y estados para alimentar el dashboard.

7. **✅ CRUD Completo y Validaciones FormRequest:**
   - CRUD para `Productos`, `Categorías` y `Ventas` con sus respectivos modelos, migraciones, controladores, FormRequests y Policies.
   - Mínimo 3 FormRequests con reglas `required`, `string`, `numeric`, `exists`, `min`, `max`, `image`.

---

## 🔑 Cuentas de Acceso Preconfiguradas (Contraseña para todas: `123`)

| Rol | Correo Electrónico | Contraseña | Nivel / Permisos |
|---|---|---|---|
| 👑 **Administrador** | `admin@tienda.com` (o `jlopez@tuxtla.tecnm.mx`) | `123` | Dashboard general, estadísticas y gestión de usuarios. |
| 👔 **Gerente** | `gerente@tienda.com` (o `msanchez@tuxtla.tecnm.mx`) | `123` | Validación de ventas, todos los tickets, catálogo. |
| 💼 **Vendedor** | `vendedor@tienda.com` (y 30 vendedores `vendedor1`..`30`) | `123` | Catálogo de productos propios, ventas de sus productos. |
| 🛒 **Cliente** | `cliente@tienda.com` (y 70 compradores `comprador1`..`70`) | `123` | Compra de artículos, ver sus compras y tickets propios. |

---

## 🚀 Pasos para Iniciar el Proyecto

### 1. Recrear Base de Datos y Poblado (Seeders)
```bash
php artisan migrate:fresh --seed
```

### 2. Generar Enlace Simbólico de Almacenamiento (Disco Público)
```bash
php artisan storage:link
```

### 3. Iniciar el Servidor de Desarrollo
```bash
php artisan serve
```
Abre tu navegador en: 👉 **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

---

## 🧪 Cómo Probar el Flujo 2FA

1. Ve a `http://127.0.0.1:8000/login`.
2. Ingresa `admin@tienda.com` y clave `123`.
3. Al hacer clic en **Iniciar Sesión**, el sistema **NO iniciará sesión de inmediato**.
4. Serás redirigido a `http://127.0.0.1:8000/verificar-2fa`.
5. Como en entorno local el mailer está en modo `log`, abre el archivo:
   - `storage/logs/laravel.log` o consulta la tabla `codigos_verificacion` en la base de datos para ver el código generado (ej. `654321`).
   - También revisa `storage/logs/autenticacion.log` donde verás `Login correcto (fase 1)` y `Codigo 2FA generado`.
6. Ingresa el código en el formulario y pulsa **Validar Código**.
7. Accederás al panel de control correspondiente y se registrará `Codigo validado correctamente` y `Login exitoso`.

---

## 🧪 Ejecutar la Suite de Pruebas Automatizadas

Para validar que todos los 34 tests pasan con 100% de éxito:
```bash
php artisan test
```
*(O `php ./vendor/bin/phpunit`)*.
Verás que los **34 tests pasan con 416 aserciones y 0 errores**.
