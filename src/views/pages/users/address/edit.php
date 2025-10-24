<?php $this->layout('layouts/main', [
    'title' => 'Editar Dirección de Usuario',
    'headerTitle' => 'Editar Dirección de Usuario',
    'headerDescription' => 'Modifica la información de una dirección existente'
]); ?>

<?php $this->start('main_content'); ?>

<!-- Header con Breadcrumb -->
<div class="mb-8 relative overflow-hidden">
    <div class="bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 rounded-2xl shadow-2xl p-8">
        <!-- Patrón decorativo de fondo -->
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="address-edit-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                        <circle cx="20" cy="20" r="2" fill="white"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#address-edit-pattern)"/>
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
                        <i class="bi bi-pencil-square text-4xl text-white"></i>
                    </div>
                    
                    <!-- Título y descripción -->
                    <div class="flex-1">
                        <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight mb-2">
                            Editar Dirección de Usuario
                        </h1>
                        <p class="text-blue-100 text-base md:text-lg">
                            Modifica la información de una dirección existente
                        </p>
                    </div>
                </div>
                
                <!-- Botón de volver -->
                <div class="flex flex-row gap-3 md:self-start">
                    <a href="<?= url('/users/address') ?>" 
                       class="inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-gray-50 text-blue-600 rounded-xl font-semibold transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105 transform">
                        <i class="bi bi-arrow-left mr-2 text-lg"></i>
                        Volver a Direcciones
                    </a>
                </div>
            </div>
            
            <!-- Segunda fila: Breadcrumb Manual -->
            <div class="flex items-center text-sm text-blue-200">
                <?= breadcrumb_manual([
                    ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                    ['text' => 'Usuarios', 'url' => '/users'],
                    ['text' => 'Direcciones', 'url' => '/users/address'],
                    ['text' => 'Editar', 'url' => null]
                ]) ?>
            </div>
        </div>
    </div>
</div>

<!-- Mensaje Informativo -->
<div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 mb-8 shadow-xl" data-aos="fade-down" data-aos-duration="800">
    <div class="flex items-start">
        <div class="flex-shrink-0">
            <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center text-white">
                <i class="bi bi-pencil-square text-lg"></i>
            </div>
        </div>
        <div class="ml-4">
            <h3 class="text-lg font-semibold text-white mb-2">Editar Dirección</h3>
            <p class="text-white/70 mb-4">Modifica la información de la dirección seleccionada. Los cambios se aplicarán inmediatamente.</p>
            <div class="flex flex-wrap gap-2">
                <span class="px-3 py-1 bg-blue-500/20 text-blue-300 rounded-full text-sm">
                    <i class="bi bi-geo-alt-fill mr-1"></i>Ubicación
                </span>
                <span class="px-3 py-1 bg-green-500/20 text-green-300 rounded-full text-sm">
                    <i class="bi bi-person-fill mr-1"></i>Usuario
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Formulario de Edición -->
<div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
    <form method="POST" action="<?= url('/users/address/' . ($address['id'] ?? 1)) ?>" class="space-y-6">
        <input type="hidden" name="_method" value="PUT">
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Información Básica -->
            <div class="space-y-6">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i class="bi bi-info-circle text-blue-400 mr-2"></i>
                    Información Básica
                </h3>

                <!-- Usuario -->
                <div>
                    <label for="user_id" class="block text-sm font-medium text-white/80 mb-2">
                        Usuario <span class="text-red-400">*</span>
                    </label>
                    <div x-data="firenzeiSelect({
                        placeholder: 'Selecciona un usuario',
                        searchable: true,
                        clearable: false,
                        selectedValue: '<?= $address['user_id'] ?? '1' ?>',
                        options: [
                            { value: '1', label: 'Juan Pérez', description: 'juan.perez@ejemplo.com' },
                            { value: '2', label: 'María García', description: 'maria.garcia@ejemplo.com' },
                            { value: '3', label: 'Carlos López', description: 'carlos.lopez@ejemplo.com' }
                        ]
                    })" class="relative">
                        <button type="button" @click="toggleDropdown" 
                                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all duration-300 text-left flex items-center justify-between">
                            <span x-text="selectedOption ? selectedOption.label : placeholder"></span>
                            <i class="bi bi-chevron-down transition-transform duration-200" :class="isOpen ? 'rotate-180' : ''"></i>
                        </button>
                        <input type="hidden" name="user_id" x-model="selectedOption?.value">
                    </div>
                </div>

                <!-- Tipo de Dirección -->
                <div>
                    <label for="type" class="block text-sm font-medium text-white/80 mb-2">
                        Tipo de Dirección <span class="text-red-400">*</span>
                    </label>
                    <div x-data="firenzeiSelect({
                        placeholder: 'Selecciona el tipo de dirección',
                        searchable: false,
                        clearable: false,
                        selectedValue: '<?= $address['type'] ?? 'home' ?>',
                        options: [
                            { value: 'home', label: 'Casa', description: 'Dirección residencial' },
                            { value: 'work', label: 'Trabajo', description: 'Dirección laboral' },
                            { value: 'billing', label: 'Facturación', description: 'Dirección de facturación' },
                            { value: 'shipping', label: 'Envío', description: 'Dirección de envío' }
                        ]
                    })" class="relative">
                        <button type="button" @click="toggleDropdown" 
                                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all duration-300 text-left flex items-center justify-between">
                            <span x-text="selectedOption ? selectedOption.label : placeholder"></span>
                            <i class="bi bi-chevron-down transition-transform duration-200" :class="isOpen ? 'rotate-180' : ''"></i>
                        </button>
                        <input type="hidden" name="type" x-model="selectedOption?.value">
                    </div>
                </div>

                <!-- Dirección -->
                <div>
                    <label for="address" class="block text-sm font-medium text-white/80 mb-2">
                        Dirección <span class="text-red-400">*</span>
                    </label>
                    <input type="text" 
                           id="address" 
                           name="address" 
                           value="<?= $address['address'] ?? 'Calle Mayor 123, 2º B' ?>"
                           required
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                           placeholder="Calle, número, piso, puerta...">
                </div>

                <!-- Ciudad -->
                <div>
                    <label for="city" class="block text-sm font-medium text-white/80 mb-2">
                        Ciudad <span class="text-red-400">*</span>
                    </label>
                    <input type="text" 
                           id="city" 
                           name="city" 
                           value="<?= $address['city'] ?? 'Madrid' ?>"
                           required
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                           placeholder="Madrid, Barcelona, Valencia...">
                </div>
            </div>

            <!-- Información Adicional -->
            <div class="space-y-6">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i class="bi bi-gear-fill text-green-400 mr-2"></i>
                    Información Adicional
                </h3>

                <!-- Código Postal -->
                <div>
                    <label for="postal_code" class="block text-sm font-medium text-white/80 mb-2">
                        Código Postal
                    </label>
                    <input type="text" 
                           id="postal_code" 
                           name="postal_code" 
                           value="<?= $address['postal_code'] ?? '28001' ?>"
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                           placeholder="28001, 08001, 46001...">
                </div>

                <!-- Provincia/Estado -->
                <div>
                    <label for="state" class="block text-sm font-medium text-white/80 mb-2">
                        Provincia/Estado
                    </label>
                    <input type="text" 
                           id="state" 
                           name="state" 
                           value="<?= $address['state'] ?? 'Madrid' ?>"
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                           placeholder="Madrid, Barcelona, Valencia...">
                </div>

                <!-- País -->
                <div>
                    <label for="country" class="block text-sm font-medium text-white/80 mb-2">
                        País
                    </label>
                    <div x-data="firenzeiSelect({
                        placeholder: 'Selecciona el país',
                        searchable: true,
                        clearable: false,
                        selectedValue: '<?= $address['country'] ?? 'ES' ?>',
                        options: [
                            { value: 'ES', label: 'España', description: 'España' },
                            { value: 'FR', label: 'Francia', description: 'Francia' },
                            { value: 'PT', label: 'Portugal', description: 'Portugal' },
                            { value: 'IT', label: 'Italia', description: 'Italia' }
                        ]
                    })" class="relative">
                        <button type="button" @click="toggleDropdown" 
                                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all duration-300 text-left flex items-center justify-between">
                            <span x-text="selectedOption ? selectedOption.label : placeholder"></span>
                            <i class="bi bi-chevron-down transition-transform duration-200" :class="isOpen ? 'rotate-180' : ''"></i>
                        </button>
                        <input type="hidden" name="country" x-model="selectedOption?.value">
                    </div>
                </div>

                <!-- Coordenadas -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="latitude" class="block text-sm font-medium text-white/80 mb-2">
                            Latitud
                        </label>
                        <input type="number" 
                               id="latitude" 
                               name="latitude" 
                               value="<?= $address['latitude'] ?? '40.4168' ?>"
                               step="any"
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                               placeholder="40.4168">
                    </div>
                    <div>
                        <label for="longitude" class="block text-sm font-medium text-white/80 mb-2">
                            Longitud
                        </label>
                        <input type="number" 
                               id="longitude" 
                               name="longitude" 
                               value="<?= $address['longitude'] ?? '-3.7038' ?>"
                               step="any"
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                               placeholder="-3.7038">
                    </div>
                </div>
            </div>
        </div>

        <!-- Configuración Adicional -->
        <div class="pt-6 border-t border-white/10">
            <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                <i class="bi bi-sliders text-orange-400 mr-2"></i>
                Configuración Adicional
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Notas -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-white/80 mb-2">
                        Notas Adicionales
                    </label>
                    <textarea id="notes" 
                              name="notes" 
                              rows="3"
                              class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                              placeholder="Información adicional sobre la dirección..."><?= $address['notes'] ?? '' ?></textarea>
                </div>

                <!-- Opciones -->
                <div>
                    <label class="block text-sm font-medium text-white/80 mb-3">
                        Opciones
                    </label>
                    <div class="space-y-3">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_primary" value="1" <?= ($address['is_primary'] ?? false) ? 'checked' : '' ?>
                                   class="rounded border-white/20 bg-white/10 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-white/80">Marcar como dirección principal</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" <?= ($address['is_active'] ?? true) ? 'checked' : '' ?>
                                   class="rounded border-white/20 bg-white/10 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-white/80">Dirección activa</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="allow_delivery" value="1" <?= ($address['allow_delivery'] ?? false) ? 'checked' : '' ?>
                                   class="rounded border-white/20 bg-white/10 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-white/80">Permitir entregas en esta dirección</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-white/10">
            <button type="submit" 
                    class="flex-1 sm:flex-none px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 flex items-center justify-center">
                <i class="bi bi-check-lg mr-2"></i>
                Guardar Cambios
            </button>
            <a href="<?= url('/users/address/' . ($address['id'] ?? 1)) ?>" 
               class="flex-1 sm:flex-none px-6 py-3 bg-white/10 hover:bg-white/20 text-white rounded-lg transition-colors duration-200 flex items-center justify-center">
                <i class="bi bi-eye mr-2"></i>
                Ver Dirección
            </a>
            <a href="<?= url('/users/address') ?>" 
               class="flex-1 sm:flex-none px-6 py-3 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition-colors duration-200 flex items-center justify-center">
                <i class="bi bi-arrow-left mr-2"></i>
                Cancelar
            </a>
        </div>
    </form>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<!-- Scripts -->
<script src="<?= $this->asset('js/firenzeiSelect.js') ?>"></script>
<?php $this->stop(); ?>
