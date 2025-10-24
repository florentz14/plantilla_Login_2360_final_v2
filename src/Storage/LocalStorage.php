<?php

declare(strict_types=1);

namespace App\Storage;

class LocalStorage implements StorageInterface
{
    /**
     * @var string Directorio base para el almacenamiento
     */
    private string $basePath;
    
    /**
     * @var string URL base para los archivos
     */
    private string $baseUrl;
    
    /**
     * @var int Permisos para directorios
     */
    private int $directoryPermissions = 0755;
    
    /**
     * @var array Tipos MIME comunes
     */
    private array $mimeTypes = [
        'txt' => 'text/plain',
        'htm' => 'text/html',
        'html' => 'text/html',
        'php' => 'text/html',
        'css' => 'text/css',
        'js' => 'application/javascript',
        'json' => 'application/json',
        'xml' => 'application/xml',
        'swf' => 'application/x-shockwave-flash',
        'flv' => 'video/x-flv',
        'png' => 'image/png',
        'jpe' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'jpg' => 'image/jpeg',
        'gif' => 'image/gif',
        'bmp' => 'image/bmp',
        'ico' => 'image/vnd.microsoft.icon',
        'tiff' => 'image/tiff',
        'tif' => 'image/tiff',
        'svg' => 'image/svg+xml',
        'svgz' => 'image/svg+xml',
        'zip' => 'application/zip',
        'rar' => 'application/x-rar-compressed',
        'exe' => 'application/x-msdownload',
        'msi' => 'application/x-msdownload',
        'cab' => 'application/vnd.ms-cab-compressed',
        'mp3' => 'audio/mpeg',
        'qt' => 'video/quicktime',
        'mov' => 'video/quicktime',
        'pdf' => 'application/pdf',
        'psd' => 'image/vnd.adobe.photoshop',
        'ai' => 'application/postscript',
        'eps' => 'application/postscript',
        'ps' => 'application/postscript',
        'doc' => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'xls' => 'application/vnd.ms-excel',
        'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'ppt' => 'application/vnd.ms-powerpoint',
        'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
    ];
    
    public function __construct(string $basePath, string $baseUrl = '')
    {
        $this->basePath = rtrim($basePath, '/\\');
        $this->baseUrl = rtrim($baseUrl, '/');
        
        // Asegurar que el directorio base exista (solo si no está vacío)
        if (!empty($this->basePath) && !is_dir($this->basePath)) {
            mkdir($this->basePath, $this->directoryPermissions, true);
        }
    }
    
    /**
     * {@inheritdoc}
     */
    public function store(string $sourcePath, string $destinationPath): string
    {
        $destinationPath = $this->normalizePath($destinationPath);
        $fullPath = $this->getFullPath($destinationPath);
        
        // Crear directorio si no existe
        $directory = dirname($fullPath);
        if (!is_dir($directory)) {
            $this->ensureDirectoryExists(dirname($destinationPath));
        }
        
        if (!copy($sourcePath, $fullPath)) {
            throw new \RuntimeException("No se pudo guardar el archivo: {$destinationPath}");
        }
        
        return $destinationPath;
    }
    
    /**
     * {@inheritdoc}
     */
    public function delete(string $path): bool
    {
        $fullPath = $this->getFullPath($path);
        
        if (!file_exists($fullPath)) {
            return false;
        }
        
        return unlink($fullPath);
    }
    
    /**
     * {@inheritdoc}
     */
    public function exists(string $path): bool
    {
        return file_exists($this->getFullPath($path));
    }
    
    /**
     * {@inheritdoc}
     */
    public function getUrl(string $path): string
    {
        if (empty($this->baseUrl)) {
            return $path;
        }
        
        return $this->baseUrl . '/' . ltrim($path, '/');
    }
    
    /**
     * {@inheritdoc}
     */
    public function getContent(string $path): string
    {
        $fullPath = $this->getFullPath($path);
        
        if (!file_exists($fullPath)) {
            throw new \RuntimeException("El archivo no existe: {$path}");
        }
        
        $content = file_get_contents($fullPath);
        
        if ($content === false) {
            throw new \RuntimeException("No se pudo leer el archivo: {$path}");
        }
        
        return $content;
    }
    
    /**
     * {@inheritdoc}
     */
    public function getSize(string $path): int
    {
        $fullPath = $this->getFullPath($path);
        
        if (!file_exists($fullPath)) {
            throw new \RuntimeException("El archivo no existe: {$path}");
        }
        
        return filesize($fullPath);
    }
    
    /**
     * {@inheritdoc}
     */
    public function getMimeType(string $path): string
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        
        if (isset($this->mimeTypes[$extension])) {
            return $this->mimeTypes[$extension];
        }
        
        // Si no está en la lista, intentar detectarlo
        $fullPath = $this->getFullPath($path);
        
        if (function_exists('finfo_file') && file_exists($fullPath)) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $fullPath);
            finfo_close($finfo);
            
            if ($mimeType !== false) {
                return $mimeType;
            }
        }
        
        // Tipo por defecto
        return 'application/octet-stream';
    }
    
    /**
     * {@inheritdoc}
     */
    public function ensureDirectoryExists(string $directory): bool
    {
        $fullPath = $this->getFullPath($directory);
        
        if (!is_dir($fullPath)) {
            return mkdir($fullPath, $this->directoryPermissions, true);
        }
        
        return true;
    }
    
    /**
     * Obtiene la ruta base del storage
     */
    public function getBasePath(): string
    {
        return $this->basePath;
    }
    
    /**
     * Obtiene la ruta completa al archivo
     */
    private function getFullPath(string $path): string
    {
        $path = $this->normalizePath($path);
        $fullPath = $this->basePath . '/' . ltrim($path, '/');
        
        // Prevenir directory traversal
        $fullPath = realpath(dirname($fullPath)) . '/' . basename($fullPath);
        
        if (strpos($fullPath, $this->basePath) !== 0) {
            throw new \RuntimeException('Ruta de archivo no permitida');
        }
        
        return $fullPath;
    }
    
    /**
     * Normaliza la ruta del archivo
     */
    private function normalizePath(string $path): string
    {
        // Reemplazar barras invertidas por barras normales
        $path = str_replace('\\', '/', $path);
        
        // Eliminar múltiples barras y barras al inicio/final
        $path = preg_replace('#/+#', '/', $path);
        $path = trim($path, '/');
        
        return $path;
    }
}
