<?php
/**
 * Centro de Ayuda - Vista Principal
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Centro de Ayuda'
]) ?>

<?php $this->start('main_content') ?>
<div class="space-y-8">
    <!-- Breadcrumb Manual -->
    <div class="flex items-center text-sm text-blue-200 mb-6">
        <?= breadcrumb_manual([
            ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
            ['text' => 'Ayuda', 'url' => null]
        ]) ?>
    </div>

    <!-- Sección de búsqueda -->
    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl">
        <div class="text-center">
            <h2 class="text-2xl font-bold text-white mb-4">¿En qué podemos ayudarte?</h2>
            <div class="max-w-2xl mx-auto">
                <div class="relative">
                    <input type="text" 
                           placeholder="Buscar en la ayuda..." 
                           class="w-full px-4 py-3 pl-12 bg-white/20 border border-white/30 rounded-lg text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <i class="bi bi-search absolute left-4 top-1/2 transform -translate-y-1/2 text-white/60"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Categorías de ayuda -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Documentación -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl hover:bg-white/15 transition-all duration-300">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-blue-500/20 rounded-lg flex items-center justify-center mr-4">
                    <i class="bi bi-book text-blue-400 text-xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white">Documentación</h3>
            </div>
            <p class="text-white/70 mb-4">Guías completas y documentación técnica del sistema</p>
            <a href="<?= $this->url('/help/docs') ?>" 
               class="inline-flex items-center text-blue-400 hover:text-blue-300 transition-colors duration-200">
                Ver documentación <i class="bi bi-arrow-right ml-2"></i>
            </a>
        </div>

        <!-- Soporte Técnico -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl hover:bg-white/15 transition-all duration-300">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-green-500/20 rounded-lg flex items-center justify-center mr-4">
                    <i class="bi bi-headset text-green-400 text-xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white">Soporte Técnico</h3>
            </div>
            <p class="text-white/70 mb-4">Contacta con nuestro equipo de soporte especializado</p>
            <a href="<?= $this->url('/help/support') ?>" 
               class="inline-flex items-center text-green-400 hover:text-green-300 transition-colors duration-200">
                Contactar soporte <i class="bi bi-arrow-right ml-2"></i>
            </a>
        </div>

        <!-- Preguntas Frecuentes -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl hover:bg-white/15 transition-all duration-300">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-purple-500/20 rounded-lg flex items-center justify-center mr-4">
                    <i class="bi bi-question-circle text-purple-400 text-xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white">Preguntas Frecuentes</h3>
            </div>
            <p class="text-white/70 mb-4">Respuestas a las preguntas más comunes</p>
            <a href="<?= $this->url('/help/faq') ?>" 
               class="inline-flex items-center text-purple-400 hover:text-purple-300 transition-colors duration-200">
                Ver FAQ <i class="bi bi-arrow-right ml-2"></i>
            </a>
        </div>

        <!-- Tutoriales -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl hover:bg-white/15 transition-all duration-300">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-orange-500/20 rounded-lg flex items-center justify-center mr-4">
                    <i class="bi bi-play-circle text-orange-400 text-xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white">Tutoriales</h3>
            </div>
            <p class="text-white/70 mb-4">Aprende paso a paso con nuestros tutoriales</p>
            <a href="<?= $this->url('/help/tutorials') ?>" 
               class="inline-flex items-center text-orange-400 hover:text-orange-300 transition-colors duration-200">
                Ver tutoriales <i class="bi bi-arrow-right ml-2"></i>
            </a>
        </div>

        <!-- Configuración -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl hover:bg-white/15 transition-all duration-300">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-indigo-500/20 rounded-lg flex items-center justify-center mr-4">
                    <i class="bi bi-gear text-indigo-400 text-xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white">Configuración</h3>
            </div>
            <p class="text-white/70 mb-4">Ajusta la configuración del sistema</p>
            <a href="<?= $this->url('/settings') ?>" 
               class="inline-flex items-center text-indigo-400 hover:text-indigo-300 transition-colors duration-200">
                Ir a configuración <i class="bi bi-arrow-right ml-2"></i>
            </a>
        </div>

        <!-- Privacidad -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl hover:bg-white/15 transition-all duration-300">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-red-500/20 rounded-lg flex items-center justify-center mr-4">
                    <i class="bi bi-shield-lock text-red-400 text-xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white">Privacidad</h3>
            </div>
            <p class="text-white/70 mb-4">Configura tu privacidad y seguridad</p>
            <a href="<?= $this->url('/profile/privacy') ?>" 
               class="inline-flex items-center text-red-400 hover:text-red-300 transition-colors duration-200">
                Configurar privacidad <i class="bi bi-arrow-right ml-2"></i>
            </a>
        </div>
    </div>

    <!-- Contacto de emergencia -->
    <div class="bg-gradient-to-r from-red-500/20 to-orange-500/20 backdrop-blur-sm rounded-2xl p-6 shadow-xl border border-red-500/30">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-xl font-semibold text-white mb-2">¿Necesitas ayuda urgente?</h3>
                <p class="text-white/70">Contacta con nuestro equipo de soporte inmediatamente</p>
            </div>
            <a href="<?= $this->url('/help/support') ?>" 
               class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors duration-200">
                <i class="bi bi-telephone mr-2"></i>
                Contacto Urgente
            </a>
        </div>
    </div>
</div>
<?php $this->stop() ?>
