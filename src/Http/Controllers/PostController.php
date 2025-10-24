<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use App\Models\PostMedia;
use App\Models\BlogSetting;
use App\Http\Support\Collection;

/**
 * Controlador para la gestión de posts
 */
class PostController extends Controller
{
    /**
     * Lista todos los posts (admin)
     */
    public function index()
    {
        try {
            if (!can('blog.view')) {
                flash_error('No tienes permisos para ver los posts');
                return $this->redirect('/dashboard');
            }
            
            $posts = Post::with(['user', 'categories', 'tags'])
                ->orderBy('created_at', 'desc')
                ->paginate(20);
            
            return $this->view('admin/blog/posts/index', compact('posts'));
            
        } catch (\Exception $e) {
            flash_error('Error cargando los posts: ' . $e->getMessage());
            return $this->redirect('/dashboard');
        }
    }
    
    /**
     * Muestra el formulario para crear un post
     */
    public function create()
    {
        try {
            if (!can('blog.create')) {
                flash_error('No tienes permisos para crear posts');
                return $this->redirect('/dashboard');
            }
            
            $categories = Category::getActive();
            $tags = Tag::getAll();
            
            return $this->view('admin/blog/posts/create', compact('categories', 'tags'));
            
        } catch (\Exception $e) {
            flash_error('Error cargando el formulario: ' . $e->getMessage());
            return $this->redirect('/admin/blog/posts');
        }
    }
    
    /**
     * Almacena un nuevo post
     */
    public function store()
    {
        try {
            if (!can('blog.create')) {
                flash_error('No tienes permisos para crear posts');
                return $this->redirect('/dashboard');
            }
            
            $data = $this->validatePostData();
            
            // Crear el post
            $post = Post::create([
                'user_id' => auth_user('id'),
                'title' => $data['title'],
                'slug' => $data['slug'],
                'content' => $data['content'],
                'excerpt' => $data['excerpt'],
                'featured_image' => $data['featured_image'],
                'status' => $data['status'],
                'visibility' => $data['visibility'],
                'password' => $data['password'],
                'published_at' => $data['published_at'],
                'meta_title' => $data['meta_title'],
                'meta_description' => $data['meta_description'],
            ]);
            
            // Generar slug si no se proporcionó
            $post->updateSlugIfNeeded();
            
            // Asignar categorías
            if (!empty($data['categories'])) {
                $post->categories()->sync($data['categories']);
            }
            
            // Asignar tags
            if (!empty($data['tags'])) {
                $tagIds = [];
                foreach ($data['tags'] as $tagName) {
                    $tag = Tag::findOrCreate(trim($tagName));
                    $tagIds[] = $tag->id;
                }
                $post->tags()->sync($tagIds);
            }
            
            flash_success('Post creado exitosamente');
            return $this->redirect('/admin/blog/posts/' . $post->id . '/edit');
            
        } catch (\Exception $e) {
            flash_error('Error creando el post: ' . $e->getMessage());
            return $this->redirect('/admin/blog/posts/create');
        }
    }
    
    /**
     * Muestra un post específico (admin)
     */
    public function show(int $id)
    {
        try {
            if (!can('blog.view')) {
                flash_error('No tienes permisos para ver posts');
                return $this->redirect('/dashboard');
            }
            
            $post = Post::with(['user', 'categories', 'tags', 'comments', 'media'])
                ->findOrFail($id);
            
            return $this->view('admin/blog/posts/show', compact('post'));
            
        } catch (\Exception $e) {
            flash_error('Error cargando el post: ' . $e->getMessage());
            return $this->redirect('/admin/blog/posts');
        }
    }
    
    /**
     * Muestra el formulario para editar un post
     */
    public function edit(int $id)
    {
        try {
            $post = Post::findOrFail($id);
            
            if (!can('blog.edit') && $post->user_id !== auth_user('id')) {
                flash_error('No tienes permisos para editar este post');
                return $this->redirect('/admin/blog/posts');
            }
            
            $categories = Category::getActive();
            $tags = Tag::getAll();
            
            // Obtener IDs de categorías y tags actuales
            $currentCategories = $post->categories->pluck('id')->toArray();
            $currentTags = $post->tags->pluck('name')->toArray();
            
            return $this->view('admin/blog/posts/edit', compact(
                'post', 'categories', 'tags', 'currentCategories', 'currentTags'
            ));
            
        } catch (\Exception $e) {
            flash_error('Error cargando el post: ' . $e->getMessage());
            return $this->redirect('/admin/blog/posts');
        }
    }
    
    /**
     * Actualiza un post
     */
    public function update(int $id)
    {
        try {
            $post = Post::findOrFail($id);
            
            if (!can('blog.edit') && $post->user_id !== auth_user('id')) {
                flash_error('No tienes permisos para editar este post');
                return $this->redirect('/admin/blog/posts');
            }
            
            $data = $this->validatePostData($post);
            
            // Actualizar el post
            $post->update([
                'title' => $data['title'],
                'slug' => $data['slug'],
                'content' => $data['content'],
                'excerpt' => $data['excerpt'],
                'featured_image' => $data['featured_image'],
                'status' => $data['status'],
                'visibility' => $data['visibility'],
                'password' => $data['password'],
                'published_at' => $data['published_at'],
                'meta_title' => $data['meta_title'],
                'meta_description' => $data['meta_description'],
            ]);
            
            // Actualizar slug si es necesario
            $post->updateSlugIfNeeded();
            
            // Actualizar categorías
            if (isset($data['categories'])) {
                $post->categories()->sync($data['categories'] ?? []);
            }
            
            // Actualizar tags
            if (isset($data['tags'])) {
                $tagIds = [];
                foreach ($data['tags'] as $tagName) {
                    $tag = Tag::findOrCreate(trim($tagName));
                    $tagIds[] = $tag->id;
                }
                $post->tags()->sync($tagIds);
            }
            
            flash_success('Post actualizado exitosamente');
            return $this->redirect('/admin/blog/posts/' . $post->id . '/edit');
            
        } catch (\Exception $e) {
            flash_error('Error actualizando el post: ' . $e->getMessage());
            return $this->redirect('/admin/blog/posts/' . $id . '/edit');
        }
    }
    
    /**
     * Elimina un post
     */
    public function destroy(int $id)
    {
        try {
            $post = Post::findOrFail($id);
            
            if (!can('blog.delete') && $post->user_id !== auth_user('id')) {
                flash_error('No tienes permisos para eliminar este post');
                return $this->redirect('/admin/blog/posts');
            }
            
            // Eliminar medios asociados
            foreach ($post->media as $media) {
                $media->deleteWithFile();
            }
            
            $post->delete();
            
            flash_success('Post eliminado exitosamente');
            return $this->redirect('/admin/blog/posts');
            
        } catch (\Exception $e) {
            flash_error('Error eliminando el post: ' . $e->getMessage());
            return $this->redirect('/admin/blog/posts');
        }
    }
    
    /**
     * Publica un post
     */
    public function publish(int $id)
    {
        try {
            $post = Post::findOrFail($id);
            
            if (!can('blog.publish') && $post->user_id !== auth_user('id')) {
                flash_error('No tienes permisos para publicar este post');
                return $this->redirect('/admin/blog/posts');
            }
            
            $post->publish();
            
            flash_success('Post publicado exitosamente');
            return $this->redirect('/admin/blog/posts/' . $post->id . '/edit');
            
        } catch (\Exception $e) {
            flash_error('Error publicando el post: ' . $e->getMessage());
            return $this->redirect('/admin/blog/posts');
        }
    }
    
    /**
     * Marca un post como borrador
     */
    public function draft(int $id)
    {
        try {
            $post = Post::findOrFail($id);
            
            if (!can('blog.edit') && $post->user_id !== auth_user('id')) {
                flash_error('No tienes permisos para editar este post');
                return $this->redirect('/admin/blog/posts');
            }
            
            $post->draft();
            
            flash_success('Post marcado como borrador');
            return $this->redirect('/admin/blog/posts/' . $post->id . '/edit');
            
        } catch (\Exception $e) {
            flash_error('Error actualizando el post: ' . $e->getMessage());
            return $this->redirect('/admin/blog/posts');
        }
    }
    
    /**
     * Duplica un post
     */
    public function duplicate(int $id)
    {
        try {
            if (!can('blog.create')) {
                flash_error('No tienes permisos para crear posts');
                return $this->redirect('/dashboard');
            }
            
            $originalPost = Post::findOrFail($id);
            
            $newPost = Post::create([
                'user_id' => auth_user('id'),
                'title' => $originalPost->title . ' (Copia)',
                'slug' => $originalPost->slug . '-copia',
                'content' => $originalPost->content,
                'excerpt' => $originalPost->excerpt,
                'featured_image' => $originalPost->featured_image,
                'status' => 'draft',
                'visibility' => $originalPost->visibility,
                'meta_title' => $originalPost->meta_title,
                'meta_description' => $originalPost->meta_description,
            ]);
            
            // Generar slug único
            $newPost->updateSlugIfNeeded();
            
            // Copiar categorías y tags
            $newPost->categories()->sync($originalPost->categories->pluck('id'));
            $newPost->tags()->sync($originalPost->tags->pluck('id'));
            
            flash_success('Post duplicado exitosamente');
            return $this->redirect('/admin/blog/posts/' . $newPost->id . '/edit');
            
        } catch (\Exception $e) {
            flash_error('Error duplicando el post: ' . $e->getMessage());
            return $this->redirect('/admin/blog/posts');
        }
    }
    
    /**
     * Obtiene estadísticas de un post
     */
    public function stats(int $id)
    {
        try {
            $post = Post::findOrFail($id);
            
            if (!can('blog.view') && $post->user_id !== auth_user('id')) {
                flash_error('No tienes permisos para ver las estadísticas de este post');
                return $this->redirect('/admin/blog/posts');
            }
            
            $stats = $post->getStats();
            
            return $this->view('admin/blog/posts/stats', compact('post', 'stats'));
            
        } catch (\Exception $e) {
            flash_error('Error cargando las estadísticas: ' . $e->getMessage());
            return $this->redirect('/admin/blog/posts');
        }
    }
    
    /**
     * API: Obtiene posts para AJAX
     */
    public function apiIndex()
    {
        try {
            $posts = Post::with(['user', 'categories', 'tags'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);
            
            return $this->json($posts);
            
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * API: Obtiene un post específico
     */
    public function apiShow(int $id)
    {
        try {
            $post = Post::with(['user', 'categories', 'tags', 'media'])
                ->findOrFail($id);
            
            return $this->json($post);
            
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 404);
        }
    }
    
    /**
     * Valida los datos del post
     */
    private function validatePostData(?Post $post = null): array
    {
        $rules = [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => 'required|in:draft,published,archived',
            'visibility' => 'required|in:public,private,password_protected',
        ];
        
        $data = [
            'title' => $_POST['title'] ?? '',
            'slug' => $_POST['slug'] ?? '',
            'content' => $_POST['content'] ?? '',
            'excerpt' => $_POST['excerpt'] ?? '',
            'featured_image' => $_POST['featured_image'] ?? '',
            'status' => $_POST['status'] ?? 'draft',
            'visibility' => $_POST['visibility'] ?? 'public',
            'password' => $_POST['password'] ?? '',
            'published_at' => $_POST['published_at'] ?? null,
            'meta_title' => $_POST['meta_title'] ?? '',
            'meta_description' => $_POST['meta_description'] ?? '',
            'categories' => $_POST['categories'] ?? [],
            'tags' => $_POST['tags'] ?? [],
        ];
        
        // Validar slug único
        if (!empty($data['slug'])) {
            $query = Post::where('slug', $data['slug']);
            if ($post) {
                $query->where('id', '!=', $post->id);
            }
            if ($query->exists()) {
                throw new \Exception('El slug ya está en uso');
            }
        }
        
        // Validar contraseña si es requerida
        if ($data['visibility'] === 'password_protected' && empty($data['password'])) {
            throw new \Exception('La contraseña es requerida para posts protegidos');
        }
        
        // Validar fecha de publicación
        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }
        
        return $data;
    }
}
