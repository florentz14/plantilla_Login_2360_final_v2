<?php
/**
 * Tablero Kanban para Tasks - Estilo Trello
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Kanban Board - Tasks',
    'active' => 'issues'
]); ?>

<?php $this->start('main_content'); ?>

<!-- Header Section -->
<div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg shadow-sm">
    <div class="px-6 py-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl font-bold text-white">Tablero Kanban</h1>
                <p class="mt-1 text-sm text-blue-100">
                    Gestiona tus tareas con un tablero visual tipo Trello
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <button type="button" onclick="toggleFilters()"
                        class="inline-flex items-center justify-center px-4 py-2 bg-white text-blue-600 border border-transparent rounded-lg font-semibold text-sm hover:bg-blue-50 focus:bg-blue-50 active:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-blue-600 transition ease-in-out duration-150 shadow-sm">
                    <i class="bi bi-funnel mr-2"></i>
                    Filtros
                </button>
                <button type="button" onclick="addNewTask()"
                        class="inline-flex items-center justify-center px-4 py-2 bg-green-500 text-white border border-transparent rounded-lg font-semibold text-sm hover:bg-green-400 focus:bg-green-400 active:bg-green-600 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-blue-600 transition ease-in-out duration-150 shadow-sm">
                    <i class="bi bi-plus-lg mr-2"></i>
                    Nueva Tarea
                </button>
                <a href="<?= url('/issues/tasks') ?>"
                   class="inline-flex items-center justify-center px-4 py-2 bg-blue-500 text-white border border-transparent rounded-lg font-semibold text-sm hover:bg-blue-400 focus:bg-blue-400 active:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-blue-600 transition ease-in-out duration-150 shadow-sm">
                    <i class="bi bi-list-ul mr-2"></i>
                    Vista Lista
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Filters Panel -->
<div id="filtersPanel" class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mt-6 hidden">
    <div class="flex flex-wrap gap-4">
        <div>
            <label for="assignee-filter" class="block text-sm font-medium text-gray-700 mb-1">Asignado a</label>
            <div class="w-full">
                <div x-data="firenzeiSelect({
                    options: [
                        {value: '', text: '👥 Todos', icon: ''},
                        {value: 'me', text: '👤 Solo a mí', icon: ''},
                        {value: 'unassigned', text: '❌ Sin asignar', icon: ''},
                        {value: 'john', text: '🧑 John Doe', icon: ''},
                        {value: 'jane', text: '👩 Jane Smith', icon: ''}
                    ],
                    placeholder: 'Filtrar por asignado...',
                    name: 'assignee',
                    id: 'assignee-filter',
                    value: '',
                    searchable: true,
                    clearable: true,
                    fuzzySearch: true
                })" class="relative">
                    <!-- Button -->
                    <button @click="toggle()" 
                            @keydown.arrow-down.prevent="open(); focusNext()"
                            @keydown.arrow-up.prevent="open(); focusPrev()" 
                            @keydown.enter.prevent="toggle()"
                            @keydown.escape="close()"
                            class="block w-full pl-3 pr-10 py-2.5 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm bg-white text-gray-900 cursor-pointer transition-all duration-200 hover:border-gray-400"
                            :class="{'ring-2 ring-blue-500 border-blue-500': isOpen}">
                        <span class="flex items-center">
                            <span x-show="selectedOption && selectedOption?.icon" x-html="selectedOption?.icon" class="mr-2"></span>
                            <span x-text="selectedOption ? selectedOption.text : placeholder"
                                  :class="{'text-gray-400': !selectedOption, 'text-gray-900': selectedOption}"></span>
                        </span>
                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <i class="bi bi-chevron-down text-gray-400 transition-transform duration-200" :class="{'rotate-180': isOpen}"></i>
                        </span>
                    </button>

                    <!-- Hidden input -->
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
        <div>
            <label for="priority-filter" class="block text-sm font-medium text-gray-700 mb-1">Prioridad</label>
            <div class="w-full">
                <div x-data="firenzeiSelect({
                    options: [
                        {value: '', text: '🎯 Todas las prioridades', icon: ''},
                        {value: 'critical', text: '🔴 Crítica', icon: ''},
                        {value: 'high', text: '🟠 Alta', icon: ''},
                        {value: 'medium', text: '🟡 Media', icon: ''},
                        {value: 'low', text: '🟢 Baja', icon: ''}
                    ],
                    placeholder: 'Filtrar por prioridad...',
                    name: 'priority',
                    id: 'priority-filter',
                    value: '',
                    searchable: true,
                    clearable: true,
                    fuzzySearch: true
                })" class="relative">
                    <!-- Button -->
                    <button @click="toggle()" 
                            @keydown.arrow-down.prevent="open(); focusNext()"
                            @keydown.arrow-up.prevent="open(); focusPrev()" 
                            @keydown.enter.prevent="toggle()"
                            @keydown.escape="close()"
                            class="block w-full pl-3 pr-10 py-2.5 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm bg-white text-gray-900 cursor-pointer transition-all duration-200 hover:border-gray-400"
                            :class="{'ring-2 ring-blue-500 border-blue-500': isOpen}">
                        <span class="flex items-center">
                            <span x-show="selectedOption && selectedOption?.icon" x-html="selectedOption?.icon" class="mr-2"></span>
                            <span x-text="selectedOption ? selectedOption.text : placeholder"
                                  :class="{'text-gray-400': !selectedOption, 'text-gray-900': selectedOption}"></span>
                        </span>
                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <i class="bi bi-chevron-down text-gray-400 transition-transform duration-200" :class="{'rotate-180': isOpen}"></i>
                        </span>
                    </button>

                    <!-- Hidden input -->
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
        <div>
            <label for="label-filter" class="block text-sm font-medium text-gray-700 mb-1">Etiquetas</label>
            <div class="w-full">
                <div x-data="firenzeiSelect({
                    options: [
                        {value: '', text: '🏷️ Todas las etiquetas', icon: ''},
                        {value: 'frontend', text: '🎨 Frontend', icon: ''},
                        {value: 'backend', text: '⚙️ Backend', icon: ''},
                        {value: 'bug', text: '🐛 Bug', icon: ''},
                        {value: 'feature', text: '✨ Feature', icon: ''}
                    ],
                    placeholder: 'Filtrar por etiqueta...',
                    name: 'label',
                    id: 'label-filter',
                    value: '',
                    searchable: true,
                    clearable: true,
                    fuzzySearch: true
                })" class="relative">
                    <!-- Button -->
                    <button @click="toggle()" 
                            @keydown.arrow-down.prevent="open(); focusNext()"
                            @keydown.arrow-up.prevent="open(); focusPrev()" 
                            @keydown.enter.prevent="toggle()"
                            @keydown.escape="close()"
                            class="block w-full pl-3 pr-10 py-2.5 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm bg-white text-gray-900 cursor-pointer transition-all duration-200 hover:border-gray-400"
                            :class="{'ring-2 ring-blue-500 border-blue-500': isOpen}">
                        <span class="flex items-center">
                            <span x-show="selectedOption && selectedOption?.icon" x-html="selectedOption?.icon" class="mr-2"></span>
                            <span x-text="selectedOption ? selectedOption.text : placeholder"
                                  :class="{'text-gray-400': !selectedOption, 'text-gray-900': selectedOption}"></span>
                        </span>
                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <i class="bi bi-chevron-down text-gray-400 transition-transform duration-200" :class="{'rotate-180': isOpen}"></i>
                        </span>
                    </button>

                    <!-- Hidden input -->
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
        <div class="flex items-end">
            <button onclick="applyFilters()" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
                Aplicar
            </button>
        </div>
        </div>
    </div>

    <!-- Kanban Board -->
<div class="mt-6">
    <div class="flex space-x-4 overflow-x-auto pb-4" id="kanbanBoard">
        <!-- To Do Column -->
        <div class="flex-shrink-0 w-80 bg-gray-100 rounded-lg p-4 kanban-column" data-column="todo">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-gray-400 rounded-full mr-2"></div>
                    <h3 class="font-semibold text-gray-900">Por Hacer</h3>
                    <span class="ml-2 px-2 py-1 bg-gray-200 text-gray-700 text-xs rounded-full">3</span>
                </div>
                <button onclick="addTaskToColumn('todo')" class="text-gray-400 hover:text-gray-600">
                    <i class="bi bi-plus-lg"></i>
                </button>
            </div>
            <div class="space-y-3" id="todo-tasks">
                <!-- Task Card 1 -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 cursor-move hover:shadow-md transition-shadow task-card" data-task-id="1">
                    <div class="flex items-start justify-between mb-2">
                        <h4 class="font-medium text-gray-900 text-sm">Implementar autenticación JWT</h4>
                        <div class="flex items-center space-x-1">
                            <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">Crítica</span>
                            <button class="text-gray-400 hover:text-gray-600">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                        </div>
                    </div>
                    <p class="text-xs text-gray-600 mb-3">Implementar sistema de autenticación con tokens JWT para la API</p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-6 h-6 bg-blue-500 rounded-full flex items-center justify-center text-white text-xs font-semibold">
                                JD
                            </div>
                            <span class="text-xs text-gray-500">John Doe</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Frontend</span>
                            <span class="text-xs text-gray-500">2d</span>
                        </div>
                    </div>
                </div>

                <!-- Task Card 2 -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 cursor-move hover:shadow-md transition-shadow" draggable="true" data-task-id="2">
                    <div class="flex items-start justify-between mb-2">
                        <h4 class="font-medium text-gray-900 text-sm">Optimizar consultas de base de datos</h4>
                        <div class="flex items-center space-x-1">
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Media</span>
                            <button class="text-gray-400 hover:text-gray-600">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                        </div>
                    </div>
                    <p class="text-xs text-gray-600 mb-3">Revisar y optimizar las consultas SQL para mejorar el rendimiento</p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center text-white text-xs font-semibold">
                                JS
                            </div>
                            <span class="text-xs text-gray-500">Jane Smith</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Backend</span>
                            <span class="text-xs text-gray-500">1d</span>
                        </div>
                    </div>
                </div>

                <!-- Task Card 3 -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 cursor-move hover:shadow-md transition-shadow" draggable="true" data-task-id="3">
                    <div class="flex items-start justify-between mb-2">
                        <h4 class="font-medium text-gray-900 text-sm">Diseñar interfaz de usuario</h4>
                        <div class="flex items-center space-x-1">
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Baja</span>
                            <button class="text-gray-400 hover:text-gray-600">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                        </div>
                    </div>
                    <p class="text-xs text-gray-600 mb-3">Crear mockups y prototipos para la nueva interfaz</p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-6 h-6 bg-gray-300 rounded-full flex items-center justify-center text-gray-600 text-xs font-semibold">
                                ?
                            </div>
                            <span class="text-xs text-gray-500">Sin asignar</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <span class="px-2 py-1 bg-purple-100 text-purple-800 text-xs rounded-full">Design</span>
                            <span class="text-xs text-gray-500">3d</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- In Progress Column -->
        <div class="flex-shrink-0 w-80 bg-blue-50 rounded-lg p-4 kanban-column" data-column="in-progress">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-blue-500 rounded-full mr-2"></div>
                    <h3 class="font-semibold text-gray-900">En Progreso</h3>
                    <span class="ml-2 px-2 py-1 bg-blue-200 text-blue-700 text-xs rounded-full">2</span>
                </div>
                <button onclick="addTaskToColumn('in-progress')" class="text-blue-400 hover:text-blue-600">
                    <i class="bi bi-plus-lg"></i>
                </button>
            </div>
            <div class="space-y-3" id="in-progress-tasks">
                <!-- Task Card 4 -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 cursor-move hover:shadow-md transition-shadow" draggable="true" data-task-id="4">
                    <div class="flex items-start justify-between mb-2">
                        <h4 class="font-medium text-gray-900 text-sm">Configurar CI/CD pipeline</h4>
                        <div class="flex items-center space-x-1">
                            <span class="px-2 py-1 bg-orange-100 text-orange-800 text-xs rounded-full">Alta</span>
                            <button class="text-gray-400 hover:text-gray-600">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                        </div>
                    </div>
                    <p class="text-xs text-gray-600 mb-3">Configurar pipeline de integración continua con GitHub Actions</p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-6 h-6 bg-purple-500 rounded-full flex items-center justify-center text-white text-xs font-semibold">
                                AB
                            </div>
                            <span class="text-xs text-gray-500">Alex Brown</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <span class="px-2 py-1 bg-orange-100 text-orange-800 text-xs rounded-full">DevOps</span>
                            <span class="text-xs text-gray-500">1d</span>
                        </div>
                    </div>
                </div>

                <!-- Task Card 5 -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 cursor-move hover:shadow-md transition-shadow" draggable="true" data-task-id="5">
                    <div class="flex items-start justify-between mb-2">
                        <h4 class="font-medium text-gray-900 text-sm">Escribir tests unitarios</h4>
                        <div class="flex items-center space-x-1">
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Media</span>
                            <button class="text-gray-400 hover:text-gray-600">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                        </div>
                    </div>
                    <p class="text-xs text-gray-600 mb-3">Crear tests unitarios para los módulos principales</p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-6 h-6 bg-indigo-500 rounded-full flex items-center justify-center text-white text-xs font-semibold">
                                CD
                            </div>
                            <span class="text-xs text-gray-500">Chris Davis</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Testing</span>
                            <span class="text-xs text-gray-500">2d</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Review Column -->
        <div class="flex-shrink-0 w-80 bg-yellow-50 rounded-lg p-4 kanban-column" data-column="review">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-yellow-500 rounded-full mr-2"></div>
                    <h3 class="font-semibold text-gray-900">En Revisión</h3>
                    <span class="ml-2 px-2 py-1 bg-yellow-200 text-yellow-700 text-xs rounded-full">1</span>
                </div>
                <button onclick="addTaskToColumn('review')" class="text-yellow-400 hover:text-yellow-600">
                    <i class="bi bi-plus-lg"></i>
                </button>
            </div>
            <div class="space-y-3" id="review-tasks">
                <!-- Task Card 6 -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 cursor-move hover:shadow-md transition-shadow" draggable="true" data-task-id="6">
                    <div class="flex items-start justify-between mb-2">
                        <h4 class="font-medium text-gray-900 text-sm">Implementar sistema de notificaciones</h4>
                        <div class="flex items-center space-x-1">
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Baja</span>
                            <button class="text-gray-400 hover:text-gray-600">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                        </div>
                    </div>
                    <p class="text-xs text-gray-600 mb-3">Sistema de notificaciones push y email para usuarios</p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-6 h-6 bg-pink-500 rounded-full flex items-center justify-center text-white text-xs font-semibold">
                                EM
                            </div>
                            <span class="text-xs text-gray-500">Emma Miller</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <span class="px-2 py-1 bg-pink-100 text-pink-800 text-xs rounded-full">Feature</span>
                            <span class="text-xs text-gray-500">4d</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Done Column -->
        <div class="flex-shrink-0 w-80 bg-green-50 rounded-lg p-4 kanban-column" data-column="done">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                    <h3 class="font-semibold text-gray-900">Completado</h3>
                    <span class="ml-2 px-2 py-1 bg-green-200 text-green-700 text-xs rounded-full">2</span>
                </div>
                <button onclick="addTaskToColumn('done')" class="text-green-400 hover:text-green-600">
                    <i class="bi bi-plus-lg"></i>
                </button>
            </div>
            <div class="space-y-3" id="done-tasks">
                <!-- Task Card 7 -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 cursor-move hover:shadow-md transition-shadow" draggable="true" data-task-id="7">
                    <div class="flex items-start justify-between mb-2">
                        <h4 class="font-medium text-gray-900 text-sm">Configurar base de datos</h4>
                        <div class="flex items-center space-x-1">
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Baja</span>
                            <button class="text-gray-400 hover:text-gray-600">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                        </div>
                    </div>
                    <p class="text-xs text-gray-600 mb-3">Configuración inicial de la base de datos con migraciones</p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-6 h-6 bg-teal-500 rounded-full flex items-center justify-center text-white text-xs font-semibold">
                                RJ
                            </div>
                            <span class="text-xs text-gray-500">Robert Johnson</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <span class="px-2 py-1 bg-teal-100 text-teal-800 text-xs rounded-full">Database</span>
                            <span class="text-xs text-gray-500">1d</span>
                        </div>
                    </div>
                </div>

                <!-- Task Card 8 -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 cursor-move hover:shadow-md transition-shadow" draggable="true" data-task-id="8">
                    <div class="flex items-start justify-between mb-2">
                        <h4 class="font-medium text-gray-900 text-sm">Crear documentación API</h4>
                        <div class="flex items-center space-x-1">
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Media</span>
                            <button class="text-gray-400 hover:text-gray-600">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                        </div>
                    </div>
                    <p class="text-xs text-gray-600 mb-3">Documentación completa de la API con ejemplos</p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-6 h-6 bg-cyan-500 rounded-full flex items-center justify-center text-white text-xs font-semibold">
                                SW
                            </div>
                            <span class="text-xs text-gray-500">Sarah Wilson</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <span class="px-2 py-1 bg-cyan-100 text-cyan-800 text-xs rounded-full">Docs</span>
                            <span class="text-xs text-gray-500">2d</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Task Modal -->
<div id="addTaskModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-10 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Nueva Tarea</h3>
                <button onclick="closeAddTaskModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="bi bi-x-lg text-xl"></i>
                </button>
            </div>
            
            <form id="addTaskForm" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Título</label>
                    <input type="text" name="title" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Título de la tarea">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Descripción</label>
                    <textarea name="description" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Descripción de la tarea"></textarea>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prioridad</label>
                        <select name="priority" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="low">Baja</option>
                            <option value="medium">Media</option>
                            <option value="high">Alta</option>
                            <option value="critical">Crítica</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Asignado a</label>
                        <select name="assignee" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Sin asignar</option>
                            <option value="john">John Doe</option>
                            <option value="jane">Jane Smith</option>
                            <option value="alex">Alex Brown</option>
                            <option value="chris">Chris Davis</option>
                        </select>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Etiquetas</label>
                    <input type="text" name="labels"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Frontend, Backend, Bug, Feature">
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeAddTaskModal()"
                            class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
                        Crear Tarea
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $this->stop(); ?>


<?php $this->start('scripts'); ?>
<script>
// Global variables
let sortableInstances = [];

// Initialize drag and drop with SortableJS
document.addEventListener('DOMContentLoaded', function() {
    initializeSortableJS();
    initializeFilters();
});

function initializeSortableJS() {
    // Initialize sortable for each column using the global helper
    const columns = document.querySelectorAll('[data-column]');
    
    columns.forEach(column => {
        const columnId = column.getAttribute('data-column');
        const taskContainer = column.querySelector('.space-y-3');
        
        if (taskContainer) {
            // Use the global SortableHelper
            const sortable = window.SortableHelper.initKanban(`[data-column="${columnId}"] .space-y-3`);
            
            if (sortable) {
                sortableInstances.push({
                    columnId: columnId,
                    instance: sortable
                });
            }
        }
    });
}

function updateColumnCounts() {
    const columns = document.querySelectorAll('[data-column]');
    columns.forEach(column => {
        const columnId = column.getAttribute('data-column');
        const taskCount = column.querySelectorAll('[data-task-id]').length;
        const countElement = column.querySelector('.rounded-full');
        if (countElement) {
            countElement.textContent = taskCount;
        }
    });
}

function getColumnName(columnId) {
    const names = {
        'todo': 'Por Hacer',
        'in-progress': 'En Progreso',
        'review': 'En Revisión',
        'done': 'Completado'
    };
    return names[columnId] || columnId;
}

function updateTaskStatus(taskId, newStatus) {
    // Simulate API call
    console.log(`Updating task ${taskId} to status ${newStatus}`);
    // In a real application, you would make an API call here
}

// Filter functions
function toggleFilters() {
    const panel = document.getElementById('filtersPanel');
    panel.classList.toggle('hidden');
}

function applyFilters() {
    const assignee = document.getElementById('assigneeFilter').value;
    const priority = document.getElementById('priorityFilter').value;
    const label = document.getElementById('labelFilter').value;
    
    // Apply filters to task cards
    const taskCards = document.querySelectorAll('[data-task-id]');
    taskCards.forEach(card => {
        let show = true;
        
        // Filter by assignee
        if (assignee && assignee !== '') {
            const assigneeText = card.querySelector('.text-xs.text-gray-500').textContent;
            if (assignee === 'me' && !assigneeText.includes('John')) {
                show = false;
            } else if (assignee === 'unassigned' && !assigneeText.includes('Sin asignar')) {
                show = false;
            }
        }
        
        // Filter by priority
        if (priority && priority !== '') {
            const priorityElement = card.querySelector('.rounded-full');
            if (priorityElement) {
                const priorityText = priorityElement.textContent.toLowerCase();
                if (!priorityText.includes(priority)) {
                    show = false;
                }
            }
        }
        
        // Show/hide card
        card.style.display = show ? 'block' : 'none';
    });
    
    showNotification('Filtros aplicados', 'info');
}

function initializeFilters() {
    // Add event listeners to filter controls
    document.getElementById('assigneeFilter').addEventListener('change', applyFilters);
    document.getElementById('priorityFilter').addEventListener('change', applyFilters);
    document.getElementById('labelFilter').addEventListener('change', applyFilters);
}

// Task management functions
function addNewTask() {
    document.getElementById('addTaskModal').classList.remove('hidden');
}

function addTaskToColumn(columnId) {
    document.getElementById('addTaskModal').classList.remove('hidden');
    // Store the target column for when the form is submitted
    document.getElementById('addTaskForm').setAttribute('data-target-column', columnId);
}

function closeAddTaskModal() {
    document.getElementById('addTaskModal').classList.add('hidden');
    document.getElementById('addTaskForm').reset();
}

// Handle new task form submission
document.getElementById('addTaskForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const targetColumn = this.getAttribute('data-target-column') || 'todo';
    
    // Create new task card
    const newTask = createTaskCard({
        id: Date.now(), // Generate unique ID
        title: formData.get('title'),
        description: formData.get('description'),
        priority: formData.get('priority'),
        assignee: formData.get('assignee'),
        labels: formData.get('labels')
    });
    
    // Add to target column
    const targetColumnElement = document.querySelector(`[data-column="${targetColumn}"] .space-y-3`);
    targetColumnElement.appendChild(newTask);
    
    // Update column count
    updateColumnCounts();
    
    // Close modal
    closeAddTaskModal();
    
    // Show success message
    showNotification('Tarea creada exitosamente', 'success');
});

function createTaskCard(task) {
    const card = document.createElement('div');
    card.className = 'bg-white rounded-lg shadow-sm border border-gray-200 p-4 cursor-move hover:shadow-md transition-shadow task-card';
    card.setAttribute('data-task-id', task.id);
    
    const priorityColors = {
        'critical': 'bg-red-100 text-red-800',
        'high': 'bg-orange-100 text-orange-800',
        'medium': 'bg-yellow-100 text-yellow-800',
        'low': 'bg-green-100 text-green-800'
    };
    
    const assigneeColors = ['bg-blue-500', 'bg-green-500', 'bg-purple-500', 'bg-pink-500', 'bg-indigo-500', 'bg-teal-500', 'bg-cyan-500'];
    const randomColor = assigneeColors[Math.floor(Math.random() * assigneeColors.length)];
    
    card.innerHTML = `
        <div class="flex items-start justify-between mb-2">
            <h4 class="font-medium text-gray-900 text-sm">${task.title}</h4>
            <div class="flex items-center space-x-1">
                <span class="px-2 py-1 ${priorityColors[task.priority]} text-xs rounded-full">${task.priority}</span>
                <button class="text-gray-400 hover:text-gray-600">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>
            </div>
        </div>
        <p class="text-xs text-gray-600 mb-3">${task.description}</p>
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <div class="w-6 h-6 ${randomColor} rounded-full flex items-center justify-center text-white text-xs font-semibold">
                    ${task.assignee ? task.assignee.charAt(0).toUpperCase() : '?'}
                </div>
                <span class="text-xs text-gray-500">${task.assignee || 'Sin asignar'}</span>
            </div>
            <div class="flex items-center space-x-1">
                <span class="px-2 py-1 bg-gray-100 text-gray-800 text-xs rounded-full">${task.labels || 'General'}</span>
                <span class="text-xs text-gray-500">Ahora</span>
            </div>
        </div>
    `;
    
    // Add drag event listeners
    card.addEventListener('dragstart', handleDragStart);
    card.addEventListener('dragend', handleDragEnd);
    
    return card;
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

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    if (e.ctrlKey || e.metaKey) {
        switch(e.key) {
            case 'n':
                e.preventDefault();
                addNewTask();
                break;
            case 'f':
                e.preventDefault();
                toggleFilters();
                break;
        }
    }
});
</script>
<?php $this->stop(); ?>
