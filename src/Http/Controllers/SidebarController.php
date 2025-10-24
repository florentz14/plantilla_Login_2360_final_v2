<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\SidebarMenu;
use App\Models\SidebarMenuPermiso;
use App\Models\Permiso;
use App\Services\SidebarCacheService;
use Exception;

/**
 * Sidebar Controller
 * 
 * Maneja la gestión administrativa del menú del sidebar:
 * - CRUD de menús y submenús
 * - Gestión de permisos
 * - Reordenamiento
 * - Configuración de visibilidad
 * 
 * @version 1.0.0
 * @author Florentino Baez
 */
class SidebarController extends Controller
{
    protected $sidebarMenu;
    protected $sidebarMenuPermiso;
    protected $permiso;
    protected $cacheService;

    public function __construct()
    {
        $this->sidebarMenu = new SidebarMenu();
        $this->sidebarMenuPermiso = new SidebarMenuPermiso();
        $this->permiso = new Permiso();
        $this->cacheService = new SidebarCacheService();
    }

    /**
     * Muestra la página principal de gestión del sidebar
     */
    public function index()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->userRole();

            // Verificar permisos de administración
            if (!$this->canManageSidebar($userRole)) {
                return $this->redirectWithError('Acceso denegado', '/dashboard');
            }

            // Obtener menús con estructura jerárquica (con caché)
            $menus = $this->cacheService->getMenusForUser();
            
            // Obtener estadísticas (con caché)
            $stats = $this->cacheService->getStats();

            // Obtener todos los permisos disponibles para asignar (con caché)
            $availablePermissions = $this->cacheService->getAvailablePermissions();

            return $this->view('pages/issues/sidebar/index', compact(
                'menus', 'stats', 'availablePermissions'
            ));

        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra el formulario para crear un nuevo menú
     */
    public function create()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->userRole();

            if (!$this->canManageSidebar($userRole)) {
                return $this->redirectWithError('Acceso denegado', '/admin/sidebar');
            }

            // Obtener menús principales para seleccionar como padre
            $parentMenus = $this->sidebarMenu->getMainMenus();
            
            // Obtener permisos disponibles
            $permissions = $this->permiso->getAll();

            return $this->view('pages/issues/sidebar/create', compact(
                'parentMenus', 'permissions'
            ));

        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Almacena un nuevo menú
     */
    public function store()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->userRole();

            if (!$this->canManageSidebar($userRole)) {
                return $this->redirectWithError('Acceso denegado', '/admin/sidebar');
            }

            // Validar datos
            $data = $this->validateMenuData($this->input());

            // Crear el menú
            $menuId = $this->sidebarMenu->create($data);

            if (!$menuId) {
                throw new Exception('Error al crear el menú');
            }

            // Asignar permisos si se proporcionaron
            if (!empty($data['permissions'])) {
                $this->sidebarMenu->assignPermissionsByCodes($menuId, $data['permissions']);
            }

            // Invalidar caché
            $this->cacheService->invalidateMenuCache();

            $this->setFlashMessage('success', 'Menú creado exitosamente');
            return $this->redirect('/admin/sidebar');

        } catch (Exception $e) {
            $this->setFlashMessage('error', $e->getMessage());
            return $this->redirect('/admin/sidebar/create');
        }
    }

    /**
     * Muestra el formulario para editar un menú
     */
    public function edit(int $id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->userRole();

            if (!$this->canManageSidebar($userRole)) {
                return $this->redirectWithError('Acceso denegado', '/admin/sidebar');
            }

            // Obtener el menú
            $menu = $this->sidebarMenu->getById($id);
            
            if (!$menu) {
                throw new Exception('Menú no encontrado');
            }

            // Obtener menús principales para seleccionar como padre (excluyendo el actual)
            $parentMenus = array_filter(
                $this->sidebarMenu->getMainMenus(),
                fn($m) => $m['id'] != $id
            );
            
            // Obtener permisos del menú
            $menuPermissions = $this->sidebarMenu->getMenuPermissionCodes($id);
            
            // Obtener todos los permisos disponibles
            $permissions = $this->permiso->getAll();

            return $this->view('pages/issues/sidebar/edit', compact(
                'menu', 'parentMenus', 'menuPermissions', 'permissions'
            ));

        } catch (Exception $e) {
            $this->setFlashMessage('error', $e->getMessage());
            return $this->redirect('/admin/sidebar');
        }
    }

    /**
     * Actualiza un menú existente
     */
    public function update(int $id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->userRole();

            if (!$this->canManageSidebar($userRole)) {
                return $this->redirectWithError('Acceso denegado', '/admin/sidebar');
            }

            // Verificar que el menú existe
            $menu = $this->sidebarMenu->getById($id);
            if (!$menu) {
                throw new Exception('Menú no encontrado');
            }

            // Validar datos
            $data = $this->validateMenuData($this->input(), $id);

            // Actualizar el menú
            $updated = $this->sidebarMenu->update($id, $data);

            if (!$updated) {
                throw new Exception('Error al actualizar el menú');
            }

            // Actualizar permisos si se proporcionaron
            if (isset($data['permissions'])) {
                $this->sidebarMenu->assignPermissionsByCodes($id, $data['permissions']);
            }

            // Invalidar caché
            $this->cacheService->invalidateMenuCache();

            $this->setFlashMessage('success', 'Menú actualizado exitosamente');
            return $this->redirect('/admin/sidebar');

        } catch (Exception $e) {
            $this->setFlashMessage('error', $e->getMessage());
            return $this->redirect("/admin/sidebar/{$id}/edit");
        }
    }

    /**
     * Elimina un menú
     */
    public function destroy(int $id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->userRole();

            if (!$this->canManageSidebar($userRole)) {
                return $this->redirectWithError('Acceso denegado', '/admin/sidebar');
            }

            // Verificar que el menú existe
            $menu = $this->sidebarMenu->getById($id);
            if (!$menu) {
                throw new Exception('Menú no encontrado');
            }

            // Eliminar el menú (esto también eliminará submenús y permisos por CASCADE)
            $deleted = $this->sidebarMenu->delete($id);

            if (!$deleted) {
                throw new Exception('Error al eliminar el menú');
            }

            // Invalidar caché
            $this->cacheService->invalidateMenuCache();

            $this->setFlashMessage('success', 'Menú eliminado exitosamente');
            return $this->redirect('/admin/sidebar');

        } catch (Exception $e) {
            $this->setFlashMessage('error', $e->getMessage());
            return $this->redirect('/admin/sidebar');
        }
    }

    /**
     * Reordena los menús
     */
    public function reorder()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->userRole();

            if (!$this->canManageSidebar($userRole)) {
                return $this->jsonError('Acceso denegado', 403);
            }

            $menuOrders = $this->input('menu_orders', []);

            if (empty($menuOrders)) {
                throw new Exception('No se proporcionaron órdenes de menús');
            }

            $reordered = $this->sidebarMenu->reorder($menuOrders);

            if (!$reordered) {
                throw new Exception('Error al reordenar los menús');
            }

            $this->jsonSuccess(['message' => 'Menús reordenados exitosamente']);

        } catch (Exception $e) {
            $this->jsonError($e->getMessage(), 500);
        }
    }

    /**
     * Cambia el estado de visibilidad de un menú
     */
    public function toggleVisibility(int $id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->userRole();

            if (!$this->canManageSidebar($userRole)) {
                return $this->jsonError('Acceso denegado', 403);
            }

            $menu = $this->sidebarMenu->getById($id);
            if (!$menu) {
                throw new Exception('Menú no encontrado');
            }

            $newVisibility = $menu['is_visible'] ? 0 : 1;
            $updated = $this->sidebarMenu->update($id, ['is_visible' => $newVisibility]);

            if (!$updated) {
                throw new Exception('Error al cambiar la visibilidad del menú');
            }

            $status = $newVisibility ? 'visible' : 'oculto';
            $this->jsonSuccess(['message' => "Menú {$status} exitosamente", 'is_visible' => $newVisibility]);

        } catch (Exception $e) {
            $this->jsonError($e->getMessage(), 500);
        }
    }

    /**
     * Cambia el estado activo de un menú
     */
    public function toggleActive(int $id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->userRole();

            if (!$this->canManageSidebar($userRole)) {
                return $this->jsonError('Acceso denegado', 403);
            }

            $menu = $this->sidebarMenu->getById($id);
            if (!$menu) {
                throw new Exception('Menú no encontrado');
            }

            $newActive = $menu['is_active'] ? 0 : 1;
            $updated = $this->sidebarMenu->update($id, ['is_active' => $newActive]);

            if (!$updated) {
                throw new Exception('Error al cambiar el estado del menú');
            }

            $status = $newActive ? 'activado' : 'desactivado';
            $this->jsonSuccess(['message' => "Menú {$status} exitosamente", 'is_active' => $newActive]);

        } catch (Exception $e) {
            $this->jsonError($e->getMessage(), 500);
        }
    }

    /**
     * Obtiene los permisos de un menú específico (AJAX)
     */
    public function getMenuPermissions(int $id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->userRole();

            if (!$this->canManageSidebar($userRole)) {
                return $this->jsonError('Acceso denegado', 403);
            }

            $permissions = $this->sidebarMenu->getMenuPermissions($id);
            $this->jsonSuccess($permissions);

        } catch (Exception $e) {
            $this->jsonError($e->getMessage(), 500);
        }
    }

    /**
     * Asigna permisos a un menú (AJAX)
     */
    public function assignPermissions(int $id)
    {
        try {
            $userId = $this->userId();
            $userRole = $this->userRole();

            if (!$this->canManageSidebar($userRole)) {
                return $this->jsonError('Acceso denegado', 403);
            }

            $permissionCodes = $this->input('permissions', []);
            
            $assigned = $this->sidebarMenu->assignPermissionsByCodes($id, $permissionCodes);

            if (!$assigned) {
                throw new Exception('Error al asignar permisos');
            }

            $this->jsonSuccess(['message' => 'Permisos asignados exitosamente']);

        } catch (Exception $e) {
            $this->jsonError($e->getMessage(), 500);
        }
    }

    /**
     * Obtiene estadísticas del sidebar
     */
    private function getSidebarStats(): array
    {
        $menuStats = $this->sidebarMenu->getStats();
        $permissionStats = $this->sidebarMenuPermiso->getStats();
        
        return array_merge($menuStats, $permissionStats);
    }

    /**
     * Valida los datos del menú
     */
    private function validateMenuData(array $data, int $excludeId = null): array
    {
        $errors = [];

        // Validar campos requeridos
        if (empty($data['title'])) {
            $errors[] = 'El título es requerido';
        }

        if (empty($data['menu_id'])) {
            $errors[] = 'El ID del menú es requerido';
        } elseif ($this->isDuplicateMenuId($data['menu_id'], $excludeId)) {
            $errors[] = 'El ID del menú ya existe';
        }

        // Validar URL si se proporciona
        if (!empty($data['url']) && !filter_var($data['url'], FILTER_VALIDATE_URL) && !str_starts_with($data['url'], '/')) {
            $errors[] = 'La URL debe ser válida o comenzar con /';
        }

        // Validar orden
        if (isset($data['order']) && (!is_numeric($data['order']) || $data['order'] < 0)) {
            $errors[] = 'El orden debe ser un número positivo';
        }

        if (!empty($errors)) {
            throw new Exception(implode(', ', $errors));
        }

        // Limpiar y formatear datos
        return [
            'parent_id' => !empty($data['parent_id']) ? (int)$data['parent_id'] : null,
            'menu_id' => trim($data['menu_id']),
            'title' => trim($data['title']),
            'icon' => !empty($data['icon']) ? trim($data['icon']) : null,
            'url' => !empty($data['url']) ? trim($data['url']) : null,
            'badge' => !empty($data['badge']) ? trim($data['badge']) : null,
            'badge_color' => !empty($data['badge_color']) ? trim($data['badge_color']) : 'primary',
            'order' => !empty($data['order']) ? (int)$data['order'] : 0,
            'is_active' => isset($data['is_active']) ? (int)$data['is_active'] : 1,
            'is_visible' => isset($data['is_visible']) ? (int)$data['is_visible'] : 1,
            'target' => !empty($data['target']) ? trim($data['target']) : '_self',
            'description' => !empty($data['description']) ? trim($data['description']) : null,
            'permissions' => $data['permissions'] ?? []
        ];
    }

    /**
     * Verifica si el ID del menú ya existe
     */
    private function isDuplicateMenuId(string $menuId, int $excludeId = null): bool
    {
        $existingMenu = $this->sidebarMenu->getByMenuId($menuId);
        
        if (!$existingMenu) {
            return false;
        }

        return $excludeId ? $existingMenu['id'] != $excludeId : true;
    }

    /**
     * Verifica si el usuario puede gestionar el sidebar
     */
    private function canManageSidebar(string $userRole): bool
    {
        return in_array($userRole, ['administrador', 'super_admin']);
    }
}
