<?php
/**
 * Monitoreo de Performance
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Monitoreo de Performance',
    'active' => 'tools'
]); ?>

<?php $this->start('main_content'); ?>

<!-- Header Section -->
<div class="bg-gradient-to-r from-purple-600 to-purple-700 rounded-lg shadow-sm">
    <div class="px-6 py-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl font-bold text-white">Monitoreo de Performance</h1>
                <p class="mt-1 text-sm text-purple-100">
                    Analiza el rendimiento del sistema en tiempo real
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <button type="button" onclick="refreshMonitoring()"
                        class="inline-flex items-center justify-center px-4 py-2 bg-white text-purple-600 border border-transparent rounded-lg font-semibold text-sm hover:bg-purple-50 focus:bg-purple-50 active:bg-purple-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-purple-600 transition ease-in-out duration-150 shadow-sm">
                    <i class="bi bi-arrow-clockwise mr-2"></i>
                    Actualizar
                </button>
                <a href="<?= url('/tools') ?>"
                   class="inline-flex items-center justify-center px-4 py-2 bg-purple-500 text-white border border-transparent rounded-lg font-semibold text-sm hover:bg-purple-400 focus:bg-purple-400 active:bg-purple-600 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-purple-600 transition ease-in-out duration-150 shadow-sm">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Volver a Herramientas
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Performance Metrics -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-6">
    <!-- CPU Usage -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Uso de CPU</p>
                <p class="text-2xl font-bold text-gray-900"><?= $performanceData['cpu_usage'] ?>%</p>
            </div>
            <div class="w-16 h-16">
                <div class="relative w-16 h-16">
                    <svg class="w-16 h-16 transform -rotate-90" viewBox="0 0 36 36">
                        <path class="text-gray-200" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="2"/>
                        <path class="text-blue-600" stroke-dasharray="<?= $performanceData['cpu_usage'] ?>, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="2"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-xs font-bold text-gray-700"><?= $performanceData['cpu_usage'] ?>%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Memory Usage -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Uso de Memoria</p>
                <p class="text-2xl font-bold text-gray-900"><?= $performanceData['memory_usage'] ?></p>
            </div>
            <div class="w-16 h-16">
                <div class="relative w-16 h-16">
                    <svg class="w-16 h-16 transform -rotate-90" viewBox="0 0 36 36">
                        <path class="text-gray-200" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="2"/>
                        <path class="text-green-600" stroke-dasharray="75, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="2"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-xs font-bold text-gray-700">75%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Response Time -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Tiempo de Respuesta</p>
                <p class="text-2xl font-bold text-gray-900"><?= $performanceData['response_time'] ?>ms</p>
            </div>
            <div class="w-16 h-16">
                <div class="relative w-16 h-16">
                    <svg class="w-16 h-16 transform -rotate-90" viewBox="0 0 36 36">
                        <path class="text-gray-200" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="2"/>
                        <path class="text-yellow-600" stroke-dasharray="60, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="2"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-xs font-bold text-gray-700">60%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Users -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Usuarios Activos</p>
                <p class="text-2xl font-bold text-gray-900"><?= $performanceData['active_users'] ?></p>
            </div>
            <div class="w-16 h-16">
                <div class="relative w-16 h-16">
                    <svg class="w-16 h-16 transform -rotate-90" viewBox="0 0 36 36">
                        <path class="text-gray-200" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="2"/>
                        <path class="text-purple-600" stroke-dasharray="40, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="2"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-xs font-bold text-gray-700">40%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Metrics -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
    <!-- Disk Usage -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Uso de Disco</h3>
        <div class="space-y-4">
            <div>
                <div class="flex justify-between text-sm text-gray-600 mb-1">
                    <span>Usado</span>
                    <span><?= $performanceData['disk_usage']['used'] ?></span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-blue-600 h-2 rounded-full" style="width: <?= $performanceData['disk_usage']['percentage'] ?>%"></div>
                </div>
                <div class="flex justify-between text-xs text-gray-500 mt-1">
                    <span>Libre: <?= $performanceData['disk_usage']['free'] ?></span>
                    <span>Total: <?= $performanceData['disk_usage']['total'] ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- System Load -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Carga del Sistema</h3>
        <div class="space-y-4">
            <div>
                <div class="flex justify-between text-sm text-gray-600 mb-1">
                    <span>1 minuto</span>
                    <span><?= $performanceData['system_load']['1min'] ?></span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-green-600 h-2 rounded-full" style="width: <?= $performanceData['system_load']['1min'] * 20 ?>%"></div>
                </div>
            </div>
            <div>
                <div class="flex justify-between text-sm text-gray-600 mb-1">
                    <span>5 minutos</span>
                    <span><?= $performanceData['system_load']['5min'] ?></span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-yellow-600 h-2 rounded-full" style="width: <?= $performanceData['system_load']['5min'] * 20 ?>%"></div>
                </div>
            </div>
            <div>
                <div class="flex justify-between text-sm text-gray-600 mb-1">
                    <span>15 minutos</span>
                    <span><?= $performanceData['system_load']['15min'] ?></span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-red-600 h-2 rounded-full" style="width: <?= $performanceData['system_load']['15min'] * 20 ?>%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Performance Charts -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
    <!-- CPU Usage Over Time -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Uso de CPU en el Tiempo</h3>
        <div class="h-64 flex items-center justify-center">
            <canvas id="cpuChart" width="400" height="200"></canvas>
        </div>
    </div>

    <!-- Memory Usage Over Time -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Uso de Memoria en el Tiempo</h3>
        <div class="h-64 flex items-center justify-center">
            <canvas id="memoryChart" width="400" height="200"></canvas>
        </div>
    </div>
</div>

<!-- Database Performance -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Rendimiento de Base de Datos</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="text-center">
            <div class="text-3xl font-bold text-blue-600"><?= $performanceData['database_queries'] ?></div>
            <div class="text-sm text-gray-500">Consultas por minuto</div>
        </div>
        <div class="text-center">
            <div class="text-3xl font-bold text-green-600"><?= $performanceData['cache_hit_rate'] ?>%</div>
            <div class="text-sm text-gray-500">Cache Hit Rate</div>
        </div>
        <div class="text-center">
            <div class="text-3xl font-bold text-purple-600"><?= $performanceData['response_time'] ?>ms</div>
            <div class="text-sm text-gray-500">Tiempo promedio de consulta</div>
        </div>
    </div>
</div>

<!-- Performance Alerts -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Alertas de Performance</h3>
    <div class="space-y-3">
        <div class="flex items-center p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
            <i class="bi bi-exclamation-triangle text-yellow-600 mr-3"></i>
            <div>
                <div class="font-medium text-yellow-800">Alto uso de CPU</div>
                <div class="text-sm text-yellow-700">El uso de CPU está por encima del 80%</div>
            </div>
        </div>
        <div class="flex items-center p-3 bg-green-50 border border-green-200 rounded-lg">
            <i class="bi bi-check-circle text-green-600 mr-3"></i>
            <div>
                <div class="font-medium text-green-800">Memoria estable</div>
                <div class="text-sm text-green-700">El uso de memoria está dentro de los parámetros normales</div>
            </div>
        </div>
        <div class="flex items-center p-3 bg-blue-50 border border-blue-200 rounded-lg">
            <i class="bi bi-info-circle text-blue-600 mr-3"></i>
            <div>
                <div class="font-medium text-blue-800">Cache optimizado</div>
                <div class="text-sm text-blue-700">El cache hit rate está en un nivel óptimo</div>
            </div>
        </div>
    </div>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function refreshMonitoring() {
    location.reload();
}

// CPU Usage Chart
const cpuCtx = document.getElementById('cpuChart').getContext('2d');
const cpuChart = new Chart(cpuCtx, {
    type: 'line',
    data: {
        labels: ['00:00', '04:00', '08:00', '12:00', '16:00', '20:00'],
        datasets: [{
            label: 'CPU Usage %',
            data: [20, 35, 45, 60, 40, 30],
            borderColor: 'rgb(59, 130, 246)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                max: 100
            }
        }
    }
});

// Memory Usage Chart
const memoryCtx = document.getElementById('memoryChart').getContext('2d');
const memoryChart = new Chart(memoryCtx, {
    type: 'line',
    data: {
        labels: ['00:00', '04:00', '08:00', '12:00', '16:00', '20:00'],
        datasets: [{
            label: 'Memory Usage %',
            data: [30, 45, 55, 70, 60, 50],
            borderColor: 'rgb(34, 197, 94)',
            backgroundColor: 'rgba(34, 197, 94, 0.1)',
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                max: 100
            }
        }
    }
});

// Auto-refresh every 30 seconds
setInterval(() => {
    if (document.visibilityState === 'visible') {
        // Update charts with new data
        const newCpuData = Array.from({length: 6}, () => Math.floor(Math.random() * 100));
        const newMemoryData = Array.from({length: 6}, () => Math.floor(Math.random() * 100));
        
        cpuChart.data.datasets[0].data = newCpuData;
        memoryChart.data.datasets[0].data = newMemoryData;
        
        cpuChart.update();
        memoryChart.update();
    }
}, 30000);
</script>
<?php $this->stop(); ?>
