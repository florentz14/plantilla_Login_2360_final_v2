<?php

declare(strict_types=1);

namespace App\Models;

use App\Http\Support\Collection;

/**
 * Modelo para manejar los permisos del sistema
 */
class Permission extends Model
{
    protected string $table = 'permisos';
    
    protected array $fillable = [
        'nombre',
        'descripcion',
        'modulo',
        'activo'
    ];
    
    protected array $casts = [
        'activo' => 'boolean'
    ];
    
    /**
     * Relación con roles (many-to-many)
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'rol_permisos', 'permiso_id', 'rol_id');
    }
    
    /**
     * Obtener permisos activos
     */
    public static function active()
    {
        return static::where('activo', '=', true);
    }
    
    /**
     * Obtener permisos por módulo
     */
    public static function byModule(string $module)
    {
        return static::where('modulo', '=', $module);
    }
    
    /**
     * Verificar si el permiso está activo
     */
    public function isActive(): bool
    {
        return $this->activo;
    }
    
    /**
     * Obtener nombre formateado
     */
    public function getFormattedName(): string
    {
        return ucfirst(str_replace(['.', '_'], [' ', ' '], $this->nombre));
    }
}
