<?php $this->layout('layouts/guest', ['title' => 'Términos y Condiciones - NovaSolutions']) ?>

<!-- Hero Section Optimizada -->
<section class="relative bg-gradient-to-br from-slate-900 via-indigo-900 to-slate-900 text-white py-40 overflow-hidden min-h-[80vh]">
    <!-- Background Overlay -->
    <div class="absolute inset-0 bg-gradient-to-r from-indigo-500/10 to-purple-500/10"></div>
    
    <!-- SVG Background Pattern -->
    <div class="absolute inset-0 opacity-30">
        <svg class="w-full h-full" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg">
            <!-- Geometric shapes for legal/terms theme -->
            <defs>
                <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#6366f1;stop-opacity:0.6" />
                    <stop offset="100%" style="stop-color:#8b5cf6;stop-opacity:0.3" />
                </linearGradient>
                <linearGradient id="grad2" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#3b82f6;stop-opacity:0.4" />
                    <stop offset="100%" style="stop-color:#6366f1;stop-opacity:0.2" />
                </linearGradient>
            </defs>
            <!-- Legal and document shapes -->
            <circle cx="80" cy="80" r="15" fill="url(#grad1)" />
            <circle cx="320" cy="120" r="20" fill="url(#grad2)" />
            <circle cx="150" cy="200" r="12" fill="url(#grad1)" />
            <circle cx="280" cy="280" r="18" fill="url(#grad2)" />
            <circle cx="60" cy="320" r="14" fill="url(#grad1)" />
            <circle cx="380" cy="60" r="16" fill="url(#grad2)" />
            
            <!-- Connection lines representing legal framework -->
            <path d="M80,80 Q150,120 320,120" stroke="url(#grad1)" stroke-width="1" fill="none" opacity="0.5"/>
            <path d="M150,200 Q200,180 280,280" stroke="url(#grad2)" stroke-width="1" fill="none" opacity="0.4"/>
            <path d="M60,320 Q120,250 280,280" stroke="url(#grad1)" stroke-width="1" fill="none" opacity="0.3"/>
            
            <!-- Document/legal shapes -->
            <g transform="translate(350,300)" opacity="0.6">
                <rect width="30" height="20" fill="none" stroke="url(#grad1)" stroke-width="1.5"/>
                <rect x="5" y="5" width="20" height="2" fill="url(#grad1)"/>
                <rect x="5" y="9" width="15" height="1" fill="url(#grad1)"/>
                <rect x="5" y="12" width="18" height="1" fill="url(#grad1)"/>
            </g>
            
            <g transform="translate(20,180)" opacity="0.5">
                <rect width="25" height="16" fill="none" stroke="url(#grad2)" stroke-width="1.5"/>
                <rect x="3" y="3" width="19" height="1.5" fill="url(#grad2)"/>
                <rect x="3" y="6" width="14" height="1" fill="url(#grad2)"/>
                <rect x="3" y="9" width="16" height="1" fill="url(#grad2)"/>
            </g>
        </svg>
    </div>
    
    <!-- Content Container -->
    <div class="relative container mx-auto px-6 h-full flex items-center justify-center">
        <div class="max-w-4xl mx-auto text-center space-y-8 py-16">
            <!-- Título Principal -->
            <h1 class="text-5xl md:text-6xl font-bold" data-aos="fade-down">
                <i class="bi bi-file-text mr-4"></i>Términos y Condiciones
            </h1>
            
            <!-- Subtítulo -->
            <p class="text-xl md:text-2xl text-purple-100" data-aos="fade-up" data-aos-delay="200">
                Términos de uso de nuestros servicios
            </p>
            
            <!-- Fecha de actualización -->
            <p class="text-lg text-purple-200 max-w-2xl mx-auto leading-relaxed" data-aos="fade-up" data-aos-delay="400">
                Última actualización: <?= date('d/m/Y') ?> • Entra en vigor: <?= date('d/m/Y') ?>
            </p>
        </div>
    </div>
</section>

<!-- Terms Content -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            
            <!-- Introduction -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8" data-aos="fade-up">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-info-circle text-purple-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">Introducción</h2>
                </div>
                <p class="text-gray-600 text-lg leading-relaxed">
                    Bienvenido a NovaSolutions. Estos Términos y Condiciones ("Términos") rigen el uso de nuestros servicios, 
                    sitios web y aplicaciones. Al acceder o utilizar nuestros servicios, aceptas estar sujeto a estos Términos.
                </p>
                <div class="mt-6 bg-blue-50 border border-blue-200 rounded-xl p-4">
                    <p class="text-blue-800 text-sm">
                        <i class="bi bi-exclamation-triangle mr-2"></i>
                        <strong>Importante:</strong> Si no estás de acuerdo con estos términos, no utilices nuestros servicios.
                    </p>
                </div>
            </div>

            <!-- Quick Navigation -->
            <div class="bg-white rounded-2xl shadow-xl p-6 mb-8" data-aos="fade-up" data-aos-delay="100">
                <h3 class="text-xl font-bold text-gray-900 mb-4">
                    <i class="bi bi-list-ul text-indigo-600 mr-3"></i>Navegación Rápida
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="#acceptance" class="block p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                        <i class="bi bi-check-circle text-blue-600 mr-2"></i>Aceptación
                    </a>
                    <a href="#services" class="block p-3 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                        <i class="bi bi-gear text-green-600 mr-2"></i>Servicios
                    </a>
                    <a href="#user-responsibilities" class="block p-3 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                        <i class="bi bi-person-check text-purple-600 mr-2"></i>Responsabilidades
                    </a>
                    <a href="#limitations" class="block p-3 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                        <i class="bi bi-shield-exclamation text-red-600 mr-2"></i>Limitaciones
                    </a>
                </div>
            </div>

            <!-- Acceptance of Terms -->
            <div id="acceptance" class="bg-white rounded-2xl shadow-xl p-8 mb-8" data-aos="fade-up" data-aos-delay="200">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-check-circle text-blue-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">1. Aceptación de los Términos</h2>
                </div>
                
                <div class="space-y-6">
                    <div class="border-l-4 border-blue-500 pl-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Acuerdo Legal</h3>
                        <p class="text-gray-600 mb-4">
                            Al acceder y utilizar este sitio web y nuestros servicios, usted acepta estar sujeto a estos términos 
                            y condiciones de uso y todas las leyes y regulaciones aplicables.
                        </p>
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <p class="text-blue-800 text-sm">
                                <i class="bi bi-info-circle mr-2"></i>
                                Si representas a una entidad legal, garantizas que tienes la autoridad para vincular a esa entidad a estos términos.
                            </p>
                        </div>
                    </div>

                    <div class="border-l-4 border-green-500 pl-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Elegibilidad</h3>
                        <p class="text-gray-600">
                            Para utilizar nuestros servicios, debes:
                        </p>
                        <ul class="list-disc list-inside space-y-2 text-gray-600 mt-3 ml-4">
                            <li>Tener al menos 18 años de edad</li>
                            <li>Tener la capacidad legal para celebrar contratos</li>
                            <li>Proporcionar información precisa y completa</li>
                            <li>No estar prohibido de recibir servicios bajo las leyes aplicables</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Services Description -->
            <div id="services" class="bg-white rounded-2xl shadow-xl p-8 mb-8" data-aos="fade-up" data-aos-delay="300">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-gear text-green-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">2. Descripción de Servicios</h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900">Nuestros Servicios</h3>
                        <ul class="space-y-3 text-gray-600">
                            <li class="flex items-start">
                                <i class="bi bi-laptop text-blue-500 mr-3 mt-1"></i>
                                <span>Desarrollo de sitios web y aplicaciones web</span>
                            </li>
                            <li class="flex items-start">
                                <i class="bi bi-phone text-green-500 mr-3 mt-1"></i>
                                <span>Desarrollo de aplicaciones móviles</span>
                            </li>
                            <li class="flex items-start">
                                <i class="bi bi-cloud text-purple-500 mr-3 mt-1"></i>
                                <span>Soluciones en la nube y hosting</span>
                            </li>
                            <li class="flex items-start">
                                <i class="bi bi-shield-check text-red-500 mr-3 mt-1"></i>
                                <span>Servicios de ciberseguridad</span>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900">Disponibilidad</h3>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-gray-600 mb-3">
                                Nos esforzamos por mantener nuestros servicios disponibles 24/7, sin embargo:
                            </p>
                            <ul class="space-y-2 text-gray-600 text-sm">
                                <li>• Podemos experimentar interrupciones por mantenimiento</li>
                                <li>• No garantizamos disponibilidad absoluta</li>
                                <li>• Los servicios pueden estar sujetos a limitaciones técnicas</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Responsibilities -->
            <div id="user-responsibilities" class="bg-white rounded-2xl shadow-xl p-8 mb-8" data-aos="fade-up" data-aos-delay="400">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-person-check text-purple-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">3. Responsabilidades del Usuario</h2>
                </div>
                
                <div class="space-y-6">
                    <div class="border-l-4 border-blue-500 pl-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Uso Aceptable</h3>
                        <p class="text-gray-600 mb-3">
                            Al utilizar nuestros servicios, te comprometes a:
                        </p>
                        <ul class="list-disc list-inside space-y-2 text-gray-600 ml-4">
                            <li>Usar los servicios únicamente para fines legales</li>
                            <li>Respetar los derechos de propiedad intelectual</li>
                            <li>No interferir con el funcionamiento de nuestros servicios</li>
                            <li>Mantener la confidencialidad de tu cuenta</li>
                            <li>Proporcionar información precisa y actualizada</li>
                        </ul>
                    </div>

                    <div class="border-l-4 border-red-500 pl-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Uso Prohibido</h3>
                        <p class="text-gray-600 mb-3">
                            No puedes utilizar nuestros servicios para:
                        </p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <ul class="space-y-2 text-gray-600">
                                <li class="flex items-start">
                                    <i class="bi bi-x-circle text-red-500 mr-2 mt-1"></i>
                                    <span>Actividades ilegales o fraudulentas</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="bi bi-x-circle text-red-500 mr-2 mt-1"></i>
                                    <span>Distribuir malware o virus</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="bi bi-x-circle text-red-500 mr-2 mt-1"></i>
                                    <span>Violar derechos de autor</span>
                                </li>
                            </ul>
                            <ul class="space-y-2 text-gray-600">
                                <li class="flex items-start">
                                    <i class="bi bi-x-circle text-red-500 mr-2 mt-1"></i>
                                    <span>Spam o correo no deseado</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="bi bi-x-circle text-red-500 mr-2 mt-1"></i>
                                    <span>Acceso no autorizado a sistemas</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="bi bi-x-circle text-red-500 mr-2 mt-1"></i>
                                    <span>Contenido ofensivo o inapropiado</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Intellectual Property -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8" data-aos="fade-up" data-aos-delay="500">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-copyright text-yellow-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">4. Propiedad Intelectual</h2>
                </div>
                
                <div class="space-y-6">
                    <div class="border-l-4 border-yellow-500 pl-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Nuestra Propiedad</h3>
                        <p class="text-gray-600 mb-4">
                            Todo el contenido de este sitio web, incluyendo pero no limitado a texto, gráficos, logotipos, 
                            iconos, imágenes, clips de audio, descargas digitales, compilaciones de datos y software, es 
                            propiedad de NovaSolutions o de nuestros proveedores de contenido.
                        </p>
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <p class="text-yellow-800 text-sm">
                                <i class="bi bi-shield-check mr-2"></i>
                                <strong>Protegido:</strong> Todo el contenido está protegido por las leyes de derechos de autor y marcas registradas.
                            </p>
                        </div>
                    </div>

                    <div class="border-l-4 border-green-500 pl-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Tu Contenido</h3>
                        <p class="text-gray-600 mb-3">
                            Al proporcionar contenido a través de nuestros servicios, nos otorgas:
                        </p>
                        <ul class="list-disc list-inside space-y-2 text-gray-600 ml-4">
                            <li>Una licencia no exclusiva para usar tu contenido</li>
                            <li>El derecho de modificar, distribuir y mostrar tu contenido</li>
                            <li>La capacidad de sublicenciar estos derechos</li>
                        </ul>
                        <p class="text-gray-600 mt-3">
                            Mantienes todos los derechos de propiedad sobre tu contenido original.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Payment Terms -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8" data-aos="fade-up" data-aos-delay="600">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-credit-card text-green-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">5. Términos de Pago</h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900">Facturación</h3>
                        <ul class="space-y-3 text-gray-600">
                            <li class="flex items-start">
                                <i class="bi bi-check-circle text-green-500 mr-3 mt-1"></i>
                                <span>Los precios se especifican en nuestras propuestas</span>
                            </li>
                            <li class="flex items-start">
                                <i class="bi bi-check-circle text-green-500 mr-3 mt-1"></i>
                                <span>Los pagos son requeridos según el cronograma acordado</span>
                            </li>
                            <li class="flex items-start">
                                <i class="bi bi-check-circle text-green-500 mr-3 mt-1"></i>
                                <span>Aceptamos múltiples métodos de pago</span>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900">Política de Reembolsos</h3>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-gray-600 mb-3">
                                Nuestra política de reembolsos:
                            </p>
                            <ul class="space-y-2 text-gray-600 text-sm">
                                <li>• Reembolsos parciales por trabajo completado</li>
                                <li>• Sin reembolsos por cambios de opinión</li>
                                <li>• Procesamiento en 30 días hábiles</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Limitations -->
            <div id="limitations" class="bg-white rounded-2xl shadow-xl p-8 mb-8" data-aos="fade-up" data-aos-delay="700">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-shield-exclamation text-red-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">6. Limitación de Responsabilidad</h2>
                </div>
                
                <div class="bg-red-50 border border-red-200 rounded-xl p-6 mb-6">
                    <div class="flex items-start">
                        <i class="bi bi-exclamation-triangle text-red-600 text-xl mr-3 mt-1"></i>
                        <div>
                            <h3 class="text-lg font-semibold text-red-900 mb-2">Descargo de Responsabilidad</h3>
                            <p class="text-red-700">
                                En ningún caso NovaSolutions será responsable por daños directos, indirectos, incidentales, 
                                especiales, consecuenciales o punitivos, incluyendo pérdida de beneficios, datos, uso u otras pérdidas.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="border-l-4 border-orange-500 pl-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Servicios "Tal Como Están"</h3>
                        <p class="text-gray-600">
                            Nuestros servicios se proporcionan "tal como están" sin garantías de ningún tipo, 
                            expresas o implícitas, incluyendo pero no limitado a garantías de comerciabilidad, 
                            idoneidad para un propósito particular y no infracción.
                        </p>
                    </div>

                    <div class="border-l-4 border-blue-500 pl-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Limitación de Daños</h3>
                        <p class="text-gray-600">
                            En ningún caso nuestra responsabilidad total hacia ti por todas las reclamaciones 
                            relacionadas con nuestros servicios excederá el monto que nos hayas pagado en los 
                            12 meses anteriores a la reclamación.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Termination -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8" data-aos="fade-up" data-aos-delay="800">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-stop-circle text-gray-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">7. Terminación</h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900">Terminación por tu Parte</h3>
                        <p class="text-gray-600">
                            Puedes terminar tu uso de nuestros servicios en cualquier momento notificándonos por escrito.
                        </p>
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <p class="text-blue-800 text-sm">
                                <i class="bi bi-info-circle mr-2"></i>
                                La terminación no afecta los pagos ya realizados o las obligaciones pendientes.
                            </p>
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-900">Terminación por Nuestra Parte</h3>
                        <p class="text-gray-600">
                            Podemos terminar o suspender tu acceso a nuestros servicios inmediatamente, 
                            sin previo aviso, por cualquier motivo, incluyendo:
                        </p>
                        <ul class="space-y-2 text-gray-600 text-sm mt-3">
                            <li>• Violación de estos términos</li>
                            <li>• Uso fraudulento o ilegal</li>
                            <li>• No pago de tarifas</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Governing Law -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8" data-aos="fade-up" data-aos-delay="900">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-balance text-indigo-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">8. Ley Aplicable y Jurisdicción</h2>
                </div>
                
                <div class="space-y-4">
                    <div class="border-l-4 border-indigo-500 pl-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Ley Aplicable</h3>
                        <p class="text-gray-600">
                            Estos términos se regirán e interpretarán de acuerdo con las leyes de [Estado/País], 
                            sin consideración a los principios de conflicto de leyes.
                        </p>
                    </div>

                    <div class="border-l-4 border-purple-500 pl-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Resolución de Disputas</h3>
                        <p class="text-gray-600 mb-3">
                            Cualquier disputa que surja de o esté relacionada con estos términos será resuelta mediante:
                        </p>
                        <ol class="list-decimal list-inside space-y-2 text-gray-600 ml-4">
                            <li>Negociación directa entre las partes</li>
                            <li>Mediación con un mediador neutral</li>
                            <li>Arbitraje vinculante según las reglas de la [Institución de Arbitraje]</li>
                        </ol>
                    </div>
                </div>
            </div>

            <!-- Changes to Terms -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8" data-aos="fade-up" data-aos-delay="1000">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-arrow-clockwise text-orange-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">9. Modificaciones de los Términos</h2>
                </div>
                
                <div class="bg-orange-50 border border-orange-200 rounded-xl p-6">
                    <p class="text-orange-800 mb-4">
                        Nos reservamos el derecho de modificar estos términos en cualquier momento. 
                        Las modificaciones entrarán en vigor inmediatamente después de su publicación en este sitio web.
                    </p>
                    <p class="text-orange-700 text-sm">
                        Es tu responsabilidad revisar periódicamente estos términos para estar informado de cualquier cambio. 
                        El uso continuado de nuestros servicios después de cualquier modificación constituye tu aceptación de los nuevos términos.
                    </p>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="bg-white rounded-2xl shadow-xl p-8" data-aos="fade-up" data-aos-delay="1100">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-envelope text-blue-600 text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">10. Información de Contacto</h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Para Preguntas sobre estos Términos</h3>
                        <div class="space-y-3 text-gray-600">
                            <div class="flex items-center">
                                <i class="bi bi-envelope text-blue-500 mr-3"></i>
                                <a href="mailto:legal@novasolutions.com" class="hover:text-blue-600">legal@novasolutions.com</a>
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
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Horario de Atención Legal</h3>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-gray-600 mb-2">
                                <strong>Lunes - Viernes:</strong> 9:00 AM - 6:00 PM EST
                            </p>
                            <p class="text-gray-600 mb-2">
                                <strong>Sábados:</strong> 10:00 AM - 2:00 PM EST
                            </p>
                            <p class="text-gray-600">
                                <strong>Domingos:</strong> Cerrado
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-purple-600 to-indigo-600 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-6" data-aos="fade-down">
            ¿Tienes Preguntas sobre estos Términos?
        </h2>
        <p class="text-xl text-purple-100 mb-8 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="200">
            Nuestro equipo legal está aquí para ayudarte con cualquier pregunta o aclaración.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center" data-aos="fade-up" data-aos-delay="400">
            <a href="mailto:legal@novasolutions.com" class="inline-flex items-center bg-white text-purple-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                <i class="bi bi-envelope mr-2"></i>Contactar Legal
            </a>
            <a href="<?= url('/contact') ?>" class="inline-flex items-center bg-transparent border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-purple-600 transition-all duration-300 hover:-translate-y-1">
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