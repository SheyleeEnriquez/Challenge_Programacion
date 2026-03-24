SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;
SET collation_connection = 'utf8mb4_unicode_ci';
SET foreign_key_checks = 0;

CREATE DATABASE IF NOT EXISTS employee_challenge
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE employee_challenge;

-- ------------------------------------------------------------
-- TABLE: region
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS region (
    id_region       TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre_region   VARCHAR(60) NOT NULL,
    PRIMARY KEY (id_region),
    UNIQUE KEY uq_region_nombre (nombre_region)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

INSERT INTO region (id_region, nombre_region)
VALUES
    (1, 'Sierra'),
    (2, 'Costa'),
    (3, 'Insular'),
    (4, 'Amazonía')
ON DUPLICATE KEY UPDATE
    nombre_region = VALUES(nombre_region);

-- ------------------------------------------------------------
-- TABLE: provincia
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS provincia (
    id_provincia            SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre_provincia        VARCHAR(80) NOT NULL,
    capital_provincia       VARCHAR(80) NOT NULL,
    descripcion_provincia   TEXT NULL,
    poblacion_provincia     INT UNSIGNED NULL,
    superficie_provincia    DECIMAL(10,2) NULL,
    latitud_provincia       DECIMAL(10,6) NULL,
    longitud_provincia      DECIMAL(10,6) NULL,
    id_region               TINYINT UNSIGNED NOT NULL,

    PRIMARY KEY (id_provincia),
    UNIQUE KEY uq_provincia_nombre (nombre_provincia),

    CONSTRAINT fk_provincia_region
        FOREIGN KEY (id_region)
        REFERENCES region (id_region)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- TABLE: empleado
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS empleado (
    id_empleado              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombres                  VARCHAR(100) NOT NULL,
    apellidos                VARCHAR(100) NOT NULL,
    cedula                   CHAR(10) NOT NULL,
    email                    VARCHAR(150) NOT NULL,
    telefono                 VARCHAR(15) NOT NULL,
    id_provincia             SMALLINT UNSIGNED NOT NULL,
    fecha_nacimiento         DATE NOT NULL,
    direccion                VARCHAR(255) NULL,
    observaciones            TEXT NULL,
    foto                     VARCHAR(255) NULL,
    fecha_ingreso            DATE NOT NULL,
    cargo                    VARCHAR(100) NOT NULL,
    departamento             VARCHAR(100) NOT NULL,
    id_provincia_laboral     SMALLINT UNSIGNED NOT NULL,
    sueldo                   DECIMAL(10,2) NOT NULL DEFAULT 530.00,
    jornada_parcial          TINYINT(1) NOT NULL DEFAULT 0,
    observaciones_laborales  TEXT NULL,
    estado_laboral           TINYINT UNSIGNED NOT NULL DEFAULT 1, -- 1=VIGENTE, 9=RETIRADO
    estado_aprobacion        ENUM('PENDIENTE', 'APROBADO', 'RECHAZADO') NOT NULL DEFAULT 'PENDIENTE',
    fecha_aprobacion         DATETIME NULL,
    observacion_aprobacion   VARCHAR(255) NULL,
    deleted_at               TIMESTAMP NULL DEFAULT NULL,
    created_at               TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at               TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
                              ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id_empleado),

    UNIQUE KEY uq_empleado_cedula (cedula),
    UNIQUE KEY uq_empleado_email (email),

    KEY idx_empleado_apellidos (apellidos),
    KEY idx_empleado_nombres (nombres),
    KEY idx_empleado_estado_laboral (estado_laboral),
    KEY idx_empleado_estado_aprobacion (estado_aprobacion),
    KEY idx_empleado_departamento (departamento),
    KEY idx_empleado_cargo (cargo),
    KEY idx_empleado_fecha_ingreso (fecha_ingreso),
    KEY idx_empleado_id_provincia (id_provincia),
    KEY idx_empleado_id_provincia_laboral (id_provincia_laboral),
    KEY idx_empleado_deleted_at (deleted_at),

    CONSTRAINT fk_empleado_provincia
        FOREIGN KEY (id_provincia)
        REFERENCES provincia (id_provincia)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_empleado_provincia_laboral
        FOREIGN KEY (id_provincia_laboral)
        REFERENCES provincia (id_provincia)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

CREATE OR REPLACE VIEW v_empleados AS
SELECT
    e.id_empleado,
    LPAD(e.id_empleado, 5, '0') AS codigo_empleado,

    e.nombres,
    e.apellidos,
    CONCAT(e.apellidos, ' ', e.nombres) AS nombre_completo,
    e.cedula,
    e.email,
    e.telefono,
    e.fecha_nacimiento,
    e.direccion,
    e.observaciones,
    e.foto,

    e.id_provincia,
    p.nombre_provincia AS provincia_personal,
    rp.nombre_region AS region_personal,

    e.fecha_ingreso,
    e.cargo,
    e.departamento,
    e.id_provincia_laboral,
    pl.nombre_provincia AS provincia_laboral,
    rpl.nombre_region AS region_laboral,
    e.sueldo,
    e.jornada_parcial,
    CASE
        WHEN e.jornada_parcial = 1 THEN 'Sí'
        ELSE 'No'
    END AS jornada_parcial_texto,
    e.observaciones_laborales,

    e.estado_laboral,
    CASE
        WHEN e.estado_laboral = 1 THEN 'VIGENTE'
        WHEN e.estado_laboral = 9 THEN 'RETIRADO'
        ELSE 'DESCONOCIDO'
    END AS estado_laboral_texto,

    e.estado_aprobacion,
    e.fecha_aprobacion,
    e.observacion_aprobacion,

    e.created_at,
    e.updated_at

FROM empleado e
INNER JOIN provincia p
    ON p.id_provincia = e.id_provincia
INNER JOIN region rp
    ON rp.id_region = p.id_region
INNER JOIN provincia pl
    ON pl.id_provincia = e.id_provincia_laboral
INNER JOIN region rpl
    ON rpl.id_region = pl.id_region
WHERE e.deleted_at IS NULL;

SET foreign_key_checks = 1;