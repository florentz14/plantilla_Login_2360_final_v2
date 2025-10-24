<?php

namespace App\Models;

class Iteration extends Model
{
    protected string $table = 'iterations';

    protected array $fillable = [
        'project_id',
        'name',
        'start_date',
        'end_date'
    ];

    protected array $casts = [
        'start_date' => 'date',
        'end_date' => 'date'
    ];

    protected array $dates = [
        'created_at',
        'updated_at',
        'start_date',
        'end_date'
    ];

    // ============================================================================
    // RELACIONES
    // ============================================================================

    /**
     * Proyecto de la iteración
     */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Issues/incidentes de la iteración
     */
    public function incidents()
    {
        return $this->hasMany(Incident::class);
    }

    /**
     * Tareas de la iteración
     */
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    // ============================================================================
    // SCOPES
    // ============================================================================

    /**
     * Scope para iteraciones activas
     */
    public function scopeActive($query)
    {
        $today = now()->toDateString();
        return $query->where('start_date', '<=', $today)
                    ->where('end_date', '>=', $today);
    }

    /**
     * Scope para iteraciones futuras
     */
    public function scopeFuture($query)
    {
        $today = now()->toDateString();
        return $query->where('start_date', '>', $today);
    }

    /**
     * Scope para iteraciones pasadas
     */
    public function scopePast($query)
    {
        $today = now()->toDateString();
        return $query->where('end_date', '<', $today);
    }

    /**
     * Scope para iteraciones de un proyecto
     */
    public function scopeForProject($query, $projectId)
    {
        return $query->where('project_id', $projectId);
    }

    /**
     * Scope para ordenar por fecha de inicio
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('start_date', 'desc');
    }

    // ============================================================================
    // MÉTODOS DE UTILIDAD
    // ============================================================================

    /**
     * Verificar si la iteración está activa
     */
    public function isActive()
    {
        $today = now()->toDateString();
        return $this->start_date <= $today && $this->end_date >= $today;
    }

    /**
     * Verificar si la iteración es futura
     */
    public function isFuture()
    {
        return $this->start_date > now()->toDateString();
    }

    /**
     * Verificar si la iteración es pasada
     */
    public function isPast()
    {
        return $this->end_date < now()->toDateString();
    }

    /**
     * Verificar si la iteración está próxima a comenzar
     */
    public function isStartingSoon($days = 3)
    {
        if ($this->isPast() || $this->isActive()) {
            return false;
        }

        $daysUntilStart = now()->diffInDays($this->start_date, false);
        return $daysUntilStart <= $days && $daysUntilStart >= 0;
    }

    /**
     * Verificar si la iteración está próxima a terminar
     */
    public function isEndingSoon($days = 3)
    {
        if ($this->isPast() || $this->isFuture()) {
            return false;
        }

        $daysUntilEnd = now()->diffInDays($this->end_date, false);
        return $daysUntilEnd <= $days && $daysUntilEnd >= 0;
    }

    /**
     * Obtener duración de la iteración en días
     */
    public function getDuration()
    {
        if (!$this->start_date || !$this->end_date) {
            return null;
        }

        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    /**
     * Obtener días transcurridos
     */
    public function getDaysElapsed()
    {
        if (!$this->start_date) {
            return 0;
        }

        $endDate = $this->isActive() ? now() : $this->end_date;
        return $this->start_date->diffInDays($endDate) + 1;
    }

    /**
     * Obtener días restantes
     */
    public function getDaysRemaining()
    {
        if (!$this->end_date || $this->isPast()) {
            return 0;
        }

        if ($this->isFuture()) {
            return $this->getDuration();
        }

        return now()->diffInDays($this->end_date) + 1;
    }

    /**
     * Obtener progreso de la iteración
     */
    public function getProgress()
    {
        if (!$this->start_date || !$this->end_date) {
            return 0;
        }

        $totalDays = $this->getDuration();
        $elapsedDays = $this->getDaysElapsed();

        return min(100, round(($elapsedDays / $totalDays) * 100, 2));
    }

    /**
     * Obtener velocidad de la iteración (tareas completadas por día)
     */
    public function getVelocity()
    {
        $completedTasks = $this->tasks()
            ->whereHas('status', function($q) {
                $q->where('is_closed', true);
            })
            ->count();

        $elapsedDays = $this->getDaysElapsed();
        
        return $elapsedDays > 0 ? round($completedTasks / $elapsedDays, 2) : 0;
    }

    /**
     * Obtener estadísticas de la iteración
     */
    public function getStats()
    {
        $totalTasks = $this->tasks()->count();
        $completedTasks = $this->tasks()
            ->whereHas('status', function($q) {
                $q->where('is_closed', true);
            })
            ->count();
        
        $totalIncidents = $this->incidents()->count();
        $openIncidents = $this->incidents()
            ->whereHas('status', function($q) {
                $q->whereIn('name', ['New', 'Assigned', 'In Progress']);
            })
            ->count();

        return [
            'is_active' => $this->isActive(),
            'is_future' => $this->isFuture(),
            'is_past' => $this->isPast(),
            'is_starting_soon' => $this->isStartingSoon(),
            'is_ending_soon' => $this->isEndingSoon(),
            'duration_days' => $this->getDuration(),
            'days_elapsed' => $this->getDaysElapsed(),
            'days_remaining' => $this->getDaysRemaining(),
            'progress_percentage' => $this->getProgress(),
            'velocity' => $this->getVelocity(),
            'total_tasks' => $totalTasks,
            'completed_tasks' => $completedTasks,
            'task_completion_rate' => $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 2) : 0,
            'total_incidents' => $totalIncidents,
            'open_incidents' => $openIncidents,
            'incident_resolution_rate' => $totalIncidents > 0 ? round((($totalIncidents - $openIncidents) / $totalIncidents) * 100, 2) : 0
        ];
    }

    /**
     * Obtener color del estado de la iteración
     */
    public function getStatusColor()
    {
        if ($this->isPast()) {
            return '#6B7280'; // Gris
        } elseif ($this->isActive()) {
            if ($this->isEndingSoon()) {
                return '#EF4444'; // Rojo - terminando pronto
            } elseif ($this->getProgress() > 75) {
                return '#F59E0B'; // Amarillo - avanzada
            } else {
                return '#10B981'; // Verde - en progreso normal
            }
        } else {
            if ($this->isStartingSoon()) {
                return '#3B82F6'; // Azul - comenzando pronto
            } else {
                return '#8B5CF6'; // Púrpura - futura
            }
        }
    }

    /**
     * Obtener ícono del estado de la iteración
     */
    public function getStatusIcon()
    {
        if ($this->isPast()) {
            return 'bi-check-circle-fill';
        } elseif ($this->isActive()) {
            if ($this->isEndingSoon()) {
                return 'bi-exclamation-triangle-fill';
            } else {
                return 'bi-play-circle-fill';
            }
        } else {
            if ($this->isStartingSoon()) {
                return 'bi-clock-fill';
            } else {
                return 'bi-calendar-event';
            }
        }
    }

    /**
     * Obtener resumen de la iteración
     */
    public function getSummary()
    {
        $stats = $this->getStats();
        
        return [
            'name' => $this->name,
            'project' => $this->project->name,
            'start_date' => $this->start_date ? $this->start_date->format('Y-m-d') : null,
            'end_date' => $this->end_date ? $this->end_date->format('Y-m-d') : null,
            'status' => $this->isActive() ? 'Active' : ($this->isFuture() ? 'Future' : 'Past'),
            'progress' => $stats['progress_percentage'],
            'total_tasks' => $stats['total_tasks'],
            'completed_tasks' => $stats['completed_tasks'],
            'completion_rate' => $stats['task_completion_rate'],
            'velocity' => $stats['velocity'],
            'total_incidents' => $stats['total_incidents'],
            'open_incidents' => $stats['open_incidents']
        ];
    }

    /**
     * Obtener burndown chart data
     */
    public function getBurndownData()
    {
        if (!$this->start_date || !$this->end_date) {
            return [];
        }

        $data = [];
        $totalTasks = $this->tasks()->count();
        $currentDate = $this->start_date->copy();

        while ($currentDate <= $this->end_date && $currentDate <= now()) {
            $completedTasks = $this->tasks()
                ->whereHas('status', function($q) {
                    $q->where('is_closed', true);
                })
                ->where('completed_at', '<=', $currentDate->endOfDay())
                ->count();

            $remainingTasks = $totalTasks - $completedTasks;

            $data[] = [
                'date' => $currentDate->format('Y-m-d'),
                'remaining_tasks' => $remainingTasks,
                'completed_tasks' => $completedTasks,
                'total_tasks' => $totalTasks
            ];

            $currentDate->addDay();
        }

        return $data;
    }

    /**
     * Obtener iteración actual del proyecto
     */
    public static function getCurrentForProject($projectId)
    {
        return self::forProject($projectId)->active()->first();
    }

    /**
     * Obtener próximas iteraciones
     */
    public static function getUpcoming($projectId = null, $limit = 5)
    {
        $query = self::future()->ordered();
        
        if ($projectId) {
            $query->forProject($projectId);
        }

        return $query->limit($limit)->get();
    }

    /**
     * Obtener iteraciones pasadas
     */
    public static function getPast($projectId = null, $limit = 10)
    {
        $query = self::past()->ordered();
        
        if ($projectId) {
            $query->forProject($projectId);
        }

        return $query->limit($limit)->get();
    }
}
