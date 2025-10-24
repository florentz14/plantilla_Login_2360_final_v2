<?php
/**
 * Paths Configuration
 * Configuración de rutas del sistema
 */

return [
    // Rutas principales
    'root' => dirname(__DIR__),
    'src' => dirname(__DIR__) . '/src',
    'public' => dirname(__DIR__) . '/public',
    'storage' => dirname(__DIR__) . '/storage',
    'vendor' => dirname(__DIR__) . '/vendor',
    
    // Rutas de configuración
    'config' => __DIR__,
    'bootstrap' => dirname(__DIR__) . '/bootstrap/app.php',
    'sidebar_config' => __DIR__ . '/sidebar.php',
    'database_config' => __DIR__ . '/database.php',
    'app_config' => __DIR__ . '/app.php',
    'auth_config' => __DIR__ . '/auth.php',
    'session_config' => __DIR__ . '/session.php',
    'mail_config' => __DIR__ . '/mail.php',
    'view_config' => __DIR__ . '/view.php',
    'notifications_config' => __DIR__ . '/notifications.php',
    
    // Rutas de vistas
    'views' => dirname(__DIR__) . '/src/views',
    'layouts' => dirname(__DIR__) . '/src/views/layouts',
    'pages' => dirname(__DIR__) . '/src/views/pages',
    'components' => dirname(__DIR__) . '/src/views/layouts/components',
    
    // Rutas de helpers
    'helpers' => dirname(__DIR__) . '/src/Helpers',
    'app_helpers' => dirname(__DIR__) . '/src/Helpers/app_helpers.php',
    'templates' => dirname(__DIR__) . '/src/Helpers/templates',
    'breadcrumb_helper' => dirname(__DIR__) . '/src/Helpers/breadcrumb_helper.php',
    'sidebar_helper' => dirname(__DIR__) . '/src/Helpers/sidebar_helper.php',
    
    // Rutas de assets
    'assets' => dirname(__DIR__) . '/public/assets',
    'css' => dirname(__DIR__) . '/public/assets/css',
    'js' => dirname(__DIR__) . '/public/assets/js',
    'img' => dirname(__DIR__) . '/public/assets/img',
    'fonts' => dirname(__DIR__) . '/public/assets/fonts',
    
    // Rutas de storage
    'cache' => dirname(__DIR__) . '/storage/framework/cache',
    'sessions' => dirname(__DIR__) . '/storage/framework/sessions',
    'views_cache' => dirname(__DIR__) . '/storage/framework/views',
    'logs' => dirname(__DIR__) . '/storage/logs',
    
    // Rutas de idiomas
    'lang' => dirname(__DIR__) . '/lang',
    'locales' => dirname(__DIR__) . '/public/locales',
    
    // Rutas de base de datos
    'database' => dirname(__DIR__) . '/database',
    'migrations' => dirname(__DIR__) . '/database/migrations',
    'seeds' => dirname(__DIR__) . '/database/seeds',
    
    // Rutas de tests
    'tests' => dirname(__DIR__) . '/tests',
    'feature_tests' => dirname(__DIR__) . '/tests/Feature',
    'unit_tests' => dirname(__DIR__) . '/tests/Unit',
];