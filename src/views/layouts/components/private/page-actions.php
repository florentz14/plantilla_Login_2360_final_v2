<?php
/**
 * Page Actions Component
 * Componente de acciones de página (filtros, exportar, botones personalizados)
 */
?>
<div class="flex items-center space-x-3">
    
    <!-- Filter Button (if provided) -->
    <?php if (isset($showFilter) && $showFilter): ?>
    <button type="button" 
            class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors duration-200">
        <i class="bi bi-funnel mr-2"></i>
        Filtros
    </button>
    <?php endif; ?>
    
    <!-- Export Button (if provided) -->
    <?php if (isset($showExport) && $showExport): ?>
    <div class="relative" x-data="{ exportOpen: false }">
        <button @click="exportOpen = !exportOpen" 
                type="button" 
                class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors duration-200">
            <i class="bi bi-download mr-2"></i>
            Exportar
            <i class="bi bi-chevron-down ml-2 text-xs"></i>
        </button>
        
        <!-- Export Dropdown -->
        <div x-show="exportOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             @click.away="exportOpen = false"
             class="absolute right-0 mt-2 w-48 origin-top-right rounded-lg bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
            <div class="py-1">
                <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    <i class="bi bi-file-earmark-excel mr-3 text-green-600"></i>
                    Excel (.xlsx)
                </a>
                <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    <i class="bi bi-file-earmark-text mr-3 text-gray-600"></i>
                    CSV (.csv)
                </a>
                <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    <i class="bi bi-file-earmark-pdf mr-3 text-red-600"></i>
                    PDF (.pdf)
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Custom Actions (if provided) -->
    <?php if (isset($actions) && !empty($actions)): ?>
        <?php foreach ($actions as $action): ?>
            <?php if ($action['primary'] ?? false): ?>
                <a href="<?= $this->e($action['url'] ?? '#') ?>" 
                   class="inline-flex items-center rounded-lg bg-blue-600 text-white hover:bg-blue-700 focus:ring-blue-500 px-4 py-2 text-sm font-medium shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 transition-colors duration-200">
                    <?php if (isset($action['icon'])): ?>
                        <i class="<?= $this->e($action['icon']) ?> mr-2"></i>
                    <?php endif; ?>
                    <?= $this->e($action['title']) ?>
                </a>
            <?php else: ?>
                <a href="<?= $this->e($action['url'] ?? '#') ?>" 
                   class="inline-flex items-center rounded-lg border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 focus:ring-blue-500 px-4 py-2 text-sm font-medium shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 transition-colors duration-200">
                    <?php if (isset($action['icon'])): ?>
                        <i class="<?= $this->e($action['icon']) ?> mr-2"></i>
                    <?php endif; ?>
                    <?= $this->e($action['title']) ?>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php else: ?>
        <!-- Default Primary Action -->
        <button type="button" 
                class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors duration-200">
            <i class="bi bi-plus-lg mr-2"></i>
            Nuevo
        </button>
    <?php endif; ?>
    
</div>
