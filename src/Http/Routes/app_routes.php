<?php

declare(strict_types=1);

/**
 * App Routes - Combinación de todas las rutas
 * 
 * Este archivo combina todas las rutas de la aplicación:
 * - Rutas web (públicas)
 * - Rutas API
 * 
 * @version 1.0.0
 */

return function(\App\Http\Core\Router $router) {
    
    // ==========================================
    // CARGAR RUTAS WEB
    // ==========================================
    
    $webRoutesFile = __DIR__ . '/web_routes.php';
    if (file_exists($webRoutesFile)) {
        $webRoutes = require $webRoutesFile;
        if (is_callable($webRoutes)) {
            $webRoutes($router);
        }
    }
    
    // ==========================================
    // CARGAR RUTAS API
    // ==========================================
    
    $apiRoutesFile = __DIR__ . '/api_routes.php';
    if (file_exists($apiRoutesFile)) {
        $apiRoutes = require $apiRoutesFile;
        if (is_callable($apiRoutes)) {
            $apiRoutes($router);
        }
    }
};
