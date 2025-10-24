<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use App\Http\Core\Request;
use App\Http\Support\Auth;
use App\Storage\Storage;
use App\Http\Support\Str;

class BlogPostController extends Controller
{
    /**
     * Display a listing of posts for content management
     */
    public function index($request = null)
    {
        try {
            $query = Post::with(['user', 'categories', 'tags'])
                ->orderBy('created_at', 'desc');

            // Search functionality
            if (Request::filled('search')) {
                $search = Request::property('search');
                $query->where(function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('content', 'like', "%{$search}%")
                      ->orWhere('excerpt', 'like', "%{$search}%");
                });
            }

            // Filter by status
            if (Request::filled('status')) {
                $query->where('status', Request::property('status'));
            }

            // Filter by category
            if (Request::filled('category')) {
                $query->whereHas('categories', function($q) {
                    $q->where('id', Request::property('category'));
                });
            }

            // Filter by author
            if (Request::filled('author')) {
                $query->where('user_id', Request::property('author'));
            }

            $posts = $query->paginate(20);
            $categories = Category::orderBy('name')->get();
            $authors = User::select('id', 'nombre', 'apellido')->get();
            
            // Contadores para estadísticas
            $publishedCount = Post::where('status', 'published')->count();
            $draftCount = Post::where('status', 'draft')->count();
            $archivedCount = Post::where('status', 'archived')->count();

            return $this->view('pages/contents/posts/index', compact(
                'posts', 'categories', 'authors', 'publishedCount', 'draftCount', 'archivedCount'
            ));

        } catch (\Exception $e) {
            flash_error('Error cargando los posts: ' . $e->getMessage());
            return $this->redirect('/dashboard');
        }
    }

    /**
     * Show the form for creating a new post
     */
    public function create()
    {
        try {
            $categories = Category::orderBy('name')->get();
            $tags = Tag::orderBy('name')->get();

            return $this->view('pages/contents/posts/create', compact(
                'categories', 'tags'
            ));

        } catch (\Exception $e) {
            flash_error('Error cargando el formulario: ' . $e->getMessage());
            return $this->redirect('/contents/posts');
        }
    }

    /**
     * Store a newly created post
     */
    public function store($request = null)
    {
        try {
            Request::validate([
                'title' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255|unique:posts,slug',
                'content' => 'required|string',
                'excerpt' => 'nullable|string|max:500',
                'status' => 'required|in:draft,published,archived',
                'visibility' => 'required|in:public,private,password_protected',
                'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'featured_image_url' => 'nullable|url',
                'categories' => 'nullable|array',
                'categories.*' => 'exists:categories,id',
                'tags' => 'nullable|string',
                'meta_title' => 'nullable|string|max:60',
                'meta_description' => 'nullable|string|max:160',
                'published_at' => 'nullable|date',
                'password' => 'required_if:visibility,password_protected|string|min:6'
            ]);

            $data = Request::all();
            $data['user_id'] = Auth::id();
            
            // Generate slug if not provided
            if (empty($data['slug'])) {
                $data['slug'] = Str::slug($data['title']);
            }

            // Handle featured image
            if (Request::hasFile('featured_image')) {
                $data['featured_image'] = Request::file('featured_image')->store('posts', 'public');
            } elseif (Request::filled('featured_image_url')) {
                $data['featured_image'] = $data['featured_image_url'];
            }

            // Set published_at if status is published and no date provided
            if ($data['status'] === 'published' && empty($data['published_at'])) {
                $data['published_at'] = now();
            }

            $post = Post::create($data);

            // Attach categories
            if (Request::filled('categories')) {
                $post->categories()->attach(Request::property('categories'));
            }

            // Handle tags
            if (Request::filled('tags')) {
                $tagNames = array_map('trim', explode(',', Request::property('tags')));
                $tagIds = [];
                
                foreach ($tagNames as $tagName) {
                    if (!empty($tagName)) {
                        $tag = Tag::firstOrCreate(['name' => $tagName]);
                        $tagIds[] = $tag->id;
                    }
                }
                
                $post->tags()->attach($tagIds);
            }

            flash_success('Post creado exitosamente');
            return $this->redirect('/contents/posts');

        } catch (\Exception $e) {
            flash_error('Error creando el post: ' . $e->getMessage());
            return $this->redirect('/contents/posts/create');
        }
    }

    /**
     * Display the specified post
     */
    public function show($id)
    {
        try {
            $post = Post::with(['user', 'categories', 'tags', 'comments'])
                ->findOrFail($id);

            return $this->view('pages/contents/posts/show', compact('post'));

        } catch (\Exception $e) {
            flash_error('Error cargando el post: ' . $e->getMessage());
            return $this->redirect('/contents/posts');
        }
    }

    /**
     * Show the form for editing the specified post
     */
    public function edit($id)
    {
        try {
            $post = Post::with(['categories', 'tags'])->findOrFail($id);
            $categories = Category::orderBy('name')->get();
            $tags = Tag::orderBy('name')->get();

            return $this->view('pages/contents/posts/edit', compact(
                'post', 'categories', 'tags'
            ));

        } catch (\Exception $e) {
            flash_error('Error cargando el post: ' . $e->getMessage());
            return $this->redirect('/contents/posts');
        }
    }

    /**
     * Update the specified post
     */
    public function update($request, $id)
    {
        try {
            $post = Post::findOrFail($id);

            Request::validate([
                'title' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255|unique:posts,slug,' . $id,
                'content' => 'required|string',
                'excerpt' => 'nullable|string|max:500',
                'status' => 'required|in:draft,published,archived',
                'visibility' => 'required|in:public,private,password_protected',
                'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'featured_image_url' => 'nullable|url',
                'categories' => 'nullable|array',
                'categories.*' => 'exists:categories,id',
                'tags' => 'nullable|string',
                'meta_title' => 'nullable|string|max:60',
                'meta_description' => 'nullable|string|max:160',
                'published_at' => 'nullable|date',
                'password' => 'required_if:visibility,password_protected|string|min:6'
            ]);

            $data = Request::all();

            // Generate slug if not provided
            if (empty($data['slug'])) {
                $data['slug'] = Str::slug($data['title']);
            }

            // Handle featured image
            if (Request::hasFile('featured_image')) {
                // Delete old image if exists
                if ($post->featured_image && Storage::disk('public')->exists($post->featured_image)) {
                    Storage::disk('public')->delete($post->featured_image);
                }
                $data['featured_image'] = Request::file('featured_image')->store('posts', 'public');
            } elseif (Request::filled('featured_image_url')) {
                $data['featured_image'] = $data['featured_image_url'];
            }

            // Set published_at if status is published and no date provided
            if ($data['status'] === 'published' && empty($data['published_at'])) {
                $data['published_at'] = now();
            }

            $post->update($data);

            // Sync categories
            if (Request::filled('categories')) {
                $post->categories()->sync(Request::property('categories'));
            } else {
                $post->categories()->detach();
            }

            // Handle tags
            if (Request::filled('tags')) {
                $tagNames = array_map('trim', explode(',', Request::property('tags')));
                $tagIds = [];
                
                foreach ($tagNames as $tagName) {
                    if (!empty($tagName)) {
                        $tag = Tag::firstOrCreate(['name' => $tagName]);
                        $tagIds[] = $tag->id;
                    }
                }
                
                $post->tags()->sync($tagIds);
            } else {
                $post->tags()->detach();
            }

            flash_success('Post actualizado exitosamente');
            return $this->redirect('/contents/posts');

        } catch (\Exception $e) {
            flash_error('Error actualizando el post: ' . $e->getMessage());
            return $this->redirect('/contents/posts/' . $id . '/edit');
        }
    }

    /**
     * Remove the specified post
     */
    public function destroy($id)
    {
        try {
            $post = Post::findOrFail($id);

            // Delete featured image if exists
            if ($post->featured_image && Storage::disk('public')->exists($post->featured_image)) {
                Storage::disk('public')->delete($post->featured_image);
            }

            $post->delete();

            flash_success('Post eliminado exitosamente');
            return $this->redirect('/contents/posts');

        } catch (\Exception $e) {
            flash_error('Error eliminando el post: ' . $e->getMessage());
            return $this->redirect('/contents/posts');
        }
    }

    /**
     * Publish a draft post
     */
    public function publish($id)
    {
        try {
            $post = Post::findOrFail($id);
            $post->update([
                'status' => 'published',
                'published_at' => now()
            ]);

            flash_success('Post publicado exitosamente');
            return $this->redirect('/contents/posts');

        } catch (\Exception $e) {
            flash_error('Error publicando el post: ' . $e->getMessage());
            return $this->redirect('/contents/posts');
        }
    }

    /**
     * Unpublish a published post
     */
    public function unpublish($id)
    {
        try {
            $post = Post::findOrFail($id);
            $post->update([
                'status' => 'draft',
                'published_at' => null
            ]);

            flash_success('Post despublicado exitosamente');
            return $this->redirect('/contents/posts');

        } catch (\Exception $e) {
            flash_error('Error despublicando el post: ' . $e->getMessage());
            return $this->redirect('/contents/posts');
        }
    }

    /**
     * Duplicate a post
     */
    public function duplicate($id)
    {
        try {
            $originalPost = Post::with(['categories', 'tags'])->findOrFail($id);
            
            $newPost = $originalPost->replicate();
            $newPost->title = $originalPost->title . ' (Copia)';
            $newPost->slug = $originalPost->slug . '-copia-' . time();
            $newPost->status = 'draft';
            $newPost->published_at = null;
            $newPost->save();

            // Copy categories and tags
            $newPost->categories()->attach($originalPost->categories->pluck('id'));
            $newPost->tags()->attach($originalPost->tags->pluck('id'));

            flash_success('Post duplicado exitosamente');
            return $this->redirect('/contents/posts/' . $newPost->id . '/edit');

        } catch (\Exception $e) {
            flash_error('Error duplicando el post: ' . $e->getMessage());
            return $this->redirect('/contents/posts');
        }
    }
}
