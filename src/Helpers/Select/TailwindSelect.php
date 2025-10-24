<?php

/**
 * Componente Select con estilos de Tailwind CSS
 * Compatible con PHP 8+
 */
class TailwindSelect
{
    private string $name;
    private string $id;
    private array $options;
    private string $selectedValue;
    private string $label;
    private array $attributes;
    private string $variant;
    private string $size;
    private bool $disabled;
    private bool $required;
    private ?string $errorMessage;

    public function __construct(
        string $name,
        array $options = [],
        string $selectedValue = '',
        string $label = '',
        string $id = '',
        string $variant = 'default',
        string $size = 'md',
        bool $disabled = false,
        bool $required = false,
        ?string $errorMessage = null,
        array $attributes = []
    ) {
        $this->name = $name;
        $this->id = $id ?: $name . '_' . uniqid();
        $this->options = $options;
        $this->selectedValue = $selectedValue;
        $this->label = $label;
        $this->variant = $variant;
        $this->size = $size;
        $this->disabled = $disabled;
        $this->required = $required;
        $this->errorMessage = $errorMessage;
        $this->attributes = $attributes;
    }

    public function setOptions(array $options): self
    {
        $this->options = $options;
        return $this;
    }

    public function setSelectedValue(string $value): self
    {
        $this->selectedValue = $value;
        return $this;
    }

    public function setLabel(string $label): self
    {
        $this->label = $label;
        return $this;
    }

    public function setVariant(string $variant): self
    {
        $this->variant = $variant;
        return $this;
    }

    public function setSize(string $size): self
    {
        $this->size = $size;
        return $this;
    }

    public function setDisabled(bool $disabled): self
    {
        $this->disabled = $disabled;
        return $this;
    }

    public function setRequired(bool $required): self
    {
        $this->required = $required;
        return $this;
    }

    public function setErrorMessage(?string $errorMessage): self
    {
        $this->errorMessage = $errorMessage;
        return $this;
    }

    public function addAttribute(string $key, string $value): self
    {
        $this->attributes[$key] = $value;
        return $this;
    }

    private function getVariantClasses(): string
    {
        return match ($this->variant) {
            'modern' => 'border-2 border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 hover:border-gray-300 transition-all duration-200',
            'gradient' => 'bg-gradient-to-r from-purple-500 to-pink-500 text-white border-0 shadow-lg focus:ring-4 focus:ring-purple-300 hover:from-purple-600 hover:to-pink-600 transition-all duration-300',
            'error' => 'border-2 border-red-300 focus:ring-2 focus:ring-red-500 focus:border-red-500',
            'disabled' => 'bg-gray-100 border-gray-300 cursor-not-allowed opacity-60',
            default => 'border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500',
        };
    }

    private function getSizeClasses(): string
    {
        return match ($this->size) {
            'sm' => 'px-2 py-1 text-sm rounded',
            'lg' => 'px-6 py-4 text-lg rounded-xl',
            default => 'px-4 py-3 rounded-lg',
        };
    }

    private function getLabelClasses(): string
    {
        $baseClasses = 'block font-medium mb-2';
        
        return match ($this->variant) {
            'gradient' => $baseClasses . ' text-white',
            'disabled' => $baseClasses . ' text-gray-400',
            'error' => $baseClasses . ' text-gray-700',
            default => $baseClasses . ' text-gray-700',
        } . match ($this->size) {
            'sm' => ' text-xs mb-1',
            'lg' => ' text-lg',
            default => ' text-sm',
        };
    }

    private function getSelectClasses(): string
    {
        $baseClasses = 'w-full bg-white shadow-sm appearance-none cursor-pointer focus:outline-none';
        
        if ($this->disabled) {
            $baseClasses .= ' cursor-not-allowed';
        }

        return $baseClasses . ' ' . $this->getSizeClasses() . ' ' . $this->getVariantClasses();
    }

    private function getChevronClasses(): string
    {
        $baseClasses = 'absolute top-1/2 transform -translate-y-1/2 pointer-events-none';
        
        $colorClasses = match ($this->variant) {
            'gradient' => 'text-white',
            'error' => 'text-red-400',
            'disabled' => 'text-gray-400',
            default => 'text-gray-400',
        };

        $positionClasses = match ($this->size) {
            'sm' => 'right-2 h-3 w-3',
            'lg' => 'right-6 h-6 w-6',
            default => 'right-4 h-5 w-5',
        };

        return $baseClasses . ' ' . $colorClasses . ' ' . $positionClasses;
    }

    private function buildAttributes(): string
    {
        $attrs = [
            'name' => $this->name,
            'id' => $this->id,
            'class' => $this->getSelectClasses(),
        ];

        if ($this->disabled) {
            $attrs['disabled'] = 'disabled';
        }

        if ($this->required) {
            $attrs['required'] = 'required';
        }

        // Agregar atributos personalizados
        $attrs = array_merge($attrs, $this->attributes);

        return implode(' ', array_map(
            fn($key, $value) => sprintf('%s="%s"', $key, htmlspecialchars($value, ENT_QUOTES, 'UTF-8')),
            array_keys($attrs),
            array_values($attrs)
        ));
    }

    private function renderOptions(): string
    {
        $html = '';
        
        foreach ($this->options as $value => $text) {
            $selected = ($value == $this->selectedValue) ? ' selected' : '';
            $optionClass = ($this->variant === 'gradient') ? ' class="text-black"' : '';
            
            $html .= sprintf(
                '<option value="%s"%s%s>%s</option>',
                htmlspecialchars($value, ENT_QUOTES, 'UTF-8'),
                $selected,
                $optionClass,
                htmlspecialchars($text, ENT_QUOTES, 'UTF-8')
            );
        }
        
        return $html;
    }

    private function renderChevronIcon(): string
    {
        return sprintf(
            '<svg class="%s" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>',
            $this->getChevronClasses()
        );
    }

    private function renderErrorMessage(): string
    {
        if (!$this->errorMessage) {
            return '';
        }

        return sprintf(
            '<p class="mt-1 text-sm text-red-600">%s</p>',
            htmlspecialchars($this->errorMessage, ENT_QUOTES, 'UTF-8')
        );
    }

    private function renderLabel(): string
    {
        if (!$this->label) {
            return '';
        }

        return sprintf(
            '<label for="%s" class="%s">%s%s</label>',
            $this->id,
            $this->getLabelClasses(),
            htmlspecialchars($this->label, ENT_QUOTES, 'UTF-8'),
            $this->required ? ' <span class="text-red-500">*</span>' : ''
        );
    }

    public function render(): string
    {
        return sprintf(
            '<div class="mb-4">
                %s
                <div class="relative">
                    <select %s>
                        %s
                    </select>
                    %s
                </div>
                %s
            </div>',
            $this->renderLabel(),
            $this->buildAttributes(),
            $this->renderOptions(),
            $this->renderChevronIcon(),
            $this->renderErrorMessage()
        );
    }

    public function __toString(): string
    {
        return $this->render();
    }

    // Método estático para crear instancias rápidamente
    public static function create(string $name, array $options, string $selectedValue = ''): self
    {
        return new self($name, $options, $selectedValue);
    }
}

// Ejemplo de uso
$paises = [
    '' => 'Selecciona un país',
    'ar' => 'Argentina',
    'br' => 'Brasil',
    'cl' => 'Chile',
    'co' => 'Colombia',
    'mx' => 'México',
    'pe' => 'Perú',
];

// Crear diferentes variantes de select
$selectBasico = new TailwindSelect(
    name: 'pais',
    options: $paises,
    selectedValue: 'mx',
    label: 'País de origen',
    variant: 'default',
    required: true
);

$selectModerno = TailwindSelect::create('categoria', [
    '' => 'Selecciona categoría',
    'tech' => 'Tecnología',
    'design' => 'Diseño',
    'marketing' => 'Marketing'
])
->setLabel('Categoría')
->setVariant('modern')
->setSize('lg');

$selectError = new TailwindSelect(
    name: 'estado',
    options: ['' => 'Selecciona estado', 'activo' => 'Activo', 'inactivo' => 'Inactivo'],
    label: 'Estado',
    variant: 'error',
    errorMessage: 'Este campo es requerido',
    required: true
);

$selectGradiente = new TailwindSelect(
    name: 'plan',
    options: [
        '' => 'Selecciona un plan',
        'basic' => 'Plan Básico',
        'pro' => 'Plan Pro',
        'enterprise' => 'Plan Enterprise'
    ],
    label: 'Plan de suscripción',
    variant: 'gradient'
);

$selectDeshabilitado = new TailwindSelect(
    name: 'disabled_select',
    options: $paises,
    label: 'Select deshabilitado',
    variant: 'disabled',
    disabled: true
);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Componente Select PHP 8</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 py-8">
    <div class="max-w-2xl mx-auto p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Componente Select PHP 8</h1>
        
        <div class="space-y-6">
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-semibold mb-4">Select Básico</h2>
                <?= $selectBasico ?>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-semibold mb-4">Select Moderno (Grande)</h2>
                <?= $selectModerno ?>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-semibold mb-4">Select con Error</h2>
                <?= $selectError ?>
            </div>

            <div class="bg-gray-800 p-6 rounded-lg shadow">
                <h2 class="text-xl font-semibold mb-4 text-white">Select con Gradiente</h2>
                <?= $selectGradiente ?>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-semibold mb-4">Select Deshabilitado</h2>
                <?= $selectDeshabilitado ?>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-semibold mb-4">Selects de diferentes tamaños</h2>
                
                <?php
                echo TailwindSelect::create('small', ['sm' => 'Pequeño', 'md' => 'Mediano'])
                    ->setLabel('Select Pequeño')
                    ->setSize('sm');
                
                echo TailwindSelect::create('large', ['lg' => 'Grande', 'xl' => 'Extra Grande'])
                    ->setLabel('Select Grande')
                    ->setSize('lg');
                ?>
            </div>
        </div>
    </div>
</body>
</html>