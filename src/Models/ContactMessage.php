<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\HasMany;
use App\Models\Relations\BelongsTo;

/**
 * Modelo para la tabla de mensajes de contacto
 * 
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $phone
 * @property string $subject
 * @property string $message
 * @property string $message_type
 * @property string $priority
 * @property string $status
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property string|null $referrer
 * @property int|null $assigned_to
 * @property int $reply_count
 * @property int $attachments_count
 * @property bool $is_read
 * @property string|null $read_at
 * @property string|null $replied_at
 * @property string|null $resolved_at
 * @property string $created_at
 * @property string $updated_at
 * @property User|null $assignedUser
 * @property ContactMessageReply[] $replies
 * @property ContactMessageAttachment[] $attachments
 */
class ContactMessage extends Model
{
    /**
     * Estados del mensaje
     */
    public const STATUS_NEW = 'new';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_REPLIED = 'replied';
    public const STATUS_RESOLVED = 'resolved';
    public const STATUS_CLOSED = 'closed';
    public const STATUS_SPAM = 'spam';
    
    /**
     * Tipos de mensaje
     */
    public const TYPE_INQUIRY = 'inquiry';
    public const TYPE_SUPPORT = 'support';
    public const TYPE_COMPLAINT = 'complaint';
    public const TYPE_FEEDBACK = 'feedback';
    public const TYPE_OTHER = 'other';
    
    /**
     * Prioridades
     */
    public const PRIORITY_LOW = 'low';
    public const PRIORITY_MEDIUM = 'medium';
    public const PRIORITY_HIGH = 'high';
    public const PRIORITY_URGENT = 'urgent';
    
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'contact_messages';
    
    /**
     * @var string Clave primaria
     */
    protected string $primaryKey = 'id';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'message_type',
        'priority',
        'status',
        'ip_address',
        'user_agent',
        'referrer',
        'assigned_to',
        'reply_count',
        'attachments_count',
        'is_read',
        'read_at',
        'replied_at',
        'resolved_at',
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'id' => 'integer',
        'assigned_to' => 'integer',
        'reply_count' => 'integer',
        'attachments_count' => 'integer',
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'replied_at' => 'datetime',
        'resolved_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    /**
     * @var array Atributos ocultos
     */
    protected array $hidden = [
        'ip_address',
        'user_agent',
    ];
    
    /**
     * Obtiene el usuario al que está asignado el mensaje
     */
    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
    
    /**
     * Obtiene las respuestas del mensaje
     */
    public function replies(): HasMany
    {
        return $this->hasMany(ContactMessageReply::class, 'message_id');
    }
    
    /**
     * Obtiene los archivos adjuntos del mensaje
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(ContactMessageAttachment::class, 'message_id');
    }
    
    /**
     * Marca el mensaje como leído
     */
    public function markAsRead(): bool
    {
        if (!$this->is_read) {
            $this->is_read = true;
            $this->read_at = now();
            return $this->save();
        }
        
        return false;
    }
    
    /**
     * Marca el mensaje como resuelto
     */
    public function markAsResolved(): bool
    {
        $this->status = self::STATUS_RESOLVED;
        $this->resolved_at = now();
        
        return $this->save();
    }
    
    /**
     * Asigna el mensaje a un usuario
     */
    public function assignTo(User $user): bool
    {
        $this->assigned_to = $user->id;
        $this->status = self::STATUS_IN_PROGRESS;
        
        return $this->save();
    }
    
    /**
     * Obtiene el estado del mensaje formateado
     */
    public function getStatusLabel(): string
    {
        $statuses = [
            self::STATUS_NEW => 'Nuevo',
            self::STATUS_IN_PROGRESS => 'En progreso',
            self::STATUS_REPLIED => 'Respondido',
            self::STATUS_RESOLVED => 'Resuelto',
            self::STATUS_CLOSED => 'Cerrado',
            self::STATUS_SPAM => 'Spam'
        ];
        
        return $statuses[$this->status] ?? $this->status;
    }
    
    /**
     * Obtiene la clase CSS para el estado
     */
    public function getStatusClass(): string
    {
        $classes = [
            self::STATUS_NEW => 'badge bg-primary',
            self::STATUS_IN_PROGRESS => 'badge bg-info',
            self::STATUS_REPLIED => 'badge bg-warning',
            self::STATUS_RESOLVED => 'badge bg-success',
            self::STATUS_CLOSED => 'badge bg-secondary',
            self::STATUS_SPAM => 'badge bg-danger'
        ];
        
        return $classes[$this->status] ?? 'badge bg-secondary';
    }
    
    /**
     * Verifica si el mensaje está cerrado
     */
    public function isClosed(): bool
    {
        return in_array($this->status, [self::STATUS_RESOLVED, self::STATUS_CLOSED, self::STATUS_SPAM]);
    }
    
    /**
     * Obtiene los mensajes no leídos para un usuario
     */
    public static function unreadCount(?int $userId = null): int
    {
        $query = self::where('is_read', false);
        
        if ($userId) {
            $query->where('assigned_to', $userId);
        }
        
        return $query->count();
    }
    
    /**
     * Obtiene los mensajes asignados a un usuario
     */
    public static function assignedToUser(int $userId)
    {
        return self::where('assigned_to', $userId)
            ->whereNotIn('status', [self::STATUS_RESOLVED, self::STATUS_CLOSED, self::STATUS_SPAM])
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
