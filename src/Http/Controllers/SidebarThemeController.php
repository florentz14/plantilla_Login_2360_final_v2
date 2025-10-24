<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Exception;

/**
 * Sidebar Theme Controller
 * 
 * Maneja la gestión de temas personalizados del sidebar:
 * - Cambio de temas
 * - Personalización de colores
 * - Gestión de preferencias del usuario
 * 
 * @version 1.0.0
 * @author Florentino Baez
 */
class SidebarThemeController extends Controller
{
    /**
     * Muestra la página de gestión de temas del sidebar
     */
    public function index()
    {
        try {
            // Verificar permisos de administración usando helper
            if (!canManageSidebar()) {
                flash_error('Acceso denegado para gestionar temas del sidebar');
                return $this->redirect('/dashboard');
            }

            // Obtener tema actual del usuario usando helper
            $currentTheme = getCurrentSidebarTheme();
            
            // Obtener todos los temas disponibles
            $availableThemes = getSidebarThemes();
            
            // Obtener estadísticas de uso de temas
            $themeStats = $this->getThemeUsageStats();

            return $this->view('pages/issues/sidebar/themes', compact(
                'currentTheme', 'availableThemes', 'themeStats'
            ));

        } catch (Exception $e) {
            flash_error('Error cargando la gestión de temas: ' . $e->getMessage());
            return $this->redirect('/dashboard');
        }
    }

    /**
     * Cambia el tema del sidebar para el usuario actual
     */
    public function changeTheme()
    {
        try {
            $theme = $this->input('theme', 'default');
            
            // Validar que el tema existe usando helper
            if (!isValidSidebarTheme($theme)) {
                throw new Exception('Tema no válido: ' . e($theme));
            }
            
            // Establecer el tema usando helper
            $success = setSidebarTheme($theme);
            
            if (!$success) {
                throw new Exception('Error al cambiar el tema');
            }
            
            $this->jsonSuccess([
                'message' => 'Tema cambiado exitosamente',
                'theme' => $theme,
                'theme_config' => getSidebarThemeConfig($theme)
            ]);

        } catch (Exception $e) {
            $this->jsonError($e->getMessage(), 400);
        }
    }

    /**
     * Obtiene la configuración de un tema específico
     */
    public function getThemeConfig()
    {
        try {
            $theme = $this->input('theme', 'default');
            $config = getSidebarThemeConfig($theme);
            
            $this->jsonSuccess($config);

        } catch (Exception $e) {
            $this->jsonError($e->getMessage(), 400);
        }
    }

    /**
     * Obtiene todos los temas disponibles
     */
    public function getAvailableThemes()
    {
        try {
            $themes = getSidebarThemes();
            $this->jsonSuccess($themes);

        } catch (Exception $e) {
            $this->jsonError($e->getMessage(), 500);
        }
    }

    /**
     * Aplica un tema personalizado (para administradores)
     */
    public function applyCustomTheme()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->userRole();

            if (!$this->canManageSidebar($userRole)) {
                return $this->jsonError('Acceso denegado', 403);
            }

            $themeData = $this->input('theme_data', []);
            
            // Validar datos del tema
            $validatedTheme = $this->validateCustomTheme($themeData);
            
            // Aplicar tema personalizado
            $success = $this->applyCustomThemeToUser($userId, $validatedTheme);
            
            if (!$success) {
                throw new Exception('Error al aplicar el tema personalizado');
            }
            
            $this->jsonSuccess([
                'message' => 'Tema personalizado aplicado exitosamente',
                'theme' => $validatedTheme
            ]);

        } catch (Exception $e) {
            $this->jsonError($e->getMessage(), 400);
        }
    }

    /**
     * Resetea el tema del usuario al tema por defecto
     */
    public function resetTheme()
    {
        try {
            $userId = $this->userId();
            
            // Resetear al tema por defecto
            $success = setSidebarTheme('default');
            
            if (!$success) {
                throw new Exception('Error al resetear el tema');
            }
            
            $this->jsonSuccess([
                'message' => 'Tema reseteado al tema por defecto',
                'theme' => 'default',
                'theme_config' => getSidebarThemeConfig('default')
            ]);

        } catch (Exception $e) {
            $this->jsonError($e->getMessage(), 400);
        }
    }

    /**
     * Obtiene estadísticas de uso de temas
     */
    public function getThemeStats()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->userRole();

            if (!$this->canManageSidebar($userRole)) {
                return $this->jsonError('Acceso denegado', 403);
            }

            $stats = $this->getThemeUsageStats();
            $this->jsonSuccess($stats);

        } catch (Exception $e) {
            $this->jsonError($e->getMessage(), 500);
        }
    }

    /**
     * Preview de un tema (sin aplicarlo)
     */
    public function previewTheme()
    {
        try {
            $theme = $this->input('theme', 'default');
            $config = getSidebarThemeConfig($theme);
            
            // Generar CSS del tema
            $css = applySidebarTheme($theme);
            
            $this->jsonSuccess([
                'theme' => $theme,
                'config' => $config,
                'css' => $css
            ]);

        } catch (Exception $e) {
            $this->jsonError($e->getMessage(), 400);
        }
    }

    /**
     * Exporta la configuración de temas
     */
    public function exportThemes()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->userRole();

            if (!$this->canManageSidebar($userRole)) {
                return $this->redirectWithError('Acceso denegado', '/dashboard');
            }

            $themes = getSidebarThemes();
            $currentTheme = getCurrentSidebarTheme();
            
            $exportData = [
                'export_date' => date('Y-m-d H:i:s'),
                'current_theme' => $currentTheme,
                'available_themes' => $themes,
                'version' => '1.0.0'
            ];
            
            $filename = 'sidebar-themes-' . date('Y-m-d') . '.json';
            
            header('Content-Type: application/json');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            echo json_encode($exportData, JSON_PRETTY_PRINT);
            exit;

        } catch (Exception $e) {
            $this->setFlashMessage('error', $e->getMessage());
            return $this->redirect('/admin/sidebar/themes');
        }
    }

    /**
     * Importa configuración de temas
     */
    public function importThemes()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->userRole();

            if (!$this->canManageSidebar($userRole)) {
                return $this->redirectWithError('Acceso denegado', '/dashboard');
            }

            // Esta funcionalidad requeriría implementar un sistema de importación
            // Por ahora, solo mostramos un mensaje
            $this->setFlashMessage('info', 'Funcionalidad de importación en desarrollo');
            return $this->redirect('/admin/sidebar/themes');

        } catch (Exception $e) {
            $this->setFlashMessage('error', $e->getMessage());
            return $this->redirect('/admin/sidebar/themes');
        }
    }

    /**
     * Obtiene estadísticas de uso de temas
     */
    private function getThemeUsageStats(): array
    {
        // Esta es una implementación de ejemplo
        // En un sistema real, se consultaría la base de datos
        return [
            'total_users' => 150,
            'theme_usage' => [
                'default' => 45,
                'dark' => 32,
                'green' => 28,
                'purple' => 20,
                'red' => 15,
                'orange' => 10
            ],
            'most_popular' => 'default',
            'least_popular' => 'orange'
        ];
    }

    /**
     * Valida los datos de un tema personalizado
     */
    private function validateCustomTheme(array $themeData): array
    {
        $required = ['name', 'background', 'text_color'];
        
        foreach ($required as $field) {
            if (empty($themeData[$field])) {
                throw new Exception("El campo '{$field}' es requerido");
            }
        }
        
        // Validar formato de colores
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $themeData['text_color'])) {
            throw new Exception('El color de texto debe estar en formato hexadecimal (#RRGGBB)');
        }
        
        return [
            'name' => trim($themeData['name']),
            'description' => trim($themeData['description'] ?? 'Tema personalizado'),
            'background' => trim($themeData['background']),
            'text_color' => trim($themeData['text_color']),
            'hover_bg' => trim($themeData['hover_bg'] ?? 'hover:bg-white/10'),
            'border_color' => trim($themeData['border_color'] ?? 'border-white/20'),
            'brand_bg' => trim($themeData['brand_bg'] ?? 'bg-blue-600'),
            'brand_hover' => trim($themeData['brand_hover'] ?? 'hover:bg-blue-700')
        ];
    }

    /**
     * Aplica un tema personalizado a un usuario
     */
    private function applyCustomThemeToUser(int $userId, array $theme): bool
    {
        // Esta funcionalidad requeriría una tabla en la base de datos
        // para almacenar temas personalizados por usuario
        // Por ahora, solo actualizamos la sesión
        $_SESSION['user']['custom_sidebar_theme'] = $theme;
        return true;
    }

    /**
     * Verifica si el usuario puede gestionar el sidebar
     */
    private function canManageSidebar(string $userRole): bool
    {
        return in_array($userRole, ['administrador', 'super_admin']);
    }
}
