<?php
/**
 * Vista de Edición de Proyecto
 * Formulario para editar un proyecto existente
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Editar Proyecto',
    'active' => 'issues'
]); ?>

<?php $this->start('styles'); ?>
<style>
/* Estilos para formularios de proyectos */
.form-section {
    background: white;
    border-radius: 8px;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
    border: 1px solid #e5e7eb;
}

.form-section-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
    min-height: 100px;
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

.project-info {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    padding: 1rem;
    margin-bottom: 1.5rem;
}

.project-info h3 {
    font-size: 0.875rem;
    font-weight: 600;
    color: #475569;
    margin-bottom: 0.5rem;
}

.project-info p {
    font-size: 0.75rem;
    color: #64748b;
    margin: 0;
}
</style>
<?php $this->stop(); ?>

<?php $this->start('main_content'); ?>
<div class="p-6">
    <!-- Header -->
    <div class="mb-8 bg-gradient-to-r from-blue-600 to-indigo-700 rounded-lg p-6 shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Editar Proyecto</h1>
                <p class="text-blue-100 mt-2">Modifica la información del proyecto</p>
                <!-- Breadcrumb Manual -->
                <div class="flex items-center text-sm text-blue-200 mt-4">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Issues', 'url' => '/issues'],
                        ['text' => 'Proyectos', 'url' => '/issues/projects'],
                        ['text' => 'Editar', 'url' => null]
                    ]) ?>
                </div>
            </div>
            <a href="<?= url('/issues/projects') ?>" class="bg-white hover:bg-gray-100 text-blue-600 px-6 py-3 rounded-lg font-medium flex items-center transition-colors shadow-md">
                <i class="bi bi-arrow-left mr-2"></i>
                Volver a Proyectos
            </a>
        </div>
    </div>

    <!-- Información del Proyecto -->
    <div class="project-info">
        <h3>Información del Proyecto</h3>
        <p><strong>Código:</strong> <?= e($project['code'] ?? '') ?> | <strong>Creado:</strong> <?= date('d/m/Y', strtotime($project['created_at'] ?? '')) ?> | <strong>Estado:</strong> <?= ucfirst($project['status'] ?? '') ?></p>
    </div>

    <!-- Formulario -->
    <form method="POST" action="<?= url('/issues/projects/' . $project['id']) ?>">
        <input type="hidden" name="_method" value="PUT">
        
        <!-- Información Básica -->
        <div class="form-section">
            <div class="form-section-header">
                <i class="bi bi-info-circle mr-2"></i>
                Información Básica
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="form-group">
                        <label for="name" class="form-label">
                            Nombre del Proyecto <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="<?= old('name', $project['name'] ?? '') ?>"
                               class="form-input" 
                               placeholder="Ej: Sistema de Gestión de Issues"
                               required>
                        <div class="form-help">Nombre descriptivo del proyecto</div>
                        <?php if (isset($errors['name'])): ?>
                            <div class="form-error"><?= $errors['name'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="code" class="form-label">
                            Código del Proyecto <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="code" 
                               name="code" 
                               value="<?= old('code', $project['code'] ?? '') ?>"
                               class="form-input" 
                               placeholder="Ej: SGI-001"
                               required>
                        <div class="form-help">Código único para identificar el proyecto</div>
                        <?php if (isset($errors['code'])): ?>
                            <div class="form-error"><?= $errors['code'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Descripción</label>
                    <textarea id="description" 
                              name="description" 
                              class="form-input form-textarea" 
                              placeholder="Describe el propósito y objetivos del proyecto..."><?= old('description', $project['description'] ?? '') ?></textarea>
                    <div class="form-help">Descripción detallada del proyecto</div>
                    <?php if (isset($errors['description'])): ?>
                        <div class="form-error"><?= $errors['description'] ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Configuración del Proyecto -->
        <div class="form-section">
            <div class="form-section-header">
                <i class="bi bi-gear mr-2"></i>
                Configuración del Proyecto
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="form-group">
                        <label for="status" class="form-label">Estado</label>
                        <select id="status" name="status" class="form-input form-select">
                            <option value="planning" <?= old('status', $project['status'] ?? '') === 'planning' ? 'selected' : '' ?>>Planificación</option>
                            <option value="active" <?= old('status', $project['status'] ?? '') === 'active' ? 'selected' : '' ?>>Activo</option>
                            <option value="on_hold" <?= old('status', $project['status'] ?? '') === 'on_hold' ? 'selected' : '' ?>>En Pausa</option>
                            <option value="completed" <?= old('status', $project['status'] ?? '') === 'completed' ? 'selected' : '' ?>>Completado</option>
                        </select>
                        <?php if (isset($errors['status'])): ?>
                            <div class="form-error"><?= $errors['status'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="visibility" class="form-label">Visibilidad</label>
                        <select id="visibility" name="visibility" class="form-input form-select">
                            <option value="public" <?= old('visibility', $project['visibility'] ?? '') === 'public' ? 'selected' : '' ?>>Público</option>
                            <option value="private" <?= old('visibility', $project['visibility'] ?? '') === 'private' ? 'selected' : '' ?>>Privado</option>
                            <option value="internal" <?= old('visibility', $project['visibility'] ?? '') === 'internal' ? 'selected' : '' ?>>Interno</option>
                        </select>
                        <?php if (isset($errors['visibility'])): ?>
                            <div class="form-error"><?= $errors['visibility'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="form-group">
                        <label for="start_date" class="form-label">Fecha de Inicio</label>
                        <input type="date" 
                               id="start_date" 
                               name="start_date" 
                               value="<?= old('start_date', $project['start_date'] ?? '') ?>"
                               class="form-input">
                        <div class="form-help">Fecha de inicio del proyecto</div>
                        <?php if (isset($errors['start_date'])): ?>
                            <div class="form-error"><?= $errors['start_date'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="end_date" class="form-label">Fecha de Fin</label>
                        <input type="date" 
                               id="end_date" 
                               name="end_date" 
                               value="<?= old('end_date', $project['end_date'] ?? '') ?>"
                               class="form-input">
                        <div class="form-help">Fecha de finalización del proyecto</div>
                        <?php if (isset($errors['end_date'])): ?>
                            <div class="form-error"><?= $errors['end_date'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- URLs y Enlaces -->
        <div class="form-section">
            <div class="form-section-header">
                <i class="bi bi-link-45deg mr-2"></i>
                URLs y Enlaces
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="form-group">
                        <label for="homepage_url" class="form-label">URL de la Página Principal</label>
                        <input type="url" 
                               id="homepage_url" 
                               name="homepage_url" 
                               value="<?= old('homepage_url', $project['homepage_url'] ?? '') ?>"
                               class="form-input" 
                               placeholder="https://ejemplo.com">
                        <div class="form-help">URL del sitio web del proyecto</div>
                        <?php if (isset($errors['homepage_url'])): ?>
                            <div class="form-error"><?= $errors['homepage_url'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="repo_url" class="form-label">URL del Repositorio</label>
                        <input type="url" 
                               id="repo_url" 
                               name="repo_url" 
                               value="<?= old('repo_url', $project['repo_url'] ?? '') ?>"
                               class="form-input" 
                               placeholder="https://github.com/usuario/proyecto">
                        <div class="form-help">URL del repositorio de código</div>
                        <?php if (isset($errors['repo_url'])): ?>
                            <div class="form-error"><?= $errors['repo_url'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Personalización -->
        <div class="form-section">
            <div class="form-section-header">
                <i class="bi bi-palette mr-2"></i>
                Personalización
            </div>
            <div class="p-6 space-y-6">
                <div class="form-group">
                    <label for="color_hex" class="form-label">Color del Proyecto</label>
                    <div class="flex items-center space-x-4">
                        <input type="color" 
                               id="color_hex" 
                               name="color_hex" 
                               value="<?= old('color_hex', $project['color_hex'] ?? '#3b82f6') ?>"
                               class="w-12 h-10 border border-gray-300 rounded cursor-pointer">
                        <input type="text" 
                               id="color_hex_text" 
                               value="<?= old('color_hex', $project['color_hex'] ?? '#3b82f6') ?>"
                               class="form-input flex-1" 
                               placeholder="#3b82f6"
                               pattern="^#[0-9A-Fa-f]{6}$">
                    </div>
                    <div class="form-help">Color que representará al proyecto</div>
                    <?php if (isset($errors['color_hex'])): ?>
                        <div class="form-error"><?= $errors['color_hex'] ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="default_iteration_len_days" class="form-label">Duración de Iteraciones (días)</label>
                    <input type="number" 
                           id="default_iteration_len_days" 
                           name="default_iteration_len_days" 
                           value="<?= old('default_iteration_len_days', $project['default_iteration_len_days'] ?? 14) ?>"
                           class="form-input" 
                           min="1" 
                           max="365">
                    <div class="form-help">Duración por defecto de las iteraciones en días</div>
                    <?php if (isset($errors['default_iteration_len_days'])): ?>
                        <div class="form-error"><?= $errors['default_iteration_len_days'] ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="flex justify-between pt-6">
            <div>
                <button type="button" 
                        onclick="deleteProject()" 
                        class="btn btn-danger">
                    <i class="bi bi-trash mr-2"></i>
                    Eliminar Proyecto
                </button>
            </div>
            <div class="flex space-x-4">
                <a href="<?= url('/issues/projects') ?>" class="btn btn-outline">
                    <i class="bi bi-x-circle mr-2"></i>
                    Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle mr-2"></i>
                    Actualizar Proyecto
                </button>
            </div>
        </div>
    </form>
</div>
<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sincronizar color picker con input de texto
    const colorPicker = document.getElementById('color_hex');
    const colorText = document.getElementById('color_hex_text');
    
    colorPicker.addEventListener('input', function() {
        colorText.value = this.value;
    });
    
    colorText.addEventListener('input', function() {
        if (this.value.match(/^#[0-9A-Fa-f]{6}$/)) {
            colorPicker.value = this.value;
        }
    });
    
    // Calendarios nativos HTML5
    console.log('Formulario de edición cargado');
});

function deleteProject() {
    if (confirm('¿Estás seguro de que quieres eliminar este proyecto? Esta acción no se puede deshacer.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= url('/issues/projects/' . $project['id']) ?>';
        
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
