<?php

declare(strict_types=1);

namespace App\Http\Enums;

enum EstadoCivilEnum: string
{
    case SOLTERO = 'S';
    case CASADO = 'C';
    case DIVORCIADO = 'D';
    case VIUDO = 'V';
    case UNION_LIBRE = 'U';
    case SEPARADO = 'E';

    /**
     * Obtener la descripción del estado civil
     */
    public function label(): string
    {
        return match($this) {
            self::SOLTERO => 'Soltero(a)',
            self::CASADO => 'Casado(a)',
            self::DIVORCIADO => 'Divorciado(a)',
            self::VIUDO => 'Viudo(a)',
            self::UNION_LIBRE => 'Unión Libre',
            self::SEPARADO => 'Separado(a)',
        };
    }

    /**
     * Obtener todas las opciones como un array asociativo
     * 
     * @return array<string, string>
     */
    public static function toArray(): array
    {
        $result = [];
        foreach (self::cases() as $case) {
            $result[$case->value] = $case->label();
        }
        return $result;
    }

    /**
     * Obtener un array de valores
     * 
     * @return array<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Obtener una instancia a partir de un valor string
     * 
     * @throws \ValueError Cuando el valor no es válido
     */
    public static function fromString(string $value): self
    {
        return self::from($value);
    }

    /**
     * Intentar obtener una instancia a partir de un valor string, retorna null si no se encuentra
     */
    public static function tryFromString(?string $value): ?self
    {
        return $value !== null ? self::tryFrom($value) : null;
    }

    /**
     * Obtener los estados civiles que pueden tener cónyuge
     * 
     * @return array<self>
     */
    public static function withSpouse(): array
    {
        return [
            self::CASADO,
            self::UNION_LIBRE,
        ];
    }

    /**
     * Verificar si este estado civil puede tener cónyuge
     */
    public function canHaveSpouse(): bool
    {
        return in_array($this, self::withSpouse(), true);
    }
}