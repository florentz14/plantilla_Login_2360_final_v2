<?php

/**
 * Helpers para Controladores
 * 
 * Funciones helper para facilitar el uso de controladores en la aplicación.
 */

use App\Http\Core\Container;

if (!function_exists('controller')) {
    /**
     * Obtiene una instancia de un controlador
     * 
     * @param string $name Nombre del controlador
     * @return object
     */
    function controller(string $name)
    {
        $container = Container::getInstance();
        $controllerClass = "App\\Http\\Controllers\\{$name}Controller";
        
        if (class_exists($controllerClass)) {
            return new $controllerClass();
        }
        
        throw new \Exception("Controlador {$name}Controller no encontrado");
    }
}

if (!function_exists('action')) {
    /**
     * Ejecuta una acción de un controlador
     * 
     * @param string $controller Nombre del controlador
     * @param string $method Método a ejecutar
     * @param array $parameters Parámetros para el método
     * @return mixed
     */
    function action(string $controller, string $method, array $parameters = [])
    {
        $controllerInstance = controller($controller);
        
        if (!method_exists($controllerInstance, $method)) {
            throw new \Exception("Método {$method} no encontrado en {$controller}Controller");
        }
        
        return call_user_func_array([$controllerInstance, $method], $parameters);
    }
}

if (!function_exists('route_controller')) {
    /**
     * Genera una URL para una acción de controlador
     * 
     * @param string $controller Nombre del controlador
     * @param string $method Método del controlador
     * @param array $parameters Parámetros de la URL
     * @return string
     */
    function route_controller(string $controller, string $method = 'index', array $parameters = []): string
    {
        $baseUrl = rtrim(config('app.url', ''), '/');
        $route = "/{$controller}";
        
        if ($method !== 'index') {
            $route .= "/{$method}";
        }
        
        if (!empty($parameters)) {
            $route .= '?' . http_build_query($parameters);
        }
        
        return $baseUrl . $route;
    }
}

if (!function_exists('controller_exists')) {
    /**
     * Verifica si un controlador existe
     * 
     * @param string $name Nombre del controlador
     * @return bool
     */
    function controller_exists(string $name): bool
    {
        $controllerClass = "App\\Http\\Controllers\\{$name}Controller";
        return class_exists($controllerClass);
    }
}

if (!function_exists('method_exists_in_controller')) {
    /**
     * Verifica si un método existe en un controlador
     * 
     * @param string $controller Nombre del controlador
     * @param string $method Nombre del método
     * @return bool
     */
    function method_exists_in_controller(string $controller, string $method): bool
    {
        if (!controller_exists($controller)) {
            return false;
        }
        
        $controllerClass = "App\\Http\\Controllers\\{$controller}Controller";
        return method_exists($controllerClass, $method);
    }
}

if (!function_exists('register_controller')) {
    /**
     * Registra un controlador en el contenedor de dependencias
     * 
     * @param string $controller Nombre del controlador (sin 'Controller')
     * @param string $alias Alias opcional para el controlador
     * @return void
     */
    function register_controller(string $controller, ?string $alias = null): void
    {
        $container = Container::getInstance();
        $controllerClass = "App\\Http\\Controllers\\{$controller}Controller";
        
        if (!class_exists($controllerClass)) {
            throw new \Exception("Controlador {$controllerClass} no encontrado");
        }
        
        // Registrar como singleton
        $container->singleton($controllerClass, function() use ($controllerClass, $container) {
            $instance = new $controllerClass();
            $instance->setContainer($container);
            return $instance;
        });
        
        // Registrar alias si se proporciona
        if ($alias) {
            $container->alias($alias, $controllerClass);
        }
    }
}

if (!function_exists('register_controllers')) {
    /**
     * Registra múltiples controladores en el contenedor
     * 
     * @param array $controllers Array de controladores ['Auth' => 'auth', 'User' => 'user']
     * @return void
     */
    function register_controllers(array $controllers): void
    {
        foreach ($controllers as $controller => $alias) {
            if (is_numeric($controller)) {
                // Si es un array indexado, usar el valor como controlador y alias
                register_controller($alias);
            } else {
                // Si es asociativo, usar la clave como controlador y el valor como alias
                register_controller($controller, $alias);
            }
        }
    }
}

if (!function_exists('get_controller')) {
    /**
     * Obtiene una instancia de controlador desde el contenedor
     * 
     * @param string $controller Nombre del controlador o alias
     * @return object
     */
    function get_controller(string $controller)
    {
        $container = Container::getInstance();
        
        // Intentar obtener por alias primero
        if ($container->has($controller)) {
            return $container->get($controller);
        }
        
        // Intentar obtener por nombre completo de clase
        $controllerClass = "App\\Http\\Controllers\\{$controller}Controller";
        if ($container->has($controllerClass)) {
            return $container->get($controllerClass);
        }
        
        // Si no está registrado, crear una instancia nueva
        if (class_exists($controllerClass)) {
            $instance = new $controllerClass();
            $instance->setContainer($container);
            return $instance;
        }
        
        throw new \Exception("Controlador {$controller} no encontrado");
    }
}
