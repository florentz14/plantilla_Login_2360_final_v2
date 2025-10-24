<?php

/**
 * View Helpers
 * 
 * Funciones auxiliares para renderizado de vistas y templates
 * 
 * @version 1.0.0
 * @author Florentino Baez
 * @license MIT
 */

use App\Http\Core\View;
use App\Http\Core\Session;

// ============================================================================
// VIEW RENDERING
// ============================================================================

// view() está definida en GlobalHelpers.php
// render_view() está definida en GlobalHelpers.php

if (!function_exists('render_partial')) {
    /**
     * Renderiza una vista parcial (sin layout)
     *
     * @param string $partial Nombre del parcial
     * @param array $data Datos para el parcial
     * @return string HTML renderizado
     * @throws RuntimeException Si el contenedor de la aplicación no está disponible
     */
    function render_partial(string $partial, array $data = []): string
    {
        $app = $GLOBALS['app'] ?? null;
        if (!$app) {
            throw new RuntimeException('El contenedor de la aplicación no está disponible');
        }
        return $app->get(View::class)->render($partial, $data);
    }
}

if (!function_exists('include_component')) {
    /**
     * Incluye un componente
     *
     * @param string $component Nombre del componente
     * @param array $data Datos para el componente
     * @return string HTML del componente
     * @throws RuntimeException Si el contenedor de la aplicación no está disponible
     */
    function include_component(string $component, array $data = []): string
    {
        $app = $GLOBALS['app'] ?? null;
        if (!$app) {
            throw new RuntimeException('El contenedor de la aplicación no está disponible');
        }
        
        // Implementación básica - puedes personalizar según tus necesidades
        return $app->get(View::class)->render("components/$component", $data);
    }
}

if (!function_exists('component')) {
    /**
     * Alias para include_component
     *
     * @param string $component Nombre del componente
     * @param array $data Datos para el componente
     * @return string HTML del componente
     */
    function component(string $component, array $data = []): string
    {
        return include_component($component, $data);
    }
}

if (!function_exists('render_error')) {
    /**
     * Renderiza una página de error usando el layout de error
     *
     * @param int $httpCode Código HTTP del error
     * @param string $message Mensaje del error
     * @param \Throwable|null $exception Excepción (opcional)
     * @param string $appName Nombre de la aplicación
     * @return string HTML renderizado
     * @throws RuntimeException Si el contenedor de la aplicación no está disponible
     */
    function render_error(int $httpCode, string $message = '', ?\Throwable $exception = null, string $appName = 'Mi Aplicación')
    {
        $app = $GLOBALS['app'] ?? null;
        if (!$app) {
            throw new RuntimeException('El contenedor de la aplicación no está disponible');
        }
        
        $view = $app->get(View::class);
        return $view->render("errors.$httpCode", [
            'message' => $message,
            'exception' => $exception,
            'appName' => $appName
        ]);
    }
}

if (!function_exists('partial')) {
    /**
     * Alias para render_partial
     *
     * @param string $partial Nombre del parcial
     * @param array $data Datos para el parcial
     * @return string HTML renderizado
     */
    function partial(string $partial, array $data = []): string
    {
        return render_partial($partial, $data);
    }
}

// ============================================================================
// UTILITY FUNCTIONS
// ============================================================================

if (!function_exists('vc_wrap_with_layout')) {
    /**
     * Envuelve contenido con un layout
     *
     * @param string $content Contenido
     * @param string $layout Layout a usar
     * @return string HTML renderizado
     */
    function vc_wrap_with_layout(string $content, string $layout = 'app-layout'): string
    {
        // Esta función necesita reimplementación ya que View no tiene wrapWithLayout
        $app = $GLOBALS['app'] ?? null;
        if (!$app) {
            throw new RuntimeException('El contenedor de la aplicación no está disponible');
        }
        $view = $app->get(View::class);
        $view->setLayout($layout);
        return $view->render('content', ['content' => $content]);
    }
}

if (!function_exists('vc_ensure_session_started')) {
    /**
     * Asegura que la sesión esté iniciada usando la nueva API
     *
     * @return void
     */
    function vc_ensure_session_started(): void
    {
        Session::getInstance();
    }
}

if (!function_exists('vc_views_path')) {
    /**
     * Obtiene la ruta de las vistas
     *
     * @return string
     */
    function vc_views_path(): string
    {
        return VIEWS_PATH;
    }
}

if (!function_exists('vc_layouts_path')) {
    /**
     * Obtiene la ruta de los layouts
     *
     * @return string
     */
    function vc_layouts_path(): string
    {
        return LAYOUTS_PATH;
    }
}

if (!function_exists('safe_html')) {
    /**
     * Escapa HTML de forma segura
     *
     * @param string $html HTML a escapar
     * @return string HTML escapado
     */
    function safe_html(string $html): string
    {
        return htmlspecialchars($html, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('attr')) {
    /**
     * Genera atributos HTML
     *
     * @param array $attributes Atributos
     * @return string Atributos HTML
     */
    function attr(array $attributes): string
    {
        $result = [];
        foreach ($attributes as $key => $value) {
            if (is_bool($value)) {
                if ($value) {
                    $result[] = $key;
                }
            } else {
                $result[] = $key . '="' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '"';
            }
        }
        return implode(' ', $result);
    }
}

if (!function_exists('view_url')) {
    /**
     * Genera URL para una vista
     *
     * @param string $view Nombre de la vista
     * @return string URL de la vista
     */
    function view_url(string $view): string
    {
        return url($view);
    }
}

if (!function_exists('asset')) {
    /**
     * Genera URL para un asset
     *
     * @param string $path Ruta del asset
     * @return string URL del asset
     */
    function asset(string $path): string
    {
        return url('assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('public_asset')) {
    /**
     * Genera URL para un asset público
     *
     * @param string $path Ruta del asset
     * @return string URL del asset
     */
    function public_asset(string $path): string
    {
        return url('public/' . ltrim($path, '/'));
    }
}

if (!function_exists('url')) {
    /**
     * Genera URL completa
     *
     * @param string $path Ruta
     * @return string URL completa
     */
    function url(string $path = ''): string
    {
        return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
    }
}

if (!function_exists('route')) {
    /**
     * Genera URL para una ruta nombrada
     *
     * @param string $name Nombre de la ruta
     * @param array $params Parámetros
     * @return string URL de la ruta
     */
    function route(string $name, array $params = []): string
    {
        // Implementación básica - puede mejorarse con un router real
        return url($name);
    }
}

// ============================================================================
// FORM HELPERS
// ============================================================================

// old() está definida en GlobalHelpers.php
// csrf_field() está definida en GlobalHelpers.php

if (!function_exists('method_field')) {
    /**
     * Genera campo hidden para método HTTP
     *
     * @param string $method Método HTTP
     * @return string HTML del campo
     */
    function method_field(string $method): string
    {
        return '<input type="hidden" name="_method" value="' . strtoupper($method) . '">';
    }
}

// ============================================================================
// ASSET HELPERS
// ============================================================================

if (!function_exists('css')) {
    /**
     * Genera tag CSS
     *
     * @param string $path Ruta del CSS
     * @param array $attributes Atributos adicionales
     * @return string HTML del tag
     */
    function css(string $path, array $attributes = []): string
    {
        $url = asset($path);
        $attrs = attr($attributes);
        return '<link rel="stylesheet" href="' . $url . '"' . ($attrs ? ' ' . $attrs : '') . '>';
    }
}

if (!function_exists('js')) {
    /**
     * Genera tag JavaScript
     *
     * @param string $path Ruta del JS
     * @param array $attributes Atributos adicionales
     * @return string HTML del tag
     */
    function js(string $path, array $attributes = []): string
    {
        $url = asset($path);
        $attrs = attr($attributes);
        return '<script src="' . $url . '"' . ($attrs ? ' ' . $attrs : '') . '></script>';
    }
}

// ============================================================================
// UTILITY FUNCTIONS
// ============================================================================

// formatFileSize se ha movido a global_helpers.php

if (!function_exists('currentPath')) {
    /**
     * Obtiene la ruta actual (alias de getCurrentPage)
     *
     * @return string Ruta actual
     */
    function currentPath(): string
    {
        $current_uri = $_SERVER['REQUEST_URI'] ?? '';
        $path = parse_url($current_uri, PHP_URL_PATH);
        return trim($path, '/') ?: 'dashboard';
    }
}

// Alias para compatibilidad hacia atrás
if (!function_exists('getCurrentPage')) {
    /**
     * @deprecated Usar currentPath() en su lugar
     */
    function getCurrentPage(): string
    {
        return currentPath();
    }
}

if (!function_exists('isLoginPage')) {
    /**
     * Verifica si la página actual es de login
     *
     * @return bool
     */
    function isLoginPage(): bool
    {
        $path = currentPath();
        return strpos($path, '/login') !== false || strpos($path, '/auth/login') !== false;
    }
}

if (!function_exists('isRegisterPage')) {
    /**
     * Verifica si la página actual es de registro
     *
     * @return bool
     */
    function isRegisterPage(): bool
    {
        $path = currentPath();
        return strpos($path, '/register') !== false || strpos($path, '/auth/register') !== false;
    }
}

if (!function_exists('isAuthPage')) {
    /**
     * Verifica si la página actual es de autenticación (login o register)
     *
     * @return bool
     */
    function isAuthPage(): bool
    {
        return isLoginPage() || isRegisterPage();
    }
}

if (!function_exists('isActiveMenu')) {
    /**
     * Verifica si un menú está activo
     *
     * @param string $menu_id ID del menú
     * @param string|null $current_page Página actual
     * @return bool
     */
    function isActiveMenu(string $menu_id, ?string $current_page = null): bool
    {
        $current_page = $current_page ?? getCurrentPage();
        return strpos($current_page, $menu_id) !== false;
    }
}

if (!function_exists('hasPermission')) {
    /**
     * Verifica si el usuario tiene un permiso específico
     *
     * @param string $permission Nombre del permiso a verificar
     * @param mixed $user Usuario actual (opcional, por defecto usa sesión)
     * @return bool True si tiene el permiso, false en caso contrario
     */
    function hasPermission(string $permission, $user = null): bool
    {
        // Si no se proporciona usuario, intentar obtenerlo de la sesión
        if ($user === null) {
            $user = Session::getInstance()->user();
        }
        
        // Si no hay usuario, no tiene permisos
        if (!$user) {
            return false;
        }
        
        // Si el usuario es un array (datos de sesión)
        if (is_array($user)) {
            $userRole = $user['role'] ?? $user['rol'] ?? 'guest';
            $userPermissions = $user['permissions'] ?? $user['permisos'] ?? [];
        } 
        // Si el usuario es un objeto
        elseif (is_object($user)) {
            $userRole = $user->role ?? $user->rol ?? 'guest';
            $userPermissions = $user->permissions ?? $user->permisos ?? [];
        } 
        // Si es un string (solo rol)
        else {
            $userRole = $user;
            $userPermissions = [];
        }
        
        // Verificar si es super admin (tiene todos los permisos)
        if (in_array($userRole, ['super_admin', 'admin', 'administrator'])) {
            return true;
        }
        
        // Verificar permisos específicos
        if (is_array($userPermissions)) {
            return in_array($permission, $userPermissions);
        }
        
        // Verificar por rol específico
        $rolePermissions = getRolePermissions($userRole);
        return in_array($permission, $rolePermissions);
    }
}

if (!function_exists('getRolePermissions')) {
    /**
     * Obtiene los permisos asociados a un rol específico
     *
     * @param string $role Nombre del rol
     * @return array Array de permisos del rol
     */
    function getRolePermissions(string $role): array
    {
        $rolePermissions = [
            'guest' => [],
            'user' => [
                'view_profile',
                'edit_profile',
                'view_dashboard'
            ],
            'moderator' => [
                'view_profile',
                'edit_profile',
                'view_dashboard',
                'moderate_content',
                'view_users'
            ],
            'admin' => [
                'view_profile',
                'edit_profile',
                'view_dashboard',
                'moderate_content',
                'view_users',
                'manage_users',
                'manage_content',
                'view_reports',
                'system_settings'
            ],
            'super_admin' => [
                // Super admin tiene todos los permisos
                '*'
            ]
        ];
        
        return $rolePermissions[$role] ?? [];
    }
}

if (!function_exists('can')) {
    /**
     * Verifica si el usuario tiene uno o varios permisos
     *
     * @param string|array $permission Permiso individual o array de permisos
     * @param mixed $user Usuario actual (opcional)
     * @return bool True si tiene al menos un permiso, false en caso contrario
     */
    function can($permission, $user = null): bool
    {
        // Si es un array de permisos, verificar si el usuario tiene AL MENOS UNO
        if (is_array($permission)) {
            foreach ($permission as $perm) {
                if (hasPermission($perm, $user)) {
                    return true;
                }
            }
            return false;
        }
        
        // Si es un string, verificar el permiso individual
        return hasPermission($permission, $user);
    }
}

if (!function_exists('cannot')) {
    /**
     * Verifica si el usuario NO tiene uno o varios permisos
     *
     * @param string|array $permission Permiso individual o array de permisos
     * @param mixed $user Usuario actual (opcional)
     * @return bool True si NO tiene ningún permiso, false si tiene al menos uno
     */
    function cannot($permission, $user = null): bool
    {
        return !can($permission, $user);
    }
}