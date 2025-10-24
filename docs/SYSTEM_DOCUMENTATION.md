# Sistema de Gestión Completo - Documentación Técnica

## 📋 Tabla de Contenidos

- [Introducción](#introducción)
- [Arquitectura del Sistema](#arquitectura-del-sistema)
- [Instalación y Configuración](#instalación-y-configuración)
- [Estructura del Proyecto](#estructura-del-proyecto)
- [Sistema de Autenticación](#sistema-de-autenticación)
- [Sistema de Rutas](#sistema-de-rutas)
- [Sistema de Vistas](#sistema-de-vistas)
- [Componentes Reutilizables](#componentes-reutilizables)
- [Sistema de Traducciones](#sistema-de-traducciones)
- [APIs y Endpoints](#apis-y-endpoints)
- [Configuración Avanzada](#configuración-avanzada)
- [Despliegue y Producción](#despliegue-y-producción)
- [Troubleshooting](#troubleshooting)

## Introducción

Sistema completo de gestión desarrollado en PHP 8.3 con arquitectura MVC, incluyendo autenticación, autorización, gestión de usuarios, sistema de roles y permisos, y una interfaz moderna construida con Tailwind CSS y Alpine.js.

### Características Principales

- **🔐 Autenticación Segura**: JWT, 2FA, protección CSRF
- **👥 Gestión de Usuarios**: Roles, permisos, perfiles completos
- **🌐 Multiidioma**: Soporte para ES, EN, FR, PT
- **🎨 UI Moderna**: Tailwind CSS, Alpine.js, componentes reutilizables
- **📱 Responsive**: Diseño mobile-first
- **🛡️ Seguridad**: Rate limiting, validaciones, sanitización
- **📊 Dashboards**: Múltiples paneles de control
- **📝 Gestión de Contenido**: Blog, categorías, etiquetas
- **🔧 APIs RESTful**: Endpoints completos

## Arquitectura del Sistema

### Patrón MVC

```
src/
├── Http/
│   ├── Controllers/     # Controladores (Lógica de negocio)
│   ├── Middleware/      # Middleware (Autenticación, CORS, etc.)
│   ├── Routes/          # Definición de rutas
│   └── Core/           # Núcleo del framework
├── Models/             # Modelos de datos (Eloquent ORM)
├── Services/           # Servicios de negocio
├── Helpers/           # Funciones de ayuda
└── views/             # Plantillas (Plates PHP)
```

### Tecnologías Utilizadas

- **Backend**: PHP 8.3, Eloquent ORM, Bramus Router
- **Frontend**: Tailwind CSS, Alpine.js, SweetAlert2
- **Base de Datos**: MySQL/MariaDB
- **Build Tools**: Vite, Composer, npm
- **Templates**: Plates PHP

## Instalación y Configuración

### Requisitos del Sistema

```bash
# PHP 8.3+
php --version

# Composer
composer --version

# Node.js 16+
node --version

# MySQL 5.7+ o MariaDB 10.3+
mysql --version
```

### Instalación

```bash
# 1. Clonar repositorio
git clone <repository-url>
cd plantilla_Login_2360_final_v2

# 2. Instalar dependencias
composer install
npm install

# 3. Configurar entorno
cp .env.example .env

# 4. Configurar base de datos
# Editar .env con credenciales de BD

# 5. Compilar assets
npm run build

# 6. Configurar servidor web
# Apuntar document root a public/
```

### Variables de Entorno

```env
# Aplicación
APP_NAME="Sistema de Gestión"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Base de datos
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ejercicios_clase20250826
DB_USERNAME=root
DB_PASSWORD=

# JWT
JWT_SECRET=tu_clave_secreta_aqui
JWT_EXPIRE=1440

# Correo
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

## Estructura del Proyecto

```
plantilla_Login_2360_final_v2/
├── bootstrap/              # Inicialización de la aplicación
├── config/                 # Configuraciones del sistema
│   ├── app.php            # Configuración principal
│   ├── database.php       # Configuración de BD
│   ├── auth.php           # Configuración de autenticación
│   └── sidebar.php        # Configuración del menú lateral
├── database/               # Scripts y migraciones
├── docs/                   # Documentación
├── public/                 # Punto de entrada público
│   ├── assets/            # Recursos compilados
│   ├── locales/           # Archivos de traducción
│   └── index.php          # Entry point
├── src/                    # Código fuente
│   ├── Http/              # Controladores, Middleware, Rutas
│   ├── Models/            # Modelos de datos
│   ├── Services/          # Servicios de negocio
│   ├── Helpers/           # Funciones de ayuda
│   ├── views/             # Plantillas
│   └── assets/            # Recursos fuente
├── storage/                # Logs, caché, sesiones
└── vendor/                 # Dependencias de Composer
```

## Sistema de Autenticación

### Autenticación JWT

```php
// src/Http/Controllers/AuthController.php
class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if ($this->auth->attempt($credentials)) {
            $token = $this->auth->generateToken();
            return $this->jsonResponse([
                'token' => $token,
                'user' => $this->auth->user()
            ]);
        }

        return $this->jsonResponse(['error' => 'Credenciales inválidas'], 401);
    }
}
```

### Middleware de Autenticación

```php
// src/Http/Middleware/AuthMiddleware.php
class AuthMiddleware
{
    public function __invoke(Request $request, RequestHandler $handler): Response
    {
        $token = $this->extractToken($request);

        if (!$this->auth->validateToken($token)) {
            return $this->jsonResponse(['error' => 'Token inválido'], 401);
        }

        return $handler->handle($request);
    }
}
```

### Sistema de Roles y Permisos

```php
// Modelo de Usuario
class User extends Model
{
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'usuario_roles');
    }

    public function hasRole($role)
    {
        return $this->roles()->where('nombre', $role)->exists();
    }

    public function hasPermission($permission)
    {
        return $this->roles()
            ->whereHas('permisos', function($query) use ($permission) {
                $query->where('nombre', $permission);
            })
            ->exists();
    }
}
```

## Sistema de Rutas

### Definición de Rutas Web

```php
// src/Http/Routes/web_routes.php
$router->group(['middleware' => ['auth']], function($router) {
    // Dashboard
    $router->get('/dashboard', [DashboardController::class, 'index'])
           ->name('dashboard');

    // Usuarios
    $router->get('/users', [UserController::class, 'index'])
           ->name('users.index');
    $router->get('/users/create', [UserController::class, 'create'])
           ->name('users.create');
    $router->post('/users', [UserController::class, 'store'])
           ->name('users.store');

    // Perfiles
    $router->get('/profile', [ProfileController::class, 'index'])
           ->name('profile.index');
    $router->post('/profile', [ProfileController::class, 'update'])
           ->name('profile.update');
});
```

### Definición de Rutas API

```php
// src/Http/Routes/api_routes.php
$router->group(['prefix' => 'api/v1', 'middleware' => ['auth:api']], function($router) {
    // API de Usuarios
    $router->get('/users', [UserController::class, 'index']);
    $router->post('/users', [UserController::class, 'store']);
    $router->get('/users/{id}', [UserController::class, 'show']);
    $router->put('/users/{id}', [UserController::class, 'update']);
    $router->delete('/users/{id}', [UserController::class, 'destroy']);
});
```

### Generación de URLs

```php
// En controladores
$url = $this->url('/users/create');

// En vistas
<a href="<?= $this->url('/dashboard') ?>">Dashboard</a>

// Con parámetros
$url = $this->url('/users/edit', ['id' => $user->id]);
```

## Sistema de Vistas

### Layout Principal

```php
// src/views/layouts/main.php
<?php $this->layout('layouts/main', [
    'title' => 'Mi Página',
    'active' => 'dashboard'
]) ?>

<?php $this->start('main_content') ?>
<!-- Contenido de la página -->
<?php $this->stop() ?>
```

### Componentes Reutilizables

```php
// src/views/components/card.php
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">
        <?= $title ?>
    </h3>
    <div class="space-y-4">
        <?= $this->section('content') ?>
    </div>
</div>
```

### Breadcrumbs

```php
// Uso en vistas
<?= breadcrumb_manual([
    ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
    ['text' => 'Usuarios', 'url' => '/users', 'icon' => 'bi-people'],
    ['text' => 'Crear', 'url' => null]
]) ?>
```

## Componentes Reutilizables

### Tabla Genérica

```php
// src/Helpers/TableHelper.php
class TableHelper
{
    public static function usersTable($users, $options = [])
    {
        $defaultOptions = [
            'title' => 'Usuarios',
            'actions' => ['edit', 'delete', 'view'],
            'filters' => ['status', 'role'],
            'search' => true,
            'pagination' => true
        ];

        $options = array_merge($defaultOptions, $options);

        return view('components/table', [
            'data' => $users,
            'options' => $options
        ]);
    }
}
```

### Select Avanzado (FirenzeiSelect)

```php
// En vistas
<div x-data="firenzeiSelect({
    options: <?= json_encode($users) ?>,
    placeholder: 'Seleccionar usuario',
    search: true,
    multiple: false
})">
    <input type="hidden" name="user_id" x-model="selectedValue">
    <div @click="toggle()" class="select-trigger">
        <span x-text="getDisplayText()"></span>
    </div>
    <div x-show="isOpen" class="select-dropdown">
        <!-- Opciones del select -->
    </div>
</div>
```

### Cards de Estadísticas

```php
// src/Helpers/CardHelper.php
class CardHelper
{
    public static function statsCard($title, $value, $icon, $color = 'blue')
    {
        return view('components/stats-card', [
            'title' => $title,
            'value' => $value,
            'icon' => $icon,
            'color' => $color
        ]);
    }
}
```

## Sistema de Traducciones

### Estructura de Archivos

```
public/locales/
├── en/                     # Inglés
│   ├── auth.json          # Autenticación
│   ├── common.json        # Elementos comunes
│   ├── dashboard.json     # Panel de control
│   └── form.json          # Formularios
├── es/                     # Español
├── fr/                     # Francés
└── pt/                     # Portugués
```

### Uso en JavaScript

```javascript
// Cargar traducciones
const translations = await fetch('/locales/es/common.json').then(response =>
  response.json()
);

// Función de traducción
function t(key, params = {}) {
  let value = translations;
  const keys = key.split('.');

  for (const k of keys) {
    value = value?.[k];
  }

  // Reemplazar parámetros
  return value?.replace(/\{(\w+)\}/g, (match, param) => params[param] || match);
}

// Uso
t('common.actions.create'); // "Crear"
t('auth.login.title'); // "Iniciar Sesión"
```

### Uso en PHP

```php
// src/Helpers/language_helper.php
function __($key, $params = [], $locale = null)
{
    $locale = $locale ?: session('locale', 'es');
    $translations = include "public/locales/{$locale}/common.php";

    $value = $translations;
    $keys = explode('.', $key);

    foreach ($keys as $k) {
        $value = $value[$k] ?? null;
    }

    return $value ? str_replace(
        array_map(fn($k) => '{' . $k . '}', array_keys($params)),
        array_values($params),
        $value
    ) : $key;
}
```

## APIs y Endpoints

### Endpoints de Usuarios

```http
GET    /api/v1/users              # Listar usuarios
POST   /api/v1/users              # Crear usuario
GET    /api/v1/users/{id}         # Obtener usuario
PUT    /api/v1/users/{id}         # Actualizar usuario
DELETE /api/v1/users/{id}         # Eliminar usuario
POST   /api/v1/users/{id}/avatar  # Subir avatar
```

### Endpoints de Autenticación

```http
POST   /api/v1/auth/login         # Iniciar sesión
POST   /api/v1/auth/logout        # Cerrar sesión
POST   /api/v1/auth/refresh       # Renovar token
GET    /api/v1/auth/me            # Obtener usuario actual
```

### Ejemplo de Uso de API

```javascript
// Configuración de Axios
const api = axios.create({
  baseURL: '/api/v1',
  headers: {
    Authorization: `Bearer ${localStorage.getItem('token')}`,
    'Content-Type': 'application/json',
  },
});

// Obtener usuarios
const users = await api.get('/users');

// Crear usuario
const newUser = await api.post('/users', {
  nombre: 'Juan',
  email: 'juan@example.com',
  password: 'password123',
});

// Actualizar usuario
const updatedUser = await api.put(`/users/${userId}`, {
  nombre: 'Juan Actualizado',
});
```

## Configuración Avanzada

### Configuración del Sidebar

```php
// config/sidebar.php
return [
    'sidebar_menu' => [
        [
            'id' => 'dashboards',
            'title' => 'Dashboards',
            'icon' => 'bi-speedometer2',
            'url' => '#',
            'submenu' => [
                [
                    'title' => 'Principal',
                    'icon' => 'bi-house-door',
                    'url' => '/dashboard',
                    'permissions' => ['dashboard.view']
                ]
            ]
        ]
    ]
];
```

### Configuración de Base de Datos

```php
// config/database.php
return [
    'default' => $_ENV['DB_CONNECTION'] ?? 'mysql',
    'connections' => [
        'mysql' => [
            'driver' => 'mysql',
            'host' => $_ENV['DB_HOST'] ?? '127.0.0.1',
            'port' => $_ENV['DB_PORT'] ?? '3306',
            'database' => $_ENV['DB_DATABASE'],
            'username' => $_ENV['DB_USERNAME'],
            'password' => $_ENV['DB_PASSWORD'],
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
        ]
    ]
];
```

### Configuración de Correo

```php
// config/mail.php
return [
    'default' => $_ENV['MAIL_MAILER'] ?? 'smtp',
    'mailers' => [
        'smtp' => [
            'transport' => 'smtp',
            'host' => $_ENV['MAIL_HOST'],
            'port' => $_ENV['MAIL_PORT'],
            'username' => $_ENV['MAIL_USERNAME'],
            'password' => $_ENV['MAIL_PASSWORD'],
            'encryption' => $_ENV['MAIL_ENCRYPTION'],
        ]
    ],
    'from' => [
        'address' => $_ENV['MAIL_FROM_ADDRESS'],
        'name' => $_ENV['MAIL_FROM_NAME']
    ]
];
```

## Despliegue y Producción

### Optimización para Producción

```bash
# Instalar dependencias de producción
composer install --no-dev --optimize-autoloader

# Compilar assets
npm run build

# Configurar permisos
chmod -R 755 storage/
chmod -R 755 public/assets/

# Configurar servidor web (Apache)
<VirtualHost *:80>
    DocumentRoot /path/to/project/public
    ServerName your-domain.com

    <Directory /path/to/project/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### Configuración de Nginx

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/project/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

### Variables de Entorno de Producción

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# Base de datos de producción
DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_DATABASE=your_production_db
DB_USERNAME=your_db_user
DB_PASSWORD=your_secure_password

# JWT seguro
JWT_SECRET=your_very_secure_jwt_secret_key_here

# Correo de producción
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email@domain.com
MAIL_PASSWORD=your-email-password
MAIL_ENCRYPTION=tls
```

## Troubleshooting

### Problemas Comunes

#### 1. Error de Conexión a Base de Datos

```bash
# Verificar conexión
php -r "
try {
    \$pdo = new PDO('mysql:host=127.0.0.1;dbname=ejercicios_clase20250826', 'root', '');
    echo 'Conexión exitosa';
} catch(PDOException \$e) {
    echo 'Error: ' . \$e->getMessage();
}
"
```

#### 2. Error de Permisos

```bash
# Configurar permisos correctos
chmod -R 755 storage/
chmod -R 755 public/assets/
chown -R www-data:www-data storage/
chown -R www-data:www-data public/assets/
```

#### 3. Error de Composer

```bash
# Limpiar caché de Composer
composer clear-cache
composer install --no-cache

# Regenerar autoloader
composer dump-autoload --optimize
```

#### 4. Error de Assets

```bash
# Limpiar caché de npm
npm cache clean --force
rm -rf node_modules package-lock.json
npm install

# Recompilar assets
npm run build
```

### Logs del Sistema

```bash
# Ver logs de la aplicación
tail -f storage/logs/$(date +%Y-%m-%d).log

# Ver logs de PHP
tail -f /var/log/php_errors.log

# Ver logs de Apache
tail -f /var/log/apache2/error.log

# Ver logs de Nginx
tail -f /var/log/nginx/error.log
```

### Debugging

```php
// Habilitar debug en desarrollo
// .env
APP_DEBUG=true
APP_ENV=local

// En código PHP
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Logging personalizado
error_log('Debug message: ' . print_r($data, true));
```

---

## 📞 Soporte

Para soporte técnico o consultas:

- **Email**: florentino.baez@gmail.com
- **Documentación**: Ver carpeta `docs/`
- **Issues**: Crear issue en el repositorio

---

**Última actualización**: Enero 2025  
**Versión**: 3.0.0  
**Desarrollador**: Florentino Báez
