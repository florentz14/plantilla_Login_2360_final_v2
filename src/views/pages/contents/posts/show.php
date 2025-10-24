<?php
$title = 'Ver Post';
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
            <div>
                <h1 class="text-3xl font-bold text-gray-900"><?= e($post->title) ?></h1>
                <div class="flex items-center space-x-4 mt-2 text-sm text-gray-600">
                    <span class="flex items-center">
                        <i class="bi bi-person mr-1"></i>
                        <?= e($post->author->name) ?>
                    </span>
                    <span class="flex items-center">
                        <i class="bi bi-calendar mr-1"></i>
                        <?= date('d/m/Y H:i', strtotime($post->created_at)) ?>
                    </span>
                    <span class="flex items-center">
                        <i class="bi bi-eye mr-1"></i>
                        <?= number_format($post->views) ?> vistas
                    </span>
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="<?= url('/contents/posts/' . $post->id . '/edit') ?>" 
                   class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="bi bi-pencil mr-2"></i>
                    Editar
                </a>
                <a href="<?= url('/contents/posts') ?>" 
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
                ['text' => 'Posts', 'url' => '/contents/posts'],
                ['text' => 'Ver', 'url' => null]
            ]) ?>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Contenido Principal -->
        <div class="lg:col-span-2 space-y-8">
            
            <!-- Estado y Metadatos -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="100">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Estado del Post</h3>
                    <span class="px-3 py-1 rounded-full text-sm font-medium <?= $post->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' ?>">
                        <?= $post->status === 'published' ? 'Publicado' : 'Borrador' ?>
                    </span>
                </div>
                
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="font-medium text-gray-700">Slug:</span>
                        <span class="text-gray-600 ml-2"><?= e($post->slug) ?></span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">ID:</span>
                        <span class="text-gray-600 ml-2">#<?= $post->id ?></span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Creado:</span>
                        <span class="text-gray-600 ml-2"><?= date('d/m/Y H:i', strtotime($post->created_at)) ?></span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Actualizado:</span>
                        <span class="text-gray-600 ml-2"><?= date('d/m/Y H:i', strtotime($post->updated_at)) ?></span>
                    </div>
                </div>
            </div>

            <!-- Imagen Destacada -->
            <?php if ($post->featured_image): ?>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="200">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Imagen Destacada</h3>
                <div class="relative">
                    <img src="<?= e($post->featured_image) ?>" 
                         alt="<?= e($post->title) ?>" 
                         class="w-full h-64 object-cover rounded-lg">
                </div>
            </div>
            <?php endif; ?>

            <!-- Contenido -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="300">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Contenido</h3>
                <div class="prose max-w-none">
                    <?= $post->content ?>
                </div>
            </div>

            <!-- Extracto -->
            <?php if ($post->excerpt): ?>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="400">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Extracto</h3>
                <p class="text-gray-700 leading-relaxed"><?= e($post->excerpt) ?></p>
            </div>
            <?php endif; ?>

            <!-- SEO -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="500">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Información SEO</h3>
                <div class="space-y-4">
                    <div>
                        <span class="font-medium text-gray-700">Meta Título:</span>
                        <p class="text-gray-600 mt-1"><?= e($post->meta_title ?: $post->title) ?></p>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Meta Descripción:</span>
                        <p class="text-gray-600 mt-1"><?= e($post->meta_description ?: $post->excerpt) ?></p>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Palabras Clave:</span>
                        <p class="text-gray-600 mt-1"><?= e($post->meta_keywords) ?></p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            
            <!-- Acciones Rápidas -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="100">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Acciones Rápidas</h3>
                <div class="space-y-3">
                    <a href="<?= url('/contents/posts/' . $post->id . '/edit') ?>" 
                       class="w-full flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="bi bi-pencil mr-2"></i>
                        Editar Post
                    </a>
                    
                    <?php if ($post->status === 'published'): ?>
                    <form action="<?= url('/contents/posts/' . $post->id . '/unpublish') ?>" method="POST" class="w-full">
                        <button type="submit" 
                                class="w-full flex items-center justify-center px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors">
                            <i class="bi bi-eye-slash mr-2"></i>
                            Despublicar
                        </button>
                    </form>
                    <?php else: ?>
                    <form action="<?= url('/contents/posts/' . $post->id . '/publish') ?>" method="POST" class="w-full">
                        <button type="submit" 
                                class="w-full flex items-center justify-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                            <i class="bi bi-eye mr-2"></i>
                            Publicar
                        </button>
                    </form>
                    <?php endif; ?>
                    
                    <form action="<?= url('/contents/posts/' . $post->id . '/duplicate') ?>" method="POST" class="w-full">
                        <button type="submit" 
                                class="w-full flex items-center justify-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                            <i class="bi bi-files mr-2"></i>
                            Duplicar
                        </button>
                    </form>
                </div>
            </div>

            <!-- Categorías -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="200">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Categorías</h3>
                <?php if ($post->categories->count() > 0): ?>
                    <div class="space-y-2">
                        <?php foreach ($post->categories as $category): ?>
                        <div class="flex items-center">
                            <span class="w-3 h-3 rounded-full mr-2" style="background-color: <?= e($category->color) ?>"></span>
                            <a href="<?= url('/contents/categories/' . $category->id) ?>" 
                               class="text-blue-600 hover:text-blue-800 text-sm">
                                <?= e($category->name) ?>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-gray-500 text-sm">Sin categorías asignadas</p>
                <?php endif; ?>
            </div>

            <!-- Tags -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="300">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Tags</h3>
                <?php if ($post->tags->count() > 0): ?>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach ($post->tags as $tag): ?>
                        <a href="<?= url('/contents/tags/' . $tag->id) ?>" 
                           class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium text-white" 
                           style="background-color: <?= e($tag->color) ?>">
                            <?= e($tag->name) ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-gray-500 text-sm">Sin tags asignados</p>
                <?php endif; ?>
            </div>

            <!-- Estadísticas -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="400">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Estadísticas</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Vistas:</span>
                        <span class="font-medium"><?= number_format($post->views) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Comentarios:</span>
                        <span class="font-medium"><?= number_format($post->comments_count) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Likes:</span>
                        <span class="font-medium"><?= number_format($post->likes_count) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Palabras:</span>
                        <span class="font-medium"><?= number_format(str_word_count(strip_tags($post->content))) ?></span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts') ?>
<script>
// Scripts específicos para la visualización de posts
</script>
<?php $this->stop() ?>
