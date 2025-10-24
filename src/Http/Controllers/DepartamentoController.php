<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\Posicion;
use App\Http\Traits\Exportable;
use App\Http\Traits\LiveSearchable;
use App\Http\Traits\Mailable;
use Exception;

/**
 * Departamento Controller
 * 
 * Maneja todas las operaciones relacionadas con departamentos:
 * - CRUD de departamentos
 * - Gestión de posiciones
 * - Asignación de usuarios
 */
class DepartamentoController extends Controller
{
    use Exportable, LiveSearchable, Mailable;
    /**
     * Lista todos los departamentos
     */
    public function index()
    {
        try {
            $search = $this->input('search', '');
            $perPage = (int) $this->input('per_page', 15);

            $query = Departamento::query();

            if (!empty($search)) {
                $query->where(function($q) use ($search) {
                    $q->where('nombre', 'LIKE', "%{$search}%")
                      ->orWhere('codigo', 'LIKE', "%{$search}%")
                      ->orWhere('descripcion', 'LIKE', "%{$search}%");
                });
            }

            $departments = $query->with(['posiciones', 'miembros'])
                                ->where('activo', '=', true)
                                ->orderBy('nombre')
                                ->get();

            $stats = [
                'total' => Departamento::count(),
                'active' => Departamento::where('activo', '=', true)->count(),
                'with_positions' => Departamento::whereHas('posiciones')->count(),
                'with_users' => Departamento::whereHas('miembros')->count(),
            ];

            return $this->view('pages/departments/index', compact('departments', 'stats', 'search'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra un departamento específico
     */
    public function show(int $id)
    {
        try {
            $department = $this->getDepartmentWithPositions($id);
            
            if (!$department) {
                $this->redirectWithError(url('/departments'), 'Departamento no encontrado.');
            }

            $positions = $this->getPositionsByDepartment($id);
            $users = $department->miembros()->with(['configuracion'])->get();

            return $this->view('pages/departments/show', compact('department', 'positions', 'users'));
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
            return $this->view('pages/departments/create');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Almacena un nuevo departamento
     */
    public function store()
    {
        try {
            $data = $this->validate([
                'nombre' => 'required|min:2|max:100|unique:departamentos,nombre',
                'codigo' => 'required|min:2|max:20|unique:departamentos,codigo',
                'descripcion' => 'nullable|max:255',
                'color' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
                'icono' => 'nullable|max:50',
                'activo' => 'boolean',
            ]);

            $department = Departamento::create($data);

            $this->createAuditLog('department_created', [
                'tabla' => 'departamentos',
                'registro_id' => $department->id,
                'datos_nuevos' => $department->toArray()
            ]);

            $this->redirectWithSuccess(url('/departments/' . $department->id), 'Departamento creado exitosamente.');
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
            $department = Departamento::find($id);
            
            if (!$department) {
                $this->redirectWithError(url('/departments'), 'Departamento no encontrado.');
            }

            return $this->view('pages/departments/edit', compact('department'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Actualiza un departamento
     */
    public function update(int $id)
    {
        try {
            $department = Departamento::find($id);
            
            if (!$department) {
                $this->redirectWithError(url('/departments'), 'Departamento no encontrado.');
            }

            $data = $this->validate([
                'nombre' => 'required|min:2|max:100|unique:departamentos,nombre,' . $id,
                'codigo' => 'required|min:2|max:20|unique:departamentos,codigo,' . $id,
                'descripcion' => 'nullable|max:255',
                'color' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
                'icono' => 'nullable|max:50',
                'activo' => 'boolean',
            ]);

            $oldData = $department->toArray();
            $department->update($data);

            $this->createAuditLog('department_updated', [
                'tabla' => 'departamentos',
                'registro_id' => $department->id,
                'datos_anteriores' => $oldData,
                'datos_nuevos' => $department->toArray()
            ]);

            $this->redirectWithSuccess(url('/departments/' . $id), 'Departamento actualizado exitosamente.');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Elimina un departamento
     */
    public function destroy(int $id)
    {
        try {
            $department = Departamento::find($id);
            
            if (!$department) {
                $this->jsonError('Departamento no encontrado.', 404);
            }

            // Verificar si hay posiciones en este departamento
            $positionCount = $department->posiciones()->count();
            if ($positionCount > 0) {
                $this->jsonError("No se puede eliminar el departamento porque tiene {$positionCount} posición(es) asignada(s).", 400);
            }

            // Verificar si hay usuarios en este departamento
            $userCount = $department->miembros()->count();
            if ($userCount > 0) {
                $this->jsonError("No se puede eliminar el departamento porque tiene {$userCount} usuario(s) asignado(s).", 400);
            }

            $oldData = $department->toArray();
            $department->delete();

            $this->createAuditLog('department_deleted', [
                'tabla' => 'departamentos',
                'registro_id' => $department->id,
                'datos_anteriores' => $oldData
            ]);

            $this->jsonSuccess(['message' => 'Departamento eliminado exitosamente.']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'department_delete');
        }
    }

    /**
     * Obtiene las posiciones de un departamento (AJAX)
     */
    public function positions(int $id)
    {
        try {
            $positions = $this->getPositionsByDepartment($id);

            $this->jsonSuccess($positions);
        } catch (Exception $e) {
            $this->handleApiException($e, 'department_positions');
        }
    }

    /**
     * Obtiene los usuarios de un departamento (AJAX)
     */
    public function users(int $id)
    {
        try {
            $department = Departamento::find($id);
            
            if (!$department) {
                $this->jsonError('Departamento no encontrado.', 404);
            }

            $users = $department->miembros()->with(['configuracion'])->get();

            $this->jsonSuccess($users);
        } catch (Exception $e) {
            $this->handleApiException($e, 'department_users');
        }
    }

    /**
     * Obtiene estadísticas de departamentos (AJAX)
     */
    public function stats()
    {
        try {
            $stats = [
                'total' => Departamento::count(),
                'active' => Departamento::where('activo', '=', true)->count(),
                'with_positions' => Departamento::whereHas('posiciones')->count(),
                'with_users' => Departamento::whereHas('miembros')->count(),
            ];

            $departmentsByUsers = Departamento::withCount('miembros')
                                             ->orderBy('miembros_count', 'desc')
                                             ->limit(10)
                                             ->get();

            $this->jsonSuccess(compact('stats', 'departmentsByUsers'));
        } catch (Exception $e) {
            $this->handleApiException($e, 'department_stats');
        }
    }

    /**
     * Exporta departamentos a CSV
     */
    public function exportCsv()
    {
        try {
            $departments = Departamento::with(['posiciones', 'miembros'])->get();
            
            $headers = ['ID', 'Nombre', 'Código', 'Descripción', 'Color', 'Icono', 'Posiciones', 'Usuarios', 'Activo', 'Fecha Creación'];
            
            $data = $departments->map(function($department) {
                return [
                    $department->id,
                    $department->nombre,
                    $department->codigo,
                    $department->descripcion ?? 'Sin descripción',
                    $department->color,
                    $department->icono ?? 'Sin icono',
                    $department->posiciones->count(),
                    $department->miembros->count(),
                    $department->activo ? 'Sí' : 'No',
                    $department->created_at->format('d/m/Y H:i:s')
                ];
            })->toArray();

            $this->exportToCsv($data, $headers, 'departamentos_' . date('Y-m-d_H-i-s') . '.csv');
        } catch (Exception $e) {
            $this->handleApiException($e, 'departments_export_csv');
        }
    }

    /**
     * Exporta departamentos a PDF
     */
    public function exportPdf()
    {
        try {
            $departments = Departamento::with(['posiciones', 'miembros'])->get();
            
            $headers = ['ID', 'Nombre', 'Código', 'Descripción', 'Posiciones', 'Usuarios', 'Activo'];
            
            $data = $departments->map(function($department) {
                return [
                    $department->id,
                    $department->nombre,
                    $department->codigo,
                    $department->descripcion ?? 'Sin descripción',
                    $department->posiciones->count(),
                    $department->miembros->count(),
                    $department->activo ? 'Sí' : 'No'
                ];
            })->toArray();

            $html = $this->generatePdfHtml($data, $headers, 'Reporte de Departamentos');
            $this->exportToPdf($html, 'departamentos_' . date('Y-m-d_H-i-s') . '.pdf');
        } catch (Exception $e) {
            $this->handleApiException($e, 'departments_export_pdf');
        }
    }

    /**
     * Implementa búsqueda específica para el modelo Departamento
     */
    protected function searchModel(string $query, array $searchFields = [], int $limit = 10, array $additionalFilters = []): array
    {
        return $this->searchDepartmentsLive($query, $limit);
    }
}
