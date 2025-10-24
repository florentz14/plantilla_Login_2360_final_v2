<?php
$title = 'Centro de Notificaciones';
$active = 'notifications';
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
            <h1 class="text-3xl font-bold text-gray-900">Centro de Notificaciones</h1>
            <p class="text-gray-600 mt-2">Gestiona todas tus notificaciones del sistema</p>
            <!-- Breadcrumb Manual -->
            <div class="flex items-center text-sm text-gray-500 mt-4">
                <?= breadcrumb_manual([
                    ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                    ['text' => 'Notificaciones', 'url' => null]
                ]) ?>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <button onclick="markAllAsRead()" 
                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="bi bi-check-all mr-2"></i>
                Marcar Todas como Leídas
            </button>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8" data-aos="fade-up" data-aos-delay="100">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-bell text-blue-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Notificaciones</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $notifications->total ?? 0 ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-bell-fill text-red-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">No Leídas</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $unreadCount ?? 0 ?></p>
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
                    <p class="text-sm font-medium text-gray-500">Leídas</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= ($notifications->total ?? 0) - ($unreadCount ?? 0) ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8" data-aos="fade-up" data-aos-delay="200">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Buscar</label>
                <input type="text" name="search" value="<?= e($search ?? '') ?>" 
                       placeholder="Buscar notificaciones..."
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tipo</label>
                <select name="type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Todos los tipos</option>
                    <?php if (!empty($types)): ?>
                        <?php foreach ($types as $type): ?>
                            <option value="<?= e($type) ?>" <?= ($type === ($type ?? '')) ? 'selected' : '' ?>>
                                <?= ucfirst(e($type)) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
                <select name="is_read" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Todos</option>
                    <option value="0" <?= ($isRead === '0') ? 'selected' : '' ?>>No leídas</option>
                    <option value="1" <?= ($isRead === '1') ? 'selected' : '' ?>>Leídas</option>
                </select>
            </div>
            
            <div class="flex items-end">
                <button type="submit" 
                        class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="bi bi-search mr-2"></i>
                    Filtrar
                </button>
            </div>
        </form>
    </div>

    <!-- Lista de Notificaciones -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200" data-aos="fade-up" data-aos-delay="300">
        <?php if (!empty($notifications->data) && count($notifications->data) > 0): ?>
            <div class="divide-y divide-gray-200">
                <?php foreach ($notifications->data as $notification): ?>
                    <div class="p-6 hover:bg-gray-50 <?= !$notification->leida ? 'bg-blue-50 border-l-4 border-blue-500' : '' ?>">
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center
                                    <?= $notification->tipo === 'info' ? 'bg-blue-100 text-blue-600' : 
                                        ($notification->tipo === 'warning' ? 'bg-yellow-100 text-yellow-600' : 
                                        ($notification->tipo === 'error' ? 'bg-red-100 text-red-600' : 'bg-gray-100 text-gray-600')) ?>">
                                    <i class="bi <?= $notification->tipo === 'info' ? 'bi-info-circle' : 
                                        ($notification->tipo === 'warning' ? 'bi-exclamation-triangle' : 
                                        ($notification->tipo === 'error' ? 'bi-x-circle' : 'bi-bell')) ?>"></i>
                                </div>
                            </div>
                            
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-sm font-medium text-gray-900">
                                        <?= e($notification->titulo) ?>
                                    </h3>
                                    <div class="flex items-center space-x-2">
                                        <?php if (!$notification->leida): ?>
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                Nueva
                                            </span>
                                        <?php endif; ?>
                                        <span class="text-xs text-gray-500">
                                            <?= format_date($notification->created_at) ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <p class="mt-1 text-sm text-gray-600">
                                    <?= e($notification->mensaje) ?>
                                </p>
                                
                                <div class="mt-3 flex items-center space-x-4">
                                    <?php if (!$notification->leida): ?>
                                        <button onclick="markAsRead(<?= $notification->id ?>)" 
                                                class="text-sm text-blue-600 hover:text-blue-800">
                                            <i class="bi bi-check mr-1"></i>
                                            Marcar como leída
                                        </button>
                                    <?php endif; ?>
                                    
                                    <button onclick="deleteNotification(<?= $notification->id ?>)" 
                                            class="text-sm text-red-600 hover:text-red-800">
                                        <i class="bi bi-trash mr-1"></i>
                                        Eliminar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Paginación -->
            <?php if ($notifications->has_more_pages): ?>
                <div class="px-6 py-4 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Mostrando <?= $notifications->from ?> a <?= $notifications->to ?> de <?= $notifications->total ?> resultados
                        </div>
                        <div class="text-sm text-gray-500">
                            Página <?= $notifications->current_page ?> de <?= $notifications->last_page ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
        <?php else: ?>
            <div class="text-center py-12">
                <i class="bi bi-bell-slash text-6xl text-gray-400 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No hay notificaciones</h3>
                <p class="text-gray-600">No se encontraron notificaciones que coincidan con los filtros aplicados.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
function markAsRead(notificationId) {
    // Implementar AJAX para marcar como leída
    fetch(`/notifications/${notificationId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ leida: true })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}

function markAllAsRead() {
    // Implementar AJAX para marcar todas como leídas
    fetch('/notifications/mark-all-read', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}

function deleteNotification(notificationId) {
    if (confirm('¿Estás seguro de que quieres eliminar esta notificación?')) {
        // Implementar AJAX para eliminar
        fetch(`/notifications/${notificationId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(error => console.error('Error:', error));
    }
}
</script>

<?php $this->stop(); ?>
