<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Configuracion;
use App\Http\Traits\Exportable;
use App\Http\Traits\LiveSearchable;
use App\Http\Traits\Mailable;
use Exception;

/**
 * Configuracion Controller
 * 
 * Maneja todas las operaciones relacionadas con configuraciones:
 * - CRUD de configuraciones
 * - Configuraciones del sistema
 * - Configuraciones de usuario
 */
class ConfiguracionController extends Controller
{
    use Exportable, LiveSearchable, Mailable;
    /**
     * Lista todas las configuraciones
     */
    public function index()
    {
        try {
            $search = $this->input('search', '');
            $category = $this->input('category', '');
            $perPage = (int) $this->input('per_page', 15);

            $query = Configuracion::query();

            if (!empty($search)) {
                $query->where(function($q) use ($search) {
                    $q->where('clave', 'LIKE', "%{$search}%")
                      ->orWhere('valor', 'LIKE', "%{$search}%")
                      ->orWhere('descripcion', 'LIKE', "%{$search}%");
                });
            }

            if (!empty($category)) {
                $query->where('categoria', $category);
            }

            $configurations = $query->orderBy('categoria')
                                  ->orderBy('clave')
                                  ->paginate($perPage);

            $categories = Configuracion::select('categoria')->distinct()->pluck('categoria');

            $stats = [
                'total' => Configuracion::count(),
                'by_category' => Configuracion::selectRaw('categoria, COUNT(*) as count')
                                             ->groupBy('categoria')
                                             ->pluck('count', 'categoria'),
            ];

            return $this->view('configurations.index', compact('configurations', 'categories', 'stats', 'search', 'category'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra una configuración específica
     */
    public function show(int $id)
    {
        try {
            $configuration = Configuracion::find($id);
            
            if (!$configuration) {
                $this->redirectWithError(url('/configurations'), 'Configuración no encontrada.');
            }

            return $this->view('configurations.show', compact('configuration'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra el formulario de creación
     */
    public function create()
    {
        try {
            $categories = Configuracion::select('categoria')->distinct()->pluck('categoria');
            return $this->view('configurations.create', compact('categories'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Almacena una nueva configuración
     */
    public function store()
    {
        try {
            $data = $this->validate([
                'clave' => 'required|min:2|max:100|unique:configuraciones,clave',
                'valor' => 'required|max:1000',
                'descripcion' => 'nullable|max:255',
                'categoria' => 'required|min:2|max:50',
                'tipo' => 'required|in:string,integer,boolean,json,array',
                'es_sistema' => 'boolean',
                'es_publica' => 'boolean',
            ]);

            $configuration = Configuracion::create($data);

            $this->createAuditLog('configuration_created', [
                'tabla' => 'configuraciones',
                'registro_id' => $configuration->id,
                'datos_nuevos' => $configuration->toArray()
            ]);

            $this->redirectWithSuccess(url('/configurations/' . $configuration->id), 'Configuración creada exitosamente.');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra el formulario de edición
     */
    public function edit(int $id)
    {
        try {
            $configuration = Configuracion::find($id);
            
            if (!$configuration) {
                $this->redirectWithError(url('/configurations'), 'Configuración no encontrada.');
            }

            $categories = Configuracion::select('categoria')->distinct()->pluck('categoria');

            return $this->view('configurations.edit', compact('configuration', 'categories'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Actualiza una configuración
     */
    public function update(int $id)
    {
        try {
            $configuration = Configuracion::find($id);
            
            if (!$configuration) {
                $this->redirectWithError(url('/configurations'), 'Configuración no encontrada.');
            }

            $data = $this->validate([
                'valor' => 'required|max:1000',
                'descripcion' => 'nullable|max:255',
                'categoria' => 'required|min:2|max:50',
                'tipo' => 'required|in:string,integer,boolean,json,array',
                'es_sistema' => 'boolean',
                'es_publica' => 'boolean',
            ]);

            $oldData = $configuration->toArray();
            $configuration->update($data);

            $this->createAuditLog('configuration_updated', [
                'tabla' => 'configuraciones',
                'registro_id' => $configuration->id,
                'datos_anteriores' => $oldData,
                'datos_nuevos' => $configuration->toArray()
            ]);

            $this->redirectWithSuccess(url('/configurations/' . $id), 'Configuración actualizada exitosamente.');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Elimina una configuración
     */
    public function destroy(int $id)
    {
        try {
            $configuration = Configuracion::find($id);
            
            if (!$configuration) {
                $this->jsonError('Configuración no encontrada.', 404);
            }

            if ($configuration->es_sistema) {
                $this->jsonError('No se puede eliminar una configuración del sistema.', 400);
            }

            $oldData = $configuration->toArray();
            $configuration->delete();

            $this->createAuditLog('configuration_deleted', [
                'tabla' => 'configuraciones',
                'registro_id' => $configuration->id,
                'datos_anteriores' => $oldData
            ]);

            $this->jsonSuccess(['message' => 'Configuración eliminada exitosamente.']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'configuration_delete');
        }
    }

    /**
     * Obtiene configuraciones por categoría (AJAX)
     */
    public function byCategory(string $category)
    {
        try {
            $configurations = Configuracion::where('categoria', $category)
                                          ->orderBy('clave')
                                          ->get();

            $this->jsonSuccess($configurations);
        } catch (Exception $e) {
            $this->handleApiException($e, 'configurations_by_category');
        }
    }

    /**
     * Obtiene configuraciones públicas (AJAX)
     */
    public function public()
    {
        try {
            $configurations = Configuracion::where('es_publica', true)
                                          ->orderBy('categoria')
                                          ->orderBy('clave')
                                          ->get();

            $this->jsonSuccess($configurations);
        } catch (Exception $e) {
            $this->handleApiException($e, 'public_configurations');
        }
    }

    /**
     * Obtiene una configuración por clave (AJAX)
     */
    public function byKey(string $key)
    {
        try {
            $configuration = Configuracion::where('clave', $key)->first();

            if (!$configuration) {
                $this->jsonError('Configuración no encontrada.', 404);
            }

            $this->jsonSuccess($configuration);
        } catch (Exception $e) {
            $this->handleApiException($e, 'configuration_by_key');
        }
    }

    /**
     * Obtiene estadísticas de configuraciones (AJAX)
     */
    public function stats()
    {
        try {
            $stats = [
                'total' => Configuracion::count(),
                'by_category' => Configuracion::selectRaw('categoria, COUNT(*) as count')
                                             ->groupBy('categoria')
                                             ->pluck('count', 'categoria'),
                'by_type' => Configuracion::selectRaw('tipo, COUNT(*) as count')
                                         ->groupBy('tipo')
                                         ->pluck('count', 'tipo'),
                'system' => Configuracion::where('es_sistema', true)->count(),
                'public' => Configuracion::where('es_publica', true)->count(),
            ];

            $this->jsonSuccess($stats);
        } catch (Exception $e) {
            $this->handleApiException($e, 'configuration_stats');
        }
    }

    /**
     * Resetea una configuración a su valor por defecto
     */
    public function reset(int $id)
    {
        try {
            $configuration = Configuracion::find($id);
            
            if (!$configuration) {
                $this->jsonError('Configuración no encontrada.', 404);
            }

            $oldData = $configuration->toArray();
            $configuration->update(['valor' => $configuration->valor_por_defecto]);

            $this->createAuditLog('configuration_reset', [
                'tabla' => 'configuraciones',
                'registro_id' => $configuration->id,
                'datos_anteriores' => $oldData,
                'datos_nuevos' => $configuration->toArray()
            ]);

            $this->jsonSuccess(['message' => 'Configuración reseteada a su valor por defecto.']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'configuration_reset');
        }
    }

    /**
     * Exporta configuraciones a CSV
     */
    public function exportCsv()
    {
        try {
            $configurations = Configuracion::all();
            
            $headers = ['ID', 'Clave', 'Valor', 'Descripción', 'Categoría', 'Tipo', 'Sistema', 'Pública', 'Fecha Creación'];
            
            $data = $configurations->map(function($config) {
                return [
                    $config->id,
                    $config->clave,
                    $config->valor,
                    $config->descripcion ?? 'Sin descripción',
                    $config->categoria,
                    $config->tipo,
                    $config->es_sistema ? 'Sí' : 'No',
                    $config->es_publica ? 'Sí' : 'No',
                    $config->created_at->format('d/m/Y H:i:s')
                ];
            })->toArray();

            $this->exportToCsv($data, $headers, 'configuraciones_' . date('Y-m-d_H-i-s') . '.csv');
        } catch (Exception $e) {
            $this->handleApiException($e, 'configurations_export_csv');
        }
    }

    /**
     * Exporta configuraciones a PDF
     */
    public function exportPdf()
    {
        try {
            $configurations = Configuracion::all();
            
            $headers = ['ID', 'Clave', 'Valor', 'Categoría', 'Tipo', 'Sistema', 'Pública'];
            
            $data = $configurations->map(function($config) {
                return [
                    $config->id,
                    $config->clave,
                    $config->valor,
                    $config->categoria,
                    $config->tipo,
                    $config->es_sistema ? 'Sí' : 'No',
                    $config->es_publica ? 'Sí' : 'No'
                ];
            })->toArray();

            $html = $this->generatePdfHtml($data, $headers, 'Reporte de Configuraciones');
            $this->exportToPdf($html, 'configuraciones_' . date('Y-m-d_H-i-s') . '.pdf');
        } catch (Exception $e) {
            $this->handleApiException($e, 'configurations_export_pdf');
        }
    }

    /**
     * Búsqueda de configuraciones en tiempo real
     */
    protected function searchConfigurationsLive(string $query, int $limit = 10): array
    {
        try {
            $configurations = Configuracion::where(function($q) use ($query) {
                $q->where('clave', 'LIKE', "%{$query}%")
                  ->orWhere('valor', 'LIKE', "%{$query}%")
                  ->orWhere('descripcion', 'LIKE', "%{$query}%")
                  ->orWhere('categoria', 'LIKE', "%{$query}%");
            })
            ->limit($limit)
            ->get();

            return $configurations->map(function($config) {
                return [
                    'id' => $config->id,
                    'text' => $config->clave . ' (' . $config->categoria . ')',
                    'value' => $config->id,
                    'clave' => $config->clave,
                    'categoria' => $config->categoria,
                    'tipo' => $config->tipo
                ];
            })->toArray();
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Implementa búsqueda específica para el modelo Configuracion
     */
    protected function searchModel(string $query, array $searchFields = [], int $limit = 10, array $additionalFilters = []): array
    {
        return $this->searchConfigurationsLive($query, $limit);
    }
}
