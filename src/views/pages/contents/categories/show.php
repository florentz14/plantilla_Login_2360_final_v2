<?php
$title = 'Ver Categoría';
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
                <div class="w-12 h-12 rounded-lg flex items-center justify-center mr-4" style="background-color: <?= e($category->color) ?>20">
                    <i class="<?= e($category->icon ?: 'bi bi-folder') ?> text-2xl" style="color: <?= e($category->color) ?>"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900"><?= e($category->name) ?></h1>
                    <p class="text-gray-600 mt-1"><?= e($category->description) ?></p>
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="<?= url('/contents/categories/' . $category->id . '/edit') ?>" 
                   class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="bi bi-pencil mr-2"></i>
                    Editar
                </a>
                <a href="<?= url('/contents/categories') ?>" 
                   class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Volver
                </a>
            </div>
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
                        <span class="text-gray-600 ml-2"><?= e($category->slug) ?></span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">ID:</span>
                        <span class="text-gray-600 ml-2">#<?= $category->id ?></span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Estado:</span>
                        <span class="px-2 py-1 rounded-full text-xs font-medium <?= $category->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                            <?= $category->status === 'active' ? 'Activa' : 'Inactiva' ?>
                        </span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Orden:</span>
                        <span class="text-gray-600 ml-2"><?= $category->sort_order ?></span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Creada:</span>
                        <span class="text-gray-600 ml-2"><?= date('d/m/Y H:i', strtotime($category->created_at)) ?></span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Actualizada:</span>
                        <span class="text-gray-600 ml-2"><?= date('d/m/Y H:i', strtotime($category->updated_at)) ?></span>
                    </div>
                </div>
            </div>

            <!-- Categoría Padre -->
            <?php if ($category->parent): ?>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="200">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Categoría Padre</h3>
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center mr-3" style="background-color: <?= e($category->parent->color) ?>20">
                        <i class="<?= e($category->parent->icon ?: 'bi bi-folder') ?>" style="color: <?= e($category->parent->color) ?>"></i>
                    </div>
                    <a href="<?= url('/contents/categories/' . $category->parent->id) ?>" 
                       class="text-blue-600 hover:text-blue-800 font-medium">
                        <?= e($category->parent->name) ?>
                    </a>
                </div>
            </div>
            <?php endif; ?>

            <!-- Subcategorías -->
            <?php if ($category->children->count() > 0): ?>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="300">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Subcategorías (<?= $category->children->count() ?>)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php foreach ($category->children as $child): ?>
                    <div class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center mr-3" style="background-color: <?= e($child->color) ?>20">
                            <i class="<?= e($child->icon ?: 'bi bi-folder') ?>" style="color: <?= e($child->color) ?>"></i>
                        </div>
                        <div class="flex-1">
                            <a href="<?= url('/contents/categories/' . $child->id) ?>" 
                               class="text-blue-600 hover:text-blue-800 font-medium">
                                <?= e($child->name) ?>
                            </a>
                            <p class="text-xs text-gray-500"><?= $child->posts_count ?> posts</p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Posts de esta Categoría -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="400">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Posts en esta Categoría (<?= $category->posts_count ?>)</h3>
                    <a href="<?= url('/contents/posts?category=' . $category->id) ?>" 
                       class="text-blue-600 hover:text-blue-800 text-sm">
                        Ver todos
                    </a>
                </div>
                
                <?php if ($category->posts->count() > 0): ?>
                    <div class="space-y-4">
                        <?php foreach ($category->posts->take(5) as $post): ?>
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
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-gray-500 text-center py-8">No hay posts en esta categoría</p>
                <?php endif; ?>
            </div>

        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            
            <!-- Acciones Rápidas -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="100">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Acciones Rápidas</h3>
                <div class="space-y-3">
                    <a href="<?= url('/contents/categories/' . $category->id . '/edit') ?>" 
                       class="w-full flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="bi bi-pencil mr-2"></i>
                        Editar Categoría
                    </a>
                    
                    <a href="<?= url('/contents/categories/create?parent=' . $category->id) ?>" 
                       class="w-full flex items-center justify-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                        <i class="bi bi-plus mr-2"></i>
                        Crear Subcategoría
                    </a>
                    
                    <a href="<?= url('/contents/posts/create?category=' . $category->id) ?>" 
                       class="w-full flex items-center justify-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                        <i class="bi bi-file-plus mr-2"></i>
                        Nuevo Post
                    </a>
                </div>
            </div>

            <!-- Estadísticas -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="200">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Estadísticas</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Posts:</span>
                        <span class="font-medium"><?= number_format($category->posts_count) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subcategorías:</span>
                        <span class="font-medium"><?= number_format($category->children->count()) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Vistas Totales:</span>
                        <span class="font-medium"><?= number_format($category->total_views) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Comentarios:</span>
                        <span class="font-medium"><?= number_format($category->total_comments) ?></span>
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
                            <div class="w-6 h-6 rounded border border-gray-300 mr-2" style="background-color: <?= e($category->color) ?>"></div>
                            <span class="text-sm text-gray-600"><?= e($category->color) ?></span>
                        </div>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-700">Icono:</span>
                        <div class="flex items-center mt-2">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center mr-2" style="background-color: <?= e($category->color) ?>20">
                                <i class="<?= e($category->icon ?: 'bi bi-folder') ?>" style="color: <?= e($category->color) ?>"></i>
                            </div>
                            <span class="text-sm text-gray-600"><?= e($category->icon ?: 'bi bi-folder') ?></span>
                </div>
            </div>
        </div>
        <!-- Breadcrumb Manual -->
        <div class="flex items-center text-sm text-gray-500 mt-4">
            <?= breadcrumb_manual([
                ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                ['text' => 'Contenidos', 'url' => '/contents'],
                ['text' => 'Categorías', 'url' => '/contents/categories'],
                ['text' => 'Ver', 'url' => null]
            ]) ?>
        </div>
    </div>

        </div>
    </div>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts') ?>
<script>
// Scripts específicos para la visualización de categorías
</script>
<?php $this->stop() ?>
