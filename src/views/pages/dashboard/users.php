<?php
/**
 * Dashboard Users
 * Vista de dashboard para gestión y estadísticas de usuarios
 */

$user = $user ?? null;
$userName = ($user['nombre'] ?? '') . ' ' . ($user['apellido'] ?? '') ?: 'Usuario';

// Configurar variables para el layout
$title = 'Dashboard de Usuarios - Sistema';

// Configurar breadcrumb
$breadcrumbs = [
    ['title' => 'Dashboard', 'url' => '/dashboard', 'active' => false],
    ['title' => 'Usuarios', 'url' => '/dashboard/users', 'active' => true]
];

// Configurar breadcrumb para el layout
$icon = 'bi bi-people-fill';
$description = 'Estadísticas y gestión de usuarios del sistema';

// Estadísticas de usuarios
$stats = [
    [
        'icon' => 'bi bi-people',
        'value' => '2,847',
        'label' => 'Total Usuarios',
        'change' => 23
    ],
    [
        'icon' => 'bi bi-person-check',
        'value' => '1,234',
        'label' => 'Usuarios Activos',
        'change' => 12
    ],
    [
        'icon' => 'bi bi-person-plus',
        'value' => '45',
        'label' => 'Nuevos Hoy',
        'change' => 8
    ]
];

// Acciones del dashboard de usuarios
$actions = [
    [
        'title' => 'Nuevo Usuario',
        'url' => '/users/create',
        'icon' => 'bi bi-person-plus',
        'primary' => true
    ],
    [
        'title' => 'Exportar Lista',
        'url' => '/dashboard/users/export',
        'icon' => 'bi bi-download',
        'primary' => false
    ]
];
?>

<?php $this->layout('layouts/main', [
    'title' => $title
]); ?>

<?php $this->start('main_content') ?>

    <!-- Breadcrumb Bar -->
    <div class="bg-white/95 backdrop-blur-sm border border-gray-200 rounded-lg shadow-sm p-4 mb-6">
        <div class="flex items-center text-sm">
            <?= breadcrumb_bar([
                ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                ['text' => 'Usuarios', 'url' => null]
            ]) ?>
        </div>
    </div>

        <!-- Mensaje Informativo -->
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-lg p-6 mb-8">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-people-fill text-blue-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-blue-900 mb-2">Dashboard de Gestión de Usuarios</h3>
                <p class="text-blue-700 mb-3">
                    Gestiona y monitorea todos los usuarios del sistema. Visualiza estadísticas en tiempo real, 
                    actividad de usuarios, distribución por roles y métricas de crecimiento. Los datos se actualizan automáticamente.
                </p>
                <div class="flex items-center text-sm text-blue-600">
                    <i class="bi bi-clock mr-2"></i>
                    <span>Última actualización: <span id="last-update"><?= date('H:i:s') ?></span></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Metrics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Usuarios -->
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-blue-500 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-people text-xl text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Total</h3>
                    <p class="text-2xl font-bold text-blue-600">2,847</p>
                    <p class="text-sm text-gray-500">+23 este mes</p>
                </div>
            </div>
        </div>

        <!-- Usuarios Activos -->
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-green-500 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-person-check text-xl text-green-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Activos</h3>
                    <p class="text-2xl font-bold text-green-600">1,234</p>
                    <p class="text-sm text-gray-500">43% del total</p>
                </div>
            </div>
        </div>

        <!-- Nuevos Usuarios -->
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-purple-500 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-person-plus text-xl text-purple-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Nuevos</h3>
                    <p class="text-2xl font-bold text-purple-600">45</p>
                    <p class="text-sm text-gray-500">Hoy</p>
                </div>
            </div>
        </div>

        <!-- Usuarios Premium -->
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-yellow-500 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-star text-xl text-yellow-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Premium</h3>
                    <p class="text-2xl font-bold text-yellow-600">342</p>
                    <p class="text-sm text-gray-500">12% del total</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección de Usuarios Recientes y Estadísticas -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Usuarios Recientes -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                <i class="bi bi-clock-history text-blue-600 mr-2"></i>
                Usuarios Recientes
            </h2>
            <div class="space-y-4">
                <div class="flex items-center space-x-3 p-3 bg-green-50 rounded-lg border-l-4 border-green-500">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-person-plus text-green-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Juan Pérez</p>
                        <p class="text-xs text-gray-500">Registrado hace 2 horas</p>
                    </div>
                    <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">Nuevo</span>
                </div>
                <div class="flex items-center space-x-3 p-3 bg-blue-50 rounded-lg border-l-4 border-blue-500">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-person-check text-blue-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">María García</p>
                        <p class="text-xs text-gray-500">Última actividad: hace 15 min</p>
                    </div>
                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">Activo</span>
                </div>
                <div class="flex items-center space-x-3 p-3 bg-purple-50 rounded-lg border-l-4 border-purple-500">
                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-star text-purple-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Carlos López</p>
                        <p class="text-xs text-gray-500">Actualizado hace 1 hora</p>
                    </div>
                    <span class="text-xs bg-purple-100 text-purple-800 px-2 py-1 rounded-full">Premium</span>
                </div>
                <div class="flex items-center space-x-3 p-3 bg-yellow-50 rounded-lg border-l-4 border-yellow-500">
                    <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-person text-yellow-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Ana Martínez</p>
                        <p class="text-xs text-gray-500">Última actividad: ayer</p>
                    </div>
                    <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full">Inactivo</span>
                </div>
            </div>
        </div>

        <!-- Estadísticas de Registro -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                <i class="bi bi-graph-up text-green-600 mr-2"></i>
                Estadísticas de Registro
            </h2>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Registros esta semana</span>
                    <span class="font-semibold text-blue-600">234</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Tasa de conversión</span>
                    <span class="font-semibold text-green-600">12.5%</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Usuarios verificados</span>
                    <span class="font-semibold text-purple-600">89%</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Retención 30 días</span>
                    <span class="font-semibold text-yellow-600">78%</span>
                </div>
            </div>
        </div>
    </div>


    <!-- Resumen de Actividad de Usuarios -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
            <i class="bi bi-activity text-green-600 mr-2"></i>
            Actividad de Usuarios
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="bi bi-box-arrow-in-right text-2xl text-blue-600"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">1,247</h3>
                <p class="text-sm text-gray-500">Logins Hoy</p>
                <p class="text-xs text-blue-600 mt-1">+15% vs ayer</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="bi bi-clock text-2xl text-green-600"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">23m</h3>
                <p class="text-sm text-gray-500">Tiempo Promedio</p>
                <p class="text-xs text-green-600 mt-1">+8% vs ayer</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="bi bi-eye text-2xl text-purple-600"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">4.2</h3>
                <p class="text-sm text-gray-500">Páginas por Sesión</p>
                <p class="text-xs text-purple-600 mt-1">+12% vs ayer</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="bi bi-arrow-repeat text-2xl text-yellow-600"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">67%</h3>
                <p class="text-sm text-gray-500">Usuarios Recurrentes</p>
                <p class="text-xs text-yellow-600 mt-1">+5% vs ayer</p>
            </div>
        </div>
    </div>


<?php $this->stop() ?>
 