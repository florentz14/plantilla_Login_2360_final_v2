<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsTo;

/**
 * Modelo para la tabla de rol_permisos
 * 
 * @property int $rol_id
 * @property int $permiso_id
 * @property string $fecha_asignacion
 * @property int|null $asignado_por
 */
class RolPermiso extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'rol_permisos';
    
    /**
     * @var array Claves primarias compuestas
     */
    protected array $primaryKey = ['rol_id', 'permiso_id'];
    
    /**
     * @var bool Indica si la clave primaria es auto-incremental
     */
    protected bool $incrementing = false;
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'rol_id',
        'permiso_id',
        'asignado_por',
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'rol_id' => 'integer',
        'permiso_id' => 'integer',
        'fecha_asignacion' => 'datetime',
        'asignado_por' => 'integer',
    ];
    
    /**
     * Obtiene el rol asociado
     */
    public function rol(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'rol_id');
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
     * Asigna un permiso a un rol
     */
    public static function asignarPermiso(int $rolId, int $permisoId, ?int $asignadoPor = null): self
    {
        return static::create([
            'rol_id' => $rolId,
            'permiso_id' => $permisoId,
            'asignado_por' => $asignadoPor,
        ]);
    }
    
    /**
     * Revoca un permiso de un rol
     */
    public static function revocarPermiso(int $rolId, int $permisoId): bool
    {
        return static::where('rol_id', $rolId)
            ->where('permiso_id', $permisoId)
            ->delete() > 0;
    }
    
    /**
     * Verifica si un rol tiene un permiso específico
     */
    public static function tienePermiso(int $rolId, int $permisoId): bool
    {
        return static::where('rol_id', $rolId)
            ->where('permiso_id', $permisoId)
            ->exists();
    }
    
    /**
     * Obtiene todos los permisos de un rol
     */
    public static function permisosDelRol(int $rolId): array
    {
        return static::where('rol_id', $rolId)
            ->pluck('permiso_id')
            ->toArray();
    }
    
    /**
     * Sincroniza los permisos de un rol
     */
    public static function sincronizarPermisos(int $rolId, array $permisoIds, ?int $asignadoPor = null): void
    {
        // Eliminar permisos existentes
        static::where('rol_id', $rolId)->delete();
        
        // Agregar nuevos permisos
        foreach ($permisoIds as $permisoId) {
            static::asignarPermiso($rolId, $permisoId, $asignadoPor);
        }
    }
}
