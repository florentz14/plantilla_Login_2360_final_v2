<?php $this->layout('layouts/guest', ['title' => 'Cerrando Sesión - NovaSolutions']) ?>

<?php $this->start('main_content') ?>
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <!-- Logo y Header -->
        <div class="text-center">
            <div class="mx-auto h-16 w-16 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-full flex items-center justify-center mb-6">
                <i class="bi bi-box-arrow-right text-white text-2xl"></i>
            </div>
            <h2 class="text-3xl font-bold text-gray-900 mb-2">
                Cerrando Sesión
            </h2>
            <p class="text-gray-600">
                Tu sesión se está cerrando de forma segura...
            </p>
        </div>

        <!-- Spinner de carga -->
        <div class="text-center">
            <div class="inline-flex items-center justify-center">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
            </div>
            <p class="mt-4 text-gray-600">
                Por favor espera un momento
            </p>
        </div>

        <!-- Información adicional -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-start space-x-3">
                <div class="flex-shrink-0">
                    <i class="bi bi-shield-check text-green-500 text-xl"></i>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-900">
                        Sesión Cerrada de Forma Segura
                    </h3>
                    <p class="mt-1 text-sm text-gray-600">
                        Tu sesión ha sido cerrada correctamente. Todos los datos temporales han sido eliminados de forma segura.
                    </p>
                </div>
            </div>
        </div>

        <!-- Botones de acción -->
        <div class="space-y-3">
            <a href="<?= route('login') ?>" 
               class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                <i class="bi bi-box-arrow-in-right mr-2"></i>
                Iniciar Nueva Sesión
            </a>
            
            <a href="<?= route('home') ?>" 
               class="w-full flex justify-center py-3 px-4 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                <i class="bi bi-house mr-2"></i>
                Volver al Inicio
            </a>
        </div>

        <!-- Información de seguridad -->
        <div class="text-center">
            <p class="text-xs text-gray-500">
                <i class="bi bi-info-circle mr-1"></i>
                Por seguridad, se recomienda cerrar todas las pestañas del navegador
            </p>
        </div>
    </div>
</div>
<?php $this->stop() ?>

<?php $this->start('scripts') ?>
<!-- Script para redirección automática -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mostrar mensaje de confirmación
    setTimeout(function() {
        // Redirigir automáticamente al login después de 2 segundos
        window.location.href = '<?= route('login') ?>';
    }, 2000);
    
    // También permitir redirección manual inmediata
    const loginButton = document.querySelector('a[href="<?= route('login') ?>"]');
    if (loginButton) {
        loginButton.addEventListener('click', function(e) {
            e.preventDefault();
            window.location.href = '<?= route('login') ?>';
        });
    }
});
</script>
<?php $this->stop() ?>

<?php $this->start('styles') ?>
<style>
    /* Animaciones personalizadas para el logout */
    .animate-pulse-slow {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .fade-in-up {
        animation: fadeInUp 0.6s ease-out;
    }
</style>
<?php $this->stop() ?>
