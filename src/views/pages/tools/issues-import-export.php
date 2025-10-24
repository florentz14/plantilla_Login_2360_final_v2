<?php
/**
 * Importar/Exportar Issues
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Importar/Exportar Issues',
    'active' => 'tools'
]); ?>

<?php $this->start('main_content'); ?>

<!-- Header Section -->
<div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg shadow-sm">
    <div class="px-6 py-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl font-bold text-white">Importar/Exportar Issues</h1>
                <p class="mt-1 text-sm text-blue-100">
                    Gestiona la importación y exportación de issues del sistema
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="<?= url('/tools') ?>"
                   class="inline-flex items-center justify-center px-4 py-2 bg-white text-blue-600 border border-transparent rounded-lg font-semibold text-sm hover:bg-blue-50 focus:bg-blue-50 active:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-blue-600 transition ease-in-out duration-150 shadow-sm">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Volver a Herramientas
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Export Section -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <div class="flex items-center mb-4">
        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
            <i class="bi bi-download text-green-600"></i>
        </div>
        <div class="ml-3">
            <h3 class="text-lg font-semibold text-gray-900">Exportar Issues</h3>
            <p class="text-sm text-gray-500">Exporta los issues del sistema en diferentes formatos</p>
        </div>
    </div>

    <form id="exportForm" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Formato de Exportación</label>
                <select name="format" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <?php foreach ($exportFormats as $format): ?>
                        <option value="<?= $format ?>"><?= strtoupper($format) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Filtros</label>
                <select name="filter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="all">Todos los Issues</option>
                    <option value="open">Solo Abiertos</option>
                    <option value="closed">Solo Cerrados</option>
                    <option value="recent">Últimos 30 días</option>
                </select>
            </div>
        </div>
        
        <div class="flex justify-end">
            <button type="submit" 
                    class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors">
                <i class="bi bi-download mr-2"></i>
                Exportar Issues
            </button>
        </div>
    </form>
</div>

<!-- Import Section -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <div class="flex items-center mb-4">
        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
            <i class="bi bi-upload text-blue-600"></i>
        </div>
        <div class="ml-3">
            <h3 class="text-lg font-semibold text-gray-900">Importar Issues</h3>
            <p class="text-sm text-gray-500">Importa issues desde archivos externos</p>
        </div>
    </div>

    <form id="importForm" class="space-y-4" enctype="multipart/form-data">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Formato del Archivo</label>
                <select name="format" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <?php foreach ($importFormats as $format): ?>
                        <option value="<?= $format ?>"><?= strtoupper($format) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Archivo</label>
                <input type="file" name="file" accept=".csv,.json,.xml" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
        </div>
        
        <div class="flex items-center">
            <input type="checkbox" name="update_existing" id="update_existing" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
            <label for="update_existing" class="ml-2 block text-sm text-gray-700">
                Actualizar issues existentes si coinciden
            </label>
        </div>
        
        <div class="flex justify-end">
            <button type="submit" 
                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                <i class="bi bi-upload mr-2"></i>
                Importar Issues
            </button>
        </div>
    </form>
</div>

<!-- Recent Issues Table -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-gray-900">Issues Recientes</h3>
        <span class="text-sm text-gray-500">Total: <?= $issues->total() ?> issues</span>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Título</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prioridad</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Proyecto</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asignado</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if ($issues->count() > 0): ?>
                    <?php foreach ($issues as $issue): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                #<?= $issue->id ?>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                <div class="max-w-xs truncate"><?= e($issue->title) ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                    <?= $issue->status === 'open' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' ?>">
                                    <?= ucfirst($issue->status) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?= ucfirst($issue->priority ?? 'Normal') ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?= $issue->project->name ?? 'N/A' ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?= $issue->assignedTo->name ?? 'Sin asignar' ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?= $issue->created_at->format('d/m/Y') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">
                            No hay issues disponibles
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($issues->hasPages()): ?>
        <div class="mt-4 flex items-center justify-between">
            <div class="text-sm text-gray-700">
                Mostrando <?= $issues->firstItem() ?> a <?= $issues->lastItem() ?> de <?= $issues->total() ?> resultados
            </div>
            <div class="flex space-x-2">
                <?php if ($issues->previousPageUrl()): ?>
                    <a href="<?= $issues->previousPageUrl() ?>" 
                       class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                        Anterior
                    </a>
                <?php endif; ?>
                
                <?php if ($issues->nextPageUrl()): ?>
                    <a href="<?= $issues->nextPageUrl() ?>" 
                       class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                        Siguiente
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
document.getElementById('exportForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('<?= url('/tools/issues/export') ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.blob())
    .then(blob => {
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'issues_export_' + new Date().toISOString().slice(0, 19).replace(/:/g, '-') + '.' + formData.get('format');
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
        document.body.removeChild(a);
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al exportar issues');
    });
});

document.getElementById('importForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('<?= url('/tools/issues/import') ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al importar issues');
    });
});
</script>
<?php $this->stop(); ?>
