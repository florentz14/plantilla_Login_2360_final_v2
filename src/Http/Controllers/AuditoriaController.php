<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Auditoria;
use App\Models\User;
use App\Http\Traits\Exportable;
use App\Http\Traits\LiveSearchable;
use App\Http\Traits\Mailable;
use Exception;

/**
 * Auditoria Controller
 * 
 * Maneja todas las operaciones relacionadas con auditoría:
 * - Visualización de logs de auditoría
 * - Filtros y búsquedas
 * - Exportación de datos
 */
class AuditoriaController extends Controller
{
    use Exportable, LiveSearchable, Mailable;
    /**
     * Lista todos los logs de auditoría
     */
    public function index()
    {
        try {
            $search = $this->input('search', '');
            $action = $this->input('action', '');
            $table = $this->input('table', '');
            $userId = $this->input('user_id', '');
            $dateFrom = $this->input('date_from', '');
            $dateTo = $this->input('date_to', '');
            $perPage = (int) $this->input('per_page', 15);

            $query = Auditoria::with(['usuario']);

            if (!empty($search)) {
                $query->where(function($q) use ($search) {
                    $q->where('accion', 'LIKE', "%{$search}%")
                      ->orWhere('tabla', 'LIKE', "%{$search}%")
                      ->orWhere('ip_address', 'LIKE', "%{$search}%")
                      ->orWhere('user_agent', 'LIKE', "%{$search}%");
                });
            }

            if (!empty($action)) {
                $query->where('accion', $action);
            }

            if (!empty($table)) {
                $query->where('tabla', $table);
            }

            if (!empty($userId)) {
                $query->where('usuario_id', $userId);
            }

            if (!empty($dateFrom)) {
                $query->whereDate('created_at', '>=', $dateFrom);
            }

            if (!empty($dateTo)) {
                $query->whereDate('created_at', '<=', $dateTo);
            }

            $auditLogs = $query->orderBy('created_at', 'desc')
                              ->paginate($perPage);

            $users = User::where('activo', true)->get();
            $actions = Auditoria::select('accion')->distinct()->pluck('accion');
            $tables = Auditoria::select('tabla')->distinct()->pluck('tabla');

            $stats = [
                'total' => Auditoria::count(),
                'today' => Auditoria::whereDate('created_at', today())->count(),
                'this_week' => Auditoria::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                'this_month' => Auditoria::whereMonth('created_at', now()->month)->count(),
            ];

            return $this->view('audit.index', compact('auditLogs', 'users', 'actions', 'tables', 'stats', 'search', 'action', 'table', 'userId', 'dateFrom', 'dateTo'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra un log de auditoría específico
     */
    public function show(int $id)
    {
        try {
            $auditLog = Auditoria::with(['usuario'])->find($id);
            
            if (!$auditLog) {
                $this->redirectWithError(url('/audit'), 'Log de auditoría no encontrado.');
            }

            return $this->view('audit.show', compact('auditLog'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Obtiene logs de auditoría por usuario (AJAX)
     */
    public function byUser(int $userId)
    {
        try {
            $auditLogs = $this->getUserAuditLogs($userId);

            $this->jsonSuccess($auditLogs);
        } catch (Exception $e) {
            $this->handleApiException($e, 'audit_by_user');
        }
    }

    /**
     * Obtiene logs de auditoría por tabla (AJAX)
     */
    public function byTable(string $table)
    {
        try {
            $auditLogs = Auditoria::where('tabla', $table)
                                 ->with(['usuario'])
                                 ->orderBy('created_at', 'desc')
                                 ->limit(50)
                                 ->get();

            $this->jsonSuccess($auditLogs);
        } catch (Exception $e) {
            $this->handleApiException($e, 'audit_by_table');
        }
    }

    /**
     * Obtiene logs de auditoría por acción (AJAX)
     */
    public function byAction(string $action)
    {
        try {
            $auditLogs = Auditoria::where('accion', $action)
                                 ->with(['usuario'])
                                 ->orderBy('created_at', 'desc')
                                 ->limit(50)
                                 ->get();

            $this->jsonSuccess($auditLogs);
        } catch (Exception $e) {
            $this->handleApiException($e, 'audit_by_action');
        }
    }

    /**
     * Obtiene estadísticas de auditoría (AJAX)
     */
    public function stats()
    {
        try {
            $stats = [
                'total' => Auditoria::count(),
                'today' => Auditoria::whereDate('created_at', today())->count(),
                'this_week' => Auditoria::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                'this_month' => Auditoria::whereMonth('created_at', now()->month)->count(),
                'by_action' => Auditoria::selectRaw('accion, COUNT(*) as count')
                                       ->groupBy('accion')
                                       ->orderBy('count', 'desc')
                                       ->pluck('count', 'accion'),
                'by_table' => Auditoria::selectRaw('tabla, COUNT(*) as count')
                                      ->groupBy('tabla')
                                      ->orderBy('count', 'desc')
                                      ->pluck('count', 'tabla'),
                'by_user' => Auditoria::with('usuario')
                                     ->selectRaw('usuario_id, COUNT(*) as count')
                                     ->groupBy('usuario_id')
                                     ->orderBy('count', 'desc')
                                     ->limit(10)
                                     ->get()
                                     ->map(function($item) {
                                         return [
                                             'user' => $item->usuario ? $item->usuario->nombre . ' ' . $item->usuario->apellido : 'Usuario eliminado',
                                             'count' => $item->count
                                         ];
                                     }),
            ];

            $this->jsonSuccess($stats);
        } catch (Exception $e) {
            $this->handleApiException($e, 'audit_stats');
        }
    }

    /**
     * Exporta logs de auditoría
     */
    public function export()
    {
        try {
            $format = $this->input('format', 'csv');
            $dateFrom = $this->input('date_from', '');
            $dateTo = $this->input('date_to', '');

            $query = Auditoria::with(['usuario']);

            if (!empty($dateFrom)) {
                $query->whereDate('created_at', '>=', $dateFrom);
            }

            if (!empty($dateTo)) {
                $query->whereDate('created_at', '<=', $dateTo);
            }

            $auditLogs = $query->orderBy('created_at', 'desc')->get();

            if ($format === 'csv') {
                $this->exportToCsv($auditLogs);
            } elseif ($format === 'json') {
                $this->exportToJson($auditLogs);
            } else {
                $this->jsonError('Formato de exportación no válido.', 400);
            }
        } catch (Exception $e) {
            $this->handleApiException($e, 'audit_export');
        }
    }

    /**
     * Limpia logs de auditoría antiguos
     */
    public function cleanup()
    {
        try {
            $days = (int) $this->input('days', 90);
            $deleted = Auditoria::where('created_at', '<', now()->subDays($days))->delete();

            $this->createAuditLog('audit_cleanup', [
                'tabla' => 'auditoria',
                'registro_id' => null,
                'datos_nuevos' => ['deleted_count' => $deleted, 'days' => $days]
            ]);

            $this->jsonSuccess(['message' => "Se eliminaron {$deleted} logs de auditoría antiguos."]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'audit_cleanup');
        }
    }

    /**
     * Exporta logs a CSV
     */
    private function exportToCsv($auditLogs)
    {
        $filename = 'audit_logs_' . date('Y-m-d_H-i-s') . '.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // Headers
        fputcsv($output, [
            'ID', 'Usuario', 'Acción', 'Tabla', 'Registro ID', 'IP', 'User Agent', 'Fecha'
        ]);
        
        // Data
        foreach ($auditLogs as $log) {
            fputcsv($output, [
                $log->id,
                $log->usuario ? $log->usuario->nombre . ' ' . $log->usuario->apellido : 'Usuario eliminado',
                $log->accion,
                $log->tabla,
                $log->registro_id,
                $log->ip_address,
                $log->user_agent,
                $log->created_at->format('Y-m-d H:i:s')
            ]);
        }
        
        fclose($output);
        exit;
    }

    /**
     * Exporta logs a JSON
     */
    private function exportToJson($auditLogs)
    {
        $filename = 'audit_logs_' . date('Y-m-d_H-i-s') . '.json';
        
        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $data = $auditLogs->map(function($log) {
            return [
                'id' => $log->id,
                'usuario' => $log->usuario ? $log->usuario->nombre . ' ' . $log->usuario->apellido : 'Usuario eliminado',
                'accion' => $log->accion,
                'tabla' => $log->tabla,
                'registro_id' => $log->registro_id,
                'ip_address' => $log->ip_address,
                'user_agent' => $log->user_agent,
                'fecha' => $log->created_at->format('Y-m-d H:i:s'),
                'datos_anteriores' => $log->datos_anteriores,
                'datos_nuevos' => $log->datos_nuevos
            ];
        });
        
        echo json_encode($data, JSON_PRETTY_PRINT);
        exit;
    }

    /**
     * Búsqueda en tiempo real de logs de auditoría
     */
    public function liveSearch()
    {
        try {
            $query = $this->input('q', '');
            $limit = (int) $this->input('limit', 10);

            if (empty($query)) {
                $this->jsonSuccess([]);
            }

            $results = $this->searchAuditLogsLive($query, $limit);

            $this->jsonSuccess([
                'results' => $results,
                'query' => $query,
                'total' => count($results)
            ]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'audit_logs_live_search');
        }
    }

    /**
     * Búsqueda de logs de auditoría en tiempo real
     */
    protected function searchAuditLogsLive(string $query, int $limit = 10): array
    {
        try {
            $logs = Auditoria::with('usuario')
                ->where(function($q) use ($query) {
                    $q->where('accion', 'LIKE', "%{$query}%")
                      ->orWhere('tabla', 'LIKE', "%{$query}%")
                      ->orWhere('ip_address', 'LIKE', "%{$query}%")
                      ->orWhereHas('usuario', function($userQuery) use ($query) {
                          $userQuery->where('nombre', 'LIKE', "%{$query}%")
                                   ->orWhere('apellido', 'LIKE', "%{$query}%")
                                   ->orWhere('email', 'LIKE', "%{$query}%");
                      });
                })
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get();

            return $logs->map(function($log) {
                return [
                    'id' => $log->id,
                    'text' => $log->accion . ' - ' . $log->tabla,
                    'value' => $log->id,
                    'usuario' => $log->usuario ? $log->usuario->nombre . ' ' . $log->usuario->apellido : 'Sistema',
                    'fecha' => $log->created_at->format('d/m/Y H:i:s'),
                    'ip' => $log->ip_address
                ];
            })->toArray();
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Implementa búsqueda específica para el modelo Auditoria
     */
    protected function searchModel(string $query, array $searchFields = [], int $limit = 10, array $additionalFilters = []): array
    {
        return $this->searchAuditLogsLive($query, $limit);
    }
}
