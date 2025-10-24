<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsTo;
use App\Models\Concerns\HasApiTokens;

/**
 * Modelo para los tokens de acceso personal (OAuth2)
 * 
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property string $token
 * @property array $abilities
 * @property string|null $last_used_at
 * @property string $expires_at
 * @property string $created_at
 * @property string $updated_at
 * @property-read User $user
 */
class PersonalAccessToken extends Model
{
    use HasApiTokens;
    
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'personal_access_tokens';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'name',
        'token',
        'abilities',
        'last_used_at',
        'expires_at'
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'abilities' => 'array',
        'last_used_at' => 'datetime',
        'expires_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
    
    /**
     * Obtiene el usuario propietario del token
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    /**
     * Determina si el token tiene una habilidad específica
     */
    public function can(string $ability): bool
    {
        if (in_array('*', $this->abilities)) {
            return true;
        }
        
        return in_array($ability, $this->abilities);
    }
    
    /**
     * Determina si el token carece de una habilidad específica
     */
    public function cant(string $ability): bool
    {
        return !$this->can($ability);
    }
    
    /**
     * Marca el token como utilizado
     */
    public function markAsUsed(): bool
    {
        $this->last_used_at = now();
        return $this->save();
    }
    
    /**
     * Verifica si el token ha expirado
     */
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }
    
    /**
     * Crea un nuevo token de acceso personal
     */
    public static function createToken(
        User $user, 
        string $name, 
        array $abilities = ['*'],
        ?\DateTimeInterface $expiresAt = null
    ): self {
        $token = hash('sha256', $plainTextToken = \bin2hex(\random_bytes(32)));
        
        $accessToken = new static([
            'user_id' => $user->id,
            'name' => $name,
            'token' => $token,
            'abilities' => $abilities,
            'expires_at' => $expiresAt
        ]);
        
        $accessToken->save();
        
        // Devolvemos una instancia con el token en texto plano para mostrarlo una sola vez
        $accessToken->plainTextToken = $plainTextToken;
        
        return $accessToken;
    }
    
    /**
     * Encuentra un token por su valor hash
     */
    public static function findToken(string $token): ?self
    {
        if (strpos($token, '|') === false) {
            return static::where('token', hash('sha256', $token))->first();
        }
        
        [$id, $token] = explode('|', $token, 2);
        
        if ($instance = static::find($id)) {
            return hash_equals($instance->token, hash('sha256', $token)) ? $instance : null;
        }
        
        return null;
    }
    
    /**
     * Obtiene todos los tokens del usuario
     */
    public static function getForUser(int $userId)
    {
        return static::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }
    
    /**
     * Revoca el token
     */
    public function revoke(): bool
    {
        return (bool) $this->delete();
    }
    
    /**
     * Revoca todos los tokens del usuario
     */
    public static function revokeAllForUser(int $userId): int
    {
        return static::where('user_id', $userId)->delete();
    }
    
    /**
     * Limpia los tokens expirados
     */
    public static function pruneExpired(): int
    {
        return static::where('expires_at', '<', now())->delete();
    }
    
    /**
     * Obtiene el token en formato de texto plano (solo disponible inmediatamente después de la creación)
     */
    public function getPlainTextToken(): ?string
    {
        return $this->plainTextToken ?? null;
    }
}
