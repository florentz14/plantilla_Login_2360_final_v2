<?php $this->layout('layouts/guest', ['title' => 'Documentación - NovaSolutions']) ?>

<?php
// Table of Contents
$toc = [
    ['id' => 'getting-started', 'icon' => 'bi-play-circle', 'label' => 'Primeros Pasos'],
    ['id' => 'authentication', 'icon' => 'bi-shield-lock', 'label' => 'Autenticación'],
    ['id' => 'dashboard', 'icon' => 'bi-speedometer2', 'label' => 'Dashboard'],
    ['id' => 'blog-system', 'icon' => 'bi-journal-text', 'label' => 'Sistema de Blog'],
    ['id' => 'issue-tracking', 'icon' => 'bi-bug', 'label' => 'Issue Tracking'],
    ['id' => 'api-reference', 'icon' => 'bi-code-slash', 'label' => 'API Reference'],
    ['id' => 'faq', 'icon' => 'bi-question-circle', 'label' => 'FAQ'],
];

// System Requirements
$requirements = [
    'PHP 8.0 o superior',
    'MySQL 5.7 o superior',
    'Apache/Nginx con mod_rewrite',
    'Composer para dependencias',
    'Node.js para assets (opcional)'
];

// Features for Getting Started
$features = [
    ['title' => 'Gestión de Usuarios', 'icon' => 'bi-people', 'color' => 'green', 'desc' => 'Sistema completo de roles y permisos granulares'],
    ['title' => 'Sistema de Blog', 'icon' => 'bi-journal-text', 'color' => 'purple', 'desc' => 'CMS integrado con categorías y etiquetas'],
    ['title' => 'Issue Tracking', 'icon' => 'bi-bug', 'color' => 'orange', 'desc' => 'Seguimiento completo de proyectos e incidencias'],
    ['title' => 'Dashboard', 'icon' => 'bi-graph-up', 'color' => 'blue', 'desc' => 'Métricas y estadísticas en tiempo real'],
];
?>

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-slate-900 via-indigo-900 to-slate-900 text-white py-40 overflow-hidden min-h-[80vh]">
    <!-- Background Overlay -->
    <div class="absolute inset-0 bg-gradient-to-r from-indigo-500/10 to-blue-500/10"></div>
    
    <!-- SVG Background Pattern -->
    <div class="absolute inset-0 opacity-30">
        <svg class="w-full h-full" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg">
            <!-- Geometric shapes for documentation theme -->
            <defs>
                <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#6366f1;stop-opacity:0.6" />
                    <stop offset="100%" style="stop-color:#3b82f6;stop-opacity:0.3" />
                </linearGradient>
                <linearGradient id="grad2" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#8b5cf6;stop-opacity:0.4" />
                    <stop offset="100%" style="stop-color:#6366f1;stop-opacity:0.2" />
                </linearGradient>
            </defs>
            <!-- Documentation and knowledge shapes -->
            <circle cx="80" cy="80" r="15" fill="url(#grad1)" />
            <circle cx="320" cy="120" r="20" fill="url(#grad2)" />
            <circle cx="150" cy="200" r="12" fill="url(#grad1)" />
            <circle cx="280" cy="280" r="18" fill="url(#grad2)" />
            <circle cx="60" cy="320" r="14" fill="url(#grad1)" />
            <circle cx="380" cy="60" r="16" fill="url(#grad2)" />
            
            <!-- Connection lines representing knowledge -->
            <path d="M80,80 Q150,120 320,120" stroke="url(#grad1)" stroke-width="1" fill="none" opacity="0.5"/>
            <path d="M150,200 Q200,180 280,280" stroke="url(#grad2)" stroke-width="1" fill="none" opacity="0.4"/>
            <path d="M60,320 Q120,250 280,280" stroke="url(#grad1)" stroke-width="1" fill="none" opacity="0.3"/>
            
            <!-- Book/documentation shapes -->
            <g transform="translate(350,300)" opacity="0.6">
                <rect width="30" height="20" fill="none" stroke="url(#grad1)" stroke-width="1.5"/>
                <rect x="5" y="5" width="20" height="2" fill="url(#grad1)"/>
                <rect x="5" y="9" width="15" height="1" fill="url(#grad1)"/>
                <rect x="5" y="12" width="18" height="1" fill="url(#grad1)"/>
                <rect x="5" y="15" width="12" height="1" fill="url(#grad1)"/>
            </g>
            
            <g transform="translate(20,180)" opacity="0.5">
                <rect width="25" height="16" fill="none" stroke="url(#grad2)" stroke-width="1.5"/>
                <rect x="3" y="3" width="19" height="1.5" fill="url(#grad2)"/>
                <rect x="3" y="6" width="14" height="1" fill="url(#grad2)"/>
                <rect x="3" y="9" width="16" height="1" fill="url(#grad2)"/>
                <rect x="3" y="12" width="10" height="1" fill="url(#grad2)"/>
            </g>
        </svg>
    </div>
    
    <!-- Content Container -->
    <div class="relative container mx-auto px-6 h-full flex items-center justify-center">
        <div class="max-w-4xl mx-auto text-center space-y-8 py-16">
            <!-- Título Principal -->
            <h1 class="text-5xl md:text-6xl font-bold" data-aos="fade-down">
                <i class="bi bi-book-half mr-4"></i>Documentación
            </h1>
            
            <!-- Subtítulo -->
            <p class="text-xl md:text-2xl text-blue-100" data-aos="fade-up" data-aos-delay="200">
                Guías completas y recursos técnicos
            </p>
            
            <!-- Descripción -->
            <p class="text-lg text-blue-200 max-w-2xl mx-auto leading-relaxed" data-aos="fade-up" data-aos-delay="400">
                Encuentra todo lo que necesitas para aprovechar al máximo nuestros servicios y soluciones tecnológicas
            </p>
        </div>
    </div>
</section>

<!-- Search Section -->
<section class="py-16 bg-gray-50" aria-labelledby="docs-search-title">
  <div class="container mx-auto px-4">
    <div class="max-w-4xl mx-auto">
      <div class="bg-white rounded-2xl shadow-sm p-8" data-aos="fade-up">
        <h2 id="docs-search-title" class="text-2xl font-bold text-gray-900 mb-6 text-center">
          <i class="bi bi-search text-blue-600 mr-3" aria-hidden="true"></i>
          Buscar en la documentación
        </h2>

        <div class="relative" role="search">
          <label for="doc-search" class="sr-only">Buscar contenido de documentación</label>
          <input
            type="search"
            id="doc-search"
            inputmode="search"
            placeholder="Buscar guías, tutoriales, API docs..."
            aria-describedby="search-help"
            class="w-full px-6 py-4 pl-12 text-lg border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
          />
          <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xl" aria-hidden="true"></i>
        </div>

        <p id="search-help" class="mt-3 text-sm text-gray-500 text-center">
          Usa palabras clave como <span class="font-medium text-gray-700">API</span>, <span class="font-medium text-gray-700">autenticación</span> o <span class="font-medium text-gray-700">dashboard</span>.
        </p>

        <div class="mt-4 flex flex-wrap gap-2 justify-center" aria-label="chips de búsqueda">
          <?php foreach (['API','Tutoriales','Guías','FAQ'] as $chip): ?>
            <button type="button"
              class="bg-blue-50 text-blue-700 hover:bg-blue-100 px-3 py-1 rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
              data-chip="<?= $this->e($chip) ?>">
              <?= $this->e($chip) ?>
            </button>
          <?php endforeach; ?>
        </div>

        <div id="search-feedback" class="hidden mt-4 text-center text-sm text-gray-500"></div>
      </div>
    </div>
  </div>
</section>


<!-- Documentation Content Section -->
<section class="py-12 md:py-16 lg:py-20 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="w-full">
            <div class="w-full" id="docs-main">
                <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6 lg:p-8" 
                     data-aos="fade-up" data-aos-duration="1000">
                    <section id="getting-started" class="mb-8 sm:mb-12" data-doc-section data-keywords="inicio primer pasos guía general">
                        <header class="mb-4 sm:mb-6">
                            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 flex items-center">
                                <i class="bi bi-play-circle text-blue-600 mr-2 sm:mr-3" aria-hidden="true"></i>Primeros pasos
                            </h2>
                        </header>

                        <p class="text-gray-600 mb-4 sm:mb-6 text-sm sm:text-base">
                            Bienvenido a NovaSolutions. Esta guía te ayudará a comenzar rápidamente con nuestra plataforma.
                        </p>

                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 sm:p-6 mb-6 sm:mb-8">
                            <h3 class="text-base sm:text-lg font-semibold text-blue-900 mb-2 sm:mb-3 flex items-center">
                                <i class="bi bi-lightbulb mr-2 text-blue-600" aria-hidden="true"></i>¿Qué es NovaSolutions?
                            </h3>
                            <p class="text-blue-800 text-sm sm:text-base">
                                NovaSolutions es una plataforma integral que combina gestión de usuarios, sistema de blog,
                                issue tracking y herramientas de administración en una solución unificada.
                            </p>
                        </div>

                        <h3 class="text-2xl font-bold text-gray-900 mb-8 text-center">✨ Características Principales</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-12">
                            <?php foreach ($features as $index => $feature): ?>
                                <div class="group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 overflow-hidden border border-gray-100" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
                                    <!-- Gradient Background -->
                                    <div class="absolute inset-0 bg-gradient-to-br from-<?= $this->e($feature['color']) ?>-50 via-<?= $this->e($feature['color']) ?>-100 to-<?= $this->e($feature['color']) ?>-200 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                    
                                    <!-- Content -->
                                    <div class="relative p-6">
                                        <!-- Icon with animated background -->
                                        <div class="relative mb-4">
                                            <div class="w-16 h-16 bg-gradient-to-br from-<?= $this->e($feature['color']) ?>-500 to-<?= $this->e($feature['color']) ?>-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                                                <i class="bi <?= $this->e($feature['icon']) ?> text-white text-2xl" aria-hidden="true"></i>
                                            </div>
                                            <!-- Floating particles effect -->
                                            <div class="absolute -top-2 -right-2 w-4 h-4 bg-<?= $this->e($feature['color']) ?>-400 rounded-full opacity-0 group-hover:opacity-100 group-hover:animate-ping transition-opacity duration-300"></div>
                                        </div>
                                        
                                        <!-- Title -->
                                        <h4 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-<?= $this->e($feature['color']) ?>-700 transition-colors duration-300">
                                            <?= $this->e($feature['title']) ?>
                                        </h4>
                                        
                                        <!-- Description -->
                                        <p class="text-gray-600 text-sm leading-relaxed group-hover:text-gray-700 transition-colors duration-300">
                                            <?= $this->e($feature['desc']) ?>
                                        </p>
                                        
                                        <!-- Decorative line -->
                                        <div class="mt-4 h-1 bg-gradient-to-r from-<?= $this->e($feature['color']) ?>-400 to-<?= $this->e($feature['color']) ?>-600 rounded-full transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></div>
                                    </div>
                                    
                                    <!-- Hover glow effect -->
                                    <div class="absolute inset-0 rounded-2xl bg-gradient-to-r from-<?= $this->e($feature['color']) ?>-400/20 to-<?= $this->e($feature['color']) ?>-600/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <h3 class="text-3xl font-bold text-gray-900 mb-8 text-center relative rounded-2xl">
                            <span class="bg-gradient-to-r p-4 rounded-2xl from-blue-600 via-purple-600 to-indigo-600 bg-clip-text text-transparent">
                                ⚙️ Requisitos del Sistema
                            </span>
                            <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 w-24 h-1 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full"></div>
                        </h3>
                        
                        <div class="relative">
                            <!-- Background Pattern -->
                            <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 rounded-3xl opacity-50"></div>
                            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%239C92AC" fill-opacity="0.1"%3E%3Ccircle cx="30" cy="30" r="2"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] rounded-3xl"></div>
                            
                            <!-- Main Content -->
                            <div class="relative bg-white/80 backdrop-blur-sm rounded-3xl p-8 shadow-sm">
                                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                                    <?php 
                                    $requirementIcons = [
                                        'bi-cpu', 'bi-database', 'bi-server', 'bi-box', 'bi-code-slash'
                                    ];
                                    $requirementColors = [
                                        'from-blue-500 to-blue-600',
                                        'from-green-500 to-green-600', 
                                        'from-purple-500 to-purple-600',
                                        'from-orange-500 to-orange-600',
                                        'from-pink-500 to-pink-600'
                                    ];
                                    ?>
                                    <?php foreach ($requirements as $index => $req): ?>
                                        <div class="group relative overflow-hidden bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-gray-100" data-aos="zoom-in" data-aos-delay="<?= $index * 150 ?>">
                                            <!-- Animated Background -->
                                            <div class="absolute inset-0 bg-gradient-to-br from-gray-50 to-gray-100 group-hover:from-blue-50 group-hover:to-indigo-50 transition-all duration-500"></div>
                                            
                                            <!-- Content -->
                                            <div class="relative p-6">
                                                <!-- Icon with animated ring -->
                                                <div class="relative mb-4">
                                                    <div class="w-16 h-16 bg-gradient-to-br <?= $requirementColors[$index % count($requirementColors)] ?> rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                                                        <i class="bi <?= $requirementIcons[$index % count($requirementIcons)] ?> text-white text-2xl" aria-hidden="true"></i>
                                                    </div>
                                                    <!-- Animated ring -->
                                                    <div class="absolute inset-0 rounded-2xl border-2 border-transparent group-hover:border-blue-300 group-hover:animate-pulse transition-all duration-300"></div>
                                                </div>
                                                
                                                <!-- Requirement text -->
                                                <div class="space-y-2">
                                                    <h4 class="text-lg font-bold text-gray-900 group-hover:text-blue-700 transition-colors duration-300">
                                                        <?= $this->e($req) ?>
                                                    </h4>
                                                    <div class="flex items-center text-sm text-gray-500 group-hover:text-blue-600 transition-colors duration-300">
                                                        <i class="bi bi-check-circle-fill text-green-500 mr-2" aria-hidden="true"></i>
                                                        <span>Requerido</span>
                                                    </div>
                                                </div>
                                                
                                                <!-- Decorative elements -->
                                                <div class="absolute top-4 right-4 w-2 h-2 bg-blue-400 rounded-full opacity-0 group-hover:opacity-100 group-hover:animate-ping transition-opacity duration-300"></div>
                                                <div class="absolute bottom-4 right-4 w-1 h-1 bg-purple-400 rounded-full opacity-0 group-hover:opacity-100 group-hover:animate-ping transition-opacity duration-300 delay-150"></div>
                                            </div>
                                            
                                            <!-- Hover glow effect -->
                                            <div class="absolute inset-0 rounded-2xl bg-gradient-to-r from-blue-400/10 to-purple-400/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <!-- Bottom info -->
                                <div class="mt-8 text-center">
                                    <div class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-100 to-blue-100 rounded-full border border-green-200">
                                        <i class="bi bi-info-circle text-blue-600 mr-2" aria-hidden="true"></i>
                                        <span class="text-sm font-medium text-gray-700">
                                            Todos los requisitos son necesarios para el funcionamiento óptimo
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- JavaScript for TOC and Search -->
<script>
(function () {
    const q = (sel, el = document) => el.querySelector(sel);
    const qa = (sel, el = document) => Array.from(el.querySelectorAll(sel));
    const main = q('#docs-main');
    const search = q('#doc-search');
    const feedback = q('#search-feedback');
    const chips = qa('[data-chip]');
    const tocLinks = qa('[data-toc]');
    const sections = qa('[data-doc-section]', main);

    // Resaltado simple
    const clearHighlights = () => qa('mark[data-hl]', main).forEach(m => m.replaceWith(document.createTextNode(m.textContent)));
    const highlight = (el, term) => {
        if (!term) return;
        const walker = document.createTreeWalker(el, NodeFilter.SHOW_TEXT, {
            acceptNode: n => n.nodeValue.toLowerCase().includes(term) ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_REJECT
        });
        const nodes = [];
        while (walker.nextNode()) nodes.push(walker.currentNode);
        nodes.forEach(node => {
            const val = node.nodeValue;
            const idx = val.toLowerCase().indexOf(term);
            if (idx > -1 && node.parentNode) {
                const before = document.createTextNode(val.slice(0, idx));
                const mark = document.createElement('mark');
                mark.setAttribute('data-hl', '');
                mark.className = 'bg-yellow-200 rounded px-0.5';
                mark.textContent = val.slice(idx, idx + term.length);
                const after = document.createTextNode(val.slice(idx + term.length));
                const frag = document.createDocumentFragment();
                frag.appendChild(before); frag.appendChild(mark); frag.appendChild(after);
                node.parentNode.replaceChild(frag, node);
            }
        });
    };

    // Búsqueda con debounce
    let t;
    const doSearch = (value) => {
        const term = value.trim().toLowerCase();
        clearHighlights();
        let matches = 0;
        sections.forEach(sec => {
            const text = sec.textContent.toLowerCase();
            const visible = !term || text.includes(term) || (sec.dataset.keywords || '').includes(term);
            sec.classList.toggle('hidden', !visible);
            if (visible && term) { highlight(sec, term); matches++; }
            if (visible && !term) matches++;
        });

        feedback?.classList.toggle('hidden', !!matches);
        feedback.textContent = matches ? '' : 'No se encontraron resultados. Prueba con otros términos.';
    };

    const debounced = (fn, delay = 200) => (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), delay); };

    search?.addEventListener('input', debounced(e => doSearch(e.target.value)));

    chips.forEach(btn => btn.addEventListener('click', () => {
        const val = btn.getAttribute('data-chip') || '';
        if (search) { search.value = val; doSearch(val); search.focus(); }
    }));

    // TOC activo con IntersectionObserver
    if ('IntersectionObserver' in window) {
        const map = Object.fromEntries(tocLinks.map(a => [a.getAttribute('href').slice(1), a]));
        const io = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                const id = entry.target.id;
                if (entry.isIntersecting) {
                    tocLinks.forEach(a => a.setAttribute('aria-current', 'false'));
                    map[id]?.setAttribute('aria-current', 'page');
                }
            });
        }, { rootMargin: '0px 0px -70% 0px', threshold: 0.1 });
        sections.forEach(s => io.observe(s));
    }

    // Scroll suave en TOC
    tocLinks.forEach(link => {
        link.addEventListener('click', e => {
            e.preventDefault();
            const id = link.getAttribute('href');
            const target = document.querySelector(id);
            if (!target) return;
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            history.replaceState(null, '', id);
            target.setAttribute('tabindex', '-1');
            target.focus({ preventScroll: true });
            setTimeout(() => target.removeAttribute('tabindex'), 1000);
        });
    });
})();
</script>