-- =====================================================
-- Tablas para el sistema de grupos de usuarios
-- =====================================================
-- Tabla principal de grupos de usuarios
CREATE TABLE
    user_groups (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(150) NOT NULL,
        codigo VARCHAR(100) NOT NULL UNIQUE,
        descripcion TEXT NULL,
        color VARCHAR(7) NOT NULL DEFAULT '#3B82F6',
        icono VARCHAR(50) NULL,
        nivel_jerarquico INT NOT NULL DEFAULT 1,
        es_sistema BOOLEAN NOT NULL DEFAULT FALSE,
        activo BOOLEAN NOT NULL DEFAULT TRUE,
        fecha_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        fecha_actualizacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        creado_por BIGINT UNSIGNED NULL,
        -- Índices
        KEY idx_user_groups_activo (activo),
        KEY idx_user_groups_nivel (nivel_jerarquico),
        KEY idx_user_groups_sistema (es_sistema),
        KEY idx_user_groups_creado_por (creado_por),
        -- Claves foráneas
        CONSTRAINT fk_user_groups_creado_por FOREIGN KEY (creado_por) REFERENCES usuarios (id) ON DELETE SET NULL ON UPDATE CASCADE
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Tabla pivote para usuarios y grupos
CREATE TABLE
    user_group_members (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id BIGINT UNSIGNED NOT NULL,
        group_id BIGINT UNSIGNED NOT NULL,
        fecha_agregado TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        agregado_por BIGINT UNSIGNED NULL,
        activo BOOLEAN NOT NULL DEFAULT TRUE,
        metadata JSON NULL,
        -- Índices
        UNIQUE KEY uk_user_group (user_id, group_id),
        KEY idx_user_group_members_user (user_id),
        KEY idx_user_group_members_group (group_id),
        KEY idx_user_group_members_activo (activo),
        KEY idx_user_group_members_agregado_por (agregado_por),
        -- Claves foráneas
        CONSTRAINT fk_user_group_members_user FOREIGN KEY (user_id) REFERENCES usuarios (id) ON DELETE CASCADE ON UPDATE CASCADE,
        CONSTRAINT fk_user_group_members_group FOREIGN KEY (group_id) REFERENCES user_groups (id) ON DELETE CASCADE ON UPDATE CASCADE,
        CONSTRAINT fk_user_group_members_agregado_por FOREIGN KEY (agregado_por) REFERENCES usuarios (id) ON DELETE SET NULL ON UPDATE CASCADE
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- =====================================================
-- Datos iniciales para grupos del sistema
-- =====================================================
-- Insertar grupos del sistema por defecto
INSERT INTO
    user_groups (
        nombre,
        codigo,
        descripcion,
        color,
        icono,
        nivel_jerarquico,
        es_sistema,
        activo,
        creado_por
    )
VALUES
    (
        'Administradores',
        'admin',
        'Grupo con acceso completo al sistema',
        '#DC2626',
        'bi-shield-fill',
        4,
        TRUE,
        TRUE,
        NULL
    ),
    (
        'Moderadores',
        'moderator',
        'Grupo con permisos de moderación',
        '#D97706',
        'bi-person-check-fill',
        3,
        TRUE,
        TRUE,
        NULL
    ),
    (
        'Usuarios Avanzados',
        'advanced',
        'Grupo para usuarios con permisos extendidos',
        '#059669',
        'bi-person-gear-fill',
        2,
        TRUE,
        TRUE,
        NULL
    ),
    (
        'Usuarios Básicos',
        'basic',
        'Grupo para usuarios con permisos básicos',
        '#3B82F6',
        'bi-person-fill',
        1,
        TRUE,
        TRUE,
        NULL
    );

-- =====================================================
-- Comentarios y documentación
-- =====================================================
-- Comentarios en las tablas
ALTER TABLE user_groups COMMENT = 'Tabla de grupos de usuarios del sistema';

ALTER TABLE user_group_members COMMENT = 'Tabla pivote para la relación muchos a muchos entre usuarios y grupos';

-- Comentarios en columnas importantes
ALTER TABLE user_groups
MODIFY COLUMN nivel_jerarquico INT NOT NULL DEFAULT 1 COMMENT 'Nivel jerárquico del grupo (1-4, donde 4 es el más alto)';

ALTER TABLE user_groups
MODIFY COLUMN es_sistema BOOLEAN NOT NULL DEFAULT FALSE COMMENT 'Indica si es un grupo del sistema que no puede ser eliminado';

ALTER TABLE user_groups
MODIFY COLUMN color VARCHAR(7) NOT NULL DEFAULT '#3B82F6' COMMENT 'Color hexadecimal para identificar el grupo visualmente';

ALTER TABLE user_groups
MODIFY COLUMN icono VARCHAR(50) NULL COMMENT 'Icono de Bootstrap Icons para el grupo';

ALTER TABLE user_group_members
MODIFY COLUMN metadata JSON NULL COMMENT 'Metadatos adicionales para la membresía del usuario en el grupo';

ALTER TABLE user_group_members
MODIFY COLUMN activo BOOLEAN NOT NULL DEFAULT TRUE COMMENT 'Indica si la membresía está activa';