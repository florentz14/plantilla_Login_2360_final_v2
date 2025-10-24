<?php

/**
 * Bootstrap de la aplicación
 * 
 * Este archivo se encarga de inicializar los componentes principales
 * de la aplicación y devolver un contenedor con las dependencias.
 */

declare(strict_types=1);

// Incluir alias para Collection personalizada
require_once __DIR__ . '/../src/Http/Support/CollectionAlias.php';

use App\Http\Core\Config;
use App\Http\Core\Logger;
use App\Http\Core\Session;
use App\Http\Core\View;
use App\Http\Core\Container as AppContainer;
use League\Plates\Engine;

// La sesión ya se inicializó en public/index.php
use Bramus\Router\Router;

// Evitar múltiples inclusiones
if (!defined('APP_BOOTSTRAPPED')) {
    define('APP_BOOTSTRAPPED', true);
    
    // Cargar el autoloader de Composer
    require __DIR__ . '/../vendor/autoload.php';

    // Configurar el autoloader personalizado
    spl_autoload_register(function ($class) {
        // Mapeo de prefijos de namespace a directorios
        $prefixes = [
            'App\\' => __DIR__ . '/../src/',
            // Agrega más prefijos según sea necesario
        ];

        foreach ($prefixes as $prefix => $baseDir) {
            // Verifica si la clase usa el prefijo
            $len = strlen($prefix);
            if (strncmp($prefix, $class, $len) !== 0) {
                continue;
            }

            // Obtiene el nombre de la clase relativo
            $relativeClass = substr($class, $len);

            // Reemplaza los separadores de namespace con separadores de directorio
            $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

            // Si el archivo existe, cárgalo
            if (file_exists($file)) {
                require $file;
                return true;
            }
        }

        return false;
    });

    // Cargar helpers globales
    $globalHelpersFile = __DIR__ . '/../src/Helpers/global_helpers.php';
    if (file_exists($globalHelpersFile)) {
        require_once $globalHelpersFile;
    }
    
    // Cargar helpers personalizados
    $helpersFile = __DIR__ . '/../src/Helpers/app_helpers.php';
    if (file_exists($helpersFile)) {
        require_once $helpersFile;
    }
    
    // Cargar helpers del sidebar
    $sidebarHelpersFile = __DIR__ . '/../src/Helpers/sidebar_helper.php';
    if (file_exists($sidebarHelpersFile)) {
        require_once $sidebarHelpersFile;
    }
    
    // Cargar helpers de controladores
    $controllerHelpersFile = __DIR__ . '/../src/Helpers/controller_helpers.php';
    if (file_exists($controllerHelpersFile)) {
        require_once $controllerHelpersFile;
    }

    // Obtener la instancia del contenedor personalizado (Singleton)
    $container = AppContainer::getInstance();
}

try {
    // Cargar variables de entorno si existe el archivo .env
    $envFile = dirname(__DIR__) . '/.env';
    if (file_exists($envFile)) {
        $dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
        $dotenv->load();
    } else {
        // Configurar variables de entorno por defecto si no existe .env
        $_ENV['APP_NAME'] = $_ENV['APP_NAME'] ?? 'Mi Aplicación';
        $_ENV['APP_ENV'] = $_ENV['APP_ENV'] ?? 'development';
        $_ENV['APP_DEBUG'] = $_ENV['APP_DEBUG'] ?? 'true';
        $_ENV['APP_KEY'] = $_ENV['APP_KEY'] ?? 'base64:your-secret-key-here-change-this-in-production';
        $_ENV['APP_URL'] = $_ENV['APP_URL'] ?? 'http://localhost:8000';
        $_ENV['APP_TIMEZONE'] = $_ENV['APP_TIMEZONE'] ?? 'America/Mexico_City';
        $_ENV['DB_HOST'] = $_ENV['DB_HOST'] ?? '127.0.0.1';
        $_ENV['DB_DATABASE'] = $_ENV['DB_DATABASE'] ?? 'ejercicios_clase20250826';
        $_ENV['DB_USERNAME'] = $_ENV['DB_USERNAME'] ?? 'root';
        $_ENV['DB_PASSWORD'] = $_ENV['DB_PASSWORD'] ?? 'root';
        $_ENV['SESSION_NAME'] = $_ENV['SESSION_NAME'] ?? 'app_session';
        $_ENV['VIEW_CACHE'] = $_ENV['VIEW_CACHE'] ?? 'false';
        $_ENV['ASSET_VERSION'] = $_ENV['ASSET_VERSION'] ?? '1.0.0';
    }

    // Cargar configuración
    $appConfig = require __DIR__ . '/../config/app.php';
    $dbConfig = require __DIR__ . '/../config/database.php';
    $sessionConfig = require __DIR__ . '/../config/session.php';
    $viewConfig = require __DIR__ . '/../config/view.php';

    // Definir constantes de rutas
    define('BASE_PATH', dirname(__DIR__));
    define('APP_PATH', BASE_PATH . '/src');
    define('VIEWS_PATH', $viewConfig['paths'][0] ?? APP_PATH . '/views');
    define('STORAGE_PATH', BASE_PATH . '/storage');
    define('BASE_URL', $appConfig['url'] ?? 'http://localhost:8000');

    // Configurar la zona horaria
    date_default_timezone_set($appConfig['timezone'] ?? 'UTC');

    // Configurar manejo de errores
    if ($appConfig['debug'] ?? false) {
        error_reporting(E_ALL);
        ini_set('display_errors', '1');
        ini_set('display_startup_errors', '1');
    } else {
        error_reporting(0);
        ini_set('display_errors', '0');
        ini_set('display_startup_errors', '0');
    }

    // Configurar el contenedor de dependencias
    $container->bind('config', fn() => $appConfig, true);
    $container->bind('db_config', fn() => $dbConfig, true);
    $container->bind('view_config', fn() => $viewConfig, true);
    $container->bind('session_config', fn() => $sessionConfig, true);

    // Configuración de la sesión (INICIALIZAR PRIMERO)
    $container->alias(Session::class, 'session');
    $container->singleton('session', function() use ($sessionConfig) {
        return Session::getInstance();
    });
    
    // Inicializar la sesión inmediatamente para establecer cookies
    $session = $container->get('session');

    // Configuración de la base de datos
    $container->bind('db', function() use ($dbConfig) {
        $connection = $dbConfig['connections'][$dbConfig['default']];
        $db = new PDO(
            "mysql:host={$connection['host']};port={$connection['port']};dbname={$connection['database']};charset={$connection['charset']}",
            $connection['username'],
            $connection['password'],
            $connection['options'] ?? []
        );
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $db;
    }, true);
    

    // Configuración de la vista
    $container->singleton(Engine::class, function() use ($viewConfig) {
        $engine = new Engine($viewConfig['paths'][0] ?? APP_PATH . '/views');
        $engine->addData([
            'app' => [
                'name' => $_ENV['APP_NAME'] ?? 'Mi Aplicación',
                'env' => $_ENV['APP_ENV'] ?? 'production',
                'url' => rtrim($_ENV['APP_URL'] ?? 'http://localhost', '/'),
                'debug' => (bool)($_ENV['APP_DEBUG'] ?? false),
            ]
        ]);
        return $engine;
    });

    $container->singleton(View::class, function() use ($container) {
        return new View(
            $container->get(Engine::class),
            $container->get('session'),  // Usar el alias 'session' en lugar de Session::class
            $container  // Pasar el contenedor
        );
    });
    
    // Alias para 'view' que apunte a nuestra clase View
    $container->alias('view', View::class);

    // Inicializar middleware manager
    \App\Http\Core\MiddlewareManager::initialize();
    
    // Registrar middleware manager en el contenedor
    $container->singleton('middleware', function() {
        return new \App\Http\Core\MiddlewareManager();
    });

    // Registrar controladores principales
    register_controllers([
        'Auth' => 'auth',
        'User' => 'user',
        'Home' => 'home',
        'Contact' => 'contact',
        'Role' => 'role',
        'Permiso' => 'permiso',
        'Profile' => 'profile',
        'Dashboard' => 'dashboard',
        'Configuracion' => 'configuracion',
        'Departamento' => 'departamento',
        'Posicion' => 'posicion',
        'Notificacion' => 'notificacion',
        'Auditoria' => 'auditoria',
        'Sesion' => 'sesion',
        'BlogPost' => 'blog_post',
        'BlogCategory' => 'blog_category',
        'BlogTag' => 'blog_tag',
        'BlogComment' => 'blog_comment'
    ]);

    // Configuración del enrutador personalizado
    $container->singleton('router', function() use ($container) {
        $router = new \App\Http\Core\Router(null, null, $container);
        
        // Cargar todas las rutas desde app_routes.php
        $appRoutesFile = __DIR__ . '/../src/Http/Routes/app_routes.php';
        if (file_exists($appRoutesFile)) {
            $routesLoader = require $appRoutesFile;
            if (is_callable($routesLoader)) {
                $routesLoader($router);
            }
        }
        
        return $router;
    });

    // Inicializar la vista (la sesión se inicializará cuando se necesite)
    $view = $container->get(View::class);

    // Compartir datos globales con las vistas
    $view->share([
        'app' => [
            'name' => $appConfig['name'] ?? 'Aplicación',
            'env' => $appConfig['env'] ?? 'production',
            'url' => rtrim($appConfig['url'] ?? '', '/'),
            'debug' => (bool)($appConfig['debug'] ?? false),
        ],
        'user' => function() use ($container) {
            $session = $container->get('session');
            return $session->get('user');
        },
        'csrf_token' => function() use ($container) {
            $session = $container->get('session');
            return $session->get('_csrf_token');
        },
    ]);

} catch (Exception $e) {
    error_log('Error durante la inicialización de la aplicación: ' . $e->getMessage());
    if (isset($appConfig['debug']) && $appConfig['debug']) {
        throw $e;
    }
    die('Error al inicializar la aplicación. Por favor, intente nuevamente más tarde.');
}

// Guardar la instancia del contenedor en el ámbito global
if (!isset($GLOBALS['app'])) {
    $GLOBALS['app'] = $container;
}

// Hacer el contenedor disponible globalmente para las funciones helper
$GLOBALS['container'] = $container;

return $container;