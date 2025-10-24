<?php
/**
 * ===============================================
 * 🎨 CARD HELPER GLOBAL v3.0
 * ===============================================
 * Helper global para crear tarjetas hermosas y funcionales
 * Basado en la clase CardHelper profesional
 * Compatible con TailwindCSS 4+ y modo oscuro
 * 
 * @author Florentino Baez
 * @version 3.0
 * @since 2025
 */

// Cargar la clase CardHelper si no está cargada
if (!class_exists('CardHelper')) {
    require_once __DIR__ . '/templates/CardHelper.php';
}

// ============= FUNCIONES DE CONVENIENCIA GLOBALES =============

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
function card($icon, $title, $desc, $url, $urlCreate = null, $badge = null, $labelBtn = "Ver", $labelCreate = "Nuevo", $color = "blue", $backgroundColor = "default") {
    CardHelper::card($icon, $title, $desc, $url, $urlCreate, $badge, $labelBtn, $labelCreate, $color, $backgroundColor);
}

/**
 * 📊 Función rápida para tarjeta de estadísticas
 * @param string $title Título de la estadística
 * @param string $value Valor principal
 * @param string $icon Icono Bootstrap Icons
 * @param string|null $change Cambio porcentual
 * @param string $changeType Tipo de cambio (positive, negative, neutral)
 * @param string $color Color del tema (blue, green, red, purple)
 * @param string|null $subtitle Subtítulo adicional
 */
function stats_card($title, $value, $icon = 'bi-graph-up', $change = null, $changeType = 'positive', $color = 'blue', $subtitle = null) {
    CardHelper::statsCard($title, $value, $icon, $change, $changeType, $color, $subtitle);
}

/**
 * 🚀 Función rápida para tarjeta de acción
 * @param string $title Título de la acción
 * @param string $desc Descripción de la acción
 * @param string $url URL de destino
 * @param string $buttonText Texto del botón
 * @param string $variant Variante del tema (primary, success, warning, danger)
 * @param bool $urgent Si es urgente (animación pulse)
 * @param string $icon Icono Bootstrap Icons
 */
function action_card($title, $desc, $url, $buttonText = 'Ejecutar', $variant = 'primary', $urgent = false, $icon = 'bi-lightning') {
    CardHelper::actionCard($title, $desc, $url, $buttonText, $variant, $urgent, $icon);
}

/**
 * 💎 Función rápida para tarjeta premium con glassmorphism
 * @param string $title Título de la tarjeta
 * @param string $desc Descripción
 * @param string $url URL principal
 * @param string $icon Icono Bootstrap Icons
 * @param string $gradient Gradiente CSS (ej: 'from-purple-500 to-pink-500')
 * @param string|null $urlCreate URL para crear nuevo
 * @param string $labelBtn Texto del botón principal
 * @param string $labelCreate Texto del botón secundario
 */
function premium_card($title, $desc, $url, $icon = 'bi-gem', $gradient = 'from-purple-500 to-pink-500', $urlCreate = null, $labelBtn = 'Explorar', $labelCreate = 'Crear') {
    CardHelper::premium([
        'title' => $title,
        'description' => $desc,
        'url' => $url,
        'icon' => $icon,
        'gradient' => $gradient,
        'urlCreate' => $urlCreate,
        'labelBtn' => $labelBtn,
        'labelCreate' => $labelCreate
    ]);
}

/**
 * 📈 Función rápida para tarjeta de progreso
 * @param string $title Título del progreso
 * @param int $progress Porcentaje de progreso (0-100)
 * @param string $icon Icono Bootstrap Icons
 * @param string $color Color del tema (blue, green, red, purple)
 * @param string|null $desc Descripción adicional
 * @param string|null $url URL de destino
 * @param bool $showPercentage Mostrar porcentaje
 */
function progress_card($title, $progress, $icon = 'bi-bar-chart', $color = 'blue', $desc = null, $url = null, $showPercentage = true) {
    CardHelper::progress([
        'title' => $title,
        'description' => $desc ?? "Progreso: {$progress}%",
        'progress' => $progress,
        'icon' => $icon,
        'color' => $color,
        'showPercentage' => $showPercentage,
        'url' => $url
    ]);
}

// ============= FUNCIONES AVANZADAS =============

/**
 * 🎯 Tarjeta básica personalizable
 * @param array $options Opciones de configuración
 */
function card_custom($options = []) {
    CardHelper::basic($options);
}

/**
 * 📊 Tarjeta de estadísticas personalizable
 * @param array $options Opciones de configuración
 */
function stats_card_custom($options = []) {
    CardHelper::stats($options);
}

/**
 * 🚀 Tarjeta de acción personalizable
 * @param array $options Opciones de configuración
 */
function action_card_custom($options = []) {
    CardHelper::action($options);
}

/**
 * 💎 Tarjeta premium personalizable
 * @param array $options Opciones de configuración
 */
function premium_card_custom($options = []) {
    CardHelper::premium($options);
}

/**
 * 📈 Tarjeta de progreso personalizable
 * @param array $options Opciones de configuración
 */
function progress_card_custom($options = []) {
    CardHelper::progress($options);
}

// ============= FUNCIONES DE CONVENIENCIA ESPECÍFICAS =============

/**
 * 👥 Tarjeta para gestión de usuarios
 * @param string $title Título
 * @param string $desc Descripción
 * @param string $url URL principal
 * @param string|null $urlCreate URL para crear
 * @param string|null $badge Badge con contador
 */
function user_card($title = 'Usuarios', $desc = 'Gestiona todos los usuarios del sistema', $url = '/users', $urlCreate = '/users/create', $badge = null) {
    CardHelper::userCard($title, $desc, $url, $urlCreate, $badge);
}

/**
 * 🛡️ Tarjeta para gestión de roles
 * @param string $title Título
 * @param string $desc Descripción
 * @param string $url URL principal
 * @param string|null $urlCreate URL para crear
 * @param string|null $badge Badge con contador
 */
function role_card($title = 'Roles', $desc = 'Administra roles y niveles de acceso', $url = '/roles', $urlCreate = '/roles/create', $badge = null) {
    CardHelper::roleCard($title, $desc, $url, $urlCreate, $badge);
}

/**
 * 🔐 Tarjeta para gestión de permisos
 * @param string $title Título
 * @param string $desc Descripción
 * @param string $url URL principal
 * @param string|null $urlCreate URL para crear
 * @param string|null $badge Badge con contador
 */
function permission_card($title = 'Permisos', $desc = 'Configura permisos del sistema', $url = '/permissions', $urlCreate = '/permissions/create', $badge = null) {
    CardHelper::permissionCard($title, $desc, $url, $urlCreate, $badge);
}

/**
 * 📊 Tarjeta para reportes
 * @param string $title Título
 * @param string $desc Descripción
 * @param string $url URL principal
 * @param string|null $urlCreate URL para crear
 * @param string|null $badge Badge con contador
 */
function report_card($title = 'Reportes', $desc = 'Análisis y estadísticas', $url = '/reports', $urlCreate = '/reports/create', $badge = null) {
    CardHelper::reportCard($title, $desc, $url, $urlCreate, $badge);
}

/**
 * ⚙️ Tarjeta para configuración
 * @param string $title Título
 * @param string $desc Descripción
 * @param string $url URL principal
 * @param string|null $badge Badge con contador
 */
function config_card($title = 'Configuración', $desc = 'Ajustes del sistema', $url = '/settings', $badge = null) {
    CardHelper::configCard($title, $desc, $url, $badge);
}

// ============= EJEMPLOS DE USO EN COMENTARIOS =============

/*
// Uso básico de tarjetas
card('bi-house', 'Dashboard', 'Panel principal del sistema', '/dashboard');
user_card('Usuarios', 'Gestiona usuarios', '/users', '/users/create', '1,247');
stats_card('Usuarios Activos', '2,847', 'bi-people-fill', '+12%', 'positive', 'green');

// Tarjetas de acción
action_card('Backup Pendiente', 'Es hora de realizar el backup', '/backup', 'Ejecutar Backup', 'warning', true);

// Tarjetas premium
premium_card('Análisis Avanzado', 'Insights con IA', '/analytics', 'bi-gem', 'from-cyan-500 to-blue-500');

// Tarjetas de progreso
progress_card('Migración', 78, 'bi-database', 'blue', 'Migrando datos', '/migration');

// Tarjetas personalizadas
card_custom([
    'icon' => 'bi-star',
    'title' => 'Tarjeta Personalizada',
    'description' => 'Con configuración avanzada',
    'url' => '/custom',
    'theme' => 'gradient',
    'size' => 'lg'
]);
*/

?>