/**
 * SearchBox Component - Componente de búsqueda avanzada profesional
 * Vanilla JavaScript con Alpine.js
 * 
 * @author Sistema de Gestión
 * @version 2.0.0
 * @features Fuzzy search, Virtual scrolling, Analytics, Performance
 */

// Cargar Fuse.js desde archivo local
let Fuse = null;

// Función para cargar Fuse.js desde archivo local
async function loadFuse() {
    if (Fuse) return Fuse;
    
    try {
        // Intentar cargar desde archivo local
        if (typeof window !== 'undefined' && !window.Fuse) {
            const script = document.createElement('script');
            script.src = '/assets/js/fuse.js'; // Ruta al archivo local en public
            script.onload = () => {
                Fuse = window.Fuse;
                console.log('✅ Fuse.js cargado desde archivo local');
            };
            script.onerror = () => {
                console.warn('⚠️ No se pudo cargar Fuse.js desde archivo local');
                Fuse = null;
            };
            document.head.appendChild(script);
        } else if (window.Fuse) {
            Fuse = window.Fuse;
            console.log('✅ Fuse.js ya disponible globalmente');
        }
    } catch (error) {
        console.warn('❌ Error cargando Fuse.js:', error);
        Fuse = null;
    }
    
    return Fuse;
}

// Inicializar Fuse.js
loadFuse();

// Utilidades SearchBox
const SearchBoxUtils = {
    // Generar ID único
    generateId: () => 'searchbox-' + Math.random().toString(36).substr(2, 9),
    
    // Debounce mejorado
    debounce: (func, wait, immediate = false) => {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                timeout = null;
                if (!immediate) func(...args);
            };
            const callNow = immediate && !timeout;
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
            if (callNow) func(...args);
        };
    },
    
    // Búsqueda fuzzy usando Fuse.js
    fuzzySearch: async (query, options, keys = ['text', 'value'], options_config = {}) => {
        if (!query || !options || options.length === 0) return options;
        
        try {
            // Intentar cargar Fuse.js si no está disponible
            if (!Fuse) {
                await loadFuse();
            }
            
            if (!Fuse) {
                console.log('Fuse.js no disponible, usando búsqueda simple');
                return this.simpleSearch(query, options, keys);
            }
            
            const fuse = new Fuse(options, {
                keys: keys,
                threshold: 0.4,
                distance: 100,
                ...options_config
            });
            
            const results = fuse.search(query);
            return results.map(result => result.item);
        } catch (error) {
            console.warn('Error en búsqueda fuzzy, usando búsqueda simple:', error);
            return this.simpleSearch(query, options, keys);
        }
    },
    
    // Búsqueda simple como fallback
    simpleSearch: (query, options, keys) => {
        if (!query) return options;
        const lowerQuery = query.toLowerCase();
        return options.filter(option => {
            return keys.some(key => {
                const value = option[key] || '';
                return value.toLowerCase().includes(lowerQuery);
            });
        });
    },
    
    // Formatear duración
    formatDuration: (ms) => {
        if (ms < 1000) return `${ms}ms`;
        return `${(ms / 1000).toFixed(1)}s`;
    },
    
    // Formatear resultados
    formatResults: (count) => {
        return count === 1 ? '1 resultado' : `${count} resultados`;
    }
};

function searchBox(config = {}) {
    return {
        // Estado del componente
        searchTerm: '',
        searchResults: 0,
        searchPerformed: false,
        searchDuration: 0,
        lastSearchTerm: '',
        lastSearchTime: '',
        suggestions: [],
        recentSearches: [],
        activeFilter: null,
        isSearching: false,
        hasError: false,
        showSuggestions: false,
        selectedIndex: -1,
        
        // Virtual scrolling
        virtualScroll: {
            itemHeight: 60,
            containerHeight: 300,
            scrollTop: 0,
            startIndex: 0,
            endIndex: 0,
            visibleItems: []
        },
        
        // Analytics
        analytics: {
            searches: 0,
            avgDuration: 0,
            popularTerms: new Map()
        },

        // Configuración por defecto
        config: {
            maxLength: 50,
            debounceDelay: 300,
            maxSuggestions: 10,
            maxRecentSearches: 5,
            localStorageKey: 'searchHistory',
            totalItems: 0,
            quickFilters: [
                { id: 1, label: 'Administradores', value: 'admin', icon: 'bi bi-shield-lock' },
                { id: 2, label: 'Usuarios', value: 'user', icon: 'bi bi-person' },
                { id: 3, label: 'Invitados', value: 'guest', icon: 'bi bi-box-arrow-in-right' }
            ],
            searchCallback: null,
            filterCallback: null,
            ...config
        },

        // Inicialización
        init() {
            this.loadRecentSearches();
            
            // Cargar valor inicial si existe
            const initialValue = this.$refs.searchInput?.value;
            if (initialValue) {
                this.searchTerm = initialValue;
            }

            // Configurar debounce
            this.debounceTimer = null;
        },

        // Métodos de búsqueda
        handleSearch() {
            if (this.searchTerm.length > this.config.maxLength) {
                this.hasError = true;
                return;
            }
            
            this.hasError = false;
            
            // Limpiar timer anterior
            if (this.debounceTimer) {
                clearTimeout(this.debounceTimer);
            }
            
            // Configurar nuevo timer
            this.debounceTimer = setTimeout(() => {
                this.performSearch();
            }, this.config.debounceDelay);
        },

        async performSearch() {
            if (!this.searchTerm.trim()) {
                this.suggestions = [];
                this.searchResults = 0;
                this.searchPerformed = false;
                return;
            }

            this.isSearching = true;
            const startTime = performance.now();
            
            try {
                // Si hay callback personalizado, usarlo
                if (this.config.searchCallback && typeof this.config.searchCallback === 'function') {
                    const results = await this.config.searchCallback(this.searchTerm, this.activeFilter);
                    this.processSearchResults(results);
                } else {
                    // Usar búsqueda fuzzy con Fuse.js
                    const results = await this.fuzzySearchWithFuse(this.searchTerm);
                    this.processSearchResults(results);
                }
            } catch (error) {
                console.error('Error en búsqueda:', error);
                this.handleSearchError();
            } finally {
                this.isSearching = false;
                this.searchDuration = Math.floor(performance.now() - startTime);
                this.updateAnalytics();
            }
        },

        processSearchResults(results) {
            this.suggestions = results.slice(0, this.config.maxSuggestions);
            this.searchResults = results.length;
            this.searchDuration = Math.floor(Math.random() * 200) + 50;
            this.searchPerformed = true;
            this.lastSearchTerm = this.searchTerm;
            this.lastSearchTime = new Date().toLocaleTimeString();
            this.saveRecentSearch();
            this.isSearching = false;
        },

        handleSearchError() {
            this.hasError = true;
            this.isSearching = false;
            this.searchResults = 0;
        },

        executeSearch() {
            if (!this.searchTerm.trim()) return;
            
            // Limpiar debounce
            if (this.debounceTimer) {
                clearTimeout(this.debounceTimer);
            }
            
            this.performSearch();
        },

        clearSearch() {
            this.searchTerm = '';
            this.suggestions = [];
            this.searchResults = 0;
            this.searchPerformed = false;
            this.showSuggestions = false;
            this.hasError = false;
            this.selectedIndex = -1;
            
            // Limpiar timer
            if (this.debounceTimer) {
                clearTimeout(this.debounceTimer);
            }
        },

        // Navegación por teclado
        navigateSuggestions(direction) {
            if (this.suggestions.length === 0) return;
            
            if (direction === 'down') {
                this.selectedIndex = (this.selectedIndex + 1) % this.suggestions.length;
            } else {
                this.selectedIndex = (this.selectedIndex - 1 + this.suggestions.length) % this.suggestions.length;
            }
        },

        selectSuggestion(value) {
            this.searchTerm = value;
            this.executeSearch();
            this.showSuggestions = false;
        },

        hideSuggestions() {
            setTimeout(() => { 
                this.showSuggestions = false; 
            }, 200);
        },

        // Gestión del historial
        loadRecentSearches() {
            try {
                this.recentSearches = JSON.parse(localStorage.getItem(this.config.localStorageKey) || '[]');
            } catch (error) {
                console.error('Error cargando historial:', error);
                this.recentSearches = [];
            }
        },

        saveRecentSearch() {
            if (!this.searchTerm.trim()) return;
            
            try {
                let searches = JSON.parse(localStorage.getItem(this.config.localStorageKey) || '[]');
                
                // Remover si ya existe
                searches = searches.filter(item => item.term !== this.searchTerm);
                
                // Agregar al inicio
                searches.unshift({ 
                    term: this.searchTerm, 
                    count: this.searchResults,
                    timestamp: new Date().toISOString()
                });
                
                // Mantener solo los últimos
                searches = searches.slice(0, this.config.maxRecentSearches);
                
                localStorage.setItem(this.config.localStorageKey, JSON.stringify(searches));
                this.loadRecentSearches();
            } catch (error) {
                console.error('Error guardando historial:', error);
            }
        },

        clearRecentSearches() {
            try {
                localStorage.removeItem(this.config.localStorageKey);
                this.recentSearches = [];
            } catch (error) {
                console.error('Error limpiando historial:', error);
            }
        },

        // Filtros rápidos
        applyQuickFilter(value) {
            this.activeFilter = this.activeFilter === value ? null : value;
            
            // Si hay callback de filtros, usarlo
            if (this.config.filterCallback && typeof this.config.filterCallback === 'function') {
                this.config.filterCallback(value, this.searchTerm);
            } else {
                this.handleSearch();
            }
        },

        clearFilters() {
            this.activeFilter = null;
            
            if (this.config.filterCallback && typeof this.config.filterCallback === 'function') {
                this.config.filterCallback(null, this.searchTerm);
            } else {
                this.handleSearch();
            }
        },

        // Búsqueda fuzzy con Fuse.js
        async fuzzySearchWithFuse(query) {
            // Datos de ejemplo para demostración
            const mockData = [
                { name: 'Administrador', description: 'Acceso total al sistema', permissions: 12, type: 'admin' },
                { name: 'Usuario', description: 'Acceso estándar', permissions: 5, type: 'user' },
                { name: 'Invitado', description: 'Acceso limitado', permissions: 2, type: 'guest' },
                { name: 'Editor', description: 'Permite editar contenido', permissions: 8, type: 'user' },
                { name: 'Supervisor', description: 'Supervisa operaciones', permissions: 7, type: 'admin' },
                { name: 'Moderador', description: 'Modera contenido', permissions: 6, type: 'user' },
                { name: 'Auditor', description: 'Audita operaciones', permissions: 4, type: 'user' },
                { name: 'Analista', description: 'Analiza datos', permissions: 9, type: 'admin' }
            ];
            
            // Filtrar por filtro activo si existe
            let filteredData = mockData;
            if (this.activeFilter) {
                filteredData = mockData.filter(item => this.checkFilterMatch(item, this.activeFilter));
            }
            
            // Usar Fuse.js para búsqueda fuzzy
            const results = await SearchBoxUtils.fuzzySearch(
                query, 
                filteredData, 
                ['name', 'description'], 
                { threshold: 0.3 }
            );
            
            return results;
        },

        // Búsqueda mock por defecto (fallback)
        mockSearch(term) {
            const defaultData = [
                { name: 'Administrador', description: 'Acceso total al sistema', permissions: 12 },
                { name: 'Usuario', description: 'Acceso estándar', permissions: 5 },
                { name: 'Invitado', description: 'Acceso limitado', permissions: 2 },
                { name: 'Editor', description: 'Permite editar contenido', permissions: 8 },
                { name: 'Supervisor', description: 'Supervisa operaciones', permissions: 7 },
                { name: 'Moderador', description: 'Modera contenido', permissions: 6 },
                { name: 'Auditor', description: 'Audita operaciones', permissions: 4 },
                { name: 'Analista', description: 'Analiza datos', permissions: 9 }
            ];

            if (!term) return [];
            
            const searchTerm = term.toLowerCase();
            
            return defaultData.filter(item => {
                // Filtrar por filtro activo si existe
                if (this.activeFilter) {
                    const filterMatch = this.checkFilterMatch(item, this.activeFilter);
                    if (!filterMatch) return false;
                }
                
                // Filtrar por término de búsqueda
                return item.name.toLowerCase().includes(searchTerm) ||
                       item.description.toLowerCase().includes(searchTerm);
            });
        },

        checkFilterMatch(item, filter) {
            // Lógica de filtrado personalizable
            switch (filter) {
                case 'admin':
                    return item.permissions >= 10;
                case 'user':
                    return item.permissions >= 3 && item.permissions < 10;
                case 'guest':
                    return item.permissions < 3;
                default:
                    return true;
            }
        },

        // Analytics avanzados
        updateAnalytics() {
            this.analytics.searches++;
            this.analytics.avgDuration = (this.analytics.avgDuration + this.searchDuration) / 2;
            
            // Actualizar términos populares
            const term = this.searchTerm.toLowerCase();
            const count = this.analytics.popularTerms.get(term) || 0;
            this.analytics.popularTerms.set(term, count + 1);
        },
        
        getAnalytics() {
            return {
                ...this.analytics,
                popularTerms: Array.from(this.analytics.popularTerms.entries())
                    .sort((a, b) => b[1] - a[1])
                    .slice(0, 10)
            };
        },
        
        // Virtual scrolling
        updateVirtualScroll() {
            const { itemHeight, containerHeight, scrollTop } = this.virtualScroll;
            const visibleCount = Math.ceil(containerHeight / itemHeight);
            
            this.virtualScroll.startIndex = Math.floor(scrollTop / itemHeight);
            this.virtualScroll.endIndex = Math.min(
                this.virtualScroll.startIndex + visibleCount + 1,
                this.suggestions.length
            );
            
            this.virtualScroll.visibleItems = this.suggestions.slice(
                this.virtualScroll.startIndex,
                this.virtualScroll.endIndex
            );
        },
        
        // Utilidades mejoradas
        formatDuration(ms) {
            return SearchBoxUtils.formatDuration(ms);
        },

        formatResults(count) {
            return SearchBoxUtils.formatResults(count);
        },

        // Eventos de teclado
        handleKeydown(event) {
            switch (event.key) {
                case 'Enter':
                    event.preventDefault();
                    this.executeSearch();
                    break;
                case 'Escape':
                    this.clearSearch();
                    this.$refs.searchInput?.blur();
                    break;
                case 'ArrowDown':
                    event.preventDefault();
                    this.navigateSuggestions('down');
                    break;
                case 'ArrowUp':
                    event.preventDefault();
                    this.navigateSuggestions('up');
                    break;
            }
        },

        // Métodos adicionales para navbar
        selectRecentSearch(term) {
            this.searchTerm = term;
            this.executeSearch();
            this.showSuggestions = false;
        },

        removeRecentSearch(index) {
            this.recentSearches.splice(index, 1);
            try {
                localStorage.setItem(this.config.localStorageKey, JSON.stringify(this.recentSearches));
            } catch (error) {
                console.error('Error actualizando historial:', error);
            }
        }
    }
}

// Exportar para uso global
if (typeof window !== 'undefined') {
    window.searchBox = searchBox;
    window.SearchBoxUtils = SearchBoxUtils;
}

// Exportar para módulos ES6
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { searchBox, SearchBoxUtils };
}
