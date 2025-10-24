<?php
/**
 * Componente de tabla totalmente genérico y reutilizable
 * Compatible con cualquier módulo del sistema
 * 
 * @param array $config Configuración de la tabla
 * @param array $data Datos para mostrar
 * @param array $options Opciones adicionales
 * @param array $pagination Datos de paginación (opcional)
 */

// Configuración por defecto completamente genérica
$defaultConfig = [
    // Identificación
    'id' => 'generic-table-' . uniqid(),
    'module' => 'generic', // Módulo del sistema (users, products, orders, etc.)
    
    // Funcionalidades principales
    'responsive' => true,
    'selectable' => false,
    'sortable' => true,
    'filterable' => false,
    'searchable' => false,
    'pagination' => false,
    'export_enabled' => false,
    'bulk_actions_enabled' => false,
    'refresh_enabled' => true,
    
    // Configuración de datos
    'data_key' => 'id', // Campo que se usa como clave única
    'data_fields' => [], // Campos específicos a mostrar (filtro de datos)
    
    // Apariencia y estilo
    'size' => 'default', // sm, default, lg
    'striped' => true,
    'hover' => true,
    'bordered' => false,
    'compact' => false,
    'rounded' => true,
    'shadow' => true,
    
    // Estados y mensajes
    'loading' => false,
    'empty_message' => 'No se encontraron registros',
    'empty_icon' => 'bi-inbox',
    'loading_message' => 'Cargando datos...',
    
    // Configuración de columnas y contenido
    'columns' => [],
    'filters' => [],
    'actions' => [],
    
    // Configuración de búsqueda
    'search_placeholder' => 'Buscar...',
    'search_fields' => [], // Campos específicos donde buscar
    
    // Configuración de exportación
    'export_formats' => ['csv', 'excel', 'pdf'],
    'export_filename' => null, // Se genera automáticamente si es null
    
    // Configuración de acciones masivas
    'bulk_actions' => [
        'activate' => ['label' => 'Activar', 'icon' => 'bi-check-circle'],
        'deactivate' => ['label' => 'Desactivar', 'icon' => 'bi-x-circle'],
        'delete' => ['label' => 'Eliminar', 'icon' => 'bi-trash', 'danger' => true]
    ],
    
    // Configuración de paginación
    'pagination_size' => 15,
    'pagination_sizes' => [10, 15, 25, 50, 100],
    
    // Configuración de ordenamiento
    'default_sort' => null, // ['field' => 'id', 'direction' => 'asc']
    'sortable_fields' => [], // Campos específicos que se pueden ordenar
    
    // Configuración de filtros
    'filter_operators' => [
        'equals' => 'Igual a',
        'contains' => 'Contiene',
        'starts_with' => 'Empieza con',
        'ends_with' => 'Termina con',
        'greater_than' => 'Mayor que',
        'less_than' => 'Menor que',
        'between' => 'Entre'
    ],
    
    // Configuración de acciones
    'action_icons' => [
        'view' => 'bi-eye',
        'edit' => 'bi-pencil',
        'delete' => 'bi-trash',
        'copy' => 'bi-copy',
        'download' => 'bi-download',
        'print' => 'bi-printer',
        'share' => 'bi-share',
        'archive' => 'bi-archive',
        'restore' => 'bi-arrow-clockwise',
        'activate' => 'bi-toggle-on',
        'deactivate' => 'bi-toggle-off'
    ],
    
    // Configuración de formateadores
    'formatters' => [
        'date' => ['format' => 'd/m/Y', 'locale' => 'es'],
        'datetime' => ['format' => 'd/m/Y H:i', 'locale' => 'es'],
        'currency' => ['symbol' => '$', 'decimals' => 2, 'locale' => 'es'],
        'number' => ['decimals' => 0, 'locale' => 'es'],
        'percentage' => ['decimals' => 1, 'locale' => 'es']
    ],
    
    // Configuración de validación
    'validation' => [
        'required_fields' => [],
        'unique_fields' => [],
        'email_fields' => [],
        'url_fields' => []
    ]
];

// Merge con configuración personalizada
$config = array_merge($defaultConfig, $config ?? []);
$data = $data ?? [];
$options = array_merge([
    'csrf_token' => csrf_token(),
    'base_url' => '/',
    'ajax_url' => null,
    'export_enabled' => false,
    'bulk_actions_enabled' => false,
    'refresh_interval' => null
], $options ?? []);

// Generar clases CSS dinámicamente
$tableClasses = ['min-w-full', 'divide-y', 'divide-gray-200'];
if ($config['striped']) $tableClasses[] = 'divide-gray-200';
if ($config['bordered']) $tableClasses[] = 'border border-gray-200';
if ($config['compact']) $tableClasses[] = 'text-sm';

$sizeClasses = [
    'sm' => 'text-xs',
    'default' => 'text-sm',
    'lg' => 'text-base'
];
$tableClasses[] = $sizeClasses[$config['size']] ?? $sizeClasses['default'];

$containerClasses = ['bg-white', 'shadow', 'rounded-lg', 'overflow-hidden'];
if ($config['responsive']) $containerClasses[] = 'overflow-x-auto';
?>

<div id="<?= $this->e($config['id']) ?>-container" class="<?= implode(' ', $containerClasses) ?>">
    
    <!-- Header de la tabla con acciones -->
    <?php if ($config['searchable'] || $config['filterable'] || $config['export_enabled'] || $config['bulk_actions_enabled']): ?>
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <!-- Búsqueda -->
                    <?php if ($config['searchable']): ?>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="bi bi-search text-gray-400"></i>
                            </div>
                            <input type="text" 
                                   id="<?= $this->e($config['id']) ?>-search"
                                   placeholder="Buscar..."
                                   class="form-input pl-10 pr-4 py-2 w-64 border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    <?php endif; ?>
                    
                    <!-- Filtros -->
                    <?php if ($config['filterable'] && !empty($config['filters'])): ?>
                        <div class="flex items-center space-x-2">
                            <?php foreach ($config['filters'] as $filter): ?>
                                <select id="<?= $this->e($config['id']) ?>-filter-<?= $this->e($filter['key']) ?>"
                                        class="form-select text-sm border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value=""><?= $this->e($filter['label']) ?></option>
                                    <?php foreach ($filter['options'] as $value => $label): ?>
                                        <option value="<?= $this->e($value) ?>"><?= $this->e($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="flex items-center space-x-2">
                    <!-- Acciones masivas -->
                    <?php if ($config['bulk_actions_enabled']): ?>
                        <div id="<?= $this->e($config['id']) ?>-bulk-actions" class="hidden">
                            <button type="button" 
                                    class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors text-sm">
                                <i class="bi bi-gear mr-2"></i>
                                Acciones Masivas
                            </button>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Exportar -->
                    <?php if ($config['export_enabled']): ?>
                        <button type="button" 
                                id="<?= $this->e($config['id']) ?>-export"
                                class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors text-sm">
                            <i class="bi bi-download mr-2"></i>
                            Exportar
                        </button>
                    <?php endif; ?>
                    
                    <!-- Refrescar -->
                    <button type="button" 
                            id="<?= $this->e($config['id']) ?>-refresh"
                            class="bg-gray-100 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-200 transition-colors text-sm">
                        <i class="bi bi-arrow-clockwise mr-2"></i>
                        Refrescar
                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Contenido de la tabla -->
    <div class="relative">
        <!-- Loading overlay -->
        <?php if ($config['loading']): ?>
            <div id="<?= $this->e($config['id']) ?>-loading" class="absolute inset-0 bg-white bg-opacity-75 flex items-center justify-center z-10">
                <div class="flex items-center space-x-2">
                    <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
                    <span class="text-sm text-gray-600">Cargando...</span>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Tabla -->
        <table id="<?= $this->e($config['id']) ?>" class="<?= implode(' ', $tableClasses) ?>">
            
            <!-- Header -->
            <thead class="bg-gray-50">
                <tr>
                    <!-- Checkbox para selección múltiple -->
                    <?php if ($config['selectable']): ?>
                        <th class="px-6 py-3 text-left">
                            <input type="checkbox" 
                                   id="<?= $this->e($config['id']) ?>-select-all"
                                   class="form-checkbox h-4 w-4 text-blue-600 transition duration-150 ease-in-out">
                        </th>
                    <?php endif; ?>
                    
                    <!-- Columnas -->
                    <?php foreach ($config['columns'] as $column): ?>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <?php if ($config['sortable'] && ($column['sortable'] ?? true)): ?>
                                <button type="button" 
                                        class="flex items-center space-x-1 hover:text-gray-700 transition-colors"
                                        data-sort="<?= $this->e($column['key']) ?>">
                                    <span><?= $this->e($column['label']) ?></span>
                                    <i class="bi bi-arrow-down-up text-gray-400"></i>
                                </button>
                            <?php else: ?>
                                <?= $this->e($column['label']) ?>
                            <?php endif; ?>
                        </th>
                    <?php endforeach; ?>
                    
                    <!-- Columna de acciones -->
                    <?php if (!empty($config['actions'])): ?>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Acciones
                        </th>
                    <?php endif; ?>
                </tr>
            </thead>
            
            <!-- Body -->
            <tbody id="<?= $this->e($config['id']) ?>-body" class="bg-white divide-y divide-gray-200">
                <?php if (empty($data)): ?>
                    <!-- Estado vacío -->
                    <tr>
                        <td colspan="<?= count($config['columns']) + ($config['selectable'] ? 1 : 0) + (!empty($config['actions']) ? 1 : 0) ?>" 
                            class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center space-y-4">
                                <i class="bi <?= $this->e($config['empty_icon']) ?> text-4xl text-gray-300"></i>
                                <div>
                                    <h3 class="text-lg font-medium text-gray-900 mb-1">Sin datos</h3>
                                    <p class="text-sm text-gray-500"><?= $this->e($config['empty_message']) ?></p>
                                </div>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <!-- Filas de datos -->
                    <?php foreach ($data as $index => $row): ?>
                        <tr class="<?= $config['hover'] ? 'hover:bg-gray-50' : '' ?> <?= $config['striped'] && $index % 2 === 1 ? 'bg-gray-50' : '' ?> transition-colors">
                            
                            <!-- Checkbox de selección -->
                            <?php if ($config['selectable']): ?>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <input type="checkbox" 
                                           name="selected_rows[]" 
                                           value="<?= $this->e($row['id'] ?? $index) ?>"
                                           class="form-checkbox h-4 w-4 text-blue-600 transition duration-150 ease-in-out">
                                </td>
                            <?php endif; ?>
                            
                            <!-- Celdas de datos -->
                            <?php foreach ($config['columns'] as $column): ?>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php
                                    $value = $row[$column['key']] ?? '';
                                    $formattedValue = $value;
                                    
                                    // Formatear el valor según el tipo
                                    if (isset($column['formatter'])) {
                                        if (is_callable($column['formatter'])) {
                                            $formattedValue = $column['formatter']($value, $row);
                                        } elseif (is_string($column['formatter'])) {
                                            switch ($column['formatter']) {
                                                case 'date':
                                                    $formattedValue = $value ? date('d/m/Y', strtotime($value)) : 'N/A';
                                                    break;
                                                case 'datetime':
                                                    $formattedValue = $value ? date('d/m/Y H:i', strtotime($value)) : 'N/A';
                                                    break;
                                                case 'currency':
                                                    $formattedValue = $value ? '$' . number_format($value, 2) : '$0.00';
                                                    break;
                                                case 'number':
                                                    $formattedValue = $value ? number_format($value) : '0';
                                                    break;
                                                case 'boolean':
                                                    $formattedValue = $value ? 
                                                        '<i class="bi bi-check-circle text-green-500"></i> Sí' : 
                                                        '<i class="bi bi-x-circle text-red-500"></i> No';
                                                    break;
                                                case 'badge':
                                                    $badgeClass = $column['badge_class'] ?? 'bg-gray-100 text-gray-800';
                                                    $formattedValue = '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ' . $badgeClass . '">' . $this->e($value) . '</span>';
                                                    break;
                                            }
                                        }
                                    }
                                    
                                    echo $formattedValue;
                                    ?>
                                </td>
                            <?php endforeach; ?>
                            
                            <!-- Acciones -->
                            <?php if (!empty($config['actions'])): ?>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-2">
                                        <?php foreach ($config['actions'] as $action): ?>
                                            <?php
                                            $actionUrl = $action['url'];
                                            if (is_callable($actionUrl)) {
                                                $actionUrl = $actionUrl($row);
                                            } else {
                                                // Reemplazar placeholders en la URL
                                                $actionUrl = str_replace(['{id}', '{slug}'], [$row['id'] ?? '', $row['slug'] ?? ''], $actionUrl);
                                            }
                                            
                                            $actionClass = $action['class'] ?? 'text-blue-600 hover:text-blue-900';
                                            $actionIcon = $action['icon'] ?? 'bi-eye';
                                            $actionTitle = $action['title'] ?? 'Acción';
                                            ?>
                                            <?php if ($action['type'] === 'button'): ?>
                                                <button type="button" 
                                                        onclick="<?= $this->e($action['onclick'] ?? '') ?>"
                                                        class="<?= $this->e($actionClass) ?> transition-colors"
                                                        title="<?= $this->e($actionTitle) ?>">
                                                    <i class="bi <?= $this->e($actionIcon) ?>"></i>
                                                </button>
                                            <?php else: ?>
                                                <a href="<?= $this->e($actionUrl) ?>" 
                                                   class="<?= $this->e($actionClass) ?> transition-colors"
                                                   title="<?= $this->e($actionTitle) ?>">
                                                    <i class="bi <?= $this->e($actionIcon) ?>"></i>
                                                </a>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Paginación -->
    <?php if ($config['pagination'] && isset($pagination)): ?>
        <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
            <div class="flex-1 flex justify-between sm:hidden">
                <?php if ($pagination['current_page'] > 1): ?>
                    <a href="<?= $pagination['previous_url'] ?>" 
                       class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Anterior
                    </a>
                <?php endif; ?>
                <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                    <a href="<?= $pagination['next_url'] ?>" 
                       class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Siguiente
                    </a>
                <?php endif; ?>
            </div>
            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm text-gray-700">
                        Mostrando página <span class="font-medium"><?= $pagination['current_page'] ?></span> de 
                        <span class="font-medium"><?= $pagination['total_pages'] ?></span> páginas
                    </p>
                </div>
                <div>
                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                        <?php if ($pagination['current_page'] > 1): ?>
                            <a href="<?= $pagination['previous_url'] ?>" 
                               class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                        <?php endif; ?>
                        
                        <?php foreach ($pagination['page_links'] as $page => $url): ?>
                            <?php if ($page == $pagination['current_page']): ?>
                                <span class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-blue-50 text-sm font-medium text-blue-600">
                                    <?= $page ?>
                                </span>
                            <?php else: ?>
                                <a href="<?= $url ?>" 
                                   class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                                    <?= $page ?>
                                </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        
                        <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                            <a href="<?= $pagination['next_url'] ?>" 
                               class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        <?php endif; ?>
                    </nav>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- JavaScript del componente -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tableId = '<?= $this->e($config['id']) ?>';
    const table = document.getElementById(tableId);
    
    if (!table) return;
    
    // Inicializar funcionalidades
    <?php if ($config['selectable']): ?>
        initSelection(tableId);
    <?php endif; ?>
    
    <?php if ($config['sortable']): ?>
        initSorting(tableId);
    <?php endif; ?>
    
    <?php if ($config['searchable']): ?>
        initSearch(tableId);
    <?php endif; ?>
    
    <?php if ($config['filterable']): ?>
        initFilters(tableId);
    <?php endif; ?>
    
    <?php if ($config['bulk_actions_enabled']): ?>
        initBulkActions(tableId);
    <?php endif; ?>
    
    <?php if ($config['export_enabled']): ?>
        initExport(tableId);
    <?php endif; ?>
});

// Funciones de inicialización
<?php if ($config['selectable']): ?>
function initSelection(tableId) {
    const selectAll = document.getElementById(tableId + '-select-all');
    const checkboxes = document.querySelectorAll(`#${tableId}-body input[name="selected_rows[]"]`);
    
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateBulkActions(tableId);
        });
    }
    
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const checkedCount = document.querySelectorAll(`#${tableId}-body input[name="selected_rows[]"]:checked`).length;
            if (selectAll) {
                selectAll.checked = checkedCount === checkboxes.length;
                selectAll.indeterminate = checkedCount > 0 && checkedCount < checkboxes.length;
            }
            updateBulkActions(tableId);
        });
    });
}
<?php endif; ?>

<?php if ($config['sortable']): ?>
function initSorting(tableId) {
    const sortButtons = document.querySelectorAll(`#${tableId} th button[data-sort]`);
    
    sortButtons.forEach(button => {
        button.addEventListener('click', function() {
            const sortKey = this.getAttribute('data-sort');
            const currentSort = new URLSearchParams(window.location.search).get('sort');
            const currentOrder = new URLSearchParams(window.location.search).get('order');
            
            let newOrder = 'asc';
            if (currentSort === sortKey && currentOrder === 'asc') {
                newOrder = 'desc';
            }
            
            const url = new URL(window.location);
            url.searchParams.set('sort', sortKey);
            url.searchParams.set('order', newOrder);
            window.location.href = url.toString();
        });
    });
}
<?php endif; ?>

<?php if ($config['searchable']): ?>
function initSearch(tableId) {
    const searchInput = document.getElementById(tableId + '-search');
    
    if (searchInput) {
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                const url = new URL(window.location);
                if (this.value.trim()) {
                    url.searchParams.set('search', this.value.trim());
                } else {
                    url.searchParams.delete('search');
                }
                window.location.href = url.toString();
            }, 500); // Debounce de 500ms
        });
    }
}
<?php endif; ?>

<?php if ($config['filterable']): ?>
function initFilters(tableId) {
    const filterSelects = document.querySelectorAll(`select[id^="${tableId}-filter-"]`);
    
    filterSelects.forEach(select => {
        select.addEventListener('change', function() {
            const filterKey = this.id.replace(`${tableId}-filter-`, '');
            const url = new URL(window.location);
            
            if (this.value) {
                url.searchParams.set(filterKey, this.value);
            } else {
                url.searchParams.delete(filterKey);
            }
            
            window.location.href = url.toString();
        });
    });
}
<?php endif; ?>

<?php if ($config['bulk_actions_enabled']): ?>
function updateBulkActions(tableId) {
    const checkedCount = document.querySelectorAll(`#${tableId}-body input[name="selected_rows[]"]:checked`).length;
    const bulkActionsDiv = document.getElementById(tableId + '-bulk-actions');
    
    if (bulkActionsDiv) {
        if (checkedCount > 0) {
            bulkActionsDiv.classList.remove('hidden');
        } else {
            bulkActionsDiv.classList.add('hidden');
        }
    }
}

function initBulkActions(tableId) {
    const bulkButton = document.querySelector(`#${tableId}-bulk-actions button`);
    
    if (bulkButton) {
        bulkButton.addEventListener('click', function() {
            const selectedIds = Array.from(document.querySelectorAll(`#${tableId}-body input[name="selected_rows[]"]:checked`))
                .map(checkbox => checkbox.value);
            
            if (selectedIds.length === 0) {
                showAlert('warning', 'Por favor, selecciona al menos un elemento.');
                return;
            }
            
            // Aquí puedes implementar las acciones masivas específicas
            console.log('Elementos seleccionados:', selectedIds);
        });
    }
}
<?php endif; ?>

<?php if ($config['export_enabled']): ?>
function initExport(tableId) {
    const exportButton = document.getElementById(tableId + '-export');
    
    if (exportButton) {
        exportButton.addEventListener('click', function() {
            const url = new URL(window.location);
            url.pathname = url.pathname.replace('/index', '/export');
            
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Exportar Datos',
                    text: '¿Qué formato prefieres para la exportación?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Excel',
                    cancelButtonText: 'CSV',
                    showDenyButton: true,
                    denyButtonText: 'PDF'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = url.toString() + '?format=excel';
                    } else if (result.isDenied) {
                        window.location.href = url.toString() + '?format=pdf';
                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                        window.location.href = url.toString() + '?format=csv';
                    }
                });
            } else {
                window.location.href = url.toString() + '?format=csv';
            }
        });
    }
}
<?php endif; ?>

function showAlert(type, message) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: type,
            title: type === 'error' ? 'Error' : type === 'success' ? 'Éxito' : 'Advertencia',
            text: message,
            confirmButtonText: 'Entendido'
        });
    } else {
        alert(message);
    }
}
</script>
