<?php
/**
 * Ejemplo de uso del componente de tabla
 * Este archivo muestra cómo usar el componente de tabla en diferentes escenarios
 */

// Ejemplo 1: Tabla simple de usuarios
$usersTableConfig = [
    'id' => 'users-table',
    'selectable' => true,
    'sortable' => true,
    'searchable' => true,
    'filterable' => true,
    'export_enabled' => true,
    'bulk_actions_enabled' => true,
    'pagination' => true,
    'columns' => [
        [
            'key' => 'id',
            'label' => 'ID',
            'sortable' => true,
            'formatter' => 'number'
        ],
        [
            'key' => 'nombre',
            'label' => 'Nombre',
            'sortable' => true
        ],
        [
            'key' => 'email',
            'label' => 'Email',
            'sortable' => true
        ],
        [
            'key' => 'rol',
            'label' => 'Rol',
            'sortable' => true,
            'formatter' => 'badge',
            'badge_class' => 'bg-blue-100 text-blue-800'
        ],
        [
            'key' => 'estado',
            'label' => 'Estado',
            'sortable' => true,
            'formatter' => function($value, $row) {
                $classes = [
                    'activo' => 'bg-green-100 text-green-800',
                    'inactivo' => 'bg-red-100 text-red-800',
                    'suspendido' => 'bg-yellow-100 text-yellow-800'
                ];
                $class = $classes[$value] ?? 'bg-gray-100 text-gray-800';
                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ' . $class . '">' . ucfirst($value) . '</span>';
            }
        ],
        [
            'key' => 'created_at',
            'label' => 'Registrado',
            'sortable' => true,
            'formatter' => 'date'
        ]
    ],
    'filters' => [
        [
            'key' => 'estado',
            'label' => 'Estado',
            'options' => [
                'activo' => 'Activo',
                'inactivo' => 'Inactivo',
                'suspendido' => 'Suspendido'
            ]
        ],
        [
            'key' => 'rol',
            'label' => 'Rol',
            'options' => [
                'usuario' => 'Usuario',
                'moderador' => 'Moderador',
                'administrador' => 'Administrador'
            ]
        ]
    ],
    'actions' => [
        [
            'type' => 'link',
            'title' => 'Ver perfil',
            'icon' => 'bi-eye',
            'class' => 'text-blue-600 hover:text-blue-900',
            'url' => '/users/profiles/{id}'
        ],
        [
            'type' => 'link',
            'title' => 'Editar',
            'icon' => 'bi-pencil',
            'class' => 'text-indigo-600 hover:text-indigo-900',
            'url' => '/users/profiles/{id}/edit'
        ],
        [
            'type' => 'button',
            'title' => 'Cambiar estado',
            'icon' => 'bi-toggle-on',
            'class' => 'text-yellow-600 hover:text-yellow-900',
            'onclick' => 'toggleUserStatus({id}, "{estado}")'
        ],
        [
            'type' => 'button',
            'title' => 'Eliminar',
            'icon' => 'bi-trash',
            'class' => 'text-red-600 hover:text-red-900',
            'onclick' => 'deleteUser({id})'
        ]
    ]
];

// Datos de ejemplo
$usersData = [
    [
        'id' => 1,
        'nombre' => 'Juan Pérez',
        'email' => 'juan@ejemplo.com',
        'rol' => 'administrador',
        'estado' => 'activo',
        'created_at' => '2024-01-15'
    ],
    [
        'id' => 2,
        'nombre' => 'María García',
        'email' => 'maria@ejemplo.com',
        'rol' => 'usuario',
        'estado' => 'activo',
        'created_at' => '2024-01-20'
    ],
    [
        'id' => 3,
        'nombre' => 'Carlos López',
        'email' => 'carlos@ejemplo.com',
        'rol' => 'moderador',
        'estado' => 'inactivo',
        'created_at' => '2024-01-25'
    ]
];

// Paginación de ejemplo
$pagination = [
    'current_page' => 1,
    'total_pages' => 3,
    'previous_url' => '/users?page=1',
    'next_url' => '/users?page=2',
    'page_links' => [
        1 => '/users?page=1',
        2 => '/users?page=2',
        3 => '/users?page=3'
    ]
];

// Opciones del componente
$tableOptions = [
    'csrf_token' => csrf_token(),
    'base_url' => '/users',
    'ajax_url' => '/api/users'
];
?>

<!-- Uso del componente -->
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Ejemplo de Tabla de Usuarios</h1>
    
    <?php include 'table.php'; ?>
</div>

<!-- Ejemplo 2: Tabla simple sin filtros -->
<?php
$simpleTableConfig = [
    'id' => 'simple-table',
    'selectable' => false,
    'sortable' => true,
    'searchable' => false,
    'filterable' => false,
    'export_enabled' => false,
    'bulk_actions_enabled' => false,
    'pagination' => false,
    'size' => 'sm',
    'columns' => [
        [
            'key' => 'producto',
            'label' => 'Producto'
        ],
        [
            'key' => 'precio',
            'label' => 'Precio',
            'formatter' => 'currency'
        ],
        [
            'key' => 'stock',
            'label' => 'Stock',
            'formatter' => 'number'
        ]
    ],
    'actions' => [
        [
            'type' => 'link',
            'title' => 'Editar',
            'icon' => 'bi-pencil',
            'class' => 'text-blue-600 hover:text-blue-900',
            'url' => '/products/{id}/edit'
        ]
    ]
];

$simpleData = [
    [
        'id' => 1,
        'producto' => 'Laptop Dell',
        'precio' => 1200.50,
        'stock' => 15
    ],
    [
        'id' => 2,
        'producto' => 'Mouse Logitech',
        'precio' => 25.99,
        'stock' => 50
    ]
];
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Ejemplo de Tabla Simple</h1>
    
    <?php 
    $config = $simpleTableConfig;
    $data = $simpleData;
    include 'table.php'; 
    ?>
</div>

<!-- Ejemplo 3: Tabla con datos vacíos -->
<?php
$emptyTableConfig = [
    'id' => 'empty-table',
    'selectable' => false,
    'sortable' => false,
    'searchable' => false,
    'filterable' => false,
    'export_enabled' => false,
    'bulk_actions_enabled' => false,
    'pagination' => false,
    'empty_message' => 'No hay productos disponibles en este momento.',
    'empty_icon' => 'bi-box',
    'columns' => [
        [
            'key' => 'nombre',
            'label' => 'Nombre'
        ],
        [
            'key' => 'descripcion',
            'label' => 'Descripción'
        ]
    ]
];

$emptyData = [];
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Ejemplo de Tabla Vacía</h1>
    
    <?php 
    $config = $emptyTableConfig;
    $data = $emptyData;
    include 'table.php'; 
    ?>
</div>

<!-- JavaScript adicional para los ejemplos -->
<script>
// Funciones específicas para los ejemplos
function toggleUserStatus(userId, currentStatus) {
    const newStatus = currentStatus === 'activo' ? 'inactivo' : 'activo';
    const action = newStatus === 'activo' ? 'activar' : 'desactivar';
    
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: `${action.charAt(0).toUpperCase() + action.slice(1)} Usuario`,
            text: `¿Estás seguro de que quieres ${action} este usuario?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, ' + action,
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Aquí iría la lógica para cambiar el estado
                console.log(`Cambiando usuario ${userId} a estado ${newStatus}`);
                showAlert('success', `Usuario ${action}do correctamente.`);
            }
        });
    }
}

function deleteUser(userId) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Eliminar Usuario',
            text: '¿Estás seguro de que quieres eliminar este usuario? Esta acción no se puede deshacer.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#ef4444'
        }).then((result) => {
            if (result.isConfirmed) {
                // Aquí iría la lógica para eliminar
                console.log(`Eliminando usuario ${userId}`);
                showAlert('success', 'Usuario eliminado correctamente.');
            }
        });
    }
}

function showAlert(type, message) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: type,
            title: type === 'error' ? 'Error' : type === 'success' ? 'Éxito' : 'Advertencia',
            text: message,
            confirmButtonText: 'Entendido'
        });
    } else {
        alert(message);
    }
}
</script>
