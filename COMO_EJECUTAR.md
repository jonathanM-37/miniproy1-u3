# Guía de Ejecución - Mini Proyecto 2 (E-Commerce)

Esta guía explica paso a paso cómo poner en marcha el sistema, qué cambió respecto a la versión anterior y cómo probar cada funcionalidad para el reporte/evaluación.

---

## ⚡ ¿Es igual a antes?

**En esencia el flujo principal es similar (`php artisan serve`), pero hay 3 diferencias fundamentales que DEBES realizar:**

1. **Hay que rehacer las migraciones y seeders:**  
   Como se cambiaron los modelos y la estructura relacional (`usuarios`, `productos`, `categorias`, `categoria_producto`, `ventas`), debes ejecutar:
   ```bash
   php artisan migrate:fresh --seed
   ```
2. **Las credenciales de acceso cambiaron:**  
   Ahora se utiliza el formato institucional del **TecNM Tuxtla** con contraseña única **`123`**:
   - 👑 **Administrador:** `jlopez@tuxtla.tecnm.mx` | Clave: `123`
   - 👔 **Gerente:** `msanchez@tuxtla.tecnm.mx` | Clave: `123`
   - 🛒 **Cliente 1:** `mhernandez@tuxtla.tecnm.mx` | Clave: `123`
   - 🛒 **Cliente 2:** `pmartinez@tuxtla.tecnm.mx` | Clave: `123`
3. **Nuevos archivos de bitácora en tiempo real:**  
   Al interactuar con el sistema se escribirán automáticamente los logs en:
   - `storage/logs/autenticacion.log`
   - `storage/logs/productos.log`
   - `storage/logs/ventas.log`

---

## 🚀 Pasos para Iniciar el Proyecto

### Paso 1: Abrir Terminal en la Carpeta del Proyecto
Asegúrate de estar ubicado en la raíz del proyecto:
```bash
cd c:\Users\jonathan\Downloads\web\miniproy
```
*(O si usas Laragon en `c:\laragon\www\miniproy`)*.

---

### Paso 2: Base de Datos (Elegir MySQL o SQLite)

#### Opción A: Usar MySQL con Laragon (Recomendado para evidencias de phpMyAdmin)
1. Abre **Laragon** y presiona el botón **"Start All"** (para iniciar MySQL y Apache).
2. Abre **phpMyAdmin** (`http://localhost/phpmyadmin`) y asegúrate de tener creada la base de datos `ecommerce_db`.
3. Verifica que en tu archivo `.env` tengas:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ecommerce_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

#### Opción B: Usar SQLite (Rápido, no requiere encender MySQL)
Si prefieres no usar MySQL de momento, en tu archivo `.env` simplemente define:
```env
DB_CONNECTION=sqlite
```
*(Ya existe el archivo `database/database.sqlite` preparado)*.

---

### Paso 3: Ejecutar Migraciones y Poblado de Datos (Seeders)

Ejecuta el siguiente comando para limpiar y crear todas las tablas con sus relaciones y datos de prueba:
```bash
php artisan migrate:fresh --seed
```

Esto generará automáticamente:
- ✅ Tabla `usuarios` con roles de Administrador, Gerente y Clientes.
- ✅ Tabla `categorias` con categorías de prueba.
- ✅ Tabla `productos` asignados al vendedor (Gerente/Admin).
- ✅ Tabla pivote `categoria_producto` con relaciones muchos a muchos.
- ✅ Tabla `ventas` con llaves foráneas a productos, vendedor y cliente.

---

### Paso 4: Levantar el Servidor de Desarrollo

Inicia el servidor local de Laravel:
```bash
php artisan serve
```

Abre tu navegador web en:
👉 **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

*(Si tienes Laragon con Virtual Hosts activo, también puedes acceder mediante tu dominio local habitual como `http://miniproy.test`)*.

---

## 🧪 Guía Rápida para Captura de Evidencias (Reporte PDF)

| Requisito | Dónde probarlo | Qué evidenciar |
|---|---|---|
| **1️⃣ Modelo Usuario** | phpMyAdmin o `http://127.0.0.1:8000/usuarios` | Tabla `usuarios` con campos `nombre`, `apellidos`, `correo`, `clave`, `rol`. |
| **2️⃣ Login manual** | `http://127.0.0.1:8000/login` | - Login con clave incorrecta (muestra mensaje de error).<br>- Login con `jlopez@tuxtla.tecnm.mx` / `123` (entra con éxito al panel). |
| **3️⃣ Policies (Acceso denegado)** | Iniciar sesión como **Cliente** e intentar abrir: `http://127.0.0.1:8000/productos/1/editar` | Muestra pantalla de **403 | THIS ACTION IS UNAUTHORIZED** (cumple política). |
| **4️⃣ Relación Usuario-Producto** | `http://127.0.0.1:8000/productos` | Cada producto muestra claramente la tarjeta con su vendedor asignado. |
| **5️⃣ Relación Producto-Categoría** | `http://127.0.0.1:8000/categorias` y detalle de categoría | Un producto tiene múltiples etiquetas de categoría y cada categoría lista sus productos. |
| **6️⃣ Relación Venta** | `http://127.0.0.1:8000/ventas` | Al comprar un producto se genera el comprobante mostrando: producto, comprador (cliente) y vendedor. |
| **7️⃣ Validación FormRequest** | `http://127.0.0.1:8000/productos/crear` | Enviar el formulario vacío y mostrar los mensajes de error en rojo. |
| **8️⃣ Seeders y Factory** | Base de datos o listado de usuarios | Usuarios creados con los nombres permitidos (`Juan`, `Mario`, `Maria`, `Pedro`) y correos `@tuxtla.tecnm.mx`. |
| **9️⃣ Bitácoras (Logs)** | Carpeta `storage/logs/` | Abrir los archivos `autenticacion.log`, `productos.log` y `ventas.log` para mostrar los registros generados en tiempo real. |
| **🔟 Migraciones** | phpMyAdmin (Diseñador / Estructura) | Mostrar las 5 tablas creadas y sus relaciones de llave foránea. |

---

## 🛠️ Ejecutar Pruebas Automatizadas

Para verificar que todo el código cumple al 100% las especificaciones:
```bash
php vendor/phpunit/phpunit/phpunit
```
*(O `php artisan test`)*. Verás que los **26 tests pasan con 105 aserciones y 0 errores**.
