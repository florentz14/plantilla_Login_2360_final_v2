<?php $this->layout('layouts/guest', ['title' => 'Restablecer Contraseña - NovaSolutions']) ?>

<?php $this->start('main_content') ?>
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-cyan-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div class="text-center">
            <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                Restablecer Contraseña
            </h2>
            <p class="mt-2 text-sm text-gray-600">
                Te enviaremos un enlace para restablecer tu contraseña
            </p>
        </div>
        
        <?php if (isset($success)): ?>
            <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="bi bi-check-circle text-green-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-green-700">
                            <?= $this->e($success) ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <form class="mt-8 space-y-6" action="/forgot-password" method="POST">
                <?php if (isset($error)): ?>
                    <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="bi bi-exclamation-triangle text-red-400"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-red-700">
                                    <?= $this->e($error) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div class="rounded-md shadow-sm">
                    <div>
                        <label for="email" class="sr-only">Correo electrónico</label>
                        <input id="email" name="email" type="email" autocomplete="email" required 
                               class="appearance-none relative block w-full px-3 py-3 border border-gray-300 
                                      placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-primary 
                                      focus:border-primary focus:z-10 sm:text-sm" 
                               placeholder="Correo electrónico" value="<?= $this->e($old['email'] ?? ''); ?>">
                    </div>
                </div>

                <div>
                    <button type="submit" 
                            class="group relative w-full flex justify-center py-3 px-4 border border-transparent 
                                   text-sm font-medium rounded-md text-white bg-primary hover:bg-blue-700 
                                   focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <i class="bi bi-envelope"></i>
                        </span>
                        Enviar Enlace
                    </button>
                </div>
            </form>
        <?php endif; ?>
        
        <div class="text-center mt-4">
            <a href="/login" class="text-sm font-medium text-primary hover:text-blue-500">
                ← Volver al inicio de sesión
            </a>
        </div>
    </div>
</div>
<?php $this->stop() ?>