<?php
/**
 * Vista principal del blog
 * Listado de posts con sidebar y funcionalidades
 */
?>
<?php $this->layout('layouts/guest', ['title' => 'Blog - NovaSolutions']); ?>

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
    <!-- Header del Blog -->
    <div class="text-center mb-12" data-aos="fade-up">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">
            <?= e($blogConfig['title'] ?? 'Mi Blog') ?>
        </h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">
            <?= e($blogConfig['description'] ?? 'Un blog increíble con contenido de calidad') ?>
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Contenido Principal -->
        <div class="lg:col-span-2">
            <!-- Barra de Búsqueda -->
            <div class="mb-8" data-aos="fade-up" data-aos-delay="100">
                <form action="<?= url('/blog/search') ?>" method="GET" class="flex gap-4">
                    <div class="flex-1">
                        <input type="text" 
                               name="q" 
                               placeholder="Buscar posts..." 
                               value="<?= e($_GET['q'] ?? '') ?>"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <button type="submit" 
                            class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>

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

                                <!-- Categorías y Tags -->
                                <div class="flex flex-wrap gap-2 mb-4">
                                    <?php foreach ($post->categories as $category): ?>
                                        <a href="<?= $category->url ?>" 
                                           class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium text-white"
                                           style="background-color: <?= e($category->color) ?>">
                                            <?php if ($category->icon): ?>
                                                <i class="<?= e($category->icon) ?> mr-1"></i>
                                            <?php endif; ?>
                                            <?= e($category->name) ?>
                                        </a>
                                    <?php endforeach; ?>
                                    
                                    <?php foreach ($post->tags->take(3) as $tag): ?>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium text-gray-700 bg-gray-100">
                                            #<?= e($tag->name) ?>
                                        </span>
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
                    <i class="bi bi-journal-text text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-600 mb-2">No hay posts disponibles</h3>
                    <p class="text-gray-500">Vuelve pronto para ver contenido increíble.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <div class="space-y-8">
                
                <!-- Categorías -->
                <?php if ($categories->isNotEmpty()): ?>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="200">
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

                <!-- Tags Populares -->
                <?php if ($popularTags->isNotEmpty()): ?>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="300">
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
                                    <span class="ml-1 text-xs opacity-75">(<?= $tag->usage_count ?>)</span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Posts Populares -->
                <?php if ($popularPosts->isNotEmpty()): ?>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="400">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="bi bi-fire mr-2"></i>
                            Posts Populares
                        </h3>
                        <div class="space-y-4">
                            <?php foreach ($popularPosts as $index => $popularPost): ?>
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
                                            <span><?= date('d M', strtotime($popularPost->published_at)) ?></span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Posts Recientes -->
                <?php if ($recentPosts->isNotEmpty()): ?>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="500">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="bi bi-clock mr-2"></i>
                            Posts Recientes
                        </h3>
                        <div class="space-y-4">
                            <?php foreach ($recentPosts as $recentPost): ?>
                                <div class="flex gap-3">
                                    <div class="flex-shrink-0">
                                        <?php if ($recentPost->featured_image): ?>
                                            <img src="<?= e($recentPost->featured_image) ?>" 
                                                 alt="<?= e($recentPost->title) ?>"
                                                 class="w-16 h-16 object-cover rounded-lg">
                                        <?php else: ?>
                                            <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                                <i class="bi bi-journal-text text-gray-400"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm font-medium text-gray-900 line-clamp-2 hover:text-blue-600 transition-colors">
                                            <a href="<?= $recentPost->url ?>"><?= e($recentPost->title) ?></a>
                                        </h4>
                                        <div class="flex items-center gap-2 mt-1 text-xs text-gray-500">
                                            <span><?= \Carbon\Carbon::parse($recentPost->published_at)->diffForHumans() ?></span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Newsletter -->
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg p-6 text-white" data-aos="fade-left" data-aos-delay="600">
                    <h3 class="text-lg font-semibold mb-2">¡Mantente actualizado!</h3>
                    <p class="text-sm opacity-90 mb-4">Recibe los últimos posts directamente en tu correo.</p>
                    <form class="space-y-3">
                        <input type="email" 
                               placeholder="Tu correo electrónico" 
                               class="w-full px-3 py-2 rounded-lg text-gray-900 placeholder-gray-500">
                        <button type="submit" 
                                class="w-full px-4 py-2 bg-white text-blue-600 rounded-lg font-medium hover:bg-gray-100 transition-colors">
                            Suscribirse
                        </button>
                    </form>
                </div>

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
