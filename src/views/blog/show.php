<?php
/**
 * Vista de post individual del blog
 * Muestra el post completo con comentarios y sidebar
 */
?>
<?php $this->layout('layouts/guest', ['title' => ($post->title ?? 'Post') . ' - Blog - NovaSolutions']); ?>

<?php $this->start('styles'); ?>
<style>
    .blog-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #87ceeb 100%);
    }
</style>

<?php $this->stop(); ?>

<div class="container mx-auto px-4 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Contenido Principal -->
        <div class="lg:col-span-2">
            <article class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                
                <!-- Imagen Destacada -->
                <?php if ($post->featured_image): ?>
                    <div class="aspect-w-16 aspect-h-9">
                        <img src="<?= e($post->featured_image) ?>" 
                             alt="<?= e($post->title) ?>"
                             class="w-full h-64 lg:h-96 object-cover">
                    </div>
                <?php endif; ?>

                <div class="p-8">
                    <!-- Meta del Post -->
                    <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 mb-6">
                        <div class="flex items-center gap-2">
                            <img src="<?= e($post->user->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($post->user->nombre . ' ' . $post->user->apellido) . '&background=3b82f6&color=fff') ?>"
                                 alt="<?= e($post->user->nombre . ' ' . $post->user->apellido) ?>"
                                 class="w-10 h-10 rounded-full">
                            <span class="font-medium"><?= e($post->user->nombre . ' ' . $post->user->apellido) ?></span>
                        </div>
                        <div class="flex items-center gap-1">
                            <i class="bi bi-calendar"></i>
                            <span><?= $post->published_at->format('d M Y') ?></span>
                        </div>
                        <div class="flex items-center gap-1">
                            <i class="bi bi-clock"></i>
                            <span><?= $post->reading_time ?> min de lectura</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <i class="bi bi-eye"></i>
                            <span><?= number_format($post->views_count) ?> vistas</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <i class="bi bi-heart"></i>
                            <span><?= number_format($post->likes_count) ?> likes</span>
                        </div>
                    </div>

                    <!-- Título -->
                    <h1 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-6 leading-tight">
                        <?= e($post->title) ?>
                    </h1>

                    <!-- Extracto -->
                    <?php if ($post->excerpt): ?>
                        <div class="text-xl text-gray-600 mb-8 leading-relaxed border-l-4 border-blue-500 pl-6">
                            <?= e($post->excerpt) ?>
                        </div>
                    <?php endif; ?>

                    <!-- Categorías y Tags -->
                    <div class="flex flex-wrap gap-2 mb-8">
                        <?php foreach ($post->categories as $category): ?>
                            <a href="<?= $category->url ?>" 
                               class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium text-white"
                               style="background-color: <?= e($category->color) ?>">
                                <?php if ($category->icon): ?>
                                    <i class="<?= e($category->icon) ?> mr-1"></i>
                                <?php endif; ?>
                                <?= e($category->name) ?>
                            </a>
                        <?php endforeach; ?>
                        
                        <?php foreach ($post->tags as $tag): ?>
                            <a href="<?= $tag->url ?>" 
                               class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 transition-colors">
                                #<?= e($tag->name) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>

                    <!-- Contenido del Post -->
                    <div class="prose prose-lg max-w-none mb-8">
                        <?= $post->content ?>
                    </div>

                    <!-- Acciones del Post -->
                    <div class="flex items-center justify-between py-6 border-t border-gray-200">
                        <!-- Reacciones -->
                        <div class="flex items-center gap-4">
                            <button class="flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors"
                                    onclick="toggleLike(<?= $post->id ?>)">
                                <i class="bi bi-heart"></i>
                                <span><?= number_format($post->likes_count) ?></span>
                            </button>
                            
                            <button class="flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors"
                                    onclick="toggleBookmark(<?= $post->id ?>)">
                                <i class="bi bi-bookmark"></i>
                                <span>Guardar</span>
                            </button>
                        </div>

                        <!-- Compartir -->
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-gray-500 mr-2">Compartir:</span>
                            <button class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                    onclick="sharePost('<?= $post->url ?>', '<?= e($post->title) ?>')">
                                <i class="bi bi-share"></i>
                            </button>
                            <button class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                    onclick="shareTwitter('<?= $post->url ?>', '<?= e($post->title) ?>')">
                                <i class="bi bi-twitter"></i>
                            </button>
                            <button class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                    onclick="shareFacebook('<?= $post->url ?>', '<?= e($post->title) ?>')">
                                <i class="bi bi-facebook"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Autor -->
                    <div class="bg-gray-50 rounded-lg p-6 mb-8">
                        <div class="flex items-start gap-4">
                            <img src="<?= e($post->user->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($post->user->nombre . ' ' . $post->user->apellido) . '&background=3b82f6&color=fff') ?>"
                                 alt="<?= e($post->user->nombre . ' ' . $post->user->apellido) ?>"
                                 class="w-16 h-16 rounded-full">
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                    <?= e($post->user->nombre . ' ' . $post->user->apellido) ?>
                                </h3>
                                <?php if ($post->user->bio): ?>
                                    <p class="text-gray-600 mb-3"><?= e($post->user->bio) ?></p>
                                <?php endif; ?>
                                <div class="flex items-center gap-4 text-sm text-gray-500">
                                    <span><?= $post->user->posts()->where('status', 'published')->count() ?> posts</span>
                                    <span>•</span>
                                    <span>Miembro desde <?= $post->user->created_at->format('M Y') ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </article>

            <!-- Posts Relacionados -->
            <?php if ($relatedPosts->isNotEmpty()): ?>
                <div class="mt-12" data-aos="fade-up">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Posts Relacionados</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <?php foreach ($relatedPosts as $relatedPost): ?>
                            <article class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                                <?php if ($relatedPost->featured_image): ?>
                                    <img src="<?= e($relatedPost->featured_image) ?>" 
                                         alt="<?= e($relatedPost->title) ?>"
                                         class="w-full h-32 object-cover">
                                <?php endif; ?>
                                <div class="p-4">
                                    <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2 hover:text-blue-600 transition-colors">
                                        <a href="<?= $relatedPost->url ?>"><?= e($relatedPost->title) ?></a>
                                    </h3>
                                    <div class="flex items-center gap-2 text-xs text-gray-500">
                                        <span><?= $relatedPost->published_at->format('d M Y') ?></span>
                                        <span>•</span>
                                        <span><?= $relatedPost->reading_time ?> min</span>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Comentarios -->
            <?php if ($blogConfig['comments_enabled']): ?>
                <div class="mt-12" data-aos="fade-up">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">
                        Comentarios (<?= $post->comments_count ?>)
                    </h2>

                    <!-- Formulario de Comentario -->
                    <div class="bg-gray-50 rounded-lg p-6 mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Deja un comentario</h3>
                        <form id="commentForm" class="space-y-4">
                            <input type="hidden" name="post_id" value="<?= $post->id ?>">
                            
                            <?php if (!auth_user()): ?>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre *</label>
                                        <input type="text" name="author_name" required
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                                        <input type="email" name="author_email" required
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Comentario *</label>
                                <textarea name="content" rows="4" required
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                          placeholder="Escribe tu comentario aquí..."></textarea>
                            </div>

                            <button type="submit" 
                                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                Enviar Comentario
                            </button>
                        </form>
                    </div>

                    <!-- Lista de Comentarios -->
                    <div id="commentsList" class="space-y-6">
                        <?php foreach ($post->approvedComments as $comment): ?>
                            <div class="bg-white rounded-lg border border-gray-200 p-6">
                                <div class="flex items-start gap-4">
                                    <img src="<?= $comment->avatar_url ?>" 
                                         alt="<?= $comment->author_display_name ?>"
                                         class="w-10 h-10 rounded-full">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-2">
                                            <h4 class="font-semibold text-gray-900"><?= $comment->author_display_name ?></h4>
                                            <span class="text-sm text-gray-500"><?= $comment->time_ago ?></span>
                                        </div>
                                        <p class="text-gray-700 leading-relaxed"><?= nl2br(e($comment->content)) ?></p>
                                        
                                        <div class="flex items-center gap-4 mt-3">
                                            <button class="text-sm text-gray-500 hover:text-blue-600 transition-colors"
                                                    onclick="replyToComment(<?= $comment->id ?>)">
                                                <i class="bi bi-reply mr-1"></i>
                                                Responder
                                            </button>
                                            <button class="text-sm text-gray-500 hover:text-red-600 transition-colors"
                                                    onclick="reportComment(<?= $comment->id ?>)">
                                                <i class="bi bi-flag mr-1"></i>
                                                Reportar
                                            </button>
                                        </div>

                                        <!-- Respuestas -->
                                        <?php if ($comment->replies->isNotEmpty()): ?>
                                            <div class="mt-4 ml-6 space-y-4">
                                                <?php foreach ($comment->replies as $reply): ?>
                                                    <div class="bg-gray-50 rounded-lg p-4">
                                                        <div class="flex items-start gap-3">
                                                            <img src="<?= $reply->avatar_url ?>" 
                                                                 alt="<?= $reply->author_display_name ?>"
                                                                 class="w-8 h-8 rounded-full">
                                                            <div class="flex-1">
                                                                <div class="flex items-center gap-2 mb-1">
                                                                    <h5 class="font-medium text-gray-900"><?= $reply->author_display_name ?></h5>
                                                                    <span class="text-xs text-gray-500"><?= $reply->time_ago ?></span>
                                                                </div>
                                                                <p class="text-gray-700 text-sm"><?= nl2br(e($reply->content)) ?></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <div class="space-y-8">
                
                <!-- Categorías -->
                <?php if ($categories->isNotEmpty()): ?>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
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
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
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

                <!-- Posts Recientes -->
                <?php if ($recentPosts->isNotEmpty()): ?>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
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
                                            <span><?= $recentPost->published_at->diffForHumans() ?></span>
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

<script>
// Funciones JavaScript para interactividad
function toggleLike(postId) {
    // Implementar toggle de like
    console.log('Toggle like for post:', postId);
}

function toggleBookmark(postId) {
    // Implementar toggle de bookmark
    console.log('Toggle bookmark for post:', postId);
}

function sharePost(url, title) {
    if (navigator.share) {
        navigator.share({
            title: title,
            url: url
        });
    } else {
        navigator.clipboard.writeText(url);
        alert('Enlace copiado al portapapeles');
    }
}

function shareTwitter(url, title) {
    window.open(`https://twitter.com/intent/tweet?text=${encodeURIComponent(title)}&url=${encodeURIComponent(url)}`, '_blank');
}

function shareFacebook(url, title) {
    window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`, '_blank');
}

function replyToComment(commentId) {
    // Implementar respuesta a comentario
    console.log('Reply to comment:', commentId);
}

function reportComment(commentId) {
    // Implementar reporte de comentario
    console.log('Report comment:', commentId);
}

// Manejar envío de comentarios
document.getElementById('commentForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('/admin/blog/comments', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Comentario enviado exitosamente');
            this.reset();
            // Recargar comentarios
            location.reload();
        } else {
            alert('Error: ' + (data.error || 'Error desconocido'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error enviando el comentario');
    });
});
</script>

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

.prose {
    color: #374151;
    max-width: 65ch;
}

.prose h1, .prose h2, .prose h3, .prose h4, .prose h5, .prose h6 {
    color: #111827;
    font-weight: 600;
}

.prose h1 { font-size: 2.25rem; margin-bottom: 1rem; }
.prose h2 { font-size: 1.875rem; margin-bottom: 0.875rem; }
.prose h3 { font-size: 1.5rem; margin-bottom: 0.75rem; }

.prose p {
    margin-bottom: 1.25rem;
    line-height: 1.7;
}

.prose ul, .prose ol {
    margin-bottom: 1.25rem;
    padding-left: 1.5rem;
}

.prose li {
    margin-bottom: 0.5rem;
}

.prose blockquote {
    border-left: 4px solid #3B82F6;
    padding-left: 1rem;
    margin: 1.5rem 0;
    font-style: italic;
    color: #6B7280;
}

.prose code {
    background-color: #F3F4F6;
    padding: 0.125rem 0.25rem;
    border-radius: 0.25rem;
    font-size: 0.875em;
}

.prose pre {
    background-color: #1F2937;
    color: #F9FAFB;
    padding: 1rem;
    border-radius: 0.5rem;
    overflow-x: auto;
    margin: 1.5rem 0;
}

.prose pre code {
    background-color: transparent;
    padding: 0;
    color: inherit;
}

.prose img {
    border-radius: 0.5rem;
    margin: 1.5rem 0;
}
</style>
