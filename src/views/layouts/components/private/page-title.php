<?php
/**
 * Page Title Component
 * Componente de título de página con icono y descripción
 */
?>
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
