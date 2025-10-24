<?php
$title = 'Ver Comentario';
$active = 'contents';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>

<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8" data-aos="fade-up">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Comentario #<?= $comment->id ?></h1>
                <div class="flex items-center space-x-4 mt-2 text-sm text-gray-600">
                    <span class="flex items-center">
                        <i class="bi bi-person mr-1"></i>
                        <?= e($comment->author_name) ?>
                    </span>
                    <span class="flex items-center">
                        <i class="bi bi-envelope mr-1"></i>
                        <?= e($comment->author_email) ?>
                    </span>
                    <span class="flex items-center">
                        <i class="bi bi-calendar mr-1"></i>
                        <?= date('d/m/Y H:i', strtotime($comment->created_at)) ?>
                    </span>
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="<?= url('/contents/comments/' . $comment->id . '/edit') ?>" 
                   class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="bi bi-pencil mr-2"></i>
                    Editar
                </a>
                <a href="<?= url('/contents/comments') ?>" 
                   class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Volver
                </a>
            </div>
        </div>
        <!-- Breadcrumb Manual -->
        <div class="flex items-center text-sm text-gray-500 mt-4">
            <?= breadcrumb_manual([
                ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                ['text' => 'Contenidos', 'url' => '/contents'],
                ['text' => 'Comentarios', 'url' => '/contents/comments'],
                ['text' => 'Ver', 'url' => null]
            ]) ?>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Contenido Principal -->
        <div class="lg:col-span-2 space-y-8">
            
            <!-- Estado y Metadatos -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="100">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Estado del Comentario</h3>
                    <span class="px-3 py-1 rounded-full text-sm font-medium <?= $comment->status === 'approved' ? 'bg-green-100 text-green-800' : ($comment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') ?>">
                        <?= $comment->status === 'approved' ? 'Aprobado' : ($comment->status === 'pending' ? 'Pendiente' : 'Rechazado') ?>
                    </span>
                </div>
                
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="font-medium text-gray-700">ID:</span>
                        <span class="text-gray-600 ml-2">#<?= $comment->id ?></span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">IP:</span>
                        <span class="text-gray-600 ml-2"><?= e($comment->ip_address) ?></span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Creado:</span>
                        <span class="text-gray-600 ml-2"><?= date('d/m/Y H:i', strtotime($comment->created_at)) ?></span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Actualizado:</span>
                        <span class="text-gray-600 ml-2"><?= date('d/m/Y H:i', strtotime($comment->updated_at)) ?></span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">User Agent:</span>
                        <span class="text-gray-600 ml-2 text-xs"><?= e(substr($comment->user_agent, 0, 50)) ?>...</span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Spam Score:</span>
                        <span class="text-gray-600 ml-2"><?= $comment->spam_score ?: 'N/A' ?></span>
                    </div>
                </div>
            </div>

            <!-- Post Relacionado -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="200">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Post Relacionado</h3>
                <div class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                    <div class="flex-1">
                        <a href="<?= url('/contents/posts/' . $comment->post->id) ?>" 
                           class="text-blue-600 hover:text-blue-800 font-medium">
                            <?= e($comment->post->title) ?>
                        </a>
                        <div class="flex items-center space-x-4 text-xs text-gray-500 mt-1">
                            <span class="flex items-center">
                                <i class="bi bi-person mr-1"></i>
                                <?= e($comment->post->author->name) ?>
                            </span>
                            <span class="flex items-center">
                                <i class="bi bi-calendar mr-1"></i>
                                <?= date('d/m/Y', strtotime($comment->post->created_at)) ?>
                            </span>
                            <span class="px-2 py-1 rounded-full text-xs <?= $comment->post->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' ?>">
                                <?= $comment->post->status === 'published' ? 'Publicado' : 'Borrador' ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contenido del Comentario -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="300">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Contenido del Comentario</h3>
                <div class="prose max-w-none">
                    <?= nl2br(e($comment->content)) ?>
                </div>
            </div>

            <!-- Comentario Padre -->
            <?php if ($comment->parent): ?>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="400">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Comentario Padre</h3>
                <div class="border-l-4 border-blue-500 pl-4">
                    <div class="flex items-center space-x-2 text-sm text-gray-600 mb-2">
                        <span class="font-medium"><?= e($comment->parent->author_name) ?></span>
                        <span>•</span>
                        <span><?= date('d/m/Y H:i', strtotime($comment->parent->created_at)) ?></span>
                    </div>
                    <p class="text-gray-700"><?= e(substr($comment->parent->content, 0, 200)) ?><?= strlen($comment->parent->content) > 200 ? '...' : '' ?></p>
                    <a href="<?= url('/contents/comments/' . $comment->parent->id) ?>" 
                       class="text-blue-600 hover:text-blue-800 text-sm mt-2 inline-block">
                        Ver comentario completo →
                    </a>
                </div>
            </div>
            <?php endif; ?>

            <!-- Respuestas -->
            <?php if ($comment->replies->count() > 0): ?>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="500">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Respuestas (<?= $comment->replies->count() ?>)</h3>
                <div class="space-y-4">
                    <?php foreach ($comment->replies as $reply): ?>
                    <div class="border-l-4 border-gray-300 pl-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2 text-sm text-gray-600">
                                <span class="font-medium"><?= e($reply->author_name) ?></span>
                                <span>•</span>
                                <span><?= date('d/m/Y H:i', strtotime($reply->created_at)) ?></span>
                                <span class="px-2 py-1 rounded-full text-xs <?= $reply->status === 'approved' ? 'bg-green-100 text-green-800' : ($reply->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') ?>">
                                    <?= $reply->status === 'approved' ? 'Aprobado' : ($reply->status === 'pending' ? 'Pendiente' : 'Rechazado') ?>
                                </span>
                            </div>
                            <a href="<?= url('/contents/comments/' . $reply->id) ?>" 
                               class="text-blue-600 hover:text-blue-800 text-sm">
                                Ver →
                            </a>
                        </div>
                        <p class="text-gray-700 mt-1"><?= e(substr($reply->content, 0, 150)) ?><?= strlen($reply->content) > 150 ? '...' : '' ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            
            <!-- Acciones Rápidas -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="100">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Acciones Rápidas</h3>
                <div class="space-y-3">
                    <a href="<?= url('/contents/comments/' . $comment->id . '/edit') ?>" 
                       class="w-full flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="bi bi-pencil mr-2"></i>
                        Editar Comentario
                    </a>
                    
                    <?php if ($comment->status === 'pending'): ?>
                    <form action="<?= url('/contents/comments/' . $comment->id . '/approve') ?>" method="POST" class="w-full">
                        <button type="submit" 
                                class="w-full flex items-center justify-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                            <i class="bi bi-check mr-2"></i>
                            Aprobar
                        </button>
                    </form>
                    <?php endif; ?>
                    
                    <?php if ($comment->status === 'approved'): ?>
                    <form action="<?= url('/contents/comments/' . $comment->id . '/reject') ?>" method="POST" class="w-full">
                        <button type="submit" 
                                class="w-full flex items-center justify-center px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors">
                            <i class="bi bi-x mr-2"></i>
                            Rechazar
                        </button>
                    </form>
                    <?php endif; ?>
                    
                    <form action="<?= url('/contents/comments/' . $comment->id . '/spam') ?>" method="POST" class="w-full">
                        <button type="submit" 
                                class="w-full flex items-center justify-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                            <i class="bi bi-exclamation-triangle mr-2"></i>
                            Marcar como Spam
                        </button>
                    </form>
                    
                    <button onclick="openReplyModal()" 
                            class="w-full flex items-center justify-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                        <i class="bi bi-reply mr-2"></i>
                        Responder
                    </button>
                </div>
            </div>

            <!-- Información del Autor -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="200">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Información del Autor</h3>
                <div class="space-y-3">
                    <div>
                        <span class="text-sm font-medium text-gray-700">Nombre:</span>
                        <p class="text-gray-600"><?= e($comment->author_name) ?></p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-700">Email:</span>
                        <p class="text-gray-600"><?= e($comment->author_email) ?></p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-700">Sitio Web:</span>
                        <p class="text-gray-600">
                            <?php if ($comment->author_url): ?>
                                <a href="<?= e($comment->author_url) ?>" target="_blank" class="text-blue-600 hover:text-blue-800">
                                    <?= e($comment->author_url) ?>
                                </a>
                            <?php else: ?>
                                No especificado
                            <?php endif; ?>
                        </p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-700">IP:</span>
                        <p class="text-gray-600 font-mono text-xs"><?= e($comment->ip_address) ?></p>
                    </div>
                </div>
            </div>

            <!-- Estadísticas -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="300">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Estadísticas</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Respuestas:</span>
                        <span class="font-medium"><?= number_format($comment->replies->count()) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Likes:</span>
                        <span class="font-medium"><?= number_format($comment->likes_count) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Dislikes:</span>
                        <span class="font-medium"><?= number_format($comment->dislikes_count) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Palabras:</span>
                        <span class="font-medium"><?= number_format(str_word_count($comment->content)) ?></span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Modal para responder comentario -->
<div id="replyModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full">
            <div class="p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Responder Comentario</h3>
                
                <form action="<?= url('/contents/comments/' . $comment->id . '/reply') ?>" method="POST">
                    <div class="mb-4">
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                            Respuesta
                        </label>
                        <textarea id="content" 
                                  name="content" 
                                  rows="6"
                                  required
                                  placeholder="Escribe tu respuesta aquí..."
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                    </div>
                    
                    <div class="flex space-x-3">
                        <button type="submit" 
                                class="flex-1 px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                            <i class="bi bi-reply mr-2"></i>
                            Enviar Respuesta
                        </button>
                        <button type="button" 
                                onclick="closeReplyModal()"
                                class="flex-1 px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts') ?>
<script>
function openReplyModal() {
    document.getElementById('replyModal').classList.remove('hidden');
}

function closeReplyModal() {
    document.getElementById('replyModal').classList.add('hidden');
}

// Cerrar modal al hacer clic fuera
document.getElementById('replyModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeReplyModal();
    }
});
</script>
<?php $this->stop() ?>
