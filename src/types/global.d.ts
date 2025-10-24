/**
 * Global type declarations for the PHP + JavaScript project
 * This file provides TypeScript definitions for global variables and functions
 */

// =============================================================================
// AXIOS & HTTP CLIENT TYPES
// =============================================================================

interface ApiResponse<T = any> {
  data: T;
  status: number;
  statusText: string;
  headers: any;
  config: any;
  request?: any;
}

interface ApiError {
  response?: {
    status: number;
    data: {
      message?: string;
      errors?: Record<string, string[]>;
    };
  };
  message: string;
  config: any;
}

interface ApiConfig {
  headers?: Record<string, string>;
  timeout?: number;
  withCredentials?: boolean;
}

// Axios instance with custom interceptors
interface CustomAxiosInstance {
  get<T = any>(url: string, config?: ApiConfig): Promise<ApiResponse<T>>;
  post<T = any>(url: string, data?: any, config?: ApiConfig): Promise<ApiResponse<T>>;
  put<T = any>(url: string, data?: any, config?: ApiConfig): Promise<ApiResponse<T>>;
  patch<T = any>(url: string, data?: any, config?: ApiConfig): Promise<ApiResponse<T>>;
  delete<T = any>(url: string, config?: ApiConfig): Promise<ApiResponse<T>>;
  interceptors: {
    request: {
      use: (onFulfilled?: any, onRejected?: any) => number;
    };
    response: {
      use: (onFulfilled?: any, onRejected?: any) => number;
    };
  };
}

// API utility functions
interface ApiUtils {
  get<T = any>(url: string, config?: ApiConfig): Promise<ApiResponse<T>>;
  post<T = any>(url: string, data?: any, config?: ApiConfig): Promise<ApiResponse<T>>;
  put<T = any>(url: string, data?: any, config?: ApiConfig): Promise<ApiResponse<T>>;
  patch<T = any>(url: string, data?: any, config?: ApiConfig): Promise<ApiResponse<T>>;
  delete<T = any>(url: string, config?: ApiConfig): Promise<ApiResponse<T>>;
  upload(url: string, formData: FormData, config?: ApiConfig): Promise<ApiResponse>;
  download(url: string, filename: string, config?: ApiConfig): Promise<void>;
}

// =============================================================================
// I18N TYPES
// =============================================================================

interface I18nInstance {
  language: string;
  languages: string[];
  isInitialized: boolean;
  t: (key: string, options?: any) => string;
  changeLanguage: (lng: string) => Promise<any>;
  exists: (key: string) => boolean;
  store: {
    removeResourceBundle: (lng: string, ns: string) => void;
    reloadResources: (lng: string, ns: string) => Promise<void>;
    getResourceBundle: (lng: string, ns: string) => any;
  };
}

// =============================================================================
// SWEETALERT2 TYPES
// =============================================================================

interface SweetAlertOptions {
  title?: string;
  text?: string;
  icon?: 'success' | 'error' | 'warning' | 'info' | 'question';
  confirmButtonText?: string;
  cancelButtonText?: string;
  confirmButtonColor?: string;
  cancelButtonColor?: string;
  showCancelButton?: boolean;
  allowOutsideClick?: boolean;
  allowEscapeKey?: boolean;
  timer?: number;
  timerProgressBar?: boolean;
  showConfirmButton?: boolean;
  customClass?: {
    confirmButton?: string;
    cancelButton?: string;
  };
  reverseButtons?: boolean;
  buttonsStyling?: boolean;
}

interface SweetAlertResult {
  isConfirmed: boolean;
  isDismissed: boolean;
  isDenied: boolean;
  value?: any;
}

interface SweetAlertInstance {
  fire(options: SweetAlertOptions): Promise<SweetAlertResult>;
  default: SweetAlertOptions;
}

// =============================================================================
// AOS (Animate On Scroll) TYPES
// =============================================================================

interface AOSInstance {
  init(options?: AOSConfig): void;
  refresh(): void;
  refreshHard(): void;
}

interface AOSConfig {
  duration?: number;
  easing?: string;
  once?: boolean;
  mirror?: boolean;
  anchorPlacement?: string;
  offset?: number;
  delay?: number;
  disable?: boolean | (() => boolean);
  startEvent?: string;
  initClassName?: string;
  animatedClassName?: string;
  useClassNames?: boolean;
  disableMutationObserver?: boolean;
  debounceDelay?: number;
  throttleDelay?: number;
}

interface AnimationPreset {
  animation: string;
  duration: number;
  delay: number;
  stagger?: number;
}

interface AnimationPresets {
  hero: AnimationPreset;
  cards: AnimationPreset;
  text: AnimationPreset;
  images: AnimationPreset;
  buttons: AnimationPreset;
  navigation: AnimationPreset;
  sidebar: AnimationPreset;
  modal: AnimationPreset;
  staggered: AnimationPreset;
}

// =============================================================================
// FLATPICKR TYPES
// =============================================================================

interface FlatpickrInstance {
  destroy(): void;
  clear(): void;
  close(): void;
  open(): void;
  redraw(): void;
  setDate(date: Date | string | number, triggerChange?: boolean): void;
  set(option: string, value: any): void;
  get(option: string): any;
}

interface FlatpickrOptions {
  locale?: string;
  dateFormat?: string;
  allowInput?: boolean;
  clickOpens?: boolean;
  disableMobile?: boolean;
  static?: boolean;
  position?: string | HTMLElement;
  appendTo?: HTMLElement;
  theme?: string;
  closeOnSelect?: boolean;
  animate?: boolean;
  maxDate?: string | Date;
  minDate?: string | Date;
  placeholder?: string;
  mode?: 'single' | 'multiple' | 'range';
  enableTime?: boolean;
  onChange?: (selectedDates: Date[], dateStr: string, instance: FlatpickrInstance) => void;
  onOpen?: (selectedDates: Date[], dateStr: string, instance: FlatpickrInstance) => void;
  onClose?: (selectedDates: Date[], dateStr: string, instance: FlatpickrInstance) => void;
}

// =============================================================================
// GLOBAL WINDOW INTERFACE EXTENSIONS
// =============================================================================

declare global {
  interface Window {
    // Axios & HTTP
    http: CustomAxiosInstance;
    api: ApiUtils;
    axios: any; // Original axios instance
    
    // I18n
    i18n: I18nInstance;
    
    // SweetAlert2
    Swal: SweetAlertInstance;
    welcomeAlertShown: boolean;
    showWelcomeAlert: () => void;
    showErrorAlert: (title?: string, text?: string) => void;
    showSuccessAlert: (title?: string, text?: string) => void;
    showConfirmAlert: (
      title?: string, 
      text?: string, 
      confirmCallback?: () => void, 
      cancelCallback?: () => void
    ) => void;
    
    // AOS (Animate On Scroll)
    AOS: AOSInstance;
    initAOS: () => void;
    refreshAOS: () => void;
    addAnimationToElement: (element: HTMLElement, animation?: string, duration?: number, delay?: number) => void;
    addAnimationToElements: (elements: NodeList | HTMLElement[], animation?: string, duration?: number, delay?: number) => void;
    removeAnimationFromElement: (element: HTMLElement) => void;
    pauseAOS: () => void;
    resumeAOS: () => void;
    animationPresets: AnimationPresets;
    applyPreset: (element: HTMLElement, presetName: keyof AnimationPresets) => void;
    applyPresetStaggered: (elements: NodeList | HTMLElement[], presetName: keyof AnimationPresets) => void;
    
    // Flatpickr
    flatpickr: (element: HTMLElement, options?: FlatpickrOptions) => FlatpickrInstance;
  }
  
  // Custom Events
  interface WindowEventMap {
    i18nReady: CustomEvent;
  }
}

// =============================================================================
// UTILITY TYPES
// =============================================================================

type HttpMethod = 'GET' | 'POST' | 'PUT' | 'PATCH' | 'DELETE';

type AnimationType = 
  | 'fade-up' 
  | 'fade-down' 
  | 'fade-left' 
  | 'fade-right' 
  | 'fade-up-right' 
  | 'fade-up-left' 
  | 'fade-down-right' 
  | 'fade-down-left' 
  | 'zoom-in' 
  | 'zoom-in-up' 
  | 'zoom-in-down' 
  | 'zoom-in-left' 
  | 'zoom-in-right' 
  | 'zoom-out' 
  | 'zoom-out-up' 
  | 'zoom-out-down' 
  | 'zoom-out-left' 
  | 'zoom-out-right' 
  | 'slide-up' 
  | 'slide-down' 
  | 'slide-left' 
  | 'slide-right' 
  | 'flip-left' 
  | 'flip-right' 
  | 'flip-up' 
  | 'flip-down';

type SweetAlertIcon = 'success' | 'error' | 'warning' | 'info' | 'question';

// =============================================================================
// EXPORT TYPES FOR USE IN OTHER FILES
// =============================================================================

export type {
  ApiResponse,
  ApiError,
  ApiConfig,
  CustomAxiosInstance,
  ApiUtils,
  I18nInstance,
  SweetAlertOptions,
  SweetAlertResult,
  SweetAlertInstance,
  AOSInstance,
  AOSConfig,
  AnimationPreset,
  AnimationPresets,
  FlatpickrInstance,
  FlatpickrOptions,
  HttpMethod,
  AnimationType,
  SweetAlertIcon
};

// Make this file a module
export {};
