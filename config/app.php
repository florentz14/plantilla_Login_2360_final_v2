<?php

/**
 * Configuración de la Aplicación
 * 
 * Este archivo contiene la configuración principal de la aplicación.
 * Incluye configuraciones como zona horaria, locale, modo debug, etc.
 * 
 * @version 3.0.0
 */

return [
    /*
    |--------------------------------------------------------------------------
    | Información Básica de la Aplicación
    |--------------------------------------------------------------------------
    */
    'name' => $_ENV['APP_NAME'] ?? 'Mi Aplicación',
    'env' => $_ENV['APP_ENV'] ?? 'production',
    'debug' => filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN),
    
    /*
    |--------------------------------------------------------------------------
    | URLs de la Aplicación
    |--------------------------------------------------------------------------
    */
    'url' => $_ENV['APP_URL'] ?? 'http://localhost',
    'asset_url' => $_ENV['ASSET_URL'] ?? null,
    
    /*
    |--------------------------------------------------------------------------
    | Configuración Regional y de Tiempo
    |--------------------------------------------------------------------------
    */
    'timezone' => $_ENV['APP_TIMEZONE'] ?? 'America/Mexico_City',
    'locale' => $_ENV['APP_LOCALE'] ?? 'es',
    'charset' => 'UTF-8',
    
    /*
    |--------------------------------------------------------------------------
    | Configuración de Seguridad
    |--------------------------------------------------------------------------
    */
    'key' => $_ENV['APP_KEY'] ?? 'your-secret-key-here',
    'cipher' => 'AES-256-CBC',
    
    /*
    |--------------------------------------------------------------------------
    | Configuración de la API
    |--------------------------------------------------------------------------
    */
    'api' => [
        'prefix' => $_ENV['API_PREFIX'] ?? 'api',
        'version' => $_ENV['API_VERSION'] ?? 'v1',
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Configuración de Vistas (Plates)
    |--------------------------------------------------------------------------
    */
    'views' => [
        'path' => __DIR__ . '/../src/views',
        'cache' => filter_var($_ENV['VIEW_CACHE'] ?? false, FILTER_VALIDATE_BOOLEAN) ? __DIR__ . '/../storage/framework/views' : false,
        'file_extension' => 'php',
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Configuración de Sesión
    |--------------------------------------------------------------------------
    */
    'session' => [
        'name' => $_ENV['SESSION_NAME'] ?? 'app_session',
        'lifetime' => (int)($_ENV['SESSION_LIFETIME'] ?? 120), // minutos
        'path' => '/',
        'domain' => $_ENV['SESSION_DOMAIN'] ?? null,
        'secure' => filter_var($_ENV['SESSION_SECURE'] ?? false, FILTER_VALIDATE_BOOLEAN),
        'httponly' => true,
        'samesite' => 'Lax', // Lax, Strict, None
    ],
];
