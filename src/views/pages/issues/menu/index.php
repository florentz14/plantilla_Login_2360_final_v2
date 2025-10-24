<?php
/**
 * Admin Sidebar Management - Index
 * Vista principal para la gestión del menú del sidebar
 */

$user = $user ?? null;
$userName = ($user['nombre'] ?? '') . ' ' . ($user['apellido'] ?? '') ?: 'Usuario';

// Configurar variables para el layout
$title = 'Gestión del Sidebar - Administración';

// Configurar breadcrumb
$breadcrumbs = [
    ['title' => 'Dashboard', 'url' => '/dashboard', 'active' => false],
    ['title' => 'Administración', 'url' => '/admin', 'active' => false],
    ['title' => 'Gestión del Sidebar', 'url' => '/admin/sidebar', 'active' => true]
];

// Configurar breadcrumb para el layout
$icon = 'bi bi-list-nested';
$description = 'Gestiona las opciones del menú del sidebar y sus permisos';

// Estadísticas para el header
$stats = [
    [
        'icon' => 'bi bi-list',
        'value' => $stats['total_menus'] ?? 0,
        'label' => 'Total Menús',
        'change' => 0
    ],
    [
        'icon' => 'bi bi-folder',
        'value' => $stats['main_menus'] ?? 0,
        'label' => 'Menús Principales',
        'change' => 0
    ],
    [
        'icon' => 'bi bi-folder2-open',
        'value' => $stats['submenus'] ?? 0,
        'label' => 'Submenús',
        'change' => 0
    ]
];

// Acciones del header
$actions = [
    [
        'title' => 'Nuevo Menú',
        'url' => '/admin/sidebar/create',
        'icon' => 'bi bi-plus-lg',
        'primary' => true
    ],
    [
        'title' => 'Gestionar Temas',
        'url' => '/admin/sidebar/themes',
        'icon' => 'bi bi-palette',
        'primary' => false
    ],
    [
        'title' => 'Exportar Config',
        'url' => '/admin/sidebar/export',
        'icon' => 'bi bi-download',
        'primary' => false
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
        'stats' => $stats,
        'actions' => $actions,
        'showFilter' => true,
        'showExport' => true
    ]) ?>

    <!-- Sidebar Management Interface -->
    <div class="space-y-6">
        
        <!-- Controls Bar -->
        <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center space-x-4">
                    <button onclick="toggleAllMenus()" 
                            class="px-3 py-2 text-sm bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-colors">
                        <i class="bi bi-arrows-expand mr-2"></i>
                        Expandir Todo
                    </button>
                    <button onclick="collapseAllMenus()" 
                            class="px-3 py-2 text-sm bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                        <i class="bi bi-arrows-collapse mr-2"></i>
                        Colapsar Todo
                    </button>
                    <button onclick="refreshMenuOrder()" 
                            class="px-3 py-2 text-sm bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition-colors">
                        <i class="bi bi-arrow-clockwise mr-2"></i>
                        Actualizar Orden
                    </button>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-600">Vista:</span>
                    <button onclick="toggleView('tree')" 
                            class="px-3 py-1 text-sm bg-blue-100 text-blue-700 rounded active">
                        <i class="bi bi-diagram-3 mr-1"></i>
                        Árbol
                    </button>
                    <button onclick="toggleView('list')" 
                            class="px-3 py-1 text-sm bg-gray-100 text-gray-700 rounded hover:bg-gray-200">
                        <i class="bi bi-list mr-1"></i>
                        Lista
                    </button>
                </div>
            </div>
        </div>

        <!-- Menu Tree View -->
        <div id="menu-tree-view" class="space-y-2">
            <?php if (!empty($menus)): ?>
                <?php foreach ($menus as $menu): ?>
                    <div class="menu-item bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden" 
                         data-menu-id="<?= $menu['id'] ?>" 
                         data-parent-id="<?= $menu['parent_id'] ?? 'null' ?>">
                        
                        <!-- Main Menu Item -->
                        <div class="p-4 border-b border-gray-100">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <!-- Drag Handle -->
                                    <div class="drag-handle cursor-move text-gray-400 hover:text-gray-600">
                                        <i class="bi bi-grip-vertical"></i>
                                    </div>
                                    
                                    <!-- Menu Icon -->
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <i class="<?= $menu['icon'] ?? 'bi bi-folder' ?> text-blue-600"></i>
                                    </div>
                                    
                                    <!-- Menu Info -->
                                    <div>
                                        <h3 class="font-semibold text-gray-900"><?= $this->e($menu['title']) ?></h3>
                                        <div class="flex items-center space-x-2 text-sm text-gray-500">
                                            <span>ID: <?= $this->e($menu['menu_id']) ?></span>
                                            <span>•</span>
                                            <span>Orden: <?= $menu['order'] ?></span>
                                            <?php if (!empty($menu['url'])): ?>
                                                <span>•</span>
                                                <span>URL: <?= $this->e($menu['url']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Menu Actions -->
                                <div class="flex items-center space-x-2">
                                    <!-- Status Indicators -->
                                    <div class="flex items-center space-x-1">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium <?= $menu['is_active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                            <i class="bi bi-<?= $menu['is_active'] ? 'check-circle' : 'x-circle' ?> mr-1"></i>
                                            <?= $menu['is_active'] ? 'Activo' : 'Inactivo' ?>
                                        </span>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium <?= $menu['is_visible'] ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' ?>">
                                            <i class="bi bi-<?= $menu['is_visible'] ? 'eye' : 'eye-slash' ?> mr-1"></i>
                                            <?= $menu['is_visible'] ? 'Visible' : 'Oculto' ?>
                                        </span>
                                    </div>
                                    
                                    <!-- Permissions Count -->
                                    <?php if (!empty($menu['permissions'])): ?>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                            <i class="bi bi-shield-check mr-1"></i>
                                            <?= count($menu['permissions']) ?> permisos
                                        </span>
                                    <?php endif; ?>
                                    
                                    <!-- Action Buttons -->
                                    <div class="flex items-center space-x-1">
                                        <button onclick="toggleMenuStatus(<?= $menu['id'] ?>, 'visibility')" 
                                                class="p-2 text-gray-400 hover:text-blue-600 transition-colors"
                                                title="<?= $menu['is_visible'] ? 'Ocultar menú' : 'Mostrar menú' ?>">
                                            <i class="bi bi-<?= $menu['is_visible'] ? 'eye' : 'eye-slash' ?>"></i>
                                        </button>
                                        <button onclick="toggleMenuStatus(<?= $menu['id'] ?>, 'active')" 
                                                class="p-2 text-gray-400 hover:text-<?= $menu['is_active'] ? 'red' : 'green' ?>-600 transition-colors"
                                                title="<?= $menu['is_active'] ? 'Desactivar menú' : 'Activar menú' ?>">
                                            <i class="bi bi-<?= $menu['is_active'] ? 'pause' : 'play' ?>"></i>
                                        </button>
                                        <a href="/admin/sidebar/<?= $menu['id'] ?>/edit" 
                                           class="p-2 text-gray-400 hover:text-blue-600 transition-colors"
                                           title="Editar menú">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button onclick="deleteMenu(<?= $menu['id'] ?>)" 
                                                class="p-2 text-gray-400 hover:text-red-600 transition-colors"
                                                title="Eliminar menú">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Submenus -->
                        <?php if (!empty($menu['submenus'])): ?>
                            <div class="submenus bg-gray-50 border-t border-gray-100">
                                <?php foreach ($menu['submenus'] as $submenu): ?>
                                    <div class="submenu-item p-4 border-b border-gray-200 last:border-b-0" 
                                         data-menu-id="<?= $submenu['id'] ?>" 
                                         data-parent-id="<?= $submenu['parent_id'] ?>">
                                        
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center space-x-3 ml-8">
                                                <!-- Submenu Icon -->
                                                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                                                    <i class="<?= $submenu['icon'] ?? 'bi bi-file' ?> text-green-600 text-sm"></i>
                                                </div>
                                                
                                                <!-- Submenu Info -->
                                                <div>
                                                    <h4 class="font-medium text-gray-800"><?= $this->e($submenu['title']) ?></h4>
                                                    <div class="flex items-center space-x-2 text-sm text-gray-500">
                                                        <span>ID: <?= $this->e($submenu['menu_id']) ?></span>
                                                        <span>•</span>
                                                        <span>Orden: <?= $submenu['order'] ?></span>
                                                        <?php if (!empty($submenu['url'])): ?>
                                                            <span>•</span>
                                                            <span>URL: <?= $this->e($submenu['url']) ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Submenu Actions -->
                                            <div class="flex items-center space-x-2">
                                                <!-- Status Indicators -->
                                                <div class="flex items-center space-x-1">
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium <?= $submenu['is_active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                                        <?= $submenu['is_active'] ? 'Activo' : 'Inactivo' ?>
                                                    </span>
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium <?= $submenu['is_visible'] ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' ?>">
                                                        <?= $submenu['is_visible'] ? 'Visible' : 'Oculto' ?>
                                                    </span>
                                                </div>
                                                
                                                <!-- Permissions Count -->
                                                <?php if (!empty($submenu['permissions'])): ?>
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                        <i class="bi bi-shield-check mr-1"></i>
                                                        <?= count($submenu['permissions']) ?>
                                                    </span>
                                                <?php endif; ?>
                                                
                                                <!-- Action Buttons -->
                                                <div class="flex items-center space-x-1">
                                                    <button onclick="toggleMenuStatus(<?= $submenu['id'] ?>, 'visibility')" 
                                                            class="p-2 text-gray-400 hover:text-blue-600 transition-colors">
                                                        <i class="bi bi-<?= $submenu['is_visible'] ? 'eye' : 'eye-slash' ?>"></i>
                                                    </button>
                                                    <button onclick="toggleMenuStatus(<?= $submenu['id'] ?>, 'active')" 
                                                            class="p-2 text-gray-400 hover:text-<?= $submenu['is_active'] ? 'red' : 'green' ?>-600 transition-colors">
                                                        <i class="bi bi-<?= $submenu['is_active'] ? 'pause' : 'play' ?>"></i>
                                                    </button>
                                                    <a href="/admin/sidebar/<?= $submenu['id'] ?>/edit" 
                                                       class="p-2 text-gray-400 hover:text-blue-600 transition-colors">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <button onclick="deleteMenu(<?= $submenu['id'] ?>)" 
                                                            class="p-2 text-gray-400 hover:text-red-600 transition-colors">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Empty State -->
                <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="bi bi-list-nested text-2xl text-gray-400"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No hay menús configurados</h3>
                    <p class="text-gray-500 mb-6">Comienza creando tu primer menú del sidebar</p>
                    <a href="/admin/sidebar/create" 
                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="bi bi-plus-lg mr-2"></i>
                        Crear Primer Menú
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- JavaScript para funcionalidades interactivas -->
    <script>
        // Toggle menu status (visibility/active)
        function toggleMenuStatus(menuId, type) {
            const endpoint = `/admin/sidebar/${menuId}/toggle-${type}`;
            
            fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Recargar la página para mostrar cambios
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al actualizar el menú');
            });
        }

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

        // Toggle all menus visibility
        function toggleAllMenus() {
            // Implementar lógica para expandir todos los menús
            console.log('Expandir todos los menús');
        }

        // Collapse all menus
        function collapseAllMenus() {
            // Implementar lógica para colapsar todos los menús
            console.log('Colapsar todos los menús');
        }

        // Refresh menu order
        function refreshMenuOrder() {
            location.reload();
        }

        // Toggle view mode
        function toggleView(mode) {
            // Implementar cambio entre vista de árbol y lista
            console.log('Cambiar a vista:', mode);
        }
    </script>

<?php $this->stop() ?>
