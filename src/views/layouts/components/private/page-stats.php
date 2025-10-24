<?php
/**
 * Page Stats Component
 * Componente de estadísticas de página
 */
?>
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
