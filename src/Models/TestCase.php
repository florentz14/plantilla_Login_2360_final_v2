<?php

namespace App\Models;

class TestCase extends Model
{
    protected string $table = 'test_cases';

    protected array $fillable = [
        'project_id',
        'title',
        'description',
        'status_id',
        'created_by_user_id'
    ];

    protected array $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // ============================================================================
    // RELACIONES
    // ============================================================================

    /**
     * Proyecto del caso de prueba
     */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Estado del caso de prueba
     */
    public function status()
    {
        return $this->belongsTo(CaseStatus::class, 'status_id');
    }

    /**
     * Usuario que creó el caso de prueba
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    /**
     * Pasos del caso de prueba
     */
    public function steps()
    {
        return $this->hasMany(CaseStep::class);
    }

    /**
     * Historial del caso de prueba
     */
    public function history()
    {
        return $this->hasMany(CaseHistory::class)->orderBy('changed_at', 'desc');
    }

    /**
     * Incidentes relacionados con este caso de prueba
     */
    public function incidents()
    {
        return $this->hasMany(Incident::class);
    }

    /**
     * Comentarios del caso de prueba
     */
    public function comments()
    {
        return $this->morphMany(Comment::class, 'target');
    }

    /**
     * Adjuntos del caso de prueba
     */
    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'target');
    }

    /**
     * Etiquetas del caso de prueba
     */
    public function tags()
    {
        return $this->morphToMany(Tag::class, 'target', 'issue_taggings');
    }

    // ============================================================================
    // SCOPES
    // ============================================================================

    /**
     * Scope para casos de prueba por estado
     */
    public function scopeByStatus($query, $statusName)
    {
        return $query->whereHas('status', function($q) use ($statusName) {
            $q->where('name', $statusName);
        });
    }

    /**
     * Scope para casos de prueba de un proyecto
     */
    public function scopeForProject($query, $projectId)
    {
        return $query->where('project_id', $projectId);
    }

    /**
     * Scope para casos de prueba creados por un usuario
     */
    public function scopeCreatedBy($query, $userId)
    {
        return $query->where('created_by_user_id', $userId);
    }

    /**
     * Scope para casos de prueba pasados
     */
    public function scopePassed($query)
    {
        return $query->whereHas('status', function($q) {
            $q->where('name', 'Passed');
        });
    }

    /**
     * Scope para casos de prueba fallidos
     */
    public function scopeFailed($query)
    {
        return $query->whereHas('status', function($q) {
            $q->where('name', 'Failed');
        });
    }

    /**
     * Scope para casos de prueba no ejecutados
     */
    public function scopeNotExecuted($query)
    {
        return $query->whereHas('status', function($q) {
            $q->where('name', 'Not Executed');
        });
    }

    /**
     * Scope para casos de prueba bloqueados
     */
    public function scopeBlocked($query)
    {
        return $query->whereHas('status', function($q) {
            $q->where('name', 'Blocked');
        });
    }

    // ============================================================================
    // MÉTODOS DE UTILIDAD
    // ============================================================================

    /**
     * Verificar si el caso de prueba pasó
     */
    public function isPassed()
    {
        return $this->status->name === 'Passed';
    }

    /**
     * Verificar si el caso de prueba falló
     */
    public function isFailed()
    {
        return $this->status->name === 'Failed';
    }

    /**
     * Verificar si el caso de prueba no fue ejecutado
     */
    public function isNotExecuted()
    {
        return $this->status->name === 'Not Executed';
    }

    /**
     * Verificar si el caso de prueba está bloqueado
     */
    public function isBlocked()
    {
        return $this->status->name === 'Blocked';
    }

    /**
     * Cambiar estado del caso de prueba
     */
    public function changeStatus($statusId, $userId, $comment = null)
    {
        $oldStatus = $this->status_id;
        $this->update(['status_id' => $statusId]);
        
        // Crear entrada en el historial
        $this->history()->create([
            'test_case_id' => $this->id,
            'changed_at' => now(),
            'user_id' => $userId,
            'comment' => $comment ?: "Estado cambiado a {$this->status->name}",
            'status_id' => $statusId
        ]);
        
        return true;
    }

    /**
     * Agregar paso al caso de prueba
     */
    public function addStep($stepNumber, $action, $expectedResult)
    {
        return $this->steps()->create([
            'step_number' => $stepNumber,
            'action' => $action,
            'expected_result' => $expectedResult
        ]);
    }

    /**
     * Obtener pasos ordenados
     */
    public function getOrderedSteps()
    {
        return $this->steps()->orderBy('step_number')->get();
    }

    /**
     * Obtener tiempo transcurrido desde la creación
     */
    public function getTimeElapsed()
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Obtener tiempo desde la última ejecución
     */
    public function getLastExecutionTime()
    {
        $lastExecution = $this->history()
            ->where('status_id', '!=', $this->status_id)
            ->orderBy('changed_at', 'desc')
            ->first();

        if (!$lastExecution) {
            return null;
        }

        return $lastExecution->changed_at->diffForHumans();
    }

    /**
     * Obtener número total de pasos
     */
    public function getTotalSteps()
    {
        return $this->steps()->count();
    }

    /**
     * Obtener estadísticas del caso de prueba
     */
    public function getStats()
    {
        return [
            'is_passed' => $this->isPassed(),
            'is_failed' => $this->isFailed(),
            'is_not_executed' => $this->isNotExecuted(),
            'is_blocked' => $this->isBlocked(),
            'total_steps' => $this->getTotalSteps(),
            'total_history_entries' => $this->history()->count(),
            'total_incidents' => $this->incidents()->count(),
            'time_elapsed' => $this->getTimeElapsed(),
            'last_execution_time' => $this->getLastExecutionTime(),
            'total_comments' => $this->comments()->count(),
            'total_attachments' => $this->attachments()->count()
        ];
    }

    /**
     * Obtener resumen del caso de prueba
     */
    public function getSummary()
    {
        $stats = $this->getStats();
        
        return [
            'title' => $this->title,
            'status' => $this->status->name,
            'total_steps' => $stats['total_steps'],
            'total_incidents' => $stats['total_incidents'],
            'is_passed' => $stats['is_passed'],
            'is_failed' => $stats['is_failed'],
            'is_blocked' => $stats['is_blocked'],
            'last_execution' => $stats['last_execution_time']
        ];
    }

    /**
     * Obtener color del estado
     */
    public function getStatusColor()
    {
        $colors = [
            'Passed' => '#10B981',           // Verde
            'Failed' => '#EF4444',           // Rojo
            'Not Executed' => '#6B7280',     // Gris
            'Blocked' => '#F59E0B',          // Amarillo
            'Skipped' => '#8B5CF6'           // Púrpura
        ];

        return $colors[$this->status->name] ?? '#6B7280';
    }

    /**
     * Obtener ícono del estado
     */
    public function getStatusIcon()
    {
        $icons = [
            'Passed' => 'bi-check-circle-fill',
            'Failed' => 'bi-x-circle-fill',
            'Not Executed' => 'bi-circle',
            'Blocked' => 'bi-exclamation-triangle',
            'Skipped' => 'bi-skip-forward'
        ];

        return $icons[$this->status->name] ?? 'bi-circle';
    }

    /**
     * Ejecutar el caso de prueba
     */
    public function execute($userId, $result, $comment = null)
    {
        $status = CaseStatus::where('name', $result)->first();
        
        if (!$status) {
            return false;
        }

        return $this->changeStatus($status->id, $userId, $comment);
    }

    /**
     * Obtener historial de ejecuciones
     */
    public function getExecutionHistory()
    {
        return $this->history()
            ->whereIn('status_id', function($query) {
                $query->select('id')
                      ->from('case_statuses')
                      ->whereIn('name', ['Passed', 'Failed']);
            })
            ->orderBy('changed_at', 'desc')
            ->get();
    }

    /**
     * Obtener tasa de éxito del caso de prueba
     */
    public function getSuccessRate()
    {
        $executions = $this->getExecutionHistory();
        
        if ($executions->isEmpty()) {
            return 0;
        }

        $passed = $executions->where('status.name', 'Passed')->count();
        $total = $executions->count();
        
        return round(($passed / $total) * 100, 2);
    }
}
