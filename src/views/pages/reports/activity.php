<?php
$title = 'Actividad del Sistema';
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
            <h1 class="text-3xl font-bold text-gray-900">Actividad del Sistema</h1>
            <p class="text-gray-600 mt-2">Monitoreo en tiempo real de la actividad del sistema</p>
        </div>
        <div class="flex items-center gap-4">
            <button onclick="refreshActivity()" 
                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="bi bi-arrow-clockwise mr-2"></i>
                Actualizar
            </button>
        </div>
    </div>

    <!-- Estadísticas en Tiempo Real -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8" data-aos="fade-up" data-aos-delay="100">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-person-check text-green-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Usuarios Online</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $activityStats['users_online'] ?? 0 ?></p>
                    <p class="text-xs text-gray-500">Últimos 15 minutos</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-person-plus text-blue-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Nuevos Usuarios Hoy</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $activityStats['new_users_today'] ?? 0 ?></p>
                    <p class="text-xs text-gray-500">Desde medianoche</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-file-text text-purple-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Nuevos Posts Hoy</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $activityStats['new_posts_today'] ?? 0 ?></p>
                    <p class="text-xs text-gray-500">Desde medianoche</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-exclamation-triangle text-orange-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Nuevos Issues Hoy</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $activityStats['new_issues_today'] ?? 0 ?></p>
                    <p class="text-xs text-gray-500">Desde medianoche</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-list-task text-yellow-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Nuevas Tareas Hoy</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $activityStats['new_tasks_today'] ?? 0 ?></p>
                    <p class="text-xs text-gray-500">Desde medianoche</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-chat-dots text-indigo-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Nuevos Comentarios Hoy</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $activityStats['new_comments_today'] ?? 0 ?></p>
                    <p class="text-xs text-gray-500">Desde medianoche</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Actividad Reciente -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200" data-aos="fade-up" data-aos-delay="200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Actividad Reciente</h3>
            <p class="text-sm text-gray-500 mt-1">Últimas actividades registradas en el sistema</p>
        </div>
        
        <?php if (!empty($recentActivity) && $recentActivity->count() > 0): ?>
            <div class="divide-y divide-gray-200">
                <?php foreach ($recentActivity as $activity): ?>
                    <div class="px-6 py-4 hover:bg-gray-50">
                        <div class="flex items-start space-x-3">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 rounded-full bg-<?= $activity['color'] ?>-100 flex items-center justify-center">
                                    <i class="bi <?= $activity['icon'] ?> text-<?= $activity['color'] ?>-600 text-sm"></i>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-gray-900"><?= e($activity['message']) ?></p>
                                <p class="text-xs text-gray-500 mt-1">
                                    <?= format_date($activity['timestamp']) ?>
                                </p>
                            </div>
                            <div class="flex-shrink-0">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-<?= $activity['color'] ?>-100 text-<?= $activity['color'] ?>-800">
                                    <?= ucfirst(str_replace('_', ' ', $activity['type'])) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-12">
                <i class="bi bi-activity text-6xl text-gray-400 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No hay actividad reciente</h3>
                <p class="text-gray-600">No se encontraron actividades para mostrar en este momento.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Gráfico de Actividad (Placeholder) -->
    <div class="mt-8 bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="300">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Actividad por Días</h3>
        <div class="h-64 flex items-center justify-center bg-gray-50 rounded-lg">
            <div class="text-center">
                <i class="bi bi-graph-up text-4xl text-gray-400 mb-2"></i>
                <p class="text-gray-500">Gráfico de actividad por días</p>
                <p class="text-sm text-gray-400">(Implementar con Chart.js)</p>
            </div>
        </div>
    </div>
</div>

<script>
function refreshActivity() {
    // Mostrar indicador de carga
    const button = event.target;
    const originalHTML = button.innerHTML;
    button.innerHTML = '<i class="bi bi-arrow-clockwise animate-spin mr-2"></i>Actualizando...';
    button.disabled = true;
    
    // Simular recarga (en una implementación real, harías una petición AJAX)
    setTimeout(() => {
        location.reload();
    }, 1000);
}

// Auto-refresh cada 5 minutos
setInterval(() => {
    // Solo refrescar si la página está visible
    if (!document.hidden) {
        location.reload();
    }
}, 300000); // 5 minutos
</script>

<?php $this->stop(); ?>
