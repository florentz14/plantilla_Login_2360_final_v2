<?php
$title = 'Reportes y Analytics';
$active = 'reports';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>
<div class="space-y-6">
    
    <!-- Header con acciones -->
    <div class="bg-gradient-to-r from-purple-600 to-purple-700 rounded-lg shadow-sm">
        <div class="px-6 py-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="mb-4 sm:mb-0">
                    <h1 class="text-2xl font-bold text-white">Reportes y Analytics</h1>
                    <p class="mt-1 text-sm text-purple-100">
                        Análisis completo del sistema y métricas de rendimiento
                    </p>
                    <!-- Breadcrumb Manual -->
                    <div class="flex items-center text-sm text-purple-200 mt-3">
                        <?= breadcrumb_manual([
                            ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                            ['text' => 'Reportes', 'url' => null]
                        ]) ?>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <button type="button" 
                            class="inline-flex items-center justify-center px-4 py-2 bg-white text-purple-600 border border-transparent rounded-lg font-semibold text-sm hover:bg-purple-50 focus:bg-purple-50 active:bg-purple-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-purple-600 transition ease-in-out duration-150 shadow-sm">
                        <i class="bi bi-download mr-2"></i>
                        Exportar Todo
                    </button>
                    <button type="button" 
                            class="inline-flex items-center justify-center px-4 py-2 bg-purple-500 text-white border border-transparent rounded-lg font-semibold text-sm hover:bg-purple-400 focus:bg-purple-400 active:bg-purple-600 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-purple-600 transition ease-in-out duration-150 shadow-sm">
                        <i class="bi bi-arrow-clockwise mr-2"></i>
                        Actualizar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas Generales -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Usuarios -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-people text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Usuarios</p>
                    <p class="text-2xl font-bold text-gray-900"><?= number_format($stats['users']['total']) ?></p>
                    <p class="text-xs text-green-600">
                        +<?= $stats['users']['new_this_month'] ?> este mes
                    </p>
                </div>
            </div>
        </div>

        <!-- Posts -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-file-text text-green-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Posts</p>
                    <p class="text-2xl font-bold text-gray-900"><?= number_format($stats['posts']['total']) ?></p>
                    <p class="text-xs text-blue-600">
                        <?= $stats['posts']['published'] ?> publicados
                    </p>
                </div>
            </div>
        </div>

        <!-- Issues -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-exclamation-triangle text-red-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Issues</p>
                    <p class="text-2xl font-bold text-gray-900"><?= number_format($stats['issues']['total']) ?></p>
                    <p class="text-xs text-orange-600">
                        <?= $stats['issues']['open'] ?> abiertos
                    </p>
                </div>
            </div>
        </div>

        <!-- Tareas -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-check-circle text-yellow-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Tareas</p>
                    <p class="text-2xl font-bold text-gray-900"><?= number_format($stats['tasks']['total']) ?></p>
                    <p class="text-xs text-green-600">
                        <?= $stats['tasks']['completed'] ?> completadas
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Enlaces a Reportes Específicos -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Reporte de Usuarios -->
        <a href="<?= url('/reports/users') ?>" 
           class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-people text-blue-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Reporte de Usuarios</h3>
                    <p class="text-sm text-gray-500">Análisis detallado de usuarios del sistema</p>
                </div>
            </div>
        </a>

        <!-- Estadísticas de Issues -->
        <a href="<?= url('/reports/issues') ?>" 
           class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-bar-chart text-red-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Estadísticas de Issues</h3>
                    <p class="text-sm text-gray-500">Métricas y análisis de issues</p>
                </div>
            </div>
        </a>

        <!-- Analytics del Blog -->
        <a href="<?= url('/reports/blog') ?>" 
           class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-graph-down text-green-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Analytics del Blog</h3>
                    <p class="text-sm text-gray-500">Métricas de contenido y engagement</p>
                </div>
            </div>
        </a>

        <!-- Actividad del Sistema -->
        <a href="<?= url('/reports/activity') ?>" 
           class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-activity text-purple-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Actividad del Sistema</h3>
                    <p class="text-sm text-gray-500">Monitoreo en tiempo real</p>
                </div>
            </div>
        </a>
    </div>

    <!-- Gráficos y Métricas -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Gráfico de Actividad -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Actividad Reciente</h3>
            <div class="h-64 flex items-center justify-center bg-gray-50 rounded-lg">
                <div class="text-center">
                    <i class="bi bi-graph-up text-4xl text-gray-400 mb-2"></i>
                    <p class="text-gray-500">Gráfico de actividad</p>
                    <p class="text-sm text-gray-400">Próximamente</p>
                </div>
            </div>
        </div>

        <!-- Métricas de Rendimiento -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Métricas de Rendimiento</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Tiempo de respuesta promedio</span>
                    <span class="text-sm font-semibold text-gray-900">245ms</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Uptime del sistema</span>
                    <span class="text-sm font-semibold text-green-600">99.9%</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Usuarios activos</span>
                    <span class="text-sm font-semibold text-blue-600"><?= $stats['users']['active'] ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Issues resueltos hoy</span>
                    <span class="text-sm font-semibold text-green-600">12</span>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->stop(); ?>
