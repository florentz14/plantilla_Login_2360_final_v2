<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsToMany;
use App\Models\Relations\HasMany;
use App\Models\Relations\BelongsTo;

/**
 * Modelo para la tabla de grupos de usuarios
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
 * @property-read User[] $usuarios
 * @property-read User|null $creadoPor
 */
class UserGroup extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'user_groups';
    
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
     * Obtiene los usuarios que pertenecen a este grupo
     */
    public function usuarios(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'user_group_members',
            'group_id',
            'user_id'
        );
    }
    
    /**
     * Obtiene el usuario que creó este grupo
     */
    public function creadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creado_por');
    }
    
    /**
     * Obtiene todos los grupos activos
     */
    public static function activos()
    {
        return self::where('activo', true)
            ->orderBy('nivel_jerarquico', 'desc')
            ->orderBy('nombre')
            ->get();
    }
    
    /**
     * Obtiene los grupos con el conteo de usuarios
     */
    public static function withUsuariosCount()
    {
        return self::withCount('usuarios')
            ->orderBy('nivel_jerarquico', 'desc')
            ->orderBy('nombre')
            ->get();
    }
    
    /**
     * Verifica si un usuario pertenece a este grupo
     */
    public function tieneUsuario(int $userId): bool
    {
        return $this->usuarios()->where('user_id', $userId)->exists();
    }
    
    /**
     * Agrega un usuario al grupo
     */
    public function agregarUsuario(int $userId, ?int $agregadoPor = null): bool
    {
        if ($this->tieneUsuario($userId)) {
            return false;
        }
        
        return $this->usuarios()->attach($userId, [
            'agregado_por' => $agregadoPor,
            'fecha_agregado' => now()
        ]);
    }
    
    /**
     * Remueve un usuario del grupo
     */
    public function removerUsuario(int $userId): bool
    {
        return $this->usuarios()->detach($userId);
    }
    
    /**
     * Obtiene el nivel jerárquico del grupo
     */
    public function getNivelJerarquico(): int
    {
        return $this->nivel_jerarquico;
    }
    
    /**
     * Verifica si es un grupo del sistema
     */
    public function esSistema(): bool
    {
        return $this->es_sistema;
    }
    
    /**
     * Obtiene el nombre completo del grupo con su nivel
     */
    public function getNombreCompleto(): string
    {
        return "{$this->nombre} (Nivel {$this->nivel_jerarquico})";
    }
}
