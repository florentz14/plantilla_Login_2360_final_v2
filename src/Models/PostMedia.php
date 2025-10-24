<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsTo;
use App\Storage\Storage;

/**
 * Modelo para la tabla post_media
 * 
 * @property int $id
 * @property int $post_id
 * @property int $user_id
 * @property string $file_name
 * @property string $original_name
 * @property string $file_path
 * @property int $file_size
 * @property string $mime_type
 * @property string|null $alt_text
 * @property string|null $caption
 * @property int $sort_order
 * @property string $created_at
 * @property string $updated_at
 * @property Post $post
 * @property User $user
 */
class PostMedia extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'post_media';
    
    /**
     * @var string Clave primaria
     */
    protected string $primaryKey = 'id';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'post_id',
        'user_id',
        'file_name',
        'original_name',
        'file_path',
        'file_size',
        'mime_type',
        'alt_text',
        'caption',
        'sort_order',
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'id' => 'integer',
        'post_id' => 'integer',
        'user_id' => 'integer',
        'file_size' => 'integer',
        'sort_order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    /**
     * @var array Atributos calculados
     */
    protected array $appends = [
        'url',
        'file_size_human',
        'is_image',
        'is_video',
        'is_document',
        'file_extension',
    ];
    
    /**
     * Obtiene el post del medio
     */
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class, 'post_id');
    }
    
    /**
     * Obtiene el usuario que subió el medio
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    /**
     * Obtiene la URL del archivo
     */
    public function getUrlAttribute(): string
    {
        return Storage::disk('public')->getUrl($this->file_path);
    }
    
    /**
     * Obtiene el tamaño del archivo en formato humano
     */
    public function getFileSizeHumanAttribute(): string
    {
        return $this->formatBytes($this->file_size);
    }
    
    /**
     * Verifica si es una imagen
     */
    public function getIsImageAttribute(): bool
    {
        return strpos($this->mime_type, 'image/') === 0;
    }
    
    /**
     * Verifica si es un video
     */
    public function getIsVideoAttribute(): bool
    {
        return strpos($this->mime_type, 'video/') === 0;
    }
    
    /**
     * Verifica si es un documento
     */
    public function getIsDocumentAttribute(): bool
    {
        $documentTypes = [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'text/plain',
            'text/csv',
        ];
        
        return in_array($this->mime_type, $documentTypes);
    }
    
    /**
     * Obtiene la extensión del archivo
     */
    public function getFileExtensionAttribute(): string
    {
        return pathinfo($this->original_name, PATHINFO_EXTENSION);
    }
    
    /**
     * Formatea bytes a formato humano
     */
    private function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
    
    /**
     * Obtiene medios por post
     */
    public static function getByPost(int $postId): \App\Http\Support\Collection
    {
        return static::where('post_id', $postId)
            ->orderBy('sort_order')
            ->orderBy('created_at')
            ->get();
    }
    
    /**
     * Obtiene imágenes por post
     */
    public static function getImagesByPost(int $postId): \App\Http\Support\Collection
    {
        return static::where('post_id', $postId)
            ->where('mime_type', 'LIKE', 'image/%')
            ->orderBy('sort_order')
            ->orderBy('created_at')
            ->get();
    }
    
    /**
     * Obtiene videos por post
     */
    public static function getVideosByPost(int $postId): \App\Http\Support\Collection
    {
        return static::where('post_id', $postId)
            ->where('mime_type', 'LIKE', 'video/%')
            ->orderBy('sort_order')
            ->orderBy('created_at')
            ->get();
    }
    
    /**
     * Obtiene documentos por post
     */
    public static function getDocumentsByPost(int $postId): \App\Http\Support\Collection
    {
        return static::where('post_id', $postId)
            ->whereNotIn('mime_type', ['image/%', 'video/%'])
            ->orderBy('sort_order')
            ->orderBy('created_at')
            ->get();
    }
    
    /**
     * Obtiene medios por usuario
     */
    public static function getByUser(int $userId): \App\Http\Support\Collection
    {
        return static::where('user_id', $userId)
            ->with(['post'])
            ->orderBy('created_at', 'desc')
            ->get();
    }
    
    /**
     * Obtiene estadísticas de medios
     */
    public static function getStats(): array
    {
        return [
            'total_files' => static::count(),
            'total_size' => static::sum('file_size'),
            'images' => static::where('mime_type', 'LIKE', 'image/%')->count(),
            'videos' => static::where('mime_type', 'LIKE', 'video/%')->count(),
            'documents' => static::whereNotIn('mime_type', ['image/%', 'video/%'])->count(),
            'today_uploads' => static::whereDate('created_at', today())->count(),
            'this_week_uploads' => static::where('created_at', '>=', now()->startOfWeek())->count(),
            'this_month_uploads' => static::where('created_at', '>=', now()->startOfMonth())->count(),
        ];
    }
    
    /**
     * Obtiene los tipos de archivo más comunes
     */
    public static function getMostCommonTypes(int $limit = 10): \App\Http\Support\Collection
    {
        return static::selectRaw('mime_type, COUNT(*) as count')
            ->groupBy('mime_type')
            ->orderBy('count', 'desc')
            ->limit($limit)
            ->get();
    }
    
    /**
     * Obtiene los archivos más grandes
     */
    public static function getLargestFiles(int $limit = 10): \App\Http\Support\Collection
    {
        return static::with(['post', 'user'])
            ->orderBy('file_size', 'desc')
            ->limit($limit)
            ->get();
    }
    
    /**
     * Obtiene los archivos más recientes
     */
    public static function getRecent(int $limit = 20): \App\Http\Support\Collection
    {
        return static::with(['post', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
    
    /**
     * Elimina el archivo físico del almacenamiento
     */
    public function deleteFile(): bool
    {
        try {
            return Storage::disk('public')->delete($this->file_path);
        } catch (\Exception $e) {
            error_log("Error deleting file: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Elimina el registro y el archivo físico
     */
    public function deleteWithFile(): bool
    {
        $fileDeleted = $this->deleteFile();
        return $this->delete() && $fileDeleted;
    }
    
    /**
     * Obtiene la imagen destacada de un post
     */
    public static function getFeaturedImage(int $postId): ?self
    {
        return static::where('post_id', $postId)
            ->where('mime_type', 'LIKE', 'image/%')
            ->orderBy('sort_order')
            ->first();
    }
    
    /**
     * Obtiene la galería de imágenes de un post
     */
    public static function getImageGallery(int $postId): \App\Http\Support\Collection
    {
        return static::where('post_id', $postId)
            ->where('mime_type', 'LIKE', 'image/%')
            ->orderBy('sort_order')
            ->orderBy('created_at')
            ->get();
    }
    
    /**
     * Valida si un tipo de archivo es permitido
     */
    public static function isAllowedMimeType(string $mimeType): bool
    {
        $allowedTypes = [
            // Imágenes
            'image/jpeg',
            'image/jpg',
            'image/png',
            'image/gif',
            'image/webp',
            'image/svg+xml',
            
            // Videos
            'video/mp4',
            'video/webm',
            'video/ogg',
            'video/avi',
            'video/mov',
            
            // Documentos
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'text/plain',
            'text/csv',
        ];
        
        return in_array($mimeType, $allowedTypes);
    }
    
    /**
     * Obtiene el tamaño máximo permitido para archivos
     */
    public static function getMaxFileSize(): int
    {
        // 10MB por defecto
        return 10 * 1024 * 1024;
    }
    
    /**
     * Obtiene las dimensiones de una imagen
     */
    public function getImageDimensions(): ?array
    {
        if (!$this->is_image) {
            return null;
        }
        
        try {
            $imagePath = Storage::disk('public')->getFullPath($this->file_path);
            $imageInfo = getimagesize($imagePath);
            
            if ($imageInfo) {
                return [
                    'width' => $imageInfo[0],
                    'height' => $imageInfo[1],
                    'aspect_ratio' => round($imageInfo[0] / $imageInfo[1], 2),
                ];
            }
        } catch (\Exception $e) {
            error_log("Error getting image dimensions: " . $e->getMessage());
        }
        
        return null;
    }
    
    /**
     * Genera una miniatura para imágenes
     */
    public function generateThumbnail(int $width = 300, int $height = 200): ?string
    {
        if (!$this->is_image) {
            return null;
        }
        
        try {
            $imagePath = Storage::disk('public')->getFullPath($this->file_path);
            $thumbnailPath = str_replace($this->file_name, 'thumb_' . $this->file_name, $imagePath);
            
            // Aquí implementarías la lógica de redimensionamiento
            // Por simplicidad, retornamos null
            return null;
        } catch (\Exception $e) {
            error_log("Error generating thumbnail: " . $e->getMessage());
            return null;
        }
    }
}
