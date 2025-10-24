<footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 mt-auto">
    <div class="container mx-auto px-4 py-4">
        <div class="flex flex-col md:flex-row justify-between items-center text-gray-600 dark:text-gray-300">
            <p>&copy; <?= date('Y') ?> <?= e($app_name) ?>. Todos los derechos reservados.</p>
            <div class="flex space-x-4 mt-2 md:mt-0">
                <a href="/privacy" class="hover:text-gray-900 dark:hover:text-white transition-colors">Política de Privacidad</a>
                <a href="/terms" class="hover:text-gray-900 dark:hover:text-white transition-colors">Términos de Servicio</a>
                <a href="/contact" class="hover:text-gray-900 dark:hover:text-white transition-colors">Contacto</a>
            </div>
        </div>
    </div>
</footer>