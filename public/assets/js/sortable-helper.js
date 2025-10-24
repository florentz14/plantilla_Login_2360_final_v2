/**
 * SortableJS Helper Functions
 * Funciones globales para manejar drag and drop con SortableJS
 * 
 * Dependencies:
 * - SortableJS 1.15.0 (local: /assets/js/sortable.min.js)
 * - CSS Styles (local: /assets/css/sortable.css)
 * 
 * Version: 1.0.0
 * Updated: 2024-09-29
 */

// Global variables
window.SortableHelper = {
    instances: [],
    
    /**
     * Initialize SortableJS for Kanban columns
     * @param {string} containerSelector - Selector for the container
     * @param {object} options - SortableJS options
     */
    initKanban: function(containerSelector, options = {}) {
        const defaultOptions = {
            group: 'kanban-tasks',
            animation: 200,
            ghostClass: 'sortable-ghost',
            chosenClass: 'sortable-chosen',
            dragClass: 'sortable-drag',
            handle: '.cursor-move',
            onStart: function(evt) {
                evt.item.classList.add('opacity-50', 'rotate-2');
                if (window.showNotification) {
                    window.showNotification('Arrastrando tarea...', 'info');
                }
            },
            onEnd: function(evt) {
                evt.item.classList.remove('opacity-50', 'rotate-2');
                
                const newColumn = evt.to.closest('[data-column]');
                const newColumnId = newColumn.getAttribute('data-column');
                const taskId = evt.item.getAttribute('data-task-id');
                
                // Update column counts
                if (window.updateColumnCounts) {
                    window.updateColumnCounts();
                }
                
                // Show success message
                if (window.showNotification) {
                    const columnNames = {
                        'todo': 'Por Hacer',
                        'in-progress': 'En Progreso',
                        'review': 'En Revisión',
                        'done': 'Completado'
                    };
                    window.showNotification(`Tarea movida a ${columnNames[newColumnId] || newColumnId}`, 'success');
                }
                
                // Update task status via API
                if (window.updateTaskStatus) {
                    window.updateTaskStatus(taskId, newColumnId);
                }
            },
            onMove: function(evt) {
                const targetColumn = evt.to.closest('[data-column]');
                if (targetColumn) {
                    targetColumn.classList.add('ring-2', 'ring-blue-300', 'bg-blue-50');
                }
            },
            onLeave: function(evt) {
                const targetColumn = evt.to.closest('[data-column]');
                if (targetColumn) {
                    targetColumn.classList.remove('ring-2', 'ring-blue-300', 'bg-blue-50');
                }
            }
        };
        
        const finalOptions = { ...defaultOptions, ...options };
        const container = document.querySelector(containerSelector);
        
        if (container) {
            const sortable = new Sortable(container, finalOptions);
            this.instances.push({
                container: containerSelector,
                instance: sortable,
                type: 'kanban'
            });
            return sortable;
        }
        
        return null;
    },
    
    /**
     * Initialize SortableJS for column management
     * @param {string} containerSelector - Selector for the container
     * @param {object} options - SortableJS options
     */
    initColumns: function(containerSelector, options = {}) {
        const defaultOptions = {
            animation: 200,
            ghostClass: 'sortable-ghost',
            chosenClass: 'sortable-chosen',
            dragClass: 'sortable-drag',
            handle: '.bi-grip-vertical',
            onStart: function(evt) {
                evt.item.classList.add('opacity-50', 'rotate-1');
                if (window.showNotification) {
                    window.showNotification('Reordenando columnas...', 'info');
                }
            },
            onEnd: function(evt) {
                evt.item.classList.remove('opacity-50', 'rotate-1');
                
                if (window.updateColumnPositions) {
                    window.updateColumnPositions();
                }
                
                if (window.showNotification) {
                    window.showNotification('Orden de columnas actualizado', 'success');
                }
            }
        };
        
        const finalOptions = { ...defaultOptions, ...options };
        const container = document.querySelector(containerSelector);
        
        if (container) {
            const sortable = new Sortable(container, finalOptions);
            this.instances.push({
                container: containerSelector,
                instance: sortable,
                type: 'columns'
            });
            return sortable;
        }
        
        return null;
    },
    
    /**
     * Initialize multiple Kanban columns
     * @param {Array} columns - Array of column configurations
     */
    initKanbanBoard: function(columns) {
        const instances = [];
        
        columns.forEach(column => {
            const sortable = this.initKanban(column.selector, column.options);
            if (sortable) {
                instances.push({
                    columnId: column.id,
                    instance: sortable
                });
            }
        });
        
        return instances;
    },
    
    /**
     * Destroy all SortableJS instances
     */
    destroyAll: function() {
        this.instances.forEach(item => {
            if (item.instance && item.instance.destroy) {
                item.instance.destroy();
            }
        });
        this.instances = [];
    },
    
    /**
     * Destroy specific instance
     * @param {string} containerSelector - Selector for the container
     */
    destroy: function(containerSelector) {
        const index = this.instances.findIndex(item => item.container === containerSelector);
        if (index !== -1) {
            const item = this.instances[index];
            if (item.instance && item.instance.destroy) {
                item.instance.destroy();
            }
            this.instances.splice(index, 1);
        }
    },
    
    /**
     * Get instance by container selector
     * @param {string} containerSelector - Selector for the container
     */
    getInstance: function(containerSelector) {
        const item = this.instances.find(item => item.container === containerSelector);
        return item ? item.instance : null;
    }
};

// Global helper functions
window.updateColumnCounts = function() {
    const columns = document.querySelectorAll('[data-column]');
    columns.forEach(column => {
        const columnId = column.getAttribute('data-column');
        const taskCount = column.querySelectorAll('[data-task-id]').length;
        const countElement = column.querySelector('.rounded-full');
        if (countElement) {
            countElement.textContent = taskCount;
        }
    });
};

window.updateColumnPositions = function() {
    const items = document.querySelectorAll('#columnOrder [draggable="true"]');
    items.forEach((item, index) => {
        const positionSpan = item.querySelector('.text-sm.text-gray-500');
        if (positionSpan) {
            positionSpan.textContent = `Posición ${index + 1}`;
        }
    });
};

window.updateTaskStatus = function(taskId, newStatus) {
    // Simulate API call
    console.log(`Updating task ${taskId} to status ${newStatus}`);
    // In a real application, you would make an API call here
    // fetch('/api/tasks/' + taskId, {
    //     method: 'PUT',
    //     headers: { 'Content-Type': 'application/json' },
    //     body: JSON.stringify({ status: newStatus })
    // });
};

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 SortableJS Helper loaded');
});
