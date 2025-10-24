<?php
/**
 * Configuración de Privacidad del Perfil
 */
?>

<?php $this->layout('layouts/main', [
    'title' => $title ?? 'Configuración de Privacidad',
    'headerTitle' => 'Configuración de Privacidad',
    'headerDescription' => 'Gestiona tu privacidad y configuración personal',
    'showBreadcrumb' => true
]) ?>

<?php $this->start('main_content') ?>
<div class="space-y-8">
    <!-- Información de privacidad -->
    <div class="bg-blue-500/10 border border-blue-500/30 rounded-2xl p-6">
        <div class="flex items-start">
            <i class="bi bi-info-circle text-blue-400 text-xl mr-3 mt-1"></i>
            <div>
                <h3 class="text-lg font-semibold text-blue-300 mb-2">Información sobre Privacidad</h3>
                <p class="text-white/70 text-sm">Estas configuraciones te permiten controlar qué información es visible para otros usuarios y cómo se utiliza tu información personal en el sistema.</p>
            </div>
        </div>
    </div>

    <!-- Configuración de visibilidad -->
    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl">
        <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
            <i class="bi bi-eye text-purple-400 mr-3"></i>
            Configuración de Visibilidad
        </h2>
        
        <form class="space-y-6">
            <div class="space-y-4">
                <div class="bg-white/5 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-white">Mostrar Email</h3>
                            <p class="text-white/70 text-sm">Permite que otros usuarios vean tu dirección de email</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer" checked>
                            <div class="w-11 h-6 bg-gray-600 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                </div>

                <div class="bg-white/5 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-white">Mostrar Teléfono</h3>
                            <p class="text-white/70 text-sm">Permite que otros usuarios vean tu número de teléfono</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-600 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                </div>

                <div class="bg-white/5 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-white">Mostrar Fecha de Nacimiento</h3>
                            <p class="text-white/70 text-sm">Permite que otros usuarios vean tu fecha de nacimiento</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-600 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                </div>

                <div class="bg-white/5 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-white">Mostrar Última Actividad</h3>
                            <p class="text-white/70 text-sm">Permite que otros usuarios vean cuándo fuiste activo por última vez</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer" checked>
                            <div class="w-11 h-6 bg-gray-600 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" 
                        class="bg-purple-500 hover:bg-purple-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200">
                    <i class="bi bi-save mr-2"></i>
                    Guardar Configuración de Visibilidad
                </button>
            </div>
        </form>
    </div>

    <!-- Configuración de notificaciones -->
    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl">
        <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
            <i class="bi bi-bell text-orange-400 mr-3"></i>
            Configuración de Notificaciones
        </h2>
        
        <form class="space-y-6">
            <div class="space-y-4">
                <div class="bg-white/5 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-white">Notificaciones por Email</h3>
                            <p class="text-white/70 text-sm">Recibe notificaciones importantes por correo electrónico</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer" checked>
                            <div class="w-11 h-6 bg-gray-600 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-orange-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-orange-600"></div>
                        </label>
                    </div>
                </div>

                <div class="bg-white/5 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-white">Notificaciones de Sistema</h3>
                            <p class="text-white/70 text-sm">Recibe notificaciones sobre actualizaciones y mantenimiento</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer" checked>
                            <div class="w-11 h-6 bg-gray-600 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-orange-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-orange-600"></div>
                        </label>
                    </div>
                </div>

                <div class="bg-white/5 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-white">Notificaciones de Seguridad</h3>
                            <p class="text-white/70 text-sm">Recibe alertas sobre cambios de seguridad en tu cuenta</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer" checked>
                            <div class="w-11 h-6 bg-gray-600 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-orange-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-orange-600"></div>
                        </label>
                    </div>
                </div>

                <div class="bg-white/5 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-white">Notificaciones de Actividad</h3>
                            <p class="text-white/70 text-sm">Recibe notificaciones sobre actividad relacionada con tu cuenta</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-600 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-orange-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-orange-600"></div>
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" 
                        class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200">
                    <i class="bi bi-save mr-2"></i>
                    Guardar Configuración de Notificaciones
                </button>
            </div>
        </form>
    </div>

    <!-- Configuración de datos -->
    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl">
        <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
            <i class="bi bi-database text-green-400 mr-3"></i>
            Gestión de Datos Personales
        </h2>
        
        <div class="space-y-6">
            <div class="bg-white/5 rounded-lg p-4">
                <h3 class="text-lg font-semibold text-white mb-2">Exportar Mis Datos</h3>
                <p class="text-white/70 text-sm mb-4">Descarga una copia de todos tus datos personales en formato JSON</p>
                <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                    <i class="bi bi-download mr-2"></i>
                    Exportar Datos
                </button>
            </div>

            <div class="bg-white/5 rounded-lg p-4">
                <h3 class="text-lg font-semibold text-white mb-2">Eliminar Mi Cuenta</h3>
                <p class="text-white/70 text-sm mb-4">Elimina permanentemente tu cuenta y todos los datos asociados</p>
                <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                    <i class="bi bi-trash mr-2"></i>
                    Eliminar Cuenta
                </button>
            </div>
        </div>
    </div>

    <!-- Información de privacidad -->
    <div class="bg-gradient-to-r from-indigo-500/20 to-purple-500/20 backdrop-blur-sm rounded-2xl p-6 shadow-xl border border-indigo-500/30">
        <h3 class="text-xl font-semibold text-white mb-4">Información sobre Privacidad</h3>
        <div class="space-y-4 text-white/70 text-sm">
            <p>• <strong>Recopilación de datos:</strong> Solo recopilamos la información necesaria para el funcionamiento del sistema</p>
            <p>• <strong>Uso de datos:</strong> Tus datos se utilizan únicamente para proporcionar servicios del sistema</p>
            <p>• <strong>Compartir datos:</strong> No compartimos tu información personal con terceros</p>
            <p>• <strong>Seguridad:</strong> Implementamos medidas de seguridad para proteger tu información</p>
            <p>• <strong>Retención:</strong> Mantenemos tus datos solo mientras sea necesario</p>
        </div>
        <div class="mt-4">
            <a href="<?= $this->url('/static/privacy') ?>" 
               class="text-indigo-400 hover:text-indigo-300 transition-colors duration-200">
                Ver Política de Privacidad Completa <i class="bi bi-arrow-right ml-1"></i>
            </a>
        </div>
    </div>
</div>
<?php $this->stop() ?>
