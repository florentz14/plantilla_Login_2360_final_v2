<?php

namespace App\Http\Core;

use Dotenv\Dotenv;
use Dotenv\Exception\InvalidPathException;

class Config
{
    private static $instance = null;
    private $config = [];

    private function __construct()
    {
        $this->loadEnvironment();
        $this->loadConfigFiles();
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function loadEnvironment(): void
    {
        try {
            // Load environment variables if not already loaded by bootstrap
            if (!isset($_ENV['APP_ENV'])) {
                $dotenv = Dotenv::createImmutable(dirname(__DIR__, 3));
                $dotenv->load();
            }

            // Set required environment variables with defaults if not set
            $required = [
                'APP_ENV' => 'production',
                'DB_CONNECTION' => 'mysql',
                'DB_HOST' => '127.0.0.1',
                'DB_DATABASE' => 'ejercicios_clase20250826_v1',
                'DB_USERNAME' => 'root',
                'DB_PASSWORD' => 'root',
                'DB_PORT' => '8889',
                'DB_SOCKET' => '/Applications/MAMP/tmp/mysql/mysql.sock',
            ];

            foreach ($required as $key => $default) {
                if (!isset($_ENV[$key])) {
                    $_ENV[$key] = $default;
                }
            }
        } catch (InvalidPathException $e) {
            throw new \RuntimeException('No .env file found. Please create one from .env.example');
        }
    }

    private function loadConfigFiles(): void
    {
        $configPath = dirname(__DIR__, 3) . '/config/';

        // Load all PHP files from the config directory
        foreach (glob($configPath . '*.php') as $file) {
            $key = basename($file, '.php');
            $this->config[$key] = require $file;
        }

        // Backward compatibility with old constants
        $this->config['app'] = array_merge($this->config['app'] ?? [], [
            'name' => defined('APP_NAME') ? APP_NAME : ($_ENV['APP_NAME'] ?? 'Login 2360'),
            'env' => defined('APP_ENV') ? APP_ENV : ($_ENV['APP_ENV'] ?? 'production'),
            'debug' => defined('APP_DEBUG') ? APP_DEBUG : (bool) ($_ENV['APP_DEBUG'] ?? false),
            'timezone' => defined('APP_TIMEZONE') ? APP_TIMEZONE : ($_ENV['APP_TIMEZONE'] ?? 'UTC'),
        ]);
    }

    public function get(string $key, $default = null)
    {
        $keys = explode('.', $key);
        $value = $this->config;

        foreach ($keys as $nestedKey) {
            if (is_array($value) && array_key_exists($nestedKey, $value)) {
                $value = $value[$nestedKey];
            } else {
                return $default;
            }
        }

        return $value;
    }

    public function env(string $key, $default = null)
    {
        $value = $_ENV[$key] ?? $default;

        return match (strtolower($value)) {
            'true', '(true)' => true,
            'false', '(false)' => false,
            'empty', '(empty)' => '',
            'null', '(null)' => null,
            default => $value,
        };
    }

    public function all(): array
    {
        return $this->config;
    }

    /**
     * Set a configuration value
     */
    public function set(string $key, $value): void
    {
        $keys = explode('.', $key);
        $config = &$this->config;

        foreach ($keys as $nestedKey) {
            if (!isset($config[$nestedKey]) || !is_array($config[$nestedKey])) {
                $config[$nestedKey] = [];
            }
            $config = &$config[$nestedKey];
        }

        $config = $value;
    }

    /**
     * Check if a configuration key exists
     */
    public function has(string $key): bool
    {
        $keys = explode('.', $key);
        $value = $this->config;

        foreach ($keys as $nestedKey) {
            if (!is_array($value) || !array_key_exists($nestedKey, $value)) {
                return false;
            }
            $value = $value[$nestedKey];
        }

        return true;
    }

    /**
     * Get configuration with type casting
     */
    public function getAs(string $key, string $type, $default = null)
    {
        $value = $this->get($key, $default);

        return match (strtolower($type)) {
            'string' => (string) $value,
            'int', 'integer' => (int) $value,
            'float', 'double' => (float) $value,
            'bool', 'boolean' => (bool) $value,
            'array' => (array) $value,
            'object' => (object) $value,
            default => $value,
        };
    }

    /**
     * Get boolean configuration value
     */
    public function getBool(string $key, bool $default = false): bool
    {
        return $this->getAs($key, 'bool', $default);
    }

    /**
     * Get integer configuration value
     */
    public function getInt(string $key, int $default = 0): int
    {
        return $this->getAs($key, 'int', $default);
    }

    /**
     * Get string configuration value
     */
    public function getString(string $key, string $default = ''): string
    {
        return $this->getAs($key, 'string', $default);
    }

    /**
     * Get array configuration value
     */
    public function getArray(string $key, array $default = []): array
    {
        return $this->getAs($key, 'array', $default);
    }

    /**
     * Merge configuration values
     */
    public function merge(string $key, array $values): void
    {
        $existing = $this->get($key, []);
        $merged = array_merge_recursive($existing, $values);
        $this->set($key, $merged);
    }

    /**
     * Get configuration for a specific environment
     */
    public function getForEnvironment(string $key, $default = null)
    {
        $env = $this->env('APP_ENV', 'production');
        $envKey = $key . '.' . $env;

        if ($this->has($envKey)) {
            return $this->get($envKey);
        }

        return $this->get($key, $default);
    }

    /**
     * Check if application is in debug mode
     */
    public function isDebug(): bool
    {
        return $this->getBool('app.debug', false);
    }

    /**
     * Check if application is in production
     */
    public function isProduction(): bool
    {
        return $this->env('APP_ENV', 'production') === 'production';
    }

    /**
     * Check if application is in development
     */
    public function isDevelopment(): bool
    {
        return $this->env('APP_ENV', 'production') === 'local';
    }

    /**
     * Get application name
     */
    public function getAppName(): string
    {
        return $this->getString('app.name', 'Laravel');
    }

    /**
     * Get application URL
     */
    public function getAppUrl(): string
    {
        return $this->getString('app.url', 'http://localhost');
    }

    /**
     * Get application timezone
     */
    public function getTimezone(): string
    {
        return $this->getString('app.timezone', 'UTC');
    }

    /**
     * Get database configuration
     */
    public function getDatabaseConfig(): array
    {
        return [
            'connection' => $this->env('DB_CONNECTION', 'mysql'),
            'host' => $this->env('DB_HOST', '127.0.0.1'),
            'port' => $this->env('DB_PORT', '3306'),
            'database' => $this->env('DB_DATABASE', ''),
            'username' => $this->env('DB_USERNAME', ''),
            'password' => $this->env('DB_PASSWORD', ''),
            'charset' => $this->env('DB_CHARSET', 'utf8mb4'),
            'collation' => $this->env('DB_COLLATION', 'utf8mb4_unicode_ci'),
            'prefix' => $this->env('DB_PREFIX', ''),
            'strict' => $this->getBool('database.strict', true),
            'engine' => $this->env('DB_ENGINE', null),
        ];
    }

    /**
     * Get mail configuration
     */
    public function getMailConfig(): array
    {
        return [
            'driver' => $this->env('MAIL_MAILER', 'smtp'),
            'host' => $this->env('MAIL_HOST', 'smtp.mailgun.org'),
            'port' => $this->env('MAIL_PORT', 587),
            'username' => $this->env('MAIL_USERNAME'),
            'password' => $this->env('MAIL_PASSWORD'),
            'encryption' => $this->env('MAIL_ENCRYPTION', 'tls'),
            'from' => [
                'address' => $this->env('MAIL_FROM_ADDRESS', 'hello@example.com'),
                'name' => $this->env('MAIL_FROM_NAME', 'Example'),
            ],
        ];
    }

    /**
     * Get cache configuration
     */
    public function getCacheConfig(): array
    {
        return [
            'default' => $this->env('CACHE_DRIVER', 'file'),
            'stores' => [
                'file' => [
                    'driver' => 'file',
                    'path' => $this->env('CACHE_PATH', dirname(__DIR__, 3) . '/storage/framework/cache/data'),
                ],
                'redis' => [
                    'driver' => 'redis',
                    'connection' => $this->env('CACHE_CONNECTION', 'default'),
                ],
            ],
        ];
    }

    /**
     * Get session configuration
     */
    public function getSessionConfig(): array
    {
        return [
            'driver' => $this->env('SESSION_DRIVER', 'file'),
            'lifetime' => $this->env('SESSION_LIFETIME', 120),
            'expire_on_close' => $this->getBool('session.expire_on_close', false),
            'encrypt' => $this->getBool('session.encrypt', false),
            'files' => $this->env('SESSION_PATH', dirname(__DIR__, 3) . '/storage/framework/sessions'),
            'connection' => $this->env('SESSION_CONNECTION'),
            'table' => $this->env('SESSION_TABLE', 'sessions'),
            'store' => $this->env('SESSION_STORE'),
            'lottery' => [2, 100],
            'cookie' => $this->env('SESSION_COOKIE', 'laravel_session'),
            'path' => $this->env('SESSION_PATH', '/'),
            'domain' => $this->env('SESSION_DOMAIN'),
            'secure' => $this->getBool('session.secure', false),
            'http_only' => $this->getBool('session.http_only', true),
            'same_site' => $this->env('SESSION_SAME_SITE', 'lax'),
        ];
    }

    /**
     * Reload configuration from files
     */
    public function reload(): void
    {
        $this->config = [];
        $this->loadConfigFiles();
    }

    /**
     * Get configuration statistics
     */
    public function getStats(): array
    {
        return [
            'total_keys' => $this->countKeys($this->config),
            'environment' => $this->env('APP_ENV', 'production'),
            'debug_mode' => $this->isDebug(),
            'app_name' => $this->getAppName(),
            'app_url' => $this->getAppUrl(),
            'timezone' => $this->getTimezone(),
            'loaded_files' => count(glob(dirname(__DIR__, 3) . '/config/*.php')),
        ];
    }

    /**
     * Count total configuration keys recursively
     */
    private function countKeys(array $array): int
    {
        $count = 0;
        foreach ($array as $value) {
            if (is_array($value)) {
                $count += $this->countKeys($value);
            } else {
                $count++;
            }
        }
        return $count;
    }

    /**
     * Export configuration to array
     */
    public function export(): array
    {
        return [
            'config' => $this->config,
            'environment' => $_ENV,
            'stats' => $this->getStats(),
        ];
    }
}
