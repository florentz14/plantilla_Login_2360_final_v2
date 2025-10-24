<?php
/**
 * Componente Sidebar con 3 niveles de profundidad
 * Compatible con config/sidebar.php y estilos existentes
 */

// Obtener datos del usuario autenticado
$user = auth_user();
$userRoles = $user['roles'] ?? [];
$userPermissions = $user['permissions'] ?? [];

// Cargar configuración del sidebar
$sidebarConfig = include __DIR__ . '/../../../config/sidebar.php';
$menuItems = $sidebarConfig['sidebar_menu'];
?>

<!-- Sidebar Component -->
<aside :class="sidebarExpanded ? 'w-64' : 'w-16'" 
       class="sidebar-gradient transition-all duration-300 ease-in-out fixed left-0 top-0 bottom-0 z-40 flex flex-col"
       data-aos="slide-right"
       x-data="sidebarApp()"
       x-init="init()">
    
    <!-- Sidebar Header -->
    <div class="flex items-center justify-center h-16 px-4 border-b border-white/20">
        <div class="flex items-center space-x-3">
            <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                <i class="bi bi-lightning-charge text-white text-sm"></i>
            </div>
            <span x-show="sidebarExpanded" 
                x-transition:enter="transition ease-out duration-300 delay-150"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="text-white font-bold text-lg">LoginPro</span>
        </div>
    </div>

    <!-- User Panel -->
    <div class="px-4 py-6">
        <div class="py-3 px-4 mb-6 bg-gradient-to-br from-white/10 to-white/5 rounded-xl mx-2 backdrop-blur-sm" data-aos="fade-up" data-aos-delay="100">
            <!-- User Info Header - Responsive -->
            <div x-show="sidebarExpanded" class="flex flex-col items-center text-center space-y-2">
                <!-- Avatar centrado cuando expandido -->
                <?php if (!empty($user['avatar'])): ?>
                    <img src="<?= htmlspecialchars($user['avatar']) ?>" alt="<?= htmlspecialchars($user['nombre'] ?? 'Usuario') ?>" 
                         class="w-16 h-16 rounded-full ring-4 ring-blue-100 object-cover">
                <?php else: ?>
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full flex items-center justify-center">
                        <i class="bi bi-person text-white text-2xl"></i>
                    </div>
                <?php endif; ?>
                <div class="text-center">
                    <h3 class="text-white font-semibold text-sm"><?= htmlspecialchars($user['nombre'] ?? 'Usuario') ?></h3>
                    <span class="inline-block bg-white/20 text-white text-xs px-3 py-1 rounded-full"><?= htmlspecialchars($user['role'] ?? 'Usuario') ?></span>
                </div>
            </div>
            
            <!-- Icono de usuario cuando contraído -->
            <div x-show="!sidebarExpanded" class="flex items-center justify-center w-full">
                <i class="bi bi-person text-white text-lg"></i>
            </div>
        </div>
        
        <!-- Barra divisora horizontal de extremo a extremo -->
        <div class="border-b border-white/20 -mx-4"></div>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 overflow-y-auto scrollbar-thin scrollbar-thumb-gray-300 scrollbar-track-transparent hover:scrollbar-thumb-gray-400">
        <div class="px-4 pb-6">
            <ul class="space-y-1">
                <?php foreach ($menuItems as $index => $menu): ?>
                    <li>
                        <?php if (!empty($menu['submenu'])): ?>
                            <!-- Elemento con submenú (Nivel 1) -->
                            <div @click="toggleMenu('menu-<?= $index ?>')"
                                class="flex items-center px-3 py-2 rounded-lg text-white/80 hover:bg-white/10 hover:text-white transition-all duration-200 cursor-pointer">
                                <i class="<?= $menu['icon'] ?> w-5 text-lg"></i>
                                <span x-show="sidebarExpanded"
                                    x-transition:enter="transition ease-out duration-300 delay-150"
                                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                    x-transition:leave="transition ease-in duration-150"
                                    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                    class="ml-3 flex-1"><?= $menu['title'] ?></span>
                                <?php if ($menu['badge']): ?>
                                    <span x-show="sidebarExpanded" class="ml-2 px-2 py-1 text-xs bg-red-500 text-white rounded-full"><?= $menu['badge'] ?></span>
                                <?php endif; ?>
                                <i x-show="sidebarExpanded" :class="isMenuOpen('menu-<?= $index ?>') ? 'rotate-90' : ''"
                                    class="bi bi-chevron-right ml-2 mr-1 transform transition-transform duration-200"></i>
                            </div>
                            
                            <!-- Submenú (Nivel 2) -->
                            <ul x-show="isMenuOpen('menu-<?= $index ?>') && sidebarExpanded"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 transform scale-95"
                                x-transition:enter-end="opacity-100 transform scale-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100"
                                x-transition:leave-end="opacity-0"
                                class="ml-4 mt-1 space-y-1">
                                
                                <?php foreach ($menu['submenu'] as $subIndex => $submenu): ?>
                                    <li>
                                        <?php if (!empty($submenu['submenu'])): ?>
                                            <!-- Elemento con sub-submenú (Nivel 2) -->
                                            <div @click="toggleMenu('submenu-<?= $index ?>-<?= $subIndex ?>')"
                                                class="flex items-center px-3 py-2 rounded-lg text-white/70 hover:bg-white/10 hover:text-white transition-all duration-200 cursor-pointer">
                                                <i class="<?= $submenu['icon'] ?? 'bi bi-circle' ?> w-4 text-sm"></i>
                                                <span class="ml-3 flex-1 text-sm"><?= $submenu['title'] ?></span>
                                                <i :class="isMenuOpen('submenu-<?= $index ?>-<?= $subIndex ?>') ? 'rotate-90' : ''"
                                                    class="bi bi-chevron-right ml-2 mr-1 transform transition-transform duration-200 text-xs"></i>
                                            </div>
                                            
                                            <!-- Sub-submenú (Nivel 3) -->
                                            <ul x-show="isMenuOpen('submenu-<?= $index ?>-<?= $subIndex ?>')"
                                                x-transition:enter="transition ease-out duration-200"
                                                x-transition:enter-start="opacity-0 transform scale-95"
                                                x-transition:enter-end="opacity-100 transform scale-100"
                                                x-transition:leave="transition ease-in duration-150"
                                                x-transition:leave-start="opacity-100"
                                                x-transition:leave-end="opacity-0"
                                                class="ml-6 mt-1 space-y-1">
                                                
                                                <?php foreach ($submenu['submenu'] as $subSubmenu): ?>
                                                    <li>
                                                        <a href="<?= url($subSubmenu['url']) ?>"
                                                            class="flex items-center px-3 py-2 rounded-lg text-white/60 hover:bg-white/10 hover:text-white transition-all duration-200">
                                                            <i class="<?= $subSubmenu['icon'] ?? 'bi bi-circle-fill' ?> w-3 text-xs"></i>
                                                            <span class="ml-3 text-xs"><?= $subSubmenu['title'] ?></span>
                                                        </a>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php else: ?>
                                            <!-- Elemento simple (Nivel 2) -->
                                            <a href="<?= url($submenu['url']) ?>"
                                                class="flex items-center px-3 py-2 rounded-lg text-white/70 hover:bg-white/10 hover:text-white transition-all duration-200">
                                                <i class="<?= $submenu['icon'] ?? 'bi bi-circle' ?> w-4 text-sm"></i>
                                                <span class="ml-3 text-sm"><?= $submenu['title'] ?></span>
                                            </a>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <!-- Elemento simple (Nivel 1) -->
                            <a href="<?= url($menu['url']) ?>"
                                class="flex items-center px-3 py-2 rounded-lg text-white/80 hover:bg-white/10 hover:text-white transition-all duration-200">
                                <i class="<?= $menu['icon'] ?> w-5 text-lg"></i>
                                <span x-show="sidebarExpanded"
                                    x-transition:enter="transition ease-out duration-300 delay-150"
                                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                    x-transition:leave="transition ease-in duration-150"
                                    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                    class="ml-3 flex-1"><?= $menu['title'] ?></span>
                                <?php if ($menu['badge']): ?>
                                    <span x-show="sidebarExpanded" class="ml-2 px-2 py-1 text-xs bg-red-500 text-white rounded-full"><?= $menu['badge'] ?></span>
                                <?php endif; ?>
                            </a>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </nav>
</aside>

<script>
// Alpine.js Component para el Sidebar
function sidebarApp() {
    return {
        openMenus: {},
        
        init() {
            // Inicializar todos los menús como cerrados
            <?php foreach ($menuItems as $index => $menu): ?>
                this.openMenus['menu-<?= $index ?>'] = false;
                <?php if (!empty($menu['submenu'])): ?>
                    <?php foreach ($menu['submenu'] as $subIndex => $submenu): ?>
                        <?php if (!empty($submenu['submenu'])): ?>
                            this.openMenus['submenu-<?= $index ?>-<?= $subIndex ?>'] = false;
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            <?php endforeach; ?>
        },
        
        toggleMenu(menuKey) {
            this.openMenus[menuKey] = !this.openMenus[menuKey];
        },
        
        isMenuOpen(menuKey) {
            return this.openMenus[menuKey] || false;
        }
    }
}
</script>

<style>
/* Estilos adicionales para el sidebar de 3 niveles */
.sidebar-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

/* Scrollbar personalizado */
.scrollbar-thin {
    scrollbar-width: thin;
}

.scrollbar-thumb-gray-300::-webkit-scrollbar-thumb {
    background-color: rgba(209, 213, 219, 0.3);
    border-radius: 0.375rem;
}

.scrollbar-track-transparent::-webkit-scrollbar-track {
    background-color: transparent;
}

.hover\:scrollbar-thumb-gray-400:hover::-webkit-scrollbar-thumb {
    background-color: rgba(156, 163, 175, 0.4);
}

/* Transiciones suaves para los menús */
.space-y-1 > li {
    transition: all 0.2s ease-in-out;
}

/* Efectos hover mejorados */
.hover\:bg-white\/10:hover {
    background-color: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
}

/* Indicadores de estado activo */
[aria-expanded="true"] .bi-chevron-right {
    transform: rotate(90deg);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .sidebar-gradient {
        transform: translateX(-100%);
    }
    
    .sidebar-gradient.show {
        transform: translateX(0);
    }
}
</style>
