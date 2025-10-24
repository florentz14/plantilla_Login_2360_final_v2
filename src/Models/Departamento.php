<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\HasMany;
use App\Models\Relations\BelongsTo;

/**
 * Modelo para la tabla de departamentos
 * 
 * @property int $id
 * @property string $nombre
 * @property string $codigo
 * @property string|null $descripcion
 * @property bool $activo
 * @property int|null $responsable_id
 * @property string $fecha_creacion
 * @property string $fecha_actualizacion
 * @property-read User[] $miembros
 * @property-read User|null $responsable
 */
class Departamento extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'departamentos';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'nombre',
        'codigo',
        'descripcion',
        'activo',
        'responsable_id'
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'responsable_id' => 'int',
        'activo' => 'bool',
        'fecha_creacion' => 'datetime',
        'fecha_actualizacion' => 'datetime'
    ];
    
    /**
     * Obtiene los usuarios que pertenecen a este departamento
     */
    public function miembros(): HasMany
    {
        return $this->hasMany(User::class, 'departamento_id');
    }
    
    /**
     * Obtiene el responsable del departamento
     */
    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }
    
    /**
     * Obtiene las posiciones del departamento
     */
    public function posiciones(): HasMany
    {
        return $this->hasMany(Posicion::class, 'departamento_id');
    }
    
    /**
     * Obtiene todos los departamentos activos
     */
    public static function activos()
    {
        return self::where('activo', true)
            ->orderBy('nombre')
            ->get();
    }
    
    /**
     * Obtiene los departamentos con el conteo de miembros
     */
    public static function withMiembrosCount()
    {
        return self::select('departamentos.*')
            ->selectRaw('COUNT(users.id) as miembros_count')
            ->leftJoin('users', 'departamentos.id', '=', 'users.departamento_id')
            ->groupBy('departamentos.id')
            ->orderBy('departamentos.nombre')
            ->get();
    }
    
    /**
     * Asigna un nuevo responsable al departamento
     */
    public function asignarResponsable(?User $user): bool
    {
        $this->responsable_id = $user ? $user->id : null;
        return $this->save();
    }
    
    /**
     * Verifica si el departamento tiene miembros
     */
    public function tieneMiembros(): bool
    {
        return $this->miembros()->count() > 0;
    }
    
    /**
     * Desactiva el departamento
     */
    public function desactivar(): bool
    {
        if ($this->tieneMiembros()) {
            return false;
        }
        
        $this->activo = false;
        return $this->save();
    }
    
    /**
     * Busca departamentos por nombre o código
     */
    public static function buscar(string $termino)
    {
        return self::where('nombre', 'LIKE', "%{$termino}%")
            ->orWhere('codigo', 'LIKE', "%{$termino}%")
            ->orderBy('nombre')
            ->get();
    }
    
    /**
     * Obtiene estadísticas del departamento
     */
    public function estadisticas(): array
    {
        return [
            'total_miembros' => $this->miembros()->count(),
            'activos' => $this->miembros()->where('activo', true)->count(),
            'inactivos' => $this->miembros()->where('activo', false)->count(),
            'ultimos_miembros' => $this->miembros()
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get()
        ];
    }
}
