<?php $this->layout('layouts/main', [
    'title' => 'Dashboard de Tareas',
    'headerTitle' => 'Dashboard de Tareas',
    'headerDescription' => 'Centro de control para gestión y seguimiento de tareas'
]); ?>

<?php $this->start('main_content') ?>

<!-- Breadcrumb Bar -->
<div class="bg-white/95 backdrop-blur-sm border border-gray-200 rounded-lg shadow-sm p-4 mb-6">
    <div class="flex items-center text-sm">
        <?= breadcrumb_bar([
            ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
            ['text' => 'Tareas', 'url' => null]
        ]) ?>
    </div>
</div>

<!-- Mensaje Informativo -->
<div class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-lg shadow-sm p-6 mb-8 dark:bg-gray-800 dark:border-gray-700" data-aos="fade-down" data-aos-duration="800">
    <div class="flex items-start">
        <div class="flex-shrink-0">
            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center text-white shadow-lg">
                <i class="bi bi-list-check text-2xl"></i>
            </div>
        </div>
        <div class="ml-4">
            <h3 class="text-xl font-bold text-green-900 dark:text-white mb-2">Dashboard de Tareas</h3>
            <p class="text-green-700 dark:text-green-300 mb-3">
                Centro de control para todas tus tareas. Organiza, prioriza y completa tus actividades 
                de manera eficiente con herramientas de productividad avanzadas.
            </p>
            <div class="flex flex-wrap items-center text-sm text-green-600 dark:text-green-400 gap-4">
                <div class="flex items-center"><i class="bi bi-clock mr-1"></i> Última actualización: <?= date('H:i:s') ?></div>
                <div class="flex items-center"><i class="bi bi-person mr-1"></i> Usuario: <?= $user['nombre'] ?? 'Usuario' ?></div>
                <div class="flex items-center"><i class="bi bi-list-check mr-1"></i> Tareas pendientes: 24</div>
            </div>
        </div>
    </div>
</div>

<!-- MÉTRICAS DE PRODUCTIVIDAD -->
<div class="mb-12">
    <h2 class="text-2xl font-bold text-white mb-6 flex items-center" data-aos="fade-right" data-aos-duration="600">
        <i class="bi bi-graph-up text-green-300 text-2xl mr-2"></i>
        Métricas de Productividad
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php
        stats_card('Tareas Completadas', '156', 'bi-check-circle-fill', '+18%', 'positive', 'green', 'Esta semana');
        stats_card('Tareas Pendientes', '24', 'bi-clock-fill', '-12%', 'positive', 'blue', 'Por hacer');
        stats_card('Tareas en Progreso', '8', 'bi-play-circle-fill', '+5%', 'neutral', 'yellow', 'Activas');
        stats_card('Productividad', '87%', 'bi-trophy-fill', '+8%', 'positive', 'purple', 'Eficiencia');
        ?>
    </div>
</div>

<!-- KANBAN DE TAREAS -->
<div class="mb-12">
    <h2 class="text-2xl font-bold text-white mb-6 flex items-center" data-aos="fade-right" data-aos-duration="600">
        <i class="bi bi-kanban text-indigo-300 text-2xl mr-2"></i>
        Tablero Kanban
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Por Hacer -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Por Hacer</h3>
                    <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full dark:bg-blue-900 dark:text-blue-300">8</span>
                </div>
            </div>
            <div class="p-4 space-y-3">
                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-3 hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h4 class="text-sm font-medium text-gray-900 dark:text-white">Diseñar mockups</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Proyecto: E-commerce</p>
                        </div>
                        <span class="text-xs text-blue-600 dark:text-blue-400">Alta</span>
                    </div>
                </div>
                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-3 hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h4 class="text-sm font-medium text-gray-900 dark:text-white">Revisar código</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Proyecto: App Móvil</p>
                        </div>
                        <span class="text-xs text-yellow-600 dark:text-yellow-400">Media</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- En Progreso -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700" data-aos="fade-up" data-aos-duration="600" data-aos-delay="200">
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">En Progreso</h3>
                    <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded-full dark:bg-yellow-900 dark:text-yellow-300">5</span>
                </div>
            </div>
            <div class="p-4 space-y-3">
                <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-3 hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h4 class="text-sm font-medium text-gray-900 dark:text-white">Implementar API</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Proyecto: Sistema Web</p>
                        </div>
                        <span class="text-xs text-red-600 dark:text-red-400">Alta</span>
                    </div>
                </div>
                <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-3 hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h4 class="text-sm font-medium text-gray-900 dark:text-white">Testing</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Proyecto: App Móvil</p>
                        </div>
                        <span class="text-xs text-blue-600 dark:text-blue-400">Alta</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- En Revisión -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700" data-aos="fade-up" data-aos-duration="600" data-aos-delay="300">
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">En Revisión</h3>
                    <span class="bg-purple-100 text-purple-800 text-xs font-medium px-2.5 py-0.5 rounded-full dark:bg-purple-900 dark:text-purple-300">3</span>
                </div>
            </div>
            <div class="p-4 space-y-3">
                <div class="bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-lg p-3 hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h4 class="text-sm font-medium text-gray-900 dark:text-white">Documentación</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Proyecto: API</p>
                        </div>
                        <span class="text-xs text-green-600 dark:text-green-400">Baja</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Completadas -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700" data-aos="fade-up" data-aos-duration="600" data-aos-delay="400">
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Completadas</h3>
                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full dark:bg-green-900 dark:text-green-300">12</span>
                </div>
            </div>
            <div class="p-4 space-y-3">
                <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-3 hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h4 class="text-sm font-medium text-gray-900 dark:text-white">Configurar BD</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Proyecto: Sistema Web</p>
                        </div>
                        <span class="text-xs text-gray-600 dark:text-gray-400">✓</span>
                    </div>
                </div>
                <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-3 hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h4 class="text-sm font-medium text-gray-900 dark:text-white">Setup inicial</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Proyecto: App Móvil</p>
                        </div>
                        <span class="text-xs text-gray-600 dark:text-gray-400">✓</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- GESTIÓN RÁPIDA DE TAREAS -->
<div class="mb-12 bg-white/10 backdrop-blur-sm rounded-xl p-6">
    <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
        <i class="bi bi-lightning-charge-fill text-yellow-300 text-2xl mr-2"></i>
        Gestión Rápida
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php 
        card('bi-plus-circle-fill', 'Nueva Tarea', 'Crear una nueva tarea rápidamente', '/tasks/create', null, null, 'Crear tarea', null, 'green', 'green');
        card('bi-list-ul', 'Mis Tareas', 'Ver todas mis tareas asignadas', '/tasks/my-tasks', null, '24', 'Ver mis tareas', null, 'blue', 'blue');
        card('bi-calendar-event', 'Tareas de Hoy', 'Tareas programadas para hoy', '/tasks/today', null, '8', 'Ver de hoy', null, 'orange', 'orange');
        card('bi-clock-history', 'Tareas Vencidas', 'Tareas que han pasado su fecha límite', '/tasks/overdue', null, '3', 'Ver vencidas', null, 'red', 'red');
        card('bi-star-fill', 'Tareas Importantes', 'Tareas marcadas como prioritarias', '/tasks/important', null, '5', 'Ver importantes', null, 'purple', 'purple');
        card('bi-tags', 'Por Etiquetas', 'Filtrar tareas por etiquetas', '/tasks/tags', null, '12', 'Ver etiquetas', null, 'teal', 'teal');
        ?>
    </div>
</div>

<!-- TAREAS RECIENTES -->
<div class="mb-12 bg-white/10 backdrop-blur-sm rounded-xl p-6">
    <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
        <i class="bi bi-clock-history text-cyan-300 text-2xl mr-2"></i>
        Tareas Recientes
    </h2>
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tarea</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Proyecto</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Estado</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Prioridad</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Fecha Límite</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-8 w-8">
                                    <div class="h-8 w-8 rounded-lg bg-blue-100 dark:bg-blue-900 flex items-center justify-center">
                                        <i class="bi bi-code-slash text-blue-600 dark:text-blue-400 text-sm"></i>
                                    </div>
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">Implementar autenticación</div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">Desarrollo</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                            Sistema E-commerce
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                En Progreso
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                Alta
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                            20 Dic 2024
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="/tasks/1" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 mr-3">Ver</a>
                            <a href="/tasks/1/edit" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">Editar</a>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-8 w-8">
                                    <div class="h-8 w-8 rounded-lg bg-green-100 dark:bg-green-900 flex items-center justify-center">
                                        <i class="bi bi-palette text-green-600 dark:text-green-400 text-sm"></i>
                                    </div>
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">Diseñar interfaz</div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">Diseño</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                            App Móvil
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                Por Hacer
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                Media
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                            25 Dic 2024
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="/tasks/2" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 mr-3">Ver</a>
                            <a href="/tasks/2/edit" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">Editar</a>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-8 w-8">
                                    <div class="h-8 w-8 rounded-lg bg-purple-100 dark:bg-purple-900 flex items-center justify-center">
                                        <i class="bi bi-file-text text-purple-600 dark:text-purple-400 text-sm"></i>
                                    </div>
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">Escribir documentación</div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">Documentación</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                            API REST
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200">
                                En Revisión
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                Baja
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                            30 Dic 2024
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="/tasks/3" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 mr-3">Ver</a>
                            <a href="/tasks/3/edit" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">Editar</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- HERRAMIENTAS DE PRODUCTIVIDAD -->
<div class="mb-12 bg-white/10 backdrop-blur-sm rounded-xl p-6">
    <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
        <i class="bi bi-tools text-slate-300 text-2xl mr-2"></i>
        Herramientas de Productividad
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php 
        card('bi-calendar-week', 'Planificador', 'Planificación semanal de tareas', '/tasks/planner', null, null, 'Ver planificador', null, 'blue', 'blue');
        card('bi-graph-up', 'Analytics', 'Análisis de productividad personal', '/tasks/analytics', null, null, 'Ver analytics', null, 'green', 'green');
        card('bi-tags', 'Etiquetas', 'Gestión de etiquetas y categorías', '/tasks/tags', null, '15', 'Ver etiquetas', null, 'purple', 'purple');
        card('bi-timer', 'Tiempo', 'Seguimiento de tiempo por tarea', '/tasks/time-tracking', null, null, 'Ver tiempo', null, 'orange', 'orange');
        card('bi-download', 'Exportar', 'Exportar tareas y reportes', '/tasks/export', null, null, 'Exportar', null, 'teal', 'teal');
        card('bi-gear-fill', 'Configuración', 'Configuración de tareas', '/tasks/settings', null, null, 'Configurar', null, 'gray', 'gray');
        ?>
    </div>
</div>

<?php $this->stop() ?>
