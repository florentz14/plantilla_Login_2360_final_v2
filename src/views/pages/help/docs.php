<?php
/**
 * Documentación del Sistema
 */
?>

<?php $this->layout('layouts/main', [
    'title' => $title ?? 'Documentación',
    'headerTitle' => 'Documentación del Sistema',
    'headerDescription' => 'Guías completas y documentación técnica',
    'showBreadcrumb' => true
]) ?>

<?php $this->start('main_content') ?>
<div class="space-y-8">
    <!-- Navegación de documentación -->
    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl" data-aos="fade-down" data-aos-duration="800">
        <div class="flex flex-wrap gap-4">
            <a href="#getting-started" class="px-4 py-2 bg-blue-500/20 text-blue-300 rounded-lg hover:bg-blue-500/30 transition-all duration-300 hover:scale-105 hover:shadow-lg">
                <i class="bi bi-play-circle mr-2"></i>Primeros Pasos
            </a>
            <a href="#user-management" class="px-4 py-2 bg-white/10 text-white/70 rounded-lg hover:bg-white/20 transition-all duration-300 hover:scale-105 hover:shadow-lg">
                <i class="bi bi-people mr-2"></i>Gestión de Usuarios
            </a>
            <a href="#permissions" class="px-4 py-2 bg-white/10 text-white/70 rounded-lg hover:bg-white/20 transition-all duration-300 hover:scale-105 hover:shadow-lg">
                <i class="bi bi-shield-check mr-2"></i>Permisos y Roles
            </a>
            <a href="#api" class="px-4 py-2 bg-white/10 text-white/70 rounded-lg hover:bg-white/20 transition-all duration-300 hover:scale-105 hover:shadow-lg">
                <i class="bi bi-code-slash mr-2"></i>API
            </a>
            <a href="#troubleshooting" class="px-4 py-2 bg-white/10 text-white/70 rounded-lg hover:bg-white/20 transition-all duration-300 hover:scale-105 hover:shadow-lg">
                <i class="bi bi-tools mr-2"></i>Solución de Problemas
            </a>
        </div>
    </div>

    <!-- Sección: Primeros Pasos -->
    <div id="getting-started" class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
        <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
            <i class="bi bi-play-circle text-blue-400 mr-3"></i>
            Primeros Pasos
        </h2>
        
        <div class="space-y-6">
            <div class="border-l-4 border-blue-500 pl-4" data-aos="fade-right" data-aos-duration="600" data-aos-delay="200">
                <h3 class="text-xl font-semibold text-white mb-2">1. Acceso al Sistema</h3>
                <p class="text-white/70 mb-3">Para acceder al sistema, utiliza las credenciales proporcionadas por el administrador.</p>
                <div class="bg-black/20 rounded-lg p-4 hover:bg-black/30 transition-colors duration-300">
                    <code class="text-green-400">URL: https://tu-dominio.com/login</code>
                </div>
            </div>

            <div class="border-l-4 border-green-500 pl-4" data-aos="fade-right" data-aos-duration="600" data-aos-delay="300">
                <h3 class="text-xl font-semibold text-white mb-2">2. Navegación Principal</h3>
                <p class="text-white/70 mb-3">El sistema cuenta con un sidebar colapsable que contiene todas las funcionalidades principales:</p>
                <ul class="text-white/70 space-y-2 ml-4">
                    <li>• <strong>Dashboard:</strong> Panel principal con estadísticas</li>
                    <li>• <strong>Usuarios:</strong> Gestión de usuarios del sistema</li>
                    <li>• <strong>Roles:</strong> Administración de roles y permisos</li>
                    <li>• <strong>Reportes:</strong> Generación de reportes</li>
                    <li>• <strong>Configuración:</strong> Ajustes del sistema</li>
                </ul>
            </div>

            <div class="border-l-4 border-purple-500 pl-4" data-aos="fade-right" data-aos-duration="600" data-aos-delay="400">
                <h3 class="text-xl font-semibold text-white mb-2">3. Perfil de Usuario</h3>
                <p class="text-white/70 mb-3">Puedes acceder a tu perfil desde el menú superior derecho para:</p>
                <ul class="text-white/70 space-y-2 ml-4">
                    <li>• Ver y editar información personal</li>
                    <li>• Cambiar contraseña</li>
                    <li>• Configurar privacidad</li>
                    <li>• Gestionar notificaciones</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Sección: Gestión de Usuarios -->
    <div id="user-management" class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
        <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
            <i class="bi bi-people text-green-400 mr-3"></i>
            Gestión de Usuarios
        </h2>
        
        <div class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white/5 rounded-lg p-4 hover:bg-white/10 transition-all duration-300 hover:scale-105" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="300">
                    <h3 class="text-lg font-semibold text-white mb-3">Crear Usuario</h3>
                    <ol class="text-white/70 space-y-2 text-sm">
                        <li>1. Ve a <strong>Usuarios</strong> en el sidebar</li>
                        <li>2. Haz clic en <strong>"Crear Usuario"</strong></li>
                        <li>3. Completa el formulario</li>
                        <li>4. Asigna roles y permisos</li>
                        <li>5. Guarda los cambios</li>
                    </ol>
                </div>

                <div class="bg-white/5 rounded-lg p-4 hover:bg-white/10 transition-all duration-300 hover:scale-105" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="400">
                    <h3 class="text-lg font-semibold text-white mb-3">Editar Usuario</h3>
                    <ol class="text-white/70 space-y-2 text-sm">
                        <li>1. Busca el usuario en la lista</li>
                        <li>2. Haz clic en <strong>"Editar"</strong></li>
                        <li>3. Modifica la información</li>
                        <li>4. Actualiza roles si es necesario</li>
                        <li>5. Guarda los cambios</li>
                    </ol>
                </div>
            </div>

            <div class="bg-yellow-500/10 border border-yellow-500/30 rounded-lg p-4 hover:bg-yellow-500/20 transition-all duration-300" data-aos="fade-up" data-aos-duration="600" data-aos-delay="500">
                <div class="flex items-center mb-2">
                    <i class="bi bi-exclamation-triangle text-yellow-400 mr-2"></i>
                    <h4 class="font-semibold text-yellow-300">Importante</h4>
                </div>
                <p class="text-white/70 text-sm">Solo los usuarios con permisos de administrador pueden crear y editar usuarios. Asegúrate de tener los permisos necesarios antes de realizar cambios.</p>
            </div>
        </div>
    </div>

    <!-- Sección: Permisos y Roles -->
    <div id="permissions" class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
        <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
            <i class="bi bi-shield-check text-purple-400 mr-3"></i>
            Permisos y Roles
        </h2>
        
        <div class="space-y-6">
            <div class="bg-white/5 rounded-lg p-4 hover:bg-white/10 transition-all duration-300" data-aos="fade-up" data-aos-duration="600" data-aos-delay="400">
                <h3 class="text-lg font-semibold text-white mb-3">Sistema de Roles</h3>
                <p class="text-white/70 mb-4">El sistema utiliza un sistema de roles jerárquico:</p>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-red-500/20 border border-red-500/30 rounded-lg p-3 hover:bg-red-500/30 transition-all duration-300 hover:scale-105" data-aos="flip-left" data-aos-duration="600" data-aos-delay="500">
                        <h4 class="font-semibold text-red-300 mb-2">Administrador</h4>
                        <p class="text-white/70 text-sm">Acceso completo al sistema</p>
                    </div>
                    <div class="bg-yellow-500/20 border border-yellow-500/30 rounded-lg p-3 hover:bg-yellow-500/30 transition-all duration-300 hover:scale-105" data-aos="flip-left" data-aos-duration="600" data-aos-delay="600">
                        <h4 class="font-semibold text-yellow-300 mb-2">Moderador</h4>
                        <p class="text-white/70 text-sm">Gestión de usuarios y contenido</p>
                    </div>
                    <div class="bg-green-500/20 border border-green-500/30 rounded-lg p-3 hover:bg-green-500/30 transition-all duration-300 hover:scale-105" data-aos="flip-left" data-aos-duration="600" data-aos-delay="700">
                        <h4 class="font-semibold text-green-300 mb-2">Usuario</h4>
                        <p class="text-white/70 text-sm">Acceso básico al sistema</p>
                    </div>
                </div>
            </div>

            <div class="bg-white/5 rounded-lg p-4 hover:bg-white/10 transition-all duration-300" data-aos="fade-up" data-aos-duration="600" data-aos-delay="800">
                <h3 class="text-lg font-semibold text-white mb-3">Permisos Específicos</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div data-aos="fade-right" data-aos-duration="600" data-aos-delay="900">
                        <h4 class="font-semibold text-white mb-2">Gestión de Usuarios</h4>
                        <ul class="text-white/70 space-y-1 text-sm">
                            <li>• view_users</li>
                            <li>• create_users</li>
                            <li>• edit_users</li>
                            <li>• delete_users</li>
                        </ul>
                    </div>
                    <div data-aos="fade-left" data-aos-duration="600" data-aos-delay="1000">
                        <h4 class="font-semibold text-white mb-2">Sistema</h4>
                        <ul class="text-white/70 space-y-1 text-sm">
                            <li>• view_dashboard</li>
                            <li>• manage_settings</li>
                            <li>• view_reports</li>
                            <li>• manage_roles</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección: API -->
    <div id="api" class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="400">
        <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
            <i class="bi bi-code-slash text-indigo-400 mr-3"></i>
            API del Sistema
        </h2>
        
        <div class="space-y-6">
            <div class="bg-white/5 rounded-lg p-4 hover:bg-white/10 transition-all duration-300" data-aos="fade-up" data-aos-duration="600" data-aos-delay="500">
                <h3 class="text-lg font-semibold text-white mb-3">Autenticación API</h3>
                <p class="text-white/70 mb-4">Para usar la API, necesitas autenticarte con un token:</p>
                <div class="bg-black/20 rounded-lg p-4 hover:bg-black/30 transition-colors duration-300">
                    <code class="text-green-400">POST /api/v1/auth/login</code>
                </div>
            </div>

            <div class="bg-white/5 rounded-lg p-4 hover:bg-white/10 transition-all duration-300" data-aos="fade-up" data-aos-duration="600" data-aos-delay="600">
                <h3 class="text-lg font-semibold text-white mb-3">Endpoints Principales</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between bg-black/20 rounded p-3 hover:bg-black/30 transition-all duration-300 hover:scale-105" data-aos="slide-right" data-aos-duration="600" data-aos-delay="700">
                        <span class="text-white/70">GET /api/v1/users</span>
                        <span class="px-2 py-1 bg-green-500/20 text-green-300 rounded text-xs">GET</span>
                    </div>
                    <div class="flex items-center justify-between bg-black/20 rounded p-3 hover:bg-black/30 transition-all duration-300 hover:scale-105" data-aos="slide-right" data-aos-duration="600" data-aos-delay="800">
                        <span class="text-white/70">POST /api/v1/users</span>
                        <span class="px-2 py-1 bg-blue-500/20 text-blue-300 rounded text-xs">POST</span>
                    </div>
                    <div class="flex items-center justify-between bg-black/20 rounded p-3 hover:bg-black/30 transition-all duration-300 hover:scale-105" data-aos="slide-right" data-aos-duration="600" data-aos-delay="900">
                        <span class="text-white/70">PUT /api/v1/users/{id}</span>
                        <span class="px-2 py-1 bg-yellow-500/20 text-yellow-300 rounded text-xs">PUT</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección: Solución de Problemas -->
    <div id="troubleshooting" class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="500">
        <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
            <i class="bi bi-tools text-orange-400 mr-3"></i>
            Solución de Problemas
        </h2>
        
        <div class="space-y-6">
            <div class="bg-red-500/10 border border-red-500/30 rounded-lg p-4 hover:bg-red-500/20 transition-all duration-300 hover:scale-105" data-aos="fade-up" data-aos-duration="600" data-aos-delay="600">
                <h3 class="text-lg font-semibold text-red-300 mb-3">No puedo iniciar sesión</h3>
                <ul class="text-white/70 space-y-2 text-sm">
                    <li>• Verifica que las credenciales sean correctas</li>
                    <li>• Asegúrate de que tu cuenta esté activa</li>
                    <li>• Contacta al administrador si el problema persiste</li>
                </ul>
            </div>

            <div class="bg-yellow-500/10 border border-yellow-500/30 rounded-lg p-4 hover:bg-yellow-500/20 transition-all duration-300 hover:scale-105" data-aos="fade-up" data-aos-duration="600" data-aos-delay="700">
                <h3 class="text-lg font-semibold text-yellow-300 mb-3">Error de permisos</h3>
                <ul class="text-white/70 space-y-2 text-sm">
                    <li>• Verifica que tengas los permisos necesarios</li>
                    <li>• Contacta al administrador para asignar permisos</li>
                    <li>• Revisa tu rol de usuario</li>
                </ul>
            </div>

            <div class="bg-blue-500/10 border border-blue-500/30 rounded-lg p-4 hover:bg-blue-500/20 transition-all duration-300 hover:scale-105" data-aos="fade-up" data-aos-duration="600" data-aos-delay="800">
                <h3 class="text-lg font-semibold text-blue-300 mb-3">Problemas de rendimiento</h3>
                <ul class="text-white/70 space-y-2 text-sm">
                    <li>• Limpia la caché del navegador</li>
                    <li>• Verifica tu conexión a internet</li>
                    <li>• Contacta al soporte técnico</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Contacto de soporte -->
    <div class="bg-gradient-to-r from-blue-500/20 to-purple-500/20 backdrop-blur-sm rounded-2xl p-6 shadow-xl border border-blue-500/30 hover:from-blue-500/30 hover:to-purple-500/30 transition-all duration-300" data-aos="zoom-in" data-aos-duration="800" data-aos-delay="600">
        <div class="text-center">
            <h3 class="text-xl font-semibold text-white mb-2">¿Necesitas más ayuda?</h3>
            <p class="text-white/70 mb-4">Nuestro equipo de soporte está aquí para ayudarte</p>
            <a href="<?= $this->url('/help/support') ?>" 
               class="inline-flex items-center bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 hover:scale-105 hover:shadow-lg">
                <i class="bi bi-headset mr-2"></i>
                Contactar Soporte
            </a>
        </div>
    </div>
</div>
<?php $this->stop() ?>
