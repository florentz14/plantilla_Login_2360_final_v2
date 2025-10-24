-- Tabla para configuraciones del sistema
-- Esta tabla almacena todas las configuraciones del sistema de manera flexible
CREATE TABLE IF NOT EXISTS
    `system_settings` (
        `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
        `setting_key` varchar(150) NOT NULL,
        `setting_value` text NULL,
        `description` varchar(500) NULL,
        `category` varchar(50) NOT NULL DEFAULT 'general',
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `uk_system_settings_key` (`setting_key`),
        KEY `idx_system_settings_category` (`category`),
        KEY `idx_system_settings_updated` (`updated_at`)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;

-- Insertar configuraciones por defecto del sistema
INSERT INTO
    `system_settings` (
        `setting_key`,
        `setting_value`,
        `description`,
        `category`
    )
VALUES
    -- Configuración del Sistema
    (
        'system_name',
        'NovaSolutions Admin Panel',
        'Nombre del sistema',
        'system'
    ),
    (
        'system_url',
        'https://admin.novasolutions.com',
        'URL del sistema',
        'system'
    ),
    (
        'system_timezone',
        'America/Mexico_City',
        'Zona horaria del sistema',
        'system'
    ),
    (
        'system_language',
        'es',
        'Idioma del sistema',
        'system'
    ),
    (
        'system_description',
        'Panel de administración del sistema',
        'Descripción del sistema',
        'system'
    ),
    (
        'system_maintenance_mode',
        '0',
        'Modo de mantenimiento',
        'system'
    ),
    (
        'system_debug_mode',
        '0',
        'Modo de depuración',
        'system'
    ),
    (
        'system_log_level',
        'info',
        'Nivel de logging',
        'system'
    ),
    -- Configuración de Email
    (
        'email_smtp_host',
        'smtp.gmail.com',
        'Servidor SMTP',
        'email'
    ),
    ('email_smtp_port', '587', 'Puerto SMTP', 'email'),
    (
        'email_smtp_username',
        '',
        'Usuario SMTP',
        'email'
    ),
    (
        'email_smtp_password',
        '',
        'Contraseña SMTP',
        'email'
    ),
    (
        'email_smtp_auth',
        '1',
        'Autenticación SMTP',
        'email'
    ),
    ('email_smtp_ssl', '1', 'SSL/TLS SMTP', 'email'),
    (
        'email_from_email',
        'noreply@example.com',
        'Email de envío',
        'email'
    ),
    (
        'email_from_name',
        'Sistema',
        'Nombre del remitente',
        'email'
    ),
    (
        'email_reply_to',
        '',
        'Email de respuesta',
        'email'
    ),
    (
        'email_reply_to_name',
        '',
        'Nombre de respuesta',
        'email'
    ),
    (
        'email_charset',
        'UTF-8',
        'Charset del email',
        'email'
    ),
    (
        'email_encoding',
        '8bit',
        'Codificación del email',
        'email'
    ),
    -- Configuración de Seguridad
    (
        'security_session_timeout',
        '120',
        'Tiempo de sesión en minutos',
        'security'
    ),
    (
        'security_max_login_attempts',
        '5',
        'Máximo de intentos de login',
        'security'
    ),
    (
        'security_lockout_duration',
        '15',
        'Duración del bloqueo en minutos',
        'security'
    ),
    (
        'security_min_password_length',
        '8',
        'Longitud mínima de contraseña',
        'security'
    ),
    (
        'security_require_uppercase',
        '1',
        'Requerir mayúsculas en contraseña',
        'security'
    ),
    (
        'security_require_numbers',
        '1',
        'Requerir números en contraseña',
        'security'
    ),
    (
        'security_require_symbols',
        '1',
        'Requerir símbolos en contraseña',
        'security'
    ),
    (
        'security_two_factor_auth',
        '0',
        'Autenticación de dos factores',
        'security'
    ),
    (
        'security_password_expiry_days',
        '90',
        'Días de expiración de contraseña',
        'security'
    ),
    (
        'security_force_password_change',
        '0',
        'Forzar cambio de contraseña',
        'security'
    ),
    -- Configuración de Temas
    ('theme_mode', 'dark', 'Modo del tema', 'theme'),
    (
        'theme_primary_color',
        '#3B82F6',
        'Color primario',
        'theme'
    ),
    (
        'theme_secondary_color',
        '#6B7280',
        'Color secundario',
        'theme'
    ),
    (
        'theme_accent_color',
        '#10B981',
        'Color de acento',
        'theme'
    ),
    (
        'theme_animations',
        '1',
        'Animaciones habilitadas',
        'theme'
    ),
    (
        'theme_compact_mode',
        '0',
        'Modo compacto',
        'theme'
    ),
    (
        'theme_sidebar_fixed',
        '1',
        'Sidebar fijo',
        'theme'
    ),
    (
        'theme_breadcrumbs',
        '1',
        'Breadcrumbs habilitados',
        'theme'
    ),
    -- Configuración de Integraciones
    (
        'integration_google_analytics',
        '0',
        'Google Analytics habilitado',
        'integrations'
    ),
    (
        'integration_google_analytics_id',
        '',
        'ID de Google Analytics',
        'integrations'
    ),
    (
        'integration_facebook_pixel',
        '0',
        'Facebook Pixel habilitado',
        'integrations'
    ),
    (
        'integration_facebook_pixel_id',
        '',
        'ID de Facebook Pixel',
        'integrations'
    ),
    (
        'integration_stripe',
        '0',
        'Stripe habilitado',
        'integrations'
    ),
    (
        'integration_stripe_public_key',
        '',
        'Clave pública de Stripe',
        'integrations'
    ),
    (
        'integration_stripe_secret_key',
        '',
        'Clave secreta de Stripe',
        'integrations'
    ),
    (
        'integration_slack',
        '0',
        'Slack habilitado',
        'integrations'
    ),
    (
        'integration_slack_webhook_url',
        '',
        'URL del webhook de Slack',
        'integrations'
    ),
    -- Configuración de Backup
    (
        'backup_frequency',
        'daily',
        'Frecuencia de backup',
        'backup'
    ),
    (
        'backup_retention_days',
        '30',
        'Días de retención',
        'backup'
    ),
    (
        'backup_auto_backup',
        '1',
        'Backup automático',
        'backup'
    ),
    (
        'backup_compress_backup',
        '1',
        'Comprimir backup',
        'backup'
    ),
    (
        'backup_location',
        'local',
        'Ubicación del backup',
        'backup'
    ),
    ('backup_s3_bucket', '', 'Bucket de S3', 'backup'),
    (
        'backup_s3_region',
        'us-east-1',
        'Región de S3',
        'backup'
    ),
    (
        'backup_s3_access_key',
        '',
        'Clave de acceso de S3',
        'backup'
    ),
    (
        'backup_s3_secret_key',
        '',
        'Clave secreta de S3',
        'backup'
    );

-- Comentarios de la tabla
ALTER TABLE `system_settings` COMMENT = 'Configuraciones del sistema';