<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Http\Controllers\LanguageController;

/**
 * Middleware para manejo de idiomas
 * 
 * Este middleware se encarga de:
 * - Detectar y establecer el idioma actual
 * - Configurar el locale del sistema
 * - Hacer disponible el idioma globalmente
 * 
 * @version 1.0.0
 * @author Sistema de Gestión
 */
class LanguageMiddleware
{
    /**
     * Procesar la request y establecer el idioma
     * 
     * @return void
     */
    public function handle()
    {
        // Establecer el idioma usando el controlador de idiomas
        LanguageController::setLanguageMiddleware();
    }

    /**
     * Obtener el idioma actual
     * 
     * @return string
     */
    public static function getCurrentLanguage(): string
    {
        return $GLOBALS['language_code'] ?? 'es';
    }

    /**
     * Obtener información completa del idioma actual
     * 
     * @return array|null
     */
    public static function getCurrentLanguageInfo(): ?array
    {
        return $GLOBALS['current_language'] ?? null;
    }
}
