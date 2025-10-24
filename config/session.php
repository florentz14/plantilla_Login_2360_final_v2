<?php

/**
 * Configuración de Sesiones
 * 
 * Este archivo contiene la configuración para el manejo de sesiones de PHP.
 * 
 * @version 3.0.0
 */

// Obtener la configuración de la aplicación
$appConfig = require __DIR__ . '/app.php';

// Configuración base de sesión
$sessionConfig = [
    /*
    |--------------------------------------------------------------------------
    | Nombre de la Sesión
    |--------------------------------------------------------------------------
    |
    | Nombre de la cookie de sesión. Debe contener solo caracteres alfanuméricos.
    |
    */
    'name' => $appConfig['session']['name'],
    
    /*
    |--------------------------------------------------------------------------
    | Tiempo de Vida de la Sesión
    |--------------------------------------------------------------------------
    |
    | Tiempo en minutos que la sesión puede permanecer inactiva antes de expirar.
    |
    */
    'lifetime' => $appConfig['session']['lifetime'], // minutos
    
    /*
    |--------------------------------------------------------------------------
    | Ruta de la Cookie
    |--------------------------------------------------------------------------
    |
    | Rota en el dominio donde la cookie de sesión estará disponible.
    |
    */
    'path' => $appConfig['session']['path'],
    
    /*
    |--------------------------------------------------------------------------
    | Dominio de la Cookie
    |--------------------------------------------------------------------------
    |
    | Dominio donde la cookie de sesión estará disponible.
    | Déjelo como null para usar el dominio actual.
    |
    */
    'domain' => $appConfig['session']['domain'],
    
    /*
    |--------------------------------------------------------------------------
    | Solo HTTPS
    |--------------------------------------------------------------------------
    |
    | Si es true, la cookie solo se enviará sobre conexiones seguras (HTTPS).
    |
    */
    'secure' => $appConfig['session']['secure'],
    
    /*
    |--------------------------------------------------------------------------
    | Solo HTTP
    |--------------------------------------------------------------------------
    |
    | Si es true, la cookie solo será accesible a través del protocolo HTTP.
    | Esto ayuda a reducir el robo de identidad mediante XSS.
    |
    */
    'httponly' => $appConfig['session']['httponly'],
    
    /*
    |--------------------------------------------------------------------------
    | Política SameSite
    |--------------------------------------------------------------------------
    |
    | Controla si la cookie se envía con solicitudes entre sitios.
    | Valores posibles: 'Lax', 'Strict', 'None', o '' (vacío para deshabilitar).
    |
    */
    'samesite' => $appConfig['session']['samesite'],
    
    /*
    |--------------------------------------------------------------------------
    | Ruta de Almacenamiento de Sesiones
    |--------------------------------------------------------------------------
    |
    | Ruta donde se guardarán los archivos de sesión si se usa el manejador
    | de archivos predeterminado.
    |
    */
    'save_path' => __DIR__ . '/../storage/framework/sessions',
    
    /*
    |--------------------------------------------------------------------------
    | Probabilidad de Recolección de Basura
    |--------------------------------------------------------------------------
    |
    | Probabilidad de que la recolección de basura (garbage collection) se ejecute
    | en cada inicialización de sesión. Formato: [numerador, denominador]
    | Por ejemplo, [1, 100] significa 1% de probabilidad.
    |
    */
    'gc_probability' => [1, 100],
    
    /*
    |--------------------------------------------------------------------------
    | Tiempo de Vida Máximo de la Sesión
    |--------------------------------------------------------------------------
    |
    | Tiempo máximo en segundos que una sesión puede existir antes de ser
    | considerada basura y eliminada.
    |
    */
    'gc_maxlifetime' => $appConfig['session']['lifetime'] * 60, // Convertir a segundos
];

// La configuración de PHP para sesiones se hará en la clase Session
// para evitar problemas con headers ya enviados

// Si el directorio de sesiones no existe, intentar crearlo
if (!is_dir($sessionConfig['save_path'])) {
    @mkdir($sessionConfig['save_path'], 0755, true);
}

return $sessionConfig;
