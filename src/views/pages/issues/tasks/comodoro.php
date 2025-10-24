<?php
/**
 * Vista Comodoro - Gestión Avanzada de Tareas
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Comodoro - Gestión de Tareas',
    'active' => 'issues'
]); ?>

<?php $this->start('main_content'); ?>

<!-- Header Section -->
<div class="bg-gradient-to-r from-emerald-600 to-emerald-700 rounded-lg shadow-sm">
    <div class="px-6 py-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl font-bold text-white">Comodoro</h1>
                <p class="mt-1 text-sm text-emerald-100">
                    Centro de control avanzado para gestión de tareas
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <button type="button" onclick="toggleQuickActions()"
                        class="inline-flex items-center justify-center px-4 py-2 bg-white text-emerald-600 border border-transparent rounded-lg font-semibold text-sm hover:bg-emerald-50 focus:bg-emerald-50 active:bg-emerald-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-emerald-600 transition ease-in-out duration-150 shadow-sm">
                    <i class="bi bi-lightning mr-2"></i>
                    Acciones Rápidas
                </button>
                <button type="button" onclick="exportTasks()"
                        class="inline-flex items-center justify-center px-4 py-2 bg-emerald-500 text-white border border-transparent rounded-lg font-semibold text-sm hover:bg-emerald-400 focus:bg-emerald-400 active:bg-emerald-600 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-emerald-600 transition ease-in-out duration-150 shadow-sm">
                    <i class="bi bi-download mr-2"></i>
                    Exportar
                </button>
                <a href="<?= url('/issues/tasks/kanban') ?>"
                   class="inline-flex items-center justify-center px-4 py-2 bg-emerald-500 text-white border border-transparent rounded-lg font-semibold text-sm hover:bg-emerald-400 focus:bg-emerald-400 active:bg-emerald-600 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-emerald-600 transition ease-in-out duration-150 shadow-sm">
                    <i class="bi bi-kanban mr-2"></i>
                    Ver Kanban
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions Panel -->
<div id="quickActionsPanel" class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mt-6 hidden">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Acciones Rápidas</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <button onclick="bulkAssign()" class="p-3 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition-colors">
            <i class="bi bi-people text-blue-600 text-xl mb-2"></i>
            <div class="font-medium text-blue-800">Asignar en Lote</div>
            <div class="text-sm text-blue-600">Asignar múltiples tareas</div>
        </button>
        
        <button onclick="bulkMove()" class="p-3 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 transition-colors">
            <i class="bi bi-arrow-right text-green-600 text-xl mb-2"></i>
            <div class="font-medium text-green-800">Mover en Lote</div>
            <div class="text-sm text-green-600">Cambiar estado múltiple</div>
        </button>
        
        <button onclick="bulkPriority()" class="p-3 bg-yellow-50 border border-yellow-200 rounded-lg hover:bg-yellow-100 transition-colors">
            <i class="bi bi-flag text-yellow-600 text-xl mb-2"></i>
            <div class="font-medium text-yellow-800">Cambiar Prioridad</div>
            <div class="text-sm text-yellow-600">Actualizar prioridades</div>
        </button>
        
        <button onclick="bulkArchive()" class="p-3 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 transition-colors">
            <i class="bi bi-archive text-gray-600 text-xl mb-2"></i>
            <div class="font-medium text-gray-800">Archivar</div>
            <div class="text-sm text-gray-600">Archivar tareas</div>
        </button>
    </div>
</div>

<!-- Dashboard Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-6">
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-list-task text-blue-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Total Tareas</p>
                <p class="text-2xl font-semibold text-gray-900">24</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-check-circle text-green-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Completadas</p>
                <p class="text-2xl font-semibold text-gray-900">8</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-clock text-yellow-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">En Progreso</p>
                <p class="text-2xl font-semibold text-gray-900">12</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-exclamation-triangle text-red-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Vencidas</p>
                <p class="text-2xl font-semibold text-gray-900">4</p>
            </div>
        </div>
    </div>
</div>

<!-- Task Management Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
    <!-- My Tasks -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Mis Tareas</h3>
            <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">5</span>
        </div>
        
        <div class="space-y-3">
            <div class="flex items-center justify-between p-3 bg-blue-50 border border-blue-200 rounded-lg">
                <div class="flex items-center space-x-3">
                    <input type="checkbox" class="rounded border-gray-300">
                    <div>
                        <div class="font-medium text-blue-900">Implementar API REST</div>
                        <div class="text-sm text-blue-700">Vence: 2 días</div>
                    </div>
                </div>
                <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">Crítica</span>
            </div>
            
            <div class="flex items-center justify-between p-3 bg-green-50 border border-green-200 rounded-lg">
                <div class="flex items-center space-x-3">
                    <input type="checkbox" class="rounded border-gray-300">
                    <div>
                        <div class="font-medium text-green-900">Diseñar UI/UX</div>
                        <div class="text-sm text-green-700">Vence: 5 días</div>
                    </div>
                </div>
                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Media</span>
            </div>
            
            <div class="flex items-center justify-between p-3 bg-purple-50 border border-purple-200 rounded-lg">
                <div class="flex items-center space-x-3">
                    <input type="checkbox" class="rounded border-gray-300">
                    <div>
                        <div class="font-medium text-purple-900">Escribir Tests</div>
                        <div class="text-sm text-purple-700">Vence: 3 días</div>
                    </div>
                </div>
                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Baja</span>
            </div>
        </div>
    </div>
    
    <!-- Team Tasks -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Tareas del Equipo</h3>
            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">12</span>
        </div>
        
        <div class="space-y-3">
            <div class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-lg">
                <div class="flex items-center space-x-3">
                    <div class="w-6 h-6 bg-blue-500 rounded-full flex items-center justify-center text-white text-xs font-semibold">
                        JD
                    </div>
                    <div>
                        <div class="font-medium text-gray-900">Optimizar DB</div>
                        <div class="text-sm text-gray-600">John Doe</div>
                    </div>
                </div>
                <span class="px-2 py-1 bg-orange-100 text-orange-800 text-xs rounded-full">Alta</span>
            </div>
            
            <div class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-lg">
                <div class="flex items-center space-x-3">
                    <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center text-white text-xs font-semibold">
                        JS
                    </div>
                    <div>
                        <div class="font-medium text-gray-900">Configurar CI/CD</div>
                        <div class="text-sm text-gray-600">Jane Smith</div>
                    </div>
                </div>
                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Media</span>
            </div>
            
            <div class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-lg">
                <div class="flex items-center space-x-3">
                    <div class="w-6 h-6 bg-purple-500 rounded-full flex items-center justify-center text-white text-xs font-semibold">
                        AB
                    </div>
                    <div>
                        <div class="font-medium text-gray-900">Documentar API</div>
                        <div class="text-sm text-gray-600">Alex Brown</div>
                    </div>
                </div>
                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Baja</span>
            </div>
        </div>
    </div>
    
    <!-- Recent Activity -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Actividad Reciente</h3>
            <button class="text-sm text-blue-600 hover:text-blue-800">Ver todo</button>
        </div>
        
        <div class="space-y-3">
            <div class="flex items-start space-x-3">
                <div class="w-2 h-2 bg-green-500 rounded-full mt-2"></div>
                <div class="flex-1">
                    <div class="text-sm text-gray-900">Tarea "Implementar login" completada</div>
                    <div class="text-xs text-gray-500">Hace 2 horas</div>
                </div>
            </div>
            
            <div class="flex items-start space-x-3">
                <div class="w-2 h-2 bg-blue-500 rounded-full mt-2"></div>
                <div class="flex-1">
                    <div class="text-sm text-gray-900">Nueva tarea asignada a John Doe</div>
                    <div class="text-xs text-gray-500">Hace 4 horas</div>
                </div>
            </div>
            
            <div class="flex items-start space-x-3">
                <div class="w-2 h-2 bg-yellow-500 rounded-full mt-2"></div>
                <div class="flex-1">
                    <div class="text-sm text-gray-900">Prioridad cambiada a "Alta"</div>
                    <div class="text-xs text-gray-500">Hace 6 horas</div>
                </div>
            </div>
            
            <div class="flex items-start space-x-3">
                <div class="w-2 h-2 bg-red-500 rounded-full mt-2"></div>
                <div class="flex-1">
                    <div class="text-sm text-gray-900">Tarea vencida: "Optimizar consultas"</div>
                    <div class="text-xs text-gray-500">Hace 1 día</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Advanced Filters -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Filtros Avanzados</h3>
    
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
            <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">Todos</option>
                <option value="todo">Por Hacer</option>
                <option value="in-progress">En Progreso</option>
                <option value="review">En Revisión</option>
                <option value="done">Completado</option>
            </select>
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Asignado a</label>
            <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">Todos</option>
                <option value="me">Solo a mí</option>
                <option value="team">Equipo</option>
                <option value="unassigned">Sin asignar</option>
            </select>
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Fecha de Vencimiento</label>
            <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">Todas</option>
                <option value="overdue">Vencidas</option>
                <option value="today">Hoy</option>
                <option value="week">Esta semana</option>
                <option value="month">Este mes</option>
            </select>
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Prioridad</label>
            <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">Todas</option>
                <option value="critical">Crítica</option>
                <option value="high">Alta</option>
                <option value="medium">Media</option>
                <option value="low">Baja</option>
            </select>
        </div>
    </div>
</div>

<!-- Bulk Actions Modal -->
<div id="bulkActionsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-10 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900" id="bulkModalTitle">Acciones en Lote</h3>
                <button onclick="closeBulkModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="bi bi-x-lg text-xl"></i>
                </button>
            </div>
            
            <div id="bulkModalContent">
                <!-- Content will be dynamically loaded -->
            </div>
        </div>
    </div>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
// Initialize
document.addEventListener('DOMContentLoaded', function() {
    initializeComodoro();
});

function initializeComodoro() {
    // Add event listeners for checkboxes
    document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.checked) {
                this.closest('.flex').classList.add('bg-green-50', 'border-green-200');
                this.closest('.flex').classList.remove('bg-blue-50', 'border-blue-200');
            } else {
                this.closest('.flex').classList.remove('bg-green-50', 'border-green-200');
                this.closest('.flex').classList.add('bg-blue-50', 'border-blue-200');
            }
        });
    });
}

// Quick Actions
function toggleQuickActions() {
    const panel = document.getElementById('quickActionsPanel');
    panel.classList.toggle('hidden');
}

function exportTasks() {
    showNotification('Exportando tareas...', 'info');
    // Simulate export
    setTimeout(() => {
        showNotification('Tareas exportadas exitosamente', 'success');
    }, 2000);
}

// Bulk Actions
function bulkAssign() {
    showBulkModal('Asignar en Lote', `
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Asignar a</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    <option value="">Seleccionar usuario</option>
                    <option value="john">John Doe</option>
                    <option value="jane">Jane Smith</option>
                    <option value="alex">Alex Brown</option>
                </select>
            </div>
            <div class="flex justify-end space-x-3">
                <button onclick="closeBulkModal()" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200">
                    Cancelar
                </button>
                <button onclick="executeBulkAssign()" class="px-4 py-2 bg-emerald-600 text-white text-sm rounded-lg hover:bg-emerald-700">
                    Asignar
                </button>
            </div>
        </div>
    `);
}

function bulkMove() {
    showBulkModal('Mover en Lote', `
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Mover a</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    <option value="">Seleccionar estado</option>
                    <option value="todo">Por Hacer</option>
                    <option value="in-progress">En Progreso</option>
                    <option value="review">En Revisión</option>
                    <option value="done">Completado</option>
                </select>
            </div>
            <div class="flex justify-end space-x-3">
                <button onclick="closeBulkModal()" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200">
                    Cancelar
                </button>
                <button onclick="executeBulkMove()" class="px-4 py-2 bg-emerald-600 text-white text-sm rounded-lg hover:bg-emerald-700">
                    Mover
                </button>
            </div>
        </div>
    `);
}

function bulkPriority() {
    showBulkModal('Cambiar Prioridad', `
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nueva Prioridad</label>
                <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    <option value="">Seleccionar prioridad</option>
                    <option value="critical">Crítica</option>
                    <option value="high">Alta</option>
                    <option value="medium">Media</option>
                    <option value="low">Baja</option>
                </select>
            </div>
            <div class="flex justify-end space-x-3">
                <button onclick="closeBulkModal()" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200">
                    Cancelar
                </button>
                <button onclick="executeBulkPriority()" class="px-4 py-2 bg-emerald-600 text-white text-sm rounded-lg hover:bg-emerald-700">
                    Actualizar
                </button>
            </div>
        </div>
    `);
}

function bulkArchive() {
    showBulkModal('Archivar Tareas', `
        <div class="space-y-4">
            <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                <div class="flex items-center">
                    <i class="bi bi-exclamation-triangle text-yellow-600 mr-2"></i>
                    <div class="text-sm text-yellow-800">
                        <strong>Advertencia:</strong> Esta acción moverá las tareas seleccionadas al archivo.
                    </div>
                </div>
            </div>
            <div class="flex justify-end space-x-3">
                <button onclick="closeBulkModal()" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200">
                    Cancelar
                </button>
                <button onclick="executeBulkArchive()" class="px-4 py-2 bg-red-600 text-white text-sm rounded-lg hover:bg-red-700">
                    Archivar
                </button>
            </div>
        </div>
    `);
}

function showBulkModal(title, content) {
    document.getElementById('bulkModalTitle').textContent = title;
    document.getElementById('bulkModalContent').innerHTML = content;
    document.getElementById('bulkActionsModal').classList.remove('hidden');
}

function closeBulkModal() {
    document.getElementById('bulkActionsModal').classList.add('hidden');
}

// Execute bulk actions
function executeBulkAssign() {
    showNotification('Tareas asignadas exitosamente', 'success');
    closeBulkModal();
}

function executeBulkMove() {
    showNotification('Tareas movidas exitosamente', 'success');
    closeBulkModal();
}

function executeBulkPriority() {
    showNotification('Prioridades actualizadas exitosamente', 'success');
    closeBulkModal();
}

function executeBulkArchive() {
    showNotification('Tareas archivadas exitosamente', 'success');
    closeBulkModal();
}

// Notification system
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 px-4 py-2 rounded-lg shadow-lg z-50 ${
        type === 'success' ? 'bg-green-500 text-white' :
        type === 'error' ? 'bg-red-500 text-white' :
        type === 'warning' ? 'bg-yellow-500 text-white' :
        'bg-blue-500 text-white'
    }`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}
</script>
<?php $this->stop(); ?>
