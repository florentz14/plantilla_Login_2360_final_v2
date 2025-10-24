<?php
$title = 'Custom Select Examples';
$active = 'examples';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>
        <div class="max-w-6xl mx-auto p-6 space-y-8">
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-8">Firenze Select Components</h1>
            <p class="text-gray-600 mb-8">Componentes select personalizados usando Alpine.js + TailwindCSS, inspirados en Headless UI</p>

        <!-- Single Select Basic -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold mb-4">Select Simple</h2>
            <div x-data="firenzeSelect({
                options: [
                    {value: 'mx', text: 'México', flag: '🇲🇽'},
                    {value: 'us', text: 'Estados Unidos', flag: '🇺🇸'},
                    {value: 'ca', text: 'Canadá', flag: '🇨🇦'},
                    {value: 'es', text: 'España', flag: '🇪🇸'},
                    {value: 'ar', text: 'Argentina', flag: '🇦🇷'}
                ],
                placeholder: 'Selecciona un país...',
                name: 'country',
                id: 'country-select'
            })" class="relative w-64">
                <!-- Button -->
                <button @click="toggle()" 
                        @keydown.arrow-down.prevent="open(); focusNext()"
                        @keydown.arrow-up.prevent="open(); focusPrev()" 
                        @keydown.enter.prevent="toggle()"
                        @keydown.escape="close()"
                        :class="{
                            'firenze-select-button': true,
                            'open': isOpen,
                            'disabled': disabled
                        }"
                        :disabled="disabled">
                    <span class="flex items-center">
                        <span x-show="selectedOption" x-text="selectedOption?.flag" class="mr-2"></span>
                        <span x-text="selectedOption ? selectedOption.text : placeholder"
                              :class="{'text-gray-400': !selectedOption, 'text-gray-900': selectedOption}"></span>
                    </span>
                    <span class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none">
                        <svg class="firenze-select-arrow" :class="{'rotated': isOpen}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </button>

                <!-- Hidden input for form submission -->
                <input type="hidden" :name="name" :value="selectedOption ? selectedOption.value : ''" />

                <!-- Dropdown -->
                <div x-show="isOpen" 
                     x-transition:enter="firenze-select-enter"
                     x-transition:enter-start="firenze-select-enter-start"
                     x-transition:enter-end="firenze-select-enter-end"
                     x-transition:leave="firenze-select-leave"
                     x-transition:leave-start="firenze-select-leave-start"
                     x-transition:leave-end="firenze-select-leave-end"
                     @click.away="close()"
                     class="firenze-select-dropdown firenze-select-scrollbar">
                    <template x-for="(option, index) in filteredOptions" :key="option.value">
                        <div @click="select(option)" 
                             @mouseenter="focusedIndex = index" 
                             :class="{
                                 'firenze-select-option': true,
                                 'focused': focusedIndex === index,
                                 'selected': selectedOption && selectedOption.value === option.value
                             }">
                            <div class="flex items-center">
                                <span x-text="option.flag" class="mr-2"></span>
                                <span x-text="option.text" class="block truncate font-normal"></span>
                            </div>
                            <span x-show="selectedOption && selectedOption.value === option.value"
                                  class="firenze-select-check">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                          clip-rule="evenodd" />
                                </svg>
                            </span>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Select with Search -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold mb-4">Select con Búsqueda</h2>
            <div x-data="firenzeSelect({
                options: [
                    {value: '1', text: 'JavaScript', icon: '⚡'},
                    {value: '2', text: 'Python', icon: '🐍'},
                    {value: '3', text: 'TypeScript', icon: '🔷'},
                    {value: '4', text: 'React', icon: '⚛️'},
                    {value: '5', text: 'Vue.js', icon: '💚'},
                    {value: '6', text: 'Angular', icon: '🅰️'},
                    {value: '7', text: 'Svelte', icon: '🧡'},
                    {value: '8', text: 'PHP', icon: '🐘'},
                    {value: '9', text: 'Java', icon: '☕'},
                    {value: '10', text: 'C#', icon: '⚪'}
                ],
                placeholder: 'Buscar tecnología...',
                searchable: true,
                name: 'technology',
                id: 'tech-select'
            })" class="relative w-80">
                <!-- Button/Input -->
                <div class="relative">
                    <input x-show="isOpen && searchable" 
                           x-model="search" 
                           @input="filterOptions()"
                           @keydown.arrow-down.prevent="focusNext()" 
                           @keydown.arrow-up.prevent="focusPrev()"
                           @keydown.enter.prevent="selectFocused()" 
                           @keydown.escape="close()"
                           x-ref="searchInput"
                           class="firenze-select-input"
                           :placeholder="placeholder" />
                    <button x-show="!isOpen || !searchable" 
                            @click="toggle()"
                            :class="{
                                'firenze-select-button': true,
                                'open': isOpen,
                                'disabled': disabled
                            }"
                            :disabled="disabled">
                        <span class="flex items-center">
                            <span x-show="selectedOption" x-text="selectedOption?.icon" class="mr-2"></span>
                            <span x-text="selectedOption ? selectedOption.text : placeholder"
                                  :class="{'text-gray-400': !selectedOption, 'text-gray-900': selectedOption}"></span>
                        </span>
                    </button>
                    <span class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none">
                        <svg class="firenze-select-arrow" :class="{'rotated': isOpen}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </div>

                <!-- Hidden input for form submission -->
                <input type="hidden" :name="name" :value="selectedOption ? selectedOption.value : ''" />

                <!-- Dropdown -->
                <div x-show="isOpen" 
                     x-transition:enter="firenze-select-enter"
                     x-transition:enter-start="firenze-select-enter-start"
                     x-transition:enter-end="firenze-select-enter-end"
                     x-transition:leave="firenze-select-leave"
                     x-transition:leave-start="firenze-select-leave-start"
                     x-transition:leave-end="firenze-select-leave-end"
                     @click.away="close()"
                     class="firenze-select-dropdown firenze-select-scrollbar">
                    <div x-show="filteredOptions.length === 0" class="firenze-select-empty">
                        No se encontraron resultados
                    </div>
                    <template x-for="(option, index) in filteredOptions" :key="option.value">
                        <div @click="select(option)" 
                             @mouseenter="focusedIndex = index" 
                             :class="{
                                 'firenze-select-option': true,
                                 'focused': focusedIndex === index,
                                 'selected': selectedOption && selectedOption.value === option.value
                             }">
                            <div class="flex items-center">
                                <span x-text="option.icon" class="mr-2"></span>
                                <span x-text="option.text" class="block truncate font-normal"></span>
                            </div>
                            <span x-show="selectedOption && selectedOption.value === option.value"
                                  class="firenze-select-check">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                          clip-rule="evenodd" />
                                </svg>
                            </span>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Multi Select -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold mb-4">Select Múltiple</h2>
            <div x-data="firenzeMultiSelect({
                options: [
                    {value: 'red', text: 'Rojo', color: 'bg-red-500'},
                    {value: 'blue', text: 'Azul', color: 'bg-blue-500'},
                    {value: 'green', text: 'Verde', color: 'bg-green-500'},
                    {value: 'yellow', text: 'Amarillo', color: 'bg-yellow-500'},
                    {value: 'purple', text: 'Morado', color: 'bg-purple-500'},
                    {value: 'pink', text: 'Rosa', color: 'bg-pink-500'},
                    {value: 'orange', text: 'Naranja', color: 'bg-orange-500'}
                ],
                placeholder: 'Selecciona colores...',
                name: 'colors',
                id: 'colors-select',
                maxSelections: 5
            })" class="relative w-96">
                <!-- Container -->
                <div :class="{
                    'firenze-multi-select': true,
                    'disabled': disabled
                }" :disabled="disabled">
                    <!-- Selected items -->
                    <div class="flex flex-wrap gap-1 p-2">
                        <template x-for="item in selectedOptions" :key="item.value">
                            <span class="firenze-multi-select-tag">
                                <span class="w-2 h-2 rounded-full mr-1" :class="item.color"></span>
                                <span x-text="item.text"></span>
                                <button @click="remove(item)" class="firenze-multi-select-tag-remove">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                              d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                              clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                            </span>
                        </template>
                        <!-- Input -->
                        <input @click="open()" 
                               @focus="open()" 
                               @keydown.arrow-down.prevent="focusNext()"
                               @keydown.arrow-up.prevent="focusPrev()" 
                               @keydown.enter.prevent="selectFocused()"
                               @keydown.escape="close()" 
                               @keydown.backspace="handleBackspace()"
                               :placeholder="selectedOptions.length === 0 ? placeholder : ''"
                               class="firenze-multi-select-input" />
                    </div>
                    <!-- Dropdown arrow -->
                    <button @click="toggle()" class="firenze-multi-select-arrow">
                        <svg class="firenze-select-arrow" :class="{'rotated': isOpen}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                </div>

                <!-- Hidden inputs for form submission -->
                <template x-for="(item, index) in selectedOptions" :key="item.value">
                    <input type="hidden" :name="name + '[]'" :value="item.value" />
                </template>

                <!-- Dropdown -->
                <div x-show="isOpen" 
                     x-transition:enter="firenze-select-enter"
                     x-transition:enter-start="firenze-select-enter-start"
                     x-transition:enter-end="firenze-select-enter-end"
                     x-transition:leave="firenze-select-leave"
                     x-transition:leave-start="firenze-select-leave-start"
                     x-transition:leave-end="firenze-select-leave-end"
                     @click.away="close()"
                     class="firenze-select-dropdown firenze-select-scrollbar">
                    <template x-for="(option, index) in availableOptions" :key="option.value">
                        <div @click="select(option)" 
                             @mouseenter="focusedIndex = index" 
                             :class="{
                                 'firenze-select-option': true,
                                 'focused': focusedIndex === index
                             }">
                            <div class="flex items-center">
                                <span class="w-3 h-3 rounded-full mr-2" :class="option.color"></span>
                                <span x-text="option.text" class="block truncate font-normal"></span>
                            </div>
                        </div>
                    </template>
                    <div x-show="availableOptions.length === 0" class="firenze-select-empty">
                        No hay más opciones disponibles
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Example -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold mb-4">Ejemplo en Formulario</h2>
            <form class="space-y-4" @submit.prevent="console.log('Form submitted')">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">País</label>
                        <div x-data="firenzeSelect({
                            options: [
                                {value: 'mx', text: 'México', flag: '🇲🇽'},
                                {value: 'us', text: 'Estados Unidos', flag: '🇺🇸'},
                                {value: 'ca', text: 'Canadá', flag: '🇨🇦'}
                            ],
                            placeholder: 'Selecciona un país...',
                            name: 'country',
                            required: true
                        })" class="relative">
                            <!-- Button -->
                            <button @click="toggle()" 
                                    @keydown.arrow-down.prevent="open(); focusNext()"
                                    @keydown.arrow-up.prevent="open(); focusPrev()" 
                                    @keydown.enter.prevent="toggle()"
                                    @keydown.escape="close()"
                                    :class="{
                                        'firenze-select-button': true,
                                        'open': isOpen
                                    }">
                                <span class="flex items-center">
                                    <span x-show="selectedOption" x-text="selectedOption?.flag" class="mr-2"></span>
                                    <span x-text="selectedOption ? selectedOption.text : placeholder"
                                          :class="{'text-gray-400': !selectedOption, 'text-gray-900': selectedOption}"></span>
                                </span>
                                <span class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none">
                                    <svg class="firenze-select-arrow" :class="{'rotated': isOpen}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </span>
                            </button>
                            <input type="hidden" :name="name" :value="selectedOption ? selectedOption.value : ''" />
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tecnologías</label>
                        <div x-data="firenzeMultiSelect({
                            options: [
                                {value: 'js', text: 'JavaScript', icon: '⚡'},
                                {value: 'py', text: 'Python', icon: '🐍'},
                                {value: 'php', text: 'PHP', icon: '🐘'}
                            ],
                            placeholder: 'Selecciona tecnologías...',
                            name: 'technologies'
                        })" class="relative">
                            <!-- Container -->
                            <div class="firenze-multi-select">
                                <!-- Selected items -->
                                <div class="flex flex-wrap gap-1 p-2">
                                    <template x-for="item in selectedOptions" :key="item.value">
                                        <span class="firenze-multi-select-tag">
                                            <span x-text="item.icon" class="mr-1"></span>
                                            <span x-text="item.text"></span>
                                            <button @click="remove(item)" class="firenze-multi-select-tag-remove">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                          d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                          clip-rule="evenodd"></path>
                                                </svg>
                                            </button>
                                        </span>
                                    </template>
                                    <!-- Input -->
                                    <input @click="open()" 
                                           @focus="open()" 
                                           @keydown.arrow-down.prevent="focusNext()"
                                           @keydown.arrow-up.prevent="focusPrev()" 
                                           @keydown.enter.prevent="selectFocused()"
                                           @keydown.escape="close()" 
                                           @keydown.backspace="handleBackspace()"
                                           :placeholder="selectedOptions.length === 0 ? placeholder : ''"
                                           class="firenze-multi-select-input" />
                                </div>
                                <!-- Dropdown arrow -->
                                <button @click="toggle()" class="firenze-multi-select-arrow">
                                    <svg class="firenze-select-arrow" :class="{'rotated': isOpen}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancelar
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Enviar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $this->end('main_content'); ?>
