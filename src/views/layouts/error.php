<?php
/**
 * Error Layout Template (Plates)
 * Basado en el layout main pero adaptado para páginas de error
 * 
 * Variables disponibles:
 * - int        $httpCode   → Código HTTP del error (ej. 404, 500)
 * - string     $message    → Mensaje general a mostrar
 * - ?Throwable $exception  → Excepción capturada (si aplica)
 * - bool       APP_DEBUG   → Constante global que indica si se muestran detalles
 */

/**
 * Helper function to get error heading based on HTTP code
 */
function getErrorHeading($code, $lang = 'es') {
    $headings = [
        'es' => [
            400 => 'Solicitud incorrecta',
            401 => 'No autorizado',
            403 => 'Acceso prohibido',
            404 => 'Página no encontrada',
            405 => 'Método no permitido',
            419 => 'Página expirada',
            422 => 'Datos inválidos',
            429 => 'Demasiadas solicitudes',
            500 => 'Error del servidor',
            503 => 'Servicio no disponible'
        ],
        'en' => [
            400 => 'Bad Request',
            401 => 'Unauthorized',
            403 => 'Forbidden',
            404 => 'Page Not Found',
            405 => 'Method Not Allowed',
            419 => 'Page Expired',
            422 => 'Unprocessable Entity',
            429 => 'Too Many Requests',
            500 => 'Server Error',
            503 => 'Service Unavailable'
        ]
    ];
    
    return $headings[$lang][$code] ?? ($lang === 'es' ? 'Error' : 'Error');
}

// Set default values for template variables
$httpCode = isset($httpCode) ? (int)$httpCode : 500;
$message = isset($message) ? $this->e($message) : 'Ha ocurrido un error inesperado';
$exception = isset($exception) ? $exception : null;
$appName = isset($appName) ? $this->e($appName) : 'NovaSolutions';
$title = isset($title) ? $this->e($title) : 'Error';

// Detectar idioma
$locale = env('APP_LOCALE', 'es'); 
$locale = strtolower(substr($locale, 0, 2)); // solo 2 letras

// Traducciones básicas
$texts = [
    'es' => [
        'title'       => $title,
        'heading'     => getErrorHeading($httpCode),
        'unexpected'  => 'Ha ocurrido un error inesperado',
        'details'     => 'Detalles del error',
        'file'        => 'Archivo',
        'line'        => 'Línea',
        'trace'       => 'Rastro de la pila',
        'footer'      => 'Todos los derechos reservados',
        'back_home'   => 'Volver al inicio',
        'go_back'     => 'Página anterior',
        'retry'       => 'Reintentar',
    ],
    'en' => [
        'title'       => $title,
        'heading'     => getErrorHeading($httpCode, 'en'),
        'unexpected'  => 'An unexpected error occurred',
        'details'     => 'Error details',
        'file'        => 'File',
        'line'        => 'Line',
        'trace'       => 'Stack trace',
        'footer'      => 'All rights reserved',
        'back_home'   => 'Back to Home',
        'go_back'     => 'Go Back',
        'retry'       => 'Retry',
    ]
];

// Seleccionar idioma o fallback a inglés
$t = $texts[$locale] ?? $texts['en'];
?>
<!DOCTYPE html>
<html lang="<?= $this->e($locale) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($t['title']) ?> - <?= $this->e((string) $httpCode) ?></title>

    <!-- Meta Tags -->
    <meta name="description" content="<?= $this->e($t['heading']) ?>">
    <meta name="author" content="NovaSolutions">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#dc2626">

    <!-- Tailwind CSS 4 -->
    <link rel="stylesheet" href="<?= $this->asset('css/app.css') ?>">
    
    <!-- Navbar CSS - Estilos del navbar -->
    <link rel="stylesheet" href="<?= $this->asset('css/navbar.css') ?>">

    <!-- Alpine.js compilado con todos los componentes incluidos -->
    <script type="module" src="<?= $this->asset('js/alpine.js') ?>"></script>

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- AOS CSS -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
</head>

<body class="bg-gray-50 font-inter">
    <!-- Navbar -->
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="<?= url('/') ?>" class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                            <i class="bi bi-shield-check text-white text-lg"></i>
                        </div>
                        <span class="text-xl font-bold text-gray-900"><?= $this->e($appName) ?></span>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="<?= url('/') ?>" class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                        <i class="bi bi-house mr-1"></i>
                        Inicio
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl w-full">
            <!-- Error Card -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden" data-aos="zoom-in" data-aos-duration="1000">
                <div class="px-6 py-8 text-center">
                    <!-- Error Icon -->
                    <div class="text-6xl text-red-600 mb-4" data-aos="fade-down" data-aos-delay="200">
                        <i class="bi bi-<?= $httpCode === 404 ? 'exclamation-triangle' : ($httpCode === 500 ? 'x-circle' : 'exclamation-circle') ?>"></i>
                    </div>
                    
                    <!-- Error Code -->
                    <h1 class="text-5xl md:text-6xl font-bold text-red-600 mb-4 drop-shadow-lg" data-aos="fade-down" data-aos-delay="300">
                        <?= $this->e((string) $httpCode) ?>
                    </h1>
                    
                    <!-- Error Heading -->
                    <h2 class="text-2xl md:text-3xl font-semibold text-gray-900 mb-4" data-aos="fade-up" data-aos-delay="400">
                        <?= $this->e($t['heading']) ?>
                    </h2>
                    
                    <!-- Error Message -->
                    <p class="text-lg text-gray-600 mb-8" data-aos="fade-up" data-aos-delay="600">
                        <?= $this->e($message ?: $t['unexpected']) ?>
                    </p>

                    <!-- Debug Information (only in debug mode) -->
                    <?php if (defined('APP_DEBUG') && APP_DEBUG && $exception): ?>
                        <div class="bg-gray-100 rounded-lg p-4 font-mono text-sm text-gray-700 mb-6 text-left" data-aos="fade-up" data-aos-delay="800">
                            <h4 class="mb-3 text-gray-900 font-semibold">
                                <i class="bi bi-bug mr-2"></i><?= $this->e($t['details']) ?>
                            </h4>
                            <p class="mb-2"><strong><?= $this->e($t['file']) ?>:</strong> <?= $this->e($exception->getFile()) ?> (<?= $this->e($t['line']) ?> <?= $exception->getLine() ?>)</p>
                            <p class="mb-2"><strong>Exception:</strong> <?= $this->e(get_class($exception)) ?></p>
                            <p class="mb-3"><strong>Message:</strong> <?= $this->e($exception->getMessage()) ?></p>
                            <div>
                                <strong><?= $this->e($t['trace']) ?>:</strong>
                                <pre class="mt-2 text-xs overflow-auto whitespace-pre-wrap bg-gray-200 p-2 rounded"><?= $this->e($exception->getTraceAsString()) ?></pre>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center" data-aos="fade-up" data-aos-delay="1000">
                        <a href="<?= url('/') ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-blue-600/30 inline-flex items-center gap-2">
                            <i class="bi bi-house"></i>
                            <?= $this->e($t['back_home']) ?>
                        </a>
                        <button onclick="goBack()" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-emerald-600/30 inline-flex items-center gap-2">
                            <i class="bi bi-arrow-left"></i>
                            <?= $this->e($t['go_back']) ?>
                        </button>
                        <button onclick="window.location.reload()" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-gray-600/30 inline-flex items-center gap-2">
                            <i class="bi bi-arrow-clockwise"></i>
                            <?= $this->e($t['retry']) ?>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center mt-8" data-aos="fade-up" data-aos-delay="1200">
                <p class="text-gray-500 text-sm">
                    <?= $this->e($appName) ?> &copy; <?= date('Y') ?> - <?= $this->e($t['footer']) ?>
                </p>
            </div>
        </div>
    </main>

    <!-- AOS JS -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            offset: 100,
        });

        // Función para manejar el botón "Página anterior"
        function goBack() {
            // Verificar si hay historial disponible
            if (window.history.length > 1) {
                window.history.back();
            } else {
                // Si no hay historial, redirigir al inicio
                window.location.href = '<?= url('/') ?>';
            }
        }

        // Ocultar el botón "Página anterior" si no hay historial
        document.addEventListener('DOMContentLoaded', function() {
            const backButton = document.querySelector('.btn-back');
            if (window.history.length <= 1 && backButton) {
                backButton.style.display = 'none';
            }
        });
    </script>
</body>
</html>