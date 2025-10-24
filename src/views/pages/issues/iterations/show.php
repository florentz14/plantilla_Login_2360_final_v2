<?php
/**
 * Vista de Detalle de Iteración
 * Muestra la información completa de una iteración
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Detalle de la Iteración',
    'active' => 'issues'
]); ?>

<?php $this->start('styles'); ?>
<style>
/* Estilos para vista de detalle de iteración */
.iteration-header {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    border-radius: 12px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.iteration-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.iteration-subtitle {
    font-size: 1.125rem;
    opacity: 0.9;
    margin-bottom: 1rem;
}

.iteration-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 1.5rem;
    margin-top: 1.5rem;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
    opacity: 0.9;
}

.meta-item i {
    font-size: 1rem;
}

.info-card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    border: 1px solid #e5e7eb;
    overflow: hidden;
}

.info-card-header {
    background: #f8fafc;
    padding: 1rem 1.5rem;
    border-bottom: 1px solid #e5e7eb;
    font-weight: 600;
    color: #374151;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.info-card-body {
    padding: 1.5rem;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid #f1f5f9;
}

.info-item:last-child {
    border-bottom: none;
}

.info-label {
    font-weight: 500;
    color: #64748b;
    font-size: 0.875rem;
}

.info-value {
    color: #1e293b;
    font-weight: 500;
    text-align: right;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.status-planning {
    background-color: #fef3c7;
    color: #92400e;
}

.status-active {
    background-color: #dbeafe;
    color: #1e40af;
}

.status-completed {
    background-color: #d1fae5;
    color: #065f46;
}

.status-cancelled {
    background-color: #f3f4f6;
    color: #374151;
}

.action-buttons {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.btn {
    display: inline-flex;
    align-items: center;
    padding: 0.75rem 1.5rem;
    border-radius: 6px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
    border: none;
    cursor: pointer;
    font-size: 0.875rem;
}

.btn-primary {
    background-color: #10b981;
    color: white;
}

.btn-primary:hover {
    background-color: #059669;
}

.btn-secondary {
    background-color: #6b7280;
    color: white;
}

.btn-secondary:hover {
    background-color: #4b5563;
}

.btn-outline {
    background-color: transparent;
    border: 1px solid #d1d5db;
    color: #374151;
}

.btn-outline:hover {
    background-color: #f9fafb;
}

.btn-danger {
    background-color: #dc2626;
    color: white;
}

.btn-danger:hover {
    background-color: #b91c1c;
}

.description-content {
    white-space: pre-wrap;
    line-height: 1.6;
}

.goals-content {
    white-space: pre-wrap;
    line-height: 1.6;
    background: #f0fdf4;
    padding: 1rem;
    border-radius: 6px;
    border-left: 4px solid #10b981;
}

.progress-bar {
    width: 100%;
    height: 8px;
    background-color: #e5e7eb;
    border-radius: 4px;
    overflow: hidden;
    margin-top: 0.5rem;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #10b981, #059669);
    border-radius: 4px;
    transition: width 0.3s ease;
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

@media (max-width: 768px) {
    .iteration-title {
        font-size: 2rem;
    }
    
    .iteration-meta {
        flex-direction: column;
        gap: 1rem;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
}
</style>
<?php $this->stop(); ?>

<?php $this->start('main_content'); ?>
<div class="p-6">
    <!-- Header de la Iteración -->
    <div class="iteration-header">
        <div class="flex items-start justify-between">
            <div>
                <h1 class="iteration-title"><?= e($iteration->name) ?></h1>
                <p class="iteration-subtitle">#<?= $iteration->id ?></p>
                <?php if (!empty($iteration->description)): ?>
                    <p class="text-green-100 mt-2"><?= e(substr($iteration->description, 0, 100)) ?><?= strlen($iteration->description) > 100 ? '...' : '' ?></p>
                <?php endif; ?>
                <!-- Breadcrumb Manual -->
                <div class="flex items-center text-sm text-green-200 mt-4">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Issues', 'url' => '/issues'],
                        ['text' => 'Iteraciones', 'url' => '/issues/iterations'],
                        ['text' => 'Ver', 'url' => null]
                    ]) ?>
                </div>
            </div>
            <div class="action-buttons">
                <a href="<?= url('/issues/iterations/' . $iteration->id . '/edit') ?>" class="btn btn-outline">
                    <i class="bi bi-pencil mr-2"></i>
                    Editar
                </a>
                <a href="<?= url('/issues/iterations') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Volver
                </a>
            </div>
        </div>
        
        <div class="iteration-meta">
            <div class="meta-item">
                <i class="bi bi-calendar"></i>
                <span>Inicio: <?= date('d/m/Y', strtotime($iteration->start_date)) ?></span>
            </div>
            <div class="meta-item">
                <i class="bi bi-calendar-check"></i>
                <span>Fin: <?= date('d/m/Y', strtotime($iteration->end_date)) ?></span>
            </div>
            <div class="meta-item">
                <i class="bi bi-folder"></i>
                <span>Proyecto: <?= e($iteration->project->name ?? 'Sin proyecto') ?></span>
            </div>
            <div class="meta-item">
                <i class="bi bi-flag"></i>
                <span>Estado: <?= ucfirst($iteration->status) ?></span>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?= $stats['total_tasks'] ?? 0 ?></div>
            <div class="stat-label">Tareas Totales</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $stats['completed_tasks'] ?? 0 ?></div>
            <div class="stat-label">Tareas Completadas</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $stats['remaining_tasks'] ?? 0 ?></div>
            <div class="stat-label">Tareas Pendientes</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $stats['progress_percentage'] ?? 0 ?>%</div>
            <div class="stat-label">Progreso</div>
        </div>
    </div>

    <!-- Progreso -->
    <div class="info-card">
        <div class="info-card-header">
            <i class="bi bi-graph-up"></i>
            Progreso de la Iteración
        </div>
        <div class="info-card-body">
            <div class="flex justify-between items-center mb-2">
                <span class="text-sm font-medium text-gray-700">Progreso general</span>
                <span class="text-sm font-medium text-gray-900"><?= $stats['progress_percentage'] ?? 0 ?>%</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill" style="width: <?= $stats['progress_percentage'] ?? 0 ?>%"></div>
            </div>
        </div>
    </div>

    <!-- Información de la Iteración -->
    <div class="info-grid">
        <!-- Información Básica -->
        <div class="info-card">
            <div class="info-card-header">
                <i class="bi bi-info-circle"></i>
                Información Básica
            </div>
            <div class="info-card-body">
                <div class="info-item">
                    <span class="info-label">ID</span>
                    <span class="info-value">#<?= $iteration->id ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Estado</span>
                    <span class="info-value">
                        <span class="status-badge status-<?= $iteration->status ?>">
                            <?= ucfirst($iteration->status) ?>
                        </span>
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Capacidad</span>
                    <span class="info-value"><?= $iteration->capacity ?? 0 ?> horas</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Duración</span>
                    <span class="info-value"><?= $iteration->duration_days ?? 0 ?> días</span>
                </div>
            </div>
        </div>

        <!-- Proyecto -->
        <div class="info-card">
            <div class="info-card-header">
                <i class="bi bi-folder"></i>
                Proyecto
            </div>
            <div class="info-card-body">
                <div class="info-item">
                    <span class="info-label">Proyecto</span>
                    <span class="info-value"><?= e($iteration->project->name ?? 'Sin proyecto') ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Descripción del Proyecto</span>
                    <span class="info-value"><?= e(substr($iteration->project->description ?? '', 0, 50)) ?><?= strlen($iteration->project->description ?? '') > 50 ? '...' : '' ?></span>
                </div>
            </div>
        </div>

        <!-- Fechas -->
        <div class="info-card">
            <div class="info-card-header">
                <i class="bi bi-calendar-event"></i>
                Fechas
            </div>
            <div class="info-card-body">
                <div class="info-item">
                    <span class="info-label">Fecha de Inicio</span>
                    <span class="info-value"><?= date('d/m/Y', strtotime($iteration->start_date)) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Fecha de Fin</span>
                    <span class="info-value"><?= date('d/m/Y', strtotime($iteration->end_date)) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Creada</span>
                    <span class="info-value"><?= date('d/m/Y H:i', strtotime($iteration->created_at)) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Última Actualización</span>
                    <span class="info-value"><?= date('d/m/Y H:i', strtotime($iteration->updated_at)) ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Descripción -->
    <div class="info-card">
        <div class="info-card-header">
            <i class="bi bi-file-text"></i>
            Descripción
        </div>
        <div class="info-card-body">
            <div class="description-content">
                <?= e($iteration->description ?? 'Sin descripción') ?>
            </div>
        </div>
    </div>

    <!-- Objetivos -->
    <?php if (!empty($iteration->goals)): ?>
    <div class="info-card">
        <div class="info-card-header">
            <i class="bi bi-bullseye"></i>
            Objetivos
        </div>
        <div class="info-card-body">
            <div class="goals-content">
                <?= e($iteration->goals) ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Acciones Adicionales -->
    <div class="flex justify-between items-center mt-8">
        <div class="flex space-x-4">
            <a href="<?= url('/issues/iterations/' . $iteration->id . '/edit') ?>" class="btn btn-primary">
                <i class="bi bi-pencil mr-2"></i>
                Editar Iteración
            </a>
            <a href="<?= url('/issues/iterations') ?>" class="btn btn-outline">
                <i class="bi bi-arrow-left mr-2"></i>
                Volver a Iteraciones
            </a>
        </div>
        <div>
            <button onclick="deleteIteration()" class="btn btn-danger">
                <i class="bi bi-trash mr-2"></i>
                Eliminar Iteración
            </button>
        </div>
    </div>
</div>
<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
function deleteIteration() {
    if (confirm('¿Estás seguro de que quieres eliminar esta iteración? Esta acción no se puede deshacer.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= url('/issues/iterations/' . $iteration->id) ?>';
        
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        form.appendChild(methodField);
        
        document.body.appendChild(form);
        form.submit();
    }
}

// Animación de la barra de progreso
document.addEventListener('DOMContentLoaded', function() {
    const progressBars = document.querySelectorAll('.progress-fill');
    progressBars.forEach(bar => {
        const width = bar.style.width;
        bar.style.width = '0%';
        setTimeout(() => {
            bar.style.width = width;
        }, 500);
    });
});
</script>
<?php $this->stop(); ?>