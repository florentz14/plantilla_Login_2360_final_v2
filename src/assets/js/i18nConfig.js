import i18n from 'i18next';
import { defaultNamespaces, DEFAULT_NAMESPACE } from './namespaces';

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

export const i18nConfig = {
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

export default i18n;
