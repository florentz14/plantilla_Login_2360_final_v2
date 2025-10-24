<?php

namespace App\Models;

class CaseHistory extends Model
{
    protected string $table = 'case_history';

    protected array $fillable = [
        'test_case_id',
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
     * Caso de prueba del historial
     */
    public function testCase()
    {
        return $this->belongsTo(TestCase::class);
    }

    /**
     * Usuario que hizo el cambio
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Estado del caso de prueba en este momento
     */
    public function status()
    {
        return $this->belongsTo(CaseStatus::class, 'status_id');
    }

    // ============================================================================
    // SCOPES
    // ============================================================================

    /**
     * Scope para historial de un caso de prueba
     */
    public function scopeForTestCase($query, $testCaseId)
    {
        return $query->where('test_case_id', $testCaseId);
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

    /**
     * Scope para ejecuciones (cambios de estado)
     */
    public function scopeExecutions($query)
    {
        return $query->whereNotNull('status_id');
    }

    /**
     * Scope para comentarios
     */
    public function scopeComments($query)
    {
        return $query->whereNotNull('comment')
                    ->where('comment', '!=', '');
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
     * Verificar si es una ejecución
     */
    public function isExecution()
    {
        return !is_null($this->status_id);
    }

    /**
     * Verificar si es un comentario
     */
    public function isComment()
    {
        return !empty($this->comment) && !$this->isExecution();
    }

    /**
     * Verificar si es una ejecución exitosa
     */
    public function isSuccessfulExecution()
    {
        return $this->isExecution() && $this->status && $this->status->name === 'Passed';
    }

    /**
     * Verificar si es una ejecución fallida
     */
    public function isFailedExecution()
    {
        return $this->isExecution() && $this->status && $this->status->name === 'Failed';
    }

    /**
     * Verificar si es una ejecución no ejecutada
     */
    public function isNotExecuted()
    {
        return $this->isExecution() && $this->status && $this->status->name === 'Not Executed';
    }

    /**
     * Verificar si es una ejecución bloqueada
     */
    public function isBlockedExecution()
    {
        return $this->isExecution() && $this->status && $this->status->name === 'Blocked';
    }

    /**
     * Obtener tipo de cambio
     */
    public function getChangeType()
    {
        if ($this->isExecution()) {
            if ($this->isSuccessfulExecution()) {
                return 'successful_execution';
            } elseif ($this->isFailedExecution()) {
                return 'failed_execution';
            } elseif ($this->isNotExecuted()) {
                return 'not_executed';
            } elseif ($this->isBlockedExecution()) {
                return 'blocked_execution';
            } else {
                return 'execution';
            }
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
            'successful_execution' => 'bi-check-circle-fill',
            'failed_execution' => 'bi-x-circle-fill',
            'not_executed' => 'bi-circle',
            'blocked_execution' => 'bi-exclamation-triangle-fill',
            'execution' => 'bi-play-circle',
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
            'successful_execution' => '#10B981',    // Verde
            'failed_execution' => '#EF4444',        // Rojo
            'not_executed' => '#6B7280',           // Gris
            'blocked_execution' => '#F59E0B',       // Amarillo
            'execution' => '#3B82F6',              // Azul
            'comment' => '#8B5CF6',                // Púrpura
            'other' => '#6B7280'                   // Gris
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
            'successful_execution' => 'Ejecución exitosa',
            'failed_execution' => 'Ejecución fallida',
            'not_executed' => 'No ejecutado',
            'blocked_execution' => 'Ejecución bloqueada',
            'execution' => 'Caso ejecutado',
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
            'is_execution' => $this->isExecution(),
            'is_comment' => $this->isComment(),
            'is_successful_execution' => $this->isSuccessfulExecution(),
            'is_failed_execution' => $this->isFailedExecution(),
            'is_not_executed' => $this->isNotExecuted(),
            'is_blocked_execution' => $this->isBlockedExecution(),
            'change_type' => $this->getChangeType(),
            'time_elapsed' => $this->getTimeElapsed(),
            'detailed_time' => $this->getDetailedTimeElapsed()
        ];
    }

    /**
     * Obtener historial de un caso de prueba
     */
    public static function getByTestCase($testCaseId)
    {
        return self::forTestCase($testCaseId)->chronological()->get();
    }

    /**
     * Obtener ejecuciones de un caso de prueba
     */
    public static function getExecutionsByTestCase($testCaseId)
    {
        return self::forTestCase($testCaseId)->executions()->chronological()->get();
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
            'total_executions' => self::executions()->count(),
            'total_comments' => self::comments()->count(),
            'entries_today' => self::whereDate('changed_at', today())->count(),
            'entries_this_week' => self::recent(7)->count(),
            'entries_this_month' => self::whereMonth('changed_at', now()->month)->count(),
            'execution_stats' => self::executions()
                ->join('case_statuses', 'case_history.status_id', '=', 'case_statuses.id')
                ->selectRaw('case_statuses.name as status_name, COUNT(*) as count')
                ->groupBy('case_statuses.name')
                ->get(),
            'most_active_users' => self::selectRaw('user_id, COUNT(*) as count')
                ->groupBy('user_id')
                ->orderBy('count', 'desc')
                ->limit(5)
                ->get()
        ];
    }

    /**
     * Obtener timeline de un caso de prueba
     */
    public static function getTestCaseTimeline($testCaseId)
    {
        return self::forTestCase($testCaseId)
                  ->with(['user', 'status'])
                  ->chronological()
                  ->get()
                  ->map(function($entry) {
                      return $entry->getSummary();
                  });
    }

    /**
     * Obtener tasa de éxito de un caso de prueba
     */
    public static function getSuccessRate($testCaseId)
    {
        $executions = self::forTestCase($testCaseId)->executions()->count();
        
        if ($executions == 0) {
            return 0;
        }

        $successful = self::forTestCase($testCaseId)
            ->whereHas('status', function($q) {
                $q->where('name', 'Passed');
            })
            ->count();

        return round(($successful / $executions) * 100, 2);
    }
}
