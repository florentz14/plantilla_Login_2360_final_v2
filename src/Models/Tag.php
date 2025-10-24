<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsToMany;

/**
 * Modelo para la tabla tags
 * 
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property string $color
 * @property int $usage_count
 * @property string $created_at
 * @property string $updated_at
 * @property \App\Http\Support\Collection $posts
 * @property int $posts_count
 */
class Tag extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'tags';
    
    /**
     * @var string Clave primaria
     */
    protected string $primaryKey = 'id';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'name',
        'slug',
        'description',
        'color',
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'id' => 'integer',
        'usage_count' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    /**
     * @var array Atributos calculados
     */
    protected array $appends = [
        'url',
        'posts_count',
        'is_popular',
    ];
    
    /**
     * Obtiene los posts de la etiqueta
     */
    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(
            Post::class,
            'post_tags',
            'tag_id',
            'post_id'
        );
    }
    
    /**
     * Obtiene los posts publicados de la etiqueta
     */
    public function publishedPosts(): BelongsToMany
    {
        return $this->posts()
            ->where('status', 'published')
            ->where('published_at', '<=', now());
    }
    
    /**
     * Obtiene la URL de la etiqueta
     */
    public function getUrlAttribute(): string
    {
        return url("/blog/tag/{$this->slug}");
    }
    
    /**
     * Obtiene el número de posts en la etiqueta
     */
    public function getPostsCountAttribute(): int
    {
        return $this->publishedPosts()->count();
    }
    
    /**
     * Verifica si la etiqueta es popular (más de 10 posts)
     */
    public function getIsPopularAttribute(): bool
    {
        return $this->usage_count >= 10;
    }
    
    /**
     * Genera un slug único basado en el nombre
     */
    public function generateSlug(): string
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $this->name)));
        $slug = preg_replace('/-+/', '-', $slug);
        $slug = trim($slug, '-');
        
        if (empty($slug)) {
            $slug = 'tag-' . $this->id;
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
     * Obtiene todas las etiquetas ordenadas por uso
     */
    public static function getAll(): \App\Http\Support\Collection
    {
        return static::orderBy('usage_count', 'desc')
            ->orderBy('name')
            ->get();
    }
    
    /**
     * Obtiene las etiquetas populares
     */
    public static function getPopular(int $limit = 20): \App\Http\Support\Collection
    {
        return static::where('usage_count', '>', 0)
            ->orderBy('usage_count', 'desc')
            ->limit($limit)
            ->get();
    }
    
    /**
     * Obtiene las etiquetas más usadas
     */
    public static function getMostUsed(int $limit = 10): \App\Http\Support\Collection
    {
        return static::orderBy('usage_count', 'desc')
            ->limit($limit)
            ->get();
    }
    
    /**
     * Obtiene las etiquetas recientes
     */
    public static function getRecent(int $limit = 10): \App\Http\Support\Collection
    {
        return static::orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
    
    /**
     * Busca etiquetas por término
     */
    public static function search(string $term): \App\Http\Support\Collection
    {
        return static::where(function($query) use ($term) {
            $query->where('name', 'LIKE', "%{$term}%")
                  ->orWhere('description', 'LIKE', "%{$term}%");
        })
        ->orderBy('usage_count', 'desc')
        ->get();
    }
    
    /**
     * Busca o crea una etiqueta
     */
    public static function findOrCreate(string $name): self
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        $slug = preg_replace('/-+/', '-', $slug);
        $slug = trim($slug, '-');
        
        return static::firstOrCreate(
            ['slug' => $slug],
            [
                'name' => $name,
                'slug' => $slug,
                'color' => static::generateRandomColor(),
            ]
        );
    }
    
    /**
     * Genera un color aleatorio para la etiqueta
     */
    public static function generateRandomColor(): string
    {
        $colors = [
            '#3B82F6', // Azul
            '#10B981', // Verde
            '#F59E0B', // Amarillo
            '#EF4444', // Rojo
            '#8B5CF6', // Púrpura
            '#06B6D4', // Cian
            '#84CC16', // Lima
            '#F97316', // Naranja
            '#EC4899', // Rosa
            '#6B7280', // Gris
        ];
        
        return $colors[array_rand($colors)];
    }
    
    /**
     * Obtiene etiquetas sugeridas basadas en el contenido
     */
    public static function getSuggestedTags(string $content, int $limit = 5): \App\Http\Support\Collection
    {
        // Extraer palabras clave del contenido
        $words = str_word_count(strtolower($content), 1);
        $words = array_filter($words, function($word) {
            return strlen($word) > 3 && !in_array($word, ['this', 'that', 'with', 'from', 'they', 'have', 'been', 'were', 'said', 'each', 'which', 'their', 'time', 'will', 'about', 'would', 'there', 'could', 'other', 'after', 'first', 'well', 'also', 'new', 'want', 'because', 'any', 'these', 'give', 'day', 'most', 'us', 'is', 'are', 'was', 'has', 'had', 'but', 'not', 'what', 'all', 'were', 'when', 'we', 'there', 'can', 'an', 'your', 'which', 'said', 'each', 'she', 'do', 'how', 'their', 'if', 'will', 'up', 'other', 'about', 'out', 'many', 'then', 'them', 'these', 'so', 'some', 'her', 'would', 'make', 'like', 'into', 'him', 'has', 'two', 'more', 'go', 'no', 'way', 'could', 'my', 'than', 'first', 'been', 'call', 'who', 'its', 'now', 'find', 'long', 'down', 'day', 'did', 'get', 'come', 'made', 'may', 'part']);
        });
        
        $suggestedTags = [];
        
        foreach ($words as $word) {
            // Buscar etiquetas existentes que contengan esta palabra
            $existingTags = static::where('name', 'LIKE', "%{$word}%")
                ->orderBy('usage_count', 'desc')
                ->limit(2)
                ->get();
            
            foreach ($existingTags as $tag) {
                if (!in_array($tag->id, array_column($suggestedTags, 'id'))) {
                    $suggestedTags[] = $tag;
                }
            }
        }
        
        // Limitar y ordenar por popularidad
        return collect($suggestedTags)
            ->sortByDesc('usage_count')
            ->take($limit);
    }
    
    /**
     * Obtiene etiquetas relacionadas
     */
    public function getRelatedTags(int $limit = 5): \App\Http\Support\Collection
    {
        $postIds = $this->posts()->pluck('posts.id');
        
        return static::whereHas('posts', function($query) use ($postIds) {
            $query->whereIn('posts.id', $postIds);
        })
        ->where('id', '!=', $this->id)
        ->orderBy('usage_count', 'desc')
        ->limit($limit)
        ->get();
    }
    
    /**
     * Obtiene estadísticas de la etiqueta
     */
    public function getStats(): array
    {
        $posts = $this->publishedPosts();
        
        return [
            'total_posts' => $posts->count(),
            'posts_this_month' => $posts->where('published_at', '>=', now()->startOfMonth())->count(),
            'total_views' => $posts->sum('views_count'),
            'total_likes' => $posts->sum('likes_count'),
            'total_comments' => $posts->sum('comments_count'),
            'average_engagement' => $this->calculateAverageEngagement(),
            'related_tags' => $this->getRelatedTags(5)->pluck('name'),
        ];
    }
    
    /**
     * Calcula el engagement promedio
     */
    private function calculateAverageEngagement(): float
    {
        $posts = $this->publishedPosts()->get();
        
        if ($posts->isEmpty()) {
            return 0;
        }
        
        $totalEngagement = $posts->sum(function($post) {
            return ($post->likes_count + $post->comments_count) / max($post->views_count, 1);
        });
        
        return round($totalEngagement / $posts->count() * 100, 2);
    }
    
    /**
     * Actualiza el contador de uso
     */
    public function updateUsageCount(): void
    {
        $this->usage_count = $this->publishedPosts()->count();
        $this->save();
    }
    
    /**
     * Obtiene el tamaño de la etiqueta para tag clouds
     */
    public function getCloudSize(int $minSize = 12, int $maxSize = 24): int
    {
        if ($this->usage_count === 0) {
            return $minSize;
        }
        
        $maxUsage = static::max('usage_count');
        if ($maxUsage === 0) {
            return $minSize;
        }
        
        $ratio = $this->usage_count / $maxUsage;
        return round($minSize + ($maxSize - $minSize) * $ratio);
    }
    
    /**
     * Obtiene la opacidad de la etiqueta para tag clouds
     */
    public function getCloudOpacity(): float
    {
        if ($this->usage_count === 0) {
            return 0.3;
        }
        
        $maxUsage = static::max('usage_count');
        if ($maxUsage === 0) {
            return 0.3;
        }
        
        $ratio = $this->usage_count / $maxUsage;
        return round(0.3 + (0.7 * $ratio), 2);
    }
}
