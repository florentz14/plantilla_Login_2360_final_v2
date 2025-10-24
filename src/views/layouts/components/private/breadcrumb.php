<?php
/**
 * Page Header Component
 * Encabezado de página con breadcrumbs y acciones
 * Este componente ahora utiliza subcomponentes separados para mejor organización
 */
?>
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
    
    <!-- Left Section: Title & Breadcrumbs -->
    <div class="min-w-0 flex-1">
        
        <!-- Breadcrumb Navigation Component -->
        <?php include __DIR__ . '/breadcrumb-nav.php'; ?>
        
        <!-- Page Title Component -->
        <?php include __DIR__ . '/page-title.php'; ?>
        
        <!-- Page Stats Component -->
        <?php include __DIR__ . '/page-stats.php'; ?>
        
    </div>
    
    <!-- Right Section: Actions -->
    <?php include __DIR__ . '/page-actions.php'; ?>
    
</div>