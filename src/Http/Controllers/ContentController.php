<?php

namespace App\Http\Controllers;


/**
 * Controlador para la gestión de Contenidos
 * Proporciona un dashboard centralizado para acceder a todas las secciones de contenidos
 */
class ContentController extends Controller
{
    /**
     * Muestra el dashboard principal de contenidos
     * 
     * @return string
     */
    public function index()
    {
        // Obtener estadísticas generales de contenidos
        $stats = $this->getContentStats();
        
        // Obtener contenidos recientes para mostrar en el dashboard
        $recentContent = $this->getRecentContent();
        
        // Obtener métricas por categoría
        $categoryStats = $this->getCategoryStats();
        
        // Crear instancia del controlador para acceder a los métodos de utilidad
        $controller = new self();
        
        return $this->view('pages/contents/index', [
            'title' => 'Gestión de Contenidos',
            'active' => 'contents',
            'stats' => $stats,
            'recentContent' => $recentContent,
            'categoryStats' => $categoryStats,
            'controller' => $controller
        ]);
    }
    
    /**
     * Obtiene estadísticas generales de contenidos
     * 
     * @return array
     */
    private function getContentStats()
    {
        // Aquí deberías conectar con tu base de datos para obtener estadísticas reales
        // Por ahora retorno datos de ejemplo
        return [
            'total_posts' => 45,
            'published_posts' => 38,
            'draft_posts' => 7,
            'total_comments' => 156,
            'approved_comments' => 142,
            'pending_comments' => 14,
            'total_media' => 89,
            'images' => 67,
            'documents' => 22,
            'total_categories' => 12,
            'total_tags' => 34,
            'views_today' => 234,
            'views_this_month' => 5678
        ];
    }
    
    /**
     * Obtiene contenidos recientes para mostrar en el dashboard
     * 
     * @return array
     */
    private function getRecentContent()
    {
        // Aquí deberías conectar con tu base de datos para obtener contenidos recientes
        // Por ahora retorno datos de ejemplo
        return [
            [
                'id' => 'POST-123',
                'title' => 'Nuevas funcionalidades del sistema',
                'type' => 'post',
                'status' => 'published',
                'author' => 'Juan Pérez',
                'created_at' => '2 horas',
                'views' => 45,
                'comments' => 8
            ],
            [
                'id' => 'COMMENT-456',
                'title' => 'Comentario en "Guía de inicio"',
                'type' => 'comment',
                'status' => 'pending',
                'author' => 'María González',
                'created_at' => '4 horas',
                'post_title' => 'Guía de inicio rápido'
            ],
            [
                'id' => 'MEDIA-789',
                'title' => 'imagen-dashboard.png',
                'type' => 'media',
                'status' => 'active',
                'author' => 'Carlos López',
                'created_at' => '1 día',
                'file_type' => 'image',
                'file_size' => '2.3 MB'
            ],
            [
                'id' => 'POST-124',
                'title' => 'Actualización de seguridad',
                'type' => 'post',
                'status' => 'draft',
                'author' => 'Ana Martínez',
                'created_at' => '2 días',
                'views' => 0,
                'comments' => 0
            ]
        ];
    }
    
    /**
     * Obtiene estadísticas por categoría
     * 
     * @return array
     */
    private function getCategoryStats()
    {
        // Aquí deberías conectar con tu base de datos para obtener estadísticas por categoría
        // Por ahora retorno datos de ejemplo
        return [
            'Tecnología' => 15,
            'Tutoriales' => 12,
            'Noticias' => 8,
            'Actualizaciones' => 6,
            'Documentación' => 4
        ];
    }
    
    /**
     * Obtiene el color CSS para un tipo de contenido
     * 
     * @param string $type
     * @return string
     */
    public function getContentTypeColor($type)
    {
        $colors = [
            'post' => 'blue',
            'comment' => 'green',
            'media' => 'purple',
            'category' => 'orange',
            'tag' => 'indigo'
        ];
        
        return $colors[$type] ?? 'gray';
    }
    
    /**
     * Obtiene el color CSS para un estado
     * 
     * @param string $status
     * @return string
     */
    public function getStatusColor($status)
    {
        $colors = [
            'published' => 'green',
            'draft' => 'yellow',
            'pending' => 'orange',
            'approved' => 'green',
            'rejected' => 'red',
            'active' => 'blue'
        ];
        
        return $colors[$status] ?? 'gray';
    }
}
