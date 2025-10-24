<?php
$title = 'Editar Archivo Multimedia';
$active = 'contents';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>

<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8" data-aos="fade-up">
        <h1 class="text-3xl font-bold text-gray-900">Editar Archivo Multimedia</h1>
        <p class="text-gray-600 mt-2">Modifica la información del archivo</p>
        <!-- Breadcrumb Manual -->
        <div class="flex items-center text-sm text-gray-500 mt-4">
            <?= breadcrumb_manual([
                ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                ['text' => 'Contenidos', 'url' => '/contents'],
                ['text' => 'Medios', 'url' => '/contents/media'],
                ['text' => 'Editar', 'url' => null]
            ]) ?>
        </div>
    </div>

    <form action="<?= url('/contents/media/' . $media->id) ?>" method="POST" id="mediaForm">
        <input type="hidden" name="_method" value="PUT">
        
        <div class="max-w-4xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Contenido Principal -->
                <div class="lg:col-span-2 space-y-8">
                    
                    <!-- Preview del archivo actual -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="100">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Archivo Actual</h3>
                        
                        <div class="aspect-video bg-gray-100 rounded-lg flex items-center justify-center overflow-hidden">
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
                                        Ver Archivo
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mt-4 text-sm text-gray-600">
                            <p><strong>Nombre:</strong> <?= e($media->original_name) ?></p>
                            <p><strong>Tamaño:</strong> <?= $media->formatted_size ?></p>
                            <p><strong>Tipo:</strong> <?= ucfirst($media->type) ?></p>
                        </div>
                    </div>

                    <!-- Información del archivo -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Información del Archivo</h3>
                        
                        <div class="space-y-6">
                            <!-- Título -->
                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                                    Título
                                </label>
                                <input type="text" 
                                       id="title" 
                                       name="title" 
                                       value="<?= e(old('title', $media->title)) ?>"
                                       placeholder="Título descriptivo del archivo..."
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <!-- Texto alternativo -->
                            <div>
                                <label for="alt_text" class="block text-sm font-medium text-gray-700 mb-2">
                                    Texto Alternativo
                                </label>
                                <input type="text" 
                                       id="alt_text" 
                                       name="alt_text" 
                                       value="<?= e(old('alt_text', $media->alt_text)) ?>"
                                       placeholder="Descripción para accesibilidad..."
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <p class="mt-1 text-sm text-gray-500">Importante para la accesibilidad web</p>
                            </div>
                            
                            <!-- Descripción -->
                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                    Descripción
                                </label>
                                <textarea id="description" 
                                          name="description" 
                                          rows="4"
                                          placeholder="Descripción detallada del archivo..."
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"><?= e(old('description', $media->description)) ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Sidebar -->
                <div class="space-y-8">
                    
                    <!-- Estado -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="300">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Estado</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                                    Estado del Archivo
                                </label>
                                <select id="status" 
                                        name="status" 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="active" <?= old('status', $media->status) === 'active' ? 'selected' : '' ?>>Activo</option>
                                    <option value="inactive" <?= old('status', $media->status) === 'inactive' ? 'selected' : '' ?>>Inactivo</option>
                                    <option value="archived" <?= old('status', $media->status) === 'archived' ? 'selected' : '' ?>>Archivado</option>
                                </select>
                            </div>
                            
                            <div class="text-sm text-gray-600">
                                <p><strong>Activo:</strong> Visible y disponible para uso</p>
                                <p><strong>Inactivo:</strong> No visible pero conservado</p>
                                <p><strong>Archivado:</strong> Almacenado para referencia</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Información del sistema -->
                    <div class="bg-gray-50 rounded-lg border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="400">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Información del Sistema</h3>
                        
                        <div class="space-y-3 text-sm text-gray-600">
                            <div>
                                <span class="font-medium">Subido por:</span>
                                <p><?= e($media->uploader->nombre ?? 'Usuario desconocido') ?></p>
                            </div>
                            
                            <div>
                                <span class="font-medium">Fecha de subida:</span>
                                <p><?= format_date($media->created_at) ?></p>
                            </div>
                            
                            <div>
                                <span class="font-medium">Última modificación:</span>
                                <p><?= format_date($media->updated_at) ?></p>
                            </div>
                            
                            <div>
                                <span class="font-medium">Tamaño del archivo:</span>
                                <p><?= $media->formatted_size ?></p>
                            </div>
                            
                            <div>
                                <span class="font-medium">Tipo MIME:</span>
                                <p class="font-mono text-xs"><?= e($media->mime_type) ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Acciones rápidas -->
                    <div class="bg-blue-50 rounded-lg border border-blue-200 p-6" data-aos="fade-up" data-aos-delay="500">
                        <h3 class="text-lg font-medium text-blue-900 mb-4">
                            <i class="bi bi-lightning mr-2"></i>
                            Acciones Rápidas
                        </h3>
                        
                        <div class="space-y-3">
                            <a href="<?= $media->url ?>" 
                               target="_blank"
                               class="block w-full text-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="bi bi-download mr-2"></i>
                                Descargar Archivo
                            </a>
                            
                            <button type="button" 
                                    onclick="copyUrl()"
                                    class="block w-full text-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                                <i class="bi bi-clipboard mr-2"></i>
                                Copiar URL
                            </button>
                            
                            <button type="button" 
                                    onclick="deleteMedia(<?= $media->id ?>, '<?= e($media->original_name) ?>')"
                                    class="block w-full text-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                                <i class="bi bi-trash mr-2"></i>
                                Eliminar Archivo
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Botones de Acción -->
            <div class="flex items-center justify-between pt-8 border-t border-gray-200 mt-8" data-aos="fade-up" data-aos-delay="600">
                <a href="<?= url('/contents/media/' . $media->id) ?>" 
                   class="inline-flex items-center px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Cancelar
                </a>
                
                <div class="flex items-center space-x-4">
                    <button type="button" 
                            onclick="resetForm()"
                            class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="bi bi-arrow-clockwise mr-2"></i>
                        Restaurar
                    </button>
                    
                    <button type="submit" 
                            class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="bi bi-check mr-2"></i>
                        Guardar Cambios
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function copyUrl() {
    const url = '<?= $media->url ?>';
    navigator.clipboard.writeText(url).then(function() {
        // Mostrar notificación de éxito
        const button = event.target;
        const originalHTML = button.innerHTML;
        button.innerHTML = '<i class="bi bi-check mr-2"></i>Copiado';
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

function resetForm() {
    // Restaurar valores originales
    document.getElementById('title').value = '<?= e($media->title) ?>';
    document.getElementById('alt_text').value = '<?= e($media->alt_text) ?>';
    document.getElementById('description').value = '<?= e($media->description) ?>';
    document.getElementById('status').value = '<?= $media->status ?>';
}
</script>

<?php $this->stop(); ?>
