<?php
/**
 * Vista de Creación de Proyecto
 * Formulario para crear un nuevo proyecto
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Crear Proyecto',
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
</style>
<?php $this->stop(); ?>

<?php $this->start('main_content'); ?>
<div class="p-6">
    <!-- Header -->
    <div class="mb-8 bg-gradient-to-r from-blue-600 to-indigo-700 rounded-lg p-6 shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Crear Proyecto</h1>
                <p class="text-blue-100 mt-2">Completa la información para crear un nuevo proyecto</p>
            </div>
            <a href="<?= url('/issues/projects') ?>" class="bg-white hover:bg-gray-100 text-blue-600 px-6 py-3 rounded-lg font-medium flex items-center transition-colors shadow-md">
                <i class="bi bi-arrow-left mr-2"></i>
                Volver a Proyectos
            </a>
        </div>
        
        <!-- Breadcrumb Manual -->
        <div class="flex items-center text-sm text-blue-200 mt-4">
            <?= breadcrumb_manual([
                ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                ['text' => 'Issues', 'url' => '/issues'],
                ['text' => 'Proyectos', 'url' => '/issues/projects'],
                ['text' => 'Crear', 'url' => null]
            ]) ?>
        </div>
    </div>

    <!-- Formulario -->
    <form method="POST" action="<?= url('/issues/projects') ?>" class="space-y-8">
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
                               value="<?= old('name') ?>"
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
                               value="<?= old('code') ?>"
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
                              placeholder="Describe el propósito y objetivos del proyecto..."><?= old('description') ?></textarea>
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
                            <option value="planning" <?= old('status') === 'planning' ? 'selected' : '' ?>>Planificación</option>
                            <option value="active" <?= old('status') === 'active' ? 'selected' : '' ?>>Activo</option>
                            <option value="on_hold" <?= old('status') === 'on_hold' ? 'selected' : '' ?>>En Pausa</option>
                            <option value="completed" <?= old('status') === 'completed' ? 'selected' : '' ?>>Completado</option>
                        </select>
                        <?php if (isset($errors['status'])): ?>
                            <div class="form-error"><?= $errors['status'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="visibility" class="form-label">Visibilidad</label>
                        <select id="visibility" name="visibility" class="form-input form-select">
                            <option value="public" <?= old('visibility') === 'public' ? 'selected' : '' ?>>Público</option>
                            <option value="private" <?= old('visibility') === 'private' ? 'selected' : '' ?>>Privado</option>
                            <option value="internal" <?= old('visibility') === 'internal' ? 'selected' : '' ?>>Interno</option>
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
                               value="<?= old('start_date') ?>"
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
                               value="<?= old('end_date') ?>"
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
                               value="<?= old('homepage_url') ?>"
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
                               value="<?= old('repo_url') ?>"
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
                               value="<?= old('color_hex', '#3b82f6') ?>"
                               class="w-12 h-10 border border-gray-300 rounded cursor-pointer">
                        <input type="text" 
                               id="color_hex_text" 
                               value="<?= old('color_hex', '#3b82f6') ?>"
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
                           value="<?= old('default_iteration_len_days', 14) ?>"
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
        <div class="flex justify-end space-x-4 pt-6">
            <a href="<?= url('/issues/projects') ?>" class="btn btn-outline">
                <i class="bi bi-x-circle mr-2"></i>
                Cancelar
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle mr-2"></i>
                Crear Proyecto
            </button>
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
    console.log('Formulario de creación cargado');
});
</script>
<?php $this->stop(); ?>
