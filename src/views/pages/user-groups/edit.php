<?php
$title = 'Editar Grupo de Usuarios';
$active = 'user-groups';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>
<!-- Header -->
<div class="mb-8 bg-gradient-to-r from-purple-600 to-indigo-700 rounded-lg p-6 shadow-lg">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Editar Grupo de Usuarios</h1>
            <p class="text-purple-100 mt-2">Modifica la información del grupo y sus miembros</p>
            <p class="text-purple-200 text-sm mt-1">ID: <?= e($group->id) ?></p>
        </div>
        <div class="flex space-x-3">
            <a href="<?= url('/user-groups') ?>" class="bg-white hover:bg-gray-100 text-purple-600 px-6 py-3 rounded-lg font-medium flex items-center transition-colors shadow-md">
                <i class="bi bi-arrow-left mr-2"></i>
                Volver
            </a>
        </div>
    </div>
    
    <!-- Breadcrumb Manual -->
    <div class="flex items-center text-sm text-purple-200 mt-4">
        <?= breadcrumb_manual([
            ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
            ['text' => 'Grupos de Usuarios', 'url' => '/user-groups'],
            ['text' => e($group->nombre), 'url' => null]
        ]) ?>
    </div>
</div>

<!-- Form -->
<form action="<?= url('/user-groups/' . $group->id) ?>" method="POST" class="bg-white rounded-lg shadow-sm border border-gray-200">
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
            <i class="bi bi-info-circle mr-2"></i>Información del Grupo
        </h3>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Nombre del Grupo -->
            <div>
                <label for="nombre" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-people mr-1"></i>Nombre del Grupo <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nombre" id="nombre" value="<?= e(old('nombre', $group->nombre)) ?>" 
                       class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors duration-200"
                       style="background-color: #ffffff !important; color: #1f2937 !important; opacity: 1 !important;"
                       placeholder="Ej: Administradores de Ventas"
                       required>
                <p class="mt-1 text-xs text-gray-500">Nombre descriptivo del grupo</p>
            </div>
            
            <!-- Estado -->
            <div>
                <label for="activo" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-toggle-on mr-1"></i>Estado
                </label>
                <select name="activo" id="activo" 
                        class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors duration-200"
                        style="background-color: #ffffff !important; color: #1f2937 !important; opacity: 1 !important;">
                    <option value="1" <?= old('activo', $group->activo) == '1' ? 'selected' : '' ?>>Activo</option>
                    <option value="0" <?= old('activo', $group->activo) == '0' ? 'selected' : '' ?>>Inactivo</option>
                </select>
                <p class="mt-1 text-xs text-gray-500">Estado del grupo</p>
            </div>
            
            <!-- Descripción -->
            <div class="lg:col-span-2">
                <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-card-text mr-1"></i>Descripción
                </label>
                <textarea name="descripcion" id="descripcion" rows="3"
                          class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors duration-200 resize-vertical"
                          style="background-color: #ffffff !important; color: #1f2937 !important; opacity: 1 !important;"
                          placeholder="Describe el propósito y responsabilidades de este grupo..."
                          autocomplete="off"
                          spellcheck="false"
                          data-form-type="other"
                          role="textbox"
                          aria-label="Descripción del grupo"><?= e(old('descripcion', $group->descripcion ?? '')) ?></textarea>
                <p class="mt-1 text-xs text-gray-500">Descripción detallada del grupo y sus responsabilidades</p>
            </div>
        </div>
    </div>
    
    <!-- Asignación de Usuarios -->
    <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm mb-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">
            <i class="bi bi-person-plus mr-2"></i>Asignar Usuarios
        </h3>
        
        <div class="space-y-4">
            <div>
                <label for="usuarios" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-people mr-1"></i>Seleccionar Usuarios
                </label>
                <div x-data="firenzeiSelect({
                    multiple: true,
                    options: [
                        <?php foreach ($users as $user): ?>
                        { value: '<?= $user->id ?>', text: '<?= e($user->nombre) ?> <?= e($user->apellido) ?> - <?= e($user->email) ?>' },
                        <?php endforeach; ?>
                    ],
                    values: <?= json_encode(old('usuarios', $group->usuarios->pluck('id')->toArray())) ?>,
                    placeholder: 'Seleccionar usuarios...',
                    name: 'usuarios',
                    id: 'usuarios',
                    searchable: true,
                    clearable: true,
                    fuzzySearch: true,
                    fuseThreshold: 0.3,
                    searchKeys: ['text']
                })" class="relative">
                    <!-- Button -->
                    <button @click.prevent="toggle()" 
                            @keydown.arrow-down.prevent="open(); focusNext()"
                            @keydown.arrow-up.prevent="open(); focusPrev()" 
                            @keydown.enter.prevent="toggle()"
                            @keydown.escape="close()"
                            class="relative w-full bg-white border border-gray-300 rounded-lg shadow-sm pl-3 pr-10 py-2 text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors duration-200"
                            :class="{
                                'ring-2 ring-purple-500 border-purple-500': isOpen,
                                'bg-gray-50 text-gray-500 cursor-not-allowed': disabled
                            }"
                            :disabled="disabled">
                        <span class="flex items-center">
                            <span x-show="values && values.length > 0" class="mr-2">
                                <i class="bi bi-people text-purple-600"></i>
                            </span>
                            <span x-text="getDisplayText()"
                                  :class="{'text-gray-400': !values || values.length === 0, 'text-gray-900': values && values.length > 0}"></span>
                        </span>
                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <i class="bi bi-chevron-down text-gray-400 transition-transform duration-200" :class="{'rotate-180': isOpen}"></i>
                        </span>
                    </button>

                    <!-- Hidden input for form submission -->
                    <input type="hidden" :name="name" :value="values ? values.join(',') : ''" />

                    <!-- Dropdown -->
                    <div x-show="isOpen" 
                         @click.away="close()"
                         class="absolute z-50 mt-1 w-full bg-white shadow-lg max-h-60 rounded-lg py-1 text-base ring-1 ring-black/5 overflow-auto focus:outline-none">
                        <template x-for="(option, index) in filteredOptions" :key="option.value">
                            <div @click="selectOption(option)" 
                                 @mouseenter="focusedIndex = index" 
                                 class="cursor-pointer select-none relative py-3 px-4 hover:bg-purple-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                 :class="{
                                     'bg-purple-100 text-purple-900': focusedIndex === index,
                                     'bg-purple-50 text-purple-800': values && values.includes(option.value)
                                 }">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <i class="bi bi-person mr-3 text-purple-600"></i>
                                        <span x-text="option.text" class="text-sm font-medium text-gray-900"></span>
                                    </div>
                                    <span x-show="values && values.includes(option.value)" class="text-purple-600">
                                        <i class="bi bi-check"></i>
                                    </span>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
                <p class="mt-1 text-xs text-gray-500">Selecciona los usuarios que pertenecerán a este grupo</p>
            </div>
            
            <?php if (empty($users)): ?>
            <div class="text-center text-gray-500 py-8">
                <i class="bi bi-person-x text-4xl mb-2"></i>
                <p>No hay usuarios disponibles</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Botones de Acción -->
    <div class="mt-8 flex justify-between items-center p-6">
        <div>
            <button type="button" onclick="confirmDelete(<?= $group->id ?>)" 
                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-red-600 hover:text-red-900 hover:bg-red-50 rounded-lg transition-colors duration-200">
                <i class="bi bi-trash mr-2"></i>
                Eliminar Grupo
            </button>
        </div>
        <div class="flex space-x-3">
            <a href="<?= url('/user-groups') ?>" 
               class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-colors duration-200">
                <i class="bi bi-arrow-left mr-2"></i>
                Cancelar
            </a>
            <button type="submit" 
                    class="inline-flex items-center px-6 py-3 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-colors duration-200">
                <i class="bi bi-people mr-2"></i>
                Actualizar Grupo
            </button>
        </div>
    </div>
</form>

<?php $this->stop(); ?>

<?php $this->start('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Inicializando formulario de edición de grupos...');
    
    // Función para forzar estilos en inputs
    function forceInputStyles() {
        const normalInputs = ['nombre', 'activo'];
        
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
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split mr-2 animate-spin"></i>Actualizando Grupo...';
        
        // Re-habilitar después de 10 segundos por si hay error
        setTimeout(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }, 10000);
    });
    
    console.log('✅ Formulario de edición de grupos inicializado correctamente');
});


// Función para confirmar eliminación con SweetAlert2
function confirmDelete(id) {
    Swal.fire({
        title: '¿Eliminar grupo?',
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

            fetch(`/user-groups/${id}`, {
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
                        text: 'El grupo ha sido eliminado correctamente',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = '/user-groups';
                    });
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: data.message || 'Error al eliminar el grupo',
                        icon: 'error'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error',
                    text: 'Error de conexión al eliminar el grupo',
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
/* Estilos específicos para corregir transparencia en inputs del formulario de grupos */
input#nombre,
select#activo,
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
select#activo:focus,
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
