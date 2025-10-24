<?php $this->layout('layouts/main', ['title' => $title ?? 'Configuración']) ?>

<?php start('main_content'); ?>

<!-- Breadcrumb Manual -->
<div class="flex items-center text-sm text-gray-500 mb-6">
    <?= breadcrumb_manual([
        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
        ['text' => 'Usuarios', 'url' => '/users'],
        ['text' => 'Configuración', 'url' => null]
    ]) ?>
</div>

<div class="bg-white shadow overflow-hidden sm:rounded-lg">
    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-900">Configuración del Usuario</h2>
        <p class="mt-1 max-w-2xl text-sm text-gray-500">Administra la configuración de tu cuenta y preferencias.</p>
    </div>
    
    <div class="px-4 py-5 sm:p-6">
        <?php if (isset($user)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Información Personal</h3>
                    <dl class="mt-2 space-y-2">
                        <div class="sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Nombre:</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2"><?= $this->e($user['name']) ?></dd>
                        </div>
                        <div class="sm:grid sm:grid-cols-3 sm:gap-4">
                            <dt class="text-sm font-medium text-gray-500">Correo:</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:col-span-2"><?= $this->e($user['email']) ?></dd>
                        </div>
                    </dl>
                </div>
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Estado de la cuenta</h3>
                    <div class="mt-2 flex items-center">
                        <div class="h-2.5 w-2.5 rounded-full bg-green-400 mr-2"></div>
                        <span class="text-sm font-medium text-gray-700">Activa</span>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="rounded-md bg-yellow-50 p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-yellow-800">No se encontró información del usuario.</h3>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="border-t border-gray-200 pt-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Preferencias</h3>
            
            <form class="space-y-6">
                <div>
                    <label for="theme" class="block text-sm font-medium text-gray-700">Tema</label>
                    <select id="theme" name="theme" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option selected>Claro</option>
                        <option>Oscuro</option>
                        <option>Sistema</option>
                    </select>
                </div>
                
                <div>
                    <label for="language" class="block text-sm font-medium text-gray-700">Idioma</label>
                    <select id="language" name="language" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option selected>Español</option>
                        <option>English</option>
                        <option>Français</option>
                    </select>
                </div>
                
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="notifications" name="notifications" type="checkbox" checked class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="notifications" class="font-medium text-gray-700">Notificaciones por correo electrónico</label>
                        <p class="text-gray-500">Recibe actualizaciones importantes por correo.</p>
                    </div>
                </div>
                
                <div class="pt-5">
                    <div class="flex justify-end space-x-3">
                        <a href="/" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Cancelar
                        </a>
                        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Guardar cambios
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php stop(); ?>