<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsTo;
use Carbon\Carbon;

/**
 * Modelo para la tabla pivote usuario_posiciones
 * 
 * @property int $id
 * @property int $usuario_id
 * @property int $posicion_id
 * @property string $fecha_asignacion
 * @property string|null $fecha_fin
 * @property bool $activo
 * @property-read User $usuario
 * @property-read Posicion $posicion
 */
class UsuarioPosicion extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'usuario_posiciones';
    
    /**
     * @var string Clave primaria
     */
    protected string $primaryKey = 'id';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'usuario_id',
        'posicion_id',
        'fecha_asignacion',
        'fecha_fin',
        'activo'
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'usuario_id' => 'integer',
        'posicion_id' => 'integer',
        'fecha_asignacion' => 'datetime',
        'fecha_fin' => 'datetime',
        'activo' => 'boolean'
    ];
    
    /**
     * Obtiene el usuario asociado
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
    
    /**
     * Obtiene la posición asociada
     */
    public function posicion(): BelongsTo
    {
        return $this->belongsTo(Posicion::class, 'posicion_id');
    }
    
    /**
     * Asigna una posición a un usuario
     */
    public static function asignar(
        int $usuarioId, 
        int $posicionId, 
        ?string $fechaAsignacion = null,
        ?string $fechaFin = null
    ): self {
        // Si ya existe la relación activa, actualizarla
        if ($relacion = static::where('usuario_id', $usuarioId)
            ->where('posicion_id', $posicionId)
            ->where('activo', true)
            ->first()) {
            $relacion->fecha_asignacion = $fechaAsignacion ?? now();
            $relacion->fecha_fin = $fechaFin;
            $relacion->save();
            
            return $relacion;
        }
        
        // Crear nueva relación
        return static::create([
            'usuario_id' => $usuarioId,
            'posicion_id' => $posicionId,
            'fecha_asignacion' => $fechaAsignacion ?? now(),
            'fecha_fin' => $fechaFin,
            'activo' => true
        ]);
    }
    
    /**
     * Quita una posición a un usuario
     */
    public static function quitar(int $usuarioId, int $posicionId): bool
    {
        return (bool) static::where('usuario_id', $usuarioId)
            ->where('posicion_id', $posicionId)
            ->where('activo', true)
            ->update(['activo' => false]);
    }
    
    /**
     * Verifica si la relación está activa
     */
    public function estaActiva(): bool
    {
        return $this->activo && 
               ($this->fecha_fin === null || Carbon::parse($this->fecha_fin)->isFuture());
    }
    
    /**
     * Obtiene las posiciones activas de un usuario
     */
    public static function getPosicionesActivas(int $usuarioId)
    {
        return static::where('usuario_id', $usuarioId)
            ->where('activo', true)
            ->where(function ($query) {
                $query->whereNull('fecha_fin')
                    ->orWhere('fecha_fin', '>', now());
            })
            ->with('posicion')
            ->get();
    }
    
    /**
     * Obtiene los usuarios que ocupan una posición específica
     */
    public static function getUsuariosEnPosicion(int $posicionId, bool $soloActivos = true)
    {
        $query = static::where('posicion_id', $posicionId)
            ->with('usuario');
            
        if ($soloActivos) {
            $query->where('activo', true)
                  ->where(function ($q) {
                      $q->whereNull('fecha_fin')
                        ->orWhere('fecha_fin', '>', now());
                  });
        }
        
        return $query->get();
    }
    
    /**
     * Finaliza la relación estableciendo una fecha de fin
     */
    public function finalizar(string $fechaFin = null): bool
    {
        $this->fecha_fin = $fechaFin ?? now();
        $this->activo = false;
        return $this->save();
    }
    
    /**
     * Reactiva una relación finalizada
     */
    public function reactivar(): bool
    {
        $this->fecha_fin = null;
        $this->activo = true;
        return $this->save();
    }
}
