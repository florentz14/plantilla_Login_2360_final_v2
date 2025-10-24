<?php

declare(strict_types=1);

namespace App\Http\Core;

use Exception;

/**
 * Enhanced Session Management Class
 * 
 * Optimized session handling with:
 * - Improved security and performance
 * - Advanced flash message management
 * - CSRF protection
 * - Session data expiration
 * - Memory optimization
 * - Better error handling
 */
class Session
{
    // Session keys
    public const FLASH_KEY = '_flash_messages';
    public const CSRF_KEY = '_csrf_token';
    public const AUTH_KEY = 'auth_user';
    public const META_KEY = '_session_meta';
    public const EXPIRED_KEY = '_expired_data';
    
    // Additional session keys for consistency
    public const VALIDATION_ERRORS_KEY = '_validation_errors';
    public const OLD_INPUT_KEY = '_old_input';
    public const USER_ID_KEY = 'user_id';
    public const USER_EMAIL_KEY = 'user_email';
    public const USER_NAME_KEY = 'user_name';
    public const ERRORS_KEY = '_errors';
    public const IP_ADDRESS_KEY = 'ip_address';
    public const USER_AGENT_KEY = 'user_agent';

    // Session configuration
    private const DEFAULT_LIFETIME = 7200; // 2 hours
    private const REGENERATE_INTERVAL = 1800; // 30 minutes
    private const CSRF_LENGTH = 32;
    private const MAX_FLASH_MESSAGES = 50;

    private static ?self $instance = null;
    private bool $started = false;
    private bool $initialized = false;
    private array $flashMessages = [];
    private array $sessionCache = [];
    private bool $cacheEnabled = true;
    private int $lastCleanup = 0;
    private array $meta = [];

    private function __construct()
    {
        $this->initializeSession();
    }

    /**
     * Initialize session with optimized settings
     */
    private function initializeSession(): void
    {
        // Verificar si ya hay una sesión activa
        if (session_status() === PHP_SESSION_ACTIVE) {
            $this->started = true;
            $this->loadSessionData();
            
            // Solo inicializar datos si no están ya inicializados
            if (!$this->initialized) {
                $this->initializeSessionData();
                $this->initialized = true;
            }
            return;
        }

        // Si no hay sesión activa, intentar iniciar una nueva
        // Esto puede pasar si la sesión se perdió o no se inició correctamente
        try {
            $this->startSession();
            $this->loadSessionData();
            
            if (!$this->initialized) {
                $this->initializeSessionData();
                $this->initialized = true;
            }
        } catch (Exception $e) {
            error_log("Failed to start session: " . $e->getMessage());
            $this->started = false;
        }
    }

    /**
     * Configure session parameters for security and performance
     */
    private function configureSession(): void
    {
        if (headers_sent()) {
            $this->setDefaultSessionParams();
            return;
        }

        $config = $this->getSessionConfig();
        
        // Set session name
        session_name($config['name']);

        // Configure cookie parameters
        session_set_cookie_params([
            'lifetime' => $config['lifetime'],
            'path' => $config['path'],
            'domain' => $config['domain'],
            'secure' => $config['secure'],
            'httponly' => $config['httponly'],
            'samesite' => $config['samesite']
        ]);

        // Set session options
        $this->setSessionOptions($config);
    }

    /**
     * Get session configuration from container or use defaults
     */
    private function getSessionConfig(): array
    {
        $defaults = [
            'name' => 'PHPSESSID', // Usar el nombre por defecto de PHP
            'lifetime' => self::DEFAULT_LIFETIME,
            'path' => '/',
            'domain' => $this->getDomain(),
            'secure' => $this->isHttps(),
            'httponly' => true,
            'samesite' => 'Lax',
            'save_path' => session_save_path(),
            'gc_maxlifetime' => self::DEFAULT_LIFETIME,
            'gc_probability' => 1,
            'gc_divisor' => 100,
            'use_strict_mode' => 1,
            'use_only_cookies' => 1,
            'cookie_lifetime' => self::DEFAULT_LIFETIME,
        ];

        // Try to get configuration from container
        if (class_exists('App\Http\Core\Container')) {
            try {
                $container = \App\Http\Core\Container::getInstance();
                $sessionConfig = $container->get('session_config');
                return array_merge($defaults, $sessionConfig);
            } catch (Exception $e) {
                // Use defaults if container config fails
            }
        }

        return $defaults;
    }

    /**
     * Set session options
     */
    private function setSessionOptions(array $config): void
    {
        $options = [
            'session.use_strict_mode' => $config['use_strict_mode'],
            'session.use_only_cookies' => $config['use_only_cookies'],
            'session.gc_maxlifetime' => $config['gc_maxlifetime'],
            'session.gc_probability' => is_array($config['gc_probability']) ? $config['gc_probability'][0] : $config['gc_probability'],
            'session.gc_divisor' => is_array($config['gc_probability']) ? $config['gc_probability'][1] : $config['gc_divisor'],
            'session.cookie_lifetime' => $config['cookie_lifetime'],
            'session.cookie_secure' => $config['secure'] ? '1' : '0',
            'session.cookie_httponly' => $config['httponly'] ? '1' : '0',
            'session.cookie_samesite' => $config['samesite'],
            'session.save_path' => $config['save_path'],
        ];

        foreach ($options as $option => $value) {
            ini_set($option, (string)$value);
        }
    }

    /**
     * Start the session
     */
    private function startSession(): void
    {
        // Verificar si hay una cookie de sesión existente
        $sessionName = session_name();
        if (isset($_COOKIE[$sessionName])) {
            session_id($_COOKIE[$sessionName]);
        }
        
        if (!session_start()) {
            throw new Exception('Failed to start session');
        }
        
        $this->started = true;
        $this->loadSessionData();
    }

    /**
     * Load session data into cache
     */
    private function loadSessionData(): void
    {
        // Sincronizar con la sesión nativa de PHP
        if (session_status() === PHP_SESSION_ACTIVE && isset($_SESSION)) {
            if ($this->cacheEnabled) {
                $this->sessionCache = $_SESSION;
            }
        }
    }

    /**
     * Initialize session data structures
     */
    private function initializeSessionData(): void
    {
        // Initialize flash messages
        if (!isset($_SESSION[self::FLASH_KEY])) {
            $_SESSION[self::FLASH_KEY] = [
                'new' => [],
                'old' => []
            ];
        } else {
            // Move 'new' flash messages to 'old' and clear 'new'
            if (isset($_SESSION[self::FLASH_KEY]['new'])) {
                $_SESSION[self::FLASH_KEY]['old'] = $_SESSION[self::FLASH_KEY]['new'];
                $_SESSION[self::FLASH_KEY]['new'] = [];
            }
        }

        // Initialize CSRF token
        if (!isset($_SESSION[self::CSRF_KEY])) {
            $this->generateCsrfToken();
        }

        // Initialize session metadata
        if (!isset($_SESSION[self::META_KEY])) {
            $_SESSION[self::META_KEY] = [
                'created_at' => time(),
                'last_activity' => time(),
                'regenerated_at' => time(),
                'ip_address' => $this->getClientIp(),
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            ];
        }

        // Update last activity
        $this->updateLastActivity();

        // Regenerate session ID if needed
        $this->regenerateSessionIdIfNeeded();

        // Clean expired data
        $this->cleanExpiredData();
    }

    /**
     * Set default session parameters when headers are already sent
     */
    private function setDefaultSessionParams(): void
    {
        // Minimal configuration when headers are already sent
        ini_set('session.use_only_cookies', '1');
        ini_set('session.use_strict_mode', '1');
        ini_set('session.gc_maxlifetime', (string)self::DEFAULT_LIFETIME);
    }

    /**
     * Get domain from HTTP_HOST
     */
    private function getDomain(): string
    {
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        return explode(':', $host)[0]; // Remove port if present
    }

    /**
     * Get client IP address
     */
    private function getClientIp(): string
    {
        $ipKeys = ['HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'HTTP_CLIENT_IP', 'REMOTE_ADDR'];
        
        foreach ($ipKeys as $key) {
            if (!empty($_SERVER[$key])) {
                $ip = $_SERVER[$key];
                // Handle comma-separated IPs (from proxies)
                if (strpos($ip, ',') !== false) {
                    $ip = trim(explode(',', $ip)[0]);
                }
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
            }
        }
        
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    /**
     * Update last activity timestamp
     */
    private function updateLastActivity(): void
    {
        if (isset($_SESSION[self::META_KEY])) {
            $_SESSION[self::META_KEY]['last_activity'] = time();
        }
    }

    /**
     * Regenerate session ID if needed
     */
    private function regenerateSessionIdIfNeeded(): void
    {
        // DESHABILITAR COMPLETAMENTE la regeneración automática para debugging
        // Esto puede estar causando que se pierdan los datos de sesión
        return;
    }

    /**
     * Regenerate session ID
     */
    private function regenerateSessionId(): void
    {
        if (session_regenerate_id(true)) {
            if (isset($_SESSION[self::META_KEY])) {
                $_SESSION[self::META_KEY]['regenerated_at'] = time();
            }
            // Regenerate CSRF token when session is regenerated
            $this->generateCsrfToken();
        }
    }

    /**
     * Clean expired session data
     */
    private function cleanExpiredData(): void
    {
        $now = time();
        
        // Only clean every 5 minutes to avoid performance impact
        if ($now - $this->lastCleanup < 300) {
            return;
        }

        $cleaned = 0;
        foreach ($_SESSION as $key => $value) {
            if (is_array($value) && isset($value['expires_at'])) {
                if ($now > $value['expires_at']) {
                    unset($_SESSION[$key]);
                    $cleaned++;
                }
            }
        }

        $this->lastCleanup = $now;
        
        if ($cleaned > 0) {
            error_log("Cleaned {$cleaned} expired session entries");
        }
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Start session with custom options
     */
    public function start(array $options = []): void
    {
        if ($this->started) {
            return;
        }

        $this->configureSession();
        $this->startSession();
        $this->initializeSessionData();
    }

    /**
     * Enable or disable session caching
     */
    public function setCacheEnabled(bool $enabled): void
    {
        $this->cacheEnabled = $enabled;
        if ($enabled && $this->started) {
            $this->loadSessionData();
        }
    }

    /**
     * Check if session is started
     */
    public function isStarted(): bool
    {
        return $this->started || session_status() === PHP_SESSION_ACTIVE;
    }

    /**
     * Get session ID
     */
    public function getId(): string
    {
        return session_id();
    }

    /**
     * Regenerate session ID
     */
    public function regenerate(bool $deleteOldSession = true): bool
    {
        if (!$this->started) {
            return false;
        }

        $result = session_regenerate_id($deleteOldSession);
        if ($result && isset($_SESSION[self::META_KEY])) {
            $_SESSION[self::META_KEY]['regenerated_at'] = time();
        }
        return $result;
    }

    /**
     * Set session value with optional caching
     */
    public function set(string $key, $value): void
    {
        $_SESSION[$key] = $value;
        
        if ($this->cacheEnabled) {
            $this->sessionCache[$key] = $value;
        }
    }

    /**
     * Check if session key exists with caching
     */
    public function has(string $key): bool
    {
        if ($this->cacheEnabled && array_key_exists($key, $this->sessionCache)) {
            return true;
        }
        
        return session_status() === PHP_SESSION_ACTIVE && isset($_SESSION) && array_key_exists($key, $_SESSION);
    }

    /**
     * Get session value with caching
     */
    public function get(string $key, $default = null)
    {
        if ($this->cacheEnabled && array_key_exists($key, $this->sessionCache)) {
            return $this->sessionCache[$key];
        }
        
        if (session_status() === PHP_SESSION_ACTIVE && isset($_SESSION) && array_key_exists($key, $_SESSION)) {
            $value = $_SESSION[$key];
            if ($this->cacheEnabled) {
                $this->sessionCache[$key] = $value;
            }
            return $value;
        }
        
        return $default;
    }

    /**
     * Remove session key
     */
    public function remove(string $key): void
    {
        unset($_SESSION[$key]);
        
        if ($this->cacheEnabled) {
            unset($this->sessionCache[$key]);
        }
    }

    /**
     * Generate CSRF token
     */
    public function generateCsrfToken(): string
    {
        $token = bin2hex(random_bytes(self::CSRF_LENGTH));
        $this->set(self::CSRF_KEY, $token);
        return $token;
    }

    /**
     * Regenerate the CSRF token
     */
    public function regenerateCsrfToken(): string
    {
        return $this->generateCsrfToken();
    }

    /**
     * Get or generate CSRF token
     */
    public function getOrGenerateCsrfToken(): string
    {
        $token = $this->get(self::CSRF_KEY, '');
        if (empty($token)) {
            $token = $this->generateCsrfToken();
        }
        return $token;
    }

    /**
     * Get current CSRF token
     */
    public function csrfToken(): string
    {
        return $this->get(self::CSRF_KEY, '');
    }

    /**
     * Validate CSRF token
     */
    public function validateCsrfToken(string $token): bool
    {
        $sessionToken = $this->get(self::CSRF_KEY, '');
        return !empty($sessionToken) && hash_equals($sessionToken, $token);
    }

    /**
     * Get CSRF token field for forms
     */
    public function csrfField(): string
    {
        $token = $this->csrfToken();
        return sprintf(
            '<input type="hidden" name="_token" value="%s">',
            htmlspecialchars($token, ENT_QUOTES, 'UTF-8')
        );
    }

    /**
     * Clear all session data
     */
    public function clear(): void
    {
        session_unset();
        $_SESSION = [];
        
        if ($this->cacheEnabled) {
            $this->sessionCache = [];
        }
    }

    /**
     * Get the current user or a user attribute
     */
    public function user(?string $key = null)
    {
        $user = $this->get(self::AUTH_KEY);
        
        if ($user === null) {
            return null;
        }

        if ($key === null) {
            return $user;
        }

        return $user[$key] ?? null;
    }

    /**
     * Check if a user is logged in
     */
    public function isLoggedIn(): bool
    {
        return $this->has(self::AUTH_KEY);
    }

    /**
     * Log in a user
     */
    public function login(array $user): void
    {
        $this->set(self::AUTH_KEY, $user);
        $this->updateLastActivity();
    }

    /**
     * Log out the current user
     */
    public function logout(): void
    {
        $this->remove(self::AUTH_KEY);
        $this->clearFlash();
    }

    /**
     * Get a flash message and remove it
     */
    public function getFlash(string $key, $default = null)
    {
        $flashData = $this->get(self::FLASH_KEY, []);

        // First check 'old' messages (from previous request)
        if (isset($flashData['old'][$key])) {
            $value = $flashData['old'][$key];
            unset($flashData['old'][$key]);
            $this->set(self::FLASH_KEY, $flashData);
            return $value;
        }

        // Then check 'new' messages (from current request)
        if (isset($flashData['new'][$key])) {
            $value = $flashData['new'][$key];
            unset($flashData['new'][$key]);
            $this->set(self::FLASH_KEY, $flashData);
            return $value;
        }

        return $default;
    }

    /**
     * Set a flash message with size limit
     */
    public function setFlash(string $key, $value): void
    {
        $flashData = $this->get(self::FLASH_KEY, ['new' => [], 'old' => []]);
        
        // Asegurar que flashData tenga la estructura correcta
        if (!is_array($flashData)) {
            $flashData = ['new' => [], 'old' => []];
        }
        
        if (!isset($flashData['new']) || !is_array($flashData['new'])) {
            $flashData['new'] = [];
        }
        
        if (!isset($flashData['old']) || !is_array($flashData['old'])) {
            $flashData['old'] = [];
        }
        
        // Limit flash messages to prevent memory issues
        if (count($flashData['new']) >= self::MAX_FLASH_MESSAGES) {
            array_shift($flashData['new']);
        }
        
        $flashData['new'][$key] = $value;
        $this->set(self::FLASH_KEY, $flashData);
    }

    /**
     * Check if a flash message exists
     */
    public function hasFlash(string $key): bool
    {
        $flashData = $this->get(self::FLASH_KEY, []);
        return isset($flashData['old'][$key]) || isset($flashData['new'][$key]);
    }

    /**
     * Get all flash messages
     */
    public function getAllFlash(): array
    {
        $flashData = $this->get(self::FLASH_KEY, []);
        return array_merge($flashData['old'] ?? [], $flashData['new'] ?? []);
    }

    /**
     * Clear all flash messages
     */
    public function clearFlash(): void
    {
        $this->set(self::FLASH_KEY, ['new' => [], 'old' => []]);
    }

    /**
     * Set multiple flash messages at once
     */
    public function setManyFlash(array $messages): void
    {
        $flashData = $this->get(self::FLASH_KEY, ['new' => [], 'old' => []]);
        
        // Asegurar que flashData tenga la estructura correcta
        if (!is_array($flashData)) {
            $flashData = ['new' => [], 'old' => []];
        }
        
        if (!isset($flashData['new']) || !is_array($flashData['new'])) {
            $flashData['new'] = [];
        }
        
        if (!isset($flashData['old']) || !is_array($flashData['old'])) {
            $flashData['old'] = [];
        }
        
        foreach ($messages as $key => $value) {
            if (count($flashData['new']) >= self::MAX_FLASH_MESSAGES) {
                break;
            }
            $flashData['new'][$key] = $value;
        }
        
        $this->set(self::FLASH_KEY, $flashData);
    }

    /**
     * Get multiple session values at once
     */
    public function getMany(array $keys): array
    {
        $result = [];
        foreach ($keys as $key) {
            $result[$key] = $this->get($key);
        }
        return $result;
    }

    /**
     * Set multiple session values at once
     */
    public function setMany(array $data): void
    {
        foreach ($data as $key => $value) {
            $this->set($key, $value);
        }
    }

    /**
     * Remove multiple session keys
     */
    public function removeMany(array $keys): void
    {
        foreach ($keys as $key) {
            $this->remove($key);
        }
    }

    /**
     * Check if multiple keys exist
     */
    public function hasMany(array $keys): bool
    {
        foreach ($keys as $key) {
            if (!$this->has($key)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Get all session data
     */
    public function all(): array
    {
        return $_SESSION ?? [];
    }

    /**
     * Check if session is empty
     */
    public function isEmpty(): bool
    {
        return empty($_SESSION);
    }

    /**
     * Get session size
     */
    public function count(): int
    {
        return count($_SESSION ?? []);
    }

    /**
     * Set session data with expiration
     */
    public function setWithExpiration(string $key, $value, int $seconds): void
    {
        $this->set($key, [
            'value' => $value,
            'expires_at' => time() + $seconds
        ]);
    }

    /**
     * Get session data with expiration check
     */
    public function getWithExpiration(string $key, $default = null)
    {
        $data = $this->get($key);

        if (is_array($data) && isset($data['expires_at'])) {
            if (time() > $data['expires_at']) {
                $this->remove($key);
                return $default;
            }
            return $data['value'];
        }

        return $data ?? $default;
    }

    /**
     * Clean expired session data manually
     */
    public function cleanExpired(): int
    {
        return $this->cleanExpiredData();
    }

    /**
     * Get session statistics
     */
    public function getStats(): array
    {
        $meta = $this->get(self::META_KEY, []);
        
        return [
            'id' => $this->getId(),
            'started' => $this->isStarted(),
            'initialized' => $this->initialized,
            'count' => $this->count(),
            'empty' => $this->isEmpty(),
            'has_user' => $this->isLoggedIn(),
            'has_csrf' => $this->has(self::CSRF_KEY),
            'flash_count' => count($this->getAllFlash()),
            'cache_enabled' => $this->cacheEnabled,
            'cache_size' => count($this->sessionCache),
            'created_at' => $meta['created_at'] ?? 0,
            'last_activity' => $meta['last_activity'] ?? 0,
            'regenerated_at' => $meta['regenerated_at'] ?? 0,
            'user_agent' => $meta['user_agent'] ?? null,
            'ip_address' => $meta['ip_address'] ?? null,
            'session_lifetime' => self::DEFAULT_LIFETIME,
            'regenerate_interval' => self::REGENERATE_INTERVAL,
        ];
    }

    /**
     * Destroy session completely
     */
    public function destroy(): bool
    {
        if (!$this->started) {
            return false;
        }

        $this->clear();
        $result = session_destroy();
        $this->started = false;
        $this->initialized = false;
        
        if ($this->cacheEnabled) {
            $this->sessionCache = [];
        }
        
        // Limpiar la cookie de sesión
        $this->clearSessionCookie();
        
        return $result;
    }

    /**
     * Clear session cookie
     */
    private function clearSessionCookie(): void
    {
        $config = $this->getSessionConfig();
        $name = $config['name'];
        $path = $config['path'];
        $domain = $config['domain'] ?? '';
        $secure = $config['secure'];
        $httponly = $config['httponly'];
        
        // Establecer la cookie con fecha de expiración en el pasado
        setcookie($name, '', time() - 3600, $path, $domain, $secure, $httponly);
    }

    /**
     * Restart session
     */
    public function restart(): bool
    {
        if ($this->started) {
            $this->destroy();
        }
        
        $this->initializeSession();
        return $this->isStarted();
    }

    /**
     * Check if HTTPS is enabled
     */
    private function isHttps(): bool
    {
        return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
            (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') ||
            (isset($_SERVER['HTTP_X_FORWARDED_SSL']) && $_SERVER['HTTP_X_FORWARDED_SSL'] === 'on');
    }

    /**
     * Get session metadata
     */
    public function getMeta(): array
    {
        return $this->get(self::META_KEY, []);
    }

    /**
     * Update session metadata
     */
    public function updateMeta(array $data): void
    {
        $meta = $this->get(self::META_KEY, []);
        $meta = array_merge($meta, $data);
        $this->set(self::META_KEY, $meta);
    }

    /**
     * Check if session is valid (not expired, correct IP, etc.)
     */
    public function isValid(): bool
    {
        if (!$this->started) {
            return false;
        }

        $meta = $this->getMeta();
        
        // Check if session is expired
        if (isset($meta['last_activity'])) {
            $maxLifetime = self::DEFAULT_LIFETIME;
            if (time() - $meta['last_activity'] > $maxLifetime) {
                return false;
            }
        }

        // Check IP address (optional security feature)
        if (isset($meta['ip_address'])) {
            $currentIp = $this->getClientIp();
            if ($meta['ip_address'] !== $currentIp) {
                return false;
            }
        }

        return true;
    }

    /**
     * Refresh session (update last activity)
     */
    public function refresh(): void
    {
        $this->updateLastActivity();
    }

    // Prevent cloning and unserialization
    private function __clone() {}
    public function __wakeup() {}
}
