<?php
/**
 * Vista de Detalle de Tarea
 * Muestra la información completa de una tarea
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Detalle de la Tarea',
    'active' => 'issues'
]); ?>

<?php $this->start('styles'); ?>
<style>
/* Estilos para vista de detalle de tarea */
.task-header {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    color: white;
    border-radius: 12px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.task-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.task-subtitle {
    font-size: 1.125rem;
    opacity: 0.9;
    margin-bottom: 1rem;
}

.task-meta {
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

.status-pending {
    background-color: #fef3c7;
    color: #92400e;
}

.status-in_progress {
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

.priority-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.priority-low {
    background-color: #d1fae5;
    color: #065f46;
}

.priority-medium {
    background-color: #fed7aa;
    color: #9a3412;
}

.priority-high {
    background-color: #fecaca;
    color: #991b1b;
}

.priority-urgent {
    background-color: #fecaca;
    color: #991b1b;
    animation: pulse 2s infinite;
}

.type-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.type-feature {
    background-color: #dbeafe;
    color: #1e40af;
}

.type-bug {
    background-color: #fecaca;
    color: #991b1b;
}

.type-improvement {
    background-color: #e9d5ff;
    color: #7c3aed;
}

.type-documentation {
    background-color: #fef3c7;
    color: #92400e;
}

.type-test {
    background-color: #d1fae5;
    color: #065f46;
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
    background-color: #3b82f6;
    color: white;
}

.btn-primary:hover {
    background-color: #2563eb;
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
    background: linear-gradient(90deg, #3b82f6, #1d4ed8);
    border-radius: 4px;
    transition: width 0.3s ease;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

@media (max-width: 768px) {
    .task-title {
        font-size: 2rem;
    }
    
    .task-meta {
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
    <!-- Header de la Tarea -->
    <div class="task-header">
        <div class="flex items-start justify-between">
            <div>
                <h1 class="task-title"><?= e($task['title'] ?? '') ?></h1>
                <p class="task-subtitle">#<?= $task['id'] ?? '' ?></p>
                <?php if (!empty($task['description'])): ?>
                    <p class="text-blue-100 mt-2"><?= e(substr($task['description'], 0, 100)) ?><?= strlen($task['description']) > 100 ? '...' : '' ?></p>
                <?php endif; ?>
                <!-- Breadcrumb Manual -->
                <div class="flex items-center text-sm text-blue-200 mt-4">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Issues', 'url' => '/issues'],
                        ['text' => 'Tareas', 'url' => '/issues/tasks'],
                        ['text' => 'Ver', 'url' => null]
                    ]) ?>
                </div>
            </div>
            <div class="action-buttons">
                <a href="<?= url('/issues/tasks/' . $task['id'] . '/edit') ?>" class="btn btn-outline">
                    <i class="bi bi-pencil mr-2"></i>
                    Editar
                </a>
                <a href="<?= url('/issues/tasks') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Volver
                </a>
            </div>
        </div>
        
        <div class="task-meta">
            <div class="meta-item">
                <i class="bi bi-calendar"></i>
                <span>Creada: <?= date('d/m/Y H:i', strtotime($task['created_at'] ?? '')) ?></span>
            </div>
            <div class="meta-item">
                <i class="bi bi-person"></i>
                <span>Asignada a: <?= e($task['assigned_to_name'] ?? 'Sin asignar') ?></span>
            </div>
            <div class="meta-item">
                <i class="bi bi-folder"></i>
                <span>Proyecto: <?= e($task['project_name'] ?? 'Sin proyecto') ?></span>
            </div>
            <div class="meta-item">
                <i class="bi bi-flag"></i>
                <span>Estado: <?= ucfirst($task['status'] ?? '') ?></span>
            </div>
        </div>
    </div>

    <!-- Información de la Tarea -->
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
                    <span class="info-value">#<?= $task['id'] ?? '' ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Estado</span>
                    <span class="info-value">
                        <span class="status-badge status-<?= $task['status'] ?? '' ?>">
                            <?= ucfirst($task['status'] ?? '') ?>
                        </span>
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Prioridad</span>
                    <span class="info-value">
                        <span class="priority-badge priority-<?= $task['priority'] ?? '' ?>">
                            <?= ucfirst($task['priority'] ?? '') ?>
                        </span>
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Tipo</span>
                    <span class="info-value">
                        <span class="type-badge type-<?= $task['type'] ?? '' ?>">
                            <?= ucfirst($task['type'] ?? '') ?>
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <!-- Asignación -->
        <div class="info-card">
            <div class="info-card-header">
                <i class="bi bi-person-check"></i>
                Asignación
            </div>
            <div class="info-card-body">
                <div class="info-item">
                    <span class="info-label">Asignada a</span>
                    <span class="info-value"><?= e($task['assigned_to_name'] ?? 'Sin asignar') ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Proyecto</span>
                    <span class="info-value"><?= e($task['project_name'] ?? 'Sin proyecto') ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Creada por</span>
                    <span class="info-value"><?= e($task['created_by_name'] ?? 'Usuario desconocido') ?></span>
                </div>
            </div>
        </div>

        <!-- Fechas y Tiempo -->
        <div class="info-card">
            <div class="info-card-header">
                <i class="bi bi-calendar-event"></i>
                Fechas y Tiempo
            </div>
            <div class="info-card-body">
                <div class="info-item">
                    <span class="info-label">Fecha de Vencimiento</span>
                    <span class="info-value"><?= $task['due_date'] ? date('d/m/Y', strtotime($task['due_date'])) : 'Sin fecha límite' ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Horas Estimadas</span>
                    <span class="info-value"><?= $task['estimated_hours'] ?? 'Sin estimación' ?> horas</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Creada</span>
                    <span class="info-value"><?= date('d/m/Y H:i', strtotime($task['created_at'] ?? '')) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Última Actualización</span>
                    <span class="info-value"><?= date('d/m/Y H:i', strtotime($task['updated_at'] ?? '')) ?></span>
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
                <?= e($task['description'] ?? 'Sin descripción') ?>
            </div>
        </div>
    </div>

    <!-- Progreso (si está disponible) -->
    <?php if (isset($task['progress']) && $task['progress'] > 0): ?>
    <div class="info-card">
        <div class="info-card-header">
            <i class="bi bi-graph-up"></i>
            Progreso
        </div>
        <div class="info-card-body">
            <div class="flex justify-between items-center mb-2">
                <span class="text-sm font-medium text-gray-700">Progreso de la tarea</span>
                <span class="text-sm font-medium text-gray-900"><?= $task['progress'] ?>%</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill" style="width: <?= $task['progress'] ?>%"></div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Acciones Adicionales -->
    <div class="flex justify-between items-center mt-8">
        <div class="flex space-x-4">
            <a href="<?= url('/issues/tasks/' . $task['id'] . '/edit') ?>" class="btn btn-primary">
                <i class="bi bi-pencil mr-2"></i>
                Editar Tarea
            </a>
            <a href="<?= url('/issues/tasks') ?>" class="btn btn-outline">
                <i class="bi bi-arrow-left mr-2"></i>
                Volver a Tareas
            </a>
        </div>
        <div>
            <button onclick="deleteTask()" class="btn btn-danger">
                <i class="bi bi-trash mr-2"></i>
                Eliminar Tarea
            </button>
        </div>
    </div>
</div>
<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
function deleteTask() {
    if (confirm('¿Estás seguro de que quieres eliminar esta tarea? Esta acción no se puede deshacer.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= url('/issues/tasks/' . $task['id']) ?>';
        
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