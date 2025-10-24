<?php

declare(strict_types=1);

namespace App\Http\Core;

use InvalidArgumentException;
use RuntimeException;

/**
 * Enhanced HTTP Request utility class for PHP 8+
 * 
 * Provides comprehensive request handling with type safety,
 * validation, security features, and modern PHP 8 capabilities.
 */
final class Request
{
    private static ?array $cachedHeaders = null;
    private static ?array $cachedInput = null;
    private static ?array $cachedJson = null;
    private static ?string $cachedRawBody = null;
    private static ?RequestInfo $cachedInfo = null;

    // Prevent instantiation
    private function __construct() {}

    /**
     * Get all request parameters with type safety
     */
    public static function all(): array
    {
        return array_merge($_GET, $_POST, $_FILES);
    }

    /**
     * Get a request parameter with type coercion
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return $_GET[$key] ?? $_POST[$key] ?? $default;
    }

    /**
     * Get typed input parameter
     */
    public static function string(string $key, string $default = ''): string
    {
        return (string) self::input($key, $default);
    }

    public static function int(string $key, int $default = 0): int
    {
        return (int) self::input($key, $default);
    }

    public static function float(string $key, float $default = 0.0): float
    {
        return (float) self::input($key, $default);
    }

    public static function bool(string $key, bool $default = false): bool
    {
        $value = self::input($key, $default);
        return match (strtolower((string) $value)) {
            '1', 'true', 'on', 'yes' => true,
            '0', 'false', 'off', 'no', '' => false,
            default => (bool) $value
        };
    }

    public static function array(string $key, array $default = []): array
    {
        $value = self::input($key, $default);
        return is_array($value) ? $value : $default;
    }

    /**
     * Get JSON request body with enhanced error handling
     */
    public static function json(): ?array
    {
        if (self::$cachedJson === null) {
            $rawBody = self::rawBody();

            if (empty($rawBody)) {
                self::$cachedJson = null;
                return null;
            }

            try {
                $decoded = json_decode($rawBody, true, 512, JSON_THROW_ON_ERROR);
                self::$cachedJson = is_array($decoded) ? $decoded : null;
            } catch (\JsonException $e) {
                throw new RuntimeException("Invalid JSON in request body: " . $e->getMessage(), 0, $e);
            }
        }

        return self::$cachedJson ?: null;
    }

    /**
     * Get raw request body
     */
    public static function rawBody(): string
    {
        if (self::$cachedRawBody === null) {
            self::$cachedRawBody = file_get_contents('php://input') ?: '';
        }
        return self::$cachedRawBody;
    }

    /**
     * Get request method with enhanced support
     */
    public static function method(): HttpMethod
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        // Handle method override for forms
        if ($method === 'POST') {
            $override = $_POST['_method'] ?? self::header('X-Http-Method-Override');
            if ($override && HttpMethod::tryFrom(strtoupper($override))) {
                $method = strtoupper($override);
            }
        }

        return HttpMethod::from($method);
    }

    /**
     * Check if the request is an AJAX request (enhanced detection)
     */
    public static function isAjax(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest' ||
            self::header('Content-Type') === 'application/json' ||
            str_contains(self::header('Accept', ''), 'application/json');
    }

    /**
     * Get the request URI with validation
     */
    public static function uri(): string
    {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        return $uri !== false ? $uri : '/';
    }

    /**
     * Get the full URL with enhanced security
     */
    public static function url(): string
    {
        $info = self::getRequestInfo();
        return "{$info->scheme}://{$info->host}{$_SERVER['REQUEST_URI']}";
    }

    /**
     * Get the request headers with caching
     */
    public static function headers(): array
    {
        if (self::$cachedHeaders === null) {
            self::$cachedHeaders = self::buildHeadersArray();
        }
        return self::$cachedHeaders;
    }

    /**
     * Get a specific header with type safety
     */
    public static function header(string $key, string $default = ''): string
    {
        $headers = self::headers();
        $key = strtolower($key);
        return $headers[$key] ?? $default;
    }

    /**
     * Get the client IP address with enhanced detection
     */
    public static function ip(): string
    {
        $ipHeaders = [
            'HTTP_CF_CONNECTING_IP',     // Cloudflare
            'HTTP_TRUE_CLIENT_IP',       // Cloudflare Enterprise
            'HTTP_CLIENT_IP',            // Proxy
            'HTTP_X_FORWARDED_FOR',      // Load balancer/proxy
            'HTTP_X_FORWARDED',          // Proxy
            'HTTP_X_CLUSTER_CLIENT_IP',  // Cluster
            'HTTP_FORWARDED_FOR',        // Proxy
            'HTTP_FORWARDED',            // Proxy
            'REMOTE_ADDR'                // Standard
        ];

        foreach ($ipHeaders as $header) {
            if (!empty($_SERVER[$header])) {
                $ips = explode(',', $_SERVER[$header]);
                foreach ($ips as $ip) {
                    $ip = trim($ip);
                    if (self::isValidPublicIP($ip)) {
                        return $ip;
                    }
                }
            }
        }

        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }

    /**
     * Get uploaded files with enhanced handling
     */
    public static function files(): array
    {
        return self::normalizeFiles($_FILES);
    }

    /**
     * Get a specific uploaded file
     */
    public static function file(string $key): ?UploadedFile
    {
        $files = self::files();
        if (!isset($files[$key])) {
            return null;
        }

        $file = $files[$key];
        return new UploadedFile(
            $file['tmp_name'],
            $file['name'],
            $file['type'],
            $file['size'],
            $file['error']
        );
    }

    /**
     * Check if the request has a valid file upload
     */
    public static function hasFile(string $key): bool
    {
        return isset($_FILES[$key]) &&
            !empty($_FILES[$key]['name']) &&
            $_FILES[$key]['error'] === UPLOAD_ERR_OK;
    }

    /**
     * Get multiple files
     */
    public static function allFiles(): array
    {
        $files = [];
        foreach (self::files() as $key => $file) {
            $files[$key] = self::file($key);
        }
        return array_filter($files);
    }

    /**
     * Get the request's query string
     */
    public static function queryString(): string
    {
        return $_SERVER['QUERY_STRING'] ?? '';
    }

    /**
     * Get query parameters as array
     */
    public static function query(?string $key = null, mixed $default = null): mixed
    {
        return $key ? ($_GET[$key] ?? $default) : $_GET;
    }

    /**
     * Get the request's host with validation
     */
    public static function host(): string
    {
        $host = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? 'localhost';

        // Basic host validation
        if (!preg_match('/^[a-z0-9.-]+$/i', $host)) {
            throw new InvalidArgumentException("Invalid host: $host");
        }

        return $host;
    }

    /**
     * Get the request's scheme
     */
    public static function scheme(): string
    {
        return self::isSecure() ? 'https' : 'http';
    }

    /**
     * Get the request's user agent with bot detection
     */
    public static function userAgent(): UserAgent
    {
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
        return new UserAgent($ua);
    }

    /**
     * Get the request's referer with validation
     */
    public static function referer(): string
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '';

        if ($referer && !filter_var($referer, FILTER_VALIDATE_URL)) {
            return '';
        }

        return $referer;
    }

    /**
     * Check if the request is secure (HTTPS)
     */
    public static function isSecure(): bool
    {
        return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
            (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443) ||
            self::header('X-Forwarded-Proto') === 'https' ||
            self::header('X-Forwarded-SSL') === 'on' ||
            self::header('X-Forwarded-Scheme') === 'https';
    }

    /**
     * Get the request's content type
     */
    public static function contentType(): string
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        return explode(';', $contentType)[0];
    }

    /**
     * Get content type with charset
     */
    public static function fullContentType(): string
    {
        return $_SERVER['CONTENT_TYPE'] ?? '';
    }

    /**
     * Check if the request is a specific method
     */
    public static function isMethod(HttpMethod|string $method): bool
    {
        $requestMethod = self::method();
        return $method instanceof HttpMethod ?
            $requestMethod === $method :
            $requestMethod->value === strtoupper($method);
    }

    /**
     * Get the request's path segments
     */
    public static function path(): string
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        return trim($path, '/');
    }

    /**
     * Get a segment from the request path
     */
    public static function segment(int $index, mixed $default = null): mixed
    {
        $segments = self::segments();
        return $segments[$index - 1] ?? $default;
    }

    /**
     * Get all path segments
     */
    public static function segments(): array
    {
        $path = self::path();
        return $path ? array_filter(explode('/', $path)) : [];
    }

    // Enhanced utility methods

    /**
     * Check if request expects JSON response
     */
    public static function wantsJson(): bool
    {
        $accept = self::header('Accept');
        return str_contains($accept, 'application/json') ||
            str_contains($accept, 'application/vnd.api+json') ||
            self::isAjax();
    }

    /**
     * Check if request content is JSON
     */
    public static function isJson(): bool
    {
        return str_contains(self::contentType(), 'application/json');
    }

    /**
     * Get input data with caching
     */
    public static function input(?string $key = null, mixed $default = null): mixed
    {
        if (self::$cachedInput === null) {
            self::$cachedInput = self::buildInputArray();
        }

        return $key ? (self::$cachedInput[$key] ?? $default) : self::$cachedInput;
    }

    /**
     * Check if input has a key
     */
    public static function has(string|array $key): bool
    {
        if (is_array($key)) {
            return self::hasAll($key);
        }

        return self::input($key) !== null;
    }

    /**
     * Check if input has all specified keys
     */
    public static function hasAll(array $keys): bool
    {
        foreach ($keys as $key) {
            if (!self::has($key)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Check if input has any of the specified keys
     */
    public static function hasAny(array $keys): bool
    {
        foreach ($keys as $key) {
            if (self::has($key)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Check if input is filled (has value and is not empty)
     */
    public static function filled(string|array $key): bool
    {
        if (is_array($key)) {
            foreach ($key as $k) {
                if (!self::filled($k)) {
                    return false;
                }
            }
            return true;
        }

        $value = self::input($key);
        
        if ($value === null || $value === '') {
            return false;
        }

        if (is_array($value)) {
            return !empty($value);
        }

        return true;
    }

    /**
     * Get property dynamically (similar to Laravel's $request->property)
     */
    public static function __callStatic(string $name, array $arguments): mixed
    {
        // If it's a simple property access, return the input value
        if (empty($arguments)) {
            return self::input($name);
        }
        
        throw new \BadMethodCallException("Method {$name} does not exist on Request class");
    }

    /**
     * Magic getter for property-like access
     */
    public static function property(string $key, mixed $default = null): mixed
    {
        return self::input($key, $default);
    }

    /**
     * Get only specified input keys
     */
    public static function only(array $keys): array
    {
        $input = self::input();
        return array_intersect_key($input, array_flip($keys));
    }

    /**
     * Get input except specified keys
     */
    public static function except(array $keys): array
    {
        $input = self::input();
        return array_diff_key($input, array_flip($keys));
    }

    /**
     * Get the request fingerprint for security/caching
     */
    public static function fingerprint(bool $includeUserAgent = false): string
    {
        $components = [
            self::method()->value,
            self::path(),
            self::queryString(),
            self::ip()
        ];

        if ($includeUserAgent) {
            $components[] = self::userAgent()->value;
        }

        return hash('sha256', implode('|', array_filter($components)));
    }

    /**
     * Advanced input validation
     */
    public static function validate(array $rules): ValidationResult
    {
        $errors = [];
        $input = self::input();

        foreach ($rules as $field => $rule) {
            $validator = new InputValidator($field, $input[$field] ?? null, $rule);
            $result = $validator->validate();

            if (!$result->isValid()) {
                $errors[$field] = $result->errors;
            }
        }

        return new ValidationResult(empty($errors), $errors);
    }

    /**
     * Get the request size in bytes
     */
    public static function size(): int
    {
        return (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
    }

    /**
     * Check if the request exceeds size limit
     */
    public static function exceedsLimit(int $maxSize): bool
    {
        return self::size() > $maxSize;
    }

    /**
     * Get request timing information
     */
    public static function timing(): RequestTiming
    {
        return new RequestTiming(
            $_SERVER['REQUEST_TIME_FLOAT'] ?? microtime(true),
            microtime(true)
        );
    }

    /**
     * Rate limiting helper
     */
    public static function rateLimit(?string $key = null): RateLimiter
    {
        $key ??= self::fingerprint();
        return new RateLimiter($key, self::ip());
    }

    /**
     * Security headers analysis
     */
    public static function securityAnalysis(): SecurityAnalysis
    {
        return new SecurityAnalysis(self::headers(), self::ip(), self::userAgent());
    }

    /**
     * Get request signature for webhook validation
     */
    public static function signature(string $secret, string $algorithm = 'sha256'): string
    {
        $payload = self::rawBody();
        return hash_hmac($algorithm, $payload, $secret);
    }

    /**
     * Verify webhook signature
     */
    public static function verifySignature(string $secret, string $signature, string $algorithm = 'sha256'): bool
    {
        $expected = self::signature($secret, $algorithm);
        return hash_equals($expected, $signature);
    }

    /**
     * Get request context for logging
     */
    public static function context(): array
    {
        return [
            'method' => self::method()->value,
            'uri' => self::uri(),
            'ip' => self::ip(),
            'user_agent' => self::userAgent()->value,
            'content_type' => self::contentType(),
            'size' => self::size(),
            'secure' => self::isSecure(),
            'ajax' => self::isAjax(),
            'timestamp' => time(),
        ];
    }

    // Content parsing methods

    /**
     * Parse XML content
     */
    public static function xml(): ?\SimpleXMLElement
    {
        if (!str_contains(self::contentType(), 'xml')) {
            return null;
        }

        $xml = self::rawBody();
        if (empty($xml)) {
            return null;
        }

        try {
            return new \SimpleXMLElement($xml);
        } catch (\Exception $e) {
            throw new RuntimeException("Invalid XML in request body: " . $e->getMessage(), 0, $e);
        }
    }

    /**
     * Parse form data
     */
    public static function form(): array
    {
        if (self::contentType() === 'application/x-www-form-urlencoded') {
            parse_str(self::rawBody(), $data);
            return $data;
        }

        return $_POST;
    }

    // Cache management

    /**
     * Clear all cached data
     */
    public static function clearCache(): void
    {
        self::$cachedHeaders = null;
        self::$cachedInput = null;
        self::$cachedJson = null;
        self::$cachedRawBody = null;
        self::$cachedInfo = null;
    }

    /**
     * Refresh cache (useful for long-running processes)
     */
    public static function refresh(): void
    {
        self::clearCache();
        // Pre-load commonly used data
        self::headers();
        self::input();
    }

    // Private helper methods

    private static function buildHeadersArray(): array
    {
        $headers = [];

        if (function_exists('getallheaders')) {
            $headers = array_change_key_case(getallheaders(), CASE_LOWER);
        } else {
            foreach ($_SERVER as $key => $value) {
                if (str_starts_with($key, 'HTTP_')) {
                    $header = strtolower(str_replace('_', '-', substr($key, 5)));
                    $headers[$header] = $value;
                }
            }
        }

        // Add standard headers
        $standardHeaders = [
            'CONTENT_TYPE' => 'content-type',
            'CONTENT_LENGTH' => 'content-length'
        ];

        foreach ($standardHeaders as $serverKey => $headerName) {
            if (isset($_SERVER[$serverKey]) && !isset($headers[$headerName])) {
                $headers[$headerName] = $_SERVER[$serverKey];
            }
        }

        return $headers;
    }

    private static function buildInputArray(): array
    {
        $input = array_merge($_GET, $_POST);

        if (self::isJson()) {
            $jsonData = self::json();
            if (is_array($jsonData)) {
                $input = array_merge($input, $jsonData);
            }
        }

        return $input;
    }

    private static function normalizeFiles(array $files): array
    {
        $normalized = [];

        foreach ($files as $key => $file) {
            if (is_array($file['name'])) {
                // Multiple files with same name
                $normalized[$key] = [];
                foreach ($file['name'] as $index => $name) {
                    $normalized[$key][] = [
                        'name' => $name,
                        'type' => $file['type'][$index],
                        'tmp_name' => $file['tmp_name'][$index],
                        'error' => $file['error'][$index],
                        'size' => $file['size'][$index],
                    ];
                }
            } else {
                $normalized[$key] = $file;
            }
        }

        return $normalized;
    }

    private static function isValidPublicIP(string $ip): bool
    {
        return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
    }

    private static function getRequestInfo(): RequestInfo
    {
        if (self::$cachedInfo === null) {
            self::$cachedInfo = new RequestInfo(
                self::scheme(),
                self::host(),
                self::uri(),
                self::method(),
                self::isSecure()
            );
        }

        return self::$cachedInfo;
    }
}

// Supporting enums and classes

/**
 * HTTP Methods enumeration
 */
enum HttpMethod: string
{
    case GET = 'GET';
    case POST = 'POST';
    case PUT = 'PUT';
    case PATCH = 'PATCH';
    case DELETE = 'DELETE';
    case HEAD = 'HEAD';
    case OPTIONS = 'OPTIONS';
    case CONNECT = 'CONNECT';
    case TRACE = 'TRACE';

    public function isIdempotent(): bool
    {
        return match ($this) {
            self::GET, self::PUT, self::DELETE, self::HEAD, self::OPTIONS => true,
            default => false
        };
    }

    public function isSafe(): bool
    {
        return match ($this) {
            self::GET, self::HEAD, self::OPTIONS => true,
            default => false
        };
    }
}

/**
 * User Agent wrapper with analysis
 */
readonly class UserAgent
{
    public function __construct(public string $value) {}

    public function isBot(): bool
    {
        $botPatterns = [
            'bot',
            'crawl',
            'spider',
            'scrape',
            'curl',
            'wget',
            'facebookexternalhit',
            'twitterbot',
            'whatsapp',
            'googlebot',
            'bingbot',
            'slackbot',
            'linkedinbot'
        ];

        $ua = strtolower($this->value);

        foreach ($botPatterns as $pattern) {
            if (str_contains($ua, $pattern)) {
                return true;
            }
        }

        return false;
    }

    public function getBrowser(): string
    {
        $ua = $this->value;

        return match (true) {
            str_contains($ua, 'Chrome') => 'Chrome',
            str_contains($ua, 'Firefox') => 'Firefox',
            str_contains($ua, 'Safari') => 'Safari',
            str_contains($ua, 'Edge') => 'Edge',
            str_contains($ua, 'Opera') => 'Opera',
            default => 'Unknown'
        };
    }

    public function getOS(): string
    {
        $ua = $this->value;

        return match (true) {
            str_contains($ua, 'Windows') => 'Windows',
            str_contains($ua, 'Mac OS') => 'macOS',
            str_contains($ua, 'Linux') => 'Linux',
            str_contains($ua, 'Android') => 'Android',
            str_contains($ua, 'iOS') => 'iOS',
            default => 'Unknown'
        };
    }

    public function isMobile(): bool
    {
        $mobilePatterns = ['Mobile', 'Android', 'iPhone', 'iPad'];

        foreach ($mobilePatterns as $pattern) {
            if (str_contains($this->value, $pattern)) {
                return true;
            }
        }

        return false;
    }
}

/**
 * Uploaded file wrapper
 */
readonly class UploadedFile
{
    public function __construct(
        public string $tmpName,
        public string $name,
        public string $type,
        public int $size,
        public int $error
    ) {}

    public function isValid(): bool
    {
        return $this->error === UPLOAD_ERR_OK && is_uploaded_file($this->tmpName);
    }

    public function getExtension(): string
    {
        return strtolower(pathinfo($this->name, PATHINFO_EXTENSION));
    }

    public function getMimeType(): string
    {
        return mime_content_type($this->tmpName) ?: $this->type;
    }

    public function moveTo(string $destination): bool
    {
        return move_uploaded_file($this->tmpName, $destination);
    }

    public function getContent(): string
    {
        if (!$this->isValid()) {
            throw new RuntimeException('File upload is not valid');
        }

        return file_get_contents($this->tmpName) ?: '';
    }
}

/**
 * Basic input validator
 */
class InputValidator
{
    public function __construct(
        private string $field,
        private mixed $value,
        private string $rules
    ) {}

    public function validate(): ValidationResult
    {
        $rules = explode('|', $this->rules);
        $errors = [];

        foreach ($rules as $rule) {
            $result = $this->validateRule($rule);
            if (!$result) {
                $errors[] = "Validation failed for field {$this->field} with rule {$rule}";
            }
        }

        return new ValidationResult(empty($errors), $errors);
    }

    private function validateRule(string $rule): bool
    {
        [$ruleName, $parameter] = array_pad(explode(':', $rule, 2), 2, null);

        return match ($ruleName) {
            'required' => !empty($this->value),
            'string' => is_string($this->value),
            'numeric' => is_numeric($this->value),
            'email' => filter_var($this->value, FILTER_VALIDATE_EMAIL) !== false,
            'min' => strlen((string)$this->value) >= (int)$parameter,
            'max' => strlen((string)$this->value) <= (int)$parameter,
            default => true
        };
    }
}

/**
 * Validation result container
 */
readonly class ValidationResult
{
    public function __construct(
        public bool $valid,
        public array $errors
    ) {}

    public function isValid(): bool
    {
        return $this->valid;
    }

    public function hasErrors(): bool
    {
        return !empty($this->errors);
    }
}

/**
 * Request info container
 */
readonly class RequestInfo
{
    public function __construct(
        public string $scheme,
        public string $host,
        public string $uri,
        public HttpMethod $method,
        public bool $secure
    ) {}
}

/**
 * Request timing information
 */
readonly class RequestTiming
{
    public function __construct(
        public float $startTime,
        public float $currentTime
    ) {}

    public function elapsed(): float
    {
        return $this->currentTime - $this->startTime;
    }

    public function elapsedMs(): float
    {
        return $this->elapsed() * 1000;
    }
}

/**
 * Basic rate limiter
 */
class RateLimiter
{
    public function __construct(
        private string $key,
        private string $ip
    ) {}

    public function attempt(int $maxAttempts = 60, int $decaySeconds = 60): bool
    {
        // Basic implementation - in production, use Redis or database
        $cacheKey = "rate_limit:{$this->key}";
        // Implementation would depend on your caching solution
        return true;
    }
}

/**
 * Security analysis container
 */
readonly class SecurityAnalysis
{
    public function __construct(
        public array $headers,
        public string $ip,
        public UserAgent $userAgent
    ) {}

    public function hasSecurityHeaders(): bool
    {
        $securityHeaders = [
            'x-frame-options',
            'x-content-type-options',
            'x-xss-protection',
            'strict-transport-security'
        ];

        foreach ($securityHeaders as $header) {
            if (isset($this->headers[$header])) {
                return true;
            }
        }

        return false;
    }

    public function isSuspicious(): bool
    {
        // Basic suspicious activity detection
        return $this->userAgent->isBot() &&
            !in_array($this->userAgent->getBrowser(), ['Chrome', 'Firefox', 'Safari']);
    }
}
