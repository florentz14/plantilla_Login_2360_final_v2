<?php
/**
 * Vista de Lista de Comentarios
 * Muestra todos los comentarios con filtros y búsqueda
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Gestión de Comentarios',
    'active' => 'issues'
]); ?>

<?php $this->start('styles'); ?>
<style>
/* Estilos para lista de comentarios */
.comments-header {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    color: white;
    border-radius: 12px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.comments-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.comments-subtitle {
    font-size: 1.125rem;
    opacity: 0.9;
    margin-bottom: 1rem;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: white;
    border-radius: 8px;
    padding: 1.5rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    border: 1px solid #e5e7eb;
    text-align: center;
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 0.5rem;
}

.stat-label {
    font-size: 0.875rem;
    color: #64748b;
    font-weight: 500;
}

.filters-section {
    background: white;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    border: 1px solid #e5e7eb;
    padding: 1.5rem;
    margin-bottom: 2rem;
}

.filters-title {
    font-size: 1.125rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.filters-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 1rem;
}

.filter-group {
    display: flex;
    flex-direction: column;
}

.filter-label {
    font-size: 0.875rem;
    font-weight: 500;
    color: #374151;
    margin-bottom: 0.5rem;
}

.filter-input {
    padding: 0.5rem;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 0.875rem;
    transition: all 0.2s ease;
}

.filter-input:focus {
    outline: none;
    border-color: #f59e0b;
    box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
}

.filter-select {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 0.5rem center;
    background-repeat: no-repeat;
    background-size: 1.5em 1.5em;
    padding-right: 2.5rem;
}

.comments-container {
    background: white;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    border: 1px solid #e5e7eb;
    overflow: hidden;
}

.comment-item {
    padding: 1.5rem;
    border-bottom: 1px solid #f1f5f9;
    transition: background-color 0.2s ease;
}

.comment-item:hover {
    background: #f8fafc;
}

.comment-item:last-child {
    border-bottom: none;
}

.comment-header {
    display: flex;
    align-items: center;
    justify-content: between;
    margin-bottom: 1rem;
}

.comment-author {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.author-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 0.875rem;
}

.author-info {
    display: flex;
    flex-direction: column;
}

.author-name {
    font-weight: 600;
    color: #1e293b;
    font-size: 0.875rem;
}

.comment-date {
    font-size: 0.75rem;
    color: #64748b;
}

.comment-content {
    color: #374151;
    line-height: 1.6;
    margin-bottom: 1rem;
    white-space: pre-wrap;
}

.comment-meta {
    display: flex;
    align-items: center;
    gap: 1rem;
    font-size: 0.75rem;
    color: #64748b;
}

.comment-actions {
    display: flex;
    gap: 0.5rem;
    margin-left: auto;
}

.btn {
    display: inline-flex;
    align-items: center;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
    border: none;
    cursor: pointer;
    font-size: 0.875rem;
}

.btn-primary {
    background-color: #f59e0b;
    color: white;
}

.btn-primary:hover {
    background-color: #d97706;
}

.btn-outline {
    background-color: transparent;
    border: 1px solid #d1d5db;
    color: #374151;
}

.btn-outline:hover {
    background-color: #f9fafb;
}

.btn-sm {
    padding: 0.25rem 0.75rem;
    font-size: 0.75rem;
}

.empty-state {
    text-align: center;
    padding: 3rem;
    color: #6b7280;
}

.empty-state i {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 0.5rem;
    margin-top: 2rem;
}

.pagination a,
.pagination span {
    padding: 0.5rem 0.75rem;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    text-decoration: none;
    color: #374151;
    transition: all 0.2s ease;
}

.pagination a:hover {
    background: #f3f4f6;
}

.pagination .current {
    background: #f59e0b;
    color: white;
    border-color: #f59e0b;
}

.comment-type {
    display: inline-flex;
    align-items: center;
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.type-comment {
    background-color: #dbeafe;
    color: #1e40af;
}

.type-note {
    background-color: #fef3c7;
    color: #92400e;
}

.type-system {
    background-color: #f3f4f6;
    color: #374151;
}

@media (max-width: 768px) {
    .comments-title {
        font-size: 2rem;
    }
    
    .filters-grid {
        grid-template-columns: 1fr;
    }
    
    .comment-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .comment-actions {
        margin-left: 0;
        margin-top: 0.5rem;
    }
}
</style>
<?php $this->stop(); ?>

<?php $this->start('main_content'); ?>
<div class="p-6">
    <!-- Header -->
    <div class="comments-header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="comments-title">Gestión de Comentarios</h1>
                <p class="comments-subtitle">Administra todos los comentarios del sistema</p>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?= $comments->where('type', 'comment')->count() ?></div>
            <div class="stat-label">Comentarios</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $comments->where('type', 'note')->count() ?></div>
            <div class="stat-label">Notas</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $comments->where('type', 'system')->count() ?></div>
            <div class="stat-label">Sistema</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $comments->count() ?></div>
            <div class="stat-label">Total</div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="filters-section">
        <div class="filters-title">
            <i class="bi bi-funnel"></i>
            Filtros y Búsqueda
        </div>
        <form method="GET" action="<?= url('/issues/comments') ?>">
            <div class="filters-grid">
                <div class="filter-group">
                    <label for="search" class="filter-label">Búsqueda</label>
                    <input type="text" 
                           id="search" 
                           name="search" 
                           value="<?= e($_GET['search'] ?? '') ?>"
                           class="filter-input" 
                           placeholder="Buscar en comentarios...">
                </div>
                <div class="filter-group">
                    <label for="type" class="filter-label">Tipo</label>
                    <select id="type" name="type" class="filter-input filter-select">
                        <option value="">Todos los tipos</option>
                        <option value="comment" <?= ($_GET['type'] ?? '') === 'comment' ? 'selected' : '' ?>>Comentario</option>
                        <option value="note" <?= ($_GET['type'] ?? '') === 'note' ? 'selected' : '' ?>>Nota</option>
                        <option value="system" <?= ($_GET['type'] ?? '') === 'system' ? 'selected' : '' ?>>Sistema</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="user_id" class="filter-label">Usuario</label>
                    <select id="user_id" name="user_id" class="filter-input filter-select">
                        <option value="">Todos los usuarios</option>
                        <?php foreach ($users as $user): ?>
                            <option value="<?= $user->id ?>" <?= ($_GET['user_id'] ?? '') == $user->id ? 'selected' : '' ?>>
                                <?= e($user->nombre) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="date_from" class="filter-label">Desde</label>
                    <input type="date" 
                           id="date_from" 
                           name="date_from" 
                           value="<?= e($_GET['date_from'] ?? '') ?>"
                           class="filter-input">
                </div>
                <div class="filter-group">
                    <label for="date_to" class="filter-label">Hasta</label>
                    <input type="date" 
                           id="date_to" 
                           name="date_to" 
                           value="<?= e($_GET['date_to'] ?? '') ?>"
                           class="filter-input">
                </div>
            </div>
            <div class="flex justify-between items-center">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search mr-2"></i>
                    Aplicar Filtros
                </button>
                <a href="<?= url('/issues/comments') ?>" class="btn btn-outline">
                    <i class="bi bi-x-circle mr-2"></i>
                    Limpiar Filtros
                </a>
            </div>
        </form>
    </div>

    <!-- Lista de Comentarios -->
    <div class="comments-container">
        <?php if ($comments->count() > 0): ?>
            <?php foreach ($comments as $comment): ?>
                <div class="comment-item">
                    <div class="comment-header">
                        <div class="comment-author">
                            <div class="author-avatar">
                                <?= strtoupper(substr($comment->user->nombre ?? 'U', 0, 1)) ?>
                            </div>
                            <div class="author-info">
                                <div class="author-name"><?= e($comment->user->nombre ?? 'Usuario desconocido') ?></div>
                                <div class="comment-date"><?= date('d/m/Y H:i', strtotime($comment->created_at)) ?></div>
                            </div>
                        </div>
                        <div class="comment-meta">
                            <span class="comment-type type-<?= $comment->type ?>">
                                <?= ucfirst($comment->type) ?>
                            </span>
                            <span>En: <?= e($comment->commentable_type) ?> #<?= $comment->commentable_id ?></span>
                        </div>
                        <div class="comment-actions">
                            <a href="<?= url('/issues/comments/' . $comment->id . '/edit') ?>" class="btn btn-outline btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button onclick="deleteComment(<?= $comment->id ?>)" class="btn btn-outline btn-sm">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                    <div class="comment-content">
                        <?= e($comment->content) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-chat-dots"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No hay comentarios</h3>
                <p class="text-gray-500 mb-4">No se encontraron comentarios con los filtros aplicados.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Paginación -->
    <?php if ($comments->count() > 0): ?>
        <div class="pagination">
            <?php if ($comments->currentPage() > 1): ?>
                <a href="<?= url('/issues/comments?page=' . ($comments->currentPage() - 1)) ?>">
                    <i class="bi bi-chevron-left"></i>
                </a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $comments->lastPage(); $i++): ?>
                <?php if ($i == $comments->currentPage()): ?>
                    <span class="current"><?= $i ?></span>
                <?php else: ?>
                    <a href="<?= url('/issues/comments?page=' . $i) ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($comments->currentPage() < $comments->lastPage()): ?>
                <a href="<?= url('/issues/comments?page=' . ($comments->currentPage() + 1)) ?>">
                    <i class="bi bi-chevron-right"></i>
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-aplicar filtros cuando cambien los selects
    const filterSelects = document.querySelectorAll('.filter-select');
    filterSelects.forEach(select => {
        select.addEventListener('change', function() {
            this.form.submit();
        });
    });
    
    // Auto-submit del formulario de búsqueda con debounce
    const searchInput = document.getElementById('search');
    let searchTimeout;
    
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            this.form.submit();
        }, 500);
    });
});

function deleteComment(commentId) {
    if (confirm('¿Estás seguro de que quieres eliminar este comentario? Esta acción no se puede deshacer.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= url('/issues/comments/') ?>' + commentId;
        
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        form.appendChild(methodField);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
<?php $this->stop(); ?>