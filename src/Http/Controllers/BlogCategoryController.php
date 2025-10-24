<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Core\Request;
use App\Http\Support\Str;

class BlogCategoryController extends Controller
{
    /**
     * Display a listing of categories
     */
    public function index($request = null)
    {
        try {
            $query = Category::withCount('posts')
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

            $categories = $query->paginate(20);

            return $this->view('pages/contents/categories/index', compact('categories'));

        } catch (\Exception $e) {
            flash_error('Error cargando las categorías: ' . $e->getMessage());
            return $this->redirect('/dashboard');
        }
    }

    /**
     * Show the form for creating a new category
     */
    public function create()
    {
        try {
            $parentCategories = Category::whereNull('parent_id')
                ->orderBy('name')
                ->get();

            return $this->view('pages/contents/categories/create', compact('parentCategories'));

        } catch (\Exception $e) {
            flash_error('Error cargando el formulario: ' . $e->getMessage());
            return $this->redirect('/contents/categories');
        }
    }

    /**
     * Store a newly created category
     */
    public function store($request = null)
    {
        try {
            Request::validate([
                'name' => 'required|string|max:255|unique:categories,name',
                'slug' => 'nullable|string|max:255|unique:categories,slug',
                'description' => 'nullable|string|max:500',
                'parent_id' => 'nullable|exists:categories,id',
                'color' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
                'icon' => 'nullable|string|max:100',
                'status' => 'required|in:active,inactive',
                'sort_order' => 'nullable|integer|min:0'
            ]);

            $data = Request::all();

            // Generate slug if not provided
            if (empty($data['slug'])) {
                $data['slug'] = Str::slug($data['name']);
            }

            // Set default color if not provided
            if (empty($data['color'])) {
                $data['color'] = '#3b82f6'; // Default blue
            }

            // Set default sort order if not provided
            if (empty($data['sort_order'])) {
                $data['sort_order'] = 0;
            }

            $category = Category::create($data);

            flash_success('Categoría creada exitosamente');
            return $this->redirect('/contents/categories');

        } catch (\Exception $e) {
            flash_error('Error creando la categoría: ' . $e->getMessage());
            return $this->redirect('/contents/categories/create');
        }
    }

    /**
     * Display the specified category
     */
    public function show($id)
    {
        try {
            $category = Category::with(['posts', 'children', 'parent'])
                ->withCount('posts')
                ->findOrFail($id);

            $posts = $category->posts()
                ->with(['user', 'tags'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return $this->view('pages/contents/categories/show', compact('category', 'posts'));

        } catch (\Exception $e) {
            flash_error('Error cargando la categoría: ' . $e->getMessage());
            return $this->redirect('/contents/categories');
        }
    }

    /**
     * Show the form for editing the specified category
     */
    public function edit($id)
    {
        try {
            $category = Category::findOrFail($id);
            $parentCategories = Category::whereNull('parent_id')
                ->where('id', '!=', $id)
                ->orderBy('name')
                ->get();

            return $this->view('pages/contents/categories/edit', compact(
                'category', 'parentCategories'
            ));

        } catch (\Exception $e) {
            flash_error('Error cargando la categoría: ' . $e->getMessage());
            return $this->redirect('/contents/categories');
        }
    }

    /**
     * Update the specified category
     */
    public function update($request, $id)
    {
        try {
            $category = Category::findOrFail($id);

            Request::validate([
                'name' => 'required|string|max:255|unique:categories,name,' . $id,
                'slug' => 'nullable|string|max:255|unique:categories,slug,' . $id,
                'description' => 'nullable|string|max:500',
                'parent_id' => 'nullable|exists:categories,id|not_in:' . $id,
                'color' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
                'icon' => 'nullable|string|max:100',
                'status' => 'required|in:active,inactive',
                'sort_order' => 'nullable|integer|min:0'
            ]);

            $data = Request::all();

            // Generate slug if not provided
            if (empty($data['slug'])) {
                $data['slug'] = Str::slug($data['name']);
            }

            // Set default color if not provided
            if (empty($data['color'])) {
                $data['color'] = '#3b82f6'; // Default blue
            }

            // Set default sort order if not provided
            if (empty($data['sort_order'])) {
                $data['sort_order'] = 0;
            }

            $category->update($data);

            flash_success('Categoría actualizada exitosamente');
            return $this->redirect('/contents/categories');

        } catch (\Exception $e) {
            flash_error('Error actualizando la categoría: ' . $e->getMessage());
            return $this->redirect('/contents/categories/' . $id . '/edit');
        }
    }

    /**
     * Remove the specified category
     */
    public function destroy($id)
    {
        try {
            $category = Category::findOrFail($id);

            // Check if category has posts
            if ($category->posts()->count() > 0) {
                flash_error('No se puede eliminar la categoría porque tiene posts asociados');
                return $this->redirect('/contents/categories');
            }

            // Check if category has children
            if ($category->children()->count() > 0) {
                flash_error('No se puede eliminar la categoría porque tiene subcategorías');
                return $this->redirect('/contents/categories');
            }

            $category->delete();

            flash_success('Categoría eliminada exitosamente');
            return $this->redirect('/contents/categories');

        } catch (\Exception $e) {
            flash_error('Error eliminando la categoría: ' . $e->getMessage());
            return $this->redirect('/contents/categories');
        }
    }

    /**
     * Toggle category status
     */
    public function toggleStatus($id)
    {
        try {
            $category = Category::findOrFail($id);
            $category->update([
                'status' => $category->status === 'active' ? 'inactive' : 'active'
            ]);

            $status = $category->status === 'active' ? 'activada' : 'desactivada';
            flash_success("Categoría {$status} exitosamente");
            return $this->redirect('/contents/categories');

        } catch (\Exception $e) {
            flash_error('Error cambiando el estado de la categoría: ' . $e->getMessage());
            return $this->redirect('/contents/categories');
        }
    }

    /**
     * Get categories for AJAX requests
     */
    public function getCategories($request = null)
    {
        try {
            $query = Category::where('status', 'active')
                ->orderBy('name');

            if (Request::filled('search')) {
                $query->where('name', 'like', '%' . Request::property('search') . '%');
            }

            $categories = $query->limit(20)->get();

            return response()->json([
                'success' => true,
                'data' => $categories
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error cargando las categorías: ' . $e->getMessage()
            ], 500);
        }
    }

    // ==========================================
    // MÉTODOS PARA GESTIÓN DE CONTENIDO (/contents/*)
    // ==========================================

    /**
     * Display a listing of categories for content management
     */
    public function contentsIndex($request = null)
    {
        try {
            // Prueba simple sin withCount para verificar si ese es el problema
            $categories = Category::orderBy('name')->paginate(20);
            
            // Contadores para estadísticas
            $activeCount = Category::where('is_active', true)->count();
            $inactiveCount = Category::where('is_active', false)->count();
            $withPostsCount = Category::whereHas('posts')->count();
            
            return $this->view('pages/contents/categories/index', compact('categories', 'activeCount', 'inactiveCount', 'withPostsCount'));
            
        } catch (\Exception $e) {
            flash_error('Error cargando las categorías: ' . $e->getMessage());
            return $this->redirect('/dashboard');
        }
    }

    /**
     * Show the form for creating a new category for content management
     */
    public function contentsCreate()
    {
        try {
            $parentCategories = Category::whereNull('parent_id')
                ->where('is_active', true)
                ->orderBy('name')
                ->get();

            return $this->view('pages/contents/categories/create', compact('parentCategories'));
            
        } catch (\Exception $e) {
            flash_error('Error cargando el formulario: ' . $e->getMessage());
            return $this->redirect('/contents/categories');
        }
    }

    /**
     * Store a newly created category for content management
     */
    public function contentsStore($request = null)
    {
        return $this->store($request);
    }

    /**
     * Display the specified category for content management
     */
    public function contentsShow($id)
    {
        return $this->show($id);
    }

    /**
     * Show the form for editing the specified category for content management
     */
    public function contentsEdit($id)
    {
        return $this->edit($id);
    }

    /**
     * Update the specified category for content management
     */
    public function contentsUpdate($request, $id)
    {
        return $this->update($request, $id);
    }

    /**
     * Remove the specified category for content management
     */
    public function contentsDestroy($id)
    {
        return $this->destroy($id);
    }
}
