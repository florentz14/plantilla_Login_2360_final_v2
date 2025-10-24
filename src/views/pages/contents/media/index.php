<?php
$title = 'Gestión de Medios';
$active = 'contents';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>

<div class="container mx-auto px-4 py-8">
    <!-- Header Optimizado con Breadcrumb -->
    <div class="mb-8 relative overflow-hidden">
        <div class="bg-gradient-to-br from-purple-600 via-violet-600 to-fuchsia-700 rounded-2xl shadow-2xl p-8">
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="media-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                            <circle cx="20" cy="20" r="2" fill="white"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#media-pattern)"/>
                </svg>
            </div>
            
            <div class="relative z-10">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6 mb-6">
                    <div class="flex items-start space-x-4 flex-1">
                        <div class="hidden md:block p-4 bg-white/10 backdrop-blur-sm rounded-2xl">
                            <i class="bi bi-images text-4xl text-white"></i>
                        </div>
                        
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">
                                    Gestión de Medios
                                </h1>
                                <span class="hidden md:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm">
                                    <i class="bi bi-database mr-1"></i>
                                    <?= $media->total() ?? 0 ?> archivos
                                </span>
                            </div>
                            <p class="text-purple-100 text-base md:text-lg">
                                Administra los archivos multimedia del blog
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex flex-row gap-3 md:self-start">
                        <button onclick="exportMedia()" 
                                class="inline-flex items-center justify-center px-5 py-3 bg-white/10 hover:bg-white/20 text-white rounded-xl font-medium transition-all duration-200 backdrop-blur-sm border border-white/20 hover:border-white/30 hover:scale-105 transform">
                            <i class="bi bi-download mr-2"></i>
                            <span class="hidden sm:inline">Exportar</span>
                        </button>
                        
                        <a href="<?= url('/contents/media/create') ?>" 
                           class="inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-gray-50 text-purple-600 rounded-xl font-semibold transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105 transform">
                            <i class="bi bi-upload mr-2 text-lg"></i>
                            Subir
                        </a>
                    </div>
                </div>
                
                <div class="flex items-center text-sm text-purple-200">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Contenidos', 'url' => '/contents'],
                        ['text' => 'Medios', 'url' => null]
                    ]) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Media Statistics Section - Diseño Creativo -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="relative overflow-hidden bg-gradient-to-br from-purple-50 via-violet-100 to-fuchsia-100 rounded-2xl shadow-sm border border-purple-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-400/20 to-violet-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-violet-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-images text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-purple-800">Total Archivos</p>
                                <p class="text-3xl font-bold text-purple-900"><?= $media->total() ?? 0 ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-purple-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-purple-800 font-medium">Todos los archivos</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="relative overflow-hidden bg-gradient-to-br from-blue-50 via-blue-100 to-indigo-100 rounded-2xl shadow-sm border border-blue-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-400/20 to-indigo-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-file-image text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-blue-800">Imágenes</p>
                                <p class="text-3xl font-bold text-blue-900">
                                    <?= $imageCount ?? 0 ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-blue-800 font-medium">Archivos de imagen</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="relative overflow-hidden bg-gradient-to-br from-green-50 via-emerald-100 to-teal-100 rounded-2xl shadow-sm border border-green-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-400/20 to-emerald-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-file-play text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-green-800">Videos</p>
                                <p class="text-3xl font-bold text-green-900">
                                    <?= $videoCount ?? 0 ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-green-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-green-800 font-medium">Archivos de video</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="relative overflow-hidden bg-gradient-to-br from-orange-50 via-amber-100 to-yellow-100 rounded-2xl shadow-sm border border-orange-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-orange-400/20 to-amber-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-amber-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-file-earmark text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-orange-800">Documentos</p>
                                <p class="text-3xl font-bold text-orange-900">
                                    <?= $documentCount ?? 0 ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-orange-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-orange-800 font-medium">Documentos</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-folder text-blue-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total</p>
                    <p class="text-2xl font-semibold text-gray-900">
                        <?= $totalCount ?? 0 ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-image text-green-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Imágenes</p>
                    <p class="text-2xl font-semibold text-gray-900">
                        <?= $imageCount ?? 0 ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-play-circle text-purple-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Videos</p>
                    <p class="text-2xl font-semibold text-gray-900">
                        <?= $videoCount ?? 0 ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-file-earmark text-gray-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Documentos</p>
                    <p class="text-2xl font-semibold text-gray-900">
                        <?= $documentCount ?? 0 ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros y Búsqueda -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8" data-aos="fade-up" data-aos-delay="200">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Buscar</label>
                <input type="text" 
                       id="search" 
                       name="search" 
                       value="<?= e($_GET['search'] ?? '') ?>"
                       placeholder="Buscar por nombre, título o descripción..."
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            
            <div>
                <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Tipo</label>
                <select id="type" 
                        name="type" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Todos los tipos</option>
                    <option value="image" <?= ($_GET['type'] ?? '') === 'image' ? 'selected' : '' ?>>Imágenes</option>
                    <option value="video" <?= ($_GET['type'] ?? '') === 'video' ? 'selected' : '' ?>>Videos</option>
                    <option value="document" <?= ($_GET['type'] ?? '') === 'document' ? 'selected' : '' ?>>Documentos</option>
                </select>
            </div>
            
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
                <select id="status" 
                        name="status" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Todos los estados</option>
                    <option value="active" <?= ($_GET['status'] ?? '') === 'active' ? 'selected' : '' ?>>Activo</option>
                    <option value="inactive" <?= ($_GET['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactivo</option>
                    <option value="archived" <?= ($_GET['status'] ?? '') === 'archived' ? 'selected' : '' ?>>Archivado</option>
                </select>
            </div>
            
            <div class="flex items-end">
                <button type="button" 
                        onclick="applyFilters()"
                        class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="bi bi-search mr-2"></i>
                    Filtrar
                </button>
            </div>
        </div>
    </div>

    <!-- Lista de Medios -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200" data-aos="fade-up" data-aos-delay="300">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Archivos Multimedia</h3>
        </div>
        
        <?php if (!empty($media) && $media->count() > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 p-6">
                <?php foreach ($media as $file): ?>
                    <div class="bg-gray-50 rounded-lg border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                        <!-- Preview del archivo -->
                        <div class="aspect-square bg-gray-100 flex items-center justify-center">
                            <?php if ($file->isImage()): ?>
                                <img src="<?= $file->url ?>" 
                                     alt="<?= e($file->alt_text) ?>" 
                                     class="w-full h-full object-cover">
                            <?php elseif ($file->isVideo()): ?>
                                <div class="text-center">
                                    <i class="bi bi-play-circle text-4xl text-blue-600 mb-2"></i>
                                    <p class="text-sm text-gray-600">Video</p>
                                </div>
                            <?php else: ?>
                                <div class="text-center">
                                    <i class="bi bi-file-earmark text-4xl text-gray-600 mb-2"></i>
                                    <p class="text-sm text-gray-600"><?= strtoupper($file->extension) ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Información del archivo -->
                        <div class="p-4">
                            <h4 class="font-medium text-gray-900 truncate" title="<?= e($file->title ?: $file->original_name) ?>">
                                <?= e($file->title ?: $file->original_name) ?>
                            </h4>
                            
                            <div class="mt-2 space-y-1 text-sm text-gray-600">
                                <p><span class="font-medium">Tipo:</span> <?= ucfirst($file->type) ?></p>
                                <p><span class="font-medium">Tamaño:</span> <?= $file->formatted_size ?></p>
                                <p><span class="font-medium">Estado:</span> 
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium <?= $file->status_background_color ?> <?= $file->status_color ?>">
                                        <?= $file->status_text ?>
                                    </span>
                                </p>
                            </div>
                            
                            <!-- Acciones -->
                            <div class="mt-4 flex items-center justify-between">
                                <div class="flex space-x-2">
                                    <a href="<?= url('/contents/media/' . $file->id) ?>" 
                                       class="text-blue-600 hover:text-blue-800 text-sm">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= url('/contents/media/' . $file->id . '/edit') ?>" 
                                       class="text-green-600 hover:text-green-800 text-sm">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button onclick="deleteMedia(<?= $file->id ?>, '<?= e($file->original_name) ?>')" 
                                            class="text-red-600 hover:text-red-800 text-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                                
                                <a href="<?= $file->url ?>" 
                                   target="_blank" 
                                   class="text-gray-600 hover:text-gray-800 text-sm">
                                    <i class="bi bi-download"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Paginación -->
            <?php if ($media->hasPages()): ?>
                <div class="px-6 py-4 border-t border-gray-200">
                    <?= $media->links() ?>
                </div>
            <?php endif; ?>
            
        <?php else: ?>
            <div class="text-center py-12">
                <i class="bi bi-folder-x text-6xl text-gray-400 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No hay archivos multimedia</h3>
                <p class="text-gray-600 mb-6">Comienza subiendo tu primer archivo multimedia.</p>
                <a href="<?= url('/contents/media/create') ?>" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="bi bi-upload mr-2"></i>
                    Subir Archivo
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function applyFilters() {
    const search = document.getElementById('search').value;
    const type = document.getElementById('type').value;
    const status = document.getElementById('status').value;
    
    const params = new URLSearchParams();
    if (search) params.append('search', search);
    if (type) params.append('type', type);
    if (status) params.append('status', status);
    
    window.location.href = '<?= url('/contents/media') ?>?' + params.toString();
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

function exportMedia(format = 'excel') {
    console.log(`📊 Exportando medios en formato ${format}...`);
    window.location.href = `/contents/media/export?format=${format}`;
}
</script>

<?php $this->stop(); ?>
