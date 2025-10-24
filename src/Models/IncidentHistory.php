<?php

namespace App\Models;

class IncidentHistory extends Model
{
    protected string $table = 'incident_history';

    protected array $fillable = [
        'incident_id',
        'changed_at',
        'user_id',
        'comment',
        'status_id'
    ];

    protected array $casts = [
        'changed_at' => 'datetime'
    ];

    protected array $dates = [
        'changed_at'
    ];

    // ============================================================================
    // RELACIONES
    // ============================================================================

    /**
     * Incidente del historial
     */
    public function incident()
    {
        return $this->belongsTo(Incident::class);
    }

    /**
     * Usuario que hizo el cambio
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Estado del incidente en este momento
     */
    public function status()
    {
        return $this->belongsTo(IncidentStatus::class, 'status_id');
    }

    // ============================================================================
    // SCOPES
    // ============================================================================

    /**
     * Scope para historial de un incidente
     */
    public function scopeForIncident($query, $incidentId)
    {
        return $query->where('incident_id', $incidentId);
    }

    /**
     * Scope para historial de un usuario
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope para historial por estado
     */
    public function scopeByStatus($query, $statusId)
    {
        return $query->where('status_id', $statusId);
    }

    /**
     * Scope para historial reciente
     */
    public function scopeRecent($query, $days = 7)
    {
        return $query->where('changed_at', '>=', now()->subDays($days));
    }

    /**
     * Scope para ordenar por fecha de cambio
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('changed_at', 'desc');
    }

    /**
     * Scope para ordenar cronológicamente
     */
    public function scopeChronological($query)
    {
        return $query->orderBy('changed_at', 'asc');
    }

    // ============================================================================
    // MÉTODOS DE UTILIDAD
    // ============================================================================

    /**
     * Obtener tiempo transcurrido desde el cambio
     */
    public function getTimeElapsed()
    {
        return $this->changed_at->diffForHumans();
    }

    /**
     * Obtener tiempo transcurrido en formato detallado
     */
    public function getDetailedTimeElapsed()
    {
        $now = now();
        $diff = $this->changed_at->diff($now);

        if ($diff->days > 0) {
            return $diff->days . ' día(s) atrás';
        } elseif ($diff->h > 0) {
            return $diff->h . ' hora(s) atrás';
        } elseif ($diff->i > 0) {
            return $diff->i . ' minuto(s) atrás';
        } else {
            return 'Hace unos segundos';
        }
    }

    /**
     * Verificar si es un cambio de estado
     */
    public function isStatusChange()
    {
        // Si hay un estado asociado, es un cambio de estado
        return !is_null($this->status_id);
    }

    /**
     * Verificar si es un comentario
     */
    public function isComment()
    {
        return !empty($this->comment) && !$this->isStatusChange();
    }

    /**
     * Verificar si es una asignación
     */
    public function isAssignment()
    {
        return strpos(strtolower($this->comment), 'asignado') !== false ||
               strpos(strtolower($this->comment), 'assigned') !== false;
    }

    /**
     * Verificar si es una resolución
     */
    public function isResolution()
    {
        if (!$this->status) {
            return false;
        }

        return in_array($this->status->name, ['Resolved', 'Closed']);
    }

    /**
     * Verificar si es una reapertura
     */
    public function isReopening()
    {
        if (!$this->status) {
            return false;
        }

        return $this->status->name === 'Reopened';
    }

    /**
     * Obtener tipo de cambio
     */
    public function getChangeType()
    {
        if ($this->isStatusChange()) {
            if ($this->isResolution()) {
                return 'resolution';
            } elseif ($this->isReopening()) {
                return 'reopening';
            } else {
                return 'status_change';
            }
        } elseif ($this->isAssignment()) {
            return 'assignment';
        } elseif ($this->isComment()) {
            return 'comment';
        } else {
            return 'other';
        }
    }

    /**
     * Obtener ícono del tipo de cambio
     */
    public function getChangeIcon()
    {
        $type = $this->getChangeType();
        
        $icons = [
            'status_change' => 'bi-arrow-repeat',
            'resolution' => 'bi-check-circle',
            'reopening' => 'bi-arrow-clockwise',
            'assignment' => 'bi-person-check',
            'comment' => 'bi-chat-text',
            'other' => 'bi-info-circle'
        ];

        return $icons[$type] ?? 'bi-circle';
    }

    /**
     * Obtener color del tipo de cambio
     */
    public function getChangeColor()
    {
        $type = $this->getChangeType();
        
        $colors = [
            'status_change' => '#3B82F6',    // Azul
            'resolution' => '#10B981',       // Verde
            'reopening' => '#EF4444',        // Rojo
            'assignment' => '#F59E0B',       // Amarillo
            'comment' => '#8B5CF6',          // Púrpura
            'other' => '#6B7280'             // Gris
        ];

        return $colors[$type] ?? '#6B7280';
    }

    /**
     * Obtener descripción del cambio
     */
    public function getChangeDescription()
    {
        $type = $this->getChangeType();
        
        $descriptions = [
            'status_change' => 'Estado cambiado',
            'resolution' => 'Incidente resuelto',
            'reopening' => 'Incidente reabierto',
            'assignment' => 'Asignación modificada',
            'comment' => 'Comentario agregado',
            'other' => 'Cambio realizado'
        ];

        return $descriptions[$type] ?? 'Cambio desconocido';
    }

    /**
     * Obtener resumen del cambio
     */
    public function getSummary()
    {
        $summary = [
            'change_type' => $this->getChangeType(),
            'change_description' => $this->getChangeDescription(),
            'change_icon' => $this->getChangeIcon(),
            'change_color' => $this->getChangeColor(),
            'user_name' => $this->user ? $this->user->nombre : 'Usuario desconocido',
            'status_name' => $this->status ? $this->status->name : null,
            'comment' => $this->comment,
            'time_elapsed' => $this->getTimeElapsed(),
            'detailed_time' => $this->getDetailedTimeElapsed(),
            'changed_at' => $this->changed_at->format('Y-m-d H:i:s')
        ];

        return $summary;
    }

    /**
     * Obtener estadísticas del historial
     */
    public function getStats()
    {
        return [
            'is_status_change' => $this->isStatusChange(),
            'is_comment' => $this->isComment(),
            'is_assignment' => $this->isAssignment(),
            'is_resolution' => $this->isResolution(),
            'is_reopening' => $this->isReopening(),
            'change_type' => $this->getChangeType(),
            'time_elapsed' => $this->getTimeElapsed(),
            'detailed_time' => $this->getDetailedTimeElapsed()
        ];
    }

    /**
     * Obtener historial de un incidente
     */
    public static function getByIncident($incidentId)
    {
        return self::forIncident($incidentId)->chronological()->get();
    }

    /**
     * Obtener historial reciente de un usuario
     */
    public static function getRecentByUser($userId, $limit = 10)
    {
        return self::byUser($userId)
                  ->recent(30)
                  ->ordered()
                  ->limit($limit)
                  ->get();
    }

    /**
     * Obtener estadísticas de historial
     */
    public static function getHistoryStats()
    {
        return [
            'total_entries' => self::count(),
            'entries_today' => self::whereDate('changed_at', today())->count(),
            'entries_this_week' => self::recent(7)->count(),
            'entries_this_month' => self::whereMonth('changed_at', now()->month)->count(),
            'by_change_type' => self::selectRaw('
                CASE 
                    WHEN status_id IS NOT NULL THEN "status_change"
                    WHEN comment LIKE "%asignado%" OR comment LIKE "%assigned%" THEN "assignment"
                    WHEN comment IS NOT NULL AND comment != "" THEN "comment"
                    ELSE "other"
                END as change_type, 
                COUNT(*) as count
            ')
            ->groupBy('change_type')
            ->get(),
            'most_active_users' => self::selectRaw('user_id, COUNT(*) as count')
                ->groupBy('user_id')
                ->orderBy('count', 'desc')
                ->limit(5)
                ->get()
        ];
    }

    /**
     * Obtener timeline de un incidente
     */
    public static function getIncidentTimeline($incidentId)
    {
        return self::forIncident($incidentId)
                  ->with(['user', 'status'])
                  ->chronological()
                  ->get()
                  ->map(function($entry) {
                      return $entry->getSummary();
                  });
    }
}
