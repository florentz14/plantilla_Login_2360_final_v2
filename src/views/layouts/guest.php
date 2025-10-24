<!DOCTYPE html>
<html lang="es" class="scroll-smooth" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light dark">
    <title><?= $this->e($title ?? 'NovaSolutions - Soluciones Tecnológicas') ?></title>
    
    <!-- Preload critical resources -->
    <link rel="preload" href="<?= $this->asset('css/app.css') ?>" as="style">
    <link rel="preload" href="<?= $this->asset('css/bootstrap-icons.css') ?>" as="style">
    
    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="<?= $this->asset('css/app.css') ?>">
    
    <!-- Icons -->
    <link rel="stylesheet" href="<?= $this->asset('css/bootstrap-icons.css') ?>">
    
    <!-- AOS Animation compilado -->
    <link rel="stylesheet" href="<?= $this->asset('css/aos.css') ?>" />
    
    <!-- FirenzeiSelect CSS -->
    <link rel="stylesheet" href="<?= $this->asset('css/select.css') ?>" />
    
    <!-- Flatpickr CSS Original -->
    <link rel="stylesheet" href="<?= $this->asset('css/flatpickr.css') ?>">
    <!-- Flatpickr Header Fix -->
    <link rel="stylesheet" href="<?= $this->asset('css/flatpickr-header-fix.css') ?>">
    
    <!-- Custom Styles -->
    <link rel="stylesheet" href="<?= $this->asset('css/styles.css') ?>">
    
    <!-- Common Form Styles -->
    <link rel="stylesheet" href="<?= $this->asset('css/form.css') ?>">
    
    <!-- Navbar CSS - Estilos del navbar -->
    <link rel="stylesheet" href="<?= $this->asset('css/navbar.css') ?>">
    
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?= csrf_token() ?>">

    <!-- Theme Colors -->
    <meta name="theme-color" media="(prefers-color-scheme: light)" content="#ffffff" id="theme-color-light">
    <meta name="theme-color" media="(prefers-color-scheme: dark)" content="#1f2937" id="theme-color-dark">
    
    <!-- Theme Configuration -->
    <script>
        // Check for saved theme preference or use system preference
        if (typeof window !== 'undefined') {
            const prefersDarkScheme = window.matchMedia('(prefers-color-scheme: dark)');
            const savedTheme = localStorage.getItem('theme');
            
            // Apply the saved theme, or system preference if no saved theme
            if (savedTheme === 'dark' || (!savedTheme && prefersDarkScheme.matches)) {
                document.documentElement.classList.add('dark');
                document.documentElement.setAttribute('data-theme', 'dark');
            } else {
                document.documentElement.classList.remove('dark');
                document.documentElement.setAttribute('data-theme', 'light');
            }
        }
    </script>

    <!-- Preload critical fonts -->
    <!-- Inter Fonts (Local) -->
    <link rel="stylesheet" href="<?= $this->asset('css/inter-fonts.css') ?>">

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="<?= $this->asset('img/favicon-32x32.png') ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= $this->asset('img/favicon-16x16.png') ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= $this->asset('img/apple-touch-icon.png') ?>">
    <link rel="manifest" href="<?= $this->asset('site.webmanifest') ?>">

    <!-- PWA Support -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <!-- Alpine.js compilado -->
    <script type="module" src="<?= $this->asset('js/alpine.js') ?>"></script>

    <!-- Styles de la plantilla -->
    <?= $this->section('styles') ?>
</head>
<body class="antialiased text-gray-800 dark:text-gray-200 bg-white dark:bg-gray-900 flex flex-col min-h-screen transition-colors duration-200 ease-in-out">

    <!-- Navbar -->
    <?php $this->insert('layouts/components/public/navbar') ?>
    
    <!-- Contenido principal -->
    <main class="flex-grow pt-16">
        <?= $this->section('main_content') ?>
    </main>
    
    <!-- Footer -->
    <?php $this->insert('layouts/components/public/footer') ?>
    
    <!-- Flatpickr -->
    <script src="<?= $this->asset('js/flatpickr.js') ?>"></script>
    
    <!-- Flatpickr Auto Initialization -->
    <script src="<?= $this->asset('js/flatpickr-auto-init.js') ?>"></script>
    
    <!-- SweetAlert2 -->
    <script src="<?= $this->asset('js/sweetalert2.min.js') ?>"></script>
    
    <script>
        // Initialize custom settings
        document.addEventListener('DOMContentLoaded', function() {
            
            // Initialize Flatpickr for date inputs
            const dateInputs = document.querySelectorAll('.flatpickr-date');
            dateInputs.forEach(function(input) {
                flatpickr(input, {
                    locale: 'es',
                    dateFormat: 'Y-m-d',
                    allowInput: true,
                    clickOpens: true,
                    disableMobile: false,
                    placeholder: input.placeholder || 'Seleccionar fecha...',
                    maxDate: 'today',
                    static: false,
                    position: 'auto',
                    appendTo: document.body,
                    theme: 'material_blue',
                    closeOnSelect: true,
                    animate: true,
                    onChange: function(selectedDates, dateStr, instance) {
                        // Proporcionar feedback visual al seleccionar una fecha
                        if (selectedDates.length > 0) {
                            input.style.borderColor = '#10b981';
                            setTimeout(() => {
                                input.style.borderColor = '';
                            }, 2000);
                        }
                    }
                });
            });
        });
    </script>


    <!-- Scripts -->
    
    <!-- FirenzeiSelect -->
    <script type="module" src="<?= $this->asset('js/firenzei-select-init.js') ?>"></script>
    
    <!-- AOS compilado -->
    <script type="module" src="<?= $this->asset('js/aos.js') ?>"></script>
    
    <!-- SweetAlert2 -->
    <script src="<?= $this->asset('js/sweetalert2.min.js') ?>"></script>
    <script>
        // Configurar funciones globales de SweetAlert2
        if (typeof Swal !== 'undefined') {
            // Configuración predeterminada
            Swal.default = {
                confirmButtonColor: '#3b82f6',
                cancelButtonColor: '#6c757d',
                buttonsStyling: true,
                customClass: {
                    confirmButton: 'btn',
                    cancelButton: 'btn btn-secondary'
                },
                reverseButtons: true
            };
            
            // Hacer Swal disponible globalmente
            window.Swal = Swal;
            
            // Función para mostrar alerta de bienvenida
            window.showWelcomeAlert = function() {
                if (window.welcomeAlertShown) {
                    return;
                }
                
                window.welcomeAlertShown = true;
                
                Swal.fire({
                    title: '¡Bienvenido!',
                    text: 'Tu cuenta ha sido creada exitosamente. ¡Ya puedes comenzar a usar la plataforma!',
                    icon: 'success',
                    confirmButtonText: '¡Empezar!',
                    confirmButtonColor: '#10b981',
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }).then(function(result) {
                    if (result.isConfirmed) {
                        window.history.replaceState({}, document.title, window.location.pathname);
                    }
                });
            };
            
            // Función para mostrar alerta de error
            window.showErrorAlert = function(title, text) {
                Swal.fire({
                    title: title || 'Error',
                    text: text || 'Ha ocurrido un error inesperado.',
                    icon: 'error',
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#ef4444'
                });
            };
            
            // Función para mostrar alerta de éxito
            window.showSuccessAlert = function(title, text) {
                Swal.fire({
                    title: title || 'Éxito',
                    text: text || 'Operación completada exitosamente.',
                    icon: 'success',
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#10b981'
                });
            };
            
            // Función para mostrar confirmación
            window.showConfirmAlert = function(title, text, confirmCallback, cancelCallback) {
                Swal.fire({
                    title: title || 'Confirmar',
                    text: text || '¿Estás seguro de que quieres continuar?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, continuar',
                    cancelButtonText: 'Cancelar',
                    confirmButtonColor: '#3b82f6',
                    cancelButtonColor: '#6c757d'
                }).then(function(result) {
                    if (result.isConfirmed && confirmCallback) {
                        confirmCallback();
                    } else if (result.isDismissed && cancelCallback) {
                        cancelCallback();
                    }
                });
            };
            
            // Auto-mostrar alerta de bienvenida si viene del registro
            document.addEventListener('DOMContentLoaded', function() {
                if (new URLSearchParams(window.location.search).get('from') === 'register') {
                    setTimeout(function() {
                        window.showWelcomeAlert();
                    }, 500);
                }
            });
        }
    </script>
    
<!-- ValidJS - Sistema de validación avanzado inspirado en Zod -->

    <!-- Date-fns - Librería para manejo de fechas -->
    <script type="module" src="<?= $this->asset('js/dateFns.js') ?>"></script>
    
    <!-- Sistema de Traducciones Completo -->
    <script src="<?= $this->asset('js/i18n-complete.js') ?>"></script>
    
    <!-- Axios - Cliente HTTP con configuración personalizada -->
    <script type="module" src="<?= $this->asset('js/axios.js') ?>"></script>

    <!-- Flatpickr - Librería para selección de fechas -->
    <script src="<?= $this->asset('js/flatpickr.js') ?>"></script>
    
    <?= $this->section('scripts') ?>
    
    <script>
        // Scripts adicionales del layout
        document.addEventListener('DOMContentLoaded', function() {
            // Aquí puedes agregar cualquier script específico del layout
        });
    </script>

    <!-- Welcome Alert Script -->
    <script>
    // Script para mostrar SweetAlert de bienvenida después del registro
    (function() {
        // Verificar si viene de registro exitoso
        const urlParams = new URLSearchParams(window.location.search);
        const fromRegister = urlParams.get('from') === 'register';
        
        if (fromRegister) {
            // Verificar si ya se mostró el alert para evitar duplicados
            if (window.welcomeAlertShown) {
                return;
            }
            
            // Función para mostrar el alert
            function showWelcomeAlert() {
                if (typeof Swal !== 'undefined') {
                    window.welcomeAlertShown = true; // Marcar como mostrado
                    
                    Swal.fire({
                        title: '¡Bienvenido!',
                        text: 'Tu cuenta ha sido creada exitosamente. ¡Ya puedes comenzar a usar la plataforma!',
                        icon: 'success',
                        confirmButtonText: '¡Empezar!',
                        confirmButtonColor: '#10b981',
                        allowOutsideClick: false,
                        allowEscapeKey: false
                    }).then(function(result) {
                        if (result.isConfirmed) {
                            window.history.replaceState({}, document.title, window.location.pathname);
                        }
                    });
                } else {
                    // Fallback
                    alert('¡Bienvenido! Tu cuenta ha sido creada exitosamente.');
                }
            }
            
            // Mostrar inmediatamente
            showWelcomeAlert();
        }
    })();
    </script>

    <!-- SweetAlert Custom Styles -->
    <style>
    .swal2-popup-custom {
        border-radius: 16px !important;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25) !important;
    }
    
    .swal2-title-custom {
        color: #1f2937 !important;
        font-weight: 600 !important;
        font-size: 1.5rem !important;
    }
    
    .swal2-content-custom {
        color: #6b7280 !important;
        font-size: 1rem !important;
    }
    
    .swal2-confirm {
        border-radius: 8px !important;
        font-weight: 500 !important;
        padding: 12px 24px !important;
    }
    </style>
</body>
</html>