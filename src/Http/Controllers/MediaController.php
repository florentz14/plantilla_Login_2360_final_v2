<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Http\Core\Request;
use App\Http\Support\Str;

class MediaController extends Controller
{
    /**
     * Display a listing of media files
     */
    public function index($request = null)
    {
        try {
            $query = Media::orderBy('created_at', 'desc');

            // Search functionality
            if (Request::filled('search')) {
                $search = Request::property('search');
                $query->where(function($q) use ($search) {
                    $q->where('filename', 'like', "%{$search}%")
                      ->orWhere('original_name', 'like', "%{$search}%")
                      ->orWhere('alt_text', 'like', "%{$search}%");
                });
            }

            // Filter by type
            if (Request::filled('type')) {
                $query->where('type', Request::property('type'));
            }

            // Filter by status
            if (Request::filled('status')) {
                $query->where('status', Request::property('status'));
            }

            $media = $query->paginate(20);

            // Contadores para estadísticas
            $totalCount = Media::count();
            $imageCount = Media::where('type', 'image')->count();
            $videoCount = Media::where('type', 'video')->count();
            $documentCount = Media::where('type', 'document')->count();

            return $this->view('pages/contents/media/index', compact('media', 'totalCount', 'imageCount', 'videoCount', 'documentCount'));

        } catch (\Exception $e) {
            flash_error('Error cargando los medios: ' . $e->getMessage());
            return $this->redirect('/dashboard');
        }
    }

    /**
     * Show the form for uploading new media
     */
    public function create()
    {
        try {
            return $this->view('pages/contents/media/create');
            
        } catch (\Exception $e) {
            flash_error('Error cargando el formulario: ' . $e->getMessage());
            return $this->redirect('/contents/media');
        }
    }

    /**
     * Store a newly uploaded media file
     */
    public function store($request = null)
    {
        try {
            $request = $request ?: Request::instance();
            
            // Validar archivo
            if (!$request->hasFile('media_file')) {
                flash_error('No se ha seleccionado ningún archivo.');
                return $this->redirect()->back();
            }

            $file = $request->file('media_file');
            
            // Validar tipo de archivo
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'video/mp4', 'video/webm', 'application/pdf', 'text/plain'];
            if (!in_array($file->getMimeType(), $allowedTypes)) {
                flash_error('Tipo de archivo no permitido.');
                return $this->redirect()->back();
            }

            // Validar tamaño (10MB máximo)
            if ($file->getSize() > 10 * 1024 * 1024) {
                flash_error('El archivo es demasiado grande. Máximo 10MB.');
                return $this->redirect()->back();
            }

            // Generar nombre único
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            
            // Mover archivo
            $file->move(public_path('uploads/media'), $filename);

            // Determinar tipo de archivo
            $mimeType = $file->getMimeType();
            $type = 'document';
            if (strpos($mimeType, 'image/') === 0) {
                $type = 'image';
            } elseif (strpos($mimeType, 'video/') === 0) {
                $type = 'video';
            }

            // Crear registro en base de datos
            $media = Media::create([
                'filename' => $filename,
                'original_name' => $file->getClientOriginalName(),
                'path' => 'uploads/media/' . $filename,
                'type' => $type,
                'mime_type' => $mimeType,
                'size' => $file->getSize(),
                'alt_text' => $request->input('alt_text', ''),
                'title' => $request->input('title', ''),
                'description' => $request->input('description', ''),
                'status' => 'active',
                'uploaded_by' => auth_user()['id']
            ]);

            flash_success('Archivo subido correctamente.');
            return $this->redirect('/contents/media');

        } catch (\Exception $e) {
            flash_error('Error subiendo el archivo: ' . $e->getMessage());
            return $this->redirect()->back();
        }
    }

    /**
     * Display the specified media file
     */
    public function show($id)
    {
        try {
            $media = Media::findOrFail($id);
            
            return $this->view('pages/contents/media/show', compact('media'));

        } catch (\Exception $e) {
            flash_error('Error cargando el archivo: ' . $e->getMessage());
            return $this->redirect('/contents/media');
        }
    }

    /**
     * Show the form for editing the specified media file
     */
    public function edit($id)
    {
        try {
            $media = Media::findOrFail($id);
            
            return $this->view('pages/contents/media/edit', compact('media'));

        } catch (\Exception $e) {
            flash_error('Error cargando el archivo: ' . $e->getMessage());
            return $this->redirect('/contents/media');
        }
    }

    /**
     * Update the specified media file
     */
    public function update($id, $request = null)
    {
        try {
            $request = $request ?: Request::instance();
            $media = Media::findOrFail($id);

            $media->update([
                'alt_text' => $request->input('alt_text', ''),
                'title' => $request->input('title', ''),
                'description' => $request->input('description', ''),
                'status' => $request->input('status', 'active')
            ]);

            flash_success('Archivo actualizado correctamente.');
            return $this->redirect('/contents/media');

        } catch (\Exception $e) {
            flash_error('Error actualizando el archivo: ' . $e->getMessage());
            return $this->redirect()->back();
        }
    }

    /**
     * Remove the specified media file
     */
    public function destroy($id)
    {
        try {
            $media = Media::findOrFail($id);
            
            // Eliminar archivo físico
            $filePath = public_path($media->path);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            
            // Eliminar registro de base de datos
            $media->delete();

            flash_success('Archivo eliminado correctamente.');
            return $this->redirect('/contents/media');

        } catch (\Exception $e) {
            flash_error('Error eliminando el archivo: ' . $e->getMessage());
            return $this->redirect()->back();
        }
    }

    // MÉTODOS PARA GESTIÓN DE CONTENIDO (/contents/*)
    // ==========================================

    /**
     * Display a listing of media files for content management
     */
    public function contentsIndex($request = null)
    {
        return $this->index($request);
    }

    /**
     * Show the form for uploading new media for content management
     */
    public function contentsCreate()
    {
        return $this->create();
    }

    /**
     * Store a newly uploaded media file for content management
     */
    public function contentsStore($request = null)
    {
        return $this->store($request);
    }

    /**
     * Display the specified media file for content management
     */
    public function contentsShow($id)
    {
        return $this->show($id);
    }

    /**
     * Show the form for editing the specified media file for content management
     */
    public function contentsEdit($id)
    {
        return $this->edit($id);
    }

    /**
     * Update the specified media file for content management
     */
    public function contentsUpdate($id, $request = null)
    {
        return $this->update($id, $request);
    }

    /**
     * Remove the specified media file for content management
     */
    public function contentsDestroy($id)
    {
        return $this->destroy($id);
    }
}
