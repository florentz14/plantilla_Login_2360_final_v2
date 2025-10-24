<?php

declare(strict_types=1);

namespace App\Http\Console;

use App\Http\Core\Application;
use Symfony\Component\Console\Application as ConsoleApplication;
use Symfony\Component\Console\Command\Command;

/**
 * Kernel para la aplicación de consola
 * 
 * Esta clase se encarga de registrar y ejecutar los comandos de consola.
 */
class Kernel
{
    /**
     * @var Application Instancia de la aplicación
     */
    protected Application $app;
    
    /**
     * @var ConsoleApplication Instancia de la aplicación de consola
     */
    protected ConsoleApplication $console;
    
    /**
     * Constructor
     */
    public function __construct(Application $app)
    {
        $this->app = $app;
        $this->console = new ConsoleApplication('Mi Aplicación', '1.0.0');
        
        // Registrar comandos
        $this->commands();
    }
    
    /**
     * Registra los comandos de la aplicación
     */
    protected function commands(): void
    {
        // Aquí se pueden registrar comandos personalizados
        // $this->console->add(new MiComando());
    }
    
    /**
     * Registra un comando
     */
    public function registerCommand(Command $command): void
    {
        $this->console->add($command);
    }
    
    /**
     * Ejecuta la aplicación de consola
     */
    public function handle(): int
    {
        return $this->console->run();
    }
    
    /**
     * Obtiene la instancia de la aplicación de consola
     */
    public function getConsole(): ConsoleApplication
    {
        return $this->console;
    }
}
