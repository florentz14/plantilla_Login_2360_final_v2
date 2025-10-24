<?php

declare(strict_types=1);

namespace App\Http\Core;

use App\Http\Core\Session;
use App\Http\Support\Auth;

/**
 * Enhanced Middleware Manager - Optimized for Enhanced Session
 * 
 * Centralized middleware management system that provides:
 * - Predefined middleware instances with enhanced Session integration
 * - Middleware composition and chaining
 * - Easy route protection with security features
 * - Consistent middleware application
 * - Performance optimizations
 * - Enhanced logging and monitoring
 * 
 * @version 2.0.0
 * @author Florentino Baez
 * @license MIT
 */
class MiddlewareManager
{
    /**
     * Predefined middleware instances
     */
    private static array $middleware = [];

    /**
     * Initialize default middleware
     */
    public static function initialize(): void
    {
        self::$middleware = [
            'json' => self::jsonResponse(),
            'auth' => self::authenticate(),
            'guest' => self::guest(),
            'csrf' => self::csrfProtection(),
            'throttle' => self::throttle(),
            'cors' => self::cors(),
            'log' => self::logging(),
            'adminOnly' => self::adminOnly(),
            'apiAuth' => self::apiAuth(),
            'sessionRefresh' => self::sessionRefresh(),
            'securityHeaders' => self::securityHeaders(),
            'maintenance' => self::maintenance(),
            'debug' => self::debug(),
        ];
    }

    /**
     * Get middleware by name
     */
    public static function get(string $name): callable
    {
        if (!isset(self::$middleware[$name])) {
            throw new \InvalidArgumentException("Middleware '{$name}' not found");
        }
        return self::$middleware[$name];
    }

    /**
     * Get multiple middleware
     */
    public static function getMany(array $names): array
    {
        return array_map(fn($name) => self::get($name), $names);
    }

    /**
     * Create middleware combination
     */
    public static function combine(array $names): array
    {
        return self::getMany($names);
    }

    /**
     * JSON Response Middleware
     */
    public static function jsonResponse(): callable
    {
        return function ($request) {
            header('Content-Type: application/json; charset=UTF-8');
            header('X-Content-Type-Options: nosniff');
        };
    }

    /**
     * Enhanced Authentication Middleware
     */
    public static function authenticate(): callable
    {
        return function ($request) {
            error_log('=== AUTH MIDDLEWARE CALLED ===');
            error_log('Request URI: ' . ($_SERVER['REQUEST_URI'] ?? 'unknown'));
            error_log('Session ID: ' . session_id());
            
            // Usar instancia de sesión del contenedor
            $session = null;
            if (class_exists('App\Http\Core\Container')) {
                try {
                    $container = \App\Http\Core\Container::getInstance();
                    $session = $container->get('session');
                } catch (Exception $e) {
                    // Fallback a getInstance si el contenedor falla
                    $session = Session::getInstance();
                }
            } else {
                $session = Session::getInstance();
            }
            
            error_log('Session keys available: ' . implode(', ', array_keys($_SESSION)));
            error_log('auth_user exists: ' . (isset($_SESSION['auth_user']) ? 'YES' : 'NO'));
            
            // Check if user is authenticated using enhanced Session API
            $isLoggedIn = $session->isLoggedIn();
            error_log('isLoggedIn() result: ' . ($isLoggedIn ? 'YES' : 'NO'));
            
            if (!$isLoggedIn) {
                error_log('❌ USER NOT AUTHENTICATED - Redirecting to /login');
                
                // Store intended URL for redirect after login
                $session->set('url.intended', $_SERVER['REQUEST_URI'] ?? '/');
                
                // Log authentication attempt
                $session->setFlash('warning', 'Please log in to access this page');

                // Check if it's an API request
                if (self::isApiRequest()) {
                    http_response_code(401);
                    echo json_encode([
                        'error' => 'Unauthorized',
                        'message' => 'Authentication required',
                        'status' => 401,
                        'timestamp' => date('c')
                    ]);
                } else {
                    header('Location: /login');
                }
                exit;
            }
            
            error_log('✅ USER AUTHENTICATED - Allowing access');
            
            // Update last activity for session management
            $session->refresh();
        };
    }

    /**
     * Guest Middleware (redirects authenticated users)
     */
    public static function guest(): callable
    {
        return function ($request) {
            if (Auth::check()) {
                if (self::isApiRequest()) {
                    http_response_code(403);
                    echo json_encode([
                        'error' => 'Forbidden',
                        'message' => 'Already authenticated',
                        'status' => 403
                    ]);
                } else {
                    header('Location: /dashboard');
                }
                exit;
            }
        };
    }

    /**
     * Enhanced CSRF Protection Middleware
     */
    public static function csrfProtection(): callable
    {
        return function ($request) {
            // Skip CSRF for GET, HEAD, OPTIONS
            if (in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD', 'OPTIONS'])) {
                return;
            }

            $session = Session::getInstance();
            $token = $_POST['_token'] ?? $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;

            if (!$token || !$session->validateCsrfToken($token)) {
                // Log CSRF violation attempt
                $session->setFlash('error', 'Security token validation failed. Please try again.');
                
                if (self::isApiRequest()) {
                    http_response_code(419);
                    echo json_encode([
                        'error' => 'CSRF Token Mismatch',
                        'message' => 'Invalid or missing CSRF token',
                        'status' => 419,
                        'timestamp' => date('c'),
                        'csrf_token' => $session->csrfToken()
                    ]);
                } else {
                    http_response_code(419);
                    die('CSRF token validation failed');
                }
                exit;
            }
        };
    }

    /**
     * Enhanced Rate Limiting Middleware
     */
    public static function throttle(int $maxAttempts = 60, int $decayMinutes = 1): callable
    {
        return function ($request) use ($maxAttempts, $decayMinutes) {
            $session = Session::getInstance();
            $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
            $key = "throttle:{$ip}";
            $now = time();
            $decaySeconds = $decayMinutes * 60;

            // Get existing attempts with expiration
            $attempts = $session->getWithExpiration($key, []);
            
            // Clean expired attempts
            $attempts = array_filter($attempts, fn($timestamp) => $now - $timestamp < $decaySeconds);

            if (count($attempts) >= $maxAttempts) {
                // Log rate limit violation
                $session->setFlash('error', 'Too many requests. Please slow down.');
                
                if (self::isApiRequest()) {
                    http_response_code(429);
                    echo json_encode([
                        'error' => 'Too Many Requests',
                        'message' => 'Rate limit exceeded',
                        'status' => 429,
                        'retry_after' => $decaySeconds,
                        'timestamp' => date('c'),
                        'limit' => $maxAttempts,
                        'remaining' => 0
                    ]);
                } else {
                    http_response_code(429);
                    die('Rate limit exceeded');
                }
                exit;
            }

            // Record this attempt with expiration
            $attempts[] = $now;
            $session->setWithExpiration($key, $attempts, $now + $decaySeconds);
        };
    }

    /**
     * CORS Middleware
     */
    public static function cors(array $allowedOrigins = ['*']): callable
    {
        return function ($request) use ($allowedOrigins) {
            $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
            
            // Si no hay origin (mismo dominio), usar el host actual
            if (empty($origin)) {
                $origin = ($_SERVER['HTTPS'] ?? '') ? 'https://' : 'http://';
                $origin .= $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
            }

            if (in_array('*', $allowedOrigins) || in_array($origin, $allowedOrigins)) {
                header("Access-Control-Allow-Origin: {$origin}");
            }

            header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
            header('Access-Control-Allow-Headers: Content-Type, Authorization, X-CSRF-TOKEN');
            header('Access-Control-Allow-Credentials: true');
            header('Access-Control-Max-Age: 86400');

            // Handle preflight requests
            if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
                http_response_code(200);
                exit;
            }
        };
    }

    /**
     * Enhanced Logging Middleware
     */
    public static function logging(): callable
    {
        return function ($request) {
            $session = Session::getInstance();
            $user = $session->user();
            
            $logData = [
                'timestamp' => date('c'),
                'method' => $_SERVER['REQUEST_METHOD'],
                'uri' => $_SERVER['REQUEST_URI'],
                'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
                'user_id' => $user['id'] ?? null,
                'session_id' => $session->getId(),
                'referer' => $_SERVER['HTTP_REFERER'] ?? null,
                'is_ajax' => !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
                           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest',
                'is_api' => self::isApiRequest()
            ];

            // Log to error log
            error_log('Route accessed: ' . json_encode($logData));
            
            // Store in session for debugging (optional)
            if ($session->get('debug_mode', false)) {
                $session->set('last_request_log', $logData);
            }
        };
    }

    /**
     * Enhanced Admin Only Middleware
     */
    public static function adminOnly(): callable
    {
        return function ($request) {
            $session = Session::getInstance();
            
            if (!$session->isLoggedIn()) {
                $session->setFlash('error', 'Please log in to access this area.');
                header('Location: /login');
                exit;
            }
            
            $user = $session->user();
            $userRole = $user['role'] ?? $user['rol'] ?? 'user';
            
            if (!in_array($userRole, ['admin', 'super_admin', 'administrator'])) {
                $session->setFlash('error', 'Admin access required for this area.');
                
                if (self::isApiRequest()) {
                    http_response_code(403);
                    echo json_encode([
                        'error' => 'Forbidden',
                        'message' => 'Admin access required',
                        'status' => 403,
                        'timestamp' => date('c'),
                        'user_role' => $userRole
                    ]);
                } else {
                    header('Location: /unauthorized');
                }
                exit;
            }
        };
    }

    /**
     * Enhanced API Authentication Middleware
     */
    public static function apiAuth(): callable
    {
        return function ($request) {
            $session = Session::getInstance();
            
            if (!$session->isLoggedIn()) {
                http_response_code(401);
                echo json_encode([
                    'error' => 'Unauthorized',
                    'message' => 'API authentication required',
                    'status' => 401,
                    'timestamp' => date('c'),
                    'csrf_token' => $session->csrfToken()
                ]);
                exit;
            }
            
            // Update session activity for API calls
            $session->refresh();
        };
    }

    /**
     * Check if current request is an API request
     */
    private static function isApiRequest(): bool
    {
        return strpos($_SERVER['REQUEST_URI'] ?? '', '/api') === 0;
    }

    /**
     * Get common middleware combinations
     */
    public static function web(): array
    {
        return self::combine(['csrf', 'log']);
    }

    public static function api(): array
    {
        return self::combine(['json', 'cors', 'log']);
    }

    public static function protected(): array
    {
        return self::combine(['auth', 'csrf', 'log']);
    }

    public static function protectedApi(): array
    {
        return self::combine(['json', 'cors', 'apiAuth', 'log']);
    }

    public static function admin(): array
    {
        return self::combine(['auth', 'adminOnly', 'csrf', 'log']);
    }

    public static function guestOnly(): array
    {
        return self::combine(['guest', 'csrf', 'log']);
    }

    /**
     * Session Refresh Middleware
     */
    public static function sessionRefresh(): callable
    {
        return function ($request) {
            $session = Session::getInstance();
            
            // Refresh session if user is logged in
            if ($session->isLoggedIn()) {
                $session->refresh();
            }
            
            // Clean expired session data periodically
            if (rand(1, 100) === 1) { // 1% chance
                $session->cleanExpired();
            }
        };
    }

    /**
     * Security Headers Middleware
     */
    public static function securityHeaders(): callable
    {
        return function ($request) {
            // Security headers
            header('X-Frame-Options: DENY');
            header('X-XSS-Protection: 1; mode=block');
            header('X-Content-Type-Options: nosniff');
            header('Referrer-Policy: strict-origin-when-cross-origin');
            header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
            
            // Content Security Policy
            $csp = "default-src 'self'; " .
                   "script-src 'self' 'unsafe-inline' 'unsafe-eval'; " .
                   "style-src 'self' 'unsafe-inline'; " .
                   "img-src 'self' data: https:; " .
                   "font-src 'self' data:; " .
                   "connect-src 'self'; " .
                   "frame-ancestors 'none';";
            header("Content-Security-Policy: {$csp}");
        };
    }

    /**
     * Maintenance Mode Middleware
     */
    public static function maintenance(): callable
    {
        return function ($request) {
            $session = Session::getInstance();
            $maintenanceMode = $session->get('maintenance_mode', false);
            
            if ($maintenanceMode) {
                $user = $session->user();
                $isAdmin = $user && in_array($user['role'] ?? 'user', ['admin', 'super_admin']);
                
                if (!$isAdmin) {
                    if (self::isApiRequest()) {
                        http_response_code(503);
                        echo json_encode([
                            'error' => 'Service Unavailable',
                            'message' => 'System is under maintenance',
                            'status' => 503,
                            'timestamp' => date('c')
                        ]);
                    } else {
                        http_response_code(503);
                        include __DIR__ . '/../../views/errors/503.php';
                    }
                    exit;
                }
            }
        };
    }

    /**
     * Debug Middleware
     */
    public static function debug(): callable
    {
        return function ($request) {
            $session = Session::getInstance();
            $debugMode = $session->get('debug_mode', false);
            
            if ($debugMode) {
                // Enable error reporting in debug mode
                error_reporting(E_ALL);
                ini_set('display_errors', '1');
                
                // Store debug information
                $session->set('debug_info', [
                    'request_time' => microtime(true),
                    'memory_usage' => memory_get_usage(true),
                    'session_stats' => $session->getStats(),
                    'request_data' => [
                        'method' => $_SERVER['REQUEST_METHOD'] ?? 'CLI',
                        'uri' => $_SERVER['REQUEST_URI'] ?? '/',
                        'headers' => function_exists('getallheaders') ? getallheaders() : [],
                        'post' => $_POST,
                        'get' => $_GET
                    ]
                ]);
            }
        };
    }

    /**
     * Get enhanced middleware combinations
     */
    public static function secure(): array
    {
        return self::combine(['securityHeaders', 'csrf', 'throttle', 'log']);
    }

    public static function apiSecure(): array
    {
        return self::combine(['json', 'cors', 'securityHeaders', 'throttle', 'log']);
    }

    public static function adminSecure(): array
    {
        return self::combine(['auth', 'adminOnly', 'securityHeaders', 'csrf', 'throttle', 'log']);
    }

    public static function debugMode(): array
    {
        return self::combine(['debug', 'log', 'sessionRefresh']);
    }
}
