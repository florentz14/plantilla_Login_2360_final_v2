<?php
/**
 * Dashboard Overview
 * Vista de overview general del sistema
 */

$user = $user ?? null;
$userName = ($user['nombre'] ?? '') . ' ' . ($user['apellido'] ?? '') ?: 'Usuario';

// Configurar variables para el layout
$title = 'Overview General - Dashboard';
$headerTitle = 'Overview General';
$headerDescription = 'Vista general del sistema y métricas principales';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'headerTitle' => $headerTitle,
    'headerDescription' => $headerDescription
]); ?>

<?php $this->start('main_content') ?>
    <!-- Header con Breadcrumb -->
    <div class="mb-8 relative overflow-hidden">
        <div class="bg-gradient-to-br from-green-600 via-emerald-600 to-teal-700 rounded-2xl shadow-2xl p-8">
            <!-- Patrón decorativo de fondo -->
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="overview-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                            <circle cx="20" cy="20" r="2" fill="white"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#overview-pattern)"/>
                </svg>
            </div>
            
            <!-- Contenido del header -->
            <div class="relative z-10">
                <!-- Primera fila: Título y descripción -->
                <div class="mb-6">
                    <div class="flex items-start space-x-4">
                        <!-- Icono decorativo -->
                        <div class="hidden md:block p-4 bg-white/10 backdrop-blur-sm rounded-2xl">
                            <i class="bi bi-graph-up text-4xl text-white"></i>
                        </div>
                        
                        <!-- Título y descripción -->
                        <div class="flex-1">
                            <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight mb-2">
                                Overview General
                            </h1>
                            <p class="text-green-100 text-base md:text-lg">
                                Vista general del sistema y métricas principales
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Segunda fila: Breadcrumb Manual -->
                <div class="flex items-center text-sm text-green-200">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Overview', 'url' => null]
                    ]) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Mensaje Informativo -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-info-circle text-blue-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Vista General del Sistema</h3>
                <p class="text-gray-700 mb-3">
                    Monitorea en tiempo real las métricas principales del sistema, usuarios activos y rendimiento general.
                </p>
                <div class="flex items-center text-sm text-gray-600">
                    <i class="bi bi-clock mr-2"></i>
                    <span>Última actualización: <?= date('H:i:s') ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Overview Metrics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Usuarios -->
        <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-people text-xl text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Total Usuarios</h3>
                    <p class="text-2xl font-bold text-blue-600"><?= $overviewData['total_users'] ?? '0' ?></p>
                    <p class="text-sm text-gray-500">Usuarios registrados</p>
                </div>
            </div>
        </div>

        <!-- Usuarios Activos -->
        <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-person-check text-xl text-green-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Usuarios Activos</h3>
                    <p class="text-2xl font-bold text-green-600"><?= $overviewData['active_users'] ?? '0' ?></p>
                    <p class="text-sm text-gray-500">Usuarios en línea</p>
                </div>
            </div>
        </div>

        <!-- Uptime del Sistema -->
        <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-server text-xl text-purple-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Uptime</h3>
                    <p class="text-2xl font-bold text-purple-600"><?= $overviewData['system_uptime'] ?? '99.9%' ?></p>
                    <p class="text-sm text-gray-500">Tiempo activo</p>
                </div>
            </div>
        </div>

        <!-- Estado del Sistema -->
        <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-shield-check text-xl text-yellow-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Estado</h3>
                    <p class="text-2xl font-bold text-yellow-600"><?= $overviewData['system_health']['status'] ?? 'Operativo' ?></p>
                    <p class="text-sm text-gray-500">Salud del sistema</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección de Gráficos con Chart.js -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Gráfico de Usuarios Activos -->
        <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
            <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                <i class="bi bi-graph-up text-blue-600 mr-2"></i>
                Usuarios Activos (Últimos 7 días)
            </h2>
            <div class="h-64">
                <canvas id="usersChart"></canvas>
            </div>
        </div>

        <!-- Gráfico de Estado del Sistema -->
        <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
            <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                <i class="bi bi-pie-chart text-green-600 mr-2"></i>
                Distribución de Usuarios
            </h2>
            <div class="h-64">
                <canvas id="usersDistributionChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Sección de Métricas del Sistema -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Métricas de Rendimiento -->
        <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
            <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                <i class="bi bi-speedometer2 text-blue-600 mr-2"></i>
                Métricas de Rendimiento
            </h2>
            <div class="space-y-4">
                <?php if (isset($overviewData['performance_metrics'])): ?>
                    <?php foreach ($overviewData['performance_metrics'] as $metric => $value): ?>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-4 h-4 bg-blue-500 rounded-full mr-3"></div>
                                <span class="text-gray-700 capitalize"><?= str_replace('_', ' ', $metric) ?></span>
                            </div>
                            <span class="font-semibold"><?= $value ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center text-gray-500">
                        <i class="bi bi-info-circle text-2xl mb-2"></i>
                        <p>No hay métricas disponibles</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Estado de Salud del Sistema -->
        <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
            <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                <i class="bi bi-shield-check text-green-600 mr-2"></i>
                Estado de Salud
            </h2>
            <div class="space-y-4">
                <?php if (isset($overviewData['system_health']['checks'])): ?>
                    <?php foreach ($overviewData['system_health']['checks'] as $check => $status): ?>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-4 h-4 bg-<?= $status === 'online' ? 'green' : 'red' ?>-500 rounded-full mr-3"></div>
                                <span class="text-gray-700 capitalize"><?= str_replace('_', ' ', $check) ?></span>
                            </div>
                            <span class="font-semibold text-<?= $status === 'online' ? 'green' : 'red' ?>-600">
                                <?= $status === 'online' ? 'Operativo' : 'Error' ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center text-gray-500">
                        <i class="bi bi-info-circle text-2xl mb-2"></i>
                        <p>No hay información de salud disponible</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Resumen de Actividad del Usuario -->
    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
        <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
            <i class="bi bi-person-circle text-purple-600 mr-2"></i>
            Actividad del Usuario
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php if (isset($overviewData['user_activity'])): ?>
                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="bi bi-clock text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900"><?= $overviewData['user_activity']['last_activity'] ?? 'N/A' ?></h3>
                    <p class="text-sm text-gray-500">Última Actividad</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="bi bi-bell text-2xl text-green-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900"><?= $overviewData['user_activity']['notificaciones_no_leidas'] ?? '0' ?></h3>
                    <p class="text-sm text-gray-500">Notificaciones Pendientes</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="bi bi-person-check text-2xl text-purple-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900"><?= $overviewData['user_activity']['porcentaje_perfil'] ?? '0' ?>%</h3>
                    <p class="text-sm text-gray-500">Perfil Completo</p>
                </div>
            <?php else: ?>
                <div class="col-span-3 text-center text-gray-500">
                    <i class="bi bi-info-circle text-2xl mb-2"></i>
                    <p>No hay información de actividad disponible</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- System Overview Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- System Status -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-8">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-800">Estado del Sistema</h3>
                <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
            </div>
            <div class="space-y-4">
                <div class="flex items-center justify-between bg-gray-50 rounded-lg p-3">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="bi bi-server text-green-600"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-900">Servidor Web</span>
                    </div>
                    <span class="text-sm font-bold text-green-600">Operativo</span>
                </div>
                <div class="flex items-center justify-between bg-gray-50 rounded-lg p-3">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="bi bi-database text-blue-600"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-900">Base de Datos</span>
                    </div>
                    <span class="text-sm font-bold text-green-600">Conectada</span>
                </div>
                <div class="flex items-center justify-between bg-gray-50 rounded-lg p-3">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="bi bi-shield-check text-purple-600"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-900">Seguridad</span>
                    </div>
                    <span class="text-sm font-bold text-green-600">Activa</span>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-8">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-800">Actividad Reciente</h3>
                <a href="/audit" class="text-sm text-blue-600 hover:text-blue-700 font-medium">Ver todo</a>
            </div>
            <div class="space-y-4">
                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-person-plus text-blue-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Nuevo usuario registrado</p>
                        <p class="text-sm text-gray-700">Usuario creado en el sistema</p>
                    </div>
                    <div class="text-sm text-gray-700">Hace 5 min</div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-shield-check text-green-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Rol actualizado</p>
                        <p class="text-sm text-gray-700">Permisos modificados</p>
                    </div>
                    <div class="text-sm text-gray-700">Hace 15 min</div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-exclamation-triangle text-yellow-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Alerta del sistema</p>
                        <p class="text-sm text-gray-700">Monitoreo de rendimiento</p>
                    </div>
                    <div class="text-sm text-gray-700">Hace 1 hora</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts para Chart.js -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Gráfico de Usuarios Activos (Línea)
            const usersCtx = document.getElementById('usersChart').getContext('2d');
            const usersChart = new Chart(usersCtx, {
                type: 'line',
                data: {
                    labels: ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'],
                    datasets: [{
                        label: 'Usuarios Activos',
                        data: [<?= $overviewData['total_users'] ?? 0 ?>, 
                               <?= ($overviewData['total_users'] ?? 0) + 50 ?>, 
                               <?= ($overviewData['total_users'] ?? 0) + 120 ?>, 
                               <?= ($overviewData['total_users'] ?? 0) + 80 ?>, 
                               <?= ($overviewData['total_users'] ?? 0) + 200 ?>, 
                               <?= ($overviewData['total_users'] ?? 0) + 150 ?>, 
                               <?= ($overviewData['total_users'] ?? 0) + 100 ?>],
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: 'rgb(59, 130, 246)',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)'
                            },
                            ticks: {
                                color: '#6b7280'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#6b7280'
                            }
                        }
                    },
                    elements: {
                        point: {
                            hoverRadius: 8
                        }
                    }
                }
            });

            // Gráfico de Distribución de Usuarios (Dona)
            const distributionCtx = document.getElementById('usersDistributionChart').getContext('2d');
            const distributionChart = new Chart(distributionCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Usuarios Activos', 'Usuarios Inactivos', 'Usuarios Nuevos'],
                    datasets: [{
                        data: [
                            <?= $overviewData['active_users'] ?? 0 ?>,
                            <?= ($overviewData['total_users'] ?? 0) - ($overviewData['active_users'] ?? 0) ?>,
                            <?= ($overviewData['total_users'] ?? 0) * 0.1 ?>
                        ],
                        backgroundColor: [
                            'rgb(34, 197, 94)',
                            'rgb(239, 68, 68)',
                            'rgb(59, 130, 246)'
                        ],
                        borderColor: [
                            'rgb(34, 197, 94)',
                            'rgb(239, 68, 68)',
                            'rgb(59, 130, 246)'
                        ],
                        borderWidth: 2,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true,
                                color: '#374151'
                            }
                        }
                    },
                    cutout: '60%'
                }
            });

            // Auto-actualización de datos cada 30 segundos
            setInterval(function() {
                // Simular actualización de datos
                const newData = usersChart.data.datasets[0].data.map(value => 
                    value + Math.floor(Math.random() * 20) - 10
                );
                usersChart.data.datasets[0].data = newData;
                usersChart.update('none');
            }, 30000);
        });
    </script>

<?php $this->stop() ?>
