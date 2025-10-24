<?php
/**
 * Admin Sidebar Themes Management
 * Vista para la gestión de temas personalizados del sidebar
 */

$user = $user ?? null;
$userName = ($user['nombre'] ?? '') . ' ' . ($user['apellido'] ?? '') ?: 'Usuario';

// Configurar variables para el layout
$title = 'Temas del Sidebar - Administración';

// Configurar breadcrumb
$breadcrumbs = [
    ['title' => 'Dashboard', 'url' => '/dashboard', 'active' => false],
    ['title' => 'Administración', 'url' => '/admin', 'active' => false],
    ['title' => 'Gestión del Sidebar', 'url' => '/admin/sidebar', 'active' => false],
    ['title' => 'Temas', 'url' => '/admin/sidebar/themes', 'active' => true]
];

// Configurar breadcrumb para el layout
$icon = 'bi bi-palette';
$description = 'Gestiona los temas personalizados del sidebar';

// Estadísticas para el header
$stats = [
    [
        'icon' => 'bi bi-palette',
        'value' => count($availableThemes),
        'label' => 'Temas Disponibles',
        'change' => 0
    ],
    [
        'icon' => 'bi bi-people',
        'value' => $themeStats['total_users'] ?? 0,
        'label' => 'Usuarios Totales',
        'change' => 0
    ],
    [
        'icon' => 'bi bi-star',
        'value' => $themeStats['most_popular'] ?? 'default',
        'label' => 'Más Popular',
        'change' => 0
    ]
];

// Acciones del header
$actions = [
    [
        'title' => 'Volver al Sidebar',
        'url' => '/admin/sidebar',
        'icon' => 'bi bi-arrow-left',
        'primary' => false
    ],
    [
        'title' => 'Exportar Temas',
        'url' => '/admin/sidebar/themes/export',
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
        'showFilter' => false,
        'showExport' => false
    ]) ?>

    <!-- Theme Management Interface -->
    <div class="space-y-6">
        
        <!-- Current Theme Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h3 class="text-lg font-medium text-gray-900 flex items-center">
                    <i class="bi bi-palette text-purple-600 mr-2"></i>
                    Tema Actual
                </h3>
            </div>
            
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 rounded-lg border-2 border-gray-200 flex items-center justify-center" 
                             id="current-theme-preview"
                             style="background: <?= getSidebarThemeConfig($currentTheme)['background'] ?>">
                            <i class="bi bi-sidebar text-white text-xl"></i>
                        </div>
                        <div>
                            <h4 class="text-xl font-semibold text-gray-900">
                                <?= getSidebarThemeConfig($currentTheme)['name'] ?>
                            </h4>
                            <p class="text-gray-500">
                                <?= getSidebarThemeConfig($currentTheme)['description'] ?>
                            </p>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="bi bi-check-circle mr-1"></i>
                                Activo
                            </span>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-2">
                        <button onclick="resetTheme()" 
                                class="px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                            <i class="bi bi-arrow-clockwise mr-2"></i>
                            Resetear
                        </button>
                        <button onclick="previewTheme('<?= $currentTheme ?>')" 
                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="bi bi-eye mr-2"></i>
                            Preview
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Available Themes Grid -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h3 class="text-lg font-medium text-gray-900 flex items-center">
                    <i class="bi bi-grid text-blue-600 mr-2"></i>
                    Temas Disponibles
                </h3>
                <p class="mt-1 text-sm text-gray-500">Selecciona un tema para aplicarlo al sidebar</p>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    <?php foreach ($availableThemes as $themeId => $theme): ?>
                        <div class="theme-card group relative border-2 rounded-lg overflow-hidden transition-all duration-200 hover:shadow-lg <?= $themeId === $currentTheme ? 'border-blue-500 ring-2 ring-blue-200' : 'border-gray-200 hover:border-gray-300' ?>">
                            
                            <!-- Theme Preview -->
                            <div class="h-24 w-full flex items-center justify-center relative" 
                                 style="background: <?= $theme['background'] ?>">
                                <i class="bi bi-sidebar text-white text-2xl"></i>
                                
                                <!-- Active Indicator -->
                                <?php if ($themeId === $currentTheme): ?>
                                    <div class="absolute top-2 right-2 w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                                        <i class="bi bi-check text-white text-sm"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Theme Info -->
                            <div class="p-4">
                                <h4 class="font-semibold text-gray-900 mb-1"><?= $theme['name'] ?></h4>
                                <p class="text-sm text-gray-500 mb-3"><?= $theme['description'] ?></p>
                                
                                <!-- Theme Actions -->
                                <div class="flex items-center space-x-2">
                                    <?php if ($themeId === $currentTheme): ?>
                                        <span class="flex-1 text-center px-3 py-1 bg-green-100 text-green-800 rounded text-sm font-medium">
                                            <i class="bi bi-check-circle mr-1"></i>
                                            Activo
                                        </span>
                                    <?php else: ?>
                                        <button onclick="changeTheme('<?= $themeId ?>')" 
                                                class="flex-1 px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors text-sm font-medium">
                                            <i class="bi bi-palette mr-1"></i>
                                            Aplicar
                                        </button>
                                    <?php endif; ?>
                                    
                                    <button onclick="previewTheme('<?= $themeId ?>')" 
                                            class="px-3 py-1 text-gray-600 bg-gray-100 rounded hover:bg-gray-200 transition-colors">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Theme Statistics -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h3 class="text-lg font-medium text-gray-900 flex items-center">
                    <i class="bi bi-graph-up text-green-600 mr-2"></i>
                    Estadísticas de Uso
                </h3>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Most Popular Theme -->
                    <div class="text-center">
                        <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="bi bi-trophy text-yellow-600 text-2xl"></i>
                        </div>
                        <h4 class="font-semibold text-gray-900">Más Popular</h4>
                        <p class="text-2xl font-bold text-yellow-600"><?= ucfirst($themeStats['most_popular']) ?></p>
                        <p class="text-sm text-gray-500">Tema favorito de los usuarios</p>
                    </div>
                    
                    <!-- Total Users -->
                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="bi bi-people text-blue-600 text-2xl"></i>
                        </div>
                        <h4 class="font-semibold text-gray-900">Usuarios Totales</h4>
                        <p class="text-2xl font-bold text-blue-600"><?= $themeStats['total_users'] ?></p>
                        <p class="text-sm text-gray-500">Usuarios registrados</p>
                    </div>
                    
                    <!-- Least Popular Theme -->
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="bi bi-emoji-frown text-gray-600 text-2xl"></i>
                        </div>
                        <h4 class="font-semibold text-gray-900">Menos Popular</h4>
                        <p class="text-2xl font-bold text-gray-600"><?= ucfirst($themeStats['least_popular']) ?></p>
                        <p class="text-sm text-gray-500">Tema menos usado</p>
                    </div>
                </div>
                
                <!-- Theme Usage Chart -->
                <div class="mt-8">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Distribución de Temas</h4>
                    <div class="space-y-3">
                        <?php foreach ($themeStats['theme_usage'] as $themeName => $usage): ?>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-4 h-4 rounded" 
                                         style="background: <?= getSidebarThemeConfig($themeName)['background'] ?>"></div>
                                    <span class="font-medium text-gray-900"><?= ucfirst($themeName) ?></span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <div class="w-32 bg-gray-200 rounded-full h-2">
                                        <div class="bg-blue-600 h-2 rounded-full" 
                                             style="width: <?= ($usage / $themeStats['total_users']) * 100 ?>%"></div>
                                    </div>
                                    <span class="text-sm text-gray-600 w-8"><?= $usage ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Custom Theme Creator (Future Feature) -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h3 class="text-lg font-medium text-gray-900 flex items-center">
                    <i class="bi bi-plus-circle text-purple-600 mr-2"></i>
                    Creador de Temas Personalizados
                </h3>
                <p class="mt-1 text-sm text-gray-500">Crea tus propios temas personalizados (Próximamente)</p>
            </div>
            
            <div class="p-6">
                <div class="text-center py-12">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="bi bi-tools text-gray-400 text-2xl"></i>
                    </div>
                    <h4 class="text-lg font-medium text-gray-900 mb-2">En Desarrollo</h4>
                    <p class="text-gray-500 mb-6">La funcionalidad para crear temas personalizados estará disponible pronto.</p>
                    <button disabled class="px-6 py-2 bg-gray-300 text-gray-500 rounded-lg cursor-not-allowed">
                        <i class="bi bi-lock mr-2"></i>
                        Próximamente
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Theme Preview Modal -->
    <div id="theme-preview-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex items-center justify-between">
                    <h3 class="text-lg font-medium text-gray-900">Preview del Tema</h3>
                    <button onclick="closePreview()" class="text-gray-400 hover:text-gray-600">
                        <i class="bi bi-x-lg text-xl"></i>
                    </button>
                </div>
                
                <div class="p-6 overflow-y-auto max-h-[calc(90vh-120px)]">
                    <div id="theme-preview-content">
                        <!-- Preview content will be loaded here -->
                    </div>
                </div>
                
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex items-center justify-end space-x-3">
                    <button onclick="closePreview()" 
                            class="px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                        Cerrar
                    </button>
                    <button id="apply-theme-btn" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        Aplicar Tema
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript para funcionalidades de temas -->
    <script>
        let currentPreviewTheme = null;

        // Cambiar tema
        function changeTheme(themeId) {
            fetch('/admin/sidebar/themes/change', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ theme: themeId })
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
                alert('Error al cambiar el tema');
            });
        }

        // Resetear tema
        function resetTheme() {
            if (confirm('¿Estás seguro de que quieres resetear el tema al tema por defecto?')) {
                fetch('/admin/sidebar/themes/reset', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al resetear el tema');
                });
            }
        }

        // Preview de tema
        function previewTheme(themeId) {
            currentPreviewTheme = themeId;
            
            fetch('/admin/sidebar/themes/preview', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ theme: themeId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showPreview(data.config, data.css);
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al cargar el preview');
            });
        }

        // Mostrar preview
        function showPreview(themeConfig, css) {
            const modal = document.getElementById('theme-preview-modal');
            const content = document.getElementById('theme-preview-content');
            
            content.innerHTML = `
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-3">Información del Tema</h4>
                            <div class="space-y-2">
                                <div><span class="font-medium">Nombre:</span> ${themeConfig.name}</div>
                                <div><span class="font-medium">Descripción:</span> ${themeConfig.description}</div>
                            </div>
                        </div>
                        
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-3">Preview</h4>
                            <div class="border rounded-lg p-4" style="background: ${themeConfig.background}">
                                <div class="flex items-center space-x-3">
                                    <i class="bi bi-sidebar text-white text-xl"></i>
                                    <span class="text-white font-medium">Sidebar Preview</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3">CSS Generado</h4>
                        <pre class="bg-gray-100 p-4 rounded-lg text-sm overflow-x-auto"><code>${css}</code></pre>
                    </div>
                </div>
            `;
            
            modal.classList.remove('hidden');
        }

        // Cerrar preview
        function closePreview() {
            document.getElementById('theme-preview-modal').classList.add('hidden');
            currentPreviewTheme = null;
        }

        // Aplicar tema desde preview
        document.getElementById('apply-theme-btn').addEventListener('click', function() {
            if (currentPreviewTheme) {
                changeTheme(currentPreviewTheme);
            }
        });

        // Cerrar modal con Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closePreview();
            }
        });
    </script>

<?php $this->stop() ?>
