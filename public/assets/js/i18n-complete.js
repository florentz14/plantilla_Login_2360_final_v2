/**
 * Sistema de Traducciones Completo
 * Combina i18n.js, namespaces.js e i18nConfig.js
 * Sin imports problemáticos
 */

// Default namespace for common translations used across the app
const DEFAULT_NAMESPACE = 'common';

// List of all available namespaces
const namespaces = {
  COMMON: DEFAULT_NAMESPACE,
  AUTH: 'auth',
  VALIDATION: 'validation',
  DASHBOARD: 'dashboard',
  SETTINGS: 'settings',
  ERRORS: 'errors',
  REGISTER: 'register',
  LOGIN: 'login',
  FORGOT_PASSWORD: 'forgot_password',
  RESET_PASSWORD: 'reset_password',
  VERIFY_EMAIL: 'verify_email',
  VERIFY_EMAIL_SUCCESS: 'verify_email_success',
  VERIFY_EMAIL_ERROR: 'verify_email_error',
  // Add more namespaces as needed
};

// Helper function to get all namespaces as an array
const getAllNamespaces = () => Object.values(namespaces);

// Default namespaces to be loaded on app start
const defaultNamespaces = [
  namespaces.COMMON,
  namespaces.VALIDATION,
  namespaces.REGISTER,
  namespaces.LOGIN,
  namespaces.AUTH,
  namespaces.ERRORS,
];

// Recursos de traducción estáticos como fallback
const staticResources = {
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
    register: {
      nombre: {
        required: "El nombre es requerido",
        min_length: "El nombre debe tener al menos 2 caracteres",
        max_length: "El nombre no puede exceder 50 caracteres"
      },
      apellido: {
        required: "El apellido es requerido",
        min_length: "El apellido debe tener al menos 2 caracteres",
        max_length: "El apellido no puede exceder 50 caracteres"
      },
      email: {
        required: "El correo electrónico es requerido",
        invalid: "El correo electrónico no es válido",
        max_length: "El correo electrónico no puede exceder 100 caracteres"
      },
      password: {
        required: "La contraseña es requerida",
        min_length: "La contraseña debe tener al menos 8 caracteres",
        max_length: "La contraseña no puede exceder 100 caracteres"
      },
      password_confirmation: {
        required: "La confirmación de contraseña es requerida",
        min_length: "La confirmación de contraseña debe tener al menos 8 caracteres",
        must_match: "Las contraseñas no coinciden"
      },
      telefono: {
        invalid_format: "El teléfono solo puede contener números, espacios, guiones y paréntesis"
      },
      fecha_nac: {
        invalid_date: "La fecha de nacimiento no es válida",
        future_date: "La fecha de nacimiento no puede ser futura"
      },
      sexo: {
        invalid: "Selecciona un sexo válido"
      },
      estado_civil: {
        invalid: "Selecciona un estado civil válido"
      },
      terms: {
        required: "Debes aceptar los términos y condiciones"
      }
    },
    login: {
      email: {
        required: "El correo electrónico es requerido",
        invalid: "El correo electrónico no es válido"
      },
      password: {
        required: "La contraseña es requerida"
      }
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
      "404": {
        title: "Página no encontrada",
        message: "Lo sentimos, la página que buscas no existe."
      },
      "500": {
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
    register: {
      nombre: {
        required: "First name is required",
        min_length: "First name must be at least 2 characters",
        max_length: "First name cannot exceed 50 characters"
      },
      apellido: {
        required: "Last name is required",
        min_length: "Last name must be at least 2 characters",
        max_length: "Last name cannot exceed 50 characters"
      },
      email: {
        required: "Email address is required",
        invalid: "Invalid email format",
        max_length: "Email address cannot exceed 100 characters"
      },
      password: {
        required: "Password is required",
        min_length: "Password must be at least 8 characters",
        max_length: "Password cannot exceed 100 characters"
      },
      password_confirmation: {
        required: "Password confirmation is required",
        min_length: "Password confirmation must be at least 8 characters",
        must_match: "Passwords do not match"
      },
      telefono: {
        invalid_format: "Phone number can only contain numbers, spaces, dashes and parentheses"
      },
      fecha_nac: {
        invalid_date: "Invalid birth date",
        future_date: "Birth date cannot be in the future"
      },
      sexo: {
        invalid: "Please select a valid gender"
      },
      estado_civil: {
        invalid: "Please select a valid civil status"
      },
      terms: {
        required: "You must accept the terms and conditions"
      }
    },
    login: {
      email: {
        required: "Email is required",
        invalid: "Invalid email address"
      },
      password: {
        required: "Password is required"
      }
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
      "404": {
        title: "Page Not Found",
        message: "Sorry, the page you are looking for does not exist."
      },
      "500": {
        title: "Internal Server Error",
        message: "Sorry, something went wrong on our server."
      }
    }
  }
};

// Configuración de i18n
const i18nConfig = {
  // Default language
  lng: 'es', // Idioma inicial en español
  fallbackLng: 'es', // Cambiado a español como default

  // Languages we support
  supportedLngs: ['en', 'es', 'fr'],

  // Default namespace
  defaultNS: DEFAULT_NAMESPACE,

  // Namespaces to load by default
  ns: defaultNamespaces,

  // Enable debug in development only
  debug: true,

  // Language detection settings
  detection: {
    order: ['path', 'localStorage', 'htmlTag'],
    caches: [], // Deshabilitar cache temporalmente
  },

  // Backend loader path
  backend: {
    loadPath: '/locales/{{lng}}/{{ns}}.json',
  },

  // Recursos estáticos como fallback
  resources: staticResources,

  // UI language display names
  languageNames: {
    en: 'English',
    es: 'Español',
    fr: 'Français',
  },

  // Interpolation options
  interpolation: {
    escapeValue: false,
    formatSeparator: '.',
  },

  // Missing key handling
  saveMissing: false, // Desactivado para evitar errores

  // Key formatting options
  nsSeparator: '.',
  keySeparator: '.',
  contextSeparator: '~',
  pluralSeparator: '_',

  // Namespace behavior
  appendNamespaceToCIMode: false,
  appendNamespaceToMissingKey: false,
};

// Sistema de traducciones personalizado (sin i18next)
class I18nSystem {
  constructor() {
    this.currentLanguage = 'es';
    this.fallbackLanguage = 'es';
    this.resources = staticResources;
    this.namespaces = namespaces;
    this.defaultNamespace = DEFAULT_NAMESPACE;
  }

  // Cambiar idioma
  setLanguage(lang) {
    if (this.resources[lang]) {
      this.currentLanguage = lang;
      this.updatePageLanguage();
      console.log('✅ Idioma cambiado a:', lang);
    }
  }

  // Obtener traducción
  t(key, params = {}) {
    const keys = key.split('.');
    let translation = this.resources[this.currentLanguage];
    
    for (const k of keys) {
      if (translation && translation[k]) {
        translation = translation[k];
      } else {
        // Fallback al idioma por defecto
        translation = this.resources[this.fallbackLanguage];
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
    document.dispatchEvent(new CustomEvent('i18nReady', {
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
    let translation = this.resources[this.currentLanguage];
    
    for (const k of keys) {
      if (translation && translation[k]) {
        translation = translation[k];
      } else {
        return false;
      }
    }

    return typeof translation === 'string';
  }

  // Obtener todos los idiomas disponibles
  getAvailableLanguages() {
    return Object.keys(this.resources);
  }

  // Obtener nombres de idiomas
  getLanguageNames() {
    return i18nConfig.languageNames;
  }
}

// Crear instancia global
window.i18n = new I18nSystem();

// Función de conveniencia
window.t = (key, params = {}) => window.i18n.t(key, params);

// Helper para crear claves de traducción
window.tKey = (namespace, key) => `${namespace}:${key}`;

// Exportar namespaces para uso global
window.namespaces = namespaces;
window.getAllNamespaces = getAllNamespaces;

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
  // Detectar idioma del navegador
  const browserLang = navigator.language.split('-')[0];
  if (window.i18n.resources[browserLang]) {
    window.i18n.setLanguage(browserLang);
  }
  
  console.log('✅ Sistema i18n completo inicializado');
  console.log('🌐 Idioma actual:', window.i18n.getCurrentLanguage());
  console.log('📚 Namespaces disponibles:', getAllNamespaces());
});

// Exportar para uso en módulos
if (typeof module !== 'undefined' && module.exports) {
  module.exports = { I18nSystem, namespaces, staticResources, i18nConfig };
}
