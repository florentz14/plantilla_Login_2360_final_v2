<?php $this->layout('layouts/main', [
    'title' => 'Dashboard Principal',
    'headerTitle' => 'Dashboard Principal',
    'headerDescription' => 'Panel de control principal del sistema'
]); ?>

<?php $this->start('main_content') ?>

<!-- Breadcrumb Bar -->
<div class="bg-white/95 backdrop-blur-sm border border-gray-200 rounded-lg shadow-sm p-4 mb-6">
    <div class="flex items-center text-sm">
        <?= breadcrumb_bar([
            ['text' => 'Dashboard', 'url' => null, 'icon' => 'bi-house']
        ]) ?>
    </div>
</div>

<!-- Mensaje Informativo -->
<div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 mb-8 dark:bg-gray-800 dark:border-gray-700">
    <div class="flex items-start">
        <div class="flex-shrink-0">
            <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center text-white">
                <i class="bi bi-info-circle text-xl"></i>
            </div>
        </div>
        <div class="ml-4">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Bienvenido al Dashboard Principal</h3>
            <p class="text-gray-700 dark:text-gray-400 mb-3">
                Accede rápidamente a todas las funcionalidades del sistema. Desde aquí puedes gestionar usuarios, 
                proyectos, tareas, reportes y mucho más.
            </p>
            <div class="flex flex-wrap items-center text-sm text-gray-600 dark:text-gray-400 gap-4">
                <div class="flex items-center"><i class="bi bi-clock mr-1"></i> Última actualización: <?= date('H:i:s') ?></div>
                <div class="flex items-center"><i class="bi bi-person mr-1"></i> Usuario: <?= $user['nombre'] ?? 'Usuario' ?></div>
                <div class="flex items-center"><i class="bi bi-shield-check mr-1"></i> Nivel: <?= $user['nivel'] ?? 'BASICO' ?></div>
            </div>
        </div>
    </div>
</div>

<!-- GESTIÓN DEL SISTEMA -->
<div class="mb-12">
    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6 flex items-center">
        <i class="bi bi-gear-fill text-blue-500 text-2xl mr-2"></i>
        Gestión del Sistema
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Tarjeta Usuarios -->
        <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 bg-blue-600 h-56">
            <!-- SVG Background Pattern -->
            <svg class="absolute inset-0 w-full h-full opacity-20" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="bluePattern" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                        <circle cx="10" cy="10" r="2" fill="white" opacity="0.3"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#bluePattern)"/>
            </svg>
            <div class="relative p-6 h-full flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-people-fill text-white text-xl"></i>
                    </div>
                    <span class="px-3 py-1 bg-white/20 text-white text-xs font-medium rounded-full">1,247</span>
                </div>
                <div class="flex-1 flex flex-col justify-center">
                    <h3 class="text-white font-bold text-xl mb-2">Usuarios</h3>
                    <p class="text-blue-100 text-sm">Gestiona todos los usuarios del sistema</p>
                </div>
                <div class="flex justify-end items-center gap-3">
                    <a href="/users" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Ver usuarios">
                        <i class="bi bi-eye text-sm"></i>
                    </a>
                    <a href="/users/create" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Nuevo usuario">
                        <i class="bi bi-plus-lg text-sm"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta Roles -->
        <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 bg-green-600 h-56">
            <!-- SVG Background Pattern -->
            <svg class="absolute inset-0 w-full h-full opacity-20" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="greenPattern" x="0" y="0" width="25" height="25" patternUnits="userSpaceOnUse">
                        <rect x="0" y="0" width="5" height="5" fill="white" opacity="0.3"/>
                        <rect x="20" y="20" width="5" height="5" fill="white" opacity="0.3"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#greenPattern)"/>
            </svg>
            <div class="relative p-6 h-full flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-shield-check text-white text-xl"></i>
                    </div>
                    <span class="px-3 py-1 bg-white/20 text-white text-xs font-medium rounded-full">12</span>
                </div>
                <div class="flex-1 flex flex-col justify-center">
                    <h3 class="text-white font-bold text-xl mb-2">Roles</h3>
                    <p class="text-green-100 text-sm">Administra roles y permisos</p>
                </div>
                <div class="flex justify-end items-center gap-3">
                    <a href="/roles" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Ver roles">
                        <i class="bi bi-eye text-sm"></i>
                    </a>
                    <a href="/roles/create" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Nuevo rol">
                        <i class="bi bi-plus-lg text-sm"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta Permisos -->
        <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 bg-purple-600 h-56">
            <!-- SVG Background Pattern -->
            <svg class="absolute inset-0 w-full h-full opacity-20" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="purplePattern" x="0" y="0" width="30" height="30" patternUnits="userSpaceOnUse">
                        <path d="M15,5 L25,15 L15,25 L5,15 Z" fill="white" opacity="0.3"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#purplePattern)"/>
            </svg>
            <div class="relative p-6 h-full flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-key text-white text-xl"></i>
                    </div>
                    <span class="px-3 py-1 bg-white/20 text-white text-xs font-medium rounded-full">89</span>
                </div>
                <div class="flex-1 flex flex-col justify-center">
                    <h3 class="text-white font-bold text-xl mb-2">Permisos</h3>
                    <p class="text-purple-100 text-sm">Controla accesos y privilegios</p>
                </div>
                <div class="flex justify-end items-center gap-3">
                    <a href="/permissions" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Ver permisos">
                        <i class="bi bi-eye text-sm"></i>
                    </a>
                    <a href="/permissions/create" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Nuevo permiso">
                        <i class="bi bi-plus-lg text-sm"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ACCESOS RÁPIDOS -->
<div class="mb-12">
    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6 flex items-center">
        <i class="bi bi-lightning-fill text-yellow-500 text-2xl mr-2"></i>
        Accesos Rápidos
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Tarjeta Proyectos -->
        <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 bg-yellow-600 h-56">
            <!-- SVG Background Pattern -->
            <svg class="absolute inset-0 w-full h-full opacity-20" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="yellowPattern" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                        <polygon points="10,2 18,18 2,18" fill="white" opacity="0.3"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#yellowPattern)"/>
            </svg>
            <div class="relative p-6 h-full flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-kanban-fill text-white text-xl"></i>
                    </div>
                    <span class="px-3 py-1 bg-white/20 text-white text-xs font-medium rounded-full">8</span>
                </div>
                <div class="flex-1 flex flex-col justify-center">
                    <h3 class="text-white font-bold text-xl mb-2">Proyectos</h3>
                    <p class="text-yellow-100 text-sm">Organiza y gestiona proyectos</p>
                </div>
                <div class="flex justify-end items-center gap-3">
                    <a href="/projects" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Ver proyectos">
                        <i class="bi bi-eye text-sm"></i>
                    </a>
                    <a href="/projects/create" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Nuevo proyecto">
                        <i class="bi bi-plus-lg text-sm"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta Tareas -->
        <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 bg-green-500 h-56">
            <!-- SVG Background Pattern -->
            <svg class="absolute inset-0 w-full h-full opacity-20" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="greenPattern2" x="0" y="0" width="25" height="25" patternUnits="userSpaceOnUse">
                        <rect x="0" y="0" width="25" height="25" fill="none" stroke="white" stroke-width="1" opacity="0.3"/>
                        <rect x="5" y="5" width="15" height="15" fill="none" stroke="white" stroke-width="1" opacity="0.3"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#greenPattern2)"/>
            </svg>
            <div class="relative p-6 h-full flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-check-square-fill text-white text-xl"></i>
                    </div>
                    <span class="px-3 py-1 bg-white/20 text-white text-xs font-medium rounded-full">156</span>
                </div>
                <div class="flex-1 flex flex-col justify-center">
                    <h3 class="text-white font-bold text-xl mb-2">Tareas</h3>
                    <p class="text-green-100 text-sm">Gestiona tareas y actividades</p>
                </div>
                <div class="flex justify-end items-center gap-3">
                    <a href="/tasks" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Ver tareas">
                        <i class="bi bi-eye text-sm"></i>
                    </a>
                    <a href="/tasks/create" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Nueva tarea">
                        <i class="bi bi-plus-lg text-sm"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta Eventos -->
        <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 bg-blue-500 h-56">
            <!-- SVG Background Pattern -->
            <svg class="absolute inset-0 w-full h-full opacity-20" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="bluePattern3" x="0" y="0" width="35" height="35" patternUnits="userSpaceOnUse">
                        <circle cx="17.5" cy="17.5" r="3" fill="white" opacity="0.3"/>
                        <circle cx="0" cy="0" r="2" fill="white" opacity="0.2"/>
                        <circle cx="35" cy="35" r="2" fill="white" opacity="0.2"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#bluePattern3)"/>
            </svg>
            <div class="relative p-6 h-full flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-calendar-event text-white text-xl"></i>
                    </div>
                    <span class="px-3 py-1 bg-white/20 text-white text-xs font-medium rounded-full">24</span>
                </div>
                <div class="flex-1 flex flex-col justify-center">
                    <h3 class="text-white font-bold text-xl mb-2">Eventos</h3>
                    <p class="text-blue-100 text-sm">Programa y organiza eventos</p>
                </div>
                <div class="flex justify-end items-center gap-3">
                    <a href="/events" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Ver eventos">
                        <i class="bi bi-eye text-sm"></i>
                    </a>
                    <a href="/events/create" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Nuevo evento">
                        <i class="bi bi-plus-lg text-sm"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CONTENIDO -->
<div class="mb-12">
    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6 flex items-center">
        <i class="bi bi-folder-fill text-teal-500 text-2xl mr-2"></i>
        Contenido
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Tarjeta Blog -->
        <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 bg-purple-600 h-56">
            <!-- SVG Background Pattern -->
            <svg class="absolute inset-0 w-full h-full opacity-20" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="purplePattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                        <path d="M20,5 Q35,20 20,35 Q5,20 20,5" fill="white" opacity="0.3"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#purplePattern)"/>
            </svg>
            <div class="relative p-6 h-full flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-pen-fill text-white text-xl"></i>
                    </div>
                    <span class="px-3 py-1 bg-white/20 text-white text-xs font-medium rounded-full">42</span>
                </div>
                <div class="flex-1 flex flex-col justify-center">
                    <h3 class="text-white font-bold text-xl mb-2">Blog</h3>
                    <p class="text-purple-100 text-sm">Crea y gestiona artículos</p>
                </div>
                <div class="flex justify-end items-center gap-3">
                    <a href="/blog" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Ver artículos">
                        <i class="bi bi-eye text-sm"></i>
                    </a>
                    <a href="/blog/create" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Nuevo artículo">
                        <i class="bi bi-plus-lg text-sm"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta Documentos -->
        <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 bg-indigo-600 h-56">
            <!-- SVG Background Pattern -->
            <svg class="absolute inset-0 w-full h-full opacity-20" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="indigoPattern" x="0" y="0" width="30" height="30" patternUnits="userSpaceOnUse">
                        <rect x="0" y="0" width="10" height="10" fill="white" opacity="0.3"/>
                        <rect x="20" y="10" width="10" height="10" fill="white" opacity="0.3"/>
                        <rect x="10" y="20" width="10" height="10" fill="white" opacity="0.3"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#indigoPattern)"/>
            </svg>
            <div class="relative p-6 h-full flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-file-earmark-text text-white text-xl"></i>
                    </div>
                    <span class="px-3 py-1 bg-white/20 text-white text-xs font-medium rounded-full">127</span>
                </div>
                <div class="flex-1 flex flex-col justify-center">
                    <h3 class="text-white font-bold text-xl mb-2">Documentos</h3>
                    <p class="text-indigo-100 text-sm">Sube y organiza documentos</p>
                </div>
                <div class="flex justify-end items-center gap-3">
                    <a href="/documents" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Ver documentos">
                        <i class="bi bi-eye text-sm"></i>
                    </a>
                    <a href="/documents/upload" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Subir documento">
                        <i class="bi bi-plus-lg text-sm"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta Galería -->
        <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 bg-pink-600 h-56">
            <!-- SVG Background Pattern -->
            <svg class="absolute inset-0 w-full h-full opacity-20" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="pinkPattern" x="0" y="0" width="25" height="25" patternUnits="userSpaceOnUse">
                        <circle cx="12.5" cy="12.5" r="8" fill="none" stroke="white" stroke-width="1" opacity="0.3"/>
                        <circle cx="12.5" cy="12.5" r="4" fill="white" opacity="0.3"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#pinkPattern)"/>
            </svg>
            <div class="relative p-6 h-full flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-image text-white text-xl"></i>
                    </div>
                    <span class="px-3 py-1 bg-white/20 text-white text-xs font-medium rounded-full">89</span>
                </div>
                <div class="flex-1 flex flex-col justify-center">
                    <h3 class="text-white font-bold text-xl mb-2">Galería</h3>
                    <p class="text-pink-100 text-sm">Administra imágenes y multimedia</p>
                </div>
                <div class="flex justify-end items-center gap-3">
                    <a href="/gallery" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Ver galería">
                        <i class="bi bi-eye text-sm"></i>
                    </a>
                    <a href="/gallery/upload" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Subir imagen">
                        <i class="bi bi-plus-lg text-sm"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- REPORTES -->
<div class="mb-12">
    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6 flex items-center">
        <i class="bi bi-graph-up text-orange-500 text-2xl mr-2"></i>
        Reportes
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Tarjeta Issues -->
        <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 bg-orange-600 h-56">
            <!-- SVG Background Pattern -->
            <svg class="absolute inset-0 w-full h-full opacity-20" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="orangePattern" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                        <line x1="0" y1="0" x2="20" y2="20" stroke="white" stroke-width="1" opacity="0.3"/>
                        <line x1="20" y1="0" x2="0" y2="20" stroke="white" stroke-width="1" opacity="0.3"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#orangePattern)"/>
            </svg>
            <div class="relative p-6 h-full flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-bug text-white text-xl"></i>
                    </div>
                    <span class="px-3 py-1 bg-white/20 text-white text-xs font-medium rounded-full">15</span>
                </div>
                <div class="flex-1 flex flex-col justify-center">
                    <h3 class="text-white font-bold text-xl mb-2">Issues</h3>
                    <p class="text-orange-100 text-sm">Seguimiento de problemas</p>
                </div>
                <div class="flex justify-end items-center gap-3">
                    <a href="/issues" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Ver issues">
                        <i class="bi bi-eye text-sm"></i>
                    </a>
                    <a href="/issues/create" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Nuevo issue">
                        <i class="bi bi-plus-lg text-sm"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta Incidencias -->
        <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 bg-red-600 h-56">
            <!-- SVG Background Pattern -->
            <svg class="absolute inset-0 w-full h-full opacity-20" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="redPattern" x="0" y="0" width="30" height="30" patternUnits="userSpaceOnUse">
                        <polygon points="15,5 25,15 15,25 5,15" fill="white" opacity="0.3"/>
                        <polygon points="15,10 20,15 15,20 10,15" fill="white" opacity="0.2"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#redPattern)"/>
            </svg>
            <div class="relative p-6 h-full flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-exclamation-octagon-fill text-white text-xl"></i>
                    </div>
                    <span class="px-3 py-1 bg-white/20 text-white text-xs font-medium rounded-full">23</span>
                </div>
                <div class="flex-1 flex flex-col justify-center">
                    <h3 class="text-white font-bold text-xl mb-2">Incidencias</h3>
                    <p class="text-red-100 text-sm">Gestiona incidencias activas</p>
                </div>
                <div class="flex justify-end items-center gap-3">
                    <a href="/incidents" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Ver incidencias">
                        <i class="bi bi-eye text-sm"></i>
                    </a>
                    <a href="/incidents/create" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Nueva incidencia">
                        <i class="bi bi-plus-lg text-sm"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta Exportaciones -->
        <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 bg-cyan-600 h-56">
            <!-- SVG Background Pattern -->
            <svg class="absolute inset-0 w-full h-full opacity-20" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="cyanPattern" x="0" y="0" width="35" height="35" patternUnits="userSpaceOnUse">
                        <rect x="0" y="0" width="35" height="35" fill="none" stroke="white" stroke-width="1" opacity="0.3"/>
                        <rect x="5" y="5" width="25" height="25" fill="none" stroke="white" stroke-width="1" opacity="0.2"/>
                        <rect x="10" y="10" width="15" height="15" fill="none" stroke="white" stroke-width="1" opacity="0.1"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#cyanPattern)"/>
            </svg>
            <div class="relative p-6 h-full flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-download text-white text-xl"></i>
                    </div>
                    <span class="px-3 py-1 bg-white/20 text-white text-xs font-medium rounded-full">7</span>
                </div>
                <div class="flex-1 flex flex-col justify-center">
                    <h3 class="text-white font-bold text-xl mb-2">Exportaciones</h3>
                    <p class="text-cyan-100 text-sm">Descarga datos del sistema</p>
                </div>
                <div class="flex justify-end items-center gap-3">
                    <a href="/exports" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Ver exportaciones">
                        <i class="bi bi-eye text-sm"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- DASHBOARDS -->
<div class="mb-12">
    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6 flex items-center">
        <i class="bi bi-speedometer2 text-cyan-500 text-2xl mr-2"></i>
        Dashboards
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Tarjeta Vista General -->
        <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 bg-emerald-600 h-56">
            <!-- SVG Background Pattern -->
            <svg class="absolute inset-0 w-full h-full opacity-20" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="emeraldPattern" x="0" y="0" width="25" height="25" patternUnits="userSpaceOnUse">
                        <circle cx="12.5" cy="12.5" r="10" fill="none" stroke="white" stroke-width="1" opacity="0.3"/>
                        <circle cx="12.5" cy="12.5" r="5" fill="white" opacity="0.3"/>
                        <circle cx="12.5" cy="12.5" r="1" fill="white" opacity="0.5"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#emeraldPattern)"/>
            </svg>
            <div class="relative p-6 h-full flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-speedometer2 text-white text-xl"></i>
                    </div>
                </div>
                <div class="flex-1 flex flex-col justify-center">
                    <h3 class="text-white font-bold text-xl mb-2">Vista General</h3>
                    <p class="text-emerald-100 text-sm">Métricas clave del sistema</p>
                </div>
                <div class="flex justify-end items-center gap-3">
                    <a href="/dashboard/overview" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Ver dashboard">
                        <i class="bi bi-eye text-sm"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta Usuarios -->
        <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 bg-teal-600 h-56">
            <!-- SVG Background Pattern -->
            <svg class="absolute inset-0 w-full h-full opacity-20" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="tealPattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                        <path d="M20,5 L35,15 L20,25 L5,15 Z" fill="white" opacity="0.3"/>
                        <path d="M20,10 L30,15 L20,20 L10,15 Z" fill="white" opacity="0.2"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#tealPattern)"/>
            </svg>
            <div class="relative p-6 h-full flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-person-lines-fill text-white text-xl"></i>
                    </div>
                </div>
                <div class="flex-1 flex flex-col justify-center">
                    <h3 class="text-white font-bold text-xl mb-2">Usuarios</h3>
                    <p class="text-teal-100 text-sm">Estadísticas de usuarios</p>
                </div>
                <div class="flex justify-end items-center gap-3">
                    <a href="/dashboard/users" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Ver estadísticas">
                        <i class="bi bi-eye text-sm"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta Issues -->
        <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 bg-pink-600 h-56">
            <!-- SVG Background Pattern -->
            <svg class="absolute inset-0 w-full h-full opacity-20" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="pinkPattern" x="0" y="0" width="30" height="30" patternUnits="userSpaceOnUse">
                        <polygon points="15,2 28,15 15,28 2,15" fill="white" opacity="0.3"/>
                        <polygon points="15,8 22,15 15,22 8,15" fill="white" opacity="0.2"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#pinkPattern)"/>
            </svg>
            <div class="relative p-6 h-full flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-exclamation-triangle-fill text-white text-xl"></i>
                    </div>
                </div>
                <div class="flex-1 flex flex-col justify-center">
                    <h3 class="text-white font-bold text-xl mb-2">Issues</h3>
                    <p class="text-pink-100 text-sm">Indicadores de fallos</p>
                </div>
                <div class="flex justify-end items-center gap-3">
                    <a href="/dashboard/issues" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Ver indicadores">
                        <i class="bi bi-eye text-sm"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CONFIGURACIÓN -->
<div class="mb-12">
    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6 flex items-center">
        <i class="bi bi-gear-fill text-slate-600 text-2xl mr-2"></i>
        Configuración
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Tarjeta Notificaciones -->
        <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 bg-yellow-500 h-56">
            <!-- SVG Background Pattern -->
            <svg class="absolute inset-0 w-full h-full opacity-20" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="yellowPattern" x="0" y="0" width="30" height="30" patternUnits="userSpaceOnUse">
                        <circle cx="15" cy="15" r="12" fill="none" stroke="white" stroke-width="1" opacity="0.3"/>
                        <circle cx="15" cy="15" r="6" fill="none" stroke="white" stroke-width="1" opacity="0.3"/>
                        <circle cx="15" cy="15" r="2" fill="white" opacity="0.3"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#yellowPattern)"/>
            </svg>
            <div class="relative p-6 h-full flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-bell-fill text-white text-xl"></i>
                    </div>
                    <span class="px-3 py-1 bg-white/20 text-white text-xs font-medium rounded-full">5</span>
                </div>
                <div class="flex-1 flex flex-col justify-center">
                    <h3 class="text-white font-bold text-xl mb-2">Notificaciones</h3>
                    <p class="text-yellow-100 text-sm">Centro de alertas</p>
                </div>
                <div class="flex justify-end items-center gap-3">
                    <a href="/notifications" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Ver notificaciones">
                        <i class="bi bi-eye text-sm"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta Sistema -->
        <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 bg-gray-600 h-56">
            <!-- SVG Background Pattern -->
            <svg class="absolute inset-0 w-full h-full opacity-20" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="grayPattern" x="0" y="0" width="35" height="35" patternUnits="userSpaceOnUse">
                        <rect x="0" y="0" width="35" height="35" fill="none" stroke="white" stroke-width="1" opacity="0.3"/>
                        <rect x="5" y="5" width="25" height="25" fill="none" stroke="white" stroke-width="1" opacity="0.2"/>
                        <rect x="10" y="10" width="15" height="15" fill="white" opacity="0.1"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#grayPattern)"/>
            </svg>
            <div class="relative p-6 h-full flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-gear-fill text-white text-xl"></i>
                    </div>
                    <span class="px-3 py-1 bg-white/20 text-white text-xs font-medium rounded-full">3</span>
                </div>
                <div class="flex-1 flex flex-col justify-center">
                    <h3 class="text-white font-bold text-xl mb-2">Sistema</h3>
                    <p class="text-gray-100 text-sm">Preferencias y ajustes</p>
                </div>
                <div class="flex justify-end items-center gap-3">
                    <a href="/settings" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Configurar">
                        <i class="bi bi-eye text-sm"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta Soporte -->
        <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 bg-orange-600 h-56">
            <!-- SVG Background Pattern -->
            <svg class="absolute inset-0 w-full h-full opacity-20" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="orangePattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                        <path d="M20,5 Q35,20 20,35 Q5,20 20,5" fill="white" opacity="0.3"/>
                        <path d="M20,10 Q30,20 20,30 Q10,20 20,10" fill="white" opacity="0.2"/>
                        <path d="M20,15 Q25,20 20,25 Q15,20 20,15" fill="white" opacity="0.1"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#orangePattern)"/>
            </svg>
            <div class="relative p-6 h-full flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-question-circle-fill text-white text-xl"></i>
                    </div>
                    <span class="px-3 py-1 bg-white/20 text-white text-xs font-medium rounded-full">24/7</span>
                </div>
                <div class="flex-1 flex flex-col justify-center">
                    <h3 class="text-white font-bold text-xl mb-2">Soporte</h3>
                    <p class="text-orange-100 text-sm">Documentación y asistencia</p>
                </div>
                <div class="flex justify-end items-center gap-3">
                    <a href="/help" class="inline-flex items-center justify-center w-10 h-10 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-all duration-200" title="Acceder">
                        <i class="bi bi-eye text-sm"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->stop(); ?>