<?php
/**
 * Admin Sidebar Management - Edit
 * Vista para editar un menú existente del sidebar
 */

$user = $user ?? null;
$userName = ($user['nombre'] ?? '') . ' ' . ($user['apellido'] ?? '') ?: 'Usuario';

// Configurar variables para el layout
$title = 'Editar Menú - Gestión del Sidebar';

// Configurar breadcrumb
$breadcrumbs = [
    ['title' => 'Dashboard', 'url' => '/dashboard', 'active' => false],
    ['title' => 'Administración', 'url' => '/admin', 'active' => false],
    ['title' => 'Gestión del Sidebar', 'url' => '/admin/sidebar', 'active' => false],
    ['title' => 'Editar Menú', 'url' => "/admin/sidebar/{$menu['id']}/edit", 'active' => true]
];

// Configurar breadcrumb para el layout
$icon = 'bi bi-pencil-square';
$description = "Editando: {$menu['title']}";

// Acciones del header
$actions = [
    [
        'title' => 'Volver',
        'url' => '/admin/sidebar',
        'icon' => 'bi bi-arrow-left',
        'primary' => false
    ],
    [
        'title' => 'Eliminar',
        'url' => '#',
        'icon' => 'bi bi-trash',
        'primary' => false,
        'class' => 'text-red-600 hover:text-red-700',
        'onclick' => "deleteMenu({$menu['id']})"
    ]
];
?>

<?php $this->layout('layouts/main', [
    'title' => $title
]); ?>

<?php $this->start('main_content') ?>
    <!-- Page Header with Breadcrumb -->
    <?php $this->insert('layouts/components/private/breadcrumb', [
        'breadcrumbs' => $breadcrumbs,
        'title' => $title,
        'icon' => $icon,
        'description' => $description,
        'stats' => [],
        'actions' => $actions,
        'showFilter' => false,
        'showExport' => false
    ]) ?>

    <!-- Edit Menu Form -->
    <div class="max-w-4xl mx-auto">
        <form action="/admin/sidebar/<?= $menu['id'] ?>" method="POST" class="space-y-6">
            <input type="hidden" name="_method" value="PUT">
            
            <!-- Basic Information Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-lg font-medium text-gray-900 flex items-center">
                        <i class="bi bi-info-circle text-blue-600 mr-2"></i>
                        Información Básica
                    </h3>
                </div>
                
                <div class="p-6 space-y-6">
                    <!-- Title -->
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                            Título del Menú <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                               placeholder="Ej: Gestión de Usuarios"
                               value="<?= $this->e($menu['title']) ?>">
                        <p class="mt-1 text-sm text-gray-500">El título que aparecerá en el menú del sidebar</p>
                    </div>

                    <!-- Menu ID -->
                    <div>
                        <label for="menu_id" class="block text-sm font-medium text-gray-700 mb-2">
                            ID del Menú <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="menu_id" 
                               name="menu_id" 
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                               placeholder="Ej: user_management"
                               value="<?= $this->e($menu['menu_id']) ?>"
                               onkeyup="this.value = this.value.toLowerCase().replace(/[^a-z0-9_]/g, '')">
                        <p class="mt-1 text-sm text-gray-500">ID único del menú (solo letras, números y guiones bajos)</p>
                    </div>

                    <!-- Parent Menu -->
                    <div>
                        <label for="parent_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Menú Padre
                        </label>
                        <select id="parent_id" 
                                name="parent_id" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                            <option value="">-- Seleccionar menú padre (opcional) --</option>
                            <?php foreach ($parentMenus as $parent): ?>
                                <option value="<?= $parent['id'] ?>" 
                                        <?= $menu['parent_id'] == $parent['id'] ? 'selected' : '' ?>>
                                    <?= $this->e($parent['title']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="mt-1 text-sm text-gray-500">Dejar vacío para crear un menú principal</p>
                    </div>

                    <!-- Icon -->
                    <div>
                        <label for="icon" class="block text-sm font-medium text-gray-700 mb-2">
                            Icono
                        </label>
                        <div class="flex items-center space-x-3">
                            <input type="text" 
                                   id="icon" 
                                   name="icon" 
                                   class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                   placeholder="Ej: bi bi-people"
                                   value="<?= $this->e($menu['icon'] ?? '') ?>">
                            <div id="icon-preview" class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                                <i class="<?= $menu['icon'] ?? 'bi bi-folder' ?> text-gray-400"></i>
                            </div>
                        </div>
                        <p class="mt-1 text-sm text-gray-500">Clase del icono de Bootstrap Icons (ej: bi bi-people)</p>
                    </div>
                </div>
            </div>

            <!-- Navigation Settings Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-lg font-medium text-gray-900 flex items-center">
                        <i class="bi bi-link-45deg text-green-600 mr-2"></i>
                        Configuración de Navegación
                    </h3>
                </div>
                
                <div class="p-6 space-y-6">
                    <!-- URL -->
                    <div>
                        <label for="url" class="block text-sm font-medium text-gray-700 mb-2">
                            URL
                        </label>
                        <input type="text" 
                               id="url" 
                               name="url" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                               placeholder="Ej: /users o https://example.com"
                               value="<?= $this->e($menu['url'] ?? '') ?>">
                        <p class="mt-1 text-sm text-gray-500">URL de destino o # para menús sin enlace</p>
                    </div>

                    <!-- Target -->
                    <div>
                        <label for="target" class="block text-sm font-medium text-gray-700 mb-2">
                            Target
                        </label>
                        <select id="target" 
                                name="target" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                            <option value="_self" <?= ($menu['target'] ?? '_self') == '_self' ? 'selected' : '' ?>>Misma ventana (_self)</option>
                            <option value="_blank" <?= ($menu['target'] ?? '') == '_blank' ? 'selected' : '' ?>>Nueva ventana (_blank)</option>
                            <option value="_parent" <?= ($menu['target'] ?? '') == '_parent' ? 'selected' : '' ?>>Ventana padre (_parent)</option>
                            <option value="_top" <?= ($menu['target'] ?? '') == '_top' ? 'selected' : '' ?>>Ventana superior (_top)</option>
                        </select>
                    </div>

                    <!-- Badge -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="badge" class="block text-sm font-medium text-gray-700 mb-2">
                                Badge
                            </label>
                            <input type="text" 
                                   id="badge" 
                                   name="badge" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                   placeholder="Ej: Nuevo, 5+, Beta"
                                   value="<?= $this->e($menu['badge'] ?? '') ?>">
                        </div>
                        <div>
                            <label for="badge_color" class="block text-sm font-medium text-gray-700 mb-2">
                                Color del Badge
                            </label>
                            <select id="badge_color" 
                                    name="badge_color" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                <option value="primary" <?= ($menu['badge_color'] ?? 'primary') == 'primary' ? 'selected' : '' ?>>Azul (primary)</option>
                                <option value="secondary" <?= ($menu['badge_color'] ?? '') == 'secondary' ? 'selected' : '' ?>>Gris (secondary)</option>
                                <option value="success" <?= ($menu['badge_color'] ?? '') == 'success' ? 'selected' : '' ?>>Verde (success)</option>
                                <option value="warning" <?= ($menu['badge_color'] ?? '') == 'warning' ? 'selected' : '' ?>>Amarillo (warning)</option>
                                <option value="danger" <?= ($menu['badge_color'] ?? '') == 'danger' ? 'selected' : '' ?>>Rojo (danger)</option>
                                <option value="info" <?= ($menu['badge_color'] ?? '') == 'info' ? 'selected' : '' ?>>Cian (info)</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order and Status Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-lg font-medium text-gray-900 flex items-center">
                        <i class="bi bi-gear text-purple-600 mr-2"></i>
                        Orden y Estado
                    </h3>
                </div>
                
                <div class="p-6 space-y-6">
                    <!-- Order -->
                    <div>
                        <label for="order" class="block text-sm font-medium text-gray-700 mb-2">
                            Orden
                        </label>
                        <input type="number" 
                               id="order" 
                               name="order" 
                               min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                               placeholder="0"
                               value="<?= $menu['order'] ?>">
                        <p class="mt-1 text-sm text-gray-500">Orden de aparición en el menú (menor número = más arriba)</p>
                    </div>

                    <!-- Status Toggles -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="flex items-center">
                            <input type="checkbox" 
                                   id="is_active" 
                                   name="is_active" 
                                   value="1"
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                   <?= $menu['is_active'] ? 'checked' : '' ?>>
                            <label for="is_active" class="ml-2 block text-sm text-gray-900">
                                Menú Activo
                            </label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" 
                                   id="is_visible" 
                                   name="is_visible" 
                                   value="1"
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                   <?= $menu['is_visible'] ? 'checked' : '' ?>>
                            <label for="is_visible" class="ml-2 block text-sm text-gray-900">
                                Menú Visible
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Current Permissions Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-lg font-medium text-gray-900 flex items-center">
                        <i class="bi bi-shield-check text-red-600 mr-2"></i>
                        Permisos Actuales
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">Permisos actualmente asignados a este menú</p>
                </div>
                
                <div class="p-6">
                    <?php if (!empty($menuPermissions)): ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                            <?php foreach ($menuPermissions as $permission): ?>
                                <div class="flex items-center p-3 bg-blue-50 rounded-lg">
                                    <i class="bi bi-shield-check text-blue-600 mr-2"></i>
                                    <div>
                                        <div class="font-medium text-blue-900"><?= $this->e($permission) ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8">
                            <i class="bi bi-shield-x text-gray-400 text-4xl mb-2"></i>
                            <p class="text-gray-500">No hay permisos asignados a este menú</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Permissions Management Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-lg font-medium text-gray-900 flex items-center">
                        <i class="bi bi-shield-plus text-green-600 mr-2"></i>
                        Gestionar Permisos
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">Selecciona los permisos necesarios para acceder a este menú</p>
                </div>
                
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <?php foreach ($permissions as $permission): ?>
                            <div class="flex items-start">
                                <input type="checkbox" 
                                       id="permission_<?= $permission['id'] ?>" 
                                       name="permissions[]" 
                                       value="<?= $this->e($permission['codigo']) ?>"
                                       class="h-4 w-4 mt-1 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                       <?= in_array($permission['codigo'], $menuPermissions) ? 'checked' : '' ?>>
                                <label for="permission_<?= $permission['id'] ?>" class="ml-2 block text-sm text-gray-900">
                                    <span class="font-medium"><?= $this->e($permission['codigo']) ?></span>
                                    <br>
                                    <span class="text-gray-500"><?= $this->e($permission['nombre']) ?></span>
                                    <?php if ($permission['modulo']): ?>
                                        <br>
                                        <span class="text-xs text-blue-600"><?= $this->e($permission['modulo']) ?></span>
                                    <?php endif; ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Description Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-lg font-medium text-gray-900 flex items-center">
                        <i class="bi bi-text-paragraph text-gray-600 mr-2"></i>
                        Descripción
                    </h3>
                </div>
                
                <div class="p-6">
                    <textarea id="description" 
                              name="description" 
                              rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                              placeholder="Descripción del menú para documentación interna..."><?= $this->e($menu['description'] ?? '') ?></textarea>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-between">
                <button type="button" 
                        onclick="deleteMenu(<?= $menu['id'] ?>)"
                        class="px-4 py-2 text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition-colors flex items-center">
                    <i class="bi bi-trash mr-2"></i>
                    Eliminar Menú
                </button>
                
                <div class="flex items-center space-x-4">
                    <a href="/admin/sidebar" 
                       class="px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                        Cancelar
                    </a>
                    <button type="submit" 
                            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center">
                        <i class="bi bi-check-lg mr-2"></i>
                        Actualizar Menú
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- JavaScript para funcionalidades interactivas -->
    <script>
        // Icon preview
        document.getElementById('icon').addEventListener('input', function() {
            const preview = document.getElementById('icon-preview');
            const iconClass = this.value || 'bi bi-folder';
            
            preview.innerHTML = `<i class="${iconClass} text-gray-400"></i>`;
        });

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const title = document.getElementById('title').value.trim();
            const menuId = document.getElementById('menu_id').value.trim();
            
            if (!title) {
                e.preventDefault();
                alert('El título es requerido');
                document.getElementById('title').focus();
                return;
            }
            
            if (!menuId) {
                e.preventDefault();
                alert('El ID del menú es requerido');
                document.getElementById('menu_id').focus();
                return;
            }
            
            if (!/^[a-z0-9_]+$/.test(menuId)) {
                e.preventDefault();
                alert('El ID del menú solo puede contener letras minúsculas, números y guiones bajos');
                document.getElementById('menu_id').focus();
                return;
            }
        });

        // Delete menu with confirmation
        function deleteMenu(menuId) {
            if (confirm('¿Estás seguro de que quieres eliminar este menú? Esta acción no se puede deshacer.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/admin/sidebar/${menuId}`;
                
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                
                form.appendChild(methodInput);
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>

<?php $this->stop() ?>
