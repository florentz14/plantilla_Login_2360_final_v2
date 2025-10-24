<?php
/**
 * Global Path Constants
 * Constantes globales para rutas del sistema
 */

// Definir constantes de rutas si no existen
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__, 2));
}

if (!defined('CONFIG_PATH')) {
    define('CONFIG_PATH', ROOT_PATH . '/config');
}

if (!defined('SRC_PATH')) {
    define('SRC_PATH', ROOT_PATH . '/src');
}

if (!defined('VIEWS_PATH')) {
    define('VIEWS_PATH', SRC_PATH . '/views');
}

if (!defined('HELPERS_PATH')) {
    define('HELPERS_PATH', SRC_PATH . '/Helpers');
}

if (!defined('TEMPLATES_PATH')) {
    define('TEMPLATES_PATH', HELPERS_PATH . '/templates');
}

if (!defined('PUBLIC_PATH')) {
    define('PUBLIC_PATH', ROOT_PATH . '/public');
}

if (!defined('STORAGE_PATH')) {
    define('STORAGE_PATH', ROOT_PATH . '/storage');
}

if (!defined('VENDOR_PATH')) {
    define('VENDOR_PATH', ROOT_PATH . '/vendor');
}

// Rutas específicas de configuración
if (!defined('SIDEBAR_CONFIG_PATH')) {
    define('SIDEBAR_CONFIG_PATH', CONFIG_PATH . '/sidebar.php');
}

if (!defined('DATABASE_CONFIG_PATH')) {
    define('DATABASE_CONFIG_PATH', CONFIG_PATH . '/database.php');
}

if (!defined('APP_CONFIG_PATH')) {
    define('APP_CONFIG_PATH', CONFIG_PATH . '/app.php');
}

// Rutas de vistas específicas
if (!defined('LAYOUTS_PATH')) {
    define('LAYOUTS_PATH', VIEWS_PATH . '/layouts');
}

if (!defined('PAGES_PATH')) {
    define('PAGES_PATH', VIEWS_PATH . '/pages');
}

if (!defined('COMPONENTS_PATH')) {
    define('COMPONENTS_PATH', VIEWS_PATH . '/layouts/components');
}

// Rutas de assets
if (!defined('ASSETS_PATH')) {
    define('ASSETS_PATH', PUBLIC_PATH . '/assets');
}

if (!defined('CSS_PATH')) {
    define('CSS_PATH', ASSETS_PATH . '/css');
}

if (!defined('JS_PATH')) {
    define('JS_PATH', ASSETS_PATH . '/js');
}

if (!defined('IMG_PATH')) {
    define('IMG_PATH', ASSETS_PATH . '/img');
}

// Rutas de logs
if (!defined('LOGS_PATH')) {
    define('LOGS_PATH', STORAGE_PATH . '/logs');
}

if (!defined('CACHE_PATH')) {
    define('CACHE_PATH', STORAGE_PATH . '/framework/cache');
}

if (!defined('SESSIONS_PATH')) {
    define('SESSIONS_PATH', STORAGE_PATH . '/framework/sessions');
}

if (!defined('VIEWS_CACHE_PATH')) {
    define('VIEWS_CACHE_PATH', STORAGE_PATH . '/framework/views');
}
