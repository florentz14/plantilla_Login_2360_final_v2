/**
 * Litepicker - Modern Date Picker
 * Versión simplificada para mejor UX
 */
class Litepicker {
    constructor(options = {}) {
        this.options = {
            element: null,
            format: 'DD/MM/YYYY',
            lang: 'es',
            autoApply: true,
            singleMode: true,
            numberOfMonths: 1,
            numberOfColumns: 1,
            showWeekNumbers: false,
            showTooltip: true,
            ...options
        };
        
        this.isOpen = false;
        this.selectedDate = null;
        this.currentMonth = new Date().getMonth();
        this.currentYear = new Date().getFullYear();
        
        this.months = [
            'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
            'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
        ];
        
        this.weekdays = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];
        
        this.init();
    }
    
    init() {
        if (this.options.element) {
            this.createPicker();
            this.bindEvents();
        }
    }
    
    createPicker() {
        const element = document.querySelector(this.options.element);
        if (!element) return;
        
        // Crear contenedor del picker
        this.picker = document.createElement('div');
        this.picker.className = 'litepicker-container';
        this.picker.style.cssText = `
            position: absolute;
            top: 100%;
            left: 0;
            z-index: 1000;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border: 1px solid #e2e8f0;
            padding: 16px;
            min-width: 280px;
            display: none;
        `;
        
        // Crear header
        this.createHeader();
        
        // Crear calendario
        this.createCalendar();
        
        // Insertar después del elemento
        element.parentNode.insertBefore(this.picker, element.nextSibling);
        
        // Posicionar relativamente
        element.style.position = 'relative';
    }
    
    createHeader() {
        const header = document.createElement('div');
        header.className = 'litepicker-header';
        header.style.cssText = `
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e2e8f0;
        `;
        
        // Botón anterior
        const prevBtn = document.createElement('button');
        prevBtn.innerHTML = '‹';
        prevBtn.className = 'litepicker-nav litepicker-prev';
        prevBtn.style.cssText = `
            background: #f3f4f6;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            color: #374151;
            cursor: pointer;
            font-size: 18px;
            font-weight: 600;
            height: 32px;
            width: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s ease;
        `;
        
        // Título del mes/año
        const title = document.createElement('div');
        title.className = 'litepicker-title';
        title.style.cssText = `
            font-size: 16px;
            font-weight: 600;
            color: #374151;
            text-align: center;
            flex: 1;
        `;
        
        // Botón siguiente
        const nextBtn = document.createElement('button');
        nextBtn.innerHTML = '›';
        nextBtn.className = 'litepicker-nav litepicker-next';
        nextBtn.style.cssText = prevBtn.style.cssText;
        
        // Eventos de navegación
        prevBtn.addEventListener('click', () => this.navigateMonth(-1));
        nextBtn.addEventListener('click', () => this.navigateMonth(1));
        
        // Hover effects
        [prevBtn, nextBtn].forEach(btn => {
            btn.addEventListener('mouseenter', () => {
                btn.style.background = '#e5e7eb';
                btn.style.borderColor = '#9ca3af';
            });
            btn.addEventListener('mouseleave', () => {
                btn.style.background = '#f3f4f6';
                btn.style.borderColor = '#d1d5db';
            });
        });
        
        header.appendChild(prevBtn);
        header.appendChild(title);
        header.appendChild(nextBtn);
        
        this.picker.appendChild(header);
        this.titleElement = title;
    }
    
    createCalendar() {
        const calendar = document.createElement('div');
        calendar.className = 'litepicker-calendar';
        calendar.style.cssText = `
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 4px;
        `;
        
        // Días de la semana
        this.weekdays.forEach(day => {
            const dayElement = document.createElement('div');
            dayElement.textContent = day;
            dayElement.style.cssText = `
                text-align: center;
                font-size: 12px;
                font-weight: 600;
                color: #6b7280;
                padding: 8px 4px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            `;
            calendar.appendChild(dayElement);
        });
        
        this.picker.appendChild(calendar);
        this.calendarElement = calendar;
        
        this.renderCalendar();
    }
    
    renderCalendar() {
        // Limpiar días existentes
        const existingDays = this.calendarElement.querySelectorAll('.litepicker-day');
        existingDays.forEach(day => day.remove());
        
        // Actualizar título
        this.titleElement.textContent = `${this.months[this.currentMonth]} ${this.currentYear}`;
        
        // Obtener primer día del mes y número de días
        const firstDay = new Date(this.currentYear, this.currentMonth, 1);
        const lastDay = new Date(this.currentYear, this.currentMonth + 1, 0);
        const startDate = new Date(firstDay);
        startDate.setDate(startDate.getDate() - firstDay.getDay());
        
        // Generar días
        for (let i = 0; i < 42; i++) {
            const date = new Date(startDate);
            date.setDate(startDate.getDate() + i);
            
            const dayElement = document.createElement('div');
            dayElement.className = 'litepicker-day';
            dayElement.textContent = date.getDate();
            dayElement.dataset.date = this.formatDate(date);
            
            const isCurrentMonth = date.getMonth() === this.currentMonth;
            const isToday = this.isSameDay(date, new Date());
            const isSelected = this.selectedDate && this.isSameDay(date, this.selectedDate);
            
            dayElement.style.cssText = `
                text-align: center;
                padding: 8px;
                cursor: pointer;
                border-radius: 6px;
                transition: all 0.15s ease;
                font-weight: 500;
                color: ${isCurrentMonth ? '#374151' : '#d1d5db'};
                background: ${isSelected ? '#3b82f6' : 'transparent'};
                color: ${isSelected ? '#ffffff' : (isCurrentMonth ? '#374151' : '#d1d5db')};
                font-weight: ${isSelected ? '600' : (isToday ? '600' : '500')};
            `;
            
            if (isToday && !isSelected) {
                dayElement.style.background = '#dbeafe';
                dayElement.style.color = '#1d4ed8';
            }
            
            // Eventos
            if (isCurrentMonth) {
                dayElement.addEventListener('click', () => this.selectDate(date));
                dayElement.addEventListener('mouseenter', () => {
                    if (!isSelected) {
                        dayElement.style.background = '#f3f4f6';
                    }
                });
                dayElement.addEventListener('mouseleave', () => {
                    if (!isSelected) {
                        dayElement.style.background = isToday ? '#dbeafe' : 'transparent';
                    }
                });
            } else {
                dayElement.style.cursor = 'not-allowed';
            }
            
            this.calendarElement.appendChild(dayElement);
        }
    }
    
    navigateMonth(direction) {
        this.currentMonth += direction;
        if (this.currentMonth < 0) {
            this.currentMonth = 11;
            this.currentYear--;
        } else if (this.currentMonth > 11) {
            this.currentMonth = 0;
            this.currentYear++;
        }
        this.renderCalendar();
    }
    
    selectDate(date) {
        this.selectedDate = date;
        this.renderCalendar();
        
        // Actualizar input
        const element = document.querySelector(this.options.element);
        if (element) {
            element.value = this.formatDate(date);
            element.dispatchEvent(new Event('change'));
        }
        
        // Cerrar picker si autoApply
        if (this.options.autoApply) {
            this.hide();
        }
    }
    
    bindEvents() {
        const element = document.querySelector(this.options.element);
        if (!element) return;
        
        // Click en input
        element.addEventListener('click', (e) => {
            e.preventDefault();
            this.toggle();
        });
        
        // Focus en input
        element.addEventListener('focus', (e) => {
            e.preventDefault();
            this.show();
        });
        
        // Click fuera para cerrar
        document.addEventListener('click', (e) => {
            if (!this.picker.contains(e.target) && !element.contains(e.target)) {
                this.hide();
            }
        });
        
        // Escape para cerrar
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                this.hide();
            }
        });
    }
    
    show() {
        this.picker.style.display = 'block';
        this.isOpen = true;
        this.renderCalendar();
    }
    
    hide() {
        this.picker.style.display = 'none';
        this.isOpen = false;
    }
    
    toggle() {
        if (this.isOpen) {
            this.hide();
        } else {
            this.show();
        }
    }
    
    formatDate(date) {
        const day = String(date.getDate()).padStart(2, '0');
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const year = date.getFullYear();
        return `${day}/${month}/${year}`;
    }
    
    isSameDay(date1, date2) {
        return date1.getDate() === date2.getDate() &&
               date1.getMonth() === date2.getMonth() &&
               date1.getFullYear() === date2.getFullYear();
    }
}

// Auto-inicialización para inputs con clase 'litepicker'
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('input[type="date"], input[type="text"].litepicker');
    inputs.forEach(input => {
        new Litepicker({
            element: `#${input.id}`,
            format: 'DD/MM/YYYY',
            lang: 'es',
            autoApply: true
        });
    });
});

// Exportar para uso global
window.Litepicker = Litepicker;
