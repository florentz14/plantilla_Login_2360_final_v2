<?php

namespace App\Http\Controllers;


/**
 * Controlador para la gestión de Issues
 * Proporciona un dashboard centralizado para acceder a todas las secciones de issues
 */
class IssueController extends Controller
{
    /**
     * Muestra el dashboard principal de issues
     * 
     * @return string
     */
    public function index()
    {
        // Obtener estadísticas generales de issues
        $stats = $this->getIssuesStats();
        
        // Obtener issues recientes para mostrar en el dashboard
        $recentIssues = $this->getRecentIssues();
        
        // Obtener métricas por categoría
        $categoryStats = $this->getCategoryStats();
        
        // Crear instancia del controlador para acceder a los métodos de utilidad
        $controller = new self();
        
        return $this->view('pages/issues/index', [
            'title' => 'Gestión de Issues',
            'active' => 'issues',
            'stats' => $stats,
            'recentIssues' => $recentIssues,
            'categoryStats' => $categoryStats,
            'controller' => $controller
        ]);
    }
    
    /**
     * Obtiene estadísticas generales de issues
     * 
     * @return array
     */
    private function getIssuesStats()
    {
        // Aquí deberías conectar con tu base de datos para obtener estadísticas reales
        // Por ahora retorno datos de ejemplo
        return [
            'total' => 156,
            'incidents' => 24,
            'tasks' => 18,
            'test_cases' => 12,
            'iterations' => 8,
            'projects' => 15,
            'critical' => 3,
            'high' => 12,
            'medium' => 45,
            'low' => 96,
            'resolved' => 89,
            'in_progress' => 34,
            'pending' => 33
        ];
    }
    
    /**
     * Obtiene issues recientes para mostrar en el dashboard
     * 
     * @return array
     */
    private function getRecentIssues()
    {
        // Aquí deberías conectar con tu base de datos para obtener issues recientes
        // Por ahora retorno datos de ejemplo
        return [
            [
                'id' => 'INC-2547',
                'title' => 'Servidor de producción sin respuesta',
                'priority' => 'critical',
                'status' => 'open',
                'reporter' => 'Juan Pérez',
                'created_at' => '15 minutos',
                'category' => 'Infraestructura'
            ],
            [
                'id' => 'INC-2546',
                'title' => 'Error en módulo de pagos',
                'priority' => 'high',
                'status' => 'in_progress',
                'reporter' => 'María González',
                'created_at' => '2 horas',
                'category' => 'Aplicación'
            ],
            [
                'id' => 'TASK-1234',
                'title' => 'Implementar nueva funcionalidad de reportes',
                'priority' => 'medium',
                'status' => 'pending',
                'reporter' => 'Carlos López',
                'created_at' => '1 día',
                'category' => 'Desarrollo'
            ],
            [
                'id' => 'TC-123',
                'title' => 'Prueba de funcionalidad de login',
                'priority' => 'medium',
                'status' => 'pending',
                'reporter' => 'Ana Martínez',
                'created_at' => '3 días',
                'category' => 'QA'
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
            'Infraestructura' => 15,
            'Aplicación' => 28,
            'Desarrollo' => 42,
            'Mantenimiento' => 18,
            'Seguridad' => 8,
            'Performance' => 12,
            'UX/UI' => 23,
            'Otros' => 10
        ];
    }
    
    /**
     * Obtiene el color CSS para una prioridad
     * 
     * @param string $priority
     * @return string
     */
    public function getPriorityColor($priority)
    {
        $colors = [
            'critical' => 'red',
            'high' => 'orange',
            'medium' => 'yellow',
            'low' => 'green'
        ];
        
        return $colors[$priority] ?? 'gray';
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
            'open' => 'red',
            'in_progress' => 'blue',
            'pending' => 'yellow',
            'resolved' => 'green',
            'approved' => 'green'
        ];
        
        return $colors[$status] ?? 'gray';
    }
}
