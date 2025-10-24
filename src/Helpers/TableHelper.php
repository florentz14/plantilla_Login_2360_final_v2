<?php

namespace App\Helpers;

/**
 * Helper genérico para crear tablas reutilizables
 * Compatible con cualquier módulo del sistema
 * Versión simplificada sin métodos específicos
 */
class TableHelper
{
    /**
     * Crear configuración básica de tabla genérica
     */
    public static function createTable(array $config): array
    {
        // Validar configuración requerida
        if (!isset($config['id'])) {
            throw new \InvalidArgumentException('El parámetro "id" es requerido');
        }

        if (!isset($config['columns']) || !is_array($config['columns'])) {
            throw new \InvalidArgumentException('El parámetro "columns" es requerido y debe ser un array');
        }

        $defaultConfig = [
            'data_key' => 'id',
            'selectable' => false,
            'sortable' => true,
            'searchable' => true,
            'filterable' => false,
            'export_enabled' => false,
            'bulk_actions_enabled' => false,
            'pagination' => true,
            'actions' => [],
            'filters' => [],
            'size' => 'md',
            'striped' => true,
            'hover' => true,
            'bordered' => false,
            'compact' => false,
            'rounded' => true,
            'shadow' => true,
            'loading' => false,
            'empty_message' => 'No se encontraron registros',
            'search_placeholder' => 'Buscar...',
            'search_fields' => [],
            'export_formats' => ['csv', 'excel'],
            'bulk_actions' => [],
            'pagination_sizes' => [10, 25, 50, 100],
            'default_sort' => null,
            'sortable_fields' => [],
            'filter_operators' => [
                'equals' => 'Igual a',
                'contains' => 'Contiene',
                'starts_with' => 'Comienza con',
                'ends_with' => 'Termina con',
                'greater_than' => 'Mayor que',
                'less_than' => 'Menor que'
            ],
            'action_icons' => [
                'view' => 'bi-eye',
                'edit' => 'bi-pencil',
                'delete' => 'bi-trash',
                'copy' => 'bi-copy'
            ]
        ];

        return array_merge_recursive($defaultConfig, $config);
    }

    /**
     * Crear configuración de tabla simple
     */
    public static function simpleTable(string $id, array $columns, array $options = []): array
    {
        $config = [
            'id' => $id,
            'columns' => $columns
        ];

        return self::createTable(array_merge($config, $options));
    }

    /**
     * Crear configuración de tabla con acciones básicas
     */
    public static function tableWithActions(string $id, array $columns, array $actions = [], array $options = []): array
    {
        $config = [
            'id' => $id,
            'columns' => $columns,
            'actions' => $actions,
            'selectable' => !empty($actions)
        ];

        return self::createTable(array_merge($config, $options));
    }

    /**
     * Crear configuración de tabla con filtros
     */
    public static function tableWithFilters(string $id, array $columns, array $filters = [], array $options = []): array
    {
        $config = [
            'id' => $id,
            'columns' => $columns,
            'filters' => $filters,
            'filterable' => !empty($filters)
        ];

        return self::createTable(array_merge($config, $options));
    }

    /**
     * Crear configuración de tabla completa (con todas las funcionalidades)
     */
    public static function fullTable(string $id, array $columns, array $options = []): array
    {
        $config = [
            'id' => $id,
            'columns' => $columns,
            'selectable' => true,
            'sortable' => true,
            'searchable' => true,
            'filterable' => true,
            'export_enabled' => true,
            'bulk_actions_enabled' => true,
            'pagination' => true
        ];

        return self::createTable(array_merge($config, $options));
    }

    /**
     * Crear columnas básicas
     */
    public static function createColumns(array $fields, array $options = []): array
    {
        $columns = [];
        
        foreach ($fields as $field => $config) {
            if (is_string($field)) {
                // Formato: 'field' => 'Label'
                $columns[] = [
                    'key' => $field,
                    'label' => is_string($config) ? $config : ucfirst($field),
                    'sortable' => true,
                    ...$options
                ];
            } elseif (is_array($config)) {
                // Formato: ['key' => 'field', 'label' => 'Label', ...]
                $columns[] = array_merge($config, $options);
            }
        }

        return $columns;
    }

    /**
     * Crear filtros básicos
     */
    public static function createFilters(array $filterConfig): array
    {
        $filters = [];
        
        foreach ($filterConfig as $key => $config) {
            if (is_string($key)) {
                $filters[] = [
                    'key' => $key,
                    'label' => is_string($config) ? $config : ucfirst($key),
                    'type' => 'select',
                    'options' => is_array($config) ? $config : []
                ];
            } elseif (is_array($config)) {
                $filters[] = $config;
            }
        }

        return $filters;
    }

    /**
     * Crear acciones básicas
     */
    public static function createActions(array $actionConfig): array
    {
        $actions = [];
        
        foreach ($actionConfig as $type => $config) {
            $defaultAction = [
                'type' => 'button',
                'title' => ucfirst($type),
                'icon' => self::getDefaultIcon($type),
                'class' => self::getDefaultClass($type),
                'onclick' => null,
                'url' => null
            ];

            if (is_string($config)) {
                // Formato: 'edit' => '/users/{id}/edit'
                $defaultAction['url'] = $config;
                $actions[] = $defaultAction;
            } elseif (is_array($config)) {
                // Formato: ['type' => 'link', 'url' => '/users/{id}', ...]
                $actions[] = array_merge($defaultAction, $config);
            }
        }

        return $actions;
    }

    /**
     * Crear paginación básica
     */
    public static function createPagination(int $currentPage, int $totalPages, string $baseUrl, array $params = []): array
    {
        return [
            'current_page' => $currentPage,
            'total_pages' => $totalPages,
            'base_url' => $baseUrl,
            'params' => $params,
            'show_first_last' => true,
            'show_prev_next' => true,
            'max_visible' => 5
        ];
    }

    /**
     * Formatear datos según configuración de columnas
     */
    public static function formatData(array $data, array $columns): array
    {
        $formattedData = [];
        
        foreach ($data as $row) {
            $formattedRow = [];
            
            foreach ($columns as $column) {
                $key = $column['key'];
                $value = $row[$key] ?? '';
                
                // Aplicar formateador si existe
                if (isset($column['formatter'])) {
                    $value = self::applyFormatter($value, $column, $row);
                }
                
                $formattedRow[$key] = $value;
            }
            
            $formattedData[] = $formattedRow;
        }
        
        return $formattedData;
    }

    /**
     * Crear opciones de configuración
     */
    public static function createOptions(array $options = []): array
    {
        return [
            'responsive' => true,
            'loading' => false,
            'empty_message' => 'No se encontraron registros',
            'search_placeholder' => 'Buscar...',
            'export_formats' => ['csv', 'excel'],
            'pagination_sizes' => [10, 25, 50, 100],
            ...$options
        ];
    }

    /**
     * Obtener icono por defecto según tipo de acción
     */
    private static function getDefaultIcon(string $type): string
    {
        $icons = [
            'view' => 'bi-eye',
            'edit' => 'bi-pencil',
            'delete' => 'bi-trash',
            'copy' => 'bi-copy',
            'download' => 'bi-download',
            'upload' => 'bi-upload',
            'print' => 'bi-printer',
            'share' => 'bi-share',
            'lock' => 'bi-lock',
            'unlock' => 'bi-unlock'
        ];

        return $icons[$type] ?? 'bi-gear';
    }

    /**
     * Obtener clase CSS por defecto según tipo de acción
     */
    private static function getDefaultClass(string $type): string
    {
        $classes = [
            'view' => 'text-blue-600 hover:text-blue-900',
            'edit' => 'text-indigo-600 hover:text-indigo-900',
            'delete' => 'text-red-600 hover:text-red-900',
            'copy' => 'text-gray-600 hover:text-gray-900',
            'download' => 'text-green-600 hover:text-green-900',
            'upload' => 'text-purple-600 hover:text-purple-900',
            'print' => 'text-gray-600 hover:text-gray-900',
            'share' => 'text-blue-600 hover:text-blue-900',
            'lock' => 'text-red-600 hover:text-red-900',
            'unlock' => 'text-green-600 hover:text-green-900'
        ];

        return $classes[$type] ?? 'text-gray-600 hover:text-gray-900';
    }

    /**
     * Aplicar formateador a un valor
     */
    private static function applyFormatter($value, array $column, array $row)
    {
        $formatter = $column['formatter'];
        
        if (is_callable($formatter)) {
            return $formatter($value, $row);
        }
        
        switch ($formatter) {
            case 'date':
                return $value ? date('d/m/Y', strtotime($value)) : '';
            case 'datetime':
                return $value ? date('d/m/Y H:i', strtotime($value)) : '';
            case 'currency':
                return '$' . number_format($value, 2);
            case 'number':
                return number_format($value);
            case 'badge':
                $class = $column['badge_class'] ?? 'bg-gray-100 text-gray-800';
                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ' . $class . '">' . $value . '</span>';
            case 'boolean':
                return $value ? 'Sí' : 'No';
            case 'status':
                $classes = [
                    'active' => 'bg-green-100 text-green-800',
                    'inactive' => 'bg-red-100 text-red-800',
                    'pending' => 'bg-yellow-100 text-yellow-800'
                ];
                $class = $classes[strtolower($value)] ?? 'bg-gray-100 text-gray-800';
                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ' . $class . '">' . ucfirst($value) . '</span>';
            default:
                return $value;
        }
    }

    /**
     * Validar configuración de tabla
     */
    public static function validateConfig(array $config): array
    {
        $errors = [];
        
        if (empty($config['id'])) {
            $errors[] = 'ID de tabla es requerido';
        }
        
        if (empty($config['columns'])) {
            $errors[] = 'Columnas son requeridas';
        }
        
        if (!is_array($config['columns'])) {
            $errors[] = 'Columnas debe ser un array';
        }
        
        foreach ($config['columns'] as $index => $column) {
            if (!isset($column['key'])) {
                $errors[] = "Columna {$index}: 'key' es requerido";
            }
            
            if (!isset($column['label'])) {
                $errors[] = "Columna {$index}: 'label' es requerido";
            }
        }
        
        return $errors;
    }

    /**
     * Generar ID único para tabla
     */
    public static function generateTableId(string $prefix = 'table'): string
    {
        return $prefix . '_' . uniqid();
    }

    /**
     * Crear configuración de tabla desde array de datos
     */
    public static function createFromData(array $data, array $options = []): array
    {
        if (empty($data)) {
            throw new \InvalidArgumentException('Los datos no pueden estar vacíos');
        }
        
        $firstRow = reset($data);
        $columns = [];
        
        foreach (array_keys($firstRow) as $key) {
            $columns[] = [
                'key' => $key,
                'label' => ucfirst(str_replace('_', ' ', $key)),
                'sortable' => true
            ];
        }
        
        $config = [
            'id' => $options['id'] ?? self::generateTableId(),
            'columns' => $columns,
            'data' => $data
        ];
        
        return self::createTable(array_merge($config, $options));
    }
}