<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\HasMany;
use App\Models\Relations\BelongsToMany;
use App\Models\Relations\BelongsTo;

/**
 * Modelo para la tabla de posiciones/puestos de trabajo
 * 
 * @property int $id
 * @property int $departamento_id
 * @property string $nombre
 * @property string $codigo
 * @property string|null $descripcion
 * @property int $nivel
 * @property bool $activo
 * @property string $fecha_creacion
 * @property string $fecha_actualizacion
 * @property-read Departamento|null $departamento
 * @property-read User[] $usuarios
 */
class Posicion extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'posiciones';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'departamento_id',
        'nombre',
        'codigo',
        'descripcion',
        'nivel',
        'activo'
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'departamento_id' => 'int',
        'nivel' => 'int',
        'activo' => 'bool',
        'fecha_creacion' => 'datetime',
        'fecha_actualizacion' => 'datetime'
    ];
    
    /**
     * Obtiene el departamento al que pertenece la posición
     */
    public function departamento(): BelongsTo
    {
        return $this->belongsTo(Departamento::class, 'departamento_id');
    }
    
    /**
     * Obtiene los usuarios que ocupan esta posición
     */
    public function usuarios(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'usuario_posiciones',
            'posicion_id',
            'usuario_id'
        );
    }
    
    /**
     * Obtiene las asignaciones de posición (relación directa)
     */
    public function usuarioPosiciones(): HasMany
    {
        return $this->hasMany(UsuarioPosicion::class, 'posicion_id');
    }
    
    /**
     * Obtiene todas las posiciones activas
     */
    public static function activas()
    {
        return self::where('activo', true)
            ->orderBy('nombre')
            ->get();
    }
    
    /**
     * Obtiene las posiciones con el conteo de usuarios
     */
    public static function withUsuariosCount()
    {
        return self::select('posiciones.*')
            ->selectRaw('COUNT(usuario_posiciones.usuario_id) as usuarios_count')
            ->leftJoin('usuario_posiciones', 'posiciones.id', '=', 'usuario_posiciones.posicion_id')
            ->where('usuario_posiciones.activo', true)
            ->groupBy('posiciones.id')
            ->orderBy('posiciones.nombre')
            ->get();
    }
    
    /**
     * Asigna un usuario a esta posición
     */
    public function asignarUsuario(User $usuario): bool
    {
        return $this->usuarios()->syncWithoutDetaching([$usuario->id]);
    }
    
    /**
     * Desasigna un usuario de esta posición
     */
    public function desasignarUsuario(User $usuario): bool
    {
        return $this->usuarios()->detach($usuario->id);
    }
    
    /**
     * Desactiva la posición
     */
    public function desactivar(): bool
    {
        if ($this->usuarios()->where('usuario_posiciones.activo', true)->count() > 0) {
            return false;
        }
        
        $this->activo = false;
        return $this->save();
    }
    
    /**
     * Busca posiciones por nombre o código
     */
    public static function buscar(string $termino)
    {
        return self::where('nombre', 'LIKE', "%{$termino}%")
            ->orWhere('codigo', 'LIKE', "%{$termino}%")
            ->orderBy('nombre')
            ->get();
    }
    
    /**
     * Obtiene estadísticas de la posición
     */
    public function estadisticas(): array
    {
        return [
            'total_usuarios' => $this->usuarios()->count(),
            'usuarios_activos' => $this->usuarios()->where('usuario_posiciones.activo', true)->count(),
            'nivel' => $this->nivel,
            'departamento' => $this->departamento->nombre ?? 'Sin departamento'
        ];
    }
}
