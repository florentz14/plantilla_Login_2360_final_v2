<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Core\Container;
use App\Http\Core\View;
use App\Http\Core\Session;
use App\Http\Core\Request;
use App\Http\Core\Response;
use App\Http\Support\Database;
use App\Http\Support\Auth;
use App\Http\Core\Logger;
use App\Http\Core\Config;
use PDO;
use Exception;

/**
 * Enhanced Base Controller
 *
 * Funcionalidad para todos los controladores:
 * - Render de vistas con gestión de assets
 * - Respuestas JSON con estructura consistente
 * - Validación de solicitudes
 * - Utilidades de redirección
 * - Gestión de sesión
 * - Manejo de errores
 * - Seguridad mejorada
 */
abstract class Controller
{
    /**
     * Instancia del contenedor de dependencias
     */
    protected Container $container;

    /**
     * Instancia del sistema de vistas
     */
    protected View $view;

    /**
     * Instancia del sistema de sesiones
     */
    protected Session $session;

    /**
     * Response class name
     * Using the static Response class directly
     */
    protected string $responseClass = Response::class;

    /**
     * Request class name
     * Using the static Request class directly
     */
    protected string $requestClass = Request::class;

    /**
     * The database instance
     */
    protected Database $db;

    /**
     * The auth class reference
     */
    protected string $auth;

    /**
     * The logger instance
     */
    protected Logger $logger;

    /**
     * The config instance
     */
    protected Config $config;

    /**
     * Constructor del controlador base
     */
    public function __construct()
    {
        $this->container = Container::getInstance();
        $this->view = $this->container->get(View::class);
        $this->session = $this->container->get('session');
        
        // Initialize additional services
        $this->db = Database::getInstance();
        $this->auth = Auth::class; // Use class reference for static methods
        $this->logger = Logger::getInstance();
        $this->config = Config::getInstance();

        $this->initializeSession();
        $this->logControllerAccess();
    }

    /**
     * Establece el contenedor de dependencias
     * 
     * @param Container $container
     * @return void
     */
    public function setContainer(Container $container): void
    {
        $this->container = $container;
        $this->view = $container->get(View::class);
        $this->session = $container->get('session');
    }

    /**
     * Initialize session using our session helper
     * Sets up CSRF protection and security headers
     */
    private function initializeSession(): void
    {
        // Start session if not already started
        if (!$this->session->isStarted()) {
            $this->session->start();
        }

        // Generate CSRF token if it doesn't exist
        $this->session->getOrGenerateCsrfToken();

        // Set security headers
        $this->setSecurityHeaders();
    }

    /**
     * Log controller access for monitoring
     */
    private function logControllerAccess(): void
    {
        $controller = get_class($this);
        $method = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2)[1]['function'] ?? 'unknown';

        $this->logger->logUserActivity('controller_access', [
            'controller' => $controller,
            'method' => $method,
            'url' => $_SERVER['REQUEST_URI'] ?? '',
            'method' => $_SERVER['REQUEST_METHOD'] ?? 'GET',
        ]);
    }

    /**
     * Set security headers for the response
     */
    protected function setSecurityHeaders(): void
    {
        // Evitar errores si headers ya se enviaron
        if (headers_sent()) {
            return;
        }

        // Clickjacking
        header('X-Frame-Options: SAMEORIGIN');

        // XSS
        header('X-XSS-Protection: 1; mode=block');

        // MIME sniffing
        header('X-Content-Type-Options: nosniff');

        // Referrer policy
        header('Referrer-Policy: strict-origin-when-cross-origin');

        // Content Security Policy (ajusta según tus assets/CDN)
        $csp = [];
        $csp[] = "default-src 'self'";
        // Nota: 'unsafe-inline' solo si de verdad lo necesitas (mejor usar nonce/hash)
        $csp[] = "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://unpkg.com";
        $csp[] = "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://unpkg.com";
        $csp[] = "img-src 'self' data: https:";
        $csp[] = "font-src 'self' https://fonts.gstatic.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com";
        $csp[] = "connect-src 'self'";
        header('Content-Security-Policy: ' . implode('; ', $csp) . ';');
    }

    // ==================== VIEW METHODS ====================

    /**
     * Render a view with data and optional layout using Response::view()
     */
    protected function view(string $view, array $data = [], string|bool|null $layout = null): never
    {
        // Prepare view data with enhanced session helpers using new API
        $viewData = array_merge([
            'flash' => [
                'success' => $this->session->getFlash('success'),
                'error' => $this->session->getFlash('error'),
                'info' => $this->session->getFlash('info'),
                'warning' => $this->session->getFlash('warning'),
            ],
            'old' => $this->session->get(Session::OLD_INPUT_KEY, []),
            'errors' => $this->session->get(Session::VALIDATION_ERRORS_KEY, []),
            'csrf_token' => $this->session->csrfToken(),
            'csrf_field' => $this->session->csrfField(),
            'user' => $this->user(),
            'isAuthenticated' => $this->isAuthenticated(),
            'isAdmin' => $this->isAdmin(),
            'session_stats' => $this->session->getStats(),
        ], $data);

        // Set security headers
        $this->setSecurityHeaders();

        // Use Response::view() to handle the rendering
        Response::view($view, $viewData, 200, [], $layout);
    }

    /**
     * Render a view without layout using Response::view()
     */
    protected function viewContent(string $view, array $data = []): never
    {
        // Prepare view data with enhanced session helpers using new API
        $viewData = array_merge([
            'flash' => [
                'success' => $this->session->getFlash('success'),
                'error' => $this->session->getFlash('error'),
                'info' => $this->session->getFlash('info'),
                'warning' => $this->session->getFlash('warning'),
            ],
            'old' => $this->session->get(Session::OLD_INPUT_KEY, []),
            'errors' => $this->session->get(Session::VALIDATION_ERRORS_KEY, []),
            'csrf_token' => $this->session->csrfToken(),
            'csrf_field' => $this->session->csrfField(),
            'user' => $this->user(),
            'isAuthenticated' => $this->isAuthenticated(),
            'isAdmin' => $this->isAdmin(),
        ], $data);

        // Set security headers
        $this->setSecurityHeaders();

        // Use Response::view() to handle the rendering
        Response::view($view, $viewData);
    }

    /**
     * Render a view with specific layout using Response::view()
     */
    protected function viewWithLayout(string $view, array $data = [], string $layout = null): never
    {
        // Prepare view data with enhanced session helpers using new API
        $viewData = array_merge([
            'flash' => [
                'success' => $this->session->getFlash('success'),
                'error' => $this->session->getFlash('error'),
                'info' => $this->session->getFlash('info'),
                'warning' => $this->session->getFlash('warning'),
            ],
            'old' => $this->session->get(Session::OLD_INPUT_KEY, []),
            'errors' => $this->session->get(Session::VALIDATION_ERRORS_KEY, []),
            'csrf_token' => $this->session->csrfToken(),
            'csrf_field' => $this->session->csrfField(),
            'user' => $this->user(),
            'isAuthenticated' => $this->isAuthenticated(),
            'isAdmin' => $this->isAdmin(),
        ], $data);

        // Set security headers
        $this->setSecurityHeaders();

        // Use Response::view() to handle the rendering
        Response::view($view, $viewData);
    }

    /**
     * Renderiza una vista (método legacy para compatibilidad)
     * 
     * @param string $view Nombre de la vista
     * @param array $data Datos para pasar a la vista
     * @return string
     */
    protected function render(string $view, array $data = []): string
    {
        return $this->view->render($view, $data);
    }

    // ==================== REQUEST HELPERS ====================

    /**
     * Get input from the request
     */
    protected function input(string $key, mixed $default = null): mixed
    {
        return $this->requestClass::get($key, $default);
    }

    /**
     * Get JSON request body
     */
    protected function getJsonBody(): ?array
    {
        return $this->requestClass::json();
    }

    /**
     * Check if the request is AJAX
     */
    protected function isAjaxRequest(): bool
    {
        return $this->requestClass::isAjax();
    }

    /**
     * Get the request method
     */
    protected function method(): string
    {
        return $this->requestClass::method();
    }

    /**
     * Get all request data as array
     */
    protected function all(): array
    {
        return $this->requestClass::all();
    }

    /**
     * Check if request has a parameter
     */
    protected function has(string $key): bool
    {
        return $this->requestClass::has($key);
    }

    /**
     * Get only specified keys from request
     */
    protected function only(array $keys): array
    {
        $all = $this->all();
        return array_intersect_key($all, array_flip($keys));
    }

    /**
     * Get all request data except specified keys
     */
    protected function except(array $keys): array
    {
        $all = $this->all();
        return array_diff_key($all, array_flip($keys));
    }

    // ==================== JSON/REDIRECT RESPONSES ====================

    /**
     * Send a JSON response
     */
    protected function jsonResponse(
        array $data = [],
        int $status = 200,
        array $headers = []
    ): never {
        // Set headers if provided
        if (!empty($headers)) {
            foreach ($headers as $name => $value) {
                header("$name: $value");
            }
        }
        
        $this->responseClass::json($data, $status);
        exit;
    }

    /**
     * Send a JSON success response
     */
    protected function jsonSuccess(
        mixed $data = null,
        string $message = '',
        int $status = 200,
        array $meta = []
    ): never {
        $this->responseClass::success($data, $message, $status, $meta);
        exit;
    }

    /**
     * Send a JSON error response
     */
    protected function jsonError(
        string $message,
        int $status = 400,
        array $errors = [],
        ?string $code = null,
        array $meta = []
    ): never {
        $this->responseClass::error($message, $status, $errors, $code, $meta);
        exit;
    }

    /**
     * Redirect to a URL
     */
    protected function redirect(
        string $url,
        int $status = 302,
        bool $permanent = false
    ): never {
        Response::redirect($url, $status, $permanent);
    }

    /**
     * Redirect back to the previous page
     */
    protected function back(int $status = 302): never
    {
        Response::back($status);
    }

    /**
     * Redirect to a named route
     */
    protected function redirectToRoute(string $routeName, array $parameters = [], int $statusCode = 302): never
    {
        $url = route($routeName, $parameters);
        $this->redirect($url, $statusCode);
    }

    /**
     * Redirect with success message
     */
    protected function redirectWithSuccess(string $url, string $message): never
    {
        $this->session->setFlash('success', $message);
        $this->redirect($url);
    }

    /**
     * Redirect with error message
     */
    protected function redirectWithError(string $url, string $message): never
    {
        $this->session->setFlash('error', $message);
        $this->redirect($url);
    }

    // ==================== AUTHENTICATION & AUTHORIZATION ====================

    /**
     * Check if user is authenticated
     */
    protected function isAuthenticated(): bool
    {
        return Auth::check();
    }

    /**
     * Get authenticated user
     */
    protected function user(): ?array
    {
        return Auth::user();
    }

    /**
     * Get authenticated user ID
     */
    protected function userId(): ?int
    {
        return Auth::id();
    }

    /**
     * Get authenticated user ID (alias for compatibility)
     */
    protected function getUserId(): ?int
    {
        return $this->userId();
    }

    /**
     * Get authenticated user (alias for compatibility)
     */
    protected function getUser(): ?array
    {
        return $this->user();
    }

    /**
     * Get user role by user ID
     */
    protected function getUserRole(int $userId): ?string
    {
        $user = \App\Models\User::find($userId);
        if (!$user) {
            return null;
        }

        // Get the first role (primary role)
        $role = $user->roles()->first();
        return $role ? $role->nombre : 'user';
    }

    /**
     * Check if user has specific level
     */
    protected function hasLevel(string $level): bool
    {
        return Auth::hasLevel($level);
    }

    /**
     * Check if user is admin
     */
    protected function isAdmin(): bool
    {
        return Auth::isAdmin();
    }

    /**
     * Require authentication
     */
    protected function requireAuth(): void
    {
        if (!$this->isAuthenticated()) {
            $this->redirectToRoute('login');
        }
    }

    /**
     * Require admin access
     */
    protected function requireAdmin(): void
    {
        $this->requireAuth();
        if (!$this->isAdmin()) {
            $this->redirectWithError(route('dashboard'), 'Admin access required.');
        }
    }

    /**
     * Require specific level
     */
    protected function requireLevel(string $level): void
    {
        $this->requireAuth();
        if (!$this->hasLevel($level)) {
            $this->redirectWithError(route('dashboard'), "Access level '{$level}' required.");
        }
    }

    /**
     * Middleware para redirigir si ya está autenticado
     * 
     * @return void
     */
    protected function redirectIfAuthenticated(): void
    {
        if ($this->isAuthenticated()) {
            // Redirigir al dashboard
            $this->redirect('/dashboard');
        }
    }

    // ==================== SESSION HELPERS ====================

    /**
     * Store form data in session for repopulation
     */
    protected function setOld(array $data): void
    {
        $this->session->set(Session::OLD_INPUT_KEY, $data);
    }

    /**
     * Clear old form data from session
     */
    protected function clearOld(): void
    {
        $this->session->remove(Session::OLD_INPUT_KEY);
    }

    /**
     * Get old input value
     */
    protected function old(string $key, $default = null)
    {
        return $this->session->get(Session::OLD_INPUT_KEY . '.' . $key, $default);
    }

    /**
     * Set flash message
     */
    protected function flash(string $key, string $message): void
    {
        $this->session->setFlash($key, $message);
    }

    /**
     * Get and remove flash message
     */
    protected function getFlash(string $key): ?string
    {
        return $this->session->getFlash($key);
    }

    /**
     * Set validation errors
     */
    protected function setErrors(array $errors): void
    {
        $this->session->set(Session::VALIDATION_ERRORS_KEY, $errors);
    }

    /**
     * Get validation errors
     */
    protected function getErrors(): array
    {
        return $this->session->get(Session::VALIDATION_ERRORS_KEY, []);
    }

    /**
     * Flash input data to the session for the next request
     */
    protected function withInput(?array $input = null): self
    {
        $input = $input ?? $_POST;
        $this->session->setFlash('_old_input', $input);
        return $this;
    }

    /**
     * Flash a success message to the session
     */
    protected function withSuccess(string $message): self
    {
        $this->session->setFlash('success', $message);
        return $this;
    }

    /**
     * Flash an error message to the session
     */
    protected function withError(string $message): self
    {
        $this->session->setFlash('error', $message);
        return $this;
    }

    /**
     * Establece errores de validación (alias para compatibilidad)
     * 
     * @param array $errors Errores de validación
     * @return void
     */
    protected function withErrors(array $errors): void
    {
        $this->setErrors($errors);
    }

    /**
     * Clear validation errors
     */
    protected function clearErrors(): void
    {
        $this->session->remove(Session::VALIDATION_ERRORS_KEY);
    }

    // ==================== VIEW HELPERS ====================

    /**
     * Share data with all views
     */
    protected function share(array $data): void
    {
        $this->view->share($data);
    }

    /**
     * Add a new view folder for a namespace
     */
    protected function addFolder(string $namespace, string $path): void
    {
        $this->view->addFolder($namespace, $path);
    }

    /**
     * Check if a view exists
     */
    protected function viewExists(string $name): bool
    {
        return $this->view->exists($name);
    }

    // ==================== VALIDATION ====================

    /**
     * Valida usando reglas estilo "required|email|min:3", etc.
     * Devuelve datos saneados o responde 422 con errores.
     *
     * @param array $rules    ['field' => 'required|min:3', ...] o ['field' => ['required','min:3']]
     * @param array $messages Mapa opcional de mensajes personalizados (no implementado aquí)
     * @return array          Datos validados
     */
    protected function validate(array $rules, array $messages = []): array
    {
        $input  = $this->all();
        $data   = [];
        $errors = [];

        foreach ($rules as $field => $rule) {
            $value      = $input[$field] ?? null;
            $fieldRules = is_string($rule) ? explode('|', $rule) : (array)$rule;

            foreach ($fieldRules as $r) {
                $ruleParts  = explode(':', $r, 2);
                $ruleName   = $ruleParts[0];
                $ruleParams = isset($ruleParts[1]) ? explode(',', $ruleParts[1]) : [];

                $method = 'validate' . ucfirst($ruleName);
                if (method_exists($this, $method)) {
                    $result = $this->$method($field, $value, $ruleParams, $input);
                    if ($result !== true) {
                        $errors[$field][] = $result;
                        // romper para este field si quieres primera falla:
                        // break;
                    }
                }
            }

            if (!isset($errors[$field])) {
                $data[$field] = $value;
            }
        }

        if (!empty($errors)) {
            $this->jsonError('Validation failed', 422, $errors, 'VALIDATION_ERROR');
        }

        return $data;
    }

    /**
     * Validate and redirect with errors if validation fails
     */
    protected function validateOrRedirect(array $data, array $rules, string $redirectUrl): bool
    {
        $errors = $this->validateData($data, $rules);

        if (!empty($errors)) {
            $this->setOld($data);
            $this->setErrors($errors);
            $this->logger->logUserActivity('validation_failed', [
                'errors' => $errors,
                'redirect_url' => $redirectUrl,
            ]);
            $this->redirect($redirectUrl);
        }

        return true;
    }

    /**
     * Validate data against rules and return errors
     */
    protected function validateData(array $data, array $rules): array
    {
        $errors = [];
        foreach ($rules as $field => $rule) {
            $value      = $data[$field] ?? null;
            $fieldRules = is_string($rule) ? explode('|', $rule) : (array)$rule;

            foreach ($fieldRules as $r) {
                $ruleParts  = explode(':', $r, 2);
                $ruleName   = $ruleParts[0];
                $ruleParams = isset($ruleParts[1]) ? explode(',', $ruleParts[1]) : [];

                $method = 'validate' . ucfirst($ruleName);
                if (method_exists($this, $method)) {
                    $result = $this->$method($field, $value, $ruleParams, $data);
                    if ($result !== true) {
                        $errors[$field][] = $result;
                    }
                }
            }
        }

        return $errors;
    }

    // ---- Reglas de validación ----

    protected function validateRequired(string $field, $value, array $params, array $data): string|bool
    {
        if ($value === null || $value === '' || (is_array($value) && count($value) === 0)) {
            return "The {$field} field is required.";
        }
        return true;
    }

    protected function validateEmail(string $field, $value, array $params, array $data): string|bool
    {
        if ($value !== null && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            return "The {$field} must be a valid email address.";
        }
        return true;
    }

    protected function validateMin(string $field, $value, array $params, array $data): string|bool
    {
        $min = isset($params[0]) ? (int)$params[0] : 0;
        if ((string)$value !== '' && mb_strlen((string)$value) < $min) {
            return "The {$field} must be at least {$min} characters.";
        }
        return true;
    }

    protected function validateMax(string $field, $value, array $params, array $data): string|bool
    {
        $max = isset($params[0]) ? (int)$params[0] : 0;
        if ((string)$value !== '' && mb_strlen((string)$value) > $max) {
            return "The {$field} may not be greater than {$max} characters.";
        }
        return true;
    }

    protected function validateConfirmed(string $field, $value, array $params, array $data): string|bool
    {
        $confirmationField = $field . '_confirmation';
        if (!array_key_exists($confirmationField, $data) || $value !== $data[$confirmationField]) {
            return "The {$field} confirmation does not match.";
        }
        return true;
    }

    protected function validateNumeric(string $field, $value, array $params, array $data): string|bool
    {
        if ((string)$value !== '' && !is_numeric($value)) {
            return "The {$field} must be a number.";
        }
        return true;
    }

    protected function validateInteger(string $field, $value, array $params, array $data): string|bool
    {
        if ((string)$value !== '' && filter_var($value, FILTER_VALIDATE_INT) === false) {
            return "The {$field} must be an integer.";
        }
        return true;
    }

    protected function validateUrl(string $field, $value, array $params, array $data): string|bool
    {
        if ((string)$value !== '' && !filter_var($value, FILTER_VALIDATE_URL)) {
            return "The {$field} must be a valid URL.";
        }
        return true;
    }

    protected function validateIn(string $field, $value, array $params, array $data): string|bool
    {
        if ((string)$value !== '' && !in_array($value, $params, true)) {
            $allowed = implode(', ', $params);
            return "The {$field} must be one of: {$allowed}.";
        }
        return true;
    }

    /**
     * Validate Dominican Republic identity document (Cédula)
     */
    protected function validateCedulaRD(string $field, $value, array $params = [], array $data = []): string|bool
    {
        if ($value === null || $value === '') {
            return true; // si no es required, pasa
        }

        // Solo dígitos
        $cedula = preg_replace('/\D+/', '', (string)$value);

        // 11 dígitos
        if (strlen($cedula) !== 11) {
            return "La cédula debe tener 11 dígitos.";
        }

        // Código de provincia (1..32) en los 3 primeros dígitos
        $provinceCode = (int)substr($cedula, 0, 3);
        if ($provinceCode < 1 || $provinceCode > 32) {
            return "El código de provincia de la cédula es inválido.";
        }

        // Algoritmo de validación (similar a Luhn en los primeros 10 dígitos)
        $sum = 0;
        for ($i = 0; $i < 10; $i++) {
            $digit = (int)$cedula[$i];
            if ($i % 2 === 0) {
                $digit *= 2;
                if ($digit > 9) {
                    $digit = ($digit % 10) + 1;
                }
            }
            $sum += $digit;
        }
        $checkDigit = (10 - ($sum % 10)) % 10;

        if ($checkDigit !== (int)$cedula[10]) {
            return "La cédula no es válida. Por favor verifique el número.";
        }

        return true;
    }

    /**
     * Validate Dominican Republic Tax ID (RNC)
     * RNC format: 9 digits for companies, can start with 1 or 4
     */
    protected function validateRncRD(string $field, $value, array $params = [], array $data = []): string|bool
    {
        if ($value === null || $value === '') {
            return true; // si no es required, pasa
        }

        // Solo dígitos
        $rnc = preg_replace('/\D+/', '', (string)$value);

        // 9 dígitos
        if (strlen($rnc) !== 9) {
            return "El RNC debe tener 9 dígitos.";
        }

        // Debe comenzar con 1 o 4 (según las reglas de la DGII)
        $firstDigit = (int)$rnc[0];
        if (!in_array($firstDigit, [1, 4], true)) {
            return "El RNC debe comenzar con 1 o 4.";
        }

        // Algoritmo de validación del RNC (módulo 11)
        $weights = [7, 9, 8, 6, 5, 4, 3, 2]; // pesos para los primeros 8 dígitos
        $sum = 0;

        for ($i = 0; $i < 8; $i++) {
            $sum += (int)$rnc[$i] * $weights[$i];
        }

        $remainder = $sum % 11;
        $checkDigit = $remainder < 2 ? $remainder : 11 - $remainder;

        if ($checkDigit !== (int)$rnc[8]) {
            return "El RNC no es válido. Por favor verifique el número.";
        }

        return true;
    }

    /**
     * Validate passport number (international format)
     * Accepts various international passport formats
     */
    protected function validatePassport(string $field, $value, array $params = [], array $data = []): string|bool
    {
        if ($value === null || $value === '') {
            return true; // si no es required, pasa
        }

        $passport = trim((string)$value);

        // Longitud entre 6 y 12 caracteres (estándar internacional)
        if (strlen($passport) < 6 || strlen($passport) > 12) {
            return "El número de pasaporte debe tener entre 6 y 12 caracteres.";
        }

        // Solo letras y números (sin espacios ni caracteres especiales)
        if (!preg_match('/^[A-Z0-9]+$/i', $passport)) {
            return "El número de pasaporte solo puede contener letras y números.";
        }

        // Debe contener al menos una letra (la mayoría de pasaportes tienen letras)
        if (!preg_match('/[A-Z]/i', $passport)) {
            return "El número de pasaporte debe contener al menos una letra.";
        }

        return true;
    }

    /**
     * Validate Dominican Republic passport format specifically
     * DR passports have format: 2 letters + 7 digits (e.g., AB1234567)
     */
    protected function validatePassportRD(string $field, $value, array $params = [], array $data = []): string|bool
    {
        if ($value === null || $value === '') {
            return true; // si no es required, pasa
        }

        $passport = strtoupper(trim((string)$value));

        // Formato específico RD: 2 letras + 7 números = 9 caracteres
        if (strlen($passport) !== 9) {
            return "El pasaporte dominicano debe tener 9 caracteres (2 letras + 7 números).";
        }

        // Verificar formato: AA1234567
        if (!preg_match('/^[A-Z]{2}[0-9]{7}$/', $passport)) {
            return "El pasaporte dominicano debe tener el formato: 2 letras seguidas de 7 números (ej: AB1234567).";
        }

        return true;
    }

    /**
     * Alias para compatibilidad
     */
    protected function validateDocRD(string $field, $value, array $params = [], array $data = []): string|bool
    {
        return $this->validateCedulaRD($field, $value, $params, $data);
    }

    /**
     * Validate unique constraint in database
     */
    protected function validateUnique(string $field, $value, array $params, array $data): string|bool
    {
        if ($value === null || $value === '') {
            return true; // Skip if empty (use required for mandatory fields)
        }

        if (empty($params)) {
            return "Unique validation requires table and column parameters.";
        }

        $table = $params[0];
        $column = $params[1] ?? $field;
        $exceptId = $params[2] ?? null; // For updates, exclude current record

        try {
            $query = "SELECT COUNT(*) as count FROM {$table} WHERE {$column} = ?";
            $bindings = [$value];

            if ($exceptId) {
                $query .= " AND id != ?";
                $bindings[] = $exceptId;
            }

            $db = \App\Http\Support\Database::getInstance();
            $stmt = $db->getConnection()->prepare($query);
            $stmt->execute($bindings);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result['count'] > 0) {
                return "The {$field} has already been taken.";
            }

            return true;
        } catch (Exception $e) {
            error_log("Unique validation error: " . $e->getMessage());
            return "Database validation error.";
        }
    }

    /**
     * Validate that value exists in database
     */
    protected function validateExists(string $field, $value, array $params, array $data): string|bool
    {
        if ($value === null || $value === '') {
            return true; // Skip if empty (use required for mandatory fields)
        }

        if (empty($params)) {
            return "Exists validation requires table and column parameters.";
        }

        $table = $params[0];
        $column = $params[1] ?? $field;

        try {
            $query = "SELECT COUNT(*) as count FROM {$table} WHERE {$column} = ?";
            $db = \App\Http\Support\Database::getInstance();
            $stmt = $db->getConnection()->prepare($query);
            $stmt->execute([$value]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result['count'] === 0) {
                return "The selected {$field} is invalid.";
            }

            return true;
        } catch (Exception $e) {
            error_log("Exists validation error: " . $e->getMessage());
            return "Database validation error.";
        }
    }

    /**
     * Validate date format
     */
    protected function validateDate(string $field, $value, array $params, array $data): string|bool
    {
        if ($value === null || $value === '') {
            return true; // Skip if empty (use required for mandatory fields)
        }

        $date = date_create($value);
        if ($date === false) {
            return "The {$field} is not a valid date.";
        }

        return true;
    }

    /**
     * Validate before date
     */
    protected function validateBefore(string $field, $value, array $params, array $data): string|bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        if (empty($params)) {
            return "Before validation requires a date parameter.";
        }

        $beforeDate = $params[0];
        if ($beforeDate === 'today') {
            $beforeDate = date('Y-m-d');
        }

        $date = date_create($value);
        $before = date_create($beforeDate);

        if ($date === false || $before === false) {
            return "The {$field} is not a valid date.";
        }

        if ($date >= $before) {
            return "The {$field} must be a date before {$beforeDate}.";
        }

        return true;
    }

    /**
     * Validate after date
     */
    protected function validateAfter(string $field, $value, array $params, array $data): string|bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        if (empty($params)) {
            return "After validation requires a date parameter.";
        }

        $afterDate = $params[0];
        if ($afterDate === 'today') {
            $afterDate = date('Y-m-d');
        }

        $date = date_create($value);
        $after = date_create($afterDate);

        if ($date === false || $after === false) {
            return "The {$field} is not a valid date.";
        }

        if ($date <= $after) {
            return "The {$field} must be a date after {$afterDate}.";
        }

        return true;
    }

    /**
     * Validate regex pattern
     */
    protected function validateRegex(string $field, $value, array $params, array $data): string|bool
    {
        if ($value === null || $value === '') {
            return true; // Skip if empty (use required for mandatory fields)
        }

        if (empty($params)) {
            return "Regex validation requires a pattern parameter.";
        }

        $pattern = $params[0];
        if (!preg_match($pattern, (string)$value)) {
            return "The {$field} format is invalid.";
        }

        return true;
    }

    /**
     * Validate boolean value
     */
    protected function validateBoolean(string $field, $value, array $params, array $data): string|bool
    {
        if ($value === null || $value === '') {
            return true; // Skip if empty (use required for mandatory fields)
        }

        $validBooleans = [true, false, 1, 0, '1', '0', 'true', 'false', 'on', 'off', 'yes', 'no'];
        
        if (!in_array($value, $validBooleans, true)) {
            return "The {$field} must be true or false.";
        }

        return true;
    }

    /**
     * Validate array
     */
    protected function validateArray(string $field, $value, array $params, array $data): string|bool
    {
        if ($value === null || $value === '') {
            return true; // Skip if empty (use required for mandatory fields)
        }

        if (!is_array($value)) {
            return "The {$field} must be an array.";
        }

        return true;
    }

    /**
     * Validate nullable (always passes, used for optional fields)
     */
    protected function validateNullable(string $field, $value, array $params, array $data): string|bool
    {
        return true; // Always passes, used to mark fields as optional
    }

    /**
     * Validate greater than or equal to another field
     */
    protected function validateGte(string $field, $value, array $params, array $data): string|bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        if (empty($params)) {
            return "Gte validation requires a field parameter.";
        }

        $otherField = $params[0];
        $otherValue = $data[$otherField] ?? null;

        if ($otherValue === null || $otherValue === '') {
            return true; // Skip if other field is empty
        }

        if (!is_numeric($value) || !is_numeric($otherValue)) {
            return "The {$field} and {$otherField} must be numeric for comparison.";
        }

        if ((float)$value < (float)$otherValue) {
            return "The {$field} must be greater than or equal to {$otherField}.";
        }

        return true;
    }

    /**
     * Validate less than or equal to another field
     */
    protected function validateLte(string $field, $value, array $params, array $data): string|bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        if (empty($params)) {
            return "Lte validation requires a field parameter.";
        }

        $otherField = $params[0];
        $otherValue = $data[$otherField] ?? null;

        if ($otherValue === null || $otherValue === '') {
            return true; // Skip if other field is empty
        }

        if (!is_numeric($value) || !is_numeric($otherValue)) {
            return "The {$field} and {$otherField} must be numeric for comparison.";
        }

        if ((float)$value > (float)$otherValue) {
            return "The {$field} must be less than or equal to {$otherField}.";
        }

        return true;
    }

    // ==================== LOGGING & ERRORS ====================

    /**
     * Log an error
     */
    protected function logError(string $message, array $context = []): void
    {
        $this->logger->logError(new \Exception($message), $context);
    }

    /**
     * Log user activity
     */
    protected function logActivity(string $action, array $context = []): void
    {
        $this->logger->logUserActivity($action, $this->user() ?? [], $context);
    }

    /**
     * Log security event
     */
    protected function logSecurity(string $event, array $context = []): void
    {
        $this->logger->logSecurity($event, $context);
    }

    /**
     * Log performance metric
     */
    protected function logPerformance(string $operation, float $executionTime, array $context = []): void
    {
        $this->logger->logPerformance($operation, $executionTime, $context);
    }

    /**
     * Handle exceptions and return appropriate response
     */
    protected function handleException(Exception $e, bool $isApi = false): void
    {
        $this->logger->logError($e, [
            'controller' => get_class($this),
            'method' => debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2)[1]['function'] ?? 'unknown',
            'url' => $_SERVER['REQUEST_URI'] ?? '',
            'user_id' => $this->userId(),
        ]);

        if ($isApi) {
            $this->jsonError('An error occurred while processing your request.', 500);
        } else {
            // Si el usuario está autenticado, redirigir al dashboard
            // Si no está autenticado, redirigir al login
            $redirectUrl = $this->isAuthenticated() ? url('/dashboard') : url('/login');
            $this->redirectWithError($redirectUrl, 'An error occurred. Please try again.');
        }
    }

    /**
     * Handle API exceptions with proper logging
     */
    protected function handleApiException(Exception $e, string $operation = 'api_request'): void
    {
        $this->logger->logError($e, [
            'controller' => get_class($this),
            'operation' => $operation,
            'url' => $_SERVER['REQUEST_URI'] ?? '',
            'method' => $_SERVER['REQUEST_METHOD'] ?? 'GET',
            'user_id' => $this->userId(),
        ]);

        $this->jsonError('An error occurred while processing your request.', 500);
    }

    /**
     * Validate data and fail with JSON error if validation fails
     */
    protected function validateOrFail(array $data, array $rules): void
    {
        $errors = $this->validate($data, $rules);
        
        if (!empty($errors)) {
            $this->jsonError('Validation failed', 422, $errors);
        }
    }

    // ==================== MODEL-SPECIFIC METHODS ====================

    // ==================== USER METHODS ====================

    /**
     * Get user by ID with relationships
     */
    protected function getUserWithRelations(int $userId): ?\App\Models\User
    {
        // Por ahora, solo obtener el usuario sin relaciones complejas
        // TODO: Implementar sistema de relaciones completo
        return \App\Models\User::find($userId);
    }

    /**
     * Get user statistics
     */
    protected function getUserStats(int $userId): array
    {
        $user = \App\Models\User::find($userId);
        if (!$user) {
            return [];
        }

        return [
            'dias_registrado' => $user->fecha_registro ? (new \DateTime($user->fecha_registro))->diff(new \DateTime())->days : 0,
            'ultimo_login' => $user->ultimo_login,
            'notificaciones_pendientes' => 0, // TODO: Implementar contador de notificaciones
            'email_verificado' => $user->email_verificado,
            'tiene_2fa' => false, // TODO: Implementar 2FA
            'perfil_completo' => !empty($user->nombre) && !empty($user->apellido) && !empty($user->email),
            'porcentaje_perfil' => 75, // TODO: Calcular porcentaje real
            'roles' => [], // TODO: Implementar roles
            'permisos_directos' => [], // TODO: Implementar permisos
        ];
    }

    /**
     * Search users with pagination
     */
    protected function searchUsers(string $term, int $perPage = 15): array
    {
        $query = \App\Models\User::where('activo', true);

        if (!empty($term)) {
            $query->where(function($q) use ($term) {
                $q->where('nombre', 'LIKE', "%{$term}%")
                  ->orWhere('apellido', 'LIKE', "%{$term}%")
                  ->orWhere('email', 'LIKE', "%{$term}%")
                  ->orWhere('telefono', 'LIKE', "%{$term}%");
            });
        }

        return $query->with(['roles', 'configuracion'])
                    ->orderBy('fecha_registro', 'desc')
                    ->paginate($perPage);
    }

    /**
     * Get users by role
     */
    protected function getUsersByRole(string $roleName): \App\Http\Support\Collection
    {
        return \App\Models\User::whereHas('roles', function($query) use ($roleName) {
            $query->where('nombre', '=', $roleName);
        })->where('activo', true)->get();
    }

    /**
     * Get users with upcoming birthdays
     */
    protected function getUsersWithUpcomingBirthdays(int $days = 7): \App\Http\Support\Collection
    {
        return \App\Models\User::cumpleanosProximos($days);
    }

    /**
     * Update user profile
     */
    protected function updateUserProfile(int $userId, array $data): bool
    {
        $user = \App\Models\User::find($userId);
        if (!$user) {
            return false;
        }

        // Remove sensitive fields
        unset($data['password'], $data['email'], $data['nivel']);

        return $user->update($data);
    }

    /**
     * Assign role to user
     */
    protected function assignRoleToUser(int $userId, string $roleName): bool
    {
        $user = \App\Models\User::find($userId);
        $role = \App\Models\Role::where('nombre', $roleName)->first();

        if (!$user || !$role) {
            return false;
        }

        // Check if user already has this role
        if ($user->hasRole($roleName)) {
            return true;
        }

        return $user->roles()->attach($role->id);
    }

    /**
     * Remove role from user
     */
    protected function removeRoleFromUser(int $userId, string $roleName): bool
    {
        $user = \App\Models\User::find($userId);
        $role = \App\Models\Role::where('nombre', $roleName)->first();

        if (!$user || !$role) {
            return false;
        }

        return $user->roles()->detach($role->id);
    }

    /**
     * Check if user has permission
     */
    protected function userHasPermission(int $userId, string $permission): bool
    {
        $user = \App\Models\User::find($userId);
        return $user ? $user->hasPermissionTo($permission) : false;
    }

    // ==================== ROLE METHODS ====================

    /**
     * Get all roles with permissions
     */
    protected function getRolesWithPermissions(): \App\Http\Support\Collection
    {
        return \App\Models\Role::with('permisos')
                              ->where('activo', true)
                              ->orderBy('nivel_jerarquico', 'asc')
                              ->get();
    }

    /**
     * Create role with permissions
     */
    protected function createRoleWithPermissions(array $roleData, array $permissions = []): ?\App\Models\Role
    {
        try {
            $role = \App\Models\Role::create($roleData);
            
            if (!empty($permissions)) {
                $role->syncPermissions($permissions);
            }
            
            return $role;
        } catch (Exception $e) {
            $this->logError('Error creating role: ' . $e->getMessage(), $roleData);
            return null;
        }
    }

    /**
     * Update role permissions
     */
    protected function updateRolePermissions(int $roleId, array $permissions): bool
    {
        $role = \App\Models\Role::find($roleId);
        if (!$role) {
            return false;
        }

        try {
            $role->syncPermissions($permissions);
            return true;
        } catch (Exception $e) {
            $this->logError('Error updating role permissions: ' . $e->getMessage(), [
                'role_id' => $roleId,
                'permissions' => $permissions
            ]);
            return false;
        }
    }

    /**
     * Get role by name
     */
    protected function getRoleByName(string $name): ?\App\Models\Role
    {
        return \App\Models\Role::where('nombre', $name)->first();
    }

    // ==================== PERMISSION METHODS ====================

    /**
     * Get all permissions grouped by category
     */
    protected function getPermissionsGrouped(): array
    {
        $permissions = \App\Models\Permiso::where('activo', '=', true)
                                         ->orderBy('categoria')
                                         ->orderBy('nombre')
                                         ->get();

        // Convertir a array y asegurar que los datos estén disponibles
        return $permissions->map(function($permission) {
            return [
                'id' => $permission->id,
                'nombre' => $permission->nombre,
                'codigo' => $permission->codigo,
                'descripcion' => $permission->descripcion,
                'modulo' => $permission->modulo,
                'categoria' => $permission->categoria,
                'activo' => $permission->activo,
                'created_at' => $permission->created_at,
                'updated_at' => $permission->updated_at
            ];
        })->toArray();
    }

    /**
     * Create permission
     */
    protected function createPermission(array $permissionData): ?\App\Models\Permiso
    {
        try {
            return \App\Models\Permiso::create($permissionData);
        } catch (Exception $e) {
            $this->logError('Error creating permission: ' . $e->getMessage(), $permissionData);
            return null;
        }
    }

    /**
     * Get permissions for user (direct + through roles)
     */
    protected function getUserPermissions(int $userId): array
    {
        $user = \App\Models\User::find($userId);
        if (!$user) {
            return [];
        }

        $directPermissions = $user->permisos()->pluck('nombre')->toArray();
        $rolePermissions = $user->roles()->with('permisos')->get()
                               ->pluck('permisos')
                               ->flatten()
                               ->pluck('nombre')
                               ->toArray();

        return array_unique(array_merge($directPermissions, $rolePermissions));
    }

    // ==================== CONTACT MESSAGE METHODS ====================

    /**
     * Get contact messages with filters
     */
    protected function getContactMessages(array $filters = [], int $perPage = 15): array
    {
        $query = \App\Models\ContactMessage::with(['assignedUser', 'replies', 'attachments']);

        // Apply filters
        if (!empty($filters['status'])) {
            $query->where('status', '=', $filters['status']);
        }

        if (!empty($filters['priority'])) {
            $query->where('priority', '=', $filters['priority']);
        }

        if (!empty($filters['message_type'])) {
            $query->where('message_type', '=', $filters['message_type']);
        }

        if (!empty($filters['assigned_to'])) {
            $query->where('assigned_to', '=', $filters['assigned_to']);
        }

        if (!empty($filters['is_read'])) {
            $query->where('is_read', '=', $filters['is_read']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('subject', 'LIKE', "%{$search}%")
                  ->orWhere('message', 'LIKE', "%{$search}%");
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Get contact message statistics
     */
    protected function getContactMessageStats(): array
    {
        return [
            'total' => \App\Models\ContactMessage::count(),
            'new' => \App\Models\ContactMessage::where('status', \App\Models\ContactMessage::STATUS_NEW)->count(),
            'in_progress' => \App\Models\ContactMessage::where('status', \App\Models\ContactMessage::STATUS_IN_PROGRESS)->count(),
            'replied' => \App\Models\ContactMessage::where('status', \App\Models\ContactMessage::STATUS_REPLIED)->count(),
            'resolved' => \App\Models\ContactMessage::where('status', \App\Models\ContactMessage::STATUS_RESOLVED)->count(),
            'unread' => \App\Models\ContactMessage::where('is_read', false)->count(),
            'today' => \App\Models\ContactMessage::whereDate('created_at', today())->count(),
            'this_week' => \App\Models\ContactMessage::whereBetween('created_at', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])->count(),
        ];
    }

    /**
     * Create contact message
     */
    protected function createContactMessage(array $data): ?\App\Models\ContactMessage
    {
        try {
            // Add IP and user agent
            $data['ip_address'] = $_SERVER['REMOTE_ADDR'] ?? null;
            $data['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? null;
            $data['referrer'] = $_SERVER['HTTP_REFERER'] ?? null;

            return \App\Models\ContactMessage::create($data);
        } catch (Exception $e) {
            $this->logError('Error creating contact message: ' . $e->getMessage(), $data);
            return null;
        }
    }

    /**
     * Mark contact message as read
     */
    protected function markContactMessageAsRead(int $messageId): bool
    {
        $message = \App\Models\ContactMessage::find($messageId);
        return $message ? $message->markAsRead() : false;
    }

    /**
     * Assign contact message to user
     */
    protected function assignContactMessage(int $messageId, int $userId): bool
    {
        $message = \App\Models\ContactMessage::find($messageId);
        $user = \App\Models\User::find($userId);

        if (!$message || !$user) {
            return false;
        }

        return $message->assignTo($user);
    }

    // ==================== NOTIFICATION METHODS ====================

    /**
     * Get user notifications
     */
    protected function getUserNotifications(int $userId, int $limit = 20): \App\Http\Support\Collection
    {
        // Por ahora, devolver una colección vacía
        // TODO: Implementar consulta de notificaciones
        return \App\Http\Support\Collection::make([]);
    }

    /**
     * Get unread notifications count
     */
    protected function getUnreadNotificationsCount(int $userId): int
    {
        return \App\Models\Notificacion::where('usuario_id', '=', $userId)
                                      ->where('leida', '=', false)
                                      ->count();
    }

    /**
     * Mark notification as read
     */
    protected function markNotificationAsRead(int $notificationId): bool
    {
        $notification = \App\Models\Notificacion::find($notificationId);
        if (!$notification) {
            return false;
        }

        $notification->leida = true;
        $notification->fecha_lectura = now();
        return $notification->save();
    }

    /**
     * Create notification
     */
    protected function createNotification(int $userId, string $titulo, string $mensaje, string $tipo = 'info'): ?\App\Models\Notificacion
    {
        try {
            return \App\Models\Notificacion::create([
                'usuario_id' => $userId,
                'titulo' => $titulo,
                'mensaje' => $mensaje,
                'tipo' => $tipo,
                'leida' => false,
                'fecha_creacion' => now(),
            ]);
        } catch (Exception $e) {
            $this->logError('Error creating notification: ' . $e->getMessage(), [
                'user_id' => $userId,
                'titulo' => $titulo
            ]);
            return null;
        }
    }

    // ==================== AUDIT METHODS ====================

    /**
     * Get user audit logs
     */
    protected function getUserAuditLogs(int $userId, int $limit = 50): \App\Http\Support\Collection
    {
        // Por ahora, devolver una colección vacía
        // TODO: Implementar consulta de auditoría
        return \App\Http\Support\Collection::make([]);
    }

    /**
     * Create audit log
     */
    protected function createAuditLog(string $accion, array $datos = [], ?int $userId = null): ?\App\Models\Auditoria
    {
        try {
            return \App\Models\Auditoria::create([
                'usuario_id' => $userId ?? $this->userId(),
                'accion' => $accion,
                'tabla_afectada' => $datos['tabla'] ?? null,
                'registro_id' => $datos['registro_id'] ?? null,
                'datos_anteriores' => $datos['datos_anteriores'] ?? null,
                'datos_nuevos' => $datos['datos_nuevos'] ?? null,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
                'fecha_creacion' => date('Y-m-d H:i:s'),
            ]);
        } catch (Exception $e) {
            $this->logError('Error creating audit log: ' . $e->getMessage(), [
                'accion' => $accion,
                'user_id' => $userId
            ]);
            return null;
        }
    }

    // ==================== DEPARTMENT METHODS ====================

    /**
     * Get all departments
     */
    protected function getDepartments(): \App\Http\Support\Collection
    {
        return \App\Models\Departamento::where('activo', true)
                                      ->orderBy('nombre')
                                      ->get();
    }

    /**
     * Get department with positions
     */
    protected function getDepartmentWithPositions(int $departmentId): ?\App\Models\Departamento
    {
        return \App\Models\Departamento::with('posiciones')
                                      ->find($departmentId);
    }

    // ==================== POSITION METHODS ====================

    /**
     * Get positions by department
     */
    protected function getPositionsByDepartment(int $departmentId): \App\Http\Support\Collection
    {
        return \App\Models\Posicion::where('departamento_id', $departmentId)
                                   ->where('activo', true)
                                   ->orderBy('nombre')
                                   ->get();
    }

    /**
     * Get all positions
     */
    protected function getAllPositions(): \App\Http\Support\Collection
    {
        return \App\Models\Posicion::with('departamento')
                                   ->where('activo', true)
                                   ->orderBy('nombre')
                                   ->get();
    }

    // ==================== SESSION METHODS ====================

    /**
     * Get user sessions
     */
    protected function getUserSessions(int $userId): \App\Http\Support\Collection
    {
        return \App\Models\Sesion::where('usuario_id', $userId)
                                 ->orderBy('fecha_creacion', 'desc')
                                 ->get();
    }

    /**
     * Invalidate user sessions
     */
    protected function invalidateUserSessions(int $userId, bool $exceptCurrent = true): bool
    {
        $query = \App\Models\Sesion::where('usuario_id', $userId);

        if ($exceptCurrent) {
            $currentSessionId = session_id();
            $query->where('id', '!=', $currentSessionId);
        }

        return $query->update(['activa' => false]);
    }

    // ==================== UTILITY METHODS ====================

    /**
     * Get system statistics
     */
    protected function getSystemStats(): array
    {
        return [
            'users' => [
                'total' => \App\Models\User::count(),
                'active' => \App\Models\User::where('activo', true)->count(),
                'verified' => \App\Models\User::where('email_verificado', true)->count(),
                'new_today' => \App\Models\User::whereDate('fecha_registro', today())->count(),
            ],
            'roles' => [
                'total' => \App\Models\Role::count(),
                'active' => \App\Models\Role::where('activo', true)->count(),
            ],
            'permissions' => [
                'total' => \App\Models\Permiso::count(),
                'active' => \App\Models\Permiso::where('activo', true)->count(),
            ],
            'contact_messages' => $this->getContactMessageStats(),
            'notifications' => [
                'total' => \App\Models\Notificacion::count(),
                'unread' => \App\Models\Notificacion::where('leida', false)->count(),
            ],
        ];
    }

    /**
     * Get dashboard data for user
     */
    protected function getDashboardData(int $userId): array
    {
        $user = \App\Models\User::find($userId);
        if (!$user) {
            return [];
        }

        return [
            'user' => $user,
            'stats' => $this->getUserStats($userId),
            'notifications' => $this->getUserNotifications($userId, 10),
            'unread_count' => $this->getUnreadNotificationsCount($userId),
            'recent_activities' => $this->getUserAuditLogs($userId, 10),
            'upcoming_birthdays' => $this->getUsersWithUpcomingBirthdays(7),
        ];
    }

    /**
     * Check if user can perform action
     */
    protected function canUserPerformAction(int $userId, string $action): bool
    {
        $user = \App\Models\User::find($userId);
        if (!$user) {
            return false;
        }

        return $user->hasPermissionTo($action);
    }

    /**
     * Get user permissions for specific resource
     */
    protected function getUserResourcePermissions(int $userId, string $resource): array
    {
        $user = \App\Models\User::find($userId);
        if (!$user) {
            return [];
        }

        $allPermissions = $this->getUserPermissions($userId);
        
        return array_filter($allPermissions, function($permission) use ($resource) {
            return strpos($permission, $resource . '.') === 0;
        });
    }
}
