<?php
/**
 * Ejemplo de uso del Breadcrumb Dinámico
 * Este archivo muestra cómo configurar breadcrumbs en diferentes vistas
 */

// Ejemplo 1: Breadcrumb para Roles
$rolesBreadcrumb = [
    'items' => [
        ['label' => 'Dashboard', 'href' => '/dashboard', 'isCurrent' => false],
        ['label' => 'Administración', 'href' => '/admin', 'isCurrent' => false],
        ['label' => 'Roles', 'href' => '/roles', 'isCurrent' => true]
    ],
    'maxItems' => 5,
    'separator' => 'chevron',
    'animation' => true
];

// Ejemplo 2: Breadcrumb para Usuarios
$usersBreadcrumb = [
    'items' => [
        ['label' => 'Dashboard', 'href' => '/dashboard', 'isCurrent' => false],
        ['label' => 'Administración', 'href' => '/admin', 'isCurrent' => false],
        ['label' => 'Usuarios', 'href' => '/users', 'isCurrent' => true]
    ],
    'maxItems' => 5,
    'separator' => 'chevron',
    'animation' => true
];

// Ejemplo 3: Breadcrumb para crear un nuevo rol
$createRoleBreadcrumb = [
    'items' => [
        ['label' => 'Dashboard', 'href' => '/dashboard', 'isCurrent' => false],
        ['label' => 'Administración', 'href' => '/admin', 'isCurrent' => false],
        ['label' => 'Roles', 'href' => '/roles', 'isCurrent' => false],
        ['label' => 'Crear Rol', 'href' => '/roles/create', 'isCurrent' => true]
    ],
    'maxItems' => 5,
    'separator' => 'chevron',
    'animation' => true
];
?>

<!-- 
INSTRUCCIONES DE USO:

1. En cada vista, define la configuración del breadcrumb:
   <script>
   document.addEventListener('DOMContentLoaded', function() {
       // Configurar breadcrumb para esta vista
       const breadcrumbConfig = {
           items: [
               { label: 'Dashboard', href: '/dashboard', isCurrent: false },
               { label: 'Roles', href: '/roles', isCurrent: true }
           ],
           maxItems: 5,
           separator: 'chevron',
           animation: true
       };
       
       // Aplicar configuración cuando el componente esté listo
       document.addEventListener('alpine:init', () => {
           Alpine.data('breadcrumb', () => window.breadcrumb(breadcrumbConfig));
       });
   });
   </script>

2. O usar JavaScript para actualizar dinámicamente:
   <script>
   // Actualizar breadcrumb desde JavaScript
   const breadcrumbComponent = document.querySelector('[x-data="breadcrumb"]')._x_dataStack[0];
   breadcrumbComponent.updateBreadcrumbs([
       { label: 'Dashboard', href: '/dashboard', isCurrent: false },
       { label: 'Nueva Sección', href: '/nueva-seccion', isCurrent: true }
   ]);
   </script>

3. Para breadcrumbs con muchos elementos (ellipsis automático):
   const longBreadcrumb = {
       items: [
           { label: 'Home', href: '/', isCurrent: false },
           { label: 'Admin', href: '/admin', isCurrent: false },
           { label: 'Users', href: '/admin/users', isCurrent: false },
           { label: 'Profile', href: '/admin/users/profile', isCurrent: false },
           { label: 'Settings', href: '/admin/users/profile/settings', isCurrent: false },
           { label: 'Security', href: '/admin/users/profile/settings/security', isCurrent: true }
       ],
       maxItems: 4, // Mostrará: Home > Admin > ... > Security
       separator: 'chevron',
       animation: true
   };
-->
