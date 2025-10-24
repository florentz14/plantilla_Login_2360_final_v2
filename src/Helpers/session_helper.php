<?php

/**
 * Session Helpers - Optimized for Enhanced Session Class
 * 
 * Funciones auxiliares para manejo de sesiones, flash messages y validación
 * Compatible con la nueva clase Session optimizada
 * 
 * @version 2.0.0
 * @author Florentino Baez
 * @license MIT
 */

use App\Http\Core\Session;

// ============================================================================
// SESSION INITIALIZATION
// ============================================================================

if (!function_exists('session_init')) {
    /**
     * Inicializa la sesión usando la clase Session optimizada
     *
     * @return Session
     */
    function session_init(): Session
    {
        return session_instance();
    }
}

if (!function_exists('session_instance')) {
    /**
     * Obtiene la instancia de la sesión (con cache)
     *
     * @return Session
     */
    function session_instance(): Session
    {
        static $session = null;
        if ($session === null) {
            $session = Session::getInstance();
        }
        return $session;
    }
}


// ============================================================================
// FLASH MESSAGES - Optimized for Enhanced Session
// ============================================================================

if (!function_exists('set_flash')) {
    /**
     * Establece un mensaje flash usando la nueva API
     *
     * @param string $key Clave del mensaje
     * @param mixed $value Valor del mensaje
     * @return void
     */
    function set_flash(string $key, $value): void
    {
        session_instance()->setFlash($key, $value);
    }
}

if (!function_exists('get_flash')) {
    /**
     * Obtiene un mensaje flash usando la nueva API
     *
     * @param string $key Clave del mensaje
     * @param mixed $default Valor por defecto
     * @return mixed
     */
    function get_flash(string $key, $default = null)
    {
        return session_instance()->getFlash($key, $default);
    }
}

if (!function_exists('has_flash')) {
    /**
     * Verifica si existe un mensaje flash
     *
     * @param string $key Clave del mensaje
     * @return bool
     */
    function has_flash(string $key): bool
    {
        return session_instance()->hasFlash($key);
    }
}

if (!function_exists('flash_success')) {
    /**
     * Establece un mensaje de éxito
     *
     * @param string $message Mensaje
     * @return void
     */
    function flash_success(string $message): void
    {
        set_flash('success', $message);
    }
}

if (!function_exists('flash_error')) {
    /**
     * Establece un mensaje de error
     *
     * @param string $message Mensaje
     * @return void
     */
    function flash_error(string $message): void
    {
        set_flash('error', $message);
    }
}

if (!function_exists('flash_warning')) {
    /**
     * Establece un mensaje de advertencia
     *
     * @param string $message Mensaje
     * @return void
     */
    function flash_warning(string $message): void
    {
        set_flash('warning', $message);
    }
}

if (!function_exists('flash_info')) {
    /**
     * Establece un mensaje informativo
     *
     * @param string $message Mensaje
     * @return void
     */
    function flash_info(string $message): void
    {
        set_flash('info', $message);
    }
}

if (!function_exists('get_all_flash')) {
    /**
     * Obtiene todos los mensajes flash
     *
     * @return array
     */
    function get_all_flash(): array
    {
        return session_instance()->getAllFlash();
    }
}

if (!function_exists('clear_flash')) {
    /**
     * Limpia todos los mensajes flash
     *
     * @return void
     */
    function clear_flash(): void
    {
        session_instance()->clearFlash();
    }
}

// ============================================================================
// VALIDATION ERRORS - Optimized for Enhanced Session
// ============================================================================

if (!function_exists('errors_set')) {
    /**
     * Establece errores de validación usando la nueva API
     *
     * @param array $errors Array de errores
     * @return void
     */
    function errors_set(array $errors): void
    {
        session_instance()->set(Session::VALIDATION_ERRORS_KEY, $errors);
    }
}

if (!function_exists('errors_get')) {
    /**
     * Obtiene los errores de validación usando la nueva API
     *
     * @param bool $clear Si limpiar los errores después de obtenerlos
     * @return array Array de errores
     */
    function errors_get(bool $clear = true): array
    {
        $session = session_instance();
        $errors = $session->get(Session::VALIDATION_ERRORS_KEY, []);
        if ($clear) {
            $session->remove(Session::VALIDATION_ERRORS_KEY);
        }
        return $errors;
    }
}

if (!function_exists('errors_has')) {
    /**
     * Verifica si existe un error para un campo específico
     *
     * @param string $field Campo
     * @return bool
     */
    function errors_has(string $field): bool
    {
        $errors = errors_get(false);
        return isset($errors[$field]);
    }
}

if (!function_exists('errors_first')) {
    /**
     * Obtiene el primer error de un campo
     *
     * @param string $field Campo
     * @return string
     */
    function errors_first(string $field): string
    {
        $errors = errors_get(false);
        if (isset($errors[$field])) {
            $error = $errors[$field];
            return is_array($error) ? $error[0] : $error;
        }
        return '';
    }
}

if (!function_exists('hasError')) {
    /**
     * Alias para errors_has
     *
     * @param string $field Campo
     * @return bool
     */
    function hasError(string $field): bool
    {
        return errors_has($field);
    }
}

if (!function_exists('getError')) {
    /**
     * Alias para errors_first
     *
     * @param string $field Campo
     * @return string
     */
    function getError(string $field): string
    {
        return errors_first($field);
    }
}

if (!function_exists('hasErrors')) {
    /**
     * Verifica si hay errores de validación
     *
     * @return bool
     */
    function hasErrors(): bool
    {
        $errors = errors_get(false);
        return !empty($errors);
    }
}

if (!function_exists('clearErrors')) {
    /**
     * Limpia todos los errores de validación
     *
     * @return void
     */
    function clearErrors(): void
    {
        errors_set([]);
    }
}

// ============================================================================
// REDIRECTION HELPERS - Optimized for Enhanced Session
// ============================================================================

if (!function_exists('redirectWithError')) {
    /**
     * Redirige con un mensaje de error
     *
     * @param string $url URL de destino
     * @param string $message Mensaje de error
     * @return void
     */
    function redirectWithError(string $url, string $message): void
    {
        flash_error($message);
        header("Location: {$url}");
        exit;
    }
}

if (!function_exists('redirectWithSuccess')) {
    /**
     * Redirige con un mensaje de éxito
     *
     * @param string $url URL de destino
     * @param string $message Mensaje de éxito
     * @return void
     */
    function redirectWithSuccess(string $url, string $message): void
    {
        flash_success($message);
        header("Location: {$url}");
        exit;
    }
}

if (!function_exists('redirectWithWarning')) {
    /**
     * Redirige con un mensaje de advertencia
     *
     * @param string $url URL de destino
     * @param string $message Mensaje de advertencia
     * @return void
     */
    function redirectWithWarning(string $url, string $message): void
    {
        flash_warning($message);
        header("Location: {$url}");
        exit;
    }
}

if (!function_exists('redirectWithInfo')) {
    /**
     * Redirige con un mensaje informativo
     *
     * @param string $url URL de destino
     * @param string $message Mensaje informativo
     * @return void
     */
    function redirectWithInfo(string $url, string $message): void
    {
        flash_info($message);
        header("Location: {$url}");
        exit;
    }
}

// ============================================================================
// CSRF HELPERS - New for Enhanced Session
// ============================================================================

if (!function_exists('csrf_token')) {
    /**
     * Obtiene el token CSRF
     *
     * @return string
     */
    function csrf_token(): string
    {
        return session_instance()->csrfToken();
    }
}

if (!function_exists('csrf_field')) {
    /**
     * Genera un campo hidden con el token CSRF
     *
     * @return string
     */
    function csrf_field(): string
    {
        return session_instance()->csrfField();
    }
}

if (!function_exists('csrf_verify')) {
    /**
     * Verifica el token CSRF
     *
     * @param string $token Token a verificar
     * @return bool
     */
    function csrf_verify(string $token): bool
    {
        return session_instance()->validateCsrfToken($token);
    }
}

// ============================================================================
// AUTHENTICATION HELPERS - New for Enhanced Session
// ============================================================================

if (!function_exists('auth_user')) {
    /**
     * Obtiene el usuario autenticado
     *
     * @param string|null $key Clave específica del usuario
     * @return mixed
     */
    function auth_user(?string $key = null)
    {
        return session_instance()->user($key);
    }
}

if (!function_exists('auth_check')) {
    /**
     * Verifica si el usuario está autenticado
     *
     * @return bool
     */
    function auth_check(): bool
    {
        return session_instance()->isLoggedIn();
    }
}

if (!function_exists('auth_login')) {
    /**
     * Inicia sesión del usuario
     *
     * @param array $user Datos del usuario
     * @return void
     */
    function auth_login(array $user): void
    {
        session_instance()->login($user);
    }
}

if (!function_exists('auth_logout')) {
    /**
     * Cierra sesión del usuario
     *
     * @return void
     */
    function auth_logout(): void
    {
        session_instance()->logout();
    }
}

// ============================================================================
// SESSION DATA HELPERS - New for Enhanced Session
// ============================================================================

if (!function_exists('session_get')) {
    /**
     * Obtiene un valor de la sesión
     *
     * @param string $key Clave
     * @param mixed $default Valor por defecto
     * @return mixed
     */
    function session_get(string $key, $default = null)
    {
        return session_instance()->get($key, $default);
    }
}

if (!function_exists('session_set')) {
    /**
     * Establece un valor en la sesión
     *
     * @param string $key Clave
     * @param mixed $value Valor
     * @return void
     */
    function session_set(string $key, $value): void
    {
        session_instance()->set($key, $value);
    }
}

if (!function_exists('session_has')) {
    /**
     * Verifica si existe una clave en la sesión
     *
     * @param string $key Clave
     * @return bool
     */
    function session_has(string $key): bool
    {
        return session_instance()->has($key);
    }
}

if (!function_exists('session_remove')) {
    /**
     * Elimina una clave de la sesión
     *
     * @param string $key Clave
     * @return void
     */
    function session_remove(string $key): void
    {
        session_instance()->remove($key);
    }
}

if (!function_exists('session_clear')) {
    /**
     * Limpia toda la sesión
     *
     * @return void
     */
    function session_clear(): void
    {
        session_instance()->clear();
    }
}

if (!function_exists('session_stats')) {
    /**
     * Obtiene estadísticas de la sesión
     *
     * @return array
     */
    function session_stats(): array
    {
        return session_instance()->getStats();
    }
}