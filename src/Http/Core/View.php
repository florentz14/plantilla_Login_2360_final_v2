<?php

declare(strict_types=1);

namespace App\Http\Core;

use League\Plates\Engine;
use App\Http\Core\Container;
use App\Http\Core\Session;

/**
 * Enhanced View Class - Optimized for Enhanced Session
 * 
 * Esta clase proporciona una interfaz limpia y organizada para el motor de vistas Plates,
 * incluyendo funcionalidades adicionales como layouts automáticos, secciones, y helpers.
 * Completamente optimizada para trabajar con la nueva clase Session mejorada.
 *
 * @version 4.0.0
 * @author Florentino Baez
 * @license MIT
 */
class View
{
    private array $sharedData = [];
    private Engine $plates;
    private array $config;
    private Session $session;
    private ?Container $container = null;

    /** Secciones (para layouts) */
    private static array $sections = [];
    private static string $currentSection = '';
    
    /** Layout actual */
    private ?string $currentLayout = null;
    private array $layoutData = [];

    /**
     * Constructor
     */
    public function __construct(Engine $plates, Session $session, ?Container $container = null)
    {
        $this->plates    = $plates;
        $this->session   = $session;
        $this->container = $container;

        // Config básica
        $this->config = [
            'debug'          => filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'cache'          => filter_var($_ENV['VIEW_CACHE'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'path'           => dirname(__DIR__, 3) . '/src/views',
            'file_extension' => 'php',
            'app_url'        => rtrim((string)($_ENV['APP_URL'] ?? 'http://localhost:8000'), '/'),
        ];

        $this->validateConfig();
        $this->initializeCsrfToken();
        $this->registerFunctions();
    }

    // =========================================================================
    // API pública
    // =========================================================================

    /**
     * Comparte datos con todas las vistas
     */
    public function share(array $data): void
    {
        $this->sharedData = array_merge($this->sharedData, $data);
    }

    /**
     * Alias de compatibilidad
     */
    public function render(string $view, array $data = [], ?string $layout = null): string
    {
        return $this->renderView($view, $data, $layout);
    }

    /**
     * Enhanced view rendering with optimized Session integration
     */
    public function renderView(string $view, array $data = [], ?string $layout = null): string
    {
        try {
            // Usar la instancia de sesión del contenedor si está disponible
            $session = $this->container ? $this->container->get('session') : Session::getInstance();
            
            // Datos por defecto disponibles en todas las vistas - Optimizados para nueva Session API
            $defaultData = [
                'view'   => $view,
                'app'    => [
                    'name'  => $_ENV['APP_NAME'] ?? 'My Application',
                    'env'   => $_ENV['APP_ENV']  ?? 'production',
                    'debug' => filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'url'   => $this->config['app_url'],
                ],
                'auth' => [
                    'check' => fn() => $session->isLoggedIn(),
                    'user'  => fn() => $session->user(),
                    'id'    => fn() => $session->user('id'),
                    'role'  => fn() => $session->user('role'),
                ],
                'session' => [
                    'get'   => fn($key, $default = null) => $session->get($key, $default),
                    'has'   => fn($key) => $session->has($key),
                    'flash' => [
                        'success' => $session->getFlash('success'),
                        'error'   => $session->getFlash('error'),
                        'info'    => $session->getFlash('info'),
                        'warning' => $session->getFlash('warning'),
                    ],
                    'old'    => $session->get(Session::OLD_INPUT_KEY, []),
                    'errors' => $session->get(Session::VALIDATION_ERRORS_KEY, []),
                    'stats'  => $session->getStats(),
                ],
                'url' => [
                    'current'  => $_SERVER['REQUEST_URI'] ?? '/',
                    'previous' => $_SERVER['HTTP_REFERER'] ?? null,
                ],
                'csrf_token' => $session->csrfToken(),
                'csrf_field' => $session->csrfField(),
            ];

            // Fusión: controlador > compartidos > defaults
            $merged = array_merge($defaultData, $this->sharedData, $data);

            // Si la vista especifica su propio layout, renderizar directamente
            if ($this->currentLayout) {
                // Fusionar datos del layout
                $layoutData = array_merge($merged, $this->layoutData);
                
                // Renderizar la vista con su layout especificado
                $content = $this->plates->render($view, $layoutData);
                
                // Limpiar el layout actual
                $this->currentLayout = null;
                $this->layoutData = [];
                
                return $content;
            }
            
            // Si se especifica un layout desde el controlador
            if ($layout) {
                // Renderizar la vista para capturar el contenido
                $viewContent = $this->plates->render($view, $merged);
                
                // Fusionar datos del layout
                $layoutData = array_merge($merged, $this->layoutData, ['content' => $viewContent]);
                
                // Renderizar el layout
                $content = $this->plates->render($layout, $layoutData);
                
                return $content;
            }
            
            // Si no hay layout especificado, renderizar solo la vista
            return $this->plates->render($view, $merged);
        } catch (\Throwable $e) {
            error_log(sprintf('Error al renderizar la vista %s: %s', $view, $e->getMessage()));

            if ($this->config['debug']) {
                throw $e; // deja que el dev vea el stack
            }

            // Vista de error amable
            try {
                return $this->plates->render('errors/500', [
                    'message' => 'Error al cargar la vista solicitada.',
                    'error'   => $e->getMessage(),
                ]);
            } catch (\Throwable) {
                return 'Error al cargar la página. Por favor, intente nuevamente más tarde.';
            }
        }
    }

    // =========================================================================
    // Setup / helpers
    // =========================================================================

    private function validateConfig(): void
    {
        if (!is_dir($this->config['path'])) {
            throw new \RuntimeException(sprintf('El directorio de vistas no existe: %s', $this->config['path']));
        }
    }

    /**
     * Enhanced CSRF token initialization using new Session API
     */
    private function initializeCsrfToken(): void
    {
        $session = Session::getInstance();
        
        // La clase Session ya maneja la generación de CSRF token
        // Solo necesitamos obtenerlo y compartirlo
        $this->share([
            'csrf_token' => $session->csrfToken(),
            'csrf_field' => $session->csrfField()
        ]);
    }

    /**
     * Registro de funciones/ayudas en Plates (sin duplicados)
     */
    private function registerFunctions(): void
    {
        // ----------------- URL/Assets -----------------
        $baseUrl = $this->config['app_url'];

        if (method_exists($this->plates, 'registerFunction')) {
            // Usar las funciones globales de helpers
            $this->plates->registerFunction('url', 'url');
            $this->plates->registerFunction('route', 'route');

            $this->plates->registerFunction('asset', function (string $path) use ($baseUrl) {
                $path = ltrim($path, '/');
                if (strpos($path, 'assets/') !== 0) {
                    $path = 'assets/' . $path;
                }
                $ver = $_ENV['ASSET_VERSION'] ?? '1.0.0';
                return $baseUrl . '/' . $path . '?v=' . $ver;
            });

            // ----------------- Auth -----------------
            $this->plates->registerFunction('isAuthenticated', function(): bool {
                $session = $this->container ? $this->container->get('session') : Session::getInstance();
                return $session->isLoggedIn();
            });
            $this->plates->registerFunction('user', function() {
                $session = $this->container ? $this->container->get('session') : Session::getInstance();
                return $session->user();
            });
            $this->plates->registerFunction('userId', function() {
                $session = $this->container ? $this->container->get('session') : Session::getInstance();
                return $session->user('id');
            });
            $this->plates->registerFunction('userRole', function() {
                $session = $this->container ? $this->container->get('session') : Session::getInstance();
                return $session->user('role');
            });

            // ----------------- CSRF -----------------
            $this->plates->registerFunction('csrf_token', function(): string {
                $session = $this->container ? $this->container->get('session') : Session::getInstance();
                return $session->csrfToken();
            });
            $this->plates->registerFunction('csrf_field', function(): string {
                $session = $this->container ? $this->container->get('session') : Session::getInstance();
                return $session->csrfField();
            });

            // ----------------- Formularios/Session -----------------
            $this->plates->registerFunction('method', fn(string $m): string =>
                sprintf('<input type="hidden" name="_method" value="%s">', htmlspecialchars(strtoupper($m), ENT_QUOTES, 'UTF-8'))
            );
            $this->plates->registerFunction('old', fn(string $key, $default = null) =>
                Session::getInstance()->get(Session::OLD_INPUT_KEY . '.' . $key, $default)
            );
            $this->plates->registerFunction('error', fn(string $key): ?string =>
                Session::getInstance()->get(Session::VALIDATION_ERRORS_KEY . '.' . $key)
            );
            $this->plates->registerFunction('hasError', fn(string $key): bool =>
                Session::getInstance()->has(Session::VALIDATION_ERRORS_KEY . '.' . $key)
            );
            $this->plates->registerFunction('session', function (?string $key = null, $default = null) {
                $s = Session::getInstance();
                return $key === null ? $s->all() : $s->get($key, $default);
            });
            $this->plates->registerFunction('has', fn(string $key): bool => Session::getInstance()->has($key));
            $this->plates->registerFunction('flash', function () {
                $session = Session::getInstance();
                $messages = [];
                
                // Obtener mensajes flash usando la nueva API
                $types = ['success', 'error', 'info', 'warning'];
                foreach ($types as $type) {
                    $message = $session->getFlash($type);
                    if ($message) {
                        $messages[] = ['type' => $type, 'message' => $message];
                    }
                }
                
                return $messages;
            });
            
            // ----------------- Enhanced Session Helpers -----------------
            $this->plates->registerFunction('sessionStats', fn() => Session::getInstance()->getStats());
            $this->plates->registerFunction('sessionId', fn() => Session::getInstance()->getId());
            $this->plates->registerFunction('sessionStarted', fn() => Session::getInstance()->isStarted());
            $this->plates->registerFunction('sessionValid', fn() => Session::getInstance()->isValid());
            
            // ----------------- Flash Message Helpers -----------------
            $this->plates->registerFunction('hasFlash', fn(string $key): bool => Session::getInstance()->hasFlash($key));
            $this->plates->registerFunction('getFlash', fn(string $key, $default = null) => Session::getInstance()->getFlash($key, $default));
            $this->plates->registerFunction('getAllFlash', fn() => Session::getInstance()->getAllFlash());
            $this->plates->registerFunction('session_instance', fn() => Session::getInstance());
            
            // ----------------- Permission Helpers -----------------
            $this->plates->registerFunction('hasPermission', function (string $permission, $user = null): bool {
                if ($user === null) {
                    $user = Session::getInstance()->user();
                }
                if (!$user) {
                    return false;
                }
                if (is_array($user)) {
                    $userRole = $user['role'] ?? $user['rol'] ?? 'guest';
                    $userPermissions = $user['permissions'] ?? $user['permisos'] ?? [];
                } elseif (is_object($user)) {
                    $userRole = $user->role ?? $user->rol ?? 'guest';
                    $userPermissions = $user->permissions ?? $user->permisos ?? [];
                } else {
                    $userRole = $user;
                    $userPermissions = [];
                }
                if (in_array($userRole, ['super_admin', 'admin', 'administrator'])) {
                    return true;
                }
                if (is_array($userPermissions)) {
                    return in_array($permission, $userPermissions);
                }
                
                // Si no hay permisos específicos, el usuario no tiene el permiso
                return false;
            });
            
            $this->plates->registerFunction('can', function ($permission, $user = null): bool {
                if (is_array($permission)) {
                    foreach ($permission as $perm) {
                        if ($this->plates->getFunction('hasPermission')($perm, $user)) {
                            return true;
                        }
                    }
                    return false;
                }
                return $this->plates->getFunction('hasPermission')($permission, $user);
            });
            
            $this->plates->registerFunction('cannot', function ($permission, $user = null): bool {
                return !$this->plates->getFunction('can')($permission, $user);
            });
            
            // ----------------- Role Helpers -----------------
            $this->plates->registerFunction('hasRole', function ($role, $user = null): bool {
                if ($user === null) {
                    $user = Session::getInstance()->user();
                }
                if (!$user) {
                    return false;
                }
                if (is_array($user)) {
                    $userRoles = $user['roles'] ?? [$user['role'] ?? 'guest'];
                } elseif (is_object($user)) {
                    $userRoles = $user->roles ?? [$user->role ?? 'guest'];
                } else {
                    $userRoles = [$user];
                }
                
                // Si es un array de roles, verificar si el usuario tiene alguno
                if (is_array($role)) {
                    foreach ($role as $r) {
                        if (in_array($r, $userRoles)) {
                            return true;
                        }
                    }
                    return false;
                }
                
                // Si es un rol individual
                return in_array($role, $userRoles);
            });
            
            $this->plates->registerFunction('hasRoles', function (array $roles, $user = null): bool {
                if ($user === null) {
                    $user = Session::getInstance()->user();
                }
                if (!$user) {
                    return false;
                }
                if (is_array($user)) {
                    $userRoles = $user['roles'] ?? [$user['role'] ?? 'guest'];
                } elseif (is_object($user)) {
                    $userRoles = $user->roles ?? [$user->role ?? 'guest'];
                } else {
                    $userRoles = [$user];
                }
                
                // Verificar si el usuario tiene TODOS los roles especificados
                foreach ($roles as $role) {
                    if (!in_array($role, $userRoles)) {
                        return false;
                    }
                }
                return true;
            });
            
            $this->plates->registerFunction('hasAnyRole', function (array $roles, $user = null): bool {
                if ($user === null) {
                    $user = Session::getInstance()->user();
                }
                if (!$user) {
                    return false;
                }
                if (is_array($user)) {
                    $userRoles = $user['roles'] ?? [$user['role'] ?? 'guest'];
                } elseif (is_object($user)) {
                    $userRoles = $user->roles ?? [$user->role ?? 'guest'];
                } else {
                    $userRoles = [$user];
                }
                
                // Verificar si el usuario tiene AL MENOS UNO de los roles especificados
                foreach ($roles as $role) {
                    if (in_array($role, $userRoles)) {
                        return true;
                    }
                }
                return false;
            });

            // ----------------- Utilidades -----------------
            $this->plates->registerFunction('e', fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'));
            $this->plates->registerFunction('currentPath', function (): string {
                $uri  = $_SERVER['REQUEST_URI'] ?? '';
                $path = (string)parse_url($uri, PHP_URL_PATH);
                return trim($path, '/') ?: 'dashboard';
            });
            $this->plates->registerFunction('isLoginPage', fn(): bool => str_contains((string)parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), 'login'));
            $this->plates->registerFunction('isRegisterPage', fn(): bool => str_contains((string)parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), 'register'));
            $this->plates->registerFunction('isAuthPage', fn(): bool => (bool)preg_match('~/(login|register|auth/)~', (string)parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH)));
            
            // ----------------- Avatar Helper -----------------
            $this->plates->registerFunction('userAvatarUrl', function($user = null) {
                if ($user === null) {
                    $user = Session::getInstance()->user();
                }
                return \App\Helpers\AvatarHelper::getUserAvatarUrl($user);
            });

            // ----------------- Layouts -----------------
            $this->plates->registerFunction('layout', fn(string $template, array $data = []) => $this->setLayout($template, $data));
            
            // ----------------- Secciones -----------------
            $this->plates->registerFunction('section', fn(string $name, string $default = '') => $this->getSection($name, $default));
            $this->plates->registerFunction('hasSection', fn(string $name) => $this->hasSection($name));
            $this->plates->registerFunction('start', fn(string $name) => $this->startSection($name));
            $this->plates->registerFunction('stop', fn() => $this->endSection());
            $this->plates->registerFunction('include', fn(string $tpl, array $data = []) => $this->include($tpl, $data));
        }

        // Registrar instancias en el contenedor (opcional)
        if (class_exists(Container::class)) {
            $container = Container::getInstance();
            $container->instance(Engine::class, $this->plates);
            $container->instance('view', $this->plates);
        }
    }

    // ----------------- Helpers internos -----------------
    // Note: getCsrfToken() method removed - use Session::getInstance()->csrfToken() directly

    // =========================================================================
    // Gestión de secciones (layouts)
    // =========================================================================

    public function startSection(string $name): void
    {
        self::$currentSection = $name;
        ob_start();
    }

    public function endSection(): void
    {
        if (self::$currentSection !== '') {
            self::$sections[self::$currentSection] = ob_get_clean();
            self::$currentSection = '';
        }
    }

    public function getSection(string $name, string $default = ''): string
    {
        return self::$sections[$name] ?? $default;
    }

    public function hasSection(string $name): bool
    {
        return isset(self::$sections[$name]);
    }

    public function include(string $template, array $data = []): string
    {
        return $this->plates->render($template, $data);
    }

    public function getSharedData(): array
    {
        return $this->sharedData;
    }

    public function getPlates(): Engine
    {
        return $this->plates;
    }

    public function exists(string $view): bool
    {
        return $this->plates->exists($view);
    }

    public function addFolder(string $namespace, string $path): void
    {
        if (is_dir($path)) {
            $this->plates->addFolder($namespace, $path);
        }
    }

    public function getConfig(string $key, $default = null)
    {
        return $this->config[$key] ?? $default;
    }

    /**
     * Establece el layout para la vista actual
     */
    public function setLayout(string $template, array $data = []): void
    {
        $this->currentLayout = $template;
        $this->layoutData = $data;
    }
}
