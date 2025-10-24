<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsTo;

/**
 * Modelo para la tabla de auditoría
 * 
 * @property int $id
 * @property int|null $usuario_id
 * @property string $accion
 * @property string|null $tabla_afectada
 * @property int|null $registro_id
 * @property array|null $valores_anteriores
 * @property array|null $valores_nuevos
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property string $fecha_accion
 * @property User|null $usuario
 */
class Auditoria extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'auditoria';
    
    /**
     * @var string Clave primaria
     */
    protected string $primaryKey = 'id';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'usuario_id',
        'accion',
        'tabla_afectada',
        'registro_id',
        'valores_anteriores',
        'valores_nuevos',
        'ip_address',
        'user_agent',
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'id' => 'integer',
        'usuario_id' => 'integer',
        'registro_id' => 'integer',
        'valores_anteriores' => 'json',
        'valores_nuevos' => 'json',
        'fecha_accion' => 'datetime',
    ];
    
    /**
     * @var array Atributos ocultos
     */
    protected array $hidden = [
        'user_agent',
    ];
    
    /**
     * Obtiene el usuario que realizó la acción
     */
    /**
     * Obtiene el usuario que realizó la acción
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
    
    /**
     * Registra una nueva acción en la auditoría
     */
    public static function registrar(
        ?int $usuarioId,
        string $accion,
        ?string $tablaAfectada = null,
        ?int $registroId = null,
        ?array $valoresAnteriores = null,
        ?array $valoresNuevos = null
    ): self {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Desconocido';
        
        return static::create([
            'usuario_id' => $usuarioId,
            'accion' => $accion,
            'tabla_afectada' => $tablaAfectada,
            'registro_id' => $registroId,
            'valores_anteriores' => $valoresAnteriores ? json_encode($valoresAnteriores) : null,
            'valores_nuevos' => $valoresNuevos ? json_encode($valoresNuevos) : null,
            'ip_address' => $ip,
            'user_agent' => $userAgent,
        ]);
    }
    
    /**
     * Obtiene el nombre legible de la acción
     */
    public function getAccionLegibleAttribute(): string
    {
        return self::ACCIONES[$this->accion] ?? $this->accion;
    }
    
    /**
     * Obtiene los registros de auditoría para una tabla específica
     */
    public static function paraTabla(string $tabla, int $registroId)
    {
        return static::where('tabla_afectada', $tabla)
            ->where('registro_id', $registroId)
            ->orderBy('fecha_accion', 'desc')
            ->get();
    }
    
    /**
     * Obtiene los registros de auditoría para un usuario específico
     */
    public static function paraUsuario(int $usuarioId, int $limite = 50)
    {
        return static::where('usuario_id', $usuarioId)
            ->orderBy('fecha_accion', 'desc')
            ->limit($limite)
            ->get();
    }
    
    /**
     * Obtiene los registros de auditoría por tipo de acción
     */
    public static function porAccion(string $accion, int $limite = 50)
    {
        return static::where('accion', $accion)
            ->orderBy('fecha_accion', 'desc')
            ->limit($limite)
            ->get();
    }
    
    /**
     * Obtiene un resumen de las acciones recientes
     */
    public static function resumenReciente(int $dias = 7): array
    {
        $fecha = now()->subDays($dias);
        
        return static::selectRaw('accion, COUNT(*) as total')
            ->where('fecha_accion', '>=', $fecha)
            ->groupBy('accion')
            ->pluck('total', 'accion')
            ->toArray();
    }
}