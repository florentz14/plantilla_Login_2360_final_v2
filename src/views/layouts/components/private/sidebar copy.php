<?php
/**
 * Main Sidebar Container (AdminLTE Style)
 * Navegación lateral del dashboard administrativo
 */
?>
<aside class="main-sidebar fixed inset-y-0 left-0 z-30 w-80 transform sidebar-transition lg:translate-x-0 lg:static lg:z-auto bg-white shadow-xl border-r border-gray-200"
       :class="{ 'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen }"
       x-data="sidebarData()">
    
    <!-- Brand Logo (Header que coincide con navbar) -->
    <a href="/" class="brand-link bg-blue-600 flex items-center px-4 py-4 text-white hover:bg-blue-700 transition-colors duration-200 h-16">
        <div class="brand-image flex h-8 w-8 items-center justify-center rounded-lg bg-white bg-opacity-20">
            <i class="bi bi-speedometer2 text-white text-lg"></i>
        </div>
        <span class="brand-text ml-3 text-lg font-light">TailAdmin</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar bg-white">
        
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel flex items-center mt-3 pb-3 mb-3 border-b border-gray-200 px-3">
            <div class="image">
                <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['name'] ?? 'Usuario') ?>&background=3b82f6&color=fff" 
                     class="h-8 w-8 rounded-full object-cover shadow-md" alt="User Image">
            </div>
            <div class="info ml-3">
                <a href="#" class="block text-sm font-medium text-gray-900"><?= $this->e($user['name'] ?? 'Usuario') ?></a>
                <span class="text-xs text-gray-500"><?= $this->e($user['role'] ?? 'Administrator') ?></span>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 space-y-1 px-3 py-4 overflow-y-auto">
            
            <!-- Dashboard -->
            <div class="space-y-1" data-aos="fade-right" data-aos-delay="150">
                <button @click="toggleSubmenu('dashboard')" 
                        class="group flex w-full items-center justify-between rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors duration-200"
                        :class="{ 'bg-blue-50 text-blue-700': activeMenu === 'dashboard' }">
                    <div class="flex items-center">
                        <i class="bi bi-house-door mr-3 text-lg"></i>
                        Dashboard
                    </div>
                    <i class="bi bi-chevron-down transition-transform duration-200"
                       :class="{ 'rotate-180': openSubmenu === 'dashboard' }"></i>
                </button>
                
                <div x-show="openSubmenu === 'dashboard'" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="ml-6 space-y-1">
                    <a href="#" class="group flex items-center rounded-md px-3 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                        <i class="bi bi-circle mr-2 text-xs"></i>
                        Analytics
                    </a>
                    <a href="#" class="group flex items-center rounded-md px-3 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                        <i class="bi bi-circle mr-2 text-xs"></i>
                        Overview
                    </a>
                </div>
            </div>

            <!-- eCommerce -->
            <div class="space-y-1" data-aos="fade-right" data-aos-delay="200">
                <button @click="toggleSubmenu('ecommerce')" 
                        class="group flex w-full items-center justify-between rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors duration-200"
                        :class="{ 'bg-blue-50 text-blue-700': activeMenu === 'ecommerce' }">
                    <div class="flex items-center">
                        <i class="bi bi-cart3 mr-3 text-lg"></i>
                        eCommerce
                        <span class="ml-2 inline-flex items-center rounded-full bg-blue-100 px-2 py-0.5 text-xs font-medium text-blue-800">NEW</span>
                    </div>
                    <i class="bi bi-chevron-down transition-transform duration-200"
                       :class="{ 'rotate-180': openSubmenu === 'ecommerce' }"></i>
                </button>
                
                <div x-show="openSubmenu === 'ecommerce'" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="ml-6 space-y-1">
                    <a href="#" class="group flex items-center rounded-md px-3 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                        <i class="bi bi-circle mr-2 text-xs"></i>
                        Products
                    </a>
                    <a href="#" class="group flex items-center rounded-md px-3 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                        <i class="bi bi-circle mr-2 text-xs"></i>
                        Orders
                    </a>
                    <a href="#" class="group flex items-center rounded-md px-3 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                        <i class="bi bi-circle mr-2 text-xs"></i>
                        Customers
                    </a>
                </div>
            </div>

            <!-- Analytics -->
            <a href="#" class="group flex items-center rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors duration-200" 
               data-aos="fade-right" data-aos-delay="250">
                <i class="bi bi-graph-up mr-3 text-lg"></i>
                Analytics
            </a>

            <!-- Marketing -->
            <a href="#" class="group flex items-center rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors duration-200" 
               data-aos="fade-right" data-aos-delay="300">
                <i class="bi bi-megaphone mr-3 text-lg"></i>
                Marketing
            </a>

            <!-- CRM -->
            <a href="#" class="group flex items-center rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors duration-200" 
               data-aos="fade-right" data-aos-delay="350">
                <i class="bi bi-people mr-3 text-lg"></i>
                CRM
            </a>

            <!-- Stocks -->
            <a href="#" class="group flex items-center rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors duration-200" 
               data-aos="fade-right" data-aos-delay="400">
                <i class="bi bi-box-seam mr-3 text-lg"></i>
                Stocks
            </a>

            <!-- SaaS -->
            <div class="flex items-center space-x-2" data-aos="fade-right" data-aos-delay="450">
                <a href="#" class="group flex items-center rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors duration-200">
                    <i class="bi bi-cloud mr-3 text-lg"></i>
                    SaaS
                </a>
                <span class="inline-flex items-center rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800">NEW</span>
            </div>

            <!-- Logistics -->
            <div class="flex items-center space-x-2" data-aos="fade-right" data-aos-delay="500">
                <a href="#" class="group flex items-center rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors duration-200">
                    <i class="bi bi-truck mr-3 text-lg"></i>
                    Logistics
                </a>
                <span class="inline-flex items-center rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800">NEW</span>
            </div>

            <!-- Divider -->
            <div class="border-t border-gray-200 my-4" data-aos="fade-right" data-aos-delay="550"></div>

            <!-- AI Assistant -->
            <div class="flex items-center space-x-2" data-aos="fade-right" data-aos-delay="600">
                <a href="#" class="group flex items-center rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors duration-200">
                    <i class="bi bi-robot mr-3 text-lg"></i>
                    AI Assistant
                </a>
                <span class="inline-flex items-center rounded-full bg-purple-100 px-2 py-0.5 text-xs font-medium text-purple-800">NEW</span>
            </div>

            <!-- Calendar -->
            <a href="#" class="group flex items-center rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors duration-200" 
               data-aos="fade-right" data-aos-delay="650">
                <i class="bi bi-calendar3 mr-3 text-lg"></i>
                Calendar
            </a>

            <!-- User Profile -->
            <a href="#" class="group flex items-center rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors duration-200" 
               data-aos="fade-right" data-aos-delay="700">
                <i class="bi bi-person-circle mr-3 text-lg"></i>
                User Profile
            </a>

            <!-- More Options -->
            <div class="space-y-1" data-aos="fade-right" data-aos-delay="750">
                <button @click="toggleSubmenu('more')" 
                        class="group flex w-full items-center justify-between rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors duration-200">
                    <div class="flex items-center">
                        <i class="bi bi-three-dots mr-3 text-lg"></i>
                        More
                    </div>
                    <i class="bi bi-chevron-down transition-transform duration-200"
                       :class="{ 'rotate-180': openSubmenu === 'more' }"></i>
                </button>
                
                <div x-show="openSubmenu === 'more'" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="ml-6 space-y-1">
                    <a href="#" class="group flex items-center rounded-md px-3 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                        <i class="bi bi-gear mr-2 text-xs"></i>
                        Settings
                    </a>
                    <a href="#" class="group flex items-center rounded-md px-3 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                        <i class="bi bi-question-circle mr-2 text-xs"></i>
                        Help
                    </a>
                </div>
            </div>

        </nav>

    </div>
</aside>

<script>
function sidebarData() {
    return {
        activeMenu: '',
        openSubmenu: '',
        
        toggleSubmenu(menu) {
            this.openSubmenu = this.openSubmenu === menu ? '' : menu;
        },
        
        setActiveMenu(menu) {
            this.activeMenu = menu;
        }
    }
}
</script>