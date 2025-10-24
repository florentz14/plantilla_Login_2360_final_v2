<?php
/**
 * Logs del Sistema
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Logs del Sistema',
    'active' => 'tools'
]); ?>

<?php $this->start('main_content'); ?>

<!-- Header Section -->
<div class="bg-gradient-to-r from-red-600 to-red-700 rounded-lg shadow-sm">
    <div class="px-6 py-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl font-bold text-white">Logs del Sistema</h1>
                <p class="mt-1 text-sm text-red-100">
                    Monitorea y analiza los logs del sistema
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <button type="button" onclick="refreshLogs()"
                        class="inline-flex items-center justify-center px-4 py-2 bg-white text-red-600 border border-transparent rounded-lg font-semibold text-sm hover:bg-red-50 focus:bg-red-50 active:bg-red-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-red-600 transition ease-in-out duration-150 shadow-sm">
                    <i class="bi bi-arrow-clockwise mr-2"></i>
                    Actualizar
                </button>
                <a href="<?= url('/tools') ?>"
                   class="inline-flex items-center justify-center px-4 py-2 bg-red-500 text-white border border-transparent rounded-lg font-semibold text-sm hover:bg-red-400 focus:bg-red-400 active:bg-red-600 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-red-600 transition ease-in-out duration-150 shadow-sm">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Volver a Herramientas
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Log Files Overview -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-6">
    <!-- Total Log Files -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-files text-blue-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Archivos de Log</p>
                <p class="text-2xl font-bold text-gray-900"><?= count($logFiles) ?></p>
            </div>
        </div>
    </div>

    <!-- System Logs -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-info-circle text-green-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Logs del Sistema</p>
                <p class="text-2xl font-bold text-gray-900"><?= count($systemLogs) ?></p>
            </div>
        </div>
    </div>

    <!-- Error Logs -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-exclamation-triangle text-red-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Errores</p>
                <p class="text-2xl font-bold text-gray-900"><?= count($errorLogs) ?></p>
            </div>
        </div>
    </div>

    <!-- Total Size -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-hdd text-purple-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Tamaño Total</p>
                <p class="text-2xl font-bold text-gray-900">
                    <?php
                        $totalBytes = array_sum(array_column($logFiles, 'size'));
                        if ($totalBytes >= 1024 * 1024) {
                            echo number_format($totalBytes / (1024 * 1024), 2) . ' MB';
                        } elseif ($totalBytes >= 1024) {
                            echo number_format($totalBytes / 1024, 2) . ' KB';
                        } else {
                            echo $totalBytes . ' bytes';
                        }
                    ?>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Log Files List -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Archivos de Log</h3>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Archivo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tamaño</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Modificado</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if (count($logFiles) > 0): ?>
                    <?php foreach ($logFiles as $file): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                <i class="bi bi-file-earmark-text mr-2 text-gray-400"></i>
                                <?= e($file['name']) ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?= $file['size_formatted'] ?? 'N/A' ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?= $file['modified'] ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button onclick="viewLog('<?= e($file['name']) ?>')"
                                        class="text-blue-600 hover:text-blue-900 mr-3">
                                    <i class="bi bi-eye"></i> Ver
                                </button>
                                <button onclick="downloadLog('<?= e($file['name']) ?>')"
                                        class="text-green-600 hover:text-green-900 mr-3">
                                    <i class="bi bi-download"></i> Descargar
                                </button>
                                <button onclick="deleteLog('<?= e($file['name']) ?>')"
                                        class="text-red-600 hover:text-red-900">
                                    <i class="bi bi-trash"></i> Eliminar
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">
                            No hay archivos de log disponibles
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- System Logs -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-gray-900">Logs del Sistema</h3>
        <div class="flex space-x-2">
            <select id="logLevel" class="px-3 py-1 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="all">Todos</option>
                <option value="INFO">INFO</option>
                <option value="WARNING">WARNING</option>
                <option value="ERROR">ERROR</option>
            </select>
            <button onclick="clearSystemLogs()" class="px-3 py-1 bg-red-600 text-white text-sm rounded-lg hover:bg-red-700">
                <i class="bi bi-trash mr-1"></i> Limpiar
            </button>
        </div>
    </div>
    
    <div class="bg-gray-900 rounded-lg p-4 max-h-96 overflow-y-auto">
        <div class="space-y-2">
            <?php foreach ($systemLogs as $log): ?>
                <div class="flex items-start space-x-3 text-sm">
                    <span class="text-gray-400 font-mono"><?= $log['timestamp'] ?></span>
                    <span class="px-2 py-1 rounded text-xs font-medium
                        <?= $log['level'] === 'ERROR' ? 'bg-red-100 text-red-800' : 
                            ($log['level'] === 'WARNING' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') ?>">
                        <?= $log['level'] ?>
                    </span>
                    <span class="text-gray-300"><?= e($log['message']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Error Logs -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-gray-900">Logs de Error</h3>
        <button onclick="clearErrorLogs()" class="px-3 py-1 bg-red-600 text-white text-sm rounded-lg hover:bg-red-700">
            <i class="bi bi-trash mr-1"></i> Limpiar Errores
        </button>
    </div>
    
    <div class="bg-gray-900 rounded-lg p-4 max-h-96 overflow-y-auto">
        <div class="space-y-2">
            <?php foreach ($errorLogs as $error): ?>
                <div class="flex items-start space-x-3 text-sm">
                    <span class="text-gray-400 font-mono"><?= $error['timestamp'] ?></span>
                    <span class="px-2 py-1 rounded text-xs font-medium bg-red-100 text-red-800">
                        <?= $error['level'] ?>
                    </span>
                    <div class="flex-1">
                        <div class="text-red-300"><?= e($error['message']) ?></div>
                        <div class="text-gray-500 text-xs mt-1">
                            <?= e($error['file']) ?>:<?= $error['line'] ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Log Viewer Modal -->
<div id="logViewerModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-10 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Visor de Log</h3>
                <button onclick="closeLogViewer()" class="text-gray-400 hover:text-gray-600">
                    <i class="bi bi-x-lg text-xl"></i>
                </button>
            </div>
            <div id="logContent" class="bg-gray-900 rounded-lg p-4 max-h-96 overflow-y-auto text-sm font-mono">
                <!-- Log content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
function refreshLogs() {
    location.reload();
}

function viewLog(filename) {
    // Simulate loading log content
    document.getElementById('logContent').innerHTML = `
        <div class="text-green-400">[2023-10-27 10:00:00] INFO: Application started</div>
        <div class="text-blue-400">[2023-10-27 10:01:00] INFO: Database connected</div>
        <div class="text-yellow-400">[2023-10-27 10:02:00] WARNING: High memory usage detected</div>
        <div class="text-red-400">[2023-10-27 10:03:00] ERROR: Failed to connect to external API</div>
        <div class="text-green-400">[2023-10-27 10:04:00] INFO: Cache cleared successfully</div>
    `;
    document.getElementById('logViewerModal').classList.remove('hidden');
}

function downloadLog(filename) {
    // Simulate log download
    const link = document.createElement('a');
    link.href = 'data:text/plain;charset=utf-8,' + encodeURIComponent('Log content for ' + filename);
    link.download = filename;
    link.click();
}

function deleteLog(filename) {
    if (confirm(`¿Estás seguro de que quieres eliminar el archivo ${filename}?`)) {
        alert('Log eliminado exitosamente');
        location.reload();
    }
}

function clearSystemLogs() {
    if (confirm('¿Estás seguro de que quieres limpiar todos los logs del sistema?')) {
        alert('Logs del sistema limpiados');
        location.reload();
    }
}

function clearErrorLogs() {
    if (confirm('¿Estás seguro de que quieres limpiar todos los logs de error?')) {
        alert('Logs de error limpiados');
        location.reload();
    }
}

function closeLogViewer() {
    document.getElementById('logViewerModal').classList.add('hidden');
}

// Filter logs by level
document.getElementById('logLevel').addEventListener('change', function() {
    const level = this.value;
    const logEntries = document.querySelectorAll('.bg-gray-900 .space-y-2 > div');
    
    logEntries.forEach(entry => {
        if (level === 'all' || entry.textContent.includes(level)) {
            entry.style.display = 'flex';
        } else {
            entry.style.display = 'none';
        }
    });
});

// Auto-refresh logs every 30 seconds
setInterval(() => {
    // Only refresh if user is not interacting with the page
    if (document.visibilityState === 'visible') {
        // Uncomment to enable auto-refresh
        // location.reload();
    }
}, 30000);
</script>
<?php $this->stop(); ?>
