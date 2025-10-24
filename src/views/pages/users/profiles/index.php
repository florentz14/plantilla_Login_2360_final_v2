<?php
// Obtener datos del usuario
$user = $user ?? null;
$stats = $stats ?? [];
$notifications = $notifications ?? [];
$recentActivities = $recentActivities ?? [];

// Configurar variables para el layout
$title = 'Mi Perfil';
$headerTitle = 'Mi Perfil';
$headerDescription = 'Gestiona tu información personal y configuración de cuenta';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'headerTitle' => $headerTitle,
    'headerDescription' => $headerDescription
]); ?>

<?php $this->start('main_content'); ?>

<!-- Breadcrumb Manual -->
<div class="flex items-center text-sm text-blue-200 mb-6">
    <?= breadcrumb_manual([
        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
        ['text' => 'Usuarios', 'url' => '/users'],
        ['text' => 'Mi Perfil', 'url' => null]
    ]) ?>
</div>

<!-- Header del Perfil -->
<div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 mb-8 shadow-xl" data-aos="fade-down" data-aos-duration="800">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <?php if ($user && $user->avatar): ?>
                    <img src="<?= $user->avatar_url ?>" alt="Avatar" class="w-20 h-20 rounded-full object-cover">
                <?php else: ?>
                    <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                        <?= $user ? strtoupper(substr($user->nombre, 0, 1) . substr($user->apellido, 0, 1)) : 'U' ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="ml-6">
                <h1 class="text-2xl font-bold text-white"><?= $user ? $user->nombre . ' ' . $user->apellido : 'Usuario' ?></h1>
                <p class="text-white/70 mb-2"><?= $user ? $user->email : 'email@ejemplo.com' ?></p>
                <div class="flex items-center space-x-4">
                    <span class="px-3 py-1 <?= $user && $user->activo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?> rounded-full text-sm font-medium">
                        <?= $user && $user->activo ? 'Activo' : 'Inactivo' ?>
                    </span>
                    <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
                        <?= $user ? ucfirst($user->nivel) : 'Usuario' ?>
                    </span>
                    <span class="text-white/60 text-sm">
                        Miembro desde <?= $user ? date('F Y', strtotime($user->fecha_registro)) : 'Fecha' ?>
                    </span>
                </div>
            </div>
        </div>
        <div class="mt-4 lg:mt-0 flex space-x-2">
            <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 flex items-center">
                <i class="bi bi-pencil mr-2"></i>
                Editar Perfil
            </button>
            <button class="px-4 py-2 bg-white/10 hover:bg-white/20 text-white rounded-lg transition-colors duration-200 flex items-center">
                <i class="bi bi-share mr-2"></i>
                Compartir
            </button>
        </div>
    </div>
</div>

<!-- Tabs de Navegación -->
<div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 mb-8 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
    <div class="border-b border-white/10">
        <nav class="-mb-px flex space-x-8" x-data="{ activeTab: 'overview' }">
            <button @click="activeTab = 'overview'" 
                    :class="activeTab === 'overview' ? 'border-blue-500 text-blue-400' : 'border-transparent text-white/70 hover:text-white hover:border-white/30'"
                    class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm transition-colors duration-200 flex items-center">
                <i class="bi bi-person-lines-fill mr-2"></i>
                Resumen
            </button>
            <button @click="activeTab = 'personal'" 
                    :class="activeTab === 'personal' ? 'border-blue-500 text-blue-400' : 'border-transparent text-white/70 hover:text-white hover:border-white/30'"
                    class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm transition-colors duration-200 flex items-center">
                <i class="bi bi-person-fill mr-2"></i>
                Información Personal
            </button>
            <button @click="activeTab = 'security'" 
                    :class="activeTab === 'security' ? 'border-blue-500 text-blue-400' : 'border-transparent text-white/70 hover:text-white hover:border-white/30'"
                    class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm transition-colors duration-200 flex items-center">
                <i class="bi bi-shield-check mr-2"></i>
                Seguridad
            </button>
            <button @click="activeTab = 'addresses'" 
                    :class="activeTab === 'addresses' ? 'border-blue-500 text-blue-400' : 'border-transparent text-white/70 hover:text-white hover:border-white/30'"
                    class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm transition-colors duration-200 flex items-center">
                <i class="bi bi-geo-alt-fill mr-2"></i>
                Direcciones
            </button>
            <button @click="activeTab = 'settings'" 
                    :class="activeTab === 'settings' ? 'border-blue-500 text-blue-400' : 'border-transparent text-white/70 hover:text-white hover:border-white/30'"
                    class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm transition-colors duration-200 flex items-center">
                <i class="bi bi-gear-fill mr-2"></i>
                Configuración
            </button>
        </nav>
    </div>
</div>

<!-- Contenido de los Tabs -->
<div x-data="{ activeTab: 'overview' }">
    <!-- Tab: Resumen -->
    <div x-show="activeTab === 'overview'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Información Básica -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Estadísticas Rápidas -->
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                    <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                        <i class="bi bi-graph-up text-blue-400 mr-2"></i>
                        Estadísticas de Actividad
                    </h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="text-center p-4 bg-white/5 rounded-lg">
                            <div class="text-2xl font-bold text-white"><?= $stats['sessions'] ?? 0 ?></div>
                            <div class="text-sm text-white/70">Sesiones</div>
                        </div>
                        <div class="text-center p-4 bg-white/5 rounded-lg">
                            <div class="text-2xl font-bold text-white"><?= $stats['projects'] ?? 0 ?></div>
                            <div class="text-sm text-white/70">Proyectos</div>
                        </div>
                        <div class="text-center p-4 bg-white/5 rounded-lg">
                            <div class="text-2xl font-bold text-white"><?= $stats['tasks'] ?? 0 ?></div>
                            <div class="text-sm text-white/70">Tareas</div>
                        </div>
                        <div class="text-center p-4 bg-white/5 rounded-lg">
                            <div class="text-2xl font-bold text-white"><?= $stats['reports'] ?? 0 ?></div>
                            <div class="text-sm text-white/70">Reportes</div>
                        </div>
                    </div>
                </div>

                <!-- Actividad Reciente -->
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
                    <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                        <i class="bi bi-clock-history text-purple-400 mr-2"></i>
                        Actividad Reciente
                    </h3>
                    <div class="space-y-4">
                        <?php if (!empty($recentActivities)): ?>
                            <?php foreach ($recentActivities as $activity): ?>
                                <div class="flex items-start space-x-3 p-4 bg-white/5 rounded-lg">
                                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                        <i class="bi bi-<?= $activity['icon'] ?? 'clock' ?> text-blue-600 text-sm"></i>
                                    </div>
                                    <div class="flex-1">
                                        <div class="text-sm text-white"><?= $activity['description'] ?? 'Actividad' ?></div>
                                        <div class="text-xs text-white/70"><?= $activity['time_ago'] ?? 'Hace un momento' ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="flex items-start space-x-3 p-4 bg-white/5 rounded-lg">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="bi bi-person-plus text-blue-600 text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <div class="text-sm text-white">Inició sesión en el sistema</div>
                                    <div class="text-xs text-white/70">Hace 2 horas</div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Panel Lateral -->
            <div class="space-y-6">
                <!-- Avatar y Cambio -->
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="400">
                    <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                        <i class="bi bi-image text-pink-400 mr-2"></i>
                        Foto de Perfil
                    </h3>
                    <div class="text-center">
                        <?php if ($user && $user->avatar): ?>
                            <img src="<?= $user->avatar_url ?>" alt="Avatar" class="w-24 h-24 rounded-full object-cover mx-auto mb-4">
                        <?php else: ?>
                            <div class="w-24 h-24 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-3xl font-bold mx-auto mb-4">
                                <?= $user ? strtoupper(substr($user->nombre, 0, 1) . substr($user->apellido, 0, 1)) : 'U' ?>
                            </div>
                        <?php endif; ?>
                        <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 text-sm">
                            <i class="bi bi-camera mr-2"></i>
                            Cambiar Foto
                        </button>
                    </div>
                </div>

                <!-- Información de Contacto -->
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="500">
                    <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                        <i class="bi bi-telephone text-green-400 mr-2"></i>
                        Contacto
                    </h3>
                    <div class="space-y-3">
                        <div class="flex items-center text-sm text-white/80">
                            <i class="bi bi-envelope mr-3 text-blue-400"></i>
                            <?= $user ? $user->email : 'email@ejemplo.com' ?>
                        </div>
                        <?php if ($user && $user->telefono): ?>
                        <div class="flex items-center text-sm text-white/80">
                            <i class="bi bi-phone mr-3 text-green-400"></i>
                            <?= $user->telefono ?>
                        </div>
                        <?php endif; ?>
                        <?php if ($user && $user->telefono_alternativo): ?>
                        <div class="flex items-center text-sm text-white/80">
                            <i class="bi bi-phone-fill mr-3 text-orange-400"></i>
                            <?= $user->telefono_alternativo ?>
                        </div>
                        <?php endif; ?>
                        <?php if ($user && $user->empresa): ?>
                        <div class="flex items-center text-sm text-white/80">
                            <i class="bi bi-building mr-3 text-purple-400"></i>
                            <?= $user->empresa ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab: Información Personal -->
    <div x-show="activeTab === 'personal'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
            <h3 class="text-lg font-semibold text-white mb-6 flex items-center">
                <i class="bi bi-person-fill text-blue-400 mr-2"></i>
                Información Personal
            </h3>
            
            <form class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nombre -->
                    <div>
                        <label class="block text-sm font-medium text-white/80 mb-2">Nombre</label>
                        <input type="text" name="nombre" value="<?= $user ? $user->nombre : '' ?>" 
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300">
                    </div>

                    <!-- Apellidos -->
                    <div>
                        <label class="block text-sm font-medium text-white/80 mb-2">Apellidos</label>
                        <input type="text" name="apellido" value="<?= $user ? $user->apellido : '' ?>" 
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300">
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-white/80 mb-2">Email</label>
                        <input type="email" name="email" value="<?= $user ? $user->email : '' ?>" 
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300">
                    </div>

                    <!-- Teléfono -->
                    <div>
                        <label class="block text-sm font-medium text-white/80 mb-2">Teléfono</label>
                        <input type="tel" name="telefono" value="<?= $user ? $user->telefono : '' ?>" 
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300">
                    </div>

                    <!-- Fecha de Nacimiento -->
                    <div>
                        <label class="block text-sm font-medium text-white/80 mb-2">Fecha de Nacimiento</label>
                        <input type="date" name="fecha_nac" value="<?= $user ? $user->fecha_nac : '' ?>" 
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300">
                    </div>

                    <!-- Género -->
                    <div>
                        <label class="block text-sm font-medium text-white/80 mb-2">Género</label>
                        <div x-data="firenzeiSelect({
                            placeholder: 'Selecciona género',
                            searchable: false,
                            clearable: false,
                            selectedValue: '<?= $user ? $user->sexo : '' ?>',
                            options: [
                                { value: 'M', label: 'Masculino' },
                                { value: 'F', label: 'Femenino' },
                                { value: 'O', label: 'Otro' },
                                { value: 'prefiero_no_decir', label: 'Prefiero no decir' }
                            ]
                        })" class="relative">
                            <button type="button" @click="toggleDropdown" 
                                    class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all duration-300 text-left flex items-center justify-between">
                                <span x-text="selectedOption ? selectedOption.label : placeholder"></span>
                                <i class="bi bi-chevron-down transition-transform duration-200" :class="isOpen ? 'rotate-180' : ''"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-4 pt-6 border-t border-white/10">
                    <button type="button" class="px-6 py-3 bg-white/10 hover:bg-white/20 text-white rounded-lg transition-colors duration-200">
                        Cancelar
                    </button>
                    <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200">
                        <i class="bi bi-check-lg mr-2"></i>
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tab: Seguridad -->
    <div x-show="activeTab === 'security'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
        <div class="space-y-6">
            <!-- Cambio de Contraseña -->
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                <h3 class="text-lg font-semibold text-white mb-6 flex items-center">
                    <i class="bi bi-key-fill text-green-400 mr-2"></i>
                    Cambiar Contraseña
                </h3>
                
                <form class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-white/80 mb-2">Contraseña Actual</label>
                        <input type="password" 
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-white/80 mb-2">Nueva Contraseña</label>
                        <input type="password" 
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-white/80 mb-2">Confirmar Nueva Contraseña</label>
                        <input type="password" 
                               class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300">
                    </div>
                    <button type="submit" class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-200">
                        <i class="bi bi-shield-check mr-2"></i>
                        Actualizar Contraseña
                    </button>
                </form>
            </div>

            <!-- Autenticación de Dos Factores -->
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
                <h3 class="text-lg font-semibold text-white mb-6 flex items-center">
                    <i class="bi bi-shield-lock-fill text-purple-400 mr-2"></i>
                    Autenticación de Dos Factores
                </h3>
                
                <div class="flex items-center justify-between p-4 bg-white/5 rounded-lg">
                    <div class="flex items-center">
                        <i class="bi bi-phone text-blue-400 mr-3"></i>
                        <div>
                            <div class="text-sm font-medium text-white">SMS</div>
                            <div class="text-xs text-white/70">+34 612 345 678</div>
                        </div>
                    </div>
                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Activo</span>
                </div>
                
                <div class="flex items-center justify-between p-4 bg-white/5 rounded-lg mt-3">
                    <div class="flex items-center">
                        <i class="bi bi-app text-purple-400 mr-3"></i>
                        <div>
                            <div class="text-sm font-medium text-white">Aplicación Autenticadora</div>
                            <div class="text-xs text-white/70">Google Authenticator</div>
                        </div>
                    </div>
                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs">Pendiente</span>
                </div>
            </div>

            <!-- Sesiones Activas -->
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="400">
                <h3 class="text-lg font-semibold text-white mb-6 flex items-center">
                    <i class="bi bi-laptop text-orange-400 mr-2"></i>
                    Sesiones Activas
                </h3>
                
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-4 bg-white/5 rounded-lg">
                        <div class="flex items-center">
                            <i class="bi bi-laptop text-blue-400 mr-3"></i>
                            <div>
                                <div class="text-sm font-medium text-white">Chrome - Windows</div>
                                <div class="text-xs text-white/70">192.168.1.100 - Madrid, España</div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Actual</span>
                            <button class="text-red-400 hover:text-red-300 transition-colors duration-200">
                                <i class="bi bi-x-circle"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between p-4 bg-white/5 rounded-lg">
                        <div class="flex items-center">
                            <i class="bi bi-phone text-green-400 mr-3"></i>
                            <div>
                                <div class="text-sm font-medium text-white">Safari - iOS</div>
                                <div class="text-xs text-white/70">192.168.1.101 - Madrid, España</div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs">Hace 2h</span>
                            <button class="text-red-400 hover:text-red-300 transition-colors duration-200">
                                <i class="bi bi-x-circle"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab: Direcciones -->
    <div x-show="activeTab === 'addresses'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
        <div class="space-y-6">
            <!-- Direcciones Existentes -->
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <i class="bi bi-geo-alt-fill text-purple-400 mr-2"></i>
                        Mis Direcciones
                    </h3>
                    <button class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-colors duration-200">
                        <i class="bi bi-plus mr-2"></i>
                        Nueva Dirección
                    </button>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Dirección Casa -->
                    <div class="p-4 bg-white/5 rounded-lg">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center">
                                <i class="bi bi-house text-blue-400 mr-2"></i>
                                <span class="text-sm font-medium text-white">Casa</span>
                            </div>
                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Principal</span>
                        </div>
                        <div class="text-sm text-white/80">
                            <div>Calle Mayor 123, 2º B</div>
                            <div>28001 Madrid, España</div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <button class="text-blue-400 hover:text-blue-300 transition-colors duration-200">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="text-red-400 hover:text-red-300 transition-colors duration-200">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Dirección Trabajo -->
                    <div class="p-4 bg-white/5 rounded-lg">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center">
                                <i class="bi bi-building text-green-400 mr-2"></i>
                                <span class="text-sm font-medium text-white">Trabajo</span>
                            </div>
                            <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded-full text-xs">Secundaria</span>
                        </div>
                        <div class="text-sm text-white/80">
                            <div>Avenida Diagonal 456, 5º A</div>
                            <div>08028 Barcelona, España</div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <button class="text-blue-400 hover:text-blue-300 transition-colors duration-200">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="text-red-400 hover:text-red-300 transition-colors duration-200">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab: Configuración -->
    <div x-show="activeTab === 'settings'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
        <div class="space-y-6">
            <!-- Configuración de Cuenta -->
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                <h3 class="text-lg font-semibold text-white mb-6 flex items-center">
                    <i class="bi bi-gear-fill text-orange-400 mr-2"></i>
                    Configuración de Cuenta
                </h3>
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-white/5 rounded-lg">
                        <div>
                            <div class="text-sm font-medium text-white">Notificaciones por Email</div>
                            <div class="text-xs text-white/70">Recibir notificaciones importantes</div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" checked class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                    
                    <div class="flex items-center justify-between p-4 bg-white/5 rounded-lg">
                        <div>
                            <div class="text-sm font-medium text-white">Notificaciones Push</div>
                            <div class="text-xs text-white/70">Notificaciones en tiempo real</div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Acciones Peligrosas -->
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
                <h3 class="text-lg font-semibold text-white mb-6 flex items-center">
                    <i class="bi bi-exclamation-triangle-fill text-red-400 mr-2"></i>
                    Zona de Peligro
                </h3>
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-red-500/10 border border-red-500/20 rounded-lg">
                        <div>
                            <div class="text-sm font-medium text-white">Bloquear Cuenta</div>
                            <div class="text-xs text-white/70">Desactivar temporalmente tu cuenta</div>
                        </div>
                        <button class="px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg transition-colors duration-200">
                            <i class="bi bi-lock mr-2"></i>
                            Bloquear
                        </button>
                    </div>
                    
                    <div class="flex items-center justify-between p-4 bg-red-500/10 border border-red-500/20 rounded-lg">
                        <div>
                            <div class="text-sm font-medium text-white">Eliminar Cuenta</div>
                            <div class="text-xs text-white/70">Eliminar permanentemente tu cuenta y datos</div>
                        </div>
                        <button class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors duration-200">
                            <i class="bi bi-trash mr-2"></i>
                            Eliminar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<!-- Scripts -->
<script src="<?= $this->asset('js/firenzeiSelect.js') ?>"></script>

<?php $this->stop(); ?>