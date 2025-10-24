<?php
/**
 * Vista de Columnas - Gestión de Columnas del Tablero Kanban
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Gestión de Columnas',
    'active' => 'issues'
]); ?>

<?php $this->start('main_content'); ?>

<!-- Header Section -->
<div class="bg-gradient-to-r from-indigo-600 to-indigo-700 rounded-lg shadow-sm">
    <div class="px-6 py-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="mb-4 sm:mb-0">
            <h1 class="text-2xl font-bold text-white">Gestión de Columnas</h1>
            <p class="mt-1 text-sm text-indigo-100">
                Administra las columnas del tablero Kanban
            </p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3">
            <button type="button" onclick="addNewColumn()"
                    class="inline-flex items-center justify-center px-4 py-2 bg-green-500 text-white border border-transparent rounded-lg font-semibold text-sm hover:bg-green-400 focus:bg-green-400 active:bg-green-600 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-indigo-600 transition ease-in-out duration-150 shadow-sm">
                <i class="bi bi-plus-lg mr-2"></i>
                Nueva Columna
            </button>
            <a href="<?= url('/issues/tasks/kanban') ?>"
               class="inline-flex items-center justify-center px-4 py-2 bg-indigo-500 text-white border border-transparent rounded-lg font-semibold text-sm hover:bg-indigo-400 focus:bg-indigo-400 active:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-indigo-600 transition ease-in-out duration-150 shadow-sm">
                <i class="bi bi-kanban mr-2"></i>
                Ver Tablero
            </a>
        </div>
    </div>
</div>

<!-- Columns Management -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Columnas del Tablero</h2>
    
    <div class="space-y-4" id="columnsList">
        <!-- Column 1: To Do -->
        <div class="flex items-center justify-between p-4 bg-gray-50 border border-gray-200 rounded-lg" data-column-id="1">
            <div class="flex items-center space-x-4">
                <div class="w-4 h-4 bg-gray-400 rounded-full"></div>
                <div>
                    <h3 class="font-medium text-gray-900">Por Hacer</h3>
                    <p class="text-sm text-gray-500">Tareas pendientes de iniciar</p>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <span class="px-2 py-1 bg-gray-200 text-gray-700 text-xs rounded-full">3 tareas</span>
                <button onclick="editColumn(1)" class="text-gray-400 hover:text-gray-600">
                    <i class="bi bi-pencil"></i>
                </button>
                <button onclick="deleteColumn(1)" class="text-red-400 hover:text-red-600">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>

        <!-- Column 2: In Progress -->
        <div class="flex items-center justify-between p-4 bg-blue-50 border border-blue-200 rounded-lg" data-column-id="2">
            <div class="flex items-center space-x-4">
                <div class="w-4 h-4 bg-blue-500 rounded-full"></div>
                <div>
                    <h3 class="font-medium text-gray-900">En Progreso</h3>
                    <p class="text-sm text-gray-500">Tareas actualmente en desarrollo</p>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <span class="px-2 py-1 bg-blue-200 text-blue-700 text-xs rounded-full">2 tareas</span>
                <button onclick="editColumn(2)" class="text-gray-400 hover:text-gray-600">
                    <i class="bi bi-pencil"></i>
                </button>
                <button onclick="deleteColumn(2)" class="text-red-400 hover:text-red-600">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>

        <!-- Column 3: Review -->
        <div class="flex items-center justify-between p-4 bg-yellow-50 border border-yellow-200 rounded-lg" data-column-id="3">
            <div class="flex items-center space-x-4">
                <div class="w-4 h-4 bg-yellow-500 rounded-full"></div>
                <div>
                    <h3 class="font-medium text-gray-900">En Revisión</h3>
                    <p class="text-sm text-gray-500">Tareas listas para revisión</p>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <span class="px-2 py-1 bg-yellow-200 text-yellow-700 text-xs rounded-full">1 tarea</span>
                <button onclick="editColumn(3)" class="text-gray-400 hover:text-gray-600">
                    <i class="bi bi-pencil"></i>
                </button>
                <button onclick="deleteColumn(3)" class="text-red-400 hover:text-red-600">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>

        <!-- Column 4: Done -->
        <div class="flex items-center justify-between p-4 bg-green-50 border border-green-200 rounded-lg" data-column-id="4">
            <div class="flex items-center space-x-4">
                <div class="w-4 h-4 bg-green-500 rounded-full"></div>
                <div>
                    <h3 class="font-medium text-gray-900">Completado</h3>
                    <p class="text-sm text-gray-500">Tareas finalizadas</p>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <span class="px-2 py-1 bg-green-200 text-green-700 text-xs rounded-full">2 tareas</span>
                <button onclick="editColumn(4)" class="text-gray-400 hover:text-gray-600">
                    <i class="bi bi-pencil"></i>
                </button>
                <button onclick="deleteColumn(4)" class="text-red-400 hover:text-red-600">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Column Settings -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Configuración de Columnas</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h3 class="text-lg font-medium text-gray-900 mb-3">Orden de Columnas</h3>
            <div class="space-y-2" id="columnOrder">
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg cursor-move column-item" draggable="true">
                    <div class="flex items-center space-x-3">
                        <i class="bi bi-grip-vertical text-gray-400"></i>
                        <span class="font-medium">Por Hacer</span>
                    </div>
                    <span class="text-sm text-gray-500">Posición 1</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg cursor-move column-item" draggable="true">
                    <div class="flex items-center space-x-3">
                        <i class="bi bi-grip-vertical text-gray-400"></i>
                        <span class="font-medium">En Progreso</span>
                    </div>
                    <span class="text-sm text-gray-500">Posición 2</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg cursor-move column-item" draggable="true">
                    <div class="flex items-center space-x-3">
                        <i class="bi bi-grip-vertical text-gray-400"></i>
                        <span class="font-medium">En Revisión</span>
                    </div>
                    <span class="text-sm text-gray-500">Posición 3</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg cursor-move column-item" draggable="true">
                    <div class="flex items-center space-x-3">
                        <i class="bi bi-grip-vertical text-gray-400"></i>
                        <span class="font-medium">Completado</span>
                    </div>
                    <span class="text-sm text-gray-500">Posición 4</span>
                </div>
            </div>
        </div>
        
        <div>
            <h3 class="text-lg font-medium text-gray-900 mb-3">Configuración Global</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="font-medium text-gray-900">Límite de tareas por columna</div>
                        <div class="text-sm text-gray-500">Establecer máximo de tareas por columna</div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                </div>
                
                <div class="flex items-center justify-between">
                    <div>
                        <div class="font-medium text-gray-900">Notificaciones automáticas</div>
                        <div class="text-sm text-gray-500">Alertar cuando se muevan tareas</div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer" checked>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                </div>
                
                <div class="flex items-center justify-between">
                    <div>
                        <div class="font-medium text-gray-900">Archivar tareas completadas</div>
                        <div class="text-sm text-gray-500">Mover automáticamente a archivo</div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Column Modal -->
<div id="columnModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-10 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900" id="modalTitle">Nueva Columna</h3>
                <button onclick="closeColumnModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="bi bi-x-lg text-xl"></i>
                </button>
            </div>
            
            <form id="columnForm" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nombre de la Columna</label>
                    <input type="text" name="name" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                           placeholder="Nombre de la columna">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Descripción</label>
                    <textarea name="description" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                              placeholder="Descripción de la columna"></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Color</label>
                    <div class="grid grid-cols-6 gap-2">
                        <button type="button" class="w-8 h-8 bg-gray-400 rounded-full border-2 border-transparent hover:border-gray-600" data-color="gray"></button>
                        <button type="button" class="w-8 h-8 bg-blue-500 rounded-full border-2 border-transparent hover:border-blue-700" data-color="blue"></button>
                        <button type="button" class="w-8 h-8 bg-yellow-500 rounded-full border-2 border-transparent hover:border-yellow-700" data-color="yellow"></button>
                        <button type="button" class="w-8 h-8 bg-green-500 rounded-full border-2 border-transparent hover:border-green-700" data-color="green"></button>
                        <button type="button" class="w-8 h-8 bg-red-500 rounded-full border-2 border-transparent hover:border-red-700" data-color="red"></button>
                        <button type="button" class="w-8 h-8 bg-purple-500 rounded-full border-2 border-transparent hover:border-purple-700" data-color="purple"></button>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Límite de Tareas</label>
                    <input type="number" name="taskLimit" min="0"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                           placeholder="0 = Sin límite">
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeColumnModal()"
                            class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700">
                        Guardar Columna
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $this->stop(); ?>


<?php $this->start('scripts'); ?>
<script>
let selectedColor = 'gray';
let editingColumnId = null;
let columnSortable = null;

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    initializeColumnManagement();
    initializeColumnSortable();
});

function initializeColumnManagement() {
    // Color selection
    document.querySelectorAll('[data-color]').forEach(button => {
        button.addEventListener('click', function() {
            // Remove previous selection
            document.querySelectorAll('[data-color]').forEach(btn => {
                btn.classList.remove('border-2', 'border-gray-600');
            });
            
            // Add selection to current button
            this.classList.add('border-2', 'border-gray-600');
            selectedColor = this.getAttribute('data-color');
        });
    });
    
    // Form submission
    document.getElementById('columnForm').addEventListener('submit', function(e) {
        e.preventDefault();
        handleColumnSubmit();
    });
}

function initializeColumnSortable() {
    // Use the global SortableHelper
    columnSortable = window.SortableHelper.initColumns('#columnOrder');
}

function updateColumnPositions() {
    const items = document.querySelectorAll('#columnOrder [draggable="true"]');
    items.forEach((item, index) => {
        const positionSpan = item.querySelector('.text-sm.text-gray-500');
        if (positionSpan) {
            positionSpan.textContent = `Posición ${index + 1}`;
        }
    });
}

// Column management functions
function addNewColumn() {
    editingColumnId = null;
    document.getElementById('modalTitle').textContent = 'Nueva Columna';
    document.getElementById('columnForm').reset();
    document.getElementById('columnModal').classList.remove('hidden');
}

function editColumn(columnId) {
    editingColumnId = columnId;
    document.getElementById('modalTitle').textContent = 'Editar Columna';
    
    // Fill form with existing data
    const column = document.querySelector(`[data-column-id="${columnId}"]`);
    const name = column.querySelector('h3').textContent;
    const description = column.querySelector('p').textContent;
    
    document.querySelector('input[name="name"]').value = name;
    document.querySelector('textarea[name="description"]').value = description;
    
    document.getElementById('columnModal').classList.remove('hidden');
}

function deleteColumn(columnId) {
    if (confirm('¿Estás seguro de que quieres eliminar esta columna? Las tareas se moverán a la columna "Por Hacer".')) {
        const column = document.querySelector(`[data-column-id="${columnId}"]`);
        column.remove();
        showNotification('Columna eliminada', 'success');
    }
}

function closeColumnModal() {
    document.getElementById('columnModal').classList.add('hidden');
    editingColumnId = null;
}

function handleColumnSubmit() {
    const formData = new FormData(document.getElementById('columnForm'));
    const name = formData.get('name');
    const description = formData.get('description');
    const taskLimit = formData.get('taskLimit');
    
    if (editingColumnId) {
        // Update existing column
        const column = document.querySelector(`[data-column-id="${editingColumnId}"]`);
        column.querySelector('h3').textContent = name;
        column.querySelector('p').textContent = description;
        
        showNotification('Columna actualizada', 'success');
    } else {
        // Create new column
        const newColumnId = Date.now();
        const newColumn = createColumnElement(newColumnId, name, description, selectedColor);
        
        document.getElementById('columnsList').appendChild(newColumn);
        showNotification('Columna creada', 'success');
    }
    
    closeColumnModal();
}

function createColumnElement(id, name, description, color) {
    const colorClasses = {
        'gray': 'bg-gray-50 border-gray-200',
        'blue': 'bg-blue-50 border-blue-200',
        'yellow': 'bg-yellow-50 border-yellow-200',
        'green': 'bg-green-50 border-green-200',
        'red': 'bg-red-50 border-red-200',
        'purple': 'bg-purple-50 border-purple-200'
    };
    
    const colorDots = {
        'gray': 'bg-gray-400',
        'blue': 'bg-blue-500',
        'yellow': 'bg-yellow-500',
        'green': 'bg-green-500',
        'red': 'bg-red-500',
        'purple': 'bg-purple-500'
    };
    
    const colorBadges = {
        'gray': 'bg-gray-200 text-gray-700',
        'blue': 'bg-blue-200 text-blue-700',
        'yellow': 'bg-yellow-200 text-yellow-700',
        'green': 'bg-green-200 text-green-700',
        'red': 'bg-red-200 text-red-700',
        'purple': 'bg-purple-200 text-purple-700'
    };
    
    const div = document.createElement('div');
    div.className = `flex items-center justify-between p-4 ${colorClasses[color]} border rounded-lg`;
    div.setAttribute('data-column-id', id);
    
    div.innerHTML = `
        <div class="flex items-center space-x-4">
            <div class="w-4 h-4 ${colorDots[color]} rounded-full"></div>
            <div>
                <h3 class="font-medium text-gray-900">${name}</h3>
                <p class="text-sm text-gray-500">${description}</p>
            </div>
        </div>
        <div class="flex items-center space-x-2">
            <span class="px-2 py-1 ${colorBadges[color]} text-xs rounded-full">0 tareas</span>
            <button onclick="editColumn(${id})" class="text-gray-400 hover:text-gray-600">
                <i class="bi bi-pencil"></i>
            </button>
            <button onclick="deleteColumn(${id})" class="text-red-400 hover:text-red-600">
                <i class="bi bi-trash"></i>
            </button>
        </div>
    `;
    
    return div;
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
