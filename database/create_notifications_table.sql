CREATE TABLE
    `notificaciones` (
        `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        `usuario_id` bigint(20) UNSIGNED NOT NULL,
        `tipo` enum('info', 'warning', 'error', 'success') NOT NULL DEFAULT 'info',
        `titulo` varchar(255) NOT NULL,
        `mensaje` text NOT NULL,
        `canal` enum('email', 'sms', 'push', 'in_app') NOT NULL DEFAULT 'in_app',
        `prioridad` enum('low', 'medium', 'high', 'urgent') NOT NULL DEFAULT 'medium',
        `leida` tinyint(1) NOT NULL DEFAULT 0,
        `fecha_envio` timestamp NULL DEFAULT NULL,
        `fecha_lectura` timestamp NULL DEFAULT NULL,
        `metadata` json DEFAULT NULL,
        `created_at` timestamp NULL DEFAULT NULL,
        `updated_at` timestamp NULL DEFAULT NULL,
        PRIMARY KEY (`id`),
        KEY `idx_notificaciones_usuario_id` (`usuario_id`),
        KEY `idx_notificaciones_tipo` (`tipo`),
        KEY `idx_notificaciones_leida` (`leida`),
        KEY `idx_notificaciones_prioridad` (`prioridad`),
        KEY `idx_notificaciones_created_at` (`created_at`),
        CONSTRAINT `fk_notificaciones_usuario_id` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;