<?php
/**
 * Migrar Blog Posts
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Migrar Blog Posts',
    'active' => 'tools'
]); ?>

<?php $this->start('main_content'); ?>

<!-- Header Section -->
<div class="bg-gradient-to-r from-green-600 to-green-700 rounded-lg shadow-sm">
    <div class="px-6 py-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl font-bold text-white">Migrar Blog Posts</h1>
                <p class="mt-1 text-sm text-green-100">
                    Migra contenido de blog entre sistemas
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="<?= url('/tools') ?>"
                   class="inline-flex items-center justify-center px-4 py-2 bg-white text-green-600 border border-transparent rounded-lg font-semibold text-sm hover:bg-green-50 focus:bg-green-50 active:bg-green-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-green-600 transition ease-in-out duration-150 shadow-sm">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Volver a Herramientas
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Migration Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-6">
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-file-text text-blue-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Total Posts</p>
                <p class="text-2xl font-bold text-gray-900"><?= $migrationStats['total_posts'] ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-check-circle text-green-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Publicados</p>
                <p class="text-2xl font-bold text-gray-900"><?= $migrationStats['published_posts'] ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-pencil text-yellow-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Borradores</p>
                <p class="text-2xl font-bold text-gray-900"><?= $migrationStats['draft_posts'] ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-arrow-up-right-square text-purple-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Migrados</p>
                <p class="text-2xl font-bold text-gray-900"><?= $migrationStats['migrated_posts'] ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Migration Tools -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
    <!-- Export Posts -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center mb-4">
            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                <i class="bi bi-download text-green-600"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-lg font-semibold text-gray-900">Exportar Posts</h3>
                <p class="text-sm text-gray-500">Exporta posts para migración</p>
            </div>
        </div>

        <form id="exportForm" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Formato de Exportación</label>
                <select name="format" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    <option value="json">JSON</option>
                    <option value="xml">XML</option>
                    <option value="csv">CSV</option>
                    <option value="wordpress">WordPress WXR</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Filtros</label>
                <select name="filter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    <option value="all">Todos los Posts</option>
                    <option value="published">Solo Publicados</option>
                    <option value="draft">Solo Borradores</option>
                    <option value="recent">Últimos 30 días</option>
                </select>
            </div>
            
            <div class="flex items-center">
                <input type="checkbox" name="include_media" id="include_media" class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                <label for="include_media" class="ml-2 block text-sm text-gray-700">
                    Incluir archivos multimedia
                </label>
            </div>
            
            <button type="submit" 
                    class="w-full inline-flex items-center justify-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors">
                <i class="bi bi-download mr-2"></i>
                Exportar Posts
            </button>
        </form>
    </div>

    <!-- Import Posts -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center mb-4">
            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                <i class="bi bi-upload text-blue-600"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-lg font-semibold text-gray-900">Importar Posts</h3>
                <p class="text-sm text-gray-500">Importa posts desde archivos</p>
            </div>
        </div>

        <form id="importForm" class="space-y-4" enctype="multipart/form-data">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Formato del Archivo</label>
                <select name="format" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="json">JSON</option>
                    <option value="xml">XML</option>
                    <option value="csv">CSV</option>
                    <option value="wordpress">WordPress WXR</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Archivo</label>
                <input type="file" name="file" accept=".json,.xml,.csv,.wxr" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            <div class="flex items-center">
                <input type="checkbox" name="update_existing" id="update_existing" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                <label for="update_existing" class="ml-2 block text-sm text-gray-700">
                    Actualizar posts existentes
                </label>
            </div>
            
            <button type="submit" 
                    class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                <i class="bi bi-upload mr-2"></i>
                Importar Posts
            </button>
        </form>
    </div>
</div>

<!-- Recent Posts -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-gray-900">Posts Recientes</h3>
        <span class="text-sm text-gray-500">Total: <?= $posts->total() ?> posts</span>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Título</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Categoría</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Autor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Migrado</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if ($posts->count() > 0): ?>
                    <?php foreach ($posts as $post): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-900">
                                <div class="max-w-xs truncate"><?= e($post->title) ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                    <?= $post->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' ?>">
                                    <?= ucfirst($post->status) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?= $post->category->name ?? 'Sin categoría' ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?= $post->author->name ?? 'N/A' ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?= $post->created_at->format('d/m/Y') ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php if ($post->migrated): ?>
                                    <span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                        <i class="bi bi-check mr-1"></i>
                                        Sí
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                        <i class="bi bi-x mr-1"></i>
                                        No
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                            No hay posts disponibles
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($posts->hasPages()): ?>
        <div class="mt-4 flex items-center justify-between">
            <div class="text-sm text-gray-700">
                Mostrando <?= $posts->firstItem() ?> a <?= $posts->lastItem() ?> de <?= $posts->total() ?> resultados
            </div>
            <div class="flex space-x-2">
                <?php if ($posts->previousPageUrl()): ?>
                    <a href="<?= $posts->previousPageUrl() ?>" 
                       class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                        Anterior
                    </a>
                <?php endif; ?>
                
                <?php if ($posts->nextPageUrl()): ?>
                    <a href="<?= $posts->nextPageUrl() ?>" 
                       class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                        Siguiente
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Migration History -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Historial de Migraciones</h3>
    
    <div class="space-y-3">
        <div class="flex items-center p-3 bg-green-50 border border-green-200 rounded-lg">
            <i class="bi bi-check-circle text-green-600 mr-3"></i>
            <div>
                <div class="font-medium text-green-800">Migración exitosa</div>
                <div class="text-sm text-green-700">25 posts migrados desde WordPress - 2023-10-27 10:30:00</div>
            </div>
        </div>
        
        <div class="flex items-center p-3 bg-blue-50 border border-blue-200 rounded-lg">
            <i class="bi bi-info-circle text-blue-600 mr-3"></i>
            <div>
                <div class="font-medium text-blue-800">Exportación completada</div>
                <div class="text-sm text-blue-700">15 posts exportados en formato JSON - 2023-10-26 15:45:00</div>
            </div>
        </div>
        
        <div class="flex items-center p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
            <i class="bi bi-exclamation-triangle text-yellow-600 mr-3"></i>
            <div>
                <div class="font-medium text-yellow-800">Migración parcial</div>
                <div class="text-sm text-yellow-700">10 de 15 posts migrados exitosamente - 2023-10-25 09:15:00</div>
            </div>
        </div>
    </div>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
document.getElementById('exportForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('<?= url('/tools/blog/export') ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.blob())
    .then(blob => {
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'blog_export_' + new Date().toISOString().slice(0, 19).replace(/:/g, '-') + '.' + formData.get('format');
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
        document.body.removeChild(a);
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al exportar posts');
    });
});

document.getElementById('importForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('<?= url('/tools/blog/import') ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al importar posts');
    });
});
</script>
<?php $this->stop(); ?>
