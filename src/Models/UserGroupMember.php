<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsTo;

/**
 * Modelo para la tabla pivote user_group_members
 * 
 * @property int $id
 * @property int $user_id
 * @property int $group_id
 * @property string $fecha_agregado
 * @property int|null $agregado_por
 * @property bool $activo
 * @property array|null $metadata
 * @property User $usuario
 * @property UserGroup $grupo
 * @property User|null $agregadoPor
 */
class UserGroupMember extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'user_group_members';
    
    /**
     * @var string Clave primaria
     */
    protected string $primaryKey = 'id';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'user_id',
        'group_id',
        'fecha_agregado',
        'agregado_por',
        'activo',
        'metadata',
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'fecha_agregado' => 'datetime',
        'agregado_por' => 'integer',
        'activo' => 'boolean',
        'metadata' => 'array',
    ];
    
    /**
     * Obtiene el usuario asociado
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    /**
     * Obtiene el grupo asociado
     */
    public function grupo(): BelongsTo
    {
        return $this->belongsTo(UserGroup::class, 'group_id');
    }
    
    /**
     * Obtiene el usuario que agregó al grupo
     */
    public function agregadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agregado_por');
    }
    
    /**
     * Agrega un usuario a un grupo
     */
    public static function agregarUsuario(
        int $userId, 
        int $groupId, 
        ?int $agregadoPor = null,
        ?array $metadata = null
    ): self {
        return self::create([
            'user_id' => $userId,
            'group_id' => $groupId,
            'agregado_por' => $agregadoPor,
            'fecha_agregado' => now(),
            'activo' => true,
            'metadata' => $metadata
        ]);
    }
    
    /**
     * Remueve un usuario de un grupo
     */
    public static function removerUsuario(int $userId, int $groupId): bool
    {
        return self::where('user_id', $userId)
            ->where('group_id', $groupId)
            ->delete() > 0;
    }
    
    /**
     * Verifica si un usuario está en un grupo
     */
    public static function usuarioEnGrupo(int $userId, int $groupId): bool
    {
        return self::where('user_id', $userId)
            ->where('group_id', $groupId)
            ->where('activo', true)
            ->exists();
    }
    
    /**
     * Obtiene todos los grupos de un usuario
     */
    public static function gruposDeUsuario(int $userId)
    {
        return self::where('user_id', $userId)
            ->where('activo', true)
            ->with('grupo')
            ->get();
    }
    
    /**
     * Obtiene todos los usuarios de un grupo
     */
    public static function usuariosDeGrupo(int $groupId)
    {
        return self::where('group_id', $groupId)
            ->where('activo', true)
            ->with('usuario')
            ->get();
    }
}
