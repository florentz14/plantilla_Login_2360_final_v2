<?php
/**
 * Componente de Select totalmente genérico y reutilizable
 * Compatible con cualquier módulo del sistema
 * 
 * @param array $config Configuración del select
 * @param array $options Opciones adicionales
 */

// Configuración por defecto completamente genérica
$defaultConfig = [
    // Identificación
    'id' => 'generic-select-' . uniqid(),
    'name' => 'select',
    'module' => 'generic',
    
    // Configuración básica
    'label' => null,
    'placeholder' => 'Seleccionar opción...',
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    
    // Configuración de datos
    'value' => null,
    'options' => [],
    'groups' => [], // Para opciones agrupadas
    'multiple' => false,
    'clearable' => false,
    'searchable' => false,
    
    // Apariencia y estilo
    'size' => 'default', // sm, default, lg
    'variant' => 'default', // default, outlined, filled, minimal
    'color' => 'primary', // primary, secondary, success, warning, error
    'rounded' => true,
    'shadow' => true,
    'full_width' => true,
    
    // Estados y mensajes
    'loading' => false,
    'error' => null,
    'help_text' => null,
    'success' => false,
    
    // Configuración de búsqueda
    'search_placeholder' => 'Buscar...',
    'no_results_text' => 'No se encontraron resultados',
    'search_threshold' => 5, // Mínimo de caracteres para activar búsqueda
    
    // Configuración de opciones
    'option_value_key' => 'value',
    'option_label_key' => 'label',
    'option_disabled_key' => 'disabled',
    'option_group_key' => 'group',
    
    // Configuración de validación
    'validation' => [
        'required' => false,
        'min_selections' => null,
        'max_selections' => null,
        'custom_rules' => []
    ],
    
    // Configuración de eventos
    'on_change' => null,
    'on_open' => null,
    'on_close' => null,
    'on_search' => null,
    
    // Configuración de accesibilidad
    'aria_label' => null,
    'aria_describedby' => null,
    'aria_required' => false,
    
    // Configuración avanzada
    'allow_create' => false, // Permitir crear nuevas opciones
    'create_text' => 'Crear nueva opción',
    'loading_text' => 'Cargando...',
    'clear_text' => 'Limpiar selección',
    'select_all_text' => 'Seleccionar todo',
    'deselect_all_text' => 'Deseleccionar todo'
];

// Merge con configuración personalizada
$config = array_merge($defaultConfig, $config ?? []);
$options = array_merge([
    'csrf_token' => csrf_token(),
    'base_url' => '/',
    'ajax_url' => null
], $options ?? []);

// Generar clases CSS dinámicamente
$sizeClasses = [
    'sm' => 'h-8 text-xs px-2 py-1',
    'default' => 'h-10 text-sm px-3 py-2',
    'lg' => 'h-12 text-base px-4 py-3'
];

$variantClasses = [
    'default' => 'border border-gray-300 bg-white',
    'outlined' => 'border-2 border-gray-300 bg-transparent',
    'filled' => 'border-0 bg-gray-100',
    'minimal' => 'border-0 bg-transparent border-b border-gray-300'
];

$colorClasses = [
    'primary' => 'focus:border-blue-500 focus:ring-blue-500',
    'secondary' => 'focus:border-gray-500 focus:ring-gray-500',
    'success' => 'focus:border-green-500 focus:ring-green-500',
    'warning' => 'focus:border-yellow-500 focus:ring-yellow-500',
    'error' => 'focus:border-red-500 focus:ring-red-500'
];

$baseClasses = [
    'block w-full transition-colors duration-200',
    'focus:outline-none focus:ring-2 focus:ring-opacity-50',
    'disabled:opacity-50 disabled:cursor-not-allowed',
    'readonly:bg-gray-50 readonly:cursor-default'
];

if ($config['rounded']) $baseClasses[] = 'rounded-md';
if ($config['shadow']) $baseClasses[] = 'shadow-sm';

$selectClasses = array_merge(
    $baseClasses,
    [$sizeClasses[$config['size']]],
    [$variantClasses[$config['variant']]],
    [$colorClasses[$config['color']]]
);

// Generar ID único si no se proporciona
$selectId = $config['id'];
$labelId = $selectId . '-label';
$helpId = $selectId . '-help';
$errorId = $selectId . '-error';

// Configurar aria attributes
$ariaAttributes = [];
if ($config['aria_label']) $ariaAttributes['aria-label'] = $config['aria_label'];
if ($config['aria_describedby']) $ariaAttributes['aria-describedby'] = $config['aria_describedby'];
if ($config['required']) $ariaAttributes['aria-required'] = 'true';
if ($config['error']) $ariaAttributes['aria-invalid'] = 'true';
?>

<div class="select-component" data-select-id="<?= $this->e($selectId) ?>">
    
    <!-- Label -->
    <?php if ($config['label']): ?>
        <label for="<?= $this->e($selectId) ?>" 
               id="<?= $this->e($labelId) ?>"
               class="block text-sm font-medium text-gray-700 mb-2">
            <?= $this->e($config['label']) ?>
            <?php if ($config['required']): ?>
                <span class="text-red-500 ml-1">*</span>
            <?php endif; ?>
        </label>
    <?php endif; ?>
    
    <!-- Container del Select -->
    <div class="relative">
        
        <!-- Select Principal -->
        <select id="<?= $this->e($selectId) ?>" 
                name="<?= $this->e($config['name']) ?><?= $config['multiple'] ? '[]' : '' ?>"
                class="<?= implode(' ', $selectClasses) ?>"
                <?= $config['required'] ? 'required' : '' ?>
                <?= $config['disabled'] ? 'disabled' : '' ?>
                <?= $config['readonly'] ? 'readonly' : '' ?>
                <?= $config['multiple'] ? 'multiple' : '' ?>
                <?= $config['searchable'] ? 'data-searchable="true"' : '' ?>
                <?= $config['clearable'] ? 'data-clearable="true"' : '' ?>
                <?= $config['allow_create'] ? 'data-allow-create="true"' : '' ?>
                data-module="<?= $this->e($config['module']) ?>"
                <?php foreach ($ariaAttributes as $attr => $value): ?>
                    <?= $attr ?>="<?= $this->e($value) ?>"
                <?php endforeach; ?>>
            
            <!-- Placeholder -->
            <?php if (!$config['multiple'] && $config['placeholder']): ?>
                <option value="" <?= $config['value'] === null || $config['value'] === '' ? 'selected' : '' ?> disabled>
                    <?= $this->e($config['placeholder']) ?>
                </option>
            <?php endif; ?>
            
            <!-- Opciones simples -->
            <?php if (!empty($config['options']) && empty($config['groups'])): ?>
                <?php foreach ($config['options'] as $option): ?>
                    <?php
                    $value = is_array($option) ? $option[$config['option_value_key']] : $option;
                    $label = is_array($option) ? $option[$config['option_label_key']] : $option;
                    $disabled = is_array($option) && isset($option[$config['option_disabled_key']]) ? $option[$config['option_disabled_key']] : false;
                    $selected = false;
                    
                    if ($config['multiple']) {
                        $selected = is_array($config['value']) && in_array($value, $config['value']);
                    } else {
                        $selected = $config['value'] == $value;
                    }
                    ?>
                    <option value="<?= $this->e($value) ?>" 
                            <?= $selected ? 'selected' : '' ?>
                            <?= $disabled ? 'disabled' : '' ?>>
                        <?= $this->e($label) ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
            
            <!-- Opciones agrupadas -->
            <?php if (!empty($config['groups'])): ?>
                <?php foreach ($config['groups'] as $groupLabel => $groupOptions): ?>
                    <optgroup label="<?= $this->e($groupLabel) ?>">
                        <?php foreach ($groupOptions as $option): ?>
                            <?php
                            $value = is_array($option) ? $option[$config['option_value_key']] : $option;
                            $label = is_array($option) ? $option[$config['option_label_key']] : $option;
                            $disabled = is_array($option) && isset($option[$config['option_disabled_key']]) ? $option[$config['option_disabled_key']] : false;
                            $selected = false;
                            
                            if ($config['multiple']) {
                                $selected = is_array($config['value']) && in_array($value, $config['value']);
                            } else {
                                $selected = $config['value'] == $value;
                            }
                            ?>
                            <option value="<?= $this->e($value) ?>" 
                                    <?= $selected ? 'selected' : '' ?>
                                    <?= $disabled ? 'disabled' : '' ?>>
                                <?= $this->e($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </optgroup>
                <?php endforeach; ?>
            <?php endif; ?>
            
            <!-- Estado de carga -->
            <?php if ($config['loading']): ?>
                <option value="" disabled>
                    <?= $this->e($config['loading_text']) ?>
                </option>
            <?php endif; ?>
        </select>
        
        <!-- Iconos del Select -->
        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
            <?php if ($config['clearable'] && $config['value']): ?>
                <button type="button" 
                        class="select-clear-btn text-gray-400 hover:text-gray-600 transition-colors"
                        title="<?= $this->e($config['clear_text']) ?>">
                    <i class="bi bi-x-circle text-sm"></i>
                </button>
            <?php else: ?>
                <i class="bi bi-chevron-down text-gray-400 text-sm"></i>
            <?php endif; ?>
        </div>
        
        <!-- Indicador de búsqueda -->
        <?php if ($config['searchable']): ?>
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <i class="bi bi-search text-gray-400 text-sm"></i>
            </div>
        <?php endif; ?>
        
        <!-- Loading overlay -->
        <?php if ($config['loading']): ?>
            <div class="absolute inset-0 bg-white bg-opacity-75 flex items-center justify-center rounded-md">
                <div class="flex items-center space-x-2">
                    <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600"></div>
                    <span class="text-xs text-gray-600"><?= $this->e($config['loading_text']) ?></span>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Mensajes de ayuda y error -->
    <div class="mt-2">
        <?php if ($config['error']): ?>
            <p id="<?= $this->e($errorId) ?>" class="text-sm text-red-600 flex items-center">
                <i class="bi bi-exclamation-circle mr-1"></i>
                <?= $this->e($config['error']) ?>
            </p>
        <?php elseif ($config['success']): ?>
            <p class="text-sm text-green-600 flex items-center">
                <i class="bi bi-check-circle mr-1"></i>
                <?= $this->e($config['success']) ?>
            </p>
        <?php elseif ($config['help_text']): ?>
            <p id="<?= $this->e($helpId) ?>" class="text-sm text-gray-500">
                <?= $this->e($config['help_text']) ?>
            </p>
        <?php endif; ?>
    </div>
    
    <!-- Select personalizado para búsqueda (opcional) -->
    <?php if ($config['searchable'] && !$config['multiple']): ?>
        <div id="<?= $this->e($selectId) ?>-custom" class="hidden">
            <div class="relative">
                <input type="text" 
                       class="select-search-input w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="<?= $this->e($config['search_placeholder']) ?>">
                <div class="select-options-dropdown absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg max-h-60 overflow-auto hidden">
                    <!-- Opciones se cargan dinámicamente -->
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- JavaScript del componente -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectId = '<?= $this->e($selectId) ?>';
    const selectElement = document.getElementById(selectId);
    const selectComponent = document.querySelector(`[data-select-id="${selectId}"]`);
    
    if (!selectElement || !selectComponent) return;
    
    // Configuración del componente
    const config = {
        id: selectId,
        module: selectElement.dataset.module,
        searchable: selectElement.dataset.searchable === 'true',
        clearable: selectElement.dataset.clearable === 'true',
        allowCreate: selectElement.dataset.allowCreate === 'true',
        multiple: selectElement.hasAttribute('multiple'),
        ajaxUrl: '<?= $this->e($options['ajax_url'] ?? '') ?>',
        csrfToken: '<?= $this->e($options['csrf_token'] ?? '') ?>'
    };
    
    // Inicializar funcionalidades
    <?php if ($config['searchable']): ?>
        initSearchableSelect(selectElement, config);
    <?php endif; ?>
    
    <?php if ($config['clearable']): ?>
        initClearableSelect(selectElement, config);
    <?php endif; ?>
    
    <?php if ($config['allow_create']): ?>
        initCreatableSelect(selectElement, config);
    <?php endif; ?>
    
    // Eventos generales
    initSelectEvents(selectElement, config);
});

// Funciones de inicialización
<?php if ($config['searchable']): ?>
function initSearchableSelect(select, config) {
    const customSelect = document.getElementById(config.id + '-custom');
    const searchInput = customSelect.querySelector('.select-search-input');
    const optionsDropdown = customSelect.querySelector('.select-options-dropdown');
    
    // Mostrar select personalizado en lugar del nativo
    select.style.display = 'none';
    customSelect.classList.remove('hidden');
    
    // Configurar búsqueda
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            searchOptions(this.value, optionsDropdown, config);
        }, 300);
    });
    
    // Mostrar opciones al hacer focus
    searchInput.addEventListener('focus', function() {
        loadOptions(optionsDropdown, config);
    });
    
    // Ocultar opciones al hacer blur
    searchInput.addEventListener('blur', function() {
        setTimeout(() => {
            optionsDropdown.classList.add('hidden');
        }, 200);
    });
}

function searchOptions(query, dropdown, config) {
    if (query.length < config.searchThreshold) {
        loadOptions(dropdown, config);
        return;
    }
    
    // Aquí implementarías la lógica de búsqueda
    // Por ahora, filtramos las opciones existentes
    const options = dropdown.querySelectorAll('.select-option');
    options.forEach(option => {
        const text = option.textContent.toLowerCase();
        if (text.includes(query.toLowerCase())) {
            option.style.display = 'block';
        } else {
            option.style.display = 'none';
        }
    });
}

function loadOptions(dropdown, config) {
    if (dropdown.children.length > 0) return; // Ya están cargadas
    
    const originalSelect = document.getElementById(config.id);
    const options = originalSelect.querySelectorAll('option');
    
    options.forEach(option => {
        if (option.value === '' || option.disabled) return;
        
        const optionDiv = document.createElement('div');
        optionDiv.className = 'select-option px-3 py-2 hover:bg-gray-100 cursor-pointer';
        optionDiv.textContent = option.textContent;
        optionDiv.dataset.value = option.value;
        
        optionDiv.addEventListener('click', function() {
            selectOption(this, config);
        });
        
        dropdown.appendChild(optionDiv);
    });
    
    dropdown.classList.remove('hidden');
}

function selectOption(optionElement, config) {
    const value = optionElement.dataset.value;
    const text = optionElement.textContent;
    
    // Actualizar el select original
    const originalSelect = document.getElementById(config.id);
    originalSelect.value = value;
    
    // Actualizar el input de búsqueda
    const searchInput = document.querySelector(`#${config.id}-custom .select-search-input`);
    searchInput.value = text;
    
    // Ocultar dropdown
    const dropdown = optionElement.parentElement;
    dropdown.classList.add('hidden');
    
    // Disparar evento change
    originalSelect.dispatchEvent(new Event('change', { bubbles: true }));
}
<?php endif; ?>

<?php if ($config['clearable']): ?>
function initClearableSelect(select, config) {
    const clearBtn = select.parentElement.querySelector('.select-clear-btn');
    
    if (clearBtn) {
        clearBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            select.value = '';
            select.dispatchEvent(new Event('change', { bubbles: true }));
            
            // Actualizar input de búsqueda si existe
            const searchInput = document.querySelector(`#${config.id}-custom .select-search-input`);
            if (searchInput) {
                searchInput.value = '';
            }
        });
    }
}
<?php endif; ?>

<?php if ($config['allow_create']): ?>
function initCreatableSelect(select, config) {
    const searchInput = document.querySelector(`#${config.id}-custom .select-search-input`);
    const dropdown = document.querySelector(`#${config.id}-custom .select-options-dropdown`);
    
    if (searchInput && dropdown) {
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const value = this.value.trim();
                
                if (value && !optionExists(value, select)) {
                    createNewOption(value, select, config);
                }
            }
        });
    }
}

function optionExists(text, select) {
    const options = select.querySelectorAll('option');
    return Array.from(options).some(option => 
        option.textContent.toLowerCase() === text.toLowerCase()
    );
}

function createNewOption(text, select, config) {
    // Crear nueva opción
    const newOption = document.createElement('option');
    newOption.value = text;
    newOption.textContent = text;
    select.appendChild(newOption);
    
    // Seleccionar la nueva opción
    select.value = text;
    
    // Actualizar UI
    const searchInput = document.querySelector(`#${config.id}-custom .select-search-input`);
    if (searchInput) {
        searchInput.value = text;
    }
    
    // Disparar evento
    select.dispatchEvent(new Event('change', { bubbles: true }));
    
    // Aquí podrías enviar una petición AJAX para guardar la nueva opción
    if (config.ajaxUrl) {
        saveNewOption(text, config);
    }
}

function saveNewOption(text, config) {
    fetch(config.ajaxUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': config.csrfToken
        },
        body: JSON.stringify({
            action: 'create_option',
            text: text,
            module: config.module
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('Opción creada exitosamente');
        }
    })
    .catch(error => {
        console.error('Error al crear opción:', error);
    });
}
<?php endif; ?>

function initSelectEvents(select, config) {
    // Evento change
    select.addEventListener('change', function() {
        // Validación
        validateSelect(this, config);
        
        // Callback personalizado si existe
        if (window['onSelectChange_' + config.id]) {
            window['onSelectChange_' + config.id](this.value, this);
        }
    });
    
    // Evento focus
    select.addEventListener('focus', function() {
        this.parentElement.classList.add('ring-2', 'ring-blue-500');
        
        if (window['onSelectFocus_' + config.id]) {
            window['onSelectFocus_' + config.id](this);
        }
    });
    
    // Evento blur
    select.addEventListener('blur', function() {
        this.parentElement.classList.remove('ring-2', 'ring-blue-500');
        
        if (window['onSelectBlur_' + config.id]) {
            window['onSelectBlur_' + config.id](this);
        }
    });
}

function validateSelect(select, config) {
    const validation = config.validation || {};
    let isValid = true;
    let errorMessage = '';
    
    // Validación requerida
    if (validation.required && !select.value) {
        isValid = false;
        errorMessage = 'Este campo es requerido';
    }
    
    // Validación de selecciones mínimas
    if (validation.min_selections && config.multiple) {
        const selectedCount = select.selectedOptions.length;
        if (selectedCount < validation.min_selections) {
            isValid = false;
            errorMessage = `Debe seleccionar al menos ${validation.min_selections} opciones`;
        }
    }
    
    // Validación de selecciones máximas
    if (validation.max_selections && config.multiple) {
        const selectedCount = select.selectedOptions.length;
        if (selectedCount > validation.max_selections) {
            isValid = false;
            errorMessage = `Puede seleccionar máximo ${validation.max_selections} opciones`;
        }
    }
    
    // Actualizar UI de validación
    updateValidationUI(select, isValid, errorMessage);
    
    return isValid;
}

function updateValidationUI(select, isValid, errorMessage) {
    const container = select.closest('.select-component');
    const errorElement = container.querySelector('.text-red-600');
    
    // Remover clases de validación anteriores
    select.classList.remove('border-red-500', 'border-green-500');
    
    if (isValid) {
        select.classList.add('border-green-500');
        if (errorElement) errorElement.remove();
    } else {
        select.classList.add('border-red-500');
        
        if (!errorElement) {
            const errorDiv = document.createElement('p');
            errorDiv.className = 'text-sm text-red-600 flex items-center mt-2';
            errorDiv.innerHTML = `<i class="bi bi-exclamation-circle mr-1"></i>${errorMessage}`;
            container.appendChild(errorDiv);
        } else {
            errorElement.innerHTML = `<i class="bi bi-exclamation-circle mr-1"></i>${errorMessage}`;
        }
    }
}
</script>
