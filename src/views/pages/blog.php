<?php $this->layout('layouts/guest', ['title' => 'Blog - NovaSolutions']); ?>

<?php $this->start('styles'); ?>
<style>
    .blog-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #87ceeb 100%);
    }
    
    .blog-card {
        transition: all 0.3s ease;
        border: 1px solid #e5e7eb;
    }
    
    .blog-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    .blog-meta {
        color: #6b7280;
        font-size: 0.875rem;
    }
    
    .blog-excerpt {
        color: #4b5563;
        line-height: 1.6;
    }
    
    .category-tag {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .sidebar-widget {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 0.75rem;
        padding: 1.5rem;
    }
    
    .search-box {
        background: rgba(255, 255, 255, 0.9);
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 0.75rem;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
        padding: 1rem 3rem 1rem 3rem;
    }
    
    .search-box:focus {
        border-color: rgba(59, 130, 246, 0.5);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        background: rgba(255, 255, 255, 0.95);
        outline: none;
    }
    
    .search-box::placeholder {
        color: #6b7280;
        font-weight: 500;
    }
    
    .search-button {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 50%, #1e40af 100%);
        color: white;
        border-radius: 0.75rem;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        min-width: fit-content;
        font-weight: 600;
        box-shadow: 0 2px 4px rgba(59, 130, 246, 0.3);
        padding: 1rem 1rem;
        height: auto;
    }
    
    .search-button:hover {
        transform: scale(1.02);
        box-shadow: 0 6px 16px rgba(59, 130, 246, 0.4);
        background: linear-gradient(135deg, #2563eb 0%, #1e3a8a 50%, #1e40af 100%);
    }
    
    .search-button:active {
        transform: scale(0.98);
    }
    
    .search-button:focus {
        outline: none;
        ring: 2px;
        ring-color: rgba(255, 255, 255, 0.3);
    }
</style>
<?php $this->stop(); ?>
 
<!-- Hero Section -->
<section class="blog-gradient pt-32 pb-20">
    <div class="container mx-auto px-4">
        <div class="text-center text-white" data-aos="fade-up">
            <h1 class="text-4xl md:text-6xl font-bold mb-6" data-aos="fade-down" data-aos-delay="100">Blog de NovaSolutions</h1>
            <p class="text-xl md:text-2xl mb-8 opacity-90" data-aos="fade-up" data-aos-delay="200">Descubre las últimas tendencias en tecnología, desarrollo y innovación</p>
            
            <!-- Search Box -->
            <div class="max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="200">
                <form class="flex items-center">
                    <label for="blog-search" class="sr-only">Buscar</label>
                    <div class="relative w-full">
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                            <i class="bi bi-search text-gray-500 text-lg"></i>
                        </div>
                        <input type="text" 
                               id="blog-search"
                               placeholder="Buscar artículos..." 
                               class="search-box w-full text-gray-800 text-lg rounded-xl">
                    </div>
                    <button type="submit" 
                            class="search-button ms-2 px-4 rounded-xl font-medium flex items-center justify-center">
                        <i class="bi bi-search text-lg mr-2"></i>
                        <span class="hidden sm:inline">Buscar</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            <!-- Blog Posts -->
            <div class="lg:col-span-2">
                
                <!-- Featured Post -->
                <article class="blog-card bg-white rounded-xl p-8 mb-12 shadow-sm" data-aos="fade-up">
                    <!-- Featured Image -->
                    <div class="mb-6">
                        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2015&q=80" 
                             alt="El Futuro del Desarrollo Web: Tendencias para 2025" 
                             class="w-full h-64 object-cover rounded-lg shadow-md">
                    </div>
                    
                    <div class="flex items-center mb-4">
                        <span class="category-tag">Tecnología</span>
                        <span class="ml-4 blog-meta">
                            <i class="bi bi-calendar3 mr-1"></i>
                            15 de Diciembre, 2024
                        </span>
                    </div>
                    
                    <h2 class="text-3xl font-bold text-gray-800 mb-4">
                        <a href="#" class="hover:text-primary transition-colors">
                            El Futuro del Desarrollo Web: Tendencias para 2025
                        </a>
                    </h2>
                    
                    <p class="blog-excerpt mb-6">
                        Explora las últimas tendencias en desarrollo web que definirán el año 2025. 
                        Desde frameworks modernos hasta nuevas tecnologías que están revolucionando 
                        la forma en que construimos aplicaciones web.
                    </p>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="https://ui-avatars.com/api/?name=Admin+Sistema&background=667eea&color=fff&size=40&rounded=true" 
                                 alt="Admin Sistema" 
                                 class="w-10 h-10 rounded-full mr-3 border-2 border-white shadow-sm">
                            <div>
                                <p class="font-medium text-gray-800">Admin Sistema</p>
                                <p class="text-sm text-gray-500">Administrador</p>
                            </div>
                        </div>
                        <a href="#" class="text-primary hover:text-primary-dark font-medium flex items-center">
                            Leer más <i class="bi bi-arrow-right ml-1"></i>
                        </a>
                    </div>
                </article>
                
                <!-- Posts Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    <!-- Post 1 -->
                    <article class="blog-card bg-white rounded-xl p-6 shadow-sm" data-aos="fade-up" data-aos-delay="100">
                        <!-- Post Image -->
                        <div class="mb-4">
                            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                                 alt="Optimización de Performance en Aplicaciones Web" 
                                 class="w-full h-48 object-cover rounded-lg shadow-sm">
                        </div>
                        
                        <div class="flex items-center mb-3">
                            <span class="category-tag" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">Desarrollo</span>
                            <span class="ml-3 blog-meta">
                                <i class="bi bi-calendar3 mr-1"></i>
                                12 de Diciembre, 2024
                            </span>
                        </div>
                        
                        <h3 class="text-xl font-bold text-gray-800 mb-3">
                            <a href="#" class="hover:text-primary transition-colors">
                                Optimización de Performance en Aplicaciones Web
                            </a>
                        </h3>
                        
                        <p class="blog-excerpt mb-4 text-sm">
                            Descubre las mejores prácticas para optimizar el rendimiento de tus aplicaciones web 
                            y mejorar la experiencia del usuario.
                        </p>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <img src="https://ui-avatars.com/api/?name=Luisa+Martinez&background=f093fb&color=fff&size=32&rounded=true" 
                                     alt="Luisa Martinez" 
                                     class="w-8 h-8 rounded-full mr-2 border border-white shadow-sm">
                                <span class="text-sm font-medium text-gray-700">Luisa Martinez</span>
                            </div>
                            <span class="text-xs blog-meta">
                                <i class="bi bi-eye mr-1"></i> 1.2k
                            </span>
                        </div>
                    </article>
                    
                    <!-- Post 2 -->
                    <article class="blog-card bg-white rounded-xl p-6 shadow-sm" data-aos="fade-up" data-aos-delay="200">
                        <!-- Post Image -->
                        <div class="mb-4">
                            <img src="https://images.unsplash.com/photo-1558655146-d09347e92766?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1964&q=80" 
                                 alt="Principios de UX/UI para Aplicaciones Modernas" 
                                 class="w-full h-48 object-cover rounded-lg shadow-sm">
                        </div>
                        
                        <div class="flex items-center mb-3">
                            <span class="category-tag" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">Diseño</span>
                            <span class="ml-3 blog-meta">
                                <i class="bi bi-calendar3 mr-1"></i>
                                10 de Diciembre, 2024
                            </span>
                        </div>
                        
                        <h3 class="text-xl font-bold text-gray-800 mb-3">
                            <a href="#" class="hover:text-primary transition-colors">
                                Principios de UX/UI para Aplicaciones Modernas
                            </a>
                        </h3>
                        
                        <p class="blog-excerpt mb-4 text-sm">
                            Los fundamentos del diseño de experiencia de usuario que todo desarrollador 
                            y diseñador debe conocer para crear productos exitosos.
                        </p>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <img src="https://ui-avatars.com/api/?name=Evelyn+Lopez&background=4facfe&color=fff&size=32&rounded=true" 
                                     alt="Evelyn Lopez" 
                                     class="w-8 h-8 rounded-full mr-2 border border-white shadow-sm">
                                <span class="text-sm font-medium text-gray-700">Evelyn Lopez</span>
                            </div>
                            <span class="text-xs blog-meta">
                                <i class="bi bi-eye mr-1"></i> 856
                            </span>
                        </div>
                    </article>
                    
                    <!-- Post 3 -->
                    <article class="blog-card bg-white rounded-xl p-6 shadow-sm" data-aos="fade-up" data-aos-delay="300">
                        <!-- Post Image -->
                        <div class="mb-4">
                            <img src="https://images.unsplash.com/photo-1677442136019-21780ecad995?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                                 alt="Inteligencia Artificial en el Desarrollo de Software" 
                                 class="w-full h-48 object-cover rounded-lg shadow-sm">
                        </div>
                        
                        <div class="flex items-center mb-3">
                            <span class="category-tag" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">Innovación</span>
                            <span class="ml-3 blog-meta">
                                <i class="bi bi-calendar3 mr-1"></i>
                                8 de Diciembre, 2024
                            </span>
                        </div>
                        
                        <h3 class="text-xl font-bold text-gray-800 mb-3">
                            <a href="#" class="hover:text-primary transition-colors">
                                Inteligencia Artificial en el Desarrollo de Software
                            </a>
                        </h3>
                        
                        <p class="blog-excerpt mb-4 text-sm">
                            Cómo la IA está transformando el desarrollo de software y las herramientas 
                            que están cambiando la industria.
                        </p>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <img src="https://ui-avatars.com/api/?name=Johan+Perez&background=43e97b&color=fff&size=32&rounded=true" 
                                     alt="Johan Perez" 
                                     class="w-8 h-8 rounded-full mr-2 border border-white shadow-sm">
                                <span class="text-sm font-medium text-gray-700">Johan Perez</span>
                            </div>
                            <span class="text-xs blog-meta">
                                <i class="bi bi-eye mr-1"></i> 2.1k
                            </span>
                        </div>
                    </article>
                    
                    <!-- Post 4 -->
                    <article class="blog-card bg-white rounded-xl p-6 shadow-sm" data-aos="fade-up" data-aos-delay="400">
                        <!-- Post Image -->
                        <div class="mb-4">
                            <img src="https://images.unsplash.com/photo-1556075798-4825dfaaf498?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2076&q=80" 
                                 alt="Guía Completa de Git y GitHub para Principiantes" 
                                 class="w-full h-48 object-cover rounded-lg shadow-sm">
                        </div>
                        
                        <div class="flex items-center mb-3">
                            <span class="category-tag" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">Tutoriales</span>
                            <span class="ml-3 blog-meta">
                                <i class="bi bi-calendar3 mr-1"></i>
                                5 de Diciembre, 2024
                            </span>
                        </div>
                        
                        <h3 class="text-xl font-bold text-gray-800 mb-3">
                            <a href="#" class="hover:text-primary transition-colors">
                                Guía Completa de Git y GitHub para Principiantes
                            </a>
                        </h3>
                        
                        <p class="blog-excerpt mb-4 text-sm">
                            Aprende los conceptos fundamentales de Git y GitHub con esta guía paso a paso 
                            diseñada para desarrolladores principiantes.
                        </p>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <img src="https://ui-avatars.com/api/?name=Keiny+Santos&background=fa709a&color=fff&size=32&rounded=true" 
                                     alt="Keiny Santos" 
                                     class="w-8 h-8 rounded-full mr-2 border border-white shadow-sm">
                                <span class="text-sm font-medium text-gray-700">Keiny Santos</span>
                            </div>
                            <span class="text-xs blog-meta">
                                <i class="bi bi-eye mr-1"></i> 3.4k
                            </span>
                        </div>
                    </article>
                </div>
                
                <!-- Load More Button -->
                <div class="text-center mt-12" data-aos="fade-up">
                    <button class="text-white px-8 py-3 rounded-xl font-medium hover:opacity-90 transition-opacity" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #87ceeb 100%);">
                        Cargar Más Artículos
                    </button>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="lg:col-span-1">
                
                <!-- Categories Widget -->
                <div class="sidebar-widget mb-8" data-aos="fade-left" data-aos-delay="100">
                    <h3 class="text-xl font-bold text-gray-800 mb-6">
                        <i class="bi bi-folder2-open mr-2 text-primary"></i>
                        Categorías
                    </h3>
                    <ul class="space-y-3">
                        <li data-aos="slide-right" data-aos-delay="200">
                            <a href="#" class="flex items-center justify-between text-gray-700 hover:text-primary transition-colors">
                                <span>Tecnología</span>
                                <span class="bg-gray-200 text-gray-600 px-2 py-1 rounded-full text-xs">12</span>
                            </a>
                        </li>
                        <li data-aos="slide-right" data-aos-delay="250">
                            <a href="#" class="flex items-center justify-between text-gray-700 hover:text-primary transition-colors">
                                <span>Desarrollo</span>
                                <span class="bg-gray-200 text-gray-600 px-2 py-1 rounded-full text-xs">8</span>
                            </a>
                        </li>
                        <li data-aos="slide-right" data-aos-delay="300">
                            <a href="#" class="flex items-center justify-between text-gray-700 hover:text-primary transition-colors">
                                <span>Diseño</span>
                                <span class="bg-gray-200 text-gray-600 px-2 py-1 rounded-full text-xs">6</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center justify-between text-gray-700 hover:text-primary transition-colors">
                                <span>Innovación</span>
                                <span class="bg-gray-200 text-gray-600 px-2 py-1 rounded-full text-xs">4</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center justify-between text-gray-700 hover:text-primary transition-colors">
                                <span>Tutoriales</span>
                                <span class="bg-gray-200 text-gray-600 px-2 py-1 rounded-full text-xs">15</span>
                            </a>
                        </li>
                    </ul>
                </div>
                
                <!-- Recent Posts Widget -->
                <div class="sidebar-widget mb-8" data-aos="fade-left" data-aos-delay="300">
                    <h3 class="text-xl font-bold text-gray-800 mb-6">
                        <i class="bi bi-clock-history mr-2 text-primary"></i>
                        Artículos Recientes
                    </h3>
                    <div class="space-y-4">
                        <article class="flex items-start space-x-3" data-aos="slide-right" data-aos-delay="400">
                            <img src="https://images.unsplash.com/photo-1563013544-824ae1b704d3?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                 alt="Mejores Prácticas de Seguridad Web" 
                                 class="w-15 h-15 rounded-lg object-cover shadow-sm">
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-800 text-sm mb-1 hover:text-primary transition-colors">
                                    <a href="#">Mejores Prácticas de Seguridad Web</a>
                                </h4>
                                <p class="text-xs blog-meta">Hace 2 días</p>
                            </div>
                        </article>
                        
                        <article class="flex items-start space-x-3" data-aos="slide-right" data-aos-delay="500">
                            <img src="https://images.unsplash.com/photo-1633356122544-f134324a6cee?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                 alt="Introducción a React 18" 
                                 class="w-15 h-15 rounded-lg object-cover shadow-sm">
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-800 text-sm mb-1 hover:text-primary transition-colors">
                                    <a href="#">Introducción a React 18</a>
                                </h4>
                                <p class="text-xs blog-meta">Hace 5 días</p>
                            </div>
                        </article>
                        
                        <article class="flex items-start space-x-3" data-aos="slide-right" data-aos-delay="600">
                            <img src="https://images.unsplash.com/photo-1586717791821-3f44a563fa4c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                 alt="Diseño Responsivo Avanzado" 
                                 class="w-15 h-15 rounded-lg object-cover shadow-sm">
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-800 text-sm mb-1 hover:text-primary transition-colors">
                                    <a href="#">Diseño Responsivo Avanzado</a>
                                </h4>
                                <p class="text-xs blog-meta">Hace 1 semana</p>
                            </div>
                        </article>
                    </div>
                </div>
                
                <!-- Tags Widget -->
                <div class="sidebar-widget mb-8" data-aos="fade-left" data-aos-delay="300">
                    <h3 class="text-xl font-bold text-gray-800 mb-6">
                        <i class="bi bi-tags mr-2 text-primary"></i>
                        Etiquetas Populares
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        <span class="bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-sm hover:bg-primary hover:text-white transition-colors cursor-pointer" data-aos="zoom-in" data-aos-delay="400">
                            JavaScript
                        </span>
                        <span class="bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-sm hover:bg-primary hover:text-white transition-colors cursor-pointer" data-aos="zoom-in" data-aos-delay="450">
                            React
                        </span>
                        <span class="bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-sm hover:bg-primary hover:text-white transition-colors cursor-pointer" data-aos="zoom-in" data-aos-delay="500">
                            PHP
                        </span>
                        <span class="bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-sm hover:bg-primary hover:text-white transition-colors cursor-pointer">
                            Laravel
                        </span>
                        <span class="bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-sm hover:bg-primary hover:text-white transition-colors cursor-pointer">
                            CSS
                        </span>
                        <span class="bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-sm hover:bg-primary hover:text-white transition-colors cursor-pointer">
                            HTML
                        </span>
                        <span class="bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-sm hover:bg-primary hover:text-white transition-colors cursor-pointer">
                            Node.js
                        </span>
                        <span class="bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-sm hover:bg-primary hover:text-white transition-colors cursor-pointer">
                            MySQL
                        </span>
                    </div>
                </div>
                
                <!-- Newsletter Widget -->
                <div class="sidebar-widget" data-aos="fade-left" data-aos-delay="400">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        <i class="bi bi-envelope mr-2" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #87ceeb 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;"></i>
                        Newsletter
                    </h3>
                    <p class="mb-6 text-gray-600">
                        Suscríbete para recibir los últimos artículos y noticias tecnológicas.
                    </p>
                    <form class="space-y-3">
                        <input type="email" 
                               placeholder="Tu correo electrónico" 
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                        <button type="submit" 
                                class="w-full text-white py-3 rounded-lg font-medium hover:opacity-90 transition-opacity" 
                                style="background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #87ceeb 100%);">
                            Suscribirse
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $this->start('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchForm = document.querySelector('form');
    const searchInput = document.querySelector('#blog-search');
    
    function performSearch(e) {
        e.preventDefault();
        const query = searchInput.value.trim();
        if (query) {
            // Redirect to search page with query
            window.location.href = `<?= url('/blog/search') ?>?q=${encodeURIComponent(query)}`;
        }
    }
    
    if (searchForm) {
        searchForm.addEventListener('submit', performSearch);
    }
    
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                performSearch(e);
            }
        });
    }
    
    // Load more functionality
    const loadMoreBtn = document.querySelector('button');
    if (loadMoreBtn && loadMoreBtn.textContent.includes('Cargar Más')) {
        loadMoreBtn.addEventListener('click', function() {
            // Simulate loading more posts
            this.innerHTML = '<i class="bi bi-hourglass-split mr-2"></i>Cargando...';
            this.disabled = true;
            
            setTimeout(() => {
                this.innerHTML = 'Cargar Más Artículos';
                this.disabled = false;
                // Here you would typically load more posts via AJAX
            }, 2000);
        });
    }
    
    // Newsletter subscription
    const newsletterForm = document.querySelector('.sidebar-widget form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = this.querySelector('input[type="email"]').value;
            if (email) {
                // Simulate subscription
                alert('¡Gracias por suscribirte! Te mantendremos informado sobre nuestros últimos artículos.');
                this.reset();
            }
        });
    }
});
</script>

