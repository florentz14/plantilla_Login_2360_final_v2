<?php
/**
 * Vista administrativa - Lista de posts
 * Gestión completa de posts del blog
 */

// Incluir breadcrumb
insert('layouts/components/breadcrumb', [
    'items' => [
        ['title' => 'Dashboard', 'url' => url('/dashboard')],
        ['title' => 'Blog', 'url' => url('/admin/blog/posts'), 'active' => true]
    ]
]);
?>

<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8" data-aos="fade-up">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Gestión de Posts</h1>
            <p class="text-gray-600 mt-2">Administra todos los posts del blog</p>
        </div>
        <div class="flex items-center gap-4">
            <a href="<?= url('/admin/blog/posts/create') ?>" 
               class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="bi bi-plus-lg mr-2"></i>
                Nuevo Post
            </a>
        </div>
    </div>

    <!-- Estadísticas Rápidas -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8" data-aos="fade-up" data-aos-delay="100">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-journal-text text-blue-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Posts</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $posts->total() ?></p>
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
                    <p class="text-2xl font-semibold text-gray-900">
                        <?= $posts->where('status', 'published')->count() ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-pencil text-yellow-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Borradores</p>
                    <p class="text-2xl font-semibold text-gray-900">
                        <?= $posts->where('status', 'draft')->count() ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-archive text-red-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Archivados</p>
                    <p class="text-2xl font-semibold text-gray-900">
                        <?= $posts->where('status', 'archived')->count() ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros y Búsqueda -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8" data-aos="fade-up" data-aos-delay="200">
        <form method="GET" action="<?= url('/admin/blog/posts') ?>" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Buscar</label>
                <input type="text" 
                       name="search" 
                       value="<?= e($_GET['search'] ?? '') ?>"
                       placeholder="Buscar por título o contenido..."
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Todos los estados</option>
                    <option value="published" <?= ($_GET['status'] ?? '') === 'published' ? 'selected' : '' ?>>Publicado</option>
                    <option value="draft" <?= ($_GET['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Borrador</option>
                    <option value="archived" <?= ($_GET['status'] ?? '') === 'archived' ? 'selected' : '' ?>>Archivado</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Autor</label>
                <select name="author" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Todos los autores</option>
                    <?php foreach ($posts->pluck('user')->unique() as $user): ?>
                        <option value="<?= $user->id ?>" <?= ($_GET['author'] ?? '') == $user->id ? 'selected' : '' ?>>
                            <?= e($user->nombre . ' ' . $user->apellido) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="flex items-end">
                <button type="submit" 
                        class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="bi bi-search mr-2"></i>
                    Filtrar
                </button>
            </div>
        </form>
    </div>

    <!-- Tabla de Posts -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden" data-aos="fade-up" data-aos-delay="300">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <input type="checkbox" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Post
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Autor
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Estado
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Estadísticas
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Fecha
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Acciones
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if ($posts->isNotEmpty()): ?>
                        <?php foreach ($posts as $index => $post): ?>
                            <tr class="hover:bg-gray-50 transition-colors" data-aos="fade-up" data-aos-delay="<?= ($index * 50) + 400 ?>">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <input type="checkbox" value="<?= $post->id ?>" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                </td>
                                
                                <td class="px-6 py-4">
                                    <div class="flex items-start space-x-3">
                                        <?php if ($post->featured_image): ?>
                                            <img src="<?= e($post->featured_image) ?>" 
                                                 alt="<?= e($post->title) ?>"
                                                 class="w-12 h-12 object-cover rounded-lg">
                                        <?php else: ?>
                                            <div class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center">
                                                <i class="bi bi-journal-text text-gray-400"></i>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <div class="flex-1 min-w-0">
                                            <h3 class="text-sm font-medium text-gray-900 line-clamp-2">
                                                <a href="<?= $post->url ?>" class="hover:text-blue-600 transition-colors">
                                                    <?= e($post->title) ?>
                                                </a>
                                            </h3>
                                            <p class="text-xs text-gray-500 mt-1 line-clamp-1">
                                                <?= e($post->excerpt_text) ?>
                                            </p>
                                            <div class="flex items-center gap-2 mt-2">
                                                <?php foreach ($post->categories->take(2) as $category): ?>
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium text-white"
                                                          style="background-color: <?= e($category->color) ?>">
                                                        <?= e($category->name) ?>
                                                    </span>
                                                <?php endforeach; ?>
                                                <?php if ($post->categories->count() > 2): ?>
                                                    <span class="text-xs text-gray-500">+<?= $post->categories->count() - 2 ?> más</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <img src="<?= e($post->user->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($post->user->nombre . ' ' . $post->user->apellido) . '&background=3b82f6&color=fff') ?>"
                                             alt="<?= e($post->user->nombre . ' ' . $post->user->apellido) ?>"
                                             class="w-8 h-8 rounded-full">
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-gray-900">
                                                <?= e($post->user->nombre . ' ' . $post->user->apellido) ?>
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php
                                    $statusConfig = [
                                        'published' => ['class' => 'bg-green-100 text-green-800', 'icon' => 'bi-check-circle', 'label' => 'Publicado'],
                                        'draft' => ['class' => 'bg-yellow-100 text-yellow-800', 'icon' => 'bi-pencil', 'label' => 'Borrador'],
                                        'archived' => ['class' => 'bg-red-100 text-red-800', 'icon' => 'bi-archive', 'label' => 'Archivado'],
                                    ];
                                    $config = $statusConfig[$post->status] ?? $statusConfig['draft'];
                                    ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $config['class'] ?>">
                                        <i class="<?= $config['icon'] ?> mr-1"></i>
                                        <?= $config['label'] ?>
                                    </span>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-1">
                                            <i class="bi bi-eye text-xs"></i>
                                            <span><?= number_format($post->views_count) ?></span>
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <i class="bi bi-heart text-xs"></i>
                                            <span><?= number_format($post->likes_count) ?></span>
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <i class="bi bi-chat text-xs"></i>
                                            <span><?= number_format($post->comments_count) ?></span>
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div class="space-y-1">
                                        <div>Creado: <?= $post->created_at->format('d/m/Y') ?></div>
                                        <?php if ($post->published_at): ?>
                                            <div>Publicado: <?= $post->published_at->format('d/m/Y') ?></div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-2">
                                        <!-- Ver -->
                                        <a href="<?= $post->url ?>" 
                                           class="text-blue-600 hover:text-blue-900 transition-colors"
                                           title="Ver post">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        
                                        <!-- Editar -->
                                        <a href="<?= url('/admin/blog/posts/' . $post->id . '/edit') ?>" 
                                           class="text-indigo-600 hover:text-indigo-900 transition-colors"
                                           title="Editar post">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        
                                        <!-- Estadísticas -->
                                        <a href="<?= url('/admin/blog/posts/' . $post->id . '/stats') ?>" 
                                           class="text-green-600 hover:text-green-900 transition-colors"
                                           title="Ver estadísticas">
                                            <i class="bi bi-graph-up"></i>
                                        </a>
                                        
                                        <!-- Acciones rápidas -->
                                        <div class="relative" x-data="{ open: false }">
                                            <button @click="open = !open" 
                                                    class="text-gray-600 hover:text-gray-900 transition-colors"
                                                    title="Más opciones">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            
                                            <div x-show="open" 
                                                 @click.away="open = false"
                                                 x-transition:enter="transition ease-out duration-100"
                                                 x-transition:enter-start="transform opacity-0 scale-95"
                                                 x-transition:enter-end="transform opacity-100 scale-100"
                                                 x-transition:leave="transition ease-in duration-75"
                                                 x-transition:leave-start="transform opacity-100 scale-100"
                                                 x-transition:leave-end="transform opacity-0 scale-95"
                                                 class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10 border border-gray-200">
                                                
                                                <?php if ($post->status === 'draft'): ?>
                                                    <form method="POST" action="<?= url('/admin/blog/posts/' . $post->id . '/publish') ?>" class="block">
                                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-green-600 hover:bg-green-50 transition-colors">
                                                            <i class="bi bi-check-circle mr-2"></i>
                                                            Publicar
                                                        </button>
                                                    </form>
                                                <?php elseif ($post->status === 'published'): ?>
                                                    <form method="POST" action="<?= url('/admin/blog/posts/' . $post->id . '/draft') ?>" class="block">
                                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-yellow-600 hover:bg-yellow-50 transition-colors">
                                                            <i class="bi bi-pencil mr-2"></i>
                                                            Marcar como borrador
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                
                                                <form method="POST" action="<?= url('/admin/blog/posts/' . $post->id . '/duplicate') ?>" class="block">
                                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-blue-600 hover:bg-blue-50 transition-colors">
                                                        <i class="bi bi-files mr-2"></i>
                                                        Duplicar
                                                    </button>
                                                </form>
                                                
                                                <div class="border-t border-gray-100"></div>
                                                
                                                <form method="POST" action="<?= url('/admin/blog/posts/' . $post->id) ?>" 
                                                      onsubmit="return confirm('¿Estás seguro de que quieres eliminar este post? Esta acción no se puede deshacer.')" 
                                                      class="block">
                                                    <input type="hidden" name="_method" value="DELETE">
                                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                                        <i class="bi bi-trash mr-2"></i>
                                                        Eliminar
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="text-center">
                                    <i class="bi bi-journal-text text-6xl text-gray-300 mb-4"></i>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">No hay posts</h3>
                                    <p class="text-gray-500 mb-6">Comienza creando tu primer post del blog.</p>
                                    <a href="<?= url('/admin/blog/posts/create') ?>" 
                                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                        <i class="bi bi-plus-lg mr-2"></i>
                                        Crear primer post
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        <?php if ($posts->hasPages()): ?>
            <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1 flex justify-between sm:hidden">
                        <?php if ($posts->onFirstPage()): ?>
                            <span class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-500 bg-white cursor-not-allowed">
                                Anterior
                            </span>
                        <?php else: ?>
                            <a href="<?= $posts->previousPageUrl() ?>" 
                               class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                Anterior
                            </a>
                        <?php endif; ?>

                        <?php if ($posts->hasMorePages()): ?>
                            <a href="<?= $posts->nextPageUrl() ?>" 
                               class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                Siguiente
                            </a>
                        <?php else: ?>
                            <span class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-500 bg-white cursor-not-allowed">
                                Siguiente
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-gray-700">
                                Mostrando
                                <span class="font-medium"><?= $posts->firstItem() ?></span>
                                a
                                <span class="font-medium"><?= $posts->lastItem() ?></span>
                                de
                                <span class="font-medium"><?= $posts->total() ?></span>
                                resultados
                            </p>
                        </div>
                        <div>
                            <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                                <?php if ($posts->onFirstPage()): ?>
                                    <span class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 cursor-not-allowed">
                                        <i class="bi bi-chevron-left"></i>
                                    </span>
                                <?php else: ?>
                                    <a href="<?= $posts->previousPageUrl() ?>" 
                                       class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                        <i class="bi bi-chevron-left"></i>
                                    </a>
                                <?php endif; ?>

                                <?php for ($i = 1; $i <= $posts->lastPage(); $i++): ?>
                                    <?php if ($i == $posts->currentPage()): ?>
                                        <span class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-blue-50 text-sm font-medium text-blue-600">
                                            <?= $i ?>
                                        </span>
                                    <?php else: ?>
                                        <a href="<?= $posts->url($i) ?>" 
                                           class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                                            <?= $i ?>
                                        </a>
                                    <?php endif; ?>
                                <?php endfor; ?>

                                <?php if ($posts->hasMorePages()): ?>
                                    <a href="<?= $posts->nextPageUrl() ?>" 
                                       class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 cursor-not-allowed">
                                        <i class="bi bi-chevron-right"></i>
                                    </span>
                                <?php endif; ?>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

<script>
// Funcionalidad para selección múltiple
document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.querySelector('thead input[type="checkbox"]');
    const itemCheckboxes = document.querySelectorAll('tbody input[type="checkbox"]');
    
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            itemCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
    }
    
    // Actualizar checkbox principal cuando cambien los individuales
    itemCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const checkedCount = document.querySelectorAll('tbody input[type="checkbox"]:checked').length;
            selectAllCheckbox.checked = checkedCount === itemCheckboxes.length;
            selectAllCheckbox.indeterminate = checkedCount > 0 && checkedCount < itemCheckboxes.length;
        });
    });
});
</script>
