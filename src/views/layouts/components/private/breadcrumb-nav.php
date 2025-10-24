<?php
/**
 * Breadcrumb Navigation Component
 * Componente de navegación breadcrumb
 */
?>
<?php if (isset($breadcrumbs) && !empty($breadcrumbs)): ?>
<nav class="flex mb-2" aria-label="Breadcrumb">
    <ol class="flex items-center space-x-2 text-sm">
        <?php foreach ($breadcrumbs as $index => $breadcrumb): ?>
            <?php if ($index > 0): ?>
                <li class="flex items-center">
                    <i class="bi bi-chevron-right text-gray-400 text-xs"></i>
                </li>
            <?php endif; ?>
            <li class="flex items-center">
                <?php if (isset($breadcrumb['url']) && !$breadcrumb['active']): ?>
                    <a href="<?= $this->e($breadcrumb['url']) ?>" 
                       class="text-gray-500 hover:text-gray-700 transition-colors duration-200">
                        <?= $this->e($breadcrumb['title']) ?>
                    </a>
                <?php else: ?>
                    <span class="text-gray-900 font-medium"><?= $this->e($breadcrumb['title']) ?></span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</nav>
<?php endif; ?>
