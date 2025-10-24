<?php
$title = 'Gestión de Comentarios';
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
        <div class="bg-gradient-to-br from-green-600 via-emerald-600 to-teal-700 rounded-2xl shadow-2xl p-8">
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="comments-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                            <circle cx="20" cy="20" r="2" fill="white"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#comments-pattern)"/>
                </svg>
            </div>
            
            <div class="relative z-10">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6 mb-6">
                    <div class="flex items-start space-x-4 flex-1">
                        <div class="hidden md:block p-4 bg-white/10 backdrop-blur-sm rounded-2xl">
                            <i class="bi bi-chat-dots text-4xl text-white"></i>
                        </div>
                        
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">
                                    Gestión de Comentarios
                                </h1>
                                <span class="hidden md:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm">
                                    <i class="bi bi-database mr-1"></i>
                                    <?= $comments->total() ?? 0 ?> comentarios
                                </span>
                            </div>
                            <p class="text-green-100 text-base md:text-lg">
                                Administra los comentarios del blog
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex flex-row gap-3 md:self-start">
                        <button onclick="exportComments()" 
                                class="inline-flex items-center justify-center px-5 py-3 bg-white/10 hover:bg-white/20 text-white rounded-xl font-medium transition-all duration-200 backdrop-blur-sm border border-white/20 hover:border-white/30 hover:scale-105 transform">
                            <i class="bi bi-download mr-2"></i>
                            <span class="hidden sm:inline">Exportar</span>
                        </button>
                    </div>
                </div>
                
                <div class="flex items-center text-sm text-green-200">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Contenidos', 'url' => '/contents'],
                        ['text' => 'Comentarios', 'url' => null]
                    ]) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Comment Statistics Section - Diseño Creativo -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="relative overflow-hidden bg-gradient-to-br from-green-50 via-emerald-100 to-teal-100 rounded-2xl shadow-sm border border-green-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-400/20 to-emerald-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-chat-dots text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-green-800">Total Comentarios</p>
                                <p class="text-3xl font-bold text-green-900"><?= $comments->total() ?? 0 ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-green-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-green-800 font-medium">Todos los comentarios</span>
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
                                <i class="bi bi-check-circle-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-blue-800">Aprobados</p>
                                <p class="text-3xl font-bold text-blue-900">
                                    <?= $approvedCount ?? 0 ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-blue-800 font-medium">Comentarios aprobados</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="relative overflow-hidden bg-gradient-to-br from-orange-50 via-amber-100 to-yellow-100 rounded-2xl shadow-sm border border-orange-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-orange-400/20 to-amber-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-amber-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-clock-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-orange-800">Pendientes</p>
                                <p class="text-3xl font-bold text-orange-900">
                                    <?= $pendingCount ?? 0 ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-orange-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-orange-800 font-medium">En revisión</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="relative overflow-hidden bg-gradient-to-br from-red-50 via-rose-100 to-pink-100 rounded-2xl shadow-sm border border-red-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-red-400/20 to-rose-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-rose-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-x-circle-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-red-800">Rechazados</p>
                                <p class="text-3xl font-bold text-red-900">
                                    <?= $rejectedCount ?? 0 ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-red-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-red-800 font-medium">Comentarios rechazados</span>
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
                        <i class="bi bi-chat-dots text-blue-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Comentarios</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $totalCount ?? 0 ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-clock text-yellow-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Pendientes</p>
                    <p class="text-2xl font-semibold text-gray-900">
                        <?= $pendingCount ?? 0 ?>
                    </p>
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
                    <p class="text-sm font-medium text-gray-500">Aprobados</p>
                    <p class="text-2xl font-semibold text-gray-900">
                        <?= $approvedCount ?? 0 ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-shield-exclamation text-red-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Rechazados</p>
                    <p class="text-2xl font-semibold text-gray-900">
                        <?= $rejectedCount ?? 0 ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros y Búsqueda -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8" data-aos="fade-up" data-aos-delay="200">
        <form method="GET" action="<?= url('/contents/comments') ?>" class="grid grid-cols-1 md:grid-cols-6 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Buscar</label>
                <input type="text" 
                       name="search" 
                       value="<?= e($_GET['search'] ?? '') ?>"
                       placeholder="Buscar por contenido, autor o post..."
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Todos los estados</option>
                    <option value="pending" <?= ($_GET['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pendiente</option>
                    <option value="approved" <?= ($_GET['status'] ?? '') === 'approved' ? 'selected' : '' ?>>Aprobado</option>
                    <option value="rejected" <?= ($_GET['status'] ?? '') === 'rejected' ? 'selected' : '' ?>>Rechazado</option>
                    <option value="spam" <?= ($_GET['status'] ?? '') === 'spam' ? 'selected' : '' ?>>Spam</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Post</label>
                <select name="post_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Todos los posts</option>
                    <?php foreach ($posts as $post): ?>
                        <option value="<?= $post->id ?>" <?= ($_GET['post_id'] ?? '') == $post->id ? 'selected' : '' ?>>
                            <?= e(strlen($post->title) > 50 ? substr($post->title, 0, 50) . '...' : $post->title) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Fecha Desde</label>
                <input type="date" 
                       name="date_from" 
                       value="<?= e($_GET['date_from'] ?? '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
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

    <!-- Acciones Masivas -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-8" data-aos="fade-up" data-aos-delay="250">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-500">Acciones masivas:</span>
                <button onclick="bulkAction('approve')" class="px-3 py-1 bg-green-100 text-green-700 rounded text-sm hover:bg-green-200">
                    <i class="bi bi-check mr-1"></i>Aprobar
                </button>
                <button onclick="bulkAction('reject')" class="px-3 py-1 bg-red-100 text-red-700 rounded text-sm hover:bg-red-200">
                    <i class="bi bi-x mr-1"></i>Rechazar
                </button>
                <button onclick="bulkAction('spam')" class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded text-sm hover:bg-yellow-200">
                    <i class="bi bi-shield-exclamation mr-1"></i>Marcar Spam
                </button>
                <button onclick="bulkAction('delete')" class="px-3 py-1 bg-gray-100 text-gray-700 rounded text-sm hover:bg-gray-200">
                    <i class="bi bi-trash mr-1"></i>Eliminar
                </button>
            </div>
            <div class="text-sm text-gray-500">
                <span id="selectedCount">0</span> seleccionados
            </div>
        </div>
    </div>

    <!-- Tabla de Comentarios -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden" data-aos="fade-up" data-aos-delay="300">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Comentario
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Autor
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Post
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
                    <?php if ($comments->isNotEmpty()): ?>
                        <?php foreach ($comments as $index => $comment): ?>
                            <tr class="hover:bg-gray-50 transition-colors" data-aos="fade-up" data-aos-delay="<?= ($index * 50) + 400 ?>">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <input type="checkbox" value="<?= $comment->id ?>" class="comment-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                </td>
                                
                                <td class="px-6 py-4">
                                    <div class="flex items-start space-x-3">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm text-gray-900 line-clamp-3">
                                                <?= e(strlen($comment->content) > 150 ? substr($comment->content, 0, 150) . '...' : $comment->content) ?>
                                            </p>
                                            <?php if ($comment->parent_id): ?>
                                                <p class="text-xs text-blue-600 mt-1">
                                                    <i class="bi bi-reply mr-1"></i>Respuesta a comentario
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <img src="<?= e($comment->user->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($comment->user->nombre . ' ' . $comment->user->apellido) . '&background=3b82f6&color=fff') ?>"
                                             alt="<?= e($comment->user->nombre . ' ' . $comment->user->apellido) ?>"
                                             class="w-8 h-8 rounded-full">
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-gray-900">
                                                <?= e($comment->user->nombre . ' ' . $comment->user->apellido) ?>
                                            </p>
                                            <p class="text-xs text-gray-500"><?= e($comment->user->email) ?></p>
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4">
                                    <div class="max-w-xs">
                                        <a href="<?= url('/blog/' . $comment->post->slug) ?>" 
                                           class="text-sm text-blue-600 hover:text-blue-800 line-clamp-2 block">
                                            <?= e(strlen($comment->post->title) > 60 ? substr($comment->post->title, 0, 60) . '...' : $comment->post->title) ?>
                                        </a>
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php
                                    $statusConfig = [
                                        'pending' => ['class' => 'bg-yellow-100 text-yellow-800', 'icon' => 'bi-clock', 'label' => 'Pendiente'],
                                        'approved' => ['class' => 'bg-green-100 text-green-800', 'icon' => 'bi-check-circle', 'label' => 'Aprobado'],
                                        'rejected' => ['class' => 'bg-red-100 text-red-800', 'icon' => 'bi-x-circle', 'label' => 'Rechazado'],
                                        'spam' => ['class' => 'bg-orange-100 text-orange-800', 'icon' => 'bi-shield-exclamation', 'label' => 'Spam'],
                                    ];
                                    $config = $statusConfig[$comment->status] ?? $statusConfig['pending'];
                                    ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $config['class'] ?>">
                                        <i class="<?= $config['icon'] ?> mr-1"></i>
                                        <?= $config['label'] ?>
                                    </span>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div class="space-y-1">
                                        <div><?= $comment->created_at->format('d/m/Y H:i') ?></div>
                                        <?php if ($comment->created_at != $comment->updated_at): ?>
                                            <div class="text-xs">Editado: <?= $comment->updated_at->format('d/m/Y H:i') ?></div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-2">
                                        <!-- Ver -->
                                        <a href="<?= url('/contents/comments/' . $comment->id) ?>" 
                                           class="text-blue-600 hover:text-blue-900 transition-colors"
                                           title="Ver comentario">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        
                                        <!-- Aprobar -->
                                        <?php if ($comment->status !== 'approved'): ?>
                                            <form method="POST" action="<?= url('/contents/comments/' . $comment->id . '/approve') ?>" class="inline">
                                                <button type="submit" 
                                                        class="text-green-600 hover:text-green-900 transition-colors"
                                                        title="Aprobar comentario">
                                                    <i class="bi bi-check"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        
                                        <!-- Rechazar -->
                                        <?php if ($comment->status !== 'rejected'): ?>
                                            <form method="POST" action="<?= url('/contents/comments/' . $comment->id . '/reject') ?>" class="inline">
                                                <button type="submit" 
                                                        class="text-red-600 hover:text-red-900 transition-colors"
                                                        title="Rechazar comentario">
                                                    <i class="bi bi-x"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        
                                        <!-- Marcar Spam -->
                                        <?php if ($comment->status !== 'spam'): ?>
                                            <form method="POST" action="<?= url('/contents/comments/' . $comment->id . '/spam') ?>" class="inline">
                                                <button type="submit" 
                                                        class="text-yellow-600 hover:text-yellow-900 transition-colors"
                                                        title="Marcar como spam">
                                                    <i class="bi bi-shield-exclamation"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        
                                        <!-- Eliminar -->
                                        <form method="POST" action="<?= url('/contents/comments/' . $comment->id) ?>" 
                                              onsubmit="return confirm('¿Estás seguro de que quieres eliminar este comentario? Esta acción no se puede deshacer.')" 
                                              class="inline">
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button type="submit" 
                                                    class="text-gray-600 hover:text-gray-900 transition-colors"
                                                    title="Eliminar comentario">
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
                                    <i class="bi bi-chat-dots text-6xl text-gray-300 mb-4"></i>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">No hay comentarios</h3>
                                    <p class="text-gray-500 mb-6">Los comentarios aparecerán aquí cuando los usuarios los envíen.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        <?php if ($comments->hasPages()): ?>
            <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1 flex justify-between sm:hidden">
                        <?php if ($comments->onFirstPage()): ?>
                            <span class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-500 bg-white cursor-not-allowed">
                                Anterior
                            </span>
                        <?php else: ?>
                            <a href="<?= $comments->previousPageUrl() ?>" 
                               class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                Anterior
                            </a>
                        <?php endif; ?>

                        <?php if ($comments->hasMorePages()): ?>
                            <a href="<?= $comments->nextPageUrl() ?>" 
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
                                <span class="font-medium"><?= $comments->firstItem() ?></span>
                                a
                                <span class="font-medium"><?= $comments->lastItem() ?></span>
                                de
                                <span class="font-medium"><?= $comments->total() ?></span>
                                resultados
                            </p>
                        </div>
                        <div>
                            <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                                <?php if ($comments->onFirstPage()): ?>
                                    <span class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 cursor-not-allowed">
                                        <i class="bi bi-chevron-left"></i>
                                    </span>
                                <?php else: ?>
                                    <a href="<?= $comments->previousPageUrl() ?>" 
                                       class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                        <i class="bi bi-chevron-left"></i>
                                    </a>
                                <?php endif; ?>

                                <?php for ($i = 1; $i <= $comments->lastPage(); $i++): ?>
                                    <?php if ($i == $comments->currentPage()): ?>
                                        <span class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-blue-50 text-sm font-medium text-blue-600">
                                            <?= $i ?>
                                        </span>
                                    <?php else: ?>
                                        <a href="<?= $comments->url($i) ?>" 
                                           class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                                            <?= $i ?>
                                        </a>
                                    <?php endif; ?>
                                <?php endfor; ?>

                                <?php if ($comments->hasMorePages()): ?>
                                    <a href="<?= $comments->nextPageUrl() ?>" 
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

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

<?php $this->stop(); ?>

<?php $this->start('scripts') ?>
<script>
// Funcionalidad para selección múltiple
document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('selectAll');
    const itemCheckboxes = document.querySelectorAll('.comment-checkbox');
    
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            itemCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateSelectedCount();
        });
    }
    
    // Actualizar checkbox principal cuando cambien los individuales
    itemCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const checkedCount = document.querySelectorAll('.comment-checkbox:checked').length;
            selectAllCheckbox.checked = checkedCount === itemCheckboxes.length;
            selectAllCheckbox.indeterminate = checkedCount > 0 && checkedCount < itemCheckboxes.length;
            updateSelectedCount();
        });
    });
});

function updateSelectedCount() {
    const checkedCount = document.querySelectorAll('.comment-checkbox:checked').length;
    document.getElementById('selectedCount').textContent = checkedCount;
}

function bulkAction(action) {
    const checkedBoxes = document.querySelectorAll('.comment-checkbox:checked');
    if (checkedBoxes.length === 0) {
        alert('Por favor selecciona al menos un comentario');
        return;
    }
    
    const commentIds = Array.from(checkedBoxes).map(cb => cb.value);
    
    if (confirm(`¿Estás seguro de que quieres ${action} ${commentIds.length} comentario(s)?`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= url('/contents/comments/bulk-action') ?>';
        
        const actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'action';
        actionInput.value = action;
        form.appendChild(actionInput);
        
        commentIds.forEach(id => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'comment_ids[]';
            input.value = id;
            form.appendChild(input);
        });
        
        document.body.appendChild(form);
        form.submit();
    }
}

function exportComments(format = 'excel') {
    console.log(`📊 Exportando comentarios en formato ${format}...`);
    window.location.href = `/contents/comments/export?format=${format}`;
}
</script>
<?php $this->stop() ?>
