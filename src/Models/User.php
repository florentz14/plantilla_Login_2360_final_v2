<?php

declare(strict_types=1);

namespace App\Models;

use App\Http\Core\Hashing\Hash;
use App\Models\Relations\HasMany;
use App\Models\Relations\BelongsToMany;
use App\Models\Relations\BelongsTo;
use App\Storage\Storage;
use App\Http\Enums\UserLevel;
use App\Http\Enums\Gender;
use App\Http\Enums\EstadoCivilEnum;
use Carbon\Carbon;
use DateTime;
use DateTimeInterface;
use RuntimeException;

/**
 * Modelo para la tabla de usuarios
 * 
 * @property int $id
 * @property string $nombre
 * @property string $apellido
 * @property string $email
 * @property string $password
 * @property string|null $telefono
 * @property string|null $fecha_nac
 * @property Gender|null $sexo
 * @property EstadoCivilEnum|null $estado_civil
 * @property string|null $ocupacion
 * @property string|null $empresa
 * @property string|null $telefono_alternativo
 * @property string|null $avatar
 * @property UserLevel $nivel
 * @property bool $activo
 * @property bool $email_verificado
 * @property string|null $fecha_verificacion_email
 * @property string $timezone
 * @property string $idioma
 * @property int $intentos_fallidos
 * @property string|null $bloqueado_hasta
 * @property string|null $ultimo_login
 * @property string|null $ip_ultimo_login
 * @property bool $doble_factor_activo
 * @property string|null $secret_2fa
 * @property string $fecha_registro
 * @property string $fecha_actualizacion
 * @property string|null $eliminado_en
 * @property int|null $creado_por
 * @property int|null $actualizado_por
 */
class User extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'usuarios';
    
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
        'id',
        'nombre',
        'apellido',
        'email',
        'password',
        'telefono',
        'fecha_nac',
        'sexo',
        'estado_civil',
        'ocupacion',
        'empresa',
        'telefono_alternativo',
        'avatar',
        'nivel',
        'activo',
        'email_verificado',
        'fecha_verificacion_email',
        'timezone',
        'idioma',
        'intentos_fallidos',
        'bloqueado_hasta',
        'ultimo_login',
        'ip_ultimo_login',
        'doble_factor_activo',
        'secret_2fa',
        'fecha_registro',
        'fecha_actualizacion',
        'eliminado_en',
        'creado_por',
        'actualizado_por'
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'id' => 'integer',
        'activo' => 'boolean',
        'email_verificado' => 'boolean',
        'doble_factor_activo' => 'boolean',
        'intentos_fallidos' => 'integer',
        'fecha_nac' => 'date',
        'fecha_verificacion_email' => 'datetime',
        'bloqueado_hasta' => 'datetime',
        'ultimo_login' => 'datetime',
        'fecha_registro' => 'datetime',
        'fecha_actualizacion' => 'datetime',
        'eliminado_en' => 'datetime',
        'creado_por' => 'integer',
        'actualizado_por' => 'integer',
        'sexo' => Gender::class,
        'nivel' => UserLevel::class,
        'estado_civil' => EstadoCivilEnum::class,
    ];
    
    /**
     * @var array Atributos calculados
     */
    protected array $appends = [
        'nombre_completo',
        'edad',
        'proximo_cumpleanos',
        'avatar_url',
    ];
    
    /**
     * @var array Atributos ocultos en arrays/JSON
     */
    protected array $hidden = [
        'password',
        'secret_2fa',
    ];
    

    /**
     * Hashea la contraseña al establecerla
     */
    public function setPasswordAttribute(string $value): void
    {
        $this->attributes['password'] = Hash::make($value);
    }
    
    /**
     * Obtiene los roles del usuario
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'usuario_roles',
            'usuario_id',
            'rol_id'
        );
    }
    
    /**
     * Obtiene los permisos directos del usuario
     */
    public function permisos(): BelongsToMany
    {
        return $this->belongsToMany(
            Permiso::class,
            'usuario_permisos',
            'usuario_id',
            'permiso_id'
        );
    }
    
    /**
     * Obtiene los grupos del usuario
     */
    public function grupos(): BelongsToMany
    {
        return $this->belongsToMany(
            UserGroup::class,
            'user_group_members',
            'user_id',
            'group_id'
        );
    }
    
    /**
     * Obtiene los intentos de inicio de sesión del usuario
     */
    public function intentosLogin(): \App\Models\Relations\HasMany
    {
        return $this->hasMany(IntentoLogin::class, 'email', 'email');
    }
    
    /**
     * Obtiene los intentos de login fallidos del usuario
     */
    public function intentosLoginFallidos(): \App\Models\Relations\HasMany
    {
        return $this->hasMany(FailedLoginAttempt::class, 'user_id');
    }
    
    /**
     * Verifica si el usuario tiene un rol específico (por nombre o ID)
     * 
     * @param string|int $role Nombre o ID del rol
     * @return bool
     */
    public function hasRole($role): bool
    {
        if (is_numeric($role)) {
            return $this->hasRoleById((int)$role);
        }
        
        return $this->roles()->where('nombre', $role)->exists();
    }
    
    /**
     * Verifica si el usuario pertenece a un grupo específico (por nombre o ID)
     * 
     * @param string|int $group Nombre o ID del grupo
     * @return bool
     */
    public function hasGroup($group): bool
    {
        if (is_numeric($group)) {
            return $this->grupos()->where('id', $group)->exists();
        }
        
        return $this->grupos()->where('nombre', $group)->exists();
    }
    
    /**
     * Verifica si el usuario pertenece a alguno de los grupos especificados
     */
    public function hasAnyGroup(array $groups): bool
    {
        return $this->grupos()->whereIn('nombre', $groups)->exists();
    }
    
    /**
     * Agrega el usuario a un grupo
     */
    public function agregarAGrupo(int $groupId, ?int $agregadoPor = null): bool
    {
        if ($this->hasGroup($groupId)) {
            return false;
        }
        
        return UserGroupMember::agregarUsuario($this->id, $groupId, $agregadoPor) !== null;
    }
    
    /**
     * Remueve el usuario de un grupo
     */
    public function removerDeGrupo(int $groupId): bool
    {
        return UserGroupMember::removerUsuario($this->id, $groupId);
    }
    
    /**
     * Verifica si el usuario tiene alguno de los roles especificados
     */
    public function hasAnyRole(array $roles): bool
    {
        return $this->roles()->whereIn('nombre', $roles)->exists();
    }
    
    /**
     * Verifica si el usuario tiene un permiso específico
     */
    public function hasPermissionTo($permission): bool
    {
        if (is_numeric($permission)) {
            $permissionId = (int)$permission;
            
            // Verificar permiso directo por ID
            if ($this->permisos()->where('id', $permissionId)->exists()) {
                return true;
            }
            
            // Verificar permiso a través de roles por ID
            return $this->roles()->whereHas('permisos', function ($query) use ($permissionId) {
                $query->where('id', $permissionId);
            })->exists();
        }
        
        // Verificar permisos directos por nombre
        if ($this->permisos()->where('nombre', $permission)->exists()) {
            return true;
        }
        
        // Verificar permisos a través de roles por nombre
        return $this->roles()->whereHas('permisos', function ($query) use ($permission) {
            $query->where('nombre', $permission);
        })->exists();
    }

    /**
     * Asigna un rol al usuario
     * 
     * @param string|int $role Nombre o ID del rol
     * @return bool True si se asignó correctamente
     */
    public function assignRole($role): bool
    {
        try {
            $roleId = $this->getRoleId($role);
            if (!$roleId) {
                return false;
            }

            // Verificar si ya tiene el rol
            if ($this->hasRoleById($roleId)) {
                return true; // Ya tiene el rol
            }

            // Asignar el rol usando el modelo UsuarioRole
            return UsuarioRole::asignarRol(
                $this->id,
                $roleId,
                $this->id, // asignado_por
                null, // fecha_expiracion
                [
                    'asignacion_manual' => true,
                    'fecha_asignacion' => date('Y-m-d H:i:s'),
                    'usuario_asignado' => $this->email
                ]
            );
        } catch (\Exception $e) {
            error_log("Error asignando rol al usuario {$this->id}: " . $e->getMessage());
            return false;
        }
    }


    /**
     * Asigna un permiso directo al usuario
     * 
     * @param string|int $permission Nombre o ID del permiso
     * @return bool True si se asignó correctamente
     */
    public function givePermissionTo($permission): bool
    {
        try {
            $permissionId = $this->getPermissionId($permission);
            if (!$permissionId) {
                return false;
            }

            // Verificar si ya tiene el permiso
            if ($this->hasDirectPermission($permissionId)) {
                return true; // Ya tiene el permiso
            }

            // Asignar el permiso directo usando el modelo UsuarioPermiso
            return UsuarioPermiso::asignarPermiso(
                $this->id,
                $permissionId,
                $this->id, // asignado_por
                null, // fecha_expiracion
                [
                    'asignacion_directa' => true,
                    'fecha_asignacion' => date('Y-m-d H:i:s'),
                    'usuario_asignado' => $this->email
                ]
            );
        } catch (\Exception $e) {
            error_log("Error asignando permiso al usuario {$this->id}: " . $e->getMessage());
            return false;
        }
    }


    /**
     * Obtiene todos los roles del usuario
     * 
     * @return \App\Http\Support\Collection
     */
    public function getRoles()
    {
        return $this->roles()->get();
    }

    /**
     * Obtiene todos los permisos del usuario (directos + a través de roles)
     * 
     * @return \App\Http\Support\Collection
     */
    public function getAllPermissions()
    {
        // Obtener permisos directos
        $directPermissions = $this->permisos()->get();
        
        // Obtener permisos a través de roles
        $rolePermissions = $this->roles()->with('permisos')->get()
            ->pluck('permisos')
            ->flatten();
        
        // Combinar y eliminar duplicados
        return $directPermissions->merge($rolePermissions)->unique('id');
    }

    /**
     * Verifica si el usuario tiene un rol por ID
     * 
     * @param int $roleId
     * @return bool
     */
    private function hasRoleById(int $roleId): bool
    {
        return $this->roles()->where('id', $roleId)->exists();
    }

    /**
     * Verifica si el usuario tiene un permiso directo por ID
     * 
     * @param int $permissionId
     * @return bool
     */
    private function hasDirectPermission(int $permissionId): bool
    {
        return $this->permisos()->where('id', $permissionId)->exists();
    }

    /**
     * Obtiene el ID de un rol por nombre o retorna el ID si ya es numérico
     * 
     * @param string|int $role
     * @return int|null
     */
    private function getRoleId($role): ?int
    {
        if (is_numeric($role)) {
            return (int)$role;
        }

        $roleModel = Role::where('nombre', $role)->first();
        return $roleModel ? $roleModel->id : null;
    }

    /**
     * Obtiene el ID de un permiso por nombre o retorna el ID si ya es numérico
     * 
     * @param string|int $permission
     * @return int|null
     */
    private function getPermissionId($permission): ?int
    {
        if (is_numeric($permission)) {
            return (int)$permission;
        }

        $permissionModel = Permiso::where('nombre', $permission)->first();
        return $permissionModel ? $permissionModel->id : null;
    }
    
    /**
     * Verifica si el usuario está verificado por correo
     */
    public function hasVerifiedEmail(): bool
    {
        return $this->email_verificado;
    }
    
    /**
     * Marca el correo del usuario como verificado
     */
    public function markEmailAsVerified(): bool
    {
        return $this->forceFill([
            'email_verificado' => true,
            'fecha_verificacion_email' => (new DateTime())->format('Y-m-d H:i:s'),
        ])->save();
    }
    
    /**
     * Busca un usuario por su dirección de correo
     */
    public static function findByEmail(string $email): ?self
    {
        return static::where('email', $email)->first();
    }
    
    /**
     * Verifica si la contraseña proporcionada coincide con la del usuario
     */
    public function checkPassword(string $password): bool
    {
        return Hash::check($password, $this->password);
    }
    
    /**
     * Crea un nuevo token de recordatorio para el usuario
     */
    public function createRememberToken(): string
    {
        $token = bin2hex(random_bytes(32));
        $this->forceFill([
            'remember_token' => $token,
        ])->save();
        
        return $token;
    }
    
    /**
     * Elimina el token de recordatorio del usuario
     */
    public function removeRememberToken(): bool
    {
        return $this->forceFill([
            'remember_token' => null,
        ])->save();
    }
    
    /**
     * Obtiene el nombre completo del usuario
     */
    public function getFullNameAttribute(): string
    {
        return $this->nombre_completo;
    }
    
    /**
     * Obtiene las notificaciones del usuario
     */
    public function notificaciones(): \App\Models\Relations\HasMany
    {
        return $this->hasMany(Notificacion::class, 'usuario_id')
                   ->orderBy('fecha_creacion', 'desc');
    }
    
    /**
     * Obtiene las notificaciones no leídas del usuario
     */
    public function notificacionesNoLeidas(): \App\Models\Relations\HasMany
    {
        return $this->notificaciones()->where('leida', false);
    }
    
    /**
     * Marca todas las notificaciones como leídas
     */
    public function marcarNotificacionesComoLeidas(): void
    {
        $this->notificacionesNoLeidas()->update(['leida' => true]);
    }
    
    /**
     * Obtiene las direcciones del usuario
     */
    public function direcciones(): \App\Models\Relations\HasMany
    {
        return $this->hasMany(Direccion::class, 'usuario_id');
    }
    
    /**
     * Obtiene la configuración del usuario
     */
    public function configuracion(): \App\Models\Relations\HasOne
    {
        return $this->hasOne(ConfiguracionUsuario::class, 'usuario_id');
    }
    
    /**
     * Obtiene las sesiones del usuario
     */
    public function sesiones(): \App\Models\Relations\HasMany
    {
        return $this->hasMany(Sesion::class, 'usuario_id');
    }
    
    /**
     * Obtiene los tokens de recuperación del usuario
     */
    public function tokensRecuperacion(): \App\Models\Relations\HasMany
    {
        return $this->hasMany(TokenRecuperacion::class, 'usuario_id');
    }
    
    /**
     * Obtiene los resets de contraseña del usuario
     */
    public function passwordResets(): \App\Models\Relations\HasMany
    {
        return $this->hasMany(PasswordReset::class, 'user_id');
    }
    
    /**
     * Obtiene las auditorías del usuario
     */
    public function auditorias(): \App\Models\Relations\HasMany
    {
        return $this->hasMany(Auditoria::class, 'usuario_id');
    }
    
    /**
     * Obtiene las posiciones del usuario
     */
    public function posiciones(): BelongsToMany
    {
        return $this->belongsToMany(
            Posicion::class,
            'usuario_posiciones',
            'usuario_id',
            'posicion_id'
        );
    }
    
    /**
     * Obtiene los roles del usuario (relación directa)
     */
    public function usuarioRoles(): \App\Models\Relations\HasMany
    {
        return $this->hasMany(UsuarioRole::class, 'usuario_id');
    }
    
    /**
     * Obtiene los permisos directos del usuario (relación directa)
     */
    public function usuarioPermisos(): \App\Models\Relations\HasMany
    {
        return $this->hasMany(UsuarioPermiso::class, 'usuario_id');
    }
    
    /**
     * Verifica si el usuario tiene un rol específico
     */
    public function tieneRol(string $rol): bool
    {
        return $this->roles()->where('nombre', $rol)->exists();
    }
    
    /**
     * Verifica si el usuario tiene un permiso específico
     */
    public function tienePermiso(string $permiso): bool
    {
        return $this->permisos()->where('nombre', $permiso)->exists();
    }
    
    /**
     * Verifica si el usuario tiene alguno de los roles especificados
     */
    public function tieneAlgunRol(array $roles): bool
    {
        return $this->roles()->whereIn('nombre', $roles)->exists();
    }
    
    /**
     * Verifica si el usuario tiene alguno de los permisos especificados
     */
    public function tieneAlgunPermiso(array $permisos): bool
    {
        return $this->permisos()->whereIn('nombre', $permisos)->exists();
    }
    
    /**
     * Obtiene la dirección principal del usuario
     */
    public function direccionPrincipal(): ?Direccion
    {
        return $this->direcciones()->where('es_principal', true)->first();
    }
    
    /**
     * Obtiene el nombre completo del usuario
     */
    public function getNombreCompletoAttribute(): string
    {
        return trim($this->nombre . ' ' . $this->apellido);
    }
    
    /**
     * Obtiene la edad del usuario en años
     */
    public function getEdadAttribute(): ?int
    {
        if (!$this->fecha_nac) {
            return null;
        }
        
        return Carbon::parse($this->fecha_nac)->age;
    }
    
    /**
     * Obtiene la fecha del próximo cumpleaños
     */
    public function getProximoCumpleanosAttribute(): ?string
    {
        if (!$this->fecha_nac) {
            return null;
        }
        
        $fechaNacimiento = Carbon::parse($this->fecha_nac);
        $hoy = Carbon::now();
        $proximoCumpleanos = Carbon::create($hoy->year, $fechaNacimiento->month, $fechaNacimiento->day);
        
        if ($hoy->gt($proximoCumpleanos)) {
            $proximoCumpleanos->addYear();
        }
        
        return $proximoCumpleanos->format('Y-m-d');
    }
    
    /**
     * Obtiene la URL del avatar del usuario
     */
    public function getAvatarUrlAttribute(): ?string
    {
        try {
            // Si no tiene avatar, devolver el avatar por defecto
            if (!$this->avatar || empty($this->avatar)) {
                return $this->getDefaultAvatarUrl();
            }
            
            // Si es una URL completa (http/https), devolverla directamente
            if (filter_var($this->avatar, FILTER_VALIDATE_URL)) {
                return $this->avatar;
            }
            
            // Si ya comienza con /assets/avatars/ o /avatars/, es una ruta completa
            if (str_starts_with($this->avatar, '/assets/avatars/') || 
                str_starts_with($this->avatar, '/avatars/')) {
                return $this->avatar;
            }
            
            // Si comienza con /assets/ pero no es avatars, devolverlo tal cual
            if (str_starts_with($this->avatar, '/assets/')) {
                return $this->avatar;
            }
            
            // Si es solo un nombre de archivo (ej: avatar-1.svg, user-123.jpg)
            // Usar el sistema de Storage
            try {
                return Storage::disk('avatars')->getUrl($this->avatar);
            } catch (\Exception $storageError) {
                error_log('Storage error for avatar: ' . $storageError->getMessage());
                // Si falla el Storage, intentar construir la ruta manualmente
                return '/assets/avatars/' . $this->avatar;
            }
            
        } catch (\Exception $e) {
            error_log('Error getting avatar URL: ' . $e->getMessage());
            return $this->getDefaultAvatarUrl();
        }
    }
    
    /**
     * Genera la URL del avatar por defecto con las iniciales del nombre
     */
    protected function getDefaultAvatarUrl(): string
    {
        $iniciales = $this->generarIniciales();
        return "https://ui-avatars.com/api/?name={$iniciales}&background=random&color=fff&size=256&length=2&uppercase=true";
    }
    
    /**
     * Genera las iniciales a partir del nombre completo
     */
    protected function generarIniciales(): string
    {
        $nombreCompleto = $this->nombre_completo ?: 'Usuario';
        $iniciales = '';
        
        // Obtener las palabras del nombre completo
        $palabras = preg_split('/\s+/', trim($nombreCompleto));
        
        // Tomar la primera letra de cada palabra (máximo 2)
        $contador = 0;
        foreach ($palabras as $palabra) {
            if (!empty($palabra)) {
                $iniciales .= strtoupper(substr($palabra, 0, 1));
                $contador++;
                if ($contador >= 2) {
                    break;
                }
            }
        }
        
        // Si no se pudieron generar iniciales, usar 'US' como predeterminado
        return !empty($iniciales) ? $iniciales : 'US';
    }
    
    /**
     * Maneja la subida de un archivo de avatar
     * 
     * @param array $archivo Array con la información del archivo subido ($_FILES['nombre_campo'])
     * @return string Nombre del archivo guardado
     * @throws \RuntimeException Si ocurre un error al subir el archivo
     */
    public function subirAvatar(array $archivo): string
    {
        // Verificar errores de carga
        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException($this->getUploadErrorMessage($archivo['error']));
        }
        
        // Validar que sea una imagen
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $archivo['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, ['image/jpeg', 'image/png', 'image/gif'])) {
            throw new RuntimeException('Solo se permiten imágenes JPG, PNG o GIF');
        }
        
        // Eliminar el avatar anterior si existe
        $this->eliminarAvatar();
        
        // Generar un nombre único para el archivo
        $extension = pathinfo($archivo['name'], PATHINFO_EXTENSION);
        $nombreArchivo = 'avatar_' . $this->id . '_' . uniqid() . '.' . strtolower($extension);
        
        // Mover el archivo subido a su ubicación final
        $storage = Storage::disk('avatars');
        $storage->ensureDirectoryExists('');
        
        // Debug: Log información del storage
        $debugInfo = [
            'timestamp' => date('Y-m-d H:i:s'),
            'user_id' => $this->id,
            'base_path' => $storage->getBasePath(),
            'file_name' => $nombreArchivo,
            'temp_file' => $archivo['tmp_name'],
            'full_path' => $storage->getFullPath($nombreArchivo),
            'temp_exists' => file_exists($archivo['tmp_name']),
            'base_dir_exists' => is_dir($storage->getBasePath()),
            'base_dir_writable' => is_writable($storage->getBasePath())
        ];
        
        file_put_contents(
            __DIR__ . '/../../storage/logs/avatar_debug.log', 
            "STORAGE DEBUG:\n" . json_encode($debugInfo, JSON_PRETTY_PRINT) . "\n---\n", 
            FILE_APPEND | LOCK_EX
        );
        
        if (!move_uploaded_file($archivo['tmp_name'], $storage->getFullPath($nombreArchivo))) {
            error_log('Move uploaded file failed');
            throw new RuntimeException('No se pudo guardar el archivo');
        }
        
        // Actualizar el atributo de avatar
        $this->avatar = $nombreArchivo;
        $this->save();
        
        return $nombreArchivo;
    }
    
    /**
     * Obtiene un mensaje de error legible a partir de un código de error de subida
     */
    private function getUploadErrorMessage(int $errorCode): string
    {
        $errors = [
            UPLOAD_ERR_INI_SIZE   => 'El archivo excede el tamaño máximo permitido',
            UPLOAD_ERR_FORM_SIZE  => 'El archivo excede el tamaño máximo permitido por el formulario',
            UPLOAD_ERR_PARTIAL    => 'El archivo solo se subió parcialmente',
            UPLOAD_ERR_NO_FILE    => 'No se seleccionó ningún archivo',
            UPLOAD_ERR_NO_TMP_DIR => 'No se encontró el directorio temporal',
            UPLOAD_ERR_CANT_WRITE => 'No se pudo escribir el archivo en el disco',
            UPLOAD_ERR_EXTENSION  => 'Una extensión de PHP detuvo la subida del archivo',
        ];
        
        return $errors[$errorCode] ?? 'Error desconocido al subir el archivo';
    }
    
    /**
     * Elimina el archivo de avatar del almacenamiento
     */
    public function eliminarAvatar(): void
    {
        if ($this->avatar && !filter_var($this->avatar, FILTER_VALIDATE_URL)) {
            Storage::disk('avatars')->delete($this->avatar);
            $this->avatar = null;
            $this->save();
        }
    }
    
    // ===============================================
    // MÉTODOS DE UTILIDAD ADICIONALES
    // ===============================================
    
    /**
     * Verifica si el usuario está actualmente bloqueado
     */
    public function isBlocked(): bool
    {
        if (!$this->bloqueado_hasta) {
            return false;
        }
        
        return Carbon::now()->lt(Carbon::parse($this->bloqueado_hasta));
    }
    
    /**
     * Bloquea el usuario por un tiempo determinado
     */
    public function bloquear(int $minutos = 30): void
    {
        $this->forceFill([
            'bloqueado_hasta' => Carbon::now()->addMinutes($minutos),
            'intentos_fallidos' => $this->intentos_fallidos + 1
        ])->save();
    }
    
    /**
     * Desbloquea al usuario
     */
    public function desbloquear(): void
    {
        $this->forceFill([
            'bloqueado_hasta' => null,
            'intentos_fallidos' => 0
        ])->save();
    }
    
    /**
     * Actualiza la información del último login
     */
    public function actualizarUltimoLogin(string $ip): void
    {
        $this->forceFill([
            'ultimo_login' => Carbon::now(),
            'ip_ultimo_login' => $ip,
            'intentos_fallidos' => 0,
            'bloqueado_hasta' => null
        ])->save();
    }
    
    /**
     * Verifica si el usuario cumple años hoy
     */
    public function cumpleHoy(): bool
    {
        if (!$this->fecha_nac) {
            return false;
        }
        
        $fechaNac = Carbon::parse($this->fecha_nac);
        $hoy = Carbon::now();
        
        return $fechaNac->month === $hoy->month && $fechaNac->day === $hoy->day;
    }
    
    /**
     * Obtiene los días hasta el próximo cumpleaños
     */
    public function diasHastaCumpleanos(): ?int
    {
        if (!$this->fecha_nac) {
            return null;
        }
        
        $proximoCumpleanos = Carbon::parse($this->proximo_cumpleanos);
        return Carbon::now()->diffInDays($proximoCumpleanos);
    }
    
    /**
     * Verifica si el usuario es mayor de edad
     */
    public function esMayorDeEdad(): ?bool
    {
        $edad = $this->edad;
        return $edad !== null ? $edad >= 18 : null;
    }
    
    /**
     * Genera un slug único basado en el nombre del usuario
     */
    public function generarSlug(): string
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $this->nombre_completo)));
        $slug = preg_replace('/-+/', '-', $slug); // Eliminar guiones múltiples
        $slug = trim($slug, '-');
        
        // Si el slug está vacío, usar el ID
        if (empty($slug)) {
            $slug = 'usuario-' . $this->id;
        }
        
        return $slug;
    }
    
    /**
     * Obtiene el saludo apropiado según la hora del día
     */
    public function getSaludoPersonalizado(): string
    {
        $hora = Carbon::now($this->timezone ?? 'UTC')->hour;
        $nombre = $this->nombre ?: 'Usuario';
        
        if ($hora >= 6 && $hora < 12) {
            return "Buenos días, {$nombre}";
        } elseif ($hora >= 12 && $hora < 18) {
            return "Buenas tardes, {$nombre}";
        } else {
            return "Buenas noches, {$nombre}";
        }
    }
    
    /**
     * Verifica si el usuario tiene configuración de 2FA
     */
    public function tiene2FA(): bool
    {
        return $this->doble_factor_activo && !empty($this->secret_2fa);
    }
    
    /**
     * Genera un código de verificación temporal (para reset de password, etc.)
     */
    public function generarCodigoVerificacion(int $longitud = 6): string
    {
        $codigo = '';
        for ($i = 0; $i < $longitud; $i++) {
            $codigo .= random_int(0, 9);
        }
        return $codigo;
    }
    
    /**
     * Verifica si el usuario puede realizar una acción según su nivel
     */
    public function puedeRealizarAccion(string $nivelRequerido): bool
    {
        $niveles = [
            'usuario' => 1,
            'moderador' => 2,
            'administrador' => 3,
            'super_admin' => 4
        ];
        
        $nivelUsuario = $niveles[$this->nivel] ?? 0;
        $nivelReq = $niveles[$nivelRequerido] ?? 999;
        
        return $nivelUsuario >= $nivelReq;
    }
    
    /**
     * Obtiene estadísticas básicas del usuario
     */
    public function getEstadisticas(): array
    {
        return [
            'dias_registrado' => Carbon::parse($this->fecha_registro)->diffInDays(Carbon::now()),
            'ultimo_login_hace' => $this->ultimo_login 
                ? Carbon::parse($this->ultimo_login)->diffForHumans() 
                : 'Nunca',
            'notificaciones_pendientes' => $this->notificacionesNoLeidas()->count(),
            'email_verificado' => $this->email_verificado,
            'tiene_2fa' => $this->tiene2FA(),
            'esta_bloqueado' => $this->isBlocked(),
        ];
    }
    
    /**
     * Busca usuarios por diferentes criterios
     */
    public static function buscar(string $termino): \App\Http\Support\Collection
    {
        return static::where(function($query) use ($termino) {
            $query->where('nombre', 'LIKE', "%{$termino}%")
                  ->orWhere('apellido', 'LIKE', "%{$termino}%")
                  ->orWhere('email', 'LIKE', "%{$termino}%")
                  ->orWhere('telefono', 'LIKE', "%{$termino}%");
        })->where('activo', true)->get();
    }
    
    /**
     * Obtiene usuarios que cumplen años en un rango de días
     */
    public static function cumpleanosProximos(int $dias = 7): \App\Http\Support\Collection
    {
        $hoy = Carbon::now();
        $fechaLimite = $hoy->copy()->addDays($dias);
        
        return static::whereNotNull('fecha_nac')
            ->where('activo', true)
            ->get()
            ->filter(function($user) use ($hoy, $fechaLimite) {
                if (!$user->fecha_nac) return false;
                
                $cumpleanos = Carbon::parse($user->proximo_cumpleanos);
                return $cumpleanos->between($hoy, $fechaLimite);
            });
    }
    
    /**
     * Valida que los datos del usuario estén completos
     */
    public function tienePerfilCompleto(): bool
    {
        $camposRequeridos = ['nombre', 'apellido', 'email', 'telefono'];
        
        foreach ($camposRequeridos as $campo) {
            if (empty($this->$campo)) {
                return false;
            }
        }
        
        return true;
    }
    
    /**
     * Obtiene el porcentaje de completitud del perfil
     */
    public function getPorcentajePerfilCompleto(): float
    {
        $camposTotales = [
            'nombre', 'apellido', 'email', 'telefono', 
            'fecha_nac', 'avatar', 'ocupacion', 'empresa'
        ];
        
        $camposCompletos = 0;
        
        foreach ($camposTotales as $campo) {
            if (!empty($this->$campo)) {
                $camposCompletos++;
            }
        }
        
        return round(($camposCompletos / count($camposTotales)) * 100);
    }
    

    /**
     * Prepara el modelo para la serialización.
     */
    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }
}