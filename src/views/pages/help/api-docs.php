<?php
/**
 * Documentación API
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Documentación API'
]); ?>

<?php $this->start('main_content'); ?>

<!-- Header Section -->
<div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg shadow-sm">
    <div class="px-6 py-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl font-bold text-white">Documentación API</h1>
                <p class="mt-1 text-sm text-blue-100">
                    Guía completa para desarrolladores de la API del sistema
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="<?= url('/help') ?>"
                   class="inline-flex items-center justify-center px-4 py-2 bg-white text-blue-600 border border-transparent rounded-lg font-semibold text-sm hover:bg-blue-50 focus:bg-blue-50 active:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-blue-600 transition ease-in-out duration-150 shadow-sm">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Volver a Ayuda
                </a>
            </div>
        </div>
    </div>
</div>

<!-- API Overview -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Información General</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="text-center p-4 bg-blue-50 rounded-lg">
            <i class="bi bi-code-slash text-blue-600 text-3xl mb-2"></i>
            <div class="font-semibold text-blue-800">RESTful API</div>
            <div class="text-sm text-blue-700">Arquitectura REST estándar</div>
        </div>
        
        <div class="text-center p-4 bg-green-50 rounded-lg">
            <i class="bi bi-shield-check text-green-600 text-3xl mb-2"></i>
            <div class="font-semibold text-green-800">Autenticación JWT</div>
            <div class="text-sm text-green-700">Tokens seguros y renovables</div>
        </div>
        
        <div class="text-center p-4 bg-purple-50 rounded-lg">
            <i class="bi bi-file-earmark-code text-purple-600 text-3xl mb-2"></i>
            <div class="font-semibold text-purple-800">JSON Response</div>
            <div class="text-sm text-purple-700">Respuestas en formato JSON</div>
        </div>
    </div>
</div>

<!-- Base URL and Authentication -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Configuración Base</h2>
    
    <div class="space-y-4">
        <div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">URL Base</h3>
            <div class="bg-gray-900 rounded-lg p-4 text-green-400 font-mono text-sm">
                <div>GET/POST/PUT/DELETE <?= url('/api') ?></div>
            </div>
        </div>
        
        <div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Autenticación</h3>
            <div class="bg-gray-900 rounded-lg p-4 text-green-400 font-mono text-sm">
                <div>Authorization: Bearer &lt;token&gt;</div>
                <div>Content-Type: application/json</div>
            </div>
        </div>
    </div>
</div>

<!-- API Endpoints -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Endpoints Disponibles</h2>
    
    <div class="space-y-6">
        <!-- Authentication -->
        <div class="border border-gray-200 rounded-lg p-4">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-lg font-semibold text-gray-900">Autenticación</h3>
                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-semibold rounded-full">Auth</span>
            </div>
            
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded mr-3">POST</span>
                        <code class="text-sm">/api/auth/login</code>
                    </div>
                    <span class="text-sm text-gray-500">Iniciar sesión</span>
                </div>
                
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <span class="px-2 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded mr-3">POST</span>
                        <code class="text-sm">/api/auth/logout</code>
                    </div>
                    <span class="text-sm text-gray-500">Cerrar sesión</span>
                </div>
                
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded mr-3">GET</span>
                        <code class="text-sm">/api/auth/me</code>
                    </div>
                    <span class="text-sm text-gray-500">Información del usuario</span>
                </div>
            </div>
        </div>

        <!-- Users -->
        <div class="border border-gray-200 rounded-lg p-4">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-lg font-semibold text-gray-900">Usuarios</h3>
                <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full">CRUD</span>
            </div>
            
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded mr-3">GET</span>
                        <code class="text-sm">/api/users</code>
                    </div>
                    <span class="text-sm text-gray-500">Listar usuarios</span>
                </div>
                
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded mr-3">POST</span>
                        <code class="text-sm">/api/users</code>
                    </div>
                    <span class="text-sm text-gray-500">Crear usuario</span>
                </div>
                
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded mr-3">GET</span>
                        <code class="text-sm">/api/users/{id}</code>
                    </div>
                    <span class="text-sm text-gray-500">Obtener usuario</span>
                </div>
                
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-semibold rounded mr-3">PUT</span>
                        <code class="text-sm">/api/users/{id}</code>
                    </div>
                    <span class="text-sm text-gray-500">Actualizar usuario</span>
                </div>
                
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <span class="px-2 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded mr-3">DELETE</span>
                        <code class="text-sm">/api/users/{id}</code>
                    </div>
                    <span class="text-sm text-gray-500">Eliminar usuario</span>
                </div>
            </div>
        </div>

        <!-- Issues -->
        <div class="border border-gray-200 rounded-lg p-4">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-lg font-semibold text-gray-900">Issues</h3>
                <span class="px-2 py-1 bg-purple-100 text-purple-800 text-xs font-semibold rounded-full">CRUD</span>
            </div>
            
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded mr-3">GET</span>
                        <code class="text-sm">/api/issues</code>
                    </div>
                    <span class="text-sm text-gray-500">Listar issues</span>
                </div>
                
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded mr-3">POST</span>
                        <code class="text-sm">/api/issues</code>
                    </div>
                    <span class="text-sm text-gray-500">Crear issue</span>
                </div>
                
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded mr-3">GET</span>
                        <code class="text-sm">/api/issues/{id}</code>
                    </div>
                    <span class="text-sm text-gray-500">Obtener issue</span>
                </div>
            </div>
        </div>

        <!-- Blog -->
        <div class="border border-gray-200 rounded-lg p-4">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-lg font-semibold text-gray-900">Blog</h3>
                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">Content</span>
            </div>
            
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded mr-3">GET</span>
                        <code class="text-sm">/api/posts</code>
                    </div>
                    <span class="text-sm text-gray-500">Listar posts</span>
                </div>
                
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded mr-3">POST</span>
                        <code class="text-sm">/api/posts</code>
                    </div>
                    <span class="text-sm text-gray-500">Crear post</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Code Examples -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Ejemplos de Uso</h2>
    
    <div class="space-y-6">
        <!-- Login Example -->
        <div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Autenticación</h3>
            <div class="bg-gray-900 rounded-lg p-4 text-green-400 font-mono text-sm">
                <div class="text-gray-400">// Login</div>
                <div>POST <?= url('/api/auth/login') ?></div>
                <div class="text-gray-400">Content-Type: application/json</div>
                <div class="mt-2"></div>
                <div>{</div>
                <div class="ml-4">"email": "usuario@ejemplo.com",</div>
                <div class="ml-4">"password": "contraseña123"</div>
                <div>}</div>
            </div>
        </div>

        <!-- Get Users Example -->
        <div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Obtener Usuarios</h3>
            <div class="bg-gray-900 rounded-lg p-4 text-green-400 font-mono text-sm">
                <div class="text-gray-400">// GET Users</div>
                <div>GET <?= url('/api/users') ?></div>
                <div class="text-gray-400">Authorization: Bearer &lt;token&gt;</div>
            </div>
        </div>

        <!-- Create Issue Example -->
        <div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Crear Issue</h3>
            <div class="bg-gray-900 rounded-lg p-4 text-green-400 font-mono text-sm">
                <div class="text-gray-400">// Create Issue</div>
                <div>POST <?= url('/api/issues') ?></div>
                <div class="text-gray-400">Authorization: Bearer &lt;token&gt;</div>
                <div class="text-gray-400">Content-Type: application/json</div>
                <div class="mt-2"></div>
                <div>{</div>
                <div class="ml-4">"title": "Error en validación",</div>
                <div class="ml-4">"description": "Descripción del problema",</div>
                <div class="ml-4">"priority": "high",</div>
                <div class="ml-4">"status": "open"</div>
                <div>}</div>
            </div>
        </div>
    </div>
</div>

<!-- Response Format -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Formato de Respuesta</h2>
    
    <div class="space-y-4">
        <div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Respuesta Exitosa</h3>
            <div class="bg-gray-900 rounded-lg p-4 text-green-400 font-mono text-sm">
                <div>{</div>
                <div class="ml-4">"success": true,</div>
                <div class="ml-4">"data": { ... },</div>
                <div class="ml-4">"message": "Operación exitosa"</div>
                <div>}</div>
            </div>
        </div>

        <div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Respuesta de Error</h3>
            <div class="bg-gray-900 rounded-lg p-4 text-red-400 font-mono text-sm">
                <div>{</div>
                <div class="ml-4">"success": false,</div>
                <div class="ml-4">"error": "Mensaje de error",</div>
                <div class="ml-4">"code": 400</div>
                <div>}</div>
            </div>
        </div>
    </div>
</div>

<!-- Rate Limiting -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Límites de Velocidad</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
            <div class="flex items-center mb-2">
                <i class="bi bi-exclamation-triangle text-yellow-600 mr-2"></i>
                <span class="font-semibold text-yellow-800">Límite General</span>
            </div>
            <div class="text-sm text-yellow-700">1000 requests por hora</div>
        </div>
        
        <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
            <div class="flex items-center mb-2">
                <i class="bi bi-shield-exclamation text-red-600 mr-2"></i>
                <span class="font-semibold text-red-800">Límite de Autenticación</span>
            </div>
            <div class="text-sm text-red-700">10 intentos por minuto</div>
        </div>
    </div>
</div>

<!-- Testing Tools -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Herramientas de Prueba</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <a href="<?= url('/tools/api-testing') ?>" 
           class="flex items-center p-4 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition-colors">
            <i class="bi bi-code-square text-blue-600 text-2xl mr-3"></i>
            <div>
                <div class="font-medium text-blue-800">API Testing</div>
                <div class="text-sm text-blue-700">Prueba endpoints en tiempo real</div>
            </div>
        </a>
        
        <a href="<?= url('/help/support') ?>" 
           class="flex items-center p-4 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 transition-colors">
            <i class="bi bi-headset text-green-600 text-2xl mr-3"></i>
            <div>
                <div class="font-medium text-green-800">Soporte Técnico</div>
                <div class="text-sm text-green-700">Obtén ayuda con la API</div>
            </div>
        </a>
    </div>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
// Copy code examples to clipboard
document.querySelectorAll('code').forEach(code => {
    code.addEventListener('click', function() {
        navigator.clipboard.writeText(this.textContent).then(() => {
            // Show temporary success message
            const originalText = this.textContent;
            this.textContent = 'Copiado!';
            this.style.color = '#10b981';
            
            setTimeout(() => {
                this.textContent = originalText;
                this.style.color = '';
            }, 1000);
        });
    });
    
    code.style.cursor = 'pointer';
    code.title = 'Click para copiar';
});
</script>
<?php $this->stop(); ?>
