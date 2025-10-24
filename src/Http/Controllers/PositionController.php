<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Traits\Exportable;
use App\Http\Traits\LiveSearchable;
use App\Http\Traits\Mailable;
use App\Models\Posicion;
use App\Models\Departamento;
use App\Models\User;
use Exception;
use App\Http\Support\Collection;

/**
 * Position Controller
 * 
 * Maneja todas las operaciones relacionadas con posiciones/cargos:
 * - CRUD de posiciones
 * - Gestión de asignaciones de usuarios
 * - Validación de posiciones
 * - Reportes de posiciones
 */
class PositionController extends Controller
{
    use Exportable, LiveSearchable, Mailable;

    /**
     * Muestra la lista de posiciones
     */
    public function index()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener filtros de la URL
            $filters = [
                'search' => $this->input('search', ''),
                'departamento' => $this->input('departamento', ''),
                'nivel' => $this->input('nivel', ''),
                'estado' => $this->input('estado', ''),
            ];

            // Obtener datos de posiciones
            $positionsData = $this->getPositionsData($userId, $userRole, $filters);

            return $this->view('pages/positions/index', compact('positionsData', 'filters'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra el formulario para crear una nueva posición
     */
    public function create()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener datos para el formulario
            $formData = $this->getPositionFormData($userId, $userRole);

            return $this->view('pages/positions/create', compact('formData'));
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
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Validar datos de entrada
            $validatedData = $this->validatePositionData($this->input());

            // Crear la posición
            $position = $this->createPosition($validatedData, $userId);

            $this->setFlash('success', 'Posición creada exitosamente');
            $this->redirect('/positions');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra una posición específica
     */
    public function show($id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener la posición
            $position = $this->getPositionById($id, $userId, $userRole);
            if (!$position) {
                $this->setFlash('error', 'Posición no encontrada');
                $this->redirect('/positions');
            }

            // Obtener datos relacionados
            $relatedData = $this->getPositionRelatedData($position, $userId, $userRole);

            return $this->view('pages/positions/show', compact('position', 'relatedData'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra el formulario para editar una posición
     */
    public function edit($id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener la posición
            $position = $this->getPositionById($id, $userId, $userRole);
            if (!$position) {
                $this->setFlash('error', 'Posición no encontrada');
                $this->redirect('/positions');
            }

            // Obtener datos para el formulario
            $formData = $this->getPositionFormData($userId, $userRole);

            return $this->view('pages/positions/edit', compact('position', 'formData'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Actualiza una posición existente
     */
    public function update($id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener la posición
            $position = $this->getPositionById($id, $userId, $userRole);
            if (!$position) {
                $this->setFlash('error', 'Posición no encontrada');
                $this->redirect('/positions');
            }

            // Validar datos de entrada
            $validatedData = $this->validatePositionData($this->input());

            // Actualizar la posición
            $this->updatePosition($position, $validatedData, $userId);

            $this->setFlash('success', 'Posición actualizada exitosamente');
            $this->redirect('/positions/' . $id);
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Elimina una posición
     */
    public function destroy($id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener la posición
            $position = $this->getPositionById($id, $userId, $userRole);
            if (!$position) {
                $this->setFlash('error', 'Posición no encontrada');
                $this->redirect('/positions');
            }

            // Eliminar la posición
            $this->deletePosition($position, $userId);

            $this->setFlash('success', 'Posición eliminada exitosamente');
            $this->redirect('/positions');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Asigna usuarios a una posición
     */
    public function assignUsers($id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $position = $this->getPositionById($id, $userId, $userRole);
            if (!$position) {
                $this->jsonError('Posición no encontrada', 404);
            }

            $userIds = $this->input('user_ids', []);
            $this->assignUsersToPosition($position, $userIds, $userId);

            $this->jsonSuccess(['message' => 'Usuarios asignados exitosamente']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'position_assign_users');
        }
    }

    /**
     * Desasigna usuarios de una posición
     */
    public function removeUsers($id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $position = $this->getPositionById($id, $userId, $userRole);
            if (!$position) {
                $this->jsonError('Posición no encontrada', 404);
            }

            $userIds = $this->input('user_ids', []);
            $this->removeUsersFromPosition($position, $userIds, $userId);

            $this->jsonSuccess(['message' => 'Usuarios desasignados exitosamente']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'position_remove_users');
        }
    }

    /**
     * Obtiene estadísticas de posiciones
     */
    public function stats()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $stats = $this->getPositionStats($userId, $userRole);

            $this->jsonSuccess($stats);
        } catch (Exception $e) {
            $this->handleApiException($e, 'positions_stats');
        }
    }

    /**
     * Exporta posiciones a CSV
     */
    public function exportCsv()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $filters = $this->input();
            $positions = $this->getPositionsForExport($userId, $userRole, $filters);

            $headers = ['ID', 'Nombre', 'Código', 'Departamento', 'Nivel', 'Estado', 'Usuarios', 'Fecha Creación'];
            $data = [];

            foreach ($positions as $position) {
                $data[] = [
                    $position['id'],
                    $position['nombre'],
                    $position['codigo'],
                    $position['departamento_nombre'],
                    $position['nivel'],
                    $position['estado'],
                    $position['usuarios_count'],
                    $position['fecha_creacion']
                ];
            }

            $this->exportToCsv($data, $headers, 'posiciones_' . date('Y-m-d_H-i-s') . '.csv');
        } catch (Exception $e) {
            $this->handleApiException($e, 'positions_export_csv');
        }
    }

    /**
     * Métodos auxiliares privados
     */
    private function getPositionsData($userId, $userRole, $filters)
    {
        $query = Posicion::with(['departamento', 'usuarios']);

        // Aplicar filtros
        if (!empty($filters['search'])) {
            $query->where(function($q) use ($filters) {
                $q->where('nombre', 'LIKE', '%' . $filters['search'] . '%')
                  ->orWhere('codigo', 'LIKE', '%' . $filters['search'] . '%')
                  ->orWhere('descripcion', 'LIKE', '%' . $filters['search'] . '%');
            });
        }

        if (!empty($filters['departamento'])) {
            $query->where('departamento_id', $filters['departamento']);
        }

        if (!empty($filters['nivel'])) {
            $query->where('nivel', $filters['nivel']);
        }

        if (!empty($filters['estado'])) {
            $query->where('activo', $filters['estado'] === 'activo');
        }

        $positions = $query->orderBy('nombre')->get();

        return [
            'positions' => $positions,
            'total' => $positions->count(),
            'filters' => $filters,
            'departments' => Departamento::where('activo', true)->get(),
            'levels' => range(1, 10),
            'statuses' => ['activo', 'inactivo']
        ];
    }

    private function getPositionFormData($userId, $userRole)
    {
        return [
            'departments' => Departamento::where('activo', true)->get(),
            'levels' => range(1, 10),
            'users' => User::where('activo', true)->get()
        ];
    }

    private function validatePositionData($data)
    {
        $rules = [
            'departamento_id' => 'required|exists:departamentos,id',
            'nombre' => 'required|string|max:255',
            'codigo' => 'required|string|max:50|unique:posiciones,codigo',
            'descripcion' => 'nullable|string',
            'nivel' => 'required|integer|min:1|max:10',
            'activo' => 'boolean'
        ];

        // Si es actualización, excluir el ID actual de la validación unique
        if (isset($data['id'])) {
            $rules['codigo'] .= ',' . $data['id'];
        }

        return $this->validate($data, $rules);
    }

    private function createPosition($data, $userId)
    {
        $data['creado_por'] = $userId;
        $data['activo'] = $data['activo'] ?? true;
        
        return Posicion::create($data);
    }

    private function getPositionById($id, $userId, $userRole)
    {
        return Posicion::with(['departamento', 'usuarios'])->find($id);
    }

    private function getPositionRelatedData($position, $userId, $userRole)
    {
        return [
            'department' => $position->departamento,
            'users' => $position->usuarios,
            'available_users' => User::where('activo', true)
                ->whereNotIn('id', $position->usuarios->pluck('id'))
                ->get(),
            'statistics' => $position->estadisticas()
        ];
    }

    private function updatePosition($position, $data, $userId)
    {
        $data['actualizado_por'] = $userId;
        $position->update($data);
    }

    private function deletePosition($position, $userId)
    {
        // Verificar si tiene usuarios asignados
        if ($position->usuarios()->count() > 0) {
            throw new Exception('No se puede eliminar una posición que tiene usuarios asignados');
        }

        $position->delete();
    }

    private function assignUsersToPosition($position, $userIds, $userId)
    {
        foreach ($userIds as $userIdToAssign) {
            $position->asignarUsuario(User::find($userIdToAssign));
        }
    }

    private function removeUsersFromPosition($position, $userIds, $userId)
    {
        foreach ($userIds as $userIdToRemove) {
            $position->desasignarUsuario(User::find($userIdToRemove));
        }
    }

    private function getPositionStats($userId, $userRole)
    {
        $total = Posicion::count();
        $active = Posicion::where('activo', true)->count();
        $inactive = Posicion::where('activo', false)->count();
        
        $byDepartment = Posicion::selectRaw('departamento_id, COUNT(*) as count')
            ->with('departamento')
            ->groupBy('departamento_id')
            ->get();

        $byLevel = Posicion::selectRaw('nivel, COUNT(*) as count')
            ->groupBy('nivel')
            ->orderBy('nivel')
            ->get();

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => $inactive,
            'by_department' => $byDepartment,
            'by_level' => $byLevel
        ];
    }

    private function getPositionsForExport($userId, $userRole, $filters)
    {
        $query = Posicion::with(['departamento']);

        if (!empty($filters['search'])) {
            $query->where('nombre', 'LIKE', '%' . $filters['search'] . '%');
        }

        return $query->get()->map(function($position) {
            return [
                'id' => $position->id,
                'nombre' => $position->nombre,
                'codigo' => $position->codigo,
                'departamento_nombre' => $position->departamento->nombre ?? 'N/A',
                'nivel' => $position->nivel,
                'estado' => $position->activo ? 'Activo' : 'Inactivo',
                'usuarios_count' => $position->usuarios()->count(),
                'fecha_creacion' => $position->fecha_creacion->format('Y-m-d H:i:s')
            ];
        });
    }
}
