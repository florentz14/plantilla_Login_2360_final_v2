<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsTo;

/**
 * Modelo para la tabla de direcciones de usuario
 * 
 * @property int $id
 * @property int $usuario_id
 * @property string $tipo
 * @property string|null $etiqueta
 * @property string $calle
 * @property string|null $colonia
 * @property string $ciudad
 * @property string $estado
 * @property string|null $codigo_postal
 * @property string $pais
 * @property string|null $referencias
 * @property float|null $coordenadas_lat
 * @property float|null $coordenadas_lng
 * @property bool $es_principal
 * @property bool $activa
 * @property string $fecha_creacion
 * @property string $fecha_actualizacion
 * @property int|null $creado_por
 * @property int|null $actualizado_por
 * @property User $usuario
 */
class Direccion extends Model
{
    /**
     * Tipos de dirección permitidos
     */
    public const TIPO_PRINCIPAL = 'principal';
    public const TIPO_TRABAJO = 'trabajo';
    public const TIPO_FACTURACION = 'facturacion';
    public const TIPO_ENVIO = 'envio';
    public const TIPO_OTRO = 'otro';
    
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'usuarios_direcciones';
    
    /**
     * @var string Clave primaria
     */
    protected string $primaryKey = 'id';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'usuario_id',
        'tipo',
        'etiqueta',
        'calle',
        'colonia',
        'ciudad',
        'estado',
        'codigo_postal',
        'pais',
        'referencias',
        'coordenadas_lat',
        'coordenadas_lng',
        'es_principal',
        'activa',
        'creado_por',
        'actualizado_por',
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'id' => 'integer',
        'usuario_id' => 'integer',
        'coordenadas_lat' => 'float',
        'coordenadas_lng' => 'float',
        'es_principal' => 'boolean',
        'activa' => 'boolean',
        'fecha_creacion' => 'datetime',
        'fecha_actualizacion' => 'datetime',
        'creado_por' => 'integer',
        'actualizado_por' => 'integer',
    ];
    
    /**
     * @var array Validación de reglas
     */
    public static array $rules = [
        'usuario_id' => 'required|exists:usuarios,id',
        'tipo' => 'required|in:principal,trabajo,facturacion,envio,otro',
        'etiqueta' => 'nullable|string|max:50',
        'calle' => 'required|string|max:200',
        'colonia' => 'nullable|string|max:100',
        'ciudad' => 'required|string|max:100',
        'estado' => 'required|string|max:100',
        'codigo_postal' => 'nullable|string|max:10',
        'pais' => 'required|string|max:3',
        'referencias' => 'nullable|string',
        'coordenadas_lat' => 'nullable|numeric|between:-90,90',
        'coordenadas_lng' => 'nullable|numeric|between:-180,180',
        'es_principal' => 'sometimes|boolean',
        'activa' => 'sometimes|boolean',
    ];
    
    /**
     * Obtiene el usuario asociado a la dirección
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
    
    /**
     * Marca esta dirección como la principal
     */
    public function marcarComoPrincipal(): bool
    {
        // Primero, quitar cualquier otra dirección principal
        static::where('usuario_id', $this->usuario_id)
            ->where('id', '!=', $this->id)
            ->update(['es_principal' => false]);
        
        // Luego marcar esta como principal
        $this->es_principal = true;
        return $this->save();
    }
    
    /**
     * Obtiene la dirección principal de un usuario
     */
    public static function obtenerPrincipal(int $usuarioId): ?self
    {
        return static::where('usuario_id', $usuarioId)
            ->where('es_principal', true)
            ->first();
    }
    
    /**
     * Obtiene todas las direcciones de un usuario
     */
    public static function obtenerPorUsuario(int $usuarioId, bool $soloPrincipales = false)
    {
        $query = static::where('usuario_id', $usuarioId);
        
        if ($soloPrincipales) {
            $query->where('es_principal', true);
        }
        
        return $query->orderBy('es_principal', 'desc')
            ->orderBy('tipo')
            ->get();
    }
    
    /**
     * Formatea la dirección completa en una sola línea
     */
    public function getDireccionCompletaAttribute(): string
    {
        $partes = [
            $this->calle,
            $this->colonia ? 'Col. ' . $this->colonia : null,
            $this->ciudad . ', ' . $this->estado,
            $this->codigo_postal ? 'C.P. ' . $this->codigo_postal : null,
            $this->pais,
        ];
        
        return implode(', ', array_filter($partes));
    }
    
    /**
     * Crea una nueva dirección para un usuario
     */
    public static function crearParaUsuario(int $usuarioId, array $datos, bool $esPrincipal = false): self
    {
        $direccion = new static($datos);
        $direccion->usuario_id = $usuarioId;
        $direccion->es_principal = $esPrincipal;
        $direccion->save();
        
        if ($esPrincipal) {
            $direccion->marcarComoPrincipal();
        }
        
        return $direccion;
    }
    
    /**
     * Verifica si la dirección es válida
     */
    public function esValida(): bool
    {
        return !empty($this->calle) && 
               !empty($this->ciudad) && 
               !empty($this->estado) && 
               !empty($this->pais);
    }
    
    /**
     * Obtiene las direcciones por tipo
     */
    public static function obtenerPorTipo(int $usuarioId, string $tipo)
    {
        return static::where('usuario_id', $usuarioId)
            ->where('tipo', $tipo)
            ->get();
    }
}