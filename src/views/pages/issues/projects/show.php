<?php
/**
 * Vista de Detalle de Proyecto
 * Muestra la información completa de un proyecto
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Detalle del Proyecto',
    'active' => 'issues'
]); ?>

<?php $this->start('styles'); ?>
<style>
/* Estilos para vista de detalle */
.project-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 12px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.project-avatar {
    width: 80px;
    height: 80px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    font-weight: bold;
    color: white;
    margin-bottom: 1rem;
}

.project-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.project-subtitle {
    font-size: 1.125rem;
    opacity: 0.9;
    margin-bottom: 1rem;
}

.project-meta {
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
    background-color: #d1fae5;
    color: #065f46;
}

.status-on_hold {
    background-color: #fed7aa;
    color: #9a3412;
}

.status-completed {
    background-color: #dbeafe;
    color: #1e40af;
}

.visibility-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.visibility-public {
    background-color: #dbeafe;
    color: #1e40af;
}

.visibility-private {
    background-color: #fecaca;
    color: #991b1b;
}

.visibility-internal {
    background-color: #e9d5ff;
    color: #7c3aed;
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

@media (max-width: 768px) {
    .project-title {
        font-size: 2rem;
    }
    
    .project-meta {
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
    <!-- Header del Proyecto -->
    <div class="project-header">
        <div class="flex items-start justify-between">
            <div class="flex items-start space-x-4">
                <div class="project-avatar" style="background-color: <?= $project->color_hex ?? '#3b82f6' ?>">
                    <?= strtoupper(substr($project->name ?? '', 0, 2)) ?>
                </div>
                <div>
                    <h1 class="project-title"><?= e($project->name ?? '') ?></h1>
                    <p class="project-subtitle"><?= e($project->code ?? '') ?></p>
                    <?php if (!empty($project->description)): ?>
                        <p class="text-blue-100 mt-2"><?= e($project->description) ?></p>
                    <?php endif; ?>
                    <!-- Breadcrumb Manual -->
                    <div class="flex items-center text-sm text-blue-200 mt-4">
                        <?= breadcrumb_manual([
                            ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                            ['text' => 'Issues', 'url' => '/issues'],
                            ['text' => 'Proyectos', 'url' => '/issues/projects'],
                            ['text' => 'Ver', 'url' => null]
                        ]) ?>
                    </div>
                </div>
            </div>
            <div class="action-buttons">
                <a href="<?= url('/issues/projects/' . $project->id . '/edit') ?>" class="btn btn-outline">
                    <i class="bi bi-pencil mr-2"></i>
                    Editar
                </a>
                <a href="<?= url('/issues/projects') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Volver
                </a>
            </div>
        </div>
        
        <div class="project-meta">
            <div class="meta-item">
                <i class="bi bi-calendar"></i>
                <span>Creado: <?= date('d/m/Y', strtotime($project->created_at ?? '')) ?></span>
            </div>
            <div class="meta-item">
                <i class="bi bi-person"></i>
                <span>Propietario: <?= e($project->owner_name ?? 'Sin asignar') ?></span>
            </div>
            <div class="meta-item">
                <i class="bi bi-eye"></i>
                <span>Visibilidad: <?= ucfirst($project->visibility ?? '') ?></span>
            </div>
            <div class="meta-item">
                <i class="bi bi-flag"></i>
                <span>Estado: <?= ucfirst($project->status ?? '') ?></span>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?= $project->incidents_count ?? 0 ?></div>
            <div class="stat-label">Incidents</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $project->tasks_count ?? 0 ?></div>
            <div class="stat-label">Tareas</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $project->iterations_count ?? 0 ?></div>
            <div class="stat-label">Iteraciones</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $project->test_cases_count ?? 0 ?></div>
            <div class="stat-label">Casos de Prueba</div>
        </div>
    </div>

    <!-- Información del Proyecto -->
    <div class="info-grid">
        <!-- Información Básica -->
        <div class="info-card">
            <div class="info-card-header">
                <i class="bi bi-info-circle"></i>
                Información Básica
            </div>
            <div class="info-card-body">
                <div class="info-item">
                    <span class="info-label">Código</span>
                    <span class="info-value"><?= e($project->code ?? '') ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Estado</span>
                    <span class="info-value">
                        <span class="status-badge status-<?= $project->status ?? '' ?>">
                            <?= ucfirst($project->status ?? '') ?>
                        </span>
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Visibilidad</span>
                    <span class="info-value">
                        <span class="visibility-badge visibility-<?= $project->visibility ?? '' ?>">
                            <?= ucfirst($project->visibility ?? '') ?>
                        </span>
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Activo</span>
                    <span class="info-value"><?= ($project->is_active ?? false) ? 'Sí' : 'No' ?></span>
                </div>
            </div>
        </div>

        <!-- Fechas -->
        <div class="info-card">
            <div class="info-card-header">
                <i class="bi bi-calendar-event"></i>
                Fechas del Proyecto
            </div>
            <div class="info-card-body">
                <div class="info-item">
                    <span class="info-label">Fecha de Inicio</span>
                    <span class="info-value"><?= $project->start_date ? date('d/m/Y', strtotime($project->start_date)) : 'No definida' ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Fecha de Fin</span>
                    <span class="info-value"><?= $project->end_date ? date('d/m/Y', strtotime($project->end_date)) : 'No definida' ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Creado</span>
                    <span class="info-value"><?= date('d/m/Y H:i', strtotime($project->created_at ?? '')) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Última Actualización</span>
                    <span class="info-value"><?= date('d/m/Y H:i', strtotime($project->updated_at ?? '')) ?></span>
                </div>
            </div>
        </div>

        <!-- URLs y Enlaces -->
        <div class="info-card">
            <div class="info-card-header">
                <i class="bi bi-link-45deg"></i>
                URLs y Enlaces
            </div>
            <div class="info-card-body">
                <div class="info-item">
                    <span class="info-label">Página Principal</span>
                    <span class="info-value">
                        <?php if (!empty($project->homepage_url)): ?>
                            <a href="<?= e($project->homepage_url) ?>" target="_blank" class="text-blue-600 hover:text-blue-800">
                                <i class="bi bi-box-arrow-up-right mr-1"></i>
                                Visitar
                            </a>
                        <?php else: ?>
                            No definida
                        <?php endif; ?>
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Repositorio</span>
                    <span class="info-value">
                        <?php if (!empty($project->repo_url)): ?>
                            <a href="<?= e($project->repo_url) ?>" target="_blank" class="text-blue-600 hover:text-blue-800">
                                <i class="bi bi-github mr-1"></i>
                                Ver Código
                            </a>
                        <?php else: ?>
                            No definido
                        <?php endif; ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Configuración -->
        <div class="info-card">
            <div class="info-card-header">
                <i class="bi bi-gear"></i>
                Configuración
            </div>
            <div class="info-card-body">
                <div class="info-item">
                    <span class="info-label">Duración de Iteraciones</span>
                    <span class="info-value"><?= $project->default_iteration_len_days ?? 14 ?> días</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Color del Proyecto</span>
                    <span class="info-value">
                        <div class="flex items-center gap-2">
                            <div class="w-4 h-4 rounded" style="background-color: <?= $project->color_hex ?? '#3b82f6' ?>"></div>
                            <span><?= strtoupper($project->color_hex ?? '#3b82f6') ?></span>
                        </div>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Acciones Adicionales -->
    <div class="flex justify-between items-center mt-8">
        <div class="flex space-x-4">
            <a href="<?= url('/issues/projects/' . $project->id . '/edit') ?>" class="btn btn-primary">
                <i class="bi bi-pencil mr-2"></i>
                Editar Proyecto
            </a>
            <a href="<?= url('/issues/projects') ?>" class="btn btn-outline">
                <i class="bi bi-arrow-left mr-2"></i>
                Volver a Proyectos
            </a>
        </div>
        <div>
            <button onclick="deleteProject()" class="btn btn-danger">
                <i class="bi bi-trash mr-2"></i>
                Eliminar Proyecto
            </button>
        </div>
    </div>
</div>
<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
function deleteProject() {
    if (confirm('¿Estás seguro de que quieres eliminar este proyecto? Esta acción no se puede deshacer.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= url('/issues/projects/' . $project->id) ?>';
        
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        form.appendChild(methodField);
        
        document.body.appendChild(form);
        form.submit();
    }
}

// Animación de las barras de progreso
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
