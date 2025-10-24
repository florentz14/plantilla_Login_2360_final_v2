<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Permiso;
use App\Http\Traits\Exportable;
use App\Http\Traits\LiveSearchable;
use App\Http\Traits\Mailable;
use App\Http\Enums\UserLevel;
use Exception;

/**
 * User Controller
 * 
 * Maneja todas las operaciones relacionadas con usuarios:
 * - CRUD de usuarios
 * - Gestión de roles y permisos
 * - Búsqueda y filtrado
 * - Estadísticas de usuarios
 */
class UserController extends Controller
{
    use Exportable, LiveSearchable, Mailable;
    
    /**
     * Muestra el dashboard principal de usuarios
     */
    public function dashboard()
    {
        try {
            // Obtener estadísticas generales de usuarios
            $stats = $this->getUserDashboardStats();
            
            // Obtener usuarios recientes para mostrar en el dashboard
            $recentUsers = $this->getRecentUsers();
            
            // Obtener métricas por rol
            $roleStats = $this->getRoleStats();
            
            return $this->view('pages/users/dashboard', [
                'title' => 'Dashboard de Usuarios',
                'active' => 'users',
                'stats' => $stats,
                'recentUsers' => $recentUsers,
                'roleStats' => $roleStats
            ]);
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Lista todos los usuarios con paginación y filtros
     */
    public function index()
    {
        try {
            $search = $this->input('search', '');
            $role = $this->input('role', '');
            $status = $this->input('status', '');
            $sort = $this->input('sort', 'nombre');
            $perPage = (int) $this->input('per_page', 10);

            // Construir query base - mostrar todos los usuarios por defecto
            $query = User::query();

            // Aplicar filtros
            if (!empty($search)) {
                $query->where('nombre', 'LIKE', "%{$search}%");
            }

            if (!empty($role)) {
                // TODO: Implementar whereHas en QueryBuilder
                // $query->whereHas('roles', function($q) use ($role) {
                //     $q->where('nombre', $role);
                // });
                // Simplificar temporalmente - buscar por nombre de usuario que contenga el rol
                $query->where('nombre', 'LIKE', "%{$role}%");
            }

            if ($status !== '') {
                $query->where('activo', '=', $status === 'active');
            }

            // Ordenamiento
            $orderBy = 'nombre';
            $orderDirection = 'asc';
            
            switch ($sort) {
                case 'nombre':
                    $orderBy = 'nombre';
                    break;
                case 'email':
                    $orderBy = 'email';
                    break;
                case 'fecha_registro':
                    $orderBy = 'fecha_registro';
                    $orderDirection = 'desc';
                    break;
                case 'id':
                    $orderBy = 'id';
                    break;
                default:
                    $orderBy = 'nombre';
                    break;
            }

            // Obtener usuarios con relaciones - simplificar temporalmente
            $currentPage = (int) ($_GET['page'] ?? 1);
            $users = $query->orderBy($orderBy, $orderDirection)->paginate($perPage, $currentPage);

            // Cargar roles para cada usuario
            $userItems = $users->items();
            foreach ($userItems as $user) {
                $user->roleNames = $user->roles()->pluck('nombre')->toArray();
            }

            // Obtener estadísticas
            $stats = [
                'total' => User::count(),
                'active' => User::where('activo', '=', true)->count(),
                'verified' => User::where('email_verificado', '=', true)->count(),
                'new_today' => User::whereDate('fecha_registro', today())->count(),
            ];

            // Obtener roles para filtros
            $roles = Role::where('activo', '=', true)->get();

            return $this->view('pages/users/index', compact('users', 'stats', 'roles', 'search', 'role', 'status', 'sort'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }


    /**
     * Muestra un usuario específico
     */
    public function show(int $id)
    {
        try {
            $user = $this->getUserWithRelations($id);
            
            if (!$user) {
                $this->redirectWithError(url('/users'), 'Usuario no encontrado.');
            }

            $stats = $this->getUserStats($id);
            $permissions = $this->getUserPermissions($id);
            $auditLogs = $this->getUserAuditLogs($id, 20);
            $sessions = $this->getUserSessions($id);

            return $this->view('users.show', compact('user', 'stats', 'permissions', 'auditLogs', 'sessions'));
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
            $roles = $this->getRolesWithPermissions()->map(function($role) {
                return [
                    'id' => $role->id,
                    'nombre' => $role->nombre,
                    'codigo' => $role->codigo,
                    'descripcion' => $role->descripcion,
                    'nivel_jerarquico' => $role->nivel_jerarquico,
                    'activo' => $role->activo
                ];
            })->toArray();
            
            // Preparar roles para FirenzeMultiSelect
            $rolesOptions = array_map(function($role) {
                return [
                    'value' => (string)$role['id'],
                    'text' => $role['nombre']
                ];
            }, $roles);
            
            $permissions = $this->getPermissionsGrouped();
            $departments = $this->getDepartments()->toArray();

            return $this->view('pages/users/create', compact('roles', 'rolesOptions', 'permissions', 'departments'));
        } catch (Exception $e) {
            error_log("Error in UserController::create: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
            $this->handleException($e);
        }
    }

    /**
     * Almacena un nuevo usuario
     */
    public function store()
    {
        try {
            // Validar datos
            $data = $this->validate([
                'nombre' => 'required|min:2|max:50',
                'apellido' => 'required|min:2|max:50',
                'email' => 'required|email|unique:usuarios,email',
                'password' => 'required|min:8|confirmed',
                'telefono' => 'nullable|min:10|max:15',
                'fecha_nac' => 'nullable|date|before:today',
                'sexo' => 'nullable|in:M,F,O',
                'estado_civil' => 'nullable|in:Soltero,Casado,Divorciado,Viudo,Union Libre',
                'ocupacion' => 'nullable|max:100',
                'empresa' => 'nullable|max:100',
                'nivel' => 'required|in:' . implode(',', array_map(fn($case) => $case->value, UserLevel::cases())),
                'roles' => 'nullable|array',
                'roles.*' => 'exists:roles,id',
            ]);

            // Crear usuario
            $user = User::create($data);

            // Asignar roles
            if (!empty($data['roles'])) {
                $user->roles()->sync($data['roles']);
            }

            // Crear log de auditoría
            $this->createAuditLog('user_created', [
                'tabla' => 'usuarios',
                'registro_id' => $user->id,
                'datos_nuevos' => $user->toArray()
            ]);

            $this->redirectWithSuccess(url('/users'), 'Usuario creado exitosamente.');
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
            $user = $this->getUserWithRelations($id);
            
            if (!$user) {
                $this->redirectWithError(url('/users'), 'Usuario no encontrado.');
            }

            $roles = $this->getRolesWithPermissions();
            $permissions = $this->getPermissionsGrouped();
            $departments = $this->getDepartments();
            $userRoles = $user->roles()->pluck('id')->toArray();
            $userPermissions = $user->permisos()->pluck('id')->toArray();

            return $this->view('users.edit', compact('user', 'roles', 'permissions', 'departments', 'userRoles', 'userPermissions'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Actualiza un usuario
     */
    public function update(int $id)
    {
        try {
            $user = User::find($id);
            
            if (!$user) {
                $this->redirectWithError(url('/users'), 'Usuario no encontrado.');
            }

            // Validar datos
            $data = $this->validate([
                'nombre' => 'required|min:2|max:50',
                'apellido' => 'required|min:2|max:50',
                'email' => 'required|email|unique:usuarios,email,' . $id,
                'telefono' => 'nullable|min:10|max:15',
                'fecha_nac' => 'nullable|date|before:today',
                'sexo' => 'nullable|in:M,F,O',
                'estado_civil' => 'nullable|in:Soltero,Casado,Divorciado,Viudo,Union Libre',
                'ocupacion' => 'nullable|max:100',
                'empresa' => 'nullable|max:100',
                'nivel' => 'required|in:' . implode(',', array_map(fn($case) => $case->value, UserLevel::cases())),
                'activo' => 'boolean',
                'email_verificado' => 'boolean',
                'roles' => 'nullable|array',
                'roles.*' => 'exists:roles,id',
            ]);

            // Guardar datos anteriores para auditoría
            $oldData = $user->toArray();

            // Actualizar usuario
            $user->update($data);

            // Actualizar roles
            if (isset($data['roles'])) {
                $user->roles()->sync($data['roles']);
            }

            // Crear log de auditoría
            $this->createAuditLog('user_updated', [
                'tabla' => 'usuarios',
                'registro_id' => $user->id,
                'datos_anteriores' => $oldData,
                'datos_nuevos' => $user->toArray()
            ]);

            $this->redirectWithSuccess(url('/users/' . $id), 'Usuario actualizado exitosamente.');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Elimina un usuario (soft delete)
     */
    public function destroy(int $id)
    {
        try {
            $user = User::find($id);
            
            if (!$user) {
                $this->jsonError('Usuario no encontrado.', 404);
            }

            // No permitir eliminar el propio usuario
            if ($user->id === $this->userId()) {
                $this->jsonError('No puedes eliminar tu propia cuenta.', 400);
            }

            // Guardar datos para auditoría
            $oldData = $user->toArray();

            // Soft delete
            $user->update(['activo' => false, 'eliminado_en' => now()]);

            // Crear log de auditoría
            $this->createAuditLog('user_deleted', [
                'tabla' => 'usuarios',
                'registro_id' => $user->id,
                'datos_anteriores' => $oldData
            ]);

            $this->jsonSuccess(['message' => 'Usuario eliminado exitosamente.']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'user_delete');
        }
    }

    /**
     * Restaura un usuario eliminado
     */
    public function restore(int $id)
    {
        try {
            $user = User::find($id);
            
            if (!$user) {
                $this->jsonError('Usuario no encontrado.', 404);
            }

            $user->update(['activo' => true, 'eliminado_en' => null]);

            // Crear log de auditoría
            $this->createAuditLog('user_restored', [
                'tabla' => 'usuarios',
                'registro_id' => $user->id
            ]);

            $this->jsonSuccess(['message' => 'Usuario restaurado exitosamente.']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'user_restore');
        }
    }

    /**
     * Asigna un rol a un usuario
     */
    public function assignRole(int $id)
    {
        try {
            $user = User::find($id);
            $role = $this->input('role'); // Puede ser nombre o ID

            if (!$user || !$role) {
                $this->jsonError('Usuario o rol no encontrado.', 404);
            }

            // Usar el nuevo método del modelo User
            $success = $user->assignRole($role);

            if ($success) {
                $this->createAuditLog('role_assigned', [
                    'tabla' => 'usuario_roles',
                    'registro_id' => $user->id,
                    'datos_nuevos' => ['role' => $role]
                ]);

                $this->jsonSuccess(['message' => 'Rol asignado exitosamente.']);
            } else {
                $this->jsonError('Error al asignar el rol.', 500);
            }
        } catch (Exception $e) {
            $this->handleApiException($e, 'role_assignment');
        }
    }

    /**
     * Remueve un rol de un usuario
     */
    public function removeRole(int $id)
    {
        try {
            $user = User::find($id);
            $role = $this->input('role'); // Puede ser nombre o ID

            if (!$user || !$role) {
                $this->jsonError('Usuario o rol no encontrado.', 404);
            }

            // Verificar si el usuario tiene el rol antes de removerlo
            if (!$user->hasRole($role)) {
                $this->jsonError('El usuario no tiene este rol asignado.', 400);
            }

            // Usar el modelo UsuarioRole para remover el rol
            $success = $this->removeUserRole($user, $role);

            if ($success) {
                $this->createAuditLog('role_removed', [
                    'tabla' => 'usuario_roles',
                    'registro_id' => $user->id,
                    'datos_anteriores' => ['role' => $role]
                ]);

                $this->jsonSuccess(['message' => 'Rol removido exitosamente.']);
            } else {
                $this->jsonError('Error al remover el rol.', 500);
            }
        } catch (Exception $e) {
            $this->handleApiException($e, 'role_removal');
        }
    }

    /**
     * Obtiene estadísticas de usuarios
     */
    public function stats()
    {
        try {
            $stats = $this->getSystemStats();
            $upcomingBirthdays = $this->getUsersWithUpcomingBirthdays(30);

            return $this->view('users.stats', compact('stats', 'upcomingBirthdays'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Busca usuarios (AJAX)
     */
    public function search()
    {
        try {
            $term = $this->input('q', '');
            $users = $this->searchUsers($term, 10);

            $results = $users->map(function($user) {
                return [
                    'id' => $user->id,
                    'text' => $user->nombre_completo . ' (' . $user->email . ')',
                    'email' => $user->email,
                    'avatar' => $user->avatar_url,
                ];
            });

            $this->jsonSuccess($results);
        } catch (Exception $e) {
            $this->handleApiException($e, 'user_search');
        }
    }

    /**
     * Obtiene usuarios por rol (AJAX)
     */
    public function byRole(string $role)
    {
        try {
            $users = $this->getUsersByRole($role);

            $results = $users->map(function($user) {
                return [
                    'id' => $user->id,
                    'nombre' => $user->nombre_completo,
                    'email' => $user->email,
                    'avatar' => $user->avatar_url,
                ];
            });

            $this->jsonSuccess($results);
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_by_role');
        }
    }

    /**
     * Bloquea/desbloquea un usuario
     */
    public function toggleBlock(int $id)
    {
        try {
            $user = User::find($id);
            
            if (!$user) {
                $this->jsonError('Usuario no encontrado.', 404);
            }

            if ($user->isBlocked()) {
                $user->desbloquear();
                $action = 'unblocked';
                $message = 'Usuario desbloqueado exitosamente.';
            } else {
                $user->bloquear(60); // Bloquear por 60 minutos
                $action = 'blocked';
                $message = 'Usuario bloqueado exitosamente.';
            }

            $this->createAuditLog('user_' . $action, [
                'tabla' => 'usuarios',
                'registro_id' => $user->id
            ]);

            $this->jsonSuccess(['message' => $message]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'user_toggle_block');
        }
    }

    /**
     * Invalida todas las sesiones de un usuario
     */
    public function invalidateSessions(int $id)
    {
        try {
            $user = User::find($id);
            
            if (!$user) {
                $this->jsonError('Usuario no encontrado.', 404);
            }

            $success = $this->invalidateUserSessions($id, true);

            if ($success) {
                $this->createAuditLog('sessions_invalidated', [
                    'tabla' => 'sesiones',
                    'registro_id' => $user->id
                ]);

                $this->jsonSuccess(['message' => 'Sesiones invalidadas exitosamente.']);
            } else {
                $this->jsonError('Error al invalidar las sesiones.', 500);
            }
        } catch (Exception $e) {
            $this->handleApiException($e, 'invalidate_sessions');
        }
    }

    /**
     * Exporta usuarios a CSV
     */
    public function exportCsv()
    {
        try {
            $users = User::with(['roles', 'departamento', 'posicion'])->get();
            
            $headers = ['ID', 'Nombre', 'Apellido', 'Email', 'Nivel', 'Departamento', 'Posición', 'Roles', 'Activo', 'Email Verificado', 'Fecha Creación'];
            
            $data = $users->map(function($user) {
                return [
                    $user->id,
                    $user->nombre,
                    $user->apellido,
                    $user->email,
                    $user->nivel,
                    $user->departamento ? $user->departamento->nombre : 'Sin departamento',
                    $user->posicion ? $user->posicion->nombre : 'Sin posición',
                    $user->roles->pluck('nombre')->join(', '),
                    $user->activo ? 'Sí' : 'No',
                    $user->email_verificado ? 'Sí' : 'No',
                    $user->created_at->format('d/m/Y H:i:s')
                ];
            })->toArray();

            $this->exportToCsv($data, $headers, 'usuarios_' . date('Y-m-d_H-i-s') . '.csv');
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_export_csv');
        }
    }

    /**
     * Exporta usuarios a PDF
     */
    public function exportPdf()
    {
        try {
            $users = User::with(['roles', 'departamento', 'posicion'])->get();
            
            $headers = ['ID', 'Nombre', 'Apellido', 'Email', 'Nivel', 'Departamento', 'Posición', 'Roles', 'Activo'];
            
            $data = $users->map(function($user) {
                return [
                    $user->id,
                    $user->nombre,
                    $user->apellido,
                    $user->email,
                    $user->nivel,
                    $user->departamento ? $user->departamento->nombre : 'Sin departamento',
                    $user->posicion ? $user->posicion->nombre : 'Sin posición',
                    $user->roles->pluck('nombre')->join(', '),
                    $user->activo ? 'Sí' : 'No'
                ];
            })->toArray();

            $html = $this->generatePdfHtml($data, $headers, 'Reporte de Usuarios');
            $this->exportToPdf($html, 'usuarios_' . date('Y-m-d_H-i-s') . '.pdf');
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_export_pdf');
        }
    }

    /**
     * Búsqueda en tiempo real de usuarios
     */
    public function liveSearch()
    {
        try {
            $query = $this->input('q', '');
            $limit = (int) $this->input('limit', 10);

            if (empty($query)) {
                $this->jsonSuccess([]);
            }

            $results = $this->searchUsersLive($query, $limit);

            $this->jsonSuccess([
                'results' => $results,
                'query' => $query,
                'total' => count($results)
            ]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_live_search');
        }
    }

    /**
     * Envía email de bienvenida a un usuario
     */
    public function sendWelcomeEmail(int $userId)
    {
        try {
            $user = User::find($userId);
            
            if (!$user) {
                $this->jsonError('Usuario no encontrado.', 404);
            }

            $success = $this->sendWelcomeEmail($user->toArray());

            if ($success) {
                $this->jsonSuccess(['message' => 'Email de bienvenida enviado exitosamente.']);
            } else {
                $this->jsonError('Error al enviar el email de bienvenida.', 500);
            }
        } catch (Exception $e) {
            $this->handleApiException($e, 'send_welcome_email');
        }
    }

    /**
     * Implementa búsqueda específica para el modelo User
     */
    protected function searchModel(string $query, array $searchFields = [], int $limit = 10, array $additionalFilters = []): array
    {
        return $this->searchUsersLive($query, $limit);
    }

    /**
     * Asigna un permiso directo a un usuario
     */
    public function assignPermission(int $id)
    {
        try {
            $user = User::find($id);
            $permission = $this->input('permission'); // Puede ser nombre o ID

            if (!$user || !$permission) {
                $this->jsonError('Usuario o permiso no encontrado.', 404);
            }

            // Usar el nuevo método del modelo User
            $success = $user->givePermissionTo($permission);

            if ($success) {
                $this->createAuditLog('permission_assigned', [
                    'tabla' => 'usuario_permisos',
                    'registro_id' => $user->id,
                    'datos_nuevos' => ['permission' => $permission]
                ]);

                $this->jsonSuccess(['message' => 'Permiso asignado exitosamente.']);
            } else {
                $this->jsonError('Error al asignar el permiso.', 500);
            }
        } catch (Exception $e) {
            $this->handleApiException($e, 'permission_assignment');
        }
    }

    /**
     * Remueve un permiso directo de un usuario
     */
    public function removePermission(int $id)
    {
        try {
            $user = User::find($id);
            $permission = $this->input('permission'); // Puede ser nombre o ID

            if (!$user || !$permission) {
                $this->jsonError('Usuario o permiso no encontrado.', 404);
            }

            // Verificar si el usuario tiene el permiso directo antes de removerlo
            if (!$user->hasDirectPermission($permission)) {
                $this->jsonError('El usuario no tiene este permiso directo asignado.', 400);
            }

            // Usar el modelo UsuarioPermiso para remover el permiso
            $success = $this->removeUserPermission($user, $permission);

            if ($success) {
                $this->createAuditLog('permission_removed', [
                    'tabla' => 'usuario_permisos',
                    'registro_id' => $user->id,
                    'datos_anteriores' => ['permission' => $permission]
                ]);

                $this->jsonSuccess(['message' => 'Permiso removido exitosamente.']);
            } else {
                $this->jsonError('Error al remover el permiso.', 500);
            }
        } catch (Exception $e) {
            $this->handleApiException($e, 'permission_removal');
        }
    }

    /**
     * Obtiene todos los roles de un usuario
     */
    public function getUserRoles(int $id)
    {
        try {
            $user = User::find($id);

            if (!$user) {
                $this->jsonError('Usuario no encontrado.', 404);
            }

            $roles = $user->getRoles();

            $this->jsonSuccess([
                'user_id' => $user->id,
                'user_name' => $user->nombre . ' ' . $user->apellido,
                'roles' => $roles
            ]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'get_user_roles');
        }
    }

    /**
     * Obtiene todos los permisos de un usuario (directos + a través de roles)
     */
    public function getUserAllPermissions(int $id)
    {
        try {
            $user = User::find($id);

            if (!$user) {
                $this->jsonError('Usuario no encontrado.', 404);
            }

            $permissions = $user->getAllPermissions();

            $this->jsonSuccess([
                'user_id' => $user->id,
                'user_name' => $user->nombre . ' ' . $user->apellido,
                'permissions' => $permissions
            ]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'get_user_permissions');
        }
    }

    /**
     * Verifica si un usuario tiene un rol específico
     */
    public function checkUserRole(int $id)
    {
        try {
            $user = User::find($id);
            $role = $this->input('role');

            if (!$user || !$role) {
                $this->jsonError('Usuario o rol no encontrado.', 404);
            }

            $hasRole = $user->hasRole($role);

            $this->jsonSuccess([
                'user_id' => $user->id,
                'role' => $role,
                'has_role' => $hasRole
            ]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'check_user_role');
        }
    }

    /**
     * Verifica si un usuario tiene un permiso específico
     */
    public function checkUserPermission(int $id)
    {
        try {
            $user = User::find($id);
            $permission = $this->input('permission');

            if (!$user || !$permission) {
                $this->jsonError('Usuario o permiso no encontrado.', 404);
            }

            $hasPermission = $user->hasPermissionTo($permission);

            $this->jsonSuccess([
                'user_id' => $user->id,
                'permission' => $permission,
                'has_permission' => $hasPermission
            ]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'check_user_permission');
        }
    }

    /**
     * Sincroniza roles de un usuario (reemplaza todos los roles actuales)
     */
    public function syncRoles(int $id)
    {
        try {
            $user = User::find($id);
            $roles = $this->input('roles', []); // Array de nombres o IDs de roles

            if (!$user) {
                $this->jsonError('Usuario no encontrado.', 404);
            }

            if (empty($roles)) {
                $this->jsonError('Debe proporcionar al menos un rol.', 400);
            }

            // Usar el modelo UsuarioRole para sincronizar roles
            $success = $this->syncUserRoles($user, $roles);

            if ($success) {
                $this->createAuditLog('roles_synced', [
                    'tabla' => 'usuario_roles',
                    'registro_id' => $user->id,
                    'datos_nuevos' => ['roles' => $roles]
                ]);

                $this->jsonSuccess(['message' => 'Roles sincronizados exitosamente.']);
            } else {
                $this->jsonError('Error al sincronizar los roles.', 500);
            }
        } catch (Exception $e) {
            $this->handleApiException($e, 'sync_roles');
        }
    }

    /**
     * Sincroniza permisos directos de un usuario (reemplaza todos los permisos directos actuales)
     */
    public function syncPermissions(int $id)
    {
        try {
            $user = User::find($id);
            $permissions = $this->input('permissions', []); // Array de nombres o IDs de permisos

            if (!$user) {
                $this->jsonError('Usuario no encontrado.', 404);
            }

            if (empty($permissions)) {
                $this->jsonError('Debe proporcionar al menos un permiso.', 400);
            }

            // Usar el modelo UsuarioPermiso para sincronizar permisos
            $success = $this->syncUserPermissions($user, $permissions);

            if ($success) {
                $this->createAuditLog('permissions_synced', [
                    'tabla' => 'usuario_permisos',
                    'registro_id' => $user->id,
                    'datos_nuevos' => ['permissions' => $permissions]
                ]);

                $this->jsonSuccess(['message' => 'Permisos sincronizados exitosamente.']);
            } else {
                $this->jsonError('Error al sincronizar los permisos.', 500);
            }
        } catch (Exception $e) {
            $this->handleApiException($e, 'sync_permissions');
        }
    }

    /**
     * Método auxiliar para remover rol de un usuario
     */
    protected function removeUserRole(User $user, $role): bool
    {
        try {
            $roleId = is_numeric($role) ? (int)$role : $this->getRoleIdByName($role);
            
            if (!$roleId) {
                return false;
            }

            // Usar el modelo UsuarioRole para remover
            return \App\Models\UsuarioRole::revocarRol($user->id, $roleId);
        } catch (Exception $e) {
            error_log("Error removiendo rol del usuario {$user->id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Método auxiliar para remover permiso directo de un usuario
     */
    protected function removeUserPermission(User $user, $permission): bool
    {
        try {
            $permissionId = is_numeric($permission) ? (int)$permission : $this->getPermissionIdByName($permission);
            
            if (!$permissionId) {
                return false;
            }

            // Usar el modelo UsuarioPermiso para remover
            return \App\Models\UsuarioPermiso::revocarPermiso($user->id, $permissionId);
        } catch (Exception $e) {
            error_log("Error removiendo permiso del usuario {$user->id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Método auxiliar para sincronizar roles de un usuario
     */
    protected function syncUserRoles(User $user, array $roles): bool
    {
        try {
            $roleIds = [];
            
            foreach ($roles as $role) {
                $roleId = is_numeric($role) ? (int)$role : $this->getRoleIdByName($role);
                if ($roleId) {
                    $roleIds[] = $roleId;
                }
            }

            if (empty($roleIds)) {
                return false;
            }

            // Usar el modelo UsuarioRole para sincronizar
            return \App\Models\UsuarioRole::sincronizarRoles($user->id, $roleIds);
        } catch (Exception $e) {
            error_log("Error sincronizando roles del usuario {$user->id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Método auxiliar para sincronizar permisos directos de un usuario
     */
    protected function syncUserPermissions(User $user, array $permissions): bool
    {
        try {
            $permissionIds = [];
            
            foreach ($permissions as $permission) {
                $permissionId = is_numeric($permission) ? (int)$permission : $this->getPermissionIdByName($permission);
                if ($permissionId) {
                    $permissionIds[] = $permissionId;
                }
            }

            if (empty($permissionIds)) {
                return false;
            }

            // Usar el modelo UsuarioPermiso para sincronizar
            return \App\Models\UsuarioPermiso::sincronizarPermisos($user->id, $permissionIds);
        } catch (Exception $e) {
            error_log("Error sincronizando permisos del usuario {$user->id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Método auxiliar para obtener ID de rol por nombre
     */
    protected function getRoleIdByName(string $roleName): ?int
    {
        $role = Role::where('nombre', $roleName)->first();
        return $role ? $role->id : null;
    }

    /**
     * Método auxiliar para obtener ID de permiso por nombre
     */
    protected function getPermissionIdByName(string $permissionName): ?int
    {
        $permission = Permiso::where('nombre', $permissionName)->first();
        return $permission ? $permission->id : null;
    }

    // ==========================================
    // API METHODS
    // ==========================================

    /**
     * API: Lista usuarios con paginación y filtros
     */
    public function apiIndex()
    {
        try {
            $search = $this->input('search', '');
            $role = $this->input('role', '');
            $status = $this->input('status', '');
            $perPage = (int) $this->input('per_page', 15);
            $page = (int) $this->input('page', 1);

            // Construir query base
            $query = User::where('activo', '=', true);

            // Aplicar filtros
            if (!empty($search)) {
                $query->where('nombre', 'LIKE', "%{$search}%");
            }

            if (!empty($role)) {
                // TODO: Implementar whereHas en QueryBuilder
                // $query->whereHas('roles', function($q) use ($role) {
                //     $q->where('nombre', $role);
                // });
                // Simplificar temporalmente - buscar por nombre de usuario que contenga el rol
                $query->where('nombre', 'LIKE', "%{$role}%");
            }

            if ($status !== '') {
                $query->where('activo', '=', $status === 'active');
            }

            // Obtener usuarios con relaciones
            $users = $query->with(['roles', 'configuracion'])
                          ->orderBy('fecha_registro', 'desc')
                          ->paginate($perPage, ['*'], 'page', $page);

            // Obtener estadísticas
            $stats = [
                'total' => User::count(),
                'active' => User::where('activo', '=', true)->count(),
                'verified' => User::where('email_verificado', '=', true)->count(),
                'new_today' => User::whereDate('fecha_registro', today())->count(),
            ];

            $this->jsonSuccess([
                'users' => $users->items(),
                'pagination' => [
                    'current_page' => $users->currentPage(),
                    'last_page' => $users->lastPage(),
                    'per_page' => $users->perPage(),
                    'total' => $users->total(),
                    'from' => $users->firstItem(),
                    'to' => $users->lastItem(),
                ],
                'stats' => $stats,
                'filters' => [
                    'search' => $search,
                    'role' => $role,
                    'status' => $status,
                ]
            ]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_api_index');
        }
    }

    /**
     * API: Obtiene estadísticas de usuarios
     */
    public function apiStats()
    {
        try {
            $stats = [
                'total' => User::count(),
                'active' => User::where('activo', '=', true)->count(),
                'inactive' => User::where('activo', '=', false)->count(),
                'verified' => User::where('email_verificado', '=', true)->count(),
                'unverified' => User::where('email_verificado', '=', false)->count(),
                'new_today' => User::whereDate('fecha_registro', today())->count(),
                'new_this_week' => User::whereBetween('fecha_registro', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                'new_this_month' => User::whereMonth('fecha_registro', now()->month)->count(),
                'by_level' => User::selectRaw('nivel, COUNT(*) as count')
                    ->groupBy('nivel')
                    ->get()
                    ->pluck('count', 'nivel'),
                'by_role' => User::join('usuario_roles', 'usuarios.id', '=', 'usuario_roles.usuario_id')
                    ->join('roles', 'usuario_roles.rol_id', '=', 'roles.id')
                    ->selectRaw('roles.nombre, COUNT(*) as count')
                    ->groupBy('roles.nombre')
                    ->get()
                    ->pluck('count', 'nombre'),
            ];

            $this->jsonSuccess($stats);
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_api_stats');
        }
    }

    /**
     * API: Busca usuarios
     */
    public function apiSearch()
    {
        try {
            $term = $this->input('q', '');
            $limit = (int) $this->input('limit', 10);

            if (empty($term)) {
                $this->jsonSuccess([]);
            }

            $users = $this->searchUsers($term, $limit);

            $results = $users->map(function($user) {
                return [
                    'id' => $user->id,
                    'text' => $user->nombre_completo . ' (' . $user->email . ')',
                    'email' => $user->email,
                    'avatar' => $user->avatar_url,
                    'roles' => $user->roles->pluck('nombre')->toArray(),
                ];
            });

            $this->jsonSuccess($results);
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_api_search');
        }
    }

    /**
     * API: Búsqueda en tiempo real
     */
    public function apiLiveSearch()
    {
        try {
            $query = $this->input('q', '');
            $limit = (int) $this->input('limit', 10);

            if (empty($query)) {
                $this->jsonSuccess([]);
            }

            $results = $this->searchUsersLive($query, $limit);

            $this->jsonSuccess([
                'results' => $results,
                'query' => $query,
                'total' => count($results)
            ]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_api_live_search');
        }
    }

    /**
     * API: Obtiene usuarios por rol
     */
    public function apiByRole(string $role)
    {
        try {
            $users = $this->getUsersByRole($role);

            $results = $users->map(function($user) {
                return [
                    'id' => $user->id,
                    'nombre' => $user->nombre_completo,
                    'email' => $user->email,
                    'avatar' => $user->avatar_url,
                    'roles' => $user->roles->pluck('nombre')->toArray(),
                ];
            });

            $this->jsonSuccess($results);
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_api_by_role');
        }
    }

    /**
     * API: Exporta usuarios
     */
    public function apiExport()
    {
        try {
            $format = $this->input('format', 'csv');
            
            if ($format === 'csv') {
                return $this->apiExportCsv();
            } elseif ($format === 'pdf') {
                return $this->apiExportPdf();
            } else {
                $this->jsonError('Formato de exportación no válido.', 400);
            }
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_api_export');
        }
    }

    /**
     * API: Exporta usuarios a CSV
     */
    public function apiExportCsv()
    {
        try {
            $users = User::with(['roles', 'departamento', 'posicion'])->get();
            
            $headers = ['ID', 'Nombre', 'Apellido', 'Email', 'Nivel', 'Departamento', 'Posición', 'Roles', 'Activo', 'Email Verificado', 'Fecha Creación'];
            
            $data = $users->map(function($user) {
                return [
                    $user->id,
                    $user->nombre,
                    $user->apellido,
                    $user->email,
                    $user->nivel,
                    $user->departamento ? $user->departamento->nombre : 'Sin departamento',
                    $user->posicion ? $user->posicion->nombre : 'Sin posición',
                    $user->roles->pluck('nombre')->join(', '),
                    $user->activo ? 'Sí' : 'No',
                    $user->email_verificado ? 'Sí' : 'No',
                    $user->created_at->format('d/m/Y H:i:s')
                ];
            })->toArray();

            $filename = 'usuarios_' . date('Y-m-d_H-i-s') . '.csv';
            
            // Crear CSV
            $csv = fopen('php://temp', 'w');
            fputcsv($csv, $headers);
            foreach ($data as $row) {
                fputcsv($csv, $row);
            }
            rewind($csv);
            $csvContent = stream_get_contents($csv);
            fclose($csv);

            // Enviar respuesta
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            echo $csvContent;
            exit;
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_api_export_csv');
        }
    }

    /**
     * API: Exporta usuarios a PDF
     */
    public function apiExportPdf()
    {
        try {
            $users = User::with(['roles', 'departamento', 'posicion'])->get();
            
            $headers = ['ID', 'Nombre', 'Apellido', 'Email', 'Nivel', 'Departamento', 'Posición', 'Roles', 'Activo'];
            
            $data = $users->map(function($user) {
                return [
                    $user->id,
                    $user->nombre,
                    $user->apellido,
                    $user->email,
                    $user->nivel,
                    $user->departamento ? $user->departamento->nombre : 'Sin departamento',
                    $user->posicion ? $user->posicion->nombre : 'Sin posición',
                    $user->roles->pluck('nombre')->join(', '),
                    $user->activo ? 'Sí' : 'No'
                ];
            })->toArray();

            $html = $this->generatePdfHtml($data, $headers, 'Reporte de Usuarios');
            $filename = 'usuarios_' . date('Y-m-d_H-i-s') . '.pdf';
            
            // Enviar respuesta
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            echo $html;
            exit;
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_api_export_pdf');
        }
    }

    /**
     * API: Acciones masivas
     */
    public function apiBulkAction()
    {
        try {
            $action = $this->input('action');
            $userIds = $this->input('user_ids', []);

            if (empty($action) || empty($userIds)) {
                $this->jsonError('Acción o usuarios no especificados.', 400);
            }

            $users = User::whereIn('id', $userIds)->get();
            $successCount = 0;
            $errors = [];

            foreach ($users as $user) {
                try {
                    switch ($action) {
                        case 'activate':
                            $user->update(['activo' => true]);
                            $successCount++;
                            break;
                        case 'deactivate':
                            $user->update(['activo' => false]);
                            $successCount++;
                            break;
                        case 'delete':
                            if ($user->id !== $this->userId()) {
                                $user->update(['activo' => false, 'eliminado_en' => now()]);
                                $successCount++;
                            } else {
                                $errors[] = "No puedes eliminar tu propia cuenta";
                            }
                            break;
                        default:
                            $errors[] = "Acción no válida: {$action}";
                    }
                } catch (Exception $e) {
                    $errors[] = "Error con usuario {$user->id}: " . $e->getMessage();
                }
            }

            $this->jsonSuccess([
                'message' => "Se procesaron {$successCount} usuarios exitosamente.",
                'success_count' => $successCount,
                'total_count' => count($userIds),
                'errors' => $errors
            ]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_api_bulk_action');
        }
    }

    /**
     * API: Cambia estado de usuario
     */
    public function apiToggleStatus(int $id)
    {
        try {
            $user = User::find($id);
            
            if (!$user) {
                $this->jsonError('Usuario no encontrado.', 404);
            }

            $newStatus = !$user->activo;
            $user->update(['activo' => $newStatus]);

            $this->jsonSuccess([
                'message' => $newStatus ? 'Usuario activado exitosamente.' : 'Usuario desactivado exitosamente.',
                'new_status' => $newStatus,
                'user_id' => $user->id
            ]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_api_toggle_status');
        }
    }

    /**
     * API: Bloquea/desbloquea usuario
     */
    public function apiToggleBlock(int $id)
    {
        try {
            $user = User::find($id);
            
            if (!$user) {
                $this->jsonError('Usuario no encontrado.', 404);
            }

            if ($user->isBlocked()) {
                $user->desbloquear();
                $action = 'unblocked';
                $message = 'Usuario desbloqueado exitosamente.';
            } else {
                $user->bloquear(60); // Bloquear por 60 minutos
                $action = 'blocked';
                $message = 'Usuario bloqueado exitosamente.';
            }

            $this->createAuditLog('user_' . $action, [
                'tabla' => 'usuarios',
                'registro_id' => $user->id
            ]);

            $this->jsonSuccess([
                'message' => $message,
                'action' => $action,
                'user_id' => $user->id
            ]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_api_toggle_block');
        }
    }

    /**
     * API: Invalida sesiones de usuario
     */
    public function apiInvalidateSessions(int $id)
    {
        try {
            $user = User::find($id);
            
            if (!$user) {
                $this->jsonError('Usuario no encontrado.', 404);
            }

            $success = $this->invalidateUserSessions($id, true);

            if ($success) {
                $this->createAuditLog('sessions_invalidated', [
                    'tabla' => 'sesiones',
                    'registro_id' => $user->id
                ]);

                $this->jsonSuccess(['message' => 'Sesiones invalidadas exitosamente.']);
            } else {
                $this->jsonError('Error al invalidar las sesiones.', 500);
            }
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_api_invalidate_sessions');
        }
    }

    /**
     * API: Envía email de bienvenida
     */
    public function apiSendWelcomeEmail(int $userId)
    {
        try {
            $user = User::find($userId);
            
            if (!$user) {
                $this->jsonError('Usuario no encontrado.', 404);
            }

            $success = $this->sendWelcomeEmail($user->toArray());

            if ($success) {
                $this->jsonSuccess(['message' => 'Email de bienvenida enviado exitosamente.']);
            } else {
                $this->jsonError('Error al enviar el email de bienvenida.', 500);
            }
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_api_send_welcome_email');
        }
    }

    /**
     * API: Obtiene roles de usuario
     */
    public function apiGetUserRoles(int $id)
    {
        try {
            $user = User::find($id);

            if (!$user) {
                $this->jsonError('Usuario no encontrado.', 404);
            }

            $roles = $user->getRoles();

            $this->jsonSuccess([
                'user_id' => $user->id,
                'user_name' => $user->nombre . ' ' . $user->apellido,
                'roles' => $roles
            ]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_api_get_roles');
        }
    }

    /**
     * API: Asigna rol a usuario
     */
    public function apiAssignRole(int $id)
    {
        try {
            $user = User::find($id);
            $role = $this->input('role');

            if (!$user || !$role) {
                $this->jsonError('Usuario o rol no encontrado.', 404);
            }

            $success = $user->assignRole($role);

            if ($success) {
                $this->createAuditLog('role_assigned', [
                    'tabla' => 'usuario_roles',
                    'registro_id' => $user->id,
                    'datos_nuevos' => ['role' => $role]
                ]);

                $this->jsonSuccess(['message' => 'Rol asignado exitosamente.']);
            } else {
                $this->jsonError('Error al asignar el rol.', 500);
            }
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_api_assign_role');
        }
    }

    /**
     * API: Remueve rol de usuario
     */
    public function apiRemoveRole(int $id)
    {
        try {
            $user = User::find($id);
            $role = $this->input('role');

            if (!$user || !$role) {
                $this->jsonError('Usuario o rol no encontrado.', 404);
            }

            if (!$user->hasRole($role)) {
                $this->jsonError('El usuario no tiene este rol asignado.', 400);
            }

            $success = $this->removeUserRole($user, $role);

            if ($success) {
                $this->createAuditLog('role_removed', [
                    'tabla' => 'usuario_roles',
                    'registro_id' => $user->id,
                    'datos_anteriores' => ['role' => $role]
                ]);

                $this->jsonSuccess(['message' => 'Rol removido exitosamente.']);
            } else {
                $this->jsonError('Error al remover el rol.', 500);
            }
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_api_remove_role');
        }
    }

    /**
     * API: Sincroniza roles de usuario
     */
    public function apiSyncRoles(int $id)
    {
        try {
            $user = User::find($id);
            $roles = $this->input('roles', []);

            if (!$user) {
                $this->jsonError('Usuario no encontrado.', 404);
            }

            if (empty($roles)) {
                $this->jsonError('Debe proporcionar al menos un rol.', 400);
            }

            $success = $this->syncUserRoles($user, $roles);

            if ($success) {
                $this->createAuditLog('roles_synced', [
                    'tabla' => 'usuario_roles',
                    'registro_id' => $user->id,
                    'datos_nuevos' => ['roles' => $roles]
                ]);

                $this->jsonSuccess(['message' => 'Roles sincronizados exitosamente.']);
            } else {
                $this->jsonError('Error al sincronizar los roles.', 500);
            }
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_api_sync_roles');
        }
    }

    /**
     * API: Obtiene permisos de usuario
     */
    public function apiGetUserAllPermissions(int $id)
    {
        try {
            $user = User::find($id);

            if (!$user) {
                $this->jsonError('Usuario no encontrado.', 404);
            }

            $permissions = $user->getAllPermissions();

            $this->jsonSuccess([
                'user_id' => $user->id,
                'user_name' => $user->nombre . ' ' . $user->apellido,
                'permissions' => $permissions
            ]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_api_get_permissions');
        }
    }

    /**
     * API: Asigna permiso a usuario
     */
    public function apiAssignPermission(int $id)
    {
        try {
            $user = User::find($id);
            $permission = $this->input('permission');

            if (!$user || !$permission) {
                $this->jsonError('Usuario o permiso no encontrado.', 404);
            }

            $success = $user->givePermissionTo($permission);

            if ($success) {
                $this->createAuditLog('permission_assigned', [
                    'tabla' => 'usuario_permisos',
                    'registro_id' => $user->id,
                    'datos_nuevos' => ['permission' => $permission]
                ]);

                $this->jsonSuccess(['message' => 'Permiso asignado exitosamente.']);
            } else {
                $this->jsonError('Error al asignar el permiso.', 500);
            }
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_api_assign_permission');
        }
    }

    /**
     * API: Remueve permiso de usuario
     */
    public function apiRemovePermission(int $id)
    {
        try {
            $user = User::find($id);
            $permission = $this->input('permission');

            if (!$user || !$permission) {
                $this->jsonError('Usuario o permiso no encontrado.', 404);
            }

            if (!$user->hasDirectPermission($permission)) {
                $this->jsonError('El usuario no tiene este permiso directo asignado.', 400);
            }

            $success = $this->removeUserPermission($user, $permission);

            if ($success) {
                $this->createAuditLog('permission_removed', [
                    'tabla' => 'usuario_permisos',
                    'registro_id' => $user->id,
                    'datos_anteriores' => ['permission' => $permission]
                ]);

                $this->jsonSuccess(['message' => 'Permiso removido exitosamente.']);
            } else {
                $this->jsonError('Error al remover el permiso.', 500);
            }
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_api_remove_permission');
        }
    }

    /**
     * API: Sincroniza permisos de usuario
     */
    public function apiSyncPermissions(int $id)
    {
        try {
            $user = User::find($id);
            $permissions = $this->input('permissions', []);

            if (!$user) {
                $this->jsonError('Usuario no encontrado.', 404);
            }

            if (empty($permissions)) {
                $this->jsonError('Debe proporcionar al menos un permiso.', 400);
            }

            $success = $this->syncUserPermissions($user, $permissions);

            if ($success) {
                $this->createAuditLog('permissions_synced', [
                    'tabla' => 'usuario_permisos',
                    'registro_id' => $user->id,
                    'datos_nuevos' => ['permissions' => $permissions]
                ]);

                $this->jsonSuccess(['message' => 'Permisos sincronizados exitosamente.']);
            } else {
                $this->jsonError('Error al sincronizar los permisos.', 500);
            }
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_api_sync_permissions');
        }
    }

    /**
     * API: Verifica rol de usuario
     */
    public function apiCheckUserRole(int $id)
    {
        try {
            $user = User::find($id);
            $role = $this->input('role');

            if (!$user || !$role) {
                $this->jsonError('Usuario o rol no encontrado.', 404);
            }

            $hasRole = $user->hasRole($role);

            $this->jsonSuccess([
                'user_id' => $user->id,
                'role' => $role,
                'has_role' => $hasRole
            ]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_api_check_role');
        }
    }

    /**
     * API: Verifica permiso de usuario
     */
    public function apiCheckUserPermission(int $id)
    {
        try {
            $user = User::find($id);
            $permission = $this->input('permission');

            if (!$user || !$permission) {
                $this->jsonError('Usuario o permiso no encontrado.', 404);
            }

            $hasPermission = $user->hasPermissionTo($permission);

            $this->jsonSuccess([
                'user_id' => $user->id,
                'permission' => $permission,
                'has_permission' => $hasPermission
            ]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'users_api_check_permission');
        }
    }

    /**
     * Obtiene roles con permisos para el formulario
     */
    protected function getRolesWithPermissions(): \App\Http\Support\Collection
    {
        try {
            return Role::where('activo', '=', true)
                      ->orderBy('nivel_jerarquico')
                      ->orderBy('nombre')
                      ->get();
        } catch (Exception $e) {
            error_log("Error getting roles: " . $e->getMessage());
            return new \App\Http\Support\Collection([]);
        }
    }

    /**
     * Obtiene permisos agrupados para el formulario
     */
    protected function getPermissionsGrouped(): array
    {
        try {
            $permissions = Permiso::where('activo', '=', true)
                                 ->orderBy('categoria')
                                 ->orderBy('nombre')
                                 ->get();

            return $permissions->map(function($permission) {
                return [
                    'id' => $permission->id,
                    'nombre' => $permission->nombre,
                    'codigo' => $permission->codigo,
                    'descripcion' => $permission->descripcion,
                    'modulo' => $permission->modulo,
                    'categoria' => $permission->categoria,
                    'activo' => $permission->activo
                ];
            })->toArray();
        } catch (Exception $e) {
            error_log("Error getting permissions: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene departamentos para el formulario
     */
    protected function getDepartments(): \App\Http\Support\Collection
    {
        // Por ahora retornamos una colección vacía, se puede implementar cuando se tenga el modelo Department
        return new \App\Http\Support\Collection([]);
    }

    /**
     * Obtiene estadísticas para el dashboard de usuarios
     */
    protected function getUserDashboardStats(): array
    {
        try {
            return [
                'total_users' => User::count(),
                'active_users' => User::where('activo', '=', true)->count(),
                'inactive_users' => User::where('activo', '=', false)->count(),
                'verified_users' => User::where('email_verificado', '=', true)->count(),
                'admin_users' => User::whereHas('roles', function($q) {
                    $q->where('nombre', 'Administrador');
                })->count(),
                'moderator_users' => User::whereHas('roles', function($q) {
                    $q->where('nombre', 'Moderador');
                })->count(),
                'regular_users' => User::whereHas('roles', function($q) {
                    $q->where('nombre', 'Usuario');
                })->count(),
                'users_this_month' => User::whereMonth('fecha_registro', now()->month)->count(),
                'users_this_week' => User::whereBetween('fecha_registro', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                'users_today' => User::whereDate('fecha_registro', today())->count(),
                'total_groups' => 15, // Placeholder - implementar cuando tengas el modelo Group
                'total_certificates' => 89, // Placeholder - implementar cuando tengas el modelo Certificate
                'pending_certificates' => 12, // Placeholder
                'expired_certificates' => 3 // Placeholder
            ];
        } catch (Exception $e) {
            error_log("Error getting user dashboard stats: " . $e->getMessage());
            return [
                'total_users' => 0,
                'active_users' => 0,
                'inactive_users' => 0,
                'verified_users' => 0,
                'admin_users' => 0,
                'moderator_users' => 0,
                'regular_users' => 0,
                'users_this_month' => 0,
                'users_this_week' => 0,
                'users_today' => 0,
                'total_groups' => 0,
                'total_certificates' => 0,
                'pending_certificates' => 0,
                'expired_certificates' => 0
            ];
        }
    }

    /**
     * Obtiene usuarios recientes para el dashboard
     */
    protected function getRecentUsers(): array
    {
        try {
            $users = User::with('roles')
                        ->orderBy('fecha_registro', 'desc')
                        ->limit(4)
                        ->get();

            return $users->map(function($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->nombre . ' ' . $user->apellido,
                    'email' => $user->email,
                    'role' => $user->roles->first() ? $user->roles->first()->nombre : 'Sin rol',
                    'status' => $user->activo ? 'active' : 'inactive',
                    'verified' => $user->email_verificado,
                    'last_login' => '2 horas', // Placeholder - implementar cuando tengas el campo
                    'created_at' => $user->fecha_registro ? $user->fecha_registro->diffForHumans() : 'N/A',
                    'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode($user->nombre . '+' . $user->apellido) . '&background=random&color=fff&size=64'
                ];
            })->toArray();
        } catch (Exception $e) {
            error_log("Error getting recent users: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene estadísticas por rol
     */
    protected function getRoleStats(): array
    {
        try {
            $roleStats = [];
            $roles = Role::where('activo', '=', true)->get();
            
            foreach ($roles as $role) {
                $count = User::whereHas('roles', function($q) use ($role) {
                    $q->where('id', $role->id);
                })->count();
                $roleStats[$role->nombre] = $count;
            }
            
            return $roleStats;
        } catch (Exception $e) {
            error_log("Error getting role stats: " . $e->getMessage());
            return [
                'Administrador' => 0,
                'Moderador' => 0,
                'Usuario' => 0
            ];
        }
    }

    /**
     * Obtiene el color CSS para un rol
     */
    public function getRoleColor($role)
    {
        $colors = [
            'Administrador' => 'red',
            'Moderador' => 'orange',
            'Editor' => 'blue',
            'Usuario' => 'green',
            'Invitado' => 'gray'
        ];
        
        return $colors[$role] ?? 'gray';
    }

    /**
     * Obtiene el color CSS para un estado
     */
    public function getStatusColor($status)
    {
        $colors = [
            'active' => 'green',
            'inactive' => 'red',
            'pending' => 'yellow',
            'suspended' => 'orange',
            'banned' => 'red'
        ];
        
        return $colors[$status] ?? 'gray';
    }

    /**
     * Obtiene el icono para un rol
     */
    public function getRoleIcon($role)
    {
        $icons = [
            'Administrador' => 'bi-shield-fill',
            'Moderador' => 'bi-shield-check',
            'Editor' => 'bi-pencil-square',
            'Usuario' => 'bi-person',
            'Invitado' => 'bi-person-dash'
        ];
        
        return $icons[$role] ?? 'bi-person';
    }

    /**
     * Muestra la actividad de usuarios
     */
    public function activity()
    {
        try {
            // Obtener estadísticas de actividad
            $stats = $this->getActivityStats();
            
            // Obtener actividad reciente
            $recentActivity = $this->getRecentActivity();
            
            // Obtener usuarios más activos
            $mostActiveUsers = $this->getMostActiveUsers();
            
            return $this->view('pages/users/activity', [
                'title' => 'Actividad de Usuarios',
                'active' => 'users',
                'stats' => $stats,
                'recentActivity' => $recentActivity,
                'mostActiveUsers' => $mostActiveUsers
            ]);
        } catch (Exception $e) {
            error_log("Error in UserController::activity: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
            $this->setFlash('error', 'Error al cargar la actividad de usuarios: ' . $e->getMessage());
            return $this->redirect('/users');
        }
    }

    /**
     * Obtiene estadísticas de actividad
     */
    private function getActivityStats()
    {
        try {
            $totalUsers = User::count();
            $activeToday = User::whereDate('last_login', date('Y-m-d'))->count();
            $newThisWeek = User::whereBetween('created_at', [date('Y-m-d', strtotime('monday this week')), date('Y-m-d', strtotime('sunday this week'))])->count();
            $inactiveUsers = User::where('last_login', '<', date('Y-m-d H:i:s', strtotime('-30 days')))->count();
            
            return [
                'total_users' => $totalUsers,
                'active_today' => $activeToday,
                'new_this_week' => $newThisWeek,
                'inactive_users' => $inactiveUsers,
                'activity_rate' => $totalUsers > 0 ? round(($activeToday / $totalUsers) * 100, 1) : 0
            ];
        } catch (Exception $e) {
            error_log("Error getting activity stats: " . $e->getMessage());
            return [
                'total_users' => 0,
                'active_today' => 0,
                'new_this_week' => 0,
                'inactive_users' => 0,
                'activity_rate' => 0
            ];
        }
    }

    /**
     * Obtiene actividad reciente
     */
    private function getRecentActivity()
    {
        try {
            // Simular actividad reciente (en un sistema real, esto vendría de logs)
            return [
                [
                    'user' => 'Juan Pérez',
                    'action' => 'Inició sesión',
                    'time' => date('Y-m-d H:i:s', strtotime('-5 minutes')),
                    'type' => 'login'
                ],
                [
                    'user' => 'María García',
                    'action' => 'Actualizó su perfil',
                    'time' => date('Y-m-d H:i:s', strtotime('-15 minutes')),
                    'type' => 'update'
                ],
                [
                    'user' => 'Carlos López',
                    'action' => 'Creó un nuevo proyecto',
                    'time' => date('Y-m-d H:i:s', strtotime('-30 minutes')),
                    'type' => 'create'
                ],
                [
                    'user' => 'Ana Martínez',
                    'action' => 'Comentó en un issue',
                    'time' => date('Y-m-d H:i:s', strtotime('-1 hour')),
                    'type' => 'comment'
                ]
            ];
        } catch (Exception $e) {
            error_log("Error getting recent activity: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene usuarios más activos
     */
    private function getMostActiveUsers()
    {
        try {
            // Simular usuarios más activos (en un sistema real, esto vendría de logs)
            return [
                [
                    'user' => 'Juan Pérez',
                    'login_count' => 45,
                    'last_activity' => date('Y-m-d H:i:s', strtotime('-5 minutes')),
                    'role' => 'Administrador'
                ],
                [
                    'user' => 'María García',
                    'login_count' => 38,
                    'last_activity' => date('Y-m-d H:i:s', strtotime('-15 minutes')),
                    'role' => 'Moderador'
                ],
                [
                    'user' => 'Carlos López',
                    'login_count' => 32,
                    'last_activity' => date('Y-m-d H:i:s', strtotime('-30 minutes')),
                    'role' => 'Usuario'
                ],
                [
                    'user' => 'Ana Martínez',
                    'login_count' => 28,
                    'last_activity' => date('Y-m-d H:i:s', strtotime('-1 hour')),
                    'role' => 'Editor'
                ]
            ];
        } catch (Exception $e) {
            error_log("Error getting most active users: " . $e->getMessage());
            return [];
        }
    }
}
