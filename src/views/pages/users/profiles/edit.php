<?php
/**
 * Vista de edición de perfil de usuario
 * Para administradores que editan perfiles de otros usuarios
 */

// Obtener datos del usuario
$user = $user ?? null;
$errors = $errors ?? [];
$old = $old ?? [];

// Configurar variables para el layout
$title = 'Editar Perfil - ' . ($user->nombre ?? 'Usuario') . ' - Panel de Control';
$headerTitle = 'Editar Perfil de Usuario';
$headerDescription = 'Modificar información del usuario ' . ($user->nombre ?? '');
?>

<?php layout('layouts/main', [
    'title' => $title,
    'headerTitle' => $headerTitle,
    'headerDescription' => $headerDescription
]); ?>

<?php start('main_content'); ?>
<div class="max-w-4xl mx-auto">
    <div class="bg-white shadow rounded-lg">
        <!-- Header del formulario -->
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Información del Usuario</h3>
                    <p class="text-sm text-gray-500">Modifica los datos del perfil de usuario</p>
                    <!-- Breadcrumb Manual -->
                    <div class="flex items-center text-sm text-gray-500 mt-3">
                        <?= breadcrumb_manual([
                            ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                            ['text' => 'Usuarios', 'url' => '/users'],
                            ['text' => 'Perfiles', 'url' => '/users/profiles'],
                            ['text' => 'Editar', 'url' => null]
                        ]) ?>
                    </div>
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

        <!-- Formulario de edición -->
        <form action="/users/profiles/<?= $user->id ?>/update" method="POST" class="p-6 space-y-6" enctype="multipart/form-data">
            <?= csrf_token() ?>
            
            <!-- Información Personal -->
            <div>
                <h4 class="text-md font-medium text-gray-900 mb-4">Información Personal</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nombre -->
                    <div>
                        <label for="nombre" class="block text-sm font-medium text-gray-700 mb-2">
                            Nombre <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="nombre" 
                               name="nombre" 
                               value="<?= $this->e($old['nombre'] ?? $user->nombre ?? '') ?>"
                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 <?= isset($errors['nombre']) ? 'border-red-500' : '' ?>"
                               placeholder="Ingresa el nombre"
                               required>
                        <?php if (isset($errors['nombre'])): ?>
                            <p class="mt-1 text-sm text-red-600">
                                <i class="bi bi-exclamation-circle mr-1"></i>
                                <?= $this->e($errors['nombre']) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Apellido -->
                    <div>
                        <label for="apellido" class="block text-sm font-medium text-gray-700 mb-2">
                            Apellido <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="apellido" 
                               name="apellido" 
                               value="<?= $this->e($old['apellido'] ?? $user->apellido ?? '') ?>"
                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 <?= isset($errors['apellido']) ? 'border-red-500' : '' ?>"
                               placeholder="Ingresa el apellido"
                               required>
                        <?php if (isset($errors['apellido'])): ?>
                            <p class="mt-1 text-sm text-red-600">
                                <i class="bi bi-exclamation-circle mr-1"></i>
                                <?= $this->e($errors['apellido']) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Correo Electrónico <span class="text-red-500">*</span>
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="<?= $this->e($old['email'] ?? $user->email ?? '') ?>"
                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 <?= isset($errors['email']) ? 'border-red-500' : '' ?>"
                               placeholder="usuario@ejemplo.com"
                               required>
                        <?php if (isset($errors['email'])): ?>
                            <p class="mt-1 text-sm text-red-600">
                                <i class="bi bi-exclamation-circle mr-1"></i>
                                <?= $this->e($errors['email']) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Teléfono -->
                    <div>
                        <label for="telefono" class="block text-sm font-medium text-gray-700 mb-2">
                            Teléfono
                        </label>
                        <input type="tel" 
                               id="telefono" 
                               name="telefono" 
                               value="<?= $this->e($old['telefono'] ?? $user->telefono ?? '') ?>"
                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 <?= isset($errors['telefono']) ? 'border-red-500' : '' ?>"
                               placeholder="+1 234 567 8900">
                        <?php if (isset($errors['telefono'])): ?>
                            <p class="mt-1 text-sm text-red-600">
                                <i class="bi bi-exclamation-circle mr-1"></i>
                                <?= $this->e($errors['telefono']) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Fecha de Nacimiento -->
                    <div>
                        <label for="fecha_nacimiento" class="block text-sm font-medium text-gray-700 mb-2">
                            Fecha de Nacimiento
                        </label>
                        <input type="date" 
                               id="fecha_nacimiento" 
                               name="fecha_nacimiento" 
                               value="<?= $old['fecha_nacimiento'] ?? $user->fecha_nacimiento ?? '' ?>"
                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 <?= isset($errors['fecha_nacimiento']) ? 'border-red-500' : '' ?>">
                        <?php if (isset($errors['fecha_nacimiento'])): ?>
                            <p class="mt-1 text-sm text-red-600">
                                <i class="bi bi-exclamation-circle mr-1"></i>
                                <?= $this->e($errors['fecha_nacimiento']) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Género -->
                    <div>
                        <label for="sexo" class="block text-sm font-medium text-gray-700 mb-2">
                            Género
                        </label>
                        <select id="sexo" 
                                name="sexo"
                                class="form-select w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 <?= isset($errors['sexo']) ? 'border-red-500' : '' ?>">
                            <option value="">Seleccionar género</option>
                            <option value="masculino" <?= ($old['sexo'] ?? $user->sexo ?? '') === 'masculino' ? 'selected' : '' ?>>Masculino</option>
                            <option value="femenino" <?= ($old['sexo'] ?? $user->sexo ?? '') === 'femenino' ? 'selected' : '' ?>>Femenino</option>
                            <option value="otro" <?= ($old['sexo'] ?? $user->sexo ?? '') === 'otro' ? 'selected' : '' ?>>Otro</option>
                            <option value="prefiero_no_decir" <?= ($old['sexo'] ?? $user->sexo ?? '') === 'prefiero_no_decir' ? 'selected' : '' ?>>Prefiero no decir</option>
                        </select>
                        <?php if (isset($errors['sexo'])): ?>
                            <p class="mt-1 text-sm text-red-600">
                                <i class="bi bi-exclamation-circle mr-1"></i>
                                <?= $this->e($errors['sexo']) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Información de Contacto -->
            <div>
                <h4 class="text-md font-medium text-gray-900 mb-4">Información de Contacto</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Dirección -->
                    <div class="md:col-span-2">
                        <label for="direccion" class="block text-sm font-medium text-gray-700 mb-2">
                            Dirección
                        </label>
                        <textarea id="direccion" 
                                  name="direccion" 
                                  rows="3"
                                  class="form-textarea w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 <?= isset($errors['direccion']) ? 'border-red-500' : '' ?>"
                                  placeholder="Ingresa la dirección completa"><?= $this->e($old['direccion'] ?? $user->direccion ?? '') ?></textarea>
                        <?php if (isset($errors['direccion'])): ?>
                            <p class="mt-1 text-sm text-red-600">
                                <i class="bi bi-exclamation-circle mr-1"></i>
                                <?= $this->e($errors['direccion']) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Ciudad -->
                    <div>
                        <label for="ciudad" class="block text-sm font-medium text-gray-700 mb-2">
                            Ciudad
                        </label>
                        <input type="text" 
                               id="ciudad" 
                               name="ciudad" 
                               value="<?= $this->e($old['ciudad'] ?? $user->ciudad ?? '') ?>"
                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 <?= isset($errors['ciudad']) ? 'border-red-500' : '' ?>"
                               placeholder="Ingresa la ciudad">
                        <?php if (isset($errors['ciudad'])): ?>
                            <p class="mt-1 text-sm text-red-600">
                                <i class="bi bi-exclamation-circle mr-1"></i>
                                <?= $this->e($errors['ciudad']) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Código Postal -->
                    <div>
                        <label for="codigo_postal" class="block text-sm font-medium text-gray-700 mb-2">
                            Código Postal
                        </label>
                        <input type="text" 
                               id="codigo_postal" 
                               name="codigo_postal" 
                               value="<?= $this->e($old['codigo_postal'] ?? $user->codigo_postal ?? '') ?>"
                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 <?= isset($errors['codigo_postal']) ? 'border-red-500' : '' ?>"
                               placeholder="12345">
                        <?php if (isset($errors['codigo_postal'])): ?>
                            <p class="mt-1 text-sm text-red-600">
                                <i class="bi bi-exclamation-circle mr-1"></i>
                                <?= $this->e($errors['codigo_postal']) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Configuración de Cuenta -->
            <div>
                <h4 class="text-md font-medium text-gray-900 mb-4">Configuración de Cuenta</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Estado -->
                    <div>
                        <label for="estado" class="block text-sm font-medium text-gray-700 mb-2">
                            Estado de la Cuenta <span class="text-red-500">*</span>
                        </label>
                        <select id="estado" 
                                name="estado"
                                class="form-select w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 <?= isset($errors['estado']) ? 'border-red-500' : '' ?>"
                                required>
                            <option value="activo" <?= ($old['estado'] ?? $user->estado ?? '') === 'activo' ? 'selected' : '' ?>>Activo</option>
                            <option value="inactivo" <?= ($old['estado'] ?? $user->estado ?? '') === 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
                            <option value="suspendido" <?= ($old['estado'] ?? $user->estado ?? '') === 'suspendido' ? 'selected' : '' ?>>Suspendido</option>
                        </select>
                        <?php if (isset($errors['estado'])): ?>
                            <p class="mt-1 text-sm text-red-600">
                                <i class="bi bi-exclamation-circle mr-1"></i>
                                <?= $this->e($errors['estado']) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Rol -->
                    <div>
                        <label for="rol" class="block text-sm font-medium text-gray-700 mb-2">
                            Rol de Usuario <span class="text-red-500">*</span>
                        </label>
                        <select id="rol" 
                                name="rol"
                                class="form-select w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 <?= isset($errors['rol']) ? 'border-red-500' : '' ?>"
                                required>
                            <option value="usuario" <?= ($old['rol'] ?? $user->rol ?? '') === 'usuario' ? 'selected' : '' ?>>Usuario</option>
                            <option value="moderador" <?= ($old['rol'] ?? $user->rol ?? '') === 'moderador' ? 'selected' : '' ?>>Moderador</option>
                            <option value="administrador" <?= ($old['rol'] ?? $user->rol ?? '') === 'administrador' ? 'selected' : '' ?>>Administrador</option>
                        </select>
                        <?php if (isset($errors['rol'])): ?>
                            <p class="mt-1 text-sm text-red-600">
                                <i class="bi bi-exclamation-circle mr-1"></i>
                                <?= $this->e($errors['rol']) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Email Verificado -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Estado del Email
                        </label>
                        <div class="flex items-center space-x-4">
                            <label class="inline-flex items-center">
                                <input type="radio" 
                                       name="email_verificado" 
                                       value="1" 
                                       <?= ($old['email_verificado'] ?? $user->email_verificado ?? false) ? 'checked' : '' ?>
                                       class="form-radio text-blue-600">
                                <span class="ml-2 text-sm text-gray-700">Verificado</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" 
                                       name="email_verificado" 
                                       value="0" 
                                       <?= !($old['email_verificado'] ?? $user->email_verificado ?? false) ? 'checked' : '' ?>
                                       class="form-radio text-blue-600">
                                <span class="ml-2 text-sm text-gray-700">No verificado</span>
                            </label>
                        </div>
                        <?php if (isset($errors['email_verificado'])): ?>
                            <p class="mt-1 text-sm text-red-600">
                                <i class="bi bi-exclamation-circle mr-1"></i>
                                <?= $this->e($errors['email_verificado']) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Botones de acción -->
            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="/users/profiles/<?= $user->id ?>" 
                   class="bg-gray-100 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-200 transition-colors">
                    Cancelar
                </a>
                <button type="submit" 
                        class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition-colors">
                    <i class="bi bi-check-lg mr-2"></i>
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</div>

<!-- JavaScript para funcionalidad del formulario -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validación en tiempo real
    const form = document.querySelector('form');
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
        
        input.addEventListener('input', function() {
            clearFieldError(this);
        });
    });
    
    // Validación del formulario antes del envío
    form.addEventListener('submit', function(e) {
        let isValid = true;
        
        inputs.forEach(input => {
            if (!validateField(input)) {
                isValid = false;
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            showAlert('error', 'Por favor, corrige los errores en el formulario antes de continuar.');
        }
    });
    
    function validateField(field) {
        const value = field.value.trim();
        const fieldName = field.name;
        let isValid = true;
        let message = '';
        
        // Validaciones básicas
        if (field.hasAttribute('required') && !value) {
            isValid = false;
            message = 'Este campo es requerido.';
        } else if (fieldName === 'email' && value && !isValidEmail(value)) {
            isValid = false;
            message = 'El formato del email no es válido.';
        } else if (fieldName === 'telefono' && value && !isValidPhone(value)) {
            isValid = false;
            message = 'El formato del teléfono no es válido.';
        }
        
        if (!isValid) {
            showFieldError(field, message);
        } else {
            clearFieldError(field);
        }
        
        return isValid;
    }
    
    function showFieldError(field, message) {
        field.classList.add('border-red-500');
        field.classList.remove('border-gray-300');
        
        let errorDiv = field.parentNode.querySelector('.field-error');
        if (!errorDiv) {
            errorDiv = document.createElement('p');
            errorDiv.className = 'field-error mt-1 text-sm text-red-600';
            field.parentNode.appendChild(errorDiv);
        }
        errorDiv.innerHTML = `<i class="bi bi-exclamation-circle mr-1"></i>${message}`;
    }
    
    function clearFieldError(field) {
        field.classList.remove('border-red-500');
        field.classList.add('border-gray-300');
        
        const errorDiv = field.parentNode.querySelector('.field-error');
        if (errorDiv) {
            errorDiv.remove();
        }
    }
    
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    
    function isValidPhone(phone) {
        const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
        return phoneRegex.test(phone.replace(/[\s\-\(\)]/g, ''));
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
</script>
<?php stop(); ?>
