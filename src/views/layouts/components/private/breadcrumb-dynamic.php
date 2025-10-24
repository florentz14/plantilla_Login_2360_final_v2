<!-- Breadcrumb Dinámico - Alpine.js Component -->
<div x-data="breadcrumb()" x-init="init()">
    <nav aria-label="breadcrumb" class="breadcrumb-modern">
        <ol class="breadcrumb-list flex items-center space-x-2 text-sm">
            <template x-for="(item, index) in items" :key="index">
                <li class="breadcrumb-item flex items-center">
                    <!-- Enlace (no es página actual) -->
                    <a
                        x-show="!item.isCurrent"
                        :href="item.href"
                        class="breadcrumb-link group flex items-center gap-2 px-3 py-2 rounded-lg transition-all duration-200 hover:bg-gray-100 hover:text-gray-900"
                        @click="handleLinkClick($event, item)"
                    >
                        <i x-show="shouldShowIcon(item, index)" :class="getItemIcon(item, index)" class="breadcrumb-icon text-gray-500 group-hover:text-gray-700 transition-colors"></i>
                        <span class="breadcrumb-text font-medium" x-text="item.label"></span>
                    </a>
                    
                    <!-- Página actual -->
                    <span
                        x-show="item.isCurrent"
                        class="breadcrumb-current flex items-center gap-2 px-3 py-2 rounded-lg bg-blue-50 text-blue-700 font-semibold"
                        aria-current="page"
                    >
                        <i x-show="shouldShowIcon(item, index)" :class="getItemIcon(item, index)" class="breadcrumb-icon text-blue-600"></i>
                        <span class="breadcrumb-text" x-text="item.label"></span>
                    </span>
                    
                    <!-- Separador -->
                    <span
                        x-show="index < items.length - 1"
                        class="breadcrumb-separator text-gray-400 mx-1"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </span>
                </li>
            </template>
        </ol>
    </nav>
</div>

<style>
.breadcrumb-modern {
    @apply bg-white border-b border-gray-200;
}

.breadcrumb-list {
    @apply py-4 px-6;
}

.breadcrumb-link {
    @apply text-gray-600 hover:text-gray-900;
}

.breadcrumb-current {
    @apply text-blue-700 bg-blue-50;
}

.breadcrumb-icon {
    @apply w-4 h-4;
}

.breadcrumb-text {
    @apply text-sm;
}

.breadcrumb-separator {
    @apply text-gray-400;
}

/* Animaciones suaves */
.breadcrumb-link:hover {
    @apply transform scale-105;
}

.breadcrumb-item {
    @apply transition-all duration-200;
}
</style>
