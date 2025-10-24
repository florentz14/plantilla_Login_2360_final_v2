<?php
/**
 * Ejemplo de implementación del breadcrumb dinámico en roles/index.php
 * Este archivo muestra cómo integrar el breadcrumb en una vista existente
 */

// Configuración del breadcrumb para la vista de roles
$breadcrumbConfig = [
    'items' => [
        ['label' => 'Dashboard', 'href' => '/dashboard', 'isCurrent' => false],
        ['label' => 'Administración', 'href' => '/admin', 'isCurrent' => false],
        ['label' => 'Roles', 'href' => '/roles', 'isCurrent' => true]
    ],
    'maxItems' => 5,
    'separator' => 'chevron',
    'animation' => true
];
?>

<!-- Script para configurar el breadcrumb dinámicamente -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Configuración del breadcrumb para esta vista
    const breadcrumbConfig = <?= json_encode($breadcrumbConfig) ?>;
    
    // Aplicar configuración cuando Alpine.js esté listo
    document.addEventListener('alpine:init', () => {
        // Registrar el breadcrumb con la configuración específica
        Alpine.data('breadcrumb', () => window.breadcrumb(breadcrumbConfig));
        
        console.log('🍞 Breadcrumb configurado para roles/index:', breadcrumbConfig);
    });
    
    // Ejemplo de actualización dinámica del breadcrumb
    // Esto se puede usar cuando se navega a subsecciones
    window.updateRolesBreadcrumb = function(action, itemName = '') {
        const breadcrumbComponent = document.querySelector('[x-data="breadcrumb"]')?._x_dataStack?.[0];
        
        if (!breadcrumbComponent) {
            console.warn('Breadcrumb component not found');
            return;
        }
        
        let newItems = [
            { label: 'Dashboard', href: '/dashboard', isCurrent: false },
            { label: 'Administración', href: '/admin', isCurrent: false },
            { label: 'Roles', href: '/roles', isCurrent: false }
        ];
        
        switch (action) {
            case 'create':
                newItems.push({ label: 'Crear Rol', href: '/roles/create', isCurrent: true });
                break;
            case 'edit':
                newItems.push({ label: `Editar ${itemName}`, href: `/roles/edit/${itemName}`, isCurrent: true });
                break;
            case 'view':
                newItems.push({ label: `Ver ${itemName}`, href: `/roles/view/${itemName}`, isCurrent: true });
                break;
            default:
                newItems.push({ label: 'Roles', href: '/roles', isCurrent: true });
        }
        
        breadcrumbComponent.updateBreadcrumbs(newItems);
        console.log('🔄 Breadcrumb actualizado:', newItems);
    };
    
    // Ejemplo de uso:
    // window.updateRolesBreadcrumb('create');
    // window.updateRolesBreadcrumb('edit', 'Administrador');
    // window.updateRolesBreadcrumb('view', 'Usuario');
});
</script>

<!-- 
INSTRUCCIONES DE USO:

1. Copia este script al inicio de tu vista roles/index.php
2. Modifica la configuración según tus necesidades
3. Usa las funciones helper para actualizar dinámicamente:

   // Para crear un nuevo rol
   window.updateRolesBreadcrumb('create');
   
   // Para editar un rol específico
   window.updateRolesBreadcrumb('edit', 'Nombre del Rol');
   
   // Para ver un rol específico
   window.updateRolesBreadcrumb('view', 'Nombre del Rol');

4. El breadcrumb se actualizará automáticamente en el layout principal
-->
