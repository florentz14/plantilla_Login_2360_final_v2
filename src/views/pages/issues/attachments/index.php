<?php
/**
 * Vista de Lista de Adjuntos
 * Muestra todos los adjuntos con filtros y búsqueda
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Gestión de Adjuntos',
    'active' => 'issues'
]); ?>

<?php $this->start('styles'); ?>
<style>
/* Estilos para lista de adjuntos */
.attachments-header {
    background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
    color: white;
    border-radius: 12px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.attachments-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.attachments-subtitle {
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
    border-color: #06b6d4;
    box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1);
}

.filter-select {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 0.5rem center;
    background-repeat: no-repeat;
    background-size: 1.5em 1.5em;
    padding-right: 2.5rem;
}

.attachments-container {
    background: white;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    border: 1px solid #e5e7eb;
    overflow: hidden;
}

.attachment-item {
    padding: 1.5rem;
    border-bottom: 1px solid #f1f5f9;
    transition: background-color 0.2s ease;
}

.attachment-item:hover {
    background: #f8fafc;
}

.attachment-item:last-child {
    border-bottom: none;
}

.attachment-header {
    display: flex;
    align-items: center;
    justify-content: between;
    margin-bottom: 1rem;
}

.attachment-info {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex: 1;
}

.file-icon {
    width: 48px;
    height: 48px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.file-icon.pdf {
    background: linear-gradient(135deg, #dc2626, #b91c1c);
}

.file-icon.image {
    background: linear-gradient(135deg, #10b981, #059669);
}

.file-icon.document {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
}

.file-icon.video {
    background: linear-gradient(135deg, #8b5cf6, #7c3aed);
}

.file-icon.audio {
    background: linear-gradient(135deg, #f59e0b, #d97706);
}

.file-icon.archive {
    background: linear-gradient(135deg, #6b7280, #4b5563);
}

.file-icon.default {
    background: linear-gradient(135deg, #06b6d4, #0891b2);
}

.file-details {
    flex: 1;
}

.file-name {
    font-weight: 600;
    color: #1e293b;
    font-size: 1rem;
    margin-bottom: 0.25rem;
}

.file-meta {
    display: flex;
    align-items: center;
    gap: 1rem;
    font-size: 0.875rem;
    color: #64748b;
}

.file-size {
    font-weight: 500;
}

.file-type {
    text-transform: uppercase;
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
    background: #f1f5f9;
    border-radius: 4px;
}

.attachment-actions {
    display: flex;
    gap: 0.5rem;
    align-items: center;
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
    background-color: #06b6d4;
    color: white;
}

.btn-primary:hover {
    background-color: #0891b2;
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
    background: #06b6d4;
    color: white;
    border-color: #06b6d4;
}

.upload-info {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.75rem;
    color: #64748b;
    margin-top: 0.5rem;
}

.uploader-avatar {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 0.625rem;
}

@media (max-width: 768px) {
    .attachments-title {
        font-size: 2rem;
    }
    
    .filters-grid {
        grid-template-columns: 1fr;
    }
    
    .attachment-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .attachment-actions {
        margin-left: 0;
        margin-top: 0.5rem;
    }
    
    .file-meta {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
}
</style>
<?php $this->stop(); ?>

<?php $this->start('main_content'); ?>
<div class="p-6">
    <!-- Header -->
    <div class="attachments-header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="attachments-title">Gestión de Adjuntos</h1>
                <p class="attachments-subtitle">Administra todos los adjuntos del sistema</p>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?= $attachments->where('file_type', 'image')->count() ?></div>
            <div class="stat-label">Imágenes</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $attachments->where('file_type', 'document')->count() ?></div>
            <div class="stat-label">Documentos</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $attachments->where('file_type', 'video')->count() ?></div>
            <div class="stat-label">Videos</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $attachments->count() ?></div>
            <div class="stat-label">Total</div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="filters-section">
        <div class="filters-title">
            <i class="bi bi-funnel"></i>
            Filtros y Búsqueda
        </div>
        <form method="GET" action="<?= url('/issues/attachments') ?>">
            <div class="filters-grid">
                <div class="filter-group">
                    <label for="search" class="filter-label">Búsqueda</label>
                    <input type="text" 
                           id="search" 
                           name="search" 
                           value="<?= e($_GET['search'] ?? '') ?>"
                           class="filter-input" 
                           placeholder="Buscar por nombre...">
                </div>
                <div class="filter-group">
                    <label for="file_type" class="filter-label">Tipo de Archivo</label>
                    <select id="file_type" name="file_type" class="filter-input filter-select">
                        <option value="">Todos los tipos</option>
                        <option value="image" <?= ($_GET['file_type'] ?? '') === 'image' ? 'selected' : '' ?>>Imagen</option>
                        <option value="document" <?= ($_GET['file_type'] ?? '') === 'document' ? 'selected' : '' ?>>Documento</option>
                        <option value="video" <?= ($_GET['file_type'] ?? '') === 'video' ? 'selected' : '' ?>>Video</option>
                        <option value="audio" <?= ($_GET['file_type'] ?? '') === 'audio' ? 'selected' : '' ?>>Audio</option>
                        <option value="archive" <?= ($_GET['file_type'] ?? '') === 'archive' ? 'selected' : '' ?>>Archivo</option>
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
                <a href="<?= url('/issues/attachments') ?>" class="btn btn-outline">
                    <i class="bi bi-x-circle mr-2"></i>
                    Limpiar Filtros
                </a>
            </div>
        </form>
    </div>

    <!-- Lista de Adjuntos -->
    <div class="attachments-container">
        <?php if ($attachments->count() > 0): ?>
            <?php foreach ($attachments as $attachment): ?>
                <div class="attachment-item">
                    <div class="attachment-header">
                        <div class="attachment-info">
                            <div class="file-icon <?= $attachment->file_type ?>">
                                <?php
                                $icon = 'bi-file-earmark';
                                switch ($attachment->file_type) {
                                    case 'image':
                                        $icon = 'bi-image';
                                        break;
                                    case 'video':
                                        $icon = 'bi-play-circle';
                                        break;
                                    case 'audio':
                                        $icon = 'bi-music-note';
                                        break;
                                    case 'document':
                                        $icon = 'bi-file-text';
                                        break;
                                    case 'pdf':
                                        $icon = 'bi-file-pdf';
                                        break;
                                    case 'archive':
                                        $icon = 'bi-file-zip';
                                        break;
                                }
                                ?>
                                <i class="bi <?= $icon ?>"></i>
                            </div>
                            <div class="file-details">
                                <div class="file-name"><?= e($attachment->original_name) ?></div>
                                <div class="file-meta">
                                    <span class="file-size"><?= $attachment->file_size ?> KB</span>
                                    <span class="file-type"><?= strtoupper($attachment->file_extension) ?></span>
                                    <span>Subido: <?= date('d/m/Y H:i', strtotime($attachment->created_at)) ?></span>
                                </div>
                                <div class="upload-info">
                                    <div class="uploader-avatar">
                                        <?= strtoupper(substr($attachment->user->nombre ?? 'U', 0, 1)) ?>
                                    </div>
                                    <span>Por: <?= e($attachment->user->nombre ?? 'Usuario desconocido') ?></span>
                                    <span>En: <?= e($attachment->attachable_type) ?> #<?= $attachment->attachable_id ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="attachment-actions">
                            <a href="<?= url('/issues/attachments/' . $attachment->id . '/download') ?>" class="btn btn-primary btn-sm">
                                <i class="bi bi-download mr-1"></i>
                                Descargar
                            </a>
                            <a href="<?= url('/issues/attachments/' . $attachment->id . '/view') ?>" class="btn btn-outline btn-sm">
                                <i class="bi bi-eye"></i>
                            </a>
                            <button onclick="deleteAttachment(<?= $attachment->id ?>)" class="btn btn-outline btn-sm">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-paperclip"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No hay adjuntos</h3>
                <p class="text-gray-500 mb-4">No se encontraron adjuntos con los filtros aplicados.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Paginación -->
    <?php if ($attachments->count() > 0): ?>
        <div class="pagination">
            <?php if ($attachments->currentPage() > 1): ?>
                <a href="<?= url('/issues/attachments?page=' . ($attachments->currentPage() - 1)) ?>">
                    <i class="bi bi-chevron-left"></i>
                </a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $attachments->lastPage(); $i++): ?>
                <?php if ($i == $attachments->currentPage()): ?>
                    <span class="current"><?= $i ?></span>
                <?php else: ?>
                    <a href="<?= url('/issues/attachments?page=' . $i) ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($attachments->currentPage() < $attachments->lastPage()): ?>
                <a href="<?= url('/issues/attachments?page=' . ($attachments->currentPage() + 1)) ?>">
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

function deleteAttachment(attachmentId) {
    if (confirm('¿Estás seguro de que quieres eliminar este adjunto? Esta acción no se puede deshacer.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= url('/issues/attachments/') ?>' + attachmentId;
        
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