-- Script para alterar la tabla de notificaciones existente
-- Agregar columnas faltantes y corregir referencias
-- Agregar columnas que podrían no existir
ALTER TABLE notificaciones
ADD COLUMN IF NOT EXISTS `tipo` enum('info', 'warning', 'error', 'success') NOT NULL DEFAULT 'info',
ADD COLUMN IF NOT EXISTS `canal` enum('email', 'sms', 'push', 'in_app') NOT NULL DEFAULT 'in_app',
ADD COLUMN IF NOT EXISTS `prioridad` enum('low', 'medium', 'high', 'urgent') NOT NULL DEFAULT 'medium',
ADD COLUMN IF NOT EXISTS `fecha_envio` timestamp NULL DEFAULT NULL,
ADD COLUMN IF NOT EXISTS `fecha_lectura` timestamp NULL DEFAULT NULL,
ADD COLUMN IF NOT EXISTS `metadata` json DEFAULT NULL;

-- Agregar índices si no existen
ALTER TABLE notificaciones
ADD INDEX IF NOT EXISTS `idx_notificaciones_tipo` (`tipo`),
ADD INDEX IF NOT EXISTS `idx_notificaciones_leida` (`leida`),
ADD INDEX IF NOT EXISTS `idx_notificaciones_prioridad` (`prioridad`),
ADD INDEX IF NOT EXISTS `idx_notificaciones_created_at` (`created_at`);

-- Corregir foreign key constraint (eliminar la anterior si existe y crear la nueva)
ALTER TABLE notificaciones
DROP FOREIGN KEY IF EXISTS fk_notificaciones_usuario_id;

ALTER TABLE notificaciones
ADD CONSTRAINT fk_notificaciones_usuario_id FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE CASCADE;

-- Insertar notificaciones de ejemplo si la tabla está vacía
INSERT IGNORE INTO
    notificaciones (
        usuario_id,
        tipo,
        titulo,
        mensaje,
        canal,
        prioridad,
        leida,
        created_at,
        updated_at
    )
VALUES
    (
        1,
        'info',
        'Bienvenido al sistema',
        'Te damos la bienvenida al sistema de gestión. Explora todas las funcionalidades disponibles.',
        'in_app',
        'medium',
        0,
        NOW(),
        NOW()
    ),
    (
        1,
        'success',
        'Perfil actualizado',
        'Tu perfil ha sido actualizado exitosamente.',
        'in_app',
        'low',
        1,
        DATE_SUB(NOW(), INTERVAL 1 DAY),
        NOW()
    ),
    (
        1,
        'warning',
        'Cambio de contraseña requerido',
        'Por seguridad, te recomendamos cambiar tu contraseña.',
        'in_app',
        'high',
        0,
        NOW(),
        NOW()
    );