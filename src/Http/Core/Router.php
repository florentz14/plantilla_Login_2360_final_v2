<?php

declare(strict_types=1);

namespace App\Http\Core;

use Exception;
use Closure;
use InvalidArgumentException;
use App\Http\Core\Container;

/**
 * Laravel-Style Router with Full Feature Set
 * 
 * Enrutador completo imitando Laravel con todas las características:
 * - Route Groups con middleware, prefix, namespace, domain, name
 * - Resource & API Resources
 * - Route Caching & Optimization
 * - Named Routes & URL Generation
 * - Route Parameters & Constraints
 * - Route Model Binding
 * - Fallback Routes
 * 
 * @version 3.0.0
 * @author Florentino Baez
 * @license MIT
 */
class Router
{
    /** @var array<string, array<string, RouteDefinition>> */
    protected array $routes = [];
    
    /** @var Container|null */
    protected ?Container $container = null;

    /** @var array<string, RouteDefinition> */
    protected array $namedRoutes = [];

    /** @var array<string, mixed> */
    protected array $groupStack = [];

    /** @var RouteDefinition|null */
    protected ?RouteDefinition $lastRoute = null;

    /** @var array<string, string> */
    protected array $globalWheres = [];

    /** @var array<string, callable> */
    protected array $bindings = [];

    /** @var Closure|null */
    protected ?Closure $fallback = null;

    /** @var bool */
    protected bool $compiled = false;

    /** @var array<string, mixed> */
    protected array $compiledRoutes = [];

    protected string $currentMethod = 'GET';
    protected string $currentPath = '/';

    public function __construct(string $method = null, string $path = null, ?Container $container = null)
    {
        $this->currentMethod = strtoupper($method ?? $_SERVER['REQUEST_METHOD'] ?? 'GET');
        $this->currentPath = $this->normalizePath($path ?? $_SERVER['REQUEST_URI'] ?? '/');
        $this->container = $container;
    }
    
    public function setContainer(Container $container): self
    {
        $this->container = $container;
        return $this;
    }

    // ==========================================
    // HTTP VERB METHODS
    // ==========================================

    public function get(string $uri, mixed $action = null): RouteDefinition
    {
        return $this->addRoute(['GET', 'HEAD'], $uri, $action);
    }

    public function post(string $uri, mixed $action = null): RouteDefinition
    {
        return $this->addRoute('POST', $uri, $action);
    }

    public function put(string $uri, mixed $action = null): RouteDefinition
    {
        return $this->addRoute('PUT', $uri, $action);
    }

    public function patch(string $uri, mixed $action = null): RouteDefinition
    {
        return $this->addRoute('PATCH', $uri, $action);
    }

    public function delete(string $uri, mixed $action = null): RouteDefinition
    {
        return $this->addRoute('DELETE', $uri, $action);
    }

    public function options(string $uri, mixed $action = null): RouteDefinition
    {
        return $this->addRoute('OPTIONS', $uri, $action);
    }

    public function match(array|string $methods, string $uri, mixed $action = null): RouteDefinition
    {
        return $this->addRoute($methods, $uri, $action);
    }

    public function any(string $uri, mixed $action = null): RouteDefinition
    {
        return $this->addRoute(['GET', 'HEAD', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'], $uri, $action);
    }

    public function redirect(string $uri, string $destination, int $status = 302): RouteDefinition
    {
        return $this->any($uri, function () use ($destination, $status) {
            header("Location: {$destination}", true, $status);
            exit;
        });
    }

    public function permanentRedirect(string $uri, string $destination): RouteDefinition
    {
        return $this->redirect($uri, $destination, 301);
    }

    public function view(string $uri, string $view, array $data = []): RouteDefinition
    {
        return $this->get($uri, function () use ($view, $data) {
            // Try to use our View instance from container first
            if ($this->container) {
                try {
                    // Try both 'view' alias and View::class
                    if ($this->container->has('view')) {
                        $viewInstance = $this->container->get('view');
                    } elseif ($this->container->has(\App\Http\Core\View::class)) {
                        $viewInstance = $this->container->get(\App\Http\Core\View::class);
                    } else {
                        throw new Exception("View not found in container");
                    }
                    
                    return $viewInstance->render($view, $data);
                } catch (Exception $e) {
                    // Fall back to global function if container fails
                }
            }
            
            // Fall back to global view function
            if (function_exists('view')) {
                return view($view, $data);
            }
            
            throw new Exception("View system not available");
        });
    }

    // ==========================================
    // ROUTE REGISTRATION
    // ==========================================

    protected function addRoute(array|string $methods, string $uri, mixed $action): RouteDefinition
    {
        $methods = is_array($methods) ? $methods : [$methods];
        $methods = array_map('strtoupper', $methods);

        $route = new RouteDefinition($methods, $this->prefix($uri), $action);
        
        // Apply group attributes
        $this->applyGroupAttributes($route);
        
        // Store route for each method
        foreach ($methods as $method) {
            $this->routes[$method][$route->getUri()] = $route;
        }

        $this->lastRoute = $route;
        $this->compiled = false; // Mark as needing recompilation

        return $route;
    }

    // ==========================================
    // ROUTE GROUPS
    // ==========================================

    public function group(array $attributes, Closure $routes): void
    {
        $this->updateGroupStack($attributes);
        $routes($this);
        array_pop($this->groupStack);
    }

    public function prefix(string $prefix): string
    {
        if (empty($this->groupStack)) {
            return $this->normalizePath($prefix);
        }

        $groupPrefix = '';
        foreach ($this->groupStack as $group) {
            if (!empty($group['prefix'])) {
                $groupPrefix .= '/' . trim($group['prefix'], '/');
            }
        }

        return $this->normalizePath($groupPrefix . '/' . trim($prefix, '/'));
    }

    public function middleware(string|array $middleware): static
    {
        if ($this->lastRoute) {
            $this->lastRoute->middleware($middleware);
        }
        return $this;
    }

    // ==========================================
    // RESOURCE ROUTES
    // ==========================================

    public function resource(string $name, string $controller, array $options = []): void
    {
        $registrar = new ResourceRegistrar($this);
        $registrar->register($name, $controller, $options);
    }

    public function apiResource(string $name, string $controller, array $options = []): void
    {
        $options['except'] = array_merge(
            $options['except'] ?? [],
            ['create', 'edit']
        );
        $this->resource($name, $controller, $options);
    }

    public function resources(array $resources, array $options = []): void
    {
        foreach ($resources as $name => $controller) {
            $this->resource($name, $controller, $options);
        }
    }

    public function apiResources(array $resources, array $options = []): void
    {
        foreach ($resources as $name => $controller) {
            $this->apiResource($name, $controller, $options);
        }
    }

    // ==========================================
    // ROUTE CONSTRAINTS & BINDINGS
    // ==========================================

    public function where(string|array $name, ?string $expression = null): static
    {
        if ($this->lastRoute) {
            $constraints = is_array($name) ? $name : [$name => $expression];
            $this->lastRoute->where($constraints);
        }
        return $this;
    }

    public function whereNumber(string|array $parameters): static
    {
        return $this->assignExpressionToParameters($parameters, '[0-9]+');
    }

    public function whereAlpha(string|array $parameters): static
    {
        return $this->assignExpressionToParameters($parameters, '[a-zA-Z]+');
    }

    public function whereAlphaNumeric(string|array $parameters): static
    {
        return $this->assignExpressionToParameters($parameters, '[a-zA-Z0-9]+');
    }

    public function whereUuid(string|array $parameters): static
    {
        return $this->assignExpressionToParameters($parameters, '[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}');
    }

    public function whereUlid(string|array $parameters): static
    {
        return $this->assignExpressionToParameters($parameters, '[0-7][0-9A-HJKMNP-TV-Z]{25}');
    }

    public function whereIn(string $parameter, array $values): static
    {
        return $this->where($parameter, '(' . implode('|', $values) . ')');
    }

    protected function assignExpressionToParameters(string|array $parameters, string $expression): static
    {
        $parameters = is_array($parameters) ? $parameters : [$parameters];
        
        foreach ($parameters as $parameter) {
            $this->where($parameter, $expression);
        }

        return $this;
    }

    public function pattern(string $key, string $pattern): void
    {
        $this->globalWheres[$key] = $pattern;
    }

    public function patterns(array $patterns): void
    {
        foreach ($patterns as $key => $pattern) {
            $this->pattern($key, $pattern);
        }
    }

    public function bind(string $key, callable|string $binder): void
    {
        $this->bindings[$key] = $binder;
    }

    // ==========================================
    // NAMED ROUTES & URL GENERATION
    // ==========================================

    public function name(string $name): static
    {
        if ($this->lastRoute) {
            $fullName = $this->getGroupName() . $name;
            $this->lastRoute->name($fullName);
            $this->namedRoutes[$fullName] = $this->lastRoute;
        }
        return $this;
    }

    public function route(string $name, array $parameters = [], bool $absolute = true): string
    {
        if (!isset($this->namedRoutes[$name])) {
            throw new InvalidArgumentException("Route [{$name}] not defined.");
        }

        $route = $this->namedRoutes[$name];
        return $this->buildUrl($route, $parameters, $absolute);
    }

    public function url(string $path, array $parameters = [], ?bool $secure = null): string
    {
        $path = ltrim($path, '/');

        foreach ($parameters as $key => $value) {
            $path = str_replace('{' . $key . '}', (string) $value, $path);
        }

        $scheme = $secure === true ? 'https://' : ($secure === false ? 'http://' : '//');
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        
        return $scheme . $host . '/' . $path;
    }

    public function current(): ?RouteDefinition
    {
        return $this->findRoute($this->currentMethod, $this->currentPath);
    }

    public function currentRouteName(): ?string
    {
        $route = $this->current();
        return $route?->getName();
    }

    public function is(string ...$patterns): bool
    {
        $currentName = $this->currentRouteName();
        if (!$currentName) {
            return false;
        }

        foreach ($patterns as $pattern) {
            if (fnmatch($pattern, $currentName)) {
                return true;
            }
        }

        return false;
    }

    // ==========================================
    // FALLBACK ROUTES
    // ==========================================

    public function fallback(callable $action): RouteDefinition
    {
        $this->fallback = $action instanceof Closure ? $action : Closure::fromCallable($action);
        
        return new RouteDefinition(
            ['GET', 'HEAD', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],
            '/{fallbackPlaceholder}',
            $this->fallback
        );
    }

    // ==========================================
    // ROUTE DISPATCHING
    // ==========================================

    public function dispatch(): mixed
    {
        // Initialize session FIRST, before any processing
        $this->initializeSession();
        
        $this->compileRoutes();

        $route = $this->findRoute($this->currentMethod, $this->currentPath);

        if (!$route) {
            if ($this->fallback) {
                return ($this->fallback)();
            }
            $this->abort(404);
        }

        return $this->runRoute($route);
    }

    protected function runRoute(RouteDefinition $route): mixed
    {
        // Extract parameters
        $parameters = $this->extractParameters($route, $this->currentPath);
        
        // Resolve bindings
        $parameters = $this->resolveBindings($parameters);
        
        // Run middleware
        $this->runMiddleware($route->getMiddleware());
        
        // Execute action
        return $this->executeAction($route->getAction(), $parameters);
    }

    protected function executeAction(mixed $action, array $parameters): mixed
    {
        if ($action instanceof Closure) {
            return $action(...array_values($parameters));
        }

        if (is_array($action) && count($action) === 2) {
            [$controller, $method] = $action;
            
            if (is_string($controller)) {
                if (!class_exists($controller)) {
                    throw new Exception("Controller [{$controller}] not found.");
                }
                
                // Try to get controller from container first, fallback to new instance
                if ($this->container && $this->container->has($controller)) {
                    $controller = $this->container->get($controller);
                } else {
                    // Use helper function to get controller with proper container injection
                    if (function_exists('get_controller')) {
                        $controllerName = str_replace('App\\Http\\Controllers\\', '', $controller);
                        $controllerName = str_replace('Controller', '', $controllerName);
                        $controller = get_controller($controllerName);
                    } else {
                        $controller = new $controller();
                        
                        // If controller has setContainer method, inject the container
                        if (method_exists($controller, 'setContainer')) {
                            $controller->setContainer($this->container);
                        }
                    }
                }
            }

            if (!method_exists($controller, $method)) {
                throw new Exception("Method [{$method}] not found in controller.");
            }

            return $controller->{$method}(...array_values($parameters));
        }

        if (is_string($action) && str_contains($action, '@')) {
            [$controller, $method] = explode('@', $action, 2);
            
            if (!str_contains($controller, '\\')) {
                $controller = 'App\\Http\\Controllers\\' . $controller;
            }

            return $this->executeAction([$controller, $method], $parameters);
        }

        if (is_callable($action)) {
            return $action(...array_values($parameters));
        }

        throw new Exception("Invalid route action.");
    }

    protected function runMiddleware(array $middleware): void
    {
        foreach ($middleware as $middlewareName) {
            if (is_string($middlewareName)) {
                // Try to get middleware from MiddlewareManager first
                if (class_exists('App\\Http\\Core\\MiddlewareManager')) {
                    try {
                        $middlewareInstance = \App\Http\Core\MiddlewareManager::get($middlewareName);
                        if (is_callable($middlewareInstance)) {
                            $middlewareInstance($_SERVER);
                            continue;
                        }
                    } catch (\InvalidArgumentException $e) {
                        // Middleware not found in MiddlewareManager, try as class
                    }
                }
                
                // Try as class if not found in MiddlewareManager
                if (class_exists($middlewareName)) {
                    $instance = new $middlewareName();
                    
                    if (method_exists($instance, 'handle')) {
                        $result = $instance->handle();
                        if ($result !== null) {
                            echo $result;
                            exit;
                        }
                    }
                }
            }
        }
    }
    
    protected function initializeSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            // Configurar sesión básica ANTES de session_start()
            ini_set('session.cookie_lifetime', 7200);
            ini_set('session.cookie_path', '/');
            ini_set('session.cookie_httponly', '1');
            ini_set('session.cookie_samesite', 'Lax');
            ini_set('session.use_strict_mode', '1');
            ini_set('session.use_only_cookies', '1');
            ini_set('session.cookie_secure', '0'); // Para desarrollo local
            ini_set('session.cookie_domain', ''); // Para desarrollo local
            
            // Iniciar sesión
            session_start();
        }
    }

    // ==========================================
    // ROUTE COMPILATION & OPTIMIZATION
    // ==========================================

    protected function compileRoutes(): void
    {
        if ($this->compiled) {
            return;
        }

        foreach ($this->routes as $method => $routes) {
            foreach ($routes as $route) {
                $this->compileRoute($route);
            }
        }

        $this->compiled = true;
    }

    protected function compileRoute(RouteDefinition $route): void
    {
        $uri = $route->getUri();
        $wheres = array_merge($this->globalWheres, $route->getWheres());
        
        $pattern = preg_replace_callback('/\{([^}?]+)(\?)?\}/', function ($matches) use ($wheres) {
            $name = $matches[1];
            $optional = isset($matches[2]);
            $constraint = $wheres[$name] ?? '[^/]+';
            
            if ($optional) {
                return "(?:/(?<{$name}>{$constraint}))?";
            }
            
            return "(?<{$name}>{$constraint})";
        }, $uri);

        $route->setCompiledPattern('#^' . $pattern . '$#u');
    }

    protected function findRoute(string $method, string $path): ?RouteDefinition
    {
        if (!isset($this->routes[$method])) {
            return null;
        }

        // Try exact match first
        if (isset($this->routes[$method][$path])) {
            return $this->routes[$method][$path];
        }

        // Try pattern matching
        foreach ($this->routes[$method] as $route) {
            if ($route->matches($path)) {
                return $route;
            }
        }

        return null;
    }

    protected function extractParameters(RouteDefinition $route, string $path): array
    {
        $pattern = $route->getCompiledPattern();
        
        if (preg_match($pattern, $path, $matches)) {
            return array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
        }

        return [];
    }

    protected function resolveBindings(array $parameters): array
    {
        foreach ($parameters as $key => $value) {
            if (isset($this->bindings[$key])) {
                $binding = $this->bindings[$key];
                
                if (is_callable($binding)) {
                    $parameters[$key] = $binding($value);
                } elseif (is_string($binding) && class_exists($binding)) {
                    // Assume it's a model class
                    $parameters[$key] = $binding::find($value);
                    
                    if (!$parameters[$key]) {
                        $this->abort(404);
                    }
                }
            }
        }

        return $parameters;
    }

    // ==========================================
    // UTILITY METHODS
    // ==========================================

    protected function updateGroupStack(array $attributes): void
    {
        $this->groupStack[] = $attributes;
    }

    protected function applyGroupAttributes(RouteDefinition $route): void
    {
        foreach ($this->groupStack as $group) {
            if (isset($group['middleware'])) {
                $middleware = is_array($group['middleware']) ? $group['middleware'] : [$group['middleware']];
                $route->middleware($middleware);
            }

            if (isset($group['namespace'])) {
                $route->setNamespace($group['namespace']);
            }

            if (isset($group['domain'])) {
                $route->domain($group['domain']);
            }

            if (isset($group['where'])) {
                $route->where($group['where']);
            }
        }
    }

    protected function getGroupName(): string
    {
        $name = '';
        foreach ($this->groupStack as $group) {
            if (isset($group['as'])) {
                $name .= $group['as'];
            }
        }
        return $name;
    }

    protected function buildUrl(RouteDefinition $route, array $parameters, bool $absolute): string
    {
        $uri = $route->getUri();
        
        foreach ($parameters as $key => $value) {
            $uri = str_replace('{' . $key . '}', (string) $value, $uri);
            $uri = str_replace('{' . $key . '?}', (string) $value, $uri);
        }

        // Remove unused optional parameters
        $uri = preg_replace('/\{[^}]+\?\}/', '', $uri);
        $uri = rtrim($uri, '/') ?: '/';

        if ($absolute) {
            $scheme = ($_SERVER['HTTPS'] ?? null) === 'on' ? 'https://' : 'http://';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            return $scheme . $host . $uri;
        }

        return $uri;
    }

    protected function normalizePath(string $path): string
    {
        // Remove query string
        $path = parse_url($path, PHP_URL_PATH) ?? $path;
        
        // Normalize slashes
        $path = '/' . trim($path, '/');
        
        return $path === '' ? '/' : $path;
    }

    protected function abort(int $code, string $message = ''): void
    {
        http_response_code($code);
        
        if (function_exists('view')) {
            try {
                echo view("errors/{$code}", [
                    'title' => $this->getErrorTitle($code),
                    'message' => $message ?: $this->getErrorMessage($code),
                    'code' => $code
                ]);
                exit;
            } catch (Exception $e) {
                // Fall through to default handling
            }
        }

        echo $this->getDefaultErrorPage($code, $message);
        exit;
    }

    protected function getErrorTitle(int $code): string
    {
        return match ($code) {
            404 => 'Page Not Found',
            403 => 'Forbidden',
            405 => 'Method Not Allowed',
            500 => 'Server Error',
            default => "HTTP Error {$code}"
        };
    }

    protected function getErrorMessage(int $code): string
    {
        return match ($code) {
            404 => 'The page you are looking for could not be found.',
            403 => 'You do not have permission to access this resource.',
            405 => 'The method is not allowed for this route.',
            500 => 'Something went wrong on our end.',
            default => 'An error occurred while processing your request.'
        };
    }

    protected function getDefaultErrorPage(int $code, string $message): string
    {
        $title = $this->getErrorTitle($code);
        $message = $message ?: $this->getErrorMessage($code);

        return "<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>{$code} - {$title}</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        .container { max-width: 600px; margin: 100px auto; padding: 20px; text-align: center; }
        h1 { color: #e74c3c; font-size: 4em; margin: 0; }
        h2 { color: #2c3e50; margin: 10px 0; }
        p { color: #7f8c8d; line-height: 1.6; }
        a { color: #3498db; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class=\"container\">
        <h1>{$code}</h1>
        <h2>{$title}</h2>
        <p>{$message}</p>
        <a href=\"/\">← Go back home</a>
    </div>
</body>
</html>";
    }

    // ==========================================
    // GETTERS & INFORMATION
    // ==========================================

    public function getRoutes(): array
    {
        return $this->routes;
    }

    public function getNamedRoutes(): array
    {
        return $this->namedRoutes;
    }

    public function hasRoute(string $name): bool
    {
        return isset($this->namedRoutes[$name]);
    }

    public function getRouteCollection(): array
    {
        $collection = [];
        
        foreach ($this->routes as $method => $routes) {
            foreach ($routes as $route) {
                $collection[] = [
                    'method' => $method,
                    'uri' => $route->getUri(),
                    'name' => $route->getName(),
                    'action' => $route->getActionName(),
                    'middleware' => $route->getMiddleware()
                ];
            }
        }

        return $collection;
    }
}

/**
 * Route Definition Class
 */
class RouteDefinition
{
    protected array $methods;
    protected string $uri;
    protected mixed $action;
    protected array $middleware = [];
    protected array $wheres = [];
    protected ?string $name = null;
    protected ?string $domain = null;
    protected ?string $namespace = null;
    protected ?string $compiledPattern = null;

    public function __construct(array $methods, string $uri, mixed $action)
    {
        $this->methods = $methods;
        $this->uri = $uri;
        $this->action = $action;
    }

    public function middleware(string|array $middleware): self
    {
        $middleware = is_array($middleware) ? $middleware : [$middleware];
        $this->middleware = array_merge($this->middleware, $middleware);
        return $this;
    }

    public function where(string|array $name, ?string $expression = null): self
    {
        if (is_array($name)) {
            $this->wheres = array_merge($this->wheres, $name);
        } else {
            $this->wheres[$name] = $expression;
        }
        return $this;
    }

    public function name(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function domain(string $domain): self
    {
        $this->domain = $domain;
        return $this;
    }

    public function setNamespace(string $namespace): self
    {
        $this->namespace = $namespace;
        
        // Apply namespace to string controller
        if (is_string($this->action) && str_contains($this->action, '@')) {
            [$controller, $method] = explode('@', $this->action, 2);
            if (!str_contains($controller, '\\')) {
                $this->action = trim($namespace, '\\') . '\\' . $controller . '@' . $method;
            }
        } elseif (is_array($this->action) && count($this->action) === 2) {
            [$controller, $method] = $this->action;
            if (is_string($controller) && !str_contains($controller, '\\')) {
                $this->action = [trim($namespace, '\\') . '\\' . $controller, $method];
            }
        }
        
        return $this;
    }

    public function setCompiledPattern(string $pattern): self
    {
        $this->compiledPattern = $pattern;
        return $this;
    }

    public function matches(string $path): bool
    {
        if (!$this->compiledPattern) {
            return false;
        }

        return (bool) preg_match($this->compiledPattern, $path);
    }

    // Getters
    public function getMethods(): array { return $this->methods; }
    public function getUri(): string { return $this->uri; }
    public function getAction(): mixed { return $this->action; }
    public function getMiddleware(): array { return $this->middleware; }
    public function getWheres(): array { return $this->wheres; }
    public function getName(): ?string { return $this->name; }
    public function getDomain(): ?string { return $this->domain; }
    public function getNamespace(): ?string { return $this->namespace; }
    public function getCompiledPattern(): ?string { return $this->compiledPattern; }

    public function getActionName(): string
    {
        if ($this->action instanceof Closure) {
            return 'Closure';
        }

        if (is_array($this->action)) {
            [$controller, $method] = $this->action;
            return (is_string($controller) ? $controller : get_class($controller)) . '@' . $method;
        }

        if (is_string($this->action)) {
            return $this->action;
        }

        return 'Callable';
    }
}

/**
 * Resource Route Registrar
 */
class ResourceRegistrar
{
    protected Router $router;
    protected array $resourceDefaults = ['index', 'create', 'store', 'show', 'edit', 'update', 'destroy'];

    public function __construct(Router $router)
    {
        $this->router = $router;
    }

    public function register(string $name, string $controller, array $options): void
    {
        $only = $options['only'] ?? $this->resourceDefaults;
        $except = $options['except'] ?? [];
        $names = $options['names'] ?? [];
        $parameters = $options['parameters'] ?? [];
        $middleware = $options['middleware'] ?? [];

        $routes = $this->getResourceRoutes($name, $controller, $options);

        foreach ($routes as $routeData) {
            $method = $routeData['method'];
            $uri = $routeData['uri'];
            $action = $routeData['action'];
            $routeName = $routeData['name'];

            if (in_array($action, $only) && !in_array($action, $except)) {
                $finalName = $names[$action] ?? $name . '.' . $action;
                
                $this->router->{strtolower($method)}($uri, [$controller, $action])
                           ->name($finalName)
                           ->middleware($middleware);
            }
        }
    }

    protected function getResourceRoutes(string $name, string $controller, array $options): array
    {
        $parameter = $options['parameters'][$name] ?? str_replace('-', '_', $name);
        $singular = rtrim($parameter, 's');

        return [
            ['method' => 'GET',    'uri' => $name,                           'action' => 'index',   'name' => $name . '.index'],
            ['method' => 'GET',    'uri' => $name . '/create',               'action' => 'create',  'name' => $name . '.create'],
            ['method' => 'POST',   'uri' => $name,                           'action' => 'store',   'name' => $name . '.store'],
            ['method' => 'GET',    'uri' => $name . '/{{$singular}}',        'action' => 'show',    'name' => $name . '.show'],
            ['method' => 'GET',    'uri' => $name . '/{{$singular}}/edit',   'action' => 'edit',    'name' => $name . '.edit'],
            ['method' => 'PUT',    'uri' => $name . '/{{$singular}}',        'action' => 'update',  'name' => $name . '.update'],
            ['method' => 'PATCH',  'uri' => $name . '/{{$singular}}',        'action' => 'update',  'name' => $name . '.update'],
            ['method' => 'DELETE', 'uri' => $name . '/{{$singular}}',        'action' => 'destroy', 'name' => $name . '.destroy'],
        ];
    }
}