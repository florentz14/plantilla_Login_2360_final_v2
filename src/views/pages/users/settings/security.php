<?php
/**
 * Configuración de Seguridad
 */
?>

<?php $this->layout('layouts/main', [
    'title' => $title ?? 'Configuración de Seguridad',
    'headerTitle' => 'Configuración de Seguridad',
    'headerDescription' => 'Gestiona la configuración de seguridad del sistema',
    'showBreadcrumb' => true
]) ?>

<?php $this->start('main_content') ?>
<div class="space-y-8">
    <!-- Configuración de Seguridad -->
    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl">
        <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
            <i class="bi bi-shield-lock text-red-400 mr-3"></i>
            Configuración de Seguridad
        </h2>
        
        <!-- Acciones Rápidas -->
        <div class="mb-6 p-4 bg-gradient-to-r from-gray-50 to-blue-50 dark:from-gray-800 dark:to-blue-900/20 rounded-2xl border border-gray-200 dark:border-gray-700">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3 flex items-center">
                <i class="bi bi-lightning-charge text-yellow-500 mr-2"></i>
                Acciones rápidas
            </h3>
            <div class="flex flex-wrap gap-2">
                <button @click="resetSecuritySettings" class="px-3 py-1.5 text-xs bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600">
                    <i class="bi bi-arrow-clockwise mr-1"></i> Resetear
                </button>
                <button @click="exportSecuritySettings" class="px-3 py-1.5 text-xs bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600">
                    <i class="bi bi-download mr-1"></i> Exportar
                </button>
                <button @click="triggerSecurityImport" class="px-3 py-1.5 text-xs bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600">
                    <i class="bi bi-upload mr-1"></i> Importar
                </button>
                <input type="file" class="hidden" x-ref="importSecurityFile" accept="application/json" @change="importSecuritySettings">
            </div>
        </div>

        <form class="space-y-6" x-data="securitySettings()" x-init="init()">
            <!-- Notificaciones -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-6 flex items-center">
                    <div class="bg-orange-100 dark:bg-orange-900/30 p-2 rounded-xl mr-3">
                        <i class="bi bi-bell text-orange-600 dark:text-orange-400"></i>
                    </div>
                    Notificaciones
                </h3>

                <div class="space-y-6">
                    <template x-for="notif in notificationOptions" :key="notif.key">
                        <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                            <div class="flex items-center space-x-3">
                                <div class="p-2 rounded-lg" :class="notif.badgeBg">
                                    <i :class="notif.icon" class="text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900 dark:text-gray-100" x-text="notif.title"></h4>
                                    <p class="text-sm text-gray-500 dark:text-gray-400" x-text="notif.desc"></p>
                                </div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" class="sr-only peer"
                                       :checked="settings.notifications[notif.key]"
                                       @change="toggleNotification(notif.key, $event.target.checked)">
                                <div class="relative w-11 h-6 bg-gray-200 dark:bg-gray-600 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                    </template>

                    <!-- Frecuencia -->
                    <div class="border-t border-gray-200 dark:border-gray-600 pt-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Frecuencia</label>
                        <div class="space-y-3">
                            <label class="flex items-center space-x-3 cursor-pointer">
                                <input type="radio" name="frequency" value="instant" x-model="settings.notifications.frequency" class="text-blue-600 focus:ring-blue-500">
                                <div class="flex items-center space-x-2">
                                    <i class="bi bi-lightning-charge text-yellow-500"></i>
                                    <span class="text-sm font-medium text-gray-900 dark:text-gray-100">Instantáneo</span>
                                </div>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer">
                                <input type="radio" name="frequency" value="hourly" x-model="settings.notifications.frequency" class="text-blue-600 focus:ring-blue-500">
                                <div class="flex items-center space-x-2">
                                    <i class="bi bi-clock text-blue-500"></i>
                                    <span class="text-sm font-medium text-gray-900 dark:text-gray-100">Cada hora</span>
                                </div>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer">
                                <input type="radio" name="frequency" value="daily" x-model="settings.notifications.frequency" class="text-blue-600 focus:ring-blue-500">
                                <div class="flex items-center space-x-2">
                                    <i class="bi bi-calendar-day text-green-500"></i>
                                    <span class="text-sm font-medium text-gray-900 dark:text-gray-100">Diario</span>
                                </div>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer">
                                <input type="radio" name="frequency" value="weekly" x-model="settings.notifications.frequency" class="text-blue-600 focus:ring-blue-500">
                                <div class="flex items-center space-x-2">
                                    <i class="bi bi-calendar-week text-purple-500"></i>
                                    <span class="text-sm font-medium text-gray-900 dark:text-gray-100">Semanal</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-white font-semibold mb-2">Tiempo de Sesión (minutos)</label>
                    <div x-data="firenzeiSelect({
                        options: [
                            {value: '30', text: '30 minutos'},
                            {value: '60', text: '1 hora'},
                            {value: '120', text: '2 horas'},
                            {value: '240', text: '4 horas'},
                            {value: '480', text: '8 horas'},
                            {value: '1440', text: '24 horas'}
                        ],
                        placeholder: 'Seleccionar tiempo de sesión',
                        name: 'session_timeout',
                        id: 'session_timeout',
                        value: '120',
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
                                class="relative w-full bg-white/20 border border-white/30 rounded-lg pl-3 pr-10 py-3 text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-colors duration-200"
                                :class="{
                                    'ring-2 ring-red-500 border-red-500': isOpen,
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
                                     class="cursor-pointer select-none relative py-3 px-4 hover:bg-red-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                     :class="{
                                         'bg-red-100 text-red-900': focusedIndex === index,
                                         'bg-red-50 text-red-800': selectedOption && selectedOption.value === option.value
                                     }">
                                    <div class="flex items-center justify-between">
                                        <span x-text="option.text" class="text-gray-900"></span>
                                        <span x-show="selectedOption && selectedOption.value === option.value" class="text-red-600">
                                            <i class="bi bi-check"></i>
                                        </span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
                
                <div>
                    <label class="block text-white font-semibold mb-2">Intentos de Login Máximos</label>
                    <div x-data="firenzeiSelect({
                        options: [
                            {value: '3', text: '3 intentos'},
                            {value: '5', text: '5 intentos'},
                            {value: '10', text: '10 intentos'},
                            {value: '15', text: '15 intentos'},
                            {value: 'unlimited', text: 'Sin límite'}
                        ],
                        placeholder: 'Seleccionar intentos máximos',
                        name: 'max_login_attempts',
                        id: 'max_login_attempts',
                        value: '5',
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
                                class="relative w-full bg-white/20 border border-white/30 rounded-lg pl-3 pr-10 py-3 text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-colors duration-200"
                                :class="{
                                    'ring-2 ring-red-500 border-red-500': isOpen,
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
                                     class="cursor-pointer select-none relative py-3 px-4 hover:bg-red-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                     :class="{
                                         'bg-red-100 text-red-900': focusedIndex === index,
                                         'bg-red-50 text-red-800': selectedOption && selectedOption.value === option.value
                                     }">
                                    <div class="flex items-center justify-between">
                                        <span x-text="option.text" class="text-gray-900"></span>
                                        <span x-show="selectedOption && selectedOption.value === option.value" class="text-red-600">
                                            <i class="bi bi-check"></i>
                                        </span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-white font-semibold mb-2">Tiempo de Bloqueo (minutos)</label>
                    <div x-data="firenzeiSelect({
                        options: [
                            {value: '5', text: '5 minutos'},
                            {value: '15', text: '15 minutos'},
                            {value: '30', text: '30 minutos'},
                            {value: '60', text: '1 hora'},
                            {value: '240', text: '4 horas'},
                            {value: '1440', text: '24 horas'}
                        ],
                        placeholder: 'Seleccionar tiempo de bloqueo',
                        name: 'lockout_duration',
                        id: 'lockout_duration',
                        value: '15',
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
                                class="relative w-full bg-white/20 border border-white/30 rounded-lg pl-3 pr-10 py-3 text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-colors duration-200"
                                :class="{
                                    'ring-2 ring-red-500 border-red-500': isOpen,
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
                                     class="cursor-pointer select-none relative py-3 px-4 hover:bg-red-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                     :class="{
                                         'bg-red-100 text-red-900': focusedIndex === index,
                                         'bg-red-50 text-red-800': selectedOption && selectedOption.value === option.value
                                     }">
                                    <div class="flex items-center justify-between">
                                        <span x-text="option.text" class="text-gray-900"></span>
                                        <span x-show="selectedOption && selectedOption.value === option.value" class="text-red-600">
                                            <i class="bi bi-check"></i>
                                        </span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
                
                <div>
                    <label class="block text-white font-semibold mb-2">Longitud Mínima de Contraseña</label>
                    <div x-data="firenzeiSelect({
                        options: [
                            {value: '6', text: '6 caracteres'},
                            {value: '8', text: '8 caracteres'},
                            {value: '10', text: '10 caracteres'},
                            {value: '12', text: '12 caracteres'},
                            {value: '16', text: '16 caracteres'}
                        ],
                        placeholder: 'Seleccionar longitud mínima',
                        name: 'min_password_length',
                        id: 'min_password_length',
                        value: '8',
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
                                class="relative w-full bg-white/20 border border-white/30 rounded-lg pl-3 pr-10 py-3 text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-colors duration-200"
                                :class="{
                                    'ring-2 ring-red-500 border-red-500': isOpen,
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
                                     class="cursor-pointer select-none relative py-3 px-4 hover:bg-red-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                     :class="{
                                         'bg-red-100 text-red-900': focusedIndex === index,
                                         'bg-red-50 text-red-800': selectedOption && selectedOption.value === option.value
                                     }">
                                    <div class="flex items-center justify-between">
                                        <span x-text="option.text" class="text-gray-900"></span>
                                        <span x-show="selectedOption && selectedOption.value === option.value" class="text-red-600">
                                            <i class="bi bi-check"></i>
                                        </span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="flex items-center">
                    <input type="checkbox" id="require_uppercase" class="text-red-500" checked>
                    <label for="require_uppercase" class="ml-2 text-white/70">
                        Requerir mayúsculas en contraseñas
                    </label>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" id="require_numbers" class="text-red-500" checked>
                    <label for="require_numbers" class="ml-2 text-white/70">
                        Requerir números en contraseñas
                    </label>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" id="require_symbols" class="text-red-500">
                    <label for="require_symbols" class="ml-2 text-white/70">
                        Requerir símbolos en contraseñas
                    </label>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" id="two_factor" class="text-red-500">
                    <label for="two_factor" class="ml-2 text-white/70">
                        Habilitar autenticación de dos factores
                    </label>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="button" @click="saveSettings()"
                        class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200">
                    <i class="bi bi-save mr-2"></i>
                    Guardar Configuración de Seguridad
                </button>
            </div>
        </form>
    </div>
</div>
<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
function securitySettings() {
    const STORAGE_KEY = 'app:security:settings:v1';
    
    const DEFAULTS = {
        notifications: {
            email: true,
            push: false,
            sound: true,
            desktop: false,
            frequency: 'instant',
        }
    };

    return {
        settings: structuredClone(DEFAULTS),
        
        notificationOptions: [
            { key: 'email',   title: 'Notificaciones por Email',   desc: 'Recibir actualizaciones por correo electrónico', badgeBg: 'bg-blue-100 dark:bg-blue-900/30', icon: 'bi bi-envelope text-blue-600 dark:text-blue-400' },
            { key: 'push',    title: 'Notificaciones Push',        desc: 'Notificaciones del navegador',                badgeBg: 'bg-green-100 dark:bg-green-900/30', icon: 'bi bi-phone-vibrate text-green-600 dark:text-green-400' },
            { key: 'sound',   title: 'Alertas de Sonido',          desc: 'Reproducir sonidos para notificaciones',      badgeBg: 'bg-purple-100 dark:bg-purple-900/30', icon: 'bi bi-volume-up text-purple-600 dark:text-purple-400' },
            { key: 'desktop', title: 'Notificaciones de Escritorio', desc: 'Notificaciones del sistema operativo',       badgeBg: 'bg-red-100 dark:bg-red-900/30', icon: 'bi bi-laptop text-red-600 dark:text-red-400' },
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
        },

        previewSettings() {
            window.dispatchEvent(new CustomEvent('settings:preview', { detail: this.settings }));
        },

        resetSecuritySettings() {
            this.settings = structuredClone(DEFAULTS);
            this.previewSettings();
        },

        exportSecuritySettings() {
            const blob = new Blob([JSON.stringify(this.settings, null, 2)], { type: 'application/json' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url; a.download = 'security-settings.json'; a.click();
            URL.revokeObjectURL(url);
        },

        triggerSecurityImport() { 
            this.$refs.importSecurityFile.click(); 
        },

        importSecuritySettings(e) {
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

        async toggleNotification(key, enabled) {
            this.settings.notifications[key] = enabled;
            
            // Permisos especiales
            if ((key === 'push' || key === 'desktop') && enabled && 'Notification' in window) {
                try {
                    const perm = await Notification.requestPermission();
                    if (perm !== 'granted') {
                        this.settings.notifications[key] = false;
                        alert('Permiso de notificaciones denegado por el usuario.');
                    }
                } catch {
                    this.settings.notifications[key] = false;
                }
            }
            
            if (key === 'sound' && enabled) {
                // Disparar un sonido de muestra (opcional, aquí solo evento)
                window.dispatchEvent(new CustomEvent('settings:test-sound'));
            }
            
            this.previewSettings();
        },

        async saveSettings() {
            try {
                // Guardar en localStorage primero
                localStorage.setItem(STORAGE_KEY, JSON.stringify(this.settings));
                
                // Enviar al servidor usando axios
                const response = await window.api.post('/settings/security', {
                    notifications: this.settings.notifications
                });
                
                // Disparar evento de cambio
                window.dispatchEvent(new CustomEvent('settings:changed', { detail: this.settings }));
                
                // Mostrar notificación de éxito
                if (window.Swal) {
                    window.Swal.fire({
                        title: '¡Éxito!',
                        text: 'Configuración de seguridad guardada correctamente',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    alert('Configuración de seguridad guardada exitosamente');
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
        }
    };
}
</script>
<?php $this->stop() ?>

