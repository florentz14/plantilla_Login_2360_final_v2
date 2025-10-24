import axios from 'axios';
import Swal from 'sweetalert2';

// Create a custom axios instance with default config
const http = axios.create({
    baseURL: '/api', // Base URL for all requests
    timeout: 10000, // Request timeout in milliseconds
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
    },
    withCredentials: true // Important for sending cookies with cross-origin requests
});

// Add a request interceptor
http.interceptors.request.use(
    config => {
        // Add CSRF token to every request if available
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (token) {
            config.headers['X-CSRF-TOKEN'] = token;
        }

        // Add auth token if available
        const authToken = localStorage.getItem('auth_token');
        if (authToken) {
            config.headers['Authorization'] = `Bearer ${authToken}`;
        }

        return config;
    },
    error => {
        return Promise.reject(error);
    }
);

// Add a response interceptor
http.interceptors.response.use(
    response => response,
    error => {
        const { status, data } = error.response || {};
        let message = 'Ocurrió un error inesperado';
        let title = '¡Error!';
        let showReload = false;
        
        // Handle common error statuses
        switch (status) {
            case 400:
                title = 'Solicitud incorrecta';
                message = data.message || 'Los datos enviados no son válidos';
                break;
            case 401:
                title = 'No autorizado';
                message = 'Tu sesión ha expirado o no tienes permisos';
                localStorage.removeItem('auth_token');
                setTimeout(() => window.location.href = '/login', 2000);
                break;
            case 403:
                title = 'Acceso denegado';
                message = 'No tienes permiso para realizar esta acción';
                break;
            case 404:
                title = 'No encontrado';
                message = 'El recurso solicitado no existe';
                break;
            case 419:
                title = 'Sesión expirada';
                message = 'Por favor, recarga la página e intenta de nuevo';
                showReload = true;
                break;
            case 422:
                title = 'Error de validación';
                message = 'Por favor, verifica los datos del formulario';
                // Show validation errors if available
                if (data.errors) {
                    message = Object.values(data.errors).flat().join('\n');
                }
                break;
            case 429:
                title = 'Demasiadas solicitudes';
                message = 'Has excedido el límite de intentos. Por favor, espera un momento.';
                break;
            case 500:
                title = 'Error del servidor';
                message = 'Ocurrió un error en el servidor. Por favor, inténtalo de nuevo más tarde.';
                showReload = true;
                break;
            default:
                if (data?.message) {
                    message = data.message;
                }
        }

        // Show error message using SweetAlert2
        const swalOptions = {
            title: title,
            text: message,
            icon: 'error',
            confirmButtonText: showReload ? 'Recargar' : 'Aceptar',
            confirmButtonColor: '#3b82f6',
            allowOutsideClick: false
        };

        if (status === 401) {
            swalOptions.timer = 2000;
            swalOptions.timerProgressBar = true;
            swalOptions.showConfirmButton = false;
        }

        Swal.fire(swalOptions).then((result) => {
            if (showReload && result.isConfirmed) {
                window.location.reload();
            }
        });

        return Promise.reject(error);
    }
);

// Utility functions for common HTTP methods
const api = {
    // GET request
    get: (url, config = {}) => http.get(url, config),
    
    // POST request
    post: (url, data = {}, config = {}) => http.post(url, data, config),
    
    // PUT request
    put: (url, data = {}, config = {}) => http.put(url, data, config),
    
    // PATCH request
    patch: (url, data = {}, config = {}) => http.patch(url, data, config),
    
    // DELETE request
    delete: (url, config = {}) => http.delete(url, config),
    
    // Upload file
    upload: (url, formData, config = {}) => {
        const uploadConfig = {
            ...config,
            headers: {
                ...config.headers,
                'Content-Type': 'multipart/form-data'
            }
        };
        return http.post(url, formData, uploadConfig);
    },
    
    // Download file
    download: (url, filename, config = {}) => {
        return http.get(url, {
            ...config,
            responseType: 'blob'
        }).then(response => {
            const blob = new Blob([response.data]);
            const link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = filename;
            link.click();
            window.URL.revokeObjectURL(link.href);
        });
    }
};

// Hacer funciones disponibles globalmente
window.http = http;
window.api = api;
window.axios = axios;

export default http;
export { api };
