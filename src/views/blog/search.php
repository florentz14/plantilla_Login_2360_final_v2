<?php
/**
 * Vista de búsqueda del blog
 * Muestra resultados de búsqueda con filtros
 */
?>

<?php $this->layout('layouts/guest', ['title' => 'Búsqueda - Blog - NovaSolutions']); ?>

<?php $this->start('styles'); ?>
<style>
    .blog-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #87ceeb 100%);
    }
</style>

<?php $this->stop(); ?>


<div class="container mx-auto px-4 py-8">
    <!-- Header de Búsqueda -->
    <div class="text-center mb-12" data-aos="fade-up">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">
            <?php if (!empty($query)): ?>
                Resultados para "<?= e($query) ?>"
            <?php else: ?>
                Búsqueda en el Blog
            <?php endif; ?>
        </h1>
        <?php if (!empty($query)): ?>
            <p class="text-xl text-gray-600">
                Se encontraron <?= $posts->total() ?> resultado<?= $posts->total() !== 1 ? 's' : '' ?>
            </p>
        <?php endif; ?>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Contenido Principal -->
        <div class="lg:col-span-2">
            
            <!-- Barra de Búsqueda -->
            <div class="mb-8" data-aos="fade-up" data-aos-delay="100">
                <form action="<?= url('/blog/search') ?>" method="GET" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Buscar</label>
                            <input type="text" 
                                   name="q" 
                                   placeholder="Buscar posts..." 
                                   value="<?= e($query ?? '') ?>"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Categoría</label>
                            <select name="category" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Todas las categorías</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= e($category->slug) ?>" <?= $category === $category ? 'selected' : '' ?>>
                                        <?= e($category->name) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tag</label>
                            <select name="tag" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Todos los tags</option>
                                <?php foreach ($popularTags as $tag): ?>
                                    <option value="<?= e($tag->slug) ?>" <?= $tag === $tag ? 'selected' : '' ?>>
                                        <?= e($tag->name) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mt-4 flex gap-4">
                        <button type="submit" 
                                class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="bi bi-search mr-2"></i>
                            Buscar
                        </button>
                        <a href="<?= url('/blog/search') ?>" 
                           class="px-6 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                            Limpiar
                        </a>
                    </div>
                </form>
            </div>

            <!-- Filtros Activos -->
            <?php if (!empty($query) || !empty($category) || !empty($tag) || !empty($author)): ?>
                <div class="mb-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="flex flex-wrap gap-2">
                        <span class="text-sm text-gray-600">Filtros activos:</span>
                        
                        <?php if (!empty($query)): ?>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800">
                                Búsqueda: "<?= e($query) ?>"
                                <a href="<?= url('/blog/search', array_filter(['category' => $category, 'tag' => $tag, 'author' => $author])) ?>" 
                                   class="ml-2 text-blue-600 hover:text-blue-800">
                                    <i class="bi bi-x"></i>
                                </a>
                            </span>
                        <?php endif; ?>
                        
                        <?php if (!empty($category)): ?>
                            <?php $cat = $categories->firstWhere('slug', $category); ?>
                            <?php if ($cat): ?>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-green-100 text-green-800">
                                    Categoría: <?= e($cat->name) ?>
                                    <a href="<?= url('/blog/search', array_filter(['q' => $query, 'tag' => $tag, 'author' => $author])) ?>" 
                                       class="ml-2 text-green-600 hover:text-green-800">
                                        <i class="bi bi-x"></i>
                                    </a>
                                </span>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <?php if (!empty($tag)): ?>
                            <?php $t = $popularTags->firstWhere('slug', $tag); ?>
                            <?php if ($t): ?>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-purple-100 text-purple-800">
                                    Tag: <?= e($t->name) ?>
                                    <a href="<?= url('/blog/search', array_filter(['q' => $query, 'category' => $category, 'author' => $author])) ?>" 
                                       class="ml-2 text-purple-600 hover:text-purple-800">
                                        <i class="bi bi-x"></i>
                                    </a>
                                </span>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <?php if (!empty($author)): ?>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-orange-100 text-orange-800">
                                Autor: <?= e($author) ?>
                                <a href="<?= url('/blog/search', array_filter(['q' => $query, 'category' => $category, 'tag' => $tag])) ?>" 
                                   class="ml-2 text-orange-600 hover:text-orange-800">
                                    <i class="bi bi-x"></i>
                                </a>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Resultados -->
            <?php if ($posts->isNotEmpty()): ?>
                <div class="space-y-6">
                    <?php foreach ($posts as $index => $post): ?>
                        <article class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow"
                                 data-aos="fade-up" data-aos-delay="<?= ($index * 100) + 300 ?>">
                            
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
                                    <?php foreach ($post->categories as $postCategory): ?>
                                        <a href="<?= url('/blog/search', array_filter(['q' => $query, 'category' => $postCategory->slug, 'tag' => $tag, 'author' => $author])) ?>" 
                                           class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium text-white"
                                           style="background-color: <?= e($postCategory->color) ?>">
                                            <?php if ($postCategory->icon): ?>
                                                <i class="<?= e($postCategory->icon) ?> mr-1"></i>
                                            <?php endif; ?>
                                            <?= e($postCategory->name) ?>
                                        </a>
                                    <?php endforeach; ?>
                                    
                                    <?php foreach ($post->tags->take(3) as $postTag): ?>
                                        <a href="<?= url('/blog/search', array_filter(['q' => $query, 'category' => $category, 'tag' => $postTag->slug, 'author' => $author])) ?>" 
                                           class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 transition-colors">
                                            #<?= e($postTag->name) ?>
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
                <!-- Sin Resultados -->
                <div class="text-center py-12" data-aos="fade-up">
                    <i class="bi bi-search text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-600 mb-2">
                        <?php if (!empty($query) || !empty($category) || !empty($tag) || !empty($author)): ?>
                            No se encontraron resultados
                        <?php else: ?>
                            Busca contenido en el blog
                        <?php endif; ?>
                    </h3>
                    <p class="text-gray-500 mb-6">
                        <?php if (!empty($query) || !empty($category) || !empty($tag) || !empty($author)): ?>
                            Intenta con otros términos de búsqueda o filtros diferentes.
                        <?php else: ?>
                            Usa el formulario de búsqueda para encontrar posts interesantes.
                        <?php endif; ?>
                    </p>
                    <?php if (!empty($query) || !empty($category) || !empty($tag) || !empty($author)): ?>
                        <a href="<?= url('/blog') ?>" 
                           class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="bi bi-house mr-2"></i>
                            Ver todos los posts
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <div class="space-y-8">
                
                <!-- Sugerencias de Búsqueda -->
                <?php if (!empty($query)): ?>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="400">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="bi bi-lightbulb mr-2"></i>
                            Sugerencias
                        </h3>
                        <div class="space-y-2">
                            <p class="text-sm text-gray-600 mb-3">Prueba buscar por:</p>
                            <ul class="space-y-1">
                                <li class="text-sm">
                                    <a href="<?= url('/blog/search', ['q' => 'tutorial']) ?>" 
                                       class="text-blue-600 hover:text-blue-800 transition-colors">
                                        • Tutoriales
                                    </a>
                                </li>
                                <li class="text-sm">
                                    <a href="<?= url('/blog/search', ['q' => 'tips']) ?>" 
                                       class="text-blue-600 hover:text-blue-800 transition-colors">
                                        • Tips y consejos
                                    </a>
                                </li>
                                <li class="text-sm">
                                    <a href="<?= url('/blog/search', ['q' => 'noticias']) ?>" 
                                       class="text-blue-600 hover:text-blue-800 transition-colors">
                                        • Noticias
                                    </a>
                                </li>
                                <li class="text-sm">
                                    <a href="<?= url('/blog/search', ['q' => 'desarrollo']) ?>" 
                                       class="text-blue-600 hover:text-blue-800 transition-colors">
                                        • Desarrollo
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Categorías -->
                <?php if ($categories->isNotEmpty()): ?>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="500">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="bi bi-folder mr-2"></i>
                            Categorías
                        </h3>
                        <div class="space-y-2">
                            <?php foreach ($categories as $category): ?>
                                <a href="<?= url('/blog/search', array_filter(['q' => $query, 'category' => $category->slug, 'tag' => $tag, 'author' => $author])) ?>" 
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
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="600">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="bi bi-tags mr-2"></i>
                            Tags Populares
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach ($popularTags as $tag): ?>
                                <a href="<?= url('/blog/search', array_filter(['q' => $query, 'category' => $category, 'tag' => $tag->slug, 'author' => $author])) ?>" 
                                   class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium hover:opacity-80 transition-opacity"
                                   style="background-color: <?= e($tag->color) ?>; color: white;">
                                    #<?= e($tag->name) ?>
                                    <span class="ml-1 text-xs opacity-75">(<?= $tag->usage_count ?>)</span>
                                </a>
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
