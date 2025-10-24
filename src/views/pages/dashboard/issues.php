<?php
/**
 * Dashboard Issues
 * Vista de dashboard para gestión de issues
 */

$user = $user ?? null;
$userName = ($user['nombre'] ?? '') . ' ' . ($user['apellido'] ?? '') ?: 'Usuario';

// Configurar variables para el layout
$title = 'Dashboard de Issues - Sistema';

// Configurar breadcrumb
$breadcrumbs = [
    ['title' => 'Dashboard', 'url' => '/dashboard', 'active' => false],
    ['title' => 'Issues', 'url' => '/dashboard/issues', 'active' => true]
];

// Configurar breadcrumb para el layout
$icon = 'bi bi-exclamation-triangle-fill';
$description = 'Monitoreo y gestión de issues del sistema';

// Estadísticas de issues
$stats = [
    [
        'icon' => 'bi bi-exclamation-circle',
        'value' => '23',
        'label' => 'Issues Abiertas',
        'change' => -5
    ],
    [
        'icon' => 'bi bi-arrow-repeat',
        'value' => '12',
        'label' => 'En Progreso',
        'change' => 3
    ],
    [
        'icon' => 'bi bi-check-circle',
        'value' => '156',
        'label' => 'Resueltas',
        'change' => 8
    ]
];

// Acciones del dashboard de issues
$actions = [
    [
        'title' => 'Nueva Issue',
        'url' => '/issues/create',
        'icon' => 'bi bi-plus-lg',
        'primary' => true
    ],
    [
        'title' => 'Exportar Reporte',
        'url' => '/dashboard/issues/export',
        'icon' => 'bi bi-download',
        'primary' => false
    ]
];
?>

<?php $this->layout('layouts/main', [
    'title' => $title
]); ?>

<?php $this->start('main_content') ?>

    <!-- Breadcrumb Bar -->
    <div class="bg-white/95 backdrop-blur-sm border border-gray-200 rounded-lg shadow-sm p-4 mb-6">
        <div class="flex items-center text-sm">
            <?= breadcrumb_bar([
                ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                ['text' => 'Issues', 'url' => null]
            ]) ?>
        </div>
    </div>

    <!-- Mensaje Informativo -->
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-lg p-4 sm:p-6 mb-6 sm:mb-8">
        <div class="flex flex-col sm:flex-row items-start">
            <div class="flex-shrink-0 mb-3 sm:mb-0">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-exclamation-triangle-fill text-blue-600"></i>
                </div>
            </div>
            <div class="sm:ml-4 flex-1">
                <h3 class="text-base sm:text-lg font-semibold text-blue-900 mb-2">Dashboard de Gestión de Issues</h3>
                <p class="text-sm sm:text-base text-blue-700 mb-3">
                    Monitorea y gestiona issues del sistema. Visualiza estadísticas de problemas, estados, 
                    prioridades y tiempos de resolución. Los datos se actualizan automáticamente.
                </p>
                <div class="flex flex-col sm:flex-row sm:items-center text-xs sm:text-sm text-blue-600 space-y-1 sm:space-y-0 sm:space-x-4">
                    <div class="flex items-center">
                        <i class="bi bi-clock mr-2"></i>
                        <span>Última actualización: <span id="last-update"><?= date('H:i:s') ?></span></span>
                    </div>
                    <div class="flex items-center">
                        <i class="bi bi-exclamation-circle mr-2"></i>
                        <span>Total issues: 23</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Issues Metrics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6 sm:mb-8">
        <!-- Issues Críticas -->
        <div class="bg-white rounded-lg shadow-sm p-4 sm:p-6 border-l-4 border-red-500 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-red-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-exclamation-triangle text-lg sm:text-xl text-red-600"></i>
                    </div>
                </div>
                <div class="ml-3 sm:ml-4 min-w-0 flex-1">
                    <h3 class="text-sm sm:text-lg font-semibold text-gray-900 truncate">Críticas</h3>
                    <p class="text-xl sm:text-2xl font-bold text-red-600">3</p>
                    <p class="text-xs sm:text-sm text-gray-500 truncate">Requieren atención</p>
                </div>
            </div>
        </div>

        <!-- Issues Altas -->
        <div class="bg-white rounded-lg shadow-sm p-4 sm:p-6 border-l-4 border-orange-500 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-exclamation-circle text-lg sm:text-xl text-orange-600"></i>
                    </div>
                </div>
                <div class="ml-3 sm:ml-4 min-w-0 flex-1">
                    <h3 class="text-sm sm:text-lg font-semibold text-gray-900 truncate">Alta Prioridad</h3>
                    <p class="text-xl sm:text-2xl font-bold text-orange-600">7</p>
                    <p class="text-xs sm:text-sm text-gray-500 truncate">Urgentes</p>
                </div>
            </div>
        </div>

        <!-- Issues Medias -->
        <div class="bg-white rounded-lg shadow-sm p-4 sm:p-6 border-l-4 border-yellow-500 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-exclamation text-lg sm:text-xl text-yellow-600"></i>
                    </div>
                </div>
                <div class="ml-3 sm:ml-4 min-w-0 flex-1">
                    <h3 class="text-sm sm:text-lg font-semibold text-gray-900 truncate">Media Prioridad</h3>
                    <p class="text-xl sm:text-2xl font-bold text-yellow-600">13</p>
                    <p class="text-xs sm:text-sm text-gray-500 truncate">Regulares</p>
                </div>
            </div>
        </div>

        <!-- Issues Resueltas -->
        <div class="bg-white rounded-lg shadow-sm p-4 sm:p-6 border-l-4 border-green-500 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-check-circle text-lg sm:text-xl text-green-600"></i>
                    </div>
                </div>
                <div class="ml-3 sm:ml-4 min-w-0 flex-1">
                    <h3 class="text-sm sm:text-lg font-semibold text-gray-900 truncate">Resueltas</h3>
                    <p class="text-xl sm:text-2xl font-bold text-green-600">156</p>
                    <p class="text-xs sm:text-sm text-gray-500 truncate">Este mes</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección de Issues Recientes y Estadísticas -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Issues Recientes -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                <i class="bi bi-clock-history text-blue-600 mr-2"></i>
                Issues Recientes
            </h2>
            <div class="space-y-4">
                <div class="flex items-center space-x-3 p-3 bg-red-50 rounded-lg border-l-4 border-red-500">
                    <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-exclamation-triangle text-red-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Error en sistema de pagos</p>
                        <p class="text-xs text-gray-500">Crítica - Hace 2 horas</p>
                    </div>
                    <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded-full">Crítica</span>
                </div>
                <div class="flex items-center space-x-3 p-3 bg-orange-50 rounded-lg border-l-4 border-orange-500">
                    <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-exclamation-circle text-orange-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Problema con reportes</p>
                        <p class="text-xs text-gray-500">Alta - Hace 4 horas</p>
                    </div>
                    <span class="text-xs bg-orange-100 text-orange-800 px-2 py-1 rounded-full">Alta</span>
                </div>
                <div class="flex items-center space-x-3 p-3 bg-yellow-50 rounded-lg border-l-4 border-yellow-500">
                    <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-exclamation text-yellow-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Actualización de perfil</p>
                        <p class="text-xs text-gray-500">Media - Hace 6 horas</p>
                    </div>
                    <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full">Media</span>
                </div>
                <div class="flex items-center space-x-3 p-3 bg-blue-50 rounded-lg border-l-4 border-blue-500">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-arrow-repeat text-blue-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Mejora en interfaz</p>
                        <p class="text-xs text-gray-500">En progreso - Ayer</p>
                    </div>
                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">Progreso</span>
                </div>
            </div>
        </div>

        <!-- Estadísticas de Resolución -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                <i class="bi bi-bar-chart text-green-600 mr-2"></i>
                Estadísticas de Resolución
            </h2>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Tiempo Promedio de Resolución</span>
                    <span class="font-semibold text-blue-600">2.3 días</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Issues Resueltas Hoy</span>
                    <span class="font-semibold text-green-600">8</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Issues Asignadas</span>
                    <span class="font-semibold text-purple-600">12</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Satisfacción del Usuario</span>
                    <span class="font-semibold text-yellow-600">4.2/5</span>
                </div>
            </div>
        </div>
    </div>


    <!-- Resumen de Issues por Categoría -->
    <div class="bg-white rounded-lg shadow-sm p-4 sm:p-6">
        <h2 class="text-lg sm:text-xl font-semibold text-gray-900 mb-4 sm:mb-6 flex items-center">
            <i class="bi bi-list-ul text-purple-600 mr-2"></i>
            Resumen por Categoría
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
            <div class="text-center">
                <div class="w-12 h-12 sm:w-16 sm:h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-2 sm:mb-3">
                    <i class="bi bi-bug text-lg sm:text-2xl text-red-600"></i>
                </div>
                <h3 class="text-sm sm:text-lg font-semibold text-gray-900">8</h3>
                <p class="text-xs sm:text-sm text-gray-500">Bugs</p>
                <p class="text-xs text-red-600 mt-1">34% del total</p>
            </div>
            <div class="text-center">
                <div class="w-12 h-12 sm:w-16 sm:h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-2 sm:mb-3">
                    <i class="bi bi-lightbulb text-lg sm:text-2xl text-blue-600"></i>
                </div>
                <h3 class="text-sm sm:text-lg font-semibold text-gray-900">12</h3>
                <p class="text-xs sm:text-sm text-gray-500">Mejoras</p>
                <p class="text-xs text-blue-600 mt-1">52% del total</p>
            </div>
            <div class="text-center">
                <div class="w-12 h-12 sm:w-16 sm:h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-2 sm:mb-3">
                    <i class="bi bi-question-circle text-lg sm:text-2xl text-green-600"></i>
                </div>
                <h3 class="text-sm sm:text-lg font-semibold text-gray-900">3</h3>
                <p class="text-xs sm:text-sm text-gray-500">Consultas</p>
                <p class="text-xs text-green-600 mt-1">13% del total</p>
            </div>
            <div class="text-center">
                <div class="w-12 h-12 sm:w-16 sm:h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-2 sm:mb-3">
                    <i class="bi bi-gear text-lg sm:text-2xl text-purple-600"></i>
                </div>
                <h3 class="text-sm sm:text-lg font-semibold text-gray-900">0</h3>
                <p class="text-xs sm:text-sm text-gray-500">Tareas</p>
                <p class="text-xs text-purple-600 mt-1">0% del total</p>
            </div>
        </div>
    </div>
</div>

<?php $this->stop() ?>

