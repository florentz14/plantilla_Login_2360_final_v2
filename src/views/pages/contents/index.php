<?php
/**
 * Vista de Dashboard de Contenidos
 * Muestra un dashboard centralizado con acceso rápido a todas las secciones de contenidos
 * Incluye estadísticas, contenidos recientes y navegación por categorías
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Gestión de Contenidos',
    'active' => 'contents'
]); ?>

<?php $this->start('main_content'); ?>
<div class="bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100" x-data="contentsManager()">
    
    <!-- Header Optimizado con Breadcrumb -->
    <div class="mb-8 relative overflow-hidden">
        <div class="bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-700 rounded-2xl shadow-2xl p-8">
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="contents-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                            <circle cx="20" cy="20" r="2" fill="white"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#contents-pattern)"/>
                </svg>
            </div>
            
            <div class="relative z-10">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6 mb-6">
                    <div class="flex items-start space-x-4 flex-1">
                        <div class="hidden md:block p-4 bg-white/10 backdrop-blur-sm rounded-2xl">
                            <i class="bi bi-newspaper text-4xl text-white"></i>
                        </div>
                        
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">
                                    Gestión de Contenidos
                                </h1>
                                <span class="hidden md:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm">
                                    <i class="bi bi-database mr-1"></i>
                                    <?= $stats['total_posts'] ?? 0 ?> posts
                                </span>
                            </div>
                            <p class="text-indigo-100 text-base md:text-lg">
                                Centro de control para gestionar todos los contenidos del blog
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex flex-row gap-3 md:self-start">
                        <button onclick="createNewContent()" 
                                class="inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-gray-50 text-indigo-600 rounded-xl font-semibold transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105 transform">
                            <i class="bi bi-plus-circle-fill mr-2 text-lg"></i>
                            Nuevo Contenido
                        </button>
                    </div>
                </div>
                
                <div class="flex items-center text-sm text-indigo-200">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Contenidos', 'url' => null]
                    ]) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Statistics Section - Diseño Creativo -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="relative overflow-hidden bg-gradient-to-br from-blue-50 via-blue-100 to-indigo-100 rounded-2xl shadow-sm border border-blue-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-400/20 to-indigo-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-newspaper text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-blue-800">Total Posts</p>
                                <p class="text-3xl font-bold text-blue-900"><?= $stats['total_posts'] ?? 0 ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-blue-800 font-medium">Todos los artículos</span>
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
                                <i class="bi bi-eye-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-green-800">Publicados</p>
                                <p class="text-3xl font-bold text-green-900"><?= $stats['published_posts'] ?? 0 ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-green-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-green-800 font-medium">Posts visibles</span>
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
                                <i class="bi bi-chat-dots text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-orange-800">Comentarios</p>
                                <p class="text-3xl font-bold text-orange-900"><?= $stats['total_comments'] ?? 0 ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-orange-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-orange-800 font-medium">Total comentarios</span>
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
                                <i class="bi bi-images text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-purple-800">Archivos</p>
                                <p class="text-3xl font-bold text-purple-900"><?= $stats['total_media'] ?? 0 ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-purple-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-purple-800 font-medium">Archivos multimedia</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Access Cards Section -->
    <div class="mb-10">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-slate-800 flex items-center">
                <i class="bi bi-lightning-fill text-indigo-600 mr-3"></i>
                Acceso Rápido
            </h2>
            <div class="text-sm text-slate-500">
                Navega directamente a las secciones de contenidos
            </div>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
            <!-- Posts -->
            <a href="<?= url('/contents/posts') ?>" class="group relative overflow-hidden bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl border border-gray-200 hover:border-blue-300 transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex flex-col items-center text-center">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-100 to-blue-200 rounded-2xl flex items-center justify-center mb-4 group-hover:from-blue-500 group-hover:to-blue-600 transition-all duration-300">
                        <i class="bi bi-newspaper text-blue-600 group-hover:text-white text-xl"></i>
                    </div>
                    <span class="font-semibold text-slate-800 text-sm mb-1">Posts</span>
                    <span class="text-xs text-slate-500"><?= $stats['total_posts'] ?? 0 ?> artículos</span>
                </div>
                <div class="absolute inset-0 bg-gradient-to-br from-blue-500/0 to-blue-500/0 group-hover:from-blue-500/5 group-hover:to-blue-500/10 transition-all duration-300"></div>
            </a>

            <!-- Comments -->
            <a href="<?= url('/contents/comments') ?>" class="group relative overflow-hidden bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl border border-gray-200 hover:border-green-300 transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex flex-col items-center text-center">
                    <div class="w-14 h-14 bg-gradient-to-br from-green-100 to-green-200 rounded-2xl flex items-center justify-center mb-4 group-hover:from-green-500 group-hover:to-green-600 transition-all duration-300">
                        <i class="bi bi-chat-dots text-green-600 group-hover:text-white text-xl"></i>
                    </div>
                    <span class="font-semibold text-slate-800 text-sm mb-1">Comentarios</span>
                    <span class="text-xs text-slate-500"><?= $stats['total_comments'] ?? 0 ?> comentarios</span>
                </div>
                <div class="absolute inset-0 bg-gradient-to-br from-green-500/0 to-green-500/0 group-hover:from-green-500/5 group-hover:to-green-500/10 transition-all duration-300"></div>
            </a>

            <!-- Media -->
            <a href="<?= url('/contents/media') ?>" class="group relative overflow-hidden bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl border border-gray-200 hover:border-purple-300 transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex flex-col items-center text-center">
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-100 to-purple-200 rounded-2xl flex items-center justify-center mb-4 group-hover:from-purple-500 group-hover:to-purple-600 transition-all duration-300">
                        <i class="bi bi-images text-purple-600 group-hover:text-white text-xl"></i>
                    </div>
                    <span class="font-semibold text-slate-800 text-sm mb-1">Medios</span>
                    <span class="text-xs text-slate-500"><?= $stats['total_media'] ?? 0 ?> archivos</span>
                </div>
                <div class="absolute inset-0 bg-gradient-to-br from-purple-500/0 to-purple-500/0 group-hover:from-purple-500/5 group-hover:to-purple-500/10 transition-all duration-300"></div>
            </a>

            <!-- Categories -->
            <a href="<?= url('/contents/categories') ?>" class="group relative overflow-hidden bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl border border-gray-200 hover:border-orange-300 transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex flex-col items-center text-center">
                    <div class="w-14 h-14 bg-gradient-to-br from-orange-100 to-orange-200 rounded-2xl flex items-center justify-center mb-4 group-hover:from-orange-500 group-hover:to-orange-600 transition-all duration-300">
                        <i class="bi bi-tags text-orange-600 group-hover:text-white text-xl"></i>
                    </div>
                    <span class="font-semibold text-slate-800 text-sm mb-1">Categorías</span>
                    <span class="text-xs text-slate-500"><?= $stats['total_categories'] ?? 0 ?> categorías</span>
                </div>
                <div class="absolute inset-0 bg-gradient-to-br from-orange-500/0 to-orange-500/0 group-hover:from-orange-500/5 group-hover:to-orange-500/10 transition-all duration-300"></div>
            </a>

            <!-- Tags -->
            <a href="<?= url('/contents/tags') ?>" class="group relative overflow-hidden bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl border border-gray-200 hover:border-teal-300 transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex flex-col items-center text-center">
                    <div class="w-14 h-14 bg-gradient-to-br from-teal-100 to-teal-200 rounded-2xl flex items-center justify-center mb-4 group-hover:from-teal-500 group-hover:to-teal-600 transition-all duration-300">
                        <i class="bi bi-hash text-teal-600 group-hover:text-white text-xl"></i>
                    </div>
                    <span class="font-semibold text-slate-800 text-sm mb-1">Tags</span>
                    <span class="text-xs text-slate-500"><?= $stats['total_tags'] ?? 0 ?> etiquetas</span>
                </div>
                <div class="absolute inset-0 bg-gradient-to-br from-teal-500/0 to-teal-500/0 group-hover:from-teal-500/5 group-hover:to-teal-500/10 transition-all duration-300"></div>
            </a>
        </div>
    </div>

    <!-- Recent Content Section -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Contenidos Recientes</h3>
                    <p class="text-sm text-gray-500">Últimos contenidos creados en el sistema</p>
                </div>
                <div class="flex items-center space-x-2">
                    <button onclick="refreshContent()" class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <i class="bi bi-arrow-clockwise mr-2"></i>
                        Actualizar
                    </button>
                    <a href="<?= url('/contents/all') ?>" class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <i class="bi bi-list-ul mr-2"></i>
                        Ver Todos
                    </a>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <?php if (!empty($recentContent)): ?>
                <div class="space-y-4">
                    <?php foreach ($recentContent as $content): ?>
                        <div class="bg-gradient-to-r from-<?= $controller->getContentTypeColor($content['type']) ?>-50 to-<?= $controller->getContentTypeColor($content['type']) ?>-100 rounded-xl p-4 border-l-4 border-<?= $controller->getContentTypeColor($content['type']) ?>-500 hover:shadow-md transition-all duration-200">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-2">
                                        <span class="px-3 py-1 bg-<?= $controller->getContentTypeColor($content['type']) ?>-100 text-<?= $controller->getContentTypeColor($content['type']) ?>-700 rounded-full text-xs font-bold uppercase">
                                            <?= $content['type'] ?>
                                        </span>
                                        <span class="text-gray-500 text-sm font-mono">#<?= $content['id'] ?></span>
                                        <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded text-xs">
                                            <?= $content['author'] ?>
                                        </span>
                                    </div>
                                    <h4 class="font-semibold text-gray-900 mb-1"><?= e($content['title']) ?></h4>
                                    <p class="text-sm text-gray-600">
                                        Creado hace <?= $content['created_at'] ?>
                                        <?php if (isset($content['views'])): ?>
                                            • <?= $content['views'] ?> vistas
                                        <?php endif; ?>
                                        <?php if (isset($content['comments'])): ?>
                                            • <?= $content['comments'] ?> comentarios
                                        <?php endif; ?>
                                    </p>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span class="px-2 py-1 bg-<?= $controller->getStatusColor($content['status']) ?>-100 text-<?= $controller->getStatusColor($content['status']) ?>-700 rounded text-xs font-medium">
                                        <?= ucfirst($content['status']) ?>
                                    </span>
                                    <button onclick="viewContent('<?= $content['id'] ?>', '<?= $content['type'] ?>')" class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">
                                        Ver Detalles
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-12">
                    <i class="bi bi-inbox text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No hay contenidos recientes</h3>
                    <p class="text-gray-500 mb-6">No se han creado contenidos en el sistema recientemente.</p>
                    <button onclick="createNewContent()" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                        <i class="bi bi-plus-circle mr-2"></i>
                        Crear Primer Contenido
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php $this->stop(); ?>

<?php $this->start('scripts') ?>
<script>
function contentsManager() {
    return {
        // Datos del dashboard
        stats: <?= json_encode($stats ?? []) ?>,
        recentContent: <?= json_encode($recentContent ?? []) ?>,
        categoryStats: <?= json_encode($categoryStats ?? []) ?>,
        
        // Funciones de utilidad
        getContentTypeColor(type) {
            const colors = {
                'post': 'blue',
                'comment': 'green',
                'media': 'purple',
                'category': 'orange',
                'tag': 'teal'
            };
            return colors[type] || 'gray';
        },
        
        getStatusColor(status) {
            const colors = {
                'published': 'green',
                'draft': 'yellow',
                'pending': 'orange',
                'approved': 'green',
                'rejected': 'red',
                'active': 'blue'
            };
            return colors[status] || 'gray';
        }
    }
}

// Funciones globales para el dashboard
function createNewContent() {
    console.log('🆕 Creando nuevo contenido...');
    
    // Mostrar modal de selección de tipo de contenido
    Swal.fire({
        title: 'Crear Nuevo Contenido',
        text: 'Selecciona el tipo de contenido que deseas crear',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Continuar',
        cancelButtonText: 'Cancelar',
        html: `
            <div class="grid grid-cols-2 gap-4 mt-4">
                <button onclick="createContentType('post')" class="p-4 border border-blue-200 rounded-lg hover:bg-blue-50 text-left">
                    <i class="bi bi-newspaper text-blue-600 text-2xl mb-2"></i>
                    <div class="font-semibold text-gray-900">Post</div>
                    <div class="text-sm text-gray-500">Artículo del blog</div>
                </button>
                <button onclick="createContentType('comment')" class="p-4 border border-green-200 rounded-lg hover:bg-green-50 text-left">
                    <i class="bi bi-chat-dots text-green-600 text-2xl mb-2"></i>
                    <div class="font-semibold text-gray-900">Comentario</div>
                    <div class="text-sm text-gray-500">Comentario en post</div>
                </button>
                <button onclick="createContentType('media')" class="p-4 border border-purple-200 rounded-lg hover:bg-purple-50 text-left">
                    <i class="bi bi-images text-purple-600 text-2xl mb-2"></i>
                    <div class="font-semibold text-gray-900">Media</div>
                    <div class="text-sm text-gray-500">Archivo multimedia</div>
                </button>
                <button onclick="createContentType('category')" class="p-4 border border-orange-200 rounded-lg hover:bg-orange-50 text-left">
                    <i class="bi bi-tags text-orange-600 text-2xl mb-2"></i>
                    <div class="font-semibold text-gray-900">Categoría</div>
                    <div class="text-sm text-gray-500">Nueva categoría</div>
                </button>
                <button onclick="createContentType('tag')" class="p-4 border border-teal-200 rounded-lg hover:bg-teal-50 text-left">
                    <i class="bi bi-hash text-teal-600 text-2xl mb-2"></i>
                    <div class="font-semibold text-gray-900">Tag</div>
                    <div class="text-sm text-gray-500">Nueva etiqueta</div>
                </button>
            </div>
        `
    });
}

function createContentType(type) {
    const urls = {
        'post': '/contents/posts/create',
        'comment': '/contents/comments/create',
        'media': '/contents/media/create',
        'category': '/contents/categories/create',
        'tag': '/contents/tags/create'
    };
    
    if (urls[type]) {
        window.location.href = urls[type];
    }
}

function viewContent(contentId, contentType) {
    console.log(`👁️ Viendo ${contentType}: ${contentId}`);
    // Redirigir a la vista de detalles del contenido
    window.location.href = `/contents/${contentType}/${contentId}`;
}

function refreshContent() {
    console.log('🔄 Actualizando contenidos...');
    
    // Mostrar loading
    Swal.fire({
        title: 'Actualizando...',
        text: 'Cargando contenidos recientes',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Simular actualización (en una implementación real, harías una petición AJAX)
    setTimeout(() => {
        Swal.close();
        location.reload();
    }, 1500);
}

// Exponer funciones globalmente
window.createNewContent = createNewContent;
window.viewContent = viewContent;
window.refreshContent = refreshContent;
window.createContentType = createContentType;

console.log('✅ Dashboard de Contenidos inicializado correctamente');
</script>
<?php $this->stop() ?>
