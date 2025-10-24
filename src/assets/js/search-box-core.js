/**
 * SearchBox Component - Componente de búsqueda avanzada profesional
 * Vanilla JavaScript con Alpine.js
 * 
 * @author Sistema de Gestión
 * @version 2.0.0
 * @features Fuzzy search, Virtual scrolling, Analytics, Themes, Accessibility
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

class SearchBoxCore {
    constructor() {
        this.searchCache = new Map();
        this.requestController = null;
        this.eventListeners = new Map();
        this.analytics = {
            searches: 0,
            avgDuration: 0,
            popularTerms: new Map()
        };
    }

    // Sistema de eventos personalizado
    on(event, callback) {
        if (!this.eventListeners.has(event)) {
            this.eventListeners.set(event, []);
        }
        this.eventListeners.get(event).push(callback);
    }

    emit(event, data) {
        if (this.eventListeners.has(event)) {
            this.eventListeners.get(event).forEach(callback => callback(data));
        }
    }

    // Búsqueda fuzzy mejorada con Fuse.js
    async fuzzySearch(term, items, options = {}) {
        const { keys = ['name', 'description'], threshold = 0.3 } = options; // Reducido de 0.6 a 0.3
        
        if (!term) return items;
        
        console.log('🔍 Fuse.js búsqueda:', { term, itemsCount: items.length, keys, threshold });
        
        try {
            // Intentar cargar Fuse.js si no está disponible
            if (!Fuse) {
                await loadFuse();
            }
            
            if (!Fuse) {
                console.log('Fuse.js no disponible, usando búsqueda simple');
                return this.simpleSearch(term, items, keys);
            }
            
            const fuse = new Fuse(items, {
                keys: keys,
                threshold: threshold,
                distance: 100,
                includeScore: true,
                includeMatches: true
            });
            
            const results = fuse.search(term);
            console.log('🎯 Resultados Fuse.js:', { 
                term, 
                resultsCount: results.length, 
                results: results.map(r => ({ item: r.item.name, score: r.score }))
            });
            
            return results.map(result => result.item);
        } catch (error) {
            console.warn('Error en búsqueda fuzzy, usando búsqueda simple:', error);
            return this.simpleSearch(term, items, keys);
        }
    }

    // Búsqueda simple como fallback
    simpleSearch(term, items, keys) {
        if (!term) return items;
        const lowerTerm = term.toLowerCase();
        
        console.log('🔍 Búsqueda simple:', { term, itemsCount: items.length, keys });
        
        const results = items.filter(item => {
            return keys.some(key => {
                const value = item[key] || '';
                const matches = value.toLowerCase().includes(lowerTerm);
                if (matches) {
                    console.log(`✅ Coincidencia en ${key}:`, value);
                }
                return matches;
            });
        });
        
        console.log('🎯 Resultados búsqueda simple:', { term, resultsCount: results.length });
        return results;
    }

    calculateFuzzyScore(term, text) {
        if (text.includes(term)) return 1;
        
        let score = 0;
        let termIndex = 0;
        
        for (let i = 0; i < text.length && termIndex < term.length; i++) {
            if (text[i] === term[termIndex]) {
                score++;
                termIndex++;
            }
        }
        
        return termIndex === term.length ? score / term.length : 0;
    }

    // Highlighting de términos
    highlightTerm(text, term) {
        if (!term) return text;
        const regex = new RegExp(`(${term})`, 'gi');
        return text.replace(regex, '<mark class="search-highlight">$1</mark>');
    }

    // Cache inteligente
    getCachedResult(key) {
        return this.searchCache.get(key);
    }

    setCachedResult(key, result, ttl = 300000) { // 5 minutos por defecto
        setTimeout(() => this.searchCache.delete(key), ttl);
        this.searchCache.set(key, result);
    }

    // Analytics básicos
    trackSearch(term, results, duration) {
        this.analytics.searches++;
        this.analytics.avgDuration = ((this.analytics.avgDuration * (this.analytics.searches - 1)) + duration) / this.analytics.searches;
        
        const count = this.analytics.popularTerms.get(term) || 0;
        this.analytics.popularTerms.set(term, count + 1);
    }

    getAnalytics() {
        return {
            ...this.analytics,
            popularTerms: Array.from(this.analytics.popularTerms.entries())
                .sort((a, b) => b[1] - a[1])
                .slice(0, 10)
        };
    }
}

// Instancia global del core
const searchCore = new SearchBoxCore();

function searchBox(config = {}) {
    return {
        // Estado del componente
        searchTerm: '',
        searchResults: [],
        displayResults: [],
        searchPerformed: false,
        searchDuration: 0,
        lastSearchTerm: '',
        lastSearchTime: '',
        suggestions: [],
        recentSearches: [],
        activeFilters: new Set(),
        isSearching: false,
        hasError: false,
        errorMessage: '',
        showSuggestions: false,
        showAdvancedFilters: false,
        selectedIndex: -1,
        currentPage: 1,
        totalPages: 1,
        theme: 'light',

        // Virtual scrolling
        virtualScroll: {
            itemHeight: 60,
            containerHeight: 300,
            scrollTop: 0,
            startIndex: 0,
            endIndex: 0,
            visibleItems: []
        },

        // Configuración mejorada
        config: {
            maxLength: 100,
            debounceDelay: 200,
            maxSuggestions: 15,
            maxRecentSearches: 10,
            itemsPerPage: 20,
            localStorageKey: 'searchHistory',
            cacheEnabled: true,
            fuzzySearch: true,
            fuzzyThreshold: 0.4,
            highlightTerms: true,
            virtualScrolling: false,
            analytics: true,
            accessibility: true,
            themes: ['light', 'dark', 'system'],
            quickFilters: [
                { 
                    id: 'admin', 
                    label: 'Administradores', 
                    icon: 'bi bi-shield-lock',
                    color: 'red',
                    count: 0
                },
                { 
                    id: 'user', 
                    label: 'Usuarios', 
                    icon: 'bi bi-person',
                    color: 'blue',
                    count: 0
                },
                { 
                    id: 'guest', 
                    label: 'Invitados', 
                    icon: 'bi bi-box-arrow-in-right',
                    color: 'gray',
                    count: 0
                }
            ],
            searchFields: ['name', 'description', 'tags'],
            sortOptions: [
                { value: 'relevance', label: 'Relevancia' },
                { value: 'name', label: 'Nombre' },
                { value: 'date', label: 'Fecha' },
                { value: 'permissions', label: 'Permisos' }
            ],
            searchCallback: null,
            filterCallback: null,
            ...config
        },

        // Inicialización mejorada
        init() {
            this.loadRecentSearches();
            this.initializeTheme();
            this.setupAccessibility();
            this.calculateVirtualScroll();
            
            // Event listeners del core
            searchCore.on('search:start', (data) => this.onSearchStart(data));
            searchCore.on('search:complete', (data) => this.onSearchComplete(data));
            searchCore.on('search:error', (data) => this.onSearchError(data));

            // Cargar valor inicial
            const initialValue = this.$refs.searchInput?.value;
            if (initialValue) {
                this.searchTerm = initialValue;
                this.handleSearch();
            }

            this.debounceTimer = null;
            
            // Observar cambios de tema del sistema
            if (window.matchMedia) {
                window.matchMedia('(prefers-color-scheme: dark)').addListener(() => {
                    if (this.theme === 'system') {
                        this.applySystemTheme();
                    }
                });
            }
        },

        // Gestión de temas
        initializeTheme() {
            const savedTheme = localStorage.getItem('searchbox-theme') || 'system';
            this.setTheme(savedTheme);
        },

        setTheme(theme) {
            this.theme = theme;
            localStorage.setItem('searchbox-theme', theme);
            
            if (theme === 'system') {
                this.applySystemTheme();
            } else {
                document.documentElement.setAttribute('data-searchbox-theme', theme);
            }
        },

        applySystemTheme() {
            const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            document.documentElement.setAttribute('data-searchbox-theme', systemTheme);
        },

        // Accesibilidad
        setupAccessibility() {
            if (!this.config.accessibility) return;
            
            // Configurar ARIA
            this.$nextTick(() => {
                const input = this.$refs.searchInput;
                if (input) {
                    input.setAttribute('role', 'searchbox');
                    input.setAttribute('aria-label', 'Búsqueda avanzada');
                    input.setAttribute('aria-describedby', 'search-help');
                }

                const results = this.$refs.searchResults;
                if (results) {
                    results.setAttribute('role', 'listbox');
                    results.setAttribute('aria-label', 'Resultados de búsqueda');
                }
            });
        },

        // Búsqueda mejorada
        async handleSearch() {
            if (this.searchTerm.length > this.config.maxLength) {
                this.setError(`Máximo ${this.config.maxLength} caracteres`);
                return;
            }
            
            this.clearError();
            
            // Cancelar búsqueda anterior
            if (searchCore.requestController) {
                searchCore.requestController.abort();
            }
            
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
                this.resetSearch();
                return;
            }

            // Verificar cache
            const cacheKey = this.getCacheKey();
            if (this.config.cacheEnabled) {
                const cached = searchCore.getCachedResult(cacheKey);
                if (cached) {
                    this.processSearchResults(cached.results, cached.duration);
                    return;
                }
            }

            this.isSearching = true;
            searchCore.emit('search:start', { term: this.searchTerm });
            
            const startTime = performance.now();
            
            try {
                let results;
                
                if (this.config.searchCallback && typeof this.config.searchCallback === 'function') {
                    // Crear AbortController para la búsqueda
                    searchCore.requestController = new AbortController();
                    results = await this.config.searchCallback(
                        this.searchTerm, 
                        Array.from(this.activeFilters),
                        { signal: searchCore.requestController.signal }
                    );
                } else {
                    results = await this.mockSearchAdvanced(this.searchTerm);
                }
                
                const duration = performance.now() - startTime;
                
                // Guardar en cache
                if (this.config.cacheEnabled) {
                    searchCore.setCachedResult(cacheKey, { results, duration });
                }
                
                this.processSearchResults(results, duration);
                searchCore.emit('search:complete', { term: this.searchTerm, results, duration });
                
            } catch (error) {
                if (error.name !== 'AbortError') {
                    console.error('Error en búsqueda:', error);
                    this.handleSearchError(error.message);
                    searchCore.emit('search:error', { error: error.message });
                }
            }
        },

        processSearchResults(results, duration) {
            this.searchResults = results;
            this.searchDuration = Math.round(duration);
            this.searchPerformed = true;
            this.lastSearchTerm = this.searchTerm;
            this.lastSearchTime = new Date().toLocaleTimeString();
            
            // Paginación
            this.totalPages = Math.ceil(results.length / this.config.itemsPerPage);
            this.currentPage = 1;
            this.updateDisplayResults();
            
            // Virtual scrolling
            if (this.config.virtualScrolling) {
                this.calculateVirtualScroll();
            }
            
            // Actualizar contadores de filtros
            this.updateFilterCounts(results);
            
            this.saveRecentSearch();
            this.isSearching = false;
            
            // Analytics
            if (this.config.analytics) {
                searchCore.trackSearch(this.searchTerm, results, duration);
            }
        },

        // Búsqueda mock avanzada
        async mockSearchAdvanced(term) {
            return new Promise(async (resolve) => {
                setTimeout(async () => {
                    const defaultData = [
                        { 
                            id: 1,
                            name: 'Administrador Principal', 
                            description: 'Acceso total al sistema con privilegios completos', 
                            permissions: 12,
                            tags: ['admin', 'root', 'sistema'],
                            type: 'admin',
                            lastLogin: '2024-01-15',
                            avatar: 'https://ui-avatars.com/api/?name=Admin&background=dc2626&color=fff'
                        },
                        { 
                            id: 2,
                            name: 'Usuario Estándar', 
                            description: 'Acceso básico para operaciones cotidianas', 
                            permissions: 5,
                            tags: ['user', 'básico', 'estándar'],
                            type: 'user',
                            lastLogin: '2024-01-14',
                            avatar: 'https://ui-avatars.com/api/?name=User&background=2563eb&color=fff'
                        },
                        { 
                            id: 3,
                            name: 'Invitado Temporal', 
                            description: 'Acceso limitado y temporal al sistema', 
                            permissions: 2,
                            tags: ['guest', 'temporal', 'limitado'],
                            type: 'guest',
                            lastLogin: '2024-01-10',
                            avatar: 'https://ui-avatars.com/api/?name=Guest&background=6b7280&color=fff'
                        },
                        { 
                            id: 4,
                            name: 'Editor de Contenido', 
                            description: 'Permite crear y editar contenido del sistema', 
                            permissions: 8,
                            tags: ['editor', 'contenido', 'cms'],
                            type: 'user',
                            lastLogin: '2024-01-16',
                            avatar: 'https://ui-avatars.com/api/?name=Editor&background=059669&color=fff'
                        },
                        { 
                            id: 5,
                            name: 'Supervisor de Operaciones', 
                            description: 'Supervisa y coordina las operaciones diarias', 
                            permissions: 7,
                            tags: ['supervisor', 'operaciones', 'coordinación'],
                            type: 'user',
                            lastLogin: '2024-01-13',
                            avatar: 'https://ui-avatars.com/api/?name=Supervisor&background=7c3aed&color=fff'
                        },
                        { 
                            id: 6,
                            name: 'Moderador de Comunidad', 
                            description: 'Modera contenido y gestiona la comunidad', 
                            permissions: 6,
                            tags: ['moderador', 'comunidad', 'gestión'],
                            type: 'user',
                            lastLogin: '2024-01-12',
                            avatar: 'https://ui-avatars.com/api/?name=Moderator&background=ea580c&color=fff'
                        }
                    ];

                    let results = defaultData;

                    // Aplicar filtros activos
                    if (this.activeFilters.size > 0) {
                        results = results.filter(item => this.activeFilters.has(item.type));
                    }

                    // Aplicar búsqueda
                    if (this.config.fuzzySearch) {
                        results = await searchCore.fuzzySearch(term, results, {
                            keys: this.config.searchFields,
                            threshold: this.config.fuzzyThreshold
                        });
                    } else {
                        const searchTerm = term.toLowerCase();
                        results = results.filter(item => 
                            this.config.searchFields.some(field => 
                                (item[field] || '').toLowerCase().includes(searchTerm)
                            )
                        );
                    }

                    resolve(results);
                }, 300 + Math.random() * 200);
            });
        },

        // Virtual scrolling
        calculateVirtualScroll() {
            if (!this.config.virtualScrolling) return;
            
            const { itemHeight, containerHeight } = this.virtualScroll;
            const visibleCount = Math.ceil(containerHeight / itemHeight) + 2; // buffer
            
            this.virtualScroll.startIndex = Math.floor(this.virtualScroll.scrollTop / itemHeight);
            this.virtualScroll.endIndex = Math.min(
                this.virtualScroll.startIndex + visibleCount,
                this.displayResults.length
            );
            
            this.virtualScroll.visibleItems = this.displayResults.slice(
                this.virtualScroll.startIndex,
                this.virtualScroll.endIndex
            );
        },

        onVirtualScroll(event) {
            this.virtualScroll.scrollTop = event.target.scrollTop;
            this.calculateVirtualScroll();
        },

        // Gestión de errores mejorada
        setError(message) {
            this.hasError = true;
            this.errorMessage = message;
            this.isSearching = false;
        },

        clearError() {
            this.hasError = false;
            this.errorMessage = '';
        },

        handleSearchError(message = 'Error en la búsqueda') {
            this.setError(message);
            this.searchResults = [];
            this.displayResults = [];
        },

        // Filtros mejorados
        toggleFilter(filterId) {
            if (this.activeFilters.has(filterId)) {
                this.activeFilters.delete(filterId);
            } else {
                this.activeFilters.add(filterId);
            }
            
            if (this.config.filterCallback) {
                this.config.filterCallback(Array.from(this.activeFilters), this.searchTerm);
            } else {
                this.handleSearch();
            }
        },

        clearAllFilters() {
            this.activeFilters.clear();
            this.handleSearch();
        },

        updateFilterCounts(results) {
            this.config.quickFilters.forEach(filter => {
                filter.count = results.filter(item => item.type === filter.id).length;
            });
        },

        // Paginación
        updateDisplayResults() {
            const start = (this.currentPage - 1) * this.config.itemsPerPage;
            const end = start + this.config.itemsPerPage;
            this.displayResults = this.searchResults.slice(start, end);
        },

        goToPage(page) {
            if (page >= 1 && page <= this.totalPages) {
                this.currentPage = page;
                this.updateDisplayResults();
                
                // Scroll al inicio de resultados
                this.$refs.searchResults?.scrollTo({ top: 0, behavior: 'smooth' });
            }
        },

        // Utilidades mejoradas
        getCacheKey() {
            return `${this.searchTerm}:${Array.from(this.activeFilters).sort().join(',')}`;
        },

        formatDuration(ms) {
            return ms < 1000 ? `${ms}ms` : `${(ms / 1000).toFixed(2)}s`;
        },

        formatResults(count) {
            return count === 1 ? '1 resultado' : `${count} resultados`;
        },

        highlightSearchTerm(text) {
            if (!this.config.highlightTerms || !this.searchTerm) return text;
            return searchCore.highlightTerm(text, this.searchTerm);
        },

        resetSearch() {
            this.searchResults = [];
            this.displayResults = [];
            this.searchPerformed = false;
            this.showSuggestions = false;
            this.selectedIndex = -1;
            this.currentPage = 1;
            this.totalPages = 1;
        },

        clearSearch() {
            this.searchTerm = '';
            this.resetSearch();
            this.clearError();
            
            if (this.debounceTimer) {
                clearTimeout(this.debounceTimer);
            }
        },

        // Eventos del core
        onSearchStart(data) {
            console.log('Búsqueda iniciada:', data.term);
        },

        onSearchComplete(data) {
            console.log('Búsqueda completada:', data);
        },

        onSearchError(data) {
            console.error('Error en búsqueda:', data.error);
        },

        // Métodos de utilidad existentes mejorados...
        executeSearch() {
            if (!this.searchTerm.trim()) return;
            
            if (this.debounceTimer) {
                clearTimeout(this.debounceTimer);
            }
            
            this.performSearch();
        },

        // Analytics públicos
        getSearchAnalytics() {
            return searchCore.getAnalytics();
        },

        // Exportar configuración actual
        exportConfig() {
            return {
                recentSearches: this.recentSearches,
                theme: this.theme,
                activeFilters: Array.from(this.activeFilters),
                analytics: this.getAnalytics()
            };
        },

        // Importar configuración
        importConfig(config) {
            if (config.recentSearches) this.recentSearches = config.recentSearches;
            if (config.theme) this.setTheme(config.theme);
            if (config.activeFilters) this.activeFilters = new Set(config.activeFilters);
        },

        // Métodos faltantes que estaban causando errores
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
                    count: this.searchResults.length,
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

        // Métodos de navegación por teclado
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

        // Métodos de utilidad adicionales
        getAnalytics() {
            return searchCore.getAnalytics();
        },

        formatDuration(ms) {
            return ms < 1000 ? `${ms}ms` : `${(ms / 1000).toFixed(2)}s`;
        },

        formatResults(count) {
            return count === 1 ? '1 resultado' : `${count} resultados`;
        }
    }
}

// CSS para highlighting
const searchBoxStyles = `
<style>
.search-highlight {
    background-color: #fef3c7;
    color: #92400e;
    font-weight: 600;
    padding: 0 2px;
    border-radius: 2px;
}

[data-searchbox-theme="dark"] .search-highlight {
    background-color: #451a03;
    color: #fbbf24;
}

.search-loading-shimmer {
    background: linear-gradient(90deg, #f3f4f6 25%, #e5e7eb 50%, #f3f4f6 75%);
    background-size: 200% 100%;
    animation: shimmer 2s infinite;
}

@keyframes shimmer {
    0% { background-position: -200% 0; }
    100% { background-position: 200% 0; }
}

.search-virtual-scroll {
    overflow-y: auto;
    height: var(--virtual-container-height, 300px);
}

.search-virtual-item {
    height: var(--virtual-item-height, 60px);
    transform: translateY(var(--virtual-offset, 0px));
}
</style>
`;

// Inyectar estilos si no existen
if (!document.querySelector('#searchbox-styles')) {
    const styleElement = document.createElement('div');
    styleElement.id = 'searchbox-styles';
    styleElement.innerHTML = searchBoxStyles;
    document.head.appendChild(styleElement);
}

// Exportar para uso global
if (typeof window !== 'undefined') {
    window.searchBoxCore = searchBox; // Cambiado de searchBox a searchBoxCore
    window.SearchBoxCore = SearchBoxCore;
    window.searchCore = searchCore;
}

// Exportar para módulos ES6
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { searchBox, SearchBoxCore };
}