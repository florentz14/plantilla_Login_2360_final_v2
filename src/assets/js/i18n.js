import i18n from 'i18next';
import LanguageDetector from 'i18next-browser-languagedetector';
import Backend from 'i18next-http-backend';
import { i18nConfig } from './i18nConfig';

// Opcional: hacer i18n global
if (typeof window !== 'undefined') {
  window.i18n = i18n;
}

// Inicializar i18n
const initializeI18n = async () => {
  try {
    await i18n
      .use(Backend) // Carga remota de archivos de traducción
      .use(LanguageDetector) // Detección automática del idioma
      .init(i18nConfig); // Configuración personalizada

    console.log('✅ i18n inicializado con idioma:', i18n.language);
    
    // Disparar evento personalizado cuando i18n esté listo
    if (typeof window !== 'undefined') {
      window.dispatchEvent(new CustomEvent('i18nReady'));
    }
    
    return i18n;
  } catch (error) {
    console.error('❌ Error al inicializar i18n:', error);
    return i18n; // Devolver instancia no inicializada como fallback
  }
};

// Inicializar automáticamente
initializeI18n();

// Exportar i18n
export { i18n, initializeI18n };
export default i18n;
