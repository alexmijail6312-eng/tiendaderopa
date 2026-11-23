-- ============================================================
-- TIENDA EMI — Script completo de base de datos
-- MySQL 8 · utf8mb4
-- Importar en phpMyAdmin o con: mysql -u root -p < tienda_emi.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS tienda_emi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tienda_emi;

-- ── Usuarios del sistema ──────────────────────────────────────
CREATE TABLE IF NOT EXISTS usuarios (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    nombre_completo  VARCHAR(100) NOT NULL,
    usuario          VARCHAR(50)  UNIQUE NOT NULL,
    password_hash    VARCHAR(255) NOT NULL,
    rol              ENUM('admin','cadete') DEFAULT 'cadete',
    intentos_fallidos INT DEFAULT 0,
    bloqueado_hasta  DATETIME NULL,
    creado_en        TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── Categorías ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS categorias (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL
) ENGINE=InnoDB;

INSERT INTO categorias (nombre) VALUES
('Uniformes Completos'),
('Insignias y Distintivos'),
('Accesorios Reglamentarios'),
('Insumos y Mantenimiento');

-- ── Productos (46 artículos) ──────────────────────────────────
CREATE TABLE IF NOT EXISTS productos (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    nombre         VARCHAR(120) NOT NULL,
    categoria_id   INT NOT NULL,
    subcategoria   VARCHAR(100),
    talla          VARCHAR(10),
    precio         DECIMAL(10,2) NOT NULL,
    stock_actual   INT DEFAULT 0,
    stock_minimo   INT DEFAULT 5,
    imagen         VARCHAR(255),
    descripcion    TEXT,
    requiere_texto TINYINT(1) DEFAULT 0,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
) ENGINE=InnoDB;

-- ── Pedidos ───────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS pedidos (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id   INT NULL,
    nombre_cliente VARCHAR(100) NULL,
    fecha        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    estado       ENUM('Recibido','En Proceso','Listo','Entregado') DEFAULT 'Recibido',
    metodo_pago  ENUM('Caja','Transferencia','Efectivo') NOT NULL,
    total        DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

-- ── Detalle de pedido ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS detalle_pedido (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id           INT NOT NULL,
    producto_id         INT NOT NULL,
    cantidad            INT NOT NULL DEFAULT 1,
    precio_unitario     DECIMAL(10,2) NOT NULL,
    talla               VARCHAR(10) NULL,
    texto_personalizado VARCHAR(50)  NULL,
    FOREIGN KEY (pedido_id)   REFERENCES pedidos(id),
    FOREIGN KEY (producto_id) REFERENCES productos(id)
) ENGINE=InnoDB;

-- ============================================================
-- DATOS INICIALES — 46 PRODUCTOS
-- ============================================================

INSERT INTO productos (nombre, categoria_id, subcategoria, talla, precio, stock_actual, stock_minimo, imagen, descripcion, requiere_texto) VALUES

-- ── CATEGORÍA 1: Uniformes Completos ──────────────────────────
('Uniforme 4A Saco Hombre',  1, 'Uniformes de Asistencia', NULL, 350.00, 15, 5,
 'productos/uniformes/4a-saco-hombre.jpg',
 'Saco azul de asistencia reglamentario para varones. Tela de alta calidad con bordado institucional.', 0),

('Uniforme 4A Saco Dama',    1, 'Uniformes de Asistencia', NULL, 350.00, 12, 5,
 'productos/uniformes/4a-saco-dama.jpg',
 'Saco azul de asistencia reglamentario para damas. Incluye hombreras y botones institucionales.', 0),

('Pantalón de Vestir Azul',  1, 'Prendas de Asistencia', NULL, 180.00, 20, 5,
 'productos/uniformes/pantalon.jpg',
 'Pantalón de vestir azul institucional, corte recto, tela de gabardina.', 0),

('Falda de Vestir Azul',     1, 'Prendas de Asistencia', NULL, 165.00, 18, 5,
 'productos/uniformes/falda.jpg',
 'Falda azul institucional, corte recto, a la rodilla, tela de gabardina.', 0),

('Camisa Blanca Hombre',     1, 'Prendas de Asistencia', NULL, 95.00, 30, 8,
 'productos/uniformes/camisa-blanca-h.jpg',
 'Camisa blanca de manga larga con escudo bordado. Tela popelín.', 0),

('Camisa Blanca Dama',       1, 'Prendas de Asistencia', NULL, 95.00, 25, 8,
 'productos/uniformes/camisa-blanca-d.jpg',
 'Camisa blanca de manga larga con escudo bordado, corte dama.', 0),

('Traje de Lunes (Completo)', 1, 'Uniformes Especiales', NULL, 520.00, 8, 3,
 'productos/uniformes/traje-lunes.jpg',
 'Conjunto completo para desfiles de lunes: saco, pantalón/falda y camisa blanca.', 0),

('Uniforme Deportivo Completo', 1, 'Uniformes Deportivos', NULL, 220.00, 22, 5,
 'productos/uniformes/deportivo-completo.jpg',
 'Conjunto deportivo institucional: camiseta + pantalón corto con escudo EMI.', 0),

-- ── CATEGORÍA 2: Insignias y Distintivos ─────────────────────
('Jineta de 1° Año',  2, 'Jinetas por Año', NULL, 25.00, 50, 10,
 'productos/insignias/jineta-1.png',
 'Jineta metálica plateada para cadetes de primer año.', 0),

('Jineta de 2° Año',  2, 'Jinetas por Año', NULL, 25.00, 45, 10,
 'productos/insignias/jineta-2.png',
 'Jineta metálica para cadetes de segundo año.', 0),

('Jineta de 3° Año',  2, 'Jinetas por Año', NULL, 28.00, 40, 10,
 'productos/insignias/jineta-3.png',
 'Jineta metálica para cadetes de tercer año.', 0),

('Jineta de 4° Año',  2, 'Jinetas por Año', NULL, 28.00, 35, 10,
 'productos/insignias/jineta-4.png',
 'Jineta metálica para cadetes de cuarto año.', 0),

('Jineta de 5° Año',  2, 'Jinetas por Año', NULL, 32.00, 30, 10,
 'productos/insignias/jineta-5.png',
 'Jineta metálica dorada para cadetes de quinto año.', 0),

('Apache (Tropa)',    2, 'Distintivos', NULL, 18.00, 60, 15,
 'productos/insignias/apache.png',
 'Insignia de apache reglamentaria para tropa.', 0),

('Marbete Bordado (Personalizado)', 2, 'Distintivos', NULL, 35.00, 100, 20,
 'productos/insignias/marbete.png',
 'Marbete con apellido bordado en hilo dorado. Ingresa tu apellido al agregar.', 1),

('Parche Tipo de Sangre A+',   2, 'Parches de Sangre', NULL, 12.00, 40, 10,
 'productos/insignias/parche-sangre-Apos.png', 'Parche bordado tipo de sangre A positivo.', 0),

('Parche Tipo de Sangre A-',   2, 'Parches de Sangre', NULL, 12.00, 35, 10,
 'productos/insignias/parche-sangre-Aneg.png', 'Parche bordado tipo de sangre A negativo.', 0),

('Parche Tipo de Sangre B+',   2, 'Parches de Sangre', NULL, 12.00, 30, 10,
 'productos/insignias/parche-sangre-Bpos.png', 'Parche bordado tipo de sangre B positivo.', 0),

('Parche Tipo de Sangre B-',   2, 'Parches de Sangre', NULL, 12.00, 25, 10,
 'productos/insignias/parche-sangre-Bneg.png', 'Parche bordado tipo de sangre B negativo.', 0),

('Parche Tipo de Sangre AB+',  2, 'Parches de Sangre', NULL, 12.00, 20, 10,
 'productos/insignias/parche-sangre-ABpos.png', 'Parche bordado tipo de sangre AB positivo.', 0),

('Parche Tipo de Sangre AB-',  2, 'Parches de Sangre', NULL, 12.00, 15, 10,
 'productos/insignias/parche-sangre-ABneg.png', 'Parche bordado tipo de sangre AB negativo.', 0),

('Parche Tipo de Sangre O+',   2, 'Parches de Sangre', NULL, 12.00, 50, 10,
 'productos/insignias/parche-sangre-Opos.png', 'Parche bordado tipo de sangre O positivo.', 0),

('Parche Tipo de Sangre O-',   2, 'Parches de Sangre', NULL, 12.00, 45, 10,
 'productos/insignias/parche-sangre-Oneg.png', 'Parche bordado tipo de sangre O negativo.', 0),

('Parche EMI Grande',          2, 'Parches Institucionales', NULL, 22.00, 60, 12,
 'productos/insignias/parche-emi-grande.png', 'Parche bordado con escudo EMI, tamaño grande (8cm).', 0),

('Parche EMI Pequeño',         2, 'Parches Institucionales', NULL, 18.00, 70, 12,
 'productos/insignias/parche-emi-pequeno.png', 'Parche bordado con escudo EMI, tamaño pequeño (4cm).', 0),

('Insignia de Pecho',          2, 'Distintivos', NULL, 45.00, 30, 8,
 'productos/insignias/insignia-pecho.png', 'Insignia metálica institucional de pecho.', 0),

('Cordón Institucional',       2, 'Distintivos', NULL, 30.00, 40, 10,
 'productos/insignias/cordon.png', 'Cordón trenzado azul y dorado para uso reglamentario.', 0),

('Escarapela Institucional',   2, 'Distintivos', NULL, 15.00, 80, 20,
 'productos/insignias/escarapela.png', 'Escarapela con los colores institucionales EMI.', 0),

-- ── CATEGORÍA 3: Accesorios Reglamentarios ───────────────────
('Botas de Combate (Hombre)', 3, 'Calzado', NULL, 280.00, 18, 5,
 'productos/accesorios/botas-combate-h.jpg',
 'Botas de cuero negro reglamentarias para varones. Puntera reforzada.', 0),

('Botas de Combate (Dama)',   3, 'Calzado', NULL, 265.00, 14, 5,
 'productos/accesorios/botas-combate-d.jpg',
 'Botas de cuero negro reglamentarias para damas.', 0),

('Cinturón Reglamentario',    3, 'Cinturones', NULL, 55.00, 35, 8,
 'productos/accesorios/cinturon.jpg',
 'Cinturón negro de cuero con hebilla institucional cromada.', 0),

('Quepi Institucional',       3, 'Gorras y Quepis', NULL, 120.00, 20, 5,
 'productos/accesorios/quepi.jpg',
 'Quepi azul con escudo metálico bordado. Talla ajustable.', 0),

('Medias Negras (par)',        3, 'Medias', NULL, 18.00, 60, 15,
 'productos/accesorios/medias-negras.jpg',
 'Par de medias negras de algodón para uso en uniforme de asistencia.', 0),

('Medias Blancas (par)',       3, 'Medias', NULL, 18.00, 55, 15,
 'productos/accesorios/medias-blancas.jpg',
 'Par de medias blancas para uso en uniforme deportivo.', 0),

('Ligas para Botas',          3, 'Accesorios de Calzado', NULL, 12.00, 80, 20,
 'productos/accesorios/ligas-botas.jpg',
 'Ligas elásticas negras para sujetar el pantalón sobre las botas.', 0),

('Pisacorbatas Institucional', 3, 'Accesorios de Vestir', NULL, 38.00, 45, 10,
 'productos/accesorios/pisacorbatas.jpg',
 'Pisacorbatas metálico cromado con escudo EMI grabado.', 0),

('Corbata Azul Institucional', 3, 'Accesorios de Vestir', NULL, 42.00, 30, 8,
 'productos/accesorios/corbata-azul.jpg',
 'Corbata azul reglamentaria con textura diagonal.', 0),

('Guantes Blancos (par)',      3, 'Accesorios de Desfile', NULL, 25.00, 50, 12,
 'productos/accesorios/guantes-blancos.jpg',
 'Par de guantes blancos de algodón para actos de desfile.', 0),

('Banda de Pecho',             3, 'Accesorios de Desfile', NULL, 65.00, 15, 4,
 'productos/accesorios/banda-pecho.jpg',
 'Banda azul y dorada de pecho para actos formales y desfiles.', 0),

('Cinto de Gala',              3, 'Cinturones', NULL, 75.00, 12, 4,
 'productos/accesorios/cinto-gala.jpg',
 'Cinto de gala con hebilla dorada para uniformes de ceremonia.', 0),

-- ── CATEGORÍA 4: Insumos y Mantenimiento ─────────────────────
('Betún Negro (75ml)',         4, 'Mantenimiento de Calzado', NULL, 12.00, 100, 20,
 'productos/insumos/betun-negro.jpg',
 'Betún en pasta para lustrar y conservar el cuero negro de las botas.', 0),

('Lustrina para Botas',        4, 'Mantenimiento de Calzado', NULL, 8.00, 120, 25,
 'productos/insumos/lustrina.jpg',
 'Cepillo redondo para aplicar y lustrar betún.', 0),

('Kit de Costura Básico',      4, 'Mantenimiento de Uniformes', NULL, 22.00, 50, 10,
 'productos/insumos/kit-costura.jpg',
 'Kit con agujas, hilo azul/blanco/negro, dedal y tijeras pequeñas.', 0),

('Hilo Azul Institucional (100m)', 4, 'Insumos de Costura', NULL, 6.00, 80, 20,
 'productos/insumos/hilo-azul.jpg',
 'Hilo de algodón azul institucional para reparaciones de uniforme.', 0),

('Impermeabilizante para Botas (200ml)', 4, 'Mantenimiento de Calzado', NULL, 18.00, 40, 10,
 'productos/insumos/impermeabilizante.jpg',
 'Spray impermeabilizante para botas de cuero. Protege y conserva el material.', 0),

('Parche Adhesivo Tela (10 uds)', 4, 'Mantenimiento de Uniformes', NULL, 14.00, 60, 15,
 'productos/insumos/parche-adhesivo.jpg',
 'Set de 10 parches adhesivos de tela azul para reparaciones rápidas de uniforme.', 0);

-- ============================================================
-- USUARIO ADMINISTRADOR DE PRUEBA
-- Contraseña: admin123
-- Generar hash real con: php -r "echo password_hash('admin123', PASSWORD_BCRYPT);"
-- Reemplazar el hash de abajo con el generado.
-- ============================================================
INSERT INTO usuarios (nombre_completo, usuario, password_hash, rol) VALUES
('Administrador EMI', 'admin',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'admin');
-- NOTA: El hash de arriba corresponde a la contraseña 'password' (hash de ejemplo de Laravel).
-- Para usar 'admin123', ejecuta en PHP:
--   php -r "echo password_hash('admin123', PASSWORD_BCRYPT);"
-- y reemplaza el hash en la línea de INSERT o actualiza con:
-- UPDATE usuarios SET password_hash='TU_HASH_AQUI' WHERE usuario='admin';

-- ============================================================
-- PEDIDOS DE DEMOSTRACIÓN
-- ============================================================
INSERT INTO pedidos (nombre_cliente, estado, metodo_pago, total) VALUES
('Cadete Pérez Mamani',      'Recibido',   'Caja',           530.00),
('Cadete Flores Quispe',     'En Proceso', 'Transferencia',  350.00),
('Cadete Mamani Condori',    'Listo',      'Efectivo',        67.00),
('Cadete Torrez Villca',     'Entregado',  'Caja',           742.00),
('Cadete Soria Huanca',      'Recibido',   'Transferencia',  220.00),
('Cadete Quispe Apaza',      'En Proceso', 'Caja',           168.00),
('Cadete Vargas Lima',       'Entregado',  'Efectivo',       450.00),
('Cadete Choque Blanco',     'Recibido',   'Transferencia',  120.00);

INSERT INTO detalle_pedido (pedido_id, producto_id, cantidad, precio_unitario, talla) VALUES
(1, 1, 1, 350.00, 'M'),   -- Uniforme 4A Saco Hombre
(1, 3, 1, 180.00, '32'),  -- Pantalón
(2, 1, 1, 350.00, 'L'),   -- Uniforme 4A Saco Hombre
(3, 9, 1,  25.00, NULL),  -- Jineta 1° Año
(3, 15,1,  35.00, NULL),  -- Marbete Bordado
(3, 16,1,  12.00, NULL),  -- Parche A+
(4, 7, 1, 520.00, 'M'),   -- Traje Lunes
(4, 30,1,  55.00, NULL),  -- Cinturón
(4, 36,1,  38.00, NULL),  -- Pisacorbatas
(5, 8, 1, 220.00, 'S'),   -- Uniforme Deportivo
(6, 9, 2,  25.00, NULL),  -- Jineta 1° Año x2
(6, 23,1,  12.00, NULL),  -- Parche O+
(7, 2, 1, 350.00, 'S'),   -- Uniforme 4A Saco Dama
(7, 4, 1, 165.00, '28'),  -- Falda
(8, 14,2,  18.00, NULL),  -- Apache x2
(8, 15,2,  35.00, NULL);  -- Marbete x2
