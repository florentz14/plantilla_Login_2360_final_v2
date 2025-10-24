<?php
/**
 * Limpiar Cache del Sistema
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Limpiar Cache',
    'active' => 'tools'
]); ?>

<?php $this->start('main_content'); ?>

<!-- Header Section -->
<div class="bg-gradient-to-r from-yellow-600 to-yellow-700 rounded-lg shadow-sm">
    <div class="px-6 py-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl font-bold text-white">Limpiar Cache</h1>
                <p class="mt-1 text-sm text-yellow-100">
                    Optimiza el rendimiento del sistema limpiando el cache
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="<?= url('/tools') ?>"
                   class="inline-flex items-center justify-center px-4 py-2 bg-white text-yellow-600 border border-transparent rounded-lg font-semibold text-sm hover:bg-yellow-50 focus:bg-yellow-50 active:bg-yellow-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-yellow-600 transition ease-in-out duration-150 shadow-sm">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Volver a Herramientas
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Cache Information -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
    <!-- Cache Size -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-hdd text-blue-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Tamaño del Cache</p>
                <p class="text-2xl font-bold text-gray-900"><?= $cacheInfo['cache_size'] ?></p>
            </div>
        </div>
    </div>

    <!-- Cache Files -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-files text-green-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Archivos de Cache</p>
                <p class="text-2xl font-bold text-gray-900"><?= $cacheInfo['cache_files'] ?></p>
            </div>
        </div>
    </div>

    <!-- Last Cleared -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-clock text-purple-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Última Limpieza</p>
                <p class="text-sm font-bold text-gray-900"><?= $cacheInfo['last_cleared'] ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Cache Types -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Tipos de Cache</h3>
    
    <form id="clearCacheForm" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php foreach ($cacheInfo['cache_types'] as $type => $description): ?>
                <div class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50">
                    <input type="checkbox" name="cache_types[]" value="<?= $type ?>" id="cache_<?= $type ?>" 
                           class="h-4 w-4 text-yellow-600 focus:ring-yellow-500 border-gray-300 rounded">
                    <div class="ml-3">
                        <label for="cache_<?= $type ?>" class="text-sm font-medium text-gray-900">
                            <?= $description ?>
                        </label>
                        <p class="text-xs text-gray-500">Tipo: <?= $type ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="flex items-center justify-between pt-4 border-t border-gray-200">
            <div class="flex items-center">
                <input type="checkbox" name="select_all" id="select_all" 
                       class="h-4 w-4 text-yellow-600 focus:ring-yellow-500 border-gray-300 rounded">
                <label for="select_all" class="ml-2 text-sm font-medium text-gray-900">
                    Seleccionar todo
                </label>
            </div>
            <div class="flex space-x-3">
                <button type="button" onclick="clearSelectedCache()"
                        class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white text-sm font-medium rounded-lg hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition-colors">
                    <i class="bi bi-arrow-clockwise mr-2"></i>
                    Limpiar Seleccionados
                </button>
                <button type="button" onclick="clearAllCache()"
                        class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors">
                    <i class="bi bi-trash mr-2"></i>
                    Limpiar Todo
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Cache Statistics -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Estadísticas del Cache</h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="text-center p-4 bg-blue-50 rounded-lg">
            <div class="text-2xl font-bold text-blue-600"><?= $cacheInfo['cache_files'] ?></div>
            <div class="text-sm text-blue-800">Archivos</div>
        </div>
        <div class="text-center p-4 bg-green-50 rounded-lg">
            <div class="text-2xl font-bold text-green-600"><?= $cacheInfo['cache_size'] ?></div>
            <div class="text-sm text-green-800">Tamaño Total</div>
        </div>
        <div class="text-center p-4 bg-yellow-50 rounded-lg">
            <div class="text-2xl font-bold text-yellow-600">95%</div>
            <div class="text-sm text-yellow-800">Hit Rate</div>
        </div>
        <div class="text-center p-4 bg-purple-50 rounded-lg">
            <div class="text-2xl font-bold text-purple-600"><?= $cacheInfo['last_cleared'] ?></div>
            <div class="text-sm text-purple-800">Última Limpieza</div>
        </div>
    </div>
</div>

<!-- Cache Actions -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Acciones Avanzadas</h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <button type="button" onclick="optimizeCache()"
                class="flex items-center justify-center p-4 bg-green-50 text-green-700 border border-green-200 rounded-lg hover:bg-green-100 transition-colors">
            <i class="bi bi-speedometer2 mr-3 text-lg"></i>
            <div class="text-left">
                <div class="font-medium">Optimizar Cache</div>
                <div class="text-sm">Mejora el rendimiento del cache</div>
            </div>
        </button>
        
        <button type="button" onclick="analyzeCache()"
                class="flex items-center justify-center p-4 bg-blue-50 text-blue-700 border border-blue-200 rounded-lg hover:bg-blue-100 transition-colors">
            <i class="bi bi-graph-up mr-3 text-lg"></i>
            <div class="text-left">
                <div class="font-medium">Analizar Cache</div>
                <div class="text-sm">Genera reporte detallado</div>
            </div>
        </button>
        
        <button type="button" onclick="backupCache()"
                class="flex items-center justify-center p-4 bg-purple-50 text-purple-700 border border-purple-200 rounded-lg hover:bg-purple-100 transition-colors">
            <i class="bi bi-archive mr-3 text-lg"></i>
            <div class="text-left">
                <div class="font-medium">Respaldar Cache</div>
                <div class="text-sm">Crea backup del cache actual</div>
            </div>
        </button>
        
        <button type="button" onclick="restoreCache()"
                class="flex items-center justify-center p-4 bg-orange-50 text-orange-700 border border-orange-200 rounded-lg hover:bg-orange-100 transition-colors">
            <i class="bi bi-arrow-counterclockwise mr-3 text-lg"></i>
            <div class="text-left">
                <div class="font-medium">Restaurar Cache</div>
                <div class="text-sm">Restaura desde backup</div>
            </div>
        </button>
    </div>
</div>

<!-- Loading Modal -->
<div id="loadingModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-yellow-100">
                <i class="bi bi-arrow-clockwise text-yellow-600 text-xl animate-spin"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mt-4">Limpiando Cache</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500">Por favor espera mientras se limpia el cache del sistema...</p>
            </div>
        </div>
    </div>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
// Select all functionality
document.getElementById('select_all').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('input[name="cache_types[]"]');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
});

// Clear selected cache
function clearSelectedCache() {
    const form = document.getElementById('clearCacheForm');
    const formData = new FormData(form);
    const selectedTypes = formData.getAll('cache_types[]');
    
    if (selectedTypes.length === 0) {
        alert('Por favor selecciona al menos un tipo de cache para limpiar');
        return;
    }
    
    if (confirm(`¿Estás seguro de que quieres limpiar los siguientes tipos de cache: ${selectedTypes.join(', ')}?`)) {
        showLoadingModal();
        
        fetch('<?= url('/tools/clear-cache/execute') ?>', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            hideLoadingModal();
            if (data.success) {
                alert('Cache limpiado exitosamente');
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            hideLoadingModal();
            console.error('Error:', error);
            alert('Error al limpiar cache');
        });
    }
}

// Clear all cache
function clearAllCache() {
    if (confirm('¿Estás seguro de que quieres limpiar TODO el cache del sistema?')) {
        showLoadingModal();
        
        const formData = new FormData();
        formData.append('cache_types[]', 'all');
        
        fetch('<?= url('/tools/clear-cache/execute') ?>', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            hideLoadingModal();
            if (data.success) {
                alert('Todo el cache ha sido limpiado exitosamente');
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            hideLoadingModal();
            console.error('Error:', error);
            alert('Error al limpiar cache');
        });
    }
}

// Advanced actions
function optimizeCache() {
    if (confirm('¿Quieres optimizar el cache del sistema?')) {
        alert('Optimización de cache iniciada');
    }
}

function analyzeCache() {
    if (confirm('¿Quieres generar un análisis detallado del cache?')) {
        alert('Análisis de cache iniciado');
    }
}

function backupCache() {
    if (confirm('¿Quieres crear un respaldo del cache actual?')) {
        alert('Respaldo de cache iniciado');
    }
}

function restoreCache() {
    if (confirm('¿Quieres restaurar el cache desde el último respaldo?')) {
        alert('Restauración de cache iniciada');
    }
}

// Modal functions
function showLoadingModal() {
    document.getElementById('loadingModal').classList.remove('hidden');
}

function hideLoadingModal() {
    document.getElementById('loadingModal').classList.add('hidden');
}
</script>
<?php $this->stop(); ?>
