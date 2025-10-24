<?php
$title = 'Monitoreo de Performance';
$active = 'reports';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>

<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8" data-aos="fade-up">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Monitoreo de Performance</h1>
            <p class="text-gray-600 mt-2">Análisis en tiempo real del rendimiento del sistema</p>
            <!-- Breadcrumb Manual -->
            <div class="flex items-center text-sm text-gray-500 mt-4">
                <?= breadcrumb_manual([
                    ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                    ['text' => 'Performance', 'url' => null]
                ]) ?>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <button onclick="refreshMetrics()" 
                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="bi bi-arrow-clockwise mr-2"></i>
                Actualizar
            </button>
        </div>
    </div>

    <!-- Métricas Principales -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8" data-aos="fade-up" data-aos-delay="100">
        <!-- Uso de Memoria -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-memory text-blue-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Uso de Memoria</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $memoryMetrics['memory_usage'] ?? 'N/A' ?></p>
                    <p class="text-xs text-gray-500"><?= $memoryMetrics['memory_usage_percent'] ?? 0 ?>% del límite</p>
                </div>
            </div>
        </div>

        <!-- Tiempo de Respuesta -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-stopwatch text-green-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Tiempo de Respuesta</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $responseMetrics['request_time'] ?? 'N/A' ?></p>
                    <p class="text-xs text-gray-500">Tiempo actual de carga</p>
                </div>
            </div>
        </div>

        <!-- Estado de BD -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-database text-purple-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Base de Datos</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $databaseMetrics['connection_status'] ?? 'N/A' ?></p>
                    <p class="text-xs text-gray-500"><?= $databaseMetrics['queries_executed'] ?? 0 ?> consultas</p>
                </div>
            </div>
        </div>

        <!-- Uso de Disco -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-hdd text-orange-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Uso de Disco</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= $performanceMetrics['disk_usage']['usage_percent'] ?? 0 ?>%</p>
                    <p class="text-xs text-gray-500"><?= $performanceMetrics['disk_usage']['used'] ?? 'N/A' ?> usados</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficos de Performance -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8" data-aos="fade-up" data-aos-delay="200">
        <!-- Uso de Memoria -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Uso de Memoria</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Límite de memoria</span>
                    <span class="text-sm font-medium"><?= $memoryMetrics['memory_limit'] ?? 'N/A' ?></span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-blue-600 h-2 rounded-full" 
                         style="width: <?= $memoryMetrics['memory_usage_percent'] ?? 0 ?>%"></div>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Memoria disponible</span>
                    <span class="text-sm font-medium"><?= $memoryMetrics['available_memory'] ?? 'N/A' ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Pico de memoria</span>
                    <span class="text-sm font-medium"><?= $memoryMetrics['memory_peak'] ?? 'N/A' ?></span>
                </div>
            </div>
        </div>

        <!-- Uso de Disco -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Uso de Disco</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Espacio total</span>
                    <span class="text-sm font-medium"><?= $performanceMetrics['disk_usage']['total'] ?? 'N/A' ?></span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-orange-600 h-2 rounded-full" 
                         style="width: <?= $performanceMetrics['disk_usage']['usage_percent'] ?? 0 ?>%"></div>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Espacio usado</span>
                    <span class="text-sm font-medium"><?= $performanceMetrics['disk_usage']['used'] ?? 'N/A' ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Espacio libre</span>
                    <span class="text-sm font-medium"><?= $performanceMetrics['disk_usage']['free'] ?? 'N/A' ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Información del Sistema -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8" data-aos="fade-up" data-aos-delay="300">
        <!-- Información del Servidor -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Información del Servidor</h3>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">PHP Version</span>
                    <span class="text-sm font-medium"><?= $performanceMetrics['php_version'] ?? 'N/A' ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Servidor</span>
                    <span class="text-sm font-medium"><?= $performanceMetrics['server_software'] ?? 'N/A' ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Sistema Operativo</span>
                    <span class="text-sm font-medium"><?= $performanceMetrics['operating_system'] ?? 'N/A' ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Uptime</span>
                    <span class="text-sm font-medium"><?= $performanceMetrics['uptime'] ?? 'N/A' ?></span>
                </div>
            </div>
        </div>

        <!-- Información de Base de Datos -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Base de Datos</h3>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Estado</span>
                    <span class="text-sm font-medium"><?= $databaseMetrics['connection_status'] ?? 'N/A' ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Driver</span>
                    <span class="text-sm font-medium"><?= $databaseMetrics['driver'] ?? 'N/A' ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Consultas ejecutadas</span>
                    <span class="text-sm font-medium"><?= $databaseMetrics['queries_executed'] ?? 0 ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Tiempo promedio</span>
                    <span class="text-sm font-medium"><?= $databaseMetrics['average_execution_time'] ?? 'N/A' ?>ms</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Enlaces Rápidos -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="400">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Análisis Detallado</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="<?= url('/performance/system') ?>" 
               class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                <i class="bi bi-cpu text-2xl text-blue-600 mr-3"></i>
                <div>
                    <p class="font-medium text-gray-900">Sistema</p>
                    <p class="text-sm text-gray-600">Métricas del servidor</p>
                </div>
            </a>
            
            <a href="<?= url('/performance/database') ?>" 
               class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                <i class="bi bi-database text-2xl text-purple-600 mr-3"></i>
                <div>
                    <p class="font-medium text-gray-900">Base de Datos</p>
                    <p class="text-sm text-gray-600">Rendimiento de consultas</p>
                </div>
            </a>
            
            <a href="<?= url('/performance/memory') ?>" 
               class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                <i class="bi bi-memory text-2xl text-green-600 mr-3"></i>
                <div>
                    <p class="font-medium text-gray-900">Memoria</p>
                    <p class="text-sm text-gray-600">Uso y disponibilidad</p>
                </div>
            </a>
            
            <a href="<?= url('/performance/response') ?>" 
               class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                <i class="bi bi-stopwatch text-2xl text-orange-600 mr-3"></i>
                <div>
                    <p class="font-medium text-gray-900">Respuesta</p>
                    <p class="text-sm text-gray-600">Tiempos de carga</p>
                </div>
            </a>
        </div>
    </div>
</div>

<script>
function refreshMetrics() {
    // Mostrar indicador de carga
    const button = event.target;
    const originalHTML = button.innerHTML;
    button.innerHTML = '<i class="bi bi-arrow-clockwise animate-spin mr-2"></i>Actualizando...';
    button.disabled = true;
    
    // Recargar la página
    setTimeout(() => {
        location.reload();
    }, 1000);
}

// Auto-refresh cada 2 minutos
setInterval(() => {
    if (!document.hidden) {
        location.reload();
    }
}, 120000); // 2 minutos
</script>

<?php $this->stop(); ?>
