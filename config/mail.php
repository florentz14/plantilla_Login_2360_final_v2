<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Servicio de Correo Predeterminado
    |--------------------------------------------------------------------------
    |
    | Esta opción controla el servicio de correo predeterminado que se usará
    | para enviar correos electrónicos desde su aplicación. Se admiten varios
    | servicios de correo, y puede configurar los que necesite.
    |
    | Soporte: "smtp", "sendmail", "mailgun", "ses", "postmark", "log", "array"
    |
    */
    'default' => env('MAIL_MAILER', 'smtp'),

    /*
    |--------------------------------------------------------------------------
    | Configuración de los Servicios de Correo
    |--------------------------------------------------------------------------
    |
    | Aquí puede configurar todos los servicios de correo utilizados por su
    | aplicación. Se proporcionan ejemplos para los servicios más comunes.
    |
    */
    'mailers' => [
        'smtp' => [
            'transport' => 'smtp',
            'host' => env('MAIL_HOST', 'smtp.mailtrap.io'),
            'port' => env('MAIL_PORT', 2525),
            'encryption' => env('MAIL_ENCRYPTION', 'tls'),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
            'timeout' => null,
            'auth_mode' => null,
        ],

        'sendmail' => [
            'transport' => 'sendmail',
            'path' => env('MAIL_SENDMAIL_PATH', '/usr/sbin/sendmail -bs'),
        ],

        'log' => [
            'transport' => 'log',
            'channel' => env('MAIL_LOG_CHANNEL', 'stack'),
        ],

        'array' => [
            'transport' => 'array',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Dirección de Correo Global "De"
    |--------------------------------------------------------------------------
    |
    | Aquí puede especificar un nombre y dirección de correo electrónico que se
    | utilizará globalmente para todos los correos electrónicos enviados por
    | su aplicación.
    |
    */
    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'noreply@ejemplo.com'),
        'name' => env('MAIL_FROM_NAME', 'Aplicación'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Configuración de Correo Markdown
    |--------------------------------------------------------------------------
    |
    | Si está utilizando plantillas de correo electrónico basadas en Markdown,
    | puede configurar aquí las rutas de los temas y componentes, lo que le
    | permitirá personalizar el diseño de los correos electrónicos.
    |
    */

    'markdown' => [
        'theme' => 'default',

        'paths' => [
            resource_path('views/emails'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin Email
    |--------------------------------------------------------------------------
    |
    | This is the email address that will receive contact form submissions.
    |
    */

    'admin_email' => env('MAIL_ADMIN_EMAIL', 'admin@example.com'),
];
