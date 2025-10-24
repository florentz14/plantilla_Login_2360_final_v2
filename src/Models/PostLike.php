<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsTo;

/**
 * Modelo para la tabla post_likes
 * 
 * @property int $id
 * @property int $post_id
 * @property int $user_id
 * @property string $reaction_type
 * @property string $created_at
 * @property Post $post
 * @property User $user
 */
class PostLike extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'post_likes';
    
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
        'reaction_type',
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'id' => 'integer',
        'post_id' => 'integer',
        'user_id' => 'integer',
        'created_at' => 'datetime',
    ];
    
    /**
     * Tipos de reacción disponibles
     */
    const REACTION_TYPES = [
        'like' => '👍',
        'love' => '❤️',
        'laugh' => '😂',
        'wow' => '😮',
        'sad' => '😢',
        'angry' => '😠',
    ];
    
    /**
     * Obtiene el post del like
     */
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class, 'post_id');
    }
    
    /**
     * Obtiene el usuario del like
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    /**
     * Obtiene el emoji de la reacción
     */
    public function getEmojiAttribute(): string
    {
        return self::REACTION_TYPES[$this->reaction_type] ?? '👍';
    }
    
    /**
     * Obtiene el nombre de la reacción
     */
    public function getReactionNameAttribute(): string
    {
        $names = [
            'like' => 'Me gusta',
            'love' => 'Me encanta',
            'laugh' => 'Me divierte',
            'wow' => 'Me asombra',
            'sad' => 'Me entristece',
            'angry' => 'Me enoja',
        ];
        
        return $names[$this->reaction_type] ?? 'Me gusta';
    }
    
    /**
     * Toggle un like en un post
     */
    public static function toggleLike(int $postId, int $userId, string $reactionType = 'like'): array
    {
        $existingLike = static::where('post_id', $postId)
            ->where('user_id', $userId)
            ->where('reaction_type', $reactionType)
            ->first();
        
        if ($existingLike) {
            // Si ya existe, eliminarlo
            $existingLike->delete();
            return ['action' => 'removed', 'like' => null];
        } else {
            // Si no existe, crearlo
            $like = static::create([
                'post_id' => $postId,
                'user_id' => $userId,
                'reaction_type' => $reactionType,
            ]);
            return ['action' => 'added', 'like' => $like];
        }
    }
    
    /**
     * Obtiene los likes por post
     */
    public static function getByPost(int $postId): \App\Http\Support\Collection
    {
        return static::where('post_id', $postId)
            ->with(['user'])
            ->orderBy('created_at', 'desc')
            ->get();
    }
    
    /**
     * Obtiene los likes por usuario
     */
    public static function getByUser(int $userId): \App\Http\Support\Collection
    {
        return static::where('user_id', $userId)
            ->with(['post'])
            ->orderBy('created_at', 'desc')
            ->get();
    }
    
    /**
     * Obtiene las reacciones agrupadas por tipo
     */
    public static function getReactionsByType(int $postId): array
    {
        return static::where('post_id', $postId)
            ->selectRaw('reaction_type, COUNT(*) as count')
            ->groupBy('reaction_type')
            ->get()
            ->pluck('count', 'reaction_type')
            ->toArray();
    }
    
    /**
     * Verifica si un usuario ya dio like a un post
     */
    public static function userHasLiked(int $postId, int $userId, string $reactionType = null): bool
    {
        $query = static::where('post_id', $postId)
            ->where('user_id', $userId);
        
        if ($reactionType) {
            $query->where('reaction_type', $reactionType);
        }
        
        return $query->exists();
    }
    
    /**
     * Obtiene la reacción de un usuario a un post
     */
    public static function getUserReaction(int $postId, int $userId): ?string
    {
        $like = static::where('post_id', $postId)
            ->where('user_id', $userId)
            ->first();
        
        return $like ? $like->reaction_type : null;
    }
    
    /**
     * Obtiene estadísticas de likes
     */
    public static function getStats(): array
    {
        return [
            'total_likes' => static::count(),
            'likes_today' => static::whereDate('created_at', today())->count(),
            'likes_this_week' => static::where('created_at', '>=', now()->startOfWeek())->count(),
            'likes_this_month' => static::where('created_at', '>=', now()->startOfMonth())->count(),
            'unique_users' => static::distinct('user_id')->count(),
            'reactions_by_type' => static::selectRaw('reaction_type, COUNT(*) as count')
                ->groupBy('reaction_type')
                ->get()
                ->pluck('count', 'reaction_type')
                ->toArray(),
        ];
    }
    
    /**
     * Obtiene los posts más populares por likes
     */
    public static function getMostLikedPosts(int $limit = 10): \App\Http\Support\Collection
    {
        return Post::withCount('likes')
            ->where('status', 'published')
            ->where('published_at', '<=', now())
            ->orderBy('likes_count', 'desc')
            ->limit($limit)
            ->get();
    }
    
    /**
     * Obtiene los usuarios más activos en dar likes
     */
    public static function getMostActiveUsers(int $limit = 10): \App\Http\Support\Collection
    {
        return static::selectRaw('user_id, COUNT(*) as like_count')
            ->with(['user'])
            ->groupBy('user_id')
            ->orderBy('like_count', 'desc')
            ->limit($limit)
            ->get();
    }
    
    /**
     * Obtiene las reacciones más recientes
     */
    public static function getRecent(int $limit = 20): \App\Http\Support\Collection
    {
        return static::with(['post', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
    
    /**
     * Obtiene las reacciones por tipo y fecha
     */
    public static function getReactionsByTypeAndDate(int $days = 30): array
    {
        return static::selectRaw('reaction_type, DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays($days))
            ->groupBy('reaction_type', 'date')
            ->orderBy('date')
            ->get()
            ->groupBy('reaction_type')
            ->map(function($reactions) {
                return $reactions->pluck('count', 'date');
            })
            ->toArray();
    }
    
    /**
     * Elimina todos los likes de un post
     */
    public static function deleteByPost(int $postId): int
    {
        return static::where('post_id', $postId)->delete();
    }
    
    /**
     * Elimina todos los likes de un usuario
     */
    public static function deleteByUser(int $userId): int
    {
        return static::where('user_id', $userId)->delete();
    }
    
    /**
     * Obtiene el total de likes por tipo para un post
     */
    public static function getTotalByType(int $postId): array
    {
        $totals = [];
        
        foreach (self::REACTION_TYPES as $type => $emoji) {
            $totals[$type] = static::where('post_id', $postId)
                ->where('reaction_type', $type)
                ->count();
        }
        
        return $totals;
    }
    
    /**
     * Obtiene las reacciones con emojis para un post
     */
    public static function getReactionsWithEmojis(int $postId): array
    {
        $reactions = static::getReactionsByType($postId);
        $result = [];
        
        foreach ($reactions as $type => $count) {
            if ($count > 0) {
                $result[] = [
                    'type' => $type,
                    'count' => $count,
                    'emoji' => self::REACTION_TYPES[$type] ?? '👍',
                    'name' => static::getReactionName($type),
                ];
            }
        }
        
        return $result;
    }
    
    /**
     * Obtiene el nombre de una reacción
     */
    public static function getReactionName(string $reactionType): string
    {
        $names = [
            'like' => 'Me gusta',
            'love' => 'Me encanta',
            'laugh' => 'Me divierte',
            'wow' => 'Me asombra',
            'sad' => 'Me entristece',
            'angry' => 'Me enoja',
        ];
        
        return $names[$reactionType] ?? 'Me gusta';
    }
}
