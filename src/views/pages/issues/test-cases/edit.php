<?php
/**
 * Vista de Edición de Caso de Prueba
 * Formulario para editar un caso de prueba existente
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Editar Caso de Prueba',
    'active' => 'issues'
]); ?>

<?php $this->start('styles'); ?>
<style>
/* Estilos para formularios de casos de prueba */
.form-section {
    background: white;
    border-radius: 8px;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
    border: 1px solid #e5e7eb;
}

.form-section-header {
    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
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
    border-color: #8b5cf6;
    box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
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
    background-color: #8b5cf6;
    color: white;
}

.btn-primary:hover {
    background-color: #7c3aed;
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

.testcase-info {
    background: #faf5ff;
    border: 1px solid #e9d5ff;
    border-radius: 6px;
    padding: 1rem;
    margin-bottom: 1.5rem;
}

.testcase-info h3 {
    font-size: 0.875rem;
    font-weight: 600;
    color: #7c3aed;
    margin-bottom: 0.5rem;
}

.testcase-info p {
    font-size: 0.75rem;
    color: #6b21a8;
    margin: 0;
}
</style>
<?php $this->stop(); ?>

<?php $this->start('main_content'); ?>
<div class="p-6">
    <!-- Header -->
    <div class="mb-8 bg-gradient-to-r from-purple-600 to-purple-700 rounded-lg p-6 shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Editar Caso de Prueba</h1>
                <p class="text-purple-100 mt-2">Modifica la información del caso de prueba</p>
                <!-- Breadcrumb Manual -->
                <div class="flex items-center text-sm text-purple-200 mt-4">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Issues', 'url' => '/issues'],
                        ['text' => 'Test Cases', 'url' => '/issues/test-cases'],
                        ['text' => 'Editar', 'url' => null]
                    ]) ?>
                </div>
            </div>
            <a href="<?= url('/issues/test-cases') ?>" class="bg-white hover:bg-gray-100 text-purple-600 px-6 py-3 rounded-lg font-medium flex items-center transition-colors shadow-md">
                <i class="bi bi-arrow-left mr-2"></i>
                Volver a Casos de Prueba
            </a>
        </div>
    </div>

    <!-- Información del Caso de Prueba -->
    <div class="testcase-info">
        <h3>Información del Caso de Prueba</h3>
        <p><strong>ID:</strong> #<?= $testCase->id ?> | <strong>Creado:</strong> <?= date('d/m/Y H:i', strtotime($testCase->created_at)) ?> | <strong>Estado:</strong> <?= e($testCase->status->name ?? 'Sin estado') ?></p>
    </div>

    <!-- Formulario -->
    <form method="POST" action="<?= url('/issues/test-cases/' . $testCase->id) ?>">
        <input type="hidden" name="_method" value="PUT">
        
        <!-- Información Básica -->
        <div class="form-section">
            <div class="form-section-header">
                <i class="bi bi-check-square mr-2"></i>
                Información del Caso de Prueba
            </div>
            <div class="p-6 space-y-6">
                <div class="form-group">
                    <label for="title" class="form-label">
                        Título del Caso de Prueba <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="title" 
                           name="title" 
                           value="<?= old('title', $testCase->title) ?>"
                           class="form-input" 
                           placeholder="Ej: Verificar login con credenciales válidas"
                           required>
                    <div class="form-help">Describe brevemente qué se va a probar</div>
                    <?php if (isset($errors['title'])): ?>
                        <div class="form-error"><?= $errors['title'] ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Descripción</label>
                    <textarea id="description" 
                              name="description" 
                              class="form-input form-textarea" 
                              placeholder="Describe el caso de prueba en detalle..."><?= old('description', $testCase->description) ?></textarea>
                    <div class="form-help">Proporciona una descripción detallada del caso de prueba</div>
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
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="form-group">
                        <label for="status_id" class="form-label">Estado</label>
                        <select id="status_id" name="status_id" class="form-input form-select">
                            <option value="">Selecciona un estado</option>
                            <?php foreach ($statuses as $status): ?>
                                <option value="<?= $status->id ?>" <?= old('status_id', $testCase->status_id) == $status->id ? 'selected' : '' ?>>
                                    <?= e($status->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['status_id'])): ?>
                            <div class="form-error"><?= $errors['status_id'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="priority" class="form-label">Prioridad</label>
                        <select id="priority" name="priority" class="form-input form-select">
                            <option value="low" <?= old('priority', $testCase->priority) === 'low' ? 'selected' : '' ?>>Baja</option>
                            <option value="medium" <?= old('priority', $testCase->priority) === 'medium' ? 'selected' : '' ?>>Media</option>
                            <option value="high" <?= old('priority', $testCase->priority) === 'high' ? 'selected' : '' ?>>Alta</option>
                            <option value="critical" <?= old('priority', $testCase->priority) === 'critical' ? 'selected' : '' ?>>Crítica</option>
                        </select>
                        <?php if (isset($errors['priority'])): ?>
                            <div class="form-error"><?= $errors['priority'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Proyecto -->
        <div class="form-section">
            <div class="form-section-header">
                <i class="bi bi-folder mr-2"></i>
                Proyecto
            </div>
            <div class="p-6 space-y-6">
                <div class="form-group">
                    <label for="project_id" class="form-label">
                        Proyecto <span class="text-red-500">*</span>
                    </label>
                    <select id="project_id" name="project_id" class="form-input form-select" required>
                        <option value="">Selecciona un proyecto</option>
                        <?php foreach ($projects as $project): ?>
                            <option value="<?= $project->id ?>" <?= old('project_id', $testCase->project_id) == $project->id ? 'selected' : '' ?>>
                                <?= e($project->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-help">Proyecto al que pertenece el caso de prueba</div>
                    <?php if (isset($errors['project_id'])): ?>
                        <div class="form-error"><?= $errors['project_id'] ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Pasos del Caso de Prueba -->
        <div class="form-section">
            <div class="form-section-header">
                <i class="bi bi-list-ol mr-2"></i>
                Pasos del Caso de Prueba
            </div>
            <div class="p-6 space-y-6">
                <div class="form-group">
                    <label for="preconditions" class="form-label">Precondiciones</label>
                    <textarea id="preconditions" 
                              name="preconditions" 
                              class="form-input form-textarea" 
                              placeholder="Describe las condiciones previas necesarias para ejecutar el caso de prueba..."><?= old('preconditions', $testCase->preconditions) ?></textarea>
                    <div class="form-help">Condiciones que deben cumplirse antes de ejecutar el caso de prueba</div>
                    <?php if (isset($errors['preconditions'])): ?>
                        <div class="form-error"><?= $errors['preconditions'] ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="steps" class="form-label">Pasos de Ejecución</label>
                    <textarea id="steps" 
                              name="steps" 
                              class="form-input form-textarea" 
                              placeholder="1. Abrir la aplicación&#10;2. Navegar al formulario de login&#10;3. Ingresar credenciales válidas&#10;4. Hacer clic en 'Iniciar Sesión'&#10;5. Verificar que se redirija al dashboard..."><?= old('steps', $testCase->steps) ?></textarea>
                    <div class="form-help">Describe los pasos exactos para ejecutar el caso de prueba</div>
                    <?php if (isset($errors['steps'])): ?>
                        <div class="form-error"><?= $errors['steps'] ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="expected_result" class="form-label">Resultado Esperado</label>
                    <textarea id="expected_result" 
                              name="expected_result" 
                              class="form-input form-textarea" 
                              placeholder="El usuario debe ser autenticado exitosamente y redirigido al dashboard principal..."><?= old('expected_result', $testCase->expected_result) ?></textarea>
                    <div class="form-help">Describe el resultado que se espera obtener</div>
                    <?php if (isset($errors['expected_result'])): ?>
                        <div class="form-error"><?= $errors['expected_result'] ?></div>
                    <?php endif; ?>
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
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="form-group">
                        <label for="estimated_time" class="form-label">Tiempo Estimado (minutos)</label>
                        <input type="number" 
                               id="estimated_time" 
                               name="estimated_time" 
                               value="<?= old('estimated_time', $testCase->estimated_time ?? 15) ?>"
                               class="form-input" 
                               min="1" 
                               max="480">
                        <div class="form-help">Tiempo estimado para ejecutar el caso de prueba</div>
                        <?php if (isset($errors['estimated_time'])): ?>
                            <div class="form-error"><?= $errors['estimated_time'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="test_type" class="form-label">Tipo de Prueba</label>
                        <select id="test_type" name="test_type" class="form-input form-select">
                            <option value="functional" <?= old('test_type', $testCase->test_type) === 'functional' ? 'selected' : '' ?>>Funcional</option>
                            <option value="integration" <?= old('test_type', $testCase->test_type) === 'integration' ? 'selected' : '' ?>>Integración</option>
                            <option value="unit" <?= old('test_type', $testCase->test_type) === 'unit' ? 'selected' : '' ?>>Unidad</option>
                            <option value="regression" <?= old('test_type', $testCase->test_type) === 'regression' ? 'selected' : '' ?>>Regresión</option>
                            <option value="performance" <?= old('test_type', $testCase->test_type) === 'performance' ? 'selected' : '' ?>>Rendimiento</option>
                        </select>
                        <?php if (isset($errors['test_type'])): ?>
                            <div class="form-error"><?= $errors['test_type'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label for="notes" class="form-label">Notas Adicionales</label>
                    <textarea id="notes" 
                              name="notes" 
                              class="form-input form-textarea" 
                              placeholder="Cualquier información adicional relevante para el caso de prueba..."><?= old('notes', $testCase->notes) ?></textarea>
                    <div class="form-help">Información adicional que pueda ser útil para el caso de prueba</div>
                    <?php if (isset($errors['notes'])): ?>
                        <div class="form-error"><?= $errors['notes'] ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="flex justify-between pt-6">
            <div>
                <button type="button" 
                        onclick="deleteTestCase()" 
                        class="btn btn-danger">
                    <i class="bi bi-trash mr-2"></i>
                    Eliminar Caso de Prueba
                </button>
            </div>
            <div class="flex space-x-4">
                <a href="<?= url('/issues/test-cases') ?>" class="btn btn-outline">
                    <i class="bi bi-x-circle mr-2"></i>
                    Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle mr-2"></i>
                    Actualizar Caso de Prueba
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
        const projectId = document.getElementById('project_id').value;
        
        if (!title || !projectId) {
            e.preventDefault();
            alert('Por favor, completa todos los campos requeridos.');
        }
    });
    
    // Validación de tiempo estimado
    const estimatedTime = document.getElementById('estimated_time');
    estimatedTime.addEventListener('change', function() {
        if (this.value < 1) {
            this.value = 1;
        } else if (this.value > 480) {
            this.value = 480;
        }
    });
});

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