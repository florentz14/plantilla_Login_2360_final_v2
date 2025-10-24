<?php
$title = 'Gestión de Cargos';
$active = 'positions';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>

<!-- Header Optimizado con Breadcrumb -->
<div class="mb-8 relative overflow-hidden">
    <div class="bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 rounded-2xl shadow-2xl p-8">
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="pos-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                        <circle cx="20" cy="20" r="2" fill="white"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#pos-pattern)"/>
            </svg>
        </div>
        
        <div class="relative z-10">
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6 mb-6">
                <div class="flex items-start space-x-4 flex-1">
                    <div class="hidden md:block p-4 bg-white/10 backdrop-blur-sm rounded-2xl">
                        <i class="bi bi-briefcase-fill text-4xl text-white"></i>
                    </div>
                    
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">
                                Gestión de Cargos
                            </h1>
                            <span class="hidden md:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm">
                                <i class="bi bi-database mr-1"></i>
                                <?= $positions->count() ?> cargos
                            </span>
                        </div>
                        <p class="text-blue-100 text-base md:text-lg">
                            Administra los cargos y posiciones de la organización
                        </p>
                    </div>
                </div>
                
                <div class="flex flex-row gap-3 md:self-start">
                    <button onclick="exportPositions()" 
                            class="inline-flex items-center justify-center px-5 py-3 bg-white/10 hover:bg-white/20 text-white rounded-xl font-medium transition-all duration-200 backdrop-blur-sm border border-white/20 hover:border-white/30 hover:scale-105 transform">
                        <i class="bi bi-download mr-2"></i>
                        <span class="hidden sm:inline">Exportar</span>
                    </button>
                    
                    <a href="<?= url('/positions/create') ?>" 
                       class="inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-gray-50 text-blue-600 rounded-xl font-semibold transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105 transform">
                        <i class="bi bi-plus-circle-fill mr-2 text-lg"></i>
                        Nuevo
                    </a>
                </div>
            </div>
            
            <div class="flex items-center text-sm text-blue-200">
                <?= breadcrumb_manual([
                    ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                    ['text' => 'Cargos', 'url' => null]
                ]) ?>
            </div>
        </div>
    </div>
</div>

<!-- Position Statistics Section - Diseño Creativo -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <div class="relative overflow-hidden bg-gradient-to-br from-blue-50 via-blue-100 to-indigo-100 rounded-2xl shadow-sm border border-blue-200/50 backdrop-blur-sm">
        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-400/20 to-indigo-400/20 rounded-full -translate-y-16 translate-x-16"></div>
        <div class="relative p-6">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-2">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-sm">
                            <i class="bi bi-briefcase-fill text-white text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-blue-800">Total Cargos</p>
                            <p class="text-3xl font-bold text-blue-900"><?= $positions->count() ?></p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 mt-3">
                        <div class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></div>
                        <span class="text-xs text-blue-800 font-medium">Todos los cargos</span>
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
                            <i class="bi bi-check-circle-fill text-white text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-green-800">Activos</p>
                            <p class="text-3xl font-bold text-green-900">
                                <?= count(array_filter($positions->toArray(), fn($p) => $p->activo === true)) ?>
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 mt-3">
                        <div class="w-2 h-2 bg-green-600 rounded-full animate-pulse"></div>
                        <span class="text-xs text-green-800 font-medium">Cargos activos</span>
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
                            <i class="bi bi-person-workspace text-white text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-purple-800">Ocupados</p>
                            <p class="text-3xl font-bold text-purple-900">0</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 mt-3">
                        <div class="w-2 h-2 bg-purple-600 rounded-full animate-pulse"></div>
                        <span class="text-xs text-purple-800 font-medium">Cargos con empleados</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="p-6">
        <?php if (isset($success)): ?>
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline"><?= e($success) ?></span>
            </div>
        <?php endif; ?>
        
        <!-- Search Box -->
        <div class="mb-6">
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="bi bi-search text-gray-400"></i>
                </div>
                <input type="text" id="searchInput" 
                       class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 sm:text-sm" 
                       placeholder="Buscar cargos...">
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table id="positionsTable" class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Departamento</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descripción</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($positions as $position): ?>
                    <tr class="position-row">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= e($position->id) ?></td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900"><?= e($position->nombre) ?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900"><?= e($position->departamento->nombre ?? 'Sin departamento') ?></div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            <?= e($position->descripcion ?? 'Sin descripción') ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                <?= $position->activo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                <?= $position->activo ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="<?= url('/positions/' . $position->id) ?>" 
                                   class="text-blue-600 hover:text-blue-900 p-1 rounded" 
                                   title="Ver detalles">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?= url('/positions/' . $position->id . '/edit') ?>" 
                                   class="text-indigo-600 hover:text-indigo-900 p-1 rounded" 
                                   title="Editar">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <button onclick="confirmDelete(<?= $position->id ?>)" 
                                        class="text-red-600 hover:text-red-900 p-1 rounded" 
                                        title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Inicializando gestión de cargos...');
    
    // Configurar búsqueda en tiempo real
    const searchInput = document.getElementById('searchInput');
    const tableRows = document.querySelectorAll('.position-row');
    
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
    
    console.log('✅ Gestión de cargos inicializada correctamente');
});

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
                        location.reload();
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

// Función para exportar con SweetAlert2
function exportPositions(format = 'excel') {
    Swal.fire({
        title: 'Exportar Cargos',
        text: `¿Desea exportar los cargos en formato ${format.toUpperCase()}?`,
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
                window.location.href = `/positions/export?format=${format}`;
                Swal.close();
            }, 1500);
        }
    });
}
</script>
<?php $this->stop() ?>
