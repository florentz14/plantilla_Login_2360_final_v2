<?php $this->layout('layouts/guest', ['title' => 'Servicios - NovaSolutions']) ?>

<!-- Hero Section Optimizada -->
<section class="relative bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 text-white py-40 overflow-hidden min-h-[80vh]">
    <!-- Background Overlay -->
    <div class="absolute inset-0 bg-gradient-to-r from-purple-500/10 to-pink-500/10"></div>
    
    <!-- SVG Background Pattern -->
    <div class="absolute inset-0 opacity-30">
        <svg class="w-full h-full" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg">
            <!-- Geometric shapes for services theme -->
            <defs>
                <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#8b5cf6;stop-opacity:0.6" />
                    <stop offset="100%" style="stop-color:#ec4899;stop-opacity:0.3" />
                </linearGradient>
                <linearGradient id="grad2" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#06b6d4;stop-opacity:0.4" />
                    <stop offset="100%" style="stop-color:#8b5cf6;stop-opacity:0.2" />
                </linearGradient>
            </defs>
            <!-- Service and technology shapes -->
            <circle cx="80" cy="80" r="15" fill="url(#grad1)" />
            <circle cx="320" cy="120" r="20" fill="url(#grad2)" />
            <circle cx="150" cy="200" r="12" fill="url(#grad1)" />
            <circle cx="280" cy="280" r="18" fill="url(#grad2)" />
            <circle cx="60" cy="320" r="14" fill="url(#grad1)" />
            <circle cx="380" cy="60" r="16" fill="url(#grad2)" />
            
            <!-- Connection lines representing services -->
            <path d="M80,80 Q150,120 320,120" stroke="url(#grad1)" stroke-width="1" fill="none" opacity="0.5"/>
            <path d="M150,200 Q200,180 280,280" stroke="url(#grad2)" stroke-width="1" fill="none" opacity="0.4"/>
            <path d="M60,320 Q120,250 280,280" stroke="url(#grad1)" stroke-width="1" fill="none" opacity="0.3"/>
            
            <!-- Technology/service shapes -->
            <g transform="translate(350,300)" opacity="0.6">
                <rect width="30" height="20" fill="none" stroke="url(#grad1)" stroke-width="1.5"/>
                <circle cx="15" cy="10" r="3" fill="url(#grad1)"/>
                <rect x="5" y="15" width="20" height="2" fill="url(#grad1)"/>
            </g>
            
            <g transform="translate(20,180)" opacity="0.5">
                <rect width="25" height="16" fill="none" stroke="url(#grad2)" stroke-width="1.5"/>
                <circle cx="12" cy="8" r="2" fill="url(#grad2)"/>
                <rect x="3" y="12" width="19" height="1" fill="url(#grad2)"/>
            </g>
        </svg>
    </div>
    
    <!-- Content Container -->
    <div class="relative container mx-auto px-6 h-full flex items-center justify-center">
        <div class="max-w-4xl mx-auto text-center space-y-8 py-16">
            <!-- Título Principal -->
            <h1 class="text-5xl md:text-6xl font-bold" data-aos="fade-down">
                <span class="block">Soluciones a medida</span>
                <span class="block text-yellow-300">para tu negocio</span>
            </h1>
            
            <!-- Subtítulo -->
            <p class="text-xl md:text-2xl text-purple-100" data-aos="fade-up" data-aos-delay="200">
                Transformamos ideas en soluciones tecnológicas innovadoras que impulsan el crecimiento de tu empresa.
            </p>
            
            <!-- Botones de Acción -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center" data-aos="fade-up" data-aos-delay="400">
                <a href="<?= url('/contact') ?>" class="inline-flex items-center bg-white text-purple-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <i class="bi bi-envelope mr-2"></i>Contáctanos
                </a>
                <a href="#services" class="inline-flex items-center bg-transparent border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-purple-600 transition-all duration-300 hover:-translate-y-1">
                    <i class="bi bi-arrow-down mr-2"></i>Ver Servicios
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16" data-aos="fade-down">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">
                    <i class="bi bi-gear text-purple-600 mr-3"></i>Nuestros Servicios
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Ofrecemos un portafolio completo de servicios tecnológicos para impulsar tu negocio al siguiente nivel
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Service 1 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mb-6 mx-auto">
                        <i class="bi bi-laptop text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4 text-center">Desarrollo Web</h3>
                    <p class="text-gray-600 text-center mb-6">
                        Creamos sitios web y aplicaciones web modernas, responsivas y optimizadas para el rendimiento.
                    </p>
                    <ul class="text-sm text-gray-500 space-y-2 mb-6">
                        <li><i class="bi bi-check text-green-500 mr-2"></i>React & Vue.js</li>
                        <li><i class="bi bi-check text-green-500 mr-2"></i>Laravel & Node.js</li>
                        <li><i class="bi bi-check text-green-500 mr-2"></i>PWA & SEO</li>
                    </ul>
                    <div class="text-center">
                        <span class="text-blue-600 font-semibold">Desde $2,500</span>
                    </div>
                </div>

                <!-- Service 2 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mb-6 mx-auto">
                        <i class="bi bi-phone text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4 text-center">Aplicaciones Móviles</h3>
                    <p class="text-gray-600 text-center mb-6">
                        Desarrollamos aplicaciones móviles nativas e híbridas para iOS y Android.
                    </p>
                    <ul class="text-sm text-gray-500 space-y-2 mb-6">
                        <li><i class="bi bi-check text-green-500 mr-2"></i>React Native</li>
                        <li><i class="bi bi-check text-green-500 mr-2"></i>Flutter</li>
                        <li><i class="bi bi-check text-green-500 mr-2"></i>iOS & Android</li>
                    </ul>
                    <div class="text-center">
                        <span class="text-green-600 font-semibold">Desde $3,500</span>
                    </div>
                </div>

                <!-- Service 3 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6 mx-auto">
                        <i class="bi bi-cloud text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4 text-center">Soluciones en la Nube</h3>
                    <p class="text-gray-600 text-center mb-6">
                        Migramos y optimizamos tus aplicaciones en la nube para mayor escalabilidad y eficiencia.
                    </p>
                    <ul class="text-sm text-gray-500 space-y-2 mb-6">
                        <li><i class="bi bi-check text-green-500 mr-2"></i>AWS & Azure</li>
                        <li><i class="bi bi-check text-green-500 mr-2"></i>Docker & Kubernetes</li>
                        <li><i class="bi bi-check text-green-500 mr-2"></i>CI/CD</li>
                    </ul>
                    <div class="text-center">
                        <span class="text-purple-600 font-semibold">Desde $1,800</span>
                    </div>
                </div>

                <!-- Service 4 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="400">
                    <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-red-600 rounded-2xl flex items-center justify-center mb-6 mx-auto">
                        <i class="bi bi-shield-check text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4 text-center">Ciberseguridad</h3>
                    <p class="text-gray-600 text-center mb-6">
                        Protegemos tu infraestructura digital con las mejores prácticas de seguridad.
                    </p>
                    <ul class="text-sm text-gray-500 space-y-2 mb-6">
                        <li><i class="bi bi-check text-green-500 mr-2"></i>Penetration Testing</li>
                        <li><i class="bi bi-check text-green-500 mr-2"></i>SSL & Certificados</li>
                        <li><i class="bi bi-check text-green-500 mr-2"></i>Auditoría de Seguridad</li>
                    </ul>
                    <div class="text-center">
                        <span class="text-red-600 font-semibold">Desde $1,200</span>
                    </div>
                </div>

                <!-- Service 5 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="500">
                    <div class="w-16 h-16 bg-gradient-to-br from-yellow-500 to-orange-600 rounded-2xl flex items-center justify-center mb-6 mx-auto">
                        <i class="bi bi-graph-up text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4 text-center">Marketing Digital</h3>
                    <p class="text-gray-600 text-center mb-6">
                        Mejoramos tu presencia en línea con estrategias de SEO y publicidad digital.
                    </p>
                    <ul class="text-sm text-gray-500 space-y-2 mb-6">
                        <li><i class="bi bi-check text-green-500 mr-2"></i>SEO & SEM</li>
                        <li><i class="bi bi-check text-green-500 mr-2"></i>Social Media</li>
                        <li><i class="bi bi-check text-green-500 mr-2"></i>Analytics</li>
                    </ul>
                    <div class="text-center">
                        <span class="text-orange-600 font-semibold">Desde $800</span>
                    </div>
                </div>

                <!-- Service 6 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="600">
                    <div class="w-16 h-16 bg-gradient-to-br from-teal-500 to-cyan-600 rounded-2xl flex items-center justify-center mb-6 mx-auto">
                        <i class="bi bi-headset text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4 text-center">Soporte Técnico</h3>
                    <p class="text-gray-600 text-center mb-6">
                        Ofrecemos soporte técnico especializado para garantizar el funcionamiento óptimo.
                    </p>
                    <ul class="text-sm text-gray-500 space-y-2 mb-6">
                        <li><i class="bi bi-check text-green-500 mr-2"></i>24/7 Support</li>
                        <li><i class="bi bi-check text-green-500 mr-2"></i>Remote Assistance</li>
                        <li><i class="bi bi-check text-green-500 mr-2"></i>Maintenance</li>
                    </ul>
                    <div class="text-center">
                        <span class="text-cyan-600 font-semibold">Desde $600</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Process Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16" data-aos="fade-down">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">
                    <i class="bi bi-diagram-3 text-indigo-600 mr-3"></i>Nuestro Proceso
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Un enfoque estructurado y probado para garantizar el éxito de tu proyecto
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center mb-6 mx-auto">
                        <span class="text-white text-2xl font-bold">1</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Análisis</h3>
                    <p class="text-gray-600">
                        Entendemos tus necesidades y objetivos para diseñar la mejor solución.
                    </p>
                </div>
                
                <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-20 h-20 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center mb-6 mx-auto">
                        <span class="text-white text-2xl font-bold">2</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Diseño</h3>
                    <p class="text-gray-600">
                        Creamos prototipos y wireframes que reflejan tu visión y objetivos.
                    </p>
                </div>
                
                <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-20 h-20 bg-gradient-to-br from-purple-500 to-purple-600 rounded-full flex items-center justify-center mb-6 mx-auto">
                        <span class="text-white text-2xl font-bold">3</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Desarrollo</h3>
                    <p class="text-gray-600">
                        Implementamos la solución usando las mejores tecnologías y prácticas.
                    </p>
                </div>
                
                <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                    <div class="w-20 h-20 bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center mb-6 mx-auto">
                        <span class="text-white text-2xl font-bold">4</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Entrega</h3>
                    <p class="text-gray-600">
                        Desplegamos tu proyecto y proporcionamos soporte continuo.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-purple-600 to-indigo-600 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-6" data-aos="fade-down">
            ¿Listo para Comenzar tu Proyecto?
        </h2>
        <p class="text-xl text-purple-100 mb-8 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="200">
            Nuestro equipo está listo para ayudarte a hacer realidad tus ideas y llevar tu negocio al siguiente nivel.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center" data-aos="fade-up" data-aos-delay="400">
            <a href="<?= url('/contact') ?>" class="inline-flex items-center bg-white text-purple-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                <i class="bi bi-calendar-check mr-2"></i>Agendar Consulta
            </a>
            <a href="<?= url('/about') ?>" class="inline-flex items-center bg-transparent border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-purple-600 transition-all duration-300 hover:-translate-y-1">
                <i class="bi bi-people mr-2"></i>Conoce Nuestro Equipo
            </a>
        </div>
    </div>
</section>