<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Attachment;
use App\Models\Incident;
use App\Models\Task;
use App\Models\TestCase;
use App\Models\Project;
use App\Http\Support\Collection;

/**
 * Controlador para gestión de comentarios y adjuntos
 */
class CommentController extends Controller
{
    /**
     * Lista comentarios de un objeto específico
     */
    public function index()
    {
        try {
            $target_type = $_GET['target_type'] ?? '';
            $target_id = (int) ($_GET['target_id'] ?? 0);
            
            if (empty($target_type) || $target_id <= 0) {
                return $this->error('Parámetros inválidos');
            }
            
            // Verificar permisos de acceso al objeto
            $target = $this->getTargetObject($target_type, $target_id);
            if (!$target) {
                return $this->error('Objeto no encontrado');
            }
            
            $user = auth_user();
            if (!$this->canAccessTarget($target, $user)) {
                return $this->error('No tienes permisos para ver este objeto');
            }
            
            $comments = Comment::where('target_type', $target_type)
                ->where('target_id', $target_id)
                ->with('user')
                ->orderBy('created_at', 'asc')
                ->get();
            
            return $this->view('pages/issues/comments/index', compact('comments', 'target_type', 'target_id', 'target'));
            
        } catch (\Throwable $e) {
            return $this->error('Error al cargar comentarios: ' . $e->getMessage());
        }
    }

    /**
     * Almacena un nuevo comentario
     */
    public function store()
    {
        try {
            $data = $this->validateCommentData();
            $user = auth_user();
            
            // Verificar permisos de acceso al objeto
            $target = $this->getTargetObject($data['target_type'], $data['target_id']);
            if (!$target) {
                return $this->error('Objeto no encontrado');
            }
            
            if (!$this->canCommentTarget($target, $user)) {
                return $this->error('No tienes permisos para comentar en este objeto');
            }
            
            // Crear el comentario
            $comment = Comment::create([
                'target_type' => $data['target_type'],
                'target_id' => $data['target_id'],
                'user_id' => $user['id'],
                'body_html' => $data['body_html']
            ]);
            
            flash_success('Comentario agregado exitosamente');
            return redirect()->back();
            
        } catch (\Throwable $e) {
            flash_error('Error al agregar comentario: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Actualiza un comentario
     */
    public function update(int $id)
    {
        try {
            $comment = Comment::findOrFail($id);
            
            // Verificar permisos
            $user = auth_user();
            if (!$this->canEditComment($comment, $user)) {
                return $this->error('No tienes permisos para editar este comentario');
            }
            
            $body_html = $_POST['body_html'] ?? '';
            
            if (empty($body_html)) {
                return $this->error('El contenido del comentario es requerido');
            }
            
            $comment->update([
                'body_html' => $body_html
            ]);
            
            flash_success('Comentario actualizado exitosamente');
            return redirect()->back();
            
        } catch (\Throwable $e) {
            flash_error('Error al actualizar comentario: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Elimina un comentario
     */
    public function destroy(int $id)
    {
        try {
            $comment = Comment::findOrFail($id);
            
            // Verificar permisos
            $user = auth_user();
            if (!$this->canDeleteComment($comment, $user)) {
                return $this->error('No tienes permisos para eliminar este comentario');
            }
            
            $comment->delete();
            
            flash_success('Comentario eliminado exitosamente');
            return redirect()->back();
            
        } catch (\Throwable $e) {
            flash_error('Error al eliminar comentario: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Lista adjuntos de un objeto específico
     */
    public function attachments()
    {
        try {
            $target_type = $_GET['target_type'] ?? '';
            $target_id = (int) ($_GET['target_id'] ?? 0);
            
            if (empty($target_type) || $target_id <= 0) {
                return $this->error('Parámetros inválidos');
            }
            
            // Verificar permisos de acceso al objeto
            $target = $this->getTargetObject($target_type, $target_id);
            if (!$target) {
                return $this->error('Objeto no encontrado');
            }
            
            $user = auth_user();
            if (!$this->canAccessTarget($target, $user)) {
                return $this->error('No tienes permisos para ver este objeto');
            }
            
            $attachments = Attachment::where('target_type', $target_type)
                ->where('target_id', $target_id)
                ->with('uploadedBy')
                ->orderBy('created_at', 'desc')
                ->get();
            
            return $this->view('pages/issues/attachments/index', compact('attachments', 'target_type', 'target_id', 'target'));
            
        } catch (\Throwable $e) {
            return $this->error('Error al cargar adjuntos: ' . $e->getMessage());
        }
    }

    /**
     * Sube un adjunto
     */
    public function uploadAttachment()
    {
        try {
            $target_type = $_POST['target_type'] ?? '';
            $target_id = (int) ($_POST['target_id'] ?? 0);
            
            if (empty($target_type) || $target_id <= 0) {
                return $this->error('Parámetros inválidos');
            }
            
            // Verificar permisos de acceso al objeto
            $target = $this->getTargetObject($target_type, $target_id);
            if (!$target) {
                return $this->error('Objeto no encontrado');
            }
            
            $user = auth_user();
            if (!$this->canCommentTarget($target, $user)) {
                return $this->error('No tienes permisos para subir adjuntos a este objeto');
            }
            
            // Verificar si se subió un archivo
            if (!isset($_FILES['attachment']) || $_FILES['attachment']['error'] !== UPLOAD_ERR_OK) {
                return $this->error('Debe seleccionar un archivo válido');
            }
            
            $file = $_FILES['attachment'];
            
            // Validar el archivo
            $this->validateFile($file);
            
            // Crear directorio si no existe
            $uploadDir = 'storage/attachments/' . $target_type . '/' . $target_id;
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            // Generar nombre único para el archivo
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $extension;
            $filePath = $uploadDir . '/' . $filename;
            
            // Mover el archivo
            if (!move_uploaded_file($file['tmp_name'], $filePath)) {
                return $this->error('Error al subir el archivo');
            }
            
            // Crear el registro del adjunto
            $attachment = Attachment::create([
                'target_type' => $target_type,
                'target_id' => $target_id,
                'file_path' => $filePath,
                'content_type' => $file['type'],
                'size_bytes' => $file['size'],
                'uploaded_by_user_id' => $user['id']
            ]);
            
            flash_success('Archivo subido exitosamente');
            return redirect()->back();
            
        } catch (\Throwable $e) {
            flash_error('Error al subir archivo: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Elimina un adjunto
     */
    public function deleteAttachment(int $id)
    {
        try {
            $attachment = Attachment::findOrFail($id);
            
            // Verificar permisos
            $user = auth_user();
            if (!$this->canDeleteAttachment($attachment, $user)) {
                return $this->error('No tienes permisos para eliminar este adjunto');
            }
            
            // Eliminar archivo físico
            if (file_exists($attachment->file_path)) {
                unlink($attachment->file_path);
            }
            
            $attachment->delete();
            
            flash_success('Adjunto eliminado exitosamente');
            return redirect()->back();
            
        } catch (\Throwable $e) {
            flash_error('Error al eliminar adjunto: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Descarga un adjunto
     */
    public function downloadAttachment(int $id)
    {
        try {
            $attachment = Attachment::findOrFail($id);
            
            // Verificar permisos
            $user = auth_user();
            if (!$this->canDownloadAttachment($attachment, $user)) {
                return $this->error('No tienes permisos para descargar este adjunto');
            }
            
            // Verificar que el archivo existe
            if (!file_exists($attachment->file_path)) {
                return $this->error('El archivo no existe');
            }
            
            // Configurar headers para descarga
            header('Content-Type: ' . $attachment->content_type);
            header('Content-Disposition: attachment; filename="' . basename($attachment->file_path) . '"');
            header('Content-Length: ' . $attachment->size_bytes);
            
            // Leer y enviar el archivo
            readfile($attachment->file_path);
            exit;
            
        } catch (\Throwable $e) {
            return $this->error('Error al descargar archivo: ' . $e->getMessage());
        }
    }

    /**
     * API: Obtiene comentarios de un objeto
     */
    public function apiComments()
    {
        try {
            $target_type = $_GET['target_type'] ?? '';
            $target_id = (int) ($_GET['target_id'] ?? 0);
            
            if (empty($target_type) || $target_id <= 0) {
                return $this->json([
                    'success' => false,
                    'message' => 'Parámetros inválidos'
                ], 400);
            }
            
            // Verificar permisos de acceso al objeto
            $target = $this->getTargetObject($target_type, $target_id);
            if (!$target) {
                return $this->json([
                    'success' => false,
                    'message' => 'Objeto no encontrado'
                ], 404);
            }
            
            $user = auth_user();
            if (!$this->canAccessTarget($target, $user)) {
                return $this->json([
                    'success' => false,
                    'message' => 'No tienes permisos para ver este objeto'
                ], 403);
            }
            
            $comments = Comment::where('target_type', $target_type)
                ->where('target_id', $target_id)
                ->with('user')
                ->orderBy('created_at', 'asc')
                ->get();
            
            return $this->json([
                'success' => true,
                'data' => $comments
            ]);
            
        } catch (\Throwable $e) {
            return $this->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtiene el objeto target
     */
    private function getTargetObject(string $target_type, int $target_id)
    {
        switch ($target_type) {
            case 'project':
                return Project::find($target_id);
            case 'incident':
                return Incident::find($target_id);
            case 'task':
                return Task::find($target_id);
            case 'test_case':
                return TestCase::find($target_id);
            default:
                return null;
        }
    }

    /**
     * Verifica si el usuario puede acceder al objeto target
     */
    private function canAccessTarget($target, array $user): bool
    {
        if (!$target) {
            return false;
        }
        
        switch (get_class($target)) {
            case Project::class:
                return $target->owner_user_id == $user['id'] ||
                       $target->created_by_user_id == $user['id'] ||
                       $target->visibility === 'public';
                       
            case Incident::class:
                return $target->created_by_user_id == $user['id'] ||
                       $target->assigned_to_user_id == $user['id'] ||
                       ($target->project && $this->canAccessTarget($target->project, $user));
                       
            case Task::class:
                return $target->created_by_user_id == $user['id'] ||
                       $target->assigned_to_user_id == $user['id'] ||
                       ($target->project && $this->canAccessTarget($target->project, $user));
                       
            case TestCase::class:
                return $target->created_by_user_id == $user['id'] ||
                       ($target->project && $this->canAccessTarget($target->project, $user));
                       
            default:
                return false;
        }
    }

    /**
     * Verifica si el usuario puede comentar en el objeto target
     */
    private function canCommentTarget($target, array $user): bool
    {
        return $this->canAccessTarget($target, $user);
    }

    /**
     * Verifica si el usuario puede editar el comentario
     */
    private function canEditComment(Comment $comment, array $user): bool
    {
        return $comment->user_id == $user['id'];
    }

    /**
     * Verifica si el usuario puede eliminar el comentario
     */
    private function canDeleteComment(Comment $comment, array $user): bool
    {
        return $comment->user_id == $user['id'];
    }

    /**
     * Verifica si el usuario puede eliminar el adjunto
     */
    private function canDeleteAttachment(Attachment $attachment, array $user): bool
    {
        return $attachment->uploaded_by_user_id == $user['id'];
    }

    /**
     * Verifica si el usuario puede descargar el adjunto
     */
    private function canDownloadAttachment(Attachment $attachment, array $user): bool
    {
        $target = $this->getTargetObject($attachment->target_type, $attachment->target_id);
        return $this->canAccessTarget($target, $user);
    }

    /**
     * Valida los datos del comentario
     */
    private function validateCommentData(): array
    {
        $target_type = $_POST['target_type'] ?? '';
        $target_id = (int) ($_POST['target_id'] ?? 0);
        $body_html = $_POST['body_html'] ?? '';
        
        // Validaciones
        if (empty($target_type)) {
            throw new \InvalidArgumentException('Tipo de objeto requerido');
        }
        
        if ($target_id <= 0) {
            throw new \InvalidArgumentException('ID de objeto inválido');
        }
        
        if (empty($body_html)) {
            throw new \InvalidArgumentException('El contenido del comentario es requerido');
        }
        
        if (!in_array($target_type, ['project', 'incident', 'task', 'test_case'])) {
            throw new \InvalidArgumentException('Tipo de objeto no válido');
        }
        
        return [
            'target_type' => $target_type,
            'target_id' => $target_id,
            'body_html' => $body_html
        ];
    }

    /**
     * Valida el archivo subido
     */
    private function validateFile(array $file): void
    {
        $maxSize = 10 * 1024 * 1024; // 10MB
        $allowedTypes = [
            'image/jpeg', 'image/png', 'image/gif',
            'application/pdf', 'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'text/plain', 'text/csv',
            'application/zip', 'application/x-rar-compressed'
        ];
        
        if ($file['size'] > $maxSize) {
            throw new \InvalidArgumentException('El archivo es demasiado grande (máximo 10MB)');
        }
        
        if (!in_array($file['type'], $allowedTypes)) {
            throw new \InvalidArgumentException('Tipo de archivo no permitido');
        }
        
        // Verificar extensión por seguridad
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'txt', 'csv', 'zip', 'rar'];
        
        if (!in_array($extension, $allowedExtensions)) {
            throw new \InvalidArgumentException('Extensión de archivo no permitida');
        }
    }
}