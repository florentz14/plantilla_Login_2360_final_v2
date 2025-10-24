<?php
/**
 * Breadcrumb Helper Global
 * Helper global para generar breadcrumbs dinámicos
 * 
 * MANUAL DE USO:
 * ==============
 * 
 * Este helper proporciona 5 métodos principales para generar breadcrumbs:
 * 
 * 1. breadcrumb() - Genera breadcrumb automático desde la ruta actual
 * 2. breadcrumb_sidebar() - Genera breadcrumb basado en configuración del sidebar
 * 3. breadcrumb_admin() - Genera breadcrumb para secciones administrativas
 * 4. breadcrumb_manual() - Genera breadcrumb personalizado (MÁS FLEXIBLE)
 * 5. breadcrumb_array() - Obtiene breadcrumb como array sin renderizar
 * 
 * EJEMPLOS DE USO:
 * ===============
 * 
 * // 1. BREADCRUMB AUTOMÁTICO
 * echo breadcrumb(); // Usa la ruta actual automáticamente
 * echo breadcrumb('/users/create'); // Ruta específica
 * echo breadcrumb(null, 'slash'); // Con separador de barra
 * echo breadcrumb(null, 'chevron', 'bi-house'); // Con icono personalizado
 * 
 * // 2. BREADCRUMB DESDE SIDEBAR
 * echo breadcrumb_sidebar(); // Basado en configuración del sidebar
 * echo breadcrumb_sidebar('/issues/incidents', 'arrow'); // Con separador de flecha
 * 
 * // 3. BREADCRUMB ADMINISTRATIVO
 * echo breadcrumb_admin('users', 'create'); // Dashboard → Usuarios → Crear
 * echo breadcrumb_admin('issues', 'edit', 'Incidente #123'); // Con nombre del elemento
 * echo breadcrumb_admin('roles', 'view', 'Administrador', 'slash'); // Con separador personalizado
 * 
 * // 4. BREADCRUMB MANUAL (MÁS FLEXIBLE) ⭐
 * echo breadcrumb_manual([
 *     ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
 *     ['text' => 'Usuarios', 'url' => '/users'],
 *     ['text' => 'Crear Usuario', 'url' => null] // Sin URL = elemento actual
 * ]);
 * 
 * // 5. BREADCRUMB COMO ARRAY
 * $breadcrumbs = breadcrumb_array('/users/edit/123');
 * foreach ($breadcrumbs as $crumb) {
 *     echo $crumb['text'] . ' → ';
 * }
 * 
 * TIPOS DE SEPARADORES:
 * ====================
 * - 'chevron' (default): <i class="bi bi-chevron-right"></i>
 * - 'slash': /
 * - 'arrow': →
 * 
 * ESTRUCTURA DE ELEMENTOS MANUALES:
 * ================================
 * [
 *     'text' => 'Texto visible',           // Requerido
 *     'url' => '/ruta',                    // Opcional (null = elemento actual)
 *     'icon' => 'bi-house',                // Opcional
 *     'class' => 'text-blue-600',          // Opcional
 *     'active' => false                    // Opcional (true = elemento actual)
 * ]
 * 
 * EJEMPLOS AVANZADOS:
 * ==================
 * 
 * // Breadcrumb con iconos y estilos personalizados
 * echo breadcrumb_manual([
 *     ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house', 'class' => 'text-blue-600'],
 *     ['text' => 'Issues', 'url' => '/issues', 'icon' => 'bi-bug', 'class' => 'text-red-600'],
 *     ['text' => 'Incidentes', 'url' => '/issues/incidents', 'icon' => 'bi-exclamation-triangle'],
 *     ['text' => 'Crear Incidente', 'url' => null, 'class' => 'font-bold text-gray-900']
 * ], 'arrow', 'bi-home');
 * 
 * // Breadcrumb para vista de edición
 * echo breadcrumb_manual([
 *     ['text' => 'Dashboard', 'url' => '/dashboard'],
 *     ['text' => 'Usuarios', 'url' => '/users'],
 *     ['text' => 'Editar Usuario', 'url' => null],
 *     ['text' => 'Juan Pérez', 'url' => null, 'class' => 'text-sm text-gray-500']
 * ]);
 * 
 * // Breadcrumb con elementos deshabilitados
 * echo breadcrumb_manual([
 *     ['text' => 'Dashboard', 'url' => '/dashboard'],
 *     ['text' => 'Configuración', 'url' => null, 'class' => 'text-gray-400 cursor-not-allowed'],
 *     ['text' => 'Avanzada', 'url' => null]
 * ]);
 * 
 * NOTAS IMPORTANTES:
 * =================
 * - El último elemento NO debe tener URL (se renderiza como texto)
 * - Los iconos deben ser clases de Bootstrap Icons (bi-*)
 * - Las clases CSS se aplican al elemento <a> o <span>
 * - El separador se puede personalizar por método
 * - Todos los métodos son compatibles con el sistema de templates
 */

// Incluir la clase Breadcrumb
require_once __DIR__ . '/templates/Breadcrumb.php';

/**
 * Helper global para generar breadcrumb desde ruta actual
 *
 * @param string|null $currentPath Ruta actual (opcional, usa $_SERVER['REQUEST_URI'] por defecto)
 * @param string $separator Tipo de separador (chevron, slash, arrow)
 * @param string|null $homeIcon Icono personalizado para home
 * @return string HTML del breadcrumb
 */
function breadcrumb($currentPath = null, $separator = 'chevron', $homeIcon = null): string
{
    $path = $currentPath ?? $_SERVER['REQUEST_URI'] ?? '/';
    $breadcrumbs = Breadcrumb::fromPath($path, $separator, $homeIcon);
    return Breadcrumb::render($breadcrumbs);
}

/**
 * Helper global para generar breadcrumb desde configuración del sidebar
 *
 * @param string|null $currentPath Ruta actual (opcional, usa $_SERVER['REQUEST_URI'] por defecto)
 * @param string $separator Tipo de separador (chevron, slash, arrow)
 * @param string|null $homeIcon Icono personalizado para home
 * @return string HTML del breadcrumb
 */
function breadcrumb_sidebar($currentPath = null, $separator = 'chevron', $homeIcon = null): string
{
    $path = $currentPath ?? $_SERVER['REQUEST_URI'] ?? '/';
    $breadcrumbs = Breadcrumb::fromSidebarConfig($path, $separator, $homeIcon);
    return Breadcrumb::render($breadcrumbs);
}

/**
 * Helper global para generar breadcrumb de sección admin
 *
 * @param string $section Sección (users, roles, issues, etc.)
 * @param string $action Acción (index, create, edit, view)
 * @param string|null $itemName Nombre del elemento (opcional)
 * @param string $separator Tipo de separador
 * @return string HTML del breadcrumb
 */
function breadcrumb_admin($section, $action = 'index', $itemName = null, $separator = 'chevron'): string
{
    $breadcrumbs = Breadcrumb::adminSection($section, $action, $itemName, $separator);
    return Breadcrumb::render($breadcrumbs);
}

/**
 * Helper global para generar breadcrumb manual
 *
 * @param array $items Array de elementos del breadcrumb
 * @param string $separator Tipo de separador
 * @param string|null $homeIcon Icono personalizado para home
 * @return string HTML del breadcrumb
 */
function breadcrumb_manual($items = [], $separator = 'chevron', $homeIcon = null): string
{
    if (empty($items)) {
        return '';
    }
    
    $html = '';
    $separatorIcon = $separator === 'chevron' ? 'bi-chevron-right' : 'bi-arrow-right';
    
    foreach ($items as $index => $item) {
        $text = $item['text'] ?? '';
        $url = $item['url'] ?? null;
        $icon = $item['icon'] ?? null;
        
        if (empty($text)) continue;
        
        // Agregar separador (excepto para el primer elemento)
        if ($index > 0) {
            $html .= '<i class="bi ' . $separatorIcon . ' mx-2 text-xs"></i>';
        }
        
        // Si tiene URL, crear enlace
        if ($url) {
            $html .= '<a href="' . url($url) . '" class="hover:text-white transition-colors">';
            if ($icon) {
                $html .= '<i class="bi ' . $icon . ' mr-2"></i>';
            }
            $html .= htmlspecialchars($text) . '</a>';
        } else {
            // Elemento actual (sin URL)
            if ($icon) {
                $html .= '<i class="bi ' . $icon . ' mr-2"></i>';
            }
            $html .= '<span class="text-white font-medium">' . htmlspecialchars($text) . '</span>';
        }
    }
    
    return $html;
}

/**
 * Helper global para obtener breadcrumb como array (sin renderizar)
 *
 * @param string|null $currentPath Ruta actual
 * @param string $separator Tipo de separador
 * @param string|null $homeIcon Icono personalizado para home
 * @return array Array de breadcrumbs
 */
function breadcrumb_array($currentPath = null, $separator = 'chevron', $homeIcon = null): array
{
    $path = $currentPath ?? $_SERVER['REQUEST_URI'] ?? '/';
    return Breadcrumb::fromPath($path, $separator, $homeIcon);
}

/**
 * Helper específico para breadcrumbs en barras semi-transparentes
 * Optimizado para mejor contraste sobre fondos semi-transparentes
 *
 * @param array $items Array de elementos del breadcrumb
 * @param string $separator Tipo de separador (chevron, slash, arrow)
 * @param string|null $homeIcon Icono personalizado para home
 * @return string HTML del breadcrumb optimizado
 */
function breadcrumb_bar($items = [], $separator = 'chevron', $homeIcon = null): string
{
    if (empty($items)) {
        return '';
    }
    
    $html = '';
    $separatorIcon = $separator === 'chevron' ? 'bi-chevron-right' : 'bi-arrow-right';
    
    foreach ($items as $index => $item) {
        $text = $item['text'] ?? '';
        $url = $item['url'] ?? null;
        $icon = $item['icon'] ?? null;
        
        if (empty($text)) continue;
        
        // Agregar separador (excepto para el primer elemento)
        if ($index > 0) {
            $html .= '<i class="bi ' . $separatorIcon . ' mx-2 text-xs text-gray-400"></i>';
        }
        
        // Si tiene URL, crear enlace
        if ($url) {
            $html .= '<a href="' . url($url) . '" class="text-gray-600 hover:text-gray-800 transition-colors">';
            if ($icon) {
                $html .= '<i class="bi ' . $icon . ' mr-2"></i>';
            }
            $html .= htmlspecialchars($text) . '</a>';
        } else {
            // Elemento actual (sin URL) - Optimizado para barras semi-transparentes
            if ($icon) {
                $html .= '<i class="bi ' . $icon . ' mr-2"></i>';
            }
            $html .= '<span class="text-gray-800 font-semibold bg-gray-100 px-2 py-1 rounded-md">' . htmlspecialchars($text) . '</span>';
        }
    }
    
    return $html;
}

/**
 * CASOS DE USO COMUNES:
 * ====================
 * 
 * // 1. VISTA DE CREACIÓN
 * echo breadcrumb_manual([
 *     ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
 *     ['text' => 'Usuarios', 'url' => '/users'],
 *     ['text' => 'Crear Usuario', 'url' => null]
 * ]);
 * 
 * // 2. VISTA DE EDICIÓN
 * echo breadcrumb_manual([
 *     ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
 *     ['text' => 'Usuarios', 'url' => '/users'],
 *     ['text' => 'Editar Usuario', 'url' => null],
 *     ['text' => $user->name, 'url' => null, 'class' => 'text-sm text-gray-500']
 * ]);
 * 
 * // 3. VISTA DE DETALLES
 * echo breadcrumb_manual([
 *     ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
 *     ['text' => 'Issues', 'url' => '/issues', 'icon' => 'bi-bug'],
 *     ['text' => 'Incidentes', 'url' => '/issues/incidents'],
 *     ['text' => 'Incidente #' . $incident->id, 'url' => null]
 * ]);
 * 
 * // 4. BREADCRUMB CON PERMISOS
 * $breadcrumbs = [
 *     ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house']
 * ];
 * 
 * if (hasPermission('users.view')) {
 *     $breadcrumbs[] = ['text' => 'Usuarios', 'url' => '/users'];
 * }
 * 
 * $breadcrumbs[] = ['text' => 'Crear Usuario', 'url' => null];
 * echo breadcrumb_manual($breadcrumbs);
 * 
 * // 5. BREADCRUMB DINÁMICO CON DATOS
 * echo breadcrumb_manual([
 *     ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
 *     ['text' => 'Proyectos', 'url' => '/projects'],
 *     ['text' => $project->name, 'url' => '/projects/' . $project->id],
 *     ['text' => 'Tareas', 'url' => '/projects/' . $project->id . '/tasks'],
 *     ['text' => 'Crear Tarea', 'url' => null]
 * ]);
 * 
 * // 6. BREADCRUMB CON ESTADOS
 * echo breadcrumb_manual([
 *     ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
 *     ['text' => 'Configuración', 'url' => '/settings'],
 *     ['text' => 'Sistema', 'url' => null, 'class' => 'text-gray-400'],
 *     ['text' => 'Mantenimiento', 'url' => null, 'class' => 'text-red-500 font-bold']
 * ]);
 * 
 * // 7. BREADCRUMB RESPONSIVE
 * echo breadcrumb_manual([
 *     ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house', 'class' => 'hidden sm:inline'],
 *     ['text' => 'Usuarios', 'url' => '/users', 'class' => 'hidden md:inline'],
 *     ['text' => 'Crear', 'url' => null, 'class' => 'font-bold']
 * ]);
 * 
 * // 8. BREADCRUMB CON BADGES
 * echo breadcrumb_manual([
 *     ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
 *     ['text' => 'Notificaciones', 'url' => '/notifications', 'class' => 'relative'],
 *     ['text' => 'Sin leer', 'url' => null, 'class' => 'bg-red-500 text-white px-2 py-1 rounded-full text-xs']
 * ]);
 * 
 * // 9. BREADCRUMB CON DROPDOWN
 * echo breadcrumb_manual([
 *     ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
 *     ['text' => 'Gestión', 'url' => null, 'class' => 'dropdown-toggle'],
 *     ['text' => 'Usuarios', 'url' => null]
 * ]);
 * 
 * // 10. BREADCRUMB MINIMALISTA
 * echo breadcrumb_manual([
 *     ['text' => '← Volver', 'url' => '/users', 'class' => 'text-blue-600 hover:text-blue-800'],
 *     ['text' => 'Crear Usuario', 'url' => null, 'class' => 'font-semibold']
 * ], 'slash');
 * 
 * INTEGRACIÓN CON VISTAS:
 * ======================
 * 
 * // En cualquier vista PHP:
 * <div class="breadcrumb-container">
 *     <?= breadcrumb_manual([
 *         ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
 *         ['text' => 'Usuarios', 'url' => '/users'],
 *         ['text' => 'Crear Usuario', 'url' => null]
 *     ]) ?>
 * </div>
 * 
 * // Con variables dinámicas:
 * <?= breadcrumb_manual([
 *     ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
 *     ['text' => ucfirst($section), 'url' => "/{$section}"],
 *     ['text' => ucfirst($action), 'url' => null]
 * ]) ?>
 * 
 * // Con traducciones:
 * <?= breadcrumb_manual([
 *     ['text' => __('Dashboard'), 'url' => '/dashboard', 'icon' => 'bi-house'],
 *     ['text' => __('Users'), 'url' => '/users'],
 *     ['text' => __('Create User'), 'url' => null]
 * ]) ?>
 */