<?php

namespace App\Helpers;

/**
 * Helper genérico para crear componentes Select reutilizables
 * Compatible con cualquier módulo del sistema
 */
class SelectHelper
{
    /**
     * Crear configuración básica de select
     */
    public static function createSelect(string $name, array $options = [], array $config = []): array
    {
        $defaultConfig = [
            'id' => $name . '-select',
            'name' => $name,
            'options' => $options,
            'placeholder' => 'Seleccionar opción...',
            'required' => false,
            'searchable' => false,
            'clearable' => false,
            'multiple' => false
        ];

        return array_merge_recursive($defaultConfig, $config);
    }

    /**
     * Crear select para estados (activo/inactivo)
     */
    public static function statusSelect(string $name = 'estado', array $config = []): array
    {
        $options = [
            ['value' => 'activo', 'label' => 'Activo'],
            ['value' => 'inactivo', 'label' => 'Inactivo'],
            ['value' => 'suspendido', 'label' => 'Suspendido']
        ];

        return self::createSelect($name, $options, array_merge([
            'label' => 'Estado',
            'placeholder' => 'Seleccionar estado...',
            'clearable' => true
        ], $config));
    }

    /**
     * Crear select para roles de usuario
     */
    public static function roleSelect(string $name = 'rol', array $config = []): array
    {
        $options = [
            ['value' => 'usuario', 'label' => 'Usuario'],
            ['value' => 'moderador', 'label' => 'Moderador'],
            ['value' => 'administrador', 'label' => 'Administrador']
        ];

        return self::createSelect($name, $options, array_merge([
            'label' => 'Rol',
            'placeholder' => 'Seleccionar rol...'
        ], $config));
    }

    /**
     * Crear select para categorías de productos
     */
    public static function categorySelect(string $name = 'categoria', array $config = []): array
    {
        $options = [
            ['value' => 'electronica', 'label' => 'Electrónica'],
            ['value' => 'ropa', 'label' => 'Ropa'],
            ['value' => 'hogar', 'label' => 'Hogar'],
            ['value' => 'deportes', 'label' => 'Deportes'],
            ['value' => 'libros', 'label' => 'Libros'],
            ['value' => 'alimentacion', 'label' => 'Alimentación']
        ];

        return self::createSelect($name, $options, array_merge([
            'label' => 'Categoría',
            'placeholder' => 'Seleccionar categoría...',
            'searchable' => true,
            'allow_create' => true
        ], $config));
    }

    /**
     * Crear select para países
     */
    public static function countrySelect(string $name = 'pais', array $config = []): array
    {
        $options = [
            ['value' => 'ES', 'label' => 'España'],
            ['value' => 'MX', 'label' => 'México'],
            ['value' => 'AR', 'label' => 'Argentina'],
            ['value' => 'CO', 'label' => 'Colombia'],
            ['value' => 'PE', 'label' => 'Perú'],
            ['value' => 'VE', 'label' => 'Venezuela'],
            ['value' => 'CL', 'label' => 'Chile'],
            ['value' => 'EC', 'label' => 'Ecuador'],
            ['value' => 'US', 'label' => 'Estados Unidos'],
            ['value' => 'CA', 'label' => 'Canadá']
        ];

        return self::createSelect($name, $options, array_merge([
            'label' => 'País',
            'placeholder' => 'Seleccionar país...',
            'searchable' => true
        ], $config));
    }

    /**
     * Crear select para géneros
     */
    public static function genderSelect(string $name = 'genero', array $config = []): array
    {
        $options = [
            ['value' => 'masculino', 'label' => 'Masculino'],
            ['value' => 'femenino', 'label' => 'Femenino'],
            ['value' => 'otro', 'label' => 'Otro'],
            ['value' => 'prefiero_no_decir', 'label' => 'Prefiero no decir']
        ];

        return self::createSelect($name, $options, array_merge([
            'label' => 'Género',
            'placeholder' => 'Seleccionar género...'
        ], $config));
    }

    /**
     * Crear select para prioridades
     */
    public static function prioritySelect(string $name = 'prioridad', array $config = []): array
    {
        $options = [
            ['value' => 'baja', 'label' => 'Baja', 'color' => 'green'],
            ['value' => 'media', 'label' => 'Media', 'color' => 'yellow'],
            ['value' => 'alta', 'label' => 'Alta', 'color' => 'red'],
            ['value' => 'critica', 'label' => 'Crítica', 'color' => 'purple']
        ];

        return self::createSelect($name, $options, array_merge([
            'label' => 'Prioridad',
            'placeholder' => 'Seleccionar prioridad...'
        ], $config));
    }

    /**
     * Crear select para tipos de archivo
     */
    public static function fileTypeSelect(string $name = 'tipo_archivo', array $config = []): array
    {
        $options = [
            ['value' => 'imagen', 'label' => 'Imagen', 'icon' => 'bi-image'],
            ['value' => 'documento', 'label' => 'Documento', 'icon' => 'bi-file-text'],
            ['value' => 'video', 'label' => 'Video', 'icon' => 'bi-play-circle'],
            ['value' => 'audio', 'label' => 'Audio', 'icon' => 'bi-music-note'],
            ['value' => 'archivo', 'label' => 'Archivo', 'icon' => 'bi-file-earmark']
        ];

        return self::createSelect($name, $options, array_merge([
            'label' => 'Tipo de Archivo',
            'placeholder' => 'Seleccionar tipo...'
        ], $config));
    }

    /**
     * Crear select con opciones agrupadas
     */
    public static function groupedSelect(string $name, array $groups, array $config = []): array
    {
        return self::createSelect($name, [], array_merge([
            'groups' => $groups,
            'placeholder' => 'Seleccionar opción...'
        ], $config));
    }

    /**
     * Crear select múltiple
     */
    public static function multipleSelect(string $name, array $options = [], array $config = []): array
    {
        return self::createSelect($name, $options, array_merge([
            'multiple' => true,
            'placeholder' => 'Seleccionar opciones...',
            'searchable' => true,
            'clearable' => true
        ], $config));
    }

    /**
     * Crear select de búsqueda con AJAX
     */
    public static function ajaxSelect(string $name, string $ajaxUrl, array $config = []): array
    {
        return self::createSelect($name, [], array_merge([
            'searchable' => true,
            'ajax_url' => $ajaxUrl,
            'loading' => false,
            'placeholder' => 'Buscar y seleccionar...'
        ], $config));
    }

    /**
     * Crear select de usuarios con AJAX
     */
    public static function userSelect(string $name = 'usuario_id', array $config = []): array
    {
        return self::ajaxSelect($name, '/api/users/search', array_merge([
            'label' => 'Usuario',
            'placeholder' => 'Buscar usuario...',
            'option_value_key' => 'id',
            'option_label_key' => 'nombre_completo'
        ], $config));
    }

    /**
     * Crear select de productos con AJAX
     */
    public static function productSelect(string $name = 'producto_id', array $config = []): array
    {
        return self::ajaxSelect($name, '/api/products/search', array_merge([
            'label' => 'Producto',
            'placeholder' => 'Buscar producto...',
            'option_value_key' => 'id',
            'option_label_key' => 'nombre'
        ], $config));
    }

    /**
     * Crear select con validación personalizada
     */
    public static function validatedSelect(string $name, array $options = [], array $validation = [], array $config = []): array
    {
        return self::createSelect($name, $options, array_merge([
            'validation' => $validation
        ], $config));
    }

    /**
     * Crear select con tema personalizado
     */
    public static function themedSelect(string $name, array $options = [], string $variant = 'default', string $color = 'primary', array $config = []): array
    {
        return self::createSelect($name, $options, array_merge([
            'variant' => $variant,
            'color' => $color
        ], $config));
    }

    /**
     * Crear opciones desde array simple
     */
    public static function createOptions(array $data, string $valueKey = 'id', string $labelKey = 'name'): array
    {
        $options = [];
        
        foreach ($data as $item) {
            if (is_array($item)) {
                $options[] = [
                    'value' => $item[$valueKey] ?? $item['id'] ?? '',
                    'label' => $item[$labelKey] ?? $item['name'] ?? $item['title'] ?? ''
                ];
            } else {
                $options[] = [
                    'value' => $item,
                    'label' => $item
                ];
            }
        }
        
        return $options;
    }

    /**
     * Crear opciones agrupadas desde array
     */
    public static function createGroupedOptions(array $data, string $groupKey = 'group', string $valueKey = 'id', string $labelKey = 'name'): array
    {
        $groups = [];
        
        foreach ($data as $item) {
            if (!is_array($item)) continue;
            
            $group = $item[$groupKey] ?? 'Otros';
            $value = $item[$valueKey] ?? $item['id'] ?? '';
            $label = $item[$labelKey] ?? $item['name'] ?? $item['title'] ?? '';
            
            if (!isset($groups[$group])) {
                $groups[$group] = [];
            }
            
            $groups[$group][] = [
                'value' => $value,
                'label' => $label
            ];
        }
        
        return $groups;
    }

    /**
     * Crear opciones para fechas (años)
     */
    public static function yearSelect(string $name = 'año', int $startYear = null, int $endYear = null, array $config = []): array
    {
        $startYear = $startYear ?? date('Y') - 10;
        $endYear = $endYear ?? date('Y');
        
        $options = [];
        for ($year = $endYear; $year >= $startYear; $year--) {
            $options[] = ['value' => $year, 'label' => $year];
        }
        
        return self::createSelect($name, $options, array_merge([
            'label' => 'Año',
            'placeholder' => 'Seleccionar año...'
        ], $config));
    }

    /**
     * Crear opciones para meses
     */
    public static function monthSelect(string $name = 'mes', array $config = []): array
    {
        $options = [];
        $months = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];
        
        foreach ($months as $value => $label) {
            $options[] = ['value' => $value, 'label' => $label];
        }
        
        return self::createSelect($name, $options, array_merge([
            'label' => 'Mes',
            'placeholder' => 'Seleccionar mes...'
        ], $config));
    }

    /**
     * Crear opciones para rangos de precios
     */
    public static function priceRangeSelect(string $name = 'rango_precio', array $config = []): array
    {
        $options = [
            ['value' => '0-50', 'label' => '$0 - $50'],
            ['value' => '50-100', 'label' => '$50 - $100'],
            ['value' => '100-250', 'label' => '$100 - $250'],
            ['value' => '250-500', 'label' => '$250 - $500'],
            ['value' => '500-1000', 'label' => '$500 - $1,000'],
            ['value' => '1000+', 'label' => '$1,000+']
        ];
        
        return self::createSelect($name, $options, array_merge([
            'label' => 'Rango de Precio',
            'placeholder' => 'Seleccionar rango...'
        ], $config));
    }

    /**
     * Crear select con opciones dinámicas desde base de datos
     */
    public static function dbSelect(string $name, string $table, string $valueColumn = 'id', string $labelColumn = 'name', array $where = [], array $config = []): array
    {
        // Esta función requeriría una conexión a la base de datos
        // Por ahora, retornamos la configuración básica
        return self::createSelect($name, [], array_merge([
            'db_table' => $table,
            'db_value_column' => $valueColumn,
            'db_label_column' => $labelColumn,
            'db_where' => $where,
            'ajax_url' => '/api/select/' . $table,
            'searchable' => true
        ], $config));
    }

    /**
     * Crear opciones del componente
     */
    public static function createOptionsApi(array $options = []): array
    {
        $defaultOptions = [
            'csrf_token' => csrf_token(),
            'base_url' => '/',
            'ajax_url' => null
        ];

        return array_merge($defaultOptions, $options);
    }
}
