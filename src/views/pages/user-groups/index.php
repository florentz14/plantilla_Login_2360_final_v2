<?php
$title = 'Gestión de Grupos de Usuarios';
$active = 'user-groups';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>
<!-- Header -->
<div class="mb-8 bg-gradient-to-r from-purple-600 to-indigo-700 rounded-lg p-6 shadow-lg">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Gestión de Grupos de Usuarios</h1>
            <p class="text-purple-100 mt-2">Administra los grupos y sus miembros</p>
            <span class="hidden md:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm">
                <i class="bi bi-people mr-1"></i>
                <?= $groups->count() ?> grupos
            </span>
        </div>
        <div class="flex space-x-3">
            <a href="<?= url('/user-groups/create') ?>" class="bg-white hover:bg-gray-100 text-purple-600 px-6 py-3 rounded-lg font-medium flex items-center transition-colors shadow-md">
                <i class="bi bi-plus-circle mr-2"></i>
                Nuevo Grupo
            </a>
            <button onclick="exportGroups('csv')" class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg font-medium flex items-center transition-colors shadow-md">
                <i class="bi bi-download mr-2"></i>
                Exportar CSV
            </button>
        </div>
    </div>
    
    <!-- Breadcrumb Manual -->
    <div class="flex items-center text-sm text-purple-200 mt-4">
        <?= breadcrumb_manual([
            ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
            ['text' => 'Grupos de Usuarios', 'url' => null]
        ]) ?>
    </div>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Grupos -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-people text-purple-600 text-xl"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Total Grupos</p>
                <p class="text-3xl font-bold text-purple-900"><?= $stats['total'] ?></p>
            </div>
        </div>
    </div>

    <!-- Grupos Activos -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Activos</p>
                <p class="text-3xl font-bold text-green-900"><?= $stats['active'] ?></p>
            </div>
        </div>
    </div>

    <!-- Con Usuarios -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-person-check text-blue-600 text-xl"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Con Usuarios</p>
                <p class="text-3xl font-bold text-blue-900"><?= $stats['with_users'] ?></p>
            </div>
        </div>
    </div>

    <!-- Grupos Vacíos -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-person-x text-orange-600 text-xl"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Vacíos</p>
                <p class="text-3xl font-bold text-orange-900"><?= $stats['inactive'] ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Search and Filters -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
        <div class="flex-1 max-w-md">
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="bi bi-search text-gray-400"></i>
                </div>
                <input type="text" 
                       id="searchInput" 
                       class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-purple-500 focus:border-purple-500"
                       placeholder="Buscar grupos..."
                       value="<?= e($search) ?>">
            </div>
        </div>
        <div class="flex space-x-3">
            <button onclick="clearSearch()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                <i class="bi bi-x-circle mr-1"></i>
                Limpiar
            </button>
        </div>
    </div>
</div>

<!-- Groups Table -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <i class="bi bi-hash mr-1"></i>ID
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <i class="bi bi-people mr-1"></i>Nombre
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <i class="bi bi-card-text mr-1"></i>Descripción
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <i class="bi bi-person-check mr-1"></i>Usuarios
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <i class="bi bi-toggle-on mr-1"></i>Estado
                    </th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <i class="bi bi-gear mr-1"></i>Acciones
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if ($groups->count() > 0): ?>
                    <?php foreach ($groups as $group): ?>
                    <tr class="group-row hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= e($group->id) ?></td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900"><?= e($group->nombre) ?></div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            <?= e($group->descripcion ?? 'Sin descripción') ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                <i class="bi bi-person mr-1"></i>
                                <?= $group->usuarios->count() ?> usuarios
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                <?= $group->activo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                <?= $group->activo ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="<?= url('/user-groups/' . $group->id) ?>" 
                                   class="text-blue-600 hover:text-blue-900" 
                                   title="Ver detalles">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?= url('/user-groups/' . $group->id . '/edit') ?>" 
                                   class="text-indigo-600 hover:text-indigo-900" 
                                   title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button onclick="confirmDelete(<?= $group->id ?>)" 
                                        class="text-red-600 hover:text-red-900" 
                                        title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <i class="bi bi-people text-4xl mb-4 block"></i>
                            <p class="text-lg font-medium">No hay grupos de usuarios</p>
                            <p class="text-sm">Comienza creando tu primer grupo de usuarios</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Inicializando gestión de grupos de usuarios...');
    
    // Configurar búsqueda en tiempo real
    const searchInput = document.getElementById('searchInput');
    const tableRows = document.querySelectorAll('.group-row');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
        
        console.log('✅ Búsqueda en tiempo real configurada');
    }
    
    console.log('✅ Gestión de grupos de usuarios inicializada correctamente');
});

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
                        location.reload();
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

// Función para exportar con SweetAlert2
function exportGroups(format = 'csv') {
    Swal.fire({
        title: 'Exportar Grupos',
        text: `¿Desea exportar los grupos en formato ${format.toUpperCase()}?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Sí, exportar',
        cancelButtonText: 'Cancelar',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Exportando...',
                text: 'Generando archivo de exportación',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });
            
            // Simular exportación (reemplazar con lógica real)
            setTimeout(() => {
                window.location.href = `/user-groups/export-csv`;
                Swal.close();
            }, 1500);
        }
    });
}

// Función para limpiar búsqueda
function clearSearch() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.value = '';
        searchInput.dispatchEvent(new Event('input'));
    }
}
</script>
<?php $this->stop() ?>
