<?php
$title = 'Estadísticas de Issues';
$active = 'reports';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>

<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8" data-aos="fade-up">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Estadísticas de Issues</h1>
            <p class="text-gray-600 mt-2">Análisis detallado de issues y tareas del sistema</p>
        </div>
        <div class="flex items-center gap-4">
            <a href="<?= url('/reports/export/issues') ?>" 
               class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                <i class="bi bi-download mr-2"></i>
                Exportar CSV
            </a>
        </div>
    </div>

    <!-- Estadísticas Generales -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8" data-aos="fade-up" data-aos-delay="100">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-exclamation-triangle text-blue-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Issues</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $issueStats['total'] ?? 0 ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-check-circle text-green-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Cerrados</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $issueStats['closed'] ?? 0 ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-clock text-yellow-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">En Progreso</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $issueStats['in_progress'] ?? 0 ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-exclamation-circle text-red-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Críticos</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $issueStats['critical'] ?? 0 ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficos y Análisis -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8" data-aos="fade-up" data-aos-delay="200">
        <!-- Issues por Estado -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Issues por Estado</h3>
            <div class="space-y-3">
                <?php if (!empty($issuesByStatus)): ?>
                    <?php foreach ($issuesByStatus as $status): ?>
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700 capitalize"><?= e($status['status']) ?></span>
                            <div class="flex items-center space-x-2">
                                <div class="w-24 bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full" 
                                         style="width: <?= $issueStats['total'] > 0 ? ($status['count'] / $issueStats['total']) * 100 : 0 ?>%"></div>
                                </div>
                                <span class="text-sm text-gray-600 w-8 text-right"><?= $status['count'] ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-gray-500 text-center py-4">No hay datos disponibles</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Issues por Prioridad -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Issues por Prioridad</h3>
            <div class="space-y-3">
                <?php if (!empty($issuesByPriority)): ?>
                    <?php foreach ($issuesByPriority as $priority): ?>
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700 capitalize"><?= e($priority['priority']) ?></span>
                            <div class="flex items-center space-x-2">
                                <div class="w-24 bg-gray-200 rounded-full h-2">
                                    <div class="bg-<?= strtolower($priority['priority']) === 'critical' ? 'red' : (strtolower($priority['priority']) === 'high' ? 'orange' : (strtolower($priority['priority']) === 'medium' ? 'yellow' : 'green')) ?>-600 h-2 rounded-full" 
                                         style="width: <?= $issueStats['total'] > 0 ? ($priority['count'] / $issueStats['total']) * 100 : 0 ?>%"></div>
                                </div>
                                <span class="text-sm text-gray-600 w-8 text-right"><?= $priority['count'] ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-gray-500 text-center py-4">No hay datos disponibles</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Lista de Issues -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200" data-aos="fade-up" data-aos-delay="300">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Issues Recientes</h3>
        </div>
        
        <?php if (!empty($issues) && $issues->count() > 0): ?>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Issue</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prioridad</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Proyecto</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asignado</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($issues as $issue): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-gray-100 flex items-center justify-center">
                                                <i class="bi bi-exclamation-triangle text-gray-600"></i>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                <?= e(strlen($issue->title) > 50 ? substr($issue->title, 0, 50) . '...' : $issue->title) ?>
                                            </div>
                                            <div class="text-sm text-gray-500">#<?= $issue->id ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        <?= $issue->status === 'open' ? 'bg-red-100 text-red-800' : 
                                            ($issue->status === 'in_progress' ? 'bg-yellow-100 text-yellow-800' : 
                                            ($issue->status === 'closed' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800')) ?>">
                                        <?= ucfirst($issue->status) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        <?= $issue->priority === 'critical' ? 'bg-red-100 text-red-800' : 
                                            ($issue->priority === 'high' ? 'bg-orange-100 text-orange-800' : 
                                            ($issue->priority === 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800')) ?>">
                                        <?= ucfirst($issue->priority) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= e($issue->project->name ?? 'Sin proyecto') ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= e($issue->assignedTo->nombre ?? 'Sin asignar') ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?= format_date($issue->created_at) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Paginación -->
            <?php if ($issues->hasPages()): ?>
                <div class="px-6 py-4 border-t border-gray-200">
                    <?= $issues->links() ?>
                </div>
            <?php endif; ?>
            
        <?php else: ?>
            <div class="text-center py-12">
                <i class="bi bi-exclamation-triangle text-6xl text-gray-400 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No hay issues</h3>
                <p class="text-gray-600">No se encontraron issues para mostrar en este reporte.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php $this->stop(); ?>
