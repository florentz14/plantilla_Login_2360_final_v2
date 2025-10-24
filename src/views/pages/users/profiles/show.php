<?php
/**
 * Vista de perfil de usuario específico
 * Para administradores que ven perfiles de otros usuarios
 * Diseño moderno y responsive con Tailwind CSS 4
 */

// Obtener datos del usuario
$user = $user ?? null;
$stats = $stats ?? [];
$notifications = $notifications ?? [];
$recentActivities = $recentActivities ?? [];

// Configurar variables para el layout
$title = 'Perfil de Usuario - ' . ($user->nombre ?? 'Usuario') . ' - Panel de Control';
$headerTitle = 'Perfil de Usuario';
$headerDescription = 'Información detallada del usuario ' . ($user->nombre ?? 'Usuario');
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => 'users'
]); ?>

<?php $this->start('main_content'); ?>
<!-- Breadcrumb Bar -->
    <div class="bg-white/95 backdrop-blur-sm border border-gray-200 rounded-lg shadow-sm p-4 mb-6">
        <div class="flex items-center text-sm">
            <?= breadcrumb_bar([
            ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
            ['text' => 'Usuarios', 'url' => '/users'],
            ['text' => 'Perfiles', 'url' => '/users/profiles'],
            ['text' => 'Ver', 'url' => null]
        ]) ?>
        </div>
    </div>

<!-- Layout Principal -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
    
    <!-- Sidebar - Información del Usuario -->
    <aside class="lg:col-span-4 xl:col-span-3">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden sticky top-6">
            
            <!-- Header con gradiente moderno -->
            <div class="relative bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 px-6 pt-8 pb-20">
                <!-- Patrón decorativo -->
                <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGRlZnM+PHBhdHRlcm4gaWQ9ImdyaWQiIHdpZHRoPSI2MCIgaGVpZ2h0PSI2MCIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSI+PHBhdGggZD0iTSAxMCAwIEwgMCAwIDAgMTAiIGZpbGw9Im5vbmUiIHN0cm9rZT0id2hpdGUiIHN0cm9rZS1vcGFjaXR5PSIwLjEiIHN0cm9rZS13aWR0aD0iMSIvPjwvcGF0dGVybj48L2RlZnM+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgZmlsbD0idXJsKCNncmlkKSIvPjwvc3ZnPg==')] opacity-30"></div>
                
                <!-- Avatar con componente global UploadAvatar -->
                 <div class="relative text-center" 
                      x-data="UploadAvatar({
                          initialAvatar: '<?= $this->e($user->avatar ?? '') ?>',
                          uploadUrl: '/users/profiles/<?= $user->id ?>/update-avatar',
                          fakeUploadUrl: '/fake-upload-avatar',
                          onUploadEvent: 'avatar-uploaded-custom',
                          maxFileSize: 5 * 1024 * 1024,
                          allowedTypes: ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
                          previewSize: 200,
                          csrfToken: '<?= csrf_token() ?>'
                      })"
                      @avatar-uploaded="console.log('Avatar uploaded:', $event.detail)"
                      @avatar-uploaded-custom="handleAvatarUploaded($event.detail)"
                      @send-avatar-data="sendAvatarToServer($event.detail)">
                    <div class="relative inline-block group">
                        <!-- Avatar Container -->
                        <div class="w-24 h-24 sm:w-28 sm:h-28 bg-white rounded-full mx-auto flex items-center justify-center shadow-xl ring-4 ring-white/20 overflow-hidden relative">
                            <!-- Loading Overlay con barra de progreso -->
                            <div x-show="uploading" 
                                 x-transition
                                 class="absolute inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-10">
                                <div class="flex flex-col items-center gap-3 w-full px-4">
                                    <svg class="animate-spin h-8 w-8 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <div class="w-full bg-white/20 rounded-full h-2">
                                        <div class="bg-white h-2 rounded-full transition-all duration-300" 
                                             :style="`width: ${progress}%`"></div>
                                    </div>
                                    <span class="text-xs text-white font-medium" x-text="`Subiendo... ${progress}%`"></span>
                                </div>
                            </div>
                            
                            <!-- Preview de imagen -->
                            <template x-if="previewUrl && !uploading">
                                <img :src="previewUrl" 
                                     alt="Preview" 
                                     class="w-full h-full object-cover">
                            </template>
                            
                            <!-- Avatar Image or Initials -->
                            <template x-if="!previewUrl && avatarUrl && !uploading">
                                <img :src="avatarUrl" 
                                     alt="Avatar de <?= $this->e($user->nombre) ?>" 
                                     class="w-full h-full object-cover">
                            </template>
                            <template x-if="!previewUrl && !avatarUrl && !uploading">
                                <span class="text-3xl sm:text-4xl font-bold bg-gradient-to-br from-blue-600 to-purple-600 bg-clip-text text-transparent">
                                    <?= strtoupper(substr($user->nombre ?? 'U', 0, 1)) ?><?= strtoupper(substr($user->apellido ?? 'S', 0, 1)) ?>
                                </span>
                            </template>
                            
                            <!-- Overlay de edición al hacer hover -->
                            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex items-center justify-center cursor-pointer"
                                 @click="$refs.fileInput.click()">
                                <div class="text-center">
                                    <i class="bi bi-camera text-white text-2xl mb-1"></i>
                                    <p class="text-white text-xs font-medium">Cambiar foto</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Badge de estado -->
                        <div class="absolute -bottom-1 -right-1 w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-lg ring-2 ring-white">
                            <?php if ($user->estado === 'activo'): ?>
                                <span class="w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                    <i class="bi bi-check text-white text-xs font-bold"></i>
                                </span>
                            <?php elseif ($user->estado === 'inactivo'): ?>
                                <span class="w-5 h-5 bg-red-500 rounded-full flex items-center justify-center">
                                    <i class="bi bi-x text-white text-xs font-bold"></i>
                                </span>
                            <?php else: ?>
                                <span class="w-5 h-5 bg-amber-500 rounded-full flex items-center justify-center">
                                    <i class="bi bi-clock text-white text-xs"></i>
                                </span>
                            <?php endif; ?>
                        </div>
                        
           <!-- Input oculto para subir archivo -->
           <input type="file" 
                  x-ref="fileInput"
                  @change="onFileChange($event)"
                  accept="image/*"
                  class="hidden">
           
           <!-- Input oculto para enviar datos al servidor -->
           <input type="hidden" 
                  x-ref="hiddenAvatarData"
                  name="avatar_data"
                  value="">
       </div>
       
       <!-- Botón para enviar al servidor -->
       <div class="mt-4">
           <button type="button" 
                   @click="sendToServer()"
                   class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">
               <i class="bi bi-cloud-upload mr-2"></i>
               Enviar Avatar al Servidor
           </button>
       </div>
       
       <!-- Mensajes de feedback -->
                    <div class="mt-3 space-y-2">
                        <!-- Mensaje de éxito -->
                        <div x-show="showSuccess" 
                             x-transition
                             class="inline-flex items-center gap-2 px-3 py-1.5 bg-green-100 text-green-800 rounded-lg text-xs font-medium">
                            <i class="bi bi-check-circle-fill"></i>
                            Avatar actualizado correctamente
                        </div>
                        
                        <!-- Mensaje de error -->
                        <div x-show="errorMessage" 
                             x-transition
                             class="inline-flex items-center gap-2 px-3 py-1.5 bg-red-100 text-red-800 rounded-lg text-xs font-medium">
                            <i class="bi bi-exclamation-circle-fill"></i>
                            <span x-text="errorMessage"></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Información del usuario -->
            <div class="px-6 -mt-12 pb-6 pt-6 relative z-10">
                <!-- Card de perfil súper creativo estilo red social -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-6 relative">
                    <!-- Header con patrón de fondo creativo -->
                    <div class="relative bg-gradient-to-br from-purple-600 via-pink-600 to-blue-600 px-6 py-8">
                        <!-- Patrón de fondo animado -->
                        <div class="absolute inset-0 opacity-20">
                            <div class="absolute top-4 left-4 w-20 h-20 bg-white/30 rounded-full animate-pulse"></div>
                            <div class="absolute top-8 right-8 w-16 h-16 bg-white/20 rounded-full animate-pulse delay-1000"></div>
                            <div class="absolute bottom-4 left-1/3 w-12 h-12 bg-white/25 rounded-full animate-pulse delay-500"></div>
                        </div>
                        
                        <!-- Contenido del header -->
                        <div class="relative z-10">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <h2 class="text-2xl sm:text-3xl font-black text-white mb-2 drop-shadow-lg">
                                        <?= $this->e($user->nombre ?? 'Usuario') ?> <?= $this->e($user->apellido ?? '') ?>
                                    </h2>
                                    <p class="text-blue-100 text-sm font-medium break-all">
                                        <i class="bi bi-envelope mr-2"></i>
                                        <?= $this->e($user->email ?? '') ?>
                                    </p>
                                </div>
                                
                                <!-- Menú de opciones creativo -->
                                <div class="flex items-center gap-2">
                                    <button class="p-3 text-white/80 hover:text-white hover:bg-white/20 rounded-2xl transition-all duration-300 hover:scale-110"
                                            title="Notificaciones">
                                        <i class="bi bi-bell text-xl"></i>
                                    </button>
                                    <button class="p-3 text-white/80 hover:text-white hover:bg-white/20 rounded-2xl transition-all duration-300 hover:scale-110"
                                            title="Más opciones">
                                        <i class="bi bi-three-dots-vertical text-xl"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Badges creativos flotantes -->
                            <div class="flex flex-wrap gap-3">
                                <!-- Badge Estado con animación -->
                                <?php if ($user->estado === 'activo'): ?>
                                    <div class="flex items-center gap-2 px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full border border-white/30 hover:bg-white/30 transition-all duration-300 hover:scale-105">
                                        <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse shadow-lg shadow-green-400/50"></div>
                                        <span class="text-white font-bold text-sm">En línea</span>
                                    </div>
                                <?php elseif ($user->estado === 'inactivo'): ?>
                                    <div class="flex items-center gap-2 px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full border border-white/30">
                                        <div class="w-3 h-3 bg-gray-400 rounded-full"></div>
                                        <span class="text-white font-bold text-sm">Desconectado</span>
                                    </div>
                                <?php else: ?>
                                    <div class="flex items-center gap-2 px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full border border-white/30">
                                        <div class="w-3 h-3 bg-yellow-400 rounded-full animate-pulse"></div>
                                        <span class="text-white font-bold text-sm">Pendiente</span>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Badge Rol con efecto glassmorphism -->
                                <div class="flex items-center gap-2 px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full border border-white/30 hover:bg-white/30 transition-all duration-300 hover:scale-105">
                                    <i class="bi bi-person-badge text-white text-lg"></i>
                                    <span class="text-white font-bold text-sm"><?= ucfirst($user->rol ?? 'usuario') ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Contenido principal con diseño creativo -->
                    <div class="p-6">
                        <!-- Estadísticas con diseño de tarjetas flotantes -->
                        <div class="grid grid-cols-3 gap-4 mb-8">
                            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-4 text-center hover:shadow-lg transition-all duration-300 hover:-translate-y-1 border border-blue-200">
                                <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center mx-auto mb-3">
                                    <i class="bi bi-calendar-check text-white text-xl"></i>
                                </div>
                                <div class="text-2xl font-black text-blue-700 mb-1"><?= $stats['dias_registrado'] ?? 0 ?></div>
                                <div class="text-xs text-blue-600 font-semibold uppercase tracking-wider">Días</div>
                            </div>
                            <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-4 text-center hover:shadow-lg transition-all duration-300 hover:-translate-y-1 border border-green-200">
                                <div class="w-12 h-12 bg-green-500 rounded-xl flex items-center justify-center mx-auto mb-3">
                                    <i class="bi bi-box-arrow-in-right text-white text-xl"></i>
                                </div>
                                <div class="text-2xl font-black text-green-700 mb-1"><?= $stats['sesiones_totales'] ?? 0 ?></div>
                                <div class="text-xs text-green-600 font-semibold uppercase tracking-wider">Sesiones</div>
                            </div>
                            <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl p-4 text-center hover:shadow-lg transition-all duration-300 hover:-translate-y-1 border border-purple-200">
                                <div class="w-12 h-12 bg-purple-500 rounded-xl flex items-center justify-center mx-auto mb-3">
                                    <i class="bi bi-percent text-white text-xl"></i>
                                </div>
                                <div class="text-2xl font-black text-purple-700 mb-1"><?= $stats['porcentaje_perfil'] ?? 0 ?>%</div>
                                <div class="text-xs text-purple-600 font-semibold uppercase tracking-wider">Perfil</div>
                            </div>
                        </div>
                        
                        <!-- Botones de acción súper creativos -->
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <button class="group bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-bold py-3 px-6 rounded-2xl transition-all duration-300 flex items-center justify-center gap-3 hover:scale-105 hover:shadow-xl shadow-lg">
                                <i class="bi bi-chat-dots text-xl group-hover:scale-110 transition-transform"></i>
                                <span>Mensaje</span>
                            </button>
                            <button class="group bg-gradient-to-r from-gray-100 to-gray-200 hover:from-gray-200 hover:to-gray-300 text-gray-700 font-bold py-3 px-6 rounded-2xl transition-all duration-300 flex items-center justify-center gap-3 hover:scale-105 hover:shadow-lg">
                                <i class="bi bi-person-plus text-xl group-hover:scale-110 transition-transform"></i>
                                <span>Conectar</span>
                            </button>
                        </div>
                        
                        <!-- Botones de administración más pequeños -->
                        <div class="flex gap-3">
                            <a href="/users/profiles/<?= $user->id ?>/edit" 
                               class="flex-1 bg-gradient-to-r from-indigo-500 to-blue-600 hover:from-indigo-600 hover:to-blue-700 text-white font-semibold py-2 px-4 rounded-xl transition-all duration-300 flex items-center justify-center gap-2 hover:scale-105 hover:shadow-lg text-sm">
                                <i class="bi bi-pencil-square"></i>
                                <span>Editar</span>
                            </a>
                            <a href="/users/profiles/<?= $user->id ?>/change-password" 
                               class="flex-1 bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-semibold py-2 px-4 rounded-xl transition-all duration-300 flex items-center justify-center gap-2 hover:scale-105 hover:shadow-lg text-sm">
                                <i class="bi bi-key"></i>
                                <span>Contraseña</span>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Información Adicional -->
                <div class="space-y-3">
                    <!-- Fechas -->
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-4 border border-blue-100">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <i class="bi bi-calendar-event text-blue-600"></i>
                                </div>
                                <span class="text-sm font-medium text-gray-700">Miembro desde</span>
                            </div>
                            <span class="text-sm font-bold text-gray-900">
                                <?= $user->created_at ? time_ago($user->created_at) : 'N/A' ?>
                            </span>
                        </div>
                        
                        <div class="flex items-center justify-between pt-3 border-t border-blue-200">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                                    <i class="bi bi-clock-history text-green-600"></i>
                                </div>
                                <span class="text-sm font-medium text-gray-700">Último login</span>
                            </div>
                            <span class="text-sm font-bold text-gray-900">
                                <?= $user->ultimo_login ? time_ago($user->ultimo_login) : 'Nunca' ?>
                            </span>
                        </div>
                    </div>
                    
                    <!-- Verificación y Contacto -->
                    <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-4 border border-purple-100">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <i class="bi bi-envelope-check text-purple-600"></i>
                                </div>
                                <span class="text-sm font-medium text-gray-700">Email verificado</span>
                            </div>
                            <?php if ($user->email_verificado): ?>
                                <span class="inline-flex items-center gap-1 text-sm font-bold text-green-600">
                                    <i class="bi bi-check-circle-fill"></i> Sí
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1 text-sm font-bold text-red-600">
                                    <i class="bi bi-x-circle-fill"></i> No
                                </span>
                            <?php endif; ?>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Contenido Principal -->
    <main class="lg:col-span-8 xl:col-span-9 space-y-6">
        
        <!-- Estadísticas -->
        <section class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center">
                    <i class="bi bi-graph-up text-white text-lg"></i>
                </div>
                <h3 class="text-xl sm:text-2xl font-bold text-gray-900">Estadísticas</h3>
            </div>
            
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                <!-- Días registrado -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-5 border border-blue-200 hover:shadow-lg transition-shadow">
                    <div class="flex items-center justify-center w-12 h-12 bg-blue-500 rounded-xl mb-3 mx-auto">
                        <i class="bi bi-calendar-check text-white text-xl"></i>
                    </div>
                    <div class="text-3xl sm:text-4xl font-bold text-blue-700 text-center mb-1">
                        <?= $stats['dias_registrado'] ?? 0 ?>
                    </div>
                    <div class="text-xs sm:text-sm text-blue-600 text-center font-medium">Días registrado</div>
                </div>
                
                <!-- Sesiones -->
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-5 border border-green-200 hover:shadow-lg transition-shadow">
                    <div class="flex items-center justify-center w-12 h-12 bg-green-500 rounded-xl mb-3 mx-auto">
                        <i class="bi bi-box-arrow-in-right text-white text-xl"></i>
                    </div>
                    <div class="text-3xl sm:text-4xl font-bold text-green-700 text-center mb-1">
                        <?= $stats['sesiones_totales'] ?? 0 ?>
                    </div>
                    <div class="text-xs sm:text-sm text-green-600 text-center font-medium">Sesiones</div>
                </div>
                
                <!-- Perfil completo -->
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-5 border border-purple-200 hover:shadow-lg transition-shadow">
                    <div class="flex items-center justify-center w-12 h-12 bg-purple-500 rounded-xl mb-3 mx-auto">
                        <i class="bi bi-percent text-white text-xl"></i>
                    </div>
                    <div class="text-3xl sm:text-4xl font-bold text-purple-700 text-center mb-1">
                        <?= $stats['porcentaje_perfil'] ?? 0 ?>%
                    </div>
                    <div class="text-xs sm:text-sm text-purple-600 text-center font-medium">Perfil completo</div>
                </div>
                
                <!-- Estado completo -->
                <div class="bg-gradient-to-br from-amber-50 to-amber-100 rounded-xl p-5 border border-amber-200 hover:shadow-lg transition-shadow">
                    <div class="flex items-center justify-center w-12 h-12 bg-amber-500 rounded-xl mb-3 mx-auto">
                        <i class="bi bi-check-circle text-white text-xl"></i>
                    </div>
                    <div class="text-3xl sm:text-4xl font-bold text-amber-700 text-center mb-1">
                        <?= $stats['perfil_completo'] ? '✓' : '✗' ?>
                    </div>
                    <div class="text-xs sm:text-sm text-amber-600 text-center font-medium">Completo</div>
                </div>
            </div>
        </section>

        <!-- Información Personal -->
        <section class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center">
                    <i class="bi bi-person-vcard text-white text-lg"></i>
                </div>
                <h3 class="text-xl sm:text-2xl font-bold text-gray-900">Información Personal</h3>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <?php 
                $personalInfo = [
                    ['label' => 'Nombre', 'value' => $user->nombre, 'icon' => 'bi-person'],
                    ['label' => 'Apellido', 'value' => $user->apellido, 'icon' => 'bi-person'],
                    ['label' => 'Email', 'value' => $user->email, 'icon' => 'bi-envelope', 'type' => 'email'],
                    ['label' => 'Teléfono', 'value' => $user->telefono, 'icon' => 'bi-telephone'],
                    ['label' => 'Fecha de Nacimiento', 'value' => $user->fecha_nac ? format_date($user->fecha_nac, 'd/m/Y') : null, 'icon' => 'bi-calendar-heart'],
                    ['label' => 'Género', 'value' => $user->sexo, 'icon' => 'bi-gender-ambiguous'],
                    ['label' => 'Dirección', 'value' => $user->direccion, 'icon' => 'bi-geo-alt', 'fullWidth' => true],
                    ['label' => 'Ciudad', 'value' => $user->ciudad, 'icon' => 'bi-buildings'],
                ];
                
                foreach ($personalInfo as $info):
                    $colSpan = isset($info['fullWidth']) && $info['fullWidth'] ? 'sm:col-span-2' : '';
                ?>
                    <div class="<?= $colSpan ?> group">
                        <label class="flex items-center gap-2 text-sm font-semibold text-gray-600 mb-2">
                            <i class="<?= $info['icon'] ?> text-indigo-500"></i>
                            <?= $info['label'] ?>
                        </label>
                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 p-4 rounded-xl border border-gray-200 group-hover:border-indigo-300 group-hover:shadow-md transition-all">
                            <p class="text-sm sm:text-base font-medium text-gray-900 <?= isset($info['type']) && $info['type'] === 'email' ? 'break-all' : '' ?>">
                                <?= $this->e($info['value'] ?? 'No especificado') ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Actividad Reciente -->
        <section class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl flex items-center justify-center">
                    <i class="bi bi-activity text-white text-lg"></i>
                </div>
                <h3 class="text-xl sm:text-2xl font-bold text-gray-900">Actividad Reciente</h3>
            </div>
            
            <?php if (empty($recentActivities)): ?>
                <div class="text-center py-12">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="bi bi-clock-history text-4xl text-gray-300"></i>
                    </div>
                    <p class="text-gray-500 font-medium">No hay actividad reciente registrada</p>
                    <p class="text-sm text-gray-400 mt-1">Las actividades aparecerán aquí cuando el usuario interactúe</p>
                </div>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($recentActivities as $activity): ?>
                        <div class="flex items-start gap-4 p-4 bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl border border-gray-200 hover:border-emerald-300 hover:shadow-md transition-all group">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-teal-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                                    <i class="bi bi-lightning text-white"></i>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm sm:text-base font-semibold text-gray-900 mb-1">
                                    <?= $this->e($activity['descripcion'] ?? 'Actividad') ?>
                                </p>
                                <div class="flex flex-wrap items-center gap-3 text-xs text-gray-500">
                                    <span class="flex items-center gap-1">
                                        <i class="bi bi-calendar3"></i>
                                        <?= $activity['created_at'] ? time_ago($activity['created_at']) : 'Fecha no disponible' ?>
                                    </span>
                                    <?php if (isset($activity['ip_address'])): ?>
                                        <span class="flex items-center gap-1">
                                            <i class="bi bi-router"></i>
                                            IP: <?= $this->e($activity['ip_address']) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- Notificaciones -->
        <section class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-gradient-to-br from-rose-500 to-pink-600 rounded-xl flex items-center justify-center">
                    <i class="bi bi-bell text-white text-lg"></i>
                </div>
                <h3 class="text-xl sm:text-2xl font-bold text-gray-900">Notificaciones</h3>
            </div>
            
            <?php if (empty($notifications)): ?>
                <div class="text-center py-12">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="bi bi-bell-slash text-4xl text-gray-300"></i>
                    </div>
                    <p class="text-gray-500 font-medium">No hay notificaciones recientes</p>
                    <p class="text-sm text-gray-400 mt-1">Las notificaciones aparecerán aquí cuando haya nuevos eventos</p>
                </div>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($notifications as $notification): ?>
                        <div class="flex items-start gap-4 p-4 rounded-xl border <?= $notification['leida'] ? 'bg-gray-50 border-gray-200' : 'bg-blue-50 border-blue-200' ?> hover:shadow-md transition-all group">
                            <div class="flex-shrink-0 mt-1">
                                <?php if ($notification['leida']): ?>
                                    <div class="w-10 h-10 bg-gray-200 rounded-xl flex items-center justify-center">
                                        <i class="bi bi-envelope-open text-gray-500"></i>
                                    </div>
                                <?php else: ?>
                                    <div class="w-10 h-10 bg-blue-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                                        <i class="bi bi-envelope-fill text-white"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm sm:text-base font-bold text-gray-900 mb-1">
                                    <?= $this->e($notification['titulo'] ?? 'Notificación') ?>
                                </p>
                                <p class="text-sm text-gray-600 mb-2 line-clamp-2">
                                    <?= $this->e($notification['mensaje'] ?? '') ?>
                                </p>
                                <span class="inline-flex items-center gap-1 text-xs text-gray-500">
                                    <i class="bi bi-clock"></i>
                                    <?= $notification['created_at'] ? time_ago($notification['created_at']) : 'Fecha no disponible' ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</div>
<?php $this->stop() ?>

<?php $this->start('scripts') ?>
<script>
// Métodos para manejar la subida de avatar desde la vista
function handleAvatarUploaded(eventDetail) {
    console.log('=== AVATAR UPLOADED CUSTOM EVENT ===');
    console.log('Event Detail:', eventDetail);
    console.log('Avatar URL:', eventDetail.avatarUrl);
    console.log('Original File:', eventDetail.originalFile);
    console.log('FormData:', eventDetail.formData);
    
    // Mostrar información del archivo
    if (eventDetail.originalFile) {
        console.log('File Details:');
        console.log('- Name:', eventDetail.originalFile.name);
        console.log('- Size:', eventDetail.originalFile.size, 'bytes');
        console.log('- Type:', eventDetail.originalFile.type);
        console.log('- Last Modified:', new Date(eventDetail.originalFile.lastModified));
    }
    
    // Mostrar contenido del FormData
    if (eventDetail.formData) {
        console.log('FormData Contents:');
        for (let [key, value] of eventDetail.formData.entries()) {
            if (value instanceof File) {
                console.log(`- ${key}:`, {
                    name: value.name,
                    size: value.size,
                    type: value.type,
                    lastModified: new Date(value.lastModified)
                });
            } else {
                console.log(`- ${key}:`, value);
            }
        }
    }
    
    // Aquí puedes manejar la lógica personalizada cuando se sube el avatar
    if (eventDetail.avatarUrl) {
        console.log('Nuevo avatar URL cargado:', eventDetail.avatarUrl);
    }
}

function sendAvatarToServer(eventDetail) {
    console.log('=== SENDING AVATAR DATA TO SERVER ===');
    console.log('Event Detail:', eventDetail);
    
    // Crear nuevo FormData para envío al servidor
    const formData = new FormData();
    
    // Agregar el archivo original si existe
    if (eventDetail.originalFile) {
        formData.append('avatar', eventDetail.originalFile);
        console.log('Archivo agregado al FormData:', {
            name: eventDetail.originalFile.name,
            size: eventDetail.originalFile.size,
            type: eventDetail.originalFile.type
        });
    }
    
    // Agregar el User ID al FormData
    formData.append('user_id', <?= $user->id ?>);
    console.log('User ID agregado:', <?= $user->id ?>);
    
    // Agregar CSRF token
    formData.append('_token', '<?= csrf_token() ?>');
    console.log('CSRF Token agregado:', '<?= csrf_token() ?>');
    
    // Mostrar contenido completo del FormData antes de enviar
    console.log('FormData completo antes de enviar:');
    for (let [key, value] of formData.entries()) {
        if (value instanceof File) {
            console.log(`- ${key}:`, {
                name: value.name,
                size: value.size,
                type: value.type,
                lastModified: new Date(value.lastModified)
            });
        } else {
            console.log(`- ${key}:`, value);
        }
    }
    
    // Mostrar información de la URL de destino
    const targetUrl = '/users/profiles/<?= $user->id ?>/update-avatar';
    console.log('URL de destino:', targetUrl);
    
    // Enviar al servidor real
    console.log('Enviando petición al servidor...');
    fetch(targetUrl, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
        }
    })
    .then(response => {
        console.log('Respuesta del servidor recibida:', response);
        console.log('Status:', response.status);
        console.log('Status Text:', response.statusText);
        console.log('Headers:', response.headers);
        return response.json();
    })
    .then(data => {
        console.log('=== SERVER RESPONSE ===');
        console.log('Data:', data);
        console.log('Success:', data.success);
        console.log('Message:', data.message);
        
        if (data.success) {
            console.log('✅ Avatar actualizado exitosamente en el servidor');
            alert('Avatar actualizado exitosamente en el servidor');
        } else {
            console.log('❌ Error al actualizar el avatar:', data.message);
            alert('Error al actualizar el avatar: ' + data.message);
        }
    })
    .catch(error => {
        console.error('=== ERROR ENVIANDO AL SERVIDOR ===');
        console.error('Error completo:', error);
        console.error('Error message:', error.message);
        console.error('Error stack:', error.stack);
        alert('Error al enviar el avatar al servidor: ' + error.message);
    });
}
</script>

<?php $this->stop() ?>