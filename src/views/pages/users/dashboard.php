<?php
/**
 * Vista de Dashboard de Usuarios
 * Muestra un dashboard centralizado con acceso rápido a todas las secciones de usuarios
 * Incluye estadísticas, usuarios recientes y navegación por secciones
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Dashboard de Usuarios',
    'active' => 'users'
]); ?>

<?php $this->start('main_content'); ?>
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100" x-data="usersManager()">
    
    <!-- Header Optimizado con Breadcrumb -->
    <div class="mb-8 relative overflow-hidden">
        <div class="bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 rounded-2xl shadow-2xl p-8">
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="users-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                            <circle cx="20" cy="20" r="2" fill="white"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#users-pattern)"/>
                </svg>
            </div>
            
            <div class="relative z-10">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6 mb-6">
                    <div class="flex items-start space-x-4 flex-1">
                        <div class="hidden md:block p-4 bg-white/10 backdrop-blur-sm rounded-2xl">
                            <i class="bi bi-people-fill text-4xl text-white"></i>
                        </div>
                        
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">
                                    Dashboard de Usuarios
                                </h1>
                                <span class="hidden md:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm">
                                    <i class="bi bi-database mr-1"></i>
                                    <?= $stats['total_users'] ?? 0 ?> usuarios
                                </span>
                            </div>
                            <p class="text-blue-100 text-base md:text-lg">
                                Centro de control para gestionar todos los usuarios del sistema
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex flex-row gap-3 md:self-start">
                        <button onclick="createNewUser()" 
                                class="inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-gray-50 text-blue-600 rounded-xl font-semibold transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105 transform">
                            <i class="bi bi-person-plus-fill mr-2 text-lg"></i>
                            Nuevo Usuario
                        </button>
                    </div>
                </div>
                
                <div class="flex items-center text-sm text-blue-200">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Usuarios', 'url' => null]
                    ]) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- User Statistics Section - Diseño Creativo -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="relative overflow-hidden bg-gradient-to-br from-blue-50 via-blue-100 to-indigo-100 rounded-2xl shadow-sm border border-blue-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-400/20 to-indigo-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-people-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-blue-800">Total Usuarios</p>
                                <p class="text-3xl font-bold text-blue-900"><?= $stats['total_users'] ?? 0 ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-blue-800 font-medium">Todos los usuarios registrados</span>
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
                                <i class="bi bi-person-check-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-green-800">Usuarios Activos</p>
                                <p class="text-3xl font-bold text-green-900"><?= $stats['active_users'] ?? 0 ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-green-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-green-800 font-medium">Usuarios activos en el sistema</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="relative overflow-hidden bg-gradient-to-br from-orange-50 via-amber-100 to-yellow-100 rounded-2xl shadow-sm border border-orange-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-orange-400/20 to-amber-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-amber-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-shield-fill-check text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-orange-800">Verificados</p>
                                <p class="text-3xl font-bold text-orange-900"><?= $stats['verified_users'] ?? 0 ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-orange-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-orange-800 font-medium">Email verificado</span>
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
                                <i class="bi bi-calendar-plus text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-purple-800">Este Mes</p>
                                <p class="text-3xl font-bold text-purple-900"><?= $stats['users_this_month'] ?? 0 ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-purple-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-purple-800 font-medium">Nuevos usuarios</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Access Cards Section -->
    <div class="mb-10">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-slate-800 flex items-center">
                <i class="bi bi-lightning-fill text-blue-600 mr-3"></i>
                Acceso Rápido
            </h2>
            <div class="text-sm text-slate-500">
                Navega directamente a las secciones de usuarios
            </div>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
            <!-- Lista de Usuarios -->
            <a href="<?= url('/users') ?>" class="group relative overflow-hidden bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl border border-gray-200 hover:border-blue-300 transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex flex-col items-center text-center">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-100 to-blue-200 rounded-2xl flex items-center justify-center mb-4 group-hover:from-blue-500 group-hover:to-blue-600 transition-all duration-300">
                        <i class="bi bi-list-ul text-blue-600 group-hover:text-white text-xl"></i>
                    </div>
                    <span class="font-semibold text-slate-800 text-sm mb-1">Lista</span>
                    <span class="text-xs text-slate-500">Ver todos los usuarios</span>
                </div>
                <div class="absolute inset-0 bg-gradient-to-br from-blue-500/0 to-blue-500/0 group-hover:from-blue-500/5 group-hover:to-blue-500/10 transition-all duration-300"></div>
            </a>

            <!-- Perfiles -->
            <a href="<?= url('/users/profiles') ?>" class="group relative overflow-hidden bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl border border-gray-200 hover:border-green-300 transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex flex-col items-center text-center">
                    <div class="w-14 h-14 bg-gradient-to-br from-green-100 to-green-200 rounded-2xl flex items-center justify-center mb-4 group-hover:from-green-500 group-hover:to-green-600 transition-all duration-300">
                        <i class="bi bi-person-badge text-green-600 group-hover:text-white text-xl"></i>
                    </div>
                    <span class="font-semibold text-slate-800 text-sm mb-1">Perfiles</span>
                    <span class="text-xs text-slate-500">Gestión de perfiles</span>
                </div>
                <div class="absolute inset-0 bg-gradient-to-br from-green-500/0 to-green-500/0 group-hover:from-green-500/5 group-hover:to-green-500/10 transition-all duration-300"></div>
            </a>

            <!-- Grupos -->
            <a href="<?= url('/users/groups') ?>" class="group relative overflow-hidden bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl border border-gray-200 hover:border-purple-300 transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex flex-col items-center text-center">
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-100 to-purple-200 rounded-2xl flex items-center justify-center mb-4 group-hover:from-purple-500 group-hover:to-purple-600 transition-all duration-300">
                        <i class="bi bi-people text-purple-600 group-hover:text-white text-xl"></i>
                    </div>
                    <span class="font-semibold text-slate-800 text-sm mb-1">Grupos</span>
                    <span class="text-xs text-slate-500"><?= $stats['total_groups'] ?? 0 ?> grupos</span>
                </div>
                <div class="absolute inset-0 bg-gradient-to-br from-purple-500/0 to-purple-500/0 group-hover:from-purple-500/5 group-hover:to-purple-500/10 transition-all duration-300"></div>
            </a>

            <!-- Certificados -->
            <a href="<?= url('/users/certificates') ?>" class="group relative overflow-hidden bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl border border-gray-200 hover:border-orange-300 transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex flex-col items-center text-center">
                    <div class="w-14 h-14 bg-gradient-to-br from-orange-100 to-orange-200 rounded-2xl flex items-center justify-center mb-4 group-hover:from-orange-500 group-hover:to-orange-600 transition-all duration-300">
                        <i class="bi bi-award text-orange-600 group-hover:text-white text-xl"></i>
                    </div>
                    <span class="font-semibold text-slate-800 text-sm mb-1">Certificados</span>
                    <span class="text-xs text-slate-500"><?= $stats['total_certificates'] ?? 0 ?> certificados</span>
                </div>
                <div class="absolute inset-0 bg-gradient-to-br from-orange-500/0 to-orange-500/0 group-hover:from-orange-500/5 group-hover:to-orange-500/10 transition-all duration-300"></div>
            </a>

            <!-- Configuraciones -->
            <a href="<?= url('/users/settings') ?>" class="group relative overflow-hidden bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl border border-gray-200 hover:border-teal-300 transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex flex-col items-center text-center">
                    <div class="w-14 h-14 bg-gradient-to-br from-teal-100 to-teal-200 rounded-2xl flex items-center justify-center mb-4 group-hover:from-teal-500 group-hover:to-teal-600 transition-all duration-300">
                        <i class="bi bi-gear text-teal-600 group-hover:text-white text-xl"></i>
                    </div>
                    <span class="font-semibold text-slate-800 text-sm mb-1">Configuración</span>
                    <span class="text-xs text-slate-500">Ajustes del sistema</span>
                </div>
                <div class="absolute inset-0 bg-gradient-to-br from-teal-500/0 to-teal-500/0 group-hover:from-teal-500/5 group-hover:to-teal-500/10 transition-all duration-300"></div>
            </a>
        </div>
    </div>

    <!-- Recent Users Section -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Usuarios Recientes</h3>
                    <p class="text-sm text-gray-500">Últimos usuarios registrados en el sistema</p>
                </div>
                <div class="flex items-center space-x-2">
                    <button onclick="refreshUsers()" class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <i class="bi bi-arrow-clockwise mr-2"></i>
                        Actualizar
                    </button>
                    <a href="<?= url('/users') ?>" class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <i class="bi bi-list-ul mr-2"></i>
                        Ver Todos
                    </a>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <?php if (!empty($recentUsers)): ?>
                <div class="space-y-4">
                    <?php foreach ($recentUsers as $user): ?>
                        <div class="bg-gradient-to-r from-<?= $this->getRoleColor($user['role']) ?>-50 to-<?= $this->getRoleColor($user['role']) ?>-100 rounded-xl p-4 border-l-4 border-<?= $this->getRoleColor($user['role']) ?>-500 hover:shadow-md transition-all duration-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <img src="<?= $user['avatar'] ?>" alt="<?= e($user['name']) ?>" class="w-12 h-12 rounded-full border-2 border-white shadow-sm">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-3 mb-1">
                                            <h4 class="font-semibold text-gray-900"><?= e($user['name']) ?></h4>
                                            <span class="px-2 py-1 bg-<?= $this->getRoleColor($user['role']) ?>-100 text-<?= $this->getRoleColor($user['role']) ?>-700 rounded text-xs font-medium">
                                                <i class="<?= $this->getRoleIcon($user['role']) ?> mr-1"></i>
                                                <?= e($user['role']) ?>
                                            </span>
                                            <span class="px-2 py-1 bg-<?= $this->getStatusColor($user['status']) ?>-100 text-<?= $this->getStatusColor($user['status']) ?>-700 rounded text-xs font-medium">
                                                <?= ucfirst($user['status']) ?>
                                            </span>
                                        </div>
                                        <p class="text-sm text-gray-600">
                                            <?= e($user['email']) ?> • Registrado <?= $user['created_at'] ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <?php if ($user['verified']): ?>
                                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs font-medium">
                                            <i class="bi bi-check-circle mr-1"></i>
                                            Verificado
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded text-xs font-medium">
                                            <i class="bi bi-clock mr-1"></i>
                                            Pendiente
                                        </span>
                                    <?php endif; ?>
                                    <button onclick="viewUser(<?= $user['id'] ?>)" class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">
                                        Ver Perfil
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-12">
                    <i class="bi bi-inbox text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No hay usuarios recientes</h3>
                    <p class="text-gray-500 mb-6">No se han registrado usuarios en el sistema recientemente.</p>
                    <button onclick="createNewUser()" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="bi bi-person-plus mr-2"></i>
                        Crear Primer Usuario
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php $this->stop(); ?>

<?php $this->start('scripts') ?>
<script>
function usersManager() {
    return {
        // Datos del dashboard
        stats: <?= json_encode($stats ?? []) ?>,
        recentUsers: <?= json_encode($recentUsers ?? []) ?>,
        roleStats: <?= json_encode($roleStats ?? []) ?>,
        
        // Funciones de utilidad
        getRoleColor(role) {
            const colors = {
                'Administrador': 'red',
                'Moderador': 'orange',
                'Editor': 'blue',
                'Usuario': 'green',
                'Invitado': 'gray'
            };
            return colors[role] || 'gray';
        },
        
        getStatusColor(status) {
            const colors = {
                'active': 'green',
                'inactive': 'red',
                'pending': 'yellow',
                'suspended': 'orange',
                'banned': 'red'
            };
            return colors[status] || 'gray';
        }
    }
}

// Funciones globales para el dashboard
function createNewUser() {
    console.log('🆕 Creando nuevo usuario...');
    window.location.href = '/users/create';
}

function viewUser(userId) {
    console.log(`👁️ Viendo usuario: ${userId}`);
    window.location.href = `/users/${userId}`;
}

function refreshUsers() {
    console.log('🔄 Actualizando usuarios...');
    
    // Mostrar loading
    Swal.fire({
        title: 'Actualizando...',
        text: 'Cargando usuarios recientes',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Simular actualización (en una implementación real, harías una petición AJAX)
    setTimeout(() => {
        Swal.close();
        location.reload();
    }, 1500);
}

// Exponer funciones globalmente
window.createNewUser = createNewUser;
window.viewUser = viewUser;
window.refreshUsers = refreshUsers;

console.log('✅ Dashboard de Usuarios inicializado correctamente');
</script>
<?php $this->stop() ?>
