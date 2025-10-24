<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Project;
use App\Models\User;
use App\Models\IncidentStatus;
use App\Models\PriorityLevel;
use App\Models\ReproducibilityType;
use App\Models\Iteration;
use App\Models\TestCase;
use App\Http\Support\Collection;

/**
 * Controlador para gestión de incidencias
 */
class IncidentController extends Controller
{
    /**
     * Lista todas las incidencias
     */
    public function index()
    {
        try {
            $user = auth_user();
            
            // Filtros
            $project_id = $_GET['project_id'] ?? null;
            $status_id = $_GET['status_id'] ?? null;
            $priority_id = $_GET['priority_id'] ?? null;
            $assigned_to = $_GET['assigned_to'] ?? null;
            $search = $_GET['search'] ?? '';
            
            $query = Incident::with([
                'project', 
                'status', 
                'priority', 
                'reproducibility', 
                'assignedTo', 
                'reporter',
                'iteration'
            ]);
            
            // Aplicar filtros
            if ($project_id) {
                $query->where('project_id', $project_id);
            }
            
            if ($status_id) {
                $query->where('status_id', $status_id);
            }
            
            if ($priority_id) {
                $query->where('priority_id', $priority_id);
            }
            
            if ($assigned_to) {
                $query->where('assigned_to_user_id', $assigned_to);
            }
            
            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('summary', 'LIKE', "%{$search}%")
                      ->orWhere('description_html', 'LIKE', "%{$search}%");
                });
            }
            
            $incidents = $query->orderBy('created_at', 'desc')->paginate(20);
            
            // Datos para filtros
            $projects = Project::where('is_active', 1)->orderBy('name')->get();
            $statuses = IncidentStatus::where('is_active', 1)->orderBy('name')->get();
            $priorities = PriorityLevel::where('is_active', 1)->orderBy('rank_order', 'desc')->get();
            $users = User::where('activo', 1)->orderBy('nombre')->get();
            
            return $this->view('pages/issues/incidents/index', compact(
                'incidents', 'projects', 'statuses', 'priorities', 'users'
            ));
            
        } catch (\Throwable $e) {
            return $this->error('Error al cargar incidencias: ' . $e->getMessage());
        }
    }

    /**
     * Muestra una incidencia específica
     */
    public function show(int $id)
    {
        try {
            $incident = Incident::with([
                'project',
                'status',
                'priority',
                'reproducibility',
                'assignedTo',
                'reporter',
                'iteration',
                'testCase',
                'attachments',
                'history' => function($q) {
                    $q->with(['user', 'status'])->orderBy('changed_at', 'desc');
                },
                'comments' => function($q) {
                    $q->with('user')->orderBy('created_at', 'asc');
                }
            ])->findOrFail($id);
            
            // Verificar permisos de acceso
            $user = auth_user();
            if (!$this->canAccessIncident($incident, $user)) {
                return $this->error('No tienes permisos para ver esta incidencia');
            }
            
            return $this->view('pages/issues/incidents/show', compact('incident'));
            
        } catch (\Throwable $e) {
            return $this->error('Error al cargar incidencia: ' . $e->getMessage());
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
            $statuses = IncidentStatus::where('is_active', 1)->orderBy('name')->get();
            $priorities = PriorityLevel::where('is_active', 1)->orderBy('rank_order', 'desc')->get();
            $reproducibilities = ReproducibilityType::where('is_active', 1)->orderBy('name')->get();
            $users = User::where('activo', 1)->orderBy('nombre')->get();
            $iterations = $project_id ? 
                Iteration::where('project_id', $project_id)->orderBy('start_date', 'desc')->get() : 
                collect();
            $testCases = $project_id ? 
                TestCase::where('project_id', $project_id)->orderBy('title')->get() : 
                collect();
            
            return $this->view('pages/issues/incidents/create', compact(
                'projects', 'statuses', 'priorities', 'reproducibilities', 
                'users', 'iterations', 'testCases', 'project_id'
            ));
            
        } catch (\Throwable $e) {
            return $this->error('Error al cargar formulario: ' . $e->getMessage());
        }
    }

    /**
     * Almacena una nueva incidencia
     */
    public function store()
    {
        try {
            $data = $this->validateIncidentData();
            $user = auth_user();
            
            // Crear la incidencia
            $incident = Incident::create([
                'summary' => $data['summary'],
                'priority_id' => $data['priority_id'],
                'reproducibility_id' => $data['reproducibility_id'],
                'status_id' => $data['status_id'],
                'reporter_email' => $data['reporter_email'],
                'iteration_id' => $data['iteration_id'],
                'project_id' => $data['project_id'],
                'assigned_to_user_id' => $data['assigned_to_user_id'],
                'description_html' => $data['description_html'],
                'initial_comment' => $data['initial_comment'],
                'created_by_user_id' => $user['id'],
                'test_case_id' => $data['test_case_id']
            ]);
            
            // Crear entrada en el historial
            $incident->history()->create([
                'changed_at' => now()->format('Y-m-d H:i:s'),
                'user_id' => $user['id'],
                'comment' => 'Incidencia creada',
                'status_id' => $data['status_id']
            ]);
            
            flash_success('Incidencia creada exitosamente');
            return redirect()->to(url('/admin/incidents/' . $incident->id));
            
        } catch (\Throwable $e) {
            flash_error('Error al crear incidencia: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Muestra el formulario de edición
     */
    public function edit(int $id)
    {
        try {
            $incident = Incident::with(['project', 'iteration'])->findOrFail($id);
            
            // Verificar permisos
            $user = auth_user();
            if (!$this->canEditIncident($incident, $user)) {
                return $this->error('No tienes permisos para editar esta incidencia');
            }
            
            // Datos para el formulario
            $projects = Project::where('is_active', 1)->orderBy('name')->get();
            $statuses = IncidentStatus::where('is_active', 1)->orderBy('name')->get();
            $priorities = PriorityLevel::where('is_active', 1)->orderBy('rank_order', 'desc')->get();
            $reproducibilities = ReproducibilityType::where('is_active', 1)->orderBy('name')->get();
            $users = User::where('activo', 1)->orderBy('nombre')->get();
            $iterations = $incident->project ? 
                Iteration::where('project_id', $incident->project_id)->orderBy('start_date', 'desc')->get() : 
                collect();
            $testCases = $incident->project ? 
                TestCase::where('project_id', $incident->project_id)->orderBy('title')->get() : 
                collect();
            
            return $this->view('pages/issues/incidents/edit', compact(
                'incident', 'projects', 'statuses', 'priorities', 'reproducibilities', 
                'users', 'iterations', 'testCases'
            ));
            
        } catch (\Throwable $e) {
            return $this->error('Error al cargar incidencia: ' . $e->getMessage());
        }
    }

    /**
     * Actualiza una incidencia
     */
    public function update(int $id)
    {
        try {
            $incident = Incident::findOrFail($id);
            
            // Verificar permisos
            $user = auth_user();
            if (!$this->canEditIncident($incident, $user)) {
                return $this->error('No tienes permisos para editar esta incidencia');
            }
            
            $data = $this->validateIncidentData();
            $oldStatusId = $incident->status_id;
            
            // Actualizar la incidencia
            $incident->update([
                'summary' => $data['summary'],
                'priority_id' => $data['priority_id'],
                'reproducibility_id' => $data['reproducibility_id'],
                'status_id' => $data['status_id'],
                'reporter_email' => $data['reporter_email'],
                'iteration_id' => $data['iteration_id'],
                'project_id' => $data['project_id'],
                'assigned_to_user_id' => $data['assigned_to_user_id'],
                'description_html' => $data['description_html'],
                'initial_comment' => $data['initial_comment'],
                'test_case_id' => $data['test_case_id']
            ]);
            
            // Crear entrada en el historial si cambió el estado
            if ($oldStatusId != $data['status_id']) {
                $incident->history()->create([
                    'changed_at' => now()->format('Y-m-d H:i:s'),
                    'user_id' => $user['id'],
                    'comment' => 'Estado cambiado',
                    'status_id' => $data['status_id']
                ]);
            }
            
            flash_success('Incidencia actualizada exitosamente');
            return redirect()->to(url('/admin/incidents/' . $incident->id));
            
        } catch (\Throwable $e) {
            flash_error('Error al actualizar incidencia: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Elimina una incidencia
     */
    public function destroy(int $id)
    {
        try {
            $incident = Incident::findOrFail($id);
            
            // Verificar permisos
            $user = auth_user();
            if (!$this->canDeleteIncident($incident, $user)) {
                return $this->error('No tienes permisos para eliminar esta incidencia');
            }
            
            $incident->delete();
            
            flash_success('Incidencia eliminada exitosamente');
            return redirect()->to(url('/admin/incidents'));
            
        } catch (\Throwable $e) {
            flash_error('Error al eliminar incidencia: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Asigna una incidencia a un usuario
     */
    public function assign(int $id)
    {
        try {
            $incident = Incident::findOrFail($id);
            
            // Verificar permisos
            $user = auth_user();
            if (!$this->canEditIncident($incident, $user)) {
                return $this->error('No tienes permisos para asignar esta incidencia');
            }
            
            $assigned_to_user_id = (int) ($_POST['assigned_to_user_id'] ?? 0);
            
            if ($assigned_to_user_id <= 0) {
                return $this->error('Debe seleccionar un usuario');
            }
            
            $oldAssignedTo = $incident->assigned_to_user_id;
            
            $incident->update([
                'assigned_to_user_id' => $assigned_to_user_id
            ]);
            
            // Crear entrada en el historial
            $incident->history()->create([
                'changed_at' => now()->format('Y-m-d H:i:s'),
                'user_id' => $user['id'],
                'comment' => 'Incidencia asignada',
                'status_id' => $incident->status_id
            ]);
            
            flash_success('Incidencia asignada exitosamente');
            return redirect()->back();
            
        } catch (\Throwable $e) {
            flash_error('Error al asignar incidencia: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Cambia el estado de una incidencia
     */
    public function changeStatus(int $id)
    {
        try {
            $incident = Incident::findOrFail($id);
            
            // Verificar permisos
            $user = auth_user();
            if (!$this->canEditIncident($incident, $user)) {
                return $this->error('No tienes permisos para cambiar el estado de esta incidencia');
            }
            
            $status_id = (int) ($_POST['status_id'] ?? 0);
            $comment = $_POST['comment'] ?? '';
            
            if ($status_id <= 0) {
                return $this->error('Debe seleccionar un estado válido');
            }
            
            $oldStatusId = $incident->status_id;
            
            $incident->update([
                'status_id' => $status_id
            ]);
            
            // Crear entrada en el historial
            $incident->history()->create([
                'changed_at' => now()->format('Y-m-d H:i:s'),
                'user_id' => $user['id'],
                'comment' => $comment ?: 'Estado cambiado',
                'status_id' => $status_id
            ]);
            
            flash_success('Estado de incidencia actualizado exitosamente');
            return redirect()->back();
            
        } catch (\Throwable $e) {
            flash_error('Error al cambiar estado: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * API: Obtiene incidencias para select
     */
    public function apiIndex()
    {
        try {
            $project_id = $_GET['project_id'] ?? null;
            
            $query = Incident::with(['status', 'priority']);
            
            if ($project_id) {
                $query->where('project_id', $project_id);
            }
            
            $incidents = $query->select('id', 'summary', 'project_id', 'status_id', 'priority_id')
                ->orderBy('summary')
                ->get();
            
            return $this->json([
                'success' => true,
                'data' => $incidents
            ]);
            
        } catch (\Throwable $e) {
            return $this->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * API: Obtiene estadísticas de incidencias
     */
    public function apiStats()
    {
        try {
            $project_id = $_GET['project_id'] ?? null;
            
            $query = Incident::query();
            
            if ($project_id) {
                $query->where('project_id', $project_id);
            }
            
            $stats = [
                'total' => $query->count(),
                'open' => $query->whereHas('status', function($q) {
                    $q->where('name', '!=', 'Closed')
                      ->where('name', '!=', 'Resolved')
                      ->where('name', '!=', 'Invalid');
                })->count(),
                'by_status' => $query->with('status')
                    ->get()
                    ->groupBy('status.name')
                    ->map(function($group) {
                        return $group->count();
                    }),
                'by_priority' => $query->with('priority')
                    ->get()
                    ->groupBy('priority.name')
                    ->map(function($group) {
                        return $group->count();
                    })
            ];
            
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
     * Valida los datos de la incidencia
     */
    private function validateIncidentData(): array
    {
        $summary = $_POST['summary'] ?? '';
        $priority_id = (int) ($_POST['priority_id'] ?? 0);
        $reproducibility_id = (int) ($_POST['reproducibility_id'] ?? 0);
        $status_id = (int) ($_POST['status_id'] ?? 0);
        $reporter_email = $_POST['reporter_email'] ?? '';
        $iteration_id = (int) ($_POST['iteration_id'] ?? 0);
        $project_id = (int) ($_POST['project_id'] ?? 0);
        $assigned_to_user_id = (int) ($_POST['assigned_to_user_id'] ?? 0);
        $description_html = $_POST['description_html'] ?? '';
        $initial_comment = $_POST['initial_comment'] ?? '';
        $test_case_id = (int) ($_POST['test_case_id'] ?? 0);
        
        // Validaciones
        if (empty($summary)) {
            throw new \InvalidArgumentException('El resumen es requerido');
        }
        
        if ($priority_id <= 0) {
            throw new \InvalidArgumentException('Debe seleccionar una prioridad');
        }
        
        if ($reproducibility_id <= 0) {
            throw new \InvalidArgumentException('Debe seleccionar una reproducibilidad');
        }
        
        if ($status_id <= 0) {
            throw new \InvalidArgumentException('Debe seleccionar un estado');
        }
        
        if ($project_id <= 0) {
            throw new \InvalidArgumentException('Debe seleccionar un proyecto');
        }
        
        if (!empty($reporter_email) && !filter_var($reporter_email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('El email del reportero no es válido');
        }
        
        return [
            'summary' => $summary,
            'priority_id' => $priority_id,
            'reproducibility_id' => $reproducibility_id,
            'status_id' => $status_id,
            'reporter_email' => $reporter_email,
            'iteration_id' => $iteration_id ?: null,
            'project_id' => $project_id,
            'assigned_to_user_id' => $assigned_to_user_id ?: null,
            'description_html' => $description_html,
            'initial_comment' => $initial_comment,
            'test_case_id' => $test_case_id ?: null
        ];
    }

    /**
     * Verifica si el usuario puede acceder a la incidencia
     */
    private function canAccessIncident(Incident $incident, array $user): bool
    {
        // Verificar acceso al proyecto
        if (!$incident->project) {
            return false;
        }
        
        // El reportero siempre puede acceder
        if ($incident->created_by_user_id == $user['id']) {
            return true;
        }
        
        // El asignado siempre puede acceder
        if ($incident->assigned_to_user_id == $user['id']) {
            return true;
        }
        
        // Verificar acceso al proyecto
        return $incident->project->owner_user_id == $user['id'] ||
               $incident->project->created_by_user_id == $user['id'] ||
               $incident->project->visibility === 'public';
    }

    /**
     * Verifica si el usuario puede editar la incidencia
     */
    private function canEditIncident(Incident $incident, array $user): bool
    {
        // El reportero puede editar
        if ($incident->created_by_user_id == $user['id']) {
            return true;
        }
        
        // El asignado puede editar
        if ($incident->assigned_to_user_id == $user['id']) {
            return true;
        }
        
        // El propietario del proyecto puede editar
        if ($incident->project && $incident->project->owner_user_id == $user['id']) {
            return true;
        }
        
        return false;
    }

    /**
     * Verifica si el usuario puede eliminar la incidencia
     */
    private function canDeleteIncident(Incident $incident, array $user): bool
    {
        // Solo el reportero o el propietario del proyecto pueden eliminar
        return $incident->created_by_user_id == $user['id'] ||
               ($incident->project && $incident->project->owner_user_id == $user['id']);
    }
}
