<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsTo;

/**
 * Modelo para la tabla pivote usuario_permisos
 * 
 * @property int $id
 * @property int $usuario_id
 * @property int $permiso_id
 * @property string $tipo_asignacion
 * @property string $fecha_asignacion
 * @property string|null $fecha_expiracion
 * @property int|null $asignado_por
 * @property string|null $motivo
 * @property bool $activo
 * @property User $usuario
 * @property Permiso $permiso
 * @property User|null $asignadoPor
 */
class UsuarioPermiso extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'usuario_permisos';
    
    /**
     * Tipos de asignación
     */
    public const TIPO_CONCEDER = 'conceder';
    public const TIPO_DENEGAR = 'denegar';
    
    /**
     * @var string Clave primaria
     */
    protected string $primaryKey = 'id';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'usuario_id',
        'permiso_id',
        'tipo_asignacion',
        'fecha_expiracion',
        'asignado_por',
        'motivo',
        'activo',
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'fecha_asignacion' => 'datetime',
        'fecha_expiracion' => 'datetime',
        'asignado_por' => 'integer',
        'activo' => 'boolean',
    ];
    
    /**
     * Obtiene el usuario asociado
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
    
    /**
     * Obtiene el permiso asociado
     */
    public function permiso(): BelongsTo
    {
        return $this->belongsTo(Permiso::class, 'permiso_id');
    }
    
    /**
     * Obtiene el usuario que asignó el permiso
     */
    public function asignadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'asignado_por');
    }
    
    /**
     * Asigna un permiso directo a un usuario
     */
    public static function asignarPermiso(
        int $usuarioId, 
        $permiso, 
        string $tipo = self::TIPO_CONCEDER,
        ?int $asignadoPor = null,
        ?string $motivo = null,
        ?\DateTimeInterface $fechaExpiracion = null
    ): self {
        $permisoId = is_numeric($permiso) ? $permiso : $permiso->id;
        
        return static::create([
            'usuario_id' => $usuarioId,
            'permiso_id' => $permisoId,
            'tipo_asignacion' => $tipo,
            'asignado_por' => $asignadoPor,
            'motivo' => $motivo,
            'fecha_expiracion' => $fechaExpiracion,
            'activo' => true,
        ]);
    }
    
    /**
     * Revoca un permiso directo a un usuario
     */
    public static function revocarPermiso(int $usuarioId, $permiso): bool
    {
        $permisoId = is_numeric($permiso) ? $permiso : $permiso->id;
        
        return (bool) static::where('usuario_id', $usuarioId)
            ->where('permiso_id', $permisoId)
            ->where('activo', true)
            ->update(['activo' => false]);
    }
    
    /**
     * Verifica si un usuario tiene un permiso directo
     */
    public static function tienePermiso(int $usuarioId, $permiso): bool
    {
        $permisoId = is_numeric($permiso) ? $permiso : $permiso->id;
        
        return static::where('usuario_id', $usuarioId)
            ->where('permiso_id', $permisoId)
            ->where('activo', true)
            ->where('tipo_asignacion', self::TIPO_CONCEDER)
            ->where(function($query) {
                $query->whereNull('fecha_expiracion')
                      ->orWhere('fecha_expiracion', '>', now());
            })
            ->exists();
    }
    
    /**
     * Sincroniza los permisos directos de un usuario
     */
    public static function sincronizarPermisos(int $usuarioId, array $permisosIds, ?int $asignadoPor = null): void
    {
        $existentes = static::where('usuario_id', $usuarioId)
            ->where('activo', true)
            ->where('tipo_asignacion', self::TIPO_CONCEDER)
            ->pluck('permiso_id')
            ->toArray();
        
        // Agregar nuevos permisos
        $nuevos = array_diff($permisosIds, $existentes);
        foreach ($nuevos as $permisoId) {
            static::asignarPermiso($usuarioId, $permisoId, self::TIPO_CONCEDER, $asignadoPor);
        }
        
        // Desactivar permisos que ya no están
        $eliminar = array_diff($existentes, $permisosIds);
        if (!empty($eliminar)) {
            static::where('usuario_id', $usuarioId)
                ->whereIn('permiso_id', $eliminar)
                ->where('activo', true)
                ->update(['activo' => false]);
        }
    }
    
    /**
     * Obtiene todos los IDs de permisos directos de un usuario
     */
    public static function obtenerPermisosIds(int $usuarioId): array
    {
        return static::where('usuario_id', $usuarioId)
            ->where('activo', true)
            ->where('tipo_asignacion', self::TIPO_CONCEDER)
            ->where(function($query) {
                $query->whereNull('fecha_expiracion')
                      ->orWhere('fecha_expiracion', '>', now());
            })
            ->pluck('permiso_id')
            ->toArray();
    }
}