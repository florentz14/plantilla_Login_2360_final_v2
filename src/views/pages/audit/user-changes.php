<?php
$title = 'Cambios de Usuario';
$active = 'audit';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>
<div class="space-y-6">
    
    <!-- Header con acciones -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg shadow-sm">
        <div class="px-6 py-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="mb-4 sm:mb-0">
                    <h1 class="text-2xl font-bold text-white">Cambios de Usuario</h1>
                    <p class="mt-1 text-sm text-blue-100">
                        Historial de modificaciones de usuarios del sistema
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="<?= url('/audit/export/users') ?>" 
                       class="inline-flex items-center justify-center px-4 py-2 bg-white text-blue-600 border border-transparent rounded-lg font-semibold text-sm hover:bg-blue-50 focus:bg-blue-50 active:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-blue-600 transition ease-in-out duration-150 shadow-sm">
                        <i class="bi bi-download mr-2"></i>
                        Exportar CSV
                    </a>
                    <a href="<?= url('/audit') ?>" 
                       class="inline-flex items-center justify-center px-4 py-2 bg-blue-500 text-white border border-transparent rounded-lg font-semibold text-sm hover:bg-blue-400 focus:bg-blue-400 active:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-blue-600 transition ease-in-out duration-150 shadow-sm">
                        <i class="bi bi-arrow-left mr-2"></i>
                        Volver a Auditoría
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas de Cambios -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-person-lines-fill text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Cambios</p>
                    <p class="text-2xl font-bold text-gray-900"><?= number_format($userStats['total_changes']) ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-calendar-day text-green-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Cambios Hoy</p>
                    <p class="text-2xl font-bold text-gray-900"><?= number_format($userStats['today_changes']) ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-calendar-week text-purple-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Esta Semana</p>
                    <p class="text-2xl font-bold text-gray-900"><?= number_format($userStats['this_week_changes']) ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-graph-up text-orange-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Tendencia</p>
                    <p class="text-2xl font-bold text-gray-900">+12%</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Distribución por Acción -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Distribución por Acción</h3>
        <div class="space-y-3">
            <?php foreach ($userStats['by_action'] as $action => $count): ?>
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                    <span class="text-sm font-medium text-gray-900"><?= ucfirst($action) ?></span>
                </div>
                <span class="text-sm font-semibold text-gray-900"><?= $count ?> cambios</span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Lista de Cambios -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Historial de Cambios</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Usuario</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acción</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Campo</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cambio</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Timestamp</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($userChanges as $change): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-8 w-8">
                                    <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center">
                                        <i class="bi bi-person text-blue-600"></i>
                                    </div>
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900"><?= e($change['user_name']) ?></div>
                                    <div class="text-sm text-gray-500">ID: <?= $change['user_id'] ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                <i class="bi bi-<?= $change['action'] === 'created' ? 'plus-circle' : ($change['action'] === 'updated' ? 'pencil' : 'trash') ?> mr-1"></i>
                                <?= ucfirst($change['action']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <?= ucfirst($change['field']) ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                <div class="text-red-600 line-through"><?= e($change['old_value']) ?></div>
                                <div class="text-green-600 font-medium"><?= e($change['new_value']) ?></div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?= e($change['ip']) ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?= $change['timestamp']->format('d/m/Y H:i:s') ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $this->stop(); ?>
