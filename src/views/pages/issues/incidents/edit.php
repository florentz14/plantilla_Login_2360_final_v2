<?php
/**
 * Vista de Edición de Incidente
 * Formulario para editar un incidente existente
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Editar Incidente',
    'active' => 'issues'
]); ?>

<?php $this->start('styles'); ?>
<style>
/* Estilos para formularios de incidentes */
.form-section {
    background: white;
    border-radius: 8px;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
    border: 1px solid #e5e7eb;
}

.form-section-header {
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    color: white;
    padding: 1rem 1.5rem;
    border-radius: 8px 8px 0 0;
    font-weight: 600;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    display: block;
    font-weight: 500;
    color: #374151;
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
}

.form-input {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 0.875rem;
    transition: all 0.2s ease;
}

.form-input:focus {
    outline: none;
    border-color: #dc2626;
    box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
}

.form-textarea {
    min-height: 120px;
    resize: vertical;
}

.form-select {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 0.5rem center;
    background-repeat: no-repeat;
    background-size: 1.5em 1.5em;
    padding-right: 2.5rem;
}

.form-help {
    font-size: 0.75rem;
    color: #6b7280;
    margin-top: 0.25rem;
}

.form-error {
    color: #dc2626;
    font-size: 0.75rem;
    margin-top: 0.25rem;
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

.incident-info {
    background: #fef2f2;
    border: 1px solid #fecaca;
    border-radius: 6px;
    padding: 1rem;
    margin-bottom: 1.5rem;
}

.incident-info h3 {
    font-size: 0.875rem;
    font-weight: 600;
    color: #991b1b;
    margin-bottom: 0.5rem;
}

.incident-info p {
    font-size: 0.75rem;
    color: #7f1d1d;
    margin: 0;
}
</style>
<?php $this->stop(); ?>

<?php $this->start('main_content'); ?>
<div class="p-6">
    <!-- Header -->
    <div class="mb-8 bg-gradient-to-r from-red-600 to-red-700 rounded-lg p-6 shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Editar Incidente</h1>
                <p class="text-red-100 mt-2">Modifica la información del incidente</p>
                <!-- Breadcrumb Manual -->
                <div class="flex items-center text-sm text-red-200 mt-4">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Issues', 'url' => '/issues'],
                        ['text' => 'Incidentes', 'url' => '/issues/incidents'],
                        ['text' => 'Editar', 'url' => null]
                    ]) ?>
                </div>
            </div>
            <a href="<?= url('/issues/incidents') ?>" class="bg-white hover:bg-gray-100 text-red-600 px-6 py-3 rounded-lg font-medium flex items-center transition-colors shadow-md">
                <i class="bi bi-arrow-left mr-2"></i>
                Volver a Incidentes
            </a>
        </div>
    </div>

    <!-- Información del Incidente -->
    <div class="incident-info">
        <h3>Información del Incidente</h3>
        <p><strong>ID:</strong> #<?= $incident->id ?> | <strong>Creado:</strong> <?= date('d/m/Y H:i', strtotime($incident->created_at)) ?> | <strong>Estado:</strong> <?= e($incident->status->name ?? 'Sin estado') ?></p>
    </div>

    <!-- Formulario -->
    <form method="POST" action="<?= url('/issues/incidents/' . $incident->id) ?>">
        <input type="hidden" name="_method" value="PUT">
        
        <!-- Información Básica -->
        <div class="form-section">
            <div class="form-section-header">
                <i class="bi bi-bug mr-2"></i>
                Información del Incidente
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="form-group">
                        <label for="title" class="form-label">
                            Título del Incidente <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               value="<?= old('title', $incident->title) ?>"
                               class="form-input" 
                               placeholder="Ej: Error en el login de usuarios"
                               required>
                        <div class="form-help">Describe brevemente el incidente</div>
                        <?php if (isset($errors['title'])): ?>
                            <div class="form-error"><?= $errors['title'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="project_id" class="form-label">
                            Proyecto <span class="text-red-500">*</span>
                        </label>
                        <select id="project_id" name="project_id" class="form-input form-select" required>
                            <option value="">Selecciona un proyecto</option>
                            <?php foreach ($projects as $project): ?>
                                <option value="<?= $project->id ?>" <?= old('project_id', $incident->project_id) == $project->id ? 'selected' : '' ?>>
                                    <?= e($project->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['project_id'])): ?>
                            <div class="form-error"><?= $errors['project_id'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Descripción Detallada</label>
                    <textarea id="description" 
                              name="description" 
                              class="form-input form-textarea" 
                              placeholder="Describe el incidente en detalle, incluyendo pasos para reproducirlo..."><?= old('description', $incident->description) ?></textarea>
                    <div class="form-help">Proporciona todos los detalles necesarios para entender y resolver el incidente</div>
                    <?php if (isset($errors['description'])): ?>
                        <div class="form-error"><?= $errors['description'] ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Clasificación -->
        <div class="form-section">
            <div class="form-section-header">
                <i class="bi bi-tags mr-2"></i>
                Clasificación
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="form-group">
                        <label for="status_id" class="form-label">Estado</label>
                        <select id="status_id" name="status_id" class="form-input form-select">
                            <option value="">Selecciona un estado</option>
                            <?php foreach ($statuses as $status): ?>
                                <option value="<?= $status->id ?>" <?= old('status_id', $incident->status_id) == $status->id ? 'selected' : '' ?>>
                                    <?= e($status->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['status_id'])): ?>
                            <div class="form-error"><?= $errors['status_id'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="priority_id" class="form-label">Prioridad</label>
                        <select id="priority_id" name="priority_id" class="form-input form-select">
                            <option value="">Selecciona una prioridad</option>
                            <?php foreach ($priorities as $priority): ?>
                                <option value="<?= $priority->id ?>" <?= old('priority_id', $incident->priority_id) == $priority->id ? 'selected' : '' ?>>
                                    <?= e($priority->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['priority_id'])): ?>
                            <div class="form-error"><?= $errors['priority_id'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="reproducibility_id" class="form-label">Reproducibilidad</label>
                        <select id="reproducibility_id" name="reproducibility_id" class="form-input form-select">
                            <option value="">Selecciona reproducibilidad</option>
                            <?php foreach ($reproducibilities as $reproducibility): ?>
                                <option value="<?= $reproducibility->id ?>" <?= old('reproducibility_id', $incident->reproducibility_id) == $reproducibility->id ? 'selected' : '' ?>>
                                    <?= e($reproducibility->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['reproducibility_id'])): ?>
                            <div class="form-error"><?= $errors['reproducibility_id'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Asignación -->
        <div class="form-section">
            <div class="form-section-header">
                <i class="bi bi-person-check mr-2"></i>
                Asignación
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="form-group">
                        <label for="assigned_to" class="form-label">Asignado a</label>
                        <select id="assigned_to" name="assigned_to" class="form-input form-select">
                            <option value="">Sin asignar</option>
                            <?php foreach ($users as $user): ?>
                                <option value="<?= $user->id ?>" <?= old('assigned_to', $incident->assigned_to) == $user->id ? 'selected' : '' ?>>
                                    <?= e($user->nombre) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-help">Usuario responsable de resolver el incidente</div>
                        <?php if (isset($errors['assigned_to'])): ?>
                            <div class="form-error"><?= $errors['assigned_to'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="iteration_id" class="form-label">Iteración</label>
                        <select id="iteration_id" name="iteration_id" class="form-input form-select">
                            <option value="">Sin iteración</option>
                            <?php foreach ($iterations as $iteration): ?>
                                <option value="<?= $iteration->id ?>" <?= old('iteration_id', $incident->iteration_id) == $iteration->id ? 'selected' : '' ?>>
                                    <?= e($iteration->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-help">Iteración en la que se trabajará el incidente</div>
                        <?php if (isset($errors['iteration_id'])): ?>
                            <div class="form-error"><?= $errors['iteration_id'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información Adicional -->
        <div class="form-section">
            <div class="form-section-header">
                <i class="bi bi-info-circle mr-2"></i>
                Información Adicional
            </div>
            <div class="p-6 space-y-6">
                <div class="form-group">
                    <label for="steps_to_reproduce" class="form-label">Pasos para Reproducir</label>
                    <textarea id="steps_to_reproduce" 
                              name="steps_to_reproduce" 
                              class="form-input form-textarea" 
                              placeholder="1. Ir a la página de login&#10;2. Ingresar credenciales incorrectas&#10;3. Hacer clic en 'Iniciar Sesión'&#10;4. Observar el error..."><?= old('steps_to_reproduce', $incident->steps_to_reproduce) ?></textarea>
                    <div class="form-help">Describe los pasos exactos para reproducir el incidente</div>
                    <?php if (isset($errors['steps_to_reproduce'])): ?>
                        <div class="form-error"><?= $errors['steps_to_reproduce'] ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="expected_result" class="form-label">Resultado Esperado</label>
                    <textarea id="expected_result" 
                              name="expected_result" 
                              class="form-input form-textarea" 
                              placeholder="El usuario debería ser redirigido al dashboard..."><?= old('expected_result', $incident->expected_result) ?></textarea>
                    <div class="form-help">Describe qué debería suceder en lugar del incidente</div>
                    <?php if (isset($errors['expected_result'])): ?>
                        <div class="form-error"><?= $errors['expected_result'] ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="actual_result" class="form-label">Resultado Actual</label>
                    <textarea id="actual_result" 
                              name="actual_result" 
                              class="form-input form-textarea" 
                              placeholder="Se muestra un error 500 y el usuario no puede acceder..."><?= old('actual_result', $incident->actual_result) ?></textarea>
                    <div class="form-help">Describe qué está sucediendo actualmente</div>
                    <?php if (isset($errors['actual_result'])): ?>
                        <div class="form-error"><?= $errors['actual_result'] ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="flex justify-between pt-6">
            <div>
                <button type="button" 
                        onclick="deleteIncident()" 
                        class="btn btn-danger">
                    <i class="bi bi-trash mr-2"></i>
                    Eliminar Incidente
                </button>
            </div>
            <div class="flex space-x-4">
                <a href="<?= url('/issues/incidents') ?>" class="btn btn-outline">
                    <i class="bi bi-x-circle mr-2"></i>
                    Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle mr-2"></i>
                    Actualizar Incidente
                </button>
            </div>
        </div>
    </form>
</div>
<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Actualizar iteraciones cuando cambie el proyecto
    const projectSelect = document.getElementById('project_id');
    const iterationSelect = document.getElementById('iteration_id');
    
    projectSelect.addEventListener('change', function() {
        const projectId = this.value;
        
        // Limpiar opciones de iteración
        iterationSelect.innerHTML = '<option value="">Sin iteración</option>';
        
        if (projectId) {
            // Aquí podrías hacer una llamada AJAX para cargar las iteraciones del proyecto
            // Por ahora, mantenemos todas las iteraciones disponibles
        }
    });
    
    // Validación de campos requeridos
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const title = document.getElementById('title').value.trim();
        const projectId = document.getElementById('project_id').value;
        
        if (!title || !projectId) {
            e.preventDefault();
            alert('Por favor, completa todos los campos requeridos.');
        }
    });
});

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
