<?php

namespace App\Helpers;

/**
 * DataTable - Generic DataTable Helper
 * Imita el comportamiento de PrimeReact DataTable usando PHP y TailwindCSS
 * 
 * @author Florentino Baez
 * @version 1.0.0
 */
class DataTable
{
    /**
     * Configuración por defecto de la tabla
     */
    private static $defaultConfig = [
        'paginator' => true,
        'rows' => 10,
        'sortable' => true,
        'filterable' => true,
        'selectable' => false,
        'exportable' => false,
        'responsive' => true,
        'striped' => true,
        'hover' => true,
        'size' => 'md', // sm, md, lg
        'loading' => false,
        'empty_message' => 'No se encontraron registros',
        'show_current_page_report' => true,
        'current_page_report_template' => 'Mostrando {first} a {last} de {totalRecords} registros',
        'paginator_template' => 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink RowsPerPageDropdown',
        'rows_per_page_options' => [5, 10, 20, 50],
        'global_filter' => true,
        'global_filter_fields' => [],
        'scroll_height' => null,
        'virtual_scroll' => false,
        'lazy' => false,
        'selection_mode' => null, // single, multiple, checkbox, radiobutton
        'data_key' => 'id',
        'meta_key_selection' => true,
        'context_menu' => false,
        'expandable_rows' => false,
        'row_group_mode' => null, // subheader, rowspan
        'sort_mode' => 'single', // single, multiple
        'default_sort_order' => 1, // 1 (ASC), -1 (DESC)
        'remove_sort' => true,
        'frozen_columns' => false,
        'resizable_columns' => false,
        'column_resize_mode' => 'fit', // fit, expand
        'reorderable_columns' => false,
        'auto_layout' => false,
        'table_style' => [],
        'table_class' => '',
        'loading_icon' => 'pi pi-spinner',
        'show_gridlines' => true,
        'column_toggle' => false,
        'export_function' => null,
        'state_storage' => 'session', // session, local, none
        'state_key' => 'dt-state',
        'edit_mode' => null, // cell, row
        'edit_init_complete' => null,
        'is_data_selectable' => null,
        'csv_separator' => ',',
        'export_filename' => 'data',
        'filter_delay' => 300,
        'filter_locale' => 'es',
        'compare_selection_by' => 'deepEquals',
        'breakpoint' => '960px',
        'show_header' => true,
        'show_footer' => false,
        'custom_actions' => [],
        'bulk_actions' => [],
        'row_actions' => [],
        'css_classes' => [
            'table' => 'min-w-full divide-y divide-gray-200',
            'header' => 'bg-gray-50',
            'header_cell' => 'px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider',
            'body' => 'bg-white divide-y divide-gray-200',
            'row' => 'hover:bg-gray-50 transition-colors duration-150',
            'cell' => 'px-6 py-4 whitespace-nowrap text-sm text-gray-900',
            'pagination' => 'bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6',
            'filters' => 'bg-white p-4 border-b border-gray-200',
            'toolbar' => 'bg-white p-4 border-b border-gray-200 flex items-center justify-between',
            'loading' => 'absolute inset-0 bg-white bg-opacity-75 flex items-center justify-center z-10',
            'empty' => 'text-center py-8 text-gray-500'
        ]
    ];

    /**
     * Crear configuración de tabla genérica
     * 
     * @param array $config Configuración de la tabla
     * @return array Configuración completa para el componente de tabla
     */
    public static function createTable(array $config): array
    {
        // Validar configuración requerida
        if (!isset($config['data'])) {
            throw new \InvalidArgumentException('El parámetro "data" es requerido');
        }

        if (!isset($config['columns']) || !is_array($config['columns'])) {
            throw new \InvalidArgumentException('El parámetro "columns" es requerido y debe ser un array');
        }

        // Combinar configuración con valores por defecto
        $tableConfig = array_merge(self::$defaultConfig, $config);

        // Procesar datos
        $tableConfig['data'] = self::processData($tableConfig['data']);

        // Procesar columnas
        $tableConfig['columns'] = self::processColumns($tableConfig['columns']);

        // Configurar paginación si está habilitada
        if ($tableConfig['paginator'] && isset($config['pagination'])) {
            $tableConfig['pagination'] = self::processPagination($config['pagination'], $tableConfig);
        }

        // Configurar filtros si están habilitados
        if ($tableConfig['filterable']) {
            $tableConfig['filters'] = self::processFilters($tableConfig);
        }

        // Configurar ordenamiento si está habilitado
        if ($tableConfig['sortable']) {
            $tableConfig['sort'] = self::processSort($tableConfig);
        }

        // Configurar selección si está habilitada
        if ($tableConfig['selectable']) {
            $tableConfig['selection'] = self::processSelection($tableConfig);
        }

        // Configurar exportación si está habilitada
        if ($tableConfig['exportable']) {
            $tableConfig['export'] = self::processExport($tableConfig);
        }

        // Generar ID único para la tabla
        $tableConfig['table_id'] = $config['table_id'] ?? 'datatable_' . uniqid();

        return $tableConfig;
    }

    /**
     * Procesar datos de la tabla
     */
    private static function processData($data): array
    {
        if (is_array($data)) {
            return $data;
        }

        // Si es un objeto con método toArray()
        if (is_object($data) && method_exists($data, 'toArray')) {
            return $data->toArray();
        }

        // Si es un objeto con propiedades públicas
        if (is_object($data)) {
            return json_decode(json_encode($data), true);
        }

        return [];
    }

    /**
     * Procesar configuración de columnas
     */
    private static function processColumns(array $columns): array
    {
        $processedColumns = [];

        foreach ($columns as $key => $column) {
            // Si la columna es solo un string, convertirla a array
            if (is_string($column)) {
                $column = ['field' => $column, 'header' => ucfirst($column)];
            }

            // Configuración por defecto de columna
            $columnDefaults = [
                'field' => is_string($key) ? $key : $column['field'],
                'header' => $column['header'] ?? ucfirst($column['field']),
                'sortable' => $column['sortable'] ?? true,
                'filterable' => $column['filterable'] ?? true,
                'filter_type' => $column['filter_type'] ?? 'text', // text, select, date, number, boolean
                'filter_options' => $column['filter_options'] ?? [],
                'body_template' => $column['body_template'] ?? null,
                'header_template' => $column['header_template'] ?? null,
                'footer_template' => $column['footer_template'] ?? null,
                'exportable' => $column['exportable'] ?? true,
                'hidden' => $column['hidden'] ?? false,
                'frozen' => $column['frozen'] ?? false,
                'align' => $column['align'] ?? 'left', // left, center, right
                'width' => $column['width'] ?? null,
                'min_width' => $column['min_width'] ?? null,
                'max_width' => $column['max_width'] ?? null,
                'resizable' => $column['resizable'] ?? true,
                'reorderable' => $column['reorderable'] ?? true,
                'sort_field' => $column['sort_field'] ?? null,
                'filter_field' => $column['filter_field'] ?? null,
                'filter_match_mode' => $column['filter_match_mode'] ?? 'contains', // startsWith, contains, endsWith, equals, notEquals, in
                'filter_element' => $column['filter_element'] ?? null,
                'filter_header_template' => $column['filter_header_template'] ?? null,
                'filter_footer_template' => $column['filter_footer_template'] ?? null,
                'filter_clear_template' => $column['filter_clear_template'] ?? null,
                'filter_apply_template' => $column['filter_apply_template'] ?? null,
                'filter_menu_style' => $column['filter_menu_style'] ?? [],
                'filter_menu_class' => $column['filter_menu_class'] ?? '',
                'show_filter_menu' => $column['show_filter_menu'] ?? true,
                'show_filter_operator' => $column['show_filter_operator'] ?? true,
                'show_clear_button' => $column['show_clear_button'] ?? true,
                'show_apply_button' => $column['show_apply_button'] ?? true,
                'show_match_modes' => $column['show_match_modes'] ?? true,
                'show_add_button' => $column['show_add_button'] ?? true,
                'match_mode_options' => $column['match_mode_options'] ?? [],
                'max_constraints' => $column['max_constraints'] ?? 2,
                'exclude_global_filter' => $column['exclude_global_filter'] ?? false,
                'filter_header_style' => $column['filter_header_style'] ?? [],
                'filter_header_class' => $column['filter_header_class'] ?? '',
                'style' => $column['style'] ?? [],
                'class' => $column['class'] ?? '',
                'header_style' => $column['header_style'] ?? [],
                'header_class' => $column['header_class'] ?? '',
                'body_style' => $column['body_style'] ?? [],
                'body_class' => $column['body_class'] ?? '',
                'footer_style' => $column['footer_style'] ?? [],
                'footer_class' => $column['footer_class'] ?? '',
                'column_key' => $column['column_key'] ?? null,
                'row_reorder' => $column['row_reorder'] ?? false,
                'row_editor' => $column['row_editor'] ?? false,
                'editor' => $column['editor'] ?? null,
                'editor_validator' => $column['editor_validator'] ?? null,
                'editor_validator_event' => $column['editor_validator_event'] ?? 'click',
                'on_before_cell_edit_init' => $column['on_before_cell_edit_init'] ?? null,
                'on_cell_edit_init' => $column['on_cell_edit_init'] ?? null,
                'on_cell_edit_complete' => $column['on_cell_edit_complete'] ?? null,
                'on_cell_edit_cancel' => $column['on_cell_edit_cancel'] ?? null
            ];

            $processedColumns[] = array_merge($columnDefaults, $column);
        }

        return $processedColumns;
    }

    /**
     * Procesar configuración de paginación
     */
    private static function processPagination(array $pagination, array $config): array
    {
        $paginationDefaults = [
            'rows' => $config['rows'],
            'first' => 0,
            'total_records' => 0,
            'current_page' => 1,
            'last_page' => 1,
            'per_page' => $config['rows'],
            'from' => 1,
            'to' => 0,
            'left_content' => null,
            'right_content' => null,
            'template' => $config['paginator_template'],
            'page_link_size' => 5,
            'always_show' => true
        ];

        return array_merge($paginationDefaults, $pagination);
    }

    /**
     * Procesar configuración de filtros
     */
    private static function processFilters(array $config): array
    {
        return [
            'global_filter_fields' => $config['global_filter_fields'],
            'filter_delay' => $config['filter_delay'],
            'filter_locale' => $config['filter_locale']
        ];
    }

    /**
     * Procesar configuración de ordenamiento
     */
    private static function processSort(array $config): array
    {
        return [
            'sort_mode' => $config['sort_mode'],
            'default_sort_order' => $config['default_sort_order'],
            'remove_sort' => $config['remove_sort'],
            'sort_field' => $config['sort_field'] ?? null,
            'sort_order' => $config['sort_order'] ?? 1,
            'multi_sort_meta' => $config['multi_sort_meta'] ?? []
        ];
    }

    /**
     * Procesar configuración de selección
     */
    private static function processSelection(array $config): array
    {
        return [
            'selection_mode' => $config['selection_mode'],
            'data_key' => $config['data_key'],
            'meta_key_selection' => $config['meta_key_selection'],
            'selection' => $config['selection'] ?? null,
            'on_selection_change' => $config['on_selection_change'] ?? null,
            'is_data_selectable' => $config['is_data_selectable'],
            'compare_selection_by' => $config['compare_selection_by'],
            'row_class_name' => $config['row_class_name'] ?? null,
            'selection_auto_focus' => $config['selection_auto_focus'] ?? true
        ];
    }

    /**
     * Procesar configuración de exportación
     */
    private static function processExport(array $config): array
    {
        return [
            'export_function' => $config['export_function'],
            'export_filename' => $config['export_filename'],
            'csv_separator' => $config['csv_separator'],
            'export_formats' => $config['export_formats'] ?? ['csv', 'excel', 'pdf']
        ];
    }

    /**
     * Generar HTML para la tabla
     */
    public static function renderTable(array $config): string
    {
        $html = self::renderTableContainer($config);
        return $html;
    }

    /**
     * Renderizar contenedor principal de la tabla
     */
    private static function renderTableContainer(array $config): string
    {
        $tableId = $config['table_id'];
        $classes = $config['css_classes'];
        
        $html = "<div id=\"{$tableId}\" class=\"datatable-wrapper\">";
        
        // Toolbar
        if (!empty($config['custom_actions']) || !empty($config['bulk_actions']) || $config['exportable']) {
            $html .= self::renderToolbar($config);
        }

        // Filtros globales
        if ($config['global_filter'] && $config['filterable']) {
            $html .= self::renderGlobalFilter($config);
        }

        // Loading overlay
        if ($config['loading']) {
            $html .= "<div class=\"{$classes['loading']}\">
                <div class=\"flex items-center\">
                    <div class=\"animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mr-3\"></div>
                    <span class=\"text-gray-600\">Cargando...</span>
                </div>
            </div>";
        }

        // Tabla
        $html .= "<div class=\"overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg\">";
        $html .= "<table class=\"{$classes['table']}\">";
        
        // Header
        if ($config['show_header']) {
            $html .= self::renderHeader($config);
        }
        
        // Body
        $html .= self::renderBody($config);
        
        // Footer
        if ($config['show_footer']) {
            $html .= self::renderFooter($config);
        }
        
        $html .= "</table>";
        $html .= "</div>";

        // Paginación
        if ($config['paginator'] && !empty($config['pagination'])) {
            $html .= self::renderPagination($config);
        }

        $html .= "</div>";

        return $html;
    }

    /**
     * Renderizar toolbar
     */
    private static function renderToolbar(array $config): string
    {
        $classes = $config['css_classes'];
        
        $html = "<div class=\"{$classes['toolbar']}\">";
        
        // Acciones izquierda
        $html .= "<div class=\"flex items-center space-x-2\">";
        
        // Acciones personalizadas
        foreach ($config['custom_actions'] as $action) {
            $html .= self::renderAction($action);
        }
        
        // Acciones masivas
        if (!empty($config['bulk_actions'])) {
            $html .= self::renderBulkActions($config['bulk_actions']);
        }
        
        $html .= "</div>";
        
        // Acciones derecha
        $html .= "<div class=\"flex items-center space-x-2\">";
        
        // Toggle de columnas
        if ($config['column_toggle']) {
            $html .= self::renderColumnToggle($config);
        }
        
        // Exportar
        if ($config['exportable']) {
            $html .= self::renderExportButton($config);
        }
        
        $html .= "</div>";
        
        $html .= "</div>";

        return $html;
    }

    /**
     * Renderizar filtro global
     */
    private static function renderGlobalFilter(array $config): string
    {
        $classes = $config['css_classes'];
        $tableId = $config['table_id'];
        
        return "<div class=\"{$classes['filters']}\">
            <div class=\"max-w-md\">
                <label for=\"{$tableId}_global_filter\" class=\"sr-only\">Buscar</label>
                <div class=\"relative\">
                    <div class=\"absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none\">
                        <svg class=\"h-5 w-5 text-gray-400\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z\"></path>
                        </svg>
                    </div>
                    <input id=\"{$tableId}_global_filter\" 
                           type=\"text\" 
                           class=\"block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 sm:text-sm\" 
                           placeholder=\"Buscar en todos los campos...\"
                           data-table-id=\"{$tableId}\">
                </div>
            </div>
        </div>";
    }

    /**
     * Renderizar header de la tabla
     */
    private static function renderHeader(array $config): string
    {
        $classes = $config['css_classes'];
        
        $html = "<thead class=\"{$classes['header']}\">";
        $html .= "<tr>";

        // Columna de selección
        if ($config['selectable'] && $config['selection']['selection_mode'] === 'multiple') {
            $html .= "<th class=\"{$classes['header_cell']}\">
                <input type=\"checkbox\" class=\"rounded border-gray-300 text-blue-600 focus:ring-blue-500\" data-select-all>
            </th>";
        }

        // Columnas de datos
        foreach ($config['columns'] as $column) {
            if ($column['hidden']) continue;

            $headerClass = $classes['header_cell'];
            if (!empty($column['header_class'])) {
                $headerClass .= ' ' . $column['header_class'];
            }

            $sortableClass = '';
            $sortableAttrs = '';
            if ($column['sortable'] && $config['sortable']) {
                $sortableClass = ' cursor-pointer hover:bg-gray-100 select-none';
                $sortableAttrs = 'data-sortable="true" data-field="' . $column['field'] . '"';
            }

            $html .= "<th class=\"{$headerClass}{$sortableClass}\" {$sortableAttrs}>";
            
            if ($column['header_template']) {
                $html .= $column['header_template'];
            } else {
                $html .= "<div class=\"flex items-center justify-between\">";
                $html .= "<span>" . htmlspecialchars($column['header']) . "</span>";
                
                if ($column['sortable'] && $config['sortable']) {
                    $html .= "<svg class=\"w-4 h-4 ml-2 text-gray-400\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4\"></path>
                    </svg>";
                }
                
                $html .= "</div>";
            }
            
            $html .= "</th>";
        }

        // Columna de acciones
        if (!empty($config['row_actions'])) {
            $html .= "<th class=\"{$classes['header_cell']}\">Acciones</th>";
        }

        $html .= "</tr>";

        // Fila de filtros si están habilitados
        if ($config['filterable']) {
            $html .= self::renderFilterRow($config);
        }

        $html .= "</thead>";

        return $html;
    }

    /**
     * Renderizar fila de filtros
     */
    private static function renderFilterRow(array $config): string
    {
        $html = "<tr class=\"bg-gray-25\">";

        // Columna de selección
        if ($config['selectable'] && $config['selection']['selection_mode'] === 'multiple') {
            $html .= "<th class=\"px-6 py-2\"></th>";
        }

        // Filtros de columnas
        foreach ($config['columns'] as $column) {
            if ($column['hidden']) continue;

            $html .= "<th class=\"px-6 py-2\">";
            
            if ($column['filterable']) {
                $fieldName = $column['field'];
                $filterType = $column['filter_type'];
                
                switch ($filterType) {
                    case 'text':
                        $html .= "<input type=\"text\" 
                                        class=\"w-full px-2 py-1 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500\" 
                                        placeholder=\"Filtrar...\" 
                                        data-filter-field=\"{$fieldName}\">";
                        break;
                    
                    case 'select':
                        $html .= "<select class=\"w-full px-2 py-1 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500\" 
                                         data-filter-field=\"{$fieldName}\">
                            <option value=\"\">Todos</option>";
                        
                        foreach ($column['filter_options'] as $value => $label) {
                            $html .= "<option value=\"{$value}\">{$label}</option>";
                        }
                        
                        $html .= "</select>";
                        break;
                    
                    case 'date':
                        $html .= "<input type=\"date\" 
                                        class=\"w-full px-2 py-1 text-xs border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500\" 
                                        data-filter-field=\"{$fieldName}\">";
                        break;
                }
            }
            
            $html .= "</th>";
        }

        // Columna de acciones
        if (!empty($config['row_actions'])) {
            $html .= "<th class=\"px-6 py-2\">
                <button type=\"button\" 
                        class=\"text-xs text-gray-500 hover:text-gray-700\"
                        onclick=\"clearFilters()\">
                    Limpiar
                </button>
            </th>";
        }

        $html .= "</tr>";

        return $html;
    }

    /**
     * Renderizar body de la tabla
     */
    private static function renderBody(array $config): string
    {
        $classes = $config['css_classes'];
        $data = $config['data'];
        
        $html = "<tbody class=\"{$classes['body']}\">";

        if (empty($data)) {
            $colSpan = count($config['columns']);
            if ($config['selectable']) $colSpan++;
            if (!empty($config['row_actions'])) $colSpan++;
            
            $html .= "<tr><td colspan=\"{$colSpan}\" class=\"{$classes['empty']}\">";
            $html .= $config['empty_message'];
            $html .= "</td></tr>";
        } else {
            foreach ($data as $index => $row) {
                $html .= self::renderRow($row, $index, $config);
            }
        }

        $html .= "</tbody>";

        return $html;
    }

    /**
     * Renderizar una fila de datos
     */
    private static function renderRow($row, int $index, array $config): string
    {
        $classes = $config['css_classes'];
        $rowData = is_array($row) ? $row : (array) $row;
        $dataKey = $config['data_key'];
        $rowId = $rowData[$dataKey] ?? $index;
        
        $html = "<tr class=\"{$classes['row']}\" data-row-key=\"{$rowId}\">";

        // Columna de selección
        if ($config['selectable']) {
            $html .= "<td class=\"{$classes['cell']}\">";
            
            if ($config['selection']['selection_mode'] === 'multiple') {
                $html .= "<input type=\"checkbox\" 
                                class=\"rounded border-gray-300 text-blue-600 focus:ring-blue-500\" 
                                value=\"{$rowId}\" 
                                data-select-row>";
            } elseif ($config['selection']['selection_mode'] === 'single') {
                $html .= "<input type=\"radio\" 
                                name=\"table_selection\" 
                                class=\"border-gray-300 text-blue-600 focus:ring-blue-500\" 
                                value=\"{$rowId}\" 
                                data-select-row>";
            }
            
            $html .= "</td>";
        }

        // Columnas de datos
        foreach ($config['columns'] as $column) {
            if ($column['hidden']) continue;

            $field = $column['field'];
            $value = $rowData[$field] ?? '';
            
            $cellClass = $classes['cell'];
            if (!empty($column['body_class'])) {
                $cellClass .= ' ' . $column['body_class'];
            }

            // Aplicar alineación
            if ($column['align'] === 'center') {
                $cellClass .= ' text-center';
            } elseif ($column['align'] === 'right') {
                $cellClass .= ' text-right';
            }

            $html .= "<td class=\"{$cellClass}\">";
            
            if ($column['body_template']) {
                // Evaluar template con contexto
                $html .= self::evaluateTemplate($column['body_template'], $rowData, $value);
            } else {
                $html .= htmlspecialchars($value);
            }
            
            $html .= "</td>";
        }

        // Columna de acciones
        if (!empty($config['row_actions'])) {
            $html .= "<td class=\"{$classes['cell']}\">";
            $html .= "<div class=\"flex items-center space-x-2\">";
            
            foreach ($config['row_actions'] as $action) {
                $html .= self::renderRowAction($action, $rowData);
            }
            
            $html .= "</div>";
            $html .= "</td>";
        }

        $html .= "</tr>";

        return $html;
    }

    /**
     * Renderizar footer de la tabla
     */
    private static function renderFooter(array $config): string
    {
        $html = "<tfoot class=\"bg-gray-50\">";
        $html .= "<tr>";

        // Columna de selección
        if ($config['selectable']) {
            $html .= "<td class=\"px-6 py-3\"></td>";
        }

        // Columnas de datos
        foreach ($config['columns'] as $column) {
            if ($column['hidden']) continue;

            $html .= "<td class=\"px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider\">";
            
            if ($column['footer_template']) {
                $html .= $column['footer_template'];
            }
            
            $html .= "</td>";
        }

        // Columna de acciones
        if (!empty($config['row_actions'])) {
            $html .= "<td class=\"px-6 py-3\"></td>";
        }

        $html .= "</tr>";
        $html .= "</tfoot>";

        return $html;
    }

    /**
     * Renderizar paginación
     */
    private static function renderPagination(array $config): string
    {
        $pagination = $config['pagination'];
        $classes = $config['css_classes'];
        
        $html = "<div class=\"{$classes['pagination']}\">";
        
        // Información de registros
        if ($config['show_current_page_report']) {
            $template = $config['current_page_report_template'];
            $reportText = str_replace(
                ['{first}', '{last}', '{totalRecords}'],
                [$pagination['from'], $pagination['to'], $pagination['total_records']],
                $template
            );
            
            $html .= "<div class=\"flex-1 flex justify-between sm:hidden\">";
            $html .= "<span class=\"text-sm text-gray-700\">{$reportText}</span>";
            $html .= "</div>";
            
            $html .= "<div class=\"hidden sm:flex-1 sm:flex sm:items-center sm:justify-between\">";
            $html .= "<div>";
            $html .= "<p class=\"text-sm text-gray-700\">{$reportText}</p>";
            $html .= "</div>";
        }
        
        // Controles de paginación
        $html .= "<div class=\"flex items-center space-x-2\">";
        
        // Selector de filas por página
        if (in_array('RowsPerPageDropdown', explode(' ', $pagination['template']))) {
            $html .= "<div class=\"flex items-center space-x-2\">";
            $html .= "<label class=\"text-sm text-gray-700\">Mostrar</label>";
            $html .= "<select class=\"border-gray-300 rounded-md text-sm focus:ring-blue-500 focus:border-blue-500\" data-rows-per-page>";
            
            foreach ($config['rows_per_page_options'] as $option) {
                $selected = $option == $pagination['rows'] ? 'selected' : '';
                $html .= "<option value=\"{$option}\" {$selected}>{$option}</option>";
            }
            
            $html .= "</select>";
            $html .= "<label class=\"text-sm text-gray-700\">por página</label>";
            $html .= "</div>";
        }
        
        // Navegación de páginas
        $html .= "<nav class=\"relative z-0 inline-flex rounded-md shadow-sm -space-x-px\" aria-label=\"Pagination\">";
        
        // Primera página
        if (in_array('FirstPageLink', explode(' ', $pagination['template']))) {
            $disabled = $pagination['current_page'] <= 1 ? 'disabled' : '';
            $disabledClass = $disabled ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'bg-white text-gray-500 hover:bg-gray-50';
            
            $html .= "<button type=\"button\" 
                             class=\"relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 {$disabledClass} text-sm font-medium\" 
                             data-page=\"1\" 
                             {$disabled}>
                <span class=\"sr-only\">Primera página</span>
                <svg class=\"h-5 w-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M11 19l-7-7 7-7m8 14l-7-7 7-7\"></path>
                </svg>
            </button>";
        }
        
        // Página anterior
        if (in_array('PrevPageLink', explode(' ', $pagination['template']))) {
            $disabled = $pagination['current_page'] <= 1 ? 'disabled' : '';
            $disabledClass = $disabled ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'bg-white text-gray-500 hover:bg-gray-50';
            $prevPage = max(1, $pagination['current_page'] - 1);
            
            $html .= "<button type=\"button\" 
                             class=\"relative inline-flex items-center px-2 py-2 border border-gray-300 {$disabledClass} text-sm font-medium\" 
                             data-page=\"{$prevPage}\" 
                             {$disabled}>
                <span class=\"sr-only\">Página anterior</span>
                <svg class=\"h-5 w-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 19l-7-7 7-7\"></path>
                </svg>
            </button>";
        }
        
        // Enlaces de páginas
        if (in_array('PageLinks', explode(' ', $pagination['template']))) {
            $startPage = max(1, $pagination['current_page'] - floor($pagination['page_link_size'] / 2));
            $endPage = min($pagination['last_page'], $startPage + $pagination['page_link_size'] - 1);
            
            if ($endPage - $startPage + 1 < $pagination['page_link_size']) {
                $startPage = max(1, $endPage - $pagination['page_link_size'] + 1);
            }
            
            for ($i = $startPage; $i <= $endPage; $i++) {
                $current = $i == $pagination['current_page'];
                $currentClass = $current 
                    ? 'z-10 bg-blue-50 border-blue-500 text-blue-600' 
                    : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50';
                
                $html .= "<button type=\"button\" 
                                 class=\"relative inline-flex items-center px-4 py-2 border {$currentClass} text-sm font-medium\" 
                                 data-page=\"{$i}\">
                    {$i}
                </button>";
            }
        }
        
        // Página siguiente
        if (in_array('NextPageLink', explode(' ', $pagination['template']))) {
            $disabled = $pagination['current_page'] >= $pagination['last_page'] ? 'disabled' : '';
            $disabledClass = $disabled ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'bg-white text-gray-500 hover:bg-gray-50';
            $nextPage = min($pagination['last_page'], $pagination['current_page'] + 1);
            
            $html .= "<button type=\"button\" 
                             class=\"relative inline-flex items-center px-2 py-2 border border-gray-300 {$disabledClass} text-sm font-medium\" 
                             data-page=\"{$nextPage}\" 
                             {$disabled}>
                <span class=\"sr-only\">Página siguiente</span>
                <svg class=\"h-5 w-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 5l7 7-7 7\"></path>
                </svg>
            </button>";
        }
        
        // Última página
        if (in_array('LastPageLink', explode(' ', $pagination['template']))) {
            $disabled = $pagination['current_page'] >= $pagination['last_page'] ? 'disabled' : '';
            $disabledClass = $disabled ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'bg-white text-gray-500 hover:bg-gray-50';
            
            $html .= "<button type=\"button\" 
                             class=\"relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 {$disabledClass} text-sm font-medium\" 
                             data-page=\"{$pagination['last_page']}\" 
                             {$disabled}>
                <span class=\"sr-only\">Última página</span>
                <svg class=\"h-5 w-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M13 5l7 7-7 7M5 5l7 7-7 7\"></path>
                </svg>
            </button>";
        }
        
        $html .= "</nav>";
        $html .= "</div>";
        
        if ($config['show_current_page_report']) {
            $html .= "</div>";
        }
        
        $html .= "</div>";

        return $html;
    }

    /**
     * Renderizar acción personalizada
     */
    private static function renderAction(array $action): string
    {
        $type = $action['type'] ?? 'button';
        $label = $action['label'] ?? 'Acción';
        $icon = $action['icon'] ?? '';
        $class = $action['class'] ?? 'bg-blue-600 hover:bg-blue-700 text-white';
        $onclick = $action['onclick'] ?? '';
        $disabled = $action['disabled'] ?? false;
        
        $disabledAttr = $disabled ? 'disabled' : '';
        $disabledClass = $disabled ? 'opacity-50 cursor-not-allowed' : '';
        
        return "<button type=\"{$type}\" 
                       class=\"inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md {$class} {$disabledClass} focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500\" 
                       onclick=\"{$onclick}\" 
                       {$disabledAttr}>
            {$icon}
            {$label}
        </button>";
    }

    /**
     * Renderizar acciones masivas
     */
    private static function renderBulkActions(array $actions): string
    {
        $html = "<div class=\"relative inline-block text-left\">";
        $html .= "<button type=\"button\" 
                         class=\"inline-flex justify-center w-full rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500\" 
                         data-bulk-actions-toggle>
            Acciones masivas
            <svg class=\"-mr-1 ml-2 h-5 w-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M19 9l-7 7-7-7\"></path>
            </svg>
        </button>";

        $html .= "<div class=\"origin-top-left absolute left-0 mt-2 w-56 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 hidden\" data-bulk-actions-menu>";
        $html .= "<div class=\"py-1\" role=\"menu\">";

        foreach ($actions as $action) {
            $label = $action['label'] ?? 'Acción';
            $onclick = $action['onclick'] ?? '';
            $icon = $action['icon'] ?? '';
            $class = $action['class'] ?? 'text-gray-700 hover:bg-gray-100';

            $html .= "<button type=\"button\" 
                             class=\"{$class} group flex items-center px-4 py-2 text-sm w-full text-left\" 
                             onclick=\"{$onclick}\" 
                             role=\"menuitem\">
                {$icon}
                {$label}
            </button>";
        }

        $html .= "</div>";
        $html .= "</div>";
        $html .= "</div>";

        return $html;
    }

    /**
     * Renderizar toggle de columnas
     */
    private static function renderColumnToggle(array $config): string
    {
        $html = "<div class=\"relative inline-block text-left\">";
        $html .= "<button type=\"button\" 
                         class=\"inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500\" 
                         data-column-toggle>
            <svg class=\"h-5 w-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2\"></path>
            </svg>
            <span class=\"ml-2\">Columnas</span>
        </button>";

        $html .= "<div class=\"origin-top-right absolute right-0 mt-2 w-56 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 hidden\" data-column-menu>";
        $html .= "<div class=\"py-1\">";

        foreach ($config['columns'] as $index => $column) {
            $checked = !$column['hidden'] ? 'checked' : '';
            $fieldName = $column['field'];
            
            $html .= "<label class=\"flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100\">";
            $html .= "<input type=\"checkbox\" 
                             class=\"rounded border-gray-300 text-blue-600 focus:ring-blue-500 mr-3\" 
                             data-toggle-column=\"{$fieldName}\" 
                             {$checked}>";
            $html .= "<span>{$column['header']}</span>";
            $html .= "</label>";
        }

        $html .= "</div>";
        $html .= "</div>";
        $html .= "</div>";

        return $html;
    }

    /**
     * Renderizar botón de exportar
     */
    private static function renderExportButton(array $config): string
    {
        $exportFormats = $config['export']['export_formats'] ?? ['csv', 'excel'];
        
        if (count($exportFormats) === 1) {
            $format = $exportFormats[0];
            return "<button type=\"button\" 
                           class=\"inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500\" 
                           onclick=\"exportTable('{$format}')\">
                <svg class=\"h-5 w-5 mr-2\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z\"></path>
                </svg>
                Exportar
            </button>";
        }

        $html = "<div class=\"relative inline-block text-left\">";
        $html .= "<button type=\"button\" 
                         class=\"inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500\" 
                         data-export-toggle>
            <svg class=\"h-5 w-5 mr-2\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z\"></path>
            </svg>
            Exportar
            <svg class=\"-mr-1 ml-2 h-5 w-5\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M19 9l-7 7-7-7\"></path>
            </svg>
        </button>";

        $html .= "<div class=\"origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 hidden\" data-export-menu>";
        $html .= "<div class=\"py-1\">";

        $formatLabels = [
            'csv' => 'CSV',
            'excel' => 'Excel',
            'pdf' => 'PDF',
            'json' => 'JSON'
        ];

        foreach ($exportFormats as $format) {
            $label = $formatLabels[$format] ?? strtoupper($format);
            
            $html .= "<button type=\"button\" 
                             class=\"text-gray-700 hover:bg-gray-100 group flex items-center px-4 py-2 text-sm w-full text-left\" 
                             onclick=\"exportTable('{$format}')\">
                {$label}
            </button>";
        }

        $html .= "</div>";
        $html .= "</div>";
        $html .= "</div>";

        return $html;
    }

    /**
     * Renderizar acción de fila
     */
    private static function renderRowAction(array $action, array $rowData): string
    {
        $type = $action['type'] ?? 'button';
        $label = $action['label'] ?? '';
        $icon = $action['icon'] ?? '';
        $class = $action['class'] ?? 'text-blue-600 hover:text-blue-900';
        $onclick = $action['onclick'] ?? '';
        $tooltip = $action['tooltip'] ?? '';
        
        // Reemplazar placeholders en onclick
        foreach ($rowData as $key => $value) {
            $onclick = str_replace("{{$key}}", $value, $onclick);
        }
        
        $tooltipAttr = $tooltip ? "title=\"{$tooltip}\"" : '';
        
        if ($type === 'link') {
            $href = $action['href'] ?? '#';
            
            // Reemplazar placeholders en href
            foreach ($rowData as $key => $value) {
                $href = str_replace("{{$key}}", $value, $href);
            }
            
            return "<a href=\"{$href}\" 
                      class=\"{$class}\" 
                      {$tooltipAttr}>
                {$icon}
                {$label}
            </a>";
        }
        
        return "<button type=\"{$type}\" 
                       class=\"{$class}\" 
                       onclick=\"{$onclick}\" 
                       {$tooltipAttr}>
            {$icon}
            {$label}
        </button>";
    }

    /**
     * Evaluar template con contexto
     */
    private static function evaluateTemplate(string $template, array $rowData, $value): string
    {
        // Reemplazar placeholders simples
        $output = $template;
        
        // Reemplazar {{field}} con valores
        foreach ($rowData as $key => $val) {
            $output = str_replace("{{$key}}", $val, $output);
        }
        
        // Reemplazar {{value}} con el valor de la columna actual
        $output = str_replace('{{value}}', $value, $output);
        
        // Funciones helpers básicas
        $output = preg_replace_callback('/{{date\(([^)]+)\)}}/', function($matches) use ($rowData) {
            $field = trim($matches[1], '"\'');
            $date = $rowData[$field] ?? '';
            return $date ? date('d/m/Y', strtotime($date)) : '';
        }, $output);
        
        $output = preg_replace_callback('/{{currency\(([^)]+)\)}}/', function($matches) use ($rowData) {
            $field = trim($matches[1], '"\'');
            $amount = $rowData[$field] ?? 0;
            return '$' . number_format($amount, 2);
        }, $output);
        
        $output = preg_replace_callback('/{{badge\(([^,]+),\s*([^)]+)\)}}/', function($matches) use ($rowData) {
            $field = trim($matches[1], '"\'');
            $colorMap = trim($matches[2], '"\'');
            $value = $rowData[$field] ?? '';
            
            // Mapeo básico de colores por valor
            $colors = [
                'active' => 'bg-green-100 text-green-800',
                'inactive' => 'bg-red-100 text-red-800',
                'pending' => 'bg-yellow-100 text-yellow-800',
                'success' => 'bg-green-100 text-green-800',
                'error' => 'bg-red-100 text-red-800',
                'warning' => 'bg-yellow-100 text-yellow-800',
                'info' => 'bg-blue-100 text-blue-800'
            ];
            
            $colorClass = $colors[$value] ?? $colors[$colorMap] ?? 'bg-gray-100 text-gray-800';
            
            return "<span class=\"px-2 inline-flex text-xs leading-5 font-semibold rounded-full {$colorClass}\">{$value}</span>";
        }, $output);
        
        return $output;
    }

    /**
     * Generar JavaScript para funcionalidad de la tabla
     */
public static function generateTableScript(array $config): string
{
    $tableId = $config['table_id'];
    
    return "
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const tableId = '{$tableId}';
        const table = document.getElementById(tableId);
        
        if (!table) return;
        
        console.log('🔧 Inicializando DataTable genérico:', tableId);
        
        // Configuración de la tabla
        const config = " . json_encode($config, JSON_UNESCAPED_SLASHES) . ";
        
        // Funcionalidades principales
        initializeSorting(table, config);
        initializeFiltering(table, config);
        initializePagination(table, config);
        initializeSelection(table, config);
        initializeExport(table, config);
        initializeColumnToggle(table, config);
        initializeBulkActions(table, config);
        
        console.log('✅ DataTable genérico inicializado correctamente:', tableId);
    });
    
    // Función de ordenamiento
    function initializeSorting(table, config) {
        if (!config.sortable) return;
        
        const sortableHeaders = table.querySelectorAll('[data-sortable=\"true\"]');
        
        sortableHeaders.forEach(header => {
            header.addEventListener('click', function() {
                const field = this.dataset.field;
                const currentSort = this.dataset.sortDirection || 'asc';
                const newSort = currentSort === 'asc' ? 'desc' : 'asc';
                
                // Limpiar otros headers
                sortableHeaders.forEach(h => {
                    h.dataset.sortDirection = '';
                    h.classList.remove('sort-asc', 'sort-desc');
                });
                
                // Aplicar nuevo sort
                this.dataset.sortDirection = newSort;
                this.classList.add('sort-' + newSort);
                
                // Disparar evento personalizado
                table.dispatchEvent(new CustomEvent('table:sort', {
                    detail: { field, direction: newSort }
                }));
                
                console.log('🔄 Ordenando por:', field, newSort);
            });
        });
    }
    
    // Función de filtrado
    function initializeFiltering(table, config) {
        if (!config.filterable) return;
        
        // Filtro global
        const globalFilter = table.parentElement.querySelector('[data-table-id=\"' + config.table_id + '\"]');
        if (globalFilter) {
            let timeout;
            globalFilter.addEventListener('input', function() {
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    const value = this.value.toLowerCase();
                    
                    table.dispatchEvent(new CustomEvent('table:globalFilter', {
                        detail: { value }
                    }));
                    
                    console.log('🔍 Filtro global:', value);
                }, config.filter_delay || 300);
            });
        }
        
        // Filtros de columna
        const columnFilters = table.querySelectorAll('[data-filter-field]');
        columnFilters.forEach(filter => {
            let timeout;
            filter.addEventListener('input', function() {
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    const field = this.dataset.filterField;
                    const value = this.value;
                    
                    table.dispatchEvent(new CustomEvent('table:columnFilter', {
                        detail: { field, value }
                    }));
                    
                    console.log('🔍 Filtro de columna:', field, value);
                }, config.filter_delay || 300);
            });
        });
    }
    
    // Función de paginación
    function initializePagination(table, config) {
        if (!config.paginator) return;
        
        const paginationButtons = table.parentElement.querySelectorAll('[data-page]');
        const rowsPerPageSelect = table.parentElement.querySelector('[data-rows-per-page]');
        
        paginationButtons.forEach(button => {
            button.addEventListener('click', function() {
                if (this.disabled) return;
                
                const page = parseInt(this.dataset.page);
                
                table.dispatchEvent(new CustomEvent('table:paginate', {
                    detail: { page }
                }));
                
                console.log('📄 Cambio de página:', page);
            });
        });
        
        if (rowsPerPageSelect) {
            rowsPerPageSelect.addEventListener('change', function() {
                const rows = parseInt(this.value);
                
                table.dispatchEvent(new CustomEvent('table:rowsPerPage', {
                    detail: { rows }
                }));
                
                console.log('📋 Filas por página:', rows);
            });
        }
    }
    
    // Función de selección
    function initializeSelection(table, config) {
        if (!config.selectable) return;
        
        const selectAllCheckbox = table.querySelector('[data-select-all]');
        const rowCheckboxes = table.querySelectorAll('[data-select-row]');
        
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                const checked = this.checked;
                
                rowCheckboxes.forEach(checkbox => {
                    checkbox.checked = checked;
                    toggleRowSelection(checkbox.closest('tr'), checked);
                });
                
                table.dispatchEvent(new CustomEvent('table:selectAll', {
                    detail: { selected: checked, rows: getSelectedRows() }
                }));
                
                console.log('☑️ Seleccionar todo:', checked);
            });
        }
        
        rowCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const checked = this.checked;
                const row = this.closest('tr');
                
                toggleRowSelection(row, checked);
                
                // Actualizar select all
                if (selectAllCheckbox) {
                    const allChecked = Array.from(rowCheckboxes).every(cb => cb.checked);
                    const someChecked = Array.from(rowCheckboxes).some(cb => cb.checked);
                    
                    selectAllCheckbox.checked = allChecked;
                    selectAllCheckbox.indeterminate = someChecked && !allChecked;
                }
                
                table.dispatchEvent(new CustomEvent('table:selectRow', {
                    detail: { 
                        rowKey: this.value, 
                        selected: checked,
                        selectedRows: getSelectedRows()
                    }
                }));
                
                console.log('☑️ Selección de fila:', this.value, checked);
            });
        });
        
        function toggleRowSelection(row, selected) {
            if (selected) {
                row.classList.add('bg-blue-50', 'border-blue-200');
            } else {
                row.classList.remove('bg-blue-50', 'border-blue-200');
            }
        }
        
        function getSelectedRows() {
            return Array.from(rowCheckboxes)
                .filter(cb => cb.checked)
                .map(cb => cb.value);
        }
    }
    
    // Función de exportación
    function initializeExport(table, config) {
        if (!config.exportable) return;
        
        const exportButtons = table.parentElement.querySelectorAll('[data-export-toggle], [onclick^=\"exportTable(\"]');
        
        exportButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                if (this.dataset.exportToggle) {
                    const menu = this.parentElement.querySelector('[data-export-menu]');
                    menu.classList.toggle('hidden');
                    return;
                }
                
                const format = this.getAttribute('onclick').match(/'([^']+)'/)[1];
                
                table.dispatchEvent(new CustomEvent('table:export', {
                    detail: { format }
                }));
                
                console.log('📤 Exportando tabla en formato:', format);
                
                // Implementación básica de exportación a CSV
                if (format === 'csv') {
                    exportToCSV(table, config);
                }
            });
        });
        
        // Cerrar menú al hacer clic fuera
        document.addEventListener('click', function(e) {
            const exportMenu = table.parentElement.querySelector('[data-export-menu]');
            if (exportMenu && !exportMenu.parentElement.contains(e.target)) {
                exportMenu.classList.add('hidden');
            }
        });
    }
    
    function exportToCSV(table, config) {
        const rows = table.querySelectorAll('tbody tr');
        let csv = [];
        
        // Encabezados
        const headers = Array.from(table.querySelectorAll('thead th'))
            .filter(th => !th.querySelector('[data-select-all]'))
            .map(th => '\"' + th.textContent.trim().replace(/\"/g, '\"\"') + '\"');
        csv.push(headers.join(config.csv_separator));
        
        // Datos
        rows.forEach(row => {
            const cells = Array.from(row.querySelectorAll('td'))
                .filter(td => !td.querySelector('[data-select-row]'));
            const rowData = cells.map(cell => {
                const text = cell.textContent.trim().replace(/\"/g, '\"\"');
                return '\"' + text + '\"';
            });
            csv.push(rowData.join(config.csv_separator));
        });
        
        // Generar archivo
        const csvContent = csv.join('\n');
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = `${config.export_filename}.csv`;
        link.click();
        URL.revokeObjectURL(link.href);
    }
    
    // Función de toggle de columnas
    function initializeColumnToggle(table, config) {
        if (!config.column_toggle) return;
        
        const toggleButton = table.parentElement.querySelector('[data-column-toggle]');
        const columnMenu = table.parentElement.querySelector('[data-column-menu]');
        
        if (toggleButton && columnMenu) {
            toggleButton.addEventListener('click', function() {
                columnMenu.classList.toggle('hidden');
            });
            
            const toggleCheckboxes = columnMenu.querySelectorAll('[data-toggle-column]');
            
            toggleCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const field = this.dataset.toggleColumn;
                    const checked = this.checked;
                    
                    // Mostrar/ocultar columnas
                    const headers = table.querySelectorAll('th[data-field=\"' + field + '\"]');
                    const cells = table.querySelectorAll('td:nth-child(' + getColumnIndex(table, field) + ')');
                    
                    headers.forEach(header => {
                        header.style.display = checked ? '' : 'none';
                    });
                    
                    cells.forEach(cell => {
                        cell.style.display = checked ? '' : 'none';
                    });
                    
                    table.dispatchEvent(new CustomEvent('table:toggleColumn', {
                        detail: { field, visible: checked }
                    }));
                    
                    console.log('👁️ Columna:', field, checked ? 'mostrada' : 'oculta');
                });
            });
            
            // Cerrar menú al hacer clic fuera
            document.addEventListener('click', function(e) {
                if (!columnMenu.parentElement.contains(e.target)) {
                    columnMenu.classList.add('hidden');
                }
            });
        }
        
        function getColumnIndex(table, field) {
            const headers = Array.from(table.querySelectorAll('th'));
            return headers.findIndex(h => h.dataset.field === field) + 1;
        }
    }
    
    // Función de acciones masivas
    function initializeBulkActions(table, config) {
        if (!config.bulk_actions || !config.bulk_actions.length) return;
        
        const bulkToggle = table.parentElement.querySelector('[data-bulk-actions-toggle]');
        const bulkMenu = table.parentElement.querySelector('[data-bulk-actions-menu]');
        
        if (bulkToggle && bulkMenu) {
            bulkToggle.addEventListener('click', function() {
                const selectedRows = getSelectedRows();
                bulkMenu.classList.toggle('hidden', selectedRows.length === 0);
            });
            
            const bulkButtons = bulkMenu.querySelectorAll('button');
            
            bulkButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const selectedRows = getSelectedRows();
                    
                    table.dispatchEvent(new CustomEvent('table:bulkAction', {
                        detail: { 
                            action: this.textContent.trim(),
                            selectedRows
                        }
                    }));
                    
                    console.log('⚡ Acción masiva:', this.textContent.trim(), selectedRows);
                    bulkMenu.classList.add('hidden');
                });
            });
            
            // Cerrar menú al hacer clic fuera
            document.addEventListener('click', function(e) {
                if (!bulkMenu.parentElement.contains(e.target)) {
                    bulkMenu.classList.add('hidden');
                }
            });
        }
        
        function getSelectedRows() {
            return Array.from(table.querySelectorAll('[data-select-row]'))
                .filter(cb => cb.checked)
                .map(cb => cb.value);
        }
    }
    
    </script>";
}
}