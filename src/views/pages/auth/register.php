<?php $this->layout('layouts/guest', ['title' => 'Crear Cuenta - NovaSolutions']) ?>

<?php $this->start('styles') ?>
<link rel="stylesheet" href="<?= $this->asset('css/register.css') ?>">
<?php $this->stop() ?>

<?php $this->start('main_content') ?>
<div class="auth-container">
    <!-- Subtle Geometric Accents -->
    <div class="geometric-accent"></div>
    <div class="geometric-accent"></div>
    <div class="geometric-accent"></div>

    <div class="auth-card auth-card-register">
        <!-- Header -->
        <div class="auth-header">
            <h1>Crear una cuenta</h1>
            <p>
                ¿Ya tienes una cuenta?
                <a href="<?= url('/login') ?>">Inicia sesión aquí</a>
            </p>
        </div>

        <!-- Alert Container -->
        <div id="alert-container" aria-live="polite" aria-atomic="true">
            <?php
            // Get flash messages
            $flashMessages = $this->flash();
            foreach ($flashMessages as $flash): ?>
                <div class="auth-alert auth-alert-<?= $this->e($flash['type']) ?> alert-dismissible fade show" role="alert">
                    <?= $this->e($flash['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            <?php endforeach; ?>

            <?php
            // Validation errors are now handled by JavaScript per field
            // No need to show them as a list at the top
            ?>
        </div>

        <!-- Register Form -->
        <form id="registerForm" action="<?= url('/register') ?>" method="POST" novalidate class="needs-validation" autocomplete="on" aria-label="Formulario de registro">
            <?= csrf_field() ?>

            <!-- Personal Information Section -->
            <div class="auth-form-grid">
                <div class="auth-form-group">
                    <label for="nombre" class="auth-form-label">Nombre <span class="text-red-500">*</span></label>
                    <input
                        type="text"
                        class="auth-form-control <?= !empty($errors['nombre']) ? 'is-invalid' : '' ?>"
                        id="nombre"
                        name="nombre"
                        placeholder="Tu nombre"
                        value="<?= e(old('nombre', '')) ?>"
                        autofocus>
                    <?php if (hasError('nombre')): ?>
                        <div class="auth-error-message php-error" style="display: block;">
                            <i class="bi bi-exclamation-circle" style="margin-right: 6px;"></i>
                            <?= error('nombre') ?>
                        </div>
                    <?php else: ?>
                        <div class="auth-error-message js-error" style="display: none;"></div>
                    <?php endif; ?>
                </div>

                <div class="auth-form-group">
                    <label for="apellido" class="auth-form-label">Apellido <span class="text-red-500">*</span></label>
                    <input
                        type="text"
                        class="auth-form-control <?= !empty($errors['apellido']) ? 'is-invalid' : '' ?>"
                        id="apellido"
                        name="apellido"
                        placeholder="Tu apellido"
                        value="<?= e(old('apellido', '')) ?>"
>
                    <?php if (hasError('apellido')): ?>
                        <div class="auth-error-message php-error" style="display: block;">
                            <i class="bi bi-exclamation-circle" style="margin-right: 6px;"></i>
                            <?= error('apellido') ?>
                        </div>
                    <?php else: ?>
                        <div class="auth-error-message js-error" style="display: none;"></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="auth-form-group auth-form-grid-full">
                <label for="email" class="auth-form-label">Correo electrónico <span class="text-red-500">*</span></label>
                <input
                    type="email"
                    class="auth-form-control <?= !empty($errors['email']) ? 'is-invalid' : '' ?>"
                    id="email"
                    name="email"
                    placeholder="tu@email.com"
                    value="<?= e(old('email', '')) ?>"
>
                <?php if (hasError('email')): ?>
                    <div class="auth-error-message php-error" style="display: block;">
                        <i class="bi bi-exclamation-circle" style="margin-right: 6px;"></i>
                        <?= error('email') ?>
                    </div>
                <?php else: ?>
                    <div class="auth-error-message js-error" style="display: none;"></div>
                <?php endif; ?>
            </div>

            <!-- Password Section -->
            <div class="auth-form-grid">
                <div class="auth-form-group">
                    <label for="password" class="auth-form-label">Contraseña <span class="text-red-500">*</span></label>
                    <input
                        type="password"
                        class="auth-form-control <?= !empty($errors['password']) ? 'is-invalid' : '' ?>"
                        id="password"
                        name="password"
                        placeholder="Mínimo 8 caracteres"
                        minlength="8">
                    <?php if (hasError('password')): ?>
                        <div class="auth-error-message php-error" style="display: block;">
                            <i class="bi bi-exclamation-circle" style="margin-right: 6px;"></i>
                            <?= error('password') ?>
                        </div>
                    <?php else: ?>
                        <div class="auth-error-message js-error" style="display: none;"></div>
                    <?php endif; ?>
                </div>

                <div class="auth-form-group">
                    <label for="password_confirmation" class="auth-form-label">Confirmar contraseña <span class="text-red-500">*</span></label>
                    <input
                        type="password"
                        class="auth-form-control"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Repite tu contraseña"
                        minlength="8">
                    <div class="auth-error-message js-error" style="display: none;"></div>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="auth-form-grid">
                <div class="auth-form-group">
                    <label for="telefono" class="auth-form-label optional">Celular</label>
                    <input
                        type="tel"
                        class="auth-form-control <?= !empty($errors['telefono']) ? 'is-invalid' : '' ?>"
                        id="telefono"
                        name="telefono"
                        placeholder="809-123-4567"
                        value="<?= e(old('telefono', '')) ?>">
                    <?php if (hasError('telefono')): ?>
                        <div class="auth-error-message php-error" style="display: block;">
                            <i class="bi bi-exclamation-circle" style="margin-right: 6px;"></i>
                            <?= error('telefono') ?>
                        </div>
                    <?php else: ?>
                        <div class="auth-error-message php-error" style="display: none;"></div>
                    <?php endif; ?>
                </div>

                <div class="auth-form-group">
                    <label for="fecha_nac" class="auth-form-label optional">Fecha de nacimiento</label>
                    <input
                        type="date"
                        class="auth-form-control <?= !empty($errors['fecha_nac']) ? 'is-invalid' : '' ?>"
                        id="fecha_nac"
                        name="fecha_nac"
                        value="<?= e(old('fecha_nac', '')) ?>"
                        max="<?= date('Y-m-d') ?>">
                    <?php if (hasError('fecha_nac')): ?>
                        <div class="auth-error-message php-error" style="display: block;">
                            <i class="bi bi-exclamation-circle" style="margin-right: 6px;"></i>
                            <?= error('fecha_nac') ?>
                        </div>
                    <?php else: ?>
                        <div class="auth-error-message php-error" style="display: none;"></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="auth-form-grid">
                <div class="auth-form-group">
                    <label for="sexo" class="auth-form-label optional">Sexo</label>
                    <div class="w-full">
                        <div x-data="firenzeiSelect({
                            options: [
                                {value: 'M', text: '👨 Masculino', icon: ''},
                                {value: 'F', text: '👩 Femenino', icon: ''},
                                {value: 'O', text: '🧑 Otro', icon: ''}
                            ],
                            placeholder: 'Seleccionar sexo',
                            name: 'sexo',
                            id: 'sexo',
                            value: '<?= old('sexo', '') ?>',
                            searchable: false,
                            clearable: false
                        })" class="relative">
                        <!-- Button -->
                        <button type="button"
                                @click="toggle()" 
                                @keydown.arrow-down.prevent="open(); focusNext()"
                                @keydown.arrow-up.prevent="open(); focusPrev()" 
                                @keydown.enter.prevent="toggle()"
                                @keydown.escape="close()"
                                class="block w-full pl-3 pr-10 py-2.5 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm bg-white text-gray-900 cursor-pointer transition-all duration-200 hover:border-gray-400"
                                :class="{
                                    'ring-2 ring-blue-500 border-blue-500': isOpen,
                                    'bg-gray-50 text-gray-500 cursor-not-allowed': disabled
                                }"
                                :disabled="disabled">
                            <span class="flex items-center">
                                <span x-show="selectedOption && selectedOption?.icon" x-html="selectedOption?.icon" class="mr-2"></span>
                                <span x-text="selectedOption ? selectedOption.text : placeholder"
                                      :class="{'text-gray-400': !selectedOption, 'text-gray-900': selectedOption}"></span>
                            </span>
                            <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="bi bi-chevron-down text-gray-400 transition-transform duration-200" :class="{'rotate-180': isOpen}"></i>
                            </span>
                        </button>

                        <!-- Hidden input for form submission -->
                        <input type="hidden" :name="name" :value="selectedOption ? selectedOption.value : ''" />

                        <!-- Dropdown -->
                        <div x-show="isOpen" 
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             @click.away="close()"
                             class="absolute z-50 mt-1 w-full bg-white shadow-lg max-h-60 rounded-lg py-1 text-base ring-1 ring-black/5 overflow-auto focus:outline-none">
                            <template x-for="(option, index) in filteredOptions" :key="option.value">
                                <div @click="select(option)" 
                                     @mouseenter="focusedIndex = index" 
                                     class="cursor-pointer select-none relative py-3 px-4 hover:bg-blue-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                     :class="{
                                         'bg-blue-100 text-blue-900': focusedIndex === index,
                                         'bg-blue-50 text-blue-800': selectedOption && selectedOption.value === option.value
                                     }">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <span x-show="option.icon" x-html="option.icon" class="mr-3 text-lg"></span>
                                            <span x-text="option.text" class="text-sm font-medium text-gray-900"></span>
                                        </div>
                                        <span x-show="selectedOption && selectedOption.value === option.value" class="text-blue-600">
                                            <i class="bi bi-check"></i>
                                        </span>
                                    </div>
                                </div>
                            </template>
                        </div>
                        </div>
                    </div>
                    <?php if (hasError('sexo')): ?>
                        <div class="auth-error-message php-error" style="display: block;">
                            <i class="bi bi-exclamation-circle" style="margin-right: 6px;"></i>
                            <?= error('sexo') ?>
                        </div>
                    <?php else: ?>
                        <div class="auth-error-message php-error" style="display: none;"></div>
                    <?php endif; ?>
                </div>

                <div class="auth-form-group">
                    <label for="estado_civil" class="auth-form-label optional">Estado civil</label>
                    <div class="w-full">
                        <div x-data="firenzeiSelect({
                            options: [
                                {value: 'soltero', text: '💍 Soltero/a', icon: ''},
                                {value: 'casado', text: '👫 Casado/a', icon: ''},
                                {value: 'divorciado', text: '💔 Divorciado/a', icon: ''},
                                {value: 'viudo', text: '🖤 Viudo/a', icon: ''},
                                {value: 'union_libre', text: '🤝 Unión libre', icon: ''}
                            ],
                            placeholder: 'Seleccionar estado civil',
                            name: 'estado_civil',
                            id: 'estado_civil',
                            value: '<?= old('estado_civil', '') ?>',
                            searchable: false,
                            clearable: false
                        })" class="relative">
                        <!-- Button -->
                        <button type="button"
                                @click="toggle()" 
                                @keydown.arrow-down.prevent="open(); focusNext()"
                                @keydown.arrow-up.prevent="open(); focusPrev()" 
                                @keydown.enter.prevent="toggle()"
                                @keydown.escape="close()"
                                class="block w-full pl-3 pr-10 py-2.5 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm bg-white text-gray-900 cursor-pointer transition-all duration-200 hover:border-gray-400"
                                :class="{
                                    'ring-2 ring-blue-500 border-blue-500': isOpen,
                                    'bg-gray-50 text-gray-500 cursor-not-allowed': disabled
                                }"
                                :disabled="disabled">
                            <span class="flex items-center">
                                <span x-show="selectedOption && selectedOption?.icon" x-html="selectedOption?.icon" class="mr-2"></span>
                                <span x-text="selectedOption ? selectedOption.text : placeholder"
                                      :class="{'text-gray-400': !selectedOption, 'text-gray-900': selectedOption}"></span>
                            </span>
                            <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="bi bi-chevron-down text-gray-400 transition-transform duration-200" :class="{'rotate-180': isOpen}"></i>
                            </span>
                        </button>

                        <!-- Hidden input for form submission -->
                        <input type="hidden" :name="name" :value="selectedOption ? selectedOption.value : ''" />

                        <!-- Dropdown -->
                        <div x-show="isOpen" 
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             @click.away="close()"
                             class="absolute z-50 mt-1 w-full bg-white shadow-lg max-h-60 rounded-lg py-1 text-base ring-1 ring-black/5 overflow-auto focus:outline-none">
                            <template x-for="(option, index) in filteredOptions" :key="option.value">
                                <div @click="select(option)" 
                                     @mouseenter="focusedIndex = index" 
                                     class="cursor-pointer select-none relative py-3 px-4 hover:bg-blue-50 transition-colors duration-150 border-b border-gray-100 last:border-b-0"
                                     :class="{
                                         'bg-blue-100 text-blue-900': focusedIndex === index,
                                         'bg-blue-50 text-blue-800': selectedOption && selectedOption.value === option.value
                                     }">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <span x-show="option.icon" x-html="option.icon" class="mr-3 text-lg"></span>
                                            <span x-text="option.text" class="text-sm font-medium text-gray-900"></span>
                                        </div>
                                        <span x-show="selectedOption && selectedOption.value === option.value" class="text-blue-600">
                                            <i class="bi bi-check"></i>
                                        </span>
                                    </div>
                                </div>
                            </template>
                        </div>
                        </div>
                    </div>
                    <?php if (hasError('estado_civil')): ?>
                        <div class="auth-error-message php-error" style="display: block;">
                            <i class="bi bi-exclamation-circle" style="margin-right: 6px;"></i>
                            <?= error('estado_civil') ?>
                        </div>
                    <?php else: ?>
                        <div class="auth-error-message php-error" style="display: none;"></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Terms and Conditions Card -->
            <div class="auth-terms-card">
                <div class="auth-terms-header">
                    <i class="bi bi-shield-check"></i>
                    <h3>Términos y Condiciones</h3>
                </div>
                <div class="auth-terms-content">
                    <p>Al crear una cuenta, aceptas nuestros términos de servicio y política de privacidad.</p>
                    <div class="auth-terms-checkbox-container">
                        <input type="checkbox" id="terms" name="terms" class="auth-terms-checkbox" <?= old('terms', true) ? 'checked' : '' ?>>
                        <label for="terms" class="auth-terms-label">
                            <span class="auth-terms-checkmark"></span>
                            <span class="auth-terms-text">
                                Acepto los <a href="<?= url('/terms') ?>" target="_blank" class="auth-terms-link">términos y condiciones</a> y la <a href="<?= url('/privacy') ?>" target="_blank" class="auth-terms-link">política de privacidad</a> <span class="text-red-500">*</span>
                            </span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="auth-submit-btn" id="submitBtn">
                <i class="bi bi-person-plus"></i>
                <span class="submit-text">Crear mi cuenta</span>
            </button>
        </form>
    </div>
</div>
<?php $this->stop() ?>

<?php $this->start('scripts') ?>
<!-- Register JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🔧 Inicializando validación para register...');
    
    const registerForm = document.getElementById('registerForm');
    const submitBtn = document.getElementById('submitBtn');
    const submitText = submitBtn.querySelector('.submit-text');
    
    // Función para mostrar errores JavaScript con efectos UX
    function showFieldError(fieldName, message) {
        console.log('🚨 Mostrando error para:', fieldName, 'mensaje:', message);
        
        const input = registerForm.querySelector(`[name="${fieldName}"]`);
        if (!input) return;

        // Agregar clase is-invalid con efecto visual
        input.classList.add('is-invalid');
        
        // Efecto de vibración sutil
        input.style.animation = 'error-shake 0.5s ease-in-out';
        
        // Encontrar el contenedor del grupo de formulario
        const formGroup = input.closest('.auth-form-group');
        if (!formGroup) return;
        
        // Buscar el div de error JavaScript (no PHP)
        let errorDiv = formGroup.querySelector('.auth-error-message.js-error');
        
        if (!errorDiv) {
            // Crear nuevo div si no existe
            errorDiv = document.createElement('div');
            errorDiv.className = 'auth-error-message js-error';
            
            // Insertar después del input o del div.relative (en caso de password)
            const relativeDiv = input.parentNode.classList.contains('relative') ? input.parentNode : input;
            relativeDiv.parentNode.insertBefore(errorDiv, relativeDiv.nextSibling);
        }
        
        // Mostrar mensaje de error con animación
        errorDiv.innerHTML = `<i class="bi bi-exclamation-circle" style="margin-right: 6px;"></i>${message}`;
        errorDiv.style.display = 'block';
        errorDiv.style.color = '#ff6b6b';
        errorDiv.style.fontSize = '0.875rem';
        errorDiv.style.marginTop = '0.25rem';
        errorDiv.style.fontWeight = '500';
        errorDiv.style.animation = 'error-fade-in 0.3s ease-out';
        
        // Limpiar animación después de que termine
        setTimeout(() => {
            input.style.animation = '';
        }, 500);
        
        console.log('✅ Error mostrado para', fieldName);
    }

    // Función para limpiar errores JavaScript
    function clearFieldError(fieldName) {
        const input = registerForm.querySelector(`[name="${fieldName}"]`);
        if (!input) return;

        // Remover clase is-invalid y agregar efecto de éxito
        input.classList.remove('is-invalid');
        
        // Efecto de éxito sutil
        if (input.value.trim() !== '') {
            input.classList.add('is-valid');
            input.style.borderColor = 'rgba(34, 197, 94, 0.5)';
            input.style.boxShadow = '0 0 0 3px rgba(34, 197, 94, 0.1)';
            
            // Remover efecto de éxito después de 2 segundos
            setTimeout(() => {
                input.classList.remove('is-valid');
                input.style.borderColor = '';
                input.style.boxShadow = '';
            }, 2000);
        }
        
        // Encontrar el contenedor del grupo de formulario
        const formGroup = input.closest('.auth-form-group');
        if (!formGroup) return;
        
        // Ocultar solo errores JavaScript
        const jsErrorDiv = formGroup.querySelector('.auth-error-message.js-error');
        if (jsErrorDiv) {
            jsErrorDiv.textContent = '';
            jsErrorDiv.style.display = 'none';
        }
        
        console.log('✅ Error limpiado para', fieldName);
    }

    // Función para limpiar todos los errores JavaScript
    function clearAllErrors() {
        const jsErrors = registerForm.querySelectorAll('.auth-error-message.js-error');
        jsErrors.forEach(errorDiv => {
            errorDiv.textContent = '';
            errorDiv.style.display = 'none';
        });
        
        const inputs = registerForm.querySelectorAll('.auth-form-control');
        inputs.forEach(input => {
            input.classList.remove('is-invalid');
        });
    }

    // Función para validar email
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    // Función para validar nombres y apellidos
    function isValidName(name) {
        // Permitir letras, espacios, guiones, apostrofes y acentos
        const nameRegex = /^[a-zA-ZÀ-ÿ\u00f1\u00d1\s\-']+$/;
        return nameRegex.test(name);
    }

    // Función para verificar si tiene al menos una letra
    function hasValidCharacters(text) {
        return /[a-zA-ZÀ-ÿ\u00f1\u00d1]/.test(text);
    }

    // Función para validar campo individual
    function validateField(fieldName, value) {
        console.log('🔍 Validando campo:', fieldName);
        
        // No limpiar automáticamente, solo validar
        if (!value || value.trim() === '') {
            if (fieldName === 'nombre') {
                showFieldError(fieldName, 'El nombre es requerido');
                return false;
            } else if (fieldName === 'apellido') {
                showFieldError(fieldName, 'El apellido es requerido');
                return false;
            } else if (fieldName === 'email') {
                showFieldError(fieldName, 'El correo electrónico es requerido');
                return false;
            } else if (fieldName === 'password') {
                showFieldError(fieldName, 'La contraseña es requerida');
                return false;
            } else if (fieldName === 'password_confirmation') {
                showFieldError(fieldName, 'La confirmación de contraseña es requerida');
                return false;
            }
        }
        
        if (fieldName === 'nombre' && value) {
            if (value.length < 2) {
                showFieldError(fieldName, 'El nombre debe tener al menos 2 caracteres');
                return false;
            }
            if (value.length > 50) {
                showFieldError(fieldName, 'El nombre no puede exceder 50 caracteres');
                return false;
            }
            if (!isValidName(value)) {
                showFieldError(fieldName, 'El nombre solo puede contener letras, espacios, guiones y apostrofes');
                return false;
            }
            if (!hasValidCharacters(value)) {
                showFieldError(fieldName, 'El nombre debe tener al menos una letra');
                return false;
            }
        }
        
        if (fieldName === 'apellido' && value) {
            if (value.length < 2) {
                showFieldError(fieldName, 'El apellido debe tener al menos 2 caracteres');
                return false;
            }
            if (value.length > 50) {
                showFieldError(fieldName, 'El apellido no puede exceder 50 caracteres');
                return false;
            }
            if (!isValidName(value)) {
                showFieldError(fieldName, 'El apellido solo puede contener letras, espacios, guiones y apostrofes');
                return false;
            }
            if (!hasValidCharacters(value)) {
                showFieldError(fieldName, 'El apellido debe tener al menos una letra');
                return false;
            }
        }
        
        if (fieldName === 'email' && value) {
            if (!isValidEmail(value)) {
                showFieldError(fieldName, 'El correo electrónico no es válido');
                return false;
            }
            if (value.length > 100) {
                showFieldError(fieldName, 'El correo electrónico no puede exceder 100 caracteres');
                return false;
            }
        }
        
        if (fieldName === 'password' && value) {
            if (value.length < 8) {
                showFieldError(fieldName, 'La contraseña debe tener al menos 8 caracteres');
                return false;
            }
            if (value.length > 100) {
                showFieldError(fieldName, 'La contraseña no puede exceder 100 caracteres');
                return false;
            }
        }
        
        if (fieldName === 'password_confirmation' && value) {
            const passwordValue = registerForm.querySelector('[name="password"]').value;
            if (value !== passwordValue) {
                showFieldError(fieldName, 'Las contraseñas no coinciden');
                return false;
            }
        }
        
        // Si llegamos aquí, el campo es válido
        clearFieldError(fieldName);
        return true;
    }

    // Event listeners para validación en tiempo real
    const inputs = registerForm.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        if (input.type === 'submit') return;
        
        const fieldName = input.name;
        if (!fieldName) return;
        
        // Limpiar error al hacer focus
        input.addEventListener('focus', function() {
            clearFieldError(fieldName);
        });

        // Validar al perder el focus
        input.addEventListener('blur', function() {
            if (this.value.trim() !== '') {
                validateField(fieldName, this.value);
            }
        });

        // Validar mientras escribe (con debounce)
        let timeout;
        input.addEventListener('input', function() {
            clearTimeout(timeout);
            clearFieldError(fieldName); // Limpiar error mientras escribe
            
            timeout = setTimeout(() => {
                if (this.value.trim() !== '') {
                    validateField(fieldName, this.value);
                }
            }, 1000);
        });
    });

    // Form submission handling
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            console.log('📝 Validando formulario de registro...');
            
            // Limpiar todos los errores JavaScript antes de validar
            clearAllErrors();
            
            let isValid = true;
            
            // Validar todos los campos requeridos
            const requiredFields = ['nombre', 'apellido', 'email', 'password', 'password_confirmation'];
            requiredFields.forEach(fieldName => {
                const input = registerForm.querySelector(`[name="${fieldName}"]`);
                if (input && !validateField(fieldName, input.value)) {
                    isValid = false;
                }
            });
            
            if (!isValid) {
                console.log('❌ Formulario inválido, previniendo envío');
                e.preventDefault();
                
                // Enfocar el primer campo con error
                const firstInvalidInput = registerForm.querySelector('.is-invalid');
                if (firstInvalidInput) {
                    firstInvalidInput.focus();
                }
                
                return false;
            }
            
            console.log('✅ Formulario válido, enviando...');
            
            // Mostrar estado de carga con efectos visuales
            if (submitBtn && submitText) {
                submitBtn.disabled = true;
                submitBtn.classList.add('loading');
                submitText.textContent = 'Creando cuenta...';
                
                // Efecto de pulso en el botón
                submitBtn.style.animation = 'pulse 1.5s ease-in-out infinite';
            }
            
            // Deshabilitar el formulario con efectos
            const formInputs = registerForm.querySelectorAll('input, button');
            formInputs.forEach(input => {
                if (input.type !== 'submit') {
                    input.disabled = true;
                    input.style.opacity = '0.6';
                    input.style.cursor = 'not-allowed';
                }
            });
        });
    }

    });
    </script>
<?php $this->stop() ?>