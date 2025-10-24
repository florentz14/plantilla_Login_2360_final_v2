<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsTo;
use App\Models\Relations\BelongsToMany;
use App\Models\Relations\HasMany;
use Carbon\Carbon;

/**
 * Modelo para la tabla posts
 * 
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string $slug
 * @property string $content
 * @property string|null $excerpt
 * @property string|null $featured_image
 * @property string $status
 * @property string $visibility
 * @property string|null $password
 * @property string|null $published_at
 * @property int $views_count
 * @property int $likes_count
 * @property int $comments_count
 * @property string|null $meta_title
 * @property string|null $meta_description
 * @property string $created_at
 * @property string $updated_at
 * @property User $user
 * @property \App\Http\Support\Collection $categories
 * @property \App\Http\Support\Collection $tags
 * @property \App\Http\Support\Collection $comments
 * @property \App\Http\Support\Collection $views
 * @property \App\Http\Support\Collection $likes
 * @property \App\Http\Support\Collection $media
 */
class Post extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'posts';
    
    /**
     * @var string Clave primaria
     */
    protected string $primaryKey = 'id';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'user_id',
        'title',
        'slug',
        'content',
        'excerpt',
        'featured_image',
        'status',
        'visibility',
        'password',
        'published_at',
        'meta_title',
        'meta_description',
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'views_count' => 'integer',
        'likes_count' => 'integer',
        'comments_count' => 'integer',
        'published_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    /**
     * @var array Atributos calculados
     */
    protected array $appends = [
        'reading_time',
        'is_published',
        'excerpt_text',
        'url',
        'edit_url',
    ];
    
    /**
     * Obtiene el autor del post
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    /**
     * Obtiene las categorías del post
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(
            Category::class,
            'post_categories',
            'post_id',
            'category_id'
        );
    }
    
    /**
     * Obtiene las etiquetas del post
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(
            Tag::class,
            'post_tags',
            'post_id',
            'tag_id'
        );
    }
    
    /**
     * Obtiene los comentarios del post
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'post_id');
    }
    
    /**
     * Obtiene los comentarios aprobados del post
     */
    public function approvedComments(): HasMany
    {
        return $this->comments()->where('status', 'approved');
    }
    
    /**
     * Obtiene las vistas del post
     */
    public function views(): HasMany
    {
        return $this->hasMany(PostView::class, 'post_id');
    }
    
    /**
     * Obtiene los likes del post
     */
    public function likes(): HasMany
    {
        return $this->hasMany(PostLike::class, 'post_id');
    }
    
    /**
     * Obtiene los medios del post
     */
    public function media(): HasMany
    {
        return $this->hasMany(PostMedia::class, 'post_id');
    }
    
    /**
     * Verifica si el post está publicado
     */
    public function getIsPublishedAttribute(): bool
    {
        return $this->status === 'published' && 
               $this->published_at && 
               $this->published_at <= now();
    }
    
    /**
     * Obtiene el tiempo estimado de lectura
     */
    public function getReadingTimeAttribute(): int
    {
        $wordCount = str_word_count(strip_tags($this->content));
        return max(1, round($wordCount / 200)); // 200 palabras por minuto
    }
    
    /**
     * Obtiene el extracto del post
     */
    public function getExcerptTextAttribute(): string
    {
        if ($this->excerpt) {
            return $this->excerpt;
        }
        
        // Generar extracto automáticamente
        $content = strip_tags($this->content);
        return strlen($content) > 160 
            ? substr($content, 0, 157) . '...' 
            : $content;
    }
    
    /**
     * Obtiene la URL del post
     */
    public function getUrlAttribute(): string
    {
        return url("/blog/{$this->slug}");
    }
    
    /**
     * Obtiene la URL de edición del post
     */
    public function getEditUrlAttribute(): string
    {
        return url("/admin/blog/posts/{$this->id}/edit");
    }
    
    /**
     * Genera un slug único basado en el título
     */
    public function generateSlug(): string
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $this->title)));
        $slug = preg_replace('/-+/', '-', $slug);
        $slug = trim($slug, '-');
        
        if (empty($slug)) {
            $slug = 'post-' . $this->id;
        }
        
        // Verificar si el slug ya existe
        $originalSlug = $slug;
        $counter = 1;
        
        while (static::where('slug', $slug)->where('id', '!=', $this->id)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }
    
    /**
     * Actualiza el slug si es necesario
     */
    public function updateSlugIfNeeded(): void
    {
        if (empty($this->slug)) {
            $this->slug = $this->generateSlug();
            $this->save();
        }
    }
    
    /**
     * Marca el post como publicado
     */
    public function publish(): bool
    {
        return $this->update([
            'status' => 'published',
            'published_at' => $this->published_at ?: now(),
        ]);
    }
    
    /**
     * Marca el post como borrador
     */
    public function draft(): bool
    {
        return $this->update([
            'status' => 'draft',
        ]);
    }
    
    /**
     * Incrementa el contador de vistas
     */
    public function incrementViews(string $ipAddress = null, int $userId = null): void
    {
        // Solo contar una vista por IP por día
        if ($ipAddress) {
            $today = now()->format('Y-m-d');
            $existingView = $this->views()
                ->where('ip_address', $ipAddress)
                ->whereDate('viewed_at', $today)
                ->first();
            
            if (!$existingView) {
                $this->views()->create([
                    'ip_address' => $ipAddress,
                    'user_id' => $userId,
                    'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
                ]);
                
                $this->increment('views_count');
            }
        }
    }
    
    /**
     * Busca posts por término
     */
    public static function search(string $term): \App\Http\Support\Collection
    {
        return static::where(function($query) use ($term) {
            $query->where('title', 'LIKE', "%{$term}%")
                  ->orWhere('content', 'LIKE', "%{$term}%")
                  ->orWhere('excerpt', 'LIKE', "%{$term}%");
        })
        ->where('status', 'published')
        ->where('published_at', '<=', now())
        ->orderBy('published_at', 'desc')
        ->get();
    }
    
    /**
     * Obtiene posts relacionados
     */
    public function getRelatedPosts(int $limit = 5): \App\Http\Support\Collection
    {
        $categoryIds = $this->categories->pluck('id');
        $tagIds = $this->tags->pluck('id');
        
        return static::where('id', '!=', $this->id)
            ->where('status', 'published')
            ->where('published_at', '<=', now())
            ->where(function($query) use ($categoryIds, $tagIds) {
                if ($categoryIds->isNotEmpty()) {
                    $query->whereHas('categories', function($q) use ($categoryIds) {
                        $q->whereIn('categories.id', $categoryIds);
                    });
                }
                
                if ($tagIds->isNotEmpty()) {
                    $query->orWhereHas('tags', function($q) use ($tagIds) {
                        $q->whereIn('tags.id', $tagIds);
                    });
                }
            })
            ->orderBy('published_at', 'desc')
            ->limit($limit)
            ->get();
    }
    
    /**
     * Obtiene posts populares
     */
    public static function getPopular(int $limit = 10): \App\Http\Support\Collection
    {
        return static::where('status', 'published')
            ->where('published_at', '<=', now())
            ->orderBy('views_count', 'desc')
            ->limit($limit)
            ->get();
    }
    
    /**
     * Obtiene posts recientes
     */
    public static function getRecent(int $limit = 10): \App\Http\Support\Collection
    {
        return static::where('status', 'published')
            ->where('published_at', '<=', now())
            ->orderBy('published_at', 'desc')
            ->limit($limit)
            ->get();
    }
    
    /**
     * Obtiene posts por categoría
     */
    public static function getByCategory(string $categorySlug): \App\Http\Support\Collection
    {
        return static::whereHas('categories', function($query) use ($categorySlug) {
            $query->where('slug', $categorySlug);
        })
        ->where('status', 'published')
        ->where('published_at', '<=', now())
        ->orderBy('published_at', 'desc')
        ->get();
    }
    
    /**
     * Obtiene posts por etiqueta
     */
    public static function getByTag(string $tagSlug): \App\Http\Support\Collection
    {
        return static::whereHas('tags', function($query) use ($tagSlug) {
            $query->where('slug', $tagSlug);
        })
        ->where('status', 'published')
        ->where('published_at', '<=', now())
        ->orderBy('published_at', 'desc')
        ->get();
    }
    
    /**
     * Obtiene posts por autor
     */
    public static function getByAuthor(int $userId): \App\Http\Support\Collection
    {
        return static::where('user_id', $userId)
            ->where('status', 'published')
            ->where('published_at', '<=', now())
            ->orderBy('published_at', 'desc')
            ->get();
    }
    
    /**
     * Obtiene estadísticas del post
     */
    public function getStats(): array
    {
        return [
            'views' => $this->views_count,
            'likes' => $this->likes_count,
            'comments' => $this->comments_count,
            'reading_time' => $this->reading_time,
            'published_days_ago' => $this->published_at ? $this->published_at->diffInDays(now()) : null,
            'engagement_rate' => $this->calculateEngagementRate(),
        ];
    }
    
    /**
     * Calcula la tasa de engagement
     */
    private function calculateEngagementRate(): float
    {
        if ($this->views_count === 0) {
            return 0;
        }
        
        $engagement = ($this->likes_count + $this->comments_count) / $this->views_count;
        return round($engagement * 100, 2);
    }
}
