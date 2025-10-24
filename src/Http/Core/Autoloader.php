<?php

declare(strict_types=1);

namespace App\Http\Core;

/**
 * Autoloader personalizado para la aplicación
 * 
 * Maneja la carga automática de clases con namespaces personalizados
 * y resuelve conflictos de PSR-4.
 * 
 * @version 1.0.0
 * @author Florentino Baez
 */
class Autoloader
{
    private static ?Autoloader $instance = null;
    private array $namespaces = [];
    private array $classMap = [];
    private bool $registered = false;

    private function __construct()
    {
        $this->initializeNamespaces();
        $this->buildClassMap();
    }

    /**
     * Singleton instance getter
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        
        return self::$instance;
    }

    /**
     * Register the autoloader
     */
    public function register(): void
    {
        if (!$this->registered) {
            spl_autoload_register([$this, 'loadClass']);
            $this->registered = true;
        }
    }

    /**
     * Unregister the autoloader
     */
    public function unregister(): void
    {
        if ($this->registered) {
            spl_autoload_unregister([$this, 'loadClass']);
            $this->registered = false;
        }
    }

    /**
     * Load a class
     */
    public function loadClass(string $className): bool
    {
        // Check class map first (fastest)
        if (isset($this->classMap[$className])) {
            require_once $this->classMap[$className];
            return true;
        }

        // Try namespace mapping
        foreach ($this->namespaces as $namespace => $path) {
            if (strpos($className, $namespace) === 0) {
                $relativeClass = substr($className, strlen($namespace));
                $file = $path . str_replace('\\', '/', $relativeClass) . '.php';
                
                if (file_exists($file)) {
                    require_once $file;
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Add a namespace mapping
     */
    public function addNamespace(string $namespace, string $path): self
    {
        $this->namespaces[trim($namespace, '\\') . '\\'] = rtrim($path, '/') . '/';
        return $this;
    }

    /**
     * Add a class mapping
     */
    public function addClass(string $className, string $filePath): self
    {
        $this->classMap[$className] = $filePath;
        return $this;
    }

    /**
     * Initialize default namespaces
     */
    private function initializeNamespaces(): void
    {
        $basePath = __DIR__ . '/../../';
        
        // Core namespaces
        $this->addNamespace('App\\Core\\', $basePath . 'src/Http/Core');
        $this->addNamespace('App\\Http\\Core\\', $basePath . 'src/Http/Core');
        $this->addNamespace('App\\Http\\Controllers\\', $basePath . 'src/Http/Controllers');
        $this->addNamespace('App\\Http\\Middleware\\', $basePath . 'src/Http/Middleware');
        $this->addNamespace('App\\Http\\Support\\', $basePath . 'src/Http/Support');
        $this->addNamespace('App\\Models\\', $basePath . 'src/Models');
        $this->addNamespace('App\\Helpers\\', $basePath . 'src/Helpers');
        $this->addNamespace('App\\Config\\', $basePath . 'config');
        $this->addNamespace('App\\Routes\\', $basePath . 'src/Routes');
    }

    /**
     * Build class map for faster loading
     */
    private function buildClassMap(): void
    {
        // Add specific class mappings for classes that don't follow PSR-4
        $basePath = __DIR__ . '/../../';
        
        $this->addClass('App\\Core\\Container', $basePath . 'src/Http/Core/Container.php');
        $this->addClass('App\\Core\\NotFoundException', $basePath . 'src/Http/Core/Container.php');
        $this->addClass('App\\Core\\ContainerException', $basePath . 'src/Http/Core/Container.php');
    }

    /**
     * Get all registered namespaces
     */
    public function getNamespaces(): array
    {
        return $this->namespaces;
    }

    /**
     * Get all class mappings
     */
    public function getClassMap(): array
    {
        return $this->classMap;
    }

    /**
     * Check if a class exists
     */
    public function classExists(string $className): bool
    {
        if (isset($this->classMap[$className])) {
            return file_exists($this->classMap[$className]);
        }

        foreach ($this->namespaces as $namespace => $path) {
            if (strpos($className, $namespace) === 0) {
                $relativeClass = substr($className, strlen($namespace));
                $file = $path . str_replace('\\', '/', $relativeClass) . '.php';
                
                if (file_exists($file)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Get the file path for a class
     */
    public function getClassPath(string $className): ?string
    {
        if (isset($this->classMap[$className])) {
            return $this->classMap[$className];
        }

        foreach ($this->namespaces as $namespace => $path) {
            if (strpos($className, $namespace) === 0) {
                $relativeClass = substr($className, strlen($namespace));
                $file = $path . str_replace('\\', '/', $relativeClass) . '.php';
                
                if (file_exists($file)) {
                    return $file;
                }
            }
        }

        return null;
    }

    /**
     * Clear all mappings
     */
    public function clear(): void
    {
        $this->namespaces = [];
        $this->classMap = [];
    }

    /**
     * Reload mappings
     */
    public function reload(): void
    {
        $this->clear();
        $this->initializeNamespaces();
        $this->buildClassMap();
    }
}
