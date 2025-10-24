<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsTo;
use Carbon\Carbon;

/**
 * Modelo para los tokens de recuperación de contraseña
 * 
 * @property int $id
 * @property int $usuario_id
 * @property string $email
 * @property string $token
 * @property string $tipo
 * @property Carbon $expira_en
 * @property Carbon|null $usado_en
 * @property string|null $ip_solicitud
 * @property string|null $ip_uso
 * @property string|null $user_agent
 * @property-read User $usuario
 */
class TokenRecuperacion extends Model
{
    /**
     * Tipos de token disponibles
     */
    public const TIPO_RECUPERACION_PASSWORD = 'recuperacion_password';
    public const TIPO_VERIFICACION_EMAIL = 'verificacion_email';
    public const TIPO_ACTIVACION_CUENTA = 'activacion_cuenta';
    public const TIPO_CAMBIO_EMAIL = 'cambio_email';
    
    /**
     * Tiempo de expiración del token en minutos
     */
    public const EXPIRATION_MINUTES = 60;
    
    /**
     * Longitud del token
     */
    public const TOKEN_LENGTH = 64;
    
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'tokens_recuperacion';
    
    /**
     * @var string Clave primaria
     */
    protected string $primaryKey = 'id';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'usuario_id',
        'email',
        'token',
        'tipo',
        'expira_en',
        'usado_en',
        'ip_solicitud',
        'ip_uso',
        'user_agent',
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'id' => 'integer',
        'usuario_id' => 'integer',
        'expira_en' => 'datetime',
        'usado_en' => 'datetime',
    ];
    
    /**
     * @var array Atributos ocultos
     */
    protected array $hidden = [
        'token',
        'ip_solicitud',
        'ip_uso',
        'user_agent',
    ];
    
    /**
     * Obtiene el usuario asociado al token
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
    
    /**
     * Crea un nuevo token de recuperación
     */
    public static function crearToken(
        int $usuarioId, 
        string $email, 
        string $tipo = self::TIPO_RECUPERACION_PASSWORD,
        ?string $ipSolicitud = null,
        ?string $userAgent = null
    ): self {
        // Invalidar cualquier token existente para este email y tipo
        static::where('email', $email)
            ->where('tipo', $tipo)
            ->whereNull('usado_en')
            ->update(['usado_en' => now()]);
        
        $token = new static([
            'usuario_id' => $usuarioId,
            'email' => $email,
            'token' => bin2hex(random_bytes(32)),
            'tipo' => $tipo,
            'expira_en' => now()->addMinutes(self::EXPIRATION_MINUTES),
            'ip_solicitud' => $ipSolicitud,
            'user_agent' => $userAgent
        ]);
        
        $token->save();
        
        return $token;
    }
    
    /**
     * Busca un token válido por su valor
     */
    public static function buscarTokenValido(string $token): ?self
    {
        return static::where('token', $token)
            ->whereNull('usado_en')
            ->where('expira_en', '>', now())
            ->first();
    }
    
    /**
     * Marca el token como utilizado
     */
    public function marcarComoUsado(?string $ipUso = null): bool
    {
        $this->usado_en = now();
        $this->ip_uso = $ipUso;
        return $this->save();
    }
    
    /**
     * Verifica si el token ha expirado
     */
    public function haExpirado(): bool
    {
        return $this->expira_en < now();
    }
    
    /**
     * Verifica si el token es válido (no usado y no expirado)
     */
    public function esValido(): bool
    {
        return is_null($this->usado_en) && !$this->haExpirado();
    }
    
    /**
     * Obtiene el tiempo restante antes de que expire el token en minutos
     */
    public function tiempoRestante(): int
    {
        return max(0, now()->diffInMinutes($this->expira_en, false));
    }
    
    /**
     * Limpia los tokens expirados o ya utilizados
     */
    public static function limpiarTokensExpirados(): int
    {
        return static::whereNotNull('usado_en')
            ->orWhere('expira_en', '<', now())
            ->delete();
    }
    
    /**
     * Limpia todos los tokens de un usuario específico
     */
    public static function limpiarTokensDeUsuario(string $email): int
    {
        return static::where('email', $email)->delete();
    }
    
    /**
     * Verifica si un usuario ha solicitado demasiados tokens recientemente
     */
    public static function haSolicitadoDemasiadosTokens(string $email, string $tipo, int $maxIntentos = 3, int $minutos = 15): bool
    {
        $haceUnosMinutos = now()->subMinutes($minutos);
        
        $intentosRecientes = static::where('email', $email)
            ->where('tipo', $tipo)
            ->where('expira_en', '>=', $haceUnosMinutos)
            ->count();
            
        return $intentosRecientes >= $maxIntentos;
    }
    
    /**
     * Obtiene estadísticas de los tokens de recuperación
     */
    public static function obtenerEstadisticas(int $dias = 30): array
    {
        $fechaInicio = now()->subDays($dias);
        
        $total = static::where('expira_en', '>=', $fechaInicio)->count();
        $usados = static::where('expira_en', '>=', $fechaInicio)
            ->whereNotNull('usado_en')
            ->count();
        $expirados = static::where('expira_en', '>=', $fechaInicio)
            ->where('expira_en', '<', now())
            ->whereNull('usado_en')
            ->count();
        $disponibles = $total - $usados - $expirados;
        
        return [
            'total' => $total,
            'usados' => $usados,
            'expirados' => $expirados,
            'disponibles' => $disponibles,
            'tasa_uso' => $total > 0 ? round(($usados / $total) * 100, 2) : 0,
        ];
    }
    
    /**
     * Obtiene el historial de solicitudes de recuperación para un email
     */
    public static function obtenerHistorial(string $email, int $limite = 10)
    {
        return static::where('email', $email)
            ->orderBy('expira_en', 'desc')
            ->limit($limite)
            ->get();
    }
}
