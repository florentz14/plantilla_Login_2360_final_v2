<?php $this->layout('layouts/guest', ['title' => 'Política de Privacidad - NovaSolutions']) ?>

<!-- Hero Section Optimizada -->
<section class="relative bg-gradient-to-br from-slate-900 via-blue-900 to-slate-900 text-white py-40 overflow-hidden min-h-[80vh]">
    <!-- Background Overlay -->
    <div class="absolute inset-0 bg-gradient-to-r from-blue-500/10 to-cyan-500/10"></div>
    
    <!-- SVG Background Pattern -->
    <div class="absolute inset-0 opacity-30">
        <svg class="w-full h-full" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg">
            <!-- Geometric shapes for privacy/security theme -->
            <defs>
                <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#3b82f6;stop-opacity:0.6" />
                    <stop offset="100%" style="stop-color:#06b6d4;stop-opacity:0.3" />
                </linearGradient>
                <linearGradient id="grad2" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#8b5cf6;stop-opacity:0.4" />
                    <stop offset="100%" style="stop-color:#3b82f6;stop-opacity:0.2" />
                </linearGradient>
            </defs>
            <!-- Security and privacy shapes -->
            <circle cx="80" cy="80" r="15" fill="url(#grad1)" />
            <circle cx="320" cy="120" r="20" fill="url(#grad2)" />
            <circle cx="150" cy="200" r="12" fill="url(#grad1)" />
            <circle cx="280" cy="280" r="18" fill="url(#grad2)" />
            <circle cx="60" cy="320" r="14" fill="url(#grad1)" />
            <circle cx="380" cy="60" r="16" fill="url(#grad2)" />
            
            <!-- Connection lines representing security -->
            <path d="M80,80 Q150,120 320,120" stroke="url(#grad1)" stroke-width="1" fill="none" opacity="0.5"/>
            <path d="M150,200 Q200,180 280,280" stroke="url(#grad2)" stroke-width="1" fill="none" opacity="0.4"/>
            <path d="M60,320 Q120,250 280,280" stroke="url(#grad1)" stroke-width="1" fill="none" opacity="0.3"/>
            
            <!-- Shield/security shapes -->
            <g transform="translate(350,300)" opacity="0.6">
                <path d="M15,5 L25,10 L25,20 L15,25 L5,20 L5,10 Z" fill="none" stroke="url(#grad1)" stroke-width="1.5"/>
                <circle cx="15" cy="15" r="3" fill="url(#grad1)"/>
            </g>
            
            <g transform="translate(20,180)" opacity="0.5">
                <path d="M12,4 L20,8 L20,16 L12,20 L4,16 L4,8 Z" fill="none" stroke="url(#grad2)" stroke-width="1.5"/>
                <circle cx="12" cy="12" r="2" fill="url(#grad2)"/>
            </g>
        </svg>
    </div>
    
    <!-- Content Container -->
    <div class="relative container mx-auto px-6 h-full flex items-center justify-center">
        <div class="max-w-4xl mx-auto text-center space-y-8 py-16">
            <!-- Título Principal -->
            <h1 class="text-5xl md:text-6xl font-bold" data-aos="fade-down">
                <i class="bi bi-shield-check mr-4"></i>Política de Privacidad
            </h1>
            
            <!-- Subtítulo -->
            <p class="text-xl md:text-2xl text-blue-100" data-aos="fade-up" data-aos-delay="200">
                Tu privacidad es nuestra prioridad
            </p>
            
            <!-- Fecha de actualización -->
            <p class="text-lg text-blue-200 max-w-2xl mx-auto leading-relaxed" data-aos="fade-up" data-aos-delay="400">
                Última actualización: <?= date('d/m/Y') ?> • Entra en vigor: <?= date('d/m/Y') ?>
            </p>
        </div>
    </div>
</section>

<!-- Privacy Content -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            
            <!-- Introduction -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8" data-aos="fade-up">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-info-circle text-blue-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">Introducción</h2>
                </div>
                <p class="text-gray-600 text-lg leading-relaxed">
                    En NovaSolutions, valoramos y respetamos tu privacidad. Esta Política de Privacidad describe cómo recopilamos, 
                    usamos, divulgamos y protegemos tu información personal cuando utilizas nuestros servicios, sitios web y aplicaciones.
                </p>
            </div>

            <!-- Quick Navigation -->
            <div class="bg-white rounded-2xl shadow-xl p-6 mb-8" data-aos="fade-up" data-aos-delay="100">
                <h3 class="text-xl font-bold text-gray-900 mb-4">
                    <i class="bi bi-list-ul text-indigo-600 mr-3"></i>Navegación Rápida
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="#information-we-collect" class="block p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                        <i class="bi bi-collection text-blue-600 mr-2"></i>Información que Recopilamos
                    </a>
                    <a href="#how-we-use" class="block p-3 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                        <i class="bi bi-gear text-green-600 mr-2"></i>Cómo la Usamos
                    </a>
                    <a href="#information-sharing" class="block p-3 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                        <i class="bi bi-share text-purple-600 mr-2"></i>Compartir Información
                    </a>
                    <a href="#your-rights" class="block p-3 bg-orange-50 rounded-lg hover:bg-orange-100 transition-colors">
                        <i class="bi bi-person-check text-orange-600 mr-2"></i>Tus Derechos
                    </a>
                </div>
            </div>

            <!-- Information We Collect -->
            <div id="information-we-collect" class="bg-white rounded-2xl shadow-xl p-8 mb-8" data-aos="fade-up" data-aos-delay="200">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-collection text-green-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">1. Información que Recopilamos</h2>
                </div>
                
                <div class="space-y-6">
                    <div class="border-l-4 border-blue-500 pl-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Información Personal</h3>
                        <p class="text-gray-600 mb-3">
                            Recopilamos información que nos proporcionas directamente, como:
                        </p>
                        <ul class="list-disc list-inside space-y-2 text-gray-600 ml-4">
                            <li>Nombre completo y datos de contacto (email, teléfono, dirección)</li>
                            <li>Información de la empresa (nombre, industria, tamaño)</li>
                            <li>Información de facturación y pago</li>
                            <li>Comunicaciones que tienes con nosotros</li>
                            <li>Contenido que compartes en nuestros servicios</li>
                        </ul>
                    </div>

                    <div class="border-l-4 border-green-500 pl-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Información de Uso</h3>
                        <p class="text-gray-600 mb-3">
                            Recopilamos automáticamente información sobre cómo usas nuestros servicios:
                        </p>
                        <ul class="list-disc list-inside space-y-2 text-gray-600 ml-4">
                            <li>Dirección IP y ubicación geográfica</li>
                            <li>Tipo de navegador y dispositivo</li>
                            <li>Páginas visitadas y tiempo de permanencia</li>
                            <li>Enlaces en los que haces clic</li>
                            <li>Fecha y hora de acceso</li>
                        </ul>
                    </div>

                    <div class="border-l-4 border-purple-500 pl-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Cookies y Tecnologías Similares</h3>
                        <p class="text-gray-600">
                            Utilizamos cookies, píxeles de seguimiento y tecnologías similares para mejorar tu experiencia, 
                            analizar el uso de nuestros servicios y personalizar el contenido.
                        </p>
                    </div>
                </div>
            </div>

            <!-- How We Use Information -->
            <div id="how-we-use" class="bg-white rounded-2xl shadow-xl p-8 mb-8" data-aos="fade-up" data-aos-delay="300">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-gear text-purple-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">2. Cómo Utilizamos tu Información</h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-xl">
                        <h3 class="text-lg font-semibold text-blue-900 mb-3">
                            <i class="bi bi-tools text-blue-600 mr-2"></i>Proporcionar Servicios
                        </h3>
                        <ul class="text-blue-700 space-y-2 text-sm">
                            <li>• Desarrollar y mantener nuestros servicios</li>
                            <li>• Procesar transacciones y pagos</li>
                            <li>• Proporcionar soporte al cliente</li>
                            <li>• Personalizar tu experiencia</li>
                        </ul>
                    </div>

                    <div class="bg-green-50 p-6 rounded-xl">
                        <h3 class="text-lg font-semibold text-green-900 mb-3">
                            <i class="bi bi-graph-up text-green-600 mr-2"></i>Mejorar Servicios
                        </h3>
                        <ul class="text-green-700 space-y-2 text-sm">
                            <li>• Analizar el uso y rendimiento</li>
                            <li>• Desarrollar nuevas funcionalidades</li>
                            <li>• Realizar investigación y análisis</li>
                            <li>• Optimizar la experiencia del usuario</li>
                        </ul>
                    </div>

                    <div class="bg-purple-50 p-6 rounded-xl">
                        <h3 class="text-lg font-semibold text-purple-900 mb-3">
                            <i class="bi bi-envelope text-purple-600 mr-2"></i>Comunicación
                        </h3>
                        <ul class="text-purple-700 space-y-2 text-sm">
                            <li>• Enviar actualizaciones importantes</li>
                            <li>• Responder a tus consultas</li>
                            <li>• Enviar contenido promocional</li>
                            <li>• Notificaciones de seguridad</li>
                        </ul>
                    </div>

                    <div class="bg-orange-50 p-6 rounded-xl">
                        <h3 class="text-lg font-semibold text-orange-900 mb-3">
                            <i class="bi bi-shield-check text-orange-600 mr-2"></i>Seguridad
                        </h3>
                        <ul class="text-orange-700 space-y-2 text-sm">
                            <li>• Detectar y prevenir fraudes</li>
                            <li>• Proteger contra amenazas</li>
                            <li>• Cumplir con obligaciones legales</li>
                            <li>• Enforcing nuestros términos</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Information Sharing -->
            <div id="information-sharing" class="bg-white rounded-2xl shadow-xl p-8 mb-8" data-aos="fade-up" data-aos-delay="400">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-share text-red-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">3. Compartir tu Información</h2>
                </div>
                
                <div class="bg-red-50 border border-red-200 rounded-xl p-6 mb-6">
                    <div class="flex items-start">
                        <i class="bi bi-exclamation-triangle text-red-600 text-xl mr-3 mt-1"></i>
                        <div>
                            <h3 class="text-lg font-semibold text-red-900 mb-2">Nuestro Compromiso</h3>
                            <p class="text-red-700">
                                <strong>NO vendemos, alquilamos ni compartimos tu información personal con terceros</strong> 
                                para fines comerciales sin tu consentimiento explícito.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="border-l-4 border-blue-500 pl-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Cuándo Podemos Compartir Información</h3>
                        <ul class="list-disc list-inside space-y-2 text-gray-600">
                            <li><strong>Proveedores de servicios:</strong> Con terceros que nos ayudan a operar nuestros servicios</li>
                            <li><strong>Requisitos legales:</strong> Cuando sea requerido por ley o proceso legal</li>
                            <li><strong>Protección de derechos:</strong> Para proteger nuestros derechos, propiedad o seguridad</li>
                            <li><strong>Consentimiento:</strong> Cuando hayas dado tu consentimiento explícito</li>
                            <li><strong>Transferencias comerciales:</strong> En caso de fusión, adquisición o venta de activos</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Data Security -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8" data-aos="fade-up" data-aos-delay="500">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-lock text-indigo-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">4. Seguridad de los Datos</h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900">Medidas de Seguridad</h3>
                        <ul class="space-y-3 text-gray-600">
                            <li class="flex items-start">
                                <i class="bi bi-check-circle text-green-500 mr-3 mt-1"></i>
                                <span>Encriptación SSL/TLS para todas las comunicaciones</span>
                            </li>
                            <li class="flex items-start">
                                <i class="bi bi-check-circle text-green-500 mr-3 mt-1"></i>
                                <span>Almacenamiento seguro con encriptación de extremo a extremo</span>
                            </li>
                            <li class="flex items-start">
                                <i class="bi bi-check-circle text-green-500 mr-3 mt-1"></i>
                                <span>Autenticación de dos factores</span>
                            </li>
                            <li class="flex items-start">
                                <i class="bi bi-check-circle text-green-500 mr-3 mt-1"></i>
                                <span>Monitoreo continuo de seguridad</span>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900">Protección de Datos</h3>
                        <ul class="space-y-3 text-gray-600">
                            <li class="flex items-start">
                                <i class="bi bi-check-circle text-green-500 mr-3 mt-1"></i>
                                <span>Backups automáticos y encriptados</span>
                            </li>
                            <li class="flex items-start">
                                <i class="bi bi-check-circle text-green-500 mr-3 mt-1"></i>
                                <span>Auditorías de seguridad regulares</span>
                            </li>
                            <li class="flex items-start">
                                <i class="bi bi-check-circle text-green-500 mr-3 mt-1"></i>
                                <span>Control de acceso basado en roles</span>
                            </li>
                            <li class="flex items-start">
                                <i class="bi bi-check-circle text-green-500 mr-3 mt-1"></i>
                                <span>Capacitación en seguridad para el equipo</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Your Rights -->
            <div id="your-rights" class="bg-white rounded-2xl shadow-xl p-8 mb-8" data-aos="fade-up" data-aos-delay="600">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-person-check text-green-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">5. Tus Derechos</h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900">Derechos de Acceso y Control</h3>
                        <ul class="space-y-3 text-gray-600">
                            <li class="flex items-start">
                                <i class="bi bi-eye text-blue-500 mr-3 mt-1"></i>
                                <span><strong>Acceso:</strong> Solicitar una copia de tus datos personales</span>
                            </li>
                            <li class="flex items-start">
                                <i class="bi bi-pencil text-green-500 mr-3 mt-1"></i>
                                <span><strong>Rectificación:</strong> Corregir datos inexactos o incompletos</span>
                            </li>
                            <li class="flex items-start">
                                <i class="bi bi-trash text-red-500 mr-3 mt-1"></i>
                                <span><strong>Eliminación:</strong> Solicitar la eliminación de tus datos</span>
                            </li>
                            <li class="flex items-start">
                                <i class="bi bi-pause-circle text-orange-500 mr-3 mt-1"></i>
                                <span><strong>Limitación:</strong> Restringir el procesamiento de tus datos</span>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900">Derechos Adicionales</h3>
                        <ul class="space-y-3 text-gray-600">
                            <li class="flex items-start">
                                <i class="bi bi-arrow-right text-purple-500 mr-3 mt-1"></i>
                                <span><strong>Portabilidad:</strong> Transferir tus datos a otro proveedor</span>
                            </li>
                            <li class="flex items-start">
                                <i class="bi bi-x-circle text-red-500 mr-3 mt-1"></i>
                                <span><strong>Oposición:</strong> Oponerte al procesamiento de tus datos</span>
                            </li>
                            <li class="flex items-start">
                                <i class="bi bi-shield-check text-blue-500 mr-3 mt-1"></i>
                                <span><strong>Protección:</strong> Presentar quejas ante autoridades</span>
                            </li>
                            <li class="flex items-start">
                                <i class="bi bi-envelope text-green-500 mr-3 mt-1"></i>
                                <span><strong>Marketing:</strong> Optar por no recibir comunicaciones</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="mt-8 bg-blue-50 border border-blue-200 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-blue-900 mb-3">
                        <i class="bi bi-info-circle mr-2"></i>Ejercer tus Derechos
                    </h3>
                    <p class="text-blue-700 mb-4">
                        Para ejercer cualquiera de estos derechos, contáctanos en 
                        <a href="mailto:privacy@novasolutions.com" class="text-blue-600 hover:text-blue-800 underline">privacy@novasolutions.com</a>
                    </p>
                    <p class="text-blue-600 text-sm">
                        Responderemos a tu solicitud dentro de 30 días hábiles.
                    </p>
                </div>
            </div>

            <!-- Cookies Policy -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8" data-aos="fade-up" data-aos-delay="700">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-cookie text-yellow-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">6. Cookies y Tecnologías de Seguimiento</h2>
                </div>
                
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h3 class="font-semibold text-blue-900 mb-2">Cookies Esenciales</h3>
                            <p class="text-blue-700 text-sm">Necesarias para el funcionamiento básico del sitio web.</p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <h3 class="font-semibold text-green-900 mb-2">Cookies de Rendimiento</h3>
                            <p class="text-green-700 text-sm">Nos ayudan a entender cómo los usuarios interactúan con nuestro sitio.</p>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <h3 class="font-semibold text-purple-900 mb-2">Cookies de Funcionalidad</h3>
                            <p class="text-purple-700 text-sm">Permiten funcionalidades mejoradas y personalización.</p>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 p-6 rounded-xl">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Gestionar Cookies</h3>
                        <p class="text-gray-600 mb-4">
                            Puedes controlar y gestionar las cookies a través de la configuración de tu navegador. 
                            Sin embargo, ten en cuenta que deshabilitar ciertas cookies puede afectar la funcionalidad del sitio.
                        </p>
                        <div class="flex flex-wrap gap-2">
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">Chrome</span>
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">Firefox</span>
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">Safari</span>
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">Edge</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8" data-aos="fade-up" data-aos-delay="800">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-envelope text-indigo-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">7. Contacto</h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Información de Contacto</h3>
                        <div class="space-y-3 text-gray-600">
                            <div class="flex items-center">
                                <i class="bi bi-envelope text-blue-500 mr-3"></i>
                                <a href="mailto:privacy@novasolutions.com" class="hover:text-blue-600">privacy@novasolutions.com</a>
                            </div>
                            <div class="flex items-center">
                                <i class="bi bi-telephone text-green-500 mr-3"></i>
                                <span>+1 (555) 123-4567</span>
                            </div>
                            <div class="flex items-start">
                                <i class="bi bi-geo-alt text-purple-500 mr-3 mt-1"></i>
                                <div>
                                    <p>123 Business Street</p>
                                    <p>Suite 100</p>
                                    <p>Ciudad, Estado 12345</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Oficial de Protección de Datos</h3>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-gray-600 mb-2">
                                <strong>Nombre:</strong> María González
                            </p>
                            <p class="text-gray-600 mb-2">
                                <strong>Email:</strong> <a href="mailto:dpo@novasolutions.com" class="text-blue-600 hover:text-blue-800">dpo@novasolutions.com</a>
                            </p>
                            <p class="text-gray-600">
                                <strong>Teléfono:</strong> +1 (555) 123-4567 ext. 101
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Updates -->
            <div class="bg-white rounded-2xl shadow-xl p-8" data-aos="fade-up" data-aos-delay="900">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-arrow-clockwise text-orange-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">8. Actualizaciones de esta Política</h2>
                </div>
                
                <div class="bg-orange-50 border border-orange-200 rounded-xl p-6">
                    <p class="text-orange-800 mb-4">
                        Podemos actualizar esta Política de Privacidad ocasionalmente para reflejar cambios en nuestras 
                        prácticas o por razones legales, operativas o regulatorias.
                    </p>
                    <p class="text-orange-700 text-sm">
                        Te notificaremos sobre cambios significativos por email o a través de un aviso prominente en nuestro sitio web. 
                        Te recomendamos revisar esta política periódicamente.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-blue-600 to-purple-600 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-6" data-aos="fade-down">
            ¿Tienes Preguntas sobre Privacidad?
        </h2>
        <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="200">
            Nuestro equipo de privacidad está aquí para ayudarte con cualquier pregunta o preocupación.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center" data-aos="fade-up" data-aos-delay="400">
            <a href="mailto:privacy@novasolutions.com" class="inline-flex items-center bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                <i class="bi bi-envelope mr-2"></i>Contactar Privacidad
            </a>
            <a href="<?= url('/contact') ?>" class="inline-flex items-center bg-transparent border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition-all duration-300 hover:-translate-y-1">
                <i class="bi bi-chat-dots mr-2"></i>Formulario de Contacto
            </a>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scrolling for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});
</script>