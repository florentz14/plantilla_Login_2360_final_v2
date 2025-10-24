<?php
/**
 * Dashboard Performance
 * Vista de dashboard para monitoreo de rendimiento del sistema
 */

$user = $user ?? null;
$userName = ($user['nombre'] ?? '') . ' ' . ($user['apellido'] ?? '') ?: 'Usuario';

// Configurar variables para el layout
$title = 'Dashboard de Performance - Sistema';

// Configurar breadcrumb
$breadcrumbs = [
    ['title' => 'Dashboard', 'url' => '/dashboard', 'active' => false],
    ['title' => 'Performance', 'url' => '/dashboard/performance', 'active' => true]
];

// Estadísticas de performance
$stats = [
    [
        'icon' => 'bi bi-speedometer2',
        'value' => '98.7%',
        'label' => 'Uptime',
        'change' => 0.3
    ],
    [
        'icon' => 'bi bi-clock',
        'value' => '245ms',
        'label' => 'Tiempo Respuesta',
        'change' => -15
    ],
    [
        'icon' => 'bi bi-cpu',
        'value' => '45%',
        'label' => 'CPU Usage',
        'change' => 5
    ]
];

// Acciones del dashboard de performance
$actions = [
    [
        'title' => 'Generar Reporte',
        'url' => '/dashboard/performance/report',
        'icon' => 'bi bi-file-earmark-text',
        'primary' => false
    ],
    [
        'title' => 'Configurar Alertas',
        'url' => '/dashboard/performance/alerts',
        'icon' => 'bi bi-bell',
        'primary' => true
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
                ['text' => 'Performance', 'url' => null]
            ]) ?>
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
                <h3 class="text-lg font-semibold text-blue-900 mb-2">Dashboard de Performance del Sistema</h3>
                <p class="text-blue-700 mb-3">
                    Monitorea en tiempo real el rendimiento del sistema, métricas de CPU, memoria y tiempo de respuesta. 
                    Los datos se actualizan automáticamente cada 30 segundos.
                </p>
                <div class="flex items-center text-sm text-blue-600">
                    <i class="bi bi-clock mr-2"></i>
                    <span>Última actualización: <span id="last-update"><?= date('H:i:s') ?></span></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Performance Metrics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Uptime -->
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-green-500 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-speedometer2 text-xl text-green-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Uptime</h3>
                    <p class="text-2xl font-bold text-green-600">98.7%</p>
                    <p class="text-sm text-gray-500">+0.3% este mes</p>
                </div>
            </div>
        </div>

        <!-- Tiempo de Respuesta -->
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-blue-500 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-clock text-xl text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Respuesta</h3>
                    <p class="text-2xl font-bold text-blue-600">245ms</p>
                    <p class="text-sm text-gray-500">-15ms vs ayer</p>
                </div>
            </div>
        </div>

        <!-- CPU Usage -->
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-yellow-500 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-cpu text-xl text-yellow-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">CPU</h3>
                    <p class="text-2xl font-bold text-yellow-600">45%</p>
                    <p class="text-sm text-gray-500">+5% en la última hora</p>
                </div>
            </div>
        </div>

        <!-- Memoria -->
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-purple-500 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-memory text-xl text-purple-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Memoria</h3>
                    <p class="text-2xl font-bold text-purple-600">2.1GB</p>
                    <p class="text-sm text-gray-500">67% utilizada</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección de Métricas en Tiempo Real -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Métricas en Tiempo Real -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                <i class="bi bi-activity text-green-600 mr-2"></i>
                Métricas en Tiempo Real
            </h2>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg border-l-4 border-green-500">
                    <div class="flex items-center">
                        <i class="bi bi-check-circle text-green-600 mr-3"></i>
                        <span class="text-sm font-medium text-gray-900">Servidor Principal</span>
                    </div>
                    <span class="text-sm text-green-600 font-semibold">Operativo</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg border-l-4 border-blue-500">
                    <div class="flex items-center">
                        <i class="bi bi-database text-blue-600 mr-3"></i>
                        <span class="text-sm font-medium text-gray-900">Base de Datos</span>
                    </div>
                    <span class="text-sm text-blue-600 font-semibold">78ms</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg border-l-4 border-yellow-500">
                    <div class="flex items-center">
                        <i class="bi bi-hdd text-yellow-600 mr-3"></i>
                        <span class="text-sm font-medium text-gray-900">Almacenamiento</span>
                    </div>
                    <span class="text-sm text-yellow-600 font-semibold">234ms</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-purple-50 rounded-lg border-l-4 border-purple-500">
                    <div class="flex items-center">
                        <i class="bi bi-globe text-purple-600 mr-3"></i>
                        <span class="text-sm font-medium text-gray-900">CDN</span>
                    </div>
                    <span class="text-sm text-purple-600 font-semibold">45ms</span>
                </div>
            </div>
        </div>

        <!-- Alertas de Performance -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                <i class="bi bi-exclamation-triangle text-yellow-600 mr-2"></i>
                Alertas de Performance
            </h2>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg border-l-4 border-red-500">
                    <div class="flex items-center">
                        <i class="bi bi-exclamation-triangle text-red-600 mr-3"></i>
                        <span class="text-sm font-medium text-gray-900">Alto uso de CPU</span>
                    </div>
                    <span class="text-xs text-red-600">Hace 15 min</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg border-l-4 border-yellow-500">
                    <div class="flex items-center">
                        <i class="bi bi-clock text-yellow-600 mr-3"></i>
                        <span class="text-sm font-medium text-gray-900">Tiempo de respuesta lento</span>
                    </div>
                    <span class="text-xs text-yellow-600">Hace 2 horas</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg border-l-4 border-green-500">
                    <div class="flex items-center">
                        <i class="bi bi-check-circle text-green-600 mr-3"></i>
                        <span class="text-sm font-medium text-gray-900">Sistema estable</span>
                    </div>
                    <span class="text-xs text-green-600">Hace 4 horas</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg border-l-4 border-blue-500">
                    <div class="flex items-center">
                        <i class="bi bi-info-circle text-blue-600 mr-3"></i>
                        <span class="text-sm font-medium text-gray-900">Mantenimiento programado</span>
                    </div>
                    <span class="text-xs text-blue-600">Mañana 2:00 AM</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráfico de Performance y Métricas de Red -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Gráfico de Performance -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                <i class="bi bi-bar-chart text-indigo-600 mr-2"></i>
                Performance Histórico
            </h2>
            <div class="h-64 relative">
                <canvas id="performanceChart" class="w-full h-full"></canvas>
            </div>
        </div>

        <!-- Métricas de Red -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                <i class="bi bi-wifi text-blue-600 mr-2"></i>
                Métricas de Red
            </h2>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Ancho de banda usado</span>
                    <span class="font-semibold text-blue-600">125 Mbps</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Paquetes enviados</span>
                    <span class="font-semibold text-green-600">1.2M</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Paquetes perdidos</span>
                    <span class="font-semibold text-yellow-600">0.01%</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Latencia promedio</span>
                    <span class="font-semibold text-purple-600">23ms</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Resumen de Performance por Componente -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
            <i class="bi bi-gear text-gray-600 mr-2"></i>
            Performance por Componente
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="bi bi-server text-2xl text-green-600"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">98.7%</h3>
                <p class="text-sm text-gray-500">Servidor Web</p>
                <p class="text-xs text-green-600 mt-1">Excelente</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="bi bi-database text-2xl text-blue-600"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">95.2%</h3>
                <p class="text-sm text-gray-500">Base de Datos</p>
                <p class="text-xs text-blue-600 mt-1">Muy Bueno</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="bi bi-hdd text-2xl text-purple-600"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">92.8%</h3>
                <p class="text-sm text-gray-500">Almacenamiento</p>
                <p class="text-xs text-purple-600 mt-1">Bueno</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="bi bi-globe text-2xl text-yellow-600"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">97.1%</h3>
                <p class="text-sm text-gray-500">CDN</p>
                <p class="text-xs text-yellow-600 mt-1">Muy Bueno</p>
            </div>
        </div>
    </div>

<?php $this->stop() ?>

<?php $this->start('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Configuración del gráfico de performance
    const ctx = document.getElementById('performanceChart').getContext('2d');
    
    // Datos de ejemplo para el gráfico
    const performanceData = {
        labels: ['00:00', '04:00', '08:00', '12:00', '16:00', '20:00', '24:00'],
        datasets: [{
            label: 'Uptime (%)',
            data: [98.5, 98.7, 98.9, 98.8, 98.6, 98.4, 98.2],
            borderColor: 'rgb(34, 197, 94)',
            backgroundColor: 'rgba(34, 197, 94, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
        }, {
            label: 'CPU Usage (%)',
            data: [35, 40, 45, 50, 55, 45, 40],
            borderColor: 'rgb(245, 158, 11)',
            backgroundColor: 'rgba(245, 158, 11, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
        }, {
            label: 'Tiempo Respuesta (ms)',
            data: [250, 245, 240, 255, 260, 245, 240],
            borderColor: 'rgb(59, 130, 246)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
        }]
    };

    // Crear el gráfico
    const performanceChart = new Chart(ctx, {
        type: 'line',
        data: performanceData,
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
                        text: 'Valor'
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
        // Generar datos aleatorios para simular performance en tiempo real
        const newUptimeData = performanceData.datasets[0].data.map(value => 
            Math.max(95, Math.min(100, value + (Math.random() - 0.5) * 0.2))
        );
        const newCpuData = performanceData.datasets[1].data.map(value => 
            Math.max(20, Math.min(80, value + (Math.random() - 0.5) * 10))
        );
        const newResponseData = performanceData.datasets[2].data.map(value => 
            Math.max(200, Math.min(300, value + (Math.random() - 0.5) * 20))
        );
        
        performanceData.datasets[0].data = newUptimeData;
        performanceData.datasets[1].data = newCpuData;
        performanceData.datasets[2].data = newResponseData;
        performanceChart.update('none'); // Actualizar sin animación
    }

    // Actualizar datos cada 30 segundos
    setInterval(updateChartData, 30000);
});
</script>
<?php $this->stop() ?>