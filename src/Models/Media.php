<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsTo;

/**
 * Modelo para la tabla media
 * 
 * @property int $id
 * @property string $filename
 * @property string $original_name
 * @property string $path
 * @property string $type
 * @property string $mime_type
 * @property int $size
 * @property string|null $alt_text
 * @property string|null $title
 * @property string|null $description
 * @property string $status
 * @property int $uploaded_by
 * @property string $created_at
 * @property string $updated_at
 * @property User $uploader
 */
class Media extends Model
{
    protected string $table = 'media';
    
    protected array $fillable = [
        'filename',
        'original_name',
        'path',
        'type',
        'mime_type',
        'size',
        'alt_text',
        'title',
        'description',
        'status',
        'uploaded_by'
    ];

    protected array $casts = [
        'size' => 'integer',
        'uploaded_by' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Obtiene el usuario que subió el archivo
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Obtiene la URL completa del archivo
     */
    public function getUrlAttribute(): string
    {
        return url($this->path);
    }

    /**
     * Obtiene el tamaño formateado del archivo
     */
    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->size;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Verifica si el archivo es una imagen
     */
    public function isImage(): bool
    {
        return $this->type === 'image';
    }

    /**
     * Verifica si el archivo es un video
     */
    public function isVideo(): bool
    {
        return $this->type === 'video';
    }

    /**
     * Verifica si el archivo es un documento
     */
    public function isDocument(): bool
    {
        return $this->type === 'document';
    }

    /**
     * Obtiene el icono según el tipo de archivo
     */
    public function getIconAttribute(): string
    {
        return match($this->type) {
            'image' => 'bi-image',
            'video' => 'bi-play-circle',
            'document' => 'bi-file-earmark',
            default => 'bi-file'
        };
    }

    /**
     * Obtiene el color según el tipo de archivo
     */
    public function getColorAttribute(): string
    {
        return match($this->type) {
            'image' => 'text-green-600',
            'video' => 'text-blue-600',
            'document' => 'text-gray-600',
            default => 'text-gray-500'
        };
    }

    /**
     * Obtiene el color de fondo según el tipo de archivo
     */
    public function getBackgroundColorAttribute(): string
    {
        return match($this->type) {
            'image' => 'bg-green-100',
            'video' => 'bg-blue-100',
            'document' => 'bg-gray-100',
            default => 'bg-gray-100'
        };
    }

    /**
     * Scope para archivos activos
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope para archivos por tipo
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope para archivos de imágenes
     */
    public function scopeImages($query)
    {
        return $query->where('type', 'image');
    }

    /**
     * Scope para archivos de video
     */
    public function scopeVideos($query)
    {
        return $query->where('type', 'video');
    }

    /**
     * Scope para archivos de documentos
     */
    public function scopeDocuments($query)
    {
        return $query->where('type', 'document');
    }

    /**
     * Scope para buscar por nombre o descripción
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('filename', 'like', "%{$search}%")
              ->orWhere('original_name', 'like', "%{$search}%")
              ->orWhere('alt_text', 'like', "%{$search}%")
              ->orWhere('title', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        });
    }

    /**
     * Verifica si el archivo puede ser eliminado
     */
    public function canBeDeleted(): bool
    {
        // Verificar si el archivo físico existe
        $filePath = public_path($this->path);
        if (!file_exists($filePath)) {
            return true; // Si no existe físicamente, se puede eliminar el registro
        }

        // Verificar si está siendo usado en posts
        // Aquí podrías agregar lógica para verificar si el archivo está siendo usado
        return true;
    }

    /**
     * Elimina el archivo físico
     */
    public function deleteFile(): bool
    {
        $filePath = public_path($this->path);
        if (file_exists($filePath)) {
            return unlink($filePath);
        }
        return true;
    }

    /**
     * Obtiene la extensión del archivo
     */
    public function getExtensionAttribute(): string
    {
        return pathinfo($this->filename, PATHINFO_EXTENSION);
    }

    /**
     * Obtiene el nombre del archivo sin extensión
     */
    public function getBasenameAttribute(): string
    {
        return pathinfo($this->filename, PATHINFO_FILENAME);
    }

    /**
     * Verifica si el archivo está activo
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Verifica si el archivo está inactivo
     */
    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }

    /**
     * Obtiene el estado formateado
     */
    public function getStatusTextAttribute(): string
    {
        return match($this->status) {
            'active' => 'Activo',
            'inactive' => 'Inactivo',
            'archived' => 'Archivado',
            default => 'Desconocido'
        };
    }

    /**
     * Obtiene el color del estado
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'active' => 'text-green-600',
            'inactive' => 'text-yellow-600',
            'archived' => 'text-gray-600',
            default => 'text-gray-500'
        };
    }

    /**
     * Obtiene el color de fondo del estado
     */
    public function getStatusBackgroundColorAttribute(): string
    {
        return match($this->status) {
            'active' => 'bg-green-100',
            'inactive' => 'bg-yellow-100',
            'archived' => 'bg-gray-100',
            default => 'bg-gray-100'
        };
    }
}
