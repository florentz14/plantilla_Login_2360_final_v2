<?php
/**
 * Vista de posts por categoría
 * Muestra todos los posts de una categoría específica
 */
?>
<?php $this->layout('layouts/guest', ['title' => ($category->name ?? 'Categoría') . ' - Blog - NovaSolutions']); ?>

<?php $this->start('styles'); ?>
<style>
    .blog-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #87ceeb 100%);
    }
    
    .blog-card {
        transition: all 0.3s ease;
        border: 1px solid #e5e7eb;
    }
    
    .blog-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25 -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    .blog-meta {
        color: #6b7280;
        font-size: 0.875rem;
    }
    
    .blog-excerpt {
        color: #4b5563;
        font-size: 1rem;
        line-height: 1.5;
    }
</style>

<?php $this->stop(); ?>

<div class="container mx-auto px-4 py-8">
    <!-- Header de la Categoría -->
    <div class="text-center mb-12" data-aos="fade-up">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full mb-4"
             style="background-color: <?= e($category->color) ?>">
            <?php if ($category->icon): ?>
                <i class="<?= e($category->icon) ?> text-white text-2xl"></i>
            <?php endif; ?>
        </div>
        <h1 class="text-4xl font-bold text-gray-900 mb-4">
            <?= e($category->name) ?>
        </h1>
        <?php if ($category->description): ?>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                <?= e($category->description) ?>
            </p>
        <?php endif; ?>
        <p class="text-gray-500 mt-2">
            <?= $category->posts_count ?> post<?= $category->posts_count !== 1 ? 's' : '' ?>
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Contenido Principal -->
        <div class="lg:col-span-2">
            <!-- Listado de Posts -->
            <?php if ($posts->isNotEmpty()): ?>
                <div class="space-y-8">
                    <?php foreach ($posts as $index => $post): ?>
                        <article class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow"
                                 data-aos="fade-up" data-aos-delay="<?= ($index * 100) + 200 ?>">
                            
                            <!-- Imagen Destacada -->
                            <?php if ($post->featured_image): ?>
                                <div class="aspect-w-16 aspect-h-9">
                                    <img src="<?= e($post->featured_image) ?>" 
                                         alt="<?= e($post->title) ?>"
                                         class="w-full h-48 object-cover">
                                </div>
                            <?php endif; ?>

                            <div class="p-6">
                                <!-- Meta del Post -->
                                <div class="flex items-center gap-4 text-sm text-gray-500 mb-4">
                                    <div class="flex items-center gap-2">
                                        <img src="<?= e($post->user->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($post->user->nombre . ' ' . $post->user->apellido) . '&background=3b82f6&color=fff') ?>"
                                             alt="<?= e($post->user->nombre . ' ' . $post->user->apellido) ?>"
                                             class="w-8 h-8 rounded-full">
                                        <span><?= e($post->user->nombre . ' ' . $post->user->apellido) ?></span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <i class="bi bi-calendar"></i>
                                        <span><?= $post->published_at->format('d M Y') ?></span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <i class="bi bi-clock"></i>
                                        <span><?= $post->reading_time ?> min</span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <i class="bi bi-eye"></i>
                                        <span><?= number_format($post->views_count) ?></span>
                                    </div>
                                </div>

                                <!-- Título -->
                                <h2 class="text-2xl font-bold text-gray-900 mb-3 hover:text-blue-600 transition-colors">
                                    <a href="<?= $post->url ?>"><?= e($post->title) ?></a>
                                </h2>

                                <!-- Extracto -->
                                <p class="text-gray-600 mb-4 leading-relaxed">
                                    <?= e($post->excerpt_text) ?>
                                </p>

                                <!-- Tags -->
                                <div class="flex flex-wrap gap-2 mb-4">
                                    <?php foreach ($post->tags->take(3) as $tag): ?>
                                        <a href="<?= $tag->url ?>" 
                                           class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 transition-colors">
                                            #<?= e($tag->name) ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>

                                <!-- Acciones -->
                                <div class="flex items-center justify-between">
                                    <a href="<?= $post->url ?>" 
                                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                        Leer más
                                        <i class="bi bi-arrow-right ml-2"></i>
                                    </a>
                                    
                                    <div class="flex items-center gap-4 text-sm text-gray-500">
                                        <div class="flex items-center gap-1">
                                            <i class="bi bi-heart"></i>
                                            <span><?= number_format($post->likes_count) ?></span>
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <i class="bi bi-chat"></i>
                                            <span><?= number_format($post->comments_count) ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <!-- Paginación -->
                <?php if ($posts->hasPages()): ?>
                    <div class="mt-12 flex justify-center" data-aos="fade-up">
                        <nav class="flex items-center gap-2">
                            <?php if ($posts->onFirstPage()): ?>
                                <span class="px-3 py-2 text-gray-400 cursor-not-allowed">
                                    <i class="bi bi-chevron-left"></i>
                                </span>
                            <?php else: ?>
                                <a href="<?= $posts->previousPageUrl() ?>" 
                                   class="px-3 py-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $posts->lastPage(); $i++): ?>
                                <?php if ($i == $posts->currentPage()): ?>
                                    <span class="px-3 py-2 bg-blue-600 text-white rounded-lg">
                                        <?= $i ?>
                                    </span>
                                <?php else: ?>
                                    <a href="<?= $posts->url($i) ?>" 
                                       class="px-3 py-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                        <?= $i ?>
                                    </a>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php if ($posts->hasMorePages()): ?>
                                <a href="<?= $posts->nextPageUrl() ?>" 
                                   class="px-3 py-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            <?php else: ?>
                                <span class="px-3 py-2 text-gray-400 cursor-not-allowed">
                                    <i class="bi bi-chevron-right"></i>
                                </span>
                            <?php endif; ?>
                        </nav>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <!-- Estado Vacío -->
                <div class="text-center py-12" data-aos="fade-up">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full mb-4 bg-gray-100">
                        <i class="<?= e($category->icon ?? 'bi-folder') ?> text-gray-400 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-600 mb-2">
                        No hay posts en esta categoría
                    </h3>
                    <p class="text-gray-500 mb-6">
                        Esta categoría aún no tiene contenido publicado.
                    </p>
                    <a href="<?= url('/blog') ?>" 
                       class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="bi bi-arrow-left mr-2"></i>
                        Ver todos los posts
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <div class="space-y-8">
                
                <!-- Información de la Categoría -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="bi bi-info-circle mr-2"></i>
                        Sobre esta categoría
                    </h3>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center"
                                 style="background-color: <?= e($category->color) ?>">
                                <?php if ($category->icon): ?>
                                    <i class="<?= e($category->icon) ?> text-white text-sm"></i>
                                <?php endif; ?>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900"><?= e($category->name) ?></p>
                                <p class="text-sm text-gray-500"><?= $category->posts_count ?> posts</p>
                            </div>
                        </div>
                        <?php if ($category->description): ?>
                            <p class="text-sm text-gray-600"><?= e($category->description) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Categorías Relacionadas -->
                <?php if ($categories->count() > 1): ?>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="300">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="bi bi-folder mr-2"></i>
                            Otras Categorías
                        </h3>
                        <div class="space-y-2">
                            <?php foreach ($categories->where('id', '!=', $category->id) as $otherCategory): ?>
                                <a href="<?= $otherCategory->url ?>" 
                                   class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-50 transition-colors">
                                    <div class="flex items-center gap-2">
                                        <?php if ($otherCategory->icon): ?>
                                            <i class="<?= e($otherCategory->icon) ?> text-sm" style="color: <?= e($otherCategory->color) ?>"></i>
                                        <?php endif; ?>
                                        <span class="text-gray-700"><?= e($otherCategory->name) ?></span>
                                    </div>
                                    <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full">
                                        <?= $otherCategory->posts_count ?>
                                    </span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Tags Populares -->
                <?php if ($popularTags->isNotEmpty()): ?>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="400">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="bi bi-tags mr-2"></i>
                            Tags Populares
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach ($popularTags as $tag): ?>
                                <a href="<?= $tag->url ?>" 
                                   class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium hover:opacity-80 transition-opacity"
                                   style="background-color: <?= e($tag->color) ?>; color: white;">
                                    #<?= e($tag->name) ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Posts Populares de la Categoría -->
                <?php if ($posts->isNotEmpty()): ?>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="500">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="bi bi-fire mr-2"></i>
                            Posts Populares
                        </h3>
                        <div class="space-y-4">
                            <?php foreach ($posts->sortByDesc('views_count')->take(5) as $popularPost): ?>
                                <div class="flex gap-3">
                                    <div class="flex-shrink-0">
                                        <?php if ($popularPost->featured_image): ?>
                                            <img src="<?= e($popularPost->featured_image) ?>" 
                                                 alt="<?= e($popularPost->title) ?>"
                                                 class="w-16 h-16 object-cover rounded-lg">
                                        <?php else: ?>
                                            <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                                <i class="bi bi-journal-text text-gray-400"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm font-medium text-gray-900 line-clamp-2 hover:text-blue-600 transition-colors">
                                            <a href="<?= $popularPost->url ?>"><?= e($popularPost->title) ?></a>
                                        </h4>
                                        <div class="flex items-center gap-2 mt-1 text-xs text-gray-500">
                                            <span><?= $popularPost->views_count ?> vistas</span>
                                            <span>•</span>
                                            <span><?= $popularPost->published_at->format('d M') ?></span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.aspect-w-16 {
    position: relative;
    padding-bottom: 56.25%; /* 16:9 */
}

.aspect-w-16 > * {
    position: absolute;
    height: 100%;
    width: 100%;
    top: 0;
    right: 0;
    bottom: 0;
    left: 0;
}
</style>
