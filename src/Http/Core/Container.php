<?php

declare(strict_types=1);

namespace App\Http\Core;

use Closure;
use Psr\Container\ContainerInterface as PsrContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Psr\Container\ContainerExceptionInterface;
use ReflectionClass;
use ReflectionException;
use ReflectionNamedType;
use ReflectionParameter;

class Container implements PsrContainerInterface
{
    private static ?self $instance = null;

    /** @var array<string, array{concrete:Closure|string, shared:bool}> */
    private array $bindings = [];

    /** @var array<string, mixed> */
    private array $instances = [];

    /** @var array<string, string> alias => abstract */
    private array $aliases = [];

    private function __construct() {}
    private function __clone() {}
    public function __wakeup(): void
    {
        throw new \RuntimeException('Cannot unserialize singleton');
    }

    public static function getInstance(): self
    {
        return self::$instance ??= new self();
    }

    /**
     * Establece la instancia del contenedor.
     * 
     * @param self $container Instancia del contenedor
     * @return void
     */
    public static function setInstance(self $container): void
    {
        self::$instance = $container;
    }

    /**
     * Bind a class/interface name to a concrete implementation.
     */
    public function bind(string $abstract, $concrete = null, bool $shared = false): void
    {
        $this->removeStaleInstances($abstract);

        if ($concrete === null) {
            $concrete = $abstract;
        }

        if (!$concrete instanceof Closure) {
            if (!is_string($concrete)) {
                throw new \InvalidArgumentException('Concrete must be a string or Closure');
            }
            $concrete = $this->getClosure($abstract, $concrete);
        }

        $this->bindings[$abstract] = compact('concrete', 'shared');
    }

    /**
     * Bind as singleton.
     */
    public function singleton(string $abstract, $concrete = null): void
    {
        $this->bind($abstract, $concrete, true);
    }

    /**
     * Register an existing instance.
     */
    public function instance(string $abstract, $instance): void
    {
        $this->removeStaleInstances($abstract);
        $this->instances[$abstract] = $instance;
    }

    /**
     * Create an alias.
     */
    public function alias(string $abstract, string $alias): void
    {
        if ($abstract === $alias) {
            throw new \LogicException("[{$abstract}] is aliased to itself.");
        }
        $this->aliases[$abstract] = $alias;
    }

    /**
     * Resolve a type (IoC-style).
     */
    public function make(string $abstract, array $parameters = [])
    {
        return $this->resolve($abstract, $parameters);
    }

    /**
     * Determine if the given abstract type has been bound.
     */
    public function bound(string $abstract): bool
    {
        return isset($this->bindings[$abstract]) || 
               isset($this->instances[$abstract]) ||
               isset($this->aliases[$abstract]);
    }

    /**
     * PSR-11: get entry by id.
     */
    public function get(string $id)
    {
        try {
            return $this->resolve($id);
        } catch (NotFoundExceptionInterface $e) {
            // Re-lanzamos tal cual para cumplir PSR-11
            throw $e;
        } catch (\Throwable $e) {
            // Cualquier otra excepción se envuelve en ContainerExceptionInterface
            throw new ContainerException('Error while retrieving the entry: ' . $id, 0, $e);
        }
    }

    /**
     * PSR-11: has entry by id.
     */
    public function has(string $id): bool
    {
        try {
            $this->resolve($id);
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /* ========================
     * Internals
     * ====================== */

    protected function resolve(string $abstract, array $parameters = [])
    {
        $abstract = $this->getAlias($abstract);

        if (array_key_exists($abstract, $this->instances)) {
            return $this->instances[$abstract];
        }

        $concrete = $this->getConcrete($abstract);

        $object = $this->isBuildable($concrete, $abstract)
            ? $this->build($concrete, $parameters)
            : $this->make((string)$concrete, $parameters);

        if ($this->isShared($abstract)) {
            $this->instances[$abstract] = $object;
        }

        return $object;
    }

    protected function getConcrete(string $abstract)
    {
        if (isset($this->bindings[$abstract])) {
            return $this->bindings[$abstract]['concrete'];
        }
        
        // Si no hay binding, lanzar excepción en lugar de devolver el abstract
        throw new NotFoundException("No binding found for [{$abstract}]");
    }

    protected function isBuildable($concrete, string $abstract): bool
    {
        return $concrete === $abstract || $concrete instanceof Closure;
    }

    /**
     * Call the given Closure / class@method and inject its dependencies.
     *
     * @param  callable|string  $callback
     * @param  array  $parameters
     * @param  string|null  $defaultMethod
     * @return mixed
     */
    public function call($callback, array $parameters = [], $defaultMethod = null)
    {
        if (is_string($callback) && !$this->isCallableWithAtSign($callback) && $defaultMethod) {
            $callback = $this->formatCallable($callback, $defaultMethod);
        }

        if ($this->isCallableWithAtSign($callback) || $defaultMethod) {
            return $this->callClass($callback, $parameters, $defaultMethod);
        }

        return $this->callBoundMethod($callback, $parameters);
    }

    /**
     * Determine if the given string is in Class@method syntax.
     */
    protected function isCallableWithAtSign($callback): bool
    {
        return is_string($callback) && strpos($callback, '@') !== false;
    }

    /**
     * Format a class name and method for use in a callable.
     */
    protected function formatCallable(string $class, string $method): array
    {
        if (!method_exists($class, $method)) {
            throw new \InvalidArgumentException("Method {$method} does not exist on class {$class}");
        }

        return [$this->make($class), $method];
    }

    /**
     * Call a class method with dependency injection.
     */
    protected function callClass($target, array $parameters = [], $defaultMethod = null)
    {
        $segments = explode('@', $target);
        $method = count($segments) === 2 ? $segments[1] : $defaultMethod;

        if (is_null($method)) {
            throw new \InvalidArgumentException('Method not provided.');
        }

        return $this->call([$this->make($segments[0]), $method], $parameters);
    }

    /**
     * Call a method with dependency injection.
     */
    protected function callBoundMethod($callback, array $parameters = [])
    {
        if (!is_callable($callback)) {
            throw new \InvalidArgumentException('Callback must be callable.');
        }

        if (is_array($callback)) {
            $reflection = new \ReflectionMethod($callback[0], $callback[1]);
        } elseif (is_object($callback) && !$callback instanceof \Closure) {
            $reflection = new \ReflectionMethod($callback, '__invoke');
        } else {
            $reflection = new \ReflectionFunction($callback);
        }

        $dependencies = $this->resolveDependencies(
            $reflection->getParameters(),
            $parameters
        );

        return call_user_func_array($callback, $dependencies);
    }

    /**
     * Build a concrete instance, honoring $parameters por nombre.
     */
    public function build($concrete, array $parameters = [])
    {
        if ($concrete instanceof Closure) {
            return $concrete($this, $parameters);
        }

        try {
            $reflector = new ReflectionClass($concrete);
        } catch (ReflectionException $e) {
            throw new NotFoundException("Target class [{$concrete}] does not exist.", 0, $e);
        }

        if (!$reflector->isInstantiable()) {
            throw new ContainerException("Target [{$concrete}] is not instantiable.");
        }

        $constructor = $reflector->getConstructor();
        if ($constructor === null) {
            return new $concrete();
        }

        $deps = $this->resolveDependencies($constructor->getParameters(), $parameters);

        return $reflector->newInstanceArgs($deps);
    }

    /**
     * Resolve dependencies, aplicando overrides de $parameters (por nombre).
     *
     * @param ReflectionParameter[] $dependencies
     * @param array<string, mixed>  $overrides
     * @return array<int, mixed>
     */
    protected function resolveDependencies(array $dependencies, array $overrides = []): array
    {
        $results = [];

        foreach ($dependencies as $parameter) {
            $name = $parameter->getName();

            // Override explícito por nombre
            if (array_key_exists($name, $overrides)) {
                $results[] = $overrides[$name];
                continue;
            }

            $type = $parameter->getType();

            if ($type instanceof ReflectionNamedType && !$type->isBuiltin()) {
                // Dependencia de clase -> la resolvemos del contenedor
                $results[] = $this->make($type->getName());
                continue;
            }

            // Primitivo: si hay default, úsalo
            if ($parameter->isDefaultValueAvailable()) {
                $results[] = $parameter->getDefaultValue();
                continue;
            }

            // Sin default ni override -> error claro
            $decl = $parameter->getDeclaringClass();
            $owner = $decl ? $decl->getName() : 'unknown';
            throw new ContainerException(
                "Unresolvable dependency \${$name} when resolving [{$owner}]"
            );
        }

        return $results;
    }

    /**
     * Produce el Closure que resuelve un binding.
     */
    protected function getClosure(string $abstract, string $concrete): Closure
    {
        return function (self $container, array $parameters = []) use ($abstract, $concrete) {
            if ($abstract === $concrete) {
                return $container->build($concrete, $parameters);
            }
            return $container->resolve($concrete, $parameters);
        };
    }

    /**
     * Limpiar instancias obsoletas y aliases que apunten al abstract.
     */
    protected function removeStaleInstances(string $abstract): void
    {
        unset($this->instances[$abstract]);

        // limpiar aliases que apunten a este abstract
        foreach ($this->aliases as $alias => $target) {
            if ($target === $abstract) {
                unset($this->aliases[$alias]);
            }
        }
    }

    public function isShared(string $abstract): bool
    {
        return isset($this->instances[$abstract])
            || (isset($this->bindings[$abstract]['shared']) && $this->bindings[$abstract]['shared'] === true);
    }

    protected function getAlias(string $abstract): string
    {
        // Resolver alias recursivamente por seguridad
        while (isset($this->aliases[$abstract])) {
            $abstract = $this->aliases[$abstract];
        }
        return $abstract;
    }
    
}

/* ========================
 * Excepciones PSR-11
 * ====================== */

class NotFoundException extends \Exception implements NotFoundExceptionInterface {}
class ContainerException extends \Exception implements ContainerExceptionInterface {}
