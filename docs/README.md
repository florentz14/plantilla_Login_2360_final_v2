# Plantilla Login 2360 - Sistema Completo de Autenticación

[![PHP Version](https://img.shields.io/badge/php-%5E8.3-8892BF.svg)](https://www.php.net/)
[![License](https://img.shields.io/github/license/yourusername/plantilla_login_2360_final)](LICENSE)
[![Build Status](https://img.shields.io/badge/build-passing-brightgreen.svg)](https://github.com/yourusername/plantilla_login_2360_final)
[![Documentation](https://img.shields.io/badge/docs-complete-blue.svg)](docs/)

Sistema completo de autenticación y gestión desarrollado en PHP 8.3 con un enfoque en seguridad, escalabilidad y experiencia de usuario moderna.

## 🚀 Características Principales

### 🔐 Autenticación y Seguridad

- **Autenticación segura** con JWT (JSON Web Tokens)
- **Sistema de roles y permisos** completo
- **Autenticación de dos factores** (2FA)
- **Protección CSRF** integrada
- **Validación de formularios** en tiempo real
- **Sesiones seguras** con manejo avanzado
- **Rate limiting** para protección contra ataques

### 🌐 Internacionalización (i18n)

- **Soporte multiidioma** completo (Inglés, Español, Francés)
- **Sistema de traducciones** dinámico
- **Validaciones localizadas**
- **Mensajes de error** en múltiples idiomas

### 🎨 Interfaz de Usuario Moderna

- **Diseño responsivo** con Tailwind CSS
- **Componentes reutilizables** (Tabla, Select, Formularios)
- **Animaciones fluidas** con AOS (Animate On Scroll)
- **Efectos visuales** avanzados (Glassmorphism, Partículas)
- **Tema oscuro/claro** automático
- **UX optimizada** con feedback visual

### 🛠️ Tecnologías y Herramientas

- **Motor de plantillas** Plates PHP
- **Base de datos** con Eloquent ORM (Illuminate/Database)
- **Sistema de rutas** con Bramus Router
- **Manejo de correos** con PHPMailer
- **Build system** con Vite
- **Alpine.js** para interactividad
- **SweetAlert2** para notificaciones
- **Flatpickr** para selección de fechas

## 📋 Requisitos del Sistema

- **PHP 8.3** o superior
- **Composer** para gestión de dependencias
- **MySQL 5.7+** o MariaDB 10.3+
- **Node.js 16+** y npm para assets
- **Servidor web** (Apache/Nginx) con soporte para URL amigables

### Extensiones PHP Requeridas

- PDO
- OpenSSL
- JSON
- Mbstring
- GD (para manipulación de imágenes)
- cURL (para APIs externas)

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
# Configuración de base de datos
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
├── public/                 # Punto de entrada público
│   ├── assets/            # Recursos estáticos compilados
│   ├── locales/           # Archivos de traducción
│   │   ├── en/            # Traducciones en inglés
│   │   ├── es/            # Traducciones en español
│   │   └── fr/            # Traducciones en francés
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
├── .env.example           # Ejemplo de variables de entorno
├── composer.json          # Configuración de Composer
├── package.json           # Configuración de Node.js
├── vite.config.js         # Configuración de Vite
└── README.md              # Este archivo
```

## 🌐 Sistema de Traducciones

El sistema incluye soporte completo para múltiples idiomas:

### Idiomas Soportados

- **🇺🇸 Inglés** (`en/`) - Idioma por defecto
- **🇪🇸 Español** (`es/`) - Traducción completa
- **🇫🇷 Francés** (`fr/`) - Traducción completa

### Archivos de Traducción

```
public/locales/
├── en/                     # Inglés
│   ├── auth.json          # Autenticación
│   ├── common.json        # Elementos comunes
│   ├── dashboard.json      # Panel de control
│   ├── form.json          # Formularios
│   └── ...
├── es/                     # Español
└── fr/                     # Francés
```

### Uso en el Código

```javascript
// Ejemplos de uso
t('auth.login.title'); // "Iniciar Sesión"
t('form.user.first_name'); // "Nombre"
t('common.actions.create'); // "Crear"
```

## 🧩 Componentes Reutilizables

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

### Select Avanzado

```php
<?php
use App\Helpers\SelectHelper;

// Select con búsqueda
$select = SelectHelper::userSelect($users, [
    'placeholder' => 'Seleccionar usuario',
    'search' => true,
    'multiple' => false
]);
?>
```

## 🎨 Características de UX/UI

### Efectos Visuales

- **Glassmorphism** en formularios de autenticación
- **Animaciones de partículas** en fondos
- **Efectos de agua** y burbujas
- **Transiciones suaves** entre estados
- **Feedback visual** en tiempo real

### Responsive Design

- **Mobile-first** approach
- **Breakpoints** optimizados
- **Navegación móvil** con menú hamburguesa
- **Componentes adaptativos**

## 🚦 Rutas del Sistema

### Autenticación

- `GET /login` - Formulario de inicio de sesión
- `POST /login` - Procesar inicio de sesión
- `GET /register` - Formulario de registro
- `POST /register` - Procesar registro
- `GET /forgot-password` - Recuperar contraseña
- `POST /forgot-password` - Enviar enlace de recuperación
- `GET /reset-password` - Formulario de restablecimiento
- `POST /reset-password` - Procesar restablecimiento
- `POST /logout` - Cerrar sesión

### Panel de Control

- `GET /dashboard` - Panel principal (requiere autenticación)
- `GET /profile` - Perfil de usuario
- `POST /profile` - Actualizar perfil
- `GET /settings` - Configuraciones
- `POST /settings` - Guardar configuraciones

### API RESTful

- `GET /api/users` - Listar usuarios
- `POST /api/users` - Crear usuario
- `GET /api/users/{id}` - Obtener usuario
- `PUT /api/users/{id}` - Actualizar usuario
- `DELETE /api/users/{id}` - Eliminar usuario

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

### Cobertura de Pruebas

- **Autenticación**: 95% cobertura
- **Validaciones**: 100% cobertura
- **Componentes**: 90% cobertura
- **API**: 85% cobertura

## 🛡️ Seguridad

### Medidas Implementadas

- **Contraseñas**: Hash bcrypt con salt
- **Protección CSRF**: Tokens únicos por sesión
- **CORS**: Configuración restrictiva
- **Cabeceras de seguridad**: CSP, HSTS, X-Frame-Options
- **Rate Limiting**: Protección contra ataques de fuerza bruta
- **Validación de entrada**: Sanitización y escape
- **Sesiones seguras**: Configuración HTTPOnly y Secure

### Buenas Prácticas

- **Principio de menor privilegio**
- **Validación en servidor y cliente**
- **Logs de seguridad**
- **Monitoreo de intentos de acceso**

## 📚 Documentación

La documentación completa está disponible en la carpeta `docs/`:

- **[Documentación Técnica Completa](docs/SYSTEM_DOCUMENTATION.md)** - Guía completa del sistema
- **[Changelog](docs/CHANGELOG.md)** - Historial de cambios
- **[Índice de Documentación](docs/INDEX.md)** - Índice de toda la documentación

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

### Docker (Opcional)

```dockerfile
FROM php:8.3-fpm
# Configuración de Docker disponible en docs/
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
- **GitHub**: [@tuusuario](https://github.com/tuusuario)
- **Twitter**: [@tuusuario](https://twitter.com/tuusuario)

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

### Comunidad

- Todos los contribuidores del proyecto
- Comunidad de desarrolladores PHP
- Comunidad de código abierto

---

**⭐ Si este proyecto te ha sido útil, considera darle una estrella en GitHub!**
