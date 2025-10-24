<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Core\Session;

/**
 * Controlador para el manejo de idiomas de la aplicación
 * 
 * @version 1.0.0
 * @author Sistema de Gestión
 */
class LanguageController
{
    /**
     * Idiomas soportados por la aplicación
     */
    private const SUPPORTED_LANGUAGES = [
        'es' => [
            'code' => 'es',
            'name' => 'Español',
            'native_name' => 'Español',
            'country' => 'España',
            'flag' => '🇪🇸',
            'locale' => 'es_ES',
            'direction' => 'ltr'
        ],
        'en' => [
            'code' => 'en',
            'name' => 'English',
            'native_name' => 'English',
            'country' => 'United States',
            'flag' => '🇺🇸',
            'locale' => 'en_US',
            'direction' => 'ltr'
        ],
        'fr' => [
            'code' => 'fr',
            'name' => 'Français',
            'native_name' => 'Français',
            'country' => 'France',
            'flag' => '🇫🇷',
            'locale' => 'fr_FR',
            'direction' => 'ltr'
        ],
        'pt' => [
            'code' => 'pt',
            'name' => 'Português',
            'native_name' => 'Português',
            'country' => 'Brasil',
            'flag' => '🇧🇷',
            'locale' => 'pt_BR',
            'direction' => 'ltr'
        ]
    ];

    /**
     * Idioma por defecto
     */
    private const DEFAULT_LANGUAGE = 'es';

    /**
     * Nombre de la cookie para el idioma
     */
    private const LANGUAGE_COOKIE_NAME = 'app_language';

    /**
     * Duración de la cookie (30 días)
     */
    private const COOKIE_DURATION = 30 * 24 * 60 * 60; // 30 días en segundos

    /**
     * Cambiar el idioma de la aplicación
     * 
     * @return void
     */
    public function changeLanguage(): void
    {
        try {
            // Obtener el idioma solicitado
            $languageCode = $_POST['language'] ?? $_GET['language'] ?? '';
            
            // Validar que el idioma esté soportado
            if (!isset(self::SUPPORTED_LANGUAGES[$languageCode])) {
                $this->sendJsonError('Idioma no soportado', 400);
                return;
            }

            // Obtener información del idioma
            $language = self::SUPPORTED_LANGUAGES[$languageCode];
            
            // Establecer la cookie del idioma
            $this->setLanguageCookie($languageCode);
            
            // Actualizar la sesión del usuario si está logueado
            $this->updateUserLanguage($languageCode);
            
            // Configurar el locale del sistema
            $this->setSystemLocale($language['locale']);
            
            // Respuesta exitosa
            $this->sendJsonSuccess([
                'message' => 'Idioma cambiado exitosamente',
                'language' => $language,
                'redirect_url' => $_POST['redirect_url'] ?? $_GET['redirect_url'] ?? '/'
            ]);

        } catch (\Exception $e) {
            // Log del error
            error_log("Error al cambiar idioma: " . $e->getMessage());
            
            $this->sendJsonError('Error interno del servidor', 500);
        }
    }

    /**
     * Obtener el idioma actual
     * 
     * @return void
     */
    public function getCurrentLanguage(): void
    {
        try {
            $currentLanguage = $this->getCurrentLanguageCode();
            $language = self::SUPPORTED_LANGUAGES[$currentLanguage];
            
            $this->sendJsonSuccess([
                'current_language' => $language,
                'available_languages' => array_values(self::SUPPORTED_LANGUAGES)
            ]);

        } catch (\Exception $e) {
            $this->sendJsonError('Error al obtener el idioma actual', 500);
        }
    }

    /**
     * Obtener todos los idiomas disponibles
     * 
     * @return void
     */
    public function getAvailableLanguages(): void
    {
        try {
            $this->sendJsonSuccess([
                'languages' => array_values(self::SUPPORTED_LANGUAGES),
                'default_language' => self::DEFAULT_LANGUAGE
            ]);

        } catch (\Exception $e) {
            $this->sendJsonError('Error al obtener idiomas disponibles', 500);
        }
    }

    /**
     * Detectar idioma del navegador
     * 
     * @return void
     */
    public function detectBrowserLanguage(): void
    {
        try {
            $detectedLanguage = $this->detectLanguageFromBrowser();
            
            $this->sendJsonSuccess([
                'detected_language' => $detectedLanguage,
                'is_supported' => isset(self::SUPPORTED_LANGUAGES[$detectedLanguage])
            ]);

        } catch (\Exception $e) {
            $this->sendJsonError('Error al detectar idioma del navegador', 500);
        }
    }

    /**
     * Establecer cookie del idioma
     * 
     * @param string $languageCode
     * @return void
     */
    private function setLanguageCookie(string $languageCode): void
    {
        // Configurar la cookie
        $cookieOptions = [
            'expires' => time() + self::COOKIE_DURATION,
            'path' => '/',
            'domain' => $_SERVER['HTTP_HOST'] ?? '',
            'secure' => isset($_SERVER['HTTPS']),
            'httponly' => false, // Permitir acceso desde JavaScript
            'samesite' => 'Lax'
        ];

        // Establecer la cookie
        setcookie(
            self::LANGUAGE_COOKIE_NAME,
            $languageCode,
            $cookieOptions['expires'],
            $cookieOptions['path'],
            $cookieOptions['domain'],
            $cookieOptions['secure'],
            $cookieOptions['httponly']
        );

        // También establecer en $_COOKIE para acceso inmediato
        $_COOKIE[self::LANGUAGE_COOKIE_NAME] = $languageCode;
    }

    /**
     * Obtener el código del idioma actual
     * 
     * @return string
     */
    private function getCurrentLanguageCode(): string
    {
        // 1. Verificar cookie
        if (isset($_COOKIE[self::LANGUAGE_COOKIE_NAME])) {
            $cookieLanguage = $_COOKIE[self::LANGUAGE_COOKIE_NAME];
            if (isset(self::SUPPORTED_LANGUAGES[$cookieLanguage])) {
                return $cookieLanguage;
            }
        }

        // 2. Verificar sesión de usuario
        $session = Session::getInstance();
        if ($session->isLoggedIn()) {
            $user = $session->user();
            if ($user && isset($user['idioma'])) {
                $userLanguage = $user['idioma'];
                if (isset(self::SUPPORTED_LANGUAGES[$userLanguage])) {
                    return $userLanguage;
                }
            }
        }

        // 3. Detectar del navegador
        $browserLanguage = $this->detectLanguageFromBrowser();
        if (isset(self::SUPPORTED_LANGUAGES[$browserLanguage])) {
            return $browserLanguage;
        }

        // 4. Usar idioma por defecto
        return self::DEFAULT_LANGUAGE;
    }

    /**
     * Detectar idioma del navegador
     * 
     * @return string
     */
    private function detectLanguageFromBrowser(): string
    {
        $acceptLanguage = $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '';
        
        if (empty($acceptLanguage)) {
            return self::DEFAULT_LANGUAGE;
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
        foreach ($languages as $languageCode => $quality) {
            if (isset(self::SUPPORTED_LANGUAGES[$languageCode])) {
                return $languageCode;
            }
        }

        return self::DEFAULT_LANGUAGE;
    }

    /**
     * Actualizar idioma del usuario en la sesión
     * 
     * @param string $languageCode
     * @return void
     */
    private function updateUserLanguage(string $languageCode): void
    {
        $session = Session::getInstance();
        
        if ($session->isLoggedIn()) {
            $user = $session->user();
            if ($user) {
                $user['idioma'] = $languageCode;
                $session->login($user); // Actualizar la sesión del usuario
            }
        }
    }

    /**
     * Configurar locale del sistema
     * 
     * @param string $locale
     * @return void
     */
    private function setSystemLocale(string $locale): void
    {
        // Establecer locale para fechas, números, etc.
        if (function_exists('setlocale')) {
            setlocale(LC_TIME, $locale . '.UTF-8', $locale);
            setlocale(LC_NUMERIC, $locale . '.UTF-8', $locale);
        }

        // Configurar zona horaria según el idioma
        $timezones = [
            'es' => 'Europe/Madrid',
            'en' => 'America/New_York',
            'fr' => 'Europe/Paris',
            'pt' => 'America/Sao_Paulo'
        ];

        $timezone = $timezones[$locale] ?? 'UTC';
        date_default_timezone_set($timezone);
    }

    /**
     * Enviar respuesta JSON exitosa
     * 
     * @param array $data
     * @param int $statusCode
     * @return void
     */
    private function sendJsonSuccess(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'data' => $data,
            'timestamp' => date('c')
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Enviar respuesta JSON de error
     * 
     * @param string $message
     * @param int $statusCode
     * @return void
     */
    private function sendJsonError(string $message, int $statusCode = 400): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'error' => [
                'message' => $message,
                'code' => $statusCode
            ],
            'timestamp' => date('c')
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Middleware para establecer el idioma en cada request
     * 
     * @return void
     */
    public static function setLanguageMiddleware()
    {
        $controller = new self();
        $languageCode = $controller->getCurrentLanguageCode();
        $language = self::SUPPORTED_LANGUAGES[$languageCode];
        
        // Establecer el locale del sistema
        $controller->setSystemLocale($language['locale']);
        
        // Hacer disponible el idioma actual globalmente
        $GLOBALS['current_language'] = $language;
        $GLOBALS['language_code'] = $languageCode;
    }

    /**
     * Obtener texto traducido desde archivos de idioma
     * 
     * @param string $key Clave de traducción (ej: 'messages.welcome' o 'welcome')
     * @param array $params Parámetros para reemplazar
     * @param string|null $language Idioma específico
     * @return string
     */
    public static function translate(string $key, array $params = [], ?string $language = null): string
    {
        $locale = $language ?? get_current_language();
        
        // Cargar traducciones del archivo
        $translations = self::loadTranslations($locale);
        
        // Buscar la traducción
        $translation = self::getNestedTranslation($translations, $key);
        
        if ($translation === null) {
            // Si no se encuentra, devolver la clave
            return $key;
        }
        
        // Reemplazar parámetros
        return self::replaceParameters($translation, $params);
    }

    /**
     * Traducción con pluralización
     * 
     * @param string $key
     * @param int $number
     * @param array $params
     * @param string|null $language
     * @return string
     */
    public static function translateChoice(string $key, int $number, array $params = [], ?string $language = null): string
    {
        $translation = self::translate($key, $params, $language);
        
        // Por ahora, implementación simple de pluralización
        // En el futuro se puede expandir con reglas más complejas
        if ($number === 1) {
            return $translation;
        }
        
        // Buscar versión plural
        $pluralKey = $key . '_plural';
        $pluralTranslation = self::translate($pluralKey, $params, $language);
        
        if ($pluralTranslation !== $pluralKey) {
            return $pluralTranslation;
        }
        
        return $translation;
    }

    /**
     * Verificar si existe una traducción
     * 
     * @param string $key
     * @param string|null $language
     * @return bool
     */
    public static function translationExists(string $key, ?string $language = null): bool
    {
        $locale = $language ?? get_current_language();
        $translations = self::loadTranslations($locale);
        
        return self::getNestedTranslation($translations, $key) !== null;
    }

    /**
     * Cargar traducciones desde archivos
     * 
     * @param string $locale
     * @return array
     */
    private static function loadTranslations(string $locale): array
    {
        static $cache = [];
        
        // Verificar cache
        if (isset($cache[$locale])) {
            return $cache[$locale];
        }
        
        $translations = [];
        
        // Cargar archivo principal de mensajes
        $messagesFile = __DIR__ . '/../../../../lang/' . $locale . '/messages.php';
        
        if (file_exists($messagesFile)) {
            $messages = require $messagesFile;
            if (is_array($messages)) {
                $translations = array_merge($translations, $messages);
            }
        }
        
        // Cachear traducciones
        $cache[$locale] = $translations;
        
        return $translations;
    }

    /**
     * Obtener traducción anidada usando notación de punto
     * 
     * @param array $translations
     * @param string $key
     * @return string|null
     */
    private static function getNestedTranslation(array $translations, string $key): ?string
    {
        if (strpos($key, '.') === false) {
            return $translations[$key] ?? null;
        }
        
        $keys = explode('.', $key);
        $value = $translations;
        
        foreach ($keys as $k) {
            if (!is_array($value) || !isset($value[$k])) {
                return null;
            }
            $value = $value[$k];
        }
        
        return is_string($value) ? $value : null;
    }

    /**
     * Reemplazar parámetros en la traducción
     * 
     * @param string $translation
     * @param array $params
     * @return string
     */
    private static function replaceParameters(string $translation, array $params): string
    {
        if (empty($params)) {
            return $translation;
        }
        
        foreach ($params as $key => $value) {
            $translation = str_replace(':' . $key, (string) $value, $translation);
        }
        
        return $translation;
    }

    /**
     * Verificar si un idioma está soportado
     * 
     * @param string $languageCode
     * @return bool
     */
    public static function isLanguageSupported(string $languageCode): bool
    {
        return isset(self::SUPPORTED_LANGUAGES[$languageCode]);
    }

    /**
     * Obtener información de un idioma
     * 
     * @param string $languageCode
     * @return array|null
     */
    public static function getLanguageInfo(string $languageCode): ?array
    {
        return self::SUPPORTED_LANGUAGES[$languageCode] ?? null;
    }
}
