-- Crear tabla de medios
CREATE TABLE IF NOT EXISTS
    `media` (
        `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        `filename` varchar(255) NOT NULL COMMENT 'Nombre del archivo en el servidor',
        `original_name` varchar(255) NOT NULL COMMENT 'Nombre original del archivo',
        `path` varchar(500) NOT NULL COMMENT 'Ruta relativa del archivo',
        `type` enum('image', 'video', 'document') NOT NULL DEFAULT 'document' COMMENT 'Tipo de archivo',
        `mime_type` varchar(100) NOT NULL COMMENT 'Tipo MIME del archivo',
        `size` bigint(20) UNSIGNED NOT NULL COMMENT 'Tamaño del archivo en bytes',
        `alt_text` varchar(255) DEFAULT NULL COMMENT 'Texto alternativo para accesibilidad',
        `title` varchar(255) DEFAULT NULL COMMENT 'Título del archivo',
        `description` text DEFAULT NULL COMMENT 'Descripción del archivo',
        `status` enum('active', 'inactive', 'archived') NOT NULL DEFAULT 'active' COMMENT 'Estado del archivo',
        `uploaded_by` bigint(20) UNSIGNED NOT NULL COMMENT 'ID del usuario que subió el archivo',
        `created_at` timestamp NULL DEFAULT NULL,
        `updated_at` timestamp NULL DEFAULT NULL,
        PRIMARY KEY (`id`),
        KEY `idx_media_type` (`type`),
        KEY `idx_media_status` (`status`),
        KEY `idx_media_uploaded_by` (`uploaded_by`),
        KEY `idx_media_created_at` (`created_at`),
        CONSTRAINT `fk_media_uploaded_by` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'Tabla de archivos multimedia';

-- Insertar datos de ejemplo
INSERT INTO
    `media` (
        `filename`,
        `original_name`,
        `path`,
        `type`,
        `mime_type`,
        `size`,
        `alt_text`,
        `title`,
        `description`,
        `status`,
        `uploaded_by`,
        `created_at`,
        `updated_at`
    )
VALUES
    (
        '1704067200_abc123def4.jpg',
        'imagen-ejemplo.jpg',
        'uploads/media/1704067200_abc123def4.jpg',
        'image',
        'image/jpeg',
        245760,
        'Imagen de ejemplo para el blog',
        'Imagen de Ejemplo',
        'Esta es una imagen de ejemplo para demostrar el sistema de medios',
        'active',
        1,
        NOW(),
        NOW()
    ),
    (
        '1704067260_xyz789ghi2.png',
        'logo-empresa.png',
        'uploads/media/1704067260_xyz789ghi2.png',
        'image',
        'image/png',
        128432,
        'Logo de la empresa',
        'Logo Empresa',
        'Logo oficial de la empresa',
        'active',
        1,
        NOW(),
        NOW()
    ),
    (
        '1704067320_def456jkl8.mp4',
        'video-presentacion.mp4',
        'uploads/media/1704067320_def456jkl8.mp4',
        'video',
        'video/mp4',
        5242880,
        'Video de presentación',
        'Video Presentación',
        'Video de presentación de la empresa',
        'active',
        1,
        NOW(),
        NOW()
    ),
    (
        '1704067380_ghi789mno3.pdf',
        'manual-usuario.pdf',
        'uploads/media/1704067380_ghi789mno3.pdf',
        'document',
        'application/pdf',
        1024000,
        'Manual de usuario',
        'Manual de Usuario',
        'Manual completo de usuario del sistema',
        'active',
        1,
        NOW(),
        NOW()
    );