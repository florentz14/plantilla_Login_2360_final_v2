<?php
/**
 * @var array $users List of user objects with pagination data
 * @var array $stats Statistics data
 * @var string $search Search term
 * @var \App\Core\View $this
 */

use App\Helpers\TableHelper;

$title = 'Gestión de Usuarios';
$active = 'users';

// Manejar tanto array como objeto Paginator
$userData = is_array($users) ? ($users['data'] ?? $users) : $users->items();
// Convertir Collection a array si es necesario
if (is_object($userData) && method_exists($userData, 'toArray')) {
    $userData = $userData->toArray();
}
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>

<div class="min-h-screen bg-gray-50 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Gestión de Usuarios</h1>
                    <p class="mt-2 text-sm text-gray-600">
                        Administra los usuarios del sistema y sus permisos
                    </p>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="/users/create" 
                       class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                        <i class="bi bi-plus-circle mr-2"></i>
                        Nuevo Usuario
                    </a>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                                <i class="bi bi-people text-white"></i>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Usuarios</dt>
                                <dd class="text-lg font-medium text-gray-900"><?= number_format(is_object($users) ? $users->total() : count($userData)) ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                                <i class="bi bi-check-circle text-white"></i>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Activos</dt>
                                <dd class="text-lg font-medium text-gray-900"><?= number_format($stats['active'] ?? 0) ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-purple-500 rounded-md flex items-center justify-center">
                                <i class="bi bi-envelope-check text-white"></i>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Verificados</dt>
                                <dd class="text-lg font-medium text-gray-900"><?= number_format($stats['verified'] ?? 0) ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-orange-500 rounded-md flex items-center justify-center">
                                <i class="bi bi-calendar-day text-white"></i>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Nuevos Hoy</dt>
                                <dd class="text-lg font-medium text-gray-900"><?= number_format($stats['new_today'] ?? 0) ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search and Filters -->
        <div class="px-4 sm:px-6 py-4 bg-gray-50 border-b border-gray-200">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label for="search-input" class="block text-sm font-medium text-gray-700 mb-2">Buscar</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="bi bi-search text-gray-400"></i>
                        </div>
                        <input type="text" id="search-input" name="search" placeholder="Buscar usuarios..." 
                               value="<?= e($search ?? '') ?>"
                               autocomplete="off"
                               class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm bg-white transition-all duration-200"
                               style="pointer-events: auto !important; user-select: auto !important; -webkit-user-select: auto !important; -moz-user-select: auto !important; -ms-user-select: auto !important; cursor: text !important; position: relative !important; z-index: 10 !important;">
                    </div>
                </div>
                <div>
                    <label for="status-filter" class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="bi bi-chevron-down text-gray-400"></i>
                        </div>
                        <select id="status-filter" class="block w-full pl-3 pr-10 py-2.5 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm bg-white text-gray-900 appearance-none cursor-pointer transition-all duration-200 hover:border-gray-400">
                            <option value="">Todos los estados</option>
                            <option value="active" <?= (isset($status) && $status === 'active') ? 'selected' : '' ?>>🟢 Activo</option>
                            <option value="inactive" <?= (isset($status) && $status === 'inactive') ? 'selected' : '' ?>>🔴 Inactivo</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label for="role-filter" class="block text-sm font-medium text-gray-700 mb-2">Rol</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="bi bi-chevron-down text-gray-400"></i>
                        </div>
                        <select id="role-filter" class="block w-full pl-3 pr-10 py-2.5 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm bg-white text-gray-900 appearance-none cursor-pointer transition-all duration-200 hover:border-gray-400">
                            <option value="">Todos los roles</option>
                            <?php if (isset($roles) && is_array($roles)): ?>
                                <?php foreach ($roles as $roleOption): ?>
                                    <option value="<?= e($roleOption->nombre) ?>" <?= (isset($role) && $role === $roleOption->nombre) ? 'selected' : '' ?>>
                                        👤 <?= e($roleOption->nombre) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
                <div>
                    <label for="sort-filter" class="block text-sm font-medium text-gray-700 mb-2">Ordenar</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="bi bi-chevron-down text-gray-400"></i>
                        </div>
                        <select id="sort-filter" class="block w-full pl-3 pr-10 py-2.5 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm bg-white text-gray-900 appearance-none cursor-pointer transition-all duration-200 hover:border-gray-400">
                            <option value="nombre" <?= (isset($sort) && $sort === 'nombre') ? 'selected' : '' ?>>📝 Por nombre</option>
                            <option value="email" <?= (isset($sort) && $sort === 'email') ? 'selected' : '' ?>>📧 Por email</option>
                            <option value="fecha_registro" <?= (isset($sort) && $sort === 'fecha_registro') ? 'selected' : '' ?>>📅 Por fecha de registro</option>
                            <option value="id" <?= (isset($sort) && $sort === 'id') ? 'selected' : '' ?>>🔢 Por ID</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <?php
        // Configurar columnas para la tabla de usuarios
        $columns = [
            [
                'key' => 'checkbox',
                'label' => '<input type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">',
                'sortable' => false,
                'formatter' => function($value, $row) {
                    return '<input type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">';
                }
            ],
            [
                'key' => 'usuario',
                'label' => 'Usuario',
                'sortable' => true,
                'formatter' => function($value, $row) {
                    $nombre = $row->nombre ?? 'N/A';
                    $apellido = $row->apellido ?? '';
                    $id = $row->id ?? 'N/A';
                    $initial = strtoupper(substr($nombre, 0, 1));
                    
                    return '
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10">
                                <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-medium">
                                    ' . $initial . '
                                </div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">
                                    ' . e($nombre . ' ' . $apellido) . '
                                </div>
                                <div class="text-sm text-gray-500">
                                    ID: ' . e($id) . '
                                </div>
                            </div>
                        </div>
                    ';
                }
            ],
            [
                'key' => 'email',
                'label' => 'Email',
                'sortable' => true,
                'formatter' => function($value, $row) {
                    $email = $row->email ?? 'N/A';
                    $telefono = $row->telefono ?? 'Sin teléfono';
                    
                    return '
                        <div class="text-sm text-gray-900">' . e($email) . '</div>
                        <div class="text-sm text-gray-500">' . e($telefono) . '</div>
                    ';
                }
            ],
            [
                'key' => 'rol',
                'label' => 'Rol',
                'sortable' => true,
                'formatter' => function($value, $row) {
                    $rol = $row->rol ?? 'Sin rol';
                    return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">' . e($rol) . '</span>';
                }
            ],
            [
                'key' => 'estado',
                'label' => 'Estado',
                'sortable' => true,
                'formatter' => function($value, $row) {
                    $activo = $row->activo ?? false;
                    if ($activo) {
                        return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <span class="w-1.5 h-1.5 bg-green-400 rounded-full mr-1.5"></span>
                                    Activo
                                </span>';
                    } else {
                        return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <span class="w-1.5 h-1.5 bg-red-400 rounded-full mr-1.5"></span>
                                    Inactivo
                                </span>';
                    }
                }
            ],
            [
                'key' => 'registrado',
                'label' => 'Registrado',
                'sortable' => true,
                'formatter' => function($value, $row) {
                    $fecha = $row->fecha_registro ?? null;
                    return $fecha ? date('d/m/Y', strtotime($fecha)) : 'N/A';
                }
            ],
            [
                'key' => 'acciones',
                'label' => 'Acciones',
                'sortable' => false,
                'formatter' => function($value, $row) {
                    $id = $row->id ?? '';
                    return '
                        <div class="flex items-center justify-end space-x-2">
                            <a href="/users/' . e($id) . '" class="text-blue-600 hover:text-blue-900 transition-colors duration-200">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="/users/' . e($id) . '/edit" class="text-indigo-600 hover:text-indigo-900 transition-colors duration-200">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button onclick="deleteUser(' . e($id) . ')" class="text-red-600 hover:text-red-900 transition-colors duration-200">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    ';
                }
            ]
        ];

        // Configurar acciones masivas
        $bulkActions = [
            'activate' => 'Activar seleccionados',
            'deactivate' => 'Desactivar seleccionados',
            'delete' => 'Eliminar seleccionados'
        ];

        // Renderizar tabla con TableHelper
        echo TableHelper::render([
            'data' => $userData,
            'columns' => $columns,
            'bulkActions' => $bulkActions,
            'pagination' => $users,
            'emptyMessage' => 'No hay usuarios registrados',
            'emptyIcon' => 'bi-people',
            'emptyAction' => [
                'url' => '/users/create',
                'text' => 'Agregar Usuario',
                'icon' => 'bi-plus-circle'
            ]
        ]);
        ?>

    </div>
</div>

<style>
/* Asegurar que el input de búsqueda sea editable */
#search-input {
    pointer-events: auto !important;
    user-select: auto !important;
    -webkit-user-select: auto !important;
    -moz-user-select: auto !important;
    -ms-user-select: auto !important;
    cursor: text !important;
    position: relative !important;
    z-index: 10 !important;
    background-color: white !important;
    color: #333 !important;
}
</style>

<script>
// Funcionalidad de filtros y búsqueda
const searchInput = document.getElementById('search-input');
const statusFilter = document.getElementById('status-filter');
const roleFilter = document.getElementById('role-filter');
const sortFilter = document.getElementById('sort-filter');

// Asegurar que el input sea editable
if (searchInput) {
    searchInput.disabled = false;
    searchInput.readOnly = false;
    searchInput.style.pointerEvents = 'auto';
    searchInput.style.userSelect = 'auto';
    searchInput.style.cursor = 'text';
    searchInput.style.backgroundColor = 'white';
    searchInput.style.color = '#333';
}

// Debounce para el buscador
let searchTimeout;
function debounceSearch(func, delay) {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(func, delay);
}

// Función para aplicar filtros
function applyFilters() {
    const params = new URLSearchParams();
    
    // Buscador
    if (searchInput && searchInput.value.trim()) {
        params.set('search', searchInput.value.trim());
    }
    
    // Filtro de estado
    if (statusFilter && statusFilter.value) {
        params.set('status', statusFilter.value);
    }
    
    // Filtro de rol
    if (roleFilter && roleFilter.value) {
        params.set('role', roleFilter.value);
    }
    
    // Filtro de ordenamiento
    if (sortFilter && sortFilter.value) {
        params.set('sort', sortFilter.value);
    }
    
    // Construir URL
    const currentUrl = new URL(window.location);
    const newUrl = currentUrl.pathname + (params.toString() ? '?' + params.toString() : '');
    
    // Navegar a la nueva URL
    window.location.href = newUrl;
}

// Event listeners para el buscador
if (searchInput) {
    searchInput.addEventListener('input', function() {
        debounceSearch(applyFilters, 500); // 500ms de delay
    });
    
    // También aplicar al presionar Enter
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            clearTimeout(searchTimeout);
            applyFilters();
        }
    });
}

// Event listeners para los filtros
[statusFilter, roleFilter, sortFilter].forEach(filter => {
    if (filter) {
        filter.addEventListener('change', applyFilters);
    }
});

// Función para limpiar filtros
function clearFilters() {
    if (searchInput) searchInput.value = '';
    if (statusFilter) statusFilter.value = '';
    if (roleFilter) roleFilter.value = '';
    if (sortFilter) sortFilter.value = '';
    applyFilters();
}

// Agregar botón de limpiar filtros
const filtersContainer = document.querySelector('.grid.grid-cols-1.sm\\:grid-cols-2.lg\\:grid-cols-4');
if (filtersContainer && !document.getElementById('clear-filters-btn')) {
    const clearBtn = document.createElement('button');
    clearBtn.id = 'clear-filters-btn';
    clearBtn.type = 'button';
    clearBtn.className = 'mt-6 px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white text-sm font-medium rounded-lg transition-colors duration-200 flex items-center';
    clearBtn.innerHTML = '<i class="bi bi-x-circle mr-2"></i>Limpiar Filtros';
    clearBtn.onclick = clearFilters;
    
    const wrapper = document.createElement('div');
    wrapper.className = 'col-span-full flex justify-center';
    wrapper.appendChild(clearBtn);
    filtersContainer.appendChild(wrapper);
}

// Funciones globales para acciones
window.deleteUser = function(id) {
    if (confirm('¿Estás seguro de que quieres eliminar este usuario?')) {
        // Implementar eliminación con Axios
        console.log('Eliminar usuario:', id);
    }
};

window.toggleUserStatus = function(id) {
    // Implementar cambio de estado con Axios
    console.log('Cambiar estado usuario:', id);
};

window.loadUsers = function() {
    // Implementar recarga de usuarios
    window.location.reload();
};

window.exportUsers = function() {
    // Implementar exportación
    console.log('Exportar usuarios');
};

window.bulkAction = function(action) {
    // Implementar acciones masivas
    console.log('Acción masiva:', action);
};

window.clearFilters = clearFilters;

console.log('✅ Gestión de usuarios con TableHelper inicializada correctamente');
console.log('🔧 Funciones disponibles:', {
    deleteUser: 'Eliminar usuario individual',
    toggleUserStatus: 'Cambiar estado de usuario',
    loadUsers: 'Cargar usuarios con filtros',
    exportUsers: 'Exportar usuarios',
    bulkAction: 'Acciones masivas',
    clearFilters: 'Limpiar filtros'
});
console.log('🔍 Buscador y filtros activados');
</script>

<?php $this->stop(); ?>
