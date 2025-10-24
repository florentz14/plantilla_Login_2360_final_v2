<?php
$title = 'Editar Cargo';
$active = 'positions';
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
                <h1 class="text-3xl font-bold text-white">Editar Cargo</h1>
                <p class="text-blue-100 mt-2">Modifica la información del cargo</p>
                <p class="text-blue-200 text-sm mt-1">ID: <?= e($position->id) ?></p>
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
                ['text' => 'Editar', 'url' => null]
            ]) ?>
        </div>
    </div>
    
    <form action="<?= url('/positions/' . $position->id) ?>" method="POST" class="bg-white rounded-lg shadow-sm border border-gray-200">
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
                <i class="bi bi-briefcase mr-2"></i>Información del Cargo
            </h3>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Nombre del Cargo -->
                <div>
                    <label for="nombre" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="bi bi-briefcase mr-1"></i>Nombre del Cargo <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nombre" id="nombre" value="<?= e(old('nombre', $position->nombre)) ?>" 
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
                    <select name="departamento_id" id="departamento_id" 
                            class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                            style="background-color: #ffffff !important; color: #1f2937 !important; opacity: 1 !important;"
                            required>
                        <option value="">Seleccione un departamento</option>
                        <?php foreach ($departments as $department): ?>
                            <option value="<?= $department->id ?>" <?= old('departamento_id', $position->departamento_id) == $department->id ? 'selected' : '' ?>>
                                <?= e($department->nombre) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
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
                              aria-label="Descripción del cargo"><?= e(old('descripcion', $position->descripcion ?? '')) ?></textarea>
                    <p class="mt-1 text-xs text-gray-500">Descripción detallada del cargo y sus responsabilidades</p>
                </div>
                
                <!-- Activo -->
                <div class="lg:col-span-2">
                    <div class="flex items-start">
                        <div class="flex items-center h-5">
                            <input id="activo" name="activo" type="checkbox" value="1"
                                   class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                   <?= old('activo', $position->activo) ? 'checked' : '' ?>>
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
        <div class="mt-8 flex justify-between items-center p-6">
            <div>
                <button type="button" onclick="confirmDelete(<?= $position->id ?>)" 
                        class="inline-flex items-center px-4 py-2 text-sm font-medium text-red-600 hover:text-red-900 hover:bg-red-50 rounded-lg transition-colors duration-200">
                    <i class="bi bi-trash mr-2"></i>
                    Eliminar Cargo
                </button>
            </div>
            <div class="flex space-x-3">
                <a href="<?= url('/positions') ?>" 
                   class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Cancelar
                </a>
                <button type="submit" 
                        class="inline-flex items-center px-6 py-3 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                    <i class="bi bi-briefcase mr-2"></i>
                    Actualizar Cargo
                </button>
            </div>
        </div>
    </form>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Inicializando formulario de edición de cargos...');
    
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
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split mr-2 animate-spin"></i>Actualizando Cargo...';
        
        // Re-habilitar después de 10 segundos por si hay error
        setTimeout(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }, 10000);
    });
    
    console.log('✅ Formulario de edición de cargos inicializado correctamente');
});

// Función para confirmar eliminación con SweetAlert2
function confirmDelete(id) {
    Swal.fire({
        title: '¿Eliminar cargo?',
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

            fetch(`/positions/${id}`, {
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
                        text: 'El cargo ha sido eliminado correctamente',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = '/positions';
                    });
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: data.message || 'Error al eliminar el cargo',
                        icon: 'error'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error',
                    text: 'Error de conexión al eliminar el cargo',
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
