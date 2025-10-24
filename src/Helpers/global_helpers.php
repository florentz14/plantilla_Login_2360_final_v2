<?php

declare(strict_types=1);

// No namespace for global functions

/**
 * Global Helpers Collection
 * 
 * Este archivo contiene todas las funciones de ayuda globales de la aplicación
 * consolidadas y organizadas para evitar conflictos y duplicaciones.
 * 
 * @version 3.0.0
 * @author Florentino Baez
 * @license MIT
 */

// ============================================================================
// ENVIRONMENT & CONFIGURATION HELPERS
// ============================================================================

if (!function_exists('env')) {
    /**
     * Obtiene una variable de entorno o un valor por defecto
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function env(string $key, $default = null)
    {
        static $env = null;

        if ($env === null) {
            $envPath = dirname(__DIR__, 2) . '/.env';

            if (file_exists($envPath)) {
                $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

                foreach ($lines as $line) {
                    if (strpos(trim($line), '#') === 0) {
                        continue;
                    }

                    if (strpos($line, '=') !== false) {
                        list($name, $value) = array_map('trim', explode('=', $line, 2));
                        $env[$name] = trim($value, '"\'');
                    }
                }
            }
        }

        $value = $env[$key] ?? $default;
        
        // Resolver variables de entorno anidadas
        if (is_string($value) && strpos($value, '${') !== false) {
            $value = preg_replace_callback('/\$\{([^}]+)\}/', function($matches) use ($env) {
                return $env[$matches[1]] ?? $matches[0];
            }, $value);
        }
        
        // Convertir valores especiales
        if (is_string($value)) {
            switch (strtolower($value)) {
                case 'true':
                case '(true)':
                    return true;
                case 'false':
                case '(false)':
                    return false;
                case 'empty':
                case '(empty)':
                    return '';
                case 'null':
                case '(null)':
                    return null;
            }
        }

        return $value;
    }
}

if (!function_exists('base_url')) {
    /**
     * Get the base URL of the application
     * 
     * @param string $path Optional path to append to the base URL
     * @return string Full URL
     */
    function base_url(string $path = ''): string
    {
        // Si BASE_URL está definida, usarla
        if (defined('BASE_URL')) {
            $baseUrl = rtrim(BASE_URL, '/');
            $path = ltrim($path, '/');
            return $baseUrl . ($path ? "/$path" : '');
        }

        // Get the protocol (http or https)
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)) ? "https://" : "http://";

        // Get the server name
        $serverName = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';

        // Get the base path (if the application is in a subdirectory)
        $basePath = '';
        if (isset($_SERVER['SCRIPT_NAME'])) {
            $basePath = str_replace('public', '', dirname($_SERVER['SCRIPT_NAME']));
            $basePath = rtrim($basePath, '/');
        }

        // Clean up the path
        $path = ltrim($path, '/');

        return $protocol . $serverName . $basePath . ($path ? "/$path" : '');
    }
}

if (!function_exists('path')) {
    /**
     * Genera una ruta de sistema de archivos completa
     *
     * @param string $path Ruta relativa
     * @return string Ruta completa del sistema de archivos
     */
    function path(string $path = ''): string
    {
        return rtrim(BASE_PATH, '/') . '/' . ltrim($path, '/');
    }
}

// ============================================================================
// URL & ROUTING HELPERS
// ============================================================================

if (!function_exists('url')) {
    /**
     * Genera una URL completa
     *
     * @param string $path Ruta
     * @param array $parameters Parámetros de query string
     * @return string URL completa
     */
    function url(string $path = '', array $parameters = []): string
    {
        $u = base_url($path);
        if ($parameters) {
            $u .= (str_contains($u, '?') ? '&' : '?') . http_build_query($parameters);
        }
        return $u;
    }
}

if (!function_exists('asset')) {
    /**
     * Genera URL de asset con cache busting
     * 
     * @param string $path Ruta relativa al directorio public/
     * @param bool $withVersion Si se debe agregar parámetro de versión para cache busting
     * @return string URL completa al recurso
     */
    function asset(string $path = '', bool $withVersion = true): string
    {
        // Normalizar la ruta
        $path = ltrim($path, '/');
        
        // Si la ruta ya comienza con public/, la quitamos para mantener consistencia
        if (str_starts_with($path, 'public/')) {
            $path = substr($path, 7);
        }
        
        // Verificar si el archivo existe en la ruta especificada
        $publicPath = rtrim(BASE_PATH, '/') . '/public/' . $path;
        $fileExists = file_exists($publicPath) && is_file($publicPath);
        
        // Si el archivo no existe, intentar buscar en la ruta relativa a public/
        if (!$fileExists) {
            // Primero intentar la ruta exacta
            $publicPath = rtrim(BASE_PATH, '/') . '/public/' . $path;
            $fileExists = file_exists($publicPath) && is_file($publicPath);
            
            // Si no existe, intentar en dist/
            if (!$fileExists && !str_starts_with($path, 'dist/')) {
                $publicPath = rtrim(BASE_PATH, '/') . '/public/dist/' . $path;
                $fileExists = file_exists($publicPath) && is_file($publicPath);
                if ($fileExists) {
                    $path = 'dist/' . $path;
                }
            }
            
            // Si aún no existe, intentar en assets/
            if (!$fileExists && !str_starts_with($path, 'assets/')) {
                $publicPath = rtrim(BASE_PATH, '/') . '/public/assets/' . $path;
                $fileExists = file_exists($publicPath) && is_file($publicPath);
                if ($fileExists) {
                    $path = 'assets/' . $path;
                }
            }
        }
        
        // Generar la URL base
        $url = base_url($path);
        
        // Si no se requiere versión, retornar la URL directamente
        if (!$withVersion) {
            return $url;
        }
        
        $isDev = defined('APP_ENV') && APP_ENV === 'development';
        
        // En desarrollo o si el archivo no existe, forzar actualización de caché
        if ($isDev || !$fileExists) {
            $version = (string) round(microtime(true) * 1000);
            return $url . (str_contains($url, '?') ? '&' : '?') . 'v=' . $version;
        }
        
        // En producción, usar el timestamp de modificación del archivo
        $version = (string) @filemtime($publicPath);
        $sep = (str_contains($url, '?') ? '&' : '?');
        return $url . $sep . 'v=' . $version;
    }
}

if (!function_exists('route')) {
    /**
     * Genera URL de una ruta nombrada
     *
     * @param string $name Nombre de la ruta
     * @param array $params Parámetros
     * @return string URL de la ruta
     */
    function route(string $name, array $params = []): string
    {
        global $router;
        if (isset($router) && method_exists($router, 'route')) {
            try {
                return $router->route($name, $params);
            } catch (\Throwable $e) {
                // Fallback to URL generation
            }
        }
        return url($name, $params);
    }
}


// ============================================================================
// SESSION & AUTHENTICATION HELPERS
// ============================================================================

if (!function_exists('session')) {
    /**
     * Obtiene o establece un valor de sesión
     *
     * @param string|null $key Clave de sesión (null para obtener toda la sesión)
     * @param mixed $value Valor a establecer (opcional)
     * @return mixed
     */
    function session(?string $key = null, $value = null)
    {
        $session = \App\Http\Core\Session::getInstance();
        
        if ($key === null) {
            return $session->all();
        }
        
        if ($value !== null) {
            $session->set($key, $value);
            return $value;
        }
        
        return $session->get($key);
    }
}

if (!function_exists('csrf_token')) {
    /**
     * Obtiene el token CSRF actual
     *
     * @return string Token CSRF
     */
    function csrf_token(): string
    {
        $session = \App\Http\Core\Session::getInstance();
        return $session->csrfToken();
    }
}

if (!function_exists('csrf_field')) {
    /**
     * Genera un campo hidden con el token CSRF
     *
     * @return string HTML del campo hidden
     */
    function csrf_field(): string
    {
        $session = \App\Http\Core\Session::getInstance();
        return $session->csrfField();
    }
}

if (!function_exists('old')) {
    /**
     * Obtiene un valor anterior de un formulario
     *
     * @param string $key Clave del campo
     * @param mixed $default Valor por defecto
     * @return mixed
     */
    function old(string $key, $default = null)
    {
        $session = \App\Http\Core\Session::getInstance();
        return $session->getFlash('old_input.' . $key, $default);
    }
}

if (!function_exists('error')) {
    /**
     * Obtiene el primer error de validación para un campo
     *
     * @param string $key Clave del campo
     * @return string|null
     */
    function error(string $key): ?string
    {
        $session = \App\Http\Core\Session::getInstance();
        $errors = $session->get(\App\Http\Core\Session::VALIDATION_ERRORS_KEY, []);
        return $errors[$key][0] ?? null;
    }
}

if (!function_exists('hasError')) {
    /**
     * Verifica si un campo tiene errores de validación
     *
     * @param string $key Clave del campo
     * @return bool
     */
    function hasError(string $key): bool
    {
        $session = \App\Http\Core\Session::getInstance();
        $errors = $session->get(\App\Http\Core\Session::VALIDATION_ERRORS_KEY, []);
        return isset($errors[$key]);
    }
}

// ============================================================================
// FLASH MESSAGES HELPERS
// ============================================================================

if (!function_exists('flash')) {
    /**
     * Obtiene o establece un mensaje flash
     *
     * @param string $key Clave del mensaje
     * @param mixed $value Valor del mensaje (opcional)
     * @return mixed
     */
    function flash(string $key, $value = null)
    {
        $session = \App\Http\Core\Session::getInstance();
        
        if ($value !== null) {
            $session->setFlash($key, $value);
            return $value;
        }
        
        return $session->getFlash($key);
    }
}

if (!function_exists('success')) {
    /**
     * Establece un mensaje de éxito
     *
     * @param string $message Mensaje
     * @return void
     */
    function success(string $message): void
    {
        flash('success', $message);
    }
}

if (!function_exists('error_message')) {
    /**
     * Establece un mensaje de error
     *
     * @param string $message Mensaje
     * @return void
     */
    function error_message(string $message): void
    {
        flash('error', $message);
    }
}

if (!function_exists('warning')) {
    /**
     * Establece un mensaje de advertencia
     *
     * @param string $message Mensaje
     * @return void
     */
    function warning(string $message): void
    {
        flash('warning', $message);
    }
}

if (!function_exists('info')) {
    /**
     * Establece un mensaje informativo
     *
     * @param string $message Mensaje
     * @return void
     */
    function info(string $message): void
    {
        flash('info', $message);
    }
}

// ============================================================================
// HTML & SECURITY HELPERS
// ============================================================================

if (!function_exists('e')) {
    /**
     * Escapa HTML de forma segura
     *
     * @param mixed $value Valor a escapar
     * @param int $flags Flags para htmlspecialchars
     * @return string Valor escapado
     */
    function e($value, int $flags = ENT_QUOTES | ENT_HTML5): string
    {
        if (is_array($value)) {
            return array_map(fn($v) => is_string($v) ? htmlspecialchars($v, $flags, 'UTF-8') : $v, $value);
        }
        return htmlspecialchars((string)$value, $flags, 'UTF-8');
    }
}

if (!function_exists('attr')) {
    /**
     * Escapa un valor para usar como atributo HTML
     *
     * @param mixed $value Valor a escapar
     * @return string Valor escapado para atributo
     */
    function attr($value): string
    {
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }
        if (is_scalar($value) || (is_object($value) && method_exists($value, '__toString'))) {
            return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
        }
        return '';
    }
}

// ============================================================================
// FORM HELPERS
// ============================================================================

if (!function_exists('method_field')) {
    /**
     * Genera un campo hidden para métodos HTTP
     *
     * @param string $method Método HTTP
     * @return string HTML del campo hidden
     */
    function method_field(string $method): string
    {
        return sprintf(
            '<input type="hidden" name="_method" value="%s">',
            e(strtoupper($method))
        );
    }
}

// ============================================================================
// UTILITY HELPERS
// ============================================================================

if (!function_exists('formatFileSize')) {
    /**
     * Formatea el tamaño de un archivo
     *
     * @param int $bytes Tamaño en bytes
     * @param int $precision Precisión decimal
     * @return string Tamaño formateado
     */
    function formatFileSize(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}


// ============================================================================
// THEME HELPERS
// ============================================================================

if (!function_exists('getCurrentTheme')) {
    /**
     * Obtiene la configuración del tema actual
     *
     * @return array Configuración del tema
     */
    function getCurrentTheme(): array
    {
        $themeConfig = config('theme', []);
        $activeTheme = $themeConfig['active_theme'] ?? 'blue';
        $themes = $themeConfig['themes'] ?? [];
        
        return $themes[$activeTheme] ?? [
            'name' => 'Ocean Blue',
            'primary_color' => '#3b82f6',
            'secondary_color' => '#6b7280',
            'success_color' => '#10b981',
            'warning_color' => '#f59e0b',
            'danger_color' => '#ef4444',
            'info_color' => '#06b6d4',
            'light_color' => '#f8fafc',
            'dark_color' => '#1e293b',
            'background_color' => '#ffffff',
            'surface_color' => '#f1f5f9',
            'text_primary' => '#0f172a',
            'text_secondary' => '#64748b',
            'border_color' => '#e2e8f0'
        ];
    }
}

if (!function_exists('config')) {
    /**
     * Obtiene un valor de configuración
     *
     * @param string $key Clave de configuración
     * @param mixed $default Valor por defecto
     * @return mixed
     */
    function config(string $key, $default = null)
    {
        static $config = null;
        
        if ($config === null) {
            $configPath = dirname(__DIR__, 2) . '/config/app.php';
            if (file_exists($configPath)) {
                $config = require $configPath;
            } else {
                $config = [];
            }
        }
        
        $keys = explode('.', $key);
        $value = $config;
        
        foreach ($keys as $nestedKey) {
            if (is_array($value) && array_key_exists($nestedKey, $value)) {
                $value = $value[$nestedKey];
            } else {
                return $default;
            }
        }
        
        return $value;
    }
}

// ============================================================================
// LEGACY COMPATIBILITY HELPERS
// ============================================================================

if (!function_exists('plates')) {
    /**
     * Obtiene la instancia de Plates
     *
     * @return \League\Plates\Engine
     */
    function plates(): \League\Plates\Engine
    {
        global $plates;

        if (!isset($plates)) {
            throw new \RuntimeException('Plates engine not initialized');
        }

        return $plates;
    }
}

if (!function_exists('content')) {
    /**
     * Función helper para contenido de secciones (compatible con el sistema anterior)
     *
     * @param string $content Contenido a mostrar
     * @return string
     */
    function content(string $content = ''): string
    {
        return $content;
    }
}

if (!function_exists('renderSection')) {
    /**
     * Función helper para renderizar secciones (compatible con el sistema anterior)
     *
     * @param string $section Nombre de la sección
     * @return string
     */
    function renderSection(string $section): string
    {
        return '';
    }
}

if (!function_exists('render_css')) {
    /**
     * Función helper para renderizar CSS (compatible con el sistema anterior)
     *
     * @return string
     */
    function render_css(): string
    {
        return '';
    }
}

if (!function_exists('render_js')) {
    /**
     * Función helper para renderizar JS (compatible con el sistema anterior)
     *
     * @param string $position Posición del script
     * @return string
     */
    function render_js(string $position = 'body'): string
    {
        return '';
    }
}

// ============================================================================
// ADDITIONAL ENVIRONMENT HELPERS
// ============================================================================

if (!function_exists('env_bool')) {
    /**
     * Obtiene una variable de entorno como booleano
     * 
     * @param string $key Clave de la variable de entorno
     * @param bool $default Valor por defecto
     * @return bool Valor booleano
     */
    function env_bool(string $key, bool $default = false): bool {
        $value = env($key, $default);
        
        if (is_bool($value)) {
            return $value;
        }
        
        if (is_string($value)) {
            $value = strtolower(trim($value));
            return in_array($value, ['true', '1', 'yes', 'on', 'enabled']);
        }
        
        return (bool) $value;
    }
}

if (!function_exists('env_int')) {
    /**
     * Obtiene una variable de entorno como entero
     * 
     * @param string $key Clave de la variable de entorno
     * @param int $default Valor por defecto
     * @return int Valor entero
     */
    function env_int(string $key, int $default = 0): int {
        $value = env($key, $default);
        
        if (is_int($value)) {
            return $value;
        }
        
        if (is_string($value) && is_numeric($value)) {
            return (int) $value;
        }
        
        return $default;
    }
}

if (!function_exists('env_float')) {
    /**
     * Obtiene una variable de entorno como flotante
     * 
     * @param string $key Clave de la variable de entorno
     * @param float $default Valor por defecto
     * @return float Valor flotante
     */
    function env_float(string $key, float $default = 0.0): float {
        $value = env($key, $default);
        
        if (is_float($value)) {
            return $value;
        }
        
        if (is_string($value) && is_numeric($value)) {
            return (float) $value;
        }
        
        return $default;
    }
}

if (!function_exists('env_array')) {
    /**
     * Obtiene una variable de entorno como array
     * 
     * @param string $key Clave de la variable de entorno
     * @param array $default Valor por defecto
     * @param string $separator Separador para dividir la cadena
     * @return array Valor array
     */
    function env_array(string $key, array $default = [], string $separator = ','): array {
        $value = env($key, '');
        
        if (is_array($value)) {
            return $value;
        }
        
        if (is_string($value) && !empty($value)) {
            return array_map('trim', explode($separator, $value));
        }
        
        return $default;
    }
}

if (!function_exists('env_required')) {
    /**
     * Obtiene una variable de entorno requerida (lanza excepción si no existe)
     * 
     * @param string $key Clave de la variable de entorno
     * @return mixed Valor de la variable de entorno
     * @throws RuntimeException Si la variable no existe
     */
    function env_required(string $key) {
        $value = env($key);
        
        if ($value === null || $value === '') {
            throw new RuntimeException("Environment variable '{$key}' is required but not set.");
        }
        
        return $value;
    }
}

if (!function_exists('env_exists')) {
    /**
     * Verifica si una variable de entorno existe
     * 
     * @param string $key Clave de la variable de entorno
     * @return bool True si existe, false si no
     */
    function env_exists(string $key): bool {
        return env($key) !== null;
    }
}

if (!function_exists('env_all')) {
    /**
     * Obtiene todas las variables de entorno
     * 
     * @return array Array con todas las variables de entorno
     */
    function env_all(): array {
        static $env = null;
        
        if ($env === null) {
            $env = [];
            $envFile = dirname(__DIR__, 2) . '/.env';
            if (file_exists($envFile)) {
                $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                foreach ($lines as $line) {
                    if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
                        list($key, $value) = explode('=', $line, 2);
                        $env[trim($key)] = trim($value, '"\'');
                    }
                }
            }
        }
        
        return $env;
    }
}

if (!function_exists('env_has')) {
    /**
     * Verifica si una variable de entorno tiene un valor específico
     * 
     * @param string $key Clave de la variable de entorno
     * @param mixed $value Valor a comparar
     * @return bool True si el valor coincide, false si no
     */
    function env_has(string $key, $value): bool {
        return env($key) === $value;
    }
}

if (!function_exists('env_is_production')) {
    /**
     * Verifica si la aplicación está en modo producción
     * 
     * @return bool True si está en producción, false si no
     */
    function env_is_production(): bool {
        return env('APP_ENV') === 'production';
    }
}

if (!function_exists('env_is_development')) {
    /**
     * Verifica si la aplicación está en modo desarrollo
     * 
     * @return bool True si está en desarrollo, false si no
     */
    function env_is_development(): bool {
        return env('APP_ENV') === 'development' || env('APP_ENV') === 'local';
    }
}

if (!function_exists('env_is_testing')) {
    /**
     * Verifica si la aplicación está en modo testing
     * 
     * @return bool True si está en testing, false si no
     */
    function env_is_testing(): bool {
        return env('APP_ENV') === 'testing';
    }
}

if (!function_exists('env_is_debug')) {
    /**
     * Verifica si el modo debug está habilitado
     * 
     * @return bool True si debug está habilitado, false si no
     */
    function env_is_debug(): bool {
        return env_bool('APP_DEBUG', false);
    }
}

// ============================================================================
// ADDITIONAL PATH HELPERS
// ============================================================================

if (!function_exists('base_path')) {
    /**
     * Obtiene la ruta base de la aplicación.
     *
     * @param  string  $path
     * @return string
     */
    function base_path($path = '')
    {
        return dirname(__DIR__, 2) . ($path ? DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR) : '');
    }
}

if (!function_exists('storage_path')) {
    /**
     * Obtiene la ruta al directorio de almacenamiento.
     *
     * @param  string  $path
     * @return string
     */
    function storage_path($path = '')
    {
        return base_path('storage' . ($path ? DIRECTORY_SEPARATOR . $path : $path));
    }
}

if (!function_exists('resource_path')) {
    /**
     * Obtiene la ruta al directorio de recursos.
     *
     * @param  string  $path
     * @return string
     */
    function resource_path($path = '')
    {
        return base_path('resources' . ($path ? DIRECTORY_SEPARATOR . $path : $path));
    }
}

if (!function_exists('public_path')) {
    /**
     * Obtiene la ruta al directorio público.
     *
     * @param  string  $path
     * @return string
     */
    function public_path($path = '')
    {
        return base_path('public' . ($path ? DIRECTORY_SEPARATOR . $path : $path));
    }
}

if (!function_exists('config_path')) {
    /**
     * Obtiene la ruta al directorio de configuración.
     *
     * @param  string  $path
     * @return string
     */
    function config_path($path = '')
    {
        return base_path('config' . ($path ? DIRECTORY_SEPARATOR . $path : $path));
    }
}

// ============================================================================
// VIEW HELPERS
// ============================================================================

if (!function_exists('view')) {
    /**
     * Renderiza una vista usando la instancia de View del contenedor
     *
     * @param string $view
     * @param array $data
     * @return string
     */
    function view(string $view, array $data = []): string
    {
        // Obtener el contenedor global
        $container = $GLOBALS['container'] ?? null;
        
        if (!$container) {
            throw new Exception("Container not available");
        }
        
        // Intentar obtener la instancia de View del contenedor
        if ($container->has('view')) {
            $viewInstance = $container->get('view');
            return $viewInstance->render($view, $data);
        }
        
        if ($container->has(\App\Http\Core\View::class)) {
            $viewInstance = $container->get(\App\Http\Core\View::class);
            return $viewInstance->render($view, $data);
        }
        
        throw new Exception("View system not available");
    }
}

if (!function_exists('layout')) {
    /**
     * Establece el layout para la vista actual
     *
     * @param string $template
     * @param array $data
     * @return void
     */
    function layout(string $template, array $data = []): void
    {
        global $container;
        
        if (!$container) {
            throw new Exception("Container not available");
        }
        
        $view = $container->get('view');
        $view->setLayout($template, $data);
    }
}

if (!function_exists('start')) {
    /**
     * Inicia una sección de contenido
     *
     * @param string $section
     * @return void
     */
    function start(string $section): void
    {
        global $container;
        
        if (!$container) {
            throw new Exception("Container not available");
        }
        
        $view = $container->get('view');
        $view->startSection($section);
    }
}

if (!function_exists('endSection')) {
    /**
     * Termina una sección de contenido
     *
     * @param string|null $section
     * @return void
     */
    function endSection(string $section = null): void
    {
        global $container;
        
        if (!$container) {
            throw new Exception("Container not available");
        }
        
        $view = $container->get('view');
        $view->endSection();
    }
}

if (!function_exists('validator')) {
    /**
     * Crea una instancia de validador usando el sistema del Controller
     *
     * @param array $data
     * @param array $rules
     * @param array $messages
     * @return \App\Http\Support\Validator
     */
    function validator(array $data, array $rules, array $messages = []): \App\Http\Support\Validator
    {
        return new \App\Http\Support\Validator($data, $rules, $messages);
    }
}
