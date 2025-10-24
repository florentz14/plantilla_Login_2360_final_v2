-- =====================================================
-- Inserción de opciones de menú para Blog e Issues
-- =====================================================
-- 
-- Este script agrega las opciones del sistema de blog
-- y gestión de issues al sidebar menu
--
-- @author: Florentino Baez
-- @date: 2025-01-21
-- @version: 1.0.0
-- =====================================================

USE `ejercicios_clase20250826`;

-- =====================================================
-- 1. OPCIONES DEL SISTEMA DE BLOG
-- =====================================================

-- Menú principal del Blog
INSERT INTO `sidebar_menu` (
    `parent_id`, `menu_id`, `title`, `icon`, `url`, `badge`, `badge_color`, 
    `order`, `is_active`, `is_visible`, `target`, `description`
) VALUES (
    NULL, 'blog', 'Blog', 'bi-newspaper', '/blog', NULL, 'primary',
    50, 1, 1, '_self', 'Sistema de gestión de blog y artículos'
);

-- Obtener el ID del menú blog
SET @blog_menu_id = LAST_INSERT_ID();

-- Submenús del Blog
INSERT INTO `sidebar_menu` (
    `parent_id`, `menu_id`, `title`, `icon`, `url`, `badge`, `badge_color`, 
    `order`, `is_active`, `is_visible`, `target`, `description`
) VALUES 
-- Gestión de Posts
(@blog_menu_id, 'blog-posts', 'Artículos', 'bi-file-text', '/blog/posts', NULL, 'primary', 1, 1, 1, '_self', 'Gestión de artículos del blog'),
-- Categorías
(@blog_menu_id, 'blog-categories', 'Categorías', 'bi-tags', '/blog/categories', NULL, 'primary', 2, 1, 1, '_self', 'Gestión de categorías del blog'),
-- Etiquetas
(@blog_menu_id, 'blog-tags', 'Etiquetas', 'bi-hash', '/blog/tags', NULL, 'primary', 3, 1, 1, '_self', 'Gestión de etiquetas del blog'),
-- Comentarios
(@blog_menu_id, 'blog-comments', 'Comentarios', 'bi-chat-dots', '/blog/comments', NULL, 'primary', 4, 1, 1, '_self', 'Moderación de comentarios'),
-- Configuración del Blog
(@blog_menu_id, 'blog-settings', 'Configuración', 'bi-gear', '/blog/settings', NULL, 'primary', 5, 1, 1, '_self', 'Configuración del sistema de blog');

-- =====================================================
-- 2. OPCIONES DEL SISTEMA DE ISSUES
-- =====================================================

-- Menú principal de Issues
INSERT INTO `sidebar_menu` (
    `parent_id`, `menu_id`, `title`, `icon`, `url`, `badge`, `badge_color`, 
    `order`, `is_active`, `is_visible`, `target`, `description`
) VALUES (
    NULL, 'issues', 'Issues', 'bi-bug', '/issues', NULL, 'warning',
    60, 1, 1, '_self', 'Sistema de gestión de issues y tareas'
);

-- Obtener el ID del menú issues
SET @issues_menu_id = LAST_INSERT_ID();

-- Submenús de Issues
INSERT INTO `sidebar_menu` (
    `parent_id`, `menu_id`, `title`, `icon`, `url`, `badge`, `badge_color`, 
    `order`, `is_active`, `is_visible`, `target`, `description`
) VALUES 
-- Proyectos
(@issues_menu_id, 'issues-projects', 'Proyectos', 'bi-folder', '/issues/projects', NULL, 'primary', 1, 1, 1, '_self', 'Gestión de proyectos'),
-- Incidencias
(@issues_menu_id, 'issues-incidents', 'Incidencias', 'bi-exclamation-triangle', '/issues/incidents', NULL, 'danger', 2, 1, 1, '_self', 'Gestión de incidencias'),
-- Tareas
(@issues_menu_id, 'issues-tasks', 'Tareas', 'bi-check-square', '/issues/tasks', NULL, 'success', 3, 1, 1, '_self', 'Gestión de tareas'),
-- Casos de Prueba
(@issues_menu_id, 'issues-test-cases', 'Casos de Prueba', 'bi-clipboard-check', '/issues/test-cases', NULL, 'info', 4, 1, 1, '_self', 'Gestión de casos de prueba'),
-- Iteraciones
(@issues_menu_id, 'issues-iterations', 'Iteraciones', 'bi-arrow-repeat', '/issues/iterations', NULL, 'primary', 5, 1, 1, '_self', 'Gestión de iteraciones'),
-- Adjuntos
(@issues_menu_id, 'issues-attachments', 'Adjuntos', 'bi-paperclip', '/issues/attachments', NULL, 'secondary', 6, 1, 1, '_self', 'Gestión de archivos adjuntos'),
-- Configuración de Issues
(@issues_menu_id, 'issues-settings', 'Configuración', 'bi-gear', '/issues/settings', NULL, 'primary', 7, 1, 1, '_self', 'Configuración del sistema de issues');

-- =====================================================
-- 3. ASIGNACIÓN DE PERMISOS
-- =====================================================

-- Asignar permisos del blog a los menús
-- Primero verificamos qué permisos de blog existen
INSERT INTO `sidebar_menu_permisos` (`sidebar_menu_id`, `permiso_id`, `created_by`)
SELECT @blog_menu_id, p.id, 1
FROM `permisos` p 
WHERE p.codigo LIKE 'blog_%' 
AND p.activo = 1;

-- Asignar permisos específicos a submenús del blog
-- Posts
INSERT INTO `sidebar_menu_permisos` (`sidebar_menu_id`, `permiso_id`, `created_by`)
SELECT sm.id, p.id, 1
FROM `sidebar_menu` sm, `permisos` p 
WHERE sm.menu_id = 'blog-posts' 
AND p.codigo IN ('blog_posts_create', 'blog_posts_read', 'blog_posts_update', 'blog_posts_delete')
AND p.activo = 1;

-- Categorías
INSERT INTO `sidebar_menu_permisos` (`sidebar_menu_id`, `permiso_id`, `created_by`)
SELECT sm.id, p.id, 1
FROM `sidebar_menu` sm, `permisos` p 
WHERE sm.menu_id = 'blog-categories' 
AND p.codigo IN ('blog_categories_create', 'blog_categories_read', 'blog_categories_update', 'blog_categories_delete')
AND p.activo = 1;

-- Etiquetas
INSERT INTO `sidebar_menu_permisos` (`sidebar_menu_id`, `permiso_id`, `created_by`)
SELECT sm.id, p.id, 1
FROM `sidebar_menu` sm, `permisos` p 
WHERE sm.menu_id = 'blog-tags' 
AND p.codigo IN ('blog_tags_create', 'blog_tags_read', 'blog_tags_update', 'blog_tags_delete')
AND p.activo = 1;

-- Comentarios
INSERT INTO `sidebar_menu_permisos` (`sidebar_menu_id`, `permiso_id`, `created_by`)
SELECT sm.id, p.id, 1
FROM `sidebar_menu` sm, `permisos` p 
WHERE sm.menu_id = 'blog-comments' 
AND p.codigo IN ('blog_comments_read', 'blog_comments_update', 'blog_comments_delete', 'blog_comments_approve')
AND p.activo = 1;

-- Asignar permisos del sistema de issues
INSERT INTO `sidebar_menu_permisos` (`sidebar_menu_id`, `permiso_id`, `created_by`)
SELECT @issues_menu_id, p.id, 1
FROM `permisos` p 
WHERE p.codigo LIKE 'issues_%' 
AND p.activo = 1;

-- Asignar permisos específicos a submenús de issues
-- Proyectos
INSERT INTO `sidebar_menu_permisos` (`sidebar_menu_id`, `permiso_id`, `created_by`)
SELECT sm.id, p.id, 1
FROM `sidebar_menu` sm, `permisos` p 
WHERE sm.menu_id = 'issues-projects' 
AND p.codigo IN ('issues_projects_create', 'issues_projects_read', 'issues_projects_update', 'issues_projects_delete')
AND p.activo = 1;

-- Incidencias
INSERT INTO `sidebar_menu_permisos` (`sidebar_menu_id`, `permiso_id`, `created_by`)
SELECT sm.id, p.id, 1
FROM `sidebar_menu` sm, `permisos` p 
WHERE sm.menu_id = 'issues-incidents' 
AND p.codigo IN ('issues_incidents_create', 'issues_incidents_read', 'issues_incidents_update', 'issues_incidents_delete')
AND p.activo = 1;

-- Tareas
INSERT INTO `sidebar_menu_permisos` (`sidebar_menu_id`, `permiso_id`, `created_by`)
SELECT sm.id, p.id, 1
FROM `sidebar_menu` sm, `permisos` p 
WHERE sm.menu_id = 'issues-tasks' 
AND p.codigo IN ('issues_tasks_create', 'issues_tasks_read', 'issues_tasks_update', 'issues_tasks_delete')
AND p.activo = 1;

-- Casos de Prueba
INSERT INTO `sidebar_menu_permisos` (`sidebar_menu_id`, `permiso_id`, `created_by`)
SELECT sm.id, p.id, 1
FROM `sidebar_menu` sm, `permisos` p 
WHERE sm.menu_id = 'issues-test-cases' 
AND p.codigo IN ('issues_test_cases_create', 'issues_test_cases_read', 'issues_test_cases_update', 'issues_test_cases_delete')
AND p.activo = 1;

-- Iteraciones
INSERT INTO `sidebar_menu_permisos` (`sidebar_menu_id`, `permiso_id`, `created_by`)
SELECT sm.id, p.id, 1
FROM `sidebar_menu` sm, `permisos` p 
WHERE sm.menu_id = 'issues-iterations' 
AND p.codigo IN ('issues_iterations_create', 'issues_iterations_read', 'issues_iterations_update', 'issues_iterations_delete')
AND p.activo = 1;

-- Adjuntos
INSERT INTO `sidebar_menu_permisos` (`sidebar_menu_id`, `permiso_id`, `created_by`)
SELECT sm.id, p.id, 1
FROM `sidebar_menu` sm, `permisos` p 
WHERE sm.menu_id = 'issues-attachments' 
AND p.codigo IN ('issues_attachments_create', 'issues_attachments_read', 'issues_attachments_update', 'issues_attachments_delete')
AND p.activo = 1;

-- =====================================================
-- 4. VERIFICACIÓN DE INSERCIONES
-- =====================================================

-- Mostrar los menús insertados
SELECT 'Menús de Blog insertados:' as mensaje;
SELECT id, menu_id, title, icon, url, `order` 
FROM `sidebar_menu` 
WHERE menu_id LIKE 'blog%' 
ORDER BY parent_id, `order`;

SELECT 'Menús de Issues insertados:' as mensaje;
SELECT id, menu_id, title, icon, url, `order` 
FROM `sidebar_menu` 
WHERE menu_id LIKE 'issues%' 
ORDER BY parent_id, `order`;

-- Mostrar las relaciones con permisos
SELECT 'Relaciones de permisos creadas:' as mensaje;
SELECT 
    sm.title as menu_titulo,
    sm.menu_id,
    COUNT(smp.permiso_id) as total_permisos
FROM `sidebar_menu` sm
LEFT JOIN `sidebar_menu_permisos` smp ON sm.id = smp.sidebar_menu_id
WHERE sm.menu_id LIKE 'blog%' OR sm.menu_id LIKE 'issues%'
GROUP BY sm.id, sm.title, sm.menu_id
ORDER BY sm.parent_id, sm.`order`;

-- =====================================================
-- 5. ACTUALIZAR ORDEN DE MENÚS EXISTENTES
-- =====================================================

-- Ajustar el orden de los menús existentes para hacer espacio
UPDATE `sidebar_menu` 
SET `order` = `order` + 20 
WHERE parent_id IS NULL 
AND `order` >= 50;

-- =====================================================
-- FIN DEL SCRIPT
-- =====================================================

SELECT 'Script ejecutado exitosamente. Menús de Blog e Issues agregados al sidebar.' as resultado;
