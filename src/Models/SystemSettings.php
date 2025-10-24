<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Modelo para la tabla system_settings
 * 
 * @property int $id
 * @property string $setting_key
 * @property string|null $setting_value
 * @property string|null $description
 * @property string $category
 * @property string $updated_at
 */
class SystemSettings extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'system_settings';
    
    /**
     * @var string Clave primaria
     */
    protected string $primaryKey = 'id';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'setting_key',
        'setting_value',
        'description',
        'category',
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'id' => 'integer',
        'updated_at' => 'datetime',
    ];
    
    /**
     * Cache para configuraciones
     */
    private static array $cache = [];
    
    /**
     * Obtiene el valor de una configuración
     */
    public static function get(string $key, $default = null)
    {
        // Verificar cache primero
        if (isset(self::$cache[$key])) {
            return self::$cache[$key];
        }
        
        $setting = static::where('setting_key', $key)->first();
        
        if (!$setting) {
            return $default;
        }
        
        $value = $setting->setting_value;
        
        // Cachear el valor
        self::$cache[$key] = $value;
        
        return $value;
    }
    
    /**
     * Establece el valor de una configuración
     */
    public static function set(string $key, $value, string $description = null, string $category = 'general'): bool
    {
        $setting = static::updateOrCreate(
            ['setting_key' => $key],
            [
                'setting_value' => $value,
                'description' => $description,
                'category' => $category,
            ]
        );
        
        // Actualizar cache
        self::$cache[$key] = $value;
        
        return $setting !== null;
    }
    
    /**
     * Obtiene múltiples configuraciones
     */
    public static function getMultiple(array $keys): array
    {
        $settings = static::whereIn('setting_key', $keys)->get();
        $result = [];
        
        foreach ($keys as $key) {
            $setting = $settings->firstWhere('setting_key', $key);
            $result[$key] = $setting ? $setting->setting_value : null;
        }
        
        return $result;
    }
    
    /**
     * Establece múltiples configuraciones
     */
    public static function setMultiple(array $settings, string $category = 'general'): bool
    {
        try {
            foreach ($settings as $key => $value) {
                static::set($key, $value, null, $category);
            }
            return true;
        } catch (\Exception $e) {
            error_log("Error setting multiple system settings: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Elimina una configuración
     */
    public static function remove(string $key): bool
    {
        $deleted = static::where('setting_key', $key)->delete();
        
        // Remover del cache
        unset(self::$cache[$key]);
        
        return $deleted > 0;
    }
    
    /**
     * Obtiene todas las configuraciones
     */
    public static function getAll(): array
    {
        return static::all()->pluck('setting_value', 'setting_key')->toArray();
    }
    
    /**
     * Limpia el cache de configuraciones
     */
    public static function clearCache(): void
    {
        self::$cache = [];
    }
    
    /**
     * Obtiene configuraciones de email
     */
    public static function getEmailConfig(): array
    {
        return [
            'smtp_host' => static::get('email_smtp_host', 'smtp.gmail.com'),
            'smtp_port' => static::get('email_smtp_port', '587'),
            'smtp_username' => static::get('email_smtp_username', ''),
            'smtp_password' => static::get('email_smtp_password', ''),
            'smtp_auth' => (bool) static::get('email_smtp_auth', '1'),
            'smtp_ssl' => (bool) static::get('email_smtp_ssl', '1'),
            'from_email' => static::get('email_from_email', 'noreply@example.com'),
            'from_name' => static::get('email_from_name', 'Sistema'),
            'reply_to_email' => static::get('email_reply_to', ''),
            'reply_to_name' => static::get('email_reply_to_name', ''),
            'charset' => static::get('email_charset', 'UTF-8'),
            'encoding' => static::get('email_encoding', '8bit'),
        ];
    }
    
    /**
     * Establece configuraciones de email
     */
    public static function setEmailConfig(array $config): bool
    {
        $settings = [
            'email_smtp_host' => $config['smtp_host'] ?? static::get('email_smtp_host'),
            'email_smtp_port' => $config['smtp_port'] ?? static::get('email_smtp_port'),
            'email_smtp_username' => $config['smtp_username'] ?? static::get('email_smtp_username'),
            'email_smtp_password' => $config['smtp_password'] ?? static::get('email_smtp_password'),
            'email_smtp_auth' => $config['smtp_auth'] ?? static::get('email_smtp_auth'),
            'email_smtp_ssl' => $config['smtp_ssl'] ?? static::get('email_smtp_ssl'),
            'email_from_email' => $config['from_email'] ?? static::get('email_from_email'),
            'email_from_name' => $config['from_name'] ?? static::get('email_from_name'),
            'email_reply_to' => $config['reply_to_email'] ?? static::get('email_reply_to'),
            'email_reply_to_name' => $config['reply_to_name'] ?? static::get('email_reply_to_name'),
            'email_charset' => $config['charset'] ?? static::get('email_charset'),
            'email_encoding' => $config['encoding'] ?? static::get('email_encoding'),
        ];
        
        return static::setMultiple($settings, 'email');
    }
    
    /**
     * Obtiene configuraciones del sistema
     */
    public static function getSystemConfig(): array
    {
        return [
            'system_name' => static::get('system_name', 'NovaSolutions Admin Panel'),
            'system_url' => static::get('system_url', 'https://admin.novasolutions.com'),
            'timezone' => static::get('system_timezone', 'America/Mexico_City'),
            'language' => static::get('system_language', 'es'),
            'description' => static::get('system_description', 'Panel de administración del sistema'),
            'maintenance_mode' => (bool) static::get('system_maintenance_mode', '0'),
            'debug_mode' => (bool) static::get('system_debug_mode', '0'),
            'log_level' => static::get('system_log_level', 'info'),
        ];
    }
    
    /**
     * Establece configuraciones del sistema
     */
    public static function setSystemConfig(array $config): bool
    {
        $settings = [
            'system_name' => $config['system_name'] ?? static::get('system_name'),
            'system_url' => $config['system_url'] ?? static::get('system_url'),
            'system_timezone' => $config['timezone'] ?? static::get('system_timezone'),
            'system_language' => $config['language'] ?? static::get('system_language'),
            'system_description' => $config['description'] ?? static::get('system_description'),
            'system_maintenance_mode' => $config['maintenance_mode'] ?? static::get('system_maintenance_mode'),
            'system_debug_mode' => $config['debug_mode'] ?? static::get('system_debug_mode'),
            'system_log_level' => $config['log_level'] ?? static::get('system_log_level'),
        ];
        
        return static::setMultiple($settings, 'system');
    }
    
    /**
     * Obtiene configuraciones de seguridad
     */
    public static function getSecurityConfig(): array
    {
        return [
            'session_timeout' => (int) static::get('security_session_timeout', '120'),
            'max_login_attempts' => (int) static::get('security_max_login_attempts', '5'),
            'lockout_duration' => (int) static::get('security_lockout_duration', '15'),
            'min_password_length' => (int) static::get('security_min_password_length', '8'),
            'require_uppercase' => (bool) static::get('security_require_uppercase', '1'),
            'require_numbers' => (bool) static::get('security_require_numbers', '1'),
            'require_symbols' => (bool) static::get('security_require_symbols', '1'),
            'two_factor_auth' => (bool) static::get('security_two_factor_auth', '0'),
            'password_expiry_days' => (int) static::get('security_password_expiry_days', '90'),
            'force_password_change' => (bool) static::get('security_force_password_change', '0'),
        ];
    }
    
    /**
     * Establece configuraciones de seguridad
     */
    public static function setSecurityConfig(array $config): bool
    {
        $settings = [
            'security_session_timeout' => $config['session_timeout'] ?? static::get('security_session_timeout'),
            'security_max_login_attempts' => $config['max_login_attempts'] ?? static::get('security_max_login_attempts'),
            'security_lockout_duration' => $config['lockout_duration'] ?? static::get('security_lockout_duration'),
            'security_min_password_length' => $config['min_password_length'] ?? static::get('security_min_password_length'),
            'security_require_uppercase' => $config['require_uppercase'] ?? static::get('security_require_uppercase'),
            'security_require_numbers' => $config['require_numbers'] ?? static::get('security_require_numbers'),
            'security_require_symbols' => $config['require_symbols'] ?? static::get('security_require_symbols'),
            'security_two_factor_auth' => $config['two_factor_auth'] ?? static::get('security_two_factor_auth'),
            'security_password_expiry_days' => $config['password_expiry_days'] ?? static::get('security_password_expiry_days'),
            'security_force_password_change' => $config['force_password_change'] ?? static::get('security_force_password_change'),
        ];
        
        return static::setMultiple($settings, 'security');
    }
    
    /**
     * Obtiene configuraciones de temas
     */
    public static function getThemeConfig(): array
    {
        return [
            'theme' => static::get('theme_mode', 'dark'),
            'primary_color' => static::get('theme_primary_color', '#3B82F6'),
            'secondary_color' => static::get('theme_secondary_color', '#6B7280'),
            'accent_color' => static::get('theme_accent_color', '#10B981'),
            'animations' => (bool) static::get('theme_animations', '1'),
            'compact_mode' => (bool) static::get('theme_compact_mode', '0'),
            'sidebar_fixed' => (bool) static::get('theme_sidebar_fixed', '1'),
            'breadcrumbs' => (bool) static::get('theme_breadcrumbs', '1'),
        ];
    }
    
    /**
     * Establece configuraciones de temas
     */
    public static function setThemeConfig(array $config): bool
    {
        $settings = [
            'theme_mode' => $config['theme'] ?? static::get('theme_mode'),
            'theme_primary_color' => $config['primary_color'] ?? static::get('theme_primary_color'),
            'theme_secondary_color' => $config['secondary_color'] ?? static::get('theme_secondary_color'),
            'theme_accent_color' => $config['accent_color'] ?? static::get('theme_accent_color'),
            'theme_animations' => $config['animations'] ?? static::get('theme_animations'),
            'theme_compact_mode' => $config['compact_mode'] ?? static::get('theme_compact_mode'),
            'theme_sidebar_fixed' => $config['sidebar_fixed'] ?? static::get('theme_sidebar_fixed'),
            'theme_breadcrumbs' => $config['breadcrumbs'] ?? static::get('theme_breadcrumbs'),
        ];
        
        return static::setMultiple($settings, 'theme');
    }
    
    /**
     * Obtiene configuraciones de integraciones
     */
    public static function getIntegrationsConfig(): array
    {
        return [
            'google_analytics' => (bool) static::get('integration_google_analytics', '0'),
            'google_analytics_id' => static::get('integration_google_analytics_id', ''),
            'facebook_pixel' => (bool) static::get('integration_facebook_pixel', '0'),
            'facebook_pixel_id' => static::get('integration_facebook_pixel_id', ''),
            'stripe' => (bool) static::get('integration_stripe', '0'),
            'stripe_public_key' => static::get('integration_stripe_public_key', ''),
            'stripe_secret_key' => static::get('integration_stripe_secret_key', ''),
            'slack' => (bool) static::get('integration_slack', '0'),
            'slack_webhook_url' => static::get('integration_slack_webhook_url', ''),
        ];
    }
    
    /**
     * Establece configuraciones de integraciones
     */
    public static function setIntegrationsConfig(array $config): bool
    {
        $settings = [
            'integration_google_analytics' => $config['google_analytics'] ?? static::get('integration_google_analytics'),
            'integration_google_analytics_id' => $config['google_analytics_id'] ?? static::get('integration_google_analytics_id'),
            'integration_facebook_pixel' => $config['facebook_pixel'] ?? static::get('integration_facebook_pixel'),
            'integration_facebook_pixel_id' => $config['facebook_pixel_id'] ?? static::get('integration_facebook_pixel_id'),
            'integration_stripe' => $config['stripe'] ?? static::get('integration_stripe'),
            'integration_stripe_public_key' => $config['stripe_public_key'] ?? static::get('integration_stripe_public_key'),
            'integration_stripe_secret_key' => $config['stripe_secret_key'] ?? static::get('integration_stripe_secret_key'),
            'integration_slack' => $config['slack'] ?? static::get('integration_slack'),
            'integration_slack_webhook_url' => $config['slack_webhook_url'] ?? static::get('integration_slack_webhook_url'),
        ];
        
        return static::setMultiple($settings, 'integrations');
    }
    
    /**
     * Obtiene configuraciones de backup
     */
    public static function getBackupConfig(): array
    {
        return [
            'backup_frequency' => static::get('backup_frequency', 'daily'),
            'retention_days' => (int) static::get('backup_retention_days', '30'),
            'auto_backup' => (bool) static::get('backup_auto_backup', '1'),
            'compress_backup' => (bool) static::get('backup_compress_backup', '1'),
            'backup_location' => static::get('backup_location', 'local'),
            'backup_s3_bucket' => static::get('backup_s3_bucket', ''),
            'backup_s3_region' => static::get('backup_s3_region', 'us-east-1'),
            'backup_s3_access_key' => static::get('backup_s3_access_key', ''),
            'backup_s3_secret_key' => static::get('backup_s3_secret_key', ''),
        ];
    }
    
    /**
     * Establece configuraciones de backup
     */
    public static function setBackupConfig(array $config): bool
    {
        $settings = [
            'backup_frequency' => $config['backup_frequency'] ?? static::get('backup_frequency'),
            'backup_retention_days' => $config['retention_days'] ?? static::get('backup_retention_days'),
            'backup_auto_backup' => $config['auto_backup'] ?? static::get('backup_auto_backup'),
            'backup_compress_backup' => $config['compress_backup'] ?? static::get('backup_compress_backup'),
            'backup_location' => $config['backup_location'] ?? static::get('backup_location'),
            'backup_s3_bucket' => $config['backup_s3_bucket'] ?? static::get('backup_s3_bucket'),
            'backup_s3_region' => $config['backup_s3_region'] ?? static::get('backup_s3_region'),
            'backup_s3_access_key' => $config['backup_s3_access_key'] ?? static::get('backup_s3_access_key'),
            'backup_s3_secret_key' => $config['backup_s3_secret_key'] ?? static::get('backup_s3_secret_key'),
        ];
        
        return static::setMultiple($settings, 'backup');
    }
    
    /**
     * Obtiene todas las configuraciones organizadas por categoría
     */
    public static function getAllConfigs(): array
    {
        return [
            'system' => static::getSystemConfig(),
            'email' => static::getEmailConfig(),
            'security' => static::getSecurityConfig(),
            'theme' => static::getThemeConfig(),
            'integrations' => static::getIntegrationsConfig(),
            'backup' => static::getBackupConfig(),
        ];
    }
    
    /**
     * Exporta todas las configuraciones
     */
    public static function export(): array
    {
        return static::getAll();
    }
    
    /**
     * Importa configuraciones
     */
    public static function import(array $settings): bool
    {
        try {
            foreach ($settings as $key => $value) {
                static::set($key, $value);
            }
            return true;
        } catch (\Exception $e) {
            error_log("Error importing system settings: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Resetea todas las configuraciones a valores por defecto
     */
    public static function resetToDefaults(): bool
    {
        try {
            static::clearCache();
            
            $defaults = [
                'system_name' => 'NovaSolutions Admin Panel',
                'system_url' => 'https://admin.novasolutions.com',
                'system_timezone' => 'America/Mexico_City',
                'system_language' => 'es',
                'email_smtp_host' => 'smtp.gmail.com',
                'email_smtp_port' => '587',
                'email_smtp_auth' => '1',
                'email_smtp_ssl' => '1',
                'email_from_email' => 'noreply@example.com',
                'email_from_name' => 'Sistema',
                'security_session_timeout' => '120',
                'security_max_login_attempts' => '5',
                'security_lockout_duration' => '15',
                'security_min_password_length' => '8',
                'theme_mode' => 'dark',
                'theme_primary_color' => '#3B82F6',
                'backup_frequency' => 'daily',
                'backup_retention_days' => '30',
                'backup_auto_backup' => '1',
            ];
            
            return static::setMultiple($defaults, 'defaults');
        } catch (\Exception $e) {
            error_log("Error resetting system settings: " . $e->getMessage());
            return false;
        }
    }
}
