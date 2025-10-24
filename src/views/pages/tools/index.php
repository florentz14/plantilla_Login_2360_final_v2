<?php
/**
 * Dashboard de Herramientas del Sistema
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Herramientas del Sistema',
    'active' => 'tools'
]); ?>

<?php $this->start('main_content'); ?>

<!-- Header Section -->
<div class="bg-gradient-to-r from-purple-600 to-purple-700 rounded-lg shadow-sm">
    <div class="px-6 py-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl font-bold text-white">Herramientas del Sistema</h1>
                <p class="mt-1 text-sm text-purple-100">
                    Gestiona y administra las herramientas del sistema
                </p>
                <!-- Breadcrumb Manual -->
                <div class="flex items-center text-sm text-purple-200 mt-3">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Herramientas', 'url' => null]
                    ]) ?>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <button type="button" onclick="refreshStats()"
                        class="inline-flex items-center justify-center px-4 py-2 bg-white text-purple-600 border border-transparent rounded-lg font-semibold text-sm hover:bg-purple-50 focus:bg-purple-50 active:bg-purple-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-purple-600 transition ease-in-out duration-150 shadow-sm">
                    <i class="bi bi-arrow-clockwise mr-2"></i>
                    Actualizar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-6">
    <!-- Total Issues -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-bug text-blue-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Total Issues</p>
                <p class="text-2xl font-bold text-gray-900"><?= number_format($stats['total_issues']) ?></p>
            </div>
        </div>
    </div>

    <!-- Total Posts -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-file-text text-green-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Total Posts</p>
                <p class="text-2xl font-bold text-gray-900"><?= number_format($stats['total_posts']) ?></p>
            </div>
        </div>
    </div>

    <!-- Cache Size -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-hdd text-yellow-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Cache Size</p>
                <p class="text-2xl font-bold text-gray-900"><?= $stats['cache_size'] ?></p>
            </div>
        </div>
    </div>

    <!-- System Uptime -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-clock text-purple-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Uptime</p>
                <p class="text-sm font-bold text-gray-900"><?= $stats['system_uptime'] ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Tools Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
    <!-- Importar/Exportar Issues -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center mb-4">
            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                <i class="bi bi-arrow-left-right text-blue-600 text-lg"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-lg font-semibold text-gray-900">Importar/Exportar Issues</h3>
                <p class="text-sm text-gray-500">Gestiona la importación y exportación de issues</p>
            </div>
        </div>
        <div class="flex justify-between items-center">
            <span class="text-sm text-gray-500">Formatos: CSV, JSON, XML</span>
            <a href="<?= url('/tools/issues-import-export') ?>" 
               class="inline-flex items-center px-3 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                <i class="bi bi-arrow-right mr-1"></i>
                Acceder
            </a>
        </div>
    </div>

    <!-- Migrar Blog Posts -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center mb-4">
            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                <i class="bi bi-arrow-up-right-square text-green-600 text-lg"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-lg font-semibold text-gray-900">Migrar Blog Posts</h3>
                <p class="text-sm text-gray-500">Migra contenido de blog entre sistemas</p>
            </div>
        </div>
        <div class="flex justify-between items-center">
            <span class="text-sm text-gray-500">Posts: <?= number_format($stats['total_posts']) ?></span>
            <a href="<?= url('/tools/blog-migration') ?>" 
               class="inline-flex items-center px-3 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors">
                <i class="bi bi-arrow-right mr-1"></i>
                Acceder
            </a>
        </div>
    </div>

    <!-- Limpiar Cache -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center mb-4">
            <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                <i class="bi bi-arrow-clockwise text-yellow-600 text-lg"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-lg font-semibold text-gray-900">Limpiar Cache</h3>
                <p class="text-sm text-gray-500">Optimiza el rendimiento del sistema</p>
            </div>
        </div>
        <div class="flex justify-between items-center">
            <span class="text-sm text-gray-500">Tamaño: <?= $stats['cache_size'] ?></span>
            <a href="<?= url('/tools/clear-cache') ?>" 
               class="inline-flex items-center px-3 py-2 bg-yellow-600 text-white text-sm font-medium rounded-lg hover:bg-yellow-700 transition-colors">
                <i class="bi bi-arrow-right mr-1"></i>
                Acceder
            </a>
        </div>
    </div>

    <!-- Logs del Sistema -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center mb-4">
            <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                <i class="bi bi-file-earmark-code text-red-600 text-lg"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-lg font-semibold text-gray-900">Logs del Sistema</h3>
                <p class="text-sm text-gray-500">Monitorea y analiza los logs del sistema</p>
            </div>
        </div>
        <div class="flex justify-between items-center">
            <span class="text-sm text-gray-500">Archivos: <?= $stats['log_files'] ?></span>
            <a href="<?= url('/tools/logs') ?>" 
               class="inline-flex items-center px-3 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors">
                <i class="bi bi-arrow-right mr-1"></i>
                Acceder
            </a>
        </div>
    </div>

    <!-- Monitoreo de Performance -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center mb-4">
            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                <i class="bi bi-speedometer text-purple-600 text-lg"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-lg font-semibold text-gray-900">Monitoreo de Performance</h3>
                <p class="text-sm text-gray-500">Analiza el rendimiento del sistema</p>
            </div>
        </div>
        <div class="flex justify-between items-center">
            <span class="text-sm text-gray-500">Memoria: <?= $stats['memory_usage'] ?></span>
            <a href="<?= url('/tools/monitoring') ?>" 
               class="inline-flex items-center px-3 py-2 bg-purple-600 text-white text-sm font-medium rounded-lg hover:bg-purple-700 transition-colors">
                <i class="bi bi-arrow-right mr-1"></i>
                Acceder
            </a>
        </div>
    </div>

    <!-- API Testing -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center mb-4">
            <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                <i class="bi bi-code-square text-indigo-600 text-lg"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-lg font-semibold text-gray-900">API Testing</h3>
                <p class="text-sm text-gray-500">Prueba y valida las APIs del sistema</p>
            </div>
        </div>
        <div class="flex justify-between items-center">
            <span class="text-sm text-gray-500">Endpoints disponibles</span>
            <a href="<?= url('/tools/api-testing') ?>" 
               class="inline-flex items-center px-3 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                <i class="bi bi-arrow-right mr-1"></i>
                Acceder
            </a>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="mt-8 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Acciones Rápidas</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <button type="button" onclick="clearAllCache()"
                class="inline-flex items-center justify-center px-4 py-3 bg-yellow-50 text-yellow-700 border border-yellow-200 rounded-lg hover:bg-yellow-100 transition-colors">
            <i class="bi bi-arrow-clockwise mr-2"></i>
            Limpiar Todo el Cache
        </button>
        <button type="button" onclick="exportSystemData()"
                class="inline-flex items-center justify-center px-4 py-3 bg-blue-50 text-blue-700 border border-blue-200 rounded-lg hover:bg-blue-100 transition-colors">
            <i class="bi bi-download mr-2"></i>
            Exportar Datos del Sistema
        </button>
        <button type="button" onclick="generateSystemReport()"
                class="inline-flex items-center justify-center px-4 py-3 bg-green-50 text-green-700 border border-green-200 rounded-lg hover:bg-green-100 transition-colors">
            <i class="bi bi-file-earmark-text mr-2"></i>
            Generar Reporte del Sistema
        </button>
    </div>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
function refreshStats() {
    // Simular actualización de estadísticas
    location.reload();
}

function clearAllCache() {
    if (confirm('¿Estás seguro de que quieres limpiar todo el cache del sistema?')) {
        // Implementar limpieza de cache
        alert('Cache limpiado exitosamente');
    }
}

function exportSystemData() {
    if (confirm('¿Quieres exportar todos los datos del sistema?')) {
        // Implementar exportación
        alert('Exportación iniciada');
    }
}

function generateSystemReport() {
    if (confirm('¿Quieres generar un reporte completo del sistema?')) {
        // Implementar generación de reporte
        alert('Reporte generado exitosamente');
    }
}
</script>
<?php $this->stop(); ?>
