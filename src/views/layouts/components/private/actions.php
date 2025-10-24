<?php
/**
 * Page Header Component
 * Encabezado de página con breadcrumbs y acciones
 */
?>
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
    
    <!-- Left Section: Title & Breadcrumbs -->
    <div class="min-w-0 flex-1">   
        <!-- Page Title -->
        <div class="flex items-center space-x-3">
            <?php if (isset($icon)): ?>
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-600">
                    <i class="<?= $this->e($icon) ?> text-white"></i>
                </div>
            <?php endif; ?>
            
            <div>
                <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl sm:tracking-tight">
                    <?= $this->e($title ?? 'Dashboard') ?>
                </h1>
                <?php if (isset($description)): ?>
                    <p class="mt-1 text-sm text-gray-500"><?= $this->e($description) ?></p>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Stats or Metrics (if provided) -->
        <?php if (isset($stats) && !empty($stats)): ?>
        <div class="mt-4 flex items-center space-x-6">
            <?php foreach ($stats as $stat): ?>
                <div class="flex items-center space-x-2">
                    <?php if (isset($stat['icon'])): ?>
                        <i class="<?= $this->e($stat['icon']) ?> text-gray-400"></i>
                    <?php endif; ?>
                    <span class="text-sm font-medium text-gray-900"><?= $this->e($stat['value']) ?></span>
                    <span class="text-sm text-gray-500"><?= $this->e($stat['label']) ?></span>
                    <?php if (isset($stat['change'])): ?>
                        <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium <?= $stat['change'] > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                            <i class="bi bi-arrow-<?= $stat['change'] > 0 ? 'up' : 'down' ?> mr-1"></i>
                            <?= abs($stat['change']) ?>%
                        </span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
    </div>
    
    <!-- Right Section: Actions -->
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
    
</div>