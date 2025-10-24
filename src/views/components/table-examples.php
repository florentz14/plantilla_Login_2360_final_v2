<?php
/**
 * Ejemplos de uso del componente de tabla genérico
 * Compatible con cualquier módulo del sistema
 */

use App\Helpers\TableHelper;

// =============================================================================
// EJEMPLO 1: Tabla básica para cualquier módulo
// =============================================================================

$basicFields = [
    'id' => 'ID',
    'nombre' => 'Nombre',
    'descripcion' => 'Descripción',
    'activo' => ['label' => 'Estado', 'formatter' => 'boolean'],
    'created_at' => ['label' => 'Creado', 'formatter' => 'date']
];

$basicConfig = TableHelper::moduleTable('mi_modulo', $basicFields, [
    'id' => 'mi-tabla-basica',
    'export_enabled' => true
]);

// =============================================================================
// EJEMPLO 2: Tabla de usuarios con configuración avanzada
// =============================================================================

$usersConfig = TableHelper::usersTable([
    'id' => 'usuarios-admin',
    'filters' => [
        'estado' => [
            'label' => 'Estado',
            'type' => 'select',
            'options' => [
                'activo' => 'Activo',
                'inactivo' => 'Inactivo',
                'suspendido' => 'Suspendido'
            ]
        ],
        'rol' => [
            'label' => 'Rol',
            'type' => 'select',
            'options' => [
                'usuario' => 'Usuario',
                'moderador' => 'Moderador',
                'administrador' => 'Administrador'
            ]
        ]
    ],
    'search_fields' => ['nombre', 'apellido', 'email'],
    'export_filename' => 'usuarios_' . date('Y-m-d')
]);

// =============================================================================
// EJEMPLO 3: Tabla de productos con campos personalizados
// =============================================================================

$productsConfig = TableHelper::productsTable([
    'id' => 'productos-catalogo',
    'columns' => [
        'id' => 'ID',
        'nombre' => 'Producto',
        'precio' => ['label' => 'Precio', 'formatter' => 'currency'],
        'stock' => ['label' => 'Stock', 'formatter' => 'number'],
        'categoria' => [
            'label' => 'Categoría',
            'formatter' => 'badge',
            'badge_class' => 'bg-purple-100 text-purple-800'
        ],
        'activo' => ['label' => 'Estado', 'formatter' => 'boolean'],
        'created_at' => ['label' => 'Creado', 'formatter' => 'date']
    ],
    'filters' => [
        'categoria' => [
            'label' => 'Categoría',
            'type' => 'select',
            'options' => [
                'electronica' => 'Electrónica',
                'ropa' => 'Ropa',
                'hogar' => 'Hogar',
                'deportes' => 'Deportes'
            ]
        ],
        'activo' => [
            'label' => 'Estado',
            'type' => 'select',
            'options' => [
                '1' => 'Activo',
                '0' => 'Inactivo'
            ]
        ]
    ]
]);

// =============================================================================
// EJEMPLO 4: Tabla de órdenes con configuración específica
// =============================================================================

$ordersConfig = TableHelper::ordersTable([
    'id' => 'ordenes-ventas',
    'columns' => [
        'id' => 'Orden #',
        'cliente_nombre' => 'Cliente',
        'total' => ['label' => 'Total', 'formatter' => 'currency'],
        'estado' => [
            'label' => 'Estado',
            'formatter' => function($value, $row) {
                $classes = [
                    'pendiente' => 'bg-yellow-100 text-yellow-800',
                    'procesando' => 'bg-blue-100 text-blue-800',
                    'enviado' => 'bg-purple-100 text-purple-800',
                    'entregado' => 'bg-green-100 text-green-800',
                    'cancelado' => 'bg-red-100 text-red-800'
                ];
                $class = $classes[$value] ?? 'bg-gray-100 text-gray-800';
                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ' . $class . '">' . ucfirst($value) . '</span>';
            }
        ],
        'fecha_orden' => ['label' => 'Fecha', 'formatter' => 'datetime']
    ]
]);

// =============================================================================
// EJEMPLO 5: Tabla de auditoría/logs
// =============================================================================

$auditConfig = TableHelper::auditTable([
    'id' => 'logs-auditoria',
    'selectable' => false,
    'bulk_actions_enabled' => false,
    'export_enabled' => true
]);

// =============================================================================
// EJEMPLO 6: Tabla de configuración
// =============================================================================

$settingsConfig = TableHelper::settingsTable([
    'id' => 'configuracion-sistema',
    'columns' => [
        'key' => 'Clave',
        'value' => 'Valor',
        'description' => 'Descripción',
        'updated_at' => ['label' => 'Actualizado', 'formatter' => 'datetime']
    ]
]);

// =============================================================================
// EJEMPLO 7: Tabla completamente personalizada
// =============================================================================

$customConfig = [
    'id' => 'tabla-personalizada',
    'module' => 'custom',
    'selectable' => true,
    'sortable' => true,
    'searchable' => true,
    'filterable' => true,
    'export_enabled' => true,
    'bulk_actions_enabled' => true,
    'pagination' => true,
    'size' => 'lg',
    'striped' => true,
    'hover' => true,
    'bordered' => true,
    'columns' => [
        [
            'key' => 'id',
            'label' => 'ID',
            'sortable' => true,
            'formatter' => 'number',
            'class' => 'w-20'
        ],
        [
            'key' => 'titulo',
            'label' => 'Título',
            'sortable' => true,
            'formatter' => function($value, $row) {
                return '<strong class="text-gray-900">' . htmlspecialchars($value) . '</strong>';
            }
        ],
        [
            'key' => 'categoria',
            'label' => 'Categoría',
            'formatter' => 'badge',
            'badge_class' => 'bg-blue-100 text-blue-800'
        ],
        [
            'key' => 'fecha',
            'label' => 'Fecha',
            'formatter' => 'date'
        ],
        [
            'key' => 'estado',
            'label' => 'Estado',
            'formatter' => function($value, $row) {
                $icon = $value === 'activo' ? 'bi-check-circle' : 'bi-x-circle';
                $color = $value === 'activo' ? 'text-green-600' : 'text-red-600';
                return '<i class="bi ' . $icon . ' ' . $color . ' mr-2"></i>' . ucfirst($value);
            }
        ]
    ],
    'filters' => [
        [
            'key' => 'categoria',
            'label' => 'Categoría',
            'type' => 'select',
            'options' => [
                'tecnologia' => 'Tecnología',
                'negocios' => 'Negocios',
                'salud' => 'Salud',
                'educacion' => 'Educación'
            ]
        ],
        [
            'key' => 'estado',
            'label' => 'Estado',
            'type' => 'select',
            'options' => [
                'activo' => 'Activo',
                'inactivo' => 'Inactivo'
            ]
        ]
    ],
    'actions' => [
        [
            'type' => 'link',
            'title' => 'Ver detalles',
            'icon' => 'bi-eye',
            'class' => 'text-blue-600 hover:text-blue-900',
            'url' => '/custom/{id}'
        ],
        [
            'type' => 'link',
            'title' => 'Editar',
            'icon' => 'bi-pencil',
            'class' => 'text-indigo-600 hover:text-indigo-900',
            'url' => '/custom/{id}/edit'
        ],
        [
            'type' => 'button',
            'title' => 'Eliminar',
            'icon' => 'bi-trash',
            'class' => 'text-red-600 hover:text-red-900',
            'onclick' => 'deleteCustom({id})'
        ]
    ],
    'bulk_actions' => [
        'activate' => ['label' => 'Activar', 'icon' => 'bi-check-circle'],
        'deactivate' => ['label' => 'Desactivar', 'icon' => 'bi-x-circle'],
        'delete' => ['label' => 'Eliminar', 'icon' => 'bi-trash', 'danger' => true]
    ]
];

// =============================================================================
// EJEMPLO 8: Tabla simple sin funcionalidades avanzadas
// =============================================================================

$simpleConfig = TableHelper::simpleTable([
    'codigo' => 'Código',
    'descripcion' => 'Descripción',
    'precio' => ['label' => 'Precio', 'formatter' => 'currency']
], [
    'id' => 'tabla-simple',
    'size' => 'sm',
    'compact' => true
]);

// =============================================================================
// DATOS DE EJEMPLO
// =============================================================================

$usersData = [
    [
        'id' => 1,
        'nombre' => 'Juan Pérez',
        'apellido' => 'García',
        'email' => 'juan@ejemplo.com',
        'rol' => 'administrador',
        'estado' => 'activo',
        'created_at' => '2024-01-15',
        'ultimo_login' => '2024-01-20 14:30:00'
    ],
    [
        'id' => 2,
        'nombre' => 'María',
        'apellido' => 'López',
        'email' => 'maria@ejemplo.com',
        'rol' => 'usuario',
        'estado' => 'activo',
        'created_at' => '2024-01-16',
        'ultimo_login' => '2024-01-19 09:15:00'
    ]
];

$productsData = [
    [
        'id' => 1,
        'nombre' => 'Laptop Dell',
        'precio' => 1200.50,
        'stock' => 15,
        'categoria' => 'electronica',
        'activo' => 1,
        'created_at' => '2024-01-10'
    ],
    [
        'id' => 2,
        'nombre' => 'Mouse Logitech',
        'precio' => 25.99,
        'stock' => 50,
        'categoria' => 'electronica',
        'activo' => 1,
        'created_at' => '2024-01-12'
    ]
];

$customData = [
    [
        'id' => 1,
        'titulo' => 'Artículo de Tecnología',
        'categoria' => 'tecnologia',
        'fecha' => '2024-01-15',
        'estado' => 'activo'
    ],
    [
        'id' => 2,
        'titulo' => 'Guía de Negocios',
        'categoria' => 'negocios',
        'fecha' => '2024-01-16',
        'estado' => 'inactivo'
    ]
];

// =============================================================================
// PAGINACIÓN DE EJEMPLO
// =============================================================================

$pagination = TableHelper::createPagination(1, 3, '/ejemplo', ['module' => 'test']);

// =============================================================================
// OPCIONES DEL COMPONENTE
// =============================================================================

$tableOptions = TableHelper::createOptions([
    'base_url' => '/ejemplo',
    'ajax_url' => '/api/ejemplo',
    'csrf_token' => csrf_token()
]);

?>

<!-- ============================================================================= -->
<!-- EJEMPLOS DE USO -->
<!-- ============================================================================= -->

<div class="space-y-8 p-6">
    
    <!-- Ejemplo 1: Tabla básica -->
    <div>
        <h2 class="text-2xl font-bold text-gray-900 mb-4">1. Tabla Básica</h2>
        <?php 
        $config = $basicConfig;
        $data = [
            ['id' => 1, 'nombre' => 'Item 1', 'descripcion' => 'Descripción del item 1', 'activo' => 1, 'created_at' => '2024-01-15'],
            ['id' => 2, 'nombre' => 'Item 2', 'descripcion' => 'Descripción del item 2', 'activo' => 0, 'created_at' => '2024-01-16']
        ];
        include 'table.php'; 
        ?>
    </div>

    <!-- Ejemplo 2: Tabla de usuarios -->
    <div>
        <h2 class="text-2xl font-bold text-gray-900 mb-4">2. Tabla de Usuarios</h2>
        <?php 
        $config = $usersConfig;
        $data = $usersData;
        include 'table.php'; 
        ?>
    </div>

    <!-- Ejemplo 3: Tabla de productos -->
    <div>
        <h2 class="text-2xl font-bold text-gray-900 mb-4">3. Tabla de Productos</h2>
        <?php 
        $config = $productsConfig;
        $data = $productsData;
        include 'table.php'; 
        ?>
    </div>

    <!-- Ejemplo 4: Tabla personalizada -->
    <div>
        <h2 class="text-2xl font-bold text-gray-900 mb-4">4. Tabla Personalizada</h2>
        <?php 
        $config = $customConfig;
        $data = $customData;
        include 'table.php'; 
        ?>
    </div>

    <!-- Ejemplo 5: Tabla simple -->
    <div>
        <h2 class="text-2xl font-bold text-gray-900 mb-4">5. Tabla Simple</h2>
        <?php 
        $config = $simpleConfig;
        $data = [
            ['codigo' => 'PROD001', 'descripcion' => 'Producto 1', 'precio' => 100.00],
            ['codigo' => 'PROD002', 'descripcion' => 'Producto 2', 'precio' => 200.00]
        ];
        include 'table.php'; 
        ?>
    </div>

    <!-- Ejemplo 6: Tabla vacía -->
    <div>
        <h2 class="text-2xl font-bold text-gray-900 mb-4">6. Tabla Vacía</h2>
        <?php 
        $config = TableHelper::simpleTable(['campo1' => 'Campo 1', 'campo2' => 'Campo 2'], [
            'id' => 'tabla-vacia',
            'empty_message' => 'No hay datos disponibles en este momento.'
        ]);
        $data = [];
        include 'table.php'; 
        ?>
    </div>

</div>

<!-- JavaScript para los ejemplos -->
<script>
// Funciones de ejemplo para las acciones
function toggleUsersStatus(userId, currentStatus) {
    console.log('Cambiar estado del usuario:', userId, 'de', currentStatus);
    // Tu lógica aquí
}

function deleteUsers(userId) {
    console.log('Eliminar usuario:', userId);
    // Tu lógica aquí
}

function deleteProducts(userId) {
    console.log('Eliminar producto:', userId);
    // Tu lógica aquí
}

function deleteCustom(userId) {
    console.log('Eliminar item personalizado:', userId);
    // Tu lógica aquí
}

function showAlert(type, message) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: type,
            title: type === 'error' ? 'Error' : 'Éxito',
            text: message,
            confirmButtonText: 'Entendido'
        });
    } else {
        alert(message);
    }
}
</script>
