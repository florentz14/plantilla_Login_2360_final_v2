<?php $this->layout('layouts/guest', ['title' => 'Centro de Ayuda - NovaSolutions']) ?>

<!-- Hero Section Optimizada -->
<section class="relative bg-gradient-to-br from-slate-900 via-teal-900 to-slate-900 text-white py-40 overflow-hidden min-h-[80vh]">
    <!-- Background Overlay -->
    <div class="absolute inset-0 bg-gradient-to-r from-teal-500/10 to-green-500/10"></div>
    
    <!-- SVG Background Pattern -->
    <div class="absolute inset-0 opacity-30">
        <svg class="w-full h-full" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg">
            <!-- Geometric shapes for help/support theme -->
            <defs>
                <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#14b8a6;stop-opacity:0.6" />
                    <stop offset="100%" style="stop-color:#06b6d4;stop-opacity:0.3" />
                </linearGradient>
                <linearGradient id="grad2" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#10b981;stop-opacity:0.4" />
                    <stop offset="100%" style="stop-color:#14b8a6;stop-opacity:0.2" />
                </linearGradient>
            </defs>
            <!-- Help and support shapes -->
            <circle cx="80" cy="80" r="15" fill="url(#grad1)" />
            <circle cx="320" cy="120" r="20" fill="url(#grad2)" />
            <circle cx="150" cy="200" r="12" fill="url(#grad1)" />
            <circle cx="280" cy="280" r="18" fill="url(#grad2)" />
            <circle cx="60" cy="320" r="14" fill="url(#grad1)" />
            <circle cx="380" cy="60" r="16" fill="url(#grad2)" />
            
            <!-- Connection lines representing support -->
            <path d="M80,80 Q150,120 320,120" stroke="url(#grad1)" stroke-width="1" fill="none" opacity="0.5"/>
            <path d="M150,200 Q200,180 280,280" stroke="url(#grad2)" stroke-width="1" fill="none" opacity="0.4"/>
            <path d="M60,320 Q120,250 280,280" stroke="url(#grad1)" stroke-width="1" fill="none" opacity="0.3"/>
            
            <!-- Question mark/help shapes -->
            <g transform="translate(350,300)" opacity="0.6">
                <circle cx="15" cy="15" r="12" fill="none" stroke="url(#grad1)" stroke-width="1.5"/>
                <path d="M15,8 Q15,12 15,16" stroke="url(#grad1)" stroke-width="2" fill="none"/>
                <circle cx="15" cy="20" r="1" fill="url(#grad1)"/>
            </g>
            
            <g transform="translate(20,180)" opacity="0.5">
                <circle cx="12" cy="12" r="8" fill="none" stroke="url(#grad2)" stroke-width="1.5"/>
                <path d="M12,6 Q12,9 12,12" stroke="url(#grad2)" stroke-width="1.5" fill="none"/>
                <circle cx="12" cy="15" r="0.8" fill="url(#grad2)"/>
            </g>
        </svg>
    </div>
    
    <!-- Content Container -->
    <div class="relative container mx-auto px-6 h-full flex items-center justify-center">
        <div class="max-w-4xl mx-auto text-center space-y-8 py-16">
            <!-- Título Principal -->
            <h1 class="text-5xl md:text-6xl font-bold" data-aos="fade-down">
                <i class="bi bi-question-circle mr-4"></i>Centro de Ayuda
            </h1>
            
            <!-- Subtítulo -->
            <p class="text-xl md:text-2xl text-green-100" data-aos="fade-up" data-aos-delay="200">
                Encuentra respuestas a tus preguntas y obtén soporte técnico
            </p>
        </div>
    </div>
</section>

<!-- Help Content -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Quick Links Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-lg p-6 sticky top-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            <i class="bi bi-list-ul mr-2"></i>Acceso Rápido
                        </h3>
                        <nav class="space-y-2">
                            <a href="#getting-started" class="block py-2 px-3 text-sm text-gray-600 hover:text-green-600 hover:bg-green-50 rounded-lg transition-colors">
                                <i class="bi bi-play-circle mr-2"></i>Primeros Pasos
                            </a>
                            <a href="#faq" class="block py-2 px-3 text-sm text-gray-600 hover:text-green-600 hover:bg-green-50 rounded-lg transition-colors">
                                <i class="bi bi-chat-quote mr-2"></i>Preguntas Frecuentes
                            </a>
                            <a href="#contact-support" class="block py-2 px-3 text-sm text-gray-600 hover:text-green-600 hover:bg-green-50 rounded-lg transition-colors">
                                <i class="bi bi-envelope mr-2"></i>Contactar Soporte
                            </a>
                            <a href="#documentation" class="block py-2 px-3 text-sm text-gray-600 hover:text-green-600 hover:bg-green-50 rounded-lg transition-colors">
                                <i class="bi bi-book mr-2"></i>Documentación
                            </a>
                        </nav>
                        
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <h4 class="font-semibold text-gray-900 mb-3">Enlaces Útiles</h4>
                            <div class="space-y-2">
                                <a href="<?= url('/doc') ?>" class="block text-sm text-blue-600 hover:text-blue-800">
                                    <i class="bi bi-file-text mr-2"></i>Documentación Completa
                                </a>
                                <a href="<?= url('/faq') ?>" class="block text-sm text-blue-600 hover:text-blue-800">
                                    <i class="bi bi-question-diamond mr-2"></i>FAQ Detallado
                                </a>
                                <a href="<?= url('/privacy') ?>" class="block text-sm text-blue-600 hover:text-blue-800">
                                    <i class="bi bi-shield-check mr-2"></i>Política de Privacidad
                                </a>
                                <a href="<?= url('/terms') ?>" class="block text-sm text-blue-600 hover:text-blue-800">
                                    <i class="bi bi-file-earmark-text mr-2"></i>Términos y Condiciones
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        
                        <!-- Getting Started -->
                        <section id="getting-started" class="mb-12">
                            <h2 class="text-3xl font-bold text-gray-900 mb-6">
                                <i class="bi bi-play-circle text-green-600 mr-3"></i>Primeros Pasos
                            </h2>
                            <div class="prose max-w-none">
                                <p class="text-gray-600 mb-6">
                                    Bienvenido al Centro de Ayuda de NovaSolutions. Aquí encontrarás toda la información necesaria para comenzar a usar nuestra plataforma.
                                </p>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                                        <h3 class="font-semibold text-blue-800 mb-3">
                                            <i class="bi bi-person-plus text-blue-600 mr-2"></i>Crear Cuenta
                                        </h3>
                                        <p class="text-blue-700 text-sm mb-3">Regístrate para acceder a todas las funcionalidades</p>
                                        <a href="<?= url('/register') ?>" class="text-blue-600 hover:text-blue-800 font-medium text-sm">Crear cuenta →</a>
                                    </div>
                                    <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                                        <h3 class="font-semibold text-green-800 mb-3">
                                            <i class="bi bi-box-arrow-in-right text-green-600 mr-2"></i>Iniciar Sesión
                                        </h3>
                                        <p class="text-green-700 text-sm mb-3">Accede a tu cuenta existente</p>
                                        <a href="<?= url('/login') ?>" class="text-green-600 hover:text-green-800 font-medium text-sm">Iniciar sesión →</a>
                                    </div>
                                </div>

                                <h3 class="text-xl font-semibold text-gray-900 mb-4">Guía de Inicio Rápido</h3>
                                <ol class="list-decimal list-inside space-y-3 text-gray-600">
                                    <li><strong>Registro:</strong> Crea tu cuenta con email y contraseña</li>
                                    <li><strong>Verificación:</strong> Confirma tu email (si es requerido)</li>
                                    <li><strong>Perfil:</strong> Completa tu información personal</li>
                                    <li><strong>Explorar:</strong> Navega por el dashboard y familiarízate</li>
                                    <li><strong>Configurar:</strong> Ajusta las preferencias según tus necesidades</li>
                                </ol>
                            </div>
                        </section>

                        <!-- FAQ Section -->
                        <section id="faq" class="mb-12">
                            <h2 class="text-3xl font-bold text-gray-900 mb-6">
                                <i class="bi bi-chat-quote text-blue-600 mr-3"></i>Preguntas Frecuentes
                            </h2>
                            <div class="space-y-6">
                                
                                <div class="bg-gray-50 rounded-lg p-6">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-3">¿Cómo puedo restablecer mi contraseña?</h3>
                                    <p class="text-gray-600 mb-3">
                                        Si olvidaste tu contraseña, puedes restablecerla fácilmente:
                                    </p>
                                    <ol class="list-decimal list-inside space-y-1 text-gray-600 ml-4">
                                        <li>Ve a la página de inicio de sesión</li>
                                        <li>Haz clic en "¿Olvidaste tu contraseña?"</li>
                                        <li>Ingresa tu email registrado</li>
                                        <li>Revisa tu bandeja de entrada y sigue las instrucciones</li>
                                    </ol>
                                </div>

                                <div class="bg-gray-50 rounded-lg p-6">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-3">¿Cómo contacto al soporte técnico?</h3>
                                    <p class="text-gray-600 mb-3">
                                        Tenemos múltiples canales de soporte disponibles:
                                    </p>
                                    <ul class="list-disc list-inside space-y-1 text-gray-600 ml-4">
                                        <li><strong>Email:</strong> soporte@novasolutions.com</li>
                                        <li><strong>Formulario:</strong> <a href="<?= url('/contact') ?>" class="text-blue-600 hover:text-blue-800">Página de contacto</a></li>
                                        <li><strong>Chat:</strong> Disponible en el dashboard (usuarios registrados)</li>
                                        <li><strong>Teléfono:</strong> +1 (555) 123-4567 (horario comercial)</li>
                                    </ul>
                                </div>

                                <div class="bg-gray-50 rounded-lg p-6">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-3">¿Hay límites en el número de usuarios?</h3>
                                    <p class="text-gray-600">
                                        No, puedes crear tantos usuarios como necesites según tu plan de suscripción. 
                                        Los usuarios gratuitos tienen acceso limitado, mientras que los planes pagos 
                                        ofrecen mayor capacidad y funcionalidades avanzadas.
                                    </p>
                                </div>

                                <div class="bg-gray-50 rounded-lg p-6">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-3">¿Cómo funciona el sistema de roles y permisos?</h3>
                                    <p class="text-gray-600 mb-3">
                                        NovaSolutions utiliza un sistema de roles jerárquico:
                                    </p>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 ml-4">
                                        <div>
                                            <h4 class="font-medium text-gray-700">Administrador</h4>
                                            <p class="text-sm text-gray-600">Acceso completo al sistema</p>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-700">Editor</h4>
                                            <p class="text-sm text-gray-600">Gestión de contenido</p>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-700">Usuario</h4>
                                            <p class="text-sm text-gray-600">Acceso básico</p>
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-gray-700">Invitado</h4>
                                            <p class="text-sm text-gray-600">Solo lectura</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 rounded-lg p-6">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-3">¿Qué navegadores son compatibles?</h3>
                                    <p class="text-gray-600">
                                        NovaSolutions es compatible con todos los navegadores modernos:
                                    </p>
                                    <div class="flex flex-wrap gap-2 mt-3">
                                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">Chrome 90+</span>
                                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">Firefox 88+</span>
                                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">Safari 14+</span>
                                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">Edge 90+</span>
                                    </div>
                                </div>

                            </div>
                        </section>

                        <!-- Contact Support -->
                        <section id="contact-support" class="mb-12">
                            <h2 class="text-3xl font-bold text-gray-900 mb-6">
                                <i class="bi bi-envelope text-purple-600 mr-3"></i>Contactar Soporte
                            </h2>
                            <div class="prose max-w-none">
                                <p class="text-gray-600 mb-6">
                                    ¿No encontraste la respuesta que buscabas? Nuestro equipo de soporte está aquí para ayudarte.
                                </p>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="bg-white border border-gray-200 rounded-lg p-6">
                                        <h3 class="font-semibold text-gray-900 mb-3">
                                            <i class="bi bi-envelope text-blue-600 mr-2"></i>Soporte por Email
                                        </h3>
                                        <p class="text-gray-600 text-sm mb-3">
                                            Para consultas técnicas o problemas complejos
                                        </p>
                                        <p class="text-blue-600 font-medium">soporte@novasolutions.com</p>
                                        <p class="text-gray-500 text-xs mt-1">Respuesta en 24 horas</p>
                                    </div>
                                    
                                    <div class="bg-white border border-gray-200 rounded-lg p-6">
                                        <h3 class="font-semibold text-gray-900 mb-3">
                                            <i class="bi bi-telephone text-green-600 mr-2"></i>Soporte Telefónico
                                        </h3>
                                        <p class="text-gray-600 text-sm mb-3">
                                            Para urgencias y consultas inmediatas
                                        </p>
                                        <p class="text-green-600 font-medium">+1 (555) 123-4567</p>
                                        <p class="text-gray-500 text-xs mt-1">Lun-Vie 9:00-18:00 EST</p>
                                    </div>
                                </div>
                                
                                <div class="mt-6">
                                    <a href="<?= url('/contact') ?>" class="inline-flex items-center bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                                        <i class="bi bi-send mr-2"></i>Enviar Mensaje
                                    </a>
                                </div>
                            </div>
                        </section>

                        <!-- Documentation -->
                        <section id="documentation" class="mb-8">
                            <h2 class="text-3xl font-bold text-gray-900 mb-6">
                                <i class="bi bi-book text-orange-600 mr-3"></i>Documentación
                            </h2>
                            <div class="prose max-w-none">
                                <p class="text-gray-600 mb-6">
                                    Para información más detallada, consulta nuestra documentación completa.
                                </p>
                                
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <a href="<?= url('/doc') ?>" class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-lg p-6 hover:from-blue-600 hover:to-blue-700 transition-all">
                                        <div class="text-center">
                                            <i class="bi bi-file-text text-3xl mb-3"></i>
                                            <h3 class="font-semibold mb-2">Documentación Completa</h3>
                                            <p class="text-blue-100 text-sm">Guías detalladas y tutoriales</p>
                                        </div>
                                    </a>
                                    
                                    <a href="<?= url('/faq') ?>" class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-lg p-6 hover:from-green-600 hover:to-green-700 transition-all">
                                        <div class="text-center">
                                            <i class="bi bi-question-diamond text-3xl mb-3"></i>
                                            <h3 class="font-semibold mb-2">FAQ Detallado</h3>
                                            <p class="text-green-100 text-sm">Preguntas y respuestas comunes</p>
                                        </div>
                                    </a>
                                    
                                    <a href="<?= url('/contact') ?>" class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-lg p-6 hover:from-purple-600 hover:to-purple-700 transition-all">
                                        <div class="text-center">
                                            <i class="bi bi-headset text-3xl mb-3"></i>
                                            <h3 class="font-semibold mb-2">Soporte Directo</h3>
                                            <p class="text-purple-100 text-sm">Contacto personalizado</p>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </section>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact CTA -->
<section class="py-16 bg-gradient-to-r from-green-600 to-blue-600 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-4">¿Necesitas Ayuda Inmediata?</h2>
        <p class="text-xl text-green-100 mb-8">Nuestro equipo está disponible 24/7 para asistirte</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="<?= url('/contact') ?>" class="inline-flex items-center bg-white text-green-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                <i class="bi bi-envelope mr-2"></i>Contactar Ahora
            </a>
            <a href="<?= url('/doc') ?>" class="inline-flex items-center bg-transparent border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-green-600 transition-colors">
                <i class="bi bi-book mr-2"></i>Ver Documentación
            </a>
        </div>
    </div>
</section>
