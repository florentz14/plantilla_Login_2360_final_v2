<?php

declare(strict_types=1);

/**
 * Archivo de autoload personalizado para la aplicación
 * 
 * Este archivo se encarga de cargar automáticamente las clases personalizadas
 * que no siguen el estándar PSR-4 o que necesitan una carga especial.
 */

// Función de autoload personalizada
spl_autoload_register(function ($class) {
    // Directorio base de la aplicación
    $baseDir = dirname(__DIR__);
    
    // Mapeo de prefijos de espacio de nombres a directorios
    $prefixes = [
        'App\\' => 'src/',
        'App\\Http\\Controllers\\' => 'src/Http/Controllers/',
        'App\\Http\\Models\\' => 'src/Http/Models/',
        'App\\Http\\Middleware\\' => 'src/Http/Middleware/',
        'App\\Http\\Support\\' => 'src/Http/Support/',
        'App\\Http\\Core\\' => 'src/Http/Core/',
    ];

    // Verificar cada prefijo
    foreach ($prefixes as $prefix => $baseDirectory) {
        // ¿La clase usa este prefijo?
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            // No, siguiente prefijo
            continue;
        }

        // Obtener el nombre de la clase relativo
        $relativeClass = substr($class, $len);

        // Reemplazar el prefijo del espacio de nombres con el directorio base
        // Reemplazar separadores de espacio de nombres con separadores de directorio
        $file = $baseDir . '/' . $baseDirectory . str_replace('\\', '/', $relativeClass) . '.php';

        // Si el archivo existe, cargarlo
        if (file_exists($file)) {
            require $file;
            return true;
        }
    }
    
    // No se encontró la clase
    return false;
});

// Cargar archivos de funciones globales
    $functionFiles = [
        __DIR__ . '/../Helpers/global_helpers.php',
        __DIR__ . '/../Helpers/view_helpers.php',
        __DIR__ . '/../Helpers/session_helper.php',
        __DIR__ . '/../Helpers/app_helpers.php',
        __DIR__ . '/../Helpers/config.php',
        __DIR__ . '/../Helpers/env_helpers.php',
        __DIR__ . '/../Helpers/mailer_helpers.php',
        __DIR__ . '/../Helpers/sweetalert_helpers.php',
        __DIR__ . '/../Helpers/controller_helpers.php',
        __DIR__ . '/../Helpers/breadcrumb_helper.php',
    ];

foreach ($functionFiles as $file) {
    if (file_exists($file)) {
        require_once $file;
    }
}

// Cargar dependencias de composer
if (file_exists($composer = dirname(__DIR__) . '/vendor/autoload.php')) {
    require $composer;
}
