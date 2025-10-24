// Date-fns initialization
import { 
    format, 
    parseISO, 
    isValid, 
    isBefore, 
    isAfter, 
    isToday, 
    isYesterday, 
    isTomorrow,
    differenceInDays,
    differenceInHours,
    differenceInMinutes,
    addDays,
    subDays,
    startOfDay,
    endOfDay
} from 'date-fns';
import { es } from 'date-fns/locale';

// Hacer date-fns disponible globalmente
window.dateFns = {
    format,
    parseISO,
    isValid,
    isBefore,
    isAfter,
    isToday,
    isYesterday,
    isTomorrow,
    differenceInDays,
    differenceInHours,
    differenceInMinutes,
    addDays,
    subDays,
    startOfDay,
    endOfDay,
    locale: es
};

// Función helper para validar fechas
window.validateDate = function(dateString, format = 'yyyy-MM-dd') {
    if (!dateString) return null;
    
    try {
        const date = parseISO(dateString);
        if (isValid(date)) {
            return date;
        }
        return null;
    } catch (error) {
        console.error('Error parsing date:', error);
        return null;
    }
};

// Función helper para formatear fechas
window.formatDate = function(date, formatString = 'dd/MM/yyyy') {
    if (!date) return '';
    
    try {
        const dateObj = date instanceof Date ? date : parseISO(date);
        if (isValid(dateObj)) {
            return format(dateObj, formatString, { locale: es });
        }
        return '';
    } catch (error) {
        console.error('Error formatting date:', error);
        return '';
    }
};

console.log('Date-fns initialized successfully');
