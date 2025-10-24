<?php
$title = 'Gestión de Departamentos';
$active = 'departments';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('styles') ?>
    <style>
        .table-container {
            overflow-x: auto;
        }
        .table-search {
            margin-bottom: 1rem;
        }
        .table-search input {
            width: 100%;
            max-width: 300px;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            font-size: 0.875rem;
        }
        .table-search input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        #departmentsTable tbody tr:hover {
            background-color: #f9fafb;
        }
    </style>
<?php $this->stop() ?>

<?php $this->start('main_content'); ?>

<!-- Header Optimizado con Breadcrumb -->
<div class="mb-8 relative overflow-hidden">
    <div class="bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 rounded-2xl shadow-2xl p-8">
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="dept-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                        <circle cx="20" cy="20" r="2" fill="white"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#dept-pattern)"/>
            </svg>
        </div>
        
        <div class="relative z-10">
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6 mb-6">
                <div class="flex items-start space-x-4 flex-1">
                    <div class="hidden md:block p-4 bg-white/10 backdrop-blur-sm rounded-2xl">
                        <i class="bi bi-building text-4xl text-white"></i>
                    </div>
                    
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">
                                Gestión de Departamentos
                            </h1>
                            <span class="hidden md:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm">
                                <i class="bi bi-database mr-1"></i>
                                <?= count($departments ?? []) ?> departamentos
                            </span>
                        </div>
                        <p class="text-blue-100 text-base md:text-lg">
                            Administra la estructura organizacional
                        </p>
                    </div>
                </div>
                
                <div class="flex flex-row gap-3 md:self-start">
                    <button onclick="exportDepartments()" 
                            class="inline-flex items-center justify-center px-5 py-3 bg-white/10 hover:bg-white/20 text-white rounded-xl font-medium transition-all duration-200 backdrop-blur-sm border border-white/20 hover:border-white/30 hover:scale-105 transform">
                        <i class="bi bi-download mr-2"></i>
                        <span class="hidden sm:inline">Exportar</span>
                    </button>
                    
                    <a href="<?= url('/departments/create') ?>" 
                       class="inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-gray-50 text-blue-600 rounded-xl font-semibold transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105 transform">
                        <i class="bi bi-plus-circle-fill mr-2 text-lg"></i>
                        Nuevo
                    </a>
                </div>
            </div>
            
            <div class="flex items-center text-sm text-blue-200">
                <?= breadcrumb_manual([
                    ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                    ['text' => 'Departamentos', 'url' => null]
                ]) ?>
            </div>
        </div>
    </div>
</div>

<!-- Department Statistics Section - Diseño Creativo -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <div class="relative overflow-hidden bg-gradient-to-br from-blue-50 via-blue-100 to-indigo-100 rounded-2xl shadow-sm border border-blue-200/50 backdrop-blur-sm">
        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-400/20 to-indigo-400/20 rounded-full -translate-y-16 translate-x-16"></div>
        <div class="relative p-6">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-2">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-sm">
                            <i class="bi bi-building text-white text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-blue-800">Total Departamentos</p>
                            <p class="text-3xl font-bold text-blue-900"><?= $stats['total'] ?? 0 ?></p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 mt-3">
                        <div class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></div>
                        <span class="text-xs text-blue-800 font-medium">Todos los departamentos</span>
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
                                <?= $stats['active'] ?? 0 ?>
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 mt-3">
                        <div class="w-2 h-2 bg-green-600 rounded-full animate-pulse"></div>
                        <span class="text-xs text-green-800 font-medium">Departamentos activos</span>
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
                            <i class="bi bi-people-fill text-white text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-purple-800">Empleados</p>
                            <p class="text-3xl font-bold text-purple-900">0</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 mt-3">
                        <div class="w-2 h-2 bg-purple-600 rounded-full animate-pulse"></div>
                        <span class="text-xs text-purple-800 font-medium">Total de empleados</span>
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
                <span class="block sm:inline"><?= $this->e($success) ?></span>
            </div>
        <?php endif; ?>
        
        <!-- Búsqueda -->
        <div class="table-search">
            <input type="text" 
                   x-model="searchTerm" 
                   @input="filterTable()"
                   placeholder="Buscar departamentos..." 
                   class="focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>
        
        <div class="table-container" x-data="departmentTable()">
            <table id="departmentsTable" class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descripción</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($departments as $department): ?>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $this->e($department->id) ?></td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900"><?= $this->e($department->nombre) ?></div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            <?= $this->e($department->descripcion ?? 'Sin descripción') ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                <?= $department->activo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                <?= $department->activo ? 'Activo' : 'Inactivo' ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="/departments/<?= $department->id ?>/edit" class="text-blue-600 hover:text-blue-900 mr-3" data-bs-toggle="tooltip" title="Editar">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="#" onclick="confirmDelete(<?= $department->id ?>)" class="text-red-600 hover:text-red-900" data-bs-toggle="tooltip" title="Eliminar">
                                <i class="bi bi-trash"></i>
                            </a>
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
    // Función Alpine.js para la tabla
    function departmentTable() {
        return {
            searchTerm: '',
            
            filterTable() {
                const table = document.getElementById('departmentsTable');
                const rows = table.querySelectorAll('tbody tr');
                const searchTerm = this.searchTerm.toLowerCase();
                
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    if (text.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }
        }
    }

    function confirmDelete(id) {
        Swal.fire({
            title: '¿Eliminar departamento?',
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
                // Mostrar loading
                Swal.fire({
                    title: 'Eliminando...',
                    text: 'Por favor espere',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                fetch(`/departments/${id}`, {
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
                            text: 'El departamento ha sido eliminado correctamente',
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: data.message || 'Error al eliminar el departamento',
                            icon: 'error'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        title: 'Error',
                        text: 'Error de conexión al eliminar el departamento',
                        icon: 'error'
                    });
                });
            }
        });
    }
    
    function exportDepartments(format = 'excel') {
        Swal.fire({
            title: 'Exportar Departamentos',
            text: `¿Exportar en formato ${format.toUpperCase()}?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Sí, exportar',
            cancelButtonText: 'Cancelar',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Mostrar loading
                Swal.fire({
                    title: 'Exportando...',
                    text: 'Generando archivo, por favor espere',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Simular descarga
                setTimeout(() => {
                    window.location.href = `/departments/export?format=${format}`;
                    Swal.fire({
                        title: '¡Exportado!',
                        text: 'El archivo se está descargando',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }, 1000);
            }
        });
    }
</script>
<?php $this->stop() ?>