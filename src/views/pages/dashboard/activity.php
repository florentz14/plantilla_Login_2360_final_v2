<?php
/**
 * Dashboard Activity
 * Vista de dashboard para monitoreo de actividad del sistema
 */

$user = $user ?? null;
$userName = ($user['nombre'] ?? '') . ' ' . ($user['apellido'] ?? '') ?: 'Usuario';

// Configurar variables para el layout
$title = 'Dashboard de Actividad - Sistema';

// Configurar breadcrumb
$breadcrumbs = [
    ['title' => 'Dashboard', 'url' => '/dashboard', 'active' => false],
    ['title' => 'Actividad', 'url' => '/dashboard/activity', 'active' => true]
];

// Estadísticas de actividad
$stats = [
    [
        'icon' => 'bi bi-people',
        'value' => '1,247',
        'label' => 'Usuarios Activos',
        'change' => 23
    ],
    [
        'icon' => 'bi bi-eye',
        'value' => '15,432',
        'label' => 'Páginas Vistas',
        'change' => 156
    ],
    [
        'icon' => 'bi bi-clock',
        'value' => '4m 32s',
        'label' => 'Tiempo Promedio',
        'change' => 12
    ]
];

// Acciones del dashboard de actividad
$actions = [
    [
        'title' => 'Exportar Logs',
        'url' => '/dashboard/activity/export',
        'icon' => 'bi bi-download',
        'primary' => false
    ],
    [
        'title' => 'Configurar Alertas',
        'url' => '/dashboard/activity/alerts',
        'icon' => 'bi bi-bell',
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
        <div class="bg-gradient-to-br from-orange-600 via-red-600 to-pink-700 rounded-2xl shadow-2xl p-8">
            <!-- Patrón decorativo de fondo -->
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="activity-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                            <circle cx="20" cy="20" r="2" fill="white"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#activity-pattern)"/>
                </svg>
            </div>
            
            <!-- Contenido del header -->
            <div class="relative z-10">
                <!-- Primera fila: Título y descripción -->
                <div class="mb-6">
                    <div class="flex items-start space-x-4">
                        <!-- Icono decorativo -->
                        <div class="hidden md:block p-4 bg-white/10 backdrop-blur-sm rounded-2xl">
                            <i class="bi bi-activity text-4xl text-white"></i>
                        </div>
                        
                        <!-- Título y descripción -->
                        <div class="flex-1">
                            <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight mb-2">
                                Dashboard de Actividad
                            </h1>
                            <p class="text-orange-100 text-base md:text-lg">
                                Monitorea la actividad del sistema en tiempo real
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Segunda fila: Breadcrumb Manual -->
                <div class="flex items-center text-sm text-orange-200">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Actividad', 'url' => null]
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

    <!-- Activity Metrics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Usuarios Activos -->
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-blue-500 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-people text-xl text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Activos</h3>
                    <p class="text-2xl font-bold text-blue-600">1,247</p>
                    <p class="text-sm text-gray-500">+23 en la última hora</p>
                </div>
            </div>
        </div>

        <!-- Sesiones -->
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-green-500 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-arrow-repeat text-xl text-green-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Sesiones</h3>
                    <p class="text-2xl font-bold text-green-600">3,421</p>
                    <p class="text-sm text-gray-500">+156 nuevas</p>
                </div>
            </div>
        </div>

        <!-- Páginas Vistas -->
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-purple-500 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-eye text-xl text-purple-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Vistas</h3>
                    <p class="text-2xl font-bold text-purple-600">15.4K</p>
                    <p class="text-sm text-gray-500">Hoy</p>
                </div>
            </div>
        </div>

        <!-- Tiempo Promedio -->
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-yellow-500 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-clock text-xl text-yellow-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Tiempo</h3>
                    <p class="text-2xl font-bold text-yellow-600">4m 32s</p>
                    <p class="text-sm text-gray-500">Promedio por sesión</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección de Actividad en Tiempo Real -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Actividad Reciente -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                <i class="bi bi-activity text-green-600 mr-2"></i>
                Actividad en Tiempo Real
            </h2>
            <div class="space-y-4">
                <div class="flex items-center space-x-3 p-3 bg-green-50 rounded-lg border-l-4 border-green-500">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-person-plus text-green-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Nuevo usuario registrado</p>
                        <p class="text-xs text-gray-500">Juan Pérez - Hace 2 minutos</p>
                    </div>
                    <span class="text-xs text-green-600">Ahora</span>
                </div>
                <div class="flex items-center space-x-3 p-3 bg-blue-50 rounded-lg border-l-4 border-blue-500">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-box-arrow-in-right text-blue-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Usuario inició sesión</p>
                        <p class="text-xs text-gray-500">María García - Hace 5 minutos</p>
                    </div>
                    <span class="text-xs text-blue-600">5m</span>
                </div>
                <div class="flex items-center space-x-3 p-3 bg-purple-50 rounded-lg border-l-4 border-purple-500">
                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-file-earmark-text text-purple-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Nuevo post creado</p>
                        <p class="text-xs text-gray-500">Admin - Hace 8 minutos</p>
                    </div>
                    <span class="text-xs text-purple-600">8m</span>
                </div>
                <div class="flex items-center space-x-3 p-3 bg-yellow-50 rounded-lg border-l-4 border-yellow-500">
                    <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-gear text-yellow-600 text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Configuración actualizada</p>
                        <p class="text-xs text-gray-500">Admin - Hace 12 minutos</p>
                    </div>
                    <span class="text-xs text-yellow-600">12m</span>
                </div>
            </div>
        </div>

        <!-- Estadísticas de Tráfico -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                <i class="bi bi-graph-up text-blue-600 mr-2"></i>
                Estadísticas de Tráfico
            </h2>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Páginas más visitadas</span>
                    <span class="font-semibold text-blue-600">Dashboard (45%)</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Dispositivos móviles</span>
                    <span class="font-semibold text-green-600">62%</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Tasa de rebote</span>
                    <span class="font-semibold text-yellow-600">23%</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Páginas por sesión</span>
                    <span class="font-semibold text-purple-600">3.2</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráfico de Actividad y Top Páginas -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Gráfico de Actividad -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                <i class="bi bi-bar-chart text-indigo-600 mr-2"></i>
                Actividad por Hora
            </h2>
            <div class="h-64 relative">
                <canvas id="activityChart" class="w-full h-full"></canvas>
            </div>
        </div>

        <!-- Top Páginas -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                <i class="bi bi-list-ol text-purple-600 mr-2"></i>
                Páginas Más Visitadas
            </h2>
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <span class="w-6 h-6 bg-blue-500 text-white text-xs rounded-full flex items-center justify-center">1</span>
                        <span class="text-sm font-medium text-gray-900">/dashboard</span>
                    </div>
                    <span class="text-sm text-gray-500">2,847 vistas</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <span class="w-6 h-6 bg-green-500 text-white text-xs rounded-full flex items-center justify-center">2</span>
                        <span class="text-sm font-medium text-gray-900">/profile</span>
                    </div>
                    <span class="text-sm text-gray-500">1,923 vistas</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <span class="w-6 h-6 bg-yellow-500 text-white text-xs rounded-full flex items-center justify-center">3</span>
                        <span class="text-sm font-medium text-gray-900">/settings</span>
                    </div>
                    <span class="text-sm text-gray-500">1,456 vistas</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Resumen de Actividad por Dispositivo -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
            <i class="bi bi-phone text-gray-600 mr-2"></i>
            Actividad por Dispositivo
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="bi bi-phone text-2xl text-blue-600"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">62%</h3>
                <p class="text-sm text-gray-500">Dispositivos Móviles</p>
                <p class="text-xs text-blue-600 mt-1">8,456 sesiones</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="bi bi-laptop text-2xl text-green-600"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">32%</h3>
                <p class="text-sm text-gray-500">Desktop</p>
                <p class="text-xs text-green-600 mt-1">4,321 sesiones</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="bi bi-tablet text-2xl text-purple-600"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">6%</h3>
                <p class="text-sm text-gray-500">Tablets</p>
                <p class="text-xs text-purple-600 mt-1">823 sesiones</p>
            </div>
        </div>
    </div>

<?php $this->stop() ?>

<?php $this->start('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Configuración del gráfico de actividad
    const ctx = document.getElementById('activityChart').getContext('2d');
    
    // Datos de ejemplo para el gráfico
    const activityData = {
        labels: ['00:00', '04:00', '08:00', '12:00', '16:00', '20:00', '24:00'],
        datasets: [{
            label: 'Usuarios Activos',
            data: [45, 32, 78, 156, 234, 189, 67],
            borderColor: 'rgb(59, 130, 246)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
        }, {
            label: 'Sesiones',
            data: [23, 18, 45, 89, 134, 98, 34],
            borderColor: 'rgb(16, 185, 129)',
            backgroundColor: 'rgba(16, 185, 129, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
        }]
    };

    // Crear el gráfico
    const activityChart = new Chart(ctx, {
        type: 'line',
        data: activityData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 20
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: 'white',
                    bodyColor: 'white',
                    borderColor: 'rgba(255, 255, 255, 0.1)',
                    borderWidth: 1
                }
            },
            scales: {
                x: {
                    display: true,
                    title: {
                        display: true,
                        text: 'Hora del Día'
                    },
                    grid: {
                        display: false
                    }
                },
                y: {
                    display: true,
                    title: {
                        display: true,
                        text: 'Cantidad'
                    },
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                }
            },
            interaction: {
                mode: 'nearest',
                axis: 'x',
                intersect: false
            }
        }
    });

    // Actualizar timestamp cada 30 segundos
    function updateTimestamp() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('es-ES', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        document.getElementById('last-update').textContent = timeString;
    }

    // Actualizar cada 30 segundos
    setInterval(updateTimestamp, 30000);

    // Simular actualización de datos del gráfico
    function updateChartData() {
        // Generar datos aleatorios para simular actividad en tiempo real
        const newData = activityData.datasets[0].data.map(value => 
            Math.max(0, value + Math.floor(Math.random() * 20) - 10)
        );
        
        activityData.datasets[0].data = newData;
        activityChart.update('none'); // Actualizar sin animación
    }

    // Actualizar datos cada 30 segundos
    setInterval(updateChartData, 30000);
});
</script>
<?php $this->stop() ?>
