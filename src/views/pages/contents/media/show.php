<?php
$title = 'Ver Archivo Multimedia';
$active = 'contents';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>

<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8" data-aos="fade-up">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Archivo Multimedia</h1>
            <p class="text-gray-600 mt-2">Detalles del archivo seleccionado</p>
            <!-- Breadcrumb Manual -->
            <div class="flex items-center text-sm text-gray-500 mt-4">
                <?= breadcrumb_manual([
                    ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                    ['text' => 'Contenidos', 'url' => '/contents'],
                    ['text' => 'Medios', 'url' => '/contents/media'],
                    ['text' => 'Ver', 'url' => null]
                ]) ?>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <a href="<?= url('/contents/media/' . $media->id . '/edit') ?>" 
               class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                <i class="bi bi-pencil mr-2"></i>
                Editar
            </a>
            <a href="<?= url('/contents/media') ?>" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                <i class="bi bi-arrow-left mr-2"></i>
                Volver
            </a>
        </div>
    </div>

    <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <!-- Preview del archivo -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="100">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Vista Previa</h3>
                
                <div class="aspect-square bg-gray-100 rounded-lg flex items-center justify-center overflow-hidden">
                    <?php if ($media->isImage()): ?>
                        <img src="<?= $media->url ?>" 
                             alt="<?= e($media->alt_text) ?>" 
                             class="w-full h-full object-cover">
                    <?php elseif ($media->isVideo()): ?>
                        <video controls class="w-full h-full">
                            <source src="<?= $media->url ?>" type="<?= $media->mime_type ?>">
                            Tu navegador no soporta el elemento de video.
                        </video>
                    <?php else: ?>
                        <div class="text-center">
                            <i class="bi bi-file-earmark text-6xl text-gray-400 mb-4"></i>
                            <p class="text-lg font-medium text-gray-900 mb-2"><?= strtoupper($media->extension) ?></p>
                            <p class="text-gray-600 mb-4"><?= $media->mime_type ?></p>
                            <a href="<?= $media->url ?>" 
                               target="_blank"
                               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="bi bi-download mr-2"></i>
                                Descargar
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- URL del archivo -->
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">URL del archivo:</label>
                    <div class="flex">
                        <input type="text" 
                               value="<?= $media->url ?>" 
                               readonly
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-l-lg bg-gray-50 text-sm">
                        <button onclick="copyToClipboard('<?= $media->url ?>')" 
                                class="px-3 py-2 bg-blue-600 text-white rounded-r-lg hover:bg-blue-700 transition-colors">
                            <i class="bi bi-clipboard"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Información del archivo -->
            <div class="space-y-6" data-aos="fade-up" data-aos-delay="200">
                
                <!-- Información básica -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Información Básica</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nombre original:</label>
                            <p class="mt-1 text-sm text-gray-900"><?= e($media->original_name) ?></p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nombre del archivo:</label>
                            <p class="mt-1 text-sm text-gray-900"><?= e($media->filename) ?></p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tipo:</label>
                            <div class="mt-1 flex items-center space-x-2">
                                <i class="bi <?= $media->icon ?> <?= $media->color ?>"></i>
                                <span class="text-sm text-gray-900"><?= ucfirst($media->type) ?></span>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tamaño:</label>
                            <p class="mt-1 text-sm text-gray-900"><?= $media->formatted_size ?></p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tipo MIME:</label>
                            <p class="mt-1 text-sm text-gray-900"><?= e($media->mime_type) ?></p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Estado:</label>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium <?= $media->status_background_color ?> <?= $media->status_color ?>">
                                <?= $media->status_text ?>
                            </span>
                        </div>
                    </div>
                </div>
                
                <!-- Información de contenido -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Contenido</h3>
                    
                    <div class="space-y-4">
                        <?php if ($media->title): ?>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Título:</label>
                            <p class="mt-1 text-sm text-gray-900"><?= e($media->title) ?></p>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($media->alt_text): ?>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Texto alternativo:</label>
                            <p class="mt-1 text-sm text-gray-900"><?= e($media->alt_text) ?></p>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($media->description): ?>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Descripción:</label>
                            <p class="mt-1 text-sm text-gray-900"><?= nl2br(e($media->description)) ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Información del sistema -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Información del Sistema</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Subido por:</label>
                            <p class="mt-1 text-sm text-gray-900"><?= e($media->uploader->nombre ?? 'Usuario desconocido') ?></p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Fecha de subida:</label>
                            <p class="mt-1 text-sm text-gray-900"><?= format_date($media->created_at) ?></p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Última modificación:</label>
                            <p class="mt-1 text-sm text-gray-900"><?= format_date($media->updated_at) ?></p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Ruta del archivo:</label>
                            <p class="mt-1 text-sm text-gray-900 font-mono"><?= e($media->path) ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Acciones -->
        <div class="mt-8 flex items-center justify-between pt-6 border-t border-gray-200" data-aos="fade-up" data-aos-delay="300">
            <div class="flex items-center space-x-4">
                <a href="<?= $media->url ?>" 
                   target="_blank"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="bi bi-download mr-2"></i>
                    Descargar
                </a>
                
                <button onclick="deleteMedia(<?= $media->id ?>, '<?= e($media->original_name) ?>')" 
                        class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    <i class="bi bi-trash mr-2"></i>
                    Eliminar
                </button>
            </div>
            
            <div class="text-sm text-gray-500">
                ID: <?= $media->id ?>
            </div>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Mostrar notificación de éxito
        const button = event.target.closest('button');
        const originalHTML = button.innerHTML;
        button.innerHTML = '<i class="bi bi-check"></i>';
        button.classList.add('bg-green-600');
        
        setTimeout(() => {
            button.innerHTML = originalHTML;
            button.classList.remove('bg-green-600');
        }, 2000);
    });
}

function deleteMedia(id, name) {
    if (confirm(`¿Estás seguro de que quieres eliminar el archivo "${name}"? Esta acción no se puede deshacer.`)) {
        // Crear formulario para eliminar
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= url('/contents/media') ?>/' + id;
        
        // Agregar token CSRF
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '<?= csrf_token() ?>';
        
        // Agregar método DELETE
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        
        form.appendChild(csrfToken);
        form.appendChild(methodField);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php $this->stop(); ?>
