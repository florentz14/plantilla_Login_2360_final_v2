<?php
/**
 * Layout Principal del Dashboard Administrativo
 * Layout Fijo con Sidebar Dinámico - TailwindCSS + Alpine.js + AOS
 */

// Obtener datos del usuario autenticado usando helpers
$user = auth_user();
$userRoles = $user['roles'] ?? [];
$userPermissions = $user['permissions'] ?? [];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($title ?? 'Modern Admin Dashboard') ?></title>

    <!-- Tailwind CSS 4 -->
    <link rel="stylesheet" href="<?= $this->asset('css/app.css') ?>">
    
    <!-- Navbar CSS - Estilos del navbar -->
    <link rel="stylesheet" href="<?= $this->asset('css/navbar.css') ?>">

    <!-- Select CSS - Estilos para selects -->
    <link rel="stylesheet" href="<?= $this->asset('css/select.css') ?>">

    <!-- Search CSS - Estilos para búsquedas -->
    <link rel="stylesheet" href="<?= $this->asset('css/search.css') ?>">

    <!-- Form CSS - Estilos para formularios -->
    <!-- <link rel="stylesheet" href="<?= $this->asset('css/form.css') ?>"> -->

    <!-- Alpine.js compilado con todos los componentes incluidos -->
    <script type="module" src="<?= $this->asset('js/alpine.js') ?>"></script>
    
    <!-- Sistema de Traducciones Completo -->
    <script src="<?= $this->asset('js/i18n-complete.js') ?>"></script>
    
    <!-- SearchBox Component -->
    <script src="<?= $this->asset('js/search-box-init.js') ?>"></script>

    <!-- Funciones globales de FirenzeiSelect -->
    <script type="module">
        import { getFirenzeiSelectValues, getFirenzeiSelectFormData, firenzeiSelect } from '<?= $this->asset('js/firenzei-select-init.js') ?>';
        // funciones globales
        window.getFirenzeiSelectValues = getFirenzeiSelectValues;
        window.getFirenzeiSelectFormData = getFirenzeiSelectFormData;
        window.firenzeiSelect = firenzeiSelect;
        
        console.log('🚀 Funciones globales de FirenzeiSelect cargadas');
    </script>


    <!-- AOS (Animate On Scroll) -->
    <link rel="stylesheet" href="<?= $this->asset('css/aos.css') ?>">
    <!-- AOS compilado - Debe cargarse antes que app.js -->
    <script type="module" src="<?= $this->asset('js/aos.js') ?>"></script>
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="<?= $this->asset('css/bootstrap-icons.css') ?>">
    
    <!-- Native Date Inputs -->
    <link rel="stylesheet" href="<?= $this->asset('css/native-date-inputs.css') ?>">

    <!-- SweetAlert2 compilado -->
    <script src="<?= $this->asset('js/sweetalert2.min.js') ?>"></script>
    
    <!-- Chart.js -->
    <script src="<?= $this->asset('js/chart.min.js') ?>"></script>
    
    <!-- SortableJS para drag and drop -->
    <script src="<?= $this->asset('js/sortable.min.js') ?>"></script>
    
    <!-- SortableJS Helper -->
    <script src="<?= $this->asset('js/sortable-helper.js') ?>"></script>
    
    <!-- SortableJS Styles -->
    <link rel="stylesheet" href="<?= $this->asset('css/sortable.css') ?>">
    
    <!-- Inter Fonts (Local) -->
    <link rel="stylesheet" href="<?= $this->asset('css/inter-fonts.css') ?>">
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?= csrf_token() ?>">

    <!-- Estilos centralizados en app.css -->

    <!-- Styles de la plantilla -->
    <?= $this->section('styles') ?>
    
    <!-- Footer Fix Styles -->
    <style>
        /* Asegurar que el footer siempre sea visible */
        footer {
            pointer-events: auto !important;
            opacity: 1 !important;
            visibility: visible !important;
        }
        
        /* Evitar que el contenido cubra el footer */
        main {
            position: relative;
            z-index: 0;
        }
        
        footer {
            position: fixed !important;
            z-index: 100 !important;
        }
    </style>
</head>

<body x-data="dashboardApp()" class="bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 min-h-screen overflow-hidden">
    <div class="flex h-screen overflow-hidden">

        <!-- Fixed Sidebar - Componente con 3 niveles -->
        <?php include __DIR__ . '/../components/sidebar.php'; ?>

        <!-- Fixed Top Navigation Bar -->
        <header class="fixed top-0 glass-effect shadow-sm z-50 transition-all duration-300 ease-in-out border-l border-white/20"
            :style="`left: ${sidebarExpanded ? '16rem' : '4rem'}; right: 0;`"
            data-aos="fade-down">
            <div class="px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">

                    <!-- Left side -->
                    <div class="flex items-center space-x-4">
                        <button @click="sidebarExpanded = !sidebarExpanded"
                            class="p-2 rounded-lg text-white hover:bg-white/20 transition-colors duration-200">
                            <i class="bi bi-list text-xl"></i>
                        </button>
                        <nav class="hidden md:flex space-x-2">
                            <a href="<?= url('/') ?>"
                                class="text-white hover:text-blue-300 p-2 rounded-lg hover:bg-white/20 transition-all duration-200"
                                title="Ir al Inicio Público">
                                <i class="bi bi-house text-xl"></i>
                            </a>
                        </nav>
                    </div>

                    <!-- Center - Search Component -->
                    <div class="flex-1 mx-4" x-data="searchBox({
                        maxLength: 50,
                        debounceDelay: 300,
                        maxSuggestions: 8,
                        maxRecentSearches: 5,
                        localStorageKey: 'navbarSearchHistory',
                        quickFilters: [
                            { id: 1, label: 'Usuarios', value: 'user', icon: 'bi bi-person' },
                            { id: 2, label: 'Roles', value: 'role', icon: 'bi bi-person-badge' },
                            { id: 3, label: 'Permisos', value: 'permission', icon: 'bi bi-shield-check' }
                        ]
                    })">
                        <div class="relative">
                            <div class="relative">
                                <input 
                                    type="text" 
                                    x-model="searchTerm"
                                    @input="handleSearch"
                                    @keydown="handleKeydown"
                                    @focus="showSuggestions = true; expanded = true"
                                    @blur="hideSuggestions; if (!searchTerm) { setTimeout(() => expanded = false, 200) }"
                                    @click="expanded = true"
                                    placeholder="Buscar..."
                                    :class="expanded ? 'w-80' : 'w-48'"
                                    class="pl-10 pr-4 py-2 bg-white/10 backdrop-blur-sm border border-white/20 rounded-lg text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                                >
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="bi bi-search text-white/60"></i>
                </div>
                                <div x-show="searchTerm" @click="clearSearch" class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer">
                                    <i class="bi bi-x text-white/60 hover:text-white transition-colors"></i>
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
                                 class="absolute z-50 mt-1 bg-white rounded-lg shadow-xl border border-gray-200 max-h-80 overflow-y-auto"
                                 :class="expanded ? 'w-80' : 'w-48'">
                                
                                <!-- Quick Filters -->
                                <div x-show="!searchTerm && recentSearches.length === 0" class="p-3 border-b border-gray-100">
                                    <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Filtros Rápidos</div>
                                    <div class="flex flex-wrap gap-2">
                                        <template x-for="filter in config.quickFilters" :key="filter.id">
                                            <button @click="applyQuickFilter(filter.value)"
                                                    :class="activeFilter === filter.value ? 'bg-blue-100 text-blue-700 border-blue-200' : 'bg-gray-100 text-gray-600 border-gray-200'"
                                                    class="flex items-center px-3 py-1 rounded-full text-xs border hover:bg-gray-200 transition-colors">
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
                                        <span x-show="searchDuration > 0" class="text-gray-400 ml-2">
                                            - <span x-text="formatDuration(searchDuration)"></span>
                                        </span>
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
                                                <span class="text-xs text-gray-400" x-text="item.permissions + ' permisos'"></span>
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
                                    <div class="text-sm">No se encontraron resultados</div>
                                    <div class="text-xs text-gray-400 mt-1">Intenta con otros términos</div>
                                </div>

                                <!-- Loading -->
                                <div x-show="isSearching" class="px-4 py-3 text-center text-gray-500">
                                    <div class="flex items-center justify-center">
                                        <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600 mr-2"></div>
                                        <span class="text-sm">Buscando...</span>
                                    </div>
                                </div>

                                <!-- Analytics (solo en desarrollo) -->
                                <div x-show="analytics.searches > 0" class="px-3 py-2 text-xs text-gray-400 border-t border-gray-100">
                                    <span x-text="analytics.searches + ' búsquedas realizadas'"></span>
                                    <span x-show="analytics.avgDuration > 0" class="ml-2">
                                        - Promedio: <span x-text="formatDuration(analytics.avgDuration)"></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right side -->
                    <div class="flex items-center space-x-4">
                            <!-- Messages -->
                            <div x-data="{ open: false }" class="relative">
                                <button @click="open = !open"
                                    class="relative p-2 rounded-lg text-white hover:bg-white/20 transition-colors duration-200">
                                    <i class="bi bi-chat-dots text-xl"></i>
                                    <span
                                        class="absolute -top-2 -right-2 h-6 w-6 bg-red-500 rounded-full flex items-center justify-center text-xs text-white font-bold shadow-sm">3</span>
                                </button>
                                <div x-show="open" @click.away="open = false"
                                    x-transition:enter="transition ease-out duration-200"
                                    x-transition:enter-start="opacity-0 transform scale-95"
                                    x-transition:enter-end="opacity-100 transform scale-100"
                                    class="absolute right-0 mt-2 w-96 bg-white/95 backdrop-blur-md rounded-xl shadow-2xl border border-white/20">
                                    <div class="p-6">
                                        <div class="flex items-center justify-between mb-4">
                                            <h3 class="text-gray-800 font-bold text-lg">Messages</h3>
                                            <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full font-medium">3 New</span>
                </div>
                                        <div class="space-y-3">
                                            <div
                                                class="flex items-center space-x-4 p-3 rounded-lg hover:bg-gray-50 transition-colors duration-200 cursor-pointer">
                                                <img src="https://ui-avatars.com/api/?name=<?= urlencode($userName ?? 'Usuario') ?>&background=3b82f6&color=ffffff&size=256"
                                                    alt="User" class="w-12 h-12 rounded-full ring-2 ring-blue-200">
                                                <div class="flex-1">
                                                    <p class="text-gray-800 text-sm font-semibold">Sarah Connor</p>
                                                    <p class="text-gray-600 text-xs">New project update available...</p>
                                                    <p class="text-gray-400 text-xs mt-1">2 minutes ago</p>
                                                </div>
                                                <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                                            </div>
                                            <div
                                                class="flex items-center space-x-4 p-3 rounded-lg hover:bg-gray-50 transition-colors duration-200 cursor-pointer">
                                                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
                                                    alt="User" class="w-12 h-12 rounded-full ring-2 ring-green-200">
                                                <div class="flex-1">
                                                    <p class="text-gray-800 text-sm font-semibold">John Doe</p>
                                                    <p class="text-gray-600 text-xs">Meeting scheduled for tomorrow</p>
                                                    <p class="text-gray-400 text-xs mt-1">5 minutes ago</p>
                                                </div>
                                                <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                            </div>
                                        </div>
                                        <div class="mt-4 pt-4 border-t border-gray-200">
                                            <button class="w-full text-blue-600 hover:text-blue-700 text-sm font-medium transition-colors duration-200">
                                                View All Messages
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <!-- Notifications -->
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open"
                                class="relative p-2 rounded-lg text-white hover:bg-white/20 transition-colors duration-200">
                                <i class="bi bi-bell text-xl"></i>
                                <span
                                    class="absolute -top-2 -right-2 h-6 w-6 bg-yellow-500 rounded-full flex items-center justify-center text-xs text-white font-bold shadow-sm">9+</span>
                            </button>
                            <div x-show="open" @click.away="open = false"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 transform scale-95"
                                x-transition:enter-end="opacity-100 transform scale-100"
                                class="absolute right-0 mt-2 w-96 bg-white/95 backdrop-blur-md rounded-xl shadow-2xl border border-white/20">
                                <div class="p-6">
                                    <div class="flex items-center justify-between mb-4">
                                        <h3 class="text-gray-800 font-bold text-lg">Notifications</h3>
                                        <span class="bg-yellow-500 text-white text-xs px-2 py-1 rounded-full font-medium">9+ New</span>
                                    </div>
                                    <div class="space-y-3">
                                        <div
                                            class="flex items-center space-x-4 p-3 rounded-lg hover:bg-gray-50 transition-colors duration-200 cursor-pointer">
                                            <div class="p-2 bg-blue-100 rounded-lg">
                                                <i class="bi bi-envelope text-blue-600 text-lg"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="text-gray-800 text-sm font-semibold">New Messages</p>
                                                <p class="text-gray-600 text-xs">You have 4 unread messages</p>
                                                <p class="text-gray-400 text-xs mt-1">3 minutes ago</p>
                                            </div>
                                        </div>
                                        <div
                                            class="flex items-center space-x-4 p-3 rounded-lg hover:bg-gray-50 transition-colors duration-200 cursor-pointer">
                                            <div class="p-2 bg-green-100 rounded-lg">
                                                <i class="bi bi-check-circle text-green-600 text-lg"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="text-gray-800 text-sm font-semibold">Task Completed</p>
                                                <p class="text-gray-600 text-xs">Your report has been approved</p>
                                                <p class="text-gray-400 text-xs mt-1">1 hour ago</p>
                                            </div>
                                        </div>
                                        <div
                                            class="flex items-center space-x-4 p-3 rounded-lg hover:bg-gray-50 transition-colors duration-200 cursor-pointer">
                                            <div class="p-2 bg-purple-100 rounded-lg">
                                                <i class="bi bi-calendar text-purple-600 text-lg"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="text-gray-800 text-sm font-semibold">Meeting Reminder</p>
                                                <p class="text-gray-600 text-xs">Team meeting in 30 minutes</p>
                                                <p class="text-gray-400 text-xs mt-1">2 hours ago</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-4 pt-4 border-t border-gray-200">
                                        <button class="w-full text-blue-600 hover:text-blue-700 text-sm font-medium transition-colors duration-200">
                                            Mark All as Read
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- Fullscreen -->
                        <div x-data="{ isFullscreen: false }">
                            <button @click="toggleFullscreen()"
                                class="p-2 rounded-lg text-white hover:bg-white/20 transition-colors duration-200"
                                :title="isFullscreen ? 'Exit Fullscreen' : 'Enter Fullscreen'">
                                <i :class="isFullscreen ? 'bi bi-fullscreen-exit' : 'bi bi-arrows-fullscreen'" class="text-xl"></i>
                            </button>
                        </div>

                        <!-- Settings -->
                        <a href="<?= url('/settings') ?>"
                            class="p-2 rounded-lg text-white hover:bg-white/20 transition-colors duration-200"
                            title="Configuración">
                            <i class="bi bi-gear text-xl"></i>
                        </a>

                        <!-- User Dropdown -->
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open"
                                class="relative flex items-center space-x-2 p-2 rounded-lg text-white hover:bg-white/20 transition-colors duration-200 group">
                                <?php if (!empty($user['avatar'])): ?>
                                    <img src="<?= $this->e($user['avatar']) ?>" alt="<?= $this->e($user['nombre'] ?? 'Usuario') ?>" class="w-8 h-8 rounded-full ring-2 ring-gray-200 object-cover">
                                <?php else: ?>
                                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['nombre'] ?? 'Usuario') ?>&background=3b82f6&color=fff"
                                        alt="<?= $this->e($user['nombre'] ?? 'Usuario') ?>" class="w-8 h-8 rounded-full ring-2 ring-gray-200">
                <?php endif; ?>
                                <span class="hidden md:block text-sm font-medium"><?= $this->e($user['nombre'] ?? 'Usuario') ?></span>
                                <i class="bi bi-chevron-down text-sm group-hover:text-blue-600 transition-colors"></i>
                            </button>
                            <div x-show="open" @click.away="open = false"
                                x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="opacity-0 transform scale-95 translate-y-2"
                                x-transition:enter-end="opacity-100 transform scale-100 translate-y-0"
                                class="absolute right-0 mt-2 w-72 bg-white backdrop-blur-xl rounded-2xl shadow-2xl border border-gray-200 overflow-hidden">
                                
                                <!-- Header con gradiente -->
                                <div class="bg-gradient-to-br from-blue-500 via-purple-600 to-indigo-700 p-4 text-white relative overflow-hidden">
                                    <!-- Decoración de fondo -->
                                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-16 translate-x-16"></div>
                                    <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full translate-y-12 -translate-x-12"></div>
                                    
                                    <!-- Avatar centrado -->
                                    <div class="flex justify-center mb-2 relative z-10">
                                        <?php if (!empty($user['avatar'])): ?>
                                            <img src="<?= $this->e($user['avatar']) ?>" alt="<?= $this->e($user['nombre'] ?? 'Usuario') ?>" 
                                                 class="w-10 h-10 rounded-full ring-2 ring-green-400 object-cover shadow-md hover:ring-green-300 transition-all duration-300">
                                        <?php else: ?>
                                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['nombre'] ?? 'Usuario') ?>&background=ffffff&color=3b82f6&size=40&bold=true"
                                                alt="<?= $this->e($user['nombre'] ?? 'Usuario') ?>" 
                                                class="w-10 h-10 rounded-full ring-2 ring-green-400 shadow-md hover:ring-green-300 transition-all duration-300">
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- Información del usuario -->
                                    <div class="text-center relative z-10">
                                        <h3 class="text-lg font-bold mb-1"><?= $this->e($user['nombre'] ?? 'Usuario') ?></h3>
                                        <p class="text-white/90 text-xs mb-2"><?= $this->e($user['email'] ?? 'usuario@ejemplo.com') ?></p>
                                        
                                        <!-- Role badge -->
                                        <div class="flex justify-center items-center space-x-2 mb-2">
                                            <span class="bg-white/20 text-white text-xs px-2 py-1 rounded-full font-medium">
                                                <?= $this->e($user['role'] ?? 'Administrator') ?>
                                            </span>
                                        </div>
                                        
                                    </div>
                                </div>
                                
                                <!-- Contenido del dropdown -->
                                <div class="p-4">

                                    <!-- Menu Items -->
                                    <div class="space-y-1">
                                        <a href="<?= url('/profile') ?>" class="group flex items-center space-x-3 p-3 rounded-xl hover:bg-blue-50 transition-all duration-200 cursor-pointer">
                                            <div class="p-2 rounded-xl group-hover:scale-110 transition-transform duration-200">
                                                <i class="bi bi-person text-blue-500 text-sm"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="text-gray-800 text-sm font-semibold group-hover:text-blue-600 transition-colors">Mi Perfil</p>
                                                <p class="text-gray-500 text-xs">Configuración de cuenta</p>
                                            </div>
                                            <i class="bi bi-chevron-right text-gray-400 text-xs ml-4 mr-1 group-hover:text-blue-500 group-hover:translate-x-1 transition-all"></i>
                                        </a>
                                        
                                        <a href="<?= url('/settings') ?>" class="group flex items-center space-x-3 p-3 rounded-xl hover:bg-emerald-50 transition-all duration-200 cursor-pointer">
                                            <div class="p-2 rounded-xl group-hover:scale-110 transition-transform duration-200">
                                                <i class="bi bi-gear text-emerald-500 text-sm"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="text-gray-800 text-sm font-semibold group-hover:text-emerald-600 transition-colors">Configuración</p>
                                                <p class="text-gray-500 text-xs">Privacidad y seguridad</p>
                                            </div>
                                            <i class="bi bi-chevron-right text-gray-400 text-xs ml-4 mr-1 group-hover:text-emerald-500 group-hover:translate-x-1 transition-all"></i>
                                        </a>
                                        
                                        <a href="<?= url('/help') ?>" class="group flex items-center space-x-3 p-3 rounded-xl hover:bg-amber-50 transition-all duration-200 cursor-pointer">
                                            <div class="p-2 rounded-xl group-hover:scale-110 transition-transform duration-200">
                                                <i class="bi bi-question-circle text-amber-500 text-sm"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="text-gray-800 text-sm font-semibold group-hover:text-amber-600 transition-colors">Ayuda</p>
                                                <p class="text-gray-500 text-xs">Soporte y documentación</p>
                                            </div>
                                            <i class="bi bi-chevron-right text-gray-400 text-xs ml-4 mr-1 group-hover:text-amber-500 group-hover:translate-x-1 transition-all"></i>
                                        </a>

                                        <!-- Notificaciones -->
                                        <a href="<?= url('/notifications') ?>" class="group flex items-center space-x-3 p-3 rounded-xl hover:bg-purple-50 transition-all duration-200 cursor-pointer">
                                            <div class="p-2 rounded-xl group-hover:scale-110 transition-transform duration-200">
                                                <i class="bi bi-bell text-purple-500 text-sm"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="text-gray-800 text-sm font-semibold group-hover:text-purple-600 transition-colors">Notificaciones</p>
                                                <p class="text-gray-500 text-xs">Mensajes y alertas</p>
                                            </div>
                                            <i class="bi bi-chevron-right text-gray-400 text-xs ml-4 mr-1 group-hover:text-purple-500 group-hover:translate-x-1 transition-all"></i>
                                        </a>

                                        <!-- Dashboard -->
                                        <a href="<?= url('/dashboard') ?>" class="group flex items-center space-x-3 p-3 rounded-xl hover:bg-indigo-50 transition-all duration-200 cursor-pointer">
                                            <div class="p-2 rounded-xl group-hover:scale-110 transition-transform duration-200">
                                                <i class="bi bi-speedometer2 text-indigo-500 text-sm"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="text-gray-800 text-sm font-semibold group-hover:text-indigo-600 transition-colors">Dashboard</p>
                                                <p class="text-gray-500 text-xs">Panel principal</p>
                                            </div>
                                            <i class="bi bi-chevron-right text-gray-400 text-xs ml-4 mr-1 group-hover:text-indigo-500 group-hover:translate-x-1 transition-all"></i>
                                        </a>
                                    </div>
                                    
                                    <!-- Logout -->
                                    <div class="mt-4 pt-4 border-t border-gray-100">
                                        <a href="<?= url('/logout') ?>" class="group flex items-center space-x-3 p-3 rounded-xl hover:bg-red-50 transition-all duration-200 cursor-pointer">
                                            <div class="p-2 rounded-xl group-hover:scale-110 transition-transform duration-200">
                                                <i class="bi bi-box-arrow-right text-red-500 text-sm"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="text-gray-800 text-sm font-semibold group-hover:text-red-600 transition-colors">Cerrar Sesión</p>
                                                <p class="text-gray-500 text-xs">Salir de tu cuenta</p>
                                            </div>
                                            <i class="bi bi-chevron-right text-gray-400 text-xs ml-4 mr-1 group-hover:text-red-500 group-hover:translate-x-1 transition-all"></i>
                                        </a>
                                    </div>
                                    
                                    <!-- Footer con información adicional -->
                                    <div class="mt-4 pt-3 border-t border-gray-100">
                                        <div class="flex items-center justify-between text-xs text-gray-500">
                                            <div class="flex items-center space-x-2">
                                                <i class="bi bi-shield-check text-green-500"></i>
                                                <span>Sesión segura</span>
                                            </div>
                                            <div class="flex items-center space-x-2">
                                                <i class="bi bi-clock"></i>
                                                <span><?= date('H:i') ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Layout Container -->
        <div :style="`margin-left: ${sidebarExpanded ? '16rem' : '4rem'};`" 
             class="content-transition min-h-screen flex flex-col w-full">   
            <!-- Page Content -->
            <main class="flex-1 custom-scrollbar overflow-y-auto pt-6 pb-24 relative z-0 w-full" 
                  style="margin-top: 4rem; margin-bottom: 4rem;">
                <!-- Breadcrumb Section - Dinámico -->
                <div class="bg-white rounded-lg border border-gray-200 px-4 sm:px-6 lg:px-8 py-3 mb-6 mx-4 sm:mx-6 lg:mx-8 shadow-sm hidden" data-aos="fade-up">
                    <div class="flex items-center justify-start">
                        <?= breadcrumb_sidebar() ?>
                    </div>
                </div>

                <!-- Flash Messages -->
                <?php $this->insert('layouts/components/private/flash') ?>

                <!-- Main Content Area -->
                <div class="w-full px-4 sm:px-6 lg:px-8 pb-8">
                    <div class="w-full max-w-full overflow-x-hidden" data-aos="fade-up" data-aos-delay="200">
                    <?= $this->section('main_content') ?>
                </div>
                </div>
            </main>
            
        </div>
    </div>

    <!-- Fixed Footer -->
    <footer class="fixed bottom-0 left-0 right-0 glass-effect px-4 sm:px-6 lg:px-8 py-3 z-[100] transition-all duration-300 ease-in-out"
        :style="`margin-left: ${sidebarExpanded ? '16rem' : '4rem'};`">
        <div class="flex items-center justify-between text-sm">
            <p class="text-white">
                Copyright © <?= date('Y') ?> <a href="#"
                    class="text-blue-200 hover:text-blue-100 transition-colors duration-200">LoginPro.io</a>.
                All rights reserved.
            </p>
            <p class="text-white">
                <strong>Version</strong> 4.0.0
            </p>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        function dashboardApp() {
            return {
                sidebarExpanded: true
            }
        }

        // Fullscreen functionality
        function toggleFullscreen() {
            if (!document.fullscreenElement) {
                // Enter fullscreen
                if (document.documentElement.requestFullscreen) {
                    document.documentElement.requestFullscreen();
                } else if (document.documentElement.webkitRequestFullscreen) {
                    document.documentElement.webkitRequestFullscreen();
                } else if (document.documentElement.msRequestFullscreen) {
                    document.documentElement.msRequestFullscreen();
                }
            } else {
                // Exit fullscreen
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                } else if (document.webkitExitFullscreen) {
                    document.webkitExitFullscreen();
                } else if (document.msExitFullscreen) {
                    document.msExitFullscreen();
                }
            }
        }

        // Listen for fullscreen changes
        document.addEventListener('fullscreenchange', updateFullscreenState);
        document.addEventListener('webkitfullscreenchange', updateFullscreenState);
        document.addEventListener('msfullscreenchange', updateFullscreenState);

        function updateFullscreenState() {
            const isFullscreen = !!(document.fullscreenElement || 
                                  document.webkitFullscreenElement || 
                                  document.msFullscreenElement);
            
            // Update all fullscreen buttons
            document.querySelectorAll('[x-data*="isFullscreen"]').forEach(button => {
                const component = Alpine.$data(button);
                if (component) {
                    component.isFullscreen = isFullscreen;
                }
            });
        }

        // Settings functionality
        function initializeSettings() {
            // Load saved settings
            loadSettings();
            
            // Theme change handlers
            document.querySelectorAll('input[name="theme"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    applyTheme(this.value);
                    saveSettings();
                });
            });

            // Color scheme handlers
            document.querySelectorAll('.color-scheme-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const colorScheme = this.dataset.scheme;
                    applyColorScheme(colorScheme);
                    saveSettings();
                });
            });

            // Language change handlers (radio buttons)
            document.querySelectorAll('input[name="language"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    changeLanguage(this.value);
                    saveSettings();
                });
            });

            // Toggle switches
            document.querySelectorAll('.toggle-switch').forEach(toggle => {
                toggle.addEventListener('change', function() {
                    saveSettings();
                });
            });

            // Save settings button
            const saveBtn = document.querySelector('[data-action="save-settings"]');
            if (saveBtn) {
                saveBtn.addEventListener('click', saveSettings);
            }

            // Reset settings button
            const resetBtn = document.querySelector('[data-action="reset-settings"]');
            if (resetBtn) {
                resetBtn.addEventListener('click', resetSettings);
            }
        }

        function applyTheme(theme) {
            const body = document.body;
            body.classList.remove('theme-light', 'theme-dark');
            
            if (theme === 'light') {
                body.classList.add('theme-light');
            } else if (theme === 'dark') {
                body.classList.add('theme-dark');
            } else {
                // Auto theme based on system preference
                if (window.matchMedia('(prefers-color-scheme: light)').matches) {
                    body.classList.add('theme-light');
                } else {
                    body.classList.add('theme-dark');
                }
            }
        }

        function applyColorScheme(scheme) {
            const root = document.documentElement;
            root.setAttribute('data-color-scheme', scheme);
        }

        function changeLanguage(lang) {
            // This would typically make an API call to change language
            console.log('Language changed to:', lang);
            // You can implement actual language switching logic here
        }

        function saveSettings() {
            const settings = {
                theme: document.querySelector('input[name="theme"]:checked')?.value || 'dark',
                language: document.querySelector('input[name="language"]:checked')?.value || 'es',
                colorScheme: document.documentElement.getAttribute('data-color-scheme') || 'blue-purple',
                dateFormat: window.dateFormatChoice?.getValue().value || 'DD/MM/YYYY',
                timeFormat: window.timeFormatChoice?.getValue().value || '12h',
                compactMode: document.querySelector('.toggle-switch[data-setting="compact"]')?.checked || false,
                fixedSidebar: document.querySelector('.toggle-switch[data-setting="sidebar"]')?.checked || true,
                showBreadcrumbs: document.querySelector('.toggle-switch[data-setting="breadcrumbs"]')?.checked || true,
                emailNotifications: document.querySelector('.toggle-switch[data-setting="email"]')?.checked || true,
                pushNotifications: document.querySelector('.toggle-switch[data-setting="push"]')?.checked || false,
                soundAlerts: document.querySelector('.toggle-switch[data-setting="sound"]')?.checked || true,
                desktopNotifications: document.querySelector('.toggle-switch[data-setting="desktop"]')?.checked || false
            };
            
            localStorage.setItem('dashboardSettings', JSON.stringify(settings));
            console.log('Settings saved:', settings);
        }

        function loadSettings() {
            const saved = localStorage.getItem('dashboardSettings');
            if (saved) {
                const settings = JSON.parse(saved);
                
                // Apply theme
                if (settings.theme) {
                    document.querySelector(`input[name="theme"][value="${settings.theme}"]`).checked = true;
                    applyTheme(settings.theme);
                }
                
                // Apply language
                if (settings.language) {
                    const languageRadio = document.querySelector(`input[name="language"][value="${settings.language}"]`);
                    if (languageRadio) {
                        languageRadio.checked = true;
                    }
                }
                
                // Apply color scheme
                if (settings.colorScheme) {
                    applyColorScheme(settings.colorScheme);
                }
                
                // Apply date and time formats
                if (settings.dateFormat && window.dateFormatChoice) {
                    window.dateFormatChoice.setChoiceByValue(settings.dateFormat);
                }
                if (settings.timeFormat && window.timeFormatChoice) {
                    window.timeFormatChoice.setChoiceByValue(settings.timeFormat);
                }
                
                // Apply other settings
                Object.keys(settings).forEach(key => {
                    const element = document.querySelector(`[data-setting="${key}"]`);
                    if (element && typeof settings[key] === 'boolean') {
                        element.checked = settings[key];
                    }
                });
            }
        }

        function resetSettings() {
            localStorage.removeItem('dashboardSettings');
            location.reload(); // Reload to apply defaults
        }

        // AOS se inicializa automáticamente desde app.js
    </script>
    <!-- Scripts de la plantilla personalizados -->
    <?= $this->section('scripts') ?>
    
    <!-- Welcome Alert Script -->
    <script>
    // Script para mostrar SweetAlert de bienvenida después del registro
    (function() {
        // Verificar si viene de registro exitoso
        const urlParams = new URLSearchParams(window.location.search);
        const fromRegister = urlParams.get('from') === 'register';
        
        if (fromRegister) {
            // Verificar si ya se mostró el alert para evitar duplicados
            if (window.welcomeAlertShown) {
                return;
            }
            
            // Función para mostrar el alert
            function showWelcomeAlert() {
                if (typeof Swal !== 'undefined') {
                    window.welcomeAlertShown = true; // Marcar como mostrado
                    
                    Swal.fire({
                        title: '¡Bienvenido!',
                        text: 'Tu cuenta ha sido creada exitosamente. ¡Ya puedes comenzar a usar la plataforma!',
                        icon: 'success',
                        confirmButtonText: '¡Empezar!',
                        confirmButtonColor: '#10b981',
                        allowOutsideClick: false,
                        allowEscapeKey: false
                    }).then(function(result) {
                        if (result.isConfirmed) {
                            window.history.replaceState({}, document.title, window.location.pathname);
                        }
                    });
                } else {
                    // Fallback
                    alert('¡Bienvenido! Tu cuenta ha sido creada exitosamente.');
                }
            }
            
            // Mostrar inmediatamente
            showWelcomeAlert();
        }
    })();
    </script>
    
    <!-- Date Helper JavaScript -->
    <script src="<?= $this->asset('js/date-helper.js') ?>"></script>
    
    <!-- Main JavaScript -->
    <script type="module" src="<?= $this->asset('js/app.js') ?>"></script>
    
    <!-- TinyMCE Editor -->
    <link rel="stylesheet" href="<?= $this->asset('css/tinymce.css') ?>">
    <script src="<?= $this->asset('js/tinymce/tinymce.min.js') ?>"></script>
    <script src="<?= $this->asset('js/tinymce-init.js') ?>"></script>
    
    <!-- SweetAlert2 ya cargado en el head -->
    <script>
        // Configurar funciones globales de SweetAlert2
        if (typeof Swal !== 'undefined') {
            // Configuración predeterminada
            Swal.default = {
                confirmButtonColor: '#3b82f6',
                cancelButtonColor: '#6c757d',
                buttonsStyling: true,
                customClass: {
                    confirmButton: 'btn',
                    cancelButton: 'btn btn-secondary'
                },
                reverseButtons: true
            };
            
            // Hacer Swal disponible globalmente
            window.Swal = Swal;
            
            // Función para mostrar alerta de bienvenida
            window.showWelcomeAlert = function() {
                if (window.welcomeAlertShown) {
                    return;
                }
                
                window.welcomeAlertShown = true;
                
                Swal.fire({
                    title: '¡Bienvenido!',
                    text: 'Tu cuenta ha sido creada exitosamente. ¡Ya puedes comenzar a usar la plataforma!',
                    icon: 'success',
                    confirmButtonText: '¡Empezar!',
                    confirmButtonColor: '#10b981',
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }).then(function(result) {
                    if (result.isConfirmed) {
                        window.history.replaceState({}, document.title, window.location.pathname);
                    }
                });
            };
            
            // Función para mostrar alerta de error
            window.showErrorAlert = function(title, text) {
                Swal.fire({
                    title: title || 'Error',
                    text: text || 'Ha ocurrido un error inesperado.',
                    icon: 'error',
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#ef4444'
                });
            };
            
            // Función para mostrar alerta de éxito
            window.showSuccessAlert = function(title, text) {
                Swal.fire({
                    title: title || 'Éxito',
                    text: text || 'Operación completada exitosamente.',
                    icon: 'success',
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#10b981'
                });
            };
            
            // Función para mostrar confirmación
            window.showConfirmAlert = function(title, text, confirmCallback, cancelCallback) {
                Swal.fire({
                    title: title || 'Confirmar',
                    text: text || '¿Estás seguro de que quieres continuar?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, continuar',
                    cancelButtonText: 'Cancelar',
                    confirmButtonColor: '#3b82f6',
                    cancelButtonColor: '#6c757d'
                }).then(function(result) {
                    if (result.isConfirmed && confirmCallback) {
                        confirmCallback();
                    } else if (result.isDismissed && cancelCallback) {
                        cancelCallback();
                    }
                });
            };
            
            // Auto-mostrar alerta de bienvenida si viene del registro
            document.addEventListener('DOMContentLoaded', function() {
                if (new URLSearchParams(window.location.search).get('from') === 'register') {
                    setTimeout(function() {
                        window.showWelcomeAlert();
                    }, 500);
                }
            });
        }
    </script>   
</body>
</html>