<?php
$title = 'Editar Rol';
$active = 'roles';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>
<div class="">
    <!-- Header -->
    <div class="mb-8 bg-gradient-to-r from-blue-600 to-indigo-700 rounded-lg p-6 shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Editar Rol</h1>
                <p class="text-blue-100 mt-2">Modifica la información del rol</p>
                <!-- Breadcrumb Manual -->
                <div class="flex items-center text-sm text-blue-200 mt-4">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Roles', 'url' => '/roles'],
                        ['text' => 'Editar', 'url' => null]
                    ]) ?>
                </div>
            </div>
            <a href="<?= url('/roles') ?>" class="bg-white hover:bg-gray-100 text-blue-600 px-6 py-3 rounded-lg font-medium flex items-center transition-colors shadow-md">
                <i class="bi bi-arrow-left mr-2"></i>
                Volver a Roles
            </a>
        </div>
    </div>
    
    <form action="<?= url('/roles/' . $role->id) ?>" method="POST" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <input type="hidden" name="_method" value="PUT">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        
        <?php if (isset($errors) && !empty($errors)): ?>
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg" role="alert">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="bi bi-exclamation-triangle text-red-400"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Por favor corrige los siguientes errores:</h3>
                        <div class="mt-2 text-sm text-red-700">
                            <ul class="list-disc list-inside space-y-1">
                                <?php foreach ($errors as $field => $fieldErrors): ?>
                                    <?php if (is_array($fieldErrors)): ?>
                                        <?php foreach ($fieldErrors as $error): ?>
                                            <li><?= e($error) ?></li>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <li><?= e($fieldErrors) ?></li>
                                    <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Nombre del Rol -->
            <div>
                <label for="nombre" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-person-badge mr-1"></i>Nombre del Rol <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nombre" id="nombre" value="<?= e(old('nombre', $role->nombre)) ?>" 
                       class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                       style="background-color: #ffffff !important; color: #1f2937 !important; opacity: 1 !important;"
                       placeholder="Ej: Administrador de Ventas"
                       required>
                <p class="mt-1 text-xs text-gray-500">Nombre descriptivo y claro del rol</p>
            </div>
            
            <!-- Código del Rol -->
            <div>
                <label for="codigo" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-code-slash mr-1"></i>Código <span class="text-red-500">*</span>
                </label>
                <input type="text" name="codigo" id="codigo" value="<?= e(old('codigo', $role->codigo)) ?>" 
                       class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 font-mono"
                       style="background-color: #ffffff !important; color: #1f2937 !important; opacity: 1 !important;"
                       placeholder="admin_ventas"
                       required>
                <p class="mt-1 text-xs text-gray-500">Código único en formato snake_case</p>
            </div>
            
            <!-- Nivel Jerárquico -->
            <div>
                <label for="nivel_jerarquico" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-diagram-3 mr-1"></i>Nivel Jerárquico <span class="text-red-500">*</span>
                </label>
                <div class="w-full">
                    <div x-data="firenzeiSelect({
                        options: [
                            {value: '1', text: '1 - Básico'},
                            {value: '2', text: '2 - Avanzado'},
                            {value: '3', text: '3 - Administrador'},
                            {value: '4', text: '4 - Super Administrador'}
                        ],
                        placeholder: 'Seleccionar nivel',
                        name: 'nivel_jerarquico',
                        id: 'nivel_jerarquico',
                        value: '<?= old('nivel_jerarquico', $role->nivel_jerarquico) ?>',
                        searchable: true,
                        clearable: true,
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
                            class="relative w-full bg-white border border-gray-300 rounded-lg shadow-sm pl-3 pr-10 py-2 text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            :class="{
                                'ring-2 ring-blue-500 border-blue-500': isOpen,
                                'bg-gray-50 text-gray-500 cursor-not-allowed': disabled
                            }"
                            :disabled="disabled">
                        <span class="flex items-center">
                            <span x-show="selectedOption && selectedOption?.icon" x-html="selectedOption?.icon" class="mr-2"></span>
                            <span x-text="selectedOption ? selectedOption.text : placeholder"
                                  :class="{'text-gray-400': !selectedOption, 'text-gray-900': selectedOption}"></span>
                        </span>
                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <i class="bi bi-chevron-down text-gray-400 transition-transform duration-200" :class="{'rotate-180': isOpen}"></i>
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
                                    <div class="flex items-center">
                                        <span x-show="option.icon" x-html="option.icon" class="mr-3 text-lg"></span>
                                        <span x-text="option.text" class="text-sm font-medium text-gray-900"></span>
                                    </div>
                                    <span x-show="selectedOption && selectedOption.value === option.value" class="text-blue-600">
                                        <i class="bi bi-check"></i>
                                    </span>
                                </div>
                            </div>
                        </template>
                    </div>
                    </div>
                </div>
                <p class="mt-1 text-xs text-gray-500">Nivel de jerarquía del rol en el sistema</p>
            </div>
            
            <!-- Color -->
            <div>
                <label for="color" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-palette mr-1"></i>Color
                </label>
                <div class="flex items-center space-x-3">
                    <input type="color" name="color" id="color" value="<?= e(old('color', $role->color ?? '#3b82f6')) ?>" 
                           class="w-16 h-10 cursor-pointer border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                           style="padding: 0; border: none;">
                    <input type="text" id="color-text" value="<?= e(old('color', $role->color ?? '#3b82f6')) ?>" 
                           class="flex-1 px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 font-mono"
                           style="background-color: #ffffff !important; color: #1f2937 !important; opacity: 1 !important;"
                           placeholder="#3b82f6">
                </div>
                <p class="mt-1 text-xs text-gray-500">Color para identificar visualmente el rol</p>
            </div>
            
            <!-- Icono -->
            <div>
                <label for="icono" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-emoji-smile mr-1"></i>Icono
                </label>
                <input type="text" name="icono" id="icono" value="<?= e(old('icono', $role->icono)) ?>" 
                       class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                       style="background-color: #ffffff !important; color: #1f2937 !important; opacity: 1 !important;"
                       placeholder="person-badge, shield, crown, etc.">
                <p class="mt-1 text-xs text-gray-500">Nombre del icono de Bootstrap Icons</p>
            </div>
            
            <!-- Activo -->
            <div>
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="activo" name="activo" type="checkbox" value="1"
                               class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                               <?= old('activo', $role->activo) ? 'checked' : '' ?>>
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="activo" class="font-medium text-gray-700">
                            <i class="bi bi-toggle-on mr-1"></i>Rol Activo
                        </label>
                        <p class="text-gray-500">Los roles inactivos no se pueden asignar a usuarios</p>
                    </div>
                </div>
            </div>
            
            <!-- Descripción -->
            <div class="lg:col-span-2">
                <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-card-text mr-1"></i>Descripción
                </label>
                <textarea name="descripcion" id="descripcion" rows="3"
                          class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 resize-vertical"
                          style="background-color: #ffffff !important; color: #1f2937 !important; opacity: 1 !important;"
                          placeholder="Describe las responsabilidades y funciones de este rol..."
                          autocomplete="off"
                          spellcheck="false"
                          data-form-type="other"
                          role="textbox"
                          aria-label="Descripción del rol"><?= e(old('descripcion', $role->descripcion)) ?></textarea>
                <p class="mt-1 text-xs text-gray-500">Descripción detallada del rol y sus responsabilidades</p>
            </div>
            
            <!-- Rol de Sistema -->
            <div class="lg:col-span-2">
                <div class="bg-blue-50 border border-amber-200 rounded-lg p-4">
                    <div class="flex items-start">
                        <div class="flex items-center h-5">
                            <input id="es_sistema" name="es_sistema" type="checkbox" value="1"
                                   class="h-4 w-4 rounded border-gray-300 text-amber-600 focus:ring-amber-500"
                                   <?= old('es_sistema', $role->es_sistema) ? 'checked' : '' ?>>
                        </div>
                        <div class="ml-3">
                            <label for="es_sistema" class="text-sm font-medium text-gray-900">
                                <i class="bi bi-shield-exclamation mr-1 text-amber-600"></i>Rol de Sistema
                            </label>
                            <p class="text-sm text-gray-700 mt-1">
                                Los roles de sistema son esenciales para el funcionamiento de la aplicación y no deben ser eliminados.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        
        <!-- Botones de Acción -->
        <div class="mt-8 flex justify-end space-x-3">
            <a href="<?= url('/roles') ?>" 
               class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                <i class="bi bi-arrow-left mr-2"></i>
                Cancelar
            </a>
            <button type="submit" 
                    class="inline-flex items-center px-6 py-3 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                <i class="bi bi-check-lg mr-2"></i>
                Actualizar Rol
            </button>
        </div>
    </form>
</div>
<?php $this->stop(); ?>

<?php $this->start('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Inicializando formulario de edición de roles...');
    
    // Sincronizar color picker con input de texto
    const colorInput = document.getElementById('color');
    const colorTextInput = document.getElementById('color-text');
    
    if (colorInput && colorTextInput) {
        // Función para actualizar el color de fondo del input de texto
        function updateTextBackgroundColor(color) {
            colorTextInput.style.backgroundColor = color;
            colorTextInput.style.color = getContrastColor(color);
        }
        
        // Función para obtener el color de contraste (blanco o negro)
        function getContrastColor(hexColor) {
            // Convertir hex a RGB
            const r = parseInt(hexColor.slice(1, 3), 16);
            const g = parseInt(hexColor.slice(3, 5), 16);
            const b = parseInt(hexColor.slice(5, 7), 16);
            
            // Calcular luminancia
            const luminance = (0.299 * r + 0.587 * g + 0.114 * b) / 255;
            
            // Retornar blanco o negro según la luminancia
            return luminance > 0.5 ? '#000000' : '#ffffff';
        }
        
        // Sincronizar color picker -> texto
        colorInput.addEventListener('input', function() {
            colorTextInput.value = this.value;
            updateTextBackgroundColor(this.value);
        });
        
        // Sincronizar texto -> color picker
        colorTextInput.addEventListener('input', function() {
            if (/^#[0-9A-Fa-f]{6}$/i.test(this.value)) {
                colorInput.value = this.value;
                updateTextBackgroundColor(this.value);
            }
        });
        
        // Aplicar color inicial
        updateTextBackgroundColor(colorInput.value);
        
        console.log('✅ Sincronización de colores activada');
    }
    
    // Función para forzar estilos en inputs normales
    function forceInputStyles() {
        const normalInputs = [
            'nombre', 'codigo', 'icono'
        ];
        
        normalInputs.forEach(inputId => {
            const input = document.getElementById(inputId);
            if (input) {
                // Aplicar estilos forzados
                input.style.setProperty('background-color', '#ffffff', 'important');
                input.style.setProperty('color', '#1f2937', 'important');
                input.style.setProperty('opacity', '1', 'important');
                
                // También aplicar al textarea
                const textarea = document.getElementById('descripcion');
                if (textarea) {
                    textarea.style.setProperty('background-color', '#ffffff', 'important');
                    textarea.style.setProperty('color', '#1f2937', 'important');
                    textarea.style.setProperty('opacity', '1', 'important');
                }
                
                console.log(`✅ Estilos forzados aplicados a ${inputId}`);
            }
        });
    }
    
    // Aplicar estilos inmediatamente
    forceInputStyles();
    
    // Aplicar estilos cuando el usuario escriba
    const allInputs = document.querySelectorAll('input[type="text"], textarea');
    allInputs.forEach(input => {
        input.addEventListener('input', function() {
            this.style.setProperty('background-color', '#ffffff', 'important');
            this.style.setProperty('color', '#1f2937', 'important');
            this.style.setProperty('opacity', '1', 'important');
        });
        
        input.addEventListener('focus', function() {
            this.style.setProperty('background-color', '#ffffff', 'important');
            this.style.setProperty('color', '#111827', 'important');
            this.style.setProperty('opacity', '1', 'important');
        });
    });
    
    console.log('✅ Sistema de forzado de estilos para inputs activado');
    
    // Validación en tiempo real
    const form = document.querySelector('form');
    const inputs = form.querySelectorAll('input[required], select[required]');
    
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
        
        input.addEventListener('input', function() {
            if (this.classList.contains('border-red-500')) {
                validateField(this);
            }
        });
    });
    
    function validateField(field) {
        const value = field.value.trim();
        const isValid = field.checkValidity();
        
        // Remover clases anteriores
        field.classList.remove('border-red-500', 'border-green-500');
        
        if (value && !isValid) {
            field.classList.add('border-red-500');
        } else if (value && isValid) {
            field.classList.add('border-green-500');
        }
    }
    
    // Validación especial para código único
    const codigoField = document.getElementById('codigo');
    if (codigoField) {
        let codigoTimeout;
        codigoField.addEventListener('input', function() {
            clearTimeout(codigoTimeout);
            const codigo = this.value.trim();
            
            if (codigo) {
                codigoTimeout = setTimeout(() => {
                    // Validar formato
                    const isValidFormat = /^[a-z][a-z0-9_]*[a-z0-9]$/i.test(codigo);
                    
                    this.classList.remove('border-red-500', 'border-green-500');
                    if (!isValidFormat) {
                        this.classList.add('border-red-500');
                    } else {
                        this.classList.add('border-green-500');
                    }
                }, 500);
            }
        });
    }
    
    // Animación de envío del formulario
    form.addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split mr-2 animate-spin"></i>Actualizando Rol...';
        
        // Re-habilitar después de 10 segundos por si hay error
        setTimeout(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }, 10000);
    });
    
    console.log('✅ Formulario de edición de roles inicializado correctamente');
});
</script>
<?php $this->stop() ?>

<?php $this->start('styles') ?>
<style>
/* Estilos específicos para corregir transparencia en inputs del formulario de roles */
input#nombre,
input#codigo,
input#icono,
textarea#descripcion {
    background-color: #ffffff !important;
    color: #1f2937 !important;
    opacity: 1 !important;
}

/* Placeholders en gris */
input#nombre::placeholder,
input#codigo::placeholder,
input#icono::placeholder,
textarea#descripcion::placeholder {
    color: #6b7280 !important;
    opacity: 1 !important;
}

/* Asegurar que el texto sea negro cuando se escribe */
input#nombre:focus,
input#codigo:focus,
input#icono:focus,
textarea#descripcion:focus {
    background-color: #ffffff !important;
    color: #111827 !important;
    opacity: 1 !important;
}

/* Texto negro cuando hay contenido */
input#nombre:not(:placeholder-shown),
input#codigo:not(:placeholder-shown),
input#icono:not(:placeholder-shown),
textarea#descripcion:not(:placeholder-shown) {
    color: #1f2937 !important;
}

/* Input de color sin padding para que cubra todo el área */
input#color {
    padding: 0 !important;
    border: none !important;
    border-radius: 0.5rem !important;
    overflow: hidden !important;
}

/* Asegurar que el color cubra toda el área del input */
input#color::-webkit-color-swatch-wrapper {
    padding: 0 !important;
    margin: 0 !important;
}

input#color::-webkit-color-swatch {
    border: none !important;
    border-radius: 0.5rem !important;
    padding: 0 !important;
    margin: 0 !important;
    width: 100% !important;
    height: 100% !important;
}
</style>
<?php $this->stop() ?>
