<?php
/**
 * Dashboard Index
 * Vista de índice del dashboard con breadcrumb integrado
 */

$user = $user ?? null;
$userName = ($user['nombre'] ?? '') . ' ' . ($user['apellido'] ?? '') ?: 'Usuario';

// Configurar variables para el layout
$title = 'Panel de Control - Dashboard';

// Configurar breadcrumb
$breadcrumbs = [
    ['title' => 'Dashboard', 'url' => '/', 'active' => true]
];

// Configurar breadcrumb para el layout
$icon = 'bi bi-speedometer2';
$description = 'Bienvenido, ' . $userName;

// Estadísticas del dashboard
$stats = [
    [
        'icon' => 'bi bi-graph-up',
        'value' => '100%',
        'label' => 'Rendimiento',
        'change' => 5
    ],
    [
        'icon' => 'bi bi-shield-check',
        'value' => 'Seguro',
        'label' => 'Sistema',
        'change' => 0
    ],
    [
        'icon' => 'bi bi-bell',
        'value' => '3',
        'label' => 'Notificaciones',
        'change' => -2
    ]
];

// Acciones del dashboard
$actions = [
    [
        'title' => 'Exportar Reporte',
        'url' => '/dashboard/export',
        'icon' => 'bi bi-download',
        'primary' => false
    ],
    [
        'title' => 'Nueva Tarea',
        'url' => '/tasks/create',
        'icon' => 'bi bi-plus-lg',
        'primary' => true
    ]
];
?>

<?php $this->layout('layouts/main', [
    'title' => $title
]); ?>

<?php $this->start('main_content') ?>
    <!-- Header con Breadcrumb -->
    <div class="mb-8 relative overflow-hidden">
        <div class="bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 rounded-2xl shadow-2xl p-8">
            <!-- Patrón decorativo de fondo -->
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="dashboard-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                            <circle cx="20" cy="20" r="2" fill="white"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#dashboard-pattern)"/>
                </svg>
            </div>
            
            <!-- Contenido del header -->
            <div class="relative z-10">
                <!-- Primera fila: Título y descripción -->
                <div class="mb-6">
                    <div class="flex items-start space-x-4">
                        <!-- Icono decorativo -->
                        <div class="hidden md:block p-4 bg-white/10 backdrop-blur-sm rounded-2xl">
                            <i class="bi bi-speedometer2 text-4xl text-white"></i>
                        </div>
                        
                        <!-- Título y descripción -->
                        <div class="flex-1">
                            <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight mb-2">
                                Panel de Control
                            </h1>
                            <p class="text-blue-100 text-base md:text-lg">
                                Bienvenido, <?= $userName ?> - Monitorea el sistema en tiempo real
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Segunda fila: Breadcrumb Manual -->
                <div class="flex items-center text-sm text-blue-200">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => null, 'icon' => 'bi-house'],
                        ['text' => 'Principal', 'url' => null]
                    ]) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Mensaje Informativo -->
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-lg p-6 mb-8">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-info-circle text-blue-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-blue-900 mb-2">Dashboard de Actividad del Sistema</h3>
                <p class="text-blue-700 mb-3">
                    Monitorea en tiempo real la actividad de usuarios, sesiones y rendimiento del sistema. 
                    Los datos se actualizan automáticamente cada 30 segundos.
                </p>
                <div class="flex items-center text-sm text-blue-600">
                    <i class="bi bi-clock mr-2"></i>
                    <span>Última actualización: <span id="last-update"><?= date('H:i:s') ?></span></span>
                </div>
            </div>
        </div>
    </div>
    <!-- Dashboard Widgets -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Widget Rendimiento -->
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-blue-500 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-graph-up text-xl text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Rendimiento</h3>
                    <p class="text-2xl font-bold text-blue-600">100%</p>
                    <p class="text-sm text-gray-500">Sistema funcionando óptimamente</p>
                </div>
            </div>
        </div>

        <!-- Widget Seguridad -->
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-green-500 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-shield-check text-xl text-green-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Seguridad</h3>
                    <p class="text-2xl font-bold text-green-600">Seguro</p>
                    <p class="text-sm text-gray-500">Todos los sistemas protegidos</p>
                </div>
            </div>
        </div>

        <!-- Widget Notificaciones -->
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-yellow-500 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-bell text-xl text-yellow-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Notificaciones</h3>
                    <p class="text-2xl font-bold text-yellow-600">3</p>
                    <p class="text-sm text-gray-500">Nuevas notificaciones</p>
                </div>
            </div>
        </div>

        <!-- Widget Usuarios -->
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-purple-500 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-people text-xl text-purple-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Usuarios</h3>
                    <p class="text-2xl font-bold text-purple-600">1,234</p>
                    <p class="text-sm text-gray-500">Usuarios activos</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Acceso Rápido -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Panel de Acceso Rápido -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                <i class="bi bi-lightning text-blue-600 mr-2"></i>
                Acceso Rápido
            </h2>
            <div class="grid grid-cols-2 gap-4">
                <a href="<?= url('/users') ?>" class="group text-center p-4 bg-gray-50 rounded-lg hover:bg-blue-50 hover:shadow-sm transition-all duration-200">
                    <div class="w-12 h-12 bg-blue-100 group-hover:bg-blue-200 rounded-lg flex items-center justify-center mx-auto mb-3 transition-colors duration-200">
                        <i class="bi bi-people text-xl text-blue-600"></i>
                    </div>
                    <p class="text-sm font-medium text-gray-900">Usuarios</p>
                    <p class="text-xs text-gray-500">Gestionar usuarios</p>
                </a>
                <a href="<?= url('/profile') ?>" class="group text-center p-4 bg-gray-50 rounded-lg hover:bg-green-50 hover:shadow-sm transition-all duration-200">
                    <div class="w-12 h-12 bg-green-100 group-hover:bg-green-200 rounded-lg flex items-center justify-center mx-auto mb-3 transition-colors duration-200">
                        <i class="bi bi-person text-xl text-green-600"></i>
                    </div>
                    <p class="text-sm font-medium text-gray-900">Perfil</p>
                    <p class="text-xs text-gray-500">Mi perfil</p>
                </a>
                <a href="<?= url('/settings') ?>" class="group text-center p-4 bg-gray-50 rounded-lg hover:bg-purple-50 hover:shadow-sm transition-all duration-200">
                    <div class="w-12 h-12 bg-purple-100 group-hover:bg-purple-200 rounded-lg flex items-center justify-center mx-auto mb-3 transition-colors duration-200">
                        <i class="bi bi-gear text-xl text-purple-600"></i>
                    </div>
                    <p class="text-sm font-medium text-gray-900">Configuración</p>
                    <p class="text-xs text-gray-500">Ajustes del sistema</p>
                </a>
                <a href="<?= url('/logout') ?>" class="group text-center p-4 bg-gray-50 rounded-lg hover:bg-red-50 hover:shadow-sm transition-all duration-200">
                    <div class="w-12 h-12 bg-red-100 group-hover:bg-red-200 rounded-lg flex items-center justify-center mx-auto mb-3 transition-colors duration-200">
                        <i class="bi bi-box-arrow-right text-xl text-red-600"></i>
                    </div>
                    <p class="text-sm font-medium text-gray-900">Cerrar Sesión</p>
                    <p class="text-xs text-gray-500">Salir del sistema</p>
                </a>
            </div>
        </div>

        <!-- Panel de Actividad Reciente -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                <i class="bi bi-clock-history text-green-600 mr-2"></i>
                Actividad Reciente
            </h2>
            <div class="space-y-4">
                <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-person-plus text-blue-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Nuevo usuario registrado</p>
                        <p class="text-xs text-gray-500">Hace 2 horas</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-check-circle text-green-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Sistema actualizado</p>
                        <p class="text-xs text-gray-500">Hace 4 horas</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                    <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-bell text-yellow-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Nueva notificación</p>
                        <p class="text-xs text-gray-500">Hace 6 horas</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-gear text-purple-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Configuración modificada</p>
                        <p class="text-xs text-gray-500">Ayer</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráfico de Resumen -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
            <i class="bi bi-bar-chart text-indigo-600 mr-2"></i>
            Resumen del Sistema
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="bi bi-people text-2xl text-blue-600"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">1,234</h3>
                <p class="text-sm text-gray-500">Usuarios Totales</p>
                <p class="text-xs text-green-600 mt-1">+12% este mes</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="bi bi-graph-up text-2xl text-green-600"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">98.5%</h3>
                <p class="text-sm text-gray-500">Uptime del Sistema</p>
                <p class="text-xs text-green-600 mt-1">Excelente</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="bi bi-shield-check text-2xl text-purple-600"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">100%</h3>
                <p class="text-sm text-gray-500">Seguridad</p>
                <p class="text-xs text-green-600 mt-1">Protegido</p>
            </div>
        </div>
    </div>

<?php $this->stop() ?>

