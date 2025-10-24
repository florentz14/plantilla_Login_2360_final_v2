<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permiso;
use Exception;

/**
 * Role Controller
 * 
 * Maneja todas las operaciones relacionadas con roles:
 * - CRUD de roles
 * - Gestión de permisos de roles
 * - Asignación de roles a usuarios
 */
class RoleController extends Controller
{
    /**
     * Lista todos los roles
     */
    public function index()
    {
        try {
            $search = $this->input('search', '');
            $status = $this->input('status', '');
            $type = $this->input('type', '');
            $sort = $this->input('sort', 'nivel_jerarquico');
            $perPage = (int) $this->input('per_page', 5);

            $query = Role::query();

            // Filtro de búsqueda
            if (!empty($search)) {
                $query->where(function($q) use ($search) {
                    $q->where('nombre', 'LIKE', "%{$search}%")
                      ->orWhere('codigo', 'LIKE', "%{$search}%")
                      ->orWhere('descripcion', 'LIKE', "%{$search}%");
                });
            }

            // Filtro de estado
            if ($status !== '') {
                $query->where('activo', '=', (bool) $status);
            }

            // Filtro de tipo
            if ($type !== '') {
                $query->where('es_sistema', '=', (bool) $type);
            }

            // Ordenamiento
            $orderBy = 'nivel_jerarquico';
            $orderDirection = 'asc';
            
            switch ($sort) {
                case 'nombre':
                    $orderBy = 'nombre';
                    break;
                case 'nivel_jerarquico':
                    $orderBy = 'nivel_jerarquico';
                    break;
                case 'created_at':
                    $orderBy = 'fecha_creacion';
                    $orderDirection = 'desc';
                    break;
                case 'id':
                    $orderBy = 'id';
                    break;
                default:
                    $orderBy = 'nivel_jerarquico';
                    break;
            }

            $currentPage = (int) ($_GET['page'] ?? 1);
            $roles = $query->with(['permisos', 'usuarios'])
                          ->orderBy($orderBy, $orderDirection)
                          ->paginate($perPage, $currentPage);

            $stats = [
                'total' => Role::count(),
                'active' => Role::where('activo', '=', true)->count(),
                'system' => Role::where('es_sistema', '=', true)->count(),
            ];

            return $this->view('pages/roles/index', compact('roles', 'stats', 'search', 'status', 'type', 'sort'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra un rol específico
     */
    public function show(int $id)
    {
        try {
            $role = Role::with(['permisos', 'usuarios'])->find($id);
            
            if (!$role) {
                $this->redirectWithError(url('/roles'), 'Rol no encontrado.');
            }

            $permissions = $this->getPermissionsGrouped();
            $rolePermissions = $role->permisos()->pluck('id')->toArray();

            return $this->view('roles.show', compact('role', 'permissions', 'rolePermissions'));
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
            $permissions = $this->getPermissionsGrouped();

            return $this->view('pages/roles/create', compact('permissions'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Almacena un nuevo rol
     */
    public function store()
    {
        try {
            $data = $this->validate([
                'nombre' => 'required|min:2|max:50|unique:roles,nombre',
                'codigo' => 'required|min:2|max:20|unique:roles,codigo',
                'descripcion' => 'nullable|max:255',
                'color' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
                'icono' => 'nullable|max:50',
                'nivel_jerarquico' => 'required|integer|min:1|max:100',
                'es_sistema' => 'boolean',
                'activo' => 'boolean',
                'permisos' => 'nullable|array',
                'permisos.*' => 'exists:permisos,id',
            ]);

            $role = $this->createRoleWithPermissions($data, $data['permisos'] ?? []);

            if (!$role) {
                $this->redirectWithError(url('/roles/create'), 'Error al crear el rol.');
            }

            $this->createAuditLog('role_created', [
                'tabla' => 'roles',
                'registro_id' => $role->id,
                'datos_nuevos' => $role->toArray()
            ]);

            $this->redirectWithSuccess(url('/roles/' . $role->id), 'Rol creado exitosamente.');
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
            $role = Role::with('permisos')->find($id);
            
            if (!$role) {
                $this->redirectWithError(url('/roles'), 'Rol no encontrado.');
            }

            $permissions = $this->getPermissionsGrouped();
            $rolePermissions = $role->permisos()->pluck('id')->toArray();

            return $this->view('roles.edit', compact('role', 'permissions', 'rolePermissions'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Actualiza un rol
     */
    public function update(int $id)
    {
        try {
            $role = Role::find($id);
            
            if (!$role) {
                $this->redirectWithError(url('/roles'), 'Rol no encontrado.');
            }

            $data = $this->validate([
                'nombre' => 'required|min:2|max:50|unique:roles,nombre,' . $id,
                'codigo' => 'required|min:2|max:20|unique:roles,codigo,' . $id,
                'descripcion' => 'nullable|max:255',
                'color' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
                'icono' => 'nullable|max:50',
                'nivel_jerarquico' => 'required|integer|min:1|max:100',
                'es_sistema' => 'boolean',
                'activo' => 'boolean',
                'permisos' => 'nullable|array',
                'permisos.*' => 'exists:permisos,id',
            ]);

            $oldData = $role->toArray();

            $role->update($data);

            // Actualizar permisos
            if (isset($data['permisos'])) {
                $this->updateRolePermissions($id, $data['permisos']);
            }

            $this->createAuditLog('role_updated', [
                'tabla' => 'roles',
                'registro_id' => $role->id,
                'datos_anteriores' => $oldData,
                'datos_nuevos' => $role->toArray()
            ]);

            $this->redirectWithSuccess(url('/roles/' . $id), 'Rol actualizado exitosamente.');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Elimina un rol
     */
    public function destroy(int $id)
    {
        try {
            $role = Role::find($id);
            
            if (!$role) {
                $this->jsonError('Rol no encontrado.', 404);
            }

            // No permitir eliminar roles del sistema
            if ($role->es_sistema) {
                $this->jsonError('No se pueden eliminar roles del sistema.', 400);
            }

            // Verificar si hay usuarios con este rol
            $userCount = $role->usuarios()->count();
            if ($userCount > 0) {
                $this->jsonError("No se puede eliminar el rol porque tiene {$userCount} usuario(s) asignado(s).", 400);
            }

            $oldData = $role->toArray();
            $role->delete();

            $this->createAuditLog('role_deleted', [
                'tabla' => 'roles',
                'registro_id' => $role->id,
                'datos_anteriores' => $oldData
            ]);

            $this->jsonSuccess(['message' => 'Rol eliminado exitosamente.']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'role_delete');
        }
    }

    /**
     * Actualiza los permisos de un rol
     */
    public function updatePermissions(int $id)
    {
        try {
            $role = Role::find($id);
            
            if (!$role) {
                $this->jsonError('Rol no encontrado.', 404);
            }

            $permissions = $this->input('permisos', []);

            $success = $this->updateRolePermissions($id, $permissions);

            if ($success) {
                $this->createAuditLog('role_permissions_updated', [
                    'tabla' => 'rol_permisos',
                    'registro_id' => $role->id,
                    'datos_nuevos' => ['permisos' => $permissions]
                ]);

                $this->jsonSuccess(['message' => 'Permisos actualizados exitosamente.']);
            } else {
                $this->jsonError('Error al actualizar los permisos.', 500);
            }
        } catch (Exception $e) {
            $this->handleApiException($e, 'role_permissions_update');
        }
    }

    /**
     * Asigna un permiso a un rol
     */
    public function assignPermission(int $id)
    {
        try {
            $role = Role::find($id);
            $permissionId = $this->input('permission_id');

            if (!$role || !$permissionId) {
                $this->jsonError('Rol o permiso no encontrado.', 404);
            }

            $permission = Permiso::find($permissionId);
            if (!$permission) {
                $this->jsonError('Permiso no encontrado.', 404);
            }

            $role->assignPermission($permission);

            $this->createAuditLog('permission_assigned_to_role', [
                'tabla' => 'rol_permisos',
                'registro_id' => $role->id,
                'datos_nuevos' => ['permission_id' => $permissionId]
            ]);

            $this->jsonSuccess(['message' => 'Permiso asignado exitosamente.']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'permission_assignment');
        }
    }

    /**
     * Revoca un permiso de un rol
     */
    public function revokePermission(int $id)
    {
        try {
            $role = Role::find($id);
            $permissionId = $this->input('permission_id');

            if (!$role || !$permissionId) {
                $this->jsonError('Rol o permiso no encontrado.', 404);
            }

            $permission = Permiso::find($permissionId);
            if (!$permission) {
                $this->jsonError('Permiso no encontrado.', 404);
            }

            $role->revokePermission($permission);

            $this->createAuditLog('permission_revoked_from_role', [
                'tabla' => 'rol_permisos',
                'registro_id' => $role->id,
                'datos_anteriores' => ['permission_id' => $permissionId]
            ]);

            $this->jsonSuccess(['message' => 'Permiso revocado exitosamente.']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'permission_revocation');
        }
    }

    /**
     * Obtiene los usuarios de un rol
     */
    public function users(int $id)
    {
        try {
            $role = Role::find($id);
            
            if (!$role) {
                $this->jsonError('Rol no encontrado.', 404);
            }

            $users = $role->usuarios()->with(['configuracion'])->get();

            $results = $users->map(function($user) {
                return [
                    'id' => $user->id,
                    'nombre' => $user->nombre_completo,
                    'email' => $user->email,
                    'avatar' => $user->avatar_url,
                    'activo' => $user->activo,
                    'fecha_registro' => $user->fecha_registro,
                ];
            });

            $this->jsonSuccess($results);
        } catch (Exception $e) {
            $this->handleApiException($e, 'role_users');
        }
    }

    /**
     * Duplica un rol
     */
    public function duplicate(int $id)
    {
        try {
            $originalRole = Role::with('permisos')->find($id);
            
            if (!$originalRole) {
                $this->jsonError('Rol no encontrado.', 404);
            }

            $data = $originalRole->toArray();
            unset($data['id'], $data['fecha_creacion'], $data['fecha_actualizacion']);
            
            $data['nombre'] = $data['nombre'] . ' (Copia)';
            $data['codigo'] = $data['codigo'] . '_copia';
            $data['es_sistema'] = false;

            $permissions = $originalRole->permisos()->pluck('id')->toArray();
            $newRole = $this->createRoleWithPermissions($data, $permissions);

            if (!$newRole) {
                $this->jsonError('Error al duplicar el rol.', 500);
            }

            $this->createAuditLog('role_duplicated', [
                'tabla' => 'roles',
                'registro_id' => $newRole->id,
                'datos_nuevos' => $newRole->toArray()
            ]);

            $this->jsonSuccess([
                'message' => 'Rol duplicado exitosamente.',
                'role' => $newRole
            ]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'role_duplicate');
        }
    }

    /**
     * Obtiene estadísticas de roles
     */
    public function stats()
    {
        try {
            $stats = [
                'total' => Role::count(),
                'active' => Role::where('activo', true)->count(),
                'system' => Role::where('es_sistema', true)->count(),
                'with_permissions' => Role::whereHas('permisos')->count(),
                'with_users' => Role::whereHas('usuarios')->count(),
            ];

            $rolesByLevel = Role::selectRaw('nivel_jerarquico, COUNT(*) as count')
                               ->groupBy('nivel_jerarquico')
                               ->orderBy('nivel_jerarquico')
                               ->get();

            $this->jsonSuccess(compact('stats', 'rolesByLevel'));
        } catch (Exception $e) {
            $this->handleApiException($e, 'role_stats');
        }
    }

    /**
     * Get all permissions for JavaScript with simplified structure
     */
    public function getAllPermissions(): array
    {
        try {
            $permissions = Permiso::where('activo', '=', true)
                                 ->orderBy('categoria')
                                 ->orderBy('nombre')
                                 ->get();

            return $permissions->map(function($permission) {
                return [
                    'id' => (int) $permission->id,
                    'name' => $permission->nombre,
                    'code' => $permission->codigo,
                    'description' => $permission->descripcion ?? 'Sin descripción',
                    'module' => $permission->modulo ?? $permission->categoria ?? 'general',
                    'category' => $permission->categoria,
                    'selected' => false
                ];
            })->toArray();
        } catch (Exception $e) {
            error_log("Error getting permissions: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Vista para asignar roles a usuarios
     */
    public function assign()
    {
        try {
            $roles = Role::where('activo', '=', 1)
                        ->orderBy('nivel_jerarquico', 'asc')
                        ->get();
            
            $users = \App\Models\User::where('activo', '=', 1)
                        ->orderBy('nombre', 'asc')
                        ->get();
            
            return $this->view('pages/roles/assign', [
                'title' => 'Asignar Roles',
                'roles' => $roles,
                'users' => $users
            ]);
        } catch (Exception $e) {
            return $this->handleException($e, 'role_assignment_view');
        }
    }

    /**
     * Asigna un rol a un usuario
     */
    public function assignRole()
    {
        try {
            $userId = $this->input('user_id');
            $roleId = $this->input('role_id');
            
            if (!$userId || !$roleId) {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => 'Usuario y rol son requeridos'
                ], 400);
            }
            
            $user = \App\Models\User::find($userId);
            $role = Role::find($roleId);
            
            if (!$user) {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => 'Usuario no encontrado'
                ], 404);
            }
            
            if (!$role) {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => 'Rol no encontrado'
                ], 404);
            }
            
            // Verificar si el usuario ya tiene el rol
            if ($user->hasRole($role->id)) {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => 'El usuario ya tiene asignado este rol'
                ], 400);
            }
            
            // Asignar el rol
            $user->assignRole($role->id);
            
            $this->createAuditLog('role_assigned_to_user', [
                'user_id' => $userId,
                'role_id' => $roleId,
                'role_name' => $role->nombre,
                'user_name' => $user->nombre
            ]);
            
            return $this->jsonResponse([
                'success' => true,
                'message' => "Rol '{$role->nombre}' asignado exitosamente al usuario '{$user->nombre}'"
            ]);
            
        } catch (Exception $e) {
            return $this->handleApiException($e, 'role_assignment');
        }
    }

    /**
     * Remueve un rol de un usuario
     */
    public function removeRole()
    {
        try {
            $userId = $this->input('user_id');
            $roleId = $this->input('role_id');
            
            if (!$userId || !$roleId) {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => 'Usuario y rol son requeridos'
                ], 400);
            }
            
            $user = \App\Models\User::find($userId);
            $role = Role::find($roleId);
            
            if (!$user) {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => 'Usuario no encontrado'
                ], 404);
            }
            
            if (!$role) {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => 'Rol no encontrado'
                ], 404);
            }
            
            // Verificar si el usuario tiene el rol
            if (!$user->hasRole($role->id)) {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => 'El usuario no tiene asignado este rol'
                ], 400);
            }
            
            // Remover el rol
            $user->removeRole($role->id);
            
            $this->createAuditLog('role_removed_from_user', [
                'user_id' => $userId,
                'role_id' => $roleId,
                'role_name' => $role->nombre,
                'user_name' => $user->nombre
            ]);
            
            return $this->jsonResponse([
                'success' => true,
                'message' => "Rol '{$role->nombre}' removido exitosamente del usuario '{$user->nombre}'"
            ]);
            
        } catch (Exception $e) {
            return $this->handleApiException($e, 'role_removal');
        }
    }
}
