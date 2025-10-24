<?php
/**
 * Configuración de Backup
 */
?>

<?php $this->layout('layouts/main', [
    'title' => $title ?? 'Backup y Restauración',
    'headerTitle' => 'Backup y Restauración',
    'headerDescription' => 'Gestiona las copias de seguridad del sistema',
    'showBreadcrumb' => true
]) ?>

<?php $this->start('main_content') ?>
<div class="space-y-8">
    <!-- Configuración de Backup -->
    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl">
        <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
            <i class="bi bi-cloud-arrow-down text-cyan-400 mr-3"></i>
            Backup y Restauración
        </h2>
        
        <form class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-white font-semibold mb-2">Frecuencia de Backup</label>
                    <div x-data="firenzeiSelect({
                        options: [
                            {value: 'hourly', text: 'Cada hora', icon: '<i class=\"bi bi-clock text-blue-400\"></i>'},
                            {value: 'daily', text: 'Diario', icon: '<i class=\"bi bi-calendar-day text-green-400\"></i>'},
                            {value: 'weekly', text: 'Semanal', icon: '<i class=\"bi bi-calendar-week text-yellow-400\"></i>'},
                            {value: 'monthly', text: 'Mensual', icon: '<i class=\"bi bi-calendar-month text-purple-400\"></i>'},
                            {value: 'manual', text: 'Manual', icon: '<i class=\"bi bi-hand-index text-orange-400\"></i>'}
                        ],
                        placeholder: 'Seleccionar frecuencia',
                        name: 'backup_frequency',
                        id: 'backup_frequency',
                        value: 'daily',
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
                                class="relative w-full bg-white/20 border border-white/30 rounded-lg pl-3 pr-10 py-3 text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-colors duration-200"
                                :class="{
                                    'ring-2 ring-cyan-500 border-cyan-500': isOpen,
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
                                     class="cursor-pointer select-none relative py-3 px-4 hover:bg-cyan-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                     :class="{
                                         'bg-cyan-100 text-cyan-900': focusedIndex === index,
                                         'bg-cyan-50 text-cyan-800': selectedOption && selectedOption.value === option.value
                                     }">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <span x-show="option?.icon" x-html="option?.icon" class="mr-2"></span>
                                            <span x-text="option.text" class="text-gray-900"></span>
                                        </div>
                                        <span x-show="selectedOption && selectedOption.value === option.value" class="text-cyan-600">
                                            <i class="bi bi-check"></i>
                                        </span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
                
                <div>
                    <label class="block text-white font-semibold mb-2">Retención (días)</label>
                    <div x-data="firenzeiSelect({
                        options: [
                            {value: '7', text: '7 días'},
                            {value: '15', text: '15 días'},
                            {value: '30', text: '30 días'},
                            {value: '60', text: '60 días'},
                            {value: '90', text: '90 días'},
                            {value: '180', text: '6 meses'},
                            {value: '365', text: '1 año'},
                            {value: 'unlimited', text: 'Sin límite'}
                        ],
                        placeholder: 'Seleccionar retención',
                        name: 'retention_days',
                        id: 'retention_days',
                        value: '30',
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
                                class="relative w-full bg-white/20 border border-white/30 rounded-lg pl-3 pr-10 py-3 text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-transparent transition-colors duration-200"
                                :class="{
                                    'ring-2 ring-cyan-500 border-cyan-500': isOpen,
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
                                     class="cursor-pointer select-none relative py-3 px-4 hover:bg-cyan-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                     :class="{
                                         'bg-cyan-100 text-cyan-900': focusedIndex === index,
                                         'bg-cyan-50 text-cyan-800': selectedOption && selectedOption.value === option.value
                                     }">
                                    <div class="flex items-center justify-between">
                                        <span x-text="option.text" class="text-gray-900"></span>
                                        <span x-show="selectedOption && selectedOption.value === option.value" class="text-cyan-600">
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
                <input type="checkbox" id="auto_backup" class="text-cyan-500" checked>
                <label for="auto_backup" class="ml-2 text-white/70">
                    Backup automático
                </label>
            </div>

            <div class="flex items-center">
                <input type="checkbox" id="compress_backup" class="text-cyan-500" checked>
                <label for="compress_backup" class="ml-2 text-white/70">
                    Comprimir backups
                </label>
            </div>

            <div class="flex justify-end">
                <button type="submit" 
                        class="bg-cyan-500 hover:bg-cyan-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200">
                    <i class="bi bi-save mr-2"></i>
                    Guardar Configuración de Backup
                </button>
            </div>
        </form>
    </div>
</div>
<?php $this->stop() ?>
