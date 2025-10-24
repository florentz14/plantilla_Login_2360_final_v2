<?php $this->layout('layouts/main', [
    'title' => 'Direcciones de Usuarios',
    'headerTitle' => 'Direcciones de Usuarios',
    'headerDescription' => 'Gestiona las direcciones de los usuarios del sistema'
]); ?>

<?php $this->start('main_content'); ?>

<!-- Header con Breadcrumb -->
<div class="mb-8 relative overflow-hidden">
    <div class="bg-gradient-to-br from-purple-600 via-indigo-600 to-blue-700 rounded-2xl shadow-2xl p-8">
        <!-- Patrón decorativo de fondo -->
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="address-index-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                        <circle cx="20" cy="20" r="2" fill="white"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#address-index-pattern)"/>
            </svg>
        </div>
        
        <!-- Contenido del header -->
        <div class="relative z-10">
            <!-- Primera fila: Título y botón -->
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6 mb-6">
                <!-- Información principal -->
                <div class="flex items-start space-x-4 flex-1">
                    <!-- Icono decorativo -->
                    <div class="hidden md:block p-4 bg-white/10 backdrop-blur-sm rounded-2xl">
                        <i class="bi bi-geo-alt-fill text-4xl text-white"></i>
                    </div>
                    
                    <!-- Título y descripción -->
                    <div class="flex-1">
                        <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight mb-2">
                            Direcciones de Usuarios
                        </h1>
                        <p class="text-purple-100 text-base md:text-lg">
                            Gestiona las direcciones de los usuarios del sistema
                        </p>
                    </div>
                </div>
                
                <!-- Botón de crear -->
                <div class="flex flex-row gap-3 md:self-start">
                    <a href="<?= url('/users/address/create') ?>" 
                       class="inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-gray-50 text-purple-600 rounded-xl font-semibold transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105 transform">
                        <i class="bi bi-plus-circle-fill mr-2 text-lg"></i>
                        Nueva Dirección
                    </a>
                </div>
            </div>
            
            <!-- Segunda fila: Breadcrumb Manual -->
            <div class="flex items-center text-sm text-purple-200">
                <?= breadcrumb_manual([
                    ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                    ['text' => 'Usuarios', 'url' => '/users'],
                    ['text' => 'Direcciones', 'url' => null]
                ]) ?>
            </div>
        </div>
    </div>
</div>

<!-- Mensaje Informativo -->
<div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 mb-8 shadow-xl" data-aos="fade-down" data-aos-duration="800">
    <div class="flex items-start">
        <div class="flex-shrink-0">
            <div class="w-10 h-10 bg-purple-600 rounded-lg flex items-center justify-center text-white">
                <i class="bi bi-geo-alt-fill text-lg"></i>
            </div>
        </div>
        <div class="ml-4">
            <h3 class="text-lg font-semibold text-white mb-2">Gestión de Direcciones</h3>
            <p class="text-white/70 mb-4">Administra las direcciones físicas y de contacto de los usuarios. Organiza por tipo, ubicación y estado.</p>
            <div class="flex flex-wrap gap-2">
                <span class="px-3 py-1 bg-purple-500/20 text-purple-300 rounded-full text-sm">
                    <i class="bi bi-geo-alt-fill mr-1"></i>Ubicación
                </span>
                <span class="px-3 py-1 bg-blue-500/20 text-blue-300 rounded-full text-sm">
                    <i class="bi bi-person-fill mr-1"></i>Usuarios
                </span>
                <span class="px-3 py-1 bg-green-500/20 text-green-300 rounded-full text-sm">
                    <i class="bi bi-house-fill mr-1"></i>Direcciones
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Filtros y Búsqueda -->
<div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 mb-8 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Búsqueda -->
        <div class="lg:col-span-2">
            <label class="block text-sm font-medium text-white/80 mb-2">Buscar direcciones</label>
            <div class="relative">
                <input type="text" 
                       x-data="searchBox({
                           maxLength: 50,
                           debounceDelay: 300,
                           maxSuggestions: 8,
                           maxRecentSearches: 5,
                           localStorageKey: 'userAddressesSearchHistory',
                           quickFilters: [
                               { id: 1, label: 'Casa', value: 'home', icon: 'bi bi-house' },
                               { id: 2, label: 'Trabajo', value: 'work', icon: 'bi bi-building' },
                               { id: 3, label: 'Facturación', value: 'billing', icon: 'bi bi-receipt' }
                           ]
                       })"
                       x-model="searchTerm"
                       @input="handleSearch"
                       @focus="showSuggestions = true"
                       @blur="hideSuggestions"
                       @keydown.arrow-down="navigateSuggestions('down')"
                       @keydown.arrow-up="navigateSuggestions('up')"
                       @keydown.enter="selectSuggestion"
                       placeholder="Buscar por dirección, ciudad, usuario..."
                       class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-300">
                <i class="bi bi-search absolute right-3 top-1/2 transform -translate-y-1/2 text-white/50"></i>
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
                    { value: 'home', label: 'Casa', description: 'Dirección residencial' },
                    { value: 'work', label: 'Trabajo', description: 'Dirección laboral' },
                    { value: 'billing', label: 'Facturación', description: 'Dirección de facturación' },
                    { value: 'shipping', label: 'Envío', description: 'Dirección de envío' }
                ]
            })" class="relative">
                <button @click="toggleDropdown" 
                        class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all duration-300 text-left flex items-center justify-between">
                    <span x-text="selectedOption ? selectedOption.label : placeholder"></span>
                    <i class="bi bi-chevron-down transition-transform duration-200" :class="isOpen ? 'rotate-180' : ''"></i>
                </button>
            </div>
        </div>

        <!-- Filtro por Ciudad -->
        <div>
            <label class="block text-sm font-medium text-white/80 mb-2">Ciudad</label>
            <div x-data="firenzeiSelect({
                placeholder: 'Todas las ciudades',
                searchable: true,
                clearable: true,
                options: [
                    { value: '', label: 'Todas las ciudades' },
                    { value: 'madrid', label: 'Madrid', description: 'Madrid, España' },
                    { value: 'barcelona', label: 'Barcelona', description: 'Barcelona, España' },
                    { value: 'valencia', label: 'Valencia', description: 'Valencia, España' },
                    { value: 'sevilla', label: 'Sevilla', description: 'Sevilla, España' }
                ]
            })" class="relative">
                <button @click="toggleDropdown" 
                        class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all duration-300 text-left flex items-center justify-between">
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
    stats_card('Total Direcciones', '156', 'bi-geo-alt-fill', '+12', 'positive', 'purple', 'Este mes');
    stats_card('Direcciones Casa', '89', 'bi-house-fill', '+5', 'positive', 'blue', 'Residenciales');
    stats_card('Direcciones Trabajo', '45', 'bi-building-fill', '+3', 'positive', 'green', 'Laborales');
    stats_card('Ciudades Diferentes', '23', 'bi-map-fill', '+2', 'positive', 'orange', 'Ubicaciones');
    ?>
</div>

<!-- Tabla de Direcciones -->
<div class="bg-white/10 backdrop-blur-sm rounded-2xl shadow-xl overflow-hidden" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
    <!-- Header de la tabla -->
    <div class="px-6 py-4 border-b border-white/10">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-lg font-semibold text-white">Lista de Direcciones</h3>
                <p class="text-white/70 text-sm">Gestiona todas las direcciones de usuarios del sistema</p>
            </div>
            <div class="mt-4 sm:mt-0">
                <a href="<?= url('/users/address/create') ?>" 
                   class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-colors duration-200">
                    <i class="bi bi-plus-lg mr-2"></i>
                    Nueva Dirección
                </a>
            </div>
        </div>
    </div>

    <!-- Contenido de la tabla -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-white/5">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white/70 uppercase tracking-wider">Usuario</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white/70 uppercase tracking-wider">Dirección</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white/70 uppercase tracking-wider">Tipo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white/70 uppercase tracking-wider">Ciudad</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white/70 uppercase tracking-wider">Estado</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-white/70 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                <!-- Dirección 1 -->
                <tr class="hover:bg-white/5 transition-colors duration-200">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="bi bi-person-fill text-blue-600"></i>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-white">Juan Pérez</div>
                                <div class="text-sm text-white/70">juan.perez@ejemplo.com</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-white">Calle Mayor 123, 2º B</div>
                        <div class="text-sm text-white/70">28001 Madrid</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded-full">Casa</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                        Madrid
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full">Activa</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex items-center justify-end space-x-2">
                            <a href="<?= url('/users/address/1') ?>" 
                               class="text-blue-400 hover:text-blue-300 transition-colors duration-200" title="Ver detalles">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="<?= url('/users/address/1/edit') ?>" 
                               class="text-yellow-400 hover:text-yellow-300 transition-colors duration-200" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button class="text-red-400 hover:text-red-300 transition-colors duration-200" title="Eliminar">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>

                <!-- Dirección 2 -->
                <tr class="hover:bg-white/5 transition-colors duration-200">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="bi bi-person-fill text-green-600"></i>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-white">María García</div>
                                <div class="text-sm text-white/70">maria.garcia@ejemplo.com</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-white">Avenida Diagonal 456, 5º A</div>
                        <div class="text-sm text-white/70">08028 Barcelona</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full">Trabajo</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                        Barcelona
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full">Activa</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex items-center justify-end space-x-2">
                            <a href="<?= url('/users/address/2') ?>" 
                               class="text-blue-400 hover:text-blue-300 transition-colors duration-200" title="Ver detalles">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="<?= url('/users/address/2/edit') ?>" 
                               class="text-yellow-400 hover:text-yellow-300 transition-colors duration-200" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button class="text-red-400 hover:text-red-300 transition-colors duration-200" title="Eliminar">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>

                <!-- Dirección 3 -->
                <tr class="hover:bg-white/5 transition-colors duration-200">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                                <i class="bi bi-person-fill text-purple-600"></i>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-white">Carlos López</div>
                                <div class="text-sm text-white/70">carlos.lopez@ejemplo.com</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-white">Calle Colón 789, 1º C</div>
                        <div class="text-sm text-white/70">46001 Valencia</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold bg-orange-100 text-orange-800 rounded-full">Facturación</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                        Valencia
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold bg-yellow-100 text-yellow-800 rounded-full">Pendiente</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex items-center justify-end space-x-2">
                            <a href="<?= url('/users/address/3') ?>" 
                               class="text-blue-400 hover:text-blue-300 transition-colors duration-200" title="Ver detalles">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="<?= url('/users/address/3/edit') ?>" 
                               class="text-yellow-400 hover:text-yellow-300 transition-colors duration-200" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button class="text-red-400 hover:text-red-300 transition-colors duration-200" title="Eliminar">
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
                Mostrando 1-3 de 3 direcciones
            </div>
            <div class="flex items-center space-x-2">
                <button class="px-3 py-1 text-sm text-white/70 hover:text-white transition-colors duration-200 disabled:opacity-50" disabled>
                    <i class="bi bi-chevron-left"></i>
                </button>
                <span class="px-3 py-1 text-sm bg-purple-600 text-white rounded">1</span>
                <button class="px-3 py-1 text-sm text-white/70 hover:text-white transition-colors duration-200 disabled:opacity-50" disabled>
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="<?= $this->asset('js/firenzeiSelect.js') ?>"></script>
<script src="<?= $this->asset('js/search-box-init.js') ?>"></script>

<?php $this->end('main_content'); ?>
