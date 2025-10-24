<?php
/**
 * Top Navigation Bar Component - Clonado del navbar interno del main.php
 * Barra de navegación superior del dashboard con todas las funcionalidades
 */

// Cargar arrays de configuración
$messages = include __DIR__ . '/../../../../config/messages.php';
$notifications = include __DIR__ . '/../../../../config/notifications.php';
?>

<!-- Fixed Top Navigation Bar -->
    <header class="fixed top-0 glass-effect shadow-sm z-50 transition-all duration-300 ease-in-out"
    :style="`left: ${sidebarExpanded ? '16rem' : '4rem'}; right: 0;`"
    data-aos="fade-down">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            <!-- Left side -->
            <div class="flex items-center space-x-4">
                <button @click="sidebarExpanded = !sidebarExpanded"
                    class="p-2 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors duration-200">
                    <i class="bi bi-list text-xl"></i>
                </button>
                    <nav class="hidden md:flex space-x-2">
                        <a href="<?= url('/') ?>"
                            class="text-blue-600 hover:text-blue-700 p-2 rounded-lg hover:bg-blue-50 transition-all duration-200"
                            title="Ir al Inicio Público">
                            <i class="bi bi-house text-xl"></i>
                        </a>
                    </nav>
            </div>

            <!-- Right side -->
            <div class="flex items-center space-x-4">
                    <!-- Messages -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open"
                            class="relative p-2 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors duration-200">
                            <i class="bi bi-chat-dots text-xl"></i>
            <span
                class="absolute -top-2 -right-2 h-6 w-6 bg-red-500 rounded-full flex items-center justify-center text-xs text-white font-bold shadow-sm"><?php 
                $unreadCount = count(array_filter($messages, fn($msg) => $msg['unread']));
                echo $unreadCount > 9 ? '9+' : $unreadCount;
                ?></span>
                        </button>
                        <div x-show="open" @click.away="open = false"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 transform scale-95"
                            x-transition:enter-end="opacity-100 transform scale-100"
                            class="absolute right-0 mt-2 w-96 bg-white/95 backdrop-blur-md rounded-xl shadow-2xl border border-white/20">
                            <div class="p-6">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-gray-800 font-bold text-lg">Messages</h3>
                                    <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full font-medium"><?php 
                    $unreadCount = count(array_filter($messages, fn($msg) => $msg['unread']));
                    echo ($unreadCount > 9 ? '9+' : $unreadCount) . ' New';
                    ?></span>
                                </div>
                                <div class="space-y-3">
                                    <?php 
                                    $unreadMessages = array_filter($messages, fn($msg) => $msg['unread']);
                                    $displayMessages = array_slice($unreadMessages, 0, 3); // Mostrar solo los primeros 3 no leídos
                                    
                                    foreach ($displayMessages as $message): 
                                        $statusColor = match($message['status']) {
                                            'online' => 'ring-green-200',
                                            'away' => 'ring-yellow-200',
                                            'offline' => 'ring-gray-200',
                                            default => 'ring-blue-200'
                                        };
                                        
                                        $statusDot = match($message['status']) {
                                            'online' => 'bg-green-500',
                                            'away' => 'bg-yellow-500',
                                            'offline' => 'bg-gray-400',
                                            default => 'bg-blue-500'
                                        };
                                    ?>
                                    <a href="<?= url('/messages/' . $message['id']) ?>"
                                        class="flex items-center space-x-4 p-3 rounded-lg hover:bg-gray-50 transition-colors duration-200 cursor-pointer">
                                        <img src="<?= $this->e($message['avatar']) ?>"
                                            alt="<?= $this->e($message['from']) ?>" class="w-12 h-12 rounded-full ring-2 <?= $statusColor ?>">
                                        <div class="flex-1">
                                            <p class="text-gray-800 text-sm font-semibold"><?= $this->e($message['from']) ?></p>
                                            <p class="text-gray-600 text-xs"><?= $this->e($message['message']) ?></p>
                                            <p class="text-gray-400 text-xs mt-1"><?= $this->e($message['time']) ?></p>
                                        </div>
                                        <div class="w-3 h-3 <?= $statusDot ?> rounded-full"></div>
                                    </a>
                                    <?php endforeach; ?>
                                </div>
                                <div class="mt-4 pt-4 border-t border-gray-200">
                                    <a href="<?= url('/messages') ?>" class="w-full text-center text-blue-600 hover:text-blue-700 text-sm font-medium transition-colors duration-200">
                                        View All Messages
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                <!-- Notifications -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open"
                        class="relative p-2 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors duration-200">
                        <i class="bi bi-bell text-xl"></i>
            <span
                class="absolute -top-2 -right-2 h-6 w-6 bg-yellow-500 rounded-full flex items-center justify-center text-xs text-white font-bold shadow-sm"><?php 
                $unreadCount = count(array_filter($notifications, fn($notif) => $notif['unread']));
                echo $unreadCount > 9 ? '9+' : $unreadCount;
                ?></span>
                    </button>
                    <div x-show="open" @click.away="open = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform scale-95"
                        x-transition:enter-end="opacity-100 transform scale-100"
                        class="absolute right-0 mt-2 w-96 bg-white/95 backdrop-blur-md rounded-xl shadow-2xl border border-white/20">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-gray-800 font-bold text-lg">Notifications</h3>
                                <span class="bg-yellow-500 text-white text-xs px-2 py-1 rounded-full font-medium"><?php 
                    $unreadCount = count(array_filter($notifications, fn($notif) => $notif['unread']));
                    echo ($unreadCount > 9 ? '9+' : $unreadCount) . ' New';
                    ?></span>
                            </div>
                            <div class="space-y-3">
                                <?php 
                                $displayNotifications = array_slice($notifications, 0, 3); // Mostrar solo las primeras 3
                                
                                foreach ($displayNotifications as $notification): 
                                    $iconClass = match($notification['type']) {
                                        'task' => 'bi bi-list-check text-blue-600',
                                        'system' => 'bi bi-gear text-green-600',
                                        'meeting' => 'bi bi-calendar text-purple-600',
                                        'message' => 'bi bi-envelope text-blue-600',
                                        'warning' => 'bi bi-exclamation-triangle text-yellow-600',
                                        'success' => 'bi bi-check-circle text-green-600',
                                        default => 'bi bi-bell text-gray-600'
                                    };
                                    
                                    $bgClass = match($notification['type']) {
                                        'task' => 'bg-blue-100',
                                        'system' => 'bg-green-100',
                                        'meeting' => 'bg-purple-100',
                                        'message' => 'bg-blue-100',
                                        'warning' => 'bg-yellow-100',
                                        'success' => 'bg-green-100',
                                        default => 'bg-gray-100'
                                    };
                                ?>
                                <a href="<?= route('notificaciones.show', ['id' => $notification['id']]) ?>"
                                    class="flex items-center space-x-4 p-3 rounded-lg hover:bg-gray-50 transition-colors duration-200 cursor-pointer">
                                    <div class="p-2 <?= $bgClass ?> rounded-lg">
                                        <i class="<?= $iconClass ?> text-lg"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-gray-800 text-sm font-semibold"><?= $this->e($notification['title']) ?></p>
                                        <p class="text-gray-600 text-xs"><?= $this->e($notification['message']) ?></p>
                                        <p class="text-gray-400 text-xs mt-1"><?= $this->e($notification['time']) ?></p>
                                    </div>
                                    <?php if ($notification['unread']): ?>
                                        <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                                    <?php endif; ?>
                                </a>
                                <?php endforeach; ?>
                            </div>
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <a href="<?= route('notificaciones.index') ?>" class="w-full text-center text-blue-600 hover:text-blue-700 text-sm font-medium transition-colors duration-200">
                        View All Notifications
                    </a>
                </div>
                        </div>
                    </div>
                </div>

                <!-- Fullscreen -->
                <div x-data="{ isFullscreen: false }">
                    <button @click="toggleFullscreen()"
                        class="p-2 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors duration-200"
                        :title="isFullscreen ? 'Exit Fullscreen' : 'Enter Fullscreen'">
                        <i :class="isFullscreen ? 'bi bi-fullscreen-exit' : 'bi bi-arrows-fullscreen'" class="text-xl"></i>
                    </button>
                </div>

                <!-- Settings -->
                <button @click="openSettingsModal = true"
                    class="p-2 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors duration-200">
                    <i class="bi bi-gear text-xl"></i>
                </button>

                <!-- User Dropdown -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open"
                        class="flex items-center space-x-2 p-2 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors duration-200">
                        <img src="<?= $this->userAvatarUrl($user) ?>"
                            alt="<?= $this->e(($user['nombre'] ?? '') . ' ' . ($user['apellido'] ?? '')) ?>" 
                            class="w-8 h-8 rounded-full ring-2 ring-gray-200">
                        <span class="hidden md:block text-sm font-medium"><?= $this->e(($user['nombre'] ?? '') . ' ' . ($user['apellido'] ?? '') ?: 'Usuario') ?></span>
                        <i class="bi bi-chevron-down text-sm"></i>
                    </button>
                    <div x-show="open" @click.away="open = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform scale-95"
                        x-transition:enter-end="opacity-100 transform scale-100"
                        class="absolute right-0 mt-2 w-96 bg-white/95 backdrop-blur-md rounded-xl shadow-2xl border border-white/20">
                        <div class="p-6">
                            <!-- User Info -->
                            <div class="flex items-center space-x-4 mb-4">
                                <img src="<?= $this->userAvatarUrl($user) ?>"
                                    alt="<?= $this->e(($user['nombre'] ?? '') . ' ' . ($user['apellido'] ?? '')) ?>" 
                                    class="w-16 h-16 rounded-full ring-4 ring-blue-100">
                                <div class="flex-1">
                                    <h3 class="text-gray-800 font-bold text-lg"><?= $this->e(($user['nombre'] ?? '') . ' ' . ($user['apellido'] ?? '') ?: 'Usuario') ?></h3>
                                    <p class="text-gray-600 text-sm"><?= $this->e($user['email'] ?? 'usuario@ejemplo.com') ?></p>
                                    <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full mt-1"><?= $this->e($user['role'] ?? 'Usuario') ?></span>
                                </div>
                            </div>
                            
                            <!-- Menu Items -->
                            <div class="space-y-2">
                                <a href="<?= route('profile.show') ?>" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-50 transition-colors duration-200 cursor-pointer">
                                    <div class="p-2 bg-blue-100 rounded-lg">
                                        <i class="bi bi-person text-blue-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-gray-800 text-sm font-medium">My Profile</p>
                                        <p class="text-gray-600 text-xs">Account settings and preferences</p>
                                    </div>
                                </a>
                                <a href="<?= route('settings') ?>" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-50 transition-colors duration-200 cursor-pointer">
                                    <div class="p-2 bg-green-100 rounded-lg">
                                        <i class="bi bi-gear text-green-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-gray-800 text-sm font-medium">Settings</p>
                                        <p class="text-gray-600 text-xs">Manage your account settings</p>
                                    </div>
                                </a>
                                <a href="<?= route('roles.index') ?>" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-50 transition-colors duration-200 cursor-pointer">
                                    <div class="p-2 bg-purple-100 rounded-lg">
                                        <i class="bi bi-people text-purple-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-gray-800 text-sm font-medium">Roles</p>
                                        <p class="text-gray-600 text-xs">Manage user roles and permissions</p>
                                    </div>
                                </a>
                                <a href="<?= route('permisos.index') ?>" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-50 transition-colors duration-200 cursor-pointer">
                                    <div class="p-2 bg-indigo-100 rounded-lg">
                                        <i class="bi bi-shield-check text-indigo-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-gray-800 text-sm font-medium">Permissions</p>
                                        <p class="text-gray-600 text-xs">Configure system permissions</p>
                                    </div>
                                </a>
                                <a href="<?= route('help') ?>" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-50 transition-colors duration-200 cursor-pointer">
                                    <div class="p-2 bg-orange-100 rounded-lg">
                                        <i class="bi bi-question-circle text-orange-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-gray-800 text-sm font-medium">Help & Support</p>
                                        <p class="text-gray-600 text-xs">Get help and contact support</p>
                                    </div>
                                </a>
                            </div>
                            
                            <!-- Sign Out -->
                            <div class="mt-4 pt-4 border-t border-gray-200">
                                <form method="POST" action="<?= route('logout.post') ?>" class="w-full">
                                    <button type="submit" class="w-full flex items-center justify-center space-x-2 p-3 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 transition-colors duration-200">
                                        <i class="bi bi-box-arrow-right"></i>
                                        <span class="font-medium">Sign Out</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- JavaScript para funcionalidad de pantalla completa -->
<script>
function toggleFullscreen() {
    if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen();
    } else {
        if (document.exitFullscreen) {
            document.exitFullscreen();
        }
    }
}

// Escuchar cambios de pantalla completa
document.addEventListener('fullscreenchange', function() {
    const isFullscreen = !!document.fullscreenElement;
    // Actualizar el estado en Alpine.js si es necesario
    if (window.Alpine && window.Alpine.store) {
        window.Alpine.store('app').isFullscreen = isFullscreen;
    }
});
</script>