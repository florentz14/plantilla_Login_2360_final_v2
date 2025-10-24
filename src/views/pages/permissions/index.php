<?php
/**
 * @var array $permissions List of permission objects with pagination data
 * @var array $stats Statistics data
 * @var string $search Search term
 * @var \App\Core\View $this
 */

use App\Helpers\TableHelper;

$title = 'Gestión de Permisos';
$active = 'permissions';

// Función helper para mapear tipos de permisos
function getTipoPermisoName($tipo) {
    $tipos = [
        'read' => 'Lectura',
        'write' => 'Escritura',
        'delete' => 'Eliminación',
        'admin' => 'Administración',
        'custom' => 'Personalizado'
    ];
    
    return $tipos[$tipo] ?? ucfirst($tipo);
}

// Manejar tanto array como objeto Paginator
$permissionData = is_array($permissions) ? ($permissions['data'] ?? $permissions) : $permissions->items();
// Convertir Collection a array si es necesario
if (is_object($permissionData) && method_exists($permissionData, 'toArray')) {
    $permissionData = $permissionData->toArray();
}

?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content') ?>
<div class="">
    <!-- Header Optimizado con Breadcrumb -->
    <div class="mb-8 relative overflow-hidden">
        <div class="bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 rounded-2xl shadow-2xl p-8">
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="permission-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                            <circle cx="20" cy="20" r="2" fill="white"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#permission-pattern)"/>
                </svg>
            </div>
            
            <div class="relative z-10">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6 mb-6">
                    <div class="flex items-start space-x-4 flex-1">
                        <div class="hidden md:block p-4 bg-white/10 backdrop-blur-sm rounded-2xl">
                            <i class="bi bi-key-fill text-4xl text-white"></i>
                        </div>
                        
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">
                                    Gestión de Permisos
                                </h1>
                                <span class="hidden md:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm">
                                    <i class="bi bi-database mr-1"></i>
                                    <?= count($permissionData) ?> permisos
                                </span>
                            </div>
                            <p class="text-blue-100 text-base md:text-lg">
                                Administra los permisos del sistema
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex flex-row gap-3 md:self-start">
                        <button onclick="exportPermissions()" 
                                class="inline-flex items-center justify-center px-5 py-3 bg-white/10 hover:bg-white/20 text-white rounded-xl font-medium transition-all duration-200 backdrop-blur-sm border border-white/20 hover:border-white/30 hover:scale-105 transform">
                            <i class="bi bi-download mr-2"></i>
                            <span class="hidden sm:inline">Exportar</span>
                        </button>
                        
                        <a href="<?= url('/permissions/create') ?>" 
                           class="inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-gray-50 text-blue-600 rounded-xl font-semibold transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105 transform">
                            <i class="bi bi-plus-circle-fill mr-2 text-lg"></i>
                            Nuevo
                        </a>
                    </div>
                </div>
                
                <div class="flex items-center text-sm text-blue-200">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Permisos', 'url' => null]
                    ]) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Permission Statistics Section - Diseño Creativo -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="relative overflow-hidden bg-gradient-to-br from-blue-50 via-blue-100 to-indigo-100 rounded-2xl shadow-sm border border-blue-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-400/20 to-indigo-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-key-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-blue-800">Total Permisos</p>
                                <p class="text-3xl font-bold text-blue-900"><?= $permissions->total() ?? count($permissionData) ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-blue-800 font-medium">Todos los permisos</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="relative overflow-hidden bg-gradient-to-br from-green-50 via-emerald-100 to-teal-100 rounded-2xl shadow-sm border border-green-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-400/20 to-emerald-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-unlock-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-green-800">Activos</p>
                                <p class="text-3xl font-bold text-green-900">
                                    <?= count(array_filter($permissionData, fn($p) => is_object($p) ? ($p->activo ?? true) : ($p['activo'] ?? true))) ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-green-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-green-800 font-medium">Permisos habilitados</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="relative overflow-hidden bg-gradient-to-br from-amber-50 via-yellow-100 to-orange-100 rounded-2xl shadow-sm border border-amber-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-amber-400/20 to-yellow-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-yellow-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-gear-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-amber-800">Sistema</p>
                                <p class="text-3xl font-bold text-amber-900">
                                    <?= count(array_filter($permissionData, fn($p) => is_object($p) ? ($p->es_sistema ?? false) : ($p['es_sistema'] ?? false))) ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-amber-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-amber-800 font-medium">Permisos del sistema</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="relative overflow-hidden bg-gradient-to-br from-purple-50 via-violet-100 to-fuchsia-100 rounded-2xl shadow-sm border border-purple-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-400/20 to-violet-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-violet-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-person-gear text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-purple-800">Personalizados</p>
                                <p class="text-3xl font-bold text-purple-900">
                                    <?= count(array_filter($permissionData, fn($p) => is_object($p) ? !($p->es_sistema ?? false) : !($p['es_sistema'] ?? false))) ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-purple-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-purple-800 font-medium">Creados por usuarios</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if (session_instance()->hasFlash('success')): ?>
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
            <i class="bi bi-check-circle mr-2"></i>
            <?= session_instance()->getFlash('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session_instance()->hasFlash('error')): ?>
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            <i class="bi bi-exclamation-circle mr-2"></i>
            <?= session_instance()->getFlash('error') ?>
        </div>
    <?php endif; ?>

    <!-- Permission Statistics Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <!-- Total Permisos -->
        <div class="relative overflow-hidden bg-gradient-to-br from-blue-50 via-blue-100 to-indigo-100 rounded-2xl shadow-sm border border-blue-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-400/20 to-indigo-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-key text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-blue-800">Total Permisos</p>
                                <p class="text-3xl font-bold text-blue-900"><?= $permissions->total() ?? 0 ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-blue-800 font-medium">Todos los permisos registrados</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Permisos Activos -->
        <div class="relative overflow-hidden bg-gradient-to-br from-green-50 via-emerald-100 to-teal-100 rounded-2xl shadow-sm border border-green-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-400/20 to-emerald-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-shield-check text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-green-800">Permisos Activos</p>
                                <p class="text-3xl font-bold text-green-900">
                                    <?= count(array_filter($permissionData ?? [], fn($p) => $p->activo)) ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-green-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-green-800 font-medium">En funcionamiento</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Permisos de Sistema -->
        <div class="relative overflow-hidden bg-gradient-to-br from-purple-50 via-violet-100 to-fuchsia-100 rounded-2xl shadow-sm border border-purple-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-400/20 to-violet-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-violet-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-gear text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-purple-800">Permisos de Sistema</p>
                                <p class="text-3xl font-bold text-purple-900">
                                    <?= count(array_filter($permissionData ?? [], fn($p) => $p->es_sistema)) ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-purple-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-purple-800 font-medium">Configuración del sistema</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Container Section -->
    <div class="">
        <div class="mx-auto">
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <!-- Table Header -->
            <div class="px-6 py-4 border-b border-gray-200 rounded-t-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Lista de Permisos</h3>
                        <p class="text-sm text-gray-500">Total: <?= count($permissionData ?? []) ?> permisos</p>
                    </div>
                </div>
            </div>
            
            <!-- Desktop Table View -->
            <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-12">
                            <input type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        </th>
                        <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Permiso
                        </th>
                        <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Estado
                        </th>
                        <th scope="col" class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Tipo
                        </th>
                        <th scope="col" class="px-4 sm:px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Acciones
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (!empty($permissionData)): ?>
                        <?php foreach ($permissionData as $permission): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <input type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                </td>
                                <td class="px-4 sm:px-6 py-4">
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0">
                                            <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color: <?= $permission->color ?? '#3b82f6' ?>20; color: <?= $permission->color ?? '#3b82f6' ?>;">
                                                <i class="bi bi-<?= $permission->icono ?: 'key' ?>"></i>
                                            </div>
                                        </div>
                                        <div class="ml-3 flex-1 min-w-0">
                                            <div class="text-sm font-medium text-gray-900"><?= e($permission->nombre) ?></div>
                                            <div class="text-sm text-gray-500">
                                                <code class="bg-gray-100 px-1 py-0.5 rounded text-xs"><?= e($permission->codigo) ?></code>
                                            </div>
                                            <?php if (!empty($permission->descripcion)): ?>
                                                <div class="text-xs text-gray-400 mt-1 truncate max-w-xs">
                                                    <?= e($permission->descripcion) ?>
                                                </div>
                                            <?php endif; ?>
                                            <div class="text-xs text-gray-400 mt-1">
                                                <i class="bi bi-people mr-1"></i>
                                                <?= count($permission->roles ?? []) ?> roles
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <?php if ($permission->activo): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <i class="bi bi-check-circle mr-1"></i>
                                            Activo
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            <i class="bi bi-x-circle mr-1"></i>
                                            Inactivo
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 font-medium"><?= getTipoPermisoName($permission->tipo) ?></div>
                                    <div class="text-xs text-gray-400">
                                        Creado: <?= $permission->fecha_creacion ? time_ago($permission->fecha_creacion) : '-' ?>
                                    </div>
                                    <?php if ($permission->es_sistema): ?>
                                        <div class="text-xs text-blue-600">
                                            <i class="bi bi-gear mr-1"></i>Sistema
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-1">
                                        <a href="<?= url('/permissions/' . $permission->id) ?>" 
                                           class="text-blue-600 hover:text-blue-900 p-2 rounded-lg hover:bg-blue-50 transition-colors" 
                                           title="Ver detalles">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?= url('/permissions/' . $permission->id . '/edit') ?>" 
                                           class="text-indigo-600 hover:text-indigo-900 p-2 rounded-lg hover:bg-indigo-50 transition-colors" 
                                           title="Editar">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="<?= url('/permissions/' . $permission->id . '/roles') ?>" 
                                           class="text-green-600 hover:text-green-900 p-2 rounded-lg hover:bg-green-50 transition-colors" 
                                           title="Roles">
                                            <i class="bi bi-people"></i>
                                        </a>
                                        <?php if (!$permission->es_sistema): ?>
                                            <button onclick="deletePermission(<?= $permission->id ?>, '<?= e($permission->nombre) ?>')"
                                                    class="text-red-600 hover:text-red-900 p-2 rounded-lg hover:bg-red-50 transition-colors" 
                                                    title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="px-6 py-12 whitespace-nowrap text-center">
                                <div class="flex flex-col items-center">
                                    <i class="bi bi-key text-4xl text-gray-400 mb-4"></i>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">No se encontraron permisos</h3>
                                    <p class="text-gray-500 mb-4">Comienza creando tu primer permiso.</p>
                                    <a href="<?= url('/permissions/create') ?>" 
                                       class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        <i class="bi bi-plus-circle mr-2"></i>
                                        Crear Permiso
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            </div>
            </div>
        </div>
        
        <!-- Pagination -->
        <?php if (is_object($permissions) && method_exists($permissions, 'links')): ?>
            <?= $permissions->links() ?>
        <?php endif; ?>
    </div>
</div>
<?php $this->stop() ?>

<?php $this->start('scripts') ?>
<script type="module" src="<?= $this->asset('js/axios.js') ?>"></script>
<script type="module" src="<?= $this->asset('js/sweetalert.js') ?>"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('🔧 Inicializando gestión de permisos...');
        
        // Función para eliminar permiso
        function deletePermission(permissionId, permissionName) {
            Swal.fire({
                title: '¿Eliminar permiso?',
                html: `¿Estás seguro de que quieres eliminar el permiso <strong>${permissionName}</strong>?<br><br>Esta acción no se puede deshacer.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                focusCancel: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Mostrar loading
                    Swal.fire({
                        title: 'Eliminando...',
                        text: 'Por favor espera',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    // Enviar petición de eliminación
                    api.delete(`/permissions/${permissionId}`)
                    .then(response => {
                        if (response.data.success) {
                            Swal.fire({
                                title: '¡Eliminado!',
                                text: 'El permiso ha sido eliminado correctamente.',
                                icon: 'success',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: response.data.message || 'No se pudo eliminar el permiso.',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });
                }
            });
        }
        
        // Función para exportar permisos
        function exportPermissions(format = 'excel') {
            console.log(`📊 Exportando permisos en formato ${format}...`);
            
            Swal.fire({
                title: 'Exportando...',
                text: 'Preparando archivo de exportación',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            setTimeout(() => {
                window.location.href = `/permissions/export?format=${format}`;
                
                Swal.fire({
                    title: '¡Exportado!',
                    text: 'El archivo se ha descargado correctamente.',
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false
                });
            }, 1000);
        }
        
        // Exponer funciones globalmente
        window.deletePermission = deletePermission;
        window.exportPermissions = exportPermissions;
        
        console.log('✅ Gestión de permisos inicializada correctamente');
    });
</script>
<?php $this->stop() ?>