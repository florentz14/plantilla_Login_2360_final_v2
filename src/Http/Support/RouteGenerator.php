<?php

declare(strict_types=1);

namespace App\Http\Support;

use App\Http\Core\Router;
use App\Http\Core\Container;

/**
 * Generador de rutas para el lado del cliente (similar a Ziggy)
 * 
 * Genera un archivo JavaScript con todas las rutas disponibles
 * para su uso en el frontend con AJAX.
 * 
 * @version 1.0.0
 * @author Florentino Baez
 */
class RouteGenerator
{
    protected Router $router;
    protected array $routes = [];
    protected string $baseUrl;
    protected array $middlewareGroups = [];

    public function __construct(Router $router, string $baseUrl = '')
    {
        $this->router = $router;
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->extractRoutes();
    }

    /**
     * Extrae todas las rutas del router
     */
    protected function extractRoutes(): void
    {
        $reflection = new \ReflectionClass($this->router);
        $routesProperty = $reflection->getProperty('routes');
        $routesProperty->setAccessible(true);
        
        $allRoutes = $routesProperty->getValue($this->router);
        
        foreach ($allRoutes as $method => $methodRoutes) {
            foreach ($methodRoutes as $route) {
                if (is_object($route)) {
                    // Manejar objetos RouteDefinition
                    $this->routes[] = [
                        'name' => $route->getName(),
                        'uri' => $route->getUri(),
                        'method' => strtoupper($method),
                        'middleware' => $route->getMiddleware(),
                        'handler' => $this->formatHandler($route->getAction()),
                        'parameters' => $this->extractParameters($route->getUri())
                    ];
                } else {
                    // Manejar arrays (formato legacy)
                    $this->routes[] = [
                        'name' => $route['name'] ?? null,
                        'uri' => $route['uri'],
                        'method' => strtoupper($method),
                        'middleware' => $route['middleware'] ?? [],
                        'handler' => $this->formatHandler($route['handler']),
                        'parameters' => $this->extractParameters($route['uri'])
                    ];
                }
            }
        }
    }

    /**
     * Formatea el handler para el cliente
     */
    protected function formatHandler($handler): string
    {
        if (is_string($handler)) {
            return $handler;
        }
        
        if (is_array($handler) && count($handler) === 2) {
            return $handler[0] . '@' . $handler[1];
        }
        
        if (is_callable($handler)) {
            return 'Closure';
        }
        
        return 'Unknown';
    }

    /**
     * Extrae parámetros de la URI
     */
    protected function extractParameters(string $uri): array
    {
        preg_match_all('/\{([^}]+)\}/', $uri, $matches);
        return $matches[1] ?? [];
    }

    /**
     * Genera el archivo JavaScript con las rutas
     */
    public function generateJavaScript(string $outputPath = null): string
    {
        $js = $this->buildJavaScript();
        
        if ($outputPath) {
            file_put_contents($outputPath, $js);
        }
        
        return $js;
    }

    /**
     * Construye el código JavaScript
     */
    protected function buildJavaScript(): string
    {
        $routes = json_encode($this->routes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $baseUrl = $this->baseUrl;
        $generated = date('Y-m-d H:i:s');
        
        return "/**
 * Rutas de la aplicación generadas automáticamente
 * 
 * @version 1.0.0
 * @generated {$generated}
 */

class AppRoutes {
    constructor() {
        this.routes = {$routes};
        this.baseUrl = '{$baseUrl}';
        this.csrfToken = this.getCsrfToken();
    }

    /**
     * Obtiene el token CSRF del meta tag
     */
    getCsrfToken() {
        const meta = document.querySelector('meta[name=\"csrf-token\"]');
        return meta ? meta.getAttribute('content') : '';
    }

    /**
     * Busca una ruta por nombre
     */
    route(name, parameters = {}) {
        const route = this.routes.find(r => r.name === name);
        if (!route) {
            throw new Error('Route [' + name + '] not found');
        }

        let uri = route.uri;
        
        // Reemplazar parámetros en la URI
        Object.keys(parameters).forEach(key => {
            uri = uri.replace('{' + key + '}', parameters[key]);
        });

        return this.baseUrl + '/' + uri.replace(/^\/+/, '');
    }

    /**
     * Realiza una petición AJAX a una ruta
     */
    async request(name, parameters = {}, options = {}) {
        const url = this.route(name, parameters);
        const method = this.getMethod(name);
        
        const defaultOptions = {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': this.csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            }
        };

        // Si es GET, agregar parámetros a la URL
        if (method === 'GET' && options.data) {
            const urlParams = new URLSearchParams(options.data);
            const separator = url.includes('?') ? '&' : '?';
            const finalUrl = url + separator + urlParams.toString();
            delete options.data;
        }

        const finalOptions = { ...defaultOptions, ...options };
        
        try {
            const response = await fetch(url, finalOptions);
            
            if (!response.ok) {
                throw new Error('HTTP error! status: ' + response.status);
            }
            
            const contentType = response.headers.get('content-type');
            if (contentType && contentType.includes('application/json')) {
                return await response.json();
            }
            
            return await response.text();
        } catch (error) {
            console.error('Request failed:', error);
            throw error;
        }
    }

    /**
     * Obtiene el método HTTP de una ruta
     */
    getMethod(name) {
        const route = this.routes.find(r => r.name === name);
        return route ? route.method : 'GET';
    }

    /**
     * Realiza una petición GET
     */
    async get(name, parameters = {}, options = {}) {
        return this.request(name, parameters, { ...options, method: 'GET' });
    }

    /**
     * Realiza una petición POST
     */
    async post(name, parameters = {}, data = {}, options = {}) {
        return this.request(name, parameters, {
            ...options,
            method: 'POST',
            body: JSON.stringify(data)
        });
    }

    /**
     * Realiza una petición PUT
     */
    async put(name, parameters = {}, data = {}, options = {}) {
        return this.request(name, parameters, {
            ...options,
            method: 'PUT',
            body: JSON.stringify(data)
        });
    }

    /**
     * Realiza una petición PATCH
     */
    async patch(name, parameters = {}, data = {}, options = {}) {
        return this.request(name, parameters, {
            ...options,
            method: 'PATCH',
            body: JSON.stringify(data)
        });
    }

    /**
     * Realiza una petición DELETE
     */
    async delete(name, parameters = {}, options = {}) {
        return this.request(name, parameters, { ...options, method: 'DELETE' });
    }

    /**
     * Obtiene todas las rutas
     */
    all() {
        return this.routes;
    }

    /**
     * Filtra rutas por método HTTP
     */
    where(method) {
        return this.routes.filter(route => route.method === method.toUpperCase());
    }

    /**
     * Filtra rutas por middleware
     */
    middleware(middleware) {
        return this.routes.filter(route => 
            route.middleware.includes(middleware)
        );
    }

    /**
     * Verifica si una ruta existe
     */
    has(name) {
        return this.routes.some(route => route.name === name);
    }

    /**
     * Obtiene información de una ruta específica
     */
    info(name) {
        return this.routes.find(route => route.name === name);
    }
}

// Crear instancia global
window.AppRoutes = new AppRoutes();

// Alias para uso más simple
window.route = (name, parameters = {}) => window.AppRoutes.route(name, parameters);
window.request = (name, parameters = {}, options = {}) => window.AppRoutes.request(name, parameters, options);

// Exportar para módulos ES6
if (typeof module !== 'undefined' && module.exports) {
    module.exports = AppRoutes;
}
";
    }

    /**
     * Genera un archivo JSON con las rutas
     */
    public function generateJson(string $outputPath = null): string
    {
        $json = json_encode([
            'routes' => $this->routes,
            'baseUrl' => $this->baseUrl,
            'generated' => date('Y-m-d H:i:s')
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        
        if ($outputPath) {
            file_put_contents($outputPath, $json);
        }
        
        return $json;
    }

    /**
     * Genera un archivo PHP con las rutas para uso en Blade/Plates
     */
    public function generatePhp(string $outputPath = null): string
    {
        $php = "<?php\n\n";
        $php .= "// Rutas generadas automáticamente\n";
        $php .= "// Generado: " . date('Y-m-d H:i:s') . "\n\n";
        $php .= "return [\n";
        $php .= "    'baseUrl' => '{$this->baseUrl}',\n";
        $php .= "    'routes' => " . var_export($this->routes, true) . "\n";
        $php .= "];\n";
        
        if ($outputPath) {
            file_put_contents($outputPath, $php);
        }
        
        return $php;
    }
}