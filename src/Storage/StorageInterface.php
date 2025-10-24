<?php

declare(strict_types=1);

namespace App\Storage;

interface StorageInterface
{
    /**
     * Almacena un archivo
     * 
     * @param string $sourcePath Ruta completa al archivo temporal subido
     * @param string $destinationPath Ruta de destino relativa al directorio base
     * @return string Ruta relativa del archivo guardado
     * @throws \RuntimeException Si no se puede guardar el archivo
     */
    public function store(string $sourcePath, string $destinationPath): string;
    
    /**
     * Elimina un archivo
     * 
     * @param string $path Ruta relativa del archivo
     * @return bool True si se eliminó correctamente, false en caso contrario
     */
    public function delete(string $path): bool;
    
    /**
     * Verifica si un archivo existe
     */
    public function exists(string $path): bool;
    
    /**
     * Obtiene la URL pública de un archivo
     */
    public function getUrl(string $path): string;
    
    /**
     * Obtiene el contenido de un archivo
     */
    public function getContent(string $path): string;
    
    /**
     * Obtiene el tamaño de un archivo en bytes
     */
    public function getSize(string $path): int;
    
    /**
     * Obtiene el tipo MIME de un archivo
     */
    public function getMimeType(string $path): string;
    
    /**
     * Crea un directorio si no existe
     */
    public function ensureDirectoryExists(string $directory): bool;
}
