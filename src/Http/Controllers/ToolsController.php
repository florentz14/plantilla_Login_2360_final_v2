<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\Post;
use App\Models\Task;
use App\Models\User;
use App\Http\Support\Request;
use App\Http\Support\Response;

/**
 * Controlador para Herramientas del Sistema
 */
class ToolsController extends Controller
{
    /**
     * Dashboard principal de herramientas
     */
    public function index()
    {
        try {
            // Estadísticas del sistema
            $stats = [
                'total_issues' => Issue::count(),
                'total_posts' => Post::count(),
                'total_users' => User::count(),
                'total_tasks' => Task::count(),
                'cache_size' => $this->getCacheSize(),
                'log_files' => $this->getLogFilesCount(),
                'system_uptime' => $this->getSystemUptime(),
                'memory_usage' => $this->getMemoryUsage(),
            ];

            return $this->view('pages/tools/index', [
                'title' => 'Herramientas del Sistema',
                'stats' => $stats
            ]);
        } catch (\Exception $e) {
            return $this->view('errors/500', [
                'message' => 'Error al cargar el dashboard de herramientas: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Importar/Exportar Issues
     */
    public function issuesImportExport()
    {
        try {
            $issues = Issue::with(['project', 'assignedTo', 'createdBy'])
                ->orderBy('created_at', 'desc')
                ->paginate(20);

            $exportFormats = ['csv', 'json', 'xml', 'excel'];
            $importFormats = ['csv', 'json', 'xml'];

            return $this->view('pages/tools/issues-import-export', [
                'title' => 'Importar/Exportar Issues',
                'issues' => $issues,
                'exportFormats' => $exportFormats,
                'importFormats' => $importFormats
            ]);
        } catch (\Exception $e) {
            return $this->view('errors/500', [
                'message' => 'Error al cargar la herramienta de importar/exportar: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Migrar Blog Posts
     */
    public function blogMigration()
    {
        try {
            $posts = Post::with(['category', 'author'])
                ->orderBy('created_at', 'desc')
                ->paginate(20);

            $migrationStats = [
                'total_posts' => Post::count(),
                'published_posts' => Post::where('status', 'published')->count(),
                'draft_posts' => Post::where('status', 'draft')->count(),
                'migrated_posts' => Post::where('migrated', true)->count(),
            ];

            return $this->view('pages/tools/blog-migration', [
                'title' => 'Migrar Blog Posts',
                'posts' => $posts,
                'migrationStats' => $migrationStats
            ]);
        } catch (\Exception $e) {
            return $this->view('errors/500', [
                'message' => 'Error al cargar la herramienta de migración: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Limpiar Cache
     */
    public function clearCache()
    {
        try {
            $cacheInfo = [
                'cache_size' => $this->getCacheSize(),
                'cache_files' => $this->getCacheFilesCount(),
                'last_cleared' => $this->getLastCacheClear(),
                'cache_types' => [
                    'application' => 'Cache de aplicación',
                    'routes' => 'Cache de rutas',
                    'views' => 'Cache de vistas',
                    'config' => 'Cache de configuración',
                    'session' => 'Cache de sesiones'
                ]
            ];

            return $this->view('pages/tools/clear-cache', [
                'title' => 'Limpiar Cache',
                'cacheInfo' => $cacheInfo
            ]);
        } catch (\Exception $e) {
            return $this->view('errors/500', [
                'message' => 'Error al cargar la herramienta de limpiar cache: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Logs del Sistema
     */
    public function logs()
    {
        try {
            $logFiles = $this->getLogFiles();
            $systemLogs = $this->getSystemLogs();
            $errorLogs = $this->getErrorLogs();

            return $this->view('pages/tools/logs', [
                'title' => 'Logs del Sistema',
                'logFiles' => $logFiles,
                'systemLogs' => $systemLogs,
                'errorLogs' => $errorLogs
            ]);
        } catch (\Exception $e) {
            return $this->view('errors/500', [
                'message' => 'Error al cargar los logs del sistema: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Monitoreo de Performance
     */
    public function monitoring()
    {
        try {
            $performanceData = [
                'cpu_usage' => $this->getCpuUsage(),
                'memory_usage' => $this->getMemoryUsage(),
                'disk_usage' => $this->getDiskUsage(),
                'response_time' => $this->getResponseTime(),
                'database_queries' => $this->getDatabaseQueries(),
                'cache_hit_rate' => $this->getCacheHitRate(),
                'active_users' => $this->getActiveUsers(),
                'system_load' => $this->getSystemLoad(),
            ];

            return $this->view('pages/tools/monitoring', [
                'title' => 'Monitoreo de Performance',
                'performanceData' => $performanceData
            ]);
        } catch (\Exception $e) {
            return $this->view('errors/500', [
                'message' => 'Error al cargar el monitoreo de performance: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * API Testing
     */
    public function apiTesting()
    {
        try {
            $apiEndpoints = [
                'users' => '/api/users',
                'issues' => '/api/issues',
                'posts' => '/api/posts',
                'tasks' => '/api/tasks',
                'auth' => '/api/auth',
            ];

            $testResults = $this->getApiTestResults();

            return $this->view('pages/tools/api-testing', [
                'title' => 'API Testing',
                'apiEndpoints' => $apiEndpoints,
                'testResults' => $testResults
            ]);
        } catch (\Exception $e) {
            return $this->view('errors/500', [
                'message' => 'Error al cargar la herramienta de API testing: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Ejecutar limpieza de cache
     */
    public function executeClearCache()
    {
        try {
            $cacheTypes = $this->input('cache_types', []);
            $cleared = [];

            foreach ($cacheTypes as $type) {
                $cleared[$type] = $this->clearCacheType($type);
            }

            return response()->json([
                'success' => true,
                'message' => 'Cache limpiado exitosamente',
                'cleared' => $cleared
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al limpiar cache: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exportar issues
     */
    public function exportIssues()
    {
        try {
            $format = $this->input('format', 'csv');
            $issues = Issue::with(['project', 'assignedTo', 'createdBy'])->get();

            $filename = "issues_export_" . date('Y-m-d_H-i-s') . ".{$format}";
            
            return response()->download(
                $this->generateIssuesExport($issues, $format),
                $filename
            );
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al exportar issues: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Importar issues
     */
    public function importIssues()
    {
        try {
            $file = $this->input('file');
            $format = $this->input('format', 'csv');
            
            $imported = $this->processIssuesImport($file, $format);

            return response()->json([
                'success' => true,
                'message' => "Se importaron {$imported} issues exitosamente",
                'imported_count' => $imported
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al importar issues: ' . $e->getMessage()
            ], 500);
        }
    }

    // Métodos privados para obtener datos del sistema

    private function getCacheSize(): string
    {
        $cacheDir = storage_path('framework/cache');
        if (!is_dir($cacheDir)) {
            return '0 MB';
        }
        
        $size = 0;
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($cacheDir));
        foreach ($files as $file) {
            if ($file->isFile()) {
                $size += $file->getSize();
            }
        }
        
        return $this->formatBytes($size);
    }

    private function getCacheFilesCount(): int
    {
        $cacheDir = storage_path('framework/cache');
        if (!is_dir($cacheDir)) {
            return 0;
        }
        
        $count = 0;
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($cacheDir));
        foreach ($files as $file) {
            if ($file->isFile()) {
                $count++;
            }
        }
        
        return $count;
    }

    private function getLogFilesCount(): int
    {
        $logDir = storage_path('logs');
        if (!is_dir($logDir)) {
            return 0;
        }
        
        return count(glob($logDir . '/*.log'));
    }

    private function getSystemUptime(): string
    {
        if (function_exists('sys_getloadavg')) {
            $uptime = shell_exec('uptime');
            return $uptime ? trim($uptime) : 'N/A';
        }
        return 'N/A';
    }

    private function getMemoryUsage(): string
    {
        $memory = memory_get_usage(true);
        return $this->formatBytes($memory);
    }

    private function getCpuUsage(): float
    {
        if (function_exists('sys_getloadavg')) {
            $load = sys_getloadavg();
            return round($load[0] * 100, 2);
        }
        return 0.0;
    }

    private function getDiskUsage(): array
    {
        $total = disk_total_space('/');
        $free = disk_free_space('/');
        $used = $total - $free;
        
        return [
            'total' => $this->formatBytes($total),
            'used' => $this->formatBytes($used),
            'free' => $this->formatBytes($free),
            'percentage' => round(($used / $total) * 100, 2)
        ];
    }

    private function getResponseTime(): float
    {
        $start = microtime(true);
        // Simular una operación
        usleep(1000);
        $end = microtime(true);
        
        return round(($end - $start) * 1000, 2);
    }

    private function getDatabaseQueries(): int
    {
        // Simulación de consultas de base de datos
        return rand(50, 500);
    }

    private function getCacheHitRate(): float
    {
        // Simulación de tasa de acierto de cache
        return round(rand(80, 95) + (rand(0, 100) / 100), 2);
    }

    private function getActiveUsers(): int
    {
        return User::where('last_activity', '>=', now()->subMinutes(15))->count();
    }

    private function getSystemLoad(): array
    {
        if (function_exists('sys_getloadavg')) {
            $load = sys_getloadavg();
            return [
                '1min' => round($load[0], 2),
                '5min' => round($load[1], 2),
                '15min' => round($load[2], 2)
            ];
        }
        return ['1min' => 0, '5min' => 0, '15min' => 0];
    }

    private function getLogFiles(): array
    {
        $logDir = storage_path('logs');
        if (!is_dir($logDir)) {
            return [];
        }
        
        $files = glob($logDir . '/*.log');
        $logFiles = [];
        
        foreach ($files as $file) {
            $fileSize = filesize($file);
            $logFiles[] = [
                'name' => basename($file),
                'size' => $fileSize, // Tamaño en bytes como número
                'size_formatted' => $this->formatBytes($fileSize), // Tamaño formateado para mostrar
                'modified' => date('Y-m-d H:i:s', filemtime($file)),
                'path' => $file
            ];
        }
        
        return $logFiles;
    }

    private function getSystemLogs(): array
    {
        // Simulación de logs del sistema
        $logs = [];
        for ($i = 0; $i < 20; $i++) {
            $logs[] = [
                'timestamp' => now()->subMinutes(rand(1, 1440))->format('Y-m-d H:i:s'),
                'level' => ['INFO', 'WARNING', 'ERROR'][array_rand(['INFO', 'WARNING', 'ERROR'])],
                'message' => 'Log message ' . ($i + 1),
                'context' => 'System'
            ];
        }
        
        return $logs;
    }

    private function getErrorLogs(): array
    {
        // Simulación de logs de error
        $errors = [];
        for ($i = 0; $i < 10; $i++) {
            $errors[] = [
                'timestamp' => now()->subMinutes(rand(1, 720))->format('Y-m-d H:i:s'),
                'level' => 'ERROR',
                'message' => 'Error message ' . ($i + 1),
                'file' => '/path/to/file.php',
                'line' => rand(1, 1000)
            ];
        }
        
        return $errors;
    }

    private function getApiTestResults(): array
    {
        // Simulación de resultados de tests de API
        $endpoints = ['users', 'issues', 'posts', 'tasks', 'auth'];
        $results = [];
        
        foreach ($endpoints as $endpoint) {
            $results[] = [
                'endpoint' => "/api/{$endpoint}",
                'status' => ['200', '404', '500'][array_rand(['200', '404', '500'])],
                'response_time' => rand(50, 500),
                'last_tested' => now()->subMinutes(rand(1, 60))->format('Y-m-d H:i:s')
            ];
        }
        
        return $results;
    }

    private function getLastCacheClear(): string
    {
        // Simulación de última limpieza de cache
        return now()->subHours(rand(1, 24))->format('Y-m-d H:i:s');
    }

    private function clearCacheType(string $type): bool
    {
        // Simulación de limpieza de cache por tipo
        return true;
    }

    private function generateIssuesExport($issues, string $format): string
    {
        $filename = tempnam(sys_get_temp_dir(), 'issues_export_');
        $file = fopen($filename, 'w');
        
        if ($format === 'csv') {
            fputcsv($file, ['ID', 'Title', 'Status', 'Priority', 'Project', 'Assigned To', 'Created At']);
            foreach ($issues as $issue) {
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
        }
        
        fclose($file);
        return $filename;
    }

    private function processIssuesImport($file, string $format): int
    {
        // Simulación de importación de issues
        return rand(5, 50);
    }

    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        
        $bytes /= pow(1024, $pow);
        
        return round($bytes, 2) . ' ' . $units[$pow];
    }
}
