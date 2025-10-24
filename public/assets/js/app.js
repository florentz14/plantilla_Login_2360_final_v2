// Initialize AOS
document.addEventListener('DOMContentLoaded', function() {
    // Initialize AOS - Verificar que esté disponible
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            once: true,
            easing: 'ease-out-quad',
            offset: 100
        });
        console.log('AOS initialized successfully');
    } else {
        console.warn('AOS not available, skipping initialization');
    }
    
    // Get DOM elements
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    const navbar = document.getElementById('navbar');
    
    // Mobile menu functionality
    if (mobileMenuButton && mobileMenu) {
        // Toggle mobile menu
        mobileMenuButton.addEventListener('click', (e) => {
            e.preventDefault();
            const isExpanded = mobileMenuButton.getAttribute('aria-expanded') === 'true' || false;
            mobileMenu.classList.toggle('hidden', isExpanded);
            mobileMenuButton.setAttribute('aria-expanded', !isExpanded);
            
            // Añadir clase para la animación
            if (!isExpanded) {
                mobileMenu.classList.add('animate-slideDown');
            } else {
                mobileMenu.classList.remove('animate-slideDown');
            }
        });
        
        // Close mobile menu when clicking on a link
        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                mobileMenuButton.setAttribute('aria-expanded', 'false');
                mobileMenu.classList.remove('animate-slideDown');
            });
        });
        
        // Cerrar menú al hacer clic fuera de él
        document.addEventListener('click', (e) => {
            if (!mobileMenuButton.contains(e.target) && !mobileMenu.contains(e.target)) {
                mobileMenu.classList.add('hidden');
                mobileMenuButton.setAttribute('aria-expanded', 'false');
                mobileMenu.classList.remove('animate-slideDown');
            }
        });
    }
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                const headerOffset = 80; // Adjust based on your header height
                const elementPosition = targetElement.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Navbar scroll effect
    if (navbar) {
        // Initial check
        if (window.scrollY > 50) {
            navbar.classList.add('shadow-md');
            navbar.classList.remove('shadow-sm');
        }
        
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled', 'py-2');
                navbar.classList.remove('py-4');
                navbar.classList.add('shadow-md');
            } else {
                navbar.classList.remove('navbar-scrolled', 'py-2', 'shadow-md');
                navbar.classList.add('py-4');
            }
        });
    }
});