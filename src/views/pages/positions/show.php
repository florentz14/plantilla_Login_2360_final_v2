<?php
$title = 'Ver Cargo';
$active = 'positions';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>
<div class="">
    <!-- Header -->
    <div class="mb-8 bg-gradient-to-r from-blue-600 to-indigo-700 rounded-lg p-6 shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white"><?= e($position->nombre) ?></h1>
                <p class="text-blue-100 mt-2">Información detallada del cargo</p>
                <p class="text-blue-200 text-sm mt-1">ID: <?= e($position->id) ?></p>
            </div>
            <div class="flex space-x-3">
                <a href="<?= url('/positions') ?>" class="bg-white hover:bg-gray-100 text-blue-600 px-6 py-3 rounded-lg font-medium flex items-center transition-colors shadow-md">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Volver a Cargos
                </a>
                <a href="<?= url('/positions/' . $position->id . '/edit') ?>" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-medium flex items-center transition-colors shadow-md">
                    <i class="bi bi-pencil mr-2"></i>
                    Editar
                </a>
            </div>
        </div>
        
        <!-- Breadcrumb Manual -->
        <div class="flex items-center text-sm text-blue-200 mt-4">
            <?= breadcrumb_manual([
                ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                ['text' => 'Cargos', 'url' => '/positions'],
                ['text' => $position->nombre, 'url' => null]
            ]) ?>
        </div>
    </div>
    
    <!-- Información Principal -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Información Básica -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-lg font-medium text-gray-900 flex items-center">
                        <i class="bi bi-briefcase mr-2 text-blue-600"></i>
                        Información del Cargo
                    </h3>
                </div>
                
                <div class="p-6">
                    <dl class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <!-- Nombre -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500 flex items-center">
                                <i class="bi bi-briefcase mr-2"></i>
                                Nombre
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900 font-semibold"><?= e($position->nombre) ?></dd>
                        </div>
                        
                        <!-- Departamento -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500 flex items-center">
                                <i class="bi bi-building mr-2"></i>
                                Departamento
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <?php if ($position->departamento): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        <i class="bi bi-building mr-1"></i>
                                        <?= e($position->departamento->nombre) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-gray-500 italic">Sin departamento</span>
                                <?php endif; ?>
                            </dd>
                        </div>
                        
                        <!-- Estado -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500 flex items-center">
                                <i class="bi bi-toggle-on mr-2"></i>
                                Estado
                            </dt>
                            <dd class="mt-1">
                                <?php if ($position->activo): ?>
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
                            </dd>
                        </div>
                        
                        <!-- Fecha de Creación -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500 flex items-center">
                                <i class="bi bi-calendar-plus mr-2"></i>
                                Creado
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <?= $position->created_at ? date('d/m/Y H:i', strtotime($position->created_at)) : 'N/A' ?>
                            </dd>
                        </div>
                    </dl>
                    
                    <!-- Descripción -->
                    <?php if ($position->descripcion): ?>
                        <div class="mt-6">
                            <dt class="text-sm font-medium text-gray-500 flex items-center mb-2">
                                <i class="bi bi-card-text mr-2"></i>
                                Descripción
                            </dt>
                            <dd class="text-sm text-gray-900 bg-gray-50 p-4 rounded-lg border">
                                <?= nl2br(e($position->descripcion)) ?>
                            </dd>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Panel Lateral -->
        <div class="space-y-6">
            <!-- Estadísticas -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-lg font-medium text-gray-900 flex items-center">
                        <i class="bi bi-graph-up mr-2 text-green-600"></i>
                        Estadísticas
                    </h3>
                </div>
                
                <div class="p-6">
                    <div class="space-y-4">
                        <!-- Total de Empleados -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <i class="bi bi-people text-blue-600"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900">Empleados</p>
                                    <p class="text-xs text-gray-500">Con este cargo</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-2xl font-bold text-gray-900"><?= $position->usuarios_count ?? 0 ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Acciones Rápidas -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-lg font-medium text-gray-900 flex items-center">
                        <i class="bi bi-lightning mr-2 text-yellow-600"></i>
                        Acciones Rápidas
                    </h3>
                </div>
                
                <div class="p-6 space-y-3">
                    <a href="<?= url('/positions/' . $position->id . '/edit') ?>" 
                       class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                        <i class="bi bi-pencil mr-2"></i>
                        Editar Cargo
                    </a>
                    
                    <a href="<?= url('/positions') ?>" 
                       class="w-full inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                        <i class="bi bi-list mr-2"></i>
                        Ver Todos los Cargos
                    </a>
                    
                    <button onclick="confirmDelete(<?= $position->id ?>)" 
                            class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200">
                        <i class="bi bi-trash mr-2"></i>
                        Eliminar Cargo
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Lista de Empleados (si hay) -->
    <?php if (isset($position->usuarios) && $position->usuarios->count() > 0): ?>
        <div class="mt-8">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-lg font-medium text-gray-900 flex items-center">
                        <i class="bi bi-people mr-2 text-blue-600"></i>
                        Empleados con este Cargo
                    </h3>
                    <p class="text-sm text-gray-500 mt-1"><?= $position->usuarios->count() ?> empleado(s) con este cargo</p>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Empleado</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Departamento</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($position->usuarios as $usuario): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center">
                                                <i class="bi bi-person text-gray-600"></i>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900"><?= e($usuario->nombre . ' ' . $usuario->apellido) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?= e($usuario->email) ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?= e($usuario->departamento->nombre ?? 'Sin departamento') ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if ($usuario->activo): ?>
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
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php $this->stop(); ?>

<?php $this->start('scripts') ?>
<script>
// Función para confirmar eliminación con SweetAlert2
function confirmDelete(id) {
    Swal.fire({
        title: '¿Eliminar cargo?',
        text: 'Esta acción no se puede deshacer',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Eliminando...',
                text: 'Por favor espere',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            fetch(`/positions/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: '¡Eliminado!',
                        text: 'El cargo ha sido eliminado correctamente',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = '/positions';
                    });
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: data.message || 'Error al eliminar el cargo',
                        icon: 'error'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error',
                    text: 'Error de conexión al eliminar el cargo',
                    icon: 'error'
                });
            });
        }
    });
}
</script>
<?php $this->stop() ?>
