<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;

/**
 * Controlador para la gestión de categorías del blog
 */
class BlogCategoryController extends Controller
{
    /**
     * Lista todas las categorías (admin)
     */
    public function index()
    {
        try {
            if (!can('blog.manage_categories')) {
                flash_error('No tienes permisos para gestionar categorías');
                return $this->redirect('/dashboard');
            }
            
            $categories = Category::with(['parent', 'children'])
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();
            
            $mainCategories = Category::getMain();
            $hierarchy = Category::getHierarchy();
            
            return $this->view('admin/blog/categories/index', compact('categories', 'mainCategories', 'hierarchy'));
            
        } catch (\Exception $e) {
            flash_error('Error cargando las categorías: ' . $e->getMessage());
            return $this->redirect('/dashboard');
        }
    }
    
    /**
     * Muestra el formulario para crear una categoría
     */
    public function create()
    {
        try {
            if (!can('blog.manage_categories')) {
                flash_error('No tienes permisos para crear categorías');
                return $this->redirect('/dashboard');
            }
            
            $categories = Category::getMain();
            
            return $this->view('admin/blog/categories/create', compact('categories'));
            
        } catch (\Exception $e) {
            flash_error('Error cargando el formulario: ' . $e->getMessage());
            return $this->redirect('/admin/blog/categories');
        }
    }
    
    /**
     * Almacena una nueva categoría
     */
    public function store()
    {
        try {
            if (!can('blog.manage_categories')) {
                flash_error('No tienes permisos para crear categorías');
                return $this->redirect('/dashboard');
            }
            
            $data = $this->validateCategoryData();
            
            $category = Category::create([
                'parent_id' => $data['parent_id'],
                'name' => $data['name'],
                'slug' => $data['slug'],
                'description' => $data['description'],
                'color' => $data['color'],
                'icon' => $data['icon'],
                'sort_order' => $data['sort_order'],
                'is_active' => $data['is_active'],
            ]);
            
            // Generar slug si no se proporcionó
            $category->updateSlugIfNeeded();
            
            flash_success('Categoría creada exitosamente');
            return $this->redirect('/admin/blog/categories');
            
        } catch (\Exception $e) {
            flash_error('Error creando la categoría: ' . $e->getMessage());
            return $this->redirect('/admin/blog/categories/create');
        }
    }
    
    /**
     * Muestra una categoría específica (admin)
     */
    public function show(int $id)
    {
        try {
            if (!can('blog.manage_categories')) {
                flash_error('No tienes permisos para ver categorías');
                return $this->redirect('/dashboard');
            }
            
            $category = Category::with(['parent', 'children', 'posts'])
                ->findOrFail($id);
            
            $stats = $category->getStats();
            
            return $this->view('admin/blog/categories/show', compact('category', 'stats'));
            
        } catch (\Exception $e) {
            flash_error('Error cargando la categoría: ' . $e->getMessage());
            return $this->redirect('/admin/blog/categories');
        }
    }
    
    /**
     * Muestra el formulario para editar una categoría
     */
    public function edit(int $id)
    {
        try {
            if (!can('blog.manage_categories')) {
                flash_error('No tienes permisos para editar categorías');
                return $this->redirect('/dashboard');
            }
            
            $category = Category::findOrFail($id);
            $categories = Category::where('id', '!=', $id)
                ->where(function($query) use ($id) {
                    $query->whereNull('parent_id')
                          ->orWhere('parent_id', '!=', $id);
                })
                ->orderBy('name')
                ->get();
            
            return $this->view('admin/blog/categories/edit', compact('category', 'categories'));
            
        } catch (\Exception $e) {
            flash_error('Error cargando la categoría: ' . $e->getMessage());
            return $this->redirect('/admin/blog/categories');
        }
    }
    
    /**
     * Actualiza una categoría
     */
    public function update(int $id)
    {
        try {
            if (!can('blog.manage_categories')) {
                flash_error('No tienes permisos para editar categorías');
                return $this->redirect('/dashboard');
            }
            
            $category = Category::findOrFail($id);
            $data = $this->validateCategoryData($category);
            
            $category->update([
                'parent_id' => $data['parent_id'],
                'name' => $data['name'],
                'slug' => $data['slug'],
                'description' => $data['description'],
                'color' => $data['color'],
                'icon' => $data['icon'],
                'sort_order' => $data['sort_order'],
                'is_active' => $data['is_active'],
            ]);
            
            // Actualizar slug si es necesario
            $category->updateSlugIfNeeded();
            
            flash_success('Categoría actualizada exitosamente');
            return $this->redirect('/admin/blog/categories');
            
        } catch (\Exception $e) {
            flash_error('Error actualizando la categoría: ' . $e->getMessage());
            return $this->redirect('/admin/blog/categories/' . $id . '/edit');
        }
    }
    
    /**
     * Elimina una categoría
     */
    public function destroy(int $id)
    {
        try {
            if (!can('blog.manage_categories')) {
                flash_error('No tienes permisos para eliminar categorías');
                return $this->redirect('/dashboard');
            }
            
            $category = Category::findOrFail($id);
            
            if (!$category->canBeDeleted()) {
                flash_error('No se puede eliminar la categoría porque tiene posts o subcategorías asociadas');
                return $this->redirect('/admin/blog/categories');
            }
            
            $category->delete();
            
            flash_success('Categoría eliminada exitosamente');
            return $this->redirect('/admin/blog/categories');
            
        } catch (\Exception $e) {
            flash_error('Error eliminando la categoría: ' . $e->getMessage());
            return $this->redirect('/admin/blog/categories');
        }
    }
    
    /**
     * Reordena las categorías
     */
    public function reorder()
    {
        try {
            if (!can('blog.manage_categories')) {
                flash_error('No tienes permisos para reordenar categorías');
                return $this->redirect('/dashboard');
            }
            
            $order = $_POST['order'] ?? [];
            
            foreach ($order as $index => $categoryId) {
                Category::where('id', $categoryId)->update(['sort_order' => $index + 1]);
            }
            
            return $this->json(['success' => true, 'message' => 'Categorías reordenadas exitosamente']);
            
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * Toggle del estado activo de una categoría
     */
    public function toggleActive(int $id)
    {
        try {
            if (!can('blog.manage_categories')) {
                flash_error('No tienes permisos para editar categorías');
                return $this->redirect('/dashboard');
            }
            
            $category = Category::findOrFail($id);
            $category->update(['is_active' => !$category->is_active]);
            
            $status = $category->is_active ? 'activada' : 'desactivada';
            flash_success("Categoría {$status} exitosamente");
            
            return $this->redirect('/admin/blog/categories');
            
        } catch (\Exception $e) {
            flash_error('Error actualizando la categoría: ' . $e->getMessage());
            return $this->redirect('/admin/blog/categories');
        }
    }
    
    /**
     * API: Obtiene categorías para AJAX
     */
    public function apiIndex()
    {
        try {
            $categories = Category::getHierarchy();
            return $this->json($categories);
            
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * API: Obtiene categorías populares
     */
    public function apiPopular()
    {
        try {
            $limit = (int) ($_GET['limit'] ?? 10);
            $categories = Category::getPopular($limit);
            
            return $this->json($categories);
            
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * API: Busca categorías
     */
    public function apiSearch()
    {
        try {
            $term = $_GET['q'] ?? '';
            if (empty($term)) {
                return $this->json([]);
            }
            
            $categories = Category::search($term);
            return $this->json($categories);
            
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * Valida los datos de la categoría
     */
    private function validateCategoryData(?Category $category = null): array
    {
        $data = [
            'parent_id' => !empty($_POST['parent_id']) ? (int) $_POST['parent_id'] : null,
            'name' => trim($_POST['name'] ?? ''),
            'slug' => trim($_POST['slug'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'color' => trim($_POST['color'] ?? '#3B82F6'),
            'icon' => trim($_POST['icon'] ?? ''),
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
            'is_active' => isset($_POST['is_active']),
        ];
        
        // Validaciones
        if (empty($data['name'])) {
            throw new \Exception('El nombre de la categoría es requerido');
        }
        
        // Validar slug único
        if (!empty($data['slug'])) {
            $query = Category::where('slug', $data['slug']);
            if ($category) {
                $query->where('id', '!=', $category->id);
            }
            if ($query->exists()) {
                throw new \Exception('El slug ya está en uso');
            }
        }
        
        // Validar parent_id
        if ($data['parent_id'] && $category) {
            if ($data['parent_id'] == $category->id) {
                throw new \Exception('Una categoría no puede ser padre de sí misma');
            }
            
            // Verificar que no se cree un bucle infinito
            $parent = Category::find($data['parent_id']);
            if ($parent && $parent->parent_id == $category->id) {
                throw new \Exception('No se puede crear un bucle en la jerarquía de categorías');
            }
        }
        
        // Validar color
        if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $data['color'])) {
            throw new \Exception('Color inválido. Debe ser un código hexadecimal válido');
        }
        
        return $data;
    }
}
