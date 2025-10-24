<?php
/**
 * Configuraciones predefinidas de breadcrumbs para diferentes secciones
 * Este archivo contiene configuraciones comunes que se pueden reutilizar
 */

// Configuraciones base
$breadcrumbConfigs = [
    // Dashboard
    'dashboard' => [
        'items' => [
            ['label' => 'Dashboard', 'href' => '/dashboard', 'isCurrent' => true]
        ],
        'maxItems' => 5,
        'separator' => 'chevron',
        'animation' => true
    ],
    
    // Administración
    'admin' => [
        'items' => [
            ['label' => 'Dashboard', 'href' => '/dashboard', 'isCurrent' => false],
            ['label' => 'Administración', 'href' => '/admin', 'isCurrent' => true]
        ],
        'maxItems' => 5,
        'separator' => 'chevron',
        'animation' => true
    ],
    
    // Roles
    'roles' => [
        'items' => [
            ['label' => 'Dashboard', 'href' => '/dashboard', 'isCurrent' => false],
            ['label' => 'Administración', 'href' => '/admin', 'isCurrent' => false],
            ['label' => 'Roles', 'href' => '/roles', 'isCurrent' => true]
        ],
        'maxItems' => 5,
        'separator' => 'chevron',
        'animation' => true
    ],
    
    'roles_create' => [
        'items' => [
            ['label' => 'Dashboard', 'href' => '/dashboard', 'isCurrent' => false],
            ['label' => 'Administración', 'href' => '/admin', 'isCurrent' => false],
            ['label' => 'Roles', 'href' => '/roles', 'isCurrent' => false],
            ['label' => 'Crear Rol', 'href' => '/roles/create', 'isCurrent' => true]
        ],
        'maxItems' => 5,
        'separator' => 'chevron',
        'animation' => true
    ],
    
    'roles_edit' => [
        'items' => [
            ['label' => 'Dashboard', 'href' => '/dashboard', 'isCurrent' => false],
            ['label' => 'Administración', 'href' => '/admin', 'isCurrent' => false],
            ['label' => 'Roles', 'href' => '/roles', 'isCurrent' => false],
            ['label' => 'Editar Rol', 'href' => '/roles/edit', 'isCurrent' => true]
        ],
        'maxItems' => 5,
        'separator' => 'chevron',
        'animation' => true
    ],
    
    // Usuarios
    'users' => [
        'items' => [
            ['label' => 'Dashboard', 'href' => '/dashboard', 'isCurrent' => false],
            ['label' => 'Administración', 'href' => '/admin', 'isCurrent' => false],
            ['label' => 'Usuarios', 'href' => '/users', 'isCurrent' => true]
        ],
        'maxItems' => 5,
        'separator' => 'chevron',
        'animation' => true
    ],
    
    'users_create' => [
        'items' => [
            ['label' => 'Dashboard', 'href' => '/dashboard', 'isCurrent' => false],
            ['label' => 'Administración', 'href' => '/admin', 'isCurrent' => false],
            ['label' => 'Usuarios', 'href' => '/users', 'isCurrent' => false],
            ['label' => 'Crear Usuario', 'href' => '/users/create', 'isCurrent' => true]
        ],
        'maxItems' => 5,
        'separator' => 'chevron',
        'animation' => true
    ],
    
    'users_edit' => [
        'items' => [
            ['label' => 'Dashboard', 'href' => '/dashboard', 'isCurrent' => false],
            ['label' => 'Administración', 'href' => '/admin', 'isCurrent' => false],
            ['label' => 'Usuarios', 'href' => '/users', 'isCurrent' => false],
            ['label' => 'Editar Usuario', 'href' => '/users/edit', 'isCurrent' => true]
        ],
        'maxItems' => 5,
        'separator' => 'chevron',
        'animation' => true
    ],
    
    // Configuraciones especiales
    'long_path' => [
        'items' => [
            ['label' => 'Home', 'href' => '/', 'isCurrent' => false],
            ['label' => 'Admin', 'href' => '/admin', 'isCurrent' => false],
            ['label' => 'Users', 'href' => '/admin/users', 'isCurrent' => false],
            ['label' => 'Profile', 'href' => '/admin/users/profile', 'isCurrent' => false],
            ['label' => 'Settings', 'href' => '/admin/users/profile/settings', 'isCurrent' => false],
            ['label' => 'Security', 'href' => '/admin/users/profile/settings/security', 'isCurrent' => true]
        ],
        'maxItems' => 4, // Esto activará el ellipsis
        'separator' => 'chevron',
        'animation' => true
    ]
];

/**
 * Función helper para obtener configuración de breadcrumb
 * 
 * @param string $key Clave de la configuración
 * @param array $customItems Items personalizados (opcional)
 * @return array Configuración del breadcrumb
 */
function getBreadcrumbConfig($key, $customItems = []) {
    global $breadcrumbConfigs;
    
    if (!isset($breadcrumbConfigs[$key])) {
        throw new InvalidArgumentException("Breadcrumb config '{$key}' not found");
    }
    
    $config = $breadcrumbConfigs[$key];
    
    // Si se proporcionan items personalizados, reemplazar los items
    if (!empty($customItems)) {
        $config['items'] = $customItems;
    }
    
    return $config;
}

/**
 * Función helper para generar breadcrumb dinámicamente
 * 
 * @param array $path Array de elementos del path
 * @param string $currentPage Página actual
 * @return array Configuración del breadcrumb
 */
function generateBreadcrumb($path, $currentPage) {
    $items = [];
    
    // Agregar elementos del path
    foreach ($path as $index => $segment) {
        $items[] = [
            'label' => $segment['label'],
            'href' => $segment['href'],
            'isCurrent' => false
        ];
    }
    
    // Agregar página actual
    $items[] = [
        'label' => $currentPage,
        'href' => '#',
        'isCurrent' => true
    ];
    
    return [
        'items' => $items,
        'maxItems' => 5,
        'separator' => 'chevron',
        'animation' => true
    ];
}

// Ejemplo de uso:
/*
// Usar configuración predefinida
$config = getBreadcrumbConfig('roles');

// Usar configuración personalizada
$config = getBreadcrumbConfig('roles', [
    ['label' => 'Dashboard', 'href' => '/dashboard', 'isCurrent' => false],
    ['label' => 'Mi Sección', 'href' => '/mi-seccion', 'isCurrent' => true]
]);

// Generar breadcrumb dinámicamente
$path = [
    ['label' => 'Dashboard', 'href' => '/dashboard'],
    ['label' => 'Admin', 'href' => '/admin'],
    ['label' => 'Roles', 'href' => '/roles']
];
$config = generateBreadcrumb($path, 'Crear Rol');
*/
?>
