/**
 * Settings Modal JavaScript
 * Funcionalidad del modal de configuraciones
 * Incluye: FirenzeiSelect, Flatpickr, Date-fns utilities
 */

// Initialize FirenzeiSelect for beautiful selects
function initializeFirenzeiSelects() {
    // Initialize date format select
    const dateFormatElement = document.querySelector('#dateFormat');
    if (!dateFormatElement) {
        console.log('dateFormat element not found, skipping FirenzeiSelect initialization');
        return;
    }
    
    // Initialize FirenzeiSelect for date format
    if (window.firenzeiSelect) {
        window.firenzeiSelect('#dateFormat', {
            searchEnabled: false,
            placeholder: 'Seleccionar formato de fecha',
            noResultsText: 'No se encontraron formatos',
            noChoicesText: 'No hay formatos disponibles'
        });
    }

    // Initialize time format select
    const timeFormatElement = document.querySelector('#timeFormat');
    if (!timeFormatElement) {
        console.log('timeFormat element not found, skipping FirenzeiSelect initialization');
        return;
    }
    
    // Initialize FirenzeiSelect for time format
    if (window.firenzeiSelect) {
        window.firenzeiSelect('#timeFormat', {
            searchEnabled: false,
            placeholder: 'Seleccionar formato de hora',
            noResultsText: 'No se encontraron formatos',
            noChoicesText: 'No hay formatos disponibles'
        });
    }

    // Store references for later use
    window.dateFormatSelect = dateFormatElement;
    window.timeFormatSelect = timeFormatElement;
}

// Initialize Flatpickr for beautiful date pickers
function initializeFlatpickr() {
    // Single date picker - Start Date
    flatpickr("#startDate", {
        dateFormat: "d/m/Y",
        allowInput: false,
        clickOpens: true,
        locale: flatpickr.l10ns.es,
        placeholder: "Seleccionar fecha inicio"
    });

    // Single date picker - End Date
    flatpickr("#endDate", {
        dateFormat: "d/m/Y",
        allowInput: false,
        clickOpens: true,
        locale: flatpickr.l10ns.es,
        placeholder: "Seleccionar fecha fin"
    });

    // Date range picker
    flatpickr("#dateRange", {
        mode: "range",
        dateFormat: "d/m/Y",
        allowInput: false,
        clickOpens: true,
        locale: flatpickr.l10ns.es,
        placeholder: "Seleccionar rango de fechas",
        onChange: function(selectedDates, dateStr, instance) {
            if (selectedDates.length === 2) {
                // Use Date-fns utilities for advanced date manipulation
                const rangeInfo = window.dateUtils.getRangeInfo(selectedDates[0], selectedDates[1]);
                console.log('Date range selected:', dateStr);
                console.log('Range info:', rangeInfo);
                
                // You can use this info for calculations, validations, etc.
                if (rangeInfo.days > 365) {
                    console.warn('Rango de fechas muy amplio (> 1 año)');
                }
            }
        }
    });

    // DateTime picker
    flatpickr("#dateTime", {
        enableTime: true,
        dateFormat: "d/m/Y H:i",
        allowInput: false,
        clickOpens: true,
        locale: flatpickr.l10ns.es,
        placeholder: "Seleccionar fecha y hora",
        onChange: function(selectedDates, dateStr, instance) {
            console.log('Date time selected:', dateStr);
        }
    });

    // Store references for later use
    window.startDatePicker = flatpickr("#startDate");
    window.endDatePicker = flatpickr("#endDate");
    window.dateRangePicker = flatpickr("#dateRange");
    window.dateTimePicker = flatpickr("#dateTime");
}

// Date-fns utility functions for advanced date manipulation
function initializeDateUtils() {
    // Check if date-fns is available
    if (typeof dateFns === 'undefined') {
        console.log('date-fns not available, skipping date utils initialization');
        return;
    }
    
    // Make date-fns functions globally available
    window.dateFns = {
        format: dateFns.format,
        parseISO: dateFns.parseISO,
        addDays: dateFns.addDays,
        subDays: dateFns.subDays,
        addWeeks: dateFns.addWeeks,
        addMonths: dateFns.addMonths,
        addYears: dateFns.addYears,
        differenceInDays: dateFns.differenceInDays,
        differenceInWeeks: dateFns.differenceInWeeks,
        differenceInMonths: dateFns.differenceInMonths,
        differenceInYears: dateFns.differenceInYears,
        isAfter: dateFns.isAfter,
        isBefore: dateFns.isBefore,
        isSameDay: dateFns.isSameDay,
        isSameWeek: dateFns.isSameWeek,
        isSameMonth: dateFns.isSameMonth,
        isSameYear: dateFns.isSameYear,
        startOfDay: dateFns.startOfDay,
        endOfDay: dateFns.endOfDay,
        startOfWeek: dateFns.startOfWeek,
        endOfWeek: dateFns.endOfWeek,
        startOfMonth: dateFns.startOfMonth,
        endOfMonth: dateFns.endOfMonth,
        startOfYear: dateFns.startOfYear,
        endOfYear: dateFns.endOfYear,
        isValid: dateFns.isValid,
        parse: dateFns.parse,
        locale: dateFns.es
    };

    // Utility functions for common date operations
    window.dateUtils = {
        // Format date in Spanish
        formatDate: function(date, format = 'dd/MM/yyyy') {
            return dateFns.format(new Date(date), format, { locale: dateFns.es });
        },

        // Get date range info
        getRangeInfo: function(startDate, endDate) {
            const start = new Date(startDate);
            const end = new Date(endDate);
            
            return {
                days: dateFns.differenceInDays(end, start),
                weeks: dateFns.differenceInWeeks(end, start),
                months: dateFns.differenceInMonths(end, start),
                years: dateFns.differenceInYears(end, start),
                startFormatted: dateFns.format(start, 'dd/MM/yyyy', { locale: dateFns.es }),
                endFormatted: dateFns.format(end, 'dd/MM/yyyy', { locale: dateFns.es })
            };
        },

        // Get preset date ranges
        getPresetRanges: function() {
            const today = new Date();
            return {
                today: {
                    label: 'Hoy',
                    start: dateFns.startOfDay(today),
                    end: dateFns.endOfDay(today)
                },
                yesterday: {
                    label: 'Ayer',
                    start: dateFns.startOfDay(dateFns.subDays(today, 1)),
                    end: dateFns.endOfDay(dateFns.subDays(today, 1))
                },
                thisWeek: {
                    label: 'Esta semana',
                    start: dateFns.startOfWeek(today, { locale: dateFns.es }),
                    end: dateFns.endOfWeek(today, { locale: dateFns.es })
                },
                lastWeek: {
                    label: 'Semana pasada',
                    start: dateFns.startOfWeek(dateFns.subWeeks(today, 1), { locale: dateFns.es }),
                    end: dateFns.endOfWeek(dateFns.subWeeks(today, 1), { locale: dateFns.es })
                },
                thisMonth: {
                    label: 'Este mes',
                    start: dateFns.startOfMonth(today),
                    end: dateFns.endOfMonth(today)
                },
                lastMonth: {
                    label: 'Mes pasado',
                    start: dateFns.startOfMonth(dateFns.subMonths(today, 1)),
                    end: dateFns.endOfMonth(dateFns.subMonths(today, 1))
                },
                thisYear: {
                    label: 'Este año',
                    start: dateFns.startOfYear(today),
                    end: dateFns.endOfYear(today)
                },
                lastYear: {
                    label: 'Año pasado',
                    start: dateFns.startOfYear(dateFns.subYears(today, 1)),
                    end: dateFns.endOfYear(dateFns.subYears(today, 1))
                },
                last7Days: {
                    label: 'Últimos 7 días',
                    start: dateFns.subDays(today, 6),
                    end: today
                },
                last30Days: {
                    label: 'Últimos 30 días',
                    start: dateFns.subDays(today, 29),
                    end: today
                },
                last90Days: {
                    label: 'Últimos 90 días',
                    start: dateFns.subDays(today, 89),
                    end: today
                }
            };
        },

        // Validate date range
        validateRange: function(startDate, endDate) {
            const start = new Date(startDate);
            const end = new Date(endDate);
            
            if (!dateFns.isValid(start) || !dateFns.isValid(end)) {
                return { valid: false, message: 'Fechas inválidas' };
            }
            
            if (dateFns.isAfter(start, end)) {
                return { valid: false, message: 'La fecha de inicio debe ser anterior a la fecha de fin' };
            }
            
            return { valid: true };
        },

        // Get relative time
        getRelativeTime: function(date) {
            const now = new Date();
            const target = new Date(date);
            
            const diffInMinutes = Math.floor((now - target) / (1000 * 60));
            const diffInHours = Math.floor(diffInMinutes / 60);
            const diffInDays = Math.floor(diffInHours / 24);
            
            if (diffInMinutes < 1) return 'Hace un momento';
            if (diffInMinutes < 60) return `Hace ${diffInMinutes} minuto${diffInMinutes > 1 ? 's' : ''}`;
            if (diffInHours < 24) return `Hace ${diffInHours} hora${diffInHours > 1 ? 's' : ''}`;
            if (diffInDays < 7) return `Hace ${diffInDays} día${diffInDays > 1 ? 's' : ''}`;
            
            return dateFns.format(target, 'dd/MM/yyyy', { locale: dateFns.es });
        }
    };

    console.log('Date-fns utilities initialized');
}

// Function to set preset date ranges
function setPresetRange(rangeType) {
    if (!window.dateUtils) {
        console.error('Date utilities not initialized');
        return;
    }

    const presetRanges = window.dateUtils.getPresetRanges();
    const range = presetRanges[rangeType];
    
    if (range && window.dateRangePicker) {
        // Set the date range picker with the preset dates
        window.dateRangePicker.setDate([range.start, range.end], false);
        
        // Show info about the selected range
        const rangeInfo = window.dateUtils.getRangeInfo(range.start, range.end);
        console.log(`${range.label} seleccionado:`, {
            start: rangeInfo.startFormatted,
            end: rangeInfo.endFormatted,
            days: rangeInfo.days,
            weeks: rangeInfo.weeks
        });
    }
}

// Function to update Date-fns demo
function updateDateFnsDemo() {
    if (!window.dateUtils || !window.dateFns) {
        console.error('Date utilities not initialized');
        return;
    }

    const now = new Date();
    
    // Update demo elements
    const elements = {
        currentDate: window.dateUtils.formatDate(now),
        sevenDaysAgo: window.dateUtils.formatDate(window.dateFns.subDays(now, 7)),
        monthStart: window.dateUtils.formatDate(window.dateFns.startOfMonth(now)),
        monthEnd: window.dateUtils.formatDate(window.dateFns.endOfMonth(now))
    };

    // Update DOM elements
    Object.keys(elements).forEach(id => {
        const element = document.getElementById(id);
        if (element) {
            element.textContent = elements[id];
        }
    });
}

// Settings management functions
function initializeSettings() {
    // Load saved settings
    loadSettings();
    
    // Attach event listeners
    attachSettingsEventListeners();
}

function attachSettingsEventListeners() {
    // Theme radio buttons
    document.querySelectorAll('input[name="theme"]').forEach(radio => {
        radio.addEventListener('change', function() {
            applyTheme(this.value);
        });
    });

    // Language radio buttons
    document.querySelectorAll('input[name="language"]').forEach(radio => {
        radio.addEventListener('change', function() {
            changeLanguage(this.value);
        });
    });

    // Color scheme buttons
    document.querySelectorAll('.color-scheme-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove selected class from all buttons
            document.querySelectorAll('.color-scheme-btn').forEach(b => b.classList.remove('selected'));
            // Add selected class to clicked button
            this.classList.add('selected');
            // Apply color scheme
            const scheme = this.getAttribute('data-scheme');
            applyColorScheme(scheme);
        });
    });

    // Toggle switches
    document.querySelectorAll('.toggle-switch input').forEach(toggle => {
        toggle.addEventListener('change', function() {
            // Toggle functionality is handled by the switch itself
            console.log(`${this.getAttribute('data-setting')} changed to:`, this.checked);
        });
    });
}

function applyTheme(theme) {
    // Remove existing theme classes
    document.body.classList.remove('dark', 'light');
    
    if (theme === 'dark') {
        document.body.classList.add('dark');
    } else if (theme === 'light') {
        document.body.classList.add('light');
    } else if (theme === 'auto') {
        // Auto theme - use system preference
        if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            document.body.classList.add('dark');
        } else {
            document.body.classList.add('light');
        }
    }
}

function applyColorScheme(scheme) {
    document.documentElement.setAttribute('data-color-scheme', scheme);
}

function changeLanguage(lang) {
    // This would typically make an API call to change language
    console.log('Language changed to:', lang);
    // You can implement actual language switching logic here
}

function saveSettings() {
    const settings = {
        theme: document.querySelector('input[name="theme"]:checked')?.value || 'dark',
        language: document.querySelector('input[name="language"]:checked')?.value || 'es',
        colorScheme: document.documentElement.getAttribute('data-color-scheme') || 'blue-purple',
        dateFormat: window.dateFormatChoice?.getValue().value || 'DD/MM/YYYY',
        timeFormat: window.timeFormatChoice?.getValue().value || '12h',
        compactMode: document.querySelector('.toggle-switch[data-setting="compact"]')?.checked || false,
        fixedSidebar: document.querySelector('.toggle-switch[data-setting="sidebar"]')?.checked || true,
        showBreadcrumbs: document.querySelector('.toggle-switch[data-setting="breadcrumbs"]')?.checked || true,
        emailNotifications: document.querySelector('.toggle-switch[data-setting="email"]')?.checked || true,
        pushNotifications: document.querySelector('.toggle-switch[data-setting="push"]')?.checked || false,
        soundAlerts: document.querySelector('.toggle-switch[data-setting="sound"]')?.checked || true,
        desktopNotifications: document.querySelector('.toggle-switch[data-setting="desktop"]')?.checked || false
    };
    
    localStorage.setItem('dashboardSettings', JSON.stringify(settings));
    console.log('Settings saved:', settings);
}

function loadSettings() {
    const saved = localStorage.getItem('dashboardSettings');
    if (saved) {
        const settings = JSON.parse(saved);
        
        // Apply theme
        if (settings.theme) {
            const themeRadio = document.querySelector(`input[name="theme"][value="${settings.theme}"]`);
            if (themeRadio) {
                themeRadio.checked = true;
                applyTheme(settings.theme);
            }
        }
        
        // Apply language
        if (settings.language) {
            const languageRadio = document.querySelector(`input[name="language"][value="${settings.language}"]`);
            if (languageRadio) {
                languageRadio.checked = true;
            }
        }
        
        // Apply color scheme
        if (settings.colorScheme) {
            applyColorScheme(settings.colorScheme);
        }
        
        // Apply date and time formats
        if (settings.dateFormat && window.dateFormatChoice) {
            window.dateFormatChoice.setChoiceByValue(settings.dateFormat);
        }
        if (settings.timeFormat && window.timeFormatChoice) {
            window.timeFormatChoice.setChoiceByValue(settings.timeFormat);
        }
        
        // Apply other settings
        Object.keys(settings).forEach(key => {
            const element = document.querySelector(`[data-setting="${key}"]`);
            if (element && typeof settings[key] === 'boolean') {
                element.checked = settings[key];
            }
        });
    }
}

function resetSettings() {
    localStorage.removeItem('dashboardSettings');
    location.reload(); // Reload to apply default settings
}

// Make functions globally available
window.setPresetRange = setPresetRange;
window.initializeSettings = initializeSettings;
window.saveSettings = saveSettings;
window.resetSettings = resetSettings;

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    // Initialize settings
    initializeSettings();
    
    // Initialize FirenzeiSelect, Flatpickr, and Date-fns after a short delay to ensure DOM is ready
    setTimeout(function() {
        initializeFirenzeiSelects();
        initializeFlatpickr();
        initializeDateUtils();
        updateDateFnsDemo();
    }, 100);
});
