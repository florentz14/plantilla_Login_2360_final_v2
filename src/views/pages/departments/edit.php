<?php
$title = 'Editar Departamento';
$active = 'departments';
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
                <h1 class="text-3xl font-bold text-white">Editar Departamento</h1>
                <p class="text-blue-100 mt-2">Modifica la información del departamento</p>
                <p class="text-blue-200 text-sm mt-1">ID: <?= e($department->id) ?></p>
            </div>
            <a href="<?= url('/departments') ?>" class="bg-white hover:bg-gray-100 text-blue-600 px-6 py-3 rounded-lg font-medium flex items-center transition-colors shadow-md">
                <i class="bi bi-arrow-left mr-2"></i>
                Volver a Departamentos
            </a>
        </div>
        
        <!-- Breadcrumb Manual -->
        <div class="flex items-center text-sm text-blue-200 mt-4">
            <?= breadcrumb_manual([
                ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                ['text' => 'Departamentos', 'url' => '/departments'],
                ['text' => 'Editar', 'url' => null]
            ]) ?>
        </div>
    </div>
    
    <form action="<?= url('/departments/' . $department->id) ?>" method="POST" class="bg-white rounded-lg shadow-sm border border-gray-200">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <input type="hidden" name="_method" value="PUT">
        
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
                <i class="bi bi-building mr-2"></i>Información del Departamento
            </h3>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Nombre del Departamento -->
                <div>
                    <label for="nombre" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="bi bi-building mr-1"></i>Nombre del Departamento <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nombre" id="nombre" value="<?= e(old('nombre', $department->nombre)) ?>" 
                           class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                           style="background-color: #ffffff !important; color: #1f2937 !important; opacity: 1 !important;"
                           placeholder="Ej: Recursos Humanos"
                           required>
                    <p class="mt-1 text-xs text-gray-500">Nombre descriptivo del departamento</p>
                </div>
                
                <!-- Código del Departamento -->
                <div>
                    <label for="codigo" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="bi bi-code-slash mr-1"></i>Código <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="codigo" id="codigo" value="<?= e(old('codigo', $department->codigo)) ?>" 
                           class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 font-mono"
                           style="background-color: #ffffff !important; color: #1f2937 !important; opacity: 1 !important;"
                           placeholder="RRHH"
                           required>
                    <p class="mt-1 text-xs text-gray-500">Código único del departamento</p>
                </div>
                
                <!-- Color -->
                <div>
                    <label for="color" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="bi bi-palette mr-1"></i>Color <span class="text-red-500">*</span>
                    </label>
                    <div class="flex items-center space-x-3">
                        <input type="color" name="color" id="color" value="<?= e(old('color', $department->color ?? '#3b82f6')) ?>" 
                               class="w-16 h-10 cursor-pointer border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                               style="padding: 0; border: none;">
                        <input type="text" id="color-text" value="<?= e(old('color', $department->color ?? '#3b82f6')) ?>" 
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 font-mono"
                               style="background-color: #ffffff !important; color: #1f2937 !important; opacity: 1 !important;"
                               placeholder="#3b82f6">
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Color para identificar visualmente el departamento</p>
                </div>
                
                <!-- Icono -->
                <div>
                    <label for="icono" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="bi bi-emoji-smile mr-1"></i>Icono
                    </label>
                    <input type="text" name="icono" id="icono" value="<?= e(old('icono', $department->icono ?? '')) ?>" 
                           class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                           style="background-color: #ffffff !important; color: #1f2937 !important; opacity: 1 !important;"
                           placeholder="bi-building">
                    <p class="mt-1 text-xs text-gray-500">Nombre del icono de Bootstrap Icons</p>
                </div>
                
                <!-- Activo -->
                <div>
                    <div class="flex items-start">
                        <div class="flex items-center h-5">
                            <input id="activo" name="activo" type="checkbox" value="1"
                                   class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                   <?= old('activo', $department->activo) ? 'checked' : '' ?>>
                        </div>
                        <div class="ml-3 text-sm">
                            <label for="activo" class="font-medium text-gray-700">
                                <i class="bi bi-toggle-on mr-1"></i>Departamento Activo
                            </label>
                            <p class="text-gray-500">Los departamentos inactivos no se pueden asignar a usuarios</p>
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
                              placeholder="Describe las funciones y responsabilidades de este departamento..."
                              autocomplete="off"
                              spellcheck="false"
                              data-form-type="other"
                              role="textbox"
                              aria-label="Descripción del departamento"><?= e(old('descripcion', $department->descripcion ?? '')) ?></textarea>
                    <p class="mt-1 text-xs text-gray-500">Descripción detallada del departamento y sus responsabilidades</p>
                </div>
            </div>
        </div>
        
        <!-- Botones de Acción -->
        <div class="mt-8 flex justify-between items-center p-6">
            <div>
                <button type="button" onclick="confirmDelete(<?= $department->id ?>)" 
                        class="inline-flex items-center px-4 py-2 text-sm font-medium text-red-600 hover:text-red-900 hover:bg-red-50 rounded-lg transition-colors duration-200">
                    <i class="bi bi-trash mr-2"></i>
                    Eliminar Departamento
                </button>
            </div>
            <div class="flex space-x-3">
                <a href="<?= url('/departments') ?>" 
                   class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Cancelar
                </a>
                <button type="submit" 
                        class="inline-flex items-center px-6 py-3 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                    <i class="bi bi-building mr-2"></i>
                    Actualizar Departamento
                </button>
            </div>
        </div>
    </form>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Inicializando formulario de edición de departamentos...');
    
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
            const r = parseInt(hexColor.slice(1, 3), 16);
            const g = parseInt(hexColor.slice(3, 5), 16);
            const b = parseInt(hexColor.slice(5, 7), 16);
            const luminance = (0.299 * r + 0.587 * g + 0.114 * b) / 255;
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
    
    // Función para forzar estilos en inputs
    function forceInputStyles() {
        const normalInputs = ['nombre', 'codigo', 'icono'];
        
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
    
    // Animación de envío del formulario
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split mr-2 animate-spin"></i>Actualizando Departamento...';
        
        // Re-habilitar después de 10 segundos por si hay error
        setTimeout(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }, 10000);
    });
    
    console.log('✅ Formulario de edición de departamentos inicializado correctamente');
});

// Función para confirmar eliminación con SweetAlert2
function confirmDelete(id) {
    Swal.fire({
        title: '¿Eliminar departamento?',
        text: 'Esta acción no se puede deshacer',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Eliminando...',
                text: 'Por favor espere',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            fetch(`/departments/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: '¡Eliminado!',
                        text: 'El departamento ha sido eliminado correctamente',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = '/departments';
                    });
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: data.message || 'Error al eliminar el departamento',
                        icon: 'error'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error',
                    text: 'Error de conexión al eliminar el departamento',
                    icon: 'error'
                });
            });
        }
    });
}
</script>
<?php $this->stop() ?>

<?php $this->start('styles') ?>
<style>
/* Estilos específicos para corregir transparencia en inputs del formulario de departamentos */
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