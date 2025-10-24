<?php
$title = 'Gestión de Tareas';
$active = 'tasks';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>
<div class="space-y-6">
    
    <!-- Header Optimizado con Breadcrumb -->
    <div class="mb-8 relative overflow-hidden">
        <div class="bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 rounded-2xl shadow-2xl p-8">
            <!-- Patrón decorativo de fondo -->
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="task-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                            <circle cx="20" cy="20" r="2" fill="white"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#task-pattern)"/>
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
                            <i class="bi bi-check2-square text-4xl text-white"></i>
                        </div>
                        
                        <!-- Título y descripción -->
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">
                                    Gestión de Tareas
                                </h1>
                                <span class="hidden md:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm">
                                    <i class="bi bi-database mr-1"></i>
                                    <?= count($tasks ?? []) ?> tareas
                                </span>
                            </div>
                            <p class="text-blue-100 text-base md:text-lg">
                                Administra todas las tareas del sistema de manera eficiente
                            </p>
                        </div>
                    </div>
                    
                    <!-- Acciones principales - Alineadas a la derecha -->
                    <div class="flex flex-row gap-3 md:self-start">
                        <!-- Botón de exportar -->
                        <button onclick="exportTasks()" 
                                class="inline-flex items-center justify-center px-5 py-3 bg-white/10 hover:bg-white/20 text-white rounded-xl font-medium transition-all duration-200 backdrop-blur-sm border border-white/20 hover:border-white/30 hover:scale-105 transform">
                            <i class="bi bi-download mr-2"></i>
                            <span class="hidden sm:inline">Exportar</span>
                        </button>
                        
                        <!-- Botón principal -->
                        <a href="<?= url('/issues/tasks/create') ?>" 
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
                    <span class="text-white font-medium">Tareas</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Task Statistics Section - Diseño Creativo -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Tarjeta 1: Total Tareas - Estilo Glass con Gradiente Azul -->
        <div class="relative overflow-hidden bg-gradient-to-br from-blue-50 via-blue-100 to-indigo-100 rounded-2xl shadow-sm border border-blue-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-400/20 to-indigo-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-list-check text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-blue-800">Total Tareas</p>
                                <p class="text-3xl font-bold text-blue-900"><?= count($tasks ?? []) ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-blue-800 font-medium">Todas las tareas</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tarjeta 2: Tareas Pendientes - Estilo Glass con Gradiente Amarillo -->
        <div class="relative overflow-hidden bg-gradient-to-br from-amber-50 via-yellow-100 to-orange-100 rounded-2xl shadow-sm border border-amber-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-amber-400/20 to-yellow-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-yellow-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-hourglass-split text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-amber-800">Pendientes</p>
                                <p class="text-3xl font-bold text-amber-900">
                                    <?= count(array_filter($tasks ?? [], fn($t) => ($t['status'] ?? '') === 'pending')) ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-amber-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-amber-800 font-medium">Por iniciar</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tarjeta 3: En Progreso - Estilo Glass con Gradiente Verde -->
        <div class="relative overflow-hidden bg-gradient-to-br from-green-50 via-emerald-100 to-teal-100 rounded-2xl shadow-sm border border-green-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-400/20 to-emerald-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-arrow-repeat text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-green-800">En Progreso</p>
                                <p class="text-3xl font-bold text-green-900">
                                    <?= count(array_filter($tasks ?? [], fn($t) => ($t['status'] ?? '') === 'in_progress')) ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-green-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-green-800 font-medium">En desarrollo</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tarjeta 4: Completadas - Estilo Glass con Gradiente Púrpura -->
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
                                <p class="text-sm font-semibold text-purple-800">Completadas</p>
                                <p class="text-3xl font-bold text-purple-900">
                                    <?= count(array_filter($tasks ?? [], fn($t) => ($t['status'] ?? '') === 'completed')) ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-purple-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-purple-800 font-medium">Tareas finalizadas</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="bg-white shadow-sm rounded-lg border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Filtros y Búsqueda</h3>
        </div>
        <div class="px-6 py-4">
            <form method="GET" class="space-y-4">
                <!-- Búsqueda con SearchBox -->
                <div class="lg:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Buscar Tareas</label>
                    <div x-data="{
                        searchTerm: '<?= e($_GET['search'] ?? '') ?>',
                        showSuggestions: false,
                        suggestions: [],
                        recentSearches: [],
                        
                        init() {
                            this.loadRecentSearches();
                        },
                        
                        loadRecentSearches() {
                            const saved = localStorage.getItem('tasksSearchHistory');
                            this.recentSearches = saved ? JSON.parse(saved) : [];
                        },
                        
                        handleSearch() {
                            this.showSuggestions = true;
                            this.filterSuggestions();
                        },
                        
                        filterSuggestions() {
                            if (this.searchTerm.length < 2) {
                                this.suggestions = [];
                                return;
                            }
                            
                            const sampleTasks = [
                                'Implementar autenticación',
                                'Diseñar interfaz de usuario',
                                'Optimizar base de datos',
                                'Testing automatizado',
                                'Configurar servidor',
                                'Documentar API',
                                'Revisar código',
                                'Deploy a producción',
                                'Corregir bugs',
                                'Mejorar rendimiento'
                            ];
                            
                            this.suggestions = sampleTasks
                                .filter(task => task.toLowerCase().includes(this.searchTerm.toLowerCase()))
                                .slice(0, 5);
                        },
                        
                        selectSuggestion(suggestion) {
                            this.searchTerm = suggestion;
                            this.showSuggestions = false;
                            this.saveSearch(suggestion);
                            applyFilters();
                        },
                        
                        selectRecentSearch(search) {
                            this.searchTerm = search;
                            this.showSuggestions = false;
                            applyFilters();
                        },
                        
                        saveSearch(query) {
                            if (!this.recentSearches.includes(query)) {
                                this.recentSearches.unshift(query);
                                this.recentSearches = this.recentSearches.slice(0, 5);
                                localStorage.setItem('tasksSearchHistory', JSON.stringify(this.recentSearches));
                            }
                        },
                        
                        clearSearch() {
                            this.searchTerm = '';
                            this.showSuggestions = false;
                            this.suggestions = [];
                        },
                        
                        hideSuggestions() {
                            setTimeout(() => this.showSuggestions = false, 200);
                        },
                        
                        handleKeydown(event) {
                            if (event.key === 'Escape') {
                                this.showSuggestions = false;
                            }
                        }
                    }" class="relative">
                        <div class="relative">
                            <input 
                                type="text" 
                                name="search"
                                x-model="searchTerm"
                                @input="handleSearch"
                                @keydown="handleKeydown"
                                @focus="showSuggestions = true"
                                @blur="hideSuggestions"
                                placeholder="Buscar tareas por título o descripción..."
                                class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                                value="<?= e($_GET['search'] ?? '') ?>"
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
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute z-50 mt-1 w-full bg-white shadow-lg max-h-60 rounded-lg py-1 text-base ring-1 ring-black/5 overflow-auto focus:outline-none">
                            
                            <!-- Búsquedas recientes -->
                            <div x-show="recentSearches.length > 0 && searchTerm.length === 0" class="p-2">
                                <div class="text-xs font-medium text-gray-500 px-2 py-1 flex items-center">
                                    <i class="bi bi-clock mr-1"></i>
                                    Búsquedas recientes
                                </div>
                                <template x-for="search in recentSearches" :key="search">
                                    <div class="cursor-pointer select-none relative py-3 px-4 hover:bg-blue-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                         @click="selectRecentSearch(search)">
                                        <div class="flex items-center">
                                            <i class="bi bi-clock text-gray-400 mr-3"></i>
                                            <span x-text="search" class="text-sm font-medium text-gray-900"></span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                            
                            <!-- Sugerencias -->
                            <div x-show="suggestions.length > 0">
                                <template x-for="suggestion in suggestions" :key="suggestion.id">
                                    <div class="cursor-pointer select-none relative py-3 px-4 hover:bg-blue-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                         @click="selectSuggestion(suggestion)">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <div class="font-medium text-gray-900" x-text="suggestion.title"></div>
                                                <div class="text-sm text-gray-500" x-text="suggestion.description"></div>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Filtros con FirenzeiSelect -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Proyecto</label>
                        <div x-data="firenzeiSelect({
                            options: [
                                { value: '', text: 'Todos los proyectos' },
                                <?php if (isset($projects)): ?>
                                    <?php foreach ($projects as $project): ?>
                                        { value: '<?= $project->id ?>', text: '<?= e($project->name) ?>' },
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            ],
                            value: '<?= e($_GET['project_id'] ?? '') ?>',
                            placeholder: 'Seleccionar proyecto',
                            clearable: true,
                            searchable: true,
                            name: 'project_id'
                        })" class="relative">
                            <div class="firenzei-select-container">
                                <div @click="toggle()" 
                                     class="firenzei-select-trigger w-full px-3 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-900 cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 hover:border-gray-400">
                                    <span x-text="getDisplayText()" class="block truncate"></span>
                                    <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <i class="bi bi-chevron-down transition-transform duration-200" x-bind:class="{ 'rotate-180': isOpen }"></i>
                                    </span>
                                </div>
                                
                                <div x-show="isOpen" 
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="transform opacity-0 scale-95"
                                     x-transition:enter-end="transform opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="transform opacity-100 scale-100"
                                     x-transition:leave-end="transform opacity-0 scale-95"
                                     @click.away="close()"
                                     class="absolute z-50 mt-1 w-full bg-white shadow-lg max-h-60 rounded-lg py-1 text-base ring-1 ring-black/5 overflow-auto focus:outline-none">
                                    
                                    <div x-show="searchable" class="p-2 border-b border-gray-100">
                                        <input type="text" 
                                               x-model="searchQuery"
                                               @input="filterOptions"
                                               placeholder="Buscar proyecto..."
                                               class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white text-gray-900 placeholder-gray-500">
                                    </div>
                                    
                                    <div class="max-h-48 overflow-y-auto">
                                        <template x-for="option in filteredOptions" :key="option.value">
                                            <div class="cursor-pointer select-none relative py-3 px-4 hover:bg-blue-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                                 @click="selectOption(option)"
                                                 x-bind:class="{ 'bg-blue-50 text-blue-800': option.value === selectedValue }">
                                                <div class="flex items-center justify-between">
                                                    <span x-text="option.text" class="text-sm font-medium text-gray-900"></span>
                                                    <span x-show="option.value === selectedValue" class="text-blue-600">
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
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
                        <div x-data="firenzeiSelect({
                            options: [
                                { value: '', text: 'Todos los estados' },
                                { value: 'pending', text: '🟡 Pendiente' },
                                { value: 'in_progress', text: '🔵 En Progreso' },
                                { value: 'completed', text: '🟢 Completada' },
                                { value: 'cancelled', text: '🔴 Cancelada' }
                            ],
                            value: '<?= e($_GET['status'] ?? '') ?>',
                            placeholder: 'Seleccionar estado',
                            clearable: true,
                            searchable: false,
                            name: 'status'
                        })" class="relative">
                            <div class="firenzei-select-container">
                                <div @click="toggle()" 
                                     class="firenzei-select-trigger w-full px-3 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-900 cursor-pointer focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-gray-400">
                                    <span x-text="getDisplayText()" class="block truncate"></span>
                                    <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <i class="bi bi-chevron-down transition-transform duration-200" x-bind:class="{ 'rotate-180': isOpen }"></i>
                                    </span>
                                </div>
                                
                                <div x-show="isOpen" 
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="transform opacity-0 scale-95"
                                     x-transition:enter-end="transform opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="transform opacity-100 scale-100"
                                     x-transition:leave-end="transform opacity-0 scale-95"
                                     @click.away="close()"
                                     class="absolute z-50 mt-1 w-full bg-white shadow-lg max-h-60 rounded-lg py-1 text-base ring-1 ring-black/5 overflow-auto focus:outline-none">
                                    
                                    <div class="max-h-48 overflow-y-auto">
                                        <template x-for="option in filteredOptions" :key="option.value">
                                            <div class="cursor-pointer select-none relative py-3 px-4 hover:bg-green-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                                 @click="selectOption(option)"
                                                 x-bind:class="{ 'bg-green-50 text-green-800': option.value === selectedValue }">
                                                <div class="flex items-center justify-between">
                                                    <span x-text="option.text" class="text-sm font-medium text-gray-900"></span>
                                                    <span x-show="option.value === selectedValue" class="text-green-600">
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
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prioridad</label>
                        <div x-data="firenzeiSelect({
                            options: [
                                { value: '', text: 'Todas las prioridades' },
                                { value: 'low', text: '🟢 Baja' },
                                { value: 'medium', text: '🟡 Media' },
                                { value: 'high', text: '🟠 Alta' },
                                { value: 'urgent', text: '🔴 Urgente' }
                            ],
                            value: '<?= e($_GET['priority'] ?? '') ?>',
                            placeholder: 'Seleccionar prioridad',
                            clearable: true,
                            searchable: false,
                            name: 'priority'
                        })" class="relative">
                            <div class="firenzei-select-container">
                                <div @click="toggle()" 
                                     class="firenzei-select-trigger w-full px-3 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-900 cursor-pointer focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-all duration-200 hover:border-gray-400">
                                    <span x-text="getDisplayText()" class="block truncate"></span>
                                    <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <i class="bi bi-chevron-down transition-transform duration-200" x-bind:class="{ 'rotate-180': isOpen }"></i>
                                    </span>
                                </div>
                                
                                <div x-show="isOpen" 
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="transform opacity-0 scale-95"
                                     x-transition:enter-end="transform opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="transform opacity-100 scale-100"
                                     x-transition:leave-end="transform opacity-0 scale-95"
                                     @click.away="close()"
                                     class="absolute z-50 mt-1 w-full bg-white shadow-lg max-h-60 rounded-lg py-1 text-base ring-1 ring-black/5 overflow-auto focus:outline-none">
                                    
                                    <div class="max-h-48 overflow-y-auto">
                                        <template x-for="option in filteredOptions" :key="option.value">
                                            <div class="cursor-pointer select-none relative py-3 px-4 hover:bg-yellow-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                                 @click="selectOption(option)"
                                                 x-bind:class="{ 'bg-yellow-50 text-yellow-800': option.value === selectedValue }">
                                                <div class="flex items-center justify-between">
                                                    <span x-text="option.text" class="text-sm font-medium text-gray-900"></span>
                                                    <span x-show="option.value === selectedValue" class="text-yellow-600">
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
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Asignado a</label>
                        <div x-data="firenzeiSelect({
                            options: [
                                { value: '', text: 'Todos los usuarios' },
                                { value: 'unassigned', text: '❌ Sin asignar' },
                                <?php if (isset($users)): ?>
                                    <?php foreach ($users as $user): ?>
                                        { value: '<?= $user->id ?>', text: '👤 <?= e($user->nombre . ' ' . $user->apellido) ?>' },
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            ],
                            value: '<?= e($_GET['assigned_to'] ?? '') ?>',
                            placeholder: 'Seleccionar usuario',
                            clearable: true,
                            searchable: true,
                            name: 'assigned_to'
                        })" class="relative">
                            <div class="firenzei-select-container">
                                <div @click="toggle()" 
                                     class="firenzei-select-trigger w-full px-3 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-900 cursor-pointer focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all duration-200 hover:border-gray-400">
                                    <span x-text="getDisplayText()" class="block truncate"></span>
                                    <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <i class="bi bi-chevron-down transition-transform duration-200" x-bind:class="{ 'rotate-180': isOpen }"></i>
                                    </span>
                                </div>
                                
                                <div x-show="isOpen" 
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="transform opacity-0 scale-95"
                                     x-transition:enter-end="transform opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="transform opacity-100 scale-100"
                                     x-transition:leave-end="transform opacity-0 scale-95"
                                     @click.away="close()"
                                     class="absolute z-50 mt-1 w-full bg-white shadow-lg max-h-60 rounded-lg py-1 text-base ring-1 ring-black/5 overflow-auto focus:outline-none">
                                    
                                    <div x-show="searchable" class="p-2 border-b border-gray-100">
                                        <input type="text" 
                                               x-model="searchQuery"
                                               @input="filterOptions"
                                               placeholder="Buscar usuario..."
                                               class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 bg-white text-gray-900 placeholder-gray-500">
                                    </div>
                                    
                                    <div class="max-h-48 overflow-y-auto">
                                        <template x-for="option in filteredOptions" :key="option.value">
                                            <div class="cursor-pointer select-none relative py-3 px-4 hover:bg-cyan-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                                 @click="selectOption(option)"
                                                 x-bind:class="{ 'bg-cyan-50 text-cyan-800': option.value === selectedValue }">
                                                <div class="flex items-center justify-between">
                                                    <span x-text="option.text" class="text-sm font-medium text-gray-900"></span>
                                                    <span x-show="option.value === selectedValue" class="text-cyan-600">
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
                
                <!-- Botones de acción -->
                <div class="flex justify-between items-center">
                    <div class="flex space-x-2">
                        <button type="submit" 
                                class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            <i class="bi bi-search mr-2"></i>
                            Aplicar Filtros
                        </button>
                        <a href="<?= url('/issues/tasks') ?>" 
                           class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600 focus:bg-gray-600 active:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            <i class="bi bi-x-circle mr-2"></i>
                            Limpiar Filtros
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Lista de tareas -->
    <div class="bg-white shadow-sm rounded-lg border border-gray-200">
        <?php if (isset($tasks) && $tasks && count($tasks) > 0): ?>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                ID
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Título
                            </th>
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
                                Asignado a
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Fecha
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Acciones
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($tasks as $task): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    #<?= $task->id ?>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">
                                        <a href="<?= url('/admin/tasks/' . $task->id) ?>" 
                                           class="hover:text-green-600">
                                            <?= e($task->title) ?>
                                        </a>
                                    </div>
                                    <?php if ($task->description): ?>
                                        <div class="text-sm text-gray-500">
                                            <?= e(substr(strip_tags($task->description), 0, 80)) ?>...
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        <a href="<?= url('/admin/projects/' . $task->project_id) ?>" 
                                           class="hover:text-blue-600">
                                            <?= e($task->project->name ?? 'Proyecto eliminado') ?>
                                        </a>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        <?php
                                        switch ($task->status) {
                                            case 'pending':
                                                echo 'bg-yellow-100 text-yellow-800';
                                                break;
                                            case 'in_progress':
                                                echo 'bg-blue-100 text-blue-800';
                                                break;
                                            case 'completed':
                                                echo 'bg-green-100 text-green-800';
                                                break;
                                            case 'cancelled':
                                                echo 'bg-red-100 text-red-800';
                                                break;
                                            default:
                                                echo 'bg-gray-100 text-gray-800';
                                        }
                                        ?>">
                                        <?= ucfirst($task->status) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        <?php
                                        switch ($task->priority) {
                                            case 'low':
                                                echo 'bg-green-100 text-green-800';
                                                break;
                                            case 'medium':
                                                echo 'bg-yellow-100 text-yellow-800';
                                                break;
                                            case 'high':
                                                echo 'bg-orange-100 text-orange-800';
                                                break;
                                            case 'urgent':
                                                echo 'bg-red-100 text-red-800';
                                                break;
                                            default:
                                                echo 'bg-gray-100 text-gray-800';
                                        }
                                        ?>">
                                        <?= ucfirst($task->priority) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php if ($task->assignedTo): ?>
                                        <?= e($task->assignedTo->nombre . ' ' . $task->assignedTo->apellido) ?>
                                    <?php else: ?>
                                        <span class="text-gray-400">Sin asignar</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div><?= date('d/m/Y', strtotime($task->created_at)) ?></div>
                                    <div class="text-xs text-gray-400"><?= time_ago($task->created_at) ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end space-x-2">
                                        <a href="<?= url('/admin/tasks/' . $task->id) ?>" 
                                           class="text-blue-600 hover:text-blue-900" title="Ver">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?= url('/admin/tasks/' . $task->id . '/edit') ?>" 
                                           class="text-indigo-600 hover:text-indigo-900" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="<?= url('/admin/tasks/' . $task->id) ?>" 
                                              class="inline" onsubmit="return confirm('¿Eliminar esta tarea? Esta acción no se puede deshacer.')">
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button type="submit" class="text-red-600 hover:text-red-900" title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
                <div class="px-6 py-4 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Mostrando <?= $pagination['from'] ?> a <?= $pagination['to'] ?> 
                            de <?= $pagination['total'] ?> resultados
                        </div>
                        <div class="flex space-x-2">
                            <?php if ($pagination['current_page'] > 1): ?>
                                <a href="<?= url('/admin/tasks?' . http_build_query(array_merge($_GET, ['page' => $pagination['current_page'] - 1]))) ?>" 
                                   class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                                    Anterior
                                </a>
                            <?php endif; ?>
                            
                            <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                                <?php if ($i == $pagination['current_page']): ?>
                                    <span class="px-3 py-2 text-sm font-medium text-white bg-green-600 border border-transparent rounded-md">
                                        <?= $i ?>
                                    </span>
                                <?php else: ?>
                                    <a href="<?= url('/admin/tasks?' . http_build_query(array_merge($_GET, ['page' => $i]))) ?>" 
                                       class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                                        <?= $i ?>
                                    </a>
                                <?php endif; ?>
                            <?php endfor; ?>
                            
                            <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                                <a href="<?= url('/admin/tasks?' . http_build_query(array_merge($_GET, ['page' => $pagination['current_page'] + 1]))) ?>" 
                                   class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                                    Siguiente
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <!-- Estado vacío -->
            <div class="px-6 py-12 text-center">
                <div class="mx-auto h-12 w-12 text-gray-400">
                    <i class="bi bi-check-circle text-4xl"></i>
                </div>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No hay tareas</h3>
                <p class="mt-1 text-sm text-gray-500">
                    No se encontraron tareas con los filtros aplicados.
                </p>
                <div class="mt-6">
                    <a href="<?= url('/admin/tasks/create') ?>" 
                       class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        <i class="bi bi-plus-lg mr-2"></i>
                        Nueva Tarea
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="<?= $this->asset('js/firenzeiSelect.js') ?>"></script>
<script src="<?= $this->asset('js/search-box-init.js') ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🔧 Inicializando gestión de tareas con FirenzeiSelect y SearchBox...');
    
    // Función para aplicar filtros
    function applyFilters() {
        console.log('🔍 Aplicando filtros...');
        const form = document.querySelector('form');
        if (form) {
            form.submit();
        }
    }
    
    // Mejorar UX de formulario
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            // Mostrar loading en botón
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split mr-2"></i>Aplicando...';
                submitBtn.disabled = true;
            }
        });
    }
    
    // Función para obtener valor del SearchBox
    function getSearchBoxValue() {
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
                return value.value || '';
            } catch (e) {
                return hiddenInput.value || '';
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
        ['project_id', 'status', 'priority', 'assigned_to'].forEach(name => {
            const hiddenInput = document.querySelector(`input[name="${name}"]`);
            if (hiddenInput) {
                hiddenInput.value = '';
                hiddenInput.dispatchEvent(new Event('input', { bubbles: true }));
                hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
        
        // Redirigir a la página sin filtros
        window.location.href = '<?= url('/issues/tasks') ?>';
    }
    
    // Función para exportar tareas
    function exportTasks(format = 'excel') {
        console.log(`📊 Exportando tareas en formato ${format}...`);
        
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
        
        const filename = `tareas_${new Date().toISOString().split('T')[0]}.${format === 'excel' ? 'xlsx' : 'csv'}`;
        
        // Redirigir a la URL de exportación
        setTimeout(() => {
            window.location.href = `/issues/tasks/export?format=${format}`;
            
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
    
    // Hacer funciones globales
    window.applyFilters = applyFilters;
    window.clearFilters = clearFilters;
    window.getSearchBoxValue = getSearchBoxValue;
    window.getFirenzeiSelectValue = getFirenzeiSelectValue;
    window.exportTasks = exportTasks;
});
</script>

<?php $this->stop(); ?>