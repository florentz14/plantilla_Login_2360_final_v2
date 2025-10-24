# Sistema de Gestión Completo - Plantilla Login 2360

[![PHP Version](https://img.shields.io/badge/php-%5E8.3-8892BF.svg)](https://www.php.net/)
[![License](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)
[![Build Status](https://img.shields.io/badge/build-passing-brightgreen.svg)](https://github.com/yourusername/plantilla_login_2360_final)
[![Documentation](https://img.shields.io/badge/docs-complete-blue.svg)](docs/)

Sistema completo de gestión empresarial desarrollado en PHP 8.3 con arquitectura MVC, incluyendo autenticación, autorización, gestión de usuarios, sistema de roles y permisos, y una interfaz moderna construida con Tailwind CSS y Alpine.js.

## 🚀 Características Principales

### 🔐 Autenticación y Seguridad

- **Autenticación segura** con JWT (JSON Web Tokens)
- **Sistema de roles y permisos** completo con gestión granular
- **Protección CSRF** integrada en todos los formularios
- **Validación de formularios** en tiempo real con feedback visual
- **Sesiones seguras** con manejo avanzado y expiración automática
- **Rate limiting** para protección contra ataques de fuerza bruta
- **Sanitización de datos** en todas las entradas del usuario

### 👥 Gestión de Usuarios y RRHH

- **Gestión completa de usuarios** con perfiles detallados
- **Sistema de roles** (Admin, Usuario, Moderador) con permisos específicos
- **Estructura organizacional** con departamentos y posiciones
- **Gestión de grupos** de usuarios y certificaciones
- **Perfiles de usuario** con información personal y profesional
- **Sistema de direcciones** y datos de contacto
- **Importación/Exportación** de datos de usuarios

### 📊 Dashboards y Reportes

- **Múltiples dashboards** especializados (Principal, Usuarios, Proyectos, Tareas)
- **Métricas en tiempo real** con gráficos interactivos
- **Sistema de reportes** con filtros avanzados
- **Estadísticas detalladas** por usuario, departamento y proyecto
- **Exportación de datos** en múltiples formatos

### 🌐 Internacionalización (i18n)

- **Soporte multiidioma** completo (ES, EN, FR, PT)
- **Sistema de traducciones** dinámico con archivos JSON
- **Validaciones localizadas** según el idioma del usuario
- **Mensajes de error** en múltiples idiomas
- **Detección automática** del idioma del navegador

### 🎨 Interfaz de Usuario Moderna

- **Diseño responsivo** con Tailwind CSS y mobile-first
- **Componentes reutilizables** (Tabla, Select, Formularios, Cards)
- **Animaciones fluidas** con AOS (Animate On Scroll)
- **Efectos visuales** avanzados (Glassmorphism, Gradientes)
- **UX optimizada** con feedback visual y transiciones suaves
- **Sidebar inteligente** con navegación contextual
- **Breadcrumbs dinámicos** para mejor navegación

### 🛠️ Tecnologías y Herramientas

- **Backend**: PHP 8.3, Eloquent ORM, Bramus Router
- **Frontend**: Tailwind CSS, Alpine.js, SweetAlert2
- **Base de datos**: MySQL/MariaDB con migraciones
- **Templates**: Plates PHP con componentes reutilizables
- **Build Tools**: Vite, Composer, npm
- **APIs**: RESTful con autenticación JWT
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
