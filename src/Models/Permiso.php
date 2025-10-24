<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsToMany;
use App\Models\Relations\HasMany;

/**
 * Modelo para la tabla de permisos
 * 
 * @property int $id
 * @property string $nombre
 * @property string $codigo
 * @property string|null $descripcion
 * @property string|null $modulo
 * @property string|null $categoria
 * @property string $tipo
 * @property string|null $recurso
 * @property bool $es_sistema
 * @property bool $activo
 * @property string $fecha_creacion
 * @property Role[] $roles
 */
class Permiso extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'permisos';
    
    /**
     * @var string Clave primaria
     */
    protected string $primaryKey = 'id';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'nombre',
        'codigo',
        'descripcion',
        'modulo',
        'categoria',
        'tipo',
        'recurso',
        'es_sistema',
        'activo',
        'fecha_creacion',
        'fecha_actualizacion',
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'id' => 'integer',
        'es_sistema' => 'boolean',
        'activo' => 'boolean',
        'fecha_creacion' => 'datetime',
    ];
    
    /**
     * @var array Atributos ocultos
     */
    protected array $hidden = [
        'pivot',
    ];
    
    /**
     * Obtiene los roles que tienen este permiso
     */
    /**
     * Obtiene los roles que tienen este permiso
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'rol_permisos', 'permiso_id', 'rol_id');
    }
    
    /**
     * Obtiene los usuarios que tienen este permiso directamente
     */
    /**
     * Obtiene los usuarios que tienen este permiso directamente
     */
    public function usuariosDirectos(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'usuario_permisos',
            'permiso_id',
            'usuario_id'
        );
    }
    
    /**
     * Obtiene las asignaciones de permiso directo (relación directa)
     */
    public function usuarioPermisos(): HasMany
    {
        return $this->hasMany(UsuarioPermiso::class, 'permiso_id');
    }
    
    /**
     * Obtiene las asignaciones de permiso a roles (relación directa)
     */
    public function rolPermisos(): HasMany
    {
        return $this->hasMany(RolPermiso::class, 'permiso_id');
    }
    
    /**
     * Busca un permiso por su nombre
     */
    public static function findByName(string $name): ?self
    {
        return static::where('nombre', $name)->first();
    }
    
    /**
     * Busca permisos por módulo
     */
    public static function getByModule(string $module): array
    {
        return static::where('modulo', $module)->get()->all();
    }
    
    /**
     * Obtiene todos los módulos de permisos únicos
     */
    public static function getModules(): array
    {
        return static::select('modulo')
            ->distinct()
            ->orderBy('modulo')
            ->pluck('modulo')
            ->toArray();
    }
    
    /**
     * Busca permisos por categoría
     */
    public static function getByCategory(string $category): array
    {
        return static::where('categoria', $category)->get()->all();
    }
    
    /**
     * Obtiene todas las categorías de permisos únicas
     */
    public static function getCategories(): array
    {
        return static::select('categoria')
            ->distinct()
            ->orderBy('categoria')
            ->pluck('categoria')
            ->toArray();
    }
    
    /**
     * Crea un nuevo permiso si no existe
     */
    public static function findOrCreate(
        string $name,
        string $description = '',
        string $module = 'General',
        string $category = 'General',
        string $type = 'leer'
    ): self {
        return static::firstOrCreate(
            ['nombre' => $name],
            [
                'descripcion' => $description,
                'modulo' => $module,
                'categoria' => $category,
                'tipo' => $type
            ]
        );
    }
    
    /**
     * Verifica si el permiso está asignado a un rol específico
     */
    public function isAssignedToRole(int $roleId): bool
    {
        return $this->roles()->where('id', $roleId)->exists();
    }
    
    /**
     * Obtiene los IDs de los roles que tienen este permiso
     */
    public function getRoleIds(): array
    {
        return $this->roles()->pluck('id')->toArray();
    }
}
