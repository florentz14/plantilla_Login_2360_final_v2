<?php
/**
 * Dashboard Blog
 * Vista de dashboard para gestión del blog
 */

$user = $user ?? null;
$userName = ($user['nombre'] ?? '') . ' ' . ($user['apellido'] ?? '') ?: 'Usuario';

// Configurar variables para el layout
$title = 'Dashboard de Blog - Sistema';

// Configurar breadcrumb
$breadcrumbs = [
    ['title' => 'Dashboard', 'url' => '/dashboard', 'active' => false],
    ['title' => 'Blog', 'url' => '/dashboard/blog', 'active' => true]
];

// Configurar breadcrumb para el layout
$icon = 'bi bi-journal-text';
$description = 'Estadísticas y gestión del contenido del blog';

// Estadísticas del blog
$stats = [
    [
        'icon' => 'bi bi-journal-text',
        'value' => '45',
        'label' => 'Posts Publicados',
        'change' => 3
    ],
    [
        'icon' => 'bi bi-eye',
        'value' => '12,847',
        'label' => 'Vistas Totales',
        'change' => 156
    ],
    [
        'icon' => 'bi bi-chat-heart',
        'value' => '324',
        'label' => 'Comentarios',
        'change' => 12
    ]
];

// Acciones del dashboard de blog
$actions = [
    [
        'title' => 'Nuevo Post',
        'url' => '/blog/create',
        'icon' => 'bi bi-plus-lg',
        'primary' => true
    ],
    [
        'title' => 'Exportar Analytics',
        'url' => '/dashboard/blog/export',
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
                ['text' => 'Blog', 'url' => null]
            ]) ?>
        </div>
    </div>

    <!-- Mensaje Informativo -->
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-lg p-4 sm:p-6 mb-6 sm:mb-8">
        <div class="flex flex-col sm:flex-row items-start">
            <div class="flex-shrink-0 mb-3 sm:mb-0">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-journal-text text-blue-600"></i>
                </div>
            </div>
            <div class="sm:ml-4 flex-1">
                <h3 class="text-base sm:text-lg font-semibold text-blue-900 mb-2">Dashboard de Gestión de Blog</h3>
                <p class="text-sm sm:text-base text-blue-700 mb-3">
                    Gestiona y monitorea el contenido del blog. Visualiza estadísticas de posts, vistas, comentarios 
                    y métricas de engagement. Los datos se actualizan automáticamente.
                </p>
                <div class="flex flex-col sm:flex-row sm:items-center text-xs sm:text-sm text-blue-600 space-y-1 sm:space-y-0 sm:space-x-4">
                    <div class="flex items-center">
                        <i class="bi bi-clock mr-2"></i>
                        <span>Última actualización: <span id="last-update"><?= date('H:i:s') ?></span></span>
                    </div>
                    <div class="flex items-center">
                        <i class="bi bi-journal-text mr-2"></i>
                        <span>Total posts: 45</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Blog Metrics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6 sm:mb-8">
        <!-- Posts Publicados -->
        <div class="bg-white rounded-lg shadow-sm p-4 sm:p-6 border-l-4 border-blue-500 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-journal-text text-lg sm:text-xl text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-3 sm:ml-4">
                    <h3 class="text-sm sm:text-lg font-semibold text-gray-900">Posts</h3>
                    <p class="text-xl sm:text-2xl font-bold text-blue-600">45</p>
                    <p class="text-xs sm:text-sm text-gray-500">+3 este mes</p>
                </div>
            </div>
        </div>

        <!-- Vistas Totales -->
        <div class="bg-white rounded-lg shadow-sm p-4 sm:p-6 border-l-4 border-green-500 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-eye text-lg sm:text-xl text-green-600"></i>
                    </div>
                </div>
                <div class="ml-3 sm:ml-4">
                    <h3 class="text-sm sm:text-lg font-semibold text-gray-900">Vistas</h3>
                    <p class="text-xl sm:text-2xl font-bold text-green-600">12.8K</p>
                    <p class="text-xs sm:text-sm text-gray-500">+156 hoy</p>
                </div>
            </div>
        </div>

        <!-- Comentarios -->
        <div class="bg-white rounded-lg shadow-sm p-4 sm:p-6 border-l-4 border-purple-500 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-chat-heart text-lg sm:text-xl text-purple-600"></i>
                    </div>
                </div>
                <div class="ml-3 sm:ml-4">
                    <h3 class="text-sm sm:text-lg font-semibold text-gray-900">Comentarios</h3>
                    <p class="text-xl sm:text-2xl font-bold text-purple-600">324</p>
                    <p class="text-xs sm:text-sm text-gray-500">+12 nuevos</p>
                </div>
            </div>
        </div>

        <!-- Engagement -->
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-yellow-500 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-heart text-xl text-yellow-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Engagement</h3>
                    <p class="text-2xl font-bold text-yellow-600">4.2%</p>
                    <p class="text-sm text-gray-500">Tasa de interacción</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección de Posts Recientes y Estadísticas -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Posts Recientes -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                <i class="bi bi-clock-history text-blue-600 mr-2"></i>
                Posts Recientes
            </h2>
            <div class="space-y-4">
                <div class="flex items-center space-x-3 p-3 bg-blue-50 rounded-lg border-l-4 border-blue-500">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-journal-text text-blue-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Guía completa de TailwindCSS</p>
                        <p class="text-xs text-gray-500">Publicado hace 2 horas</p>
                    </div>
                    <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">Publicado</span>
                </div>
                <div class="flex items-center space-x-3 p-3 bg-yellow-50 rounded-lg border-l-4 border-yellow-500">
                    <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-clock text-yellow-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Mejores prácticas en PHP</p>
                        <p class="text-xs text-gray-500">Borrador - Hace 4 horas</p>
                    </div>
                    <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full">Borrador</span>
                </div>
                <div class="flex items-center space-x-3 p-3 bg-green-50 rounded-lg border-l-4 border-green-500">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-check-circle text-green-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Introducción a Alpine.js</p>
                        <p class="text-xs text-gray-500">Publicado ayer</p>
                    </div>
                    <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">Publicado</span>
                </div>
                <div class="flex items-center space-x-3 p-3 bg-purple-50 rounded-lg border-l-4 border-purple-500">
                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-eye text-purple-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Diseño responsive moderno</p>
                        <p class="text-xs text-gray-500">Programado para mañana</p>
                    </div>
                    <span class="text-xs bg-purple-100 text-purple-800 px-2 py-1 rounded-full">Programado</span>
                </div>
            </div>
        </div>

        <!-- Estadísticas de Rendimiento -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                <i class="bi bi-graph-up text-green-600 mr-2"></i>
                Rendimiento del Blog
            </h2>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Posts Más Vistos</span>
                    <span class="font-semibold text-blue-600">1,247 vistas</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Tiempo Promedio de Lectura</span>
                    <span class="font-semibold text-green-600">4.2 min</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Tasa de Rebote</span>
                    <span class="font-semibold text-yellow-600">23%</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Compartidos en Redes</span>
                    <span class="font-semibold text-purple-600">89</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Posts y Categorías -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Top Posts -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                <i class="bi bi-trophy text-yellow-600 mr-2"></i>
                Posts Más Populares
            </h2>
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <span class="w-6 h-6 bg-yellow-500 text-white text-xs rounded-full flex items-center justify-center">1</span>
                        <span class="text-sm font-medium text-gray-900">Guía de TailwindCSS</span>
                    </div>
                    <span class="text-sm text-gray-500">1,247 vistas</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <span class="w-6 h-6 bg-gray-400 text-white text-xs rounded-full flex items-center justify-center">2</span>
                        <span class="text-sm font-medium text-gray-900">Alpine.js Tutorial</span>
                    </div>
                    <span class="text-sm text-gray-500">987 vistas</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <span class="w-6 h-6 bg-orange-400 text-white text-xs rounded-full flex items-center justify-center">3</span>
                        <span class="text-sm font-medium text-gray-900">PHP Best Practices</span>
                    </div>
                    <span class="text-sm text-gray-500">743 vistas</span>
                </div>
            </div>
        </div>

        <!-- Categorías -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                <i class="bi bi-tags text-purple-600 mr-2"></i>
                Categorías del Blog
            </h2>
            <div class="grid grid-cols-2 gap-4">
                <div class="text-center p-4 bg-blue-50 rounded-lg">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-2">
                        <i class="bi bi-code-slash text-blue-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">12</h3>
                    <p class="text-sm text-gray-500">Desarrollo</p>
                </div>
                <div class="text-center p-4 bg-green-50 rounded-lg">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-2">
                        <i class="bi bi-palette text-green-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">8</h3>
                    <p class="text-sm text-gray-500">Diseño</p>
                </div>
                <div class="text-center p-4 bg-purple-50 rounded-lg">
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-2">
                        <i class="bi bi-gear text-purple-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">15</h3>
                    <p class="text-sm text-gray-500">Tutoriales</p>
                </div>
                <div class="text-center p-4 bg-yellow-50 rounded-lg">
                    <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-2">
                        <i class="bi bi-lightbulb text-yellow-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">10</h3>
                    <p class="text-sm text-gray-500">Tips</p>
                </div>
            </div>
        </div>
    </div>

<?php $this->stop() ?>
