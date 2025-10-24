<?php
/**
 * @var array $users List of user objects with pagination data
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

<div class="px-2 sm:px-4 lg:px-6">
    <!-- Header Optimizado -->
    <div class="mb-8 relative overflow-hidden">
        <!-- Fondo con gradiente y patrón -->
        <div class="bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 rounded-2xl shadow-2xl p-8">
            <!-- Patrón decorativo de fondo -->
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="user-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                            <circle cx="20" cy="20" r="2" fill="white"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#user-pattern)"/>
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
                            <i class="bi bi-people-fill text-4xl text-white"></i>
                        </div>
                        
                        <!-- Título y descripción -->
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">
                                    Gestión de Usuarios
                                </h1>
                                <span class="hidden md:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm">
                                    <i class="bi bi-database mr-1"></i>
                                    <?= count($userData) ?> usuarios
                                </span>
                            </div>
                            <p class="text-blue-100 text-base md:text-lg">
                                Administra los usuarios del sistema, roles y permisos
                            </p>
                        </div>
                    </div>
                    
                    <!-- Acciones principales - Alineadas a la derecha -->
                    <div class="flex flex-row gap-3 md:self-start">
                        <!-- Botón de exportar -->
                        <button onclick="exportUsers()" 
                                class="inline-flex items-center justify-center px-5 py-3 bg-white/10 hover:bg-white/20 text-white rounded-xl font-medium transition-all duration-200 backdrop-blur-sm border border-white/20 hover:border-white/30 hover:scale-105 transform">
                            <i class="bi bi-download mr-2"></i>
                            <span class="sm:inline">Exportar</span>
                        </button>
                        
                        <!-- Botón principal -->
                        <a href="<?= url('/users/create') ?>" 
                           class="inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-gray-50 text-blue-600 rounded-xl font-semibold transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105 transform">
                            <i class="bi bi-person-plus-fill mr-2 text-lg"></i>
                            Nuevo
                        </a>
                    </div>
                </div>
                
                <!-- Segunda fila: Breadcrumb Manual -->
                <div class="flex items-center text-sm text-blue-200">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Usuarios', 'url' => null]
                    ]) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- User Statistics Section - Diseño Creativo -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Tarjeta 1: Total Usuarios - Estilo Glass con Gradiente Azul -->
        <div class="relative overflow-hidden bg-gradient-to-br from-blue-50 via-blue-100 to-indigo-100 rounded-2xl shadow-sm border border-blue-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-400/20 to-indigo-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-people-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-blue-800">Total Usuarios</p>
                                <p class="text-3xl font-bold text-blue-900"><?= $users->total() ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-blue-800 font-medium">Todos los usuarios registrados</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tarjeta 2: Usuarios Activos - Estilo Glass con Gradiente Verde -->
        <div class="relative overflow-hidden bg-gradient-to-br from-green-50 via-emerald-100 to-teal-100 rounded-2xl shadow-sm border border-green-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-400/20 to-emerald-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-person-check-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-green-800">Usuarios Activos</p>
                                <p class="text-3xl font-bold text-green-900"><?= number_format($stats['active'] ?? 0) ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-green-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-green-800 font-medium">Usuarios activos en el sistema</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tarjeta 3: Usuarios Inactivos - Estilo Glass con Gradiente Rojo -->
        <div class="relative overflow-hidden bg-gradient-to-br from-red-50 via-rose-100 to-pink-100 rounded-2xl shadow-sm border border-red-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-red-400/20 to-rose-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-rose-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-person-x-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-red-800">Usuarios Inactivos</p>
                                <p class="text-3xl font-bold text-red-900"><?= number_format(($stats['total'] ?? 0) - ($stats['active'] ?? 0)) ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-red-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-red-800 font-medium">Usuarios desactivados</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tarjeta 4: Usuarios Verificados - Estilo Glass con Gradiente Púrpura -->
        <div class="relative overflow-hidden bg-gradient-to-br from-purple-50 via-violet-100 to-fuchsia-100 rounded-2xl shadow-sm border border-purple-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-400/20 to-violet-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-violet-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-shield-fill-check text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-purple-800">Usuarios Verificados</p>
                                <p class="text-3xl font-bold text-purple-900"><?= number_format($stats['verified'] ?? 0) ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-purple-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-purple-800 font-medium">Email verificado</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <div class="mb-4">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Buscar y Filtrar Usuarios</h3>
            <p class="text-sm text-gray-600">Utiliza los filtros para encontrar usuarios específicos</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- SearchBox Component -->
            <div class="lg:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Buscar Usuarios</label>
                <div x-data="searchBox({
                    maxLength: 50,
                    debounceDelay: 300,
                    maxSuggestions: 10,
                    maxRecentSearches: 5,
                    localStorageKey: 'usersSearchHistory',
                    quickFilters: [
                        { id: 1, label: 'Activos', value: 'active', icon: 'bi bi-person-check' },
                        { id: 2, label: 'Inactivos', value: 'inactive', icon: 'bi bi-person-x' },
                        { id: 3, label: 'Administradores', value: 'admin', icon: 'bi bi-person-badge' },
                        { id: 4, label: 'Verificados', value: 'verified', icon: 'bi bi-shield-check' }
                    ],
                    placeholder: 'Buscar por nombre, email, rol...',
                    onSearch: function(query) {
                        console.log('🔍 Búsqueda de usuarios:', query);
                        // Aquí puedes implementar la lógica de búsqueda
                        applyFilters();
                    }
                })" class="relative">
                    <div class="relative">
                        <input 
                            type="text" 
                            x-model="searchTerm"
                            @input="handleSearch"
                            @keydown="handleKeydown"
                            @focus="showSuggestions = true"
                            @blur="hideSuggestions"
                            placeholder="Buscar por nombre, email, rol..."
                            class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                        >
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="bi bi-search text-gray-400"></i>
                        </div>
                        <div x-show="searchTerm" @click="clearSearch" class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer">
                            <i class="bi bi-x text-gray-400 hover:text-gray-600 transition-colors"></i>
                        </div>
                    </div>

                    <!-- Search Suggestions Dropdown -->
                    <div x-show="showSuggestions && (suggestions.length > 0 || recentSearches.length > 0)" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute z-50 mt-1 w-full bg-white rounded-lg shadow-xl border border-gray-200 max-h-80 overflow-y-auto">
                        
                        <!-- Quick Filters -->
                        <div x-show="!searchTerm && recentSearches.length === 0" class="p-3 border-b border-gray-100">
                            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Filtros Rápidos</div>
                            <div class="flex flex-wrap gap-2">
                                <template x-for="filter in config.quickFilters" :key="filter.id">
                                    <button @click="applyQuickFilter(filter.value)"
                                            class="flex items-center px-3 py-1 rounded-full text-xs border border-gray-200 bg-gray-100 text-gray-600 hover:bg-blue-100 hover:text-blue-700 hover:border-blue-200 transition-colors">
                                        <i :class="filter.icon" class="mr-1"></i>
                                        <span x-text="filter.label"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <!-- Search Results -->
                        <div x-show="suggestions.length > 0">
                            <div class="px-3 py-2 text-xs font-semibold text-gray-500 uppercase tracking-wide border-b border-gray-100">
                                Resultados (<span x-text="suggestions.length"></span>)
                            </div>
                            <template x-for="(item, index) in suggestions" :key="index">
                                <div @click="selectSuggestion(item.name)"
                                     :class="selectedIndex === index ? 'bg-blue-50' : 'hover:bg-gray-50'"
                                     class="flex items-center px-4 py-3 cursor-pointer border-b border-gray-100 last:border-b-0">
                                    <div class="flex-shrink-0">
                                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                            <i class="bi bi-person text-blue-600 text-sm"></i>
                                        </div>
                                    </div>
                                    <div class="ml-3 flex-1">
                                        <div class="text-sm font-medium text-gray-900" x-text="item.name"></div>
                                        <div class="text-xs text-gray-500" x-text="item.description"></div>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <span class="text-xs text-gray-400" x-text="item.role"></span>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Recent Searches -->
                        <div x-show="recentSearches.length > 0 && suggestions.length === 0">
                            <div class="px-3 py-2 text-xs font-semibold text-gray-500 uppercase tracking-wide border-b border-gray-100">
                                Búsquedas Recientes
                            </div>
                            <template x-for="(search, index) in recentSearches" :key="index">
                                <div @click="selectSuggestion(search.term)"
                                     class="flex items-center px-4 py-3 cursor-pointer hover:bg-gray-50 border-b border-gray-100 last:border-b-0">
                                    <div class="flex-shrink-0">
                                        <i class="bi bi-clock text-gray-400 text-sm"></i>
                                    </div>
                                    <div class="ml-3 flex-1">
                                        <div class="text-sm text-gray-900" x-text="search.term"></div>
                                        <div class="text-xs text-gray-500" x-text="search.count + ' resultados'"></div>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <button @click.stop="removeRecentSearch(index)" class="text-gray-400 hover:text-gray-600">
                                            <i class="bi bi-x text-xs"></i>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- No Results -->
                        <div x-show="searchTerm && suggestions.length === 0 && !isSearching" class="px-4 py-3 text-center text-gray-500">
                            <i class="bi bi-search text-2xl mb-2"></i>
                            <div class="text-sm">No se encontraron usuarios</div>
                            <div class="text-xs text-gray-400 mt-1">Intenta con otros términos</div>
                        </div>

                        <!-- Loading -->
                        <div x-show="isSearching" class="px-4 py-3 text-center text-gray-500">
                            <div class="flex items-center justify-center">
                                <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600 mr-2"></div>
                                <span class="text-sm">Buscando...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Estado Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
                <div x-data="firenzeiSelect({
                    options: [
                        { value: '', text: 'Todos los estados' },
                        { value: 'active', text: '🟢 Activo' },
                        { value: 'inactive', text: '🔴 Inactivo' }
                    ],
                    value: '<?= e($status ?? '') ?>',
                    placeholder: 'Seleccionar estado',
                    clearable: true,
                    searchable: false,
                    name: 'status'
                })" class="relative">
                    <div class="firenzei-select-container">
                        <div @click="toggle()" 
                             class="firenzei-select-trigger w-full px-3 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-900 cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 hover:border-gray-400">
                            <span x-text="getDisplayText()" class="block truncate"></span>
                            <i class="bi bi-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        </div>
                        
                        <div x-show="isOpen" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute z-50 mt-1 w-full bg-white rounded-lg shadow-xl border border-gray-200 max-h-60 overflow-y-auto">
                            
                            <template x-for="(option, index) in filteredOptions" :key="index">
                                <div @click="selectOption(option)" 
                                     :class="focusedIndex === index ? 'bg-blue-50' : 'hover:bg-gray-50'"
                                     class="px-3 py-2 cursor-pointer border-b border-gray-100 last:border-b-0">
                                    <div class="text-sm text-gray-900" x-text="option.text"></div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Rol Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Rol</label>
                <div x-data="firenzeiSelect({
                    options: [
                        { value: '', text: 'Todos los roles' },
                        <?php if (isset($roles) && is_array($roles)): ?>
                            <?php foreach ($roles as $roleOption): ?>
                                { value: '<?= e($roleOption->nombre) ?>', text: '👤 <?= e($roleOption->nombre) ?>' },
                            <?php endforeach; ?>
                        <?php endif; ?>
                    ],
                    value: '<?= e($role ?? '') ?>',
                    placeholder: 'Seleccionar rol',
                    clearable: true,
                    searchable: true,
                    name: 'role'
                })" class="relative">
                    <div class="firenzei-select-container">
                        <div @click="toggle()" 
                             class="firenzei-select-trigger w-full px-3 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-900 cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 hover:border-gray-400">
                            <span x-text="getDisplayText()" class="block truncate"></span>
                            <i class="bi bi-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        </div>
                        
                        <div x-show="isOpen" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute z-50 mt-1 w-full bg-white rounded-lg shadow-xl border border-gray-200 max-h-60 overflow-y-auto">
                            
                            <!-- Search input for roles -->
                            <div x-show="searchable" class="p-3 border-b border-gray-100">
                                <input x-model="search" 
                                       @input="handleSearch" 
                                       @keydown="handleKeydown"
                                       placeholder="Buscar roles..."
                                       class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            
                            <template x-for="(option, index) in filteredOptions" :key="index">
                                <div @click="selectOption(option)" 
                                     :class="focusedIndex === index ? 'bg-blue-50' : 'hover:bg-gray-50'"
                                     class="px-3 py-2 cursor-pointer border-b border-gray-100 last:border-b-0">
                                    <div class="text-sm text-gray-900" x-text="option.text"></div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Ordenar Filter -->
        <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="lg:col-start-3">
                <label class="block text-sm font-medium text-gray-700 mb-2">Ordenar por</label>
                <div x-data="firenzeiSelect({
                    options: [
                        { value: 'nombre', text: '📝 Por nombre' },
                        { value: 'email', text: '📧 Por email' },
                        { value: 'fecha_registro', text: '📅 Por fecha de registro' },
                        { value: 'id', text: '🔢 Por ID' }
                    ],
                    value: '<?= e($sort ?? 'nombre') ?>',
                    placeholder: 'Seleccionar orden',
                    clearable: false,
                    searchable: false,
                    name: 'sort'
                })" class="relative">
                    <div class="firenzei-select-container">
                        <div @click="toggle()" 
                             class="firenzei-select-trigger w-full px-3 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-900 cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 hover:border-gray-400">
                            <span x-text="getDisplayText()" class="block truncate"></span>
                            <i class="bi bi-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        </div>
                        
                        <div x-show="isOpen" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute z-50 mt-1 w-full bg-white rounded-lg shadow-xl border border-gray-200 max-h-60 overflow-y-auto">
                            
                            <template x-for="(option, index) in filteredOptions" :key="index">
                                <div @click="selectOption(option)" 
                                     :class="focusedIndex === index ? 'bg-blue-50' : 'hover:bg-gray-50'"
                                     class="px-3 py-2 cursor-pointer border-b border-gray-100 last:border-b-0">
                                    <div class="text-sm text-gray-900" x-text="option.text"></div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Clear Filters Button -->
            <div class="lg:col-start-4 flex items-end">
                <button @click="clearFilters()" 
                        class="w-full px-4 py-2.5 bg-gray-500 hover:bg-gray-600 text-white text-sm font-medium rounded-lg transition-colors duration-200 flex items-center justify-center">
                    <i class="bi bi-x-circle mr-2"></i>
                    Limpiar Filtros
                </button>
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

    <!-- Users Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Lista de Usuarios</h3>
                    <p class="text-sm text-gray-500">Total: <?= count($userData ?? []) ?> usuarios</p>
                </div>
                <div class="flex space-x-2">
                    <button class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="bi bi-download mr-2"></i>
                        Exportar
                    </button>
                    <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="bi bi-funnel mr-2"></i>
                        Filtros
                    </button>
                </div>
            </div>
        </div>
        
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <input type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Usuario
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Email
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Rol
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Estado
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Registrado
                        </th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Acciones
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (!empty($userData)): ?>
                        <?php foreach ($userData as $user): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <input type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <img class="h-10 w-10 rounded-full" 
                                                 src="https://ui-avatars.com/api/?name=<?= urlencode($user->nombre . ' ' . $user->apellido) ?>&background=random&color=fff&size=256&length=2&uppercase=true" 
                                                 alt="<?= e($user->nombre) ?>">
                                        </div>
                                        <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">
                                                <?= e($user->nombre . ' ' . $user->apellido) ?>
                                    </div>
                                    <div class="text-sm text-gray-500">
                                                ID: <?= e($user->id) ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900"><?= e($user->email) ?></div>
                                    <?php if (!empty($user->telefono)): ?>
                                        <div class="text-sm text-gray-500"><?= e($user->telefono) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if (!empty($user->roleNames)): ?>
                                        <div class="flex flex-wrap gap-1">
                                            <?php foreach ($user->roleNames as $roleName): ?>
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                    <?= e($roleName) ?>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                            Sin Rol
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if ($user->activo): ?>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            <i class="bi bi-check-circle mr-1"></i>
                                            Activo
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                            <i class="bi bi-x-circle mr-1"></i>
                                            Inactivo
                                    </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div class="flex flex-col">
                                        <span class="font-medium text-gray-900">
                                            <?= time_ago($user->fecha_registro) ?>
                                        </span>
                                        <span class="text-xs text-gray-500">
                                            <?= $user->fecha_registro ? format_date($user->fecha_registro) : 'N/A' ?>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="<?= url('/users/' . $user->id) ?>" 
                                           class="text-blue-600 hover:text-blue-900" 
                                           title="Ver perfil">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?= url('/users/' . $user->id . '/edit') ?>" 
                                           class="text-indigo-600 hover:text-indigo-900" 
                                           title="Editar">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <button onclick="toggleUserStatus(<?= $user->id ?>, <?= $user->activo ? 'true' : 'false' ?>)"
                                                class="text-yellow-600 hover:text-yellow-900" 
                                                title="<?= $user->activo ? 'Desactivar' : 'Activar' ?>">
                                            <i class="bi <?= $user->activo ? 'bi-toggle-on' : 'bi-toggle-off' ?>"></i>
                                        </button>
                                        <button onclick="deleteUser(<?= $user->id ?>, '<?= e($user->nombre) ?> <?= e($user->apellido) ?>')"
                                                class="text-red-600 hover:text-red-900" 
                                                title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="px-6 py-12 whitespace-nowrap text-center">
                                <div class="flex flex-col items-center">
                                    <i class="bi bi-inbox text-4xl text-gray-400 mb-4"></i>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">No se encontraron usuarios</h3>
                                    <p class="text-gray-500 mb-4">Comienza creando tu primer usuario.</p>
                                    <a href="<?= url('/users/create') ?>" 
                                       class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        <i class="bi bi-person-plus mr-2"></i>
                                        Crear Usuario
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if (is_object($users) && method_exists($users, 'links')): ?>
            <?= $users->links() ?>
        <?php endif; ?>
    </div>
</div>
<?php $this->stop(); ?>

<?php $this->start('scripts') ?>
<style>
/* Estilos personalizados para FirenzeiSelect */
.firenzei-select-container {
    position: relative;
}

.firenzei-select-trigger {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.firenzei-select-trigger i {
    transition: transform 0.2s ease;
}

.firenzei-select-container[data-open="true"] .firenzei-select-trigger i {
    transform: translateY(-50%) rotate(180deg);
}

/* Estilos para el dropdown de FirenzeiSelect */
.firenzei-dropdown {
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    z-index: 1000;
}

/* Estilos para SearchBox */
.search-box-container {
    position: relative;
}

.search-box-input {
    transition: all 0.2s ease;
}

.search-box-input:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

/* Animaciones suaves */
.firenzei-dropdown,
.search-box-dropdown {
    animation: fadeInDown 0.2s ease-out;
}

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive */
@media (max-width: 768px) {
    .firenzei-select-trigger {
        min-height: 44px;
        padding: 0.625rem;
        font-size: 0.875rem;
    }
}
</style>
<script type="module" src="<?= $this->asset('js/axios.js') ?>"></script>
<script type="module" src="<?= $this->asset('js/sweetalert.js') ?>"></script>
<script src="<?= $this->asset('js/firenzeiSelect.js') ?>"></script>
<script src="<?= $this->asset('js/search-box-init.js') ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🔧 Inicializando gestión de usuarios con FirenzeiSelect y SearchBox...');
    
    // Función para eliminar usuario con SweetAlert y Axios
    function deleteUser(userId, userName) {
        Swal.fire({
            title: '¿Eliminar usuario?',
            html: `¿Estás seguro de que quieres eliminar a <strong>${userName}</strong>?<br><br>Esta acción no se puede deshacer.`,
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
                
                // Enviar petición de eliminación con Axios
                api.delete(`/users/${userId}`)
                .then(response => {
                    if (response.data.success) {
                        Swal.fire({
                            title: '¡Eliminado!',
                            text: 'El usuario ha sido eliminado correctamente.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: response.data.message || 'No se pudo eliminar el usuario.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            }
        });
    }
    
    // Función para cambiar estado del usuario con Axios
    function toggleUserStatus(userId, currentStatus) {
        const newStatus = currentStatus === 'activo' ? 'inactivo' : 'activo';
        const statusText = newStatus === 'activo' ? 'activar' : 'desactivar';
        
        Swal.fire({
            title: `¿${statusText.charAt(0).toUpperCase() + statusText.slice(1)} usuario?`,
            html: `¿Estás seguro de que quieres <strong>${statusText}</strong> este usuario?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: newStatus === 'activo' ? '#10b981' : '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: `Sí, ${statusText}`,
            cancelButtonText: 'Cancelar',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Mostrar loading
                Swal.fire({
                    title: 'Actualizando...',
                    text: 'Por favor espera',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Enviar petición de cambio de estado con Axios
                api.patch(`/users/${userId}/toggle-status`, { status: newStatus })
                .then(response => {
                    if (response.data.success) {
                        Swal.fire({
                            title: '¡Actualizado!',
                            text: `El usuario ha sido ${statusText}do correctamente.`,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: response.data.message || 'No se pudo actualizar el estado del usuario.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            }
        });
    }
    
    // Función para aplicar filtros
    function applyFilters() {
        console.log('🔍 Aplicando filtros...');
        
        // Obtener valores de los componentes FirenzeiSelect y SearchBox
        const searchValue = getSearchBoxValue();
        const statusValue = getFirenzeiSelectValue('status');
        const roleValue = getFirenzeiSelectValue('role');
        const sortValue = getFirenzeiSelectValue('sort');
        
        const params = new URLSearchParams();
        
        // Buscador
        if (searchValue && searchValue.trim()) {
            params.set('search', searchValue.trim());
        }
        
        // Filtro de estado
        if (statusValue) {
            params.set('status', statusValue);
        }
        
        // Filtro de rol
        if (roleValue) {
            params.set('role', roleValue);
        }
        
        // Filtro de ordenamiento
        if (sortValue) {
            params.set('sort', sortValue);
        }
        
        // Construir URL
        const currentUrl = new URL(window.location);
        const newUrl = currentUrl.pathname + (params.toString() ? '?' + params.toString() : '');
        
        // Navegar a la nueva URL
        window.location.href = newUrl;
    }
    
    // Función para obtener valor del SearchBox
    function getSearchBoxValue() {
        // Buscar el componente SearchBox en la página
        const searchBoxElement = document.querySelector('[x-data*="searchBox"]');
        if (searchBoxElement && searchBoxElement._x_dataStack) {
            const searchBoxData = searchBoxElement._x_dataStack[0];
            return searchBoxData.searchTerm || '';
        }
        return '';
    }
    
    // Función para obtener valor de FirenzeiSelect por nombre
    function getFirenzeiSelectValue(name) {
        const hiddenInput = document.querySelector(`input[name="${name}"]`);
        if (hiddenInput) {
            try {
                const value = JSON.parse(hiddenInput.value);
                return Array.isArray(value) ? value[0] : value;
            } catch {
                return hiddenInput.value;
            }
        }
        return '';
    }
    
    // Función para limpiar filtros
    function clearFilters() {
        console.log('🧹 Limpiando filtros...');
        
        // Limpiar SearchBox
        const searchBoxElement = document.querySelector('[x-data*="searchBox"]');
        if (searchBoxElement && searchBoxElement._x_dataStack) {
            const searchBoxData = searchBoxElement._x_dataStack[0];
            searchBoxData.searchTerm = '';
            searchBoxData.clearSearch();
        }
        
        // Limpiar FirenzeiSelect components
        ['status', 'role', 'sort'].forEach(name => {
            const hiddenInput = document.querySelector(`input[name="${name}"]`);
            if (hiddenInput) {
                hiddenInput.value = name === 'sort' ? 'nombre' : '';
                hiddenInput.dispatchEvent(new Event('input', { bubbles: true }));
                hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
        
        // Aplicar filtros después de limpiar
        setTimeout(() => {
            applyFilters();
        }, 100);
    }
    
    // Función para exportar usuarios
    function exportUsers(format = 'excel') {
        console.log(`📊 Exportando usuarios en formato ${format}...`);
        
        Swal.fire({
            title: 'Exportando...',
            text: 'Preparando archivo de exportación',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        const filename = `usuarios_${new Date().toISOString().split('T')[0]}.${format === 'excel' ? 'xlsx' : 'csv'}`;
        
        api.download(`/users/export?format=${format}`, filename)
        .then(() => {
            Swal.fire({
                title: '¡Exportado!',
                text: 'El archivo se ha descargado correctamente.',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        })
        .catch(error => {
            console.error('❌ Error exportando usuarios:', error);
        });
    }
    
    // Exponer funciones globalmente
    window.deleteUser = deleteUser;
    window.toggleUserStatus = toggleUserStatus;
    window.applyFilters = applyFilters;
    window.clearFilters = clearFilters;
    window.exportUsers = exportUsers;
    
    // Configurar event listeners para los componentes
    document.addEventListener('alpine:initialized', () => {
        console.log('✅ Alpine.js inicializado, configurando event listeners...');
        
        // Escuchar cambios en los selects
        document.addEventListener('select-changed', (event) => {
            console.log('🔄 Select cambiado:', event.detail);
            // Aplicar filtros automáticamente cuando cambie un select
            setTimeout(applyFilters, 100);
        });
        
        // Escuchar búsquedas del SearchBox
        document.addEventListener('select-search', (event) => {
            console.log('🔍 Búsqueda realizada:', event.detail);
            // Aplicar filtros automáticamente cuando se busque
            setTimeout(applyFilters, 500);
        });
    });
    
    console.log('✅ Gestión de usuarios con FirenzeiSelect y SearchBox inicializada correctamente');
    console.log('🔧 Funciones disponibles:', {
        deleteUser: 'Eliminar usuario individual',
        toggleUserStatus: 'Cambiar estado de usuario',
        applyFilters: 'Aplicar filtros de búsqueda',
        clearFilters: 'Limpiar filtros',
        exportUsers: 'Exportar usuarios'
    });
});
</script>
<?php $this->stop() ?>