<?php
/**
 * Dynamic Sidebar Component with Main Layout Styles
 * HTML directo generado desde config/sidebar.php con estilos del layout principal
 * Alpine.js solo para toggle, PHP para generar la estructura completa
 */

// Cargar la configuración del sidebar
$sidebarConfig = include __DIR__ . '/../../../../config/sidebar.php';
$sidebarMenu = $sidebarConfig['sidebar_menu'] ?? [];

// Usar el helper existente para verificar permisos
// Ya tienes hasPermission() y can() disponibles desde view_helpers.php
?>

<aside :class="sidebarExpanded ? 'w-64' : 'w-16'" 
       class="sidebar-gradient transition-all duration-300 ease-in-out fixed left-0 top-0 bottom-0 z-40 flex flex-col"
       data-aos="slide-right"
       x-data="dashboardApp()">
    
    <!-- Brand Logo - Fijo en la parte superior -->
    <div class="flex-shrink-0">
        <a href="/" class="brand-link bg-blue-600 flex items-center px-4 py-4 text-white hover:bg-blue-700 transition-colors duration-200 h-16">
            <div class="brand-image flex h-8 w-8 items-center justify-center rounded-lg bg-white bg-opacity-20">
                <i class="bi bi-speedometer2 text-white text-lg"></i>
            </div>
            <span class="brand-text ml-3 text-lg font-light">TailAdmin</span>
        </a>
    </div>

    <!-- User Panel - Fijo debajo del Brand Logo -->
    <div class="flex-shrink-0 p-4 border-b border-white/20" data-aos="fade-up" data-aos-delay="100">
        <div class="flex items-center space-x-3">
            <img src="<?= $this->e($user['avatar'] ?? 'https://ui-avatars.com/api/?name=' . urlencode(($user['nombre'] ?? '') . ' ' . ($user['apellido'] ?? '')) . '&background=3b82f6&color=fff') ?>"
                alt="User" class="w-10 h-10 rounded-full ring-2 ring-white/20">
            <div x-show="sidebarExpanded" 
                 x-transition:enter="transition ease-out duration-300 delay-150"
                 x-transition:enter-start="opacity-0" 
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100" 
                 x-transition:leave-end="opacity-0">
                <p class="text-white font-medium"><?= $this->e(($user['nombre'] ?? '') . ' ' . ($user['apellido'] ?? '') ?: 'Usuario') ?></p>
                <p class="text-white/70 text-sm"><?= $this->e($user['role'] ?? 'Usuario') ?></p>
            </div>
        </div>
    </div>

    <!-- Navigation Menu - Scrolleable -->
    <nav class="flex-1 p-4 custom-scrollbar overflow-y-auto">
        <ul class="space-y-2">
            
            <?php 
            $delay = 200;
            foreach ($sidebarMenu as $item): 
                // Verificar permisos usando el helper existente
                if (isset($item['permissions']) && !can($item['permissions'])) {
                    continue;
                }
                
                $itemId = $item['id'] ?? 'menu_' . uniqid();
                $title = $item['title'] ?? '';
                $icon = $item['icon'] ?? 'bi-circle';
                $url = $item['url'] ?? '#';
                $badge = $item['badge'] ?? null;
                $hasSubmenu = !empty($item['submenu']);
                $disabled = $item['disabled'] ?? false;
            ?>
            
            <li x-data="{ open: false }" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
                <?php if ($hasSubmenu): ?>
                    <!-- Elemento con submenú -->
                    <?php if ($disabled): ?>
                        <!-- Elemento deshabilitado -->
                        <div class="flex items-center px-3 py-2 rounded-lg text-white/40 cursor-not-allowed opacity-50">
                            <i class="<?= $icon ?> w-5 text-lg"></i>
                            <span x-show="sidebarExpanded"
                                x-transition:enter="transition ease-out duration-300 delay-150"
                                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                class="ml-3 flex-1"><?= $this->e($title) ?></span>
                            <?php if ($badge): ?>
                                <span x-show="sidebarExpanded"
                                    class="ml-auto bg-gray-500 text-xs px-2 py-1 rounded-full"><?= $this->e($badge) ?></span>
                            <?php endif; ?>
                            <span x-show="sidebarExpanded" class="ml-auto text-xs text-white/40">Próximamente</span>
                        </div>
                    <?php else: ?>
                        <!-- Elemento habilitado -->
                        <a @click="open = !open"
                            class="flex items-center px-3 py-2 rounded-lg text-white/80 hover:bg-white/10 hover:text-white transition-all duration-200 cursor-pointer">
                            <i class="<?= $icon ?> w-5 text-lg"></i>
                            <span x-show="sidebarExpanded"
                                x-transition:enter="transition ease-out duration-300 delay-150"
                                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                class="ml-3 flex-1"><?= $this->e($title) ?></span>
                            <?php if ($badge): ?>
                                <span x-show="sidebarExpanded"
                                    class="ml-auto bg-red-500 text-xs px-2 py-1 rounded-full"><?= $this->e($badge) ?></span>
                            <?php endif; ?>
                            <i x-show="sidebarExpanded" :class="open ? 'rotate-90' : ''"
                                class="bi bi-chevron-right ml-auto transform transition-transform duration-200"></i>
                        </a>
                    <?php endif; ?>
                    <ul x-show="open && sidebarExpanded" 
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 transform scale-95"
                        x-transition:enter-end="opacity-100 transform scale-100" 
                        class="mt-2 ml-6 space-y-1">
                        
                        <?php foreach ($item['submenu'] as $subItem): ?>
                            <?php 
                            // Verificar permisos del subelemento usando el helper existente
                            if (isset($subItem['permissions']) && !can($subItem['permissions'])) {
                                continue;
                            }
                            
                            $subTitle = $subItem['title'] ?? '';
                            $subIcon = $subItem['icon'] ?? 'bi-circle';
                            $subUrl = $subItem['url'] ?? '#';
                            $subBadge = $subItem['badge'] ?? null;
                            ?>
                            
                            <li>
                                <a href="<?= $this->e($subUrl) ?>" 
                                   class="block px-3 py-2 text-sm text-white/70 hover:text-white hover:bg-white/5 rounded-lg transition-colors duration-200">
                                    <i class="<?= $subIcon ?> mr-2"></i>
                                    <?= $this->e($subTitle) ?>
                                    <?php if ($subBadge): ?>
                                        <span class="ml-2 bg-blue-500 text-xs px-2 py-1 rounded-full"><?= $this->e($subBadge) ?></span>
                                    <?php endif; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                        
                    </ul>
                
                <?php else: ?>
                    <!-- Elemento simple -->
                    <?php if ($disabled): ?>
                        <!-- Elemento deshabilitado -->
                        <div class="flex items-center px-3 py-2 rounded-lg text-white/40 cursor-not-allowed opacity-50">
                            <i class="<?= $icon ?> w-5 text-lg"></i>
                            <span x-show="sidebarExpanded"
                                x-transition:enter="transition ease-out duration-300 delay-150"
                                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                class="ml-3 flex-1"><?= $this->e($title) ?></span>
                            <?php if ($badge): ?>
                                <span x-show="sidebarExpanded"
                                    class="ml-auto bg-gray-500 text-xs px-2 py-1 rounded-full"><?= $this->e($badge) ?></span>
                            <?php endif; ?>
                            <span x-show="sidebarExpanded" class="ml-auto text-xs text-white/40">Próximamente</span>
                        </div>
                    <?php else: ?>
                        <!-- Elemento habilitado -->
                        <a href="<?= $this->e($url) ?>"
                            class="flex items-center px-3 py-2 rounded-lg text-white/80 hover:bg-white/10 hover:text-white transition-all duration-200 group">
                            <i class="<?= $icon ?> w-5 text-lg"></i>
                            <span x-show="sidebarExpanded"
                                x-transition:enter="transition ease-out duration-300 delay-150"
                                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                class="ml-3 flex-1"><?= $this->e($title) ?></span>
                            <?php if ($badge): ?>
                                <span x-show="sidebarExpanded"
                                    class="ml-auto bg-red-500 text-xs px-2 py-1 rounded-full"><?= $this->e($badge) ?></span>
                            <?php endif; ?>
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            </li>
            
            <?php $delay += 50; ?>
            <?php endforeach; ?>
            
        </ul>
    </nav>
</aside>

<!-- El sidebar usa la función dashboardApp() del layout principal -->
