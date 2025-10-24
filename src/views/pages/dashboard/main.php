<?php
/**
 * Dashboard Principal - Vista Alternativa
 * Vista principal del dashboard con layout diferente
 */

$user = $user ?? null;
$userName = $user['nombre'] ?? 'Usuario';

// Configurar variables para el layout
$title = 'Dashboard Principal - Panel de Control';
$headerTitle = 'Dashboard Principal';
$headerDescription = 'Hola, ' . $userName . '! 👋';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'headerTitle' => $headerTitle,
    'headerDescription' => $headerDescription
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

<div class="dashboard-main">
    <div class="container mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow-lg p-8">
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-gray-800 mb-4">
                    Dashboard Principal
                </h1>
                <p class="text-xl text-gray-600">
                    Hola, <?= $this->e($userName) ?>! 👋
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card 1 -->
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold">Usuarios Activos</h3>
                            <p class="text-3xl font-bold">1,234</p>
                        </div>
                        <i class="bi bi-people text-4xl opacity-80"></i>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold">Tareas Completadas</h3>
                            <p class="text-3xl font-bold">89</p>
                        </div>
                        <i class="bi bi-check-circle text-4xl opacity-80"></i>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold">Proyectos</h3>
                            <p class="text-3xl font-bold">12</p>
                        </div>
                        <i class="bi bi-folder text-4xl opacity-80"></i>
                    </div>
                </div>
            </div>

            <div class="mt-8 text-center">
                <p class="text-gray-600 mb-4">
                    Sistema funcionando correctamente ✅
                </p>
                <div class="flex justify-center space-x-4">
                    <a href="/users" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                        Gestionar Usuarios
                    </a>
                    <a href="/profile" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-colors">
                        Mi Perfil
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->stop() ?>