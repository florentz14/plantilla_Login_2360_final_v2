<?php
/**
 * Vista de Dashboard de Issues
 * Muestra un dashboard centralizado con acceso rápido a todas las secciones de issues
 * Incluye estadísticas, issues recientes y navegación por categorías
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Gestión de Issues',
    'active' => 'issues'
]); ?>

<?php $this->start('main_content'); ?>
<div class="min-h-screen" x-data="issuesManager()">
    
    <!-- Header Optimizado con Breadcrumb -->
    <div class="mb-8 relative overflow-hidden">
        <div class="bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 rounded-2xl shadow-2xl p-8">
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="issues-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                            <circle cx="20" cy="20" r="2" fill="white"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#issues-pattern)"/>
                </svg>
            </div>
            
            <div class="relative z-10">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6 mb-6">
                    <div class="flex items-start space-x-4 flex-1">
                        <div class="hidden md:block p-4 bg-white/10 backdrop-blur-sm rounded-2xl">
                            <i class="bi bi-bug text-4xl text-white"></i>
                        </div>
                        
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">
                                    Gestión de Issues
                                </h1>
                                <span class="hidden md:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm">
                                    <i class="bi bi-database mr-1"></i>
                                    <?= $stats['total'] ?? 0 ?> issues
                                </span>
                            </div>
                            <p class="text-blue-100 text-base md:text-lg">
                                Centro de control para gestionar todos los issues del sistema
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex flex-row gap-3 md:self-start" x-data="{modalIsOpen: false}">
                        <button x-on:click="modalIsOpen = true" 
                                class="inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-gray-50 text-blue-600 rounded-xl font-semibold transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105 transform">
                            <i class="bi bi-plus-circle-fill mr-2 text-lg"></i>
                            Nuevo Issue
                        </button>
                        
                        <!-- Modal -->
                        <div x-cloak x-show="modalIsOpen" x-transition.opacity.duration.200ms x-trap.inert.noscroll="modalIsOpen" x-on:keydown.esc.window="modalIsOpen = false" x-on:click.self="modalIsOpen = false" class="fixed inset-0 z-30 flex items-end justify-center bg-black/20 p-4 pb-8 backdrop-blur-lg sm:items-center lg:p-8" role="dialog" aria-modal="true" aria-labelledby="issueModalTitle">
                            <!-- Modal Dialog -->
                            <div x-show="modalIsOpen" x-transition:enter="transition ease-out duration-200 delay-100 motion-reduce:transition-opacity" x-transition:enter-start="scale-0" x-transition:enter-end="scale-100" class="flex max-w-4xl flex-col gap-4 overflow-hidden rounded-2xl border border-gray-200 bg-white text-gray-900 shadow-2xl">
                                <!-- Dialog Header -->
                                <div class="flex items-center justify-between border-b border-gray-200 bg-gray-50/60 p-6">
                                    <h3 id="issueModalTitle" class="font-semibold tracking-wide text-gray-900 text-xl">Crear Nuevo Issue</h3>
                                    <button x-on:click="modalIsOpen = false" aria-label="close modal" class="p-2 hover:bg-gray-200 rounded-lg transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" stroke="currentColor" fill="none" stroke-width="1.4" class="w-5 h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </div>
                                <!-- Dialog Body -->
                                <div class="px-6 py-6"> 
                                    <p class="text-gray-600 mb-6">Selecciona el tipo de issue que deseas crear:</p>
                                    <div class="grid grid-cols-2 gap-4">
                                        <button x-on:click="createIssueType('incident'); modalIsOpen = false" class="p-4 border border-red-200 rounded-xl hover:bg-red-50 text-left transition-all duration-200 hover:shadow-md">
                                            <i class="bi bi-exclamation-triangle text-red-600 text-2xl mb-3"></i>
                                            <div class="font-semibold text-gray-900 mb-1">Incidente</div>
                                            <div class="text-sm text-gray-500">Problema crítico del sistema</div>
                                        </button>
                                        <button x-on:click="createIssueType('task'); modalIsOpen = false" class="p-4 border border-orange-200 rounded-xl hover:bg-orange-50 text-left transition-all duration-200 hover:shadow-md">
                                            <i class="bi bi-list-task text-orange-600 text-2xl mb-3"></i>
                                            <div class="font-semibold text-gray-900 mb-1">Tarea</div>
                                            <div class="text-sm text-gray-500">Trabajo específico a realizar</div>
                                        </button>
                                        <button x-on:click="createIssueType('iteration'); modalIsOpen = false" class="p-4 border border-green-200 rounded-xl hover:bg-green-50 text-left transition-all duration-200 hover:shadow-md">
                                            <i class="bi bi-arrow-repeat text-green-600 text-2xl mb-3"></i>
                                            <div class="font-semibold text-gray-900 mb-1">Iteración</div>
                                            <div class="text-sm text-gray-500">Sprint o iteración</div>
                                        </button>
                                        <button x-on:click="createIssueType('test-case'); modalIsOpen = false" class="p-4 border border-purple-200 rounded-xl hover:bg-purple-50 text-left transition-all duration-200 hover:shadow-md">
                                            <i class="bi bi-clipboard-check text-purple-600 text-2xl mb-3"></i>
                                            <div class="font-semibold text-gray-900 mb-1">Test Case</div>
                                            <div class="text-sm text-gray-500">Caso de prueba</div>
                                        </button>
                                        <button x-on:click="createIssueType('project'); modalIsOpen = false" class="p-4 border border-indigo-200 rounded-xl hover:bg-indigo-50 text-left transition-all duration-200 hover:shadow-md">
                                            <i class="bi bi-folder text-indigo-600 text-2xl mb-3"></i>
                                            <div class="font-semibold text-gray-900 mb-1">Proyecto</div>
                                            <div class="text-sm text-gray-500">Gestión de proyecto</div>
                                        </button>
                                    </div>
                                </div>
                                <!-- Dialog Footer -->
                                <div class="flex flex-col-reverse justify-between gap-2 border-t border-gray-200 bg-gray-50/60 p-6 sm:flex-row sm:items-center md:justify-end">
                                    <button x-on:click="modalIsOpen = false" type="button" class="whitespace-nowrap rounded-lg px-4 py-2 text-center text-sm font-medium tracking-wide text-gray-600 transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500 active:opacity-100 active:outline-offset-0">Cancelar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center text-sm text-blue-200">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Issues', 'url' => null]
                    ]) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Issues Statistics Section - Diseño Creativo -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="relative overflow-hidden bg-gradient-to-br from-blue-50 via-blue-100 to-indigo-100 rounded-2xl shadow-sm border border-blue-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-400/20 to-indigo-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-bug text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-blue-800">Total Issues</p>
                                <p class="text-3xl font-bold text-blue-900"><?= $stats['total'] ?? 0 ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-blue-800 font-medium">Todos los issues</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="relative overflow-hidden bg-gradient-to-br from-red-50 via-rose-100 to-pink-100 rounded-2xl shadow-sm border border-red-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-red-400/20 to-rose-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-rose-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-exclamation-triangle-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-red-800">Críticos</p>
                                <p class="text-3xl font-bold text-red-900"><?= $stats['critical'] ?? 0 ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-red-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-red-800 font-medium">Requieren atención inmediata</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="relative overflow-hidden bg-gradient-to-br from-green-50 via-emerald-100 to-teal-100 rounded-2xl shadow-sm border border-green-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-400/20 to-emerald-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-check-circle-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-green-800">Resueltos</p>
                                <p class="text-3xl font-bold text-green-900"><?= $stats['resolved'] ?? 0 ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-green-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-green-800 font-medium">Issues completados</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="relative overflow-hidden bg-gradient-to-br from-orange-50 via-amber-100 to-yellow-100 rounded-2xl shadow-sm border border-orange-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-orange-400/20 to-amber-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-amber-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-clock-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-orange-800">En Progreso</p>
                                <p class="text-3xl font-bold text-orange-900"><?= $stats['in_progress'] ?? 0 ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-orange-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-orange-800 font-medium">Actualmente trabajando</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Access Cards Section -->
    <div class="mb-10">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-blue-600 flex items-center">
                <i class="bi bi-lightning-fill text-blue-600 mr-3"></i>
                Acceso Rápido
            </h2>
            <div class="text-sm text-blue-400">
                Navega directamente a las secciones de issues
            </div>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
            <!-- Incidentes -->
            <a href="<?= url('/issues/incidents') ?>" class="group relative overflow-hidden bg-gradient-to-br from-red-50 via-red-100 to-pink-100 rounded-2xl shadow-lg hover:shadow-2xl border border-red-200/50 backdrop-blur-sm transition-all duration-300 transform hover:-translate-y-1">
                <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br from-red-400/20 to-pink-400/20 rounded-full -translate-y-10 translate-x-10"></div>
                <div class="relative p-4">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center mb-3 shadow-lg group-hover:from-red-600 group-hover:to-red-700 transition-all duration-300">
                            <i class="bi bi-exclamation-triangle-fill text-white text-lg"></i>
                        </div>
                        <h3 class="font-bold text-red-800 text-base mb-1">Incidentes</h3>
                        <p class="text-xs text-red-600 font-medium"><?= $stats['incidents'] ?? 0 ?> activos</p>
                        <div class="flex items-center space-x-1 mt-2">
                            <div class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></div>
                            <span class="text-xs text-red-700 font-medium">Críticos</span>
                        </div>
                    </div>
                </div>
            </a>

            <!-- Iteraciones -->
            <a href="<?= url('/issues/iterations') ?>" class="group relative overflow-hidden bg-gradient-to-br from-green-50 via-emerald-100 to-teal-100 rounded-2xl shadow-lg hover:shadow-2xl border border-green-200/50 backdrop-blur-sm transition-all duration-300 transform hover:-translate-y-1">
                <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br from-green-400/20 to-emerald-400/20 rounded-full -translate-y-10 translate-x-10"></div>
                <div class="relative p-4">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center mb-3 shadow-lg group-hover:from-green-600 group-hover:to-emerald-700 transition-all duration-300">
                            <i class="bi bi-arrow-repeat text-white text-lg"></i>
                        </div>
                        <h3 class="font-bold text-green-800 text-base mb-1">Iteraciones</h3>
                        <p class="text-xs text-green-600 font-medium">Sprints activos</p>
                        <div class="flex items-center space-x-1 mt-2">
                            <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                            <span class="text-xs text-green-700 font-medium">En progreso</span>
                        </div>
                    </div>
                </div>
            </a>

            <!-- Test Cases -->
            <a href="<?= url('/issues/test-cases') ?>" class="group relative overflow-hidden bg-gradient-to-br from-purple-50 via-violet-100 to-fuchsia-100 rounded-2xl shadow-lg hover:shadow-2xl border border-purple-200/50 backdrop-blur-sm transition-all duration-300 transform hover:-translate-y-1">
                <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br from-purple-400/20 to-violet-400/20 rounded-full -translate-y-10 translate-x-10"></div>
                <div class="relative p-4">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-violet-600 rounded-xl flex items-center justify-center mb-3 shadow-lg group-hover:from-purple-600 group-hover:to-violet-700 transition-all duration-300">
                            <i class="bi bi-clipboard-check text-white text-lg"></i>
                        </div>
                        <h3 class="font-bold text-purple-800 text-base mb-1">Test Cases</h3>
                        <p class="text-xs text-purple-600 font-medium">Casos de prueba</p>
                        <div class="flex items-center space-x-1 mt-2">
                            <div class="w-2 h-2 bg-purple-500 rounded-full animate-pulse"></div>
                            <span class="text-xs text-purple-700 font-medium">QA Testing</span>
                        </div>
                    </div>
                </div>
            </a>


            <!-- Tareas -->
            <a href="<?= url('/tasks') ?>" class="group relative overflow-hidden bg-gradient-to-br from-orange-50 via-amber-100 to-yellow-100 rounded-2xl shadow-lg hover:shadow-2xl border border-orange-200/50 backdrop-blur-sm transition-all duration-300 transform hover:-translate-y-1">
                <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br from-orange-400/20 to-amber-400/20 rounded-full -translate-y-10 translate-x-10"></div>
                <div class="relative p-4">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-amber-600 rounded-xl flex items-center justify-center mb-3 shadow-lg group-hover:from-orange-600 group-hover:to-amber-700 transition-all duration-300">
                            <i class="bi bi-list-task text-white text-lg"></i>
                        </div>
                        <h3 class="font-bold text-orange-800 text-base mb-1">Tareas</h3>
                        <p class="text-xs text-orange-600 font-medium"><?= $stats['tasks'] ?? 0 ?> pendientes</p>
                        <div class="flex items-center space-x-1 mt-2">
                            <div class="w-2 h-2 bg-orange-500 rounded-full animate-pulse"></div>
                            <span class="text-xs text-orange-700 font-medium">Por hacer</span>
                        </div>
                    </div>
                </div>
            </a>

            <!-- Proyectos -->
            <a href="<?= url('/projects') ?>" class="group relative overflow-hidden bg-gradient-to-br from-indigo-50 via-blue-100 to-cyan-100 rounded-2xl shadow-lg hover:shadow-2xl border border-indigo-200/50 backdrop-blur-sm transition-all duration-300 transform hover:-translate-y-1">
                <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br from-indigo-400/20 to-blue-400/20 rounded-full -translate-y-10 translate-x-10"></div>
                <div class="relative p-4">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-blue-600 rounded-xl flex items-center justify-center mb-3 shadow-lg group-hover:from-indigo-600 group-hover:to-blue-700 transition-all duration-300">
                            <i class="bi bi-folder text-white text-lg"></i>
                        </div>
                        <h3 class="font-bold text-indigo-800 text-base mb-1">Proyectos</h3>
                        <p class="text-xs text-indigo-600 font-medium">Gestión de proyectos</p>
                        <div class="flex items-center space-x-1 mt-2">
                            <div class="w-2 h-2 bg-indigo-500 rounded-full animate-pulse"></div>
                            <span class="text-xs text-indigo-700 font-medium">Activos</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Recent Issues Section -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Issues Recientes</h3>
                    <p class="text-sm text-gray-500">Últimos issues reportados en el sistema</p>
                </div>
                <div class="flex items-center space-x-2">
                    <button onclick="refreshIssues()" class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <i class="bi bi-arrow-clockwise mr-2"></i>
                        Actualizar
                    </button>
                    <a href="<?= url('/issues/all') ?>" class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <i class="bi bi-list-ul mr-2"></i>
                        Ver Todos
                    </a>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <?php if (!empty($recentIssues)): ?>
                <div class="space-y-4">
                    <?php foreach ($recentIssues as $issue): ?>
                        <div class="bg-gradient-to-r from-<?= $controller->getPriorityColor($issue['priority']) ?>-50 to-<?= $controller->getPriorityColor($issue['priority']) ?>-100 rounded-xl p-4 border-l-4 border-<?= $controller->getPriorityColor($issue['priority']) ?>-500 hover:shadow-md transition-all duration-200">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-2">
                                        <span class="px-3 py-1 bg-<?= $controller->getPriorityColor($issue['priority']) ?>-100 text-<?= $controller->getPriorityColor($issue['priority']) ?>-700 rounded-full text-xs font-bold uppercase">
                                            <?= $issue['priority'] ?>
                                        </span>
                                        <span class="text-gray-500 text-sm font-mono">#<?= $issue['id'] ?></span>
                                        <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded text-xs">
                                            <?= $issue['category'] ?>
                                        </span>
                                    </div>
                                    <h4 class="font-semibold text-gray-900 mb-1"><?= e($issue['title']) ?></h4>
                                    <p class="text-sm text-gray-600">
                                        Reportado hace <?= $issue['created_at'] ?> por <?= e($issue['reporter']) ?>
                                    </p>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span class="px-2 py-1 bg-<?= $controller->getStatusColor($issue['status']) ?>-100 text-<?= $controller->getStatusColor($issue['status']) ?>-700 rounded text-xs font-medium">
                                        <?= ucfirst($issue['status']) ?>
                                    </span>
                                    <button onclick="viewIssue('<?= $issue['id'] ?>')" class="px-4 py-2 bg-blue-600 text-white border border-blue-600 rounded-lg text-sm font-medium hover:bg-blue-700 hover:border-blue-700 transition-colors">
                                        Ver Detalles
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-12">
                    <i class="bi bi-inbox text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No hay issues recientes</h3>
                    <p class="text-gray-500 mb-6">No se han reportado issues en el sistema recientemente.</p>
                    <button x-data="{modalIsOpen: false}" x-on:click="modalIsOpen = true" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="bi bi-plus-circle mr-2"></i>
                        Crear Primer Issue
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>

    </div>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts') ?>
<script>
function issuesManager() {
    return {
        // Datos del dashboard
        stats: <?= json_encode($stats ?? []) ?>,
        recentIssues: <?= json_encode($recentIssues ?? []) ?>,
        categoryStats: <?= json_encode($categoryStats ?? []) ?>,
        
        // Funciones de utilidad
        getPriorityColor(priority) {
            const colors = {
                'critical': 'red',
                'high': 'orange', 
                'medium': 'yellow',
                'low': 'green'
            };
            return colors[priority] || 'gray';
        },
        
        getStatusColor(status) {
            const colors = {
                'open': 'red',
                'in_progress': 'blue',
                'pending': 'yellow',
                'resolved': 'green',
                'approved': 'green'
            };
            return colors[status] || 'gray';
        }
    }
}

// Funciones globales para el dashboard

function createIssueType(type) {
    console.log('🆕 Creando nuevo issue de tipo:', type);
    
    const urls = {
        'incident': '/issues/incidents/create',
        'task': '/tasks/create',
        'iteration': '/issues/iterations/create',
        'test-case': '/issues/test-cases/create',
        'project': '/projects/create'
    };
    
    const url = urls[type];
    if (url) {
        console.log(`🚀 Redirigiendo a: ${url}`);
        window.location.href = url;
    } else {
        console.error('❌ Tipo de issue no válido:', type);
        // Mostrar notificación de error
        if (typeof Swal !== 'undefined') {
            Swal.fire('Error', 'Tipo de issue no válido', 'error');
        } else {
            alert('Error: Tipo de issue no válido');
        }
    }
}

function viewIssue(issueId) {
    console.log(`👁️ Viendo issue: ${issueId}`);
    // Redirigir a la vista de detalles del issue
    window.location.href = `/issues/${issueId}`;
}

function refreshIssues() {
    console.log('🔄 Actualizando issues...');
    
    // Mostrar loading
    Swal.fire({
        title: 'Actualizando...',
        text: 'Cargando issues recientes',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Simular actualización (en una implementación real, harías una petición AJAX)
    setTimeout(() => {
        Swal.close();
        location.reload();
    }, 1500);
}


// Exponer funciones globalmente
window.viewIssue = viewIssue;
window.refreshIssues = refreshIssues;
window.createIssueType = createIssueType;

console.log('✅ Dashboard de Issues inicializado correctamente');
</script>
<?php $this->stop() ?>