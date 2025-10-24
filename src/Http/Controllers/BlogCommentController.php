<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use App\Http\Core\Request;
use App\Http\Support\Auth;

class BlogCommentController extends Controller
{
    /**
     * Display a listing of comments
     */
    public function index($request = null)
    {
        try {
            $query = Comment::with(['post', 'user', 'replies'])
                ->orderBy('created_at', 'desc');

            // Search functionality
            if (Request::filled('search')) {
                $search = Request::property('search');
                $query->where(function($q) use ($search) {
                    $q->where('content', 'like', "%{$search}%")
                      ->orWhereHas('user', function($userQuery) use ($search) {
                          $userQuery->where('nombre', 'like', "%{$search}%")
                                   ->orWhere('apellido', 'like', "%{$search}%")
                                   ->orWhere('email', 'like', "%{$search}%");
                      })
                      ->orWhereHas('post', function($postQuery) use ($search) {
                          $postQuery->where('title', 'like', "%{$search}%");
                      });
                });
            }

            // Filter by status
            if (Request::filled('status')) {
                $query->where('status', Request::property('status'));
            }

            // Filter by post
            if (Request::filled('post_id')) {
                $query->where('post_id', Request::property('post_id'));
            }

            // Filter by user
            if (Request::filled('user_id')) {
                $query->where('user_id', Request::property('user_id'));
            }

            // Filter by date range
            if (Request::filled('date_from')) {
                $query->whereDate('created_at', '>=', Request::property('date_from'));
            }

            if (Request::filled('date_to')) {
                $query->whereDate('created_at', '<=', Request::property('date_to'));
            }

            $comments = $query->paginate(20);

            // Contadores para estadísticas
            $totalCount = Comment::count();
            $pendingCount = Comment::where('status', 'pending')->count();
            $approvedCount = Comment::where('status', 'approved')->count();
            $rejectedCount = Comment::where('status', 'rejected')->count();

            // Get posts for filter dropdown
            $posts = Post::select('id', 'title')->orderBy('title')->get();

            return $this->view('pages/contents/comments/index', compact('comments', 'posts', 'totalCount', 'pendingCount', 'approvedCount', 'rejectedCount'));

        } catch (\Exception $e) {
            flash_error('Error cargando los comentarios: ' . $e->getMessage());
            return $this->redirect('/dashboard');
        }
    }

    /**
     * Store a newly created comment
     */
    public function store($request = null)
    {
        try {
            Request::validate([
                'post_id' => 'required|exists:posts,id',
                'content' => 'required|string|max:1000',
                'parent_id' => 'nullable|exists:comments,id',
                'status' => 'nullable|in:pending,approved,rejected,spam'
            ]);

            $data = Request::all();
            $data['user_id'] = Auth::id();
            $data['status'] = $data['status'] ?? 'pending';

            $comment = Comment::create($data);

            // If it's a reply, update the parent comment's reply count
            if ($comment->parent_id) {
                $parentComment = Comment::find($comment->parent_id);
                if ($parentComment) {
                    $parentComment->increment('replies_count');
                }
            }

            flash_success('Comentario enviado exitosamente');
            return $this->redirect()->back();

        } catch (\Exception $e) {
            flash_error('Error enviando el comentario: ' . $e->getMessage());
            return $this->redirect()->back();
        }
    }

    /**
     * Display the specified comment
     */
    public function show($id)
    {
        try {
            $comment = Comment::with(['post', 'user', 'replies.user', 'parent'])
                ->findOrFail($id);

            return $this->view('pages/contents/comments/show', compact('comment'));

        } catch (\Exception $e) {
            flash_error('Error cargando el comentario: ' . $e->getMessage());
            return $this->redirect('/contents/comments');
        }
    }

    /**
     * Show the form for editing the specified comment
     */
    public function edit($id)
    {
        try {
            $comment = Comment::with(['post', 'user'])->findOrFail($id);

            return $this->view('pages/contents/comments/show', compact('comment'));

        } catch (\Exception $e) {
            flash_error('Error cargando el comentario: ' . $e->getMessage());
            return $this->redirect('/contents/comments');
        }
    }

    /**
     * Update the specified comment
     */
    public function update($request, $id)
    {
        try {
            $comment = Comment::findOrFail($id);

            Request::validate([
                'content' => 'required|string|max:1000',
                'status' => 'required|in:pending,approved,rejected,spam'
            ]);

            $comment->update(Request::only(['content', 'status']));

            flash_success('Comentario actualizado exitosamente');
            return $this->redirect('/contents/comments');

        } catch (\Exception $e) {
            flash_error('Error actualizando el comentario: ' . $e->getMessage());
            return $this->redirect('/contents/comments/' . $id . '/edit');
        }
    }

    /**
     * Remove the specified comment
     */
    public function destroy($id)
    {
        try {
            $comment = Comment::findOrFail($id);

            // If it's a reply, decrement parent's reply count
            if ($comment->parent_id) {
                $parentComment = Comment::find($comment->parent_id);
                if ($parentComment) {
                    $parentComment->decrement('replies_count');
                }
            }

            // Delete all replies first
            $comment->replies()->delete();

            $comment->delete();

            flash_success('Comentario eliminado exitosamente');
            return $this->redirect('/contents/comments');

        } catch (\Exception $e) {
            flash_error('Error eliminando el comentario: ' . $e->getMessage());
            return $this->redirect('/contents/comments');
        }
    }

    /**
     * Approve a comment
     */
    public function approve($id)
    {
        try {
            $comment = Comment::findOrFail($id);
            $comment->update(['status' => 'approved']);

            flash_success('Comentario aprobado exitosamente');
            return $this->redirect('/contents/comments');

        } catch (\Exception $e) {
            flash_error('Error aprobando el comentario: ' . $e->getMessage());
            return $this->redirect('/contents/comments');
        }
    }

    /**
     * Reject a comment
     */
    public function reject($id)
    {
        try {
            $comment = Comment::findOrFail($id);
            $comment->update(['status' => 'rejected']);

            flash_success('Comentario rechazado exitosamente');
            return $this->redirect('/contents/comments');

        } catch (\Exception $e) {
            flash_error('Error rechazando el comentario: ' . $e->getMessage());
            return $this->redirect('/contents/comments');
        }
    }

    /**
     * Mark comment as spam
     */
    public function markAsSpam($id)
    {
        try {
            $comment = Comment::findOrFail($id);
            $comment->update(['status' => 'spam']);

            flash_success('Comentario marcado como spam exitosamente');
            return $this->redirect('/contents/comments');

        } catch (\Exception $e) {
            flash_error('Error marcando el comentario como spam: ' . $e->getMessage());
            return $this->redirect('/contents/comments');
        }
    }

    /**
     * Bulk actions on comments
     */
    public function bulkAction($request = null)
    {
        try {
            Request::validate([
                'action' => 'required|in:approve,reject,spam,delete',
                'comment_ids' => 'required|array|min:1',
                'comment_ids.*' => 'exists:comments,id'
            ]);

            $commentIds = Request::property('comment_ids');
            $action = Request::property('action');

            switch ($action) {
                case 'approve':
                    Comment::whereIn('id', $commentIds)->update(['status' => 'approved']);
                    flash_success(count($commentIds) . ' comentarios aprobados exitosamente');
                    break;

                case 'reject':
                    Comment::whereIn('id', $commentIds)->update(['status' => 'rejected']);
                    flash_success(count($commentIds) . ' comentarios rechazados exitosamente');
                    break;

                case 'spam':
                    Comment::whereIn('id', $commentIds)->update(['status' => 'spam']);
                    flash_success(count($commentIds) . ' comentarios marcados como spam exitosamente');
                    break;

                case 'delete':
                    // Delete replies first
                    Comment::whereIn('parent_id', $commentIds)->delete();
                    Comment::whereIn('id', $commentIds)->delete();
                    flash_success(count($commentIds) . ' comentarios eliminados exitosamente');
                    break;
            }

            return $this->redirect('/contents/comments');

        } catch (\Exception $e) {
            flash_error('Error ejecutando la acción: ' . $e->getMessage());
            return $this->redirect('/contents/comments');
        }
    }

    /**
     * Get comments for a specific post
     */
    public function getPostComments($postId)
    {
        try {
            $post = Post::findOrFail($postId);
            $comments = $post->comments()
                ->with(['user', 'replies.user'])
                ->where('status', 'approved')
                ->whereNull('parent_id')
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return $this->view('pages/contents/comments/index', compact('comments', 'post'));

        } catch (\Exception $e) {
            flash_error('Error cargando los comentarios del post: ' . $e->getMessage());
            return $this->redirect('/contents/comments');
        }
    }

    /**
     * Reply to a comment
     */
    public function reply($request, $id)
    {
        try {
            $parentComment = Comment::findOrFail($id);

            Request::validate([
                'content' => 'required|string|max:1000'
            ]);

            $data = Request::all();
            $data['user_id'] = Auth::id();
            $data['post_id'] = $parentComment->post_id;
            $data['parent_id'] = $id;
            $data['status'] = 'pending';

            $reply = Comment::create($data);

            // Update parent comment's reply count
            $parentComment->increment('replies_count');

            flash_success('Respuesta enviada exitosamente');
            return $this->redirect()->back();

        } catch (\Exception $e) {
            flash_error('Error enviando la respuesta: ' . $e->getMessage());
            return $this->redirect()->back();
        }
    }

    /**
     * Get comment statistics
     */
    public function statistics()
    {
        try {
            $stats = [
                'total' => Comment::count(),
                'pending' => Comment::where('status', 'pending')->count(),
                'approved' => Comment::where('status', 'approved')->count(),
                'rejected' => Comment::where('status', 'rejected')->count(),
                'spam' => Comment::where('status', 'spam')->count(),
                'replies' => Comment::whereNotNull('parent_id')->count(),
                'today' => Comment::whereDate('created_at', today())->count(),
                'this_week' => Comment::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                'this_month' => Comment::whereMonth('created_at', now()->month)->count(),
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error cargando las estadísticas: ' . $e->getMessage()
            ], 500);
        }
    }

    // ==========================================
    // MÉTODOS PARA GESTIÓN DE CONTENIDO (/contents/*)
    // ==========================================

    /**
     * Display a listing of comments for content management
     */
    public function contentsIndex($request = null)
    {
        return $this->index($request);
    }

    /**
     * Display the specified comment for content management
     */
    public function contentsShow($id)
    {
        return $this->show($id);
    }

    /**
     * Remove the specified comment for content management
     */
    public function contentsDestroy($id)
    {
        return $this->destroy($id);
    }
}
