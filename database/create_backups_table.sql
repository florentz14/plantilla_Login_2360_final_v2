-- Tabla para gestión de rutas de backups del sistema
-- Esta tabla almacena las rutas y metadatos de los archivos de backup
CREATE TABLE IF NOT EXISTS
    `backup_files` (
        `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
        `backup_name` varchar(255) NOT NULL,
        `backup_type` enum('full', 'database', 'files', 'custom') NOT NULL DEFAULT 'full',
        `file_path` varchar(500) NOT NULL,
        `file_name` varchar(255) NOT NULL,
        `file_size` bigint UNSIGNED NULL,
        `file_extension` varchar(10) NULL,
        `backup_location` enum('local', 's3', 'ftp', 'sftp') NOT NULL DEFAULT 'local',
        `status` enum('active', 'deleted', 'moved') NOT NULL DEFAULT 'active',
        `compressed` tinyint(1) NOT NULL DEFAULT '0',
        `encrypted` tinyint(1) NOT NULL DEFAULT '0',
        `retention_until` datetime NULL,
        `created_by_user_id` bigint UNSIGNED NULL,
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `uk_backup_files_path` (`file_path`),
        KEY `idx_backup_files_type` (`backup_type`),
        KEY `idx_backup_files_status` (`status`),
        KEY `idx_backup_files_location` (`backup_location`),
        KEY `idx_backup_files_created_by` (`created_by_user_id`),
        KEY `idx_backup_files_retention` (`retention_until`),
        KEY `idx_backup_files_created_at` (`created_at`)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;

-- Insertar algunos ejemplos de rutas de backup
INSERT INTO
    `backup_files` (
        `backup_name`,
        `backup_type`,
        `file_path`,
        `file_name`,
        `file_size`,
        `file_extension`,
        `backup_location`,
        `compressed`,
        `encrypted`,
        `retention_until`,
        `created_by_user_id`
    )
VALUES
    (
        'Backup Completo - 2024-01-15',
        'full',
        '/backups/full/backup_2024_01_15_143022.tar.gz',
        'backup_2024_01_15_143022.tar.gz',
        104857600,
        'tar.gz',
        'local',
        1,
        0,
        DATE_ADD(NOW(), INTERVAL 30 DAY),
        1
    ),
    (
        'Base de Datos - 2024-01-15',
        'database',
        '/backups/database/db_backup_2024_01_15_143022.sql',
        'db_backup_2024_01_15_143022.sql',
        52428800,
        'sql',
        'local',
        0,
        1,
        DATE_ADD(NOW(), INTERVAL 90 DAY),
        1
    ),
    (
        'Archivos - 2024-01-15',
        'files',
        '/backups/files/files_backup_2024_01_15_143022.zip',
        'files_backup_2024_01_15_143022.zip',
        31457280,
        'zip',
        'local',
        1,
        0,
        DATE_ADD(NOW(), INTERVAL 15 DAY),
        1
    );

-- Comentarios de la tabla
ALTER TABLE `backup_files` COMMENT = 'Registro de rutas de archivos de backup del sistema';