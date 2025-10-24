<?php
$title = 'Subir Archivo Multimedia';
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
        <h1 class="text-3xl font-bold text-gray-900">Subir Archivo Multimedia</h1>
        <p class="text-gray-600 mt-2">Sube imágenes, videos o documentos para usar en tu blog</p>
        <!-- Breadcrumb Manual -->
        <div class="flex items-center text-sm text-gray-500 mt-4">
            <?= breadcrumb_manual([
                ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                ['text' => 'Contenidos', 'url' => '/contents'],
                ['text' => 'Medios', 'url' => '/contents/media'],
                ['text' => 'Crear', 'url' => null]
            ]) ?>
        </div>
    </div>

    <form action="<?= url('/contents/media') ?>" method="POST" enctype="multipart/form-data" id="mediaForm">
        <div class="max-w-4xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Contenido Principal -->
                <div class="lg:col-span-2 space-y-8">
                    
                    <!-- Archivo -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="100">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Archivo</h3>
                        
                        <div class="space-y-4">
                            <!-- Zona de subida -->
                            <div id="dropZone" 
                                 class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-blue-400 transition-colors cursor-pointer">
                                <i class="bi bi-cloud-upload text-4xl text-gray-400 mb-4"></i>
                                <p class="text-lg font-medium text-gray-900 mb-2">Arrastra y suelta tu archivo aquí</p>
                                <p class="text-gray-600 mb-4">o haz clic para seleccionar</p>
                                <input type="file" 
                                       id="media_file" 
                                       name="media_file" 
                                       required
                                       accept="image/*,video/*,.pdf,.txt,.doc,.docx"
                                       class="hidden">
                                <button type="button" 
                                        onclick="document.getElementById('media_file').click()"
                                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                    <i class="bi bi-upload mr-2"></i>
                                    Seleccionar Archivo
                                </button>
                            </div>
                            
                            <!-- Información del archivo seleccionado -->
                            <div id="fileInfo" class="hidden bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center space-x-4">
                                    <div id="fileIcon" class="text-2xl"></div>
                                    <div class="flex-1">
                                        <p id="fileName" class="font-medium text-gray-900"></p>
                                        <p id="fileSize" class="text-sm text-gray-600"></p>
                                    </div>
                                    <button type="button" 
                                            onclick="clearFile()"
                                            class="text-red-600 hover:text-red-800">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Tipos de archivo permitidos -->
                            <div class="text-sm text-gray-600">
                                <p class="font-medium mb-2">Tipos de archivo permitidos:</p>
                                <div class="grid grid-cols-2 gap-2">
                                    <div class="flex items-center space-x-2">
                                        <i class="bi bi-image text-green-600"></i>
                                        <span>Imágenes (JPG, PNG, GIF, WebP)</span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <i class="bi bi-play-circle text-blue-600"></i>
                                        <span>Videos (MP4, WebM)</span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <i class="bi bi-file-earmark text-gray-600"></i>
                                        <span>Documentos (PDF, TXT, DOC, DOCX)</span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <i class="bi bi-info-circle text-yellow-600"></i>
                                        <span>Tamaño máximo: 10MB</span>
                                    </div>
                                </div>
                            </div>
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
                                       value="<?= e($_POST['title'] ?? '') ?>"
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
                                       value="<?= e($_POST['alt_text'] ?? '') ?>"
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
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"><?= e($_POST['description'] ?? '') ?></textarea>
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
                                    <option value="active" <?= ($_POST['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Activo</option>
                                    <option value="inactive" <?= ($_POST['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactivo</option>
                                    <option value="archived" <?= ($_POST['status'] ?? '') === 'archived' ? 'selected' : '' ?>>Archivado</option>
                                </select>
                            </div>
                            
                            <div class="text-sm text-gray-600">
                                <p><strong>Activo:</strong> Visible y disponible para uso</p>
                                <p><strong>Inactivo:</strong> No visible pero conservado</p>
                                <p><strong>Archivado:</strong> Almacenado para referencia</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Información de Subida -->
                    <div class="bg-blue-50 rounded-lg border border-blue-200 p-6" data-aos="fade-up" data-aos-delay="400">
                        <h3 class="text-lg font-medium text-blue-900 mb-4">
                            <i class="bi bi-info-circle mr-2"></i>
                            Información
                        </h3>
                        
                        <div class="space-y-3 text-sm text-blue-800">
                            <div class="flex items-start space-x-2">
                                <i class="bi bi-shield-check text-blue-600 mt-0.5"></i>
                                <p>Los archivos se almacenan de forma segura</p>
                            </div>
                            <div class="flex items-start space-x-2">
                                <i class="bi bi-clock text-blue-600 mt-0.5"></i>
                                <p>El proceso puede tomar unos segundos</p>
                            </div>
                            <div class="flex items-start space-x-2">
                                <i class="bi bi-arrow-repeat text-blue-600 mt-0.5"></i>
                                <p>Puedes editar la información después</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Botones de Acción -->
            <div class="flex items-center justify-between pt-8 border-t border-gray-200 mt-8" data-aos="fade-up" data-aos-delay="500">
                <a href="<?= url('/contents/media') ?>" 
                   class="inline-flex items-center px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Volver a Medios
                </a>
                
                <div class="flex items-center space-x-4">
                    <button type="button" 
                            onclick="resetForm()"
                            class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="bi bi-arrow-clockwise mr-2"></i>
                        Limpiar
                    </button>
                    
                    <button type="submit" 
                            class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="bi bi-upload mr-2"></i>
                        Subir Archivo
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
// Zona de arrastrar y soltar
const dropZone = document.getElementById('dropZone');
const fileInput = document.getElementById('media_file');
const fileInfo = document.getElementById('fileInfo');

// Prevenir comportamiento por defecto
['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
    dropZone.addEventListener(eventName, preventDefaults, false);
    document.body.addEventListener(eventName, preventDefaults, false);
});

// Resaltar zona de drop
['dragenter', 'dragover'].forEach(eventName => {
    dropZone.addEventListener(eventName, highlight, false);
});

['dragleave', 'drop'].forEach(eventName => {
    dropZone.addEventListener(eventName, unhighlight, false);
});

// Manejar archivos soltados
dropZone.addEventListener('drop', handleDrop, false);

// Manejar selección de archivo
fileInput.addEventListener('change', handleFileSelect);

function preventDefaults(e) {
    e.preventDefault();
    e.stopPropagation();
}

function highlight(e) {
    dropZone.classList.add('border-blue-400', 'bg-blue-50');
}

function unhighlight(e) {
    dropZone.classList.remove('border-blue-400', 'bg-blue-50');
}

function handleDrop(e) {
    const dt = e.dataTransfer;
    const files = dt.files;
    
    if (files.length > 0) {
        fileInput.files = files;
        handleFileSelect({ target: { files: files } });
    }
}

function handleFileSelect(e) {
    const file = e.target.files[0];
    if (file) {
        showFileInfo(file);
    }
}

function showFileInfo(file) {
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    const fileIcon = document.getElementById('fileIcon');
    
    fileName.textContent = file.name;
    fileSize.textContent = formatFileSize(file.size);
    
    // Determinar icono según tipo
    if (file.type.startsWith('image/')) {
        fileIcon.innerHTML = '<i class="bi bi-image text-green-600"></i>';
    } else if (file.type.startsWith('video/')) {
        fileIcon.innerHTML = '<i class="bi bi-play-circle text-blue-600"></i>';
    } else {
        fileIcon.innerHTML = '<i class="bi bi-file-earmark text-gray-600"></i>';
    }
    
    fileInfo.classList.remove('hidden');
    dropZone.classList.add('hidden');
}

function clearFile() {
    fileInput.value = '';
    fileInfo.classList.add('hidden');
    dropZone.classList.remove('hidden');
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

function resetForm() {
    document.getElementById('mediaForm').reset();
    clearFile();
}

// Validación del formulario
document.getElementById('mediaForm').addEventListener('submit', function(e) {
    const file = fileInput.files[0];
    if (!file) {
        e.preventDefault();
        alert('Por favor selecciona un archivo.');
        return;
    }
    
    // Validar tamaño (10MB)
    if (file.size > 10 * 1024 * 1024) {
        e.preventDefault();
        alert('El archivo es demasiado grande. Máximo 10MB.');
        return;
    }
    
    // Validar tipo de archivo
    const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'video/mp4', 'video/webm', 'application/pdf', 'text/plain'];
    if (!allowedTypes.includes(file.type)) {
        e.preventDefault();
        alert('Tipo de archivo no permitido.');
        return;
    }
});
</script>

<?php $this->stop(); ?>
