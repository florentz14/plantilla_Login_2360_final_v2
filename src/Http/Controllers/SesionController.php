<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Sesion;
use App\Models\User;
use App\Http\Traits\Exportable;
use App\Http\Traits\LiveSearchable;
use App\Http\Traits\Mailable;
use Exception;

/**
 * Sesion Controller
 * 
 * Maneja todas las operaciones relacionadas con sesiones:
 * - Visualización de sesiones activas
 * - Gestión de sesiones de usuarios
 * - Invalidación de sesiones
 */
class SesionController extends Controller
{
    use Exportable, LiveSearchable, Mailable;
    /**
     * Lista todas las sesiones activas
     */
    public function index()
    {
        try {
            $search = $this->input('search', '');
            $userId = $this->input('user_id', '');
            $perPage = (int) $this->input('per_page', 15);

            $query = Sesion::with(['usuario']);

            if (!empty($search)) {
                $query->where(function($q) use ($search) {
                    $q->where('ip_address', 'LIKE', "%{$search}%")
                      ->orWhere('user_agent', 'LIKE', "%{$search}%")
                      ->orWhereHas('usuario', function($userQuery) use ($search) {
                          $userQuery->where('nombre', 'LIKE', "%{$search}%")
                                   ->orWhere('apellido', 'LIKE', "%{$search}%")
                                   ->orWhere('email', 'LIKE', "%{$search}%");
                      });
                });
            }

            if (!empty($userId)) {
                $query->where('usuario_id', $userId);
            }

            $sessions = $query->where('activa', true)
                             ->orderBy('last_activity', 'desc')
                             ->paginate($perPage);

            $users = User::where('activo', true)->get();

            $stats = [
                'total' => Sesion::where('activa', true)->count(),
                'unique_users' => Sesion::where('activa', true)->distinct('usuario_id')->count(),
                'expired' => Sesion::where('activa', true)
                                  ->where('expires_at', '<', now())
                                  ->count(),
            ];

            return $this->view('sessions.index', compact('sessions', 'users', 'stats', 'search', 'userId'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra una sesión específica
     */
    public function show(int $id)
    {
        try {
            $session = Sesion::with(['usuario'])->find($id);
            
            if (!$session) {
                $this->redirectWithError(url('/sessions'), 'Sesión no encontrada.');
            }

            return $this->view('sessions.show', compact('session'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Obtiene sesiones de un usuario específico (AJAX)
     */
    public function byUser(int $userId)
    {
        try {
            $sessions = $this->getUserSessions($userId);

            $this->jsonSuccess($sessions);
        } catch (Exception $e) {
            $this->handleApiException($e, 'sessions_by_user');
        }
    }

    /**
     * Invalida una sesión específica
     */
    public function invalidate(int $id)
    {
        try {
            $session = Sesion::find($id);
            
            if (!$session) {
                $this->jsonError('Sesión no encontrada.', 404);
            }

            $oldData = $session->toArray();
            $session->update(['activa' => false]);

            $this->createAuditLog('session_invalidated', [
                'tabla' => 'sesiones',
                'registro_id' => $session->id,
                'datos_anteriores' => $oldData,
                'datos_nuevos' => $session->toArray()
            ]);

            $this->jsonSuccess(['message' => 'Sesión invalidada exitosamente.']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'session_invalidate');
        }
    }

    /**
     * Invalida todas las sesiones de un usuario
     */
    public function invalidateUserSessions(int $userId, bool $exceptCurrent = true): bool
    {
        try {
            $sessions = Sesion::where('usuario_id', $userId)
                             ->where('activa', true)
                             ->get();

            $invalidatedCount = 0;
            foreach ($sessions as $session) {
                $session->update(['activa' => false]);
                $invalidatedCount++;
            }

            $this->createAuditLog('user_sessions_invalidated', [
                'tabla' => 'sesiones',
                'registro_id' => $userId,
                'datos_nuevos' => ['invalidated_count' => $invalidatedCount]
            ]);

            $this->jsonSuccess(['message' => "Se invalidaron {$invalidatedCount} sesiones del usuario."]);
            return true;
        } catch (Exception $e) {
            $this->handleApiException($e, 'user_sessions_invalidate');
            return false;
        }
    }

    /**
     * Invalida todas las sesiones excepto la actual
     */
    public function invalidateOthers()
    {
        try {
            $currentSessionId = $this->input('current_session_id');
            $userId = $this->userId();

            if (!$currentSessionId) {
                $this->jsonError('ID de sesión actual requerido.', 400);
            }

            $sessions = Sesion::where('usuario_id', $userId)
                             ->where('activa', true)
                             ->where('id', '!=', $currentSessionId)
                             ->get();

            $invalidatedCount = 0;
            foreach ($sessions as $session) {
                $session->update(['activa' => false]);
                $invalidatedCount++;
            }

            $this->createAuditLog('other_sessions_invalidated', [
                'tabla' => 'sesiones',
                'registro_id' => $userId,
                'datos_nuevos' => ['invalidated_count' => $invalidatedCount]
            ]);

            $this->jsonSuccess(['message' => "Se invalidaron {$invalidatedCount} sesiones."]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'other_sessions_invalidate');
        }
    }

    /**
     * Limpia sesiones expiradas
     */
    public function cleanup()
    {
        try {
            $expiredSessions = Sesion::where('activa', true)
                                    ->where('expires_at', '<', now())
                                    ->get();

            $cleanedCount = 0;
            foreach ($expiredSessions as $session) {
                $session->update(['activa' => false]);
                $cleanedCount++;
            }

            $this->createAuditLog('sessions_cleanup', [
                'tabla' => 'sesiones',
                'registro_id' => null,
                'datos_nuevos' => ['cleaned_count' => $cleanedCount]
            ]);

            $this->jsonSuccess(['message' => "Se limpiaron {$cleanedCount} sesiones expiradas."]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'sessions_cleanup');
        }
    }

    /**
     * Obtiene estadísticas de sesiones (AJAX)
     */
    public function stats()
    {
        try {
            $stats = [
                'total' => Sesion::where('activa', true)->count(),
                'unique_users' => Sesion::where('activa', true)->distinct('usuario_id')->count(),
                'expired' => Sesion::where('activa', true)
                                  ->where('expires_at', '<', now())
                                  ->count(),
                'by_user' => Sesion::with('usuario')
                                  ->where('activa', true)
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
            $this->handleApiException($e, 'session_stats');
        }
    }

    /**
     * Obtiene la sesión actual del usuario autenticado
     */
    public function current()
    {
        try {
            $userId = $this->userId();
            $currentSession = Sesion::where('usuario_id', $userId)
                                   ->where('activa', true)
                                   ->orderBy('last_activity', 'desc')
                                   ->first();

            if (!$currentSession) {
                $this->jsonError('Sesión actual no encontrada.', 404);
            }

            $this->jsonSuccess($currentSession);
        } catch (Exception $e) {
            $this->handleApiException($e, 'current_session');
        }
    }

    /**
     * Exporta sesiones a CSV
     */
    public function exportCsv()
    {
        try {
            $sessions = Sesion::with(['usuario'])->get();
            
            $headers = ['ID', 'Usuario', 'IP', 'User Agent', 'Activa', 'Última Actividad', 'Expira', 'Fecha Creación'];
            
            $data = $sessions->map(function($session) {
                return [
                    $session->id,
                    $session->usuario ? $session->usuario->nombre . ' ' . $session->usuario->apellido : 'Usuario eliminado',
                    $session->ip_address,
                    $session->user_agent,
                    $session->activa ? 'Sí' : 'No',
                    $session->last_activity ? $session->last_activity->format('d/m/Y H:i:s') : 'N/A',
                    $session->expires_at ? $session->expires_at->format('d/m/Y H:i:s') : 'N/A',
                    $session->created_at->format('d/m/Y H:i:s')
                ];
            })->toArray();

            $this->exportToCsv($data, $headers, 'sesiones_' . date('Y-m-d_H-i-s') . '.csv');
        } catch (Exception $e) {
            $this->handleApiException($e, 'sessions_export_csv');
        }
    }

    /**
     * Exporta sesiones a PDF
     */
    public function exportPdf()
    {
        try {
            $sessions = Sesion::with(['usuario'])->get();
            
            $headers = ['ID', 'Usuario', 'IP', 'Activa', 'Última Actividad', 'Expira'];
            
            $data = $sessions->map(function($session) {
                return [
                    $session->id,
                    $session->usuario ? $session->usuario->nombre . ' ' . $session->usuario->apellido : 'Usuario eliminado',
                    $session->ip_address,
                    $session->activa ? 'Sí' : 'No',
                    $session->last_activity ? $session->last_activity->format('d/m/Y H:i:s') : 'N/A',
                    $session->expires_at ? $session->expires_at->format('d/m/Y H:i:s') : 'N/A'
                ];
            })->toArray();

            $html = $this->generatePdfHtml($data, $headers, 'Reporte de Sesiones');
            $this->exportToPdf($html, 'sesiones_' . date('Y-m-d_H-i-s') . '.pdf');
        } catch (Exception $e) {
            $this->handleApiException($e, 'sessions_export_pdf');
        }
    }

    /**
     * Búsqueda de sesiones en tiempo real
     */
    protected function searchSessionsLive(string $query, int $limit = 10): array
    {
        try {
            $sessions = Sesion::with('usuario')
                ->where(function($q) use ($query) {
                    $q->where('ip_address', 'LIKE', "%{$query}%")
                      ->orWhere('user_agent', 'LIKE', "%{$query}%")
                      ->orWhereHas('usuario', function($userQuery) use ($query) {
                          $userQuery->where('nombre', 'LIKE', "%{$query}%")
                                   ->orWhere('apellido', 'LIKE', "%{$query}%")
                                   ->orWhere('email', 'LIKE', "%{$query}%");
                      });
                })
                ->orderBy('last_activity', 'desc')
                ->limit($limit)
                ->get();

            return $sessions->map(function($session) {
                return [
                    'id' => $session->id,
                    'text' => $session->usuario ? $session->usuario->nombre . ' ' . $session->usuario->apellido : 'Usuario eliminado',
                    'value' => $session->id,
                    'usuario' => $session->usuario ? $session->usuario->nombre . ' ' . $session->usuario->apellido : 'Usuario eliminado',
                    'ip' => $session->ip_address,
                    'activa' => $session->activa,
                    'fecha' => $session->last_activity ? $session->last_activity->format('d/m/Y H:i:s') : 'N/A'
                ];
            })->toArray();
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Implementa búsqueda específica para el modelo Sesion
     */
    protected function searchModel(string $query, array $searchFields = [], int $limit = 10, array $additionalFilters = []): array
    {
        return $this->searchSessionsLive($query, $limit);
    }
}
