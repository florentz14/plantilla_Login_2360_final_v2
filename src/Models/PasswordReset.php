<?php

namespace App\Models;

use App\Models\Relations\BelongsTo;
use App\Models\Relations\HasMany;
use App\Models\Relations\BelongsToMany;

/**
 * Modelo para la tabla de restablecimientos de contraseña
 * 
 * @property int $id
 * @property int $user_id
 * @property string $token
 * @property string $created_at
 * @property string|null $expires_at
 */
class PasswordReset extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'password_resets';
    
    /**
     * @var string Clave primaria
     */
    protected string $primaryKey = 'id';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'user_id',
        'token',
        'expires_at',
    ];
    
    /**
     * @var array Atributos que deben ser convertidos a tipos nativos
     */
    protected array $casts = [
        'created_at' => 'datetime',
        'expires_at' => 'datetime',
    ];
    
    /**
     * Obtiene el usuario propietario del token de restablecimiento
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    
    /**
     * Verifica si el token ha expirado
     * 
     * @return bool
     */
    public function isExpired(): bool
    {
        return $this->expires_at && strtotime($this->expires_at) < time();
    }
    
    /**
     * Marca el token como utilizado
     * 
     * @return bool
     */
    public function markAsUsed(): bool
    {
        $this->expires_at = date('Y-m-d H:i:s');
        return $this->save();
    }
}
