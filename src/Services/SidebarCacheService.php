<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\SidebarMenu;
use App\Models\Permiso;

/**
 * Sidebar Cache Service
 * 
 * Servicio para manejar el caché del sidebar y mejorar el rendimiento
 * de las consultas frecuentes a la base de datos
 * 
 * @version 1.0.0
 * @author Florentino Baez
 */
class SidebarCacheService
{
    private $sidebarMenu;
    private $permiso;
    private $cacheDir;
    private $cacheTimeout;

    public function __construct()
    {
        $this->sidebarMenu = new SidebarMenu();
        $this->permiso = new Permiso();
        $this->cacheDir = __DIR__ . '/../../storage/cache/sidebar/';
        $this->cacheTimeout = 3600; // 1 hora
        
        // Crear directorio de caché si no existe
        if (!is_dir($this->cacheDir)) {
            mkdir($this->cacheDir, 0755, true);
        }
    }

    /**
     * Obtiene los menús con caché
     */
    public function getMenusForUser(array $userPermissions = []): array
    {
        $cacheKey = 'menus_user_' . md5(serialize($userPermissions));
        $cachedData = $this->getFromCache($cacheKey);
        
        if ($cachedData !== false) {
            return $cachedData;
        }
        
        // Obtener datos frescos
        if (empty($userPermissions)) {
            $menus = $this->sidebarMenu->getHierarchicalMenu();
        } else {
            $menus = $this->sidebarMenu->getMenusForUser($userPermissions);
        }
        
        // Guardar en caché
        $this->saveToCache($cacheKey, $menus);
        
        return $menus;
    }

    /**
     * Obtiene estadísticas con caché
     */
    public function getStats(): array
    {
        $cacheKey = 'sidebar_stats';
        $cachedData = $this->getFromCache($cacheKey);
        
        if ($cachedData !== false) {
            return $cachedData;
        }
        
        $stats = $this->sidebarMenu->getStats();
        $this->saveToCache($cacheKey, $stats);
        
        return $stats;
    }

    /**
     * Obtiene permisos disponibles con caché
     */
    public function getAvailablePermissions(): array
    {
        $cacheKey = 'available_permissions';
        $cachedData = $this->getFromCache($cacheKey);
        
        if ($cachedData !== false) {
            return $cachedData;
        }
        
        $permissions = $this->permiso->getAll();
        $this->saveToCache($cacheKey, $permissions);
        
        return $permissions;
    }

    /**
     * Limpia el caché completo
     */
    public function clearCache(): bool
    {
        $files = glob($this->cacheDir . '*.cache');
        
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
        
        return true;
    }

    /**
     * Limpia caché específico
     */
    public function clearCacheKey(string $key): bool
    {
        $cacheFile = $this->cacheDir . $key . '.cache';
        
        if (is_file($cacheFile)) {
            return unlink($cacheFile);
        }
        
        return true;
    }

    /**
     * Invalida caché relacionado con menús
     */
    public function invalidateMenuCache(): bool
    {
        $patterns = [
            'menus_user_*.cache',
            'sidebar_stats.cache',
            'available_permissions.cache'
        ];
        
        foreach ($patterns as $pattern) {
            $files = glob($this->cacheDir . $pattern);
            foreach ($files as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }
        }
        
        return true;
    }

    /**
     * Obtiene datos del caché
     */
    private function getFromCache(string $key)
    {
        $cacheFile = $this->cacheDir . $key . '.cache';
        
        if (!is_file($cacheFile)) {
            return false;
        }
        
        // Verificar si el caché ha expirado
        if (time() - filemtime($cacheFile) > $this->cacheTimeout) {
            unlink($cacheFile);
            return false;
        }
        
        $content = file_get_contents($cacheFile);
        return unserialize($content);
    }

    /**
     * Guarda datos en caché
     */
    private function saveToCache(string $key, $data): bool
    {
        $cacheFile = $this->cacheDir . $key . '.cache';
        $content = serialize($data);
        
        return file_put_contents($cacheFile, $content) !== false;
    }

    /**
     * Obtiene información del caché
     */
    public function getCacheInfo(): array
    {
        $files = glob($this->cacheDir . '*.cache');
        $totalSize = 0;
        $fileCount = 0;
        $oldestFile = null;
        $newestFile = null;
        
        foreach ($files as $file) {
            if (is_file($file)) {
                $totalSize += filesize($file);
                $fileCount++;
                
                $mtime = filemtime($file);
                
                if ($oldestFile === null || $mtime < $oldestFile) {
                    $oldestFile = $mtime;
                }
                
                if ($newestFile === null || $mtime > $newestFile) {
                    $newestFile = $mtime;
                }
            }
        }
        
        return [
            'total_files' => $fileCount,
            'total_size' => $totalSize,
            'total_size_formatted' => $this->formatBytes($totalSize),
            'oldest_file' => $oldestFile ? date('Y-m-d H:i:s', $oldestFile) : null,
            'newest_file' => $newestFile ? date('Y-m-d H:i:s', $newestFile) : null,
            'cache_timeout' => $this->cacheTimeout,
            'cache_dir' => $this->cacheDir
        ];
    }

    /**
     * Formatea bytes a formato legible
     */
    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        
        $bytes /= pow(1024, $pow);
        
        return round($bytes, 2) . ' ' . $units[$pow];
    }

    /**
     * Optimiza el caché eliminando archivos expirados
     */
    public function optimizeCache(): array
    {
        $files = glob($this->cacheDir . '*.cache');
        $removedCount = 0;
        $removedSize = 0;
        
        foreach ($files as $file) {
            if (is_file($file)) {
                // Verificar si el archivo ha expirado
                if (time() - filemtime($file) > $this->cacheTimeout) {
                    $size = filesize($file);
                    if (unlink($file)) {
                        $removedCount++;
                        $removedSize += $size;
                    }
                }
            }
        }
        
        return [
            'removed_files' => $removedCount,
            'removed_size' => $removedSize,
            'removed_size_formatted' => $this->formatBytes($removedSize)
        ];
    }

    /**
     * Establece el tiempo de expiración del caché
     */
    public function setCacheTimeout(int $seconds): void
    {
        $this->cacheTimeout = $seconds;
    }

    /**
     * Obtiene el tiempo de expiración del caché
     */
    public function getCacheTimeout(): int
    {
        return $this->cacheTimeout;
    }
}
