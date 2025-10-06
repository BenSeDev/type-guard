<?php

declare(strict_types=1);

namespace Bensedev\TypeGuard;

/**
 * Ensure provides type-safe value coercion with default fallbacks.
 * Never throws exceptions - always returns the requested type.
 */
final readonly class Ensure
{
    /**
     * Ensure value is a string, or return default.
     */
    public static function string(mixed $value, string $default = ''): string
    {
        if (! \is_string($value)) {
            return $default;
        }

        return $value;
    }

    /**
     * Ensure value is an integer, or return default.
     */
    public static function int(mixed $value, int $default = 0): int
    {
        if (! \is_int($value)) {
            return $default;
        }

        return $value;
    }

    /**
     * Ensure value is a float, or return default.
     * Accepts both float and int values.
     */
    public static function float(mixed $value, float $default = 0.0): float
    {
        if (! \is_float($value) && ! \is_int($value)) {
            return $default;
        }

        return (float) $value;
    }

    /**
     * Ensure value is a boolean, or return default.
     */
    public static function bool(mixed $value, bool $default = false): bool
    {
        if (! \is_bool($value)) {
            return $default;
        }

        return $value;
    }

    /**
     * Ensure value is an array, or return default.
     *
     * @param  array<array-key, mixed>  $default
     * @return array<array-key, mixed>
     */
    public static function array(mixed $value, array $default = []): array
    {
        if (! \is_array($value)) {
            return $default;
        }

        return $value;
    }
}
