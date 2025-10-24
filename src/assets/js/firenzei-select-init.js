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

// Utilidades Firenzei
const FirenzeiUtils = {
    // Generar ID único
    generateId: () => 'firenzei-' + Math.random().toString(36).substr(2, 9),
    
    // Debounce
    debounce: (func, wait) => {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    },
    
    // Throttle
    throttle: (func, limit) => {
        let inThrottle;
        return function() {
            const args = arguments;
            const context = this;
            if (!inThrottle) {
                func.apply(context, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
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
    simpleSearch: (query, options, keys = ['text', 'value']) => {
        if (!query || !options || options.length === 0) return options;
        
        const lowerQuery = query.toLowerCase();
        return options.filter(option => {
            return keys.some(key => {
                const value = option[key];
                return value && value.toString().toLowerCase().includes(lowerQuery);
            });
        });
    },
    
    // Validación avanzada
    validate: (value, rules = {}) => {
        const errors = [];
        
        if (rules.required && (!value || (Array.isArray(value) && value.length === 0))) {
            errors.push('Este campo es requerido');
        }
        
        if (value && rules.minLength && value.length < rules.minLength) {
            errors.push(`Mínimo ${rules.minLength} caracteres`);
        }
        
        if (value && rules.maxLength && value.length > rules.maxLength) {
            errors.push(`Máximo ${rules.maxLength} caracteres`);
        }
        
        if (value && rules.pattern && !rules.pattern.test(value)) {
            errors.push(rules.patternMessage || 'Formato no válido');
        }
        
        if (rules.minSelections && Array.isArray(value) && value.length < rules.minSelections) {
            errors.push(`Mínimo ${rules.minSelections} selecciones`);
        }
        
        if (rules.maxSelections && Array.isArray(value) && value.length > rules.maxSelections) {
            errors.push(`Máximo ${rules.maxSelections} selecciones`);
        }
        
        return {
            isValid: errors.length === 0,
            errors: errors
        };
    },
    
    // Crear nueva opción
    createOption: (value, text = null) => {
        return {
            value: value,
            text: text || value,
            _isNew: true,
            _created: Date.now()
        };
    },
    
    // Agrupar opciones
    groupOptions: (options, groupBy) => {
        const groups = {};
        options.forEach(option => {
            const group = option[groupBy] || 'Sin grupo';
            if (!groups[group]) {
                groups[group] = [];
            }
            groups[group].push(option);
        });
        return groups;
    },
    
    // Obtener rango visible para virtual scrolling
    getVisibleRange: (containerHeight, itemHeight, scrollTop, totalItems) => {
        const start = Math.floor(scrollTop / itemHeight);
        const end = Math.min(start + Math.ceil(containerHeight / itemHeight) + 1, totalItems);
        return { start, end };
    }
};

// Componente FirenzeiSelect (Simple y Múltiple)
const firenzeiSelect = (config = {}) => ({
        // Configuración básica
        options: config.options || [],
        placeholder: config.placeholder || 'Seleccionar...',
        searchable: config.searchable !== false,
        clearable: config.clearable !== false,
        disabled: config.disabled || false,
        required: config.required || false,
        error: config.error || '',
        name: config.name || '',
        id: config.id || FirenzeiUtils.generateId(),
        
        // Configuración de selección (Simple vs Múltiple)
        multiple: config.multiple || false,
        value: config.value || (config.multiple ? [] : ''),
        values: config.values || config.value || (config.multiple ? [] : ''),
        maxSelections: config.maxSelections || null,
        minSelections: config.minSelections || null,
        showTags: config.showTags !== false && config.multiple,
        tagLimit: config.tagLimit || 5,
        tagClosable: config.tagClosable !== false,
        
        // Configuración visual
        size: config.size || 'md', // sm, md, lg
        variant: config.variant || 'default', // default, outline, ghost
        
        // Estado interno
        isOpen: false,
        search: '',
        focusedIndex: -1,
        filteredOptions: [],
        selectedOption: null,
        selectedOptions: [], // Para selección múltiple
        
        // Configuración de búsqueda avanzada
        searchDebounce: config.searchDebounce || 300,
        minSearchLength: config.minSearchLength || 0,
        searchTimeout: null,
        
        // Configuración de búsqueda con Fuse.js
        fuzzySearch: config.fuzzySearch || false,
        fuseThreshold: config.fuseThreshold || 0.3,
        fuseDistance: config.fuseDistance || 100,
        fuseOptions: config.fuseOptions || {},
        searchKeys: config.searchKeys || ['text', 'value'],
        
        // Configuración asíncrona
        asyncLoad: config.asyncLoad || null,
        isLoading: false,
        asyncOptions: [],
        
        // Configuración de templates
        templates: config.templates || {},
        
        // Configuración de validación
        validation: config.validation || null,
        validationRules: config.validationRules || {},
        validationErrors: [],
        showValidationErrors: config.showValidationErrors !== false,
        
        // Configuración de creación dinámica
        allowCreate: config.allowCreate || false,
        createText: config.createText || 'Crear "{search}"',
        duplicateItemsAllowed: config.duplicateItemsAllowed || false,
        addItemFilter: config.addItemFilter || null,
        
        // Configuración de grupos
        groupBy: config.groupBy || null,
        showGroupHeaders: config.showGroupHeaders !== false,
        
        // Configuración de virtual scrolling
        virtualScrolling: config.virtualScrolling || false,
        itemHeight: config.itemHeight || 32,
        maxVisibleItems: config.maxVisibleItems || 10,
        visibleRange: { start: 0, end: 0 },
        
        // Configuración de accesibilidad
        ariaLabel: config.ariaLabel || 'Seleccionar opción',
        ariaDescribedBy: config.ariaDescribedBy || null,
        keyboardNavigation: config.keyboardNavigation !== false,
        
        // Configuración de debug
        showSearchScores: config.showSearchScores || false,
        
        // Callbacks
        onSelectionChange: config.onSelectionChange || null,
        onCreateOption: config.onCreateOption || null,
        
        // Inicialización
        init() {
            this.initializeOptions();
            this.setupTemplates();
            this.setupAccessibility();
            this.setupVirtualScrolling();
            this.updateSelectedOption();
            this.setupEventListeners();
            this.setupFormIntegration();
            
            if (this.asyncLoad && this.asyncLoad.loadOnInit) {
                this.loadAsyncOptions();
            }
        },
        
        // Inicializar opciones
        initializeOptions() {
            this.filteredOptions = [...this.options];
            
            if (this.groupBy) {
                const grouped = FirenzeiUtils.groupOptions(this.options, this.groupBy);
                this.filteredOptions = Object.entries(grouped).flatMap(([groupName, options]) => {
                    if (this.showGroupHeaders) {
                        return [{ _isGroup: true, name: groupName }, ...options];
                    }
                    return options;
                });
            }
        },
        
        // Configurar templates
        setupTemplates() {
            const defaultTemplates = {
                option: (option) => `<div class="firenzei-option">${option.text}</div>`,
                group: (groupName) => `<div class="firenzei-group-header">${groupName}</div>`,
                loading: () => '<div class="firenzei-loading">Cargando...</div>',
                noResults: () => '<div class="firenzei-no-results">No se encontraron resultados</div>',
                noChoices: () => '<div class="firenzei-no-choices">No hay opciones disponibles</div>',
                createOption: (search) => `<div class="firenzei-create-option">${this.createText.replace('{search}', search)}</div>`
            };
            
            this.templates = { ...defaultTemplates, ...this.templates };
        },
        
        // Configurar accesibilidad
        setupAccessibility() {
            this.$el.setAttribute('role', 'combobox');
            this.$el.setAttribute('aria-expanded', this.isOpen);
            this.$el.setAttribute('aria-haspopup', 'listbox');
            
            if (this.ariaLabel) {
                this.$el.setAttribute('aria-label', this.ariaLabel);
            }
            
            if (this.ariaDescribedBy) {
                this.$el.setAttribute('aria-describedby', this.ariaDescribedBy);
            }
        },
        
        // Configurar virtual scrolling
        setupVirtualScrolling() {
            if (this.virtualScrolling && this.filteredOptions.length > this.maxVisibleItems) {
                this.visibleRange = { start: 0, end: this.maxVisibleItems };
            }
        },
        
        // Configurar event listeners
        setupEventListeners() {
            const clickOutside = (e) => {
                if (!this.$el.contains(e.target)) {
                    this.close();
                }
            };
            
            document.addEventListener('click', clickOutside);
            this.$el._cleanup = () => {
                document.removeEventListener('click', clickOutside);
            };
        },
        
        // Configurar integración con formularios
        setupFormIntegration() {
            if (this.name) {
                let hiddenInput = this.$el.querySelector(`input[name="${this.name}"]`);
                if (!hiddenInput) {
                    hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = this.name;
                    hiddenInput.id = `${this.name}_hidden`;
                    this.$el.appendChild(hiddenInput);
                    console.log(`🔧 Input oculto creado: ${this.name}`);
                }
                
                // Función para actualizar el valor del input oculto
                const updateHiddenInput = () => {
                    if (this.multiple) {
                        hiddenInput.value = JSON.stringify(this.values);
                    } else {
                        hiddenInput.value = this.value;
                    }
                    
                    // Disparar eventos para que el formulario sepa que cambió
                    hiddenInput.dispatchEvent(new Event('input', { bubbles: true }));
                    hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
                    
                    // Debug logging
                    console.log(`📝 Input oculto actualizado: ${this.name} = ${hiddenInput.value}`);
                };
                
                // Actualizar valor inicial
                updateHiddenInput();
                
                // Configurar watchers para actualizar automáticamente
                if (this.multiple) {
                    this.$watch('values', updateHiddenInput);
                } else {
                    this.$watch('value', updateHiddenInput);
                }
                
                if (this.required) {
                    hiddenInput.required = true;
                }
                
                // Hacer el input accesible globalmente para debug
                window[`${this.name}_input`] = hiddenInput;
            }
        },
        
        // Update selected option(s) based on current value(s)
        updateSelectedOption() {
            if (this.multiple) {
                // Selección múltiple
                this.selectedOptions = this.options.filter(opt => 
                    this.values.includes(opt.value)
                );
                
                // Validar si es requerido
                if (this.required && this.values.length === 0) {
                    this.error = this.error || 'Este campo es requerido';
                } else if (this.values.length > 0 && this.validation) {
                    this.validateValue();
                } else {
                    this.error = '';
                }
            } else {
                // Selección simple
                this.selectedOption = this.options.find(opt => opt.value === this.value) || null;
                
                // Validar si es requerido
                if (this.required && !this.value) {
                    this.error = this.error || 'Este campo es requerido';
                } else if (this.value && this.validation) {
                    this.validateValue();
                } else {
                    this.error = '';
                }
            }
        },
        
        // Validar valor avanzado (Simple y Múltiple)
        async validateValue() {
            this.validationErrors = [];
            
            if (this.multiple) {
                // Validación para selección múltiple
                if (this.required && this.values.length === 0) {
                    this.validationErrors.push('Este campo es requerido');
                }
                
                // Validación de cantidad mínima
                if (this.minSelections && this.values.length < this.minSelections) {
                    this.validationErrors.push(`Mínimo ${this.minSelections} selecciones requeridas`);
                }
                
                // Validación de cantidad máxima
                if (this.maxSelections && this.values.length > this.maxSelections) {
                    this.validationErrors.push(`Máximo ${this.maxSelections} selecciones permitidas`);
                }
                
                // Validación con reglas personalizadas
                if (this.validationRules && Object.keys(this.validationRules).length > 0) {
                    const validation = FirenzeiUtils.validate(this.values, this.validationRules);
                    if (!validation.isValid) {
                        this.validationErrors.push(...validation.errors);
                    }
                }
                
                // Validación personalizada
                if (this.validation && typeof this.validation === 'function') {
                    try {
                        const result = await this.validation(this.values, this.selectedOptions);
                        if (result !== true) {
                            this.validationErrors.push(typeof result === 'string' ? result : 'Valores no válidos');
                        }
                    } catch (error) {
                        this.validationErrors.push(error.message || 'Error de validación');
                    }
                }
            } else {
                // Validación para selección simple
                if (this.required && (!this.value || this.value.trim() === '')) {
                    this.validationErrors.push('Este campo es requerido');
                }
                
                // Validación con reglas personalizadas
                if (this.validationRules && Object.keys(this.validationRules).length > 0) {
                    const validation = FirenzeiUtils.validate(this.value, this.validationRules);
                    if (!validation.isValid) {
                        this.validationErrors.push(...validation.errors);
                    }
                }
                
                // Validación personalizada
                if (this.validation && typeof this.validation === 'function') {
                    try {
                        const result = await this.validation(this.value, this.selectedOption);
                        if (result !== true) {
                            this.validationErrors.push(typeof result === 'string' ? result : 'Valor no válido');
                        }
                    } catch (error) {
                        this.validationErrors.push(error.message || 'Error de validación');
                    }
                }
            }
            
            // Actualizar estado de error
            this.error = this.validationErrors.length > 0 ? this.validationErrors[0] : '';
            
            // Emitir evento de validación
            this.$dispatch('select-validation', {
                isValid: this.validationErrors.length === 0,
                errors: this.validationErrors,
                component: this
            });
            
            return this.validationErrors.length === 0;
        },
        
        // Validar en tiempo real
        async validateRealTime() {
            if (this.showValidationErrors) {
                await this.validateValue();
            }
        },
        
        // Toggle dropdown
        toggle() {
            if (this.disabled) return;
            this.isOpen ? this.close() : this.open();
        },
        
        // Abrir dropdown
        open() {
            if (this.disabled) return;
            this.isOpen = true;
            this.focusedIndex = -1;
            
            // Cargar opciones asíncronas si es necesario
            if (this.asyncLoad && this.asyncLoad.reloadOnOpen) {
                this.loadAsyncOptions();
            }
            
            this.$nextTick(() => {
                // Desactivado focusSearch para evitar conflictos
                // this.focusSearch();
            });
        },
        
        // Cerrar dropdown
        close() {
            this.isOpen = false;
            this.search = '';
            this.focusedIndex = -1;
            
            if (this.searchTimeout) {
                clearTimeout(this.searchTimeout);
                this.searchTimeout = null;
            }
        },
        
        // Enfocar campo de búsqueda (desactivado para evitar conflictos de focus)
        focusSearch() {
            // Desactivado temporalmente para evitar conflictos de focus
            // if (this.searchable) {
            //     const searchInput = this.$el.querySelector('.firenzei-search-input');
            //     if (searchInput) {
            //         searchInput.focus();
            //     }
            // }
        },
        
        // Manejar búsqueda
        handleSearch(event) {
            if (!this.searchable) return;
            
            const query = event.target.value;
            this.search = query;
            
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                this.performSearch();
            }, this.searchDebounce);
            
            // Emitir evento de búsqueda
            this.$dispatch('select-search', {
                query: query,
                component: this
            });
        },
        
        // Realizar búsqueda
        async performSearch() {
            if (!this.search.trim()) {
                this.filteredOptions = [...this.options];
            } else {
                if (this.fuzzySearch) {
                    this.filteredOptions = await this.performFuseSearch(this.search, this.options);
                } else {
                    this.filteredOptions = this.options.filter(option =>
                        option.text.toLowerCase().includes(this.search.toLowerCase()) ||
                        option.value.toLowerCase().includes(this.search.toLowerCase())
                    );
                }
                
                // Verificar si se puede crear nueva opción
                if (this.allowCreate && this.canCreateOption(this.search)) {
                    this.addCreateOption(this.search);
                }
            }
            
            // Aplicar virtual scrolling si es necesario
            if (this.virtualScrolling) {
                this.setupVirtualScrolling();
            }
            
            this.focusedIndex = this.filteredOptions.length > 0 ? 0 : -1;
        },
        
        // Realizar búsqueda con Fuse.js
        async performFuseSearch(query, options) {
            try {
                const results = FirenzeiUtils.fuzzySearch(query, options, this.searchKeys, {
                    threshold: this.fuseThreshold,
                    distance: this.fuseDistance,
                    includeScore: true,
                    includeMatches: true,
                    ...this.fuseOptions
                });
                
                return results;
            } catch (error) {
                console.warn('Error en búsqueda Fuse.js:', error);
                return FirenzeiUtils.simpleSearch(query, options, this.searchKeys);
            }
        },
        
        // Verificar si se puede crear nueva opción
        canCreateOption(query) {
            if (!this.allowCreate || !query.trim()) return false;
            
            // Verificar si ya existe
            const exists = this.options.some(option => 
                option.value.toLowerCase() === query.toLowerCase() ||
                option.text.toLowerCase() === query.toLowerCase()
            );
            
            if (!this.duplicateItemsAllowed && exists) return false;
            
            // Aplicar filtro personalizado
            if (this.addItemFilter && typeof this.addItemFilter === 'function') {
                return this.addItemFilter(query);
            }
            
            return true;
        },
        
        // Agregar opción de creación
        addCreateOption(query) {
            const createOption = {
                _isCreateOption: true,
                value: query,
                text: this.createText.replace('{search}', query),
                _createValue: query
            };
            
            this.filteredOptions.unshift(createOption);
        },
        
        // Select option mejorado (Simple y Múltiple)
        async selectOption(option) {
            if (this.disabled) return;
            
            // Manejar creación de nueva opción
            if (option._isCreateOption) {
                this.createNewOption(option._createValue);
                return;
            }
            
            if (this.multiple) {
                // Selección múltiple
                const previousValues = [...this.values];
                const previousOptions = [...this.selectedOptions];
                
                // Verificar si ya está seleccionado
                if (this.values.includes(option.value)) {
                    // Remover selección
                    this.values = this.values.filter(v => v !== option.value);
                    this.selectedOptions = this.selectedOptions.filter(o => o.value !== option.value);
                } else {
                    // Verificar límite máximo
                    if (this.maxSelections && this.values.length >= this.maxSelections) {
                        this.error = `Máximo ${this.maxSelections} selecciones permitidas`;
                        return;
                    }
                    
                    // Agregar selección
                    this.values.push(option.value);
                    this.selectedOptions.push(option);
                }
                
                // Validar nueva selección
                const isValid = await this.validateValue();
                
                if (isValid || !this.required) {
                    // Emit events
                    this.$dispatch('select-changed', {
                        values: this.values,
                        selectedOptions: this.selectedOptions,
                        previousValues: previousValues,
                        previousOptions: previousOptions,
                        component: this
                    });
                    
                    // Form integration events
                    this.$dispatch('input', this.values);
                    this.$dispatch('change', this.values);
                    
                    // Callback personalizado
                    if (this.onSelectionChange) {
                        this.onSelectionChange(this.values, this.selectedOptions);
                    }
                }
            } else {
                // Selección simple
                const previousValue = this.value;
                const previousOption = this.selectedOption;
                
                this.value = option.value;
                this.selectedOption = option;
                
                // Validar nueva selección
                const isValid = await this.validateValue();
                
                if (isValid) {
                    this.close();
                    
                    // Emit events
                    this.$dispatch('select-changed', {
                        value: option.value,
                        text: option.text,
                        option: option,
                        previousValue: previousValue,
                        previousOption: previousOption,
                        component: this
                    });
                    
                    // Form integration events
                    this.$dispatch('input', option.value);
                    this.$dispatch('change', option.value);
                    
                    // Callback personalizado
                    if (this.onSelectionChange) {
                        this.onSelectionChange(option.value, option);
                    }
                }
            }
            
            // Validación en tiempo real si está habilitada
            if (this.showValidationErrors) {
                await this.validateRealTime();
            }
        },
        
        // Crear nueva opción
        createNewOption(value) {
            let newOption;
            
            if (this.onCreateOption && typeof this.onCreateOption === 'function') {
                newOption = this.onCreateOption(value);
            } else {
                newOption = FirenzeiUtils.createOption(value);
            }
            
            // Agregar a opciones dinámicas
            if (!this.dynamicOptions) {
                this.dynamicOptions = [];
            }
            this.dynamicOptions.push(newOption);
            
            // Seleccionar la nueva opción
            this.selectOption(newOption);
            
            // Re-inicializar opciones
            this.initializeOptions();
            
            // Emitir evento
            this.$dispatch('option-created', {
                option: newOption,
                component: this
            });
        },
        
        // Clear selection mejorado (Simple y Múltiple)
        clearSelection() {
            if (this.disabled || !this.clearable) return;
            
            if (this.multiple) {
                // Limpiar selección múltiple
                const previousValues = [...this.values];
                const previousOptions = [...this.selectedOptions];
                
                this.values = [];
                this.selectedOptions = [];
                
                // Re-validar después de limpiar
                this.updateSelectedOption();
                
                // Emit events
                this.$dispatch('select-changed', {
                    values: [],
                    selectedOptions: [],
                    previousValues: previousValues,
                    previousOptions: previousOptions,
                    component: this,
                    cleared: true
                });
                
                this.$dispatch('input', []);
                this.$dispatch('change', []);
            } else {
                // Limpiar selección simple
                const previousValue = this.value;
                const previousOption = this.selectedOption;
                
                this.value = '';
                this.selectedOption = null;
                
                // Re-validar después de limpiar
                this.updateSelectedOption();
                
                // Emit events
                this.$dispatch('select-changed', {
                    value: '',
                    text: '',
                    option: null,
                    previousValue: previousValue,
                    previousOption: previousOption,
                    component: this,
                    cleared: true
                });
                
                this.$dispatch('input', '');
                this.$dispatch('change', '');
            }
        },
        
        // Check if has selection (Simple y Múltiple)
        hasSelection() {
            if (this.multiple) {
                return this.values.length > 0;
            } else {
                return this.value !== '' && this.selectedOption !== null;
            }
        },
        
        // Métodos específicos para selección múltiple
        removeOption(value) {
            if (!this.multiple) return;
            
            const option = this.selectedOptions.find(opt => opt.value === value);
            if (option) {
                this.selectOption(option); // Toggle para remover
            }
        },
        
        getDisplayTags() {
            if (!this.multiple || !this.showTags) return [];
            
            const visibleTags = this.selectedOptions.slice(0, this.tagLimit);
            const remainingCount = this.selectedOptions.length - this.tagLimit;
            
            return {
                visible: visibleTags,
                remaining: remainingCount > 0 ? remainingCount : 0
            };
        },
        
        getDisplayText() {
            if (this.multiple) {
                if (this.values.length === 0) {
                    return this.placeholder;
                } else if (this.values.length === 1) {
                    return this.selectedOptions[0]?.text || this.values[0];
                } else {
                    const tags = this.getDisplayTags();
                    if (tags.remaining > 0) {
                        return `${tags.visible.length} seleccionados +${tags.remaining} más`;
                    } else {
                        return `${tags.visible.length} seleccionados`;
                    }
                }
            } else {
                return this.selectedOption ? this.selectedOption.text : this.placeholder;
            }
        },
        
        // Keyboard navigation mejorado
        handleKeydown(event) {
            if (!this.keyboardNavigation) return;
            
            // Si no está abierto
            if (!this.isOpen) {
                if (event.key === 'Enter' || event.key === ' ' || event.key === 'ArrowDown') {
                    event.preventDefault();
                    this.open();
                }
                return;
            }
            
            // Usar navegación avanzada si está disponible
            if (this.handleAdvancedKeydown) {
                this.handleAdvancedKeydown(event);
            } else {
                // Navegación básica
                switch (event.key) {
                    case 'ArrowDown':
                        event.preventDefault();
                        this.focusedIndex = Math.min(this.focusedIndex + 1, this.filteredOptions.length - 1);
                        break;
                    case 'ArrowUp':
                        event.preventDefault();
                        this.focusedIndex = Math.max(this.focusedIndex - 1, -1);
                        break;
                    case 'Enter':
                        event.preventDefault();
                        if (this.focusedIndex >= 0 && this.focusedIndex < this.filteredOptions.length) {
                            this.selectOption(this.filteredOptions[this.focusedIndex]);
                        }
                        break;
                    case 'Escape':
                        event.preventDefault();
                        this.close();
                        break;
                }
            }
        },
        
        // Navegación avanzada con teclado
        handleAdvancedKeydown(event) {
            switch (event.key) {
                case 'ArrowDown':
                    event.preventDefault();
                    if (this.focusedIndex < this.filteredOptions.length - 1) {
                        this.focusedIndex++;
                    }
                    break;
                case 'ArrowUp':
                    event.preventDefault();
                    if (this.focusedIndex > 0) {
                        this.focusedIndex--;
                    }
                    break;
                case 'Enter':
                    event.preventDefault();
                    if (this.focusedIndex >= 0 && this.focusedIndex < this.filteredOptions.length) {
                        const option = this.filteredOptions[this.focusedIndex];
                        if (option._isCreateOption) {
                            this.createNewOption(option._createValue);
                        } else {
                            this.selectOption(option);
                        }
                    }
                    break;
                case 'Escape':
                    event.preventDefault();
                    this.close();
                    break;
                case 'Home':
                    event.preventDefault();
                    this.focusedIndex = 0;
                    break;
                case 'End':
                    event.preventDefault();
                    this.focusedIndex = this.filteredOptions.length - 1;
                    break;
                case 'PageDown':
                    event.preventDefault();
                    this.focusedIndex = Math.min(this.focusedIndex + 10, this.filteredOptions.length - 1);
                    break;
                case 'PageUp':
                    event.preventDefault();
                    this.focusedIndex = Math.max(this.focusedIndex - 10, 0);
                    break;
                case 'Tab':
                    // Permitir comportamiento normal del tab
                    break;
            }
        },
        
        // Cargar opciones asíncronas
        async loadAsyncOptions() {
            if (!this.asyncLoad) return;
            
            this.isLoading = true;
            
            try {
                const params = new URLSearchParams();
                if (this.asyncLoad.searchParam && this.search) {
                    params.append(this.asyncLoad.searchParam, this.search);
                }
                
                const url = this.asyncLoad.url + (params.toString() ? '?' + params.toString() : '');
                const response = await fetch(url, {
                    method: this.asyncLoad.method || 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        ...this.asyncLoad.headers
                    }
                });
                
                if (response.ok) {
                    const data = await response.json();
                    this.asyncOptions = Array.isArray(data) ? data : data.options || [];
                    
                    // Combinar con opciones estáticas
                    this.options = [...(this.options || []), ...this.asyncOptions];
                    this.initializeOptions();
                }
            } catch (error) {
                console.error('Error cargando opciones asíncronas:', error);
            } finally {
                this.isLoading = false;
            }
        },
        
        // Renderizar opción
        renderOption(option) {
            if (option._isGroup) {
                return this.renderGroup(option.name);
            }
            
            if (option._isCreateOption) {
                return this.renderCreateOption(option._createValue);
            }
            
            let html = this.templates.option(option);
            
            // Resaltar coincidencias si está habilitado
            if (this.fuzzySearch && option._fuseMatches) {
                html = this.highlightMatches(option.text, option._fuseMatches);
            }
            
            // Mostrar puntuación de búsqueda si está habilitado
            if (this.showSearchScores && option._searchScore !== undefined) {
                html += ` <span class="firenzei-search-score">(${Math.round(option._searchScore * 100)}%)</span>`;
            }
            
            return html;
        },
        
        // Resaltar coincidencias
        highlightMatches(text, matches) {
            if (!matches || matches.length === 0) return text;
            
            let highlighted = text;
            matches.forEach(match => {
                if (match.indices) {
                    match.indices.forEach(([start, end]) => {
                        const before = highlighted.substring(0, start);
                        const match = highlighted.substring(start, end + 1);
                        const after = highlighted.substring(end + 1);
                        highlighted = `${before}<mark>${match}</mark>${after}`;
                    });
                }
            });
            
            return highlighted;
        },
        
        // Renderizar grupo
        renderGroup(groupName) {
            return this.templates.group(groupName);
        },
        
        // Renderizar loading
        renderLoading() {
            return this.templates.loading();
        },
        
        // Renderizar no results
        renderNoResults() {
            return this.templates.noResults();
        },
        
        // Renderizar no choices
        renderNoChoices() {
            return this.templates.noChoices();
        },
        
        // Renderizar create option
        renderCreateOption(search) {
            return this.templates.createOption(search);
        },
        
        // Virtual scrolling methods
        setupVirtualScrolling() {
            if (!this.virtualScrolling) return;
            
            this.visibleRange = FirenzeiUtils.getVisibleRange(
                300, // container height
                this.itemHeight,
                0, // scroll top
                this.filteredOptions.length
            );
        },
        
        handleVirtualScroll(event) {
            if (!this.virtualScrolling) return;
            
            const container = event.target;
            const scrollTop = container.scrollTop;
            const containerHeight = container.clientHeight;
            
            this.visibleRange = FirenzeiUtils.getVisibleRange(
                containerHeight,
                this.itemHeight,
                scrollTop,
                this.filteredOptions.length
            );
        },
        
        getVisibleOptions() {
            if (!this.virtualScrolling) return this.filteredOptions;
            
            return this.filteredOptions.slice(
                this.visibleRange.start,
                this.visibleRange.end
            );
        },
        
        getVirtualScrollOffset() {
            return this.visibleRange.start * this.itemHeight;
        },
        
        getVirtualScrollHeight() {
            return this.filteredOptions.length * this.itemHeight;
        },
        
        // Cleanup
        destroy() {
            if (this.$el._cleanup) {
                this.$el._cleanup();
            }
            
            if (this.searchTimeout) {
                clearTimeout(this.searchTimeout);
            }
        }
    });

// Registrar el componente con Alpine.js
function registerWithAlpine() {
    console.log('🔄 Intentando registrar firenzeiSelect con Alpine.js...');
    console.log('🔍 Alpine disponible:', typeof window.Alpine !== 'undefined');
    
    if (typeof window.Alpine !== 'undefined') {
        try {
            window.Alpine.data('firenzeiSelect', firenzeiSelect);
            console.log('✅ FirenzeiSelect registrado con Alpine.js inmediatamente');
            return true;
        } catch (error) {
            console.error('❌ Error al registrar con Alpine.js:', error);
            return false;
        }
    } else {
        console.log('⏳ Alpine.js no disponible, esperando alpine:init...');
        // Si Alpine.js aún no está disponible, esperar
        document.addEventListener('alpine:init', () => {
            try {
                window.Alpine.data('firenzeiSelect', firenzeiSelect);
                console.log('✅ FirenzeiSelect registrado con Alpine.js (delayed)');
            } catch (error) {
                console.error('❌ Error al registrar con Alpine.js (delayed):', error);
            }
        });
        return false;
    }
}

// Ejecutar registro inmediatamente
const registrationSuccess = registerWithAlpine();

// También intentar registrar después de un pequeño delay por si acaso
if (!registrationSuccess) {
    setTimeout(() => {
        console.log('🔄 Reintentando registro después de delay...');
        registerWithAlpine();
    }, 100);
}

// Función de utilidad global para obtener todos los valores de los selects
const getFirenzeiSelectValues = function() {
    const inputs = document.querySelectorAll('input[name]');
    const values = {};
    
    console.log('🔍 Buscando inputs de firenzeiSelect...');
    console.log('📊 Total de inputs encontrados:', inputs.length);
    
    inputs.forEach(input => {
        if (input.type === 'hidden' && input.name) {
            try {
                values[input.name] = JSON.parse(input.value);
                console.log(`✅ ${input.name}:`, values[input.name]);
            } catch {
                values[input.name] = input.value;
                console.log(`✅ ${input.name}:`, values[input.name]);
            }
        }
    });
    
    console.log('📋 Valores finales:', values);
    return values;
};

// Función de utilidad para obtener FormData
const getFirenzeiSelectFormData = function() {
    const formData = new FormData();
    const inputs = document.querySelectorAll('input[name]');
    
    console.log('🧪 Creando FormData...');
    
    inputs.forEach(input => {
        if (input.type === 'hidden' && input.name) {
            formData.append(input.name, input.value);
            console.log(`📝 Agregado a FormData: ${input.name} = ${input.value}`);
        }
    });
    
    const formDataObject = Object.fromEntries(formData);
    console.log('🧪 FormData completo:', formDataObject);
    return formDataObject;
};

console.log('🚀 FirenzeiSelect v3.0 cargado con funciones de utilidad globales');

/**
 * EJEMPLOS DE USO DE FIRENZEI SELECT v3.0 
 * 
 * ==============================================
 * SELECCIÓN SIMPLE (multiple: false o no especificado)
 * ==============================================
 * 
 * 1. BÁSICO CON FUSE.JS:
 * <div x-data="firenzeiSelect({
 *     options: [
 *         {value: 'madrid', text: 'Madrid, España'},
 *         {value: 'paris', text: 'París, Francia'},
 *         {value: 'london', text: 'Londres, Reino Unido'}
 *     ],
 *     fuzzySearch: true,
 *     fuseThreshold: 0.3
 * })">
 * 
 * 2. CON CREACIÓN DINÁMICA:
 * <div x-data="firenzeiSelect({
 *     options: [...],
 *     allowCreate: true,
 *     createText: 'Crear nueva opción: {search}',
 *     duplicateItemsAllowed: false,
 *     addItemFilter: function(value) {
 *         return value.length >= 3;
 *     }
 * })">
 * 
 * 3. CON GRUPOS:
 * <div x-data="firenzeiSelect({
 *     options: [
 *         {value: 'madrid', text: 'Madrid', group: 'Europa'},
 *         {value: 'paris', text: 'París', group: 'Europa'},
 *         {value: 'tokyo', text: 'Tokio', group: 'Asia'}
 *     ],
 *     groupBy: 'group',
 *     showGroupHeaders: true
 * })">
 * 
 * 4. CON VALIDACIÓN AVANZADA:
 * <div x-data="firenzeiSelect({
 *     options: [...],
 *     required: true,
 *     validationRules: {
 *         required: true,
 *         minLength: 2,
 *         pattern: /^[a-zA-Z\s]+$/,
 *         patternMessage: 'Solo letras y espacios'
 *     },
 *     validation: async function(value, option) {
 *         // Validación personalizada
 *         return value !== 'invalid';
 *     }
 * })">
 * 
 * ==============================================
 * SELECCIÓN MÚLTIPLE (multiple: true)
 * ==============================================
 * 
 * 5. MULTISELECT BÁSICO:
 * <div x-data="firenzeiSelect({
 *     multiple: true,
 *     options: [
 *         {value: 'admin', text: 'Administrador'},
 *         {value: 'user', text: 'Usuario'},
 *         {value: 'editor', text: 'Editor'},
 *         {value: 'viewer', text: 'Visualizador'}
 *     ],
 *     values: ['admin', 'user'], // Valores preseleccionados
 *     placeholder: 'Seleccionar roles...',
 *     searchable: true,
 *     clearable: true
 * })">
 * 
 * 6. MULTISELECT CON FUSE.JS Y TAGS:
 * <div x-data="firenzeiSelect({
 *     multiple: true,
 *     options: [
 *         {value: 'read', text: 'Leer datos'},
 *         {value: 'write', text: 'Escribir datos'},
 *         {value: 'delete', text: 'Eliminar datos'},
 *         {value: 'admin', text: 'Administración completa'}
 *     ],
 *     fuzzySearch: true,
 *     fuseThreshold: 0.3,
 *     searchKeys: ['text', 'value'],
 *     maxSelections: 5, // Máximo 5 selecciones
 *     showTags: true, // Mostrar tags de selecciones
 *     tagLimit: 3, // Mostrar máximo 3 tags, resto en "+X más"
 *     tagClosable: true // Tags removibles
 * })">
 * 
 * 7. MULTISELECT CON CREACIÓN DINÁMICA:
 * <div x-data="firenzeiSelect({
 *     multiple: true,
 *     options: [
 *         {value: 'tag1', text: 'Etiqueta 1'},
 *         {value: 'tag2', text: 'Etiqueta 2'}
 *     ],
 *     allowCreate: true,
 *     createText: 'Agregar "{search}"',
 *     duplicateItemsAllowed: false,
 *     maxSelections: 10,
 *     showTags: true,
 *     tagLimit: 5
 * })">
 * 
 * 8. MULTISELECT CON GRUPOS:
 * <div x-data="firenzeiSelect({
 *     multiple: true,
 *     options: [
 *         {value: 'read_users', text: 'Leer usuarios', group: 'Usuarios'},
 *         {value: 'write_users', text: 'Escribir usuarios', group: 'Usuarios'},
 *         {value: 'read_posts', text: 'Leer posts', group: 'Posts'},
 *         {value: 'write_posts', text: 'Escribir posts', group: 'Posts'}
 *     ],
 *     groupBy: 'group',
 *     showGroupHeaders: true,
 *     maxSelections: 8,
 *     showTags: true
 * })">
 * 
 * 9. MULTISELECT CON VALIDACIÓN:
 * <div x-data="firenzeiSelect({
 *     multiple: true,
 *     options: [...],
 *     required: true,
 *     minSelections: 2, // Mínimo 2 selecciones
 *     maxSelections: 5, // Máximo 5 selecciones
 *     validation: async function(values, selectedOptions) {
 *         // Validación personalizada
 *         if (values.includes('admin') && values.includes('user')) {
 *             return 'No se puede seleccionar admin y user al mismo tiempo';
 *         }
 *         return true;
 *     }
 * })">
 * 
 * ==============================================
 * CONFIGURACIÓN COMPLETA (SIMPLE Y MÚLTIPLE)
 * ==============================================
 * 
 * 10. SELECCIÓN SIMPLE COMPLETA:
 * <div x-data="firenzeiSelect({
 *     // Configuración básica
 *     options: [...],
 *     value: 'default',
 *     placeholder: 'Seleccionar opción...',
 *     searchable: true,
 *     clearable: true,
 *     disabled: false,
 *     required: true,
 *     
 *     // Búsqueda con Fuse.js
 *     fuzzySearch: true,
 *     fuseThreshold: 0.4,
 *     fuseDistance: 100,
 *     searchKeys: ['text', 'value', 'description'],
 *     
 *     // Creación dinámica
 *     allowCreate: true,
 *     createText: 'Crear: {search}',
 *     duplicateItemsAllowed: false,
 *     
 *     // Grupos
 *     groupBy: 'category',
 *     showGroupHeaders: true,
 *     
 *     // Validación
 *     validationRules: {
 *         required: true,
 *         minLength: 2
 *     },
 *     
 *     // Virtual scrolling
 *     virtualScrolling: false,
 *     itemHeight: 32,
 *     maxVisibleItems: 10,
 *     
 *     // Accesibilidad
 *     ariaLabel: 'Seleccionar opción',
 *     keyboardNavigation: true,
 *     
 *     // Debug
 *     showSearchScores: false
 * })">
 * 
 * 11. SELECCIÓN MÚLTIPLE COMPLETA:
 * <div x-data="firenzeiSelect({
 *     // Configuración básica
 *     multiple: true,
 *     options: [...],
 *     values: [], // Valores preseleccionados
 *     placeholder: 'Seleccionar múltiples opciones...',
 *     searchable: true,
 *     clearable: true,
 *     disabled: false,
 *     required: true,
 *     
 *     // Configuración de selección múltiple
 *     maxSelections: 10, // Máximo de selecciones
 *     minSelections: 1,  // Mínimo de selecciones
 *     showTags: true,    // Mostrar tags
 *     tagLimit: 5,       // Límite de tags visibles
 *     tagClosable: true, // Tags removibles
 *     
 *     // Búsqueda con Fuse.js
 *     fuzzySearch: true,
 *     fuseThreshold: 0.4,
 *     fuseDistance: 100,
 *     searchKeys: ['text', 'value', 'description'],
 *     
 *     // Creación dinámica
 *     allowCreate: true,
 *     createText: 'Crear: {search}',
 *     duplicateItemsAllowed: false,
 *     
 *     // Grupos
 *     groupBy: 'category',
 *     showGroupHeaders: true,
 *     
 *     // Validación
 *     validationRules: {
 *         required: true,
 *         minSelections: 1,
 *         maxSelections: 10
 *     },
 *     
 *     // Virtual scrolling
 *     virtualScrolling: false,
 *     itemHeight: 32,
 *     maxVisibleItems: 10,
 *     
 *     // Accesibilidad
 *     ariaLabel: 'Seleccionar múltiples opciones',
 *     keyboardNavigation: true,
 *     
 *     // Debug
 *     showSearchScores: false
 * })">
 * 
 * ==============================================
 * EVENTOS Y CALLBACKS
 * ==============================================
 * 
 * 12. MANEJAR EVENTOS:
 * <div x-data="firenzeiSelect({
 *     options: [...],
 *     values: [],
 *     @select-changed="console.log('Selección cambiada:', $event.detail)",
 *     @option-created="console.log('Nueva opción creada:', $event.detail)",
 *     @select-validation="console.log('Validación:', $event.detail)",
 *     @select-search="console.log('Búsqueda:', $event.detail)"
 * })">
 * 
 * ==============================================
 * NOTAS IMPORTANTES
 * ==============================================
 * 
 * - Para selección simple: usar 'value' (string)
 * - Para selección múltiple: usar 'multiple: true' y 'values' (array)
 * - El componente detecta automáticamente el modo basándose en 'multiple'
 * - Todos los métodos funcionan en ambos modos
 * - Los eventos se adaptan al modo (value vs values)
 * - La validación se adapta automáticamente
 * 
 * ==============================================
 * EXPORTACIONES ES6
 * ==============================================
 */

// Hacer disponible globalmente para compatibilidad
if (typeof window !== 'undefined') {
    window.firenzeiSelect = firenzeiSelect;
    
    // También hacer disponibles las funciones globales
    window.getFirenzeiSelectValues = getFirenzeiSelectValues;
    window.getFirenzeiSelectFormData = getFirenzeiSelectFormData;
    window.registerFirenzeiSelectWithAlpine = registerWithAlpine;
}

// Exportar para ES6 modules
export { firenzeiSelect, getFirenzeiSelectValues, getFirenzeiSelectFormData, registerWithAlpine };
export default firenzeiSelect;
