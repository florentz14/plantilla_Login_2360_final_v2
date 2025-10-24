<?php $this->layout('layouts/main', [
    'title' => 'Detalles del Grupo',
    'headerTitle' => 'Detalles del Grupo',
    'headerDescription' => 'Información detallada del grupo de usuarios'
]); ?>

<?php $this->start('main_content'); ?>

<!-- Header con Breadcrumb -->
<div class="mb-8 relative overflow-hidden">
    <div class="bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-700 rounded-2xl shadow-2xl p-8">
        <!-- Patrón decorativo de fondo -->
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="group-show-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                        <circle cx="20" cy="20" r="2" fill="white"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#group-show-pattern)"/>
            </svg>
        </div>
        
        <!-- Contenido del header -->
        <div class="relative z-10">
            <!-- Primera fila: Título y botón -->
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6 mb-6">
                <!-- Información principal -->
                <div class="flex items-start space-x-4 flex-1">
                    <!-- Icono decorativo -->
                    <div class="hidden md:block p-4 bg-white/10 backdrop-blur-sm rounded-2xl">
                        <i class="bi bi-eye text-4xl text-white"></i>
                    </div>
                    
                    <!-- Título y descripción -->
                    <div class="flex-1">
                        <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight mb-2">
                            Detalles del Grupo
                        </h1>
                        <p class="text-indigo-100 text-base md:text-lg">
                            Información detallada del grupo de usuarios
                        </p>
                    </div>
                </div>
                
                <!-- Botón de volver -->
                <div class="flex flex-row gap-3 md:self-start">
                    <a href="<?= url('/users/groups') ?>" 
                       class="inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-gray-50 text-indigo-600 rounded-xl font-semibold transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105 transform">
                        <i class="bi bi-arrow-left mr-2 text-lg"></i>
                        Volver a Grupos
                    </a>
                </div>
            </div>
            
            <!-- Segunda fila: Breadcrumb Manual -->
            <div class="flex items-center text-sm text-indigo-200">
                <?= breadcrumb_manual([
                    ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                    ['text' => 'Usuarios', 'url' => '/users'],
                    ['text' => 'Grupos', 'url' => '/users/groups'],
                    ['text' => 'Detalles', 'url' => null]
                ]) ?>
            </div>
        </div>
    </div>
</div>

<!-- Header del Grupo -->
<div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 mb-8 shadow-xl" data-aos="fade-down" data-aos-duration="800">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
        <div class="flex items-start">
            <div class="flex-shrink-0 w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="bi bi-people-fill text-blue-600 text-2xl"></i>
            </div>
            <div class="ml-4">
                <h1 class="text-2xl font-bold text-white">Administradores</h1>
                <p class="text-white/70 mb-2">Acceso completo al sistema</p>
                <div class="flex items-center space-x-4">
                    <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-medium">Admin</span>
                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">Activo</span>
                    <span class="text-white/60 text-sm">3 miembros</span>
                </div>
            </div>
        </div>
        <div class="mt-4 lg:mt-0 flex space-x-2">
            <a href="<?= url('/users/groups/1/edit') ?>" 
               class="px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg transition-colors duration-200 flex items-center">
                <i class="bi bi-pencil mr-2"></i>
                Editar
            </a>
            <button class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors duration-200 flex items-center">
                <i class="bi bi-trash mr-2"></i>
                Eliminar
            </button>
        </div>
    </div>
</div>

<!-- Estadísticas del Grupo -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
    <?php
    stats_card('Miembros Activos', '3', 'bi-people-fill', '+1', 'positive', 'blue', 'Este mes');
    stats_card('Permisos Asignados', '24', 'bi-shield-check', '+2', 'positive', 'green', 'Total');
    stats_card('Última Actividad', '2h', 'bi-clock-fill', null, 'neutral', 'purple', 'Hace 2 horas');
    stats_card('Creado', '15 Ene', 'bi-calendar-fill', null, 'neutral', 'orange', '2024');
    ?>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Miembros del Grupo -->
    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-white flex items-center">
                <i class="bi bi-people-fill text-blue-400 mr-2"></i>
                Miembros del Grupo
            </h3>
            <button class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm transition-colors duration-200">
                <i class="bi bi-plus mr-1"></i>
                Agregar
            </button>
        </div>

        <div class="space-y-4">
            <!-- Miembro 1 -->
            <div class="flex items-center justify-between p-4 bg-white/5 rounded-lg">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-person-fill text-blue-600"></i>
                    </div>
                    <div class="ml-3">
                        <div class="text-sm font-medium text-white">Juan Pérez</div>
                        <div class="text-xs text-white/70">juan.perez@ejemplo.com</div>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Activo</span>
                    <button class="text-red-400 hover:text-red-300 transition-colors duration-200">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            </div>

            <!-- Miembro 2 -->
            <div class="flex items-center justify-between p-4 bg-white/5 rounded-lg">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-person-fill text-green-600"></i>
                    </div>
                    <div class="ml-3">
                        <div class="text-sm font-medium text-white">María García</div>
                        <div class="text-xs text-white/70">maria.garcia@ejemplo.com</div>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Activo</span>
                    <button class="text-red-400 hover:text-red-300 transition-colors duration-200">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            </div>

            <!-- Miembro 3 -->
            <div class="flex items-center justify-between p-4 bg-white/5 rounded-lg">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-person-fill text-purple-600"></i>
                    </div>
                    <div class="ml-3">
                        <div class="text-sm font-medium text-white">Carlos López</div>
                        <div class="text-xs text-white/70">carlos.lopez@ejemplo.com</div>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs">Pendiente</span>
                    <button class="text-red-400 hover:text-red-300 transition-colors duration-200">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Permisos del Grupo -->
    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-white flex items-center">
                <i class="bi bi-shield-check text-green-400 mr-2"></i>
                Permisos Asignados
            </h3>
            <button class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm transition-colors duration-200">
                <i class="bi bi-plus mr-1"></i>
                Asignar
            </button>
        </div>

        <div class="space-y-3">
            <!-- Permiso 1 -->
            <div class="flex items-center justify-between p-3 bg-white/5 rounded-lg">
                <div class="flex items-center">
                    <i class="bi bi-gear-fill text-blue-400 mr-3"></i>
                    <div>
                        <div class="text-sm font-medium text-white">Gestión de Usuarios</div>
                        <div class="text-xs text-white/70">Crear, editar y eliminar usuarios</div>
                    </div>
                </div>
                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Activo</span>
            </div>

            <!-- Permiso 2 -->
            <div class="flex items-center justify-between p-3 bg-white/5 rounded-lg">
                <div class="flex items-center">
                    <i class="bi bi-shield-fill text-red-400 mr-3"></i>
                    <div>
                        <div class="text-sm font-medium text-white">Administración del Sistema</div>
                        <div class="text-xs text-white/70">Configuración y mantenimiento</div>
                    </div>
                </div>
                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Activo</span>
            </div>

            <!-- Permiso 3 -->
            <div class="flex items-center justify-between p-3 bg-white/5 rounded-lg">
                <div class="flex items-center">
                    <i class="bi bi-graph-up text-purple-400 mr-3"></i>
                    <div>
                        <div class="text-sm font-medium text-white">Reportes Avanzados</div>
                        <div class="text-xs text-white/70">Generar y exportar reportes</div>
                    </div>
                </div>
                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Activo</span>
            </div>

            <!-- Permiso 4 -->
            <div class="flex items-center justify-between p-3 bg-white/5 rounded-lg">
                <div class="flex items-center">
                    <i class="bi bi-key-fill text-yellow-400 mr-3"></i>
                    <div>
                        <div class="text-sm font-medium text-white">Gestión de Permisos</div>
                        <div class="text-xs text-white/70">Asignar y modificar permisos</div>
                    </div>
                </div>
                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Activo</span>
            </div>
        </div>
    </div>
</div>

<!-- Actividad Reciente -->
<div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl mt-8" data-aos="fade-up" data-aos-duration="800" data-aos-delay="400">
    <h3 class="text-lg font-semibold text-white mb-6 flex items-center">
        <i class="bi bi-clock-history text-purple-400 mr-2"></i>
        Actividad Reciente
    </h3>

    <div class="space-y-4">
        <!-- Actividad 1 -->
        <div class="flex items-start space-x-3 p-4 bg-white/5 rounded-lg">
            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                <i class="bi bi-person-plus text-blue-600 text-sm"></i>
            </div>
            <div class="flex-1">
                <div class="text-sm text-white">Juan Pérez fue agregado al grupo</div>
                <div class="text-xs text-white/70">Hace 2 horas</div>
            </div>
        </div>

        <!-- Actividad 2 -->
        <div class="flex items-start space-x-3 p-4 bg-white/5 rounded-lg">
            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                <i class="bi bi-shield-check text-green-600 text-sm"></i>
            </div>
            <div class="flex-1">
                <div class="text-sm text-white">Permiso "Gestión de Usuarios" fue asignado</div>
                <div class="text-xs text-white/70">Hace 1 día</div>
            </div>
        </div>

        <!-- Actividad 3 -->
        <div class="flex items-start space-x-3 p-4 bg-white/5 rounded-lg">
            <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                <i class="bi bi-pencil text-yellow-600 text-sm"></i>
            </div>
            <div class="flex-1">
                <div class="text-sm text-white">Grupo fue actualizado por María García</div>
                <div class="text-xs text-white/70">Hace 3 días</div>
            </div>
        </div>
    </div>
</div>

<?php $this->stop(); ?>
