<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Http\Core\Request;
use App\Http\Support\Str;

class BlogTagController extends Controller
{
    /**
     * Display a listing of tags
     */
    public function index($request = null)
    {
        try {
            $query = Tag::withCount('posts')
                ->orderBy('name');

            // Search functionality
            if (Request::filled('search')) {
                $search = Request::property('search');
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            }

            // Filter by status
            if (Request::filled('status')) {
                $query->where('status', Request::property('status'));
            }

            // Sort options
            $sort = Request::property('sort', 'name');
            $direction = Request::property('direction', 'asc');

            switch ($sort) {
                case 'posts_count':
                    $query->orderBy('posts_count', $direction);
                    break;
                case 'created_at':
                    $query->orderBy('created_at', $direction);
                    break;
                default:
                    $query->orderBy('name', $direction);
            }

            $tags = $query->paginate(20);

            return $this->view('pages/contents/tags/index', compact('tags'));

        } catch (\Exception $e) {
            flash_error('Error cargando las etiquetas: ' . $e->getMessage());
            return $this->redirect('/dashboard');
        }
    }

    /**
     * Show the form for creating a new tag
     */
    public function create()
    {
        try {
            return $this->view('pages/contents/tags/create');

        } catch (\Exception $e) {
            flash_error('Error cargando el formulario: ' . $e->getMessage());
            return $this->redirect('/contents/tags');
        }
    }

    /**
     * Store a newly created tag
     */
    public function store($request = null)
    {
        try {
            Request::validate([
                'name' => 'required|string|max:255|unique:tags,name',
                'slug' => 'nullable|string|max:255|unique:tags,slug',
                'description' => 'nullable|string|max:500',
                'color' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
                'status' => 'required|in:active,inactive'
            ]);

            $data = Request::all();

            // Generate slug if not provided
            if (empty($data['slug'])) {
                $data['slug'] = Str::slug($data['name']);
            }

            // Set default color if not provided
            if (empty($data['color'])) {
                $data['color'] = '#6b7280'; // Default gray
            }

            $tag = Tag::create($data);

            flash_success('Etiqueta creada exitosamente');
            return $this->redirect('/contents/tags');

        } catch (\Exception $e) {
            flash_error('Error creando la etiqueta: ' . $e->getMessage());
            return $this->redirect('/contents/tags/create');
        }
    }

    /**
     * Display the specified tag
     */
    public function show($id)
    {
        try {
            $tag = Tag::withCount('posts')
                ->findOrFail($id);

            $posts = $tag->posts()
                ->with(['user', 'categories'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            // Get related tags (tags used with the same posts)
            $relatedTags = Tag::whereHas('posts', function($query) use ($tag) {
                $query->whereIn('id', $tag->posts()->pluck('posts.id'));
            })
            ->where('id', '!=', $tag->id)
            ->withCount('posts')
            ->orderBy('posts_count', 'desc')
            ->limit(10)
            ->get();

            return $this->view('pages/contents/tags/show', compact('tag', 'posts', 'relatedTags'));

        } catch (\Exception $e) {
            flash_error('Error cargando la etiqueta: ' . $e->getMessage());
            return $this->redirect('/contents/tags');
        }
    }

    /**
     * Show the form for editing the specified tag
     */
    public function edit($id)
    {
        try {
            $tag = Tag::findOrFail($id);

            return $this->view('pages/contents/tags/edit', compact('tag'));

        } catch (\Exception $e) {
            flash_error('Error cargando la etiqueta: ' . $e->getMessage());
            return $this->redirect('/contents/tags');
        }
    }

    /**
     * Update the specified tag
     */
    public function update($request, $id)
    {
        try {
            $tag = Tag::findOrFail($id);

            Request::validate([
                'name' => 'required|string|max:255|unique:tags,name,' . $id,
                'slug' => 'nullable|string|max:255|unique:tags,slug,' . $id,
                'description' => 'nullable|string|max:500',
                'color' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
                'status' => 'required|in:active,inactive'
            ]);

            $data = Request::all();

            // Generate slug if not provided
            if (empty($data['slug'])) {
                $data['slug'] = Str::slug($data['name']);
            }

            // Set default color if not provided
            if (empty($data['color'])) {
                $data['color'] = '#6b7280'; // Default gray
            }

            $tag->update($data);

            flash_success('Etiqueta actualizada exitosamente');
            return $this->redirect('/contents/tags');

        } catch (\Exception $e) {
            flash_error('Error actualizando la etiqueta: ' . $e->getMessage());
            return $this->redirect('/contents/tags/' . $id . '/edit');
        }
    }

    /**
     * Remove the specified tag
     */
    public function destroy($id)
    {
        try {
            $tag = Tag::findOrFail($id);

            // Check if tag has posts
            if ($tag->posts()->count() > 0) {
                flash_error('No se puede eliminar la etiqueta porque tiene posts asociados');
                return $this->redirect('/contents/tags');
            }

            $tag->delete();

            flash_success('Etiqueta eliminada exitosamente');
            return $this->redirect('/contents/tags');

        } catch (\Exception $e) {
            flash_error('Error eliminando la etiqueta: ' . $e->getMessage());
            return $this->redirect('/contents/tags');
        }
    }

    /**
     * Toggle tag status
     */
    public function toggleStatus($id)
    {
        try {
            $tag = Tag::findOrFail($id);
            $tag->update([
                'status' => $tag->status === 'active' ? 'inactive' : 'active'
            ]);

            $status = $tag->status === 'active' ? 'activada' : 'desactivada';
            flash_success("Etiqueta {$status} exitosamente");
            return $this->redirect('/contents/tags');

        } catch (\Exception $e) {
            flash_error('Error cambiando el estado de la etiqueta: ' . $e->getMessage());
            return $this->redirect('/contents/tags');
        }
    }

    /**
     * Get tags for AJAX requests
     */
    public function getTags($request = null)
    {
        try {
            $query = Tag::where('status', 'active')
                ->orderBy('name');

            if (Request::filled('search')) {
                $query->where('name', 'like', '%' . Request::property('search') . '%');
            }

            $tags = $query->limit(20)->get();

            return response()->json([
                'success' => true,
                'data' => $tags
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error cargando las etiquetas: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Merge tags (combine two tags into one)
     */
    public function merge($request, $id)
    {
        try {
            Request::validate([
                'target_tag_id' => 'required|exists:tags,id|different:' . $id
            ]);

            $sourceTag = Tag::findOrFail($id);
            $targetTag = Tag::findOrFail(Request::property('target_tag_id'));

            // Move all posts from source tag to target tag
            $sourceTag->posts()->each(function($post) use ($targetTag) {
                if (!$targetTag->posts()->where('post_id', $post->id)->exists()) {
                    $targetTag->posts()->attach($post->id);
                }
            });

            // Delete source tag
            $sourceTag->delete();

            flash_success("Etiqueta '{$sourceTag->name}' fusionada con '{$targetTag->name}' exitosamente");
            return $this->redirect('/contents/tags');

        } catch (\Exception $e) {
            flash_error('Error fusionando las etiquetas: ' . $e->getMessage());
            return $this->redirect('/contents/tags');
        }
    }

    /**
     * Bulk actions on tags
     */
    public function bulkAction($request = null)
    {
        try {
            Request::validate([
                'action' => 'required|in:activate,deactivate,delete',
                'tag_ids' => 'required|array|min:1',
                'tag_ids.*' => 'exists:tags,id'
            ]);

            $tagIds = Request::property('tag_ids');
            $action = Request::property('action');

            switch ($action) {
                case 'activate':
                    Tag::whereIn('id', $tagIds)->update(['status' => 'active']);
                    flash_success(count($tagIds) . ' etiquetas activadas exitosamente');
                    break;

                case 'deactivate':
                    Tag::whereIn('id', $tagIds)->update(['status' => 'inactive']);
                    flash_success(count($tagIds) . ' etiquetas desactivadas exitosamente');
                    break;

                case 'delete':
                    // Check if any tag has posts
                    $tagsWithPosts = Tag::whereIn('id', $tagIds)
                        ->whereHas('posts')
                        ->count();

                    if ($tagsWithPosts > 0) {
                        flash_error('No se pueden eliminar etiquetas que tienen posts asociados');
                        return $this->redirect('/contents/tags');
                    }

                    Tag::whereIn('id', $tagIds)->delete();
                    flash_success(count($tagIds) . ' etiquetas eliminadas exitosamente');
                    break;
            }

            return $this->redirect('/contents/tags');

        } catch (\Exception $e) {
            flash_error('Error ejecutando la acción: ' . $e->getMessage());
            return $this->redirect('/contents/tags');
        }
    }

    // ==========================================
    // MÉTODOS PARA GESTIÓN DE CONTENIDO (/contents/*)
    // ==========================================

    /**
     * Display a listing of tags for content management
     */
    public function contentsIndex($request = null)
    {
        try {
            // Prueba simple sin withCount para verificar si ese es el problema
            $tags = Tag::orderBy('name')->paginate(20);
            
            // Contadores para estadísticas
            $activeCount = Tag::where('is_active', true)->count();
            $inactiveCount = Tag::where('is_active', false)->count();
            $withPostsCount = Tag::whereHas('posts')->count();
            
            return $this->view('pages/contents/tags/index', compact('tags', 'activeCount', 'inactiveCount', 'withPostsCount'));
            
        } catch (\Exception $e) {
            flash_error('Error cargando las etiquetas: ' . $e->getMessage());
            return $this->redirect('/dashboard');
        }
    }

    /**
     * Show the form for creating a new tag for content management
     */
    public function contentsCreate()
    {
        try {
            return $this->view('pages/contents/tags/create');
            
        } catch (\Exception $e) {
            flash_error('Error cargando el formulario: ' . $e->getMessage());
            return $this->redirect('/contents/tags');
        }
    }

    /**
     * Store a newly created tag for content management
     */
    public function contentsStore($request = null)
    {
        return $this->store($request);
    }

    /**
     * Display the specified tag for content management
     */
    public function contentsShow($id)
    {
        return $this->show($id);
    }

    /**
     * Show the form for editing the specified tag for content management
     */
    public function contentsEdit($id)
    {
        return $this->edit($id);
    }

    /**
     * Update the specified tag for content management
     */
    public function contentsUpdate($request, $id)
    {
        return $this->update($request, $id);
    }

    /**
     * Remove the specified tag for content management
     */
    public function contentsDestroy($id)
    {
        return $this->destroy($id);
    }
}
