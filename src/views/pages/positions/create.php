<?php
$title = 'Nuevo Cargo';
$active = 'positions';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>
<div class="p-6">
    <!-- Header -->
    <div class="mb-8 bg-gradient-to-r from-blue-600 to-indigo-700 rounded-lg p-6 shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Crear Nuevo Cargo</h1>
                <p class="text-blue-100 mt-2">Define un nuevo cargo en la organización</p>
            </div>
            <a href="<?= url('/positions') ?>" class="bg-white hover:bg-gray-100 text-blue-600 px-6 py-3 rounded-lg font-medium flex items-center transition-colors shadow-md">
                <i class="bi bi-arrow-left mr-2"></i>
                Volver a Cargos
            </a>
        </div>
        
        <!-- Breadcrumb Manual -->
        <div class="flex items-center text-sm text-blue-200 mt-4">
            <?= breadcrumb_manual([
                ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                ['text' => 'Cargos', 'url' => '/positions'],
                ['text' => 'Crear', 'url' => null]
            ]) ?>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow overflow-hidden">
    
    <form action="<?= url('/positions') ?>" method="POST" class="bg-white rounded-lg shadow-sm border border-gray-200">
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
        
        <!-- Información Básica -->
        <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm mb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">
                <i class="bi bi-briefcase mr-2"></i>Información del Cargo
            </h3>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Nombre del Cargo -->
                <div>
                    <label for="nombre" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="bi bi-briefcase mr-1"></i>Nombre del Cargo <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nombre" id="nombre" value="<?= e(old('nombre', '')) ?>" 
                           class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                           style="background-color: #ffffff !important; color: #1f2937 !important; opacity: 1 !important;"
                           placeholder="Ej: Desarrollador Senior"
                           required>
                    <p class="mt-1 text-xs text-gray-500">Nombre descriptivo del cargo</p>
                </div>
                
                <!-- Departamento -->
                <div>
                    <label for="departamento_id" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="bi bi-building mr-1"></i>Departamento <span class="text-red-500">*</span>
                    </label>
                    <div x-data="firenzeiSelect({
                        options: [
                            { value: '', text: 'Seleccione un departamento', disabled: true },
                            <?php foreach ($departments as $department): ?>
                            { value: '<?= $department->id ?>', text: '<?= e($department->nombre) ?>' },
                            <?php endforeach; ?>
                        ],
                        placeholder: 'Seleccione un departamento',
                        name: 'departamento_id',
                        id: 'departamento_id',
                        value: '<?= old('departamento_id', '') ?>',
                        searchable: true,
                        clearable: false,
                        required: true
                    })" class="relative">
                        <div @click="toggle()" 
                             class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 cursor-pointer flex items-center justify-between"
                             :class="{ 'ring-2 ring-blue-500 border-blue-500': isOpen }">
                            <span x-text="getDisplayText()" 
                                  :class="{ 'text-gray-500': !hasSelection() }"></span>
                            <i class="bi bi-chevron-down transition-transform duration-200" 
                               :class="{ 'rotate-180': isOpen }"></i>
                        </div>
                        
                        <div x-show="isOpen" 
                             @click.away="close()"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-auto">
                            <div class="p-2" x-show="searchable">
                                <input type="text" 
                                       x-model="search" 
                                       @input="handleSearch($event)"
                                       placeholder="Buscar departamento..."
                                       class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div class="py-1">
                                <template x-for="option in filteredOptions" :key="option.value">
                                    <div @click="selectOption(option)" 
                                         class="px-3 py-2 text-sm cursor-pointer hover:bg-blue-50 flex items-center"
                                         :class="{ 
                                             'bg-blue-100 text-blue-900': option.value === value,
                                             'text-gray-500 cursor-not-allowed': option.disabled
                                         }">
                                        <i class="bi bi-building mr-2 text-gray-400" x-show="!option.disabled"></i>
                                        <span x-text="option.text"></span>
                                    </div>
                                </template>
                                <div x-show="filteredOptions.length === 0" 
                                     class="px-3 py-2 text-sm text-gray-500 text-center">
                                    No se encontraron departamentos
                                </div>
                            </div>
                        </div>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Departamento al que pertenece el cargo</p>
                </div>
                
                <!-- Descripción -->
                <div class="lg:col-span-2">
                    <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="bi bi-card-text mr-1"></i>Descripción
                    </label>
                    <textarea name="descripcion" id="descripcion" rows="3"
                              class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 resize-vertical"
                              style="background-color: #ffffff !important; color: #1f2937 !important; opacity: 1 !important;"
                              placeholder="Describe las responsabilidades y funciones de este cargo..."
                              autocomplete="off"
                              spellcheck="false"
                              data-form-type="other"
                              role="textbox"
                              aria-label="Descripción del cargo"><?= e(old('descripcion', '')) ?></textarea>
                    <p class="mt-1 text-xs text-gray-500">Descripción detallada del cargo y sus responsabilidades</p>
                </div>
                
                <!-- Activo -->
                <div class="lg:col-span-2">
                    <div class="flex items-start">
                        <div class="flex items-center h-5">
                            <input id="activo" name="activo" type="checkbox" value="1"
                                   class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                   <?= old('activo', '1') ? 'checked' : '' ?>>
                        </div>
                        <div class="ml-3 text-sm">
                            <label for="activo" class="font-medium text-gray-700">
                                <i class="bi bi-toggle-on mr-1"></i>Cargo Activo
                            </label>
                            <p class="text-gray-500">Los cargos inactivos no se pueden asignar a usuarios</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Botones de Acción -->
        <div class="mt-8 flex justify-end space-x-3 p-6">
            <a href="<?= url('/positions') ?>" 
               class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                <i class="bi bi-arrow-left mr-2"></i>
                Cancelar
            </a>
            <button type="submit" 
                    class="inline-flex items-center px-6 py-3 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                <i class="bi bi-briefcase mr-2"></i>
                Crear Cargo
            </button>
        </div>
    </form>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Inicializando formulario de creación de cargos...');
    
    // Función para forzar estilos en inputs
    function forceInputStyles() {
        const normalInputs = ['nombre', 'departamento_id'];
        
        normalInputs.forEach(inputId => {
            const input = document.getElementById(inputId);
            if (input) {
                input.style.setProperty('background-color', '#ffffff', 'important');
                input.style.setProperty('color', '#1f2937', 'important');
                input.style.setProperty('opacity', '1', 'important');
            }
        });
        
        const textarea = document.getElementById('descripcion');
        if (textarea) {
            textarea.style.setProperty('background-color', '#ffffff', 'important');
            textarea.style.setProperty('color', '#1f2937', 'important');
            textarea.style.setProperty('opacity', '1', 'important');
        }
    }
    
    // Aplicar estilos inmediatamente
    forceInputStyles();
    
    // Aplicar estilos cuando el usuario escriba
    const allInputs = document.querySelectorAll('input[type="text"], textarea, select');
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
    
    // Animación de envío del formulario
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split mr-2 animate-spin"></i>Creando Cargo...';
        
        // Re-habilitar después de 10 segundos por si hay error
        setTimeout(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }, 10000);
    });
    
    console.log('✅ Formulario de creación de cargos inicializado correctamente');
});
</script>
<?php $this->stop() ?>

<?php $this->start('styles') ?>
<style>
/* Estilos específicos para corregir transparencia en inputs del formulario de cargos */
input#nombre,
select#departamento_id,
textarea#descripcion {
    background-color: #ffffff !important;
    color: #1f2937 !important;
    opacity: 1 !important;
}

/* Placeholders en gris */
input#nombre::placeholder,
textarea#descripcion::placeholder {
    color: #6b7280 !important;
    opacity: 1 !important;
}

/* Asegurar que el texto sea negro cuando se escribe */
input#nombre:focus,
select#departamento_id:focus,
textarea#descripcion:focus {
    background-color: #ffffff !important;
    color: #111827 !important;
    opacity: 1 !important;
}

/* Texto negro cuando hay contenido */
input#nombre:not(:placeholder-shown),
textarea#descripcion:not(:placeholder-shown) {
    color: #1f2937 !important;
}
</style>
<?php $this->stop() ?>
