// SweetAlert2 initialization
import Swal from 'sweetalert2/dist/sweetalert2.all.min.js';

// Configuración predeterminada
Swal.default = {
    confirmButtonColor: '#3b82f6',
    cancelButtonColor: '#6c757d',
    buttonsStyling: true,
    customClass: {
        confirmButton: 'btn',
        cancelButton: 'btn btn-secondary'
    },
    reverseButtons: true
};

// Hacer Swal disponible globalmente
window.Swal = Swal;

// Función para mostrar alerta de bienvenida después del registro
window.showWelcomeAlert = function() {
    if (window.welcomeAlertShown) {
        return;
    }
    
    window.welcomeAlertShown = true;
    
    Swal.fire({
        title: '¡Bienvenido!',
        text: 'Tu cuenta ha sido creada exitosamente. ¡Ya puedes comenzar a usar la plataforma!',
        icon: 'success',
        confirmButtonText: '¡Empezar!',
        confirmButtonColor: '#10b981',
        allowOutsideClick: false,
        allowEscapeKey: false
    }).then(function(result) {
        if (result.isConfirmed) {
            // Limpiar parámetros de URL
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    });
};

// Función para mostrar alerta de error
window.showErrorAlert = function(title, text) {
    Swal.fire({
        title: title || 'Error',
        text: text || 'Ha ocurrido un error inesperado.',
        icon: 'error',
        confirmButtonText: 'Entendido',
        confirmButtonColor: '#ef4444'
    });
};

// Función para mostrar alerta de éxito
window.showSuccessAlert = function(title, text) {
    Swal.fire({
        title: title || 'Éxito',
        text: text || 'Operación completada exitosamente.',
        icon: 'success',
        confirmButtonText: 'Entendido',
        confirmButtonColor: '#10b981'
    });
};

// Función para mostrar confirmación
window.showConfirmAlert = function(title, text, confirmCallback, cancelCallback) {
    Swal.fire({
        title: title || 'Confirmar',
        text: text || '¿Estás seguro de que quieres continuar?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Sí, continuar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#3b82f6',
        cancelButtonColor: '#6c757d'
    }).then(function(result) {
        if (result.isConfirmed && confirmCallback) {
            confirmCallback();
        } else if (result.isDismissed && cancelCallback) {
            cancelCallback();
        }
    });
};

// Auto-detectar parámetro from=register
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const fromRegister = urlParams.get('from') === 'register';
    
    if (fromRegister) {
        // Esperar un poco para que la página se cargue completamente
        setTimeout(function() {
            window.showWelcomeAlert();
        }, 500);
    }
});

console.log('SweetAlert2 initialized successfully');
