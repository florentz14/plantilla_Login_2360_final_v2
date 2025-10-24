<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Traits\Exportable;
use App\Http\Traits\LiveSearchable;
use App\Http\Traits\Mailable;
use Exception;
use App\Http\Support\Collection;
use App\Models\User;
use App\Models\Departamento;
use App\Models\Posicion;
use App\Models\ContactMessage;
use App\Models\Notificacion;
use App\Models\Auditoria;
use App\Models\Sesion;

/**
 * Dashboard Controller
 * 
 * Maneja todas las operaciones relacionadas con el dashboard:
 * - Dashboard principal
 * - Estadísticas generales
 * - Datos de resumen
 */
class DashboardController extends Controller
{
    use Exportable, LiveSearchable, Mailable;
    /**
     * Muestra el dashboard principal
     */
    public function index()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener datos del dashboard según el rol del usuario
            $dashboardData = $this->getDashboardData($userId, $userRole);

            return $this->view('pages/dashboard/index', compact('dashboardData'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Obtiene estadísticas generales del sistema (AJAX)
     */
    public function stats()
    {
        try {
            $stats = $this->getSystemStats();

            $this->jsonSuccess($stats);
        } catch (Exception $e) {
            $this->handleApiException($e, 'dashboard_stats');
        }
    }

    /**
     * Obtiene datos de resumen para el dashboard (AJAX)
     */
    public function summary()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $summary = [
                'user' => [
                    'notifications' => $this->getUnreadNotificationsCount($userId),
                    'sessions' => $this->getUserSessions($userId)->count(),
                    'last_login' => $this->getUserLastLogin($userId),
                ],
                'system' => $this->getSystemStats(),
            ];

            // Agregar datos específicos según el rol
            if (in_array($userRole, ['administrador', 'super_admin'])) {
                $summary['admin'] = [
                    'total_users' => User::count(),
                    'active_users' => User::where('activo', '=', true)->count(),
                    'total_departments' => Departamento::count(),
                    'total_positions' => Posicion::count(),
                    'total_contact_messages' => ContactMessage::count(),
                    'unread_contact_messages' => ContactMessage::where('is_read', '=', false)->count(),
                ];
            }

            $this->jsonSuccess($summary);
        } catch (Exception $e) {
            $this->handleApiException($e, 'dashboard_summary');
        }
    }

    /**
     * Obtiene gráficos de datos para el dashboard (AJAX)
     */
    public function charts()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $charts = [];

            // Gráfico de usuarios por departamento
            if (in_array($userRole, ['administrador', 'super_admin'])) {
                $charts['users_by_department'] = User::with('departamento')
                    ->selectRaw('departamento_id, COUNT(*) as count')
                    ->groupBy('departamento_id')
                    ->get()
                    ->map(function($item) {
                        return [
                            'department' => $item->departamento ? $item->departamento->nombre : 'Sin departamento',
                            'count' => $item->count
                        ];
                    });
            }

            // Gráfico de notificaciones por tipo
            $charts['notifications_by_type'] = Notificacion::where('usuario_id', $userId)
                ->selectRaw('tipo, COUNT(*) as count')
                ->groupBy('tipo')
                ->pluck('count', 'tipo');

            // Gráfico de actividad de auditoría (últimos 30 días)
            if (in_array($userRole, ['administrador', 'super_admin'])) {
                $charts['audit_activity'] = Auditoria::where('created_at', '>=', now()->subDays(30))
                    ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
                    ->groupBy('date')
                    ->orderBy('date')
                    ->get();
            }

            $this->jsonSuccess($charts);
        } catch (Exception $e) {
            $this->handleApiException($e, 'dashboard_charts');
        }
    }

    /**
     * Obtiene actividades recientes (AJAX)
     */
    public function recentActivity()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $activities = [];

            // Actividades del usuario actual
            $userActivities = Auditoria::where('usuario_id', $userId)
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            $activities['user'] = $userActivities;

            // Actividades del sistema (solo para administradores)
            if (in_array($userRole, ['administrador', 'super_admin'])) {
                $systemActivities = Auditoria::with('usuario')
                    ->orderBy('created_at', 'desc')
                    ->limit(20)
                    ->get();

                $activities['system'] = $systemActivities;
            }

            $this->jsonSuccess($activities);
        } catch (Exception $e) {
            $this->handleApiException($e, 'dashboard_recent_activity');
        }
    }

    /**
     * Obtiene el último login del usuario
     */
    private function getUserLastLogin($userId)
    {
        try {
            $lastSession = Sesion::where('usuario_id', $userId)
                ->where('activa', '=', false)
                ->orderBy('last_activity', 'desc')
                ->first();

            return $lastSession ? $lastSession->last_activity : null;
        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * Exporta estadísticas del dashboard a CSV
     */
    public function exportStatsCsv()
    {
        try {
            $stats = $this->getSystemStats();
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $headers = ['Métrica', 'Valor', 'Descripción'];
            $data = [];

            // Estadísticas generales
            $data[] = ['Total de Usuarios', $stats['total_users'] ?? 0, 'Número total de usuarios registrados'];
            $data[] = ['Usuarios Activos', $stats['active_users'] ?? 0, 'Usuarios con estado activo'];
            $data[] = ['Total de Departamentos', $stats['total_departments'] ?? 0, 'Número total de departamentos'];
            $data[] = ['Total de Posiciones', $stats['total_positions'] ?? 0, 'Número total de posiciones'];

            if (in_array($userRole, ['administrador', 'super_admin'])) {
                $data[] = ['Mensajes de Contacto', $stats['total_contact_messages'] ?? 0, 'Total de mensajes de contacto'];
                $data[] = ['Mensajes No Leídos', $stats['unread_contact_messages'] ?? 0, 'Mensajes de contacto no leídos'];
            }

            $this->exportToCsv($data, $headers, 'estadisticas_dashboard_' . date('Y-m-d_H-i-s') . '.csv');
        } catch (Exception $e) {
            $this->handleApiException($e, 'dashboard_stats_export_csv');
        }
    }

    /**
     * Exporta estadísticas del dashboard a PDF
     */
    public function exportStatsPdf()
    {
        try {
            $stats = $this->getSystemStats();
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            $headers = ['Métrica', 'Valor'];
            $data = [];

            // Estadísticas generales
            $data[] = ['Total de Usuarios', $stats['total_users'] ?? 0];
            $data[] = ['Usuarios Activos', $stats['active_users'] ?? 0];
            $data[] = ['Total de Departamentos', $stats['total_departments'] ?? 0];
            $data[] = ['Total de Posiciones', $stats['total_positions'] ?? 0];

            if (in_array($userRole, ['administrador', 'super_admin'])) {
                $data[] = ['Mensajes de Contacto', $stats['total_contact_messages'] ?? 0];
                $data[] = ['Mensajes No Leídos', $stats['unread_contact_messages'] ?? 0];
            }

            $html = $this->generatePdfHtml($data, $headers, 'Estadísticas del Dashboard');
            $this->exportToPdf($html, 'estadisticas_dashboard_' . date('Y-m-d_H-i-s') . '.pdf');
        } catch (Exception $e) {
            $this->handleApiException($e, 'dashboard_stats_export_pdf');
        }
    }

    /**
     * Búsqueda global en tiempo real
     */
    public function globalSearch()
    {
        try {
            $query = $this->input('q', '');
            $limit = (int) $this->input('limit', 10);

            if (empty($query)) {
                $this->jsonSuccess([]);
            }

            $results = [];

            // Buscar en usuarios
            $userResults = $this->searchUsersLive($query, 5);
            if (!empty($userResults)) {
                $results['usuarios'] = $userResults;
            }

            // Buscar en departamentos
            $deptResults = $this->searchDepartmentsLive($query, 5);
            if (!empty($deptResults)) {
                $results['departamentos'] = $deptResults;
            }

            // Buscar en posiciones
            $posResults = $this->searchPositionsLive($query, 5);
            if (!empty($posResults)) {
                $results['posiciones'] = $posResults;
            }

            $this->jsonSuccess([
                'results' => $results,
                'query' => $query,
                'total' => array_sum(array_map('count', $results))
            ]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'dashboard_global_search');
        }
    }

    /**
     * Implementa búsqueda específica para el dashboard
     */
    protected function searchModel(string $query, array $searchFields = [], int $limit = 10, array $additionalFilters = []): array
    {
        // Búsqueda global que combina todos los tipos
        $results = [];
        
        $userResults = $this->searchUsersLive($query, 3);
        if (!empty($userResults)) {
            $results = array_merge($results, $userResults);
        }

        $deptResults = $this->searchDepartmentsLive($query, 3);
        if (!empty($deptResults)) {
            $results = array_merge($results, $deptResults);
        }

        $posResults = $this->searchPositionsLive($query, 3);
        if (!empty($posResults)) {
            $results = array_merge($results, $posResults);
        }

        return array_slice($results, 0, $limit);
    }

    /**
     * Muestra el dashboard de overview
     */
    public function overview()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener datos específicos del overview
            $overviewData = $this->getOverviewData($userId, $userRole);

            return $this->view('pages/dashboard/overview', compact('overviewData'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra el dashboard de issues
     */
    public function issues()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener datos específicos de issues
            $issuesData = $this->getIssuesData($userId, $userRole);

            return $this->view('pages/dashboard/issues', compact('issuesData'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra el dashboard de blog
     */
    public function blog()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener datos específicos del blog
            $blogData = $this->getBlogData($userId, $userRole);

            return $this->view('pages/dashboard/blog', compact('blogData'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra el dashboard de actividad
     */
    public function activity()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener datos específicos de actividad
            $activityData = $this->getActivityData($userId, $userRole);

            return $this->view('pages/dashboard/activity', compact('activityData'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra el dashboard de usuarios
     */
    public function users()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener datos específicos de usuarios
            $usersData = $this->getUsersData($userId, $userRole);

            return $this->view('pages/dashboard/users', compact('usersData'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra el dashboard de performance
     */
    public function performance()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener datos específicos de performance
            $performanceData = $this->getPerformanceData($userId, $userRole);

            return $this->view('pages/dashboard/performance', compact('performanceData'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra el dashboard de proyectos
     */
    public function projects()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener datos específicos de proyectos
            $projectsData = $this->getProjectsData($userId, $userRole);

            return $this->view('pages/dashboard/projects', compact('projectsData'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra el dashboard de tareas
     */
    public function tasks()
    {
        try {
            $userId = $this->userId();
            $userRole = $this->getUserRole($userId);

            // Obtener datos específicos de tareas
            $tasksData = $this->getTasksData($userId, $userRole);

            return $this->view('pages/dashboard/tasks', compact('tasksData'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Obtiene datos específicos del overview
     */
    private function getOverviewData($userId, $userRole)
    {
        return [
            'total_users' => \App\Models\User::count(),
            'active_users' => \App\Models\User::where('activo', '=', true)->count(),
            'system_uptime' => $this->getSystemUptime(),
            'performance_metrics' => $this->getPerformanceMetrics(),
            'user_activity' => $this->getUserActivityStats($userId),
            'system_health' => $this->getSystemHealthStatus()
        ];
    }

    /**
     * Obtiene datos específicos de issues
     */
    private function getIssuesData($userId, $userRole)
    {
        return [
            'total_issues' => $this->getTotalIssues(),
            'critical_issues' => $this->getCriticalIssues(),
            'open_issues' => $this->getOpenIssues(),
            'resolved_issues' => $this->getResolvedIssues(),
            'recent_issues' => $this->getRecentIssues(),
            'issues_by_priority' => $this->getIssuesByPriority(),
            'resolution_stats' => $this->getResolutionStats()
        ];
    }

    /**
     * Obtiene datos específicos del blog
     */
    private function getBlogData($userId, $userRole)
    {
        return [
            'total_posts' => $this->getTotalBlogPosts(),
            'published_posts' => $this->getPublishedBlogPosts(),
            'draft_posts' => $this->getDraftBlogPosts(),
            'total_views' => $this->getTotalBlogViews(),
            'recent_posts' => $this->getRecentBlogPosts(),
            'top_posts' => $this->getTopBlogPosts(),
            'blog_categories' => $this->getBlogCategories(),
            'engagement_metrics' => $this->getBlogEngagementMetrics()
        ];
    }

    /**
     * Obtiene datos específicos de actividad
     */
    private function getActivityData($userId, $userRole)
    {
        return [
            'active_users' => $this->getActiveUsersCount(),
            'sessions_today' => $this->getSessionsToday(),
            'page_views' => $this->getPageViewsToday(),
            'recent_activity' => $this->getRecentActivity(),
            'traffic_stats' => $this->getTrafficStats(),
            'device_stats' => $this->getDeviceStats(),
            'activity_chart_data' => $this->getActivityChartData()
        ];
    }

    /**
     * Obtiene datos específicos de usuarios
     */
    private function getUsersData($userId, $userRole)
    {
        return [
            'total_users' => \App\Models\User::count(),
            'active_users' => \App\Models\User::where('activo', '=', true)->count(),
            'new_users_today' => $this->getNewUsersToday(),
            'premium_users' => $this->getPremiumUsersCount(),
            'recent_users' => $this->getRecentUsers(),
            'users_by_role' => $this->getUsersByRole(),
            'registration_stats' => $this->getRegistrationStats(),
            'user_activity' => $this->getUserActivityStats($userId)
        ];
    }

    /**
     * Obtiene datos específicos de performance
     */
    private function getPerformanceData($userId, $userRole)
    {
        return [
            'system_uptime' => $this->getSystemUptime(),
            'response_time' => $this->getAverageResponseTime(),
            'cpu_usage' => $this->getCpuUsage(),
            'memory_usage' => $this->getMemoryUsage(),
            'real_time_metrics' => $this->getRealTimeMetrics(),
            'performance_alerts' => $this->getPerformanceAlerts(),
            'network_metrics' => $this->getNetworkMetrics(),
            'component_performance' => $this->getComponentPerformance()
        ];
    }

    /**
     * Obtiene datos específicos de proyectos
     */
    private function getProjectsData($userId, $userRole)
    {
        return [
            'total_projects' => $this->getTotalProjects(),
            'active_projects' => $this->getActiveProjects(),
            'completed_projects' => $this->getCompletedProjects(),
            'overdue_projects' => $this->getOverdueProjects(),
            'budget_utilization' => $this->getBudgetUtilization(),
            'recent_projects' => $this->getRecentProjects(),
            'projects_by_status' => $this->getProjectsByStatus(),
            'team_performance' => $this->getTeamPerformance(),
            'project_metrics' => $this->getProjectMetrics()
        ];
    }

    /**
     * Obtiene datos específicos de tareas
     */
    private function getTasksData($userId, $userRole)
    {
        return [
            'total_tasks' => $this->getTotalTasks(),
            'completed_tasks' => $this->getCompletedTasks(),
            'pending_tasks' => $this->getPendingTasks(),
            'in_progress_tasks' => $this->getInProgressTasks(),
            'overdue_tasks' => $this->getOverdueTasks(),
            'my_tasks' => $this->getMyTasks($userId),
            'tasks_by_priority' => $this->getTasksByPriority(),
            'productivity_metrics' => $this->getProductivityMetrics(),
            'recent_tasks' => $this->getRecentTasks($userId),
            'kanban_data' => $this->getKanbanData($userId)
        ];
    }

    /**
     * Métodos auxiliares para obtener datos específicos
     */
    private function getSystemUptime(): string
    {
        // Calcular uptime basado en la última actividad del sistema
        $lastActivity = Auditoria::orderBy('fecha_accion', 'desc')->first();
        if (!$lastActivity) {
            return '100%';
        }
        
        $uptime = 100; // Asumir 100% si hay actividad reciente
        $hoursSinceLastActivity = now()->diffInHours($lastActivity->fecha_accion);
        
        if ($hoursSinceLastActivity > 24) {
            $uptime = max(0, 100 - ($hoursSinceLastActivity - 24));
        }
        
        return number_format($uptime, 1) . '%';
    }

    private function getPerformanceMetrics(): array
    {
        // Métricas basadas en datos reales de la aplicación
        $totalUsers = User::count();
        $activeUsers = User::where('activo', '=', true)->count();
        $recentActivity = Auditoria::whereDate('fecha_accion', today())->count();
        
        return [
            'total_usuarios' => $totalUsers,
            'usuarios_activos' => $activeUsers,
            'actividad_hoy' => $recentActivity,
            'notificaciones_pendientes' => \App\Models\Notificacion::where('leida', '=', false)->count(),
            'sesiones_activas' => \App\Models\Sesion::where('activa', '=', true)->count()
        ];
    }

    private function getUserActivityStats($userId): array
    {
        $user = User::find($userId);
        if (!$user) {
            return [];
        }
        
        return [
            'login_count' => $this->getUserLoginCount($userId),
            'session_duration' => $this->getAverageSessionDuration($userId),
            'last_activity' => $this->getUserLastActivity($userId),
            'notificaciones_no_leidas' => $user->notificacionesNoLeidas()->count(),
            'estadisticas' => $user->getEstadisticas(),
            'perfil_completo' => $user->tienePerfilCompleto(),
            'porcentaje_perfil' => $user->getPorcentajePerfilCompleto()
        ];
    }

    private function getSystemHealthStatus(): array
    {
        // Estado de salud basado en datos de la aplicación
        $healthChecks = [
            'database' => $this->checkDatabaseHealth(),
            'usuarios_activos' => $this->checkActiveUsersHealth(),
            'notificaciones' => $this->checkNotificationsHealth(),
            'auditoria' => $this->checkAuditHealth()
        ];
        
        $overallStatus = 'healthy';
        $failedChecks = array_filter($healthChecks, fn($status) => $status !== 'online');
        
        if (!empty($failedChecks)) {
            $overallStatus = count($failedChecks) > 2 ? 'critical' : 'warning';
        }
        
        return [
            'status' => $overallStatus,
            'checks' => $healthChecks,
            'last_check' => now()->toISOString()
        ];
    }
    
    private function checkDatabaseHealth(): string
    {
        try {
            User::count();
            return 'online';
        } catch (\Exception $e) {
            return 'offline';
        }
    }
    
    private function checkActiveUsersHealth(): string
    {
        $activeUsers = User::where('activo', '=', true)->count();
        return $activeUsers > 0 ? 'online' : 'warning';
    }
    
    private function checkNotificationsHealth(): string
    {
        try {
            Notificacion::count();
            return 'online';
        } catch (\Exception $e) {
            return 'offline';
        }
    }
    
    private function checkAuditHealth(): string
    {
        try {
            \App\Models\Auditoria::latest()->first();
            return 'online';
        } catch (\Exception $e) {
            return 'offline';
        }
    }

    // Métodos placeholder para issues
    private function getTotalIssues() { return 23; }
    private function getCriticalIssues() { return 3; }
    private function getOpenIssues() { return 15; }
    private function getResolvedIssues() { return 156; }
    private function getRecentIssues() { return []; }
    private function getIssuesByPriority() { return []; }
    private function getResolutionStats() { return []; }

    // Métodos placeholder para blog
    private function getTotalBlogPosts() { return 45; }
    private function getPublishedBlogPosts() { return 42; }
    private function getDraftBlogPosts() { return 3; }
    private function getTotalBlogViews() { return 12847; }
    private function getRecentBlogPosts() { return []; }
    private function getTopBlogPosts() { return []; }
    private function getBlogCategories() { return []; }
    private function getBlogEngagementMetrics() { return []; }

    // Métodos optimizados para actividad usando relaciones del modelo
    private function getActiveUsersCount(): int
    {
        // Usuarios que han iniciado sesión en los últimos 30 días
        return User::where('activo', '=', true)
            ->where('ultimo_login', '>=', now()->subDays(30))
            ->count();
    }
    
    private function getSessionsToday(): int
    {
        // Sesiones iniciadas hoy (basado en auditoría o tabla de sesiones)
        return \App\Models\Sesion::whereDate('fecha_inicio', today())->count();
    }
    
    private function getPageViewsToday(): int
    {
        // Vistas de página hoy (basado en auditoría)
        return \App\Models\Auditoria::where('tabla_afectada', 'usuarios')
            ->where('accion', 'LIKE', '%view%')
            ->whereDate('fecha_accion', today())
            ->count();
    }
    
    private function getRecentActivity(): Collection
    {
        return \App\Models\Auditoria::with(['usuario' => function($query) {
                $query->select('id', 'nombre', 'apellido', 'email');
            }])
            ->where('usuario_id', '!=', null)
            ->orderBy('fecha_accion', 'desc')
            ->limit(20)
            ->get();
    }
    
    private function getTrafficStats(): array
    {
        $last7Days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $sessions = \App\Models\Sesion::whereDate('fecha_inicio', $date)->count();
            $pageViews = \App\Models\Auditoria::whereDate('fecha_accion', $date)->count();
            
            $last7Days[] = [
                'fecha' => $date,
                'sesiones' => $sessions,
                'vistas' => $pageViews
            ];
        }
        
        return [
            'ultimos_7_dias' => $last7Days,
            'sesiones_hoy' => $this->getSessionsToday(),
            'vistas_hoy' => $this->getPageViewsToday(),
            'promedio_diario_sesiones' => round(array_sum(array_column($last7Days, 'sesiones')) / 7, 2)
        ];
    }
    
    private function getDeviceStats(): array
    {
        // Estadísticas de dispositivos basadas en user_agent de auditoría
        $devices = \App\Models\Auditoria::whereNotNull('user_agent')
            ->whereDate('fecha_accion', '>=', now()->subDays(30))
            ->get()
            ->groupBy(function($audit) {
                $userAgent = $audit->user_agent;
                if (strpos($userAgent, 'Mobile') !== false) return 'Mobile';
                if (strpos($userAgent, 'Tablet') !== false) return 'Tablet';
                return 'Desktop';
            });
        
        return [
            'mobile' => $devices->get('Mobile', collect())->count(),
            'tablet' => $devices->get('Tablet', collect())->count(),
            'desktop' => $devices->get('Desktop', collect())->count(),
        ];
    }
    
    private function getActivityChartData(): array
    {
        $last30Days = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $sessions = \App\Models\Sesion::whereDate('fecha_inicio', $date)->count();
            $newUsers = User::whereDate('fecha_registro', $date)->count();
            
            $last30Days[] = [
                'fecha' => $date,
                'sesiones' => $sessions,
                'nuevos_usuarios' => $newUsers
            ];
        }
        
        return $last30Days;
    }

    // Métodos optimizados para usuarios usando relaciones del modelo
    private function getNewUsersToday(): int
    {
        return User::whereDate('fecha_registro', today())->count();
    }
    
    private function getPremiumUsersCount(): int
    {
        // Contar usuarios con nivel superior a 'usuario' o con roles específicos
        return User::where('nivel', '!=', 'usuario')
                   ->orWhere('nivel', '=', 'administrador')
                   ->orWhere('nivel', '=', 'super_admin')
                   ->count();
    }
    
    private function getRecentUsers(): Collection
    {
        return User::with(['roles', 'permisos'])
            ->where('activo', '=', true)
            ->orderBy('fecha_registro', 'desc')
            ->limit(10)
            ->get();
    }
    
    protected function getUsersByRole(string $roleName = null): Collection
    {
        if ($roleName === null) {
            // Devolver usuarios agrupados por rol con estadísticas
            return User::with(['roles' => function($query) {
                $query->select('id', 'nombre', 'codigo', 'color');
            }])->where('activo', '=', true)->get();
        }
        
        // Devolver usuarios del rol específico usando el método padre
        return parent::getUsersByRole($roleName);
    }
    
    private function getRegistrationStats(): array
    {
        $last7Days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $count = User::whereDate('fecha_registro', $date)->count();
            $last7Days[] = [
                'fecha' => $date,
                'registros' => $count
            ];
        }
        
        return [
            'ultimos_7_dias' => $last7Days,
            'total_mes' => User::whereMonth('fecha_registro', now()->month)->count(),
            'total_año' => User::whereYear('fecha_registro', now()->year)->count(),
            'promedio_diario' => round(User::whereYear('fecha_registro', now()->year)->count() / 365, 2)
        ];
    }

    // Métodos placeholder para performance
    private function getAverageResponseTime() { return '245ms'; }
    private function getCpuUsage() { return '45%'; }
    private function getMemoryUsage() { return '2.1GB'; }
    private function getRealTimeMetrics() { return []; }
    private function getPerformanceAlerts() { return []; }
    private function getNetworkMetrics() { return []; }
    private function getComponentPerformance() { return []; }

    // Métodos auxiliares adicionales
    private function getUserLoginCount($userId) { return 15; }
    private function getAverageSessionDuration($userId) { return '23m'; }
    private function getUserLastActivity($userId) { return now()->subMinutes(15); }

    // Métodos para proyectos
    private function getTotalProjects() { return 8; }
    private function getActiveProjects() { return 5; }
    private function getCompletedProjects() { return 12; }
    private function getOverdueProjects() { return 2; }
    private function getBudgetUtilization() { return 78; }
    private function getRecentProjects() { return []; }
    private function getProjectsByStatus() { return []; }
    private function getTeamPerformance() { return []; }
    private function getProjectMetrics() { return []; }

    // Métodos para tareas
    private function getTotalTasks() { return 156; }
    private function getCompletedTasks() { return 156; }
    private function getPendingTasks() { return 24; }
    private function getInProgressTasks() { return 8; }
    private function getOverdueTasks() { return 3; }
    private function getMyTasks($userId) { return []; }
    private function getTasksByPriority() { return []; }
    private function getProductivityMetrics() { return []; }
    private function getRecentTasks($userId) { return []; }
    private function getKanbanData($userId) { return []; }

    /**
     * Obtiene el rol del usuario autenticado
     */
    protected function getUserRole(int $userId): ?string
    {
        try {
            $user = \App\Models\User::with('roles')->find($userId);
            
            if (!$user || $user->roles->isEmpty()) {
                return 'basico'; // Rol por defecto
            }
            
            // Obtener el rol con mayor nivel jerárquico
            $highestRole = $user->roles->sortBy('nivel_jerarquico', SORT_DESC)->first();
            
            return $highestRole->codigo ?? 'basico';
        } catch (Exception $e) {
            error_log('Error getting user role: ' . $e->getMessage());
            return 'basico'; // Rol por defecto en caso de error
        }
    }
}
