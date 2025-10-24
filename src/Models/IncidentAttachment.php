<?php

namespace App\Models;

class IncidentAttachment extends Model
{
    protected string $table = 'incident_attachments';

    protected array $fillable = [
        'incident_id',
        'file_path',
        'file_name',
        'file_size',
        'mime_type',
        'uploaded_by'
    ];

    protected array $casts = [
        'created_at' => 'datetime',
        'file_size' => 'integer'
    ];

    // ============================================================================
    // RELACIONES
    // ============================================================================

    /**
     * Incidente del adjunto
     */
    public function incident()
    {
        return $this->belongsTo(Incident::class);
    }

    /**
     * Usuario que subió el archivo
     */
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    // ============================================================================
    // SCOPES
    // ============================================================================

    /**
     * Scope para adjuntos de un incidente
     */
    public function scopeForIncident($query, $incidentId)
    {
        return $query->where('incident_id', $incidentId);
    }

    /**
     * Scope para adjuntos de un usuario
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('uploaded_by', $userId);
    }

    /**
     * Scope para adjuntos por tipo de contenido
     */
    public function scopeByMimeType($query, $mimeType)
    {
        return $query->where('mime_type', $mimeType);
    }

    /**
     * Scope para adjuntos de imágenes
     */
    public function scopeImages($query)
    {
        return $query->where('mime_type', 'LIKE', 'image/%');
    }

    /**
     * Scope para adjuntos de documentos
     */
    public function scopeDocuments($query)
    {
        return $query->whereIn('mime_type', [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'text/plain'
        ]);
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
        $bytes = $this->file_size;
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
        return strpos($this->mime_type, 'image/') === 0;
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

        return in_array($this->mime_type, $documentTypes);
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
            'extension' => $this->getExtension(),
            'icon' => $this->getIcon(),
            'color' => $this->getColor(),
            'time_elapsed' => $this->getTimeElapsed(),
            'url' => $this->getUrl(),
            'exists' => $this->exists()
        ];
    }

    /**
     * Obtener información del incidente
     */
    public function getIncidentInfo()
    {
        if (!$this->incident) {
            return null;
        }

        return [
            'id' => $this->incident->id,
            'summary' => $this->incident->summary,
            'status' => $this->incident->status->name,
            'priority' => $this->incident->priority->name,
            'url' => url("/incidents/{$this->incident->id}")
        ];
    }

    /**
     * Obtener adjuntos por incidente
     */
    public static function getByIncident($incidentId)
    {
        return self::forIncident($incidentId)->ordered()->get();
    }

    /**
     * Obtener adjuntos recientes de un usuario
     */
    public static function getRecentByUser($userId, $limit = 10)
    {
        return self::byUser($userId)
                  ->orderBy('created_at', 'desc')
                  ->limit($limit)
                  ->get();
    }

    /**
     * Obtener estadísticas de adjuntos de incidentes
     */
    public static function getAttachmentStats()
    {
        return [
            'total_attachments' => self::count(),
            'total_size_bytes' => self::sum('file_size'),
            'total_size_formatted' => self::formatBytes(self::sum('file_size')),
            'attachments_today' => self::whereDate('created_at', today())->count(),
            'attachments_this_week' => self::where('created_at', '>=', now()->subDays(7))->count(),
            'attachments_this_month' => self::whereMonth('created_at', now()->month)->count(),
            'by_mime_type' => self::selectRaw('mime_type, COUNT(*) as count')
                ->groupBy('mime_type')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->get(),
            'images_count' => self::images()->count(),
            'documents_count' => self::documents()->count()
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
