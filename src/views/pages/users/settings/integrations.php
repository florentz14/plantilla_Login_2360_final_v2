<?php
/**
 * Configuración de Integraciones
 */
?>

<?php $this->layout('layouts/main', [
    'title' => $title ?? 'Integraciones',
    'headerTitle' => 'Integraciones',
    'headerDescription' => 'Gestiona las integraciones del sistema',
    'showBreadcrumb' => true
]) ?>

<?php $this->start('main_content') ?>
<div class="space-y-8">
    <!-- Configuración de Integraciones -->
    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl">
        <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
            <i class="bi bi-plug text-orange-400 mr-3"></i>
            Integraciones
        </h2>
        
        <form class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-white font-semibold mb-2">Tipo de Integración</label>
                    <div x-data="firenzeiSelect({
                        options: [
                            {value: 'analytics', text: 'Analytics', icon: '<i class=\"bi bi-graph-up text-blue-400\"></i>'},
                            {value: 'payments', text: 'Pagos', icon: '<i class=\"bi bi-credit-card text-green-400\"></i>'},
                            {value: 'communication', text: 'Comunicación', icon: '<i class=\"bi bi-chat-dots text-purple-400\"></i>'},
                            {value: 'storage', text: 'Almacenamiento', icon: '<i class=\"bi bi-cloud text-cyan-400\"></i>'},
                            {value: 'monitoring', text: 'Monitoreo', icon: '<i class=\"bi bi-shield-check text-red-400\"></i>'}
                        ],
                        placeholder: 'Seleccionar tipo de integración',
                        name: 'integration_type',
                        id: 'integration_type',
                        value: 'analytics',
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
                                class="relative w-full bg-white/20 border border-white/30 rounded-lg pl-3 pr-10 py-3 text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-colors duration-200"
                                :class="{
                                    'ring-2 ring-orange-500 border-orange-500': isOpen,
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
                                     class="cursor-pointer select-none relative py-3 px-4 hover:bg-orange-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                     :class="{
                                         'bg-orange-100 text-orange-900': focusedIndex === index,
                                         'bg-orange-50 text-orange-800': selectedOption && selectedOption.value === option.value
                                     }">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <span x-show="option?.icon" x-html="option?.icon" class="mr-2"></span>
                                            <span x-text="option.text" class="text-gray-900"></span>
                                        </div>
                                        <span x-show="selectedOption && selectedOption.value === option.value" class="text-orange-600">
                                            <i class="bi bi-check"></i>
                                        </span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
                
                <div>
                    <label class="block text-white font-semibold mb-2">Estado de Integración</label>
                    <div x-data="firenzeiSelect({
                        options: [
                            {value: 'active', text: 'Activa', icon: '<i class=\"bi bi-check-circle text-green-400\"></i>'},
                            {value: 'inactive', text: 'Inactiva', icon: '<i class=\"bi bi-x-circle text-red-400\"></i>'},
                            {value: 'pending', text: 'Pendiente', icon: '<i class=\"bi bi-clock text-yellow-400\"></i>'},
                            {value: 'error', text: 'Error', icon: '<i class=\"bi bi-exclamation-triangle text-orange-400\"></i>'}
                        ],
                        placeholder: 'Seleccionar estado',
                        name: 'integration_status',
                        id: 'integration_status',
                        value: 'active',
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
                                class="relative w-full bg-white/20 border border-white/30 rounded-lg pl-3 pr-10 py-3 text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-colors duration-200"
                                :class="{
                                    'ring-2 ring-orange-500 border-orange-500': isOpen,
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
                                     class="cursor-pointer select-none relative py-3 px-4 hover:bg-orange-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                     :class="{
                                         'bg-orange-100 text-orange-900': focusedIndex === index,
                                         'bg-orange-50 text-orange-800': selectedOption && selectedOption.value === option.value
                                     }">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <span x-show="option?.icon" x-html="option?.icon" class="mr-2"></span>
                                            <span x-text="option.text" class="text-gray-900"></span>
                                        </div>
                                        <span x-show="selectedOption && selectedOption.value === option.value" class="text-orange-600">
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
                <h3 class="text-lg font-semibold text-white mb-4">Integraciones Disponibles</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-center p-4 bg-white/10 rounded-lg">
                        <input type="checkbox" id="google_analytics" class="text-orange-500">
                        <label for="google_analytics" class="ml-3 text-white/70 flex items-center">
                            <i class="bi bi-graph-up mr-2 text-blue-400"></i>
                            Google Analytics
                        </label>
                    </div>

                    <div class="flex items-center p-4 bg-white/10 rounded-lg">
                        <input type="checkbox" id="facebook_pixel" class="text-orange-500">
                        <label for="facebook_pixel" class="ml-3 text-white/70 flex items-center">
                            <i class="bi bi-facebook mr-2 text-blue-600"></i>
                            Facebook Pixel
                        </label>
                    </div>

                    <div class="flex items-center p-4 bg-white/10 rounded-lg">
                        <input type="checkbox" id="stripe" class="text-orange-500">
                        <label for="stripe" class="ml-3 text-white/70 flex items-center">
                            <i class="bi bi-credit-card mr-2 text-green-400"></i>
                            Stripe (Pagos)
                        </label>
                    </div>

                    <div class="flex items-center p-4 bg-white/10 rounded-lg">
                        <input type="checkbox" id="slack" class="text-orange-500">
                        <label for="slack" class="ml-3 text-white/70 flex items-center">
                            <i class="bi bi-slack mr-2 text-purple-400"></i>
                            Slack
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" 
                        class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200">
                    <i class="bi bi-save mr-2"></i>
                    Guardar Configuración de Integraciones
                </button>
            </div>
        </form>
    </div>
</div>
<?php $this->stop() ?>
