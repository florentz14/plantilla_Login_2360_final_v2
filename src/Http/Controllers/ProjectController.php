<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Traits\Exportable;
use App\Http\Traits\LiveSearchable;
use App\Http\Traits\Mailable;
use Exception;
use App\Http\Support\Collection;

/**
 * Project Controller
 * 
 * Maneja todas las operaciones relacionadas con proyectos:
 * - CRUD de proyectos
 * - Gestión de equipos
 * - Cronogramas y fechas
 * - Presupuestos y recursos
 * - Reportes y analytics
 */
class ProjectController extends Controller
{
    use Exportable, LiveSearchable, Mailable;

    /**
     * Muestra la lista de proyectos
     */
    public function index()
    {
        try {
            $userId = $this->userId();
            $userRole = $userId ? $this->getUserRole($userId) : 'guest';

            // Obtener filtros de la URL
            $filters = [
                'status' => $this->input('status', ''),
                'priority' => $this->input('priority', ''),
                'manager' => $this->input('manager', ''),
                'client' => $this->input('client', ''),
                'search' => $this->input('search', ''),
                'date_from' => $this->input('date_from', ''),
                'date_to' => $this->input('date_to', ''),
            ];

            // Obtener datos de proyectos
            $projectsData = $this->getProjectsData($userId, $userRole, $filters);

            return $this->view('pages/issues/projects/index', compact('projectsData', 'filters'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra el formulario para crear un nuevo proyecto
     */
    public function create()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener datos para el formulario
            $formData = $this->getProjectFormData($userId, $userRole);

            return $this->view('pages/issues/projects/create', compact('formData'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Almacena un nuevo proyecto
     */
    public function store()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Validar datos de entrada
            $validatedData = $this->validateProjectData($this->input());

            // Crear el proyecto
            $project = $this->createProject($validatedData, $userId);

            $this->flash('success', 'Proyecto creado exitosamente');
            $this->redirect('/issues/projects');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra un proyecto específico
     */
    public function show($id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener el proyecto
            $project = $this->getProjectById($id, $userId, $userRole);
            if (!$project) {
                $this->flash('error', 'Proyecto no encontrado');
                $this->redirect('/issues/projects');
            }

            // Obtener datos relacionados
            $relatedData = $this->getProjectRelatedData($project, $userId, $userRole);

            return $this->view('pages/issues/projects/show', compact('project', 'relatedData'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra el formulario para editar un proyecto
     */
    public function edit($id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener el proyecto
            $project = $this->getProjectById($id, $userId, $userRole);
            if (!$project) {
                $this->flash('error', 'Proyecto no encontrado');
                $this->redirect('/issues/projects');
            }

            // Obtener datos para el formulario
            $formData = $this->getProjectFormData($userId, $userRole);

            return $this->view('pages/issues/projects/edit', compact('project', 'formData'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Actualiza un proyecto existente
     */
    public function update($id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener el proyecto
            $project = $this->getProjectById($id, $userId, $userRole);
            if (!$project) {
                $this->flash('error', 'Proyecto no encontrado');
                $this->redirect('/issues/projects');
            }

            // Validar datos de entrada
            $validatedData = $this->validateProjectData($this->input());

            // Actualizar el proyecto
            $this->updateProject($project, $validatedData, $userId);

            $this->flash('success', 'Proyecto actualizado exitosamente');
            $this->redirect('/issues/projects/' . $id);
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Elimina un proyecto
     */
    public function destroy($id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener el proyecto
            $project = $this->getProjectById($id, $userId, $userRole);
            if (!$project) {
                $this->flash('error', 'Proyecto no encontrado');
                $this->redirect('/issues/projects');
            }

            // Eliminar el proyecto
            $this->deleteProject($project, $userId);

            $this->flash('success', 'Proyecto eliminado exitosamente');
            $this->redirect('/issues/projects');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Cambia el estado de un proyecto
     */
    public function updateStatus($id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $project = $this->getProjectById($id, $userId, $userRole);
            if (!$project) {
                $this->jsonError('Proyecto no encontrado', 404);
            }

            $newStatus = $this->input('status');
            $this->updateProjectStatus($project, $newStatus, $userId);

            $this->jsonSuccess(['message' => 'Estado actualizado exitosamente']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'project_update_status');
        }
    }

    /**
     * Asigna un proyecto a un equipo
     */
    public function assignTeam($id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $project = $this->getProjectById($id, $userId, $userRole);
            if (!$project) {
                $this->jsonError('Proyecto no encontrado', 404);
            }

            $teamId = $this->input('team_id');
            $this->assignProjectTeam($project, $teamId, $userId);

            $this->jsonSuccess(['message' => 'Equipo asignado exitosamente']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'project_assign_team');
        }
    }

    /**
     * Obtiene el cronograma de un proyecto
     */
    public function timeline($id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $project = $this->getProjectById($id, $userId, $userRole);
            if (!$project) {
                $this->jsonError('Proyecto no encontrado', 404);
            }

            $timeline = $this->getProjectTimeline($project, $userId, $userRole);

            $this->jsonSuccess($timeline);
        } catch (Exception $e) {
            $this->handleApiException($e, 'project_timeline');
        }
    }

    /**
     * Obtiene estadísticas de un proyecto
     */
    public function stats($id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $project = $this->getProjectById($id, $userId, $userRole);
            if (!$project) {
                $this->jsonError('Proyecto no encontrado', 404);
            }

            $stats = $this->getProjectStats($project, $userId, $userRole);

            $this->jsonSuccess($stats);
        } catch (Exception $e) {
            $this->handleApiException($e, 'project_stats');
        }
    }

    /**
     * Obtiene plantillas de proyectos
     */
    public function templates()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $templates = $this->getProjectTemplates($userId, $userRole);

            return $this->view('pages/projects/templates', compact('templates'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Crea un proyecto desde una plantilla
     */
    public function createFromTemplate($templateId)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $template = $this->getProjectTemplate($templateId, $userId, $userRole);
            if (!$template) {
                $this->flash('error', 'Plantilla no encontrada');
                $this->redirect('/projects/templates');
            }

            $formData = $this->getProjectFormData($userId, $userRole);
            $formData['template'] = $template;

            return $this->view('pages/projects/create-from-template', compact('formData'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Exporta proyectos a CSV
     */
    public function exportCsv()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $filters = $this->input();
            $projects = $this->getProjectsForExport($userId, $userRole, $filters);

            $headers = ['ID', 'Nombre', 'Descripción', 'Estado', 'Prioridad', 'Manager', 'Cliente', 'Fecha Inicio', 'Fecha Fin', 'Presupuesto'];
            $data = [];

            foreach ($projects as $project) {
                $data[] = [
                    $project['id'],
                    $project['name'],
                    $project['description'],
                    $project['status'],
                    $project['priority'],
                    $project['manager_name'],
                    $project['client_name'],
                    $project['start_date'],
                    $project['end_date'],
                    $project['budget']
                ];
            }

            $this->exportToCsv($data, $headers, 'proyectos_' . date('Y-m-d_H-i-s') . '.csv');
        } catch (Exception $e) {
            $this->handleApiException($e, 'projects_export_csv');
        }
    }

    /**
     * Métodos auxiliares privados
     */
    private function getProjectsData($userId, $userRole, $filters)
    {
        // Obtener parámetros de paginación
        $page = (int) ($this->input('page', 1));
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        // Simular datos de proyectos (en un entorno real, esto vendría de la base de datos)
        $allProjects = $this->getMockProjects();
        
        // Aplicar filtros
        $filteredProjects = $this->applyFilters($allProjects, $filters);
        
        // Calcular paginación
        $total = count($filteredProjects);
        $totalPages = ceil($total / $perPage);
        $projects = array_slice($filteredProjects, $offset, $perPage);
        
        return [
            'projects' => $projects,
            'total' => $total,
            'filters' => $filters,
            'statuses' => ['planning', 'active', 'on_hold', 'completed', 'cancelled'],
            'priorities' => ['low', 'medium', 'high', 'urgent'],
            'managers' => $this->getManagers(),
            'clients' => $this->getClients(),
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $totalPages,
                'from' => $offset + 1,
                'to' => min($offset + $perPage, $total),
                'total' => $total
            ]
        ];
    }

    private function getMockProjects()
    {
        return [
            [
                'id' => 1,
                'name' => 'Sistema de Gestión de Issues',
                'code' => 'SGI-001',
                'description' => 'Desarrollo de un sistema completo para gestión de issues',
                'status' => 'active',
                'priority' => 'high',
                'manager_name' => 'Juan Pérez',
                'client_name' => 'Empresa ABC',
                'progress' => 75,
                'start_date' => '2024-01-15',
                'end_date' => '2024-06-30',
                'color_hex' => '#3B82F6',
                'owner_name' => 'Juan Pérez',
                'created_by_name' => 'Admin Sistema',
                'visibility' => 'public',
                'team_members' => [
                    ['name' => 'Juan Pérez', 'avatar' => '/assets/avatars/avatar-1.svg', 'role' => 'Project Manager'],
                    ['name' => 'María García', 'avatar' => '/assets/avatars/avatar-2.svg', 'role' => 'Frontend Developer'],
                    ['name' => 'Carlos López', 'avatar' => '/assets/avatars/avatar-3.svg', 'role' => 'Backend Developer'],
                    ['name' => 'Ana Martínez', 'avatar' => '/assets/avatars/avatar-4.svg', 'role' => 'UI/UX Designer']
                ]
            ],
            [
                'id' => 2,
                'name' => 'Portal de Usuarios',
                'code' => 'PU-002',
                'description' => 'Portal web para gestión de usuarios',
                'status' => 'planning',
                'priority' => 'medium',
                'manager_name' => 'María García',
                'client_name' => 'Corporación XYZ',
                'progress' => 25,
                'start_date' => '2024-02-01',
                'end_date' => '2024-08-15',
                'color_hex' => '#10B981',
                'owner_name' => 'María García',
                'created_by_name' => 'Admin Sistema',
                'visibility' => 'private',
                'team_members' => [
                    ['name' => 'María García', 'avatar' => '/assets/avatars/avatar-2.svg', 'role' => 'Project Manager'],
                    ['name' => 'Pedro Rodríguez', 'avatar' => '/assets/avatars/avatar-5.svg', 'role' => 'Full Stack Developer'],
                    ['name' => 'Laura Sánchez', 'avatar' => '/assets/avatars/avatar-6.svg', 'role' => 'QA Tester']
                ]
            ],
            [
                'id' => 3,
                'name' => 'API de Integración',
                'code' => 'API-003',
                'description' => 'API REST para integración con sistemas externos',
                'status' => 'completed',
                'priority' => 'urgent',
                'manager_name' => 'Carlos López',
                'client_name' => 'Tech Solutions',
                'progress' => 100,
                'start_date' => '2023-11-01',
                'end_date' => '2024-01-31',
                'color_hex' => '#8B5CF6',
                'owner_name' => 'Carlos López',
                'created_by_name' => 'Admin Sistema',
                'visibility' => 'internal',
                'team_members' => [
                    ['name' => 'Carlos López', 'avatar' => '/assets/avatars/avatar-3.svg', 'role' => 'Lead Developer'],
                    ['name' => 'Miguel Torres', 'avatar' => '/assets/avatars/avatar-1.svg', 'role' => 'Backend Developer'],
                    ['name' => 'Sofia Herrera', 'avatar' => '/assets/avatars/avatar-4.svg', 'role' => 'DevOps Engineer'],
                    ['name' => 'Diego Morales', 'avatar' => '/assets/avatars/avatar-5.svg', 'role' => 'API Specialist'],
                    ['name' => 'Valentina Ruiz', 'avatar' => '/assets/avatars/avatar-6.svg', 'role' => 'Technical Writer']
                ]
            ]
        ];
    }

    private function applyFilters($projects, $filters)
    {
        $filtered = $projects;

        // Filtro por estado
        if (!empty($filters['status'])) {
            $filtered = array_filter($filtered, function($project) use ($filters) {
                return $project['status'] === $filters['status'];
            });
        }

        // Filtro por prioridad
        if (!empty($filters['priority'])) {
            $filtered = array_filter($filtered, function($project) use ($filters) {
                return $project['priority'] === $filters['priority'];
            });
        }

        // Filtro por búsqueda
        if (!empty($filters['search'])) {
            $search = strtolower($filters['search']);
            $filtered = array_filter($filtered, function($project) use ($search) {
                return strpos(strtolower($project['name']), $search) !== false ||
                       strpos(strtolower($project['description']), $search) !== false ||
                       strpos(strtolower($project['client_name']), $search) !== false;
            });
        }

        return array_values($filtered);
    }

    private function getManagers()
    {
        return [
            ['id' => 1, 'name' => 'Juan Pérez'],
            ['id' => 2, 'name' => 'María García'],
            ['id' => 3, 'name' => 'Carlos López']
        ];
    }

    private function getClients()
    {
        return [
            ['id' => 1, 'name' => 'Empresa ABC'],
            ['id' => 2, 'name' => 'Corporación XYZ'],
            ['id' => 3, 'name' => 'Tech Solutions']
        ];
    }

    private function getProjectFormData($userId, $userRole)
    {
        return [
            'teams' => [],
            'users' => [],
            'clients' => [],
            'priorities' => ['low', 'medium', 'high', 'urgent'],
            'statuses' => ['planning', 'active', 'on_hold', 'completed', 'cancelled'],
            'templates' => []
        ];
    }

    private function validateProjectData($data)
    {
        // Implementar validación
        return $data;
    }

    private function createProject($data, $userId)
    {
        // Implementar creación de proyecto
        return ['id' => 1, 'name' => $data['name']];
    }

    private function getProjectById($id, $userId, $userRole)
    {
        try {
            $query = \App\Models\Project::query();

            // Si no es admin, filtrar por permisos
            if ($userRole !== 'admin') {
                $query->where(function($q) use ($userId) {
                    $q->where('owner_user_id', '=', $userId)
                      ->orWhere('created_by_user_id', '=', $userId);
                });
            }

            // Cargar relaciones
            $project = $query->with(['owner', 'creator'])
                            ->find($id);

            if (!$project) {
                return null;
            }

            // Agregar conteos de relaciones
            $project->incidents_count = \App\Models\Incident::where('project_id', '=', $id)->count();
            $project->tasks_count = \App\Models\Task::where('project_id', '=', $id)->count();
            $project->iterations_count = \App\Models\Iteration::where('project_id', '=', $id)->count();
            $project->test_cases_count = \App\Models\TestCase::where('project_id', '=', $id)->count();

            // Agregar nombre del propietario
            $project->owner_name = $project->owner->nombre ?? 'Sin asignar';
            $project->creator_name = $project->creator->nombre ?? 'Desconocido';

            return $project;
        } catch (Exception $e) {
            error_log("Error getting project: " . $e->getMessage());
            return null;
        }
    }

    private function getProjectRelatedData($project, $userId, $userRole)
    {
        return [
            'tasks' => [],
            'team' => [],
            'timeline' => [],
            'budget' => [],
            'files' => [],
            'comments' => []
        ];
    }

    private function updateProject($project, $data, $userId)
    {
        // Implementar actualización de proyecto
    }

    private function deleteProject($project, $userId)
    {
        // Implementar eliminación de proyecto
    }

    private function updateProjectStatus($project, $status, $userId)
    {
        // Implementar cambio de estado
    }

    private function assignProjectTeam($project, $teamId, $userId)
    {
        // Implementar asignación de equipo
    }

    private function getProjectTimeline($project, $userId, $userRole)
    {
        return [
            'milestones' => [],
            'tasks' => [],
            'events' => []
        ];
    }

    private function getProjectStats($project, $userId, $userRole)
    {
        return [
            'progress' => 0,
            'budget_used' => 0,
            'tasks_completed' => 0,
            'team_performance' => 0
        ];
    }

    private function getProjectTemplates($userId, $userRole)
    {
        return [];
    }

    private function getProjectTemplate($templateId, $userId, $userRole)
    {
        return null;
    }

    private function getProjectsForExport($userId, $userRole, $filters)
    {
        return [];
    }

    // ==================== API METHODS ====================

    /**
     * API: Lista de proyectos
     */
    public function apiIndex()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $filters = [
                'status' => $this->input('status', ''),
                'priority' => $this->input('priority', ''),
                'manager' => $this->input('manager', ''),
                'client' => $this->input('client', ''),
                'search' => $this->input('search', ''),
                'date_from' => $this->input('date_from', ''),
                'date_to' => $this->input('date_to', ''),
            ];

            $projectsData = $this->getProjectsData($userId, $userRole, $filters);

            $this->jsonSuccess($projectsData);
        } catch (Exception $e) {
            $this->handleApiException($e, 'projects_api_index');
        }
    }

    /**
     * API: Crear proyecto
     */
    public function apiStore()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $validatedData = $this->validateProjectData($this->input());
            $project = $this->createProject($validatedData, $userId);

            $this->jsonSuccess(['project' => $project, 'message' => 'Proyecto creado exitosamente']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'projects_api_store');
        }
    }

    /**
     * API: Mostrar proyecto
     */
    public function apiShow($id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $project = $this->getProjectById($id, $userId, $userRole);
            if (!$project) {
                $this->jsonError('Proyecto no encontrado', 404);
            }

            $relatedData = $this->getProjectRelatedData($project, $userId, $userRole);

            $this->jsonSuccess(['project' => $project, 'related' => $relatedData]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'projects_api_show');
        }
    }

    /**
     * API: Actualizar proyecto
     */
    public function apiUpdate($id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $project = $this->getProjectById($id, $userId, $userRole);
            if (!$project) {
                $this->jsonError('Proyecto no encontrado', 404);
            }

            $validatedData = $this->validateProjectData($this->input());
            $this->updateProject($project, $validatedData, $userId);

            $this->jsonSuccess(['message' => 'Proyecto actualizado exitosamente']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'projects_api_update');
        }
    }

    /**
     * API: Eliminar proyecto
     */
    public function apiDestroy($id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $project = $this->getProjectById($id, $userId, $userRole);
            if (!$project) {
                $this->jsonError('Proyecto no encontrado', 404);
            }

            $this->deleteProject($project, $userId);

            $this->jsonSuccess(['message' => 'Proyecto eliminado exitosamente']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'projects_api_destroy');
        }
    }
}