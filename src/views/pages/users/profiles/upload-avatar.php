<?php
/**
 * Vista de subida de avatar para usuarios
 * Permite cambiar la imagen de perfil del usuario
 */

// Obtener datos del usuario
$user = $user ?? null;
$errors = $errors ?? [];
$old = $old ?? [];

// Configurar variables para el layout
$title = 'Cambiar Avatar - ' . ($user->nombre ?? 'Usuario') . ' - Panel de Control';
$headerTitle = 'Cambiar Avatar';
$headerDescription = 'Actualiza la imagen de perfil del usuario ' . ($user->nombre ?? '');
?>

<?php layout('layouts/main', [
    'title' => $title,
    'headerTitle' => $headerTitle,
    'headerDescription' => $headerDescription
]); ?>

<?php start('main_content'); ?>
<div class="max-w-2xl mx-auto">
    <div class="bg-white shadow rounded-lg">
        <!-- Header del formulario -->
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Cambiar Avatar</h3>
                    <p class="text-sm text-gray-500">Sube una nueva imagen de perfil</p>
                </div>
                <div class="flex items-center space-x-2">
                    <a href="/users/profiles/<?= $user->id ?>" 
                       class="bg-gray-100 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-200 transition-colors">
                        <i class="bi bi-arrow-left mr-2"></i>
                        Volver al Perfil
                    </a>
                </div>
            </div>
        </div>

        <!-- Contenido del formulario -->
        <div class="p-6">
            <!-- Avatar actual -->
            <div class="text-center mb-8">
                <h4 class="text-md font-medium text-gray-900 mb-4">Avatar Actual</h4>
                <div class="relative inline-block">
                    <div class="w-32 h-32 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full mx-auto flex items-center justify-center text-white text-3xl font-bold overflow-hidden">
                        <?php if ($user->avatar): ?>
                            <img src="<?= $this->e($user->avatar) ?>" 
                                 alt="Avatar actual" 
                                 class="w-full h-full object-cover rounded-full"
                                 id="current-avatar">
                        <?php else: ?>
                            <span id="avatar-initials">
                                <?= strtoupper(substr($user->nombre ?? 'U', 0, 1)) ?><?= strtoupper(substr($user->apellido ?? 'S', 0, 1)) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Indicador de estado -->
                    <div class="absolute bottom-0 right-0 w-8 h-8 bg-green-500 border-3 border-white rounded-full flex items-center justify-center">
                        <i class="bi bi-check text-white text-sm"></i>
                    </div>
                </div>
                <p class="text-sm text-gray-500 mt-2">
                    <?= $user->avatar ? 'Avatar personalizado' : 'Avatar por defecto' ?>
                </p>
            </div>

            <!-- Formulario de subida -->
            <form action="/users/profiles/<?= $user->id ?>/upload-avatar" method="POST" enctype="multipart/form-data" class="space-y-6">
                <?= csrf_token() ?>
                
                <!-- Zona de subida de archivos -->
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-gray-400 transition-colors">
                    <div class="space-y-4">
                        <div class="mx-auto w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center">
                            <i class="bi bi-cloud-upload text-2xl text-gray-400"></i>
                        </div>
                        
                        <div>
                            <label for="avatar" class="cursor-pointer">
                                <span class="text-lg font-medium text-gray-900 block">Seleccionar imagen</span>
                                <span class="text-sm text-gray-500">o arrastra y suelta aquí</span>
                            </label>
                            <input type="file" 
                                   id="avatar" 
                                   name="avatar" 
                                   accept="image/*"
                                   class="hidden"
                                   required>
                        </div>
                        
                        <p class="text-xs text-gray-500">
                            PNG, JPG, GIF hasta 5MB. Dimensiones recomendadas: 200x200px
                        </p>
                    </div>
                </div>

                <!-- Vista previa de la nueva imagen -->
                <div id="image-preview" class="hidden">
                    <h4 class="text-md font-medium text-gray-900 mb-4">Vista Previa</h4>
                    <div class="text-center">
                        <img id="preview-img" 
                             src="" 
                             alt="Vista previa" 
                             class="w-32 h-32 object-cover rounded-full mx-auto border-4 border-blue-200">
                        <p class="text-sm text-gray-500 mt-2">Nueva imagen</p>
                    </div>
                </div>

                <!-- Información del archivo -->
                <div id="file-info" class="hidden bg-gray-50 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-gray-900 mb-2">Información del Archivo</h4>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-500">Nombre:</span>
                            <span id="file-name" class="font-medium text-gray-900"></span>
                        </div>
                        <div>
                            <span class="text-gray-500">Tamaño:</span>
                            <span id="file-size" class="font-medium text-gray-900"></span>
                        </div>
                        <div>
                            <span class="text-gray-500">Tipo:</span>
                            <span id="file-type" class="font-medium text-gray-900"></span>
                        </div>
                        <div>
                            <span class="text-gray-500">Dimensiones:</span>
                            <span id="file-dimensions" class="font-medium text-gray-900"></span>
                        </div>
                    </div>
                </div>

                <!-- Errores de validación -->
                <?php if (isset($errors['avatar'])): ?>
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="bi bi-exclamation-circle text-red-400"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-red-700">
                                    <?= $this->e($errors['avatar']) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Botones de acción -->
                <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                    <div class="flex items-center space-x-4">
                        <!-- Botón para eliminar avatar actual -->
                        <?php if ($user->avatar): ?>
                            <button type="button" 
                                    id="remove-avatar-btn"
                                    class="bg-red-100 text-red-700 px-4 py-2 rounded-md hover:bg-red-200 transition-colors">
                                <i class="bi bi-trash mr-2"></i>
                                Eliminar Avatar
                            </button>
                        <?php endif; ?>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <a href="/users/profiles/<?= $user->id ?>" 
                           class="bg-gray-100 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-200 transition-colors">
                            Cancelar
                        </a>
                        <button type="submit" 
                                id="upload-btn"
                                class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                            <i class="bi bi-upload mr-2"></i>
                            Subir Avatar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal de confirmación para eliminar avatar -->
<div id="remove-avatar-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                <i class="bi bi-exclamation-triangle text-red-600 text-xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mt-4">Eliminar Avatar</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500">
                    ¿Estás seguro de que quieres eliminar el avatar actual? Esta acción no se puede deshacer.
                </p>
            </div>
            <div class="items-center px-4 py-3">
                <button id="confirm-remove" 
                        class="px-4 py-2 bg-red-500 text-white text-base font-medium rounded-md w-24 mr-2 hover:bg-red-600 transition-colors">
                    Eliminar
                </button>
                <button id="cancel-remove" 
                        class="px-4 py-2 bg-gray-300 text-gray-800 text-base font-medium rounded-md w-24 hover:bg-gray-400 transition-colors">
                    Cancelar
                </button>
            </div>
        </div>
    </div>
</div>
<?php stop(); ?>

<?php start('scripts'); ?>
<!-- JavaScript para funcionalidad de subida de avatar -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('avatar');
    const imagePreview = document.getElementById('image-preview');
    const previewImg = document.getElementById('preview-img');
    const fileInfo = document.getElementById('file-info');
    const uploadBtn = document.getElementById('upload-btn');
    const removeAvatarBtn = document.getElementById('remove-avatar-btn');
    const removeModal = document.getElementById('remove-avatar-modal');
    const confirmRemoveBtn = document.getElementById('confirm-remove');
    const cancelRemoveBtn = document.getElementById('cancel-remove');

    // Configuración de validación
    const maxFileSize = 5 * 1024 * 1024; // 5MB
    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    const recommendedDimensions = { width: 200, height: 200 };

    // Manejo de la selección de archivos
    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        
        if (file) {
            validateAndPreviewFile(file);
        } else {
            hidePreview();
        }
    });

    // Drag and drop
    const dropZone = document.querySelector('.border-dashed');
    
    dropZone.addEventListener('dragover', function(e) {
        e.preventDefault();
        dropZone.classList.add('border-blue-400', 'bg-blue-50');
    });
    
    dropZone.addEventListener('dragleave', function(e) {
        e.preventDefault();
        dropZone.classList.remove('border-blue-400', 'bg-blue-50');
    });
    
    dropZone.addEventListener('drop', function(e) {
        e.preventDefault();
        dropZone.classList.remove('border-blue-400', 'bg-blue-50');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
            validateAndPreviewFile(files[0]);
        }
    });

    // Validación y vista previa del archivo
    function validateAndPreviewFile(file) {
        // Validar tipo de archivo
        if (!allowedTypes.includes(file.type)) {
            showError('Solo se permiten archivos de imagen (JPG, PNG, GIF).');
            return;
        }

        // Validar tamaño
        if (file.size > maxFileSize) {
            showError('El archivo es demasiado grande. El tamaño máximo es 5MB.');
            return;
        }

        // Crear vista previa
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            
            // Obtener dimensiones de la imagen
            const img = new Image();
            img.onload = function() {
                showFileInfo(file, this.width, this.height);
                showPreview();
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    // Mostrar información del archivo
    function showFileInfo(file, width, height) {
        document.getElementById('file-name').textContent = file.name;
        document.getElementById('file-size').textContent = formatFileSize(file.size);
        document.getElementById('file-type').textContent = file.type;
        document.getElementById('file-dimensions').textContent = `${width}x${height}px`;
        
        // Advertencia si las dimensiones no son las recomendadas
        const dimensionsWarning = document.getElementById('dimensions-warning');
        if (width !== recommendedDimensions.width || height !== recommendedDimensions.height) {
            if (!dimensionsWarning) {
                const warning = document.createElement('div');
                warning.id = 'dimensions-warning';
                warning.className = 'mt-2 text-xs text-yellow-600 bg-yellow-50 p-2 rounded';
                warning.innerHTML = '<i class="bi bi-exclamation-triangle mr-1"></i>Dimensiones no recomendadas. Se recomienda 200x200px.';
                fileInfo.appendChild(warning);
            }
        } else if (dimensionsWarning) {
            dimensionsWarning.remove();
        }
    }

    // Mostrar vista previa
    function showPreview() {
        imagePreview.classList.remove('hidden');
        fileInfo.classList.remove('hidden');
        uploadBtn.disabled = false;
    }

    // Ocultar vista previa
    function hidePreview() {
        imagePreview.classList.add('hidden');
        fileInfo.classList.add('hidden');
        uploadBtn.disabled = true;
    }

    // Mostrar error
    function showError(message) {
        hidePreview();
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Error de validación',
                text: message,
                confirmButtonText: 'Entendido'
            });
        } else {
            alert(message);
        }
    }

    // Formatear tamaño de archivo
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    // Manejo de eliminación de avatar
    if (removeAvatarBtn) {
        removeAvatarBtn.addEventListener('click', function() {
            removeModal.classList.remove('hidden');
        });
    }

    if (cancelRemoveBtn) {
        cancelRemoveBtn.addEventListener('click', function() {
            removeModal.classList.add('hidden');
        });
    }

    if (confirmRemoveBtn) {
        confirmRemoveBtn.addEventListener('click', function() {
            // Crear formulario para eliminar avatar
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/users/profiles/<?= $user->id ?>/remove-avatar';
            
            // Agregar token CSRF
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '<?= csrf_token() ?>';
            form.appendChild(csrfInput);
            
            // Agregar método DELETE
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            form.appendChild(methodInput);
            
            document.body.appendChild(form);
            form.submit();
        });
    }

    // Cerrar modal al hacer clic fuera
    removeModal.addEventListener('click', function(e) {
        if (e.target === removeModal) {
            removeModal.classList.add('hidden');
        }
    });

    // Inicializar estado del botón
    uploadBtn.disabled = true;
});
</script>
<?php stop(); ?>
