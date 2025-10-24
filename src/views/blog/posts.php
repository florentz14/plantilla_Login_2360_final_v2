<?php
/**
 * Vista de todos los posts del blog
 * Listado completo de posts con paginación y filtros
 */
?>

<?php $this->layout('layouts/guest', ['title' => 'Todos los Posts - Blog - NovaSolutions']); ?>

<?php $this->start('styles'); ?>
<style>
    .blog-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #87ceeb 100%);
    }
</style>
<?php $this->stop(); ?>

<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="text-center mb-12" data-aos="fade-up">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">
            Todos los Posts
        </h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">
            Explora todos nuestros artículos y descubre contenido interesante
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Contenido Principal -->
        <div class="lg:col-span-3">
            <!-- Filtros y Ordenamiento -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8" data-aos="fade-up">
                <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
                    <div class="flex flex-wrap gap-2">
                        <span class="text-sm text-gray-600">Filtrar por:</span>
                        <a href="<?= url('/blog/posts') ?>" 
                           class="px-3 py-1 text-sm rounded-full <?= !old('status') ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' ?>">
                            Todos
                        </a>
                        <a href="<?= url('/blog/posts?status=published') ?>" 
                           class="px-3 py-1 text-sm rounded-full <?= old('status') === 'published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' ?>">
                            Publicados
                        </a>
                        <a href="<?= url('/blog/posts?status=draft') ?>" 
                           class="px-3 py-1 text-sm rounded-full <?= old('status') === 'draft' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' ?>">
                            Borradores
                        </a>
                    </div>
                    
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-gray-600">Ordenar por:</span>
                        <select class="text-sm border border-gray-300 rounded-md px-3 py-1 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="newest">Más recientes</option>
                            <option value="oldest">Más antiguos</option>
                            <option value="popular">Más populares</option>
                            <option value="title">Título A-Z</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Lista de Posts -->
            <div class="space-y-8">
                <?php if (!empty($posts) && $posts->count() > 0): ?>
                    <?php foreach ($posts as $post): ?>
                        <article class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow duration-300" data-aos="fade-up">
                            <div class="md:flex">
                                <?php if ($post->featured_image): ?>
                                    <div class="md:w-1/3">
                                        <img src="<?= e($post->featured_image) ?>" 
                                             alt="<?= e($post->title) ?>" 
                                             class="w-full h-48 md:h-full object-cover">
                                    </div>
                                <?php endif; ?>
                                
                                <div class="p-6 <?= $post->featured_image ? 'md:w-2/3' : 'w-full' ?>">
                                    <!-- Meta información -->
                                    <div class="flex items-center gap-4 text-sm text-gray-500 mb-3">
                                        <span class="flex items-center gap-1">
                                            <i class="bi bi-calendar3"></i>
                                            <?= date('d M Y', strtotime($post->published_at)) ?>
                                        </span>
                                        <span class="flex items-center gap-1">
                                            <i class="bi bi-person"></i>
                                            <?= e($post->user->nombre . ' ' . $post->user->apellido) ?>
                                        </span>
                                        <span class="flex items-center gap-1">
                                            <i class="bi bi-eye"></i>
                                            <?= $post->views_count ?> vistas
                                        </span>
                                    </div>

                                    <!-- Título -->
                                    <h2 class="text-2xl font-bold text-gray-900 mb-3 hover:text-blue-600 transition-colors">
                                        <a href="<?= url('/blog/posts/' . $post->id) ?>">
                                            <?= e($post->title) ?>
                                        </a>
                                    </h2>

                                    <!-- Extracto -->
                                    <p class="text-gray-600 mb-4 line-clamp-3">
                                        <?= e($post->excerpt ?: substr(strip_tags($post->content), 0, 200) . '...') ?>
                                    </p>

                                    <!-- Categorías y Tags -->
                                    <div class="flex flex-wrap gap-2 mb-4">
                                        <?php if ($post->categories && $post->categories->count() > 0): ?>
                                            <?php foreach ($post->categories as $category): ?>
                                                <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">
                                                    <?= e($category->name) ?>
                                                </span>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                        
                                        <?php if ($post->tags && $post->tags->count() > 0): ?>
                                            <?php foreach ($post->tags as $tag): ?>
                                                <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-full">
                                                    #<?= e($tag->name) ?>
                                                </span>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Acciones -->
                                    <div class="flex items-center justify-between">
                                        <a href="<?= url('/blog/posts/' . $post->id) ?>" 
                                           class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-medium">
                                            Leer más
                                            <i class="bi bi-arrow-right"></i>
                                        </a>
                                        
                                        <div class="flex items-center gap-4 text-sm text-gray-500">
                                            <span class="flex items-center gap-1">
                                                <i class="bi bi-chat-dots"></i>
                                                <?= $post->comments_count ?? 0 ?> comentarios
                                            </span>
                                            <span class="flex items-center gap-1">
                                                <i class="bi bi-heart"></i>
                                                <?= $post->likes_count ?? 0 ?> likes
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>

                    <!-- Paginación -->
                    <?php if ($posts->hasPages()): ?>
                        <div class="mt-8 flex justify-center" data-aos="fade-up">
                            <nav class="flex items-center gap-2">
                                <?php if ($posts->onFirstPage()): ?>
                                    <span class="px-3 py-2 text-gray-400 cursor-not-allowed">
                                        <i class="bi bi-chevron-left"></i>
                                    </span>
                                <?php else: ?>
                                    <a href="<?= $posts->previousPageUrl() ?>" 
                                       class="px-3 py-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-md transition-colors">
                                        <i class="bi bi-chevron-left"></i>
                                    </a>
                                <?php endif; ?>

                                <?php for ($i = 1; $i <= $posts->lastPage(); $i++): ?>
                                    <?php if ($i == $posts->currentPage()): ?>
                                        <span class="px-3 py-2 bg-blue-600 text-white rounded-md">
                                            <?= $i ?>
                                        </span>
                                    <?php else: ?>
                                        <a href="<?= $posts->url($i) ?>" 
                                           class="px-3 py-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-md transition-colors">
                                            <?= $i ?>
                                        </a>
                                    <?php endif; ?>
                                <?php endfor; ?>

                                <?php if ($posts->hasMorePages()): ?>
                                    <a href="<?= $posts->nextPageUrl() ?>" 
                                       class="px-3 py-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-md transition-colors">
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
                    <!-- Estado vacío -->
                    <div class="text-center py-12" data-aos="fade-up">
                        <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                            <i class="bi bi-journal-text text-4xl text-gray-400"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">No hay posts disponibles</h3>
                        <p class="text-gray-600 mb-6">Aún no se han publicado posts en el blog.</p>
                        <a href="<?= url('/blog') ?>" 
                           class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                            <i class="bi bi-arrow-left"></i>
                            Volver al Blog
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <div class="space-y-6">
                <!-- Búsqueda -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Buscar Posts</h3>
                    <form action="<?= url('/blog/search') ?>" method="GET" class="space-y-3">
                        <div class="relative">
                            <input type="text" 
                                   name="q" 
                                   placeholder="Buscar posts..." 
                                   value="<?= e(old('q', '')) ?>"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <button type="submit" 
                                    class="absolute right-2 top-2 p-1 text-gray-400 hover:text-blue-600">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Categorías -->
                <?php if (!empty($categories) && $categories->count() > 0): ?>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Categorías</h3>
                        <div class="space-y-2">
                            <?php foreach ($categories as $category): ?>
                                <a href="<?= url('/blog/category/' . $category->slug) ?>" 
                                   class="flex items-center justify-between p-2 rounded-md hover:bg-gray-50 transition-colors">
                                    <span class="text-gray-700"><?= e($category->name) ?></span>
                                    <span class="text-sm text-gray-500"><?= $category->posts_count ?? 0 ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Tags Populares -->
                <?php if (!empty($popularTags) && $popularTags->count() > 0): ?>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Tags Populares</h3>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach ($popularTags as $tag): ?>
                                <a href="<?= url('/blog/tag/' . $tag->slug) ?>" 
                                   class="px-3 py-1 bg-gray-100 text-gray-600 text-sm rounded-full hover:bg-blue-100 hover:text-blue-600 transition-colors">
                                    #<?= e($tag->name) ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Posts Recientes -->
                <?php if (!empty($recentPosts) && $recentPosts->count() > 0): ?>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Posts Recientes</h3>
                        <div class="space-y-4">
                            <?php foreach ($recentPosts as $recentPost): ?>
                                <div class="flex gap-3">
                                    <?php if ($recentPost->featured_image): ?>
                                        <img src="<?= e($recentPost->featured_image) ?>" 
                                             alt="<?= e($recentPost->title) ?>" 
                                             class="w-16 h-16 object-cover rounded-md flex-shrink-0">
                                    <?php endif; ?>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm font-medium text-gray-900 line-clamp-2 hover:text-blue-600 transition-colors">
                                            <a href="<?= url('/blog/posts/' . $recentPost->id) ?>">
                                                <?= e($recentPost->title) ?>
                                            </a>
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
            </div>
        </div>
    </div>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
    // Inicializar AOS
    AOS.init({
        duration: 800,
        once: true
    });
</script>
<?php $this->stop(); ?>
