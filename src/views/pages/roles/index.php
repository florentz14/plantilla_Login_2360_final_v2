<?php
/**
 * @var array $roles List of role objects with pagination data
 * @var array $stats Statistics data
 * @var string $search Search term
 * @var \App\Core\View $this
 */

use App\Helpers\TableHelper;

$title = 'Gestión de Roles';
$active = 'roles';

// Función helper para mapear niveles jerárquicos usando UserLevel enum
function getNivelJerarquicoName($nivel) {
    // Usar el enum UserLevel oficial
    $userLevel = \App\Http\Enums\UserLevel::tryFromInt($nivel);
    
    if ($userLevel) {
        return $userLevel->label();
    }
    
    // Si no coincide con el enum, mostrar el número
    return "Nivel $nivel";
}


// Manejar tanto array como objeto Paginator
$roleData = is_array($roles) ? ($roles['data'] ?? $roles) : $roles->items();
// Convertir Collection a array si es necesario
if (is_object($roleData) && method_exists($roleData, 'toArray')) {
    $roleData = $roleData->toArray();
}

// Crear columnas para la tabla de roles
$columns = TableHelper::createColumns([
    'id' => 'ID',
    'nombre' => 'Nombre',
    'codigo' => 'Código',
    'descripcion' => 'Descripción',
    'nivel_jerarquico' => 'Nivel',
    'activo' => 'Estado',
    'es_sistema' => 'Sistema',
    'fecha_creacion' => 'Creado'
]);

// Configurar formateadores específicos
$columns[4]['formatter'] = function($value, $row) {
    return getNivelJerarquicoName($value);
};
$columns[5]['formatter'] = function($value, $row) {
    $classes = [
        true => 'bg-green-100 text-green-800',
        false => 'bg-red-100 text-red-800'
    ];
    $class = $classes[$value] ?? 'bg-gray-100 text-gray-800';
    $text = $value ? 'Activo' : 'Inactivo';
    return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ' . $class . '">' . $text . '</span>';
};
$columns[6]['formatter'] = function($value, $row) {
    $classes = [
        true => 'bg-blue-100 text-blue-800',
        false => 'bg-gray-100 text-gray-800'
    ];
    $class = $classes[$value] ?? 'bg-gray-100 text-gray-800';
    $text = $value ? 'Sistema' : 'Personalizado';
    return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ' . $class . '">' . $text . '</span>';
};
$columns[7]['formatter'] = function($value, $row) {
    return $value ? time_ago($value) : '-';
}; // created_at

// Crear acciones para la tabla
$actions = TableHelper::createActions([
    'view' => [
        'type' => 'link',
        'title' => 'Ver detalles',
        'icon' => 'bi-eye',
        'url' => '/roles/{id}',
        'class' => 'text-blue-600 hover:text-blue-900'
    ],
    'edit' => [
        'type' => 'link',
        'title' => 'Editar',
        'icon' => 'bi-pencil',
        'url' => '/roles/{id}/edit',
        'class' => 'text-indigo-600 hover:text-indigo-900'
    ],
    'permissions' => [
        'type' => 'link',
        'title' => 'Permisos',
        'icon' => 'bi-shield-check',
        'url' => '/roles/{id}/permissions',
        'class' => 'text-green-600 hover:text-green-900'
    ],
    'delete' => [
        'type' => 'button',
        'title' => 'Eliminar',
        'icon' => 'bi-trash',
        'onclick' => 'deleteRole({id}, "{nombre}")',
        'class' => 'text-red-600 hover:text-red-900'
    ]
]);

// Crear filtros
$filters = TableHelper::createFilters([
    'activo' => [
        'label' => 'Estado',
        'type' => 'select',
        'options' => [
            '1' => 'Activo',
            '0' => 'Inactivo'
        ]
    ],
    'es_sistema' => [
        'label' => 'Tipo',
        'type' => 'select',
        'options' => [
            '1' => 'Sistema',
            '0' => 'Personalizado'
        ]
    ]
]);

// Crear configuración de tabla completa
$tableConfig = TableHelper::fullTable('roles-table', $columns, [
    'selectable' => true,
    'sortable' => true,
    'searchable' => true,
    'filterable' => true,
    'export_enabled' => true,
    'bulk_actions_enabled' => true,
    'pagination' => true,
    'actions' => $actions,
    'filters' => $filters,
    'bulk_actions' => [
        [
            'key' => 'activate',
            'label' => 'Activar seleccionados',
            'icon' => 'bi-check-circle',
            'class' => 'text-green-600'
        ],
        [
            'key' => 'deactivate',
            'label' => 'Desactivar seleccionados',
            'icon' => 'bi-x-circle',
            'class' => 'text-red-600'
        ],
        [
            'key' => 'delete',
            'label' => 'Eliminar seleccionados',
            'icon' => 'bi-trash',
            'class' => 'text-red-600'
        ]
    ],
    'empty_message' => 'No se encontraron roles',
    'search_placeholder' => 'Buscar roles por nombre, código o descripción...',
    'search_fields' => ['nombre', 'codigo', 'descripcion']
]);

?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content') ?>
<div class="">
    <!-- Header Optimizado con Breadcrumb -->
    <div class="mb-8 relative overflow-hidden">
        <div class="bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 rounded-2xl shadow-2xl p-8">
            <!-- Patrón decorativo de fondo -->
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="role-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                            <circle cx="20" cy="20" r="2" fill="white"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#role-pattern)"/>
                </svg>
            </div>
            
            <!-- Contenido del header -->
            <div class="relative z-10">
                <!-- Primera fila: Título y botones -->
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6 mb-6">
                    <!-- Información principal -->
                    <div class="flex items-start space-x-4 flex-1">
                        <!-- Icono decorativo -->
                        <div class="hidden md:block p-4 bg-white/10 backdrop-blur-sm rounded-2xl">
                            <i class="bi bi-shield-fill-check text-4xl text-white"></i>
                        </div>
                        
                        <!-- Título y descripción -->
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">
                                    Gestión de Roles
                                </h1>
                                <span class="hidden md:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm">
                                    <i class="bi bi-database mr-1"></i>
                                    <?= count($roleData) ?> roles
                                </span>
                            </div>
                            <p class="text-blue-100 text-base md:text-lg">
                                Administra los roles y permisos del sistema
                            </p>
                        </div>
                    </div>
                    
                    <!-- Acciones principales - Alineadas a la derecha -->
                    <div class="flex flex-row gap-3 md:self-start">
                        <!-- Botón de exportar -->
                        <button onclick="exportRoles()" 
                                class="inline-flex items-center justify-center px-5 py-3 bg-white/10 hover:bg-white/20 text-white rounded-xl font-medium transition-all duration-200 backdrop-blur-sm border border-white/20 hover:border-white/30 hover:scale-105 transform">
                            <i class="bi bi-download mr-2"></i>
                            <span class="hidden sm:inline">Exportar</span>
                        </button>
                        
                        <!-- Botón principal -->
                        <a href="<?= url('/roles/create') ?>" 
                           class="inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-gray-50 text-blue-600 rounded-xl font-semibold transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105 transform">
                            <i class="bi bi-person-badge-fill mr-2 text-lg"></i>
                            Nuevo
                        </a>
                    </div>
                </div>
                
                <!-- Segunda fila: Breadcrumb Manual -->
                <div class="flex items-center text-sm text-blue-200">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Roles', 'url' => null]
                    ]) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if (session_instance()->hasFlash('success')): ?>
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
            <i class="bi bi-check-circle mr-2"></i>
            <?= session_instance()->getFlash('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session_instance()->hasFlash('error')): ?>
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            <i class="bi bi-exclamation-circle mr-2"></i>
            <?= session_instance()->getFlash('error') ?>
        </div>
    <?php endif; ?>

    <!-- Role Statistics Section - Diseño Creativo -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <!-- Tarjeta 1: Total Roles - Estilo Glass con Gradiente Azul -->
        <div class="relative overflow-hidden bg-gradient-to-br from-blue-50 via-blue-100 to-indigo-100 rounded-2xl shadow-sm border border-blue-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-400/20 to-indigo-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-shield text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-blue-800">Total Roles</p>
                                <p class="text-3xl font-bold text-blue-900"><?= $roles->total() ?? 0 ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-blue-800 font-medium">Todos los roles registrados</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tarjeta 2: Roles Activos - Estilo Glass con Gradiente Verde -->
        <div class="relative overflow-hidden bg-gradient-to-br from-green-50 via-emerald-100 to-teal-100 rounded-2xl shadow-sm border border-green-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-400/20 to-emerald-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-shield-check text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-green-800">Roles Activos</p>
                                <p class="text-3xl font-bold text-green-900">
                                    <?= count(array_filter($roleData ?? [], fn($r) => $r->activo)) ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-green-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-green-800 font-medium">En funcionamiento</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tarjeta 3: Roles de Sistema - Estilo Glass con Gradiente Púrpura -->
        <div class="relative overflow-hidden bg-gradient-to-br from-purple-50 via-violet-100 to-fuchsia-100 rounded-2xl shadow-sm border border-purple-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-400/20 to-violet-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-violet-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-gear text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-purple-800">Roles de Sistema</p>
                                <p class="text-3xl font-bold text-purple-900">
                                    <?= count(array_filter($roleData ?? [], fn($r) => $r->es_sistema)) ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-purple-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-purple-800 font-medium">Configuración del sistema</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filters Section -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-8">
        <!-- Tarjeta única con todos los filtros -->
        <div class="p-6">
                    <!-- Primera fila: Buscar y Ordenar -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-4">
                        <!-- Buscador -->
                        <div>
                            <label for="search-input" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="bi bi-search mr-2"></i>Buscar Roles
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       id="search-input" 
                                       name="search" 
                                       value="<?= e($search ?? '') ?>"
                                       placeholder="Buscar por nombre, código o descripción..."
                                       class="w-full pl-10 pr-4 py-2 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="bi bi-search text-gray-400"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Ordenar -->
                        <div>
                            <label for="sort-filter" class="block text-sm font-medium text-gray-700 mb-2">Ordenar</label>
                            <div class="w-full">
                                <div x-data="firenzeiSelect({
                                    options: [
                                        {value: 'nombre', text: '📝 Por nombre', icon: ''},
                                        {value: 'nivel_jerarquico', text: '📊 Por nivel', icon: ''},
                                        {value: 'fecha_creacion', text: '📅 Por fecha', icon: ''},
                                        {value: 'id', text: '🔢 Por ID', icon: ''}
                                    ],
                                    placeholder: 'Ordenar por...',
                                    name: 'sort',
                                    id: 'sort-filter',
                                    value: '<?= isset($sort) ? $sort : 'nombre' ?>',
                                    searchable: true,
                                    clearable: true,
                                    fuzzySearch: true,
                                    fuseThreshold: 0.3,
                                    searchKeys: ['text', 'value']
                                })" class="relative">
                                <!-- Button -->
                                <button @click="toggle()" 
                                        @keydown.arrow-down.prevent="open(); focusNext()"
                                        @keydown.arrow-up.prevent="open(); focusPrev()" 
                                        @keydown.enter.prevent="toggle()"
                                        @keydown.escape="close()"
                                        class="block w-full pl-3 pr-10 py-2.5 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm bg-white text-gray-900 cursor-pointer transition-all duration-200 hover:border-gray-400"
                                        :class="{
                                            'ring-2 ring-blue-500 border-blue-500': isOpen,
                                            'bg-gray-50 text-gray-500 cursor-not-allowed': disabled
                                        }"
                                        :disabled="disabled">
                                    <span class="flex items-center">
                                        <span x-show="selectedOption && selectedOption?.icon" x-html="selectedOption?.icon" class="mr-2"></span>
                                        <span x-text="selectedOption ? selectedOption.text : placeholder"
                                              :class="{'text-gray-400': !selectedOption, 'text-gray-900': selectedOption}"></span>
                                    </span>
                                    <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <i class="bi bi-chevron-down text-gray-400 transition-transform duration-200" :class="{'rotate-180': isOpen}"></i>
                                    </span>
                                </button>

                                <!-- Hidden input for form submission -->
                                <input type="hidden" :name="name" :value="selectedOption ? selectedOption.value : ''" />

                                <!-- Dropdown -->
                                <div x-show="isOpen" 
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="transform opacity-0 scale-95"
                                     x-transition:enter-end="transform opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="transform opacity-100 scale-100"
                                     x-transition:leave-end="transform opacity-0 scale-95"
                                     @click.away="close()"
                                     class="absolute z-50 mt-1 w-full bg-white shadow-lg max-h-60 rounded-lg py-1 text-base ring-1 ring-black/5 overflow-auto focus:outline-none">
                                    <template x-for="(option, index) in filteredOptions" :key="option.value">
                                        <div @click="select(option)" 
                                             @mouseenter="focusedIndex = index" 
                                             class="cursor-pointer select-none relative py-3 px-4 hover:bg-blue-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                             :class="{
                                                 'bg-blue-100 text-blue-900': focusedIndex === index,
                                                 'bg-blue-50 text-blue-800': selectedOption && selectedOption.value === option.value
                                             }">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center">
                                                    <span x-show="option.icon" x-html="option.icon" class="mr-3 text-lg"></span>
                                                    <span x-text="option.text" class="text-sm font-medium text-gray-900"></span>
                                                </div>
                                                <span x-show="selectedOption && selectedOption.value === option.value" class="text-blue-600">
                                                    <i class="bi bi-check"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Segunda fila: Estado y Tipo -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                        <!-- Estado -->
                        <div>
                            <label for="status-filter" class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
                            <div class="w-full">
                                <div x-data="firenzeiSelect({
                                    options: [
                                        {value: '1', text: '🟢 Activo', icon: ''},
                                        {value: '0', text: '🔴 Inactivo', icon: ''}
                                    ],
                                    placeholder: 'Todos los estados',
                                    name: 'status',
                                    id: 'status-filter',
                                    value: '<?= isset($status) ? $status : '' ?>',
                                    searchable: true,
                                    clearable: true,
                                    fuzzySearch: true,
                                    fuseThreshold: 0.3,
                                    searchKeys: ['text', 'value']
                                })" class="relative">
                                <!-- Button -->
                                <button @click="toggle()" 
                                        @keydown.arrow-down.prevent="open(); focusNext()"
                                        @keydown.arrow-up.prevent="open(); focusPrev()" 
                                        @keydown.enter.prevent="toggle()"
                                        @keydown.escape="close()"
                                        class="block w-full pl-3 pr-10 py-2.5 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm bg-white text-gray-900 cursor-pointer transition-all duration-200 hover:border-gray-400"
                                        :class="{
                                            'ring-2 ring-blue-500 border-blue-500': isOpen,
                                            'bg-gray-50 text-gray-500 cursor-not-allowed': disabled
                                        }"
                                        :disabled="disabled">
                                    <span class="flex items-center">
                                        <span x-show="selectedOption && selectedOption?.icon" x-html="selectedOption?.icon" class="mr-2"></span>
                                        <span x-text="selectedOption ? selectedOption.text : placeholder"
                                              :class="{'text-gray-400': !selectedOption, 'text-gray-900': selectedOption}"></span>
                                    </span>
                                    <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <i class="bi bi-chevron-down text-gray-400 transition-transform duration-200" :class="{'rotate-180': isOpen}"></i>
                                    </span>
                                </button>

                                <!-- Hidden input for form submission -->
                                <input type="hidden" :name="name" :value="selectedOption ? selectedOption.value : ''" />

                                <!-- Dropdown -->
                                <div x-show="isOpen" 
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="transform opacity-0 scale-95"
                                     x-transition:enter-end="transform opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="transform opacity-100 scale-100"
                                     x-transition:leave-end="transform opacity-0 scale-95"
                                     @click.away="close()"
                                     class="absolute z-50 mt-1 w-full bg-white shadow-lg max-h-60 rounded-lg py-1 text-base ring-1 ring-black/5 overflow-auto focus:outline-none">
                                    <template x-for="(option, index) in filteredOptions" :key="option.value">
                                        <div @click="select(option)" 
                                             @mouseenter="focusedIndex = index" 
                                             class="cursor-pointer select-none relative py-3 px-4 hover:bg-blue-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                             :class="{
                                                 'bg-blue-100 text-blue-900': focusedIndex === index,
                                                 'bg-blue-50 text-blue-800': selectedOption && selectedOption.value === option.value
                                             }">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center">
                                                    <span x-show="option.icon" x-html="option.icon" class="mr-3 text-lg"></span>
                                                    <span x-text="option.text" class="text-sm font-medium text-gray-900"></span>
                                                </div>
                                                <span x-show="selectedOption && selectedOption.value === option.value" class="text-blue-600">
                                                    <i class="bi bi-check"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tipo -->
                        <div>
                            <label for="type-filter" class="block text-sm font-medium text-gray-700 mb-2">Tipo</label>
                            <div class="w-full">
                                <div x-data="firenzeiSelect({
                                    options: [
                                        {value: '1', text: '⚙️ Sistema', icon: ''},
                                        {value: '0', text: '👤 Personalizado', icon: ''}
                                    ],
                                    placeholder: 'Todos los tipos',
                                    name: 'type',
                                    id: 'type-filter',
                                    value: '<?= isset($type) ? $type : '' ?>',
                                    searchable: true,
                                    clearable: true,
                                    fuzzySearch: true,
                                    fuseThreshold: 0.3,
                                    searchKeys: ['text', 'value']
                                })" class="relative">
                                <!-- Button -->
                                <button @click="toggle()" 
                                        @keydown.arrow-down.prevent="open(); focusNext()"
                                        @keydown.arrow-up.prevent="open(); focusPrev()" 
                                        @keydown.enter.prevent="toggle()"
                                        @keydown.escape="close()"
                                        class="block w-full pl-3 pr-10 py-2.5 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm bg-white text-gray-900 cursor-pointer transition-all duration-200 hover:border-gray-400"
                                        :class="{
                                            'ring-2 ring-blue-500 border-blue-500': isOpen,
                                            'bg-gray-50 text-gray-500 cursor-not-allowed': disabled
                                        }"
                                        :disabled="disabled">
                                    <span class="flex items-center">
                                        <span x-show="selectedOption && selectedOption?.icon" x-html="selectedOption?.icon" class="mr-2"></span>
                                        <span x-text="selectedOption ? selectedOption.text : placeholder"
                                              :class="{'text-gray-400': !selectedOption, 'text-gray-900': selectedOption}"></span>
                                    </span>
                                    <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <i class="bi bi-chevron-down text-gray-400 transition-transform duration-200" :class="{'rotate-180': isOpen}"></i>
                                    </span>
                                </button>

                                <!-- Hidden input for form submission -->
                                <input type="hidden" :name="name" :value="selectedOption ? selectedOption.value : ''" />

                                <!-- Dropdown -->
                                <div x-show="isOpen" 
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="transform opacity-0 scale-95"
                                     x-transition:enter-end="transform opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="transform opacity-100 scale-100"
                                     x-transition:leave-end="transform opacity-0 scale-95"
                                     @click.away="close()"
                                     class="absolute z-50 mt-1 w-full bg-white shadow-lg max-h-60 rounded-lg py-1 text-base ring-1 ring-black/5 overflow-auto focus:outline-none">
                                    <template x-for="(option, index) in filteredOptions" :key="option.value">
                                        <div @click="select(option)" 
                                             @mouseenter="focusedIndex = index" 
                                             class="cursor-pointer select-none relative py-3 px-4 hover:bg-blue-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                             :class="{
                                                 'bg-blue-100 text-blue-900': focusedIndex === index,
                                                 'bg-blue-50 text-blue-800': selectedOption && selectedOption.value === option.value
                                             }">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center">
                                                    <span x-show="option.icon" x-html="option.icon" class="mr-3 text-lg"></span>
                                                    <span x-text="option.text" class="text-sm font-medium text-gray-900"></span>
                                                </div>
                                                <span x-show="selectedOption && selectedOption.value === option.value" class="text-blue-600">
                                                    <i class="bi bi-check"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Container Section -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <!-- Table Header -->
            <div class="px-6 py-4 border-b border-gray-200 rounded-t-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Lista de Roles</h3>
                        <p class="text-sm text-gray-500">Total: <?= count($roleData ?? []) ?> roles</p>
                    </div>
                </div>
            </div>
            
            <!-- Desktop Table View -->
            <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-12">
                            <input type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        </th>
                        <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Rol
                        </th>
                        <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Estado
                        </th>
                        <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Nivel
                        </th>
                        <th scope="col" class="px-4 sm:px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Acciones
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (!empty($roleData)): ?>
                        <?php foreach ($roleData as $role): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <input type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                </td>
                                        <td class="px-4 sm:px-6 py-4">
                                            <div class="flex items-start">
                                                <div class="flex-shrink-0">
                                                    <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color: <?= $role->color ?>20; color: <?= $role->color ?>;">
                                                        <i class="bi bi-<?= $role->icono ?: 'shield' ?>"></i>
                                                    </div>
                                                </div>
                                        <div class="ml-3 flex-1 min-w-0">
                                            <div class="text-sm font-medium text-gray-900"><?= e($role->nombre) ?></div>
                                            <div class="text-sm text-gray-500">
                                                <code class="bg-gray-100 px-1 py-0.5 rounded text-xs"><?= e($role->codigo) ?></code>
                                            </div>
                                            <?php if (!empty($role->descripcion)): ?>
                                                <div class="text-xs text-gray-400 mt-1 truncate max-w-xs">
                                                    <?= e($role->descripcion) ?>
                                                </div>
                                            <?php endif; ?>
                                            <div class="text-xs text-gray-400 mt-1">
                                                <i class="bi bi-shield-check mr-1"></i>
                                                <?= count($role->permisos ?? []) ?> permisos
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <?php if ($role->activo): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <i class="bi bi-check-circle mr-1"></i>
                                            Activo
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            <i class="bi bi-x-circle mr-1"></i>
                                            Inactivo
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 font-medium"><?= getNivelJerarquicoName($role->nivel_jerarquico) ?></div>
                                    <div class="text-xs text-gray-400">
                                        Creado: <?= $role->fecha_creacion ? time_ago($role->fecha_creacion) : '-' ?>
                                    </div>
                                    <?php if ($role->es_sistema): ?>
                                        <div class="text-xs text-blue-600">
                                            <i class="bi bi-gear mr-1"></i>Sistema
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-1">
                                        <a href="<?= url('/roles/' . $role->id) ?>" 
                                           class="text-blue-600 hover:text-blue-900 p-2 rounded-lg hover:bg-blue-50 transition-colors" 
                                           title="Ver detalles">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?= url('/roles/' . $role->id . '/edit') ?>" 
                                           class="text-indigo-600 hover:text-indigo-900 p-2 rounded-lg hover:bg-indigo-50 transition-colors" 
                                           title="Editar">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="<?= url('/roles/' . $role->id . '/permissions') ?>" 
                                           class="text-green-600 hover:text-green-900 p-2 rounded-lg hover:bg-green-50 transition-colors" 
                                           title="Permisos">
                                            <i class="bi bi-shield-check"></i>
                                        </a>
                                        <?php if (!$role->es_sistema): ?>
                                            <button onclick="deleteRole(<?= $role->id ?>, '<?= e($role->nombre) ?>')"
                                                    class="text-red-600 hover:text-red-900 p-2 rounded-lg hover:bg-red-50 transition-colors" 
                                                    title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="px-6 py-12 whitespace-nowrap text-center">
                                <div class="flex flex-col items-center">
                                    <i class="bi bi-shield text-4xl text-gray-400 mb-4"></i>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">No se encontraron roles</h3>
                                    <p class="text-gray-500 mb-4">Comienza creando tu primer rol.</p>
                                    <a href="<?= url('/roles/create') ?>" 
                                       class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        <i class="bi bi-plus-circle mr-2"></i>
                                        Crear Rol
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            </div>
            </div>
        </div>
        
        <!-- Mobile Card View -->
        <div class="block lg:hidden bg-white rounded-lg shadow-sm overflow-hidden">
            <!-- Mobile Header -->
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Lista de Roles</h3>
                        <p class="text-sm text-gray-500">Total: <?= count($roleData ?? []) ?> roles</p>
                    </div>
                </div>
            </div>
            
            <?php if (!empty($roleData)): ?>
                <div class="space-y-4 p-4">
                    <?php foreach ($roleData as $role): ?>
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                                    <div class="flex items-start justify-between mb-3">
                                        <div class="flex items-start space-x-3 flex-1">
                                            <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0" style="background-color: <?= $role->color ?>20; color: <?= $role->color ?>;">
                                                <i class="bi bi-<?= $role->icono ?: 'shield' ?>"></i>
                                            </div>
                                            <div class="flex-1">
                                                <h3 class="text-lg font-medium text-gray-900"><?= e($role->nombre) ?></h3>
                                                <p class="text-sm text-gray-500"><?= e($role->codigo) ?></p>
                                            </div>
                                        </div>
                                <div class="flex items-center space-x-2">
                                    <?php if ($role->activo): ?>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <i class="bi bi-check-circle mr-1"></i>
                                            Activo
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            <i class="bi bi-x-circle mr-1"></i>
                                            Inactivo
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-3 mb-3 text-sm">
                                <div>
                                    <span class="text-gray-500">ID:</span>
                                    <span class="font-medium text-gray-900"><?= e($role->id) ?></span>
                                </div>
                                <div>
                                    <span class="text-gray-500">Nivel:</span>
                                    <span class="font-medium text-gray-900"><?= getNivelJerarquicoName($role->nivel_jerarquico) ?></span>
                                </div>
                                <div>
                                    <span class="text-gray-500">Tipo:</span>
                                    <?php if ($role->es_sistema): ?>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            <i class="bi bi-gear mr-1"></i>
                                            Sistema
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            <i class="bi bi-person mr-1"></i>
                                            Personalizado
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <span class="text-gray-500">Creado:</span>
                                    <span class="font-medium text-gray-900">
                                        <?= $role->fecha_creacion ? time_ago($role->fecha_creacion) : '-' ?>
                                    </span>
                                </div>
                            </div>
                            
                            <?php if (!empty($role->descripcion)): ?>
                                <p class="text-sm text-gray-600 mb-3"><?= e($role->descripcion) ?></p>
                            <?php endif; ?>
                            
                            <p class="text-sm text-gray-500 mb-3">
                                <i class="bi bi-shield-check mr-1"></i>
                                <?= count($role->permisos ?? []) ?> permisos asignados
                            </p>
                            
                            <div class="flex items-center justify-between pt-3 border-t border-gray-200">
                                <div class="flex items-center space-x-2">
                                    <a href="<?= url('/roles/' . $role->id) ?>" 
                                       class="text-blue-600 hover:text-blue-900 p-2 rounded-lg hover:bg-blue-50" 
                                       title="Ver detalles">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= url('/roles/' . $role->id . '/edit') ?>" 
                                       class="text-indigo-600 hover:text-indigo-900 p-2 rounded-lg hover:bg-indigo-50" 
                                       title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="<?= url('/roles/' . $role->id . '/permissions') ?>" 
                                       class="text-green-600 hover:text-green-900 p-2 rounded-lg hover:bg-green-50" 
                                       title="Permisos">
                                        <i class="bi bi-shield-check"></i>
                                    </a>
                                    <?php if (!$role->es_sistema): ?>
                                        <button onclick="deleteRole(<?= $role->id ?>, '<?= e($role->nombre) ?>')"
                                                class="text-red-600 hover:text-red-900 p-2 rounded-lg hover:bg-red-50" 
                                                title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="p-8 text-center">
                    <i class="bi bi-shield text-4xl text-gray-400 mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No se encontraron roles</h3>
                    <p class="text-gray-500 mb-4">Comienza creando tu primer rol.</p>
                    <a href="<?= url('/roles/create') ?>" 
                       class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="bi bi-plus-circle mr-2"></i>
                        Crear Rol
                    </a>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Pagination -->
         <div class="px-8">
            <?php if (is_object($roles) && method_exists($roles, 'links')): ?>
                <?= $roles->links() ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $this->stop() ?>

<?php $this->start('styles') ?>
<style>
/* Estilos mejorados para el input de búsqueda */
#search-input {
    pointer-events: auto !important;
    user-select: auto !important;
    -webkit-user-select: auto !important;
    -moz-user-select: auto !important;
    -ms-user-select: auto !important;
    cursor: text !important;
    background-color: white !important;
    color: #333 !important;
    transition: all 0.3s ease !important;
}

#search-input:focus {
    outline: none !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
    border-color: #3b82f6 !important;
}

#search-input:hover {
    border-color: #9ca3af !important;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important;
}

#search-input::placeholder {
    color: #9ca3af !important;
    transition: color 0.2s ease !important;
}

#search-input:focus::placeholder {
    color: #d1d5db !important;
}

/* Estilos para las sugerencias */
#search-suggestions {
    backdrop-filter: blur(10px);
    border: 1px solid rgba(229, 231, 235, 0.8);
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

.suggestion-item {
    transition: all 0.15s ease;
    border-radius: 0.5rem;
    margin: 0.125rem;
}

.suggestion-item:hover {
    background-color: #eff6ff !important;
    transform: translateX(2px);
}

.suggestion-item:active {
    transform: translateX(1px) scale(0.98);
}

/* Estilos para el botón de limpiar */
#search-clear {
    transition: all 0.2s ease;
}

#search-clear:hover {
    transform: scale(1.1);
    color: #374151 !important;
}

/* Estilos para el indicador de carga */
#search-loading .animate-spin {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}

/* Mejoras visuales adicionales */
.search-container {
    position: relative;
}

.search-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.05) 0%, rgba(147, 51, 234, 0.05) 100%);
    border-radius: 0.75rem;
    opacity: 0;
    transition: opacity 0.3s ease;
    pointer-events: none;
    z-index: -1;
}

.search-container:focus-within::before {
    opacity: 1;
}

/* Mejorar visibilidad del icono de búsqueda */
#search-input + .absolute .bi-search {
    color: #6b7280 !important;
    font-size: 1.125rem !important;
}

#search-input:focus + .absolute .bi-search {
    color: #3b82f6 !important;
}

/* Estilos para el nuevo buscador avanzado */
.animate-pulse-soft {
    animation: pulse-soft 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes pulse-soft {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.7;
    }
}

.line-clamp-1 {
    overflow: hidden;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 1;
}

/* Mejoras para el backdrop blur */
.backdrop-blur-sm {
    backdrop-filter: blur(4px);
}

/* Transiciones suaves para los filtros rápidos */
.quick-filter-btn {
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.quick-filter-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

/* Animaciones para los resultados */
.search-results-card {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.05) 0%, rgba(147, 51, 234, 0.05) 100%);
    border: 1px solid rgba(59, 130, 246, 0.1);
}

/* Mejoras para las sugerencias */
.suggestion-item {
    transition: all 0.15s ease;
}

.suggestion-item:hover {
    transform: translateX(4px);
}

/* Efectos de glassmorphism */
.glass-effect {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}
</style>
<?php $this->stop() ?>

<?php $this->start('scripts') ?>
<script type="module" src="<?= $this->asset('js/axios.js') ?>"></script>
<script type="module" src="<?= $this->asset('js/sweetalert.js') ?>"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('🔧 Inicializando gestión de roles...');
        
        // Función para eliminar rol
        function deleteRole(roleId, roleName) {
            Swal.fire({
                title: '¿Eliminar rol?',
                html: `¿Estás seguro de que quieres eliminar el rol <strong>${roleName}</strong>?<br><br>Esta acción no se puede deshacer.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                focusCancel: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Mostrar loading
                    Swal.fire({
                        title: 'Eliminando...',
                        text: 'Por favor espera',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    // Enviar petición de eliminación
                    api.delete(`/roles/${roleId}`)
                    .then(response => {
                        if (response.data.success) {
                            Swal.fire({
                                title: '¡Eliminado!',
                                text: 'El rol ha sido eliminado correctamente.',
                                icon: 'success',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: response.data.message || 'No se pudo eliminar el rol.',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        // El interceptor de Axios ya maneja los errores automáticamente
                    });
                }
            });
        }
        
        // Funcionalidad de filtros y búsqueda mejorada
        const searchInput = document.getElementById('search-input');
        const statusFilter = document.getElementById('status-filter');
        const typeFilter = document.getElementById('type-filter');
        const sortFilter = document.getElementById('sort-filter');
        const searchLoading = document.getElementById('search-loading');
        const searchClear = document.getElementById('search-clear');
        const searchSuggestions = document.getElementById('search-suggestions');
        const suggestionsList = document.getElementById('suggestions-list');
        
        // Historial de búsquedas
        let searchHistory = JSON.parse(localStorage.getItem('roles_search_history') || '[]');
        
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
        
        // Mostrar/ocultar botón de limpiar
        function toggleClearButton() {
            if (searchInput && searchClear) {
                if (searchInput.value.trim()) {
                    searchClear.classList.remove('hidden');
                    searchClear.classList.add('flex');
                } else {
                    searchClear.classList.add('hidden');
                    searchClear.classList.remove('flex');
                }
            }
        }
        
        // Mostrar sugerencias
        function showSuggestions() {
            if (searchSuggestions && suggestionsList) {
                // Generar sugerencias basadas en historial y datos actuales
                const suggestions = generateSuggestions();
                if (suggestions.length > 0) {
                    suggestionsList.innerHTML = suggestions.map(suggestion => `
                        <div class="suggestion-item cursor-pointer px-3 py-2 hover:bg-blue-50 rounded-lg transition-colors duration-150 flex items-center justify-between"
                             data-value="${suggestion.value}">
                            <div class="flex items-center">
                                <i class="bi bi-search text-gray-400 mr-2"></i>
                                <span class="text-sm text-gray-700">${suggestion.text}</span>
                            </div>
                            <span class="text-xs text-gray-400">${suggestion.type}</span>
                        </div>
                    `).join('');
                    
                    // Agregar event listeners a las sugerencias
                    suggestionsList.querySelectorAll('.suggestion-item').forEach(item => {
                        item.addEventListener('click', function() {
                            const value = this.dataset.value;
                            searchInput.value = value;
                            toggleClearButton();
                            hideSuggestions();
                            applyFilters();
                            addToHistory(value);
                        });
                    });
                    
                    searchSuggestions.classList.remove('hidden');
                } else {
                    hideSuggestions();
                }
            }
        }
        
        // Ocultar sugerencias
        function hideSuggestions() {
            if (searchSuggestions) {
                searchSuggestions.classList.add('hidden');
            }
        }
        
        // Generar sugerencias
        function generateSuggestions() {
            const currentValue = searchInput.value.toLowerCase().trim();
            const suggestions = [];
            
            // Sugerencias del historial
            searchHistory.forEach(term => {
                if (term.toLowerCase().includes(currentValue) && term !== currentValue) {
                    suggestions.push({
                        value: term,
                        text: term,
                        type: 'Reciente'
                    });
                }
            });
            
            // Sugerencias predefinidas
            const predefinedSuggestions = [
                { value: 'admin', text: 'admin', type: 'Común' },
                { value: 'usuario', text: 'usuario', type: 'Común' },
                { value: 'moderador', text: 'moderador', type: 'Común' },
                { value: 'editor', text: 'editor', type: 'Común' }
            ];
            
            predefinedSuggestions.forEach(suggestion => {
                if (suggestion.text.toLowerCase().includes(currentValue) && 
                    !suggestions.some(s => s.value === suggestion.value)) {
                    suggestions.push(suggestion);
                }
            });
            
            return suggestions.slice(0, 5); // Máximo 5 sugerencias
        }
        
        // Agregar al historial
        function addToHistory(term) {
            if (term && term.trim()) {
                // Remover si ya existe
                searchHistory = searchHistory.filter(item => item !== term);
                // Agregar al inicio
                searchHistory.unshift(term);
                // Mantener solo los últimos 10
                searchHistory = searchHistory.slice(0, 10);
                // Guardar en localStorage
                localStorage.setItem('roles_search_history', JSON.stringify(searchHistory));
            }
        }
        
        // Mostrar indicador de carga
        function showLoading() {
            if (searchLoading) {
                searchLoading.classList.remove('hidden');
                searchLoading.classList.add('flex');
            }
        }
        
        // Ocultar indicador de carga
        function hideLoading() {
            if (searchLoading) {
                searchLoading.classList.add('hidden');
                searchLoading.classList.remove('flex');
            }
        }
        
        // Función para aplicar filtros mejorada
        function applyFilters() {
            showLoading();
            hideSuggestions();
            
            const params = new URLSearchParams();
            
            // Buscador
            if (searchInput && searchInput.value.trim()) {
                params.set('search', searchInput.value.trim());
                addToHistory(searchInput.value.trim());
            }
            
            // Filtro de estado
            if (statusFilter && statusFilter.value) {
                params.set('status', statusFilter.value);
            }
            
            // Filtro de tipo
            if (typeFilter && typeFilter.value) {
                params.set('type', typeFilter.value);
            }
            
            // Filtro de ordenamiento
            if (sortFilter && sortFilter.value) {
                params.set('sort', sortFilter.value);
            }
            
            // Construir URL
            const currentUrl = new URL(window.location);
            const newUrl = currentUrl.pathname + (params.toString() ? '?' + params.toString() : '');
            
            // Navegar a la nueva URL
            setTimeout(() => {
                window.location.href = newUrl;
            }, 300); // Pequeño delay para mostrar el loading
        }
        
        // Event listeners para el buscador mejorado
        if (searchInput) {
            // Input event - mostrar sugerencias y aplicar filtros con debounce
            searchInput.addEventListener('input', function() {
                toggleClearButton();
                
                if (this.value.trim().length >= 2) {
                    showSuggestions();
                } else {
                    hideSuggestions();
                }
                
                debounceSearch(applyFilters, 500); // 500ms de delay
            });
            
            // Focus event - mostrar sugerencias si hay historial
            searchInput.addEventListener('focus', function() {
                if (this.value.trim().length >= 2) {
                    showSuggestions();
                } else if (searchHistory.length > 0) {
                    // Mostrar historial reciente
                    const suggestions = searchHistory.slice(0, 3).map(term => ({
                        value: term,
                        text: term,
                        type: 'Reciente'
                    }));
                    
                    if (suggestionsList) {
                        suggestionsList.innerHTML = suggestions.map(suggestion => `
                            <div class="suggestion-item cursor-pointer px-3 py-2 hover:bg-blue-50 rounded-lg transition-colors duration-150 flex items-center justify-between"
                                 data-value="${suggestion.value}">
                                <div class="flex items-center">
                                    <i class="bi bi-clock text-gray-400 mr-2"></i>
                                    <span class="text-sm text-gray-700">${suggestion.text}</span>
                                </div>
                                <span class="text-xs text-gray-400">${suggestion.type}</span>
                            </div>
                        `).join('');
                        
                        suggestionsList.querySelectorAll('.suggestion-item').forEach(item => {
                            item.addEventListener('click', function() {
                                const value = this.dataset.value;
                                searchInput.value = value;
                                toggleClearButton();
                                hideSuggestions();
                                applyFilters();
                            });
                        });
                        
                        searchSuggestions.classList.remove('hidden');
                    }
                }
            });
            
            // Blur event - ocultar sugerencias con delay
            searchInput.addEventListener('blur', function() {
                setTimeout(() => {
                    hideSuggestions();
                }, 200);
            });
            
            // Keypress events
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    clearTimeout(searchTimeout);
                    hideSuggestions();
                    applyFilters();
                } else if (e.key === 'Escape') {
                    hideSuggestions();
                    this.blur();
                }
            });
            
            // Keydown events para navegación en sugerencias
            searchInput.addEventListener('keydown', function(e) {
                if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                    e.preventDefault();
                    // Navegación por sugerencias (implementación futura)
                }
            });
        }
        
        // Event listener para el botón de limpiar
        if (searchClear) {
            searchClear.addEventListener('click', function() {
                if (searchInput) {
                    searchInput.value = '';
                    toggleClearButton();
                    hideSuggestions();
                    applyFilters();
                }
            });
        }
        
        // Ocultar sugerencias al hacer clic fuera
        document.addEventListener('click', function(e) {
            if (!searchInput?.contains(e.target) && !searchSuggestions?.contains(e.target)) {
                hideSuggestions();
            }
        });
        
        // Event listeners para los filtros
        [statusFilter, typeFilter, sortFilter].forEach(filter => {
            if (filter) {
                filter.addEventListener('change', applyFilters);
            }
        });
        
        // Función para limpiar filtros
        function clearFilters() {
            if (searchInput) searchInput.value = '';
            if (statusFilter) statusFilter.value = '';
            if (typeFilter) typeFilter.value = '';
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
        
        // Inicialización final
        if (searchInput) {
            // Mostrar botón de limpiar si hay valor inicial
            toggleClearButton();
        }
        
        // Exponer funciones globalmente
        window.deleteRole = deleteRole;
        window.clearFilters = clearFilters;
        window.exportRoles = exportRoles;
        
        console.log('✅ Gestión de roles inicializada correctamente');
        console.log('🔍 Buscador mejorado con sugerencias activado');
        console.log('📚 Historial de búsquedas:', searchHistory);
    });
    
    // Función para exportar roles
    function exportRoles(format = 'excel') {
        console.log(`📊 Exportando roles en formato ${format}...`);
        
        Swal.fire({
            title: 'Exportando...',
            text: 'Preparando archivo de exportación',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        const filename = `roles_${new Date().toISOString().split('T')[0]}.${format === 'excel' ? 'xlsx' : 'csv'}`;
        
        // Simulación de exportación (implementar con backend)
        setTimeout(() => {
            window.location.href = `/roles/export?format=${format}`;
            
            Swal.fire({
                title: '¡Exportado!',
                text: 'El archivo se ha descargado correctamente.',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        }, 1000);
    }

    // Función simple para aplicar filtros
    function applyFilters() {
        const searchInput = document.getElementById('search-input');
        const statusFilter = document.getElementById('status-filter');
        const typeFilter = document.getElementById('type-filter');
        const sortFilter = document.getElementById('sort-filter');
        
        const params = new URLSearchParams();
        
        if (searchInput && searchInput.value.trim()) {
            params.set('search', searchInput.value.trim());
        }
        
        if (statusFilter && statusFilter.value) {
            params.set('status', statusFilter.value);
        }
        
        if (typeFilter && typeFilter.value) {
            params.set('type', typeFilter.value);
        }
        
        if (sortFilter && sortFilter.value) {
            params.set('sort', sortFilter.value);
        }
        
        const currentUrl = new URL(window.location);
        const newUrl = currentUrl.pathname + (params.toString() ? '?' + params.toString() : '');
        
        window.location.href = newUrl;
    }
    
    // Event listeners para los filtros
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('search-input');
        const statusFilter = document.getElementById('status-filter');
        const typeFilter = document.getElementById('type-filter');
        const sortFilter = document.getElementById('sort-filter');
        
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(this.searchTimeout);
                this.searchTimeout = setTimeout(applyFilters, 500);
            });
        }
        
        [statusFilter, typeFilter, sortFilter].forEach(filter => {
            if (filter) {
                filter.addEventListener('change', applyFilters);
            }
        });
    });
</script>
<?php $this->stop() ?>
