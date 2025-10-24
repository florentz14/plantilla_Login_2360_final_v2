<?php

declare(strict_types=1);

namespace App\Storage;

class Storage
{
    /**
     * @var StorageInterface[] Instancias de almacenamiento por disco
     */
    private static array $instances = [];
    
    /**
     * @var array Configuración de los discos
     */
    private static array $disks = [
        'local' => [
            'class' => LocalStorage::class,
            'base_path' => __DIR__ . '/../../storage/app',
            'base_url' => '/storage/app',
        ],
        'public' => [
            'class' => LocalStorage::class,
            'base_path' => __DIR__ . '/../../public/storage',
            'base_url' => '/storage',
        ],
        'avatars' => [
            'class' => LocalStorage::class,
            'base_path' => __DIR__ . '/../../public/assets/avatars',
            'base_url' => '/assets/avatars',
        ],
    ];
    
    /**
     * Obtiene una instancia de almacenamiento para el disco especificado
     * 
     * @param string $disk Nombre del disco
     * @return StorageInterface
     * @throws \RuntimeException Si el disco no está configurado
     */
    public static function disk(string $disk = 'local'): StorageInterface
    {
        if (!isset(self::$instances[$disk])) {
            if (!isset(self::$disks[$disk])) {
                throw new \RuntimeException("El disco [{$disk}] no está configurado");
            }
            
            $config = self::$disks[$disk];
            $class = $config['class'];
            
            if ($class === LocalStorage::class) {
                self::$instances[$disk] = new LocalStorage(
                    $config['base_path'],
                    $config['base_url'] ?? ''
                );
            } else {
                throw new \RuntimeException("Tipo de almacenamiento no soportado: {$class}");
            }
        }
        
        return self::$instances[$disk];
    }
    
    /**
     * Registra un nuevo disco de almacenamiento
     */
    public static function addDisk(string $name, array $config): void
    {
        self::$disks[$name] = $config;
    }
    
    /**
     * Llama a los métodos de la instancia de almacenamiento por defecto
     * 
     * @param string $method
     * @param array $parameters
     * @return mixed
     */
    public static function __callStatic(string $method, array $parameters)
    {
        return self::disk()->$method(...$parameters);
    }
}
