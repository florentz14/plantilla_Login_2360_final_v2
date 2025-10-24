<?php

// Cargar el bootstrap de la aplicación PRIMERO
$app = require __DIR__ . '/../bootstrap/app.php';

// Hacer el contenedor disponible globalmente para los helpers
$GLOBALS['container'] = $app;

// Habilitar reporte de errores para desarrollo después de cargar el bootstrap
if (($app->get('config')['debug'] ?? false) || (getenv('APP_DEBUG') === 'true')) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
}

try {
    // Obtener la configuración
    $config = $app->get('config');
    
    // Configurar la zona horaria si no se ha configurado ya
    if (!ini_get('date.timezone')) {
        date_default_timezone_set($config['timezone'] ?? 'UTC');
    }
    
    // Obtener el router (las rutas ya están cargadas en bootstrap/app.php)
    $router = $app->get('router');
    
    // Ejecutar el router
    $router->dispatch();
    
} catch (\Throwable $e) {
    // Manejo de errores global
    http_response_code(500);
    
    // Mostrar mensaje de error detallado en desarrollo
    if (($config['debug'] ?? false) || (getenv('APP_DEBUG') === 'true')) {
        echo '<h1>Error de la aplicación</h1>';
        echo '<p><strong>Mensaje:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>';
        echo '<p><strong>Archivo:</strong> ' . $e->getFile() . ' (línea ' . $e->getLine() . ')</p>';
        echo '<pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
    } else {
        // Mostrar mensaje genérico en producción
        echo '<h1>Ha ocurrido un error inesperado</h1>';
        echo '<p>Por favor, inténtalo de nuevo más tarde o contacta al administrador.</p>';
    }
    
    // Registrar el error en el log
    error_log('Error en la aplicación: ' . $e->getMessage());
    error_log('Stack trace: ' . $e->getTraceAsString());
}