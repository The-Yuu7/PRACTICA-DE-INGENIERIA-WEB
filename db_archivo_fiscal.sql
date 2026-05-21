-- ============================================================
-- SISTEMA DE CONTROL DE CARPETAS FISCALES - ARCHIVO CENTRAL
-- Universidad Continental - Ingeniería Web
-- Base de datos: db_archivo_fiscal
-- ============================================================

CREATE DATABASE IF NOT EXISTS db_archivo_fiscal
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_archivo_fiscal;

-- ============================================================
-- TABLA: fiscalias
-- Entidad maestra - debe pre-registrarse
-- ============================================================
CREATE TABLE fiscalias (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo      VARCHAR(20)  NOT NULL UNIQUE COMMENT 'Ej: 4FPPC HYO',
    nombre      VARCHAR(150) NOT NULL,
    activo      TINYINT(1)   NOT NULL DEFAULT 1,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB COMMENT='Fiscalías registradas';

-- ============================================================
-- TABLA: despachos
-- Entidad maestra - pertenece a una fiscalía
-- ============================================================
CREATE TABLE despachos (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    fiscalia_id INT UNSIGNED NOT NULL,
    nombre      VARCHAR(150) NOT NULL COMMENT 'Ej: 3D',
    activo      TINYINT(1)   NOT NULL DEFAULT 1,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_despacho_fiscalia
        FOREIGN KEY (fiscalia_id) REFERENCES fiscalias(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB COMMENT='Despachos por fiscalía';

-- ============================================================
-- TABLA: carpetas
-- Entidad principal del sistema
-- ============================================================
CREATE TABLE carpetas (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nro_carpeta_fiscal  VARCHAR(30)  NOT NULL UNIQUE COMMENT 'Ej: 12-2026',
    imputado            VARCHAR(200) NOT NULL,
    agraviado           VARCHAR(200) NOT NULL,
    delito              VARCHAR(200) NOT NULL,
    fiscalia_id         INT UNSIGNED NOT NULL,
    despacho_id         INT UNSIGNED NOT NULL,
    fiscal_responsable  VARCHAR(200) NOT NULL,
    folios              INT UNSIGNED NOT NULL DEFAULT 0,
    correo_electronico  VARCHAR(150) NOT NULL,
    estado              ENUM(
                            'ARCHIVO_CENTRAL',
                            'PRESTADA',
                            'DEVUELTA',
                            'DESARCHIVADA'
                        ) NOT NULL DEFAULT 'ARCHIVO_CENTRAL'
                        COMMENT 'Estado actual de la carpeta',
    estado_archivo      VARCHAR(80)  NOT NULL DEFAULT 'ARCHIVO CONSENTIDO'
                        COMMENT 'Ej: ARCHIVO CONSENTIDO',
    fecha_registro      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    created_at          DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_carpeta_fiscalia
        FOREIGN KEY (fiscalia_id) REFERENCES fiscalias(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_carpeta_despacho
        FOREIGN KEY (despacho_id) REFERENCES despachos(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB COMMENT='Carpetas fiscales del archivo central';

-- ============================================================
-- TABLA: prestamos
-- Registro de préstamos de carpetas
-- ============================================================
CREATE TABLE prestamos (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    carpeta_id          INT UNSIGNED NOT NULL,
    fiscalia_solicitante VARCHAR(150) NOT NULL,
    solicitante         VARCHAR(200) NOT NULL,
    fecha_prestamo      DATE         NOT NULL,
    motivo              VARCHAR(500) NOT NULL,
    estado              ENUM('ACTIVO', 'DEVUELTO') NOT NULL DEFAULT 'ACTIVO',
    correo_alerta_5_enviado  TINYINT(1) NOT NULL DEFAULT 0
                             COMMENT '1 si ya se envió correo a los 5 días',
    correo_alerta_10_enviado TINYINT(1) NOT NULL DEFAULT 0
                             COMMENT '1 si ya se envió correo a los 10 días',
    created_at          DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_prestamo_carpeta
        FOREIGN KEY (carpeta_id) REFERENCES carpetas(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB COMMENT='Préstamos de carpetas fiscales';

-- ============================================================
-- TABLA: devoluciones
-- Registro de devoluciones de carpetas prestadas
-- ============================================================
CREATE TABLE devoluciones (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    carpeta_id      INT UNSIGNED NOT NULL,
    prestamo_id     INT UNSIGNED NOT NULL,
    fecha_devolucion DATE        NOT NULL,
    verificado_por  VARCHAR(200) NOT NULL COMMENT 'Persona que verifica la devolución',
    observaciones   TEXT,
    created_at      DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_devolucion_carpeta
        FOREIGN KEY (carpeta_id) REFERENCES carpetas(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_devolucion_prestamo
        FOREIGN KEY (prestamo_id) REFERENCES prestamos(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB COMMENT='Devoluciones de carpetas prestadas';

-- ============================================================
-- TABLA: desarchivamientos
-- Registro de carpetas desarchivadas (estado final)
-- ============================================================
CREATE TABLE desarchivamientos (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    carpeta_id          INT UNSIGNED NOT NULL,
    solicitante         VARCHAR(200) NOT NULL,
    motivo              TEXT         NOT NULL,
    fecha_desarchivamiento DATE      NOT NULL,
    registrado_por      VARCHAR(200) NOT NULL,
    created_at          DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_desarchivamiento_carpeta
        FOREIGN KEY (carpeta_id) REFERENCES carpetas(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB COMMENT='Carpetas desarchivadas (estado final irreversible)';

-- ============================================================
-- TABLA: historico_movimientos
-- Log completo de todos los movimientos de cada carpeta
-- ============================================================
CREATE TABLE historico_movimientos (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    carpeta_id          INT UNSIGNED NOT NULL,
    tipo_movimiento     ENUM(
                            'INGRESO',
                            'PRESTAMO',
                            'DEVOLUCION',
                            'DESARCHIVAMIENTO'
                        ) NOT NULL,
    descripcion         TEXT         NOT NULL
                        COMMENT 'Detalle legible del movimiento',
    usuario_responsable VARCHAR(200) NOT NULL,
    fecha_movimiento    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_historico_carpeta
        FOREIGN KEY (carpeta_id) REFERENCES carpetas(id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB COMMENT='Historial completo de movimientos por carpeta';

-- ============================================================
-- ÍNDICES adicionales para mejorar búsquedas
-- ============================================================
CREATE INDEX idx_carpetas_estado        ON carpetas(estado);
CREATE INDEX idx_carpetas_fiscalia      ON carpetas(fiscalia_id);
CREATE INDEX idx_carpetas_despacho      ON carpetas(despacho_id);
CREATE INDEX idx_carpetas_fecha         ON carpetas(fecha_registro);
CREATE INDEX idx_prestamos_estado       ON prestamos(estado);
CREATE INDEX idx_prestamos_carpeta      ON prestamos(carpeta_id);
CREATE INDEX idx_historico_carpeta      ON historico_movimientos(carpeta_id);
CREATE INDEX idx_historico_tipo         ON historico_movimientos(tipo_movimiento);

-- ============================================================
-- DATOS DE PRUEBA - Fiscalías
-- ============================================================
INSERT INTO fiscalias (codigo, nombre) VALUES
('4FPPC HYO', 'Cuarta Fiscalía Provincial Penal Corporativa de Huancayo'),
('1FPPC HYO', 'Primera Fiscalía Provincial Penal Corporativa de Huancayo'),
('2FPPC HYO', 'Segunda Fiscalía Provincial Penal Corporativa de Huancayo'),
('3FPPC HYO', 'Tercera Fiscalía Provincial Penal Corporativa de Huancayo'),
('FPFC HYO',  'Fiscalía Provincial de Familia Corporativa de Huancayo');

-- ============================================================
-- DATOS DE PRUEBA - Despachos
-- ============================================================
INSERT INTO despachos (fiscalia_id, nombre) VALUES
(1, '3D'),
(1, '1D'),
(1, '2D'),
(2, '1D'),
(2, '2D'),
(3, '1D'),
(3, '2D'),
(4, '1D'),
(5, '1D');

-- ============================================================
-- DATOS DE PRUEBA - Carpeta del ejemplo del examen
-- ============================================================
INSERT INTO carpetas (
    nro_carpeta_fiscal, imputado, agraviado, delito,
    fiscalia_id, despacho_id, fiscal_responsable,
    folios, correo_electronico,
    estado, estado_archivo, fecha_registro
) VALUES (
    '12-2026',
    'JUAN PEREZ QUIJADA',
    'ROSA CARDENAS PONCE',
    'ROBO SIMPLE',
    1, 1,
    'MILAGROS AMAYA LINARES',
    200,
    'mila@gmail.com',
    'ARCHIVO_CENTRAL',
    'ARCHIVO CONSENTIDO',
    NOW()
);

-- Histórico: ingreso inicial de la carpeta de prueba
INSERT INTO historico_movimientos (
    carpeta_id, tipo_movimiento, descripcion, usuario_responsable
) VALUES (
    1,
    'INGRESO',
    'Carpeta ingresada al Archivo Central. N°: 12-2026. Delito: ROBO SIMPLE. Fiscalía: 4FPPC HYO. Despacho: 3D.',
    'ADMINISTRADOR SISTEMA'
);

-- ============================================================
-- VISTA: vista_carpetas_completa
-- Para consultas con joins ya resueltos
-- ============================================================
CREATE OR REPLACE VIEW vista_carpetas_completa AS
SELECT
    c.id,
    c.nro_carpeta_fiscal,
    c.imputado,
    c.agraviado,
    c.delito,
    f.codigo        AS fiscalia_codigo,
    f.nombre        AS fiscalia_nombre,
    d.nombre        AS despacho_nombre,
    c.fiscal_responsable,
    c.folios,
    c.correo_electronico,
    c.estado,
    c.estado_archivo,
    c.fecha_registro
FROM carpetas c
INNER JOIN fiscalias f ON c.fiscalia_id = f.id
INNER JOIN despachos d ON c.despacho_id = d.id;

-- ============================================================
-- VISTA: vista_prestamos_activos
-- Para el reporte con semáforo de alertas
-- ============================================================
CREATE OR REPLACE VIEW vista_prestamos_activos AS
SELECT
    p.id                    AS prestamo_id,
    c.nro_carpeta_fiscal,
    c.imputado,
    c.correo_electronico,
    f.codigo                AS fiscalia_solicitante_codigo,
    p.fiscalia_solicitante,
    p.solicitante,
    p.fecha_prestamo,
    p.motivo,
    DATEDIFF(CURDATE(), p.fecha_prestamo) AS dias_transcurridos,
    CASE
        WHEN DATEDIFF(CURDATE(), p.fecha_prestamo) <= 3  THEN 'VERDE'
        WHEN DATEDIFF(CURDATE(), p.fecha_prestamo) <= 5  THEN 'AMARILLO'
        ELSE 'ROJO'
    END                     AS semaforo,
    p.correo_alerta_5_enviado,
    p.correo_alerta_10_enviado
FROM prestamos p
INNER JOIN carpetas  c ON p.carpeta_id  = c.id
INNER JOIN fiscalias f ON c.fiscalia_id = f.id
WHERE p.estado = 'ACTIVO';

-- ============================================================
-- VISTA: vista_devoluciones
-- Para el reporte de carpetas devueltas
-- ============================================================
CREATE OR REPLACE VIEW vista_devoluciones AS
SELECT
    dv.id               AS devolucion_id,
    c.nro_carpeta_fiscal,
    c.imputado,
    f.codigo            AS fiscalia_codigo,
    d.nombre            AS despacho_nombre,
    p.solicitante,
    p.fecha_prestamo,
    dv.fecha_devolucion,
    DATEDIFF(dv.fecha_devolucion, p.fecha_prestamo) AS dias_prestado,
    dv.verificado_por,
    dv.observaciones
FROM devoluciones dv
INNER JOIN carpetas  c  ON dv.carpeta_id  = c.id
INNER JOIN prestamos p  ON dv.prestamo_id = p.id
INNER JOIN fiscalias f  ON c.fiscalia_id  = f.id
INNER JOIN despachos d  ON c.despacho_id  = d.id;
