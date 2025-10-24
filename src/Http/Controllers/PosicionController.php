<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Posicion;
use App\Models\Departamento;
use App\Http\Traits\Exportable;
use App\Http\Traits\LiveSearchable;
use App\Http\Traits\Mailable;
use Exception;

/**
 * Posicion Controller
 * 
 * Maneja todas las operaciones relacionadas con posiciones:
 * - CRUD de posiciones
 * - Asignación a departamentos
 * - Gestión de usuarios
 */
class PosicionController extends Controller
{
    use Exportable, LiveSearchable, Mailable;
    /**
     * Lista todas las posiciones
     */
    public function index()
    {
        try {
            $search = $this->input('search', '');
            $departmentId = $this->input('department_id', '');
            $perPage = (int) $this->input('per_page', 15);

            $query = Posicion::with(['departamento', 'usuarios']);

            if (!empty($search)) {
                $query->where(function($q) use ($search) {
                    $q->where('nombre', 'LIKE', "%{$search}%")
                      ->orWhere('codigo', 'LIKE', "%{$search}%")
                      ->orWhere('descripcion', 'LIKE', "%{$search}%");
                });
            }

            if (!empty($departmentId)) {
                $query->where('departamento_id', $departmentId);
            }

            $positions = $query->orderBy('nombre')->get();

            $departments = $this->getDepartments();

            $stats = [
                'total' => Posicion::count(),
                'active' => Posicion::where('activo', '=', true)->count(),
                'with_users' => Posicion::whereHas('usuarios')->count(),
            ];

            return $this->view('pages/positions/index', compact('positions', 'departments', 'stats', 'search', 'departmentId'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra una posición específica
     */
    public function show(int $id)
    {
        try {
            $position = Posicion::with(['departamento', 'usuarios'])->find($id);
            
            if (!$position) {
                $this->redirectWithError(url('/positions'), 'Posición no encontrada.');
            }

            return $this->view('pages/positions/show', compact('position'));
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
            $departments = $this->getDepartments();
            return $this->view('pages/positions/create', compact('departments'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Almacena una nueva posición
     */
    public function store()
    {
        try {
            $data = $this->validate([
                'nombre' => 'required|min:2|max:100',
                'descripcion' => 'nullable|max:255',
                'departamento_id' => 'required|exists:departamentos,id',
                'activo' => 'boolean',
            ]);

            $position = Posicion::create($data);

            $this->createAuditLog('position_created', [
                'tabla' => 'posiciones',
                'registro_id' => $position->id,
                'datos_nuevos' => $position->toArray()
            ]);

            $this->redirectWithSuccess(url('/positions/' . $position->id), 'Posición creada exitosamente.');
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
            $position = Posicion::with('departamento')->find($id);
            
            if (!$position) {
                $this->redirectWithError(url('/positions'), 'Posición no encontrada.');
            }

            $departments = $this->getDepartments();

            return $this->view('pages/positions/edit', compact('position', 'departments'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Actualiza una posición
     */
    public function update(int $id)
    {
        try {
            $position = Posicion::find($id);
            
            if (!$position) {
                $this->redirectWithError(url('/positions'), 'Posición no encontrada.');
            }

            $data = $this->validate([
                'nombre' => 'required|min:2|max:100',
                'descripcion' => 'nullable|max:255',
                'departamento_id' => 'required|exists:departamentos,id',
                'activo' => 'boolean',
            ]);

            $oldData = $position->toArray();
            $position->update($data);

            $this->createAuditLog('position_updated', [
                'tabla' => 'posiciones',
                'registro_id' => $position->id,
                'datos_anteriores' => $oldData,
                'datos_nuevos' => $position->toArray()
            ]);

            $this->redirectWithSuccess(url('/positions/' . $id), 'Posición actualizada exitosamente.');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Elimina una posición
     */
    public function destroy(int $id)
    {
        try {
            $position = Posicion::find($id);
            
            if (!$position) {
                $this->jsonError('Posición no encontrada.', 404);
            }

            // Verificar si hay usuarios en esta posición
            $userCount = $position->usuarios()->count();
            if ($userCount > 0) {
                $this->jsonError("No se puede eliminar la posición porque tiene {$userCount} usuario(s) asignado(s).", 400);
            }

            $oldData = $position->toArray();
            $position->delete();

            $this->createAuditLog('position_deleted', [
                'tabla' => 'posiciones',
                'registro_id' => $position->id,
                'datos_anteriores' => $oldData
            ]);

            $this->jsonSuccess(['message' => 'Posición eliminada exitosamente.']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'position_delete');
        }
    }

    /**
     * Obtiene posiciones por departamento (AJAX)
     */
    public function byDepartment(int $departmentId)
    {
        try {
            $positions = $this->getPositionsByDepartment($departmentId);

            $this->jsonSuccess($positions);
        } catch (Exception $e) {
            $this->handleApiException($e, 'positions_by_department');
        }
    }

    /**
     * Obtiene los usuarios de una posición (AJAX)
     */
    public function users(int $id)
    {
        try {
            $position = Posicion::find($id);
            
            if (!$position) {
                $this->jsonError('Posición no encontrada.', 404);
            }

            $users = $position->usuarios()->with(['configuracion'])->get();

            $this->jsonSuccess($users);
        } catch (Exception $e) {
            $this->handleApiException($e, 'position_users');
        }
    }

    /**
     * Obtiene estadísticas de posiciones (AJAX)
     */
    public function stats()
    {
        try {
            $stats = [
                'total' => Posicion::count(),
                'active' => Posicion::where('activo', true)->count(),
                'with_users' => Posicion::whereHas('usuarios')->count(),
            ];

            $positionsByDepartment = Posicion::withCount('usuarios')
                                             ->with('departamento')
                                             ->orderBy('usuarios_count', 'desc')
                                             ->limit(10)
                                             ->get();

            $this->jsonSuccess(compact('stats', 'positionsByDepartment'));
        } catch (Exception $e) {
            $this->handleApiException($e, 'position_stats');
        }
    }

    /**
     * Exporta posiciones a CSV
     */
    public function exportCsv()
    {
        try {
            $positions = Posicion::with(['departamento', 'usuarios'])->get();
            
            $headers = ['ID', 'Nombre', 'Código', 'Descripción', 'Departamento', 'Nivel Jerárquico', 'Salario Mín', 'Salario Máx', 'Usuarios', 'Activo', 'Fecha Creación'];
            
            $data = $positions->map(function($position) {
                return [
                    $position->id,
                    $position->nombre,
                    $position->codigo,
                    $position->descripcion ?? 'Sin descripción',
                    $position->departamento ? $position->departamento->nombre : 'Sin departamento',
                    $position->nivel_jerarquico,
                    $position->salario_min ? '$' . number_format($position->salario_min, 2) : 'No especificado',
                    $position->salario_max ? '$' . number_format($position->salario_max, 2) : 'No especificado',
                    $position->usuarios->count(),
                    $position->activo ? 'Sí' : 'No',
                    $position->created_at->format('d/m/Y H:i:s')
                ];
            })->toArray();

            $this->exportToCsv($data, $headers, 'posiciones_' . date('Y-m-d_H-i-s') . '.csv');
        } catch (Exception $e) {
            $this->handleApiException($e, 'positions_export_csv');
        }
    }

    /**
     * Exporta posiciones a PDF
     */
    public function exportPdf()
    {
        try {
            $positions = Posicion::with(['departamento', 'usuarios'])->get();
            
            $headers = ['ID', 'Nombre', 'Código', 'Departamento', 'Nivel Jerárquico', 'Usuarios', 'Activo'];
            
            $data = $positions->map(function($position) {
                return [
                    $position->id,
                    $position->nombre,
                    $position->codigo,
                    $position->departamento ? $position->departamento->nombre : 'Sin departamento',
                    $position->nivel_jerarquico,
                    $position->usuarios->count(),
                    $position->activo ? 'Sí' : 'No'
                ];
            })->toArray();

            $html = $this->generatePdfHtml($data, $headers, 'Reporte de Posiciones');
            $this->exportToPdf($html, 'posiciones_' . date('Y-m-d_H-i-s') . '.pdf');
        } catch (Exception $e) {
            $this->handleApiException($e, 'positions_export_pdf');
        }
    }

    /**
     * Implementa búsqueda específica para el modelo Posicion
     */
    protected function searchModel(string $query, array $searchFields = [], int $limit = 10, array $additionalFilters = []): array
    {
        return $this->searchPositionsLive($query, $limit);
    }

    /**
     * Obtiene todos los departamentos activos
     */
    protected function getDepartments(): \App\Http\Support\Collection
    {
        return Departamento::where('activo', '=', true)
                          ->orderBy('nombre')
                          ->get();
    }

    /**
     * Obtiene posiciones por departamento
     */
    protected function getPositionsByDepartment(int $departmentId): \App\Http\Support\Collection
    {
        return Posicion::where('departamento_id', $departmentId)
                      ->where('activo', '=', true)
                      ->orderBy('nombre')
                      ->get();
    }
}
