<?php
/**
 * Preguntas Frecuentes
 */
?>

<?php $this->layout('layouts/main', [
    'title' => $title ?? 'Preguntas Frecuentes',
    'headerTitle' => 'Preguntas Frecuentes',
    'headerDescription' => 'Respuestas a las preguntas más comunes sobre el sistema',
    'showBreadcrumb' => true
]) ?>

<?php $this->start('main_content') ?>
<div class="space-y-8">
    <!-- Búsqueda de FAQ -->
    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl">
        <div class="text-center">
            <h2 class="text-2xl font-bold text-white mb-4">Buscar en las Preguntas Frecuentes</h2>
            <div class="max-w-2xl mx-auto">
                <div class="relative">
                    <input type="text" 
                           placeholder="Buscar pregunta..." 
                           class="w-full px-4 py-3 pl-12 bg-white/20 border border-white/30 rounded-lg text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <i class="bi bi-search absolute left-4 top-1/2 transform -translate-y-1/2 text-white/60"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Categorías de FAQ -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <button class="px-4 py-2 bg-blue-500/20 text-blue-300 rounded-lg hover:bg-blue-500/30 transition-colors duration-200">
            <i class="bi bi-person mr-2"></i>Usuarios
        </button>
        <button class="px-4 py-2 bg-white/10 text-white/70 rounded-lg hover:bg-white/20 transition-colors duration-200">
            <i class="bi bi-shield-check mr-2"></i>Seguridad
        </button>
        <button class="px-4 py-2 bg-white/10 text-white/70 rounded-lg hover:bg-white/20 transition-colors duration-200">
            <i class="bi bi-gear mr-2"></i>Configuración
        </button>
        <button class="px-4 py-2 bg-white/10 text-white/70 rounded-lg hover:bg-white/20 transition-colors duration-200">
            <i class="bi bi-tools mr-2"></i>Técnico
        </button>
    </div>

    <!-- FAQ por categorías -->
    <div class="space-y-6">
        <!-- Categoría: Usuarios -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl">
            <h3 class="text-xl font-bold text-white mb-6 flex items-center">
                <i class="bi bi-person text-blue-400 mr-3"></i>
                Gestión de Usuarios
            </h3>
            
            <div class="space-y-4">
                <div class="bg-white/5 rounded-lg p-4">
                    <h4 class="text-lg font-semibold text-white mb-2">¿Cómo puedo crear un nuevo usuario?</h4>
                    <p class="text-white/70">Para crear un nuevo usuario, ve a la sección "Usuarios" en el sidebar, haz clic en "Crear Usuario" y completa el formulario con la información requerida. Asegúrate de asignar los roles y permisos apropiados.</p>
                </div>

                <div class="bg-white/5 rounded-lg p-4">
                    <h4 class="text-lg font-semibold text-white mb-2">¿Puedo cambiar la contraseña de otro usuario?</h4>
                    <p class="text-white/70">Solo los administradores pueden cambiar las contraseñas de otros usuarios. Los usuarios regulares solo pueden cambiar su propia contraseña desde su perfil.</p>
                </div>

                <div class="bg-white/5 rounded-lg p-4">
                    <h4 class="text-lg font-semibold text-white mb-2">¿Cómo desactivo un usuario?</h4>
                    <p class="text-white/70">Ve a la lista de usuarios, encuentra el usuario que deseas desactivar, haz clic en "Editar" y cambia el estado a "Inactivo". El usuario no podrá acceder al sistema hasta que sea reactivado.</p>
                </div>

                <div class="bg-white/5 rounded-lg p-4">
                    <h4 class="text-lg font-semibold text-white mb-2">¿Qué es un rol de usuario?</h4>
                    <p class="text-white/70">Un rol es un conjunto de permisos que determina qué acciones puede realizar un usuario en el sistema. Los roles más comunes son Administrador, Moderador y Usuario.</p>
                </div>
            </div>
        </div>

        <!-- Categoría: Seguridad -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl">
            <h3 class="text-xl font-bold text-white mb-6 flex items-center">
                <i class="bi bi-shield-check text-green-400 mr-3"></i>
                Seguridad y Permisos
            </h3>
            
            <div class="space-y-4">
                <div class="bg-white/5 rounded-lg p-4">
                    <h4 class="text-lg font-semibold text-white mb-2">¿Cómo funciona el sistema de permisos?</h4>
                    <p class="text-white/70">El sistema utiliza un modelo de permisos granular donde cada acción requiere un permiso específico. Los usuarios pueden tener permisos asignados directamente o a través de roles.</p>
                </div>

                <div class="bg-white/5 rounded-lg p-4">
                    <h4 class="text-lg font-semibold text-white mb-2">¿Qué hago si olvidé mi contraseña?</h4>
                    <p class="text-white/70">En la página de login, haz clic en "¿Olvidaste tu contraseña?" y sigue las instrucciones. Se enviará un enlace de recuperación a tu email registrado.</p>
                </div>

                <div class="bg-white/5 rounded-lg p-4">
                    <h4 class="text-lg font-semibold text-white mb-2">¿Cómo cambio mi contraseña?</h4>
                    <p class="text-white/70">Ve a tu perfil (menú superior derecho), selecciona "Cambiar Contraseña" y sigue las instrucciones. Asegúrate de usar una contraseña segura.</p>
                </div>

                <div class="bg-white/5 rounded-lg p-4">
                    <h4 class="text-lg font-semibold text-white mb-2">¿El sistema registra mi actividad?</h4>
                    <p class="text-white/70">Sí, el sistema registra ciertas actividades importantes para fines de seguridad y auditoría. Puedes ver tu historial de actividad en la sección "Auditoría".</p>
                </div>
            </div>
        </div>

        <!-- Categoría: Configuración -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl">
            <h3 class="text-xl font-bold text-white mb-6 flex items-center">
                <i class="bi bi-gear text-purple-400 mr-3"></i>
                Configuración del Sistema
            </h3>
            
            <div class="space-y-4">
                <div class="bg-white/5 rounded-lg p-4">
                    <h4 class="text-lg font-semibold text-white mb-2">¿Cómo cambio la configuración del sistema?</h4>
                    <p class="text-white/70">Ve a "Configuración" en el sidebar para acceder a las opciones del sistema. Solo los administradores pueden modificar la configuración global.</p>
                </div>

                <div class="bg-white/5 rounded-lg p-4">
                    <h4 class="text-lg font-semibold text-white mb-2">¿Puedo personalizar mi interfaz?</h4>
                    <p class="text-white/70">Sí, puedes cambiar el tema y algunas opciones de visualización en "Configuración" > "Temas y Apariencia".</p>
                </div>

                <div class="bg-white/5 rounded-lg p-4">
                    <h4 class="text-lg font-semibold text-white mb-2">¿Cómo configuro las notificaciones?</h4>
                    <p class="text-white/70">Ve a "Notificaciones" en el sidebar para configurar qué tipo de notificaciones deseas recibir y cómo.</p>
                </div>

                <div class="bg-white/5 rounded-lg p-4">
                    <h4 class="text-lg font-semibold text-white mb-2">¿Puedo exportar mis datos?</h4>
                    <p class="text-white/70">Sí, en la sección "Herramientas" puedes exportar tus datos en varios formatos. Contacta al administrador si necesitas ayuda con esto.</p>
                </div>
            </div>
        </div>

        <!-- Categoría: Técnico -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl">
            <h3 class="text-xl font-bold text-white mb-6 flex items-center">
                <i class="bi bi-tools text-orange-400 mr-3"></i>
                Problemas Técnicos
            </h3>
            
            <div class="space-y-4">
                <div class="bg-white/5 rounded-lg p-4">
                    <h4 class="text-lg font-semibold text-white mb-2">¿Qué hago si el sistema está lento?</h4>
                    <p class="text-white/70">Primero, verifica tu conexión a internet. Si el problema persiste, limpia la caché de tu navegador y contacta al soporte técnico.</p>
                </div>

                <div class="bg-white/5 rounded-lg p-4">
                    <h4 class="text-lg font-semibold text-white mb-2">¿Qué navegadores son compatibles?</h4>
                    <p class="text-white/70">El sistema es compatible con Chrome, Firefox, Safari y Edge en sus versiones más recientes. Se recomienda usar Chrome para la mejor experiencia.</p>
                </div>

                <div class="bg-white/5 rounded-lg p-4">
                    <h4 class="text-lg font-semibold text-white mb-2">¿Puedo usar el sistema en móviles?</h4>
                    <p class="text-white/70">Sí, el sistema es completamente responsive y funciona en dispositivos móviles. Sin embargo, algunas funciones avanzadas pueden requerir una pantalla más grande.</p>
                </div>

                <div class="bg-white/5 rounded-lg p-4">
                    <h4 class="text-lg font-semibold text-white mb-2">¿Qué hago si veo un error 500?</h4>
                    <p class="text-white/70">Un error 500 indica un problema del servidor. Refresca la página y si el problema persiste, contacta inmediatamente al soporte técnico.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- No encontraste tu pregunta -->
    <div class="bg-gradient-to-r from-blue-500/20 to-purple-500/20 backdrop-blur-sm rounded-2xl p-6 shadow-xl border border-blue-500/30">
        <div class="text-center">
            <h3 class="text-xl font-semibold text-white mb-2">¿No encontraste tu pregunta?</h3>
            <p class="text-white/70 mb-4">Nuestro equipo de soporte está aquí para ayudarte</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="<?= $this->url('/help/support') ?>" 
                   class="inline-flex items-center bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200">
                    <i class="bi bi-headset mr-2"></i>
                    Contactar Soporte
                </a>
                <a href="<?= $this->url('/help/docs') ?>" 
                   class="inline-flex items-center bg-purple-500 hover:bg-purple-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200">
                    <i class="bi bi-book mr-2"></i>
                    Ver Documentación
                </a>
            </div>
        </div>
    </div>
</div>
<?php $this->stop() ?>
