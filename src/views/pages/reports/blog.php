<?php
$title = 'Analytics del Blog';
$active = 'reports';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>

<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8" data-aos="fade-up">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Analytics del Blog</h1>
            <p class="text-gray-600 mt-2">Análisis detallado del contenido y rendimiento del blog</p>
        </div>
        <div class="flex items-center gap-4">
            <a href="<?= url('/reports/export/posts') ?>" 
               class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                <i class="bi bi-download mr-2"></i>
                Exportar CSV
            </a>
        </div>
    </div>

    <!-- Estadísticas Generales -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8" data-aos="fade-up" data-aos-delay="100">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-file-text text-blue-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Posts</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $blogStats['total_posts'] ?? 0 ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-check-circle text-green-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Publicados</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $blogStats['published'] ?? 0 ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-eye text-purple-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Vistas</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= number_format($blogStats['total_views'] ?? 0) ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-chat-dots text-yellow-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Comentarios</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= number_format($blogStats['total_comments'] ?? 0) ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficos y Análisis -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8" data-aos="fade-up" data-aos-delay="200">
        <!-- Posts por Categoría -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Posts por Categoría</h3>
            <div class="space-y-3">
                <?php if (!empty($postsByCategory)): ?>
                    <?php foreach ($postsByCategory as $category): ?>
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700"><?= e($category->name) ?></span>
                            <div class="flex items-center space-x-2">
                                <div class="w-24 bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full" 
                                         style="width: <?= $blogStats['total_posts'] > 0 ? ($category->count / $blogStats['total_posts']) * 100 : 0 ?>%"></div>
                                </div>
                                <span class="text-sm text-gray-600 w-8 text-right"><?= $category->count ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-gray-500 text-center py-4">No hay datos disponibles</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Estadísticas de Engagement -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Engagement</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-700">Promedio de Vistas por Post</span>
                    <span class="text-lg font-semibold text-gray-900">
                        <?= $blogStats['total_posts'] > 0 ? number_format($blogStats['total_views'] / $blogStats['total_posts'], 1) : 0 ?>
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-700">Promedio de Comentarios por Post</span>
                    <span class="text-lg font-semibold text-gray-900">
                        <?= $blogStats['total_posts'] > 0 ? number_format($blogStats['total_comments'] / $blogStats['total_posts'], 1) : 0 ?>
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-700">Promedio de Likes por Post</span>
                    <span class="text-lg font-semibold text-gray-900">
                        <?= $blogStats['total_posts'] > 0 ? number_format($blogStats['total_likes'] / $blogStats['total_posts'], 1) : 0 ?>
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-700">Tasa de Publicación</span>
                    <span class="text-lg font-semibold text-gray-900">
                        <?= $blogStats['total_posts'] > 0 ? number_format(($blogStats['published'] / $blogStats['total_posts']) * 100, 1) : 0 ?>%
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Posts Más Populares -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-8" data-aos="fade-up" data-aos-delay="300">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Posts Más Populares</h3>
        </div>
        
        <?php if (!empty($popularPosts) && $popularPosts->count() > 0): ?>
            <div class="divide-y divide-gray-200">
                <?php foreach ($popularPosts as $index => $post): ?>
                    <div class="px-6 py-4 hover:bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                        <span class="text-sm font-medium text-blue-600"><?= $index + 1 ?></span>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-medium text-gray-900 truncate">
                                        <a href="<?= url('/blog/' . $post->slug) ?>" class="hover:text-blue-600">
                                            <?= e($post->title) ?>
                                        </a>
                                    </h4>
                                    <p class="text-sm text-gray-500">
                                        por <?= e($post->author->nombre ?? 'Autor desconocido') ?> • 
                                        <?= format_date($post->published_at ?? $post->created_at) ?>
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4 text-sm text-gray-500">
                                <div class="flex items-center">
                                    <i class="bi bi-eye mr-1"></i>
                                    <?= number_format($post->views_count) ?>
                                </div>
                                <div class="flex items-center">
                                    <i class="bi bi-chat-dots mr-1"></i>
                                    <?= number_format($post->comments_count) ?>
                                </div>
                                <div class="flex items-center">
                                    <i class="bi bi-heart mr-1"></i>
                                    <?= number_format($post->likes_count) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-12">
                <i class="bi bi-file-text text-6xl text-gray-400 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No hay posts populares</h3>
                <p class="text-gray-600">No se encontraron posts con suficientes vistas para mostrar.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Lista de Posts -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200" data-aos="fade-up" data-aos-delay="400">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Todos los Posts</h3>
        </div>
        
        <?php if (!empty($posts) && $posts->count() > 0): ?>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Post</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Categoría</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Autor</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vistas</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($posts as $post): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-gray-100 flex items-center justify-center">
                                                <i class="bi bi-file-text text-gray-600"></i>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                <a href="<?= url('/blog/' . $post->slug) ?>" class="hover:text-blue-600">
                                                    <?= e(strlen($post->title) > 50 ? substr($post->title, 0, 50) . '...' : $post->title) ?>
                                                </a>
                                            </div>
                                            <div class="text-sm text-gray-500"><?= e($post->slug) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        <?= $post->status === 'published' ? 'bg-green-100 text-green-800' : 
                                            ($post->status === 'draft' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800')) ?>">
                                        <?= ucfirst($post->status) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= e($post->category->name ?? 'Sin categoría') ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= e($post->author->nombre ?? 'Autor desconocido') ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= number_format($post->views_count) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?= format_date($post->published_at ?? $post->created_at) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Paginación -->
            <?php if ($posts->hasPages()): ?>
                <div class="px-6 py-4 border-t border-gray-200">
                    <?= $posts->links() ?>
                </div>
            <?php endif; ?>
            
        <?php else: ?>
            <div class="text-center py-12">
                <i class="bi bi-file-text text-6xl text-gray-400 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No hay posts</h3>
                <p class="text-gray-600">No se encontraron posts para mostrar en este reporte.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php $this->stop(); ?>
