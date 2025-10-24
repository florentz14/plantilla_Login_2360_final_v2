-- =====================================================
-- Creación de tablas para Sidebar Menu Management
-- =====================================================
-- 
-- Este script crea las tablas necesarias para gestionar
-- dinámicamente las opciones del menú del sidebar desde
-- la base de datos con relación muchos a muchos con permisos
--
-- @author: Florentino Baez
-- @date: 2025-01-14
-- @version: 1.0.0
-- =====================================================
USE `ejercicios_clase20250826`;

-- =====================================================
-- 1. TABLA PRINCIPAL: sidebar_menu
-- =====================================================
DROP TABLE IF EXISTS `sidebar_menu`;

CREATE TABLE
    `sidebar_menu` (
        `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
        `parent_id` bigint UNSIGNED DEFAULT NULL COMMENT 'ID del menú padre (para submenús)',
        `menu_id` varchar(50) NOT NULL COMMENT 'ID único del menú (ej: dashboards, users, etc.)',
        `title` varchar(100) NOT NULL COMMENT 'Título del menú',
        `icon` varchar(50) DEFAULT NULL COMMENT 'Clase del icono (ej: bi-speedometer2)',
        `url` varchar(255) DEFAULT NULL COMMENT 'URL del enlace',
        `badge` varchar(50) DEFAULT NULL COMMENT 'Texto del badge (ej: "Nuevo", "5+")',
        `badge_color` varchar(20) DEFAULT 'primary' COMMENT 'Color del badge',
        `order` int UNSIGNED DEFAULT 0 COMMENT 'Orden de aparición en el menú',
        `is_active` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Si el menú está activo',
        `is_visible` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Si el menú es visible',
        `target` varchar(20) DEFAULT '_self' COMMENT 'Target del enlace (_self, _blank, etc.)',
        `description` text DEFAULT NULL COMMENT 'Descripción del menú',
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `unique_menu_id` (`menu_id`),
        KEY `idx_parent_id` (`parent_id`),
        KEY `idx_order` (`order`),
        KEY `idx_active_visible` (`is_active`, `is_visible`),
        CONSTRAINT `fk_sidebar_menu_parent` FOREIGN KEY (`parent_id`) REFERENCES `sidebar_menu` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'Tabla principal para gestionar las opciones del menú del sidebar';

-- =====================================================
-- 2. TABLA INTERMEDIA: sidebar_menu_permisos
-- =====================================================
DROP TABLE IF EXISTS `sidebar_menu_permisos`;

CREATE TABLE
    `sidebar_menu_permisos` (
        `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
        `sidebar_menu_id` bigint UNSIGNED NOT NULL,
        `permiso_id` bigint UNSIGNED NOT NULL,
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `created_by` bigint UNSIGNED DEFAULT NULL COMMENT 'Usuario que creó la relación',
        PRIMARY KEY (`id`),
        UNIQUE KEY `unique_menu_permiso` (`sidebar_menu_id`, `permiso_id`),
        KEY `idx_sidebar_menu_id` (`sidebar_menu_id`),
        KEY `idx_permiso_id` (`permiso_id`),
        KEY `idx_created_by` (`created_by`),
        CONSTRAINT `fk_sidebar_menu_permisos_menu` FOREIGN KEY (`sidebar_menu_id`) REFERENCES `sidebar_menu` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
        CONSTRAINT `fk_sidebar_menu_permisos_permiso` FOREIGN KEY (`permiso_id`) REFERENCES `permisos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
        CONSTRAINT `fk_sidebar_menu_permisos_created_by` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'Tabla intermedia para relación muchos a muchos entre sidebar_menu y permisos';

-- =====================================================
-- 3. ÍNDICES ADICIONALES PARA OPTIMIZACIÓN
-- =====================================================
-- Índice compuesto para consultas frecuentes
CREATE INDEX `idx_menu_active_order` ON `sidebar_menu` (`is_active`, `order`, `parent_id`);

-- Índice para búsquedas por título
CREATE INDEX `idx_menu_title` ON `sidebar_menu` (`title`);

-- Índice para búsquedas por URL
CREATE INDEX `idx_menu_url` ON `sidebar_menu` (`url`);

-- =====================================================
-- 4. COMENTARIOS DE DOCUMENTACIÓN
-- =====================================================
-- Documentar la estructura de la tabla sidebar_menu
ALTER TABLE `sidebar_menu` COMMENT = 'Gestión dinámica del menú del sidebar con soporte para submenús y permisos';

-- Documentar campos importantes
ALTER TABLE `sidebar_menu`
MODIFY COLUMN `menu_id` varchar(50) NOT NULL COMMENT 'ID único del menú (ej: dashboards, users, etc.) - debe coincidir con config/sidebar.php';

ALTER TABLE `sidebar_menu`
MODIFY COLUMN `parent_id` bigint UNSIGNED DEFAULT NULL COMMENT 'ID del menú padre (NULL = menú principal, valor = submenú)';

ALTER TABLE `sidebar_menu`
MODIFY COLUMN `permissions` text DEFAULT NULL COMMENT 'JSON con códigos de permisos requeridos (legacy, usar tabla intermedia)';

-- =====================================================
-- 5. TRIGGERS PARA AUDITORÍA (OPCIONAL)
-- =====================================================
-- Trigger para auditoría en sidebar_menu
DELIMITER $$
CREATE TRIGGER `tr_sidebar_menu_audit_insert` AFTER
INSERT
    ON `sidebar_menu` FOR EACH ROW BEGIN
INSERT INTO
    `auditoria` (
        `accion`,
        `tabla_afectada`,
        `registro_id`,
        `valores_nuevos`,
        `fecha_accion`
    )
VALUES
    (
        'INSERT',
        'sidebar_menu',
        NEW.id,
        JSON_OBJECT(
            'menu_id',
            NEW.menu_id,
            'title',
            NEW.title,
            'url',
            NEW.url,
            'parent_id',
            NEW.parent_id,
            'order',
            NEW.order
        ),
        NOW()
    );

END $$
CREATE TRIGGER `tr_sidebar_menu_audit_update` AFTER
UPDATE ON `sidebar_menu` FOR EACH ROW BEGIN
INSERT INTO
    `auditoria` (
        `accion`,
        `tabla_afectada`,
        `registro_id`,
        `valores_anteriores`,
        `valores_nuevos`,
        `fecha_accion`
    )
VALUES
    (
        'UPDATE',
        'sidebar_menu',
        NEW.id,
        JSON_OBJECT(
            'menu_id',
            OLD.menu_id,
            'title',
            OLD.title,
            'url',
            OLD.url,
            'parent_id',
            OLD.parent_id,
            'order',
            OLD.order,
            'is_active',
            OLD.is_active
        ),
        JSON_OBJECT(
            'menu_id',
            NEW.menu_id,
            'title',
            NEW.title,
            'url',
            NEW.url,
            'parent_id',
            NEW.parent_id,
            'order',
            NEW.order,
            'is_active',
            NEW.is_active
        ),
        NOW()
    );

END $$
CREATE TRIGGER `tr_sidebar_menu_audit_delete` AFTER DELETE ON `sidebar_menu` FOR EACH ROW BEGIN
INSERT INTO
    `auditoria` (
        `accion`,
        `tabla_afectada`,
        `registro_id`,
        `valores_anteriores`,
        `fecha_accion`
    )
VALUES
    (
        'DELETE',
        'sidebar_menu',
        OLD.id,
        JSON_OBJECT(
            'menu_id',
            OLD.menu_id,
            'title',
            OLD.title,
            'url',
            OLD.url,
            'parent_id',
            OLD.parent_id
        ),
        NOW()
    );

END $$ DELIMITER;

-- =====================================================
-- 6. VISTA PARA CONSULTAS FRECUENTES
-- =====================================================
-- Vista para obtener menús con sus permisos
CREATE OR REPLACE VIEW
    `v_sidebar_menu_with_permissions` AS
SELECT
    sm.id,
    sm.parent_id,
    sm.menu_id,
    sm.title,
    sm.icon,
    sm.url,
    sm.badge,
    sm.badge_color,
    sm.order,
    sm.is_active,
    sm.is_visible,
    sm.target,
    sm.description,
    sm.created_at,
    sm.updated_at,
    GROUP_CONCAT(
        DISTINCT p.codigo
        ORDER BY
            p.codigo SEPARATOR ','
    ) as permisos_codigos,
    GROUP_CONCAT(
        DISTINCT p.nombre
        ORDER BY
            p.nombre SEPARATOR ','
    ) as permisos_nombres,
    COUNT(DISTINCT smp.permiso_id) as total_permisos
FROM
    `sidebar_menu` sm
    LEFT JOIN `sidebar_menu_permisos` smp ON sm.id = smp.sidebar_menu_id
    LEFT JOIN `permisos` p ON smp.permiso_id = p.id
GROUP BY
    sm.id,
    sm.parent_id,
    sm.menu_id,
    sm.title,
    sm.icon,
    sm.url,
    sm.badge,
    sm.badge_color,
    sm.order,
    sm.is_active,
    sm.is_visible,
    sm.target,
    sm.description,
    sm.created_at,
    sm.updated_at
ORDER BY
    sm.parent_id IS NULL DESC,
    sm.order ASC,
    sm.title ASC;

-- Vista para obtener menús activos y visibles
CREATE OR REPLACE VIEW
    `v_sidebar_menu_active` AS
SELECT
    sm.id,
    sm.parent_id,
    sm.menu_id,
    sm.title,
    sm.icon,
    sm.url,
    sm.badge,
    sm.badge_color,
    sm.order,
    sm.target,
    sm.description,
    GROUP_CONCAT(
        DISTINCT p.codigo
        ORDER BY
            p.codigo SEPARATOR ','
    ) as permisos_codigos
FROM
    `sidebar_menu` sm
    LEFT JOIN `sidebar_menu_permisos` smp ON sm.id = smp.sidebar_menu_id
    LEFT JOIN `permisos` p ON smp.permiso_id = p.id
WHERE
    sm.is_active = 1
    AND sm.is_visible = 1
GROUP BY
    sm.id,
    sm.parent_id,
    sm.menu_id,
    sm.title,
    sm.icon,
    sm.url,
    sm.badge,
    sm.badge_color,
    sm.order,
    sm.target,
    sm.description
ORDER BY
    sm.parent_id IS NULL DESC,
    sm.order ASC,
    sm.title ASC;

-- =====================================================
-- FIN DEL SCRIPT
-- =====================================================
-- Mostrar información de las tablas creadas
SELECT
    'Tablas creadas exitosamente:' as mensaje;

SELECT
    TABLE_NAME,
    TABLE_COMMENT
FROM
    INFORMATION_SCHEMA.TABLES
WHERE
    TABLE_SCHEMA = 'ejercicios_clase20250826'
    AND TABLE_NAME IN ('sidebar_menu', 'sidebar_menu_permisos');

-- Mostrar información de las vistas creadas
SELECT
    'Vistas creadas exitosamente:' as mensaje;

SELECT
    TABLE_NAME,
    TABLE_COMMENT
FROM
    INFORMATION_SCHEMA.VIEWS
WHERE
    TABLE_SCHEMA = 'ejercicios_clase20250826'
    AND TABLE_NAME LIKE 'v_sidebar_menu%';