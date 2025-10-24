<?php
$title = 'Detalles del Grupo de Usuarios';
$active = 'user-groups';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>
<div class="flex flex-col lg:flex-row gap-6">
    <!-- Contenido Principal -->
    <div class="flex-1">
        <!-- Header -->
        <div class="mb-8 bg-gradient-to-r from-purple-600 to-indigo-700 rounded-lg p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-white">Detalles del Grupo</h1>
                    <p class="text-purple-100 mt-2">Información completa del grupo de usuarios</p>
                    <p class="text-purple-200 text-sm mt-1">ID: <?= e($group->id) ?></p>
                </div>
                <div class="flex space-x-3">
                    <a href="<?= url('/user-groups/' . $group->id . '/edit') ?>" class="bg-white hover:bg-gray-100 text-purple-600 px-6 py-3 rounded-lg font-medium flex items-center transition-colors shadow-md">
                        <i class="bi bi-pencil-square mr-2"></i>
                        Editar
                    </a>
                    <button type="button" onclick="confirmDelete(<?= $group->id ?>)" class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-lg font-medium flex items-center transition-colors shadow-md">
                        <i class="bi bi-trash mr-2"></i>
                        Eliminar
                    </button>
                </div>
            </div>
            
            <!-- Breadcrumb Manual -->
            <div class="flex items-center text-sm text-purple-200 mt-4">
                <?= breadcrumb_manual([
                    ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                    ['text' => 'Grupos de Usuarios', 'url' => '/user-groups'],
                    ['text' => e($group->nombre), 'url' => null]
                ]) ?>
            </div>
        </div>

        <!-- Información del Grupo -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
            <h3 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
                <i class="bi bi-info-circle mr-2 text-purple-600"></i>Información General
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">
                <div>
                    <p class="font-medium">Nombre:</p>
                    <p class="text-lg"><?= e($group->nombre) ?></p>
                </div>
                <div>
                    <p class="font-medium">Estado:</p>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?= $group->activo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                        <i class="bi <?= $group->activo ? 'bi-check-circle' : 'bi-x-circle' ?> mr-1"></i>
                        <?= $group->activo ? 'Activo' : 'Inactivo' ?>
                    </span>
                </div>
                <div>
                    <p class="font-medium">Creado el:</p>
                    <p><?= e($group->created_at) ?></p>
                </div>
                <div>
                    <p class="font-medium">Última Actualización:</p>
                    <p><?= e($group->updated_at) ?></p>
                </div>
            </div>
            <div class="mt-6">
                <p class="font-medium">Descripción:</p>
                <p class="text-gray-800 mt-1"><?= e($group->descripcion ?? 'Sin descripción.') ?></p>
            </div>
        </div>

        <!-- Lista de Usuarios -->
        <?php if (!empty($group->usuarios) && $group->usuarios->count() > 0): ?>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="bi bi-people mr-2 text-purple-600"></i>Usuarios del Grupo (<?= $group->usuarios->count() ?>)
                </h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($group->usuarios as $user): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <?= e($user->nombre) ?> <?= e($user->apellido) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?= e($user->email) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        <?= $user->activo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                        <?= $user->activo ? 'Activo' : 'Inactivo' ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="<?= url('/users/' . $user->id) ?>" class="text-purple-600 hover:text-purple-900" title="Ver Usuario">
                                        <i class="bi bi-person-lines-fill"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6 text-center text-gray-500">
                <i class="bi bi-person-x text-2xl mb-2"></i>
                <p>No hay usuarios asignados a este grupo.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Sidebar de Estadísticas y Acciones Rápidas -->
    <div class="lg:w-1/3 w-full">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 sticky top-4">
            <h3 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
                <i class="bi bi-bar-chart-line mr-2 text-purple-600"></i>Estadísticas del Grupo
            </h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-3 bg-purple-50 rounded-lg">
                    <span class="text-purple-800 font-medium flex items-center">
                        <i class="bi bi-people mr-2"></i>Total Usuarios
                    </span>
                    <span class="text-purple-900 font-bold text-lg"><?= $group->usuarios->count() ?></span>
                </div>
                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                    <span class="text-green-800 font-medium flex items-center">
                        <i class="bi bi-check-circle mr-2"></i>Activos
                    </span>
                    <span class="text-green-900 font-bold text-lg"><?= $group->usuarios->where('activo', true)->count() ?></span>
                </div>
                <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                    <span class="text-red-800 font-medium flex items-center">
                        <i class="bi bi-x-circle mr-2"></i>Inactivos
                    </span>
                    <span class="text-red-900 font-bold text-lg"><?= $group->usuarios->where('activo', false)->count() ?></span>
                </div>
            </div>
            
            <h3 class="text-xl font-semibold text-gray-900 mt-8 mb-4 flex items-center">
                <i class="bi bi-lightning-charge mr-2 text-purple-600"></i>Acciones Rápidas
            </h3>
            <div class="space-y-3">
                <a href="<?= url('/user-groups/' . $group->id . '/edit') ?>" class="block w-full text-center bg-purple-500 hover:bg-purple-600 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                    Editar Grupo
                </a>
                <a href="<?= url('/user-groups') ?>" class="block w-full text-center bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-lg transition-colors">
                    Ver Lista de Grupos
                </a>
                <button type="button" onclick="confirmDelete(<?= $group->id ?>)" class="block w-full text-center bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                    Eliminar Grupo
                </button>
            </div>
        </div>
    </div>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts') ?>
<script>
// Función para confirmar eliminación con SweetAlert2
function confirmDelete(id) {
    Swal.fire({
        title: '¿Eliminar grupo?',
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

            fetch(`/user-groups/${id}`, {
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
                        text: 'El grupo ha sido eliminado correctamente',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = '/user-groups';
                    });
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: data.message || 'Error al eliminar el grupo',
                        icon: 'error'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error',
                    text: 'Error de conexión al eliminar el grupo',
                    icon: 'error'
                });
            });
        }
    });
}
</script>
<?php $this->stop() ?>
