<?php
$title = 'Ver Tag';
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
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <div class="mr-4">
                    <span class="inline-flex items-center px-4 py-2 rounded-full text-lg font-medium text-white" 
                          style="background-color: <?= e($tag->color) ?>">
                        <?= e($tag->name) ?>
                    </span>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900"><?= e($tag->name) ?></h1>
                    <p class="text-gray-600 mt-1"><?= e($tag->description) ?></p>
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="<?= url('/contents/tags/' . $tag->id . '/edit') ?>" 
                   class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="bi bi-pencil mr-2"></i>
                    Editar
                </a>
                <a href="<?= url('/contents/tags') ?>" 
                   class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Volver
                </a>
            </div>
        </div>
        <!-- Breadcrumb Manual -->
        <div class="flex items-center text-sm text-gray-500 mt-4">
            <?= breadcrumb_manual([
                ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                ['text' => 'Contenidos', 'url' => '/contents'],
                ['text' => 'Tags', 'url' => '/contents/tags'],
                ['text' => 'Ver', 'url' => null]
            ]) ?>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Contenido Principal -->
        <div class="lg:col-span-2 space-y-8">
            
            <!-- Información General -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="100">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Información General</h3>
                
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="font-medium text-gray-700">Slug:</span>
                        <span class="text-gray-600 ml-2"><?= e($tag->slug) ?></span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">ID:</span>
                        <span class="text-gray-600 ml-2">#<?= $tag->id ?></span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Estado:</span>
                        <span class="px-2 py-1 rounded-full text-xs font-medium <?= $tag->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                            <?= $tag->status === 'active' ? 'Activo' : 'Inactivo' ?>
                        </span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Color:</span>
                        <div class="flex items-center mt-1">
                            <div class="w-4 h-4 rounded border border-gray-300 mr-2" style="background-color: <?= e($tag->color) ?>"></div>
                            <span class="text-gray-600"><?= e($tag->color) ?></span>
                        </div>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Creado:</span>
                        <span class="text-gray-600 ml-2"><?= date('d/m/Y H:i', strtotime($tag->created_at)) ?></span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Actualizado:</span>
                        <span class="text-gray-600 ml-2"><?= date('d/m/Y H:i', strtotime($tag->updated_at)) ?></span>
                    </div>
                </div>
            </div>

            <!-- Posts con este Tag -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="200">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Posts con este Tag (<?= $tag->posts_count ?>)</h3>
                    <a href="<?= url('/contents/posts?tag=' . $tag->id) ?>" 
                       class="text-blue-600 hover:text-blue-800 text-sm">
                        Ver todos
                    </a>
                </div>
                
                <?php if ($tag->posts->count() > 0): ?>
                    <div class="space-y-4">
                        <?php foreach ($tag->posts->take(10) as $post): ?>
                        <div class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <div class="flex-1">
                                <a href="<?= url('/contents/posts/' . $post->id) ?>" 
                                   class="text-blue-600 hover:text-blue-800 font-medium">
                                    <?= e($post->title) ?>
                                </a>
                                <div class="flex items-center space-x-4 text-xs text-gray-500 mt-1">
                                    <span class="flex items-center">
                                        <i class="bi bi-person mr-1"></i>
                                        <?= e($post->author->name) ?>
                                    </span>
                                    <span class="flex items-center">
                                        <i class="bi bi-calendar mr-1"></i>
                                        <?= date('d/m/Y', strtotime($post->created_at)) ?>
                                    </span>
                                    <span class="px-2 py-1 rounded-full text-xs <?= $post->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' ?>">
                                        <?= $post->status === 'published' ? 'Publicado' : 'Borrador' ?>
                                    </span>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <?php foreach ($post->categories as $category): ?>
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium text-white" 
                                      style="background-color: <?= e($category->color) ?>">
                                    <?= e($category->name) ?>
                                </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-gray-500 text-center py-8">No hay posts con este tag</p>
                <?php endif; ?>
            </div>

            <!-- Tags Relacionados -->
            <?php if ($relatedTags->count() > 0): ?>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="300">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Tags Relacionados</h3>
                <div class="flex flex-wrap gap-2">
                    <?php foreach ($relatedTags as $relatedTag): ?>
                    <a href="<?= url('/contents/tags/' . $relatedTag->id) ?>" 
                       class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium text-white hover:opacity-80 transition-opacity" 
                       style="background-color: <?= e($relatedTag->color) ?>">
                        <?= e($relatedTag->name) ?>
                        <span class="ml-1 text-xs opacity-75">(<?= $relatedTag->posts_count ?>)</span>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            
            <!-- Acciones Rápidas -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="100">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Acciones Rápidas</h3>
                <div class="space-y-3">
                    <a href="<?= url('/contents/tags/' . $tag->id . '/edit') ?>" 
                       class="w-full flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="bi bi-pencil mr-2"></i>
                        Editar Tag
                    </a>
                    
                    <a href="<?= url('/contents/posts/create?tag=' . $tag->id) ?>" 
                       class="w-full flex items-center justify-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                        <i class="bi bi-file-plus mr-2"></i>
                        Nuevo Post
                    </a>
                    
                    <button onclick="openMergeModal()" 
                            class="w-full flex items-center justify-center px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors">
                        <i class="bi bi-arrow-left-right mr-2"></i>
                        Fusionar Tag
                    </button>
                </div>
            </div>

            <!-- Estadísticas -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="200">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Estadísticas</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Posts:</span>
                        <span class="font-medium"><?= number_format($tag->posts_count) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Vistas Totales:</span>
                        <span class="font-medium"><?= number_format($tag->total_views) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Comentarios:</span>
                        <span class="font-medium"><?= number_format($tag->total_comments) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Likes:</span>
                        <span class="font-medium"><?= number_format($tag->total_likes) ?></span>
                    </div>
                </div>
            </div>

            <!-- Apariencia -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="300">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Apariencia</h3>
                <div class="space-y-4">
                    <div>
                        <span class="text-sm font-medium text-gray-700">Color:</span>
                        <div class="flex items-center mt-2">
                            <div class="w-6 h-6 rounded border border-gray-300 mr-2" style="background-color: <?= e($tag->color) ?>"></div>
                            <span class="text-sm text-gray-600"><?= e($tag->color) ?></span>
                        </div>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-700">Vista Previa:</span>
                        <div class="mt-2 flex justify-center">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium text-white" 
                                  style="background-color: <?= e($tag->color) ?>">
                                <?= e($tag->name) ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Modal para fusionar tags -->
<div id="mergeModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
            <div class="p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Fusionar Tag</h3>
                <p class="text-sm text-gray-600 mb-4">
                    Selecciona el tag con el que quieres fusionar "<?= e($tag->name) ?>". 
                    Todos los posts de este tag se moverán al tag seleccionado.
                </p>
                
                <form action="<?= url('/contents/tags/' . $tag->id . '/merge') ?>" method="POST">
                    <div class="mb-4">
                        <label for="target_tag" class="block text-sm font-medium text-gray-700 mb-2">
                            Tag de destino
                        </label>
                        <select id="target_tag" name="target_tag" required 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Selecciona un tag</option>
                            <?php foreach ($availableTags as $availableTag): ?>
                                <?php if ($availableTag->id !== $tag->id): ?>
                                <option value="<?= $availableTag->id ?>">
                                    <?= e($availableTag->name) ?> (<?= $availableTag->posts_count ?> posts)
                                </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="flex space-x-3">
                        <button type="submit" 
                                class="flex-1 px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors">
                            <i class="bi bi-arrow-left-right mr-2"></i>
                            Fusionar
                        </button>
                        <button type="button" 
                                onclick="closeMergeModal()"
                                class="flex-1 px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts') ?>
<script>
function openMergeModal() {
    document.getElementById('mergeModal').classList.remove('hidden');
}

function closeMergeModal() {
    document.getElementById('mergeModal').classList.add('hidden');
}

// Cerrar modal al hacer clic fuera
document.getElementById('mergeModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeMergeModal();
    }
});
</script>
<?php $this->stop() ?>
