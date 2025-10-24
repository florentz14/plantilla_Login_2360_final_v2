<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\Post;

/**
 * Controlador para la gestión de tags del blog
 */
class BlogTagController extends Controller
{
    /**
     * Lista todos los tags (admin)
     */
    public function index()
    {
        try {
            if (!can('blog.manage_tags')) {
                flash_error('No tienes permisos para gestionar tags');
                return $this->redirect('/dashboard');
            }
            
            $search = $_GET['search'] ?? '';
            $sort = $_GET['sort'] ?? 'usage_count';
            
            $tags = Tag::when(!empty($search), function($query) use ($search) {
                return $query->where(function($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('description', 'LIKE', "%{$search}%");
                });
            })
            ->orderBy($sort, 'desc')
            ->orderBy('name')
            ->paginate(20);
            
            $stats = [
                'total' => Tag::count(),
                'used' => Tag::where('usage_count', '>', 0)->count(),
                'unused' => Tag::where('usage_count', 0)->count(),
                'most_used' => Tag::getMostUsed(5),
            ];
            
            return $this->view('admin/blog/tags/index', compact('tags', 'stats', 'search', 'sort'));
            
        } catch (\Exception $e) {
            flash_error('Error cargando los tags: ' . $e->getMessage());
            return $this->redirect('/dashboard');
        }
    }
    
    /**
     * Muestra el formulario para crear un tag
     */
    public function create()
    {
        try {
            if (!can('blog.manage_tags')) {
                flash_error('No tienes permisos para crear tags');
                return $this->redirect('/dashboard');
            }
            
            return $this->view('admin/blog/tags/create');
            
        } catch (\Exception $e) {
            flash_error('Error cargando el formulario: ' . $e->getMessage());
            return $this->redirect('/admin/blog/tags');
        }
    }
    
    /**
     * Almacena un nuevo tag
     */
    public function store()
    {
        try {
            if (!can('blog.manage_tags')) {
                flash_error('No tienes permisos para crear tags');
                return $this->redirect('/dashboard');
            }
            
            $data = $this->validateTagData();
            
            $tag = Tag::create([
                'name' => $data['name'],
                'slug' => $data['slug'],
                'description' => $data['description'],
                'color' => $data['color'],
            ]);
            
            // Generar slug si no se proporcionó
            $tag->updateSlugIfNeeded();
            
            flash_success('Tag creado exitosamente');
            return $this->redirect('/admin/blog/tags');
            
        } catch (\Exception $e) {
            flash_error('Error creando el tag: ' . $e->getMessage());
            return $this->redirect('/admin/blog/tags/create');
        }
    }
    
    /**
     * Muestra un tag específico (admin)
     */
    public function show(int $id)
    {
        try {
            if (!can('blog.manage_tags')) {
                flash_error('No tienes permisos para ver tags');
                return $this->redirect('/dashboard');
            }
            
            $tag = Tag::findOrFail($id);
            $stats = $tag->getStats();
            
            $posts = $tag->publishedPosts()
                ->with(['user', 'categories'])
                ->orderBy('published_at', 'desc')
                ->paginate(10);
            
            $relatedTags = $tag->getRelatedTags(10);
            
            return $this->view('admin/blog/tags/show', compact('tag', 'stats', 'posts', 'relatedTags'));
            
        } catch (\Exception $e) {
            flash_error('Error cargando el tag: ' . $e->getMessage());
            return $this->redirect('/admin/blog/tags');
        }
    }
    
    /**
     * Muestra el formulario para editar un tag
     */
    public function edit(int $id)
    {
        try {
            if (!can('blog.manage_tags')) {
                flash_error('No tienes permisos para editar tags');
                return $this->redirect('/dashboard');
            }
            
            $tag = Tag::findOrFail($id);
            
            return $this->view('admin/blog/tags/edit', compact('tag'));
            
        } catch (\Exception $e) {
            flash_error('Error cargando el tag: ' . $e->getMessage());
            return $this->redirect('/admin/blog/tags');
        }
    }
    
    /**
     * Actualiza un tag
     */
    public function update(int $id)
    {
        try {
            if (!can('blog.manage_tags')) {
                flash_error('No tienes permisos para editar tags');
                return $this->redirect('/dashboard');
            }
            
            $tag = Tag::findOrFail($id);
            $data = $this->validateTagData($tag);
            
            $tag->update([
                'name' => $data['name'],
                'slug' => $data['slug'],
                'description' => $data['description'],
                'color' => $data['color'],
            ]);
            
            // Actualizar slug si es necesario
            $tag->updateSlugIfNeeded();
            
            flash_success('Tag actualizado exitosamente');
            return $this->redirect('/admin/blog/tags');
            
        } catch (\Exception $e) {
            flash_error('Error actualizando el tag: ' . $e->getMessage());
            return $this->redirect('/admin/blog/tags/' . $id . '/edit');
        }
    }
    
    /**
     * Elimina un tag
     */
    public function destroy(int $id)
    {
        try {
            if (!can('blog.manage_tags')) {
                flash_error('No tienes permisos para eliminar tags');
                return $this->redirect('/dashboard');
            }
            
            $tag = Tag::findOrFail($id);
            $tag->delete();
            
            flash_success('Tag eliminado exitosamente');
            return $this->redirect('/admin/blog/tags');
            
        } catch (\Exception $e) {
            flash_error('Error eliminando el tag: ' . $e->getMessage());
            return $this->redirect('/admin/blog/tags');
        }
    }
    
    /**
     * Fusiona dos tags
     */
    public function merge()
    {
        try {
            if (!can('blog.manage_tags')) {
                flash_error('No tienes permisos para gestionar tags');
                return $this->redirect('/dashboard');
            }
            
            $sourceTagId = (int) ($_POST['source_tag_id'] ?? 0);
            $targetTagId = (int) ($_POST['target_tag_id'] ?? 0);
            
            if ($sourceTagId <= 0 || $targetTagId <= 0) {
                flash_error('IDs de tags inválidos');
                return $this->redirect('/admin/blog/tags');
            }
            
            if ($sourceTagId === $targetTagId) {
                flash_error('No se puede fusionar un tag consigo mismo');
                return $this->redirect('/admin/blog/tags');
            }
            
            $sourceTag = Tag::findOrFail($sourceTagId);
            $targetTag = Tag::findOrFail($targetTagId);
            
            // Mover todos los posts del tag fuente al tag destino
            $sourceTag->posts()->sync([]);
            $targetTag->posts()->sync(array_merge(
                $sourceTag->posts->pluck('id')->toArray(),
                $targetTag->posts->pluck('id')->toArray()
            ));
            
            // Actualizar contador de uso del tag destino
            $targetTag->updateUsageCount();
            
            // Eliminar el tag fuente
            $sourceTag->delete();
            
            flash_success("Tag '{$sourceTag->name}' fusionado exitosamente con '{$targetTag->name}'");
            return $this->redirect('/admin/blog/tags');
            
        } catch (\Exception $e) {
            flash_error('Error fusionando los tags: ' . $e->getMessage());
            return $this->redirect('/admin/blog/tags');
        }
    }
    
    /**
     * Limpia tags no utilizados
     */
    public function cleanup()
    {
        try {
            if (!can('blog.manage_tags')) {
                flash_error('No tienes permisos para gestionar tags');
                return $this->redirect('/dashboard');
            }
            
            $unusedTags = Tag::where('usage_count', 0)->get();
            $count = $unusedTags->count();
            
            foreach ($unusedTags as $tag) {
                $tag->delete();
            }
            
            flash_success("{$count} tags no utilizados eliminados exitosamente");
            return $this->redirect('/admin/blog/tags');
            
        } catch (\Exception $e) {
            flash_error('Error limpiando los tags: ' . $e->getMessage());
            return $this->redirect('/admin/blog/tags');
        }
    }
    
    /**
     * API: Obtiene tags para AJAX
     */
    public function apiIndex()
    {
        try {
            $tags = Tag::getAll();
            return $this->json($tags);
            
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * API: Obtiene tags populares
     */
    public function apiPopular()
    {
        try {
            $limit = (int) ($_GET['limit'] ?? 10);
            $tags = Tag::getPopular($limit);
            
            return $this->json($tags);
            
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * API: Busca tags
     */
    public function apiSearch()
    {
        try {
            $term = $_GET['q'] ?? '';
            if (empty($term)) {
                return $this->json([]);
            }
            
            $tags = Tag::search($term);
            return $this->json($tags);
            
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * API: Obtiene sugerencias de tags
     */
    public function apiSuggestions()
    {
        try {
            $content = $_GET['content'] ?? '';
            $limit = (int) ($_GET['limit'] ?? 5);
            
            if (empty($content)) {
                return $this->json([]);
            }
            
            $suggestions = Tag::getSuggestedTags($content, $limit);
            return $this->json($suggestions);
            
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * API: Crea un tag dinámicamente
     */
    public function apiCreate()
    {
        try {
            if (!can('blog.manage_tags')) {
                return $this->json(['error' => 'No tienes permisos para crear tags'], 403);
            }
            
            $name = trim($_POST['name'] ?? '');
            if (empty($name)) {
                return $this->json(['error' => 'El nombre del tag es requerido'], 400);
            }
            
            $tag = Tag::findOrCreate($name);
            
            return $this->json([
                'success' => true,
                'tag' => $tag,
                'message' => 'Tag creado exitosamente'
            ]);
            
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * Valida los datos del tag
     */
    private function validateTagData(?Tag $tag = null): array
    {
        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'slug' => trim($_POST['slug'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'color' => trim($_POST['color'] ?? Tag::generateRandomColor()),
        ];
        
        // Validaciones
        if (empty($data['name'])) {
            throw new \Exception('El nombre del tag es requerido');
        }
        
        // Validar slug único
        if (!empty($data['slug'])) {
            $query = Tag::where('slug', $data['slug']);
            if ($tag) {
                $query->where('id', '!=', $tag->id);
            }
            if ($query->exists()) {
                throw new \Exception('El slug ya está en uso');
            }
        }
        
        // Validar color
        if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $data['color'])) {
            throw new \Exception('Color inválido. Debe ser un código hexadecimal válido');
        }
        
        return $data;
    }
}
