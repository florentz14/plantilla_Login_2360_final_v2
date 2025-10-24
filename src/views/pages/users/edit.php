<?php
$title = 'Editar Usuario';
$active = 'users';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>
<div class="p-6">
    <!-- Header -->
    <div class="mb-8 bg-gradient-to-r from-blue-600 to-indigo-700 rounded-lg p-6 shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Editar Usuario</h1>
                <p class="text-blue-100 mt-2">Modifica la información del usuario</p>
                <!-- Breadcrumb Manual -->
                <div class="flex items-center text-sm text-blue-200 mt-4">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Usuarios', 'url' => '/users'],
                        ['text' => 'Editar', 'url' => null]
                    ]) ?>
                </div>
            </div>
            <a href="<?= url('/users') ?>" class="bg-white hover:bg-gray-100 text-blue-600 px-6 py-3 rounded-lg font-medium flex items-center transition-colors shadow-md">
                <i class="bi bi-arrow-left mr-2"></i>
                Volver a Usuarios
            </a>
        </div>
    </div>
    
    <form action="<?= url('/users/' . $user->id) ?>" method="POST">
        <input type="hidden" name="_method" value="PUT">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        
        <?php if (isset($errors) && !empty($errors)): ?>
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg" role="alert">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="bi bi-exclamation-triangle text-red-400"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Por favor corrige los siguientes errores:</h3>
                        <div class="mt-2 text-sm text-red-700">
                            <ul class="list-disc list-inside space-y-1">
                                <?php foreach ($errors as $field => $fieldErrors): ?>
                                    <?php if (is_array($fieldErrors)): ?>
                                        <?php foreach ($fieldErrors as $error): ?>
                                            <li><?= e($error) ?></li>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <li><?= e($fieldErrors) ?></li>
                                    <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="space-y-6">
            <!-- Información Personal -->
                <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        <i class="bi bi-person mr-2"></i>Información Personal
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Nombre -->
                        <div>
                            <label for="nombre" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="bi bi-person mr-1"></i>Nombre <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="nombre" 
                                   id="nombre" 
                                   value="<?= e($old['nombre'] ?? $user->nombre ?? '') ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                   placeholder="Ingresa el nombre"
                                   required>
                        </div>
                        
                        <!-- Apellido -->
                        <div>
                            <label for="apellido" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="bi bi-person mr-1"></i>Apellido <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="apellido" 
                                   id="apellido" 
                                   value="<?= e($old['apellido'] ?? $user->apellido ?? '') ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                   placeholder="Ingresa el apellido"
                                   required>
                        </div>
                        
                        <!-- Email -->
                        <div class="md:col-span-2">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="bi bi-envelope mr-1"></i>Correo Electrónico <span class="text-red-500">*</span>
                            </label>
                            <input type="email" 
                                   name="email" 
                                   id="email" 
                                   value="<?= e($old['email'] ?? $user->email ?? '') ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                   placeholder="usuario@ejemplo.com"
                                   required>
                        </div>
                        
                        <!-- Teléfono -->
                        <div>
                            <label for="telefono" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="bi bi-telephone mr-1"></i>Teléfono
                            </label>
                            <input type="tel" 
                                   name="telefono" 
                                   id="telefono" 
                                   value="<?= e($old['telefono'] ?? $user->telefono ?? '') ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                   placeholder="+1 234 567 8900">
                        </div>
                        
                        <!-- Fecha de Nacimiento -->
                        <div>
                            <label for="fecha_nac" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="bi bi-calendar mr-1"></i>Fecha de Nacimiento
                            </label>
                            <input type="date" 
                                   name="fecha_nac" 
                                   id="fecha_nac" 
                                   value="<?= e($old['fecha_nac'] ?? $user->fecha_nac ?? '') ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                        </div>
                
                        <!-- Género -->
                        <div>
                            <label for="sexo" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="bi bi-gender-ambiguous mr-1"></i>Género
                            </label>
                            <div class="w-full">
                                <div x-data="firenzeiSelect({
                                    options: [
                                        {value: 'M', text: 'Masculino'},
                                        {value: 'F', text: 'Femenino'},
                                        {value: 'O', text: 'Otro'}
                                    ],
                                    placeholder: 'Seleccionar género',
                                    name: 'sexo',
                                    id: 'sexo',
                                    value: '<?= old('sexo', $user->sexo ?? '') ?>',
                                    searchable: true,
                                    clearable: true,
                                    fuzzySearch: true,
                                    fuseThreshold: 0.3,
                                    searchKeys: ['text', 'value']
                                })" class="relative">
                                <!-- Button -->
                                <button @click="toggle()" 
                                        @keydown.arrow-down.prevent="open(); focusNext()"
                                        @keydown.arrow-up.prevent="open(); focusPrev()" 
                                        @keydown.enter.prevent="toggle()"
                                        @keydown.escape="close()"
                                        class="relative w-full bg-white border border-gray-300 rounded-lg shadow-sm pl-3 pr-10 py-2 text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 <?= !empty($errors['sexo']) ? 'border-red-300 focus:border-red-500' : 'focus:border-blue-600' ?>"
                                        :class="{
                                            'ring-2 ring-blue-500 border-blue-500': isOpen,
                                            'bg-gray-50 text-gray-500 cursor-not-allowed': disabled
                                        }"
                                        :disabled="disabled">
                                    <span class="flex items-center">
                                        <span x-show="selectedOption && selectedOption?.icon" x-html="selectedOption?.icon" class="mr-2"></span>
                                        <span x-text="selectedOption ? selectedOption.text : placeholder"
                                              :class="{'text-gray-400': !selectedOption, 'text-gray-900': selectedOption}"></span>
                                    </span>
                                    <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <i class="bi bi-chevron-down text-gray-400 transition-transform duration-200" :class="{'rotate-180': isOpen}"></i>
                                    </span>
                                </button>

                                <!-- Hidden input for form submission -->
                                <input type="hidden" :name="name" :value="selectedOption ? selectedOption.value : ''" />
                                
                                <!-- Error messages -->
                                <?php if (hasError('sexo')): ?>
                                    <div class="mt-1 text-sm text-red-600">
                                        <i class="bi bi-exclamation-circle mr-1"></i>
                                        <?= error('sexo') ?>
                                    </div>
                                <?php endif; ?>

                                <!-- Dropdown -->
                                <div x-show="isOpen" 
                                     @click.away="close()"
                                     class="absolute z-50 mt-1 w-full bg-white shadow-lg max-h-60 rounded-lg py-1 text-base ring-1 ring-black/5 overflow-auto focus:outline-none">
                                    <template x-for="(option, index) in filteredOptions" :key="option.value">
                                        <div @click="selectOption(option)" 
                                             @mouseenter="focusedIndex = index" 
                                             class="cursor-pointer select-none relative py-3 px-4 hover:bg-blue-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                             :class="{
                                                 'bg-blue-100 text-blue-900': focusedIndex === index,
                                                 'bg-blue-50 text-blue-800': selectedOption && selectedOption.value === option.value
                                             }">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center">
                                                    <span x-show="option.icon" x-html="option.icon" class="mr-3 text-lg"></span>
                                                    <span x-text="option.text" class="text-sm font-medium text-gray-900"></span>
                                                </div>
                                                <span x-show="selectedOption && selectedOption.value === option.value" class="text-blue-600">
                                                    <i class="bi bi-check"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Estado Civil -->
                        <div>
                            <label for="estado_civil" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="bi bi-heart mr-1"></i>Estado Civil
                            </label>
                            <div class="w-full">
                                <div x-data="firenzeiSelect({
                                    options: [
                                        {value: 'Soltero', text: 'Soltero'},
                                        {value: 'Casado', text: 'Casado'},
                                        {value: 'Divorciado', text: 'Divorciado'},
                                        {value: 'Viudo', text: 'Viudo'},
                                        {value: 'Union Libre', text: 'Unión Libre'}
                                    ],
                                    placeholder: 'Seleccionar estado civil',
                                    name: 'estado_civil',
                                    id: 'estado_civil',
                                    value: '<?= old('estado_civil', $user->estado_civil ?? '') ?>',
                                    searchable: false,
                                    clearable: true
                                })" class="relative">
                                <!-- Button -->
                                <button @click="toggle()" 
                                        @keydown.arrow-down.prevent="open(); focusNext()"
                                        @keydown.arrow-up.prevent="open(); focusPrev()" 
                                        @keydown.enter.prevent="toggle()"
                                        @keydown.escape="close()"
                                        class="relative w-full bg-white border border-gray-300 rounded-lg shadow-sm pl-3 pr-10 py-2 text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 <?= !empty($errors['estado_civil']) ? 'border-red-300 focus:border-red-500' : 'focus:border-blue-600' ?>"
                                        :class="{
                                            'ring-2 ring-blue-500 border-blue-500': isOpen,
                                            'bg-gray-50 text-gray-500 cursor-not-allowed': disabled
                                        }"
                                        :disabled="disabled">
                                    <span class="flex items-center">
                                        <span x-show="selectedOption && selectedOption?.icon" x-html="selectedOption?.icon" class="mr-2"></span>
                                        <span x-text="selectedOption ? selectedOption.text : placeholder"
                                              :class="{'text-gray-400': !selectedOption, 'text-gray-900': selectedOption}"></span>
                                    </span>
                                    <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <i class="bi bi-chevron-down text-gray-400 transition-transform duration-200" :class="{'rotate-180': isOpen}"></i>
                                    </span>
                                </button>

                                <!-- Hidden input for form submission -->
                                <input type="hidden" :name="name" :value="selectedOption ? selectedOption.value : ''" />
                                
                                <!-- Error messages -->
                                <?php if (hasError('estado_civil')): ?>
                                    <div class="mt-1 text-sm text-red-600">
                                        <i class="bi bi-exclamation-circle mr-1"></i>
                                        <?= error('estado_civil') ?>
                                    </div>
                                <?php endif; ?>

                                <!-- Dropdown -->
                                <div x-show="isOpen" 
                                     @click.away="close()"
                                     class="absolute z-50 mt-1 w-full bg-white shadow-lg max-h-60 rounded-lg py-1 text-base ring-1 ring-black/5 overflow-auto focus:outline-none">
                                    <template x-for="(option, index) in filteredOptions" :key="option.value">
                                        <div @click="selectOption(option)" 
                                             @mouseenter="focusedIndex = index" 
                                             class="cursor-pointer select-none relative py-3 px-4 hover:bg-blue-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                             :class="{
                                                 'bg-blue-100 text-blue-900': focusedIndex === index,
                                                 'bg-blue-50 text-blue-800': selectedOption && selectedOption.value === option.value
                                             }">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center">
                                                    <span x-show="option.icon" x-html="option.icon" class="mr-3 text-lg"></span>
                                                    <span x-text="option.text" class="text-sm font-medium text-gray-900"></span>
                                                </div>
                                                <span x-show="selectedOption && selectedOption.value === option.value" class="text-blue-600">
                                                    <i class="bi bi-check"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Información Profesional -->
                <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        <i class="bi bi-briefcase mr-2"></i>Información Profesional
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Ocupación -->
                        <div>
                            <label for="ocupacion" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="bi bi-person-workspace mr-1"></i>Ocupación
                            </label>
                            <input type="text" 
                                   name="ocupacion" 
                                   id="ocupacion" 
                                   value="<?= e($old['ocupacion'] ?? $user->ocupacion ?? '') ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                   placeholder="Desarrollador, Diseñador, etc.">
                        </div>
                        
                        <!-- Empresa -->
                        <div>
                            <label for="empresa" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="bi bi-building mr-1"></i>Empresa
                            </label>
                            <input type="text" 
                                   name="empresa" 
                                   id="empresa" 
                                   value="<?= e($old['empresa'] ?? $user->empresa ?? '') ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                   placeholder="Nombre de la empresa">
                        </div>
                        
                        <!-- Teléfono Alternativo -->
                        <div class="md:col-span-2">
                            <label for="telefono_alternativo" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="bi bi-telephone-fill mr-1"></i>Teléfono Alternativo
                            </label>
                            <input type="tel" 
                                   name="telefono_alternativo" 
                                   id="telefono_alternativo" 
                                   value="<?= e($old['telefono_alternativo'] ?? $user->telefono_alternativo ?? '') ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                   placeholder="+1 234 567 8900">
                        </div>
                    </div>
                </div>
                
                <!-- Acceso y Seguridad -->
                <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        <i class="bi bi-shield-lock mr-2"></i>Acceso y Seguridad
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Contraseña -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="bi bi-lock mr-1"></i>Nueva Contraseña
                            </label>
                            <div class="relative">
                                <input type="password" 
                                       name="password" 
                                       id="password" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 pr-10"
                                       placeholder="Dejar vacío para mantener la actual">
                                <button type="button" 
                                        onclick="togglePasswordVisibility('password')"
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                    <i class="bi bi-eye-slash" id="togglePasswordIcon"></i>
                                </button>
                            </div>
                            <p class="text-sm text-gray-500 mt-1">Deja vacío si no quieres cambiar la contraseña</p>
                        </div>
                        
                        <!-- Confirmar Contraseña -->
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="bi bi-lock-fill mr-1"></i>Confirmar Nueva Contraseña
                            </label>
                            <div class="relative">
                                <input type="password" 
                                       name="password_confirmation" 
                                       id="password_confirmation" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 pr-10"
                                       placeholder="Repite la nueva contraseña">
                                <button type="button" 
                                        onclick="togglePasswordVisibility('password_confirmation')"
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                    <i class="bi bi-eye-slash" id="togglePasswordConfirmIcon"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Nivel Jerárquico -->
                        <div class="md:col-span-2">
                            <label for="nivel" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="bi bi-award mr-1"></i>Nivel Jerárquico <span class="text-red-500">*</span>
                            </label>
                            <div class="w-full">
                                <div x-data="firenzeiSelect({
                                    options: [
                                        {value: 'usuario', text: 'Usuario'},
                                        {value: 'moderador', text: 'Moderador'},
                                        {value: 'administrador', text: 'Administrador'},
                                        {value: 'super_admin', text: 'Super Administrador'}
                                    ],
                                    placeholder: 'Seleccionar nivel...',
                                    name: 'nivel',
                                    id: 'nivel',
                                    required: true,
                                    value: '<?= old('nivel', $user->nivel ?? '') ?>',
                                    searchable: false,
                                    clearable: true
                                })" class="relative">
                                <!-- Button -->
                                <button @click="toggle()" 
                                        @keydown.arrow-down.prevent="open(); focusNext()"
                                        @keydown.arrow-up.prevent="open(); focusPrev()" 
                                        @keydown.enter.prevent="toggle()"
                                        @keydown.escape="close()"
                                        class="relative w-full bg-white border border-gray-300 rounded-lg shadow-sm pl-3 pr-10 py-2 text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 <?= !empty($errors['nivel']) ? 'border-red-300 focus:border-red-500' : 'focus:border-blue-600' ?>"
                                        :class="{
                                            'ring-2 ring-blue-500 border-blue-500': isOpen,
                                            'bg-gray-50 text-gray-500 cursor-not-allowed': disabled
                                        }"
                                        :disabled="disabled">
                                    <span class="flex items-center">
                                        <span x-show="selectedOption && selectedOption?.icon" x-html="selectedOption?.icon" class="mr-2"></span>
                                        <span x-text="selectedOption ? selectedOption.text : placeholder"
                                              :class="{'text-gray-400': !selectedOption, 'text-gray-900': selectedOption}"></span>
                                    </span>
                                    <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <i class="bi bi-chevron-down text-gray-400 transition-transform duration-200" :class="{'rotate-180': isOpen}"></i>
                                    </span>
                                </button>

                                <!-- Hidden input for form submission -->
                                <input type="hidden" :name="name" :value="selectedOption ? selectedOption.value : ''" />
                                
                                <!-- Error messages -->
                                <?php if (hasError('nivel')): ?>
                                    <div class="mt-1 text-sm text-red-600">
                                        <i class="bi bi-exclamation-circle mr-1"></i>
                                        <?= error('nivel') ?>
                                    </div>
                                <?php endif; ?>

                                <!-- Dropdown -->
                                <div x-show="isOpen" 
                                     @click.away="close()"
                                     class="absolute z-50 mt-1 w-full bg-white shadow-lg max-h-60 rounded-lg py-1 text-base ring-1 ring-black/5 overflow-auto focus:outline-none">
                                    <template x-for="(option, index) in filteredOptions" :key="option.value">
                                        <div @click="selectOption(option)" 
                                             @mouseenter="focusedIndex = index" 
                                             class="cursor-pointer select-none relative py-3 px-4 hover:bg-blue-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                             :class="{
                                                 'bg-blue-100 text-blue-900': focusedIndex === index,
                                                 'bg-blue-50 text-blue-800': selectedOption && selectedOption.value === option.value
                                             }">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center">
                                                    <span x-show="option.icon" x-html="option.icon" class="mr-3 text-lg"></span>
                                                    <span x-text="option.text" class="text-sm font-medium text-gray-900"></span>
                                                </div>
                                                <span x-show="selectedOption && selectedOption.value === option.value"
                                                      class="text-blue-600">
                                                    <i class="bi bi-check"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Segunda fila de campos -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                        <!-- Estado del Usuario -->
                        <div>
                            <label for="activo" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="bi bi-toggle-on mr-1"></i>Estado del Usuario
                            </label>
                            <div class="w-full">
                                <div x-data="firenzeiSelect({
                                    options: [
                                        {value: '1', text: 'Activo'},
                                        {value: '0', text: 'Inactivo'}
                                    ],
                                    placeholder: 'Seleccionar estado',
                                    name: 'activo',
                                    id: 'activo',
                                    value: '<?= old('activo', $user->activo ? '1' : '0') ?>',
                                    searchable: false,
                                    clearable: true
                                })" class="relative">
                                <!-- Button -->
                                <button @click="toggle()" 
                                        @keydown.arrow-down.prevent="open(); focusNext()"
                                        @keydown.arrow-up.prevent="open(); focusPrev()" 
                                        @keydown.enter.prevent="toggle()"
                                        @keydown.escape="close()"
                                        class="relative w-full bg-white border border-gray-300 rounded-lg shadow-sm pl-3 pr-10 py-2 text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 <?= !empty($errors['activo']) ? 'border-red-300 focus:border-red-500' : 'focus:border-blue-600' ?>"
                                        :class="{
                                            'ring-2 ring-blue-500 border-blue-500': isOpen,
                                            'bg-gray-50 text-gray-500 cursor-not-allowed': disabled
                                        }"
                                        :disabled="disabled">
                                    <span class="flex items-center">
                                        <span x-show="selectedOption && selectedOption?.icon" x-html="selectedOption?.icon" class="mr-2"></span>
                                        <span x-text="selectedOption ? selectedOption.text : placeholder"
                                              :class="{'text-gray-400': !selectedOption, 'text-gray-900': selectedOption}"></span>
                                    </span>
                                    <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <i class="bi bi-chevron-down text-gray-400 transition-transform duration-200" :class="{'rotate-180': isOpen}"></i>
                                    </span>
                                </button>

                                <!-- Hidden input for form submission -->
                                <input type="hidden" :name="name" :value="selectedOption ? selectedOption.value : ''" />
                                
                                <!-- Error messages -->
                                <?php if (hasError('sexo')): ?>
                                    <div class="mt-1 text-sm text-red-600">
                                        <i class="bi bi-exclamation-circle mr-1"></i>
                                        <?= error('sexo') ?>
                                    </div>
                                <?php endif; ?>

                                <!-- Dropdown -->
                                <div x-show="isOpen" 
                                     @click.away="close()"
                                     class="absolute z-50 mt-1 w-full bg-white shadow-lg max-h-60 rounded-lg py-1 text-base ring-1 ring-black/5 overflow-auto focus:outline-none">
                                    <template x-for="(option, index) in filteredOptions" :key="option.value">
                                        <div @click="selectOption(option)" 
                                             @mouseenter="focusedIndex = index" 
                                             class="cursor-pointer select-none relative py-3 px-4 hover:bg-blue-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                             :class="{
                                                 'bg-blue-100 text-blue-900': focusedIndex === index,
                                                 'bg-blue-50 text-blue-800': selectedOption && selectedOption.value === option.value
                                             }">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center">
                                                    <span x-show="option.icon" x-html="option.icon" class="mr-3 text-lg"></span>
                                                    <span x-text="option.text" class="text-sm font-medium text-gray-900"></span>
                                                </div>
                                                <span x-show="selectedOption && selectedOption.value === option.value" class="text-blue-600">
                                                    <i class="bi bi-check"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                                </div>
                                
                                <!-- Error messages -->
                                <?php if (hasError('estado_civil')): ?>
                                    <div class="mt-1 text-sm text-red-600">
                                        <i class="bi bi-exclamation-circle mr-1"></i>
                                        <?= error('estado_civil') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                
                <!-- Configuración Regional -->
                <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        <i class="bi bi-globe mr-2"></i>Configuración Regional
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Zona Horaria -->
                        <div>
                            <label for="timezone" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="bi bi-clock mr-1"></i>Zona Horaria
                            </label>
                            <div class="w-full">
                                <div x-data="firenzeiSelect({
                                    options: [
                                        {value: 'UTC', text: 'UTC'},
                                        {value: 'America/Mexico_City', text: 'México (GMT-6)'},
                                        {value: 'America/New_York', text: 'Nueva York (GMT-5)'},
                                        {value: 'Europe/Madrid', text: 'Madrid (GMT+1)'}
                                    ],
                                    placeholder: 'Seleccionar zona horaria',
                                    name: 'timezone',
                                    id: 'timezone',
                                    value: '<?= old('timezone', $user->timezone ?? 'UTC') ?>',
                                    searchable: false,
                                    clearable: true
                                })" class="relative">
                                <!-- Button -->
                                <button @click="toggle()" 
                                        @keydown.arrow-down.prevent="open(); focusNext()"
                                        @keydown.arrow-up.prevent="open(); focusPrev()" 
                                        @keydown.enter.prevent="toggle()"
                                        @keydown.escape="close()"
                                        class="relative w-full bg-white border border-gray-300 rounded-lg shadow-sm pl-3 pr-10 py-2 text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 <?= !empty($errors['idioma']) ? 'border-red-300 focus:border-red-500' : 'focus:border-blue-600' ?>"
                                        :class="{
                                            'ring-2 ring-blue-500 border-blue-500': isOpen,
                                            'bg-gray-50 text-gray-500 cursor-not-allowed': disabled
                                        }"
                                        :disabled="disabled">
                                    <span class="flex items-center">
                                        <span x-show="selectedOption && selectedOption?.icon" x-html="selectedOption?.icon" class="mr-2"></span>
                                        <span x-text="selectedOption ? selectedOption.text : placeholder"
                                              :class="{'text-gray-400': !selectedOption, 'text-gray-900': selectedOption}"></span>
                                    </span>
                                    <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <i class="bi bi-chevron-down text-gray-400 transition-transform duration-200" :class="{'rotate-180': isOpen}"></i>
                                    </span>
                                </button>

                                <!-- Hidden input for form submission -->
                                <input type="hidden" :name="name" :value="selectedOption ? selectedOption.value : ''" />
                                
                                <!-- Error messages -->
                                <?php if (hasError('sexo')): ?>
                                    <div class="mt-1 text-sm text-red-600">
                                        <i class="bi bi-exclamation-circle mr-1"></i>
                                        <?= error('sexo') ?>
                                    </div>
                                <?php endif; ?>

                                <!-- Dropdown -->
                                <div x-show="isOpen" 
                                     @click.away="close()"
                                     class="absolute z-50 mt-1 w-full bg-white shadow-lg max-h-60 rounded-lg py-1 text-base ring-1 ring-black/5 overflow-auto focus:outline-none">
                                    <template x-for="(option, index) in filteredOptions" :key="option.value">
                                        <div @click="selectOption(option)" 
                                             @mouseenter="focusedIndex = index" 
                                             class="cursor-pointer select-none relative py-3 px-4 hover:bg-blue-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                             :class="{
                                                 'bg-blue-100 text-blue-900': focusedIndex === index,
                                                 'bg-blue-50 text-blue-800': selectedOption && selectedOption.value === option.value
                                             }">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center">
                                                    <span x-show="option.icon" x-html="option.icon" class="mr-3 text-lg"></span>
                                                    <span x-text="option.text" class="text-sm font-medium text-gray-900"></span>
                                                </div>
                                                <span x-show="selectedOption && selectedOption.value === option.value" class="text-blue-600">
                                                    <i class="bi bi-check"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Idioma -->
                        <div>
                            <label for="idioma" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="bi bi-translate mr-1"></i>Idioma
                            </label>
                            <div class="w-full">
                                <div x-data="firenzeiSelect({
                                    options: [
                                        {value: 'es', text: 'Español'},
                                        {value: 'en', text: 'English'},
                                        {value: 'fr', text: 'Français'}
                                    ],
                                    placeholder: 'Seleccionar idioma',
                                    name: 'idioma',
                                    id: 'idioma',
                                    value: '<?= old('idioma', $user->idioma ?? 'es') ?>',
                                    searchable: false,
                                    clearable: true
                                })" class="relative">
                                <!-- Button -->
                                <button @click="toggle()" 
                                        @keydown.arrow-down.prevent="open(); focusNext()"
                                        @keydown.arrow-up.prevent="open(); focusPrev()" 
                                        @keydown.enter.prevent="toggle()"
                                        @keydown.escape="close()"
                                        class="relative w-full bg-white border border-gray-300 rounded-lg shadow-sm pl-3 pr-10 py-2 text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 <?= !empty($errors['idioma']) ? 'border-red-300 focus:border-red-500' : 'focus:border-blue-600' ?>"
                                        :class="{
                                            'ring-2 ring-blue-500 border-blue-500': isOpen,
                                            'bg-gray-50 text-gray-500 cursor-not-allowed': disabled
                                        }"
                                        :disabled="disabled">
                                    <span class="flex items-center">
                                        <span x-show="selectedOption && selectedOption?.icon" x-html="selectedOption?.icon" class="mr-2"></span>
                                        <span x-text="selectedOption ? selectedOption.text : placeholder"
                                              :class="{'text-gray-400': !selectedOption, 'text-gray-900': selectedOption}"></span>
                                    </span>
                                    <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <i class="bi bi-chevron-down text-gray-400 transition-transform duration-200" :class="{'rotate-180': isOpen}"></i>
                                    </span>
                                </button>

                                <!-- Hidden input for form submission -->
                                <input type="hidden" :name="name" :value="selectedOption ? selectedOption.value : ''" />
                                
                                <!-- Error messages -->
                                <?php if (hasError('sexo')): ?>
                                    <div class="mt-1 text-sm text-red-600">
                                        <i class="bi bi-exclamation-circle mr-1"></i>
                                        <?= error('sexo') ?>
                                    </div>
                                <?php endif; ?>

                                <!-- Dropdown -->
                                <div x-show="isOpen" 
                                     @click.away="close()"
                                     class="absolute z-50 mt-1 w-full bg-white shadow-lg max-h-60 rounded-lg py-1 text-base ring-1 ring-black/5 overflow-auto focus:outline-none">
                                    <template x-for="(option, index) in filteredOptions" :key="option.value">
                                        <div @click="selectOption(option)" 
                                             @mouseenter="focusedIndex = index" 
                                             class="cursor-pointer select-none relative py-3 px-4 hover:bg-blue-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                             :class="{
                                                 'bg-blue-100 text-blue-900': focusedIndex === index,
                                                 'bg-blue-50 text-blue-800': selectedOption && selectedOption.value === option.value
                                             }">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center">
                                                    <span x-show="option.icon" x-html="option.icon" class="mr-3 text-lg"></span>
                                                    <span x-text="option.text" class="text-sm font-medium text-gray-900"></span>
                                                </div>
                                                <span x-show="selectedOption && selectedOption.value === option.value" class="text-blue-600">
                                                    <i class="bi bi-check"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                                </div>
                                
                                <!-- Error messages -->
                                <?php if (hasError('estado_civil')): ?>
                                    <div class="mt-1 text-sm text-red-600">
                                        <i class="bi bi-exclamation-circle mr-1"></i>
                                        <?= error('estado_civil') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
        
        <!-- Sección Independiente: Roles y Permisos -->
        <div class="mt-8">
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm">
                <!-- Header de la sección independiente -->
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-200 rounded-t-xl">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0 w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                <i class="bi bi-shield-lock text-blue-600 text-lg"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-semibold text-gray-900">
                                    Gestión de Roles y Permisos
                                </h2>
                                <p class="text-sm text-gray-600 mt-1">
                                    Asigna roles específicos a este usuario para definir sus permisos en el sistema
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 border border-blue-200">
                                <i class="bi bi-info-circle mr-1.5"></i>
                                Sección Independiente
                            </span>
                        </div>
                    </div>
                </div>
                
                <!-- Contenido de la sección -->
                <div class="p-6">
                    
                    <div class="space-y-4">
                    <div>
                        <label for="roles" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="bi bi-person-badge mr-1"></i>Roles <span class="text-red-500">*</span>
                        </label>
                        
                        <!-- Sección de Roles con Tabla -->
                        <div class="mt-4">
                            <div class="border-t border-gray-200 pt-4">
                                <!-- Header mejorado -->
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                                    <div class="flex items-start space-x-3">
                                        <div class="flex-shrink-0 w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                            <i class="bi bi-shield-check text-blue-600 text-lg"></i>
                                        </div>
                                        <div>
                                            <h3 class="text-xl font-semibold text-gray-900">
                                                Roles del Usuario
                                            </h3>
                                            <p class="text-sm text-gray-600 mt-1">
                                                Define qué roles tendrá este usuario en el sistema
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                            <i class="bi bi-info-circle mr-1.5"></i>
                                            Selección múltiple habilitada
                                        </span>
                                    </div>
                                </div>

                                <!-- Contenedor principal optimizado -->
                                <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                                    <!-- Header del selector con mejor diseño -->
                                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                            <div class="flex items-center space-x-2">
                                                <i class="bi bi-key-fill text-blue-600"></i>
                                                <label for="roles" class="text-sm font-semibold text-gray-800">
                                                    Roles Disponibles
                                                </label>
                                            </div>
                                            <div class="flex items-center space-x-3">
                                                <button type="button" id="select-all-roles" 
                                                        class="inline-flex items-center px-3 py-2 text-xs font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 shadow-sm">
                                                    <i class="bi bi-check-all mr-1.5"></i>
                                                    Seleccionar Todos
                                                </button>
                                                <button type="button" id="clear-all-roles" 
                                                        class="inline-flex items-center px-3 py-2 text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200 shadow-sm">
                                                    <i class="bi bi-x-circle mr-1.5"></i>
                                                    Limpiar Todo
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Tabla de roles con checkboxes -->
                                    <div class="p-6">
                                        <!-- Header de la tabla con checkbox maestro -->
                                        <div class="mb-4">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center space-x-3">
                                                    <label class="flex items-center space-x-2 cursor-pointer">
                                                        <input type="checkbox" id="select-all-roles-checkbox" 
                                                               class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                                                        <span class="text-sm font-medium text-gray-700">Seleccionar todos los roles</span>
                                                    </label>
                                                </div>
                                                <div class="flex items-center space-x-2">
                                                    <span class="text-xs text-gray-500">
                                                        <span id="selected-roles-count">0</span> de <span id="total-roles-count">0</span> seleccionados
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Tabla de roles con paginación -->
                                        <div class="border border-gray-200 rounded-lg overflow-hidden">
                                            <div class="max-h-96 overflow-y-auto">
                                                <table class="w-full">
                                                    <thead class="bg-gray-50 sticky top-0">
                                                        <tr>
                                                            <th class="w-12 px-4 py-3 text-left">
                                                                <input type="checkbox" id="select-all-visible-roles" 
                                                                       class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                                                            </th>
                                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Código</th>
                                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nivel</th>
                                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descripción</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="roles-table-body" class="bg-white divide-y divide-gray-200">
                                                        <!-- Los roles se cargarán dinámicamente con JavaScript -->
                                                    </tbody>
                                                </table>
                                            </div>
                                            
                                            <!-- Controles de paginación optimizados -->
                                            <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-t border-gray-200">
                                                <div class="flex items-center justify-between">
                                                    <!-- Input numérico para elementos por página -->
                                                    <div class="flex items-center space-x-3">
                                                        <div class="flex items-center space-x-2">
                                                            <i class="bi bi-hash text-gray-600"></i>
                                                            <span class="text-sm font-medium text-gray-700">Mostrar:</span>
                                                        </div>
                                                        <div class="relative flex items-center bg-white border-2 border-gray-200 rounded-lg overflow-hidden hover:border-blue-300 focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-200 transition-all duration-200">
                                                            <!-- Botón de disminuir -->
                                                            <button type="button" 
                                                                    id="decrease-roles-per-page"
                                                                    class="flex items-center justify-center w-8 h-8 text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-200">
                                                                <i class="bi bi-dash text-sm font-bold"></i>
                                                            </button>
                                                            
                                                            <!-- Input numérico -->
                                                            <input type="number" 
                                                                   id="roles-per-page" 
                                                                   min="1" 
                                                                   max="100" 
                                                                   value="5"
                                                                   class="w-16 bg-transparent px-2 py-1.5 text-sm font-medium text-gray-700 text-center border-0 focus:outline-none focus:ring-0"
                                                                   placeholder="5">
                                                            
                                                            <!-- Botón de aumentar -->
                                                            <button type="button" 
                                                                    id="increase-roles-per-page"
                                                                    class="flex items-center justify-center w-8 h-8 text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-200">
                                                                <i class="bi bi-plus text-sm font-bold"></i>
                                                            </button>
                                                        </div>
                                                        <span class="text-sm font-medium text-gray-700">roles</span>
                                                    </div>
                                                    
                                                    <!-- Navegación de páginas optimizada -->
                                                    <div class="flex items-center space-x-3">
                                                        <!-- Botón anterior -->
                                                        <button id="prev-roles-page" class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border-2 border-gray-200 rounded-lg hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-200 focus:border-blue-500 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-white disabled:hover:border-gray-200 transition-all duration-200">
                                                            <i class="bi bi-chevron-left mr-1"></i>
                                                            <span class="hidden sm:inline">Anterior</span>
                                                        </button>
                                                        
                                                        <!-- Información de página -->
                                                        <div class="flex items-center space-x-2 bg-white border-2 border-gray-200 rounded-lg px-4 py-2">
                                                            <i class="bi bi-file-earmark-text text-gray-600"></i>
                                                            <span id="roles-page-info" class="text-sm font-medium text-gray-700">Página 1 de 1</span>
                                                        </div>
                                                        
                                                        <!-- Botón siguiente -->
                                                        <button id="next-roles-page" class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border-2 border-gray-200 rounded-lg hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-200 focus:border-blue-500 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-white disabled:hover:border-gray-200 transition-all duration-200">
                                                            <span class="hidden sm:inline">Siguiente</span>
                                                            <i class="bi bi-chevron-right ml-1"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Vista previa de roles seleccionados -->
                                <div id="roles-preview" class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                                    <div class="flex items-center justify-between mb-3">
                                        <h4 class="text-sm font-medium text-blue-900">
                                            <i class="bi bi-check-circle mr-2"></i>
                                            Roles Seleccionados
                                        </h4>
                                        <span id="roles-status" class="text-xs text-blue-700 font-medium">
                                            Ningún rol seleccionado
                                        </span>
                                    </div>
                                    <div id="selected-roles-list" class="flex flex-wrap gap-2">
                                        <div id="empty-roles-state" class="text-sm text-blue-600 italic">
                                            No hay roles seleccionados aún
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Inputs ocultos para el formulario -->
                        <div id="hidden-roles-inputs"></div>
                        
                        <!-- Error messages -->
                        <?php if (hasError('roles')): ?>
                            <div class="mt-1 text-sm text-red-600">
                                <i class="bi bi-exclamation-circle mr-1"></i>
                                <?= error('roles') ?>
                            </div>
                        <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Botones de Acción -->
        <div class="mt-8 flex justify-end space-x-3">
            <a href="<?= url('/users') ?>" 
               class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                <i class="bi bi-arrow-left mr-2"></i>
                Cancelar
            </a>
            <button type="submit" 
                    class="inline-flex items-center px-6 py-3 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                <i class="bi bi-check-lg mr-2"></i>
                Actualizar Usuario
            </button>
        </div>
    </form>
<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
    // JavaScript para manejar la tabla de roles
    document.addEventListener('DOMContentLoaded', function() {
        console.log('🚀 Inicializando tabla de roles...');
        
        // Variables de paginación
        let currentRolesPage = 1;
        let rolesPerPage = 5;
        let allRoles = <?= json_encode($rolesOptions ?? []) ?>;
        let selectedRoles = <?= json_encode(old('roles', $user->roles ?? [])) ?>;
        
        // Elementos del DOM
        const selectAllRolesCheckbox = document.getElementById('select-all-roles-checkbox');
        const selectAllVisibleRolesCheckbox = document.getElementById('select-all-visible-roles');
        const selectedRolesCount = document.getElementById('selected-roles-count');
        const totalRolesCount = document.getElementById('total-roles-count');
        const rolesTableBody = document.getElementById('roles-table-body');
        const rolesPerPageInput = document.getElementById('roles-per-page');
        const prevRolesPageBtn = document.getElementById('prev-roles-page');
        const nextRolesPageBtn = document.getElementById('next-roles-page');
        const rolesPageInfo = document.getElementById('roles-page-info');
        const selectAllRolesBtn = document.getElementById('select-all-roles');
        const clearAllRolesBtn = document.getElementById('clear-all-roles');
        const rolesStatus = document.getElementById('roles-status');
        const selectedRolesList = document.getElementById('selected-roles-list');
        const emptyRolesState = document.getElementById('empty-roles-state');
        const hiddenRolesInputs = document.getElementById('hidden-roles-inputs');
        
        // Inicializar
        function init() {
            updateRolesCount();
            renderRolesTable();
            updatePageInfo();
            updateRolesPreview();
            updateHiddenInputs();
        }
        
        // Renderizar tabla de roles
        function renderRolesTable() {
            const startIndex = (currentRolesPage - 1) * rolesPerPage;
            const endIndex = startIndex + rolesPerPage;
            const currentPageRoles = allRoles.slice(startIndex, endIndex);
            
            rolesTableBody.innerHTML = '';
            
            currentPageRoles.forEach((role, index) => {
                const isSelected = selectedRoles.includes(role.value);
                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50 transition-colors duration-150';
                row.innerHTML = `
                    <td class="px-4 py-3">
                        <input type="checkbox" 
                               class="role-checkbox w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2" 
                               data-role-id="${role.value}"
                               ${isSelected ? 'checked' : ''}>
                    </td>
                    <td class="px-4 py-3 text-sm font-medium text-gray-900">${role.text}</td>
                    <td class="px-4 py-3 text-sm text-gray-500">${role.value}</td>
                    <td class="px-4 py-3 text-sm text-gray-500">${role.level || 'N/A'}</td>
                    <td class="px-4 py-3 text-sm text-gray-500">${role.description || 'Sin descripción'}</td>
                `;
                rolesTableBody.appendChild(row);
            });
            
            // Agregar event listeners a los checkboxes
            const checkboxes = rolesTableBody.querySelectorAll('.role-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', handleRoleSelection);
            });
            
            // Actualizar estado de los checkboxes maestros
            updateMasterCheckboxes();
        }
        
        // Manejar selección de rol
        function handleRoleSelection(event) {
            const roleId = event.target.dataset.roleId;
            const isChecked = event.target.checked;
            
            if (isChecked) {
                if (!selectedRoles.includes(roleId)) {
                    selectedRoles.push(roleId);
                }
            } else {
                selectedRoles = selectedRoles.filter(id => id !== roleId);
            }
            
            updateRolesCount();
            updateRolesPreview();
            updateHiddenInputs();
            updateMasterCheckboxes();
        }
        
        // Actualizar contadores
        function updateRolesCount() {
            selectedRolesCount.textContent = selectedRoles.length;
            totalRolesCount.textContent = allRoles.length;
        }
        
        // Actualizar información de página
        function updatePageInfo() {
            const totalPages = Math.ceil(allRoles.length / rolesPerPage);
            rolesPageInfo.textContent = `Página ${currentRolesPage} de ${totalPages}`;
            
            // Habilitar/deshabilitar botones de navegación
            prevRolesPageBtn.disabled = currentRolesPage <= 1;
            nextRolesPageBtn.disabled = currentRolesPage >= totalPages;
        }
        
        // Actualizar vista previa
        function updateRolesPreview() {
            if (selectedRoles.length === 0) {
                emptyRolesState.style.display = 'block';
                rolesStatus.textContent = 'Ningún rol seleccionado';
                selectedRolesList.innerHTML = '<div id="empty-roles-state" class="text-sm text-blue-600 italic">No hay roles seleccionados aún</div>';
            } else {
                emptyRolesState.style.display = 'none';
                rolesStatus.textContent = `${selectedRoles.length} rol${selectedRoles.length > 1 ? 'es' : ''} seleccionado${selectedRoles.length > 1 ? 's' : ''}`;
                
                const rolesList = selectedRoles.map(roleId => {
                    const role = allRoles.find(r => r.value === roleId);
                    return `
                        <div class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 border border-blue-200">
                            <span>${role ? role.text : roleId}</span>
                            <button type="button" 
                                    class="ml-2 text-blue-600 hover:text-blue-800 focus:outline-none"
                                    onclick="removeRole('${roleId}')">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                    `;
                }).join('');
                
                selectedRolesList.innerHTML = rolesList;
            }
        }
        
        // Actualizar inputs ocultos
        function updateHiddenInputs() {
            hiddenRolesInputs.innerHTML = selectedRoles.map(roleId => 
                `<input type="hidden" name="roles[]" value="${roleId}">`
            ).join('');
        }
        
        // Actualizar checkboxes maestros
        function updateMasterCheckboxes() {
            const visibleCheckboxes = rolesTableBody.querySelectorAll('.role-checkbox');
            const checkedVisibleCheckboxes = rolesTableBody.querySelectorAll('.role-checkbox:checked');
            
            // Checkbox maestro principal
            selectAllRolesCheckbox.checked = selectedRoles.length === allRoles.length;
            selectAllRolesCheckbox.indeterminate = selectedRoles.length > 0 && selectedRoles.length < allRoles.length;
            
            // Checkbox maestro visible
            selectAllVisibleRolesCheckbox.checked = visibleCheckboxes.length > 0 && checkedVisibleCheckboxes.length === visibleCheckboxes.length;
            selectAllVisibleRolesCheckbox.indeterminate = checkedVisibleCheckboxes.length > 0 && checkedVisibleCheckboxes.length < visibleCheckboxes.length;
        }
        
        // Función global para remover rol
        window.removeRole = function(roleId) {
            selectedRoles = selectedRoles.filter(id => id !== roleId);
            updateRolesCount();
            updateRolesPreview();
            updateHiddenInputs();
            renderRolesTable();
            updatePageInfo();
        };
        
        // Event listeners
        selectAllRolesCheckbox.addEventListener('change', function() {
            if (this.checked) {
                selectedRoles = allRoles.map(role => role.value);
            } else {
                selectedRoles = [];
            }
            renderRolesTable();
            updateRolesCount();
            updateRolesPreview();
            updateHiddenInputs();
            updatePageInfo();
        });
        
        selectAllVisibleRolesCheckbox.addEventListener('change', function() {
            const visibleCheckboxes = rolesTableBody.querySelectorAll('.role-checkbox');
            const isChecked = this.checked;
            
            visibleCheckboxes.forEach(checkbox => {
                checkbox.checked = isChecked;
                const roleId = checkbox.dataset.roleId;
                
                if (isChecked && !selectedRoles.includes(roleId)) {
                    selectedRoles.push(roleId);
                } else if (!isChecked) {
                    selectedRoles = selectedRoles.filter(id => id !== roleId);
                }
            });
            
            updateRolesCount();
            updateRolesPreview();
            updateHiddenInputs();
            updateMasterCheckboxes();
        });
        
        selectAllRolesBtn.addEventListener('click', function() {
            selectedRoles = allRoles.map(role => role.value);
            renderRolesTable();
            updateRolesCount();
            updateRolesPreview();
            updateHiddenInputs();
            updatePageInfo();
        });
        
        clearAllRolesBtn.addEventListener('click', function() {
            selectedRoles = [];
            renderRolesTable();
            updateRolesCount();
            updateRolesPreview();
            updateHiddenInputs();
            updatePageInfo();
        });
        
        // Paginación
        rolesPerPageInput.addEventListener('change', function() {
            rolesPerPage = Math.max(1, Math.min(100, parseInt(this.value) || 5));
            currentRolesPage = 1;
            renderRolesTable();
            updatePageInfo();
        });
        
        document.getElementById('decrease-roles-per-page').addEventListener('click', function() {
            const currentValue = parseInt(rolesPerPageInput.value) || 5;
            const newValue = Math.max(1, currentValue - 1);
            rolesPerPageInput.value = newValue;
            rolesPerPageInput.dispatchEvent(new Event('change'));
        });
        
        document.getElementById('increase-roles-per-page').addEventListener('click', function() {
            const currentValue = parseInt(rolesPerPageInput.value) || 5;
            const newValue = Math.min(100, currentValue + 1);
            rolesPerPageInput.value = newValue;
            rolesPerPageInput.dispatchEvent(new Event('change'));
        });
        
        prevRolesPageBtn.addEventListener('click', function() {
            if (currentRolesPage > 1) {
                currentRolesPage--;
                renderRolesTable();
                updatePageInfo();
            }
        });
        
        nextRolesPageBtn.addEventListener('click', function() {
            const totalPages = Math.ceil(allRoles.length / rolesPerPage);
            if (currentRolesPage < totalPages) {
                currentRolesPage++;
                renderRolesTable();
                updatePageInfo();
            }
        });
        
        // Inicializar
        init();
        console.log('✅ Tabla de roles inicializada correctamente');
    });

    function togglePasswordVisibility(fieldId) {
        const field = document.getElementById(fieldId);
    const icon = document.getElementById(fieldId === 'password' ? 'togglePasswordIcon' : 'togglePasswordConfirmIcon');
        
        if (field.type === 'password') {
            field.type = 'text';
        icon.className = 'bi bi-eye';
        } else {
            field.type = 'password';
        icon.className = 'bi bi-eye-slash';
        }
    }
</script>
<?php $this->stop(); ?>