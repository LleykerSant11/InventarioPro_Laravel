# InventarioPRO

> Sistema de gestión de inventario universal, diseñado para adaptarse a cualquier tipo de negocio o producto. Centraliza el control de stock, movimientos, ventas, compras y caja en una sola plataforma web, eliminando errores manuales y dando visibilidad en tiempo real sobre el estado de tu inventario.

---

## 📋 Tabla de Contenidos

- [Acerca del Proyecto](#-acerca-del-proyecto)
- [Tecnologías Utilizadas](#-tecnologías-utilizadas)
- [Arquitectura del Sistema](#-arquitectura-del-sistema)
- [Modelos y Base de Datos](#-modelos-y-base-de-datos)
- [Requisitos Previos](#-requisitos-previos)
- [Instalación y Configuración](#-instalación-y-configuración)
- [Ejecución en Desarrollo](#-ejecución-en-desarrollo)
- [Rutas del Sistema](#-rutas-del-sistema)
- [Estructura del Proyecto](#-estructura-del-proyecto)
- [Convenciones de Código](#-convenciones-de-código)
- [Licencia](#-licencia)

---

## ℹ️ Acerca del Proyecto

**InventarioPRO** es una plataforma web de gestión de inventario pensada para pequeñas y medianas empresas que necesitan controlar su stock de forma precisa, sin importar el rubro o tipo de producto que comercialicen — desde electrónica hasta alimentos, ropa o insumos industriales.

### Características Principales

* 🔐 **Autenticación propia:** Sistema de login con sesiones PHP, roles (`admin`, `vendedor`, `almacen`) y control de acceso por estado de usuario.
* 📦 **Gestión de Inventario:** CRUD completo de productos, categorías, marcas, unidades de medida, almacenes y lotes con fechas de vencimiento.
* 📊 **Kardex:** Registro de todos los movimientos de stock (entrada, salida, ajuste, transferencia) con cálculo automático de saldo por producto/almacén.
* 🏪 **Caja / Turno:** Apertura y cierre de caja por usuario, resumen de pagos por método, historial de ventas del turno y exportación PDF.
* 🧾 **Ventas y Compras:** Listado con detalle por documento, asociado a clientes y proveedores respectivamente.
* 🖼️ **Imágenes de Productos:** Subida, visualización y eliminación de imágenes por producto almacenadas en `storage/public`.
* 🌙 **Modo Oscuro + Paleta:** Tema claro/oscuro persistido en `localStorage` con 5 opciones de color primario.
* 📄 **Exportación PDF:** Todos los módulos generan PDFs con encabezado corporativo (logo, empresa, fecha, moneda) usando jsPDF + autoTable.
* ⚙️ **Configuración Global:** Nombre de empresa, moneda, impuesto y logo usados en todo el sistema y en los PDFs.

---

## 🛠️ Tecnologías Utilizadas

| Categoría            | Tecnología / Herramienta                        |
|----------------------|-------------------------------------------------|
| **Backend**          | PHP 8.2, Laravel 12.x                           |
| **Frontend**         | AdminLTE 3.2, Bootstrap 4.6, Alpine.js 3.x      |
| **Base de Datos**    | MySQL (bd_inventariopro, host 127.0.0.1:3306)   |
| **Build / Assets**   | Vite 7, Tailwind CSS 4 (parcial), Laravel Mix   |
| **PDF**              | jsPDF + jsPDF-AutoTable (CDN)                   |
| **Iconos**           | Font Awesome 6.5                                |
| **Tipografías**      | Google Fonts: Rajdhani, Inter, Bebas Neue, JetBrains Mono |
| **Control de Versiones** | Git & GitHub                               |
| **Herramientas**     | Composer, NPM, Laravel Artisan, Laravel Tinker  |

---

## 📐 Arquitectura del Sistema

```mermaid
graph TD
    Browser[Navegador / Usuario] -->|HTTP Request| Router[Laravel Router - web.php]
    Router --> Middleware[Middleware de Sesión]
    Middleware --> Controller[AdminController]
    Controller --> Model[Eloquent Models]
    Model --> DB[(MySQL - bd_inventariopro)]
    Controller --> View[Blade Views - AdminLTE]
    View --> Browser
    Controller --> Storage[Storage - Imágenes]
    View -->|jsPDF| PDF[Exportación PDF]
```

### Flujo de Autenticación

```mermaid
sequenceDiagram
    actor U as Usuario
    participant V as Vista Login
    participant C as AdminController
    participant DB as MySQL

    U->>V: Ingresa email + password
    V->>C: POST /admin/login
    C->>DB: SELECT * FROM usuarios WHERE email=? AND estado=1
    DB-->>C: Usuario encontrado
    C->>C: Compara password (plain text)
    C-->>V: session(['usuario' => $u])
    V-->>U: Redirect /admin/dashboard
```

---

## 🗄️ Modelos y Base de Datos

### Tablas Principales

| Tabla               | Modelo              | Descripción                                      |
|---------------------|---------------------|--------------------------------------------------|
| `usuarios`          | `Usuario`           | Usuarios del sistema con roles y estado          |
| `productos`         | `Producto`          | Catálogo de productos con precios y stock mínimo |
| `categorias`        | `Categoria`         | Categorías de productos                          |
| `marcas`            | `Marca`             | Marcas de productos                              |
| `unidades_medida`   | `UnidadMedida`      | Unidades (unidad, kg, litro, caja, etc.)         |
| `almacenes`         | `Almacen`           | Almacenes o ubicaciones físicas                  |
| `producto_almacen`  | `ProductoAlmacen`   | Stock por producto por almacén (pivot)           |
| `kardex`            | `Kardex`            | Movimientos de inventario con saldo acumulado    |
| `lotes`             | `Lote`              | Lotes con fecha de fabricación y vencimiento     |
| `clientes`          | `Cliente`           | Clientes con tipo de documento (DNI/RUC/Otro)    |
| `proveedores`       | `Proveedor`         | Proveedores con RUC y estado                     |
| `ventas`            | `Venta`             | Cabecera de ventas                               |
| `venta_detalles`    | `VentaDetalle`      | Líneas de detalle de cada venta                  |
| `compras`           | `Compra`            | Cabecera de compras                              |
| `compra_detalles`   | `CompraDetalle`     | Líneas de detalle de cada compra                 |
| `cajas`             | `Caja`              | Turnos de caja con apertura/cierre               |
| `pagos`             | `Pago`              | Pagos asociados a ventas y caja                  |
| `metodos_pago`      | `MetodoPago`        | Métodos de pago disponibles                      |
| `configuraciones`   | `Configuracion`     | Configuración global del sistema (1 registro)    |

### Relaciones Clave

```
Producto ──< ProductoAlmacen >── Almacen
Producto ──< Kardex
Producto ──< Lote
Producto >── Categoria
Producto >── Marca
Producto >── UnidadMedida
Kardex >── Usuario
Kardex >── Almacen
Venta >── Cliente
Venta >── Usuario
Venta ──< VentaDetalle >── Producto
Venta ──< Pago >── MetodoPago
Compra >── Proveedor
Compra ──< CompraDetalle >── Producto
Caja >── Usuario
Caja ──< Pago
```

### Nota sobre IDs

Todas las tablas usan `varchar(10)` como PK con IDs enteros simples (`"1"`, `"2"`, `"3"`...). El helper `nextId()` en `AdminController` los genera:

```php
private function nextId(string $model): string
{
    return (string) ((int)($model::max('id') ?? 0) + 1);
}
```

---

## ✅ Requisitos Previos

- PHP >= 8.2 con extensiones: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`
- Composer >= 2.x
- Node.js >= 18.x + NPM
- MySQL >= 8.0
- Servidor web: Apache / Nginx / `php artisan serve`

---

## ⚙️ Instalación y Configuración

### 1. Clonar el repositorio

```bash
git clone https://github.com/tu-usuario/inventariopro.git
cd inventariopro
```

### 2. Instalar dependencias

```bash
composer install
npm install
```

### 3. Configurar el entorno

```bash
cp .env.example .env
php artisan key:generate
```

Editar `.env` con los datos de la base de datos:

```env
APP_NAME=InventarioPRO
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bd_inventariopro
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Crear la base de datos y ejecutar migraciones

```bash
# Crear la BD en MySQL primero
mysql -u root -e "CREATE DATABASE IF NOT EXISTS bd_inventariopro;"

# Ejecutar migraciones
php artisan migrate
```

### 5. Crear el symlink de storage

```bash
php artisan storage:link
```

### 6. Compilar assets

```bash
npm run build
```

---

## 🚀 Ejecución en Desarrollo

```bash
# Opción 1: Solo servidor PHP
php artisan serve

# Opción 2: Servidor + Vite HMR (recomendado)
composer run dev
```

El sistema estará disponible en: `http://127.0.0.1:8000`

Acceso inicial: crear un usuario directamente en la tabla `usuarios` con `estado=1`.

---

## 🗺️ Rutas del Sistema

Todas las rutas están bajo el prefijo `/admin` con nombre `admin.*`.

| Método | Ruta                          | Nombre                    | Descripción                        |
|--------|-------------------------------|---------------------------|------------------------------------|
| GET    | `/admin/dashboard`            | `admin.dashboard`         | Panel principal                    |
| GET    | `/admin/productos`            | `admin.productos`         | Listado de productos               |
| POST   | `/admin/productos`            | `admin.productos.store`   | Crear producto                     |
| PUT    | `/admin/productos/{id}`       | `admin.productos.update`  | Editar producto                    |
| DELETE | `/admin/productos/{id}`       | `admin.productos.destroy` | Desactivar producto                |
| POST   | `/admin/productos/{id}/imagen`| `admin.productos.imagen`  | Subir imagen                       |
| DELETE | `/admin/productos/{id}/imagen`| `admin.productos.imagen.delete` | Eliminar imagen            |
| GET    | `/admin/categorias`           | `admin.categorias`        | Listado de categorías              |
| POST   | `/admin/categorias`           | `admin.categorias.store`  | Crear categoría                    |
| PUT    | `/admin/categorias/{id}`      | `admin.categorias.update` | Editar categoría                   |
| DELETE | `/admin/categorias/{id}`      | `admin.categorias.destroy`| Eliminar categoría                 |
| GET    | `/admin/clientes`             | `admin.clientes`          | Listado de clientes                |
| POST   | `/admin/clientes`             | `admin.clientes.store`    | Crear cliente                      |
| PUT    | `/admin/clientes/{id}`        | `admin.clientes.update`   | Editar cliente                     |
| DELETE | `/admin/clientes/{id}`        | `admin.clientes.destroy`  | Eliminar cliente                   |
| GET    | `/admin/proveedores`          | `admin.proveedores`       | Listado de proveedores             |
| POST   | `/admin/proveedores`          | `admin.proveedores.store` | Crear proveedor                    |
| PUT    | `/admin/proveedores/{id}`     | `admin.proveedores.update`| Editar proveedor                   |
| DELETE | `/admin/proveedores/{id}`     | `admin.proveedores.destroy`| Desactivar proveedor              |
| GET    | `/admin/almacenes`            | `admin.almacenes`         | Listado de almacenes               |
| POST   | `/admin/almacenes`            | `admin.almacenes.store`   | Crear almacén                      |
| PUT    | `/admin/almacenes/{id}`       | `admin.almacenes.update`  | Editar almacén                     |
| DELETE | `/admin/almacenes/{id}`       | `admin.almacenes.destroy` | Desactivar almacén                 |
| GET    | `/admin/lotes`                | `admin.lotes`             | Listado de lotes                   |
| POST   | `/admin/lotes`                | `admin.lotes.store`       | Crear lote                         |
| PUT    | `/admin/lotes/{id}`           | `admin.lotes.update`      | Editar lote                        |
| DELETE | `/admin/lotes/{id}`           | `admin.lotes.destroy`     | Desactivar lote                    |
| GET    | `/admin/kardex`               | `admin.kardex`            | Movimientos de kardex              |
| POST   | `/admin/kardex`               | `admin.kardex.store`      | Registrar movimiento               |
| DELETE | `/admin/kardex/{id}`          | `admin.kardex.destroy`    | Eliminar movimiento                |
| GET    | `/admin/cajas/turno`          | `admin.cajas.turno`       | Mi caja (turno actual)             |
| POST   | `/admin/cajas/abrir`          | `admin.cajas.abrir`       | Abrir caja                         |
| POST   | `/admin/cajas/cerrar`         | `admin.cajas.cerrar`      | Cerrar caja                        |
| GET    | `/admin/ventas`               | `admin.ventas`            | Listado de ventas                  |
| GET    | `/admin/compras`              | `admin.compras`           | Listado de compras                 |
| GET    | `/admin/users`                | `admin.users`             | Gestión de usuarios                |
| POST   | `/admin/users`                | `admin.users.store`       | Crear usuario                      |
| PUT    | `/admin/users/{id}`           | `admin.users.update`      | Editar usuario                     |
| DELETE | `/admin/users/{id}`           | `admin.users.destroy`     | Eliminar usuario                   |
| GET    | `/admin/configuracion`        | `admin.configuracion`     | Configuración del sistema          |
| POST   | `/admin/configuracion`        | `admin.configuracion.save`| Guardar configuración              |
| GET    | `/admin/reports`              | `admin.reports`           | Reportes generales                 |

---

## 📁 Estructura del Proyecto

```
inventariopro/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── Admin/
│   │           └── AdminController.php     # Controlador único del sistema
│   └── Models/
│       ├── Almacen.php
│       ├── Caja.php
│       ├── Categoria.php
│       ├── Cliente.php
│       ├── Compra.php / CompraDetalle.php
│       ├── Configuracion.php
│       ├── Kardex.php
│       ├── Lote.php
│       ├── Marca.php
│       ├── MetodoPago.php
│       ├── Pago.php
│       ├── Producto.php
│       ├── ProductoAlmacen.php
│       ├── Proveedor.php
│       ├── UnidadMedida.php
│       ├── Usuario.php
│       ├── Venta.php / VentaDetalle.php
│       └── Configuracion.php
├── database/
│   └── migrations/                         # Migraciones de tablas
├── resources/
│   └── views/
│       └── admin/
│           ├── layouts/
│           │   └── app.blade.php           # Layout principal (CSS vars, dark mode, navbar, sidebar)
│           ├── login.blade.php
│           ├── dashboard.blade.php
│           ├── productos.blade.php
│           ├── categorias.blade.php
│           ├── clientes.blade.php
│           ├── proveedores.blade.php
│           ├── almacenes.blade.php
│           ├── lotes.blade.php
│           ├── kardex.blade.php
│           ├── caja_turno.blade.php
│           ├── users.blade.php
│           ├── configuracion.blade.php
│           └── reports.blade.php
├── routes/
│   └── web.php                             # Todas las rutas del sistema
├── storage/
│   └── app/public/
│       ├── productos/                      # Imágenes de productos
│       └── logos/                          # Logo de la empresa
├── public/storage@                         # Symlink → storage/app/public
├── .env                                    # Variables de entorno (no commitear)
├── composer.json
├── package.json
└── DOCUMENTACION.md                        # Este archivo
```

---

## 📐 Convenciones de Código

### Controlador
- Un único `AdminController` maneja todo el sistema.
- Métodos nombrados como `{modulo}`, `{modulo}Store`, `{modulo}Update`, `{modulo}Destroy`.
- Helper `nextId(Model::class)` para generar IDs incrementales en `varchar(10)`.

### Modelos
- `$keyType = 'string'` e `$incrementing = false` en todos los modelos.
- Relaciones definidas con nombres en español (`categoria()`, `marca()`, `usuario()`).

### Vistas
- Extienden `admin.layouts.app`.
- Búsqueda/filtro con Alpine.js (`x-data`, `x-model`, `x-show`).
- Modales Bootstrap inline por fila para editar (sin páginas separadas).
- Exportación PDF con `pdfHeader(doc, titulo, landscape)` global.

### Estilos
- CSS variables en `:root` para temas claro/oscuro.
- Tipografías: **Rajdhani** (títulos/botones), **Inter** (cuerpo), **Bebas Neue** (números), **JetBrains Mono** (código).
- Paleta de color primario configurable desde la navbar, persistida en `localStorage`.

---

## 📄 Licencia

Este proyecto es de uso privado — **MAK-PC ENTERPRISES S.A.C.** © 2025. Todos los derechos reservados.
