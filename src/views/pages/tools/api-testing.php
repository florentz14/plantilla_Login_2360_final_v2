<?php
/**
 * API Testing
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'API Testing',
    'active' => 'tools'
]); ?>

<?php $this->start('main_content'); ?>

<!-- Header Section -->
<div class="bg-gradient-to-r from-indigo-600 to-indigo-700 rounded-lg shadow-sm">
    <div class="px-6 py-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl font-bold text-white">API Testing</h1>
                <p class="mt-1 text-sm text-indigo-100">
                    Prueba y valida las APIs del sistema
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <button type="button" onclick="runAllTests()"
                        class="inline-flex items-center justify-center px-4 py-2 bg-white text-indigo-600 border border-transparent rounded-lg font-semibold text-sm hover:bg-indigo-50 focus:bg-indigo-50 active:bg-indigo-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-indigo-600 transition ease-in-out duration-150 shadow-sm">
                    <i class="bi bi-play-circle mr-2"></i>
                    Ejecutar Todos
                </button>
                <a href="<?= url('/tools') ?>"
                   class="inline-flex items-center justify-center px-4 py-2 bg-indigo-500 text-white border border-transparent rounded-lg font-semibold text-sm hover:bg-indigo-400 focus:bg-indigo-400 active:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-indigo-600 transition ease-in-out duration-150 shadow-sm">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Volver a Herramientas
                </a>
            </div>
        </div>
    </div>
</div>

<!-- API Endpoints Overview -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
    <?php foreach ($apiEndpoints as $name => $endpoint): ?>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center mb-4">
                <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-code-square text-indigo-600"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-lg font-semibold text-gray-900"><?= ucfirst($name) ?> API</h3>
                    <p class="text-sm text-gray-500"><?= $endpoint ?></p>
                </div>
            </div>
            
            <div class="space-y-2">
                <button onclick="testEndpoint('<?= $name ?>', '<?= $endpoint ?>')"
                        class="w-full inline-flex items-center justify-center px-3 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                    <i class="bi bi-play mr-2"></i>
                    Probar Endpoint
                </button>
                
                <button onclick="viewEndpointDocs('<?= $name ?>')"
                        class="w-full inline-flex items-center justify-center px-3 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
                    <i class="bi bi-book mr-2"></i>
                    Ver Documentación
                </button>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Test Results -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-gray-900">Resultados de Pruebas</h3>
        <div class="flex space-x-2">
            <button onclick="clearResults()" class="px-3 py-1 bg-gray-600 text-white text-sm rounded-lg hover:bg-gray-700">
                <i class="bi bi-trash mr-1"></i> Limpiar
            </button>
            <button onclick="exportResults()" class="px-3 py-1 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700">
                <i class="bi bi-download mr-1"></i> Exportar
            </button>
        </div>
    </div>
    
    <div id="testResults" class="space-y-3">
        <!-- Test results will be displayed here -->
    </div>
</div>

<!-- API Testing Form -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Prueba Personalizada</h3>
    
    <form id="customTestForm" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Método HTTP</label>
                <select name="method" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="GET">GET</option>
                    <option value="POST">POST</option>
                    <option value="PUT">PUT</option>
                    <option value="DELETE">DELETE</option>
                    <option value="PATCH">PATCH</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Endpoint</label>
                <input type="text" name="endpoint" placeholder="/api/users" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Headers (JSON)</label>
            <textarea name="headers" rows="3" placeholder='{"Authorization": "Bearer token", "Content-Type": "application/json"}'
                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"></textarea>
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Body (JSON)</label>
            <textarea name="body" rows="4" placeholder='{"name": "John Doe", "email": "john@example.com"}'
                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"></textarea>
        </div>
        
        <div class="flex justify-end">
            <button type="submit" 
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-colors">
                <i class="bi bi-play mr-2"></i>
                Ejecutar Prueba
            </button>
        </div>
    </form>
</div>

<!-- API Documentation -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Documentación de APIs</h3>
    
    <div class="space-y-4">
        <div class="border border-gray-200 rounded-lg p-4">
            <h4 class="font-semibold text-gray-900 mb-2">GET /api/users</h4>
            <p class="text-sm text-gray-600 mb-2">Obtiene la lista de usuarios</p>
            <div class="bg-gray-50 rounded p-2 text-sm font-mono">
                <div>Response: 200 OK</div>
                <div>Content-Type: application/json</div>
            </div>
        </div>
        
        <div class="border border-gray-200 rounded-lg p-4">
            <h4 class="font-semibold text-gray-900 mb-2">POST /api/users</h4>
            <p class="text-sm text-gray-600 mb-2">Crea un nuevo usuario</p>
            <div class="bg-gray-50 rounded p-2 text-sm font-mono">
                <div>Body: {"name": "string", "email": "string"}</div>
                <div>Response: 201 Created</div>
            </div>
        </div>
        
        <div class="border border-gray-200 rounded-lg p-4">
            <h4 class="font-semibold text-gray-900 mb-2">GET /api/issues</h4>
            <p class="text-sm text-gray-600 mb-2">Obtiene la lista de issues</p>
            <div class="bg-gray-50 rounded p-2 text-sm font-mono">
                <div>Response: 200 OK</div>
                <div>Content-Type: application/json</div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Modal -->
<div id="loadingModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-indigo-100">
                <i class="bi bi-arrow-clockwise text-indigo-600 text-xl animate-spin"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mt-4">Ejecutando Pruebas</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500">Por favor espera mientras se ejecutan las pruebas de API...</p>
            </div>
        </div>
    </div>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
function testEndpoint(name, endpoint) {
    showLoadingModal();
    
    // Simulate API test
    setTimeout(() => {
        hideLoadingModal();
        
        const result = {
            endpoint: endpoint,
            status: Math.random() > 0.2 ? '200' : '500',
            responseTime: Math.floor(Math.random() * 500) + 50,
            timestamp: new Date().toLocaleTimeString()
        };
        
        addTestResult(name, result);
    }, 2000);
}

function runAllTests() {
    showLoadingModal();
    
    const endpoints = <?= json_encode($apiEndpoints) ?>;
    let completed = 0;
    const total = Object.keys(endpoints).length;
    
    Object.entries(endpoints).forEach(([name, endpoint]) => {
        setTimeout(() => {
            const result = {
                endpoint: endpoint,
                status: Math.random() > 0.1 ? '200' : '500',
                responseTime: Math.floor(Math.random() * 500) + 50,
                timestamp: new Date().toLocaleTimeString()
            };
            
            addTestResult(name, result);
            completed++;
            
            if (completed === total) {
                hideLoadingModal();
            }
        }, Math.random() * 2000);
    });
}

function addTestResult(name, result) {
    const resultsContainer = document.getElementById('testResults');
    const resultElement = document.createElement('div');
    
    const statusClass = result.status === '200' ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200';
    const statusIcon = result.status === '200' ? 'bi-check-circle text-green-600' : 'bi-x-circle text-red-600';
    const statusText = result.status === '200' ? 'Éxito' : 'Error';
    
    resultElement.innerHTML = `
        <div class="flex items-center p-3 ${statusClass} border rounded-lg">
            <i class="bi ${statusIcon} mr-3"></i>
            <div class="flex-1">
                <div class="font-medium text-gray-900">${name} API</div>
                <div class="text-sm text-gray-600">${result.endpoint}</div>
            </div>
            <div class="text-right">
                <div class="font-medium ${result.status === '200' ? 'text-green-800' : 'text-red-800'}">${statusText}</div>
                <div class="text-sm text-gray-500">${result.responseTime}ms</div>
                <div class="text-xs text-gray-400">${result.timestamp}</div>
            </div>
        </div>
    `;
    
    resultsContainer.insertBefore(resultElement, resultsContainer.firstChild);
}

function clearResults() {
    document.getElementById('testResults').innerHTML = '';
}

function exportResults() {
    const results = document.getElementById('testResults').innerHTML;
    if (results.trim() === '') {
        alert('No hay resultados para exportar');
        return;
    }
    
    const blob = new Blob([results], { type: 'text/html' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'api_test_results_' + new Date().toISOString().slice(0, 19).replace(/:/g, '-') + '.html';
    document.body.appendChild(a);
    a.click();
    window.URL.revokeObjectURL(url);
    document.body.removeChild(a);
}

function viewEndpointDocs(name) {
    alert(`Documentación para ${name} API`);
}

document.getElementById('customTestForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const method = formData.get('method');
    const endpoint = formData.get('endpoint');
    
    showLoadingModal();
    
    // Simulate custom test
    setTimeout(() => {
        hideLoadingModal();
        
        const result = {
            endpoint: endpoint,
            status: Math.random() > 0.3 ? '200' : '400',
            responseTime: Math.floor(Math.random() * 1000) + 100,
            timestamp: new Date().toLocaleTimeString()
        };
        
        addTestResult('Custom Test', result);
    }, 1500);
});

function showLoadingModal() {
    document.getElementById('loadingModal').classList.remove('hidden');
}

function hideLoadingModal() {
    document.getElementById('loadingModal').classList.add('hidden');
}
</script>
<?php $this->stop(); ?>
