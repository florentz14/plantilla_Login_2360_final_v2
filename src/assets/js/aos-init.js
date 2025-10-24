import AOS from 'aos';

// Configuración de AOS
const aosConfig = {
    // Configuración global
    duration: 800,
    easing: 'ease-in-out',
    once: true,
    mirror: false,
    anchorPlacement: 'top-bottom',
    
    // Configuración de offset
    offset: 100,
    
    // Configuración de delay
    delay: 0,
    
    // Configuración de animaciones personalizadas
    disable: false,
    
    // Configuración de responsive
    startEvent: 'DOMContentLoaded',
    initClassName: 'aos-init',
    animatedClassName: 'aos-animate',
    useClassNames: false,
    disableMutationObserver: false,
    debounceDelay: 50,
    throttleDelay: 99,
    
    // Configuración de breakpoints
    disable: function() {
        const maxWidth = 768;
        return window.innerWidth < maxWidth;
    }
};

// Inicializar AOS
function initAOS() {
    AOS.init(aosConfig);
}

// Función para refrescar AOS (útil después de cargar contenido dinámico)
function refreshAOS() {
    AOS.refresh();
}

// Función para agregar animaciones a elementos dinámicos
function addAnimationToElement(element, animation = 'fade-up', duration = 800, delay = 0) {
    if (element) {
        element.setAttribute('data-aos', animation);
        element.setAttribute('data-aos-duration', duration);
        element.setAttribute('data-aos-delay', delay);
        AOS.refresh();
    }
}

// Función para agregar animaciones a múltiples elementos
function addAnimationToElements(elements, animation = 'fade-up', duration = 800, delay = 0) {
    if (elements && elements.length > 0) {
        elements.forEach((element, index) => {
            if (element) {
                element.setAttribute('data-aos', animation);
                element.setAttribute('data-aos-duration', duration);
                element.setAttribute('data-aos-delay', delay + (index * 100)); // Stagger effect
            }
        });
        AOS.refresh();
    }
}

// Función para remover animaciones de un elemento
function removeAnimationFromElement(element) {
    if (element) {
        element.removeAttribute('data-aos');
        element.removeAttribute('data-aos-duration');
        element.removeAttribute('data-aos-delay');
        element.removeAttribute('data-aos-offset');
        element.removeAttribute('data-aos-anchor');
        element.removeAttribute('data-aos-anchor-placement');
        AOS.refresh();
    }
}

// Función para pausar AOS
function pauseAOS() {
    AOS.refreshHard();
}

// Función para reanudar AOS
function resumeAOS() {
    AOS.refresh();
}

// Configuraciones predefinidas para diferentes tipos de contenido
const animationPresets = {
    // Hero sections
    hero: {
        animation: 'fade-up',
        duration: 1000,
        delay: 0
    },
    
    // Cards
    cards: {
        animation: 'fade-up',
        duration: 600,
        delay: 0
    },
    
    // Text content
    text: {
        animation: 'fade-up',
        duration: 800,
        delay: 0
    },
    
    // Images
    images: {
        animation: 'zoom-in',
        duration: 800,
        delay: 0
    },
    
    // Buttons
    buttons: {
        animation: 'fade-up',
        duration: 600,
        delay: 0
    },
    
    // Navigation
    navigation: {
        animation: 'fade-down',
        duration: 600,
        delay: 0
    },
    
    // Sidebar
    sidebar: {
        animation: 'fade-right',
        duration: 600,
        delay: 0
    },
    
    // Modals
    modal: {
        animation: 'zoom-in',
        duration: 400,
        delay: 0
    },
    
    // Staggered content (para listas o grids)
    staggered: {
        animation: 'fade-up',
        duration: 600,
        delay: 0,
        stagger: 100
    }
};

// Función para aplicar preset a un elemento
function applyPreset(element, presetName) {
    const preset = animationPresets[presetName];
    if (preset && element) {
        addAnimationToElement(element, preset.animation, preset.duration, preset.delay);
    }
}

// Función para aplicar preset a múltiples elementos con stagger
function applyPresetStaggered(elements, presetName) {
    const preset = animationPresets[presetName];
    if (preset && elements && elements.length > 0) {
        addAnimationToElements(elements, preset.animation, preset.duration, preset.delay);
    }
}

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', initAOS);

// Hacer funciones disponibles globalmente
window.AOS = AOS;
window.initAOS = initAOS;
window.refreshAOS = refreshAOS;
window.addAnimationToElement = addAnimationToElement;
window.addAnimationToElements = addAnimationToElements;
window.removeAnimationFromElement = removeAnimationFromElement;
window.pauseAOS = pauseAOS;
window.resumeAOS = resumeAOS;
window.animationPresets = animationPresets;
window.applyPreset = applyPreset;
window.applyPresetStaggered = applyPresetStaggered;

export { 
    AOS, 
    initAOS, 
    refreshAOS, 
    addAnimationToElement, 
    addAnimationToElements, 
    removeAnimationFromElement,
    pauseAOS,
    resumeAOS,
    animationPresets,
    applyPreset,
    applyPresetStaggered
};
