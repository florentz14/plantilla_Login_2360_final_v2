/**
 * Sistema de Traducciones
 * Traducciones para el sistema de gestión
 */

// Configuración de idiomas
const translations = {
    es: {
        common: {
            welcome: "Bienvenido",
            loading: "Cargando...",
            error: "Error",
            success: "Éxito",
            cancel: "Cancelar",
            save: "Guardar",
            delete: "Eliminar",
            edit: "Editar",
            close: "Cerrar",
            confirm: "Confirmar",
            yes: "Sí",
            no: "No"
        },
        auth: {
            login: {
                title: "Iniciar Sesión",
                button: "Entrar",
                forgot_password: "¿Olvidaste tu contraseña?"
            },
            register: {
                title: "Registrarse",
                button: "Registrarme",
                already_have_account: "¿Ya tienes una cuenta?"
            }
        },
        validation: {
            required: "Este campo es requerido",
            invalid_email: "El correo electrónico no es válido",
            invalid_date: "La fecha no es válida",
            invalid_format: "Formato inválido",
            values_must_match: "Los valores deben coincidir",
            expected_boolean: "Se esperaba un valor booleano"
        },
        dashboard: {
            title: "Panel de Control",
            welcome: "Bienvenido a tu panel de control, {{username}}!",
            overview: "Resumen",
            issues: "Incidencias",
            blog: "Blog",
            activity: "Actividad reciente"
        },
        errors: {
            404: {
                title: "Página no encontrada",
                message: "Lo sentimos, la página que buscas no existe."
            },
            500: {
                title: "Error interno del servidor",
                message: "Lo sentimos, algo salió mal en nuestro servidor."
            }
        }
    },
    en: {
        common: {
            welcome: "Welcome",
            loading: "Loading...",
            error: "Error",
            success: "Success",
            cancel: "Cancel",
            save: "Save",
            delete: "Delete",
            edit: "Edit",
            close: "Close",
            confirm: "Confirm",
            yes: "Yes",
            no: "No"
        },
        auth: {
            login: {
                title: "Login",
                button: "Sign In",
                forgot_password: "Forgot your password?"
            },
            register: {
                title: "Register",
                button: "Register",
                already_have_account: "Already have an account?"
            }
        },
        validation: {
            required: "This field is required",
            invalid_email: "Invalid email address",
            invalid_date: "Invalid date",
            invalid_format: "Invalid format",
            values_must_match: "Values must match",
            expected_boolean: "Expected a boolean value"
        },
        dashboard: {
            title: "Dashboard",
            welcome: "Welcome to your dashboard, {{username}}!",
            overview: "Overview",
            issues: "Issues",
            blog: "Blog",
            activity: "Recent Activity"
        },
        errors: {
            404: {
                title: "Page Not Found",
                message: "Sorry, the page you are looking for does not exist."
            },
            500: {
                title: "Internal Server Error",
                message: "Sorry, something went wrong on our server."
            }
        }
    }
};

// Sistema de traducciones simple
class TranslationSystem {
    constructor() {
        this.currentLanguage = 'es';
        this.fallbackLanguage = 'es';
        this.translations = translations;
    }

    // Cambiar idioma
    setLanguage(lang) {
        if (this.translations[lang]) {
            this.currentLanguage = lang;
            this.updatePageLanguage();
        }
    }

    // Obtener traducción
    t(key, params = {}) {
        const keys = key.split('.');
        let translation = this.translations[this.currentLanguage];
        
        for (const k of keys) {
            if (translation && translation[k]) {
                translation = translation[k];
            } else {
                // Fallback al idioma por defecto
                translation = this.translations[this.fallbackLanguage];
                for (const k of keys) {
                    if (translation && translation[k]) {
                        translation = translation[k];
                    } else {
                        return key; // Devolver la clave si no se encuentra
                    }
                }
                break;
            }
        }

        // Reemplazar parámetros
        if (typeof translation === 'string') {
            return this.replaceParams(translation, params);
        }

        return translation || key;
    }

    // Reemplazar parámetros en la traducción
    replaceParams(text, params) {
        return text.replace(/\{\{(\w+)\}\}/g, (match, key) => {
            return params[key] || match;
        });
    }

    // Actualizar idioma de la página
    updatePageLanguage() {
        document.documentElement.lang = this.currentLanguage;
        document.dispatchEvent(new CustomEvent('languageChanged', {
            detail: { language: this.currentLanguage }
        }));
    }

    // Obtener idioma actual
    getCurrentLanguage() {
        return this.currentLanguage;
    }

    // Verificar si existe una traducción
    exists(key) {
        const keys = key.split('.');
        let translation = this.translations[this.currentLanguage];
        
        for (const k of keys) {
            if (translation && translation[k]) {
                translation = translation[k];
            } else {
                return false;
            }
        }

        return typeof translation === 'string';
    }
}

// Crear instancia global
window.translations = new TranslationSystem();

// Función de conveniencia
window.t = (key, params = {}) => window.translations.t(key, params);

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    // Detectar idioma del navegador
    const browserLang = navigator.language.split('-')[0];
    if (translations[browserLang]) {
        window.translations.setLanguage(browserLang);
    }
    
    console.log('✅ Sistema de traducciones inicializado');
    console.log('🌐 Idioma actual:', window.translations.getCurrentLanguage());
});

// Exportar para uso en módulos
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { TranslationSystem, translations };
}