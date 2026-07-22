-- ============================================================
--  bd_inventarioPRO.sql
--  Script completo de la base de datos de InventarioPRO
--  Empresa: MAK-PC ENTERPRISES S.A.C.
--  Generado: 2025
-- ============================================================
--
--  INSTRUCCIONES DE USO:
--  1. Abre MySQL Workbench, DBeaver, HeidiSQL o tu cliente favorito.
--  2. Ejecuta este script completo.
--  3. Se creará la base de datos "bd_inventarioPRO" con todas
--     sus tablas, relaciones y datos iniciales listos para usar.
--
--  NOTAS IMPORTANTES:
--  • Todos los IDs son VARCHAR(10) con valores enteros ("1","2"...)
--    El sistema los genera automáticamente via nextId() en Laravel.
--  • Las contraseñas están en texto plano (el sistema no usa bcrypt).
--  • El logo de empresa NO se incluye (es un archivo físico).
-- ============================================================

-- ------------------------------------------------------------
--  CREAR Y SELECCIONAR LA BASE DE DATOS
-- ------------------------------------------------------------
CREATE DATABASE IF NOT EXISTS bd_inventarioPRO
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE bd_inventarioPRO;

-- Desactivar checks de FK durante la creación para evitar
-- errores por orden de creación de tablas
SET FOREIGN_KEY_CHECKS = 0;


-- ============================================================
--  BLOQUE 1: TABLAS DE CATÁLOGO (sin dependencias externas)
--  Estas tablas son independientes y deben crearse primero.
-- ============================================================

-- ------------------------------------------------------------
--  TABLA: usuarios
--  Almacena los usuarios del sistema con su rol y estado.
--  Roles disponibles: admin | vendedor | almacen
--  El login usa email + password (texto plano, sin bcrypt).
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS usuarios (
    id          VARCHAR(10)  NOT NULL,
    name        VARCHAR(100) NOT NULL,                          -- Nombre completo del usuario
    email       VARCHAR(100) NOT NULL,                          -- Email único para login
    password    VARCHAR(255) NOT NULL,                          -- Contraseña en texto plano
    rol         ENUM('admin','vendedor','almacen') DEFAULT 'vendedor',
    estado      TINYINT(1)   DEFAULT 1,                        -- 1=Activo, 0=Inactivo
    created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_usuarios_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  TABLA: categorias
--  Clasificación de productos (Laptops, RAM, Redes, etc.)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS categorias (
    id          VARCHAR(10)  NOT NULL,
    nombre      VARCHAR(100) NOT NULL,
    descripcion TEXT,
    created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  TABLA: marcas
--  Marcas de los productos (Asus, Intel, Kingston, etc.)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS marcas (
    id          VARCHAR(10)  NOT NULL,
    nombre      VARCHAR(100) NOT NULL,
    created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  TABLA: unidades_medida
--  Unidades de medida para los productos (Unidad, Caja, etc.)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS unidades_medida (
    id           VARCHAR(10) NOT NULL,
    nombre       VARCHAR(50) NOT NULL,
    abreviatura  VARCHAR(10) NOT NULL,                         -- Ej: UN, CJ, MTS, PQT
    created_at   TIMESTAMP   DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP   DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  TABLA: almacenes
--  Ubicaciones físicas donde se guarda el stock.
--  Un producto puede tener stock en múltiples almacenes.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS almacenes (
    id          VARCHAR(10)  NOT NULL,
    nombre      VARCHAR(100) NOT NULL,
    direccion   VARCHAR(255),
    estado      TINYINT(1)   DEFAULT 1,                        -- 1=Activo, 0=Inactivo
    created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  TABLA: clientes
--  Clientes que realizan compras (ventas al público).
--  Soporta personas naturales (DNI) y jurídicas (RUC).
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS clientes (
    id                   VARCHAR(10)  NOT NULL,
    tipo_documento       ENUM('DNI','RUC','Otro') DEFAULT 'DNI',
    numero_documento     VARCHAR(20)  NOT NULL,                -- DNI (8 dígitos) o RUC (11 dígitos)
    nombre_razon_social  VARCHAR(150) NOT NULL,
    direccion            VARCHAR(255),
    telefono             VARCHAR(20),
    email                VARCHAR(100),
    created_at           TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    updated_at           TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_clientes_documento (numero_documento)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  TABLA: proveedores
--  Empresas o personas que abastecen los productos.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS proveedores (
    id                VARCHAR(10)  NOT NULL,
    tipo_documento    ENUM('DNI','RUC','Otro') DEFAULT 'RUC',
    numero_documento  VARCHAR(20)  NOT NULL,
    razon_social      VARCHAR(150) NOT NULL,
    direccion         VARCHAR(255),
    telefono          VARCHAR(20),
    email             VARCHAR(100),
    estado            TINYINT(1)   DEFAULT 1,
    created_at        TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    updated_at        TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_proveedores_documento (numero_documento)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  TABLA: metodos_pago
--  Formas de pago aceptadas (Efectivo, Yape, POS, etc.)
--  requiere_referencia=1 indica que se debe ingresar un
--  número de operación o referencia al registrar el pago.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS metodos_pago (
    id                   VARCHAR(10) NOT NULL,
    nombre               VARCHAR(50) NOT NULL,
    requiere_referencia  TINYINT(1)  DEFAULT 0,
    estado               TINYINT(1)  DEFAULT 1,
    created_at           TIMESTAMP   DEFAULT CURRENT_TIMESTAMP,
    updated_at           TIMESTAMP   DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  TABLA: configuraciones
--  Configuración global del sistema. Solo existe 1 registro.
--  Se usa en toda la app: nombre empresa, moneda, impuesto, logo.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS configuraciones (
    id              VARCHAR(10)   NOT NULL,
    nombre_empresa  VARCHAR(100)  NOT NULL,
    moneda          VARCHAR(10)   DEFAULT 'PEN',               -- PEN, USD, EUR, etc.
    impuesto        DECIMAL(5,2)  DEFAULT 18.00,               -- IGV en porcentaje
    logo_path       VARCHAR(255),                              -- Ruta relativa en storage/public
    created_at      TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
--  BLOQUE 2: TABLAS DE INVENTARIO
--  Dependen de: categorias, marcas, unidades_medida, almacenes
-- ============================================================

-- ------------------------------------------------------------
--  TABLA: productos
--  Catálogo central de productos del sistema.
--  stock_minimo: umbral para alertas de stock bajo.
--  imagen_url: ruta relativa en storage/app/public/productos/
--  estado=0 significa "desactivado" (borrado lógico).
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS productos (
    id               VARCHAR(10)    NOT NULL,
    categoria_id     VARCHAR(10),
    marca_id         VARCHAR(10),
    unidad_medida_id VARCHAR(10),
    codigo_sku       VARCHAR(50)    NOT NULL,                  -- Código único del producto
    nombre           VARCHAR(150)   NOT NULL,
    descripcion      TEXT,
    imagen_url       VARCHAR(255),                             -- Foto del producto
    precio_compra    DECIMAL(10,2)  NOT NULL,
    precio_venta     DECIMAL(10,2)  NOT NULL,
    stock_minimo     INT            DEFAULT 5,                 -- Alerta si stock <= este valor
    estado           TINYINT(1)     DEFAULT 1,
    created_at       TIMESTAMP      DEFAULT CURRENT_TIMESTAMP,
    updated_at       TIMESTAMP      DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_productos_sku (codigo_sku),
    CONSTRAINT fk_prod_categoria    FOREIGN KEY (categoria_id)     REFERENCES categorias(id),
    CONSTRAINT fk_prod_marca        FOREIGN KEY (marca_id)         REFERENCES marcas(id),
    CONSTRAINT fk_prod_unidad       FOREIGN KEY (unidad_medida_id) REFERENCES unidades_medida(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  TABLA: producto_almacen
--  Tabla pivot que registra el stock de cada producto
--  en cada almacén. PK compuesta (producto_id + almacen_id).
--  Se actualiza automáticamente al registrar movimientos en Kardex.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS producto_almacen (
    producto_id  VARCHAR(10) NOT NULL,
    almacen_id   VARCHAR(10) NOT NULL,
    stock        INT         DEFAULT 0,
    PRIMARY KEY (producto_id, almacen_id),
    CONSTRAINT fk_pa_producto FOREIGN KEY (producto_id) REFERENCES productos(id),
    CONSTRAINT fk_pa_almacen  FOREIGN KEY (almacen_id)  REFERENCES almacenes(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  TABLA: lotes
--  Control de lotes por producto con fechas de vencimiento.
--  Útil para productos perecederos o con fecha de expiración.
--  stock_inicial: cantidad al crear el lote.
--  stock_actual: se reduce conforme se consume el lote.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS lotes (
    id                 VARCHAR(10) NOT NULL,
    producto_id        VARCHAR(10) NOT NULL,
    codigo_lote        VARCHAR(50) NOT NULL,
    fecha_fabricacion  DATE,
    fecha_vencimiento  DATE        NOT NULL,
    stock_inicial      INT         NOT NULL,
    stock_actual       INT         NOT NULL,
    estado             TINYINT(1)  DEFAULT 1,                  -- 1=Vigente, 0=Vencido/Agotado
    created_at         TIMESTAMP   DEFAULT CURRENT_TIMESTAMP,
    updated_at         TIMESTAMP   DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_lote_producto FOREIGN KEY (producto_id) REFERENCES productos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  TABLA: kardex
--  Registro histórico de TODOS los movimientos de inventario.
--  tipo_movimiento:
--    entrada      → ingreso de mercadería (compra, devolución)
--    salida       → egreso de mercadería (venta, merma)
--    ajuste       → corrección manual de stock
--    transferencia→ movimiento entre almacenes
--  saldo_actual: stock acumulado después del movimiento
--                (calculado en kardexStore del controlador).
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS kardex (
    id               VARCHAR(10)  NOT NULL,
    producto_id      VARCHAR(10)  NOT NULL,
    almacen_id       VARCHAR(10)  NOT NULL,
    usuario_id       VARCHAR(10)  NOT NULL,
    tipo_movimiento  ENUM('entrada','salida','ajuste','transferencia') NOT NULL,
    cantidad         INT          NOT NULL,
    saldo_actual     INT          NOT NULL,                    -- Stock tras el movimiento
    motivo           VARCHAR(255) NOT NULL,                    -- Descripción del movimiento
    fecha            DATETIME     DEFAULT CURRENT_TIMESTAMP,
    created_at       TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    updated_at       TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_kardex_producto FOREIGN KEY (producto_id) REFERENCES productos(id),
    CONSTRAINT fk_kardex_almacen  FOREIGN KEY (almacen_id)  REFERENCES almacenes(id),
    CONSTRAINT fk_kardex_usuario  FOREIGN KEY (usuario_id)  REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
--  BLOQUE 3: TABLAS DE VENTAS Y COMPRAS
--  Dependen de: clientes, proveedores, usuarios, productos
-- ============================================================

-- ------------------------------------------------------------
--  TABLA: ventas
--  Cabecera de cada venta realizada.
--  tipo_comprobante: Boleta | Factura | Ticket
--  estado: Completada | Anulada
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS ventas (
    id                  VARCHAR(10)   NOT NULL,
    cliente_id          VARCHAR(10)   NOT NULL,
    usuario_id          VARCHAR(10)   NOT NULL,                -- Vendedor que realizó la venta
    tipo_comprobante    ENUM('Boleta','Factura','Ticket') NOT NULL,
    serie_comprobante   VARCHAR(10),                           -- Ej: B001, F001
    numero_comprobante  VARCHAR(20)   NOT NULL,
    impuesto            DECIMAL(10,2) DEFAULT 0.00,            -- Monto de IGV aplicado
    total               DECIMAL(10,2) NOT NULL,
    estado              ENUM('Completada','Anulada') DEFAULT 'Completada',
    fecha_venta         DATETIME      DEFAULT CURRENT_TIMESTAMP,
    created_at          TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_venta_cliente  FOREIGN KEY (cliente_id)  REFERENCES clientes(id),
    CONSTRAINT fk_venta_usuario  FOREIGN KEY (usuario_id)  REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  TABLA: venta_detalles
--  Líneas de detalle de cada venta (productos vendidos).
--  descuento: descuento por línea en soles.
--  subtotal = (precio_unitario * cantidad) - descuento
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS venta_detalles (
    id               VARCHAR(10)   NOT NULL,
    venta_id         VARCHAR(10)   NOT NULL,
    producto_id      VARCHAR(10)   NOT NULL,
    cantidad         INT           NOT NULL,
    precio_unitario  DECIMAL(10,2) NOT NULL,
    descuento        DECIMAL(10,2) DEFAULT 0.00,
    subtotal         DECIMAL(10,2) NOT NULL,
    created_at       TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    updated_at       TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_vdet_venta    FOREIGN KEY (venta_id)    REFERENCES ventas(id),
    CONSTRAINT fk_vdet_producto FOREIGN KEY (producto_id) REFERENCES productos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  TABLA: compras
--  Cabecera de cada orden de compra a proveedor.
--  tipo_comprobante: Boleta | Factura | Ticket | Guia
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS compras (
    id                  VARCHAR(10)   NOT NULL,
    proveedor_id        VARCHAR(10)   NOT NULL,
    usuario_id          VARCHAR(10)   NOT NULL,                -- Usuario que registró la compra
    tipo_comprobante    ENUM('Boleta','Factura','Ticket','Guia') NOT NULL,
    serie_comprobante   VARCHAR(10),
    numero_comprobante  VARCHAR(20)   NOT NULL,
    impuesto            DECIMAL(10,2) DEFAULT 0.00,
    total               DECIMAL(10,2) NOT NULL,
    estado              ENUM('Completada','Anulada') DEFAULT 'Completada',
    fecha_compra        DATETIME      DEFAULT CURRENT_TIMESTAMP,
    created_at          TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_compra_proveedor FOREIGN KEY (proveedor_id) REFERENCES proveedores(id),
    CONSTRAINT fk_compra_usuario   FOREIGN KEY (usuario_id)   REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  TABLA: compra_detalles
--  Líneas de detalle de cada compra (productos adquiridos).
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS compra_detalles (
    id               VARCHAR(10)   NOT NULL,
    compra_id        VARCHAR(10)   NOT NULL,
    producto_id      VARCHAR(10)   NOT NULL,
    cantidad         INT           NOT NULL,
    precio_unitario  DECIMAL(10,2) NOT NULL,
    subtotal         DECIMAL(10,2) NOT NULL,
    created_at       TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    updated_at       TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_cdet_compra   FOREIGN KEY (compra_id)   REFERENCES compras(id),
    CONSTRAINT fk_cdet_producto FOREIGN KEY (producto_id) REFERENCES productos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
--  BLOQUE 4: TABLAS DE CAJA Y PAGOS
--  Dependen de: usuarios, ventas, metodos_pago
-- ============================================================

-- ------------------------------------------------------------
--  TABLA: cajas
--  Registro de turnos de caja por usuario.
--  Cada usuario abre su caja al inicio del turno y la cierra
--  al final. Solo puede tener UNA caja Abierta a la vez.
--  monto_apertura: efectivo inicial al abrir.
--  monto_cierre: efectivo contado al cerrar.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS cajas (
    id              VARCHAR(10)   NOT NULL,
    usuario_id      VARCHAR(10)   NOT NULL,
    monto_apertura  DECIMAL(10,2) NOT NULL,
    monto_cierre    DECIMAL(10,2),                             -- NULL hasta que se cierre
    fecha_apertura  DATETIME      DEFAULT CURRENT_TIMESTAMP,
    fecha_cierre    DATETIME,                                  -- NULL hasta que se cierre
    estado          ENUM('Abierta','Cerrada') DEFAULT 'Abierta',
    created_at      TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_caja_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  TABLA: pagos
--  Pagos recibidos por cada venta, asociados a una caja.
--  Una venta puede tener múltiples pagos (pago mixto).
--  referencia: número de operación para pagos digitales.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS pagos (
    id              VARCHAR(10)   NOT NULL,
    venta_id        VARCHAR(10)   NOT NULL,
    caja_id         VARCHAR(10)   NOT NULL,
    metodo_pago_id  VARCHAR(10)   NOT NULL,
    monto           DECIMAL(10,2) NOT NULL,
    referencia      VARCHAR(50),                               -- Nro. operación Yape/Plin/POS
    created_at      TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_pago_venta       FOREIGN KEY (venta_id)       REFERENCES ventas(id),
    CONSTRAINT fk_pago_caja        FOREIGN KEY (caja_id)        REFERENCES cajas(id),
    CONSTRAINT fk_pago_metodo      FOREIGN KEY (metodo_pago_id) REFERENCES metodos_pago(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
--  REACTIVAR FOREIGN KEY CHECKS
-- ============================================================
SET FOREIGN_KEY_CHECKS = 1;


-- ============================================================
--  BLOQUE 5: DATOS INICIALES (SEED)
--  Datos mínimos necesarios para que el sistema funcione
--  desde el primer día sin configuración adicional.
-- ============================================================

-- ------------------------------------------------------------
--  Usuarios del sistema
--  ⚠️  CAMBIAR LAS CONTRASEÑAS ANTES DE PRODUCCIÓN
-- ------------------------------------------------------------
INSERT INTO usuarios (id, name, email, password, rol, estado) VALUES
('1', 'Lleyker Santos',    'admin@makpc.com',    'admin123',    'admin',    1),
('2', 'Carlos Ventas',     'ventas@makpc.com',   'ventas123',   'vendedor', 1),
('3', 'Ana Logística',     'almacen@makpc.com',  'almacen123',  'almacen',  1),
('4', 'Soporte Técnico',   'soporte@makpc.com',  'soporte123',  'vendedor', 1);

-- ------------------------------------------------------------
--  Configuración global de la empresa
-- ------------------------------------------------------------
INSERT INTO configuraciones (id, nombre_empresa, moneda, impuesto, logo_path) VALUES
('1', 'MAK-PC ENTERPRISES S.A.C.', 'PEN', 18.00, NULL);

-- ------------------------------------------------------------
--  Métodos de pago
-- ------------------------------------------------------------
INSERT INTO metodos_pago (id, nombre, requiere_referencia, estado) VALUES
('1', 'Efectivo',                    0, 1),
('2', 'Plin',                        1, 1),
('3', 'Yape',                        1, 1),
('4', 'Transferencia Interbancaria', 1, 1),
('5', 'Tarjeta de Crédito / POS',    1, 1);

-- ------------------------------------------------------------
--  Unidades de medida
-- ------------------------------------------------------------
INSERT INTO unidades_medida (id, nombre, abreviatura) VALUES
('1', 'Unidad',   'UN'),
('2', 'Caja',     'CJ'),
('3', 'Metros',   'MTS'),
('4', 'Paquete',  'PQT');

-- ------------------------------------------------------------
--  Marcas de productos (rubro tecnología/computación)
-- ------------------------------------------------------------
INSERT INTO marcas (id, nombre) VALUES
('1',  'Asus'),
('2',  'Kingston'),
('3',  'Logitech'),
('4',  'Intel'),
('5',  'Cisco'),
('6',  'TP-Link'),
('7',  'HP'),
('8',  'Lenovo'),
('9',  'Dell'),
('10', 'AMD'),
('11', 'Corsair'),
('12', 'Western Digital'),
('13', 'Samsung'),
('14', 'Epson'),
('15', 'Nvidia'),
('16', 'Gigabyte'),
('17', 'MSI'),
('18', 'Ubiquiti'),
('19', 'MikroTik'),
('20', 'Crucial');

-- ------------------------------------------------------------
--  Categorías de productos
-- ------------------------------------------------------------
INSERT INTO categorias (id, nombre, descripcion) VALUES
('1',  'Laptops y Portátiles',    'Equipos portátiles corporativos y gaming'),
('2',  'Procesadores',            'CPUs Intel y AMD'),
('3',  'Placas Madre',            'Motherboards para todas las generaciones'),
('4',  'Memoria RAM',             'Módulos DDR4, DDR5 para PC y Laptop'),
('5',  'Almacenamiento',          'Discos Duros, SSD SATA y NVMe M.2'),
('6',  'Tarjetas de Video',       'GPUs Nvidia y AMD Radeon'),
('7',  'Monitores',               'Pantallas de oficina, diseño y gaming (144Hz+)'),
('8',  'Redes y Conectividad',    'Routers, Switches, Access Points, Cables UTP'),
('9',  'Periféricos',             'Teclados, Mouses, Audífonos, Webcams'),
('10', 'Impresoras y Suministros','Impresoras EcoTank, Láser y tintas');

-- ------------------------------------------------------------
--  Almacenes / Ubicaciones físicas
-- ------------------------------------------------------------
INSERT INTO almacenes (id, nombre, direccion, estado) VALUES
('1', 'Tienda Principal Tumbes', 'Centro de Tumbes',                    1),
('2', 'Almacén Central',         'Zona Industrial Tumbes',              1),
('3', 'Sucursal Piura',          'Centro Comercial Open Plaza Piura',   1);


-- ============================================================
--  FIN DEL SCRIPT
-- ============================================================
--
--  RESUMEN DE TABLAS CREADAS (19 tablas):
--
--  CATÁLOGO BASE:
--    ✔ usuarios          → Acceso al sistema
--    ✔ categorias        → Clasificación de productos
--    ✔ marcas            → Marcas de productos
--    ✔ unidades_medida   → Unidades (UN, CJ, MTS...)
--    ✔ almacenes         → Ubicaciones físicas
--    ✔ clientes          → Compradores
--    ✔ proveedores       → Abastecedores
--    ✔ metodos_pago      → Formas de pago
--    ✔ configuraciones   → Config global del sistema
--
--  INVENTARIO:
--    ✔ productos         → Catálogo de productos
--    ✔ producto_almacen  → Stock por producto/almacén
--    ✔ lotes             → Control de lotes y vencimientos
--    ✔ kardex            → Historial de movimientos
--
--  VENTAS:
--    ✔ ventas            → Cabecera de ventas
--    ✔ venta_detalles    → Líneas de cada venta
--
--  COMPRAS:
--    ✔ compras           → Cabecera de compras
--    ✔ compra_detalles   → Líneas de cada compra
--
--  CAJA:
--    ✔ cajas             → Turnos de caja
--    ✔ pagos             → Pagos por venta/caja
--
-- ============================================================
