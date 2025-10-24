<?php

declare(strict_types=1);

/**
 * Sidebar Helper Functions
 * 
 * Helper global para manejar el SidebarCacheService y funciones relacionadas
 * con la gestión del sidebar dinámico
 * 
 * @version 1.0.0
 * @author Florentino Baez
 */

// Incluir el servicio de caché del sidebar
require_once __DIR__ . '/../Services/SidebarCacheService.php';

use App\Services\SidebarCacheService;

/**
 * Instancia global del SidebarCacheService
 */
$GLOBALS['_sidebar_cache_service'] = null;

/**
 * Obtiene la instancia del SidebarCacheService
 */
function getSidebarCacheService(): SidebarCacheService
{
    global $_sidebar_cache_service;
    
    if ($_sidebar_cache_service === null) {
        $_sidebar_cache_service = new SidebarCacheService();
    }
    
    return $_sidebar_cache_service;
}

/**
 * Obtiene los menús del sidebar para un usuario específico
 */
function getSidebarMenus(array $userPermissions = []): array
{
    try {
        // Si no se proporcionan permisos, intentar obtenerlos del usuario autenticado
        if (empty($userPermissions) && auth_check()) {
            $user = auth_user();
            $userPermissions = $user['permissions'] ?? [];
            
            // Asegurar que sea un array
            if (!is_array($userPermissions)) {
                $userPermissions = [$userPermissions];
            }
        }
        
        return getSidebarCacheService()->getMenusForUser($userPermissions);
        
    } catch (Exception $e) {
        // En caso de error, devolver array vacío
        error_log("Error obteniendo menús del sidebar: " . $e->getMessage());
        return [];
    }
}

/**
 * Obtiene las estadísticas del sidebar
 */
function getSidebarStats(): array
{
    return getSidebarCacheService()->getStats();
}

/**
 * Obtiene los permisos disponibles para el sidebar
 */
function getSidebarPermissions(): array
{
    return getSidebarCacheService()->getAvailablePermissions();
}

/**
 * Limpia el caché del sidebar
 */
function clearSidebarCache(): bool
{
    return getSidebarCacheService()->clearCache();
}

/**
 * Invalida el caché del sidebar (útil después de modificar menús)
 */
function invalidateSidebarCache(): bool
{
    return getSidebarCacheService()->invalidateMenuCache();
}

/**
 * Obtiene información del caché del sidebar
 */
function getSidebarCacheInfo(): array
{
    return getSidebarCacheService()->getCacheInfo();
}

/**
 * Optimiza el caché del sidebar
 */
function optimizeSidebarCache(): array
{
    return getSidebarCacheService()->optimizeCache();
}

/**
 * Verifica si un usuario tiene permisos para ver un menú específico
 */
function canViewSidebarMenu(string $menuId, array $userPermissions = []): bool
{
    $menus = getSidebarMenus($userPermissions);
    
    foreach ($menus as $menu) {
        if ($menu['menu_id'] === $menuId) {
            return true;
        }
        
        // Verificar en submenús
        if (!empty($menu['submenus'])) {
            foreach ($menu['submenus'] as $submenu) {
                if ($submenu['menu_id'] === $menuId) {
                    return true;
                }
            }
        }
    }
    
    return false;
}

/**
 * Obtiene un menú específico por su ID
 */
function getSidebarMenuById(string $menuId, array $userPermissions = []): ?array
{
    $menus = getSidebarMenus($userPermissions);
    
    foreach ($menus as $menu) {
        if ($menu['menu_id'] === $menuId) {
            return $menu;
        }
        
        // Buscar en submenús
        if (!empty($menu['submenus'])) {
            foreach ($menu['submenus'] as $submenu) {
                if ($submenu['menu_id'] === $menuId) {
                    return $submenu;
                }
            }
        }
    }
    
    return null;
}

/**
 * Obtiene el menú activo basado en la URL actual
 */
function getActiveSidebarMenu(string $currentUrl = '', array $userPermissions = []): ?array
{
    if (empty($currentUrl)) {
        $currentUrl = $_SERVER['REQUEST_URI'] ?? '';
    }
    
    $menus = getSidebarMenus($userPermissions);
    
    foreach ($menus as $menu) {
        // Verificar menú principal
        if (!empty($menu['url']) && $menu['url'] !== '#' && strpos($currentUrl, $menu['url']) === 0) {
            return $menu;
        }
        
        // Verificar submenús
        if (!empty($menu['submenus'])) {
            foreach ($menu['submenus'] as $submenu) {
                if (!empty($submenu['url']) && $submenu['url'] !== '#' && strpos($currentUrl, $submenu['url']) === 0) {
                    return $submenu;
                }
            }
        }
    }
    
    return null;
}

/**
 * Obtiene el breadcrumb basado en el menú activo
 */
function getSidebarBreadcrumb(string $currentUrl = '', array $userPermissions = []): array
{
    try {
        $breadcrumb = [];
        $activeMenu = getActiveSidebarMenu($currentUrl, $userPermissions);
        
        if ($activeMenu) {
            // Si es un submenú, agregar el menú padre
            if (!empty($activeMenu['parent_id'])) {
                $parentMenu = getSidebarMenuById($activeMenu['parent_id'], $userPermissions);
                if ($parentMenu) {
                    $breadcrumb[] = [
                        'title' => e($parentMenu['title']),
                        'url' => e($parentMenu['url'] ?? '#'),
                        'active' => false
                    ];
                }
            }
            
            // Agregar el menú activo
            $breadcrumb[] = [
                'title' => e($activeMenu['title']),
                'url' => e($activeMenu['url'] ?? '#'),
                'active' => true
            ];
        }
        
        return $breadcrumb;
        
    } catch (Exception $e) {
        error_log("Error generando breadcrumb del sidebar: " . $e->getMessage());
        return [];
    }
}

/**
 * Genera el HTML del sidebar con los menús
 */
function renderSidebarMenus(array $userPermissions = [], string $theme = 'default'): string
{
    $menus = getSidebarMenus($userPermissions);
    $html = '';
    
    foreach ($menus as $menu) {
        $html .= renderSidebarMenu($menu, $theme);
    }
    
    return $html;
}

/**
 * Renderiza un menú individual
 */
function renderSidebarMenu(array $menu, string $theme = 'default'): string
{
    $hasSubmenus = !empty($menu['submenus']);
    $menuId = e($menu['menu_id']);
    $title = e($menu['title']);
    $icon = e($menu['icon'] ?? 'bi bi-folder');
    $url = e($menu['url'] ?? '#');
    $badge = e($menu['badge'] ?? '');
    $badgeColor = e($menu['badge_color'] ?? 'primary');
    $order = (int)($menu['order'] ?? 1);
    $delay = ($order * 50 + 200);
    
    if ($hasSubmenus) {
        // Menú con submenús
        $html = '<li data-aos="fade-up" data-aos-delay="' . $delay . '">';
        $html .= '<div class="mb-2">';
        $html .= '<button @click="toggleMenu(\'' . $menuId . '\')" ';
        $html .= 'class="w-full flex items-center justify-between px-3 py-2 text-white hover:bg-white/10 rounded-lg transition-all duration-200 group">';
        $html .= '<div class="flex items-center space-x-3">';
        $html .= '<i class="' . $icon . ' text-lg"></i>';
        $html .= '<span x-show="sidebarExpanded" x-transition:enter="transition ease-out duration-300 delay-150" ';
        $html .= 'x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" ';
        $html .= 'x-transition:leave="transition ease-in duration-150" ';
        $html .= 'x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" ';
        $html .= 'class="font-medium">' . $title . '</span>';
        $html .= '</div>';
        $html .= '<i x-show="sidebarExpanded" x-transition:enter="transition ease-out duration-300 delay-150" ';
        $html .= 'x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" ';
        $html .= 'x-transition:leave="transition ease-in duration-150" ';
        $html .= 'x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" ';
        $html .= ':class="expandedMenus.includes(\'' . $menuId . '\') ? \'rotate-180\' : \'\'" ';
        $html .= 'class="bi bi-chevron-down transition-transform duration-200"></i>';
        $html .= '</button>';
        
        // Submenús
        if (!empty($menu['submenus'])) {
            $html .= '<div x-show="expandedMenus.includes(\'' . $menuId . '\') && sidebarExpanded" ';
            $html .= 'x-transition:enter="transition ease-out duration-300" ';
            $html .= 'x-transition:enter-start="opacity-0 transform -translate-y-2" ';
            $html .= 'x-transition:enter-end="opacity-100 transform translate-y-0" ';
            $html .= 'x-transition:leave="transition ease-in duration-200" ';
            $html .= 'x-transition:leave-start="opacity-100 transform translate-y-0" ';
            $html .= 'x-transition:leave-end="opacity-0 transform -translate-y-2" ';
            $html .= 'class="ml-6 mt-2 space-y-1">';
            
            foreach ($menu['submenus'] as $submenu) {
                $html .= renderSidebarSubmenu($submenu, $theme);
            }
            
            $html .= '</div>';
        }
        
        $html .= '</div>';
        $html .= '</li>';
    } else {
        // Menú simple
        $html = '<li data-aos="fade-up" data-aos-delay="' . $delay . '">';
        $html .= '<a href="' . $url . '" ';
        $html .= 'class="flex items-center space-x-3 px-3 py-2 text-white hover:bg-white/10 rounded-lg transition-all duration-200 group">';
        $html .= '<i class="' . $icon . ' text-lg"></i>';
        $html .= '<span x-show="sidebarExpanded" x-transition:enter="transition ease-out duration-300 delay-150" ';
        $html .= 'x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" ';
        $html .= 'x-transition:leave="transition ease-in duration-150" ';
        $html .= 'x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" ';
        $html .= 'class="font-medium">' . $title . '</span>';
        
        if ($badge) {
            $html .= '<span x-show="sidebarExpanded" x-transition:enter="transition ease-out duration-300 delay-150" ';
            $html .= 'x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" ';
            $html .= 'x-transition:leave="transition ease-in duration-150" ';
            $html .= 'x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" ';
            $html .= 'class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-' . $badgeColor . '-100 text-' . $badgeColor . '-800">';
            $html .= $badge . '</span>';
        }
        
        $html .= '</a>';
        $html .= '</li>';
    }
    
    return $html;
}

/**
 * Renderiza un submenú individual
 */
function renderSidebarSubmenu(array $submenu, string $theme = 'default'): string
{
    $title = e($submenu['title']);
    $icon = e($submenu['icon'] ?? 'bi bi-file');
    $url = e($submenu['url'] ?? '#');
    $badge = e($submenu['badge'] ?? '');
    $badgeColor = e($submenu['badge_color'] ?? 'primary');
    
    $html = '<a href="' . $url . '" ';
    $html .= 'class="block px-3 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 text-sm">';
    $html .= '<div class="flex items-center space-x-2">';
    $html .= '<i class="' . $icon . ' text-sm"></i>';
    $html .= '<span>' . $title . '</span>';
    
    if ($badge) {
        $html .= '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-' . $badgeColor . '-100 text-' . $badgeColor . '-800">';
        $html .= $badge . '</span>';
    }
    
    $html .= '</div>';
    $html .= '</a>';
    
    return $html;
}

/**
 * Obtiene la configuración del tema del sidebar
 */
function getSidebarThemeConfig(string $theme = 'default'): array
{
    $themes = getSidebarThemes();
    return $themes[$theme] ?? $themes['default'];
}

/**
 * Obtiene todos los temas disponibles del sidebar
 */
function getSidebarThemes(): array
{
    return [
        'default' => [
            'name' => 'Default',
            'description' => 'Tema por defecto con gradiente azul',
            'background' => 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
            'text_color' => 'text-white',
            'hover_bg' => 'hover:bg-white/10',
            'border_color' => 'border-white/20',
            'brand_bg' => 'bg-blue-600',
            'brand_hover' => 'hover:bg-blue-700'
        ],
        'dark' => [
            'name' => 'Dark',
            'description' => 'Tema oscuro elegante',
            'background' => 'linear-gradient(135deg, #2d3748 0%, #1a202c 100%)',
            'text_color' => 'text-gray-100',
            'hover_bg' => 'hover:bg-gray-700/50',
            'border_color' => 'border-gray-600',
            'brand_bg' => 'bg-gray-800',
            'brand_hover' => 'hover:bg-gray-900'
        ],
        'green' => [
            'name' => 'Green',
            'description' => 'Tema verde natural',
            'background' => 'linear-gradient(135deg, #48bb78 0%, #38a169 100%)',
            'text_color' => 'text-white',
            'hover_bg' => 'hover:bg-white/10',
            'border_color' => 'border-white/20',
            'brand_bg' => 'bg-green-600',
            'brand_hover' => 'hover:bg-green-700'
        ],
        'purple' => [
            'name' => 'Purple',
            'description' => 'Tema púrpura vibrante',
            'background' => 'linear-gradient(135deg, #9f7aea 0%, #805ad5 100%)',
            'text_color' => 'text-white',
            'hover_bg' => 'hover:bg-white/10',
            'border_color' => 'border-white/20',
            'brand_bg' => 'bg-purple-600',
            'brand_hover' => 'hover:bg-purple-700'
        ],
        'red' => [
            'name' => 'Red',
            'description' => 'Tema rojo intenso',
            'background' => 'linear-gradient(135deg, #f56565 0%, #e53e3e 100%)',
            'text_color' => 'text-white',
            'hover_bg' => 'hover:bg-white/10',
            'border_color' => 'border-white/20',
            'brand_bg' => 'bg-red-600',
            'brand_hover' => 'hover:bg-red-700'
        ],
        'orange' => [
            'name' => 'Orange',
            'description' => 'Tema naranja energético',
            'background' => 'linear-gradient(135deg, #ed8936 0%, #dd6b20 100%)',
            'text_color' => 'text-white',
            'hover_bg' => 'hover:bg-white/10',
            'border_color' => 'border-white/20',
            'brand_bg' => 'bg-orange-600',
            'brand_hover' => 'hover:bg-orange-700'
        ],
        'teal' => [
            'name' => 'Teal',
            'description' => 'Tema turquesa refrescante',
            'background' => 'linear-gradient(135deg, #38b2ac 0%, #319795 100%)',
            'text_color' => 'text-white',
            'hover_bg' => 'hover:bg-white/10',
            'border_color' => 'border-white/20',
            'brand_bg' => 'bg-teal-600',
            'brand_hover' => 'hover:bg-teal-700'
        ],
        'pink' => [
            'name' => 'Pink',
            'description' => 'Tema rosa suave',
            'background' => 'linear-gradient(135deg, #ed64a6 0%, #d53f8c 100%)',
            'text_color' => 'text-white',
            'hover_bg' => 'hover:bg-white/10',
            'border_color' => 'border-white/20',
            'brand_bg' => 'bg-pink-600',
            'brand_hover' => 'hover:bg-pink-700'
        ]
    ];
}

/**
 * Aplica el tema al sidebar
 */
function applySidebarTheme(string $theme = 'default'): string
{
    $config = getSidebarThemeConfig($theme);
    
    $css = "
    .sidebar-gradient {
        background: {$config['background']};
    }
    
    .sidebar-theme-{$theme} .sidebar-text {
        color: {$config['text_color']};
    }
    
    .sidebar-theme-{$theme} .sidebar-hover {
        {$config['hover_bg']};
    }
    
    .sidebar-theme-{$theme} .sidebar-border {
        border-color: {$config['border_color']};
    }
    
    .sidebar-theme-{$theme} .sidebar-brand {
        background-color: {$config['brand_bg']};
    }
    
    .sidebar-theme-{$theme} .sidebar-brand:hover {
        {$config['brand_hover']};
    }
    ";
    
    return $css;
}

/**
 * Obtiene el tema actual del sidebar del usuario
 */
function getCurrentSidebarTheme(): string
{
    // Intentar obtener desde la sesión del usuario usando helper de sesión
    $userTheme = auth_user('sidebar_theme');
    if ($userTheme) {
        return $userTheme;
    }
    
    // Intentar obtener desde la sesión general
    $sessionTheme = session_get('sidebar_theme');
    if ($sessionTheme) {
        return $sessionTheme;
    }
    
    // Intentar obtener desde localStorage (se enviará via AJAX)
    if (isset($_POST['sidebar_theme'])) {
        return e($_POST['sidebar_theme']);
    }
    
    // Valor por defecto
    return 'default';
}

/**
 * Establece el tema del sidebar para el usuario actual
 */
function setSidebarTheme(string $theme): bool
{
    try {
        // Intentar guardar en la sesión del usuario
        if (auth_check()) {
            $user = auth_user();
            if ($user) {
                $user['sidebar_theme'] = $theme;
                auth_login($user); // Actualizar sesión del usuario
                return true;
            }
        }
        
        // Fallback: guardar en la sesión general
        session_set('sidebar_theme', $theme);
        return true;
        
    } catch (Exception $e) {
        // En caso de error, usar $_SESSION directamente como fallback
        if (isset($_SESSION['user'])) {
            $_SESSION['user']['sidebar_theme'] = $theme;
            return true;
        }
        
        $_SESSION['sidebar_theme'] = $theme;
        return true;
    }
}

// ============================================================================
// UTILITY FUNCTIONS - Using Existing Helpers
// ============================================================================

/**
 * Obtiene información del usuario actual para el sidebar
 */
function getSidebarUserInfo(): array
{
    try {
        if (!auth_check()) {
            return [];
        }
        
        $user = auth_user();
        return [
            'id' => $user['id'] ?? null,
            'nombre' => e($user['nombre'] ?? ''),
            'apellido' => e($user['apellido'] ?? ''),
            'email' => e($user['email'] ?? ''),
            'avatar' => e($user['avatar'] ?? ''),
            'role' => e($user['role'] ?? ''),
            'permissions' => $user['permissions'] ?? [],
            'sidebar_theme' => $user['sidebar_theme'] ?? 'default'
        ];
        
    } catch (Exception $e) {
        error_log("Error obteniendo información del usuario para sidebar: " . $e->getMessage());
        return [];
    }
}

/**
 * Verifica si el usuario actual puede gestionar el sidebar
 */
function canManageSidebar(): bool
{
    try {
        if (!auth_check()) {
            return false;
        }
        
        $user = auth_user();
        $userRole = $user['role'] ?? '';
        
        // Roles que pueden gestionar el sidebar
        $allowedRoles = ['administrador', 'super_admin', 'admin'];
        
        return in_array(strtolower($userRole), $allowedRoles);
        
    } catch (Exception $e) {
        error_log("Error verificando permisos de gestión del sidebar: " . $e->getMessage());
        return false;
    }
}

/**
 * Obtiene la URL actual para el breadcrumb
 */
function getCurrentUrlForBreadcrumb(): string
{
    try {
        $currentUrl = $_SERVER['REQUEST_URI'] ?? '';
        
        // Limpiar parámetros de consulta para el breadcrumb
        if (strpos($currentUrl, '?') !== false) {
            $currentUrl = substr($currentUrl, 0, strpos($currentUrl, '?'));
        }
        
        return e($currentUrl);
        
    } catch (Exception $e) {
        error_log("Error obteniendo URL actual: " . $e->getMessage());
        return '';
    }
}

/**
 * Genera un breadcrumb automático basado en la URL actual
 */
function generateAutoBreadcrumb(): array
{
    try {
        $currentUrl = getCurrentUrlForBreadcrumb();
        $userPermissions = [];
        
        if (auth_check()) {
            $user = auth_user();
            $userPermissions = $user['permissions'] ?? [];
            if (!is_array($userPermissions)) {
                $userPermissions = [$userPermissions];
            }
        }
        
        return getSidebarBreadcrumb($currentUrl, $userPermissions);
        
    } catch (Exception $e) {
        error_log("Error generando breadcrumb automático: " . $e->getMessage());
        return [];
    }
}

/**
 * Valida si un tema es válido
 */
function isValidSidebarTheme(string $theme): bool
{
    $availableThemes = getSidebarThemes();
    return isset($availableThemes[$theme]);
}

/**
 * Obtiene el CSS del tema actual para inyectar en el head
 */
function getCurrentThemeCSS(): string
{
    try {
        $currentTheme = getCurrentSidebarTheme();
        
        if (!isValidSidebarTheme($currentTheme)) {
            $currentTheme = 'default';
        }
        
        return applySidebarTheme($currentTheme);
        
    } catch (Exception $e) {
        error_log("Error obteniendo CSS del tema: " . $e->getMessage());
        return applySidebarTheme('default');
    }
}

/**
 * Limpia y optimiza el caché del sidebar (función de mantenimiento)
 */
function maintainSidebarCache(): array
{
    try {
        $results = [];
        
        // Limpiar caché expirado
        $cleared = clearSidebarCache();
        $results['cache_cleared'] = $cleared;
        
        // Optimizar caché
        $optimized = optimizeSidebarCache();
        $results['cache_optimized'] = $optimized;
        
        // Obtener información del caché
        $info = getSidebarCacheInfo();
        $results['cache_info'] = $info;
        
        return $results;
        
    } catch (Exception $e) {
        error_log("Error en mantenimiento del caché del sidebar: " . $e->getMessage());
        return ['error' => $e->getMessage()];
    }
}
