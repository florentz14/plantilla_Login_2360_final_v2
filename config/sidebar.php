<?php

return array (
  'sidebar_menu' => 
  array (
    0 => 
    array (
      'id' => 'dashboards',
      'title' => 'Dashboards',
      'icon' => 'bi-speedometer2',
      'url' => '#',
      'badge' => NULL,
      'permissions' => 
      array (
        0 => 'dashboard.view',
      ),
      'submenu' => 
      array (
        0 => 
        array (
          'title' => 'Principal',
          'icon' => 'bi-house-door',
          'url' => '/dashboard',
          'permissions' => 
          array (
            0 => 'dashboard.view',
          ),
        ),
        1 => 
        array (
          'title' => 'Overview',
          'icon' => 'bi-pie-chart',
          'url' => '/dashboard/overview',
          'permissions' => 
          array (
            0 => 'dashboard.view',
          ),
        ),
        2 => 
        array (
          'title' => 'Usuarios',
          'icon' => 'bi-people-fill',
          'url' => '/dashboard/users',
          'permissions' => 
          array (
            0 => 'dashboard.users.view',
          ),
        ),
        3 => 
        array (
          'title' => 'Issues',
          'icon' => 'bi-exclamation-triangle-fill',
          'url' => '/dashboard/issues',
          'permissions' => 
          array (
            0 => 'dashboard.issues.view',
          ),
        ),
        4 => 
        array (
          'title' => 'Blog',
          'icon' => 'bi-journal-text',
          'url' => '/dashboard/blog',
          'permissions' => 
          array (
            0 => 'dashboard.blog.view',
          ),
        ),
        5 => 
        array (
          'title' => 'Actividad',
          'icon' => 'bi-activity',
          'url' => '/dashboard/activity',
          'permissions' => 
          array (
            0 => 'dashboard.activity.view',
          ),
        ),
        6 => 
        array (
          'title' => 'Performance',
          'icon' => 'bi-graph-up',
          'url' => '/dashboard/performance',
          'permissions' => 
          array (
            0 => 'dashboard.performance.view',
          ),
        ),
        7 => 
        array (
          'title' => 'Proyectos',
          'icon' => 'bi-kanban-fill',
          'url' => '/dashboard/projects',
          'permissions' => 
          array (
            0 => 'dashboard.projects.view',
          ),
        ),
        8 => 
        array (
          'title' => 'Tareas',
          'icon' => 'bi-list-check',
          'url' => '/dashboard/tasks',
          'permissions' => 
          array (
            0 => 'dashboard.tasks.view',
          ),
        ),
      ),
    ),
    1 => 
    array (
      'id' => 'hr',
      'title' => 'RRHH',
      'icon' => 'bi-people-fill',
      'url' => '#',
      'badge' => NULL,
      'permissions' => 
      array (
        0 => 'users.view',
      ),
      'submenu' => 
      array (
        0 => 
        array (
          'title' => 'Usuarios',
          'icon' => 'bi-people',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'users.view',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Lista de Usuarios',
              'icon' => 'bi-list-ul',
              'url' => '/users',
              'permissions' => 
              array (
                0 => 'users.view',
              ),
            ),
            1 => 
            array (
              'title' => 'Crear Usuario',
              'icon' => 'bi-plus-circle',
              'url' => '/users/create',
              'permissions' => 
              array (
                0 => 'users.create',
              ),
            ),
            2 => 
            array (
              'title' => 'Usuarios Activos',
              'icon' => 'bi-person-check',
              'url' => '/users?status=active',
              'permissions' => 
              array (
                0 => 'users.view',
              ),
            ),
            3 => 
            array (
              'title' => 'Usuarios Bloqueados',
              'icon' => 'bi-person-x',
              'url' => '/users?status=blocked',
              'permissions' => 
              array (
                0 => 'users.view',
              ),
            ),
          ),
        ),
        1 => 
        array (
          'title' => 'Departamentos',
          'icon' => 'bi-building',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'departments.manage',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Lista de Departamentos',
              'icon' => 'bi-list-ul',
              'url' => '/departments',
              'permissions' => 
              array (
                0 => 'departments.view',
              ),
            ),
            1 => 
            array (
              'title' => 'Crear Departamento',
              'icon' => 'bi-plus-circle',
              'url' => '/departments/create',
              'permissions' => 
              array (
                0 => 'departments.create',
              ),
            ),
            2 => 
            array (
              'title' => 'Departamentos Activos',
              'icon' => 'bi-check-circle',
              'url' => '/departments?status=active',
              'permissions' => 
              array (
                0 => 'departments.view',
              ),
            ),
          ),
        ),
        2 => 
        array (
          'title' => 'Posiciones',
          'icon' => 'bi-briefcase',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'positions.manage',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Lista de Posiciones',
              'icon' => 'bi-list-ul',
              'url' => '/positions',
              'permissions' => 
              array (
                0 => 'positions.view',
              ),
            ),
            1 => 
            array (
              'title' => 'Crear Posición',
              'icon' => 'bi-plus-circle',
              'url' => '/positions/create',
              'permissions' => 
              array (
                0 => 'positions.create',
              ),
            ),
            2 => 
            array (
              'title' => 'Posiciones Activas',
              'icon' => 'bi-check-circle',
              'url' => '/positions?status=active',
              'permissions' => 
              array (
                0 => 'positions.view',
              ),
            ),
          ),
        ),
        3 => 
        array (
          'title' => 'Grupos',
          'icon' => 'bi-people-fill',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'groups.manage',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Lista de Grupos',
              'icon' => 'bi-list-ul',
              'url' => '/users/groups',
              'permissions' => 
              array (
                0 => 'groups.view',
              ),
            ),
            1 => 
            array (
              'title' => 'Crear Grupo',
              'icon' => 'bi-plus-circle',
              'url' => '/users/groups/create',
              'permissions' => 
              array (
                0 => 'groups.create',
              ),
            ),
            2 => 
            array (
              'title' => 'Grupos Activos',
              'icon' => 'bi-check-circle',
              'url' => '/users/groups?status=active',
              'permissions' => 
              array (
                0 => 'groups.view',
              ),
            ),
          ),
        ),
        4 => 
        array (
          'title' => 'Direcciones',
          'icon' => 'bi-geo-alt',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'users.address.view',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Lista de Direcciones',
              'icon' => 'bi-list-ul',
              'url' => '/users/address',
              'permissions' => 
              array (
                0 => 'users.address.view',
              ),
            ),
            1 => 
            array (
              'title' => 'Crear Dirección',
              'icon' => 'bi-plus-circle',
              'url' => '/users/address/create',
              'permissions' => 
              array (
                0 => 'users.address.create',
              ),
            ),
          ),
        ),
        5 => 
        array (
          'title' => 'Certificados',
          'icon' => 'bi-shield-check',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'users.certificates.view',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Lista de Certificados',
              'icon' => 'bi-list-ul',
              'url' => '/users/certificates',
              'permissions' => 
              array (
                0 => 'users.certificates.view',
              ),
            ),
            1 => 
            array (
              'title' => 'Crear Certificado',
              'icon' => 'bi-plus-circle',
              'url' => '/users/certificates/create',
              'permissions' => 
              array (
                0 => 'users.certificates.create',
              ),
            ),
            2 => 
            array (
              'title' => 'Certificados Válidos',
              'icon' => 'bi-check-circle',
              'url' => '/users/certificates?status=valid',
              'permissions' => 
              array (
                0 => 'users.certificates.view',
              ),
            ),
            3 => 
            array (
              'title' => 'Certificados Expirados',
              'icon' => 'bi-x-circle',
              'url' => '/users/certificates?status=expired',
              'permissions' => 
              array (
                0 => 'users.certificates.view',
              ),
            ),
          ),
        ),
        6 => 
        array (
          'title' => 'Actividad',
          'icon' => 'bi-clock-history',
          'url' => '/users/activity',
          'permissions' => 
          array (
            0 => 'users.activity.view',
          ),
        ),
        7 => 
        array (
          'title' => 'Importar/Exportar',
          'icon' => 'bi-arrow-left-right',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'users.create',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Importar Usuarios',
              'icon' => 'bi-upload',
              'url' => '/users/import',
              'permissions' => 
              array (
                0 => 'users.create',
              ),
            ),
            1 => 
            array (
              'title' => 'Exportar Usuarios',
              'icon' => 'bi-download',
              'url' => '/users/export',
              'permissions' => 
              array (
                0 => 'users.view',
              ),
            ),
            2 => 
            array (
              'title' => 'Plantillas',
              'icon' => 'bi-file-earmark-code',
              'url' => '/users/templates',
              'permissions' => 
              array (
                0 => 'users.view',
              ),
            ),
          ),
        ),
      ),
    ),
    2 => 
    array (
      'id' => 'contents',
      'title' => 'Contenido',
      'icon' => 'bi-journal-text',
      'url' => '#',
      'badge' => NULL,
      'permissions' => 
      array (
        0 => 'contents.view',
      ),
      'submenu' => 
      array (
        0 => 
        array (
          'title' => 'Posts',
          'icon' => 'bi-file-earmark-text',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'contents.posts.view',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Lista de Posts',
              'icon' => 'bi-list-ul',
              'url' => '/contents/posts',
              'permissions' => 
              array (
                0 => 'contents.posts.view',
              ),
            ),
            1 => 
            array (
              'title' => 'Crear Post',
              'icon' => 'bi-plus-circle',
              'url' => '/contents/posts/create',
              'permissions' => 
              array (
                0 => 'contents.posts.create',
              ),
            ),
            2 => 
            array (
              'title' => 'Publicados',
              'icon' => 'bi-eye-fill',
              'url' => '/contents/posts?status=published',
              'permissions' => 
              array (
                0 => 'contents.posts.view',
              ),
            ),
            3 => 
            array (
              'title' => 'Borradores',
              'icon' => 'bi-file-earmark-minus',
              'url' => '/contents/posts?status=draft',
              'permissions' => 
              array (
                0 => 'contents.posts.view',
              ),
            ),
          ),
        ),
        1 => 
        array (
          'title' => 'Categorías',
          'icon' => 'bi-bookmark-fill',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'contents.categories.view',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Lista de Categorías',
              'icon' => 'bi-list-ul',
              'url' => '/contents/categories',
              'permissions' => 
              array (
                0 => 'contents.categories.view',
              ),
            ),
            1 => 
            array (
              'title' => 'Crear Categoría',
              'icon' => 'bi-plus-circle',
              'url' => '/contents/categories/create',
              'permissions' => 
              array (
                0 => 'contents.categories.create',
              ),
            ),
          ),
        ),
        2 => 
        array (
          'title' => 'Tags',
          'icon' => 'bi-tags-fill',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'contents.tags.view',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Lista de Tags',
              'icon' => 'bi-list-ul',
              'url' => '/contents/tags',
              'permissions' => 
              array (
                0 => 'contents.tags.view',
              ),
            ),
            1 => 
            array (
              'title' => 'Crear Tag',
              'icon' => 'bi-plus-circle',
              'url' => '/contents/tags/create',
              'permissions' => 
              array (
                0 => 'contents.tags.create',
              ),
            ),
          ),
        ),
        3 => 
        array (
          'title' => 'Comentarios',
          'icon' => 'bi-chat-dots',
          'url' => '/contents/comments',
          'permissions' => 
          array (
            0 => 'contents.comments.view',
          ),
        ),
        4 => 
        array (
          'title' => 'Medios',
          'icon' => 'bi-image',
          'url' => '/contents/media',
          'permissions' => 
          array (
            0 => 'contents.media.view',
          ),
        ),
      ),
    ),
    3 => 
    array (
      'id' => 'issues',
      'title' => 'Issues',
      'icon' => 'bi-bug',
      'url' => '#',
      'badge' => NULL,
      'permissions' => 
      array (
        0 => 'issues.view',
      ),
      'submenu' => 
      array (
        0 => 
        array (
          'title' => 'Incidents',
          'icon' => 'bi-exclamation-triangle',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'issues.view',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Todos los Incidents',
              'icon' => 'bi-list-ul',
              'url' => '/issues/incidents',
              'permissions' => 
              array (
                0 => 'issues.view',
              ),
            ),
            1 => 
            array (
              'title' => 'Crear Incident',
              'icon' => 'bi-plus-circle',
              'url' => '/issues/incidents/create',
              'permissions' => 
              array (
                0 => 'issues.create',
              ),
            ),
            2 => 
            array (
              'title' => 'Asignadas a Mí',
              'icon' => 'bi-person-check-fill',
              'url' => '/issues/incidents/mine',
              'permissions' => 
              array (
                0 => 'issues.assigned.view',
              ),
            ),
          ),
        ),
        1 => 
        array (
          'title' => 'Proyectos',
          'icon' => 'bi-folder',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'issues.projects.manage',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Lista de Proyectos',
              'icon' => 'bi-list-ul',
              'url' => '/issues/projects',
              'permissions' => 
              array (
                0 => 'issues.projects.manage',
              ),
            ),
            1 => 
            array (
              'title' => 'Crear Proyecto',
              'icon' => 'bi-plus-circle',
              'url' => '/issues/projects/create',
              'permissions' => 
              array (
                0 => 'issues.projects.create',
              ),
            ),
            2 => 
            array (
              'title' => 'Mis Proyectos',
              'icon' => 'bi-person-workspace',
              'url' => '/issues/projects/mine',
              'permissions' => 
              array (
                0 => 'issues.projects.own.view',
              ),
            ),
            3 => 
            array (
              'title' => 'Proyectos Activos',
              'icon' => 'bi-play-circle',
              'url' => '/issues/projects?status=active',
              'permissions' => 
              array (
                0 => 'issues.projects.view',
              ),
            ),
          ),
        ),
        2 => 
        array (
          'title' => 'Tareas',
          'icon' => 'bi-check2-square',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'issues.view',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Lista de Tareas',
              'icon' => 'bi-list-ul',
              'url' => '/issues/tasks',
              'permissions' => 
              array (
                0 => 'issues.view',
              ),
            ),
            1 => 
            array (
              'title' => 'Crear Tarea',
              'icon' => 'bi-plus-circle',
              'url' => '/issues/tasks/create',
              'permissions' => 
              array (
                0 => 'issues.tasks.create',
              ),
            ),
            2 => 
            array (
              'title' => 'Kanban Board',
              'icon' => 'bi-kanban',
              'url' => '/issues/tasks/kanban',
              'permissions' => 
              array (
                0 => 'issues.view',
              ),
            ),
            3 => 
            array (
              'title' => 'Mis Tareas',
              'icon' => 'bi-person-workspace',
              'url' => '/issues/tasks/mine',
              'permissions' => 
              array (
                0 => 'issues.tasks.own.view',
              ),
            ),
            4 => 
            array (
              'title' => 'Tareas Pendientes',
              'icon' => 'bi-clock',
              'url' => '/issues/tasks?status=pending',
              'permissions' => 
              array (
                0 => 'issues.view',
              ),
            ),
          ),
        ),
        3 => 
        array (
          'title' => 'Iteraciones',
          'icon' => 'bi-arrow-repeat',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'issues.view',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Lista de Iteraciones',
              'icon' => 'bi-list-ul',
              'url' => '/issues/iterations',
              'permissions' => 
              array (
                0 => 'issues.view',
              ),
            ),
            1 => 
            array (
              'title' => 'Crear Iteración',
              'icon' => 'bi-plus-circle',
              'url' => '/issues/iterations/create',
              'permissions' => 
              array (
                0 => 'issues.iterations.create',
              ),
            ),
            2 => 
            array (
              'title' => 'Iteraciones Activas',
              'icon' => 'bi-play-circle',
              'url' => '/issues/iterations?status=active',
              'permissions' => 
              array (
                0 => 'issues.view',
              ),
            ),
            3 => 
            array (
              'title' => 'Iteraciones Completadas',
              'icon' => 'bi-check-circle',
              'url' => '/issues/iterations?status=completed',
              'permissions' => 
              array (
                0 => 'issues.view',
              ),
            ),
          ),
        ),
        4 => 
        array (
          'title' => 'Test Cases',
          'icon' => 'bi-clipboard-check',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'test-cases.view',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Lista de Test Cases',
              'icon' => 'bi-list-ul',
              'url' => '/issues/test-cases',
              'permissions' => 
              array (
                0 => 'test-cases.view',
              ),
            ),
            1 => 
            array (
              'title' => 'Crear Test Case',
              'icon' => 'bi-plus-circle',
              'url' => '/issues/test-cases/create',
              'permissions' => 
              array (
                0 => 'test-cases.create',
              ),
            ),
            2 => 
            array (
              'title' => 'Test Cases Pendientes',
              'icon' => 'bi-clock',
              'url' => '/issues/test-cases?status=pending',
              'permissions' => 
              array (
                0 => 'test-cases.view',
              ),
            ),
            3 => 
            array (
              'title' => 'Test Cases Pasados',
              'icon' => 'bi-check-circle',
              'url' => '/issues/test-cases?status=passed',
              'permissions' => 
              array (
                0 => 'test-cases.view',
              ),
            ),
            4 => 
            array (
              'title' => 'Test Cases Fallidos',
              'icon' => 'bi-x-circle',
              'url' => '/issues/test-cases?status=failed',
              'permissions' => 
              array (
                0 => 'test-cases.view',
              ),
            ),
          ),
        ),
        5 => 
        array (
          'title' => 'Categorías',
          'icon' => 'bi-bookmark-fill',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'issues.categories.manage',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Lista de Categorías',
              'icon' => 'bi-list-ul',
              'url' => '/issues/categories',
              'permissions' => 
              array (
                0 => 'issues.categories.view',
              ),
            ),
            1 => 
            array (
              'title' => 'Crear Categoría',
              'icon' => 'bi-plus-circle',
              'url' => '/issues/categories/create',
              'permissions' => 
              array (
                0 => 'issues.categories.create',
              ),
            ),
            2 => 
            array (
              'title' => 'Categorías Activas',
              'icon' => 'bi-check-circle',
              'url' => '/issues/categories?status=active',
              'permissions' => 
              array (
                0 => 'issues.categories.view',
              ),
            ),
            3 => 
            array (
              'title' => 'Categorías con Issues',
              'icon' => 'bi-exclamation-circle',
              'url' => '/issues/categories?has_issues=true',
              'permissions' => 
              array (
                0 => 'issues.categories.view',
              ),
            ),
            4 => 
            array (
              'title' => 'Gestionar Jerarquía',
              'icon' => 'bi-diagram-3',
              'url' => '/issues/categories/hierarchy',
              'permissions' => 
              array (
                0 => 'issues.categories.hierarchy.manage',
              ),
            ),
          ),
        ),
        6 => 
        array (
          'title' => 'Etiquetas',
          'icon' => 'bi-tags',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'issues.labels.manage',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Lista de Etiquetas',
              'icon' => 'bi-list-ul',
              'url' => '/issues/labels',
              'permissions' => 
              array (
                0 => 'issues.labels.view',
              ),
            ),
            1 => 
            array (
              'title' => 'Crear Etiqueta',
              'icon' => 'bi-plus-circle',
              'url' => '/issues/labels/create',
              'permissions' => 
              array (
                0 => 'issues.labels.create',
              ),
            ),
            2 => 
            array (
              'title' => 'Etiquetas Activas',
              'icon' => 'bi-check-circle',
              'url' => '/issues/labels?status=active',
              'permissions' => 
              array (
                0 => 'issues.labels.view',
              ),
            ),
            3 => 
            array (
              'title' => 'Etiquetas Populares',
              'icon' => 'bi-star-fill',
              'url' => '/issues/labels?sort=popular',
              'permissions' => 
              array (
                0 => 'issues.labels.view',
              ),
            ),
            4 => 
            array (
              'title' => 'Gestionar Categorías',
              'icon' => 'bi-collection',
              'url' => '/issues/labels/categories',
              'permissions' => 
              array (
                0 => 'issues.labels.categories.manage',
              ),
            ),
          ),
        ),
        7 => 
        array (
          'title' => 'Recursos',
          'icon' => 'bi-folder2',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'issues.view',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Comentarios',
              'icon' => 'bi-chat-left-text',
              'url' => '/issues/comments',
              'permissions' => 
              array (
                0 => 'comments.view',
              ),
            ),
            1 => 
            array (
              'title' => 'Adjuntos',
              'icon' => 'bi-paperclip',
              'url' => '/issues/attachments',
              'permissions' => 
              array (
                0 => 'attachments.view',
              ),
            ),
          ),
        ),
      ),
    ),
    4 => 
    array (
      'id' => 'security',
      'title' => 'Seguridad',
      'icon' => 'bi-shield-lock',
      'url' => '#',
      'badge' => NULL,
      'permissions' => 
      array (
        0 => 'roles.manage',
      ),
      'submenu' => 
      array (
        0 => 
        array (
          'title' => 'Roles',
          'icon' => 'bi-shield-check',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'roles.manage',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Lista de Roles',
              'icon' => 'bi-list-ul',
              'url' => '/roles',
              'permissions' => 
              array (
                0 => 'roles.manage',
              ),
            ),
            1 => 
            array (
              'title' => 'Crear Rol',
              'icon' => 'bi-plus-circle',
              'url' => '/roles/create',
              'permissions' => 
              array (
                0 => 'roles.manage',
              ),
            ),
            2 => 
            array (
              'title' => 'Asignar Roles',
              'icon' => 'bi-person-gear',
              'url' => '/roles/assign',
              'permissions' => 
              array (
                0 => 'roles.assign',
              ),
            ),
          ),
        ),
        1 => 
        array (
          'title' => 'Permisos',
          'icon' => 'bi-key',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'permissions.manage',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Lista de Permisos',
              'icon' => 'bi-list-ul',
              'url' => '/permissions',
              'permissions' => 
              array (
                0 => 'permissions.manage',
              ),
            ),
            1 => 
            array (
              'title' => 'Crear Permiso',
              'icon' => 'bi-plus-circle',
              'url' => '/permissions/create',
              'permissions' => 
              array (
                0 => 'permissions.manage',
              ),
            ),
            2 => 
            array (
              'title' => 'Asignar Permisos',
              'icon' => 'bi-person-gear',
              'url' => '/permissions/assign',
              'permissions' => 
              array (
                0 => 'permissions.assign',
              ),
            ),
            3 => 
            array (
              'title' => 'Grupos de Permisos',
              'icon' => 'bi-key-fill',
              'url' => '/permissions/groups',
              'permissions' => 
              array (
                0 => 'permissions.groups.manage',
              ),
            ),
          ),
        ),
      ),
    ),
    5 => 
    array (
      'id' => 'reports',
      'title' => 'Reportes',
      'icon' => 'bi-graph-up',
      'url' => '#',
      'badge' => NULL,
      'disabled' => true,
      'permissions' => 
      array (
        0 => 'reports.view',
      ),
      'submenu' => 
      array (
        0 => 
        array (
          'title' => 'Reportes de Sistema',
          'icon' => 'bi-bar-chart',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'reports.view',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Reporte de Usuarios',
              'icon' => 'bi-people',
              'url' => '/reports/users',
              'permissions' => 
              array (
                0 => 'reports.users.view',
              ),
            ),
            1 => 
            array (
              'title' => 'Estadísticas de Issues',
              'icon' => 'bi-bar-chart',
              'url' => '/reports/issues',
              'permissions' => 
              array (
                0 => 'reports.issues.view',
              ),
            ),
            2 => 
            array (
              'title' => 'Analytics del Blog',
              'icon' => 'bi-graph-down',
              'url' => '/reports/blog',
              'permissions' => 
              array (
                0 => 'reports.blog.view',
              ),
            ),
          ),
        ),
        1 => 
        array (
          'title' => 'Performance',
          'icon' => 'bi-speedometer',
          'url' => '/performance',
          'permissions' => 
          array (
            0 => 'reports.view',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Actividad del Sistema',
              'icon' => 'bi-activity',
              'url' => '/reports/activity',
              'permissions' => 
              array (
                0 => 'reports.system.view',
              ),
            ),
            1 => 
            array (
              'title' => 'Tiempo de Resolución',
              'icon' => 'bi-stopwatch',
              'url' => '/reports/resolution-time',
              'permissions' => 
              array (
                0 => 'reports.performance.view',
              ),
            ),
          ),
        ),
        2 => 
        array (
          'title' => 'Exportar Datos',
          'icon' => 'bi-download',
          'url' => '/reports/export',
          'permissions' => 
          array (
            0 => 'reports.export',
          ),
        ),
      ),
    ),
    6 => 
    array (
      'id' => 'notifications',
      'title' => 'Notificaciones',
      'icon' => 'bi-bell',
      'url' => '#',
      'badge' => NULL,
      'permissions' => 
      array (
        0 => 'notifications.manage',
      ),
      'submenu' => 
      array (
        0 => 
        array (
          'title' => 'Centro de Notificaciones',
          'icon' => 'bi-app-indicator',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'notifications.view',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Todas las Notificaciones',
              'icon' => 'bi-list',
              'url' => '/notifications',
              'permissions' => 
              array (
                0 => 'notifications.view',
              ),
            ),
            1 => 
            array (
              'title' => 'Alertas de Issues',
              'icon' => 'bi-exclamation-diamond',
              'url' => '/notifications/issues',
              'permissions' => 
              array (
                0 => 'notifications.issues.view',
              ),
            ),
            2 => 
            array (
              'title' => 'Notificaciones de Blog',
              'icon' => 'bi-journal-bookmark',
              'url' => '/notifications/blog',
              'permissions' => 
              array (
                0 => 'notifications.blog.view',
              ),
            ),
          ),
        ),
        1 => 
        array (
          'title' => 'Configuración',
          'icon' => 'bi-gear',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'notifications.settings.manage',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Configurar Alertas',
              'icon' => 'bi-sliders',
              'url' => '/notifications/settings',
              'permissions' => 
              array (
                0 => 'notifications.settings.manage',
              ),
            ),
            1 => 
            array (
              'title' => 'Plantillas de Email',
              'icon' => 'bi-envelope-paper',
              'url' => '/notifications/templates',
              'permissions' => 
              array (
                0 => 'notifications.templates.manage',
              ),
            ),
          ),
        ),
      ),
    ),
    7 => 
    array (
      'id' => 'audit',
      'title' => 'Auditoría',
      'icon' => 'bi-clipboard-data',
      'url' => '#',
      'badge' => NULL,
      'permissions' => 
      array (
        0 => 'audit.view',
      ),
      'submenu' => 
      array (
        0 => 
        array (
          'title' => 'Logs de Actividad',
          'icon' => 'bi-clock-history',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'audit.view',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Log de Actividad',
              'icon' => 'bi-list-check',
              'url' => '/audit/activity',
              'permissions' => 
              array (
                0 => 'audit.activity.view',
              ),
            ),
            1 => 
            array (
              'title' => 'Cambios de Usuario',
              'icon' => 'bi-person-lines-fill',
              'url' => '/audit/user-changes',
              'permissions' => 
              array (
                0 => 'audit.users.view',
              ),
            ),
            2 => 
            array (
              'title' => 'Historial de Issues',
              'icon' => 'bi-clock-history',
              'url' => '/audit/issues',
              'permissions' => 
              array (
                0 => 'audit.issues.view',
              ),
            ),
            3 => 
            array (
              'title' => 'Cambios en Blog',
              'icon' => 'bi-journal-arrow-up',
              'url' => '/audit/blog',
              'permissions' => 
              array (
                0 => 'audit.blog.view',
              ),
            ),
          ),
        ),
        1 => 
        array (
          'title' => 'Seguridad',
          'icon' => 'bi-shield-exclamation',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'audit.view',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Accesos al Sistema',
              'icon' => 'bi-door-open',
              'url' => '/audit/logins',
              'permissions' => 
              array (
                0 => 'audit.login.view',
              ),
            ),
            1 => 
            array (
              'title' => 'Errores del Sistema',
              'icon' => 'bi-exclamation-triangle',
              'url' => '/audit/errors',
              'permissions' => 
              array (
                0 => 'audit.errors.view',
              ),
            ),
          ),
        ),
      ),
    ),
    8 => 
    array (
      'id' => 'settings',
      'title' => 'Config',
      'icon' => 'bi-gear',
      'url' => '#',
      'badge' => NULL,
      'permissions' => 
      array (
        0 => 'settings.view',
      ),
      'submenu' => 
      array (
        0 => 
        array (
          'title' => 'Configuración General',
          'icon' => 'bi-gear-wide',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'settings.general.manage',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Configuración General',
              'icon' => 'bi-gear-wide',
              'url' => '/settings',
              'permissions' => 
              array (
                0 => 'settings.general.manage',
              ),
            ),
            1 => 
            array (
              'title' => 'Configuración de Email',
              'icon' => 'bi-envelope-at',
              'url' => '/settings/email',
              'permissions' => 
              array (
                0 => 'settings.email.manage',
              ),
            ),
            2 => 
            array (
              'title' => 'Seguridad',
              'icon' => 'bi-shield-lock',
              'url' => '/settings/security',
              'permissions' => 
              array (
                0 => 'settings.security.manage',
              ),
            ),
          ),
        ),
        1 => 
        array (
          'title' => 'Configuración de Módulos',
          'icon' => 'bi-sliders',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'settings.view',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Issue Tracking Config',
              'icon' => 'bi-sliders',
              'url' => '/settings/issues',
              'permissions' => 
              array (
                0 => 'settings.issues.manage',
              ),
            ),
            1 => 
            array (
              'title' => 'Configuración de Blog',
              'icon' => 'bi-journal-code',
              'url' => '/settings/blog',
              'permissions' => 
              array (
                0 => 'settings.blog.manage',
              ),
            ),
          ),
        ),
        2 => 
        array (
          'title' => 'Sistema',
          'icon' => 'bi-server',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'settings.view',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Integraciones',
              'icon' => 'bi-plug',
              'url' => '/settings/integrations',
              'permissions' => 
              array (
                0 => 'settings.integrations.manage',
              ),
            ),
            1 => 
            array (
              'title' => 'Backup y Restauración',
              'icon' => 'bi-cloud-arrow-down',
              'url' => '/settings/backup',
              'permissions' => 
              array (
                0 => 'settings.backup.manage',
              ),
            ),
          ),
        ),
      ),
    ),
    9 => 
    array (
      'id' => 'tools',
      'title' => 'Tools',
      'icon' => 'bi-tools',
      'url' => '#',
      'badge' => NULL,
      'permissions' => 
      array (
        0 => 'tools.use',
      ),
      'submenu' => 
      array (
        0 => 
        array (
          'title' => 'Importar/Exportar',
          'icon' => 'bi-arrow-left-right',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'tools.use',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Importar/Exportar Issues',
              'icon' => 'bi-arrow-left-right',
              'url' => '/tools/issues-import-export',
              'permissions' => 
              array (
                0 => 'tools.issues.manage',
              ),
            ),
            1 => 
            array (
              'title' => 'Migrar Blog Posts',
              'icon' => 'bi-arrow-up-right-square',
              'url' => '/tools/blog-migration',
              'permissions' => 
              array (
                0 => 'tools.blog.migrate',
              ),
            ),
          ),
        ),
        1 => 
        array (
          'title' => 'Monitoreo',
          'icon' => 'bi-speedometer',
          'url' => '#',
          'permissions' => 
          array (
            0 => 'tools.use',
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Logs del Sistema',
              'icon' => 'bi-file-earmark-code',
              'url' => '/tools/logs',
              'permissions' => 
              array (
                0 => 'tools.logs.view',
              ),
            ),
            1 => 
            array (
              'title' => 'Monitoreo de Performance',
              'icon' => 'bi-speedometer',
              'url' => '/tools/monitoring',
              'permissions' => 
              array (
                0 => 'tools.performance.view',
              ),
            ),
            2 => 
            array (
              'title' => 'API Testing',
              'icon' => 'bi-code-square',
              'url' => '/tools/api-testing',
              'permissions' => 
              array (
                0 => 'tools.api.use',
              ),
            ),
          ),
        ),
        2 => 
        array (
          'title' => 'Limpiar Cache',
          'icon' => 'bi-arrow-clockwise',
          'url' => '/tools/clear-cache',
          'permissions' => 
          array (
            0 => 'tools.cache.manage',
          ),
        ),
      ),
    ),
    10 => 
    array (
      'id' => 'profile',
      'title' => 'Perfil',
      'icon' => 'bi-person-circle',
      'url' => '#',
      'badge' => NULL,
      'permissions' => 
      array (
      ),
      'submenu' => 
      array (
        0 => 
        array (
          'title' => 'Mi Cuenta',
          'icon' => 'bi-person-badge',
          'url' => '#',
          'permissions' => 
          array (
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Ver Perfil',
              'icon' => 'bi-person-badge',
              'url' => '/profile',
              'permissions' => 
              array (
              ),
            ),
            1 => 
            array (
              'title' => 'Editar Perfil',
              'icon' => 'bi-pencil-square',
              'url' => '/profile/edit',
              'permissions' => 
              array (
              ),
            ),
            2 => 
            array (
              'title' => 'Cambiar Contraseña',
              'icon' => 'bi-key-fill',
              'url' => '/profile/change-password',
              'permissions' => 
              array (
              ),
            ),
          ),
        ),
        1 => 
        array (
          'title' => 'Preferencias',
          'icon' => 'bi-sliders2',
          'url' => '/profile/preferences',
          'permissions' => 
          array (
          ),
        ),
        2 => 
        array (
          'title' => 'Mis Contribuciones',
          'icon' => 'bi-graph-up-arrow',
          'url' => '/profile/contributions',
          'permissions' => 
          array (
          ),
        ),
      ),
    ),
    11 => 
    array (
      'id' => 'help',
      'title' => 'Ayuda',
      'icon' => 'bi-question-circle',
      'url' => '#',
      'badge' => NULL,
      'permissions' => 
      array (
      ),
      'submenu' => 
      array (
        0 => 
        array (
          'title' => 'Documentación',
          'icon' => 'bi-book-half',
          'url' => '#',
          'permissions' => 
          array (
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Centro de Ayuda',
              'icon' => 'bi-book-half',
              'url' => '/help',
              'permissions' => 
              array (
              ),
            ),
            1 => 
            array (
              'title' => 'Documentación API',
              'icon' => 'bi-code-slash',
              'url' => '/help/api-docs',
              'permissions' => 
              array (
              ),
            ),
            2 => 
            array (
              'title' => 'Guías de Issue Tracking',
              'icon' => 'bi-journal-bookmark-fill',
              'url' => '/help/issue-guides',
              'permissions' => 
              array (
              ),
            ),
            3 => 
            array (
              'title' => 'FAQ',
              'icon' => 'bi-patch-question',
              'url' => '/help/faq',
              'permissions' => 
              array (
              ),
            ),
          ),
        ),
        1 => 
        array (
          'title' => 'Soporte',
          'icon' => 'bi-headset',
          'url' => '#',
          'permissions' => 
          array (
          ),
          'submenu' => 
          array (
            0 => 
            array (
              'title' => 'Contactar Soporte',
              'icon' => 'bi-headset',
              'url' => '/help/support',
              'permissions' => 
              array (
              ),
            ),
            1 => 
            array (
              'title' => 'Reportar Bug',
              'icon' => 'bi-bug-fill',
              'url' => '/help/report-bug',
              'permissions' => 
              array (
              ),
            ),
          ),
        ),
      ),
    ),
    12 => 
    array (
      'id' => 'logout',
      'title' => 'Logout',
      'icon' => 'bi-box-arrow-right',
      'url' => '/logout',
      'badge' => NULL,
      'permissions' => 
      array (
      ),
      'submenu' => 
      array (
      ),
    ),
  ),
);