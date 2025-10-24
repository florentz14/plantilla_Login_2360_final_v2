<?php

namespace App\Models;

class Attachment extends Model
{
    protected string $table = 'attachments';

    protected array $fillable = [
        'target_type',
        'target_id',
        'file_path',
        'file_name',
        'content_type',
        'size_bytes',
        'uploaded_by_user_id'
    ];

    protected array $casts = [
        'created_at' => 'datetime',
        'size_bytes' => 'integer'
    ];

    // ============================================================================
    // RELACIONES
    // ============================================================================

    /**
     * Usuario que subió el archivo
     */
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by_user_id');
    }

    /**
     * Entidad objetivo del adjunto (polimórfica)
     */
    public function target()
    {
        return $this->morphTo();
    }

    // ============================================================================
    // SCOPES
    // ============================================================================

    /**
     * Scope para adjuntos por tipo de objetivo
     */
    public function scopeForTarget($query, $targetType, $targetId)
    {
        return $query->where('target_type', $targetType)
                    ->where('target_id', $targetId);
    }

    /**
     * Scope para adjuntos de un usuario
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('uploaded_by_user_id', $userId);
    }

    /**
     * Scope para adjuntos por tipo de contenido
     */
    public function scopeByContentType($query, $contentType)
    {
        return $query->where('content_type', $contentType);
    }

    /**
     * Scope para adjuntos de imágenes
     */
    public function scopeImages($query)
    {
        return $query->where('content_type', 'LIKE', 'image/%');
    }

    /**
     * Scope para adjuntos de documentos
     */
    public function scopeDocuments($query)
    {
        return $query->whereIn('content_type', [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'text/plain'
        ]);
    }

    /**
     * Scope para adjuntos recientes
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
        return $query->orderBy('created_at', 'desc');
    }

    // ============================================================================
    // MÉTODOS DE UTILIDAD
    // ============================================================================

    /**
     * Obtener tamaño del archivo en formato legible
     */
    public function getFormattedSize()
    {
        $bytes = $this->size_bytes;
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Verificar si es una imagen
     */
    public function isImage()
    {
        return strpos($this->content_type, 'image/') === 0;
    }

    /**
     * Verificar si es un documento
     */
    public function isDocument()
    {
        $documentTypes = [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'text/plain'
        ];

        return in_array($this->content_type, $documentTypes);
    }

    /**
     * Verificar si es un archivo de video
     */
    public function isVideo()
    {
        return strpos($this->content_type, 'video/') === 0;
    }

    /**
     * Verificar si es un archivo de audio
     */
    public function isAudio()
    {
        return strpos($this->content_type, 'audio/') === 0;
    }

    /**
     * Obtener extensión del archivo
     */
    public function getExtension()
    {
        return strtolower(pathinfo($this->file_name, PATHINFO_EXTENSION));
    }

    /**
     * Obtener nombre del archivo sin extensión
     */
    public function getBaseName()
    {
        return pathinfo($this->file_name, PATHINFO_FILENAME);
    }

    /**
     * Obtener ícono del tipo de archivo
     */
    public function getIcon()
    {
        if ($this->isImage()) {
            return 'bi-image';
        } elseif ($this->isDocument()) {
            $extension = $this->getExtension();
            switch ($extension) {
                case 'pdf':
                    return 'bi-file-earmark-pdf';
                case 'doc':
                case 'docx':
                    return 'bi-file-earmark-word';
                case 'xls':
                case 'xlsx':
                    return 'bi-file-earmark-excel';
                case 'txt':
                    return 'bi-file-earmark-text';
                default:
                    return 'bi-file-earmark';
            }
        } elseif ($this->isVideo()) {
            return 'bi-file-earmark-play';
        } elseif ($this->isAudio()) {
            return 'bi-file-earmark-music';
        } else {
            return 'bi-file-earmark';
        }
    }

    /**
     * Obtener color del tipo de archivo
     */
    public function getColor()
    {
        if ($this->isImage()) {
            return '#10B981'; // Verde
        } elseif ($this->isDocument()) {
            return '#3B82F6'; // Azul
        } elseif ($this->isVideo()) {
            return '#8B5CF6'; // Púrpura
        } elseif ($this->isAudio()) {
            return '#F59E0B'; // Amarillo
        } else {
            return '#6B7280'; // Gris
        }
    }

    /**
     * Obtener tiempo transcurrido desde la subida
     */
    public function getTimeElapsed()
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Obtener URL completa del archivo
     */
    public function getUrl()
    {
        return url($this->file_path);
    }

    /**
     * Verificar si el archivo existe
     */
    public function exists()
    {
        return file_exists(public_path($this->file_path));
    }

    /**
     * Obtener estadísticas del adjunto
     */
    public function getStats()
    {
        return [
            'formatted_size' => $this->getFormattedSize(),
            'is_image' => $this->isImage(),
            'is_document' => $this->isDocument(),
            'is_video' => $this->isVideo(),
            'is_audio' => $this->isAudio(),
            'extension' => $this->getExtension(),
            'icon' => $this->getIcon(),
            'color' => $this->getColor(),
            'time_elapsed' => $this->getTimeElapsed(),
            'url' => $this->getUrl(),
            'exists' => $this->exists()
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
            case 'comment':
                return 'Comentario';
            default:
                return 'Adjunto';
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
            case 'comment':
                return '#';
            default:
                return '#';
        }
    }

    /**
     * Obtener adjuntos por tipo de objetivo
     */
    public static function getByTargetType($targetType, $limit = 50)
    {
        return self::where('target_type', $targetType)
                  ->ordered()
                  ->limit($limit)
                  ->get();
    }

    /**
     * Obtener adjuntos recientes de un usuario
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
     * Obtener estadísticas de adjuntos
     */
    public static function getAttachmentStats()
    {
        return [
            'total_attachments' => self::count(),
            'total_size_bytes' => self::sum('size_bytes'),
            'total_size_formatted' => self::formatBytes(self::sum('size_bytes')),
            'attachments_today' => self::whereDate('created_at', today())->count(),
            'attachments_this_week' => self::recent(7)->count(),
            'attachments_this_month' => self::whereMonth('created_at', now()->month)->count(),
            'by_type' => self::selectRaw('target_type, COUNT(*) as count')
                ->groupBy('target_type')
                ->orderBy('count', 'desc')
                ->get(),
            'by_content_type' => self::selectRaw('content_type, COUNT(*) as count')
                ->groupBy('content_type')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->get()
        ];
    }

    /**
     * Formatear bytes a formato legible
     */
    public static function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
