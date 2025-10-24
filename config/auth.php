<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Configuración de Autenticación
    |--------------------------------------------------------------------------
    |
    | Este archivo contiene la configuración para el sistema de autenticación
    | de su aplicación. Puede personalizar estos valores según sus necesidades.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Guard de Autenticación Predeterminado
    |--------------------------------------------------------------------------
    |
    | Esta opción controla el guard de autenticación predeterminado que se
    | utilizará cuando la aplicación necesite autenticar a un usuario.
    |
    */
    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    /*
    |--------------------------------------------------------------------------
    | Guards de Autenticación
    |--------------------------------------------------------------------------
    |
    | Aquí puede definir cada guard de autenticación para su aplicación.
    | Por supuesto, se ha definido una configuración predeterminada para usted
    | aquí que utiliza el almacenamiento de sesión y el proveedor de usuarios.
    |
    | Todos los controladores de autenticación tienen un proveedor de usuarios.
    | Esto define cómo se recuperan los usuarios de su base de datos u otro
    | almacenamiento utilizado por esta aplicación para persistir los datos
    | de su usuario.
    |
    | Soportado: "session", "token"
    |
    */
    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        'api' => [
            'driver' => 'token',
            'provider' => 'users',
            'hash' => false,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Proveedores de Usuarios
    |--------------------------------------------------------------------------
    |
    | Todos los sistemas de autenticación necesitan tener un proveedor de usuarios.
    | Esto define cómo se recuperan los usuarios de su base de datos
    | u otro almacenamiento utilizado por esta aplicación para persistir
    | los datos de su usuario.
    |
    | Si tiene varias tablas o modelos de usuario, puede configurar múltiples
    | fuentes que representen cada modelo / tabla. Estas fuentes pueden tener
    | cualquier conjunto de capacidades de autenticación que se requiera.
    |
    | Soportado: "database", "eloquent"
    |
    */
    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],

        // 'users' => [
        //     'driver' => 'database',
        //     'table' => 'users',
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Restablecimiento de Contraseñas
    |--------------------------------------------------------------------------
    |
    | Puede especificar múltiples configuraciones de restablecimiento de
    | contraseñas si tiene más de una tabla o modelo de usuario en la
    | aplicación y desea tener configuraciones de restablecimiento de
    | contraseñas separadas según los tipos de usuarios específicos.
    |
    | El tiempo de expiración es el número de minutos que el token de
    | restablecimiento debe considerarse válido. Esta característica de
    | seguridad mantiene los tokens con poca vida útil, por lo que tienen
    | menos tiempo para ser adivinados. Puede cambiar esto según sea necesario.
    |
    */
    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_resets',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Tiempo de Espera de Confirmación de Contraseña
    |--------------------------------------------------------------------------
    |
    | Aquí puede definir la cantidad de segundos antes de que se solicite
    | nuevamente la confirmación de la contraseña del usuario. Por defecto,
    | el tiempo de espera dura tres horas.
    |
    */
    'password_timeout' => 10800,
];
