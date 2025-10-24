<?php $this->layout('layouts/main', [
    'title' => 'Crear Grupo de Usuarios',
    'headerTitle' => 'Crear Grupo de Usuarios',
    'headerDescription' => 'Crea un nuevo grupo de usuarios para organizar permisos'
]); ?>

<?php $this->start('main_content'); ?>

<!-- Header con Breadcrumb -->
<div class="mb-8 relative overflow-hidden">
    <div class="bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 rounded-2xl shadow-2xl p-8">
        <!-- Patrón decorativo de fondo -->
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="group-create-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                        <circle cx="20" cy="20" r="2" fill="white"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#group-create-pattern)"/>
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
                        <i class="bi bi-people-fill text-4xl text-white"></i>
                    </div>
                    
                    <!-- Título y descripción -->
                    <div class="flex-1">
                        <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight mb-2">
                            Crear Grupo de Usuarios
                        </h1>
                        <p class="text-blue-100 text-base md:text-lg">
                            Crea un nuevo grupo de usuarios para organizar permisos
                        </p>
                    </div>
                </div>
                
                <!-- Botón de volver -->
                <div class="flex flex-row gap-3 md:self-start">
                    <a href="<?= url('/users/groups') ?>" 
                       class="inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-gray-50 text-blue-600 rounded-xl font-semibold transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105 transform">
                        <i class="bi bi-arrow-left mr-2 text-lg"></i>
                        Volver a Grupos
                    </a>
                </div>
            </div>
            
            <!-- Segunda fila: Breadcrumb Manual -->
            <div class="flex items-center text-sm text-blue-200">
                <?= breadcrumb_manual([
                    ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                    ['text' => 'Usuarios', 'url' => '/users'],
                    ['text' => 'Grupos', 'url' => '/users/groups'],
                    ['text' => 'Crear', 'url' => null]
                ]) ?>
            </div>
        </div>
    </div>
</div>

<!-- Mensaje Informativo -->
<div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 mb-8 shadow-xl" data-aos="fade-down" data-aos-duration="800">
    <div class="flex items-start">
        <div class="flex-shrink-0">
            <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center text-white">
                <i class="bi bi-plus-circle text-lg"></i>
            </div>
        </div>
        <div class="ml-4">
            <h3 class="text-lg font-semibold text-white mb-2">Crear Nuevo Grupo</h3>
            <p class="text-white/70 mb-4">Los grupos permiten organizar usuarios y asignar permisos de manera eficiente. Define el tipo de grupo y sus características.</p>
            <div class="flex flex-wrap gap-2">
                <span class="px-3 py-1 bg-blue-500/20 text-blue-300 rounded-full text-sm">
                    <i class="bi bi-people-fill mr-1"></i>Organización
                </span>
                <span class="px-3 py-1 bg-green-500/20 text-green-300 rounded-full text-sm">
                    <i class="bi bi-shield-check mr-1"></i>Permisos
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Formulario de Creación -->
<div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
    <form method="POST" action="<?= url('/users/groups') ?>" class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Información Básica -->
            <div class="space-y-6">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i class="bi bi-info-circle text-blue-400 mr-2"></i>
                    Información Básica
                </h3>

                <!-- Nombre del Grupo -->
                <div>
                    <label for="name" class="block text-sm font-medium text-white/80 mb-2">
                        Nombre del Grupo <span class="text-red-400">*</span>
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           required
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                           placeholder="Ej: Administradores, Editores, etc.">
                </div>

                <!-- Descripción -->
                <div>
                    <label for="description" class="block text-sm font-medium text-white/80 mb-2">
                        Descripción
                    </label>
                    <textarea id="description" 
                              name="description" 
                              rows="3"
                              class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                              placeholder="Describe el propósito y permisos de este grupo..."></textarea>
                </div>

                <!-- Tipo de Grupo -->
                <div>
                    <label for="type" class="block text-sm font-medium text-white/80 mb-2">
                        Tipo de Grupo <span class="text-red-400">*</span>
                    </label>
                    <div x-data="firenzeiSelect({
                        placeholder: 'Selecciona el tipo de grupo',
                        searchable: false,
                        clearable: false,
                        options: [
                            { value: 'admin', label: 'Administrador', description: 'Acceso completo al sistema' },
                            { value: 'user', label: 'Usuario', description: 'Acceso estándar del sistema' },
                            { value: 'guest', label: 'Invitado', description: 'Acceso limitado' },
                            { value: 'custom', label: 'Personalizado', description: 'Configuración personalizada' }
                        ]
                    })" class="relative">
                        <button type="button" @click="toggleDropdown" 
                                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all duration-300 text-left flex items-center justify-between">
                            <span x-text="selectedOption ? selectedOption.label : placeholder"></span>
                            <i class="bi bi-chevron-down transition-transform duration-200" :class="isOpen ? 'rotate-180' : ''"></i>
                        </button>
                        <input type="hidden" name="type" x-model="selectedOption?.value">
                    </div>
                </div>
            </div>

            <!-- Configuración Avanzada -->
            <div class="space-y-6">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i class="bi bi-gear-fill text-purple-400 mr-2"></i>
                    Configuración Avanzada
                </h3>

                <!-- Estado -->
                <div>
                    <label for="status" class="block text-sm font-medium text-white/80 mb-2">
                        Estado
                    </label>
                    <div x-data="firenzeiSelect({
                        placeholder: 'Selecciona el estado',
                        searchable: false,
                        clearable: false,
                        options: [
                            { value: 'active', label: 'Activo', description: 'Grupo activo y funcional' },
                            { value: 'inactive', label: 'Inactivo', description: 'Grupo deshabilitado temporalmente' }
                        ]
                    })" class="relative">
                        <button type="button" @click="toggleDropdown" 
                                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all duration-300 text-left flex items-center justify-between">
                            <span x-text="selectedOption ? selectedOption.label : placeholder"></span>
                            <i class="bi bi-chevron-down transition-transform duration-200" :class="isOpen ? 'rotate-180' : ''"></i>
                        </button>
                        <input type="hidden" name="status" x-model="selectedOption?.value">
                    </div>
                </div>

                <!-- Límite de Miembros -->
                <div>
                    <label for="member_limit" class="block text-sm font-medium text-white/80 mb-2">
                        Límite de Miembros
                    </label>
                    <input type="number" 
                           id="member_limit" 
                           name="member_limit" 
                           min="0"
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                           placeholder="0 = Sin límite">
                    <p class="text-white/60 text-sm mt-1">Deja en 0 para permitir miembros ilimitados</p>
                </div>

                <!-- Permisos Heredados -->
                <div>
                    <label class="block text-sm font-medium text-white/80 mb-2">
                        Permisos Heredados
                    </label>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="checkbox" name="inherit_permissions" value="1" 
                                   class="rounded border-white/20 bg-white/10 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-white/80">Heredar permisos del grupo padre</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="auto_assign" value="1" 
                                   class="rounded border-white/20 bg-white/10 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-white/80">Asignar automáticamente a nuevos usuarios</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-white/10">
            <button type="submit" 
                    class="flex-1 sm:flex-none px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 flex items-center justify-center">
                <i class="bi bi-check-lg mr-2"></i>
                Crear Grupo
            </button>
            <a href="<?= url('/users/groups') ?>" 
               class="flex-1 sm:flex-none px-6 py-3 bg-white/10 hover:bg-white/20 text-white rounded-lg transition-colors duration-200 flex items-center justify-center">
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
