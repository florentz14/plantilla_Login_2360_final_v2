/**
 * Date Helper JavaScript
 * 
 * Funciones helper para la gestión de fechas en el frontend
 * Integra con la configuración del sistema de settings
 */

class DateHelper {
    constructor() {
        this.systemSettings = this.loadSystemSettings();
        this.dateFormats = {
            'DD/MM/YYYY': 'DD/MM/YYYY',
            'MM/DD/YYYY': 'MM/DD/YYYY', 
            'YYYY-MM-DD': 'YYYY-MM-DD',
            'DD-MM-YYYY': 'DD-MM-YYYY'
        };
        this.timeFormats = {
            '12h': '12h',
            '24h': '24h'
        };
    }

    /**
     * Carga la configuración del sistema desde localStorage
     * Integra con el sistema de settings de users/settings/system.php
     */
    loadSystemSettings() {
        const defaultSettings = {
            language: 'es',
            dateFormat: 'DD/MM/YYYY',
            timeFormat: '24h',
            timezone: 'America/Mexico_City',
            performance: {
                lazyLoading: true,
                browserCache: true,
                imageOptimization: true,
                cssMinification: true,
                jsMinification: true
            }
        };

        try {
            const saved = localStorage.getItem('app:system:settings:v1');
            return saved ? { ...defaultSettings, ...JSON.parse(saved) } : defaultSettings;
        } catch (error) {
            console.warn('Error loading system settings:', error);
            return defaultSettings;
        }
    }

    /**
     * Formatea una fecha según la configuración del sistema
     * 
     * @param {Date|string} date Fecha a formatear
     * @param {string} format Formato personalizado (opcional)
     * @returns {string} Fecha formateada
     */
    formatDate(date, format = null) {
        if (!date) return '';

        const dateObj = new Date(date);
        if (isNaN(dateObj.getTime())) return '';

        const dateFormat = format || this.systemSettings.dateFormat;
        
        switch (dateFormat) {
            case 'DD/MM/YYYY':
                return this.formatDateDDMMYYYY(dateObj);
            case 'MM/DD/YYYY':
                return this.formatDateMMDDYYYY(dateObj);
            case 'YYYY-MM-DD':
                return this.formatDateYYYYMMDD(dateObj);
            case 'DD-MM-YYYY':
                return this.formatDateDDMMYYYY(dateObj, '-');
            default:
                return this.formatDateDDMMYYYY(dateObj);
        }
    }

    /**
     * Formatea una hora según la configuración del sistema
     * 
     * @param {Date|string} time Hora a formatear
     * @param {string} format Formato personalizado (opcional)
     * @returns {string} Hora formateada
     */
    formatTime(time, format = null) {
        if (!time) return '';

        const timeObj = new Date(time);
        if (isNaN(timeObj.getTime())) return '';

        const timeFormat = format || this.systemSettings.timeFormat;
        
        if (timeFormat === '12h') {
            return timeObj.toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            });
        } else {
            return timeObj.toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            });
        }
    }

    /**
     * Formatea fecha y hora según la configuración del sistema
     * 
     * @param {Date|string} datetime Fecha y hora a formatear
     * @param {string} dateFormat Formato de fecha personalizado (opcional)
     * @param {string} timeFormat Formato de hora personalizado (opcional)
     * @returns {string} Fecha y hora formateada
     */
    formatDateTime(datetime, dateFormat = null, timeFormat = null) {
        if (!datetime) return '';

        const date = this.formatDate(datetime, dateFormat);
        const time = this.formatTime(datetime, timeFormat);
        
        return `${date} ${time}`;
    }

    /**
     * Muestra el tiempo transcurrido desde una fecha (ej: "hace 2 horas")
     * 
     * @param {Date|string} date Fecha de referencia
     * @returns {string} Tiempo transcurrido
     */
    timeAgo(date) {
        if (!date) return 'N/A';

        const dateObj = new Date(date);
        if (isNaN(dateObj.getTime())) return 'N/A';

        const now = new Date();
        const diffInSeconds = Math.floor((now - dateObj) / 1000);

        if (diffInSeconds < 60) {
            return 'ahora';
        } else if (diffInSeconds < 3600) {
            const minutes = Math.floor(diffInSeconds / 60);
            return `hace ${minutes} minuto${minutes !== 1 ? 's' : ''}`;
        } else if (diffInSeconds < 86400) {
            const hours = Math.floor(diffInSeconds / 3600);
            return `hace ${hours} hora${hours !== 1 ? 's' : ''}`;
        } else {
            const days = Math.floor(diffInSeconds / 86400);
            return `hace ${days} día${days !== 1 ? 's' : ''}`;
        }
    }

    /**
     * Formatea una fecha de forma relativa (hoy, ayer, mañana, etc.)
     * 
     * @param {Date|string} date Fecha a formatear
     * @returns {string} Fecha relativa
     */
    formatRelativeDate(date) {
        if (!date) return '';

        const dateObj = new Date(date);
        if (isNaN(dateObj.getTime())) return '';

        const today = new Date();
        const yesterday = new Date(today);
        yesterday.setDate(yesterday.getDate() - 1);
        const tomorrow = new Date(today);
        tomorrow.setDate(tomorrow.getDate() + 1);

        const dateStr = dateObj.toDateString();
        const todayStr = today.toDateString();
        const yesterdayStr = yesterday.toDateString();
        const tomorrowStr = tomorrow.toDateString();

        if (dateStr === todayStr) {
            return 'Hoy';
        } else if (dateStr === yesterdayStr) {
            return 'Ayer';
        } else if (dateStr === tomorrowStr) {
            return 'Mañana';
        } else {
            return this.formatDate(date);
        }
    }

    /**
     * Verifica si una fecha es hoy
     * 
     * @param {Date|string} date Fecha a verificar
     * @returns {boolean} True si es hoy
     */
    isToday(date) {
        if (!date) return false;

        const dateObj = new Date(date);
        if (isNaN(dateObj.getTime())) return false;

        const today = new Date();
        return dateObj.toDateString() === today.toDateString();
    }

    /**
     * Verifica si una fecha es de esta semana
     * 
     * @param {Date|string} date Fecha a verificar
     * @returns {boolean} True si es de esta semana
     */
    isThisWeek(date) {
        if (!date) return false;

        const dateObj = new Date(date);
        if (isNaN(dateObj.getTime())) return false;

        const now = new Date();
        const weekStart = new Date(now);
        weekStart.setDate(now.getDate() - now.getDay() + 1); // Lunes
        weekStart.setHours(0, 0, 0, 0);
        
        const weekEnd = new Date(weekStart);
        weekEnd.setDate(weekStart.getDate() + 6); // Domingo
        weekEnd.setHours(23, 59, 59, 999);

        return dateObj >= weekStart && dateObj <= weekEnd;
    }

    /**
     * Obtiene un rango de fechas (útil para filtros)
     * 
     * @param {string} period Período (today, week, month, year)
     * @returns {Object} Objeto con 'start' y 'end'
     */
    getDateRange(period) {
        const now = new Date();
        
        switch (period) {
            case 'today':
                const today = new Date(now);
                today.setHours(0, 0, 0, 0);
                const tomorrow = new Date(today);
                tomorrow.setDate(tomorrow.getDate() + 1);
                return { start: today, end: tomorrow };
                
            case 'week':
                const weekStart = new Date(now);
                weekStart.setDate(now.getDate() - now.getDay() + 1);
                weekStart.setHours(0, 0, 0, 0);
                const weekEnd = new Date(weekStart);
                weekEnd.setDate(weekStart.getDate() + 6);
                weekEnd.setHours(23, 59, 59, 999);
                return { start: weekStart, end: weekEnd };
                
            case 'month':
                const monthStart = new Date(now.getFullYear(), now.getMonth(), 1);
                const monthEnd = new Date(now.getFullYear(), now.getMonth() + 1, 0);
                monthEnd.setHours(23, 59, 59, 999);
                return { start: monthStart, end: monthEnd };
                
            case 'year':
                const yearStart = new Date(now.getFullYear(), 0, 1);
                const yearEnd = new Date(now.getFullYear(), 11, 31);
                yearEnd.setHours(23, 59, 59, 999);
                return { start: yearStart, end: yearEnd };
                
            default:
                return this.getDateRange('today');
        }
    }

    /**
     * Formatea fecha en formato DD/MM/YYYY
     */
    formatDateDDMMYYYY(date, separator = '/') {
        const day = date.getDate().toString().padStart(2, '0');
        const month = (date.getMonth() + 1).toString().padStart(2, '0');
        const year = date.getFullYear();
        return `${day}${separator}${month}${separator}${year}`;
    }

    /**
     * Formatea fecha en formato MM/DD/YYYY
     */
    formatDateMMDDYYYY(date) {
        const day = date.getDate().toString().padStart(2, '0');
        const month = (date.getMonth() + 1).toString().padStart(2, '0');
        const year = date.getFullYear();
        return `${month}/${day}/${year}`;
    }

    /**
     * Formatea fecha en formato YYYY-MM-DD
     */
    formatDateYYYYMMDD(date) {
        const day = date.getDate().toString().padStart(2, '0');
        const month = (date.getMonth() + 1).toString().padStart(2, '0');
        const year = date.getFullYear();
        return `${year}-${month}-${day}`;
    }

    /**
     * Actualiza la configuración del sistema
     * 
     * @param {Object} settings Nueva configuración
     */
    updateSystemSettings(settings) {
        this.systemSettings = { ...this.systemSettings, ...settings };
        localStorage.setItem('app:system:settings:v1', JSON.stringify(this.systemSettings));
    }

    /**
     * Obtiene la configuración actual del sistema
     * 
     * @returns {Object} Configuración actual
     */
    getSystemSettings() {
        return this.systemSettings;
    }
}

// Crear instancia global
window.dateHelper = new DateHelper();

// Exportar para uso en módulos
if (typeof module !== 'undefined' && module.exports) {
    module.exports = DateHelper;
}
