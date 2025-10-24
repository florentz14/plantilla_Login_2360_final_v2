<?php

/**
 * Configuración de la Base de Datos
 * 
 * Este archivo contiene la configuración para las conexiones a bases de datos.
 * Utiliza variables de entorno para mayor seguridad y flexibilidad.
 * 
 * @version 2.0.0
 */

return [
    /*
    |--------------------------------------------------------------------------
    | Conexión por Defecto
    |--------------------------------------------------------------------------
    |
    | Especifica cuál de las conexiones definidas a continuación debe usarse
    | por defecto cuando la aplicación necesite conectarse a una base de datos.
    */
    'default' => $_ENV['DB_CONNECTION'] ?? 'mysql',

    /*
    |--------------------------------------------------------------------------
    | Conexiones Disponibles
    |--------------------------------------------------------------------------
    |
    | Aquí puede configurar las conexiones disponibles para su aplicación.
    | Cada conexión puede tener configuraciones específicas para diferentes
    | controladores de base de datos.
    */
    'connections' => [
        'mysql' => [
            'driver' => 'mysql',
            'host' => $_ENV['DB_HOST'] ?? '127.0.0.1',
            'port' => $_ENV['DB_PORT'] ?? '3306',
            'database' => $_ENV['DB_DATABASE'] ?? 'ejercicios_clase20250826',
            'username' => $_ENV['DB_USERNAME'] ?? 'root',
            'password' => $_ENV['DB_PASSWORD'] ?? '',
            'unix_socket' => $_ENV['DB_SOCKET'] ?? '/Applications/MAMP/tmp/mysql/mysql.sock',
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => $_ENV['DB_PREFIX'] ?? '',
            'strict' => filter_var($_ENV['DB_STRICT_MODE'] ?? 'true', FILTER_VALIDATE_BOOLEAN),
            'engine' => $_ENV['DB_ENGINE'] ?? null,
            'options' => [
                \PDO::ATTR_EMULATE_PREPARES => true,
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                \PDO::ATTR_STRINGIFY_FETCHES => false,
                \PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
            ],
        ],

        'testing' => [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => filter_var($_ENV['DB_FOREIGN_KEYS'] ?? 'true', FILTER_VALIDATE_BOOLEAN),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Migraciones
    |--------------------------------------------------------------------------
    |
    | Configuración para las migraciones de base de datos.
    */
    'migrations' => [
        'table' => 'migrations',
        'update_date_on_publish' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Redis
    |--------------------------------------------------------------------------
    |
    | Configuración para conexiones Redis (opcional).
    */
    'redis' => [
        'client' => $_ENV['REDIS_CLIENT'] ?? 'phpredis',
        'options' => [
            'cluster' => $_ENV['REDIS_CLUSTER'] ?? 'redis',
            'prefix' => $_ENV['REDIS_PREFIX'] ?? 'app_',
        ],
        'default' => [
            'url' => $_ENV['REDIS_URL'] ?? null,
            'host' => $_ENV['REDIS_HOST'] ?? '127.0.0.1',
            'password' => $_ENV['REDIS_PASSWORD'] ?? null,
            'port' => $_ENV['REDIS_PORT'] ?? '6379',
            'database' => $_ENV['REDIS_DB'] ?? '0',
        ],
        'cache' => [
            'url' => $_ENV['REDIS_URL'] ?? null,
            'host' => $_ENV['REDIS_HOST'] ?? '127.0.0.1',
            'password' => $_ENV['REDIS_PASSWORD'] ?? null,
            'port' => $_ENV['REDIS_PORT'] ?? '6379',
            'database' => $_ENV['REDIS_CACHE_DB'] ?? '1',
        ],
    ],
];
