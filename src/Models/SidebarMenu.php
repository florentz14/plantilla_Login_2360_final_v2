<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use App\Http\Core\Database;

/**
 * Modelo SidebarMenu
 * 
 * Maneja las operaciones relacionadas con la gestión
 * dinámica del menú del sidebar desde la base de datos
 * 
 * @version 1.0.0
 * @author Florentino Baez
 */
class SidebarMenu
{
    protected $db;
    protected string $table = 'sidebar_menu';
    
    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Obtiene todos los menús principales (sin padre)
     */
    public function getMainMenus(): array
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE parent_id IS NULL 
                AND is_active = 1 
                AND is_visible = 1 
                ORDER BY `order` ASC, title ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene todos los submenús de un menú principal
     */
    public function getSubmenus(int $parentId): array
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE parent_id = ? 
                AND is_active = 1 
                AND is_visible = 1 
                ORDER BY `order` ASC, title ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$parentId]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene un menú por su ID
     */
    public function getById(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    /**
     * Obtiene un menú por su menu_id
     */
    public function getByMenuId(string $menuId): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE menu_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$menuId]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    /**
     * Obtiene todos los menús con estructura jerárquica
     */
    public function getHierarchicalMenu(): array
    {
        $mainMenus = $this->getMainMenus();
        
        foreach ($mainMenus as &$menu) {
            $menu['submenus'] = $this->getSubmenus($menu['id']);
            
            // Agregar permisos a cada menú
            $menu['permissions'] = $this->getMenuPermissions($menu['id']);
            
            // Agregar permisos a cada submenú
            foreach ($menu['submenus'] as &$submenu) {
                $submenu['permissions'] = $this->getMenuPermissions($submenu['id']);
            }
        }
        
        return $mainMenus;
    }

    /**
     * Obtiene los permisos de un menú específico
     */
    public function getMenuPermissions(int $menuId): array
    {
        $sql = "SELECT p.codigo, p.nombre, p.modulo, p.categoria, p.tipo 
                FROM permisos p 
                INNER JOIN sidebar_menu_permisos smp ON p.id = smp.permiso_id 
                WHERE smp.sidebar_menu_id = ? 
                ORDER BY p.codigo ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$menuId]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene los códigos de permisos de un menú (para verificación rápida)
     */
    public function getMenuPermissionCodes(int $menuId): array
    {
        $sql = "SELECT p.codigo 
                FROM permisos p 
                INNER JOIN sidebar_menu_permisos smp ON p.id = smp.permiso_id 
                WHERE smp.sidebar_menu_id = ? 
                ORDER BY p.codigo ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$menuId]);
        
        return array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'codigo');
    }

    /**
     * Crea un nuevo menú
     */
    public function create(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (
            parent_id, menu_id, title, icon, url, badge, badge_color, 
            `order`, is_active, is_visible, target, description
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['parent_id'] ?? null,
            $data['menu_id'],
            $data['title'],
            $data['icon'] ?? null,
            $data['url'] ?? null,
            $data['badge'] ?? null,
            $data['badge_color'] ?? 'primary',
            $data['order'] ?? 0,
            $data['is_active'] ?? 1,
            $data['is_visible'] ?? 1,
            $data['target'] ?? '_self',
            $data['description'] ?? null
        ]);
        
        return $this->db->lastInsertId();
    }

    /**
     * Actualiza un menú existente
     */
    public function update(int $id, array $data): bool
    {
        $fields = [];
        $values = [];
        
        $allowedFields = [
            'parent_id', 'menu_id', 'title', 'icon', 'url', 'badge', 
            'badge_color', 'order', 'is_active', 'is_visible', 'target', 'description'
        ];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $fields[] = "{$field} = ?";
                $values[] = $data[$field];
            }
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $values[] = $id;
        
        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }

    /**
     * Elimina un menú y todos sus submenús
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = ? OR parent_id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id, $id]);
    }

    /**
     * Asigna permisos a un menú
     */
    public function assignPermissions(int $menuId, array $permissionIds): bool
    {
        // Primero eliminar permisos existentes
        $this->removeAllPermissions($menuId);
        
        if (empty($permissionIds)) {
            return true;
        }
        
        // Insertar nuevos permisos
        $sql = "INSERT INTO sidebar_menu_permisos (sidebar_menu_id, permiso_id) VALUES (?, ?)";
        $stmt = $this->db->prepare($sql);
        
        foreach ($permissionIds as $permissionId) {
            $stmt->execute([$menuId, $permissionId]);
        }
        
        return true;
    }

    /**
     * Asigna permisos a un menú por códigos de permisos
     */
    public function assignPermissionsByCodes(int $menuId, array $permissionCodes): bool
    {
        // Obtener IDs de permisos por códigos
        $sql = "SELECT id FROM permisos WHERE codigo IN (" . 
               str_repeat('?,', count($permissionCodes) - 1) . "?)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($permissionCodes);
        
        $permissionIds = array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'id');
        
        return $this->assignPermissions($menuId, $permissionIds);
    }

    /**
     * Elimina todos los permisos de un menú
     */
    public function removeAllPermissions(int $menuId): bool
    {
        $sql = "DELETE FROM sidebar_menu_permisos WHERE sidebar_menu_id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$menuId]);
    }

    /**
     * Elimina un permiso específico de un menú
     */
    public function removePermission(int $menuId, int $permissionId): bool
    {
        $sql = "DELETE FROM sidebar_menu_permisos 
                WHERE sidebar_menu_id = ? AND permiso_id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$menuId, $permissionId]);
    }

    /**
     * Verifica si un menú tiene un permiso específico
     */
    public function hasPermission(int $menuId, string $permissionCode): bool
    {
        $sql = "SELECT COUNT(*) as count 
                FROM sidebar_menu_permisos smp 
                INNER JOIN permisos p ON smp.permiso_id = p.id 
                WHERE smp.sidebar_menu_id = ? AND p.codigo = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$menuId, $permissionCode]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return ($result['count'] ?? 0) > 0;
    }

    /**
     * Obtiene menús filtrados por permisos del usuario
     */
    public function getMenusForUser(array $userPermissionCodes): array
    {
        if (empty($userPermissionCodes)) {
            return [];
        }
        
        $placeholders = str_repeat('?,', count($userPermissionCodes) - 1) . '?';
        
        $sql = "SELECT DISTINCT sm.*, 
                       GROUP_CONCAT(DISTINCT p.codigo ORDER BY p.codigo SEPARATOR ',') as permisos_codigos
                FROM {$this->table} sm
                LEFT JOIN sidebar_menu_permisos smp ON sm.id = smp.sidebar_menu_id
                LEFT JOIN permisos p ON smp.permiso_id = p.id
                WHERE sm.is_active = 1 AND sm.is_visible = 1
                AND (p.codigo IS NULL OR p.codigo IN ($placeholders))
                GROUP BY sm.id
                ORDER BY sm.parent_id IS NULL DESC, sm.order ASC, sm.title ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($userPermissionCodes);
        
        $menus = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Procesar para estructura jerárquica
        return $this->buildHierarchicalStructure($menus);
    }

    /**
     * Construye estructura jerárquica a partir de array plano
     */
    private function buildHierarchicalStructure(array $menus): array
    {
        $mainMenus = [];
        $submenus = [];
        
        // Separar menús principales de submenús
        foreach ($menus as $menu) {
            if ($menu['parent_id'] === null) {
                $mainMenus[$menu['id']] = $menu;
                $mainMenus[$menu['id']]['submenus'] = [];
            } else {
                $submenus[$menu['parent_id']][] = $menu;
            }
        }
        
        // Asignar submenús a sus padres
        foreach ($submenus as $parentId => $children) {
            if (isset($mainMenus[$parentId])) {
                $mainMenus[$parentId]['submenus'] = $children;
            }
        }
        
        return array_values($mainMenus);
    }

    /**
     * Obtiene estadísticas del menú
     */
    public function getStats(): array
    {
        $sql = "SELECT 
                    COUNT(*) as total_menus,
                    COUNT(CASE WHEN parent_id IS NULL THEN 1 END) as main_menus,
                    COUNT(CASE WHEN parent_id IS NOT NULL THEN 1 END) as submenus,
                    COUNT(CASE WHEN is_active = 1 THEN 1 END) as active_menus,
                    COUNT(CASE WHEN is_visible = 1 THEN 1 END) as visible_menus
                FROM {$this->table}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Reordena los menús
     */
    public function reorder(array $menuOrders): bool
    {
        $sql = "UPDATE {$this->table} SET `order` = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        
        $this->db->beginTransaction();
        
        try {
            foreach ($menuOrders as $menuId => $order) {
                $stmt->execute([$order, $menuId]);
            }
            
            $this->db->commit();
            return true;
            
        } catch (Exception $e) {
            $this->db->rollback();
            return false;
        }
    }
}
