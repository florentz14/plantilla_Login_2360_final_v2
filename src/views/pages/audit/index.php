<?php
$title = 'Auditoría y Logs';
$active = 'audit';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>
<div class="space-y-6">
    
    <!-- Header con acciones -->
    <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 rounded-lg shadow-sm">
        <div class="px-6 py-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="mb-4 sm:mb-0">
                    <h1 class="text-2xl font-bold text-white">Auditoría y Logs</h1>
                    <p class="mt-1 text-sm text-indigo-100">
                        Monitoreo completo de actividades y cambios del sistema
                    </p>
                    <!-- Breadcrumb Manual -->
                    <div class="flex items-center text-sm text-indigo-200 mt-3">
                        <?= breadcrumb_manual([
                            ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                            ['text' => 'Auditoría', 'url' => null]
                        ]) ?>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <button type="button" 
                            class="inline-flex items-center justify-center px-4 py-2 bg-white text-indigo-600 border border-transparent rounded-lg font-semibold text-sm hover:bg-indigo-50 focus:bg-indigo-50 active:bg-indigo-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-indigo-600 transition ease-in-out duration-150 shadow-sm">
                        <i class="bi bi-download mr-2"></i>
                        Exportar Todo
                    </button>
                    <button type="button" 
                            class="inline-flex items-center justify-center px-4 py-2 bg-indigo-500 text-white border border-transparent rounded-lg font-semibold text-sm hover:bg-indigo-400 focus:bg-indigo-400 active:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-indigo-600 transition ease-in-out duration-150 shadow-sm">
                        <i class="bi bi-arrow-clockwise mr-2"></i>
                        Actualizar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas Generales -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Logs -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-clipboard-data text-indigo-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Logs</p>
                    <p class="text-2xl font-bold text-gray-900"><?= number_format($stats['total_logs']) ?></p>
                    <p class="text-xs text-indigo-600">
                        +<?= $stats['today_logs'] ?> hoy
                    </p>
                </div>
            </div>
        </div>

        <!-- Cambios de Usuario -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-person-lines-fill text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Cambios de Usuario</p>
                    <p class="text-2xl font-bold text-gray-900"><?= number_format($stats['user_changes']) ?></p>
                    <p class="text-xs text-blue-600">
                        Modificaciones recientes
                    </p>
                </div>
            </div>
        </div>

        <!-- Accesos al Sistema -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-door-open text-green-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Accesos al Sistema</p>
                    <p class="text-2xl font-bold text-gray-900"><?= number_format($stats['login_attempts']) ?></p>
                    <p class="text-xs text-green-600">
                        Intentos de login
                    </p>
                </div>
            </div>
        </div>

        <!-- Errores del Sistema -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-exclamation-triangle text-red-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Errores del Sistema</p>
                    <p class="text-2xl font-bold text-gray-900"><?= number_format($stats['system_errors']) ?></p>
                    <p class="text-xs text-red-600">
                        Errores registrados
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Enlaces a Logs Específicos -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Log de Actividad -->
        <a href="<?= url('/audit/activity') ?>" 
           class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-list-check text-indigo-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Log de Actividad</h3>
                    <p class="text-sm text-gray-500">Registro completo de actividades del sistema</p>
                </div>
            </div>
        </a>

        <!-- Cambios de Usuario -->
        <a href="<?= url('/audit/user-changes') ?>" 
           class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-person-lines-fill text-blue-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Cambios de Usuario</h3>
                    <p class="text-sm text-gray-500">Historial de modificaciones de usuarios</p>
                </div>
            </div>
        </a>

        <!-- Historial de Issues -->
        <a href="<?= url('/audit/issues') ?>" 
           class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-clock-history text-orange-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Historial de Issues</h3>
                    <p class="text-sm text-gray-500">Seguimiento de cambios en issues</p>
                </div>
            </div>
        </a>

        <!-- Cambios en Blog -->
        <a href="<?= url('/audit/blog') ?>" 
           class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-journal-arrow-up text-green-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Cambios en Blog</h3>
                    <p class="text-sm text-gray-500">Auditoría de contenido del blog</p>
                </div>
            </div>
        </a>

        <!-- Accesos al Sistema -->
        <a href="<?= url('/audit/logins') ?>" 
           class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-door-open text-purple-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Accesos al Sistema</h3>
                    <p class="text-sm text-gray-500">Registro de intentos de login</p>
                </div>
            </div>
        </a>

        <!-- Errores del Sistema -->
        <a href="<?= url('/audit/errors') ?>" 
           class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Errores del Sistema</h3>
                    <p class="text-sm text-gray-500">Log de errores y excepciones</p>
                </div>
            </div>
        </a>
    </div>

    <!-- Actividad Reciente -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Actividad Reciente</h3>
        </div>
        <div class="divide-y divide-gray-200">
            <?php foreach ($recentActivity as $activity): ?>
            <div class="px-6 py-4 hover:bg-gray-50">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                                <i class="bi bi-person text-gray-600"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-900">
                                <?= e($activity['user']) ?> realizó <?= e($activity['action']) ?> en <?= e($activity['table']) ?>
                            </p>
                            <p class="text-sm text-gray-500">
                                <?= $activity['timestamp']->format('d/m/Y H:i:s') ?> • IP: <?= e($activity['ip']) ?>
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                            <?= e($activity['action']) ?>
                        </span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php $this->stop(); ?>
