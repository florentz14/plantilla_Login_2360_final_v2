<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\User;
use App\Http\Traits\Exportable;
use App\Http\Traits\LiveSearchable;
use App\Http\Traits\Mailable;
use Exception;

/**
 * Contact Controller
 * 
 * Maneja todas las operaciones relacionadas con mensajes de contacto
 */
class ContactController extends Controller
{
    use Exportable, LiveSearchable, Mailable;
    /**
     * Lista todos los mensajes de contacto
     */
    public function index()
    {
        try {
            $filters = [
                'status' => $this->input('status', ''),
                'priority' => $this->input('priority', ''),
                'message_type' => $this->input('message_type', ''),
                'assigned_to' => $this->input('assigned_to', ''),
                'is_read' => $this->input('is_read', ''),
                'search' => $this->input('search', ''),
            ];

            $perPage = (int) $this->input('per_page', 15);
            $messages = $this->getContactMessages($filters, $perPage);
            $stats = $this->getContactMessageStats();

            $users = User::where('activo', true)
                        ->whereIn('nivel', ['moderador', 'administrador', 'super_admin'])
                        ->get();

            return $this->view('contact.index', compact('messages', 'stats', 'users', 'filters'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra un mensaje específico
     */
    public function show(int $id)
    {
        try {
            $message = ContactMessage::with(['assignedUser', 'replies', 'attachments'])->find($id);
            
            if (!$message) {
                $this->redirectWithError(url('/contact'), 'Mensaje no encontrado.');
            }

            if (!$message->is_read) {
                $this->markContactMessageAsRead($id);
            }

            $users = User::where('activo', true)
                        ->whereIn('nivel', ['moderador', 'administrador', 'super_admin'])
                        ->get();

            return $this->view('contact.show', compact('message', 'users'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Almacena un nuevo mensaje de contacto
     */
    public function store()
    {
        try {
            $data = $this->validate([
                'name' => 'required|min:2|max:100',
                'email' => 'required|email|max:100',
                'phone' => 'nullable|min:10|max:15',
                'subject' => 'required|min:5|max:200',
                'message' => 'required|min:10|max:5000',
                'message_type' => 'required|in:inquiry,support,complaint,feedback,other',
                'priority' => 'required|in:low,medium,high,urgent',
            ]);

            $message = $this->createContactMessage($data);

            if (!$message) {
                $this->redirectWithError(url('/contact/create'), 'Error al enviar el mensaje.');
            }

            $this->createAuditLog('contact_message_created', [
                'tabla' => 'contact_messages',
                'registro_id' => $message->id,
                'datos_nuevos' => $message->toArray()
            ]);

            $this->redirectWithSuccess(url('/contact'), 'Mensaje enviado exitosamente.');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Actualiza un mensaje de contacto
     */
    public function update(int $id)
    {
        try {
            $message = ContactMessage::find($id);
            
            if (!$message) {
                $this->jsonError('Mensaje no encontrado.', 404);
            }

            $data = $this->validate([
                'status' => 'required|in:new,in_progress,replied,resolved,closed,spam',
                'priority' => 'required|in:low,medium,high,urgent',
                'assigned_to' => 'nullable|exists:usuarios,id',
            ]);

            $oldData = $message->toArray();
            $message->update($data);

            $this->createAuditLog('contact_message_updated', [
                'tabla' => 'contact_messages',
                'registro_id' => $message->id,
                'datos_anteriores' => $oldData,
                'datos_nuevos' => $message->toArray()
            ]);

            $this->jsonSuccess(['message' => 'Mensaje actualizado exitosamente.']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'contact_message_update');
        }
    }

    /**
     * Elimina un mensaje de contacto
     */
    public function destroy(int $id)
    {
        try {
            $message = ContactMessage::find($id);
            
            if (!$message) {
                $this->jsonError('Mensaje no encontrado.', 404);
            }

            $oldData = $message->toArray();
            $message->delete();

            $this->createAuditLog('contact_message_deleted', [
                'tabla' => 'contact_messages',
                'registro_id' => $message->id,
                'datos_anteriores' => $oldData
            ]);

            $this->jsonSuccess(['message' => 'Mensaje eliminado exitosamente.']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'contact_message_delete');
        }
    }

    /**
     * Asigna un mensaje a un usuario
     */
    public function assign(int $id)
    {
        try {
            $message = ContactMessage::find($id);
            $userId = $this->input('user_id');

            if (!$message || !$userId) {
                $this->jsonError('Mensaje o usuario no encontrado.', 404);
            }

            $success = $this->assignContactMessage($id, $userId);

            if ($success) {
                $this->createAuditLog('contact_message_assigned', [
                    'tabla' => 'contact_messages',
                    'registro_id' => $message->id,
                    'datos_nuevos' => ['assigned_to' => $userId]
                ]);

                $this->jsonSuccess(['message' => 'Mensaje asignado exitosamente.']);
            } else {
                $this->jsonError('Error al asignar el mensaje.', 500);
            }
        } catch (Exception $e) {
            $this->handleApiException($e, 'contact_message_assignment');
        }
    }

    /**
     * Marca un mensaje como leído
     */
    public function markAsRead(int $id)
    {
        try {
            $success = $this->markContactMessageAsRead($id);

            if ($success) {
                $this->jsonSuccess(['message' => 'Mensaje marcado como leído.']);
            } else {
                $this->jsonError('Error al marcar el mensaje como leído.', 500);
            }
        } catch (Exception $e) {
            $this->handleApiException($e, 'contact_message_mark_read');
        }
    }

    /**
     * Obtiene estadísticas de mensajes (AJAX)
     */
    public function stats()
    {
        try {
            $stats = $this->getContactMessageStats();
            $this->jsonSuccess($stats);
        } catch (Exception $e) {
            $this->handleApiException($e, 'contact_message_stats');
        }
    }

    /**
     * Exporta mensajes de contacto a CSV
     */
    public function exportCsv()
    {
        try {
            $messages = ContactMessage::with(['assignedUser'])->get();
            
            $headers = ['ID', 'Nombre', 'Email', 'Teléfono', 'Asunto', 'Tipo', 'Prioridad', 'Estado', 'Asignado a', 'Leído', 'Fecha Creación'];
            
            $data = $messages->map(function($message) {
                return [
                    $message->id,
                    $message->name,
                    $message->email,
                    $message->phone ?? 'No proporcionado',
                    $message->subject,
                    $message->message_type,
                    $message->priority,
                    $message->status,
                    $message->assignedUser ? $message->assignedUser->nombre . ' ' . $message->assignedUser->apellido : 'Sin asignar',
                    $message->is_read ? 'Sí' : 'No',
                    $message->created_at->format('d/m/Y H:i:s')
                ];
            })->toArray();

            $this->exportToCsv($data, $headers, 'mensajes_contacto_' . date('Y-m-d_H-i-s') . '.csv');
        } catch (Exception $e) {
            $this->handleApiException($e, 'contact_messages_export_csv');
        }
    }

    /**
     * Exporta mensajes de contacto a PDF
     */
    public function exportPdf()
    {
        try {
            $messages = ContactMessage::with(['assignedUser'])->get();
            
            $headers = ['ID', 'Nombre', 'Email', 'Asunto', 'Tipo', 'Prioridad', 'Estado', 'Asignado a', 'Leído'];
            
            $data = $messages->map(function($message) {
                return [
                    $message->id,
                    $message->name,
                    $message->email,
                    $message->subject,
                    $message->message_type,
                    $message->priority,
                    $message->status,
                    $message->assignedUser ? $message->assignedUser->nombre . ' ' . $message->assignedUser->apellido : 'Sin asignar',
                    $message->is_read ? 'Sí' : 'No'
                ];
            })->toArray();

            $html = $this->generatePdfHtml($data, $headers, 'Reporte de Mensajes de Contacto');
            $this->exportToPdf($html, 'mensajes_contacto_' . date('Y-m-d_H-i-s') . '.pdf');
        } catch (Exception $e) {
            $this->handleApiException($e, 'contact_messages_export_pdf');
        }
    }

    /**
     * Búsqueda en tiempo real de mensajes de contacto
     */
    public function liveSearch()
    {
        try {
            $query = $this->input('q', '');
            $limit = (int) $this->input('limit', 10);

            if (empty($query)) {
                $this->jsonSuccess([]);
            }

            $results = $this->searchContactMessagesLive($query, $limit);

            $this->jsonSuccess([
                'results' => $results,
                'query' => $query,
                'total' => count($results)
            ]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'contact_messages_live_search');
        }
    }

    /**
     * Envía notificación por email cuando se crea un mensaje de contacto
     */
    protected function sendContactNotification(array $contactMessage): bool
    {
        try {
            // Enviar notificación a administradores
            $adminSuccess = $this->sendContactNotificationEmail($contactMessage);
            
            // Enviar confirmación al usuario
            $userSuccess = $this->sendContactConfirmationEmail($contactMessage);
            
            return $adminSuccess && $userSuccess;
        } catch (Exception $e) {
            error_log('Contact notification error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Implementa búsqueda específica para el modelo ContactMessage
     */
    protected function searchModel(string $query, array $searchFields = [], int $limit = 10, array $additionalFilters = []): array
    {
        return $this->searchContactMessagesLive($query, $limit);
    }
}
