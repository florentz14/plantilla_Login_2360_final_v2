<?php
/**
 * Vista de Detalle de Incidente
 * Muestra la información completa de un incidente
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Detalle del Incidente',
    'active' => 'issues'
]); ?>

<?php $this->start('styles'); ?>
<style>
/* Estilos para vista de detalle de incidente */
.incident-header {
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    color: white;
    border-radius: 12px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.incident-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.incident-subtitle {
    font-size: 1.125rem;
    opacity: 0.9;
    margin-bottom: 1rem;
}

.incident-meta {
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

.status-open {
    background-color: #fef3c7;
    color: #92400e;
}

.status-in_progress {
    background-color: #dbeafe;
    color: #1e40af;
}

.status-resolved {
    background-color: #d1fae5;
    color: #065f46;
}

.status-closed {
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

.priority-high {
    background-color: #fecaca;
    color: #991b1b;
}

.priority-medium {
    background-color: #fed7aa;
    color: #9a3412;
}

.priority-low {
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
    background-color: #dc2626;
    color: white;
}

.btn-primary:hover {
    background-color: #b91c1c;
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

.steps-content {
    white-space: pre-wrap;
    line-height: 1.6;
    font-family: 'Courier New', monospace;
    background: #f8fafc;
    padding: 1rem;
    border-radius: 6px;
    border-left: 4px solid #dc2626;
}

@media (max-width: 768px) {
    .incident-title {
        font-size: 2rem;
    }
    
    .incident-meta {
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
    <!-- Header del Incidente -->
    <div class="incident-header">
        <div class="flex items-start justify-between">
            <div>
                <h1 class="incident-title"><?= e($incident->title) ?></h1>
                <p class="incident-subtitle">#<?= $incident->id ?></p>
                <?php if (!empty($incident->description)): ?>
                    <p class="text-red-100 mt-2"><?= e(substr($incident->description, 0, 100)) ?><?= strlen($incident->description) > 100 ? '...' : '' ?></p>
                <?php endif; ?>
                <!-- Breadcrumb Manual -->
                <div class="flex items-center text-sm text-red-200 mt-4">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Issues', 'url' => '/issues'],
                        ['text' => 'Incidentes', 'url' => '/issues/incidents'],
                        ['text' => 'Ver', 'url' => null]
                    ]) ?>
                </div>
            </div>
            <div class="action-buttons">
                <a href="<?= url('/issues/incidents/' . $incident->id . '/edit') ?>" class="btn btn-outline">
                    <i class="bi bi-pencil mr-2"></i>
                    Editar
                </a>
                <a href="<?= url('/issues/incidents') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Volver
                </a>
            </div>
        </div>
        
        <div class="incident-meta">
            <div class="meta-item">
                <i class="bi bi-calendar"></i>
                <span>Creado: <?= date('d/m/Y H:i', strtotime($incident->created_at)) ?></span>
            </div>
            <div class="meta-item">
                <i class="bi bi-person"></i>
                <span>Reportado por: <?= e($incident->reporter->nombre ?? 'Usuario desconocido') ?></span>
            </div>
            <div class="meta-item">
                <i class="bi bi-eye"></i>
                <span>Proyecto: <?= e($incident->project->name ?? 'Sin proyecto') ?></span>
            </div>
            <div class="meta-item">
                <i class="bi bi-flag"></i>
                <span>Estado: <?= e($incident->status->name ?? 'Sin estado') ?></span>
            </div>
        </div>
    </div>

    <!-- Información del Incidente -->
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
                    <span class="info-value">#<?= $incident->id ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Estado</span>
                    <span class="info-value">
                        <span class="status-badge status-<?= strtolower(str_replace(' ', '_', $incident->status->name ?? '')) ?>">
                            <?= e($incident->status->name ?? 'Sin estado') ?>
                        </span>
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Prioridad</span>
                    <span class="info-value">
                        <span class="priority-badge priority-<?= strtolower($incident->priority->name ?? '') ?>">
                            <?= e($incident->priority->name ?? 'Sin prioridad') ?>
                        </span>
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Reproducibilidad</span>
                    <span class="info-value"><?= e($incident->reproducibility->name ?? 'Sin especificar') ?></span>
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
                    <span class="info-label">Asignado a</span>
                    <span class="info-value"><?= e($incident->assignedTo->nombre ?? 'Sin asignar') ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Proyecto</span>
                    <span class="info-value"><?= e($incident->project->name ?? 'Sin proyecto') ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Iteración</span>
                    <span class="info-value"><?= e($incident->iteration->name ?? 'Sin iteración') ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Reportado por</span>
                    <span class="info-value"><?= e($incident->reporter->nombre ?? 'Usuario desconocido') ?></span>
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
                    <span class="info-label">Creado</span>
                    <span class="info-value"><?= date('d/m/Y H:i', strtotime($incident->created_at)) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Última Actualización</span>
                    <span class="info-value"><?= date('d/m/Y H:i', strtotime($incident->updated_at)) ?></span>
                </div>
                <?php if ($incident->resolved_at): ?>
                <div class="info-item">
                    <span class="info-label">Resuelto</span>
                    <span class="info-value"><?= date('d/m/Y H:i', strtotime($incident->resolved_at)) ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Descripción y Detalles -->
    <div class="info-grid">
        <!-- Descripción -->
        <div class="info-card">
            <div class="info-card-header">
                <i class="bi bi-file-text"></i>
                Descripción
            </div>
            <div class="info-card-body">
                <div class="description-content">
                    <?= e($incident->description ?? 'Sin descripción') ?>
                </div>
            </div>
        </div>

        <!-- Pasos para Reproducir -->
        <?php if (!empty($incident->steps_to_reproduce)): ?>
        <div class="info-card">
            <div class="info-card-header">
                <i class="bi bi-list-ol"></i>
                Pasos para Reproducir
            </div>
            <div class="info-card-body">
                <div class="steps-content">
                    <?= e($incident->steps_to_reproduce) ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Resultado Esperado -->
        <?php if (!empty($incident->expected_result)): ?>
        <div class="info-card">
            <div class="info-card-header">
                <i class="bi bi-check-circle"></i>
                Resultado Esperado
            </div>
            <div class="info-card-body">
                <div class="description-content">
                    <?= e($incident->expected_result) ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Resultado Actual -->
        <?php if (!empty($incident->actual_result)): ?>
        <div class="info-card">
            <div class="info-card-header">
                <i class="bi bi-exclamation-triangle"></i>
                Resultado Actual
            </div>
            <div class="info-card-body">
                <div class="description-content">
                    <?= e($incident->actual_result) ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Acciones Adicionales -->
    <div class="flex justify-between items-center mt-8">
        <div class="flex space-x-4">
            <a href="<?= url('/issues/incidents/' . $incident->id . '/edit') ?>" class="btn btn-primary">
                <i class="bi bi-pencil mr-2"></i>
                Editar Incidente
            </a>
            <a href="<?= url('/issues/incidents') ?>" class="btn btn-outline">
                <i class="bi bi-arrow-left mr-2"></i>
                Volver a Incidentes
            </a>
        </div>
        <div>
            <button onclick="deleteIncident()" class="btn btn-danger">
                <i class="bi bi-trash mr-2"></i>
                Eliminar Incidente
            </button>
        </div>
    </div>
</div>
<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
function deleteIncident() {
    if (confirm('¿Estás seguro de que quieres eliminar este incidente? Esta acción no se puede deshacer.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= url('/issues/incidents/' . $incident->id) ?>';
        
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
