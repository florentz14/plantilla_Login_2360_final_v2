
<nav class="fixed top-0 left-0 z-40 w-full border-b border-gray-200 bg-white/90 backdrop-blur-xl dark:border-gray-700 dark:bg-gray-800/90">
    <div class="container mx-auto px-4 py-3">
        <div class="flex justify-between items-center">
            <a href="/" class="text-xl font-bold">Panel de Control</a>
            <button class="md:hidden" id="mobile-menu-button" aria-label="Toggle mobile menu">
                <i class="bi bi-list text-2xl"></i>
            </button>
            <div class="hidden md:flex md:items-center md:space-x-6" id="desktop-menu">
                <a href="/dashboard" class="text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white transition-colors">Inicio</a>
                <a href="/users" class="text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white transition-colors">Usuarios</a>
                <a href="/settings" class="text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white transition-colors">Configuración</a>
                <a href="/logout" class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 transition-colors">Cerrar Sesión</a>
            </div>
        </div>
        <div class="hidden md:hidden" id="mobile-menu">
            <div class="flex flex-col space-y-2 py-4">
                <a href="/dashboard" class="text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white transition-colors">Inicio</a>
                <a href="/users" class="text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white transition-colors">Usuarios</a>
                <a href="/settings" class="text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white transition-colors">Configuración</a>
                <a href="/logout" class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 transition-colors">Cerrar Sesión</a>
            </div>
        </div>
    </div>
</nav>

<main class="container mx-auto mt-20 px-4">
    <h1 class="text-2xl font-bold mb-4">Bienvenido al Panel de Control</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
            <h2 class="text-lg font-semibold">Estadísticas</h2>
            <p class="text-gray-600 dark:text-gray-300">Resumen de actividad reciente.</p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
            <h2 class="text-lg font-semibold">Usuarios Activos</h2>
            <p class="text-gray-600 dark:text-gray-300">Gestiona los usuarios del sistema.</p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
            <h2 class="text-lg font-semibold">Configuración</h2>
            <p class="text-gray-600 dark:text-gray-300">Personaliza las opciones del panel.</p>
        </div>
    </div>
</main>

<script>
    document.getElementById('mobile-menu-button').addEventListener('click', () => {
        const mobileMenu = document.getElementById('mobile-menu');
        mobileMenu.classList.toggle('hidden');
    });
</script>