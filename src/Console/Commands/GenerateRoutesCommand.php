<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Http\Core\Container;
use App\Http\Support\RouteGenerator;
use App\Http\Core\Router;

/**
 * Comando para generar rutas del lado del cliente
 * 
 * Similar a `php artisan ziggy:generate` de Laravel
 */
class GenerateRoutesCommand
{
    protected Container $container;
    protected string $baseUrl;

    public function __construct(Container $container, ?string $baseUrl = null)
    {
        $this->container = $container;
        $this->baseUrl = $baseUrl ?: ($_ENV['BASE_URL'] ?? 'http://localhost:8000');
    }

    /**
     * Ejecuta el comando
     */
    public function handle(array $options = []): void
    {
        echo "Generando rutas del lado del cliente...\n\n";

        try {
            // Obtener el router del contenedor
            $router = $this->container->get('router');
            
            // Crear el generador de rutas
            $generator = new RouteGenerator($router, $this->baseUrl);
            
            // Generar archivos
            $this->generateJavaScript($generator, $options);
            $this->generateJson($generator, $options);
            $this->generatePhp($generator, $options);
            
            echo "✅ Rutas generadas exitosamente!\n";
            echo "📁 Archivos creados:\n";
            echo "   - public/assets/js/routes.js\n";
            echo "   - storage/routes.json\n";
            echo "   - storage/routes.php\n\n";
            
            echo "🔧 Uso en el frontend:\n";
            echo "   <script src=\"/assets/js/routes.js\"></script>\n";
            echo "   <script>\n";
            echo "     // Obtener URL de una ruta\n";
            echo "     const url = route('home');\n";
            echo "     \n";
            echo "     // Realizar petición AJAX\n";
            echo "     AppRoutes.get('api.users.index').then(data => {\n";
            echo "       console.log(data);\n";
            echo "     });\n";
            echo "   </script>\n";
            
        } catch (\Exception $e) {
            echo "❌ Error generando rutas: " . $e->getMessage() . "\n";
            exit(1);
        }
    }

    /**
     * Genera el archivo JavaScript
     */
    protected function generateJavaScript(RouteGenerator $generator, array $options): void
    {
        $outputPath = $options['js'] ?? 'public/assets/js/routes.js';
        
        // Crear directorio si no existe
        $dir = dirname($outputPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        
        $generator->generateJavaScript($outputPath);
        echo "📄 JavaScript generado: {$outputPath}\n";
    }

    /**
     * Genera el archivo JSON
     */
    protected function generateJson(RouteGenerator $generator, array $options): void
    {
        $outputPath = $options['json'] ?? 'storage/routes.json';
        
        // Crear directorio si no existe
        $dir = dirname($outputPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        
        $generator->generateJson($outputPath);
        echo "📄 JSON generado: {$outputPath}\n";
    }

    /**
     * Genera el archivo PHP
     */
    protected function generatePhp(RouteGenerator $generator, array $options): void
    {
        $outputPath = $options['php'] ?? 'storage/routes.php';
        
        // Crear directorio si no existe
        $dir = dirname($outputPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        
        $generator->generatePhp($outputPath);
        echo "📄 PHP generado: {$outputPath}\n";
    }
}
