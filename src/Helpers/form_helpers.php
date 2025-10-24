<?php

/**
 * Form Helpers
 * Helpers para crear formularios con estilos de Tailwind CSS
 */

// Importar la clase Select
require_once __DIR__ . '/Select/TailwindSelect.php';

/**
 * Crear un select con la clase TailwindSelect
 * 
 * @param string $name Nombre del campo
 * @param array $options Opciones del select
 * @param string $selectedValue Valor seleccionado
 * @param string $label Etiqueta del campo
 * @param string $variant Variante de estilo
 * @param string $size Tamaño del select
 * @param bool $required Si es requerido
 * @param string|null $errorMessage Mensaje de error
 * @return TailwindSelect
 */
function select_field(
    string $name,
    array $options = [],
    string $selectedValue = '',
    string $label = '',
    string $variant = 'default',
    string $size = 'md',
    bool $required = false,
    ?string $errorMessage = null
): TailwindSelect {
    return new TailwindSelect(
        name: $name,
        options: $options,
        selectedValue: $selectedValue,
        label: $label,
        variant: $variant,
        size: $size,
        required: $required,
        errorMessage: $errorMessage
    );
}

/**
 * Crear un select básico
 * 
 * @param string $name
 * @param array $options
 * @param string $selectedValue
 * @param string $label
 * @return TailwindSelect
 */
function select_basic(string $name, array $options, string $selectedValue = '', string $label = ''): TailwindSelect
{
    return TailwindSelect::create($name, $options, $selectedValue)
        ->setLabel($label);
}

/**
 * Crear un select moderno
 * 
 * @param string $name
 * @param array $options
 * @param string $selectedValue
 * @param string $label
 * @return TailwindSelect
 */
function select_modern(string $name, array $options, string $selectedValue = '', string $label = ''): TailwindSelect
{
    return TailwindSelect::create($name, $options, $selectedValue)
        ->setLabel($label)
        ->setVariant('modern');
}

/**
 * Crear un select con gradiente
 * 
 * @param string $name
 * @param array $options
 * @param string $selectedValue
 * @param string $label
 * @return TailwindSelect
 */
function select_gradient(string $name, array $options, string $selectedValue = '', string $label = ''): TailwindSelect
{
    return TailwindSelect::create($name, $options, $selectedValue)
        ->setLabel($label)
        ->setVariant('gradient');
}

/**
 * Crear un select con error
 * 
 * @param string $name
 * @param array $options
 * @param string $selectedValue
 * @param string $label
 * @param string $errorMessage
 * @return TailwindSelect
 */
function select_error(string $name, array $options, string $selectedValue = '', string $label = '', string $errorMessage = ''): TailwindSelect
{
    return TailwindSelect::create($name, $options, $selectedValue)
        ->setLabel($label)
        ->setVariant('error')
        ->setErrorMessage($errorMessage);
}

/**
 * Crear un select deshabilitado
 * 
 * @param string $name
 * @param array $options
 * @param string $selectedValue
 * @param string $label
 * @return TailwindSelect
 */
function select_disabled(string $name, array $options, string $selectedValue = '', string $label = ''): TailwindSelect
{
    return TailwindSelect::create($name, $options, $selectedValue)
        ->setLabel($label)
        ->setVariant('disabled')
        ->setDisabled(true);
}

/**
 * Crear un campo de entrada básico
 * 
 * @param string $type Tipo de input
 * @param string $name Nombre del campo
 * @param string $value Valor del campo
 * @param string $label Etiqueta
 * @param array $attributes Atributos adicionales
 * @return string
 */
function input_field(string $type, string $name, string $value = '', string $label = '', array $attributes = []): string
{
    $id = $attributes['id'] ?? $name . '_' . uniqid();
    $required = $attributes['required'] ?? false;
    $placeholder = $attributes['placeholder'] ?? '';
    $class = $attributes['class'] ?? 'w-full px-4 py-3 border-2 border-gray-200 rounded-lg text-base transition-all duration-300 bg-white bg-opacity-90 focus:outline-none focus:border-blue-600 focus:shadow-lg focus:shadow-blue-600 focus:shadow-opacity-10';
    
    $labelHtml = '';
    if ($label) {
        $labelHtml = sprintf(
            '<label for="%s" class="block mb-2 font-medium text-gray-700 text-sm">%s%s</label>',
            $id,
            htmlspecialchars($label, ENT_QUOTES, 'UTF-8'),
            $required ? ' <span class="text-red-500">*</span>' : ''
        );
    }
    
    $inputAttrs = [
        'type' => $type,
        'name' => $name,
        'id' => $id,
        'value' => htmlspecialchars($value, ENT_QUOTES, 'UTF-8'),
        'class' => $class,
        'placeholder' => $placeholder
    ];
    
    if ($required) {
        $inputAttrs['required'] = 'required';
    }
    
    // Agregar atributos adicionales
    foreach ($attributes as $key => $val) {
        if (!in_array($key, ['id', 'class', 'placeholder', 'required'])) {
            $inputAttrs[$key] = $val;
        }
    }
    
    $attrsString = implode(' ', array_map(
        fn($key, $value) => sprintf('%s="%s"', $key, htmlspecialchars($value, ENT_QUOTES, 'UTF-8')),
        array_keys($inputAttrs),
        array_values($inputAttrs)
    ));
    
    return sprintf(
        '<div class="mb-5">%s<input %s></div>',
        $labelHtml,
        $attrsString
    );
}

/**
 * Crear un campo de texto
 */
function text_field(string $name, string $value = '', string $label = '', array $attributes = []): string
{
    return input_field('text', $name, $value, $label, $attributes);
}

/**
 * Crear un campo de email
 */
function email_field(string $name, string $value = '', string $label = '', array $attributes = []): string
{
    return input_field('email', $name, $value, $label, $attributes);
}

/**
 * Crear un campo de contraseña
 */
function password_field(string $name, string $value = '', string $label = '', array $attributes = []): string
{
    return input_field('password', $name, $value, $label, $attributes);
}

/**
 * Crear un campo de teléfono
 */
function tel_field(string $name, string $value = '', string $label = '', array $attributes = []): string
{
    return input_field('tel', $name, $value, $label, $attributes);
}

/**
 * Crear un campo de fecha
 */
function date_field(string $name, string $value = '', string $label = '', array $attributes = []): string
{
    return input_field('date', $name, $value, $label, $attributes);
}

/**
 * Crear un checkbox personalizado
 * 
 * @param string $name
 * @param string $value
 * @param string $label
 * @param bool $checked
 * @param array $attributes
 * @return string
 */
function checkbox_field(string $name, string $value, string $label, bool $checked = false, array $attributes = []): string
{
    $id = $attributes['id'] ?? $name . '_' . uniqid();
    $errorClass = $attributes['error'] ? 'error' : '';
    
    $checkboxAttrs = [
        'type' => 'checkbox',
        'name' => $name,
        'id' => $id,
        'value' => htmlspecialchars($value, ENT_QUOTES, 'UTF-8')
    ];
    
    if ($checked) {
        $checkboxAttrs['checked'] = 'checked';
    }
    
    foreach ($attributes as $key => $val) {
        if (!in_array($key, ['id', 'error'])) {
            $checkboxAttrs[$key] = $val;
        }
    }
    
    $attrsString = implode(' ', array_map(
        fn($key, $value) => sprintf('%s="%s"', $key, htmlspecialchars($value, ENT_QUOTES, 'UTF-8')),
        array_keys($checkboxAttrs),
        array_values($checkboxAttrs)
    ));
    
    return sprintf(
        '<div class="custom-checkbox %s mb-4">
            <label>
                <input %s>
                <span class="checkmark"></span>
                %s
            </label>
        </div>',
        $errorClass,
        $attrsString,
        htmlspecialchars($label, ENT_QUOTES, 'UTF-8')
    );
}

/**
 * Crear un radio button personalizado
 * 
 * @param string $name
 * @param string $value
 * @param string $label
 * @param bool $checked
 * @param array $attributes
 * @return string
 */
function radio_field(string $name, string $value, string $label, bool $checked = false, array $attributes = []): string
{
    $id = $attributes['id'] ?? $name . '_' . $value . '_' . uniqid();
    $errorClass = $attributes['error'] ? 'error' : '';
    
    $radioAttrs = [
        'type' => 'radio',
        'name' => $name,
        'id' => $id,
        'value' => htmlspecialchars($value, ENT_QUOTES, 'UTF-8')
    ];
    
    if ($checked) {
        $radioAttrs['checked'] = 'checked';
    }
    
    foreach ($attributes as $key => $val) {
        if (!in_array($key, ['id', 'error'])) {
            $radioAttrs[$key] = $val;
        }
    }
    
    $attrsString = implode(' ', array_map(
        fn($key, $value) => sprintf('%s="%s"', $key, htmlspecialchars($value, ENT_QUOTES, 'UTF-8')),
        array_keys($radioAttrs),
        array_values($radioAttrs)
    ));
    
    return sprintf(
        '<div class="custom-radio %s mb-4">
            <label>
                <input %s>
                <span class="radiomark"></span>
                %s
            </label>
        </div>',
        $errorClass,
        $attrsString,
        htmlspecialchars($label, ENT_QUOTES, 'UTF-8')
    );
}

/**
 * Crear un switch/toggle personalizado
 * 
 * @param string $name
 * @param string $label
 * @param bool $checked
 * @param array $attributes
 * @return string
 */
function switch_field(string $name, string $label, bool $checked = false, array $attributes = []): string
{
    $id = $attributes['id'] ?? $name . '_' . uniqid();
    
    $switchAttrs = [
        'type' => 'checkbox',
        'name' => $name,
        'id' => $id
    ];
    
    if ($checked) {
        $switchAttrs['checked'] = 'checked';
    }
    
    foreach ($attributes as $key => $val) {
        if ($key !== 'id') {
            $switchAttrs[$key] = $val;
        }
    }
    
    $attrsString = implode(' ', array_map(
        fn($key, $value) => sprintf('%s="%s"', $key, htmlspecialchars($value, ENT_QUOTES, 'UTF-8')),
        array_keys($switchAttrs),
        array_values($switchAttrs)
    ));
    
    return sprintf(
        '<div class="flex items-center gap-3 mb-4">
            <div class="custom-switch">
                <input %s>
                <span class="slider"></span>
            </div>
            <label for="%s" class="text-gray-700 cursor-pointer">%s</label>
        </div>',
        $attrsString,
        $id,
        htmlspecialchars($label, ENT_QUOTES, 'UTF-8')
    );
}

/**
 * Crear un textarea
 * 
 * @param string $name
 * @param string $value
 * @param string $label
 * @param array $attributes
 * @return string
 */
function textarea_field(string $name, string $value = '', string $label = '', array $attributes = []): string
{
    $id = $attributes['id'] ?? $name . '_' . uniqid();
    $required = $attributes['required'] ?? false;
    $placeholder = $attributes['placeholder'] ?? '';
    $rows = $attributes['rows'] ?? '4';
    $class = $attributes['class'] ?? 'w-full px-4 py-3 border-2 border-gray-200 rounded-lg text-base transition-all duration-300 bg-white bg-opacity-90 focus:outline-none focus:border-blue-600 focus:shadow-lg focus:shadow-blue-600 focus:shadow-opacity-10';
    
    $labelHtml = '';
    if ($label) {
        $labelHtml = sprintf(
            '<label for="%s" class="block mb-2 font-medium text-gray-700 text-sm">%s%s</label>',
            $id,
            htmlspecialchars($label, ENT_QUOTES, 'UTF-8'),
            $required ? ' <span class="text-red-500">*</span>' : ''
        );
    }
    
    $textareaAttrs = [
        'name' => $name,
        'id' => $id,
        'class' => $class,
        'placeholder' => $placeholder,
        'rows' => $rows
    ];
    
    if ($required) {
        $textareaAttrs['required'] = 'required';
    }
    
    foreach ($attributes as $key => $val) {
        if (!in_array($key, ['id', 'class', 'placeholder', 'rows', 'required'])) {
            $textareaAttrs[$key] = $val;
        }
    }
    
    $attrsString = implode(' ', array_map(
        fn($key, $value) => sprintf('%s="%s"', $key, htmlspecialchars($value, ENT_QUOTES, 'UTF-8')),
        array_keys($textareaAttrs),
        array_values($textareaAttrs)
    ));
    
    return sprintf(
        '<div class="mb-5">%s<textarea %s>%s</textarea></div>',
        $labelHtml,
        $attrsString,
        htmlspecialchars($value, ENT_QUOTES, 'UTF-8')
    );
}

/**
 * Crear un botón
 * 
 * @param string $type
 * @param string $text
 * @param array $attributes
 * @return string
 */
function button_field(string $type = 'submit', string $text = 'Enviar', array $attributes = []): string
{
    $class = $attributes['class'] ?? 'w-full py-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white border-none rounded-lg text-lg font-semibold cursor-pointer transition-all duration-300 hover:transform hover:-translate-y-0.5 hover:shadow-xl hover:shadow-blue-600 hover:shadow-opacity-30';
    
    $buttonAttrs = [
        'type' => $type,
        'class' => $class
    ];
    
    foreach ($attributes as $key => $val) {
        if ($key !== 'class') {
            $buttonAttrs[$key] = $val;
        }
    }
    
    $attrsString = implode(' ', array_map(
        fn($key, $value) => sprintf('%s="%s"', $key, htmlspecialchars($value, ENT_QUOTES, 'UTF-8')),
        array_keys($buttonAttrs),
        array_values($buttonAttrs)
    ));
    
    return sprintf(
        '<button %s>%s</button>',
        $attrsString,
        htmlspecialchars($text, ENT_QUOTES, 'UTF-8')
    );
}

/**
 * Crear un grupo de formulario con grid
 * 
 * @param array $fields Campos del formulario
 * @param string $gridClass Clase CSS para el grid
 * @return string
 */
function form_group(array $fields, string $gridClass = 'grid grid-cols-1 md:grid-cols-2 gap-5'): string
{
    return sprintf(
        '<div class="%s">%s</div>',
        $gridClass,
        implode('', $fields)
    );
}

/**
 * Crear un contenedor de formulario
 * 
 * @param string $content Contenido del formulario
 * @param array $attributes Atributos del form
 * @return string
 */
function form_container(string $content, array $attributes = []): string
{
    $defaultAttrs = [
        'method' => 'POST',
        'class' => 'space-y-6'
    ];
    
    $formAttrs = array_merge($defaultAttrs, $attributes);
    
    $attrsString = implode(' ', array_map(
        fn($key, $value) => sprintf('%s="%s"', $key, htmlspecialchars($value, ENT_QUOTES, 'UTF-8')),
        array_keys($formAttrs),
        array_values($formAttrs)
    ));
    
    return sprintf('<form %s>%s</form>', $attrsString, $content);
}

/**
 * Crear un grupo de radio buttons
 * 
 * @param string $name
 * @param array $options
 * @param string $selectedValue
 * @param string $label
 * @param array $attributes
 * @return string
 */
function radio_group(string $name, array $options, string $selectedValue = '', string $label = '', array $attributes = []): string
{
    $horizontal = $attributes['horizontal'] ?? false;
    $error = $attributes['error'] ?? false;
    
    $groupClass = 'radio-group ' . ($horizontal ? 'horizontal' : '');
    $labelHtml = $label ? sprintf('<label class="block text-sm font-medium text-gray-700 mb-3">%s</label>', htmlspecialchars($label, ENT_QUOTES, 'UTF-8')) : '';
    
    $radioButtons = '';
    foreach ($options as $value => $text) {
        $checked = ($value === $selectedValue);
        $radioButtons .= radio_field($name, $value, $text, $checked, ['error' => $error]);
    }
    
    return sprintf(
        '<div class="%s">
            %s
            %s
        </div>',
        $groupClass,
        $labelHtml,
        $radioButtons
    );
}

/**
 * Crear un grupo de checkboxes
 * 
 * @param string $name
 * @param array $options
 * @param array $selectedValues
 * @param string $label
 * @param array $attributes
 * @return string
 */
function checkbox_group(string $name, array $options, array $selectedValues = [], string $label = '', array $attributes = []): string
{
    $horizontal = $attributes['horizontal'] ?? false;
    $error = $attributes['error'] ?? false;
    
    $groupClass = 'checkbox-group ' . ($horizontal ? 'horizontal' : '');
    $labelHtml = $label ? sprintf('<label class="block text-sm font-medium text-gray-700 mb-3">%s</label>', htmlspecialchars($label, ENT_QUOTES, 'UTF-8')) : '';
    
    $checkboxes = '';
    foreach ($options as $value => $text) {
        $checked = in_array($value, $selectedValues);
        $checkboxes .= checkbox_field($name . '[]', $value, $text, $checked, ['error' => $error]);
    }
    
    return sprintf(
        '<div class="%s">
            %s
            %s
        </div>',
        $groupClass,
        $labelHtml,
        $checkboxes
    );
}

/**
 * Arrays de opciones comunes para selects
 */
function get_gender_options(): array
{
    return [
        '' => 'Seleccionar',
        'M' => 'Masculino',
        'F' => 'Femenino',
        'O' => 'Otro'
    ];
}

function get_civil_status_options(): array
{
    return [
        '' => 'Seleccionar',
        'soltero' => 'Soltero/a',
        'casado' => 'Casado/a',
        'divorciado' => 'Divorciado/a',
        'viudo' => 'Viudo/a',
        'union_libre' => 'Unión libre'
    ];
}

function get_priority_options(): array
{
    return [
        '' => 'Seleccionar prioridad',
        'low' => 'Baja',
        'medium' => 'Media',
        'high' => 'Alta'
    ];
}

function get_status_options(): array
{
    return [
        '' => 'Seleccionar estado',
        'active' => 'Activo',
        'inactive' => 'Inactivo',
        'pending' => 'Pendiente',
        'completed' => 'Completado'
    ];
}

function get_country_options(): array
{
    return [
        '' => 'Seleccionar país',
        'DO' => 'República Dominicana',
        'US' => 'Estados Unidos',
        'MX' => 'México',
        'AR' => 'Argentina',
        'BR' => 'Brasil',
        'CL' => 'Chile',
        'CO' => 'Colombia',
        'PE' => 'Perú',
        'ES' => 'España',
        'FR' => 'Francia',
        'DE' => 'Alemania',
        'IT' => 'Italia',
        'UK' => 'Reino Unido',
        'CA' => 'Canadá'
    ];
}

// Ejemplo de uso:
/*
// Select básico
echo select_basic('sexo', get_gender_options(), old('sexo'), 'Sexo');

// Select moderno
echo select_modern('estado_civil', get_civil_status_options(), old('estado_civil'), 'Estado Civil');

// Select con error
echo select_error('prioridad', get_priority_options(), old('prioridad'), 'Prioridad', 'Este campo es requerido');

// Campo de texto
echo text_field('nombre', old('nombre'), 'Nombre', ['required' => true]);

// Campo de email
echo email_field('email', old('email'), 'Correo Electrónico', ['required' => true]);

// Campo de contraseña
echo password_field('password', '', 'Contraseña', ['required' => true]);

// Campo de fecha
echo date_field('fecha_nac', old('fecha_nac'), 'Fecha de Nacimiento');

// Checkbox
echo checkbox_field('terms', '1', 'Acepto los términos y condiciones', old('terms'), ['required' => true]);

// Textarea
echo textarea_field('comentarios', old('comentarios'), 'Comentarios', ['rows' => '5']);

// Botón
echo button_field('submit', 'Enviar Formulario');

// Grupo de formulario
echo form_group([
    text_field('nombre', old('nombre'), 'Nombre'),
    text_field('apellido', old('apellido'), 'Apellido')
]);

// Contenedor de formulario
$content = text_field('nombre', old('nombre'), 'Nombre') . 
           email_field('email', old('email'), 'Email') . 
           button_field('submit', 'Enviar');

echo form_container($content, ['action' => '/submit', 'method' => 'POST']);
*/
