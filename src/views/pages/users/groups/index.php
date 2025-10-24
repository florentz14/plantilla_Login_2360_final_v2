<?php $this->layout('layouts/main', [
    'title' => 'Grupos de Usuarios',
    'headerTitle' => 'Grupos de Usuarios',
    'headerDescription' => 'Gestiona los grupos de usuarios del sistema'
]); ?>

<?php $this->start('main_content'); ?>

<!-- Header Optimizado con Breadcrumb -->
<div class="mb-8 relative overflow-hidden">
    <div class="bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 rounded-2xl shadow-2xl p-8">
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="groups-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                        <circle cx="20" cy="20" r="2" fill="white"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#groups-pattern)"/>
            </svg>
        </div>
        
        <div class="relative z-10">
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6 mb-6">
                <div class="flex items-start space-x-4 flex-1">
                    <div class="hidden md:block p-4 bg-white/10 backdrop-blur-sm rounded-2xl">
                        <i class="bi bi-people-fill text-4xl text-white"></i>
                    </div>
                    
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">
                                Grupos de Usuarios
                            </h1>
                            <span class="hidden md:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm">
                                <i class="bi bi-database mr-1"></i>
                                <?= count($groups ?? []) ?> grupos
                            </span>
                        </div>
                        <p class="text-blue-100 text-base md:text-lg">
                            Organiza y gestiona permisos de manera eficiente
                        </p>
                    </div>
                </div>
                
                <div class="flex flex-row gap-3 md:self-start">
                    <button onclick="exportGroups()" 
                            class="inline-flex items-center justify-center px-5 py-3 bg-white/10 hover:bg-white/20 text-white rounded-xl font-medium transition-all duration-200 backdrop-blur-sm border border-white/20 hover:border-white/30 hover:scale-105 transform">
                        <i class="bi bi-download mr-2"></i>
                        <span class="hidden sm:inline">Exportar</span>
                    </button>
                    
                    <a href="<?= url('/users/groups/create') ?>" 
                       class="inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-gray-50 text-blue-600 rounded-xl font-semibold transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105 transform">
                        <i class="bi bi-plus-circle-fill mr-2 text-lg"></i>
                        Nuevo
                    </a>
                </div>
            </div>
            
            <div class="flex items-center text-sm text-blue-200">
                <?= breadcrumb_manual([
                    ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                    ['text' => 'Usuarios', 'url' => '/users'],
                    ['text' => 'Grupos', 'url' => null]
                ]) ?>
            </div>
        </div>
    </div>
</div>

<!-- Group Statistics Section - Diseño Creativo -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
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
                            <p class="text-sm font-semibold text-blue-800">Total Grupos</p>
                            <p class="text-3xl font-bold text-blue-900"><?= count($groups ?? []) ?></p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 mt-3">
                        <div class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></div>
                        <span class="text-xs text-blue-800 font-medium">Todos los grupos</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="relative overflow-hidden bg-gradient-to-br from-green-50 via-emerald-100 to-teal-100 rounded-2xl shadow-sm border border-green-200/50 backdrop-blur-sm">
        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-400/20 to-emerald-400/20 rounded-full -translate-y-16 translate-x-16"></div>
        <div class="relative p-6">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-2">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-sm">
                            <i class="bi bi-check-circle-fill text-white text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-green-800">Activos</p>
                            <p class="text-3xl font-bold text-green-900">
                                <?= count(array_filter($groups ?? [], fn($g) => $g['status'] ?? false)) ?>
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 mt-3">
                        <div class="w-2 h-2 bg-green-600 rounded-full animate-pulse"></div>
                        <span class="text-xs text-green-800 font-medium">Grupos activos</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="relative overflow-hidden bg-gradient-to-br from-purple-50 via-violet-100 to-fuchsia-100 rounded-2xl shadow-sm border border-purple-200/50 backdrop-blur-sm">
        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-400/20 to-violet-400/20 rounded-full -translate-y-16 translate-x-16"></div>
        <div class="relative p-6">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-2">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-violet-600 rounded-xl flex items-center justify-center shadow-sm">
                            <i class="bi bi-shield-fill text-white text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-purple-800">Sistema</p>
                            <p class="text-3xl font-bold text-purple-900">0</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 mt-3">
                        <div class="w-2 h-2 bg-purple-600 rounded-full animate-pulse"></div>
                        <span class="text-xs text-purple-800 font-medium">Grupos del sistema</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="relative overflow-hidden bg-gradient-to-br from-orange-50 via-amber-100 to-yellow-100 rounded-2xl shadow-sm border border-orange-200/50 backdrop-blur-sm">
        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-orange-400/20 to-amber-400/20 rounded-full -translate-y-16 translate-x-16"></div>
        <div class="relative p-6">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-2">
                        <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-amber-600 rounded-xl flex items-center justify-center shadow-sm">
                            <i class="bi bi-gear-fill text-white text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-orange-800">Personalizados</p>
                            <p class="text-3xl font-bold text-orange-900">0</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 mt-3">
                        <div class="w-2 h-2 bg-orange-600 rounded-full animate-pulse"></div>
                        <span class="text-xs text-orange-800 font-medium">Grupos personalizados</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filtros y Búsqueda -->
<div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 mb-8 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Búsqueda -->
        <div class="lg:col-span-2">
            <label class="block text-sm font-medium text-white/80 mb-2">Buscar grupos</label>
            <div class="relative">
                <input type="text" 
                       x-data="searchBox({
                           maxLength: 50,
                           debounceDelay: 300,
                           maxSuggestions: 8,
                           maxRecentSearches: 5,
                           localStorageKey: 'userGroupsSearchHistory',
                           quickFilters: [
                               { id: 1, label: 'Administradores', value: 'admin', icon: 'bi bi-shield-fill' },
                               { id: 2, label: 'Usuarios', value: 'user', icon: 'bi bi-person' },
                               { id: 3, label: 'Invitados', value: 'guest', icon: 'bi bi-person-dash' }
                           ]
                       })"
                       x-model="searchTerm"
                       @input="handleSearch"
                       @focus="showSuggestions = true"
                       @blur="hideSuggestions"
                       @keydown.arrow-down="navigateSuggestions('down')"
                       @keydown.arrow-up="navigateSuggestions('up')"
                       @keydown.enter="selectSuggestion"
                       placeholder="Buscar por nombre, descripción o tipo..."
                       class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300">
                <i class="bi bi-search absolute right-3 top-1/2 transform -translate-y-1/2 text-white/50"></i>
            </div>
        </div>

        <!-- Filtro por Estado -->
        <div>
            <label class="block text-sm font-medium text-white/80 mb-2">Estado</label>
            <div x-data="firenzeiSelect({
                placeholder: 'Todos los estados',
                searchable: false,
                clearable: true,
                options: [
                    { value: '', label: 'Todos los estados' },
                    { value: 'active', label: 'Activo' },
                    { value: 'inactive', label: 'Inactivo' },
                    { value: 'archived', label: 'Archivado' }
                ]
            })" class="relative">
                <button @click="toggleDropdown" 
                        class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all duration-300 text-left flex items-center justify-between">
                    <span x-text="selectedOption ? selectedOption.label : placeholder"></span>
                    <i class="bi bi-chevron-down transition-transform duration-200" :class="isOpen ? 'rotate-180' : ''"></i>
                </button>
            </div>
        </div>

        <!-- Filtro por Tipo -->
        <div>
            <label class="block text-sm font-medium text-white/80 mb-2">Tipo</label>
            <div x-data="firenzeiSelect({
                placeholder: 'Todos los tipos',
                searchable: false,
                clearable: true,
                options: [
                    { value: '', label: 'Todos los tipos' },
                    { value: 'admin', label: 'Administrador' },
                    { value: 'user', label: 'Usuario' },
                    { value: 'guest', label: 'Invitado' },
                    { value: 'custom', label: 'Personalizado' }
                ]
            })" class="relative">
                <button @click="toggleDropdown" 
                        class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all duration-300 text-left flex items-center justify-between">
                    <span x-text="selectedOption ? selectedOption.label : placeholder"></span>
                    <i class="bi bi-chevron-down transition-transform duration-200" :class="isOpen ? 'rotate-180' : ''"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Estadísticas Rápidas -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
    <?php
    stats_card('Total Grupos', '12', 'bi-people-fill', '+2', 'positive', 'blue', 'Este mes');
    stats_card('Grupos Activos', '8', 'bi-check-circle-fill', '+1', 'positive', 'green', 'Activos');
    stats_card('Miembros Totales', '247', 'bi-person-fill', '+15', 'positive', 'purple', 'En todos los grupos');
    stats_card('Grupos Personalizados', '4', 'bi-gear-fill', '0', 'neutral', 'orange', 'Creados por usuarios');
    ?>
</div>

<!-- Tabla de Grupos -->
<div class="bg-white/10 backdrop-blur-sm rounded-2xl shadow-xl overflow-hidden" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
    <!-- Header de la tabla -->
    <div class="px-6 py-4 border-b border-white/10">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-lg font-semibold text-white">Lista de Grupos</h3>
                <p class="text-white/70 text-sm">Gestiona todos los grupos de usuarios del sistema</p>
            </div>
            <div class="mt-4 sm:mt-0">
                <a href="<?= url('/users/groups/create') ?>" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200">
                    <i class="bi bi-plus-lg mr-2"></i>
                    Nuevo Grupo
                </a>
            </div>
        </div>
    </div>

    <!-- Contenido de la tabla -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-white/5">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white/70 uppercase tracking-wider">Grupo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white/70 uppercase tracking-wider">Tipo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white/70 uppercase tracking-wider">Miembros</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white/70 uppercase tracking-wider">Estado</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white/70 uppercase tracking-wider">Creado</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-white/70 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                <!-- Grupo Administradores -->
                <tr class="hover:bg-white/5 transition-colors duration-200">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                                <i class="bi bi-shield-fill text-red-600"></i>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-white">Administradores</div>
                                <div class="text-sm text-white/70">Acceso completo al sistema</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold bg-red-100 text-red-800 rounded-full">Admin</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                        <div class="flex items-center">
                            <span class="text-white/70">3 miembros</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full">Activo</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white/70">
                        <?= time_ago('2024-01-15 10:30:00') ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex items-center justify-end space-x-2">
                            <a href="<?= url('/users/groups/1') ?>" 
                               class="text-blue-400 hover:text-blue-300 transition-colors duration-200">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="<?= url('/users/groups/1/edit') ?>" 
                               class="text-yellow-400 hover:text-yellow-300 transition-colors duration-200">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button class="text-red-400 hover:text-red-300 transition-colors duration-200">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>

                <!-- Grupo Usuarios -->
                <tr class="hover:bg-white/5 transition-colors duration-200">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                <i class="bi bi-person-fill text-blue-600"></i>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-white">Usuarios</div>
                                <div class="text-sm text-white/70">Acceso estándar al sistema</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded-full">Usuario</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                        <div class="flex items-center">
                            <span class="text-white/70">156 miembros</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full">Activo</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white/70">
                        <?= time_ago('2024-01-10 14:20:00') ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex items-center justify-end space-x-2">
                            <a href="<?= url('/users/groups/2') ?>" 
                               class="text-blue-400 hover:text-blue-300 transition-colors duration-200">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="<?= url('/users/groups/2/edit') ?>" 
                               class="text-yellow-400 hover:text-yellow-300 transition-colors duration-200">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button class="text-red-400 hover:text-red-300 transition-colors duration-200">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>

                <!-- Grupo Invitados -->
                <tr class="hover:bg-white/5 transition-colors duration-200">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                                <i class="bi bi-person-dash-fill text-gray-600"></i>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-white">Invitados</div>
                                <div class="text-sm text-white/70">Acceso limitado al sistema</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold bg-gray-100 text-gray-800 rounded-full">Invitado</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                        <div class="flex items-center">
                            <span class="text-white/70">88 miembros</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full">Activo</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white/70">
                        <?= time_ago('2024-01-05 09:15:00') ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex items-center justify-end space-x-2">
                            <a href="<?= url('/users/groups/3') ?>" 
                               class="text-blue-400 hover:text-blue-300 transition-colors duration-200">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="<?= url('/users/groups/3/edit') ?>" 
                               class="text-yellow-400 hover:text-yellow-300 transition-colors duration-200">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button class="text-red-400 hover:text-red-300 transition-colors duration-200">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Paginación -->
    <div class="px-6 py-4 border-t border-white/10">
        <div class="flex items-center justify-between">
            <div class="text-sm text-white/70">
                Mostrando 1-3 de 3 grupos
            </div>
            <div class="flex items-center space-x-2">
                <button class="px-3 py-1 text-sm text-white/70 hover:text-white transition-colors duration-200 disabled:opacity-50" disabled>
                    <i class="bi bi-chevron-left"></i>
                </button>
                <span class="px-3 py-1 text-sm bg-blue-600 text-white rounded">1</span>
                <button class="px-3 py-1 text-sm text-white/70 hover:text-white transition-colors duration-200 disabled:opacity-50" disabled>
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
</div>
<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<!-- Scripts -->
<script src="<?= $this->asset('js/firenzeiSelect.js') ?>"></script>
<script src="<?= $this->asset('js/search-box-init.js') ?>"></script>

<script>
    function exportGroups(format = 'excel') {
        console.log(`📊 Exportando grupos en formato ${format}...`);
        window.location.href = `/users/groups/export?format=${format}`;
    }
</script>

<?php $this->stop(); ?>
