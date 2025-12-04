-- ==========================================
-- SCRIPT SQL - BASE DE DATOS: CosmetiCloud
-- ==========================================

CREATE DATABASE IF NOT EXISTS CosmetiCloud;
USE CosmetiCloud;

-- ==============================
-- TABLA: Categorias
-- ==============================
CREATE TABLE Categorias (
  id_categoria INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(20) NOT NULL,
  descripcion TEXT
);

-- ==============================
-- TABLA: Usuarios
-- ==============================
CREATE TABLE Usuarios (
  id_usuario INT AUTO_INCREMENT PRIMARY KEY,
  nombres VARCHAR(100) NOT NULL,
  apPaterno VARCHAR(100),
  apMaterno VARCHAR(100),
  correo VARCHAR(300) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  rol ENUM('admin', 'cliente') DEFAULT 'cliente',
  telefono VARCHAR(10),
  activo BOOLEAN DEFAULT TRUE
);

-- ==============================
-- TABLA: Productos
-- ==============================
CREATE TABLE Productos (
  id_producto INT AUTO_INCREMENT PRIMARY KEY,
  codigo_producto VARCHAR(50),
  nombre VARCHAR(20) NOT NULL,
  descripcion TEXT,
  especificaciones TEXT,
  precio DECIMAL(10,2),
  fecha_caducidad DATE,
  cantidad_stock INT,
  precio_venta DECIMAL(10,2),
  stock_minimo INT DEFAULT 5,
  fk_categoria INT,
  destacado BOOLEAN,
  activo BOOLEAN,
  marca VARCHAR(100),
  descuento FLOAT,
  tipo_producto VARCHAR(100),
  calificacion INT,
  tono VARCHAR(10),
  acabado ENUM('mate', 'brillante', 'satinado', 'luminoso'),
  textura VARCHAR(20),
  FOREIGN KEY (fk_categoria) REFERENCES Categorias(id_categoria)
    ON DELETE SET NULL ON UPDATE CASCADE
);

-- ==============================
-- TABLA: Lotes
-- ==============================
CREATE TABLE Lotes (
  id_lote INT AUTO_INCREMENT PRIMARY KEY,
  fk_producto INT,
  numero_lote VARCHAR(50) UNIQUE,
  cantidad_inicial INT,
  cantidad_actual INT,
  costo_unitario DECIMAL(10,2),
  fecha_compra DATE,
  fecha_caducidad DATE,
  notas TEXT,
  INDEX idx_producto_stock (fk_producto, cantidad_actual),
  FOREIGN KEY (fk_producto) REFERENCES Productos(id_producto)
    ON DELETE CASCADE ON UPDATE CASCADE
);

-- ==============================
-- TABLA: ImagenesProducto
-- ==============================
CREATE TABLE ImagenesProducto (
  id_imagen INT AUTO_INCREMENT PRIMARY KEY,
  fk_producto INT,
  url_imagen TEXT,
  es_principal BOOLEAN DEFAULT FALSE,
  orden INT DEFAULT 0,
  FOREIGN KEY (fk_producto) REFERENCES Productos(id_producto)
    ON DELETE CASCADE ON UPDATE CASCADE
);

-- ==============================
-- TABLA: Direcciones
-- ==============================
CREATE TABLE Direcciones (
  id_direcciones INT AUTO_INCREMENT PRIMARY KEY,
  fk_usuario INT,
  nombre_completo VARCHAR(200),
  calle VARCHAR(200),
  numero_exterior VARCHAR(20),
  numero_interior VARCHAR(20),
  colonia VARCHAR(100),
  ciudad VARCHAR(100),
  estado VARCHAR(100),
  codigo_postal VARCHAR(10),
  pais VARCHAR(100) DEFAULT 'México',
  prederminado BOOLEAN,
  FOREIGN KEY (fk_usuario) REFERENCES Usuarios(id_usuario)
    ON DELETE CASCADE ON UPDATE CASCADE
);

-- ==============================
-- TABLA: Pedidos
-- ==============================
CREATE TABLE Pedidos (
  id_pedido INT AUTO_INCREMENT PRIMARY KEY,
  numero_pedido VARCHAR(50) UNIQUE,
  fecha DATETIME,
  fk_direccion INT,
  fk_usuario INT,
  numero_rastreo VARCHAR(100),
  total FLOAT,
  fecha_envio DATETIME,
  fecha_entrega DATETIME,
  metodo_pago ENUM('oxxo', 'mastercard', 'debito'),
  envio ENUM('intertacional', 'nacional', 'express', 'estandar'),
  estado ENUM('pendiente', 'en preparación', 'enviado', 'en tránsito', 'entregado'),
  FOREIGN KEY (fk_direccion) REFERENCES Direcciones(id_direcciones)
    ON DELETE SET NULL ON UPDATE CASCADE,
  FOREIGN KEY (fk_usuario) REFERENCES Usuarios(id_usuario)
    ON DELETE CASCADE ON UPDATE CASCADE
);

-- ==============================
-- TABLA: CodigosDescuento
-- ==============================
CREATE TABLE CodigosDescuento (
  id_codigo INT AUTO_INCREMENT PRIMARY KEY,
  codigo INT,
  fecha_inicio DATETIME,
  fecha_expiracion DATETIME,
  uso_maximo INT DEFAULT NULL,
  uso_actual INT DEFAULT 0,
  fk_producto INT,
  estado BOOLEAN,
  descuento FLOAT,
  FOREIGN KEY (fk_producto) REFERENCES Productos(id_producto)
    ON DELETE SET NULL ON UPDATE CASCADE
);

-- ==============================
-- TABLA: DetallePedido
-- ==============================
CREATE TABLE DetallePedido (
  id_detalle INT AUTO_INCREMENT PRIMARY KEY,
  fk_pedido INT,
  fk_producto INT,
  cantidad INT,
  precio_unitario FLOAT,
  subtotal FLOAT,
  descuento DECIMAL(10,2) DEFAULT 0,
  fk_codigo_descuento INT,
  FOREIGN KEY (fk_pedido) REFERENCES Pedidos(id_pedido)
    ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (fk_producto) REFERENCES Productos(id_producto)
    ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (fk_codigo_descuento) REFERENCES CodigosDescuento(id_codigo)
    ON DELETE SET NULL ON UPDATE CASCADE
);

-- ==============================
-- TABLA: Devoluciones
-- ==============================
CREATE TABLE Devoluciones (
  id_devolucion INT AUTO_INCREMENT PRIMARY KEY,
  fk_detalle INT,
  fecha_solicitud DATETIME,
  motivo VARCHAR(200),
  estado ENUM('pendiente', 'aprobada', 'rechazada', 'reembolsada'),
  observaciones VARCHAR(200),
  monto_reembolso DECIMAL(10,2),
  FOREIGN KEY (fk_detalle) REFERENCES DetallePedido(id_detalle)
    ON DELETE CASCADE ON UPDATE CASCADE
);

-- ==============================
-- TABLA: Reseñas
-- ==============================
CREATE TABLE Reseñas (
  id_reseña INT AUTO_INCREMENT PRIMARY KEY,
  fk_producto INT,
  fk_usuario INT,
  reseña TEXT,
  calificacion INT,
  FOREIGN KEY (fk_producto) REFERENCES Productos(id_producto)
    ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (fk_usuario) REFERENCES Usuarios(id_usuario)
    ON DELETE CASCADE ON UPDATE CASCADE
);

-- ==============================
-- TABLA: Favoritos
-- ==============================
CREATE TABLE Favoritos (
  id_favorito INT AUTO_INCREMENT PRIMARY KEY,
  fk_usuario INT,
  fk_producto INT,
  FOREIGN KEY (fk_usuario) REFERENCES Usuarios(id_usuario)
    ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (fk_producto) REFERENCES Productos(id_producto)
    ON DELETE CASCADE ON UPDATE CASCADE
);

-- ==============================
-- TABLA: Notificaciones
-- ==============================
CREATE TABLE Notificaciones (
  id_notificacion INT AUTO_INCREMENT PRIMARY KEY,
  fk_usuario INT,
  tipo ENUM('pedido_estado', 'pedido_envio', 'pedido_entregado', 'devolucion_estado', 'promocion'),
  titulo VARCHAR(100),
  mensaje TEXT,
  fecha DATETIME,
  leida BOOLEAN,
  canal ENUM('email', 'plataforma', 'ambos'),
  referencia_id INT,
  FOREIGN KEY (fk_usuario) REFERENCES Usuarios(id_usuario)
    ON DELETE CASCADE ON UPDATE CASCADE
);

-- ==============================
-- TABLA: PreferenciasNotificaciones
-- ==============================
CREATE TABLE PreferenciasNotificaciones (
  id_preferencia INT AUTO_INCREMENT PRIMARY KEY,
  fk_usuario INT,
  notificar_pedidos BOOLEAN,
  notificar_devoluciones BOOLEAN,
  notificar_promociones BOOLEAN,
  canal_preferido ENUM('email', 'plataforma', 'ambos'),
  FOREIGN KEY (fk_usuario) REFERENCES Usuarios(id_usuario)
    ON DELETE CASCADE ON UPDATE CASCADE
);
