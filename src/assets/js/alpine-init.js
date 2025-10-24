import Alpine from 'alpinejs';
import { focus } from '@alpinejs/focus';
import { intersect } from '@alpinejs/intersect';
import { mask } from '@alpinejs/mask';
import { persist } from '@alpinejs/persist';
import { default as firenzeiSelect } from './firenzei-select-init.js';
import { UploadAvatar, initUploadAvatar, createUploadAvatar } from './upload-avatar-init.js';

// Registrar plugins de Alpine.js
Alpine.plugin(focus);
Alpine.plugin(intersect);
Alpine.plugin(mask);
Alpine.plugin(persist);

// Registrar firenzeiSelect
Alpine.data('firenzeiSelect', firenzeiSelect);

// Registrar UploadAvatar
Alpine.data('UploadAvatar', UploadAvatar);

// Hacer funciones helper disponibles globalmente
window.initUploadAvatar = initUploadAvatar;
window.createUploadAvatar = createUploadAvatar;

// Registrar componente Breadcrumb
Alpine.data('breadcrumb', () => {
    if (typeof window.breadcrumb === 'function') {
        return window.breadcrumb;
    } else {
        console.warn('Breadcrumb component not found. Make sure breadcrumb-component.js is loaded.');
        return () => ({});
    }
});

// Configurar Alpine.js
Alpine.data('selectComponent', () => ({
    open: false,
    search: '',
    selected: null,
    options: [],
    filteredOptions: [],
    
    init() {
        this.filteredOptions = this.options;
    },
    
    toggle() {
        this.open = !this.open;
    },
    
    select(option) {
        this.selected = option;
        this.open = false;
        this.search = '';
    },
    
    filterOptions() {
        if (this.search === '') {
            this.filteredOptions = this.options;
        } else {
            this.filteredOptions = this.options.filter(option =>
                option.label.toLowerCase().includes(this.search.toLowerCase())
            );
        }
    },
    
    clearSelection() {
        this.selected = null;
        this.search = '';
    }
}));

Alpine.data('modalComponent', () => ({
    open: false,
    title: '',
    content: '',
    
    show(title, content) {
        this.title = title;
        this.content = content;
        this.open = true;
    },
    
    hide() {
        this.open = false;
    }
}));

Alpine.data('formComponent', () => ({
    loading: false,
    errors: {},
    success: false,
    
    async submit(formData, url, method = 'POST') {
        this.loading = true;
        this.errors = {};
        this.success = false;
        
        try {
            const response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(formData)
            });
            
            const result = await response.json();
            
            if (result.success) {
                this.success = true;
                if (result.redirect) {
                    window.location.href = result.redirect;
                }
            } else {
                this.errors = result.errors || {};
            }
        } catch (error) {
            console.error('Error:', error);
            this.errors = { general: 'Ha ocurrido un error inesperado' };
        } finally {
            this.loading = false;
        }
    },
    
    clearErrors() {
        this.errors = {};
        this.success = false;
    }
}));

Alpine.data('tableComponent', () => ({
    search: '',
    sortColumn: '',
    sortDirection: 'asc',
    selectedItems: [],
    selectAll: false,
    
    filterItems(items) {
        if (!this.search) return items;
        
        return items.filter(item => {
            return Object.values(item).some(value =>
                String(value).toLowerCase().includes(this.search.toLowerCase())
            );
        });
    },
    
    sortItems(items, column) {
        if (this.sortColumn === column) {
            this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            this.sortColumn = column;
            this.sortDirection = 'asc';
        }
        
        return items.sort((a, b) => {
            const aVal = a[column];
            const bVal = b[column];
            
            if (aVal < bVal) return this.sortDirection === 'asc' ? -1 : 1;
            if (aVal > bVal) return this.sortDirection === 'asc' ? 1 : -1;
            return 0;
        });
    },
    
    toggleSelectAll(items) {
        this.selectAll = !this.selectAll;
        this.selectedItems = this.selectAll ? items.map(item => item.id) : [];
    },
    
    toggleSelectItem(itemId) {
        const index = this.selectedItems.indexOf(itemId);
        if (index > -1) {
            this.selectedItems.splice(index, 1);
        } else {
            this.selectedItems.push(itemId);
        }
        this.selectAll = this.selectedItems.length === items.length;
    }
}));

Alpine.data('dropdownComponent', () => ({
    open: false,
    
    toggle() {
        this.open = !this.open;
    },
    
    close() {
        this.open = false;
    }
}));

Alpine.data('tabsComponent', () => ({
    activeTab: 0,
    tabs: [],
    
    init() {
        this.tabs = this.$el.querySelectorAll('[data-tab]');
    },
    
    setActiveTab(index) {
        this.activeTab = index;
    }
}));

Alpine.data('accordionComponent', () => ({
    openItems: [],
    
    toggleItem(index) {
        const isOpen = this.openItems.includes(index);
        if (isOpen) {
            this.openItems = this.openItems.filter(i => i !== index);
        } else {
            this.openItems.push(index);
        }
    },
    
    isOpen(index) {
        return this.openItems.includes(index);
    }
}));

Alpine.data('carouselComponent', () => ({
    currentIndex: 0,
    items: [],
    autoplay: false,
    interval: null,
    
    init() {
        this.items = this.$el.querySelectorAll('[data-carousel-item]');
        if (this.autoplay) {
            this.startAutoplay();
        }
    },
    
    next() {
        this.currentIndex = (this.currentIndex + 1) % this.items.length;
    },
    
    prev() {
        this.currentIndex = this.currentIndex === 0 ? this.items.length - 1 : this.currentIndex - 1;
    },
    
    goTo(index) {
        this.currentIndex = index;
    },
    
    startAutoplay() {
        this.interval = setInterval(() => {
            this.next();
        }, 3000);
    },
    
    stopAutoplay() {
        if (this.interval) {
            clearInterval(this.interval);
            this.interval = null;
        }
    }
}));

Alpine.data('notificationComponent', () => ({
    notifications: [],
    
    show(message, type = 'info', duration = 5000) {
        const notification = {
            id: Date.now(),
            message,
            type,
            duration
        };
        
        this.notifications.push(notification);
        
        if (duration > 0) {
            setTimeout(() => {
                this.remove(notification.id);
            }, duration);
        }
    },
    
    remove(id) {
        this.notifications = this.notifications.filter(n => n.id !== id);
    },
    
    clear() {
        this.notifications = [];
    }
}));

// Registrar componente SearchBox (versión simple)
Alpine.data('searchBox', () => {
    // Importar la función searchBox
    if (typeof window.searchBox === 'function') {
        return window.searchBox;
    } else {
        console.warn('SearchBox component not found. Make sure search-box-init.js is loaded.');
        return () => ({});
    }
});

// Registrar componente SearchBox Core (versión avanzada)
Alpine.data('searchBoxCore', () => {
    // Importar la función searchBoxCore del core
    if (typeof window.searchBoxCore === 'function') {
        return window.searchBoxCore;
    } else {
        console.warn('SearchBox Core component not found. Make sure search-box-core.js is loaded.');
        return () => ({});
    }
});

// Registrar componente SidebarMenu para menús dinámicos
Alpine.data('sidebarMenu', () => ({
    openSubmenu: null,
    
    init() {
        // Inicializar el componente
        console.log('SidebarMenu initialized');
    },
    
    toggleSubmenu(submenuId) {
        this.openSubmenu = this.openSubmenu === submenuId ? null : submenuId;
    },
    
    isSubmenuOpen(submenuId) {
        return this.openSubmenu === submenuId;
    }
}));

// Hacer Alpine.js disponible globalmente
window.Alpine = Alpine;

// Inicializar Alpine.js
Alpine.start();

console.log('Alpine.js initialized successfully');