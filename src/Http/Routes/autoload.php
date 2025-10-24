<?php

declare(strict_types=1);

/**
 * Autoloader personalizado para la aplicación
 * 
 * Este archivo inicializa el autoloader personalizado que maneja
 * la carga de clases con namespaces personalizados.
 */

// Evitar acceso directo
if (!defined('APP_AUTOLOAD_INITIALIZED')) {
    define('APP_AUTOLOAD_INITIALIZED', true);
    
    // Cargar el autoloader personalizado
    require_once __DIR__ . '/Autoloader.php';
    
    // Registrar el autoloader
    \App\Core\Autoloader::getInstance()->register();
    
    // Registrar funciones globales si existen
    if (file_exists(__DIR__ . '/../Helpers/app_helpers.php')) {
        require_once __DIR__ . '/../Helpers/app_helpers.php';
    }
}
