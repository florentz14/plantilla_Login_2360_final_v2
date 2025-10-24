<?php
/**
 * Breadcrumb Helper Template - Potenciado
 * Advanced class for generating dynamic breadcrumbs with customizable separators, icon support, URL helper, and modern features
 */

class Breadcrumb
{
    /**
     * Generate dynamic breadcrumbs from an array of elements
     *
     * @param array $items Array of breadcrumb items, each with title, url (optional), and active (optional)
     * @param string $separator Separator type (slash, arrow, chevron, or custom HTML)
     * @param string|null $homeIcon HTML icon for the first breadcrumb (optional)
     * @return array
     */
    public static function generate(array $items, string $separator = 'slash', ?string $homeIcon = null): array
    {
        $breadcrumbs = [];
        $separatorHtml = self::getSeparator($separator);

        foreach ($items as $index => $item) {
            // Validate required title
            if (!isset($item['title']) || empty($item['title'])) {
                continue;
            }

            $isLast = $index === count($items) - 1;
            $breadcrumb = [
                'title' => $item['title'],
                'url' => !$isLast && isset($item['url']) ? self::url($item['url']) : null,
                'active' => $item['active'] ?? $isLast,
                'separator' => !$isLast ? $separatorHtml : null
            ];

            // Add icon to first item if provided
            if ($index === 0 && $homeIcon) {
                $breadcrumb['icon'] = $homeIcon;
            }

            $breadcrumbs[] = $breadcrumb;
        }

        // Ensure last item is active if no active item is specified
        if (!empty($breadcrumbs) && !array_reduce($breadcrumbs, fn($carry, $item) => $carry || $item['active'], false)) {
            $breadcrumbs[count($breadcrumbs) - 1]['active'] = true;
            $breadcrumbs[count($breadcrumbs) - 1]['url'] = null;
        }

        return $breadcrumbs;
    }

    /**
     * Get separator HTML based on type
     *
     * @param string $type Separator type
     * @return string
     */
    private static function getSeparator(string $type): string
    {
        return match ($type) {
            'arrow' => '<span class="breadcrumb-separator">&rarr;</span>',
            'chevron' => '<span class="breadcrumb-separator">&gt;</span>',
            'custom' => '<span class="breadcrumb-separator">' . htmlspecialchars($type) . '</span>',
            default => '<span class="breadcrumb-separator">/</span>'
        };
    }

    /**
     * Generate a URL for navigation
     *
     * @param string $path The URL path
     * @return string
     */
    public static function url(string $path): string
    {
        // Remove any leading/trailing slashes and ensure the path is clean
        $cleanPath = trim($path, '/');
        
        // Get the base URL from configuration or environment
        $baseUrl = rtrim(getenv('APP_URL', true) ?: 'http://localhost', '/');
        
        // Construct the full URL
        return $baseUrl . '/' . $cleanPath;
    }

    /**
     * Generate breadcrumbs from current route
     *
     * @param string $currentRoute Current route path
     * @param string $separator Separator type
     * @param string|null $homeIcon Home icon
     * @return array
     */
    public static function fromRoute(string $currentRoute, string $separator = 'slash', ?string $homeIcon = null): array
    {
        $segments = array_filter(explode('/', trim($currentRoute, '/')));
        $items = [];
        
        // Add home
        $items[] = [
            'title' => 'Dashboard',
            'url' => '/dashboard',
            'active' => false
        ];
        
        // Build path progressively
        $currentPath = '';
        foreach ($segments as $index => $segment) {
            $currentPath .= '/' . $segment;
            $isLast = $index === count($segments) - 1;
            
            $items[] = [
                'title' => self::formatTitle($segment),
                'url' => $isLast ? null : $currentPath,
                'active' => $isLast
            ];
        }
        
        return self::generate($items, $separator, $homeIcon);
    }

    /**
     * Generate breadcrumbs for common admin sections
     *
     * @param string $section Section name (roles, users, etc.)
     * @param string $action Action (index, create, edit, view)
     * @param string|null $itemName Item name for edit/view
     * @param string $separator Separator type
     * @return array
     */
    public static function adminSection(string $section, string $action = 'index', ?string $itemName = null, string $separator = 'slash'): array
    {
        $items = [
            [
                'title' => 'Dashboard',
                'url' => '/dashboard',
                'active' => false
            ],
            [
                'title' => 'Administración',
                'url' => '/admin',
                'active' => false
            ]
        ];

        // Add section
        $items[] = [
            'title' => self::formatTitle($section),
            'url' => $action === 'index' ? null : '/' . $section,
            'active' => $action === 'index'
        ];

        // Add action if not index
        if ($action !== 'index') {
            $actionTitle = self::formatTitle($action);
            if ($itemName) {
                $actionTitle .= ' ' . $itemName;
            }
            
            $items[] = [
                'title' => $actionTitle,
                'url' => null,
                'active' => true
            ];
        }

        return self::generate($items, $separator, '<i class="bi bi-house"></i>');
    }

    /**
     * Format segment title (kebab-case to Title Case)
     *
     * @param string $segment
     * @return string
     */
    private static function formatTitle(string $segment): string
    {
        return ucwords(str_replace(['-', '_'], ' ', $segment));
    }

    /**
     * Get icon for common sections
     *
     * @param string $section
     * @return string
     */
    public static function getSectionIcon(string $section): string
    {
        $icons = [
            'dashboard' => '<i class="bi bi-house"></i>',
            'admin' => '<i class="bi bi-gear"></i>',
            'roles' => '<i class="bi bi-shield-check"></i>',
            'users' => '<i class="bi bi-people"></i>',
            'settings' => '<i class="bi bi-gear"></i>',
            'profile' => '<i class="bi bi-person"></i>',
            'create' => '<i class="bi bi-plus-circle"></i>',
            'edit' => '<i class="bi bi-pencil"></i>',
            'view' => '<i class="bi bi-eye"></i>'
        ];

        return $icons[$section] ?? '<i class="bi bi-circle"></i>';
    }

    /**
     * Generate breadcrumb from current URL path
     *
     * @param string $currentPath Current URL path
     * @param string $separator Separator type
     * @param string|null $homeIcon Home icon
     * @return array
     */
    public static function fromPath(string $currentPath, string $separator = 'chevron', ?string $homeIcon = null): array
    {
        $pathSegments = array_filter(explode('/', trim($currentPath, '/')));
        $breadcrumbs = [];
        
        // Solo agregar dashboard si no es la página principal
        if ($currentPath !== '/dashboard' && $currentPath !== '/') {
            $breadcrumbs[] = [
                'title' => 'Dashboard',
                'url' => '/dashboard',
                'active' => false,
                'icon' => $homeIcon ?? '<i class="bi bi-house"></i>',
                'separator' => self::getSeparator($separator)
            ];
        }
        
        $currentUrl = '/';
        foreach ($pathSegments as $index => $segment) {
            $currentUrl .= $segment . '/';
            $isLast = ($index === count($pathSegments) - 1);
            
            // Para el primer segmento después del Dashboard, usar "Principal" y el icono del Dashboard
            if ($index === 0) {
                $breadcrumbs[] = [
                    'title' => 'Principal',
                    'url' => $isLast ? null : rtrim($currentUrl, '/'),
                    'active' => $isLast,
                    'icon' => $homeIcon ?? '<i class="bi bi-house"></i>',
                    'separator' => $isLast ? null : self::getSeparator($separator)
                ];
            } else {
                $breadcrumbs[] = [
                    'title' => self::formatTitle($segment),
                    'url' => $isLast ? null : rtrim($currentUrl, '/'),
                    'active' => $isLast,
                    'icon' => self::getSegmentIcon($segment, $index),
                    'separator' => $isLast ? null : self::getSeparator($separator)
                ];
            }
        }
        
        return $breadcrumbs;
    }

    /**
     * Get the first valid URL from a menu item or its submenus
     *
     * @param array $menuItem Menu item array
     * @return string|null
     */
    private static function getMenuUrl(array $menuItem): ?string
    {
        // Check if menu item has its own URL
        if (isset($menuItem['url']) && $menuItem['url'] !== '#') {
            return $menuItem['url'];
        }
        
        // If not, look for the first valid URL in submenus
        if (isset($menuItem['submenu'])) {
            foreach ($menuItem['submenu'] as $subItem) {
                if (isset($subItem['url']) && $subItem['url'] !== '#') {
                    return $subItem['url'];
                }
            }
        }
        
        return null;
    }

    /**
     * Generate breadcrumb from sidebar configuration with 3-level support
     *
     * @param string $currentPath Current URL path
     * @param string $separator Separator type
     * @param string|null $homeIcon Home icon
     * @return array
     */
    public static function fromSidebarConfig(string $currentPath, string $separator = 'chevron', ?string $homeIcon = null): array
    {
        $paths = include BASE_PATH . '/config/paths.php';
        $sidebarConfig = include $paths['sidebar_config'];
        $sidebarMenu = $sidebarConfig['sidebar_menu'] ?? [];
        
        $breadcrumbs = [];
        
        // Find matching menu items with 3-level support
        foreach ($sidebarMenu as $menuItem) {
            if (isset($menuItem['submenu'])) {
                foreach ($menuItem['submenu'] as $subItem) {
                    // Check if subItem has sub-submenu (3rd level)
                    if (isset($subItem['submenu'])) {
                        foreach ($subItem['submenu'] as $subSubItem) {
                            $subSubUrl = $subSubItem['url'] ?? '';
                            if ($subSubUrl && $subSubUrl === $currentPath) {
                                // 3-level breadcrumb: Dashboard > [Main Menu] > [Sub Menu] > [Sub-Sub Menu]
                                $breadcrumbs[] = [
                                    'title' => 'Dashboard',
                                    'url' => '/dashboard',
                                    'active' => false,
                                    'icon' => $homeIcon ?? '<i class="bi bi-house"></i>',
                                    'separator' => self::getSeparator($separator)
                                ];
                                $breadcrumbs[] = [
                                    'title' => $menuItem['title'] ?? '',
                                    'url' => self::getMenuUrl($menuItem),
                                    'active' => false,
                                    'icon' => '<i class="' . $menuItem['icon'] . '"></i>',
                                    'separator' => self::getSeparator($separator)
                                ];
                                $breadcrumbs[] = [
                                    'title' => $subItem['title'] ?? '',
                                    'url' => ($subItem['url'] ?? '#') !== '#' ? $subItem['url'] : null,
                                    'active' => false,
                                    'icon' => '<i class="' . $subItem['icon'] . '"></i>',
                                    'separator' => self::getSeparator($separator)
                                ];
                                $breadcrumbs[] = [
                                    'title' => $subSubItem['title'] ?? '',
                                    'url' => null,
                                    'active' => true,
                                    'icon' => '<i class="' . $subSubItem['icon'] . '"></i>',
                                    'separator' => null
                                ];
                                return $breadcrumbs;
                            }
                        }
                    } else {
                        // 2-level breadcrumb: Dashboard > [Main Menu] > [Sub Menu]
                        $subUrl = $subItem['url'] ?? '';
                        if ($subUrl && $subUrl === $currentPath) {
                            // Para dashboards, solo mostrar Dashboard > [Nombre del dashboard]
                            if ($menuItem['id'] === 'dashboards') {
                                $breadcrumbs[] = [
                                    'title' => 'Dashboard',
                                    'url' => '/dashboard',
                                    'active' => false,
                                    'icon' => $homeIcon ?? '<i class="bi bi-house"></i>',
                                    'separator' => self::getSeparator($separator)
                                ];
                                $breadcrumbs[] = [
                                    'title' => $subItem['title'] ?? '',
                                    'url' => null,
                                    'active' => true,
                                    'icon' => '<i class="' . $subItem['icon'] . '"></i>',
                                    'separator' => null
                                ];
                            } else {
                                // Para otros menús, mostrar Dashboard > [Sección] > [Subsección]
                                $breadcrumbs[] = [
                                    'title' => 'Dashboard',
                                    'url' => '/dashboard',
                                    'active' => false,
                                    'icon' => $homeIcon ?? '<i class="bi bi-house"></i>',
                                    'separator' => self::getSeparator($separator)
                                ];
                                $breadcrumbs[] = [
                                    'title' => $menuItem['title'] ?? '',
                                    'url' => self::getMenuUrl($menuItem),
                                    'active' => false,
                                    'icon' => '<i class="' . $menuItem['icon'] . '"></i>',
                                    'separator' => self::getSeparator($separator)
                                ];
                                $breadcrumbs[] = [
                                    'title' => $subItem['title'] ?? '',
                                    'url' => null,
                                    'active' => true,
                                    'icon' => '<i class="' . $subItem['icon'] . '"></i>',
                                    'separator' => null
                                ];
                            }
                            return $breadcrumbs;
                        }
                    }
                }
            } elseif (isset($menuItem['url']) && $menuItem['url'] !== '#') {
                // 1-level breadcrumb: Dashboard > [Main Menu]
                if ($menuItem['url'] === $currentPath) {
                    $breadcrumbs[] = [
                        'title' => 'Dashboard',
                        'url' => '/dashboard',
                        'active' => false,
                        'icon' => $homeIcon ?? '<i class="bi bi-house"></i>',
                        'separator' => self::getSeparator($separator)
                    ];
                    $breadcrumbs[] = [
                        'title' => $menuItem['title'] ?? '',
                        'url' => null,
                        'active' => true,
                        'icon' => '<i class="' . $menuItem['icon'] . '"></i>',
                        'separator' => null
                    ];
                    return $breadcrumbs;
                }
            }
        }
        
        // Fallback: if no match found, use path-based breadcrumb
        if (empty($breadcrumbs)) {
            return self::fromPath($currentPath, $separator, $homeIcon);
        }
        
        return $breadcrumbs;
    }

    /**
     * Get icon for path segment
     *
     * @param string $segment Path segment
     * @param int $index Segment index
     * @return string
     */
    private static function getSegmentIcon(string $segment, int $index): string
    {
        $segmentIcons = [
            'users' => 'bi-people',
            'roles' => 'bi-shield-check',
            'issues' => 'bi-bug',
            'blog' => 'bi-journal-text',
            'reports' => 'bi-graph-up',
            'notifications' => 'bi-bell',
            'audit' => 'bi-clipboard-data',
            'settings' => 'bi-gear',
            'tools' => 'bi-tools',
            'profile' => 'bi-person-circle',
            'help' => 'bi-question-circle',
            'create' => 'bi-plus-circle',
            'edit' => 'bi-pencil',
            'view' => 'bi-eye',
            'dashboard' => 'bi-house'
        ];
        
        $icon = $segmentIcons[$segment] ?? 'bi-circle';
        return '<i class="bi ' . $icon . '"></i>';
    }

    /**
     * Render breadcrumb HTML - Diseño Limpio y Minimalista
     *
     * @param array $breadcrumbs
     * @param string $class CSS class for container
     * @return string
     */
    public static function render(array $breadcrumbs, string $class = 'breadcrumb-clean'): string
    {
        $html = '<nav aria-label="breadcrumb" class="' . $class . '">';
        $html .= '<ol class="breadcrumb-list flex items-center space-x-1 text-sm">';
        
        foreach ($breadcrumbs as $index => $breadcrumb) {
            $html .= '<li class="breadcrumb-item flex items-center">';
            
            if ($breadcrumb['active']) {
                $html .= '<span class="breadcrumb-current flex items-center gap-2 px-3 py-2 rounded-lg text-gray-700 font-medium">';
                if (isset($breadcrumb['icon'])) {
                    $html .= '<span class="text-gray-500">' . $breadcrumb['icon'] . '</span>';
                }
                $html .= '<span>' . htmlspecialchars($breadcrumb['title']) . '</span>';
                $html .= '</span>';
            } else {
                $html .= '<a href="' . ($breadcrumb['url'] ?? '#') . '" class="breadcrumb-link flex items-center gap-2 px-3 py-2 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-50 transition-colors duration-200">';
                if (isset($breadcrumb['icon'])) {
                    $html .= '<span class="text-gray-400">' . $breadcrumb['icon'] . '</span>';
                }
                $html .= '<span>' . htmlspecialchars($breadcrumb['title']) . '</span>';
                $html .= '</a>';
            }
            
            if (isset($breadcrumb['separator'])) {
                $html .= '<span class="breadcrumb-separator text-gray-300 mx-2">';
                $html .= '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">';
                $html .= '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>';
                $html .= '</svg>';
                $html .= '</span>';
            }
            
            $html .= '</li>';
        }
        
        $html .= '</ol>';
        $html .= '</nav>';
        
        return $html;
    }
}