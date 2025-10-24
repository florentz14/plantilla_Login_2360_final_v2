<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Permiso;
use Exception;

/**
 * Permission Controller (English)
 * 
 * Handles all operations related to permissions:
 * - CRUD of permissions
 * - Category management
 * - Permission assignment
 */
class PermissionController extends Controller
{
    /**
     * List all permissions
     */
    public function index()
    {
        try {
            $search = $this->input('search', '');
            $module = $this->input('module', '');
            $perPage = (int) $this->input('per_page', 15);

            $query = Permiso::query();

            if (!empty($search)) {
                $query->where(function($q) use ($search) {
                    $q->where('nombre', 'LIKE', "%{$search}%")
                      ->orWhere('codigo', 'LIKE', "%{$search}%")
                      ->orWhere('descripcion', 'LIKE', "%{$search}%");
                });
            }

            if (!empty($module)) {
                $query->where('modulo', '=', $module);
            }

            $permissions = $query->orderBy('modulo')
                                ->orderBy('nombre')
                                ->paginate($perPage);

            $stats = [
                'total' => Permiso::count(),
                'system' => Permiso::where('es_sistema', '=', true)->count(),
                'custom' => Permiso::where('es_sistema', '=', false)->count(),
                'modules' => Permiso::distinct('modulo')->count(),
            ];

            $modules = Permiso::distinct('modulo')
                                ->pluck('modulo')
                                ->filter()
                                ->sort()
                                ->values();

            return $this->view('pages/permissions/index', compact('permissions', 'stats', 'modules', 'search', 'module'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Show a specific permission
     */
    public function show(int $id)
    {
        try {
            $permission = Permiso::find($id);
            
            if (!$permission) {
                $this->redirectWithError(url('/permissions'), 'Permission not found.');
            }

            // Get roles that have this permission
            $roles = $permission->roles()->with('users')->get();

            return $this->view('permissions.show', compact('permission', 'roles'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Show creation form
     */
    public function create()
    {
        try {
            $modules = Permiso::distinct('modulo')
                                ->pluck('modulo')
                                ->filter()
                                ->sort()
                                ->values();

            return $this->view('pages/permissions/create', compact('modules'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Store a new permission
     */
    public function store()
    {
        try {
            $data = $this->validate([
                'name' => 'required|min:2|max:100|unique:permisos,name',
                'code' => 'required|min:2|max:50|unique:permisos,code',
                'description' => 'nullable|max:255',
                'module' => 'required|max:50',
                'es_sistema' => 'boolean',
            ]);

            $permission = $this->createPermission($data);

            if (!$permission) {
                $this->redirectWithError(url('/pages/permissions/create'), 'Error creating permission.');
            }

            $this->createAuditLog('permission_created', [
                'table' => 'permissions',
                'record_id' => $permission->id,
                'new_data' => $permission->toArray()
            ]);

            $this->redirectWithSuccess(url('/pages/permissions/' . $permission->id), 'Permission created successfully.');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Show edit form
     */
    public function edit(int $id)
    {
        try {
            $permission = Permiso::find($id);
            
            if (!$permission) {
                $this->redirectWithError(url('/pages/permissions'), 'Permission not found.');
            }

            $modules = Permiso::distinct('modulo')
                                ->pluck('modulo')
                                ->filter()
                                ->sort()
                                ->values();

            return $this->view('pages/permissions/edit', compact('permission', 'modules'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Update a permission
     */
    public function update(int $id)
    {
        try {
            $permission = Permiso::find($id);
            
            if (!$permission) {
                $this->redirectWithError(url('/pages/permissions'), 'Permission not found.');
            }

            $data = $this->validate([
                'name' => 'required|min:2|max:100|unique:permisos,name,' . $id,
                'code' => 'required|min:2|max:50|unique:permisos,code,' . $id,
                'description' => 'nullable|max:255',
                'module' => 'required|max:50',
                'es_sistema' => 'boolean',
            ]);

            $oldData = $permission->toArray();
            $permission->update($data);

            $this->createAuditLog('permission_updated', [
                'table' => 'permissions',
                'record_id' => $permission->id,
                'old_data' => $oldData,
                'new_data' => $permission->toArray()
            ]);

            $this->redirectWithSuccess(url('/pages/permissions/' . $id), 'Permission updated successfully.');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Delete a permission
     */
    public function destroy(int $id)
    {
        try {
            $permission = Permiso::find($id);
            
            if (!$permission) {
                $this->jsonError('Permission not found.', 404);
            }

            // Check if there are roles with this permission
            $roleCount = $permission->roles()->count();
            if ($roleCount > 0) {
                $this->jsonError("Cannot delete permission because it is assigned to {$roleCount} role(s).", 400);
            }

            $oldData = $permission->toArray();
            $permission->delete();

            $this->createAuditLog('permission_deleted', [
                'table' => 'permissions',
                'record_id' => $permission->id,
                'old_data' => $oldData
            ]);

            $this->jsonSuccess(['message' => 'Permission deleted successfully.']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'permission_delete');
        }
    }

    /**
     * Get permissions grouped by module (AJAX)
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
     * Get permissions by module (AJAX)
     */
    public function byModule(string $module)
    {
        try {
            $permissions = Permiso::where('module', $module)
                                 ->orderBy('nombre')
                                 ->get();

            $results = $permissions->map(function($permission) {
                return [
                    'id' => $permission->id,
                    'name' => $permission->nombre,
                    'code' => $permission->codigo,
                    'description' => $permission->descripcion,
                ];
            });

            $this->jsonSuccess($results);
        } catch (Exception $e) {
            $this->handleApiException($e, 'permissions_by_module');
        }
    }

    /**
     * Search permissions (AJAX)
     */
    public function search()
    {
        try {
            $term = $this->input('q', '');
            $module = $this->input('module', '');

            $query = Permiso::query();

            if (!empty($term)) {
                $query->where(function($q) use ($term) {
                    $q->where('name', 'LIKE', "%{$term}%")
                      ->orWhere('code', 'LIKE', "%{$term}%")
                      ->orWhere('description', 'LIKE', "%{$term}%");
                });
            }

            if (!empty($module)) {
                $query->where('modulo', '=', $module);
            }

            $permissions = $query->orderBy('modulo')
                                ->orderBy('nombre')
                                ->limit(20)
                                ->get();

            $results = $permissions->map(function($permission) {
                return [
                    'id' => $permission->id,
                    'text' => $permission->nombre . ' (' . $permission->codigo . ')',
                    'code' => $permission->codigo,
                    'module' => $permission->modulo,
                ];
            });

            $this->jsonSuccess($results);
        } catch (Exception $e) {
            $this->handleApiException($e, 'permission_search');
        }
    }

    /**
     * Get all modules (AJAX)
     */
    public function modules()
    {
        try {
            $modules = Permiso::distinct('modulo')
                                ->pluck('modulo')
                                ->filter()
                                ->sort()
                                ->values();

            $this->jsonSuccess($modules);
        } catch (Exception $e) {
            $this->handleApiException($e, 'permission_modules');
        }
    }

    /**
     * Get permission statistics
     */
    public function stats()
    {
        try {
            $stats = [
                'total' => Permiso::count(),
                'system' => Permiso::where('es_sistema', '=', true)->count(),
                'custom' => Permiso::where('es_sistema', '=', false)->count(),
                'modules' => Permiso::distinct('modulo')->count(),
            ];

            $permissionsByModule = Permiso::selectRaw('modulo, COUNT(*) as count')
                                           ->groupBy('modulo')
                                           ->orderBy('modulo')
                                           ->get();

            $this->jsonSuccess(compact('stats', 'permissionsByModule'));
        } catch (Exception $e) {
            $this->handleApiException($e, 'permission_stats');
        }
    }

    /**
     * Duplicate a permission
     */
    public function duplicate(int $id)
    {
        try {
            $originalPermission = Permiso::find($id);
            
            if (!$originalPermission) {
                $this->jsonError('Permission not found.', 404);
            }

            $data = $originalPermission->toArray();
            unset($data['id'], $data['created_at'], $data['updated_at']);
            
            $data['name'] = $data['name'] . ' (Copy)';
            $data['code'] = $data['code'] . '_copy';

            $newPermission = $this->createPermission($data);

            if (!$newPermission) {
                $this->jsonError('Error duplicating permission.', 500);
            }

            $this->createAuditLog('permission_duplicated', [
                'table' => 'permissions',
                'record_id' => $newPermission->id,
                'new_data' => $newPermission->toArray()
            ]);

            $this->jsonSuccess([
                'message' => 'Permission duplicated successfully.',
                'permission' => $newPermission
            ]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'permission_duplicate');
        }
    }

    /**
     * Toggle system permission flag
     */
    public function toggle(int $id)
    {
        try {
            $permission = Permiso::find($id);
            
            if (!$permission) {
                $this->jsonError('Permission not found.', 404);
            }

            $permission->es_sistema = !$permission->es_sistema;
            $permission->save();

            $action = $permission->es_sistema ? 'marked_system' : 'marked_custom';
            $message = $permission->es_sistema ? 'Permission marked as system permission.' : 'Permission marked as custom permission.';

            $this->createAuditLog('permission_' . $action, [
                'table' => 'permissions',
                'record_id' => $permission->id
            ]);

            $this->jsonSuccess(['message' => $message]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'permission_toggle');
        }
    }

    /**
     * API Index - Get permissions for API
     */
    public function apiIndex()
    {
        try {
            $search = $this->input('search', '');
            $module = $this->input('module', '');
            $perPage = (int) $this->input('per_page', 15);

            $query = Permiso::query();

            if (!empty($search)) {
                $query->where(function($q) use ($search) {
                    $q->where('nombre', 'LIKE', "%{$search}%")
                      ->orWhere('codigo', 'LIKE', "%{$search}%")
                      ->orWhere('descripcion', 'LIKE', "%{$search}%");
                });
            }

            if (!empty($module)) {
                $query->where('modulo', '=', $module);
            }

            $permissions = $query->orderBy('modulo')
                                ->orderBy('nombre')
                                ->paginate($perPage);

            $this->jsonSuccess($permissions);
        } catch (Exception $e) {
            $this->handleApiException($e, 'api_permissions_index');
        }
    }

    /**
     * API Show - Get specific permission for API
     */
    public function apiShow(int $id)
    {
        try {
            $permission = Permiso::find($id);
            
            if (!$permission) {
                $this->jsonError('Permission not found.', 404);
            }

            $this->jsonSuccess($permission);
        } catch (Exception $e) {
            $this->handleApiException($e, 'api_permission_show');
        }
    }

    /**
     * API Store - Create permission via API
     */
    public function apiStore()
    {
        try {
            $data = $this->validate([
                'name' => 'required|min:2|max:100|unique:permisos,name',
                'code' => 'required|min:2|max:50|unique:permisos,code',
                'description' => 'nullable|max:255',
                'module' => 'required|max:50',
                'es_sistema' => 'boolean',
            ]);

            $permission = $this->createPermission($data);

            if (!$permission) {
                $this->jsonError('Error creating permission.', 500);
            }

            $this->jsonSuccess($permission);
        } catch (Exception $e) {
            $this->handleApiException($e, 'api_permission_store');
        }
    }

    /**
     * API Update - Update permission via API
     */
    public function apiUpdate(int $id)
    {
        try {
            $permission = Permiso::find($id);
            
            if (!$permission) {
                $this->jsonError('Permission not found.', 404);
            }

            $data = $this->validate([
                'name' => 'required|min:2|max:100|unique:permisos,name,' . $id,
                'code' => 'required|min:2|max:50|unique:permisos,code,' . $id,
                'description' => 'nullable|max:255',
                'module' => 'required|max:50',
                'es_sistema' => 'boolean',
            ]);

            $permission->update($data);
            $this->jsonSuccess($permission);
        } catch (Exception $e) {
            $this->handleApiException($e, 'api_permission_update');
        }
    }

    /**
     * API Destroy - Delete permission via API
     */
    public function apiDestroy(int $id)
    {
        try {
            $permission = Permiso::find($id);
            
            if (!$permission) {
                $this->jsonError('Permission not found.', 404);
            }

            // Check if there are roles with this permission
            $roleCount = $permission->roles()->count();
            if ($roleCount > 0) {
                $this->jsonError("Cannot delete permission because it is assigned to {$roleCount} role(s).", 400);
            }

            $permission->delete();
            $this->jsonSuccess(['message' => 'Permission deleted successfully.']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'api_permission_destroy');
        }
    }

    /**
     * API Stats - Get permission statistics via API
     */
    public function apiStats()
    {
        try {
            $stats = [
                'total' => Permiso::count(),
                'system' => Permiso::where('es_sistema', '=', true)->count(),
                'custom' => Permiso::where('es_sistema', '=', false)->count(),
                'modules' => Permiso::distinct('modulo')->count(),
            ];

            $permissionsByModule = Permiso::selectRaw('modulo, COUNT(*) as count')
                                           ->groupBy('modulo')
                                           ->orderBy('modulo')
                                           ->get();

            $this->jsonSuccess(compact('stats', 'permissionsByModule'));
        } catch (Exception $e) {
            $this->handleApiException($e, 'api_permission_stats');
        }
    }

    /**
     * Create a new permission
     */
    protected function createPermission(array $data): ?\App\Models\Permiso
    {
        try {
            $permission = new Permiso();
            $permission->nombre = $data['name'];
            $permission->codigo = $data['code'];
            $permission->descripcion = $data['description'] ?? '';
            $permission->modulo = $data['module'];
            $permission->es_sistema = $data['es_sistema'] ?? false;
            $permission->activo = true;
            $permission->save();

            return $permission;
        } catch (Exception $e) {
            error_log('Error creating permission: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get permissions grouped by module
     */
    protected function getPermissionsGrouped(): array
    {
        $permissions = Permiso::orderBy('module')
                                ->orderBy('nombre')
                                ->get();

        return $permissions->groupBy('modulo')->toArray();
    }

    /**
     * Vista para asignar permisos a roles
     */
    public function assign()
    {
        try {
            $permissions = Permiso::orderBy('modulo')
                                  ->orderBy('nombre')
                                  ->get();
            
            $roles = \App\Models\Role::where('activo', '=', 1)
                                     ->orderBy('nivel_jerarquico', 'asc')
                                     ->get();
            
            // Agrupar permisos por módulo
            $permissionsByModule = $permissions->groupBy('modulo');
            
            return $this->view('pages/permissions/assign', [
                'title' => 'Asignar Permisos',
                'permissions' => $permissions,
                'permissionsByModule' => $permissionsByModule,
                'roles' => $roles
            ]);
        } catch (Exception $e) {
            return $this->handleException($e, 'permission_assignment_view');
        }
    }

    /**
     * Asigna un permiso a un rol
     */
    public function assignPermission()
    {
        try {
            $roleId = $this->input('role_id');
            $permissionId = $this->input('permission_id');
            
            if (!$roleId || !$permissionId) {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => 'Rol y permiso son requeridos'
                ], 400);
            }
            
            $role = \App\Models\Role::find($roleId);
            $permission = Permiso::find($permissionId);
            
            if (!$role) {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => 'Rol no encontrado'
                ], 404);
            }
            
            if (!$permission) {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => 'Permiso no encontrado'
                ], 404);
            }
            
            // Verificar si el rol ya tiene el permiso
            if ($role->hasPermission($permission->codigo)) {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => 'El rol ya tiene asignado este permiso'
                ], 400);
            }
            
            // Asignar el permiso
            $role->assignPermission($permission);
            
            $this->createAuditLog('permission_assigned_to_role', [
                'role_id' => $roleId,
                'permission_id' => $permissionId,
                'permission_name' => $permission->nombre,
                'role_name' => $role->nombre
            ]);
            
            return $this->jsonResponse([
                'success' => true,
                'message' => "Permiso '{$permission->nombre}' asignado exitosamente al rol '{$role->nombre}'"
            ]);
            
        } catch (Exception $e) {
            return $this->handleApiException($e, 'permission_assignment');
        }
    }

    /**
     * Remueve un permiso de un rol
     */
    public function removePermission()
    {
        try {
            $roleId = $this->input('role_id');
            $permissionId = $this->input('permission_id');
            
            if (!$roleId || !$permissionId) {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => 'Rol y permiso son requeridos'
                ], 400);
            }
            
            $role = \App\Models\Role::find($roleId);
            $permission = Permiso::find($permissionId);
            
            if (!$role) {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => 'Rol no encontrado'
                ], 404);
            }
            
            if (!$permission) {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => 'Permiso no encontrado'
                ], 404);
            }
            
            // Verificar si el rol tiene el permiso
            if (!$role->hasPermission($permission->codigo)) {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => 'El rol no tiene asignado este permiso'
                ], 400);
            }
            
            // Remover el permiso
            $role->removePermission($permission);
            
            $this->createAuditLog('permission_removed_from_role', [
                'role_id' => $roleId,
                'permission_id' => $permissionId,
                'permission_name' => $permission->nombre,
                'role_name' => $role->nombre
            ]);
            
            return $this->jsonResponse([
                'success' => true,
                'message' => "Permiso '{$permission->nombre}' removido exitosamente del rol '{$role->nombre}'"
            ]);
            
        } catch (Exception $e) {
            return $this->handleApiException($e, 'permission_removal');
        }
    }

    /**
     * Vista para gestionar grupos de permisos
     */
    public function groups()
    {
        try {
            // Obtener todos los permisos agrupados por módulo
            $permissions = Permiso::orderBy('modulo')
                                  ->orderBy('nombre')
                                  ->get();
            
            $permissionsByModule = $permissions->groupBy('modulo');
            
            // Obtener estadísticas
            $stats = [
                'total_permissions' => $permissions->count(),
                'total_modules' => $permissionsByModule->count(),
                'system_permissions' => $permissions->filter(function($p) { return $p->es_sistema == 1; })->count(),
                'custom_permissions' => $permissions->filter(function($p) { return $p->es_sistema == 0; })->count(),
            ];
            
            // Obtener permisos por módulo con conteo
            $modules = [];
            foreach ($permissionsByModule as $module => $modulePermissions) {
                $modules[] = [
                    'name' => $module ?: 'General',
                    'count' => count($modulePermissions),
                    'permissions' => $modulePermissions->toArray()
                ];
            }
            
            return $this->view('pages/permissions/groups', [
                'title' => 'Grupos de Permisos',
                'permissionsByModule' => $permissionsByModule,
                'modules' => $modules,
                'stats' => $stats
            ]);
        } catch (Exception $e) {
            return $this->handleException($e, 'permission_groups_view');
        }
    }
}
