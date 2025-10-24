<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\BelongsToMany;
use App\Models\Relations\HasMany;
use App\Models\Relations\BelongsTo;

/**
 * Modelo para la tabla categories
 * 
 * @property int $id
 * @property int|null $parent_id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property string $color
 * @property string|null $icon
 * @property int $sort_order
 * @property bool $is_active
 * @property string $created_at
 * @property string $updated_at
 * @property Category|null $parent
 * @property \App\Http\Support\Collection $children
 * @property \App\Http\Support\Collection $posts
 * @property int $posts_count
 */
class Category extends Model
{
    /**
     * @var string Nombre de la tabla
     */
    protected string $table = 'categories';
    
    /**
     * @var string Clave primaria
     */
    protected string $primaryKey = 'id';
    
    /**
     * @var array Atributos asignables en masa
     */
    protected array $fillable = [
        'parent_id',
        'name',
        'slug',
        'description',
        'color',
        'icon',
        'sort_order',
        'is_active',
    ];
    
    /**
     * @var array Conversiones de tipos
     */
    protected array $casts = [
        'id' => 'integer',
        'parent_id' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    /**
     * @var array Atributos calculados
     */
    protected array $appends = [
        'url',
        'posts_count',
        'has_children',
        'breadcrumb',
    ];
    
    /**
     * Obtiene la categoría padre
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }
    
    /**
     * Obtiene las categorías hijas
     */
    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }
    
    /**
     * Obtiene todas las categorías descendientes
     */
    public function descendants(): HasMany
    {
        return $this->children()->with('descendants');
    }
    
    /**
     * Obtiene los posts de la categoría
     */
    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(
            Post::class,
            'post_categories',
            'category_id',
            'post_id'
        );
    }
    
    /**
     * Obtiene los posts publicados de la categoría
     */
    public function publishedPosts(): BelongsToMany
    {
        return $this->posts()
            ->where('status', 'published')
            ->where('published_at', '<=', now());
    }
    
    /**
     * Obtiene la URL de la categoría
     */
    public function getUrlAttribute(): string
    {
        return url("/blog/category/{$this->slug}");
    }
    
    /**
     * Obtiene el número de posts en la categoría
     */
    public function getPostsCountAttribute(): int
    {
        return $this->publishedPosts()->count();
    }
    
    /**
     * Verifica si la categoría tiene hijos
     */
    public function getHasChildrenAttribute(): bool
    {
        return $this->children()->exists();
    }
    
    /**
     * Obtiene el breadcrumb de la categoría
     */
    public function getBreadcrumbAttribute(): array
    {
        $breadcrumb = [];
        $category = $this;
        
        while ($category) {
            array_unshift($breadcrumb, [
                'name' => $category->name,
                'url' => $category->url,
                'slug' => $category->slug,
            ]);
            
            $category = $category->parent;
        }
        
        return $breadcrumb;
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
            $slug = 'categoria-' . $this->id;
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
     * Obtiene todas las categorías activas
     */
    public static function getActive(): \App\Http\Support\Collection
    {
        return static::where('is_active', '=', 1)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }
    
    /**
     * Obtiene las categorías principales (sin padre)
     */
    public static function getMain(): \App\Http\Support\Collection
    {
        return static::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }
    
    /**
     * Obtiene las categorías con sus hijos
     */
    public static function getHierarchy(): \App\Http\Support\Collection
    {
        return static::with('children')
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }
    
    /**
     * Busca categorías por término
     */
    public static function search(string $term): \App\Http\Support\Collection
    {
        return static::where(function($query) use ($term) {
            $query->where('name', 'LIKE', "%{$term}%")
                  ->orWhere('description', 'LIKE', "%{$term}%");
        })
        ->where('is_active', true)
        ->orderBy('name')
        ->get();
    }
    
    /**
     * Obtiene las categorías más populares
     */
    public static function getPopular(int $limit = 10): \App\Http\Support\Collection
    {
        return static::withCount('publishedPosts as posts_count')
            ->where('is_active', true)
            ->orderBy('posts_count', 'desc')
            ->limit($limit)
            ->get();
    }
    
    /**
     * Obtiene las categorías con posts recientes
     */
    public static function getWithRecentPosts(int $limit = 10): \App\Http\Support\Collection
    {
        return static::whereHas('publishedPosts', function($query) {
            $query->where('published_at', '>=', now()->subDays(30));
        })
        ->where('is_active', true)
        ->with(['publishedPosts' => function($query) {
            $query->orderBy('published_at', 'desc')->limit(3);
        }])
        ->limit($limit)
        ->get();
    }
    
    /**
     * Verifica si la categoría puede ser eliminada
     */
    public function canBeDeleted(): bool
    {
        // No se puede eliminar si tiene posts
        if ($this->posts()->exists()) {
            return false;
        }
        
        // No se puede eliminar si tiene categorías hijas
        if ($this->children()->exists()) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Obtiene estadísticas de la categoría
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
     * Obtiene la ruta completa de la categoría
     */
    public function getFullPath(): string
    {
        $path = [];
        $category = $this;
        
        while ($category) {
            array_unshift($path, $category->name);
            $category = $category->parent;
        }
        
        return implode(' > ', $path);
    }
    
    /**
     * Obtiene todas las categorías descendientes (recursivo)
     */
    public function getAllDescendants(): \App\Http\Support\Collection
    {
        $descendants = collect();
        
        foreach ($this->children as $child) {
            $descendants->push($child);
            $descendants = $descendants->merge($child->getAllDescendants());
        }
        
        return $descendants;
    }
    
    /**
     * Obtiene todas las categorías ancestras
     */
    public function getAllAncestors(): \App\Http\Support\Collection
    {
        $ancestors = collect();
        $category = $this->parent;
        
        while ($category) {
            $ancestors->prepend($category);
            $category = $category->parent;
        }
        
        return $ancestors;
    }
}
