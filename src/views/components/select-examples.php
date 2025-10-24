<?php
/**
 * Ejemplos de uso del componente Select genérico
 * Compatible con cualquier módulo del sistema
 */

use App\Helpers\SelectHelper;

// =============================================================================
// EJEMPLO 1: Select básico
// =============================================================================

$basicConfig = SelectHelper::createSelect('categoria', [
    ['value' => 'tecnologia', 'label' => 'Tecnología'],
    ['value' => 'negocios', 'label' => 'Negocios'],
    ['value' => 'salud', 'label' => 'Salud'],
    ['value' => 'educacion', 'label' => 'Educación']
], [
    'label' => 'Categoría',
    'placeholder' => 'Seleccionar categoría...',
    'required' => true
]);

// =============================================================================
// EJEMPLO 2: Select de estados
// =============================================================================

$statusConfig = SelectHelper::statusSelect('estado', [
    'id' => 'estado-select',
    'value' => 'activo',
    'clearable' => true,
    'help_text' => 'Selecciona el estado del elemento'
]);

// =============================================================================
// EJEMPLO 3: Select de roles
// =============================================================================

$roleConfig = SelectHelper::roleSelect('rol', [
    'id' => 'rol-select',
    'required' => true,
    'error' => null
]);

// =============================================================================
// EJEMPLO 4: Select de categorías con búsqueda
// =============================================================================

$categoryConfig = SelectHelper::categorySelect('categoria', [
    'id' => 'categoria-select',
    'searchable' => true,
    'allow_create' => true,
    'help_text' => 'Puedes buscar una categoría existente o crear una nueva'
]);

// =============================================================================
// EJEMPLO 5: Select múltiple
// =============================================================================

$multipleConfig = SelectHelper::multipleSelect('etiquetas', [
    ['value' => 'importante', 'label' => 'Importante'],
    ['value' => 'urgente', 'label' => 'Urgente'],
    ['value' => 'revision', 'label' => 'Revisión'],
    ['value' => 'publicado', 'label' => 'Publicado'],
    ['value' => 'borrador', 'label' => 'Borrador']
], [
    'id' => 'etiquetas-select',
    'label' => 'Etiquetas',
    'placeholder' => 'Seleccionar etiquetas...',
    'help_text' => 'Puedes seleccionar múltiples etiquetas'
]);

// =============================================================================
// EJEMPLO 6: Select con opciones agrupadas
// =============================================================================

$groupedConfig = SelectHelper::groupedSelect('departamento', [
    'Desarrollo' => [
        ['value' => 'frontend', 'label' => 'Frontend'],
        ['value' => 'backend', 'label' => 'Backend'],
        ['value' => 'fullstack', 'label' => 'Full Stack']
    ],
    'Diseño' => [
        ['value' => 'ui', 'label' => 'UI/UX'],
        ['value' => 'grafico', 'label' => 'Gráfico'],
        ['value' => 'web', 'label' => 'Web']
    ],
    'Marketing' => [
        ['value' => 'digital', 'label' => 'Digital'],
        ['value' => 'contenido', 'label' => 'Contenido'],
        ['value' => 'social', 'label' => 'Social Media']
    ]
], [
    'id' => 'departamento-select',
    'label' => 'Departamento',
    'placeholder' => 'Seleccionar departamento...'
]);

// =============================================================================
// EJEMPLO 7: Select de países con búsqueda
// =============================================================================

$countryConfig = SelectHelper::countrySelect('pais', [
    'id' => 'pais-select',
    'searchable' => true,
    'required' => true,
    'value' => 'ES'
]);

// =============================================================================
// EJEMPLO 8: Select de géneros
// =============================================================================

$genderConfig = SelectHelper::genderSelect('genero', [
    'id' => 'genero-select',
    'placeholder' => 'Seleccionar género...'
]);

// =============================================================================
// EJEMPLO 9: Select de prioridades
// =============================================================================

$priorityConfig = SelectHelper::prioritySelect('prioridad', [
    'id' => 'prioridad-select',
    'value' => 'media',
    'required' => true
]);

// =============================================================================
// EJEMPLO 10: Select de años
// =============================================================================

$yearConfig = SelectHelper::yearSelect('año', 2020, 2030, [
    'id' => 'año-select',
    'label' => 'Año',
    'value' => date('Y'),
    'required' => true
]);

// =============================================================================
// EJEMPLO 11: Select de meses
// =============================================================================

$monthConfig = SelectHelper::monthSelect('mes', [
    'id' => 'mes-select',
    'value' => date('n'),
    'required' => true
]);

// =============================================================================
// EJEMPLO 12: Select con validación personalizada
// =============================================================================

$validatedConfig = SelectHelper::validatedSelect('tipo_usuario', [
    ['value' => 'cliente', 'label' => 'Cliente'],
    ['value' => 'proveedor', 'label' => 'Proveedor'],
    ['value' => 'empleado', 'label' => 'Empleado']
], [
    'required' => true,
    'min_selections' => 1,
    'max_selections' => 3
], [
    'id' => 'tipo-usuario-select',
    'label' => 'Tipo de Usuario',
    'multiple' => true,
    'help_text' => 'Selecciona entre 1 y 3 tipos de usuario'
]);

// =============================================================================
// EJEMPLO 13: Select con tema personalizado
// =============================================================================

$themedConfig = SelectHelper::themedSelect('tema', [
    ['value' => 'claro', 'label' => 'Claro'],
    ['value' => 'oscuro', 'label' => 'Oscuro'],
    ['value' => 'auto', 'label' => 'Automático']
], 'outlined', 'success', [
    'id' => 'tema-select',
    'label' => 'Tema',
    'value' => 'auto'
]);

// =============================================================================
// EJEMPLO 14: Select con AJAX (simulado)
// =============================================================================

$ajaxConfig = SelectHelper::ajaxSelect('usuario', '/api/users/search', [
    'id' => 'usuario-select',
    'label' => 'Usuario',
    'placeholder' => 'Buscar usuario...',
    'help_text' => 'Escribe para buscar usuarios'
]);

// =============================================================================
// EJEMPLO 15: Select de rangos de precio
// =============================================================================

$priceConfig = SelectHelper::priceRangeSelect('rango_precio', [
    'id' => 'precio-select',
    'label' => 'Rango de Precio',
    'placeholder' => 'Seleccionar rango...'
]);

// =============================================================================
// OPCIONES DEL COMPONENTE
// =============================================================================

$selectOptions = SelectHelper::createOptions([
    'base_url' => '/ejemplo',
    'ajax_url' => '/api/ejemplo'
]);

?>

<!-- ============================================================================= -->
<!-- EJEMPLOS DE USO -->
<!-- ============================================================================= -->

<div class="space-y-8 p-6 max-w-4xl mx-auto">
    
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Componente Select Genérico</h1>
        <p class="text-lg text-gray-600">Ejemplos de uso del componente Select totalmente reutilizable</p>
    </div>
    
    <!-- Ejemplo 1: Select básico -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">1. Select Básico</h2>
        <?php 
        $config = $basicConfig;
        include 'select.php'; 
        ?>
    </div>

    <!-- Ejemplo 2: Select de estados -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">2. Select de Estados</h2>
        <?php 
        $config = $statusConfig;
        include 'select.php'; 
        ?>
    </div>

    <!-- Ejemplo 3: Select de roles -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">3. Select de Roles</h2>
        <?php 
        $config = $roleConfig;
        include 'select.php'; 
        ?>
    </div>

    <!-- Ejemplo 4: Select con búsqueda y creación -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">4. Select con Búsqueda y Creación</h2>
        <?php 
        $config = $categoryConfig;
        include 'select.php'; 
        ?>
    </div>

    <!-- Ejemplo 5: Select múltiple -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">5. Select Múltiple</h2>
        <?php 
        $config = $multipleConfig;
        include 'select.php'; 
        ?>
    </div>

    <!-- Ejemplo 6: Select con opciones agrupadas -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">6. Select con Opciones Agrupadas</h2>
        <?php 
        $config = $groupedConfig;
        include 'select.php'; 
        ?>
    </div>

    <!-- Ejemplo 7: Select de países -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">7. Select de Países</h2>
        <?php 
        $config = $countryConfig;
        include 'select.php'; 
        ?>
    </div>

    <!-- Ejemplo 8: Select de géneros -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">8. Select de Géneros</h2>
        <?php 
        $config = $genderConfig;
        include 'select.php'; 
        ?>
    </div>

    <!-- Ejemplo 9: Select de prioridades -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">9. Select de Prioridades</h2>
        <?php 
        $config = $priorityConfig;
        include 'select.php'; 
        ?>
    </div>

    <!-- Ejemplo 10: Select de años -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">10. Select de Años</h2>
        <?php 
        $config = $yearConfig;
        include 'select.php'; 
        ?>
    </div>

    <!-- Ejemplo 11: Select de meses -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">11. Select de Meses</h2>
        <?php 
        $config = $monthConfig;
        include 'select.php'; 
        ?>
    </div>

    <!-- Ejemplo 12: Select con validación -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">12. Select con Validación</h2>
        <?php 
        $config = $validatedConfig;
        include 'select.php'; 
        ?>
    </div>

    <!-- Ejemplo 13: Select con tema personalizado -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">13. Select con Tema Personalizado</h2>
        <?php 
        $config = $themedConfig;
        include 'select.php'; 
        ?>
    </div>

    <!-- Ejemplo 14: Select con AJAX -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">14. Select con AJAX</h2>
        <?php 
        $config = $ajaxConfig;
        include 'select.php'; 
        ?>
    </div>

    <!-- Ejemplo 15: Select de rangos de precio -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">15. Select de Rangos de Precio</h2>
        <?php 
        $config = $priceConfig;
        include 'select.php'; 
        ?>
    </div>

    <!-- Ejemplo 16: Select con error -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">16. Select con Error</h2>
        <?php 
        $config = SelectHelper::createSelect('ejemplo_error', [
            ['value' => 'opcion1', 'label' => 'Opción 1'],
            ['value' => 'opcion2', 'label' => 'Opción 2']
        ], [
            'id' => 'error-select',
            'label' => 'Select con Error',
            'error' => 'Este campo es requerido',
            'required' => true
        ]);
        include 'select.php'; 
        ?>
    </div>

    <!-- Ejemplo 17: Select con éxito -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">17. Select con Éxito</h2>
        <?php 
        $config = SelectHelper::createSelect('ejemplo_success', [
            ['value' => 'opcion1', 'label' => 'Opción 1'],
            ['value' => 'opcion2', 'label' => 'Opción 2']
        ], [
            'id' => 'success-select',
            'label' => 'Select con Éxito',
            'success' => 'Selección válida',
            'value' => 'opcion1'
        ]);
        include 'select.php'; 
        ?>
    </div>

    <!-- Ejemplo 18: Select deshabilitado -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">18. Select Deshabilitado</h2>
        <?php 
        $config = SelectHelper::createSelect('ejemplo_disabled', [
            ['value' => 'opcion1', 'label' => 'Opción 1'],
            ['value' => 'opcion2', 'label' => 'Opción 2']
        ], [
            'id' => 'disabled-select',
            'label' => 'Select Deshabilitado',
            'disabled' => true,
            'value' => 'opcion1',
            'help_text' => 'Este select está deshabilitado'
        ]);
        include 'select.php'; 
        ?>
    </div>

    <!-- Ejemplo 19: Select de diferentes tamaños -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">19. Selects de Diferentes Tamaños</h2>
        
        <div class="space-y-4">
            <div>
                <h3 class="text-sm font-medium text-gray-700 mb-2">Tamaño Pequeño (sm)</h3>
                <?php 
                $config = SelectHelper::createSelect('size_sm', [
                    ['value' => 'opcion1', 'label' => 'Opción 1'],
                    ['value' => 'opcion2', 'label' => 'Opción 2']
                ], [
                    'id' => 'size-sm-select',
                    'label' => 'Select Pequeño',
                    'size' => 'sm'
                ]);
                include 'select.php'; 
                ?>
            </div>
            
            <div>
                <h3 class="text-sm font-medium text-gray-700 mb-2">Tamaño Normal (default)</h3>
                <?php 
                $config = SelectHelper::createSelect('size_default', [
                    ['value' => 'opcion1', 'label' => 'Opción 1'],
                    ['value' => 'opcion2', 'label' => 'Opción 2']
                ], [
                    'id' => 'size-default-select',
                    'label' => 'Select Normal',
                    'size' => 'default'
                ]);
                include 'select.php'; 
                ?>
            </div>
            
            <div>
                <h3 class="text-sm font-medium text-gray-700 mb-2">Tamaño Grande (lg)</h3>
                <?php 
                $config = SelectHelper::createSelect('size_lg', [
                    ['value' => 'opcion1', 'label' => 'Opción 1'],
                    ['value' => 'opcion2', 'label' => 'Opción 2']
                ], [
                    'id' => 'size-lg-select',
                    'label' => 'Select Grande',
                    'size' => 'lg'
                ]);
                include 'select.php'; 
                ?>
            </div>
        </div>
    </div>

    <!-- Ejemplo 20: Select con diferentes variantes -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">20. Selects con Diferentes Variantes</h2>
        
        <div class="space-y-4">
            <div>
                <h3 class="text-sm font-medium text-gray-700 mb-2">Variante Default</h3>
                <?php 
                $config = SelectHelper::themedSelect('variant_default', [
                    ['value' => 'opcion1', 'label' => 'Opción 1'],
                    ['value' => 'opcion2', 'label' => 'Opción 2']
                ], 'default', 'primary', [
                    'id' => 'variant-default-select',
                    'label' => 'Select Default'
                ]);
                include 'select.php'; 
                ?>
            </div>
            
            <div>
                <h3 class="text-sm font-medium text-gray-700 mb-2">Variante Outlined</h3>
                <?php 
                $config = SelectHelper::themedSelect('variant_outlined', [
                    ['value' => 'opcion1', 'label' => 'Opción 1'],
                    ['value' => 'opcion2', 'label' => 'Opción 2']
                ], 'outlined', 'primary', [
                    'id' => 'variant-outlined-select',
                    'label' => 'Select Outlined'
                ]);
                include 'select.php'; 
                ?>
            </div>
            
            <div>
                <h3 class="text-sm font-medium text-gray-700 mb-2">Variante Filled</h3>
                <?php 
                $config = SelectHelper::themedSelect('variant_filled', [
                    ['value' => 'opcion1', 'label' => 'Opción 1'],
                    ['value' => 'opcion2', 'label' => 'Opción 2']
                ], 'filled', 'primary', [
                    'id' => 'variant-filled-select',
                    'label' => 'Select Filled'
                ]);
                include 'select.php'; 
                ?>
            </div>
        </div>
    </div>

</div>

<!-- JavaScript para los ejemplos -->
<script>
// Funciones de ejemplo para los callbacks
function onSelectChange_categoria(value, element) {
    console.log('Categoría cambiada a:', value);
    // Tu lógica aquí
}

function onSelectFocus_estado(element) {
    console.log('Focus en select de estado');
    // Tu lógica aquí
}

function onSelectBlur_rol(element) {
    console.log('Blur en select de rol');
    // Tu lógica aquí
}

// Función para mostrar alertas
function showAlert(type, message) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: type,
            title: type === 'error' ? 'Error' : 'Éxito',
            text: message,
            confirmButtonText: 'Entendido'
        });
    } else {
        alert(message);
    }
}

// Función para validar formularios
function validateForm() {
    const selects = document.querySelectorAll('.select-component select[required]');
    let isValid = true;
    
    selects.forEach(select => {
        if (!select.value) {
            isValid = false;
            select.classList.add('border-red-500');
        } else {
            select.classList.remove('border-red-500');
        }
    });
    
    if (!isValid) {
        showAlert('error', 'Por favor, completa todos los campos requeridos.');
    }
    
    return isValid;
}
</script>
