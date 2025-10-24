<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Post;
use App\Models\Category;
use App\Models\Task;
use App\Models\Incident;
use App\Models\Comment;
use App\Models\UsuarioRole;
use App\Http\Support\Request;
use App\Http\Support\Response;

/**
 * Controlador para Reportes y Analytics
 */
class ReportController extends Controller
{
    /**
     * Dashboard principal de reportes
     */
    public function index()
    {
        try {
            // Estadísticas generales
            $stats = [
                'users' => [
                    'total' => User::count(),
                    'active' => User::where('activo', '=', true)->count(),
                    'new_this_month' => User::where('fecha_registro', '>=', now()->startOfMonth())->count(),
                ],
                'posts' => [
                    'total' => Post::count(),
                    'published' => Post::where('status', 'published')->count(),
                    'draft' => Post::where('status', 'draft')->count(),
                ],
                'issues' => [
                    'total' => Incident::count(),
                    'open' => Incident::whereHas('status', function($q) {
                        $q->whereIn('name', ['New', 'Assigned', 'In Progress', 'Reopened']);
                    })->count(),
                    'closed' => Incident::whereHas('status', function($q) {
                        $q->whereIn('name', ['Resolved', 'Closed', 'Duplicate', 'Invalid']);
                    })->count(),
                ],
                'tasks' => [
                    'total' => Task::count(),
                    'completed' => Task::where('status', 'completed')->count(),
                    'pending' => Task::where('status', 'pending')->count(),
                ]
            ];

            return $this->view('pages/reports/index', [
                'title' => 'Reportes y Analytics',
                'stats' => $stats
            ]);
        } catch (\Exception $e) {
            return $this->view('errors/500', [
                'message' => 'Error al cargar el dashboard de reportes: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Reporte de usuarios
     */
    public function users()
    {
        try {
            $users = User::with(['roles', 'permissions'])
                ->orderBy('fecha_registro', 'desc')
                ->paginate(20);

            // Estadísticas de usuarios
            $userStats = [
                'total' => User::count(),
                'active' => User::where('activo', '=', true)->count(),
                'inactive' => User::where('activo', '=', false)->count(),
                'new_this_week' => User::where('fecha_registro', '>=', now()->subWeek())->count(),
                'new_this_month' => User::where('fecha_registro', '>=', now()->startOfMonth())->count(),
            ];

            // Usuarios por rol (simplificado)
            $usersByRole = collect([
                ['name' => 'Administrador', 'count' => UsuarioRole::where('activo', '=', true)->where('rol_id', 1)->count()],
                ['name' => 'Usuario', 'count' => UsuarioRole::where('activo', '=', true)->where('rol_id', 2)->count()],
                ['name' => 'Moderador', 'count' => UsuarioRole::where('activo', '=', true)->where('rol_id', 3)->count()],
            ]);

            return $this->view('pages/reports/users', [
                'title' => 'Reporte de Usuarios',
                'users' => $users,
                'userStats' => $userStats,
                'usersByRole' => $usersByRole
            ]);
        } catch (\Exception $e) {
            return $this->view('errors/500', [
                'message' => 'Error al cargar el reporte de usuarios: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Estadísticas de issues
     */
    public function issues()
    {
        try {
            $issues = Incident::with(['project', 'assignedTo', 'createdBy'])
                ->orderBy('created_at', 'desc')
                ->paginate(20);

            // Estadísticas de issues
            $issueStats = [
                'total' => Incident::count(),
                'open' => Incident::whereHas('status', function($q) {
                    $q->whereIn('name', ['New', 'Assigned', 'In Progress', 'Reopened']);
                })->count(),
                'in_progress' => Incident::whereHas('status', function($q) {
                    $q->where('name', 'In Progress');
                })->count(),
                'closed' => Incident::whereHas('status', function($q) {
                    $q->whereIn('name', ['Resolved', 'Closed', 'Duplicate', 'Invalid']);
                })->count(),
                'critical' => Incident::whereHas('priority', function($q) {
                    $q->whereIn('name', ['Critical', 'Blocker']);
                })->count(),
                'high' => Incident::whereHas('priority', function($q) {
                    $q->where('name', 'High');
                })->count(),
                'medium' => Incident::whereHas('priority', function($q) {
                    $q->where('name', 'Medium');
                })->count(),
                'low' => Incident::whereHas('priority', function($q) {
                    $q->where('name', 'Low');
                })->count(),
            ];

            // Issues por estado - Usando colección para evitar problemas de binding
            $issuesByStatus = collect([
                ['status' => 'New', 'count' => Incident::whereHas('status', function($q) { $q->where('name', 'New'); })->count()],
                ['status' => 'Assigned', 'count' => Incident::whereHas('status', function($q) { $q->where('name', 'Assigned'); })->count()],
                ['status' => 'In Progress', 'count' => Incident::whereHas('status', function($q) { $q->where('name', 'In Progress'); })->count()],
                ['status' => 'Resolved', 'count' => Incident::whereHas('status', function($q) { $q->where('name', 'Resolved'); })->count()],
                ['status' => 'Closed', 'count' => Incident::whereHas('status', function($q) { $q->where('name', 'Closed'); })->count()],
                ['status' => 'Reopened', 'count' => Incident::whereHas('status', function($q) { $q->where('name', 'Reopened'); })->count()],
            ]);

            // Issues por prioridad - Usando colección para evitar problemas de binding
            $issuesByPriority = collect([
                ['priority' => 'Low', 'count' => Incident::whereHas('priority', function($q) { $q->where('name', 'Low'); })->count()],
                ['priority' => 'Medium', 'count' => Incident::whereHas('priority', function($q) { $q->where('name', 'Medium'); })->count()],
                ['priority' => 'High', 'count' => Incident::whereHas('priority', function($q) { $q->where('name', 'High'); })->count()],
                ['priority' => 'Critical', 'count' => Incident::whereHas('priority', function($q) { $q->where('name', 'Critical'); })->count()],
                ['priority' => 'Blocker', 'count' => Incident::whereHas('priority', function($q) { $q->where('name', 'Blocker'); })->count()],
            ]);

            return $this->view('pages/reports/issues', [
                'title' => 'Estadísticas de Issues',
                'issues' => $issues,
                'issueStats' => $issueStats,
                'issuesByStatus' => $issuesByStatus,
                'issuesByPriority' => $issuesByPriority
            ]);
        } catch (\Exception $e) {
            return $this->view('errors/500', [
                'message' => 'Error al cargar las estadísticas de issues: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Analytics del blog
     */
    public function blog()
    {
        try {
            $posts = Post::with(['category', 'author'])
                ->orderBy('published_at', 'desc')
                ->paginate(20);

            // Estadísticas del blog
            $blogStats = [
                'total_posts' => Post::count(),
                'published' => Post::where('status', 'published')->count(),
                'draft' => Post::where('status', 'draft')->count(),
                'total_views' => Post::sum('views_count'),
                'total_likes' => Post::sum('likes_count'),
                'total_comments' => Post::sum('comments_count'),
            ];

            // Posts por categoría
            $postsByCategory = Post::join('post_categories', 'posts.id', '=', 'post_categories.post_id')
                ->join('categories', 'post_categories.category_id', '=', 'categories.id')
                ->selectRaw('categories.name, COUNT(*) as count')
                ->groupBy('categories.id', 'categories.name')
                ->get();

            // Posts más populares
            $popularPosts = Post::where('status', 'published')
                ->orderBy('views_count', 'desc')
                ->limit(10)
                ->get();

            return $this->view('pages/reports/blog', [
                'title' => 'Analytics del Blog',
                'posts' => $posts,
                'blogStats' => $blogStats,
                'postsByCategory' => $postsByCategory,
                'popularPosts' => $popularPosts
            ]);
        } catch (\Exception $e) {
            return $this->view('errors/500', [
                'message' => 'Error al cargar los analytics del blog: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Actividad del sistema
     */
    public function activity()
    {
        try {
            // Estadísticas de actividad
            $activityStats = [
                'users_online' => User::where('last_activity', '>=', now()->subMinutes(15))->count(),
                'new_users_today' => User::whereDate('fecha_registro', today())->count(),
                'new_posts_today' => Post::whereDate('created_at', today())->count(),
                'new_issues_today' => Incident::whereDate('created_at', today())->count(),
                'new_tasks_today' => Task::whereDate('created_at', today())->count(),
                'new_comments_today' => Comment::whereDate('created_at', today())->count(),
            ];

            // Actividad reciente
            $recentActivity = collect();

            // Usuarios recientes
            $recentUsers = User::orderBy('fecha_registro', 'desc')->limit(5)->get();
            foreach ($recentUsers as $user) {
                $recentActivity->push([
                    'type' => 'user_created',
                    'message' => "Nuevo usuario: {$user->name}",
                    'timestamp' => $user->fecha_registro,
                    'icon' => 'bi-person-plus',
                    'color' => 'blue'
                ]);
            }

            // Posts recientes
            $recentPosts = Post::orderBy('created_at', 'desc')->limit(5)->get();
            foreach ($recentPosts as $post) {
                $recentActivity->push([
                    'type' => 'post_created',
                    'message' => "Nuevo post: {$post->title}",
                    'timestamp' => $post->created_at,
                    'icon' => 'bi-file-text',
                    'color' => 'green'
                ]);
            }

            // Issues recientes
            $recentIssues = Incident::with(['status', 'priority'])->orderBy('created_at', 'desc')->limit(5)->get();
            foreach ($recentIssues as $issue) {
                $recentActivity->push([
                    'type' => 'issue_created',
                    'message' => "Nuevo issue: {$issue->title}",
                    'timestamp' => $issue->created_at,
                    'icon' => 'bi-exclamation-triangle',
                    'color' => 'red'
                ]);
            }

            // Ordenar por timestamp
            $recentActivity = $recentActivity->sortByDesc('timestamp')->take(20);

            return $this->view('pages/reports/activity', [
                'title' => 'Actividad del Sistema',
                'activityStats' => $activityStats,
                'recentActivity' => $recentActivity
            ]);
        } catch (\Exception $e) {
            return $this->view('errors/500', [
                'message' => 'Error al cargar la actividad del sistema: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Exportar reporte a CSV
     */
    public function export($type)
    {
        try {
            $filename = "reporte_{$type}_" . date('Y-m-d_H-i-s') . '.csv';
            
            switch ($type) {
                case 'users':
                    $data = User::all();
                    break;
                case 'issues':
                    $data = Incident::with(['project', 'assignee', 'status', 'priority'])->get();
                    break;
                case 'posts':
                    $data = Post::with(['category', 'author'])->get();
                    break;
                default:
                    throw new \InvalidArgumentException("Tipo de reporte no válido: {$type}");
            }

            // Generar CSV
            $csv = $this->generateCSV($data, $type);
            
            return response()->download($csv, $filename);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Generar CSV
     */
    private function generateCSV($data, $type)
    {
        $filename = tempnam(sys_get_temp_dir(), 'report_');
        $file = fopen($filename, 'w');

        // Headers según el tipo
        switch ($type) {
            case 'users':
                fputcsv($file, ['ID', 'Nombre', 'Email', 'Activo', 'Creado']);
                foreach ($data as $user) {
                    fputcsv($file, [
                        $user->id,
                        $user->name,
                        $user->email,
                        $user->activo ? 'Sí' : 'No',
                        $user->fecha_registro
                    ]);
                }
                break;
            case 'issues':
                fputcsv($file, ['ID', 'Título', 'Estado', 'Prioridad', 'Proyecto', 'Asignado', 'Creado']);
                foreach ($data as $issue) {
                    fputcsv($file, [
                        $issue->id,
                        $issue->title,
                        $issue->status,
                        $issue->priority,
                        $issue->project->name ?? 'N/A',
                        $issue->assignedTo->name ?? 'N/A',
                        $issue->created_at->format('Y-m-d H:i:s')
                    ]);
                }
                break;
            case 'posts':
                fputcsv($file, ['ID', 'Título', 'Estado', 'Categoría', 'Autor', 'Vistas', 'Creado']);
                foreach ($data as $post) {
                    fputcsv($file, [
                        $post->id,
                        $post->title,
                        $post->status,
                        $post->category->name ?? 'N/A',
                        $post->author->name ?? 'N/A',
                        $post->views_count,
                        $post->created_at->format('Y-m-d H:i:s')
                    ]);
                }
                break;
        }

        fclose($file);
        return $filename;
    }
}
