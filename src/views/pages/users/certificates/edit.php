<?php $this->layout('layouts/main', [
    'title' => 'Editar Certificado de Usuario',
    'headerTitle' => 'Editar Certificado de Usuario',
    'headerDescription' => 'Modifica la configuración del certificado digital'
]); ?>

<?php $this->start('main_content'); ?>

<!-- Header con Breadcrumb -->
<div class="mb-8 relative overflow-hidden">
    <div class="bg-gradient-to-br from-yellow-600 via-orange-600 to-red-700 rounded-2xl shadow-2xl p-8">
        <!-- Patrón decorativo de fondo -->
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="certificate-edit-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                        <circle cx="20" cy="20" r="2" fill="white"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#certificate-edit-pattern)"/>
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
                        <i class="bi bi-pencil-square text-4xl text-white"></i>
                    </div>
                    
                    <!-- Título y descripción -->
                    <div class="flex-1">
                        <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight mb-2">
                            Editar Certificado de Usuario
                        </h1>
                        <p class="text-yellow-100 text-base md:text-lg">
                            Modifica la configuración del certificado digital
                        </p>
                    </div>
                </div>
                
                <!-- Botón de volver -->
                <div class="flex flex-row gap-3 md:self-start">
                    <a href="<?= url('/users/certificates') ?>" 
                       class="inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-gray-50 text-yellow-600 rounded-xl font-semibold transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105 transform">
                        <i class="bi bi-arrow-left mr-2 text-lg"></i>
                        Volver a Certificados
                    </a>
                </div>
            </div>
            
            <!-- Segunda fila: Breadcrumb Manual -->
            <div class="flex items-center text-sm text-yellow-200">
                <?= breadcrumb_manual([
                    ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                    ['text' => 'Usuarios', 'url' => '/users'],
                    ['text' => 'Certificados', 'url' => '/users/certificates'],
                    ['text' => 'Editar', 'url' => null]
                ]) ?>
            </div>
        </div>
    </div>
</div>

<!-- Mensaje Informativo -->
<div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 mb-8 shadow-xl" data-aos="fade-down" data-aos-duration="800">
    <div class="flex items-start">
        <div class="flex-shrink-0">
            <div class="w-10 h-10 bg-yellow-600 rounded-lg flex items-center justify-center text-white">
                <i class="bi bi-pencil-square text-lg"></i>
            </div>
        </div>
        <div class="ml-4">
            <h3 class="text-lg font-semibold text-white mb-2">Editar Certificado</h3>
            <p class="text-white/70 mb-4">Modifica la configuración del certificado. Ten cuidado con los cambios que pueden afectar la seguridad.</p>
            <div class="flex flex-wrap gap-2">
                <span class="px-3 py-1 bg-yellow-500/20 text-yellow-300 rounded-full text-sm">
                    <i class="bi bi-pencil-fill mr-1"></i>Edición
                </span>
                <span class="px-3 py-1 bg-green-500/20 text-green-300 rounded-full text-sm">
                    <i class="bi bi-shield-fill mr-1"></i>Seguridad
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Formulario de Edición -->
<div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
    <form method="POST" action="<?= url('/users/certificates/1') ?>" class="space-y-6">
        <input type="hidden" name="_method" value="PUT">
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Información Básica -->
            <div class="space-y-6">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i class="bi bi-info-circle text-green-400 mr-2"></i>
                    Información Básica
                </h3>

                <!-- Nombre del Certificado -->
                <div>
                    <label for="name" class="block text-sm font-medium text-white/80 mb-2">
                        Nombre del Certificado <span class="text-red-400">*</span>
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="Certificado SSL Principal"
                           required
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300"
                           placeholder="Ej: Certificado SSL Principal, Certificado Cliente Juan">
                </div>

                <!-- Usuario Asignado -->
                <div>
                    <label for="user_id" class="block text-sm font-medium text-white/80 mb-2">
                        Usuario Asignado <span class="text-red-400">*</span>
                    </label>
                    <div x-data="firenzeiSelect({
                        placeholder: 'Selecciona un usuario',
                        searchable: true,
                        clearable: false,
                        selectedValue: '1',
                        options: [
                            { value: '1', label: 'Juan Pérez', description: 'juan.perez@ejemplo.com' },
                            { value: '2', label: 'María García', description: 'maria.garcia@ejemplo.com' },
                            { value: '3', label: 'Carlos López', description: 'carlos.lopez@ejemplo.com' }
                        ]
                    })" class="relative">
                        <button type="button" @click="toggleDropdown" 
                                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-green-500 transition-all duration-300 text-left flex items-center justify-between">
                            <span x-text="selectedOption ? selectedOption.label : placeholder"></span>
                            <i class="bi bi-chevron-down transition-transform duration-200" :class="isOpen ? 'rotate-180' : ''"></i>
                        </button>
                        <input type="hidden" name="user_id" x-model="selectedOption?.value">
                    </div>
                </div>

                <!-- Tipo de Certificado -->
                <div>
                    <label for="type" class="block text-sm font-medium text-white/80 mb-2">
                        Tipo de Certificado <span class="text-red-400">*</span>
                    </label>
                    <div x-data="firenzeiSelect({
                        placeholder: 'Selecciona el tipo de certificado',
                        searchable: false,
                        clearable: false,
                        selectedValue: 'ssl',
                        options: [
                            { value: 'ssl', label: 'SSL', description: 'Certificado SSL para sitios web' },
                            { value: 'client', label: 'Cliente', description: 'Certificado de autenticación de cliente' },
                            { value: 'server', label: 'Servidor', description: 'Certificado de servidor' },
                            { value: 'code_signing', label: 'Firma de Código', description: 'Certificado para firmar código' }
                        ]
                    })" class="relative">
                        <button type="button" @click="toggleDropdown" 
                                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-green-500 transition-all duration-300 text-left flex items-center justify-between">
                            <span x-text="selectedOption ? selectedOption.label : placeholder"></span>
                            <i class="bi bi-chevron-down transition-transform duration-200" :class="isOpen ? 'rotate-180' : ''"></i>
                        </button>
                        <input type="hidden" name="type" x-model="selectedOption?.value">
                    </div>
                </div>
            </div>

            <!-- Configuración Técnica -->
            <div class="space-y-6">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i class="bi bi-gear-fill text-purple-400 mr-2"></i>
                    Configuración Técnica
                </h3>

                <!-- Autoridad Certificadora -->
                <div>
                    <label for="ca" class="block text-sm font-medium text-white/80 mb-2">
                        Autoridad Certificadora (CA)
                    </label>
                    <div x-data="firenzeiSelect({
                        placeholder: 'Selecciona la CA',
                        searchable: true,
                        clearable: false,
                        selectedValue: 'lets_encrypt',
                        options: [
                            { value: 'lets_encrypt', label: 'Let\'s Encrypt', description: 'CA gratuita y automática' },
                            { value: 'digicert', label: 'DigiCert', description: 'CA comercial líder' },
                            { value: 'internal', label: 'CA Interna', description: 'Autoridad certificadora interna' },
                            { value: 'comodo', label: 'Comodo', description: 'CA comercial confiable' }
                        ]
                    })" class="relative">
                        <button type="button" @click="toggleDropdown" 
                                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-green-500 transition-all duration-300 text-left flex items-center justify-between">
                            <span x-text="selectedOption ? selectedOption.label : placeholder"></span>
                            <i class="bi bi-chevron-down transition-transform duration-200" :class="isOpen ? 'rotate-180' : ''"></i>
                        </button>
                        <input type="hidden" name="ca" x-model="selectedOption?.value">
                    </div>
                </div>

                <!-- Período de Validez -->
                <div>
                    <label for="validity_period" class="block text-sm font-medium text-white/80 mb-2">
                        Período de Validez (días)
                    </label>
                    <input type="number" 
                           id="validity_period" 
                           name="validity_period" 
                           value="365"
                           min="1"
                           max="3650"
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300">
                    <p class="text-white/60 text-sm mt-1">Máximo 10 años (3650 días)</p>
                </div>

                <!-- Algoritmo de Firma -->
                <div>
                    <label for="signature_algorithm" class="block text-sm font-medium text-white/80 mb-2">
                        Algoritmo de Firma
                    </label>
                    <div x-data="firenzeiSelect({
                        placeholder: 'Selecciona el algoritmo',
                        searchable: false,
                        clearable: false,
                        selectedValue: 'sha256',
                        options: [
                            { value: 'sha256', label: 'SHA-256', description: 'Algoritmo recomendado' },
                            { value: 'sha384', label: 'SHA-384', description: 'Mayor seguridad' },
                            { value: 'sha512', label: 'SHA-512', description: 'Máxima seguridad' }
                        ]
                    })" class="relative">
                        <button type="button" @click="toggleDropdown" 
                                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-green-500 transition-all duration-300 text-left flex items-center justify-between">
                            <span x-text="selectedOption ? selectedOption.label : placeholder"></span>
                            <i class="bi bi-chevron-down transition-transform duration-200" :class="isOpen ? 'rotate-180' : ''"></i>
                        </button>
                        <input type="hidden" name="signature_algorithm" x-model="selectedOption?.value">
                    </div>
                </div>
            </div>
        </div>

        <!-- Configuración Avanzada -->
        <div class="pt-6 border-t border-white/10">
            <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                <i class="bi bi-sliders text-orange-400 mr-2"></i>
                Configuración Avanzada
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Dominios/CN -->
                <div>
                    <label for="domains" class="block text-sm font-medium text-white/80 mb-2">
                        Dominios (separados por coma)
                    </label>
                    <input type="text" 
                           id="domains" 
                           name="domains" 
                           value="sistema.ejemplo.com, www.sistema.ejemplo.com, api.sistema.ejemplo.com"
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300"
                           placeholder="ejemplo.com, www.ejemplo.com, api.ejemplo.com">
                </div>

                <!-- Clave Privada -->
                <div>
                    <label for="private_key" class="block text-sm font-medium text-white/80 mb-2">
                        Clave Privada (PEM)
                    </label>
                    <textarea id="private_key" 
                              name="private_key" 
                              rows="4"
                              class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300"
                              placeholder="-----BEGIN PRIVATE KEY-----&#10;...&#10;-----END PRIVATE KEY-----"></textarea>
                </div>
            </div>

            <!-- Opciones Adicionales -->
            <div class="mt-6">
                <label class="block text-sm font-medium text-white/80 mb-3">
                    Opciones Adicionales
                </label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="auto_renewal" value="1" checked
                               class="rounded border-white/20 bg-white/10 text-green-600 focus:ring-green-500">
                        <span class="ml-2 text-white/80">Renovación automática</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="wildcard" value="1" 
                               class="rounded border-white/20 bg-white/10 text-green-600 focus:ring-green-500">
                        <span class="ml-2 text-white/80">Certificado wildcard</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="notify_expiry" value="1" checked
                               class="rounded border-white/20 bg-white/10 text-green-600 focus:ring-green-500">
                        <span class="ml-2 text-white/80">Notificar antes de expirar</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="require_approval" value="1" 
                               class="rounded border-white/20 bg-white/10 text-green-600 focus:ring-green-500">
                        <span class="ml-2 text-white/80">Requiere aprobación</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Acciones Especiales -->
        <div class="pt-6 border-t border-white/10">
            <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                <i class="bi bi-tools text-red-400 mr-2"></i>
                Acciones Especiales
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <button type="button" class="p-4 bg-blue-500/10 border border-blue-500/20 rounded-lg hover:bg-blue-500/20 transition-colors duration-200">
                    <div class="flex items-center justify-center mb-2">
                        <i class="bi bi-arrow-clockwise text-blue-400 text-xl"></i>
                    </div>
                    <div class="text-sm font-medium text-white text-center">Renovar</div>
                    <div class="text-xs text-white/70 text-center">Renovar certificado</div>
                </button>
                
                <button type="button" class="p-4 bg-green-500/10 border border-green-500/20 rounded-lg hover:bg-green-500/20 transition-colors duration-200">
                    <div class="flex items-center justify-center mb-2">
                        <i class="bi bi-check-circle text-green-400 text-xl"></i>
                    </div>
                    <div class="text-sm font-medium text-white text-center">Validar</div>
                    <div class="text-xs text-white/70 text-center">Verificar validez</div>
                </button>
                
                <button type="button" class="p-4 bg-red-500/10 border border-red-500/20 rounded-lg hover:bg-red-500/20 transition-colors duration-200">
                    <div class="flex items-center justify-center mb-2">
                        <i class="bi bi-x-circle text-red-400 text-xl"></i>
                    </div>
                    <div class="text-sm font-medium text-white text-center">Revocar</div>
                    <div class="text-xs text-white/70 text-center">Revocar certificado</div>
                </button>
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-white/10">
            <button type="submit" 
                    class="flex-1 sm:flex-none px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-200 flex items-center justify-center">
                <i class="bi bi-check-lg mr-2"></i>
                Guardar Cambios
            </button>
            <a href="<?= url('/users/certificates/1') ?>" 
               class="flex-1 sm:flex-none px-6 py-3 bg-white/10 hover:bg-white/20 text-white rounded-lg transition-colors duration-200 flex items-center justify-center">
                <i class="bi bi-eye mr-2"></i>
                Ver Detalles
            </a>
            <a href="<?= url('/users/certificates') ?>" 
               class="flex-1 sm:flex-none px-6 py-3 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition-colors duration-200 flex items-center justify-center">
                <i class="bi bi-arrow-left mr-2"></i>
                Cancelar
            </a>
        </div>
    </form>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<!-- Scripts -->
<script src="<?= $this->asset('js/firenzeiSelect.js') ?>"></script>
<?php $this->stop(); ?>
