<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsTo;

/**
 * Modelo para el registro de intentos de inicio de sesión
 * 
 * @property int $id
 * @property string $email
 * @property string $ip_address
 * @property string|null $user_agent
 * @property bool $exitoso
 * @property string|null $razon_falla
 * @property string|null $codigo_2fa
 * @property string $fecha_intento
 */
class IntentoLogin extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'intentos_login';
    
    /**
     * @var bool Indica si el modelo tiene timestamps
     */
    public bool $timestamps = false;
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'email',
        'ip_address',
        'user_agent',
        'exitoso',
        'razon_falla',
        'codigo_2fa'
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'exitoso' => 'boolean',
        'fecha_intento' => 'datetime',
    ];
    
    // Posibles razones de falla
    public const RAZON_CREDENCIALES_INVALIDAS = 'credenciales_invalidas';
    public const RAZON_CUENTA_BLOQUEADA = 'cuenta_bloqueada';
    public const RAZON_CUENTA_INACTIVA = 'cuenta_inactiva';
    public const RAZON_EMAIL_NO_VERIFICADO = 'email_no_verificado';
    public const RAZON_2FA_REQUERIDO = '2fa_requerido';
    public const RAZON_LIMITE_INTENTOS = 'limite_intentos';
    
    
    /**
     * Registra un nuevo intento de inicio de sesión
     */
    public static function registrar(
        string $email, 
        bool $exitoso, 
        string $ipAddress, 
        ?string $userAgent = null, 
        ?string $razonFalla = null, 
        ?string $codigo2fa = null
    ): self {
        return static::create([
            'email' => $email,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'exitoso' => $exitoso,
            'razon_falla' => $exitoso ? null : $razonFalla,
            'codigo_2fa' => $codigo2fa
        ]);
    }
    
    /**
     * Registra un intento de inicio de sesión exitoso
     */
    public static function registrarExitoso(
        string $email, 
        string $ipAddress, 
        ?string $userAgent = null
    ): self {
        return static::registrar(
            $email,
            true,
            $ipAddress,
            $userAgent
        );
    }
    
    /**
     * Registra un intento de inicio de sesión fallido
     */
    public static function registrarFallido(
        string $email, 
        string $ipAddress, 
        ?string $userAgent = null, 
        string $razonFalla = self::RAZON_CREDENCIALES_INVALIDAS,
        ?string $codigo2fa = null
    ): self {
        return static::registrar(
            $email,
            false,
            $ipAddress,
            $userAgent,
            $razonFalla,
            $codigo2fa
        );
    }
    
    /**
     * Obtiene el número de intentos fallidos para una dirección IP en las últimas horas
     */
    public static function obtenerIntentosRecientesPorIp(string $ipAddress, int $horas = 1): int
    {
        return static::where('ip_address', $ipAddress)
            ->where('fecha_intento', '>=', now()->subHours($horas))
            ->where('exitoso', false)
            ->count();
    }
    
    /**
     * Obtiene el número de intentos fallidos para un correo electrónico en las últimas horas
     */
    public static function obtenerIntentosRecientesPorEmail(string $email, int $horas = 1): int
    {
        return static::where('email', $email)
            ->where('fecha_intento', '>=', now()->subHours($horas))
            ->where('exitoso', false)
            ->count();
    }
    
    /**
     * Limpia los registros de intentos antiguos
     */
    public static function limpiarRegistrosAntiguos(int $dias = 30): int
    {
        $fechaLimite = now()->subDays($dias);
        return static::where('fecha_intento', '<', $fechaLimite)->delete();
    }
    
    /**
     * Obtiene las direcciones IP sospechosas con múltiples intentos fallidos
     */
    public static function obtenerIpsSospechosas(int $intentosMinimos = 5, int $horas = 1): array
    {
        return static::select('ip_address')
            ->selectRaw('COUNT(*) as total_intentos')
            ->where('fecha_intento', '>=', now()->subHours($horas))
            ->where('exitoso', false)
            ->groupBy('ip_address')
            ->having('total_intentos', '>=', $intentosMinimos)
            ->orderBy('total_intentos', 'desc')
            ->get()
            ->toArray();
    }
    
    /**
     * Verifica si una IP está bloqueada por exceso de intentos fallidos
     */
    public static function ipEstaBloqueada(string $ipAddress, int $intentosMaximos = 5, int $horas = 1): bool
    {
        $intentos = static::obtenerIntentosRecientesPorIp($ipAddress, $horas);
        return $intentos >= $intentosMaximos;
    }
    
    /**
     * Obtiene estadísticas de inicio de sesión
     */
    public static function obtenerEstadisticas(int $dias = 30): array
    {
        $fechaInicio = now()->subDays($dias);
        
        $total = static::where('fecha_intento', '>=', $fechaInicio)->count();
        $exitosos = static::where('fecha_intento', '>=', $fechaInicio)
            ->where('exitoso', true)
            ->count();
        $fallidos = $total - $exitosos;
        
        return [
            'total' => $total,
            'exitosos' => $exitosos,
            'fallidos' => $fallidos,
            'tasa_exito' => $total > 0 ? round(($exitosos / $total) * 100, 2) : 0,
            'por_razon' => static::obtenerEstadisticasPorRazon($fechaInicio)
        ];
    }
    
    /**
     * Obtiene estadísticas de fallos por razón
     */
    protected static function obtenerEstadisticasPorRazon($fechaInicio): array
    {
        $resultados = static::select('razon_falla')
            ->selectRaw('COUNT(*) as total')
            ->where('fecha_intento', '>=', $fechaInicio)
            ->where('exitoso', false)
            ->whereNotNull('razon_falla')
            ->groupBy('razon_falla')
            ->get();
            
        $totalFallos = $resultados->sum('total');
        
        return $resultados->mapWithKeys(function ($item) use ($totalFallos) {
            $porcentaje = $totalFallos > 0 ? round(($item->total / $totalFallos) * 100, 2) : 0;
            return [$item->razon_falla => [
                'total' => $item->total,
                'porcentaje' => $porcentaje
            ]];
        })->toArray();
    }
}
