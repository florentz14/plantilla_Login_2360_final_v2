<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Comment;
use App\Models\BlogSetting;
use App\Http\Support\Collection;

/**
 * Controlador principal para el blog
 */
class BlogController extends Controller
{
    /**
     * Muestra la página principal del blog
     */
    public function index()
    {
        try {
            $postsPerPage = (int) BlogSetting::get('posts_per_page', '10');
            
            // Obtener posts publicados con paginación
            $posts = Post::where('status', 'published')
                ->where('published_at', '<=', now())
                ->with(['user', 'categories', 'tags'])
                ->orderBy('published_at', 'desc')
                ->paginate($postsPerPage);
            
            // Obtener categorías activas
            $categories = Category::getActive();
            
            // Obtener tags populares
            $popularTags = Tag::getPopular(20);
            
            // Obtener posts populares
            $popularPosts = Post::getPopular(5);
            
            // Obtener posts recientes
            $recentPosts = Post::getRecent(5);
            
            // Obtener configuraciones del blog
            $blogConfig = BlogSetting::getBlogConfig();
            
            return $this->view('blog/index', compact(
                'posts', 'categories', 'popularTags', 'popularPosts', 'recentPosts', 'blogConfig'
            ));
            
        } catch (\Exception $e) {
            flash_error('Error cargando el blog: ' . $e->getMessage());
            return $this->redirect('/');
        }
    }
    
    /**
     * Muestra un post individual
     */
    public function show(string $slug)
    {
        try {
            $post = Post::where('slug', $slug)
                ->where('status', 'published')
                ->where('published_at', '<=', now())
                ->with(['user', 'categories', 'tags', 'approvedComments.user', 'approvedComments.replies.user'])
                ->first();
            
            if (!$post) {
                flash_error('Post no encontrado');
                return $this->redirect('/blog');
            }
            
            // Incrementar contador de vistas
            $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
            $userId = auth_user('id') ?? null; // Usuario opcional para blog público
            $post->incrementViews($ipAddress, $userId);
            
            // Obtener posts relacionados
            $relatedPosts = $post->getRelatedPosts(5);
            
            // Obtener posts recientes
            $recentPosts = Post::getRecent(5);
            
            // Obtener categorías activas
            $categories = Category::getActive();
            
            // Obtener tags populares
            $popularTags = Tag::getPopular(20);
            
            // Obtener configuraciones del blog
            $blogConfig = BlogSetting::getBlogConfig();
            
            return $this->view('blog/show', compact(
                'post', 'relatedPosts', 'recentPosts', 'categories', 'popularTags', 'blogConfig'
            ));
            
        } catch (\Exception $e) {
            flash_error('Error cargando el post: ' . $e->getMessage());
            return $this->redirect('/blog');
        }
    }
    
    /**
     * Busca posts
     */
    public function search()
    {
        try {
            $query = $_GET['q'] ?? '';
            $category = $_GET['category'] ?? '';
            $tag = $_GET['tag'] ?? '';
            $author = $_GET['author'] ?? '';
            
            if (empty($query) && empty($category) && empty($tag) && empty($author)) {
                return $this->redirect('/blog');
            }
            
            $posts = Post::where('status', 'published')
                ->where('published_at', '<=', now())
                ->with(['user', 'categories', 'tags']);
            
            // Filtro por búsqueda de texto
            if (!empty($query)) {
                $posts->where(function($q) use ($query) {
                    $q->where('title', 'LIKE', "%{$query}%")
                      ->orWhere('content', 'LIKE', "%{$query}%")
                      ->orWhere('excerpt', 'LIKE', "%{$query}%");
                });
            }
            
            // Filtro por categoría
            if (!empty($category)) {
                $posts->whereHas('categories', function($q) use ($category) {
                    $q->where('slug', $category);
                });
            }
            
            // Filtro por tag
            if (!empty($tag)) {
                $posts->whereHas('tags', function($q) use ($tag) {
                    $q->where('slug', $tag);
                });
            }
            
            // Filtro por autor
            if (!empty($author)) {
                $posts->whereHas('user', function($q) use ($author) {
                    $q->where('email', $author)
                      ->orWhere('nombre', 'LIKE', "%{$author}%")
                      ->orWhere('apellido', 'LIKE', "%{$author}%");
                });
            }
            
            $posts = $posts->orderBy('published_at', 'desc')->paginate(10);
            
            // Obtener categorías activas
            $categories = Category::getActive();
            
            // Obtener tags populares
            $popularTags = Tag::getPopular(20);
            
            // Obtener configuraciones del blog
            $blogConfig = BlogSetting::getBlogConfig();
            
            return $this->view('blog/search', compact(
                'posts', 'categories', 'popularTags', 'blogConfig', 'query', 'category', 'tag', 'author'
            ));
            
        } catch (\Exception $e) {
            flash_error('Error en la búsqueda: ' . $e->getMessage());
            return $this->redirect('/blog');
        }
    }
    
    /**
     * Muestra posts por categoría
     */
    public function category(string $slug)
    {
        try {
            $category = Category::where('slug', $slug)
                ->where('is_active', true)
                ->first();
            
            if (!$category) {
                flash_error('Categoría no encontrada');
                return $this->redirect('/blog');
            }
            
            $postsPerPage = (int) BlogSetting::get('posts_per_page', '10');
            
            $posts = $category->publishedPosts()
                ->with(['user', 'categories', 'tags'])
                ->orderBy('published_at', 'desc')
                ->paginate($postsPerPage);
            
            // Obtener categorías activas
            $categories = Category::getActive();
            
            // Obtener tags populares
            $popularTags = Tag::getPopular(20);
            
            // Obtener configuraciones del blog
            $blogConfig = BlogSetting::getBlogConfig();
            
            return $this->view('blog/category', compact(
                'category', 'posts', 'categories', 'popularTags', 'blogConfig'
            ));
            
        } catch (\Exception $e) {
            flash_error('Error cargando la categoría: ' . $e->getMessage());
            return $this->redirect('/blog');
        }
    }
    
    /**
     * Muestra posts por tag
     */
    public function tag(string $slug)
    {
        try {
            $tag = Tag::where('slug', $slug)->first();
            
            if (!$tag) {
                flash_error('Tag no encontrado');
                return $this->redirect('/blog');
            }
            
            $postsPerPage = (int) BlogSetting::get('posts_per_page', '10');
            
            $posts = $tag->publishedPosts()
                ->with(['user', 'categories', 'tags'])
                ->orderBy('published_at', 'desc')
                ->paginate($postsPerPage);
            
            // Obtener categorías activas
            $categories = Category::getActive();
            
            // Obtener tags populares
            $popularTags = Tag::getPopular(20);
            
            // Obtener configuraciones del blog
            $blogConfig = BlogSetting::getBlogConfig();
            
            return $this->view('blog/tag', compact(
                'tag', 'posts', 'categories', 'popularTags', 'blogConfig'
            ));
            
        } catch (\Exception $e) {
            flash_error('Error cargando el tag: ' . $e->getMessage());
            return $this->redirect('/blog');
        }
    }
    
    /**
     * Muestra posts por autor
     */
    public function author(int $userId)
    {
        try {
            $posts = Post::getByAuthor($userId)
                ->with(['user', 'categories', 'tags'])
                ->paginate(10);
            
            if ($posts->isEmpty()) {
                flash_error('No se encontraron posts de este autor');
                return $this->redirect('/blog');
            }
            
            $author = $posts->first()->user;
            
            // Obtener categorías activas
            $categories = Category::getActive();
            
            // Obtener tags populares
            $popularTags = Tag::getPopular(20);
            
            // Obtener configuraciones del blog
            $blogConfig = BlogSetting::getBlogConfig();
            
            return $this->view('blog/author', compact(
                'author', 'posts', 'categories', 'popularTags', 'blogConfig'
            ));
            
        } catch (\Exception $e) {
            flash_error('Error cargando los posts del autor: ' . $e->getMessage());
            return $this->redirect('/blog');
        }
    }
    
    /**
     * Muestra el feed RSS del blog
     */
    public function rss()
    {
        try {
            $posts = Post::where('status', 'published')
                ->where('published_at', '<=', now())
                ->with(['user', 'categories'])
                ->orderBy('published_at', 'desc')
                ->limit(20)
                ->get();
            
            $blogConfig = BlogSetting::getBlogConfig();
            
            header('Content-Type: application/rss+xml; charset=utf-8');
            
            return $this->view('blog/rss', compact('posts', 'blogConfig'));
            
        } catch (\Exception $e) {
            http_response_code(500);
            echo "Error generando RSS feed";
        }
    }
    
    /**
     * Muestra el sitemap del blog
     */
    public function sitemap()
    {
        try {
            $posts = Post::where('status', 'published')
                ->where('published_at', '<=', now())
                ->select('slug', 'updated_at')
                ->orderBy('updated_at', 'desc')
                ->get();
            
            $categories = Category::where('is_active', true)
                ->select('slug', 'updated_at')
                ->orderBy('updated_at', 'desc')
                ->get();
            
            $tags = Tag::where('usage_count', '>', 0)
                ->select('slug', 'updated_at')
                ->orderBy('updated_at', 'desc')
                ->get();
            
            header('Content-Type: application/xml; charset=utf-8');
            
            return $this->view('blog/sitemap', compact('posts', 'categories', 'tags'));
            
        } catch (\Exception $e) {
            http_response_code(500);
            echo "Error generando sitemap";
        }
    }
    
    /**
     * API: Obtiene estadísticas del blog
     */
    public function getStats()
    {
        try {
            $stats = [
                'total_posts' => Post::where('status', 'published')->count(),
                'total_categories' => Category::where('is_active', true)->count(),
                'total_tags' => Tag::where('usage_count', '>', 0)->count(),
                'total_comments' => Comment::where('status', 'approved')->count(),
                'posts_this_month' => Post::where('status', 'published')
                    ->where('published_at', '>=', now()->startOfMonth())
                    ->count(),
                'popular_posts' => Post::getPopular(5),
                'recent_posts' => Post::getRecent(5),
                'popular_categories' => Category::getPopular(5),
                'popular_tags' => Tag::getPopular(10),
            ];
            
            return $this->json($stats);
            
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * API: Obtiene configuraciones del blog
     */
    public function getConfig()
    {
        try {
            $config = BlogSetting::getBlogConfig();
            return $this->json($config);
            
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 500);
        }
    }
}
