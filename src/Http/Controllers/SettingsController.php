<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\SystemSettings;
use App\Models\BackupFile;
use Exception;

/**
 * Settings Controller
 * 
 * Maneja todas las operaciones relacionadas con configuraciones del sistema:
 * - Configuración general del sistema
 * - Configuración de email
 * - Configuración de seguridad
 * - Configuración de temas
 * - Configuración de integraciones
 * - Configuración de backup
 */
class SettingsController extends Controller
{
    /**
     * Muestra la página principal de configuración del sistema
     */
    public function index()
    {
        try {
            return $this->view('pages/users/settings/system', [
                'title' => 'Configuración del Sistema',
                'headerTitle' => 'Configuración del Sistema',
                'headerDescription' => 'Gestiona la configuración general del sistema'
            ], 'main');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra la página principal de configuración del sistema (alias)
     */
    public function webIndex()
    {
        return $this->index();
    }

    /**
     * Muestra la configuración de email
     */
    public function email()
    {
        try {
            return $this->view('pages/users/settings/email', [
                'title' => 'Configuración de Email',
                'headerTitle' => 'Configuración de Email',
                'headerDescription' => 'Gestiona la configuración de correo electrónico del sistema'
            ], 'main');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra la configuración de email (alias)
     */
    public function webEmail()
    {
        return $this->email();
    }

    /**
     * Muestra la configuración de seguridad
     */
    public function security()
    {
        try {
            return $this->view('pages/users/settings/security', [
                'title' => 'Configuración de Seguridad',
                'headerTitle' => 'Configuración de Seguridad',
                'headerDescription' => 'Gestiona la configuración de seguridad del sistema'
            ]);
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra la configuración de seguridad (alias)
     */
    public function webSecurity()
    {
        return $this->security();
    }

    /**
     * Muestra la configuración de temas
     */
    public function webThemes()
    {
        try {
            return $this->view('pages/users/settings/themes', [
                'title' => 'Temas y Apariencia',
                'headerTitle' => 'Temas y Apariencia',
                'headerDescription' => 'Personaliza la apariencia del sistema'
            ]);
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra la configuración de integraciones
     */
    public function webIntegrations()
    {
        try {
            return $this->view('pages/users/settings/integrations', [
                'title' => 'Integraciones',
                'headerTitle' => 'Integraciones',
                'headerDescription' => 'Gestiona las integraciones del sistema'
            ]);
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra la configuración de backup
     */
    public function webBackup()
    {
        try {
            return $this->view('pages/users/settings/backup', [
                'title' => 'Backup y Restauración',
                'headerTitle' => 'Backup y Restauración',
                'headerDescription' => 'Gestiona las copias de seguridad del sistema'
            ]);
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra la configuración del usuario
     */
    public function webUserSettings()
    {
        try {
            $user = $this->getCurrentUser();
            
            return $this->view('pages/users/settings/index', [
                'title' => 'Configuración de la Cuenta',
                'headerTitle' => 'Configuración de la Cuenta',
                'headerDescription' => 'Administra la configuración de tu cuenta y preferencias',
                'user' => $user
            ]);
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Actualiza la configuración general del sistema
     */
    public function updateSystem()
    {
        try {
            $data = $this->validate([
                'system_name' => 'required|string|max:255',
                'system_url' => 'required|url|max:255',
                'timezone' => 'required|string|max:50',
                'language' => 'required|string|max:10',
                'description' => 'nullable|string|max:1000',
                'maintenance_mode' => 'boolean',
                'debug_mode' => 'boolean',
                'log_level' => 'string|in:debug,info,warning,error'
            ]);

            // Guardar configuración usando el modelo SystemSettings
            $config = [
                'system_name' => $data['system_name'],
                'system_url' => $data['system_url'],
                'timezone' => $data['timezone'],
                'language' => $data['language'],
                'description' => $data['description'] ?? '',
                'maintenance_mode' => $data['maintenance_mode'] ?? false,
                'debug_mode' => $data['debug_mode'] ?? false,
                'log_level' => $data['log_level'] ?? 'info'
            ];

            SystemSettings::setSystemConfig($config);
            
            $this->redirectWithSuccess(url('/settings'), 'Configuración del sistema actualizada exitosamente.');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Actualiza la configuración de email
     */
    public function updateEmail()
    {
        try {
            $data = $this->validate([
                'smtp_host' => 'required|string|max:255',
                'smtp_port' => 'required|integer|min:1|max:65535',
                'smtp_username' => 'required|string|max:255',
                'smtp_password' => 'required|string|max:255',
                'from_email' => 'required|email|max:255',
                'from_name' => 'required|string|max:255',
                'smtp_auth' => 'boolean',
                'smtp_ssl' => 'boolean',
                'reply_to_email' => 'nullable|email|max:255',
                'reply_to_name' => 'nullable|string|max:255',
                'charset' => 'string|max:20',
                'encoding' => 'string|max:20'
            ]);

            // Guardar configuración de email usando el modelo SystemSettings
            $config = [
                'smtp_host' => $data['smtp_host'],
                'smtp_port' => $data['smtp_port'],
                'smtp_username' => $data['smtp_username'],
                'smtp_password' => $data['smtp_password'],
                'from_email' => $data['from_email'],
                'from_name' => $data['from_name'],
                'smtp_auth' => $data['smtp_auth'] ?? true,
                'smtp_ssl' => $data['smtp_ssl'] ?? true,
                'reply_to_email' => $data['reply_to_email'] ?? '',
                'reply_to_name' => $data['reply_to_name'] ?? '',
                'charset' => $data['charset'] ?? 'UTF-8',
                'encoding' => $data['encoding'] ?? '8bit'
            ];

            SystemSettings::setEmailConfig($config);
            
            $this->redirectWithSuccess(url('/settings/email'), 'Configuración de email actualizada exitosamente.');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Actualiza la configuración de seguridad
     */
    public function updateSecurity()
    {
        try {
            $data = $this->validate([
                'session_timeout' => 'required|integer|min:1',
                'max_login_attempts' => 'required|integer|min:1|max:10',
                'lockout_duration' => 'required|integer|min:1',
                'min_password_length' => 'required|integer|min:6|max:50',
                'require_uppercase' => 'boolean',
                'require_numbers' => 'boolean',
                'require_symbols' => 'boolean',
                'two_factor_auth' => 'boolean',
                'password_expiry_days' => 'integer|min:1|max:365',
                'force_password_change' => 'boolean'
            ]);

            // Guardar configuración de seguridad usando el modelo SystemSettings
            $config = [
                'session_timeout' => $data['session_timeout'],
                'max_login_attempts' => $data['max_login_attempts'],
                'lockout_duration' => $data['lockout_duration'],
                'min_password_length' => $data['min_password_length'],
                'require_uppercase' => $data['require_uppercase'] ?? false,
                'require_numbers' => $data['require_numbers'] ?? false,
                'require_symbols' => $data['require_symbols'] ?? false,
                'two_factor_auth' => $data['two_factor_auth'] ?? false,
                'password_expiry_days' => $data['password_expiry_days'] ?? 90,
                'force_password_change' => $data['force_password_change'] ?? false
            ];

            SystemSettings::setSecurityConfig($config);
            
            $this->redirectWithSuccess(url('/settings/security'), 'Configuración de seguridad actualizada exitosamente.');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Actualiza la configuración de temas
     */
    public function updateThemes()
    {
        try {
            $data = $this->validate([
                'theme' => 'required|string|in:dark,light,auto,cyberpunk,minimal',
                'primary_color' => 'required|string|max:7',
                'secondary_color' => 'string|max:7',
                'accent_color' => 'string|max:7',
                'animations' => 'boolean',
                'compact_mode' => 'boolean',
                'sidebar_fixed' => 'boolean',
                'breadcrumbs' => 'boolean'
            ]);

            // Guardar configuración de temas usando el modelo SystemSettings
            $config = [
                'theme' => $data['theme'],
                'primary_color' => $data['primary_color'],
                'secondary_color' => $data['secondary_color'] ?? '#6B7280',
                'accent_color' => $data['accent_color'] ?? '#10B981',
                'animations' => $data['animations'] ?? true,
                'compact_mode' => $data['compact_mode'] ?? false,
                'sidebar_fixed' => $data['sidebar_fixed'] ?? true,
                'breadcrumbs' => $data['breadcrumbs'] ?? true
            ];

            SystemSettings::setThemeConfig($config);
            
            $this->redirectWithSuccess(url('/settings/themes'), 'Configuración de temas actualizada exitosamente.');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Actualiza la configuración de integraciones
     */
    public function updateIntegrations()
    {
        try {
            $data = $this->validate([
                'google_analytics' => 'boolean',
                'google_analytics_id' => 'nullable|string|max:50',
                'facebook_pixel' => 'boolean',
                'facebook_pixel_id' => 'nullable|string|max:50',
                'stripe' => 'boolean',
                'stripe_public_key' => 'nullable|string|max:255',
                'stripe_secret_key' => 'nullable|string|max:255',
                'slack' => 'boolean',
                'slack_webhook_url' => 'nullable|url|max:500'
            ]);

            // Guardar configuración de integraciones usando el modelo SystemSettings
            $config = [
                'google_analytics' => $data['google_analytics'] ?? false,
                'google_analytics_id' => $data['google_analytics_id'] ?? '',
                'facebook_pixel' => $data['facebook_pixel'] ?? false,
                'facebook_pixel_id' => $data['facebook_pixel_id'] ?? '',
                'stripe' => $data['stripe'] ?? false,
                'stripe_public_key' => $data['stripe_public_key'] ?? '',
                'stripe_secret_key' => $data['stripe_secret_key'] ?? '',
                'slack' => $data['slack'] ?? false,
                'slack_webhook_url' => $data['slack_webhook_url'] ?? ''
            ];

            SystemSettings::setIntegrationsConfig($config);
            
            $this->redirectWithSuccess(url('/settings/integrations'), 'Configuración de integraciones actualizada exitosamente.');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Actualiza la configuración de backup
     */
    public function updateBackup()
    {
        try {
            $data = $this->validate([
                'backup_frequency' => 'required|string|in:hourly,daily,weekly,monthly,manual',
                'retention_days' => 'required|integer|min:1|max:365',
                'auto_backup' => 'boolean',
                'compress_backup' => 'boolean',
                'backup_location' => 'string|in:local,s3',
                'backup_s3_bucket' => 'nullable|string|max:100',
                'backup_s3_region' => 'nullable|string|max:50',
                'backup_s3_access_key' => 'nullable|string|max:255',
                'backup_s3_secret_key' => 'nullable|string|max:255'
            ]);

            // Guardar configuración de backup usando el modelo SystemSettings
            $config = [
                'backup_frequency' => $data['backup_frequency'],
                'retention_days' => $data['retention_days'],
                'auto_backup' => $data['auto_backup'] ?? true,
                'compress_backup' => $data['compress_backup'] ?? true,
                'backup_location' => $data['backup_location'] ?? 'local',
                'backup_s3_bucket' => $data['backup_s3_bucket'] ?? '',
                'backup_s3_region' => $data['backup_s3_region'] ?? 'us-east-1',
                'backup_s3_access_key' => $data['backup_s3_access_key'] ?? '',
                'backup_s3_secret_key' => $data['backup_s3_secret_key'] ?? ''
            ];

            SystemSettings::setBackupConfig($config);
            
            $this->redirectWithSuccess(url('/settings/backup'), 'Configuración de backup actualizada exitosamente.');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Obtiene el usuario actual
     */
    private function getCurrentUser()
    {
        // Implementar lógica para obtener el usuario actual
        // Por ejemplo, desde la sesión o base de datos
        return [
            'id' => 1,
            'name' => 'Usuario Demo',
            'email' => 'demo@example.com',
            'avatar' => null
        ];
    }
    
    /**
     * Obtiene la lista de backups
     */
    public function getBackups()
    {
        try {
            $backups = BackupFile::getRecent(20);
            $stats = BackupFile::getStats();
            
            return $this->json([
                'success' => true,
                'data' => [
                    'backups' => $backups->map(function($backup) {
                        return $backup->getDetails();
                    }),
                    'stats' => $stats
                ]
            ]);
        } catch (Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Error al obtener la lista de backups: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Crea un nuevo backup
     */
    public function createBackup()
    {
        try {
            $data = $this->validate([
                'backup_name' => 'required|string|max:255',
                'backup_type' => 'required|string|in:full,database,files,custom',
                'file_path' => 'required|string|max:500',
                'file_name' => 'required|string|max:255',
                'file_size' => 'nullable|integer|min:0',
                'file_extension' => 'nullable|string|max:10',
                'backup_location' => 'string|in:local,s3,ftp,sftp',
                'compressed' => 'boolean',
                'encrypted' => 'boolean',
                'retention_days' => 'integer|min:1|max:365'
            ]);
            
            // Calcular fecha de retención
            $retentionUntil = null;
            if (isset($data['retention_days'])) {
                $retentionUntil = now()->addDays($data['retention_days']);
            }
            
            $backup = BackupFile::registerBackup([
                'backup_name' => $data['backup_name'],
                'backup_type' => $data['backup_type'],
                'file_path' => $data['file_path'],
                'file_name' => $data['file_name'],
                'file_size' => $data['file_size'] ?? null,
                'file_extension' => $data['file_extension'] ?? null,
                'backup_location' => $data['backup_location'] ?? 'local',
                'compressed' => $data['compressed'] ?? false,
                'encrypted' => $data['encrypted'] ?? false,
                'retention_until' => $retentionUntil,
                'created_by_user_id' => $this->getCurrentUser()['id']
            ]);
            
            return $this->json([
                'success' => true,
                'message' => 'Backup registrado exitosamente',
                'data' => $backup->getDetails()
            ]);
        } catch (Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Error al crear el backup: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Elimina un backup
     */
    public function deleteBackup(int $id)
    {
        try {
            $backup = BackupFile::findOrFail($id);
            
            // Eliminar archivo físico
            if (BackupFile::deleteBackupFile($backup)) {
                $backup->markAsDeleted();
                
                return $this->json([
                    'success' => true,
                    'message' => 'Backup eliminado exitosamente'
                ]);
            } else {
                return $this->json([
                    'success' => false,
                    'message' => 'Error al eliminar el archivo de backup'
                ], 500);
            }
        } catch (Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Error al eliminar el backup: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Descarga un backup
     */
    public function downloadBackup(int $id)
    {
        try {
            $backup = BackupFile::findOrFail($id);
            
            if (!$backup->exists()) {
                return $this->json([
                    'success' => false,
                    'message' => 'El archivo de backup no existe'
                ], 404);
            }
            
            // Aquí implementarías la lógica de descarga
            // Por ejemplo, usando response()->download()
            
            return $this->json([
                'success' => true,
                'download_url' => $backup->getDownloadUrl()
            ]);
        } catch (Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Error al descargar el backup: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Limpia backups expirados
     */
    public function cleanExpiredBackups()
    {
        try {
            $deleted = BackupFile::cleanExpired();
            
            return $this->json([
                'success' => true,
                'message' => "Se eliminaron {$deleted} backups expirados"
            ]);
        } catch (Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Error al limpiar backups expirados: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Obtiene estadísticas de backups
     */
    public function getBackupStats()
    {
        try {
            $stats = BackupFile::getStats();
            
            return $this->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Error al obtener estadísticas: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Muestra la configuración de issues
     */
    public function issues()
    {
        try {
            return $this->view('pages/users/settings/issues', [
                'title' => 'Configuración de Issues',
                'headerTitle' => 'Configuración de Issues',
                'headerDescription' => 'Gestiona la configuración del sistema de issues'
            ]);
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra la configuración de blog
     */
    public function blog()
    {
        try {
            return $this->view('pages/users/settings/blog', [
                'title' => 'Configuración de Blog',
                'headerTitle' => 'Configuración de Blog',
                'headerDescription' => 'Gestiona la configuración del sistema de blog'
            ]);
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra la configuración de integraciones
     */
    public function integrations()
    {
        try {
            return $this->view('pages/users/settings/integrations', [
                'title' => 'Configuración de Integraciones',
                'headerTitle' => 'Configuración de Integraciones',
                'headerDescription' => 'Gestiona las integraciones del sistema'
            ]);
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra la configuración de backup
     */
    public function backup()
    {
        try {
            return $this->view('pages/users/settings/backup', [
                'title' => 'Configuración de Backup',
                'headerTitle' => 'Configuración de Backup',
                'headerDescription' => 'Gestiona la configuración de respaldos del sistema'
            ]);
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra la configuración de temas
     */
    public function themes()
    {
        try {
            return $this->view('pages/users/settings/themes', [
                'title' => 'Configuración de Temas',
                'headerTitle' => 'Configuración de Temas',
                'headerDescription' => 'Personaliza la apariencia del sistema'
            ]);
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }
}
