<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Notificacion;
use App\Models\User;
use App\Http\Traits\Exportable;
use App\Http\Traits\LiveSearchable;
use App\Http\Traits\Mailable;
use Exception;

/**
 * Notificacion Controller
 * 
 * Maneja todas las operaciones relacionadas con notificaciones:
 * - CRUD de notificaciones
 * - Gestión de usuarios
 * - Estados de lectura
 */
class NotificacionController extends Controller
{
    use Exportable, LiveSearchable, Mailable;
    /**
     * Lista todas las notificaciones del usuario autenticado
     */
    public function index()
    {
        try {
            $userId = $this->userId();
            $search = $this->input('search', '');
            $type = $this->input('type', '');
            $isRead = $this->input('is_read', '');
            $perPage = (int) $this->input('per_page', 15);

            $query = Notificacion::where('usuario_id', '=', $userId);

            if (!empty($search)) {
                $query->where(function($q) use ($search) {
                    $q->where('titulo', 'LIKE', "%{$search}%")
                      ->orWhere('mensaje', 'LIKE', "%{$search}%");
                });
            }

            if (!empty($type)) {
                $query->where('tipo', '=', $type);
            }

            if ($isRead !== '') {
                $query->where('leida', '=', (bool) $isRead);
            }

            $notifications = $query->orderBy('created_at', 'desc')
                                  ->get()
                                  ->toArray();
            
            // Simular paginación simple
            $total = count($notifications);
            $notifications = array_slice($notifications, 0, $perPage);
            
            // Crear objeto de paginación simple
            $notifications = (object) [
                'data' => $notifications,
                'total' => $total,
                'per_page' => $perPage,
                'current_page' => 1,
                'last_page' => ceil($total / $perPage),
                'from' => 1,
                'to' => min($perPage, $total),
                'has_more_pages' => $total > $perPage
            ];

            $unreadCount = $this->getUnreadNotificationsCount($userId);
            $types = Notificacion::select('tipo')
                                ->where('usuario_id', '=', $userId)
                                ->distinct()
                                ->pluck('tipo');

            return $this->view('pages/notifications/index', compact('notifications', 'unreadCount', 'types', 'search', 'type', 'isRead'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra una notificación específica
     */
    public function show(int $id)
    {
        try {
            $userId = $this->userId();
            $notification = Notificacion::where('id', $id)
                                       ->where('usuario_id', '=', $userId)
                                       ->first();
            
            if (!$notification) {
                $this->redirectWithError(url('/notifications'), 'Notificación no encontrada.');
            }

            // Marcar como leída si no lo está
            if (!$notification->leida) {
                $this->markNotificationAsRead($id);
                $notification->refresh();
            }

            return $this->view('notifications.show', compact('notification'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra el formulario de creación
     */
    public function create()
    {
        try {
            $users = User::where('activo', true)->get();
            return $this->view('notifications.create', compact('users'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Almacena una nueva notificación
     */
    public function store()
    {
        try {
            $data = $this->validate([
                'usuario_id' => 'required|exists:usuarios,id',
                'titulo' => 'required|min:2|max:200',
                'mensaje' => 'required|min:5|max:1000',
                'tipo' => 'required|in:info,warning,error,success',
                'prioridad' => 'required|in:low,medium,high,urgent',
                'enlace' => 'nullable|url|max:500',
                'fecha_expiracion' => 'nullable|date|after:now',
            ]);

            $notification = $this->createNotification($data);

            if (!$notification) {
                $this->redirectWithError(url('/notifications/create'), 'Error al crear la notificación.');
            }

            $this->createAuditLog('notification_created', [
                'tabla' => 'notificaciones',
                'registro_id' => $notification->id,
                'datos_nuevos' => $notification->toArray()
            ]);

            $this->redirectWithSuccess(url('/notifications'), 'Notificación creada exitosamente.');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra el formulario de edición
     */
    public function edit(int $id)
    {
        try {
            $notification = Notificacion::find($id);
            
            if (!$notification) {
                $this->redirectWithError(url('/notifications'), 'Notificación no encontrada.');
            }

            $users = User::where('activo', true)->get();

            return $this->view('notifications.edit', compact('notification', 'users'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Actualiza una notificación
     */
    public function update(int $id)
    {
        try {
            $notification = Notificacion::find($id);
            
            if (!$notification) {
                $this->jsonError('Notificación no encontrada.', 404);
            }

            $data = $this->validate([
                'titulo' => 'required|min:2|max:200',
                'mensaje' => 'required|min:5|max:1000',
                'tipo' => 'required|in:info,warning,error,success',
                'prioridad' => 'required|in:low,medium,high,urgent',
                'enlace' => 'nullable|url|max:500',
                'fecha_expiracion' => 'nullable|date|after:now',
            ]);

            $oldData = $notification->toArray();
            $notification->update($data);

            $this->createAuditLog('notification_updated', [
                'tabla' => 'notificaciones',
                'registro_id' => $notification->id,
                'datos_anteriores' => $oldData,
                'datos_nuevos' => $notification->toArray()
            ]);

            $this->jsonSuccess(['message' => 'Notificación actualizada exitosamente.']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'notification_update');
        }
    }

    /**
     * Elimina una notificación
     */
    public function destroy(int $id)
    {
        try {
            $userId = $this->userId();
            $notification = Notificacion::where('id', $id)
                                       ->where('usuario_id', '=', $userId)
                                       ->first();
            
            if (!$notification) {
                $this->jsonError('Notificación no encontrada.', 404);
            }

            $oldData = $notification->toArray();
            $notification->delete();

            $this->createAuditLog('notification_deleted', [
                'tabla' => 'notificaciones',
                'registro_id' => $notification->id,
                'datos_anteriores' => $oldData
            ]);

            $this->jsonSuccess(['message' => 'Notificación eliminada exitosamente.']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'notification_delete');
        }
    }

    /**
     * Marca una notificación como leída
     */
    public function markAsRead(int $id)
    {
        try {
            $userId = $this->userId();
            $success = $this->markNotificationAsRead($id);

            if ($success) {
                $this->jsonSuccess(['message' => 'Notificación marcada como leída.']);
            } else {
                $this->jsonError('Error al marcar la notificación como leída.', 500);
            }
        } catch (Exception $e) {
            $this->handleApiException($e, 'notification_mark_read');
        }
    }

    /**
     * Marca todas las notificaciones como leídas
     */
    public function markAllAsRead()
    {
        try {
            $userId = $this->userId();
            $updated = Notificacion::where('usuario_id', $userId)
                                  ->where('leida', '=', false)
                                  ->update(['leida' => true]);

            $this->createAuditLog('notifications_marked_all_read', [
                'tabla' => 'notificaciones',
                'registro_id' => $userId,
                'datos_nuevos' => ['updated_count' => $updated]
            ]);

            $this->jsonSuccess(['message' => "Se marcaron {$updated} notificaciones como leídas."]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'notifications_mark_all_read');
        }
    }

    /**
     * Obtiene notificaciones no leídas (AJAX)
     */
    public function unread()
    {
        try {
            $userId = $this->userId();
            $notifications = $this->getUserNotifications($userId, 10, false);

            $this->jsonSuccess($notifications);
        } catch (Exception $e) {
            $this->handleApiException($e, 'notifications_unread');
        }
    }

    /**
     * Obtiene el conteo de notificaciones no leídas (AJAX)
     */
    public function unreadCount()
    {
        try {
            $userId = $this->userId();
            $count = $this->getUnreadNotificationsCount($userId);

            $this->jsonSuccess(['count' => $count]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'notifications_unread_count');
        }
    }

    /**
     * Obtiene el conteo de notificaciones no leídas para un usuario
     */
    protected function getUnreadNotificationsCount(int $userId): int
    {
        return Notificacion::where('usuario_id', '=', $userId)
                          ->where('leida', '=', false)
                          ->count();
    }

    /**
     * Obtiene estadísticas de notificaciones (AJAX)
     */
    public function stats()
    {
        try {
            $userId = $this->userId();
            $stats = [
                'total' => Notificacion::where('usuario_id', $userId)->count(),
                'unread' => Notificacion::where('usuario_id', $userId)->where('leida', '=', false)->count(),
                'by_type' => Notificacion::where('usuario_id', $userId)
                                        ->selectRaw('tipo, COUNT(*) as count')
                                        ->groupBy('tipo')
                                        ->pluck('count', 'tipo'),
                'by_priority' => Notificacion::where('usuario_id', $userId)
                                            ->selectRaw('prioridad, COUNT(*) as count')
                                            ->groupBy('prioridad')
                                            ->pluck('count', 'prioridad'),
            ];

            $this->jsonSuccess($stats);
        } catch (Exception $e) {
            $this->handleApiException($e, 'notification_stats');
        }
    }

    /**
     * Exporta notificaciones a CSV
     */
    public function exportCsv()
    {
        try {
            $userId = $this->userId();
            $notifications = Notificacion::where('usuario_id', $userId)->get();
            
            $headers = ['ID', 'Título', 'Mensaje', 'Tipo', 'Prioridad', 'Leída', 'Enlace', 'Fecha Creación', 'Fecha Expiración'];
            
            $data = $notifications->map(function($notification) {
                return [
                    $notification->id,
                    $notification->titulo,
                    $notification->mensaje,
                    $notification->tipo,
                    $notification->prioridad,
                    $notification->leida ? 'Sí' : 'No',
                    $notification->enlace ?? 'No disponible',
                    $notification->created_at->format('d/m/Y H:i:s'),
                    $notification->fecha_expiracion ? $notification->fecha_expiracion->format('d/m/Y H:i:s') : 'No expira'
                ];
            })->toArray();

            $this->exportToCsv($data, $headers, 'notificaciones_' . date('Y-m-d_H-i-s') . '.csv');
        } catch (Exception $e) {
            $this->handleApiException($e, 'notifications_export_csv');
        }
    }

    /**
     * Exporta notificaciones a PDF
     */
    public function exportPdf()
    {
        try {
            $userId = $this->userId();
            $notifications = Notificacion::where('usuario_id', $userId)->get();
            
            $headers = ['ID', 'Título', 'Tipo', 'Prioridad', 'Leída', 'Fecha Creación'];
            
            $data = $notifications->map(function($notification) {
                return [
                    $notification->id,
                    $notification->titulo,
                    $notification->tipo,
                    $notification->prioridad,
                    $notification->leida ? 'Sí' : 'No',
                    $notification->created_at->format('d/m/Y H:i:s')
                ];
            })->toArray();

            $html = $this->generatePdfHtml($data, $headers, 'Reporte de Notificaciones');
            $this->exportToPdf($html, 'notificaciones_' . date('Y-m-d_H-i-s') . '.pdf');
        } catch (Exception $e) {
            $this->handleApiException($e, 'notifications_export_pdf');
        }
    }

    /**
     * Implementa búsqueda específica para el modelo Notificacion
     */
    protected function searchModel(string $query, array $searchFields = [], int $limit = 10, array $additionalFilters = []): array
    {
        return $this->searchNotificationsLive($query, $limit);
    }
}
