<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Permiso;
use Exception;

/**
 * Permission Controller
 * 
 * Maneja todas las operaciones relacionadas con permisos:
 * - CRUD de permisos
 * - Gestión de categorías
 * - Asignación de permisos
 */
class PermisoController extends Controller
{
    /**
     * Lista todos los permisos
     */
    public function index()
    {
        try {
            $search = $this->input('search', '');
            $category = $this->input('category', '');
            $perPage = (int) $this->input('per_page', 15);

            $query = Permiso::query();

            if (!empty($search)) {
                $query->where(function($q) use ($search) {
                    $q->where('nombre', 'LIKE', "%{$search}%")
                      ->orWhere('codigo', 'LIKE', "%{$search}%")
                      ->orWhere('descripcion', 'LIKE', "%{$search}%");
                });
            }

            if (!empty($category)) {
                $query->where('categoria', $category);
            }

            $permissions = $query->orderBy('categoria')
                                ->orderBy('nombre')
                                ->paginate($perPage);

            $stats = [
                'total' => Permiso::count(),
                'active' => Permiso::where('activo', true)->count(),
                'categories' => Permiso::distinct('categoria')->count('categoria'),
            ];

            $categories = Permiso::distinct('categoria')
                                ->pluck('categoria')
                                ->filter()
                                ->sort()
                                ->values();

            return $this->view('permissions.index', compact('permissions', 'stats', 'categories', 'search', 'category'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra un permiso específico
     */
    public function show(int $id)
    {
        try {
            $permission = Permiso::find($id);
            
            if (!$permission) {
                $this->redirectWithError(url('/permissions'), 'Permiso no encontrado.');
            }

            // Obtener roles que tienen este permiso
            $roles = $permission->roles()->with('usuarios')->get();

            return $this->view('permissions.show', compact('permission', 'roles'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra el formulario de creación
     */
    public function create()
    {
        try {
            $categories = Permiso::distinct('categoria')
                                ->pluck('categoria')
                                ->filter()
                                ->sort()
                                ->values();

            return $this->view('permissions.create', compact('categories'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Almacena un nuevo permiso
     */
    public function store()
    {
        try {
            $data = $this->validate([
                'nombre' => 'required|min:2|max:100|unique:permisos,nombre',
                'codigo' => 'required|min:2|max:50|unique:permisos,codigo',
                'descripcion' => 'nullable|max:255',
                'categoria' => 'required|max:50',
                'activo' => 'boolean',
            ]);

            $permission = $this->createPermission($data);

            if (!$permission) {
                $this->redirectWithError(url('/permissions/create'), 'Error al crear el permiso.');
            }

            $this->createAuditLog('permission_created', [
                'tabla' => 'permisos',
                'registro_id' => $permission->id,
                'datos_nuevos' => $permission->toArray()
            ]);

            $this->redirectWithSuccess(url('/permissions/' . $permission->id), 'Permiso creado exitosamente.');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra el formulario de edición
     */
    public function edit(int $id)
    {
        try {
            $permission = Permiso::find($id);
            
            if (!$permission) {
                $this->redirectWithError(url('/permissions'), 'Permiso no encontrado.');
            }

            $categories = Permiso::distinct('categoria')
                                ->pluck('categoria')
                                ->filter()
                                ->sort()
                                ->values();

            return $this->view('permissions.edit', compact('permission', 'categories'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Actualiza un permiso
     */
    public function update(int $id)
    {
        try {
            $permission = Permiso::find($id);
            
            if (!$permission) {
                $this->redirectWithError(url('/permissions'), 'Permiso no encontrado.');
            }

            $data = $this->validate([
                'nombre' => 'required|min:2|max:100|unique:permisos,nombre,' . $id,
                'codigo' => 'required|min:2|max:50|unique:permisos,codigo,' . $id,
                'descripcion' => 'nullable|max:255',
                'categoria' => 'required|max:50',
                'activo' => 'boolean',
            ]);

            $oldData = $permission->toArray();
            $permission->update($data);

            $this->createAuditLog('permission_updated', [
                'tabla' => 'permisos',
                'registro_id' => $permission->id,
                'datos_anteriores' => $oldData,
                'datos_nuevos' => $permission->toArray()
            ]);

            $this->redirectWithSuccess(url('/permissions/' . $id), 'Permiso actualizado exitosamente.');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Elimina un permiso
     */
    public function destroy(int $id)
    {
        try {
            $permission = Permiso::find($id);
            
            if (!$permission) {
                $this->jsonError('Permiso no encontrado.', 404);
            }

            // Verificar si hay roles con este permiso
            $roleCount = $permission->roles()->count();
            if ($roleCount > 0) {
                $this->jsonError("No se puede eliminar el permiso porque está asignado a {$roleCount} rol(es).", 400);
            }

            $oldData = $permission->toArray();
            $permission->delete();

            $this->createAuditLog('permission_deleted', [
                'tabla' => 'permisos',
                'registro_id' => $permission->id,
                'datos_anteriores' => $oldData
            ]);

            $this->jsonSuccess(['message' => 'Permiso eliminado exitosamente.']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'permission_delete');
        }
    }

    /**
     * Obtiene permisos agrupados por categoría (AJAX)
     */
    public function grouped()
    {
        try {
            $permissions = $this->getPermissionsGrouped();
            $this->jsonSuccess($permissions);
        } catch (Exception $e) {
            $this->handleApiException($e, 'permissions_grouped');
        }
    }

    /**
     * Obtiene permisos por categoría (AJAX)
     */
    public function byCategory(string $category)
    {
        try {
            $permissions = Permiso::where('categoria', $category)
                                 ->where('activo', true)
                                 ->orderBy('nombre')
                                 ->get();

            $results = $permissions->map(function($permission) {
                return [
                    'id' => $permission->id,
                    'nombre' => $permission->nombre,
                    'codigo' => $permission->codigo,
                    'descripcion' => $permission->descripcion,
                ];
            });

            $this->jsonSuccess($results);
        } catch (Exception $e) {
            $this->handleApiException($e, 'permissions_by_category');
        }
    }

    /**
     * Busca permisos (AJAX)
     */
    public function search()
    {
        try {
            $term = $this->input('q', '');
            $category = $this->input('category', '');

            $query = Permiso::where('activo', true);

            if (!empty($term)) {
                $query->where(function($q) use ($term) {
                    $q->where('nombre', 'LIKE', "%{$term}%")
                      ->orWhere('codigo', 'LIKE', "%{$term}%")
                      ->orWhere('descripcion', 'LIKE', "%{$term}%");
                });
            }

            if (!empty($category)) {
                $query->where('categoria', $category);
            }

            $permissions = $query->orderBy('categoria')
                                ->orderBy('nombre')
                                ->limit(20)
                                ->get();

            $results = $permissions->map(function($permission) {
                return [
                    'id' => $permission->id,
                    'text' => $permission->nombre . ' (' . $permission->codigo . ')',
                    'codigo' => $permission->codigo,
                    'categoria' => $permission->categoria,
                ];
            });

            $this->jsonSuccess($results);
        } catch (Exception $e) {
            $this->handleApiException($e, 'permission_search');
        }
    }

    /**
     * Obtiene todas las categorías (AJAX)
     */
    public function categories()
    {
        try {
            $categories = Permiso::distinct('categoria')
                                ->pluck('categoria')
                                ->filter()
                                ->sort()
                                ->values();

            $this->jsonSuccess($categories);
        } catch (Exception $e) {
            $this->handleApiException($e, 'permission_categories');
        }
    }

    /**
     * Obtiene estadísticas de permisos
     */
    public function stats()
    {
        try {
            $stats = [
                'total' => Permiso::count(),
                'active' => Permiso::where('activo', true)->count(),
                'categories' => Permiso::distinct('categoria')->count('categoria'),
            ];

            $permissionsByCategory = Permiso::selectRaw('categoria, COUNT(*) as count')
                                           ->groupBy('categoria')
                                           ->orderBy('categoria')
                                           ->get();

            $this->jsonSuccess(compact('stats', 'permissionsByCategory'));
        } catch (Exception $e) {
            $this->handleApiException($e, 'permission_stats');
        }
    }

    /**
     * Duplica un permiso
     */
    public function duplicate(int $id)
    {
        try {
            $originalPermission = Permiso::find($id);
            
            if (!$originalPermission) {
                $this->jsonError('Permiso no encontrado.', 404);
            }

            $data = $originalPermission->toArray();
            unset($data['id'], $data['fecha_creacion'], $data['fecha_actualizacion']);
            
            $data['nombre'] = $data['nombre'] . ' (Copia)';
            $data['codigo'] = $data['codigo'] . '_copia';

            $newPermission = $this->createPermission($data);

            if (!$newPermission) {
                $this->jsonError('Error al duplicar el permiso.', 500);
            }

            $this->createAuditLog('permission_duplicated', [
                'tabla' => 'permisos',
                'registro_id' => $newPermission->id,
                'datos_nuevos' => $newPermission->toArray()
            ]);

            $this->jsonSuccess([
                'message' => 'Permiso duplicado exitosamente.',
                'permission' => $newPermission
            ]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'permission_duplicate');
        }
    }

    /**
     * Activa/desactiva un permiso
     */
    public function toggle(int $id)
    {
        try {
            $permission = Permiso::find($id);
            
            if (!$permission) {
                $this->jsonError('Permiso no encontrado.', 404);
            }

            $permission->activo = !$permission->activo;
            $permission->save();

            $action = $permission->activo ? 'activated' : 'deactivated';
            $message = $permission->activo ? 'Permiso activado exitosamente.' : 'Permiso desactivado exitosamente.';

            $this->createAuditLog('permission_' . $action, [
                'tabla' => 'permisos',
                'registro_id' => $permission->id
            ]);

            $this->jsonSuccess(['message' => $message]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'permission_toggle');
        }
    }
}
