<?php

declare(strict_types=1);

namespace App\Http\Enums;

enum UserLevel: int
{
    case BASIC = 1;        // Básico - Nivel más bajo
    case ADVANCED = 2;     // Avanzado
    case ADMIN = 3;        // Administrador
    case SUPER_ADMIN = 4;  // Super Administrador - Nivel más alto

    /**
     * Get the display name for the user level
     */
    public function label(): string
    {
        return match($this) {
            self::BASIC => 'Básico',
            self::ADVANCED => 'Avanzado',
            self::ADMIN => 'Administrador',
            self::SUPER_ADMIN => 'Super Administrador',
        };
    }

    /**
     * Get all user levels as an associative array
     * 
     * @return array<int, string>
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
     * @return array<int>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get an instance from an integer value
     * 
     * @throws \ValueError When the value is not valid
     */
    public static function fromInt(int $value): self
    {
        return self::from($value);
    }

    /**
     * Try to get an instance from an integer value, returns null if not found
     */
    public static function tryFromInt(?int $value): ?self
    {
        return $value !== null ? self::tryFrom($value) : null;
    }

    /**
     * Check if this user level has admin privileges
     */
    public function isAdmin(): bool
    {
        return in_array($this, [self::ADMIN, self::SUPER_ADMIN], true);
    }

    /**
     * Check if this user level has advanced or higher privileges
     */
    public function isAdvancedOrHigher(): bool
    {
        return $this->value >= self::ADVANCED->value;
    }

    /**
     * Get all user levels that are at least the specified level
     * 
     * @return array<self>
     */
    public static function atLeast(self $level): array
    {
        return array_filter(
            self::cases(),
            fn (self $userLevel) => $userLevel->value >= $level->value
        );
    }

    /**
     * Check if this user level is basic
     */
    public function isBasic(): bool
    {
        return $this === self::BASIC;
    }

    /**
     * Check if this user level has basic or higher privileges
     */
    public function isBasicOrHigher(): bool
    {
        return $this->value >= self::BASIC->value;
    }

    /**
     * Get the hierarchy level description
     */
    public function hierarchyDescription(): string
    {
        return match($this) {
            self::BASIC => 'Acceso básico - Funcionalidades estándar',
            self::ADVANCED => 'Acceso avanzado - Funcionalidades extendidas',
            self::ADMIN => 'Acceso administrativo - Gestión del sistema',
            self::SUPER_ADMIN => 'Acceso total - Privilegios máximos',
        };
    }

    /**
     * Get user levels compatible with role hierarchy levels
     * Maps to the role hierarchy levels (1-4) in the database
     */
    public static function getCompatibleWithRoles(): array
    {
        return [
            self::BASIC,        // Maps to role level 1
            self::ADVANCED,     // Maps to role level 2
            self::ADMIN,        // Maps to role level 3
            self::SUPER_ADMIN,  // Maps to role level 4
        ];
    }
}