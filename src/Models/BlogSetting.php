<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Modelo para la tabla blog_settings
 * 
 * @property int $id
 * @property string $setting_key
 * @property string|null $setting_value
 * @property string|null $description
 * @property string $updated_at
 */
class BlogSetting extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'blog_settings';
    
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
    public static function set(string $key, $value, string $description = null): bool
    {
        $setting = static::updateOrCreate(
            ['setting_key' => $key],
            [
                'setting_value' => $value,
                'description' => $description,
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
    public static function setMultiple(array $settings): bool
    {
        try {
            foreach ($settings as $key => $value) {
                static::set($key, $value);
            }
            return true;
        } catch (\Exception $e) {
            error_log("Error setting multiple blog settings: " . $e->getMessage());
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
     * Obtiene configuraciones del blog
     */
    public static function getBlogConfig(): array
    {
        return [
            'title' => static::get('blog_title', 'Mi Blog'),
            'description' => static::get('blog_description', 'Un blog increíble'),
            'posts_per_page' => (int) static::get('posts_per_page', '10'),
            'comments_enabled' => (bool) static::get('comments_enabled', '1'),
            'comment_moderation' => (bool) static::get('comment_moderation', '1'),
            'allow_anonymous_comments' => (bool) static::get('allow_anonymous_comments', '1'),
            'auto_approve_comments' => (bool) static::get('auto_approve_comments', '0'),
            'social_sharing' => (bool) static::get('social_sharing', '1'),
            'seo_enabled' => (bool) static::get('seo_enabled', '1'),
            'theme' => static::get('blog_theme', 'default'),
        ];
    }
    
    /**
     * Establece configuraciones del blog
     */
    public static function setBlogConfig(array $config): bool
    {
        $settings = [
            'blog_title' => $config['title'] ?? static::get('blog_title'),
            'blog_description' => $config['description'] ?? static::get('blog_description'),
            'posts_per_page' => $config['posts_per_page'] ?? static::get('posts_per_page'),
            'comments_enabled' => $config['comments_enabled'] ?? static::get('comments_enabled'),
            'comment_moderation' => $config['comment_moderation'] ?? static::get('comment_moderation'),
            'allow_anonymous_comments' => $config['allow_anonymous_comments'] ?? static::get('allow_anonymous_comments'),
            'auto_approve_comments' => $config['auto_approve_comments'] ?? static::get('auto_approve_comments'),
            'social_sharing' => $config['social_sharing'] ?? static::get('social_sharing'),
            'seo_enabled' => $config['seo_enabled'] ?? static::get('seo_enabled'),
            'blog_theme' => $config['theme'] ?? static::get('blog_theme'),
        ];
        
        return static::setMultiple($settings);
    }
    
    /**
     * Obtiene configuraciones de comentarios
     */
    public static function getCommentsConfig(): array
    {
        return [
            'enabled' => (bool) static::get('comments_enabled', '1'),
            'moderation' => (bool) static::get('comment_moderation', '1'),
            'allow_anonymous' => (bool) static::get('allow_anonymous_comments', '1'),
            'auto_approve' => (bool) static::get('auto_approve_comments', '0'),
            'max_length' => (int) static::get('comment_max_length', '1000'),
            'min_length' => (int) static::get('comment_min_length', '10'),
            'rate_limit' => (int) static::get('comment_rate_limit', '5'),
            'rate_limit_window' => (int) static::get('comment_rate_limit_window', '60'),
        ];
    }
    
    /**
     * Obtiene configuraciones de SEO
     */
    public static function getSeoConfig(): array
    {
        return [
            'enabled' => (bool) static::get('seo_enabled', '1'),
            'meta_title' => static::get('seo_meta_title', static::get('blog_title', 'Mi Blog')),
            'meta_description' => static::get('seo_meta_description', static::get('blog_description', 'Un blog increíble')),
            'meta_keywords' => static::get('seo_meta_keywords', ''),
            'og_image' => static::get('seo_og_image', ''),
            'twitter_card' => static::get('seo_twitter_card', 'summary'),
            'canonical_url' => static::get('seo_canonical_url', ''),
            'robots' => static::get('seo_robots', 'index,follow'),
        ];
    }
    
    /**
     * Obtiene configuraciones de redes sociales
     */
    public static function getSocialConfig(): array
    {
        return [
            'enabled' => (bool) static::get('social_sharing', '1'),
            'facebook' => static::get('social_facebook', ''),
            'twitter' => static::get('social_twitter', ''),
            'instagram' => static::get('social_instagram', ''),
            'linkedin' => static::get('social_linkedin', ''),
            'youtube' => static::get('social_youtube', ''),
            'github' => static::get('social_github', ''),
            'show_share_buttons' => (bool) static::get('show_share_buttons', '1'),
        ];
    }
    
    /**
     * Obtiene configuraciones de tema
     */
    public static function getThemeConfig(): array
    {
        return [
            'name' => static::get('blog_theme', 'default'),
            'primary_color' => static::get('theme_primary_color', '#3B82F6'),
            'secondary_color' => static::get('theme_secondary_color', '#6B7280'),
            'accent_color' => static::get('theme_accent_color', '#10B981'),
            'font_family' => static::get('theme_font_family', 'Inter'),
            'font_size' => static::get('theme_font_size', '16'),
            'layout' => static::get('theme_layout', 'sidebar'),
            'show_sidebar' => (bool) static::get('theme_show_sidebar', '1'),
            'show_author_bio' => (bool) static::get('theme_show_author_bio', '1'),
            'show_related_posts' => (bool) static::get('theme_show_related_posts', '1'),
        ];
    }
    
    /**
     * Obtiene configuraciones de notificaciones
     */
    public static function getNotificationsConfig(): array
    {
        return [
            'email_new_comment' => (bool) static::get('notify_email_new_comment', '1'),
            'email_new_post' => (bool) static::get('notify_email_new_post', '1'),
            'email_moderation' => (bool) static::get('notify_email_moderation', '1'),
            'admin_email' => static::get('notify_admin_email', ''),
            'from_email' => static::get('notify_from_email', ''),
            'from_name' => static::get('notify_from_name', static::get('blog_title', 'Mi Blog')),
        ];
    }
    
    /**
     * Obtiene configuraciones de seguridad
     */
    public static function getSecurityConfig(): array
    {
        return [
            'require_login_comment' => (bool) static::get('require_login_comment', '0'),
            'block_spam_ips' => (bool) static::get('block_spam_ips', '1'),
            'max_login_attempts' => (int) static::get('max_login_attempts', '5'),
            'login_lockout_time' => (int) static::get('login_lockout_time', '15'),
            'enable_captcha' => (bool) static::get('enable_captcha', '0'),
            'captcha_site_key' => static::get('captcha_site_key', ''),
            'captcha_secret_key' => static::get('captcha_secret_key', ''),
        ];
    }
    
    /**
     * Obtiene configuraciones de rendimiento
     */
    public static function getPerformanceConfig(): array
    {
        return [
            'enable_cache' => (bool) static::get('enable_cache', '1'),
            'cache_duration' => (int) static::get('cache_duration', '3600'),
            'enable_compression' => (bool) static::get('enable_compression', '1'),
            'optimize_images' => (bool) static::get('optimize_images', '1'),
            'lazy_load_images' => (bool) static::get('lazy_load_images', '1'),
            'minify_css' => (bool) static::get('minify_css', '1'),
            'minify_js' => (bool) static::get('minify_js', '1'),
        ];
    }
    
    /**
     * Obtiene todas las configuraciones organizadas por categoría
     */
    public static function getAllConfigs(): array
    {
        return [
            'blog' => static::getBlogConfig(),
            'comments' => static::getCommentsConfig(),
            'seo' => static::getSeoConfig(),
            'social' => static::getSocialConfig(),
            'theme' => static::getThemeConfig(),
            'notifications' => static::getNotificationsConfig(),
            'security' => static::getSecurityConfig(),
            'performance' => static::getPerformanceConfig(),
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
            error_log("Error importing blog settings: " . $e->getMessage());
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
                'blog_title' => 'Mi Blog',
                'blog_description' => 'Un blog increíble con contenido de calidad',
                'posts_per_page' => '10',
                'comments_enabled' => '1',
                'comment_moderation' => '1',
                'allow_anonymous_comments' => '1',
                'auto_approve_comments' => '0',
                'social_sharing' => '1',
                'seo_enabled' => '1',
                'blog_theme' => 'default',
            ];
            
            return static::setMultiple($defaults);
        } catch (\Exception $e) {
            error_log("Error resetting blog settings: " . $e->getMessage());
            return false;
        }
    }
}
