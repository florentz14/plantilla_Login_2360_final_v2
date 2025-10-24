<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsTo;

/**
 * Modelo para las respuestas a los mensajes de contacto
 * 
 * @property int $id
 * @property int $message_id
 * @property int|null $replied_by
 * @property string $reply_message
 * @property string $reply_type
 * @property string $created_at
 * @property-read ContactMessage $message
 * @property-read User|null $repliedBy
 */
class ContactMessageReply extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'contact_message_replies';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'message_id',
        'replied_by',
        'reply_message',
        'reply_type'
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'message_id' => 'int',
        'replied_by' => 'int',
        'created_at' => 'datetime'
    ];
    
    /**
     * Obtiene el mensaje al que pertenece la respuesta
     */
    /**
     * Obtiene el mensaje al que pertenece la respuesta
     */
    public function message(): BelongsTo
    {
        return $this->belongsTo(ContactMessage::class, 'message_id');
    }
    
    /**
     * Obtiene el usuario que realizó la respuesta (si es un usuario registrado)
     */
    public function repliedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'replied_by');
    }
    
    /**
     * Obtiene el nombre del remitente de la respuesta
     */
    public function getSenderName(): string
    {
        return $this->repliedBy ? $this->repliedBy->nombre_completo : $this->message->name;
    }
    
    /**
     * Obtiene el correo electrónico del remitente de la respuesta
     */
    public function getSenderEmail(): string
    {
        return $this->repliedBy ? $this->repliedBy->email : $this->message->email;
    }
    
    /**
     * Verifica si la respuesta fue enviada por un administrador
     */
    public function isFromAdmin(): bool
    {
        return (bool) $this->replied_by;
    }
    
    /**
     * Crea una nueva respuesta a un mensaje
     */
    public static function createReply(
        int $messageId, 
        ?int $repliedBy, 
        string $replyMessage, 
        string $replyType = 'admin'
    ): self {
        $reply = new self([
            'message_id' => $messageId,
            'replied_by' => $repliedBy,
            'reply_message' => $replyMessage,
            'reply_type' => $replyType
        ]);
        
        $reply->save();
        
        // Actualizar el contador de respuestas del mensaje
        $message = ContactMessage::find($messageId);
        if ($message) {
            $message->increment('reply_count');
            
            // Si es la primera respuesta, cambiar el estado a "respondido"
            if ($message->reply_count == 1) {
                $message->update(['status' => ContactMessage::STATUS_REPLIED]);
            }
        }
        
        return $reply;
    }
    
    /**
     * Obtiene las respuestas de un mensaje ordenadas por fecha de creación
     */
    public static function getForMessage(int $messageId)
    {
        return self::where('message_id', $messageId)
            ->orderBy('created_at', 'asc')
            ->get();
    }
}
