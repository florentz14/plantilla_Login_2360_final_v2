<?php
/**
 * Dynamic Sidebar Component using Database Models
 * Genera el sidebar dinámicamente desde la base de datos usando los modelos SidebarMenu
 * Mantiene la misma estructura visual que el sidebar estático
 */

// Obtener información del usuario usando helper mejorado
$userInfo = getSidebarUserInfo();

// Obtener menús filtrados por permisos del usuario (usando helper global)
// El helper automáticamente obtiene los permisos del usuario autenticado
$menus = getSidebarMenus();

// Obtener tema actual del sidebar
$currentTheme = getCurrentSidebarTheme();
$themeConfig = getSidebarThemeConfig($currentTheme);
?>

<aside :class="sidebarExpanded ? 'w-64' : 'w-16'" 
       class="sidebar-gradient sidebar-theme-<?= $currentTheme ?> transition-all duration-300 ease-in-out fixed left-0 top-0 bottom-0 z-40 flex flex-col"
       data-aos="slide-right"
       x-data="dashboardApp()"
       style="background: <?= $themeConfig['background'] ?>">
    
    <!-- Brand Logo - Fijo en la parte superior -->
    <div class="flex-shrink-0">
        <a href="/" class="brand-link <?= $themeConfig['brand_bg'] ?> flex items-center px-4 py-4 text-white <?= $themeConfig['brand_hover'] ?> transition-colors duration-200 h-16">
            <div class="brand-image flex h-8 w-8 items-center justify-center rounded-lg bg-white bg-opacity-20">
                <i class="bi bi-speedometer2 text-white text-lg"></i>
            </div>
            <span class="brand-text ml-3 text-lg font-light">TailAdmin</span>
        </a>
    </div>

    <!-- User Panel - Fijo debajo del Brand Logo -->
    <div class="flex-shrink-0 p-4 border-b <?= $themeConfig['border_color'] ?>" data-aos="fade-up" data-aos-delay="100">
        <div class="flex items-center space-x-3">
            <img src="<?= $userInfo['avatar'] ?: 'https://ui-avatars.com/api/?name=' . urlencode($userInfo['nombre'] . ' ' . $userInfo['apellido']) . '&background=3b82f6&color=fff' ?>"
                alt="User" class="w-10 h-10 rounded-full ring-2 ring-white/20">
            <div x-show="sidebarExpanded" 
                 x-transition:enter="transition ease-out duration-300 delay-150"
                 x-transition:enter-start="opacity-0" 
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100" 
                 x-transition:leave-end="opacity-0">
                <p class="text-white font-medium"><?= $userInfo['nombre'] ?> <?= $userInfo['apellido'] ?></p>
                <p class="text-white/70 text-sm"><?= $userInfo['role'] ?: 'Usuario' ?></p>
            </div>
        </div>
    </div>

    <!-- Navigation Menu - Scrolleable -->
    <nav class="flex-1 p-4 custom-scrollbar overflow-y-auto">
        <ul class="space-y-2">
            <?php foreach ($menus as $menu): ?>
                <li data-aos="fade-up" data-aos-delay="<?= ($menu['order'] ?? 1) * 50 + 200 ?>">
                    <?php if (!empty($menu['submenus'])): ?>
                        <!-- Menu con submenús -->
                        <div class="mb-2">
                            <button @click="toggleMenu('<?= $menu['menu_id'] ?>')"
                                    class="w-full flex items-center justify-between px-3 py-2 text-white hover:bg-white/10 rounded-lg transition-all duration-200 group">
                                <div class="flex items-center space-x-3">
                                    <i class="<?= $menu['icon'] ?? 'bi bi-folder' ?> text-lg"></i>
                                    <span x-show="sidebarExpanded" 
                                          x-transition:enter="transition ease-out duration-300 delay-150"
                                          x-transition:enter-start="opacity-0" 
                                          x-transition:enter-end="opacity-100"
                                          x-transition:leave="transition ease-in duration-150"
                                          x-transition:leave-start="opacity-100" 
                                          x-transition:leave-end="opacity-0"
                                          class="font-medium"><?= $this->e($menu['title']) ?></span>
                                </div>
                                <i x-show="sidebarExpanded" 
                                   x-transition:enter="transition ease-out duration-300 delay-150"
                                   x-transition:enter-start="opacity-0" 
                                   x-transition:enter-end="opacity-100"
                                   x-transition:leave="transition ease-in duration-150"
                                   x-transition:leave-start="opacity-100" 
                                   x-transition:leave-end="opacity-0"
                                   :class="expandedMenus.includes('<?= $menu['menu_id'] ?>') ? 'rotate-180' : ''"
                                   class="bi bi-chevron-down transition-transform duration-200"></i>
                            </button>
                            
                            <!-- Submenús -->
                            <div x-show="expandedMenus.includes('<?= $menu['menu_id'] ?>') && sidebarExpanded"
                                 x-transition:enter="transition ease-out duration-300"
                                 x-transition:enter-start="opacity-0 transform -translate-y-2"
                                 x-transition:enter-end="opacity-100 transform translate-y-0"
                                 x-transition:leave="transition ease-in duration-200"
                                 x-transition:leave-start="opacity-100 transform translate-y-0"
                                 x-transition:leave-end="opacity-0 transform -translate-y-2"
                                 class="ml-6 mt-2 space-y-1">
                                <?php foreach ($menu['submenus'] as $submenu): ?>
                                    <a href="<?= $submenu['url'] ?>" 
                                       class="block px-3 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 text-sm">
                                        <div class="flex items-center space-x-2">
                                            <i class="<?= $submenu['icon'] ?? 'bi bi-file' ?> text-sm"></i>
                                            <span><?= $this->e($submenu['title']) ?></span>
                                            <?php if (!empty($submenu['badge'])): ?>
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-<?= $submenu['badge_color'] ?? 'primary' ?>-100 text-<?= $submenu['badge_color'] ?? 'primary' ?>-800">
                                                    <?= $this->e($submenu['badge']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Menu simple -->
                        <a href="<?= $menu['url'] ?>" 
                           class="flex items-center space-x-3 px-3 py-2 text-white hover:bg-white/10 rounded-lg transition-all duration-200 group">
                            <i class="<?= $menu['icon'] ?? 'bi bi-file' ?> text-lg"></i>
                            <span x-show="sidebarExpanded" 
                                  x-transition:enter="transition ease-out duration-300 delay-150"
                                  x-transition:enter-start="opacity-0" 
                                  x-transition:enter-end="opacity-100"
                                  x-transition:leave="transition ease-in duration-150"
                                  x-transition:leave-start="opacity-100" 
                                  x-transition:leave-end="opacity-0"
                                  class="font-medium"><?= $this->e($menu['title']) ?></span>
                            <?php if (!empty($menu['badge'])): ?>
                                <span x-show="sidebarExpanded" 
                                      x-transition:enter="transition ease-out duration-300 delay-150"
                                      x-transition:enter-start="opacity-0" 
                                      x-transition:enter-end="opacity-100"
                                      x-transition:leave="transition ease-in duration-150"
                                      x-transition:leave-start="opacity-100" 
                                      x-transition:leave-end="opacity-0"
                                      class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-<?= $menu['badge_color'] ?? 'primary' ?>-100 text-<?= $menu['badge_color'] ?? 'primary' ?>-800">
                                    <?= $this->e($menu['badge']) ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <!-- Footer del Sidebar -->
    <div class="flex-shrink-0 p-4 border-t <?= $themeConfig['border_color'] ?>">
        <div class="flex items-center justify-center">
            <button @click="sidebarExpanded = !sidebarExpanded"
                    class="p-2 text-white hover:bg-white/10 rounded-lg transition-all duration-200"
                    data-aos="fade-up" 
                    data-aos-delay="500">
                <i x-show="!sidebarExpanded" class="bi bi-chevron-right text-lg"></i>
                <i x-show="sidebarExpanded" class="bi bi-chevron-left text-lg"></i>
            </button>
        </div>
    </div>
</aside>

<!-- JavaScript para funcionalidades del sidebar dinámico -->
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('dashboardApp', () => ({
        sidebarExpanded: localStorage.getItem('sidebarExpanded') === 'true' || false,
        expandedMenus: JSON.parse(localStorage.getItem('expandedMenus') || '[]'),
        
        init() {
            // Guardar estado del sidebar
            this.$watch('sidebarExpanded', (value) => {
                localStorage.setItem('sidebarExpanded', value);
            });
            
            // Guardar estado de menús expandidos
            this.$watch('expandedMenus', (value) => {
                localStorage.setItem('expandedMenus', JSON.stringify(value));
            });
        },
        
        toggleMenu(menuId) {
            if (this.expandedMenus.includes(menuId)) {
                this.expandedMenus = this.expandedMenus.filter(id => id !== menuId);
            } else {
                this.expandedMenus.push(menuId);
            }
        }
    }));
});
</script>

<!-- CSS dinámico del tema -->
<style>
<?= applySidebarTheme($currentTheme) ?>

.custom-scrollbar {
    scrollbar-width: thin;
    scrollbar-color: rgba(255, 255, 255, 0.3) transparent;
}

.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}

.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.3);
    border-radius: 3px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.5);
}

/* Aplicar colores del tema a elementos específicos */
.sidebar-theme-<?= $currentTheme ?> .sidebar-text {
    <?= $themeConfig['text_color'] ?>;
}

.sidebar-theme-<?= $currentTheme ?> .sidebar-hover {
    <?= $themeConfig['hover_bg'] ?>;
}

.sidebar-theme-<?= $currentTheme ?> .sidebar-border {
    border-color: <?= str_replace('border-', '', $themeConfig['border_color']) ?>;
}
</style>
