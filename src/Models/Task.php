<?php

namespace App\Models;

class Task extends Model
{
    protected string $table = 'tasks';

    protected array $fillable = [
        'project_id',
        'title',
        'description',
        'status_id',
        'priority_id',
        'iteration_id',
        'created_by_user_id',
        'assigned_to_user_id',
        'estimated_hours',
        'actual_hours',
        'due_date',
        'completed_at'
    ];

    protected array $casts = [
        'estimated_hours' => 'decimal:2',
        'actual_hours' => 'decimal:2',
        'due_date' => 'date',
        'completed_at' => 'datetime'
    ];

    // ============================================================================
    // RELACIONES
    // ============================================================================

    /**
     * Proyecto de la tarea
     */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Estado de la tarea
     */
    public function status()
    {
        return $this->belongsTo(TaskStatus::class, 'status_id');
    }

    /**
     * Prioridad de la tarea
     */
    public function priority()
    {
        return $this->belongsTo(PriorityLevel::class, 'priority_id');
    }

    /**
     * Iteración/sprint de la tarea
     */
    public function iteration()
    {
        return $this->belongsTo(Iteration::class);
    }

    /**
     * Usuario que creó la tarea
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    /**
     * Usuario asignado a la tarea
     */
    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }

    /**
     * Comentarios de la tarea
     */
    public function comments()
    {
        return $this->morphMany(Comment::class, 'target');
    }

    /**
     * Adjuntos de la tarea
     */
    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'target');
    }

    /**
     * Etiquetas de la tarea
     */
    public function tags()
    {
        return $this->morphToMany(Tag::class, 'target', 'issue_taggings');
    }

    // ============================================================================
    // SCOPES
    // ============================================================================

    /**
     * Scope para tareas por estado
     */
    public function scopeByStatus($query, $statusName)
    {
        return $query->whereHas('status', function($q) use ($statusName) {
            $q->where('display_name', $statusName);
        });
    }

    /**
     * Scope para tareas por prioridad
     */
    public function scopeByPriority($query, $priorityName)
    {
        return $query->whereHas('priority', function($q) use ($priorityName) {
            $q->where('name', $priorityName);
        });
    }

    /**
     * Scope para tareas asignadas a un usuario
     */
    public function scopeAssignedTo($query, $userId)
    {
        return $query->where('assigned_to_user_id', $userId);
    }

    /**
     * Scope para tareas creadas por un usuario
     */
    public function scopeCreatedBy($query, $userId)
    {
        return $query->where('created_by_user_id', $userId);
    }

    /**
     * Scope para tareas de un proyecto
     */
    public function scopeForProject($query, $projectId)
    {
        return $query->where('project_id', $projectId);
    }

    /**
     * Scope para tareas abiertas
     */
    public function scopeOpen($query)
    {
        return $query->whereHas('status', function($q) {
            $q->where('is_closed', false);
        });
    }

    /**
     * Scope para tareas cerradas
     */
    public function scopeClosed($query)
    {
        return $query->whereHas('status', function($q) {
            $q->where('is_closed', true);
        });
    }

    /**
     * Scope para tareas vencidas
     */
    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now()->toDateString())
                    ->whereHas('status', function($q) {
                        $q->where('is_closed', false);
                    });
    }

    /**
     * Scope para tareas próximas a vencer
     */
    public function scopeDueSoon($query, $days = 3)
    {
        return $query->whereBetween('due_date', [now()->toDateString(), now()->addDays($days)->toDateString()])
                    ->whereHas('status', function($q) {
                        $q->where('is_closed', false);
                    });
    }

    // ============================================================================
    // MÉTODOS DE UTILIDAD
    // ============================================================================

    /**
     * Verificar si la tarea está abierta
     */
    public function isOpen()
    {
        return !$this->status->is_closed;
    }

    /**
     * Verificar si la tarea está cerrada
     */
    public function isClosed()
    {
        return $this->status->is_closed;
    }

    /**
     * Verificar si la tarea está vencida
     */
    public function isOverdue()
    {
        return $this->due_date && $this->due_date < now()->toDateString() && $this->isOpen();
    }

    /**
     * Verificar si la tarea vence pronto
     */
    public function isDueSoon($days = 3)
    {
        if (!$this->due_date || $this->isClosed()) {
            return false;
        }

        return $this->due_date >= now()->toDateString() && 
               $this->due_date <= now()->addDays($days)->toDateString();
    }

    /**
     * Cambiar estado de la tarea
     */
    public function changeStatus($statusId, $userId, $comment = null)
    {
        $oldStatus = $this->status_id;
        $this->update(['status_id' => $statusId]);
        
        // Si se marca como completada, establecer fecha de completado
        $newStatus = TaskStatus::find($statusId);
        if ($newStatus && $newStatus->is_closed && !$this->completed_at) {
            $this->update(['completed_at' => now()]);
        }
        
        // Crear comentario si se proporciona
        if ($comment) {
            $this->comments()->create([
                'target_type' => 'task',
                'target_id' => $this->id,
                'user_id' => $userId,
                'body_html' => $comment
            ]);
        }
        
        return true;
    }

    /**
     * Asignar a un usuario
     */
    public function assignTo($userId, $assignedBy, $comment = null)
    {
        $this->update(['assigned_to_user_id' => $userId]);
        
        if ($comment) {
            $this->comments()->create([
                'target_type' => 'task',
                'target_id' => $this->id,
                'user_id' => $assignedBy,
                'body_html' => $comment
            ]);
        }
        
        return true;
    }

    /**
     * Actualizar horas trabajadas
     */
    public function updateActualHours($hours, $userId, $comment = null)
    {
        $this->update(['actual_hours' => $hours]);
        
        if ($comment) {
            $this->comments()->create([
                'target_type' => 'task',
                'target_id' => $this->id,
                'user_id' => $userId,
                'body_html' => $comment
            ]);
        }
        
        return true;
    }

    /**
     * Obtener progreso de la tarea
     */
    public function getProgress()
    {
        if (!$this->estimated_hours || $this->estimated_hours == 0) {
            return 0;
        }

        return min(100, round(($this->actual_hours / $this->estimated_hours) * 100, 2));
    }

    /**
     * Obtener tiempo transcurrido desde la creación
     */
    public function getTimeElapsed()
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Obtener tiempo de completado
     */
    public function getCompletionTime()
    {
        if (!$this->completed_at) {
            return null;
        }

        return $this->created_at->diffInHours($this->completed_at);
    }

    /**
     * Obtener días hasta vencimiento
     */
    public function getDaysUntilDue()
    {
        if (!$this->due_date) {
            return null;
        }

        $now = now()->startOfDay();
        $dueDate = $this->due_date->startOfDay();
        
        return $now->diffInDays($dueDate, false);
    }

    /**
     * Obtener estadísticas de la tarea
     */
    public function getStats()
    {
        return [
            'is_open' => $this->isOpen(),
            'is_closed' => $this->isClosed(),
            'is_overdue' => $this->isOverdue(),
            'is_due_soon' => $this->isDueSoon(),
            'progress_percentage' => $this->getProgress(),
            'time_elapsed' => $this->getTimeElapsed(),
            'completion_time_hours' => $this->getCompletionTime(),
            'days_until_due' => $this->getDaysUntilDue(),
            'total_comments' => $this->comments()->count(),
            'total_attachments' => $this->attachments()->count()
        ];
    }

    /**
     * Obtener color del estado de vencimiento
     */
    public function getDueDateColor()
    {
        if ($this->isOverdue()) {
            return '#EF4444'; // Rojo
        } elseif ($this->isDueSoon()) {
            return '#F59E0B'; // Amarillo
        } else {
            return '#10B981'; // Verde
        }
    }

    /**
     * Obtener resumen de la tarea
     */
    public function getSummary()
    {
        $stats = $this->getStats();
        
        return [
            'title' => $this->title,
            'status' => $this->status->display_name,
            'priority' => $this->priority->name,
            'assignee' => $this->assignee ? $this->assignee->nombre : 'Sin asignar',
            'progress' => $stats['progress_percentage'],
            'due_date' => $this->due_date ? $this->due_date->format('Y-m-d') : null,
            'is_overdue' => $stats['is_overdue'],
            'is_due_soon' => $stats['is_due_soon']
        ];
    }
}
