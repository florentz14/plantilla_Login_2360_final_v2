<?php

/**
 * Date Helper
 * 
 * Funciones helper para la gestión de fechas y horas en el sistema
 * Integra con la configuración del sistema de settings
 * Utiliza Carbon del time_helper.php para funcionalidades avanzadas
 */

use Carbon\Carbon;

if (!function_exists('format_date')) {
    /**
     * Formatea una fecha según la configuración del sistema
     * 
     * @param string|DateTime $date Fecha a formatear
     * @param string|null $format Formato personalizado (opcional)
     * @return string Fecha formateada
     */
    function format_date($date, ?string $format = null): string
    {
        if (!$date) {
            return '';
        }

        // Obtener configuración del sistema
        $systemFormat = get_system_date_format();
        $format = $format ?? $systemFormat;

        // Convertir a Carbon si es necesario
        if (is_string($date)) {
            $date = Carbon::parse($date);
        } elseif ($date instanceof DateTime) {
            $date = Carbon::instance($date);
        }

        return $date->format($format);
    }
}

if (!function_exists('format_time')) {
    /**
     * Formatea una hora según la configuración del sistema
     * 
     * @param string|DateTime $time Hora a formatear
     * @param string|null $format Formato personalizado (opcional)
     * @return string Hora formateada
     */
    function format_time($time, ?string $format = null): string
    {
        if (!$time) {
            return '';
        }

        // Obtener configuración del sistema
        $systemFormat = get_system_time_format();
        $format = $format ?? $systemFormat;

        // Convertir a Carbon si es necesario
        if (is_string($time)) {
            $time = Carbon::parse($time);
        } elseif ($time instanceof DateTime) {
            $time = Carbon::instance($time);
        }

        return $time->format($format);
    }
}

if (!function_exists('format_datetime')) {
    /**
     * Formatea fecha y hora según la configuración del sistema
     * 
     * @param string|DateTime $datetime Fecha y hora a formatear
     * @param string|null $dateFormat Formato de fecha personalizado (opcional)
     * @param string|null $timeFormat Formato de hora personalizado (opcional)
     * @return string Fecha y hora formateada
     */
    function format_datetime($datetime, ?string $dateFormat = null, ?string $timeFormat = null): string
    {
        if (!$datetime) {
            return '';
        }

        $dateFormat = $dateFormat ?? get_system_date_format();
        $timeFormat = $timeFormat ?? get_system_time_format();
        
        $format = $dateFormat . ' ' . $timeFormat;

        // Convertir a Carbon si es necesario
        if (is_string($datetime)) {
            $datetime = Carbon::parse($datetime);
        } elseif ($datetime instanceof DateTime) {
            $datetime = Carbon::instance($datetime);
        }

        return $datetime->format($format);
    }
}

if (!function_exists('get_system_date_format')) {
    /**
     * Obtiene el formato de fecha configurado en el sistema
     * 
     * @return string Formato de fecha del sistema
     */
    function get_system_date_format(): string
    {
        // Obtener configuración desde la sesión o configuración del sistema
        $format = session_instance()->get('system.date_format', 'DD/MM/YYYY');
        
        // Convertir formato del sistema a formato PHP
        return convert_date_format_to_php($format);
    }
}

if (!function_exists('get_system_time_format')) {
    /**
     * Obtiene el formato de hora configurado en el sistema
     * 
     * @return string Formato de hora del sistema
     */
    function get_system_time_format(): string
    {
        // Obtener configuración desde la sesión o configuración del sistema
        $format = session_instance()->get('system.time_format', '24h');
        
        // Convertir formato del sistema a formato PHP
        return convert_time_format_to_php($format);
    }
}

if (!function_exists('get_system_timezone')) {
    /**
     * Obtiene la zona horaria configurada en el sistema
     * 
     * @return string Zona horaria del sistema
     */
    function get_system_timezone(): string
    {
        return session_instance()->get('system.timezone', 'America/Mexico_City');
    }
}

if (!function_exists('convert_date_format_to_php')) {
    /**
     * Convierte formato de fecha del sistema a formato PHP
     * 
     * @param string $format Formato del sistema
     * @return string Formato PHP
     */
    function convert_date_format_to_php(string $format): string
    {
        $conversions = [
            'DD/MM/YYYY' => 'd/m/Y',
            'MM/DD/YYYY' => 'm/d/Y',
            'YYYY-MM-DD' => 'Y-m-d',
            'DD-MM-YYYY' => 'd-m-Y'
        ];

        return $conversions[$format] ?? 'd/m/Y';
    }
}

if (!function_exists('convert_time_format_to_php')) {
    /**
     * Convierte formato de hora del sistema a formato PHP
     * 
     * @param string $format Formato del sistema
     * @return string Formato PHP
     */
    function convert_time_format_to_php(string $format): string
    {
        $conversions = [
            '12h' => 'h:i A',
            '24h' => 'H:i'
        ];

        return $conversions[$format] ?? 'H:i';
    }
}

// time_ago() ya está definida en time_helper.php con Carbon
// Esta función usa Carbon para mejor localización y funcionalidad

if (!function_exists('get_system_language')) {
    /**
     * Obtiene el idioma configurado en el sistema
     * 
     * @return string Idioma del sistema
     */
    function get_system_language(): string
    {
        return session_instance()->get('system.language', 'es');
    }
}

if (!function_exists('format_relative_date')) {
    /**
     * Formatea una fecha de forma relativa (hoy, ayer, mañana, etc.)
     * 
     * @param string|DateTime $date Fecha a formatear
     * @return string Fecha relativa
     */
    function format_relative_date($date): string
    {
        if (!$date) {
            return '';
        }

        // Convertir a Carbon si es necesario
        if (is_string($date)) {
            $date = Carbon::parse($date);
        } elseif ($date instanceof DateTime) {
            $date = Carbon::instance($date);
        }

        $now = Carbon::now();
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $tomorrow = Carbon::tomorrow();

        if ($date->format('Y-m-d') === $today->format('Y-m-d')) {
            return 'Hoy';
        } elseif ($date->format('Y-m-d') === $yesterday->format('Y-m-d')) {
            return 'Ayer';
        } elseif ($date->format('Y-m-d') === $tomorrow->format('Y-m-d')) {
            return 'Mañana';
        } else {
            return format_date($date);
        }
    }
}

// is_today() ya está definida en time_helper.php con Carbon
// Esta función usa Carbon::isToday() para mejor funcionalidad

if (!function_exists('is_this_week')) {
    /**
     * Verifica si una fecha es de esta semana
     * 
     * @param string|DateTime $date Fecha a verificar
     * @return bool True si es de esta semana
     */
    function is_this_week($date): bool
    {
        if (!$date) {
            return false;
        }

        // Convertir a Carbon si es necesario
        if (is_string($date)) {
            $date = Carbon::parse($date);
        } elseif ($date instanceof DateTime) {
            $date = Carbon::instance($date);
        }

        return $date->isCurrentWeek();
    }
}

if (!function_exists('get_date_range')) {
    /**
     * Obtiene un rango de fechas (útil para filtros)
     * 
     * @param string $period Período (today, week, month, year)
     * @return array Array con 'start' y 'end'
     */
    function get_date_range(string $period): array
    {
        switch ($period) {
            case 'today':
                return [
                    'start' => Carbon::today(),
                    'end' => Carbon::tomorrow()
                ];
            case 'week':
                return [
                    'start' => Carbon::now()->startOfWeek(),
                    'end' => Carbon::now()->endOfWeek()
                ];
            case 'month':
                return [
                    'start' => Carbon::now()->startOfMonth(),
                    'end' => Carbon::now()->endOfMonth()
                ];
            case 'year':
                return [
                    'start' => Carbon::now()->startOfYear(),
                    'end' => Carbon::now()->endOfYear()
                ];
            default:
                return [
                    'start' => Carbon::today(),
                    'end' => Carbon::tomorrow()
                ];
        }
    }
}

// Funciones adicionales que aprovechan Carbon del time_helper.php
// Estas funciones complementan las del time_helper.php

if (!function_exists('format_date_relative_enhanced')) {
    /**
     * Formatea una fecha de manera relativa con configuración del sistema
     * 
     * @param string|DateTime|Carbon $date Fecha a formatear
     * @param bool $showTime Si mostrar la hora
     * @return string Fecha relativa
     */
    function format_date_relative_enhanced($date, bool $showTime = false): string
    {
        if (!$date) {
            return 'Sin fecha';
        }

        // Convertir a Carbon si es necesario
        if (is_string($date)) {
            $date = Carbon::parse($date);
        } elseif ($date instanceof DateTime) {
            $date = Carbon::instance($date);
        }

        // Usar la función del time_helper.php que ya está optimizada
        return format_date_relative($date, $showTime);
    }
}

if (!function_exists('format_date_with_system_config')) {
    /**
     * Formatea una fecha usando la configuración del sistema
     * 
     * @param string|DateTime|Carbon $date Fecha a formatear
     * @param bool $showTime Si mostrar la hora
     * @return string Fecha formateada
     */
    function format_date_with_system_config($date, bool $showTime = false): string
    {
        if (!$date) {
            return 'Sin fecha';
        }

        // Convertir a Carbon si es necesario
        if (is_string($date)) {
            $date = Carbon::parse($date);
        } elseif ($date instanceof DateTime) {
            $date = Carbon::instance($date);
        }

        $dateFormat = get_system_date_format();
        $timeFormat = get_system_time_format();
        
        if ($showTime) {
            return $date->format($dateFormat . ' ' . $timeFormat);
        } else {
            return $date->format($dateFormat);
        }
    }
}
