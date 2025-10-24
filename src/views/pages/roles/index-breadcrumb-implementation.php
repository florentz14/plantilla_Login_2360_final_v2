<?php
/**
 * Implementación del breadcrumb dinámico en roles/index.php
 * Este archivo muestra cómo integrar el breadcrumb mejorado
 */

// Configuración del breadcrumb para la vista de roles
$breadcrumbConfig = [
    'items' => [
        [
            'label' => 'Dashboard', 
            'href' => '/dashboard', 
            'icon' => 'bi-house',
            'isCurrent' => false
        ],
        [
            'label' => 'Issues', 
            'href' => '/issues', 
            'icon' => 'bi-gear',
            'isCurrent' => false
        ],
        [
            'label' => 'Roles', 
            'href' => '/roles', 
            'icon' => 'bi-shield-check',
            'isCurrent' => true
        ]
    ],
    'maxItems' => 5,
    'separator' => 'chevron',
    'animation' => true,
    'showIcons' => true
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
    
    // Funciones helper para navegación
    window.navigateToRoles = function() {
        const breadcrumbComponent = document.querySelector('[x-data="breadcrumb"]')?._x_dataStack?.[0];
        if (breadcrumbComponent) {
            const pathItems = breadcrumbComponent.generateFromPath('/roles', 'Roles');
            breadcrumbComponent.updateBreadcrumbs(pathItems);
        }
    };
    
    window.navigateToCreateRole = function() {
        const breadcrumbComponent = document.querySelector('[x-data="breadcrumb"]')?._x_dataStack?.[0];
        if (breadcrumbComponent) {
            const pathItems = breadcrumbComponent.generateFromPath('/roles/create', 'Crear Rol');
            breadcrumbComponent.updateBreadcrumbs(pathItems);
        }
    };
    
    window.navigateToEditRole = function(roleName) {
        const breadcrumbComponent = document.querySelector('[x-data="breadcrumb"]')?._x_dataStack?.[0];
        if (breadcrumbComponent) {
            const pathItems = breadcrumbComponent.generateFromPath('/roles/edit', `Editar ${roleName}`);
            breadcrumbComponent.updateBreadcrumbs(pathItems);
        }
    };
    
    window.navigateToViewRole = function(roleName) {
        const breadcrumbComponent = document.querySelector('[x-data="breadcrumb"]')?._x_dataStack?.[0];
        if (breadcrumbComponent) {
            const pathItems = breadcrumbComponent.generateFromPath('/roles/view', `Ver ${roleName}`);
            breadcrumbComponent.updateBreadcrumbs(pathItems);
        }
    };
    
    // Ejemplo de uso:
    // window.navigateToCreateRole();
    // window.navigateToEditRole('Administrador');
    // window.navigateToViewRole('Usuario');
});
</script>

<!-- 
INSTRUCCIONES DE USO:

1. Copia este script al inicio de tu vista roles/index.php
2. El breadcrumb se configurará automáticamente con iconos
3. Usa las funciones helper para navegación:

   // Para ir a crear rol
   window.navigateToCreateRole();
   
   // Para editar un rol específico
   window.navigateToEditRole('Nombre del Rol');
   
   // Para ver un rol específico
   window.navigateToViewRole('Nombre del Rol');

4. El breadcrumb mostrará:
   - Dashboard (con icono de casa)
   - Administración (con icono de engranaje)
   - Roles (con icono de escudo)
   - Y la página actual

5. Los enlaces son funcionales y navegarán a las rutas correspondientes
-->
