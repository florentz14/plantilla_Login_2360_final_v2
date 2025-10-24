<?php $this->layout('layouts/main', [
    'title' => 'Dashboard de Proyectos',
    'headerTitle' => 'Dashboard de Proyectos',
    'headerDescription' => 'Gestión y seguimiento de proyectos del sistema'
]); ?>

<?php $this->start('main_content') ?>

<!-- Breadcrumb Bar -->
<div class="bg-white/95 backdrop-blur-sm border border-gray-200 rounded-lg shadow-sm p-4 mb-6">
    <div class="flex items-center text-sm">
        <?= breadcrumb_bar([
            ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
            ['text' => 'Proyectos', 'url' => null]
        ]) ?>
    </div>
</div>

<!-- Mensaje Informativo -->
<div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-lg shadow-sm p-6 mb-8 dark:bg-gray-800 dark:border-gray-700" data-aos="fade-down" data-aos-duration="800">
    <div class="flex items-start">
        <div class="flex-shrink-0">
            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center text-white shadow-lg">
                <i class="bi bi-kanban-fill text-2xl"></i>
            </div>
        </div>
        <div class="ml-4">
            <h3 class="text-xl font-bold text-blue-900 dark:text-white mb-2">Dashboard de Proyectos</h3>
            <p class="text-blue-700 dark:text-blue-300 mb-3">
                Gestiona y supervisa todos tus proyectos desde un panel centralizado. 
                Visualiza el progreso, asigna recursos y mantén el control total.
            </p>
            <div class="flex flex-wrap items-center text-sm text-blue-600 dark:text-blue-400 gap-4">
                <div class="flex items-center"><i class="bi bi-clock mr-1"></i> Última actualización: <?= date('H:i:s') ?></div>
                <div class="flex items-center"><i class="bi bi-person mr-1"></i> Usuario: <?= $user['nombre'] ?? 'Usuario' ?></div>
                <div class="flex items-center"><i class="bi bi-kanban mr-1"></i> Proyectos activos: 8</div>
            </div>
        </div>
    </div>
</div>

<!-- MÉTRICAS PRINCIPALES -->
<div class="mb-12">
    <h2 class="text-2xl font-bold text-white mb-6 flex items-center" data-aos="fade-right" data-aos-duration="600">
        <i class="bi bi-graph-up text-green-300 text-2xl mr-2"></i>
        Métricas de Proyectos
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php
        stats_card('Proyectos Activos', '8', 'bi-kanban-fill', '+12%', 'positive', 'blue', 'Este mes');
        stats_card('Tareas Completadas', '156', 'bi-check-circle-fill', '+8%', 'positive', 'green', 'Esta semana');
        stats_card('Proyectos en Retraso', '2', 'bi-exclamation-triangle-fill', '-15%', 'negative', 'red', 'Requieren atención');
        stats_card('Presupuesto Utilizado', '78%', 'bi-pie-chart-fill', '+5%', 'neutral', 'purple', 'Del total asignado');
        ?>
    </div>
</div>

<!-- ESTADO DE PROYECTOS -->
<div class="mb-12">
    <h2 class="text-2xl font-bold text-white mb-6 flex items-center" data-aos="fade-right" data-aos-duration="600">
        <i class="bi bi-kanban text-indigo-300 text-2xl mr-2"></i>
        Estado de Proyectos
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php 
        card('bi-play-circle-fill', 'En Progreso', 'Proyectos activos en desarrollo', '/projects?status=active', '/projects/create', '5', 'Ver proyectos', 'Nuevo proyecto', 'blue', 'blue');
        card('bi-pause-circle-fill', 'Pausados', 'Proyectos temporalmente detenidos', '/projects?status=paused', null, '2', 'Ver pausados', null, 'yellow', 'yellow');
        card('bi-check-circle-fill', 'Completados', 'Proyectos finalizados exitosamente', '/projects?status=completed', null, '12', 'Ver completados', null, 'green', 'green');
        card('bi-x-circle-fill', 'Cancelados', 'Proyectos cancelados o archivados', '/projects?status=cancelled', null, '3', 'Ver cancelados', null, 'red', 'red');
        card('bi-clock-fill', 'Planificados', 'Proyectos programados para iniciar', '/projects?status=planned', null, '4', 'Ver planificados', null, 'purple', 'purple');
        card('bi-exclamation-triangle-fill', 'En Riesgo', 'Proyectos con problemas identificados', '/projects?status=at-risk', null, '1', 'Ver en riesgo', null, 'orange', 'orange');
        ?>
    </div>
</div>

<!-- GESTIÓN RÁPIDA -->
<div class="mb-12 bg-white/10 backdrop-blur-sm rounded-xl p-6">
    <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
        <i class="bi bi-lightning-charge-fill text-yellow-300 text-2xl mr-2"></i>
        Gestión Rápida
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php 
        card('bi-plus-circle-fill', 'Nuevo Proyecto', 'Crear un nuevo proyecto desde cero', '/projects/create', null, null, 'Crear proyecto', null, 'green', 'green');
        card('bi-copy', 'Plantilla', 'Usar plantilla de proyecto existente', '/projects/templates', null, '15', 'Ver plantillas', null, 'blue', 'blue');
        card('bi-upload', 'Importar', 'Importar proyecto desde archivo', '/projects/import', null, null, 'Importar', null, 'purple', 'purple');
        card('bi-calendar-event', 'Cronograma', 'Ver cronograma de todos los proyectos', '/projects/timeline', null, null, 'Ver cronograma', null, 'indigo', 'indigo');
        card('bi-people-fill', 'Equipos', 'Gestionar equipos de proyecto', '/projects/teams', null, '6', 'Ver equipos', null, 'teal', 'teal');
        card('bi-graph-up', 'Reportes', 'Generar reportes de proyectos', '/projects/reports', null, null, 'Ver reportes', null, 'orange', 'orange');
        ?>
    </div>
</div>

<!-- PROYECTOS RECIENTES -->
<div class="mb-12 bg-white/10 backdrop-blur-sm rounded-xl p-6">
    <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
        <i class="bi bi-clock-history text-cyan-300 text-2xl mr-2"></i>
        Proyectos Recientes
    </h2>
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Proyecto</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Estado</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Progreso</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Fecha Límite</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <div class="h-10 w-10 rounded-lg bg-blue-100 dark:bg-blue-900 flex items-center justify-center">
                                        <i class="bi bi-laptop text-blue-600 dark:text-blue-400"></i>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">Sistema de E-commerce</div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">Desarrollo web</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                En Progreso
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: 75%"></div>
                                </div>
                                <span class="text-sm text-gray-600 dark:text-gray-400">75%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                            15 Dic 2024
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="/projects/1" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 mr-3">Ver</a>
                            <a href="/projects/1/edit" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">Editar</a>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <div class="h-10 w-10 rounded-lg bg-purple-100 dark:bg-purple-900 flex items-center justify-center">
                                        <i class="bi bi-phone text-purple-600 dark:text-purple-400"></i>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">App Móvil</div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">Desarrollo móvil</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                Pausado
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                    <div class="bg-yellow-500 h-2 rounded-full" style="width: 45%"></div>
                                </div>
                                <span class="text-sm text-gray-600 dark:text-gray-400">45%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                            20 Ene 2025
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="/projects/2" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 mr-3">Ver</a>
                            <a href="/projects/2/edit" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">Editar</a>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <div class="h-10 w-10 rounded-lg bg-green-100 dark:bg-green-900 flex items-center justify-center">
                                        <i class="bi bi-database text-green-600 dark:text-green-400"></i>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">Migración de BD</div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">Infraestructura</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                Planificado
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                    <div class="bg-gray-400 h-2 rounded-full" style="width: 0%"></div>
                                </div>
                                <span class="text-sm text-gray-600 dark:text-gray-400">0%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                            10 Feb 2025
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="/projects/3" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 mr-3">Ver</a>
                            <a href="/projects/3/edit" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">Editar</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- HERRAMIENTAS Y RECURSOS -->
<div class="mb-12 bg-white/10 backdrop-blur-sm rounded-xl p-6">
    <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
        <i class="bi bi-tools text-slate-300 text-2xl mr-2"></i>
        Herramientas y Recursos
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php 
        card('bi-file-earmark-text', 'Plantillas', 'Plantillas de proyecto predefinidas', '/projects/templates', null, '15', 'Ver plantillas', null, 'blue', 'blue');
        card('bi-people-fill', 'Equipos', 'Gestión de equipos de trabajo', '/projects/teams', null, '6', 'Ver equipos', null, 'green', 'green');
        card('bi-calendar-week', 'Cronogramas', 'Planificación temporal de proyectos', '/projects/schedules', null, null, 'Ver cronogramas', null, 'purple', 'purple');
        card('bi-graph-up', 'Analytics', 'Análisis de rendimiento de proyectos', '/projects/analytics', null, null, 'Ver analytics', null, 'orange', 'orange');
        card('bi-download', 'Exportar', 'Exportar datos de proyectos', '/projects/export', null, null, 'Exportar', null, 'teal', 'teal');
        card('bi-gear-fill', 'Configuración', 'Configuración de proyectos', '/projects/settings', null, null, 'Configurar', null, 'gray', 'gray');
        ?>
    </div>
</div>

<?php $this->stop() ?>
