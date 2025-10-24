<?php $this->layout('layouts/guest', ['title' => 'Iniciar Sesión - NovaSolutions']) ?>

<?php $this->start('styles') ?>
<link rel="stylesheet" href="<?= $this->asset('css/login.css') ?>">
<?php $this->stop() ?>

<?php $this->start('main_content') ?>
<div class="auth-container login-container">
    <!-- Fondo del Acuario -->
    <div class="aquarium-background"></div>

    <!-- Ondas de agua -->
    <div class="water-wave"></div>
    <div class="water-wave"></div>
    <div class="water-wave"></div>

    <!-- Burbujas -->
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>

    <!-- Partículas flotantes -->
    <div class="floating-particle"></div>
    <div class="floating-particle"></div>
    <div class="floating-particle"></div>

    <!-- Rayos de luz -->
    <div class="light-rays"></div>

    <div class="auth-card login-card">
        <!-- Header -->
        <div class="auth-header login-header">
            <h1>Iniciar Sesión</h1>
            <p>Ingresa tus credenciales para acceder a tu cuenta</p>
        </div>

        <!-- Alert Container -->
        <div id="alert-container" aria-live="polite" aria-atomic="true">
            <?php
            // Get flash messages
            $errorMessage = flash('error');
            $successMessage = flash('success');
            $warningMessage = flash('warning');
            $infoMessage = flash('info');
            
            if ($errorMessage): ?>
                <div class="auth-alert auth-alert-error alert-dismissible fade show" role="alert">
                    <?= e($errorMessage) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($successMessage): ?>
                <div class="auth-alert auth-alert-success alert-dismissible fade show" role="alert">
                    <?= e($successMessage) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($warningMessage): ?>
                <div class="auth-alert auth-alert-warning alert-dismissible fade show" role="alert">
                    <?= e($warningMessage) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($infoMessage): ?>
                <div class="auth-alert auth-alert-info alert-dismissible fade show" role="alert">
                    <?= e($infoMessage) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            <?php endif; ?>
        </div>

        <!-- Login Form -->
        <form id="loginForm" action="<?= url('/login') ?>" method="POST" novalidate class="needs-validation" autocomplete="on" aria-label="Formulario de inicio de sesión">
            <?= csrf_field() ?>

            <!-- Email Field -->
            <div class="auth-form-group">
                <label for="email" class="auth-form-label login-form-label">Correo electrónico <span class="text-red-500 hidden">*</span></label>
                <input
                    type="email"
                    class="auth-form-control login-form-control <?= !empty($errors['email']) ? 'is-invalid' : '' ?>"
                    id="email"
                    name="email"
                    placeholder="tu@email.com"
                    value="<?= e(old('email', '')) ?>"
                    autofocus
                >
                <?php if (hasError('email')): ?>
                    <div class="auth-error-message login-error-message php-error" style="display: block;">
                        <i class="bi bi-exclamation-circle" style="margin-right: 6px;"></i>
                        <?= error('email') ?>
                    </div>
                <?php else: ?>
                    <div class="auth-error-message login-error-message js-error" style="display: none;"></div>
                <?php endif; ?>
            </div>

            <!-- Password Field -->
            <div class="auth-form-group">
                <label for="password" class="auth-form-label login-form-label">Contraseña <span class="text-red-500 hidden">*</span></label>
                <div class="relative">
                    <input
                        type="password"
                        class="auth-form-control login-form-control <?= !empty($errors['password']) ? 'is-invalid' : '' ?>"
                        id="password"
                        name="password"
                        placeholder="Tu contraseña"
                    >
                    <button type="button" id="togglePassword" class="auth-password-toggle login-password-toggle" aria-label="Mostrar contraseña">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <?php if (hasError('password')): ?>
                    <div class="auth-error-message login-error-message php-error" style="display: block;">
                        <i class="bi bi-exclamation-circle" style="margin-right: 6px;"></i>
                        <?= error('password') ?>
                    </div>
                <?php else: ?>
                    <div class="auth-error-message login-error-message js-error" style="display: none;"></div>
                <?php endif; ?>
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="auth-form-row">
                <div class="auth-checkbox-group">
                    <input
                        type="checkbox"
                        id="remember"
                        name="remember"
                        class="auth-checkbox login-checkbox"
                    >
                    <label for="remember" class="auth-checkbox-label login-checkbox-label">Recordar sesión</label>
                </div>
                <a href="<?= url('/forgot-password') ?>" class="auth-link login-link">¿Olvidaste tu contraseña?</a>
            </div>

            <!-- Submit Button -->
            <div class="auth-form-group">
                <button type="submit" id="submitBtn" class="auth-btn auth-btn-primary login-btn-primary" aria-describedby="submit-text">
                    <span class="submit-text">Iniciar Sesión</span>
                    <div class="auth-btn-spinner" style="display: none;">
                        <div class="spinner"></div>
                    </div>
                </button>
            </div>

            <!-- Register Link -->
            <div class="auth-form-group">
                <button type="button" class="auth-btn auth-btn-secondary login-btn-secondary" onclick="window.location.href='<?= url('/register') ?>'">
                    ¿No tienes una cuenta? <span class="text-blue-600">Regístrate</span>
                </button>
            </div>

            <!-- Security Footer -->
            <div class="auth-security-footer">
                <i class="bi bi-shield-check text-green-600"></i>
                <span>Protegido con las mejores prácticas de seguridad</span>
            </div>
        </form>
    </div>
</div>
<?php $this->stop() ?>

<?php $this->start('scripts') ?>
<!-- Login JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🔧 Inicializando validación para login...');
    
    const loginForm = document.getElementById('loginForm');
    const submitBtn = document.getElementById('submitBtn');
    const submitText = submitBtn.querySelector('.submit-text');
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const emailInput = document.getElementById('email');

    // Password toggle functionality
    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            const icon = this.querySelector('i');
            icon.classList.toggle('bi-eye');
            icon.classList.toggle('bi-eye-slash');
        });
    }

    // Función para mostrar errores JavaScript con efectos UX
    function showFieldError(fieldName, message) {
        console.log('🚨 Mostrando error para:', fieldName, 'mensaje:', message);
        
        const input = loginForm.querySelector(`[name="${fieldName}"]`);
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
        const input = loginForm.querySelector(`[name="${fieldName}"]`);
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
            }, 3000);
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
        const jsErrors = loginForm.querySelectorAll('.auth-error-message.js-error');
        jsErrors.forEach(errorDiv => {
            errorDiv.textContent = '';
            errorDiv.style.display = 'none';
        });
        
        const inputs = loginForm.querySelectorAll('.auth-form-control');
        inputs.forEach(input => {
            input.classList.remove('is-invalid');
        });
    }

    // Función para validar email
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    // Función para validar campo individual
    function validateField(fieldName, value) {
        console.log('🔍 Validando campo:', fieldName);
        
        // No limpiar automáticamente, solo validar
        if (!value || value.trim() === '') {
            if (fieldName === 'email') {
                showFieldError(fieldName, 'El correo electrónico es requerido');
                return false;
            } else if (fieldName === 'password') {
                showFieldError(fieldName, 'La contraseña es requerida');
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
            if (value.length < 6) {
                showFieldError(fieldName, 'La contraseña debe tener al menos 6 caracteres');
                return false;
            }
            if (value.length > 100) {
                showFieldError(fieldName, 'La contraseña no puede exceder 100 caracteres');
                return false;
            }
        }
        
        // Si llegamos aquí, el campo es válido
        clearFieldError(fieldName);
        return true;
    }

    // Event listeners para validación en tiempo real
    if (emailInput) {
        // Limpiar error al hacer focus
        emailInput.addEventListener('focus', function() {
            clearFieldError('email');
        });

        // Validar al perder el focus
        emailInput.addEventListener('blur', function() {
            if (this.value.trim() !== '') {
                validateField('email', this.value);
            }
        });

        // Validar mientras escribe (con debounce)
        let emailTimeout;
        emailInput.addEventListener('input', function() {
            clearTimeout(emailTimeout);
            clearFieldError('email'); // Limpiar error mientras escribe
            
            emailTimeout = setTimeout(() => {
                if (this.value.trim() !== '') {
                    validateField('email', this.value);
                }
            }, 500);
        });
    }
    
    if (passwordInput) {
        // Limpiar error al hacer focus
        passwordInput.addEventListener('focus', function() {
            clearFieldError('password');
        });

        // Validar al perder el focus
        passwordInput.addEventListener('blur', function() {
            if (this.value !== '') {
                validateField('password', this.value);
            }
        });

        // Validar mientras escribe (con debounce)
        let passwordTimeout;
        passwordInput.addEventListener('input', function() {
            clearTimeout(passwordTimeout);
            clearFieldError('password'); // Limpiar error mientras escribe
            
            passwordTimeout = setTimeout(() => {
                if (this.value !== '') {
                    validateField('password', this.value);
                }
            }, 500);
        });
    }

    // Form submission handling - Solo efectos visuales, no validación
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            console.log('📝 Enviando formulario de login...');
            
            // Mostrar estado de carga con efectos visuales
            if (submitBtn && submitText) {
                submitBtn.disabled = true;
                submitBtn.classList.add('loading');
                submitText.textContent = 'Iniciando sesión...';
                
                const spinner = submitBtn.querySelector('.auth-btn-spinner');
                if (spinner) {
                    spinner.style.display = 'block';
                }
                
                // Efecto de pulso en el botón
                submitBtn.style.animation = 'pulse 1.5s ease-in-out infinite';
            }
            
            // Agregar overlay de carga
            const loadingOverlay = document.createElement('div');
            loadingOverlay.className = 'loading-overlay';
            loadingOverlay.style.cssText = `
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.1);
                backdrop-filter: blur(2px);
                border-radius: inherit;
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 10;
            `;
            
            const loadingText = document.createElement('div');
            loadingText.textContent = 'Procesando...';
            loadingText.style.cssText = `
                color: white;
                font-weight: 600;
                text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            `;
            
            loadingOverlay.appendChild(loadingText);
            loginForm.appendChild(loadingOverlay);
            
            // Deshabilitar el formulario DESPUÉS de enviar (usando setTimeout)
            setTimeout(() => {
                const formInputs = loginForm.querySelectorAll('input, button');
                formInputs.forEach(input => {
                    if (input.type !== 'submit') {
                        input.disabled = true;
                        input.style.opacity = '0.6';
                        input.style.cursor = 'not-allowed';
                    }
                });
            }, 100);
            
            // Permitir que el formulario se envíe normalmente
            console.log('🚀 Enviando formulario al servidor...');
        });
    }

    // Manejar errores de conexión/respuesta
    window.addEventListener('beforeunload', function() {
        if (submitBtn && submitBtn.disabled) {
            // Restaurar el botón si la página se va a recargar
            submitBtn.disabled = false;
            submitBtn.classList.remove('loading');
            if (submitText) {
                submitText.textContent = 'Iniciar Sesión';
            }
        }
    });

    console.log('✅ Validación de login inicializada correctamente');
});
</script>
<?php $this->stop() ?>