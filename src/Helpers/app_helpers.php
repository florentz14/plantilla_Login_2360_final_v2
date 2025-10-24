<?php

declare(strict_types=1);

/**
 * Main Helpers Loader
 * 
 * Este archivo carga todos los helpers de la aplicación de forma organizada
 * y evita conflictos entre diferentes archivos de helpers.
 * 
 * @version 3.0.0
 * @author Florentino Baez
 * @license MIT
 */

// Prevenir carga múltiple
if (defined('HELPERS_LOADED')) {
    return;
}

define('HELPERS_LOADED', true);

// ============================================================================
// CORE HELPERS (cargar primero)
// ============================================================================

// Cargar helpers globales consolidados (contiene todas las funciones necesarias)
require_once __DIR__ . '/global_helpers.php';

// Cargar helpers de sesión
require_once __DIR__ . '/session_helper.php';

// Cargar helpers de vistas
require_once __DIR__ . '/view_helpers.php';

// Cargar helpers de tiempo
require_once __DIR__ . '/time_helper.php';

// Cargar helpers de fechas
require_once __DIR__ . '/date_helper.php';

// Cargar helper de avatares
require_once __DIR__ . '/avatar_helper.php';

// Cargar helpers de breadcrumb
require_once __DIR__ . '/breadcrumb_helper.php';

// Cargar helpers de idiomas
require_once __DIR__ . '/language_helper.php';

// Cargar helpers de tarjetas
require_once __DIR__ . '/card_helper.php';

// ============================================================================
// HELPER FUNCTIONS FOR DEBUGGING
// ============================================================================

if (!function_exists('dd')) {
    /**
     * Dump and die - función de debugging
     *
     * @param mixed ...$vars Variables a mostrar
     * @return void
     */
    function dd(...$vars): void
    {
        foreach ($vars as $var) {
            echo '<pre>';
            var_dump($var);
            echo '</pre>';
        }
        die();
    }
}

if (!function_exists('dump')) {
    /**
     * Dump - función de debugging sin die
     *
     * @param mixed ...$vars Variables a mostrar
     * @return void
     */
    function dump(...$vars): void
    {
        foreach ($vars as $var) {
            echo '<pre>';
            var_dump($var);
            echo '</pre>';
        }
    }
}

if (!function_exists('logger')) {
    /**
     * Logger helper para debugging
     *
     * @param mixed $message Mensaje a loggear
     * @param string $level Nivel de log
     * @return void
     */
    function logger($message, string $level = 'info'): void
    {
        $logMessage = is_string($message) ? $message : print_r($message, true);
        error_log("[$level] $logMessage");
    }
}

// ============================================================================
// PERFORMANCE HELPERS
// ============================================================================

if (!function_exists('memory_usage')) {
    /**
     * Obtiene el uso de memoria actual
     *
     * @param bool $real Si obtener el uso real de memoria
     * @return string Uso de memoria formateado
     */
    function memory_usage(bool $real = false): string
    {
        $bytes = $real ? memory_get_usage(true) : memory_get_usage();
        return formatFileSize($bytes);
    }
}

if (!function_exists('execution_time')) {
    /**
     * Obtiene el tiempo de ejecución actual
     *
     * @return float Tiempo en segundos
     */
    function execution_time(): float
    {
        return microtime(true) - ($_SERVER['REQUEST_TIME_FLOAT'] ?? microtime(true));
    }
}

if (!function_exists('benchmark')) {
    /**
     * Función de benchmarking
     *
     * @param callable $callback Callback a medir
     * @param int $iterations Número de iteraciones
     * @return array Resultados del benchmark
     */
    function benchmark(callable $callback, int $iterations = 1): array
    {
        $times = [];
        
        for ($i = 0; $i < $iterations; $i++) {
            $start = microtime(true);
            $callback();
            $times[] = microtime(true) - $start;
        }
        
        return [
            'iterations' => $iterations,
            'total_time' => array_sum($times),
            'average_time' => array_sum($times) / count($times),
            'min_time' => min($times),
            'max_time' => max($times),
            'times' => $times
        ];
    }
}

// ============================================================================
// ARRAY HELPERS
// ============================================================================

if (!function_exists('array_get')) {
    /**
     * Obtiene un valor de un array usando notación de puntos
     *
     * @param array $array Array
     * @param string $key Clave con notación de puntos
     * @param mixed $default Valor por defecto
     * @return mixed
     */
    function array_get(array $array, string $key, $default = null)
    {
        $keys = explode('.', $key);
        $value = $array;
        
        foreach ($keys as $nestedKey) {
            if (is_array($value) && array_key_exists($nestedKey, $value)) {
                $value = $value[$nestedKey];
            } else {
                return $default;
            }
        }
        
        return $value;
    }
}

if (!function_exists('array_set')) {
    /**
     * Establece un valor en un array usando notación de puntos
     *
     * @param array $array Array (por referencia)
     * @param string $key Clave con notación de puntos
     * @param mixed $value Valor a establecer
     * @return void
     */
    function array_set(array &$array, string $key, $value): void
    {
        $keys = explode('.', $key);
        $current = &$array;
        
        foreach ($keys as $nestedKey) {
            if (!isset($current[$nestedKey]) || !is_array($current[$nestedKey])) {
                $current[$nestedKey] = [];
            }
            $current = &$current[$nestedKey];
        }
        
        $current = $value;
    }
}

if (!function_exists('array_has')) {
    /**
     * Verifica si un array tiene una clave usando notación de puntos
     *
     * @param array $array Array
     * @param string $key Clave con notación de puntos
     * @return bool
     */
    function array_has(array $array, string $key): bool
    {
        $keys = explode('.', $key);
        $value = $array;
        
        foreach ($keys as $nestedKey) {
            if (!is_array($value) || !array_key_exists($nestedKey, $value)) {
                return false;
            }
            $value = $value[$nestedKey];
        }
        
        return true;
    }
}

// ============================================================================
// STRING HELPERS
// ============================================================================

if (!function_exists('str_random')) {
    /**
     * Genera una cadena aleatoria
     *
     * @param int $length Longitud de la cadena
     * @param string $characters Caracteres a usar
     * @return string
     */
    function str_random(int $length = 16, string $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'): string
    {
        $result = '';
        $charactersLength = strlen($characters);
        
        for ($i = 0; $i < $length; $i++) {
            $result .= $characters[random_int(0, $charactersLength - 1)];
        }
        
        return $result;
    }
}

if (!function_exists('str_slug')) {
    /**
     * Convierte una cadena a slug
     *
     * @param string $text Texto a convertir
     * @param string $separator Separador
     * @return string
     */
    function str_slug(string $text, string $separator = '-'): string
    {
        // Convertir a minúsculas
        $text = strtolower($text);
        
        // Reemplazar caracteres especiales
        $text = preg_replace('/[^a-z0-9\s\-]/', '', $text);
        
        // Reemplazar espacios y guiones múltiples
        $text = preg_replace('/[\s\-]+/', $separator, $text);
        
        // Eliminar separadores al inicio y final
        return trim($text, $separator);
    }
}

if (!function_exists('str_limit')) {
    /**
     * Limita la longitud de una cadena
     *
     * @param string $text Texto a limitar
     * @param int $limit Límite de caracteres
     * @param string $end Sufijo si se corta
     * @return string
     */
    function str_limit(string $text, int $limit = 100, string $end = '...'): string
    {
        if (strlen($text) <= $limit) {
            return $text;
        }
        
        return substr($text, 0, $limit - strlen($end)) . $end;
    }
}

// ============================================================================
// FILE HELPERS
// ============================================================================

if (!function_exists('file_extension')) {
    /**
     * Obtiene la extensión de un archivo
     *
     * @param string $filename Nombre del archivo
     * @return string
     */
    function file_extension(string $filename): string
    {
        return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    }
}

if (!function_exists('file_name')) {
    /**
     * Obtiene el nombre de un archivo sin extensión
     *
     * @param string $filename Nombre del archivo
     * @return string
     */
    function file_name(string $filename): string
    {
        return pathinfo($filename, PATHINFO_FILENAME);
    }
}

if (!function_exists('file_mime')) {
    /**
     * Obtiene el tipo MIME de un archivo
     *
     * @param string $filename Ruta del archivo
     * @return string
     */
    function file_mime(string $filename): string
    {
        if (function_exists('mime_content_type')) {
            return mime_content_type($filename);
        }
        
        if (function_exists('finfo_file')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $filename);
            finfo_close($finfo);
            return $mime;
        }
        
        return 'application/octet-stream';
    }
}

// ============================================================================
// DATE HELPERS
// ============================================================================

if (!function_exists('now')) {
    /**
     * Obtiene la fecha y hora actual
     *
     * @param string $timezone Zona horaria
     * @return \DateTime
     */
    function now(string $timezone = null): \DateTime
    {
        return new \DateTime('now', $timezone ? new \DateTimeZone($timezone) : null);
    }
}

if (!function_exists('today')) {
    /**
     * Obtiene la fecha de hoy
     *
     * @param string $timezone Zona horaria
     * @return \DateTime
     */
    function today(string $timezone = null): \DateTime
    {
        return now($timezone)->setTime(0, 0, 0);
    }
}

if (!function_exists('yesterday')) {
    /**
     * Obtiene la fecha de ayer
     *
     * @param string $timezone Zona horaria
     * @return \DateTime
     */
    function yesterday(string $timezone = null): \DateTime
    {
        return today($timezone)->modify('-1 day');
    }
}

if (!function_exists('tomorrow')) {
    /**
     * Obtiene la fecha de mañana
     *
     * @param string $timezone Zona horaria
     * @return \DateTime
     */
    function tomorrow(string $timezone = null): \DateTime
    {
        return today($timezone)->modify('+1 day');
    }
}

// ============================================================================
// VALIDATION HELPERS
// ============================================================================

if (!function_exists('is_email')) {
    /**
     * Verifica si un string es un email válido
     *
     * @param string $email Email a verificar
     * @return bool
     */
    function is_email(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}

if (!function_exists('is_url')) {
    /**
     * Verifica si un string es una URL válida
     *
     * @param string $url URL a verificar
     * @return bool
     */
    function is_url(string $url): bool
    {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }
}

if (!function_exists('is_ip')) {
    /**
     * Verifica si un string es una IP válida
     *
     * @param string $ip IP a verificar
     * @return bool
     */
    function is_ip(string $ip): bool
    {
        return filter_var($ip, FILTER_VALIDATE_IP) !== false;
    }
}

if (!function_exists('is_phone')) {
    /**
     * Verifica si un string es un teléfono válido
     *
     * @param string $phone Teléfono a verificar
     * @return bool
     */
    function is_phone(string $phone): bool
    {
        $phone = preg_replace('/[^0-9+]/', '', $phone);
        return preg_match('/^(\+?[1-9]\d{1,14})$/', $phone) === 1;
    }
}

// ============================================================================
// SECURITY HELPERS
// ============================================================================

if (!function_exists('hash_password')) {
    /**
     * Genera un hash de contraseña
     *
     * @param string $password Contraseña
     * @return string Hash de la contraseña
     */
    function hash_password(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }
}

if (!function_exists('verify_password')) {
    /**
     * Verifica una contraseña contra su hash
     *
     * @param string $password Contraseña
     * @param string $hash Hash de la contraseña
     * @return bool
     */
    function verify_password(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }
}

if (!function_exists('generate_token')) {
    /**
     * Genera un token seguro
     *
     * @param int $length Longitud del token
     * @return string Token generado
     */
    function generate_token(int $length = 32): string
    {
        return bin2hex(random_bytes($length));
    }
}

if (!function_exists('sanitize_input')) {
    /**
     * Sanitiza datos de entrada
     *
     * @param mixed $input Datos a sanitizar
     * @return mixed Datos sanitizados
     */
    function sanitize_input($input)
    {
        if (is_array($input)) {
            return array_map('sanitize_input', $input);
        }
        
        if (is_string($input)) {
            return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
        }
        
        return $input;
    }
}
