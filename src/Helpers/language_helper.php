<?php

/**
 * Helper para el sistema de idiomas
 * 
 * Proporciona funciones útiles para trabajar con idiomas
 * y traducciones en la aplicación.
 */

use App\Http\Controllers\LanguageController;

if (!function_exists('get_current_language')) {
    /**
     * Obtener el código del idioma actual
     * 
     * @return string
     */
    function get_current_language(): string
    {
        // Verificar cookie
        if (isset($_COOKIE['app_language'])) {
            return $_COOKIE['app_language'];
        }

        // Verificar sesión
        $session = \App\Http\Core\Session::getInstance();
        if ($session->isLoggedIn()) {
            $user = $session->user();
            if ($user && isset($user['idioma'])) {
                return $user['idioma'];
            }
        }

        // Idioma por defecto
        return 'es';
    }
}

if (!function_exists('get_current_language_info')) {
    /**
     * Obtener información completa del idioma actual
     * 
     * @return array
     */
    function get_current_language_info(): array
    {
        $languageCode = get_current_language();
        return LanguageController::getLanguageInfo($languageCode) ?? LanguageController::getLanguageInfo('es');
    }
}

if (!function_exists('is_language_supported')) {
    /**
     * Verificar si un idioma está soportado
     * 
     * @param string $languageCode
     * @return bool
     */
    function is_language_supported(string $languageCode): bool
    {
        return LanguageController::isLanguageSupported($languageCode);
    }
}

if (!function_exists('get_available_languages')) {
    /**
     * Obtener todos los idiomas disponibles
     * 
     * @return array
     */
    function get_available_languages(): array
    {
        return [
            [
                'code' => 'es',
                'name' => 'Español',
                'native_name' => 'Español',
                'country' => 'España',
                'flag' => '🇪🇸',
                'locale' => 'es_ES',
                'direction' => 'ltr'
            ],
            [
                'code' => 'en',
                'name' => 'English',
                'native_name' => 'English',
                'country' => 'United States',
                'flag' => '🇺🇸',
                'locale' => 'en_US',
                'direction' => 'ltr'
            ],
            [
                'code' => 'fr',
                'name' => 'Français',
                'native_name' => 'Français',
                'country' => 'France',
                'flag' => '🇫🇷',
                'locale' => 'fr_FR',
                'direction' => 'ltr'
            ],
            [
                'code' => 'pt',
                'name' => 'Português',
                'native_name' => 'Português',
                'country' => 'Brasil',
                'flag' => '🇧🇷',
                'locale' => 'pt_BR',
                'direction' => 'ltr'
            ]
        ];
    }
}

if (!function_exists('translate')) {
    /**
     * Traducir una clave de texto
     * 
     * @param string $key
     * @param array $params
     * @param string|null $language
     * @return string
     */
    function translate(string $key, array $params = [], ?string $language = null): string
    {
        return LanguageController::translate($key, $params, $language);
    }
}

if (!function_exists('__')) {
    /**
     * Helper de traducción estilo Laravel
     * 
     * @param string $key Clave de traducción (ej: 'messages.welcome' o 'welcome')
     * @param array $replace Parámetros para reemplazar en la traducción
     * @param string|null $locale Idioma específico (opcional)
     * @return string
     */
    function __(string $key, array $replace = [], ?string $locale = null): string
    {
        return LanguageController::translate($key, $replace, $locale);
    }
}

if (!function_exists('trans')) {
    /**
     * Alias de __() para compatibilidad con Laravel
     * 
     * @param string $key
     * @param array $replace
     * @param string|null $locale
     * @return string
     */
    function trans(string $key, array $replace = [], ?string $locale = null): string
    {
        return __($key, $replace, $locale);
    }
}

if (!function_exists('trans_choice')) {
    /**
     * Traducción con pluralización (estilo Laravel)
     * 
     * @param string $key
     * @param int $number
     * @param array $replace
     * @param string|null $locale
     * @return string
     */
    function trans_choice(string $key, int $number, array $replace = [], ?string $locale = null): string
    {
        return LanguageController::translateChoice($key, $number, $replace, $locale);
    }
}

if (!function_exists('trans_exists')) {
    /**
     * Verificar si existe una traducción
     * 
     * @param string $key
     * @param string|null $locale
     * @return bool
     */
    function trans_exists(string $key, ?string $locale = null): bool
    {
        return LanguageController::translationExists($key, $locale);
    }
}

if (!function_exists('get_locale')) {
    /**
     * Obtener el locale actual
     * 
     * @return string
     */
    function get_locale(): string
    {
        return get_current_language();
    }
}

if (!function_exists('set_locale')) {
    /**
     * Establecer el locale
     * 
     * @param string $locale
     * @return void
     */
    function set_locale(string $locale): void
    {
        if (is_language_supported($locale)) {
            set_language_cookie($locale);
        }
    }
}

if (!function_exists('get_language_direction')) {
    /**
     * Obtener la dirección del texto para el idioma actual
     * 
     * @return string
     */
    function get_language_direction(): string
    {
        $languageInfo = get_current_language_info();
        return $languageInfo['direction'] ?? 'ltr';
    }
}

if (!function_exists('format_date_localized')) {
    /**
     * Formatear una fecha según el idioma actual
     * 
     * @param string|DateTime $date
     * @param string $format
     * @param string|null $language
     * @return string
     */
    function format_date_localized($date, string $format = 'Y-m-d', ?string $language = null): string
    {
        if (is_null($date)) {
            return '';
        }

        $language = $language ?? get_current_language();
        $languageInfo = LanguageController::getLanguageInfo($language);
        
        if (!$languageInfo) {
            return date($format, is_string($date) ? strtotime($date) : $date->getTimestamp());
        }

        // Configurar locale para fechas
        if (function_exists('setlocale')) {
            setlocale(LC_TIME, $languageInfo['locale'] . '.UTF-8', $languageInfo['locale']);
        }

        return date($format, is_string($date) ? strtotime($date) : $date->getTimestamp());
    }
}

if (!function_exists('get_language_flag')) {
    /**
     * Obtener la bandera del idioma actual
     * 
     * @param string|null $language
     * @return string
     */
    function get_language_flag(?string $language = null): string
    {
        $language = $language ?? get_current_language();
        $languageInfo = LanguageController::getLanguageInfo($language);
        
        return $languageInfo['flag'] ?? '🌐';
    }
}

if (!function_exists('get_language_name')) {
    /**
     * Obtener el nombre del idioma actual
     * 
     * @param string|null $language
     * @param bool $native
     * @return string
     */
    function get_language_name(?string $language = null, bool $native = false): string
    {
        $language = $language ?? get_current_language();
        $languageInfo = LanguageController::getLanguageInfo($language);
        
        if (!$languageInfo) {
            return $language;
        }

        return $native ? $languageInfo['native_name'] : $languageInfo['name'];
    }
}

if (!function_exists('detect_browser_language')) {
    /**
     * Detectar idioma del navegador
     * 
     * @return string
     */
    function detect_browser_language(): string
    {
        $acceptLanguage = $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '';
        
        if (empty($acceptLanguage)) {
            return 'es';
        }

        // Parsear Accept-Language header
        $languages = [];
        $acceptLanguageParts = explode(',', $acceptLanguage);
        
        foreach ($acceptLanguageParts as $part) {
            $part = trim($part);
            if (strpos($part, ';') !== false) {
                list($language, $quality) = explode(';', $part);
                $quality = floatval(str_replace('q=', '', $quality));
            } else {
                $language = $part;
                $quality = 1.0;
            }
            
            // Extraer código de idioma (ej: 'en-US' -> 'en')
            $languageCode = strtolower(explode('-', $language)[0]);
            $languages[$languageCode] = $quality;
        }

        // Ordenar por calidad
        arsort($languages);

        // Buscar el primer idioma soportado
        $supportedLanguages = ['es', 'en', 'fr', 'pt'];
        foreach ($languages as $languageCode => $quality) {
            if (in_array($languageCode, $supportedLanguages)) {
                return $languageCode;
            }
        }

        return 'es';
    }
}

if (!function_exists('set_language_cookie')) {
    /**
     * Establecer cookie del idioma
     * 
     * @param string $languageCode
     * @param int $duration
     * @return void
     */
    function set_language_cookie(string $languageCode, int $duration = 30 * 24 * 60 * 60): void
    {
        $cookieOptions = [
            'expires' => time() + $duration,
            'path' => '/',
            'domain' => $_SERVER['HTTP_HOST'] ?? '',
            'secure' => isset($_SERVER['HTTPS']),
            'httponly' => false,
            'samesite' => 'Lax'
        ];

        setcookie(
            'app_language',
            $languageCode,
            $cookieOptions['expires'],
            $cookieOptions['path'],
            $cookieOptions['domain'],
            $cookieOptions['secure'],
            $cookieOptions['httponly']
        );

        $_COOKIE['app_language'] = $languageCode;
    }
}
