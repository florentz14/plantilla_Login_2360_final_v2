<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\UserGroup;
use App\Models\User;
use App\Http\Traits\Exportable;
use App\Http\Traits\LiveSearchable;
use App\Http\Traits\Mailable;
use Exception;

/**
 * UserGroup Controller
 * 
 * Maneja todas las operaciones relacionadas con grupos de usuarios:
 * - CRUD de grupos de usuarios
 * - Asignación de usuarios a grupos
 * - Gestión de permisos
 */
class UserGroupController extends Controller
{
    use Exportable, LiveSearchable, Mailable;

    /**
     * Lista todos los grupos de usuarios
     */
    public function index()
    {
        try {
            $search = $this->input('search', '');
            $perPage = (int) $this->input('per_page', 15);

            $query = UserGroup::query();

            if (!empty($search)) {
                $query->where(function($q) use ($search) {
                    $q->where('nombre', 'LIKE', "%{$search}%")
                      ->orWhere('descripcion', 'LIKE', "%{$search}%");
                });
            }

            $groups = $query->with(['usuarios'])
                           ->where('activo', '=', true)
                           ->orderBy('nombre')
                           ->get();

            $stats = [
                'total' => UserGroup::count(),
                'active' => UserGroup::where('activo', '=', true)->count(),
                'inactive' => UserGroup::where('activo', '=', false)->count(),
                'with_users' => UserGroup::whereHas('usuarios')->count()
            ];

            return $this->view('pages/user-groups/index', compact('groups', 'stats', 'search'));
        } catch (Exception $e) {
            $this->logError('Error al listar grupos de usuarios', ['error' => $e->getMessage()]);
            return $this->view('pages/user-groups/index', [
                'groups' => collect(),
                'stats' => ['total' => 0, 'active' => 0, 'inactive' => 0, 'with_users' => 0],
                'search' => '',
                'error' => 'Error al cargar los grupos de usuarios'
            ]);
        }
    }

    /**
     * Muestra un grupo específico
     */
    public function show(int $id)
    {
        try {
            $group = UserGroup::with(['usuarios'])->find($id);
            
            if (!$group) {
                $this->flash('error', 'Grupo no encontrado');
                return $this->redirect('/user-groups');
            }

            return $this->view('pages/user-groups/show', compact('group'));
        } catch (Exception $e) {
            $this->logError('Error al mostrar grupo', ['id' => $id, 'error' => $e->getMessage()]);
            $this->flash('error', 'Error al cargar el grupo');
            return $this->redirect('/user-groups');
        }
    }

    /**
     * Muestra el formulario de creación
     */
    public function create()
    {
        try {
            $users = User::where('activo', '=', true)
                        ->orderBy('nombre')
                        ->get();
            
            return $this->view('pages/user-groups/create', compact('users'));
        } catch (Exception $e) {
            $this->logError('Error al mostrar formulario de creación', ['error' => $e->getMessage()]);
            $this->flash('error', 'Error al cargar el formulario');
            return $this->redirect('/user-groups');
        }
    }

    /**
     * Almacena un nuevo grupo
     */
    public function store()
    {
        try {
            $data = $this->validate([
                'nombre' => 'required|min:2|max:100',
                'descripcion' => 'nullable|max:255',
                'activo' => 'boolean',
                'usuarios' => 'array'
            ]);

            $group = UserGroup::create([
                'nombre' => $data['nombre'],
                'descripcion' => $data['descripcion'] ?? null,
                'activo' => $data['activo'] ?? true
            ]);

            // Asignar usuarios si se proporcionaron
            if (!empty($data['usuarios'])) {
                $group->usuarios()->sync($data['usuarios']);
            }

            $this->flash('success', 'Grupo creado exitosamente');
            return $this->redirect('/user-groups');
        } catch (Exception $e) {
            $this->logError('Error al crear grupo', ['error' => $e->getMessage()]);
            $this->flash('error', 'Error al crear el grupo');
            return $this->redirect('/user-groups/create');
        }
    }

    /**
     * Muestra el formulario de edición
     */
    public function edit(int $id)
    {
        try {
            $group = UserGroup::with(['usuarios'])->find($id);
            
            if (!$group) {
                $this->flash('error', 'Grupo no encontrado');
                return $this->redirect('/user-groups');
            }

            $users = User::where('activo', '=', true)
                        ->orderBy('nombre')
                        ->get();

            return $this->view('pages/user-groups/edit', compact('group', 'users'));
        } catch (Exception $e) {
            $this->logError('Error al mostrar formulario de edición', ['id' => $id, 'error' => $e->getMessage()]);
            $this->flash('error', 'Error al cargar el formulario');
            return $this->redirect('/user-groups');
        }
    }

    /**
     * Actualiza un grupo existente
     */
    public function update(int $id)
    {
        try {
            $group = UserGroup::find($id);
            
            if (!$group) {
                $this->flash('error', 'Grupo no encontrado');
                return $this->redirect('/user-groups');
            }

            $data = $this->validate([
                'nombre' => 'required|min:2|max:100',
                'descripcion' => 'nullable|max:255',
                'activo' => 'boolean',
                'usuarios' => 'array'
            ]);

            $group->update([
                'nombre' => $data['nombre'],
                'descripcion' => $data['descripcion'] ?? null,
                'activo' => $data['activo'] ?? true
            ]);

            // Actualizar usuarios
            if (isset($data['usuarios'])) {
                $group->usuarios()->sync($data['usuarios']);
            }

            $this->flash('success', 'Grupo actualizado exitosamente');
            return $this->redirect('/user-groups');
        } catch (Exception $e) {
            $this->logError('Error al actualizar grupo', ['id' => $id, 'error' => $e->getMessage()]);
            $this->flash('error', 'Error al actualizar el grupo');
            return $this->redirect('/user-groups/' . $id . '/edit');
        }
    }

    /**
     * Elimina un grupo
     */
    public function destroy(int $id)
    {
        try {
            $group = UserGroup::find($id);
            
            if (!$group) {
                $this->flash('error', 'Grupo no encontrado');
                return $this->redirect('/user-groups');
            }

            // Verificar si tiene usuarios asignados
            if ($group->usuarios()->count() > 0) {
                $this->flash('error', 'No se puede eliminar un grupo que tiene usuarios asignados');
                return $this->redirect('/user-groups');
            }

            $group->delete();

            $this->flash('success', 'Grupo eliminado exitosamente');
            return $this->redirect('/user-groups');
        } catch (Exception $e) {
            $this->logError('Error al eliminar grupo', ['id' => $id, 'error' => $e->getMessage()]);
            $this->flash('error', 'Error al eliminar el grupo');
            return $this->redirect('/user-groups');
        }
    }

    /**
     * Asigna usuarios a un grupo
     */
    public function assignUsers(int $id)
    {
        try {
            $group = UserGroup::find($id);
            
            if (!$group) {
                $this->flash('error', 'Grupo no encontrado');
                return $this->redirect('/user-groups');
            }

            $data = $this->validate([
                'usuarios' => 'required|array|min:1'
            ]);

            $group->usuarios()->sync($data['usuarios']);

            $this->flash('success', 'Usuarios asignados exitosamente');
            return $this->redirect('/user-groups/' . $id);
        } catch (Exception $e) {
            $this->logError('Error al asignar usuarios', ['id' => $id, 'error' => $e->getMessage()]);
            $this->flash('error', 'Error al asignar usuarios');
            return $this->redirect('/user-groups/' . $id);
        }
    }

    /**
     * Remueve usuarios de un grupo
     */
    public function removeUsers(int $id)
    {
        try {
            $group = UserGroup::find($id);
            
            if (!$group) {
                $this->flash('error', 'Grupo no encontrado');
                return $this->redirect('/user-groups');
            }

            $data = $this->validate([
                'usuarios' => 'required|array|min:1'
            ]);

            $group->usuarios()->detach($data['usuarios']);

            $this->flash('success', 'Usuarios removidos exitosamente');
            return $this->redirect('/user-groups/' . $id);
        } catch (Exception $e) {
            $this->logError('Error al remover usuarios', ['id' => $id, 'error' => $e->getMessage()]);
            $this->flash('error', 'Error al remover usuarios');
            return $this->redirect('/user-groups/' . $id);
        }
    }

    /**
     * Obtiene estadísticas de grupos
     */
    public function stats()
    {
        try {
            $stats = [
                'total' => UserGroup::count(),
                'active' => UserGroup::where('activo', '=', true)->count(),
                'inactive' => UserGroup::where('activo', '=', false)->count(),
                'with_users' => UserGroup::whereHas('usuarios')->count(),
                'empty_groups' => UserGroup::whereDoesntHave('usuarios')->count()
            ];

            return $this->jsonResponse($stats);
        } catch (Exception $e) {
            $this->logError('Error al obtener estadísticas', ['error' => $e->getMessage()]);
            return $this->jsonResponse(['error' => 'Error al obtener estadísticas'], 500);
        }
    }

    /**
     * Exporta grupos a CSV
     */
    public function exportCsv()
    {
        try {
            $groups = UserGroup::with(['usuarios'])->get();
            
            $filename = 'grupos_usuarios_' . date('Y-m-d_H-i-s') . '.csv';
            
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            
            $output = fopen('php://output', 'w');
            
            // Headers
            fputcsv($output, ['ID', 'Nombre', 'Descripción', 'Activo', 'Usuarios', 'Creado', 'Actualizado']);
            
            foreach ($groups as $group) {
                fputcsv($output, [
                    $group->id,
                    $group->nombre,
                    $group->descripcion ?? '',
                    $group->activo ? 'Sí' : 'No',
                    $group->usuarios->pluck('nombre')->join(', '),
                    $group->created_at,
                    $group->updated_at
                ]);
            }
            
            fclose($output);
            exit;
        } catch (Exception $e) {
            $this->logError('Error al exportar CSV', ['error' => $e->getMessage()]);
            $this->flash('error', 'Error al exportar los datos');
            return $this->redirect('/user-groups');
        }
    }

    /**
     * Exporta grupos a PDF
     */
    public function exportPdf()
    {
        try {
            $groups = UserGroup::with(['usuarios'])->get();
            
            // Aquí implementarías la generación de PDF
            // Por ahora, redirigir con mensaje
            $this->flash('info', 'Exportación a PDF en desarrollo');
            return $this->redirect('/user-groups');
        } catch (Exception $e) {
            $this->logError('Error al exportar PDF', ['error' => $e->getMessage()]);
            $this->flash('error', 'Error al exportar a PDF');
            return $this->redirect('/user-groups');
        }
    }
}