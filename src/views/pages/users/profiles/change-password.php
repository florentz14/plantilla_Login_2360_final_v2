<?php
/**
 * Vista de cambio de contraseña para usuarios
 * Permite a los administradores cambiar la contraseña de otros usuarios
 */

// Obtener datos del usuario
$user = $user ?? null;
$errors = $errors ?? [];
$old = $old ?? [];

// Configurar variables para el layout
$title = 'Cambiar Contraseña - ' . ($user->nombre ?? 'Usuario') . ' - Panel de Control';
$headerTitle = 'Cambiar Contraseña';
$headerDescription = 'Actualiza la contraseña del usuario ' . ($user->nombre ?? '');
?>

<?php layout('layouts/main', [
    'title' => $title,
    'headerTitle' => $headerTitle,
    'headerDescription' => $headerDescription
]); ?>

<?php start('main_content'); ?>
<div class="max-w-2xl mx-auto">
    <div class="bg-white shadow rounded-lg">
        <!-- Header del formulario -->
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Cambiar Contraseña</h3>
                    <p class="text-sm text-gray-500">Establece una nueva contraseña para el usuario</p>
                </div>
                <div class="flex items-center space-x-2">
                    <a href="/users/profiles/<?= $user->id ?>" 
                       class="bg-gray-100 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-200 transition-colors">
                        <i class="bi bi-arrow-left mr-2"></i>
                        Volver al Perfil
                    </a>
                </div>
            </div>
        </div>

        <!-- Información del usuario -->
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold">
                    <?php if ($user->avatar): ?>
                        <img src="<?= $this->e($user->avatar) ?>" alt="Avatar" class="w-full h-full rounded-full object-cover">
                    <?php else: ?>
                        <?= strtoupper(substr($user->nombre ?? 'U', 0, 1)) ?><?= strtoupper(substr($user->apellido ?? 'S', 0, 1)) ?>
                    <?php endif; ?>
                </div>
                <div>
                    <h4 class="text-md font-medium text-gray-900">
                        <?= $this->e($user->nombre ?? 'Usuario') ?> <?= $this->e($user->apellido ?? '') ?>
                    </h4>
                    <p class="text-sm text-gray-500"><?= $this->e($user->email ?? '') ?></p>
                </div>
            </div>
        </div>

        <!-- Formulario de cambio de contraseña -->
        <form action="/users/profiles/<?= $user->id ?>/change-password" method="POST" class="p-6 space-y-6">
            <?= csrf_token() ?>
            
            <!-- Contraseña actual (para administradores) -->
            <div>
                <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">
                    Tu Contraseña de Administrador <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="password" 
                           id="current_password" 
                           name="current_password" 
                           class="form-input w-full px-3 py-2 pr-10 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 <?= isset($errors['current_password']) ? 'border-red-500' : '' ?>"
                           placeholder="Ingresa tu contraseña de administrador"
                           required>
                    <button type="button" 
                            class="absolute inset-y-0 right-0 pr-3 flex items-center"
                            onclick="togglePasswordVisibility('current_password')">
                        <i class="bi bi-eye text-gray-400 hover:text-gray-600" id="current_password_icon"></i>
                    </button>
                </div>
                <?php if (isset($errors['current_password'])): ?>
                    <p class="mt-1 text-sm text-red-600">
                        <i class="bi bi-exclamation-circle mr-1"></i>
                        <?= $this->e($errors['current_password']) ?>
                    </p>
                <?php endif; ?>
                <p class="mt-1 text-xs text-gray-500">
                    Requerida para confirmar que tienes permisos de administrador
                </p>
            </div>

            <!-- Nueva contraseña -->
            <div>
                <label for="new_password" class="block text-sm font-medium text-gray-700 mb-2">
                    Nueva Contraseña <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="password" 
                           id="new_password" 
                           name="new_password" 
                           class="form-input w-full px-3 py-2 pr-10 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 <?= isset($errors['new_password']) ? 'border-red-500' : '' ?>"
                           placeholder="Ingresa la nueva contraseña"
                           required>
                    <button type="button" 
                            class="absolute inset-y-0 right-0 pr-3 flex items-center"
                            onclick="togglePasswordVisibility('new_password')">
                        <i class="bi bi-eye text-gray-400 hover:text-gray-600" id="new_password_icon"></i>
                    </button>
                </div>
                <?php if (isset($errors['new_password'])): ?>
                    <p class="mt-1 text-sm text-red-600">
                        <i class="bi bi-exclamation-circle mr-1"></i>
                        <?= $this->e($errors['new_password']) ?>
                    </p>
                <?php endif; ?>
                
                <!-- Indicador de fortaleza de contraseña -->
                <div class="mt-2">
                    <div class="flex items-center space-x-2">
                        <div class="flex-1 bg-gray-200 rounded-full h-2">
                            <div id="password-strength-bar" class="h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                        </div>
                        <span id="password-strength-text" class="text-xs text-gray-500">Muy débil</span>
                    </div>
                    <div id="password-requirements" class="mt-2 text-xs text-gray-500 space-y-1">
                        <div class="flex items-center space-x-2">
                            <i class="bi bi-check-circle text-gray-300" id="req-length"></i>
                            <span>Al menos 8 caracteres</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="bi bi-check-circle text-gray-300" id="req-uppercase"></i>
                            <span>Al menos una letra mayúscula</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="bi bi-check-circle text-gray-300" id="req-lowercase"></i>
                            <span>Al menos una letra minúscula</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="bi bi-check-circle text-gray-300" id="req-number"></i>
                            <span>Al menos un número</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="bi bi-check-circle text-gray-300" id="req-special"></i>
                            <span>Al menos un carácter especial</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Confirmar nueva contraseña -->
            <div>
                <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                    Confirmar Nueva Contraseña <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="password" 
                           id="new_password_confirmation" 
                           name="new_password_confirmation" 
                           class="form-input w-full px-3 py-2 pr-10 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 <?= isset($errors['new_password_confirmation']) ? 'border-red-500' : '' ?>"
                           placeholder="Confirma la nueva contraseña"
                           required>
                    <button type="button" 
                            class="absolute inset-y-0 right-0 pr-3 flex items-center"
                            onclick="togglePasswordVisibility('new_password_confirmation')">
                        <i class="bi bi-eye text-gray-400 hover:text-gray-600" id="new_password_confirmation_icon"></i>
                    </button>
                </div>
                <?php if (isset($errors['new_password_confirmation'])): ?>
                    <p class="mt-1 text-sm text-red-600">
                        <i class="bi bi-exclamation-circle mr-1"></i>
                        <?= $this->e($errors['new_password_confirmation']) ?>
                    </p>
                <?php endif; ?>
                
                <!-- Indicador de coincidencia -->
                <div id="password-match-indicator" class="mt-2 hidden">
                    <div class="flex items-center space-x-2">
                        <i class="bi bi-check-circle text-green-500" id="match-icon"></i>
                        <span id="match-text" class="text-xs text-green-600"></span>
                    </div>
                </div>
            </div>

            <!-- Opciones adicionales -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h4 class="text-sm font-medium text-blue-900 mb-2">Opciones Adicionales</h4>
                <div class="space-y-2">
                    <label class="flex items-center space-x-3">
                        <input type="checkbox" 
                               id="force_password_change" 
                               name="force_password_change" 
                               value="1"
                               class="form-checkbox text-blue-600">
                        <span class="text-sm text-blue-800">
                            Forzar cambio de contraseña en el próximo login
                        </span>
                    </label>
                    <label class="flex items-center space-x-3">
                        <input type="checkbox" 
                               id="notify_user" 
                               name="notify_user" 
                               value="1"
                               class="form-checkbox text-blue-600"
                               checked>
                        <span class="text-sm text-blue-800">
                            Notificar al usuario por email sobre el cambio
                        </span>
                    </label>
                </div>
            </div>

            <!-- Botones de acción -->
            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="/users/profiles/<?= $user->id ?>" 
                   class="bg-gray-100 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-200 transition-colors">
                    Cancelar
                </a>
                <button type="submit" 
                        id="change-password-btn"
                        class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                    <i class="bi bi-key mr-2"></i>
                    Cambiar Contraseña
                </button>
            </div>
        </form>
    </div>
</div>
<?php stop(); ?>

<?php start('scripts'); ?>
<!-- JavaScript para funcionalidad del formulario -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const newPasswordInput = document.getElementById('new_password');
    const confirmPasswordInput = document.getElementById('new_password_confirmation');
    const changePasswordBtn = document.getElementById('change-password-btn');
    const strengthBar = document.getElementById('password-strength-bar');
    const strengthText = document.getElementById('password-strength-text');
    const matchIndicator = document.getElementById('password-match-indicator');
    const matchIcon = document.getElementById('match-icon');
    const matchText = document.getElementById('match-text');

    // Validación de fortaleza de contraseña
    newPasswordInput.addEventListener('input', function() {
        const password = this.value;
        const strength = calculatePasswordStrength(password);
        updatePasswordStrength(strength);
        updatePasswordRequirements(password);
        checkPasswordMatch();
    });

    // Validación de coincidencia de contraseñas
    confirmPasswordInput.addEventListener('input', function() {
        checkPasswordMatch();
    });

    // Validación del formulario antes del envío
    document.querySelector('form').addEventListener('submit', function(e) {
        const newPassword = newPasswordInput.value;
        const confirmPassword = confirmPasswordInput.value;
        
        if (newPassword !== confirmPassword) {
            e.preventDefault();
            showAlert('error', 'Las contraseñas no coinciden.');
            return;
        }
        
        if (calculatePasswordStrength(newPassword) < 3) {
            e.preventDefault();
            showAlert('error', 'La contraseña es muy débil. Por favor, usa una contraseña más segura.');
            return;
        }
        
        // Confirmación final
        if (!confirm('¿Estás seguro de que quieres cambiar la contraseña de este usuario?')) {
            e.preventDefault();
        }
    });

    function calculatePasswordStrength(password) {
        let strength = 0;
        
        if (password.length >= 8) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[a-z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^A-Za-z0-9]/.test(password)) strength++;
        
        return strength;
    }

    function updatePasswordStrength(strength) {
        const percentages = [0, 20, 40, 60, 80, 100];
        const colors = ['bg-red-500', 'bg-red-500', 'bg-yellow-500', 'bg-yellow-500', 'bg-green-500', 'bg-green-500'];
        const texts = ['Muy débil', 'Débil', 'Regular', 'Buena', 'Muy buena', 'Excelente'];
        
        strengthBar.style.width = percentages[strength] + '%';
        strengthBar.className = 'h-2 rounded-full transition-all duration-300 ' + colors[strength];
        strengthText.textContent = texts[strength];
        strengthText.className = strength >= 3 ? 'text-xs text-green-600' : 'text-xs text-red-600';
    }

    function updatePasswordRequirements(password) {
        const requirements = {
            length: password.length >= 8,
            uppercase: /[A-Z]/.test(password),
            lowercase: /[a-z]/.test(password),
            number: /[0-9]/.test(password),
            special: /[^A-Za-z0-9]/.test(password)
        };

        Object.keys(requirements).forEach(req => {
            const icon = document.getElementById('req-' + req);
            if (requirements[req]) {
                icon.className = 'bi bi-check-circle text-green-500';
            } else {
                icon.className = 'bi bi-check-circle text-gray-300';
            }
        });
    }

    function checkPasswordMatch() {
        const newPassword = newPasswordInput.value;
        const confirmPassword = confirmPasswordInput.value;
        
        if (confirmPassword.length === 0) {
            matchIndicator.classList.add('hidden');
            return;
        }
        
        matchIndicator.classList.remove('hidden');
        
        if (newPassword === confirmPassword) {
            matchIcon.className = 'bi bi-check-circle text-green-500';
            matchText.textContent = 'Las contraseñas coinciden';
            matchText.className = 'text-xs text-green-600';
        } else {
            matchIcon.className = 'bi bi-x-circle text-red-500';
            matchText.textContent = 'Las contraseñas no coinciden';
            matchText.className = 'text-xs text-red-600';
        }
    }

    function showAlert(type, message) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: type,
                title: type === 'error' ? 'Error' : 'Éxito',
                text: message,
                confirmButtonText: 'Entendido'
            });
        } else {
            alert(message);
        }
    }
});

// Función global para mostrar/ocultar contraseñas
function togglePasswordVisibility(inputId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(inputId + '_icon');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash text-gray-400 hover:text-gray-600';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye text-gray-400 hover:text-gray-600';
    }
}
</script>
<?php stop(); ?>
