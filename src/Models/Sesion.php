<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsTo;
use Carbon\Carbon;

/**
 * Modelo para el registro de sesiones de usuario
 * 
 * @property string $id
 * @property int $usuario_id
 * @property string $ip_address
 * @property string|null $user_agent
 * @property string|null $dispositivo
 * @property string|null $navegador
 * @property string|null $plataforma
 * @property string|null $pais
 * @property string|null $ciudad
 * @property bool $es_movil
 * @property bool $es_escritorio
 * @property bool $es_tablet
 * @property string|null $payload
 * @property string $ultimo_acceso
 * @property string $fecha_inicio
 * @property string|null $fecha_expiracion
 * @property bool $activa
 * @property-read User $usuario
 */
class Sesion extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'sesiones';
    
    /**
     * @var string Clave primaria
     */
    protected string $primaryKey = 'id';
    
    /**
     * @var bool Indica si la clave primaria es autoincremental
     */
    public bool $incrementing = true;
    
    /**
     * @var string Tipo de la clave primaria
     */
    protected string $keyType = 'int';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'id',
        'usuario_id',
        'ip_address',
        'user_agent',
        'dispositivo',
        'navegador',
        'plataforma',
        'pais',
        'ciudad',
        'es_movil',
        'es_escritorio',
        'es_tablet',
        'payload',
        'ultimo_acceso',
        'fecha_inicio',
        'fecha_expiracion',
        'activa'
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'usuario_id' => 'integer',
        'es_movil' => 'boolean',
        'es_escritorio' => 'boolean',
        'es_tablet' => 'boolean',
        'ultimo_acceso' => 'datetime',
        'fecha_inicio' => 'datetime',
        'fecha_expiracion' => 'datetime',
        'activa' => 'boolean'
    ];
    
    /**
     * Obtiene el usuario propietario de la sesión
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
    
    /**
     * Marca la sesión como activa actualizando la última actividad
     */
    public function touchActivity(): bool
    {
        $this->ultimo_acceso = now();
        return $this->save();
    }
    
    /**
     * Obtiene todas las sesiones activas de un usuario
     */
    public static function getActiveSessions(int $userId)
    {
        return static::where('usuario_id', $userId)
            ->where('activa', true)
            ->where(function($query) {
                $query->whereNull('fecha_expiracion')
                      ->orWhere('fecha_expiracion', '>', now());
            })
            ->orderBy('ultimo_acceso', 'desc')
            ->get();
    }
    
    /**
     * Obtiene la sesión actual del usuario
     */
    public static function getCurrentSession(string $sessionId): ?self
    {
        return static::find($sessionId);
    }
    
    /**
     * Cierra la sesión actual
     */
    public function logout(): bool
    {
        return $this->delete();
    }
    
    /**
     * Cierra todas las sesiones de un usuario excepto la actual
     */
    public static function logoutOtherSessions(int $userId, string $currentSessionId): int
    {
        return static::where('usuario_id', $userId)
            ->where('id', '!=', $currentSessionId)
            ->update(['activa' => false]);
    }
    
    /**
     * Obtiene las sesiones inactivas (expiradas)
     */
    public static function getInactiveSessions()
    {
        return static::where('activa', false)
            ->orWhere('fecha_expiracion', '<', now())
            ->get();
    }
    
    /**
     * Limpia las sesiones inactivas
     */
    public static function cleanupInactiveSessions(): int
    {
        return static::where('activa', false)
            ->orWhere('fecha_expiracion', '<', now())
            ->delete();
    }
    
    /**
     * Obtiene estadísticas de sesiones
     */
    public static function getSessionStats(): array
    {
        $total = static::count();
        $active = static::where('activa', true)
            ->where(function($query) {
                $query->whereNull('fecha_expiracion')
                      ->orWhere('fecha_expiracion', '>', now());
            })
            ->count();
        $inactive = $total - $active;
        
        return [
            'total' => $total,
            'active' => $active,
            'inactive' => $inactive,
            'active_percentage' => $total > 0 ? round(($active / $total) * 100, 2) : 0,
            'inactive_percentage' => $total > 0 ? round(($inactive / $total) * 100, 2) : 0,
        ];
    }
    
    /**
     * Obtiene las sesiones agrupadas por usuario
     */
    public static function getSessionsByUser()
    {
        return static::select('usuario_id', \DB::raw('COUNT(*) as session_count'))
            ->with('usuario:id,nombre,email')
            ->groupBy('usuario_id')
            ->orderBy('session_count', 'desc')
            ->get();
    }
    
    /**
     * Verifica si la sesión ha expirado
     */
    public function isExpired(): bool
    {
        return !$this->activa || 
               ($this->fecha_expiracion && $this->fecha_expiracion < now());
    }
    
    /**
     * Obtiene información del dispositivo del usuario basada en el user_agent
     */
    public function getDeviceInfo(): array
    {
        $userAgent = $this->user_agent;
        $deviceInfo = [
            'browser' => 'Desconocido',
            'platform' => 'Desconocido',
            'is_mobile' => false,
            'is_tablet' => false,
            'is_desktop' => true
        ];
        
        // Detección de navegador
        if (preg_match('/MSIE|Trident/i', $userAgent)) {
            $deviceInfo['browser'] = 'Internet Explorer';
        } elseif (preg_match('/Firefox/i', $userAgent)) {
            $deviceInfo['browser'] = 'Mozilla Firefox';
        } elseif (preg_match('/Chrome/i', $userAgent)) {
            $deviceInfo['browser'] = 'Google Chrome';
        } elseif (preg_match('/Safari/i', $userAgent)) {
            $deviceInfo['browser'] = 'Safari';
        } elseif (preg_match('/Opera|OPR/i', $userAgent)) {
            $deviceInfo['browser'] = 'Opera';
        } elseif (preg_match('/Edge/i', $userAgent)) {
            $deviceInfo['browser'] = 'Microsoft Edge';
        }
        
        // Detección de sistema operativo
        if (preg_match('/Windows/i', $userAgent)) {
            $deviceInfo['platform'] = 'Windows';
        } elseif (preg_match('/Macintosh|Mac OS X/i', $userAgent)) {
            $deviceInfo['platform'] = 'macOS';
        } elseif (preg_match('/Linux/i', $userAgent)) {
            $deviceInfo['platform'] = 'Linux';
        } elseif (preg_match('/Android/i', $userAgent)) {
            $deviceInfo['platform'] = 'Android';
            $deviceInfo['is_mobile'] = true;
            $deviceInfo['is_desktop'] = false;
        } elseif (preg_match('/iPhone|iPad|iPod/i', $userAgent)) {
            $deviceInfo['platform'] = 'iOS';
            $deviceInfo['is_mobile'] = preg_match('/iPhone|iPod/i', $userAgent);
            $deviceInfo['is_tablet'] = preg_match('/iPad/i', $userAgent);
            $deviceInfo['is_desktop'] = false;
        }
        
        return $deviceInfo;
    }
}
