# Sistema de Gestión - Plantilla Login 2360

[![PHP Version](https://img.shields.io/badge/php-%5E8.3-8892BF.svg)](https://www.php.net/)
[![License](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.4.1-38B2AC?logo=tailwind-css&logoColor=white)](https://tailwindcss.com/)
[![Alpine.js](https://img.shields.io/badge/Alpine.js-3.14.9-8BC0D0?logo=alpine.js&logoColor=white)](https://alpinejs.dev/)

Sistema de gestión desarrollado con PHP 8.3, que utiliza una arquitectura basada en componentes con Plates PHP como motor de plantillas y Bramus Router para el enrutamiento. Incluye autenticación JWT, gestión de usuarios, y una interfaz moderna construida con Tailwind CSS y Alpine.js.

## 🚀 Características Principales

### 🔐 Autenticación y Seguridad
- Autenticación basada en JWT (JSON Web Tokens)
- Sistema de roles y permisos
- Validación de formularios del lado del servidor
- Protección contra XSS y CSRF
- Sanitización de entradas de usuario
- Encriptación de datos sensibles

### 🌐 Frontend Moderno
- Interfaz construida con Tailwind CSS 3.4.1
- Componentes interactivos con Alpine.js 3.15.0
- Diseño responsive y mobile-first
- Animaciones con AOS (Animate On Scroll)
- Internacionalización (i18n) con soporte para múltiples idiomas
- Gráficos y visualización de datos

### 🛠️ Tecnologías Principales

#### Backend
- PHP 8.3+
- Plates PHP (Motor de plantillas)
- Bramus Router (Enrutamiento)
- Illuminate/Database (ORM Eloquent)
- Firebase JWT (Autenticación)
- PHPMailer (Envío de correos)
- Monolog (Manejo de logs)

#### Frontend
- Tailwind CSS 3.4.1
- Alpine.js 3.15.0
- Vite (Bundler)
- Axios (Peticiones HTTP)
- Flatpickr (Selector de fechas)
- Choices.js (Selects avanzados)
- AOS (Animaciones)

## 🚀 Instalación Rápida

1. **Requisitos previos**
   - PHP 8.3 o superior
   - Composer
   - Node.js 18+
   - MySQL 5.7+ o MariaDB 10.3+

2. **Instalación**
   ```bash
   # Clonar el repositorio
   git clone https://github.com/florentz14/plantilla_Login_2360_final_v2.git
   cd plantilla_Login_2360_final_v2

   # Instalar dependencias de PHP
   composer install

   # Instalar dependencias de Node.js
   npm install

   # Copiar archivo de configuración
   cp .env.example .env
   
   # Generar clave de aplicación
   php -r "file_put_contents('.env', str_replace('APP_KEY=', 'APP_KEY='.bin2hex(random_bytes(32)), file_get_contents('.env')));"
   
   # Configurar base de datos en .env
   # DB_CONNECTION=mysql
   # DB_HOST=127.0.0.1
   # DB_PORT=3306
   # DB_DATABASE=nombre_base_datos
   # DB_USERNAME=usuario
   # DB_PASSWORD=contraseña

   # Ejecutar migraciones
   php vendor/bin/phinx migrate

   # Compilar assets
   npm run build
   ```

## 🏗️ Estructura del Proyecto

```
plantilla_Login_2360_final_v2/
├── config/               # Archivos de configuración
├── database/             # Migraciones y seeds
├── docs/                 # Documentación
├── lang/                 # Archivos de idioma
│   ├── en/              # Inglés
│   ├── es/              # Español
│   ├── fr/              # Francés
│   └── pt/              # Portugués
├── public/              # Archivos públicos
│   ├── assets/         # Recursos compilados
│   └── index.php       # Punto de entrada
├── src/                 # Código fuente de la aplicación
│   ├── Controllers/    # Controladores
│   ├── Models/         # Modelos
│   ├── Middleware/     # Middleware
│   └── Helpers/        # Funciones de ayuda
├── storage/            # Archivos generados
└── tests/              # Pruebas automatizadas
```

## 📝 Licencia

Este proyecto está bajo la licencia MIT. Ver el archivo [LICENSE](LICENSE) para más detalles.

## 👥 Contribución

Las contribuciones son bienvenidas. Por favor, lee las [guías de contribución](CONTRIBUTING.md) antes de enviar un pull request.

## 📧 Contacto

Florentino Baez - [florentino.baez@gmail.com](mailto:florentino.baez@gmail.com)

Enlace del proyecto: [https://github.com/florentz14/plantilla_Login_2360_final_v2](https://github.com/florentz14/plantilla_Login_2360_final_v2)
- **Herramientas**: Flatpickr, Fuse.js, Chart.js

## 📋 Requisitos del Sistema

- **PHP 8.3** o superior
- **Composer** para gestión de dependencias
- **MySQL 5.7+** o MariaDB 10.3+
- **Node.js 16+** y npm para assets
- **Servidor web** (Apache/Nginx) con soporte para URL amigables

### Extensiones PHP Requeridas

- PDO, OpenSSL, JSON, Mbstring, GD, cURL

## 🛠️ Instalación y Configuración

### 1. Clonar el Repositorio

```bash
git clone https://github.com/yourusername/plantilla_login_2360_final.git
cd plantilla_login_2360_final
```

### 2. Instalar Dependencias

```bash
# Dependencias PHP
composer install

# Dependencias Node.js
npm install
```

### 3. Configuración del Entorno

```bash
# Copiar archivo de configuración
cp .env.example .env

# Generar clave de aplicación
php -r "file_exists('.env') && file_put_contents('.env', preg_replace('/APP_KEY=(\n|.)*APP_NAME=.*?\n/s', 'APP_KEY=' . 'base64:' . base64_encode(random_bytes(32)) . "\n" . 'APP_NAME=Plantilla Login 2360\n', file_get_contents('.env')));"
```

### 4. Configurar Base de Datos

Editar el archivo `.env` con tus credenciales:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=plantilla_login_2360
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña
```

### 5. Compilar Assets

```bash
# Compilar CSS y JavaScript
npm run build

# O para desarrollo con watch
npm run dev
```

### 6. Configurar Servidor Web

Asegúrate de que el documento raíz apunte a la carpeta `public/`

## 🏗️ Estructura del Proyecto

```
plantilla_login_2360_final/
├── bootstrap/              # Archivos de inicialización
├── config/                 # Configuraciones del sistema
├── database/               # Scripts y migraciones de BD
├── docs/                   # Documentación completa
├── lang/                   # Archivos de traducción del servidor
├── public/                 # Punto de entrada público
│   ├── assets/            # Recursos estáticos compilados
│   ├── locales/           # Archivos de traducción del cliente
│   └── index.php          # Punto de entrada principal
├── src/                    # Código fuente de la aplicación
│   ├── Http/              # Controladores, Middleware, Rutas
│   ├── Models/            # Modelos de datos
│   ├── Services/          # Servicios de negocio
│   ├── Helpers/           # Funciones de ayuda
│   ├── views/             # Plantillas y componentes
│   └── assets/            # Recursos fuente (CSS, JS)
├── storage/                # Almacenamiento (logs, caché, sesiones)
├── tests/                  # Pruebas automatizadas
├── vendor/                 # Dependencias de Composer
├── node_modules/          # Dependencias de Node.js
└── README.md              # Este archivo
```

## 🌐 Sistema de Traducciones

### Idiomas Soportados

- **🇺🇸 Inglés** (`en/`) - Idioma por defecto
- **🇪🇸 Español** (`es/`) - Traducción completa
- **🇫🇷 Francés** (`fr/`) - Traducción completa
- **🇵🇹 Portugués** (`pt/`) - Traducción completa

### Uso en el Código

```php
// Servidor (PHP)
__('auth.login.title'); // "Iniciar Sesión"
trans('form.user.first_name'); // "Nombre"
```

```javascript
// Cliente (JavaScript)
t('auth.login.title'); // "Iniciar Sesión"
t('form.user.first_name'); // "Nombre"
```

## 🧩 Componentes Reutilizables

### Sistema de Cards

```php
<?php
use App\Helpers\card_helper;

// Card básica
card('bi-people-fill', 'Usuarios', 'Gestiona usuarios del sistema', '/users', '/users/create', '1,247', 'Ver usuarios', 'Nuevo usuario', 'blue', 'blue');

// Card de estadísticas
stats_card('Usuarios Activos', '2,847', 'bi-people-fill', '+12%', 'positive', 'green', 'Este mes');
?>
```

### Tabla Genérica

```php
<?php
use App\Helpers\TableHelper;

// Crear tabla de usuarios
$table = TableHelper::usersTable($users, [
    'title' => 'Gestión de Usuarios',
    'actions' => ['edit', 'delete', 'view'],
    'filters' => ['status', 'role'],
    'search' => true,
    'pagination' => true
]);
?>
```

## 🎨 Dashboard Moderno

### Secciones Organizadas

- **Gestión del Sistema**: Usuarios, Roles, Permisos
- **Accesos Rápidos**: Proyectos, Tareas, Eventos
- **Contenido**: Blog, Documentos, Galería
- **Estadísticas**: Métricas en tiempo real
- **Reportes**: Issues, Incidencias, Exportaciones
- **Dashboards**: Vista General, Usuarios, Issues
- **Configuración**: Notificaciones, Sistema, Soporte

### Características del Dashboard

- **Cards responsivas** con diferentes tamaños
- **Colores temáticos** para cada sección
- **Badges informativos** con contadores
- **Acciones rápidas** integradas
- **Hover effects** profesionales
- **Diseño mobile-first**

## 🚦 Rutas del Sistema

### Autenticación

- `GET /login` - Formulario de inicio de sesión
- `POST /login` - Procesar inicio de sesión
- `GET /register` - Formulario de registro
- `POST /register` - Procesar registro
- `GET /forgot-password` - Recuperar contraseña
- `POST /logout` - Cerrar sesión

### Panel de Control

- `GET /dashboard` - Panel principal (requiere autenticación)
- `GET /profile` - Perfil de usuario
- `POST /profile` - Actualizar perfil
- `GET /settings` - Configuraciones

### Gestión de Contenido

- `GET /projects` - Lista de proyectos
- `GET /projects/create` - Crear proyecto
- `GET /tasks` - Lista de tareas
- `GET /tasks/create` - Crear tarea
- `GET /events` - Lista de eventos
- `GET /events/create` - Crear evento
- `GET /blog` - Lista de artículos
- `GET /blog/create` - Crear artículo

## 🔧 Configuración Avanzada

### Variables de Entorno

```env
# Configuración de la aplicación
APP_NAME="Plantilla Login 2360"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost
APP_TIMEZONE=America/Santo_Domingo

# Base de datos
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=plantilla_login_2360
DB_USERNAME=usuario
DB_PASSWORD=contraseña

# Correo electrónico
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

# JWT
JWT_SECRET=tu_clave_secreta_aqui
JWT_EXPIRE=1440

# Internacionalización
DEFAULT_LOCALE=en
FALLBACK_LOCALE=en
```

## 🧪 Testing

### Ejecutar Pruebas

```bash
# Pruebas unitarias
composer test

# Pruebas de integración
php tests/integration.php

# Pruebas de componentes
npm run test
```

## 🛡️ Seguridad

### Medidas Implementadas

- **Contraseñas**: Hash bcrypt con salt
- **Protección CSRF**: Tokens únicos por sesión
- **CORS**: Configuración restrictiva
- **Cabeceras de seguridad**: CSP, HSTS, X-Frame-Options
- **Rate Limiting**: Protección contra ataques de fuerza bruta
- **Validación de entrada**: Sanitización y escape
- **Sesiones seguras**: Configuración HTTPOnly y Secure

## 📚 Documentación

La documentación completa está disponible en la carpeta `docs/`:

- **[📖 Documentación Técnica Completa](docs/SYSTEM_DOCUMENTATION.md)** - Guía completa del sistema con ejemplos de código
- **[📝 Changelog](docs/CHANGELOG.md)** - Historial de cambios y versiones
- **[📋 Índice de Documentación](docs/INDEX.md)** - Índice de toda la documentación disponible

### Guías Rápidas

- **Instalación**: Ver sección [Instalación y Configuración](docs/SYSTEM_DOCUMENTATION.md#instalación-y-configuración)
- **Autenticación**: Ver sección [Sistema de Autenticación](docs/SYSTEM_DOCUMENTATION.md#sistema-de-autenticación)
- **Componentes**: Ver sección [Componentes Reutilizables](docs/SYSTEM_DOCUMENTATION.md#componentes-reutilizables)
- **APIs**: Ver sección [APIs y Endpoints](docs/SYSTEM_DOCUMENTATION.md#apis-y-endpoints)
- **Despliegue**: Ver sección [Despliegue y Producción](docs/SYSTEM_DOCUMENTATION.md#despliegue-y-producción)

## 🚀 Despliegue

### Producción

```bash
# Optimizar para producción
composer install --no-dev --optimize-autoloader
npm run build

# Configurar permisos
chmod -R 755 storage/
chmod -R 755 public/assets/

# Configurar servidor web
# Asegurar que el documento raíz apunte a public/
```

## 🤝 Contribución

1. **Fork** del proyecto
2. **Crear rama** para tu característica (`git checkout -b feature/AmazingFeature`)
3. **Commit** de tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. **Push** a la rama (`git push origin feature/AmazingFeature`)
5. **Abrir Pull Request**

### Guías de Contribución

- Seguir estándares PSR-12
- Incluir tests para nuevas funcionalidades
- Actualizar documentación
- Mantener compatibilidad con versiones anteriores

## 📄 Licencia

Este proyecto está bajo la **Licencia MIT**. Ver el archivo `LICENSE` para más detalles.

## ✉️ Contacto y Soporte

**Desarrollador Principal:**

- **Nombre**: Florentino Báez
- **Email**: florentino.baez@gmail.com

**Enlaces del Proyecto:**

- **Repositorio**: [https://github.com/yourusername/plantilla_login_2360_final](https://github.com/yourusername/plantilla_login_2360_final)
- **Documentación**: [docs/](docs/)
- **Issues**: [https://github.com/yourusername/plantilla_login_2360_final/issues](https://github.com/yourusername/plantilla_login_2360_final/issues)

## 🙏 Agradecimientos

### Tecnologías y Librerías

- [Bramus Router](https://github.com/bramus/router) - Sistema de rutas
- [Plates PHP](https://platesphp.com/) - Motor de plantillas
- [Eloquent ORM](https://laravel.com/docs/eloquent) - ORM de base de datos
- [Tailwind CSS](https://tailwindcss.com/) - Framework CSS
- [Alpine.js](https://alpinejs.dev/) - Framework JavaScript
- [SweetAlert2](https://sweetalert2.github.io/) - Notificaciones
- [AOS](https://michalsnik.github.io/aos/) - Animaciones
- [Flatpickr](https://flatpickr.js.org/) - Selector de fechas
- [PHPMailer](https://github.com/PHPMailer/PHPMailer) - Envío de correos
- [Fuse.js](https://fusejs.io/) - Búsqueda difusa

---

**⭐ Si este proyecto te ha sido útil, considera darle una estrella en GitHub!**
