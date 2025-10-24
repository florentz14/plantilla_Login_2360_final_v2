<?php

class ColorPalette
{
    /**
     * Paleta de colores completa con variantes para Tailwind CSS 4
     */
    private const COLORS = [
        // Colores primarios
        'blue' => [
            'bg' => 'bg-blue-50 dark:bg-blue-950/80',
            'bgLight' => 'bg-blue-100 dark:bg-blue-900/50',
            'bgMedium' => 'bg-blue-500',
            'bgDark' => 'bg-blue-600',
            'bgDeep' => 'bg-blue-800',
            'text' => 'text-blue-600 dark:text-blue-400',
            'textLight' => 'text-blue-500 dark:text-blue-300',
            'textDark' => 'text-blue-700 dark:text-blue-400',
            'textDeep' => 'text-blue-900 dark:text-blue-100',
            'border' => 'border-blue-200 dark:border-blue-800',
            'ring' => 'ring-blue-500 focus:ring-blue-500',
            'hover' => 'hover:bg-blue-50 dark:hover:bg-blue-900/30',
            'accent' => 'accent-blue-600'
        ],
        'red' => [
            'bg' => 'bg-red-50 dark:bg-red-950/80',
            'bgLight' => 'bg-red-100 dark:bg-red-900/50',
            'bgMedium' => 'bg-red-500',
            'bgDark' => 'bg-red-600',
            'bgDeep' => 'bg-red-800',
            'text' => 'text-red-600 dark:text-red-400',
            'textLight' => 'text-red-500 dark:text-red-300',
            'textDark' => 'text-red-700 dark:text-red-400',
            'textDeep' => 'text-red-900 dark:text-red-100',
            'border' => 'border-red-200 dark:border-red-800',
            'ring' => 'ring-red-500 focus:ring-red-500',
            'hover' => 'hover:bg-red-50 dark:hover:bg-red-900/30',
            'accent' => 'accent-red-600'
        ],
        'green' => [
            'bg' => 'bg-green-50 dark:bg-green-950/80',
            'bgLight' => 'bg-green-100 dark:bg-green-900/50',
            'bgMedium' => 'bg-green-500',
            'bgDark' => 'bg-green-600',
            'bgDeep' => 'bg-green-800',
            'text' => 'text-green-600 dark:text-green-400',
            'textLight' => 'text-green-500 dark:text-green-300',
            'textDark' => 'text-green-700 dark:text-green-400',
            'textDeep' => 'text-green-900 dark:text-green-100',
            'border' => 'border-green-200 dark:border-green-800',
            'ring' => 'ring-green-500 focus:ring-green-500',
            'hover' => 'hover:bg-green-50 dark:hover:bg-green-900/30',
            'accent' => 'accent-green-600'
        ],
        'yellow' => [
            'bg' => 'bg-yellow-50 dark:bg-yellow-950/80',
            'bgLight' => 'bg-yellow-100 dark:bg-yellow-900/50',
            'bgMedium' => 'bg-yellow-500',
            'bgDark' => 'bg-yellow-600',
            'bgDeep' => 'bg-yellow-800',
            'text' => 'text-yellow-600 dark:text-yellow-400',
            'textLight' => 'text-yellow-500 dark:text-yellow-300',
            'textDark' => 'text-yellow-700 dark:text-yellow-400',
            'textDeep' => 'text-yellow-900 dark:text-yellow-100',
            'border' => 'border-yellow-200 dark:border-yellow-800',
            'ring' => 'ring-yellow-500 focus:ring-yellow-500',
            'hover' => 'hover:bg-yellow-50 dark:hover:bg-yellow-900/30',
            'accent' => 'accent-yellow-600'
        ],
        'purple' => [
            'bg' => 'bg-purple-50 dark:bg-purple-950/80',
            'bgLight' => 'bg-purple-100 dark:bg-purple-900/50',
            'bgMedium' => 'bg-purple-500',
            'bgDark' => 'bg-purple-600',
            'bgDeep' => 'bg-purple-800',
            'text' => 'text-purple-600 dark:text-purple-400',
            'textLight' => 'text-purple-500 dark:text-purple-300',
            'textDark' => 'text-purple-700 dark:text-purple-400',
            'textDeep' => 'text-purple-900 dark:text-purple-100',
            'border' => 'border-purple-200 dark:border-purple-800',
            'ring' => 'ring-purple-500 focus:ring-purple-500',
            'hover' => 'hover:bg-purple-50 dark:hover:bg-purple-900/30',
            'accent' => 'accent-purple-600'
        ],
        'indigo' => [
            'bg' => 'bg-indigo-50 dark:bg-indigo-950/80',
            'bgLight' => 'bg-indigo-100 dark:bg-indigo-900/50',
            'bgMedium' => 'bg-indigo-500',
            'bgDark' => 'bg-indigo-600',
            'bgDeep' => 'bg-indigo-800',
            'text' => 'text-indigo-600 dark:text-indigo-400',
            'textLight' => 'text-indigo-500 dark:text-indigo-300',
            'textDark' => 'text-indigo-700 dark:text-indigo-400',
            'textDeep' => 'text-indigo-900 dark:text-indigo-100',
            'border' => 'border-indigo-200 dark:border-indigo-800',
            'ring' => 'ring-indigo-500 focus:ring-indigo-500',
            'hover' => 'hover:bg-indigo-50 dark:hover:bg-indigo-900/30',
            'accent' => 'accent-indigo-600'
        ],
        'pink' => [
            'bg' => 'bg-pink-50 dark:bg-pink-950/80',
            'bgLight' => 'bg-pink-100 dark:bg-pink-900/50',
            'bgMedium' => 'bg-pink-500',
            'bgDark' => 'bg-pink-600',
            'bgDeep' => 'bg-pink-800',
            'text' => 'text-pink-600 dark:text-pink-400',
            'textLight' => 'text-pink-500 dark:text-pink-300',
            'textDark' => 'text-pink-700 dark:text-pink-400',
            'textDeep' => 'text-pink-900 dark:text-pink-100',
            'border' => 'border-pink-200 dark:border-pink-800',
            'ring' => 'ring-pink-500 focus:ring-pink-500',
            'hover' => 'hover:bg-pink-50 dark:hover:bg-pink-900/30',
            'accent' => 'accent-pink-600'
        ],
        'teal' => [
            'bg' => 'bg-teal-50 dark:bg-teal-950/80',
            'bgLight' => 'bg-teal-100 dark:bg-teal-900/50',
            'bgMedium' => 'bg-teal-500',
            'bgDark' => 'bg-teal-600',
            'bgDeep' => 'bg-teal-800',
            'text' => 'text-teal-600 dark:text-teal-400',
            'textLight' => 'text-teal-500 dark:text-teal-300',
            'textDark' => 'text-teal-700 dark:text-teal-400',
            'textDeep' => 'text-teal-900 dark:text-teal-100',
            'border' => 'border-teal-200 dark:border-teal-800',
            'ring' => 'ring-teal-500 focus:ring-teal-500',
            'hover' => 'hover:bg-teal-50 dark:hover:bg-teal-900/30',
            'accent' => 'accent-teal-600'
        ],
        'orange' => [
            'bg' => 'bg-orange-50 dark:bg-orange-950/80',
            'bgLight' => 'bg-orange-100 dark:bg-orange-900/50',
            'bgMedium' => 'bg-orange-500',
            'bgDark' => 'bg-orange-600',
            'bgDeep' => 'bg-orange-800',
            'text' => 'text-orange-600 dark:text-orange-400',
            'textLight' => 'text-orange-500 dark:text-orange-300',
            'textDark' => 'text-orange-700 dark:text-orange-400',
            'textDeep' => 'text-orange-900 dark:text-orange-100',
            'border' => 'border-orange-200 dark:border-orange-800',
            'ring' => 'ring-orange-500 focus:ring-orange-500',
            'hover' => 'hover:bg-orange-50 dark:hover:bg-orange-900/30',
            'accent' => 'accent-orange-600'
        ],
        // Colores adicionales
        'emerald' => [
            'bg' => 'bg-emerald-50 dark:bg-emerald-950/80',
            'bgLight' => 'bg-emerald-100 dark:bg-emerald-900/50',
            'bgMedium' => 'bg-emerald-500',
            'bgDark' => 'bg-emerald-600',
            'bgDeep' => 'bg-emerald-800',
            'text' => 'text-emerald-600 dark:text-emerald-400',
            'textLight' => 'text-emerald-500 dark:text-emerald-300',
            'textDark' => 'text-emerald-700 dark:text-emerald-400',
            'textDeep' => 'text-emerald-900 dark:text-emerald-100',
            'border' => 'border-emerald-200 dark:border-emerald-800',
            'ring' => 'ring-emerald-500 focus:ring-emerald-500',
            'hover' => 'hover:bg-emerald-50 dark:hover:bg-emerald-900/30',
            'accent' => 'accent-emerald-600'
        ],
        'cyan' => [
            'bg' => 'bg-cyan-50 dark:bg-cyan-950/80',
            'bgLight' => 'bg-cyan-100 dark:bg-cyan-900/50',
            'bgMedium' => 'bg-cyan-500',
            'bgDark' => 'bg-cyan-600',
            'bgDeep' => 'bg-cyan-800',
            'text' => 'text-cyan-600 dark:text-cyan-400',
            'textLight' => 'text-cyan-500 dark:text-cyan-300',
            'textDark' => 'text-cyan-700 dark:text-cyan-400',
            'textDeep' => 'text-cyan-900 dark:text-cyan-100',
            'border' => 'border-cyan-200 dark:border-cyan-800',
            'ring' => 'ring-cyan-500 focus:ring-cyan-500',
            'hover' => 'hover:bg-cyan-50 dark:hover:bg-cyan-900/30',
            'accent' => 'accent-cyan-600'
        ],
        'violet' => [
            'bg' => 'bg-violet-50 dark:bg-violet-950/80',
            'bgLight' => 'bg-violet-100 dark:bg-violet-900/50',
            'bgMedium' => 'bg-violet-500',
            'bgDark' => 'bg-violet-600',
            'bgDeep' => 'bg-violet-800',
            'text' => 'text-violet-600 dark:text-violet-400',
            'textLight' => 'text-violet-500 dark:text-violet-300',
            'textDark' => 'text-violet-700 dark:text-violet-400',
            'textDeep' => 'text-violet-900 dark:text-violet-100',
            'border' => 'border-violet-200 dark:border-violet-800',
            'ring' => 'ring-violet-500 focus:ring-violet-500',
            'hover' => 'hover:bg-violet-50 dark:hover:bg-violet-900/30',
            'accent' => 'accent-violet-600'
        ],
        'lime' => [
            'bg' => 'bg-lime-50 dark:bg-lime-950/80',
            'bgLight' => 'bg-lime-100 dark:bg-lime-900/50',
            'bgMedium' => 'bg-lime-500',
            'bgDark' => 'bg-lime-600',
            'bgDeep' => 'bg-lime-800',
            'text' => 'text-lime-600 dark:text-lime-400',
            'textLight' => 'text-lime-500 dark:text-lime-300',
            'textDark' => 'text-lime-700 dark:text-lime-400',
            'textDeep' => 'text-lime-900 dark:text-lime-100',
            'border' => 'border-lime-200 dark:border-lime-800',
            'ring' => 'ring-lime-500 focus:ring-lime-500',
            'hover' => 'hover:bg-lime-50 dark:hover:bg-lime-900/30',
            'accent' => 'accent-lime-600'
        ],
        'amber' => [
            'bg' => 'bg-amber-50 dark:bg-amber-950/80',
            'bgLight' => 'bg-amber-100 dark:bg-amber-900/50',
            'bgMedium' => 'bg-amber-500',
            'bgDark' => 'bg-amber-600',
            'bgDeep' => 'bg-amber-800',
            'text' => 'text-amber-600 dark:text-amber-400',
            'textLight' => 'text-amber-500 dark:text-amber-300',
            'textDark' => 'text-amber-700 dark:text-amber-400',
            'textDeep' => 'text-amber-900 dark:text-amber-100',
            'border' => 'border-amber-200 dark:border-amber-800',
            'ring' => 'ring-amber-500 focus:ring-amber-500',
            'hover' => 'hover:bg-amber-50 dark:hover:bg-amber-900/30',
            'accent' => 'accent-amber-600'
        ],
        'rose' => [
            'bg' => 'bg-rose-50 dark:bg-rose-950/80',
            'bgLight' => 'bg-rose-100 dark:bg-rose-900/50',
            'bgMedium' => 'bg-rose-500',
            'bgDark' => 'bg-rose-600',
            'bgDeep' => 'bg-rose-800',
            'text' => 'text-rose-600 dark:text-rose-400',
            'textLight' => 'text-rose-500 dark:text-rose-300',
            'textDark' => 'text-rose-700 dark:text-rose-400',
            'textDeep' => 'text-rose-900 dark:text-rose-100',
            'border' => 'border-rose-200 dark:border-rose-800',
            'ring' => 'ring-rose-500 focus:ring-rose-500',
            'hover' => 'hover:bg-rose-50 dark:hover:bg-rose-900/30',
            'accent' => 'accent-rose-600'
        ],
        // Colores neutros
        'gray' => [
            'bg' => 'bg-gray-50 dark:bg-gray-950/80',
            'bgLight' => 'bg-gray-100 dark:bg-gray-900/50',
            'bgMedium' => 'bg-gray-500',
            'bgDark' => 'bg-gray-600',
            'bgDeep' => 'bg-gray-800',
            'text' => 'text-gray-600 dark:text-gray-400',
            'textLight' => 'text-gray-500 dark:text-gray-300',
            'textDark' => 'text-gray-700 dark:text-gray-400',
            'textDeep' => 'text-gray-900 dark:text-gray-100',
            'border' => 'border-gray-200 dark:border-gray-800',
            'ring' => 'ring-gray-500 focus:ring-gray-500',
            'hover' => 'hover:bg-gray-50 dark:hover:bg-gray-900/30',
            'accent' => 'accent-gray-600'
        ],
        'slate' => [
            'bg' => 'bg-slate-50 dark:bg-slate-950/80',
            'bgLight' => 'bg-slate-100 dark:bg-slate-900/50',
            'bgMedium' => 'bg-slate-500',
            'bgDark' => 'bg-slate-600',
            'bgDeep' => 'bg-slate-800',
            'text' => 'text-slate-600 dark:text-slate-400',
            'textLight' => 'text-slate-500 dark:text-slate-300',
            'textDark' => 'text-slate-700 dark:text-slate-400',
            'textDeep' => 'text-slate-900 dark:text-slate-100',
            'border' => 'border-slate-200 dark:border-slate-800',
            'ring' => 'ring-slate-500 focus:ring-slate-500',
            'hover' => 'hover:bg-slate-50 dark:hover:bg-slate-900/30',
            'accent' => 'accent-slate-600'
        ],
        'zinc' => [
            'bg' => 'bg-zinc-50 dark:bg-zinc-950/80',
            'bgLight' => 'bg-zinc-100 dark:bg-zinc-900/50',
            'bgMedium' => 'bg-zinc-500',
            'bgDark' => 'bg-zinc-600',
            'bgDeep' => 'bg-zinc-800',
            'text' => 'text-zinc-600 dark:text-zinc-400',
            'textLight' => 'text-zinc-500 dark:text-zinc-300',
            'textDark' => 'text-zinc-700 dark:text-zinc-400',
            'textDeep' => 'text-zinc-900 dark:text-zinc-100',
            'border' => 'border-zinc-200 dark:border-zinc-800',
            'ring' => 'ring-zinc-500 focus:ring-zinc-500',
            'hover' => 'hover:bg-zinc-50 dark:hover:bg-zinc-900/30',
            'accent' => 'accent-zinc-600'
        ],
        'neutral' => [
            'bg' => 'bg-neutral-50 dark:bg-neutral-950/80',
            'bgLight' => 'bg-neutral-100 dark:bg-neutral-900/50',
            'bgMedium' => 'bg-neutral-500',
            'bgDark' => 'bg-neutral-600',
            'bgDeep' => 'bg-neutral-800',
            'text' => 'text-neutral-600 dark:text-neutral-400',
            'textLight' => 'text-neutral-500 dark:text-neutral-300',
            'textDark' => 'text-neutral-700 dark:text-neutral-400',
            'textDeep' => 'text-neutral-900 dark:text-neutral-100',
            'border' => 'border-neutral-200 dark:border-neutral-800',
            'ring' => 'ring-neutral-500 focus:ring-neutral-500',
            'hover' => 'hover:bg-neutral-50 dark:hover:bg-neutral-900/30',
            'accent' => 'accent-neutral-600'
        ],
        'stone' => [
            'bg' => 'bg-stone-50 dark:bg-stone-950/80',
            'bgLight' => 'bg-stone-100 dark:bg-stone-900/50',
            'bgMedium' => 'bg-stone-500',
            'bgDark' => 'bg-stone-600',
            'bgDeep' => 'bg-stone-800',
            'text' => 'text-stone-600 dark:text-stone-400',
            'textLight' => 'text-stone-500 dark:text-stone-300',
            'textDark' => 'text-stone-700 dark:text-stone-400',
            'textDeep' => 'text-stone-900 dark:text-stone-100',
            'border' => 'border-stone-200 dark:border-stone-800',
            'ring' => 'ring-stone-500 focus:ring-stone-500',
            'hover' => 'hover:bg-stone-50 dark:hover:bg-stone-900/30',
            'accent' => 'accent-stone-600'
        ]
    ];

    private const DEFAULT_COLOR = 'blue';

    /**
     * Obtiene las clases de color para un color específico
     */
    public static function getColorClasses(string $color): array
    {
        return self::COLORS[$color] ?? self::COLORS[self::DEFAULT_COLOR];
    }

    /**
     * Obtiene una clase específica para un color
     */
    public static function getColorClass(string $color, string $type): string
    {
        $colors = self::getColorClasses($color);
        return $colors[$type] ?? '';
    }

    /**
     * Obtiene todos los colores disponibles
     */
    public static function getAvailableColors(): array
    {
        return array_keys(self::COLORS);
    }

    /**
     * Obtiene los tipos de clase disponibles para un color
     */
    public static function getAvailableTypes(string $color = 'blue'): array
    {
        $colors = self::getColorClasses($color);
        return array_keys($colors);
    }

    /**
     * Verifica si un color existe
     */
    public static function hasColor(string $color): bool
    {
        return isset(self::COLORS[$color]);
    }

    /**
     * Obtiene un color aleatorio
     */
    public static function getRandomColor(): string
    {
        $colors = array_keys(self::COLORS);
        return $colors[array_rand($colors)];
    }

    /**
     * Obtiene colores por categoría
     */
    public static function getColorsByCategory(string $category): array
    {
        $categories = [
            'primary' => ['blue', 'indigo', 'violet', 'purple'],
            'success' => ['green', 'emerald', 'teal', 'lime'],
            'warning' => ['yellow', 'amber', 'orange'],
            'danger' => ['red', 'rose', 'pink'],
            'info' => ['cyan', 'blue', 'teal'],
            'neutral' => ['gray', 'slate', 'zinc', 'neutral', 'stone']
        ];

        return $categories[$category] ?? [];
    }

    /**
     * Genera un conjunto completo de clases para un botón
     */
    public static function getButtonClasses(string $color, string $variant = 'solid'): string
    {
        $colors = self::getColorClasses($color);
        
        switch ($variant) {
            case 'solid':
                return "{$colors['bgDark']} {$colors['textDeep']} {$colors['hover']} {$colors['ring']} transition-all duration-200";
            
            case 'outline':
                return "border-2 {$colors['border']} {$colors['text']} {$colors['hover']} {$colors['ring']} transition-all duration-200";
            
            case 'ghost':
                return "{$colors['text']} {$colors['hover']} {$colors['ring']} transition-all duration-200";
            
            case 'soft':
                return "{$colors['bgLight']} {$colors['text']} {$colors['hover']} {$colors['ring']} transition-all duration-200";
            
            default:
                return "{$colors['bgDark']} text-white {$colors['hover']} {$colors['ring']} transition-all duration-200";
        }
    }

    /**
     * Genera clases para badges/etiquetas
     */
    public static function getBadgeClasses(string $color, string $size = 'md'): string
    {
        $colors = self::getColorClasses($color);
        $sizes = [
            'sm' => 'px-2 py-0.5 text-xs',
            'md' => 'px-2.5 py-1 text-sm',
            'lg' => 'px-3 py-1.5 text-base'
        ];
        
        $sizeClass = $sizes[$size] ?? $sizes['md'];
        
        return "{$colors['bgLight']} {$colors['text']} {$sizeClass} rounded-full font-medium";
    }

    /**
     * Genera clases para alertas
     */
    public static function getAlertClasses(string $color): string
    {
        $colors = self::getColorClasses($color);
        
        return "{$colors['bgLight']} {$colors['border']} {$colors['text']} border rounded-lg p-4";
    }

    /**
     * Genera clases para inputs/formularios
     */
    public static function getInputClasses(string $color, bool $error = false): string
    {
        if ($error) {
            $colors = self::getColorClasses('red');
        } else {
            $colors = self::getColorClasses($color);
        }
        
        return "border {$colors['border']} {$colors['ring']} focus:border-transparent rounded-lg px-3 py-2 transition-all duration-200";
    }
}

// Ejemplos de uso:
/*
// Uso básico
$blueClasses = ColorPalette::getColorClasses('blue');
echo $blueClasses['bg']; // bg-blue-50 dark:bg-blue-950/80

// Obtener clase específica
$textClass = ColorPalette::getColorClass('red', 'text');
echo $textClass; // text-red-600 dark:text-red-400

// Generar clases para botones
$buttonClasses = ColorPalette::getButtonClasses('green', 'solid');
echo $buttonClasses;

// Generar clases para badges
$badgeClasses = ColorPalette::getBadgeClasses('purple', 'sm');
echo $badgeClasses;

// Obtener colores por categoría
$successColors = ColorPalette::getColorsByCategory('success');
print_r($successColors); // ['green', 'emerald', 'teal', 'lime']

// Color aleatorio
$randomColor = ColorPalette::getRandomColor();
echo $randomColor;

// Verificar si existe un color
if (ColorPalette::hasColor('blue')) {
    echo "El color azul está disponible";
}

// Listar todos los colores disponibles
$allColors = ColorPalette::getAvailableColors();
print_r($allColors);
*/