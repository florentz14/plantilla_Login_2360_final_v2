<?php
$title = 'Cambios en Blog';
$active = 'audit';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>
<div class="space-y-6">
    
    <!-- Header con acciones -->
    <div class="bg-gradient-to-r from-green-600 to-green-700 rounded-lg shadow-sm">
        <div class="px-6 py-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="mb-4 sm:mb-0">
                    <h1 class="text-2xl font-bold text-white">Cambios en Blog</h1>
                    <p class="mt-1 text-sm text-green-100">
                        Auditoría de contenido y modificaciones del blog
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="<?= url('/audit/export/blog') ?>" 
                       class="inline-flex items-center justify-center px-4 py-2 bg-white text-green-600 border border-transparent rounded-lg font-semibold text-sm hover:bg-green-50 focus:bg-green-50 active:bg-green-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-green-600 transition ease-in-out duration-150 shadow-sm">
                        <i class="bi bi-download mr-2"></i>
                        Exportar CSV
                    </a>
                    <a href="<?= url('/audit') ?>" 
                       class="inline-flex items-center justify-center px-4 py-2 bg-green-500 text-white border border-transparent rounded-lg font-semibold text-sm hover:bg-green-400 focus:bg-green-400 active:bg-green-600 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-green-600 transition ease-in-out duration-150 shadow-sm">
                        <i class="bi bi-arrow-left mr-2"></i>
                        Volver a Auditoría
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas del Blog -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-journal-arrow-up text-green-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Posts</p>
                    <p class="text-2xl font-bold text-gray-900"><?= number_format($blogStats['total_posts']) ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-calendar-day text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Publicados Hoy</p>
                    <p class="text-2xl font-bold text-gray-900"><?= number_format($blogStats['published_today']) ?></p>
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
                    <p class="text-sm font-medium text-gray-500">Actualizados Esta Semana</p>
                    <p class="text-2xl font-bold text-gray-900"><?= number_format($blogStats['updated_this_week']) ?></p>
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
                    <p class="text-2xl font-bold text-gray-900">+15%</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Distribución por Estado -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Distribución por Estado</h3>
        <div class="space-y-3">
            <?php foreach ($blogStats['by_status'] as $status => $count): ?>
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                    <span class="text-sm font-medium text-gray-900"><?= ucfirst($status) ?></span>
                </div>
                <span class="text-sm font-semibold text-gray-900"><?= $count ?> posts</span>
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Post</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acción</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Usuario</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cambios</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Timestamp</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($blogChanges as $change): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-8 w-8">
                                    <div class="h-8 w-8 rounded-full bg-green-100 flex items-center justify-center">
                                        <i class="bi bi-file-text text-green-600"></i>
                                    </div>
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900"><?= e($change['post_title']) ?></div>
                                    <div class="text-sm text-gray-500">ID: <?= $change['post_id'] ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="bi bi-<?= $change['action'] === 'created' ? 'plus-circle' : ($change['action'] === 'updated' ? 'pencil' : ($change['action'] === 'published' ? 'eye' : 'trash')) ?> mr-1"></i>
                                <?= ucfirst($change['action']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <?= e($change['user']) ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?= e($change['changes']) ?>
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
