<?php
/**
 * Configuración de Temas
 */
?>

<?php
/**
 * Temas y Apariencia
 */
?>
<div class="space-y-8">
    <!-- Configuración de Temas -->
    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl">
        <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
            <i class="bi bi-palette text-purple-400 mr-3"></i>
            Temas y Apariencia
        </h2>
        
        <!-- Acciones Rápidas -->
        <div class="mb-6 p-4 bg-gradient-to-r from-gray-50 to-blue-50 dark:from-gray-800 dark:to-blue-900/20 rounded-2xl border border-gray-200 dark:border-gray-700">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3 flex items-center">
                <i class="bi bi-lightning-charge text-yellow-500 mr-2"></i>
                Acciones rápidas
            </h3>
            <div class="flex flex-wrap gap-2">
                <button @click="resetThemeSettings" class="px-3 py-1.5 text-xs bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600">
                    <i class="bi bi-arrow-clockwise mr-1"></i> Resetear
                </button>
                <button @click="exportThemeSettings" class="px-3 py-1.5 text-xs bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600">
                    <i class="bi bi-download mr-1"></i> Exportar
                </button>
                <button @click="triggerThemeImport" class="px-3 py-1.5 text-xs bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600">
                    <i class="bi bi-upload mr-1"></i> Importar
                </button>
                <input type="file" class="hidden" x-ref="importThemeFile" accept="application/json" @change="importThemeSettings">
            </div>
        </div>

        <form class="space-y-6" x-data="themeSettings()" x-init="init()">
            <!-- Modo de tema -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-6 flex items-center">
                    <div class="bg-blue-100 dark:bg-blue-900/30 p-2 rounded-xl mr-3">
                        <i class="bi bi-palette text-blue-600 dark:text-blue-400"></i>
                    </div>
                    Modo de tema
                </h3>
                
                <div class="grid grid-cols-3 gap-3">
                    <label class="group cursor-pointer">
                        <input type="radio" name="theme" value="dark" x-model="settings.theme" class="sr-only">
                        <div :class="settings.theme==='dark' ? 'border-blue-300 bg-blue-50 dark:bg-blue-900/20 dark:border-blue-600' : 'border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700'"
                             class="relative p-4 rounded-xl border-2 transition-all duration-200">
                            <div class="w-full h-16 bg-gray-900 rounded-lg mb-3 flex items-center justify-center">
                                <i class="bi bi-moon-fill text-yellow-400 text-xl"></i>
                            </div>
                            <div class="text-center">
                                <div class="text-sm font-medium text-gray-900 dark:text-gray-100">Oscuro</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">Ambientes con poca luz</div>
                            </div>
                        </div>
                    </label>

                    <label class="group cursor-pointer">
                        <input type="radio" name="theme" value="light" x-model="settings.theme" class="sr-only">
                        <div :class="settings.theme==='light' ? 'border-blue-300 bg-blue-50 dark:bg-blue-900/20 dark:border-blue-600' : 'border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700'"
                             class="relative p-4 rounded-xl border-2 transition-all duration-200">
                            <div class="w-full h-16 bg-gray-100 rounded-lg mb-3 flex items-center justify-center">
                                <i class="bi bi-sun-fill text-yellow-500 text-xl"></i>
                            </div>
                            <div class="text-center">
                                <div class="text-sm font-medium text-gray-900 dark:text-gray-100">Claro</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">Clásico y limpio</div>
                            </div>
                        </div>
                    </label>

                    <label class="group cursor-pointer">
                        <input type="radio" name="theme" value="auto" x-model="settings.theme" class="sr-only">
                        <div :class="settings.theme==='auto' ? 'border-blue-300 bg-blue-50 dark:bg-blue-900/20 dark:border-blue-600' : 'border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700'"
                             class="relative p-4 rounded-xl border-2 transition-all duration-200">
                            <div class="w-full h-16 bg-gradient-to-r from-gray-900 via-gray-500 to-gray-100 rounded-lg mb-3 flex items-center justify-center">
                                <i class="bi bi-circle-half text-white text-xl"></i>
                            </div>
                            <div class="text-center">
                                <div class="text-sm font-medium text-gray-900 dark:text-gray-100">Auto</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">Sigue el sistema</div>
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Esquema de colores -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-6 flex items-center">
                    <div class="bg-purple-100 dark:bg-purple-900/30 p-2 rounded-xl mr-3">
                        <i class="bi bi-palette text-purple-600 dark:text-purple-400"></i>
                    </div>
                    Esquema de colores
                </h3>
                
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <template x-for="scheme in schemes" :key="scheme.value">
                        <button type="button"
                                @click="settings.scheme = scheme.value; previewSettings()"
                                class="group relative p-3 rounded-xl border-2 hover:shadow-md transition-all duration-200"
                                :class="settings.scheme===scheme.value ? 'border-blue-300 bg-blue-50 dark:bg-blue-900/20 dark:border-blue-600' : 'border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700'">
                            <div class="flex items-center justify-center mb-2">
                                <div class="w-8 h-8 rounded-full shadow-lg"
                                     :style="`background: linear-gradient(90deg, ${scheme.sample[0]}, ${scheme.sample[1]});`"></div>
                            </div>
                            <div class="text-xs font-medium text-center text-gray-700 dark:text-gray-300" x-text="scheme.label"></div>
                            <div class="absolute top-1 right-1 w-4 h-4 rounded-full flex items-center justify-center"
                                 :class="settings.scheme===scheme.value ? 'bg-blue-500' : 'bg-transparent'">
                                <i class="bi bi-check text-white text-xs" x-show="settings.scheme===scheme.value"></i>
                            </div>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Opciones de Diseño -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-6 flex items-center">
                    <div class="bg-green-100 dark:bg-green-900/30 p-2 rounded-xl mr-3">
                        <i class="bi bi-layout-sidebar text-green-600 dark:text-green-400"></i>
                    </div>
                    Opciones de diseño
                </h3>
                <div class="space-y-6">
                    <template x-for="opt in layoutOptions" :key="opt.key">
                        <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                            <div class="flex items-center space-x-3">
                                <div class="p-2 rounded-lg" :class="opt.badgeBg">
                                    <i :class="opt.icon" class="text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900 dark:text-gray-100" x-text="opt.title"></h4>
                                    <p class="text-sm text-gray-500 dark:text-gray-400" x-text="opt.desc"></p>
                                </div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" class="sr-only peer"
                                       :checked="settings.layout[opt.key]"
                                       @change="settings.layout[opt.key] = $event.target.checked; previewSettings()">
                                <div class="relative w-11 h-6 bg-gray-200 dark:bg-gray-600 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                    </template>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-white font-semibold mb-2">Tema Principal</label>
                    <div x-data="firenzeiSelect({
                        options: [
                            {value: 'dark', text: 'Oscuro', icon: '<i class=\"bi bi-moon-fill text-blue-400\"></i>'},
                            {value: 'light', text: 'Claro', icon: '<i class=\"bi bi-sun-fill text-yellow-400\"></i>'},
                            {value: 'auto', text: 'Automático', icon: '<i class=\"bi bi-arrow-repeat text-green-400\"></i>'},
                            {value: 'cyberpunk', text: 'Cyberpunk', icon: '<i class=\"bi bi-lightning-fill text-purple-400\"></i>'},
                            {value: 'minimal', text: 'Minimalista', icon: '<i class=\"bi bi-circle text-gray-400\"></i>'}
                        ],
                        placeholder: 'Seleccionar tema',
                        name: 'theme',
                        id: 'theme',
                        value: 'dark',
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
                                class="relative w-full bg-white/20 border border-white/30 rounded-lg pl-3 pr-10 py-3 text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-colors duration-200"
                                :class="{
                                    'ring-2 ring-purple-500 border-purple-500': isOpen,
                                    'bg-white/10 text-white/70 cursor-not-allowed': disabled
                                }"
                                :disabled="disabled">
                            <span class="flex items-center">
                                <span x-show="selectedOption && selectedOption?.icon" x-html="selectedOption?.icon" class="mr-2"></span>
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
                                     class="cursor-pointer select-none relative py-3 px-4 hover:bg-purple-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                     :class="{
                                         'bg-purple-100 text-purple-900': focusedIndex === index,
                                         'bg-purple-50 text-purple-800': selectedOption && selectedOption.value === option.value
                                     }">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <span x-show="option?.icon" x-html="option?.icon" class="mr-2"></span>
                                            <span x-text="option.text" class="text-gray-900"></span>
                                        </div>
                                        <span x-show="selectedOption && selectedOption.value === option.value" class="text-purple-600">
                                            <i class="bi bi-check"></i>
                                        </span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
                
                <div>
                    <label class="block text-white font-semibold mb-2">Color Primario</label>
                    <div x-data="firenzeiSelect({
                        options: [
                            {value: '#3B82F6', text: 'Azul', color: '#3B82F6'},
                            {value: '#EF4444', text: 'Rojo', color: '#EF4444'},
                            {value: '#10B981', text: 'Verde', color: '#10B981'},
                            {value: '#F59E0B', text: 'Amarillo', color: '#F59E0B'},
                            {value: '#8B5CF6', text: 'Púrpura', color: '#8B5CF6'},
                            {value: '#EC4899', text: 'Rosa', color: '#EC4899'},
                            {value: '#06B6D4', text: 'Cian', color: '#06B6D4'},
                            {value: '#84CC16', text: 'Lima', color: '#84CC16'}
                        ],
                        placeholder: 'Seleccionar color primario',
                        name: 'primary_color',
                        id: 'primary_color',
                        value: '#3B82F6',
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
                                class="relative w-full bg-white/20 border border-white/30 rounded-lg pl-3 pr-10 py-3 text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-colors duration-200"
                                :class="{
                                    'ring-2 ring-purple-500 border-purple-500': isOpen,
                                    'bg-white/10 text-white/70 cursor-not-allowed': disabled
                                }"
                                :disabled="disabled">
                            <span class="flex items-center">
                                <span x-show="selectedOption" class="w-4 h-4 rounded-full mr-2 border border-white/30" :style="`background-color: ${selectedOption?.color || selectedOption?.value}`"></span>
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
                                     class="cursor-pointer select-none relative py-3 px-4 hover:bg-purple-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                     :class="{
                                         'bg-purple-100 text-purple-900': focusedIndex === index,
                                         'bg-purple-50 text-purple-800': selectedOption && selectedOption.value === option.value
                                     }">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <span class="w-4 h-4 rounded-full mr-2 border border-gray-300" :style="`background-color: ${option.color || option.value}`"></span>
                                            <span x-text="option.text" class="text-gray-900"></span>
                                        </div>
                                        <span x-show="selectedOption && selectedOption.value === option.value" class="text-purple-600">
                                            <i class="bi bi-check"></i>
                                        </span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center">
                <input type="checkbox" id="animations" class="text-purple-500" checked>
                <label for="animations" class="ml-2 text-white/70">
                    Habilitar animaciones
                </label>
            </div>

            <div class="flex items-center">
                <input type="checkbox" id="compact_mode" class="text-purple-500">
                <label for="compact_mode" class="ml-2 text-white/70">
                    Modo compacto
                </label>
            </div>

            <div class="flex justify-end">
                <button type="button" @click="saveSettings()"
                        class="bg-purple-500 hover:bg-purple-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200">
                    <i class="bi bi-save mr-2"></i>
                    Guardar Configuración de Temas
                </button>
            </div>
        </form>
    </div>
</div>
<script>
function themeSettings() {
    const STORAGE_KEY = 'app:theme:settings:v1';
    
    const DEFAULTS = {
        theme: 'light',
        scheme: 'blue-purple',
        layout: {
            compact: false,
            sidebar: true,
            breadcrumbs: true,
            animations: true,
        }
    };

    const SCHEME_MAP = {
        'blue-purple':   { primary: '#6366F1', accent: '#A855F7', gradient: ['#3B82F6', '#8B5CF6'] },
        'green-emerald': { primary: '#10B981', accent: '#059669', gradient: ['#10B981', '#34D399'] },
        'orange-red':    { primary: '#F59E0B', accent: '#EF4444', gradient: ['#F97316', '#EF4444'] },
        'purple-pink':   { primary: '#A855F7', accent: '#EC4899', gradient: ['#8B5CF6', '#EC4899'] },
        'teal-cyan':     { primary: '#14B8A6', accent: '#06B6D4', gradient: ['#14B8A6', '#06B6D4'] },
        'indigo-violet': { primary: '#4F46E5', accent: '#7C3AED', gradient: ['#4F46E5', '#7C3AED'] },
    };

    return {
        settings: structuredClone(DEFAULTS),
        
        schemes: [
            { value: 'blue-purple',   label: 'Blue-Purple',   sample: SCHEME_MAP['blue-purple'].gradient },
            { value: 'green-emerald', label: 'Green-Emerald', sample: SCHEME_MAP['green-emerald'].gradient },
            { value: 'orange-red',    label: 'Orange-Red',    sample: SCHEME_MAP['orange-red'].gradient },
            { value: 'purple-pink',   label: 'Purple-Pink',   sample: SCHEME_MAP['purple-pink'].gradient },
            { value: 'teal-cyan',     label: 'Teal-Cyan',     sample: SCHEME_MAP['teal-cyan'].gradient },
            { value: 'indigo-violet', label: 'Indigo-Violet', sample: SCHEME_MAP['indigo-violet'].gradient },
        ],

        layoutOptions: [
            { key: 'compact',    title: 'Modo Compacto',          desc: 'Reduce el espaciado para ver más contenido', badgeBg: 'bg-blue-100 dark:bg-blue-900/30', icon: 'bi bi-arrows-collapse text-blue-600 dark:text-blue-400' },
            { key: 'sidebar',    title: 'Sidebar Fijo',           desc: 'Mantener sidebar siempre visible',            badgeBg: 'bg-green-100 dark:bg-green-900/30', icon: 'bi bi-pin-angle-fill text-green-600 dark:text-green-400' },
            { key: 'breadcrumbs',title: 'Mostrar Breadcrumbs',    desc: 'Mostrar navegación de rutas',                badgeBg: 'bg-purple-100 dark:bg-purple-900/30', icon: 'bi bi-signpost-2 text-purple-600 dark:text-purple-400' },
            { key: 'animations', title: 'Animaciones',            desc: 'Efectos de transición suaves',               badgeBg: 'bg-orange-100 dark:bg-orange-900/30', icon: 'bi bi-magic text-orange-600 dark:text-orange-400' },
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
            this.applyTheme();
            this.applyScheme();
            this.applyLayoutAttributes();
        },

        previewSettings() {
            this.applyTheme();
            this.applyScheme();
            this.applyLayoutAttributes();
            window.dispatchEvent(new CustomEvent('settings:preview', { detail: this.settings }));
        },

        resetThemeSettings() {
            this.settings = structuredClone(DEFAULTS);
            this.previewSettings();
        },

        exportThemeSettings() {
            const blob = new Blob([JSON.stringify(this.settings, null, 2)], { type: 'application/json' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url; a.download = 'theme-settings.json'; a.click();
            URL.revokeObjectURL(url);
        },

        triggerThemeImport() { 
            this.$refs.importThemeFile.click(); 
        },

        importThemeSettings(e) {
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

        applyTheme() {
            const html = document.documentElement;
            if (this.settings.theme === 'auto') {
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                html.classList.toggle('dark', prefersDark);
                html.setAttribute('data-theme', prefersDark ? 'dark' : 'light');
            } else {
                const isDark = this.settings.theme === 'dark';
                html.classList.toggle('dark', isDark);
                html.setAttribute('data-theme', isDark ? 'dark' : 'light');
            }
        },

        applyScheme() {
            const scheme = SCHEME_MAP[this.settings.scheme] || SCHEME_MAP['blue-purple'];
            const root = document.documentElement;
            root.style.setProperty('--color-primary', scheme.primary);
            root.style.setProperty('--color-accent', scheme.accent);
            root.style.setProperty('--gradient-start', scheme.gradient[0]);
            root.style.setProperty('--gradient-end',   scheme.gradient[1]);
            window.dispatchEvent(new CustomEvent('settings:scheme', { detail: this.settings.scheme }));
        },

        applyLayoutAttributes() {
            const html = document.documentElement;
            html.toggleAttribute('data-compact', this.settings.layout.compact);
            html.toggleAttribute('data-sidebar-fixed', this.settings.layout.sidebar);
            html.toggleAttribute('data-breadcrumbs', this.settings.layout.breadcrumbs);
            html.toggleAttribute('data-animations', this.settings.layout.animations);
        },

        async saveSettings() {
            try {
                // Guardar en localStorage primero
                localStorage.setItem(STORAGE_KEY, JSON.stringify(this.settings));
                
                // Aplicar cambios visuales
                this.applyTheme();
                this.applyScheme();
                this.applyLayoutAttributes();
                
                // Enviar al servidor usando axios
                const response = await window.api.post('/settings/theme', {
                    theme: this.settings.theme,
                    scheme: this.settings.scheme,
                    layout: this.settings.layout
                });
                
                // Disparar evento de cambio
                window.dispatchEvent(new CustomEvent('settings:changed', { detail: this.settings }));
                
                // Mostrar notificación de éxito
                if (window.Swal) {
                    window.Swal.fire({
                        title: '¡Éxito!',
                        text: 'Configuración de temas guardada correctamente',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    alert('Configuración guardada exitosamente');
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
