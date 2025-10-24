<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Traits\Exportable;
use App\Http\Traits\LiveSearchable;
use App\Http\Traits\Mailable;
use Exception;
use App\Http\Support\Collection;

/**
 * Task Controller
 * 
 * Maneja todas las operaciones relacionadas con tareas:
 * - CRUD de tareas
 * - Gestión de estados (Kanban)
 * - Asignación de tareas
 * - Seguimiento de tiempo
 * - Reportes de productividad
 */
class TaskController extends Controller
{
    use Exportable, LiveSearchable, Mailable;

    /**
     * Muestra la lista de tareas
     */
    public function index()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener filtros de la URL
            $filters = [
                'status' => $this->input('status', ''),
                'priority' => $this->input('priority', ''),
                'assignee' => $this->input('assignee', ''),
                'project' => $this->input('project', ''),
                'search' => $this->input('search', ''),
                'date_from' => $this->input('date_from', ''),
                'date_to' => $this->input('date_to', ''),
            ];

            // Obtener datos de tareas
            $tasksData = $this->getTasksData($userId, $userRole, $filters);

            return $this->view('pages/issues/tasks/index', compact('tasksData', 'filters'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra el formulario para crear una nueva tarea
     */
    public function create()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener datos para el formulario
            $formData = $this->getTaskFormData($userId, $userRole);

            return $this->view('pages/issues/tasks/create', compact('formData'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Almacena una nueva tarea
     */
    public function store()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Validar datos de entrada
            $validatedData = $this->validateTaskData($this->input());

            // Crear la tarea
            $task = $this->createTask($validatedData, $userId);

            $this->setFlash('success', 'Tarea creada exitosamente');
            $this->redirect('/tasks');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra una tarea específica
     */
    public function show($id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener la tarea
            $task = $this->getTaskById($id, $userId, $userRole);
            if (!$task) {
                $this->setFlash('error', 'Tarea no encontrada');
                $this->redirect('/tasks');
            }

            // Obtener datos relacionados
            $relatedData = $this->getTaskRelatedData($task, $userId, $userRole);

            return $this->view('pages/issues/tasks/show', compact('task', 'relatedData'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra el formulario para editar una tarea
     */
    public function edit($id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener la tarea
            $task = $this->getTaskById($id, $userId, $userRole);
            if (!$task) {
                $this->setFlash('error', 'Tarea no encontrada');
                $this->redirect('/tasks');
            }

            // Obtener datos para el formulario
            $formData = $this->getTaskFormData($userId, $userRole);

            return $this->view('pages/issues/tasks/edit', compact('task', 'formData'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Actualiza una tarea existente
     */
    public function update($id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener la tarea
            $task = $this->getTaskById($id, $userId, $userRole);
            if (!$task) {
                $this->setFlash('error', 'Tarea no encontrada');
                $this->redirect('/tasks');
            }

            // Validar datos de entrada
            $validatedData = $this->validateTaskData($this->input());

            // Actualizar la tarea
            $this->updateTask($task, $validatedData, $userId);

            $this->setFlash('success', 'Tarea actualizada exitosamente');
            $this->redirect('/tasks/' . $id);
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Elimina una tarea
     */
    public function destroy($id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener la tarea
            $task = $this->getTaskById($id, $userId, $userRole);
            if (!$task) {
                $this->setFlash('error', 'Tarea no encontrada');
                $this->redirect('/tasks');
            }

            // Eliminar la tarea
            $this->deleteTask($task, $userId);

            $this->setFlash('success', 'Tarea eliminada exitosamente');
            $this->redirect('/tasks');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Cambia el estado de una tarea (para Kanban)
     */
    public function updateStatus($id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $task = $this->getTaskById($id, $userId, $userRole);
            if (!$task) {
                $this->jsonError('Tarea no encontrada', 404);
            }

            $newStatus = $this->input('status');
            $this->updateTaskStatus($task, $newStatus, $userId);

            $this->jsonSuccess(['message' => 'Estado actualizado exitosamente']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'task_update_status');
        }
    }

    /**
     * Asigna una tarea a un usuario
     */
    public function assign($id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $task = $this->getTaskById($id, $userId, $userRole);
            if (!$task) {
                $this->jsonError('Tarea no encontrada', 404);
            }

            $assigneeId = $this->input('assignee_id');
            $this->assignTask($task, $assigneeId, $userId);

            $this->jsonSuccess(['message' => 'Tarea asignada exitosamente']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'task_assign');
        }
    }

    /**
     * Muestra la vista del Kanban o devuelve datos JSON
     */
    public function kanban()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $kanbanData = $this->getKanbanData($userId, $userRole);

            // Si es una petición AJAX, devolver JSON
            if ($this->isAjaxRequest()) {
                return $this->jsonSuccess($kanbanData);
            }

            // Si no, renderizar la vista
            return $this->view('pages/issues/tasks/kanban', [
                'title' => 'Tablero Kanban',
                'kanbanData' => $kanbanData
            ]);
        } catch (Exception $e) {
            if ($this->isAjaxRequest()) {
                return $this->handleApiException($e, 'tasks_kanban');
            }
            return $this->handleException($e, 'tasks_kanban_view');
        }
    }

    /**
     * Detecta si la petición es AJAX
     */
    protected function isAjaxRequest(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
    }

    /**
     * Obtiene estadísticas de tareas
     */
    public function stats()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $stats = $this->getTaskStats($userId, $userRole);

            $this->jsonSuccess($stats);
        } catch (Exception $e) {
            $this->handleApiException($e, 'tasks_stats');
        }
    }

    /**
     * Exporta tareas a CSV
     */
    public function exportCsv()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $filters = $this->input();
            $tasks = $this->getTasksForExport($userId, $userRole, $filters);

            $headers = ['ID', 'Título', 'Descripción', 'Estado', 'Prioridad', 'Asignado', 'Proyecto', 'Fecha Creación', 'Fecha Límite'];
            $data = [];

            foreach ($tasks as $task) {
                $data[] = [
                    $task['id'],
                    $task['title'],
                    $task['description'],
                    $task['status'],
                    $task['priority'],
                    $task['assignee_name'],
                    $task['project_name'],
                    $task['created_at'],
                    $task['due_date']
                ];
            }

            $this->exportToCsv($data, $headers, 'tareas_' . date('Y-m-d_H-i-s') . '.csv');
        } catch (Exception $e) {
            $this->handleApiException($e, 'tasks_export_csv');
        }
    }

    /**
     * Métodos auxiliares privados
     */
    private function getTasksData($userId, $userRole, $filters)
    {
        // Implementar lógica para obtener tareas con filtros
        return [
            'tasks' => [],
            'total' => 0,
            'filters' => $filters,
            'statuses' => ['todo', 'in_progress', 'review', 'completed'],
            'priorities' => ['low', 'medium', 'high', 'urgent'],
            'projects' => [],
            'assignees' => []
        ];
    }

    private function getTaskFormData($userId, $userRole)
    {
        return [
            'projects' => [],
            'users' => [],
            'priorities' => ['low', 'medium', 'high', 'urgent'],
            'statuses' => ['todo', 'in_progress', 'review', 'completed'],
            'tags' => []
        ];
    }

    private function validateTaskData($data)
    {
        // Implementar validación
        return $data;
    }

    private function createTask($data, $userId)
    {
        // Implementar creación de tarea
        return ['id' => 1, 'title' => $data['title']];
    }

    private function getTaskById($id, $userId, $userRole)
    {
        // Implementar obtención de tarea por ID
        return ['id' => $id, 'title' => 'Tarea de ejemplo'];
    }

    private function getTaskRelatedData($task, $userId, $userRole)
    {
        return [
            'comments' => [],
            'attachments' => [],
            'time_entries' => [],
            'history' => []
        ];
    }

    private function updateTask($task, $data, $userId)
    {
        // Implementar actualización de tarea
    }

    private function deleteTask($task, $userId)
    {
        // Implementar eliminación de tarea
    }

    private function updateTaskStatus($task, $newStatus, $userId)
    {
        try {
            // Mapear el estado del Kanban a ID de estado en la base de datos
            $statusMap = [
                'todo' => 1,  // Pendiente
                'in_progress' => 2,  // En Progreso
                'review' => 3,  // En Revisión
                'done' => 4,  // Completado
                'completed' => 4  // Completado (alias)
            ];

            // Si el nuevo estado es un ID numérico, usarlo directamente
            if (is_numeric($newStatus)) {
                $statusId = (int) $newStatus;
            } 
            // Si es un string, buscar en el mapa
            elseif (isset($statusMap[$newStatus])) {
                $statusId = $statusMap[$newStatus];
            } 
            // Intentar encontrar el estado por nombre
            else {
                $status = \App\Models\TaskStatus::where('nombre', 'LIKE', "%{$newStatus}%")->first();
                if (!$status) {
                    throw new Exception("Estado no válido: {$newStatus}");
                }
                $statusId = $status->id;
            }

            // Actualizar el estado de la tarea
            $task->status_id = $statusId;
            
            // Si el nuevo estado es "completado", marcar la fecha de completado
            if (in_array($statusId, [4]) || in_array($newStatus, ['done', 'completed'])) {
                $task->completed_at = date('Y-m-d H:i:s');
            } 
            // Si se mueve desde completado a otro estado, limpiar la fecha de completado
            elseif ($task->completed_at) {
                $task->completed_at = null;
            }

            $task->save();

            // Crear registro de auditoría
            $this->createAuditLog('task_status_updated', [
                'task_id' => $task->id,
                'task_title' => $task->title,
                'old_status_id' => $task->getOriginal('status_id'),
                'new_status_id' => $statusId,
                'new_status' => $newStatus,
                'user_id' => $userId
            ]);

            return true;
        } catch (Exception $e) {
            error_log("Error updating task status: " . $e->getMessage());
            throw $e;
        }
    }

    private function assignTask($task, $assigneeId, $userId)
    {
        // Implementar asignación de tarea
    }

    private function getKanbanData($userId, $userRole)
    {
        try {
            $query = \App\Models\Task::query();

            // Filtrar por rol de usuario
            if ($userRole !== 'admin') {
                $query->where(function($q) use ($userId) {
                    $q->where('assigned_to_user_id', '=', $userId)
                      ->orWhere('created_by_user_id', '=', $userId);
                });
            }

            // Obtener todas las tareas con sus relaciones
            $tasks = $query->with(['status', 'priority', 'assignedTo', 'project'])
                          ->orderBy('priority_id', 'desc')
                          ->orderBy('due_date', 'asc')
                          ->get();

            // Organizar tareas por estado
            $kanbanData = [
                'todo' => [],
                'in_progress' => [],
                'review' => [],
                'completed' => []
            ];

            foreach ($tasks as $task) {
                $taskData = [
                    'id' => $task->id,
                    'title' => $task->title,
                    'description' => $task->description ?? '',
                    'status' => $task->status->nombre ?? 'Sin estado',
                    'status_id' => $task->status_id,
                    'priority' => $task->priority->nombre ?? 'Media',
                    'priority_id' => $task->priority_id,
                    'priority_class' => $this->getPriorityClass($task->priority->nombre ?? 'Media'),
                    'assigned_to' => $task->assignedTo->nombre ?? 'Sin asignar',
                    'assigned_to_id' => $task->assigned_to_user_id,
                    'project' => $task->project->nombre ?? 'Sin proyecto',
                    'project_id' => $task->project_id,
                    'due_date' => $task->due_date ? $task->due_date->format('Y-m-d') : null,
                    'estimated_hours' => $task->estimated_hours,
                    'actual_hours' => $task->actual_hours,
                    'completed_at' => $task->completed_at ? $task->completed_at->format('Y-m-d H:i') : null,
                    'labels' => $this->getTaskLabels($task)
                ];

                // Clasificar por estado (mapear estados a columnas del Kanban)
                $statusName = strtolower($task->status->nombre ?? '');
                
                if (strpos($statusName, 'pendiente') !== false || strpos($statusName, 'por hacer') !== false || strpos($statusName, 'nueva') !== false) {
                    $kanbanData['todo'][] = $taskData;
                } elseif (strpos($statusName, 'progreso') !== false || strpos($statusName, 'desarrollo') !== false || strpos($statusName, 'en curso') !== false) {
                    $kanbanData['in_progress'][] = $taskData;
                } elseif (strpos($statusName, 'revisión') !== false || strpos($statusName, 'revision') !== false || strpos($statusName, 'prueba') !== false) {
                    $kanbanData['review'][] = $taskData;
                } elseif (strpos($statusName, 'completad') !== false || strpos($statusName, 'finalizada') !== false || strpos($statusName, 'cerrad') !== false) {
                    $kanbanData['completed'][] = $taskData;
                } else {
                    // Por defecto, poner en "todo" si no coincide con ninguno
                    $kanbanData['todo'][] = $taskData;
                }
            }

            return $kanbanData;
        } catch (Exception $e) {
            error_log("Error getting Kanban data: " . $e->getMessage());
            return [
                'todo' => [],
                'in_progress' => [],
                'review' => [],
                'completed' => []
            ];
        }
    }

    private function getPriorityClass($priority)
    {
        $priorityLower = strtolower($priority);
        
        if (strpos($priorityLower, 'crítica') !== false || strpos($priorityLower, 'critica') !== false) {
            return 'critical';
        } elseif (strpos($priorityLower, 'alta') !== false) {
            return 'high';
        } elseif (strpos($priorityLower, 'baja') !== false) {
            return 'low';
        } else {
            return 'medium';
        }
    }

    private function getTaskLabels($task)
    {
        $labels = [];
        
        // Agregar etiqueta basada en el proyecto
        if ($task->project) {
            $labels[] = [
                'text' => $task->project->nombre,
                'color' => 'blue'
            ];
        }

        // Agregar etiqueta si está atrasada
        if ($task->due_date && $task->due_date->isPast() && !$task->completed_at) {
            $labels[] = [
                'text' => 'Atrasada',
                'color' => 'red'
            ];
        }

        // Agregar etiqueta de urgente si la fecha de vencimiento es pronto
        if ($task->due_date && !$task->completed_at) {
            $daysUntilDue = now()->diffInDays($task->due_date, false);
            if ($daysUntilDue >= 0 && $daysUntilDue <= 3) {
                $labels[] = [
                    'text' => 'Urgente',
                    'color' => 'orange'
                ];
            }
        }

        return $labels;
    }

    private function getTaskStats($userId, $userRole)
    {
        return [
            'total' => 0,
            'completed' => 0,
            'pending' => 0,
            'overdue' => 0,
            'completion_rate' => 0
        ];
    }

    private function getTasksForExport($userId, $userRole, $filters)
    {
        return [];
    }
}