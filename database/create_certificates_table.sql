-- ==========================================
-- TABLA DE CERTIFICADOS DE USUARIOS
-- ==========================================
CREATE TABLE IF NOT EXISTS
    `certificates` (
        `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
        `usuario_id` bigint UNSIGNED NOT NULL,
        `nombre` varchar(255) NOT NULL,
        `tipo` enum(
            'ssl',
            'client',
            'server',
            'code_signing',
            'email',
            'document'
        ) NOT NULL DEFAULT 'ssl',
        `certificado_publico` text NOT NULL,
        `clave_privada` text NULL,
        `autoridad_certificadora` varchar(255) NOT NULL,
        `numero_serie` varchar(255) NULL,
        `algoritmo_firma` varchar(50) NOT NULL DEFAULT 'SHA256',
        `fecha_emision` datetime NOT NULL,
        `fecha_expiracion` datetime NOT NULL,
        `fecha_revocacion` datetime NULL,
        `estado` enum(
            'activo',
            'expirado',
            'revocado',
            'pendiente',
            'suspendido'
        ) NOT NULL DEFAULT 'activo',
        `es_principal` tinyint(1) NOT NULL DEFAULT '0',
        `archivo_certificado` varchar(500) NULL,
        `archivo_clave_privada` varchar(500) NULL,
        `hash_certificado` varchar(255) NULL,
        `hash_clave_privada` varchar(255) NULL,
        `metadatos` json NULL,
        `notas` text NULL,
        `creado_por` bigint UNSIGNED NULL,
        `actualizado_por` bigint UNSIGNED NULL,
        `fecha_creacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `fecha_actualizacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `uk_certificates_serial` (`numero_serie`),
        UNIQUE KEY `uk_certificates_hash` (`hash_certificado`),
        KEY `idx_certificates_usuario` (`usuario_id`),
        KEY `idx_certificates_tipo` (`tipo`),
        KEY `idx_certificates_estado` (`estado`),
        KEY `idx_certificates_ca` (`autoridad_certificadora`),
        KEY `idx_certificates_expiracion` (`fecha_expiracion`),
        KEY `idx_certificates_emision` (`fecha_emision`),
        KEY `idx_certificates_principal` (`es_principal`),
        KEY `idx_certificates_creado_por` (`creado_por`),
        KEY `idx_certificates_actualizado_por` (`actualizado_por`),
        KEY `idx_certificates_creacion` (`fecha_creacion`),
        CONSTRAINT `fk_certificates_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
        CONSTRAINT `fk_certificates_creado_por` FOREIGN KEY (`creado_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
        CONSTRAINT `fk_certificates_actualizado_por` FOREIGN KEY (`actualizado_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;

-- ==========================================
-- DATOS DE PRUEBA
-- ==========================================
INSERT INTO
    `certificates` (
        `usuario_id`,
        `nombre`,
        `tipo`,
        `certificado_publico`,
        `clave_privada`,
        `autoridad_certificadora`,
        `numero_serie`,
        `algoritmo_firma`,
        `fecha_emision`,
        `fecha_expiracion`,
        `estado`,
        `es_principal`,
        `hash_certificado`,
        `metadatos`,
        `notas`,
        `creado_por`
    )
VALUES
    (
        1,
        'Certificado SSL Principal',
        'ssl',
        '-----BEGIN CERTIFICATE-----\nMIIDXTCCAkWgAwIBAgIJAKoK/Ovj8W...\n-----END CERTIFICATE-----',
        '-----BEGIN PRIVATE KEY-----\nMIIEvgIBADANBgkqhkiG9w0BAQEFAASCBKgwggSkAgEAAoIBAQC7VJTUt9Us8cKB...\n-----END PRIVATE KEY-----',
        'Let''s Encrypt',
        'CERT001_1234567890ABCDEF',
        'SHA256',
        '2024-01-01 00:00:00',
        '2025-01-01 00:00:00',
        'activo',
        1,
        'HASH001_a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0',
        '{"version": "3", "subject": {"CN": "usuario@ejemplo.com", "O": "Empresa Ejemplo", "C": "ES"}, "issuer": {"CN": "Let''s Encrypt Authority X3", "O": "Let''s Encrypt", "C": "US"}}',
        'Certificado SSL principal para el usuario',
        1
    ),
    (
        1,
        'Certificado de Email',
        'email',
        '-----BEGIN CERTIFICATE-----\nMIIDXTCCAkWgAwIBAgIJAKoK/Ovj8W...\n-----END CERTIFICATE-----',
        NULL,
        'Autoridad Certificadora Interna',
        'CERT002_ABCDEF1234567890',
        'SHA256',
        '2024-02-01 00:00:00',
        '2025-02-01 00:00:00',
        'activo',
        0,
        'HASH002_b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1',
        '{"version": "3", "subject": {"CN": "usuario@ejemplo.com", "E": "usuario@ejemplo.com"}, "issuer": {"CN": "Autoridad Certificadora Interna", "O": "Empresa Ejemplo"}}',
        'Certificado para firma de emails',
        1
    ),
    (
        1,
        'Certificado de Código',
        'code_signing',
        '-----BEGIN CERTIFICATE-----\nMIIDXTCCAkWgAwIBAgIJAKoK/Ovj8W...\n-----END CERTIFICATE-----',
        '-----BEGIN PRIVATE KEY-----\nMIIEvgIBADANBgkqhkiG9w0BAQEFAASCBKgwggSkAgEAAoIBAQC7VJTUt9Us8cKB...\n-----END PRIVATE KEY-----',
        'Microsoft Authenticode',
        'CERT003_FEDCBA0987654321',
        'SHA256',
        '2024-03-01 00:00:00',
        '2025-03-01 00:00:00',
        'activo',
        0,
        'HASH003_c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2',
        '{"version": "3", "subject": {"CN": "Usuario Ejemplo", "O": "Empresa Ejemplo", "C": "ES"}, "issuer": {"CN": "Microsoft Authenticode", "O": "Microsoft Corporation"}}',
        'Certificado para firma de código',
        1
    );

-- ==========================================
-- ÍNDICES ADICIONALES PARA OPTIMIZACIÓN
-- ==========================================
-- Índice compuesto para búsquedas por usuario y tipo
CREATE INDEX `idx_certificates_usuario_tipo` ON `certificates` (`usuario_id`, `tipo`);

-- Índice para certificados próximos a expirar
CREATE INDEX `idx_certificates_expiring_soon` ON `certificates` (`fecha_expiracion`, `estado`);

-- ==========================================
-- VISTA PARA CERTIFICADOS ACTIVOS
-- ==========================================
CREATE OR REPLACE VIEW
    `v_certificates_activos` AS
SELECT
    c.`id`,
    c.`usuario_id`,
    u.`nombre` as `usuario_nombre`,
    u.`apellido` as `usuario_apellido`,
    u.`email` as `usuario_email`,
    c.`nombre` as `certificado_nombre`,
    c.`tipo`,
    c.`autoridad_certificadora`,
    c.`numero_serie`,
    c.`algoritmo_firma`,
    c.`fecha_emision`,
    c.`fecha_expiracion`,
    c.`estado`,
    c.`es_principal`,
    c.`hash_certificado`,
    c.`metadatos`,
    c.`notas`,
    c.`fecha_creacion`,
    c.`fecha_actualizacion`,
    CASE
        WHEN c.`fecha_expiracion` < NOW() THEN 'expirado'
        WHEN c.`fecha_expiracion` < DATE_ADD(NOW(), INTERVAL 30 DAY) THEN 'expira_pronto'
        ELSE 'vigente'
    END as `estado_vencimiento`
FROM
    `certificates` c
    INNER JOIN `usuarios` u ON c.`usuario_id` = u.`id`
WHERE
    c.`estado` = 'activo';

-- ==========================================
-- VISTA PARA ESTADÍSTICAS DE CERTIFICADOS
-- ==========================================
CREATE OR REPLACE VIEW
    `v_certificates_stats` AS
SELECT
    COUNT(*) as `total_certificados`,
    COUNT(
        CASE
            WHEN `estado` = 'activo' THEN 1
        END
    ) as `certificados_activos`,
    COUNT(
        CASE
            WHEN `estado` = 'expirado' THEN 1
        END
    ) as `certificados_expirados`,
    COUNT(
        CASE
            WHEN `estado` = 'revocado' THEN 1
        END
    ) as `certificados_revocados`,
    COUNT(
        CASE
            WHEN `estado` = 'pendiente' THEN 1
        END
    ) as `certificados_pendientes`,
    COUNT(
        CASE
            WHEN `es_principal` = 1 THEN 1
        END
    ) as `certificados_principales`,
    COUNT(
        CASE
            WHEN `fecha_expiracion` < DATE_ADD(NOW(), INTERVAL 30 DAY)
            AND `estado` = 'activo' THEN 1
        END
    ) as `certificados_expiran_30_dias`,
    COUNT(
        CASE
            WHEN `fecha_expiracion` < DATE_ADD(NOW(), INTERVAL 7 DAY)
            AND `estado` = 'activo' THEN 1
        END
    ) as `certificados_expiran_7_dias`
FROM
    `certificates`;