<?php

/**
 * Configuración del Sistema de Vistas (Plates)
 * 
 * Este archivo contiene la configuración para el sistema de plantillas Plates.
 * 
 * @version 3.0.0
 */

// Obtener la configuración de la aplicación
$appConfig = require __DIR__ . '/app.php';

return [
    /*
    |--------------------------------------------------------------------------
    | Directorios de Vistas
    |--------------------------------------------------------------------------
    |
    | Directorios donde se buscarán las plantillas. El orden es importante,
    | ya que Plates buscará en el primer directorio y, si no encuentra la
    | plantilla, pasará al siguiente.
    |
    */
    'paths' => [
        $appConfig['views']['path'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Extensión de Archivo Predeterminada
    |--------------------------------------------------------------------------
    |
    | Extensión que se agregará automáticamente a los nombres de archivo de
    | las plantillas si no se especifica una extensión.
    |
    */
    'file_extension' => $appConfig['views']['file_extension'],

    /*
    |--------------------------------------------------------------------------
    | Caché de Vistas
    |--------------------------------------------------------------------------
    |
    | Configuración del caché para las vistas compiladas. Si está habilitado,
    | las plantillas se compilarán una vez y se almacenarán en caché.
    |
    */
    'cache' => $appConfig['views']['cache'],

    /*
    |--------------------------------------------------------------------------
    | Configuración de Carpetas
    |--------------------------------------------------------------------------
    |
    | Aquí puede definir carpetas con nombres de espacio para organizar mejor
    | sus plantillas. Por ejemplo, puede tener una carpeta 'emails' para
    | plantillas de correo electrónico.
    |
    */
    'folders' => [
        // 'emails' => __DIR__ . '/../src/views/emails',
    ],

    /*
    |--------------------------------------------------------------------------
    | Funciones y Extensiones
    |--------------------------------------------------------------------------
    |
    | Aquí puede registrar funciones personalizadas o extensiones para Plates.
    | Esto le permite agregar funcionalidades personalizadas a sus plantillas.
    |
    */
    'functions' => [
        // Ejemplo de función personalizada
        // 'url' => function($path) {
        //     return rtrim($appConfig['url'], '/') . '/' . ltrim($path, '/');
        // },
    ],

    /*
    |--------------------------------------------------------------------------
    | Datos Compartidos
    |--------------------------------------------------------------------------
    |
    | Datos que estarán disponibles en todas las vistas. Útil para datos globales
    | como el nombre de la aplicación, URLs base, etc.
    |
    */
    'shared_data' => [
        'app_name' => $appConfig['name'],
        'app_url' => $appConfig['url'],
        'current_year' => date('Y'),
    ],
];
