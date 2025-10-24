<?php $this->layout('layouts/main', [
    'title' => 'Detalles del Certificado',
    'headerTitle' => 'Detalles del Certificado',
    'headerDescription' => 'Información detallada del certificado digital'
]); ?>

<?php $this->start('main_content'); ?>

<!-- Header con Breadcrumb -->
<div class="mb-8 relative overflow-hidden">
    <div class="bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-700 rounded-2xl shadow-2xl p-8">
        <!-- Patrón decorativo de fondo -->
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="certificate-show-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                        <circle cx="20" cy="20" r="2" fill="white"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#certificate-show-pattern)"/>
            </svg>
        </div>
        
        <!-- Contenido del header -->
        <div class="relative z-10">
            <!-- Primera fila: Título y botón -->
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6 mb-6">
                <!-- Información principal -->
                <div class="flex items-start space-x-4 flex-1">
                    <!-- Icono decorativo -->
                    <div class="hidden md:block p-4 bg-white/10 backdrop-blur-sm rounded-2xl">
                        <i class="bi bi-eye text-4xl text-white"></i>
                    </div>
                    
                    <!-- Título y descripción -->
                    <div class="flex-1">
                        <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight mb-2">
                            Detalles del Certificado
                        </h1>
                        <p class="text-indigo-100 text-base md:text-lg">
                            Información detallada del certificado digital
                        </p>
                    </div>
                </div>
                
                <!-- Botón de volver -->
                <div class="flex flex-row gap-3 md:self-start">
                    <a href="<?= url('/users/certificates') ?>" 
                       class="inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-gray-50 text-indigo-600 rounded-xl font-semibold transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105 transform">
                        <i class="bi bi-arrow-left mr-2 text-lg"></i>
                        Volver a Certificados
                    </a>
                </div>
            </div>
            
            <!-- Segunda fila: Breadcrumb Manual -->
            <div class="flex items-center text-sm text-indigo-200">
                <?= breadcrumb_manual([
                    ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                    ['text' => 'Usuarios', 'url' => '/users'],
                    ['text' => 'Certificados', 'url' => '/users/certificates'],
                    ['text' => 'Detalles', 'url' => null]
                ]) ?>
            </div>
        </div>
    </div>
</div>

<!-- Header del Certificado -->
<div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 mb-8 shadow-xl" data-aos="fade-down" data-aos-duration="800">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
        <div class="flex items-start">
            <div class="flex-shrink-0 w-16 h-16 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="bi bi-shield-check text-green-600 text-2xl"></i>
            </div>
            <div class="ml-4">
                <h1 class="text-2xl font-bold text-white">Certificado SSL Principal</h1>
                <p class="text-white/70 mb-2">sistema.ejemplo.com</p>
                <div class="flex items-center space-x-4">
                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">SSL</span>
                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">Activo</span>
                    <span class="text-white/60 text-sm">Let's Encrypt</span>
                </div>
            </div>
        </div>
        <div class="mt-4 lg:mt-0 flex space-x-2">
            <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 flex items-center">
                <i class="bi bi-check-circle mr-2"></i>
                Validar
            </button>
            <a href="<?= url('/users/certificates/1/edit') ?>" 
               class="px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg transition-colors duration-200 flex items-center">
                <i class="bi bi-pencil mr-2"></i>
                Editar
            </a>
            <button class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors duration-200 flex items-center">
                <i class="bi bi-x-circle mr-2"></i>
                Revocar
            </button>
        </div>
    </div>
</div>

<!-- Estadísticas del Certificado -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
    <?php
    stats_card('Días Restantes', '15', 'bi-calendar-event', '-5', 'negative', 'yellow', 'Expira pronto');
    stats_card('Estado', 'Válido', 'bi-check-circle-fill', null, 'positive', 'green', 'Certificado activo');
    stats_card('Algoritmo', 'SHA-256', 'bi-shield-fill', null, 'neutral', 'blue', 'Firma segura');
    stats_card('Tamaño', '2.1 KB', 'bi-file-earmark', null, 'neutral', 'purple', 'Tamaño del archivo');
    ?>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Información Técnica -->
    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
        <h3 class="text-lg font-semibold text-white mb-6 flex items-center">
            <i class="bi bi-gear-fill text-blue-400 mr-2"></i>
            Información Técnica
        </h3>

        <div class="space-y-4">
            <!-- Emisor -->
            <div class="flex justify-between items-center p-3 bg-white/5 rounded-lg">
                <div class="flex items-center">
                    <i class="bi bi-building text-blue-400 mr-3"></i>
                    <div>
                        <div class="text-sm font-medium text-white">Emisor</div>
                        <div class="text-xs text-white/70">Let's Encrypt Authority X3</div>
                    </div>
                </div>
                <span class="text-white/60 text-sm">CA</span>
            </div>

            <!-- Algoritmo -->
            <div class="flex justify-between items-center p-3 bg-white/5 rounded-lg">
                <div class="flex items-center">
                    <i class="bi bi-shield-fill text-green-400 mr-3"></i>
                    <div>
                        <div class="text-sm font-medium text-white">Algoritmo de Firma</div>
                        <div class="text-xs text-white/70">SHA256withRSA</div>
                    </div>
                </div>
                <span class="text-white/60 text-sm">SHA-256</span>
            </div>

            <!-- Tamaño de Clave -->
            <div class="flex justify-between items-center p-3 bg-white/5 rounded-lg">
                <div class="flex items-center">
                    <i class="bi bi-key-fill text-purple-400 mr-3"></i>
                    <div>
                        <div class="text-sm font-medium text-white">Tamaño de Clave</div>
                        <div class="text-xs text-white/70">RSA 2048 bits</div>
                    </div>
                </div>
                <span class="text-white/60 text-sm">2048</span>
            </div>

            <!-- Versión -->
            <div class="flex justify-between items-center p-3 bg-white/5 rounded-lg">
                <div class="flex items-center">
                    <i class="bi bi-1-circle-fill text-orange-400 mr-3"></i>
                    <div>
                        <div class="text-sm font-medium text-white">Versión</div>
                        <div class="text-xs text-white/70">X.509 v3</div>
                    </div>
                </div>
                <span class="text-white/60 text-sm">v3</span>
            </div>
        </div>
    </div>

    <!-- Fechas y Validez -->
    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
        <h3 class="text-lg font-semibold text-white mb-6 flex items-center">
            <i class="bi bi-calendar-check text-green-400 mr-2"></i>
            Fechas y Validez
        </h3>

        <div class="space-y-4">
            <!-- Fecha de Emisión -->
            <div class="flex justify-between items-center p-3 bg-white/5 rounded-lg">
                <div class="flex items-center">
                    <i class="bi bi-calendar-plus text-green-400 mr-3"></i>
                    <div>
                        <div class="text-sm font-medium text-white">Fecha de Emisión</div>
                        <div class="text-xs text-white/70">15 de enero, 2024</div>
                    </div>
                </div>
                <span class="text-white/60 text-sm">15 Ene</span>
            </div>

            <!-- Fecha de Expiración -->
            <div class="flex justify-between items-center p-3 bg-white/5 rounded-lg">
                <div class="flex items-center">
                    <i class="bi bi-calendar-x text-red-400 mr-3"></i>
                    <div>
                        <div class="text-sm font-medium text-white">Fecha de Expiración</div>
                        <div class="text-xs text-white/70">15 de febrero, 2024</div>
                    </div>
                </div>
                <span class="text-red-400 text-sm font-medium">15 Feb</span>
            </div>

            <!-- Días Restantes -->
            <div class="flex justify-between items-center p-3 bg-yellow-500/10 rounded-lg border border-yellow-500/20">
                <div class="flex items-center">
                    <i class="bi bi-exclamation-triangle text-yellow-400 mr-3"></i>
                    <div>
                        <div class="text-sm font-medium text-white">Días Restantes</div>
                        <div class="text-xs text-white/70">El certificado expira pronto</div>
                    </div>
                </div>
                <span class="text-yellow-400 text-sm font-bold">15 días</span>
            </div>

            <!-- Estado de Validación -->
            <div class="flex justify-between items-center p-3 bg-green-500/10 rounded-lg border border-green-500/20">
                <div class="flex items-center">
                    <i class="bi bi-check-circle text-green-400 mr-3"></i>
                    <div>
                        <div class="text-sm font-medium text-white">Estado de Validación</div>
                        <div class="text-xs text-white/70">Certificado válido y confiable</div>
                    </div>
                </div>
                <span class="text-green-400 text-sm font-bold">Válido</span>
            </div>
        </div>
    </div>
</div>

<!-- Dominios Cubiertos -->
<div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl mt-8" data-aos="fade-up" data-aos-duration="800" data-aos-delay="400">
    <h3 class="text-lg font-semibold text-white mb-6 flex items-center">
        <i class="bi bi-globe text-blue-400 mr-2"></i>
        Dominios Cubiertos
    </h3>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <!-- Dominio Principal -->
        <div class="flex items-center justify-between p-4 bg-white/5 rounded-lg">
            <div class="flex items-center">
                <i class="bi bi-globe text-blue-400 mr-3"></i>
                <div>
                    <div class="text-sm font-medium text-white">sistema.ejemplo.com</div>
                    <div class="text-xs text-white/70">Dominio principal</div>
                </div>
            </div>
            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Activo</span>
        </div>

        <!-- Subdominio -->
        <div class="flex items-center justify-between p-4 bg-white/5 rounded-lg">
            <div class="flex items-center">
                <i class="bi bi-globe text-green-400 mr-3"></i>
                <div>
                    <div class="text-sm font-medium text-white">www.sistema.ejemplo.com</div>
                    <div class="text-xs text-white/70">Subdominio</div>
                </div>
            </div>
            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Activo</span>
        </div>

        <!-- API -->
        <div class="flex items-center justify-between p-4 bg-white/5 rounded-lg">
            <div class="flex items-center">
                <i class="bi bi-globe text-purple-400 mr-3"></i>
                <div>
                    <div class="text-sm font-medium text-white">api.sistema.ejemplo.com</div>
                    <div class="text-xs text-white/70">API</div>
                </div>
            </div>
            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Activo</span>
        </div>
    </div>
</div>

<!-- Historial de Validación -->
<div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl mt-8" data-aos="fade-up" data-aos-duration="800" data-aos-delay="500">
    <h3 class="text-lg font-semibold text-white mb-6 flex items-center">
        <i class="bi bi-clock-history text-purple-400 mr-2"></i>
        Historial de Validación
    </h3>

    <div class="space-y-4">
        <!-- Validación 1 -->
        <div class="flex items-start space-x-3 p-4 bg-white/5 rounded-lg">
            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                <i class="bi bi-check-circle text-green-600 text-sm"></i>
            </div>
            <div class="flex-1">
                <div class="text-sm text-white">Certificado validado exitosamente</div>
                <div class="text-xs text-white/70">Hace 2 horas - Validación automática</div>
            </div>
        </div>

        <!-- Validación 2 -->
        <div class="flex items-start space-x-3 p-4 bg-white/5 rounded-lg">
            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                <i class="bi bi-arrow-clockwise text-blue-600 text-sm"></i>
            </div>
            <div class="flex-1">
                <div class="text-sm text-white">Certificado renovado automáticamente</div>
                <div class="text-xs text-white/70">Hace 1 día - Renovación automática</div>
            </div>
        </div>

        <!-- Validación 3 -->
        <div class="flex items-start space-x-3 p-4 bg-white/5 rounded-lg">
            <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                <i class="bi bi-exclamation-triangle text-yellow-600 text-sm"></i>
            </div>
            <div class="flex-1">
                <div class="text-sm text-white">Advertencia: Certificado próximo a expirar</div>
                <div class="text-xs text-white/70">Hace 3 días - Notificación de expiración</div>
            </div>
        </div>
    </div>
</div>

<?php $this->stop(); ?>
