<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsTo;

/**
 * Modelo para la tabla de configuraciones de usuario
 * 
 * @property int $id
 * @property int $usuario_id
 * @property bool $notificaciones_email
 * @property bool $notificaciones_push
 * @property bool $notificaciones_sms
 * @property bool $autenticacion_dos_factores
 * @property string|null $secret_2fa
 * @property array|null $codigos_recuperacion_2fa
 * @property bool $perfil_publico
 * @property bool $mostrar_email
 * @property bool $mostrar_telefono
 * @property string $tema
 * @property string $formato_fecha
 * @property string $formato_hora
 * @property string $creado_en
 * @property string $actualizado_en
 * @property User $usuario
 */
class ConfiguracionUsuario extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'configuracion_usuario';
    
    /**
     * @var string Clave primaria
     */
    protected string $primaryKey = 'id';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'usuario_id',
        'notificaciones_email',
        'notificaciones_push',
        'notificaciones_sms',
        'autenticacion_dos_factores',
        'secret_2fa',
        'codigos_recuperacion_2fa',
        'perfil_publico',
        'mostrar_email',
        'mostrar_telefono',
        'tema',
        'formato_fecha',
        'formato_hora',
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'id' => 'integer',
        'usuario_id' => 'integer',
        'notificaciones_email' => 'boolean',
        'notificaciones_push' => 'boolean',
        'notificaciones_sms' => 'boolean',
        'autenticacion_dos_factores' => 'boolean',
        'perfil_publico' => 'boolean',
        'mostrar_email' => 'boolean',
        'mostrar_telefono' => 'boolean',
        'codigos_recuperacion_2fa' => 'array',
        'creado_en' => 'datetime',
        'actualizado_en' => 'datetime',
    ];
    
    /**
     * Obtiene el usuario al que pertenece la configuración
     */
    /**
     * Obtiene el usuario al que pertenece la configuración
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
    
    /**
     * Obtiene o crea la configuración de un usuario
     */
    public static function obtenerOcrear(int $usuarioId): self
    {
        // Buscar configuración existente
        $config = static::where('usuario_id', '=', $usuarioId)->first();
        
        if ($config) {
            return $config;
        }
        
        // Crear nueva configuración
        return static::create([
            'usuario_id' => $usuarioId,
            'notificaciones_email' => 1,
            'notificaciones_push' => 1,
            'notificaciones_sms' => 0,
            'autenticacion_dos_factores' => 0,
            'perfil_publico' => 1,
            'mostrar_email' => 0,
            'mostrar_telefono' => 0,
            'tema' => 'light',
            'formato_fecha' => 'Y-m-d',
            'formato_hora' => 'H:i:s',
        ]);
    }
    
    /**
     * Actualiza la configuración de notificaciones
     */
    public function actualizarNotificaciones(array $configuracion): bool
    {
        $this->notificaciones_email = $configuracion['email'] ?? $this->notificaciones_email;
        $this->notificaciones_push = $configuracion['push'] ?? $this->notificaciones_push;
        $this->notificaciones_sms = $configuracion['sms'] ?? $this->notificaciones_sms;
        
        return $this->save();
    }
    
    /**
     * Actualiza la configuración de privacidad
     */
    public function actualizarPrivacidad(array $configuracion): bool
    {
        $this->perfil_publico = $configuracion['perfil_publico'] ?? $this->perfil_publico;
        $this->mostrar_email = $configuracion['mostrar_email'] ?? $this->mostrar_email;
        $this->mostrar_telefono = $configuracion['mostrar_telefono'] ?? $this->mostrar_telefono;
        
        return $this->save();
    }
    
    /**
     * Actualiza la configuración de apariencia
     */
    public function actualizarApariencia(array $configuracion): bool
    {
        $this->tema = $configuracion['tema'] ?? $this->tema;
        $this->formato_fecha = $configuracion['formato_fecha'] ?? $this->formato_fecha;
        $this->formato_hora = $configuracion['formato_hora'] ?? $this->formato_hora;
        
        return $this->save();
    }
    
    /**
     * Habilita la autenticación de dos factores
     */
    public function habilitar2FA(string $secret): bool
    {
        $this->autenticacion_dos_factores = true;
        $this->secret_2fa = $secret;
        
        return $this->save();
    }
    
    /**
     * Deshabilita la autenticación de dos factores
     */
    public function deshabilitar2FA(): bool
    {
        $this->autenticacion_dos_factores = false;
        $this->secret_2fa = null;
        $this->codigos_recuperacion_2fa = null;
        
        return $this->save();
    }
}