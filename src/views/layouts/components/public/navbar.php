<!-- Navbar -->
<nav id="navbar" x-data="navbarComponent()" class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-sm shadow-sm transition-all duration-300 py-4">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center w-full">
            <!-- Logo -->
            <a href="<?= url('/') ?>" class="text-2xl font-bold text-gray-800">
                <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Nova</span>Solutions
            </a>
            
            <!-- Desktop Navigation -->
            <div class="items-center space-x-6 lg:space-x-8" id="desktop-nav" style="display: flex;">
                <a href="<?= url('/') ?>#home" class="text-gray-700 hover:text-blue-600 transition-colors">Inicio</a>
                <a href="<?= url('/') ?>#services" class="text-gray-700 hover:text-blue-600 transition-colors">Servicios</a>
                <a href="<?= url('/') ?>#about" class="text-gray-700 hover:text-blue-600 transition-colors">Nosotros</a>
                <a href="<?= url('/blog') ?>" class="text-gray-700 hover:text-blue-600 transition-colors">Blog</a>
                <a href="<?= url('/') ?>#testimonials" class="text-gray-700 hover:text-blue-600 transition-colors">Testimonios</a>
                <a href="<?= url('/') ?>#contact" class="text-gray-700 hover:text-blue-600 transition-colors">Contacto</a>
                <!-- Theme Toggle Button - Hidden until dark mode CSS is implemented -->
                <button id="theme-toggle" type="button" class="hidden p-2 text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-primary-500 rounded-full transition-all duration-200 ease-in-out" aria-label="Toggle dark mode">
                    <svg id="theme-toggle-dark-icon" class="w-6 h-6 text-gray-700 dark:hidden" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M21.4,13.7C20.6,13.9,19.8,14,19,14c-5,0-9-4-9-9c0-0.7,0.1-1.4,0.3-2.1c0.1-0.3,0-0.5-0.1-0.7C9.8,1.8,9.6,1.7,9.4,1.7c-5.1,0.5-9,4.8-9,10s3.9,9.5,9,10c5.1,0.5,9.5-3.2,10-8.1C21.5,13.8,21.5,13.7,21.4,13.7z"></path>
                    </svg>
                    <svg id="theme-toggle-light-icon" class="hidden w-5 h-5 text-yellow-300" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path>
                    </svg>
                </button>
                <?php if (auth_check()): ?>
                    <!-- Usuario autenticado - Mostrar opciones del usuario -->
                    <div class="flex items-center space-x-3">
                        <!-- Dashboard Icon -->
                        <a href="<?= url('/dashboard') ?>" 
                           class="text-blue-600 hover:text-blue-700 p-2 rounded-lg hover:bg-blue-50 transition-all duration-200"
                           title="Ir al Dashboard">
                            <i class="bi bi-speedometer2 text-xl"></i>
                        </a>
                        
                        <!-- User Dropdown -->
                        <div class="relative" x-data="{ userDropdownOpen: false }">
                            <button @click="userDropdownOpen = !userDropdownOpen" 
                                    class="flex items-center space-x-2 text-gray-700 hover:text-blue-600 transition-colors">
                                <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                                    <span class="text-white text-sm font-medium">
                                        <?= strtoupper(substr(auth_user()['nombre'] ?? 'U', 0, 1)) ?>
                                    </span>
                                </div>
                                <span class="hidden lg:block text-sm font-medium"><?= e(auth_user()['nombre'] ?? 'Usuario') ?></span>
                                <i class="bi bi-chevron-down text-xs transition-transform duration-200" :class="userDropdownOpen ? 'rotate-180' : ''"></i>
                            </button>
                            
                            <!-- Dropdown Menu -->
                            <div x-show="userDropdownOpen" @click.away="userDropdownOpen = false" x-transition
                                 class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-200">
                                <a href="<?= url('/dashboard') ?>" 
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    <i class="bi bi-speedometer2 mr-2"></i>Dashboard
                                </a>
                                <a href="<?= url('/profile') ?>" 
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    <i class="bi bi-person mr-2"></i>Mi Perfil
                                </a>
                                <a href="<?= url('/settings') ?>" 
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    <i class="bi bi-gear mr-2"></i>Configuración
                                </a>
                                <hr class="my-1">
                                <a href="<?= route('logout') ?>" 
                                   class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                    <i class="bi bi-box-arrow-right mr-2"></i>Cerrar Sesión
                                </a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Usuario no autenticado - Mostrar botón de login -->
                    <a href="<?= url('/login') ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 text-sm rounded-full font-medium hover:shadow-lg transition-all">
                        Acceder
                    </a>
                <?php endif; ?>
            </div>
            
            <!-- Mobile menu button -->
            <div class="flex items-center ml-4" id="mobile-button" style="display: none;">
                <button @click="toggleMobileMenu()" class="w-12 h-12 flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-md hover:bg-gray-100 transition-colors duration-200 bg-blue-50 border border-blue-200" :aria-expanded="mobileMenuOpen">
                    <i class="text-xl transition-all duration-300" 
                       :class="mobileMenuOpen ? 'bi bi-x-lg text-red-600' : 'bi bi-list text-blue-600'"></i>
                </button>
            </div>
        </div>
    </div>
    
    <!-- Mobile menu -->
    <div x-show="mobileMenuOpen" x-transition class="md:hidden bg-white shadow-md py-4 px-4">
        <div class="flex flex-col space-y-3">
            <a href="<?= url('/') ?>#home" @click="closeMobileMenu()" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg">Inicio</a>
            <a href="<?= url('/') ?>#services" @click="closeMobileMenu()" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg">Servicios</a>
            <a href="<?= url('/') ?>#about" @click="closeMobileMenu()" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg">Nosotros</a>
            <a href="<?= url('/blog') ?>" @click="closeMobileMenu()" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg">Blog</a>
            <a href="<?= url('/') ?>#testimonials" @click="closeMobileMenu()" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg">Testimonios</a>
            <!-- Theme Toggle Button (Mobile) -->
            <button id="theme-toggle-mobile" type="button" class="w-full flex items-center justify-between px-4 py-2 text-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-lg focus:outline-none" aria-label="Toggle dark mode">
                <span class="mr-3">Tema</span>
                <div class="flex items-center">
                    <!-- Moon icon (shown in light mode) -->
                    <svg id="theme-toggle-dark-icon-mobile" class="w-6 h-6 text-gray-700 dark:hidden" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M21.4,13.7C20.6,13.9,19.8,14,19,14c-5,0-9-4-9-9c0-0.7,0.1-1.4,0.3-2.1c0.1-0.3,0-0.5-0.1-0.7C9.8,1.8,9.6,1.7,9.4,1.7c-5.1,0.5-9,4.8-9,10s3.9,9.5,9,10c5.1,0.5,9.5-3.2,10-8.1C21.5,13.8,21.5,13.7,21.4,13.7z"></path>
                    </svg>
                    <!-- Sun icon (shown in dark mode) -->
                    <svg id="theme-toggle-light-icon-mobile" class="hidden w-5 h-5 text-yellow-300" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path>
                    </svg>
                </div>
            </button>
            <?php if (auth_check()): ?>
                <!-- Usuario autenticado - Mostrar opciones del usuario (Mobile) -->
                <div class="border-t border-gray-200 pt-3 mt-3">
                    <div class="flex items-center px-4 py-2 mb-3">
                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center mr-3">
                            <span class="text-white text-sm font-medium">
                                <?= strtoupper(substr(auth_user()['nombre'] ?? 'U', 0, 1)) ?>
                            </span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900"><?= e(auth_user()['nombre'] ?? 'Usuario') ?></p>
                            <p class="text-xs text-gray-500"><?= e(auth_user()['email'] ?? '') ?></p>
                        </div>
                    </div>
                    
                    <a href="<?= url('/dashboard') ?>" @click="closeMobileMenu()" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg">
                        <i class="bi bi-speedometer2 text-blue-600 mr-3"></i>
                        Dashboard
                    </a>
                    <a href="<?= url('/profile') ?>" @click="closeMobileMenu()" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg">
                        <i class="bi bi-person text-gray-600 mr-3"></i>
                        Mi Perfil
                    </a>
                    <a href="<?= url('/settings') ?>" @click="closeMobileMenu()" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg">
                        <i class="bi bi-gear text-gray-600 mr-3"></i>
                        Configuración
                    </a>
                    <hr class="my-2">
                    <a href="<?= route('logout') ?>" @click="closeMobileMenu()" class="flex items-center px-4 py-2 text-red-600 hover:bg-red-50 rounded-lg">
                        <i class="bi bi-box-arrow-right mr-3"></i>
                        Cerrar Sesión
                    </a>
                </div>
            <?php else: ?>
                <!-- Usuario no autenticado - Mostrar botón de login (Mobile) -->
                <a href="<?= url('/login') ?>" @click="closeMobileMenu()" class="block px-4 py-1.5 text-sm text-center text-white bg-blue-600 hover:bg-blue-700 rounded-full font-medium">
                    Acceder
                </a>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Navbar Alpine.js Component
        document.addEventListener('alpine:init', () => {
            Alpine.data('navbarComponent', () => ({
                mobileMenuOpen: false,
                
                toggleMobileMenu() {
                    this.mobileMenuOpen = !this.mobileMenuOpen;
                },
                
                closeMobileMenu() {
                    this.mobileMenuOpen = false;
                },
                
                init() {
                    // Forzar el comportamiento responsive
                    this.updateNavbarVisibility();
                    window.addEventListener('resize', () => {
                        this.updateNavbarVisibility();
                    });
                },
                
                updateNavbarVisibility() {
                    const desktopNav = document.getElementById('desktop-nav');
                    const mobileButton = document.getElementById('mobile-button');
                    
                    if (window.innerWidth >= 768) {
                        // Desktop (md y superior): mostrar navegación, ocultar botón móvil
                        if (desktopNav) {
                            desktopNav.style.display = 'flex';
                        }
                        if (mobileButton) {
                            mobileButton.style.display = 'none';
                        }
                    } else {
                        // Mobile (menor a md): ocultar navegación, mostrar botón móvil
                        if (desktopNav) {
                            desktopNav.style.display = 'none';
                        }
                        if (mobileButton) {
                            mobileButton.style.display = 'flex';
                        }
                    }
                }
            }));
        });

        // Theme toggle functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Get theme toggle buttons
            const themeToggleBtns = [
                document.getElementById('theme-toggle'),
                document.getElementById('theme-toggle-mobile')
            ].filter(btn => btn !== null);
            
            // Function to check if dark mode is enabled
            function isDarkMode() {
                return document.documentElement.classList.contains('dark');
            }
            
            // Function to toggle between light and dark mode
            function toggleTheme() {
                const isDark = isDarkMode();
                
                // Toggle the dark class on the html element
                if (isDark) {
                    document.documentElement.classList.remove('dark');
                    document.documentElement.setAttribute('data-theme', 'light');
                    localStorage.setItem('theme', 'light');
                    updateThemeColors('light');
                } else {
                    document.documentElement.classList.add('dark');
                    document.documentElement.setAttribute('data-theme', 'dark');
                    localStorage.setItem('theme', 'dark');
                    updateThemeColors('dark');
                }
                
                // Update button icons
                updateButtonIcons(!isDark);
            }
            
            // Update theme colors
            function updateThemeColors(theme) {
                const themeColor = theme === 'dark' ? '#1f2937' : '#ffffff';
                document.querySelectorAll('meta[name="theme-color"]').forEach(el => {
                    el.setAttribute('content', themeColor);
                });
            }
            
            // Update button icons based on current theme
            function updateButtonIcons(isDark) {
                // Get all theme toggle buttons and their respective icons
                const darkIcons = document.querySelectorAll('#theme-toggle-dark-icon, #theme-toggle-dark-icon-mobile');
                const lightIcons = document.querySelectorAll('#theme-toggle-light-icon, #theme-toggle-light-icon-mobile');
                
                // For dark mode
                if (isDark) {
                    // En modo oscuro, mostramos la luna (dark icon)
                    darkIcons.forEach(icon => {
                        icon.classList.remove('hidden');
                        icon.style.display = 'block';
                    });
                    lightIcons.forEach(icon => {
                        icon.classList.add('hidden');
                        icon.style.display = 'none';
                    });
                } 
                // For light mode
                else {
                    // En modo claro, mostramos el sol (light icon)
                    darkIcons.forEach(icon => {
                        icon.classList.add('hidden');
                        icon.style.display = 'none';
                    });
                    lightIcons.forEach(icon => {
                        icon.classList.remove('hidden');
                        icon.style.display = 'block';
                    });
                }
            }
            
            // Initialize theme
            function initializeTheme() {
                const savedTheme = localStorage.getItem('theme');
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                
                // Apply saved theme or system preference
                if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
                    document.documentElement.classList.add('dark');
                    document.documentElement.setAttribute('data-theme', 'dark');
                    updateThemeColors('dark');
                    updateButtonIcons(true);
                } else {
                    document.documentElement.classList.remove('dark');
                    document.documentElement.setAttribute('data-theme', 'light');
                    updateThemeColors('light');
                    updateButtonIcons(false);
                }
            }
            
            // Add event listeners to theme toggle buttons
            themeToggleBtns.forEach(btn => {
                btn.addEventListener('click', toggleTheme);
            });
            
            // Initialize theme when page loads
            initializeTheme();
        });
    </script>
</nav>