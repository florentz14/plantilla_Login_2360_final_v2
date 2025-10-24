<?php
/**
 * Vista de Lista de Proyectos
 * Gestión y visualización de proyectos del sistema
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Gestión de Proyectos',
    'active' => 'projects'
]); ?>

<?php $this->start('styles'); ?>
<style>
/* Estilos para FirenzeiSelect */
.firenzei-select-container {
    position: relative;
    width: 100%;
}

.firenzei-select-trigger {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-height: 38px;
    padding: 8px 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    background-color: white;
    cursor: pointer;
    transition: all 0.2s ease;
}

.firenzei-select-trigger:hover {
    border-color: #9ca3af;
}

.firenzei-select-trigger:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.firenzei-select-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    z-index: 50;
    margin-top: 4px;
    background-color: white;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    max-height: 240px;
    overflow-y: auto;
}

.firenzei-select-option {
    padding: 8px 12px;
    cursor: pointer;
    transition: background-color 0.15s ease;
    border-bottom: 1px solid #f3f4f6;
}

.firenzei-select-option:last-child {
    border-bottom: none;
}

.firenzei-select-option:hover {
    background-color: #f9fafb;
}

.firenzei-select-option.focused {
    background-color: #eff6ff;
}

.firenzei-select-option.selected {
    background-color: #dbeafe;
    color: #1e40af;
}

/* Estilos para SearchBox */
.search-box-container {
    position: relative;
    width: 100%;
}

.search-box-container input {
    width: 100%;
    padding: 8px 40px 8px 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    background-color: white;
    transition: all 0.2s ease;
    font-size: 14px;
    line-height: 1.5;
}

.search-box-container input:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.search-box-container input::placeholder {
    color: #9ca3af;
    font-size: 14px;
}

/* Dropdown de sugerencias */
.search-box-container [x-show] {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    z-index: 50;
    margin-top: 4px;
    background-color: white;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    max-height: 240px;
    overflow-y: auto;
}

/* Resultados de búsqueda */
.search-box-container [x-for] {
    padding: 8px 12px;
    cursor: pointer;
    transition: background-color 0.15s ease;
    border-bottom: 1px solid #f3f4f6;
}

.search-box-container [x-for]:last-child {
    border-bottom: none;
}

.search-box-container [x-for]:hover {
    background-color: #f9fafb;
}

.search-box-container [x-for].bg-blue-50 {
    background-color: #eff6ff;
}

/* Headers de sección */
.search-box-container .px-3.py-2.text-xs.font-semibold {
    background-color: #f9fafb;
    border-bottom: 1px solid #e5e7eb;
    font-weight: 600;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

/* Indicador de carga */
.search-box-container .animate-spin {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* Botón de limpiar */
.search-box-container button {
    background: none;
    border: none;
    padding: 0;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    transition: all 0.2s ease;
}

.search-box-container button:hover {
    background-color: #f3f4f6;
    color: #374151;
}

/* Estados de búsqueda */
.search-box-container .text-sm {
    font-size: 14px;
    line-height: 1.5;
}

.search-box-container .text-xs {
    font-size: 12px;
    line-height: 1.4;
}

/* Scrollbar personalizado para el dropdown */
.search-box-container [x-show]::-webkit-scrollbar {
    width: 6px;
}

.search-box-container [x-show]::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 3px;
}

.search-box-container [x-show]::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 3px;
}

.search-box-container [x-show]::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

/* Responsive */
@media (max-width: 768px) {
    .search-box-container input {
        font-size: 16px; /* Evita zoom en iOS */
    }
    
    .search-box-container [x-show] {
        max-height: 200px;
    }
}
</style>
<?php $this->stop(); ?>

<?php $this->start('main_content'); ?>
<div class="p-6">
    <!-- Header Optimizado con Breadcrumb -->
    <div class="mb-8 relative overflow-hidden">
        <div class="bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 rounded-2xl shadow-2xl p-8">
            <!-- Patrón decorativo de fondo -->
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="project-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                            <circle cx="20" cy="20" r="2" fill="white"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#project-pattern)"/>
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
                            <i class="bi bi-folder-fill text-4xl text-white"></i>
                        </div>
                        
                        <!-- Título y descripción -->
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">
                                    Gestión de Proyectos
                                </h1>
                                <span class="hidden md:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm">
                                    <i class="bi bi-database mr-1"></i>
                                    <?= count($projectsData['projects'] ?? []) ?> proyectos
                                </span>
                            </div>
                            <p class="text-blue-100 text-base md:text-lg">
                                Administra y supervisa todos los proyectos del sistema
                            </p>
                        </div>
                    </div>
                    
                    <!-- Acciones principales - Alineadas a la derecha -->
                    <div class="flex flex-row gap-3 md:self-start">
                        <!-- Botón de exportar -->
                        <button onclick="exportProjects()" 
                                class="inline-flex items-center justify-center px-5 py-3 bg-white/10 hover:bg-white/20 text-white rounded-xl font-medium transition-all duration-200 backdrop-blur-sm border border-white/20 hover:border-white/30 hover:scale-105 transform">
                            <i class="bi bi-download mr-2"></i>
                            <span class="hidden sm:inline">Exportar</span>
                        </button>
                        
                        <!-- Botón principal -->
                        <a href="<?= url('/issues/projects/create') ?>" 
                           class="inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-gray-50 text-blue-600 rounded-xl font-semibold transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105 transform">
                            <i class="bi bi-plus-circle-fill mr-2 text-lg"></i>
                            Nuevo
                        </a>
                    </div>
                </div>
                
                <!-- Segunda fila: Breadcrumb -->
                <div class="flex items-center text-sm text-blue-200">
                    <i class="bi bi-house-door mr-2"></i>
                    <a href="<?= url('/dashboard') ?>" class="hover:text-white transition-colors">Dashboard</a>
                    <i class="bi bi-chevron-right mx-2 text-xs"></i>
                    <a href="<?= url('/issues') ?>" class="hover:text-white transition-colors">Issues</a>
                    <i class="bi bi-chevron-right mx-2 text-xs"></i>
                    <span class="text-white font-medium">Proyectos</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Project Statistics Section - Diseño Creativo -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Tarjeta 1: Total Proyectos - Estilo Glass con Gradiente Azul -->
        <div class="relative overflow-hidden bg-gradient-to-br from-blue-50 via-blue-100 to-indigo-100 rounded-2xl shadow-sm border border-blue-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-400/20 to-indigo-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-folder-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-blue-800">Total Proyectos</p>
                                <p class="text-3xl font-bold text-blue-900"><?= $projectsData['total'] ?? 0 ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-blue-800 font-medium">Todos los proyectos</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tarjeta 2: Proyectos Activos - Estilo Glass con Gradiente Verde -->
        <div class="relative overflow-hidden bg-gradient-to-br from-green-50 via-emerald-100 to-teal-100 rounded-2xl shadow-sm border border-green-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-400/20 to-emerald-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-play-circle-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-green-800">Proyectos Activos</p>
                                <p class="text-3xl font-bold text-green-900">
                                    <?php
                                    $activeCount = 0;
                                    if ($projectsData && isset($projectsData['projects'])) {
                                        foreach ($projectsData['projects'] as $project) {
                                            if ($project['status'] === 'active') {
                                                $activeCount++;
                                            }
                                        }
                                    }
                                    echo $activeCount;
                                    ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-green-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-green-800 font-medium">En progreso actualmente</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tarjeta 3: Proyectos Completados - Estilo Glass con Gradiente Púrpura -->
        <div class="relative overflow-hidden bg-gradient-to-br from-purple-50 via-violet-100 to-fuchsia-100 rounded-2xl shadow-sm border border-purple-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-400/20 to-violet-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-violet-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-check-circle-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-purple-800">Completados</p>
                                <p class="text-3xl font-bold text-purple-900">
                                    <?php
                                    $completedCount = 0;
                                    if ($projectsData && isset($projectsData['projects'])) {
                                        foreach ($projectsData['projects'] as $project) {
                                            if ($project['status'] === 'completed') {
                                                $completedCount++;
                                            }
                                        }
                                    }
                                    echo $completedCount;
                                    ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-purple-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-purple-800 font-medium">Proyectos finalizados</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tarjeta 4: Proyectos en Pausa - Estilo Glass con Gradiente Amarillo -->
        <div class="relative overflow-hidden bg-gradient-to-br from-amber-50 via-yellow-100 to-orange-100 rounded-2xl shadow-sm border border-amber-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-amber-400/20 to-yellow-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-yellow-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-pause-circle-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-amber-800">En Pausa</p>
                                <p class="text-3xl font-bold text-amber-900">
                                    <?php
                                    $onHoldCount = 0;
                                    if ($projectsData && isset($projectsData['projects'])) {
                                        foreach ($projectsData['projects'] as $project) {
                                            if ($project['status'] === 'on_hold') {
                                                $onHoldCount++;
                                            }
                                        }
                                    }
                                    echo $onHoldCount;
                                    ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-amber-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-amber-800 font-medium">Temporalmente pausados</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros y Búsqueda -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-8">
        <div class="p-6">
            <form method="GET" class="flex flex-col lg:flex-row gap-4">
                <!-- Búsqueda con SearchBox -->
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Buscar Proyectos</label>
                    <div x-data="searchBox({
                        placeholder: 'Buscar por nombre, descripción o cliente...',
                        name: 'search',
                        id: 'search',
                        value: '<?= e($filters['search'] ?? '') ?>',
                        searchable: true,
                        clearable: true,
                        maxSuggestions: 8,
                        debounceDelay: 300
                    })" class="relative">
                        <div class="search-box-container">
                            <input type="text" 
                                   x-model="searchTerm"
                                   @input="handleSearch"
                                   @keydown="handleKeydown"
                                   @focus="showSuggestions = true"
                                   @blur="hideSuggestions"
                                   placeholder="Buscar por nombre, descripción o cliente..."
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            
                            <!-- Indicador de búsqueda -->
                            <div x-show="isSearching" class="absolute right-3 top-1/2 transform -translate-y-1/2">
                                <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600"></div>
                            </div>
                            
                            <!-- Botón de limpiar -->
                            <button x-show="searchTerm && !isSearching" 
                                    @click="clearSearch"
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <i class="bi bi-x-circle"></i>
                            </button>
                            
                            <!-- Dropdown de sugerencias -->
                            <div x-show="showSuggestions && (suggestions.length > 0 || recentSearches.length > 0)" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute z-50 mt-1 w-full bg-white rounded-md shadow-lg border border-gray-200 max-h-60 overflow-y-auto">
                                
                                <!-- Sugerencias de búsqueda -->
                                <template x-if="suggestions.length > 0">
                                    <div>
                                        <div class="px-3 py-2 text-xs font-semibold text-gray-500 bg-gray-50 border-b">
                                            Resultados (<span x-text="searchResults"></span>)
                                        </div>
                                        <template x-for="(suggestion, index) in suggestions" :key="index">
                                            <div @click="selectSuggestion(suggestion.name)" 
                                                 :class="selectedIndex === index ? 'bg-blue-50' : 'hover:bg-gray-50'"
                                                 class="px-3 py-2 cursor-pointer border-b border-gray-100 last:border-b-0">
                                                <div class="text-sm text-gray-900" x-text="suggestion.name"></div>
                                                <div class="text-xs text-gray-500" x-text="suggestion.description"></div>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                                
                                <!-- Búsquedas recientes -->
                                <template x-if="suggestions.length === 0 && recentSearches.length > 0">
                                    <div>
                                        <div class="px-3 py-2 text-xs font-semibold text-gray-500 bg-gray-50 border-b">
                                            Búsquedas recientes
                                        </div>
                                        <template x-for="(search, index) in recentSearches" :key="index">
                                            <div @click="searchTerm = search.term; executeSearch()" 
                                                 class="px-3 py-2 cursor-pointer hover:bg-gray-50 border-b border-gray-100 last:border-b-0">
                                                <div class="text-sm text-gray-900" x-text="search.term"></div>
                                                <div class="text-xs text-gray-500" x-text="search.count + ' resultados'"></div>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filtro por Estado con FirenzeiSelect -->
                <div class="lg:w-48">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
                    <div x-data="firenzeiSelect({
                        options: [
                            {value: '', text: 'Todos los estados'},
                            {value: 'planning', text: 'Planificación'},
                            {value: 'active', text: 'Activo'},
                            {value: 'on_hold', text: 'En Pausa'},
                            {value: 'completed', text: 'Completado'},
                            {value: 'cancelled', text: 'Cancelado'}
                        ],
                        placeholder: 'Seleccionar estado',
                        name: 'status',
                        id: 'status',
                        value: '<?= $filters['status'] ?? '' ?>',
                        searchable: false,
                        clearable: false
                    })" class="relative">
                        <div class="firenzei-select-container">
                            <div @click="toggle()" 
                                 class="firenzei-select-trigger w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white text-gray-900 cursor-pointer focus:outline-none transition-all duration-200 hover:border-gray-400">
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
                                 class="absolute z-50 mt-1 w-full bg-white rounded-md shadow-lg border border-gray-200 max-h-60 overflow-y-auto">
                                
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

                <!-- Filtro por Prioridad con FirenzeiSelect -->
                <div class="lg:w-48">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Prioridad</label>
                    <div x-data="firenzeiSelect({
                        options: [
                            {value: '', text: 'Todas las prioridades'},
                            {value: 'low', text: 'Baja'},
                            {value: 'medium', text: 'Media'},
                            {value: 'high', text: 'Alta'},
                            {value: 'urgent', text: 'Urgente'}
                        ],
                        placeholder: 'Seleccionar prioridad',
                        name: 'priority',
                        id: 'priority',
                        value: '<?= $filters['priority'] ?? '' ?>',
                        searchable: false,
                        clearable: false
                    })" class="relative">
                        <div class="firenzei-select-container">
                            <div @click="toggle()" 
                                 class="firenzei-select-trigger w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white text-gray-900 cursor-pointer focus:outline-none transition-all duration-200 hover:border-gray-400">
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
                                 class="absolute z-50 mt-1 w-full bg-white rounded-md shadow-lg border border-gray-200 max-h-60 overflow-y-auto">
                                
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

                <!-- Botón de Filtros -->
                <div class="lg:w-auto flex items-end">
                    <button type="submit" class="w-full lg:w-auto bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                        <i class="bi bi-funnel mr-2"></i>
                        Aplicar Filtros
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Lista de Proyectos -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <!-- Header de la tabla -->
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Proyectos</h3>
                <div class="flex items-center space-x-2">
                    <button class="p-2 text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="bi bi-grid-3x3-gap"></i>
                    </button>
                    <button class="p-2 text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="bi bi-list-ul"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Contenido de la tabla -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Proyecto
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Estado
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Prioridad
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Miembros del Equipo
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Manager
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Progreso
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Fecha Fin
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Acciones
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if ($projectsData && isset($projectsData['projects']) && count($projectsData['projects']) > 0): ?>
                        <?php foreach ($projectsData['projects'] as $project): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full flex items-center justify-center text-white font-medium" 
                                                 style="background-color: <?= $project['color_hex'] ?>">
                                                <?= strtoupper(substr($project['name'], 0, 2)) ?>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900"><?= e($project['name']) ?></div>
                                            <div class="text-sm text-gray-500"><?= e($project['code']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php
                                    $statusColors = [
                                        'planning' => 'bg-yellow-100 text-yellow-800',
                                        'active' => 'bg-green-100 text-green-800',
                                        'on_hold' => 'bg-orange-100 text-orange-800',
                                        'completed' => 'bg-blue-100 text-blue-800',
                                        'cancelled' => 'bg-red-100 text-red-800'
                                    ];
                                    $statusLabels = [
                                        'planning' => 'Planificación',
                                        'active' => 'Activo',
                                        'on_hold' => 'En Pausa',
                                        'completed' => 'Completado',
                                        'cancelled' => 'Cancelado'
                                    ];
                                    $statusClass = $statusColors[$project['status']] ?? 'bg-gray-100 text-gray-800';
                                    $statusLabel = $statusLabels[$project['status']] ?? ucfirst($project['status']);
                                    ?>
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full <?= $statusClass ?>">
                                        <?= $statusLabel ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php
                                    $priorityColors = [
                                        'low' => 'bg-gray-100 text-gray-800',
                                        'medium' => 'bg-blue-100 text-blue-800',
                                        'high' => 'bg-orange-100 text-orange-800',
                                        'urgent' => 'bg-red-100 text-red-800'
                                    ];
                                    $priorityLabels = [
                                        'low' => 'Baja',
                                        'medium' => 'Media',
                                        'high' => 'Alta',
                                        'urgent' => 'Urgente'
                                    ];
                                    $priorityClass = $priorityColors[$project['priority']] ?? 'bg-gray-100 text-gray-800';
                                    $priorityLabel = $priorityLabels[$project['priority']] ?? ucfirst($project['priority']);
                                    ?>
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full <?= $priorityClass ?>">
                                        <?= $priorityLabel ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex -space-x-2">
                                        <?php
                                        // Usar datos reales de miembros del equipo del proyecto
                                        $teamMembers = $project['team_members'] ?? [];
                                        
                                        // Mostrar máximo 4 avatares, el resto se muestra con un contador
                                        $maxVisible = 4;
                                        $totalMembers = count($teamMembers);
                                        $visibleMembers = array_slice($teamMembers, 0, $maxVisible);
                                        $hiddenCount = $totalMembers - $maxVisible;
                                        
                                        foreach ($visibleMembers as $member):
                                        ?>
                                            <div class="relative group">
                                                <img src="<?= $member['avatar'] ?>" 
                                                     alt="<?= e($member['name']) ?>" 
                                                     class="w-8 h-8 rounded-full border-2 border-white shadow-sm hover:z-10 transition-transform hover:scale-110"
                                                     title="<?= e($member['name']) ?> - <?= e($member['role']) ?>">
                                                
                                                <!-- Tooltip -->
                                                <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-2 py-1 bg-gray-900 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity duration-200 whitespace-nowrap z-20">
                                                    <div class="font-medium"><?= e($member['name']) ?></div>
                                                    <div class="text-gray-300"><?= e($member['role']) ?></div>
                                                    <div class="absolute top-full left-1/2 transform -translate-x-1/2 w-0 h-0 border-l-4 border-r-4 border-t-4 border-transparent border-t-gray-900"></div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                        
                                        <?php if ($hiddenCount > 0): ?>
                                            <div class="relative group">
                                                <div class="w-8 h-8 rounded-full border-2 border-white bg-gray-100 flex items-center justify-center text-xs font-medium text-gray-600 shadow-sm">
                                                    +<?= $hiddenCount ?>
                                                </div>
                                                
                                                <!-- Tooltip para miembros adicionales -->
                                                <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-2 py-1 bg-gray-900 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity duration-200 whitespace-nowrap z-20">
                                                    <?= $hiddenCount ?> miembro<?= $hiddenCount > 1 ? 's' : '' ?> más
                                                    <div class="absolute top-full left-1/2 transform -translate-x-1/2 w-0 h-0 border-l-4 border-r-4 border-t-4 border-transparent border-t-gray-900"></div>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if (empty($teamMembers)): ?>
                                            <div class="text-sm text-gray-500 italic">
                                                Sin miembros asignados
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <div class="flex items-center">
                                        <?= \App\Helpers\AvatarHelper::renderAvatarWithFallback(
                                            '/assets/avatars/avatar-5.svg', 
                                            $project['manager_name'], 
                                            ['class' => 'w-6 h-6 rounded-full mr-2 border border-gray-200']
                                        ) ?>
                                        <span><?= e($project['manager_name']) ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-full bg-gray-200 rounded-full h-2 mr-2">
                                            <div class="bg-blue-600 h-2 rounded-full" style="width: <?= $project['progress'] ?>%"></div>
                                        </div>
                                        <span class="text-sm text-gray-600"><?= $project['progress'] ?>%</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?= date('d/m/Y', strtotime($project['end_date'])) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center space-x-2">
                                        <a href="<?= url('/projects/' . $project['id']) ?>" 
                                           class="text-blue-600 hover:text-blue-900">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?= url('/projects/' . $project['id'] . '/edit') ?>" 
                                           class="text-indigo-600 hover:text-indigo-900">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button onclick="deleteProject(<?= $project['id'] ?>)" 
                                                class="text-red-600 hover:text-red-900">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <i class="bi bi-folder-x text-4xl text-gray-300 mb-4"></i>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">No hay proyectos</h3>
                                    <p class="text-gray-500 mb-4">Comienza creando tu primer proyecto</p>
                                    <a href="<?= url('/projects/create') ?>" 
                                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                                        <i class="bi bi-plus-circle mr-2"></i>
                                        Crear Proyecto
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        <?php if ($projectsData && isset($projectsData['pagination'])): ?>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Mostrando <span class="font-medium"><?= $projectsData['pagination']['from'] ?></span> a 
                    <span class="font-medium"><?= $projectsData['pagination']['to'] ?></span> de 
                    <span class="font-medium"><?= $projectsData['pagination']['total'] ?></span> proyectos
                </div>
                <div class="flex items-center space-x-2">
                    <?php if ($projectsData['pagination']['current_page'] > 1): ?>
                        <a href="?page=<?= $projectsData['pagination']['current_page'] - 1 ?>&<?= http_build_query($filters) ?>" 
                           class="px-3 py-1 text-sm text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            Anterior
                        </a>
                    <?php else: ?>
                        <button class="px-3 py-1 text-sm text-gray-500 bg-white border border-gray-300 rounded-md disabled:opacity-50" disabled>
                            Anterior
                        </button>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $projectsData['pagination']['total_pages']; $i++): ?>
                        <?php if ($i == $projectsData['pagination']['current_page']): ?>
                            <span class="px-3 py-1 text-sm bg-blue-600 text-white rounded-md"><?= $i ?></span>
                        <?php else: ?>
                            <a href="?page=<?= $i ?>&<?= http_build_query($filters) ?>" 
                               class="px-3 py-1 text-sm text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                                <?= $i ?>
                            </a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($projectsData['pagination']['current_page'] < $projectsData['pagination']['total_pages']): ?>
                        <a href="?page=<?= $projectsData['pagination']['current_page'] + 1 ?>&<?= http_build_query($filters) ?>" 
                           class="px-3 py-1 text-sm text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            Siguiente
                        </a>
                    <?php else: ?>
                        <button class="px-3 py-1 text-sm text-gray-500 bg-white border border-gray-300 rounded-md disabled:opacity-50" disabled>
                            Siguiente
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
// Scripts específicos para la gestión de proyectos
document.addEventListener('DOMContentLoaded', function() {
    console.log('Página de proyectos cargada');
    
    // Verificar componentes disponibles
    if (typeof window.firenzeiSelect === 'function') {
        console.log('✅ FirenzeiSelect disponible');
    } else {
        console.warn('⚠️ FirenzeiSelect no está disponible');
    }
    
    if (typeof window.searchBox === 'function') {
        console.log('✅ SearchBox disponible');
    } else {
        console.warn('⚠️ SearchBox no está disponible');
    }
    
    // Configurar SearchBox para proyectos
    const searchBoxElements = document.querySelectorAll('[x-data*="searchBox"]');
    searchBoxElements.forEach(element => {
        // El SearchBox se inicializa automáticamente con Alpine.js
        console.log('SearchBox inicializado en:', element);
    });
});

// Función para eliminar proyecto
function deleteProject(projectId) {
    if (confirm('¿Estás seguro de que quieres eliminar este proyecto?')) {
        // Crear formulario para enviar DELETE request
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `<?= url('/projects') ?>/${projectId}`;
        
        // Agregar campo _method
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        form.appendChild(methodField);
        
        // Agregar token CSRF si está disponible
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (csrfToken) {
            const csrfField = document.createElement('input');
            csrfField.type = 'hidden';
            csrfField.name = '_token';
            csrfField.value = csrfToken.getAttribute('content');
            form.appendChild(csrfField);
        }
        
        document.body.appendChild(form);
        form.submit();
    }
}

// Función para aplicar filtros automáticamente
function applyFilters() {
    const form = document.querySelector('form[method="GET"]');
    if (form) {
        form.submit();
    }
}

// Agregar event listeners para filtros automáticos
document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.querySelector('[name="status"]');
    const prioritySelect = document.querySelector('[name="priority"]');
    
    if (statusSelect) {
        statusSelect.addEventListener('change', applyFilters);
    }
    
    if (prioritySelect) {
        prioritySelect.addEventListener('change', applyFilters);
    }
});

// Función para exportar proyectos
function exportProjects(format = 'excel') {
    console.log(`📊 Exportando proyectos en formato ${format}...`);
    
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Exportando...',
            text: 'Preparando archivo de exportación',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    }
    
    const filename = `proyectos_${new Date().toISOString().split('T')[0]}.${format === 'excel' ? 'xlsx' : 'csv'}`;
    
    // Redirigir a la URL de exportación
    setTimeout(() => {
        window.location.href = `/issues/projects/export?format=${format}`;
        
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: '¡Exportado!',
                text: 'El archivo se ha descargado correctamente.',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        }
    }, 1000);
}
</script>
<?php $this->stop(); ?>
