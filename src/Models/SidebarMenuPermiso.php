<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use App\Http\Core\Database;

/**
 * Modelo SidebarMenuPermiso
 * 
 * Maneja la tabla intermedia para la relación muchos a muchos
 * entre sidebar_menu y permisos
 * 
 * @version 1.0.0
 * @author Florentino Baez
 */
class SidebarMenuPermiso
{
    protected $db;
    protected string $table = 'sidebar_menu_permisos';
    
    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Obtiene todas las relaciones menú-permiso
     */
    public function getAll(): array
    {
        $sql = "SELECT smp.*, sm.title as menu_title, sm.menu_id, 
                       p.nombre as permiso_nombre, p.codigo as permiso_codigo
                FROM {$this->table} smp
                INNER JOIN sidebar_menu sm ON smp.sidebar_menu_id = sm.id
                INNER JOIN permisos p ON smp.permiso_id = p.id
                ORDER BY sm.title ASC, p.codigo ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene los permisos de un menú específico
     */
    public function getByMenuId(int $menuId): array
    {
        $sql = "SELECT smp.*, p.nombre as permiso_nombre, p.codigo as permiso_codigo,
                       p.modulo, p.categoria, p.tipo
                FROM {$this->table} smp
                INNER JOIN permisos p ON smp.permiso_id = p.id
                WHERE smp.sidebar_menu_id = ?
                ORDER BY p.codigo ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$menuId]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene los menús que tienen un permiso específico
     */
    public function getByPermissionId(int $permissionId): array
    {
        $sql = "SELECT smp.*, sm.title as menu_title, sm.menu_id, sm.url,
                       p.nombre as permiso_nombre, p.codigo as permiso_codigo
                FROM {$this->table} smp
                INNER JOIN sidebar_menu sm ON smp.sidebar_menu_id = sm.id
                INNER JOIN permisos p ON smp.permiso_id = p.id
                WHERE smp.permiso_id = ?
                ORDER BY sm.title ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$permissionId]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene los menús que tienen un permiso específico por código
     */
    public function getByPermissionCode(string $permissionCode): array
    {
        $sql = "SELECT smp.*, sm.title as menu_title, sm.menu_id, sm.url,
                       p.nombre as permiso_nombre, p.codigo as permiso_codigo
                FROM {$this->table} smp
                INNER JOIN sidebar_menu sm ON smp.sidebar_menu_id = sm.id
                INNER JOIN permisos p ON smp.permiso_id = p.id
                WHERE p.codigo = ?
                ORDER BY sm.title ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$permissionCode]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Crea una nueva relación menú-permiso
     */
    public function create(int $menuId, int $permissionId, int $createdBy = null): int
    {
        $sql = "INSERT INTO {$this->table} (sidebar_menu_id, permiso_id, created_by) 
                VALUES (?, ?, ?)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$menuId, $permissionId, $createdBy]);
        
        return $this->db->lastInsertId();
    }

    /**
     * Crea una relación menú-permiso por código de permiso
     */
    public function createByPermissionCode(int $menuId, string $permissionCode, int $createdBy = null): bool
    {
        // Obtener ID del permiso
        $permisoModel = new Permiso();
        $permission = $permisoModel->getByCode($permissionCode);
        
        if (!$permission) {
            return false;
        }
        
        try {
            $this->create($menuId, $permission['id'], $createdBy);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Elimina una relación específica
     */
    public function delete(int $menuId, int $permissionId): bool
    {
        $sql = "DELETE FROM {$this->table} 
                WHERE sidebar_menu_id = ? AND permiso_id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$menuId, $permissionId]);
    }

    /**
     * Elimina una relación por código de permiso
     */
    public function deleteByPermissionCode(int $menuId, string $permissionCode): bool
    {
        // Obtener ID del permiso
        $permisoModel = new Permiso();
        $permission = $permisoModel->getByCode($permissionCode);
        
        if (!$permission) {
            return false;
        }
        
        return $this->delete($menuId, $permission['id']);
    }

    /**
     * Elimina todas las relaciones de un menú
     */
    public function deleteByMenuId(int $menuId): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE sidebar_menu_id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$menuId]);
    }

    /**
     * Elimina todas las relaciones de un permiso
     */
    public function deleteByPermissionId(int $permissionId): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE permiso_id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$permissionId]);
    }

    /**
     * Verifica si existe una relación específica
     */
    public function exists(int $menuId, int $permissionId): bool
    {
        $sql = "SELECT COUNT(*) as count 
                FROM {$this->table} 
                WHERE sidebar_menu_id = ? AND permiso_id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$menuId, $permissionId]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return ($result['count'] ?? 0) > 0;
    }

    /**
     * Verifica si existe una relación por código de permiso
     */
    public function existsByPermissionCode(int $menuId, string $permissionCode): bool
    {
        $sql = "SELECT COUNT(*) as count 
                FROM {$this->table} smp
                INNER JOIN permisos p ON smp.permiso_id = p.id
                WHERE smp.sidebar_menu_id = ? AND p.codigo = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$menuId, $permissionCode]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return ($result['count'] ?? 0) > 0;
    }

    /**
     * Sincroniza los permisos de un menú
     */
    public function syncPermissions(int $menuId, array $permissionIds, int $createdBy = null): bool
    {
        $this->db->beginTransaction();
        
        try {
            // Eliminar permisos existentes
            $this->deleteByMenuId($menuId);
            
            // Insertar nuevos permisos
            if (!empty($permissionIds)) {
                $sql = "INSERT INTO {$this->table} (sidebar_menu_id, permiso_id, created_by) 
                        VALUES (?, ?, ?)";
                $stmt = $this->db->prepare($sql);
                
                foreach ($permissionIds as $permissionId) {
                    $stmt->execute([$menuId, $permissionId, $createdBy]);
                }
            }
            
            $this->db->commit();
            return true;
            
        } catch (Exception $e) {
            $this->db->rollback();
            return false;
        }
    }

    /**
     * Sincroniza los permisos de un menú por códigos
     */
    public function syncPermissionsByCodes(int $menuId, array $permissionCodes, int $createdBy = null): bool
    {
        // Convertir códigos a IDs
        $permissionIds = [];
        
        if (!empty($permissionCodes)) {
            $permisoModel = new Permiso();
            foreach ($permissionCodes as $code) {
                $permission = $permisoModel->getByCode($code);
                if ($permission) {
                    $permissionIds[] = $permission['id'];
                }
            }
        }
        
        return $this->syncPermissions($menuId, $permissionIds, $createdBy);
    }

    /**
     * Obtiene estadísticas de las relaciones
     */
    public function getStats(): array
    {
        $sql = "SELECT 
                    COUNT(*) as total_relations,
                    COUNT(DISTINCT sidebar_menu_id) as menus_with_permissions,
                    COUNT(DISTINCT permiso_id) as permissions_used,
                    AVG(menu_permission_count) as avg_permissions_per_menu
                FROM (
                    SELECT sidebar_menu_id, COUNT(*) as menu_permission_count
                    FROM {$this->table}
                    GROUP BY sidebar_menu_id
                ) as menu_stats";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene los permisos más utilizados
     */
    public function getMostUsedPermissions(int $limit = 10): array
    {
        $sql = "SELECT p.codigo, p.nombre, COUNT(*) as usage_count
                FROM {$this->table} smp
                INNER JOIN permisos p ON smp.permiso_id = p.id
                GROUP BY p.id, p.codigo, p.nombre
                ORDER BY usage_count DESC
                LIMIT ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$limit]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene los menús con más permisos
     */
    public function getMenusWithMostPermissions(int $limit = 10): array
    {
        $sql = "SELECT sm.title, sm.menu_id, COUNT(*) as permission_count
                FROM {$this->table} smp
                INNER JOIN sidebar_menu sm ON smp.sidebar_menu_id = sm.id
                GROUP BY sm.id, sm.title, sm.menu_id
                ORDER BY permission_count DESC
                LIMIT ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$limit]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene relaciones por rango de fechas
     */
    public function getByDateRange(string $startDate, string $endDate): array
    {
        $sql = "SELECT smp.*, sm.title as menu_title, p.codigo as permiso_codigo
                FROM {$this->table} smp
                INNER JOIN sidebar_menu sm ON smp.sidebar_menu_id = sm.id
                INNER JOIN permisos p ON smp.permiso_id = p.id
                WHERE DATE(smp.created_at) BETWEEN ? AND ?
                ORDER BY smp.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$startDate, $endDate]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene relaciones creadas por un usuario específico
     */
    public function getByCreatedBy(int $createdBy): array
    {
        $sql = "SELECT smp.*, sm.title as menu_title, p.codigo as permiso_codigo
                FROM {$this->table} smp
                INNER JOIN sidebar_menu sm ON smp.sidebar_menu_id = sm.id
                INNER JOIN permisos p ON smp.permiso_id = p.id
                WHERE smp.created_by = ?
                ORDER BY smp.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$createdBy]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
