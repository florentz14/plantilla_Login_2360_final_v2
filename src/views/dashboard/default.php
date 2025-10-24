<?php
/**
 * Dashboard Principal
 * Vista principal del dashboard del usuario autenticado
 */

// Obtener datos del usuario
$user = $user ?? null;
$userName = $user['nombre'] ?? 'Usuario';
$userEmail = $user['email'] ?? '';
$userLevel = $user['nivel'] ?? 'BASICO';

// Configurar variables para el layout
$title = 'Dashboard - Panel de Control';
$headerTitle = 'Dashboard';
$headerDescription = 'Bienvenido de vuelta, ' . $userName;
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'headerTitle' => $headerTitle,
    'headerDescription' => $headerDescription
]); ?>


<!-- Estadísticas Rápidas -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                        <i class="bi bi-people text-white"></i>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">
                            Total Usuarios
                        </dt>
                        <dd class="text-lg font-medium text-gray-900">
                            1,234
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                        <i class="bi bi-check-circle text-white"></i>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">
                            Tareas Completadas
                        </dt>
                        <dd class="text-lg font-medium text-gray-900">
                            89
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-yellow-500 rounded-md flex items-center justify-center">
                        <i class="bi bi-clock text-white"></i>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">
                            Pendientes
                        </dt>
                        <dd class="text-lg font-medium text-gray-900">
                            12
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-purple-500 rounded-md flex items-center justify-center">
                        <i class="bi bi-graph-up text-white"></i>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">
                            Crecimiento
                        </dt>
                        <dd class="text-lg font-medium text-gray-900">
                            +12.5%
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Mensaje de Bienvenida -->
<div class="bg-white shadow rounded-lg p-6">
    <div class="text-center">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">
            ¡Bienvenido al Dashboard!
        </h2>
        <p class="text-gray-600 mb-6">
            Aquí puedes gestionar tu cuenta, ver estadísticas y acceder a todas las funcionalidades del sistema.
        </p>
        <div class="flex justify-center space-x-4">
            <a href="/profile" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition-colors">
                <i class="bi bi-person mr-2"></i>
                Mi Perfil
            </a>
            <a href="/settings" class="bg-gray-600 text-white px-6 py-2 rounded-md hover:bg-gray-700 transition-colors">
                <i class="bi bi-gear mr-2"></i>
                Configuración
            </a>
        </div>
    </div>
</div>
</div>
