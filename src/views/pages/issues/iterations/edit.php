<?php
/**
 * Vista de Edición de Iteración
 * Formulario para editar una iteración existente
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Editar Iteración',
    'active' => 'issues'
]); ?>

<?php $this->start('styles'); ?>
<style>
/* Estilos para formularios de iteraciones */
.form-section {
    background: white;
    border-radius: 8px;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
    border: 1px solid #e5e7eb;
}

.form-section-header {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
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
    border-color: #10b981;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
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
    background-color: #10b981;
    color: white;
}

.btn-primary:hover {
    background-color: #059669;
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

.iteration-info {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-radius: 6px;
    padding: 1rem;
    margin-bottom: 1.5rem;
}

.iteration-info h3 {
    font-size: 0.875rem;
    font-weight: 600;
    color: #166534;
    margin-bottom: 0.5rem;
}

.iteration-info p {
    font-size: 0.75rem;
    color: #15803d;
    margin: 0;
}
</style>
<?php $this->stop(); ?>

<?php $this->start('main_content'); ?>
<div class="p-6">
    <!-- Header -->
    <div class="mb-8 bg-gradient-to-r from-green-600 to-green-700 rounded-lg p-6 shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Editar Iteración</h1>
                <p class="text-green-100 mt-2">Modifica la información de la iteración</p>
                <!-- Breadcrumb Manual -->
                <div class="flex items-center text-sm text-green-200 mt-4">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Issues', 'url' => '/issues'],
                        ['text' => 'Iteraciones', 'url' => '/issues/iterations'],
                        ['text' => 'Editar', 'url' => null]
                    ]) ?>
                </div>
            </div>
            <a href="<?= url('/issues/iterations') ?>" class="bg-white hover:bg-gray-100 text-green-600 px-6 py-3 rounded-lg font-medium flex items-center transition-colors shadow-md">
                <i class="bi bi-arrow-left mr-2"></i>
                Volver a Iteraciones
            </a>
        </div>
    </div>

    <!-- Información de la Iteración -->
    <div class="iteration-info">
        <h3>Información de la Iteración</h3>
        <p><strong>ID:</strong> #<?= $iteration->id ?> | <strong>Creada:</strong> <?= date('d/m/Y H:i', strtotime($iteration->created_at)) ?> | <strong>Estado:</strong> <?= ucfirst($iteration->status) ?></p>
    </div>

    <!-- Formulario -->
    <form method="POST" action="<?= url('/issues/iterations/' . $iteration->id) ?>">
        <input type="hidden" name="_method" value="PUT">
        
        <!-- Información Básica -->
        <div class="form-section">
            <div class="form-section-header">
                <i class="bi bi-arrow-repeat mr-2"></i>
                Información de la Iteración
            </div>
            <div class="p-6 space-y-6">
                <div class="form-group">
                    <label for="name" class="form-label">
                        Nombre de la Iteración <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="<?= old('name', $iteration->name) ?>"
                           class="form-input" 
                           placeholder="Ej: Sprint 1 - Autenticación de Usuarios"
                           required>
                    <div class="form-help">Nombre descriptivo de la iteración</div>
                    <?php if (isset($errors['name'])): ?>
                        <div class="form-error"><?= $errors['name'] ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Descripción</label>
                    <textarea id="description" 
                              name="description" 
                              class="form-input form-textarea" 
                              placeholder="Describe los objetivos y alcance de esta iteración..."><?= old('description', $iteration->description) ?></textarea>
                    <div class="form-help">Proporciona detalles sobre los objetivos de la iteración</div>
                    <?php if (isset($errors['description'])): ?>
                        <div class="form-error"><?= $errors['description'] ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Proyecto y Fechas -->
        <div class="form-section">
            <div class="form-section-header">
                <i class="bi bi-calendar-event mr-2"></i>
                Proyecto y Fechas
            </div>
            <div class="p-6 space-y-6">
                <div class="form-group">
                    <label for="project_id" class="form-label">
                        Proyecto <span class="text-red-500">*</span>
                    </label>
                    <select id="project_id" name="project_id" class="form-input form-select" required>
                        <option value="">Selecciona un proyecto</option>
                        <?php foreach ($projects as $project): ?>
                            <option value="<?= $project->id ?>" <?= old('project_id', $iteration->project_id) == $project->id ? 'selected' : '' ?>>
                                <?= e($project->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-help">Proyecto al que pertenece la iteración</div>
                    <?php if (isset($errors['project_id'])): ?>
                        <div class="form-error"><?= $errors['project_id'] ?></div>
                    <?php endif; ?>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="form-group">
                        <label for="start_date" class="form-label">
                            Fecha de Inicio <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               id="start_date" 
                               name="start_date" 
                               value="<?= old('start_date', $iteration->start_date) ?>"
                               class="form-input" 
                               required>
                        <div class="form-help">Fecha de inicio de la iteración</div>
                        <?php if (isset($errors['start_date'])): ?>
                            <div class="form-error"><?= $errors['start_date'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="end_date" class="form-label">
                            Fecha de Fin <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               id="end_date" 
                               name="end_date" 
                               value="<?= old('end_date', $iteration->end_date) ?>"
                               class="form-input" 
                               required>
                        <div class="form-help">Fecha de finalización de la iteración</div>
                        <?php if (isset($errors['end_date'])): ?>
                            <div class="form-error"><?= $errors['end_date'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Configuración -->
        <div class="form-section">
            <div class="form-section-header">
                <i class="bi bi-gear mr-2"></i>
                Configuración
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="form-group">
                        <label for="status" class="form-label">Estado</label>
                        <select id="status" name="status" class="form-input form-select">
                            <option value="planning" <?= old('status', $iteration->status) === 'planning' ? 'selected' : '' ?>>Planificación</option>
                            <option value="active" <?= old('status', $iteration->status) === 'active' ? 'selected' : '' ?>>Activa</option>
                            <option value="completed" <?= old('status', $iteration->status) === 'completed' ? 'selected' : '' ?>>Completada</option>
                            <option value="cancelled" <?= old('status', $iteration->status) === 'cancelled' ? 'selected' : '' ?>>Cancelada</option>
                        </select>
                        <?php if (isset($errors['status'])): ?>
                            <div class="form-error"><?= $errors['status'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="capacity" class="form-label">Capacidad (horas)</label>
                        <input type="number" 
                               id="capacity" 
                               name="capacity" 
                               value="<?= old('capacity', $iteration->capacity ?? 40) ?>"
                               class="form-input" 
                               min="1" 
                               max="1000">
                        <div class="form-help">Capacidad total de la iteración en horas</div>
                        <?php if (isset($errors['capacity'])): ?>
                            <div class="form-error"><?= $errors['capacity'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label for="goals" class="form-label">Objetivos</label>
                    <textarea id="goals" 
                              name="goals" 
                              class="form-input form-textarea" 
                              placeholder="Lista los objetivos principales de esta iteración..."><?= old('goals', $iteration->goals) ?></textarea>
                    <div class="form-help">Define los objetivos específicos que se deben alcanzar</div>
                    <?php if (isset($errors['goals'])): ?>
                        <div class="form-error"><?= $errors['goals'] ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="flex justify-between pt-6">
            <div>
                <button type="button" 
                        onclick="deleteIteration()" 
                        class="btn btn-danger">
                    <i class="bi bi-trash mr-2"></i>
                    Eliminar Iteración
                </button>
            </div>
            <div class="flex space-x-4">
                <a href="<?= url('/issues/iterations') ?>" class="btn btn-outline">
                    <i class="bi bi-x-circle mr-2"></i>
                    Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle mr-2"></i>
                    Actualizar Iteración
                </button>
            </div>
        </div>
    </form>
</div>
<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validación de fechas
    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');
    
    startDate.addEventListener('change', function() {
        if (this.value && endDate.value && this.value > endDate.value) {
            endDate.value = this.value;
        }
        endDate.min = this.value;
    });
    
    endDate.addEventListener('change', function() {
        if (this.value && startDate.value && this.value < startDate.value) {
            startDate.value = this.value;
        }
    });
    
    // Validación de campos requeridos
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        const projectId = document.getElementById('project_id').value;
        const startDate = document.getElementById('start_date').value;
        const endDate = document.getElementById('end_date').value;
        
        if (!name || !projectId || !startDate || !endDate) {
            e.preventDefault();
            alert('Por favor, completa todos los campos requeridos.');
        }
    });
});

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
</script>
<?php $this->stop(); ?>