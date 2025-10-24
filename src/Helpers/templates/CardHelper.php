<?php
/**
 * ===============================================
 * 🎨 CARD HELPER PROFESSIONAL v3.1 - OPTIMIZADO
 * ===============================================
 * Helper avanzado para crear tarjetas hermosas y funcionales
 * Compatible con TailwindCSS 4+ y modo oscuro
 * 
 * @author Florentino Baez
 * @version 3.1
 * @since 2025
 */

class CardHelper {
    
    // ============= FUNCIONES DE CONVENIENCIA PRINCIPALES =============
    
    /**
     * 🎨 Función rápida para tarjeta básica (estilo tarjeta de crédito)
     * @param string $icon Icono Bootstrap Icons
     * @param string $title Título de la tarjeta
     * @param string $desc Descripción
     * @param string $url URL principal
     * @param string|null $urlCreate URL para crear nuevo
     * @param string|null $badge Texto del badge
     * @param string $labelBtn Texto del botón principal
     * @param string $labelCreate Texto del botón secundario
     * @param string $color Color del tema
     * @param string $backgroundColor Color de fondo
     */
    public static function card($icon, $title, $desc, $url, $urlCreate = null, $badge = null, $labelBtn = "Ver", $labelCreate = "Nuevo", $color = "blue", $backgroundColor = "default") {
        self::basic([
            'icon' => $icon,
            'title' => $title,
            'description' => $desc,
            'url' => $url,
            'urlCreate' => $urlCreate,
            'badge' => $badge,
            'labelBtn' => $labelBtn,
            'labelCreate' => $labelCreate,
            'color' => $color,
            'backgroundColor' => $backgroundColor,
            'theme' => 'credit-card',
            'size' => 'md',
            'animation' => true
        ]);
    }
    
    /**
     * 📊 Función rápida para tarjeta de estadísticas
     */
    public static function statsCard($title, $value, $icon = 'bi-graph-up', $change = null, $changeType = 'positive', $color = 'blue', $subtitle = null) {
        self::stats([
            'title' => $title,
            'value' => $value,
            'change' => $change,
            'changeType' => $changeType,
            'icon' => $icon,
            'color' => $color,
            'subtitle' => $subtitle,
            'size' => 'compact' // Tamaño más compacto para métricas
        ]);
    }
    
    /**
     * 🚀 Función rápida para tarjeta de acción
     */
    public static function actionCard($title, $desc, $url, $buttonText = 'Ejecutar', $variant = 'primary', $urgent = false, $icon = 'bi-lightning') {
        self::action([
            'title' => $title,
            'description' => $desc,
            'url' => $url,
            'buttonText' => $buttonText,
            'variant' => $variant,
            'urgent' => $urgent,
            'icon' => $icon
        ]);
    }
    
    // ============= FUNCIONES ESPECÍFICAS DE CONVENIENCIA =============
    
    /**
     * 👥 Tarjeta para gestión de usuarios
     */
    public static function userCard($title = 'Usuarios', $desc = 'Gestiona todos los usuarios del sistema', $url = '/users', $urlCreate = '/users/create', $badge = null) {
        self::card('bi-people-fill', $title, $desc, $url, $urlCreate, $badge, 'Ver usuarios', 'Nuevo usuario', 'navy', 'navy');
    }
    
    /**
     * 🛡️ Tarjeta para gestión de roles
     */
    public static function roleCard($title = 'Roles', $desc = 'Administra roles y niveles de acceso', $url = '/roles', $urlCreate = '/roles/create', $badge = null) {
        self::card('bi-person-badge-fill', $title, $desc, $url, $urlCreate, $badge, 'Ver roles', 'Nuevo rol', 'forest', 'forest');
    }
    
    /**
     * 🔐 Tarjeta para gestión de permisos
     */
    public static function permissionCard($title = 'Permisos', $desc = 'Configura permisos del sistema', $url = '/permissions', $urlCreate = '/permissions/create', $badge = null) {
        self::card('bi-shield-check', $title, $desc, $url, $urlCreate, $badge, 'Ver permisos', 'Nuevo permiso', 'royal', 'royal');
    }
    
    /**
     * 📊 Tarjeta para reportes
     */
    public static function reportCard($title = 'Reportes', $desc = 'Análisis y estadísticas', $url = '/reports', $urlCreate = '/reports/create', $badge = null) {
        self::card('bi-bar-chart-fill', $title, $desc, $url, $urlCreate, $badge, 'Ver reportes', 'Nuevo reporte', 'maroon', 'maroon');
    }
    
    /**
     * ⚙️ Tarjeta para configuración
     */
    public static function configCard($title = 'Configuración', $desc = 'Ajustes del sistema', $url = '/settings', $badge = null) {
        self::card('bi-gear-fill', $title, $desc, $url, null, $badge, 'Configurar', null, 'platinum', 'platinum');
    }
    
    // ============= FUNCIONES PRINCIPALES =============
    
    /**
     * 🌟 Tarjeta Premium Estilo Tarjeta de Crédito
     * Diseño sofisticado inspirado en tarjetas de crédito premium
     */
    public static function basic($options = []) {
        $defaults = [
            'icon' => 'bi-card-text',
            'title' => 'Título',
            'description' => 'Descripción de la tarjeta',
            'url' => '#',
            'urlCreate' => null,
            'badge' => null,
            'labelBtn' => 'Ver',
            'labelCreate' => 'Nuevo',
            'color' => 'blue', // blue, green, red, purple, yellow, indigo, pink, teal
            'backgroundColor' => 'default', // default, blue, green, red, purple, yellow, indigo, pink, teal, orange, cyan, emerald, rose, slate
            'theme' => 'credit-card', // credit-card, glassmorphism, minimal
            'size' => 'md', // sm, md, lg, xl
            'animation' => true,
            'premium' => false // Activar efectos premium adicionales
        ];
        
        $config = array_merge($defaults, $options);
        $animationClass = $config['animation'] ? 'transform transition-all duration-700 hover:scale-[1.02] hover:-translate-y-1 hover:rotate-1' : '';
        $sizeClasses = self::getSizeClasses($config['size']);
        
        // Gradientes premium realistas de tarjetas de crédito
        $creditCardStyles = self::getCreditCardStyle($config['backgroundColor']);
        
        echo "<div class=\"w-full {$sizeClasses} h-52 {$animationClass} relative overflow-hidden rounded-2xl shadow-sm hover:shadow-md group\">";
        
        // Fondo principal con gradiente realista
        echo "<div class=\"absolute inset-0 {$creditCardStyles['gradient']}\"></div>";
        
        // Patrón de textura realista de tarjeta
        echo "<div class=\"absolute inset-0 opacity-20\">";
        echo "<div class=\"absolute inset-0\" style=\"background-image: ";
        echo "radial-gradient(circle at 25% 25%, rgba(255,255,255,0.1) 2px, transparent 3px), ";
        echo "radial-gradient(circle at 75% 75%, rgba(255,255,255,0.05) 1px, transparent 2px); ";
        echo "background-size: 30px 30px, 15px 15px;\"></div>";
        echo "</div>";
        
        // Efectos de luz premium
        if ($config['premium'] || in_array($config['backgroundColor'], ['gold', 'platinum', 'black'])) {
            echo "<div class=\"absolute inset-0 opacity-30\">";
            echo "<div class=\"absolute top-0 right-0 w-40 h-40 bg-gradient-radial from-white/20 to-transparent rounded-full -translate-y-20 translate-x-20 blur-xl\"></div>";
            echo "<div class=\"absolute bottom-0 left-0 w-32 h-32 bg-gradient-radial from-white/10 to-transparent rounded-full translate-y-16 -translate-x-16 blur-lg\"></div>";
            echo "<div class=\"absolute top-1/2 left-1/2 w-1 h-20 bg-white/10 rotate-45 blur-sm\"></div>";
            echo "</div>";
        } else {
            echo "<div class=\"absolute inset-0 opacity-20\">";
            echo "<div class=\"absolute top-0 right-0 w-32 h-32 bg-white rounded-full -translate-y-16 translate-x-16 blur-2xl\"></div>";
            echo "<div class=\"absolute bottom-0 left-0 w-24 h-24 bg-white rounded-full translate-y-12 -translate-x-12 blur-xl\"></div>";
            echo "</div>";
        }
        
        // Brillo holográfico para tarjetas premium
        if ($config['premium']) {
            echo "<div class=\"absolute inset-0 bg-gradient-to-br from-transparent via-white/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500\"></div>";
        }
        
        echo "<div class=\"relative p-6 h-full flex flex-col justify-between z-10\">";
        
        // Header con icono y badge (parte superior)
        echo "<div class=\"flex items-center justify-between mb-2\">";
        
        // Icono con estilo premium
        echo "<div class=\"{$creditCardStyles['iconContainer']} group-hover:scale-110 transition-transform duration-300\">";
        echo "<i class=\"bi {$config['icon']} {$creditCardStyles['iconColor']} text-xl drop-shadow-sm\"></i>";
        echo "</div>";
        
        if ($config['badge']) {
            echo "<span class=\"{$creditCardStyles['badge']} backdrop-blur-sm\">{$config['badge']}</span>";
        }
        echo "</div>";
        
        // Contenido central con mejor espaciado
        echo "<div class=\"flex-1 flex flex-col justify-center py-2\">";
        echo "<h3 class=\"{$creditCardStyles['title']} text-xl font-bold mb-3 line-clamp-1 tracking-wide\">{$config['title']}</h3>";
        echo "<p class=\"{$creditCardStyles['description']} text-sm line-clamp-2 leading-relaxed opacity-90\">{$config['description']}</p>";
        echo "</div>";
        
        // Botones con mejor diseño (parte inferior)
        echo "<div class=\"flex justify-end items-center gap-3 pt-2\">";
        
        // Botón principal
        echo "<a href=\"" . url($config['url']) . "\" class=\"{$creditCardStyles['primaryButton']} group/btn\" title=\"{$config['labelBtn']}\">";
        echo "<svg class=\"w-4 h-4 group-hover/btn:translate-x-0.5 transition-transform duration-200\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">";
        echo "<path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M15 12a3 3 0 11-6 0 3 3 0 016 0z\"/>";
        echo "<path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z\"/>";
        echo "</svg>";
        echo "</a>";
        
        if ($config['urlCreate']) {
            echo "<a href=\"" . url($config['urlCreate']) . "\" class=\"{$creditCardStyles['secondaryButton']} group/btn\" title=\"{$config['labelCreate']}\">";
            echo "<svg class=\"w-4 h-4 group-hover/btn:rotate-90 transition-transform duration-300\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">";
            echo "<path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 4v16m8-8H4\"/>";
            echo "</svg>";
            echo "</a>";
        }
        echo "</div>";
        
        echo "</div>";
        
        // Chip de tarjeta de crédito (opcional para máximo realismo)
        if ($config['premium']) {
            echo "<div class=\"absolute top-4 left-6 w-8 h-6 bg-gradient-to-br from-yellow-200 to-yellow-400 rounded-sm opacity-80 shadow-sm\"></div>";
            echo "<div class=\"absolute top-5 left-7 w-6 h-4 bg-gradient-to-br from-yellow-300 to-yellow-500 rounded-sm\"></div>";
        }
        
        echo "</div>";
    }
    
    /**
     * 🚀 Tarjeta con Estadísticas Premium
     */
    public static function stats($options = []) {
        $defaults = [
            'title' => 'Estadística',
            'value' => '0',
            'change' => null,
            'changeType' => 'positive',
            'icon' => 'bi-graph-up',
            'color' => 'blue',
            'subtitle' => null,
            'animated' => true,
            'size' => 'normal' // normal, compact
        ];
        
        $config = array_merge($defaults, $options);
        $colorClasses = self::getColorClasses($config['color']);
        $changeIcon = $config['changeType'] === 'positive' ? 'bi-arrow-up' : ($config['changeType'] === 'negative' ? 'bi-arrow-down' : 'bi-dash');
        $changeColor = $config['changeType'] === 'positive' ? 'text-emerald-600 dark:text-emerald-400' : ($config['changeType'] === 'negative' ? 'text-red-600 dark:text-red-400' : 'text-gray-600 dark:text-gray-400');
        $animationClass = $config['animated'] ? 'transform transition-all duration-500 hover:scale-[1.02] hover:-translate-y-1' : '';
        
        // Tamaños diferentes según el parámetro
        $sizeClasses = $config['size'] === 'compact' ? 'p-4' : 'p-6';
        $valueSize = $config['size'] === 'compact' ? 'text-2xl' : 'text-3xl';
        $iconSize = $config['size'] === 'compact' ? 'text-xl' : 'text-2xl';
        $iconContainerSize = $config['size'] === 'compact' ? 'p-3' : 'p-4';
        
        echo "<div class=\"bg-white/90 dark:bg-gray-800/90 backdrop-blur-xl rounded-2xl shadow-lg border border-gray-200/50 dark:border-gray-700/50 {$sizeClasses} {$animationClass} relative overflow-hidden group\">";
        
        // Efecto de fondo sutil
        echo "<div class=\"absolute inset-0 bg-gradient-to-br {$colorClasses['bg']} opacity-5\"></div>";
        
        echo "<div class=\"relative z-10\">";
        echo "<div class=\"flex items-center justify-between mb-4\">";
        echo "<div>";
        echo "<p class=\"text-sm font-medium text-gray-600 dark:text-gray-400 uppercase tracking-wide\">{$config['title']}</p>";
        echo "<p class=\"{$valueSize} font-bold {$colorClasses['textDark']} mt-2 tabular-nums\">{$config['value']}</p>";
        
        if ($config['subtitle']) {
            echo "<p class=\"text-sm text-gray-500 dark:text-gray-400 mt-1\">{$config['subtitle']}</p>";
        }
        
        if ($config['change']) {
            echo "<div class=\"flex items-center mt-3\">";
            echo "<i class=\"bi {$changeIcon} {$changeColor} text-sm mr-1\"></i>";
            echo "<span class=\"text-sm font-semibold {$changeColor}\">{$config['change']}</span>";
            echo "</div>";
        }
        echo "</div>";
        
        echo "<div class=\"{$colorClasses['bg']} rounded-2xl {$iconContainerSize} group-hover:scale-110 transition-transform duration-300\">";
        echo "<i class=\"bi {$config['icon']} {$colorClasses['text']} {$iconSize}\"></i>";
        echo "</div>";
        echo "</div>";
        echo "</div></div>";
    }
    
    // Método para obtener estilos de tarjetas de crédito realistas
    private static function getCreditCardStyle($backgroundColor) {
        $styles = [
            'default' => [
                'gradient' => 'bg-gradient-to-br from-slate-700 via-slate-800 to-slate-900',
                'iconContainer' => 'w-12 h-12 bg-white/10 backdrop-blur-sm rounded-xl flex items-center justify-center border border-white/20',
                'iconColor' => 'text-white',
                'title' => 'text-white font-semibold',
                'description' => 'text-white/80',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white rounded-xl transition-all duration-200 transform hover:scale-110 border border-white/20',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-white/10 backdrop-blur-sm hover:bg-white/20 text-white rounded-xl border border-white/20 transition-all duration-200 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-white/10 text-white text-xs font-medium rounded-full border border-white/20'
            ],
            
            // Tarjetas Premium Oscuras
            'blue' => [
                'gradient' => 'bg-gradient-to-br from-blue-700 via-blue-800 to-indigo-900',
                'iconContainer' => 'w-12 h-12 bg-white/15 backdrop-blur-sm rounded-xl flex items-center justify-center border border-blue-300/20',
                'iconColor' => 'text-blue-100',
                'title' => 'text-white font-semibold tracking-wide',
                'description' => 'text-blue-100/80',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white rounded-xl transition-all duration-300 transform hover:scale-110 border border-blue-300/20 shadow-lg hover:shadow-blue-500/20',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-blue-600/30 backdrop-blur-sm hover:bg-blue-600/50 text-blue-100 rounded-xl border border-blue-400/30 transition-all duration-300 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-blue-500/20 text-blue-100 text-xs font-medium rounded-full border border-blue-400/30'
            ],
            
            'green' => [
                'gradient' => 'bg-gradient-to-br from-emerald-700 via-green-800 to-teal-900',
                'iconContainer' => 'w-12 h-12 bg-white/15 backdrop-blur-sm rounded-xl flex items-center justify-center border border-emerald-300/20',
                'iconColor' => 'text-emerald-100',
                'title' => 'text-white font-semibold tracking-wide',
                'description' => 'text-emerald-100/80',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white rounded-xl transition-all duration-300 transform hover:scale-110 border border-emerald-300/20 shadow-lg hover:shadow-emerald-500/20',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-emerald-600/30 backdrop-blur-sm hover:bg-emerald-600/50 text-emerald-100 rounded-xl border border-emerald-400/30 transition-all duration-300 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-emerald-500/20 text-emerald-100 text-xs font-medium rounded-full border border-emerald-400/30'
            ],
            
            'purple' => [
                'gradient' => 'bg-gradient-to-br from-purple-700 via-violet-800 to-indigo-900',
                'iconContainer' => 'w-12 h-12 bg-white/15 backdrop-blur-sm rounded-xl flex items-center justify-center border border-purple-300/20',
                'iconColor' => 'text-purple-100',
                'title' => 'text-white font-semibold tracking-wide',
                'description' => 'text-purple-100/80',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white rounded-xl transition-all duration-300 transform hover:scale-110 border border-purple-300/20 shadow-lg hover:shadow-purple-500/20',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-purple-600/30 backdrop-blur-sm hover:bg-purple-600/50 text-purple-100 rounded-xl border border-purple-400/30 transition-all duration-300 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-purple-500/20 text-purple-100 text-xs font-medium rounded-full border border-purple-400/30'
            ],
            
            'red' => [
                'gradient' => 'bg-gradient-to-br from-red-700 via-rose-800 to-pink-900',
                'iconContainer' => 'w-12 h-12 bg-white/15 backdrop-blur-sm rounded-xl flex items-center justify-center border border-red-300/20',
                'iconColor' => 'text-red-100',
                'title' => 'text-white font-semibold tracking-wide',
                'description' => 'text-red-100/80',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white rounded-xl transition-all duration-300 transform hover:scale-110 border border-red-300/20 shadow-lg hover:shadow-red-500/20',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-red-600/30 backdrop-blur-sm hover:bg-red-600/50 text-red-100 rounded-xl border border-red-400/30 transition-all duration-300 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-red-500/20 text-red-100 text-xs font-medium rounded-full border border-red-400/30'
            ],
            
            // Tarjetas Premium Especiales
            'gold' => [
                'gradient' => 'bg-gradient-to-br from-yellow-600 via-amber-700 to-yellow-800',
                'iconContainer' => 'w-12 h-12 bg-yellow-200/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-yellow-300/30 shadow-lg',
                'iconColor' => 'text-yellow-100',
                'title' => 'text-white font-bold tracking-wide',
                'description' => 'text-yellow-100/90',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-yellow-400/20 backdrop-blur-sm hover:bg-yellow-400/30 text-white rounded-xl transition-all duration-300 transform hover:scale-110 border border-yellow-300/30 shadow-lg hover:shadow-yellow-500/30',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-yellow-600/30 backdrop-blur-sm hover:bg-yellow-600/50 text-yellow-100 rounded-xl border border-yellow-400/30 transition-all duration-300 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-yellow-500/20 text-yellow-100 text-xs font-semibold rounded-full border border-yellow-400/30'
            ],
            
            'black' => [
                'gradient' => 'bg-gradient-to-br from-gray-800 via-black to-gray-900',
                'iconContainer' => 'w-12 h-12 bg-white/10 backdrop-blur-sm rounded-xl flex items-center justify-center border border-gray-500/20 shadow-xl',
                'iconColor' => 'text-gray-200',
                'title' => 'text-white font-bold tracking-wide',
                'description' => 'text-gray-200/90',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-gray-600/20 backdrop-blur-sm hover:bg-gray-600/30 text-white rounded-xl transition-all duration-300 transform hover:scale-110 border border-gray-500/30 shadow-lg hover:shadow-gray-500/20',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-gray-700/30 backdrop-blur-sm hover:bg-gray-700/50 text-gray-200 rounded-xl border border-gray-600/30 transition-all duration-300 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-gray-700/20 text-gray-200 text-xs font-semibold rounded-full border border-gray-600/30'
            ],
            
            'platinum' => [
                'gradient' => 'bg-gradient-to-br from-gray-500 via-gray-600 to-gray-700',
                'iconContainer' => 'w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center border border-gray-300/30 shadow-lg',
                'iconColor' => 'text-gray-100',
                'title' => 'text-white font-bold tracking-wide',
                'description' => 'text-gray-100/90',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-gray-400/20 backdrop-blur-sm hover:bg-gray-400/30 text-white rounded-xl transition-all duration-300 transform hover:scale-110 border border-gray-300/30 shadow-lg hover:shadow-gray-400/20',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-gray-500/30 backdrop-blur-sm hover:bg-gray-500/50 text-gray-100 rounded-xl border border-gray-400/30 transition-all duration-300 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-gray-500/20 text-gray-100 text-xs font-semibold rounded-full border border-gray-400/30'
            ],
            
            // Tarjetas Claras Estilo Apple Card (Sin transparencias)
            'white' => [
                'gradient' => 'bg-white border border-gray-200/30',
                'iconContainer' => 'w-12 h-12 bg-gray-50 rounded-xl flex items-center justify-center border border-gray-200',
                'iconColor' => 'text-gray-700',
                'title' => 'text-gray-900 font-semibold tracking-wide',
                'description' => 'text-gray-600',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-all duration-200 transform hover:scale-110 border border-gray-200',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-gray-50 hover:bg-gray-100 text-gray-600 rounded-xl border border-gray-200 transition-all duration-200 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-gray-100 text-gray-700 text-xs font-medium rounded-full border border-gray-200'
            ],
            
            'emerald' => [
                'gradient' => 'bg-white border border-emerald-200/30',
                'iconContainer' => 'w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center border border-emerald-200',
                'iconColor' => 'text-emerald-700',
                'title' => 'text-gray-900 font-semibold tracking-wide',
                'description' => 'text-gray-600',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-emerald-100 hover:bg-emerald-200 text-emerald-700 rounded-xl transition-all duration-200 transform hover:scale-110 border border-emerald-200',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-emerald-50 hover:bg-emerald-100 text-emerald-600 rounded-xl border border-emerald-200 transition-all duration-200 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-medium rounded-full border border-emerald-200'
            ],
            
            'cyan' => [
                'gradient' => 'bg-white border border-cyan-200/30',
                'iconContainer' => 'w-12 h-12 bg-cyan-50 rounded-xl flex items-center justify-center border border-cyan-200',
                'iconColor' => 'text-cyan-700',
                'title' => 'text-gray-900 font-semibold tracking-wide',
                'description' => 'text-gray-600',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-cyan-100 hover:bg-cyan-200 text-cyan-700 rounded-xl transition-all duration-200 transform hover:scale-110 border border-cyan-200',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-cyan-50 hover:bg-cyan-100 text-cyan-600 rounded-xl border border-cyan-200 transition-all duration-200 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-cyan-100 text-cyan-700 text-xs font-medium rounded-full border border-cyan-200'
            ],
            
            'slate' => [
                'gradient' => 'bg-white border border-slate-200/30',
                'iconContainer' => 'w-12 h-12 bg-slate-50 rounded-xl flex items-center justify-center border border-slate-200',
                'iconColor' => 'text-slate-700',
                'title' => 'text-gray-900 font-semibold tracking-wide',
                'description' => 'text-gray-600',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl transition-all duration-200 transform hover:scale-110 border border-slate-200',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-slate-50 hover:bg-slate-100 text-slate-600 rounded-xl border border-slate-200 transition-all duration-200 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-slate-100 text-slate-700 text-xs font-medium rounded-full border border-slate-200'
            ],
            
            // Colores Premium Adicionales
            'navy' => [
                'gradient' => 'bg-gradient-to-br from-blue-700 via-blue-800 to-blue-900',
                'iconContainer' => 'w-12 h-12 bg-white/15 backdrop-blur-sm rounded-xl flex items-center justify-center border border-blue-300/20',
                'iconColor' => 'text-blue-100',
                'title' => 'text-white font-semibold tracking-wide',
                'description' => 'text-blue-100/80',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white rounded-xl transition-all duration-300 transform hover:scale-110 border border-blue-300/20 shadow-lg hover:shadow-blue-500/20',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-blue-600/30 backdrop-blur-sm hover:bg-blue-600/50 text-blue-100 rounded-xl border border-blue-400/30 transition-all duration-300 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-blue-500/20 text-blue-100 text-xs font-medium rounded-full border border-blue-400/30'
            ],
            
            'forest' => [
                'gradient' => 'bg-gradient-to-br from-green-600 via-emerald-700 to-teal-800',
                'iconContainer' => 'w-12 h-12 bg-white/15 backdrop-blur-sm rounded-xl flex items-center justify-center border border-green-300/20',
                'iconColor' => 'text-green-100',
                'title' => 'text-white font-semibold tracking-wide',
                'description' => 'text-green-100/80',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white rounded-xl transition-all duration-300 transform hover:scale-110 border border-green-300/20 shadow-lg hover:shadow-green-500/20',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-green-600/30 backdrop-blur-sm hover:bg-green-600/50 text-green-100 rounded-xl border border-green-400/30 transition-all duration-300 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-green-500/20 text-green-100 text-xs font-medium rounded-full border border-green-400/30'
            ],
            
            'royal' => [
                'gradient' => 'bg-gradient-to-br from-blue-600 via-indigo-700 to-purple-800',
                'iconContainer' => 'w-12 h-12 bg-white/15 backdrop-blur-sm rounded-xl flex items-center justify-center border border-blue-300/20',
                'iconColor' => 'text-blue-100',
                'title' => 'text-white font-semibold tracking-wide',
                'description' => 'text-blue-100/80',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white rounded-xl transition-all duration-300 transform hover:scale-110 border border-blue-300/20 shadow-lg hover:shadow-blue-500/20',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-blue-600/30 backdrop-blur-sm hover:bg-blue-600/50 text-blue-100 rounded-xl border border-blue-400/30 transition-all duration-300 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-blue-500/20 text-blue-100 text-xs font-medium rounded-full border border-blue-400/30'
            ],
            
            'maroon' => [
                'gradient' => 'bg-gradient-to-br from-red-600 via-rose-700 to-pink-800',
                'iconContainer' => 'w-12 h-12 bg-white/15 backdrop-blur-sm rounded-xl flex items-center justify-center border border-red-300/20',
                'iconColor' => 'text-red-100',
                'title' => 'text-white font-semibold tracking-wide',
                'description' => 'text-red-100/80',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white rounded-xl transition-all duration-300 transform hover:scale-110 border border-red-300/20 shadow-lg hover:shadow-red-500/20',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-red-600/30 backdrop-blur-sm hover:bg-red-600/50 text-red-100 rounded-xl border border-red-400/30 transition-all duration-300 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-red-500/20 text-red-100 text-xs font-medium rounded-full border border-red-400/30'
            ],
            
            'platinum' => [
                'gradient' => 'bg-gradient-to-br from-gray-500 via-gray-600 to-gray-700',
                'iconContainer' => 'w-12 h-12 bg-white/15 backdrop-blur-sm rounded-xl flex items-center justify-center border border-gray-300/20',
                'iconColor' => 'text-gray-100',
                'title' => 'text-white font-semibold tracking-wide',
                'description' => 'text-gray-100/80',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white rounded-xl transition-all duration-300 transform hover:scale-110 border border-gray-300/20 shadow-lg hover:shadow-gray-500/20',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-gray-600/30 backdrop-blur-sm hover:bg-gray-600/50 text-gray-100 rounded-xl border border-gray-400/30 transition-all duration-300 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-gray-500/20 text-gray-100 text-xs font-medium rounded-full border border-gray-400/30'
            ],
            
            'gold' => [
                'gradient' => 'bg-gradient-to-br from-yellow-600 via-amber-700 to-yellow-800',
                'iconContainer' => 'w-12 h-12 bg-white/15 backdrop-blur-sm rounded-xl flex items-center justify-center border border-yellow-300/20',
                'iconColor' => 'text-yellow-100',
                'title' => 'text-white font-semibold tracking-wide',
                'description' => 'text-yellow-100/80',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white rounded-xl transition-all duration-300 transform hover:scale-110 border border-yellow-300/20 shadow-lg hover:shadow-yellow-500/20',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-yellow-600/30 backdrop-blur-sm hover:bg-yellow-600/50 text-yellow-100 rounded-xl border border-yellow-400/30 transition-all duration-300 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-yellow-500/20 text-yellow-100 text-xs font-medium rounded-full border border-yellow-400/30'
            ],
            
            'lime' => [
                'gradient' => 'bg-gradient-to-br from-lime-600 via-green-700 to-emerald-800',
                'iconContainer' => 'w-12 h-12 bg-white/15 backdrop-blur-sm rounded-xl flex items-center justify-center border border-lime-300/20',
                'iconColor' => 'text-lime-100',
                'title' => 'text-white font-semibold tracking-wide',
                'description' => 'text-lime-100/80',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white rounded-xl transition-all duration-300 transform hover:scale-110 border border-lime-300/20 shadow-lg hover:shadow-lime-500/20',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-lime-600/30 backdrop-blur-sm hover:bg-lime-600/50 text-lime-100 rounded-xl border border-lime-400/30 transition-all duration-300 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-lime-500/20 text-lime-100 text-xs font-medium rounded-full border border-lime-400/30'
            ],
            
            'sky' => [
                'gradient' => 'bg-gradient-to-br from-sky-600 via-blue-700 to-indigo-800',
                'iconContainer' => 'w-12 h-12 bg-white/15 backdrop-blur-sm rounded-xl flex items-center justify-center border border-sky-300/20',
                'iconColor' => 'text-sky-100',
                'title' => 'text-white font-semibold tracking-wide',
                'description' => 'text-sky-100/80',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white rounded-xl transition-all duration-300 transform hover:scale-110 border border-sky-300/20 shadow-lg hover:shadow-sky-500/20',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-sky-600/30 backdrop-blur-sm hover:bg-sky-600/50 text-sky-100 rounded-xl border border-sky-400/30 transition-all duration-300 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-sky-500/20 text-sky-100 text-xs font-medium rounded-full border border-sky-400/30'
            ],
            
            'violet' => [
                'gradient' => 'bg-gradient-to-br from-purple-600 via-violet-700 to-indigo-800',
                'iconContainer' => 'w-12 h-12 bg-white/15 backdrop-blur-sm rounded-xl flex items-center justify-center border border-purple-300/20',
                'iconColor' => 'text-purple-100',
                'title' => 'text-white font-semibold tracking-wide',
                'description' => 'text-purple-100/80',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white rounded-xl transition-all duration-300 transform hover:scale-110 border border-purple-300/20 shadow-lg hover:shadow-purple-500/20',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-purple-600/30 backdrop-blur-sm hover:bg-purple-600/50 text-purple-100 rounded-xl border border-purple-400/30 transition-all duration-300 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-purple-500/20 text-purple-100 text-xs font-medium rounded-full border border-purple-400/30'
            ],
            
            'rose' => [
                'gradient' => 'bg-gradient-to-br from-pink-600 via-rose-700 to-red-800',
                'iconContainer' => 'w-12 h-12 bg-white/15 backdrop-blur-sm rounded-xl flex items-center justify-center border border-pink-300/20',
                'iconColor' => 'text-pink-100',
                'title' => 'text-white font-semibold tracking-wide',
                'description' => 'text-pink-100/80',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white rounded-xl transition-all duration-300 transform hover:scale-110 border border-pink-300/20 shadow-lg hover:shadow-pink-500/20',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-pink-600/30 backdrop-blur-sm hover:bg-pink-600/50 text-pink-100 rounded-xl border border-pink-400/30 transition-all duration-300 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-pink-500/20 text-pink-100 text-xs font-medium rounded-full border border-pink-400/30'
            ],
            
            'mint' => [
                'gradient' => 'bg-gradient-to-br from-green-600 via-emerald-700 to-teal-800',
                'iconContainer' => 'w-12 h-12 bg-white/15 backdrop-blur-sm rounded-xl flex items-center justify-center border border-green-300/20',
                'iconColor' => 'text-green-100',
                'title' => 'text-white font-semibold tracking-wide',
                'description' => 'text-green-100/80',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white rounded-xl transition-all duration-300 transform hover:scale-110 border border-green-300/20 shadow-lg hover:shadow-green-500/20',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-green-600/30 backdrop-blur-sm hover:bg-green-600/50 text-green-100 rounded-xl border border-green-400/30 transition-all duration-300 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-green-500/20 text-green-100 text-xs font-medium rounded-full border border-green-400/30'
            ],
            
            'lavender' => [
                'gradient' => 'bg-gradient-to-br from-purple-600 via-violet-700 to-indigo-800',
                'iconContainer' => 'w-12 h-12 bg-white/15 backdrop-blur-sm rounded-xl flex items-center justify-center border border-purple-300/20',
                'iconColor' => 'text-purple-100',
                'title' => 'text-white font-semibold tracking-wide',
                'description' => 'text-purple-100/80',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white rounded-xl transition-all duration-300 transform hover:scale-110 border border-purple-300/20 shadow-lg hover:shadow-purple-500/20',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-purple-600/30 backdrop-blur-sm hover:bg-purple-600/50 text-purple-100 rounded-xl border border-purple-400/30 transition-all duration-300 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-purple-500/20 text-purple-100 text-xs font-medium rounded-full border border-purple-400/30'
            ],
            
            'bronze' => [
                'gradient' => 'bg-gradient-to-br from-orange-600 via-amber-700 to-yellow-800',
                'iconContainer' => 'w-12 h-12 bg-white/15 backdrop-blur-sm rounded-xl flex items-center justify-center border border-orange-300/20',
                'iconColor' => 'text-orange-100',
                'title' => 'text-white font-semibold tracking-wide',
                'description' => 'text-orange-100/80',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white rounded-xl transition-all duration-300 transform hover:scale-110 border border-orange-300/20 shadow-lg hover:shadow-orange-500/20',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-orange-600/30 backdrop-blur-sm hover:bg-orange-600/50 text-orange-100 rounded-xl border border-orange-400/30 transition-all duration-300 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-orange-500/20 text-orange-100 text-xs font-medium rounded-full border border-orange-400/30'
            ],
            
            'coral' => [
                'gradient' => 'bg-gradient-to-br from-pink-600 via-orange-700 to-red-800',
                'iconContainer' => 'w-12 h-12 bg-white/15 backdrop-blur-sm rounded-xl flex items-center justify-center border border-pink-300/20',
                'iconColor' => 'text-pink-100',
                'title' => 'text-white font-semibold tracking-wide',
                'description' => 'text-pink-100/80',
                'primaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white rounded-xl transition-all duration-300 transform hover:scale-110 border border-pink-300/20 shadow-lg hover:shadow-pink-500/20',
                'secondaryButton' => 'inline-flex items-center justify-center w-10 h-10 bg-pink-600/30 backdrop-blur-sm hover:bg-pink-600/50 text-pink-100 rounded-xl border border-pink-400/30 transition-all duration-300 transform hover:scale-110',
                'badge' => 'px-3 py-1 bg-pink-500/20 text-pink-100 text-xs font-medium rounded-full border border-pink-400/30'
            ]
        ];
        
        return $styles[$backgroundColor] ?? $styles['default'];
    }
    
    // ============= MÉTODOS AUXILIARES OPTIMIZADOS =============
    
    private static function getSizeClasses($size) {
        $sizes = [
            'sm' => 'max-w-xs',
            'md' => 'max-w-sm',
            'lg' => 'max-w-md',
            'xl' => 'max-w-lg'
        ];
        return $sizes[$size] ?? $sizes['md'];
    }
    
    private static function getColorClasses($color) {
        $colors = [
            'blue' => [
                'bg' => 'from-blue-500 to-blue-700',
                'bgDark' => 'bg-blue-500',
                'text' => 'text-blue-700 dark:text-blue-300',
                'textDark' => 'text-blue-800 dark:text-blue-200'
            ],
            'green' => [
                'bg' => 'from-emerald-500 to-emerald-700',
                'bgDark' => 'bg-emerald-500',
                'text' => 'text-emerald-700 dark:text-emerald-300',
                'textDark' => 'text-emerald-800 dark:text-emerald-200'
            ],
            'purple' => [
                'bg' => 'from-purple-500 to-purple-700',
                'bgDark' => 'bg-purple-500',
                'text' => 'text-purple-700 dark:text-purple-300',
                'textDark' => 'text-purple-800 dark:text-purple-200'
            ],
            'red' => [
                'bg' => 'from-red-500 to-red-700',
                'bgDark' => 'bg-red-500',
                'text' => 'text-red-700 dark:text-red-300',
                'textDark' => 'text-red-800 dark:text-red-200'
            ],
            'yellow' => [
                'bg' => 'from-yellow-500 to-amber-600',
                'bgDark' => 'bg-yellow-500',
                'text' => 'text-yellow-800 dark:text-yellow-200',
                'textDark' => 'text-yellow-900 dark:text-yellow-100'
            ],
            'indigo' => [
                'bg' => 'from-indigo-500 to-indigo-700',
                'bgDark' => 'bg-indigo-500',
                'text' => 'text-indigo-700 dark:text-indigo-300',
                'textDark' => 'text-indigo-800 dark:text-indigo-200'
            ],
            'pink' => [
                'bg' => 'from-pink-500 to-rose-600',
                'bgDark' => 'bg-pink-500',
                'text' => 'text-pink-700 dark:text-pink-300',
                'textDark' => 'text-pink-800 dark:text-pink-200'
            ],
            'teal' => [
                'bg' => 'from-teal-500 to-teal-700',
                'bgDark' => 'bg-teal-500',
                'text' => 'text-teal-700 dark:text-teal-300',
                'textDark' => 'text-teal-800 dark:text-teal-200'
            ],
            'orange' => [
                'bg' => 'from-orange-500 to-orange-700',
                'bgDark' => 'bg-orange-500',
                'text' => 'text-orange-700 dark:text-orange-300',
                'textDark' => 'text-orange-800 dark:text-orange-200'
            ],
            'gray' => [
                'bg' => 'from-gray-500 to-gray-700',
                'bgDark' => 'bg-gray-500',
                'text' => 'text-gray-700 dark:text-gray-300',
                'textDark' => 'text-gray-800 dark:text-gray-200'
            ]
        ];
        return $colors[$color] ?? $colors['blue'];
    }
    
    /**
     * 🎯 Tarjeta de Acción Premium
     */
    public static function action($options = []) {
        $defaults = [
            'title' => 'Acción Requerida',
            'description' => 'Descripción de la acción',
            'icon' => 'bi-lightning',
            'url' => '#',
            'buttonText' => 'Ejecutar',
            'variant' => 'primary', // primary, success, warning, danger
            'urgent' => false
        ];
        
        $config = array_merge($defaults, $options);
        $variantClasses = self::getVariantClasses($config['variant']);
        $urgentClass = $config['urgent'] ? 'animate-pulse' : '';
        
        echo "<div class=\"{$variantClasses['bg']} rounded-2xl shadow-lg border-2 {$variantClasses['border']} p-6 {$urgentClass} transform transition-all duration-500 hover:scale-[1.02] hover:-translate-y-1 relative overflow-hidden group\">";
        
        // Efecto de brillo
        echo "<div class=\"absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000\"></div>";
        
        echo "<div class=\"relative z-10\">";
        echo "<div class=\"flex items-center space-x-4\">";
        echo "<div class=\"{$variantClasses['iconBg']} rounded-2xl p-4 flex-shrink-0 group-hover:scale-110 transition-transform duration-300 shadow-lg\">";
        echo "<i class=\"bi {$config['icon']} {$variantClasses['iconText']} text-2xl\"></i>";
        echo "</div>";
        echo "<div class=\"flex-1 min-w-0\">";
        echo "<h3 class=\"text-xl font-bold {$variantClasses['text']} mb-2\">{$config['title']}</h3>";
        echo "<p class=\"{$variantClasses['subText']} text-sm leading-relaxed\">{$config['description']}</p>";
        echo "</div>";
        echo "<a href=\"" . url($config['url']) . "\" class=\"{$variantClasses['button']} px-8 py-4 rounded-xl font-semibold text-sm transition-all duration-300 hover:shadow-xl transform hover:scale-[1.02] flex items-center space-x-3 group/btn\">";
        echo "<span>{$config['buttonText']}</span>";
        echo "<i class=\"bi bi-arrow-right group-hover/btn:translate-x-1 transition-transform duration-200\"></i>";
        echo "</a>";
        echo "</div>";
        echo "</div>";
        echo "</div>";
    }
    
    /**
     * 💎 Tarjeta Premium con Glassmorphism
     */
    public static function premium($options = []) {
        $defaults = [
            'title' => 'Tarjeta Premium',
            'description' => 'Diseño elegante con efecto glassmorphism',
            'icon' => 'bi-gem',
            'url' => '#',
            'urlCreate' => null,
            'labelBtn' => 'Explorar',
            'labelCreate' => 'Crear',
            'gradient' => 'from-purple-500 to-pink-500'
        ];
        
        $config = array_merge($defaults, $options);
        
        echo "<div class=\"relative overflow-hidden rounded-3xl bg-white/20 dark:bg-gray-800/20 backdrop-blur-2xl border border-white/30 dark:border-gray-700/30 shadow-2xl transform transition-all duration-700 hover:scale-[1.02] hover:rotate-1 group\">";
        
        // Gradiente de fondo animado
        echo "<div class=\"absolute inset-0 bg-gradient-to-br {$config['gradient']} opacity-20 group-hover:opacity-30 transition-opacity duration-500\"></div>";
        
        // Efectos decorativos mejorados
        echo "<div class=\"absolute -top-20 -right-20 w-40 h-40 bg-white/10 rounded-full blur-3xl group-hover:blur-2xl transition-all duration-500\"></div>";
        echo "<div class=\"absolute -bottom-10 -left-10 w-30 h-30 bg-white/5 rounded-full blur-2xl\"></div>";
        echo "<div class=\"absolute top-1/4 right-1/4 w-2 h-20 bg-white/10 rotate-45 blur-sm\"></div>";
        
        // Efecto de brillo holográfico
        echo "<div class=\"absolute inset-0 bg-gradient-to-r from-transparent via-white/5 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000\"></div>";
        
        echo "<div class=\"relative p-8 z-10\">";
        echo "<div class=\"flex items-center space-x-6 mb-8\">";
        echo "<div class=\"w-20 h-20 bg-gradient-to-br {$config['gradient']} rounded-3xl flex items-center justify-center shadow-lg group-hover:shadow-xl group-hover:scale-110 transition-all duration-500\">";
        echo "<i class=\"bi {$config['icon']} text-white text-3xl\"></i>";
        echo "</div>";
        echo "<div>";
        echo "<h3 class=\"text-3xl font-bold text-gray-900 dark:text-white mb-2\">{$config['title']}</h3>";
        echo "<div class=\"w-16 h-1.5 bg-gradient-to-r {$config['gradient']} rounded-full\"></div>";
        echo "</div>";
        echo "</div>";
        
        echo "<p class=\"text-gray-700 dark:text-gray-300 mb-10 leading-relaxed text-lg\">{$config['description']}</p>";
        
        echo "<div class=\"flex flex-wrap gap-4\">";
        echo "<a href=\"" . url($config['url']) . "\" class=\"inline-flex items-center px-8 py-4 bg-gradient-to-r {$config['gradient']} text-white font-semibold rounded-2xl hover:shadow-2xl focus:ring-4 focus:ring-purple-200 dark:focus:ring-purple-800 transition-all duration-500 transform hover:scale-[1.02] group/btn\">";
        echo $config['labelBtn'];
        echo "<svg class=\"ml-3 w-6 h-6 group-hover/btn:translate-x-1 transition-transform duration-200\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M13 7l5 5m0 0l-5 5m5-5H6\"/></svg>";
        echo "</a>";
        
        if ($config['urlCreate']) {
            echo "<a href=\"" . url($config['urlCreate']) . "\" class=\"inline-flex items-center px-8 py-4 bg-white/30 dark:bg-gray-800/30 backdrop-blur-sm text-gray-900 dark:text-white font-semibold rounded-2xl border border-white/50 dark:border-gray-600/50 hover:bg-white/40 dark:hover:bg-gray-700/40 transition-all duration-500\">";
            echo $config['labelCreate'];
            echo "</a>";
        }
        echo "</div>";
        echo "</div></div>";
    }
    
    /**
     * 📊 Tarjeta con Progreso Premium
     */
    public static function progress($options = []) {
        $defaults = [
            'title' => 'Progreso',
            'description' => 'Estado actual del progreso',
            'progress' => 75,
            'icon' => 'bi-bar-chart',
            'color' => 'blue',
            'showPercentage' => true,
            'url' => null,
            'animated' => true
        ];
        
        $config = array_merge($defaults, $options);
        $colorClasses = self::getColorClasses($config['color']);
        $animatedClass = $config['animated'] ? 'transform transition-all duration-500 hover:scale-[1.02] hover:-translate-y-1' : '';
        
        echo "<div class=\"bg-white/95 dark:bg-gray-800/95 backdrop-blur-xl rounded-2xl shadow-lg border border-gray-200/50 dark:border-gray-700/50 p-8 {$animatedClass} relative overflow-hidden group\">";
        
        // Efecto de fondo
        echo "<div class=\"absolute inset-0 bg-gradient-to-br {$colorClasses['bg']} opacity-5\"></div>";
        
        echo "<div class=\"relative z-10\">";
        echo "<div class=\"flex items-center space-x-6 mb-6\">";
        echo "<div class=\"w-16 h-16 bg-gradient-to-br {$colorClasses['bg']} rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300\">";
        echo "<i class=\"bi {$config['icon']} text-white text-2xl\"></i>";
        echo "</div>";
        echo "<div class=\"flex-1\">";
        echo "<h3 class=\"text-2xl font-bold text-gray-900 dark:text-white mb-1\">{$config['title']}</h3>";
        echo "<p class=\"text-gray-600 dark:text-gray-400\">{$config['description']}</p>";
        echo "</div>";
        
        if ($config['showPercentage']) {
            echo "<div class=\"text-right\">";
            echo "<span class=\"text-4xl font-bold {$colorClasses['textDark']} tabular-nums\">{$config['progress']}%</span>";
            echo "<p class=\"text-sm text-gray-500 dark:text-gray-400 mt-1\">Completado</p>";
            echo "</div>";
        }
        echo "</div>";
        
        // Barra de progreso mejorada
        echo "<div class=\"w-full bg-gray-200 dark:bg-gray-700 rounded-full h-4 mb-6 overflow-hidden relative\">";
        echo "<div class=\"bg-gradient-to-r {$colorClasses['bg']} h-4 rounded-full transition-all duration-1000 ease-out relative overflow-hidden\" style=\"width: {$config['progress']}%\">";
        echo "<div class=\"absolute inset-0 bg-white/20 animate-pulse\"></div>";
        echo "</div>";
        echo "</div>";
        
        if ($config['url']) {
            echo "<a href=\"" . url($config['url']) . "\" class=\"inline-flex items-center text-sm font-semibold {$colorClasses['textDark']} hover:underline group/link\">";
            echo "Ver detalles";
            echo "<svg class=\"ml-2 w-4 h-4 group-hover/link:translate-x-1 transition-transform duration-200\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 5l7 7-7 7\"/></svg>";
            echo "</a>";
        }
        echo "</div>";
        echo "</div>";
    }
    
    private static function getVariantClasses($variant) {
        $variants = [
            'primary' => [
                'bg' => 'bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20',
                'border' => 'border-blue-200 dark:border-blue-700',
                'text' => 'text-blue-900 dark:text-blue-100',
                'subText' => 'text-blue-700 dark:text-blue-300',
                'iconBg' => 'bg-gradient-to-br from-blue-500 to-blue-600',
                'iconText' => 'text-white',
                'button' => 'bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white shadow-lg hover:shadow-blue-500/30'
            ],
            'success' => [
                'bg' => 'bg-gradient-to-br from-emerald-50 to-emerald-100 dark:from-emerald-900/20 dark:to-emerald-800/20',
                'border' => 'border-emerald-200 dark:border-emerald-700',
                'text' => 'text-emerald-900 dark:text-emerald-100',
                'subText' => 'text-emerald-700 dark:text-emerald-300',
                'iconBg' => 'bg-gradient-to-br from-emerald-500 to-emerald-600',
                'iconText' => 'text-white',
                'button' => 'bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 text-white shadow-lg hover:shadow-emerald-500/30'
            ],
            'warning' => [
                'bg' => 'bg-gradient-to-br from-amber-50 to-amber-100 dark:from-amber-900/20 dark:to-amber-800/20',
                'border' => 'border-amber-200 dark:border-amber-700',
                'text' => 'text-amber-900 dark:text-amber-100',
                'subText' => 'text-amber-700 dark:text-amber-300',
                'iconBg' => 'bg-gradient-to-br from-amber-500 to-amber-600',
                'iconText' => 'text-white',
                'button' => 'bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-700 hover:to-amber-800 text-white shadow-lg hover:shadow-amber-500/30'
            ],
            'danger' => [
                'bg' => 'bg-gradient-to-br from-red-50 to-red-100 dark:from-red-900/20 dark:to-red-800/20',
                'border' => 'border-red-200 dark:border-red-700',
                'text' => 'text-red-900 dark:text-red-100',
                'subText' => 'text-red-700 dark:text-red-300',
                'iconBg' => 'bg-gradient-to-br from-red-500 to-red-600',
                'iconText' => 'text-white',
                'button' => 'bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white shadow-lg hover:shadow-red-500/30'
            ]
        ];
        return $variants[$variant] ?? $variants['primary'];
    }
}

?>