<?php $this->layout('layouts/guest', ['title' => 'Contacto - NovaSolutions']) ?>

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 text-white py-40 overflow-hidden min-h-[80vh]">
    <!-- Background Overlay -->
    <div class="absolute inset-0 bg-gradient-to-r from-cyan-500/10 to-blue-500/10"></div>
    
    <!-- SVG Background Pattern -->
    <div class="absolute inset-0 opacity-30">
        <svg class="w-full h-full" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg">
            <!-- Geometric shapes for contact theme -->
            <defs>
                <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#0ea5e9;stop-opacity:0.6" />
                    <stop offset="100%" style="stop-color:#3b82f6;stop-opacity:0.3" />
                </linearGradient>
                <linearGradient id="grad2" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#8b5cf6;stop-opacity:0.4" />
                    <stop offset="100%" style="stop-color:#06b6d4;stop-opacity:0.2" />
                </linearGradient>
            </defs>
            <!-- Communication bubbles and connection lines -->
            <circle cx="80" cy="80" r="15" fill="url(#grad1)" />
            <circle cx="320" cy="120" r="20" fill="url(#grad2)" />
            <circle cx="150" cy="200" r="12" fill="url(#grad1)" />
            <circle cx="280" cy="280" r="18" fill="url(#grad2)" />
            <circle cx="60" cy="320" r="14" fill="url(#grad1)" />
            <circle cx="380" cy="60" r="16" fill="url(#grad2)" />
            
            <!-- Connection lines -->
            <path d="M80,80 Q150,120 320,120" stroke="url(#grad1)" stroke-width="1" fill="none" opacity="0.5"/>
            <path d="M150,200 Q200,180 280,280" stroke="url(#grad2)" stroke-width="1" fill="none" opacity="0.4"/>
            <path d="M60,320 Q120,250 280,280" stroke="url(#grad1)" stroke-width="1" fill="none" opacity="0.3"/>
            
            <!-- Mail envelope shapes -->
            <g transform="translate(350,300)" opacity="0.6">
                <rect width="30" height="20" fill="none" stroke="url(#grad1)" stroke-width="1.5"/>
                <path d="M0,0 L15,12 L30,0" stroke="url(#grad1)" stroke-width="1.5" fill="none"/>
            </g>
            
            <g transform="translate(20,180)" opacity="0.5">
                <rect width="25" height="16" fill="none" stroke="url(#grad2)" stroke-width="1.5"/>
                <path d="M0,0 L12.5,10 L25,0" stroke="url(#grad2)" stroke-width="1.5" fill="none"/>
            </g>
        </svg>
    </div>
    
    <!-- Content Container -->
    <div class="relative container mx-auto px-6 h-full flex items-center justify-center">
        <div class="max-w-4xl mx-auto text-center space-y-8 py-16">
            <!-- Título Principal -->
            <h1 class="text-5xl md:text-6xl font-bold" data-aos="fade-down">
                <i class="bi bi-envelope mr-4"></i>Contáctanos
            </h1>
            
            <!-- Subtítulo -->
            <p class="text-xl md:text-2xl text-blue-100" data-aos="fade-up" data-aos-delay="200">
                ¿Tienes alguna pregunta? Estamos aquí para ayudarte
            </p>
            
            <!-- Descripción -->
            <p class="text-lg text-blue-200 max-w-2xl mx-auto leading-relaxed" data-aos="fade-up" data-aos-delay="400">
                Completa el formulario o contáctanos directamente. Nuestro equipo te responderá en menos de 24 horas.
            </p>
        </div>
    </div>
</section>

<!-- Contact Form & Info Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                
                <!-- Contact Form -->
                <div class="bg-white rounded-2xl shadow-xl p-8" data-aos="fade-right">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">
                        <i class="bi bi-chat-dots text-blue-600 mr-3"></i>Envíanos un Mensaje
                    </h2>
                    
                    <form action="<?= url('/contact') ?>" method="POST" class="space-y-6">
                        <?php if (isset($success)): ?>
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <i class="bi bi-check-circle-fill h-5 w-5 text-green-400"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-green-800">
                                            <?= $this->e($success) ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($error)): ?>
                            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <i class="bi bi-x-circle-fill h-5 w-5 text-red-400"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-red-800">
                                            <?= $this->e($error) ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="bi bi-person mr-2"></i>Nombre Completo
                                </label>
                                <input type="text" name="name" id="name" autocomplete="name" required 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                       value="<?= $this->e($old['name'] ?? '') ?>"
                                       placeholder="Tu nombre completo">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="bi bi-envelope mr-2"></i>Correo Electrónico
                                </label>
                                <input type="email" name="email" id="email" autocomplete="email" required 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                       value="<?= $this->e($old['email'] ?? '') ?>"
                                       placeholder="tu@email.com">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="bi bi-telephone mr-2"></i>Teléfono
                                </label>
                                <input type="tel" name="phone" id="phone" autocomplete="tel" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                       value="<?= $this->e($old['phone'] ?? '') ?>"
                                       placeholder="+1 (555) 123-4567">
                            </div>
                            <div>
                                <label for="company" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="bi bi-building mr-2"></i>Empresa
                                </label>
                                <input type="text" name="company" id="company" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                       value="<?= $this->e($old['company'] ?? '') ?>"
                                       placeholder="Nombre de tu empresa">
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="block mb-2 text-sm font-medium text-gray-700">
                                <i class="bi bi-tag mr-2"></i>Asunto
                            </label>
                            <div class="relative">
                                <select name="subject" id="subject" required 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors appearance-none cursor-pointer bg-white text-gray-900 pr-10 shadow-sm hover:shadow-md">
                                    <option value="" selected>Selecciona un asunto</option>
                                    <option value="general" <?= ($old['subject'] ?? '') === 'general' ? 'selected' : '' ?>>Consulta General</option>
                                    <option value="web-development" <?= ($old['subject'] ?? '') === 'web-development' ? 'selected' : '' ?>>Desarrollo Web</option>
                                    <option value="mobile-app" <?= ($old['subject'] ?? '') === 'mobile-app' ? 'selected' : '' ?>>Aplicación Móvil</option>
                                    <option value="cloud-solutions" <?= ($old['subject'] ?? '') === 'cloud-solutions' ? 'selected' : '' ?>>Soluciones en la Nube</option>
                                    <option value="cybersecurity" <?= ($old['subject'] ?? '') === 'cybersecurity' ? 'selected' : '' ?>>Ciberseguridad</option>
                                    <option value="marketing" <?= ($old['subject'] ?? '') === 'marketing' ? 'selected' : '' ?>>Marketing Digital</option>
                                    <option value="support" <?= ($old['subject'] ?? '') === 'support' ? 'selected' : '' ?>>Soporte Técnico</option>
                                    <option value="other" <?= ($old['subject'] ?? '') === 'other' ? 'selected' : '' ?>>Otro</option>
                                </select>
                                <!-- Custom dropdown arrow -->
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <i class="bi bi-chevron-down text-gray-400"></i>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="bi bi-chat-text mr-2"></i>Mensaje
                            </label>
                            <textarea name="message" id="message" rows="6" required 
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none"
                                      placeholder="Cuéntanos más sobre tu proyecto o consulta..."><?= $this->e($old['message'] ?? '') ?></textarea>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" name="newsletter" id="newsletter" 
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="newsletter" class="ml-2 block text-sm text-gray-700">
                                Me gustaría recibir actualizaciones sobre nuevos servicios y ofertas
                            </label>
                        </div>

                        <button type="submit" 
                                class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-4 px-6 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                            <i class="bi bi-send mr-2"></i>Enviar Mensaje
                        </button>
                    </form>
                </div>

                <!-- Contact Information -->
                <div class="space-y-8" data-aos="fade-left">
                    
                    <!-- Contact Cards -->
                    <div class="bg-white rounded-2xl shadow-xl p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">
                            <i class="bi bi-info-circle text-green-600 mr-3"></i>Información de Contacto
                        </h3>
                        
                        <div class="space-y-6">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <i class="bi bi-geo-alt text-blue-600 text-xl"></i>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h4 class="text-lg font-semibold text-gray-900">Dirección</h4>
                                    <p class="text-gray-600">123 Business Street<br>Suite 100<br>Ciudad, Estado 12345</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                        <i class="bi bi-telephone text-green-600 text-xl"></i>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h4 class="text-lg font-semibold text-gray-900">Teléfono</h4>
                                    <p class="text-gray-600">+1 (555) 123-4567</p>
                                    <p class="text-sm text-gray-500">Lun-Vie: 9:00 AM - 6:00 PM EST</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                        <i class="bi bi-envelope text-purple-600 text-xl"></i>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h4 class="text-lg font-semibold text-gray-900">Email</h4>
                                    <p class="text-gray-600">contacto@novasolutions.com</p>
                                    <p class="text-sm text-gray-500">Respuesta en menos de 24 horas</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                                        <i class="bi bi-clock text-orange-600 text-xl"></i>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h4 class="text-lg font-semibold text-gray-900">Horario</h4>
                                    <p class="text-gray-600">Lunes - Viernes: 9:00 AM - 6:00 PM</p>
                                    <p class="text-gray-600">Sábado: 10:00 AM - 2:00 PM</p>
                                    <p class="text-gray-600">Domingo: Cerrado</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Map Placeholder -->
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                        <div class="h-64 bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                            <div class="text-center">
                                <i class="bi bi-geo-alt text-gray-500 text-4xl mb-2"></i>
                                <p class="text-gray-600 font-medium">Ubicación de la Oficina</p>
                                <p class="text-sm text-gray-500">123 Business Street, Ciudad</p>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="bg-white rounded-2xl shadow-xl p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">
                            <i class="bi bi-share text-indigo-600 mr-3"></i>Síguenos
                        </h3>
                        <div class="flex space-x-4">
                            <a href="#" class="w-12 h-12 bg-blue-600 text-white rounded-lg flex items-center justify-center hover:bg-blue-700 transition-colors">
                                <i class="bi bi-facebook text-xl"></i>
                            </a>
                            <a href="#" class="w-12 h-12 bg-blue-400 text-white rounded-lg flex items-center justify-center hover:bg-blue-500 transition-colors">
                                <i class="bi bi-twitter text-xl"></i>
                            </a>
                            <a href="#" class="w-12 h-12 bg-blue-700 text-white rounded-lg flex items-center justify-center hover:bg-blue-800 transition-colors">
                                <i class="bi bi-linkedin text-xl"></i>
                            </a>
                            <a href="#" class="w-12 h-12 bg-pink-600 text-white rounded-lg flex items-center justify-center hover:bg-pink-700 transition-colors">
                                <i class="bi bi-instagram text-xl"></i>
                            </a>
                            <a href="#" class="w-12 h-12 bg-gray-800 text-white rounded-lg flex items-center justify-center hover:bg-gray-900 transition-colors">
                                <i class="bi bi-github text-xl"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-16" data-aos="fade-down">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">
                    <i class="bi bi-question-circle text-blue-600 mr-3"></i>Preguntas Frecuentes
                </h2>
                <p class="text-xl text-gray-600">
                    Respuestas rápidas a las preguntas más comunes
                </p>
            </div>
            
            <div class="space-y-6">
                <div class="bg-gray-50 rounded-2xl p-6" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">¿Cuánto tiempo toma desarrollar un proyecto?</h3>
                    <p class="text-gray-600">
                        El tiempo de desarrollo varía según la complejidad del proyecto. Un sitio web básico puede tomar 2-4 semanas, 
                        mientras que una aplicación compleja puede requerir 3-6 meses. Te proporcionamos un cronograma detallado en la propuesta inicial.
                    </p>
                </div>

                <div class="bg-gray-50 rounded-2xl p-6" data-aos="fade-up" data-aos-delay="200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">¿Ofrecen soporte después de la entrega?</h3>
                    <p class="text-gray-600">
                        Sí, ofrecemos soporte técnico continuo y mantenimiento para todos nuestros proyectos. 
                        Tenemos diferentes planes de soporte según las necesidades de tu negocio.
                    </p>
                </div>

                <div class="bg-gray-50 rounded-2xl p-6" data-aos="fade-up" data-aos-delay="300">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">¿Pueden trabajar con mi presupuesto?</h3>
                    <p class="text-gray-600">
                        Absolutamente. Trabajamos con empresas de todos los tamaños y adaptamos nuestras soluciones 
                        para que se ajusten a tu presupuesto. Ofrecemos opciones de pago flexibles y planes escalables.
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
            ¿Listo para Comenzar tu Proyecto?
        </h2>
        <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="200">
            No esperes más. Contáctanos hoy y convirtamos tu idea en realidad.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center" data-aos="fade-up" data-aos-delay="400">
            <a href="#contact-form" class="inline-flex items-center bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                <i class="bi bi-calendar-check mr-2"></i>Agendar Llamada
            </a>
            <a href="<?= url('/services') ?>" class="inline-flex items-center bg-transparent border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition-all duration-300 hover:-translate-y-1">
                <i class="bi bi-gear mr-2"></i>Ver Servicios
            </a>
        </div>
    </div>
</section>