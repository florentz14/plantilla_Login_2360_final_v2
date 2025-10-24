<!-- Footer -->
<footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
    <div class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-8">
            <!-- Company Info -->
            <div class="col-span-1 md:col-span-2">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">NovaSolutions</h3>
                <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">
                    Soluciones tecnológicas innovadoras para tu empresa.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300 transition-colors duration-200" title="Twitter">
                        <i class="bi bi-twitter text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300 transition-colors duration-200" title="Facebook">
                        <i class="bi bi-facebook text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300 transition-colors duration-200" title="LinkedIn">
                        <i class="bi bi-linkedin text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300 transition-colors duration-200" title="Instagram">
                        <i class="bi bi-instagram text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300 transition-colors duration-200" title="GitHub">
                        <i class="bi bi-github text-xl"></i>
                    </a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div>
                <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Enlaces Rápidos</h4>
                <ul class="space-y-2">
                    <li>
                        <a href="<?= url('/') ?>" class="text-sm text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white flex items-center">
                            <i class="bi bi-house-door mr-2"></i>Inicio
                        </a>
                    </li>
                    <li>
                        <a href="<?= url('/about') ?>" class="text-sm text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white flex items-center">
                            <i class="bi bi-people mr-2"></i>Nosotros
                        </a>
                    </li>
                    <li>
                        <a href="<?= url('/services') ?>" class="text-sm text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white flex items-center">
                            <i class="bi bi-gear mr-2"></i>Servicios
                        </a>
                    </li>
                    <li>
                        <a href="<?= url('/contact') ?>" class="text-sm text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white flex items-center">
                            <i class="bi bi-envelope mr-2"></i>Contacto
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Support -->
            <div>
                <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Soporte</h4>
                <ul class="space-y-2">
                    <li>
                        <a href="<?= url('/help') ?>" class="text-sm text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white flex items-center">
                            <i class="bi bi-question-circle mr-2"></i>Ayuda
                        </a>
                    </li>
                    <li>
                        <a href="<?= url('/privacy') ?>" class="text-sm text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white flex items-center">
                            <i class="bi bi-shield-check mr-2"></i>Privacidad
                        </a>
                    </li>
                    <li>
                        <a href="<?= url('/terms') ?>" class="text-sm text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white flex items-center">
                            <i class="bi bi-file-text mr-2"></i>Términos
                        </a>
                    </li>
                    <li>
                        <a href="<?= url('/faq') ?>" class="text-sm text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white flex items-center">
                            <i class="bi bi-chat-quote mr-2"></i>FAQ
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Resources -->
            <div>
                <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Recursos</h4>
                <ul class="space-y-2">
                    <li>
                        <a href="<?= url('/doc') ?>" class="text-sm text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white flex items-center">
                            <i class="bi bi-book mr-2"></i>Documentación
                        </a>
                    </li>
                    <li>
                        <a href="<?= url('/about') ?>" class="text-sm text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white flex items-center">
                            <i class="bi bi-info-circle mr-2"></i>Acerca de
                        </a>
                    </li>
                    <li>
                        <a href="<?= url('/contact') ?>" class="text-sm text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white flex items-center">
                            <i class="bi bi-telephone mr-2"></i>Contacto
                        </a>
                    </li>
                    <li>
                        <a href="<?= url('/services') ?>" class="text-sm text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white flex items-center">
                            <i class="bi bi-tools mr-2"></i>Servicios
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="border-t border-gray-200 dark:border-gray-700 mt-8 pt-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <p class="text-sm text-gray-600 dark:text-gray-300">
                    © <?= date('Y') ?> NovaSolutions. Todos los derechos reservados.
                </p>
                <p class="text-sm text-gray-600 dark:text-gray-300 mt-2 md:mt-0">
                    Desarrollado con ❤️ usando PHP, Plates y Tailwind CSS
                </p>
            </div>
        </div>
    </div>
</footer>