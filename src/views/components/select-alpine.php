<?php
/**
 * Componente Select con Alpine.js
 * Versión mejorada del componente select con interactividad Alpine.js
 */

use App\Helpers\SelectHelper;

// Configuración por defecto
$defaultConfig = [
    'id' => 'alpine-select-' . uniqid(),
    'name' => 'alpine_select',
    'label' => 'Select con Alpine.js',
    'placeholder' => 'Seleccionar opción...',
    'options' => [
        ['value' => 'opcion1', 'label' => 'Opción 1'],
        ['value' => 'opcion2', 'label' => 'Opción 2'],
        ['value' => 'opcion3', 'label' => 'Opción 3']
    ],
    'searchable' => true,
    'clearable' => true,
    'multiple' => false
];

// Merge con configuración personalizada
$config = array_merge($defaultConfig, $config ?? []);
?>

<div x-data="selectComponent" 
     x-init="options = <?= json_encode($config['options']) ?>"
     class="select-alpine-component">
    
    <!-- Label -->
    <?php if ($config['label']): ?>
        <label for="<?= $this->e($config['id']) ?>" 
               class="block text-sm font-medium text-gray-700 mb-2">
            <?= $this->e($config['label']) ?>
            <?php if ($config['required'] ?? false): ?>
                <span class="text-red-500 ml-1">*</span>
            <?php endif; ?>
        </label>
    <?php endif; ?>
    
    <!-- Container del Select -->
    <div class="relative">
        
        <!-- Select Trigger -->
        <button type="button"
                @click="toggle()"
                @keydown.escape="open = false"
                @keydown.arrow-down="open = true"
                class="w-full px-3 py-2 text-left bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                :class="{ 'border-blue-500': open }"
                aria-haspopup="listbox"
                :aria-expanded="open">
            
            <!-- Valor seleccionado o placeholder -->
            <span x-text="selected ? selected.label : '<?= $this->e($config['placeholder']) ?>'"
                  :class="{ 'text-gray-500': !selected }"
                  class="block truncate"></span>
            
            <!-- Iconos -->
            <span class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none">
                <!-- Botón limpiar -->
                <button x-show="selected && <?= $config['clearable'] ? 'true' : 'false' ?>"
                        @click.stop="clearSelection()"
                        type="button"
                        class="text-gray-400 hover:text-gray-600 transition-colors mr-2">
                    <i class="bi bi-x-circle text-sm"></i>
                </button>
                
                <!-- Icono dropdown -->
                <i class="bi bi-chevron-down text-gray-400 text-sm transition-transform duration-200"
                   :class="{ 'rotate-180': open }"></i>
            </span>
        </button>
        
        <!-- Dropdown -->
        <div x-show="open"
             @click.away="open = false"
             x-transition:enter="transition ease-out duration-100"
             x-transition:enter-start="transform opacity-0 scale-95"
             x-transition:enter-end="transform opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-75"
             x-transition:leave-start="transform opacity-100 scale-100"
             x-transition:leave-end="transform opacity-0 scale-95"
             class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg max-h-60 overflow-auto"
             style="display: none;">
            
            <!-- Búsqueda -->
            <?php if ($config['searchable']): ?>
                <div class="p-2 border-b border-gray-200">
                    <input type="text"
                           x-model="search"
                           @input="filterOptions()"
                           placeholder="Buscar..."
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            <?php endif; ?>
            
            <!-- Opciones -->
            <div class="py-1">
                <template x-for="option in filteredOptions" :key="option.value">
                    <button type="button"
                            @click="select(option)"
                            class="w-full px-3 py-2 text-left text-sm hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition-colors"
                            :class="{ 'bg-blue-50 text-blue-700': selected && selected.value === option.value }">
                        <span x-text="option.label"></span>
                        
                        <!-- Checkmark para opción seleccionada -->
                        <span x-show="selected && selected.value === option.value"
                              class="absolute right-3 text-blue-600">
                            <i class="bi bi-check text-sm"></i>
                        </span>
                    </button>
                </template>
                
                <!-- Sin resultados -->
                <div x-show="filteredOptions.length === 0"
                     class="px-3 py-2 text-sm text-gray-500 text-center">
                    No se encontraron resultados
                </div>
            </div>
        </div>
        
        <!-- Input hidden para el formulario -->
        <input type="hidden"
               name="<?= $this->e($config['name']) ?>"
               :value="selected ? selected.value : ''">
    </div>
    
    <!-- Mensajes de ayuda -->
    <?php if ($config['help_text'] ?? false): ?>
        <p class="mt-2 text-sm text-gray-500">
            <?= $this->e($config['help_text']) ?>
        </p>
    <?php endif; ?>
    
    <!-- Mensaje de error -->
    <div x-show="error"
         x-text="error"
         class="mt-2 text-sm text-red-600 flex items-center">
        <i class="bi bi-exclamation-circle mr-1"></i>
    </div>
</div>

<!-- CSS adicional para el componente -->
<style>
.select-alpine-component .bi {
    font-size: 0.875rem;
}

.select-alpine-component button:focus {
    outline: none;
}

.select-alpine-component [x-cloak] {
    display: none !important;
}
</style>
