<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsTo;

/**
 * Modelo para el registro de intentos de inicio de sesión fallidos
 * 
 * @property int $id
 * @property string $email
 * @property int|null $user_id
 * @property string $ip_address
 * @property string $attempted_at
 * @property User|null $user
 */
class FailedLoginAttempt extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'failed_login_attempts';
    
    /**
     * @var string Clave primaria
     */
    protected string $primaryKey = 'id';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'email',
        'user_id',
        'ip_address',
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'attempted_at' => 'datetime',
    ];
    
    /**
     * @var bool Indica si el modelo debe tener timestamps
     */
    public $timestamps = false;
    
    /**
     * Obtiene el usuario asociado al intento fallido
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    /**
     * Obtiene el número de intentos fallidos para una IP en las últimas horas
     */
    public static function getFailedAttemptsCount(string $ip, int $hours = 1): int
    {
        return self::where('ip_address', $ip)
            ->where('attempted_at', '>=', now()->subHours($hours))
            ->count();
    }
    
    /**
     * Registra un nuevo intento de inicio de sesión fallido
     */
    public static function record(
        string $email, 
        string $ipAddress, 
        ?int $userId = null
    ): self {
        return static::create([
            'email' => $email,
            'ip_address' => $ipAddress,
            'user_id' => $userId
        ]);
    }
    
    /**
     * Obtiene el número de intentos fallidos para una dirección IP en las últimas horas
     */
    public static function recentFailedAttemptsCount(string $ipAddress, int $hours = 1): int
    {
        return static::where('ip_address', $ipAddress)
            ->where('attempted_at', '>=', now()->subHours($hours))
            ->count();
    }
    
    /**
     * Obtiene el número de intentos fallidos para un correo electrónico en las últimas horas
     */
    public static function recentFailedAttemptsForEmail(string $email, int $hours = 1): int
    {
        return static::where('email', $email)
            ->where('attempted_at', '>=', now()->subHours($hours))
            ->count();
    }
    
    /**
     * Limpia los registros de intentos fallidos antiguos
     */
    public static function cleanupOldRecords(int $days = 30): int
    {
        $cutoffDate = now()->subDays($days);
        return static::where('attempted_at', '<', $cutoffDate)->delete();
    }
    
    /**
     * Obtiene las direcciones IP sospechosas con múltiples intentos fallidos
     */
    public static function getSuspiciousIps(int $minAttempts = 5, int $hours = 1): array
    {
        return static::select('ip_address')
            ->selectRaw('COUNT(*) as attempt_count')
            ->where('attempted_at', '>=', now()->subHours($hours))
            ->groupBy('ip_address')
            ->having('attempt_count', '>=', $minAttempts)
            ->orderBy('attempt_count', 'desc')
            ->get()
            ->toArray();
    }
    
    /**
     * Verifica si una IP está en la lista de direcciones bloqueadas
     */
    public static function isIpBlocked(string $ipAddress, int $maxAttempts = 5, int $hours = 1): bool
    {
        $attempts = static::recentFailedAttemptsCount($ipAddress, $hours);
        return $attempts >= $maxAttempts;
    }
}
