<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsTo;

/**
 * Modelo para la tabla pivote usuario_roles
 * 
 * @property int $id
 * @property int $usuario_id
 * @property int $rol_id
 * @property string $fecha_asignacion
 * @property string|null $fecha_expiracion
 * @property int|null $asignado_por
 * @property bool $activo
 * @property array|null $metadata
 * @property User $usuario
 * @property Role $rol
 * @property User|null $asignadoPor
 */
class UsuarioRole extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'usuario_roles';
    
    /**
     * @var string Clave primaria
     */
    protected string $primaryKey = 'id';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'usuario_id',
        'rol_id',
        'fecha_asignacion',
        'fecha_expiracion',
        'asignado_por',
        'activo',
        'metadata',
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'fecha_asignacion' => 'datetime',
        'fecha_expiracion' => 'datetime',
        'asignado_por' => 'integer',
        'activo' => 'boolean',
        'metadata' => 'array',
    ];
    
    /**
     * Obtiene el usuario asociado
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
    
    /**
     * Obtiene el rol asociado
     */
    public function rol(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'rol_id');
    }
    
    /**
     * Obtiene el usuario que asignó el rol
     */
    public function asignadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'asignado_por');
    }
    
    /**
     * Asigna un rol a un usuario
     */
    public static function asignarRol(
        int $usuarioId, 
        int $rolId, 
        ?int $asignadoPor = null,
        ?\DateTimeInterface $fechaExpiracion = null,
        ?array $metadata = null
    ): self {
        return static::create([
            'usuario_id' => $usuarioId,
            'rol_id' => $rolId,
            'fecha_asignacion' => now(),
            'fecha_expiracion' => $fechaExpiracion,
            'asignado_por' => $asignadoPor,
            'activo' => true,
            'metadata' => $metadata,
        ]);
    }
    
    /**
     * Revoca un rol a un usuario
     */
    public static function revocarRol(int $usuarioId, int $rolId): bool
    {
        return (bool) static::where('usuario_id', $usuarioId)
            ->where('rol_id', $rolId)
            ->where('activo', true)
            ->update(['activo' => false]);
    }
    
    /**
     * Verifica si un usuario tiene un rol específico
     */
    public static function tieneRol(int $usuarioId, int $rolId): bool
    {
        return static::where('usuario_id', $usuarioId)
            ->where('rol_id', $rolId)
            ->where('activo', true)
            ->where(function($query) {
                $query->whereNull('fecha_expiracion')
                      ->orWhere('fecha_expiracion', '>', now());
            })
            ->exists();
    }
    
    /**
     * Sincroniza los roles de un usuario
     */
    public static function sincronizarRoles(int $usuarioId, array $rolesIds, ?int $asignadoPor = null): void
    {
        $existentes = static::where('usuario_id', $usuarioId)
            ->where('activo', true)
            ->pluck('rol_id')
            ->toArray();
        
        // Agregar nuevos roles
        $nuevos = array_diff($rolesIds, $existentes);
        foreach ($nuevos as $rolId) {
            static::asignarRol($usuarioId, $rolId, $asignadoPor);
        }
        
        // Desactivar roles que ya no están
        $eliminar = array_diff($existentes, $rolesIds);
        if (!empty($eliminar)) {
            static::where('usuario_id', $usuarioId)
                ->whereIn('rol_id', $eliminar)
                ->where('activo', true)
                ->update(['activo' => false]);
        }
    }
}
