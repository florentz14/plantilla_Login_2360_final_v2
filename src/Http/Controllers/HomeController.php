<?php

namespace App\Http\Controllers;

/**
 * Controlador para la página de inicio
 */
class HomeController extends Controller
{
    /**
     * Muestra la página de inicio
     * 
     * @return void
     */
    public function index()
    {
        return $this->view('pages/home');
    }

    /**
     * Muestra la página de contacto
     * 
     * @return void
     */
    public function contact(): void
    {
        $this->view('pages/static/contact');
    }

    /**
     * Muestra la página de servicios
     * 
     * @return void
     */
    public function services(): void
    {
        $this->view('pages/static/services');
    }

    /**
     * Muestra la página sobre nosotros
     * 
     * @return void
     */
    public function about(): void
    {
        $this->view('pages/static/about');
    }

    /**
     * Muestra la página de términos y condiciones
     * 
     * @return void
     */
    public function terms(): void
    {
        $this->view('pages/static/terms');
    }

    /**
     * Muestra la página de privacidad
     * 
     * @return void
     */
    public function privacy(): void
    {
        $this->view('pages/static/privacy');
    }

    /**
     * Muestra la página de ayuda
     * 
     * @return void
     */
    public function help()
    {
        return $this->view('pages/help/index');
    }

    /**
     * Muestra la página de FAQ
     * 
     * @return void
     */
    public function faq()
    {
        return $this->view('pages/help/faq');
    }

    /**
     * Muestra la página de documentación
     * 
     * @return void
     */
    public function doc(): void
    {
        $this->view('pages/static/doc');
    }

    // ==========================================
    // API METHODS
    // ==========================================

    /**
     * API Index
     * 
     * @return void
     */
    public function apiIndex(): void
    {
        $this->jsonResponse([
            'success' => true,
            'data' => [
                'title' => 'Bienvenido a la API',
                'message' => 'API funcionando correctamente',
                'version' => '1.0.0',
                'timestamp' => date('Y-m-d H:i:s')
            ]
        ]);
    }

    /**
     * API Contact
     * 
     * @return void
     */
    public function apiContact(): void
    {
        $this->jsonResponse([
            'success' => true,
            'data' => [
                'contact_info' => [
                    'email' => 'contacto@example.com',
                    'phone' => '+1 234 567 8900',
                    'address' => '123 Main St, City, State 12345',
                    'hours' => 'Lunes a Viernes: 9:00 AM - 6:00 PM'
                ]
            ]
        ]);
    }

    /**
     * API Services
     * 
     * @return void
     */
    public function apiServices(): void
    {
        $this->jsonResponse([
            'success' => true,
            'data' => [
                'services' => [
                    [
                        'id' => 1,
                        'name' => 'Desarrollo Web',
                        'description' => 'Desarrollo de aplicaciones web modernas',
                        'price' => '$1000+'
                    ],
                    [
                        'id' => 2,
                        'name' => 'Consultoría',
                        'description' => 'Consultoría técnica especializada',
                        'price' => '$150/hora'
                    ],
                    [
                        'id' => 3,
                        'name' => 'Mantenimiento',
                        'description' => 'Mantenimiento y soporte técnico',
                        'price' => '$500/mes'
                    ]
                ]
            ]
        ]);
    }

    /**
     * API About
     * 
     * @return void
     */
    public function apiAbout(): void
    {
        $this->jsonResponse([
            'success' => true,
            'data' => [
                'about' => [
                    'company' => 'Mi Empresa',
                    'description' => 'Somos una empresa especializada en desarrollo de software',
                    'founded' => '2020',
                    'employees' => 25,
                    'mission' => 'Proporcionar soluciones tecnológicas innovadoras',
                    'vision' => 'Ser líder en el mercado de desarrollo de software'
                ]
            ]
        ]);
    }

    /**
     * API Terms
     * 
     * @return void
     */
    public function apiTerms(): void
    {
        $this->jsonResponse([
            'success' => true,
            'data' => [
                'terms' => [
                    'title' => 'Términos y Condiciones',
                    'content' => 'Aquí van los términos y condiciones de uso...',
                    'last_updated' => '2024-01-01',
                    'version' => '1.0'
                ]
            ]
        ]);
    }

    /**
     * API Privacy
     * 
     * @return void
     */
    public function apiPrivacy(): void
    {
        $this->jsonResponse([
            'success' => true,
            'data' => [
                'privacy' => [
                    'title' => 'Política de Privacidad',
                    'content' => 'Aquí va la política de privacidad...',
                    'last_updated' => '2024-01-01',
                    'version' => '1.0'
                ]
            ]
        ]);
    }

    /**
     * API Help
     * 
     * @return void
     */
    public function apiHelp(): void
    {
        $this->jsonResponse([
            'success' => true,
            'data' => [
                'help' => [
                    'sections' => [
                        [
                            'title' => 'Cómo empezar',
                            'content' => 'Guía para nuevos usuarios...'
                        ],
                        [
                            'title' => 'Preguntas frecuentes',
                            'content' => 'Respuestas a preguntas comunes...'
                        ],
                        [
                            'title' => 'Contacto',
                            'content' => 'Información de contacto...'
                        ]
                    ]
                ]
            ]
        ]);
    }

    /**
     * API FAQ
     * 
     * @return void
     */
    public function apiFaq(): void
    {
        $this->jsonResponse([
            'success' => true,
            'data' => [
                'faq' => [
                    [
                        'question' => '¿Cómo puedo registrarme?',
                        'answer' => 'Puedes registrarte usando el formulario de registro...'
                    ],
                    [
                        'question' => '¿Cómo restablezco mi contraseña?',
                        'answer' => 'Usa la opción de "Olvidé mi contraseña"...'
                    ],
                    [
                        'question' => '¿Cómo contacto soporte?',
                        'answer' => 'Puedes contactarnos a través del formulario de contacto...'
                    ]
                ]
            ]
        ]);
    }

    /**
     * API Health Check
     * 
     * @return void
     */
    public function apiHealthCheck(): void
    {
        $this->jsonResponse([
            'success' => true,
            'message' => 'API is healthy',
            'data' => [
                'status' => 'ok',
                'timestamp' => date('Y-m-d H:i:s'),
                'version' => '1.0.0',
                'uptime' => '99.9%'
            ]
        ]);
    }

    /**
     * API System Info
     * 
     * @return void
     */
    public function apiSystemInfo(): void
    {
        $this->jsonResponse([
            'success' => true,
            'data' => [
                'system' => [
                    'php_version' => PHP_VERSION,
                    'server' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
                    'memory_limit' => ini_get('memory_limit'),
                    'max_execution_time' => ini_get('max_execution_time'),
                    'upload_max_filesize' => ini_get('upload_max_filesize')
                ]
            ]
        ]);
    }

    /**
     * API Version
     * 
     * @return void
     */
    public function apiVersion(): void
    {
        $this->jsonResponse([
            'success' => true,
            'data' => [
                'version' => '1.0.0',
                'build' => '2024.01.01',
                'environment' => 'production'
            ]
        ]);
    }

    /**
     * API Search
     * 
     * @return void
     */
    public function apiSearch(): void
    {
        $query = $_GET['q'] ?? '';
        
        if (empty($query)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Query parameter is required'
            ], 400);
        }

        // Simular búsqueda
        $this->jsonResponse([
            'success' => true,
            'data' => [
                'query' => $query,
                'results' => [
                    [
                        'title' => 'Resultado 1',
                        'description' => 'Descripción del resultado 1',
                        'url' => '/resultado-1'
                    ],
                    [
                        'title' => 'Resultado 2',
                        'description' => 'Descripción del resultado 2',
                        'url' => '/resultado-2'
                    ]
                ],
                'total' => 2
            ]
        ]);
    }

    /**
     * Envía una respuesta JSON
     * 
     * @param array $data Datos de la respuesta
     * @param int $status Código de estado HTTP
     * @param array $headers Headers adicionales
     * @return never
     */
    protected function jsonResponse(array $data = [], int $status = 200, array $headers = []): never
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    // ==========================================
    // ADDITIONAL WEB METHODS
    // ==========================================

    /**
     * Health check
     * 
     * @return void
     */
    public function healthCheck(): void
    {
        $this->jsonResponse([
            'status' => 'ok',
            'timestamp' => date('Y-m-d H:i:s'),
            'version' => '1.0.0'
        ]);
    }

    /**
     * Página de mantenimiento
     * 
     * @return void
     */
    public function maintenance(): void
    {
        $this->view('errors/maintenance', [
            'message' => 'Sitio en mantenimiento',
            'estimated_time' => '2 horas'
        ]);
    }

    /**
     * Cambiar idioma
     * 
     * @param string $locale
     * @return void
     */
    public function switchLanguage(string $locale): void
    {
        // Simular cambio de idioma
        $this->session->set('locale', $locale);
        $this->flash('success', 'Idioma cambiado a ' . $locale);
        $this->back();
    }

    /**
     * Cambiar tema
     * 
     * @param string $theme
     * @return void
     */
    public function switchTheme(string $theme): void
    {
        // Simular cambio de tema
        $this->session->set('theme', $theme);
        $this->flash('success', 'Tema cambiado a ' . $theme);
        $this->back();
    }

    /**
     * Error 403 - Prohibido
     * 
     * @return void
     */
    public function error403(): void
    {
        http_response_code(403);
        $this->view('errors/403', [
            'title' => 'Acceso Prohibido',
            'message' => 'No tienes permisos para acceder a esta página'
        ]);
    }

    /**
     * Error 404 - No encontrado
     * 
     * @return void
     */
    public function error404(): void
    {
        http_response_code(404);
        $this->view('errors/404', [
            'title' => 'Página no encontrada',
            'message' => 'La página que buscas no existe'
        ]);
    }

    /**
     * Error 500 - Error del servidor
     * 
     * @return void
     */
    public function error500(): void
    {
        http_response_code(500);
        $this->view('errors/500', [
            'title' => 'Error del servidor',
            'message' => 'Ha ocurrido un error interno del servidor'
        ]);
    }

    /**
     * Página 404 para rutas no encontradas
     * 
     * @return void
     */
    public function notFound(): void
    {
        $this->error404();
    }

    /**
     * Documentación de la API
     * 
     * @return void
     */
    public function apiDocs()
    {
        return $this->view('pages/help/api-docs', [
            'title' => 'Documentación de la API',
            'version' => '1.0.0'
        ]);
    }

    /**
     * Estado de la API
     * 
     * @return void
     */
    public function apiStatus(): void
    {
        $this->view('api/status', [
            'status' => 'ok',
            'timestamp' => date('Y-m-d H:i:s'),
            'version' => '1.0.0'
        ]);
    }

    /**
     * Interfaz de prueba de la API
     * 
     * @return void
     */
    public function apiTest(): void
    {
        $this->view('api/test', [
            'title' => 'Prueba de la API',
            'endpoints' => [
                'GET /api/v1/system/health',
                'POST /api/v1/auth/login',
                'GET /api/v1/home/'
            ]
        ]);
    }

    /**
     * Muestra las guías de issues
     * 
     * @return void
     */
    public function issueGuides()
    {
        return $this->view('pages/help/issue-guides', [
            'title' => 'Guías de Issue Tracking'
        ]);
    }

    /**
     * Muestra la página de soporte
     * 
     * @return void
     */
    public function support()
    {
        return $this->view('pages/help/support', [
            'title' => 'Contactar Soporte'
        ]);
    }

    /**
     * Muestra la página para reportar bugs
     * 
     * @return void
     */
    public function reportBug()
    {
        return $this->view('pages/help/report-bug', [
            'title' => 'Reportar Bug'
        ]);
    }
}
