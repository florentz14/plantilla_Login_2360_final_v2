<?php
declare(strict_types=1);

namespace App\Http\Core;

use InvalidArgumentException;
use RuntimeException;
use App\Http\Core\Container;
use App\Http\Core\View;

/**
 * Enhanced HTTP Response utility class for PHP 8+
 * 
 * Provides fluent interface and comprehensive HTTP response handling
 * with type safety, enums, and modern PHP 8 features.
 */
final class Response
{
    private static array $headers = [];
    private static int $statusCode = 200;
    private static bool $sent = false;
    
    public static function getInstance(): self { 
        static $instance;
        return $instance ??= new self();
    }
    // Prevent instantiation
    private function __construct() {}

    /**
     * Create a response with a view
     */
    public static function view(string $view, array $data = [], int $statusCode = 200, array $headers = [], string|bool|null $layout = null): never
    {
        try {
            // Use View instance from container to ensure proper initialization
            $container = Container::getInstance();
            $viewInstance = $container->get(View::class);
            
            // Set layout if provided
            if ($layout !== null) {
                $viewInstance->setLayout($layout);
            }
            
            $content = $viewInstance->render($view, $data);
            
            self::getInstance()->validateNotSent();
            
            self::getInstance()->setHeaders($headers)
                ->status($statusCode)
                ->setContentType(ContentType::HTML)
                ->sendHeaders();
            
            echo $content;
        } catch (\Exception $e) {
            error_log('View rendering error: ' . $e->getMessage());
            self::serverError('Error rendering view: ' . $view);
        }
        
        self::getInstance()->terminate();
    }

    /**
     * Send a JSON response with enhanced options
     */
    public static function json(
        array $data, 
        int $statusCode = 200,
        int $jsonFlags = JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR,
        int $depth = 512
    ): never {
        self::getInstance()->validateNotSent();
        
        try {
            self::getInstance()->setContentType(ContentType::JSON)
                ->status($statusCode)
                ->sendHeaders();
            
            echo json_encode($data, $jsonFlags, $depth);
        } catch (\JsonException $e) {
            throw new RuntimeException("JSON encoding failed: " . $e->getMessage(), 0, $e);
        }
        
        self::getInstance()->terminate();
    }

    /**
     * Send a JSON error response with standardized format
     */
    public static function error(
        string $message, 
        int $statusCode = 400, 
        array $errors = [],
        ?string $code = null,
        array $meta = []
    ): never {
        $response = [
            'success' => false,
            'message' => $message,
            'timestamp' => date('c'),
        ];

        if (!empty($errors)) {
            $response['errors'] = $errors;
        }

        if ($code !== null) {
            $response['code'] = $code;
        }

        if (!empty($meta)) {
            $response['meta'] = $meta;
        }

        self::json($response, $statusCode);
    }

    /**
     * Send a JSON success response with standardized format
     */
    public static function success(
        mixed $data = null, 
        string $message = '', 
        int $statusCode = 200,
        array $meta = []
    ): never {
        $response = [
            'success' => true,
            'timestamp' => date('c'),
        ];

        if ($message !== '') {
            $response['message'] = $message;
        }

        if ($data !== null) {
            $response['data'] = $data;
        }

        if (!empty($meta)) {
            $response['meta'] = $meta;
        }

        self::json($response, $statusCode);
    }

    /**
     * Paginated response with metadata
     */
    public static function paginated(
        array $data,
        int $total,
        int $page,
        int $perPage,
        string $message = '',
        array $meta = []
    ): never {
        $pagination = [
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => (int) ceil($total / $perPage),
            'has_next' => $page < ceil($total / $perPage),
            'has_prev' => $page > 1,
        ];

        $response = array_merge($meta, ['pagination' => $pagination]);
        
        self::success($data, $message, 200, $response);
    }

    /**
     * Redirect with enhanced options
     */
    public static function redirect(
        string $url, 
        int $statusCode = 302,
        bool $permanent = false
    ): never {
        self::validateNotSent();
        self::validateUrl($url);

        $statusCode = $permanent ? 301 : $statusCode;
        
        self::setHeader('Location', $url)
            ->status($statusCode)
            ->sendHeaders();
            
        self::terminate();
    }

    /**
     * Redirect back to previous page
     */
    public static function back(int $statusCode = 302): never
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        self::redirect($referer, $statusCode);
    }

    /**
     * Set HTTP status code with fluent interface
     */
    public static function status(int $code): self
    {
        if ($code < 100 || $code > 599) {
            throw new InvalidArgumentException("Invalid HTTP status code: $code");
        }
        
        self::$statusCode = $code;
        return new self();
    }

    /**
     * Set content type with enum support
     */
    public static function setContentType(ContentType|string $contentType): self
    {
        $type = $contentType instanceof ContentType ? $contentType->value : $contentType;
        return self::setHeader('Content-Type', $type);
    }

    /**
     * Set a response header with fluent interface
     */
    public static function setHeader(string $name, string $value): self
    {
        self::$headers[$name] = $value;
        return new self();
    }

    /**
     * Set multiple response headers
     */
    public static function setHeaders(array $headers): self
    {
        foreach ($headers as $name => $value) {
            if (is_array($value)) {
                self::setHeader($name, implode('; ', $value));
            } else {
                self::setHeader($name, (string) $value);
            }
        }
        return new self();
    }

    /**
     * Enhanced file download with range support and security checks
     */
    public static function download(
        string $filePath, 
        ?string $filename = null, 
        ?string $contentType = null,
        bool $inline = false,
        bool $rangeSupport = true
    ): never {
        self::validateNotSent();
        
        if (!file_exists($filePath) || !is_readable($filePath)) {
            self::notFound('File not found or not readable');
        }

        // Security: Prevent path traversal
        $realPath = realpath($filePath);
        if ($realPath === false) {
            self::forbidden('Invalid file path');
        }

        $filename ??= basename($filePath);
        $contentType ??= self::getMimeType($filePath);
        $fileSize = filesize($filePath);
        
        // Sanitize filename
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);
        
        $disposition = $inline ? 'inline' : 'attachment';
        
        self::setHeaders([
            'Content-Description' => 'File Transfer',
            'Content-Type' => $contentType,
            'Content-Disposition' => "$disposition; filename=\"$filename\"",
            'Content-Transfer-Encoding' => 'binary',
            'Expires' => '0',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Pragma' => 'public',
            'Accept-Ranges' => $rangeSupport ? 'bytes' : 'none',
        ]);

        // Handle range requests for large files
        if ($rangeSupport && isset($_SERVER['HTTP_RANGE'])) {
            self::handleRangeRequest($filePath, $fileSize);
        } else {
            self::setHeader('Content-Length', (string) $fileSize)
                ->status(200)
                ->sendHeaders();
            readfile($filePath);
        }

        self::terminate();
    }

    /**
     * Stream content with chunked transfer
     */
    public static function stream(callable $generator, ?string $contentType = null): never
    {
        self::validateNotSent();
        
        if ($contentType) {
            self::setContentType($contentType);
        }
        
        self::setHeaders([
            'Transfer-Encoding' => 'chunked',
            'Cache-Control' => 'no-cache',
        ])->sendHeaders();

        $generator();
        self::terminate();
    }

    /**
     * Send Server-Sent Events
     */
    public static function sse(callable $eventGenerator): never
    {
        self::setHeaders([
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
            'Access-Control-Allow-Origin' => '*',
        ])->sendHeaders();

        $eventGenerator();
        self::terminate();
    }

    // HTTP Status Code Methods
    public static function ok(mixed $data = null, string $message = 'OK'): never
    {
        self::success($data, $message, 200);
    }

    public static function created(mixed $data = null, string $message = 'Created'): never
    {
        self::success($data, $message, 201);
    }

    public static function accepted(mixed $data = null, string $message = 'Accepted'): never
    {
        self::success($data, $message, 202);
    }

    public static function noContent(): never
    {
        self::status(204)->sendHeaders();
        self::terminate();
    }

    public static function badRequest(string $message = 'Bad Request', array $errors = []): never
    {
        self::error($message, 400, $errors);
    }

    public static function unauthorized(string $message = 'Unauthorized'): never
    {
        self::error($message, 401);
    }

    public static function forbidden(string $message = 'Forbidden'): never
    {
        self::error($message, 403);
    }

    public static function notFound(string $message = 'Not Found'): never
    {
        self::error($message, 404);
    }

    public static function methodNotAllowed(string $message = 'Method Not Allowed'): never
    {
        self::error($message, 405);
    }

    public static function conflict(string $message = 'Conflict', array $errors = []): never
    {
        self::error($message, 409, $errors);
    }

    public static function unprocessableEntity(string $message = 'Unprocessable Entity', array $errors = []): never
    {
        self::error($message, 422, $errors);
    }

    public static function tooManyRequests(string $message = 'Too Many Requests'): never
    {
        self::error($message, 429);
    }

    public static function serverError(string $message = 'Internal Server Error'): never
    {
        self::error($message, 500);
    }

    public static function notImplemented(string $message = 'Not Implemented'): never
    {
        self::error($message, 501);
    }

    public static function serviceUnavailable(string $message = 'Service Unavailable'): never
    {
        self::error($message, 503);
    }

    /**
     * Enhanced cookie management with SameSite enum
     */
    public static function setCookie(
        string $name,
        string $value = "",
        int|\DateTimeInterface $expires = 0,
        string $path = "",
        string $domain = "",
        bool $secure = false,
        bool $httpOnly = false,
        SameSite $sameSite = SameSite::LAX
    ): bool {
        $options = [
            'expires' => $expires instanceof \DateTimeInterface ? $expires->getTimestamp() : $expires,
            'path' => $path,
            'domain' => $domain,
            'secure' => $secure,
            'httponly' => $httpOnly,
            'samesite' => $sameSite->value,
        ];

        return setcookie($name, $value, $options);
    }

    public static function deleteCookie(string $name, string $path = "/", string $domain = ""): bool
    {
        return setcookie($name, "", time() - 3600, $path, $domain);
    }

    /**
     * Set CORS headers
     */
    public static function cors(
        array $origins = ['*'],
        array $methods = ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
        array $headers = ['Content-Type', 'Authorization'],
        bool $credentials = false,
        int $maxAge = 86400
    ): self {
        return self::setHeaders([
            'Access-Control-Allow-Origin' => implode(', ', $origins),
            'Access-Control-Allow-Methods' => implode(', ', $methods),
            'Access-Control-Allow-Headers' => implode(', ', $headers),
            'Access-Control-Allow-Credentials' => $credentials ? 'true' : 'false',
            'Access-Control-Max-Age' => (string) $maxAge,
        ]);
    }

    /**
     * Handle preflight OPTIONS request
     */
    public static function preflight(): never
    {
        self::cors()->status(200)->sendHeaders();
        self::terminate();
    }

    // Private helper methods
    private static function validateNotSent(): void
    {
        if (self::$sent) {
            throw new RuntimeException('Response already sent');
        }
        
        if (headers_sent($file, $line)) {
            throw new RuntimeException("Headers already sent in $file:$line");
        }
    }

    private static function validateUrl(string $url): void
    {
        if (!filter_var($url, FILTER_VALIDATE_URL) && !str_starts_with($url, '/')) {
            throw new InvalidArgumentException("Invalid URL: $url");
        }
    }

    private static function sendHeaders(): void
    {
        if (!self::$sent) {
            http_response_code(self::$statusCode);
            
            foreach (self::$headers as $name => $value) {
                header("$name: $value");
            }
        }
    }

    private static function getMimeType(string $filePath): string
    {
        $mimeType = mime_content_type($filePath);
        return $mimeType !== false ? $mimeType : 'application/octet-stream';
    }

    private static function handleRangeRequest(string $filePath, int $fileSize): void
    {
        $range = $_SERVER['HTTP_RANGE'];
        
        if (!preg_match('/bytes=(\d+)-(\d+)?/', $range, $matches)) {
            self::status(416)->sendHeaders();
            self::terminate();
        }

        $start = (int) $matches[1];
        $end = isset($matches[2]) ? (int) $matches[2] : $fileSize - 1;

        if ($start > $end || $start >= $fileSize) {
            self::status(416)->sendHeaders();
            self::terminate();
        }

        self::setHeaders([
            'Content-Range' => "bytes $start-$end/$fileSize",
            'Content-Length' => (string) ($end - $start + 1),
        ])->status(206)->sendHeaders();

        $file = fopen($filePath, 'rb');
        fseek($file, $start);
        echo fread($file, $end - $start + 1);
        fclose($file);
    }

    private static function terminate(): never
    {
        self::$sent = true;
        exit;
    }
}

/**
 * Content-Type enumeration
 */
enum ContentType: string
{
    case JSON = 'application/json';
    case XML = 'application/xml';
    case HTML = 'text/html';
    case PLAIN = 'text/plain';
    case PDF = 'application/pdf';
    case ZIP = 'application/zip';
    case CSV = 'text/csv';
    case JAVASCRIPT = 'application/javascript';
    case CSS = 'text/css';
    case IMAGE_JPEG = 'image/jpeg';
    case IMAGE_PNG = 'image/png';
    case IMAGE_GIF = 'image/gif';
    case IMAGE_SVG = 'image/svg+xml';
    case FORM_DATA = 'multipart/form-data';
    case URL_ENCODED = 'application/x-www-form-urlencoded';
}

/**
 * SameSite cookie attribute enumeration
 */
enum SameSite: string
{
    case STRICT = 'Strict';
    case LAX = 'Lax';
    case NONE = 'None';
}