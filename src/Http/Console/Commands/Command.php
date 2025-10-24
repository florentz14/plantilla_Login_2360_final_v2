<?php

declare(strict_types=1);

namespace App\Http\Console\Commands;

use Symfony\Component\Console\Command\Command as BaseCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use App\Http\Core\Application;

/**
 * Clase base para los comandos de consola
 */
abstract class Command extends BaseCommand
{
    /**
     * @var Application Instancia de la aplicación
     */
    protected Application $app;
    
    /**
     * @var InputInterface Entrada del comando
     */
    protected InputInterface $input;
    
    /**
     * @var OutputInterface Salida del comando
     */
    protected OutputInterface $output;
    
    /**
     * Constructor
     */
    public function __construct(Application $app, string $name = null)
    {
        parent::__construct($name);
        $this->app = $app;
    }
    
    /**
     * Configura el comando
     */
    protected function configure(): void
    {
        $this->setName($this->name)
             ->setDescription($this->description);
             
        $this->configureParameters();
    }
    
    /**
     * Configura los parámetros del comando
     */
    protected function configureParameters(): void
    {
        // Sobrescribir en las clases hijas para agregar parámetros
    }
    
    /**
     * Ejecuta el comando
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->input = $input;
        $this->output = $output;
        
        return $this->handle();
    }
    
    /**
     * Lógica principal del comando
     */
    abstract protected function handle(): int;
    
    /**
     * Escribe una línea en la salida
     */
    protected function line(string $text, string $style = null): void
    {
        $styled = $style ? "<$style>$text</$style>" : $text;
        $this->output->writeln($styled);
    }
    
    /**
     * Escribe una línea de información
     */
    protected function info(string $text): void
    {
        $this->line($text, 'info');
    }
    
    /**
     * Escribe una línea de comentario
     */
    protected function comment(string $text): void
    {
        $this->line($text, 'comment');
    }
    
    /**
     * Escribe una línea de pregunta
     */
    protected function question(string $text): void
    {
        $this->line($text, 'question');
    }
    
    /**
     * Escribe una línea de error
     */
    protected function error(string $text): void
    {
        $this->line($text, 'error');
    }
    
    /**
     * Escribe una línea de advertencia
     */
    protected function warn(string $text): void
    {
        $this->line($text, 'comment');
    }
    
    /**
     * Escribe una línea de éxito
     */
    protected function success(string $text): void
    {
        $this->line($text, 'info');
    }
}
