<?php $this->layout('layouts/guest', ['title' => 'NovaSolutions - Soluciones Tecnológicas']) ?>

<?php $this->start('main_content') ?>
<!-- Hero Section - Full Screen Stripe Style -->
<section id="home" class="min-h-screen flex items-center justify-center relative overflow-hidden" style="background: linear-gradient(135deg, #3a7bd5 0%, #00d2ff 50%, #87ceeb 100%);">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,<svg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;><g fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;><g fill=&quot;%23ffffff&quot; fill-opacity=&quot;0.1&quot;><circle cx=&quot;30&quot; cy=&quot;30&quot; r=&quot;2&quot;/></g></svg>');"></div>
    </div>
    
    <!-- Subtle Background Elements -->
    <div class="absolute top-1/4 right-1/4 w-64 h-64 bg-cyan-200/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-1/4 left-1/4 w-48 h-48 bg-blue-200/20 rounded-full blur-2xl"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="grid lg:grid-cols-2 gap-12 items-center min-h-screen py-20">
            <!-- Hero Content -->
            <div class="text-center lg:text-left" data-aos="fade-right" data-aos-delay="100">
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold leading-tight mb-8 text-white">
                    Soluciones Tecnológicas para tu Empresa
                    <span class="block text-2xl md:text-3xl lg:text-4xl font-normal mt-4 text-white/80">
                        Edward Nova
                    </span>
                </h1>
                <p class="text-xl md:text-2xl text-white/90 mb-14 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                    Optimizamos tus procesos con las mejores herramientas tecnológicas del mercado.
                </p>
                <div class="flex flex-col sm:flex-row gap-6 justify-center lg:justify-start mt-10">
                    <a href="#contact" class="group bg-white text-[#3a7bd5] hover:bg-gray-50 px-8 py-4 rounded-full font-semibold transition-all duration-300 hover:shadow-xl hover:-translate-y-1 flex items-center justify-center">
                        <span>Empezar ahora</span>
                        <i class="bi bi-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <a href="#services" class="group border-2 border-white/30 text-white hover:bg-white/10 hover:border-white/50 px-8 py-4 rounded-full font-semibold transition-all duration-300 backdrop-blur-sm flex items-center justify-center">
                        <span>Ver soluciones</span>
                        <i class="bi bi-play-circle ml-2 group-hover:scale-110 transition-transform"></i>
                    </a>
                </div>
                
                <!-- Trust Indicators -->
                <div class="mt-12 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-8 text-white/70">
                    <div class="flex items-center">
                        <i class="bi bi-shield-check text-2xl mr-2"></i>
                        <span class="text-sm">100% Seguro</span>
                    </div>
                    <div class="flex items-center">
                        <i class="bi bi-clock text-2xl mr-2"></i>
                        <span class="text-sm">Soporte 24/7</span>
                    </div>
                    <div class="flex items-center">
                        <i class="bi bi-award text-2xl mr-2"></i>
                        <span class="text-sm">Certificado</span>
                    </div>
                </div>
            </div>
            
            <!-- Hero Visual -->
            <div class="relative" data-aos="fade-left" data-aos-delay="200">
                <!-- Main Visual Container -->
                <div class="relative group">
                    <!-- Background Glow -->
                    <div class="absolute inset-0 bg-gradient-to-r from-cyan-400/20 to-blue-400/20 rounded-3xl blur-3xl scale-110 group-hover:scale-125 transition-transform duration-700"></div>
                    
                    <!-- Main Card -->
                    <div class="relative bg-white/10 backdrop-blur-lg rounded-3xl p-8 border border-white/20 shadow-2xl">
                        <!-- Dashboard Mockup -->
                        <div class="bg-white rounded-2xl p-6 shadow-xl">
                            <!-- Header -->
                            <div class="flex items-center justify-between mb-6">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-lg"></div>
                                    <span class="font-semibold text-gray-800">NovaSolutions</span>
                                </div>
                                <div class="flex space-x-2">
                                    <div class="w-3 h-3 bg-red-400 rounded-full"></div>
                                    <div class="w-3 h-3 bg-yellow-400 rounded-full"></div>
                                    <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                                </div>
                            </div>
                            
                            <!-- Dashboard Content -->
                            <div class="space-y-4">
                                <!-- Stats Row -->
                                <div class="grid grid-cols-3 gap-4">
                                    <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg p-3">
                                        <div class="text-2xl font-bold text-blue-600">98%</div>
                                        <div class="text-xs text-blue-500">Uptime</div>
                                    </div>
                                    <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-lg p-3">
                                        <div class="text-2xl font-bold text-green-600">500+</div>
                                        <div class="text-xs text-green-500">Clientes</div>
                                    </div>
                                    <div class="bg-gradient-to-r from-purple-50 to-purple-100 rounded-lg p-3">
                                        <div class="text-2xl font-bold text-purple-600">24/7</div>
                                        <div class="text-xs text-purple-500">Soporte</div>
                                    </div>
                                </div>
                                
                                <!-- Chart Area -->
                                <div class="bg-gray-50 rounded-lg p-4 h-24 flex items-end space-x-2">
                                    <div class="bg-blue-400 rounded-t w-4 h-16"></div>
                                    <div class="bg-green-400 rounded-t w-4 h-12"></div>
                                    <div class="bg-purple-400 rounded-t w-4 h-20"></div>
                                    <div class="bg-yellow-400 rounded-t w-4 h-8"></div>
                                    <div class="bg-red-400 rounded-t w-4 h-14"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</section>

<!-- Features Section - Full Screen Stripe Style -->
<section id="services" class="min-h-screen flex items-center bg-white relative overflow-hidden">
    <!-- Subtle Background Elements -->
    <div class="absolute inset-0">
        <!-- Large floating circles -->
        <div class="absolute top-20 left-10 w-64 h-64 bg-gradient-to-br from-blue-100/30 to-cyan-100/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-80 h-80 bg-gradient-to-tl from-indigo-100/25 to-purple-100/15 rounded-full blur-3xl"></div>
        
        <!-- Geometric shapes -->
        <div class="absolute top-1/3 right-1/4 w-32 h-32 bg-gradient-to-br from-blue-200/20 to-transparent rotate-45 rounded-lg"></div>
        <div class="absolute bottom-1/3 left-1/4 w-24 h-24 bg-gradient-to-tr from-cyan-200/20 to-transparent rotate-12 rounded-full"></div>
        
        <!-- Subtle grid pattern -->
        <div class="absolute inset-0 opacity-[0.02]" style="background-image: linear-gradient(rgba(59, 130, 246, 0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(59, 130, 246, 0.1) 1px, transparent 1px); background-size: 50px 50px;"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center min-h-screen py-20">
            <!-- Content -->
            <div class="text-center lg:text-left" data-aos="fade-right">
                <div class="inline-flex items-center px-4 py-2 bg-blue-50 text-blue-600 rounded-full text-sm font-medium mb-6">
                    <i class="bi bi-lightning-charge mr-2"></i>
                    Nuestras Soluciones
                </div>
                <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-8 leading-tight">
                    Tecnología que
                    <span class="text-blue-600">
                        impulsa
                    </span>
                    tu crecimiento
                </h2>
                <p class="text-xl text-gray-600 mb-10 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                    Ofrecemos soluciones tecnológicas integrales diseñadas para optimizar procesos, 
                    mejorar la eficiencia y acelerar el crecimiento de tu empresa.
                </p>

                <!-- Feature List -->
                <div class="space-y-8 mb-10 mt-10">
                    <div class="flex items-start" data-aos="fade-up" data-aos-delay="100">
                        <div>
                            <h4 class="font-bold text-gray-900 text-xl mb-3">Implementación rápida</h4>
                            <p class="text-gray-600 text-lg leading-relaxed">Despliegue en menos de 30 días con soporte completo y acompañamiento personalizado</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start" data-aos="fade-up" data-aos-delay="200">
                        <div>
                            <h4 class="font-bold text-gray-900 text-xl mb-3">Seguridad garantizada</h4>
                            <p class="text-gray-600 text-lg leading-relaxed">Protección de datos con los más altos estándares de la industria y certificaciones internacionales</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start" data-aos="fade-up" data-aos-delay="300">
                        <div>
                            <h4 class="font-bold text-gray-900 text-xl mb-3">Escalabilidad infinita</h4>
                            <p class="text-gray-600 text-lg leading-relaxed">Crece sin límites con nuestra infraestructura cloud de última generación</p>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-10">
                    <a href="#contact" class="group inline-flex items-center bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-4 rounded-full font-semibold hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <span>Conoce todas nuestras soluciones</span>
                        <i class="bi bi-arrow-right ml-3 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>
            
            <!-- Features Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6" data-aos="fade-left">
                <!-- Feature Card 1 -->
                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i class="bi bi-cloud-arrow-up text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Soluciones Cloud</h3>
                    <p class="text-gray-600 mb-4">Infraestructura cloud escalable y segura para tu negocio</p>
                    <a href="#" class="text-blue-600 font-medium inline-flex items-center hover:text-blue-700">
                        Saber más <i class="bi bi-arrow-right ml-1 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
                
                <!-- Feature Card 2 -->
                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-green-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i class="bi bi-shield-check text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Ciberseguridad</h3>
                    <p class="text-gray-600 mb-4">Protección avanzada para tus datos y sistemas</p>
                    <a href="#" class="text-green-600 font-medium inline-flex items-center hover:text-green-700">
                        Saber más <i class="bi bi-arrow-right ml-1 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
                
                <!-- Feature Card 3 -->
                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i class="bi bi-headset text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Soporte 24/7</h3>
                    <p class="text-gray-600 mb-4">Asistencia técnica especializada siempre disponible</p>
                    <a href="#" class="text-purple-600 font-medium inline-flex items-center hover:text-purple-700">
                        Saber más <i class="bi bi-arrow-right ml-1 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
                
                <!-- Feature Card 4 -->
                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-r from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i class="bi bi-gear text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Automatización</h3>
                    <p class="text-gray-600 mb-4">Optimiza procesos con inteligencia artificial</p>
                    <a href="#" class="text-orange-600 font-medium inline-flex items-center hover:text-orange-700">
                        Saber más <i class="bi bi-arrow-right ml-1 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section - Full Screen Stripe Style -->
<section id="about" class="min-h-screen flex items-center bg-gray-50 relative overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full -translate-y-48 translate-x-48 opacity-50"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 bg-gradient-to-tr from-green-100 to-blue-100 rounded-full translate-y-40 -translate-x-40 opacity-50"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center min-h-screen py-20">
            <!-- Content -->
            <div class="text-center lg:text-left" data-aos="fade-right">
                <div class="inline-flex items-center px-4 py-2 bg-green-50 text-green-600 rounded-full text-sm font-medium mb-6">
                    <i class="bi bi-heart-fill mr-2"></i>
                    Nuestra Historia
                </div>
                <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-8 leading-tight">
                    Más de una década
                    <span class="text-green-600">
                        innovando
                    </span>
                    en tecnología
                </h2>
                <p class="text-xl text-gray-600 mb-10 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                    Desde 2010, hemos sido pioneros en transformar empresas a través de soluciones 
                    tecnológicas innovadoras y un enfoque centrado en el cliente.
                </p>
                
                <!-- Stats -->
                <div class="grid grid-cols-2 gap-8 mb-10">
                    <div class="text-center lg:text-left" data-aos="fade-up" data-aos-delay="100">
                        <div class="text-4xl font-bold text-green-600 mb-2">500+</div>
                        <div class="text-gray-600">Proyectos Exitosos</div>
                    </div>
                    <div class="text-center lg:text-left" data-aos="fade-up" data-aos-delay="200">
                        <div class="text-4xl font-bold text-blue-600 mb-2">98%</div>
                        <div class="text-gray-600">Satisfacción Cliente</div>
                    </div>
                    <div class="text-center lg:text-left" data-aos="fade-up" data-aos-delay="300">
                        <div class="text-4xl font-bold text-purple-600 mb-2">24/7</div>
                        <div class="text-gray-600">Soporte Técnico</div>
                    </div>
                    <div class="text-center lg:text-left" data-aos="fade-up" data-aos-delay="400">
                        <div class="text-4xl font-bold text-orange-600 mb-2">10+</div>
                        <div class="text-gray-600">Años de Experiencia</div>
                    </div>
                </div>
                
                <a href="#contact" class="group inline-flex items-center text-green-600 font-semibold hover:text-green-700 transition-colors">
                    <span>Conoce nuestro equipo</span>
                    <i class="bi bi-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>
            
            <!-- Visual Content -->
            <div class="relative" data-aos="fade-left">
                <!-- Main Image Container -->
                <div class="relative group">
                    <!-- Background Glow -->
                    <div class="absolute inset-0 bg-gradient-to-r from-green-400/20 to-blue-400/20 rounded-3xl blur-3xl scale-110 group-hover:scale-125 transition-transform duration-700"></div>
                    
                    <!-- Main Image -->
                    <div class="relative bg-white rounded-3xl p-8 shadow-2xl border border-gray-100">
                        <img src="<?= $this->asset('img/01.png') ?>" alt="Equipo NovaSolutions" class="w-full h-auto rounded-2xl shadow-lg">
                        
                        <!-- Floating Cards -->
                        <div class="absolute -top-4 -right-4 bg-white rounded-2xl p-4 shadow-xl border border-gray-100" data-aos="fade-down" data-aos-delay="300">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-green-600 rounded-xl flex items-center justify-center">
                                    <i class="bi bi-trophy text-white text-xl"></i>
                                </div>
                                <div>
                                    <div class="text-2xl font-bold text-gray-900">#1</div>
                                    <div class="text-sm text-gray-600">En Innovación</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="absolute -bottom-4 -left-4 bg-white rounded-2xl p-4 shadow-xl border border-gray-100" data-aos="fade-up" data-aos-delay="400">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                                    <i class="bi bi-people text-white text-xl"></i>
                                </div>
                                <div>
                                    <div class="text-2xl font-bold text-gray-900">50+</div>
                                    <div class="text-sm text-gray-600">Especialistas</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Floating Elements -->
                <div class="absolute top-1/4 -left-8 w-16 h-16 bg-gradient-to-r from-green-400 to-green-500 rounded-full opacity-80 animate-float-slow"></div>
                <div class="absolute bottom-1/4 -right-8 w-12 h-12 bg-gradient-to-r from-blue-400 to-blue-500 rounded-full opacity-80 animate-float-medium"></div>
                <div class="absolute top-1/2 -right-12 w-8 h-8 bg-gradient-to-r from-purple-400 to-purple-500 rounded-full opacity-80 animate-float-fast"></div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section - Full Screen Stripe Style -->
<section id="testimonials" class="min-h-screen flex items-center bg-white relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,<svg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;><g fill=&quot;%23667eea&quot; fill-opacity=&quot;0.1&quot;><circle cx=&quot;30&quot; cy=&quot;30&quot; r=&quot;3&quot;/></g></svg>');"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="min-h-screen py-20">
            <!-- Header -->
            <div class="text-center mb-20" data-aos="fade-up">
                <div class="inline-flex items-center px-4 py-2 bg-yellow-50 text-yellow-600 rounded-full text-sm font-medium mb-6">
                    <i class="bi bi-quote mr-2"></i>
                    Testimonios
                </div>
                <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-8 leading-tight">
                    Lo que dicen nuestros
                    <span class="text-yellow-600">
                        clientes
                    </span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Miles de empresas confían en nosotros para transformar sus operaciones tecnológicas
                </p>
            </div>
            
            <!-- Testimonials Grid -->
            <div class="grid lg:grid-cols-3 gap-8 mb-16">
                <!-- Testimonial 1 -->
                <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100" data-aos="fade-up" data-aos-delay="100">
                    <!-- Quote Icon -->
                    <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i class="bi bi-quote text-white text-2xl"></i>
                    </div>
                    
                    <!-- Content -->
                    <blockquote class="text-gray-700 text-lg mb-6 leading-relaxed">
                        "NovaSolutions transformó por completo nuestra infraestructura IT. Ahora tenemos procesos más eficientes y seguros que nunca."
                    </blockquote>
                    
                    <!-- Author -->
                    <div class="flex items-center">
                        <div class="w-14 h-14 rounded-full overflow-hidden mr-4">
                            <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&h=100&q=80" 
                                 alt="Carlos Rodríguez" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Carlos Rodríguez</h4>
                            <p class="text-blue-600 text-sm">Director de Tecnología</p>
                            <div class="flex mt-1 text-yellow-400">
                                <i class="bi bi-star-fill text-sm"></i>
                                <i class="bi bi-star-fill text-sm ml-1"></i>
                                <i class="bi bi-star-fill text-sm ml-1"></i>
                                <i class="bi bi-star-fill text-sm ml-1"></i>
                                <i class="bi bi-star-fill text-sm ml-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Testimonial 2 -->
                <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100" data-aos="fade-up" data-aos-delay="200">
                    <!-- Quote Icon -->
                    <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-green-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i class="bi bi-quote text-white text-2xl"></i>
                    </div>
                    
                    <!-- Content -->
                    <blockquote class="text-gray-700 text-lg mb-6 leading-relaxed">
                        "El soporte técnico es excepcional. Resuelven cualquier problema en minutos y siempre están disponibles cuando los necesitamos."
                    </blockquote>
                    
                    <!-- Author -->
                    <div class="flex items-center">
                        <div class="w-14 h-14 rounded-full overflow-hidden mr-4">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&h=100&q=80" 
                                 alt="María González" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">María González</h4>
                            <p class="text-green-600 text-sm">Gerente de Operaciones</p>
                            <div class="flex mt-1 text-yellow-400">
                                <i class="bi bi-star-fill text-sm"></i>
                                <i class="bi bi-star-fill text-sm ml-1"></i>
                                <i class="bi bi-star-fill text-sm ml-1"></i>
                                <i class="bi bi-star-fill text-sm ml-1"></i>
                                <i class="bi bi-star-half text-sm ml-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Testimonial 3 -->
                <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100" data-aos="fade-up" data-aos-delay="300">
                    <!-- Quote Icon -->
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i class="bi bi-quote text-white text-2xl"></i>
                    </div>
                    
                    <!-- Content -->
                    <blockquote class="text-gray-700 text-lg mb-6 leading-relaxed">
                        "Implementaron un sistema de gestión que ha mejorado nuestra productividad en un 40%. ¡Increíble el impacto en nuestro negocio!"
                    </blockquote>
                    
                    <!-- Author -->
                    <div class="flex items-center">
                        <div class="w-14 h-14 rounded-full overflow-hidden mr-4">
                            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&h=100&q=80" 
                                 alt="Javier López" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Javier López</h4>
                            <p class="text-purple-600 text-sm">CEO</p>
                            <div class="flex mt-1 text-yellow-400">
                                <i class="bi bi-star-fill text-sm"></i>
                                <i class="bi bi-star-fill text-sm ml-1"></i>
                                <i class="bi bi-star-fill text-sm ml-1"></i>
                                <i class="bi bi-star-fill text-sm ml-1"></i>
                                <i class="bi bi-star-fill text-sm ml-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Trust Indicators -->
            <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                <div class="inline-flex items-center space-x-8 bg-gray-50 rounded-2xl px-8 py-6">
                    <div class="flex items-center">
                        <i class="bi bi-award text-2xl text-yellow-500 mr-2"></i>
                        <span class="text-gray-700 font-medium">Certificado ISO 27001</span>
                    </div>
                    <div class="w-px h-8 bg-gray-300"></div>
                    <div class="flex items-center">
                        <i class="bi bi-shield-check text-2xl text-green-500 mr-2"></i>
                        <span class="text-gray-700 font-medium">100% Seguro</span>
                    </div>
                    <div class="w-px h-8 bg-gray-300"></div>
                    <div class="flex items-center">
                        <i class="bi bi-people text-2xl text-blue-500 mr-2"></i>
                        <span class="text-gray-700 font-medium">500+ Clientes</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section - Full Screen Stripe Style -->
<section id="contact" class="min-h-screen flex items-center justify-center relative overflow-hidden" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <!-- Background Elements -->
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-white/5 rounded-full blur-2xl"></div>
    </div>
    
    <!-- Floating Elements -->
    <div class="absolute top-20 left-20 w-32 h-32 rounded-full bg-white/5 backdrop-blur-sm animate-float-slow"></div>
    <div class="absolute bottom-32 right-20 w-20 h-20 rounded-full bg-white/10 backdrop-blur-sm animate-float-medium"></div>
    <div class="absolute top-1/2 right-1/4 w-16 h-16 rounded-full bg-white/8 backdrop-blur-sm animate-float-fast"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center max-w-4xl mx-auto">
            <!-- Badge -->
            <div class="inline-flex items-center px-6 py-3 bg-white/10 backdrop-blur-sm text-white rounded-full text-sm font-medium mb-8" data-aos="fade-up">
                <i class="bi bi-rocket-takeoff mr-2"></i>
                ¡Comienza tu transformación digital hoy!
            </div>
            
            <!-- Main Heading -->
            <h2 class="text-5xl md:text-6xl lg:text-7xl font-bold mb-8 leading-tight text-white" data-aos="fade-up" data-aos-delay="100">
                ¿Listo para
                <span class="text-yellow-300">
                    transformar
                </span>
                tu empresa?
            </h2>
            
            <!-- Subtitle -->
            <p class="text-xl md:text-2xl text-white/90 mb-12 leading-relaxed max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="200">
                Únete a más de 500 empresas que ya han revolucionado sus operaciones con nuestras soluciones tecnológicas de vanguardia.
            </p>
            
            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-6 justify-center mb-16" data-aos="fade-up" data-aos-delay="300">
                <a href="#contact-form" class="group bg-white text-[#3a7bd5] hover:bg-gray-50 px-8 py-4 rounded-full font-semibold transition-all duration-300 hover:shadow-xl hover:-translate-y-1 flex items-center justify-center">
                    <span>Empezar ahora</span>
                    <i class="bi bi-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                </a>
                <a href="#services" class="group border-2 border-white/30 text-white hover:bg-white/10 hover:border-white/50 px-8 py-4 rounded-full font-semibold transition-all duration-300 backdrop-blur-sm flex items-center justify-center">
                    <span>Ver soluciones</span>
                    <i class="bi bi-play-circle ml-2 group-hover:scale-110 transition-transform"></i>
                </a>
            </div>
            
            <!-- Trust Indicators -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="400">
                <div class="flex items-center justify-center space-x-3 text-white/80">
                    <i class="bi bi-clock text-2xl"></i>
                    <span class="text-sm">Respuesta en 24h</span>
                </div>
                <div class="flex items-center justify-center space-x-3 text-white/80">
                    <i class="bi bi-shield-check text-2xl"></i>
                    <span class="text-sm">100% Confidencial</span>
                </div>
                <div class="flex items-center justify-center space-x-3 text-white/80">
                    <i class="bi bi-award text-2xl"></i>
                    <span class="text-sm">Garantía de calidad</span>
                </div>
            </div>
        </div>
    </div>
    

</section>

<!-- Stats Section - Enhanced -->
<section class="py-20 bg-gray-50 relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,<svg width=&quot;40&quot; height=&quot;40&quot; viewBox=&quot;0 0 40 40&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;><g fill=&quot;%23667eea&quot; fill-opacity=&quot;0.1&quot;><circle cx=&quot;20&quot; cy=&quot;20&quot; r=&quot;2&quot;/></g></svg>');"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16" data-aos="fade-up">
            <h3 class="text-3xl font-bold text-gray-900 mb-4">Números que hablan por sí solos</h3>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">Más de una década de experiencia respaldada por resultados excepcionales</p>
        </div>
        
        <div class="grid md:grid-cols-4 gap-8">
            <!-- Stat 1 -->
            <div class="group text-center p-8 bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                    <i class="bi bi-calendar-check text-white text-2xl"></i>
                </div>
                <div class="text-4xl font-bold text-gray-900 mb-2">10+</div>
                <p class="text-gray-600 font-medium">Años de Experiencia</p>
            </div>
            
            <!-- Stat 2 -->
            <div class="group text-center p-8 bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="200">
                <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-green-600 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                    <i class="bi bi-people text-white text-2xl"></i>
                </div>
                <div class="text-4xl font-bold text-gray-900 mb-2">500+</div>
                <p class="text-gray-600 font-medium">Clientes Satisfechos</p>
            </div>
            
            <!-- Stat 3 -->
            <div class="group text-center p-8 bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="300">
                <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                    <i class="bi bi-check-circle text-white text-2xl"></i>
                </div>
                <div class="text-4xl font-bold text-gray-900 mb-2">500+</div>
                <p class="text-gray-600 font-medium">Proyectos Completados</p>
            </div>
            
            <!-- Stat 4 -->
            <div class="group text-center p-8 bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="400">
                <div class="w-16 h-16 bg-gradient-to-r from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                    <i class="bi bi-headset text-white text-2xl"></i>
                </div>
                <div class="text-4xl font-bold text-gray-900 mb-2">24/7</div>
                <p class="text-gray-600 font-medium">Soporte Técnico</p>
            </div>
        </div>
    </div>
</section>

<!-- Clients Section - Enhanced -->
<section class="py-20 bg-white relative overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 via-purple-500 to-green-500"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16" data-aos="fade-up">
            <h3 class="text-3xl font-bold text-gray-900 mb-4">Tecnologías que dominamos</h3>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">Utilizamos las mejores herramientas y frameworks del mercado para crear soluciones de vanguardia</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-5 gap-8">
            <!-- Tech 1 -->
            <div class="group flex flex-col items-center p-6 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 flex items-center justify-center mb-4 opacity-60 group-hover:opacity-100 transition-all duration-300 group-hover:scale-110">
                    <img src="https://www.vectorlogo.zone/logos/flutterio/flutterio-icon.svg" alt="Flutter" class="h-10 w-auto">
                </div>
                <span class="text-sm text-gray-600 font-medium group-hover:text-gray-900 transition-colors">Flutter</span>
            </div>
            
            <!-- Tech 2 -->
            <div class="group flex flex-col items-center p-6 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="200">
                <div class="w-16 h-16 flex items-center justify-center mb-4 opacity-60 group-hover:opacity-100 transition-all duration-300 group-hover:scale-110">
                    <img src="https://www.vectorlogo.zone/logos/laravel/laravel-icon.svg" alt="Laravel" class="h-10 w-auto">
                </div>
                <span class="text-sm text-gray-600 font-medium group-hover:text-gray-900 transition-colors">Laravel</span>
            </div>
            
            <!-- Tech 3 -->
            <div class="group flex flex-col items-center p-6 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="300">
                <div class="w-16 h-16 flex items-center justify-center mb-4 opacity-60 group-hover:opacity-100 transition-all duration-300 group-hover:scale-110">
                    <img src="https://www.vectorlogo.zone/logos/reactjs/reactjs-icon.svg" alt="React" class="h-10 w-auto">
                </div>
                <span class="text-sm text-gray-600 font-medium group-hover:text-gray-900 transition-colors">React</span>
            </div>
            
            <!-- Tech 4 -->
            <div class="group flex flex-col items-center p-6 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="400">
                <div class="w-16 h-16 flex items-center justify-center mb-4 opacity-60 group-hover:opacity-100 transition-all duration-300 group-hover:scale-110">
                    <img src="https://www.vectorlogo.zone/logos/wordpress/wordpress-icon.svg" alt="WordPress" class="h-10 w-auto">
                </div>
                <span class="text-sm text-gray-600 font-medium group-hover:text-gray-900 transition-colors">WordPress</span>
            </div>
            
            <!-- Tech 5 -->
            <div class="group flex flex-col items-center p-6 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="500">
                <div class="w-16 h-16 flex items-center justify-center mb-4 opacity-60 group-hover:opacity-100 transition-all duration-300 group-hover:scale-110">
                    <img src="https://www.vectorlogo.zone/logos/amazon_aws/amazon_aws-icon.svg" alt="AWS" class="h-10 w-auto">
                </div>
                <span class="text-sm text-gray-600 font-medium group-hover:text-gray-900 transition-colors">AWS</span>
            </div>
        </div>
        
        <!-- Additional Technologies -->
        <div class="mt-12 text-center" data-aos="fade-up" data-aos-delay="600">
            <p class="text-gray-600 mb-6">Y muchas más tecnologías de vanguardia</p>
            <div class="flex flex-wrap justify-center gap-4">
                <span class="px-4 py-2 bg-blue-100 text-blue-600 rounded-full text-sm font-medium">Node.js</span>
                <span class="px-4 py-2 bg-green-100 text-green-600 rounded-full text-sm font-medium">Python</span>
                <span class="px-4 py-2 bg-purple-100 text-purple-600 rounded-full text-sm font-medium">Vue.js</span>
                <span class="px-4 py-2 bg-orange-100 text-orange-600 rounded-full text-sm font-medium">Docker</span>
                <span class="px-4 py-2 bg-red-100 text-red-600 rounded-full text-sm font-medium">Kubernetes</span>
                <span class="px-4 py-2 bg-indigo-100 text-indigo-600 rounded-full text-sm font-medium">MongoDB</span>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form Section -->
<section id="contact-form" class="py-20 bg-gray-50">
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="md:flex">
                <!-- Contact Info -->
                <div class="md:w-2/5 bg-gradient-primary text-white p-8">
                    <h3 class="text-2xl font-bold mb-6">Información de Contacto</h3>
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 mt-1">
                                <i class="bi bi-geo-alt-fill text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h4 class="font-semibold">Dirección</h4>
                                <p class="text-white/90">Av. Principal #123, Santo Domingo, R.D.</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="bi bi-telephone-fill text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h4 class="font-semibold">Teléfono</h4>
                                <p class="text-white/90">(809) 873-4531</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="bi bi-envelope-fill text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h4 class="font-semibold">Correo Electrónico</h4>
                                <p class="text-white/90">info@novasolutions.com</p>
                            </div>
                        </div>
                        <div class="pt-4">
                            <h4 class="font-semibold mb-3">Síguenos</h4>
                            <div class="flex space-x-4">
                                <a href="#" class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30 transition-colors">
                                    <i class="bi bi-facebook"></i>
                                </a>
                                <a href="#" class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30 transition-colors">
                                    <i class="bi bi-twitter"></i>
                                </a>
                                <a href="#" class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30 transition-colors">
                                    <i class="bi bi-linkedin"></i>
                                </a>
                                <a href="#" class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30 transition-colors">
                                    <i class="bi bi-instagram"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Form -->
                <div class="md:w-3/5 p-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Envíanos un Mensaje</h3>
                    <form action="#" method="POST" class="space-y-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nombre Completo</label>
                                <input type="text" id="name" name="name" required 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Correo Electrónico</label>
                                <input type="email" id="email" name="email" required 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                            </div>
                        </div>
                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Asunto</label>
                            <input type="text" id="subject" name="subject" required 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Mensaje</label>
                            <textarea id="message" name="message" rows="4" required 
                                     class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-primary text-white py-3 px-6 rounded-lg font-semibold hover:bg-opacity-90 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                            Enviar Mensaje
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $this->stop() ?>

<?php $this->start('styles') ?>
<!-- Estilos específicos de la página home -->
<style>
    .animate-float-slow {
        animation: float 6s ease-in-out infinite;
    }
    .animate-float-medium {
        animation: float 4s ease-in-out infinite;
    }
    .animate-float-fast {
        animation: float 2s ease-in-out infinite;
    }
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
</style>
<?php $this->stop() ?>

<?php $this->start('scripts') ?>
<!-- Scripts específicos de la página home -->
<script>
    // Smooth scrolling para enlaces internos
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
</script>
<?php $this->stop() ?>
