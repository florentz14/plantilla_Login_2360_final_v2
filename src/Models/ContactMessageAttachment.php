<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsTo;

/**
 * Modelo para la tabla de archivos adjuntos de mensajes de contacto
 * 
 * @property int $id
 * @property int $message_id
 * @property string $filename
 * @property string $original_filename
 * @property int $file_size
 * @property string $mime_type
 * @property string $file_path
 * @property string $created_at
 * @property ContactMessage $message
 */
class ContactMessageAttachment extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'contact_message_attachments';
    
    /**
     * @var string Clave primaria
     */
    protected string $primaryKey = 'id';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'message_id',
        'filename',
        'original_filename',
        'file_size',
        'mime_type',
        'file_path',
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'file_size' => 'integer',
        'created_at' => 'datetime',
    ];
    
    /**
     * Tamaño máximo de archivo en bytes (5MB)
     */
    public const MAX_FILE_SIZE = 5 * 1024 * 1024;
    
    /**
     * Tipos MIME permitidos
     */
    public const ALLOWED_MIME_TYPES = [
        'image/jpeg',
        'image/png',
        'image/gif',
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'text/plain',
    ];
    
    /**
     * Obtiene el mensaje al que pertenece el adjunto
     */
    public function message(): BelongsTo
    {
        return $this->belongsTo(ContactMessage::class, 'message_id');
    }
    
    /**
     * Obtiene la URL pública del archivo adjunto
     */
    public function getUrlAttribute(): string
    {
        return asset('storage/' . ltrim($this->file_path, '/'));
    }
    
    /**
     * Verifica si el archivo es una imagen
     */
    public function esImagen(): bool
    {
        return strpos($this->mime_type, 'image/') === 0;
    }
    
    /**
     * Obtiene el icono según el tipo de archivo
     */
    public function getIconoAttribute(): string
    {
        if ($this->esImagen()) {
            return 'fa-file-image';
        }
        
        switch ($this->mime_type) {
            case 'application/pdf':
                return 'fa-file-pdf';
            case 'application/msword':
            case 'application/vnd.openxmlformats-officedocument.wordprocessingml.document':
                return 'fa-file-word';
            case 'application/vnd.ms-excel':
            case 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet':
                return 'fa-file-excel';
            case 'text/plain':
                return 'fa-file-alt';
            default:
                return 'fa-file';
        }
    }
    
    /**
     * Formatea el tamaño del archivo para mostrarlo de manera legible
     */
    public function getFileSizeFormattedAttribute(): string
    {
        $unidades = ['B', 'KB', 'MB', 'GB'];
        $tamano = $this->file_size;
        $i = 0;
        
        while ($tamano >= 1024 && $i < count($unidades) - 1) {
            $tamano /= 1024;
            $i++;
        }
        
        return round($tamano, 2) . ' ' . $unidades[$i];
    }
    
    /**
     * Verifica si el tipo MIME está permitido
     */
    public static function esTipoPermitido(string $mimeType): bool
    {
        return in_array($mimeType, self::ALLOWED_MIME_TYPES);
    }
    
    /**
     * Crea un nuevo registro de archivo adjunto
     */
    public static function crear(
        int $messageId,
        string $filename,
        string $originalFilename,
        string $filePath,
        string $mimeType,
        int $fileSize
    ): self {
        return static::create([
            'message_id' => $messageId,
            'filename' => $filename,
            'original_filename' => $originalFilename,
            'file_path' => $filePath,
            'mime_type' => $mimeType,
            'file_size' => $fileSize,
        ]);
    }
    
    /**
     * Obtiene los adjuntos de un mensaje
     */
    public static function paraMensaje(int $messageId)
    {
        return static::where('message_id', $messageId)->get();
    }
}