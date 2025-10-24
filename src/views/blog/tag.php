<?php
/**
 * Vista de posts por tag
 * Muestra todos los posts con un tag específico
 */
?>
<?php $this->layout('layouts/guest', ['title' => ($tag->name ?? 'Tag') . ' - Blog - NovaSolutions']); ?>

<?php $this->start('styles'); ?>
<style>
    .blog-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #87ceeb 100%);
    }
</style>

<?php $this->stop(); ?>

<div class="container mx-auto px-4 py-8">
    <!-- Header del Tag -->
    <div class="text-center mb-12" data-aos="fade-up">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full mb-4"
             style="background-color: <?= e($tag->color) ?>">
            <i class="bi bi-tag text-white text-2xl"></i>
        </div>
        <h1 class="text-4xl font-bold text-gray-900 mb-4">
            #<?= e($tag->name) ?>
        </h1>
        <?php if ($tag->description): ?>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                <?= e($tag->description) ?>
            </p>
        <?php endif; ?>
        <p class="text-gray-500 mt-2">
            <?= $tag->usage_count ?> post<?= $tag->usage_count !== 1 ? 's' : '' ?>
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

                                <!-- Categorías -->
                                <div class="flex flex-wrap gap-2 mb-4">
                                    <?php foreach ($post->categories->take(3) as $category): ?>
                                        <a href="<?= $category->url ?>" 
                                           class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium text-white"
                                           style="background-color: <?= e($category->color) ?>">
                                            <?php if ($category->icon): ?>
                                                <i class="<?= e($category->icon) ?> mr-1"></i>
                                            <?php endif; ?>
                                            <?= e($category->name) ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>

                                <!-- Otros Tags -->
                                <div class="flex flex-wrap gap-2 mb-4">
                                    <?php foreach ($post->tags->where('id', '!=', $tag->id)->take(3) as $otherTag): ?>
                                        <a href="<?= $otherTag->url ?>" 
                                           class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 transition-colors">
                                            #<?= e($otherTag->name) ?>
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
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full mb-4"
                         style="background-color: <?= e($tag->color) ?>">
                        <i class="bi bi-tag text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-600 mb-2">
                        No hay posts con este tag
                    </h3>
                    <p class="text-gray-500 mb-6">
                        Este tag aún no tiene contenido asociado.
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
                
                <!-- Información del Tag -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="bi bi-info-circle mr-2"></i>
                        Sobre este tag
                    </h3>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center"
                                 style="background-color: <?= e($tag->color) ?>">
                                <i class="bi bi-tag text-white text-sm"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">#<?= e($tag->name) ?></p>
                                <p class="text-sm text-gray-500"><?= $tag->usage_count ?> posts</p>
                            </div>
                        </div>
                        <?php if ($tag->description): ?>
                            <p class="text-sm text-gray-600"><?= e($tag->description) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Tags Relacionados -->
                <?php if ($popularTags->count() > 1): ?>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="300">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="bi bi-tags mr-2"></i>
                            Tags Relacionados
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach ($popularTags->where('id', '!=', $tag->id) as $otherTag): ?>
                                <a href="<?= $otherTag->url ?>" 
                                   class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium hover:opacity-80 transition-opacity"
                                   style="background-color: <?= e($otherTag->color) ?>; color: white;">
                                    #<?= e($otherTag->name) ?>
                                    <span class="ml-1 text-xs opacity-75">(<?= $otherTag->usage_count ?>)</span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Categorías -->
                <?php if ($categories->isNotEmpty()): ?>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="400">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="bi bi-folder mr-2"></i>
                            Categorías
                        </h3>
                        <div class="space-y-2">
                            <?php foreach ($categories as $category): ?>
                                <a href="<?= $category->url ?>" 
                                   class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-50 transition-colors">
                                    <div class="flex items-center gap-2">
                                        <?php if ($category->icon): ?>
                                            <i class="<?= e($category->icon) ?> text-sm" style="color: <?= e($category->color) ?>"></i>
                                        <?php endif; ?>
                                        <span class="text-gray-700"><?= e($category->name) ?></span>
                                    </div>
                                    <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full">
                                        <?= $category->posts_count ?>
                                    </span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Posts Populares con este Tag -->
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
