<?php $this->layout('layouts/guest', ['title' => 'Preguntas Frecuentes - NovaSolutions']) ?>

<!-- Hero Section Optimizada -->
<section class="relative bg-gradient-to-br from-slate-900 via-emerald-900 to-slate-900 text-white py-40 overflow-hidden min-h-[80vh]">
    <!-- Background Overlay -->
    <div class="absolute inset-0 bg-gradient-to-r from-emerald-500/10 to-teal-500/10"></div>
    
    <!-- SVG Background Pattern -->
    <div class="absolute inset-0 opacity-30">
        <svg class="w-full h-full" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg">
            <!-- Geometric shapes for FAQ theme -->
            <defs>
                <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#10b981;stop-opacity:0.6" />
                    <stop offset="100%" style="stop-color:#14b8a6;stop-opacity:0.3" />
                </linearGradient>
                <linearGradient id="grad2" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#06b6d4;stop-opacity:0.4" />
                    <stop offset="100%" style="stop-color:#10b981;stop-opacity:0.2" />
                </linearGradient>
            </defs>
            <!-- FAQ and question shapes -->
            <circle cx="80" cy="80" r="15" fill="url(#grad1)" />
            <circle cx="320" cy="120" r="20" fill="url(#grad2)" />
            <circle cx="150" cy="200" r="12" fill="url(#grad1)" />
            <circle cx="280" cy="280" r="18" fill="url(#grad2)" />
            <circle cx="60" cy="320" r="14" fill="url(#grad1)" />
            <circle cx="380" cy="60" r="16" fill="url(#grad2)" />
            
            <!-- Connection lines representing knowledge -->
            <path d="M80,80 Q150,120 320,120" stroke="url(#grad1)" stroke-width="1" fill="none" opacity="0.5"/>
            <path d="M150,200 Q200,180 280,280" stroke="url(#grad2)" stroke-width="1" fill="none" opacity="0.4"/>
            <path d="M60,320 Q120,250 280,280" stroke="url(#grad1)" stroke-width="1" fill="none" opacity="0.3"/>
            
            <!-- Question mark/FAQ shapes -->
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
                <i class="bi bi-question-circle mr-4"></i>Preguntas Frecuentes
            </h1>
            
            <!-- Subtítulo -->
            <p class="text-xl md:text-2xl text-green-100" data-aos="fade-up" data-aos-delay="200">
                Encuentra respuestas a las preguntas más comunes sobre nuestros servicios
            </p>
            
            <!-- Enlace de contacto -->
            <p class="text-lg text-green-200 max-w-2xl mx-auto leading-relaxed" data-aos="fade-up" data-aos-delay="400">
                ¿No encuentras lo que buscas? <a href="<?= url('/contact') ?>" class="text-yellow-300 hover:text-yellow-200 underline">Contáctanos directamente</a>
            </p>
        </div>
    </div>
</section>

<!-- Search Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-2xl shadow-xl p-8" data-aos="fade-up">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">
                    <i class="bi bi-search text-blue-600 mr-3"></i>Buscar en las Preguntas Frecuentes
                </h2>
                <div class="relative">
                    <input type="text" 
                           id="faq-search"
                           placeholder="Escribe tu pregunta o palabra clave..."
                           class="w-full px-6 py-4 pl-12 text-lg border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                    <i class="bi bi-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 text-xl"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Categories -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-16" data-aos="fade-down">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">
                    <i class="bi bi-list-ul text-green-600 mr-3"></i>Categorías
                </h2>
                <p class="text-xl text-gray-600">
                    Navega por las diferentes categorías de preguntas
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
                <button class="faq-category-btn bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-2xl p-6 text-left hover:from-blue-600 hover:to-blue-700 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg" data-category="general">
                    <div class="flex items-center mb-4">
                        <i class="bi bi-info-circle text-3xl mr-4"></i>
                        <h3 class="text-xl font-bold">General</h3>
                    </div>
                    <p class="text-blue-100">Preguntas generales sobre nuestros servicios</p>
                </button>
                
                <button class="faq-category-btn bg-gradient-to-br from-green-500 to-green-600 text-white rounded-2xl p-6 text-left hover:from-green-600 hover:to-green-700 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg" data-category="development">
                    <div class="flex items-center mb-4">
                        <i class="bi bi-code-slash text-3xl mr-4"></i>
                        <h3 class="text-xl font-bold">Desarrollo</h3>
                    </div>
                    <p class="text-green-100">Web, móvil y desarrollo de software</p>
                </button>
                
                <button class="faq-category-btn bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-2xl p-6 text-left hover:from-purple-600 hover:to-purple-700 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg" data-category="pricing">
                    <div class="flex items-center mb-4">
                        <i class="bi bi-currency-dollar text-3xl mr-4"></i>
                        <h3 class="text-xl font-bold">Precios</h3>
                    </div>
                    <p class="text-purple-100">Información sobre costos y planes</p>
                </button>
                
                <button class="faq-category-btn bg-gradient-to-br from-red-500 to-red-600 text-white rounded-2xl p-6 text-left hover:from-red-600 hover:to-red-700 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg" data-category="support">
                    <div class="flex items-center mb-4">
                        <i class="bi bi-headset text-3xl mr-4"></i>
                        <h3 class="text-xl font-bold">Soporte</h3>
                    </div>
                    <p class="text-red-100">Ayuda técnica y soporte al cliente</p>
                </button>
                
                <button class="faq-category-btn bg-gradient-to-br from-yellow-500 to-orange-600 text-white rounded-2xl p-6 text-left hover:from-yellow-600 hover:to-orange-700 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg" data-category="security">
                    <div class="flex items-center mb-4">
                        <i class="bi bi-shield-check text-3xl mr-4"></i>
                        <h3 class="text-xl font-bold">Seguridad</h3>
                    </div>
                    <p class="text-yellow-100">Ciberseguridad y protección de datos</p>
                </button>
                
                <button class="faq-category-btn bg-gradient-to-br from-teal-500 to-cyan-600 text-white rounded-2xl p-6 text-left hover:from-teal-600 hover:to-cyan-700 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg" data-category="cloud">
                    <div class="flex items-center mb-4">
                        <i class="bi bi-cloud text-3xl mr-4"></i>
                        <h3 class="text-xl font-bold">Nube</h3>
                    </div>
                    <p class="text-teal-100">Soluciones en la nube y hosting</p>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Content -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            
            <!-- General Questions -->
            <div class="faq-category" data-category="general">
                <h2 class="text-3xl font-bold text-gray-900 mb-8" data-aos="fade-down">
                    <i class="bi bi-info-circle text-blue-600 mr-3"></i>Preguntas Generales
                </h2>
                
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                        <button class="faq-toggle w-full px-8 py-6 text-left hover:bg-gray-50 transition-colors">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-gray-900">¿Qué servicios ofrece NovaSolutions?</h3>
                                <i class="bi bi-chevron-down text-gray-500 text-xl transform transition-transform duration-200"></i>
                            </div>
                        </button>
                        <div class="faq-content px-8 pb-6 hidden">
                            <p class="text-gray-600">
                                Ofrecemos un amplio rango de servicios tecnológicos incluyendo desarrollo web, aplicaciones móviles, 
                                soluciones en la nube, ciberseguridad, marketing digital y soporte técnico. Cada servicio está 
                                diseñado para impulsar el crecimiento de tu negocio.
                            </p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                        <button class="faq-toggle w-full px-8 py-6 text-left hover:bg-gray-50 transition-colors">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-gray-900">¿Cuánto tiempo lleva completar un proyecto?</h3>
                                <i class="bi bi-chevron-down text-gray-500 text-xl transform transition-transform duration-200"></i>
                            </div>
                        </button>
                        <div class="faq-content px-8 pb-6 hidden">
                            <p class="text-gray-600">
                                El tiempo de desarrollo varía según la complejidad del proyecto:
                            </p>
                            <ul class="mt-4 space-y-2 text-gray-600">
                                <li><i class="bi bi-check text-green-500 mr-2"></i>Sitio web básico: 2-4 semanas</li>
                                <li><i class="bi bi-check text-green-500 mr-2"></i>Aplicación web compleja: 2-4 meses</li>
                                <li><i class="bi bi-check text-green-500 mr-2"></i>Aplicación móvil: 3-6 meses</li>
                                <li><i class="bi bi-check text-green-500 mr-2"></i>Sistema empresarial: 6-12 meses</li>
                            </ul>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden" data-aos="fade-up" data-aos-delay="300">
                        <button class="faq-toggle w-full px-8 py-6 text-left hover:bg-gray-50 transition-colors">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-gray-900">¿Trabajan con empresas de todos los tamaños?</h3>
                                <i class="bi bi-chevron-down text-gray-500 text-xl transform transition-transform duration-200"></i>
                            </div>
                        </button>
                        <div class="faq-content px-8 pb-6 hidden">
                            <p class="text-gray-600">
                                Sí, trabajamos con startups, pequeñas empresas, medianas empresas y corporaciones. 
                                Adaptamos nuestras soluciones y metodologías según el tamaño y necesidades específicas de cada cliente.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Development Questions -->
            <div class="faq-category hidden" data-category="development">
                <h2 class="text-3xl font-bold text-gray-900 mb-8">
                    <i class="bi bi-code-slash text-green-600 mr-3"></i>Desarrollo
                </h2>
                
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left hover:bg-gray-50 transition-colors">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-gray-900">¿Qué tecnologías utilizan para el desarrollo web?</h3>
                                <i class="bi bi-chevron-down text-gray-500 text-xl transform transition-transform duration-200"></i>
                            </div>
                        </button>
                        <div class="faq-content px-8 pb-6 hidden">
                            <p class="text-gray-600 mb-4">Utilizamos las tecnologías más modernas y confiables:</p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-2">Frontend:</h4>
                                    <ul class="text-gray-600 space-y-1">
                                        <li>• React.js & Vue.js</li>
                                        <li>• TypeScript</li>
                                        <li>• TailwindCSS</li>
                                        <li>• Next.js & Nuxt.js</li>
                                    </ul>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-2">Backend:</h4>
                                    <ul class="text-gray-600 space-y-1">
                                        <li>• Laravel & PHP</li>
                                        <li>• Node.js & Express</li>
                                        <li>• Python & Django</li>
                                        <li>• MySQL & PostgreSQL</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left hover:bg-gray-50 transition-colors">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-gray-900">¿Desarrollan aplicaciones móviles nativas o híbridas?</h3>
                                <i class="bi bi-chevron-down text-gray-500 text-xl transform transition-transform duration-200"></i>
                            </div>
                        </button>
                        <div class="faq-content px-8 pb-6 hidden">
                            <p class="text-gray-600">
                                Ofrecemos ambas opciones según las necesidades del proyecto:
                            </p>
                            <ul class="mt-4 space-y-2 text-gray-600">
                                <li><i class="bi bi-phone text-blue-500 mr-2"></i><strong>Híbridas:</strong> React Native, Flutter - Más rápidas de desarrollar, costo menor</li>
                                <li><i class="bi bi-phone text-green-500 mr-2"></i><strong>Nativas:</strong> Swift (iOS), Kotlin (Android) - Máximo rendimiento y funcionalidades nativas</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pricing Questions -->
            <div class="faq-category hidden" data-category="pricing">
                <h2 class="text-3xl font-bold text-gray-900 mb-8">
                    <i class="bi bi-currency-dollar text-purple-600 mr-3"></i>Precios
                </h2>
                
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left hover:bg-gray-50 transition-colors">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-gray-900">¿Cuáles son los precios de sus servicios?</h3>
                                <i class="bi bi-chevron-down text-gray-500 text-xl transform transition-transform duration-200"></i>
                            </div>
                        </button>
                        <div class="faq-content px-8 pb-6 hidden">
                            <p class="text-gray-600 mb-4">Nuestros precios varían según la complejidad del proyecto:</p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <h4 class="font-semibold text-blue-900">Desarrollo Web</h4>
                                    <p class="text-blue-700">Desde $2,500</p>
                                </div>
                                <div class="bg-green-50 p-4 rounded-lg">
                                    <h4 class="font-semibold text-green-900">Aplicaciones Móviles</h4>
                                    <p class="text-green-700">Desde $3,500</p>
                                </div>
                                <div class="bg-purple-50 p-4 rounded-lg">
                                    <h4 class="font-semibold text-purple-900">Soluciones en la Nube</h4>
                                    <p class="text-purple-700">Desde $1,800</p>
                                </div>
                                <div class="bg-red-50 p-4 rounded-lg">
                                    <h4 class="font-semibold text-red-900">Ciberseguridad</h4>
                                    <p class="text-red-700">Desde $1,200</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left hover:bg-gray-50 transition-colors">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-gray-900">¿Ofrecen planes de pago flexibles?</h3>
                                <i class="bi bi-chevron-down text-gray-500 text-xl transform transition-transform duration-200"></i>
                            </div>
                        </button>
                        <div class="faq-content px-8 pb-6 hidden">
                            <p class="text-gray-600">
                                Sí, ofrecemos varias opciones de pago para adaptarnos a tu presupuesto:
                            </p>
                            <ul class="mt-4 space-y-2 text-gray-600">
                                <li><i class="bi bi-check text-green-500 mr-2"></i>Pago único al finalizar el proyecto</li>
                                <li><i class="bi bi-check text-green-500 mr-2"></i>Pagos por etapas (50% inicio, 50% final)</li>
                                <li><i class="bi bi-check text-green-500 mr-2"></i>Pagos mensuales para proyectos largos</li>
                                <li><i class="bi bi-check text-green-500 mr-2"></i>Planes de suscripción para mantenimiento</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Support Questions -->
            <div class="faq-category hidden" data-category="support">
                <h2 class="text-3xl font-bold text-gray-900 mb-8">
                    <i class="bi bi-headset text-red-600 mr-3"></i>Soporte
                </h2>
                
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left hover:bg-gray-50 transition-colors">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-gray-900">¿Qué tipo de soporte ofrecen después de la entrega?</h3>
                                <i class="bi bi-chevron-down text-gray-500 text-xl transform transition-transform duration-200"></i>
                            </div>
                        </button>
                        <div class="faq-content px-8 pb-6 hidden">
                            <p class="text-gray-600">
                                Ofrecemos diferentes niveles de soporte según tus necesidades:
                            </p>
                            <div class="mt-4 space-y-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <h4 class="font-semibold text-blue-900">Soporte Básico</h4>
                                    <p class="text-blue-700 text-sm">Correcciones de bugs y actualizaciones menores</p>
                                </div>
                                <div class="bg-green-50 p-4 rounded-lg">
                                    <h4 class="font-semibold text-green-900">Soporte Premium</h4>
                                    <p class="text-green-700 text-sm">Soporte 24/7, mantenimiento preventivo y nuevas funcionalidades</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left hover:bg-gray-50 transition-colors">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-gray-900">¿Cuál es el tiempo de respuesta del soporte?</h3>
                                <i class="bi bi-chevron-down text-gray-500 text-xl transform transition-transform duration-200"></i>
                            </div>
                        </button>
                        <div class="faq-content px-8 pb-6 hidden">
                            <p class="text-gray-600">
                                Nuestros tiempos de respuesta están garantizados:
                            </p>
                            <ul class="mt-4 space-y-2 text-gray-600">
                                <li><i class="bi bi-clock text-blue-500 mr-2"></i>Soporte por email: 24 horas</li>
                                <li><i class="bi bi-telephone text-green-500 mr-2"></i>Soporte telefónico: 4 horas</li>
                                <li><i class="bi bi-chat text-purple-500 mr-2"></i>Chat en vivo: Inmediato</li>
                                <li><i class="bi bi-exclamation-triangle text-red-500 mr-2"></i>Emergencias: 1 hora</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Security Questions -->
            <div class="faq-category hidden" data-category="security">
                <h2 class="text-3xl font-bold text-gray-900 mb-8">
                    <i class="bi bi-shield-check text-yellow-600 mr-3"></i>Seguridad
                </h2>
                
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left hover:bg-gray-50 transition-colors">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-gray-900">¿Cómo protegen los datos de nuestros clientes?</h3>
                                <i class="bi bi-chevron-down text-gray-500 text-xl transform transition-transform duration-200"></i>
                            </div>
                        </button>
                        <div class="faq-content px-8 pb-6 hidden">
                            <p class="text-gray-600 mb-4">Implementamos múltiples capas de seguridad:</p>
                            <ul class="space-y-2 text-gray-600">
                                <li><i class="bi bi-shield text-green-500 mr-2"></i>Encriptación SSL/TLS en todas las comunicaciones</li>
                                <li><i class="bi bi-shield text-green-500 mr-2"></i>Backups automáticos y encriptados</li>
                                <li><i class="bi bi-shield text-green-500 mr-2"></i>Autenticación de dos factores</li>
                                <li><i class="bi bi-shield text-green-500 mr-2"></i>Auditorías de seguridad regulares</li>
                                <li><i class="bi bi-shield text-green-500 mr-2"></i>Cumplimiento con GDPR y normativas de privacidad</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cloud Questions -->
            <div class="faq-category hidden" data-category="cloud">
                <h2 class="text-3xl font-bold text-gray-900 mb-8">
                    <i class="bi bi-cloud text-teal-600 mr-3"></i>Nube
                </h2>
                
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left hover:bg-gray-50 transition-colors">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-gray-900">¿Qué proveedores de nube utilizan?</h3>
                                <i class="bi bi-chevron-down text-gray-500 text-xl transform transition-transform duration-200"></i>
                            </div>
                        </button>
                        <div class="faq-content px-8 pb-6 hidden">
                            <p class="text-gray-600">
                                Trabajamos con los principales proveedores de nube:
                            </p>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                                <div class="bg-orange-50 p-4 rounded-lg text-center">
                                    <i class="bi bi-cloud text-orange-600 text-2xl mb-2"></i>
                                    <h4 class="font-semibold text-orange-900">AWS</h4>
                                    <p class="text-orange-700 text-sm">Amazon Web Services</p>
                                </div>
                                <div class="bg-blue-50 p-4 rounded-lg text-center">
                                    <i class="bi bi-microsoft text-blue-600 text-2xl mb-2"></i>
                                    <h4 class="font-semibold text-blue-900">Azure</h4>
                                    <p class="text-blue-700 text-sm">Microsoft Azure</p>
                                </div>
                                <div class="bg-green-50 p-4 rounded-lg text-center">
                                    <i class="bi bi-google text-green-600 text-2xl mb-2"></i>
                                    <h4 class="font-semibold text-green-900">Google Cloud</h4>
                                    <p class="text-green-700 text-sm">Google Cloud Platform</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact CTA -->
<section class="py-20 bg-gradient-to-r from-green-600 to-blue-600 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-6" data-aos="fade-down">
            ¿No Encontraste tu Respuesta?
        </h2>
        <p class="text-xl text-green-100 mb-8 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="200">
            Nuestro equipo de expertos está listo para ayudarte con cualquier pregunta específica.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center" data-aos="fade-up" data-aos-delay="400">
            <a href="<?= url('/contact') ?>" class="inline-flex items-center bg-white text-green-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                <i class="bi bi-envelope mr-2"></i>Contactar Soporte
            </a>
            <a href="<?= url('/help') ?>" class="inline-flex items-center bg-transparent border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-green-600 transition-all duration-300 hover:-translate-y-1">
                <i class="bi bi-question-circle mr-2"></i>Centro de Ayuda
            </a>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // FAQ Toggle functionality
    const faqToggles = document.querySelectorAll('.faq-toggle');
    faqToggles.forEach(toggle => {
        toggle.addEventListener('click', function() {
            const content = this.nextElementSibling;
            const icon = this.querySelector('i');
            
            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                icon.style.transform = 'rotate(180deg)';
            } else {
                content.classList.add('hidden');
                icon.style.transform = 'rotate(0deg)';
            }
        });
    });

    // Category filtering
    const categoryBtns = document.querySelectorAll('.faq-category-btn');
    const categories = document.querySelectorAll('.faq-category');
    
    categoryBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const targetCategory = this.dataset.category;
            
            // Remove active class from all buttons
            categoryBtns.forEach(b => b.classList.remove('ring-4', 'ring-white', 'ring-opacity-50'));
            
            // Add active class to clicked button
            this.classList.add('ring-4', 'ring-white', 'ring-opacity-50');
            
            // Hide all categories
            categories.forEach(cat => cat.classList.add('hidden'));
            
            // Show target category
            const targetCat = document.querySelector(`[data-category="${targetCategory}"]`);
            if (targetCat) {
                targetCat.classList.remove('hidden');
            }
        });
    });

    // Search functionality
    const searchInput = document.getElementById('faq-search');
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const questions = document.querySelectorAll('.faq-toggle');
        
        questions.forEach(question => {
            const questionText = question.querySelector('h3').textContent.toLowerCase();
            const category = question.closest('.faq-category');
            
            if (questionText.includes(searchTerm)) {
                question.closest('.bg-white').style.display = 'block';
                if (category && !category.classList.contains('hidden')) {
                    category.style.display = 'block';
                }
            } else {
                question.closest('.bg-white').style.display = 'none';
            }
        });
    });
});
</script>