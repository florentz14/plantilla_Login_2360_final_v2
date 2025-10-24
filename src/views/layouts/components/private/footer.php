<?php
/**
 * Footer Component - Clonado del footer del main.php
 * Pie de página fijo del dashboard con todas las funcionalidades
 */
?>

<!-- Fixed Footer -->
<footer class="fixed bottom-0 glass-effect px-4 sm:px-6 lg:px-8 py-4 z-40 transition-all duration-300 ease-in-out"
    :style="`left: ${sidebarExpanded ? '16rem' : '4rem'}; right: 0;`"
    data-aos="fade-up">
    <div class="flex items-center justify-between text-sm">
        <p class="text-white/60">
            Copyright © <?= date('Y') ?> <a href="<?= url('/') ?>"
                class="text-blue-400 hover:text-blue-300 transition-colors duration-200">TailAdmin.io</a>.
            All rights reserved.
        </p>
        <p class="text-white/60">
            <strong>Version</strong> 4.0.0
        </p>
    </div>
</footer>