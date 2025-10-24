<?php

declare(strict_types=1);

namespace App\Http\Support;

/**
 * Clase de utilidades para strings personalizada
 * Reemplaza Illuminate\Support\Str
 */
class Str
{
    /**
     * Genera una cadena aleatoria de la longitud especificada
     *
     * @param int $length
     * @return string
     */
    public static function random(int $length = 16): string
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }
        
        return $randomString;
    }

    /**
     * Convierte una cadena a snake_case
     *
     * @param string $value
     * @param string $delimiter
     * @return string
     */
    public static function snake(string $value, string $delimiter = '_'): string
    {
        if (!ctype_lower($value)) {
            $value = preg_replace('/\s+/u', '', ucwords($value));
            $value = strtolower(preg_replace('/(.)(?=[A-Z])/u', '$1' . $delimiter, $value));
        }
        
        return $value;
    }

    /**
     * Convierte una cadena a camelCase
     *
     * @param string $value
     * @return string
     */
    public static function camel(string $value): string
    {
        return lcfirst(static::studly($value));
    }

    /**
     * Convierte una cadena a StudlyCase
     *
     * @param string $value
     * @return string
     */
    public static function studly(string $value): string
    {
        $value = ucwords(str_replace(['-', '_'], ' ', $value));
        return str_replace(' ', '', $value);
    }

    /**
     * Convierte una cadena a kebab-case
     *
     * @param string $value
     * @return string
     */
    public static function kebab(string $value): string
    {
        return static::snake($value, '-');
    }

    /**
     * Convierte la primera letra a mayúscula
     *
     * @param string $string
     * @return string
     */
    public static function ucfirst(string $string): string
    {
        return ucfirst($string);
    }

    /**
     * Convierte la primera letra a minúscula
     *
     * @param string $string
     * @return string
     */
    public static function lcfirst(string $string): string
    {
        return lcfirst($string);
    }

    /**
     * Convierte una cadena a mayúsculas
     *
     * @param string $string
     * @return string
     */
    public static function upper(string $string): string
    {
        return strtoupper($string);
    }

    /**
     * Convierte una cadena a minúsculas
     *
     * @param string $string
     * @return string
     */
    public static function lower(string $string): string
    {
        return strtolower($string);
    }

    /**
     * Verifica si una cadena comienza con un valor dado
     *
     * @param string $haystack
     * @param string|array $needles
     * @return bool
     */
    public static function startsWith(string $haystack, $needles): bool
    {
        foreach ((array) $needles as $needle) {
            if ($needle !== '' && strpos($haystack, $needle) === 0) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Verifica si una cadena termina con un valor dado
     *
     * @param string $haystack
     * @param string|array $needles
     * @return bool
     */
    public static function endsWith(string $haystack, $needles): bool
    {
        foreach ((array) $needles as $needle) {
            if ($needle !== '' && substr($haystack, -strlen($needle)) === (string) $needle) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Verifica si una cadena contiene un valor dado
     *
     * @param string $haystack
     * @param string|array $needles
     * @return bool
     */
    public static function contains(string $haystack, $needles): bool
    {
        foreach ((array) $needles as $needle) {
            if ($needle !== '' && strpos($haystack, $needle) !== false) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Limita el número de caracteres en una cadena
     *
     * @param string $value
     * @param int $limit
     * @param string $end
     * @return string
     */
    public static function limit(string $value, int $limit = 100, string $end = '...'): string
    {
        if (strlen($value) <= $limit) {
            return $value;
        }
        
        return rtrim(substr($value, 0, $limit)) . $end;
    }

    /**
     * Genera un slug a partir de una cadena
     *
     * @param string $title
     * @param string $separator
     * @return string
     */
    public static function slug(string $title, string $separator = '-'): string
    {
        // Convertir a minúsculas
        $title = strtolower($title);
        
        // Reemplazar caracteres especiales
        $title = preg_replace('/[^a-z0-9\s\-]/', '', $title);
        
        // Reemplazar espacios y guiones múltiples con el separador
        $title = preg_replace('/[\s\-]+/', $separator, $title);
        
        // Eliminar separadores al inicio y final
        return trim($title, $separator);
    }

    /**
     * Genera un UUID v4
     *
     * @return string
     */
    public static function uuid(): string
    {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40); // Version 4
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80); // Variant bits
        
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    /**
     * Verifica si una cadena es un UUID válido
     *
     * @param string $uuid
     * @return bool
     */
    public static function isUuid(string $uuid): bool
    {
        return preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $uuid) === 1;
    }

    /**
     * Convierte una cadena a título (Title Case)
     *
     * @param string $string
     * @return string
     */
    public static function title(string $string): string
    {
        return ucwords(strtolower($string));
    }

    /**
     * Convierte una cadena a plural
     *
     * @param string $value
     * @param int $count
     * @return string
     */
    public static function plural(string $value, int $count = 2): string
    {
        if ($count === 1) {
            return $value;
        }
        
        // Reglas básicas de pluralización en español
        $rules = [
            '/([^aeiou])s$/i' => '$1s',
            '/([aeiou])s$/i' => '$1s',
            '/([^aeiou])$/i' => '$1s',
            '/([aeiou])$/i' => '$1s',
        ];
        
        foreach ($rules as $pattern => $replacement) {
            if (preg_match($pattern, $value)) {
                return preg_replace($pattern, $replacement, $value);
            }
        }
        
        return $value . 's';
    }

    /**
     * Convierte una cadena a singular
     *
     * @param string $value
     * @return string
     */
    public static function singular(string $value): string
    {
        // Reglas básicas de singularización en español
        $rules = [
            '/([^aeiou])s$/i' => '$1',
            '/([aeiou])s$/i' => '$1',
        ];
        
        foreach ($rules as $pattern => $replacement) {
            if (preg_match($pattern, $value)) {
                return preg_replace($pattern, $replacement, $value);
            }
        }
        
        return $value;
    }

    /**
     * Convierte una cadena a plural en formato StudlyCase
     *
     * @param string $value
     * @return string
     */
    public static function pluralStudly(string $value): string
    {
        return self::studly(self::plural($value));
    }
}
