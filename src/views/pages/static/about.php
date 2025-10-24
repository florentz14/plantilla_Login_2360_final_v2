<?php $this->layout('layouts/guest', ['title' => 'Sobre Nosotros - NovaSolutions']) ?>

<!-- Hero Section Optimizada -->
<section class="relative bg-gradient-to-br from-slate-900 via-blue-900 to-slate-900 text-white py-40 overflow-hidden min-h-[80vh]">
    <!-- Background Overlay -->
    <div class="absolute inset-0 bg-gradient-to-r from-blue-500/10 to-cyan-500/10"></div>
    
    <!-- SVG Background Pattern -->
    <div class="absolute inset-0 opacity-30">
        <svg class="w-full h-full" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg">
            <!-- Geometric shapes for about theme -->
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
            <!-- Team and collaboration shapes -->
            <circle cx="80" cy="80" r="15" fill="url(#grad1)" />
            <circle cx="320" cy="120" r="20" fill="url(#grad2)" />
            <circle cx="150" cy="200" r="12" fill="url(#grad1)" />
            <circle cx="280" cy="280" r="18" fill="url(#grad2)" />
            <circle cx="60" cy="320" r="14" fill="url(#grad1)" />
            <circle cx="380" cy="60" r="16" fill="url(#grad2)" />
            
            <!-- Connection lines representing collaboration -->
            <path d="M80,80 Q150,120 320,120" stroke="url(#grad1)" stroke-width="1" fill="none" opacity="0.5"/>
            <path d="M150,200 Q200,180 280,280" stroke="url(#grad2)" stroke-width="1" fill="none" opacity="0.4"/>
            <path d="M60,320 Q120,250 280,280" stroke="url(#grad1)" stroke-width="1" fill="none" opacity="0.3"/>
            
            <!-- People/team shapes -->
            <g transform="translate(350,300)" opacity="0.6">
                <circle cx="15" cy="10" r="8" fill="url(#grad1)"/>
                <rect x="8" y="18" width="14" height="12" rx="2" fill="url(#grad1)"/>
            </g>
            
            <g transform="translate(20,180)" opacity="0.5">
                <circle cx="12" cy="8" r="6" fill="url(#grad2)"/>
                <rect x="6" y="14" width="12" height="10" rx="1" fill="url(#grad2)"/>
            </g>
        </svg>
    </div>
    
    <!-- Content Container -->
    <div class="relative container mx-auto px-6 h-full flex items-center justify-center">
        <div class="max-w-4xl mx-auto text-center space-y-8 py-16">
            <!-- Título Principal -->
            <h1 class="text-5xl md:text-6xl font-bold" data-aos="fade-down">
                <i class="bi bi-people mr-4"></i>Sobre Nosotros
            </h1>
            
            <!-- Subtítulo -->
            <p class="text-xl md:text-2xl text-blue-100" data-aos="fade-up" data-aos-delay="200">
                Impulsando el éxito de tu negocio con soluciones tecnológicas innovadoras
            </p>
            
            <!-- Botones de Acción -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center" data-aos="fade-up" data-aos-delay="400">
                <a href="<?= url('/contact') ?>" class="inline-flex items-center bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <i class="bi bi-envelope mr-2"></i>Contáctanos
                </a>
                <a href="<?= url('/services') ?>" class="inline-flex items-center bg-transparent border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition-all duration-300 hover:-translate-y-1">
                    <i class="bi bi-gear mr-2"></i>Nuestros Servicios
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Company Story Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="order-2 lg:order-1" data-aos="fade-right">
                    <h2 class="text-4xl font-bold text-gray-900 mb-6">
                        <i class="bi bi-clock-history text-blue-600 mr-3"></i>Nuestra Historia
                    </h2>
                    <p class="text-lg text-gray-600 mb-6">
                        Fundada en 2023, NovaSolutions nació de la visión de crear soluciones tecnológicas que transformen la manera en que las empresas operan. Nuestro equipo de expertos combina años de experiencia con un enfoque innovador para ofrecer resultados excepcionales.
                    </p>
                    <div class="grid grid-cols-2 gap-6 mb-8">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-600 mb-2">50+</div>
                            <div class="text-gray-600">Proyectos Completados</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-green-600 mb-2">100%</div>
                            <div class="text-gray-600">Clientes Satisfechos</div>
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="<?= url('/contact') ?>" class="inline-flex items-center bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                            <i class="bi bi-arrow-right mr-2"></i>Conoce Más
                        </a>
                        <a href="<?= url('/portfolio') ?>" class="inline-flex items-center bg-gray-100 text-gray-700 px-6 py-3 rounded-lg font-semibold hover:bg-gray-200 transition-colors">
                            <i class="bi bi-briefcase mr-2"></i>Ver Portfolio
                        </a>
                    </div>
                </div>
                <div class="order-1 lg:order-2" data-aos="fade-left">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=600&h=400&fit=crop&crop=faces" 
                             alt="Equipo de trabajo colaborativo" 
                             class="w-full h-80 object-cover rounded-2xl shadow-2xl">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent rounded-2xl"></div>
                        <div class="absolute bottom-6 left-6 text-white">
                            <p class="text-sm font-medium">Equipo NovaSolutions 2024</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16" data-aos="fade-down">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">
                    <i class="bi bi-star text-yellow-500 mr-3"></i>Nuestros Valores
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Los principios que guían cada decisión y acción en NovaSolutions
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mb-6 mx-auto">
                        <i class="bi bi-lightbulb text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4 text-center">Innovación</h3>
                    <p class="text-gray-600 text-center">
                        Buscamos constantemente nuevas formas de resolver problemas y mejorar procesos mediante tecnología de vanguardia.
                    </p>
                </div>

                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mb-6 mx-auto">
                        <i class="bi bi-people text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4 text-center">Colaboración</h3>
                    <p class="text-gray-600 text-center">
                        Trabajamos en equipo, tanto internamente como con nuestros clientes, creando soluciones que realmente funcionan.
                    </p>
                </div>

                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6 mx-auto">
                        <i class="bi bi-shield-check text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4 text-center">Calidad</h3>
                    <p class="text-gray-600 text-center">
                        Nos comprometemos a ofrecer soluciones de la más alta calidad, superando las expectativas de nuestros clientes.
                    </p>
                </div>

                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="400">
                    <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-red-600 rounded-2xl flex items-center justify-center mb-6 mx-auto">
                        <i class="bi bi-heart text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4 text-center">Pasión</h3>
                    <p class="text-gray-600 text-center">
                        Amamos lo que hacemos y eso se refleja en cada proyecto, cada línea de código y cada solución que entregamos.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16" data-aos="fade-down">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">
                    <i class="bi bi-person-badge text-indigo-600 mr-3"></i>Nuestro Equipo
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Conoce a los profesionales que hacen posible la excelencia en cada proyecto
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="relative mb-6">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=300&h=300&fit=crop&crop=face" 
                             alt="CEO de NovaSolutions" 
                             class="w-48 h-48 rounded-full mx-auto object-cover shadow-xl">
                        <div class="absolute inset-0 rounded-full bg-gradient-to-t from-blue-600/20 to-transparent"></div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Carlos Mendoza</h3>
                    <p class="text-blue-600 font-semibold mb-3">CEO & Fundador</p>
                    <p class="text-gray-600 text-sm">
                        Más de 15 años de experiencia en tecnología empresarial y liderazgo de equipos de desarrollo.
                    </p>
                </div>

                <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="relative mb-6">
                        <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?w=300&h=300&fit=crop&crop=face" 
                             alt="CTO de NovaSolutions" 
                             class="w-48 h-48 rounded-full mx-auto object-cover shadow-xl">
                        <div class="absolute inset-0 rounded-full bg-gradient-to-t from-green-600/20 to-transparent"></div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Ana Rodríguez</h3>
                    <p class="text-green-600 font-semibold mb-3">CTO</p>
                    <p class="text-gray-600 text-sm">
                        Especialista en arquitectura de software y tecnologías emergentes con 12 años de experiencia.
                    </p>
                </div>

                <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="relative mb-6">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=300&h=300&fit=crop&crop=face" 
                             alt="Lead Developer de NovaSolutions" 
                             class="w-48 h-48 rounded-full mx-auto object-cover shadow-xl">
                        <div class="absolute inset-0 rounded-full bg-gradient-to-t from-purple-600/20 to-transparent"></div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Miguel Torres</h3>
                    <p class="text-purple-600 font-semibold mb-3">Lead Developer</p>
                    <p class="text-gray-600 text-sm">
                        Experto en desarrollo full-stack y metodologías ágiles con más de 10 años en la industria.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission Section -->
<section class="py-20 bg-gradient-to-r from-blue-600 to-purple-600 text-white">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-4xl font-bold mb-8" data-aos="fade-down">
                <i class="bi bi-bullseye mr-3"></i>Nuestra Misión
            </h2>
            <p class="text-xl text-blue-100 mb-8" data-aos="fade-up" data-aos-delay="200">
                Transformar la manera en que las empresas utilizan la tecnología, proporcionando soluciones innovadoras, 
                escalables y confiables que impulsen el crecimiento y la eficiencia operativa.
            </p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6" data-aos="zoom-in" data-aos-delay="300">
                    <i class="bi bi-rocket text-4xl mb-4"></i>
                    <h3 class="text-lg font-bold mb-2">Innovación</h3>
                    <p class="text-blue-100 text-sm">Siempre a la vanguardia tecnológica</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6" data-aos="zoom-in" data-aos-delay="400">
                    <i class="bi bi-graph-up text-4xl mb-4"></i>
                    <h3 class="text-lg font-bold mb-2">Crecimiento</h3>
                    <p class="text-blue-100 text-sm">Impulsamos el éxito de nuestros clientes</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6" data-aos="zoom-in" data-aos-delay="500">
                    <i class="bi bi-shield-check text-4xl mb-4"></i>
                    <h3 class="text-lg font-bold mb-2">Confiabilidad</h3>
                    <p class="text-blue-100 text-sm">Soluciones robustas y seguras</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gray-900 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-6" data-aos="fade-down">
            ¿Listo para Transformar tu Negocio?
        </h2>
        <p class="text-xl text-gray-300 mb-8 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="200">
            Únete a las empresas que ya confían en NovaSolutions para llevar su tecnología al siguiente nivel.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center" data-aos="fade-up" data-aos-delay="400">
            <a href="<?= url('/contact') ?>" class="inline-flex items-center bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                <i class="bi bi-calendar-check mr-2"></i>Agendar Consulta
            </a>
            <a href="<?= url('/services') ?>" class="inline-flex items-center bg-transparent border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-gray-900 transition-all duration-300 hover:-translate-y-1">
                <i class="bi bi-arrow-right mr-2"></i>Ver Servicios
            </a>
        </div>
    </div>
</section>