<?php $this->layout('layouts/main', [
    'title' => 'Certificados de Usuarios',
    'headerTitle' => 'Certificados de Usuarios',
    'headerDescription' => 'Gestiona los certificados digitales de los usuarios'
]); ?>

<?php $this->start('main_content'); ?>

<!-- Header Optimizado con Breadcrumb -->
<div class="mb-8 relative overflow-hidden">
    <div class="bg-gradient-to-br from-green-600 via-emerald-600 to-teal-700 rounded-2xl shadow-2xl p-8">
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="cert-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                        <circle cx="20" cy="20" r="2" fill="white"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#cert-pattern)"/>
            </svg>
        </div>
        
        <div class="relative z-10">
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6 mb-6">
                <div class="flex items-start space-x-4 flex-1">
                    <div class="hidden md:block p-4 bg-white/10 backdrop-blur-sm rounded-2xl">
                        <i class="bi bi-shield-check text-4xl text-white"></i>
                    </div>
                    
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">
                                Certificados Digitales
                            </h1>
                            <span class="hidden md:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm">
                                <i class="bi bi-database mr-1"></i>
                                <?= count($certificates ?? []) ?> certificados
                            </span>
                        </div>
                        <p class="text-green-100 text-base md:text-lg">
                            Gestiona certificados SSL, clientes y de código
                        </p>
                    </div>
                </div>
                
                <div class="flex flex-row gap-3 md:self-start">
                    <button onclick="exportCertificates()" 
                            class="inline-flex items-center justify-center px-5 py-3 bg-white/10 hover:bg-white/20 text-white rounded-xl font-medium transition-all duration-200 backdrop-blur-sm border border-white/20 hover:border-white/30 hover:scale-105 transform">
                        <i class="bi bi-download mr-2"></i>
                        <span class="hidden sm:inline">Exportar</span>
                    </button>
                    
                    <a href="<?= url('/users/certificates/create') ?>" 
                       class="inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-gray-50 text-green-600 rounded-xl font-semibold transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105 transform">
                        <i class="bi bi-plus-circle-fill mr-2 text-lg"></i>
                        Nuevo
                    </a>
                </div>
            </div>
            
            <div class="flex items-center text-sm text-green-200">
                <?= breadcrumb_manual([
                    ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                    ['text' => 'Usuarios', 'url' => '/users'],
                    ['text' => 'Certificados', 'url' => null]
                ]) ?>
            </div>
        </div>
    </div>
</div>

<!-- Certificate Statistics Section - Diseño Creativo -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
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
                            <p class="text-sm font-semibold text-green-800">Total Certificados</p>
                            <p class="text-3xl font-bold text-green-900"><?= count($certificates ?? []) ?></p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 mt-3">
                        <div class="w-2 h-2 bg-green-600 rounded-full animate-pulse"></div>
                        <span class="text-xs text-green-800 font-medium">Todos los certificados</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="relative overflow-hidden bg-gradient-to-br from-blue-50 via-blue-100 to-indigo-100 rounded-2xl shadow-sm border border-blue-200/50 backdrop-blur-sm">
        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-400/20 to-indigo-400/20 rounded-full -translate-y-16 translate-x-16"></div>
        <div class="relative p-6">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-2">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-sm">
                            <i class="bi bi-check-circle-fill text-white text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-blue-800">Válidos</p>
                            <p class="text-3xl font-bold text-blue-900">
                                <?= count(array_filter($certificates ?? [], fn($c) => $c['status'] === 'valid' ?? false)) ?>
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 mt-3">
                        <div class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></div>
                        <span class="text-xs text-blue-800 font-medium">Certificados válidos</span>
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
                            <i class="bi bi-exclamation-triangle-fill text-white text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-orange-800">Por Vencer</p>
                            <p class="text-3xl font-bold text-orange-900">0</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 mt-3">
                        <div class="w-2 h-2 bg-orange-600 rounded-full animate-pulse"></div>
                        <span class="text-xs text-orange-800 font-medium">Próximos a vencer</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="relative overflow-hidden bg-gradient-to-br from-red-50 via-rose-100 to-pink-100 rounded-2xl shadow-sm border border-red-200/50 backdrop-blur-sm">
        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-red-400/20 to-rose-400/20 rounded-full -translate-y-16 translate-x-16"></div>
        <div class="relative p-6">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-2">
                        <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-rose-600 rounded-xl flex items-center justify-center shadow-sm">
                            <i class="bi bi-x-circle-fill text-white text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-red-800">Expirados</p>
                            <p class="text-3xl font-bold text-red-900">0</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 mt-3">
                        <div class="w-2 h-2 bg-red-600 rounded-full animate-pulse"></div>
                        <span class="text-xs text-red-800 font-medium">Certificados expirados</span>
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
            <label class="block text-sm font-medium text-white/80 mb-2">Buscar certificados</label>
            <div class="relative">
                <input type="text" 
                       x-data="searchBox({
                           maxLength: 50,
                           debounceDelay: 300,
                           maxSuggestions: 8,
                           maxRecentSearches: 5,
                           localStorageKey: 'userCertificatesSearchHistory',
                           quickFilters: [
                               { id: 1, label: 'SSL', value: 'ssl', icon: 'bi bi-shield-fill' },
                               { id: 2, label: 'Cliente', value: 'client', icon: 'bi bi-person-badge' },
                               { id: 3, label: 'Servidor', value: 'server', icon: 'bi bi-server' }
                           ]
                       })"
                       x-model="searchTerm"
                       @input="handleSearch"
                       @focus="showSuggestions = true"
                       @blur="hideSuggestions"
                       @keydown.arrow-down="navigateSuggestions('down')"
                       @keydown.arrow-up="navigateSuggestions('up')"
                       @keydown.enter="selectSuggestion"
                       placeholder="Buscar por nombre, CA, tipo o usuario..."
                       class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300">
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
                    { value: 'expired', label: 'Expirado' },
                    { value: 'revoked', label: 'Revocado' },
                    { value: 'pending', label: 'Pendiente' }
                ]
            })" class="relative">
                <button @click="toggleDropdown" 
                        class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-green-500 transition-all duration-300 text-left flex items-center justify-between">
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
                    { value: 'ssl', label: 'SSL' },
                    { value: 'client', label: 'Cliente' },
                    { value: 'server', label: 'Servidor' },
                    { value: 'code_signing', label: 'Firma de Código' }
                ]
            })" class="relative">
                <button @click="toggleDropdown" 
                        class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-green-500 transition-all duration-300 text-left flex items-center justify-between">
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
    stats_card('Total Certificados', '45', 'bi-shield-check', '+5', 'positive', 'green', 'Este mes');
    stats_card('Certificados Activos', '38', 'bi-check-circle-fill', '+3', 'positive', 'blue', 'Válidos');
    stats_card('Próximos a Vencer', '7', 'bi-exclamation-triangle-fill', '-2', 'negative', 'yellow', 'En 30 días');
    stats_card('Certificados Revocados', '2', 'bi-x-circle-fill', '0', 'neutral', 'red', 'Este mes');
    ?>
</div>

<!-- Tabla de Certificados -->
<div class="bg-white/10 backdrop-blur-sm rounded-2xl shadow-xl overflow-hidden" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
    <!-- Header de la tabla -->
    <div class="px-6 py-4 border-b border-white/10">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-lg font-semibold text-white">Lista de Certificados</h3>
                <p class="text-white/70 text-sm">Gestiona todos los certificados digitales del sistema</p>
            </div>
            <div class="mt-4 sm:mt-0">
                <a href="<?= url('/users/certificates/create') ?>" 
                   class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-200">
                    <i class="bi bi-plus-lg mr-2"></i>
                    Nuevo Certificado
                </a>
            </div>
        </div>
    </div>

    <!-- Contenido de la tabla -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-white/5">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white/70 uppercase tracking-wider">Certificado</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white/70 uppercase tracking-wider">Tipo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white/70 uppercase tracking-wider">CA</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white/70 uppercase tracking-wider">Estado</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white/70 uppercase tracking-wider">Expira</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-white/70 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                <!-- Certificado SSL -->
                <tr class="hover:bg-white/5 transition-colors duration-200">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                <i class="bi bi-shield-fill text-green-600"></i>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-white">Certificado SSL Principal</div>
                                <div class="text-sm text-white/70">sistema.ejemplo.com</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full">SSL</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                        <div class="flex items-center">
                            <span class="text-white/70">Let's Encrypt</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full">Activo</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white/70">
                        <div class="flex items-center">
                            <i class="bi bi-calendar-event mr-1 text-green-400"></i>
                            <span>15 días</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex items-center justify-end space-x-2">
                            <button class="text-blue-400 hover:text-blue-300 transition-colors duration-200" title="Validar">
                                <i class="bi bi-check-circle"></i>
                            </button>
                            <a href="<?= url('/users/certificates/1') ?>" 
                               class="text-blue-400 hover:text-blue-300 transition-colors duration-200" title="Ver detalles">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="<?= url('/users/certificates/1/edit') ?>" 
                               class="text-yellow-400 hover:text-yellow-300 transition-colors duration-200" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button class="text-red-400 hover:text-red-300 transition-colors duration-200" title="Revocar">
                                <i class="bi bi-x-circle"></i>
                            </button>
                        </div>
                    </td>
                </tr>

                <!-- Certificado Cliente -->
                <tr class="hover:bg-white/5 transition-colors duration-200">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                <i class="bi bi-person-badge-fill text-blue-600"></i>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-white">Certificado Cliente - Juan Pérez</div>
                                <div class="text-sm text-white/70">juan.perez@ejemplo.com</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded-full">Cliente</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                        <div class="flex items-center">
                            <span class="text-white/70">CA Interna</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full">Activo</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white/70">
                        <div class="flex items-center">
                            <i class="bi bi-calendar-event mr-1 text-green-400"></i>
                            <span>45 días</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex items-center justify-end space-x-2">
                            <button class="text-blue-400 hover:text-blue-300 transition-colors duration-200" title="Validar">
                                <i class="bi bi-check-circle"></i>
                            </button>
                            <a href="<?= url('/users/certificates/2') ?>" 
                               class="text-blue-400 hover:text-blue-300 transition-colors duration-200" title="Ver detalles">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="<?= url('/users/certificates/2/edit') ?>" 
                               class="text-yellow-400 hover:text-yellow-300 transition-colors duration-200" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button class="text-red-400 hover:text-red-300 transition-colors duration-200" title="Revocar">
                                <i class="bi bi-x-circle"></i>
                            </button>
                        </div>
                    </td>
                </tr>

                <!-- Certificado Expirado -->
                <tr class="hover:bg-white/5 transition-colors duration-200">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                                <i class="bi bi-exclamation-triangle-fill text-red-600"></i>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-white">Certificado de Firma</div>
                                <div class="text-sm text-white/70">firma.ejemplo.com</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold bg-purple-100 text-purple-800 rounded-full">Firma</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                        <div class="flex items-center">
                            <span class="text-white/70">DigiCert</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold bg-red-100 text-red-800 rounded-full">Expirado</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white/70">
                        <div class="flex items-center">
                            <i class="bi bi-calendar-x mr-1 text-red-400"></i>
                            <span>Hace 5 días</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex items-center justify-end space-x-2">
                            <button class="text-yellow-400 hover:text-yellow-300 transition-colors duration-200" title="Renovar">
                                <i class="bi bi-arrow-clockwise"></i>
                            </button>
                            <a href="<?= url('/users/certificates/3') ?>" 
                               class="text-blue-400 hover:text-blue-300 transition-colors duration-200" title="Ver detalles">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="<?= url('/users/certificates/3/edit') ?>" 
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
                Mostrando 1-3 de 3 certificados
            </div>
            <div class="flex items-center space-x-2">
                <button class="px-3 py-1 text-sm text-white/70 hover:text-white transition-colors duration-200 disabled:opacity-50" disabled>
                    <i class="bi bi-chevron-left"></i>
                </button>
                <span class="px-3 py-1 text-sm bg-green-600 text-white rounded">1</span>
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
    function exportCertificates(format = 'excel') {
        console.log(`📊 Exportando certificados en formato ${format}...`);
        window.location.href = `/users/certificates/export?format=${format}`;
    }
</script>

<?php $this->stop(); ?>
