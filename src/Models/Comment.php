<?php

namespace App\Models;

class Comment extends Model
{
    protected string $table = 'comments';

    protected array $fillable = [
        'target_type',
        'target_id',
        'user_id',
        'body_html'
    ];

    protected array $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    protected array $dates = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    // ============================================================================
    // RELACIONES
    // ============================================================================

    /**
     * Usuario que escribió el comentario
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Entidad objetivo del comentario (polimórfica)
     */
    public function target()
    {
        return $this->morphTo();
    }

    /**
     * Adjuntos del comentario
     */
    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'target');
    }

    // ============================================================================
    // SCOPES
    // ============================================================================

    /**
     * Scope para comentarios no eliminados
     */
    public function scopeNotDeleted($query)
    {
        return $query->whereNull('deleted_at');
    }

    /**
     * Scope para comentarios por tipo de objetivo
     */
    public function scopeForTarget($query, $targetType, $targetId)
    {
        return $query->where('target_type', $targetType)
                    ->where('target_id', $targetId);
    }

    /**
     * Scope para comentarios de un usuario
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope para comentarios recientes
     */
    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    /**
     * Scope para ordenar por fecha de creación
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('created_at', 'asc');
    }

    // ============================================================================
    // MÉTODOS DE UTILIDAD
    // ============================================================================

    /**
     * Verificar si el comentario está eliminado
     */
    public function isDeleted()
    {
        return !is_null($this->deleted_at);
    }

    /**
     * Eliminar comentario (soft delete)
     */
    public function softDelete()
    {
        $this->update(['deleted_at' => now()]);
    }

    /**
     * Restaurar comentario
     */
    public function restore()
    {
        $this->update(['deleted_at' => null]);
    }

    /**
     * Obtener tiempo transcurrido desde la creación
     */
    public function getTimeElapsed()
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Obtener tiempo transcurrido desde la última edición
     */
    public function getEditTimeElapsed()
    {
        if ($this->updated_at == $this->created_at) {
            return null;
        }

        return $this->updated_at->diffForHumans();
    }

    /**
     * Verificar si el comentario fue editado
     */
    public function wasEdited()
    {
        return $this->updated_at > $this->created_at;
    }

    /**
     * Obtener texto plano del comentario (sin HTML)
     */
    public function getPlainText()
    {
        return strip_tags($this->body_html);
    }

    /**
     * Obtener resumen del comentario
     */
    public function getSummary($length = 100)
    {
        $plainText = $this->getPlainText();
        return strlen($plainText) > $length ? 
            substr($plainText, 0, $length) . '...' : 
            $plainText;
    }

    /**
     * Obtener estadísticas del comentario
     */
    public function getStats()
    {
        return [
            'is_deleted' => $this->isDeleted(),
            'was_edited' => $this->wasEdited(),
            'time_elapsed' => $this->getTimeElapsed(),
            'edit_time_elapsed' => $this->getEditTimeElapsed(),
            'total_attachments' => $this->attachments()->count(),
            'plain_text_length' => strlen($this->getPlainText()),
            'html_length' => strlen($this->body_html)
        ];
    }

    /**
     * Obtener información del objetivo
     */
    public function getTargetInfo()
    {
        if (!$this->target) {
            return null;
        }

        return [
            'type' => $this->target_type,
            'id' => $this->target_id,
            'title' => $this->getTargetTitle(),
            'url' => $this->getTargetUrl()
        ];
    }

    /**
     * Obtener título del objetivo
     */
    public function getTargetTitle()
    {
        if (!$this->target) {
            return 'Objetivo eliminado';
        }

        switch ($this->target_type) {
            case 'project':
                return $this->target->name;
            case 'task':
                return $this->target->title;
            case 'incident':
                return $this->target->summary;
            case 'test_case':
                return $this->target->title;
            default:
                return 'Comentario';
        }
    }

    /**
     * Obtener URL del objetivo
     */
    public function getTargetUrl()
    {
        if (!$this->target) {
            return '#';
        }

        switch ($this->target_type) {
            case 'project':
                return url("/projects/{$this->target_id}");
            case 'task':
                return url("/tasks/{$this->target_id}");
            case 'incident':
                return url("/incidents/{$this->target_id}");
            case 'test_case':
                return url("/test-cases/{$this->target_id}");
            default:
                return '#';
        }
    }

    /**
     * Obtener comentarios por tipo de objetivo
     */
    public static function getByTargetType($targetType, $limit = 50)
    {
        return self::where('target_type', $targetType)
                  ->notDeleted()
                  ->ordered()
                  ->limit($limit)
                  ->get();
    }

    /**
     * Obtener comentarios recientes de un usuario
     */
    public static function getRecentByUser($userId, $limit = 10)
    {
        return self::byUser($userId)
                  ->notDeleted()
                  ->recent(30)
                  ->orderBy('created_at', 'desc')
                  ->limit($limit)
                  ->get();
    }

    /**
     * Obtener estadísticas de comentarios
     */
    public static function getCommentStats()
    {
        return [
            'total_comments' => self::notDeleted()->count(),
            'comments_today' => self::whereDate('created_at', today())->count(),
            'comments_this_week' => self::recent(7)->count(),
            'comments_this_month' => self::whereMonth('created_at', now()->month)->count(),
            'most_active_users' => self::selectRaw('user_id, COUNT(*) as comment_count')
                ->groupBy('user_id')
                ->orderBy('comment_count', 'desc')
                ->limit(5)
                ->get()
        ];
    }

    /**
     * Obtener comentarios por tipo de objetivo con estadísticas
     */
    public static function getStatsByTargetType()
    {
        return self::selectRaw('target_type, COUNT(*) as count')
                  ->notDeleted()
                  ->groupBy('target_type')
                  ->orderBy('count', 'desc')
                  ->get();
    }
}