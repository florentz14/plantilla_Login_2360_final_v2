<?php

/**
 * Helper para manejo de tiempo con Carbon
 * 
 * Proporciona funciones útiles para formatear y mostrar tiempo relativo,
 * duraciones y fechas de manera amigable al usuario.
 */

use Carbon\Carbon;

if (!function_exists('time_ago')) {
    /**
     * Muestra el tiempo transcurrido desde una fecha de manera amigable
     * 
     * @param string|DateTime|Carbon $datetime Fecha a comparar
     * @param string $locale Idioma para la localización (por defecto: 'es')
     * @return string Tiempo transcurrido formateado
     */
    function time_ago($datetime, $locale = 'es'): string
    {
        if (is_null($datetime)) {
            return 'Nunca';
        }

        // Convertir a instancia de Carbon
        $date = Carbon::parse($datetime);
        
        // Configurar locale (español por defecto)
        $date->locale($locale);

        return $date->diffForHumans();
    }
}

if (!function_exists('time_ago_detailed')) {
    /**
     * Muestra el tiempo transcurrido con detalles específicos
     * 
     * @param string|DateTime|Carbon $datetime Fecha a comparar
     * @param bool $shortForm Si usar forma corta (ej: "2h 30m" en lugar de "2 horas y 30 minutos")
     * @return string Tiempo transcurrido detallado
     */
    function time_ago_detailed($datetime, bool $shortForm = false): string
    {
        if (is_null($datetime)) {
            return 'Nunca';
        }

        $date = Carbon::parse($datetime);
        $now = Carbon::now();
        
        $diff = $date->diff($now);
        
        $parts = [];
        
        // Años
        if ($diff->y > 0) {
            if ($shortForm) {
                $parts[] = $diff->y . 'a';
            } else {
                $parts[] = $diff->y . ' ' . ($diff->y === 1 ? 'año' : 'años');
            }
        }
        
        // Meses
        if ($diff->m > 0) {
            if ($shortForm) {
                $parts[] = $diff->m . 'm';
            } else {
                $parts[] = $diff->m . ' ' . ($diff->m === 1 ? 'mes' : 'meses');
            }
        }
        
        // Días
        if ($diff->d > 0) {
            if ($shortForm) {
                $parts[] = $diff->d . 'd';
            } else {
                $parts[] = $diff->d . ' ' . ($diff->d === 1 ? 'día' : 'días');
            }
        }
        
        // Horas
        if ($diff->h > 0) {
            if ($shortForm) {
                $parts[] = $diff->h . 'h';
            } else {
                $parts[] = $diff->h . ' ' . ($diff->h === 1 ? 'hora' : 'horas');
            }
        }
        
        // Minutos
        if ($diff->i > 0) {
            if ($shortForm) {
                $parts[] = $diff->i . 'm';
            } else {
                $parts[] = $diff->i . ' ' . ($diff->i === 1 ? 'minuto' : 'minutos');
            }
        }
        
        // Si no hay partes, mostrar segundos
        if (empty($parts)) {
            if ($shortForm) {
                return $diff->s . 's';
            } else {
                return $diff->s . ' ' . ($diff->s === 1 ? 'segundo' : 'segundos');
            }
        }
        
        // Unir las partes
        if ($shortForm) {
            return implode(' ', array_slice($parts, 0, 2)); // Máximo 2 partes en forma corta
        } else {
            if (count($parts) === 1) {
                return $parts[0];
            } elseif (count($parts) === 2) {
                return implode(' y ', $parts);
            } else {
                $last = array_pop($parts);
                return implode(', ', $parts) . ' y ' . $last;
            }
        }
    }
}

if (!function_exists('duration_human')) {
    /**
     * Convierte una duración en segundos a formato humano
     * 
     * @param int $seconds Duración en segundos
     * @param bool $shortForm Si usar forma corta
     * @return string Duración formateada
     */
    function duration_human(int $seconds, bool $shortForm = false): string
    {
        if ($seconds === 0) {
            return $shortForm ? '0s' : '0 segundos';
        }

        $parts = [];
        
        // Horas
        $hours = intval($seconds / 3600);
        if ($hours > 0) {
            if ($shortForm) {
                $parts[] = $hours . 'h';
            } else {
                $parts[] = $hours . ' ' . ($hours === 1 ? 'hora' : 'horas');
            }
            $seconds %= 3600;
        }
        
        // Minutos
        $minutes = intval($seconds / 60);
        if ($minutes > 0) {
            if ($shortForm) {
                $parts[] = $minutes . 'm';
            } else {
                $parts[] = $minutes . ' ' . ($minutes === 1 ? 'minuto' : 'minutos');
            }
            $seconds %= 60;
        }
        
        // Segundos
        if ($seconds > 0 || empty($parts)) {
            if ($shortForm) {
                $parts[] = $seconds . 's';
            } else {
                $parts[] = $seconds . ' ' . ($seconds === 1 ? 'segundo' : 'segundos');
            }
        }
        
        // Unir las partes
        if ($shortForm) {
            return implode(' ', array_slice($parts, 0, 2)); // Máximo 2 partes en forma corta
        } else {
            if (count($parts) === 1) {
                return $parts[0];
            } elseif (count($parts) === 2) {
                return implode(' y ', $parts);
            } else {
                $last = array_pop($parts);
                return implode(', ', $parts) . ' y ' . $last;
            }
        }
    }
}

if (!function_exists('time_until')) {
    /**
     * Muestra el tiempo restante hasta una fecha futura
     * 
     * @param string|DateTime|Carbon $datetime Fecha futura
     * @param bool $shortForm Si usar forma corta
     * @return string Tiempo restante formateado
     */
    function time_until($datetime, bool $shortForm = false): string
    {
        if (is_null($datetime)) {
            return 'Sin fecha';
        }

        $date = Carbon::parse($datetime);
        $now = Carbon::now();
        
        if ($date->isPast()) {
            return 'Vencido';
        }
        
        $diff = $now->diff($date);
        
        $parts = [];
        
        // Días
        if ($diff->days > 0) {
            if ($shortForm) {
                $parts[] = $diff->days . 'd';
            } else {
                $parts[] = $diff->days . ' ' . ($diff->days === 1 ? 'día' : 'días');
            }
        }
        
        // Horas
        if ($diff->h > 0) {
            if ($shortForm) {
                $parts[] = $diff->h . 'h';
            } else {
                $parts[] = $diff->h . ' ' . ($diff->h === 1 ? 'hora' : 'horas');
            }
        }
        
        // Minutos
        if ($diff->i > 0) {
            if ($shortForm) {
                $parts[] = $diff->i . 'm';
            } else {
                $parts[] = $diff->i . ' ' . ($diff->i === 1 ? 'minuto' : 'minutos');
            }
        }
        
        // Si no hay partes, mostrar segundos
        if (empty($parts)) {
            if ($shortForm) {
                return $diff->s . 's';
            } else {
                return $diff->s . ' ' . ($diff->s === 1 ? 'segundo' : 'segundos');
            }
        }
        
        // Unir las partes
        if ($shortForm) {
            return implode(' ', array_slice($parts, 0, 2));
        } else {
            if (count($parts) === 1) {
                return $parts[0];
            } elseif (count($parts) === 2) {
                return implode(' y ', $parts);
            } else {
                $last = array_pop($parts);
                return implode(', ', $parts) . ' y ' . $last;
            }
        }
    }
}

if (!function_exists('time_between')) {
    /**
     * Calcula el tiempo transcurrido entre dos fechas
     * 
     * @param string|DateTime|Carbon $start Fecha de inicio
     * @param string|DateTime|Carbon $end Fecha de fin
     * @param bool $shortForm Si usar forma corta
     * @return string Tiempo transcurrido entre fechas
     */
    function time_between($start, $end, bool $shortForm = false): string
    {
        if (is_null($start) || is_null($end)) {
            return 'Sin datos';
        }

        $startDate = Carbon::parse($start);
        $endDate = Carbon::parse($end);
        
        $diff = $startDate->diff($endDate);
        
        $parts = [];
        
        // Años
        if ($diff->y > 0) {
            if ($shortForm) {
                $parts[] = $diff->y . 'a';
            } else {
                $parts[] = $diff->y . ' ' . ($diff->y === 1 ? 'año' : 'años');
            }
        }
        
        // Meses
        if ($diff->m > 0) {
            if ($shortForm) {
                $parts[] = $diff->m . 'm';
            } else {
                $parts[] = $diff->m . ' ' . ($diff->m === 1 ? 'mes' : 'meses');
            }
        }
        
        // Días
        if ($diff->d > 0) {
            if ($shortForm) {
                $parts[] = $diff->d . 'd';
            } else {
                $parts[] = $diff->d . ' ' . ($diff->d === 1 ? 'día' : 'días');
            }
        }
        
        // Horas
        if ($diff->h > 0) {
            if ($shortForm) {
                $parts[] = $diff->h . 'h';
            } else {
                $parts[] = $diff->h . ' ' . ($diff->h === 1 ? 'hora' : 'horas');
            }
        }
        
        // Minutos
        if ($diff->i > 0) {
            if ($shortForm) {
                $parts[] = $diff->i . 'm';
            } else {
                $parts[] = $diff->i . ' ' . ($diff->i === 1 ? 'minuto' : 'minutos');
            }
        }
        
        // Si no hay partes, mostrar segundos
        if (empty($parts)) {
            if ($shortForm) {
                return $diff->s . 's';
            } else {
                return $diff->s . ' ' . ($diff->s === 1 ? 'segundo' : 'segundos');
            }
        }
        
        // Unir las partes
        if ($shortForm) {
            return implode(' ', array_slice($parts, 0, 2));
        } else {
            if (count($parts) === 1) {
                return $parts[0];
            } elseif (count($parts) === 2) {
                return implode(' y ', $parts);
            } else {
                $last = array_pop($parts);
                return implode(', ', $parts) . ' y ' . $last;
            }
        }
    }
}

if (!function_exists('is_recent')) {
    /**
     * Verifica si una fecha es reciente (dentro del tiempo especificado)
     * 
     * @param string|DateTime|Carbon $datetime Fecha a verificar
     * @param int $minutes Tiempo en minutos para considerar "reciente"
     * @return bool True si es reciente
     */
    function is_recent($datetime, int $minutes = 30): bool
    {
        if (is_null($datetime)) {
            return false;
        }

        $date = Carbon::parse($datetime);
        return $date->isAfter(Carbon::now()->subMinutes($minutes));
    }
}

if (!function_exists('is_today')) {
    /**
     * Verifica si una fecha es hoy
     * 
     * @param string|DateTime|Carbon $datetime Fecha a verificar
     * @return bool True si es hoy
     */
    function is_today($datetime): bool
    {
        if (is_null($datetime)) {
            return false;
        }

        return Carbon::parse($datetime)->isToday();
    }
}

if (!function_exists('is_yesterday')) {
    /**
     * Verifica si una fecha es ayer
     * 
     * @param string|DateTime|Carbon $datetime Fecha a verificar
     * @return bool True si es ayer
     */
    function is_yesterday($datetime): bool
    {
        if (is_null($datetime)) {
            return false;
        }

        return Carbon::parse($datetime)->isYesterday();
    }
}

if (!function_exists('format_date_relative')) {
    /**
     * Formatea una fecha de manera relativa y amigable
     * 
     * @param string|DateTime|Carbon $datetime Fecha a formatear
     * @param bool $showTime Si mostrar la hora
     * @return string Fecha formateada
     */
    function format_date_relative($datetime, bool $showTime = false): string
    {
        if (is_null($datetime)) {
            return 'Sin fecha';
        }

        $date = Carbon::parse($datetime);
        
        if ($date->isToday()) {
            $result = 'Hoy';
            if ($showTime) {
                $result .= ' a las ' . $date->format('H:i');
            }
            return $result;
        }
        
        if ($date->isYesterday()) {
            $result = 'Ayer';
            if ($showTime) {
                $result .= ' a las ' . $date->format('H:i');
            }
            return $result;
        }
        
        if ($date->isTomorrow()) {
            $result = 'Mañana';
            if ($showTime) {
                $result .= ' a las ' . $date->format('H:i');
            }
            return $result;
        }
        
        // Si es del mismo año, mostrar solo día y mes
        if ($date->isCurrentYear()) {
            $format = $showTime ? 'j \d\e F \a \l\a\s H:i' : 'j \d\e F';
        } else {
            $format = $showTime ? 'j \d\e F \d\e Y \a \l\a\s H:i' : 'j \d\e F \d\e Y';
        }
        
        return $date->locale('es')->translatedFormat($format);
    }
}

if (!function_exists('carbon')) {
    /**
     * Crea una instancia de Carbon con la fecha proporcionada
     * 
     * @param string|DateTime|Carbon|null $datetime Fecha a crear
     * @return Carbon Instancia de Carbon
     */
    function carbon($datetime = null): Carbon
    {
        return Carbon::parse($datetime);
    }
}

if (!function_exists('now')) {
    /**
     * Obtiene la fecha y hora actual como instancia de Carbon
     * 
     * @return Carbon Instancia de Carbon con la fecha actual
     */
    function now(): Carbon
    {
        return Carbon::now();
    }
}

if (!function_exists('today')) {
    /**
     * Obtiene la fecha de hoy a las 00:00:00
     * 
     * @return Carbon Instancia de Carbon con la fecha de hoy
     */
    function today(): Carbon
    {
        return Carbon::today();
    }
}

if (!function_exists('tomorrow')) {
    /**
     * Obtiene la fecha de mañana a las 00:00:00
     * 
     * @return Carbon Instancia de Carbon con la fecha de mañana
     */
    function tomorrow(): Carbon
    {
        return Carbon::tomorrow();
    }
}

if (!function_exists('yesterday')) {
    /**
     * Obtiene la fecha de ayer a las 00:00:00
     * 
     * @return Carbon Instancia de Carbon con la fecha de ayer
     */
    function yesterday(): Carbon
    {
        return Carbon::yesterday();
    }
}
