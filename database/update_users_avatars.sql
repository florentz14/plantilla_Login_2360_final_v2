-- =====================================================
-- Script Simplificado para Actualizar Avatares
-- =====================================================
-- IMPORTANTE: Seleccionar la base de datos primero
USE ejercicios_clase20250826;

-- Desactivar modo seguro temporalmente
SET
    SQL_SAFE_UPDATES = 0;

-- 2. Actualizar usuarios sin avatar según su género
UPDATE usuarios
SET
    avatar = CASE
        WHEN sexo = 'M' THEN CONCAT(
            '/assets/avatars/avatar-',
            FLOOR(1 + RAND() * 6) * 2 - 1,
            '.svg'
        )
        WHEN sexo = 'F' THEN CONCAT(
            '/assets/avatars/avatar-',
            FLOOR(1 + RAND() * 6) * 2,
            '.svg'
        )
        ELSE CONCAT(
            '/assets/avatars/avatar-',
            FLOOR(13 + RAND() * 4),
            '.svg'
        )
    END
WHERE
    avatar IS NULL
    OR avatar = '';

-- Reactivar modo seguro
SET
    SQL_SAFE_UPDATES = 1;

-- 3. Verificar resultado
SELECT
    COUNT(*) as total_usuarios,
    COUNT(avatar) as con_avatar,
    COUNT(*) - COUNT(avatar) as sin_avatar
FROM
    usuarios;