<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsTo;
use DateTime;

/**
 * Modelo para la tabla de notificaciones
 * 
 * @property int $id
 * @property int $usuario_id
 * @property string $tipo
 * @property string $titulo
 * @property string $mensaje
 * @property string|null $enlace
 * @property string|null $icono
 * @property string $canal
 * @property bool $enviada
 * @property int $intentos_envio
 * @property string|null $error_envio
 * @property string $prioridad
 * @property bool $leida
 * @property bool $accion_realizada
 * @property string|null $fecha_lectura
 * @property string|null $expira_en
 * @property array|null $data
 * @property string $fecha_creacion
 * @property string|null $fecha_envio
 * @property array|null $metadata
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property User $usuario
 */
class Notificacion extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'notificaciones';
    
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
        'titulo',
        'mensaje',
        'enlace',
        'icono',
        'canal',
        'enviada',
        'intentos_envio',
        'error_envio',
        'prioridad',
        'leida',
        'accion_realizada',
        'fecha_lectura',
        'expira_en',
        'data',
        'fecha_creacion',
        'fecha_envio',
        'metadata',
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'enviada' => 'boolean',
        'intentos_envio' => 'integer',
        'leida' => 'boolean',
        'accion_realizada' => 'boolean',
        'fecha_lectura' => 'datetime',
        'expira_en' => 'datetime',
        'data' => 'array',
        'fecha_creacion' => 'datetime',
        'fecha_envio' => 'datetime',
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    /**
     * Obtiene el usuario al que pertenece la notificación
     */
    /**
     * Obtiene el usuario al que pertenece la notificación
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
    
    /**
     * Marca la notificación como leída
     */
    public function marcarComoLeida(): bool
    {
        if ($this->leida) {
            return true;
        }
        
        $this->leida = true;
        $this->fecha_lectura = (new DateTime())->format('Y-m-d H:i:s');
        return $this->save();
    }
    
    /**
     * Marca la notificación como no leída
     */
    public function marcarComoNoLeida(): bool
    {
        if (!$this->leida) {
            return true;
        }
        
        $this->leida = false;
        return $this->save();
    }
    
    /**
     * Crea una nueva notificación
     */
    public static function crear(
        int $usuarioId,
        string $titulo,
        string $mensaje,
        string $tipo = 'info',
        string $canal = 'sistema',
        string $prioridad = 'normal',
        ?array $data = null,
        ?string $enlace = null,
        ?string $icono = null,
        ?string $expiraEn = null,
        ?array $metadata = null
    ): self {
        return static::create([
            'usuario_id' => $usuarioId,
            'tipo' => $tipo,
            'titulo' => $titulo,
            'mensaje' => $mensaje,
            'enlace' => $enlace,
            'icono' => $icono,
            'canal' => $canal,
            'enviada' => false,
            'intentos_envio' => 0,
            'error_envio' => null,
            'prioridad' => $prioridad,
            'leida' => false,
            'accion_realizada' => false,
            'fecha_lectura' => null,
            'expira_en' => $expiraEn,
            'data' => $data,
            'fecha_creacion' => now(),
            'fecha_envio' => null,
            'metadata' => $metadata,
        ]);
    }
    
    /**
     * Obtiene las notificaciones de un usuario
     */
    public static function paraUsuario(
        int $usuarioId,
        bool $soloNoLeidas = false,
        int $limite = 15
    ) {
        $query = static::where('usuario_id', $usuarioId)
            ->orderBy('fecha_creacion', 'desc');
            
        if ($soloNoLeidas) {
            $query->where('leida', false);
        }
        
        if ($limite > 0) {
            $query->limit($limite);
        }
        
        return $query->get();
    }
    
    /**
     * Obtiene el tiempo transcurrido desde la creación de la notificación
     */
    public function tiempoTranscurrido(): string
    {
        $now = new DateTime();
        $createdAt = new DateTime($this->fecha_creacion);
        $interval = $now->diff($createdAt);
        
        if ($interval->y > 0) {
            return $interval->y . ' año' . ($interval->y > 1 ? 's' : '');
        }
        
        if ($interval->m > 0) {
            return $interval->m . ' mes' . ($interval->m > 1 ? 'es' : '');
        }
        
        if ($interval->d > 0) {
            return $interval->d . ' día' . ($interval->d > 1 ? 's' : '');
        }
        
        if ($interval->h > 0) {
            return $interval->h . ' hora' . ($interval->h > 1 ? 's' : '');
        }
        
        if ($interval->i > 0) {
            return $interval->i . ' minuto' . ($interval->i > 1 ? 's' : '');
        }
        
        return 'Hace un momento';
    }
    
    /**
     * Obtiene la clase CSS para el tipo de notificación
     */
    public function getClaseTipo(): string
    {
        $clases = [
            'info' => 'info',
            'success' => 'success',
            'warning' => 'warning',
            'error' => 'danger',
            'primary' => 'primary',
            'secondary' => 'secondary',
        ];
        
        return $clases[$this->tipo] ?? 'info';
    }
    
    /**
     * Marca la notificación como enviada
     */
    public function marcarComoEnviada(): bool
    {
        $this->enviada = true;
        $this->fecha_envio = now();
        return $this->save();
    }
    
    /**
     * Incrementa el contador de intentos de envío
     */
    public function incrementarIntentosEnvio(): bool
    {
        $this->intentos_envio++;
        return $this->save();
    }
    
    /**
     * Registra un error de envío
     */
    public function registrarErrorEnvio(string $error): bool
    {
        $this->error_envio = $error;
        return $this->save();
    }
    
    /**
     * Marca la acción como realizada
     */
    public function marcarAccionRealizada(): bool
    {
        $this->accion_realizada = true;
        return $this->save();
    }
    
    /**
     * Verifica si la notificación ha expirado
     */
    public function haExpirado(): bool
    {
        if (!$this->expira_en) {
            return false;
        }
        
        return now()->isAfter($this->expira_en);
    }
    
    /**
     * Verifica si la notificación está pendiente de envío
     */
    public function estaPendienteEnvio(): bool
    {
        return !$this->enviada && $this->canal !== 'sistema';
    }
    
    /**
     * Obtiene el icono de la notificación o uno por defecto
     */
    public function getIcono(): string
    {
        if ($this->icono) {
            return $this->icono;
        }
        
        $iconos = [
            'info' => 'bi-info-circle',
            'success' => 'bi-check-circle',
            'warning' => 'bi-exclamation-triangle',
            'error' => 'bi-x-circle',
        ];
        
        return $iconos[$this->tipo] ?? 'bi-bell';
    }
    
    /**
     * Obtiene la clase CSS para la prioridad
     */
    public function getClasePrioridad(): string
    {
        $clases = [
            'baja' => 'text-gray-500',
            'normal' => 'text-blue-500',
            'alta' => 'text-orange-500',
            'urgente' => 'text-red-500',
        ];
        
        return $clases[$this->prioridad] ?? 'text-blue-500';
    }
}