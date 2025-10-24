<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsToMany;
use App\Models\Relations\HasMany;
use App\Models\Relations\BelongsTo;

/**
 * Modelo para la tabla de roles
 * 
 * @property int $id
 * @property string $nombre
 * @property string $codigo
 * @property string|null $descripcion
 * @property string $color
 * @property string|null $icono
 * @property int $nivel_jerarquico
 * @property bool $es_sistema
 * @property bool $activo
 * @property string $fecha_creacion
 * @property string $fecha_actualizacion
 * @property int|null $creado_por
 */
class Role extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'roles';
    
    /**
     * @var string Clave primaria
     */
    protected string $primaryKey = 'id';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'id',
        'nombre',
        'codigo',
        'descripcion',
        'color',
        'icono',
        'nivel_jerarquico',
        'es_sistema',
        'activo',
        'fecha_creacion',
        'fecha_actualizacion',
        'creado_por',
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'id' => 'integer',
        'nivel_jerarquico' => 'integer',
        'es_sistema' => 'boolean',
        'activo' => 'boolean',
        'fecha_creacion' => 'datetime',
        'fecha_actualizacion' => 'datetime',
        'creado_por' => 'integer',
    ];
    
    /**
     * Obtiene los permisos asociados al rol
     */
    public function permisos(): BelongsToMany
    {
        return $this->belongsToMany(
            Permiso::class,
            'rol_permisos',
            'rol_id',
            'permiso_id'
        );
    }
    
    /**
     * Obtiene los usuarios que tienen este rol
     */
    public function usuarios(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'usuario_roles',
            'rol_id',
            'usuario_id'
        );
    }
    
    /**
     * Obtiene las asignaciones de rol (relación directa)
     */
    public function usuarioRoles(): HasMany
    {
        return $this->hasMany(UsuarioRole::class, 'rol_id');
    }
    
    /**
     * Obtiene las asignaciones de permisos (relación directa)
     */
    public function rolPermisos(): HasMany
    {
        return $this->hasMany(RolPermiso::class, 'rol_id');
    }
    
    /**
     * Obtiene el usuario que creó este rol
     */
    public function creadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creado_por');
    }
    
    /**
     * Verifica si el rol tiene un permiso específico
     */
    public function hasPermission(string $permission): bool
    {
        return $this->permisos()->where('nombre', $permission)->exists();
    }
    
    /**
     * Asigna un permiso al rol
     */
    public function assignPermission($permission): void
    {
        if (is_string($permission)) {
            $permission = Permiso::where('nombre', $permission)->firstOrFail();
        }
        
        $this->permisos()->syncWithoutDetaching([$permission->id]);
    }
    
    /**
     * Revoca un permiso del rol
     */
    public function revokePermission($permission): void
    {
        if (is_string($permission)) {
            $permission = Permiso::where('nombre', $permission)->firstOrFail();
        }
        
        $this->permisos()->detach($permission->id);
    }
    
    /**
     * Sincroniza los permisos del rol
     */
    public function syncPermissions(array $permissions): void
    {
        $permissionIds = [];
        
        foreach ($permissions as $permission) {
            if (is_string($permission)) {
                $permission = Permiso::where('nombre', $permission)->firstOrFail();
            }
            $permissionIds[] = $permission->id;
        }
        
        $this->permisos()->sync($permissionIds);
    }
    
    /**
     * Busca un rol por su nombre
     */
    public static function findByName(string $name): ?self
    {
        return static::where('nombre', $name)->first();
    }
    
    /**
     * Crea un nuevo rol con los permisos especificados
     */
    public static function createWithPermissions(array $attributes, array $permissions = []): self
    {
        $role = static::create($attributes);
        
        if (!empty($permissions)) {
            $role->syncPermissions($permissions);
        }
        
        return $role;
    }
}