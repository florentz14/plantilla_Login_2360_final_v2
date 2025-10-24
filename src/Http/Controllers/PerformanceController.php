<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Post;
use App\Models\Issue;
use App\Models\Task;
use App\Models\Comment;
use App\Http\Support\Request;
use App\Http\Support\Database;

/**
 * Controlador para Monitoreo de Performance
 */
class PerformanceController extends Controller
{
    /**
     * Dashboard principal de performance
     */
    public function index()
    {
        try {
            // Métricas de rendimiento del sistema
            $performanceMetrics = $this->getSystemMetrics();
            
            // Métricas de base de datos
            $databaseMetrics = $this->getDatabaseMetrics();
            
            // Métricas de uso de memoria
            $memoryMetrics = $this->getMemoryMetrics();
            
            // Métricas de tiempo de respuesta
            $responseMetrics = $this->getResponseMetrics();

            return $this->view('pages/performance/index', [
                'title' => 'Monitoreo de Performance',
                'performanceMetrics' => $performanceMetrics,
                'databaseMetrics' => $databaseMetrics,
                'memoryMetrics' => $memoryMetrics,
                'responseMetrics' => $responseMetrics
            ]);
        } catch (\Exception $e) {
            return $this->view('errors/500', [
                'message' => 'Error al cargar el monitoreo de performance: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Métricas del sistema
     */
    public function system()
    {
        try {
            $systemMetrics = $this->getSystemMetrics();
            
            return $this->view('pages/performance/system', [
                'title' => 'Métricas del Sistema',
                'systemMetrics' => $systemMetrics
            ]);
        } catch (\Exception $e) {
            return $this->view('errors/500', [
                'message' => 'Error al cargar las métricas del sistema: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Métricas de base de datos
     */
    public function database()
    {
        try {
            $databaseMetrics = $this->getDatabaseMetrics();
            
            return $this->view('pages/performance/database', [
                'title' => 'Métricas de Base de Datos',
                'databaseMetrics' => $databaseMetrics
            ]);
        } catch (\Exception $e) {
            return $this->view('errors/500', [
                'message' => 'Error al cargar las métricas de base de datos: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Métricas de memoria
     */
    public function memory()
    {
        try {
            $memoryMetrics = $this->getMemoryMetrics();
            
            return $this->view('pages/performance/memory', [
                'title' => 'Métricas de Memoria',
                'memoryMetrics' => $memoryMetrics
            ]);
        } catch (\Exception $e) {
            return $this->view('errors/500', [
                'message' => 'Error al cargar las métricas de memoria: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Métricas de tiempo de respuesta
     */
    public function response()
    {
        try {
            $responseMetrics = $this->getResponseMetrics();
            
            return $this->view('pages/performance/response', [
                'title' => 'Métricas de Tiempo de Respuesta',
                'responseMetrics' => $responseMetrics
            ]);
        } catch (\Exception $e) {
            return $this->view('errors/500', [
                'message' => 'Error al cargar las métricas de tiempo de respuesta: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Obtener métricas del sistema
     */
    private function getSystemMetrics()
    {
        return [
            'php_version' => PHP_VERSION,
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Desconocido',
            'operating_system' => php_uname('s') . ' ' . php_uname('r'),
            'uptime' => $this->getSystemUptime(),
            'load_average' => $this->getLoadAverage(),
            'cpu_usage' => $this->getCpuUsage(),
            'disk_usage' => $this->getDiskUsage(),
            'network_connections' => $this->getNetworkConnections(),
        ];
    }

    /**
     * Obtener métricas de base de datos
     */
    private function getDatabaseMetrics()
    {
        try {
            $db = Database::getInstance();
            $stats = $db->getStats();
            
            return [
                'connection_status' => $db->isConnected() ? 'Conectado' : 'Desconectado',
                'queries_executed' => $stats['queries_executed'],
                'total_execution_time' => $stats['total_execution_time'],
                'average_execution_time' => $stats['average_execution_time'],
                'slow_queries_count' => $stats['slow_queries_count'],
                'database_name' => $stats['database_name'],
                'driver' => $stats['driver'],
                'last_query_time' => $stats['last_query_time'],
            ];
        } catch (\Exception $e) {
            return [
                'connection_status' => 'Error',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Obtener métricas de memoria
     */
    private function getMemoryMetrics()
    {
        return [
            'memory_limit' => ini_get('memory_limit'),
            'memory_usage' => $this->formatBytes(memory_get_usage(true)),
            'memory_peak' => $this->formatBytes(memory_get_peak_usage(true)),
            'memory_usage_percent' => round((memory_get_usage(true) / $this->parseBytes(ini_get('memory_limit'))) * 100, 2),
            'available_memory' => $this->formatBytes($this->parseBytes(ini_get('memory_limit')) - memory_get_usage(true)),
        ];
    }

    /**
     * Obtener métricas de tiempo de respuesta
     */
    private function getResponseMetrics()
    {
        $startTime = $_SERVER['REQUEST_TIME_FLOAT'] ?? microtime(true);
        $currentTime = microtime(true);
        
        return [
            'request_time' => round(($currentTime - $startTime) * 1000, 2) . ' ms',
            'max_execution_time' => ini_get('max_execution_time') . 's',
            'time_limit' => ini_get('max_execution_time'),
            'current_time' => date('Y-m-d H:i:s'),
            'timezone' => date_default_timezone_get(),
        ];
    }

    /**
     * Obtener uptime del sistema
     */
    private function getSystemUptime()
    {
        if (function_exists('shell_exec')) {
            $uptime = shell_exec('uptime');
            return $uptime ? trim($uptime) : 'No disponible';
        }
        return 'No disponible';
    }

    /**
     * Obtener carga promedio del sistema
     */
    private function getLoadAverage()
    {
        if (function_exists('sys_getloadavg')) {
            $load = sys_getloadavg();
            return $load ? implode(', ', $load) : 'No disponible';
        }
        return 'No disponible';
    }

    /**
     * Obtener uso de CPU
     */
    private function getCpuUsage()
    {
        if (function_exists('shell_exec')) {
            $cpu = shell_exec("top -l 1 | grep 'CPU usage'");
            return $cpu ? trim($cpu) : 'No disponible';
        }
        return 'No disponible';
    }

    /**
     * Obtener uso de disco
     */
    private function getDiskUsage()
    {
        $total = disk_total_space('.');
        $free = disk_free_space('.');
        $used = $total - $free;
        
        return [
            'total' => $this->formatBytes($total),
            'used' => $this->formatBytes($used),
            'free' => $this->formatBytes($free),
            'usage_percent' => round(($used / $total) * 100, 2)
        ];
    }

    /**
     * Obtener conexiones de red
     */
    private function getNetworkConnections()
    {
        if (function_exists('shell_exec')) {
            $connections = shell_exec('netstat -an | wc -l');
            return $connections ? (int)trim($connections) : 'No disponible';
        }
        return 'No disponible';
    }

    /**
     * Formatear bytes a formato legible
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }

    /**
     * Parsear string de bytes a número
     */
    private function parseBytes($size)
    {
        $unit = preg_replace('/[^bkmgtpezy]/i', '', $size);
        $size = preg_replace('/[^0-9\.]/', '', $size);
        
        if ($unit) {
            return round($size * pow(1024, stripos('bkmgtpezy', $unit[0])));
        }
        
        return round($size);
    }
}
