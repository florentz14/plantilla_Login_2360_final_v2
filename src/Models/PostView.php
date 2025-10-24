<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsTo;

/**
 * Modelo para la tabla post_views
 * 
 * @property int $id
 * @property int $post_id
 * @property int|null $user_id
 * @property string $ip_address
 * @property string|null $user_agent
 * @property string $viewed_at
 * @property Post $post
 * @property User|null $user
 */
class PostView extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'post_views';
    
    /**
     * @var string Clave primaria
     */
    protected string $primaryKey = 'id';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'post_id',
        'user_id',
        'ip_address',
        'user_agent',
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'id' => 'integer',
        'post_id' => 'integer',
        'user_id' => 'integer',
        'viewed_at' => 'datetime',
    ];
    
    /**
     * Obtiene el post de la vista
     */
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class, 'post_id');
    }
    
    /**
     * Obtiene el usuario de la vista
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    /**
     * Registra una nueva vista para un post
     */
    public static function recordView(int $postId, string $ipAddress, int $userId = null): bool
    {
        // Verificar si ya se registró una vista hoy para esta IP y post
        $today = now()->format('Y-m-d');
        $existingView = static::where('post_id', $postId)
            ->where('ip_address', $ipAddress)
            ->whereDate('viewed_at', $today)
            ->first();
        
        if ($existingView) {
            return false; // Ya se registró una vista hoy
        }
        
        // Registrar nueva vista
        return static::create([
            'post_id' => $postId,
            'user_id' => $userId,
            'ip_address' => $ipAddress,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
        ]) !== null;
    }
    
    /**
     * Obtiene las vistas por post
     */
    public static function getByPost(int $postId): \App\Http\Support\Collection
    {
        return static::where('post_id', $postId)
            ->with(['user'])
            ->orderBy('viewed_at', 'desc')
            ->get();
    }
    
    /**
     * Obtiene las vistas por usuario
     */
    public static function getByUser(int $userId): \App\Http\Support\Collection
    {
        return static::where('user_id', $userId)
            ->with(['post'])
            ->orderBy('viewed_at', 'desc')
            ->get();
    }
    
    /**
     * Obtiene las vistas por IP
     */
    public static function getByIp(string $ipAddress): \App\Http\Support\Collection
    {
        return static::where('ip_address', $ipAddress)
            ->with(['post'])
            ->orderBy('viewed_at', 'desc')
            ->get();
    }
    
    /**
     * Obtiene estadísticas de vistas
     */
    public static function getStats(): array
    {
        return [
            'total_views' => static::count(),
            'unique_ips' => static::distinct('ip_address')->count(),
            'registered_users' => static::whereNotNull('user_id')->count(),
            'anonymous_users' => static::whereNull('user_id')->count(),
            'today_views' => static::whereDate('viewed_at', today())->count(),
            'this_week_views' => static::where('viewed_at', '>=', now()->startOfWeek())->count(),
            'this_month_views' => static::where('viewed_at', '>=', now()->startOfMonth())->count(),
        ];
    }
    
    /**
     * Obtiene las vistas más recientes
     */
    public static function getRecent(int $limit = 20): \App\Http\Support\Collection
    {
        return static::with(['post', 'user'])
            ->orderBy('viewed_at', 'desc')
            ->limit($limit)
            ->get();
    }
    
    /**
     * Obtiene las IPs más activas
     */
    public static function getMostActiveIps(int $limit = 10): \App\Http\Support\Collection
    {
        return static::selectRaw('ip_address, COUNT(*) as view_count')
            ->groupBy('ip_address')
            ->orderBy('view_count', 'desc')
            ->limit($limit)
            ->get();
    }
    
    /**
     * Obtiene las horas pico de visualización
     */
    public static function getPeakHours(): array
    {
        return static::selectRaw('HOUR(viewed_at) as hour, COUNT(*) as view_count')
            ->groupBy('hour')
            ->orderBy('hour')
            ->get()
            ->pluck('view_count', 'hour')
            ->toArray();
    }
    
    /**
     * Obtiene las vistas por día
     */
    public static function getViewsByDay(int $days = 30): array
    {
        return static::selectRaw('DATE(viewed_at) as date, COUNT(*) as view_count')
            ->where('viewed_at', '>=', now()->subDays($days))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('view_count', 'date')
            ->toArray();
    }
}
