<?php
/**
 * Comparación entre Select tradicional y Select con Alpine.js
 * Muestra las diferencias y ventajas de cada enfoque
 */

use App\Helpers\SelectHelper;
?>

<div class="max-w-6xl mx-auto p-6 space-y-8">
    
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Comparación de Componentes Select</h1>
        <p class="text-lg text-gray-600">Select tradicional vs Select con Alpine.js</p>
    </div>
    
    <!-- Selectores de configuración -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Configuración de Prueba</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Tipo de select -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tipo de Select</label>
                <select id="select-type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="basic">Básico</option>
                    <option value="searchable">Con Búsqueda</option>
                    <option value="multiple">Múltiple</option>
                    <option value="grouped">Agrupado</option>
                </select>
            </div>
            
            <!-- Tema -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tema</label>
                <select id="select-theme" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="default">Default</option>
                    <option value="outlined">Outlined</option>
                    <option value="filled">Filled</option>
                    <option value="minimal">Minimal</option>
                </select>
            </div>
            
            <!-- Color -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Color</label>
                <select id="select-color" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="primary">Primary</option>
                    <option value="secondary">Secondary</option>
                    <option value="success">Success</option>
                    <option value="warning">Warning</option>
                    <option value="error">Error</option>
                </select>
            </div>
        </div>
    </div>
    
    <!-- Comparación lado a lado -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Select Tradicional -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-gray-900">Select Tradicional</h2>
                <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">Vanilla JS</span>
            </div>
            
            <div id="traditional-select-container">
                <?php
                $traditionalConfig = SelectHelper::createSelect('traditional_select', [
                    ['value' => 'opcion1', 'label' => 'Opción 1'],
                    ['value' => 'opcion2', 'label' => 'Opción 2'],
                    ['value' => 'opcion3', 'label' => 'Opción 3'],
                    ['value' => 'opcion4', 'label' => 'Opción 4'],
                    ['value' => 'opcion5', 'label' => 'Opción 5']
                ], [
                    'id' => 'traditional-select',
                    'label' => 'Select Tradicional',
                    'placeholder' => 'Seleccionar opción...',
                    'searchable' => true,
                    'clearable' => true,
                    'help_text' => 'Select tradicional con JavaScript vanilla'
                ]);
                
                $config = $traditionalConfig;
                include 'select.php';
                ?>
            </div>
            
            <!-- Características -->
            <div class="mt-6 p-4 bg-gray-50 rounded-md">
                <h3 class="text-sm font-medium text-gray-900 mb-2">Características:</h3>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li>✅ Renderizado del servidor</li>
                    <li>✅ JavaScript vanilla</li>
                    <li>✅ Compatible con formularios</li>
                    <li>✅ SEO friendly</li>
                    <li>✅ Menor tamaño de bundle</li>
                </ul>
            </div>
        </div>
        
        <!-- Select con Alpine.js -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-gray-900">Select con Alpine.js</h2>
                <span class="px-2 py-1 bg-purple-100 text-purple-800 text-xs font-medium rounded-full">Alpine.js</span>
            </div>
            
            <div id="alpine-select-container">
                <?php
                $alpineConfig = [
                    'id' => 'alpine-select',
                    'name' => 'alpine_select',
                    'label' => 'Select con Alpine.js',
                    'placeholder' => 'Seleccionar opción...',
                    'options' => [
                        ['value' => 'opcion1', 'label' => 'Opción 1'],
                        ['value' => 'opcion2', 'label' => 'Opción 2'],
                        ['value' => 'opcion3', 'label' => 'Opción 3'],
                        ['value' => 'opcion4', 'label' => 'Opción 4'],
                        ['value' => 'opcion5', 'label' => 'Opción 5']
                    ],
                    'searchable' => true,
                    'clearable' => true,
                    'help_text' => 'Select con Alpine.js para interactividad avanzada'
                ];
                
                $config = $alpineConfig;
                include 'select-alpine.php';
                ?>
            </div>
            
            <!-- Características -->
            <div class="mt-6 p-4 bg-gray-50 rounded-md">
                <h3 class="text-sm font-medium text-gray-900 mb-2">Características:</h3>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li>✅ Reactividad automática</li>
                    <li>✅ Transiciones suaves</li>
                    <li>✅ Estado reactivo</li>
                    <li>✅ Directivas declarativas</li>
                    <li>✅ Fácil de mantener</li>
                </ul>
            </div>
        </div>
    </div>
    
    <!-- Ejemplos avanzados -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Ejemplos Avanzados con Alpine.js</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Select con dependencias -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-3">Select con Dependencias</h3>
                <div x-data="dependentSelects()" class="space-y-4">
                    <!-- País -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">País</label>
                        <select x-model="selectedCountry" 
                                @change="loadCities()"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Seleccionar país...</option>
                            <option value="es">España</option>
                            <option value="mx">México</option>
                            <option value="ar">Argentina</option>
                        </select>
                    </div>
                    
                    <!-- Ciudad -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ciudad</label>
                        <select x-model="selectedCity"
                                :disabled="!selectedCountry || loading"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed">
                            <option value="">Seleccionar ciudad...</option>
                            <template x-for="city in cities" :key="city">
                                <option :value="city" x-text="city"></option>
                            </template>
                        </select>
                        <div x-show="loading" class="text-sm text-gray-500 mt-1">
                            Cargando ciudades...
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Select con validación en tiempo real -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-3">Select con Validación</h3>
                <div x-data="validatedSelect()" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email (requerido)</label>
                        <input type="email" 
                               x-model="email"
                               @input="validateEmail()"
                               class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2"
                               :class="emailValid ? 'border-green-500 focus:ring-green-500' : 'border-gray-300 focus:ring-blue-500'"
                               placeholder="tu@email.com">
                        <div x-show="emailError" x-text="emailError" class="text-sm text-red-600 mt-1"></div>
                        <div x-show="emailValid" class="text-sm text-green-600 mt-1 flex items-center">
                            <i class="bi bi-check-circle mr-1"></i>
                            Email válido
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Rol</label>
                        <select x-model="role" 
                                @change="validateRole()"
                                class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2"
                                :class="roleValid ? 'border-green-500 focus:ring-green-500' : 'border-gray-300 focus:ring-blue-500'">
                            <option value="">Seleccionar rol...</option>
                            <option value="admin">Administrador</option>
                            <option value="user">Usuario</option>
                            <option value="guest">Invitado</option>
                        </select>
                        <div x-show="roleError" x-text="roleError" class="text-sm text-red-600 mt-1"></div>
                    </div>
                    
                    <button @click="submitForm()"
                            :disabled="!emailValid || !roleValid"
                            class="w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed">
                        Enviar
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Código de ejemplo -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Código de Ejemplo</h2>
        
        <div class="space-y-4">
            <!-- Select tradicional -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Select Tradicional</h3>
                <pre class="bg-gray-100 p-4 rounded-md text-sm overflow-x-auto"><code>&lt;?php
use App\Helpers\SelectHelper;

$config = SelectHelper::createSelect('mi_campo', [
    ['value' => 'opcion1', 'label' => 'Opción 1'],
    ['value' => 'opcion2', 'label' => 'Opción 2']
], [
    'label' => 'Mi Campo',
    'searchable' => true,
    'clearable' => true
]);

include 'components/select.php';
?&gt;</code></pre>
            </div>
            
            <!-- Select con Alpine.js -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Select con Alpine.js</h3>
                <pre class="bg-gray-100 p-4 rounded-md text-sm overflow-x-auto"><code>&lt;div x-data="selectComponent" x-init="options = [{'value': 'opcion1', 'label': 'Opción 1'}]"&gt;
    &lt;button @click="toggle()" class="w-full px-3 py-2 border rounded-md"&gt;
        &lt;span x-text="selected ? selected.label : 'Seleccionar...'"&gt;&lt;/span&gt;
    &lt;/button&gt;
    
    &lt;div x-show="open" @click.away="open = false"&gt;
        &lt;template x-for="option in filteredOptions"&gt;
            &lt;button @click="select(option)" x-text="option.label"&gt;&lt;/button&gt;
        &lt;/template&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript para los ejemplos -->
<script>
// Función para selectores dependientes
function dependentSelects() {
    return {
        selectedCountry: '',
        selectedCity: '',
        cities: [],
        loading: false,
        
        loadCities() {
            this.loading = true;
            this.cities = [];
            this.selectedCity = '';
            
            // Simular carga de datos
            setTimeout(() => {
                const cityData = {
                    'es': ['Madrid', 'Barcelona', 'Valencia', 'Sevilla'],
                    'mx': ['Ciudad de México', 'Guadalajara', 'Monterrey', 'Puebla'],
                    'ar': ['Buenos Aires', 'Córdoba', 'Rosario', 'Mendoza']
                };
                
                this.cities = cityData[this.selectedCountry] || [];
                this.loading = false;
            }, 1000);
        }
    }
}

// Función para select con validación
function validatedSelect() {
    return {
        email: '',
        role: '',
        emailValid: false,
        roleValid: false,
        emailError: '',
        roleError: '',
        
        validateEmail() {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            this.emailValid = emailRegex.test(this.email);
            this.emailError = this.email && !this.emailValid ? 'Email no válido' : '';
        },
        
        validateRole() {
            this.roleValid = this.role !== '';
            this.roleError = !this.roleValid ? 'Debe seleccionar un rol' : '';
        },
        
        submitForm() {
            if (this.emailValid && this.roleValid) {
                alert('Formulario válido! Email: ' + this.email + ', Rol: ' + this.role);
            }
        }
    }
}

// Función para cambiar configuración de selects
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('select-type');
    const themeSelect = document.getElementById('select-theme');
    const colorSelect = document.getElementById('select-color');
    
    function updateSelects() {
        // Aquí podrías actualizar la configuración de los selects
        // basándose en los valores seleccionados
        console.log('Tipo:', typeSelect.value, 'Tema:', themeSelect.value, 'Color:', colorSelect.value);
    }
    
    [typeSelect, themeSelect, colorSelect].forEach(select => {
        select.addEventListener('change', updateSelects);
    });
});
</script>
