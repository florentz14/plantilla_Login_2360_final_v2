// Flatpickr initialization
import flatpickr from 'flatpickr';
import 'flatpickr/dist/flatpickr.min.css';
import 'flatpickr/dist/themes/material_blue.css';

// Hacer flatpickr disponible globalmente
window.flatpickr = flatpickr;

// Inicializar Flatpickr cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    console.log('Inicializando Flatpickr...');
    
    // Initialize Flatpickr for date inputs
    const dateInputs = document.querySelectorAll('.flatpickr-date');
    dateInputs.forEach(function(input) {
        console.log('Configurando Flatpickr para:', input.name);
        flatpickr(input, {
            locale: 'es',
            dateFormat: 'Y-m-d',
            allowInput: true,
            clickOpens: true,
            disableMobile: false,
            static: false,
            position: 'auto',
            appendTo: document.body,
            theme: 'material_blue',
            closeOnSelect: true,
            animate: true,
            maxDate: 'today',
            placeholder: input.placeholder || 'Seleccionar fecha...',
            onChange: function(selectedDates, dateStr, instance) {
                // Proporcionar feedback visual al seleccionar una fecha
                if (selectedDates.length > 0) {
                    input.style.borderColor = '#10b981';
                    setTimeout(() => {
                        input.style.borderColor = '';
                    }, 2000);
                }
            }
        });
    });
    
    // Initialize Flatpickr for date range inputs
    const dateRangeInputs = document.querySelectorAll('.flatpickr-range');
    dateRangeInputs.forEach(function(input) {
        flatpickr(input, {
            locale: 'es',
            mode: 'range',
            dateFormat: 'Y-m-d',
            allowInput: true,
            clickOpens: true,
            disableMobile: true,
            placeholder: input.placeholder || 'Seleccionar rango de fechas...'
        });
    });
    
    // Initialize Flatpickr for datetime inputs
    const datetimeInputs = document.querySelectorAll('.flatpickr-datetime');
    datetimeInputs.forEach(function(input) {
        flatpickr(input, {
            locale: 'es',
            enableTime: true,
            dateFormat: 'Y-m-d H:i',
            allowInput: true,
            clickOpens: true,
            disableMobile: true,
            placeholder: input.placeholder || 'Seleccionar fecha y hora...'
        });
    });
    
    console.log('Flatpickr inicializado correctamente');
});

console.log('Flatpickr initialization script loaded');
