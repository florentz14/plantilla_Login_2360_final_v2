<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ConfiguracionUsuario;
use Exception;

/**
 * Profile Controller
 * 
 * Maneja todas las operaciones relacionadas con perfiles de usuario:
 * - Visualización y edición de perfil
 * - Cambio de contraseña
 * - Configuración de usuario
 * - Gestión de avatar
 */
class ProfileController extends Controller
{
    /**
     * Muestra el perfil del usuario autenticado (método index)
     */
    public function index()
    {
        return $this->show();
    }

    /**
     * Muestra el perfil del usuario autenticado
     */
    public function show()
    {
        try {
            $userId = $this->userId();
            if (!$userId) {
                $this->redirectToRoute('login');
            }

            $user = $this->getUserWithRelations($userId);
            $stats = $this->getUserStats($userId);
            $notifications = $this->getUserNotifications($userId, 10);
            $recentActivities = $this->getUserAuditLogs($userId, 10);

            return $this->view('pages/users/profiles/show', compact('user', 'stats', 'notifications', 'recentActivities'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra el formulario de edición de perfil
     */
    public function edit()
    {
        try {
            $userId = $this->userId();
            if (!$userId) {
                $this->redirectToRoute('login');
            }

            $user = $this->getUserWithRelations($userId);
            $departments = $this->getDepartments();
            $positions = $this->getAllPositions();

            return $this->view('profile.edit', compact('user', 'departments', 'positions'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Actualiza el perfil del usuario
     */
    public function update()
    {
        try {
            $userId = $this->userId();
            if (!$userId) {
                $this->redirectToRoute('login');
            }

            $data = $this->validate([
                'nombre' => 'required|min:2|max:50',
                'apellido' => 'required|min:2|max:50',
                'telefono' => 'nullable|min:10|max:15',
                'fecha_nac' => 'nullable|date|before:today',
                'sexo' => 'nullable|in:M,F,O',
                'estado_civil' => 'nullable|in:Soltero,Casado,Divorciado,Viudo,Union Libre',
                'ocupacion' => 'nullable|max:100',
                'empresa' => 'nullable|max:100',
                'telefono_alternativo' => 'nullable|min:10|max:15',
                'timezone' => 'required|max:50',
                'idioma' => 'required|max:10',
            ]);

            $success = $this->updateUserProfile($userId, $data);

            if ($success) {
                $this->createAuditLog('profile_updated', [
                    'tabla' => 'usuarios',
                    'registro_id' => $userId,
                    'datos_nuevos' => $data
                ]);

                $this->redirectWithSuccess(url('/profile'), 'Perfil actualizado exitosamente.');
            } else {
                $this->redirectWithError(url('/profile/edit'), 'Error al actualizar el perfil.');
            }
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra el formulario de cambio de contraseña
     */
    public function changePassword()
    {
        try {
            $userId = $this->userId();
            if (!$userId) {
                $this->redirectToRoute('login');
            }

            return $this->view('profile.change-password');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Actualiza la contraseña del usuario
     */
    public function updatePassword()
    {
        try {
            $userId = $this->userId();
            if (!$userId) {
                $this->redirectToRoute('login');
            }

            $data = $this->validate([
                'current_password' => 'required',
                'password' => 'required|min:8|confirmed',
            ]);

            $user = User::find($userId);
            if (!$user->checkPassword($data['current_password'])) {
                $this->redirectWithError(url('/profile/change-password'), 'La contraseña actual es incorrecta.');
            }

            $user->update(['password' => $data['password']]);

            $this->createAuditLog('password_changed', [
                'tabla' => 'usuarios',
                'registro_id' => $userId
            ]);

            $this->redirectWithSuccess(url('/profile'), 'Contraseña actualizada exitosamente.');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra la configuración del usuario
     */
    public function settings()
    {
        try {
            $userId = $this->userId();
            if (!$userId) {
                $this->redirectToRoute('login');
            }

            $user = User::find($userId);
            $config = $user->configuracion;

            if (!$config) {
                $config = ConfiguracionUsuario::create([
                    'usuario_id' => $userId,
                    'notificaciones_email' => true,
                    'notificaciones_push' => true,
                    'tema' => 'light',
                    'idioma' => 'es',
                    'timezone' => 'America/Santo_Domingo',
                ]);
            }

            return $this->view('profile.settings', compact('user', 'config'));
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Actualiza la configuración del usuario
     */
    public function updateSettings()
    {
        try {
            $userId = $this->userId();
            if (!$userId) {
                $this->redirectToRoute('login');
            }

            $data = $this->validate([
                'notificaciones_email' => 'boolean',
                'notificaciones_push' => 'boolean',
                'tema' => 'required|in:light,dark,auto',
                'idioma' => 'required|in:es,en,fr',
                'timezone' => 'required|max:50',
                'mostrar_online' => 'boolean',
                'permitir_mensajes' => 'boolean',
            ]);

            $user = User::find($userId);
            $config = $user->configuracion;

            if ($config) {
                $config->update($data);
            } else {
                ConfiguracionUsuario::create(array_merge($data, ['usuario_id' => $userId]));
            }

            $this->createAuditLog('settings_updated', [
                'tabla' => 'configuracion_usuarios',
                'registro_id' => $userId,
                'datos_nuevos' => $data
            ]);

            $this->redirectWithSuccess(url('/profile/settings'), 'Configuración actualizada exitosamente.');
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Sube un avatar para el usuario
     */
    public function uploadAvatar()
    {
        try {
            $userId = $this->userId();
            if (!$userId) {
                $this->jsonError('Usuario no autenticado.', 401);
            }

            if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
                $this->jsonError('Error al subir el archivo.', 400);
            }

            $user = User::find($userId);
            $filename = $user->subirAvatar($_FILES['avatar']);

            $this->createAuditLog('avatar_uploaded', [
                'tabla' => 'usuarios',
                'registro_id' => $userId,
                'datos_nuevos' => ['avatar' => $filename]
            ]);

            $this->jsonSuccess([
                'message' => 'Avatar actualizado exitosamente.',
                'avatar_url' => $user->avatar_url
            ]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'avatar_upload');
        }
    }

    /**
     * Actualiza el avatar de un usuario específico (para el componente UploadAvatar)
     */
    public function updateAvatar($userId)
    {
        // Debug: Verificar que el método se está ejecutando
        file_put_contents(
            __DIR__ . '/../../../../storage/logs/avatar_debug.log', 
            "METHOD CALLED: updateAvatar with userId: $userId at " . date('Y-m-d H:i:s') . "\n", 
            FILE_APPEND | LOCK_EX
        );
        
        // Respuesta simple para debug
        header('Content-Type: application/json');
        echo json_encode([
            'message' => 'Avatar upload method called successfully',
            'userId' => $userId,
            'timestamp' => date('Y-m-d H:i:s'),
            'success' => true
        ]);
        exit;
    }

    /**
     * Elimina el avatar del usuario
     */
    public function deleteAvatar()
    {
        try {
            $userId = $this->userId();
            if (!$userId) {
                $this->jsonError('Usuario no autenticado.', 401);
            }

            $user = User::find($userId);
            $user->eliminarAvatar();

            $this->createAuditLog('avatar_deleted', [
                'tabla' => 'usuarios',
                'registro_id' => $userId
            ]);

            $this->jsonSuccess(['message' => 'Avatar eliminado exitosamente.']);
        } catch (Exception $e) {
            $this->handleApiException($e, 'avatar_delete');
        }
    }

    /**
     * Obtiene las notificaciones del usuario (AJAX)
     */
    public function notifications()
    {
        try {
            $userId = $this->userId();
            if (!$userId) {
                $this->jsonError('Usuario no autenticado.', 401);
            }

            $notifications = $this->getUserNotifications($userId, 20);
            $unreadCount = $this->getUnreadNotificationsCount($userId);

            $this->jsonSuccess([
                'notifications' => $notifications,
                'unread_count' => $unreadCount
            ]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'user_notifications');
        }
    }

    /**
     * Marca una notificación como leída (AJAX)
     */
    public function markNotificationAsRead(int $notificationId): bool
    {
        try {
            $userId = $this->userId();
            if (!$userId) {
                $this->jsonError('Usuario no autenticado.', 401);
            }

            $success = parent::markNotificationAsRead($notificationId);

            if ($success) {
                $this->jsonSuccess(['message' => 'Notificación marcada como leída.']);
            } else {
                $this->jsonError('Error al marcar la notificación como leída.', 500);
            }
        } catch (Exception $e) {
            $this->handleApiException($e, 'mark_notification_read');
        }
    }

    /**
     * Obtiene las sesiones del usuario (AJAX)
     */
    public function sessions()
    {
        try {
            $userId = $this->userId();
            if (!$userId) {
                $this->jsonError('Usuario no autenticado.', 401);
            }

            $sessions = $this->getUserSessions($userId);

            $this->jsonSuccess($sessions);
        } catch (Exception $e) {
            $this->handleApiException($e, 'user_sessions');
        }
    }

    /**
     * Invalida todas las sesiones del usuario excepto la actual
     */
    public function invalidateSessions()
    {
        try {
            $userId = $this->userId();
            if (!$userId) {
                $this->jsonError('Usuario no autenticado.', 401);
            }

            $success = $this->invalidateUserSessions($userId, true);

            if ($success) {
                $this->createAuditLog('sessions_invalidated', [
                    'tabla' => 'sesiones',
                    'registro_id' => $userId
                ]);

                $this->jsonSuccess(['message' => 'Sesiones invalidadas exitosamente.']);
            } else {
                $this->jsonError('Error al invalidar las sesiones.', 500);
            }
        } catch (Exception $e) {
            $this->handleApiException($e, 'invalidate_sessions');
        }
    }

    /**
     * Obtiene estadísticas del perfil (AJAX)
     */
    public function stats()
    {
        try {
            $userId = $this->userId();
            if (!$userId) {
                $this->jsonError('Usuario no autenticado.', 401);
            }

            $stats = $this->getUserStats($userId);
            $this->jsonSuccess($stats);
        } catch (Exception $e) {
            $this->handleApiException($e, 'profile_stats');
        }
    }

    /**
     * Muestra las preferencias del usuario
     */
    public function preferences()
    {
        try {
            $userId = $this->userId();
            if (!$userId) {
                $this->redirectToRoute('login');
            }

            $user = User::find($userId);
            $preferences = $this->getUserPreferences($userId);

            return $this->view('pages/users/profiles/preferences', [
                'title' => 'Preferencias',
                'user' => $user,
                'preferences' => $preferences
            ]);
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Actualiza las preferencias del usuario
     */
    public function updatePreferences()
    {
        try {
            $userId = $this->userId();
            if (!$userId) {
                $this->jsonError('Usuario no autenticado.', 401);
            }

            $data = $this->input();
            $this->validatePreferences($data);

            $this->saveUserPreferences($userId, $data);

            $this->jsonSuccess([
                'message' => 'Preferencias actualizadas exitosamente',
                'preferences' => $data
            ]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'update_preferences');
        }
    }

    /**
     * Muestra las contribuciones del usuario
     */
    public function contributions()
    {
        try {
            $userId = $this->userId();
            if (!$userId) {
                $this->redirectToRoute('login');
            }

            $user = User::find($userId);
            $contributions = $this->getUserContributions($userId);
            $stats = $this->getContributionStats($userId);
            $recentActivity = $this->getRecentActivity($userId, 20);

            return $this->view('pages/users/profiles/contributions', [
                'title' => 'Mis Contribuciones',
                'user' => $user,
                'contributions' => $contributions,
                'stats' => $stats,
                'recentActivity' => $recentActivity
            ]);
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Obtiene las preferencias del usuario
     */
    private function getUserPreferences(int $userId): array
    {
        // Simulación de preferencias del usuario
        return [
            'email_notifications' => true,
            'push_notifications' => true,
            'system_notifications' => false,
            'theme' => 'light',
            'language' => 'es',
            'timezone' => 'America/Caracas',
            'date_format' => 'd/m/Y',
            'public_profile' => true,
            'show_email' => false,
            'show_activity' => true,
            'widgets_per_page' => 9,
            'default_sort' => 'recent'
        ];
    }

    /**
     * Valida las preferencias del usuario
     */
    private function validatePreferences(array $data): void
    {
        $allowedThemes = ['light', 'dark', 'auto'];
        $allowedLanguages = ['es', 'en', 'fr', 'pt'];
        $allowedTimezones = [
            'America/Caracas', 'America/New_York', 'America/Los_Angeles',
            'Europe/Madrid', 'Europe/London'
        ];
        $allowedDateFormats = ['d/m/Y', 'm/d/Y', 'Y-m-d', 'd-m-Y'];

        if (isset($data['theme']) && !in_array($data['theme'], $allowedThemes)) {
            throw new Exception('Tema no válido');
        }

        if (isset($data['language']) && !in_array($data['language'], $allowedLanguages)) {
            throw new Exception('Idioma no válido');
        }

        if (isset($data['timezone']) && !in_array($data['timezone'], $allowedTimezones)) {
            throw new Exception('Zona horaria no válida');
        }

        if (isset($data['date_format']) && !in_array($data['date_format'], $allowedDateFormats)) {
            throw new Exception('Formato de fecha no válido');
        }
    }

    /**
     * Guarda las preferencias del usuario
     */
    private function saveUserPreferences(int $userId, array $data): void
    {
        // Simulación de guardado de preferencias
        // En una implementación real, esto se guardaría en la base de datos
        $preferences = [
            'user_id' => $userId,
            'preferences' => json_encode($data),
            'updated_at' => now()
        ];

        // Aquí se implementaría el guardado real
        // ConfiguracionUsuario::updateOrCreate(['user_id' => $userId], $preferences);
    }

    /**
     * Obtiene las contribuciones del usuario
     */
    private function getUserContributions(int $userId): array
    {
        // Simulación de contribuciones del usuario
        return [
            'issues_created' => 24,
            'issues_resolved' => 18,
            'blog_posts' => 12,
            'comments' => 156,
            'total_contributions' => 210
        ];
    }

    /**
     * Obtiene estadísticas de contribuciones
     */
    private function getContributionStats(int $userId): array
    {
        return [
            'this_week' => [
                'issues' => 5,
                'posts' => 2,
                'comments' => 23
            ],
            'this_month' => [
                'issues' => 18,
                'posts' => 8,
                'comments' => 89
            ],
            'this_year' => [
                'issues' => 156,
                'posts' => 45,
                'comments' => 567
            ]
        ];
    }

    /**
     * Obtiene la actividad reciente del usuario
     */
    private function getRecentActivity(int $userId, int $limit = 20): array
    {
        // Simulación de actividad reciente
        return [
            [
                'type' => 'issue_created',
                'title' => 'Error en validación de formularios',
                'description' => 'Creaste un nuevo issue',
                'timestamp' => now()->subHours(2),
                'icon' => 'bi-bug',
                'color' => 'blue'
            ],
            [
                'type' => 'issue_resolved',
                'title' => 'Problema con autenticación',
                'description' => 'Resolviste un issue',
                'timestamp' => now()->subDay(),
                'icon' => 'bi-check-circle',
                'color' => 'green'
            ],
            [
                'type' => 'post_published',
                'title' => 'Mejores prácticas de desarrollo',
                'description' => 'Publicaste un post',
                'timestamp' => now()->subDays(2),
                'icon' => 'bi-file-text',
                'color' => 'purple'
            ],
            [
                'type' => 'comment_added',
                'title' => 'Optimización de consultas SQL',
                'description' => 'Comentaste en un issue',
                'timestamp' => now()->subDays(3),
                'icon' => 'bi-chat-dots',
                'color' => 'yellow'
            ]
        ];
    }

    /**
     * Obtiene las notificaciones del usuario
     */
    protected function getUserNotifications(int $userId, int $limit = 20): \App\Http\Support\Collection
    {
        // Simulación de notificaciones
        $notifications = [
            [
                'id' => 1,
                'titulo' => 'Nuevo mensaje recibido',
                'mensaje' => 'Tienes un nuevo mensaje de Juan Pérez sobre el proyecto Alpha',
                'tipo' => 'message',
                'leida' => false,
                'created_at' => date('Y-m-d H:i:s', strtotime('-2 hours')),
                'icon' => 'bi-envelope',
                'color' => 'blue'
            ],
            [
                'id' => 2,
                'titulo' => 'Tarea completada',
                'mensaje' => 'La tarea "Implementar autenticación" ha sido marcada como completada',
                'tipo' => 'task',
                'leida' => true,
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
                'icon' => 'bi-check-circle',
                'color' => 'green'
            ],
            [
                'id' => 3,
                'titulo' => 'Recordatorio importante',
                'mensaje' => 'No olvides revisar la documentación del proyecto antes de la reunión',
                'tipo' => 'reminder',
                'leida' => false,
                'created_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
                'icon' => 'bi-bell',
                'color' => 'yellow'
            ]
        ];
        
        return \App\Http\Support\Collection::make($notifications);
    }

    /**
     * Obtiene los logs de auditoría del usuario (actividad reciente)
     */
    protected function getUserAuditLogs(int $userId, int $limit = 50): \App\Http\Support\Collection
    {
        // Simulación de logs de auditoría
        $auditLogs = [
            [
                'id' => 1,
                'descripcion' => 'Inició sesión en el sistema',
                'tipo' => 'login',
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 hour')),
                'icon' => 'bi-box-arrow-in-right',
                'color' => 'blue'
            ],
            [
                'id' => 2,
                'descripcion' => 'Actualizó su perfil de usuario',
                'tipo' => 'profile_update',
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'created_at' => date('Y-m-d H:i:s', strtotime('-3 hours')),
                'icon' => 'bi-person-gear',
                'color' => 'green'
            ],
            [
                'id' => 3,
                'descripcion' => 'Creó un nuevo issue',
                'tipo' => 'issue_created',
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
                'icon' => 'bi-bug',
                'color' => 'purple'
            ],
            [
                'id' => 4,
                'descripcion' => 'Comentó en un issue',
                'tipo' => 'comment',
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'created_at' => date('Y-m-d H:i:s', strtotime('-2 days')),
                'icon' => 'bi-chat-dots',
                'color' => 'yellow'
            ],
            [
                'id' => 5,
                'descripcion' => 'Cambió su contraseña',
                'tipo' => 'password_change',
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 week')),
                'icon' => 'bi-key',
                'color' => 'red'
            ]
        ];
        
        return \App\Http\Support\Collection::make($auditLogs);
    }
}
