<?php
$title = 'Gestión de Tags';
$active = 'contents';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>

<div class="container mx-auto px-4 py-8">
    <!-- Header Optimizado con Breadcrumb -->
    <div class="mb-8 relative overflow-hidden">
        <div class="bg-gradient-to-br from-teal-600 via-cyan-600 to-blue-700 rounded-2xl shadow-2xl p-8">
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="tags-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                            <circle cx="20" cy="20" r="2" fill="white"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#tags-pattern)"/>
                </svg>
            </div>
            
            <div class="relative z-10">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6 mb-6">
                    <div class="flex items-start space-x-4 flex-1">
                        <div class="hidden md:block p-4 bg-white/10 backdrop-blur-sm rounded-2xl">
                            <i class="bi bi-hash text-4xl text-white"></i>
                        </div>
                        
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">
                                    Gestión de Tags
                                </h1>
                                <span class="hidden md:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm">
                                    <i class="bi bi-database mr-1"></i>
                                    <?= $tags->total() ?? 0 ?> tags
                                </span>
                            </div>
                            <p class="text-teal-100 text-base md:text-lg">
                                Administra las etiquetas del blog
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex flex-row gap-3 md:self-start">
                        <button onclick="exportTags()" 
                                class="inline-flex items-center justify-center px-5 py-3 bg-white/10 hover:bg-white/20 text-white rounded-xl font-medium transition-all duration-200 backdrop-blur-sm border border-white/20 hover:border-white/30 hover:scale-105 transform">
                            <i class="bi bi-download mr-2"></i>
                            <span class="hidden sm:inline">Exportar</span>
                        </button>
                        
                        <a href="<?= url('/contents/tags/create') ?>" 
                           class="inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-gray-50 text-teal-600 rounded-xl font-semibold transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105 transform">
                            <i class="bi bi-plus-circle-fill mr-2 text-lg"></i>
                            Nuevo
                        </a>
                    </div>
                </div>
                
                <div class="flex items-center text-sm text-teal-200">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Contenidos', 'url' => '/contents'],
                        ['text' => 'Tags', 'url' => null]
                    ]) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Tag Statistics Section - Diseño Creativo -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="relative overflow-hidden bg-gradient-to-br from-teal-50 via-cyan-100 to-blue-100 rounded-2xl shadow-sm border border-teal-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-teal-400/20 to-cyan-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-teal-500 to-cyan-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-hash text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-teal-800">Total Tags</p>
                                <p class="text-3xl font-bold text-teal-900"><?= $tags->total() ?? 0 ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-teal-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-teal-800 font-medium">Todas las etiquetas</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="relative overflow-hidden bg-gradient-to-br from-green-50 via-emerald-100 to-teal-100 rounded-2xl shadow-sm border border-green-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-400/20 to-emerald-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-check-circle-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-green-800">Activos</p>
                                <p class="text-3xl font-bold text-green-900">
                                    <?= $activeCount ?? 0 ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-green-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-green-800 font-medium">Tags activos</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="relative overflow-hidden bg-gradient-to-br from-blue-50 via-blue-100 to-indigo-100 rounded-2xl shadow-sm border border-blue-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-400/20 to-indigo-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-journal-text text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-blue-800">Con Posts</p>
                                <p class="text-3xl font-bold text-blue-900">0</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-blue-800 font-medium">Con contenido</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="relative overflow-hidden bg-gradient-to-br from-purple-50 via-violet-100 to-fuchsia-100 rounded-2xl shadow-sm border border-purple-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-400/20 to-violet-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-violet-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-star-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-purple-800">Populares</p>
                                <p class="text-3xl font-bold text-purple-900">0</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-purple-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-purple-800 font-medium">Más usados</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-tags text-blue-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Tags</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $tags->total() ?></p>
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
                    <p class="text-sm font-medium text-gray-500">Activos</p>
                    <p class="text-2xl font-semibold text-gray-900">
                        <?= $activeCount ?? 0 ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-pause-circle text-yellow-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Inactivos</p>
                    <p class="text-2xl font-semibold text-gray-900">
                        <?= $inactiveCount ?? 0 ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-journal-text text-purple-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Con Posts</p>
                    <p class="text-2xl font-semibold text-gray-900">
                        <?= $withPostsCount ?? 0 ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros y Búsqueda -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8" data-aos="fade-up" data-aos-delay="200">
        <form method="GET" action="<?= url('/contents/tags') ?>" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Buscar</label>
                <input type="text" 
                       name="search" 
                       value="<?= e($_GET['search'] ?? '') ?>"
                       placeholder="Buscar por nombre o descripción..."
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Todos los estados</option>
                    <option value="active" <?= ($_GET['status'] ?? '') === 'active' ? 'selected' : '' ?>>Activo</option>
                    <option value="inactive" <?= ($_GET['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactivo</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Ordenar por</label>
                <select name="sort" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="name" <?= ($_GET['sort'] ?? 'name') === 'name' ? 'selected' : '' ?>>Nombre</option>
                    <option value="posts_count" <?= ($_GET['sort'] ?? '') === 'posts_count' ? 'selected' : '' ?>>Número de Posts</option>
                    <option value="created_at" <?= ($_GET['sort'] ?? '') === 'created_at' ? 'selected' : '' ?>>Fecha de Creación</option>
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

    <!-- Tabla de Tags -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden" data-aos="fade-up" data-aos-delay="300">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <input type="checkbox" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Tag
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Descripción
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Posts
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Estado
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
                    <?php if ($tags->isNotEmpty()): ?>
                        <?php foreach ($tags as $index => $tag): ?>
                            <tr class="hover:bg-gray-50 transition-colors" data-aos="fade-up" data-aos-delay="<?= ($index * 50) + 400 ?>">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <input type="checkbox" value="<?= $tag->id ?>" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                </td>
                                
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium text-white mr-3"
                                              style="background-color: <?= e($tag->color) ?>">
                                            <?= e($tag->name) ?>
                                        </span>
                                        <span class="text-xs text-gray-500"><?= e($tag->slug) ?></span>
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4">
                                    <p class="text-sm text-gray-900 line-clamp-2">
                                        <?= e($tag->description ?? 'Sin descripción') ?>
                                    </p>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            <i class="bi bi-journal-text mr-1"></i>
                                            <?= $tag->posts_count ?>
                                        </span>
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $tag->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' ?>">
                                        <i class="bi bi-<?= $tag->status === 'active' ? 'check-circle' : 'pause-circle' ?> mr-1"></i>
                                        <?= $tag->status === 'active' ? 'Activo' : 'Inactivo' ?>
                                    </span>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div class="space-y-1">
                                        <div>Creado: <?= $tag->created_at->format('d/m/Y') ?></div>
                                        <div>Actualizado: <?= $tag->updated_at->format('d/m/Y') ?></div>
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-2">
                                        <!-- Ver -->
                                        <a href="<?= url('/contents/tags/' . $tag->id) ?>" 
                                           class="text-blue-600 hover:text-blue-900 transition-colors"
                                           title="Ver tag">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        
                                        <!-- Editar -->
                                        <a href="<?= url('/contents/tags/' . $tag->id . '/edit') ?>" 
                                           class="text-indigo-600 hover:text-indigo-900 transition-colors"
                                           title="Editar tag">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        
                                        <!-- Toggle Estado -->
                                        <form method="POST" action="<?= url('/contents/tags/' . $tag->id . '/toggle-status') ?>" class="inline">
                                            <button type="submit" 
                                                    class="text-<?= $tag->status === 'active' ? 'yellow' : 'green' ?>-600 hover:text-<?= $tag->status === 'active' ? 'yellow' : 'green' ?>-900 transition-colors"
                                                    title="<?= $tag->status === 'active' ? 'Desactivar' : 'Activar' ?> tag">
                                                <i class="bi bi-<?= $tag->status === 'active' ? 'pause' : 'play' ?>"></i>
                                            </button>
                                        </form>
                                        
                                        <!-- Eliminar -->
                                        <form method="POST" action="<?= url('/contents/tags/' . $tag->id) ?>" 
                                              onsubmit="return confirm('¿Estás seguro de que quieres eliminar este tag? Esta acción no se puede deshacer.')" 
                                              class="inline">
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button type="submit" 
                                                    class="text-red-600 hover:text-red-900 transition-colors"
                                                    title="Eliminar tag">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="text-center">
                                    <i class="bi bi-tags text-6xl text-gray-300 mb-4"></i>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">No hay tags</h3>
                                    <p class="text-gray-500 mb-6">Comienza creando tu primer tag del blog.</p>
                                    <a href="<?= url('/contents/tags/create') ?>" 
                                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                        <i class="bi bi-plus-lg mr-2"></i>
                                        Crear primer tag
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        <?php if ($tags->hasPages()): ?>
            <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1 flex justify-between sm:hidden">
                        <?php if ($tags->onFirstPage()): ?>
                            <span class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-500 bg-white cursor-not-allowed">
                                Anterior
                            </span>
                        <?php else: ?>
                            <a href="<?= $tags->previousPageUrl() ?>" 
                               class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                Anterior
                            </a>
                        <?php endif; ?>

                        <?php if ($tags->hasMorePages()): ?>
                            <a href="<?= $tags->nextPageUrl() ?>" 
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
                                <span class="font-medium"><?= $tags->firstItem() ?></span>
                                a
                                <span class="font-medium"><?= $tags->lastItem() ?></span>
                                de
                                <span class="font-medium"><?= $tags->total() ?></span>
                                resultados
                            </p>
                        </div>
                        <div>
                            <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                                <?php if ($tags->onFirstPage()): ?>
                                    <span class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 cursor-not-allowed">
                                        <i class="bi bi-chevron-left"></i>
                                    </span>
                                <?php else: ?>
                                    <a href="<?= $tags->previousPageUrl() ?>" 
                                       class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                        <i class="bi bi-chevron-left"></i>
                                    </a>
                                <?php endif; ?>

                                <?php for ($i = 1; $i <= $tags->lastPage(); $i++): ?>
                                    <?php if ($i == $tags->currentPage()): ?>
                                        <span class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-blue-50 text-sm font-medium text-blue-600">
                                            <?= $i ?>
                                        </span>
                                    <?php else: ?>
                                        <a href="<?= $tags->url($i) ?>" 
                                           class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                                            <?= $i ?>
                                        </a>
                                    <?php endif; ?>
                                <?php endfor; ?>

                                <?php if ($tags->hasMorePages()): ?>
                                    <a href="<?= $tags->nextPageUrl() ?>" 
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

function exportTags(format = 'excel') {
    console.log(`📊 Exportando tags en formato ${format}...`);
    window.location.href = `/contents/tags/export?format=${format}`;
}
</script>

<?php $this->stop(); ?>

<?php $this->start('scripts') ?>
<script>
// Scripts específicos para la gestión de tags
</script>
<?php $this->stop() ?>
