<?php
$title = 'Errores del Sistema';
$active = 'audit';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>
<div class="space-y-6">
    
    <!-- Header con acciones -->
    <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-lg shadow-sm">
        <div class="px-6 py-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="mb-4 sm:mb-0">
                    <h1 class="text-2xl font-bold text-white">Errores del Sistema</h1>
                    <p class="mt-1 text-sm text-red-100">
                        Log de errores y excepciones del sistema
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="<?= url('/audit/export/errors') ?>" 
                       class="inline-flex items-center justify-center px-4 py-2 bg-white text-red-600 border border-transparent rounded-lg font-semibold text-sm hover:bg-red-50 focus:bg-red-50 active:bg-red-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-red-600 transition ease-in-out duration-150 shadow-sm">
                        <i class="bi bi-download mr-2"></i>
                        Exportar CSV
                    </a>
                    <a href="<?= url('/audit') ?>" 
                       class="inline-flex items-center justify-center px-4 py-2 bg-red-500 text-white border border-transparent rounded-lg font-semibold text-sm hover:bg-red-400 focus:bg-red-400 active:bg-red-600 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-red-600 transition ease-in-out duration-150 shadow-sm">
                        <i class="bi bi-arrow-left mr-2"></i>
                        Volver a Auditoría
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas de Errores -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-exclamation-triangle text-red-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Errores</p>
                    <p class="text-2xl font-bold text-gray-900"><?= number_format($errorStats['total_errors']) ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-calendar-day text-orange-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Errores Hoy</p>
                    <p class="text-2xl font-bold text-gray-900"><?= number_format($errorStats['errors_today']) ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-shield-exclamation text-red-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Errores Críticos</p>
                    <p class="text-2xl font-bold text-gray-900"><?= number_format($errorStats['critical_errors']) ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-graph-down text-green-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Tendencia</p>
                    <p class="text-2xl font-bold text-gray-900">-5%</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Distribución por Tipo -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Distribución por Tipo</h3>
        <div class="space-y-3">
            <?php foreach ($errorStats['by_type'] as $type => $count): ?>
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-red-500 rounded-full mr-3"></div>
                    <span class="text-sm font-medium text-gray-900"><?= $type ?></span>
                </div>
                <span class="text-sm font-semibold text-gray-900"><?= $count ?> errores</span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Lista de Errores -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Registro de Errores</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mensaje</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Severidad</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Archivo</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Timestamp</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($systemErrors as $error): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-8 w-8">
                                    <div class="h-8 w-8 rounded-full bg-red-100 flex items-center justify-center">
                                        <i class="bi bi-exclamation-triangle text-red-600"></i>
                                    </div>
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900"><?= e($error['type']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900 max-w-xs truncate">
                                <?= e($error['message']) ?>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php
                            $severityColors = [
                                'low' => 'bg-green-100 text-green-800',
                                'medium' => 'bg-yellow-100 text-yellow-800',
                                'high' => 'bg-orange-100 text-orange-800',
                                'critical' => 'bg-red-100 text-red-800'
                            ];
                            $colorClass = $severityColors[$error['severity']] ?? 'bg-gray-100 text-gray-800';
                            ?>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $colorClass ?>">
                                <i class="bi bi-<?= $error['severity'] === 'critical' ? 'exclamation-triangle' : 'info-circle' ?> mr-1"></i>
                                <?= ucfirst($error['severity']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <div class="max-w-xs truncate">
                                <?= e($error['file']) ?>
                            </div>
                            <div class="text-xs text-gray-400">
                                Línea: <?= $error['line'] ?>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?= e($error['ip']) ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?= $error['timestamp']->format('d/m/Y H:i:s') ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $this->stop(); ?>
