<?php

namespace App\Models;

class Incident extends Model
{
    protected string $table = 'incidents';

    protected array $fillable = [
        'summary',
        'priority_id',
        'reproducibility_id',
        'status_id',
        'reporter_email',
        'iteration_id',
        'project_id',
        'assigned_to_user_id',
        'description_html',
        'initial_comment',
        'created_by_user_id',
        'test_case_id'
    ];

    protected array $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // ============================================================================
    // RELACIONES
    // ============================================================================

    /**
     * Prioridad del incidente
     */
    public function priority()
    {
        return $this->belongsTo(PriorityLevel::class, 'priority_id');
    }

    /**
     * Tipo de reproducibilidad
     */
    public function reproducibility()
    {
        return $this->belongsTo(ReproducibilityType::class, 'reproducibility_id');
    }

    /**
     * Estado del incidente
     */
    public function status()
    {
        return $this->belongsTo(IncidentStatus::class, 'status_id');
    }

    /**
     * Proyecto del incidente
     */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Iteración/sprint del incidente
     */
    public function iteration()
    {
        return $this->belongsTo(Iteration::class);
    }

    /**
     * Usuario asignado
     */
    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }

    /**
     * Usuario que creó el incidente
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    /**
     * Caso de prueba relacionado
     */
    public function testCase()
    {
        return $this->belongsTo(TestCase::class);
    }

    /**
     * Adjuntos del incidente
     */
    public function attachments()
    {
        return $this->hasMany(IncidentAttachment::class);
    }

    /**
     * Historial del incidente
     */
    public function history()
    {
        return $this->hasMany(IncidentHistory::class)->orderBy('changed_at', 'desc');
    }

    /**
     * Comentarios del incidente
     */
    public function comments()
    {
        return $this->morphMany(Comment::class, 'target');
    }

    /**
     * Etiquetas del incidente
     */
    public function tags()
    {
        return $this->morphToMany(Tag::class, 'target', 'issue_taggings');
    }

    // ============================================================================
    // SCOPES
    // ============================================================================

    /**
     * Scope para incidentes por estado
     */
    public function scopeByStatus($query, $statusName)
    {
        return $query->whereHas('status', function($q) use ($statusName) {
            $q->where('name', $statusName);
        });
    }

    /**
     * Scope para incidentes por prioridad
     */
    public function scopeByPriority($query, $priorityName)
    {
        return $query->whereHas('priority', function($q) use ($priorityName) {
            $q->where('name', $priorityName);
        });
    }

    /**
     * Scope para incidentes asignados a un usuario
     */
    public function scopeAssignedTo($query, $userId)
    {
        return $query->where('assigned_to_user_id', $userId);
    }

    /**
     * Scope para incidentes creados por un usuario
     */
    public function scopeCreatedBy($query, $userId)
    {
        return $query->where('created_by_user_id', $userId);
    }

    /**
     * Scope para incidentes de un proyecto
     */
    public function scopeForProject($query, $projectId)
    {
        return $query->where('project_id', $projectId);
    }

    /**
     * Scope para incidentes abiertos
     */
    public function scopeOpen($query)
    {
        return $query->whereHas('status', function($q) {
            $q->whereIn('name', ['New', 'Assigned', 'In Progress', 'Reopened']);
        });
    }

    /**
     * Scope para incidentes cerrados
     */
    public function scopeClosed($query)
    {
        return $query->whereHas('status', function($q) {
            $q->whereIn('name', ['Resolved', 'Closed']);
        });
    }

    // ============================================================================
    // MÉTODOS DE UTILIDAD
    // ============================================================================

    /**
     * Verificar si el incidente está abierto
     */
    public function isOpen()
    {
        return in_array($this->status->name, ['New', 'Assigned', 'In Progress', 'Reopened']);
    }

    /**
     * Verificar si el incidente está cerrado
     */
    public function isClosed()
    {
        return in_array($this->status->name, ['Resolved', 'Closed']);
    }

    /**
     * Verificar si el incidente es crítico
     */
    public function isCritical()
    {
        return in_array($this->priority->name, ['Critical', 'Blocker']);
    }

    /**
     * Cambiar estado del incidente
     */
    public function changeStatus($statusId, $userId, $comment = null)
    {
        $oldStatus = $this->status_id;
        
        $this->update(['status_id' => $statusId]);
        
        // Crear entrada en el historial
        $this->history()->create([
            'incident_id' => $this->id,
            'changed_at' => now(),
            'user_id' => $userId,
            'comment' => $comment ?: "Estado cambiado de {$this->status->name}",
            'status_id' => $statusId
        ]);
        
        return true;
    }

    /**
     * Asignar a un usuario
     */
    public function assignTo($userId, $assignedBy, $comment = null)
    {
        $this->update(['assigned_to_user_id' => $userId]);
        
        $assignee = User::find($userId);
        
        // Crear entrada en el historial
        $this->history()->create([
            'incident_id' => $this->id,
            'changed_at' => now(),
            'user_id' => $assignedBy,
            'comment' => $comment ?: "Asignado a {$assignee->nombre}",
            'status_id' => $this->status_id
        ]);
        
        return true;
    }

    /**
     * Obtener tiempo transcurrido desde la creación
     */
    public function getTimeElapsed()
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Obtener tiempo de resolución
     */
    public function getResolutionTime()
    {
        if (!$this->isClosed()) {
            return null;
        }

        $closedEntry = $this->history()
            ->whereHas('status', function($q) {
                $q->whereIn('name', ['Resolved', 'Closed']);
            })
            ->orderBy('changed_at', 'asc')
            ->first();

        if (!$closedEntry) {
            return null;
        }

        return $this->created_at->diffInHours($closedEntry->changed_at);
    }

    /**
     * Generar número de incidente
     */
    public static function generateIncidentNumber()
    {
        $count = self::count() + 1;
        return 'INC-' . str_pad($count, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Obtener estadísticas del incidente
     */
    public function getStats()
    {
        return [
            'total_comments' => $this->comments()->count(),
            'total_attachments' => $this->attachments()->count(),
            'total_history_entries' => $this->history()->count(),
            'is_open' => $this->isOpen(),
            'is_critical' => $this->isCritical(),
            'time_elapsed' => $this->getTimeElapsed(),
            'resolution_time_hours' => $this->getResolutionTime()
        ];
    }
}
