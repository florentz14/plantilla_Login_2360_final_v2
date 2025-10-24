<?php $this->layout('layouts/main', [
    'title' => $title ?? 'Actividad de Usuarios',
    'active' => $active ?? 'users'
]) ?>

<?php $this->start('main_content') ?>
<div class="bg-gray-50 rounded-2xl">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-700 px-6 py-8 rounded-b-2xl">
        <div class="max-w-7xl mx-auto">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-2">
                        <i class="bi bi-activity mr-3"></i>Actividad de Usuarios
                    </h1>
                    <p class="text-blue-100 text-lg">Monitoreo y análisis de la actividad del sistema</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="bg-white/20 backdrop-blur-sm rounded-xl px-4 py-2">
                        <div class="text-white/80 text-sm">Última actualización</div>
                        <div class="text-white font-semibold" id="lastUpdate"><?= date('H:i:s') ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Breadcrumb -->
    <div class="bg-white/95 backdrop-blur-sm border-b border-gray-200 px-6 py-4 rounded-b-xl">
        <div class="max-w-7xl mx-auto">
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="/dashboard" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                            <i class="bi bi-house mr-2"></i>Dashboard
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="bi bi-chevron-right text-gray-400 mx-1"></i>
                            <a href="/users" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">
                                <i class="bi bi-people mr-1"></i>Usuarios
                            </a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i class="bi bi-chevron-right text-gray-400 mx-1"></i>
                            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">
                                <i class="bi bi-activity mr-1"></i>Actividad
                            </span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-8">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Users -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Total Usuarios</p>
                        <p class="text-3xl font-bold text-gray-900"><?= number_format($stats['total_users']) ?></p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-lg">
                        <i class="bi bi-people text-2xl text-blue-600"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <span class="text-green-600 font-medium">+12%</span>
                    <span class="text-gray-500 ml-2">vs mes anterior</span>
                </div>
            </div>

            <!-- Active Today -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Activos Hoy</p>
                        <p class="text-3xl font-bold text-gray-900"><?= number_format($stats['active_today']) ?></p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-lg">
                        <i class="bi bi-person-check text-2xl text-green-600"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <span class="text-green-600 font-medium"><?= $stats['activity_rate'] ?>%</span>
                    <span class="text-gray-500 ml-2">tasa de actividad</span>
                </div>
            </div>

            <!-- New This Week -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Nuevos Esta Semana</p>
                        <p class="text-3xl font-bold text-gray-900"><?= number_format($stats['new_this_week']) ?></p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-lg">
                        <i class="bi bi-person-plus text-2xl text-purple-600"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <span class="text-purple-600 font-medium">+8</span>
                    <span class="text-gray-500 ml-2">desde ayer</span>
                </div>
            </div>

            <!-- Inactive Users -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Inactivos (30d)</p>
                        <p class="text-3xl font-bold text-gray-900"><?= number_format($stats['inactive_users']) ?></p>
                    </div>
                    <div class="bg-orange-100 p-3 rounded-lg">
                        <i class="bi bi-person-x text-2xl text-orange-600"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <span class="text-orange-600 font-medium">-3</span>
                    <span class="text-gray-500 ml-2">desde ayer</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Recent Activity -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="bi bi-clock-history mr-2 text-blue-600"></i>
                        Actividad Reciente
                    </h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <?php foreach ($recentActivity as $activity): ?>
                        <div class="flex items-start space-x-3 p-4 rounded-xl hover:bg-gray-50 transition-colors duration-200 border border-gray-100">
                            <div class="flex-shrink-0">
                                <?php
                                $iconClass = 'bi-activity text-gray-600'; // default
                                switch($activity['type']) {
                                    case 'login':
                                        $iconClass = 'bi-box-arrow-in-right text-green-600';
                                        break;
                                    case 'update':
                                        $iconClass = 'bi-pencil-square text-blue-600';
                                        break;
                                    case 'create':
                                        $iconClass = 'bi-plus-circle text-purple-600';
                                        break;
                                    case 'comment':
                                        $iconClass = 'bi-chat-dots text-orange-600';
                                        break;
                                }
                                ?>
                                <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                                    <i class="bi <?= $iconClass ?>"></i>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900"><?= e($activity['user']) ?></p>
                                <p class="text-sm text-gray-600"><?= e($activity['action']) ?></p>
                                <p class="text-xs text-gray-500"><?= date('H:i', strtotime($activity['time'])) ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Most Active Users -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-yellow-50 to-orange-50">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="bi bi-trophy mr-2 text-yellow-600"></i>
                        Usuarios Más Activos
                    </h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <?php foreach ($mostActiveUsers as $index => $user): ?>
                        <div class="flex items-center space-x-4 p-4 rounded-xl hover:bg-gray-50 transition-colors duration-200 border border-gray-100">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold">
                                    <?= $index + 1 ?>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900"><?= e($user['user']) ?></p>
                                <p class="text-xs text-gray-500"><?= e($user['role']) ?></p>
                            </div>
                            <div class="flex-shrink-0 text-right">
                                <p class="text-sm font-medium text-gray-900"><?= $user['login_count'] ?> logins</p>
                                <p class="text-xs text-gray-500"><?= date('H:i', strtotime($user['last_activity'])) ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activity Chart Placeholder -->
        <div class="mt-8 bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-green-50 to-emerald-50">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="bi bi-graph-up mr-2 text-green-600"></i>
                    Actividad por Día (Últimos 7 días)
                </h3>
            </div>
            <div class="p-6">
                <div class="h-64 flex items-center justify-center bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl border border-gray-200">
                    <div class="text-center">
                        <i class="bi bi-bar-chart text-4xl text-gray-400 mb-2"></i>
                        <p class="text-gray-500">Gráfico de actividad</p>
                        <p class="text-sm text-gray-400">Se implementará con Chart.js</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->stop() ?>

<?php $this->start('scripts'); ?>
<script>
// Auto-refresh last update time
setInterval(function() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('es-ES');
    document.getElementById('lastUpdate').textContent = timeString;
}, 1000);
</script>
<?php $this->stop() ?>
