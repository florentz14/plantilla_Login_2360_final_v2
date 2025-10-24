<?php
/**
 * Tutoriales del Sistema
 */
?>

<?php $this->layout('layouts/main', [
    'title' => $title ?? 'Tutoriales',
    'headerTitle' => 'Tutoriales',
    'headerDescription' => 'Aprende paso a paso con nuestros tutoriales interactivos',
    'showBreadcrumb' => true
]) ?>

<?php $this->start('main_content') ?>
<div class="space-y-8">
    <!-- Filtros de tutoriales -->
    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl">
        <div class="flex flex-wrap gap-4">
            <button class="px-4 py-2 bg-blue-500/20 text-blue-300 rounded-lg hover:bg-blue-500/30 transition-colors duration-200">
                <i class="bi bi-play-circle mr-2"></i>Todos
            </button>
            <button class="px-4 py-2 bg-white/10 text-white/70 rounded-lg hover:bg-white/20 transition-colors duration-200">
                <i class="bi bi-person mr-2"></i>Usuarios
            </button>
            <button class="px-4 py-2 bg-white/10 text-white/70 rounded-lg hover:bg-white/20 transition-colors duration-200">
                <i class="bi bi-shield-check mr-2"></i>Seguridad
            </button>
            <button class="px-4 py-2 bg-white/10 text-white/70 rounded-lg hover:bg-white/20 transition-colors duration-200">
                <i class="bi bi-gear mr-2"></i>Configuración
            </button>
            <button class="px-4 py-2 bg-white/10 text-white/70 rounded-lg hover:bg-white/20 transition-colors duration-200">
                <i class="bi bi-graph-up mr-2"></i>Reportes
            </button>
        </div>
    </div>

    <!-- Tutoriales destacados -->
    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl">
        <h2 class="text-2xl font-bold text-white mb-6">Tutoriales Destacados</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Tutorial 1 -->
            <div class="bg-white/5 rounded-lg p-4 hover:bg-white/10 transition-all duration-300">
                <div class="relative mb-4">
                    <div class="w-full h-48 bg-gradient-to-br from-blue-500/20 to-purple-500/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-play-circle text-4xl text-blue-400"></i>
                    </div>
                    <div class="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded text-xs font-semibold">
                        Nuevo
                    </div>
                </div>
                <h3 class="text-lg font-semibold text-white mb-2">Primeros Pasos en el Sistema</h3>
                <p class="text-white/70 text-sm mb-4">Aprende los conceptos básicos y cómo navegar por el sistema</p>
                <div class="flex items-center justify-between">
                    <span class="text-white/50 text-sm">15 min</span>
                    <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200">
                        <i class="bi bi-play mr-1"></i>Ver
                    </button>
                </div>
            </div>

            <!-- Tutorial 2 -->
            <div class="bg-white/5 rounded-lg p-4 hover:bg-white/10 transition-all duration-300">
                <div class="relative mb-4">
                    <div class="w-full h-48 bg-gradient-to-br from-green-500/20 to-blue-500/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-play-circle text-4xl text-green-400"></i>
                    </div>
                    <div class="absolute top-2 right-2 bg-yellow-500 text-white px-2 py-1 rounded text-xs font-semibold">
                        Popular
                    </div>
                </div>
                <h3 class="text-lg font-semibold text-white mb-2">Gestión de Usuarios</h3>
                <p class="text-white/70 text-sm mb-4">Cómo crear, editar y gestionar usuarios del sistema</p>
                <div class="flex items-center justify-between">
                    <span class="text-white/50 text-sm">25 min</span>
                    <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200">
                        <i class="bi bi-play mr-1"></i>Ver
                    </button>
                </div>
            </div>

            <!-- Tutorial 3 -->
            <div class="bg-white/5 rounded-lg p-4 hover:bg-white/10 transition-all duration-300">
                <div class="relative mb-4">
                    <div class="w-full h-48 bg-gradient-to-br from-purple-500/20 to-pink-500/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-play-circle text-4xl text-purple-400"></i>
                    </div>
                </div>
                <h3 class="text-lg font-semibold text-white mb-2">Configuración de Seguridad</h3>
                <p class="text-white/70 text-sm mb-4">Aprende a configurar roles, permisos y seguridad</p>
                <div class="flex items-center justify-between">
                    <span class="text-white/50 text-sm">20 min</span>
                    <button class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200">
                        <i class="bi bi-play mr-1"></i>Ver
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tutoriales por categoría -->
    <div class="space-y-8">
        <!-- Categoría: Básicos -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl">
            <h3 class="text-xl font-bold text-white mb-6 flex items-center">
                <i class="bi bi-play-circle text-blue-400 mr-3"></i>
                Tutoriales Básicos
            </h3>
            
            <div class="space-y-4">
                <div class="bg-white/5 rounded-lg p-4 flex items-center justify-between hover:bg-white/10 transition-all duration-300">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-500/20 rounded-lg flex items-center justify-center mr-4">
                            <i class="bi bi-play text-blue-400"></i>
                        </div>
                        <div>
                            <h4 class="text-lg font-semibold text-white">Introducción al Sistema</h4>
                            <p class="text-white/70 text-sm">Conoce la interfaz y las funcionalidades principales</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-white/50 text-sm">10 min</span>
                        <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200">
                            Ver
                        </button>
                    </div>
                </div>

                <div class="bg-white/5 rounded-lg p-4 flex items-center justify-between hover:bg-white/10 transition-all duration-300">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-green-500/20 rounded-lg flex items-center justify-center mr-4">
                            <i class="bi bi-play text-green-400"></i>
                        </div>
                        <div>
                            <h4 class="text-lg font-semibold text-white">Navegación y Sidebar</h4>
                            <p class="text-white/70 text-sm">Aprende a usar el menú lateral y la navegación</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-white/50 text-sm">8 min</span>
                        <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200">
                            Ver
                        </button>
                    </div>
                </div>

                <div class="bg-white/5 rounded-lg p-4 flex items-center justify-between hover:bg-white/10 transition-all duration-300">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-purple-500/20 rounded-lg flex items-center justify-center mr-4">
                            <i class="bi bi-play text-purple-400"></i>
                        </div>
                        <div>
                            <h4 class="text-lg font-semibold text-white">Configuración de Perfil</h4>
                            <p class="text-white/70 text-sm">Personaliza tu perfil y configuración personal</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-white/50 text-sm">12 min</span>
                        <button class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200">
                            Ver
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Categoría: Avanzados -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl">
            <h3 class="text-xl font-bold text-white mb-6 flex items-center">
                <i class="bi bi-gear text-orange-400 mr-3"></i>
                Tutoriales Avanzados
            </h3>
            
            <div class="space-y-4">
                <div class="bg-white/5 rounded-lg p-4 flex items-center justify-between hover:bg-white/10 transition-all duration-300">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-orange-500/20 rounded-lg flex items-center justify-center mr-4">
                            <i class="bi bi-play text-orange-400"></i>
                        </div>
                        <div>
                            <h4 class="text-lg font-semibold text-white">Gestión Avanzada de Usuarios</h4>
                            <p class="text-white/70 text-sm">Roles, permisos y gestión masiva de usuarios</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-white/50 text-sm">30 min</span>
                        <button class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200">
                            Ver
                        </button>
                    </div>
                </div>

                <div class="bg-white/5 rounded-lg p-4 flex items-center justify-between hover:bg-white/10 transition-all duration-300">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-red-500/20 rounded-lg flex items-center justify-center mr-4">
                            <i class="bi bi-play text-red-400"></i>
                        </div>
                        <div>
                            <h4 class="text-lg font-semibold text-white">Configuración de Seguridad</h4>
                            <p class="text-white/70 text-sm">Políticas de seguridad y auditoría</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-white/50 text-sm">25 min</span>
                        <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200">
                            Ver
                        </button>
                    </div>
                </div>

                <div class="bg-white/5 rounded-lg p-4 flex items-center justify-between hover:bg-white/10 transition-all duration-300">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-indigo-500/20 rounded-lg flex items-center justify-center mr-4">
                            <i class="bi bi-play text-indigo-400"></i>
                        </div>
                        <div>
                            <h4 class="text-lg font-semibold text-white">Generación de Reportes</h4>
                            <p class="text-white/70 text-sm">Crear y personalizar reportes del sistema</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-white/50 text-sm">20 min</span>
                        <button class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200">
                            Ver
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Progreso de aprendizaje -->
    <div class="bg-gradient-to-r from-green-500/20 to-blue-500/20 backdrop-blur-sm rounded-2xl p-6 shadow-xl border border-green-500/30">
        <div class="text-center">
            <h3 class="text-xl font-semibold text-white mb-4">Tu Progreso de Aprendizaje</h3>
            <div class="max-w-md mx-auto">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-white/70">Tutoriales Completados</span>
                    <span class="text-white font-semibold">3 de 12</span>
                </div>
                <div class="w-full bg-white/20 rounded-full h-3">
                    <div class="bg-gradient-to-r from-green-400 to-blue-400 h-3 rounded-full" style="width: 25%"></div>
                </div>
                <p class="text-white/70 text-sm mt-2">¡Sigue así! Completa más tutoriales para dominar el sistema</p>
            </div>
        </div>
    </div>

    <!-- Solicitar tutorial -->
    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl">
        <div class="text-center">
            <h3 class="text-xl font-semibold text-white mb-2">¿No encuentras el tutorial que necesitas?</h3>
            <p class="text-white/70 mb-4">Sugiérenos qué tutorial te gustaría ver</p>
            <a href="<?= $this->url('/help/support') ?>" 
               class="inline-flex items-center bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200">
                <i class="bi bi-lightbulb mr-2"></i>
                Sugerir Tutorial
            </a>
        </div>
    </div>
</div>
<?php $this->stop() ?>
