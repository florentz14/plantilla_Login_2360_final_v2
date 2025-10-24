// Breadcrumb Component - Alpine.js
// Componente reutilizable para breadcrumbs dinámicos

function breadcrumb(config = {}) {
    return {
        // Configuración por defecto
        config: {
            items: [],
            showEllipsis: false,
            maxItems: 5,
            separator: 'chevron', // 'chevron', 'slash', 'arrow'
            animation: true,
            ...config
        },

        // Estado del componente
        items: [],
        showEllipsis: false,
        isInitialized: false,

        // Inicialización
        init() {
            this.items = this.config.items || [];
            this.showEllipsis = this.config.showEllipsis;
            this.isInitialized = true;
            
            // Aplicar lógica de ellipsis si es necesario
            this.handleEllipsis();
            
            console.log('🍞 Breadcrumb inicializado:', this.items);
        },

        // Manejar ellipsis cuando hay muchos elementos
        handleEllipsis() {
            if (this.items.length > this.config.maxItems) {
                this.showEllipsis = true;
                // Mantener solo los primeros y últimos elementos
                const firstItems = this.items.slice(0, 2);
                const lastItems = this.items.slice(-2);
                this.items = [...firstItems, { label: '...', href: '#', isCurrent: false, isEllipsis: true }, ...lastItems];
            }
        },

        // Manejar click en enlaces
        handleLinkClick(event, item) {
            // Prevenir navegación si es ellipsis
            if (item.isEllipsis) {
                event.preventDefault();
                return;
            }

            // Log para debugging
            console.log('🔗 Navegando a:', item.href);
            
            // Aquí puedes agregar lógica adicional como:
            // - Analytics
            // - Validaciones
            // - Navegación programática
        },

        // Método para actualizar breadcrumbs dinámicamente
        updateBreadcrumbs(newItems) {
            this.items = newItems;
            this.handleEllipsis();
            console.log('🔄 Breadcrumbs actualizados:', this.items);
        },

        // Método para agregar un elemento
        addItem(item) {
            this.items.push(item);
            this.handleEllipsis();
        },

        // Método para limpiar breadcrumbs
        clearBreadcrumbs() {
            this.items = [];
            this.showEllipsis = false;
        },

        // Obtener el separador SVG según la configuración
        getSeparatorSVG() {
            switch (this.config.separator) {
                case 'slash':
                    return `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>`;
                case 'arrow':
                    return `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>`;
                case 'chevron':
                default:
                    return `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>`;
            }
        }
    };
}

// Registrar el componente globalmente
if (typeof window !== 'undefined') {
    window.breadcrumb = breadcrumb;
}

// Exportar para uso en módulos
if (typeof module !== 'undefined' && module.exports) {
    module.exports = breadcrumb;
}