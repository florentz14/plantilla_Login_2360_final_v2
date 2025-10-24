// Default namespace for common translations used across the app
export const DEFAULT_NAMESPACE = 'common';

// List of all available namespaces
export const namespaces = {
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
export const getAllNamespaces = () => Object.values(namespaces);

// Default namespaces to be loaded on app start
export const defaultNamespaces = [
  namespaces.COMMON,
  namespaces.VALIDATION,
  namespaces.REGISTER,
  namespaces.LOGIN,
  namespaces.AUTH,
  namespaces.ERRORS,
];

// Translation resources structure
export const translationResources = {
  // Example structure
  // common: {
  //   en: { welcome: "Welcome" },
  //   es: { welcome: "Bienvenido" }
  // }
};

// Helper to create translation keys
export const tKey = (namespace, key) => `${namespace}:${key}`;
