<?php
/**
 * Configuración del Sistema
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Configuración del Sistema',
    'active' => 'settings'
]); ?>

<?php $this->start('main_content'); ?>
<div class="">
<div class="space-y-8">
    <!-- Navegación de configuración -->
    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl">
        <div class="flex flex-wrap gap-4">
            <a href="#general" class="px-4 py-2 bg-blue-500/20 text-blue-300 rounded-lg hover:bg-blue-500/30 transition-colors duration-200">
                <i class="bi bi-gear mr-2"></i>General
            </a>
            <a href="#email" class="px-4 py-2 bg-white/10 text-white/70 rounded-lg hover:bg-white/20 transition-colors duration-200">
                <i class="bi bi-envelope mr-2"></i>Email
            </a>
            <a href="#security" class="px-4 py-2 bg-white/10 text-white/70 rounded-lg hover:bg-white/20 transition-colors duration-200">
                <i class="bi bi-shield-lock mr-2"></i>Seguridad
            </a>
            <a href="#themes" class="px-4 py-2 bg-white/10 text-white/70 rounded-lg hover:bg-white/20 transition-colors duration-200">
                <i class="bi bi-palette mr-2"></i>Temas
            </a>
            <a href="#integrations" class="px-4 py-2 bg-white/10 text-white/70 rounded-lg hover:bg-white/20 transition-colors duration-200">
                <i class="bi bi-plug mr-2"></i>Integraciones
            </a>
            <a href="#backup" class="px-4 py-2 bg-white/10 text-white/70 rounded-lg hover:bg-white/20 transition-colors duration-200">
                <i class="bi bi-cloud-arrow-down mr-2"></i>Backup
            </a>
        </div>
    </div>

    <!-- Configuración General -->
    <div id="general" class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl">
        <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
            <i class="bi bi-gear text-blue-400 mr-3"></i>
            Configuración General
        </h2>
        
        <!-- Acciones Rápidas -->
        <div class="mb-6 p-6 bg-gradient-to-r from-blue-500/10 to-indigo-500/10 backdrop-blur-sm rounded-2xl border border-blue-200/30 dark:border-blue-500/30 shadow-lg">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4 flex items-center">
                <div class="bg-yellow-100 dark:bg-yellow-900/30 p-2 rounded-xl mr-3">
                    <i class="bi bi-lightning-charge text-yellow-600 dark:text-yellow-400"></i>
                </div>
                Acciones Rápidas
            </h3>
            <div class="flex flex-wrap gap-3">
                <button @click="resetSystemSettings" 
                        class="group flex items-center px-4 py-3 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-red-50 dark:hover:bg-red-900/20 hover:border-red-300 dark:hover:border-red-500 transition-all duration-200 shadow-sm hover:shadow-md">
                    <div class="bg-red-100 dark:bg-red-900/30 p-2 rounded-lg mr-3 group-hover:scale-110 transition-transform duration-200">
                        <i class="bi bi-arrow-clockwise text-red-600 dark:text-red-400"></i>
                    </div>
                    <div class="text-left">
                        <div class="font-medium text-gray-900 dark:text-white group-hover:text-red-700 dark:group-hover:text-red-300">Resetear</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Restaurar configuración</div>
                    </div>
                </button>
                
                <button @click="exportSystemSettings" 
                        class="group flex items-center px-4 py-3 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-green-50 dark:hover:bg-green-900/20 hover:border-green-300 dark:hover:border-green-500 transition-all duration-200 shadow-sm hover:shadow-md">
                    <div class="bg-green-100 dark:bg-green-900/30 p-2 rounded-lg mr-3 group-hover:scale-110 transition-transform duration-200">
                        <i class="bi bi-download text-green-600 dark:text-green-400"></i>
                    </div>
                    <div class="text-left">
                        <div class="font-medium text-gray-900 dark:text-white group-hover:text-green-700 dark:group-hover:text-green-300">Exportar</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Descargar configuración</div>
                    </div>
                </button>
                
                <button @click="triggerSystemImport" 
                        class="group flex items-center px-4 py-3 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:border-blue-300 dark:hover:border-blue-500 transition-all duration-200 shadow-sm hover:shadow-md">
                    <div class="bg-blue-100 dark:bg-blue-900/30 p-2 rounded-lg mr-3 group-hover:scale-110 transition-transform duration-200">
                        <i class="bi bi-upload text-blue-600 dark:text-blue-400"></i>
                    </div>
                    <div class="text-left">
                        <div class="font-medium text-gray-900 dark:text-white group-hover:text-blue-700 dark:group-hover:text-blue-300">Importar</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Cargar configuración</div>
                    </div>
                </button>
                
                <input type="file" class="hidden" x-ref="importSystemFile" accept="application/json" @change="importSystemSettings">
            </div>
        </div>

        <form class="space-y-6" x-data="systemSettings()" x-init="init()">
            <!-- Idioma y Región -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-6 flex items-center">
                    <div class="bg-purple-100 dark:bg-purple-900/30 p-2 rounded-xl mr-3">
                        <i class="bi bi-globe text-purple-600 dark:text-purple-400"></i>
                    </div>
                    Idioma y región
                </h3>

                <div class="space-y-6">
                    <!-- Idioma -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-4">Idioma de interfaz</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <template x-for="lang in languages" :key="lang.value">
                                <label class="relative flex items-center space-x-3 p-4 border-2 rounded-xl cursor-pointer transition-all hover:shadow-md"
                                       :class="settings.language===lang.value ? 'border-blue-300 bg-blue-50 dark:bg-blue-900/20 dark:border-blue-600' : 'border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700'">
                                    <input type="radio" name="language" class="sr-only" :value="lang.value" x-model="settings.language">
                                    <div class="flex items-center space-x-3">
                                        <span class="text-2xl" x-text="lang.flag"></span>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100" x-text="lang.label"></div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400" x-text="lang.sub"></div>
                                        </div>
                                    </div>
                                    <div class="absolute top-2 right-2 w-5 h-5 bg-blue-500 rounded-full flex items-center justify-center" x-show="settings.language===lang.value">
                                        <i class="bi bi-check text-white text-xs"></i>
                                    </div>
                                </label>
                            </template>
                        </div>
                    </div>

                    <!-- Formatos -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Formato de fecha</label>
                            <div x-data="firenzeiSelect({
                                options: [
                                    {value: 'DD/MM/YYYY', text: 'DD/MM/YYYY'},
                                    {value: 'MM/DD/YYYY', text: 'MM/DD/YYYY'},
                                    {value: 'YYYY-MM-DD', text: 'YYYY-MM-DD'},
                                    {value: 'DD-MM-YYYY', text: 'DD-MM-YYYY'}
                                ],
                                placeholder: 'Seleccionar formato de fecha',
                                name: 'dateFormat',
                                id: 'dateFormat',
                                value: settings.dateFormat,
                                searchable: false,
                                clearable: false
                            })" class="relative">
                                <div class="firenzei-select-container">
                                    <div @click="toggle()" 
                                         class="firenzei-select-trigger w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 cursor-pointer focus:outline-none transition-all duration-200 hover:border-gray-400">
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
                                         class="absolute z-50 mt-1 w-full bg-white dark:bg-gray-700 rounded-xl shadow-xl border border-gray-200 dark:border-gray-600 max-h-60 overflow-y-auto">
                                        
                                        <template x-for="(option, index) in filteredOptions" :key="index">
                                            <div @click="selectOption(option)" 
                                                 :class="focusedIndex === index ? 'bg-blue-50 dark:bg-blue-900/30' : 'hover:bg-gray-50 dark:hover:bg-gray-600'"
                                                 class="px-4 py-3 cursor-pointer border-b border-gray-100 dark:border-gray-600 last:border-b-0">
                                                <div class="text-sm text-gray-900 dark:text-gray-100" x-text="option.text"></div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Formato de hora</label>
                            <div x-data="firenzeiSelect({
                                options: [
                                    {value: '12h', text: '12 Horas (AM/PM)'},
                                    {value: '24h', text: '24 Horas'}
                                ],
                                placeholder: 'Seleccionar formato de hora',
                                name: 'timeFormat',
                                id: 'timeFormat',
                                value: settings.timeFormat,
                                searchable: false,
                                clearable: false
                            })" class="relative">
                                <div class="firenzei-select-container">
                                    <div @click="toggle()" 
                                         class="firenzei-select-trigger w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 cursor-pointer focus:outline-none transition-all duration-200 hover:border-gray-400">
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
                                         class="absolute z-50 mt-1 w-full bg-white dark:bg-gray-700 rounded-xl shadow-xl border border-gray-200 dark:border-gray-600 max-h-60 overflow-y-auto">
                                        
                                        <template x-for="(option, index) in filteredOptions" :key="index">
                                            <div @click="selectOption(option)" 
                                                 :class="focusedIndex === index ? 'bg-blue-50 dark:bg-blue-900/30' : 'hover:bg-gray-50 dark:hover:bg-gray-600'"
                                                 class="px-4 py-3 cursor-pointer border-b border-gray-100 dark:border-gray-600 last:border-b-0">
                                                <div class="text-sm text-gray-900 dark:text-gray-100" x-text="option.text"></div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rendimiento -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-6 flex items-center">
                    <div class="bg-red-100 dark:bg-red-900/30 p-2 rounded-xl mr-3">
                        <i class="bi bi-speedometer2 text-red-600 dark:text-red-400"></i>
                    </div>
                    Rendimiento
                </h3>

                <div class="space-y-6">
                    <template x-for="perf in performanceOptions" :key="perf.key">
                        <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                            <div class="flex items-center space-x-3">
                                <div class="p-2 rounded-lg" :class="perf.badgeBg">
                                    <i :class="perf.icon" class="text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900 dark:text-gray-100" x-text="perf.title"></h4>
                                    <p class="text-sm text-gray-500 dark:text-gray-400" x-text="perf.desc"></p>
                                </div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" class="sr-only peer"
                                       :checked="settings.performance[perf.key]"
                                       @change="settings.performance[perf.key] = $event.target.checked; previewSettings()">
                                <div class="relative w-11 h-6 bg-gray-200 dark:bg-gray-600 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                    </template>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-white font-semibold mb-2">Nombre del Sistema</label>
                    <input type="text" 
                           value="NovaSolutions Admin Panel"
                           class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-lg text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                
                <div>
                    <label class="block text-white font-semibold mb-2">URL del Sistema</label>
                    <input type="url" 
                           value="https://admin.novasolutions.com"
                           class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-lg text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-white font-semibold mb-2">Zona Horaria</label>
                    <div x-data="firenzeiSelect({
                        options: [
                            {value: 'America/Mexico_City', text: 'América/México (GMT-6)'},
                            {value: 'America/New_York', text: 'América/Nueva York (GMT-5)'},
                            {value: 'America/Caracas', text: 'América/Caracas (GMT-4)'},
                            {value: 'Europe/Madrid', text: 'Europa/Madrid (GMT+1)'},
                            {value: 'UTC', text: 'UTC (GMT+0)'}
                        ],
                        placeholder: 'Seleccionar zona horaria',
                        name: 'timezone',
                        id: 'timezone',
                        value: 'America/Mexico_City',
                        searchable: true,
                        clearable: false,
                        fuzzySearch: true,
                        fuseThreshold: 0.3,
                        searchKeys: ['text', 'value']
                    })" class="relative">
                        <!-- Button -->
                        <button @click.prevent="toggle()" 
                                @keydown.arrow-down.prevent="open(); focusNext()"
                                @keydown.arrow-up.prevent="open(); focusPrev()" 
                                @keydown.enter.prevent="toggle()"
                                @keydown.escape="close()"
                                class="relative w-full bg-white/20 border border-white/30 rounded-lg pl-3 pr-10 py-3 text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors duration-200"
                                :class="{
                                    'ring-2 ring-blue-500 border-blue-500': isOpen,
                                    'bg-white/10 text-white/70 cursor-not-allowed': disabled
                                }"
                                :disabled="disabled">
                            <span class="flex items-center">
                                <span x-text="selectedOption ? selectedOption.text : placeholder"
                                      :class="{'text-white/60': !selectedOption, 'text-white': selectedOption}"></span>
                            </span>
                            <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="bi bi-chevron-down text-white/60 transition-transform duration-200" :class="{'rotate-180': isOpen}"></i>
                            </span>
                        </button>

                        <!-- Hidden input for form submission -->
                        <input type="hidden" :name="name" :value="selectedOption ? selectedOption.value : ''" />

                        <!-- Dropdown -->
                        <div x-show="isOpen" 
                             @click.away="close()"
                             class="absolute z-50 mt-1 w-full bg-white shadow-lg max-h-60 rounded-lg py-1 text-base ring-1 ring-black/5 overflow-auto focus:outline-none">
                            <template x-for="(option, index) in filteredOptions" :key="option.value">
                                <div @click="selectOption(option)" 
                                     @mouseenter="focusedIndex = index" 
                                     class="cursor-pointer select-none relative py-3 px-4 hover:bg-blue-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                     :class="{
                                         'bg-blue-100 text-blue-900': focusedIndex === index,
                                         'bg-blue-50 text-blue-800': selectedOption && selectedOption.value === option.value
                                     }">
                                    <div class="flex items-center justify-between">
                                        <span x-text="option.text" class="text-gray-900"></span>
                                        <span x-show="selectedOption && selectedOption.value === option.value" class="text-blue-600">
                                            <i class="bi bi-check"></i>
                                        </span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
                
                <div>
                    <label class="block text-white font-semibold mb-2">Idioma</label>
                    <div x-data="firenzeiSelect({
                        options: [
                            {value: 'es', text: 'Español'},
                            {value: 'en', text: 'English'},
                            {value: 'fr', text: 'Français'}
                        ],
                        placeholder: 'Seleccionar idioma',
                        name: 'language',
                        id: 'language',
                        value: 'es',
                        searchable: true,
                        clearable: false,
                        fuzzySearch: true,
                        fuseThreshold: 0.3,
                        searchKeys: ['text', 'value']
                    })" class="relative">
                        <!-- Button -->
                        <button @click.prevent="toggle()" 
                                @keydown.arrow-down.prevent="open(); focusNext()"
                                @keydown.arrow-up.prevent="open(); focusPrev()" 
                                @keydown.enter.prevent="toggle()"
                                @keydown.escape="close()"
                                class="relative w-full bg-white/20 border border-white/30 rounded-lg pl-3 pr-10 py-3 text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors duration-200"
                                :class="{
                                    'ring-2 ring-blue-500 border-blue-500': isOpen,
                                    'bg-white/10 text-white/70 cursor-not-allowed': disabled
                                }"
                                :disabled="disabled">
                            <span class="flex items-center">
                                <span x-text="selectedOption ? selectedOption.text : placeholder"
                                      :class="{'text-white/60': !selectedOption, 'text-white': selectedOption}"></span>
                            </span>
                            <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="bi bi-chevron-down text-white/60 transition-transform duration-200" :class="{'rotate-180': isOpen}"></i>
                            </span>
                        </button>

                        <!-- Hidden input for form submission -->
                        <input type="hidden" :name="name" :value="selectedOption ? selectedOption.value : ''" />

                        <!-- Dropdown -->
                        <div x-show="isOpen" 
                             @click.away="close()"
                             class="absolute z-50 mt-1 w-full bg-white shadow-lg max-h-60 rounded-lg py-1 text-base ring-1 ring-black/5 overflow-auto focus:outline-none">
                            <template x-for="(option, index) in filteredOptions" :key="option.value">
                                <div @click="selectOption(option)" 
                                     @mouseenter="focusedIndex = index" 
                                     class="cursor-pointer select-none relative py-3 px-4 hover:bg-blue-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                     :class="{
                                         'bg-blue-100 text-blue-900': focusedIndex === index,
                                         'bg-blue-50 text-blue-800': selectedOption && selectedOption.value === option.value
                                     }">
                                    <div class="flex items-center justify-between">
                                        <span x-text="option.text" class="text-gray-900"></span>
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
                <label class="block text-white font-semibold mb-2">Descripción del Sistema</label>
                <textarea rows="4" 
                          class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-lg text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                          placeholder="Descripción del sistema...">Panel de administración para la gestión de usuarios, roles, permisos y configuración del sistema NovaSolutions.</textarea>
            </div>

            <div class="flex items-center">
                <input type="checkbox" id="maintenance" class="text-blue-500">
                <label for="maintenance" class="ml-2 text-white/70">
                    Modo de mantenimiento (desactiva el acceso de usuarios regulares)
                </label>
            </div>

            <div class="flex justify-end">
                <button type="submit" 
                        class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200">
                    <i class="bi bi-save mr-2"></i>
                    Guardar Configuración
                </button>
            </div>
        </form>
    </div>

    <!-- Estado del Sistema -->
    <div class="bg-gradient-to-r from-green-500/20 to-blue-500/20 backdrop-blur-sm rounded-2xl p-6 shadow-xl border border-green-500/30">
        <h3 class="text-xl font-semibold text-white mb-4">Estado del Sistema</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="w-16 h-16 bg-green-500/20 rounded-full flex items-center justify-center mx-auto mb-2">
                    <i class="bi bi-check-circle text-green-400 text-2xl"></i>
                </div>
                <h4 class="font-semibold text-white">Sistema Activo</h4>
                <p class="text-white/70 text-sm">Funcionando correctamente</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-500/20 rounded-full flex items-center justify-center mx-auto mb-2">
                    <i class="bi bi-database text-blue-400 text-2xl"></i>
                </div>
                <h4 class="font-semibold text-white">Base de Datos</h4>
                <p class="text-white/70 text-sm">Conectada</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-purple-500/20 rounded-full flex items-center justify-center mx-auto mb-2">
                    <i class="bi bi-envelope text-purple-400 text-2xl"></i>
                </div>
                <h4 class="font-semibold text-white">Email</h4>
                <p class="text-white/70 text-sm">Configurado</p>
            </div>
        </div>
    </div>
</div>
</div>
<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
function systemSettings() {
    const STORAGE_KEY = 'app:system:settings:v1';
    
    const DEFAULTS = {
        language: 'es',
        dateFormat: 'DD/MM/YYYY',
        timeFormat: '24h',
        performance: {
            lazyLoading: true,
            browserCache: true,
        }
    };

    return {
        settings: structuredClone(DEFAULTS),
        
        languages: [
            { value: 'es', label: 'Español',  sub: 'Spanish', flag: '🇪🇸' },
            { value: 'en', label: 'English',  sub: 'English', flag: '🇺🇸' },
            { value: 'fr', label: 'Français', sub: 'French',  flag: '🇫🇷' },
            { value: 'de', label: 'Deutsch',  sub: 'German',  flag: '🇩🇪' },
        ],

        performanceOptions: [
            { key: 'lazyLoading',  title: 'Carga Diferida de Imágenes', desc: 'Mejora el tiempo de carga', badgeBg: 'bg-green-100 dark:bg-green-900/30', icon: 'bi bi-image text-green-600 dark:text-green-400' },
            { key: 'browserCache', title: 'Caché del Navegador',        desc: 'Almacena datos localmente', badgeBg: 'bg-blue-100 dark:bg-blue-900/30', icon: 'bi bi-memory text-blue-600 dark:text-blue-400' },
        ],

        init() {
            const saved = localStorage.getItem(STORAGE_KEY);
            if (saved) {
                try { 
                    this.settings = Object.assign({}, DEFAULTS, JSON.parse(saved)); 
                } catch { 
                    this.settings = structuredClone(DEFAULTS); 
                }
            }
            this.applyLangAttributes();
        },

        previewSettings() {
            this.applyLangAttributes();
            window.dispatchEvent(new CustomEvent('settings:preview', { detail: this.settings }));
        },

        resetSystemSettings() {
            this.settings = structuredClone(DEFAULTS);
            this.previewSettings();
        },

        exportSystemSettings() {
            const blob = new Blob([JSON.stringify(this.settings, null, 2)], { type: 'application/json' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url; a.download = 'system-settings.json'; a.click();
            URL.revokeObjectURL(url);
        },

        triggerSystemImport() { 
            this.$refs.importSystemFile.click(); 
        },

        importSystemSettings(e) {
            const file = e.target.files?.[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = () => {
                try {
                    const json = JSON.parse(reader.result);
                    this.settings = Object.assign({}, DEFAULTS, json);
                    this.previewSettings();
                } catch {
                    alert('Archivo de configuración inválido.');
                }
                e.target.value = '';
            };
            reader.readAsText(file);
        },

        applyLangAttributes() {
            document.documentElement.setAttribute('lang', this.settings.language || 'es');
            document.documentElement.setAttribute('data-date-format', this.settings.dateFormat);
            document.documentElement.setAttribute('data-time-format', this.settings.timeFormat);
        },

        async saveSettings() {
            try {
                // Guardar en localStorage primero
                localStorage.setItem(STORAGE_KEY, JSON.stringify(this.settings));
                
                // Aplicar cambios visuales
                this.applyLangAttributes();
                
                // Obtener valores de FirenzeiSelect
                const dateFormatValue = this.getFirenzeiSelectValue('dateFormat');
                const timeFormatValue = this.getFirenzeiSelectValue('timeFormat');
                const timezoneValue = this.getFirenzeiSelectValue('timezone');
                
                // Enviar al servidor usando axios
                const response = await window.api.post('/settings/system', {
                    language: this.settings.language,
                    dateFormat: dateFormatValue || this.settings.dateFormat,
                    timeFormat: timeFormatValue || this.settings.timeFormat,
                    timezone: timezoneValue || 'America/Mexico_City',
                    performance: this.settings.performance
                });
                
                // Disparar evento de cambio
                window.dispatchEvent(new CustomEvent('settings:changed', { detail: this.settings }));
                
                // Mostrar notificación de éxito
                if (window.Swal) {
                    window.Swal.fire({
                        title: '¡Éxito!',
                        text: 'Configuración del sistema guardada correctamente',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    alert('Configuración del sistema guardada exitosamente');
                }
                
            } catch (error) {
                console.error('Error al guardar configuración:', error);
                
                // Mostrar notificación de error
                if (window.Swal) {
                    window.Swal.fire({
                        title: 'Error',
                        text: 'No se pudo guardar la configuración. Inténtalo de nuevo.',
                        icon: 'error',
                        confirmButtonText: 'Aceptar'
                    });
                } else {
                    alert('Error al guardar la configuración');
                }
            }
        },
        
        getFirenzeiSelectValue(name) {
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
    };
}
</script>
<?php $this->stop(); ?>
