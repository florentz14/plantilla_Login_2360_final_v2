<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Modelo para la tabla system_backups
 * 
 * @property int $id
 * @property string $backup_name
 * @property string $backup_type
 * @property int|null $backup_size
 * @property string $backup_path
 * @property string $backup_location
 * @property string $status
 * @property bool $compressed
 * @property bool $encrypted
 * @property string|null $retention_until
 * @property int|null $created_by_user_id
 * @property string|null $started_at
 * @property string|null $completed_at
 * @property string|null $error_message
 * @property array|null $metadata
 * @property string $created_at
 * @property string $updated_at
 */
class SystemBackup extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'system_backups';
    
    /**
     * @var string Clave primaria
     */
    protected string $primaryKey = 'id';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'backup_name',
        'backup_type',
        'backup_size',
        'backup_path',
        'backup_location',
        'status',
        'compressed',
        'encrypted',
        'retention_until',
        'created_by_user_id',
        'started_at',
        'completed_at',
        'error_message',
        'metadata',
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'id' => 'integer',
        'backup_size' => 'integer',
        'compressed' => 'boolean',
        'encrypted' => 'boolean',
        'metadata' => 'array',
        'retention_until' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    /**
     * Tipos de backup disponibles
     */
    public const BACKUP_TYPES = [
        'full' => 'Backup Completo',
        'database' => 'Solo Base de Datos',
        'files' => 'Solo Archivos',
        'custom' => 'Personalizado'
    ];
    
    /**
     * Estados de backup
     */
    public const STATUSES = [
        'pending' => 'Pendiente',
        'in_progress' => 'En Progreso',
        'completed' => 'Completado',
        'failed' => 'Fallido',
        'cancelled' => 'Cancelado'
    ];
    
    /**
     * Ubicaciones de backup
     */
    public const LOCATIONS = [
        'local' => 'Local',
        's3' => 'Amazon S3',
        'ftp' => 'FTP',
        'sftp' => 'SFTP'
    ];
    
    /**
     * Relación con el usuario que creó el backup
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
    
    /**
     * Relación con los logs del backup
     */
    public function logs()
    {
        return $this->hasMany(BackupLog::class, 'backup_id');
    }
    
    /**
     * Crear un nuevo backup
     */
    public static function createBackup(array $data): self
    {
        $backup = static::create([
            'backup_name' => $data['backup_name'],
            'backup_type' => $data['backup_type'] ?? 'full',
            'backup_path' => $data['backup_path'],
            'backup_location' => $data['backup_location'] ?? 'local',
            'status' => 'pending',
            'compressed' => $data['compressed'] ?? true,
            'encrypted' => $data['encrypted'] ?? false,
            'retention_until' => $data['retention_until'] ?? null,
            'created_by_user_id' => $data['created_by_user_id'] ?? null,
            'metadata' => $data['metadata'] ?? null,
        ]);
        
        return $backup;
    }
    
    /**
     * Iniciar el proceso de backup
     */
    public function start(): bool
    {
        $this->update([
            'status' => 'in_progress',
            'started_at' => now(),
        ]);
        
        return true;
    }
    
    /**
     * Completar el backup
     */
    public function complete(int $size = null): bool
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
            'backup_size' => $size,
        ]);
        
        return true;
    }
    
    /**
     * Marcar el backup como fallido
     */
    public function fail(string $errorMessage = null): bool
    {
        $this->update([
            'status' => 'failed',
            'completed_at' => now(),
            'error_message' => $errorMessage,
        ]);
        
        return true;
    }
    
    /**
     * Cancelar el backup
     */
    public function cancel(): bool
    {
        $this->update([
            'status' => 'cancelled',
            'completed_at' => now(),
        ]);
        
        return true;
    }
    
    /**
     * Obtener backups por estado
     */
    public static function getByStatus(string $status): \Illuminate\Database\Eloquent\Collection
    {
        return static::where('status', $status)->orderBy('created_at', 'desc')->get();
    }
    
    /**
     * Obtener backups por tipo
     */
    public static function getByType(string $type): \Illuminate\Database\Eloquent\Collection
    {
        return static::where('backup_type', $type)->orderBy('created_at', 'desc')->get();
    }
    
    /**
     * Obtener backups recientes
     */
    public static function getRecent(int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return static::orderBy('created_at', 'desc')->limit($limit)->get();
    }
    
    /**
     * Obtener estadísticas de backups
     */
    public static function getStats(): array
    {
        $total = static::count();
        $completed = static::where('status', 'completed')->count();
        $failed = static::where('status', 'failed')->count();
        $inProgress = static::where('status', 'in_progress')->count();
        $pending = static::where('status', 'pending')->count();
        
        $totalSize = static::where('status', 'completed')
            ->whereNotNull('backup_size')
            ->sum('backup_size');
        
        return [
            'total' => $total,
            'completed' => $completed,
            'failed' => $failed,
            'in_progress' => $inProgress,
            'pending' => $pending,
            'success_rate' => $total > 0 ? round(($completed / $total) * 100, 2) : 0,
            'total_size' => $totalSize,
            'total_size_formatted' => static::formatBytes($totalSize),
        ];
    }
    
    /**
     * Limpiar backups expirados
     */
    public static function cleanExpired(): int
    {
        $expired = static::where('retention_until', '<', now())
            ->where('status', 'completed')
            ->get();
        
        $deleted = 0;
        foreach ($expired as $backup) {
            if (static::deleteBackupFile($backup)) {
                $backup->delete();
                $deleted++;
            }
        }
        
        return $deleted;
    }
    
    /**
     * Eliminar archivo de backup
     */
    public static function deleteBackupFile(SystemBackup $backup): bool
    {
        try {
            if (file_exists($backup->backup_path)) {
                return unlink($backup->backup_path);
            }
            return true; // Archivo ya no existe
        } catch (\Exception $e) {
            error_log("Error deleting backup file: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Verificar si el backup existe
     */
    public function exists(): bool
    {
        return file_exists($this->backup_path);
    }
    
    /**
     * Obtener el tamaño del archivo de backup
     */
    public function getFileSize(): int
    {
        if ($this->exists()) {
            return filesize($this->backup_path);
        }
        return 0;
    }
    
    /**
     * Obtener la fecha de modificación del archivo
     */
    public function getFileModifiedAt(): ?string
    {
        if ($this->exists()) {
            return date('Y-m-d H:i:s', filemtime($this->backup_path));
        }
        return null;
    }
    
    /**
     * Formatear bytes a formato legible
     */
    public static function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
    
    /**
     * Obtener backups que necesitan limpieza
     */
    public static function getExpiredBackups(): \Illuminate\Database\Eloquent\Collection
    {
        return static::where('retention_until', '<', now())
            ->where('status', 'completed')
            ->orderBy('retention_until', 'asc')
            ->get();
    }
    
    /**
     * Obtener backups por rango de fechas
     */
    public static function getByDateRange(string $startDate, string $endDate): \Illuminate\Database\Eloquent\Collection
    {
        return static::whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->get();
    }
    
    /**
     * Obtener backups por usuario
     */
    public static function getByUser(int $userId): \Illuminate\Database\Eloquent\Collection
    {
        return static::where('created_by_user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }
    
    /**
     * Obtener el progreso del backup (si está en progreso)
     */
    public function getProgress(): int
    {
        if ($this->status !== 'in_progress') {
            return $this->status === 'completed' ? 100 : 0;
        }
        
        // Aquí podrías implementar lógica para obtener el progreso real
        // Por ejemplo, leyendo un archivo de progreso o consultando logs
        return 0;
    }
    
    /**
     * Obtener información detallada del backup
     */
    public function getDetails(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->backup_name,
            'type' => $this->backup_type,
            'type_label' => self::BACKUP_TYPES[$this->backup_type] ?? $this->backup_type,
            'status' => $this->status,
            'status_label' => self::STATUSES[$this->status] ?? $this->status,
            'location' => $this->backup_location,
            'location_label' => self::LOCATIONS[$this->backup_location] ?? $this->backup_location,
            'path' => $this->backup_path,
            'size' => $this->backup_size,
            'size_formatted' => $this->backup_size ? self::formatBytes($this->backup_size) : 'N/A',
            'compressed' => $this->compressed,
            'encrypted' => $this->encrypted,
            'retention_until' => $this->retention_until,
            'created_by' => $this->createdBy ? $this->createdBy->name : 'Sistema',
            'started_at' => $this->started_at,
            'completed_at' => $this->completed_at,
            'duration' => $this->getDuration(),
            'error_message' => $this->error_message,
            'exists' => $this->exists(),
            'progress' => $this->getProgress(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
    
    /**
     * Obtener la duración del backup
     */
    public function getDuration(): ?string
    {
        if (!$this->started_at) {
            return null;
        }
        
        $endTime = $this->completed_at ?? now();
        $duration = $this->started_at->diffInSeconds($endTime);
        
        if ($duration < 60) {
            return $duration . ' segundos';
        } elseif ($duration < 3600) {
            return round($duration / 60, 1) . ' minutos';
        } else {
            return round($duration / 3600, 1) . ' horas';
        }
    }
}
