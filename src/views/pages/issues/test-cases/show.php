<?php
/**
 * Vista de Detalle de Caso de Prueba
 * Muestra la información completa de un caso de prueba
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Detalle del Caso de Prueba',
    'active' => 'issues'
]); ?>

<?php $this->start('styles'); ?>
<style>
/* Estilos para vista de detalle de caso de prueba */
.testcase-header {
    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
    color: white;
    border-radius: 12px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.testcase-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.testcase-subtitle {
    font-size: 1.125rem;
    opacity: 0.9;
    margin-bottom: 1rem;
}

.testcase-meta {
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

.status-draft {
    background-color: #f3f4f6;
    color: #374151;
}

.status-ready {
    background-color: #dbeafe;
    color: #1e40af;
}

.status-running {
    background-color: #fef3c7;
    color: #92400e;
}

.status-passed {
    background-color: #d1fae5;
    color: #065f46;
}

.status-failed {
    background-color: #fecaca;
    color: #991b1b;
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

.priority-critical {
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

.type-functional {
    background-color: #dbeafe;
    color: #1e40af;
}

.type-integration {
    background-color: #e9d5ff;
    color: #7c3aed;
}

.type-unit {
    background-color: #d1fae5;
    color: #065f46;
}

.type-regression {
    background-color: #fef3c7;
    color: #92400e;
}

.type-performance {
    background-color: #fecaca;
    color: #991b1b;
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
    background-color: #8b5cf6;
    color: white;
}

.btn-primary:hover {
    background-color: #7c3aed;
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
    background: #faf5ff;
    padding: 1rem;
    border-radius: 6px;
    border-left: 4px solid #8b5cf6;
    font-family: 'Courier New', monospace;
}

.preconditions-content {
    white-space: pre-wrap;
    line-height: 1.6;
    background: #f0fdf4;
    padding: 1rem;
    border-radius: 6px;
    border-left: 4px solid #10b981;
}

.expected-result-content {
    white-space: pre-wrap;
    line-height: 1.6;
    background: #eff6ff;
    padding: 1rem;
    border-radius: 6px;
    border-left: 4px solid #3b82f6;
}

.notes-content {
    white-space: pre-wrap;
    line-height: 1.6;
    background: #fefce8;
    padding: 1rem;
    border-radius: 6px;
    border-left: 4px solid #eab308;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

@media (max-width: 768px) {
    .testcase-title {
        font-size: 2rem;
    }
    
    .testcase-meta {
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
    <!-- Header del Caso de Prueba -->
    <div class="testcase-header">
        <div class="flex items-start justify-between">
            <div>
                <h1 class="testcase-title"><?= e($testCase->title) ?></h1>
                <p class="testcase-subtitle">#<?= $testCase->id ?></p>
                <?php if (!empty($testCase->description)): ?>
                    <p class="text-purple-100 mt-2"><?= e(substr($testCase->description, 0, 100)) ?><?= strlen($testCase->description) > 100 ? '...' : '' ?></p>
                <?php endif; ?>
                <!-- Breadcrumb Manual -->
                <div class="flex items-center text-sm text-purple-200 mt-4">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Issues', 'url' => '/issues'],
                        ['text' => 'Test Cases', 'url' => '/issues/test-cases'],
                        ['text' => 'Ver', 'url' => null]
                    ]) ?>
                </div>
            </div>
            <div class="action-buttons">
                <a href="<?= url('/issues/test-cases/' . $testCase->id . '/edit') ?>" class="btn btn-outline">
                    <i class="bi bi-pencil mr-2"></i>
                    Editar
                </a>
                <a href="<?= url('/issues/test-cases') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Volver
                </a>
            </div>
        </div>
        
        <div class="testcase-meta">
            <div class="meta-item">
                <i class="bi bi-calendar"></i>
                <span>Creado: <?= date('d/m/Y H:i', strtotime($testCase->created_at)) ?></span>
            </div>
            <div class="meta-item">
                <i class="bi bi-folder"></i>
                <span>Proyecto: <?= e($testCase->project->name ?? 'Sin proyecto') ?></span>
            </div>
            <div class="meta-item">
                <i class="bi bi-flag"></i>
                <span>Estado: <?= e($testCase->status->name ?? 'Sin estado') ?></span>
            </div>
            <div class="meta-item">
                <i class="bi bi-clock"></i>
                <span>Tiempo: <?= $testCase->estimated_time ?? 0 ?> min</span>
            </div>
        </div>
    </div>

    <!-- Información del Caso de Prueba -->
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
                    <span class="info-value">#<?= $testCase->id ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Estado</span>
                    <span class="info-value">
                        <span class="status-badge status-<?= strtolower(str_replace(' ', '_', $testCase->status->name ?? '')) ?>">
                            <?= e($testCase->status->name ?? 'Sin estado') ?>
                        </span>
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Prioridad</span>
                    <span class="info-value">
                        <span class="priority-badge priority-<?= $testCase->priority ?>">
                            <?= ucfirst($testCase->priority) ?>
                        </span>
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Tipo</span>
                    <span class="info-value">
                        <span class="type-badge type-<?= $testCase->test_type ?>">
                            <?= ucfirst($testCase->test_type) ?>
                        </span>
                    </span>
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
                    <span class="info-value"><?= e($testCase->project->name ?? 'Sin proyecto') ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Descripción del Proyecto</span>
                    <span class="info-value"><?= e(substr($testCase->project->description ?? '', 0, 50)) ?><?= strlen($testCase->project->description ?? '') > 50 ? '...' : '' ?></span>
                </div>
            </div>
        </div>

        <!-- Tiempo y Fechas -->
        <div class="info-card">
            <div class="info-card-header">
                <i class="bi bi-clock"></i>
                Tiempo y Fechas
            </div>
            <div class="info-card-body">
                <div class="info-item">
                    <span class="info-label">Tiempo Estimado</span>
                    <span class="info-value"><?= $testCase->estimated_time ?? 0 ?> minutos</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Creado</span>
                    <span class="info-value"><?= date('d/m/Y H:i', strtotime($testCase->created_at)) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Última Actualización</span>
                    <span class="info-value"><?= date('d/m/Y H:i', strtotime($testCase->updated_at)) ?></span>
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
                <?= e($testCase->description ?? 'Sin descripción') ?>
            </div>
        </div>
    </div>

    <!-- Precondiciones -->
    <?php if (!empty($testCase->preconditions)): ?>
    <div class="info-card">
        <div class="info-card-header">
            <i class="bi bi-check-circle"></i>
            Precondiciones
        </div>
        <div class="info-card-body">
            <div class="preconditions-content">
                <?= e($testCase->preconditions) ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Pasos de Ejecución -->
    <?php if (!empty($testCase->steps)): ?>
    <div class="info-card">
        <div class="info-card-header">
            <i class="bi bi-list-ol"></i>
            Pasos de Ejecución
        </div>
        <div class="info-card-body">
            <div class="steps-content">
                <?= e($testCase->steps) ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Resultado Esperado -->
    <?php if (!empty($testCase->expected_result)): ?>
    <div class="info-card">
        <div class="info-card-header">
            <i class="bi bi-bullseye"></i>
            Resultado Esperado
        </div>
        <div class="info-card-body">
            <div class="expected-result-content">
                <?= e($testCase->expected_result) ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Notas Adicionales -->
    <?php if (!empty($testCase->notes)): ?>
    <div class="info-card">
        <div class="info-card-header">
            <i class="bi bi-sticky"></i>
            Notas Adicionales
        </div>
        <div class="info-card-body">
            <div class="notes-content">
                <?= e($testCase->notes) ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Acciones Adicionales -->
    <div class="flex justify-between items-center mt-8">
        <div class="flex space-x-4">
            <a href="<?= url('/issues/test-cases/' . $testCase->id . '/edit') ?>" class="btn btn-primary">
                <i class="bi bi-pencil mr-2"></i>
                Editar Caso de Prueba
            </a>
            <a href="<?= url('/issues/test-cases') ?>" class="btn btn-outline">
                <i class="bi bi-arrow-left mr-2"></i>
                Volver a Casos de Prueba
            </a>
        </div>
        <div>
            <button onclick="deleteTestCase()" class="btn btn-danger">
                <i class="bi bi-trash mr-2"></i>
                Eliminar Caso de Prueba
            </button>
        </div>
    </div>
</div>
<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
function deleteTestCase() {
    if (confirm('¿Estás seguro de que quieres eliminar este caso de prueba? Esta acción no se puede deshacer.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= url('/issues/test-cases/' . $testCase->id) ?>';
        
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