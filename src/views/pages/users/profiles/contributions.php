<?php
/**
 * Mis Contribuciones
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Mis Contribuciones',
    'active' => 'profile'
]); ?>

<?php $this->start('main_content'); ?>

<!-- Header Section -->
<div class="bg-gradient-to-r from-green-600 to-green-700 rounded-lg shadow-sm">
    <div class="px-6 py-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl font-bold text-white">Mis Contribuciones</h1>
                <p class="mt-1 text-sm text-green-100">
                    Revisa tu actividad y contribuciones al sistema
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <button type="button" onclick="refreshContributions()"
                        class="inline-flex items-center justify-center px-4 py-2 bg-white text-green-600 border border-transparent rounded-lg font-semibold text-sm hover:bg-green-50 focus:bg-green-50 active:bg-green-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-green-600 transition ease-in-out duration-150 shadow-sm">
                    <i class="bi bi-arrow-clockwise mr-2"></i>
                    Actualizar
                </button>
                <a href="<?= url('/profile') ?>"
                   class="inline-flex items-center justify-center px-4 py-2 bg-green-500 text-white border border-transparent rounded-lg font-semibold text-sm hover:bg-green-400 focus:bg-green-400 active:bg-green-600 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-green-600 transition ease-in-out duration-150 shadow-sm">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Volver al Perfil
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Stats Overview -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-6">
    <!-- Issues Created -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-bug text-blue-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Issues Creados</p>
                <p class="text-2xl font-bold text-gray-900">24</p>
            </div>
        </div>
    </div>

    <!-- Issues Resolved -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-check-circle text-green-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Issues Resueltos</p>
                <p class="text-2xl font-bold text-gray-900">18</p>
            </div>
        </div>
    </div>

    <!-- Blog Posts -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-file-text text-purple-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Posts del Blog</p>
                <p class="text-2xl font-bold text-gray-900">12</p>
            </div>
        </div>
    </div>

    <!-- Comments -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <i class="bi bi-chat-dots text-yellow-600"></i>
                </div>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-500">Comentarios</p>
                <p class="text-2xl font-bold text-gray-900">156</p>
            </div>
        </div>
    </div>
</div>

<!-- Contribution Timeline -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-gray-900">Timeline de Contribuciones</h3>
        <div class="flex space-x-2">
            <select id="timeFilter" class="px-3 py-1 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500">
                <option value="week">Esta Semana</option>
                <option value="month">Este Mes</option>
                <option value="year">Este Año</option>
                <option value="all">Todo el Tiempo</option>
            </select>
        </div>
    </div>

    <div class="space-y-4">
        <!-- Today -->
        <div class="border-l-4 border-green-500 pl-4">
            <div class="text-sm font-medium text-gray-900">Hoy</div>
            <div class="space-y-2 mt-2">
                <div class="flex items-center p-3 bg-green-50 rounded-lg">
                    <i class="bi bi-bug text-green-600 mr-3"></i>
                    <div class="flex-1">
                        <div class="font-medium text-gray-900">Issue creado: "Error en login"</div>
                        <div class="text-sm text-gray-500">Hace 2 horas</div>
                    </div>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Nuevo</span>
                </div>
                
                <div class="flex items-center p-3 bg-blue-50 rounded-lg">
                    <i class="bi bi-chat-dots text-blue-600 mr-3"></i>
                    <div class="flex-1">
                        <div class="font-medium text-gray-900">Comentario en "Optimización de base de datos"</div>
                        <div class="text-sm text-gray-500">Hace 4 horas</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Yesterday -->
        <div class="border-l-4 border-blue-500 pl-4">
            <div class="text-sm font-medium text-gray-900">Ayer</div>
            <div class="space-y-2 mt-2">
                <div class="flex items-center p-3 bg-green-50 rounded-lg">
                    <i class="bi bi-check-circle text-green-600 mr-3"></i>
                    <div class="flex-1">
                        <div class="font-medium text-gray-900">Issue resuelto: "Problema con validación"</div>
                        <div class="text-sm text-gray-500">Ayer a las 15:30</div>
                    </div>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Resuelto</span>
                </div>
                
                <div class="flex items-center p-3 bg-purple-50 rounded-lg">
                    <i class="bi bi-file-text text-purple-600 mr-3"></i>
                    <div class="flex-1">
                        <div class="font-medium text-gray-900">Post publicado: "Guía de Tailwind CSS"</div>
                        <div class="text-sm text-gray-500">Ayer a las 10:15</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- This Week -->
        <div class="border-l-4 border-purple-500 pl-4">
            <div class="text-sm font-medium text-gray-900">Esta Semana</div>
            <div class="space-y-2 mt-2">
                <div class="flex items-center p-3 bg-yellow-50 rounded-lg">
                    <i class="bi bi-star text-yellow-600 mr-3"></i>
                    <div class="flex-1">
                        <div class="font-medium text-gray-900">Feature request: "Integración con API externa"</div>
                        <div class="text-sm text-gray-500">Lunes 25 Oct</div>
                    </div>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Feature</span>
                </div>
                
                <div class="flex items-center p-3 bg-red-50 rounded-lg">
                    <i class="bi bi-exclamation-triangle text-red-600 mr-3"></i>
                    <div class="flex-1">
                        <div class="font-medium text-gray-900">Bug report: "Error en formulario de contacto"</div>
                        <div class="text-sm text-gray-500">Martes 26 Oct</div>
                    </div>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Bug</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Activity Chart -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Actividad por Días</h3>
    <div class="relative h-64 w-full max-w-full overflow-hidden">
        <canvas id="activityChart" class="max-w-full h-full"></canvas>
    </div>
</div>

<!-- Recent Activity -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Actividad Reciente</h3>
    
    <div class="space-y-3">
        <div class="flex items-center p-3 hover:bg-gray-50 rounded-lg transition-colors">
            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                <i class="bi bi-bug text-blue-600"></i>
            </div>
            <div class="flex-1">
                <div class="font-medium text-gray-900">Creaste un nuevo issue</div>
                <div class="text-sm text-gray-500">"Error en validación de formularios" - Hace 2 horas</div>
            </div>
            <div class="text-sm text-gray-400">#1234</div>
        </div>
        
        <div class="flex items-center p-3 hover:bg-gray-50 rounded-lg transition-colors">
            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                <i class="bi bi-check-circle text-green-600"></i>
            </div>
            <div class="flex-1">
                <div class="font-medium text-gray-900">Resolviste un issue</div>
                <div class="text-sm text-gray-500">"Problema con autenticación" - Ayer</div>
            </div>
            <div class="text-sm text-gray-400">#1230</div>
        </div>
        
        <div class="flex items-center p-3 hover:bg-gray-50 rounded-lg transition-colors">
            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                <i class="bi bi-file-text text-purple-600"></i>
            </div>
            <div class="flex-1">
                <div class="font-medium text-gray-900">Publicaste un post</div>
                <div class="text-sm text-gray-500">"Mejores prácticas de desarrollo" - 2 días atrás</div>
            </div>
            <div class="text-sm text-gray-400">Blog</div>
        </div>
        
        <div class="flex items-center p-3 hover:bg-gray-50 rounded-lg transition-colors">
            <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center mr-3">
                <i class="bi bi-chat-dots text-yellow-600"></i>
            </div>
            <div class="flex-1">
                <div class="font-medium text-gray-900">Comentaste en un issue</div>
                <div class="text-sm text-gray-500">"Optimización de consultas SQL" - 3 días atrás</div>
            </div>
            <div class="text-sm text-gray-400">#1225</div>
        </div>
    </div>
</div>

<!-- Achievements -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Logros y Reconocimientos</h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="flex items-center p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
            <i class="bi bi-trophy text-yellow-600 text-2xl mr-3"></i>
            <div>
                <div class="font-medium text-yellow-800">Primer Issue</div>
                <div class="text-sm text-yellow-700">Creaste tu primer issue</div>
            </div>
        </div>
        
        <div class="flex items-center p-4 bg-green-50 border border-green-200 rounded-lg">
            <i class="bi bi-star text-green-600 text-2xl mr-3"></i>
            <div>
                <div class="font-medium text-green-800">Contribuidor Activo</div>
                <div class="text-sm text-green-700">10+ contribuciones este mes</div>
            </div>
        </div>
        
        <div class="flex items-center p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <i class="bi bi-heart text-blue-600 text-2xl mr-3"></i>
            <div>
                <div class="font-medium text-blue-800">Comunidad</div>
                <div class="text-sm text-blue-700">Ayudaste a otros usuarios</div>
            </div>
        </div>
    </div>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function refreshContributions() {
    location.reload();
}

// Activity Chart
const ctx = document.getElementById('activityChart').getContext('2d');
const activityChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'],
        datasets: [{
            label: 'Issues Creados',
            data: [2, 3, 1, 4, 2, 1, 0],
            backgroundColor: 'rgba(59, 130, 246, 0.8)',
            borderColor: 'rgb(59, 130, 246)',
            borderWidth: 1
        }, {
            label: 'Issues Resueltos',
            data: [1, 2, 3, 2, 1, 0, 0],
            backgroundColor: 'rgba(34, 197, 94, 0.8)',
            borderColor: 'rgb(34, 197, 94)',
            borderWidth: 1
        }, {
            label: 'Comentarios',
            data: [5, 8, 3, 6, 4, 2, 1],
            backgroundColor: 'rgba(168, 85, 247, 0.8)',
            borderColor: 'rgb(168, 85, 247)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
            intersect: false,
            mode: 'index'
        },
        plugins: {
            legend: {
                position: 'top',
                labels: {
                    usePointStyle: true,
                    padding: 20,
                    font: {
                        size: 12
                    }
                }
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                titleColor: 'white',
                bodyColor: 'white',
                borderColor: 'rgba(255, 255, 255, 0.1)',
                borderWidth: 1
            }
        },
        scales: {
            x: {
                grid: {
                    display: false
                },
                ticks: {
                    font: {
                        size: 11
                    }
                }
            },
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)'
                },
                ticks: {
                    font: {
                        size: 11
                    }
                }
            }
        },
        layout: {
            padding: {
                top: 10,
                bottom: 10,
                left: 10,
                right: 10
            }
        }
    }
});

// Time filter functionality
document.getElementById('timeFilter').addEventListener('change', function() {
    const filter = this.value;
    console.log('Filtering by:', filter);
    // Implement filtering logic here
});
</script>
<?php $this->stop(); ?>
