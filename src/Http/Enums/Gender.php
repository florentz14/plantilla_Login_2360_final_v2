<?php

declare(strict_types=1);

namespace App\Http\Enums;

enum Gender: string
{
    case MALE = 'M';
    case FEMALE = 'F';
    case OTHER = 'O';
    case PREFER_NOT_TO_SAY = 'N';

    /**
     * Get the display name for the gender
     */
    public function label(): string
    {
        return match($this) {
            self::MALE => 'Masculino',
            self::FEMALE => 'Femenino',
            self::OTHER => 'Otro',
            self::PREFER_NOT_TO_SAY => 'Prefiero no decirlo',
        };
    }

    /**
     * Get all gender options as an associative array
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
     * Get an array of values
     * 
     * @return array<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get an instance from a string value
     * 
     * @throws \ValueError When the value is not valid
     */
    public static function fromString(string $value): self
    {
        return self::from($value);
    }

    /**
     * Try to get an instance from a string value, returns null if not found
     */
    public static function tryFromString(?string $value): ?self
    {
        return $value !== null ? self::tryFrom($value) : null;
    }
}