<?php
$title = 'Detalles del Permiso';
$active = 'permissions';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>
<div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
    <!-- Header con información del permiso -->
    <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center text-white text-xl"
                         style="background-color: <?= e($permission->color ?? '#3b82f6') ?>">
                        <i class="bi bi-<?= e($permission->icono ?? 'key') ?>"></i>
                    </div>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900"><?= e($permission->nombre) ?></h1>
                    <p class="text-sm text-gray-600 mt-1">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                            <i class="bi bi-code-slash mr-1"></i>
                            <?= e($permission->codigo) ?>
                        </span>
                        <?php if ($permission->modulo): ?>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 ml-2">
                                <i class="bi bi-folder mr-1"></i>
                                <?= e($permission->modulo) ?>
                            </span>
                        <?php endif; ?>
                    </p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <a href="<?= url('/permissions') ?>" 
                   class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Volver
                </a>
                <a href="<?= url('/permissions/' . $permission->id . '/edit') ?>" 
                   class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
                    <i class="bi bi-pencil mr-2"></i>
                    Editar
                </a>
            </div>
        </div>
    </div>
    
    <!-- Contenido principal -->
    <div class="p-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Información principal -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Descripción -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                        <i class="bi bi-card-text mr-2 text-blue-600"></i>
                        Descripción
                    </h3>
                    <p class="text-gray-700 leading-relaxed">
                        <?= $permission->descripcion ? e($permission->descripcion) : 'Sin descripción disponible.' ?>
                    </p>
                </div>
                
                <!-- Detalles técnicos -->
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="bi bi-gear mr-2 text-green-600"></i>
                        Detalles Técnicos
                    </h3>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Tipo de Permiso</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    <?php
                                    $tipoColors = [
                                        'read' => 'bg-blue-100 text-blue-800',
                                        'write' => 'bg-yellow-100 text-yellow-800',
                                        'delete' => 'bg-red-100 text-red-800',
                                        'admin' => 'bg-purple-100 text-purple-800',
                                        'custom' => 'bg-gray-100 text-gray-800'
                                    ];
                                    echo $tipoColors[$permission->tipo] ?? 'bg-gray-100 text-gray-800';
                                    ?>">
                                    <?php
                                    $tipoLabels = [
                                        'read' => '📖 Lectura',
                                        'write' => '✏️ Escritura',
                                        'delete' => '🗑️ Eliminación',
                                        'admin' => '⚙️ Administración',
                                        'custom' => '🔧 Personalizado'
                                    ];
                                    echo $tipoLabels[$permission->tipo] ?? '🔧 Personalizado';
                                    ?>
                                </span>
                            </dd>
                        </div>
                        
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Estado</dt>
                            <dd class="mt-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    <?= $permission->activo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                    <i class="bi bi-<?= $permission->activo ? 'check-circle' : 'x-circle' ?> mr-1"></i>
                                    <?= $permission->activo ? 'Activo' : 'Inactivo' ?>
                                </span>
                            </dd>
                        </div>
                        
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Permiso de Sistema</dt>
                            <dd class="mt-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    <?= $permission->es_sistema ? 'bg-amber-100 text-amber-800' : 'bg-gray-100 text-gray-800' ?>">
                                    <i class="bi bi-<?= $permission->es_sistema ? 'shield-exclamation' : 'shield' ?> mr-1"></i>
                                    <?= $permission->es_sistema ? 'Sistema' : 'Personalizado' ?>
                                </span>
                            </dd>
                        </div>
                        
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Fecha de Creación</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <i class="bi bi-calendar mr-1"></i>
                                <?= date('d/m/Y H:i', strtotime($permission->created_at)) ?>
                            </dd>
                        </div>
                        
                        <?php if ($permission->updated_at && $permission->updated_at !== $permission->created_at): ?>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Última Actualización</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <i class="bi bi-clock mr-1"></i>
                                <?= date('d/m/Y H:i', strtotime($permission->updated_at)) ?>
                            </dd>
                        </div>
                        <?php endif; ?>
                    </dl>
                </div>
                
                <!-- Roles que usan este permiso -->
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="bi bi-people mr-2 text-purple-600"></i>
                        Roles que Usan Este Permiso
                    </h3>
                    <?php if (!empty($roles)): ?>
                        <div class="space-y-3">
                            <?php foreach ($roles as $role): ?>
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-medium"
                                             style="background-color: <?= e($role->color ?? '#6b7280') ?>">
                                            <i class="bi bi-<?= e($role->icono ?? 'person') ?>"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900"><?= e($role->nombre) ?></p>
                                            <p class="text-xs text-gray-500"><?= e($role->codigo) ?></p>
                                        </div>
                                    </div>
                                    <a href="<?= url('/roles/' . $role->id) ?>" 
                                       class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                        Ver Rol
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8">
                            <i class="bi bi-info-circle text-4xl text-gray-400 mb-3"></i>
                            <p class="text-gray-500">Este permiso no está asignado a ningún rol</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Panel lateral -->
            <div class="space-y-6">
                <!-- Acciones rápidas -->
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Acciones</h3>
                    <div class="space-y-3">
                        <a href="<?= url('/permissions/' . $permission->id . '/edit') ?>" 
                           class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
                            <i class="bi bi-pencil mr-2"></i>
                            Editar Permiso
                        </a>
                        
                        <a href="<?= url('/permissions') ?>" 
                           class="w-full inline-flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
                            <i class="bi bi-list mr-2"></i>
                            Ver Todos los Permisos
                        </a>
                        
                        <?php if (!$permission->es_sistema): ?>
                        <button onclick="deletePermission(<?= $permission->id ?>, '<?= e($permission->nombre) ?>')" 
                                class="w-full inline-flex items-center justify-center px-4 py-2 border border-red-300 rounded-lg shadow-sm text-sm font-medium text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all duration-200">
                            <i class="bi bi-trash mr-2"></i>
                            Eliminar Permiso
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Información del permiso -->
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Información</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">ID</span>
                            <span class="text-sm font-medium text-gray-900">#<?= $permission->id ?></span>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Código</span>
                            <code class="text-sm bg-gray-100 px-2 py-1 rounded text-gray-800"><?= e($permission->codigo) ?></code>
                        </div>
                        
                        <?php if ($permission->modulo): ?>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Módulo</span>
                            <span class="text-sm font-medium text-gray-900"><?= e($permission->modulo) ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Tipo</span>
                            <span class="text-sm font-medium text-gray-900"><?= ucfirst($permission->tipo) ?></span>
                        </div>
                    </div>
                </div>
                
                <!-- Estadísticas -->
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Estadísticas</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Roles Asignados</span>
                            <span class="text-sm font-medium text-gray-900"><?= count($roles ?? []) ?></span>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Estado</span>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                <?= $permission->activo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                <?= $permission->activo ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Breadcrumb Manual -->
        <div class="flex items-center text-sm text-gray-500 mt-4">
            <?= breadcrumb_manual([
                ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                ['text' => 'Permisos', 'url' => '/permissions'],
                ['text' => 'Ver', 'url' => null]
            ]) ?>
        </div>
    </div>
</div>
<?php $this->stop(); ?>

<?php $this->start('scripts') ?>
<script>
// Función para eliminar permiso
function deletePermission(id, name) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: '¿Eliminar Permiso?',
            html: `
                <div class="text-left">
                    <p class="mb-4">¿Estás seguro de que deseas eliminar el permiso <strong>"${name}"</strong>?</p>
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="bi bi-exclamation-triangle text-red-400"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">Advertencia</h3>
                                <div class="mt-2 text-sm text-red-700">
                                    <ul class="list-disc list-inside space-y-1">
                                        <li>Esta acción no se puede deshacer</li>
                                        <li>Se eliminará el permiso de todos los roles que lo tengan asignado</li>
                                        <li>Los usuarios podrían perder acceso a funcionalidades</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: '<i class="bi bi-trash mr-2"></i>Sí, eliminar',
            cancelButtonText: '<i class="bi bi-x-circle mr-2"></i>Cancelar',
            focusCancel: true,
            reverseButtons: true,
            customClass: {
                popup: 'rounded-lg',
                title: 'text-gray-900',
                htmlContainer: 'text-gray-700'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Mostrar loading
                Swal.fire({
                    title: 'Eliminando...',
                    text: 'Por favor espera mientras eliminamos el permiso',
                    icon: 'info',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Realizar petición de eliminación
                fetch(`<?= url('/permissions') ?>/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-Token': '<?= csrf_token() ?>'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: '¡Eliminado!',
                            text: 'El permiso ha sido eliminado correctamente',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location.href = '<?= url('/permissions') ?>';
                        });
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: data.message || 'No se pudo eliminar el permiso',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        title: 'Error',
                        text: 'Ocurrió un error al eliminar el permiso',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                });
            }
        });
    } else {
        // Fallback si SweetAlert2 no está disponible
        if (confirm(`¿Estás seguro de que deseas eliminar el permiso "${name}"?`)) {
            window.location.href = `<?= url('/permissions') ?>/${id}/delete`;
        }
    }
}

// Hacer la función global
window.deletePermission = deletePermission;

document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Página de detalles de permiso cargada');
    
    // Animaciones de entrada
    const elements = document.querySelectorAll('.bg-white, .bg-gray-50');
    elements.forEach((element, index) => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            element.style.transition = 'all 0.3s ease';
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }, index * 100);
    });
    
    console.log('✅ Animaciones de entrada aplicadas');
});
</script>
<?php $this->stop() ?>
