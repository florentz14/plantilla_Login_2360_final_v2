<?php

namespace App\Models;

class TaskStatus extends Model
{
    protected string $table = 'task_statuses';

    protected array $fillable = [
        'key_name',
        'display_name',
        'is_closed',
        'sort_order'
    ];

    protected array $casts = [
        'is_closed' => 'boolean',
        'sort_order' => 'integer'
    ];

    // ============================================================================
    // RELACIONES
    // ============================================================================

    /**
     * Tareas con este estado
     */
    public function tasks()
    {
        return $this->hasMany(Task::class, 'status_id');
    }

    // ============================================================================
    // SCOPES
    // ============================================================================

    /**
     * Scope para estados abiertos
     */
    public function scopeOpen($query)
    {
        return $query->where('is_closed', false);
    }

    /**
     * Scope para estados cerrados
     */
    public function scopeClosed($query)
    {
        return $query->where('is_closed', true);
    }

    /**
     * Scope para ordenar por sort_order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc');
    }

    // ============================================================================
    // MÉTODOS DE UTILIDAD
    // ============================================================================

    /**
     * Verificar si es un estado abierto
     */
    public function isOpenState()
    {
        return !$this->is_closed;
    }

    /**
     * Verificar si es un estado cerrado
     */
    public function isClosedState()
    {
        return $this->is_closed;
    }

    /**
     * Obtener color del estado
     */
    public function getColor()
    {
        $colors = [
            'todo' => '#6B7280',           // Gris
            'in_progress' => '#3B82F6',    // Azul
            'review' => '#F59E0B',         // Amarillo
            'testing' => '#8B5CF6',        // Púrpura
            'blocked' => '#EF4444',        // Rojo
            'done' => '#10B981'            // Verde
        ];

        return $colors[$this->key_name] ?? '#6B7280';
    }

    /**
     * Obtener ícono del estado
     */
    public function getIcon()
    {
        $icons = [
            'todo' => 'bi-circle',
            'in_progress' => 'bi-arrow-clockwise',
            'review' => 'bi-eye',
            'testing' => 'bi-bug',
            'blocked' => 'bi-exclamation-triangle',
            'done' => 'bi-check-circle-fill'
        ];

        return $icons[$this->key_name] ?? 'bi-circle';
    }

    /**
     * Obtener descripción del estado
     */
    public function getDescription()
    {
        $descriptions = [
            'todo' => 'Tarea pendiente por hacer',
            'in_progress' => 'Tarea en progreso',
            'review' => 'Tarea en revisión',
            'testing' => 'Tarea en fase de testing',
            'blocked' => 'Tarea bloqueada',
            'done' => 'Tarea completada'
        ];

        return $descriptions[$this->key_name] ?? 'Estado desconocido';
    }

    /**
     * Obtener conteo de tareas
     */
    public function getTaskCount()
    {
        return $this->tasks()->count();
    }

    /**
     * Obtener conteo de tareas abiertas
     */
    public function getOpenTaskCount()
    {
        return $this->tasks()->where('completed_at', null)->count();
    }

    /**
     * Obtener estadísticas del estado
     */
    public function getStats()
    {
        return [
            'total_tasks' => $this->getTaskCount(),
            'open_tasks' => $this->getOpenTaskCount(),
            'is_open_state' => $this->isOpenState(),
            'is_closed_state' => $this->isClosedState(),
            'color' => $this->getColor(),
            'icon' => $this->getIcon(),
            'description' => $this->getDescription(),
            'sort_order' => $this->sort_order
        ];
    }

    /**
     * Obtener todos los estados disponibles para transición
     */
    public function getAvailableTransitions()
    {
        $transitions = [
            'todo' => ['in_progress', 'blocked'],
            'in_progress' => ['review', 'testing', 'blocked', 'done'],
            'review' => ['in_progress', 'testing', 'done', 'blocked'],
            'testing' => ['done', 'in_progress', 'blocked'],
            'blocked' => ['todo', 'in_progress'],
            'done' => ['in_progress', 'review'] // Reabrir si es necesario
        ];

        return $transitions[$this->key_name] ?? [];
    }

    /**
     * Verificar si se puede transicionar a otro estado
     */
    public function canTransitionTo($targetStatusKey)
    {
        $availableTransitions = $this->getAvailableTransitions();
        return in_array($targetStatusKey, $availableTransitions);
    }

    /**
     * Obtener estados ordenados por flujo de trabajo
     */
    public static function getWorkflowOrder()
    {
        return self::ordered()->get();
    }

    /**
     * Obtener estados abiertos
     */
    public static function getOpenStates()
    {
        return self::open()->ordered()->get();
    }

    /**
     * Obtener estados cerrados
     */
    public static function getClosedStates()
    {
        return self::closed()->ordered()->get();
    }

    /**
     * Obtener estado por defecto
     */
    public static function getDefaultStatus()
    {
        return self::where('key_name', 'todo')->first();
    }

    /**
     * Obtener resumen de estados
     */
    public static function getStatusSummary()
    {
        $statuses = self::ordered()->get();
        $summary = [];

        foreach ($statuses as $status) {
            $openTasks = $status->tasks()
                ->where('completed_at', null)
                ->count();

            $summary[] = [
                'status' => $status,
                'open_tasks' => $openTasks,
                'total_tasks' => $status->getTaskCount(),
                'is_open_state' => $status->isOpenState(),
                'percentage' => 0 // Se calculará después
            ];
        }

        $totalTasks = collect($summary)->sum('total_tasks');
        
        if ($totalTasks > 0) {
            foreach ($summary as &$item) {
                $item['percentage'] = round(($item['total_tasks'] / $totalTasks) * 100, 2);
            }
        }

        return $summary;
    }

    /**
     * Obtener métricas de productividad
     */
    public static function getProductivityMetrics()
    {
        $statuses = self::ordered()->get();
        $metrics = [];

        foreach ($statuses as $status) {
            $tasks = $status->tasks();
            
            $metrics[] = [
                'status' => $status,
                'total_tasks' => $tasks->count(),
                'avg_completion_time' => $tasks->whereNotNull('completed_at')
                    ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, created_at, completed_at)) as avg_hours')
                    ->value('avg_hours') ?? 0,
                'completion_rate' => $status->is_closed ? 
                    round(($tasks->count() / max(self::getOpenStates()->sum('tasks_count'), 1)) * 100, 2) : 0
            ];
        }

        return $metrics;
    }
}
