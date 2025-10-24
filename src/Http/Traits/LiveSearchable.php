<?php

declare(strict_types=1);

namespace App\Http\Traits;

use Exception;

/**
 * Trait LiveSearchable
 * 
 * Proporciona funcionalidades de búsqueda en tiempo real para controladores
 */
trait LiveSearchable
{
    /**
     * Realiza búsqueda en tiempo real
     *
     * @param string $query Término de búsqueda
     * @param array $searchFields Campos donde buscar
     * @param int $limit Límite de resultados
     * @param array $additionalFilters Filtros adicionales
     * @return array
     */
    protected function performLiveSearch(string $query, array $searchFields = [], int $limit = 10, array $additionalFilters = []): array
    {
        try {
            if (empty($query) || strlen($query) < 2) {
                return [];
            }

            $query = trim($query);
            $results = [];

            // Implementar búsqueda específica según el controlador
            if (method_exists($this, 'searchModel')) {
                $results = $this->searchModel($query, $searchFields, $limit, $additionalFilters);
            }

            return $results;
        } catch (Exception $e) {
            error_log('Live search error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Endpoint para búsqueda en tiempo real (AJAX)
     *
     * @return void
     */
    public function liveSearch(): void
    {
        try {
            $query = $this->input('q', '');
            $limit = (int) $this->input('limit', 10);
            $fields = $this->input('fields', []);
            $filters = $this->input('filters', []);

            if (empty($query)) {
                $this->jsonSuccess([]);
            }

            $results = $this->performLiveSearch($query, $fields, $limit, $filters);

            $this->jsonSuccess([
                'results' => $results,
                'query' => $query,
                'total' => count($results)
            ]);
        } catch (Exception $e) {
            $this->handleApiException($e, 'live_search');
        }
    }

    /**
     * Búsqueda de usuarios en tiempo real
     *
     * @param string $query
     * @param int $limit
     * @return array
     */
    protected function searchUsersLive(string $query, int $limit = 10): array
    {
        try {
            $users = \App\Models\User::where(function($q) use ($query) {
                $q->where('nombre', 'LIKE', "%{$query}%")
                  ->orWhere('apellido', 'LIKE', "%{$query}%")
                  ->orWhere('email', 'LIKE', "%{$query}%");
            })
            ->where('activo', true)
            ->limit($limit)
            ->get(['id', 'nombre', 'apellido', 'email', 'avatar']);

            return $users->map(function($user) {
                return [
                    'id' => $user->id,
                    'text' => $user->nombre . ' ' . $user->apellido . ' (' . $user->email . ')',
                    'value' => $user->id,
                    'email' => $user->email,
                    'avatar' => $user->avatar_url
                ];
            })->toArray();
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Búsqueda de departamentos en tiempo real
     *
     * @param string $query
     * @param int $limit
     * @return array
     */
    protected function searchDepartmentsLive(string $query, int $limit = 10): array
    {
        try {
            $departments = \App\Models\Departamento::where(function($q) use ($query) {
                $q->where('nombre', 'LIKE', "%{$query}%")
                  ->orWhere('codigo', 'LIKE', "%{$query}%")
                  ->orWhere('descripcion', 'LIKE', "%{$query}%");
            })
            ->where('activo', true)
            ->limit($limit)
            ->get(['id', 'nombre', 'codigo', 'descripcion', 'color']);

            return $departments->map(function($dept) {
                return [
                    'id' => $dept->id,
                    'text' => $dept->nombre . ' (' . $dept->codigo . ')',
                    'value' => $dept->id,
                    'codigo' => $dept->codigo,
                    'color' => $dept->color
                ];
            })->toArray();
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Búsqueda de posiciones en tiempo real
     *
     * @param string $query
     * @param int $limit
     * @return array
     */
    protected function searchPositionsLive(string $query, int $limit = 10): array
    {
        try {
            $positions = \App\Models\Posicion::with('departamento')
                ->where(function($q) use ($query) {
                    $q->where('nombre', 'LIKE', "%{$query}%")
                      ->orWhere('codigo', 'LIKE', "%{$query}%")
                      ->orWhere('descripcion', 'LIKE', "%{$query}%");
                })
                ->where('activo', true)
                ->limit($limit)
                ->get(['id', 'nombre', 'codigo', 'descripcion', 'departamento_id']);

            return $positions->map(function($position) {
                return [
                    'id' => $position->id,
                    'text' => $position->nombre . ' (' . $position->codigo . ')',
                    'value' => $position->id,
                    'codigo' => $position->codigo,
                    'departamento' => $position->departamento ? $position->departamento->nombre : 'Sin departamento'
                ];
            })->toArray();
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Búsqueda de roles en tiempo real
     *
     * @param string $query
     * @param int $limit
     * @return array
     */
    protected function searchRolesLive(string $query, int $limit = 10): array
    {
        try {
            $roles = \App\Models\Role::where(function($q) use ($query) {
                $q->where('nombre', 'LIKE', "%{$query}%")
                  ->orWhere('codigo', 'LIKE', "%{$query}%")
                  ->orWhere('descripcion', 'LIKE', "%{$query}%");
            })
            ->where('activo', true)
            ->limit($limit)
            ->get(['id', 'nombre', 'codigo', 'descripcion', 'color']);

            return $roles->map(function($role) {
                return [
                    'id' => $role->id,
                    'text' => $role->nombre . ' (' . $role->codigo . ')',
                    'value' => $role->id,
                    'codigo' => $role->codigo,
                    'color' => $role->color
                ];
            })->toArray();
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Búsqueda de permisos en tiempo real
     *
     * @param string $query
     * @param int $limit
     * @return array
     */
    protected function searchPermissionsLive(string $query, int $limit = 10): array
    {
        try {
            $permissions = \App\Models\Permiso::where(function($q) use ($query) {
                $q->where('nombre', 'LIKE', "%{$query}%")
                  ->orWhere('descripcion', 'LIKE', "%{$query}%")
                  ->orWhere('categoria', 'LIKE', "%{$query}%");
            })
            ->where('activo', true)
            ->limit($limit)
            ->get(['id', 'nombre', 'descripcion', 'categoria']);

            return $permissions->map(function($permission) {
                return [
                    'id' => $permission->id,
                    'text' => $permission->nombre . ' (' . $permission->categoria . ')',
                    'value' => $permission->id,
                    'categoria' => $permission->categoria
                ];
            })->toArray();
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Búsqueda de mensajes de contacto en tiempo real
     *
     * @param string $query
     * @param int $limit
     * @return array
     */
    protected function searchContactMessagesLive(string $query, int $limit = 10): array
    {
        try {
            $messages = \App\Models\ContactMessage::where(function($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('email', 'LIKE', "%{$query}%")
                  ->orWhere('subject', 'LIKE', "%{$query}%")
                  ->orWhere('message', 'LIKE', "%{$query}%");
            })
            ->limit($limit)
            ->get(['id', 'name', 'email', 'subject', 'status', 'priority']);

            return $messages->map(function($message) {
                return [
                    'id' => $message->id,
                    'text' => $message->subject . ' - ' . $message->name,
                    'value' => $message->id,
                    'email' => $message->email,
                    'status' => $message->status,
                    'priority' => $message->priority
                ];
            })->toArray();
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Búsqueda de notificaciones en tiempo real
     *
     * @param string $query
     * @param int $limit
     * @return array
     */
    protected function searchNotificationsLive(string $query, int $limit = 10): array
    {
        try {
            $userId = $this->userId();
            $notifications = \App\Models\Notificacion::where('usuario_id', $userId)
                ->where(function($q) use ($query) {
                    $q->where('titulo', 'LIKE', "%{$query}%")
                      ->orWhere('mensaje', 'LIKE', "%{$query}%");
                })
                ->limit($limit)
                ->get(['id', 'titulo', 'mensaje', 'tipo', 'leida', 'created_at']);

            return $notifications->map(function($notification) {
                return [
                    'id' => $notification->id,
                    'text' => $notification->titulo,
                    'value' => $notification->id,
                    'tipo' => $notification->tipo,
                    'leida' => $notification->leida,
                    'fecha' => $notification->created_at->format('d/m/Y H:i')
                ];
            })->toArray();
        } catch (Exception $e) {
            return [];
        }
    }
}
