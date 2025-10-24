<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsTo;
use App\Models\Relations\HasMany;
use Carbon\Carbon;

/**
 * Modelo para la tabla de certificados de usuarios
 * 
 * @property int $id
 * @property int $usuario_id
 * @property string $nombre
 * @property string $tipo
 * @property string $certificado_publico
 * @property string|null $clave_privada
 * @property string $autoridad_certificadora
 * @property string|null $numero_serie
 * @property string $algoritmo_firma
 * @property string $fecha_emision
 * @property string $fecha_expiracion
 * @property string|null $fecha_revocacion
 * @property string $estado
 * @property bool $es_principal
 * @property string|null $archivo_certificado
 * @property string|null $archivo_clave_privada
 * @property string|null $hash_certificado
 * @property string|null $hash_clave_privada
 * @property array|null $metadatos
 * @property string|null $notas
 * @property int|null $creado_por
 * @property int|null $actualizado_por
 * @property string $fecha_creacion
 * @property string $fecha_actualizacion
 * @property User $usuario
 * @property User|null $creadoPor
 * @property User|null $actualizadoPor
 */
class Certificate extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'certificates';
    
    /**
     * @var string Clave primaria
     */
    protected string $primaryKey = 'id';
    protected bool $incrementing = true;
    protected string $keyType = 'int';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'usuario_id',
        'nombre',
        'tipo',
        'certificado_publico',
        'clave_privada',
        'autoridad_certificadora',
        'numero_serie',
        'algoritmo_firma',
        'fecha_emision',
        'fecha_expiracion',
        'fecha_revocacion',
        'estado',
        'es_principal',
        'archivo_certificado',
        'archivo_clave_privada',
        'hash_certificado',
        'hash_clave_privada',
        'metadatos',
        'notas',
        'creado_por',
        'actualizado_por'
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'id' => 'integer',
        'usuario_id' => 'integer',
        'es_principal' => 'boolean',
        'fecha_emision' => 'datetime',
        'fecha_expiracion' => 'datetime',
        'fecha_revocacion' => 'datetime',
        'metadatos' => 'array',
        'creado_por' => 'integer',
        'actualizado_por' => 'integer',
        'fecha_creacion' => 'datetime',
        'fecha_actualizacion' => 'datetime'
    ];
    
    /**
     * @var array Atributos calculados
     */
    protected array $appends = [
        'dias_para_expiracion',
        'esta_expirado',
        'expira_pronto',
        'estado_vencimiento'
    ];
    
    /**
     * @var array Atributos ocultos en arrays/JSON
     */
    protected array $hidden = [
        'clave_privada',
        'hash_clave_privada',
        'archivo_clave_privada'
    ];
    
    /**
     * Tipos de certificado permitidos
     */
    public const TIPOS = [
        'ssl' => 'SSL/TLS',
        'client' => 'Cliente',
        'server' => 'Servidor',
        'code_signing' => 'Firma de Código',
        'email' => 'Email',
        'document' => 'Documento'
    ];
    
    /**
     * Estados de certificado permitidos
     */
    public const ESTADOS = [
        'activo' => 'Activo',
        'expirado' => 'Expirado',
        'revocado' => 'Revocado',
        'pendiente' => 'Pendiente',
        'suspendido' => 'Suspendido'
    ];
    
    /**
     * Algoritmos de firma soportados
     */
    public const ALGORITMOS = [
        'SHA1' => 'SHA-1',
        'SHA256' => 'SHA-256',
        'SHA384' => 'SHA-384',
        'SHA512' => 'SHA-512'
    ];
    
    /**
     * Obtiene el usuario propietario del certificado
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
    
    /**
     * Obtiene el usuario que creó el certificado
     */
    public function creadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creado_por');
    }
    
    /**
     * Obtiene el usuario que actualizó el certificado
     */
    public function actualizadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actualizado_por');
    }
    
    /**
     * Obtiene los días restantes para la expiración
     */
    public function getDiasParaExpiracionAttribute(): int
    {
        $fechaExpiracion = Carbon::parse($this->fecha_expiracion);
        $ahora = Carbon::now();
        
        if ($fechaExpiracion->isPast()) {
            return 0;
        }
        
        return $ahora->diffInDays($fechaExpiracion, false);
    }
    
    /**
     * Verifica si el certificado está expirado
     */
    public function getEstaExpiradoAttribute(): bool
    {
        return Carbon::parse($this->fecha_expiracion)->isPast();
    }
    
    /**
     * Verifica si el certificado expira pronto (30 días)
     */
    public function getExpiraProntoAttribute(): bool
    {
        $fechaExpiracion = Carbon::parse($this->fecha_expiracion);
        $ahora = Carbon::now();
        
        return $fechaExpiracion->isFuture() && 
               $ahora->diffInDays($fechaExpiracion) <= 30;
    }
    
    /**
     * Obtiene el estado de vencimiento del certificado
     */
    public function getEstadoVencimientoAttribute(): string
    {
        if ($this->esta_expirado) {
            return 'expirado';
        }
        
        if ($this->expira_pronto) {
            return 'expira_pronto';
        }
        
        return 'vigente';
    }
    
    /**
     * Obtiene el nombre completo del tipo de certificado
     */
    public function getTipoNombreAttribute(): string
    {
        return self::TIPOS[$this->tipo] ?? $this->tipo;
    }
    
    /**
     * Obtiene el nombre completo del estado
     */
    public function getEstadoNombreAttribute(): string
    {
        return self::ESTADOS[$this->estado] ?? $this->estado;
    }
    
    /**
     * Marca este certificado como el principal del usuario
     */
    public function marcarComoPrincipal(): bool
    {
        // Primero, quitar cualquier otro certificado principal del usuario
        static::where('usuario_id', $this->usuario_id)
            ->where('id', '!=', $this->id)
            ->update(['es_principal' => false]);
        
        // Luego marcar este como principal
        $this->es_principal = true;
        return $this->save();
    }
    
    /**
     * Obtiene el certificado principal de un usuario
     */
    public static function obtenerPrincipal(int $usuarioId): ?self
    {
        return static::where('usuario_id', $usuarioId)
            ->where('es_principal', true)
            ->where('estado', 'activo')
            ->first();
    }
    
    /**
     * Obtiene todos los certificados de un usuario
     */
    public static function obtenerPorUsuario(int $usuarioId, bool $soloActivos = false)
    {
        $query = static::where('usuario_id', $usuarioId);
        
        if ($soloActivos) {
            $query->where('estado', 'activo');
        }
        
        return $query->orderBy('es_principal', 'desc')
                    ->orderBy('fecha_creacion', 'desc')
                    ->get();
    }
    
    /**
     * Obtiene certificados próximos a expirar
     */
    public static function proximosAExpirar(int $dias = 30)
    {
        return static::where('estado', 'activo')
            ->where('fecha_expiracion', '<=', Carbon::now()->addDays($dias))
            ->where('fecha_expiracion', '>', Carbon::now())
            ->orderBy('fecha_expiracion', 'asc')
            ->get();
    }
    
    /**
     * Obtiene certificados expirados
     */
    public static function expirados()
    {
        return static::where('fecha_expiracion', '<', Carbon::now())
            ->where('estado', 'activo')
            ->get();
    }
    
    /**
     * Revoca un certificado
     */
    public function revocar(int $revocadoPor): bool
    {
        $this->estado = 'revocado';
        $this->fecha_revocacion = Carbon::now();
        $this->actualizado_por = $revocadoPor;
        
        return $this->save();
    }
    
    /**
     * Valida un certificado
     */
    public function validar(): array
    {
        $fechaExpiracion = Carbon::parse($this->fecha_expiracion);
        $ahora = Carbon::now();
        
        return [
            'valido' => $this->estado === 'activo' && $fechaExpiracion->isFuture(),
            'expirado' => $fechaExpiracion->isPast(),
            'expira_en' => $ahora->diffInDays($fechaExpiracion, false),
            'fecha_validacion' => $ahora->toDateTimeString(),
            'estado' => $this->estado,
            'dias_restantes' => $this->dias_para_expiracion
        ];
    }
    
    /**
     * Obtiene estadísticas de certificados
     */
    public static function obtenerEstadisticas(int $usuarioId = null): array
    {
        $query = static::query();
        
        if ($usuarioId) {
            $query->where('usuario_id', $usuarioId);
        }
        
        $total = $query->count();
        $activos = $query->where('estado', 'activo')->count();
        $expirados = $query->where('estado', 'expirado')->count();
        $revocados = $query->where('estado', 'revocado')->count();
        $pendientes = $query->where('estado', 'pendiente')->count();
        $principales = $query->where('es_principal', true)->count();
        
        $proximosAExpirar = $query->where('estado', 'activo')
            ->where('fecha_expiracion', '<=', Carbon::now()->addDays(30))
            ->where('fecha_expiracion', '>', Carbon::now())
            ->count();
        
        return [
            'total' => $total,
            'activos' => $activos,
            'expirados' => $expirados,
            'revocados' => $revocados,
            'pendientes' => $pendientes,
            'principales' => $principales,
            'proximos_a_expirar' => $proximosAExpirar,
            'por_tipo' => $query->selectRaw('tipo, COUNT(*) as count')
                ->groupBy('tipo')
                ->pluck('count', 'tipo')
                ->toArray(),
            'por_estado' => $query->selectRaw('estado, COUNT(*) as count')
                ->groupBy('estado')
                ->pluck('count', 'estado')
                ->toArray()
        ];
    }
    
    /**
     * Obtiene certificados recientes
     */
    public static function obtenerRecientes(int $limite = 10, int $usuarioId = null)
    {
        $query = static::with(['usuario', 'creadoPor'])
            ->orderBy('fecha_creacion', 'desc')
            ->limit($limite);
        
        if ($usuarioId) {
            $query->where('usuario_id', $usuarioId);
        }
        
        return $query->get();
    }
    
    /**
     * Busca certificados por criterios
     */
    public static function buscar(array $criterios = [])
    {
        $query = static::query();
        
        if (isset($criterios['usuario_id'])) {
            $query->where('usuario_id', $criterios['usuario_id']);
        }
        
        if (isset($criterios['tipo'])) {
            $query->where('tipo', $criterios['tipo']);
        }
        
        if (isset($criterios['estado'])) {
            $query->where('estado', $criterios['estado']);
        }
        
        if (isset($criterios['autoridad_certificadora'])) {
            $query->where('autoridad_certificadora', 'LIKE', '%' . $criterios['autoridad_certificadora'] . '%');
        }
        
        if (isset($criterios['nombre'])) {
            $query->where('nombre', 'LIKE', '%' . $criterios['nombre'] . '%');
        }
        
        if (isset($criterios['numero_serie'])) {
            $query->where('numero_serie', 'LIKE', '%' . $criterios['numero_serie'] . '%');
        }
        
        if (isset($criterios['fecha_desde'])) {
            $query->where('fecha_creacion', '>=', $criterios['fecha_desde']);
        }
        
        if (isset($criterios['fecha_hasta'])) {
            $query->where('fecha_creacion', '<=', $criterios['fecha_hasta']);
        }
        
        return $query->orderBy('fecha_creacion', 'desc');
    }
}
