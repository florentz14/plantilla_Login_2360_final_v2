<?php
/**
 * Vista de Edición de Tarea
 * Formulario para editar una tarea existente
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Editar Tarea',
    'active' => 'issues'
]); ?>

<?php $this->start('styles'); ?>
<style>
/* Estilos para formularios de tareas */
.form-section {
    background: white;
    border-radius: 8px;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
    border: 1px solid #e5e7eb;
}

.form-section-header {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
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
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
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
    background-color: #3b82f6;
    color: white;
}

.btn-primary:hover {
    background-color: #2563eb;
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

.task-info {
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 6px;
    padding: 1rem;
    margin-bottom: 1.5rem;
}

.task-info h3 {
    font-size: 0.875rem;
    font-weight: 600;
    color: #1e40af;
    margin-bottom: 0.5rem;
}

.task-info p {
    font-size: 0.75rem;
    color: #1e3a8a;
    margin: 0;
}
</style>
<?php $this->stop(); ?>

<?php $this->start('main_content'); ?>
<div class="p-6">
    <!-- Header -->
    <div class="mb-8 bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg p-6 shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Editar Tarea</h1>
                <p class="text-blue-100 mt-2">Modifica la información de la tarea</p>
                <!-- Breadcrumb Manual -->
                <div class="flex items-center text-sm text-blue-200 mt-4">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Issues', 'url' => '/issues'],
                        ['text' => 'Tareas', 'url' => '/issues/tasks'],
                        ['text' => 'Editar', 'url' => null]
                    ]) ?>
                </div>
            </div>
            <a href="<?= url('/issues/tasks') ?>" class="bg-white hover:bg-gray-100 text-blue-600 px-6 py-3 rounded-lg font-medium flex items-center transition-colors shadow-md">
                <i class="bi bi-arrow-left mr-2"></i>
                Volver a Tareas
            </a>
        </div>
    </div>

    <!-- Información de la Tarea -->
    <div class="task-info">
        <h3>Información de la Tarea</h3>
        <p><strong>ID:</strong> #<?= $task['id'] ?? '' ?> | <strong>Creada:</strong> <?= date('d/m/Y H:i', strtotime($task['created_at'] ?? '')) ?> | <strong>Estado:</strong> <?= ucfirst($task['status'] ?? '') ?></p>
    </div>

    <!-- Formulario -->
    <form method="POST" action="<?= url('/issues/tasks/' . $task['id']) ?>">
        <input type="hidden" name="_method" value="PUT">
        
        <!-- Información Básica -->
        <div class="form-section">
            <div class="form-section-header">
                <i class="bi bi-list-task mr-2"></i>
                Información de la Tarea
            </div>
            <div class="p-6 space-y-6">
                <div class="form-group">
                    <label for="title" class="form-label">
                        Título de la Tarea <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="title" 
                           name="title" 
                           value="<?= old('title', $task['title'] ?? '') ?>"
                           class="form-input" 
                           placeholder="Ej: Implementar autenticación de usuarios"
                           required>
                    <div class="form-help">Describe brevemente qué se debe hacer</div>
                    <?php if (isset($errors['title'])): ?>
                        <div class="form-error"><?= $errors['title'] ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Descripción</label>
                    <textarea id="description" 
                              name="description" 
                              class="form-input form-textarea" 
                              placeholder="Describe en detalle qué se debe hacer, cómo y por qué..."><?= old('description', $task['description'] ?? '') ?></textarea>
                    <div class="form-help">Proporciona todos los detalles necesarios para completar la tarea</div>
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
                        <label for="status" class="form-label">Estado</label>
                        <select id="status" name="status" class="form-input form-select">
                            <option value="pending" <?= old('status', $task['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pendiente</option>
                            <option value="in_progress" <?= old('status', $task['status'] ?? '') === 'in_progress' ? 'selected' : '' ?>>En Progreso</option>
                            <option value="completed" <?= old('status', $task['status'] ?? '') === 'completed' ? 'selected' : '' ?>>Completada</option>
                            <option value="cancelled" <?= old('status', $task['status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>Cancelada</option>
                        </select>
                        <?php if (isset($errors['status'])): ?>
                            <div class="form-error"><?= $errors['status'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="priority" class="form-label">Prioridad</label>
                        <select id="priority" name="priority" class="form-input form-select">
                            <option value="low" <?= old('priority', $task['priority'] ?? '') === 'low' ? 'selected' : '' ?>>Baja</option>
                            <option value="medium" <?= old('priority', $task['priority'] ?? '') === 'medium' ? 'selected' : '' ?>>Media</option>
                            <option value="high" <?= old('priority', $task['priority'] ?? '') === 'high' ? 'selected' : '' ?>>Alta</option>
                            <option value="urgent" <?= old('priority', $task['priority'] ?? '') === 'urgent' ? 'selected' : '' ?>>Urgente</option>
                        </select>
                        <?php if (isset($errors['priority'])): ?>
                            <div class="form-error"><?= $errors['priority'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="type" class="form-label">Tipo</label>
                        <select id="type" name="type" class="form-input form-select">
                            <option value="feature" <?= old('type', $task['type'] ?? '') === 'feature' ? 'selected' : '' ?>>Funcionalidad</option>
                            <option value="bug" <?= old('type', $task['type'] ?? '') === 'bug' ? 'selected' : '' ?>>Error</option>
                            <option value="improvement" <?= old('type', $task['type'] ?? '') === 'improvement' ? 'selected' : '' ?>>Mejora</option>
                            <option value="documentation" <?= old('type', $task['type'] ?? '') === 'documentation' ? 'selected' : '' ?>>Documentación</option>
                            <option value="test" <?= old('type', $task['type'] ?? '') === 'test' ? 'selected' : '' ?>>Prueba</option>
                        </select>
                        <?php if (isset($errors['type'])): ?>
                            <div class="form-error"><?= $errors['type'] ?></div>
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
                            <?php if (isset($formData['users'])): ?>
                                <?php foreach ($formData['users'] as $user): ?>
                                    <option value="<?= $user['id'] ?>" <?= old('assigned_to', $task['assigned_to'] ?? '') == $user['id'] ? 'selected' : '' ?>>
                                        <?= e($user['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <div class="form-help">Usuario responsable de completar la tarea</div>
                        <?php if (isset($errors['assigned_to'])): ?>
                            <div class="form-error"><?= $errors['assigned_to'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="project_id" class="form-label">Proyecto</label>
                        <select id="project_id" name="project_id" class="form-input form-select">
                            <option value="">Selecciona un proyecto</option>
                            <?php if (isset($formData['projects'])): ?>
                                <?php foreach ($formData['projects'] as $project): ?>
                                    <option value="<?= $project['id'] ?>" <?= old('project_id', $task['project_id'] ?? '') == $project['id'] ? 'selected' : '' ?>>
                                        <?= e($project['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <div class="form-help">Proyecto al que pertenece la tarea</div>
                        <?php if (isset($errors['project_id'])): ?>
                            <div class="form-error"><?= $errors['project_id'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fechas -->
        <div class="form-section">
            <div class="form-section-header">
                <i class="bi bi-calendar-event mr-2"></i>
                Fechas
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="form-group">
                        <label for="due_date" class="form-label">Fecha de Vencimiento</label>
                        <input type="date" 
                               id="due_date" 
                               name="due_date" 
                               value="<?= old('due_date', $task['due_date'] ?? '') ?>"
                               class="form-input">
                        <div class="form-help">Fecha límite para completar la tarea</div>
                        <?php if (isset($errors['due_date'])): ?>
                            <div class="form-error"><?= $errors['due_date'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="estimated_hours" class="form-label">Horas Estimadas</label>
                        <input type="number" 
                               id="estimated_hours" 
                               name="estimated_hours" 
                               value="<?= old('estimated_hours', $task['estimated_hours'] ?? '') ?>"
                               class="form-input" 
                               min="0" 
                               step="0.5">
                        <div class="form-help">Tiempo estimado para completar la tarea</div>
                        <?php if (isset($errors['estimated_hours'])): ?>
                            <div class="form-error"><?= $errors['estimated_hours'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="flex justify-between pt-6">
            <div>
                <button type="button" 
                        onclick="deleteTask()" 
                        class="btn btn-danger">
                    <i class="bi bi-trash mr-2"></i>
                    Eliminar Tarea
                </button>
            </div>
            <div class="flex space-x-4">
                <a href="<?= url('/issues/tasks') ?>" class="btn btn-outline">
                    <i class="bi bi-x-circle mr-2"></i>
                    Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle mr-2"></i>
                    Actualizar Tarea
                </button>
            </div>
        </div>
    </form>
</div>
<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validación de campos requeridos
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const title = document.getElementById('title').value.trim();
        
        if (!title) {
            e.preventDefault();
            alert('Por favor, completa el título de la tarea.');
        }
    });
    
    // Validación de fecha de vencimiento
    const dueDate = document.getElementById('due_date');
    const today = new Date().toISOString().split('T')[0];
    
    dueDate.addEventListener('change', function() {
        if (this.value && this.value < today) {
            alert('La fecha de vencimiento no puede ser anterior a hoy.');
            this.value = '';
        }
    });
    
    // Establecer fecha mínima como hoy
    dueDate.min = today;
});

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
</script>
<?php $this->stop(); ?>