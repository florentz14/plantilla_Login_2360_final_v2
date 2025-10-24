<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Iteration;
use App\Models\Project;
use App\Models\Incident;
use App\Models\Task;
use App\Http\Support\Collection;

/**
 * Controlador para gestión de iteraciones
 */
class IterationController extends Controller
{
    /**
     * Lista todas las iteraciones
     */
    public function index()
    {
        try {
            $user = auth_user();
            
            // Filtros
            $project_id = $_GET['project_id'] ?? null;
            $status = $_GET['status'] ?? null;
            
            $query = Iteration::with([
                'project',
                'incidents' => function($q) {
                    $q->with(['status', 'priority'])->limit(5);
                },
                'tasks' => function($q) {
                    $q->with(['status', 'priority'])->limit(5);
                }
            ]);
            
            // Aplicar filtros
            if ($project_id) {
                $query->where('project_id', $project_id);
            }
            
            if ($status) {
                switch ($status) {
                    case 'active':
                        $query->where('end_date', '>=', date('Y-m-d'));
                        break;
                    case 'completed':
                        $query->where('end_date', '<', date('Y-m-d'));
                        break;
                    case 'upcoming':
                        $query->where('start_date', '>', date('Y-m-d'));
                        break;
                }
            }
            
            $iterations = $query->orderBy('start_date', 'desc')->paginate(20);
            
            // Datos para filtros
            $projects = Project::where('is_active', 1)->orderBy('name')->get();
            
            return $this->view('pages/issues/iterations/index', compact(
                'iterations', 'projects'
            ));
            
        } catch (\Throwable $e) {
            return $this->error('Error al cargar iteraciones: ' . $e->getMessage());
        }
    }

    /**
     * Muestra una iteración específica
     */
    public function show(int $id)
    {
        try {
            $iteration = Iteration::with([
                'project',
                'incidents' => function($q) {
                    $q->with(['status', 'priority', 'assignedTo'])->orderBy('created_at', 'desc');
                },
                'tasks' => function($q) {
                    $q->with(['status', 'priority', 'assignedTo'])->orderBy('created_at', 'desc');
                }
            ])->findOrFail($id);
            
            // Verificar permisos de acceso
            $user = auth_user();
            if (!$this->canAccessIteration($iteration, $user)) {
                return $this->error('No tienes permisos para ver esta iteración');
            }
            
            // Estadísticas de la iteración
            $stats = $this->getIterationStats($iteration);
            
            return $this->view('pages/issues/iterations/show', compact('iteration', 'stats'));
            
        } catch (\Throwable $e) {
            return $this->error('Error al cargar iteración: ' . $e->getMessage());
        }
    }

    /**
     * Muestra el formulario de creación
     */
    public function create()
    {
        try {
            $project_id = $_GET['project_id'] ?? null;
            
            // Datos para el formulario
            $projects = Project::where('is_active', 1)->orderBy('name')->get();
            
            return $this->view('pages/issues/iterations/create', compact(
                'projects', 'project_id'
            ));
            
        } catch (\Throwable $e) {
            return $this->error('Error al cargar formulario: ' . $e->getMessage());
        }
    }

    /**
     * Almacena una nueva iteración
     */
    public function store()
    {
        try {
            $data = $this->validateIterationData();
            
            // Crear la iteración
            $iteration = Iteration::create([
                'project_id' => $data['project_id'],
                'name' => $data['name'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date']
            ]);
            
            flash_success('Iteración creada exitosamente');
            return redirect()->to(url('/admin/iterations/' . $iteration->id));
            
        } catch (\Throwable $e) {
            flash_error('Error al crear iteración: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Muestra el formulario de edición
     */
    public function edit(int $id)
    {
        try {
            $iteration = Iteration::findOrFail($id);
            
            // Verificar permisos
            $user = auth_user();
            if (!$this->canEditIteration($iteration, $user)) {
                return $this->error('No tienes permisos para editar esta iteración');
            }
            
            // Datos para el formulario
            $projects = Project::where('is_active', 1)->orderBy('name')->get();
            
            return $this->view('pages/issues/iterations/edit', compact(
                'iteration', 'projects'
            ));
            
        } catch (\Throwable $e) {
            return $this->error('Error al cargar iteración: ' . $e->getMessage());
        }
    }

    /**
     * Actualiza una iteración
     */
    public function update(int $id)
    {
        try {
            $iteration = Iteration::findOrFail($id);
            
            // Verificar permisos
            $user = auth_user();
            if (!$this->canEditIteration($iteration, $user)) {
                return $this->error('No tienes permisos para editar esta iteración');
            }
            
            $data = $this->validateIterationData();
            
            // Actualizar la iteración
            $iteration->update([
                'project_id' => $data['project_id'],
                'name' => $data['name'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date']
            ]);
            
            flash_success('Iteración actualizada exitosamente');
            return redirect()->to(url('/admin/iterations/' . $iteration->id));
            
        } catch (\Throwable $e) {
            flash_error('Error al actualizar iteración: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Elimina una iteración
     */
    public function destroy(int $id)
    {
        try {
            $iteration = Iteration::findOrFail($id);
            
            // Verificar permisos
            $user = auth_user();
            if (!$this->canDeleteIteration($iteration, $user)) {
                return $this->error('No tienes permisos para eliminar esta iteración');
            }
            
            // Verificar si tiene datos relacionados
            if ($this->hasRelatedData($iteration)) {
                return $this->error('No se puede eliminar la iteración porque tiene incidencias o tareas asociadas');
            }
            
            $iteration->delete();
            
            flash_success('Iteración eliminada exitosamente');
            return redirect()->to(url('/admin/iterations'));
            
        } catch (\Throwable $e) {
            flash_error('Error al eliminar iteración: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * API: Obtiene iteraciones para select
     */
    public function apiIndex()
    {
        try {
            $project_id = $_GET['project_id'] ?? null;
            
            $query = Iteration::query();
            
            if ($project_id) {
                $query->where('project_id', $project_id);
            }
            
            $iterations = $query->select('id', 'name', 'project_id', 'start_date', 'end_date')
                ->orderBy('start_date', 'desc')
                ->get();
            
            return $this->json([
                'success' => true,
                'data' => $iterations
            ]);
            
        } catch (\Throwable $e) {
            return $this->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * API: Obtiene estadísticas de una iteración
     */
    public function apiStats(int $id)
    {
        try {
            $iteration = Iteration::findOrFail($id);
            
            // Verificar permisos
            $user = auth_user();
            if (!$this->canAccessIteration($iteration, $user)) {
                return $this->json([
                    'success' => false,
                    'message' => 'No tienes permisos para ver esta iteración'
                ], 403);
            }
            
            $stats = $this->getIterationStats($iteration);
            
            return $this->json([
                'success' => true,
                'data' => $stats
            ]);
            
        } catch (\Throwable $e) {
            return $this->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Valida los datos de la iteración
     */
    private function validateIterationData(): array
    {
        $project_id = (int) ($_POST['project_id'] ?? 0);
        $name = $_POST['name'] ?? '';
        $start_date = $_POST['start_date'] ?? '';
        $end_date = $_POST['end_date'] ?? '';
        
        // Validaciones
        if (empty($name)) {
            throw new \InvalidArgumentException('El nombre es requerido');
        }
        
        if ($project_id <= 0) {
            throw new \InvalidArgumentException('Debe seleccionar un proyecto');
        }
        
        if (empty($start_date)) {
            throw new \InvalidArgumentException('La fecha de inicio es requerida');
        }
        
        if (empty($end_date)) {
            throw new \InvalidArgumentException('La fecha de fin es requerida');
        }
        
        if (strtotime($start_date) >= strtotime($end_date)) {
            throw new \InvalidArgumentException('La fecha de fin debe ser posterior a la fecha de inicio');
        }
        
        return [
            'project_id' => $project_id,
            'name' => $name,
            'start_date' => $start_date,
            'end_date' => $end_date
        ];
    }

    /**
     * Verifica si el usuario puede acceder a la iteración
     */
    private function canAccessIteration(Iteration $iteration, array $user): bool
    {
        // Verificar acceso al proyecto
        if (!$iteration->project) {
            return false;
        }
        
        return $iteration->project->owner_user_id == $user['id'] ||
               $iteration->project->created_by_user_id == $user['id'] ||
               $iteration->project->visibility === 'public';
    }

    /**
     * Verifica si el usuario puede editar la iteración
     */
    private function canEditIteration(Iteration $iteration, array $user): bool
    {
        // Solo el propietario del proyecto puede editar
        return $iteration->project && $iteration->project->owner_user_id == $user['id'];
    }

    /**
     * Verifica si el usuario puede eliminar la iteración
     */
    private function canDeleteIteration(Iteration $iteration, array $user): bool
    {
        // Solo el propietario del proyecto puede eliminar
        return $iteration->project && $iteration->project->owner_user_id == $user['id'];
    }

    /**
     * Verifica si la iteración tiene datos relacionados
     */
    private function hasRelatedData(Iteration $iteration): bool
    {
        return $iteration->incidents()->count() > 0 || $iteration->tasks()->count() > 0;
    }

    /**
     * Obtiene estadísticas de la iteración
     */
    private function getIterationStats(Iteration $iteration): array
    {
        return [
            'status' => $iteration->getStatus(),
            'progress' => $iteration->getProgress(),
            'total_incidents' => $iteration->incidents()->count(),
            'open_incidents' => $iteration->incidents()->whereHas('status', function($q) {
                $q->where('name', '!=', 'Closed')
                  ->where('name', '!=', 'Resolved')
                  ->where('name', '!=', 'Invalid');
            })->count(),
            'total_tasks' => $iteration->tasks()->count(),
            'completed_tasks' => $iteration->tasks()->whereHas('status', function($q) {
                $q->where('is_closed', true);
            })->count(),
            'days_remaining' => max(0, $iteration->end_date ? 
                (strtotime($iteration->end_date) - strtotime(date('Y-m-d'))) / (60 * 60 * 24) : 0)
        ];
    }
}
