<?php
/**
 * Configuración de Email
 */
?>

<?php $this->layout('layouts/main', [
    'title' => $title ?? 'Configuración de Email',
    'headerTitle' => 'Configuración de Email',
    'headerDescription' => 'Gestiona la configuración de correo electrónico del sistema',
    'showBreadcrumb' => true
]) ?>

<?php $this->start('main_content') ?>
<div class="space-y-8">
    <!-- Configuración de Email -->
    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl">
        <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
            <i class="bi bi-envelope text-green-400 mr-3"></i>
            Configuración de Email
        </h2>
        
        <form class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-white font-semibold mb-2">Servidor SMTP</label>
                    <div x-data="firenzeiSelect({
                        options: [
                            {value: 'smtp.gmail.com', text: 'Gmail (smtp.gmail.com)'},
                            {value: 'smtp.outlook.com', text: 'Outlook (smtp.outlook.com)'},
                            {value: 'smtp.yahoo.com', text: 'Yahoo (smtp.yahoo.com)'},
                            {value: 'smtp.mailgun.org', text: 'Mailgun (smtp.mailgun.org)'},
                            {value: 'smtp.sendgrid.net', text: 'SendGrid (smtp.sendgrid.net)'},
                            {value: 'custom', text: 'Servidor personalizado'}
                        ],
                        placeholder: 'Seleccionar servidor SMTP',
                        name: 'smtp_host',
                        id: 'smtp_host',
                        value: 'smtp.gmail.com',
                        searchable: true,
                        clearable: false,
                        fuzzySearch: true,
                        fuseThreshold: 0.3,
                        searchKeys: ['text', 'value'],
                        allowCreate: true,
                        createText: 'Usar servidor personalizado: {search}'
                    })" class="relative">
                        <!-- Button -->
                        <button @click.prevent="toggle()" 
                                @keydown.arrow-down.prevent="open(); focusNext()"
                                @keydown.arrow-up.prevent="open(); focusPrev()" 
                                @keydown.enter.prevent="toggle()"
                                @keydown.escape="close()"
                                class="relative w-full bg-white/20 border border-white/30 rounded-lg pl-3 pr-10 py-3 text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-colors duration-200"
                                :class="{
                                    'ring-2 ring-green-500 border-green-500': isOpen,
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
                                     class="cursor-pointer select-none relative py-3 px-4 hover:bg-green-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                     :class="{
                                         'bg-green-100 text-green-900': focusedIndex === index,
                                         'bg-green-50 text-green-800': selectedOption && selectedOption.value === option.value
                                     }">
                                    <div class="flex items-center justify-between">
                                        <span x-text="option.text" class="text-gray-900"></span>
                                        <span x-show="selectedOption && selectedOption.value === option.value" class="text-green-600">
                                            <i class="bi bi-check"></i>
                                        </span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
                
                <div>
                    <label class="block text-white font-semibold mb-2">Puerto</label>
                    <div x-data="firenzeiSelect({
                        options: [
                            {value: '587', text: '587 (TLS/STARTTLS)'},
                            {value: '465', text: '465 (SSL/TLS)'},
                            {value: '25', text: '25 (Sin cifrado)'},
                            {value: '2525', text: '2525 (Alternativo)'}
                        ],
                        placeholder: 'Seleccionar puerto',
                        name: 'smtp_port',
                        id: 'smtp_port',
                        value: '587',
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
                                class="relative w-full bg-white/20 border border-white/30 rounded-lg pl-3 pr-10 py-3 text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-colors duration-200"
                                :class="{
                                    'ring-2 ring-green-500 border-green-500': isOpen,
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
                                     class="cursor-pointer select-none relative py-3 px-4 hover:bg-green-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                     :class="{
                                         'bg-green-100 text-green-900': focusedIndex === index,
                                         'bg-green-50 text-green-800': selectedOption && selectedOption.value === option.value
                                     }">
                                    <div class="flex items-center justify-between">
                                        <span x-text="option.text" class="text-gray-900"></span>
                                        <span x-show="selectedOption && selectedOption.value === option.value" class="text-green-600">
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
                    <label class="block text-white font-semibold mb-2">Email de Envío</label>
                    <input type="email" 
                           value="noreply@novasolutions.com"
                           class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-lg text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                </div>
                
                <div>
                    <label class="block text-white font-semibold mb-2">Nombre del Remitente</label>
                    <input type="text" 
                           value="NovaSolutions"
                           class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-lg text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                </div>
            </div>

            <div class="flex items-center">
                <input type="checkbox" id="smtp_auth" class="text-green-500" checked>
                <label for="smtp_auth" class="ml-2 text-white/70">
                    Requerir autenticación SMTP
                </label>
            </div>

            <div class="flex items-center">
                <input type="checkbox" id="smtp_ssl" class="text-green-500" checked>
                <label for="smtp_ssl" class="ml-2 text-white/70">
                    Usar SSL/TLS
                </label>
            </div>

            <div class="flex justify-end">
                <button type="submit" 
                        class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200">
                    <i class="bi bi-save mr-2"></i>
                    Guardar Configuración de Email
                </button>
            </div>
        </form>
    </div>
</div>
<?php $this->stop() ?>
