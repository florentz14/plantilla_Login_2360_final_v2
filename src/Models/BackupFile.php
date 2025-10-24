<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Modelo para la tabla backup_files
 * 
 * @property int $id
 * @property string $backup_name
 * @property string $backup_type
 * @property string $file_path
 * @property string $file_name
 * @property int|null $file_size
 * @property string|null $file_extension
 * @property string $backup_location
 * @property string $status
 * @property bool $compressed
 * @property bool $encrypted
 * @property string|null $retention_until
 * @property int|null $created_by_user_id
 * @property string $created_at
 * @property string $updated_at
 */
class BackupFile extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'backup_files';
    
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
        'file_path',
        'file_name',
        'file_size',
        'file_extension',
        'backup_location',
        'status',
        'compressed',
        'encrypted',
        'retention_until',
        'created_by_user_id',
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'id' => 'integer',
        'file_size' => 'integer',
        'compressed' => 'boolean',
        'encrypted' => 'boolean',
        'retention_until' => 'datetime',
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
     * Estados de archivo
     */
    public const STATUSES = [
        'active' => 'Activo',
        'deleted' => 'Eliminado',
        'moved' => 'Movido'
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
     * Registrar un nuevo archivo de backup
     */
    public static function registerBackup(array $data): self
    {
        return static::create([
            'backup_name' => $data['backup_name'],
            'backup_type' => $data['backup_type'] ?? 'full',
            'file_path' => $data['file_path'],
            'file_name' => $data['file_name'],
            'file_size' => $data['file_size'] ?? null,
            'file_extension' => $data['file_extension'] ?? null,
            'backup_location' => $data['backup_location'] ?? 'local',
            'compressed' => $data['compressed'] ?? false,
            'encrypted' => $data['encrypted'] ?? false,
            'retention_until' => $data['retention_until'] ?? null,
            'created_by_user_id' => $data['created_by_user_id'] ?? null,
        ]);
    }
    
    /**
     * Obtener backups por tipo
     */
    public static function getByType(string $type): \Illuminate\Database\Eloquent\Collection
    {
        return static::where('backup_type', $type)
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->get();
    }
    
    /**
     * Obtener backups por ubicación
     */
    public static function getByLocation(string $location): \Illuminate\Database\Eloquent\Collection
    {
        return static::where('backup_location', $location)
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->get();
    }
    
    /**
     * Obtener backups recientes
     */
    public static function getRecent(int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return static::where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
    
    /**
     * Obtener estadísticas de backups
     */
    public static function getStats(): array
    {
        $total = static::where('status', 'active')->count();
        $byType = static::where('status', 'active')
            ->selectRaw('backup_type, COUNT(*) as count')
            ->groupBy('backup_type')
            ->pluck('count', 'backup_type')
            ->toArray();
        
        $totalSize = static::where('status', 'active')
            ->whereNotNull('file_size')
            ->sum('file_size');
        
        $byLocation = static::where('status', 'active')
            ->selectRaw('backup_location, COUNT(*) as count')
            ->groupBy('backup_location')
            ->pluck('count', 'backup_location')
            ->toArray();
        
        return [
            'total' => $total,
            'by_type' => $byType,
            'by_location' => $byLocation,
            'total_size' => $totalSize,
            'total_size_formatted' => static::formatBytes($totalSize),
        ];
    }
    
    /**
     * Verificar si el archivo existe
     */
    public function exists(): bool
    {
        return file_exists($this->file_path);
    }
    
    /**
     * Obtener el tamaño actual del archivo
     */
    public function getCurrentSize(): int
    {
        if ($this->exists()) {
            return filesize($this->file_path);
        }
        return 0;
    }
    
    /**
     * Obtener la fecha de modificación del archivo
     */
    public function getFileModifiedAt(): ?string
    {
        if ($this->exists()) {
            return date('Y-m-d H:i:s', filemtime($this->file_path));
        }
        return null;
    }
    
    /**
     * Marcar como eliminado
     */
    public function markAsDeleted(): bool
    {
        return $this->update(['status' => 'deleted']);
    }
    
    /**
     * Marcar como movido
     */
    public function markAsMoved(string $newPath = null): bool
    {
        $data = ['status' => 'moved'];
        if ($newPath) {
            $data['file_path'] = $newPath;
        }
        return $this->update($data);
    }
    
    /**
     * Limpiar backups expirados
     */
    public static function cleanExpired(): int
    {
        $expired = static::where('retention_until', '<', now())
            ->where('status', 'active')
            ->get();
        
        $deleted = 0;
        foreach ($expired as $backup) {
            if (static::deleteBackupFile($backup)) {
                $backup->markAsDeleted();
                $deleted++;
            }
        }
        
        return $deleted;
    }
    
    /**
     * Eliminar archivo de backup
     */
    public static function deleteBackupFile(BackupFile $backup): bool
    {
        try {
            if (file_exists($backup->file_path)) {
                return unlink($backup->file_path);
            }
            return true; // Archivo ya no existe
        } catch (\Exception $e) {
            error_log("Error deleting backup file: " . $e->getMessage());
            return false;
        }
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
            ->where('status', 'active')
            ->orderBy('retention_until', 'asc')
            ->get();
    }
    
    /**
     * Obtener backups por rango de fechas
     */
    public static function getByDateRange(string $startDate, string $endDate): \Illuminate\Database\Eloquent\Collection
    {
        return static::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->get();
    }
    
    /**
     * Obtener backups por usuario
     */
    public static function getByUser(int $userId): \Illuminate\Database\Eloquent\Collection
    {
        return static::where('created_by_user_id', $userId)
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->get();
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
            'file_path' => $this->file_path,
            'file_name' => $this->file_name,
            'file_size' => $this->file_size,
            'file_size_formatted' => $this->file_size ? self::formatBytes($this->file_size) : 'N/A',
            'file_extension' => $this->file_extension,
            'location' => $this->backup_location,
            'location_label' => self::LOCATIONS[$this->backup_location] ?? $this->backup_location,
            'status' => $this->status,
            'status_label' => self::STATUSES[$this->status] ?? $this->status,
            'compressed' => $this->compressed,
            'encrypted' => $this->encrypted,
            'retention_until' => $this->retention_until,
            'created_by' => $this->createdBy ? $this->createdBy->name : 'Sistema',
            'exists' => $this->exists(),
            'current_size' => $this->getCurrentSize(),
            'current_size_formatted' => self::formatBytes($this->getCurrentSize()),
            'file_modified_at' => $this->getFileModifiedAt(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
    
    /**
     * Obtener la URL de descarga del backup
     */
    public function getDownloadUrl(): string
    {
        if ($this->backup_location === 'local') {
            return url('/backups/download/' . $this->id);
        }
        
        // Para otros tipos de ubicación, implementar lógica específica
        return '#';
    }
    
    /**
     * Verificar si el backup está expirado
     */
    public function isExpired(): bool
    {
        return $this->retention_until && $this->retention_until < now();
    }
    
    /**
     * Obtener días hasta expiración
     */
    public function getDaysUntilExpiration(): ?int
    {
        if (!$this->retention_until) {
            return null;
        }
        
        $days = now()->diffInDays($this->retention_until, false);
        return $days > 0 ? $days : 0;
    }
}
