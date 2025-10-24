<?php
$title = 'Crear Nuevo Rol';
$active = 'roles';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>
<div class="">
    <!-- Header -->
    <div class="mb-8 bg-gradient-to-r from-blue-600 to-indigo-700 rounded-lg p-6 shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Crear Nuevo Rol</h1>
                <p class="text-blue-100 mt-2">Define un nuevo rol para el sistema</p>
            </div>
            <a href="<?= url('/roles') ?>" class="bg-white hover:bg-gray-100 text-blue-600 px-6 py-3 rounded-lg font-medium flex items-center transition-colors shadow-md">
                <i class="bi bi-arrow-left mr-2"></i>
                Volver a Roles
            </a>
        </div>
        
        <!-- Breadcrumb Manual -->
        <div class="flex items-center text-sm text-blue-200 mt-4">
            <?= breadcrumb_manual([
                ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                ['text' => 'Roles', 'url' => '/roles'],
                ['text' => 'Crear', 'url' => null]
            ]) ?>
        </div>
    </div>
    
    <form action="<?= url('/roles') ?>" method="POST" class="bg-white rounded-lg shadow-sm border border-gray-200">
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
        
        <!-- Información Básica -->
        <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm mb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">
                <i class="bi bi-person-badge mr-2"></i>Información Básica
            </h3>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Nombre del Rol -->
                <div>
                    <label for="nombre" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="bi bi-person-badge mr-1"></i>Nombre del Rol <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nombre" id="nombre" value="<?= e(old('nombre', '')) ?>" 
                           class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                           style="background-color: #ffffff !important; color: #1f2937 !important; opacity: 1 !important;"
                           placeholder="Ej: Administrador de Ventas"
                           required>
                    <p class="mt-1 text-xs text-gray-500">Nombre descriptivo y claro del rol</p>
                </div>
                
                <!-- Código del Rol -->
                <div>
                    <label for="codigo" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="bi bi-code-slash mr-1"></i>Código <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="codigo" id="codigo" value="<?= e(old('codigo', '')) ?>" 
                           class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 font-mono"
                           style="background-color: #ffffff !important; color: #1f2937 !important; opacity: 1 !important;"
                           placeholder="admin_ventas"
                           required>
                    <p class="mt-1 text-xs text-gray-500">Código único en formato snake_case</p>
                </div>
            
            <!-- Nivel Jerárquico -->
            <div>
                <label for="nivel_jerarquico" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-diagram-3 mr-1"></i>Nivel Jerárquico <span class="text-red-500">*</span>
                </label>
                <div class="w-full">
                    <div x-data="firenzeiSelect({
                        options: [
                            {value: '1', text: '1 - Básico'},
                            {value: '2', text: '2 - Avanzado'},
                            {value: '3', text: '3 - Administrador'},
                            {value: '4', text: '4 - Super Administrador'}
                        ],
                        placeholder: 'Seleccionar nivel',
                        name: 'nivel_jerarquico',
                        id: 'nivel_jerarquico',
                        value: '<?= old('nivel_jerarquico', '') ?>',
                        searchable: true,
                        clearable: true,
                        fuzzySearch: true,
                        fuseThreshold: 0.3,
                        searchKeys: ['text', 'value']
                    })" class="relative">
                    <!-- Button -->
                    <button @click.prevent="toggle()" 
                            @keydown.arrow-down.prevent="open(); focusNext()"
                            @keydown.arrow-up.prevent="open(); focusPrev()" 
                            @keydown.enter.prevent="toggle()"
                            @keydown.escape="close()"
                            class="relative w-full bg-white border border-gray-300 rounded-lg shadow-sm pl-3 pr-10 py-2 text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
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
                <p class="mt-1 text-xs text-gray-500">Nivel de autoridad del rol (1=menor, 4=mayor)</p>
            </div>
            
            <!-- Color -->
            <div>
                <label for="color" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-palette mr-1"></i>Color
                </label>
                <div class="flex items-center space-x-3">
                    <input type="color" name="color" id="color" value="<?= e(old('color', '#3b82f6')) ?>" 
                           class="w-16 h-10 cursor-pointer border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                           style="padding: 0; border: none;">
                    <input type="text" id="color-text" value="<?= e(old('color', '#3b82f6')) ?>" 
                           class="flex-1 px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 font-mono"
                           style="background-color: #ffffff !important; color: #1f2937 !important; opacity: 1 !important;"
                           placeholder="#3b82f6">
                </div>
                <p class="mt-1 text-xs text-gray-500">Color para identificar visualmente el rol</p>
            </div>
            
            <!-- Icono -->
            <div>
                <label for="icono" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-emoji-smile mr-1"></i>Icono
                </label>
                <input type="text" name="icono" id="icono" value="<?= e(old('icono', '')) ?>" 
                       class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                       style="background-color: #ffffff !important; color: #1f2937 !important; opacity: 1 !important;"
                       placeholder="shield, user, settings, etc.">
                <p class="mt-1 text-xs text-gray-500">Nombre del icono de Bootstrap Icons</p>
            </div>
            
            <!-- Activo -->
            <div>
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="activo" name="activo" type="checkbox" value="1"
                               class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                               <?= old('activo', '1') ? 'checked' : '' ?>>
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="activo" class="font-medium text-gray-700">
                            <i class="bi bi-toggle-on mr-1"></i>Rol Activo
                        </label>
                        <p class="text-gray-500">Los roles inactivos no se pueden asignar a usuarios</p>
                    </div>
                </div>
            </div>
            
            <!-- Descripción -->
            <div class="lg:col-span-2">
                <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-card-text mr-1"></i>Descripción
                </label>
                <textarea name="descripcion" id="descripcion" rows="3"
                          class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 resize-vertical"
                          style="background-color: #ffffff !important; color: #1f2937 !important; opacity: 1 !important;"
                          placeholder="Describe las funciones y responsabilidades de este rol..."
                          autocomplete="off"
                          spellcheck="false"
                          data-form-type="other"
                          role="textbox"
                          aria-label="Descripción del rol"><?= e(old('descripcion', '')) ?></textarea>
                <p class="mt-1 text-xs text-gray-500">Descripción detallada del rol y sus responsabilidades</p>
            </div>
            
            <!-- Rol de Sistema -->
            <div class="lg:col-span-2">
                <div class="bg-blue-50 border border-amber-200 rounded-lg p-4">
                    <div class="flex items-start">
                        <div class="flex items-center h-5">
                            <input id="es_sistema" name="es_sistema" type="checkbox" value="1"
                                   class="h-4 w-4 rounded border-gray-300 text-amber-600 focus:ring-amber-500"
                                   <?= old('es_sistema') ? 'checked' : '' ?>>
                        </div>
                        <div class="ml-3">
                            <label for="es_sistema" class="text-sm font-medium text-gray-900">
                                <i class="bi bi-shield-exclamation mr-1 text-amber-600"></i>Rol de Sistema
                            </label>
                            <p class="text-sm text-gray-700 mt-1">
                                Los roles de sistema son esenciales para el funcionamiento de la aplicación y no deben ser eliminados.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        
        <!-- Sección de Permisos Optimizada -->
        <div class="mt-8">
            <div class="border-t border-gray-200 pt-8">
                <!-- Header mejorado -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0 w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="bi bi-shield-check text-blue-600 text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900">
                                Permisos del Rol
                            </h3>
                            <p class="text-sm text-gray-600 mt-1">
                                Define qué acciones puede realizar este rol en el sistema
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                            <i class="bi bi-info-circle mr-2"></i>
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
                                <label for="permissions" class="text-sm font-semibold text-gray-800">
                                    Permisos Disponibles
                                </label>
                            </div>
                            <div class="flex items-center space-x-3">
                                <button type="button" id="select-all-permissions" 
                                        class="inline-flex items-center px-3 py-2 text-xs font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 shadow-sm">
                                    <i class="bi bi-check-all mr-2"></i>
                                    Seleccionar Todos
                                </button>
                                <button type="button" id="clear-all-permissions" 
                                        class="inline-flex items-center px-3 py-2 text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200 shadow-sm">
                                    <i class="bi bi-x-circle mr-2"></i>
                                    Limpiar Todo
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Tabla de permisos con checkboxes -->
                    <div class="p-6">
                        <!-- Header de la tabla con checkbox maestro -->
                        <div class="mb-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <label class="flex items-center space-x-2 cursor-pointer">
                                        <input type="checkbox" id="select-all-permissions-checkbox" 
                                               class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                                        <span class="text-sm font-medium text-gray-700">Seleccionar todos los permisos</span>
                                    </label>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span class="text-xs text-gray-500">
                                        <span id="selected-permissions-count">0</span> de <span id="total-permissions-count">0</span> seleccionados
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Tabla de permisos con paginación -->
                        <div class="border border-gray-200 rounded-lg overflow-hidden">
                            <div class="max-h-96 overflow-y-auto">
                                <table class="w-full">
                                    <thead class="bg-gray-50 sticky top-0">
                                        <tr>
                                            <th class="w-12 px-4 py-3 text-left">
                                                <input type="checkbox" id="select-all-visible" 
                                                       class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                                            </th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Módulo</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Permiso</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Código</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descripción</th>
                                        </tr>
                                    </thead>
                                    <tbody id="permissions-table-body" class="bg-white divide-y divide-gray-200">
                                        <!-- Los permisos se cargarán dinámicamente con JavaScript -->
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
                                                    id="decrease-per-page"
                                                    class="flex items-center justify-center w-8 h-8 text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-200">
                                                <i class="bi bi-dash text-sm font-bold"></i>
                                            </button>
                                            
                                            <!-- Input numérico -->
                                            <input type="number" 
                                                   id="permissions-per-page" 
                                                   min="1" 
                                                   max="100" 
                                                   value="5"
                                                   class="w-16 bg-transparent px-2 py-1.5 text-sm font-medium text-gray-700 text-center border-0 focus:outline-none focus:ring-0"
                                                   placeholder="5">
                                            
                                            <!-- Botón de aumentar -->
                                            <button type="button" 
                                                    id="increase-per-page"
                                                    class="flex items-center justify-center w-8 h-8 text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-200">
                                                <i class="bi bi-plus text-sm font-bold"></i>
                                            </button>
                                        </div>
                                        <span class="text-sm font-medium text-gray-700">permisos</span>
                                    </div>
                                    
                                    <!-- Navegación de páginas optimizada -->
                                    <div class="flex items-center space-x-3">
                                        <!-- Botón anterior -->
                                        <button id="prev-page" class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border-2 border-gray-200 rounded-lg hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-200 focus:border-blue-500 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-white disabled:hover:border-gray-200 transition-all duration-200">
                                            <i class="bi bi-chevron-left mr-1"></i>
                                            <span class="hidden sm:inline">Anterior</span>
                                        </button>
                                        
                                        <!-- Información de página -->
                                        <div class="flex items-center space-x-2 bg-white border-2 border-gray-200 rounded-lg px-4 py-2">
                                            <i class="bi bi-file-earmark-text text-gray-600"></i>
                                            <span id="page-info" class="text-sm font-medium text-gray-700">Página 1 de 1</span>
                                        </div>
                                        
                                        <!-- Botón siguiente -->
                                        <button id="next-page" class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border-2 border-gray-200 rounded-lg hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-200 focus:border-blue-500 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-white disabled:hover:border-gray-200 transition-all duration-200">
                                            <span class="hidden sm:inline">Siguiente</span>
                                            <i class="bi bi-chevron-right ml-1"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Información adicional de paginación -->
                                <div class="mt-3 flex items-center justify-between text-xs text-gray-500">
                                    <div class="flex items-center space-x-4">
                                        <span class="flex items-center space-x-1">
                                            <i class="bi bi-info-circle"></i>
                                            <span>Total: <span id="total-permissions-info">0</span> permisos</span>
                                        </span>
                                        <span class="flex items-center space-x-1">
                                            <i class="bi bi-check-square"></i>
                                            <span>Seleccionados: <span id="selected-permissions-info">0</span></span>
                                        </span>
                                    </div>
                                    <div class="flex items-center space-x-1">
                                        <i class="bi bi-lightning-charge"></i>
                                        <span>Página <span id="current-page-number">1</span> de <span id="total-pages-number">1</span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Datos de permisos (ocultos, para JavaScript) -->
                        <div id="permissions-data" style="display: none;">
                            <?php if (isset($permissions) && !empty($permissions)): ?>
                        <?php 
                        // Usar el nuevo método del controlador
                        $roleController = new \App\Http\Controllers\RoleController();
                        $permissionsArray = $roleController->getAllPermissions();
                        
                        // Marcar permisos seleccionados si hay datos previos
                        $isSelected = isset($old['permissions']) ? $old['permissions'] : [];
                        foreach ($permissionsArray as &$permission) {
                            $permission['selected'] = in_array($permission['id'], $isSelected);
                        }
                        ?>
                                <script type="application/json"><?= json_encode($permissionsArray) ?></script>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Estado vacío cuando no hay permisos seleccionados -->
                        <div id="empty-state" class="mt-4 text-center text-gray-500 opacity-0 transition-opacity duration-200">
                            <i class="bi bi-checkbox text-2xl mb-2 block"></i>
                            <p class="text-sm font-medium">Selecciona permisos usando los checkboxes</p>
                            <p class="text-xs">Usa el checkbox maestro para seleccionar todos</p>
                        </div>
                    </div>

                        <!-- Panel de información mejorado -->
                        <div class="mt-6 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-4 border border-blue-100">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex items-start space-x-3">
                                    <div class="flex-shrink-0 w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center">
                                        <i class="bi bi-lightbulb text-yellow-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">Navegación rápida</p>
                                        <p class="text-xs text-gray-600 mt-0.5">
                                            <kbd class="px-1.5 py-0.5 text-xs bg-white border border-gray-300 rounded">Ctrl</kbd> + 
                                            <span class="mx-1">Click para seleccionar múltiples permisos</span>
                                        </p>
                                    </div>
                                </div>
                                <div id="permissions-counter" class="flex items-center space-x-2">
                                    <div class="bg-white rounded-full px-4 py-2 border-2 border-blue-200 shadow-sm">
                                        <div class="flex items-center text-sm font-semibold text-blue-700">
                                            <div class="w-2 h-2 bg-blue-500 rounded-full mr-2 animate-pulse"></div>
                                            <span id="selected-count">0</span>
                                            <span class="ml-1 text-gray-600">seleccionados</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Vista previa mejorada -->
                        <div id="permissions-preview" class="mt-6 hidden animate-in slide-in-from-top duration-300">
                            <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg border border-green-200 p-4">
                                <div class="flex items-center mb-3">
                                    <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center mr-2">
                                        <i class="bi bi-eye text-green-600 text-sm"></i>
                                    </div>
                                    <h4 class="text-sm font-semibold text-gray-800">
                                        Permisos Seleccionados
                                    </h4>
                                    <button type="button" id="toggle-preview" class="ml-auto text-gray-400 hover:text-gray-600">
                                        <i class="bi bi-chevron-up text-sm"></i>
                                    </button>
                                </div>
                                <div id="permissions-list" class="flex flex-wrap gap-2">
                                    <!-- Los permisos seleccionados aparecerán aquí como badges -->
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Indicador de estado al final -->
                <div id="permissions-status" class="mt-4 text-center opacity-0 transition-all duration-300">
                    <div class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-green-100 text-green-800">
                        <i class="bi bi-check-circle mr-2"></i>
                        <span id="status-text">Permisos configurados correctamente</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Botones de Acción -->
        <div class="mt-8 flex justify-end space-x-3 p-6">
            <a href="<?= url('/roles') ?>" 
               class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                <i class="bi bi-arrow-left mr-2"></i>
                Cancelar
            </a>
            <button type="submit" 
                    class="inline-flex items-center px-6 py-3 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                <i class="bi bi-person-badge mr-2"></i>
                Crear Rol
            </button>
        </div>
    </form>
</div>
<?php $this->stop(); ?>

<?php $this->start('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Inicializando formulario de creación de roles...');
    
    // FirenzeiSelect se inicializa automáticamente desde firenzei-select-init.js
    console.log('✅ FirenzeiSelect se inicializará automáticamente para elementos con clase firenzei-select');
    
    // Auto-generar código a partir del nombre
    const nombreInput = document.getElementById('nombre');
    const codigoInput = document.getElementById('codigo');
    
    if (nombreInput && codigoInput) {
        nombreInput.addEventListener('input', function() {
            if (!codigoInput.value) {
                const codigo = this.value
                    .toLowerCase()
                    .normalize('NFD')
                    .replace(/[^\w\s]/gi, '')
                    .replace(/\s+/g, '_')
                    .replace(/_+/g, '_')
                    .replace(/^_|_$/g, '');
                codigoInput.value = codigo;
            }
        });
        
        console.log('✅ Auto-generación de código activada');
    }
    
    // Sincronizar color picker con input de texto (versión mejorada)
    const colorInput = document.getElementById('color');
    const colorTextInput = document.getElementById('color-text');
    
    if (colorInput && colorTextInput) {
        // Función para actualizar el color de fondo del input de texto
        function updateTextBackgroundColor(color) {
            colorTextInput.style.backgroundColor = color;
            colorTextInput.style.color = getContrastColor(color);
        }
        
        // Función para obtener el color de contraste (blanco o negro)
        function getContrastColor(hexColor) {
            // Convertir hex a RGB
            const r = parseInt(hexColor.slice(1, 3), 16);
            const g = parseInt(hexColor.slice(3, 5), 16);
            const b = parseInt(hexColor.slice(5, 7), 16);
            
            // Calcular luminancia
            const luminance = (0.299 * r + 0.587 * g + 0.114 * b) / 255;
            
            // Retornar blanco o negro según la luminancia
            return luminance > 0.5 ? '#000000' : '#ffffff';
        }
        
        // Sincronizar color picker -> texto
        colorInput.addEventListener('input', function() {
            colorTextInput.value = this.value;
            updateTextBackgroundColor(this.value);
        });
        
        // Sincronizar texto -> color picker
        colorTextInput.addEventListener('input', function() {
            if (/^#[0-9A-Fa-f]{6}$/i.test(this.value)) {
                colorInput.value = this.value;
                updateTextBackgroundColor(this.value);
            }
        });
        
        // Aplicar color inicial
        updateTextBackgroundColor(colorInput.value);
        
        console.log('✅ Sincronización de colores con fondo dinámico activada');
    }
    
    // Función para forzar estilos en inputs normales (solución al problema de transparencia)
    function forceInputStyles() {
        const normalInputs = [
            'nombre', 'codigo', 'icono'
        ];
        
        normalInputs.forEach(inputId => {
            const input = document.getElementById(inputId);
            if (input) {
                // Aplicar estilos forzados
                input.style.setProperty('background-color', '#ffffff', 'important');
                input.style.setProperty('color', '#1f2937', 'important');
                input.style.setProperty('opacity', '1', 'important');
                
                // También aplicar al textarea
                const textarea = document.getElementById('descripcion');
                if (textarea) {
                    textarea.style.setProperty('background-color', '#ffffff', 'important');
                    textarea.style.setProperty('color', '#1f2937', 'important');
                    textarea.style.setProperty('opacity', '1', 'important');
                }
                
                console.log(`✅ Estilos forzados aplicados a ${inputId}`);
            }
        });
    }
    
    // Aplicar estilos inmediatamente
    forceInputStyles();
    
    // Aplicar estilos cuando el usuario escriba (por si acaso)
    const allInputs = document.querySelectorAll('input[type="text"], textarea');
    allInputs.forEach(input => {
        input.addEventListener('input', function() {
            this.style.setProperty('background-color', '#ffffff', 'important');
            this.style.setProperty('color', '#1f2937', 'important');
            this.style.setProperty('opacity', '1', 'important');
        });
        
        input.addEventListener('focus', function() {
            this.style.setProperty('background-color', '#ffffff', 'important');
            this.style.setProperty('color', '#111827', 'important');
            this.style.setProperty('opacity', '1', 'important');
        });
    });
    
    console.log('✅ Sistema de forzado de estilos para inputs activado');
    
    // Validación en tiempo real
    const form = document.querySelector('form');
    const inputs = form.querySelectorAll('input[required], select[required]');
    
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
        
        input.addEventListener('input', function() {
            if (this.classList.contains('border-red-500')) {
                validateField(this);
            }
        });
    });
    
    function validateField(field) {
        const value = field.value.trim();
        const isValid = field.checkValidity();
        
        // Remover clases anteriores
        field.classList.remove('border-red-500', 'border-green-500');
        
        if (value && !isValid) {
            field.classList.add('border-red-500');
        } else if (value && isValid) {
            field.classList.add('border-green-500');
        }
    }
    
    // Validación especial para código único
    const codigoField = document.getElementById('codigo');
    if (codigoField) {
        let codigoTimeout;
        codigoField.addEventListener('input', function() {
            clearTimeout(codigoTimeout);
            const codigo = this.value.trim();
            
            if (codigo) {
                codigoTimeout = setTimeout(() => {
                    // Aquí podrías hacer una validación AJAX para verificar si el código ya existe
                    // Por ahora solo validamos el formato
                    const isValidFormat = /^[a-z][a-z0-9_]*[a-z0-9]$/i.test(codigo);
                    
                    this.classList.remove('border-red-500', 'border-green-500');
                    if (!isValidFormat) {
                        this.classList.add('border-red-500');
                    } else {
                        this.classList.add('border-green-500');
                    }
                }, 500);
            }
        });
    }
    
    // Animación de envío del formulario
    form.addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split mr-2 animate-spin"></i>Creando Rol...';
        
        // Re-habilitar después de 10 segundos por si hay error
        setTimeout(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }, 10000);
    });
    
    // Configurar UX mejorada para permisos
    setupPermissionsUX();
    
    console.log('✅ Formulario de creación de roles inicializado correctamente');
    
    // Prevenir errores en textarea
    const descripcionTextarea = document.getElementById('descripcion');
    if (descripcionTextarea) {
        // Prevenir cualquier error relacionado con autocompletado o iterables
        descripcionTextarea.addEventListener('focus', function() {
            this.setAttribute('autocomplete', 'off');
            this.setAttribute('spellcheck', 'false');
        });
        
        // Prevenir errores de iteración
        descripcionTextarea.addEventListener('input', function() {
            // Forzar que el valor sea un string simple
            if (typeof this.value !== 'string') {
                this.value = String(this.value || '');
            }
        });
        
        console.log('✅ Protecciones del textarea activadas');
    }
    
    // FirenzeiSelect no se necesita aquí ya que usamos una tabla para permisos
});

// Configurar UX mejorada para permisos
function setupPermissionsUX() {
    console.log('🎨 Configurando UX mejorada para permisos...');
    
    // Esperar a que FirenzeiSelect se inicialice
    setTimeout(() => {
        const permissionsSelect = document.getElementById('permissions');
        if (!permissionsSelect) return;
        
        // Buscar la instancia de FirenzeiSelect
        const firenzeiInstance = permissionsSelect._firenzeiSelect;
        if (!firenzeiInstance) {
            console.log('⚠️ FirenzeiSelect aún no está inicializado, reintentando...');
            setTimeout(setupPermissionsUX, 500);
            return;
        }
        
        // Referencias a elementos
        const selectAllBtn = document.getElementById('select-all-permissions');
        const clearAllBtn = document.getElementById('clear-all-permissions');
        const counter = document.getElementById('selected-count');
        const preview = document.getElementById('permissions-preview');
        const permissionsList = document.getElementById('permissions-list');
        
        // Función para actualizar el contador
        function updateCounter() {
            const selectedItems = firenzeiInstance.getValue(true);
            const count = selectedItems.length;
            if (counter) counter.textContent = count;
            
            // Mostrar/ocultar preview basado en selecciones
            if (preview) {
                if (count > 0) {
                    preview.classList.remove('hidden');
                    updatePermissionsPreview(selectedItems);
                } else {
                    preview.classList.add('hidden');
                }
            }
        }
        
        // Función para actualizar la vista previa
        function updatePermissionsPreview(selectedItems) {
            if (!permissionsList) return;
            
            permissionsList.innerHTML = '';
            
            selectedItems.forEach(item => {
                const badge = document.createElement('span');
                badge.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 border border-blue-200';
                badge.innerHTML = `
                    <i class="bi bi-shield-check mr-1"></i>
                    ${item.label}
                `;
                permissionsList.appendChild(badge);
            });
        }
        
        // Botón "Seleccionar Todos"
        if (selectAllBtn) {
            selectAllBtn.addEventListener('click', function() {
                const allChoices = firenzeiInstance._store.choices;
                const allValues = allChoices.map(choice => choice.value).filter(value => value !== '');
                
                // Seleccionar todos los valores
                allValues.forEach(value => {
                    firenzeiInstance.setChoiceByValue(value);
                });
                
                updateCounter();
                
                // Feedback visual
                this.classList.add('bg-green-100', 'text-green-700');
                setTimeout(() => {
                    this.classList.remove('bg-green-100', 'text-green-700');
                }, 1000);
            });
        }
        
        // Botón "Limpiar"
        if (clearAllBtn) {
            clearAllBtn.addEventListener('click', function() {
                firenzeiInstance.removeActiveItems();
                updateCounter();
                
                // Feedback visual
                this.classList.add('bg-red-100', 'text-red-700');
                setTimeout(() => {
                    this.classList.remove('bg-red-100', 'text-red-700');
                }, 1000);
            });
        }
        
        // Escuchar cambios en las selecciones
        permissionsSelect.addEventListener('change', updateCounter);
        
        // Actualizar contador inicial
        updateCounter();
        
        console.log('✅ UX mejorada para permisos configurada correctamente');
    }, 1000);
}

// JavaScript optimizado para la tabla de permisos con checkboxes y paginación
document.addEventListener('DOMContentLoaded', function() {
    // Variables de paginación
    let currentPage = 1;
    let itemsPerPage = 5;
    let allPermissions = [];
    
    // Elementos del DOM
    const selectAllCheckbox = document.getElementById('select-all-permissions-checkbox');
    const selectAllVisibleCheckbox = document.getElementById('select-all-visible');
    const selectedCount = document.getElementById('selected-count');
    const selectedPermissionsCount = document.getElementById('selected-permissions-count');
    const totalPermissionsCount = document.getElementById('total-permissions-count');
    const permissionsList = document.getElementById('permissions-list');
    const previewContainer = document.getElementById('permissions-preview');
    const statusContainer = document.getElementById('permissions-status');
    const selectAllBtn = document.getElementById('select-all-permissions');
    const clearAllBtn = document.getElementById('clear-all-permissions');
    const emptyState = document.getElementById('empty-state');
    const permissionsTableBody = document.getElementById('permissions-table-body');
    const permissionsPerPage = document.getElementById('permissions-per-page');
    const prevPageBtn = document.getElementById('prev-page');
    const nextPageBtn = document.getElementById('next-page');
    const pageInfo = document.getElementById('page-info');
    
    // Cargar datos de permisos desde el JSON
    const permissionsDataScript = document.querySelector('#permissions-data script');
    console.log('🔍 Script de permisos encontrado:', !!permissionsDataScript);
    
    if (permissionsDataScript) {
        try {
            allPermissions = JSON.parse(permissionsDataScript.textContent);
            console.log('🔍 Permisos cargados:', allPermissions.length);
            console.log('🔍 Primeros 3 permisos:', allPermissions.slice(0, 3));
            
            // Analizar IDs de permisos
            const nullIds = allPermissions.filter(p => p.id === null || p.id === undefined);
            const validIds = allPermissions.filter(p => p.id !== null && p.id !== undefined);
            
            console.log('🔍 Permisos con IDs válidos:', validIds.length);
            console.log('🔍 Permisos con IDs null/undefined:', nullIds.length);
            
            if (nullIds.length > 0) {
                console.log('🔍 Primeros permisos con IDs null:', nullIds.slice(0, 3).map(p => ({ 
                    name: p.name, 
                    id: p.id, 
                    code: p.code,
                    module: p.module 
                })));
            }
            
            if (validIds.length > 0) {
                console.log('🔍 Primeros permisos con IDs válidos:', validIds.slice(0, 3).map(p => ({ 
                    name: p.name, 
                    id: p.id, 
                    type: typeof p.id,
                    code: p.code 
                })));
            }
        } catch (error) {
            console.error('❌ Error parseando JSON de permisos:', error);
            console.log('🔍 Contenido del script:', permissionsDataScript.textContent.substring(0, 200) + '...');
        }
    } else {
        console.error('❌ No se encontró el script de permisos');
    }
    
    // Actualizar contador total de permisos
    totalPermissionsCount.textContent = allPermissions.length;

    // Función para renderizar la tabla con paginación
    function renderTable() {
        const startIndex = (currentPage - 1) * itemsPerPage;
        const endIndex = startIndex + itemsPerPage;
        const currentPagePermissions = allPermissions.slice(startIndex, endIndex);
        
        permissionsTableBody.innerHTML = currentPagePermissions.map(permission => `
            <tr class="hover:bg-gray-50 transition-colors duration-150">
                <td class="px-4 py-3">
                    <input type="checkbox" name="permissions[]" value="${permission.id}" 
                           class="permission-checkbox w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2"
                           data-module="${permission.module}"
                           ${permission.selected ? 'checked' : ''}>
                </td>
                <td class="px-4 py-3 text-sm">
                    ${permission.isFirstInModule ? `
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            <i class="bi bi-folder mr-1"></i>
                            ${permission.module.charAt(0).toUpperCase() + permission.module.slice(1).replace('_', ' ')}
                        </span>
                    ` : ''}
                </td>
                <td class="px-4 py-3 text-sm font-medium text-gray-900">
                    ${permission.name}
                </td>
                <td class="px-4 py-3 text-sm text-gray-500 font-mono">
                    ${permission.code}
                </td>
                <td class="px-4 py-3 text-sm text-gray-500">
                    ${permission.description}
                </td>
            </tr>
        `).join('');
        
        // Actualizar controles de paginación
        updatePaginationControls();
        
        // Agregar event listeners a los nuevos checkboxes
        addCheckboxEventListeners();
    }
    
    // Función para actualizar controles de paginación
    function updatePaginationControls() {
        const totalPages = Math.ceil(allPermissions.length / itemsPerPage);
        const selectedCount = allPermissions.filter(p => p.selected).length;
        
        // Actualizar información principal de página
        pageInfo.textContent = `Página ${currentPage} de ${totalPages}`;
        
        // Actualizar información adicional
        const totalPermissionsInfo = document.getElementById('total-permissions-info');
        const selectedPermissionsInfo = document.getElementById('selected-permissions-info');
        const currentPageNumber = document.getElementById('current-page-number');
        const totalPagesNumber = document.getElementById('total-pages-number');
        
        if (totalPermissionsInfo) totalPermissionsInfo.textContent = allPermissions.length;
        if (selectedPermissionsInfo) selectedPermissionsInfo.textContent = selectedCount;
        if (currentPageNumber) currentPageNumber.textContent = currentPage;
        if (totalPagesNumber) totalPagesNumber.textContent = totalPages;
        
        // Actualizar estados de botones
        prevPageBtn.disabled = currentPage === 1;
        nextPageBtn.disabled = currentPage === totalPages;
        
        // Actualizar estado del checkbox de seleccionar visibles
        updateSelectAllVisibleState();
    }
    
    // Función para actualizar estado del checkbox de seleccionar visibles
    function updateSelectAllVisibleState() {
        const visibleCheckboxes = document.querySelectorAll('.permission-checkbox');
        const visibleChecked = document.querySelectorAll('.permission-checkbox:checked');
        
        if (visibleChecked.length === 0) {
            selectAllVisibleCheckbox.indeterminate = false;
            selectAllVisibleCheckbox.checked = false;
        } else if (visibleChecked.length === visibleCheckboxes.length) {
            selectAllVisibleCheckbox.indeterminate = false;
            selectAllVisibleCheckbox.checked = true;
        } else {
            selectAllVisibleCheckbox.indeterminate = true;
            selectAllVisibleCheckbox.checked = false;
        }
    }

    // Función para actualizar contador y vista previa
    function updatePermissionsDisplay() {
        const selectedPermissions = allPermissions.filter(p => p.selected);
        // Filtrar solo permisos con IDs válidos para el contador
        const validSelectedPermissions = selectedPermissions.filter(permission => 
            permission && permission.id !== null && permission.id !== undefined
        ).map(permission => ({
            ...permission,
            id: parseInt(permission.id) // Convertir ID a entero
        }));
        const count = validSelectedPermissions.length;
        
        // Log informativo si se filtraron permisos
        if (selectedPermissions.length > validSelectedPermissions.length) {
            console.log(`🔍 Filtrados ${selectedPermissions.length - validSelectedPermissions.length} permisos con IDs inválidos`);
            console.log('🔍 IDs de permisos seleccionados:', selectedPermissions.map(p => ({ id: p.id, type: typeof p.id, name: p.name })));
        }
        
        selectedCount.textContent = count;
        selectedPermissionsCount.textContent = count;
        
        // Actualizar estado del checkbox maestro
        if (selectAllCheckbox) {
            if (count === 0) {
                selectAllCheckbox.indeterminate = false;
                selectAllCheckbox.checked = false;
            } else if (count === allPermissions.length) {
                selectAllCheckbox.indeterminate = false;
                selectAllCheckbox.checked = true;
            } else {
                selectAllCheckbox.indeterminate = true;
                selectAllCheckbox.checked = false;
            }
        }
        
        // Actualizar estado del checkbox de seleccionar visibles
        updateSelectAllVisibleState();
        
        // Mostrar/ocultar overlay de ayuda
        if (count === 0) {
            emptyState.style.opacity = '1';
        } else {
            emptyState.style.opacity = '0';
        }
        
        // Actualizar vista previa
    if (count > 0) {
        permissionsList.innerHTML = validSelectedPermissions.map((permission, index) => 
            `<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 border border-blue-200 hover:bg-blue-200 transition-colors duration-200">
                <i class="bi bi-shield-check mr-1"></i>
                <span class="flex-1">${permission.name} (${permission.code})</span>
                <button type="button" 
                        onclick="removePermissionByIndex(${index}, event)" 
                        class="ml-2 flex items-center justify-center w-4 h-4 text-blue-600 hover:text-red-600 hover:bg-red-100 rounded-full transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-200"
                        title="Quitar permiso">
                    <i class="bi bi-x text-xs font-bold"></i>
                </button>
            </span>`
        ).join('');
        
        previewContainer.classList.remove('hidden');
        statusContainer.style.opacity = '1';
    } else {
        previewContainer.classList.add('hidden');
        statusContainer.style.opacity = '0';
    }

        // Actualizar estados de botones
        if (selectAllBtn) {
            selectAllBtn.disabled = (count === allPermissions.length);
        }
        if (clearAllBtn) {
            clearAllBtn.disabled = (count === 0);
        }
    }

    // Función para agregar event listeners a los checkboxes
    function addCheckboxEventListeners() {
        const checkboxes = document.querySelectorAll('.permission-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const permission = allPermissions.find(p => parseInt(p.id) === parseInt(this.value));
                if (permission) {
                    permission.selected = this.checked;
                    updateInterface();
                }
            });
        });
    }
    
    // Event listener para checkbox maestro (seleccionar todos)
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            allPermissions.forEach(permission => {
                permission.selected = this.checked;
            });
            renderTable();
            updateInterface();
        });
    }
    
    // Event listener para checkbox de seleccionar visibles
    if (selectAllVisibleCheckbox) {
        selectAllVisibleCheckbox.addEventListener('change', function() {
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const currentPagePermissions = allPermissions.slice(startIndex, endIndex);
            
            currentPagePermissions.forEach(permission => {
                permission.selected = this.checked;
            });
            
            renderTable();
            updateInterface();
        });
    }
    
    // Función simple para actualizar la interfaz
    function updateInterface() {
        updatePermissionsDisplay();
        updateControlButtons();
    }
    
    // Función para actualizar el valor del input y la tabla
    function updateItemsPerPage(value) {
        // Validar rango (1-100)
        if (isNaN(value) || value < 1) {
            value = 1;
        } else if (value > 100) {
            value = 100;
        }
        
        permissionsPerPage.value = value;
        itemsPerPage = value;
        currentPage = 1;
        renderTable();
        updatePermissionsDisplay();
        updateControlButtons();
    }
    
    // Función para actualizar el estado de los botones de control
    function updateControlButtons() {
        const decreaseBtn = document.getElementById('decrease-per-page');
        const increaseBtn = document.getElementById('increase-per-page');
        const currentValue = parseInt(permissionsPerPage.value);
        
        if (decreaseBtn) {
            decreaseBtn.disabled = currentValue <= 1;
        }
        
        if (increaseBtn) {
            increaseBtn.disabled = currentValue >= 100;
        }
    }
    
    // Event listeners para los botones de control
    const decreaseBtn = document.getElementById('decrease-per-page');
    const increaseBtn = document.getElementById('increase-per-page');
    
    if (decreaseBtn) {
        decreaseBtn.addEventListener('click', function() {
            const currentValue = parseInt(permissionsPerPage.value);
            if (currentValue > 1) {
                updateItemsPerPage(currentValue - 1);
            }
        });
    }
    
    if (increaseBtn) {
        increaseBtn.addEventListener('click', function() {
            const currentValue = parseInt(permissionsPerPage.value);
            if (currentValue < 100) {
                updateItemsPerPage(currentValue + 1);
            }
        });
    }
    
    // Event listeners para paginación con input numérico
    if (permissionsPerPage) {
        // Validar y actualizar cuando cambie el valor
        permissionsPerPage.addEventListener('input', function() {
            let value = parseInt(this.value);
            updateItemsPerPage(value);
        });
        
        // También escuchar el evento 'change' para cuando se pierda el foco
        permissionsPerPage.addEventListener('change', function() {
            let value = parseInt(this.value);
            updateItemsPerPage(value);
        });
        
        // Prevenir entrada de caracteres no numéricos
        permissionsPerPage.addEventListener('keypress', function(e) {
            // Permitir: backspace, delete, tab, escape, enter
            if ([8, 9, 27, 13, 46].indexOf(e.keyCode) !== -1 ||
                // Permitir: Ctrl+A, Ctrl+C, Ctrl+V, Ctrl+X
                (e.keyCode === 65 && e.ctrlKey === true) ||
                (e.keyCode === 67 && e.ctrlKey === true) ||
                (e.keyCode === 86 && e.ctrlKey === true) ||
                (e.keyCode === 88 && e.ctrlKey === true)) {
                return;
            }
            // Asegurar que es un número y detener la tecla
            if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
                e.preventDefault();
            }
        });
    }
    
    if (prevPageBtn) {
        prevPageBtn.addEventListener('click', function() {
            if (currentPage > 1) {
                currentPage--;
                renderTable();
                updatePermissionsDisplay();
            }
        });
    }
    
    if (nextPageBtn) {
        nextPageBtn.addEventListener('click', function() {
            const totalPages = Math.ceil(allPermissions.length / itemsPerPage);
            if (currentPage < totalPages) {
                currentPage++;
                renderTable();
                updatePermissionsDisplay();
            }
        });
    }
    
    // Event listeners para botones de control
    if (selectAllBtn) {
        selectAllBtn.addEventListener('click', function() {
            allPermissions.forEach(permission => {
                permission.selected = true;
            });
            renderTable();
            updateInterface();
            
            // Feedback visual
            this.classList.add('bg-green-600');
            setTimeout(() => {
                this.classList.remove('bg-green-600');
            }, 1000);
        });
    }

    if (clearAllBtn) {
        clearAllBtn.addEventListener('click', function() {
            allPermissions.forEach(permission => {
                permission.selected = false;
            });
            renderTable();
            updateInterface();
            
            // Feedback visual
            this.classList.add('bg-red-600', 'text-white');
            setTimeout(() => {
                this.classList.remove('bg-red-600', 'text-white');
            }, 1000);
        });
    }

    // Función global para deseleccionar desde la vista previa
    // Función para remover un permiso específico por índice en la vista previa
    window.removePermissionByIndex = function(index, event = null) {
        console.log(`🔍 Intentando remover permiso en índice: ${index}`);
        
        // Obtener permisos seleccionados actuales
        const selectedPermissions = allPermissions.filter(p => p.selected);
        console.log(`🔍 Total permisos seleccionados: ${selectedPermissions.length}`);
        
        if (index >= 0 && index < selectedPermissions.length) {
            const permissionToRemove = selectedPermissions[index];
            console.log(`🔍 Permiso a remover:`, permissionToRemove);
            
            // Encontrar el permiso en allPermissions y deseleccionarlo
            const permissionInAll = allPermissions.find(p => 
                p.id === permissionToRemove.id && 
                p.name === permissionToRemove.name && 
                p.code === permissionToRemove.code
            );
            
            if (permissionInAll && permissionInAll.selected) {
                console.log(`🔍 Permiso encontrado en allPermissions, procediendo a remover...`);
                
                // Feedback visual inmediato en el botón si hay evento
                if (event) {
                    const button = event.target.closest('button');
                    if (button) {
                        button.classList.add('bg-red-500', 'text-white');
                        setTimeout(() => {
                            button.classList.remove('bg-red-500', 'text-white');
                        }, 200);
                    }
                }
                
                // Remover el permiso inmediatamente
                permissionInAll.selected = false;
                
                // Actualizar la tabla y la interfaz
                renderTable();
                updateInterface();
                
                console.log(`✅ Permiso removido: ${permissionInAll.name} (${permissionInAll.code})`);
            } else {
                console.warn(`⚠️ No se pudo encontrar el permiso en allPermissions`);
            }
        } else {
            console.warn(`⚠️ Índice inválido: ${index}`);
        }
    };

    // Función legacy para compatibilidad (mantener por si se usa en otros lugares)
    window.removePermissionById = function(permissionId, event = null) {
        console.log(`🔍 Intentando remover permiso con ID: ${permissionId}`);
        console.log(`🔍 Total permisos disponibles: ${allPermissions.length}`);
        
        // Validar que el ID no sea null o undefined
        if (!permissionId || permissionId === 'null' || permissionId === 'undefined') {
            console.warn(`⚠️ ID de permiso inválido: ${permissionId}`);
            return;
        }
        
        // Convertir permissionId a entero para comparación
        const searchId = parseInt(permissionId);
        console.log(`🔍 ID convertido a entero: ${searchId}`);
        
        // Buscar con comparación de enteros
        const permission = allPermissions.find(p => parseInt(p.id) === searchId);
        console.log(`🔍 Permiso encontrado:`, permission);
        
        if (permission && permission.selected) {
            console.log(`🔍 Permiso está seleccionado, procediendo a remover...`);
            
            // Feedback visual inmediato en el botón si hay evento
            if (event) {
                const button = event.target.closest('button');
                if (button) {
                    button.classList.add('bg-red-500', 'text-white');
                    setTimeout(() => {
                        button.classList.remove('bg-red-500', 'text-white');
                    }, 200);
                }
            }
            
            // Remover el permiso inmediatamente
            permission.selected = false;
            
            // Actualizar la tabla y la interfaz
            renderTable();
            updateInterface();
            
            console.log(`✅ Permiso removido: ${permission.name} (${permission.code})`);
        } else {
            console.warn(`⚠️ No se pudo remover permiso con ID: ${permissionId}`);
            console.warn(`⚠️ Permiso encontrado: ${!!permission}, Seleccionado: ${permission?.selected}`);
        }
    };
    
    // Función legacy para compatibilidad
    window.deselectPermission = function(value) {
        removePermissionById(value);
    };

    // Toggle para vista previa
    const togglePreview = document.getElementById('toggle-preview');
    if (togglePreview) {
        togglePreview.addEventListener('click', function() {
            const isHidden = previewContainer.classList.contains('hidden');
            if (isHidden) {
                previewContainer.classList.remove('hidden');
                this.innerHTML = '<i class="bi bi-chevron-up text-sm"></i>';
            } else {
                previewContainer.classList.add('hidden');
                this.innerHTML = '<i class="bi bi-chevron-down text-sm"></i>';
            }
        });
    }

    // Inicializar
    renderTable();
    updatePermissionsDisplay();
    updateControlButtons(); // Inicializar estado de los botones
    
    console.log('✅ Tabla de permisos con paginación y controles numéricos inicializada correctamente');
    });
</script>
<?php $this->stop() ?>

<?php $this->start('styles') ?>
<style>
/* Estilos CSS específicos para mejorar la UX */
select[multiple] option:checked {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%) !important;
    color: white !important;
    font-weight: 500;
}

select[multiple] optgroup {
    font-weight: 600;
    color: #374151;
    background-color: #f9fafb;
    padding: 8px 12px 4px;
    margin-top: 4px;
    border-bottom: 1px solid #e5e7eb;
}

select[multiple] option {
    padding: 8px 16px;
    border-radius: 4px;
    margin: 1px 4px;
    transition: all 0.2s ease;
}

select[multiple] option:hover {
    background-color: #dbeafe !important;
    color: #1d4ed8 !important;
}

/* Animaciones */
@keyframes animate-in {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-in {
    animation: animate-in 0.3s ease-out;
}

/* Estados responsivos */
@media (max-width: 640px) {
    select[multiple] {
        min-height: 200px;
    }
    
    .flex-col > .flex {
        flex-direction: column;
        align-items: stretch;
    }
}

/* Mejorar visibilidad del foco */
select[multiple]:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

/* Estado vacío */
select[multiple]:not(:focus) + #empty-state {
    opacity: 1;
}

select[multiple]:focus + #empty-state {
    opacity: 0;
}

/* Mejoras para el contador */
#permissions-counter .animate-pulse {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: .5;
    }
}

/* Transiciones suaves para botones */
button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* Mejoras para la vista previa */
#permissions-preview {
    transition: all 0.3s ease;
}

#permissions-preview.hidden {
    display: none;
}

/* Estilos para los elementos de la vista previa */
#permissions-preview .inline-flex {
    margin-bottom: 0.5rem;
    margin-right: 0.5rem;
}

/* Estilos para los botones de cerrar individuales */
#permissions-preview .inline-flex button {
    transition: all 0.2s ease;
}

#permissions-preview .inline-flex button:hover {
    transform: scale(1.1);
}

#permissions-preview .inline-flex button:active {
    transform: scale(0.95);
}

/* Animación para elementos que se remueven */
.permission-removing {
    animation: fadeOutScale 0.3s ease-out forwards;
}

@keyframes fadeOutScale {
    0% {
        opacity: 1;
        transform: scale(1);
    }
    100% {
        opacity: 0;
        transform: scale(0.8);
    }
}

/* Estilos específicos para el control numérico de paginación */
#permissions-per-page {
    width: 64px;
    height: 36px;
    background: transparent;
    border: none;
    font-size: 0.875rem;
    font-weight: 500;
    color: #374151;
    text-align: center;
    transition: all 0.2s ease;
}

#permissions-per-page:focus {
    outline: none;
    background-color: rgba(59, 130, 246, 0.05);
}

/* Estilos para los botones de control */
#decrease-per-page, #increase-per-page {
    width: 32px;
    height: 36px;
    background: transparent;
    border: none;
    border-radius: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    position: relative;
}

#decrease-per-page:hover, #increase-per-page:hover {
    background-color: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
}

#decrease-per-page:active, #increase-per-page:active {
    background-color: rgba(59, 130, 246, 0.2);
    transform: scale(0.95);
}

#decrease-per-page:disabled, #increase-per-page:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    background-color: transparent;
    color: #9ca3af;
}

/* Contenedor del control numérico */
#permissions-per-page:focus-within {
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

/* Ocultar las flechas del input numérico */
#permissions-per-page::-webkit-outer-spin-button,
#permissions-per-page::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

#permissions-per-page[type=number] {
    -moz-appearance: textfield;
}

/* Estilos para los botones de paginación */
#prev-page, #next-page {
    min-width: 100px;
    transition: all 0.2s ease;
}

#prev-page:hover:not(:disabled), #next-page:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

/* Estilos para la información de página */
#page-info {
    font-weight: 600;
    color: #1f2937;
}

/* Animaciones para los iconos */
.bi-list-ul, .bi-file-earmark-text, .bi-info-circle, .bi-check-square, .bi-lightning-charge {
    transition: color 0.2s ease;
}

.bi-list-ul:hover, .bi-file-earmark-text:hover, .bi-info-circle:hover, .bi-check-square:hover, .bi-lightning-charge:hover {
    color: #3b82f6;
}

/* Responsive para móviles */
@media (max-width: 640px) {
    #permissions-per-page {
        width: 56px;
        height: 32px;
        font-size: 0.75rem;
    }
    
    #decrease-per-page, #increase-per-page {
        width: 28px;
        height: 32px;
    }
    
    #prev-page, #next-page {
        min-width: 80px;
        padding: 0.375rem 0.75rem;
        height: 36px;
    }
    
    .flex.items-center.space-x-4 {
        flex-direction: column;
        align-items: flex-start;
        space-x: 0;
        gap: 0.5rem;
    }
}

/* Estilos específicos para corregir transparencia en inputs del formulario de roles */
input#nombre,
input#codigo,
input#icono,
textarea#descripcion {
    background-color: #ffffff !important;
    color: #1f2937 !important;
    opacity: 1 !important;
}

/* Placeholders en gris */
input#nombre::placeholder,
input#codigo::placeholder,
input#icono::placeholder,
textarea#descripcion::placeholder {
    color: #6b7280 !important; /* text-gray-500 - gris medio */
    opacity: 1 !important;
}

/* Asegurar que el texto sea negro cuando se escribe */
input#nombre:focus,
input#codigo:focus,
input#icono:focus,
textarea#descripcion:focus {
    background-color: #ffffff !important;
    color: #111827 !important; /* text-gray-900 - negro más oscuro en focus */
    opacity: 1 !important;
}

/* Texto negro cuando hay contenido */
input#nombre:not(:placeholder-shown),
input#codigo:not(:placeholder-shown),
input#icono:not(:placeholder-shown),
textarea#descripcion:not(:placeholder-shown) {
    color: #1f2937 !important; /* text-gray-800 - negro cuando hay texto */
}

/* Input de color sin padding para que cubra todo el área */
input#color {
    padding: 0 !important;
    border: none !important;
    border-radius: 0.5rem !important; /* rounded-lg */
    overflow: hidden !important;
}

/* Asegurar que el color cubra toda el área del input */
input#color::-webkit-color-swatch-wrapper {
    padding: 0 !important;
    margin: 0 !important;
}

input#color::-webkit-color-swatch {
    border: none !important;
    border-radius: 0.5rem !important;
    padding: 0 !important;
    margin: 0 !important;
    width: 100% !important;
    height: 100% !important;
}
</style>
<?php $this->stop() ?>


