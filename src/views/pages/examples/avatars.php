<?php $this->layout('layouts/main', ['title' => 'Ejemplos de Avatares - NovaSolutions']) ?>

<?php $this->start('main_content') ?>
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">
                🖼️ Ejemplos de Avatares
            </h1>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Demostración de los avatares disponibles en el sistema y cómo utilizarlos en diferentes contextos.
            </p>
        </div>

        <!-- Avatares Individuales -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">
                Avatares Individuales
            </h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                <?php 
                $avatars = \App\Helpers\AvatarHelper::getAvailableAvatars();
                foreach ($avatars as $avatar): 
                ?>
                <div class="text-center">
                    <div class="w-20 h-20 mx-auto mb-3 rounded-full border-2 border-gray-200 overflow-hidden">
                        <img src="<?= $avatar['url'] ?>" 
                             alt="<?= $avatar['description'] ?>" 
                             class="w-full h-full object-cover">
                    </div>
                    <p class="text-sm text-gray-600 font-medium">
                        <?= $avatar['name'] ?>
                    </p>
                    <p class="text-xs text-gray-500">
                        <?= ucfirst($avatar['gender']) ?> - <?= ucfirst($avatar['style']) ?>
                    </p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Diferentes Tamaños -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">
                Diferentes Tamaños
            </h2>
            <div class="flex items-center space-x-4">
                <div class="text-center">
                    <div class="w-8 h-8 rounded-full border border-gray-200 overflow-hidden">
                        <img src="/assets/avatars/avatar-1.svg" alt="Avatar pequeño" class="w-full h-full">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">32px</p>
                </div>
                <div class="text-center">
                    <div class="w-12 h-12 rounded-full border border-gray-200 overflow-hidden">
                        <img src="/assets/avatars/avatar-2.svg" alt="Avatar mediano" class="w-full h-full">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">48px</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 rounded-full border border-gray-200 overflow-hidden">
                        <img src="/assets/avatars/avatar-3.svg" alt="Avatar grande" class="w-full h-full">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">64px</p>
                </div>
                <div class="text-center">
                    <div class="w-20 h-20 rounded-full border border-gray-200 overflow-hidden">
                        <img src="/assets/avatars/avatar-4.svg" alt="Avatar extra grande" class="w-full h-full">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">80px</p>
                </div>
                <div class="text-center">
                    <div class="w-24 h-24 rounded-full border border-gray-200 overflow-hidden">
                        <img src="/assets/avatars/avatar-5.svg" alt="Avatar muy grande" class="w-full h-full">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">96px</p>
                </div>
            </div>
        </div>

        <!-- Avatares con Fallback -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">
                Avatares con Fallback (Iniciales)
            </h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <?php 
                $testUsers = [
                    ['name' => 'Juan Pérez', 'avatar' => '/assets/avatars/avatar-1.svg'],
                    ['name' => 'María García', 'avatar' => null],
                    ['name' => 'Carlos López', 'avatar' => '/assets/avatars/avatar-3.svg'],
                    ['name' => 'Ana Martínez', 'avatar' => null],
                ];
                
                foreach ($testUsers as $user): 
                ?>
                <div class="text-center">
                    <div class="mb-3">
                        <?= \App\Helpers\AvatarHelper::renderAvatarWithFallback(
                            $user['avatar'], 
                            $user['name'], 
                            ['class' => 'w-16 h-16 mx-auto rounded-full border-2 border-gray-200']
                        ) ?>
                    </div>
                    <p class="text-sm font-medium text-gray-900"><?= $user['name'] ?></p>
                    <p class="text-xs text-gray-500">
                        <?= $user['avatar'] ? 'Avatar personalizado' : 'Avatar con iniciales' ?>
                    </p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Selector de Avatares -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">
                Selector de Avatares
            </h2>
            <p class="text-gray-600 mb-6">
                Ejemplo de selector de avatares que se puede usar en formularios de perfil.
            </p>
            
            <form class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">
                        Selecciona tu avatar:
                    </label>
                    <?= \App\Helpers\AvatarHelper::renderAvatarSelector('', 'user_avatar', ['class' => 'grid grid-cols-4 gap-4 p-4 bg-gray-50 rounded-lg']) ?>
                </div>
                
                <div class="flex justify-end">
                    <button type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        Guardar Avatar
                    </button>
                </div>
            </form>
        </div>

        <!-- Código de Ejemplo -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">
                💻 Código de Ejemplo
            </h2>
            
            <div class="space-y-6">
                <!-- PHP -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">PHP</h3>
                    <pre class="bg-gray-100 rounded-lg p-4 text-sm overflow-x-auto"><code><?= htmlspecialchars('<?php
// Obtener avatares disponibles
$avatars = \App\Helpers\AvatarHelper::getAvailableAvatars();

// Avatar aleatorio
$randomAvatar = \App\Helpers\AvatarHelper::getRandomAvatar();

// Avatar con fallback
echo \App\Helpers\AvatarHelper::renderAvatarWithFallback(
    $user->avatar, 
    $user->name, 
    [\'class\' => \'w-12 h-12 rounded-full\']
);

// Selector de avatares
echo \App\Helpers\AvatarHelper::renderAvatarSelector(
    $user->avatar, 
    \'avatar\'
);
?>') ?></code></pre>
                </div>

                <!-- HTML -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">HTML</h3>
                    <pre class="bg-gray-100 rounded-lg p-4 text-sm overflow-x-auto"><code><?= htmlspecialchars('<!-- Avatar simple -->
<img src="/assets/avatars/avatar-1.svg" 
     alt="Avatar" 
     class="w-10 h-10 rounded-full border-2 border-gray-200">

<!-- Avatar con hover -->
<img src="/assets/avatars/avatar-2.svg" 
     alt="Avatar" 
     class="w-12 h-12 rounded-full border-2 border-gray-200 hover:border-blue-300 transition-colors">') ?></code></pre>
                </div>

                <!-- JavaScript -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">JavaScript</h3>
                    <pre class="bg-gray-100 rounded-lg p-4 text-sm overflow-x-auto"><code><?= htmlspecialchars('// Cambiar avatar dinámicamente
function changeAvatar(avatarUrl) {
    const avatarImg = document.querySelector(\'.user-avatar\');
    avatarImg.src = avatarUrl;
}

// Avatar aleatorio
const avatars = [
    \'/assets/avatars/avatar-1.svg\',
    \'/assets/avatars/avatar-2.svg\',
    \'/assets/avatars/avatar-3.svg\'
];
const randomAvatar = avatars[Math.floor(Math.random() * avatars.length)];') ?></code></pre>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->stop() ?>

<?php $this->start('scripts') ?>
<script>
// Ejemplo de funcionalidad del selector de avatares
document.addEventListener('DOMContentLoaded', function() {
    const avatarInputs = document.querySelectorAll('input[name="user_avatar"]');
    
    avatarInputs.forEach(input => {
        input.addEventListener('change', function() {
            // Remover selección anterior
            avatarInputs.forEach(inp => {
                inp.closest('label').querySelector('div').classList.remove('ring-2', 'ring-blue-500');
            });
            
            // Marcar como seleccionado
            this.closest('label').querySelector('div').classList.add('ring-2', 'ring-blue-500');
            
            console.log('Avatar seleccionado:', this.value);
        });
    });
});
</script>
<?php $this->stop() ?>
